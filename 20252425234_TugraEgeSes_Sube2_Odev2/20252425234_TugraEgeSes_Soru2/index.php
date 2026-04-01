<?php
// Ogrenci bilgileri
$adSoyad = "Tugra Ege Ses";
$ogrNo = "20252425234";

// Proje bilgileri
$projeAdi = "Kariyer Koprusu";
$baslik = "Ogrenciler icin kariyer yardim uygulamasi";
$aciklama = "Bu proje; staj, part time is, etkinlik ve mentorluk gibi firsatlari tek yerde gosteren basit bir web uygulamasi fikridir.";

$buton1 = "Sorunlar";
$buton2 = "Roller";

$kisaBilgiler = [
    "3 farkli kullanici rolu vardir.",
    "Basvuru takibi yapilabilir.",
    "Ogrenciye uygun ilanlar gorulebilir.",
];

$sorunlar = [
    "Ogrenciler staj ilanlarini farkli farkli sitelerde aramak zorunda kaliyor.",
    "Basvuru tarihleri bazen karisiyor ve son gunler kacabiliyor.",
    "Firmalar da uygun ogrenciye her zaman kolay ulasamiyor.",
];

$roller = [
    "Ogrenci: profil olusturur, ilan bakar ve basvuru yapar.",
    "Firma: ilan ekler, basvurulari inceler ve aday secer.",
    "Yonetici: sistemi kontrol eder ve gerekli duzenlemeleri yapar.",
];

$teknolojiler = [
    "PHP",
    "HTML",
    "CSS",
    "JavaScript",
    "MySQL",
];

$sayfaAdimlari = [
    "Kullanici sisteme kayit olur.",
    "Kendi bilgilerini girer.",
    "Sistemdeki ilanlari inceler.",
    "Uygun olana basvuru yapar.",
];

$ornekMesaj = "";
$ornekBaslik = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isim = trim($_POST["isim"]);
    $alan = $_POST["alan"];

    if ($isim != "") {
        if ($alan == "yazilim") {
            $ornekBaslik = "Yazilim Alani Icin Oneri";
            $ornekMesaj = $isim . " icin ornek onerimiz: PHP staj ilani, web arayuzu gelistirme gorevi ve temel veritabani calismasi.";
        } elseif ($alan == "tasarim") {
            $ornekBaslik = "Tasarim Alani Icin Oneri";
            $ornekMesaj = $isim . " icin ornek onerimiz: arayuz tasarimi, afis hazirlama ve sosyal medya gorseli calismalari.";
        } elseif ($alan == "veri") {
            $ornekBaslik = "Veri Alani Icin Oneri";
            $ornekMesaj = $isim . " icin ornek onerimiz: Excel raporlama, veri duzenleme ve basit analiz gorevleri.";
        } else {
            $ornekBaslik = "Genel Oneri";
            $ornekMesaj = $isim . " icin ornek onerimiz: once ilgi alanini belirleyip ona uygun staj ve etkinliklere basvurmasi.";
        }
    } else {
        $ornekBaslik = "Uyari";
        $ornekMesaj = "Lutfen once adinizi yaziniz.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $projeAdi; ?></title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="kapsayici">
        <div class="ust">
            <p class="etiket">Web Programlama Odev 2</p>
            <h1><?php echo $projeAdi; ?></h1>
            <p class="alt-yazi"><?php echo $baslik; ?></p>
            <p><?php echo $aciklama; ?></p>
            <p class="ogrenci-bilgi"><?php echo $adSoyad; ?> - <?php echo $ogrNo; ?></p>

            <div class="butonlar">
                <a href="#sorunlar"><?php echo $buton1; ?></a>
                <a href="#roller"><?php echo $buton2; ?></a>
            </div>
        </div>

        <div class="kutu bilgi-kutusu">
            <h2>Kisa Ozet</h2>
            <ul>
                <?php foreach ($kisaBilgiler as $bilgi) { ?>
                    <li><?php echo $bilgi; ?></li>
                <?php } ?>
            </ul>
        </div>

        <div class="kutu" id="sorunlar">
            <h2>1.a Uygulamanin Cozdugu Sorunlar</h2>
            <?php foreach ($sorunlar as $sorun) { ?>
                <div class="kart">
                    <p><?php echo $sorun; ?></p>
                </div>
            <?php } ?>
        </div>

        <div class="kutu" id="roller">
            <h2>1.b Uygulama Rolleri</h2>
            <?php foreach ($roller as $rol) { ?>
                <div class="kart">
                    <p><?php echo $rol; ?></p>
                </div>
            <?php } ?>
        </div>

        <div class="kutu">
            <h2>1.c Kullanilacak Teknolojiler</h2>
            <div class="etiketler">
                <?php foreach ($teknolojiler as $tek) { ?>
                    <span><?php echo $tek; ?></span>
                <?php } ?>
            </div>
        </div>

        <div class="kutu">
            <h2>Sistemin Kisa Calisma Mantigi</h2>
            <ol>
                <?php foreach ($sayfaAdimlari as $adim) { ?>
                    <li><?php echo $adim; ?></li>
                <?php } ?>
            </ol>
        </div>

        <div class="kutu">
            <h2>Basit PHP Ornegi</h2>
            <p>Asagidaki alani doldurunca PHP ile size kisa bir ornek oneri gosterilir.</p>

            <form action="" method="post" class="form-alani">
                <label for="isim">Adiniz</label>
                <input type="text" name="isim" id="isim" placeholder="Adinizi yazin">

                <label for="alan">Ilgi alani</label>
                <select name="alan" id="alan">
                    <option value="yazilim">Yazilim</option>
                    <option value="tasarim">Tasarim</option>
                    <option value="veri">Veri</option>
                    <option value="genel">Genel</option>
                </select>

                <button type="submit">Oneri Goster</button>
            </form>

            <?php if ($ornekMesaj != "") { ?>
                <div class="sonuc-kutusu">
                    <h3><?php echo $ornekBaslik; ?></h3>
                    <p><?php echo $ornekMesaj; ?></p>
                    <p>Bugunun tarihi: <?php echo date("d.m.Y"); ?></p>
                </div>
            <?php } ?>
        </div>

        <div class="alt">
            <p>Hazirlayan: <?php echo $adSoyad; ?></p>
            <p>Numara: <?php echo $ogrNo; ?></p>
        </div>
    </div>
</body>
</html>
