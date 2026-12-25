<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Star Magic Combifert — product page content.
 * Source: STAR MAGIC COMBIFERT label (pdf) supplied by Flora Fauna Baku; manufacturer ANTPAŞ TARIM, Antalya.
 * The label has no product description, so there is no benefits section.
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $foliar, ?string $drip, string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => array_values(array_filter([['Yarpaqdan / 100 l su', $foliar], $drip ? ['Damcı ilə / da', $drip] : null, ['Tətbiq sayı', $count]])),
    'how' => $how, 'methods' => $drip ? ['Yarpaqdan', 'Damlama'] : ['Yarpaqdan'],
];
$afterSet = 'Meyvə əmələ gəldikdən sonra tətbiq edilir.';

$product = [
    'slug'      => 'star-magic-combifert',
    'image_alt' => 'Star Magic Combifert — mikroelement tərkibli qarışıq gübrə, 1 kq',

    'tags'   => [['Mikroelement qarışığı', 'green'], ['EC gübrəsi', 'pink']],
    'badges' => [['layers', '5 mikroelement bir arada']],
    'lead'   => 'Bor, mis, dəmir, manqan və sink tərkibli suda həll olan qarışıq mikroelement gübrəsi. Yarpaqdan və damcı suvarma ilə tətbiq olunur.',

    'npk' => [
        ['Fe', '5', 'Dəmir'],
        ['Zn', '4', 'Sink'],
        ['Mn', '3', 'Manqan'],
    ],
    'micro' => ['B' => 'Bor — 1%', 'Cu' => 'Mis — 0,5%'],

    'facts' => [
        ['flask', 'Yarpaqdan', '50–100 q / 100 l su'],
        ['drop', 'Damcı ilə', '1–2,5 kq / da'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Suda həll olan mikroelementlər',
                'rows'  => [
                    ['sym' => 'Fe', 'name' => 'Suda həll olan dəmir (Fe)', 'value' => '5%'],
                    ['sym' => 'Zn', 'name' => 'Suda həll olan sink (Zn)', 'value' => '4%'],
                    ['sym' => 'Mn', 'name' => 'Suda həll olan manqan (Mn)', 'value' => '3%'],
                    ['sym' => 'B',  'name' => 'Suda həll olan bor (B)', 'value' => '1%'],
                    ['sym' => 'Cu', 'name' => 'Suda həll olan mis (Cu)', 'value' => '0,5%'],
                ],
            ],
        ],
        'notes' => [
            'Normal şəraitdə təkbaşına tətbiq olunur; zərurət yarandıqda digər gübrələrlə birlikdə istifadə edilə bilər.',
            'Yağlarla, qələvi reaksiyalı, kükürd və mis tərkibli preparatlarla qarışdırılmamalıdır.',
            'Tətbiqdən əvvəl qab (kavanoz) testi aparılmalıdır.',
            'Xalis miqdar: 1 kq.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, damcı suvarma ilə doza isə <strong>dekar</strong> hesabı ilə verilir. Torpaq və/və ya yarpaq analizinin nəticələrinə əsasən tətbiq tövsiyə olunur.',
        'groups' => [
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Açıq sahə tərəvəzləri', ['Açıq sahə tərəvəzləri'], '50–75 q', '1000–2000 q', '3–4 dəfə', $afterSet),
            $app('veg', 'Tərəvəz və bostan', 'greenhouse', 'İstixana tərəvəzləri', ['İstixana tərəvəzləri'], '50–75 q', '1000–2000 q', '3–4 dəfə', $afterSet),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Yemiş və qarpız', ['Yemiş', 'Qarpız'], '50–75 q', '1000–2000 q', '3–4 dəfə', $afterSet),
            $app('fruit', 'Meyvə və üzüm', 'grape', 'Üzüm bağları', ['Üzüm'], '50–75 q', '1000–2000 q', '2–3 dəfə', 'Salxım əmələgəlməsinin başlanğıcından etibarən tətbiq edilir.'),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Yumşaq çəyirdəkli meyvələr', ['Yumşaq çəyirdəkli meyvələr'], '75–100 q', '1500–2500 q', '3–4 dəfə', $afterSet),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Sərt çəyirdəkli meyvələr', ['Sərt çəyirdəkli meyvələr'], '75–100 q', '1500–2500 q', '3–4 dəfə', $afterSet),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Sitrus, zeytun, banan', ['Sitrus bitkiləri', 'Zeytun', 'Banan'], '75–100 q', '1500–2500 q', '3–4 dəfə', $afterSet),
            $app('fruit', 'Meyvə və üzüm', 'strawberry', 'Banan, kivi, çiyələk və s.', ['Banan', 'Kivi', 'Çiyələk'], '75–100 q', '1500–2500 q', '3–4 dəfə', $afterSet),
            $app('field', 'Tarla bitkiləri', 'wheat', 'Sənaye və taxıl bitkiləri', ['Sənaye bitkiləri', 'Taxıl bitkiləri'], '75–100 q', '1500–2500 q', '3–4 dəfə', 'Sünbülləmə dövründən etibarən tətbiq edilir.'),
            $app('other', 'Digər', 'flower', 'Kəsim çiçəkçiliyi', ['Kəsim çiçəkləri'], '50–75 q', '1000–2000 q', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
            $app('other', 'Digər', 'leaf', 'Göbələk', ['Göbələk'], '50–75 q', null, '2–3 dəfə', 'Miselyumun inkişaf dövründən etibarən tətbiq edilir.'),
        ],
    ],

    'about' => [
        'lead'  => 'Star Magic Combifert bor (B), mis (Cu), dəmir (Fe), manqan (Mn) və sink (Zn) tərkibli qarışıq mikroelement gübrəsidir. Bütün elementlər suda həll olan formadadır.',
        'visible'  => 1,
        'sections' => [
            ['Xəbərdarlıqlar', '<ul>
                <li>Məhsulu yalnız zəruri olan sahələrdə istifadə edin, tövsiyə olunan tətbiq normasını aşmayın.</li>
                <li>İstifadədən əvvəl məhsulu yaxşıca çalxalayın.</li>
                <li>Tətbiq zamanı uyğun qoruyucu geyim, eynək, maska, əlcək və çəkmələrdən istifadə edin, məhsulu tənəffüs etməyin.</li>
                <li>Göz və ya dəri ilə təmas baş verdikdə bol su ilə yuyun.</li>
                <li>Uşaqlardan və ev heyvanlarından uzaq saxlayın.</li>
            </ul>'],
            ['Saxlanma şəraiti', 'Məhsulu orijinal qablaşdırmasında, ağzı möhkəm bağlı vəziyyətdə, quru və sərin anbarlarda saxlayın. Birbaşa günəş şüalarının təsirinə məruz qoymayın. Saxlanma temperaturu +5°C ilə +35°C arasında olmalıdır.'],
            ['Məhsul haqqında', '<ul>
                <li>Xalis miqdar: 1 kq</li>
                <li>Lisenziya №: 1031 · Qeydiyyat №: 30301</li>
                <li>İstehsalçı: ANTPAŞ TARIM LTD. ŞTİ., Döşemealtı / Antalya, Türkiyə</li>
                <li>Rəsmi distribütor: Flora Fauna Baku</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
