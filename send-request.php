<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: technical-request.html");
    exit;
}

$to = "info@delkasavunma.com";
$subject = "DELKA Savunma - İzolatör Talep Formu";

function clean_value($value) {
    if (is_array($value)) {
        return implode(", ", array_map("clean_value", $value));
    }

    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

function render_result($success, $title, $message, $backUrl) {
    $typeClass = $success ? "success" : "error";
    $icon = $success ? "✓" : "×";
    $buttonText = $success ? "Ana Sayfaya Dön" : "Forma Geri Dön";

    echo "<!DOCTYPE html>
<html lang='tr'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>$title | DELKA Savunma</title>
  <style>
    :root {
      --navy: #152B4D;
      --blue: #2F5496;
      --success-bg: #EAF8EF;
      --success-border: #2EAD5B;
      --success-text: #176C35;
      --error-bg: #FDECEC;
      --error-border: #D93025;
      --error-text: #9F1D17;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, Helvetica, sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, var(--navy), #1F3864);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .result-card {
      width: min(720px, 94vw);
      background: #fff;
      border-radius: 22px;
      padding: 30px;
      box-shadow: 0 25px 80px rgba(0,0,0,.25);
    }

    .brand {
      font-weight: 900;
      font-size: 22px;
      color: var(--navy);
      margin-bottom: 22px;
    }

    .brand span {
      color: var(--blue);
    }

    .alert {
      display: flex;
      gap: 16px;
      align-items: flex-start;
      padding: 18px 20px;
      border-radius: 16px;
      border: 1px solid;
      margin-bottom: 22px;
    }

    .alert.success {
      background: var(--success-bg);
      border-color: var(--success-border);
      color: var(--success-text);
    }

    .alert.error {
      background: var(--error-bg);
      border-color: var(--error-border);
      color: var(--error-text);
    }

    .icon {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 23px;
      font-weight: 900;
      color: #fff;
      line-height: 1;
    }

    .success .icon {
      background: var(--success-border);
    }

    .error .icon {
      background: var(--error-border);
    }

    .alert h1 {
      font-size: 22px;
      margin-bottom: 6px;
    }

    .alert p {
      font-size: 15px;
      line-height: 1.55;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--blue);
      color: #fff;
      text-decoration: none;
      padding: 13px 18px;
      border-radius: 12px;
      font-weight: 900;
      transition: .2s;
    }

    .btn:hover {
      background: var(--navy);
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <main class='result-card'>
    <div class='brand'>DELKA <span>SAVUNMA</span></div>

    <div class='alert $typeClass'>
      <div class='icon'>$icon</div>
      <div>
        <h1>$title</h1>
        <p>$message</p>
      </div>
    </div>

    <a class='btn' href='$backUrl'>$buttonText</a>
  </main>
</body>
</html>";
    exit;
}

$email = clean_value($_POST["email"] ?? "");

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    render_result(false, "Gönderilemedi", "Lütfen geçerli bir e-posta adresi girin.", "technical-request.html");
}

$labels = [
    "firma_adi" => "Firma Adı",
    "adi_soyadi" => "Adı Soyadı",
    "email" => "E-posta",
    "phone" => "Telefon",
    "fullPhone" => "Telefon Tam Format",
    "adres" => "Adres",
    "proje_tanimi" => "Proje Adı / Tanımı",
    "uygulama" => "Uygulama Alanı",

    "ekipman_tanimi" => "Ekipman Tanımı",
    "olcu_g" => "Ekipman Ölçüsü G",
    "olcu_b" => "Ekipman Ölçüsü B",
    "olcu_y" => "Ekipman Ölçüsü Y",
    "kutle" => "Ekipman Kütlesi",
    "agirlik_merkezi" => "Ağırlık Merkezi",
    "atalet" => "Atalet Momentleri",
    "baglanti" => "Bağlantı Şekli ve Adedi",
    "sway_x" => "İzin Verilen Deplasman X",
    "sway_y" => "İzin Verilen Deplasman Y",
    "sway_z" => "İzin Verilen Deplasman Z",

    "srs" => "SRS",
    "klasik_sok" => "Klasik Şok Girişi",
    "standart" => "İlgili Standart",
    "fragility" => "Cihaz Şok Dayanım Sınırı",
    "sinuzoidal" => "Sinüzoidal Tarama Girişi",
    "random" => "Rastgele Titreşim",
    "fn" => "İzolasyon Hedefi",

    "sicaklik" => "Çalışma Sıcaklığı",
    "kimyasal" => "Kimyasal Teması",
    "atmosfer" => "Atmosferik Şartlara Maruziyet",
    "korozyon" => "Korozyon / Tuz Sisi Durumu",
    "malzeme" => "Malzeme Tercihi",

    "ek_notlar" => "Ek Notlar",
    "ekler" => "Ekli Dosyalar"
];

$body = "DELKA Savunma İzolatör Talep Formu\n\n";

foreach ($labels as $key => $label) {
    if (isset($_POST[$key])) {
        $value = clean_value($_POST[$key]);

        if ($value !== "") {
            $body .= $label . ": " . $value . "\n";
        }
    }
}

$headers = "From: DELKA Website <no-reply@delkasavunma.com>\r\n";

if ($email !== "") {
    $headers .= "Reply-To: $email\r\n";
}

$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    render_result(true, "Başarıyla Gönderildi", "İzolatör talep formunuz başarıyla iletildi. Talebiniz Delka Savunma ekibine ulaşmıştır.", "index.html");
} else {
    render_result(false, "Gönderilemedi", "Form gönderilirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.", "technical-request.html");
}
?>
