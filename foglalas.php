<?php
/* Időpontfoglalás oldal */

require_once __DIR__ . '/php/felhasznalo/auth.php';
require_once __DIR__ . '/php/foglalas/foglalomotor.php';

$oldal          = 'foglalas';
$foglalas_hiba  = flash_uzenet('foglalas_hiba');
$bejelentkezett = aktualis_felhasznalo();

// A JavaScriptnek átadott adatok: nyitvatartás, ebédszünet, szabadnapok, ünnepnapok
$nyitvatartas_json = json_encode($nyitvatartas);
$szunet_napok_json = json_encode($szunet_napok);
$szabadsag_json    = json_encode($pdo->query('SELECT datum FROM szabadsag ORDER BY datum ASC')->fetchAll(PDO::FETCH_COLUMN));
$unnepnapok_json   = json_encode(unnepnapok_foglalashoz());
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <?php include __DIR__ . '/php/head.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/php/navbar.php'; ?>

    <main>
    <div class="container-fluid">
        <div class="row">
            <div class="foglalas-hero">
                <p class="foglalas-cim">Időpont foglalás</p>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success foglalas-alert">
                        Sikeres foglalás! Az időpontodat rögzítettük.
                    </div>
                <?php endif; ?>

                <?php if ($foglalas_hiba): ?>
                    <div class="alert alert-danger foglalas-alert">
                        <?= htmlspecialchars($foglalas_hiba) ?>
                    </div>
                <?php endif; ?>

                <?php if (!$bejelentkezett): ?>
                    <div class="foglalas-gate">
                        <div class="gate-icon">🔒</div>
                        <h2>Csak bejelentkezett felhasználók foglalhatnak időpontot</h2>
                        <p>Kérjük, jelentkezz be vagy regisztrálj a foglaláshoz.</p>
                        <div class="gate-buttons">
                            <a href="/bejelentkezes.php" class="btn-primary">Bejelentkezés</a>
                            <a href="/regisztracio.php" class="btn-outline">Regisztráció</a>
                        </div>
                    </div>

                <?php elseif (!$user_jovahagyott): ?>
                    <div class="foglalas-gate">
                        <div class="gate-icon">⏳</div>
                        <h2>A fiókod jóváhagyásra vár</h2>
                        <p>Az admin még nem hagyta jóvá a fiókodat. Amint megtörténik, foglalhatsz időpontot.</p>
                        <p class="gate-hint">Ha kérdésed van, vedd fel a <a href="/kapcsolat.php">kapcsolatot</a> velünk.</p>
                    </div>

                <?php else: ?>
                    <form class="foglalas-form" action="/foglalas.php" method="post">
                        <div class="form-group">
                            <label for="vendegnev">Név</label>
                            <input type="text" name="vendegnev" id="vendegnev" maxlength="100" required
                                   value="<?= htmlspecialchars($bejelentkezett['nev']) ?>"
                                   readonly class="form-input readonly">
                        </div>

                        <div class="form-group">
                            <label for="date">Dátum</label>
                            <input type="date" name="date" id="date"
                                   min="<?= $aktualis_datum ?>"
                                   max="<?= $max_datum_formazott ?>"
                                   value="<?= $aktualis_datum ?>"
                                   required class="form-input">
                            <span class="form-hint">Maximum 4 hónapra előre · 30 perces időpontok</span>
                        </div>

                        <div id="zarva-uzenet" class="zarva-box" style="display:none;">
                            <span id="zarva-szoveg">Ezen a napon zárva tartunk.</span>
                        </div>

                        <div id="idopontok" class="idopontok-grid"></div>

                        <?php if (admin_e()): ?>
                        <div class="form-group">
                            <label for="megjegyzes">Megjegyzés (admin)</label>
                            <textarea name="megjegyzes" id="megjegyzes" rows="3" maxlength="500"
                                      class="form-input" placeholder="Opcionális megjegyzés a foglaláshoz..."></textarea>
                        </div>
                        <?php endif; ?>

                        <button class="btn-primary btn-lg" type="submit" id="foglalas-gomb" disabled>Foglalás megerősítése</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </main>

    <?php include __DIR__ . '/php/footer.php'; ?>
    <?php include __DIR__ . '/php/scriptek.php'; ?>

    <?php if ($bejelentkezett && $user_jovahagyott): ?>
    <script>
        const nyitvatartas = <?= $nyitvatartas_json ?>;
        const szunetNapok = <?= $szunet_napok_json ?>;
        const szabadsagNapok = <?= $szabadsag_json ?>;
        const unnepnapok = <?= $unnepnapok_json ?>;
        const napNevek = {0:'Vasárnap',1:'Hétfő',2:'Kedd',3:'Szerda',4:'Csütörtök',5:'Péntek',6:'Szombat'};

        // Az oldal elemei
        const datumInput        = document.getElementById('date');
        const idopontokContainer = document.getElementById('idopontok');
        const zarvaUzenet       = document.getElementById('zarva-uzenet');
        const zarvaSzoveg       = document.getElementById('zarva-szoveg');
        const foglalasGomb      = document.getElementById('foglalas-gomb');

        // Ha a kiválasztott nap zárva van, a következő nyitvatartási napot adja vissza
        function kovetkezoNyitvaNap(datum) {
            let d = new Date(datum);
            const max = new Date(datumInput.max);
            for (let i = 0; i < 14; i++) {
                const dStr = d.toISOString().slice(0,10);
                if (nyitvatartas[d.getDay()] !== null && !unnepnapok.includes(dStr) && d <= max) return d;
                d.setDate(d.getDate() + 1);
            }
            return new Date(datum);
        }

        // Kezdeti dátum
        const ma = new Date(datumInput.value);
        const kovetkezo = kovetkezoNyitvaNap(ma);
        if (kovetkezo.toISOString().slice(0,10) !== datumInput.value) {
            datumInput.value = kovetkezo.toISOString().slice(0,10);
        }

        // Egy nap 30 perces idősávjai
        function generalIdosavok(napSzam) {
            const nap = nyitvatartas[napSzam];
            if (!nap) return [];
            const [nyitas, zaras] = nap;
            const slotok = [];
            let akt = parseTime(nyitas);
            const veg = parseTime(zaras);
            while (akt <= veg - 30) {
                const ido = formatTime(akt);
                const napiSzunet = szunetNapok[napSzam] || [];
                if (!napiSzunet.includes(ido)) {
                    slotok.push(ido);
                }
                akt += 30;
            }
            return slotok;
        }

        function parseTime(str) {
            const [h, m] = str.split(':').map(Number);
            return h * 60 + m;
        }

        function formatTime(minutes) {
            const h = String(Math.floor(minutes / 60)).padStart(2, '0');
            const m = String(minutes % 60).padStart(2, '0');
            return `${h}:${m}`;
        }


        function updateTimeSlots() {
            const datum = datumInput.value;
            const napSzam = new Date(datum).getDay();
            const slotok = generalIdosavok(napSzam);

            idopontokContainer.innerHTML = '';
            foglalasGomb.disabled = true;

            if (slotok.length === 0) {
                zarvaUzenet.style.display = 'flex';
                zarvaSzoveg.textContent = 'Ezen a napon zárva tartunk.';
                return;
            }

            // Ünnepnap ellenőrzés
            if (unnepnapok.includes(datum)) {
                zarvaUzenet.style.display = 'flex';
                zarvaSzoveg.textContent = 'Ezen a napon ünnepnap van, nem lehet foglalni.';
                return;
            }

            // Szabadság ellenőrzés
            if (szabadsagNapok.includes(datum)) {
                zarvaUzenet.style.display = 'flex';
                zarvaSzoveg.textContent = 'Ezen a napon szabadnap van, nem lehet foglalni.';
                return;
            }
            zarvaUzenet.style.display = 'none';

            // Foglalt időpontok lekérése az oldal újratöltése nélkül
            fetch(`/foglalas_ellenorzo.php?date=${datum}&fodrasz_id=1`)
                .then(r => r.json())
                .then(bookedTimes => {
                    const now = new Date();
                    const isToday = datum === now.toISOString().slice(0,10);
                    const currentMinutes = now.getHours() * 60 + now.getMinutes();

                    slotok.forEach(ido => {
                        const isBooked = bookedTimes.includes(ido);
                        const isPast = isToday && parseTime(ido) <= currentMinutes;
                        const disabled = isBooked || isPast;
                        const veg = formatTime(parseTime(ido) + 30);
                        const label = document.createElement('label');
                        label.classList.add(disabled ? 'slot-booked' : 'slot-free');
                        label.innerHTML = `
                            <input type="radio" required name="selected_time"
                                   value="${ido}" ${disabled ? 'disabled' : ''} />
                            <span>${ido}</span>
                        `;
                        if (!disabled) {
                            label.querySelector('input').addEventListener('change', () => {
                                foglalasGomb.disabled = false;
                            });
                        }
                        idopontokContainer.appendChild(label);
                    });
                })
                .catch(err => console.error('Hiba:', err));
        }

        // Dátumváltáskor és az oldal betöltésekor frissül az idősávok listája
        datumInput.addEventListener('change', updateTimeSlots);
        window.addEventListener('load', updateTimeSlots);
    </script>
    <?php endif; ?>
</body>
</html>
