<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Calcium Pro 16 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/calcium-pro-16 (composition, description, application table).
 * NOTE: for vegetables the live table header says "300-400 cc/da" but the text says "300-400 qr/da" — grams used here.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, array $stats, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => $stats, 'how' => $how, 'methods' => ['Yarpaqdan'],
];
$foliar = [['Doza / 100 l su', '200 q'], ['Tətbiq sayı', '1–2 dəfə, zərurət olduqda']];
$fruiting = [['Doza / da', '300–400 q'], ['Tətbiq sayı', '2–4 dəfə, 7–15 gün fasilə ilə']];

$product = [
    'slug'      => 'calcium-pro-16',
    'image_alt' => 'Calcium Pro 16 kalsium nitrat məhlulu',

    'tags'   => [['Kalsium nitrat məhlulu', 'green'], ['Yarpaqdan və fertiqasiya ilə', 'pink']],
    'badges' => [['drop', 'Tamamilə suda həll olur']],
    'lead'   => 'Nitrat azotu və kalsiumu bir arada birləşdirən maye kalsium nitrat gübrəsi. Hüceyrə divarını möhkəmləndirir, məhsulun keyfiyyətini və saxlama müddətini artırır.',

    'npk' => [
        ['N', '8,1', 'Azot'],
        ['CaO', '16', 'Kalsium'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '200 q / 100 l su'],
        ['sprout', 'Meyvə dövründə', '300–400 q / da'],
        ['calendar', 'Tətbiq sayı', '1–4 dəfə'],
    ],

    'benefits' => [
        ['shield', 'Möhkəm hüceyrə divarı', 'Hüceyrə divarını möhkəmləndirir — bitki xəstəlik və zərərvericilərə qarşı daha davamlı olur.'],
        ['calendar', 'Uzun saxlama müddəti', 'Məhsulun keyfiyyət göstəricilərini artırır və bazarda saxlanma müddətini uzadır.'],
        ['sprout', 'Sürətli inkişaf', 'Nitrat azotu sürətli və gözlə görünən inkişaf yaradır; torpağa bağlanmır və hər an bitki üçün əlçatandır.'],
        ['tomato', 'Kalsium çatışmazlığına qarşı', 'Pomidorda çiçək ucu çürüməsi, xiyarda uc yanığı, kartofda daxili pas ləkəsi kimi kalsium çatışmazlığı əlamətlərinə qarşı istifadə olunur.'],
        ['layers', 'Torpağı yaxşılaşdırır', 'Gil hissəciklərinin parçalanmasına kömək edir, torpağı daha məsaməli, hava və su keçirici edir.'],
        ['drop', 'Qalıq qoymur', 'Kalsium və nitrat eyni anda mənimsənildiyi üçün kök zonasında qalıq əmələ gəlmir; bütün fertiqasiya sistemlərinə uyğundur.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makro və ikinci dərəcəli elementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '8,1%', 'sub' => [
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '8,0%'],
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '0,1%'],
                    ]],
                    ['sym' => 'Ca', 'name' => 'Suda həll olan kalsium oksid (CaO)', 'value' => '16%'],
                ],
            ],
        ],
        'notes' => [
            'Xlor miqdarı: 0,07%.',
            'Damcı və yağışlama ilə tətbiqdə təkbaşına verilməlidir: kükürdlü və fosforlu gübrələrlə birlikdə istifadə olunmamalıdır.',
            'Bitki mühafizə vasitələri (zərai dərmanlar) ilə qarışdırılmamalıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>200 q / 100 litr su</strong>. Tərəvəz və meyvə bağlarında meyvə inkişafı dövründə <strong>300–400 q / da</strong>.',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər',
                ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                $foliar, 'Zərurət olduqda, əkindən etibarən tətbiq edilir.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Yer fındığı', 'Yerkökü'],
                $foliar, 'Zərurət olduqda, meyvə inkişafı dövründə tətbiq edilir.'),
            $app('fodder', 'Qarğıdalı və yem', 'leaf', 'Qarğıdalı, günəbaxan və yem bitkiləri',
                ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Yonca', 'Qazon'],
                $foliar, 'Zərurət olduqda, meyvə inkişafı dövründə tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan bitkiləri',
                ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qarpız', 'Yemiş', 'Qabaq', 'Balqabaq'],
                $fruiting, 'Meyvə inkişafı dövründə tətbiq olunur.'),
            $app('leafy', 'Yarpaqlı və paxlalı', 'strawberry', 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                ['Kahı', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'Roka', 'İspanaq', 'Cəfəri', 'Nanə', 'Qulançar', 'Mayaotu', 'Turp', 'Enginar', 'Mərcimək', 'Noxud', 'Çiyələk', 'Paxla', 'Fidanlar', 'Qarox', 'Dekorativ bitkilər'],
                $foliar, 'Zərurət olduqda, meyvə inkişafı dövründə tətbiq edilir.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları və üzüm',
                ['Alma', 'Armud', 'Qaysı', 'Şaftalı', 'Üzüm', 'Mandalin', 'Heyva', 'Fındıq', 'Fıstıq', 'Zeytun', 'Əncir', 'Avokado', 'Banan', 'Kivi', 'Alça', 'Qoz', 'Gül'],
                $fruiting, 'Meyvə inkişafı dövründə tətbiq olunur.'),
        ],
    ],

    'about' => [
        'quote' => 'Kalsium bitkilər tərəfindən azot və kaliumdan sonra ən çox istifadə edilən qida maddəsidir.',
        'lead'  => 'Kalsium nitrat bitkilər üçün vacib olan iki əsas qida elementini — nitrat azotunu və kalsiumu — özündə birləşdirir. Bitkilər kalsium və nitratı eyni anda mənimsədiyi üçün, digər gübrələrdə olduğu kimi kök zonasında qalıq əmələ gəlmir.',
        'visible'  => 1,
        'sections' => [
            ['Nitrat azotunun üstünlüyü', '<p>Nitrat formasındakı azot bitkilərin ən çox üstünlük verdiyi azot formasıdır və kalsiumla birlikdə digər qida maddələrinin də mənimsənilməsinə kömək edir. Xüsusilə gil torpaqlarda ammonium azotu torpaq hissəcikləri tərəfindən tutulur və bitki üçün müvəqqəti olaraq əlçatmaz olur, nitrat azotu isə torpaqda bağlanmır — bitkinin azot ehtiyacı tez ödənilir.</p>
            <ul>
                <li>Bitkidə sürətli və gözlə görünən inkişaf yaradır.</li>
                <li>Uçucu deyil və torpaq hissəciklərinə bağlanmır, buna görə hər an bitki üçün əlçatandır.</li>
                <li>Bütün bağ bitkiləri və əsas kənd təsərrüfatı bitkiləri üçün üstünlük verilən azot mənbəyidir.</li>
                <li>Kalium, kalsium və maqnezium kimi kationların mənimsənilməsini təşviq edir.</li>
            </ul>'],
            ['Kalsiumun rolu', '<p>Kalsium bitkilərin çox istifadə etdiyi makroelement və hüceyrə divarının əsas struktur elementidir. Torpaqda çox vaxt bitkinin istifadə edə bilməyəcəyi formada olur, bitki daxilində isə hərəkət qabiliyyəti çox zəifdir.</p>
            <ul>
                <li>Hüceyrə divarını möhkəmləndirir — daha keyfiyyətli, uzunömürlü və bazar dəyəri yüksək məhsul alınır.</li>
                <li>Möhkəm hüceyrə divarı bitkini xəstəlik və zərərvericilərə qarşı daha davamlı edir.</li>
                <li>Yüksək məhsuldarlıq üçün optimal kök inkişafını təmin edir.</li>
            </ul>'],
            ['Kalsium çatışmazlığının əlamətləri', '<ul>
                <li>Pomidorda çiçək ucu çürüməsi</li>
                <li>Xiyarda uc yanığı</li>
                <li>Kartofda daxili pas ləkəsi</li>
            </ul>
            <p>Kalsium bitkiyə passiv şəkildə, transpirasiya (buxarlanma) prosesi ilə daxil olduğu üçün, bitkinin kalsiuma ehtiyacı olan dövrdə kök zonasında tamamilə suda həll olan, əlçatan kalsiumun olması vacibdir.</p>'],
            ['Torpağa təsiri', 'Kalsium nitrat yalnız bitki qidası deyil, həm də torpağı yaxşılaşdıran xüsusiyyətə malikdir. Torpaqda gil mineralları tərəfindən tutulmuş digər qida maddələrinin bitki üçün yararlı olmasını təmin edir. Suda həll olan kalsium gil hissəciklərinin parçalanmasına və torpağın daha məsaməli, hava və su keçirici olmasına kömək edir.'],
            ['İstifadə qaydası', 'Tamamilə suda həll olan maye azot və kalsium gübrəsidir və bütün fertiqasiya sistemlərində istifadəyə uyğundur. Xüsusilə damcı və yağışlama suvarma sistemləri ilə tətbiq edildikdə təkbaşına verilməlidir: kükürdlü və fosforlu gübrələrlə birlikdə istifadə olunmamalı, bitki mühafizə vasitələri ilə qarışdırılmamalıdır. Məhsulun keyfiyyət göstəricilərini artırır və bazarda saxlanma müddətini uzadır.'],
        ],
    ],
];

require INC . '/product-page.php';
