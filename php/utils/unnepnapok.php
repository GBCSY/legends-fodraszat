<?php
/* Magyar munkaszüneti napok és piros betűs ünnepek kalkulátora */


function magyar_unnepnapok(int $ev): array {
    $unnepek = [];

    // Fix ünnepek
    $unnepek["{$ev}-01-01"] = 'Újév';
    $unnepek["{$ev}-03-15"] = '1848-as forradalom ünnepe';
    $unnepek["{$ev}-05-01"] = 'A munka ünnepe';
    $unnepek["{$ev}-08-20"] = 'Az államalapítás ünnepe';
    $unnepek["{$ev}-10-23"] = '1956-os forradalom ünnepe';
    $unnepek["{$ev}-11-01"] = 'Mindenszentek';
    $unnepek["{$ev}-12-24"] = 'Szenteste';
    $unnepek["{$ev}-12-25"] = 'Karácsony';
    $unnepek["{$ev}-12-26"] = 'Karácsony másnapja';
    $unnepek["{$ev}-12-31"] = 'Szilveszter';

    // Mozgó ünnepek (Húsvét alapján)
    $husvet_napok = easter_days($ev);
    $marc21 = mktime(0, 0, 0, 3, 21, $ev);
    $husvet_vasarnap = strtotime("+{$husvet_napok} days", $marc21);

    // Nagypéntek: Húsvét vasárnap - 2 nap
    $nagypentek = strtotime('-2 days', $husvet_vasarnap);
    $unnepek[date('Y-m-d', $nagypentek)] = 'Nagypéntek';

    // Húsvét hétfő: Húsvét vasárnap + 1 nap
    $husvet_hetfo = strtotime('+1 day', $husvet_vasarnap);
    $unnepek[date('Y-m-d', $husvet_hetfo)] = 'Húsvét hétfő';

    // Pünkösdhétfő: Húsvét vasárnap + 50 nap
    $punkosd_hetfo = strtotime('+50 days', $husvet_vasarnap);
    $unnepek[date('Y-m-d', $punkosd_hetfo)] = 'Pünkösdhétfő';

    // Rendezés dátum szerint
    ksort($unnepek);

    return $unnepek;
}

function unnepnap_e(string $datum) {
    $ev = (int)date('Y', strtotime($datum));
    $unnepek = magyar_unnepnapok($ev);
    return $unnepek[$datum] ?? false;
}

function unnepnapok_foglalashoz(): array {
    $aktualis_ev = (int)date('Y');
    $datumok = [];

    for ($ev = $aktualis_ev; $ev <= $aktualis_ev + 1; $ev++) {
        $unnepek = magyar_unnepnapok($ev);
        $datumok = array_merge($datumok, array_keys($unnepek));
    }

    return $datumok;
}
