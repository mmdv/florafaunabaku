<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Ekip Bor 10 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/boron-etanol-amin (composition + application table).
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $foliar, string $soil, string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Yarpaqdan / 100 l su', $foliar], ['Torpaqdan / da', $soil], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => ['Yarpaqdan', 'Torpaqdan'],
];

$product = [
    'slug'      => 'boron-etanol-amin',
    'image_alt' => 'Ekip Bor 10 bor gübrəsi',

    'tags' => [['Bor gübrəsi', 'green'], ['Yarpaqdan və torpaqdan', 'pink']],
    'lead' => 'Suda həll olan 10% bor tərkibli gübrə. Əsasən çiçəklənmədən meyvəyə keçid dövründə yarpaqdan və torpaqdan tətbiq olunur.',

    'npk' => [
        ['B', '10', 'Bor'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–250 ml / 100 l su'],
        ['sprout', 'Torpaqdan', '200–750 ml / da'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Mikroelement',
                'rows'  => [
                    ['sym' => 'B', 'name' => 'Suda həll olan bor (B)', 'value' => '10%'],
                ],
            ],
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, torpaqdan doza isə <strong>dekara (da)</strong> görə verilir.',
        'groups' => [
            $app('veg', 'Tərəvəzlər', 'tomato', 'Tərəvəz, çiyələk və tütün',
                ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar', 'Yaşıl lobya', 'Tütün', 'Çiyələk', 'Kahı'],
                '100–150 ml', '250–300 ml', '2–4 dəfə', 'Fidan köçürüldükdən sonra, çiçəklənmədən meyvəyə keçid dövründə tətbiq edilir.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları, üzüm və ağaclar',
                ['Alma', 'Armud', 'Gavalı', 'Fındıq', 'Qoz', 'Püstə', 'Albalı', 'Vişnə', 'Nar', 'Mandalin', 'Üzüm', 'Heyva', 'Ərik', 'Şaftalı', 'Kivi', 'Şabalıd', 'Xurma', 'Tut', 'İnnab', 'Əncir', 'Dekorativ bitkilər', 'Ağaclar', 'Qızılgül', 'Dəfnə', 'Cökə', 'Tropik meyvələr'],
                '100–150 ml', '300–400 ml', '2–4 dəfə', 'Yazda yarpaq əmələ gəldikdə və çiçəklənmədən meyvəyə keçid dövründə tətbiq edilir.'),
            $app('root', 'Kökümeyvəli və tarla', 'sprout', 'Kökümeyvəli və tarla bitkiləri',
                ['Çuğundur', 'Turp', 'Soğan', 'Sarımsaq', 'Kartof', 'Kök', 'Yer fındığı', 'İspanaq', 'Qarğıdalı', 'Günəbaxan', 'Pambıq', 'Xaşxaş', 'Bamya'],
                '100–250 ml', '400–750 ml', '2–4 dəfə, 10 gün fasilə ilə', 'Yazda yarpaq çıxandan sonra tətbiq edilir.'),
            $app('melon', 'Bostan və kələm', 'tomato', 'Bostan bitkiləri və kələmkimilər',
                ['Qarpız', 'Yemiş', 'Balqabaq', 'Kələm', 'Gül kələmi', 'Enginar', 'Badımcan', 'Brokkoli'],
                '100–150 ml', '200–300 ml', '2–4 dəfə', 'Fidan köçürüldükdən sonra, çiçəklənmədən meyvəyə keçid dövründə tətbiq edilir.'),
            $app('grain', 'Dənli və digər', 'wheat', 'Dənli, paxlalı və digər bitkilər',
                ['Buğda', 'Arpa', 'Noxud', 'Çəltik', 'Lobya', 'Əncir', 'Fidanlar', 'Yonca', 'Qərənfil', 'Güllər', 'Gerbera'],
                '100–150 ml', '200–250 ml', '2–3 dəfə', 'Yazda, çiçəklənmə vaxtı tətbiq edilir.'),
        ],
    ],
];

require INC . '/product-page.php';
