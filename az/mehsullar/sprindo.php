<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Sprindo — product page content.
 * Source: florafaunabaku.com/az/mehsullar/sprindo (composition + application table).
 * NOTE: the live page uses the same application table as Winner, but its drip column says "kq/sot"
 * instead of "kq/da" — kept as on the live page, to be confirmed.
 */
$product = [
    'slug'      => 'sprindo',
    'image_alt' => 'Sprindo gübrə qablaşdırması',

    'tags'   => [['NP gübrə qarışığı', 'green'], ['Sink ilə', 'pink']],
    'lead'   => 'NP gübrə qarışığı — 30% fosfor və 5% sink ilə. Yarpaqdan və damcı suvarma ilə tətbiq olunur.',

    'npk' => [
        ['N', '5', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '30', 'Fosfor'],
        ['Zn', '5', 'Sink'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–250 q / 100 l su'],
        ['sprout', 'Damcı ilə', '1–4 kq / sot'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '5%', 'sub' => [
                        ['Ammonium azotu', '5%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Neytral ammonium sitratda və suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '30%', 'sub' => [
                        ['Suda həll olan P<sub>2</sub>O<sub>5</sub>', '30%'],
                    ]],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)', 'value' => '5%'],
                ],
            ],
        ],
    ],
];

$dripUnit = 'sot';
$product['application'] = require INC . '/data/application/winner-table.php';

require INC . '/product-page.php';
