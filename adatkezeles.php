<?php
/* Adatkezelési tájékoztató */

require_once __DIR__ . '/php/felhasznalo/auth.php';

$oldal = 'adatkezeles';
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
            <h1 class="jogi-cim">Adatkezelési Tájékoztató</h1>
            <p class="jogi-datum">Hatályos: 2026. január 1-től</p>

            <h2>1. Az adatkezelő adatai</h2>
            <p>Név: Legends Fodrászat<br>
            Székhely: 2900 Komárom, Klapka György út 7.<br>
            Telefonszám: +36 70 411 3523<br>
            E-mail: legendsfodraszat@gmail.com<br>
            Weboldal: legendsfodraszat.hu</p>

            <h2>2. A tájékoztató célja</h2>
            <p>Jelen adatkezelési tájékoztató célja, hogy a Legends Fodrászat (a továbbiakban: Adatkezelő) által üzemeltetett legendsfodraszat.hu weboldal felhasználóit tájékoztassa a személyes adatok kezelésének módjáról, az adatkezelés elveiről és jogalapjáról, valamint az érintettek jogairól az Európai Parlament és a Tanács (EU) 2016/679 számú általános adatvédelmi rendelete (GDPR) és az információs önrendelkezési jogról és az információszabadságról szóló 2011. évi CXII. törvény (Infotv.) alapján.</p>

            <h2>3. Kezelt személyes adatok köre</h2>
            <p>A weboldal használata során az alábbi személyes adatokat kezeljük:</p>
            <p><strong>Regisztráció során:</strong> teljes név, e-mail cím, telefonszám, jelszó (titkosított formában).</p>
            <p><strong>Időpontfoglalás során:</strong> a foglalás dátuma és időpontja, a foglaló felhasználó azonosítója.</p>
            <p><strong>Technikai adatok:</strong> bejelentkezés időpontja, sikertelen bejelentkezési kísérletek IP címe (biztonsági célból, automatikusan törlődik 24 órán belül).</p>

            <h2>4. Az adatkezelés célja és jogalapja</h2>
            <p><strong>Regisztráció és fiókkezelés:</strong> A felhasználói fiók létrehozása és kezelése az időpontfoglalási szolgáltatás nyújtásához. Jogalap: az érintett hozzájárulása (GDPR 6. cikk (1) a)).</p>
            <p><strong>Időpontfoglalás:</strong> A foglalások nyilvántartása és a szolgáltatás teljesítése. Jogalap: szerződés teljesítése (GDPR 6. cikk (1) b)).</p>
            <p><strong>Email értesítések:</strong> Foglalási visszaigazolás és emlékeztető küldése. Jogalap: az érintett hozzájárulása és jogos érdek.</p>
            <p><strong>Jelszó visszaállítás:</strong> Biztonsági token alapú jelszócsere lehetővé tétele. Jogalap: az érintett kérése.</p>

            <h2>5. Az adatkezelés időtartama</h2>
            <p>A személyes adatokat az alábbi időtartamig tároljuk:</p>
            <p><strong>Felhasználói fiók adatai:</strong> a fiók törléséig vagy az érintett törlési kérelméig.</p>
            <p><strong>Foglalási adatok:</strong> a foglalás napjától számított 1 évig.</p>
            <p><strong>Jelszó visszaállítási tokenek:</strong> legfeljebb 30 percig (lejárat után automatikusan érvénytelenné válnak).</p>

            <h2>6. Adattovábbítás</h2>
            <p>Az Adatkezelő személyes adatokat harmadik fél számára nem ad át, nem értékesít és nem tesz hozzáférhetővé, kivéve ha jogszabály azt kötelezővé teszi.</p>
            <p>Az email értesítések küldéséhez a tárhelyszolgáltató (Rackhost Kft.) email szervere kerül felhasználásra.</p>

            <h2>7. Adatbiztonság</h2>
            <p>Az Adatkezelő megteszi a szükséges technikai és szervezési intézkedéseket a személyes adatok védelme érdekében:</p>
            <p>– A jelszavak kizárólag titkosított (bcrypt hash) formában kerülnek tárolásra.<br>
            – A weboldal HTTPS titkosított kapcsolaton keresztül érhető el.<br>
            – Az adatbázishoz kizárólag az Adatkezelő fér hozzá.<br>
            – CSRF védelem minden űrlapon.<br>
            – Brute force védelem: a sikertelen bejelentkezési kísérletek IP címe ideiglenesen rögzítésre kerül, kizárólag a fiók biztonsága érdekében. Ezek az adatok 24 órán belül automatikusan törlődnek. Jogalap: az Adatkezelő jogos érdeke (GDPR 6. cikk (1) f)).</p>

            <h2>8. Az érintett jogai</h2>
            <p>A GDPR alapján Ön az alábbi jogokkal rendelkezik:</p>
            <p><strong>Hozzáférés joga:</strong> Tájékoztatást kérhet arról, hogy milyen személyes adatait kezeljük.</p>
            <p><strong>Helyesbítés joga:</strong> Kérheti pontatlan adatai helyesbítését.</p>
            <p><strong>Törlés joga („elfeledtetéshez való jog"):</strong> Kérheti személyes adatai törlését.</p>
            <p><strong>Adatkezelés korlátozásának joga:</strong> Kérheti az adatkezelés korlátozását.</p>
            <p><strong>Adathordozhatósághoz való jog:</strong> Kérheti adatai géppel olvasható formátumban történő kiadását.</p>
            <p><strong>Tiltakozás joga:</strong> Tiltakozhat személyes adatai kezelése ellen.</p>
            <p>Jogai gyakorlásához kérjük, forduljon hozzánk e-mailben (legendsfodraszat@gmail.com) vagy telefonon (+36 70 411 3523).</p>

            <h2>9. Jogorvoslat</h2>
            <p>Amennyiben úgy érzi, hogy adatkezelési jogai sérültek, panasszal fordulhat a Nemzeti Adatvédelmi és Információszabadság Hatósághoz (NAIH):</p>
            <p>Név: Nemzeti Adatvédelmi és Információszabadság Hatóság<br>
            Székhely: 1055 Budapest, Falk Miksa utca 9-11.<br>
            Weboldal: naih.hu<br>
            E-mail: ugyfelszolgalat@naih.hu</p>

            <h2>10. Sütik (cookie-k)</h2>
            <p>A weboldal kizárólag a munkamenet fenntartásához szükséges technikai sütiket (session cookie) használ. Ezek a böngésző bezárásakor automatikusan törlődnek. A weboldal nem használ harmadik feles sütiket, nyomkövető sütiket, analitikai vagy marketing sütiket.</p>

            <h2>11. Módosítások</h2>
            <p>Az Adatkezelő fenntartja a jogot a jelen tájékoztató módosítására. A módosítások a weboldalon történő közzététellel lépnek hatályba.</p>

            <p class="jogi-vege">Utolsó módosítás: 2026. január 1.</p>
        </div>
    </div>
</main>
<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
</body>
</html>
