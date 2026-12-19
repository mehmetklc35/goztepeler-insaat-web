<?php
// Basit ve güvenli iletişim formu işleyicisi - Göztepeler NOB İnşaat
$ALICI = "info@goztepelerinsaat.com";

function temiz($s){ return trim(str_replace(array("\r","\n","%0a","%0d"), " ", strip_tags((string)$s))); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: iletisim.html"); exit; }

$adsoyad = temiz($_POST['adsoyad'] ?? '');
$email   = temiz($_POST['email'] ?? '');
$telefon = temiz($_POST['telefon'] ?? '');
$konu    = temiz($_POST['konu'] ?? '');
$mesaj   = trim(strip_tags($_POST['mesaj'] ?? ''));

if ($adsoyad === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mesaj === '') {
    echo "Lütfen zorunlu alanları (Ad Soyad, geçerli E-Posta, Mesaj) doldurun. <a href='iletisim.html'>Geri dön</a>";
    exit;
}

$baslik = "Web Sitesi İletişim: " . ($konu !== '' ? $konu : 'Yeni Mesaj');
$govde  = "Göztepeler NOB İnşaat web sitesinden yeni mesaj:\n\n"
        . "Ad Soyad : $adsoyad\n"
        . "E-Posta  : $email\n"
        . "Telefon  : $telefon\n"
        . "Konu     : $konu\n"
        . "Tarih    : " . date('d.m.Y H:i') . "\n\n"
        . "Mesaj:\n$mesaj\n";

$headers  = "From: Web Sitesi <no-reply@goztepelerinsaat.com>\r\n";
$headers .= "Reply-To: $adsoyad <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$ok = @mail($ALICI, "=?UTF-8?B?".base64_encode($baslik)."?=", $govde, $headers);
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mesaj Gönderildi | Göztepeler NOB İnşaat</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<section class="sec" style="text-align:center;min-height:50vh;display:flex;align-items:center;justify-content:center">
<div class="wrap">
<?php if($ok){ ?>
  <h2 style="color:#db0000">Teşekkürler, mesajınız alındı!</h2>
  <p style="color:#6b6762;margin:12px 0 24px">En kısa sürede size dönüş yapacağız.</p>
<?php } else { ?>
  <h2 style="color:#db0000">Mesajınız şu an gönderilemedi</h2>
  <p style="color:#6b6762;margin:12px 0 24px">Lütfen bizi telefonla arayın: <strong>0 (532) 481 98 09</strong></p>
<?php } ?>
<a href="index.html" class="btn">Anasayfaya Dön</a>
</div></section></body></html>
