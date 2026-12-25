<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Ekiptechno Private 14-7-17+(2MgO)+(33SO3)+ME — product page content.
 * Source: florafaunabaku.com/az/mehsullar/ekiptechno-private-14-7-172mgo33-so3-me
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'ekiptechno-private-14-7-172mgo33-so3-me',
    'image_alt' => 'Ekiptechno Private gübrə qablaşdırması',

    'tags'   => [['Kristal toz, suda tam həll olur', 'green'], ['Torpaqdan və damcı ilə', 'pink']],
    'badges' => [['layers', '10-dan çox makro və mikroelement']],
    'lead'   => 'Azot, fosfor, kalium, maqnezium, yüksək miqdarda kükürd və mikroelementləri bir arada birləşdirən kombinasiyalı gübrə. Tərkibində nitrifikasiya inhibitoru (disiandiamid) və xelatlaşdırılmış dəmir var; yüksək pH-lı torpaqlarda qida elementlərindən daha yaxşı faydalanmağa kömək edir.',

    'npk' => [
        ['N', '14', 'Azot'],
        ['P<sub>2</sub>O<sub>5</sub>', '7', 'Fosfor'],
        ['K<sub>2</sub>O', '17', 'Kalium'],
        ['SO<sub>3</sub>', '33', 'Kükürd'],
    ],
    'micro'      => ['B' => 'Bor', 'Cu' => 'Mis', 'Fe' => 'Dəmir', 'Mn' => 'Manqan', 'Zn' => 'Sink'],
    'micro_note' => '+ MgO 2%',

    'facts' => [
        ['flask', 'Torpaqdan', '25–35 kq / da'],
        ['sprout', 'Damcı ilə', '2–5 kq / da'],
        ['calendar', 'Tətbiq sayı', 'Vegetasiyada 3 dəfə'],
    ],

    'benefits' => [
        ['layers', 'Kombinasiyalı qidalanma', 'Balanslı formada 10-dan çox makro və mikroelement — bütün bitkilər üçün bir preparatda.'],
        ['molecule', 'Nitrifikasiya inhibitoru', 'Xüsusi istehsal prosesi sayəsində tərkibində nitrifikasiya inhibitoru disiandiamid və xelatlaşdırılmış dəmir var.'],
        ['drop', 'Yüksək pH-lı torpaqlar üçün', 'Qida elementlərindən optimal faydalanmağa kömək edir, daha az gübrə ilə torpağın pH səviyyəsini aşağı salır; duzluluq və qələviliklə bağlı problemlərin qarşısını alır.'],
        ['sprout', 'Kök, çiçəklənmə və meyvə', 'Kök inkişafını, çiçəklənməni, meyvə tutumunu və vegetativ inkişafı yaxşılaşdırır.'],
        ['shield', 'Əlverişsiz havaya davamlılıq', 'Bitkinin əlverişsiz hava şəraitinə davamlılığını artırır.'],
        ['greenhouse', 'İntensiv əkinçilik üçün', 'İstixanalarda, tərəvəzçilikdə, meyvəçilikdə və çiçəkçilikdə rahatlıqla seçilən mürəkkəb preparat.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Makro və ikinci dərəcəli elementlər',
                'rows'  => [
                    ['sym' => 'N', 'name' => 'Ümumi azot (N)', 'value' => '14%', 'sub' => [
                        ['Nitrat azotu (NO<sub>3</sub>-N)', '3%'],
                        ['Ammonium azotu (NH<sub>4</sub>-N)', '7%'],
                        ['Karbamid azotu (NH<sub>2</sub>-N)', '4%'],
                    ]],
                    ['sym' => 'P', 'name' => 'Suda həll olan fosfor pentaoksid (P<sub>2</sub>O<sub>5</sub>)', 'value' => '7%'],
                    ['sym' => 'K', 'name' => 'Suda həll olan kalium oksid (K<sub>2</sub>O)', 'value' => '17%'],
                    ['sym' => 'Mg', 'name' => 'Suda həll olan maqnezium oksid (MgO)', 'value' => '2%'],
                    ['sym' => 'S', 'name' => 'Suda həll olan kükürd trioksid (SO<sub>3</sub>)', 'value' => '33%'],
                ],
            ],
            [
                'label' => 'Mikroelementlər',
                'note'  => '(suda həll olan)',
                'micro' => true,
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Bor (B)',     'value' => '0,01%'],
                    ['sym' => 'Cu', 'name' => 'Mis (Cu)',    'value' => '0,01%'],
                    ['sym' => 'Fe', 'name' => 'Dəmir (Fe)',  'value' => '0,5%'],
                    ['sym' => 'Mn', 'name' => 'Manqan (Mn)', 'value' => '0,1%'],
                    ['sym' => 'Zn', 'name' => 'Sink (Zn)',   'value' => '0,01%'],
                ],
            ],
        ],
        'notes' => [
            'Kristal toz şəklindədir, suda tamamilə həll olur.',
            'Tərkibində nitrifikasiya inhibitoru disiandiamid və xelatlaşdırılmış dəmir duzları var.',
            'Mis, kükürd, bordo qarışığı, qış və yay yağları, qələvi və turşu preparatlarından başqa bir çox dərmanla birlikdə istifadə edilə bilər. Ən yaxşısı əvvəlcədən kiçik sınaq qarışığı hazırlamaqdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Doza <strong>dekara (da)</strong> görə kiloqramla verilir. Torpaqdan vegetasiya dövründə <strong>3 dəfə</strong> tətbiq edilməlidir; damcı suvarma ilə də verilə bilər.',
        'groups' => [
            [
                'id' => 'veg', 'filter' => 'Tərəvəzlər', 'icon' => 'tomato',
                'title' => 'Tarla və istixana tərəvəzləri',
                'crops' => ['Tarla tərəvəzləri', 'İstixana tərəvəzləri'],
                'stats' => [['Doza / da', '25–30 kq'], ['Tətbiq sayı', '3 dəfə']],
                'how' => 'Vegetasiya dövründə tətbiq edilir.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'fruit', 'filter' => 'Meyvə ağacları', 'icon' => 'apple',
                'title' => 'Meyvə ağacları',
                'crops' => ['Meyvə ağacları'],
                'stats' => [['Doza / da', '30–35 kq'], ['Tətbiq sayı', '3 dəfə']],
                'how' => 'Vegetasiya dövründə tətbiq edilir.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'field', 'filter' => 'Tarla və sənaye', 'icon' => 'wheat',
                'title' => 'Tarla və sənaye bitkiləri',
                'crops' => ['Tarla bitkiləri', 'Sənaye (texniki) bitkiləri'],
                'stats' => [['Doza / da', '25–35 kq'], ['Tətbiq sayı', '3 dəfə']],
                'how' => 'Vegetasiya dövründə tətbiq edilir.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'drip', 'filter' => 'Damcı suvarma', 'icon' => 'drop',
                'title' => 'Damcı suvarma ilə',
                'crops' => ['Bütün meyvələr', 'Tərəvəzlər', 'Açıq sahə', 'İstixanalar'],
                'stats' => [['Doza / da', '2–5 kq']],
                'how' => 'Bütün növ meyvə və tərəvəzlərdə, açıq sahədə və istixanada damcı suvarma sistemi ilə verilir.',
                'methods' => ['Damlama'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Balanslaşdırılmış formada 10-dan çox makro və mikroelement ehtiva edən, bütün bitkilər üçün unikal kombinasiyalı qidalanma preparatı.',
        'lead'  => 'EKİPTECHNO PRİVATE 14-7-17+(2MgO)+(33SO<sub>3</sub>)+ME tərkibindəki azotun 7%-i ammonium azotu, 3%-i nitrat azotu, 4%-i isə karbamid azotu şəklindədir. Tərkibində 7% fosfor pentaoksid, çox yüksək miqdarda kalium, 2% maqnezium və çox yüksək miqdarda kükürd trioksid var. Bu makroelementlərə əlavə olaraq, xüsusi istehsal prosesi sayəsində nitrifikasiya inhibitoru disiandiamid və xelatlaşdırılmış dəmir duzları, həmçinin mis, manqan, sink və bor kimi mikroelementlər bitkinin asanlıqla mənimsədiyi formada mövcuddur.',
        'visible'  => 1,
        'sections' => [
            ['Yüksək pH-lı torpaqlar üçün', 'Ölkəmiz torpaqlarının pH dəyərləri ideal hesab olunan 5,5–6,5 aralığından xeyli yüksək olduğu üçün nə qədər gübrələmə etsək də, torpağın yüksək pH-ı bitkilərin qida maddələrini mənimsəməsinə mane olur. Ekiptechno Private ilə bir çox makro və mikroelementdən optimal səviyyədə faydalanılır, daha az gübrə istifadəsi ilə torpağın pH səviyyəsi aşağı düşür, yüksələn EC dəyərləri (duzluluq və qələvilik) ilə bağlı problemlərin də qarşısı alınır.'],
            ['Bitkiyə təsiri', 'Bütün bitkilərdə, bitkinin bütün inkişaf dövründə asanlıqla istifadə oluna bilər. Əlverişsiz hava şəraitinə davamlılıq təmin edir, kök inkişafını, çiçəklənməni və meyvə tutumunu, həmçinin vegetativ inkişafı yaxşılaşdırır.'],
            ['Digər preparatlarla qarışdırma', 'Mis, kükürd, bordo qarışığı, qış və yay yağları, qələvi və turşu preparatlarından başqa bir çox dərmanla rahatlıqla birlikdə istifadə edilə bilər. Preparatların bir-birinə təsirini yoxlamağın ən yaxşı və praktik yolu əvvəlcədən kiçik miqdarda qarışdıraraq sınaqdan keçirməkdir.'],
            ['Unikal kombinasiyalı preparat', 'Balanslaşdırılmış formada çoxlu sayda (10-dan çox) makro və mikroelement ehtiva etdiyi üçün bütün bitkilər üçün kombinasiyalı qidalanma preparatı kimi unikal məhsuldur. Xüsusilə intensiv kənd təsərrüfatı aparılan istixanalarda, çiçəkçilikdə, tərəvəzçilikdə və meyvəçilikdə rahatlıqla seçilə bilən mürəkkəb preparatdır.'],
        ],
    ],
];

require INC . '/product-page.php';
