<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Winner 20-20-20+MgO+TE — product page content.
 * Source: florafaunabaku.com/az/mehsullar/winner (composition + application table; the live page has no description).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'winner',
    'image_alt' => 'Winner 20-20-20+MgO+TE gübrə qablaşdırması',

    'tags'   => [['Suda həll olan NPK', 'green'], ['Yarpaqdan və damcı ilə', 'pink']],
    'lead'   => 'Suda həll olan NPK 20-20-20 gübrəsi — maqnezium və mikroelementlərlə (B, Mn, Zn). Yarpaqdan və damcı suvarma ilə tətbiq olunur.',

    'npk' => [
        ['N', '20', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '20', 'Fosfor'],
        ['K<sub>2</sub>O', '20', 'Kalium'],
    ],
    'micro'      => ['B' => 'Bor', 'Mn' => 'Manqan', 'Zn' => 'Sink'],
    'micro_note' => '+ MgO 1%',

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
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '20%', 'sub' => [
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '1,97%'],
                        ['Karbamid azotu (NH<sub>2</sub>-N)', '18,03%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '20%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '20%'],
                    ['sym' => 'Mg', 'name' => 'Suda həll olan maqnezium oksid (MgO)', 'value' => '1%'],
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
