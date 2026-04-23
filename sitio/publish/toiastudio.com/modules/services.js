axios.defaults.headers.common['token'] = global_token;

var vue_services = new Vue(
{
    el: '#vue-app',
    data:
    {
        currentLanguage: 'es',
        translations: window.translations ||
        {}
    },
    computed:
    {
        t()
        {
            return this.translations[this.currentLanguage] || this.translations.es ||
            {};
        }
    },

    watch:
    {
        // Observar cambios de idioma
        currentLanguage(newLang, oldLang)
        {
            if(newLang !== oldLang)
            {
                this.$forceUpdate();
            }
        }
    },

    mounted() {
        this.currentLanguage = this.getCurrentLanguage();
        // Escuchar cambios de idioma desde el switch
        window.addEventListener('languageChanged', (event) => {
            this.currentLanguage = event.detail.language;
        });

    },

    beforeDestroy()
    {
        // Limpiar listener de idioma
        window.removeEventListener('languageChanged', this.handleLanguageChange);
    },

    methods:
    {
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return (stored && ['es','en'].includes(stored)) ? stored : 'es';
        },
        // Método para cambiar idioma (por si necesitas llamarlo desde Vue)
        changeLanguage(newLang)
        {
            if(['es', 'en'].includes(newLang) && newLang !== this.currentLanguage)
            {
                this.currentLanguage = newLang;
                localStorage.setItem('selectedLanguage', newLang);
                // Emitir evento para actualizar otros componentes
                const event = new CustomEvent('languageChanged',
                {
                    detail:
                    {
                        language: newLang
                    }
                });
                window.dispatchEvent(event);
            }
        }
    }
});
