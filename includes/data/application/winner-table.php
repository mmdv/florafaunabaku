<?php
/**
 * Shared application table — identical on the live site for
 * Winner 20-20-20+MgO+TE, Winner 10-52-10+TE and Sprindo.
 *
 *   $dripUnit = 'da';   // unit of the drip-irrigation dose column (Sprindo's live page says "sot")
 *   $product['application'] = require INC . '/data/application/winner-table.php';
 */
$dripUnit ??= 'da';

$row = fn (string $id, string $filter, string $icon, string $title, array $crops, string $foliar, ?string $drip, string $count, string $how) => [
    'id' => $id, 'filter' => $filter, 'icon' => $icon, 'title' => $title, 'crops' => $crops,
    'stats' => array_values(array_filter([
        ['Yarpaqdan / 100 l su', $foliar],
        $drip ? ['Damcı ilə / ' . $dripUnit, $drip] : null,
        ['Tətbiq sayı', $count],
    ])),
    'how' => $how,
    'methods' => $drip ? ['Yarpaqdan', 'Damlama'] : ['Yarpaqdan'],
];

return [
    'intro'  => 'Yarpaqdan doza <strong>100 litr suya</strong>, damcı suvarma ilə doza isə <strong>' . h($dripUnit) . '</strong> hesabı ilə verilir.',
    'groups' => [
        $row('veg', 'Tərəvəz və bostan', 'tomato', 'Açıq sahə tərəvəzləri', ['Açıq sahə tərəvəzləri'], '125–150 q', '2–4 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('veg', 'Tərəvəz və bostan', 'greenhouse', 'İstixana tərəvəzləri', ['İstixana tərəvəzləri'], '100–125 q', '2–4 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('veg', 'Tərəvəz və bostan', 'tomato', 'Qarpız və yemiş', ['Qarpız', 'Yemiş'], '125–150 q', '1–3 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('fruit', 'Meyvə və üzüm', 'grape', 'Üzüm bağları', ['Üzüm'], '125–150 q', '2–3 kq', '2–3 dəfə', 'Qora (kal üzüm) dövrünün başlanğıcından etibarən tətbiq edilir.'),
        $row('fruit', 'Meyvə və üzüm', 'apple', 'Yumşaq çəyirdəkli meyvələr', ['Yumşaq çəyirdəkli meyvələr'], '100–150 q', '2–4 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
        $row('fruit', 'Meyvə və üzüm', 'apple', 'Sərt çəyirdəkli meyvələr', ['Sərt çəyirdəkli meyvələr'], '150–200 q', '2–4 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
        $row('fruit', 'Meyvə və üzüm', 'apple', 'Sitrus, zeytun, banan', ['Sitrus meyvələri', 'Zeytun', 'Banan'], '150–200 q', '2–4 kq', '3–4 dəfə', 'Çiçəklənmənin başlanğıcından etibarən tətbiq edilir.'),
        $row('field', 'Tarla bitkiləri', 'sprout', 'Sənaye bitkiləri və yaşıl sahə', ['Sənaye (texniki) bitkiləri', 'Yaşıl sahə'], '200–250 q', '2–3 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('field', 'Tarla bitkiləri', 'wheat', 'Dənli bitkilər', ['Taxıl (dənli bitkilər)'], '225–250 q', '2–3 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('other', 'Digər', 'leaf', 'Dekorativ buket çiçəkləri', ['Dekorativ buket çiçəkləri'], '100–125 q', '2–3 kq', '3–4 dəfə', 'İlk əkindən etibarən tətbiq edilir.'),
        $row('other', 'Digər', 'leaf', 'Göbələk yetişdiriciliyi', ['Göbələk'], '100–125 q', null, '2–3 dəfə', 'İlkin inkişaf dövründən etibarən tətbiq edilir.'),
    ],
];
