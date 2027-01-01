<?php
// Noktiva: haber kaynaklarının RSS akışlarından başlık + kısa özet toplar, 10 dakika önbellekte tutar.
// Ziyaretçi geldikçe kendini yeniler; cron gerekmez (istenirse bu dosya cron ile de çağrılabilir).
date_default_timezone_set('Europe/Istanbul');

function indir($urls) {                       // hepsi aynı anda indirilir
    $son = [];
    if (!function_exists('curl_multi_init')) {
        foreach ($urls as $u) $son[$u] = @file_get_contents($u, false, stream_context_create(['http' => ['timeout' => 8]]));
        return $son;
    }
    $m = curl_multi_init(); $c = [];
    foreach ($urls as $u) {
        if (strpos($u, 'http') !== 0) { $son[$u] = @file_get_contents($u); continue; }   // yalnız test için
        $c[$u] = curl_init($u);
        curl_setopt_array($c[$u], [CURLOPT_RETURNTRANSFER => 1, CURLOPT_FOLLOWLOCATION => 1, CURLOPT_ENCODING => '',
            CURLOPT_TIMEOUT => 10, CURLOPT_USERAGENT => 'Noktiva/1.0 (+https://noktivahaber.com)']);
        curl_multi_add_handle($m, $c[$u]);
    }
    do { curl_multi_exec($m, $acik); if ($acik) curl_multi_select($m, 1); } while ($acik);
    foreach ($c as $u => $h) { $son[$u] = curl_getinfo($h, CURLINFO_HTTP_CODE) == 200 ? curl_multi_getcontent($h) : false; curl_multi_remove_handle($m, $h); }
    return $son;
}
function duz($s, $en = 0) {
    $s = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    if ($en && preg_match('/^.{' . $en . '}/u', $s) && preg_match('/^.{0,' . $en . '}(?=\s)/u', $s, $m))
        $s = rtrim($m[0], ' ,;:.') . '…';
    return $s;
}
function guvenli($url, $alanlar) {
    $p = parse_url(trim($url));
    if (!$p || ($p['scheme'] ?? '') !== 'https') return '';
    $h = $p['host'] ?? '';
    foreach ($alanlar as $a) if ($h === $a || substr($h, -strlen($a) - 1) === ".$a") return trim($url);
    return '';
}
function oku($xml, $kat, $kaynak, $A) {           // RSS 2.0, RDF (DW) ve Atom (NTV)
    libxml_use_internal_errors(true);
    $x = $xml ? simplexml_load_string(ltrim($xml), 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA) : false;
    if (!$x) return null;
    $x->registerXPathNamespace('a', 'http://www.w3.org/2005/Atom');
    $x->registerXPathNamespace('r', 'http://purl.org/rss/1.0/');
    $ogeler = $x->xpath('//item|//r:item|//a:entry');
    if (!$ogeler) return null;
    $bolum = ['gundem'=>'GÜNDEM','turkiye'=>'TÜRKİYE','dunya'=>'DÜNYA','ekonomi'=>'EKONOMİ','ntvpara'=>'EKONOMİ','spor'=>'SPOR',
        'sporskor'=>'SPOR','bilim-teknoloji'=>'BİLİM','teknoloji'=>'BİLİM','bilim'=>'BİLİM','saglik'=>'SAĞLIK','yasam'=>'YAŞAM',
        'magazin'=>'YAŞAM','kultur-sanat'=>'KÜLTÜR','sanat'=>'KÜLTÜR'];
    $l = [];
    foreach ($ogeler as $i) {
        $atom = $i->getName() === 'entry';
        $url = (string)$i->link;
        if ($atom) foreach ($i->link as $bag) if (in_array((string)$bag['rel'], ['', 'alternate'])) { $url = (string)$bag['href']; break; }
        if ($atom && !$url) $url = (string)$i->id;
        $link = guvenli($url, $kaynak['alanlar']);
        $baslik = duz((string)$i->title);
        $dc = $i->children('http://purl.org/dc/elements/1.1/');
        $z = strtotime((string)($atom ? ($i->published ?: $i->updated) : ($i->pubDate ?: $dc->date)));
        if ($z > time() + 300) $z -= 3 * 3600;          // bazı akışlar Türkiye saatini GMT diye yazıyor
        if (!$link || !$baslik || !$z || $z > time() + 300) continue;
        // arama tuzağı başlıklar ("deprem mi oldu", "ne zaman, hangi gün") alınmaz
        if (preg_match('/mi oldu\?|ne zaman.*(\?|hangi)|saat kaçta|hangi kanalda/iu', $baslik)) continue;
        $ozet = duz((string)($atom ? $i->summary : $i->description), $A['ozet_uzunlugu']);
        if ($ozet === $baslik) $ozet = '';
        $gorsel = '';
        if ($A['kaynak_gorseli']) {
            $m = $i->children('http://search.yahoo.com/mrss/');
            $u = isset($m->content) ? (string)$m->content->attributes()->url : '';
            if (!$u && isset($i->enclosure)) $u = (string)$i->enclosure['url'];
            $gorsel = guvenli($u, $kaynak['gorsel_alanlari'] ?? $kaynak['alanlar']);
        }
        // bölümü haberin adresinden al; yoksa akışın bölümü
        $k = $kat ?: 'GÜNDEM';
        foreach (explode('/', (string)parse_url($link, PHP_URL_PATH)) as $p) if (isset($bolum[$p])) { $k = $bolum[$p]; break; }
        $l[] = ['id' => substr(md5($link), 0, 12), 'b' => $baslik, 'o' => $ozet, 'u' => $link, 'g' => $gorsel,
                'z' => $z, 'k' => $k, 'kaynak' => $kaynak['ad']];
    }
    return $l;
}
function yenile($dosya, $A) {
    $eski = is_file($dosya) ? json_decode(file_get_contents($dosya), true) : null;
    $tum = [];
    $acik = array_filter($A['kaynaklar'], function ($k) { return $k['acik']; });
    $adlar = array_column($acik, 'ad');
    foreach ($eski['haberler'] ?? [] as $h) {                // eskiler 7 gün tutulur; kapatılan kaynak silinir
        if (!in_array($h['kaynak'], $adlar)) continue;
        if (!$A['kaynak_gorseli']) $h['g'] = '';
        $tum[$h['id']] = $h;
    }
    $urls = [];
    foreach ($acik as $kaynak) foreach ($kaynak['akislar'] as $a) $urls[] = $a[1];
    $inen = indir($urls);
    $gelen = 0;
    $sira = [];
    foreach ($acik as $kaynak) foreach ($kaynak['akislar'] as $a) {
        list($kat, $url) = $a;
        $l = oku($inen[$url] ?? false, $kat === 'MANŞET' ? '' : $kat, $kaynak, $A);
        if ($l === null) continue;
        $gelen++;
        if ($kat === 'MANŞET') $sira = array_column($l, 'id');
        foreach ($l as $h) $tum[$h['id']] = $h;
    }
    $sinir = time() - 7 * 86400;
    $tum = array_values(array_filter($tum, function ($h) use ($sinir) { return $h['z'] >= $sinir; }));
    usort($tum, function ($a, $b) { return $b['z'] - $a['z']; });
    $gorulen = [];
    $tum = array_values(array_filter($tum, function ($h) use (&$gorulen) { $a = mb_strtolower($h['b']); if (isset($gorulen[$a])) return false; return $gorulen[$a] = true; }));
    $say = [];                                             // her bölümde, her kaynaktan en çok 8 haber
    $tum = array_values(array_filter($tum, function ($h) use (&$say) { $a = $h['k'] . $h['kaynak']; $say[$a] = ($say[$a] ?? 0) + 1; return $say[$a] <= 8; }));
    $veri = ['guncelleme' => $gelen ? time() : ($eski['guncelleme'] ?? 0), 'deneme' => time(),
             'manset' => $sira ?: ($eski['manset'] ?? []), 'haberler' => $tum];
    $gecici = $dosya . '.' . getmypid();
    if (@file_put_contents($gecici, json_encode($veri, JSON_UNESCAPED_UNICODE)) !== false) rename($gecici, $dosya);
    return $veri;
}

