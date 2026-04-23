<?php
function get_seo_data($token, $pagina = null, $director = null) {
    global $global_apiserver;
    
    if(!$pagina && isset($_REQUEST["view"])) 
    {
        $pagina = $_REQUEST["view"];
    }
    
    if(!$director && isset($_REQUEST["director"])) 
    {
        $director = $_REQUEST["director"];
    }
    
    if(!$pagina) 
    {
        return get_default_seo();
    }
    
    $lang = detect_user_language();
    
    $url = $global_apiserver . "/public/website/cicatriz/seo_vista/?pagina=" . urlencode($pagina) . "&lang=" . $lang;
    
    if($director) 
    {
        $url .= "&director=" . urlencode($director);
    }
    
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "token: " . $token . "\r\n"
        ]
    ];
    
    $context = stream_context_create($opts);
    $response = file_get_contents($url, false, $context);
    
    if($response === false) 
    {
        $seo_data = get_default_seo($lang);
    } 
    else 
    {
        $data = json_decode($response, true);
        
        if($data["response"] === "success") 
        {
            $seo_data = $data["data"];
        } 
        else 
        {
            $seo_data = get_default_seo($lang);
        }
    }
    
    $defaults = get_default_seo($lang);
    
    // Si no hay URL canónica, construirla automáticamente
    if(!$seo_data["URL_CANONICA"]) 
    {
        $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
        $host = $_SERVER["HTTP_HOST"];
        $uri = strtok($_SERVER["REQUEST_URI"], "?");
        $seo_data["URL_CANONICA"] = $scheme."://".$host.$uri;
    }
    
    $seo_data["META_TITULO"] = $seo_data["META_TITULO"] ?? $defaults["META_TITULO"];
    $seo_data["META_DESCRIPCION"] = $seo_data["META_DESCRIPCION"] ?? $defaults["META_DESCRIPCION"];
    $seo_data["META_KEYWORDS"] = $seo_data["META_KEYWORDS"] ?? $defaults["META_KEYWORDS"];
    $seo_data["META_ROBOTS"] = $seo_data["META_ROBOTS"] ?? $defaults["META_ROBOTS"];
    $seo_data["OG_TITULO"] = $seo_data["OG_TITULO"] ?? $defaults["OG_TITULO"];
    $seo_data["OG_DESCRIPCION"] = $seo_data["OG_DESCRIPCION"] ?? $defaults["OG_DESCRIPCION"];
    $seo_data["OG_IMAGEN_URL"] = $seo_data["OG_IMAGEN_URL"] ?? $defaults["OG_IMAGEN_URL"];
    
    return $seo_data;
}

function detect_user_language() 
{
    if(isset($_REQUEST["lang"]) && in_array($_REQUEST["lang"], ['es', 'en'])) 
    {
        return $_REQUEST["lang"];
    }
    
    if(isset($_COOKIE["selectedLanguage"]) && in_array($_COOKIE["selectedLanguage"], ['es', 'en'])) 
    {
        return $_COOKIE["selectedLanguage"];
    }
    
    return 'es';
}

function get_default_seo($lang = 'es') 
{
    if($lang === 'en') 
    {
        return [
            "META_TITULO" => "Cicatriz",
            "META_DESCRIPCION" => "Production company based in Mexico: Advertisement, Music videos, Documentary & Fiction.",
            "META_KEYWORDS" => "Contemporary Cinema, Directors, Cinematography, Advertisement, Commercials, Visual Arts, Film Production, Mexico",
            "META_ROBOTS" => "index,follow",
            "URL_CANONICA" => "https://cicatriz.mx/inicio",
            "OG_TITULO" => "Cicatriz",
            "OG_DESCRIPCION" => "Production company based in Mexico: Advertisement, Music videos, Documentary & Fiction.",
            "OG_IMAGEN_URL" => "https://cicatriz.mx/00_Cicatriz/00_OG/Cicatriz.png"
        ];
    }
    
    // Default en español
    return [
        "META_TITULO" => "Cicatriz",
        "META_DESCRIPCION" => "Casa productora basada en México: Publicidad, Videoclips, Documentales & Ficción.",
        "META_KEYWORDS" => "Cine Contemporáneo, Directores, Cinematografía, Publicidad, Comerciales, Artes Visuales, Producción Cinematográfica, México",
        "META_ROBOTS" => "index,follow",
        "URL_CANONICA" => "https://cicatriz.mx/inicio",
        "OG_TITULO" => "Cicatriz",
        "OG_DESCRIPCION" => "Casa productora basada en México: Publicidad, Videoclips, Documentales & Ficción.",
        "OG_IMAGEN_URL" => "https://cicatriz.mx/00_Cicatriz/00_OG/Cicatriz.png"
    ];
}

function render_seo_tags($seo_data) 
{
    $meta_title = htmlspecialchars($seo_data["META_TITULO"]);
    $meta_description = htmlspecialchars($seo_data["META_DESCRIPCION"]);
    $meta_keywords = htmlspecialchars($seo_data["META_KEYWORDS"]);
    $meta_robots = htmlspecialchars($seo_data["META_ROBOTS"]);
    $url_canonica = htmlspecialchars($seo_data["URL_CANONICA"]);
    $og_title = htmlspecialchars($seo_data["OG_TITULO"]);
    $og_description = htmlspecialchars($seo_data["OG_DESCRIPCION"]);
    $og_image = htmlspecialchars($seo_data["OG_IMAGEN_URL"]);
    
    echo "<title>{$meta_title}</title>\n";
    echo "<meta name=\"description\" content=\"{$meta_description}\">\n";
    echo "<meta name=\"keywords\" content=\"{$meta_keywords}\">\n";
    echo "<meta name=\"robots\" content=\"{$meta_robots}\">\n";
    echo "<link rel=\"canonical\" href=\"{$url_canonica}\">\n";
    echo "<meta property=\"og:title\" content=\"{$og_title}\">\n";
    echo "<meta property=\"og:description\" content=\"{$og_description}\">\n";
    echo "<meta property=\"og:type\" content=\"website\">\n";
    echo "<meta property=\"og:url\" content=\"{$url_canonica}\">\n";
    echo "<meta property=\"og:image\" content=\"{$og_image}\">\n";
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    echo "<meta name=\"twitter:title\" content=\"{$og_title}\">\n";
    echo "<meta name=\"twitter:description\" content=\"{$og_description}\">\n";
    echo "<meta name=\"twitter:image\" content=\"{$og_image}\">\n";
}

function render_schema_org($lang = 'es')
{
    echo "<!-- Schema.org - Organization -->\n";
    echo "<script type=\"application/ld+json\">\n";
    echo "{\n";
    echo "  \"@context\": \"https://schema.org\",\n";
    echo "  \"@type\": \"Organization\",\n";
    echo "  \"name\": \"Cicatriz\",\n";
    echo "  \"url\": \"https://cicatriz.mx\",\n";
    
    if($lang === 'en') 
    {
        echo "  \"description\": \"Production company based in Mexico: Advertisement, Music videos, Documentary & Fiction\",\n";
    }
    else 
    {
        echo "  \"description\": \"Casa productora basada en México: Publicidad, Videoclips, Documentales & Ficción\",\n";
    }
    
    echo "  \"logo\": \"https://cicatriz.mx/00_Cicatriz/05_BrandSign/300ppi/CIC_BS00.png\",\n";
    echo "  \"sameAs\": [\n";
    echo "    \"https://cicatriz.mx\"\n";
    echo "  ]\n";
    echo "}\n";
    echo "</script>\n";
    echo "<!-- Fin Schema.org -->\n";
}

?>
