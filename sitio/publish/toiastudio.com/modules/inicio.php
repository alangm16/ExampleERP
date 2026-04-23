<?php
$usuario = $_SESSION['usuario'];
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
    <?php echo "var current_language = '$current_lang';"; ?>
</script>

<!-- SEO específico para Inicio -->
<meta name="description" content="Toia Studios - Consultoría creativa y diseño de branding con enfoque contemporáneo. Creamos identidades visuales únicas que conectan emocionalmente.">
<meta name="keywords" content="Toia Studios, consultoría creativa, diseño branding, identidad visual, México, diseño contemporáneo, creatividad">
<meta property="og:title" content="Toia Studios | Consultoría Creativa y Diseño de Branding">
<meta property="og:description" content="Ofrecemos servicios de consultoría creativa y diseño de branding con un enfoque contemporáneo. Creamos identidades visuales únicas.">
<meta property="og:url" content="https://toiastudio.com/inicio">
<meta property="og:type" content="website">
<meta name="twitter:title" content="Toia Studios | Consultoría Creativa y Diseño de Branding">
<meta name="twitter:description" content="Consultoría creativa y diseño de branding con enfoque contemporáneo en México.">
<link rel="canonical" href="https://toiastudio.com/inicio">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Inicio - Toia Studios",
    "description": "Página principal de Toia Studios - Consultoría creativa y diseño de branding",
    "url": "https://toiastudio.com/inicio",
    "mainEntity": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com",
        "description": "Ofrecemos servicios de consultoría creativa y diseño de branding con un enfoque contemporáneo",
        "foundingDate": "2017",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Mexico City",
            "addressCountry": "MX"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "email": "eduardo@toiastudio.com",
            "contactType": "customer service"
        }
    },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Inicio",
                "item": "https://toiastudio.com/inicio"
            }
        ]
    }
}
</script>

<!-- Estilos específicos del módulo inicio -->
<link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">
<link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/responsive.css">
<style>
    [v-cloak]
    {
        display: none !important;
    }
</style>
    <div id="vue-app" class="inicio-page-wrapper" v-cloak>
        <section class="inicio-intro-section">
            <div class="inicio-container inicio-intro-web">
                <div class="inicio-intro-container">
                    <p class="inicio-intro-text" data-translate="intro_text">
                        {{ t.intro_text || 'We offer creative consultancy and branding design services...' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="inicio-portfolio-grid">
            <div class="inicio-container">
                <div class="inicio-row inicio-first-row">
                    <div class="inicio-col-portfolio inicio-portfolio-item">
                        <div class="inicio-portfolio-inner">
                            <div class="inicio-portfolio-image" @mouseenter="showTags(0)" @mouseleave="hideTags" @click="goToProjects">
                                <img src="<?= $ref_rel; ?>assets/images/toiastudios/Captura1.png" alt="Portfolio Item" class="img-pc">
                                <template v-for="(tag, index) in portfolioTags">
                                    <animated-tags
                                        v-if="tag.isVisible && tag.targetImage === 0"
                                        :key="index"
                                        :tags="portfolioTags"
                                        :item-index="index"
                                        :ref="'animatedTags' + index"
                                        :container-width="300" 
                                        @tag-click="handleTagClick">
                                    </animated-tags>
                                </template>
                            </div>
                            <div class="inicio-portfolio-content">
                                <p data-translate="portfolio_items.item_1">{{ t.portfolio_items ? t.portfolio_items.item_1 : 'Garambullo 2025 SMA' }}</p>
                                <span class="inicio-portfolio-number">(01)</span>
                            </div>
                        </div>
                    </div>

                    <div class="inicio-col-portfolio inicio-portfolio-item">
                        <div class="inicio-portfolio-inner">
                            <div class="inicio-portfolio-image" @mouseenter="showTags(1)" @mouseleave="hideTags" @click="goToProjects">
                                <img src="<?= $ref_rel; ?>assets/images/toiastudios/Captura2.png" alt="Portfolio Item" class="img-pc">
                                <template v-for="(tag, index) in portfolioTags">
                                    <animated-tags
                                        v-if="tag.isVisible && tag.targetImage === 1"
                                        :key="index"
                                        :tags="portfolioTags"
                                        :item-index="index"
                                        :ref="'animatedTags' + index"
                                        :container-width="300" 
                                        @tag-click="handleTagClick">
                                    </animated-tags>
                                </template>
                            </div>
                            <div class="inicio-portfolio-content">
                                <p data-translate="portfolio_items.item_2">{{ t.portfolio_items ? t.portfolio_items.item_2 : 'Simon Hamui 2025 Los Angeles, Cal.' }}</p>
                                <span class="inicio-portfolio-number">(02)</span>
                            </div>
                        </div>
                    </div>

                    <div class="inicio-text-mobile-container w-100">
                        <p class="inicio-intro-text mobile-text-inicio" data-translate="intro_text">
                            {{ t.intro_text || 'We offer creative consultancy and branding design services...' }}
                        </p>
                    </div>
                    
                    <div class="inicio-col-portfolio inicio-portfolio-item">
                        <div class="inicio-portfolio-inner">
                            <div class="inicio-portfolio-image" @mouseenter="showTags(2)" @mouseleave="hideTags" @click="goToProjects">
                                <img src="<?= $ref_rel; ?>assets/images/toiastudios/Captura3.png" alt="Portfolio Item">
                                <template v-for="(tag, index) in portfolioTags">
                                    <animated-tags
                                        v-if="tag.isVisible && tag.targetImage === 2"
                                        :key="index"
                                        :tags="portfolioTags"
                                        :item-index="index"
                                        :ref="'animatedTags' + index"
                                        :container-width="300" 
                                        @tag-click="handleTagClick">
                                    </animated-tags>
                                </template>
                            </div>
                            <div class="inicio-portfolio-content">
                                <p data-translate="portfolio_items.item_3">{{ t.portfolio_items ? t.portfolio_items.item_3 : 'Esant 2025, MTY' }}</p>
                                <span class="inicio-portfolio-number">(03)</span>
                            </div>
                        </div>
                    </div>

                    <div class="inicio-col-portfolio inicio-portfolio-item">
                        <div class="inicio-portfolio-inner">
                            <div class="inicio-portfolio-image" @mouseenter="showTags(3)" @mouseleave="hideTags" @click="goToProjects">
                                <img src="<?= $ref_rel; ?>assets/images/toiastudios/img-12.jpg" alt="Portfolio Item">
                                <template v-for="(tag, index) in portfolioTags">
                                    <animated-tags
                                        v-if="tag.isVisible && tag.targetImage === 3"
                                        :key="index"
                                        :tags="portfolioTags"
                                        :item-index="index"
                                        :ref="'animatedTags' + index"
                                        :container-width="300" 
                                        @tag-click="handleTagClick">
                                    </animated-tags>
                                </template>
                            </div>
                            <div class="inicio-portfolio-content">
                                <p data-translate="portfolio_items.item_4">{{ t.portfolio_items ? t.portfolio_items.item_4 : 'Carmín 2025 CDMX' }}</p>
                                <span class="inicio-portfolio-number">(04)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

