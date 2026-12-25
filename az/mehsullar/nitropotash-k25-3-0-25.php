<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Nitropotash K25 3-0-25 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/nitropotash-k25-3-0-25 (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'nitropotash-k25-3-0-25',
    'image_alt' => 'Nitropotash K25 3-0-25 gübrə qabı',

    'tags'   => [['Azot + Kalium', 'green'], ['Yarpaqdan və torpaqdan', 'pink']],
    'badges' => [['drop', '100% suda həll olur']],
    'lead'   => 'Meyvə tutumundan məhsul yığımına qədər — kaliuma ən çox ehtiyac olan dövrdə bitkinin kalium tələbatını ödəyən azot-kalium gübrəsi. Meyvənin yetişməsini, rəng almasını və saxlama müddətini yaxşılaşdırır.',

    'npk' => [
        ['N', '3', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '0', 'Fosfor'],
        ['K<sub>2</sub>O', '25', 'Kalium'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–300 ml / 100 l su'],
        ['sprout', 'Torpaqdan', '0,5–2 l / da'],
        ['calendar', 'Tətbiq sayı', '2–5 dəfə'],
    ],

    'benefits' => [
        ['star', 'Yetişmə və rəng', 'Meyvənin yetkinləşməsində və özünəməxsus rəngini almasında yüksək effektivliyə malikdir.'],
        ['fruit-drop', 'Kiçik meyvə problemini həll edir', 'İnkişafın dayanması, yetişmənin ləngiməsi və kiçik meyvə formalaşması kimi problemləri aradan qaldırır.'],
        ['calendar', 'Daha uzun saxlama müddəti', 'Meyvə və tərəvəzlərin saxlama müddətini uzadır.'],
        ['drop', '100% həll olur', 'Qısa müddətdə gözə çarpan nəticə verir, tətbiq sistemlərində tıxanmaya səbəb olmur.'],
        ['shield', 'Xəstəliklərə qarşı müqavimət', 'Kalium çatışmazlığında bitkinin xəstəliklərə qarşı müqaviməti azalır — Nitropotash bu ehtiyacı qarşılayır.'],
        ['sprout', 'Möhkəm gövdə və inkişaf', 'Azot möhkəm gövdə quruluşu yaradır, fotosintezdə və vegetativ inkişafda açar rol oynayır.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '3%', 'sub' => [
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '3%'],
                    ]],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '25%'],
                ],
            ],
        ],
        'notes' => [
            '100% suda həll olur.',
            'Tətbiq sistemlərində tıxanmaya səbəb olmur.',
            'Yarpaqdan və torpaqdan tətbiq oluna bilər.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, torpaqdan doza isə <strong>dekara (da)</strong> görə verilir.',
        'groups' => [
            [
                'id' => 'veg', 'filter' => 'Tərəvəzlər', 'icon' => 'tomato',
                'title' => 'Tərəvəzlər (istixana və açıq sahə)',
                'crops' => ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar'],
                'stats' => [['Yarpaqdan / 100 l su', '100–300 ml'], ['Torpaqdan / da', '0,5–1,5 l'], ['Tətbiq sayı', '2–4 dəfə']],
                'how' => 'Meyvə tutumunun başlanğıcından etibarən tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'root', 'filter' => 'Kökümeyvəli və bostan', 'icon' => 'sprout',
                'title' => 'Kökümeyvəli və bostan bitkiləri',
                'crops' => ['Şəkər çuğunduru', 'Soğan', 'Sarımsaq', 'Kartof', 'Araxis', 'Qabaq', 'Yemiş', 'Qarpız'],
                'stats' => [['Yarpaqdan / 100 l su', '100–300 ml'], ['Torpaqdan / da', '1–2 l'], ['Tətbiq sayı', '3–5 dəfə']],
                'how' => 'Yumrulu bitkilərdə yumru əmələ gəlməsinin başlanğıcında, digər bitkilərdə meyvə tutumu ilə birlikdə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'industrial', 'filter' => 'Texniki və yem', 'icon' => 'leaf',
                'title' => 'Texniki və yem bitkiləri',
                'crops' => ['Qarğıdalı', 'Pambıq', 'Günəbaxan', 'Paxlalı yem bitkiləri (kolza)', 'Soya'],
                'stats' => [['Yarpaqdan / 100 l su', '150–300 ml'], ['Torpaqdan / da', '1–2 l'], ['Tətbiq sayı', '2–4 dəfə']],
                'how' => 'Çiçəklənmədən və meyvə tutumundan sonra tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'grain', 'filter' => 'Dənli və yarpaqlı', 'icon' => 'wheat',
                'title' => 'Dənli, paxlalı və yarpaqlı bitkilər',
                'crops' => ['Buğda', 'Arpa', 'Çəltik', 'Noxud', 'Lobya', 'Bamya', 'Mərcimək', 'Kələm', 'Kahı', 'Tərə', 'Roka', 'Gül-çiçək', 'Çəmən'],
                'stats' => [['Yarpaqdan / 100 l su', '100–200 ml'], ['Torpaqdan / da', '0,5–1 l'], ['Tətbiq sayı', '3–5 dəfə']],
                'how' => 'Kollanma (tillənmə) dövründə və çiçəklənmədən sonra tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'fruit', 'filter' => 'Meyvə bağları', 'icon' => 'apple',
                'title' => 'Meyvə və qoz-fındıq bağları, üzüm',
                'crops' => ['Fındıq', 'Püstə', 'Qoz', 'Alma', 'Armud', 'Albalı', 'Vişnə', 'Banan', 'Nar', 'Tut', 'Badam', 'Şaftalı', 'Ərik', 'Əncir', 'Heyva', 'Sitrus meyvələri', 'Üzüm'],
                'stats' => [['Yarpaqdan / 100 l su', '100–200 ml'], ['Torpaqdan / da', '0,5–2 l'], ['Tətbiq sayı', '2–4 dəfə']],
                'how' => 'Vegetasiya dövründə yarpaqlar açıldıqda və çiçəklənmədən sonra, meyvə bağladıqdan sonra tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Meyvənin bağlanmasından məhsul yığımına qədər — kaliuma ən çox ehtiyac duyulan dövrdə bitkinin kalium tələbatını ödəyir.',
        'lead'  => 'NİTROPOTASH K25 (3-0-25) tərkibində azot və kaliumun optimal inteqrasiyası sayəsində meyvənin yetkinləşmə mərhələsində və meyvənin özünəməxsus rəngini alıb yetişməsində yüksək effektivliyə malik gübrədir. Tərkibindəki çoxlu miqdarda mənimsənilən kalium bitkinin tam olaraq məhsuldarlığa və keyfiyyətə yönəlməsini təmin edir.',
        'visible'  => 1,
        'sections' => [
            ['Bitkiyə təsiri', 'Bitkilərdə meyvənin bağlanmasından məhsul yığımına qədər, kaliuma ən çox ehtiyac duyulan dövrdə bitkinin kalium tələbatını ödəyir və meyvə və tərəvəzlərin saxlama müddətini uzadır. İnkişafın dayanması, yetişmənin ləngiməsi və kiçik meyvə formalaşması kimi problemləri aradan qaldırmaqda yüksək effektivliyə malikdir. İstifadədən sonra qısa müddətdə gözlə görülən nəticələr verir, 100% həll olma xüsusiyyəti ilə sürətli qidalanma təmin edir və tətbiq sistemlərində tıxanmaya səbəb olmur.'],
            ['Azotun rolu', 'Azot bitki inkişafı üçün zəruri olan metabolizmləri idarə edən zülalların ən vacib tikinti bloklarından biridir. Xlorofil molekullarında da iştirak edir və beləliklə fotosintezdə açar rol oynayır. Azot bitkilərdə möhkəm gövdə quruluşu yaradır, verilən digər qida maddələrinin effektini artırır, meyvələrin vaxtında yetişməsini və məhsulun gözlənilən müddətdə yığılmasını təmin edir. Bitkilərin vegetativ inkişafına birbaşa təsir göstərir.'],
            ['Kaliumun rolu', 'Kalium zülal sintezindən bitkinin su balansının tənzimlənməsinə qədər bitki inkişafı üçün zəruri olan bir çox fizioloji funksiyada mühüm rol oynayır. Kalium çatışmazlığında xəstəliklərə qarşı müqavimət azalır, meyvə inkişafı durğunlaşır və meyvənin böyüməsi gecikir. Kalium həmçinin şəkər və azot mübadiləsində təsirlidir, sintez olunmuş üzvi maddələrin bitkinin lazım olan digər hissələrinə daşınmasını təmin edir, bitkinin inkişafını asanlaşdırır və məhsulun keyfiyyətini yüksəldir.'],
        ],
    ],
];

require INC . '/product-page.php';
