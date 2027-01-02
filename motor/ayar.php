<?php
// Bir kaynağı kapatmak için 'acik' => false yazmak yeter.
return [
    // false: kaynağın fotoğrafı gösterilmez. İzin gelince true yapılır.
    'kaynak_gorseli' => false,
    'ozet_uzunlugu' => 220,
    'model' => 'gemini-3.5-flash-lite',
    'tur_basina' => 1,     // her turda en çok bu kadar haber yazılır (5 dakikada bir tur: günde en çok ~288)
    'kaynaklar' => [
        ['ad' => 'TRT Haber', 'acik' => true, 'alanlar' => ['trthaber.com'], 'akislar' => [
            ['GÜNDEM', 'https://www.trthaber.com/gundem_articles.rss'],
            ['TÜRKİYE', 'https://www.trthaber.com/turkiye_articles.rss'],
            ['DÜNYA', 'https://www.trthaber.com/dunya_articles.rss'],
            ['EKONOMİ', 'https://www.trthaber.com/ekonomi_articles.rss'],
            ['SPOR', 'https://www.trthaber.com/spor_articles.rss'],
            ['BİLİM', 'https://www.trthaber.com/bilim_teknoloji_articles.rss'],
            ['SAĞLIK', 'https://www.trthaber.com/saglik_articles.rss'],
            ['YAŞAM', 'https://www.trthaber.com/yasam_articles.rss'],
            ['KÜLTÜR', 'https://www.trthaber.com/kultur_sanat_articles.rss'],
            ['MANŞET', 'https://www.trthaber.com/manset_articles.rss'],
            ['GÜNDEM', 'https://www.trthaber.com/sondakika_articles.rss'],
        ]],
        ['ad' => 'NTV', 'acik' => true, 'alanlar' => ['ntv.com.tr'], 'gorsel_alanlari' => ['ntv.com.tr', 'ntvdergisi.com'], 'akislar' => [
            ['GÜNDEM', 'https://www.ntv.com.tr/son-dakika.rss'],
        ]],
        ['ad' => 'Habertürk', 'acik' => true, 'alanlar' => ['haberturk.com'], 'akislar' => [
            ['GÜNDEM', 'https://www.haberturk.com/rss'],
        ]],
        ['ad' => 'CNN Türk', 'acik' => true, 'alanlar' => ['cnnturk.com'], 'akislar' => [
            ['GÜNDEM', 'https://www.cnnturk.com/feed/rss/news'],
        ]],
        ['ad' => 'Sözcü', 'acik' => true, 'alanlar' => ['sozcu.com.tr'], 'gorsel_alanlari' => ['sozcucdn.com'], 'akislar' => [
            ['GÜNDEM', 'https://www.sozcu.com.tr/feeds-rss-category-gundem'],
            ['DÜNYA', 'https://www.sozcu.com.tr/feeds-rss-category-dunya'],
            ['EKONOMİ', 'https://www.sozcu.com.tr/feeds-rss-category-ekonomi'],
            ['SPOR', 'https://www.sozcu.com.tr/feeds-rss-category-spor'],
            ['BİLİM', 'https://www.sozcu.com.tr/feeds-rss-category-bilim-teknoloji'],
            ['YAŞAM', 'https://www.sozcu.com.tr/feeds-rss-category-magazin'],
        ]],
        ['ad' => 'BBC Türkçe', 'acik' => true, 'alanlar' => ['bbc.com', 'bbc.co.uk'], 'gorsel_alanlari' => ['bbci.co.uk'], 'akislar' => [
            ['DÜNYA', 'https://feeds.bbci.co.uk/turkce/rss.xml'],
        ]],
        ['ad' => 'DW Türkçe', 'acik' => true, 'alanlar' => ['dw.com'], 'akislar' => [
            ['DÜNYA', 'https://rss.dw.com/rdf/rss-tur-all'],
        ]],
    ],
];
