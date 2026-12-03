<?php
/* Általános Szerződési Feltételek*/

require_once __DIR__ . '/php/felhasznalo/auth.php';

$oldal = 'aszf';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <?php include __DIR__ . '/php/head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/php/navbar.php'; ?>
<main>
    <div class="jogi-oldal">
        <div class="jogi-tartalom">
            <h1 class="jogi-cim">Általános Szerződési Feltételek</h1>
            <p class="jogi-datum">Hatályos: 2026. január 1-től</p>

            <h2>1. Szolgáltató adatai</h2>
            <p>Név: Legends Fodrászat<br>
            Székhely: 2900 Komárom, Klapka György út 7.<br>
            Telefonszám: +36 70 411 3523<br>
            E-mail: legendsfodraszat@gmail.com<br>
            Weboldal: legendsfodraszat.hu</p>

            <h2>2. A szolgáltatás leírása</h2>
            <p>A Legends Fodrászat fodrászati szolgáltatásokat nyújt (hajvágás, szakállvágás, borotválás, hajfestés, hajápolás és egyéb kapcsolódó szolgáltatások). A weboldalon keresztül a felhasználók online időpontot foglalhatnak a szolgáltatások igénybevételéhez.</p>

            <h2>3. Regisztráció és fiókkezelés</h2>
            <p>Az időpontfoglaláshoz regisztráció és bejelentkezés szükséges. A regisztráció során a felhasználó megadja nevét, e-mail címét, telefonszámát és egy jelszót. A regisztrációt az adminisztrátor hagyja jóvá. A felhasználó köteles valós adatokat megadni és jelszavát bizalmasan kezelni.</p>

            <h2>4. Időpontfoglalás</h2>
            <p>A foglalás a weboldalon keresztül történik, az elérhető időpontok közül választva. A foglalás akkor érvényes, ha a rendszer visszaigazolást küld. A foglalás a kiválasztott naptári napra és időpontra szól, 30 perces idősávokban.</p>
            <p>Foglalás maximum 4 hónapra előre lehetséges. Munkaszüneti napokon, ünnepnapokon és a fodrász által kijelölt szabadnapokon nem lehetséges foglalás.</p>

            <h2>5. Foglalás lemondása</h2>
            <p>A foglalás lemondását a felhasználó telefonon (+36 70 411 3523) jelezheti. Kérjük, a lemondást legalább 24 órával az időpont előtt jelezzék. Ismételt, indokolatlan lemondás esetén a szolgáltató fenntartja a jogot a felhasználói fiók felfüggesztésére.</p>

            <h2>6. Árak</h2>
            <p>A szolgáltatások aktuális árait az Árlista oldal tartalmazza. Az árak magyar forintban (Ft) értendők. A szolgáltató fenntartja a jogot az árak módosítására, amely a weboldalon történő közzététellel lép hatályba.</p>

            <h2>7. Nyitvatartás</h2>
            <p>A fodrászat nyitvatartási rendjét a Kapcsolat oldalon találja. A nyitvatartás módosulhat ünnepnapok, szabadság vagy rendkívüli események miatt.</p>

            <h2>8. Felelősség</h2>
            <p>A szolgáltató mindent megtesz a szolgáltatások magas színvonalú nyújtásáért. Az online foglalási rendszer esetleges technikai hibáiért a szolgáltató felelősséget nem vállal. A szolgáltató nem felel a felhasználó által megadott hibás adatokból eredő problémákért.</p>

            <h2>9. Szellemi tulajdon</h2>
            <p>A weboldal tartalma, beleértve a szövegeket, képeket, logókat és a dizájnt, a Legends Fodrászat szellemi tulajdonát képezi. Ezek másolása, terjesztése vagy felhasználása a szolgáltató előzetes írásbeli engedélye nélkül tilos.</p>

            <h2>10. Módosítások</h2>
            <p>A szolgáltató fenntartja a jogot a jelen ÁSZF módosítására. A módosítások a weboldalon történő közzététellel lépnek hatályba. A weboldal további használata a módosított feltételek elfogadását jelenti.</p>

            <h2>11. Irányadó jog</h2>
            <p>A jelen ÁSZF-re a magyar jog az irányadó. Vita esetén a felek elsősorban egyeztetés útján kísérlik meg a megoldást.</p>

            <p class="jogi-vege">Utolsó módosítás: 2026. január 1.</p>
        </div>
    </div>
</main>
<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
