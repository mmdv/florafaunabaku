<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Winner 10-52-10+TE — product page content.
 * Source: florafaunabaku.com/az/mehsullar/winner-10-52-10te (composition + application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'winner-10-52-10te',
    'image_alt' => 'Winner 10-52-10+TE gübrə qablaşdırması',

    'tags'   => [['Suda həll olan NPK', 'green'], ['Yüksək fosforlu', 'pink']],
    'lead'   => 'NPK gübrə qarışığı — suda həll olan, yüksək fosforlu (52% P<sub>2</sub>O<sub>5</sub>) gübrə, mikroelementlərlə (B, Mn, Zn). Yarpaqdan və damcı suvarma ilə tətbiq olunur.',

    'npk' => [
        ['N', '10', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '52', 'Fosfor'],
        ['K<sub>2</sub>O', '10', 'Kalium'],
    ],
    'micro' => ['B' => 'Bor', 'Mn' => 'Manqan', 'Zn' => 'Sink'],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–250 q / 100 l su'],
        ['sprout', 'Damcı ilə', '1–4 kq / da'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '10%', 'sub' => [
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '7,2%'],
                        ['Karbamid azotu (NH<sub>2</sub>-N)', '2,8%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '52%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '10%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',     'value' => '0,01%'],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)', 'value' => '0,01%'],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',   'value' => '0,02%'],
                ],
            ],
        ],
    ],
];

$dripUnit = 'da';
$product['application'] = require INC . '/data/application/winner-table.php';

require INC . '/product-page.php';
