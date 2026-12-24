<?php

use App\Models\Page\Page;
use App\Models\PriceOffer;
use Database\Seeders\MenuSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\SeoOptimizationSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (PriceOffer::query()->exists()) {
            PriceOffer::query()
                ->where('title', 'like', 'Устная консультация (правовой совет)%')
                ->update(['price' => 15000]);
            PriceOffer::query()
                ->where('title', 'like', 'Устная консультация с предварительным анализом%')
                ->update(['price' => 15000]);
            PriceOffer::query()
                ->where('title', 'like', 'Составление искового заявления, иного заявления, которыми инициируется дело в арбитражных судах%')
                ->update(['price' => 90000]);

            PriceOffer::query()->updateOrCreate(
                ['title' => 'Судебное представительство «под ключ» в арбитражном суде первой инстанции'],
                [
                    'price' => 150000,
                    'title_en' => 'Turnkey representation in the first instance of arbitration court proceedings',
                ],
            );
        }

        if (Page::query()->exists()) {
            (new PageSeeder)->run();

            $englishPages = json_decode(
                file_get_contents(database_path('seeders/data/en_pages.json')),
                true,
                512,
                JSON_THROW_ON_ERROR,
            );

            foreach ($englishPages as $slug => $translation) {
                Page::query()->where('slug', $slug)->update([
                    'title_en' => $translation['title_en'],
                    'description_en' => $translation['description_en'],
                    'updated_at' => now(),
                ]);
            }
        }

        if (DB::table('menus')->exists()) {
            (new MenuSeeder)->run();
        }

        (new SeoOptimizationSeeder)->run();

        Cache::forget('menu_Главное меню');
        Cache::forget('menu_Меню в подвале');
        Cache::forget('menu_Услуги');
    }

    /**
     * Content corrections are intentionally applied forward only.
     */
    public function down(): void {}
};
