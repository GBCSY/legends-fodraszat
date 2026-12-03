LEGENDS FODRÁSZAT - IDŐPONTFOGLALÓ RENDSZER
===========================================

Webalkalmazás a komáromi Legends Fodrászat számára. A vendégek regisztráció és
adminisztrátori jóváhagyás után online foglalhatnak időpontot, a rendszer
visszaigazoló és 24 órával korábbi emlékeztető e-mailt küld. A fodrász egy
admin felületen kezeli a foglalásokat, a felhasználókat, az árlistát és a
szabadnapokat.


TECHNOLÓGIÁK
------------

  - PHP 8 (keretrendszer nélkül), PDO
  - MariaDB / MySQL
  - HTML, CSS, JavaScript (AJAX)


FUTTATÁS HELYI GÉPEN (XAMPP)
----------------------------

  1. Telepítsd a XAMPP-ot (https://www.apachefriends.org), és a Control
     Panelben indítsd el az Apache és a MySQL modult.

  2. Másold a projekt fájljait közvetlenül a C:\xampp\htdocs\ mappába
     (nem almappába, mert az oldalak a webszerver gyökeréhez képest
     hivatkoznak a fájlokra).

  3. Nyisd meg a http://localhost/phpmyadmin felületet, és az Importálás
     fülön töltsd be az SQL/setup.sql fájlt. Ez létrehozza a
     legendsfodraszat adatbázist és a táblákat.

  4. Nyisd meg a http://localhost/ címet.

A config/db.php a XAMPP alapbeállításaival (localhost, root, üres jelszó)
működik, módosítani csak eltérő környezetben kell.


ADMIN FIÓK
----------

Regisztrálj a weboldalon, majd phpMyAdminban futtasd az alábbi parancsot
(a saját e-mail címeddel):

    UPDATE users SET is_approved = 1, is_admin = 1 WHERE email = 'sajat@email.cim';

Ezután jelentkezz ki és be újra.


E-MAILEK ÉS EMLÉKEZTETŐK
------------------------

  - Helyi környezetben az e-mailek kiküldése SMTP-szerver beállítása nélkül
    nem működik (a rendszer többi része e-mail nélkül is használható).

  - Az emlékeztető szkriptet élesben a tárhely ütemezője (cron) futtatja
    kétpercenként; helyben a http://localhost/cron/emlekeztetok.php cím
    megnyitásával futtatható.


MAPPASZERKEZET
--------------

├── *.php                 oldalak (kezdőlap, foglalás, admin, ...)
├── foglalas_ellenorzo.php AJAX-végpont: egy nap foglalt időpontjai
├── ics.php               naptárfájl (.ics) a visszaigazoló e-mailhez
├── config/db.php         adatbázis- és webhelybeállítások
├── cron/emlekeztetok.php 24 órás emlékeztető e-mailek
├── php/
│   ├── db.php            közös adatbázis-kapcsolat
│   ├── email.php         közös e-mail-küldő és levélsablon
│   ├── head.php, navbar.php, footer.php, scriptek.php, cookie_banner.php
│   ├── felhasznalo/      regisztráció, bejelentkezés, jelszó-visszaállítás, brute-force védelem
│   ├── foglalas/         foglalási logika
│   ├── admin/            admin műveletek (felhasználók, árlista, szabadnapok)
│   └── utils/            magyar ünnepnapok számítása
├── css/, js/, img/       stíluslapok, szkriptek, képek
└── SQL/setup.sql         az adatbázis teljes szerkezete


BIZTONSÁG RÖVIDEN
-----------------

  - minden adatbázis-lekérdezés előkészített utasítással fut
    (SQL injection ellen)
  - a jelszavak bcrypt-tel hashelve tárolódnak (költségfaktor: 12)
  - CSRF-token minden űrlapon, új munkamenet-azonosító bejelentkezéskor
  - egységes válaszidő és üzenet a bejelentkezésnél és a
    jelszó-visszaállításnál
  - IP-alapú, fokozatosan növekvő kitiltás ismételt hibás bejelentkezés után
