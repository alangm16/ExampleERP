<?php
    if(isset($_GET['buscar'])) {
        $search = htmlspecialchars($_GET['buscar']);
    }
    
    $current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
    if (isset($_GET['lang'])) {
        $_SESSION['language'] = $_GET['lang'];
    }
?>
<?php
    $current_page = basename($_SERVER['REQUEST_URI'], ".php");
?>


<script src="<?= $ref_rel; ?>lang/traducciones.js"></script>
<script src="<?= $ref_rel; ?>lang/idiomas.js"></script>


<head>
    <nav class="main-nav-one stricky header3-nav">
        <div class="container">
            <div class="inner-container header3-container">
                <div class="logo-box header3-logo">
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $ref_rel; ?>assets/images/logo-toia.png" alt="Logo Toia">
                    </a>
                </div>
                
                <div class="brand-container header3-mobile-brand">
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $ref_rel; ?>assets/images/logo-toia.png" alt="Logo Toia">
                    </a>
                    <div class="menu-mobile-left">
                        <a class="mobile-menu-toggle" href="#" onclick="toggleMobileMenu()">
                            <span>Menu</span>
                        </a>
                    </div>
                    <div class="mobile-language-switcher">
                        <a href="#" class="mobile-lang-link <?= $current_lang == 'en' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'ENG' : 'ING' ?>
                        </a>
                        <a href="#" class="mobile-lang-link <?= $current_lang == 'es' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'SPA' : 'ESP' ?>
                        </a>
                    </div>
                </div>
                
                <div class="mobile-dropdown-menu" id="mobileDropdownMenu">
                    <ul class="mobile-nav-list">
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>inicio" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'HOME' : 'INICIO' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>proyectos" class="<?php echo ($current_page == 'proyectos') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'PROJECTS' : 'PROYECTOS' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>services" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'SERVICES' : 'SERVICIOS' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>journal" class="<?php echo ($current_page == 'journal') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'JOURNAL' : 'DIARIO' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>contacto" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'CONTACT' : 'CONTACTO' ?>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="main-nav__main-navigation header3-nav-main">
                    <ul class="main-nav__navigation-box header3-nav-box">
                        <li>
                            <a href="<?= $ref_rel ?>inicio" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'HOME' : 'INICIO' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>proyectos" class="<?php echo ($current_page == 'proyectos') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'PROJECTS' : 'PROYECTOS' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>services" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'SERVICES' : 'SERVICIOS' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>journal" class="<?php echo ($current_page == 'journal') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'JOURNAL' : 'DIARIO' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>contacto" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>">
                                <?= $current_lang == 'en' ? 'CONTACT' : 'CONTACTO' ?>
                            </a>
                        </li>
                    </ul>
                    
                    <div class="header3-language-switcher">
                        <a href="#" class="header3-lang-link <?= $current_lang == 'en' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'ENG' : 'ING' ?>
                        </a>
                        <span class="header3-lang-separator">|</span>
                        <a href="#" class="header3-lang-link <?= $current_lang == 'es' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'SPA' : 'ESP' ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileDropdownMenu');
            mobileMenu.classList.toggle('active');
        }
        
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