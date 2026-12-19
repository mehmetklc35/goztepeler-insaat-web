# Göztepeler NOB İnşaat — Web Sitesi

İskenderun / Hatay merkezli Göztepeler NOB İnşaat Taahhüt firmasının kurumsal web sitesi.
Statik HTML + CSS; iletişim formu için tek bir PHP dosyası (`iletisim.php`).

## Sayfalar
- `index.html` — Anasayfa
- `hakkimizda.html` — Kurumsal
- `hizmetlerimiz.html` + `hizmet-*.html` — Hizmetler
- `projelerimiz.html` — Projeler
- `iletisim.html` + `iletisim.php` — İletişim (form işleyici)
- `assets/style.css` — Tüm stiller
- `images/` — Logo, slider, hizmet, proje görselleri ve referans logoları

## Yayına alma
Tüm dosyaları hosting'in `public_html` klasörüne yükleyin.
İletişim formunun çalışması için sunucuda PHP `mail()` aktif olmalıdır.
