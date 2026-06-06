<?php
// ============================================================
// senden.php – Formularverarbeitung für Folientechnik Sonntag
// ============================================================

// Nur POST-Anfragen erlaubt
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// ============================================================
// KONFIGURATION – BITTE ANPASSEN VOR DEM HOCHLADEN
// ============================================================
$empfaenger = "folientechnik-sonntag@gmx.de";       // Empfänger-Adresse
$absender   = "webmaster@folientechnik-sonntag.de"; // Bestehende Strato-E-Mail-Adresse
//                                                   // z.B. "kontakt@folientechnik-sonntag.de"
// ============================================================

// Formular-Typ ermitteln
$form_type = isset($_POST['form_type']) ? trim($_POST['form_type']) : '';

// ============================================================
// KONTAKTFORMULAR
// ============================================================
if ($form_type === 'kontakt') {

    $name    = strip_tags(trim($_POST['name']    ?? ''));
    $email   = filter_var(trim($_POST['email']   ?? ''), FILTER_SANITIZE_EMAIL);
    $phone   = strip_tags(trim($_POST['phone']   ?? ''));
    $subject = strip_tags(trim($_POST['subject'] ?? ''));
    $message = strip_tags(trim($_POST['message'] ?? ''));

    // Pflichtfelder prüfen
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($message)) {
        header("Location: kontakt.html?status=error");
        exit;
    }

    $betreff_mail     = "=?UTF-8?B?" . base64_encode("Neue Kontaktanfrage von: $name") . "?=";
    $redirect_success = "kontakt.html?status=success";
    $redirect_error   = "kontakt.html?status=error";
    $email_html       = buildKontaktEmail($name, $email, $phone, $subject, $message);

// ============================================================
// SCHULUNGSANMELDUNG
// ============================================================
} elseif ($form_type === 'schulung') {

    $vorname  = strip_tags(trim($_POST['vorname']  ?? ''));
    $nachname = strip_tags(trim($_POST['nachname'] ?? ''));
    $email    = filter_var(trim($_POST['email']    ?? ''), FILTER_SANITIZE_EMAIL);
    $telefon  = strip_tags(trim($_POST['telefon']  ?? ''));
    $schulung = strip_tags(trim($_POST['schulung'] ?? ''));
    $info     = strip_tags(trim($_POST['info']     ?? ''));

    // Pflichtfelder prüfen
    if (empty($vorname) || empty($nachname) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($schulung)) {
        header("Location: schulungen.html?status=error");
        exit;
    }

    $betreff_mail     = "=?UTF-8?B?" . base64_encode("Neue Schulungsanmeldung: $vorname $nachname") . "?=";
    $redirect_success = "schulungen.html?status=success";
    $redirect_error   = "schulungen.html?status=error";
    $email_html       = buildSchulungEmail($vorname, $nachname, $email, $telefon, $schulung, $info);

} else {
    header("Location: index.html");
    exit;
}

// E-Mail-Header
$header  = "MIME-Version: 1.0\r\n";
$header .= "Content-Type: text/html; charset=UTF-8\r\n";
$header .= "From: Folientechnik Sonntag <" . $absender . ">\r\n";
$header .= "Reply-To: " . $email . "\r\n";
$header .= "X-Mailer: PHP/" . phpversion();

// Versand
if (mail($empfaenger, $betreff_mail, $email_html, $header)) {
    header("Location: " . $redirect_success);
} else {
    header("Location: " . $redirect_error);
}
exit;


// ============================================================
// HTML-E-MAIL: KONTAKTFORMULAR
// ============================================================
function buildKontaktEmail($name, $email, $phone, $subject, $message) {
    $phone_text   = !empty($phone)   ? htmlspecialchars($phone)   : 'Nicht angegeben';
    $subject_text = !empty($subject) ? htmlspecialchars($subject) : 'Kein Betreff';
    $message_safe = nl2br(htmlspecialchars($message));

    return '<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Neue Kontaktanfrage – Folientechnik Sonntag</title>
</head>
<body style="margin:0;padding:0;background-color:#0d0d0d;font-family:Arial,Helvetica,sans-serif;">

  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#0d0d0d;padding:40px 20px;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;">

        <!-- HEADER -->
        <tr>
          <td style="background:#111111;border-radius:16px 16px 0 0;padding:40px;text-align:center;border-bottom:3px solid #D4AF37;">
            <p style="margin:0 0 6px;font-size:10px;letter-spacing:5px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Folientechnik Sonntag</p>
            <h1 style="margin:0;font-size:32px;font-weight:900;color:#ffffff;text-transform:uppercase;letter-spacing:3px;">Neue Anfrage</h1>
            <p style="margin:10px 0 0;font-size:11px;color:#666666;letter-spacing:3px;text-transform:uppercase;">Kontaktformular</p>
          </td>
        </tr>

        <!-- BODY -->
        <tr>
          <td style="background-color:#111111;padding:40px;">
            <p style="margin:0 0 32px;font-size:14px;color:#aaaaaa;line-height:1.7;">
              Eine neue Nachricht wurde über das Kontaktformular auf Ihrer Website übermittelt. Sie können direkt antworten, indem Sie auf "Direkt Antworten" klicken.
            </p>

            <!-- Name -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Name</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:15px;color:#ffffff;font-weight:bold;">' . htmlspecialchars($name) . '</p>
                </div>
              </td></tr>
            </table>

            <!-- E-Mail -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">E-Mail-Adresse</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <a href="mailto:' . htmlspecialchars($email) . '" style="color:#D4AF37;text-decoration:none;font-size:15px;">' . htmlspecialchars($email) . '</a>
                </div>
              </td></tr>
            </table>

            <!-- Telefon -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Telefon</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:15px;color:#ffffff;">' . $phone_text . '</p>
                </div>
              </td></tr>
            </table>

            <!-- Betreff -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Betreff</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:15px;color:#ffffff;">' . $subject_text . '</p>
                </div>
              </td></tr>
            </table>

            <!-- Nachricht -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:32px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Nachricht</p>
                <div style="padding:18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:14px;color:#cccccc;line-height:1.8;">' . $message_safe . '</p>
                </div>
              </td></tr>
            </table>

            <!-- CTA -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr><td align="center">
                <a href="mailto:' . htmlspecialchars($email) . '" style="display:inline-block;background:#D4AF37;color:#000000;text-decoration:none;font-weight:900;font-size:11px;letter-spacing:4px;text-transform:uppercase;padding:16px 40px;border-radius:50px;">
                  &#9993; Direkt Antworten
                </a>
              </td></tr>
            </table>
          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style="background:#0a0a0a;border-radius:0 0 16px 16px;padding:24px 40px;text-align:center;border-top:1px solid #1e1e1e;">
            <p style="margin:0 0 4px;font-size:10px;color:#444444;letter-spacing:3px;text-transform:uppercase;font-weight:bold;">Folientechnik Sonntag</p>
            <p style="margin:0;font-size:11px;color:#333333;">Krommerterweg 59d &middot; 46414 Rhede</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>

</body>
</html>';
}


// ============================================================
// HTML-E-MAIL: SCHULUNGSANMELDUNG
// ============================================================
function buildSchulungEmail($vorname, $nachname, $email, $telefon, $schulung, $info) {
    $telefon_text = !empty($telefon) ? htmlspecialchars($telefon) : 'Nicht angegeben';
    $info_text    = !empty($info)    ? nl2br(htmlspecialchars($info)) : 'Keine zusätzlichen Informationen';

    $schulung_labels = [
        'profikurs'    => 'Profikurs Einzelschulung &ndash; 3 Tage (Fahrzeugvollfolierung)',
        'sonnenschutz' => '2-Tages-Intensivschulung (KFZ Sonnenschutz)',
    ];
    $schulung_label = isset($schulung_labels[$schulung]) ? $schulung_labels[$schulung] : htmlspecialchars($schulung);

    return '<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Neue Schulungsanmeldung – Folientechnik Sonntag</title>
</head>
<body style="margin:0;padding:0;background-color:#0d0d0d;font-family:Arial,Helvetica,sans-serif;">

  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#0d0d0d;padding:40px 20px;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;">

        <!-- HEADER -->
        <tr>
          <td style="background:#111111;border-radius:16px 16px 0 0;padding:40px;text-align:center;border-bottom:3px solid #D4AF37;">
            <p style="margin:0 0 6px;font-size:10px;letter-spacing:5px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Folientechnik Sonntag</p>
            <h1 style="margin:0;font-size:32px;font-weight:900;color:#ffffff;text-transform:uppercase;letter-spacing:3px;">Schulungsanmeldung</h1>
            <p style="margin:10px 0 0;font-size:11px;color:#666666;letter-spacing:3px;text-transform:uppercase;">Neue Buchungsanfrage</p>
          </td>
        </tr>

        <!-- SCHULUNGS-BADGE -->
        <tr>
          <td style="background:#161616;padding:16px 40px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td style="background:#1a1a1a;border:1px solid #D4AF37;border-radius:10px;padding:14px 20px;text-align:center;">
                  <p style="margin:0 0 4px;font-size:9px;letter-spacing:3px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Gewünschte Schulung</p>
                  <p style="margin:0;font-size:14px;color:#ffffff;font-weight:bold;">' . $schulung_label . '</p>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- BODY -->
        <tr>
          <td style="background-color:#111111;padding:32px 40px 40px;">
            <p style="margin:0 0 28px;font-size:14px;color:#aaaaaa;line-height:1.7;">
              Eine neue Schulungsanmeldung wurde über die Website eingereicht. Hier sind die Details des Interessenten:
            </p>

            <!-- Name -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Name</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:15px;color:#ffffff;font-weight:bold;">' . htmlspecialchars($vorname) . ' ' . htmlspecialchars($nachname) . '</p>
                </div>
              </td></tr>
            </table>

            <!-- E-Mail -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">E-Mail-Adresse</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <a href="mailto:' . htmlspecialchars($email) . '" style="color:#D4AF37;text-decoration:none;font-size:15px;">' . htmlspecialchars($email) . '</a>
                </div>
              </td></tr>
            </table>

            <!-- Telefon -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Telefon</p>
                <div style="padding:14px 18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:15px;color:#ffffff;">' . $telefon_text . '</p>
                </div>
              </td></tr>
            </table>

            <!-- Zusätzliche Infos -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:32px;">
              <tr><td>
                <p style="margin:0 0 6px;font-size:9px;letter-spacing:4px;color:#D4AF37;text-transform:uppercase;font-weight:bold;">Zusätzliche Informationen</p>
                <div style="padding:18px;background:#1a1a1a;border-left:3px solid #D4AF37;border-radius:0 8px 8px 0;">
                  <p style="margin:0;font-size:14px;color:#cccccc;line-height:1.8;">' . $info_text . '</p>
                </div>
              </td></tr>
            </table>

            <!-- CTA -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr><td align="center">
                <a href="mailto:' . htmlspecialchars($email) . '" style="display:inline-block;background:#D4AF37;color:#000000;text-decoration:none;font-weight:900;font-size:11px;letter-spacing:4px;text-transform:uppercase;padding:16px 40px;border-radius:50px;">
                  &#9993; Direkt Antworten
                </a>
              </td></tr>
            </table>
          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style="background:#0a0a0a;border-radius:0 0 16px 16px;padding:24px 40px;text-align:center;border-top:1px solid #1e1e1e;">
            <p style="margin:0 0 4px;font-size:10px;color:#444444;letter-spacing:3px;text-transform:uppercase;font-weight:bold;">Folientechnik Sonntag</p>
            <p style="margin:0;font-size:11px;color:#333333;">Krommerterweg 59d &middot; 46414 Rhede</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>

</body>
</html>';
}
?>
