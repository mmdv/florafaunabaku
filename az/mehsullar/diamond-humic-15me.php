<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Diamond Humic 15+ME — product page content.
 * Source: florafaunabaku.com/az/mehsullar/diamond-humic-15me (composition, description, application table).
 * NOTE: the live composition table says pH 6,5–8,5 while the description says pH 4–5. The description's
 * value is used here; to be confirmed.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, bool $soil, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => array_values(array_filter([['Yarpaqdan / 100 l su', '75–100 q'], $soil ? ['Torpaqdan / da', '1 kq (1000 l su ilə)'] : null, ['Tətbiq sayı', '1–4 dəfə']])),
    'how' => $how, 'methods' => $soil ? ['Yarpaqdan', 'Damlama', 'Torpaqdan'] : ['Yarpaqdan'],
];

$product = [
    'slug'      => 'diamond-humic-15me',
    'image_alt' => 'Diamond Humic 15+ME humik turşu',

    'tags'   => [['Maye humik + fulvik turşu', 'green'], ['Torpaq yaxşılaşdırıcı', 'pink']],
    'badges' => [['leaf', 'Leonarditdən, təbii mənşəli']],
    'lead'   => 'Leonarditdən əldə edilən, 15% humik və fulvik turşu və EDTA-şelatlı mikroelementlər ehtiva edən maye torpaq yaxşılaşdırıcı. Kök inkişafını təşviq edir, torpağın strukturunu və qida elementlərinin mənimsənilməsini yaxşılaşdırır.',

    'npk' => [
        ['HA+FA', '15', 'Humik + fulvik turşu'],
        ['Üzvi', '10', 'Üzvi maddə'],
        ['N', '1', 'Azot'],
        ['K<sub>2</sub>O', '2', 'Kalium'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Zn' => 'Sink'],
    'micro_note' => 'EDTA-şelatlı',

    'facts' => [
        ['flask', 'Yarpaqdan', '75–100 q / 100 l su'],
        ['sprout', 'Torpaqdan', '1 kq / da'],
        ['calendar', 'Tətbiq sayı', '1–4 dəfə'],
    ],

    'benefits' => [
        ['sprout', 'Kök inkişafı', 'Kökləndirici təsir göstərir; köçürülmüş və stres keçirmiş şitillərin tez kök atmasını və inkişafını təmin edir.'],
        ['layers', 'Torpaq strukturu', 'Gilli torpaqları yumşaldır, dənəvər struktur yaradır, hava və su keçiriciliyini artırır, kəltənləşmənin qarşısını alır.'],
        ['drop', 'Su tutma qabiliyyəti', 'Öz çəkisinin 15–20 qatı qədər su saxlayır, quraqlığa davamlılığı artırır və suvarmanı daha səmərəli edir.'],
        ['shield', 'Şoranlığa qarşı', 'Duzların toplanmasının qarşısını alır, şoranlığı azaldır — şorakət torpaqların yaxşılaşdırılmasında istifadə olunur.'],
        ['molecule', 'Qida elementlərinin mənimsənilməsi', 'Azot, fosfor, kalium, dəmir, sink kimi elementlərin bitkilər tərəfindən asan mənimsənilməsini təmin edir.'],
        ['leaf', 'Torpaq mikroorqanizmləri', 'Torpaq mikroorqanizmlərinin çoxalmasını təmin edir, sahədə qalan küləşin (anızın) tez parçalanmasını sürətləndirir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Üzvi maddə və makroelementlər',
                'rows'  => [
                    ['sym' => 'ÜM', 'name' => 'Üzvi maddə', 'value' => '10%'],
                    ['sym' => 'HA', 'name' => 'Ümumi (humik + fulvik) turşu', 'value' => '15%'],
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '1%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '2%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',     'value' => '0,01%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',    'value' => '0,1%',  'edta' => true],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',  'value' => '0,5%',  'edta' => true],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)', 'value' => '0,1%',  'edta' => true],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',   'value' => '0,03%', 'edta' => true],
                ],
            ],
        ],
        'ph' => [
            ['Cu', 3, 8],
            ['Fe', 3, 8],
            ['Mn', 3, 8],
            ['Zn', 2, 9],
        ],
        'notes' => [
            'Tərkibində humik və fulvik turşularla yanaşı ulmik turşu da var.',
            'Tərkibində natrium yoxdur.',
            'Torpaqdan və yarpaqdan tətbiq edilə bilər; damcı suvarma ilə verilən preparatların təsirini pozmur.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan <strong>75–100 q / 100 litr su</strong>. Bəzi bitkilərdə torpaqdan (yağışlama ilə) <strong>1 kq / da</strong>, 1000 litr su ilə.',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər', ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                false, 'Cücərmə mərhələsindən etibarən tətbiq olunur.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Yer fındığı', 'Kök'],
                true, 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir. Eyni dozalarla birbaşa torpağa və ya damcı suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun davam etdirilir.'),
            $app('fodder', 'Qarğıdalı və yem', 'leaf', 'Qarğıdalı, günəbaxan və yem bitkiləri',
                ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Yağlı kələm (kolza)', 'Yonca', 'Çəmən'],
                false, 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan bitkiləri',
                ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qabaq', 'Yemiş', 'Qarpız', 'Bamya', 'Pırasa'],
                true, 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir. Eyni dozalarla birbaşa torpağa və ya damcı suvarma ilə 7–15 gün fasilə ilə, torpaq analizinə görə NPK ehtiyacına uyğun davam etdirilir.'),
            $app('leafy', 'Yarpaqlı və paxlalı', 'strawberry', 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                ['Kahı', 'Kərəviz', 'Brokkoli', 'Gül kələmi', 'İspanaq', 'Turp', 'Enginar', 'Çiyələk', 'Noxud', 'Paxla', 'Lobya', 'Bəzək bitkiləri'],
                false, 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir; lazım gəldikdə 7–15 gün fasilə ilə təkrarlanır.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları və üzüm',
                ['Alma', 'Armud', 'Şaftalı', 'Ərik', 'Albalı', 'Üzüm', 'Nar', 'Heyva', 'Fındıq', 'Zeytun', 'Kivi', 'Qoz', 'Gül'],
                false, 'Fidan əkimindən sonra aktiv böyümə dövründə tətbiq olunur. Yaşlı ağaclarda doza 2 qatına qədər artırıla bilər.'),
        ],
    ],

    'about' => [
        'quote' => 'Öz çəkisinin 15–20 qatı qədər suyu saxlamaq qabiliyyətinə malikdir.',
        'lead'  => 'Kənd təsərrüfatı üçün yararlı torpaqlarda üzvi maddənin miqdarı orta hesabla 3,5–4% olmalı olduğu halda, ölkəmizin torpaqlarında bu göstərici 1,5–2% civarındadır. Bunun əsas səbəbi əsrlər boyu torpaqdan daim qida maddələri götürüb ona kifayət qədər geri qaytarmamağımızdır. Süni gübrələrlə torpağa mineral maddələr verilərkən eyni zamanda tonlarla əhəng də torpağa daxil olur. İllər ərzində yorulan torpağın pH-ı 7,5–8-dən yuxarı qalxdıqda torpağın məhsuldarlığı və bitkilərin qida maddələrindən istifadə qabiliyyəti əhəmiyyətli dərəcədə azalır. Bu vəziyyətin aradan qaldırılmasının əsas yollarından biri humik və fulvik turşular ehtiva edən üzvi torpaq yaxşılaşdırıcılarından istifadə etməkdir.',
        'visible'  => 1,
        'sections' => [
            ['Diamond Humic nədir?', 'DIAMOND HUMIC 15+ME maye humik və fulvik turşular, həmçinin EDTA ilə xelatlaşdırılmış mikroelementlər ehtiva edir. Tamamilə təbii tərkibə malik məhsul bitki qalıqlarının minlərlə il ərzində torpaqda parçalanması nəticəsində əmələ gələn leonarditdən əldə edilir və yüksək kation mübadiləsi tutumunun üstünlüklərindən istifadə edir. Tərkibində humik və fulvik turşularla yanaşı ulmik turşu da var — ulmik turşu hormonlar kimi bitki inkişafını təşviq edir.'],
            ['Torpağa və bitkiyə təsiri', 'Həm torpaqdan, həm də yarpaqdan tətbiq edilə bilən yüksək keyfiyyətli humik turşu məhsuludur. Kök inkişafını təşviq edir (kökləndirici təsir göstərir), torpaq mikroorqanizmlərinin çoxalmasını təmin edir, sahədə qalan anızın qısa müddətdə parçalanmasını sürətləndirir. Azot, fosfor, kalium, dəmir, sink kimi elementlərin bitkilər tərəfindən asanlıqla mənimsənilməsini təmin edir, gilli torpaqların strukturunu yüngülləşdirir. Torpaqda duzların toplanmasının qarşısını alır və şoranlığı azaldır — şorakət torpaqların yaxşılaşdırılmasında istifadə olunan yüksək keyfiyyətli torpaq yaxşılaşdırıcısıdır. Kök və yumrulu bitkilər (şəkər çuğunduru, kartof, soğan, sarımsaq, kök, turp, kərəviz və s.) başda olmaqla bütün bitkilərə yarpaqdan tətbiq edildikdə məhsuldarlığı əhəmiyyətli dərəcədə artırır, şəkər çuğundurunda şəkər miqdarını yüksəldir.'],
            ['Aşağı pH-ın üstünlüyü', 'Diamond Humic-in pH-ı 4–5 civarındadır, digər humik turşu məhsullarında isə bu göstərici 11–12-dir. Ona görə də digər humik turşular damcı suvarma ilə verilən gübrələrlə birlikdə tətbiq edildikdə dəmir, sink, manqan, fosfor və bor kimi elementlərin mənimsənilməsinə mane ola bilər, Diamond Humic isə əksinə, bu elementlərin mənimsənilməsini artırır və damcı suvarma ilə verilən preparatların təsirini pozmur. Tərkibində natrium olmadığından daha çox qida elementini xelatlaşdırır. Kökləri stimullaşdıran maddələr aşağı pH şəraitində daha yaxşı təsir göstərdiyindən köklər daha yaxşı stimullaşdırılır və daha effektiv inkişaf edir. Stres keçirmiş və köçürülmüş şitillərin qısa müddətdə kök atmasında və inkişafında son dərəcə təsirlidir.'],
            ['Torpağa faydaları', '<ul>
                <li><strong>Torpağın strukturunu yaxşılaşdırır.</strong> Gil mineralları ilə birləşərək dənəvər struktur yaradır, hava və su keçiriciliyini artırır, kəltənləşmənin və sıxlaşmanın qarşısını alır, səmərəsiz gilli torpaqları münbit torpağa çevirir.</li>
                <li><strong>Havalanmanı yaxşılaşdırır.</strong> Köklərin daha yaxşı havalanmasını təmin edir, yorulmuş torpaqların münbitliyini bərpa etməyə kömək edir.</li>
                <li><strong>Su tutma qabiliyyətini artırır.</strong> Öz çəkisinin 15–20 qatı qədər su saxlayır, torpaqdakı suyu tənzimləyir, quraqlığa davamlılığı artırır və daha az su ilə səmərəli suvarmaya şərait yaradır.</li>
                <li><strong>Əlverişli toxum yatağı yaradır.</strong></li>
                <li><strong>Eroziyanı azaldır.</strong> Torpaq kolloidlərinin bir-birinə yapışma qabiliyyətini artırır.</li>
                <li><strong>Torpağın rəngini tündləşdirir.</strong> Bununla daha çox günəş enerjisi udulur.</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
