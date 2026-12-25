<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Marco — Co (Kobalt) — product page content.
 * Source: florafaunabaku.com/az/mehsullar/marco (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, ?string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => array_values(array_filter([['Yarpaqdan / 100 l su', '5 ml'], ['Torpaqdan / da', '10 ml'], $count ? ['Tətbiq sayı', $count] : null])),
    'how' => $how, 'methods' => ['Yarpaqdan', 'Torpaqdan'],
];

$product = [
    'slug'      => 'marco',
    'image_alt' => 'Marco kobalt (Co) gübrəsi',

    'tags'   => [['Kobalt (Co) mikroelementi', 'green'], ['Yarpaqdan və torpaqdan', 'pink']],
    'badges' => [['drop', 'Çox aşağı dozada']],
    'lead'   => 'Suda həll olan 2% kobalt (Co) tərkibli mikroelement gübrəsi. Azot fiksasiyasını, kök inkişafını və zülal sintezini dəstəkləyir, bitkinin quraqlığa və digər abiotik streslərə davamlılığını artırır.',

    'npk' => [
        ['Co', '2', 'Kobalt'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '5 ml / 100 l su'],
        ['sprout', 'Torpaqdan', '10 ml / da'],
        ['calendar', 'Tətbiq sayı', '1–3 dəfə'],
    ],

    'benefits' => [
        ['sprout', 'Azot fiksasiyası', 'Kobalt azot fiksasiyasında və nitrifikasiyada mühüm rol oynayır və mütləq tələb olunur.'],
        ['leaf', 'Kök və sürətli böyümə', 'Kök inkişafında çox təsirlidir; bitkinin böyümə sürətini, vegetativ və generativ hissələrdə kütlə artımını əhəmiyyətli dərəcədə artırır.'],
        ['shield', 'Quraqlıq və streslərə qarşı', 'Bitkilərin quraqlığa və digər abiotik streslərə davamlılığını artırır; Co ilə işlənmiş toxumlar paxlalı bitkilərin duz stresinə davamlılığını dəstəkləyir.'],
        ['molecule', 'Zülal sintezi', 'Ferment və zülalların tərkib hissəsidir; zülal sintezini əhəmiyyətli dərəcədə artırır, DNT və RNT sintezi ilə bağlıdır.'],
        ['layers', 'Digər mikroelementlərə kömək', 'Bir çox metal ionunun daşınmasına və mənimsənilməsinə təsir edir, mikroelement çatışmazlığı əlamətlərini aradan qaldırmağa kömək edir.'],
        ['calendar', 'Daha uzun saxlama', 'Etilenlə əlaqəli komponentləri inhibə edərək meyvələrin davamlılığını artırır.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Mikroelement',
                'rows'  => [
                    ['sym' => 'Co', 'name' => 'Suda həll olan kobalt (Co)', 'value' => '2%'],
                ],
            ],
        ],
        'notes' => [
            'Çox aşağı dozada istifadə olunur: yarpaqdan 5 ml / 100 l su.',
            'Dənli bitkilərdə alaq otu və pas dərmanları ilə birlikdə tətbiq oluna bilər.',
        ],
    ],

    'application' => [
        'intro'  => 'Bütün bitkilər üçün yarpaqdan <strong>5 ml / 100 litr su</strong> (və ya 5 ml / da, 100 l su ilə), torpaqdan <strong>10 ml / da</strong> (100 l su ilə).',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər', ['Buğda', 'Arpa', 'Yulaf', 'Tritikale'],
                null, 'Kollanma (tillənmə) mərhələsində alaq otu və pas dərmanları ilə birlikdə tətbiq olunur.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Günəbaxan', 'Soya', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Araxis', 'Turp'],
                '2–3 dəfə', '3–5 yarpaq mərhələsində, vegetativ dövrdə və çiçəkləmədən sonra tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan (istixana və açıq sahə)',
                ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar', 'Yemiş', 'Qarpız', 'Qabaq', 'Kələm', 'Kahı', 'İspanaq', 'Tərə', 'Cəfəri', 'Roka', 'Brokkoli', 'Gül kələmi', 'Bamya'],
                '2–3 dəfə', '3–5 yarpaq mərhələsində, vegetativ inkişaf dövründə 15 gün fasilə ilə tətbiq edilir.'),
            $app('legume', 'Paxlalı və yem', 'leaf', 'Paxlalılar, yem və bəzək bitkiləri',
                ['Noxud', 'Mərcimək', 'Lobya', 'Yonca', 'Digər yem bitkiləri', 'Bəzək bitkiləri'],
                '2–3 dəfə', '3–5 yarpaq mərhələsində, vegetativ dövrdən etibarən 15 gün fasilə ilə tətbiq edilir.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə və qoz-fındıq bağları',
                ['Püstə', 'Fındıq', 'Zeytun', 'Sitrus meyvələri', 'Nar', 'Alma', 'Armud', 'Ərik', 'Şaftalı', 'Əncir', 'Gavalı', 'Vişnə', 'Albalı', 'Heyva', 'Kəsmə çiçəklər', 'Qoz', 'Ot kolları', 'Gül'],
                '1–2 dəfə', 'Ting əkildikdən sonra, bitki yazda yarpaqlandıqda bir dəfə tətbiq edilir. Çiçəklər töküldükdən sonra, meyvə əmələ gəlməsi ilə birlikdə əlavə tətbiq edilə bilər.'),
        ],
    ],

    'about' => [
        'quote' => 'Çox sürətli böyümə, sağlam bitki, yüksək məhsuldarlıq potensialı — həm bitkini, həm də istehsalçını məmnun edir.',
        'lead'  => 'Kobalt (Co) bitkilərin böyüməsi üçün əvəzolunmaz mikroelementdir: metabolizmdəki ferment və zülalların tərkib hissəsidir, azot fiksasiyasında mühüm rol oynayır və bitki sağlamlığına çoxşaxəli təsir göstərir.',
        'visible'  => 1,
        'sections' => [
            ['Kobaltın bitkidə rolu', '<ul>
                <li>Metabolizmdəki ferment və zülalların tərkib hissələrindən biridir.</li>
                <li>Azot fiksasiyasında mühüm rol oynayır; fiksasiya və nitrifikasiyada mütləq tələb olunur.</li>
                <li>Bir çox metal ionunun daşınmasında, yerləşməsində və mənimsənilməsində təsirlidir.</li>
                <li>DNT və RNT sintezi və əlaqəli fermentlərlə bağlıdır.</li>
                <li>Bitkilərdə zülal sintezinin əhəmiyyətli dərəcədə artmasına səbəb olur.</li>
                <li>Kök inkişafında çox təsirlidir.</li>
                <li>Toxuma kulturasında tinglərin inkişafında çox təsirlidir.</li>
                <li>Bitkinin böyümə sürətini, vegetativ və generativ hissələrdə ümumi kütlə artımını əhəmiyyətli dərəcədə artırır.</li>
            </ul>'],
            ['Streslərə qarşı davamlılıq', '<ul>
                <li>Bitkilərin quraqlığa davamlılığında çox yaxşı nəticələr verir.</li>
                <li>Abiotik streslərə qarşı tolerantlığın artmasına çoxşaxəli təsir göstərir.</li>
                <li>Co ilə işlənmiş toxumlar paxlalı bitkilərin duz stresinə davamlılığını dəstəkləyir.</li>
                <li>Bir çox mikroelement çatışmazlığından yaranan əlamətləri aradan qaldırmağa kömək edir.</li>
            </ul>'],
            ['Məhsulun saxlanması', 'Etilenlə əlaqəli komponentləri inhibə edərək meyvələrin davamlılığını artırır və kəsilmiş çiçəklərin saxlanma müddətini əhəmiyyətli dərəcədə uzadır.'],
        ],
    ],
];

require INC . '/product-page.php';
