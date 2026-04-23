let appnosotros = new Vue({
    el: '#appnosotros',
    data: {
        mobileMenuOpen: false,
        heroVisible: false,
        section1Visible: false,
        section2Visible: false,
        section3Visible: false,
        achievementsVisible: false,
        animatedCounters: [0, 0, 0],

        milestones: [
                {
                    title: "Formación académica",
                    description: "Ingeniería en Sistemas de Calidad y Postgrado en Sistemas de Gestión."
                },
                {
                    title: "Experiencia en la industria",
                    description: "26 años trabajando en laboratorios de ensayo y calibración."
                },
                {
                    title: "Consultora internacional",
                    description: "Ha participado en proyectos de implementación de sistemas de gestión en varios países de Latinoamérica."
                },
                {
                    title: "Fundación de CALER",
                    description: "Establecimiento de CALER Consultoría en 2011 como respuesta a la necesidad de servicios especializados de consultoría."
                }
            ],
            values: [
                {
                    icon: "🎯",
                    title: "Excelencia",
                    description: "Buscamos la más alta calidad en todos nuestros servicios y actividades."
                },
                {
                    icon: "🛡️",
                    title: "Compromiso",
                    description: "Buscamos constantemente nuevas formas de mejorar y evolucionar nuestros servicios."
                },
                {
                    icon: "🤝",
                    title: "Integridad",
                    description: "Actuamos con transparencia y honestidad en todas nuestras relaciones comerciales."
                },
                 {
                    icon: "🚀",
                    title: "Innovación",
                    description: "Nos comprometemos a entregar la más alta calidad en cada proyecto que realizamos."
                },
                {
                    icon: "💼",
                    title: "Profesionalismo",
                    description: "Buscamos constantemente nuevas formas de mejorar y evolucionar nuestros servicios."
                },
                {
                    icon:  "🔁",
                    title: "Mejora continua",
                    description: "Actuamos con transparencia y honestidad en todas nuestras relaciones comerciales."
                }
            ],
            statistics: [
                {
                    number: 200,
                    suffix: "+",
                    title: "Laboratorios y organizaciones asesoradas"
                    
                },
                {
                    number: 98,
                    suffix: "%",
                    title: "Tasa de éxito en acreditaciones"
                },
                {
                    number: 5000,
                    suffix: "+",
                    title: "Profesionales capacitados"
                }
            ],
            accreditations: [
                        {
                            title: "Acreditaciones ISO/IEC 17025",
                            items: [
                                "Más de 100 laboratorios de ensayo y calibración acreditados",
                                "Especialización en laboratorios de química analítica, microbiología y metrología",
                                "Acreditaciones ante organismos nacionales e internacionales"
                            ]
                        },
                        {
                            title: "Acreditaciones ISO 15189",
                            items: [
                                "Más de 50 laboratorios clínicos acreditados",
                                "Especialización en laboratorios de análisis clínicos, patología y bancos de sangre",
                                "Acreditaciones en múltiples países de Latinoamérica"
                            ]
                        },
                        {
                            title: "Certificaciones ISO 9001",
                            items: [
                                "Más de 70 organizaciones certificadas",
                                "Implementación en diversos sectores: salud, manufactura, servicios",
                                "Transición exitosa a las nuevas versiones de la norma"
                            ]
                        },
                        {
                            title: "Otras normas y estándares",
                            items: [
                                "ISO 14001 - Sistemas de Gestión Ambiental",
                                "ISO 45001 - Sistemas de Gestión de Salud y Seguridad en el Trabajo",
                                "ISO/IEC 17020 - Organismos de Inspección"
                            ]
                        }
                    ]
    },
    mounted() {
        this.setupScrollAnimations();
        this.animateCounters();
        this.heroVisible = true;
    },
    methods: {
        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
        },
        scrollToContent() {
            const firstSection = document.querySelector('section:nth-of-type(2)');
            if (firstSection) {
                const y = firstSection.getBoundingClientRect().top + window.scrollY;
                window.scrollTo({
                    top: y - 80, // Ajusta 80 según el tamaño del header
                    behavior: 'smooth'
                });
            }
        },
        setupScrollAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const sectionIndex = Array.from(document.querySelectorAll('section')).indexOf(entry.target);

                        switch (sectionIndex) {
                            case 1:
                                this.section1Visible = true;
                                break;
                            case 2:
                                this.section2Visible = true;
                                break;
                            case 3:
                                this.section3Visible = true;
                                break;
                            case 4:
                                this.achievementsVisible = true;
                                this.animateCounters();
                                break;
                        }
                    }
                });
            }, { threshold: 0.3 });

            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });
        },
        animateCounters() {
            this.statistics.forEach((stat, index) => {
                let current = 0;
                const target = stat.number;
                const increment = target / 50;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        Vue.set(this.animatedCounters, index, target);
                        clearInterval(timer);
                    } else {
                        Vue.set(this.animatedCounters, index, Math.floor(current));
                    }
                }, 40);
            });
        }
    }
    });

