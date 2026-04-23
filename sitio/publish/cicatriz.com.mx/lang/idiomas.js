class LanguageManager {
    constructor() {
        this.currentLanguage = this.getCurrentLanguage();
        this.translations = {
            en: {
                menu: ['HOME', 'DIRECTORS', 'UMBRAL', 'ABOUT', 'CONTACT'],
                about: {
                    text: `CICATRIZ IS A THRESHOLD. A COLLECTIVE.<br>
                           AN ECOSYSTEM OF CREATION FOR DIRECTORS,<br>
                           PRODUCERS, WRITERS, PHOTOGRAPHERS AND CREATIVES.<br><br>
                           WE PRODUCE BADASS, TRANSCENDENT AND CHARACTER-DRIVEN PIECES.<br>
                           WE ARE IN AN INDUSTRY THAT CONSTANTLY EVOLVES,<br>
                           SO WE SEEK TO REINVENT OURSELVES FROM A HUMAN,<br>
                           COLLABORATIVE, HORIZONTAL AND SENSITIVE PLACE.<br>
                           OUR ESSENCE LIES IN KNOWING HOW TO CREATE TOGETHER.<br><br>
                           CICATRIZ IS A TRACE IN THE TERRITORY, A MARK IN<br>
                           THE ORGANIC FABRIC, AN OPENING FROM WHICH WE INVITE<br>
                           YOU TO LOOK AT THE WORLD WITH A DIFFERENT PERSPECTIVE.`
                },
                contact: {
                    founder: 'FOUNDER & MANAGING DIRECTOR',
                    executive: 'EXECUTIVE PRODUCER'
                },
                footer: {
                    privacy: '<i class="fa-regular fa-registered"></i> Cicatriz 2025. All rights reserved.'
                }
            },
            es: {
                menu: ['INICIO', 'DIRECTORXS', 'UMBRAL', 'NOSOTROS', 'CONTACTO'],
                about: {
                    text: `CICATRIZ ES UN UMBRAL. UN COLECTIVO.<br>
                           UN ECOSISTEMA DE CREACIÓN PARA DIRECTORXS,<br>
                           PRODUCTORXS, ESCRITORXS, FOTOGRAFXS Y CREATIVXS.<br><br>
                           PRODUCIMOS PIEZAS CHINGONAS, TRASCENDENTES Y CON CARÁCTER.<br>
                           ESTAMOS EN UNA INDUSTRIA QUE EVOLUCIONA DE MANERA CONSTANTE,<br>
                           POR ELLO BUSCAMOS REINVENTAR DESDE UN LUGAR HUMANO,<br>
                           COLABORATIVO, HORIZONTAL Y SENSIBLE. NUESTRA ESENCIA RADICA EN<br>
                           SABER CREAR JUNTOS.<br><br>
                           CICATRIZ ES UN TRAZO EN EL TERRITORIO, UNA MARCA EN<br>
                           EL TEJIDO ORGÁNICO, UNA ABERTURA DESDE LA QUE LOS INVITAMOS<br>
                           A MIRAR EL MUNDO CON UNA PERSPECTIVA DISTINTA.`
                },
                contact: {
                    founder: 'FUNDADOR Y DIRECTOR GENERAL',
                    executive: 'PRODUCTORA EJECUTIVA'
                },
                footer: {
                    privacy: '<i class="fa-regular fa-registered"></i> Cicatriz 2025. Todos los derechos reservados.'
                }
            }
        };
        this.init();
    }

    getCurrentLanguage() {
        const urlParams = new URLSearchParams(window.location.search);
        const langFromUrl = urlParams.get('lang');
        if (langFromUrl && ['es', 'en'].includes(langFromUrl)) return langFromUrl;

        const savedLang = localStorage.getItem('selectedLanguage');
        if (savedLang && ['es', 'en'].includes(savedLang)) return savedLang;

        return 'es';
    }

    init() {
        this.setupLanguageSwitchers();
        this.updateTexts();
        this.setupFooterBehavior(); // <<< integración aquí
    }

    setupLanguageSwitchers() {
        const langButtons = document.querySelectorAll('.language .lang-switch');
        langButtons.forEach(button => {
            button.addEventListener('click', (e) => this.handleLanguageChange(e));
        });
    }

    updateTexts() {
        const menuLinks = document.querySelectorAll('.header-nav-menu li a, .mobile-nav-menu li a');
        menuLinks.forEach((link, index) => {
            if (this.translations[this.currentLanguage].menu[index]) {
                link.textContent = this.translations[this.currentLanguage].menu[index];
            }
        });

        const translatableElements = document.querySelectorAll('[data-i18n]');
        translatableElements.forEach(el => {
            const keys = el.dataset.i18n.split('.');
            let translation = this.translations[this.currentLanguage];
            keys.forEach(k => { if (translation) translation = translation[k]; });

            if (translation) el.innerHTML = translation;
        });
        
        const widths = {
            es: [70, 154, 103, 134.5, 131],
            en: [70.5, 136, 103, 86, 114.5]
        };

        const navItems = document.querySelectorAll('.header-nav-menu li');
        navItems.forEach((item, index) => {
            if(widths[this.currentLanguage] && widths[this.currentLanguage][index]) 
            {
                item.style.width = widths[this.currentLanguage][index] + 'px';
            }
        });
    }

    handleLanguageChange(event) {
        event.preventDefault();
        const newLang = event.currentTarget.dataset.lang;
        if (!['es', 'en'].includes(newLang) || newLang === this.currentLanguage) return;

        localStorage.setItem('selectedLanguage', newLang);
        
        document.cookie = `selectedLanguage=${newLang}; path=/; max-age=31536000`; // 1 año
        
        this.currentLanguage = newLang;
        this.updateTexts();

        const url = new URL(window.location);
        url.searchParams.set('lang', newLang);
        window.location.href = url.toString();
    }

    setupFooterBehavior() {
        const footer = document.querySelector('.footer-container');
        if (!footer) return;

        const show = () => footer.classList.add('visible');
        const hide = () => footer.classList.remove('visible');

        let lastY = window.scrollY || 0;
        window.addEventListener('scroll', () => {
            const y = window.scrollY || 0;
            y > lastY ? show() : hide();
            lastY = y;
        }, { passive: true });

        window.addEventListener('wheel', e => e.deltaY > 0 ? show() : hide(), { passive: true });

        let touchY = null;
        window.addEventListener('touchstart', e => touchY = e.touches[0].clientY, { passive: true });
        window.addEventListener('touchmove', e => {
            const dy = e.touches[0].clientY - touchY;
            dy < -5 ? show() : dy > 5 && hide();
        }, { passive: true });

        if ((window.scrollY || 0) > 10) show();
    }
}

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
    window.languageManager = new LanguageManager();
});
