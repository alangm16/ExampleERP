axios.defaults.headers.common['token'] = global_token;

var vue_contacto = new Vue(
{
    el: '#vue-content',
    data:
    {
        currentLanguage: 'es',
        translations: window.translations || {}
    },
    computed:
    {
        t()
        {
            return this.translations[this.currentLanguage] || this.translations.es || {};
        }
    },
    watch:
    {
        currentLanguage(newLang, oldLang)
        {
            if(newLang !== oldLang)
            {
                this.$nextTick(() =>
                {
                    this.updateTranslations();
                });
            }
        }
    },
    mounted()
    {
        this.currentLanguage = this.getCurrentLanguage();
        window.addEventListener('languageChanged', (event) =>
        {
            this.currentLanguage = event.detail.language;
        });
        this.updateTranslations();
    },
    methods:
    {
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return (stored && ['es','en'].includes(stored)) ? stored : 'es';
        },
        updateTranslations()
        {
            document.querySelectorAll('[data-translate]').forEach(element =>
            {
                const key = element.getAttribute('data-translate');
                const translation = this.getTranslation(key);
                if(translation)
                {
                    element.textContent = translation;
                }
            });
        },
        getTranslation(key)
        {
            const keys = key.split('.');
            let translation = this.translations[this.currentLanguage];
            
            for(const k of keys)
            {
                if(translation && translation[k])
                {
                    translation = translation[k];
                }
                else
                {
                    return null;
                }
            }
            
            return translation;
        },
        copyEmail(email)
        {
            if(navigator.clipboard && window.isSecureContext)
            {
                navigator.clipboard.writeText(email).then(() =>
                {
                    this.showNotification('Email copiado al portapapeles', 'success');
                }).catch(() =>
                {
                    this.fallbackCopyTextToClipboard(email);
                });
            }
            else
            {
                this.fallbackCopyTextToClipboard(email);
            }
        },
        fallbackCopyTextToClipboard(text)
        {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try
            {
                const successful = document.execCommand('copy');
                if(successful)
                {
                    this.showNotification('Email copiado al portapapeles', 'success');
                }
                else
                {
                    this.showNotification('No se pudo copiar el email', 'error');
                }
            }
            catch(err)
            {
                this.showNotification('No se pudo copiar el email', 'error');
            }
            
            document.body.removeChild(textArea);
        },
        callNumber(phoneNumber)
        {
            window.location.href = `tel:${phoneNumber}`;
        },
        showNotification(message, type)
        {
            if(typeof Swal !== 'undefined')
            {
                Swal.fire({
                    title: message,
                    icon: type === 'success' ? 'success' : 'error',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
            else if(typeof toastr !== 'undefined')
            {
                if(type === 'success')
                {
                    toastr.success(message);
                }
                else
                {
                    toastr.error(message);
                }
            }
            else
            {
                alert(message);
            }
        }
    }
});