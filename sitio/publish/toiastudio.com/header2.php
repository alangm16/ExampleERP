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
    <nav class="main-nav-one stricky">
        <div class="container">
            <div class="inner-container">
                <div class="logo-box">
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $ref_rel; ?>assets/images/logo-toia.png"  alt="Logo Toia" >
                    </a>
                </div>
                <div class="brand-container">
                    <a href="<?= $ref_rel ?>inicio">
                        <img src="<?= $ref_rel; ?>assets/images/logo-toia.png"  alt="Logo Toia" >
                    </a>
                    <div class="menu-mobile-left">
                        <a class="mobile-menu-toggle" href="#" onclick="toggleMobileMenu()">
                            <span>Menú</span>
                        </a>
                    </div>
                    <div class="mobile-language-switcher">
                        <a href="#" class="mobile-lang-link <?= $current_lang == 'en' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'ENG' : 'ENG' ?>
                        </a>
                        <span class="mobile-lang-separator">|</span>
                        <a href="#" class="mobile-lang-link <?= $current_lang == 'es' ? 'active' : '' ?>">
                           <?= $current_lang == 'en' ? 'SPA' : 'ESP' ?>
                        </a>
                    </div>
                </div>
                
                <div class="mobile-dropdown-menu" id="mobileDropdownMenu">
                    <ul class="mobile-nav-list">
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>inicio">
                                <?= $current_lang == 'en' ? 'HOME' : 'INICIO' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>proyectos">
                                <?= $current_lang == 'en' ? 'PROJECTS' : 'PROYECTOS' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>services">
                                <?= $current_lang == 'en' ? 'SERVICES' : 'SERVICIOS' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>journal">
                                <?= $current_lang == 'en' ? 'JOURNAL' : 'DIARIO' ?>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="<?= $ref_rel ?>contacto">
                                <?= $current_lang == 'en' ? 'CONTACT' : 'CONTACTO' ?>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="main-nav__main-navigation">
                    <ul class="main-nav__navigation-box">
                        <li>
                            <a href="<?= $ref_rel ?>inicio" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>" data-translate="navigation.home">
                                <?= $current_lang == 'en' ? 'HOME' : 'INICIO' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>proyectos" class="<?php echo ($current_page == 'proyectos') ? 'active' : ''; ?>" data-translate="navigation.projects">
                                <?= $current_lang == 'en' ? 'PROJECTS' : 'PROYECTOS' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>services" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>" data-translate="navigation.services">
                                <?= $current_lang == 'en' ? 'SERVICES' : 'SERVICIOS' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>journal" class="<?php echo ($current_page == 'journal') ? 'active' : ''; ?>" data-translate="navigation.journal">
                                <?= $current_lang == 'en' ? 'JOURNAL' : 'DIARIO' ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>contacto" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>" data-translate="navigation.contact">
                                <?= $current_lang == 'en' ? 'CONTACT' : 'CONTACTO' ?>
                            </a>
                        </li>
                    </ul>
                    <div class="inicio-language-switcher">
                        <a href="#" class="inicio-lang-link <?= $current_lang == 'en' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'ENGLISH' : 'ENG' ?>
                        </a>
                        <span class="inicio-lang-separator">|</span>
                        <a href="#" class="inicio-lang-link <?= $current_lang == 'es' ? 'active' : '' ?>">
                            <?= $current_lang == 'en' ? 'SPANISH' : 'ESP' ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="side-content__block">
        <div class="side-content__block-overlay custom-cursor__overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
        <div class="side-content__block-inner ">
            <a href="index.html">
                <img src="assets/images/logo-toia.png" alt="Logo Toia" width="143">
            </a>
            <div class="side-content__block-navigation">
                <ul class="side-content__block-navigation__list" style="list-style: none; padding: 0;">
                    <li class="side-content__block-navigation__list-item">
                        <a href="<?= $ref_rel ?>inicio">
                            <?= $current_lang == 'en' ? 'HOME' : 'INICIO' ?>
                        </a>
                    </li>
                    <li class="side-content__block-navigation__list-item">
                        <a href="<?= $ref_rel ?>proyectos">
                            <?= $current_lang == 'en' ? 'PROJECTS' : 'PROYECTOS' ?>
                        </a>
                    </li>
                    <li class="side-content__block-navigation__list-item">
                        <a href="<?= $ref_rel ?>services">
                            <?= $current_lang == 'en' ? 'SERVICES' : 'SERVICIOS' ?>
                        </a>
                    </li>
                    <li class="side-content__block-navigation__list-item">
                        <a href="<?= $ref_rel ?>journal">
                            <?= $current_lang == 'en' ? 'JOURNAL' : 'DIARIO' ?>
                        </a>
                    </li>
                    <li class="side-content__block-navigation__list-item">
                        <a href="<?= $ref_rel ?>contacto">
                            <?= $current_lang == 'en' ? 'CONTACT' : 'CONTACTO' ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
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