<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Uranüs 1512 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/uranus-1512 (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'uranus-1512',
    'image_alt' => 'Uranüs 1512 maye orqanomineral gübrə qabı',

    'tags'   => [['Maye orqanomineral NPK', 'green'], ['Üzvi əkinçiliyə yararlı', 'pink']],
    'badges' => [['leaf', 'Təbii mənşəli qida maddələri']],
    'lead'   => '15% üzvi maddə ilə zəngin, NPK tərkibli maye orqanomineral gübrə. Azot dörd formada bərabər paylanıb, bütün qida maddələri bitki tərəfindən asan mənimsənilən formadadır.',

    'npk' => [
        ['N', '4', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '4', 'Fosfor'],
        ['K<sub>2</sub>O', '4', 'Kalium'],
        ['Üzvi', '15', 'Üzvi maddə'],
    ],

    'facts' => [
        ['flask', 'Doza', '100–400 q / 100 l su'],
        ['sprout', 'Üsul', 'Yarpaqdan və damlama'],
        ['calendar', 'İnterval', '7–15 gündə bir'],
    ],

    'benefits' => [
        ['leaf', 'Təbii mənşəli, qalıq qoymur', 'Tərkibindəki qida maddələri təbii mənşəlidir və qalıq qoymur — üzvi əkinçilikdə rahatlıqla istifadə edilə bilər.'],
        ['fruit-drop', 'Meyvə tökülməsini azaldır', 'Meyvə tökülməsini minimuma endirir, meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir.'],
        ['sugar', 'Şəkər miqdarını artırır', 'Meyvədə şəkər nisbətini artırır.'],
        ['grape', 'Üzüm və üzüm yarpağı üçün', 'Yarpaqlara canlılıq, irilik, rəng və keyfiyyət qazandırdığı üçün üzüm və üzüm yarpağı istehsalında xüsusilə üstünlük verilir.'],
        ['shield', 'Stress dövründə dəstək', 'Soyuq, istilik, nəm və qida çatışmazlığı stresi yaşayan bitkilərin qidalanmasını bərpa edir.'],
        ['blossom', 'Çiçəklənmə və tozlanma', 'Həssas çiçək dövründə bitkinin qidalanmasını və inkişafını sürətləndirir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Üzvi maddə və makroelementlər',
                'rows'  => [
                    ['sym' => 'ÜM', 'name' => 'Üzvi maddə', 'value' => '15%'],
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '4%', 'sub' => [
                        ['Üzvi azot', '1%'],
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '1%'],
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '1%'],
                        ['Karbamid azotu (NH<sub>2</sub>-N)', '1%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Ümumi fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '4%', 'sub' => [
                        ['Suda həll olan P<sub>2</sub>O<sub>5</sub>', '4%'],
                    ]],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '4%'],
                ],
            ],
        ],
        'notes' => [
            'Xlor (Cl) miqdarı: 0,18% — icazə verilən minimum səviyyədə.',
            'pH: 3–5.',
            'Bütün təbii qida maddələri və NPK bitki tərəfindən asan mənimsənilən formadadır.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza bitki qrupuna görə <strong>100–400 q / 100 litr su</strong>. Bəzi bitkilərdə torpaq analizində müəyyən olunan NPK ehtiyacına uyğun olaraq damcı suvarma ilə və ya birbaşa torpağa da verilir.',
        'groups' => [
            [
                'id' => 'grain', 'filter' => 'Dənli bitkilər', 'icon' => 'wheat',
                'title' => 'Dənli bitkilər',
                'crops' => ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                'dose' => '100–350 q', 'count' => '1–3 dəfə',
                'how' => 'Kollanma dövründən etibarən tətbiq olunur.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'industrial', 'filter' => 'Texniki və kökümeyvəli', 'icon' => 'sprout',
                'title' => 'Texniki və kökümeyvəli bitkilər',
                'crops' => ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Araxis', 'Kök'],
                'dose' => '300–400 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq olunur. Eyni dozalarla birbaşa torpağa və ya damlama suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun qidalandırmaya davam edilir.',
                'methods' => ['Yarpaqdan', 'Damlama', 'Torpaqdan'],
            ],
            [
                'id' => 'fodder', 'filter' => 'Qarğıdalı və yem', 'icon' => 'leaf',
                'title' => 'Qarğıdalı, günəbaxan və yem bitkiləri',
                'crops' => ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Paxlalı yem bitkiləri (kolza, korunga)', 'Yonca', 'Çəmən'],
                'dose' => '350 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq olunur.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'veg', 'filter' => 'Tərəvəz və bostan', 'icon' => 'tomato',
                'title' => 'Tərəvəz və bostan bitkiləri',
                'crops' => ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qabaq', 'Yemiş', 'Qarpız', 'Bamya', 'Pırasa'],
                'dose' => '200–400 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq olunur. Eyni dozalarla birbaşa torpağa və ya damlama suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun qidalandırmaya davam edilir.',
                'methods' => ['Yarpaqdan', 'Damlama', 'Torpaqdan'],
            ],
            [
                'id' => 'leafy', 'filter' => 'Yarpaqlı tərəvəz', 'icon' => 'leaf',
                'title' => 'Yarpaqlı tərəvəz və göyərti',
                'crops' => ['Kahı (marul)', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'İspanaq', 'Tərə', 'Roka', 'Cəfəri', 'Nanə', 'Qulançar', 'Mayaotu', 'Turp', 'Enginar (artişok)'],
                'dose' => '100–350 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq olunur; ehtiyaca görə 7–15 gün fasilə ilə təkrarlanır.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'fruit', 'filter' => 'Meyvə və giləmeyvə', 'icon' => 'apple',
                'title' => 'Meyvə, giləmeyvə və paxlalılar',
                'crops' => ['Çiyələk', 'Mərcimək', 'Noxud', 'Vika (yem bitkisi)', 'Paxla', 'Lobya', 'Bəzək bitkiləri', 'Alma', 'Armud', 'Şaftalı', 'Ərik', 'Gilas', 'Üzüm', 'Sitrus bitkiləri', 'Heyva', 'Fındıq', 'Püstə', 'Nar', 'Zeytun', 'Əncir', 'Banan', 'Avokado', 'Kivi', 'Alça', 'Qoz', 'Qızılgül'],
                'dose' => '150–350 q', 'count' => '1–4 dəfə',
                'how' => 'Ting əkinindən etibarən aktiv böyümə dövründə tətbiq olunur. Yaşlı ağaclarda doza 2 qatına qədər artırıla bilər.',
                'methods' => ['Yarpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Heç bir qalıq qoymadığından və tərkibindəki bütün qidalar təbii mənşəli olduğundan orqanik əkinçilikdə rahatlıqla istifadə edilə bilər.',
        'lead'  => 'Uranüs 1512 bir çox üzvi qida komponentini özündə cəmləşdirən NPK tərkibli maye orqanomineral gübrədir. Ümumi azot miqdarı 4%-dir və azot formaları çox bərabər paylanıb: 1% təbii (üzvi) azot, 1% ammonium azotu, 1% nitrat azotu və 1% karbamid azotu. Tərkibində tamamilə suda həll olan fosfor pentaoksid də balanslı şəkildə yer alır, kalium isə 4% nisbətində qida balansını tamamlayır. Xlorun miqdarı icazə verilən minimum səviyyədə — 0,18%-dir. Məhsulun tərkibindəki təbii qida maddələri və NPK-nın hamısı asan mənimsənilən formadadır.',
        'visible'  => 1,
        'sections' => [
            ['Meyvə dövrü və stress halları', 'Meyvə tökülməsini minimuma endirir. Meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir. Meyvədə şəkər nisbətini artırır. Uranüs xüsusilə çiçək-meyvə dövründə, bitkinin qidalanma stressi yaşadığı (soyuq, istilik, nəm, qida çatışmazlığı, qida alınmaması və s.) hallarda tətbiq edilən bir məhsuldur. Tərkibində bir çox bitki qidası daşıyıcısı, inkişaf etdirici və ifrazatı təşviq edici maddələr var.'],
            ['Üzüm və üzüm yarpağı üçün', 'Xüsusilə üzüm və üzüm yarpağı istehsal olunan yerlərdə məhsulun təbii mənşəli olması, yarpaqlara çox gözəl canlılıq, irilik, rəng və keyfiyyət qazandırdığı üçün ona çox üstünlük verilir.'],
            ['Çiçəklənmə və tozlanma', 'Çiçəkli bitkilərdə çiçək dövrləri (polen əmələ gəlməsi, tozlanma) çox həssasdır. Bitkidə yaranan hər hansı stress (hava, qida çatışmazlığı, daşınmaması və s.) nəticəsində polen əmələ gəlməsi qeyri-kafi olduğu üçün tozlanma da yetərsiz olur. Tozlanma normal olsa belə, meyvənin böyüklüyü, forması və rəngi normal olmaya bilər. Bu səbəbdən Uranüs tətbiq olunduğu hər dövrdə bitkinin qidalanmasını, daha sonra isə inkişafını (yarpaq, tumurcuq, çiçək, meyvə, kök) sürətləndirərək bitkinin tam qidalanmasını təmin edir.'],
        ],
    ],
];

require INC . '/product-page.php';
