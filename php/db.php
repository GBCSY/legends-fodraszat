<?php
/* Adatbázis-kapcsolat */


require_once __DIR__ . '/../config/db.php';


// Visszaadja a közös PDO-kapcsolatot

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    // Hiba esetén kivételt dob
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    // A lekérdezések asszociatív tömböt adnak vissza
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            // A részletes hiba csak a szervernaplóba kerül, a látogató általános üzenetet lát
            error_log('Adatbázis kapcsolódási hiba: ' . $e->getMessage());
            die('Adatbázis kapcsolódási hiba. Kérjük, próbáld újra később.');
        }
    }

    return $pdo;
}

$pdo = db();
