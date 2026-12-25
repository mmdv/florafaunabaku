<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Amino Turquaz 60 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/amino-tuquaz-60 (composition + application table).
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $dose, string $count, string $how, bool $drip = false) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Doza / da', $dose], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => $drip ? ['Yarpaqdan', 'Damlama'] : ['Yarpaqdan'],
];

$product = [
    'slug'      => 'amino-tuquaz-60',
    'image_alt' => 'Amino Turquaz 60 üzvi gübrə',

    'tags' => [['Qatı üzvi gübrə', 'green'], ['Bitki mənşəli amin turşusu', 'pink']],
    'lead' => 'Bitki mənşəli amin turşusu tərkibli qatı üzvi gübrə: 60% üzvi maddə və 30% sərbəst amin turşusu.',

    'npk' => [
        ['Üzvi', '60', 'Üzvi maddə'],
        ['AA', '30', 'Sərbəst amin turşuları'],
        ['C', '20', 'Üzvi karbon'],
        ['N', '3', 'Üzvi azot'],
    ],

    'facts' => [
        ['flask', 'Doza', '30–90 q / da'],
        ['sprout', 'Üsul', 'Yarpaqdan və damcı ilə'],
        ['calendar', 'İnterval', '15 gündə bir'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Üzvi maddə və amin turşuları',
                'rows'  => [
                    ['sym' => 'ÜM', 'name' => 'Üzvi maddə', 'value' => '60%'],
                    ['sym' => 'C', 'name' => 'Üzvi karbon', 'value' => '20%'],
                    ['sym' => 'N', 'name' => 'Üzvi azot', 'value' => '3%'],
                    ['sym' => 'AA', 'name' => 'Sərbəst amin turşuları', 'value' => '30%'],
                ],
            ],
        ],
        'notes' => [
            'Maksimum nəmlik: 20%.',
            'pH: 3,7–5,7.',
            'Ümumi gübrə miqdarı 200 q/da-dan artıq olmamalıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza <strong>dekara (da)</strong> görə qramla verilir. Damcı suvarma ilə 50–90 q / 100 litr su, 15 gün fasilə ilə.',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər',
                ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                '30–80 q', '1–2 dəfə', 'Kollanma fazasından etibarən bir dəfə alaq otlarına qarşı dərmanla birlikdə yarpaqdan tətbiq edilə bilər. Xəstəlik dərmanları ilə 2-ci tətbiq aparıla bilər.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Pırasa', 'Yer fındığı', 'Yerkökü'],
                '50–90 q', '1–3 dəfə', 'Yarpaq çıxışından etibarən yarpaqdan tətbiq edilir; eyni dozada 50–90 q / 100 l su ilə damcı suvarma ilə 15 gün fasilə ilə təkrarlanır. Ümumi gübrə miqdarı 200 q/da-dan artıq olmamalıdır.', true),
            $app('fodder', 'Qarğıdalı və yem', 'leaf', 'Qarğıdalı, günəbaxan və yem bitkiləri',
                ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Yonca', 'Paxlalı yem bitkiləri (kolza, korunga)'],
                '40–80 q', '1–3 dəfə', 'Yarpaq çıxışından etibarən yarpaqdan tətbiq olunur.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan bitkiləri',
                ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qabaq', 'Qarpız', 'Yemiş', 'Xaşxaş', 'Bamya'],
                '40–90 q', '1–4 dəfə', 'Yarpaq çıxışından etibarən yarpaqdan tətbiq edilir; eyni dozada 50–90 q / 100 l su ilə damcı suvarma ilə 15 gün fasilə ilə verilir. Ümumi gübrə miqdarı 200 q/da-dan çox olmamalıdır.', true),
            $app('leafy', 'Yarpaqlı və paxlalı', 'strawberry', 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                ['Kahı', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'Tərə', 'Roka', 'İspanaq', 'Cəfəri', 'Nanə', 'Qulançar', 'Mayaotu', 'Turp', 'Enginar', 'Mərcimək', 'Noxud', 'Çiyələk', 'Paxla', 'Fidanlar', 'Qarox', 'Dekorativ bitkilər', 'Qazon'],
                '30–80 q', '1–4 dəfə', 'Yarpaq çıxışından etibarən yarpaqdan tətbiq olunur; ehtiyac olduqda 15 gün fasilə ilə təkrarlanır.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları və üzüm',
                ['Alma', 'Armud', 'Qaysı', 'Şaftalı', 'Gilas', 'Üzüm', 'Sitrus meyvələri', 'Heyva', 'Fındıq', 'Püstə', 'Nar', 'Zeytun', 'Əncir', 'Avokado', 'Banan', 'Kivi', 'Alça', 'Qoz', 'Gül'],
                '40–90 q', '1–4 dəfə', 'Ting əkinindən etibarən aktiv böyümə dövründə yarpaqdan tətbiq edilir. Yaşlı ağaclarda doza 2 qat artırıla bilər.'),
        ],
    ],
];

require INC . '/product-page.php';
