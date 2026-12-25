<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Merkür Mix — product page content.
 * Source: florafaunabaku.com/az/mehsullar/merkur-mix (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'merkur-mix',
    'image_alt' => 'Merkür Mix mikroelement məhlulu',

    'tags'   => [['Mikroelement məhlulu', 'green'], ['Tam EDTA-şelatlı', 'pink']],
    'badges' => [['drop', 'Konsentrə məhlul']],
    'lead'   => 'Bitkilər üçün tamamilə EDTA ilə şelatlaşdırılmış, yüksək konsentrasiyalı və balanslı mikroelement məhlulu. Bitkinin mikroelement tələbatına qısa müddətdə cavab verir.',

    'npk' => [
        ['Fe', '4', 'Dəmir'],
        ['Mn', '1,5', 'Manqan'],
        ['Zn', '1,5', 'Sink'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Mo' => 'Molibden', 'Zn' => 'Sink'],
    'micro_note' => 'EDTA-şelatlı',

    'facts' => [
        ['flask', 'Doza', '100–250 q / 100 l su'],
        ['sprout', 'Üsul', 'Yarpaqdan və damcı ilə'],
        ['calendar', 'Tətbiq sayı', '1–4 dəfə'],
    ],

    'benefits' => [
        ['sprout', 'Boy, budaq və yarpaq', 'Bitki boyunu, budaq sayını və yarpaq sahəsini artırır.'],
        ['blossom', 'Bol çiçəklənmə və meyvə bağlama', 'Bol çiçəklənmə, dən və meyvə bağlama prosesini təşviq edir.'],
        ['fruit-drop', 'Meyvə tökülməsini azaldır', 'Meyvə tökülməsini minimuma endirir.'],
        ['star', 'Məhsuldarlıq və keyfiyyət', 'Məhsuldarlığı və keyfiyyəti əhəmiyyətli dərəcədə yüksəldir.'],
        ['molecule', 'Qələvi torpaqlarda belə', 'Metal iz elementlərin hamısı EDTA ilə şelatlaşdırıldığı üçün qələvi torpaqlarda belə asanlıqla mənimsənilir.'],
        ['leaf', 'Üzvi əkinçiliyə uyğun', 'Təbii mənşəli komponentlərdən hazırlandığı üçün üzvi əkinçilikdə istifadəyə uyğundur.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',       'value' => '0,5%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',      'value' => '1,0%', 'edta' => true],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',    'value' => '4,0%', 'edta' => true],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)',   'value' => '1,5%', 'edta' => true],
                    ['sym' => 'Mo', 'name' => 'Molibden (Mo)', 'value' => '0,05%'],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',     'value' => '1,5%', 'edta' => true],
                ],
            ],
        ],
        'ph' => [
            ['Cu', 5, 9],
            ['Fe', 4, 6],
            ['Mn', 4, 11],
            ['Zn', 3, 7],
        ],
        'notes' => [
            'Mikroelementlərin hamısı suda həll olur.',
            'Mis (Cu), dəmir (Fe), manqan (Mn), sink (Zn) — hamısı EDTA ilə şelatlıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Bütün bitkilər üçün doza <strong>100–250 q / 100 litr su</strong>.',
        'groups' => [
            [
                'id' => 'all', 'filter' => 'Meyvə, tərəvəz və texniki', 'icon' => 'apple',
                'title' => 'Meyvə, tərəvəz, texniki və paxlalı bitkilər',
                'crops' => ['Avokado', 'Sitrus meyvələri', 'Üzüm', 'Pomidor', 'Bibər', 'Badımcan', 'Paxlalılar', 'Soğan', 'Kartof', 'Balqabaq', 'Brokkoli', 'Kahı', 'Qarpız', 'Yemiş', 'Zeytun', 'Badam', 'Gilas', 'Alma', 'Armud', 'Şaftalı', 'Gavalı', 'Ərik', 'Yerkökü', 'Pambıq', 'Yonca', 'Fındıq', 'Püstə', 'Soya', 'Sarımsaq', 'Əncir', 'Xiyar', 'Mərcimək', 'Şəkər çuğunduru', 'Günəbaxan', 'Noxud', 'Lobya'],
                'stats' => [['Doza / 100 l su', '100–250 q'], ['Tətbiq sayı', '1–4 dəfə']],
                'how' => 'Yarpaqdan və ya damcı ilə tətbiq edilir; ehtiyaca görə 1–4 dəfə təkrarlana bilər.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'grain', 'filter' => 'Dənli bitkilər', 'icon' => 'wheat',
                'title' => 'Dənli bitkilər',
                'crops' => ['Arpa', 'Buğda', 'Qarğıdalı', 'Düyü (çəltik)'],
                'stats' => [['Doza / 100 l su', '100–250 q']],
                'how' => 'Yarpaqdan tətbiq edilir.',
                'methods' => ['Yarpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Hər hansı mikroelementin çatışmazlığı müşahidə olunursa, Merkür Mix ilə bu problem tez və effektiv şəkildə aradan qaldırılır.',
        'lead'  => 'MERKÜR MIX bitkilər üçün tamamilə EDTA ilə şelatlaşdırılmış, yüksək dərəcədə konsentrasiyalı və balanslı mikroqida məhluludur. Tərkibi bitkilərin ümumi qida ehtiyaclarına uyğun şəkildə nizamlanmışdır və bitkilərin mikroelement tələbatına qısa müddətdə cavab verən zəngin tərkibli qida məhlulu kimi hazırlanmışdır.',
        'visible'  => 1,
        'sections' => [
            ['Balanslı mikroqidalanma', 'Məhlulun tərkibindəki sink (Zn), dəmir (Fe), bor (B), mis (Cu), manqan (Mn) və molibden (Mo) elementləri bitkilərin balanslı və sağlam qidalanmasını təmin edir, böyümə və inkişafı dəstəkləyir. Metal iz elementlərin hamısı EDTA ilə şelatlaşdırıldığı üçün məhsul qələvi torpaqlarda belə bitki tərəfindən asanlıqla mənimsənilir.'],
            ['Niyə mikroelementlər vacibdir?', 'Yüksək məhsuldar və keyfiyyətli məhsul əldə etmək üçün yalnız N, P, K (azot, fosfor, kalium) gübrələri kifayət etmir — bitkilərin mikroelement ehtiyacının da vaxtında və tam qarşılanması vacibdir. İz elementlər əsas qida maddələri ilə sinergiya içində işləyərək bitkidə yüksək məhsul və keyfiyyət üçün zəruri olan fizioloji əsasları formalaşdırır.'],
            ['Çatışmazlığın aradan qaldırılması', 'Hər hansı mikroelementin çatışmazlığı müşahidə olunursa, MERKÜR MIX tətbiqi ilə bu problem tez və effektiv şəkildə aradan qaldırılır. Məhsul yüksək dərəcədə konsentrasiyalı, tam EDTA şelatlı və asan mənimsənilən formadadır.'],
        ],
    ],
];

require INC . '/product-page.php';
