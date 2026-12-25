<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Sakura NP — product page content.
 * Source: florafaunabaku.com/az/mehsullar/sakura (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'sakura',
    'image_alt' => 'Sakura NP gübrə qabı',

    'tags'   => [['NP + Kalsium + Maqnezium', 'green'], ['Yarpaqdan və torpaqdan', 'pink']],
    'badges' => [['leaf', 'Ca və Mg ilə zənginləşdirilmiş']],
    'lead'   => 'Fosfor, kalsium və maqneziumla zəngin NP gübrəsi. Meyvə formalaşması dövründə bitkidə çətin daşınan Ca və Mg çatışmazlığını aradan qaldırır, meyvənin sürətli böyüməsinə, dad və rəngin artmasına kömək edir.',

    'npk' => [
        ['N', '5', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '20,7', 'Fosfor'],
        ['CaO', '4', 'Kalsium'],
        ['MgO', '4', 'Maqnezium'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–500 ml / 100 l su'],
        ['sprout', 'Torpaqdan', '300–1000 ml / da'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'benefits' => [
        ['star', 'Sürətli meyvə inkişafı', 'Tətbiq edildikdə meyvələr xeyli sürətli böyüyür, dad və rəng qısa müddətdə artır.'],
        ['shield', 'Çiçək ucu çürüməsinə qarşı', 'Pomidor, bibər, xiyar və bostan bitkilərində çiçək ucunun çürüməsi və meyvə deformasiyalarının qarşısını almağa kömək edir.'],
        ['apple', 'Almada qara ləkə', 'Almada rast gəlinən qara ləkə kimi problemlərin aradan qaldırılmasına kömək edir.'],
        ['drop', 'Tez mənimsənilir', 'Yarpaq və meyvələrə püskürtüldükdə N, P, Ca və Mg stomalardan tez və effektiv şəkildə əmilir.'],
        ['layers', 'Bir məhsulda bir neçə məhsulun işi', 'Qeyri-mobil elementləri bir arada birləşdirir — ehtiyacı üç-dörd ayrı məhsulla qarşılamağa ehtiyac qalmır.'],
        ['molecule', 'Stabil formula', 'Avropada geniş istifadə olunan Rhenania fosfat və bazik slaq mənbələri ilə zənginləşdirilərək stabilləşdirilib.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makroelementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '5%', 'sub' => [
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '2%'],
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '3%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '20,7%'],
                ],
            ],
            [
                'label' => 'İkinci dərəcəli elementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'Ca', 'name' => 'Kalsium oksid (CaO)', 'value' => '4%'],
                    ['sym' => 'Mg', 'name' => 'Maqnezium oksid (MgO)', 'value' => '4%'],
                ],
            ],
        ],
        'notes' => [
            'Ca və Mg meyvə formalaşması zamanı bitkidə çətin daşınan (qeyri-mobil) elementlərdir — Sakura onları bir arada verir.',
            'Yarpaqdan püskürtüldükdə qida elementləri stomalardan tez mənimsənilir.',
            'Yarpaqdan və torpaqdan tətbiq oluna bilər.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza bitki qrupuna və tətbiq üsuluna görə dəyişir: yarpaqdan — <strong>100 litr suya</strong>, torpaqdan — <strong>dekara (da)</strong> görə.',
        'groups' => [
            [
                'id' => 'fruit', 'filter' => 'Meyvə bağları', 'icon' => 'apple',
                'title' => 'Meyvə və qoz-fındıq bağları',
                'crops' => ['Alma', 'Armud', 'Albalı', 'Sitrus meyvələri', 'Fındıq', 'Fıstıq', 'Bağ bitkiləri', 'Qoz', 'Şaftalı', 'Gavalı', 'Nar', 'Əncir'],
                'stats' => [
                    ['Yarpaqdan / 100 l su', '100–300 ml'],
                    ['Torpaqdan / da', '500–1000 ml'],
                    ['Tətbiq sayı', '2–4 dəfə'],
                ],
                'how' => 'Çiçəklər töküldükdən və meyvələr görünməyə başladıqdan sonra, meyvə inkişafı dövründə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'field', 'filter' => 'Tarla və bostan', 'icon' => 'wheat',
                'title' => 'Tarla, bostan və yarpaqlı bitkilər',
                'crops' => ['Pambıq', 'Günəbaxan', 'Qarğıdalı', 'Soğan', 'Sarımsaq', 'Kartof', 'Yemiş', 'Qarpız', 'Qabaq', 'Şəkər çuğunduru', 'İspanaq', 'Kahı', 'Vika (Fiğ)', 'Yonca'],
                'stats' => [
                    ['Yarpaqdan / 100 l su', '200–500 ml'],
                    ['Torpaqdan / da', '500–1000 ml'],
                    ['Tətbiq sayı', '2–4 dəfə, 10 gün fasilə ilə'],
                ],
                'how' => 'Çiçəklənmə mərhələsində, meyvə əmələgəlmə dövründə 10 günlük fasilə ilə tətbiq edilir.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
            [
                'id' => 'veg', 'filter' => 'Tərəvəz və dənli', 'icon' => 'tomato',
                'title' => 'Tərəvəz, dənli və paxlalı bitkilər',
                'crops' => ['Pomidor', 'Bibər', 'Badımcan', 'Digər tərəvəzlər', 'Buğda', 'Arpa', 'Yulaf', 'Çəltik', 'Çiyələk', 'Kahı', 'Bamya', 'Xaşxaş', 'Mərcimək', 'Noxud', 'Xiyar', 'Lobya', 'Soya'],
                'stats' => [
                    ['Yarpaqdan / 100 l su', '100–200 ml'],
                    ['Torpaqdan / da', '300–500 ml'],
                ],
                'how' => 'Çiçəklənmədən sonra, vegetativ dövrdə tətbiq edilir. İstixanada və açıq sahədə istifadə olunur.',
                'methods' => ['Yarpaqdan', 'Torpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Bir arada çətinliklə rast gəlinən qeyri-mobil elementləri birləşdirən, lazım olan dövrdə istifadə üçün xüsusi hazırlanmış məhsul.',
        'lead'  => 'SAKURA NP-də Ca və Mg elementlərinin birləşməsi, xüsusilə mobil olmayan bu elementlərin meyvə formalaşması zamanı daşınmaması nəticəsində yaranan çatışmazlıqları həll etmək məqsədi daşıyır. Meyvə və tərəvəzlərdə bitkinin yarpaqlarına və meyvələrinə birbaşa püskürtülərək NP, Ca və Mg elementlərinin stomalardan tez və effektiv şəkildə əmilməsini və onların bioloji funksiyalarının sürətlə həyata keçirilməsini təmin edir.',
        'visible'  => 1,
        'sections' => [
            ['Praktikada nəticə', 'Praktikada SAKURA bitkilərə tətbiq edildikdə meyvələr xeyli sürətli böyüyür, xüsusilə dad və rəng qısa müddətdə artır. Məsələn, pomidor, bibər, xiyar və bostan bitkilərində (qarpız, yemiş və s.) çiçək ucunun çürüməsi, meyvə deformasiyaları kimi problemlər müşahidə edilir və bu məhsulun istifadəsi ilə həmin problemlərin qarşısını almaq mümkündür. Eləcə də almada rast gəlinən qara ləkə kimi problemlər SAKURA ilə müalicə olunduqda aradan qaldırılır.'],
            ['Fosfor (P) bitkidə nə edir?', '<ul>
                <li>Enerji transferi, karbohidratların (şəkər və nişasta) daşınması və depolanması proseslərində əhəmiyyətli rol oynayır.</li>
                <li>Nüklein turşularının (DNA və RNA) sintezində və genetik məlumatın ötürülməsində mühüm funksiyalar yerinə yetirir.</li>
                <li>Çiçək, meyvə və kök strukturlarının inkişafını təşviq edir.</li>
                <li>Hüceyrələrin bölünməsini və yeni hüceyrələrin formalaşmasını stimullaşdırır.</li>
                <li>Meristem toxumalarının böyüməsini nizamlamağa kömək edir.</li>
            </ul>'],
            ['Maqnezium (Mg) bitkidə nə edir?', '<ul>
                <li>Xlorofil molekulunun mərkəzi atomu kimi fotosintez prosesində mühüm rol oynayır.</li>
                <li>Fosforun hüceyrələr arası daşınmasında və hüceyrələrdə yerləşdirilməsində əhəmiyyətli rol oynayır.</li>
                <li>Amin turşularının polipeptidlərə çevrilməsi prosesində iştirak edir.</li>
                <li>Enzim aktivliyinin tənzimlənməsində katalizator funksiyası daşıyır.</li>
            </ul>'],
            ['Kalsium (Ca) bitkidə nə edir?', '<ul>
                <li>Hüceyrə divarlarının formalaşmasında mühüm struktur komponentdir.</li>
                <li>Hüceyrə böyüməsi və uzanması proseslərini dəstəkləyir.</li>
                <li>Hüceyrə membranlarının keçiriciliyini tənzimləyir.</li>
                <li>Çiçəklənməni və kök inkişafını stimullaşdırır.</li>
                <li>Nitrat azotunun biosintezində əhəmiyyətli rol oynayır.</li>
                <li>Bitkinin xəstəliklərə, quraqlığa və stress şəraitinə qarşı davamlılığını artırır.</li>
            </ul>'],
            ['Bir məhsulda bir neçə məhsulun işi', 'Qısacası, bir arada çətinliklə rast gəlinən qeyri-mobil elementləri birləşdirən, lazım olan dövrdə istifadə üçün xüsusi hazırlanmış mükəmməl bir məhsuldur. Bu məhsul olmadan həmin ehtiyacları üç-dörd fərqli məhsulla ayrı-ayrılıqda qarşılamaq iqtisadi, texniki və işçi qüvvəsi baxımından əlverişsizdir.'],
            ['Stabil formula', 'SAKURA fosfor tərkibli klassik gübrələrlə yanaşı, Rhenania fosfat və bazik slaq kimi Avropada geniş istifadə edilən fosfor, kalsium və maqnezium mənbələri ilə zənginləşdirilərək stabilləşdirilmişdir. Klassik mənbələrlə bu səviyyədə stabillik əldə etmək çox çətindir.'],
        ],
    ],
];

require INC . '/product-page.php';
