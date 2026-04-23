<?php
$usuario = $_SESSION['usuario'];
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
    <?php echo "var current_language = '$current_lang';"; ?>
</script>

<!-- SEO específico para Servicios -->
<meta name="description" content="Servicios de diseño creativo: Branding, Identidad Visual, Narrativa, Experiencia Digital, Producción Audiovisual y Diseño de Espacios. Toia Studios México.">
<meta name="keywords" content="servicios diseño, branding México, identidad visual, narrativa marca, experiencia digital, producción audiovisual, diseño espacios, Toia Studios">
<meta property="og:title" content="Servicios - Toia Studios | Diseño Creativo y Branding">
<meta property="og:description" content="Ofrecemos servicios completos de diseño creativo: Branding, Identidad Visual, Narrativa, Experiencia Digital y más.">
<meta property="og:url" content="https://toiastudio.com/services">
<meta property="og:type" content="website">
<meta name="twitter:title" content="Servicios - Toia Studios | Diseño Creativo y Branding">
<meta name="twitter:description" content="Servicios completos de diseño creativo: Branding, Identidad Visual, Narrativa y más.">
<link rel="canonical" href="https://toiastudio.com/services">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Servicios de Diseño Creativo - Toia Studios",
    "description": "Servicios completos de diseño creativo, branding e identidad visual",
    "url": "https://toiastudio.com/services",
    "provider": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com"
    },
    "serviceType": "Diseño Creativo y Branding",
    "areaServed": "México",
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Servicios de Diseño",
        "itemListElement": [
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Branding y Estrategia de Marca"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Identidad Visual"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Narrativa y Comunicación"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Experiencia Digital"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Producción Audiovisual"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Diseño de Espacios y Experiencias"
                }
            }
        ]
    }
}
</script>

<head>
    <script src="<?= $ref_rel; ?>lang/traducciones.js"></script>
    <script src="<?= $ref_rel; ?>lang/idiomas.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var stored = localStorage.getItem('selectedLanguage') || 'es';
        if(window.languageSwitcher){
            window.languageSwitcher.currentLanguage = stored;
            if(window.languageSwitcher.updateActiveLanguage){
                window.languageSwitcher.updateActiveLanguage();
            }
            window.languageSwitcher.updatePageTranslations(stored);
        }
        if(window.vue_services){
            vue_services.currentLanguage = stored;
        }
    });
    </script>
</head>
<style>
    [v-cloak]
    {
        display: none !important;
    }
</style>

<body class="services-page">
    <div id="vue-app" class="services-page-wrapper" v-cloak>

        <!-- Services Section -->
       <section class="services-services-section">
         <div class="sticky-inner">
            <div class="services-container">
                <div class="services-text-center">
                <div class="services-services-list">

                    <!-- Branding -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.branding">
                        {{ t.services && t.services.services_list ? t.services.services_list.branding : '1. Branding' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.branding" :key="'branding-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                    <!-- Consultancy -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.consultancy">
                        {{ t.services && t.services.services_list ? t.services.services_list.consultancy : '2. Consultoría creativa y estratégica' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.consultancy" :key="'consultancy-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                    <!-- Illustration -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.illustration">
                        {{ t.services && t.services.services_list ? t.services.services_list.illustration : '3. Ilustración y animación' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.illustration" :key="'illustration-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                    <!-- Editorial -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.editorial">
                        {{ t.services && t.services.services_list ? t.services.services_list.editorial : '4. Editorial' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.editorial" :key="'editorial-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                    <!-- Packaging -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.packaging">
                        {{ t.services && t.services.services_list ? t.services.services_list.packaging : '5. Packaging y materiales gráficos' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.packaging" :key="'packaging-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                    <!-- Website -->
                    <div class="service-item">
                    <h4 data-translate="services.services_list.website">
                        {{ t.services && t.services.services_list ? t.services.services_list.website : '6. Diseño web' }}
                    </h4>
                    <ul>
                        <li v-for="(item, index) in t.services.services_items.website" :key="'website-' + index">
                        {{ item }}
                        </li>
                    </ul>
                    </div>

                </div>
                </div>
            </div>
          </div>
        </section>

        <!-- About Us Section -->
        <section class="services-about-section">
         <div class="sticky-inner">
            <div class="services-container">
                <div class="services-text-center">
                    <h3 data-translate="services.about_title">
                        {{ t.services ? t.services.about_title : 'ABOUT US' }}
                    </h3>
                    <p class="text-desktop" data-translate="services.about_text">
                        {{ t.services ? t.services.about_text : '2017, La Ciudad de México.<br>We are a small (height and numbers) team of passionate creators that have been working for all these years in Mexico with clients from here and all over the world.<br>Passion for design and fidelity to our wit and humour: to surprise, to catch off guard, to enjoy and laugh along the way through a very meticulous approach to desciphering what\'s aesthetically pleasing and surprising at the same time.<br>Through this vision we have crafted brand universes, campaigns, slogans, objects, books and different expressions of ourselves and our clients, sending a message to the world that unpretentiously seeks to shift the everyday impacts of people through the pleasure of observing that which is subtly unique and emotionally present.' }}
                    </p>
                    <!-- texto para mobile -->
                    <p class="text-mobile" data-translate="services.about_text_m">
                        {{ t.services ? t.services.about_text_m : '2017, La Ciudad de México.<br>We are a small (height and numbers) team of passionate creators that have been working for all these years in Mexico with clients from here and all over the world.<br>Passion for design and fidelity to our wit and humour: to surprise, to catch off guard, to enjoy and laugh along the way through a very meticulous approach to desciphering what\'s aesthetically pleasing and surprising at the same time.<br>Through this vision we have crafted brand universes, campaigns, slogans, objects, books and different expressions of ourselves and our clients, sending a message to the world that unpretentiously seeks to shift the everyday impacts of people through the pleasure of observing that which is subtly unique and emotionally present.' }}
                    </p>
                </div>
            </div>
         </div>
        </section>

        <!-- Our Approach Section -->
        <section class="services-approach-section">
         <div class="sticky-inner">
            <div class="services-container">
                <div class="services-text-center">
                    <h3 data-translate="services.approach_title">{{ t.services ? t.services.approach_title : 'OUR APPROACH' }}</h3>
                    <p class="text-desktop" data-translate="services.approach_text">
                        {{ t.services ? t.services.approach_text : 'Our approach is research based, intuitive, and aesthetically stimulating. We create brands, campaigns, and identities through stories that are coherent and strategic. Ultimately our vision is to bring meaningful experiences to this world, ensuring emotionally charged content that stir emotions in the everyday.' }}
                    </p>
                    <!-- texto mobile -->
                    <p class="text-mobile" data-translate="services.approach_text_m">
                        {{ t.services ? t.services.approach_text_m : 'Our approach is research based, intuitive, and aesthetically stimulating. We create brands, campaigns, and identities through stories that are coherent and strategic. Ultimately our vision is to bring meaningful experiences to this world, ensuring emotionally charged content that stir emotions in the everyday.' }}
                    </p>
                </div>
            </div>
          </div>
        </section>
    </div>

    <script src="<?= $ref_rel; ?>services.js"></script>
</body>