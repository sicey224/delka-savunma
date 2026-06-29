<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

$to = "info@delkasavunma.com";
$subject = "DELKA Savunma - İletişim Formu";

function clean_input($data) {
    return htmlspecialchars(trim($data ?? ""), ENT_QUOTES, "UTF-8");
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
      --paper: #F4F6F9;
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

$name = clean_input($_POST["name"] ?? "");
$email = clean_input($_POST["email"] ?? "");
$phone = clean_input($_POST["fullPhone"] ?? ($_POST["phone"] ?? ""));
$messageText = clean_input($_POST["message"] ?? "");
$link = clean_input($_POST["link"] ?? "");

if ($name === "" || $email === "") {
    render_result(false, "Gönderilemedi", "Lütfen isim soyisim ve e-posta alanlarını doldurun.", "contact.html");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    render_result(false, "Gönderilemedi", "Lütfen geçerli bir e-posta adresi girin.", "contact.html");
}

$body = "DELKA Savunma İletişim Formu\n\n";
$body .= "İsim Soyisim: $name\n";
$body .= "E-posta: $email\n";
$body .= "Telefon: $phone\n";
$body .= "Bağlantı: $link\n\n";
$body .= "Mesaj:\n$messageText\n";

$headers = "From: DELKA Website <no-reply@delkasavunma.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    render_result(true, "Başarıyla Gönderildi", "Mesajınız başarıyla iletildi. En kısa sürede sizinle iletişime geçilecektir.", "index.html");
} else {
    render_result(false, "Gönderilemedi", "Mesaj gönderilirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.", "contact.html");
}
?>
