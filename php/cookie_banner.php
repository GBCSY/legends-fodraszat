<?php
/* Süti-tájékoztató sáv */

if (empty($_COOKIE['cookie_elfogadva'])):
?>
<div class="cookie-banner" id="cookie-banner">
    <div class="cookie-banner-inner">
        <p class="cookie-text">Ez a weboldal kizárólag a működéshez szükséges sütiket (session cookie) használ. Az oldal használatával elfogadod a <a href="/adatkezeles.php">adatkezelési tájékoztatót</a>.</p>
        <button class="cookie-btn" onclick="cookieElfogad()">Elfogadom</button>
    </div>
</div>
<script>
// Az "Elfogadom" gomb elmenti a sütit és elrejti a sávot
function cookieElfogad() {
    document.cookie = 'cookie_elfogadva=1; path=/; max-age=' + (365*24*60*60) + '; SameSite=Lax';
    document.getElementById('cookie-banner').style.display = 'none';
}
</script>
<?php endif; ?>
