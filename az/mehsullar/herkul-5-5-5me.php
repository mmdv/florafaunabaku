<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Herkül 5-5-5+ME — product page content.
 * Source: florafaunabaku.com/az/mehsullar/herkul-5-5-5me (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'herkul-5-5-5me',
    'image_alt' => 'Herkül 5-5-5+ME maye gübrə qabı',

    'tags'   => [['Maye gübrə', 'green'], ['NPK + Mikroelementlər', 'pink']],
    'badges' => [['drop', 'Maye forma']],
    'lead'   => 'Azot, fosfor və kalium ilə yanaşı mis, dəmir, manqan, bor, molibden və sink ilə zəngin maye gübrə. Vegetasiya dövründə və meyvə yetişmə dövründə, xüsusilə çiçək-meyvə dövründə tövsiyə olunur.',

    'npk' => [
        ['N', '5', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '5', 'Fosfor'],
        ['K<sub>2</sub>O', '5', 'Kalium'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Mo' => 'Molibden', 'Zn' => 'Sink'],
    'micro_note' => 'EDTA-şelatlı',

    'facts' => [
        ['flask', 'Doza', '100–300 ml / 100 l su'],
        ['sprout', 'Üsul', 'Yarpaqdan və damlama'],
        ['calendar', 'İnterval', 'Hər 15 gündə bir'],
    ],

    'benefits' => [
        ['fruit-drop', 'Meyvə tökülməsini azaldır', 'Meyvə tökülməsini minimuma endirir.'],
        ['star', 'Keyfiyyətli, dolğun meyvə', 'Meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir; iriliyi, forması və keyfiyyəti artır.'],
        ['sugar', 'Şəkər miqdarını artırır', 'Meyvədə şəkər nisbətini artırır.'],
        ['shield', 'Stress dövründə dəstək', 'Soyuq, istilik, nəm və qida çatışmazlığı stresi yaşayan bitkilərin qidalanmasını bərpa edir.'],
        ['blossom', 'Çiçəklənmə və tozlanma', 'Həssas çiçək dövründə bitkinin qidalanmasını və inkişafını sürətləndirir.'],
        ['molecule', 'EDTA-şelatlı mikroelementlər', 'Bütün metal iz elementləri şelatlaşdırılıb — qələvi torpaqlarda belə bitki tərəfindən asanlıqla mənimsənilir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '5%', 'sub' => [
                        ['Nitrat azotu', '1%'],
                        ['Ammonium azotu', '1%'],
                        ['Karbamid azotu', '3%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '5%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '5%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',       'value' => '0,05%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',      'value' => '0,05%', 'edta' => true],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',    'value' => '0,05%', 'edta' => true],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)',   'value' => '0,05%', 'edta' => true],
                    ['sym' => 'Mo', 'name' => 'Molibden (Mo)', 'value' => '0,005%'],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',     'value' => '0,05%', 'edta' => true],
                ],
            ],
        ],
        'ph' => [
            ['Cu', 5, 9],
            ['Fe', 4, 6],
            ['Mn', 4, 11],
            ['Zn', 3, 7],
        ],
        'notes' => [
            'Mis (Cu), dəmir (Fe), manqan (Mn), sink (Zn) — hamısı tamamilə EDTA ilə şelatlaşdırılmışdır.',
            'Biuret miqdarı aşağıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Bütün bitkilər üçün doza <strong>100–300 ml / 100 litr su</strong>. Bitkinizi tapın və tətbiq sayına baxın.',
        'groups' => [
            [
                'id' => 'fruit', 'filter' => 'Meyvə və texniki', 'icon' => 'apple',
                'title' => 'Meyvə, üzüm və texniki bitkilər',
                'crops' => ['Alma', 'Armud', 'Şaftalı', 'Ərik', 'Albalı', 'Üzüm', 'Sitrus meyvələri', 'Heyva', 'Fındıq', 'Püstə', 'Günəbaxan', 'Pambıq', 'Nar'],
                'dose' => '100–300 ml', 'count' => '2–4 dəfə',
                'how' => 'Vegetasiya başlanğıcından etibarən hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'veg', 'filter' => 'Tərəvəz və bostan', 'icon' => 'tomato',
                'title' => 'Tərəvəz, bostan və paxlalılar',
                'crops' => ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar', 'Şəkər çuğunduru', 'Qovun', 'Qarpız', 'Lobya', 'Fıstıq', 'Soğan', 'Sarımsaq', 'Mərcimək', 'Noxud', 'Fidanlar'],
                'dose' => '100–300 ml', 'count' => '2–4 dəfə',
                'how' => 'Vegetasiya başlanğıcından etibarən hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'berry', 'filter' => 'Çiyələk və yarpaqlı', 'icon' => 'strawberry',
                'title' => 'Çiyələk və yarpaqlı tərəvəzlər',
                'crops' => ['Çiyələk', 'Kahı', 'İspanaq', 'Enginar (artişok)'],
                'dose' => '100–300 ml', 'count' => '2–3 dəfə',
                'how' => 'Fidan əkinindən 2–3 həftə sonra başlayaraq hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'flower', 'filter' => 'Gül-çiçək və tütün', 'icon' => 'flower',
                'title' => 'Gül-çiçək və tütün',
                'crops' => ['Qərənfil', 'Qızılgül', 'Xrizantema', 'Gerbera', 'Tütün'],
                'dose' => '100–300 ml', 'count' => '1–3 dəfə',
                'how' => 'Böyümə və inkişafın ilk dövrlərindən etibarən ehtiyaca görə yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'grain', 'filter' => 'Dənli bitkilər', 'icon' => 'wheat',
                'title' => 'Dənli bitkilər',
                'crops' => ['Buğda', 'Arpa', 'Qarğıdalı', 'Çəltik'],
                'dose' => '100–300 ml', 'count' => '1–3 dəfə',
                'how' => 'Yarpaqdan tətbiq edilir.',
                'methods' => ['Yarpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Yüksək məhsuldar və keyfiyyətli məhsul yalnız N, P, K gübrələmə ilə deyil, həm də bitkilərin ehtiyac duyduğu mikroelementləri tam və vaxtında ödəməklə mümkündür.',
        'lead'  => 'Herkül 5-5-5+ME tərkibində əsas bitki qida maddələri olan azot, fosfor və kalium ilə birlikdə mis, dəmir, manqan, bor, molibden və sink kimi əsas elementlərə sahib zəngin məzmunlu <strong>maye</strong> gübrədir. Bu xüsusiyyəti ilə həm vegetasiya dövründə, həm də məhsul səmərəliliyinə yönəlik, meyvələrin yetişmə dövrlərində tövsiyə edilən əhəmiyyətli bir qida həllidir.',
        'visible'  => 1,
        'sections' => [
            ['Meyvə dövrü və stress halları', 'Meyvə tökülməsini minimuma endirir. Meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir. Meyvədə şəkər nisbətini artırır. Herkül xüsusilə çiçək-meyvə dövründə, bitkinin qidalanma stressi yaşadığı (soyuq, istilik, nəm, qida çatışmazlığı, qida alınmaması və s.) hallarda tətbiq edilən bir məhsuldur. Tərkibində bir çox bitki qidası daşıyıcısı, inkişaf etdirici və ifrazatı təşviq edici maddələr var.'],
            ['Çiçəklənmə və tozlanma', 'Çiçəkli bitkilərdə çiçək dövrləri (polen əmələ gəlməsi, tozlanma) çox həssasdır. Bitkidə yaranan hər hansı stress (hava, qida çatışmazlığı, daşınmaması və s.) nəticəsində polen əmələ gəlməsi qeyri-kafi olduğu üçün tozlanma da yetərsiz olur. Tozlanma normal olsa belə, meyvənin böyüklüyü, forması və rəngi normal olmaya bilər. Bu səbəbdən Herkül tətbiq olunduğu hər dövrdə bitkinin qidalanmasını, daha sonra isə inkişafını (yarpaq, tumurcuq, çiçək, meyvə, kök) sürətləndirərək bitkinin tam qidalanmasını təmin edir.'],
            ['Niyə mikroelementlər vacibdir?', 'Yüksək məhsuldar və keyfiyyətli məhsul yalnız N, P, K gübrələmə ilə deyil, həm də bitkilərin ehtiyac duyduğu mikroelementləri tam və vaxtında ödəməklə mümkündür. Mikroelementlər əsas qida maddələri (azot, fosfor, kalium) ilə birlikdə işləyir və bitkidə yüksək səmərəlilik və keyfiyyət yaradacaq infrastruktur yaradır. Bütün metal iz elementləri EDTA ilə şelatlaşdırılmışdır. Bu səbəbdən qələvi torpaqlarda belə bitki orqanizminə asanlıqla daxil olur. Makromolekullar torpağa və yarpaqlara yapışır, bitki tərəfindən asanlıqla qəbul edilir.'],
        ],
    ],
];

require INC . '/product-page.php';
