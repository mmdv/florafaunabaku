<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Squadron Iron 6 — product page content.
 * Source: florafaunabaku.com/az/mehsullar/squadron-iron-6 (composition, description, application table).
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'squadron-iron-6',
    'image_alt' => 'Squadron Iron 6 dəmir şelatı',

    'tags'   => [['Dəmir şelatı (EDTA)', 'green'], ['Torpaqdan və yarpaqdan', 'pink']],
    'badges' => [['leaf', 'Sarılığa qarşı']],
    'lead'   => 'Bitkilərdə ən çox rast gəlinən mikroelement çatışmazlığı — dəmir çatışmazlığı üçün EDTA-şelatlı dəmir gübrəsi. Dəmir tamamilə suda həll olur, yüksək pH-lı və əhəngli torpaqlarda belə bitki tərəfindən mənimsənilir.',

    'npk' => [
        ['Fe', '6', 'Suda həll olan dəmir'],
        ['Fe-EDTA', '4,8', 'Şelatlı dəmir'],
    ],

    'facts' => [
        ['flask', 'Tərəvəzlər', '2 kq / da'],
        ['sprout', 'Üsul', 'Torpaq, damcı, yarpaq'],
        ['calendar', 'Vaxt', 'Yazda, vegetasiya başlayanda'],
    ],

    'benefits' => [
        ['leaf', 'Sarılığı tez aradan qaldırır', 'Tətbiqdən sonra birinci həftədə yeni yaşıl yarpaqlar yaranır; dəmir çatışmazlığından yaranan sarımtıllıq tez aradan qalxır.'],
        ['molecule', 'Yüksək keyfiyyətli şelat', 'Torpağın quruluşu və pH səviyyəsindən asılı olmayaraq dəmir bitki tərəfindən rahat mənimsənilir və yararlı vəziyyətdə qalır.'],
        ['sprout', 'Daha tünd yaşıl yarpaq', 'Yarpaq rəngini tündləşdirir, yarpaq qalınlığını artırır və günəş enerjisindən daha çox faydalanmağa imkan verir.'],
        ['drop', 'Çevik tətbiq', 'Torpağa, damcı suvarma, salma və injeksiya sistemləri ilə, lazım gəldikdə isə yarpaqdan püskürtmə ilə verilir.'],
        ['star', 'Az dozada yüksək effekt', 'Damcı suvarmada az miqdarda verilən dozalar belə yüksək effekt göstərir.'],
        ['shield', 'Soyuq dövrdə dəstək', 'Soyuq qış aylarında becərilən bitkilərə birbaşa fayda verir, bitkini canlandırır və inkişafını dəstəkləyir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Mikroelement',
                'rows'  => [
                    ['sym' => 'Fe', 'name' => 'Suda həll olan dəmir (Fe)', 'value' => '6%', 'sub' => [
                        ['EDTA ilə şelatlanmış dəmir (Fe)', '4,8%'],
                    ]],
                ],
            ],
        ],
        'ph' => [
            ['Fe', 5, 9],
        ],
        'notes' => [
            'Dəmirin hamısı suda həll olur.',
            'Mis (Cu) və qurğuşun (Pb) tərkibli maddələrlə qarışdırılmamalıdır.',
            'Tətbiqdən sonra yetərli suvarma vacibdir.',
        ],
    ],

    'application' => [
        'intro'  => 'Torpaqdan və damcı suvarma ilə tətbiq olunur. Ağaclarda ən yaxşı vaxt yazda, ağacların oyanmağa başladığı dövrdür: ağacın yarpaq kölgəsi (proyeksiyası) altında torpaq bir qədər qazılır, preparat torpağa tökülüb su ilə həll edilərək kök zonasına verilir, sonra torpaq örtülür.',
        'groups' => [
            [
                'id' => 'veg', 'filter' => 'Tərəvəzlər', 'icon' => 'tomato',
                'title' => 'Bütün tərəvəzlər (istixanada)',
                'crops' => ['İstixana tərəvəzləri'],
                'stats' => [['Doza / da', '2 kq']],
                'how' => 'Bitkilərin aktiv inkişaf dövründə tətbiq olunur.',
                'methods' => ['Torpaqdan', 'Damlama'],
            ],
            [
                'id' => 'fruit', 'filter' => 'Meyvə ağacları', 'icon' => 'apple',
                'title' => 'Meyvə ağacları',
                'crops' => ['Meyvə ağacları'],
                'stats' => [['Yeni əkilmiş ting', '10–20 q / ağac'], ['Gənc ağac', '20–50 q / ağac'], ['Yaşlı (məhsuldar) ağac', '100–300 q / ağac']],
                'how' => 'Yazda, ağaclar oyanmağa başlayanda yarpaq kölgəsi altında kök zonasına verilir.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'citrus', 'filter' => 'Sitrus və qoz-fındıq', 'icon' => 'grape',
                'title' => 'Sitrus meyvələri, püstə, fındıq',
                'crops' => ['Sitrus meyvələri', 'Püstə', 'Fındıq'],
                'stats' => [['Gənc ağac', '50–100 q / ağac'], ['Yaşlı ağac', '200–250 q / ağac']],
                'how' => 'Yazda, ağaclar oyanmağa başlayanda yarpaq kölgəsi altında kök zonasına verilir. Sitrus bitkilərində yaydan əvvəl tətbiq olunmalıdır.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'garden', 'filter' => 'Bağ bitkiləri', 'icon' => 'leaf',
                'title' => 'Bağ bitkiləri',
                'crops' => ['Bağ bitkiləri'],
                'stats' => [['Doza', '50–100 q / bitki']],
                'how' => 'Yazda, ağaclar oyanmağa başlayanda kök zonasına torpaq vasitəsilə tətbiq olunur.',
                'methods' => ['Torpaqdan'],
            ],
            [
                'id' => 'berry', 'filter' => 'Çiyələk və dekorativ', 'icon' => 'strawberry',
                'title' => 'Çiyələk və dekorativ bitkilər',
                'crops' => ['Çiyələk', 'Dekorativ bitkilər'],
                'stats' => [['Doza / da', '5 kq']],
                'how' => 'Bitkilərin aktiv inkişaf dövründə torpaqdan tətbiq olunur.',
                'methods' => ['Torpaqdan'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Vacib olan torpaqdakı ümumi dəmir miqdarı deyil, onun bitki üçün yararlı formaya keçməsidir.',
        'lead'  => 'Bitkilərdə ən çox çatışmazlığı müşahidə olunan mikroelement dəmirdir (Fe). Dəmir çatışmazlığının əsas səbəbi torpaqda dəmirin az olması deyil, torpaqda həddindən artıq əhəng (CaCO<sub>3</sub>) olması, torpaq pH-ının yüksək qalması və quraq şəraitin təsiridir.',
        'visible'  => 1,
        'sections' => [
            ['Torpaq analizi nə göstərir?', 'Ən çox buraxılan səhvlərdən biri torpağın dəmir baxımından zəngin olduğunu düşünməkdir: torpaq analizində kifayət qədər dəmir göründüyü üçün əlavə dəmir gübrəsi verilmir. Burada əsas diqqət yetirilməli olan torpağın pH dəyəri və tərkibindəki kalsium karbonatın (CaCO<sub>3</sub>) miqdarıdır. Torpağın pH-ı yüksəkdirsə, bitki dəmiri çətin mənimsəyəcək. Həmçinin laboratoriyanın nəticələrdə dəmiri “torpaqda mövcud olan dəmir” kimi deyil, “torpaqda mövcud olan, bitkinin ala biləcəyi dəmir” kimi göstərməsinə diqqət edilməlidir. Torpağın sıxlaşması, su basması, uzunmüddətli yağıntılar və həddindən artıq suvarma nəticəsində CO<sub>2</sub>-nin toplanması da dəmir çatışmazlığına səbəb olur.'],
            ['Yüksək keyfiyyətli şelat', 'SQUADRON Iron 6 dəmir çatışmazlığının aradan qaldırılması üçün həm torpaqdan, həm də yarpaqdan tətbiq üçün uyğundur və yarpaqdan asanlıqla mənimsənilən formadadır. Tərkibində istifadə olunan yüksək keyfiyyətli şelat sayəsində torpağın quruluşu və pH səviyyəsindən asılı olmayaraq dəmir bitki tərəfindən rahatlıqla mənimsənilir və yararlı vəziyyətdə qalır.'],
            ['Dəmirin bitkidəki əsas rolu', '<ul>
                <li>Bioloji azot bağlanması üçün vacib elementlərdən biridir.</li>
                <li>Zülal sintezi üçün kifayət qədər yararlı dəmir tələb olunur.</li>
                <li>Xlorofil istehsalında və oksigenin daşınmasında mühüm rol oynayır.</li>
                <li>Tənəffüs prosesində iştirak edən ferment sistemlərinin vacib hissəsidir.</li>
                <li>Yarpaq qalınlığını artırır, qida maddələrinin mənimsənilməsini və məhsuldarlığı yüksəldir.</li>
                <li>Yarpaq rəngini tündləşdirir və günəş enerjisindən daha çox faydalanmağa şərait yaradır.</li>
            </ul>'],
            ['Dəmir çatışmazlığının səbəbləri', '<ul>
                <li>Həddindən artıq fosforlu gübrələrin istifadəsi</li>
                <li>Torpaqda manqanın (Mn) çox olması</li>
                <li>Soyuq və rütubətli torpaq şəraiti</li>
                <li>Torpaqda əhəngin (Ca) çoxluğu</li>
                <li>Yüksək pH-lı torpaqlar (və ya yüksək əhəng tərkibli gübrələr)</li>
            </ul>'],
            ['Nə vaxt tətbiq etməli?', '<ul>
                <li>Meyvə ağaclarında — ilkbaharın əvvəlində</li>
                <li>Sitrus bitkilərində — yaydan əvvəl</li>
                <li>Bağ və bəzək bitkilərində — əkinlə birlikdə və ya vegetativ aktivlik başlayanda</li>
            </ul>
            <p>Tətbiqdən sonra birinci həftədə yeni yaşıl yarpaqların yaranması müşahidə edilir. Dəmir çatışmazlığından yaranan sarımtıllıq tez aradan qalxır, bitki daha canlı və tünd yaşıl rəng alır.</p>'],
            ['İstifadə qaydaları', '<ul>
                <li>Torpağa suda həll edilmiş formada verilə bilər.</li>
                <li>Salma, damcı suvarma və ya injeksiya sistemləri ilə tətbiq olunur.</li>
                <li>Lazım gəldikdə yarpaqdan püskürtmə şəklində də istifadə edilə bilər.</li>
                <li>Meyvə bağlarında və üzüm plantasiyalarında torpağa qarışdırılaraq verilməlidir.</li>
                <li>Tətbiqdən sonra yetərli suvarma vacibdir.</li>
                <li>Mis (Cu) və qurğuşun (Pb) tərkibli maddələrlə qarışdırılmamalıdır.</li>
                <li>Damcı suvarmada az miqdarda verilən dozalar belə yüksək effekt göstərir.</li>
                <li>Soyuq qış aylarında becərilən bitkilərə birbaşa fayda verir, bitkini canlandırır və inkişafını dəstəkləyir.</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
