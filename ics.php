<?php
/* Naptárfájl letöltése a foglaláshoz */

date_default_timezone_set('Europe/Budapest');

$start_str = $_GET['start'] ?? '';
$end_str   = $_GET['end']   ?? '';

if (empty($start_str) || empty($end_str)) {
    http_response_code(400);
    echo "Hiányzó paraméterek.";
    exit;
}

$start = strtotime($start_str);
$end   = strtotime($end_str);

if (!$start || !$end) {
    http_response_code(400);
    echo "Érvénytelen dátum.";
    exit;
}

// Az időpontokat UTC-ben adjuk meg
$dtstart = gmdate('Ymd\THis\Z', $start);
$dtend   = gmdate('Ymd\THis\Z', $end);
$dtstamp = gmdate('Ymd\THis\Z');
$uid     = uniqid('legends-', true) . '@legendsfodraszat.hu';

// Az iCalendar formátumban minden sort CRLF zár
$ics = "BEGIN:VCALENDAR\r\n";
$ics .= "VERSION:2.0\r\n";
$ics .= "PRODID:-//Legends Fodraszat//HU\r\n";
$ics .= "CALSCALE:GREGORIAN\r\n";
$ics .= "METHOD:PUBLISH\r\n";
$ics .= "BEGIN:VEVENT\r\n";
$ics .= "UID:{$uid}\r\n";
$ics .= "DTSTAMP:{$dtstamp}\r\n";
$ics .= "DTSTART:{$dtstart}\r\n";
$ics .= "DTEND:{$dtend}\r\n";
$ics .= "SUMMARY:Foglalás – Legends Fodrászat\r\n";
$ics .= "DESCRIPTION:Időpontod van a Legends Fodrászatban.\\nCím: Komárom\\, Klapka György út 7.\\nTel: +36 70 411 3523\r\n";
$ics .= "LOCATION:Legends Fodrászat\\, Komárom\\, Klapka György út 7\\, 2900\r\n";
$ics .= "STATUS:CONFIRMED\r\n";
$ics .= "BEGIN:VALARM\r\n";
$ics .= "TRIGGER:-PT1H\r\n";
$ics .= "ACTION:DISPLAY\r\n";
$ics .= "DESCRIPTION:Foglalás 1 óra múlva – Legends Fodrászat\r\n";
$ics .= "END:VALARM\r\n";
$ics .= "END:VEVENT\r\n";
$ics .= "END:VCALENDAR\r\n";

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="legends_foglalas.ics"');
echo $ics;
