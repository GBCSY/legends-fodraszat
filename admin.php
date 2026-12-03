<?php
/* Adminisztrátori felület */

require_once __DIR__ . '/php/felhasznalo/auth.php';
require_once __DIR__ . '/php/admin/db_lekerdezesek.php';
date_default_timezone_set('Europe/Budapest');

// Jogosultság ellenőrzése
if (!admin_e()) {
    $_SESSION['uzenet'] = 'Ehhez az oldalhoz admin jogosultság szükséges.';
    header('Location: /index.php');
    exit;
}

// Foglalás törlése 
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if (csrf_ervenyes()) {
        deleteAppointmentPDO((int)$_GET['delete']);
        $_SESSION['admin_uzenet'] = 'Foglalás sikeresen törölve.';
    } else {
        $_SESSION['admin_hiba'] = 'Érvénytelen kérés.';
    }
    header('Location: /admin.php');
    exit;
}

// Az egyes fülek adatai
$appointments    = getAppointmentsPDO();
$users           = getRegisteredUsers();
$arlista         = $pdo->query('SELECT * FROM arlista ORDER BY sorrend ASC, id ASC')->fetchAll();
$szabadsag_lista = $pdo->query('SELECT * FROM szabadsag WHERE datum >= CURDATE() ORDER BY datum ASC')->fetchAll();   // csak a mai és jövőbeli napok

$honap_nevek  = ['01'=>'Január','02'=>'Február','03'=>'Március','04'=>'Április','05'=>'Május','06'=>'Június','07'=>'Július','08'=>'Augusztus','09'=>'Szeptember','10'=>'Október','11'=>'November','12'=>'December'];
$nap_nevek_hu = ['Vasárnap','Hétfő','Kedd','Szerda','Csütörtök','Péntek','Szombat'];

// A foglalások csoportosítása
$foglalasok_honap = [];
foreach ($appointments as $app) {
    $ho_kulcs  = date('Y-m', strtotime($app['kezdo_ido']));
    $nap_kulcs = date('Y-m-d', strtotime($app['kezdo_ido']));
    $foglalasok_honap[$ho_kulcs][$nap_kulcs][] = $app;
}

$oldal         = 'admin';
$admin_uzenet  = flash_uzenet('admin_uzenet');
$admin_hiba    = flash_uzenet('admin_hiba');
$min_szabadsag = date('Y-m-d', strtotime('+1 day'));       // szabadnap legkorábban holnapra
$max_szabadsag = date('Y-m-d', strtotime('+12 months'));   // és legfeljebb egy évre előre
$csrf          = csrf_token();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legends Fodrászat – Admin</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/bootstrap.css">
    <link rel="stylesheet" href="/css/modern.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="/img/ollo.png">
</head>
<body>
<?php include __DIR__ . '/php/navbar.php'; ?>

<main class="admin-main">
    <div class="container-fluid">
        <div class="admin-header">
            <h1 class="admin-title">Admin Panel</h1>
            <p class="admin-subtitle">Üdvözöljük, <?= htmlspecialchars($_SESSION['user_nev'] ?? '') ?>!</p>
        </div>

        <?php if ($admin_uzenet): ?>
            <div class="alert alert-success" style="max-width:700px;margin:0 auto 16px;"><?= htmlspecialchars($admin_uzenet) ?></div>
        <?php endif; ?>
        <?php if ($admin_hiba): ?>
            <div class="alert alert-danger" style="max-width:700px;margin:0 auto 16px;"><?= htmlspecialchars($admin_hiba) ?></div>
        <?php endif; ?>

        <div class="admin-tabs">
            <button class="admin-tab active" onclick="switchTab('foglalasok', this)">Foglalások</button>
            <button class="admin-tab" onclick="switchTab('felhasznalok', this)">Felhasználók</button>
            <button class="admin-tab" onclick="switchTab('arlista', this)">Árlista</button>
            <button class="admin-tab" onclick="switchTab('szabadsag', this)">Szabadság</button>
        </div>

        <div id="tab-foglalasok" class="admin-tab-content active">
            <h2 class="section-title">Mai és közelgő foglalások</h2>

            <div class="admin-search-bar">
                <label for="foglalas-datum-kereso" class="admin-search-label">Ugrás napra:</label>
                <input type="date" id="foglalas-datum-kereso" class="form-input admin-search-input"
                       min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+4 months')) ?>">
                <button class="btn-primary-sm" onclick="keresNapraUgras()">Keresés</button>
                <button class="btn-primary-sm admin-search-reset" onclick="keresReset()" style="display:none;">✕ Szűrő törlése</button>
            </div>
            <?php if (!empty($foglalasok_honap)): ?>
                <?php $first_month = true; foreach ($foglalasok_honap as $ho_kulcs => $napok): ?>
                    <?php
                        $ev = substr($ho_kulcs, 0, 4);
                        $ho = substr($ho_kulcs, 5, 2);
                        $ho_nev = $honap_nevek[$ho] ?? $ho;
                        $ossz_foglalas = array_sum(array_map('count', $napok));
                    ?>
                    <div class="admin-honap-blokk">
                        <div class="admin-honap-fejlec <?= $first_month ? 'open' : '' ?>" onclick="this.classList.toggle('open');this.nextElementSibling.classList.toggle('open');">
                            <span class="admin-honap-nev"><?= $ev ?>. <?= $ho_nev ?></span>
                            <span class="admin-honap-db"><?= $ossz_foglalas ?> foglalás</span>
                            <span class="admin-honap-nyil">▼</span>
                        </div>
                        <div class="admin-honap-tartalom <?= $first_month ? 'open' : '' ?>">
                            <?php foreach ($napok as $datum => $napi_foglalasok): ?>
                                <?php
                                    $ts = strtotime($datum);
                                    $nap_nev = $nap_nevek_hu[(int)date('w', $ts)];
                                    $ma = date('Y-m-d') === $datum;
                                ?>
                                <div class="admin-nap-blokk">
                                    <div class="admin-nap-fejlec <?= $ma ? 'admin-nap-ma' : '' ?>">
                                        <span class="admin-nap-datum"><?= date('m. d.', $ts) ?></span>
                                        <span class="admin-nap-nev"><?= $nap_nev ?><?= $ma ? ' (Ma)' : '' ?></span>
                                        <span class="admin-nap-db"><?= count($napi_foglalasok) ?> foglalás</span>
                                    </div>
                                    <div class="admin-nap-lista">
                                        <?php foreach ($napi_foglalasok as $row): ?>
                                            <div class="admin-foglalas-sor">
                                                <span class="admin-f-ido"><?= date('H:i', strtotime($row['kezdo_ido'])) ?></span>
                                                <span class="admin-f-nev"><?= htmlspecialchars($row['vendegnev']) ?></span>
                                                <?php if (!empty($row['telefon'])): ?>
                                                    <a href="tel:<?= htmlspecialchars($row['telefon']) ?>" class="admin-f-call" title="<?= htmlspecialchars($row['telefon']) ?>"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></a>
                                                <?php endif; ?>
                                                <?php if (!empty($row['megjegyzes'])): ?>
                                                    <span class="admin-f-megj" title="<?= htmlspecialchars($row['megjegyzes']) ?>"><?= htmlspecialchars($row['megjegyzes']) ?></span>
                                                <?php endif; ?>
                                                <a class="btn-danger-sm" href="/admin.php?delete=<?= $row['id'] ?>&amp;csrf_token=<?= $csrf ?>" onclick="return confirm('Biztosan törlöd?')">Törlés</a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php $first_month = false; endforeach; ?>
            <?php else: ?>
                <p class="empty-message">Nincsenek közelgő foglalások.</p>
            <?php endif; ?>
        </div>

        <div id="tab-felhasznalok" class="admin-tab-content">
            <h2 class="section-title">Regisztrált felhasználók</h2>

            <div class="admin-search-bar">
                <label for="user-kereso" class="admin-search-label">Keresés:</label>
                <input type="text" id="user-kereso" class="admin-search-input"
                       placeholder="Név vagy email keresése..." autocomplete="off">
            </div>

            <?php if (!empty($users)): ?>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead><tr><th>Név</th><th>E-mail</th><th>Regisztráció</th><th>Státusz</th><th>Művelet</th></tr></thead>
                        <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['nev']) ?><?php if ((int)$user['is_admin']===1): ?> <span class="badge badge-admin">Admin</span><?php endif; ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['letrehozva']) ?></td>
                                <td><?php if ((int)$user['is_approved']===1): ?><span class="badge badge-approved">Jóváhagyott</span><?php else: ?><span class="badge badge-pending">Várakozik</span><?php endif; ?></td>
                                <td>
                                    <?php if ((int)$user['is_approved']===0): ?>
                                        <form method="post" action="/php/admin/user_management.php" style="display:inline;"><?= csrf_token_mezo() ?><input type="hidden" name="action" value="approve"><input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>"><button type="submit" class="btn-success-sm">Jóváhagyás</button></form>
                                    <?php else: ?>
                                        <form method="post" action="/php/admin/user_management.php" style="display:inline;"><?= csrf_token_mezo() ?><input type="hidden" name="action" value="reject"><input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>"><button type="submit" class="btn-warning-sm" onclick="return confirm('Visszavonod?')">Visszavonás</button></form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-message">Még nincsenek regisztrált felhasználók.</p>
            <?php endif; ?>
        </div>

        <div id="tab-arlista" class="admin-tab-content">
            <h2 class="section-title">Árlista szerkesztése</h2>
            <form class="arlista-admin-add" method="post" action="/php/admin/arlista_kezeles.php"><?= csrf_token_mezo() ?>
                <input type="hidden" name="action" value="add">
                <input type="text" name="nev" placeholder="Tétel neve" required class="arlista-input arlista-input-nev">
                <input type="number" name="ar" placeholder="Ár (Ft)" min="1" required class="arlista-input arlista-input-ar">
                <button type="submit" class="btn-success-sm">+ Hozzáadás</button>
            </form>
            <?php if (!empty($arlista)): ?>
                <div class="arlista-admin-list">
                    <?php foreach ($arlista as $tetel): ?>
                        <div class="arlista-item-row">
                            <form class="arlista-admin-row" method="post" action="/php/admin/arlista_kezeles.php"><?= csrf_token_mezo() ?>
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="<?= (int)$tetel['id'] ?>">
                                <input type="text" name="nev" value="<?= htmlspecialchars($tetel['nev']) ?>" required class="arlista-input arlista-input-nev">
                                <input type="number" name="ar" value="<?= (int)$tetel['ar'] ?>" min="1" required class="arlista-input arlista-input-ar">
                                <button type="submit" class="btn-primary-sm">Mentés</button>
                            </form>
                            <form method="post" action="/php/admin/arlista_kezeles.php" onsubmit="return confirm('Biztosan törlöd: <?= htmlspecialchars(addslashes($tetel['nev'])) ?>?')"><?= csrf_token_mezo() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$tetel['id'] ?>">
                                <button type="submit" class="btn-danger-sm">✕</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">Adj hozzá tételeket fent.</p>
            <?php endif; ?>
        </div>

        <div id="tab-szabadsag" class="admin-tab-content">
            <h2 class="section-title">Szabadság napok kezelése</h2>
            <p class="szabadsag-info">Jelölj ki szabadnapokat egyenként vagy intervallumban. Ha a kiválasztott napon már van foglalás, azt a napot nem lehet szabadnapként kijelölni.</p>

            <form class="szabadsag-add-form" method="post" action="/php/admin/szabadsag_kezeles.php"><?= csrf_token_mezo() ?>
                <input type="hidden" name="action" value="add_range">
                <div class="szabadsag-add-row">
                    <div class="szabadsag-date-group">
                        <label class="szabadsag-label">Mettől:</label>
                        <input type="date" name="datum_tol" min="<?= $min_szabadsag ?>" max="<?= $max_szabadsag ?>" required class="form-input szabadsag-datum-input">
                    </div>
                    <div class="szabadsag-date-group">
                        <label class="szabadsag-label">Meddig:</label>
                        <input type="date" name="datum_ig" min="<?= $min_szabadsag ?>" max="<?= $max_szabadsag ?>" required class="form-input szabadsag-datum-input">
                    </div>
                    <input type="text" name="megjegyzes" placeholder="Megjegyzés (opcionális)" maxlength="255" class="arlista-input arlista-input-nev">
                    <button type="submit" class="btn-success-sm">+ Hozzáadás</button>
                </div>
            </form>

            <?php if (!empty($szabadsag_lista)): ?>
                <div class="szabadsag-lista">
                    <?php foreach ($szabadsag_lista as $sz): ?>
                        <?php
                            $sz_ts = strtotime($sz['datum']);
                            $sz_nap = $nap_nevek_hu[(int)date('w', $sz_ts)];
                        ?>
                        <div class="szabadsag-sor">
                            <span class="szabadsag-datum"><?= date('Y. m. d.', $sz_ts) ?></span>
                            <span class="szabadsag-nap"><?= $sz_nap ?></span>
                            <?php if (!empty($sz['megjegyzes'])): ?>
                                <span class="szabadsag-megj"><?= htmlspecialchars($sz['megjegyzes']) ?></span>
                            <?php endif; ?>
                            <form method="post" action="/php/admin/szabadsag_kezeles.php" style="margin-left:auto;" onsubmit="return confirm('Törlöd a szabadnapot?')"><?= csrf_token_mezo() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$sz['id'] ?>">
                                <button type="submit" class="btn-danger-sm">✕</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">Nincs bejelölt szabadnap.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/php/footer.php'; ?>
<?php include __DIR__ . '/php/scriptek.php'; ?>
<script>
// Tab váltás
function switchTab(tab, btn) {
    document.querySelectorAll('.admin-tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.admin-tab').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    btn.classList.add('active');
}
// Ha az URL-ben fül szerepel
var h = location.hash.replace('#tab-','');
if (h) { var tabs = document.querySelectorAll('.admin-tab'); var map = {foglalasok:0,felhasznalok:1,arlista:2,szabadsag:3}; if (map[h]!==undefined) switchTab(h, tabs[map[h]]); }

// Foglalás kereső: ugrás adott napra
function keresNapraUgras() {
    const datum = document.getElementById('foglalas-datum-kereso').value;
    if (!datum) return;

    // Összes hónap/nap blokk elrejtése, keresett kiemelése
    const honapok = document.querySelectorAll('.admin-honap-blokk');
    const keresettHo = datum.slice(0, 7); // 'YYYY-MM'
    const keresettNap = datum.slice(5); // 'MM-DD' -> keresés mm. dd. formátumban
    const keresettNapFormat = keresettNap.replace('-', '. ') + '.';
    let talalat = false;

    honapok.forEach(blokk => {
        const hoNev = blokk.querySelector('.admin-honap-nev').textContent;
        const napBlokkok = blokk.querySelectorAll('.admin-nap-blokk');
        let honapbanVan = false;

        napBlokkok.forEach(napBlokk => {
            const napDatum = napBlokk.querySelector('.admin-nap-datum').textContent.trim();
            if (napDatum === keresettNapFormat) {
                napBlokk.style.display = '';
                napBlokk.classList.add('admin-nap-kiemelt');
                honapbanVan = true;
                talalat = true;
            } else {
                napBlokk.style.display = 'none';
            }
        });

        if (honapbanVan) {
            blokk.style.display = '';
            blokk.querySelector('.admin-honap-fejlec').classList.add('open');
            blokk.querySelector('.admin-honap-tartalom').classList.add('open');
        } else {
            blokk.style.display = 'none';
        }
    });

    // Reset gomb mutatása
    document.querySelector('.admin-search-reset').style.display = 'inline-block';

    if (!talalat) {
        // Ha nincs találat, mutassunk üzenetet
        const msg = document.createElement('p');
        msg.className = 'empty-message admin-search-no-result';
        msg.textContent = 'Ezen a napon nincs foglalás.';
        const container = document.getElementById('tab-foglalasok');
        const existing = container.querySelector('.admin-search-no-result');
        if (existing) existing.remove();
        container.appendChild(msg);
    } else {
        const existing = document.querySelector('.admin-search-no-result');
        if (existing) existing.remove();
        // Scroll a találathoz
        const kiemelt = document.querySelector('.admin-nap-kiemelt');
        if (kiemelt) kiemelt.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function keresReset() {
    // Mindent visszaállít az eredeti állapotba
    document.querySelectorAll('.admin-honap-blokk').forEach(b => b.style.display = '');
    document.querySelectorAll('.admin-nap-blokk').forEach(b => { b.style.display = ''; b.classList.remove('admin-nap-kiemelt'); });
    document.querySelectorAll('.admin-honap-fejlec').forEach((f, i) => { if (i===0) f.classList.add('open'); else f.classList.remove('open'); });
    document.querySelectorAll('.admin-honap-tartalom').forEach((t, i) => { if (i===0) t.classList.add('open'); else t.classList.remove('open'); });
    document.querySelector('.admin-search-reset').style.display = 'none';
    document.getElementById('foglalas-datum-kereso').value = '';
    const noResult = document.querySelector('.admin-search-no-result');
    if (noResult) noResult.remove();
}

// Felhasználó kereső (live filtering)
document.addEventListener('DOMContentLoaded', function() {
    const kereso = document.getElementById('user-kereso');
    if (!kereso) return;

    const tabla = document.querySelector('#tab-felhasznalok .modern-table');
    if (!tabla) return;

    const sorok = tabla.querySelectorAll('tbody tr');

    kereso.addEventListener('input', function() {
        const szoveg = this.value.toLowerCase().trim();

        sorok.forEach(sor => {
            const nev = (sor.cells[0]?.textContent || '').toLowerCase();
            const email = (sor.cells[1]?.textContent || '').toLowerCase();
            const egyezik = nev.includes(szoveg) || email.includes(szoveg);
            sor.style.display = egyezik ? '' : 'none';
        });
    });
});
</script>
</body>
</html>
