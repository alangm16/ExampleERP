Vue.component('animated-tags',
{
    props:
    {
        tags:
        {
            type: Array,
            required: true
        },
        itemIndex:
        {
            type: Number,
            required: true
        },
        containerWidth:
        {
            type: Number,
            default: 300
        }
    },
    template: `
        <div class="animated-tags-container" ref="tagsContainer">
            <div
                v-for="(tagGroup, groupIndex) in processedTags"
                :key="'group-' + groupIndex"
                class="tag-group-column"
                :data-pattern="tagGroup.pattern"
                :style="getGroupStyle(tagGroup)"
                :ref="'tagGroup' + groupIndex">
                <div
                    v-for="(line, lineIndex) in tagGroup.lines"
                    :key="'line-' + lineIndex"
                    class="animated-tag"
                    :class="{
                        'tag-visible': tagVisibility[groupIndex]?.[lineIndex]?.visible,
                        'tag-exiting': tagVisibility[groupIndex]?.[lineIndex]?.exiting
                    }"
                    @click="$emit('tag-click', { line, tagGroup, lineIndex })"
                    :ref="'tag-' + groupIndex + '-' + lineIndex">
                    {{ line }}
                </div>
            </div>
        </div>
    `,
    data()
    {
        return {
            observer: null,
            lineWidths: new Map(),
            tagVisibility: [],
            enterTimeouts: [],
            exitTimeouts: [],
            displayTimer: null,
            totalLineWidths: new Map(),
            compactMode: false,
            marginLeft: 20,
            marginRight: 20,
            marginTop: 20,
            marginBottom: 20
        };
    },

    computed:
    {
        filteredTags()
        {
            return this.tags.filter(tag => tag.itemIndex === this.itemIndex);
        },

        currentLanguage()
        {
            if(this.$parent && this.$parent.currentLanguage)
            {
                return this.$parent.currentLanguage;
            }
            const urlParams = new URLSearchParams(window.location.search);
            const langFromUrl = urlParams.get('lang');
            if(langFromUrl && ['es', 'en'].includes(langFromUrl))
            {
                return langFromUrl;
            }
            return localStorage.getItem('selectedLanguage') || 'es';
        },

        processedTags()
        {
            return this.filteredTags.map(tag => {
                const words = Array.isArray(tag.words) ?
                    tag.words :
                    (tag.words[this.currentLanguage] || tag.words.es || tag.words.en || []);

                const lines = this.createLinesByWidth(words);

                return {
                    ...tag,
                    words: words,
                    lines: lines,
                    pattern: tag.pattern || 'default'
                };
            });
        }
    },

    mounted()
    {
        this.initializeVisibility();
        this.setupIntersectionObserver();
        this.$nextTick(() =>
        {
            setTimeout(() =>
            {
                this.calculateLineWidths();
                this.checkCompactMode();
            }, 100);
        });
    },

    beforeDestroy()
    {
        this.clearAllTimeouts();
        if(this.observer) this.observer.disconnect();
    },

    methods:
    {
        createLinesByWidth(words)
        {
            return words;
        },

        initializeVisibility()
        {
            this.tagVisibility = this.processedTags.map(group =>
                group.lines.map(() => ({
                    visible: false,
                    exiting: false
                }))
            );
        },

        clearAllTimeouts()
        {
            this.enterTimeouts.forEach(clearTimeout);
            this.exitTimeouts.forEach(clearTimeout);
            if(this.displayTimer) clearTimeout(this.displayTimer);
            this.enterTimeouts = [];
            this.exitTimeouts = [];
        },

        setupIntersectionObserver()
        {
            const image_element = this.$el.parentElement.querySelector('img');
            if(image_element)
            {
                this.observer = new IntersectionObserver((entries) =>
                {
                    entries.forEach(entry =>
                    {
                        if(entry.isIntersecting && entry.intersectionRatio > 0.3)
                        {
                            this.waitForLoaderComplete();
                        }
                    });
                },
                {
                    threshold: 0.3,
                    rootMargin: '50px'
                });
                this.observer.observe(image_element);
            }
        },

        waitForLoaderComplete()
        {
            const loader = document.getElementById("page-loader");
            if(!loader || loader.classList.contains("hidden"))
            {
                // El loader ya terminó, esperar un poco más para asegurar carga completa
                setTimeout(() => this.animateTagsIn(), 200);
                return;
            }

            // Esperar al evento loaderComplete del footer
            document.addEventListener('loaderComplete', () =>
            {
                // Esperar a que el sitio esté completamente cargado
                setTimeout(() => this.animateTagsIn(), 200);
            },
            {
                once: true
            });
        },

        animateTagsIn()
        {
            this.clearAllTimeouts();
            this.initializeVisibility();

            this.processedTags.forEach((tagGroup, groupIndex) =>
            {
                tagGroup.lines.forEach((line, lineIndex) =>
                {
                    this.enterTimeouts.push(setTimeout(() =>
                    {
                        this.$set(this.tagVisibility[groupIndex], lineIndex,
                        {
                            visible: true,
                            exiting: false
                        });
                    }, 0));
                });
            });

            const totalDuration = 3500;
            this.displayTimer = setTimeout(() => this.animateTagsOut(), totalDuration);
        },

        animateTagsOut()
        {
            this.processedTags.forEach((tagGroup, groupIndex) =>
            {
                tagGroup.lines.forEach((line, lineIndex) =>
                {
                    this.exitTimeouts.push(setTimeout(() =>
                    {
                        this.$set(this.tagVisibility[groupIndex], lineIndex,
                        {
                            visible: false,
                            exiting: true
                        });
                    }, 0));
                });
            });

            setTimeout(() =>
            {
                this.processedTags.forEach((tagGroup, groupIndex) =>
                {
                    tagGroup.lines.forEach((line, lineIndex) =>
                    {
                        this.$set(this.tagVisibility[groupIndex], lineIndex,
                        {
                            visible: false,
                            exiting: false
                        });
                    });
                });
            }, 400);
        },

        calculateLineWidths()
        {
            this.processedTags.forEach((tagGroup, groupIndex) =>
            {
                tagGroup.lines.forEach((line, lineIndex) =>
                {
                    const key = `${groupIndex}-${lineIndex}`;
                    const temp = document.createElement('span');
                    temp.className = 'temp-measure';
                    temp.textContent = line;
                    temp.style.cssText = `
                        display: inline-block;
                        font-size: 13px;
                        font-weight: 600;
                        padding: 4px 8px;
                        visibility: hidden;
                        position: absolute;
                    `;
                    document.body.appendChild(temp);
                    this.lineWidths.set(key, temp.offsetWidth);
                    document.body.removeChild(temp);
                });
            });
        },

        checkCompactMode()
        {
            this.processedTags.forEach((tagGroup, groupIndex) =>
            {
                let totalWidth = 0;
                tagGroup.lines.forEach((line, lineIndex) =>
                {
                    const key = `${groupIndex}-${lineIndex}`;
                    totalWidth = Math.max(totalWidth, this.lineWidths.get(key) || 0);
                });

                if(totalWidth > this.containerWidth - (this.marginLeft + this.marginRight))
                {
                    this.compactMode = true;
                    const scaleFactor = (this.containerWidth - (this.marginLeft + this.marginRight)) / totalWidth;
                    const groupEl = this.$refs[`tagGroup${groupIndex}`]?.[0];
                    if(groupEl)
                    {
                        groupEl.style.transform = `scale(${scaleFactor})`;
                        groupEl.style.transformOrigin = 'left center';
                    }
                }
            });
        },

        getGroupStyle(tagGroup)
        {
            const groupIndex = this.processedTags.findIndex(group => group === tagGroup);
            const maxLineWidth = Math.max(...tagGroup.lines.map((line, lineIndex) => 
                this.lineWidths.get(`${groupIndex}-${lineIndex}`) || 0
            ));

            // Obtener el tamaño del contenedor real
            const container = this.$refs.tagsContainer;
            const containerWidth = container ? container.offsetWidth : this.containerWidth;
            const containerHeight = container ? container.offsetHeight : 400;

            // Ajustar posiciones basadas en porcentajes
            let leftPercent = (parseInt(tagGroup.position.left) / 300) * 100;
            let topPercent = (parseInt(tagGroup.position.top) / 400) * 100;

            // Limitar para que no se salga
            leftPercent = Math.min(leftPercent, 70);
            topPercent = Math.min(topPercent, 80);

            return {
                position: 'absolute',
                top: `${topPercent}%`,
                left: `${leftPercent}%`,
                '--top-pos': `${topPercent}%`,
                '--left-pos': `${leftPercent}%`,
                zIndex: 10,
                transform: 'none',
                maxWidth: `${Math.min(maxLineWidth, containerWidth * 0.9)}px`,
                overflow: 'visible'
            };
        },

        getPatternGap(pattern) {
            const gaps = {
                'diagonal': '5px',
                'triangular': '8px',
                'v-pattern': '10px',
                'stairs': '5px',
                'zigzag': '8px',
                'circular': '12px',
                default: '3px'
            };
            return gaps[pattern] || gaps.default;
        },

        getPatternAlignment(pattern) {
            const alignments = {
                'triangular': 'flex-end',
                'l-inverted': 'flex-start',
                'zigzag': 'center',
                'circular': 'center',
                default: 'flex-start'
            };
            return alignments[pattern] || alignments.default;
        },

        reappear()
        {
            this.clearAllTimeouts();
            this.initializeVisibility();

            setTimeout(() => {
                this.animateTagsIn();
            }, 100);
        }
    }
});