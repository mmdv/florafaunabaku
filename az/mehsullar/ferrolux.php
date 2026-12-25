<?php
require __DIR__ . '/../../includes/init.php';

/*
 * Ferrolux — product page content.
 * Source: FERROLUX label text (docx) supplied by Flora Fauna Baku; manufacturer ANTPAŞ TARIM, Antalya.
 * Name, image and related products come from includes/data/products.php.
 */
$product = [
    'slug'      => 'ferrolux',
    'image_alt' => 'Ferrolux — EDDHA ilə şelatlaşdırılmış dəmir gübrəsi, 1 kq',

    'tags'   => [['Dəmir şelatı (EDDHA)', 'green'], ['Yarpaqdan və damcı ilə', 'pink']],
    'badges' => [['leaf', 'Xlorozun qarşısını alır']],
    'lead'   => 'Yüksək keyfiyyətli, EDDHA ilə şelatlaşdırılmış dəmir gübrəsi. Dəmir çatışmazlığının qarşısını alır, bitkilərin sağlam və məhsuldar inkişafını təmin edir. Dəmir bitkinin həyatıdır, yaşıllıq gələcəkdir!',

    'npk' => [
        ['Fe', '6', 'Suda həll olan dəmir'],
        ['Fe-EDDHA', '6', 'Şelatlı dəmir'],
    ],

    'facts' => [
        ['flask', 'Yarpaqdan', '200–300 q / 100 l su'],
        ['drop', 'Damcı ilə', '1–2 kq / ha'],
        ['calendar', 'Tətbiq', '2–3 dəfə, 7–10 gün fasilə ilə'],
    ],

    'benefits' => [
        ['leaf', 'Xlorozun qarşısını alır', 'Dəmir çatışmazlığından yaranan yarpaq saralmasının (xloroz) qarşısını alır.'],
        ['sprout', 'Yaşıl kütlə artımı', 'Xlorofil sintezində iştirak edərək yaşıl kütlənin artımını dəstəkləyir.'],
        ['shield', 'Stresə davamlılıq', 'Bitkilərin stresə qarşı davamlılığını artırır.'],
        ['molecule', 'EDDHA şelatı', 'Dəmir EDDHA ilə şelatlaşdırılıb və tamamilə suda həll olur.'],
    ],

    'composition' => [
        'groups' => [
            [
                'label' => 'Mikroelement',
                'rows'  => [
                    ['sym' => 'Fe', 'name' => 'Suda həll olan dəmir (Fe)', 'value' => '6%',
                     'sub' => [['EDDHA ilə şelatlaşdırılmış dəmir (Fe)', '6%']]],
                ],
            ],
        ],
        'notes' => [
            'pH (10%-lik məhlulda): 6,5–7,5.',
            'Xalis miqdar: 1 kq.',
            'Qablaşdırma təkrar emala yararlıdır.',
        ],
    ],

    'application' => [
        'intro'  => 'Vegetasiya (böyümə) dövründə <strong>7–10 gün fasilə ilə 2–3 dəfə</strong> tətbiq edilir.',
        'groups' => [
            [
                'id' => 'all', 'icon' => 'leaf',
                'title' => 'Bütün tətbiq olunan bitkilər',
                'crops' => ['Meyvə bağları', 'Tərəvəz bitkiləri', 'Taxıl bitkiləri', 'Texniki bitkilər', 'Üzüm bağları', 'Pambıq'],
                'stats' => [['Yarpaqdan / 100 l su', '200–300 q'], ['Damcı ilə / ha', '1–2 kq'], ['Tətbiq sayı', '2–3 dəfə']],
                'how' => 'Vegetasiya dövründə 7–10 gün fasilə ilə yarpaqdan püskürtmə və ya damcı suvarma ilə verilir.',
                'methods' => ['Yarpaqdan', 'Damlama'],
            ],
        ],
    ],

    'about' => [
        'quote' => 'Dəmir bitkinin həyatıdır, yaşıllıq gələcəkdir!',
        'lead'  => 'Dəmir bitkilərdə xlorofilin sintezində, fotosintez prosesində və hüceyrə bölünməsində mühüm rol oynayır. Ferrolux dəmir çatışmazlığının qarşısını alır, bitkilərin sağlam və məhsuldar inkişafını təmin edir.',
        'visible'  => 1,
        'sections' => [
            ['Xəbərdarlıqlar', '<ul>
                <li>Uşaqlardan və qida məhsullarından uzaq saxlayın.</li>
                <li>Göz və dəri ilə təmasdan çəkinin.</li>
                <li>Soyuqdan və birbaşa günəş şüalarından qoruyun.</li>
            </ul>'],
            ['Məhsul haqqında', '<ul>
                <li>Xalis miqdar: 1 kq</li>
                <li>Yararlılıq müddəti: istehsal tarixindən etibarən 3 il</li>
                <li>İstehsalçı: ANTPAŞ TARIM LTD. ŞTİ., Döşemealtı / Antalya, Türkiyə</li>
                <li>Rəsmi distribütor: Flora Fauna Baku</li>
            </ul>'],
        ],
    ],
];

require INC . '/product-page.php';
