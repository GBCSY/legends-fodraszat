<?php
/* Munkamenet- és jogosultságkezelő segédfüggvények */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

 // Be van-e jelentkezve a látogató?
 
function be_van_jelentkezve(): bool
{
    return !empty($_SESSION['user_id']);
}

//A bejelentkezett felhasználó adminisztrátor-e?

function admin_e(): bool
{
    return be_van_jelentkezve() && (int)($_SESSION['is_admin'] ?? 0) === 1;
}


// A bejelentkezett felhasználó fiókját jóváhagyta-e már az admin?

function jovahagyott_e(): bool
{
    return be_van_jelentkezve() && (int)($_SESSION['is_approved'] ?? 0) === 1;
}

// A bejelentkezett felhasználó alapadatai, vagy null, ha nincs bejelentkezve.

function aktualis_felhasznalo(): ?array
{
    if (!be_van_jelentkezve()) {
        return null;
    }
    return [
        'id'    => $_SESSION['user_id'],
        'nev'   => $_SESSION['user_nev'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
    ];
}

/* Ha a látogató nincs bejelentkezve, a bejelentkezési oldalra irányítja, majd sikeres belépés
 után ide küldi vissza. */
function bejelentkezes_kell(): void
{
    if (!be_van_jelentkezve()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: /bejelentkezes.php');
        exit;
    }
}


// A munkamenet CSRF-tokenje

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}


// Az űrlapokba illesztendő rejtett CSRF-mező HTML-kódja.

function csrf_token_mezo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

// Ellenőrzi a kéréssel érkezett CSRF-tokent (űrlapból vagy linkből).

function csrf_ervenyes(): bool
{
    $kapott = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    return $kapott !== ''
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $kapott);
}


//  Egyszeri szöveges üzenet kiolvasása és törlése.
 
function flash_uzenet(string $kulcs): ?string
{
    if (!empty($_SESSION[$kulcs])) {
        $uzenet = $_SESSION[$kulcs];
        unset($_SESSION[$kulcs]);
        return $uzenet;
    }
    return null;
}


// Egyszeri hibalista kiolvasása és törlése.

function flash_hibak(string $kulcs): array
{
    if (!empty($_SESSION[$kulcs])) {
        $hibak = $_SESSION[$kulcs];
        unset($_SESSION[$kulcs]);
        return (array)$hibak;
    }
    return [];
}
