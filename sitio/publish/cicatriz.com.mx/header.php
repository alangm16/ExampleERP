<div id="preloader" aria-hidden="true" role="status">
  <div class="preloader__center">
    <div class="spinner">
      <svg viewBox="0 0 100 100" class="spinner__svg" aria-hidden="true">
        <circle class="spinner__track" cx="50" cy="50" r="42"></circle>
      </svg>
      <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS04.png" alt="Cicatriz" class="preloader__logo logo-a">
      <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS0.png"  alt="Cicatriz" class="preloader__logo logo-b">
    </div>
    <span class="sr-only">Cargando…</span>
  </div>
</div>


<!-- Header Start -->
<header class="header-main" id="header-main">
    <div class="header-container">
        <!-- Navegación desktop -->
        <nav class="header-nav desktop-nav">
            <ul class="header-nav-menu" id="header-nav-menu">
                <li class="header-active"><a href="./?view=inicio">HOME</a></li>
                <li><a href="./?view=directors" onclick="setActive(this)">DIRECTORS</a></li>
                <li><a href="./?view=umbral" onclick="setActive(this)">UMBRAL</a></li>
                <li><a href="./?view=about-us" onclick="setActive(this)">ABOUT</a></li>
                <li><a href="./?view=contact" onclick="setActive(this)">CONTACT</a></li>
            </ul>
        </nav>
        <div class="header-right-items">
            <div class="language">
                <a href="#" data-lang="es" class="lang-switch">ES</a> |
                <a href="#" data-lang="en" class="lang-switch">EN</a>
            </div>
        </div>

        <!-- Navegación movil -->
        <div class="mobile-header-bar">
            <button class="mobile-menu-btn" aria-label="Abrir menú" onclick="toggleMobileMenu()">
                <span class="menu-line"></span>
                <span class="menu-line"></span>
            </button>
        </div>
        <nav class="header-nav mobile-nav">
            <ul class="mobile-nav-menu">
                <li class="header-active"><a href="./?view=inicio">HOME</a></li>
                <li><a href="./?view=directors" onclick="setActive(this)">DIRECTORS</a></li>
                <li><a href="./?view=umbral" onclick="setActive(this)">UMBRAL</a></li>
                <li><a href="./?view=about-us" onclick="setActive(this)">ABOUT</a></li>
                <li><a href="./?view=contact" onclick="setActive(this)">CONTACT</a></li>
                <li class="mobile-social-icons">
                    <a href="https://vimeo.com/user233872736" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-vimeo-v fa-xl"></i></a>
                    <a href="https://www.instagram.com/cicatriz.tv/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram fa-xl"></i></a>
                </li>
            </ul>
        </nav>
        <div class="mobile-menu-overlay" onclick="closeMobileMenu()"></div>
    </div>
</header>
<!-- Header End -->

<script>
   // Activar o desactivar el preloader
    const ENABLE_PRELOADER = true;
    // ===== PRELOADER =====
    (function () {
    if (!ENABLE_PRELOADER) {
        const el = document.getElementById('preloader');
        if (el && el.parentNode) el.parentNode.removeChild(el);
        return;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.body.classList.add('preloading');
    });

    function hidePreloader() {
        var el = document.getElementById('preloader');
        if (!el) return;
        el.classList.add('is-hidden');
        document.body.classList.remove('preloading');
        setTimeout(function () {
            if (el && el.parentNode) el.parentNode.removeChild(el);
        }, 400);
    }

    function checkVideoReady() {
        const currentView = new URLSearchParams(window.location.search).get('view') || 'inicio';
        
        if (currentView === 'contact') {
            const contactApp = document.querySelector('#contact');
            if (contactApp && contactApp.__vue__) {
                if (contactApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else if (currentView === 'about-us') {
            const aboutUsApp = document.querySelector('#about-us');
            if (aboutUsApp && aboutUsApp.__vue__) {
                if (aboutUsApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else if (currentView === 'inicio') {
            const introApp = document.querySelector('#intro');
            if (introApp && introApp.__vue__) {
                if (introApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else if (currentView === 'directors') {
            const directorsApp = document.querySelector('#directors');
            if (directorsApp && directorsApp.__vue__) {
                if (directorsApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else if (currentView === 'directors-new') {
            const directorsNewApp = document.querySelector('#directors-new');
            if (directorsNewApp && directorsNewApp.__vue__) {
                if (directorsNewApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else if (currentView === 'umbral') {
            const umbralApp = document.querySelector('#umbral');
            if (umbralApp && umbralApp.__vue__) {
                if (umbralApp.__vue__.videoReady) {
                    hidePreloader();
                } else {
                    setTimeout(checkVideoReady, 50);
                }
            } else {
                setTimeout(checkVideoReady, 50);
            }
        } else {
            window.addEventListener('load', hidePreloader);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(checkVideoReady, 50);
    });

    setTimeout(function () {
        var el = document.getElementById('preloader');
        if (el && !el.classList.contains('is-hidden')) hidePreloader();
    }, 15000);
})();

    // ===== LÓGICA DE MENÚ / ACTIVOS =====
    // Actualiza la clase activa basada en la URL actual
    function updateActiveLink() {
        const currentView = new URLSearchParams(window.location.search).get('view') || 'inicio';
        const menuItems = document.querySelectorAll('.header-nav-menu li, .mobile-nav-menu li');

        menuItems.forEach(item => {
            item.classList.remove('header-active');
            const link = item.querySelector('a');
            if (link) {
                const linkView = new URLSearchParams((link.getAttribute('href') || '').split('?')[1] || '').get('view') || 'inicio';
                if (linkView === currentView) {
                    item.classList.add('header-active');
                }
            }
        });
    }

    function setActive(element) {
        document.querySelectorAll('.header-nav-menu li, .mobile-nav-menu li').forEach(item => {
            item.classList.remove('header-active');
        });
        element.parentElement.classList.add('header-active');
    }

    function closeMobileMenu() {
        const mobileNav = document.querySelector('.mobile-nav');
        mobileNav.classList.remove('active');
    }

    function toggleMobileMenu() {
        const mobileNav = document.querySelector('.mobile-nav');
        mobileNav.classList.toggle('active');
    }

    // Actualizar el enlace activo al cargar la página
    document.addEventListener('DOMContentLoaded', updateActiveLink);
</script>
