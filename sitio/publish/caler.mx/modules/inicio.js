
let apphomepage = new Vue({
    el: '#caler-homepage',
    data: {
        mobileMenuOpen: false,
                    heroVisible: false,
                    servicesVisible: false,
                    whyUsVisible: false,
                    clientsVisible: false,
                    ctaVisible: false,
                    services: [
                        {
                            title: "Consultoría en sistemas de gestión",
                            description: "Implantación de sistemas de gestión basados en las normas ISO/IEC 17025, ISO 15189, ISO 9001 y otras."
                        },
                        {
                            title: "Capacitación",
                            description: "Programas de capacitación presenciales y en línea sobre normativas y sistemas de gestión."
                        },
                        {
                            title: "Proyectos integrales",
                            description: "Desarrollo de proyectos personalizados para sistemas de gestión, documentación y validación de métodos."
                        }
                    ],
                    benefits: [
                        "Más de 25 años de experiencia en sistemas de gestión",
                        "Especialistas en acreditación de laboratorios",
                        "Consultores con amplia formación y experiencia práctica",
                        "Soluciones personalizadas para cada cliente",
                        "Acompañamiento durante todo el proceso",
                        "Enfoque práctico y orientado a resultados"
                    ],
                    clients: [
                        { initial: "L", name: "Lab Farma", type: "Laboratorio Farmacéutico" },
                        { initial: "L", name: "LabCal", type: "Laboratorio de Calibración" },
                        { initial: "B", name: "Biotec", type: "Laboratorio Clínico" },
                        { initial: "F", name: "ForensicLab", type: "Laboratorio Forense" }
                    ]
    },
    mounted() {
        this.setupScrollAnimations();
        this.heroVisible = true;
    },
    methods: {
                toggleMobileMenu() {
                    this.mobileMenuOpen = !this.mobileMenuOpen;
                },
                scrollToServices() {
                    document.getElementById('servicios').scrollIntoView({ behavior: 'smooth' });
                },
                scrollToContact() {
                    document.getElementById('contacto').scrollIntoView({ behavior: 'smooth' });
                },
                setupScrollAnimations() {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const sectionId = entry.target.id;
                                
                                switch(sectionId) {
                                    case 'servicios':
                                        this.servicesVisible = true;
                                        break;
                                    default:
                                        const sectionIndex = Array.from(document.querySelectorAll('section')).indexOf(entry.target);
                                        switch(sectionIndex) {
                                            case 2:
                                                this.whyUsVisible = true;
                                                break;
                                            case 3:
                                                this.clientsVisible = true;
                                                break;
                                            case 4:
                                                this.ctaVisible = true;
                                                break;
                                        }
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

