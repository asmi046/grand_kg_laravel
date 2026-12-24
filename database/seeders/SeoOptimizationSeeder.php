<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SeoOptimizationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('seo_data')->where('url', 'page/o-nas')->delete();

        foreach (self::data() as $url => [$titleRu, $descriptionRu, $titleEn, $descriptionEn]) {
            DB::table('seo_data')->where('url', $url)->update([
                'seo_title' => $titleRu,
                'seo_description' => $descriptionRu,
                'seo_title_en' => $titleEn,
                'seo_description_en' => $descriptionEn,
                'updated_at' => now(),
            ]);

            $basePath = $url === '/' ? '' : trim($url, '/');
            Cache::forget('seo_i18n_'.md5($basePath));
            Cache::forget('seo_i18n_'.md5('/'.ltrim($basePath, '/')));
        }
    }

    public static function data(): array
    {
        return [
            '/' => [
                'Юридические услуги для бизнеса в Курске',
                'Юридические услуги для бизнеса в Курске: арбитражные и налоговые споры, банкротство юридических лиц, сопровождение и корпоративное право.',
                'Legal services for business',
                'Legal support for businesses in Kursk: commercial and tax disputes, corporate bankruptcy, outsourced legal services and corporate law.',
            ],
            'services' => [
                'Юридические услуги в Курске',
                'Услуги юристов для бизнеса в Курске: арбитраж, банкротство компаний, налоговые споры, юридическое сопровождение и корпоративное право.',
                'Legal services in Kursk',
                'Legal services for businesses in Kursk: arbitration, corporate bankruptcy, tax disputes, ongoing support and corporate law services.',
            ],
            'about' => [
                'О компании — юридическая группа в Курске',
                'КГ «ГрандЪ» в Курске: юридическая команда для бизнеса, опыт судебной и досудебной работы, подход к защите интересов клиентов.',
                'About Grand Legal Group',
                'Learn about Grand legal group in Kursk: our approach to business clients, court representation and ongoing legal support.',
            ],
            'prices' => [
                'Цены на юридические услуги в Курске',
                'Цены на юридические услуги КГ «ГрандЪ» в Курске: консультации, составление документов, представительство в суде и правовое сопровождение.',
                'Legal service prices',
                'Prices for consultations, legal documents, court representation and business legal support at Grand legal group in Kursk.',
            ],
            'cases' => [
                'Судебные кейсы юридической группы',
                'Судебная практика КГ «ГрандЪ»: взыскание убытков и сальдо по лизингу, арендные, поставочные и налоговые споры с реальными результатами.',
                'Litigation case studies',
                'Court case studies: cargo losses, leasing balances, lease and supply disputes, plus tax assessments cancelled without litigation.',
            ],
            'avtor' => [
                'Авторское право и брендинг',
                'Защита авторских прав и интеллектуальной собственности, регистрация прав, брендинг и сопровождение творческих и коммерческих проектов.',
                'Copyright and branding',
                'Copyright and intellectual property protection, rights registration, branding and support for creative and commercial projects.',
            ],
            'contacts' => [
                'Контакты юридической компании в Курске',
                'Адрес, телефоны и email КГ «ГрандЪ» в Курске: офис на ул. Павлуновского, 48а, реквизиты компании и схема проезда на карте.',
                'Contact our Kursk law group',
                'Office address in Kursk, telephone numbers, email, company registration details and a map for Grand legal group contacts.',
            ],
            'page/politika-v-oblasti-obrabotki-personalnyx-dannyx' => [
                'Политика обработки персональных данных',
                'Политика обработки персональных данных посетителей сайта КГ «ГрандЪ»: цели, правовые основания, сроки, защита данных и права субъектов.',
                'Personal data policy',
                'Personal data processing policy for Grand legal group website visitors: purposes, legal grounds, retention periods and data subject rights.',
            ],
            'page/soglasie-na-obrabotku-personalnyx-dannyx' => [
                'Согласие на обработку персональных данных',
                'Форма согласия на обработку персональных данных при отправке заявки на сайте КГ «ГрандЪ»: состав данных, цели, срок действия и отзыв.',
                'Data processing consent',
                'Consent to personal data processing when submitting an inquiry: categories of data, purposes, validity period and withdrawal procedure.',
            ],
            'page/o-failax-cookie' => [
                'Политика использования файлов cookie',
                'Уведомление о файлах cookie на сайте КГ «ГрандЪ»: категории cookies, использование Яндекс Метрики и Яндекс Карт, настройки браузера.',
                'Cookie policy',
                'Cookie usage notice for the Grand legal group website: cookie categories, analytics and maps, plus browser privacy settings.',
            ],
            'page/soglasie-na-publikaciiu-otzyvov-na-saite' => [
                'Согласие на публикацию отзывов',
                'Согласие на обработку и публикацию отзыва на сайте КГ «ГрандЪ»: перечень разрешённых к публикации данных, срок и порядок отзыва.',
                'Review publication consent',
                'Consent to process and publish client reviews: data permitted for publication, retention period and procedure for withdrawing consent.',
            ],
            'services/arbitrazhnye-spory' => [
                'Арбитражные споры в Курске',
                'Представительство в арбитражном суде в Курске: взыскание задолженности, договорные и корпоративные споры, иски и судебные расходы.',
                'Arbitration in Kursk',
                'Representation in arbitration courts: debt recovery, contract and corporate disputes, claims, enforcement and recovery of legal costs.',
            ],
            'services/bankrotstvo-juridicheskih-lic' => [
                'Банкротство юридических лиц',
                'Сопровождение банкротства юридических лиц: предбанкротная диагностика, процедуры наблюдения и конкурсного производства, защита интересов.',
                'Corporate bankruptcy',
                'Legal support for corporate bankruptcy: pre-bankruptcy review, insolvency procedures, creditor protection and business risk assessment.',
            ],
            'services/nalogovye-spory' => [
                'Налоговые споры в Курске',
                'Защита бизнеса в налоговых спорах в Курске: сопровождение проверок, оспаривание доначислений, жалобы в ФНС и представительство в суде.',
                'Tax disputes in Kursk',
                'Tax dispute support for businesses: audit assistance, challenging tax assessments, appeals to tax authorities and court representation.',
            ],
            'services/kompleksnoe-soprovozhdenie-biznesa' => [
                'Сопровождение бизнеса в Курске',
                'Юридическое сопровождение бизнеса в Курске и на аутсорсе: договоры, претензии, проверки госорганов, консультации и судебная защита.',
                'Business legal support',
                'Outsourced legal services for businesses: contracts, claims, government inspections, consultations and ongoing legal protection.',
            ],
            'services/korporativnoe-pravo' => [
                'Корпоративное право в Курске',
                'Юридические услуги по корпоративному праву: регистрация и реорганизация компаний, уставные документы, сделки и корпоративные споры.',
                'Corporate law services',
                'Corporate law services: company registration and restructuring, constitutional documents, corporate transactions and dispute support.',
            ],
            'cases/cargo-fire-carrier-liability' => [
                'Взыскание 4,1 млн ₽ с перевозчика',
                'Дело А57-19709/2023: апелляция взыскала 4,13 млн рублей с перевозчика за сгоревший груз, несмотря на проигрыш в первой инстанции.',
                'RUB 4.1M recovered from carrier',
                'Case A57-19709/2023: appeal court awarded RUB 4.13 million for cargo destroyed in transit after a first-instance defeat.',
            ],
            'cases/lease-terminated-by-unauthorized-agent' => [
                'Отмена расторжения аренды по доверенности',
                'Кассация признала сделки расторжения аренды ничтожными и восстановила договор: представитель действовал без необходимых полномочий.',
                'Unlawful lease termination reversed',
                'Cassation declared the lease termination void and restored the agreement because the agent lacked the required authority.',
            ],
            'cases/lease-termination-saldo-recovery' => [
                'Взыскание сальдо по лизингу 4,6 млн ₽',
                'Дело А56-17504/2024: суд снизил пени и штрафы, а в пользу лизингополучателя взыскано сальдо по договору лизинга 4 576 161,25 рубля.',
                'RUB 4.6M leasing balance recovered',
                'Case A56-17504/2024: penalties and fines reduced and RUB 4,576,161.25 in leasing balance awarded to the lessee.',
            ],
            'cases/unfair-lease-termination-clause' => [
                'Пересчёт сальдо по лизингу в суде',
                'Дело А40-169730/2025: формула лизингодателя признана несправедливым условием, дополнительно взыскано 943 402,32 рубля.',
                'Unfair leasing formula overruled',
                'Case A40-169730/2025: the lessor calculation formula was found unfair and an additional RUB 943,402.32 was awarded.',
            ],
            'cases/torg-13-supply-documents' => [
                'Взыскание 3,9 млн ₽ по ТОРГ-13',
                'Дело А09-11036/2020: три инстанции признали накладные ТОРГ-13 доказательством поставки и взыскали с покупателя 3,9 млн рублей.',
                'TORG-13 accepted as delivery proof',
                'Case A09-11036/2020: three courts accepted TORG-13 notes as evidence of supply and awarded RUB 3.9 million to the supplier.',
            ],
            'cases/tax-dispute-gift-usn' => [
                'Отмена доначислений УСН без суда',
                'Вышестоящий налоговый орган полностью отменил доначисление УСН с подаренной недвижимости ИП: начисления 233 334 рубля аннулированы.',
                'USN tax assessments cancelled',
                'A higher tax authority cancelled all USN assessments on gifted property received by an individual entrepreneur without litigation.',
            ],
            'avtor/ap-is' => [
                'Защита авторских прав и ИС',
                'Защита авторских и смежных прав, регистрация интеллектуальной собственности, претензии, переговоры и судебное урегулирование споров.',
                'Copyright and IP protection',
                'Protection of copyright and related rights, IP registration, claims, negotiations and litigation support for creators and businesses.',
            ],
            'avtor/firma' => [
                'Брендинг и фирменный стиль',
                'Разработка бренда и фирменного стиля, позиционирование, логотипы и визуальные системы для компаний, продуктов и творческих проектов.',
                'Brand and corporate identity',
                'Brand strategy, corporate identity, logo systems and visual positioning for businesses, products and creative projects.',
            ],
            'avtor/smm' => [
                'SMM и продвижение бренда',
                'SMM и позиционирование бренда в социальных сетях: стратегия продвижения, аналитика аудитории, посевы, контент и сопровождение аккаунтов.',
                'SMM and brand promotion',
                'Social media strategy and brand positioning: audience research, promotion planning, campaigns and ongoing SMM support.',
            ],
            'avtor/marketing' => [
                'Маркетинг, PR и аналитика',
                'Маркетинговые исследования, анализ спроса, PR и разработка рекламных кампаний для компаний, брендов и творческих проектов.',
                'Marketing, PR and research',
                'Marketing and demand research, PR strategy and campaign development for companies, brands and commercial projects.',
            ],
            'avtor/events' => [
                'Мероприятия и промоушн',
                'Организация мероприятий, событий для брендов и промоакций: концепция, подготовка, реализация и оценка результата проекта.',
                'Events and promotion',
                'Event production and brand promotions: concept development, organization, on-site delivery and project result assessment.',
            ],
            'avtor/reklama' => [
                'Реклама и производство макетов',
                'Разработка дизайна рекламы, макетирование, сувенирная продукция, рекламные конструкции и согласование материалов для размещения.',
                'Advertising design and production',
                'Advertising design, layouts, branded merchandise, outdoor structures and support with clearance for advertising placements.',
            ],
            'avtor/sudebka' => [
                'Судебная практика в сфере ИС',
                'Судебные споры в авторском праве и интеллектуальной собственности: анализ доказательств, процессуальная позиция и защита в суде.',
                'IP litigation practice',
                'Litigation in copyright and intellectual property matters: evidence assessment, legal position development and court representation.',
            ],
            'avtor/ap-is/support' => [
                'Сопровождение творческих проектов',
                'Юридическое сопровождение творческих проектов от создания произведения до оформления прав, лицензий и защиты интересов автора.',
                'Creative project support',
                'Legal support for creative projects from the creation of a work through rights formalization, licensing and legal protection.',
            ],
            'avtor/ap-is/fips' => [
                'Регистрация авторских прав',
                'Регистрация авторских и смежных прав, подготовка и проверка документов, сопровождение подачи и ответов на запросы регистрирующего органа.',
                'Copyright registration',
                'Registration of copyright and related rights: document preparation, application support and responses to official examination queries.',
            ],
            'avtor/ap-is/dosudebka' => [
                'Досудебная защита авторских прав',
                'Досудебная защита авторских и смежных прав: анализ нарушения, претензии, переговоры, требования пресечения использования и компенсации.',
                'Pre-trial copyright protection',
                'Pre-trial copyright protection: infringement analysis, cease-and-desist letters, negotiation and compensation demands.',
            ],
            'avtor/ap-is/sudebka' => [
                'Судебная защита прав авторов',
                'Судебная защита авторских и смежных прав: подготовка иска и доказательств, представительство, взыскание компенсации и судебных расходов.',
                'Copyright litigation',
                'Court protection of copyright and related rights: evidence, claims, representation, damages recovery and legal costs.',
            ],
            'avtor/firma/brand' => [
                'Разработка логотипа и бренда',
                'Создание бренда с нуля: позиционирование, название, логотип, фирменный стиль и базовые правила использования визуальных материалов.',
                'Brand and logo development',
                'Development of a new brand from positioning and naming to logo design, corporate identity and core visual guidelines.',
            ],
            'avtor/firma/re-brand' => [
                'Ребрендинг и обновление стиля',
                'Ребрендинг компаний и продуктов: аудит текущего образа, обновление позиционирования, логотипа и фирменного стиля с переходными материалами.',
                'Rebranding services',
                'Rebranding for businesses and products: brand audit, refreshed positioning, logo and identity update, plus rollout guidance.',
            ],
            'avtor/firma/fips' => [
                'Регистрация фирменного стиля',
                'Правовое сопровождение регистрации обозначений, логотипов и элементов фирменного стиля: проверка, документы и защита прав бренда.',
                'Brand identity registration',
                'Legal support for registration of logos, brand identifiers and identity elements: preliminary review, documents and rights protection.',
            ],
            'avtor/smm/posev' => [
                'Стратегия и посев в соцсетях',
                'Разработка стратегии продвижения и рекламных посевов в соцсетях: аудит аудитории, выбор площадок, план размещений и оценка эффективности.',
                'Social media strategy',
                'Social media promotion strategy and seeding plans: audience analysis, platform selection, placement roadmap and performance review.',
            ],
            'avtor/smm/consalting' => [
                'Консалтинг по продвижению в SMM',
                'SMM-консалтинг для брендов и предпринимателей: разбор текущих социальных сетей, рекомендации по позиционированию и план действий.',
                'SMM consulting',
                'SMM consulting for brands and entrepreneurs: social media audit, positioning recommendations and a practical action plan.',
            ],
            'avtor/smm/support' => [
                'Сопровождение SMM и имидж бренда',
                'Комплексное SMM-сопровождение: планирование публикаций, ведение социальных сетей, имиджевые посевы и контроль коммуникации с аудиторией.',
                'SMM management support',
                'Ongoing SMM support: content planning, social media management, brand reputation placements and audience communication oversight.',
            ],
            'avtor/marketing/campaign' => [
                'Маркетинговые и PR-кампании',
                'Разработка и реализация маркетинговых и PR-кампаний: цели, аудитория, ключевые сообщения, каналы коммуникации и координация запуска.',
                'PR and marketing campaigns',
                'Planning and execution of marketing and PR campaigns: audience definition, messaging, communication channels and launch coordination.',
            ],
            'avtor/marketing/research' => [
                'Маркетинговые и PR-исследования',
                'Маркетинговые и PR-исследования: анализ рынка, конкурентов и целевых аудиторий, оценка спроса и подготовка выводов для принятия решений.',
                'Marketing research',
                'Market, competitor and audience research: demand assessment and structured findings to support marketing and communication decisions.',
            ],
            'avtor/marketing/support' => [
                'Маркетинговое и PR-сопровождение',
                'Регулярное маркетинговое и PR-сопровождение бизнеса: консультации, планирование активностей, подготовка материалов и контроль кампаний.',
                'Marketing and PR support',
                'Ongoing marketing and PR support: consulting, activity planning, preparation of communication materials and campaign oversight.',
            ],
            'avtor/events/promo' => [
                'Промо-акции для бизнеса',
                'Организация промоакций для стимулирования спроса: разработка механики, подготовка материалов, координация участников и проведение.',
                'Business promotions',
                'Planning and delivery of promotional campaigns: promotion mechanics, communication materials, team coordination and implementation.',
            ],
            'avtor/events/party' => [
                'Организация бренд-событий',
                'Организация мероприятий для брендов, дегустаций и закрытых событий: концепция, сценарий, площадка, подрядчики и сопровождение в день проведения.',
                'Brand events',
                'Organization of brand events, tastings and private occasions: concept, scenario, venue, suppliers and event-day coordination.',
            ],
            'avtor/reklama/maket' => [
                'Дизайн и макетирование рекламы',
                'Дизайн и макетирование рекламных материалов для печати и цифровых площадок: подготовка макетов к согласованию и производству.',
                'Advertising layouts',
                'Design and layout of advertising materials for print and digital channels, prepared for approval and subsequent production.',
            ],
            'avtor/reklama/souvenirs' => [
                'Брендированная сувенирная продукция',
                'Разработка и производство брендированной сувенирной продукции: кружки, брелоки, календари, значки и корпоративные наборы под логотип.',
                'Branded merchandise',
                'Design and production of branded merchandise: mugs, key rings, calendars, pins and corporate gift sets with company branding.',
            ],
            'avtor/reklama/production' => [
                'Производство рекламных конструкций',
                'Изготовление рекламных изделий, вывесок и конструкций: подготовка макетов, согласование технических решений и организация производства.',
                'Advertising production',
                'Production of advertising signs and structures: artwork preparation, technical coordination and manufacturing support.',
            ],
            'avtor/sudebka/sudebka' => [
                'Судебные споры в сфере ИС',
                'Представительство в судебных спорах об интеллектуальной собственности: оценка перспектив, доказательственная позиция, иски и апелляции.',
                'IP dispute representation',
                'Representation in intellectual property disputes: case assessment, evidence strategy, claims, hearings and appellate support.',
            ],
            'avtor/sudebka/affiliation' => [
                'Принадлежность авторских прав',
                'Установление принадлежности авторских и смежных прав: анализ договоров и доказательств создания объекта, претензии и судебная защита.',
                'Copyright ownership disputes',
                'Establishing ownership of copyright and related rights: analysis of contracts and creation evidence, claims and legal protection.',
            ],
        ];
    }
}
