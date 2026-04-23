axios.defaults.headers.common['token'] = global_token;

var vue_inicio = new Vue(
{
    el: '#vue-app',
    data:
    {
        currentLanguage: 'es',
        translations: window.translations ||
        {},
        portfolioTags: [
            {
                itemIndex: 0,
                words: {
                    es: ['Gringos Are Welcome'],
                    en: ['Gringos Are Welcome']
                },
                position: { top: '200px', left: '100px' },
                pattern: 'default',
                isVisible: true,
                targetImage: null
            },

            {
                itemIndex: 1,
                words: {
                    es: ['El chiste es caer gordo'],
                    en: ['The point is to be likeable']
                },
                position: { top: '280px', left: '140px' },
                pattern: 'diagonal',
                isVisible: true,
                targetImage: null
            },

            {
                itemIndex: 2,
                words: {
                    es: ['Do you even lift?'],
                    en: ['Do you even lift?']
                },
                position: { top: '200px', left: '130px' },
                pattern: 'diagonal',
                isVisible: true,
                targetImage: null
            },

            {
                itemIndex: 3,
                words: {
                    es: ['New York no conoce CDMX'],
                    en: ['New York doesn\'t know CDMX']
                },
                position: { top: '70px', left: '90px' },
                pattern: 'zigzag',
                isVisible: true,
                targetImage: null
            }
        ],
        tagInterval: null,
        imageCount: 4
    },
    computed:
    {
        t()
        {
            return this.translations[this.currentLanguage] || this.translations.es ||
            {};
        },

        currentLanguageTags()
        {
            return this.portfolioTags.map(tag => (
            {
                ...tag,
                words: tag.words[this.currentLanguage] || tag.words.es || tag.words
            }));
        }
    },

    watch:
    {
        currentLanguage(newLang, oldLang)
        {
            if(newLang !== oldLang)
            {
                this.stopTagRotation();
                this.$nextTick(() =>
                {
                    this.startTagRotation();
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
        this.startTagRotation();
    },

    beforeDestroy()
    {
        this.stopTagRotation();
        window.removeEventListener('languageChanged', this.handleLanguageChange);
    },

    methods:
    {
        getCurrentLanguage()
        {
            const stored = localStorage.getItem('selectedLanguage');
            return (stored && ['es','en'].includes(stored)) ? stored : 'es';
        },

        getRandomIndex(max)
        {
            return Math.floor(Math.random() * max);
        },

        showRandomTag()
        {
            this.hideAllTags();
            const tagIndex = this.getRandomIndex(this.portfolioTags.length);
            const imageIndex = this.getRandomIndex(this.imageCount);
            this.portfolioTags[tagIndex].isVisible = true;
            this.portfolioTags[tagIndex].targetImage = imageIndex;
            this.$nextTick(() =>
            {
                const tagComponent = this.$refs[`animatedTags${tagIndex}`];
                if(tagComponent && tagComponent[0])
                {
                    tagComponent[0].reappear();
                }
                else if(tagComponent && tagComponent.reappear)
                {
                    tagComponent.reappear();
                }
            });
            return {
                tagIndex,
                imageIndex
            };
        },

        handleTagClick(data)
        {
            console.log('Tag clicked:', data);
        },

        hideAllTags()
        {
            this.portfolioTags.forEach(tag =>
            {
                tag.isVisible = false;
                tag.targetImage = null;
            });
        },

        startTagRotation()
        {
            // Esperar a que el sitio esté completamente cargado
            setTimeout(() => {
                this.showRandomTag();
                
                this.tagInterval = setInterval(() =>
                {
                    this.showRandomTag();
                }, 10500);
            }, 200);
        },

        stopTagRotation()
        {
            if(this.tagInterval)
            {
                clearInterval(this.tagInterval);
                this.tagInterval = null;
            }
            this.hideAllTags();
        },

        showTags(imageIndex)
        {
            this.portfolioTags.forEach(tag =>
            {
                if(tag.targetImage === imageIndex)
                {
                    tag.isVisible = true;
                }
            });
        },

        hideTags()
        {},
        changeLanguage(newLang)
        {
            if(['es', 'en'].includes(newLang) && newLang !== this.currentLanguage)
            {
                this.currentLanguage = newLang;
                localStorage.setItem('selectedLanguage', newLang);
                const event = new CustomEvent('languageChanged',
                {
                    detail:
                    {
                        language: newLang
                    }
                });
                window.dispatchEvent(event);
            }
        },

        getTagWords(tag)
        {
            return tag.words[this.currentLanguage] || tag.words.es || tag.words;
        },

        goToProjects()
        {
            window.location.href = './proyectos';
        }
    }
});