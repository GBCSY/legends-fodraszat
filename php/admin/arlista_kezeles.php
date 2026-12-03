<?php

/* Árlista tételeinek hozzáadása, módosítása, törlése */

require_once __DIR__ . '/../felhasznalo/auth.php';

if (!admin_e()) {
    header('Location: /index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['admin_hiba'] = 'Érvénytelen kérés.';
    header('Location: /admin.php#tab-arlista');
    exit;
}

require_once __DIR__ . '/../db.php';

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);
$nev    = trim($_POST['nev'] ?? '');
$ar     = (int)($_POST['ar'] ?? 0);

switch ($action) {

    // Új tétel a lista végére
    case 'add':
        if ($nev === '' || $ar <= 0) {
            $_SESSION['admin_hiba'] = 'A tétel neve és ára kötelező (ár > 0).';
            break;
        }
        $kovetkezo = $pdo->query('SELECT COALESCE(MAX(sorrend), 0) + 1 FROM arlista')->fetchColumn();
        $pdo->prepare('INSERT INTO arlista (nev, ar, sorrend) VALUES (:nev, :ar, :sorrend)')
            ->execute([':nev' => $nev, ':ar' => $ar, ':sorrend' => $kovetkezo]);
        $_SESSION['admin_uzenet'] = 'Tétel sikeresen hozzáadva.';
        break;

    // Meglévő tétel nevének és árának módosítása
    case 'edit':
        if ($id <= 0 || $nev === '' || $ar <= 0) {
            $_SESSION['admin_hiba'] = 'Érvénytelen adatok.';
            break;
        }
        $pdo->prepare('UPDATE arlista SET nev = :nev, ar = :ar WHERE id = :id')
            ->execute([':nev' => $nev, ':ar' => $ar, ':id' => $id]);
        $_SESSION['admin_uzenet'] = 'Tétel sikeresen módosítva.';
        break;

    // Tétel törlése
    case 'delete':
        if ($id <= 0) {
            $_SESSION['admin_hiba'] = 'Érvénytelen tétel.';
            break;
        }
        $pdo->prepare('DELETE FROM arlista WHERE id = :id')->execute([':id' => $id]);
        $_SESSION['admin_uzenet'] = 'Tétel sikeresen törölve.';
        break;
}

header('Location: /admin.php#tab-arlista');
exit;
