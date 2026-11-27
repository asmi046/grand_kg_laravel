<?php

namespace Database\Seeders;

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class CompanySeeder extends Seeder
{
    /**
     * Варианты каталога с исходными логотипами внутри public.
     *
     * @var array<int, string>
     */
    protected array $logoSourceDirectories = [
        'tmp/autor-logo',
        ' tmp/autor-logo',
    ];

    /**
     * Папка внутри public-диска, куда складываются логотипы компаний.
     */
    protected string $logoTargetDirectory = 'autor_portfolio';

    /**
     * Список файлов-логотипов, найденных в исходном каталоге.
     *
     * @var array<int, string>|null
     */
    protected ?array $logoFiles = null;

    /**
     * Исходные файлы логотипов, привязанные к компаниям.
     *
     * @var array<int, string>
     */
    protected array $usedLogoFiles = [];

    public function run(): void
    {
        $sectionIds = AuthorSection::query()->pluck('id', 'number');
        $subsectionIds = AuthorSubsection::query()->pluck('id', 'number');

        $orders = [];
        $titles = [];

        foreach ($this->companies() as $data) {
            $letter = Company::computeLetter($data['title']);
            $orders[$letter] = ($orders[$letter] ?? 0) + 1;

            $company = Company::updateOrCreate(
                ['title' => $data['title']],
                [
                    'letter' => $letter,
                    'order' => $orders[$letter],
                    'url' => $data['url'] ?? null,
                    'img' => $this->storeLogo($data['img'] ?? null),
                    'is_own_project' => $data['is_own_project'] ?? false,
                    'is_published' => true,
                    'year_from' => $data['year_from'] ?? null,
                    'year_to' => $data['year_to'] ?? null,
                    'region' => $data['region'] ?? null,
                ]
            );

            $titles[] = $company->title;

            $company->sections()->sync(
                $this->resolveIds($sectionIds, $data['sections'], 'раздел', $company)
            );

            $company->subsections()->sync(
                $this->resolveIds($subsectionIds, $data['subsections'], 'подраздел', $company)
            );
        }

        $this->removeOutdatedCompanies($titles);

        $this->warnAboutUnusedLogos();
    }

    /**
     * Скопировать логотип компании в storage и вернуть путь к нему на public-диске.
     */
    protected function storeLogo(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        $source = $this->resolveLogoFile($name);

        if ($source === null) {
            $this->command?->warn('Логотип «'.$name.'» не найден в каталоге public/tmp/autor-logo');

            return null;
        }

        $this->usedLogoFiles[] = $source;

        $filename = preg_replace('/[^\w\-.]+/u', '_', basename($source));
        $filename = preg_replace('/_+/', '_', $filename);

        $target = $this->logoTargetDirectory.'/'.$filename;

        Storage::disk('public')->put($target, file_get_contents($source));

        return $target;
    }

    /**
     * Найти исходный файл логотипа по имени без расширения.
     */
    protected function resolveLogoFile(string $name): ?string
    {
        $name = $this->normalizeLogoName($name);

        foreach ($this->sourceLogoFiles() as $file) {
            if ($this->normalizeLogoName(pathinfo($file, PATHINFO_FILENAME)) === $name) {
                return $file;
            }
        }

        return null;
    }

    /**
     * Нормализовать имя логотипа для сравнения (регистр и юникод-форму).
     */
    protected function normalizeLogoName(string $name): string
    {
        if (class_exists(\Normalizer::class)) {
            $name = \Normalizer::normalize($name, \Normalizer::FORM_C) ?: $name;
        }

        return mb_strtolower(trim(rtrim($name, '.'), '.'));
    }

    /**
     * Все файлы логотипов во вложенных папках исходного каталога.
     *
     * @return array<int, string>
     */
    protected function sourceLogoFiles(): array
    {
        if ($this->logoFiles !== null) {
            return $this->logoFiles;
        }

        $this->logoFiles = [];

        foreach ($this->logoSourceDirectories as $relative) {
            $root = public_path($relative);

            if (! is_dir($root)) {
                continue;
            }

            foreach (glob($root.'/*/*') ?: [] as $file) {
                if (is_file($file)) {
                    $this->logoFiles[] = $file;
                }
            }
        }

        return $this->logoFiles;
    }

    /**
     * Предупредить о логотипах, которым не нашлось компании в исходных данных.
     */
    protected function warnAboutUnusedLogos(): void
    {
        $unused = array_values(array_diff($this->sourceLogoFiles(), $this->usedLogoFiles));

        if ($unused === []) {
            return;
        }

        $this->command?->warn('Логотипы без компании в сидере ('.count($unused).'):');

        foreach ($unused as $file) {
            $this->command?->warn(' — '.basename(dirname($file)).'/'.basename($file));
        }
    }

    /**
     * Найти идентификаторы разделов или подразделов по их номерам.
     *
     * @param  Collection<int|string, int>  $available
     * @param  array<int, int|string>  $numbers
     * @return array<int, int>
     */
    protected function resolveIds(Collection $available, array $numbers, string $type, Company $company): array
    {
        $ids = [];

        foreach ($numbers as $number) {
            if (! $available->has($number)) {
                $this->command?->warn('Компания «'.$company->title.'»: '.$type.' '.$number.' не найден');

                continue;
            }

            $ids[] = $available->get($number);
        }

        return $ids;
    }

    /**
     * Удалить компании, которых больше нет в исходных данных.
     *
     * @param  array<int, string>  $titles
     */
    protected function removeOutdatedCompanies(array $titles): void
    {
        Company::query()->whereNotIn('title', $titles)->delete();
    }

    /**
     * Алфавитный указатель компаний.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function companies(): array
    {
        return [
            [
                'title' => 'AppZone',
                'img' => 'аппзон',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'ASG.RU',
                'img' => 'АСГ',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'AUM (anti-UEFA Mafia)',
                'img' => 'мафия',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2015,
                'region' => 'Россия (федерально)',
                'url' => 'https://vk.ru/antiuefarus',
                'is_own_project' => true,
            ],
            [
                'title' => 'Aviasales',
                'img' => 'aviasales',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2014,
                'year_to' => 2016,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Balloon кофейня',
                'img' => 'ballooncoffee',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Bargest',
                'img' => 'bargest',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Beatrice',
                'img' => 'беатрис',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Bliss SPA',
                'img' => 'bliss spa',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Booking.com',
                'img' => 'букинг',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2013,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'BRIGHT магазин',
                'img' => 'bright',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Broom Gin',
                'img' => 'брум',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => '"Cannoneers LifeStyle" (CLS)',
                'img' => 'cannoneers',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2009,
                'year_to' => 2015,
                'region' => 'Тульская Область',
                'url' => 'https://vk.ru/cannoneerslife',
                'is_own_project' => true,
            ],
            [
                'title' => 'CryptoS',
                'img' => 'криптос',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2019,
                'year_to' => 2021,
                'region' => 'Международная',
            ],
            [
                'title' => 'Crypto’ Stairs',
                'img' => 'stairs',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2021,
                'year_to' => 2022,
                'region' => 'Международная',
            ],
            [
                'title' => 'Epi Plaza',
                'img' => 'СЭТ',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Estetic Pole',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Evervess (ex. Pepsi)',
                'img' => 'evervess',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'FightWear.ru',
                'img' => 'fightwear',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2013,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'FitMap',
                'img' => 'фитмэп',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2012,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'Forward Music',
                'img' => 'фовардмьюзик',
                'sections' => [1, 7],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '1.1.4', '7.1.1', '7.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Fratelli',
                'img' => 'фр',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Glen Seym Malt (GSM)',
                'img' => 'сеймский солод',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'GQ lounge',
                'img' => 'cq',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'GrayHouse',
                'img' => 'грэй хаус',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Happy Iphone»',
                'img' => 'happyphone',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2017,
                'year_to' => 2019,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Julia Molchanova beauty-lab',
                'img' => 'jm',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Keyt Photo',
                'img' => 'photokeyt',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '4.1.2', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Kisa Cosmo',
                'img' => 'kg',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Kur Fur»',
                'img' => 'kurfur',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2023,
                'year_to' => 2023,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Mafia Food',
                'img' => 'мафияфуд',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2016,
                'year_to' => 2017,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'MMA Imperia',
                'img' => 'mma',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2014,
                'region' => 'г. Москва и г. Ульяновск',
            ],
            [
                'title' => 'My Catering',
                'img' => 'mycatering',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2024,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Nano Money',
                'img' => 'наномани',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2019,
                'year_to' => 2023,
                'region' => 'Международная',
            ],
            [
                'title' => 'New Smile',
                'img' => 'newsmile',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'ostrovok.ru',
                'img' => 'островок',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2013,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Panorama 360',
                'img' => 'панорама',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2018,
                'year_to' => 2018,
                'region' => 'г. Москва',
            ],
            [
                'title' => 'People Wear',
                'img' => 'pw',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2014,
                'region' => 'г. Москва',
            ],
            [
                'title' => 'Pinch & Drop',
                'img' => 'пинч',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Re\'forma',
                'img' => 'реформа',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2', '6.1.3'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'RedBar',
                'img' => 'redbar',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'RiverHouse',
                'img' => 'риверхаус',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Sibsa',
                'img' => 'sibsa',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Snooker Club Moscow',
                'img' => 'матрешка',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2013,
                'region' => 'г. Москва',
            ],
            [
                'title' => 'StickerManiacs',
                'img' => 'стикерманьяки',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2018,
                'year_to' => null,
                'region' => 'вся Россия',
                'url' => 'https://vk.ru/stkmnc',
                'is_own_project' => true,
            ],
            [
                'title' => 'SVM',
                'img' => 'svm',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'TAKKO Fashion',
                'img' => 'такко',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2', '6.1.3'],
                'year_from' => 2010,
                'year_to' => 2012,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Terraminer (crypto)',
                'img' => 'T',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2018,
                'year_to' => 2020,
                'region' => 'вся Россия, Европа, Азия',
            ],
            [
                'title' => 'Terrasa',
                'img' => 'терраса',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'TIAR studio',
                'img' => 'tiarstudio',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'TRUST ABOVE FAME',
                'img' => 'черный',
                'sections' => [1, 7],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '1.1.4', '7.1.1', '7.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'YOTA',
                'img' => 'йота',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2014,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Авангард ФК',
                'img' => 'авангард',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2012,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'АвтоЛюкс',
                'img' => 'автолюкс',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'Азбука Вкуса',
                'img' => 'азбука вкуса',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2014,
                'year_to' => 2016,
                'region' => 'г. Москва и Московская Область',
            ],
            [
                'title' => 'АК-46',
                'img' => 'AK46',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2023,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Александр Николаевич Грохотов',
                'img' => 'круг',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'Курская Область',
                'is_own_project' => true,
            ],
            [
                'title' => 'Амор Дэ Флёр',
                'img' => 'амор де флер',
                'sections' => [3, 4, 5, 6],
                'subsections' => ['3.1.1', '3.1.2', '3.1.3', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2', '6.1.3'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => '"Арсенал Каннонира" тульский фан-шоп',
                'img' => 'Арсенал тула',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2016,
                'region' => 'г. Тула и Тульская Область',
                'url' => 'https://vk.ru/arsenalcannonira',
                'is_own_project' => true,
            ],
            [
                'title' => 'Арсенал ФК',
                'img' => 'арсенал',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2015,
                'region' => 'г. Тула и Тульская Область',
            ],
            [
                'title' => 'Атлант ХК',
                'img' => 'атлант',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2012,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'АтмосферА',
                'img' => 'атмосфера...',
                'sections' => [2, 4, 5, 6],
                'subsections' => ['2.1.2', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2023,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«База Мьюзик Менеджмент»',
                'img' => 'база мюзик',
                'sections' => [1, 7],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '1.1.4', '7.1.1', '7.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Белая Берёзка',
                'img' => 'белая березка',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'БК "Динамо" (Москва)',
                'img' => 'динамо1',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2012,
                'region' => 'г. Москва',
            ],
            [
                'title' => '«БЛ!НЫ»',
                'img' => 'блины2',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2014,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Боец ТВ',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2012,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Бројаниџа',
                'img' => 'брбрбр',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2014,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'БУНКЕР квиз/настолка',
                'img' => 'бункер',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Буревестник Фонд',
                'img' => 'буревестник',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2013,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Вам Букет',
                'img' => 'вам букет',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2012,
                'region' => 'г. Старый Оскол',
            ],
            [
                'title' => 'Витязь ХК',
                'img' => '11',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2011,
                'region' => 'г. Подольск и Московская Область',
            ],
            [
                'title' => '"Волшебная Комната Красоты"',
                'img' => 'комнатакрасоты',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'г. Курск и Курская Область',
            ],
            [
                'title' => 'Вольное Философское Общество',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2014,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'Восточно-Европейский Антикварный Дом',
                'img' => 'ВЕАД',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2015,
                'region' => 'Московская Область',
            ],
            [
                'title' => 'ВТБ-24',
                'img' => 'вт24',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2015,
                'region' => 'г. Москва и Московская Область',
            ],
            [
                'title' => 'Грузовая Империя',
                'img' => 'грузовая империя',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2011,
                'region' => 'г. Москва и Московская Область',
            ],
            [
                'title' => '«Денталь +»',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Доволье»',
                'img' => 'доволье',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2022,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'ЗАОДНО сеть магазинов',
                'img' => 'заодно',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2014,
                'year_to' => 2015,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'зЁрнаРум',
                'img' => 'зернарум',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2025,
                'year_to' => null,
                'region' => 'г. Курск и г. Рязань',
            ],
            [
                'title' => 'ИмпульS',
                'img' => 'импульс',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Колыма Трэвел',
                'img' => 'колыма',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2011,
                'year_to' => 2011,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => '«Комплекс-Бар»',
                'img' => 'комплекс бар',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'КПД-1',
                'img' => 'КПД1',
                'sections' => [1, 6],
                'subsections' => ['1.1.1', '1.1.2', '6.1.1', '6.1.2', '6.1.3'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Крипто Локатор»',
                'img' => 'крипто локаторр',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2019,
                'year_to' => 2022,
                'region' => 'Россия (федерально)',
            ],
            [
                'title' => 'Курская Духовная Семинария',
                'img' => 'Без имени-1',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2023,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '"Лапти" мини-гостиница',
                'img' => 'лапти',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2015,
                'region' => 'Россия (федерально)',
                'url' => 'https://vk.ru/postoyalyedvory',
                'is_own_project' => true,
            ],
            [
                'title' => '«Лента»',
                'img' => 'лента',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2019,
                'year_to' => 2022,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Мимоза»',
                'img' => 'мимоза',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Московский Высотный Сервис',
                'img' => 'МВС',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2011,
                'region' => 'г. Москва и Московская Область',
                'is_own_project' => true,
            ],
            [
                'title' => 'Музей Истории и Символов',
                'img' => 'МИиС',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2015,
                'region' => 'г. Москва',
            ],
            [
                'title' => '«Надо Пати? Нате!»',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2', '6.1.3'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
                'url' => 'https://vk.ru/npn_supp',
                'is_own_project' => true,
            ],
            [
                'title' => '«Носочечная»',
                'img' => 'носочечная',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Околица',
                'img' => 'околица',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2012,
                'year_to' => 2014,
                'region' => 'г. Москва и Московская Область',
            ],
            [
                'title' => 'Постоялые Дворы',
                'img' => 'постоялые дворы',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2010,
                'year_to' => 2015,
                'region' => 'Россия (федерально)',
                'url' => 'https://vk.ru/postoyalyedvory',
                'is_own_project' => true,
            ],
            [
                'title' => '«Псыж»',
                'img' => 'псыж',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2019,
                'year_to' => 2021,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Пять Озёр»',
                'img' => 'пять озер',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Своими руками',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2015,
                'year_to' => 2017,
                'region' => 'г. Москва',
            ],
            [
                'title' => '"СЕРЖ" магазины',
                'img' => 'cth;серж',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Серёгино»',
                'img' => 'серегино',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2023,
                'year_to' => 2024,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Сила Села»',
                'img' => 'сила села',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Студия-А»',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2026,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Татьяна Евглевская кондитер',
                'img' => 'кондитерская',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Тут Гладко»',
                'img' => 'тут гладко',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'ТЦ "Золотой Вавилон"',
                'img' => 'золотой вавилон',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2014,
                'year_to' => 2014,
                'region' => 'г. Москва',
            ],
            [
                'title' => '«Угадай Мелодию» квиз',
                'img' => 'угадаймелодию',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Франт» барбер-шоп',
                'img' => 'фронт',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2026,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Хаски»',
                'img' => 'хаски',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2024,
                'year_to' => 2025,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«ХлебЪ»',
                'img' => 'хлеб',
                'sections' => [3, 4, 5, 6],
                'subsections' => ['3.1.1', '3.1.2', '3.1.3', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2022,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Хорошее Заведение»',
                'img' => 'хорошее заведение',
                'sections' => [3, 4, 5, 6],
                'subsections' => ['3.1.1', '3.1.2', '3.1.3', '4.1.1', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => '«Хочу и Буду»',
                'img' => 'хочу и буду',
                'sections' => [1, 2, 3, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '2.1.1', '3.1.1', '3.1.2', '3.1.3', '4.1.1', '4.1.2', '4.1.3', '5.1.1', '5.1.2', '6.1.1', '6.1.2'],
                'year_from' => 2024,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
            [
                'title' => 'Энергетик ФК',
                'img' => 'энергетик',
                'sections' => [1, 2, 4, 5, 6],
                'subsections' => ['1.1.1', '1.1.2', '1.1.3', '2.1.1', '4.1.1', '4.1.3', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2013,
                'year_to' => 2013,
                'region' => 'г. Курчатов (Курская Область)',
            ],
            [
                'title' => '"33 пингвина"',
                'img' => '33пингвина',
                'sections' => [4, 5, 6],
                'subsections' => ['4.1.1', '5.1.1', '5.1.2', '6.1.2'],
                'year_from' => 2025,
                'year_to' => null,
                'region' => 'г. Курск',
            ],
        ];
    }
}
