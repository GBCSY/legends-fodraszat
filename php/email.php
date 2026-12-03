<?php
/*  E-mail küldés */

require_once __DIR__ . '/../config/db.php';

// HTML e-mail küldése a Legends Fodrászat egységes dizájnjával

function email_kuldes(string $cimzett, string $targy, string $tartalom): bool
{
    // Ékezetes karakterek miatt UTF-8 kódolás szükséges
    $targy_kodolt = '=?UTF-8?B?' . base64_encode($targy) . '?=';

    $fejlecek  = 'From: Legends Fodrászat <' . MAIL_FROM . ">\r\n";
    $fejlecek .= 'Reply-To: ' . MAIL_FROM . "\r\n";
    $fejlecek .= "Content-Type: text/html; charset=UTF-8\r\n";
    $fejlecek .= "MIME-Version: 1.0\r\n";

    // Sötét fejléc arany felirattal, alatta világos tartalomdoboz
    $html = "
<html>
<body style='font-family: Arial, sans-serif; color: #333; max-width: 500px; margin: 0 auto;'>
    <div style='background: #1a1a1a; padding: 24px; text-align: center; border-radius: 12px 12px 0 0;'>
        <h1 style='color: #c9a84c; margin: 0; font-size: 22px;'>Legends Fodrászat</h1>
    </div>
    <div style='background: #f9f9f9; padding: 28px; border-radius: 0 0 12px 12px;'>
        {$tartalom}
    </div>
</body>
</html>";

    return @mail($cimzett, $targy_kodolt, $html, $fejlecek);
}
