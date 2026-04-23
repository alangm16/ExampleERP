<?php
    if(isset($_GET['buscar']))
    {
        $search = htmlspecialchars($_GET['buscar']);
    }
?>
<?php
    $current_page = basename($_SERVER['REQUEST_URI'], ".php");

    $logo_rosa = false;
    if ($current_page === 'journal' || $_REQUEST["view"] === 'journal') {
      $logo_rosa = true;
    }

    $logo_toia = "assets/images/logo-toia.png";
    $logo_toia_rosa = "assets/images/logo-toia-rosa.png";
    $logo_a_usar = $logo_rosa ? $logo_toia_rosa : $logo_toia;
?>
<script>
    var bus = new Vue();
    var ref_rel = '<?= $ref_rel ?>';
</script>
<head>
    <nav class="main-nav-one nav--compact stricky">
        <div class="container">
            <div class="inner-container">
                <div class="logo-box">
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $logo_a_usar ?>" alt="Logo Toia" class="<?php echo ($current_page == 'contacto') ? 'logo-desplazado' : ''; ?>">
                    </a>
                </div>
                <div class="brand-container"> <!-- logo-box -->
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $logo_a_usar ?>" alt="Logo Toia" class="<?php echo ($current_page == 'contacto') ? 'logo-desplazado' : ''; ?>">
                    </a>
                    <div class="menu-mobile-left">
                        <a class="mobile-menu-toggle" href="#" onclick="toggleMobileMenu()">
                            <span>Menu</span>
                        </a>
                    </div>
                    <!-- Selector de idiomas para móvil -->
                    <div class="mobile-language-switcher">
                        <a href="#" class="mobile-lang-link">ENG</a>
                        <a href="#" class="mobile-lang-link">ESP</a>
                    </div>
                </div><!-- /.logo-box -->
                <!-- Menú desplegable móvil -->
                <div class="mobile-dropdown-menu" id="mobileDropdownMenu">
                    <ul class="mobile-nav-list">
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>inicio" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>">Home</a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>proyectos" class="<?php echo ($current_page == 'proyectos') ? 'active' : ''; ?>">Projects</a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>services" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>">Services</a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>journal" class="<?php echo ($current_page == 'journal') ? 'active' : ''; ?>">Journal</a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>contacto" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="main-nav__main-navigation">
                    <ul class="main-nav__navigation-box">
                        <li>
                            <a href="<?= $ref_rel ?>inicio" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>">Home</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>proyectos" class="<?php echo ($current_page == 'proyectos') ? 'active' : ''; ?>">Projects</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>services" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>">Services</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>journal" class="<?php echo ($current_page == 'journal') ? 'active' : ''; ?>">Journal</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>contacto" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>">Contact</a>
                        </li>
                    </ul><!-- /.main-nav__navigation-box -->
                </div><!-- /.main-nav__main-navigation -->
            </div><!-- /.inner-container -->
        </div><!-- /.container -->
    </nav><!-- /.main-nav-one -->
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileDropdownMenu');
            mobileMenu.classList.toggle('active');
        }
        // Cerrar menú al hacer clic en un enlace
        document.querySelectorAll('.mobile-nav-item a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('mobileDropdownMenu').classList.remove('active');
            });
        });
        document.addEventListener('DOMContentLoaded', function(){
            if(window.languageSwitcher){
                const stored = localStorage.getItem('selectedLanguage') || 'es';
                window.languageSwitcher.currentLanguage = stored;
                window.languageSwitcher.updateActiveLanguage();
                window.languageSwitcher.updatePageTranslations(stored);
            }
        });
    </script>
</head>
