
let appauditorias = new Vue({
    el: '#appauditorias',
    data: {
        heroVisible: false,
        servAudVisible: false,
        enfoquesVisible: false,
        tabladifVisible: false,
        mobileMenuOpen: false,

        serviciosAud: [
                        {
                            title: "Auditorías de diagnóstico",
                            description: "Evaluamos el estado actual de su sistema para identificar brechas respecto a los requisitos de la norma aplicable y establecer un plan de acción.",
                            items: [
                                "Evaluación completa del sistema",
                                "Identificación de brechas y no conformidades",
                                "Plan de acción para la implementación",
                                "Ideal antes de implementas un sistema"
                            ]
                        },
                        {
                            title: "Auditorías internas",
                            description: "Realizamos auditorías internas para verificar el cumplimiento continuo de su sistema de gestión con los requisitos normativos y sus propios procedimientos.",
                            items: [
                                "Verificación del cumplimiento normativo",
                                "Evaluación de la eficacia del sistema",
                                "Detección de oportunidades de mejora",
                                "Preparación para auditorías de acreditación"
                            ]
                        }                        
                 ]
    },
    mounted() {
        this.setupScrollAnimations();
        this.heroVisible = true;
        this.servAudVisible = true;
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
                                this.servAudVisible = true;
                                break;
                            case 2:
                                this.tabladifVisible = true;
                                break;
                            case 3:
                                this.enfoquesVisible = true;
                                break;
                            case 4:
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
