<?php

require "apiserver.php";

function insert_visita($token){
  global $global_apiserver;
  $data = array(
    "URL" => getUrl(),
    "MOVIL_PC" => getClientType(),
    "IP" => getRealIpAddr()
  );


  // INSERTAR VISITA
  $opts_post = [
    "http" => [
      "method" => "POST",
      "header" => 
      "token: ".$token." \r\n",
      'content' => json_encode($data) 
    ]
  ];
  $context_post = stream_context_create($opts_post);
  $r = file_get_contents($global_apiserver.'/public/website/visita/', false, $context_post);
  return json_decode($r, true);
}

function get_ecommerce_producto($token, $permalink, $require_similares = 0){
  global $global_apiserver;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $to_return = [];

  $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/?permalink='.$permalink, false, $context);
  $DATOS_GENERALES_PRODUCTO = json_decode($response, true)["data"];
  $id_producto = $DATOS_GENERALES_PRODUCTO["ID"];
  $precio_producto = $DATOS_GENERALES_PRODUCTO["PRECIO_FLOAT"];
  $categoria_producto = $DATOS_GENERALES_PRODUCTO["CATEGORIA"];
  // print_r($DATOS_GENERALES_PRODUCTO);

  $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/car-val/?producto='.$id_producto, false, $context);
  $DATOS_ADICIONALES_PRODUCTO = json_decode($response, true)["data"];
  // print_r($DATOS_ADICIONALES_PRODUCTO);

  $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/fotos/?producto='.$id_producto, false, $context);
  $FOTOS_PRODUCTO = json_decode($response, true)["data"];
  // var_dump($FOTOS_PRODUCTO);


  if ($require_similares){
      $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/similares/?producto='.$id_producto.'&precio='.$precio_producto.'&categoria='.$categoria_producto, false, $context);
      $AUX_PRODUCTOS_SIMILARES = json_decode($response, true)["data"];
      $PRODUCTOS_SIMILARES = [];
      foreach ($AUX_PRODUCTOS_SIMILARES as $PRODUCTO_SIMILAR) {
        $AUX = [];

        $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/?permalink='.$PRODUCTO_SIMILAR["PERMALINK"], false, $context);
        $AUX_DATOS_GENERALES_PRODUCTO = json_decode($response, true)["data"];

        $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/car-val/?producto='.$PRODUCTO_SIMILAR["ID"], false, $context);
        $AUX_DATOS_ADICIONALES_PRODUCTO = json_decode($response, true)["data"];

        $response = file_get_contents($global_apiserver.'/public/ecommerce/producto/fotos/?producto='.$PRODUCTO_SIMILAR["ID"], false, $context);
        $AUX_FOTOS_PRODUCTO = json_decode($response, true)["data"];

        $AUX["DATOS_GENERALES_PRODUCTO"] = $AUX_DATOS_GENERALES_PRODUCTO;
        $AUX["DATOS_ADICIONALES_PRODUCTO"] = $AUX_DATOS_ADICIONALES_PRODUCTO;
        $AUX["FOTOS_PRODUCTO"] = $AUX_FOTOS_PRODUCTO;
        
        array_push($PRODUCTOS_SIMILARES, $AUX);
      }
      //print_r($PRODUCTOS_SIMILARES);
      $to_return["PRODUCTOS_SIMILARES"] = $PRODUCTOS_SIMILARES;
  }
  

  $to_return["DATOS_GENERALES_PRODUCTO"] = $DATOS_GENERALES_PRODUCTO;
  $to_return["DATOS_ADICIONALES_PRODUCTO"] = $DATOS_ADICIONALES_PRODUCTO;
  $to_return["FOTOS_PRODUCTO"] = $FOTOS_PRODUCTO;

  return $to_return;
}

function get_bienes_propiedad($token, $permalink, $require_similares = 0){
  global $global_apiserver;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $to_return = [];
  $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/?permalink='.$permalink, false, $context);
  $DATOS_GENERALES_PRODUCTO = json_decode($response, true)["data"];
  $id_producto = $DATOS_GENERALES_PRODUCTO["ID"];
  $precio_producto = $DATOS_GENERALES_PRODUCTO["PRECIO_FLOAT"];
  $categoria_producto = $DATOS_GENERALES_PRODUCTO["CATEGORIA"];

  $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/car-val/?producto='.$id_producto, false, $context);
  $DATOS_ADICIONALES_PRODUCTO = json_decode($response, true)["data"];

  $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/fotos/?producto='.$id_producto, false, $context);
  $FOTOS_PRODUCTO = json_decode($response, true)["data"];


  if ($require_similares){
      $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/similares/?producto='.$id_producto.'&precio='.$precio_producto.'&categoria='.$categoria_producto, false, $context);
      $AUX_PRODUCTOS_SIMILARES = json_decode($response, true)["data"];
      $PRODUCTOS_SIMILARES = [];
      foreach ($AUX_PRODUCTOS_SIMILARES as $PRODUCTO_SIMILAR) {
        $AUX = [];

        $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/?permalink='.$PRODUCTO_SIMILAR["PERMALINK"], false, $context);
        $AUX_DATOS_GENERALES_PRODUCTO = json_decode($response, true)["data"];

        $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/car-val/?producto='.$PRODUCTO_SIMILAR["ID"], false, $context);
        $AUX_DATOS_ADICIONALES_PRODUCTO = json_decode($response, true)["data"];

        $response = file_get_contents($global_apiserver.'/public/bienes-raices/producto/fotos/?producto='.$PRODUCTO_SIMILAR["ID"], false, $context);
        $AUX_FOTOS_PRODUCTO = json_decode($response, true)["data"];

        $AUX["DATOS_GENERALES_PRODUCTO"] = $AUX_DATOS_GENERALES_PRODUCTO;
        $AUX["DATOS_ADICIONALES_PRODUCTO"] = $AUX_DATOS_ADICIONALES_PRODUCTO;
        $AUX["FOTOS_PRODUCTO"] = $AUX_FOTOS_PRODUCTO;
        
        array_push($PRODUCTOS_SIMILARES, $AUX);
      }
      $to_return["PRODUCTOS_SIMILARES"] = $PRODUCTOS_SIMILARES;
  }
  

  $to_return["DATOS_GENERALES_PRODUCTO"] = $DATOS_GENERALES_PRODUCTO;
  $to_return["DATOS_ADICIONALES_PRODUCTO"] = $DATOS_ADICIONALES_PRODUCTO;
  $to_return["FOTOS_PRODUCTO"] = $FOTOS_PRODUCTO;

  return $to_return;
}

function get_categorias_ecommerce($token){
  global $global_apiserver;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $reponse = file_get_contents($global_apiserver.'/public/ecommerce/categorias/', false, $context);
  $CATEGORIAS = json_decode($reponse, true)["data"];
  return $CATEGORIAS;
}

function get_precio_max_min_ecommerce($token){
  global $global_apiserver;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $reponse = file_get_contents($global_apiserver.'/public/ecommerce/precio-max-min/', false, $context);
  $PRECIO_MAX_MIN = json_decode($reponse, true)["data"];
  return $PRECIO_MAX_MIN;
}


function get_popup($token){
  global $global_apiserver;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $reponse = file_get_contents($global_apiserver.'/public/website/popup/', false, $context);
  $POPUP = json_decode($reponse, true)["data"];
  return $POPUP;
}

function get_instagram($token)
{
  global $global_apiserver;
  $opts_get = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts_get);
  $response = file_get_contents($global_apiserver.'/public/website/instagram/', false, $context);
  $INSTAGRAM = json_decode($response, true)["data"];
  return $INSTAGRAM;
}

function get_secciones($token){
  global $global_apiserver;

  $opts_get = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts_get);


  $response = file_get_contents($global_apiserver.'/public/website/', false, $context);
  $CONTENT = json_decode($response)->data;

  $SECCIONES = [];
  foreach ($CONTENT as $key => $value) {
      // print_r($key);
    $aux_row = [];
    foreach($CONTENT->$key as $element) {
      if (array_key_exists($element->KEY, $aux_row)) {
        array_push($aux_row[$element->KEY], $element->VALOR);
      }
      else{
        $aux_row[$element->KEY] = [$element->VALOR];
      }

    }
    if (array_key_exists($key, $SECCIONES)) {
      array_push($SECCIONES[$key], $aux_row);
    }
    else {
      $SECCIONES[$key] = $aux_row;
    }
  }
  return $SECCIONES;
}


function checkDevice() {
  // checkDevice() : checks if user device is phone, tablet, or desktop
  // RETURNS 0 for desktop, 1 for mobile, 2 for tablets
  if (is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "mobile"))) {
    return is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "tablet")) ? 2 : 1 ;
  } else {
    return 0;
  }
}

function getClientType(){
  $deviceType = checkDevice();
  if ($deviceType==0) {
    return "DESKTOP";
  } else if ($deviceType==1) {
    return "MOBILE";
  } else {
    return "TABLET";
  }
}


function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
  }

  function getUrl(){
    // return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return $_SERVER[REQUEST_URI];
  }


  function get_webinars_webinar($token, $permalink){
    global $global_apiserver;
    $opts = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
    $context = stream_context_create($opts);
    $to_return = [];

    $response = file_get_contents($global_apiserver.'/public/webinars/webinar/?permalink='.$permalink, false, $context);
    $DATOS_WEBINAR = json_decode($response, true)["data"];
    // print_r($response);


    return $DATOS_WEBINAR;
  }

  function get_secciones_by_idioma($token,$idioma){
    global $global_apiserver;
  
    $opts_get = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
    $context = stream_context_create($opts_get);
  
  
    $response = file_get_contents($global_apiserver.'/public/website/?idioma='.$idioma, false, $context);
    $CONTENT = json_decode($response)->data;
  
    $SECCIONES = [];
    foreach ($CONTENT as $key => $value) {
        // print_r($key);
      $aux_row = [];
      foreach($CONTENT->$key as $element) {
        if (array_key_exists($element->KEY, $aux_row)) {
          array_push($aux_row[$element->KEY], $element->VALOR);
        }
        else{
          $aux_row[$element->KEY] = [$element->VALOR];
        }
  
      }
      if (array_key_exists($key, $SECCIONES)) {
        array_push($SECCIONES[$key], $aux_row);
      }
      else {
        $SECCIONES[$key] = $aux_row;
      }
    }
    return $SECCIONES;
  }
  function get_link_home($token){
    global $global_apiserver;
    $opts = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/website/sitio/',false, $context);
    $DATOS_SITIO = json_decode($response,true)["data"];
    return $DATOS_SITIO;
  }


  function get_sigle_articulo($token, $permalink){
    global $global_apiserver;
    $opts = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
    $context = stream_context_create($opts);
    $to_return = [];

    $response = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$permalink, false, $context);
    $DATOS_ARTICULO = json_decode($response, true)["data"];
    // print_r($response);


    return $DATOS_ARTICULO;
  }

  ///articulo/secciones/
  function get_secciones_articulo($token, $ID){
    global $global_apiserver;
    $opts = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
    $context = stream_context_create($opts);
    $to_return = [];

    $response = file_get_contents($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$ID, false, $context);
    $SECCIONES_ARTICULO = json_decode($response, true)["data"];
    // print_r($response);


    return $SECCIONES_ARTICULO;
  }

  ?>