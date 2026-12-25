<?php
/**
 * Site-wide settings. Change contact details, menu items or languages here
 * and every page picks it up.
 */

// Path the site is served from ("/" at the domain root, "/flora/" in a subfolder).
const BASE_URL = '/';

// Absolute origin, used for canonical/hreflang links and structured data.
const SITE_URL = 'https://www.florafaunabaku.com';

const SITE_NAME = 'Flora Fauna Baku';

// Languages switched on. EN/RU texts are kept in includes/lang/ for later —
// add 'en', 'ru' back here to enable them (the language selector appears automatically).
const LANGUAGES = ['az'];
// Every language that has translation files; links to a disabled one redirect to DEFAULT_LANG.
const KNOWN_LANGUAGES = ['az', 'en', 'ru'];
const DEFAULT_LANG = 'az';

const CONTACT = [
    'phone'      => '+994 50 225 96 60',
    'phone_href' => 'tel:+994502259660',
    'email'      => 'info@florafaunabaku.com',
    // Map shown on the contact page
    'map_query'  => 'Sumqayıt, Bakı–Quba yolu 31-ci km',
];

// Route table: URL (after /az/, /en/, /ru/) => page file in pages/.
// Product pages are not listed here: /az/mehsullar/<slug> loads az/mehsullar/<slug>.php.
const ROUTES = [
    ''           => 'home',
    'haqqimizda' => 'about',
    'mehsullar'  => 'products',
    'elaqe'      => 'contact',
];

// Main menu: page id => route (relative to the language folder).
// The page id is what a page sets in $page['id'] to highlight its menu item.
const NAV = [
    'home'     => '',
    'about'    => 'haqqimizda',
    'products' => 'mehsullar',
    'contact'  => 'elaqe',
];

// Products listed in the footer (slugs from includes/data/products.php).
const FOOTER_PRODUCTS = [
    'venus-5-5-5me',
    'saturn-20-20-20me',
    'uranus-1512',
    'herkul-5-5-5me',
    'sakura',
    'diamond-humic-15me',
];
