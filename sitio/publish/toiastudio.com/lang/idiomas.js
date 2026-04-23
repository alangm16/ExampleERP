// Para no hacer carga duplicada
if (!window.LanguageSwitcher) {

class LanguageSwitcher {
    constructor() {
        this.currentLanguage = this.getCurrentLanguage();
        this.translations = window.translations || {};
        this.init();
    }

    getCurrentLanguage() {
        const stored = localStorage.getItem('selectedLanguage');
        return (stored && ['es','en'].includes(stored)) ? stored : 'es';
    }

    setLanguage(lang) {
        if (!['es', 'en'].includes(lang)) return;
        
        this.currentLanguage = lang;
        localStorage.setItem('selectedLanguage', lang);
        
        this.updatePageTranslations(lang);
        
        const event = new CustomEvent('languageChanged', { 
            detail: { language: lang } 
        });
        window.dispatchEvent(event);
        
        this.updateActiveLanguage();
    }

    updatePageTranslations(lang) {
        if (!this.translations[lang]) return;

        // ✅ ACTUALIZAR NAVEGACIÓN
        this.updateNavigation(lang);
        
        // ✅ ACTUALIZAR SELECTORES DE IDIOMA
        this.updateLanguageSwitchers(lang);

        // Actualizar elementos con data-translate
        document.querySelectorAll('[data-translate]').forEach(element => {
            const key = element.getAttribute('data-translate');
            const translation = this.getTranslation(key, lang);
            if (translation) {
                element.textContent = translation;
            }
        });

        // Actualizar elementos con data-translate-html
        document.querySelectorAll('[data-translate-html]').forEach(element => {
            const key = element.getAttribute('data-translate-html');
            const translation = this.getTranslation(key, lang);
            if (translation) {
                element.innerHTML = translation;
            }
        });
    }


    updateNavigation(lang) {
 
    }

    // ✅ NUEVO: Actualizar selectores de idioma
    updateLanguageSwitchers(lang) {
        const langSwitcher = this.translations[lang]?.language_switcher;
        if (!langSwitcher) return;

        // Header 2 - Formato completo (ENGLISH/ESPAÑOL)
        document.querySelectorAll('.inicio-lang-link').forEach(link => {
            if (link.textContent.includes('ENGLISH') || link.textContent.includes('INGLÉS')) {
                link.textContent = langSwitcher.full_english;
            } else if (link.textContent.includes('ESPAÑOL') || link.textContent.includes('SPANISH')) {
                link.textContent = langSwitcher.full_spanish;
            }
        });

        // Header 3 - Formato corto (ENG/ESP)
        document.querySelectorAll('.header3-lang-link').forEach(link => {
            if (link.textContent.includes('ENG') || link.textContent.includes('ING')) {
                link.textContent = langSwitcher.short_english;
            } else if (link.textContent.includes('ESP') || link.textContent.includes('SPA')) {
                link.textContent = langSwitcher.short_spanish;
            }
        });

        // Móvil - Formato corto (ENG/ESP)
        document.querySelectorAll('.mobile-lang-link').forEach(link => {
            if (link.textContent.includes('ENG') || link.textContent.includes('ING')) {
                link.textContent = langSwitcher.short_english;
            } else if (link.textContent.includes('ESP') || link.textContent.includes('SPA')) {
                link.textContent = langSwitcher.short_spanish;
            }
        });
    }

    getTranslation(key, lang) {
        const keys = key.split('.');
        let translation = this.translations[lang];
        
        for (const k of keys) {
            if (translation && translation[k]) {
                translation = translation[k];
            } else {
                return null;
            }
        }
        
        return translation;
    }

    init() {
        this.initDesktopSwitchers();
        this.initMobileSwitchers();
        this.updateActiveLanguage();
        this.updatePageTranslations(this.currentLanguage);
        window.addEventListener('languageChanged', (e) => {
            if(e && e.detail && e.detail.language){
                this.currentLanguage = e.detail.language;
                this.updateActiveLanguage();
                this.updatePageTranslations(this.currentLanguage);
            }
        });
    }

    initDesktopSwitchers() {
        // Header 2 - Desktop
        const inicioLangLinks = document.querySelectorAll('.inicio-lang-link');
        inicioLangLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const lang = link.textContent.includes('ENGLISH') || link.textContent.includes('ENG') ? 'en' : 'es';
                this.setLanguage(lang);
            });
        });

        // Header 3 - Desktop
        const header3LangLinks = document.querySelectorAll('.header3-lang-link');
        header3LangLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const isEnglish = link.textContent.trim().toUpperCase().includes('ENG') || link.textContent.trim().toUpperCase().includes('ING');
                const lang = isEnglish ? 'en' : 'es';
                this.setLanguage(lang);
            });
        });
    }

    initMobileSwitchers() {
        const mobileLangLinks = document.querySelectorAll('.mobile-lang-link');
        mobileLangLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const isEnglish = link.textContent.trim().toUpperCase().includes('ENG') || link.textContent.trim().toUpperCase().includes('ING');
                const lang = isEnglish ? 'en' : 'es';
                this.setLanguage(lang);
            });
        });
    }

    updateActiveLanguage() {
        document.querySelectorAll('.inicio-lang-link, .header3-lang-link, .mobile-lang-link').forEach(link => {
            link.classList.remove('active');
            
            const text = link.textContent.trim().toUpperCase();
            if (this.currentLanguage === 'en' && (
                text.includes('ENG') || 
                text.includes('ING') || 
                text.includes('ENGLISH')
            )) {
                link.classList.add('active');
            } else if (this.currentLanguage === 'es' && (
                text.includes('ESP') || 
                text.includes('SPA') || 
                text.includes('ESPAÑOL') || 
                text.includes('SPANISH')
            )) {
                link.classList.add('active');
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (!window.languageSwitcher) {
        window.languageSwitcher = new LanguageSwitcher();
    }
});

}