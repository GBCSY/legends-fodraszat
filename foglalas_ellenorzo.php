<?php
// Foglalás ellenőrző

require_once __DIR__ . '/php/db.php';

header('Content-Type: application/json');

$datum      = $_GET['date'] ?? '';
$fodrasz_id = (int)($_GET['fodrasz_id'] ?? 1);

// Érvénytelen vagy hiányzó dátum esetén üres lista
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datum)) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT kezdo_ido FROM foglalasok
     WHERE fodrasz_id = :fodrasz_id AND kezdo_ido BETWEEN :nap_eleje AND :nap_vege'
);
$stmt->execute([
    ':fodrasz_id' => $fodrasz_id,
    ':nap_eleje'  => $datum . ' 00:00:00',
    ':nap_vege'   => $datum . ' 23:59:59',
]);

// Csak az óra:perc rész kell a felületnek
$foglalt = array_map(fn($sor) => date('H:i', strtotime($sor['kezdo_ido'])), $stmt->fetchAll());

echo json_encode($foglalt);
