<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Venüs 5-5-5+ME — product content.
 * The layout comes from includes/partials/product.php; this file holds only data.
 * To add a product: copy this file, rename it to the product slug, change the data,
 * and add the slug to includes/data/products.php.
 */
$product = [
    'name'      => 'Venüs 5-5-5+ME',
    'title'     => 'Venüs',
    'grade'     => '5-5-5+ME',
    'image'     => 'venus-1.jpg',
    'image_alt' => 'Venüs 5-5-5+ME maye gübrə qabı',

    'tags'   => [['Maye gübrə', 'green'], ['NPK + Mikroelementlər', 'pink']],
    'badges' => [['drop', 'Maye forma'], ['leaf', 'Ekoloji təsərrüfata yararlı']],
    'lead'   => 'Azot, fosfor və kalium ilə yanaşı mis, dəmir, manqan, bor, molibden və sink ilə zəngin maye gübrə. Çiçəklənmə, meyvə tutma və stress dövrlərində bitkini tam qidalandırır.',

    'npk' => [
        ['N', '5', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '5', 'Fosfor'],
        ['K<sub>2</sub>O', '5', 'Kalium'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Mo' => 'Molibden', 'Zn' => 'Sink'],
    'micro_note' => 'EDTA-şelatlı',

    'facts' => [
        ['flask', 'Doza', '100–300 ml / 100 l su'],
        ['sprout', 'Üsul', 'Yarpaqdan və damlama'],
        ['calendar', 'İnterval', 'Hər 15 gündə bir'],
    ],

    'benefits' => [
        ['fruit-drop', 'Meyvə tökülməsini azaldır', 'Meyvə tökülməsini minimuma endirir, bol çiçəklənməni və meyvə tutmasını təşviq edir.'],
        ['star', 'Keyfiyyətli, dolğun meyvə', 'Meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir; iriliyi, forması və keyfiyyəti artır.'],
        ['sugar', 'Şəkər miqdarını artırır', 'Meyvədə şəkər miqdarını artırır, dad və satış keyfiyyətini yaxşılaşdırır.'],
        ['shield', 'Stress dövründə dəstək', 'Soyuq, istilik, nəmlik və qida çatışmazlığı kimi stress hallarında bitkinin qidalanmasını bərpa edir.'],
        ['blossom', 'Çiçəklənmə və tozlanma', 'Həssas çiçək dövründə polen əmələ gəlməsini və tozlanmanı dəstəkləyir, bitki inkişafını sürətləndirir.'],
        ['molecule', 'EDTA-şelatlı mikroelementlər', 'Bütün metal iz elementləri şelatlaşdırılıb — qələvi torpaqlarda belə bitki tərəfindən asanlıqla mənimsənilir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '5.0%', 'sub' => [
                        ['Karbamid azotu', '3.0%'],
                        ['Ammonium azotu', '1.0%'],
                        ['Nitrat azotu', '1.0%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '5.0%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '5.0%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',      'value' => '0.05%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',     'value' => '0.05%', 'edta' => true],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',   'value' => '0.05%', 'edta' => true],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)',  'value' => '0.05%', 'edta' => true],
                    ['sym' => 'Mo', 'name' => 'Molibden (Mo)', 'value' => '0.005%'],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',    'value' => '0.05%', 'edta' => true],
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
            'Makro və mikroelementlərin hamısı suda həll olur.',
            'Mis (Cu), dəmir (Fe), manqan (Mn), sink (Zn) — hamısı EDTA ilə şelatlaşdırılmışdır.',
            'Biuret miqdarı aşağıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Bütün bitkilər üçün doza <strong>100–300 ml / 100 litr su</strong>. Bitkinizi tapın və tətbiq sayına baxın.',
        'groups' => [
            [
                'id' => 'fruit', 'filter' => 'Meyvə və texniki', 'icon' => 'apple',
                'title' => 'Meyvə, üzüm və texniki bitkilər',
                'crops' => ['Alma', 'Armud', 'Şaftalı', 'Ərik', 'Albalı', 'Gavalı', 'Üzüm', 'Sitrus bitkiləri', 'Heyva', 'Fındıq', 'Püstə', 'Günəbaxan', 'Pambıq', 'Vişnə', 'Nar', 'Banan'],
                'dose' => '100–300 ml', 'count' => '2–4 dəfə',
                'how' => 'Vegetasiya başlanğıcından etibarən hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'veg', 'filter' => 'Tərəvəz və bostan', 'icon' => 'tomato',
                'title' => 'Tərəvəz, bostan və paxlalılar',
                'crops' => ['Pomidor', 'Bibər', 'Badımcan', 'Xiyar', 'Şəkər çuğunduru', 'Qarpız', 'Yemiş', 'Lobya', 'Araxis', 'Soğan', 'Bamiya', 'Kartof', 'Yulaf', 'Kələm', 'Cəfəri', 'Brokkoli', 'Gül kələmi', 'İspanaq', 'Sarımsaq', 'Mərcimək', 'Noxud', 'Vika (yem bitkisi)'],
                'dose' => '100–300 ml', 'count' => '2–4 dəfə',
                'how' => 'Vegetasiya başlanğıcından etibarən hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'berry', 'filter' => 'Çiyələk və yarpaqlı', 'icon' => 'strawberry',
                'title' => 'Çiyələk və yarpaqlı tərəvəzlər',
                'crops' => ['Çiyələk', 'Kahı', 'İspanaq', 'Enginar (artişok)'],
                'dose' => '100–300 ml', 'count' => '2–3 dəfə',
                'how' => 'Ting əkinindən 2–3 həftə sonra başlayaraq hər 15 gündə bir təkrarlanaraq yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'flower', 'filter' => 'Gül-çiçək və tütün', 'icon' => 'flower',
                'title' => 'Gül-çiçək və tütün',
                'crops' => ['Qərənfil', 'Qızılgül', 'Xrizantema', 'Gerbera', 'Tütün'],
                'dose' => '100–300 ml', 'count' => '1–3 dəfə',
                'how' => 'Böyümə və inkişaf dövründən etibarən ehtiyaca görə lazımi qədər yarpaqdan və damlama ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
            [
                'id' => 'grain', 'filter' => 'Dənli bitkilər', 'icon' => 'wheat',
                'title' => 'Dənli bitkilər',
                'crops' => ['Buğda', 'Arpa', 'Qarğıdalı', 'Çəltik'],
                'dose' => '100–300 ml', 'count' => '1–3 dəfə',
                'how' => 'Yarpaqdan tətbiq edilir.',
                'methods' => ['Yarpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Yüksək məhsuldar və keyfiyyətli məhsul yalnız N, P, K gübrələmə ilə deyil, həm də bitkilərin ehtiyac duyduğu mikroelementləri tam və vaxtında ödəməklə mümkündür.',
        'lead'  => 'Venüs 5-5-5+ME azot, fosfor və kalium kimi əsas bitki qida maddələri ilə yanaşı, mis, dəmir, manqan, bor, molibden və sink kimi əsas elementlərlə zəngin məzmunlu <strong>maye</strong> gübrədir. Bu xüsusiyyəti ilə həm vegetasiya dövründə, həm də məhsul verimliliyinə yönəlik, meyvələrin yetişmə dövrlərində də tövsiyə edilən vacib bir qida həllidir.',
        'visible'  => 1,
        'sections' => [
            ['Meyvə dövrü və stress halları', 'Meyvə tökülməsini minimuma endirir. Meyvələrin sərt və dolğun, rənglərinin canlı olmasını təmin edir. Meyvədə şəkər miqdarını artırır. Venüs xüsusilə çiçək-meyvə dövründə, bitkinin qidalanma stressi yaşadığı (soyuq, istilik, nəmlik, qida çatışmazlığı, qida alınmaması və s.) hallarda tətbiq edilən bir məhsuldur. İçərisində bir çox bitki qida maddəsi, daşıyıcı, inkişaf etdirici, ifrazatı stimullaşdırıcı maddələr vardır.'],
            ['Çiçəklənmə və tozlanma', 'Çiçəkli bitkilərdə çiçək dövrləri (polen əmələ gəlməsi, tozlanma) çox həssasdır. Bitkidə yaranan hər hansı bir stressə (hava, qida çatışmazlığı, daşınmaması və s.) görə polen əmələ gəlməsi yetərsiz, nəticədə tozlanma yetərsiz olur. Tozlanma normal olsa belə, meyvənin böyüklüyü, forması və rəngi normal olmaya bilər. Bu səbəblərə görə Venüs tətbiq edildiyi hər dövrdə bitkinin ümumi olaraq əvvəlcə qidalanmasını, sonra da inkişafını (yarpaq, tumurcuq, çiçək, meyvə, kök) sürətləndirir, bitkinin bütün qidalanmasını təmin edir.'],
            ['Soyuq dövrlər və istixanalar', 'Tətbiq edildiyi dövrə görə (çiçək dövründə çiçək inkişafını, meyvə dövründə isə meyvənin böyüməsini) etdiyi işlər dəyişir. Xüsusilə soyuq dövrlərdə yetişdirilən bitkilərdə (istixana) istilik düşdükcə bitkinin şəkər miqdarı artır, protein miqdarı azalır. Bu hadisə bitkinin həm yarpaq, həm də çiçək-meyvə-rəng inkişafını mənfi təsirləndirir. Venüs tətbiq edildikdə protein miqdarı artacağından bitki inkişafı, çiçək və meyvə inkişafı artır. Nəticədə meyvənin iriliyi, rəngi, forması, keyfiyyəti və verimi artır.'],
            ['Balanslaşdırılmış mikroqidalanma', 'Bitkilərin mikro qida maddələri (əsas elementlər) ehtiyacına qısa müddətdə cavab verən zəngin məzmunlu qida həllidir. Tərkibindəki EDTA-şelatlı sink, dəmir, bor, mis, manqan və molibden elementləri ilə bitkiyə balanslaşdırılmış qidalanma təmin edərək böyümə və inkişafı dəstəkləyir. Bitki hündürlüyünü, budaqların sayını və yarpaq sahəsini artırır. Bol çiçəklənməni, taxıl quruluşunu və meyvə dəstini təşviq edir. Meyvə düşməsini minimuma endirir. Bu xüsusiyyətləri ilə səmərəliliyi və keyfiyyəti əhəmiyyətli dərəcədə artırır. Təbii sərvətlərdən istehsal olunduğu üçün ekoloji kənd təsərrüfatında da istifadəyə yararlıdır.'],
            ['Niyə mikroelementlər vacibdir?', 'Yüksək məhsuldar və keyfiyyətli məhsul yalnız N, P, K gübrələmə ilə deyil, həm də bitkilərin ehtiyac duyduğu mikroelementləri tam və vaxtında ödəməklə mümkündür. Mikroelementlər əsas qida maddələri (azot, fosfor, kalium) ilə birlikdə işləyir və bitkidə yüksək səmərəlilik və keyfiyyət yaradacaq infrastruktur yaradır. Bütün metal iz elementləri EDTA ilə şelatlaşdırılmışdır. Bu səbəbdən qələvi torpaqlarda belə bitki orqanizminə asanlıqla daxil olur. Makromolekullar torpağa və yarpaqlara yapışır, bitki tərəfindən asanlıqla qəbul edilir.'],
        ],
    ],

    'related' => ['saturn-20-20-20me', 'herkul-5-5-5me', 'uranus-1512', 'sakura'],
];

$page = [
    'id'          => 'products',
    'title'       => 'Venüs 5-5-5+ME — maye NPK gübrə',
    'description' => 'Venüs 5-5-5+ME — azot, fosfor, kalium və EDTA-şelatlı mikroelementlərlə zəngin maye gübrə. Tərkib, tətbiq dozaları və üstünlükləri.',
    'image'       => $product['image'],
    'css'         => ['product.css'],
    'js'          => ['product.js'],
    'breadcrumbs' => [
        ['label' => t('nav.products'), 'url' => url(NAV['products'])],
        ['label' => $product['name']],
    ],
    'jsonld' => [[
        '@type'       => 'Product',
        'name'        => $product['name'],
        'image'       => SITE_URL . BASE_URL . 'assets/img/' . $product['image'],
        'description' => strip_tags($product['lead']),
        'brand'       => ['@type' => 'Brand', 'name' => SITE_NAME],
    ]],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>
<?php partial('product', ['product' => $product]); ?>
</main>
<?php require INC . '/footer.php'; ?>
