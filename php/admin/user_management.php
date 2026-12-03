<?php
/* Felhasználók jóváhagyása és a jóváhagyás visszavonása */

require_once __DIR__ . '/../felhasznalo/auth.php';

// A jogosultságot a szerver minden kérésnél ellenőrzi, nem elég, hogy a gomb nem látszik
if (!admin_e()) {
    header('Location: /index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ervenyes()) {
    $_SESSION['admin_hiba'] = 'Érvénytelen kérés.';
    header('Location: /admin.php#tab-felhasznalok');
    exit;
}

require_once __DIR__ . '/../db.php';

$action  = $_POST['action'] ?? '';
$user_id = (int)($_POST['user_id'] ?? 0);

if ($user_id <= 0 || !in_array($action, ['approve', 'reject'], true)) {
    $_SESSION['admin_hiba'] = 'Érvénytelen felhasználó.';
    header('Location: /admin.php');
    exit;
}

// approve: jóváhagyás, reject: visszavonás
$jovahagyva = $action === 'approve' ? 1 : 0;

$pdo->prepare('UPDATE users SET is_approved = :allapot WHERE id = :id')
    ->execute([':allapot' => $jovahagyva, ':id' => $user_id]);

$_SESSION['admin_uzenet'] = $jovahagyva
    ? 'Felhasználó sikeresen jóváhagyva.'
    : 'Felhasználó jóváhagyása visszavonva.';

header('Location: /admin.php');
exit;
