<?php
/**
 * Inline SVG icon set (24×24, stroke = currentColor).
 * Usage: <?= icon('phone') ?>
 */

function icon(string $name): string
{
    static $paths = [
        // UI
        'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'mail'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'pin'        => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
        'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-down' => '<path d="M12 5v14M6 13l6 6 6-6"/>',
        'chevron'    => '<path d="m6 9 6 6 6-6"/>',
        'home'       => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'search'     => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'check'      => '<path d="m5 12 5 5L20 7"/>',
        'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'flask'      => '<path d="M9 3h6M10 3v5.2L4.6 18.4A1.8 1.8 0 0 0 6.2 21h11.6a1.8 1.8 0 0 0 1.6-2.6L14 8.2V3"/><path d="M7 15h10"/>',
        'sprout'     => '<path d="M12 22V12"/><path d="M12 12C12 7 8 4 3 4c0 5 3 8 9 8z"/><path d="M12 12c0-4 3-7 9-7 0 4-3 7-9 7z"/>',
        'drop'       => '<path d="M12 2.7s6 6.4 6 11.3a6 6 0 0 1-12 0c0-4.9 6-11.3 6-11.3z"/>',
        'leaf'       => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6"/>',

        'external'   => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'send'       => '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>',
        'alert'      => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',
        'handshake'  => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 1 1-3-3l2.8-2.8a5 5 0 0 1 6.1-.8l.5.3a2 2 0 0 0 1.4.3L21 4"/><path d="m21 3 1 11h-2M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3M3 4h8"/>',

        // Benefits
        'fruit-drop' => '<circle cx="12" cy="14" r="7"/><path d="M12 7c0-2 1-4 3-5"/><path d="M12 7c-1.5-1.5-3.5-2-5-1.5"/>',
        'star'       => '<path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z"/>',
        'sugar'      => '<path d="M12 2.7s6 6.4 6 11.3a6 6 0 0 1-12 0c0-4.9 6-11.3 6-11.3z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>',
        'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'blossom'    => '<circle cx="12" cy="12" r="2.5"/><path d="M12 9.5C12 6 10.5 3 12 3s0 3 0 6.5zM14.5 12c3.5 0 6.5-1.5 6.5 0s-3 0-6.5 0zM12 14.5c0 3.5 1.5 6.5 0 6.5s0-3 0-6.5zM9.5 12C6 12 3 13.5 3 12s3 0 6.5 0z"/><path d="M12 9.5C12 6 14 4 15.5 5S14 8 12 9.5zM14.5 12c3.5 0 5.5 2 4.5 3.5S16 14 14.5 12zM12 14.5c0 3.5-2 5.5-3.5 4.5S10 16 12 14.5zM9.5 12C6 12 4 10 5 8.5S8 10 9.5 12z"/>',
        'molecule'   => '<circle cx="6" cy="6" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="12" cy="18" r="3"/><path d="M8.5 7.5 10.5 15.5M15.5 7.5l-2 8M9 6h6"/>',

        // Crop groups
        'apple'      => '<path d="M12 7c-3-2-8-1-8 5s4 10 6 10c1 0 1.5-.5 2-.5s1 .5 2 .5c2 0 6-4 6-10s-5-7-8-5z"/><path d="M12 7c0-2 1-4 3-5"/>',
        'tomato'     => '<circle cx="12" cy="14" r="7"/><path d="M9 6.5 12 8l3-1.5M12 8V4"/>',
        'strawberry' => '<path d="M12 8c-4 0-7 2-7 6 0 4 4 8 7 8s7-4 7-8c0-4-3-6-7-6z"/><path d="M9 4c1 1 2 2 3 4 1-2 2-3 3-4M12 8V3"/>',
        'flower'     => '<circle cx="12" cy="9" r="2.5"/><path d="M12 6.5C12 4 13 2 12 2s0 2 0 4.5zM14.5 9c2.5 0 4.5-1 4.5 0s-2 0-4.5 0zM12 11.5c0 2.5 1 4.5 0 4.5s0-2 0-4.5zM9.5 9C7 9 5 10 5 9s2 0 4.5 0z"/><path d="M12 16v6M12 19c-2 0-3-1-4-2M12 20c2 0 3-1 4-2"/>',
        'grape'      => '<circle cx="9" cy="11" r="2.4"/><circle cx="14" cy="11" r="2.4"/><circle cx="11.5" cy="15" r="2.4"/><circle cx="16.5" cy="15" r="2.4"/><circle cx="14" cy="19" r="2.4"/><path d="M11.5 8.6C11 6 9 4 6 4M11.5 8.6c1-2.4 3-3.6 5.5-3.6"/>',
        'greenhouse' => '<path d="M3 21V10l9-7 9 7v11z"/><path d="M3 21h18M12 3v18M3 10h18M7.5 6.5V21M16.5 6.5V21"/>',
        'globe'      => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'layers'     => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 12 10 5 10-5M2 17l10 5 10-5"/>',
        'wheat'      => '<path d="M12 22V8"/><path d="M12 8c-2-1-3-3-3-5 2 1 3 3 3 5zM12 8c2-1 3-3 3-5-2 1-3 3-3 5zM12 13c-2-1-3.5-3-3.5-5 2 1 3.5 3 3.5 5zM12 13c2-1 3.5-3 3.5-5-2 1-3.5 3-3.5 5zM12 18c-2-1-3.5-3-3.5-5 2 1 3.5 3 3.5 5zM12 18c2-1 3.5-3 3.5-5-2 1-3.5 3-3.5 5z"/>',
    ];

    $body = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}
