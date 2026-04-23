<?php
// error_reporting(E_ALL);
// ini_set("display_errors",1);
// ini_set('display_startup_errors', 1);

echo "<script>localStorage.removeItem('maurten-cupon-info');</script>";

if (!isset($_REQUEST["orden"]))
{
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

$orden_id = $_REQUEST["orden"];
$id_usuario_sesion = $_SESSION["id_usuario"] ?? 0;
$id_usuario_url = $_REQUEST["id_usuario"] ?? null;
$uuid = $_REQUEST["uuid"] ?? null;
$metodo_pago = $_REQUEST["metodo"] ?? 'card';
// Priorizar id_usuario de la URL, si no existe usar el de la sesión
$id_usuario = ($id_usuario_url && $id_usuario_url != '0' && $id_usuario_url != 'null') ? $id_usuario_url : $id_usuario_sesion;

// Si el usuario está logueado pero no hay id_usuario en la URL, redirigir para agregarlo
if($id_usuario && $id_usuario != 0 && !isset($_REQUEST["id_usuario"]))
{
    $url_params = "orden=" . $orden_id . "&id_usuario=" . $id_usuario;
    if($uuid)
    {
        $url_params .= "&uuid=" . $uuid;
    }
    echo "<script>window.location.replace('./payment?" . $url_params . "');</script>";
    exit;
}

// Configuración y datos del pedido
$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . "\r\n"
    ]
];

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($response, true);

// Construir URL del carrito manteniendo ambos parámetros si existen
$url_carrito = $global_apiserver . '/public/nodum/pedido/carrito_completo/?id_orden=' . $orden_id;
if($id_usuario && $id_usuario != 0)
{
    $url_carrito .= '&id_usuario=' . $id_usuario;
}
if($uuid)
{
    $url_carrito .= '&uuid=' . $uuid;
}

// Obtener los datos del carrito
$response_carrito = file_get_contents($url_carrito, false, $context);
$carrito_data = json_decode($response_carrito, true);

if(isset($carrito_data['response']) && $carrito_data['response'] === 'error')
{
    // Si hay error y el usuario está logueado, intentar validar por correo
    if($id_usuario && $id_usuario != 0)
    {
        $email_usuario = $_SESSION["usuario"] ?? null;
        if($email_usuario)
        {
            // Llamar a endpoint que valida por correo
            $url_validacion = $global_apiserver . '/public/nodum/pedido/validar_por_correo/?id_orden=' . $orden_id . '&email=' . urlencode($email_usuario) . '&id_usuario=' . $id_usuario;
            $response_validacion = file_get_contents($url_validacion, false, $context);
            $validacion_data = json_decode($response_validacion, true);
            
            if(isset($validacion_data['response']) && $validacion_data['response'] === 'success')
            {
                // El correo coincide, intentar obtener el carrito nuevamente
                $response_carrito = file_get_contents($url_carrito, false, $context);
                $carrito_data = json_decode($response_carrito, true);
                
                // Si aún hay error, redirigir al inicio
                if(isset($carrito_data['response']) && $carrito_data['response'] === 'error')
                {
                    echo "<script>window.location.replace('./inicio');</script>";
                    exit;
                }
            }
            else
            {
                // El correo no coincide o hay otro error
                echo "<script>window.location.replace('./inicio');</script>";
                exit;
            }
        }
        else
        {
            echo "<script>window.location.replace('./inicio');</script>";
            exit;
        }
    }
    else
    {
        // Usuario no logueado, redirigir al inicio
        echo "<script>window.location.replace('./inicio');</script>";
        exit;
    }
}

// Validar estatus del pedido y redirigir si es necesario
if(isset($carrito_data['response']) && $carrito_data['response'] === 'success' && isset($carrito_data['data']['ESTATUS']))
{
    $estatus = $carrito_data['data']['ESTATUS'];
    
    // Construir URL base con parámetros
    $url_base = "orden=" . $orden_id;
    if($id_usuario && $id_usuario != 0)
    {
        $url_base .= "&id_usuario=" . $id_usuario;
    }
    if($uuid)
    {
        $url_base .= "&uuid=" . $uuid;
    }
    
    // Redirigir según estatus (solo si NO es BORRADOR)
    if($estatus === 'ENTREGADO' || $estatus === 'ENVIADO' || $estatus === 'PREPARANDO')
    {
        echo "<script>window.location.replace('./payment-success?" . $url_base . "');</script>";
        exit;
    }
    elseif($estatus === 'PENDIENTE')
    {
        echo "<script>window.location.replace('./payment-pending?" . $url_base . "');</script>";
        exit;
    }
    elseif($estatus === 'CANCELADO')
    {
        echo "<script>window.location.replace('./payment-rejected?" . $url_base . "');</script>";
        exit;
    }
}

// Datos del carrito
$carrito_de_compra = $carrito_data["data"];
$info_carrito = $carrito_de_compra["INFO_CARRITO"];
$info_comprador = $carrito_de_compra["INFO_COMPRADOR"];
$info_dirreccion = $carrito_de_compra["INFO_DIRECCION"];
$tarjetas_regalo_info = $carrito_de_compra["TARJETAS_REGALO_INFO"] ?? null;
$notificacion = $carrito_de_compra["INFO_COMPRADOR"]["NOTIFICACION"];
$subtotal = $carrito_de_compra["SUBTOTAL"];
$descuento = $carrito_de_compra["DESCUENTO"] ?? 0.00;
$costoEnvio = $carrito_de_compra["COSTO_ENVIO_ORIGINAL"] ?? ($carrito_de_compra["COSTO_ENVIO"] ?? 0.00);
$total = ($subtotal + $costoEnvio - $descuento);
$cupon_info = $carrito_de_compra["CUPON_INFO"] ?? null;

// Validar si el pedido contiene productos agotados

$tiene_agotados = false;
$nombres_agotados = [];

foreach($info_carrito as $p)
{
    if(isset($p["PRODUCTO_AGOTADO"]) && intval($p["PRODUCTO_AGOTADO"]) === 1)
    {
        $tiene_agotados = true;
        $nombres_agotados[] = ($p["SKU"] ?? "")." - ".($p["NOMBRE_PRODUCTO"] ?? "");
    }
}

if($tiene_agotados)
{
    echo "<div class='container mt-4'><div class='alert alert-danger'>Tu pedido contiene productos agotados: ".htmlentities(implode(", ", $nombres_agotados)).". Por favor crea un nuevo pedido.</div></div>";
}

$es_cupon_especifico = false;
if (isset($cupon_info) && $cupon_info['VENTAS_PRODUCTOS'] === 'Productos' && isset($cupon_info['PRODUCTOS_APLICABLES']))
{
    $es_cupon_especifico = true;
}

$descuento = $carrito_de_compra["DESCUENTO"] ?? 0.00;
$total = ($subtotal + $costoEnvio - $descuento);

$es_cupon_100_porcentaje = ($cupon_info && $cupon_info['TIPO'] === 'Porcentaje' && floatval($cupon_info['VALOR']) == 100);
$es_tarjeta_regalo = ($cupon_info && isset($cupon_info['ES_TARJETA_REGALO']) && intval($cupon_info['ES_TARJETA_REGALO']) === 1);

$total = round($total, 2);

if ($total <= 0.01 && ($es_cupon_100_porcentaje || $es_tarjeta_regalo))
{
    $webhook_opts = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json\r\n",
            "content" => ""
        ]
    ];

    $webhook_context = stream_context_create($webhook_opts);
    $webhook_url = $global_apiserver . '/webhook/mp_ecommerce/notificaciones/openpay/maurten/?orden=' . $orden_id . '&uuid=' . $uuid;
    
    $webhook_raw_response = @file_get_contents($webhook_url, false, $webhook_context);
    
    $webhook_response = json_decode($webhook_raw_response, true);
    
   if($webhook_response && isset($webhook_response['response']) && $webhook_response['response'] === 'success')
   {
        $url_success = './payment-success?orden=' . $orden_id;
        if($id_usuario && $id_usuario != 0)
        {
            $url_success .= '&id_usuario=' . $id_usuario;
        }
        if($uuid)
        {
            $url_success .= '&uuid=' . $uuid;
        }
        echo "<script>window.location.replace('" . $url_success . "');</script>";
        exit;
    }
    else
    {
        $url_failure = './payment-failure?orden=' . $orden_id;
        if($id_usuario && $id_usuario != 0)
        {
            $url_failure .= '&id_usuario=' . $id_usuario;
        }
        if($uuid)
        {
            $url_failure .= '&uuid=' . $uuid;
        }
        echo "<script>window.location.replace('" . $url_failure . "');</script>";
        exit;
    }
}
else if ($es_cupon_100_porcentaje && $costoEnvio > 0)
{
    $total = $costoEnvio;
    $descuento = $subtotal;

    $webhook_opts = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json\r\n",
            "content" => ""
        ]
    ];

    $webhook_context = stream_context_create($webhook_opts);
    $webhook_url = $global_apiserver . '/webhook/mp_ecommerce/notificaciones/openpay/maurten/?orden=' . $orden_id . '&uuid=' . $uuid;
    $webhook_response = file_get_contents($webhook_url, false, $webhook_context);

    $webhook_response = json_decode($webhook_response, true);
    if($webhook_response['response'] === 'success')
    {
        $url_success = './payment-success?orden=' . $orden_id;
        if($id_usuario && $id_usuario != 0)
        {
            $url_success .= '&id_usuario=' . $id_usuario;
        }
        if($uuid)
        {
            $url_success .= '&uuid=' . $uuid;
        }
        echo "<script>window.location.replace('" . $url_success . "');</script>";
        exit;
    }
    else
    {
        $url_failure = './payment-failure?orden=' . $orden_id;
        if($id_usuario && $id_usuario != 0)
        {
            $url_failure .= '&id_usuario=' . $id_usuario;
        }
        if($uuid)
        {
            $url_failure .= '&uuid=' . $uuid;
        }
        echo "<script>window.location.replace('" . $url_failure . "');</script>";
        exit;
    }
}
else if ($es_tarjeta_regalo && $cupon_info && floatval($cupon_info['VALOR']) >= $subtotal && $costoEnvio > 0)
{
    $valor_tarjeta = floatval($cupon_info['VALOR']);
    $excedente_sobre_subtotal = $valor_tarjeta - $subtotal;
    
    if($excedente_sobre_subtotal >= $costoEnvio)
    {
        $webhook_opts = [
            "http" => [
                "method" => "POST",
                "header" => "Content-Type: application/json\r\n",
                "content" => ""
            ]
        ];

        $webhook_context = stream_context_create($webhook_opts);
        $webhook_url = $global_apiserver . '/webhook/mp_ecommerce/notificaciones/openpay/maurten/?orden=' . $orden_id . '&uuid=' . $uuid;
        $webhook_response = file_get_contents($webhook_url, false, $webhook_context);

        $webhook_response = json_decode($webhook_response, true);
        if($webhook_response['response'] === 'success')
        {
            $url_success = './payment-success?orden=' . $orden_id;
            if($id_usuario && $id_usuario != 0)
            {
                $url_success .= '&id_usuario=' . $id_usuario;
            }
            if($uuid)
            {
                $url_success .= '&uuid=' . $uuid;
            }
            echo "<script>window.location.replace('" . $url_success . "');</script>";
            exit;
        }
        else
        {
            $url_failure = './payment-failure?orden=' . $orden_id;
            if($id_usuario && $id_usuario != 0)
            {
                $url_failure .= '&id_usuario=' . $id_usuario;
            }
            if($uuid)
            {
                $url_failure .= '&uuid=' . $uuid;
            }
            echo "<script>window.location.replace('" . $url_failure . "');</script>";
            exit;
        }
    }
    else
    {
        $total = $costoEnvio - $excedente_sobre_subtotal;
        $descuento = $subtotal + $excedente_sobre_subtotal;
    }
}

if ($total <= 0.01)
{
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

// Openpay
require '../../functions/vendor/openpaylib/vendor/autoload.php';

use Openpay\Data\Openpay;

Openpay::setId($config["OpenPayMerchantId"]["VALUE"]);
Openpay::setApiKey($config["OpenPayPrivateKey"]["VALUE"]);
Openpay::setCountry("MX");

$ip_address = $_SERVER['HTTP_CLIENT_IP'] ??
              $_SERVER['HTTP_X_FORWARDED_FOR'] ??
              $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

$openpay = Openpay::getInstance($config["OpenPayMerchantId"]["VALUE"], $config["OpenPayPrivateKey"]["VALUE"], "MX", $ip_address);

$environment = $config["OpenPayUrl"]["VALUE"];

if($config["OpenPayUrl"]["VALUE"] == "https://sandbox-api.openpay.mx/v1/")
{
    Openpay::setSandboxMode(true);
}
else
{
    Openpay::setSandboxMode(false);
}


$nombrePlano = trim(preg_replace('/\s+/', ' ', (string)($info_comprador["NOMBRE"] ?? "")));
$partes = $nombrePlano !== "" ? explode(' ', $nombrePlano) : [];
$payerName = $partes[0] ?? "Cliente";
$payerSurname = (count($partes) > 1) ? trim(implode(' ', array_slice($partes, 1))) : "N/A";
if($payerSurname === "")
{
    $payerSurname = "N/A";
}

$telefono = null;
if(!empty($info_comprador["TELEFONO"]))
{
    $telefono = preg_replace('/\D+/', '', $info_comprador["TELEFONO"]);
}

$customer = [
    'name'         => $payerName,
    'last_name'    => $payerSurname,
    'phone_number' => $telefono,
    'email'        => $info_comprador["EMAIL"] ?? null,
];

if (!empty($info_dirreccion["CODIGO_POSTAL"]))
{
    $truncar_linea = function($texto, $max = 50)
    {
        return mb_substr(trim($texto), 0, $max);
    };

    $partes_line1 = array_filter([
        $info_dirreccion["CALLE"] ?? "",
        $info_dirreccion["CALLE_1"] ?? "",
        $info_dirreccion["CALLE_2"] ?? ""
    ]);
    $line1 = $truncar_linea(implode(" ", $partes_line1), 50);

    $partes_line2 = [];
    if(!empty($info_dirreccion["NUMERO_EXTERNO"]))
    {
        $partes_line2[] = "Ext. " . $info_dirreccion["NUMERO_EXTERNO"];
    }
    if(!empty($info_dirreccion["NUMERO_INTERNO"]))
    {
        $partes_line2[] = "Int. " . $info_dirreccion["NUMERO_INTERNO"];
    }
    if(!empty($info_dirreccion["COLONIA"]))
    {
        $partes_line2[] = $info_dirreccion["COLONIA"];
    }
    $line2 = $truncar_linea(implode(" ", $partes_line2), 50);

    $partes_line3 = array_filter([
        $info_dirreccion["REFERENCIAS"] ?? "",
        $info_dirreccion["INDICACIONES"] ?? ""
    ]);
    $line3 = $truncar_linea(implode(" ", $partes_line3), 50);

    $customer['address'] = [
        'line1' => $line1,
        'line2' => $line2,
        'line3' => $line3,
        'postal_code' => $info_dirreccion["CODIGO_POSTAL"],
        'state' => $info_dirreccion["ESTADO"],
        'city' => $info_dirreccion["MUNICIPIO"],
        'country_code' => 'MX'
    ];
}

$redirectOk_params = "orden={$orden_id}";
if($id_usuario && $id_usuario != 0)
{
    $redirectOk_params .= "&id_usuario={$id_usuario}";
}
if($uuid)
{
    $redirectOk_params .= "&uuid={$uuid}";
}
$redirectOk = ($config["PaymentSuccessLink"]["VALUE"] ?? './payment-success') . "?" . $redirectOk_params;

$redirectError_params = "orden={$orden_id}";
if($id_usuario && $id_usuario != 0)
{
    $redirectError_params .= "&id_usuario={$id_usuario}";
}
if($uuid)
{
    $redirectError_params .= "&uuid={$uuid}";
}
$redirectError = ($config["PaymentFailureLink"]["VALUE"] ?? './payment-failure'). "?" . $redirectError_params;

$redirectPending_params = "orden={$orden_id}";
if($id_usuario && $id_usuario != 0)
{
    $redirectPending_params .= "&id_usuario={$id_usuario}";
}
if($uuid)
{
    $redirectPending_params .= "&uuid={$uuid}";
}
$redirectPending = ($config["PaymentPendingLink"]["VALUE"] ?? './payment-pending'). "?" . $redirectPending_params;

$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
if(strlen($user_agent) > 200)
{
    $user_agent = substr($user_agent, 0, 200);
}
$registration_date = $info_dirreccion["FECHA_CREACION"] ?? $info_comprador["FECHA_CREACION"] ?? date('Y-m-d H:i:s');

$esCupon100ConEnvio = ($cupon_info && $cupon_info['TIPO'] === 'Porcentaje' && floatval($cupon_info['VALOR']) == 100 && $costoEnvio > 0);

if ($esCupon100ConEnvio)
{
    $total = $costoEnvio;
    $descuento = $subtotal;
}

$webhook_url = $global_apiserver . '/webhook/mp_ecommerce/notificaciones/maurten/';

$descripcion_detallada = "Pedido {$orden_id} - ";
$productos_descripcion = [];

if ($esCupon100ConEnvio)
{
    $descripcion_detallada .= "Costo de envío (descuento 100% aplicado)";
}
else
{
    foreach ($info_carrito as $producto)
    {
        $precio_final = floatval($producto["PRECIO_REFERENCIA"]);

        if ($es_cupon_especifico)
        {
            if (in_array($producto['ID_PRODUCTO'], $cupon_info['PRODUCTOS_APLICABLES']))
            {
                $subtotal_productos_elegibles = 0;
                foreach ($info_carrito as $prod)
                {
                    if (in_array($prod['ID_PRODUCTO'], $cupon_info['PRODUCTOS_APLICABLES']))
                    {
                        $subtotal_productos_elegibles += floatval($prod["CANTIDAD"]) * floatval($prod["PRECIO_REFERENCIA"]);
                    }
                }
                $factor_descuento = ($descuento > 0 && $subtotal_productos_elegibles > 0) ? 
                                   1 - ($descuento / $subtotal_productos_elegibles) : 1.0;
                $precio_final = $precio_final * $factor_descuento;
            }
        }
        else
        {
            if($es_tarjeta_regalo_payment)
            {
                $descuento_subtotal_aplicar = min($valor_cupon_payment, $subtotal);
                $factor_descuento = ($descuento_subtotal_aplicar > 0 && $subtotal > 0) ? 1 - ($descuento_subtotal_aplicar / $subtotal) : 1.0;
            }
            else
            {
                $factor_descuento = ($descuento > 0 && $subtotal > 0) ? 1 - ($descuento / $subtotal) : 1.0;
            }
            $precio_final = $precio_final * $factor_descuento;
        }

        $productos_descripcion[] = $producto["NOMBRE_PRODUCTO"] . " x" . $producto["CANTIDAD"] . " ($" . number_format($precio_final, 2) . ")";
    }
    $descripcion_detallada .= implode(", ", $productos_descripcion);
}

$chargeRequest = [
    'method'       => $metodo_pago,
    'amount'       => round((float)$total, 2),
    'description'  => $descripcion_detallada,
    'order_id'     => "orden-{$orden_id}",
    'customer'     => $customer,
    'send_email'   => false,
    'confirm'      => false,
];

if($metodo_pago === 'card')
{
    $chargeRequest['redirect_url'] = $redirectOk;
}
elseif($metodo_pago === 'store')
{
    $chargeRequest['due_date'] = date('Y-m-d', strtotime('+3 days'));
}

$chargeRequest['metadata'] = [
    'ip_address' => $ip_address,
    'user_agent' => $user_agent,
    'uuid' => $uuid,
    'id_usuario' => (string)$id_usuario,
    'registration_date' => $registration_date,
    'external_reference' => "orden-{$orden_id}",
    'notification_url' => $webhook_url,
    'shipping_cost' => number_format((float)$costoEnvio, 2, '.', ''),
    'discount_amount' => number_format((float)$descuento, 2, '.', ''),
    'subtotal' => number_format((float)$subtotal, 2, '.', ''),
    'coupon_type' => $cupon_info ? $cupon_info['TIPO'] : 'none',
    'coupon_specific_products' => $es_cupon_especifico ? 'yes' : 'no',
    'coupon_value' => $cupon_info ? $cupon_info['VALOR'] : '0',
    'coupon_name' => $cupon_info ? $cupon_info['CODIGO'] : 'none',
    'coupon_id' => $cupon_info ? (string)$cupon_info['ID'] : 'none',
    'payment_method' => $metodo_pago
];

$openpay_error = null;
$payment_url = null;
$payment_reference = null;
$payment_barcode_url = null;

// Verificar si ya existe una transacción para esta orden
$opts_check = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . "\r\n"
    ]
];

$context_check = stream_context_create($opts_check);
$response_check = file_get_contents($global_apiserver . '/public/nodum/pedido/check_existing_transaction/?id_orden=' . $orden_id, false, $context_check);
$existing_transaction = json_decode($response_check, true);

if(isset($existing_transaction['response']) && $existing_transaction['response'] === 'success' && !empty($existing_transaction['data']['REFERENCIA_PAGO']))
{
    // Ya existe una transacción, usar la URL existente
    $openpay_transaction_id = $existing_transaction['data']['REFERENCIA_PAGO'];

    // Obtener la URL de pago de la transacción existente
    try {
        $existing_charge = $openpay->charges->get($openpay_transaction_id);

        if($metodo_pago === 'card')
        {
            $payment_url = $existing_charge->payment_method->url ?? null;
            if(!$payment_url)
            {
                $openpay_error = "No se pudo obtener la URL de pago de la transacción existente";
            }
        }
        elseif($metodo_pago === 'store')
        {
            $payment_reference = $existing_charge->payment_method->reference ?? null;
            $payment_barcode_url = $existing_charge->payment_method->barcode_url ?? null;
            if(!$payment_reference)
            {
                $openpay_error = "No se pudo obtener la referencia de pago en efectivo de la transacción existente";
            }
        }
    }
    catch(Throwable $e)
    {
        $openpay_error = "Error al obtener la transacción existente: " . $e->getMessage();

        $opts_log_errores = [
            "http" => [
                "method" => "POST",
                "header" => "token: " . $token . "\r\n",
                "content" => json_encode([
                    "codigo" => "MAURTEN-000001",
                    "tipo_error" => "OBTENER URL DE PAGO",
                    "descripcion" => $openpay_error . " - " . $uuid . " - " . $orden_id . " - " . $e->getMessage() . " - " . $openpay_transaction_id,
                    "ruta_servicio" => "POST::/public/nodum/soporte_log_errores/",
                    "ubicacion_archivo" => "payment.php",
                ])
            ]
        ];

        $context_log_errores = stream_context_create($opts_log_errores);
        $response_log_errores = file_get_contents($global_apiserver . '/public/nodum/soporte_log_errores/', false, $context_log_errores);
    }
}
else
{
    try
    {
        if(empty($customer['email']))
        {
            throw new Exception("El email del cliente es requerido");
        }

        if(empty($customer['phone_number']) || strlen($customer['phone_number']) < 10)
        {
            throw new Exception("El teléfono del cliente es requerido y debe tener al menos 10 dígitos");
        }

        if(empty($chargeRequest['amount']) || $chargeRequest['amount'] <= 0)
        {
            throw new Exception("El monto del cargo debe ser mayor a cero");
        }

        $charge = $openpay->charges->create($chargeRequest);
        
        if(!$charge)
        {
            throw new Exception("Openpay no devolvió un objeto de cargo válido");
        }

        $openpay_transaction_id = $charge->id ?? null;

        if(!$openpay_transaction_id)
        {
            error_log("Openpay: No se obtuvo transaction_id para orden {$orden_id}. Respuesta: " . json_encode($charge));
            throw new Exception("No se pudo obtener el ID de transacción de Openpay");
        }

        if($metodo_pago === 'card')
        {
            $payment_url = $charge->payment_method->url ?? null;
            if(!$payment_url)
            {
                error_log("Openpay: payment_method->url no presente para orden {$orden_id}. Transaction ID: {$openpay_transaction_id}");
                $openpay_error = "No se pudo generar la URL de pago";
            }
        }
        elseif($metodo_pago === 'store')
        {
            $payment_reference = $charge->payment_method->reference ?? null;
            $payment_barcode_url = $charge->payment_method->barcode_url ?? null;
            if(!$payment_reference)
            {
                error_log("Openpay: referencia de pago en efectivo no presente para orden {$orden_id}. Transaction ID: {$openpay_transaction_id}");
                $openpay_error = "No se pudo generar la referencia de pago en efectivo";
            }
        }

        if($openpay_transaction_id)
        {
            $update_opts = [
                "http" => [
                    "method" => "POST",
                    "header" => "token: " . $token . "\r\n",
                    "content" => json_encode([
                        "id_orden" => $orden_id,
                        "openpay_transaction_id" => $openpay_transaction_id,
                        "uuid" => $uuid
                    ])
                ]
            ];

            $update_context = stream_context_create($update_opts);
            $update_response = file_get_contents($global_apiserver . '/public/nodum/pedido/update_openpay_transaction_id/', false, $update_context);
        }
    }
    catch(Throwable $e)
    {
        $openpay_error = $e->getMessage();
        $error_trace = $e->getTraceAsString();
        
        error_log("Openpay error en orden {$orden_id}: {$openpay_error}");
        error_log("Openpay error trace: {$error_trace}");
        error_log("Openpay request data: " . json_encode($chargeRequest));

        if(strpos($openpay_error, 'order_id has already been processed') !== false || strpos($openpay_error, 'already been processed') !== false)
        {
            try
            {
                $charges_list = $openpay->charges->getList([
                    'order_id' => "orden-{$orden_id}"
                ]);

                if(!empty($charges_list) && count($charges_list) > 0)
                {
                    $existing_charge = $charges_list[0];
                    $openpay_transaction_id = $existing_charge->id ?? null;

                    if($openpay_transaction_id)
                    {
                        if($metodo_pago === 'card')
                        {
                            $payment_url = $existing_charge->payment_method->url ?? null;
                            if(!$payment_url)
                            {
                                $openpay_error = "No se pudo obtener la URL de pago de la transacción existente";
                            }
                            else
                            {
                                $openpay_error = null;
                            }
                        }
                        elseif($metodo_pago === 'store')
                        {
                            $payment_reference = $existing_charge->payment_method->reference ?? null;
                            $payment_barcode_url = $existing_charge->payment_method->barcode_url ?? null;
                            if(!$payment_reference)
                            {
                                $openpay_error = "No se pudo obtener la referencia de pago en efectivo de la transacción existente";
                            }
                            else
                            {
                                $openpay_error = null;
                            }
                        }

                        if($openpay_transaction_id && !$openpay_error)
                        {
                            $update_opts = [
                                "http" => [
                                    "method" => "POST",
                                    "header" => "token: " . $token . "\r\n",
                                    "content" => json_encode([
                                        "id_orden" => $orden_id,
                                        "openpay_transaction_id" => $openpay_transaction_id,
                                        "uuid" => $uuid
                                    ])
                                ]
                            ];

                            $update_context = stream_context_create($update_opts);
                            $update_response = file_get_contents($global_apiserver . '/public/nodum/pedido/update_openpay_transaction_id/', false, $update_context);
                        }
                    }
                    else
                    {
                        $openpay_error = "Se encontró una transacción existente pero no se pudo obtener su ID";
                    }
                }
                else
                {
                    $openpay_error = "Openpay reporta que el order_id ya fue procesado, pero no se encontró la transacción";
                }
            }
            catch(Throwable $e2)
            {
                $openpay_error = "Error al recuperar la transacción existente: " . $e2->getMessage();
                error_log("Error al recuperar transacción existente para orden {$orden_id}: " . $e2->getMessage());
            }
        }
        elseif(strpos($openpay_error, 'customer') !== false)
        {
            $openpay_error = "Error: Información del comprador inválida. Por favor, verifica tus datos.";
        }
        elseif(strpos($openpay_error, 'amount') !== false)
        {
            $openpay_error = "Error: Monto inválido en el pedido.";
        }
        elseif(strpos($openpay_error, 'card') !== false)
        {
            $openpay_error = "Error: Información de tarjeta inválida.";
        }
        else
        {
            $openpay_error = "Error al procesar el pago. Por favor, intenta nuevamente. " . $e->getMessage();
        }

        if($openpay_error)
        {
            $opts_log_errores = [
                "http" => [
                    "method" => "POST",
                    "header" => "token: " . $token . "\r\n",
                    "content" => json_encode([
                        "codigo" => "MAURTEN-000002",
                        "tipo_error" => "GENERAR URL DE PAGO",
                        "descripcion" => "Orden: {$orden_id} | UUID: {$uuid} | Error: {$e->getMessage()} | Request: " . json_encode($chargeRequest) . " | Trace: " . substr($error_trace, 0, 1000),
                        "ruta_servicio" => "POST::/public/nodum/soporte_log_errores/",
                        "ubicacion_archivo" => "payment.php",
                    ])
                ]
            ];

            $context_log_errores = stream_context_create($opts_log_errores);
            $response_log_errores = file_get_contents($global_apiserver . '/public/nodum/soporte_log_errores/', false, $context_log_errores);
        }
    }
}
?>

<script>
function verificarYProcederPago(ordenId, uuid, idUsuario, paymentUrl, metodoPago)
{
    const btn = event.target.closest('.btn-pago-principal');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verificando...';
    
    const token = '<?= $token ?>';
    const apiserver = '<?= $global_apiserver ?>';
    const maxReintentos = 3;
    let intento = 0;
    
    fetch(apiserver + '/public/nodum/pedido/log_intento_pago/', {
        method: 'POST',
        headers: {
            'token': token,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id_orden: ordenId,
            uuid: uuid
        })
    }).catch(error => {
    });
    
    function verificarYCrear()
    {
        fetch(apiserver + '/public/nodum/pedido/check_existing_transaction/?id_orden=' + ordenId, {
            headers: {
                'token': token
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.response === 'success' && data.data && data.data.REFERENCIA_PAGO)
            {
                window.location.href = paymentUrl;
            }
            else
            {
                intento++;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando transacción... (Intento ' + intento + '/' + maxReintentos + ')';
                
                fetch(apiserver + '/public/nodum/pedido/create_transaction/', {
                    method: 'POST',
                    headers: {
                        'token': token,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_orden: ordenId,
                        uuid: uuid,
                        id_usuario: idUsuario,
                        metodo_pago: metodoPago
                    })
                })
                .then(response => {
                    if(!response.ok)
                    {
                        throw new Error('HTTP error! status: ' + response.status);
                    }
                    return response.text().then(text => {
                        try
                        {
                            return JSON.parse(text);
                        }
                        catch(e)
                        {
                            throw new Error('Respuesta no es JSON válido: ' + text.substring(0, 200));
                        }
                    });
                })
                .then(result => {
                    if(result.response === 'success' && result.data && result.data.payment_url)
                    {
                        window.location.href = result.data.payment_url;
                    }
                    else if(intento < maxReintentos)
                    {
                        setTimeout(() => {
                            verificarYCrear();
                        }, 1000);
                    }
                    else
                    {
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recargando página...';
                        window.location.reload();
                    }
                })
                .catch(error => {
                    if(intento < maxReintentos)
                    {
                        setTimeout(() => {
                            verificarYCrear();
                        }, 1000);
                    }
                    else
                    {
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recargando página...';
                        window.location.reload();
                    }
                });
            }
        })
        .catch(error => {
            if(intento < maxReintentos)
            {
                setTimeout(() => {
                    verificarYCrear();
                }, 1000);
            }
            else
            {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recargando página...';
                window.location.reload();
            }
        });
    }
    
    verificarYCrear();
}
</script>

<style>
    .realizar-pago {
        display: flex;
        justify-content: center;
        margin: 2rem 0;
        flex-direction: column;
        align-items: center;
    }
    
    .btn-pago-principal {
        background: #000000;
        border: 2px solid #000000;
        color: white;
        font-size: 1.2rem;
        font-weight: bold;
        padding: 1rem 3rem;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
        animation: pulse-payment 2s infinite;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        display: inline-block;
        white-space: nowrap;
    }
    
    .btn-pago-principal::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-pago-principal:hover::before {
        left: 100%;
    }
    
    .btn-pago-principal:hover {
        background: #333333;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
        text-decoration: none;
        animation: none;
    }
    
    @keyframes pulse-payment {
        0% {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
        50% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.7), 0 0 0 10px rgba(0, 0, 0, 0.1);
        }
        100% {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
    }
    
    .btn-pago-principal i {
        margin-right: 10px;
        font-size: 1.3rem;
    }

    .payment-info-container {
        width: 100%;
        max-width: 600px;
    }

    .payment-info-container .alert {
        text-align: left;
    }

    .reference-box {
        text-align: center;
    }

    .payment-details p {
        font-size: 1rem;
        color: #333;
    }
    
</style>

<body class="payment">
    <div class="page-wrapper">
        <main>
            <!-- breadcrumb-area-start -->
            <div class="breadcrumb-area  " style="background-image:url(assets/img/bg/carrito.png)">
                <div class="container">
                    <div class="js-slick-carousel u-slick">
                        <div class="js-slide">
                            <div class="col-xl-12">
                                <div class="breadcrumb-wrapper pt-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200">
                                    <div class="breadcrumb-text">
                                        <h1>Resumen del pedido</h1>
                                        <h4>Revisa los detalles del pedido antes de proceder al pago</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- breadcrumb-area-end -->

            <!-- Start of PageContent -->
            <div class="page-content mb-10 pb-2">
                <div class="card border">
                    <!-- End of Order Success -->
                    <h4 style="font-weight: 600;">Detalles de pedido</h4>
                    <div class="row pb-2">
                        <div class="col-lg-3 d-flex  align-items-center flex-column">
                            <label>Número de pedido</label>
                            <strong><?= $_REQUEST["orden"] ?></strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Fecha</label>
                            <strong><?= date_format(date_create($info_comprador["FECHA_CREACION"] ?? date('Y-m-d')), "d/m/Y") ?></strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Total</label>
                            <strong>$<?= number_format($total, 2, '.', ',') ?></strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Método de pago</label>
                            <strong>Openpay</strong>
                        </div>
                    </div>

                    <!-- End of Order View -->
                    <div class="order-details-wrapper mb-5 ">
                        <table class="order-table col-12">
                            <thead>
                                <tr>
                                    <th>Productos</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($info_carrito as $producto): ?>
                                    <?php $es_agotado = isset($producto["PRODUCTO_AGOTADO"]) && intval($producto["PRODUCTO_AGOTADO"]) === 1; ?>
                                    <tr <?= $es_agotado ? "style='background:#fff3f3;'" : "" ?>>
                                        <td>
                                            <a><?= $producto["NOMBRE_PRODUCTO"] ?></a>
                                            <?php if($es_agotado): ?>
                                                <span style="color:#d9534f;font-weight:bold;margin-left:8px;">agotado</span>
                                            <?php endif; ?>
                                            <br>
                                            <label>Cantidad: <?= $producto["CANTIDAD"] ?></label><span style="padding-left: 2rem;"><label>Precio unitario: $<?= number_format(floatval($producto["PRECIO_REFERENCIA"]), 2) ?></label></span>
                                         </td>
                                         <td>$<?= number_format(intval($producto["CANTIDAD"]) * floatval($producto["PRECIO_REFERENCIA"]), 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <hr>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                 <tr>
                                     <th>Subtotal:</th>
                                     <td>$<?= number_format($subtotal, 2, '.', ',') ?></td>
                                 </tr>
                                <?php if($cupon_info && isset($cupon_info['CODIGO'])): ?>
                                <tr>
                                    <th>Cupón aplicado:</th>
                                    <td><strong style="color:#000000;"><?= htmlspecialchars($cupon_info['CODIGO']) ?></strong></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <th>Descuento:</th>
                                    <td>
                                        <?php 
                                        if($cupon_info && isset($cupon_info['VALOR_ORIGINAL'])):
                                            $valor_cupon_mostrar = floatval($cupon_info['VALOR_ORIGINAL']);
                                            if($cupon_info['TIPO'] === 'Porcentaje'):
                                                echo '-'.number_format($valor_cupon_mostrar, 2, '.', ',').'%';
                                            else:
                                                echo '-$'.number_format($valor_cupon_mostrar, 2, '.', ',');
                                            endif;
                                        else:
                                            echo '-$'.number_format($descuento, 2, '.', ',');
                                        endif;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Envío:</th>
                                    <td> <?php 
                                        echo $costoEnvio > 0
                                            ? '$'.number_format($costoEnvio, 2, '.', ',')
                                            : '<span style="color:green">¡Envío gratuito!</span>';
                                    ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <hr>
                                    </td>
                                </tr>
                                <tr class="total">
                                    <th class="border-no">Total:</th>
                                    <td class="border-no">$<?= number_format($total, 2,'.', ',') ?></td>
                                </tr>
                                
                            </tfoot>
                        </table>
                    </div>
                    <!-- START of Account Address -->

                    <!-- End of Account Address -->
                    <?php if(!$tiene_agotados): ?>
                        <div class="realizar-pago">
                            <?php if($openpay_error): ?>
                                <div class="alert alert-danger text-center">
                                    <i class="fas fa-exclamation-triangle"></i> Error al procesar el pago: <?= htmlspecialchars($openpay_error) ?>
                                    <br><small>Por favor, intenta nuevamente o contacta a soporte.</small>
                                </div>
                            <?php elseif($metodo_pago === 'card' && $payment_url): ?>
                                <button type="button" onclick="verificarYProcederPago('<?= $orden_id ?>', '<?= $uuid ?>', '<?= $id_usuario ?>', '<?= htmlspecialchars($payment_url, ENT_QUOTES) ?>', '<?= $metodo_pago ?>')" class="btn-pago-principal">
                                    <i class="fas fa-credit-card"></i> Realizar el Pago con Tarjeta
                                </button>
                            <?php elseif($metodo_pago === 'store' && $payment_reference): ?>
                                <div class="payment-info-container">
                                    <div class="store-payment-card">
                                        <div class="store-payment-header">
                                            <h4>Pago en efectivo</h4>
                                        </div>
                                        <div class="store-payment-body">
                                            <p class="store-payment-instructions">Presenta esta referencia en cualquier tienda afiliada para completar tu pago en efectivo.</p>
                                            <div class="store-payment-link-box">
                                                <i class="fas fa-store"></i>
                                                <div>
                                                    <strong>Consulta las tiendas afiliadas:</strong>
                                                    <a href="https://www.paynet.com.mx/" target="_blank" class="paynet-link">
                                                        <i class="fas fa-external-link-alt"></i> https://www.paynet.com.mx/
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="store-payment-reference-box" id="store-payment-ticket">
                                                <label>Referencia de pago:</label>
                                                <h2 class="reference-number"><?= $payment_reference ?></h2>
                                                <div class="store-payment-amount">
                                                    <span>Monto a pagar:</span>
                                                    <strong>$<?= number_format($total, 2, '.', ',') ?> MXN</strong>
                                                </div>
                                                <?php if($payment_barcode_url): ?>
                                                    <div class="store-payment-barcode">
                                                        <img src="<?= $payment_barcode_url ?>" alt="Código de barras">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="store-payment-actions">
                                                <button onclick="imprimirTicketEfectivo()" class="btn-store-payment-action btn-print">
                                                    <i class="fas fa-print"></i> Imprimir ticket
                                                </button>
                                                <button onclick="descargarTicketEfectivo()" class="btn-store-payment-action btn-download">
                                                    <i class="fas fa-download"></i> Descargar ticket
                                                </button>
                                            </div>
                                            <div class="store-payment-alert">
                                                <i class="fas fa-info-circle"></i>
                                                <div>
                                                    <strong>Tiendas afiliadas:</strong>
                                                    <p>Consulta las tiendas afiliadas donde puedes realizar tu pago visitando: <a href="https://www.paynet.com.mx/" target="_blank" style="color: #007bff; text-decoration: underline;">www.paynet.com.mx</a></p>
                                                </div>
                                            </div>
                                            <div class="store-payment-alert">
                                                <i class="fas fa-clock"></i>
                                                <div>
                                                    <strong>Importante:</strong>
                                                    <p>Tienes 3 días para realizar el pago. Una vez realizado, tu pedido será procesado automáticamente.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-circle"></i> No se pudo generar la información de pago
                                    <br><small>Por favor, intenta nuevamente.</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="realizar-pago">
                            <a class="btn-pago-indisponible" aria-disabled="true"><i class="fas fa-ban"></i> No disponible: hay productos agotados</a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card border mt-5 col-12" id="orderdetails">
                    <div class="order-details-wrapper mb-5">
                        <h4 class="" style="font-weight: 600;">Detalles de envío</h4>
                        <div class="row flex-column flex-md-row ">
                            <?php if ($tarjetas_regalo_info && !empty($tarjetas_regalo_info["NOMBRE_DESTINATARIO"])): ?>
                            <div class="card border col-md-5 col-12 mb-3 mb-md-0">
                                <div class="card-body">
                                    <table class="order-table">
                                        <tbody>
                                            <tr>
                                                <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                    Datos del destinatario:
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nombre:</th>
                                                <td style="text-align: left;"><?= htmlspecialchars($tarjetas_regalo_info["NOMBRE_DESTINATARIO"]) ?></td>
                                            </tr>
                                            <tr>
                                                <th>Correo:</th>
                                                <td style="text-align: left;"><?= htmlspecialchars($tarjetas_regalo_info["EMAIL_DESTINATARIO"]) ?></td>
                                            </tr>
                                            <?php if (!empty($tarjetas_regalo_info["MENSAJE"])): ?>
                                            <tr>
                                                <th>Mensaje:</th>
                                                <td style="text-align: left;"><?= htmlspecialchars($tarjetas_regalo_info["MENSAJE"]) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="card border <?= ($tarjetas_regalo_info && !empty($tarjetas_regalo_info["NOMBRE_DESTINATARIO"])) ? 'col-md-6' : 'col-md-12' ?> col-12">
                                <div class="card-body">
                                    <table class="order-table">
                                        <tbody>
                                            <?php if (!empty($info_dirreccion["CALLE"]) && !empty($info_dirreccion["NUMERO_EXTERNO"])): ?>
                                                <tr>
                                                    <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                        Datos del Envío:
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th>Nombre:</th>
                                                    <td style="text-align: left;"><?= $info_comprador["NOMBRE"] ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Dirección:</th>
                                                    <td style="text-align: left;">
                                                        <?php
                                                        $partes_direccion = [];

                                                        if(!empty($info_dirreccion["CALLE"]))
                                                        {
                                                            $partes_direccion[] = $info_dirreccion["CALLE"];
                                                        }

                                                        if(!empty($info_dirreccion["NUMERO_EXTERNO"]))
                                                        {
                                                            $partes_direccion[] = "No. " . $info_dirreccion["NUMERO_EXTERNO"];
                                                        }

                                                        if(!empty($info_dirreccion["NUMERO_INTERNO"]))
                                                        {
                                                            $partes_direccion[] = "Int. " . $info_dirreccion["NUMERO_INTERNO"];
                                                        }

                                                        if (!empty($info_dirreccion["COLONIA"])) {
                                                            $partes_direccion[] = "Col. " . $info_dirreccion["COLONIA"];
                                                        }

                                                        if (!empty($info_dirreccion["MUNICIPIO"])) {
                                                            $partes_direccion[] = $info_dirreccion["MUNICIPIO"];
                                                        }

                                                        if (!empty($info_dirreccion["ESTADO"])) {
                                                            $partes_direccion[] = $info_dirreccion["ESTADO"];
                                                        }

                                                        if (!empty($info_dirreccion["CODIGO_POSTAL"])) {
                                                            $partes_direccion[] = "C.P. " . $info_dirreccion["CODIGO_POSTAL"];
                                                        }

                                                        if (!empty($info_dirreccion["CALLE_1"])) {
                                                            $partes_direccion[] = "Entre " . $info_dirreccion["CALLE_1"];
                                                        }

                                                        if (!empty($info_dirreccion["CALLE_2"])) {
                                                            $partes_direccion[] = "y " . $info_dirreccion["CALLE_2"];
                                                        }

                                                        if (!empty($info_dirreccion["REFERENCIAS"])) {
                                                            $partes_direccion[] = "Ref: " . $info_dirreccion["REFERENCIAS"];
                                                        }
                                                        if (!empty($info_dirreccion["INDICACIONES"])) {
                                                            $partes_direccion[] = "Ind: " . $info_dirreccion["INDICACIONES"];
                                                        }
                                                        echo implode(", ", $partes_direccion);
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Teléfono:</th>
                                                    <td style="text-align: left;"><?= $info_comprador["TELEFONO"] ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Correo:</th>
                                                    <td style="text-align: left;"><?= $info_comprador["EMAIL"] ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if (empty($info_dirreccion["CALLE"]) && empty($info_dirreccion["NUMERO_EXTERNO"])): ?>
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                                Datos del Envío:
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th>Nombre:</th>
                                                            <td style="text-align: left;"><?= $info_comprador["NOMBRE"] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Teléfono:</th>
                                                            <td style="text-align: left;"><?= $info_comprador["TELEFONO"] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Correo:</th>
                                                            <td style="text-align: left;"><?= $info_comprador["EMAIL"] ?></td>
                                                        </tr>

                                                    </tbody>
                                                </table>

                                            <?php endif; ?>


                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <!-- End of PageContent -->

        </main>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function imprimirTicketEfectivo() {
            window.print();
        }

        function descargarTicketEfectivo() {
            const ticket = document.getElementById('store-payment-ticket');
            const referencia = '<?= $payment_reference ?>';
            const monto = '<?= number_format($total, 2, '.', ',') ?>';
            const ordenId = '<?= $orden_id ?>';
            
            const contenedor = document.createElement('div');
            contenedor.style.position = 'fixed';
            contenedor.style.left = '-9999px';
            contenedor.style.top = '0';
            contenedor.style.width = '800px';
            contenedor.style.padding = '40px';
            contenedor.style.backgroundColor = '#ffffff';
            
            contenedor.innerHTML = `
                <div style="border: 4px solid #000000; border-radius: 15px; padding: 40px; background: #ffffff; font-family: Arial, sans-serif;">
                    <div style="text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid #000000;">
                        <h1 style="color: #000000; margin: 10px 0; font-size: 36px; font-weight: 400;">PAGO EN EFECTIVO</h1>
                        <p style="color: #666666; margin: 10px 0; font-size: 18px;">Orden #${ordenId}</p>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 30px; border-radius: 12px; margin: 30px 0; text-align: center; border: 3px solid #000000;">
                        <div style="color: #666666; font-size: 18px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">
                            Referencia de Pago
                        </div>
                        <div style="color: #000000; font-size: 48px; font-weight: 900; letter-spacing: 5px; font-family: 'Courier New', monospace; margin: 20px 0;">
                            ${referencia}
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; background: #f8f9fa; padding: 20px 30px; border-radius: 10px; margin: 30px 0; border: 2px solid #000000;">
                        <span style="color: #666666; font-size: 20px; font-weight: 600;">Monto a Pagar:</span>
                        <span style="color: #000000; font-size: 24px; font-weight: bold;">$${monto} MXN</span>
                    </div>
                    
                    <?php if($payment_barcode_url): ?>
                    <div style="text-align: center; margin: 30px 0; padding: 30px; background: #ffffff; border-radius: 10px; border: 2px solid #e0e0e0;">
                        <img src="<?= $payment_barcode_url ?>" style="max-width: 100%; width: 100%; height: auto; min-height: 150px; object-fit: contain;">
                    </div>
                    <?php endif; ?>
                    
                    <div style="background: #f0f8ff; border: 3px solid #007bff; border-radius: 10px; padding: 25px; margin: 30px 0; text-align: center;">
                        <div style="color: #000000; font-size: 20px; font-weight: 700; margin-bottom: 10px;">
                            <i class="fas fa-store" style="color: #007bff; margin-right: 10px;"></i>Consulta las tiendas afiliadas
                        </div>
                        <div style="color: #000000; font-size: 24px; font-weight: 700; word-break: break-all;">
                            <a href="https://www.paynet.com.mx/" target="_blank" style="color: #000000 !important; text-decoration: underline;">https://www.paynet.com.mx/</a>
                        </div>
                    </div>
                    
                    <div style="background: #f8f9fa; border: 3px solid #000000; border-radius: 10px; padding: 25px; margin: 30px 0;">
                        <h3 style="color: #000000; margin-top: 0; font-size: 22px; font-weight: 600;">⏰ Instrucciones Importantes</h3>
                        <div style="color: #333333; font-size: 16px; line-height: 1.8;">
                            <p style="margin: 12px 0;"><strong>1.</strong> Consulta las tiendas afiliadas en: <a href="https://www.paynet.com.mx/" target="_blank" style="color: #000000 !important; text-decoration: underline; font-weight: 600;">www.paynet.com.mx</a></p>
                            <p style="margin: 12px 0;"><strong>2.</strong> Acude a cualquier tienda afiliada</p>
                            <p style="margin: 12px 0;"><strong>3.</strong> Indica al cajero que realizarás un pago de servicio</p>
                            <p style="margin: 12px 0;"><strong>4.</strong> Proporciona la referencia de pago o muestra el código de barras</p>
                            <p style="margin: 12px 0;"><strong>5.</strong> Realiza el pago en efectivo</p>
                            <p style="margin: 15px 0; font-weight: bold;">⚠️ Importante: Tienes 3 días para realizar el pago. Una vez realizado, tu pedido será procesado automáticamente.</p>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e0e0e0; color: #666666; font-size: 14px;">
                        <p style="margin: 5px 0;">Maurten México</p>
                        <p style="margin: 5px 0;">Ticket generado el <?= date('d/m/Y H:i') ?></p>
                    </div>
                </div>
            `;
            
            document.body.appendChild(contenedor);
            
            html2canvas(contenedor, {
                backgroundColor: '#ffffff',
                scale: 2,
                logging: false,
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = `ticket-pago-efectivo-orden-${ordenId}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                document.body.removeChild(contenedor);
            }).catch(error => {
                console.error('Error al generar imagen:', error);
                document.body.removeChild(contenedor);
                alert('Hubo un error al descargar el ticket. Por favor, intenta imprimirlo.');
            });
        }
    </script>

</body>