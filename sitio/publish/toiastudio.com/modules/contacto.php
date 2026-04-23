<?php
$usuario = $_SESSION['usuario'];
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
    <?php echo "var current_language = '$current_lang';"; ?>
</script>

<!-- SEO específico para Contacto -->
<meta name="description" content="Contacta a Toia Studios - Victoria Zepeda y Eduardo Alva, Fundadores y Directores Creativos. Email: eduardo@toiastudio.com, vic@toiastudio.com">
<meta name="keywords" content="contacto Toia Studios, Victoria Zepeda, Eduardo Alva, directores creativos, email contacto, teléfono contacto">
<meta property="og:title" content="Contacto - Toia Studios | Victoria Zepeda y Eduardo Alva">
<meta property="og:description" content="Contacta directamente con los fundadores de Toia Studios. Victoria Zepeda y Eduardo Alva, Directores Creativos.">
<meta property="og:url" content="https://toiastudio.com/contacto">
<meta property="og:type" content="website">
<meta name="twitter:title" content="Contacto - Toia Studios | Victoria Zepeda y Eduardo Alva">
<meta name="twitter:description" content="Contacta con los fundadores de Toia Studios. Victoria Zepeda y Eduardo Alva.">
<link rel="canonical" href="https://toiastudio.com/contacto">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "name": "Contacto - Toia Studios",
    "description": "Página de contacto con información de los fundadores de Toia Studios",
    "url": "https://toiastudio.com/contacto",
    "mainEntity": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com",
        "contactPoint": [
            {
                "@type": "ContactPoint",
                "name": "Victoria Zepeda",
                "jobTitle": "Founder & Creative Director",
                "email": "vic@toiastudio.com",
                "telephone": "+52-55-36-74-78-47",
                "contactType": "Creative Director"
            },
            {
                "@type": "ContactPoint",
                "name": "Eduardo Alva",
                "jobTitle": "Founder & Creative Director", 
                "email": "eduardo@toiastudio.com",
                "telephone": "+52-56-22-10-16-00",
                "contactType": "Creative Director"
            }
        ],
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Mexico City",
            "addressCountry": "MX"
        }
    }
}
</script>

<!-- Estilos específicos del módulo contacto -->
<style>
    [v-cloak]
    {
        display: none !important;
    }
</style>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div><!-- /.preloader -->

    <div id="vue-content" class="page-wrapper" v-cloak>
        <div class="contact-page" style="margin-top: 10%;">
            <div class="contact-container">
                <div class="contact-content">
                    <div class="contact-section">
                        <h2 class="contact-title" data-translate="contact.founders.victoria.name">
                            {{ t.contact ? t.contact.founders.victoria.name : 'VICTORIA ZEPEDA' }}
                        </h2>
                        <div class="contact-items">
                            <p class="contact-rol" data-translate="contact.founders.victoria.role">
                                {{ t.contact ? t.contact.founders.victoria.role : 'Founder & Creative Director' }}
                            </p>
                            <p class="contact-email"><a href="mailto:vic@toiastudio.com" @click="copyEmail('vic@toiastudio.com')">vic@toiastudio.com</a><span class="contact-barra"></span><span class="contact-numero"><a href="tel:+525536747847" @click="callNumber('+525536747847')">+52 55 36 74 78 47</a></span></p>
                        </div>
                    </div>
                    <div class="contact-section">
                        <h2 class="contact-title" data-translate="contact.founders.eduardo.name">
                            {{ t.contact ? t.contact.founders.eduardo.name : 'EDUARDO ALVA' }}
                        </h2>
                        <div class="contact-items">
                            <p class="contact-rol" data-translate="contact.founders.eduardo.role">
                                {{ t.contact ? t.contact.founders.eduardo.role : 'Founder & Creative Director' }}
                            </p>
                            <p class="contact-email"><a href="mailto:eduardo@toiastudio.com" @click="copyEmail('eduardo@toiastudio.com')">eduardo@toiastudio.com</a><span class="contact-barra"></span><span class="contact-numero"><a href="tel:+525622101600" @click="callNumber('+525622101600')">+52 56 22 10 16 00</a></span></p>
                        </div>
                    </div>
                    <div class="mobile-social">
                        <a href="https://www.instagram.com/toiastudio_/" :aria-label="t.contact ? t.contact.social.instagram : 'Instagram'">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.646.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="currentColor"/>
                            </svg>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="search-popup">
        <div class="search-popup__overlay custom-cursor__overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div><!-- /.search-popup__overlay -->
        <div class="search-popup__inner">
            <form action="#" class="search-popup__form">
                <input type="text" name="search" placeholder="Type here to Search....">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><!-- /.search-popup__inner -->
    </div><!-- /.search-popup -->
</body>