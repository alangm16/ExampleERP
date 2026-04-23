
let appasesorias = new Vue({
    el: '#appasesorias',
    data: {
        heroVisible: false,
        acreditacionesVisible: false,
        cardsVisible: false,
        mobileMenuOpen: false,

        asesoriastype: [
                        {
                            icono: 'fas fa-building',
                            title: "Diagnóstico inicial",
                            description: "Evaluamos sus situación actual para identificar brechas y oportunidades de mejora respecto a los requisitos de la norma aplicable."
                        },
                        {
                            icono: 'fas fa-video',
                            title: "Desarrollo de documentación",
                            description: "Elaboramos la documentación necesaria para su sistema de gestión, adaptada a sus procesos y necesidades específicas."
                        },
                        {
                            icono: 'fas fa-calendar-day',
                            title: "Implementación del sistema",
                            description: "Le acompañamos en la puesta en marcha de su sistema de gestión, asegurando su correcta aplicación en todos los niveles."
                        },
                         {
                            icono: 'fas fa-building',
                            title: "Preparación para acreditación",
                            description: "Preparamos a su organización para enfrentar con éxito el proceso de evaluación por parte del organismo acreditador."
                        },
                        {
                            icono: 'fas fa-video',
                            title: "Validación de métodos",
                            description: "Asesoramos en el diseño e implementación de validaciones de métodos analíticos para asegurar resultados confiables."
                        },
                        {
                            icono: 'fas fa-calendar-day',
                            title: "Mejora continua",
                            description: "Implementamos herramientas y metodologías para la mejora continua de sus procesos y sistema de gestión."
                        }
                    ],
        acreditaciones: [
                        {
                            title: "ISO/IEC 17025:2017",
                            description: "Requisitos generales para la competencia de los laboratorios de ensayo y calibración.",
                            items: [
                                "Laboratorios de ensayo",
                                "Laboratorios de calibración",
                                "Laboratorios forenses"
                            ]
                        },
                        {
                            title: "ISO 15189:2012",
                            description: "Requisitos particulares para la calidad y la competencia de los laboratoris clínicos.",
                            items: [
                                "Laboratorios clínicos",
                                "Bancos de sangre",
                                "Laboratorios de patología"
                            ]
                        },
                        {
                            title: "ISO 9001:2015",
                            description: "Sistemas de gestión de la calidad - Requisitos para cualquier organización.",
                            items: [
                                "Empresas de cualquier tamaño",
                                "Organizaciones públicas y privadas",
                                "Todos los sectores industriales"
                            ]
                        }                        
                 ],
    },
    mounted() {
        this.setupScrollAnimations();
        this.heroVisible = true;
        this.acreditacionesVisible = true;
    },
    methods: {
        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
        },
        setupScrollAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const sectionIndex = Array.from(document.querySelectorAll('section')).indexOf(entry.target);
                        switch (sectionIndex) {
                            case 1:
                                this.cardsVisible = true;
                                break;
                            case 2:
                                this.acreditacionesVisible = true;
                                break;
                            case 3:
                                this.ctaVisible = true;
                                break;
                        }
                    }
                });
            }, { threshold: 0.3 });

            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });
        }
    }
});
