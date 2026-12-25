<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Plant Mag — product page content.
 * Source: Plant Mag label, analysis certificate and application table (docx) supplied by Flora Fauna Baku;
 * manufacturer Ekip Tarım, Samsun. The safety data sheet is not used on the page.
 * The label has no product description, so there are no benefits / about sections.
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $foliar, string $soil, string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Yarpaqdan / 100 l su', $foliar], ['Torpaqdan / da', $soil], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => ['Yarpaqdan', 'Torpaqdan'],
];

$product = [
    'slug'      => 'plant-mag',
    'image_alt' => 'Plant Mag — maqnezium sulfat məhlulu, 1 l',

    'tags'   => [['Maqnezium və kükürd', 'green'], ['Yarpaqdan və torpaqdan', 'pink']],
    'badges' => [['drop', 'Şəffaf maye']],
    'lead'   => 'Suda həll olan maqnezium oksid (MgO) və kükürd trioksid (SO<sub>3</sub>) tərkibli maqnezium sulfat məhlulu. Yarpaqdan və torpaqdan tətbiq olunan EC gübrəsidir.',

    'npk' => [
        ['MgO', '10', 'Maqnezium oksid'],
        ['SO<sub>3</sub>', '20', 'Kükürd trioksid'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–250 ml / 100 l su'],
        ['sprout', 'Torpaqdan', '200–750 ml / da'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Suda həll olan elementlər',
                'rows'  => [
                    ['sym' => 'Mg', 'name' => 'Suda həll olan maqnezium oksid (MgO)', 'value' => '10%'],
                    ['sym' => 'S',  'name' => 'Suda həll olan kükürd trioksid (SO<sub>3</sub>)', 'value' => '20%'],
                ],
            ],
        ],
        'notes' => [
            'Şəffaf, rəngsiz maye; sıxlıq 1,20 q/ml, pH 6–8.',
            'Bir çox insektisid, funqisid və yarpaq gübrəsi ilə qarışdırıla bilər.',
            'Polisulfid, mineral yağlar və ağır qələvi tərkibli maddələrlə qarışdırmayın.',
            'Torpaq və/və ya yarpaq analizindən sonra istifadə tövsiyə olunur.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, torpaqdan doza isə <strong>dekar</strong> hesabı ilə verilir. Uyğun dozanı aşmayın.',
        'groups' => [
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəzlər, tütün və çiyələk',
                ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar', 'Yaşıl lobya', 'Tütün', 'Çiyələk', 'Kahı'],
                '100–150 ml', '250–300 ml', '2–4 dəfə', 'Fidan köçürüldükdən sonra və çiçəkdən meyvəyə keçid dövründə tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Bostan və kələm bitkiləri',
                ['Qarpız', 'Yemiş', 'Balqabaq', 'Kələm', 'Artişok', 'Gül kələmi', 'Brokkoli'],
                '100–150 ml', '250–300 ml', '2–4 dəfə', 'Fidan köçürüldükdən sonra və çiçəklənmədən meyvəyə keçid dövründə tətbiq edilir.'),
            $app('fruit', 'Meyvə və ağaclar', 'apple', 'Meyvə bağları, üzüm və ağaclar',
                ['Alma', 'Armud', 'Ərik', 'Şaftalı', 'Albalı', 'Vişnə', 'Heyva', 'Nar', 'Sitrus meyvələri', 'Üzüm', 'Kivi', 'Əncir', 'Xurma', 'Trabzon xurması', 'Tut', 'Əzgil', 'Fındıq', 'Qoz', 'Püstə', 'Şabalıd', 'Tropik meyvələr', 'Qovaq', 'İynəyarpaqlılar', 'Meşə ağacları', 'Dəfnə', 'Cökə', 'Gül'],
                '100–150 ml', '300–400 ml', '2–4 dəfə', 'Yazda yarpaqlanma dövründə və çiçəklənmədən sonra meyvəyə keçid dövründə tətbiq edilir.'),
            $app('field', 'Tarla bitkiləri', 'sprout', 'Kökümeyvəlilər və texniki bitkilər',
                ['Çuğundur', 'Turp', 'Soğan', 'Sarımsaq', 'Kartof', 'Yerkökü', 'Yer fındığı', 'İspanaq', 'Qarğıdalı', 'Günəbaxan', 'Pambıq', 'Xaşxaş', 'Bamya'],
                '100–250 ml', '400–750 ml', '2–4 dəfə', 'Yazda yarpaqlanma dövründən başlayaraq hər 10 gündən bir tətbiq edilir.'),
            $app('field', 'Tarla bitkiləri', 'wheat', 'Dənli, paxlalı bitkilər və çiçəklər',
                ['Buğda', 'Arpa', 'Düyü', 'Noxud', 'Lobya', 'Yonca', 'Mixək', 'Gül', 'Gerbera', 'Çiçəklər'],
                '100–150 ml', '200–250 ml', '2–3 dəfə', 'Yazda çiçəklənmə dövründə tətbiq edilir.'),
        ],
    ],
];

require INC . '/product-page.php';
