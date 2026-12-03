/* A navigációs menü működése
Asztali nézetben a hamburger ikon a jobb oldali lenyíló menüt nyitja/zárja,
mobilon a teljes képernyős menüt nyitja meg. */

document.addEventListener('DOMContentLoaded', function() {
    // Lenyíló menü (asztali nézet)
    const toggle = document.getElementById('user-menu-toggle');
    const dropdown = document.getElementById('user-dropdown');

    if (toggle && dropdown) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('open');
            toggle.classList.toggle('open');
        });

        // Ha máshova kattintanak, a menü bezárul
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && !toggle.contains(e.target)) {
                dropdown.classList.remove('open');
                toggle.classList.remove('open');
            }
        });
    }

    // Teljes képernyős menü (mobil)
    const mobileOverlay = document.getElementById('mobile-overlay');
    const mobileClose = document.getElementById('mobile-close');

    // Mobilnézet: 996 px vagy keskenyebb képernyő
    function isMobile() {
        return window.innerWidth <= 996;
    }

    if (toggle && mobileOverlay) {
        toggle.addEventListener('click', function() {
            if (isMobile()) {
                mobileOverlay.classList.add('open');
                dropdown.classList.remove('open');
            }
        });
    }

    if (mobileClose && mobileOverlay) {
        mobileClose.addEventListener('click', function() {
            mobileOverlay.classList.remove('open');
        });
    }

    // Menüpontra kattintva a mobilmenü bezárul
    if (mobileOverlay) {
        mobileOverlay.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                mobileOverlay.classList.remove('open');
            });
        });
    }
});
