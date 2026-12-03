<?php
/* Központi beállítások:
Az adatbázis-kapcsolat és a webhely alapadatai egy helyen.
A lenti értékek a XAMPP alapértelmezett beállításai, így a projekt
helyi gépen módosítás nélkül futtatható.
Ezek nem a valódi hozzáférési adatok, azokat természetesen nem hagytam itt. */

//Adatbázis
define('DB_HOST', 'localhost');           // adatbázis-kiszolgáló
define('DB_NAME', 'legendsfodraszat');    // adatbázis neve (a setup.sql ezt hozza létre)
define('DB_USER', 'root');                // felhasználónév
define('DB_PASS', '');                    // jelszó (XAMPP-ban alapból üres)

// Webhely
define('SITE_URL', 'http://localhost');

// Az e-mailek feladója
define('MAIL_FROM', 'noreply@legendsfodraszat.hu');
