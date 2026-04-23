<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '95f615967ef747e897ec0ecb6b18b3eb9fa';

    $SECCIONES = get_secciones($token);
    $dos_niveles = array("vista-proyecto");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $dos_niveles = array("vista-proyecto", "producto");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    $context_post = stream_context_create($opts_post);

?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">

        <!-- LINKS AGREGADOS DEL TEMA-->

        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap-datepicker.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap-select.min.css">

        <!-- Custom CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">

        <!-- Fuentes -->
        <link href="<?=$ref_rel;?>assets/css/css?family=Karla:400,700%7CPlayfair+Display:400,500,600,700,800,900%7CWork+Sans:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

        <!--FIN DE LOS LINKS AGREGADOS -->

        <!-- Responsive -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

        <!-- SEO Meta Tags -->
        <meta name="author" content="Toia Studio">
        <meta name="robots" content="index, follow">
        <meta name="googlebot" content="index, follow">
        <meta name="bingbot" content="index, follow">
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Toia Studio">
        <meta property="og:title" content="Toia Studio - Creative Consultancy & Branding Design">
        <meta property="og:description" content="We offer creative consultancy and branding design services. Based in Mexico City & San Miguel de Allende. Specializing in branding, creative consultancy, illustration, editorial, packaging, and web design.">
        <meta property="og:url" content="https://toiastudio.com">
        <meta property="og:image" content="https://toiastudio.com/assets/images/logo-toia.png">
        <meta property="og:image:secure_url" content="https://toiastudio.com/assets/images/logo-toia.png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Toia Studio Logo">
        <meta property="og:image:type" content="image/png">
        <meta property="og:locale" content="es_MX">
        <meta property="og:locale:alternate" content="en_US">
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Toia Studio - Creative Consultancy & Branding Design">
        <meta name="twitter:description" content="We offer creative consultancy and branding design services. Based in Mexico City & San Miguel de Allende.">
        <meta name="twitter:image" content="https://toiastudio.com/assets/images/logo-toia.png">
        <meta name="twitter:image:alt" content="Toia Studio Logo">
        
        <!-- Canonical URL -->
        <link rel="canonical" href="https://toiastudio.com">
        
        <!-- Language Alternates -->
        <link rel="alternate" hreflang="es" href="https://toiastudio.com?lang=es">
        <link rel="alternate" hreflang="en" href="https://toiastudio.com?lang=en">
        <link rel="alternate" hreflang="x-default" href="https://toiastudio.com">
        
        <!-- Sitemap and Robots -->
        <link rel="sitemap" type="application/xml" title="Sitemap" href="<?=$ref_rel;?>sitemap.xml">
        <link rel="sitemap" type="application/xml" title="Sitemap" href="https://toiastudio.com/sitemap.xml">
        <link rel="robots" href="<?=$ref_rel;?>robots.txt">
        <link rel="robots" href="https://toiastudio.com/robots.txt">
        <meta name="robots" content="index, follow">
        <meta name="googlebot" content="index, follow">
        <meta name="bingbot" content="index, follow">
        
        <!-- Structured Data -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Toia Studio",
            "url": "https://toiastudio.com",
            "logo": "https://toiastudio.com/assets/images/logo-toia.png",
            "description": "We offer creative consultancy and branding design services. Based in Mexico City & San Miguel de Allende.",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Mexico City",
                "addressCountry": "MX"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "email": "eduardo@toiastudio.com",
                "contactType": "customer service"
            },
            "foundingDate": "2017",
            "founder": {
                "@type": "Person",
                "name": "Toia Studio Team"
            },
            "sameAs": [
                "https://toiastudio.com"
            ],
            "service": [
                {
                    "@type": "Service",
                    "name": "Branding Design",
                    "description": "Creative branding and identity design services"
                },
                {
                    "@type": "Service", 
                    "name": "Creative Consultancy",
                    "description": "Strategic creative consultancy services"
                },
                {
                    "@type": "Service",
                    "name": "Illustration & Animation", 
                    "description": "Illustration and animation services"
                },
                {
                    "@type": "Service",
                    "name": "Editorial Design",
                    "description": "Editorial design and layout services"
                },
                {
                    "@type": "Service",
                    "name": "Packaging Design",
                    "description": "Packaging and graphic materials design"
                },
                {
                    "@type": "Service",
                    "name": "Web Design",
                    "description": "Website design and development services"
                }
            ]
        }
        </script>

        <!-- Basic Meta Tags -->
        <meta name="ToiaStudio" content="ToiaStudio">
        <meta name="description" content="We offer creative consultancy and branding design services. Based in Mexico City & San Miguel de Allende. Specializing in branding, creative consultancy, illustration, editorial, packaging, and web design since 2017.">
        <meta name="keywords" content="branding design, creative consultancy, illustration, animation, editorial design, packaging design, web design, Mexico City, San Miguel de Allende, design studio, creative agency, brand identity, graphic design, visual identity">

        <!-- Title -->
        <title>Toia Studio - Creative Consultancy & Branding Design | Mexico City</title>

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="<?=$ref_rel;?>assets/images/favicon/toia-studio.ico">
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon/toia-studio.ico">
        <link rel="apple-touch-icon" sizes="180x180" href="<?=$ref_rel;?>assets/images/favicon/toia-studio.ico">
        <meta name="msapplication-TileImage" content="<?=$ref_rel;?>assets/images/favicon/toia-studio.ico">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="theme-color" content="#ffffff">

        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>

        <!-- Traducciones -->
        <script src="<?php echo $ref_rel;?>lang/traducciones.js"></script>
        <script src="<?php echo $ref_rel;?>lang/idiomas.js"></script>

        <!-- Componente Vue -->
        <script src="<?php echo $ref_rel;?>modules/components/animated-tags.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/nodum.js"></script>
    </head>
    <body>
        <?php
            // Manejar archivos especiales (robots.txt, sitemap.xml)
            $requested_file = $_REQUEST["view"];
            
            if ($requested_file == "robots.txt") {
                header('Content-Type: text/plain');
                readfile("robots.txt");
                exit;
            }
            
            if ($requested_file == "sitemap.xml") {
                header('Content-Type: application/xml');
                readfile("sitemap.xml");
                exit;
            }
            
            require_once ( "header2.php" );

            if ($_REQUEST["view"] == ""){
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';}
            else if (file_exists("modules/".$_REQUEST["view"].".php")){
                include_once "modules/".$_REQUEST["view"].".php";}
            else{
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';}
            if (file_exists("modules/".$_REQUEST["view"].".js")){
                echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                // Cargar HLS.js para páginas que usan videos
                if (in_array($_REQUEST["view"], ['proyectos', 'vista-proyecto', 'inicio', 'journal'])) {
                    echo '<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>';
                }
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';}

            require_once ( "footer.php" );
        ?>
    </body>
</html>