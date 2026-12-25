<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Satürn 20-20-20+ME — product page content.
 * Source: florafaunabaku.com/az/mehsullar/saturn-20-20-20me (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'saturn-20-20-20me',
    'image_alt' => 'Satürn 20-20-20+ME gübrə qablaşdırması',

    'tags'   => [['Suda həll olan NPK', 'green'], ['Yarpaqdan və damlama ilə', 'pink']],
    'badges' => [['drop', 'Suda tez həll olur']],
    'lead'   => 'İstixanalar və bütün kənd təsərrüfatı bitkiləri üçün suda həll olan, yüksək keyfiyyətli NPK gübrəsi. Yarpaqdan, damcı və yağışlama suvarma ilə tətbiq olunur; mikroelementləri EDTA ilə şelatlaşdırılıb.',

    'npk' => [
        ['N', '20', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '20', 'Fosfor'],
        ['K<sub>2</sub>O', '20', 'Kalium'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Zn' => 'Sink'],
    'micro_note' => 'EDTA-şelatlı',

    'facts' => [
        ['flask', 'Doza', '200–300 q / 100 l su'],
        ['sprout', 'Üsul', 'Yarpaqdan və damlama'],
        ['calendar', 'İnterval', '7–15 gündə bir'],
    ],

    'benefits' => [
        ['sprout', 'Güclü kök və cücərmə', 'Toxumlanma və cücərməni stimullaşdırır, kök formalaşmasını və inkişafını sürətləndirir.'],
        ['blossom', 'Çiçəklənmə və meyvə bağlama', 'Yaxşı çiçəklənmə və meyvə bağlamasını təmin edir, yüksək məhsuldarlıq və keyfiyyət əldə etməyə kömək edir.'],
        ['shield', 'Soyuq və quraqlığa davamlılıq', 'Bitkinin soyuq və quraqlıq şəraitinə davamlılığını artırır.'],
        ['drop', 'Bütün suvarma sistemləri üçün', 'Suda tez həll olur — damcı, yağışlama və digər suvarma sistemlərində, hətta təyyarə ilə rahat tətbiq olunur.'],
        ['molecule', 'Təmiz, yüksək keyfiyyətli xammal', 'Kalium nitrat, MAP, DAP və karbamid kimi yüksək saflıqda xammaldan hazırlanır; xlor və biuret miqdarı çox aşağıdır.'],
        ['leaf', 'Fitotoksiklik qorxusu olmadan', 'Tövsiyə olunan dozalarda həssas bəzək bitkiləri də daxil olmaqla bütün bitkilərdə rahat istifadə edilir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '20%', 'sub' => [
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '5,9%'],
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '3,9%'],
                        ['Karbamid azotu (NH<sub>2</sub>-N)', '10,2%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Neytral ammonium sitratda və suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '20%', 'sub' => [
                        ['Suda həll olan P<sub>2</sub>O<sub>5</sub>', '20%'],
                    ]],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '20%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',     'value' => '0,01%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',    'value' => '0,004%', 'edta' => true],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',  'value' => '0,04%',  'edta' => true],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)', 'value' => '0,02%',  'edta' => true],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',   'value' => '0,03%',  'edta' => true],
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
            'Makro və mikroelementlərin hamısı suda həll olur.',
            'Xlorun miqdarı: 0,21%.',
            'Bir çox pestisid və gübrə ilə qarışdırıla bilər, lakin yüksək qələvili qarışıqlarla istifadəsi tövsiyə edilmir.',
        ],
    ],

    'application' => [
        'intro'  => 'Əsas doza <strong>200 q / 100 litr su</strong>, bəzi bitkilərdə 300 q-a qədər. Torpaq analizində müəyyən olunan NPK ehtiyacına uyğun olaraq damcı suvarma ilə və ya birbaşa torpağa da verilir.',
        'groups' => [
            [
                'id' => 'grain', 'filter' => 'Dənli bitkilər', 'icon' => 'wheat',
                'title' => 'Dənli bitkilər',
                'crops' => ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                'dose' => '200 q', 'count' => '1–3 dəfə',
                'how' => 'Kollanma (tillənmə) mərhələsindən etibarən yarpaqdan tətbiq olunur.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'industrial', 'filter' => 'Texniki və kökümeyvəli', 'icon' => 'sprout',
                'title' => 'Texniki və kökümeyvəli bitkilər',
                'crops' => ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Araxis', 'Kök'],
                'dose' => '200–300 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir. Eyni dozalarla birbaşa torpağa və ya damcı suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun davam etdirilir.',
                'methods' => ['Yarpaqdan', 'Damlama', 'Torpaqdan'],
            ],
            [
                'id' => 'fodder', 'filter' => 'Qarğıdalı və yem', 'icon' => 'leaf',
                'title' => 'Qarğıdalı, günəbaxan və yem bitkiləri',
                'crops' => ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Paxlalı yem bitkiləri', 'Yonca', 'Çəmən'],
                'dose' => '200 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq olunur.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'veg', 'filter' => 'Tərəvəz və bostan', 'icon' => 'tomato',
                'title' => 'Tərəvəz və bostan bitkiləri',
                'crops' => ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qabaq', 'Yemiş', 'Qarpız', 'Bamya', 'Pırasa'],
                'dose' => '200–300 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir. Eyni dozalarla birbaşa torpağa və ya damcı suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun davam etdirilir.',
                'methods' => ['Yarpaqdan', 'Damlama', 'Torpaqdan'],
            ],
            [
                'id' => 'leafy', 'filter' => 'Yarpaqlı və paxlalı', 'icon' => 'strawberry',
                'title' => 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                'crops' => ['Kahı', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'İspanaq', 'Tərə', 'Roka', 'Cəfəri', 'Nanə', 'Qulançar', 'Şüyüd', 'Turp', 'Enginar (artişok)', 'Çiyələk', 'Mərcimək', 'Noxud', 'Vika (yem bitkisi)', 'Mayaotu', 'Paxla', 'Lobya', 'Kəsmə çiçək bitkiləri'],
                'dose' => '200 q', 'count' => '1–4 dəfə',
                'how' => 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir; ehtiyaca görə 7–15 gün fasilə ilə təkrarlanır.',
                'methods' => ['Yarpaqdan'],
            ],
            [
                'id' => 'fruit', 'filter' => 'Meyvə bağları', 'icon' => 'apple',
                'title' => 'Meyvə bağları və üzüm',
                'crops' => ['Alma', 'Armud', 'Şaftalı', 'Ərik', 'Albalı', 'Üzüm', 'Sitrus meyvələri', 'Heyva', 'Fındıq', 'Püstə', 'Nar', 'Zeytun', 'Əncir', 'Banan', 'Avokado', 'Kivi', 'Gavalı', 'Qoz', 'Qızılgül'],
                'dose' => '200 q', 'count' => '1–4 dəfə',
                'how' => 'Ting əkildikdən sonra aktiv böyümə dövründə tətbiq olunur. Yaşlı ağaclarda doza 2 qatına qədər artırıla bilər.',
                'methods' => ['Yarpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Suda tez həll olma xüsusiyyəti hər cür suvarma sistemində, hətta təyyarə ilə belə rahat istifadə imkanı verir.',
        'lead'  => 'SATÜRN 20-20-20+ME xüsusilə istixana şəraitində və digər bütün kənd təsərrüfatı bitkiləri üçün nəzərdə tutulmuş, suda həll olan yüksək keyfiyyətli yarpaq və damcı suvarma gübrələri seriyasıdır. Bu məhsullar ən yüksək keyfiyyətli mənbələrdən əldə edilmiş xammal istifadə edilməklə hazırlanır.',
        'visible'  => 1,
        'sections' => [
            ['Yüksək saflıqda xammal', 'SATÜRN gübrələrinin istehsalında istifadə edilən kalium nitrat (KNO<sub>3</sub>), monoammonium fosfat (MAP), diammonium fosfat (DAP) və karbamid kimi kimyəvi birləşmələr texniki xüsusiyyətləri və saflıq dərəcələri ilə fərqlənən yüksək keyfiyyətli maddələrdir. Bu birləşmələr bir-biri ilə uyğunsuz maddələrlə çirklənməyən və ağır metallar ehtiva etməyən təmiz maddələrdir; geniş çeşiddə kənd təsərrüfatı məhsullarında və çiçəkçilik sahəsində etibarla istifadə edilə bilər. Tərkibindəki EDTA xelatı sayəsində qida maddələri bitkilər tərəfindən asanlıqla qəbul edilir və bitki daxilində effektiv şəkildə daşınır. Xlor və biuret kimi arzuolunmaz birləşmələrin miqdarı çox aşağıdır. Suda tez həll olur.'],
            ['Bitkiyə təsiri', 'SATÜRN toxumlanma və cücərməni stimullaşdırır, kök formalaşmasını və inkişafını sürətləndirir. Bu da yaxşı çiçəklənmə və meyvə bağlamasını təmin edir, yüksək məhsuldarlıq və keyfiyyətli məhsul əldə etməyi stimullaşdırır, bitkinin soyuq və quraqlıq şəraitinə davamlılığını artırır. Bitkinin bütün inkişaf dövrü boyunca istifadəsi məsləhət görülür.'],
            ['Fitotoksiklik qorxusu olmadan', 'SATÜRN gübrələrində istifadə edilən bütün mikroelementlər tamamilə EDTA ilə xelatlaşdırılmışdır. Tövsiyə edilən dozalarda tətbiq edildikdə, həssas bəzək bitkiləri də daxil olmaqla bütün kənd təsərrüfatı məhsullarında fitotoksiklik qorxusu olmadan rahatlıqla istifadə edilə bilər.'],
            ['Qarışdırma və tətbiq üsulları', 'Bir çox pestisid və gübrə ilə qarışdırıla bilər, lakin yüksək qələvili qarışıqlarla istifadəsi tövsiyə edilmir. Yarpaqdan, damcı, yağışlama və digər suvarma sistemləri vasitəsilə, eləcə də birbaşa torpağa tətbiq edilə bilər. Suda asanlıqla həll olması hər cür suvarma avadanlığı ilə, hətta təyyarə ilə belə bütün suvarma sistemlərində rahat istifadə imkanı verir. Bu xüsusiyyətlər sayəsində istehsalçılar əldə etdikləri keyfiyyət və məhsuldarlıq artımından məmnun qalacaqlar.'],
        ],
    ],
];

require INC . '/product-page.php';
