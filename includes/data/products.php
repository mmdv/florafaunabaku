<?php
/**
 * Product catalog — the single list of all products.
 *
 * Used by: products listing page, routing (/{lang}/mehsullar/{slug} only works
 * for slugs listed here), footer, related-product cards, empty product pages.
 * Full product content lives in each product's own page file: az/mehsullar/{slug}.php
 *
 * name      display name (the same in every language)
 * title     big part of the product heading; grade is shown next to it in pink
 * image     file in assets/img/ (null = placeholder)
 * category  key of includes/lang/{lang}/products.php → categories
 * type      one-line description per language (shown on cards and empty pages)
 *
 * Order here = order on the products page.
 */

return [
    // Newest products first
    'plant-mag' => [
        'name' => 'Plant Mag', 'title' => 'Plant Mag', 'grade' => 'MgO+SO₃',
        'image' => 'plant-mag.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Maqnezium sulfat məhlulu (EC gübrəsi)',
            'en' => 'Magnesium sulphate solution (EC fertilizer)',
            'ru' => 'Раствор сульфата магния (удобрение ЕС)',
        ],
    ],
    'borzinc' => [
        'name' => 'Borzinc', 'title' => 'Borzinc', 'grade' => 'B+Zn',
        'image' => 'borzinc.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Bor, sink, kobalt və molibdenli mikroelement yarpaq gübrəsi',
            'en' => 'Foliar micronutrient fertilizer with boron, zinc, cobalt and molybdenum',
            'ru' => 'Листовое микроудобрение с бором, цинком, кобальтом и молибденом',
        ],
    ],
    'ferrolux' => [
        'name' => 'Ferrolux', 'title' => 'Ferrolux', 'grade' => 'Fe',
        'image' => 'ferrolux.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'EDDHA ilə şelatlaşdırılmış dəmir gübrəsi',
            'en' => 'EDDHA-chelated iron fertilizer',
            'ru' => 'Железное удобрение, хелатированное EDDHA',
        ],
    ],
    'star-magic-combifert' => [
        'name' => 'Star Magic Combifert', 'title' => 'Magic Combifert', 'grade' => null,
        'image' => 'star-magic-combifert.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Mikroelement tərkibli qarışıq gübrə (B, Cu, Fe, Mn, Zn)',
            'en' => 'Mixed micronutrient fertilizer (B, Cu, Fe, Mn, Zn)',
            'ru' => 'Комплексное микроудобрение (B, Cu, Fe, Mn, Zn)',
        ],
    ],

    'venus-5-5-5me' => [
        'name' => 'Venüs 5-5-5+ME', 'title' => 'Venüs', 'grade' => '5-5-5+ME',
        'image' => 'venus-1.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Maye NPK gübrəsi, EDTA-şelatlı mikroelementlərlə',
            'en' => 'Liquid NPK fertilizer with EDTA-chelated micronutrients',
            'ru' => 'Жидкое NPK-удобрение с хелатными микроэлементами EDTA',
        ],
    ],
    'saturn-20-20-20me' => [
        'name' => 'Satürn 20-20-20+ME', 'title' => 'Satürn', 'grade' => '20-20-20+ME',
        'image' => 'saturn.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Suda həll olan NPK gübrəsi — yarpaqdan və damlama ilə',
            'en' => 'Water-soluble NPK fertilizer for foliar and drip use',
            'ru' => 'Водорастворимое NPK-удобрение для листовой и капельной подкормки',
        ],
    ],
    'uranus-1512' => [
        'name' => 'Uranüs 1512', 'title' => 'Uranüs', 'grade' => '1512',
        'image' => 'uranus-2.jpg', 'category' => 'organic',
        'type' => [
            'az' => 'NPK tərkibli maye orqanomineral gübrə',
            'en' => 'Liquid organo-mineral fertilizer with NPK',
            'ru' => 'Жидкое органоминеральное удобрение с NPK',
        ],
    ],
    'herkul-5-5-5me' => [
        'name' => 'Herkül 5-5-5+ME', 'title' => 'Herkül', 'grade' => '5-5-5+ME',
        'image' => 'herkul-1.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Maye NPK gübrəsi, mikroelementlərlə zəngin',
            'en' => 'Liquid NPK fertilizer rich in micronutrients',
            'ru' => 'Жидкое NPK-удобрение, богатое микроэлементами',
        ],
    ],
    'sakura' => [
        'name' => 'Sakura NP', 'title' => 'Sakura', 'grade' => 'NP',
        'image' => 'sakura-1.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'NP gübrəsi — kalsium və maqneziumla',
            'en' => 'NP fertilizer with calcium and magnesium',
            'ru' => 'NP-удобрение с кальцием и магнием',
        ],
    ],
    'nitropotash-k25-3-0-25' => [
        'name' => 'Nitropotash K25 3-0-25', 'title' => 'Nitropotash', 'grade' => 'K25 3-0-25',
        'image' => 'nitropotash.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Azot və kalium gübrəsi',
            'en' => 'Nitrogen and potassium fertilizer',
            'ru' => 'Азотно-калийное удобрение',
        ],
    ],
    'ekiptechno-private-14-7-172mgo33-so3-me' => [
        'name' => 'Ekiptechno Private', 'title' => 'Ekiptechno Private', 'grade' => '14-7-17+ME',
        'image' => 'ekiptechno.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'NPK 14-7-17 — maqnezium, kükürd və mikroelementlərlə',
            'en' => 'NPK 14-7-17 with magnesium, sulphur and micronutrients',
            'ru' => 'NPK 14-7-17 с магнием, серой и микроэлементами',
        ],
    ],
    'squadron-iron-6' => [
        'name' => 'Squadron Iron 6', 'title' => 'Squadron Iron', 'grade' => '6',
        'image' => 'squadron-iron-6.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Dəmir şelatı (EDTA)',
            'en' => 'Iron chelate (EDTA)',
            'ru' => 'Хелат железа (EDTA)',
        ],
    ],
    'amino-tuquaz-60' => [
        'name' => 'Amino Turquaz 60', 'title' => 'Amino Turquaz', 'grade' => '60',
        'image' => 'amino-turquaz-60.jpg', 'category' => 'organic',
        'type' => [
            'az' => 'Bitki mənşəli amin turşulu üzvi gübrə',
            'en' => 'Organic fertilizer with plant-based amino acids',
            'ru' => 'Органическое удобрение с аминокислотами растительного происхождения',
        ],
    ],
    'boron-etanol-amin' => [
        'name' => 'Ekip Bor 10', 'title' => 'Ekip Bor', 'grade' => '10',
        'image' => 'ekip-bor-10.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Bor gübrəsi',
            'en' => 'Boron fertilizer',
            'ru' => 'Борное удобрение',
        ],
    ],
    'calcium-pro-16' => [
        'name' => 'Calcium Pro 16', 'title' => 'Calcium Pro', 'grade' => '16',
        'image' => 'calcium-pro-16.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Kalsium nitrat məhlulu',
            'en' => 'Calcium nitrate solution',
            'ru' => 'Раствор нитрата кальция',
        ],
    ],
    'roket-liquit-5' => [
        'name' => 'Roket Liquid 5', 'title' => 'Roket Liquid', 'grade' => '5',
        'image' => 'roket-liquid-5.jpg', 'category' => 'organic',
        'type' => [
            'az' => 'Maye dəniz yosunu',
            'en' => 'Liquid seaweed',
            'ru' => 'Жидкие морские водоросли',
        ],
    ],
    'sprindo' => [
        'name' => 'Sprindo', 'title' => 'Sprindo', 'grade' => null,
        'image' => 'sprindo.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'NP gübrə qarışığı — sink ilə',
            'en' => 'NP fertilizer blend with zinc',
            'ru' => 'Смесь NP-удобрений с цинком',
        ],
    ],
    'winner' => [
        'name' => 'Winner 20-20-20+MgO+TE', 'title' => 'Winner', 'grade' => '20-20-20+MgO+TE',
        'image' => 'winner-20-20-20.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Suda həll olan NPK gübrəsi — maqnezium və mikroelementlərlə',
            'en' => 'Water-soluble NPK with magnesium and trace elements',
            'ru' => 'Водорастворимое NPK с магнием и микроэлементами',
        ],
    ],
    'winner-10-52-10te' => [
        'name' => 'Winner 10-52-10+TE', 'title' => 'Winner', 'grade' => '10-52-10+TE',
        'image' => 'winner-10-52-10.jpg', 'category' => 'npk',
        'type' => [
            'az' => 'Suda həll olan, yüksək fosforlu NPK gübrəsi',
            'en' => 'Water-soluble high-phosphorus NPK fertilizer',
            'ru' => 'Водорастворимое NPK-удобрение с высоким содержанием фосфора',
        ],
    ],
    'merkur-mix' => [
        'name' => 'Merkür Mix', 'title' => 'Merkür', 'grade' => 'Mix',
        'image' => 'merkur-mix.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'EDTA-şelatlı mikroelement qarışığı',
            'en' => 'EDTA-chelated micronutrient mix',
            'ru' => 'Смесь микроэлементов в хелатной форме EDTA',
        ],
    ],
    'diamond-humic-15me' => [
        'name' => 'Diamond Humic 15+ME', 'title' => 'Diamond Humic', 'grade' => '15+ME',
        'image' => 'diamond-humic.jpg', 'category' => 'organic',
        'type' => [
            'az' => 'Humin turşulu gübrə, mikroelementlərlə',
            'en' => 'Humic acid fertilizer with micronutrients',
            'ru' => 'Гуминовое удобрение с микроэлементами',
        ],
    ],
    'kansas' => [
        'name' => 'Kansas', 'title' => 'Kansas', 'grade' => null,
        'image' => 'kansas.jpg', 'category' => 'organic',
        'type' => [
            'az' => 'Humik və fulvik turşulu, bitki mənşəli amin turşusu məhlulu',
            'en' => 'Plant-based amino acid solution with humic and fulvic acids',
            'ru' => 'Раствор аминокислот растительного происхождения с гуминовыми и фульвокислотами',
        ],
    ],
    'marco' => [
        'name' => 'Marco — Co (Kobalt)', 'title' => 'Marco', 'grade' => 'Co',
        'image' => 'marco.jpg', 'category' => 'micro',
        'type' => [
            'az' => 'Kobalt (Co) mikroelement gübrəsi',
            'en' => 'Cobalt (Co) micronutrient fertilizer',
            'ru' => 'Микроудобрение с кобальтом (Co)',
        ],
    ],
];
