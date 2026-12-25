<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Borzinc — product page content.
 * Source: BORZINC label text (docx) supplied by Flora Fauna Baku; manufacturer ANTPAŞ TARIM, Antalya.
 * Name, image and related products come from includes/data/products.php.
 */
$app = fn (string $id, string $filter, string $icon, string $title, array $crops, string $foliar, string $drip, string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => [['Yarpaqdan / 100 l su', $foliar], ['Damcı ilə / ha', $drip], ['Tətbiq sayı', $count]],
    'how' => $how, 'methods' => ['Yarpaqdan', 'Damlama'],
];

$product = [
    'slug'      => 'borzinc',
    'image_alt' => 'Borzinc — B, Zn, Co, Mo tərkibli mikroelement yarpaq gübrəsi, 1 kq',

    'tags'   => [['Mikroelement gübrəsi', 'green'], ['Yarpaqdan və damcı ilə', 'pink']],
    'badges' => [['blossom', 'Çiçəklənmə və meyvə əmələgəlməsi']],
    'lead'   => 'Bor (B), sink (Zn), kobalt (Co) və molibden (Mo) mikroelementlərini ehtiva edən yarpaq gübrəsi. Çiçəklənmə, tozlanma, meyvə əmələgəlməsi və yeni zoğların inkişafı dövründə bitkinin mikroelement tələbatını ödəməyə kömək edir.',

    'npk' => [
        ['B', '6', 'Bor'],
        ['Zn', '10', 'Sink'],
    ],
    'micro' => ['Mo' => 'Molibden', 'Co' => 'Kobalt'],

    'facts' => [
        ['flask', 'Yarpaqdan', '100–250 q / 100 l su'],
        ['drop', 'Damcı ilə', '1–3 kq / ha'],
        ['calendar', 'Tətbiq sayı', '2–4 dəfə'],
    ],

    'benefits' => [
        ['blossom', 'Çiçəklənmə və tozlanma', 'Çiçəklənmə və tozlanma dövründə bitkinin bor və sinkə olan tələbatının ödənilməsinə kömək edir.'],
        ['fruit-drop', 'Meyvə əmələgəlməsi', 'Meyvə əmələgəlməsi kimi mühüm inkişaf mərhələsində bitkini mikroelementlərlə təmin edir.'],
        ['sprout', 'Yeni zoğların inkişafı', 'Bor, sink, molibden və kobalt sayəsində bitkinin sağlam və güclü inkişafını, yeni zoğların böyüməsini dəstəkləyir.'],
        ['layers', 'Balanslı qidalanma', 'Torpaq və ya yarpaq vasitəsilə verilən balanslaşdırılmış gübrələrlə birlikdə bitkinin daha balanslı qidalanmasını təmin edir.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Əsas mikroelementlər',
                'rows'  => [
                    ['sym' => 'B',  'name' => 'Suda həll olan bor (B)',  'value' => '6%'],
                    ['sym' => 'Zn', 'name' => 'Suda həll olan sink (Zn)', 'value' => '10%'],
                ],
            ],
            [
                'label' => 'Digər mikroelementlər', 'micro' => true,
                'rows'  => [
                    ['sym' => 'Mo', 'name' => 'Suda həll olan molibden (Mo)', 'value' => '0,004%'],
                    ['sym' => 'Co', 'name' => 'Kobalt (Co)', 'value' => '0,002%'],
                ],
            ],
        ],
        'notes' => [
            'Xalis miqdar: 1 kq.',
            'Yağlarla, qələvi reaksiyalı, kükürd və mis tərkibli preparatlarla qarışdırmayın.',
            'Qarışdırmadan əvvəl kiçik həcmdə sınaq qarışığı hazırlayın.',
        ],
    ],

    'application' => [
        'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, damcı suvarma ilə doza isə <strong>hektar</strong> hesabı ilə verilir. Tövsiyə olunan dozanı aşmayın.',
        'groups' => [
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Açıq sahə tərəvəzləri', ['Açıq sahə tərəvəzləri'], '125–150 q', '1–3 kq', '3–4 dəfə', 'İlk əkindən başlayaraq tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'greenhouse', 'İstixana tərəvəzləri', ['İstixana tərəvəzləri'], '100–125 q', '1–3 kq', '3–4 dəfə', 'İlk əkindən başlayaraq tətbiq edilir.'),
            $app('veg', 'Tərəvəz və bostan', 'tomato', 'Yemiş və qarpız', ['Yemiş', 'Qarpız'], '125–150 q', '1–3 kq', '3–4 dəfə', 'İlk əkindən başlayaraq tətbiq edilir.'),
            $app('fruit', 'Meyvə və üzüm', 'grape', 'Üzüm bağları', ['Üzüm'], '125–150 q', '2–3 kq', '2–3 dəfə', 'Salxım formalaşmasının başlanğıcından etibarən tətbiq edilir.'),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Yumşaq çəyirdəkli meyvələr', ['Yumşaq çəyirdəkli meyvələr'], '100–150 q', '1–3 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Bərk çəyirdəkli meyvələr', ['Bərk çəyirdəkli meyvələr'], '150–200 q', '1–3 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
            $app('fruit', 'Meyvə və üzüm', 'apple', 'Sitrus, zeytun, banan', ['Sitrus bitkiləri', 'Zeytun', 'Banan'], '150–200 q', '1–3 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
            $app('field', 'Tarla bitkiləri', 'sprout', 'Sənaye bitkiləri və yaşıllıq sahələri', ['Sənaye bitkiləri', 'Yaşıllıq sahələri'], '200–250 q', '2–3 kq', '3–4 dəfə', 'İlk əkindən başlayaraq tətbiq edilir.'),
            $app('field', 'Tarla bitkiləri', 'wheat', 'Taxıl bitkiləri', ['Taxıl bitkiləri'], '225–250 q', '2–3 kq', '3–4 dəfə', 'İlk əkindən başlayaraq tətbiq edilir.'),
            $app('other', 'Çiçəkçilik', 'flower', 'Kəsilmiş çiçəklər', ['Kəsilmiş çiçəklər'], '100–125 q', '2–3 kq', '3–4 dəfə', 'Çiçəkçilikdə ilk əkindən başlayaraq tətbiq edilir.'),
        ],
    ],

    'about' => [
        'lead'  => 'Borzinc tərkibindəki bor, sink, molibden və kobalt elementləri sayəsində bitkinin sağlam və güclü inkişafını dəstəkləyir. Düzgün istifadə edildikdə bitki yetişdirmə proqramlarında etibarlı şəkildə tətbiq oluna bilər.',
        'visible'  => 1,
        'sections' => [
            ['Xəbərdarlıqlar', '<ul>
                <li>Uşaqlardan və ev heyvanlarından uzaq saxlayın.</li>
                <li>Tövsiyə olunan dozanı əsla aşmayın. Yalnız zəruri hallarda istifadə edin.</li>
                <li>İstifadədən əvvəl yaxşıca çalxalayın.</li>
                <li>Tətbiq zamanı uyğun qoruyucu geyim, eynək, maska, əlcək və çəkmələrdən istifadə edin, tənəffüs etməyin.</li>
                <li>Göz və dəri ilə təmas zamanı bol su ilə yuyun.</li>
                <li>Torpaq və ya yarpaq vasitəsilə tətbiq edilən balanslaşdırılmış gübrələrlə birlikdə istifadəsi tövsiyə olunur.</li>
            </ul>'],
            ['Saxlanma şəraiti', 'Məhsulu orijinal qablaşdırmasında, ağzı möhkəm bağlı vəziyyətdə, sərin və quru anbarda saxlayın. Birbaşa günəş şüalarının təsirinə məruz qoymayın. Saxlanma temperaturu +5°C ilə +35°C arasında olmalıdır.'],
            ['Qarışdırılma qaydaları', 'Yağlarla, qələvi (əsas) reaksiyaya malik preparatlarla, kükürd və mis tərkibli preparatlarla qarışdırmayın. Fiziki uyğunluğun yoxlanılması üçün əvvəlcədən kiçik həcmdə sınaq qarışığı hazırlayın.'],
            ['Məhsul haqqında', '<ul>
                <li>Xalis miqdar: 1 kq</li>
                <li>Yararlılıq müddəti: istehsal tarixindən etibarən 5 il</li>
                <li>Lisenziya №: 1031 · Qeydiyyat №: 2021 TK782</li>
                <li>İstehsalçı: ANTPAŞ TARIM LTD. ŞTİ., Döşemealtı / Antalya, Türkiyə</li>
                <li>Rəsmi distribütor: Flora Fauna Baku</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
