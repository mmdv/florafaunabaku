<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Roket Liquid 5 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/roket-liquit-5 (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $dose, string $count, string $how, bool $drip = false) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Doza / da', $dose], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => $drip ? ['Yarpaqdan', 'Damlama'] : ['Yarpaqdan'],
];

$product = [
    'slug'      => 'roket-liquit-5',
    'image_alt' => 'Roket Liquid 5 maye dəniz yosunu',

    'tags'   => [['Maye dəniz yosunu', 'green'], ['Yarpaqdan və damcı ilə', 'pink']],
    'badges' => [['leaf', 'Alginik və gibberellik turşu ilə']],
    'lead'   => 'Alginik turşu və gibberellik turşu ehtiva edən maye dəniz yosunu gübrəsi. Güclü kök sistemi, daha çox çiçək və iri meyvə üçün; bitkinin ətraf mühit streslərinə dözümlülüyünü artırır.',

    'npk' => [
        ['Üzvi', '5', 'Üzvi maddə'],
        ['K<sub>2</sub>O', '1', 'Kalium'],
        ['Alginik', '0,5', 'Alginik turşu'],
    ],

    'facts' => [
        ['flask', 'Doza', '30–100 q / da'],
        ['sprout', 'Üsul', 'Yarpaqdan və damcı ilə'],
        ['calendar', 'İnterval', '15 gündə bir'],
    ],

    'benefits' => [
        ['leaf', 'Daha yaşıl bitki', 'Xlorofilin əmələ gəlməsini sürətləndirir; daha çox karbohidrat, zülal və digər maddələr sintez olunur.'],
        ['sprout', 'Güclü kök sistemi', 'Güclü kök sistemi formalaşdırır — bitki torpaqdan daha çox qida və su alır.'],
        ['blossom', 'Daha çox çiçək, iri meyvə', 'Alginik və gibberellik turşu çiçək sayını artırır, sürətli böyümə və meyvə iriliyi təmin edir.'],
        ['layers', 'Qida elementlərini saxlayır', 'Suda həll olan gübrələri kök zonasında toplayır və bitkinin ehtiyacına görə tədricən verir.'],
        ['star', 'Sürətli cücərmə', 'Toxumun cücərməsini sürətləndirir, fidanların daha tez və möhkəm inkişafını təmin edir.'],
        ['shield', 'Stres dözümlülüyü', 'Quraqlıq, günəş çatışmazlığı, artıq su, yüksək və aşağı temperatur streslərinə dözümlülüyü gücləndirir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Üzvi maddə və bioaktiv maddələr',
                'rows'  => [
                    ['sym' => 'ÜM', 'name' => 'Ümumi üzvi maddə', 'value' => '5%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '1%'],
                    ['sym' => 'AL', 'name' => 'Alginik turşu', 'value' => '0,5%'],
                    ['sym' => 'GA', 'name' => 'Gibberellik turşu', 'value' => '18 ppm'],
                ],
            ],
        ],
        'notes' => [
            'Maksimum EC: 9 dS/m.',
            'pH: 6,4–8,4.',
            'Torpaq üçün faydalı mikroorqanizmlərin inkişafını və çoxalmasını stimullaşdırır.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza <strong>dekara (da)</strong> görə qramla verilir. Damcı suvarma ilə 50–100 q / 100 litr su, 15 gün fasilə ilə.',
        'groups' => [
            $app('grain', 'Dənli bitkilər', 'wheat', 'Dənli bitkilər',
                ['Buğda', 'Arpa', 'Çovdar', 'Yulaf', 'Çəltik', 'Tritikale'],
                '30–80 q', '1–2 dəfə', 'Kollanma fazasından etibarən bir dəfə alaq otlarına qarşı dərmanla birlikdə yarpaqdan tətbiq edilə bilər. Xəstəlik dərmanları ilə 2-ci tətbiq aparıla bilər.'),
            $app('industrial', 'Texniki və kökümeyvəli', 'sprout', 'Texniki və kökümeyvəli bitkilər',
                ['Pambıq', 'Şəkər çuğunduru', 'Kartof', 'Soğan', 'Sarımsaq', 'Yerfıstığı (araxis)', 'Yerkökü'],
                '50–100 q', '1–3 dəfə', 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilə bilər; eyni dozada 50–100 q / 100 l su ilə damcı suvarma ilə 15 gün fasilə ilə verilə bilər. Ümumi gübrə miqdarı 1 kq/da-dan keçməməlidir.', true),
            $app('fodder', 'Qarğıdalı və yem', 'leaf', 'Qarğıdalı, günəbaxan və yem bitkiləri',
                ['Qarğıdalı', 'Günəbaxan', 'Tütün', 'Yonca', 'Paxlalı yem bitkiləri (kolza, korunga)'],
                '50–100 q', '1–3 dəfə', 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Tərəvəz və bostan bitkiləri',
                ['Pomidor', 'Badımcan', 'Bibər', 'Xiyar', 'Qabaq', 'Qarpız', 'Yemiş'],
                '50–100 q', '1–4 dəfə', 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilir; eyni dozada 50–100 q / 100 l su ilə damcı suvarma ilə 15 gün fasilə ilə verilə bilər. Ümumi gübrə miqdarı 1 kq/da-dan keçməməlidir.', true),
            $app('leafy', 'Yarpaqlı və paxlalı', 'strawberry', 'Yarpaqlı tərəvəz, giləmeyvə və paxlalılar',
                ['Kahı', 'Kərəviz', 'Brokkoli', 'Kələm', 'Gül kələmi', 'Tərə', 'Roka', 'İspanaq', 'Cəfəri', 'Nanə', 'Qulançar', 'Mayaotu', 'Turp', 'Enginar', 'Mərcimək', 'Noxud', 'Çiyələk', 'Paxla', 'Lobya', 'Qarox', 'Dekorativ bitkilər', 'Qazon'],
                '30–80 q', '1–4 dəfə', 'Yarpaq əmələ gəldikdən sonra yarpaqdan tətbiq edilə bilər; lazım gəldikdə hər 15 gündən bir təkrarlanır.'),
            $app('fruit', 'Meyvə bağları', 'apple', 'Meyvə bağları və üzüm',
                ['Alma', 'Armud', 'Qaysı', 'Şaftalı', 'Gilas', 'Üzüm', 'Sitrus meyvələri', 'Heyva', 'Fındıq', 'Püstə', 'Nar', 'Zeytun', 'Əncir', 'Avokado', 'Banan', 'Kivi', 'Alça', 'Qoz', 'Gül'],
                '50–100 q', '1–4 dəfə', 'Ting əkinindən etibarən aktiv böyümə dövründə yarpaqdan tətbiq edilir. Yaşlı ağaclarda doza 2 qat artırıla bilər.'),
        ],
    ],

    'about' => [
        'quote' => 'Dəniz yosunu gübrəsi kənd təsərrüfatı preparatlarının təsirini müəyyən faiz nisbətində artırır.',
        'lead'  => 'Roket Liquid 5 maye dəniz yosunu gübrəsidir. Dəniz yosunu bitkilərdə xlorofilin əmələ gəlməsini sürətləndirərək yaşıl hissənin daha yaxşı inkişaf etməsini təmin edir, nəticədə daha çox karbohidrat, zülal və digər maddələr sintez olunur.',
        'visible'  => 1,
        'sections' => [
            ['Bitkiyə və torpağa təsiri', '<ul>
                <li>Güclü kök sisteminin formalaşmasını təmin edir — bitki torpaqdan daha çox qida maddəsi və su alır, sağlam və balanslı inkişaf edir.</li>
                <li>Tərkibindəki alginik turşu və gibberellik turşu kimi xüsusi əlavələr bitki inkişaf tənzimləyiciləri ilə birlikdə çiçək sayını artırır, sürətli böyümə və meyvə iriliyi təmin edir.</li>
                <li>Suda həll olan qeyri-üzvi gübrələri kök zonasında toplayır və bitkinin ehtiyacına görə tədricən sərbəst buraxır.</li>
                <li>Makro və mikroelementlərin torpaqdan balanslı və uzunmüddətli mənimsənilməsini təmin edərək məhsuldarlığı artırır və keyfiyyəti yaxşılaşdırır.</li>
                <li>Toxumun cücərməsini sürətləndirir, bitkinin yaşama qabiliyyətini artırır, fidanların daha tez və möhkəm inkişafını təmin edir.</li>
                <li>Torpaq üçün faydalı mikroorqanizmlərin inkişafını və çoxalmasını stimullaşdırır, onların sayını və aktivliyini artırır.</li>
                <li>Kənd təsərrüfatı preparatlarının təsirini müəyyən faiz nisbətində artırır.</li>
                <li>Quraqlıq, günəş çatışmazlığı, həddindən artıq su, yüksək və aşağı temperatur kimi ətraf mühit streslərinə qarşı dözümlülüyü gücləndirir.</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
