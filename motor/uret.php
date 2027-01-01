<?php
// GitHub Actions her turda çalıştırır: haberleri toplar, yazar, site/haber.json üretir.
require __DIR__ . '/topla.php';
require __DIR__ . '/yaz.php';
$A = require __DIR__ . '/ayar.php';
$v = __DIR__ . '/../veri';
$cikis = __DIR__ . '/../site/haber.json';
if (!is_dir($v)) mkdir($v);
$ham = yenile("$v/ham.json", $A);
$anahtar = getenv('GEMINI_KEY');
$veri = null;
if ($anahtar) $veri = yazilari_guncelle($ham, "$v/yazilar.json", $A, function ($uye) use ($anahtar, $A) {
    sleep(4);                                           // ücretsiz sınır: dakikada 15 istek
    $y = gemini(istem($uye), $anahtar, $A['model']);
    if ($y === null) fwrite(STDERR, "Gemini yanıt vermedi\n");
    return $y;
});
elseif (is_file("$v/yazilar.json")) $veri = json_decode(file_get_contents("$v/yazilar.json"), true);
$liste = [];
foreach ($veri['haberler'] ?? [] as $h) { unset($h['notlar'], $h['ara'], $h['dene']); $liste[] = $h; }
file_put_contents($cikis, json_encode(['guncelleme' => $veri['guncelleme'] ?? 0, 'haberler' => $liste], JSON_UNESCAPED_UNICODE));
echo count($ham['haberler']), " başlık, ", count($liste), " yazılmış haber\n";
