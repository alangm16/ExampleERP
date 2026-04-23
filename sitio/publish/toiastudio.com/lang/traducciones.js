// NO hacer cargar duplicada.
if(!window.translations) {

const translations = {
    es: {
        intro_text: "Ofrecemos servicios de consultoría creativa y diseño de branding\ncon un enfoque contemporáneo. TOIA es una lente a través de la cual creamos para y con arte, diseño\ny cultura. Convertimos ideas abstractas en conceptos tangibles con lenguajes visuales únicos.\nContamos historias auténticas que evocan conexión, emoción y significado.",
        portfolio_items: {
            item_1: "Garambullo 2025 SMA",
            item_2: "Simon Hamui 2025 Los Angeles, Cal.",
            item_3: "Esant 2025, MTY",
            item_4: "Carmín 2025 CDMX",
        },
        navigation: {
            home: "INICIO",
            projects: "PROYECTOS", 
            services: "SERVICIOS",
            journal: "DIARIO",
            contact: "CONTACTO"
        },
        language_switcher: {
            short_english: "ING",
            short_spanish: "ESP",
            full_english: "INGLÉS",
            full_spanish: "ESPAÑOL"
        },
        services: {
            title: "SERVICIOS",
            services_list: {
                branding: "1. Estrategia de Marca",
                consultancy: "2. Identidad Visual",
                illustration: "3. Narrativa & Comunicación",
                editorial: "4. Experiencia Digital",
                packaging: "5. Producción Audiovisual",
                website: "6. Diseño de Espacios y Experiencias"
            },
            services_items: {
                branding: [
                "Definición de ser e identidad",
                "Arquetipos de marca",
                "Audiencias y segmentaciones",
                "Posicionamiento estratégico",
                "Creación de nombre",
                "Narrativa de marca",
                "Manual de marca y guías"
                ],
                consultancy: [
                "Logotipo",
                "Isotipo",
                "Colorimetría",
                "Íconos & auxiliares",
                "Ilustraciones",
                "Animaciones",
                "Dirección de arte",
                "Aplicaciones de identidad"
                ],
                illustration: [
                "Narrativa de marca",
                "Redacción creativa",
                "Mensajes clave y lemas",
                "Narrativa emocional y aspiracional",
                "Guías de comunicación"
                ],
                editorial: [
                "Diseño y desarrollo web",
                "Creación de contenido digital",
                "Redes sociales",
                "Correo electrónico de marketing",
                "Publicidad / Campañas"
                ],
                packaging: [
                "Fotografía de producto / estilo de vida",
                "Video de marca",
                "Gráficos en movimiento y animación 2D/3D",
                "Dirección creativa"
                ],
                website: [
                "Interiorismo comercial",
                "Interiorismo residencial",
                "Escenografía y comercialización visual",
                "Diseño de eventos y activaciones",
                "Experiencias inmersivas y sensoriales",
                "Diseño de instalaciones"
                ]
            },
        about_title: "ACERCA DE NOSOTROS",
        about_text: "2016, Ciudad de México. Trabajamos para clientes de todo el mundo.\nNuestra pasión por el diseño, el arte, la moda, la gastronomía y la cultura, se refleja en los clientes\ny tipo de trabajo que hacemos.Creando siempre con una visión contemporánea y emocional.\n A través de un proceso meticuloso de estudio del diseño, lenguaje e investigación pero con un resultado que siempre nos parezca lúdico.\n Con este método envisionamos universos de marca, campañas, libros, objetos e imágenes\n  que logran traducir los sueños de nuestros clientes en algo que recordar.\n Buscamos enviar mensajes al mundo que de manera auténtica buscan cambiar los impactos del día a día de la gente\n a través del placer de ver eso que es sutilmente único y emocionalmente presente.",
        about_text_m: "2016, Ciudad de México.\n \nTrabajamos para clientes de todo el mundo.\nNuestra pasión por el diseño, el arte, la moda, la gastronomía y la cultura,\n se refleja en los clientes y tipo de trabajo que hacemos.\nCreando siempre con una visión contemporánea y emocional.\n A través de un proceso meticuloso de estudio del diseño,\n lenguaje e investigación pero con un resultado que siempre nos parezca lúdico.\n Con este método envisionamos universos de marca, campañas, libros, objetos e imágenes\n  que logran traducir los sueños de nuestros clientes en algo que recordar.\n \nBuscamos enviar mensajes al mundo que de manera auténtica\n buscan cambiar los impactos del día a día de la gente\n a través del placer de ver eso que es sutilmente único y emocionalmente presente.",
        approach_title: "NUESTRO ENFOQUE",
        approach_text: "Nuestro método está basado en la investigación, es intuitivo y estéticamente estimulante. Creamos marcas, campañas e\n identidades a través de un storytelling coherente y estratégico. Al final del día, nuestra intención es traer experiencias con\n significado a este mundo, asegurándonos que el contenido tenga esa carga emocional para lograr mover y generar\n sensaciones que se distinguen en la cotidianidad.",
        approach_text_m: "Nuestro método está basado en la investigación,\n es intuitivo y estéticamente estimulante.\n \nCreamos marcas, campañas e identidades a través de un storytelling coherente y estratégico.\n Al final del día, nuestra intención es traer experiencias con significado a este mundo,\n asegurándonos que el contenido tenga esa carga emocional para lograr mover\n y generar sensaciones que se distinguen en la cotidianidad."
        },
        contact: {
            title: "CONTACTO",
            founders: {
                victoria: {
                    name: "VICTORIA ZEPEDA",
                    role: "Fundadora & Directora Creativa"
                },
                eduardo: {
                    name: "EDUARDO ALVA", 
                    role: "Fundador & Director Creativo"
                }
            },
            social: {
                instagram: "Instagram"
            }
        }
    },
    en: {
        intro_text: "We offer creative consultancy and branding design services. Inspired by disrupting\nemotionally with a witty and contemporary approach, TOIA is a lens through which we create for and with art,design,\nculture, fashion and gastronomy. By landing abstract ideas into tangible concepts with unique visual\nlanguages, we tell authentic stories that evoke connection, emotion and meaning.",
        portfolio_items: {
            item_1: "Garambullo 2025 SMA",
            item_2: "Simon Hamui 2025 Los Angeles, Cal.",
            item_3: "Esant 2025, MTY",
            item_4: "Carmín 2025 CDMX"
        },
        navigation: {
            home: "HOME",
            projects: "PROJECTS",
            services: "SERVICES",
            journal: "JOURNAL",
            contact: "CONTACT"
        },
        language_switcher: {
            short_english: "ENG",
            short_spanish: "SPA",
            full_english: "ENGLISH",
            full_spanish: "SPANISH"
        },
        services: {
            title: "SERVICES",
            services_list: {
                branding: "1. Brand Strategy",
                consultancy: "2. Visual Identity",
                illustration: "3. Narrative & Communication",
                editorial: "4. Digital Experience",
                packaging: "5. Audiovisual Production",
                website: "6. Spatial & Experience Design"
            },
            services_items: {
                branding: [
                    "Definition of being and identity",
                    "Brand archetypes",
                    "Audiences and segmentations",
                    "Strategic positioning",
                    "Naming",
                    "Brand storytelling",
                    "Brand manual & guidelines"
                ],
                consultancy: [
                    "Logo",
                    "Isotype",
                    "Color palette",
                    "Icons & graphic elements",
                    "Illustrations",
                    "Animations",
                    "Art direction",
                    "Identity applications"
                ],
                illustration: [
                    "Brand storytelling",
                    "Creative writing",
                    "Key messages & slogans",
                    "Emotional and aspirational narrative",
                    "Communication guidelines"
                ],
                editorial: [
                    "Web design and development",
                    "Digital content creation",
                    "Social media",
                    "Email marketing",
                    "Advertising / Campaigns"
                ],
                packaging: [
                    "Product / lifestyle photography",
                    "Brand video",
                    "Motion graphics & 2D/3D animation",
                    "Creative direction"
                ],
                website: [
                    "Commercial interior design",
                    "Residential interior design",
                    "Scenography & visual merchandising",
                    "Event and activation design",
                    "Immersive and sensory experiences",
                    "Installation design"
                ]
            },
            about_title: "ABOUT US",
            about_text: "2016, Mexico City. We work with clients from all around the world.\nOur passion for design, art, fashion, gastronomy, and culture is reflected in the clients\nand in the type of work we do. Always creating with a contemporary and emotional vision.\nThrough a meticulous process of studying design, language, and research, but with results that always feel playful.\nWith this method we envision brand universes, campaigns, books, objects, and images\nthat translate our clients’ dreams into something to remember.\nWe aim to send messages to the world that authentically seek to change the everyday impacts of people\nthrough the pleasure of seeing what is subtly unique and emotionally present.",
            about_text_m: "2016, Mexico City.\n \nWe work with clients from all around the world.\nOur passion for design, art, fashion, gastronomy, and culture,\n is reflected in the clients and in the type of work we do.\nAlways creating with a contemporary and emotional vision.\n Through a meticulous process of studying design,\n language and research, but with results that always feel playful.\n With this method we envision brand universes, campaigns, books, objects, and images\n  that translate our clients’ dreams into something to remember.\n \nWe aim to send messages to the world that authentically\n seek to change the everyday impacts of people\n through the pleasure of seeing what is subtly unique and emotionally present.",
            approach_title: "OUR APPROACH",
            approach_text: "Our approach is research based, intuitive, and aesthetically stimulating.\nWe create brands, campaigns, and identities through coherent and strategic storytelling.\nUltimately, our vision is to bring meaningful experiences to this world,\nensuring emotionally charged content that stirs emotions in everyday life.",
            approach_text_m: "Our method is based on research,\n it is intuitive and aesthetically stimulating.\n \nWe create brands, campaigns, and identities through coherent and strategic storytelling.\n At the end of the day, our intention is to bring meaningful experiences to this world,\n ensuring that the content carries that emotional charge to move\n and generate sensations that stand out in everyday life."
        },
        contact: {
            title: "CONTACT",
            founders: {
                victoria: {
                    name: "VICTORIA ZEPEDA",
                    role: "Founder & Creative Director"
                },
                eduardo: {
                    name: "EDUARDO ALVA",
                    role: "Founder & Creative Director"
                }
            },
            social: {
                instagram: "Instagram"
            }
        }
    }
};

window.translations = translations;

}