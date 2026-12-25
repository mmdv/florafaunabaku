<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Kansas — product page content.
 * Source: florafaunabaku.com/az/mehsullar/kansas (composition, description, application table).
 * NOTE: the live page gives doses per hectare (q/ha) — kept as on the live page, to be confirmed.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $dose, string $count, string $how, bool $drip = false) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Doza / ha', $dose], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => $drip ? ['Yarpaqdan', 'Damlama'] : ['Yarpaqdan'],
];

$product = [
    'slug'      => 'kansas',
    'image_alt' => 'Kansas amin turşusu məhlulu',

    'tags'   => [['Bitki mənşəli amin turşusu', 'green'], ['Yarpaqdan və damcı ilə', 'pink']],
    'badges' => [['leaf', 'Humik və fulvik turşularla']],
    'lead'   => 'Yüksək miqdarda üzvi maddə və üzvi karbonla yanaşı humik və fulvik turşular, üzvi azot, fosfor və kalium ehtiva edən bitki mənşəli amin turşusu məhlulu. Bitkinin sürətli, sağlam inkişafını və streslərə davamlılığını təmin edir.',

    'npk' => [
        ['Üzvi', '20', 'Üzvi maddə'],
        ['N', '2', 'Üzvi azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '3', 'Fosfor'],
        ['K<sub>2</sub>O', '3', 'Kalium'],
    ],

    'facts' => [
        ['flask', 'Doza', '30–100 q / ha'],
        ['sprout', 'Üsul', 'Yarpaqdan və damcı ilə'],
        ['calendar', 'İnterval', '15 gündə bir'],
    ],

    'benefits' => [
        ['sprout', 'Sürətli və güclü inkişaf', 'Bitkilərin sürətli, sağlam və güclü inkişafını təmin edir.'],
        ['blossom', 'Çiçəklənmə və mayalanma', 'Çiçəklənmənin düzgün getməsini təşviq edir; stres dövründə amin turşuları tozcuğun inkişafına və mayalanmaya kömək edir.'],
        ['star', 'Daha çox və keyfiyyətli meyvə', 'Meyvələrin sayının və keyfiyyətinin yüksək olmasını təşviq edir.'],
        ['calendar', 'Erkən yetişmə', 'Vegetasiya və məhsul yığım müddətini qısaldaraq məhsulun daha erkən yetişməsinə şərait yaradır.'],
        ['shield', 'Streslərə qarşı “serum”', 'Yüksək və aşağı temperatur, şoranlıq, köçürmə, budama, xəstəlik və zərərverici streslərində bitkinin daha davamlı olmasını təmin edir.'],
        ['leaf', 'Payız-qış dövründə dəstək', 'Payız-qış dövründə əlverişsiz iqlim və torpaq şəraitinə qarşı bitkinin davamlılığını artırır.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Üzvi maddə və qida elementləri',
                'rows'  => [
                    ['sym' => 'ÜM', 'name' => 'Ümumi üzvi maddə', 'value' => '20%'],
                    ['sym' => 'C', 'name' => 'Üzvi karbon (C)', 'value' => '12%'],
                    ['sym' => 'N', 'name' => 'Üzvi azot (N)', 'value' => '2,0%'],
                    ['sym' => 'P', 'name' => 'Ümumi fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '3%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '3%'],
                    ['sym' => 'AA', 'name' => 'Sərbəst amin turşuları', 'value' => '2,9%'],
                ],
            ],
        ],
        'notes' => [
            'pH: 3,6–5,6.',
            'Tərkibində humik və fulvik turşular var.',
            'Ümumi gübrə miqdarı 1 kq/ha-dan artıq olmamalıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza <strong>hektara (ha)</strong> görə qramla verilir. Damcı suvarma ilə 50–100 q / 100 litr su, 15 gün fasilə ilə.',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər',
                ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Düyü (çəltik)', 'Tritikale'],
                '30–80 q', '1–2 dəfə', 'Kollanmadan etibarən bir dəfə ot dərmanı ilə birlikdə yarpaqdan tətbiq edilir. Xəstəlik dərmanları ilə 2-ci tətbiq də mümkündür.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Pırasa', 'Yer fıstığı', 'Yerkökü'],
                '50–100 q', '1–3 dəfə', 'Yarpaq formalaşmasından etibarən yarpaqdan tətbiq edilir; eyni dozada 50–100 q / 100 l su ilə damcı suvarmaya 15 gün fasilə ilə verilə bilər. Ümumi gübrə 1 kq/ha-dan artıq olmamalıdır.', true),
            $app('fodder', 'Qarğıdalı və yem', 'leaf', 'Qarğıdalı, günəbaxan və yem bitkiləri',
                ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Kolza', 'Yonca', 'Korunga'],
                '50–100 q', '1–3 dəfə', 'Yarpaq formalaşmasından etibarən yarpaqdan tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan bitkiləri',
                ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Balqabaq', 'Yemiş', 'Qarpız'],
                '50–100 q', '1–4 dəfə', 'Yarpaq formalaşmasından etibarən yarpaqdan tətbiq edilir; eyni dozada 50–100 q / 100 l su ilə damcı suvarmaya 15 gün fasilə ilə verilə bilər. Ümumi gübrə 1 kq/ha-dan artıq olmamalıdır.', true),
            $app('leafy', 'Yarpaqlı və paxlalı', 'strawberry', 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                ['Kahı', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'Kəvər', 'Roka', 'Cəfəri', 'Nanə', 'Qulançar', 'Çiyələk', 'Mərcimək', 'Noxud', 'Lobya', 'Paxla', 'İspanaq', 'Dekorativ bitkilər', 'Ot (qazon)'],
                '30–80 q', '1–4 dəfə', 'Yarpaq formalaşmasından etibarən yarpaqdan tətbiq edilir; tələbat olduqda 15 gün fasilə ilə təkrarlanır.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları və üzüm',
                ['Alma', 'Armud', 'Şaftalı', 'Ərik', 'Gilənar', 'Üzüm', 'Nar', 'Zeytun', 'Əncir', 'Banan', 'Avokado', 'Kivi', 'Gavalı', 'Qoz', 'Qızılgül'],
                '50–100 q', '1–4 dəfə', 'Ting əkilməsindən etibarən aktiv böyümə dövründə yarpaqdan tətbiq edilir. Yaşlı ağaclarda doza 2 dəfə artırıla bilər.'),
        ],
    ],

    'about' => [
        'quote' => 'Bitkiyə bir növ “serum” verərək onun kritik dövrü daha asan keçirməsinə kömək edir.',
        'lead'  => 'Kansas yüksək miqdarda üzvi maddə və çox yüksək miqdarda üzvi karbonla yanaşı humik və fulvik turşular, təxminən 2% üzvi azot, fosfor pentaoksid və kalium ehtiva edən bitki mənşəli amin turşusu məhluludur. Bitkilərin sürətli, sağlam və güclü inkişafını təmin edir, çiçəklənmənin düzgün getməsini, meyvələrin sayının və keyfiyyətinin yüksək olmasını təşviq edir. Vegetasiya və məhsul yığım müddətini qısaldaraq məhsulun daha erkən yetişməsinə şərait yaradır və payız-qış dövründə yaranan stres şəraitinə (əlverişsiz iqlim və torpaq amillərinə) qarşı bitkilərin davamlılığını artırır.',
        'visible'  => 1,
        'sections' => [
            ['Stres dövründə amin turşuları', 'Amin turşuları çox yüksək və çox aşağı temperaturda, su və torpağın şoranlığında, şitillərin köçürülməsi, budama, zoğların uclarının kəsilməsi, yarpaqların dərilməsi, cərgəarası becərmə zamanı köklərin zədələnməsi kimi aqrotexniki təsirlər, həmçinin xəstəliklər, zərərvericilər və fitotoksiklik nəticəsində yaranan streslər zamanı bitkilərin daha davamlı olmasını təmin edir. Bitki inkişafının dayandığı dövrlərdə belə böyüməni tam dayandırmadan, ən azı yavaş templə inkişafını davam etdirməsinə imkan yaradır. Başqa sözlə, bitkiyə bir növ “serum” verərək onun kritik dövrü daha asan keçirməsinə kömək edir.'],
            ['Nəticələr', 'Gövdənin inkişafı, meyvə əmələgəlməsi, çiçəklənmə və ümumi inkişaf baxımından nəzərəçarpacaq dərəcədə daha müsbət nəticələr əldə edilir. Bundan əlavə, xüsusilə həddindən artıq yüksək temperatur və şaxtaya, eləcə də digər bütün abiotik stres amillərinə qarşı bitkinin davamlılığının əhəmiyyətli dərəcədə artdığı asanlıqla müşahidə olunur.'],
            ['Mayalanmaya təsiri', 'Tozcuq dişiciyin ağızcığına çatdıqda cücərir və dişicik borusunda inkişaf edə bilməsi üçün şəkərlərə və amin turşularına ehtiyac duyur. Bitki stresə məruz qaldıqda amin turşuları digər orqanlara daşınır və nəticədə tozcuq dişicik borusunda kifayət qədər inkişaf edə bilmir, bu isə mayalanmanın baş verməməsinə səbəb olur. Bu dövrdə amin turşularının tətbiqi mayalanma prosesini təşviq edir.'],
        ],
    ],
];

require INC . '/product-page.php';
