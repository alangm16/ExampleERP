<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "public/libros";

// =============== GET CONFIGURACIONES DE INSTANCIA =====================
$router->map('GET', "$entidad/config/", function() {
    global $database, $INSTANCIA; // $INSTANCIA debe contener tu ID de instancia actual

    // Traer solo los registros de esta instancia
    $configs = $database->select(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE", "DESCRIPCION"], 
        ["ID_INSTANCIA" => $INSTANCIA]   
    );

    // Responder en JSON
    echo json_encode([
        "response" => "success",
        "data" => $configs
    ]);
}, 'get_instancia_config');


// =============== GET USUARIOS, LISTA DE USUARIOS =====================
$router->map('GET', "$entidad/usuarios/", function() {
    global $database, $INSTANCIA;

    if (!$INSTANCIA) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Instancia no definida"
        ]));
        return;
    }

    try {
        $data = $database->select(
            "TBL_CUSTOM_LIBROS_USUARIOS",
            [
                "ID",
                "NOMBRE_USUARIO",
                "EMAIL",
                "CALLE",
                "NUMERO_INTERIOR",
                "NUMERO_EXTERIOR",
                "COLONIA",
                "MUNICIPIO",
                "CIUDAD",
                "ESTADO",
                "CODIGO_POSTAL",
                "PAIS",
                "REFERENCIAS",
                "TELEFONO",
                "ARCHIVADO",
                "FECHA_CREACION",
                "FECHA_ACTUALIZACION"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $response = [
            "response" => "success",
            "data" => $data
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error al obtener usuarios: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_get_libros_usuarios");

// =============== GET PLANS, LISTA DE PLANES =====================
$router->map('GET', "$entidad/planes/", function() {
    global $database, $INSTANCIA;

    if (!$INSTANCIA) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Instancia no definida"
        ]));
        return;
    }

    try {
        $data = $database->select(
            "TBL_CUSTOM_LIBROS_PLANES",
            [
                "ID",
                "NOMBRE_PLAN",
                "LEYENDA",
                "DESCRIPCION_PLAN",
                "PRECIO_MES",
                "PRECIO_BASE",
                "PRECIO_PLAN",
                "DURACION_MESES",
                "MESES_GRATIS",
                "FECHA_ACTUALIZACION"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );
        $response = [
            "response" => "success",
            "data" => $data
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error al obtener planes: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_get_libros_planes");

// =============== POST USUARIOS, CREAR USUARIO =====================
$router->map('POST', "$entidad/usuarios/", function() {
    global $database, $INSTANCIA;

    if (!$INSTANCIA) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Instancia no definida"
        ]));
        return;
    }

    $body = file_get_contents("php://input");
    $input = json_decode($body, true);

    if (!$input || !isset($input["user_name"]) || !isset($input["email"])) {
        $response = [
            "response" => "error",
            "message" => "Datos incompletos"
        ];
        print_r(json_encode($response));
        return;
    }

    $nombreCompleto = trim($input["user_name"] . " " . ($input["user_last_name"] ?? ""));

    try {
        $id = $database->insert("TBL_CUSTOM_LIBROS_USUARIOS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE_USUARIO" => $nombreCompleto,
            "EMAIL" => $input["email"],
            "CALLE" => $input["calle"] ?? null,
            "NUMERO_INTERIOR" => $input["numero_interior"] ?? null,
            "NUMERO_EXTERIOR" => $input["numero_exterior"] ?? null,
            "COLONIA" => $input["colonia"] ?? null,
            "MUNICIPIO" => $input["municipio"] ?? null,
            "CIUDAD" => $input["ciudad"] ?? ($input["city"] ?? null),
            "ESTADO" => $input["estado"] ?? ($input["state"] ?? null),
            "CODIGO_POSTAL" => $input["codigo_postal"] ?? null,
            "PAIS" => $input["pais"] ?? null,
            "REFERENCIAS" => $input["references"] ?? null,
            "TELEFONO" => $input["phone"] ?? null
        ]);

        $userId = $database->id();
        $response = [
            "response" => "success",
            "message" => "Usuario creado correctamente",
            "user_id" => $userId
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "No se pudo crear el usuario. " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_post_libros_usuarios");

// =============== POST SUBSCRIPTIONS =====================
$router->map('POST', "$entidad/suscripciones/", function() {
    global $database, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data["user_id"]) || !isset($data["plan_id"])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetros incompletos"
        ]);
        return;
    }

    $user_id = (int)$data["user_id"];
    $plan_id = (int)$data["plan_id"];
    $extras  = $data["extras"] ?? [];

    $usuario = $database->get("TBL_CUSTOM_LIBROS_USUARIOS", "*", [
        "ID" => $user_id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $plan = $database->get("TBL_CUSTOM_LIBROS_PLANES", "*", [
        "ID" => $plan_id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    if (!$plan) {
        echo json_encode([
            "response" => "error",
            "message" => "Plan no encontrado"
        ]);
        return;
    }

    $monto_total = (float)$plan["PRECIO_PLAN"];

    foreach ($extras as $extra) {
        $extra_id = (int)$extra["extra_id"];
        $cantidad = (int)$extra["cantidad"];

        $extraData = $database->get("TBL_CUSTOM_LIBROS_EXTRAS", "*", [
            "ID" => $extra_id,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);
        if ($extraData) {
            $monto_total += ((float)$extraData["PRECIO_EXTRA"]) * $cantidad;
        }
    }

    $input_start = null;
    if (isset($data['start_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['start_date'])) {
        $input_start = $data['start_date'];
    }

    $today = date("Y-m-d");
    if ($input_start && strtotime($input_start) < strtotime($today)) {
        $input_start = $today;
    }

    // Default to today if not provided
    $inicio = $input_start ?? $today;

    // calcular final sumando duración en meses a la fecha de inicio
    $duracion = (int)$plan["DURACION_MESES"];
    // strtotime with +N months relative to $inicio
    $final_ts = strtotime($inicio . " +$duracion months");
    $final = date("Y-m-d", $final_ts);

    // ✅ CORREGIR: Generar referencia externa ANTES del insert
    $referencia_externa = "LIB_" . time();

    // Validar referencia única
    $existe_referencia = $database->has("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
        "REFERENCIA_EXTERNA" => $referencia_externa
    ]);
    if ($existe_referencia) {
        // Regenerar referencia única
        $referencia_externa = "LIBROS_" . time() . rand(1000, 9999);
    }

    // Insertar suscripción (STATUS pendiente) - se activará cuando MP confirme pago
    $insert_result = $database->insert("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $user_id,
        "ID_PLAN" => $plan_id,
        "INICIO_SUSCRIPCION" => $inicio,
        "FINAL_SUSCRIPCION" => $final,
        "PROXIMO_COBRO" => $inicio,
        "STATUS" => "Pendiente",
        "REFERENCIA_EXTERNA" => $referencia_externa,
        "HASH_REFERENCIA" => hash('sha256', $referencia_externa)
    ]);

    // Usar $database->id() para obtener el ID real
    if ($insert_result) {
        $subscription_id = $database->id();
        echo json_encode([
            "response" => "success",
            "subscription_id" => $subscription_id,
            "monto_total" => $monto_total,
            "fecha_inicio" => $inicio,
            "fecha_final" => $final,
            "status" => "Pendiente"
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "No se pudo crear la suscripción"
        ]);
    }
}, $entidad . "_post_subscriptions");

// =============== POST MERCADO PAGO =====================
$router->map('POST', "$entidad/pagar/", function() {
    global $database, $INSTANCIA;

    require_once __DIR__ . '/../../common/mercadopagolib/vendor/autoload.php';

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data["subscription_id"]) || !isset($data["monto_total"])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetros incompletos"
        ]);
        return;
    }

    $monto_total = (float)$data["monto_total"];

    // ===== Obtener configuración desde la BD =====
    $config_rows = $database->select(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE"],
        ["ID_INSTANCIA" => $INSTANCIA]
    );

    $config = [];
    foreach ($config_rows as $row) {
        $config[$row["KEY"]] = $row["VALUE"];
    }

    $required_keys = ["AccessToken", "PaymentSuccessLink", "PaymentFailureLink", "PaymentPendingLink"];
    foreach ($required_keys as $key) {
        if (!isset($config[$key])) {
            echo json_encode([
                "response" => "error",
                "message" => "Falta la configuración: $key"
            ]);
            return;
        }
    }

    try {
        \MercadoPago\SDK::setAccessToken($config['AccessToken']);

        $preference = new \MercadoPago\Preference();

        $item = new \MercadoPago\Item();
        $item->title = "Suscripción de libros";
        $item->quantity = 1;
        $item->unit_price = $monto_total;

        $preference->items = [$item];

        $preference->back_urls = [
            "success" => $config['PaymentSuccessLink'],
            "failure" => $config['PaymentFailureLink'],
            "pending" => $config['PaymentPendingLink']
        ];

        $preference->auto_return = "approved";
        $preference->external_reference = $data["subscription_id"];
        $preference->save();

        if (!$preference->id || !$preference->init_point) {
            throw new Exception("No se pudo crear la preferencia correctamente");
        }

        echo json_encode([
            "response" => "success",
            "init_point" => $preference->init_point,
            "preference_id" => $preference->id,
            "subscription_id" => $data["subscription_id"]
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Error al crear la preferencia: " . $e->getMessage()
        ]);
    }
}, $entidad . "_post_pagar");

// =============== POST MERCADO PAGO PAGOS RECURRENTES =====================
$router->map('POST', "$entidad/recurrente/", function() {
    global $database, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    // Validación de parámetros
    if (!$data || !isset($data["monto"]) || !isset($data["descripcion"]) || !isset($data["subscription_id"])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetros incompletos. Se necesitan: monto, descripcion y subscription_id"
        ]);
        return;
    }

    $subscription_id = intval($data['subscription_id']);
    
    // ✅ AGREGAR DEBUG: Log de los datos recibidos
    error_log("=== ENDPOINT RECURRENTE ===");
    error_log("Subscription ID recibido: " . $subscription_id);
    error_log("Instancia: " . $INSTANCIA);
    error_log("Datos completos: " . json_encode($data, JSON_PRETTY_PRINT));

    // Obtener la REFERENCIA_EXTERNA de la suscripción
    $suscripcion = $database->get("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
        "REFERENCIA_EXTERNA"
    ], [
        "ID" => $subscription_id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    // ✅ AGREGAR DEBUG: Log de la búsqueda
    error_log("Resultado de búsqueda de suscripción: " . json_encode($suscripcion));

    if (!$suscripcion) {
        // ✅ AGREGAR DEBUG: Log de suscripciones disponibles
        $todas_suscripciones = $database->select("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
            "ID", "REFERENCIA_EXTERNA", "STATUS"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);
        
        error_log("Suscripciones disponibles en la instancia: " . json_encode($todas_suscripciones, JSON_PRETTY_PRINT));
        
        echo json_encode([
            "response" => "error",
            "message" => "La suscripción especificada no existe",
            "debug" => [
                "subscription_id_buscado" => $subscription_id,
                "instancia" => $INSTANCIA,
                "suscripciones_disponibles" => $todas_suscripciones
            ]
        ]);
        return;
    }

    $monto = (float)$data["monto"];
    $descripcion = $data["descripcion"];
    $frecuencia = isset($data["frecuencia"]) ? (int)$data["frecuencia"] : 1;
    $tipo_frecuencia = isset($data["tipo_frecuencia"]) ? $data["tipo_frecuencia"] : "months";
    $repetitions = isset($data["repetitions"]) ? (int)$data["repetitions"] : null;
    $subscription_id = isset($data['subscription_id']) ? intval($data['subscription_id']) : null;
    $start_date_raw = isset($data['start_date']) ? $data['start_date'] : null;

    // ===== Obtener configuración desde la BD =====
    $config_rows = $database->select(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE"],
        ["ID_INSTANCIA" => $INSTANCIA]
    );

    $config = [];
    foreach ($config_rows as $row) {
        $config[$row["KEY"]] = $row["VALUE"];
    }

    // Validar que existan las claves necesarias
    $required_keys = ["AccessToken", "PaymentSuccessLink", "PaymentFailureLink", "PaymentPendingLink"];
    foreach ($required_keys as $key) {
        if (!isset($config[$key])) {
            echo json_encode([
                "response" => "error",
                "message" => "Falta la configuración: $key"
            ]);
            return;
        }
    }

    try {
        // Construir back_urls incluyendo subscription_id si viene
        $successUrl = $config['PaymentSuccessLink'];
        $failureUrl = $config['PaymentFailureLink'];
        $pendingUrl = $config['PaymentPendingLink'];

        if ($subscription_id) {
            $sep = (strpos($successUrl, '?') === false) ? '?' : '&';
            $successUrl .= $sep . "subscription_id={$subscription_id}";
            $sep = (strpos($failureUrl, '?') === false) ? '?' : '&';
            $failureUrl .= $sep . "subscription_id={$subscription_id}";
            $sep = (strpos($pendingUrl, '?') === false) ? '?' : '&';
            $pendingUrl .= $sep . "subscription_id={$subscription_id}";
        }

        // Preparar datos del plan recurrente
        $auto_recurring = [
            "frequency" => $frecuencia,
            "frequency_type" => $tipo_frecuencia,
            "transaction_amount" => $monto,
            "currency_id" => "MXN",
            "repetitions" => $repetitions
        ];

        if ($start_date_raw && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date_raw)) {
            $auto_recurring['start_date'] = $start_date_raw;
        }

        $plan_data = [
            "reason" => $descripcion,
            "auto_recurring" => $auto_recurring,
            "back_url" => $successUrl,
            "status" => "active",
            "external_reference" => $suscripcion["REFERENCIA_EXTERNA"]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/preapproval_plan");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($plan_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $config['AccessToken']
        ]);

        $plan_response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_error($ch)) {
            throw new Exception("Error cURL: " . curl_error($ch));
        }
        curl_close($ch);

        $plan_result = json_decode($plan_response, true);

        if ($http_code === 201 && isset($plan_result['id'])) {
            // Guardar el MP_PREAPPROVAL_ID en la suscripción
            $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
                "MP_PLAN_ID" => $plan_result['id']
            ], [
                "ID" => $subscription_id
            ]);
            
            error_log("✅ MP_PLAN_ID guardado: " . $plan_result['id']);
        }

        // Init point del plan
        $init_point = $plan_result['init_point'] ?? $plan_result['sandbox_init_point'] ?? null;

        if ($start_date_raw && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date_raw)) {
            // Calcular PROXIMO_COBRO = start_date + duración del plan
            $proximo_cobro_ts = strtotime($start_date_raw. " +$frecuencia months");
            $proximo_cobro = date('Y-m-d', $proximo_cobro_ts);
            
            // Actualizar suscripción con PROXIMO_COBRO
            if ($subscription_id) {
                $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
                    "PROXIMO_COBRO" => $proximo_cobro,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ], [
                    "ID" => $subscription_id
                ]);
            }
        }


        echo json_encode([
            "response" => "success",
            "plan_id" => $plan_result['id'],
            "init_point" => $init_point,
            "monto" => $monto,
            "descripcion" => $descripcion,
            "reason" => $descripcion,
            "external_reference" => $suscripcion["REFERENCIA_EXTERNA"],
            "auto_recurring" => $auto_recurring,
            "back_url" => $successUrl,
            "status" => "active",
            "message" => "Plan creado. Use el init_point para que el usuario complete el pago con su tarjeta"
        ]);

    } catch (Exception $e) {
        error_log("Error al crear plan recurrente: " . $e->getMessage());

        echo json_encode([
            "response" => "error",
            "message" => "Error: " . $e->getMessage()
        ]);
    }
}, $entidad . "_post_recurrente");

// =============== POST EMAIL CONFIRMACION SUSCRIPCION =====================
$router->map('POST', "$entidad/email_confirmacion_suscripcion/", function() {
    global $database, $INSTANCIA, $mailjet, $mailjet_resources;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data["subscription_id"])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetros incompletos"
        ]);
        return;
    }

    $subscription_id = (int)$data["subscription_id"];

    $suscripcion = $database->get(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        [
            "[>]TBL_CUSTOM_LIBROS_USUARIOS" => ["ID_USUARIO" => "ID"],
            "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.INICIO_SUSCRIPCION",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.FINAL_SUSCRIPCION",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.PROXIMO_COBRO",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.STATUS",
            "TBL_CUSTOM_LIBROS_USUARIOS.NOMBRE_USUARIO",
            "TBL_CUSTOM_LIBROS_USUARIOS.EMAIL",
            "TBL_CUSTOM_LIBROS_USUARIOS.CALLE",
            "TBL_CUSTOM_LIBROS_USUARIOS.NUMERO_INTERIOR",
            "TBL_CUSTOM_LIBROS_USUARIOS.NUMERO_EXTERIOR",
            "TBL_CUSTOM_LIBROS_USUARIOS.COLONIA",
            "TBL_CUSTOM_LIBROS_USUARIOS.MUNICIPIO",
            "TBL_CUSTOM_LIBROS_USUARIOS.CIUDAD",
            "TBL_CUSTOM_LIBROS_USUARIOS.ESTADO",
            "TBL_CUSTOM_LIBROS_USUARIOS.CODIGO_POSTAL",
            "TBL_CUSTOM_LIBROS_USUARIOS.PAIS",
            "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN",
            "TBL_CUSTOM_LIBROS_PLANES.DESCRIPCION_PLAN",
            "TBL_CUSTOM_LIBROS_PLANES.PRECIO_PLAN"
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID" => $subscription_id,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ARCHIVADO" => 0
        ]
    );

    if (!$suscripcion) {
        echo json_encode([
            "response" => "error",
            "message" => "Suscripción no encontrada"
        ]);
        return;
    }

    $config_rows = $database->select(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE"],
        ["ID_INSTANCIA" => $INSTANCIA]
    );
    try {

        $proximo_cobro_raw = $suscripcion['PROXIMO_COBRO'] ?: $suscripcion['INICIO_SUSCRIPCION'];
        $proximo_cobro = date('d/m/Y', strtotime($proximo_cobro_raw));

        $body = [
            'Messages' => [
                [
                    'From' => [ 'Email' => 'contacto@librosquetellegan.mx', 'Name' => 'Libros Que Te Llegan' ],
                    'To' => [ 
                        [ 'Email' => $suscripcion['EMAIL'] ]
                    ],
                    'TemplateID' => 7320735,
                    'TemplateLanguage' => true,
                    'Subject' => 'Confirmación de suscripción - Libros Que Te Llegan',
                    'Variables' => [
                        'leyenda_plan' => 'Suscripción creada',
                        'nombre_receptor' => $suscripcion['NOMBRE_USUARIO'],
                        'mensaje_suscripcion' => 'Tu suscripción ha sido creada, pero no se cobrará hasta el día '.$proximo_cobro,
                        'tipo_plan' => $suscripcion['NOMBRE_PLAN'],
                        'descripcion_plan' => '<div style="line-height: 1.6;">' . 
                            str_replace("\n", '<br>', $suscripcion['DESCRIPCION_PLAN']) . 
                            '</div>',
                        'fecha_inicio' => date('d/m/Y', strtotime($suscripcion['INICIO_SUSCRIPCION'])),
                        'monto' => number_format((float)$suscripcion['PRECIO_PLAN'], 2, '.', ''),
                        'proximo_cobro' => $proximo_cobro,
                        'direccion' => $suscripcion['CALLE'] . ' ' . $suscripcion['NUMERO_EXTERIOR'] . ($suscripcion['NUMERO_INTERIOR'] ? ' Int. ' . $suscripcion['NUMERO_INTERIOR'] : '') . ', ' . $suscripcion['COLONIA'] . ', ' . $suscripcion['MUNICIPIO'] . ', ' . $suscripcion['CIUDAD'] . ', ' . $suscripcion['ESTADO'] . ', C.P. ' . $suscripcion['CODIGO_POSTAL'] . ', ' . $suscripcion['PAIS']
                    ],
                ]
            ]
        ];

        $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

        if ($response->success()) {
            echo json_encode([ 
                "response" => "success", 
                "message" => "Correo de confirmación enviado correctamente",
                "data" => [
                    "subscription_id" => $subscription_id,
                    "variables_enviadas" => [
                        'leyenda_plan' => 'Suscripción creada',
                        'nombre_receptor' => $suscripcion['NOMBRE_USUARIO'],
                        'mensaje_suscripcion' => 'Tu suscripción ha sido creada, pero no se cobrará hasta el día '.$proximo_cobro,
                        'tipo_plan' => $suscripcion['NOMBRE_PLAN'],
                        'descripcion_plan' => $suscripcion['DESCRIPCION_PLAN'],
                        'fecha_inicio' => date('d/m/Y', strtotime($suscripcion['INICIO_SUSCRIPCION'])),
                        'monto' => number_format((float)$suscripcion['PRECIO_PLAN'], 2, '.', ''),
                        'proximo_cobro' => $proximo_cobro,
                        'direccion' => $suscripcion['CALLE'] . ' ' . $suscripcion['NUMERO_EXTERIOR'] . ($suscripcion['NUMERO_INTERIOR'] ? ' Int. ' . $suscripcion['NUMERO_INTERIOR'] : '') . ', ' . $suscripcion['COLONIA'] . ', ' . $suscripcion['MUNICIPIO'] . ', ' . $suscripcion['CIUDAD'] . ', ' . $suscripcion['ESTADO'] . ', C.P. ' . $suscripcion['CODIGO_POSTAL'] . ', ' . $suscripcion['PAIS']
                    ]
                ]
            ]);
        } else {
            echo json_encode([ "response" => "error", "message" => "Error al enviar correo: ".json_encode($response->getData()) ]);
        }
    } catch (Exception $e) {
        echo json_encode([ "response" => "error", "message" => "Error al enviar correo: ".$e->getMessage() ]);
    }
}, $entidad . "_email_confirmacion_suscripcion");

// =============== GET DETALLE SUSCRIPCION =====================
$router->map('GET', "$entidad/suscripcion_detalle/", function() {
    global $database, $INSTANCIA;

    $subscription_id = $_REQUEST["subscription_id"];

    if (!$subscription_id) {
        echo json_encode([
            "response" => "error",
            "message" => "ID de suscripción requerido"
        ]);
        return;
    }

    try {
        $data = $database->get(
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
            [
                "[>]TBL_CUSTOM_LIBROS_USUARIOS" => ["ID_USUARIO" => "ID"],
                "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
            ],
            [
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID",
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.INICIO_SUSCRIPCION",
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.FINAL_SUSCRIPCION",
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.STATUS",
                "TBL_CUSTOM_LIBROS_USUARIOS.EMAIL",
                "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN",
                "TBL_CUSTOM_LIBROS_PLANES.DESCRIPCION_PLAN",
                "TBL_CUSTOM_LIBROS_PLANES.PRECIO_PLAN",
                "TBL_CUSTOM_LIBROS_PLANES.DURACION_MESES"
            ],
            [
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID" => $subscription_id,
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ARCHIVADO" => 0
            ]
        );

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "message" => "Suscripción no encontrada"
            ]);
            return;
        }

        echo json_encode([
            "response" => "success",
            "data" => $data
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Error al obtener suscripción: " . $e->getMessage()
        ]);
    }
}, $entidad . "_get_suscripcion_detalle");

// =============== POST CONTACTO =====================
$router->map('POST', "$entidad/contacto/", function() {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data["nombre"]) || !isset($data["email"]) || !isset($data["asunto"]) || !isset($data["mensaje"])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetros incompletos"
        ]);
        return;
    }

    try {
        $body = [
            'Messages' => [
                [
                    'From' => [ 'Email' => 'noreplay@clevertechnology.com.mx', 'Name' => 'Libros Que Te Llegan' ],
                    'To' => [ [ 'Email' => 'contacto@librosquetellegan.mx' ] ],
                    'TemplateID' => 7326559,
                    'TemplateLanguage' => true,
                    'Subject' => 'Nuevo mensaje de contacto desde el formulario de Libros Que Te Llegan - ' . $data["asunto"],
                    'Variables' => [
                        'nombre' => $data["nombre"],
                        'email' => $data["email"],
                        'asunto' => $data["asunto"],
                        'mensaje' => $data["mensaje"]
                    ],
                ]
            ]
        ];

        $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

        if ($response->success()) {
            echo json_encode([ 
                "response" => "success", 
                "message" => "Mensaje enviado correctamente" 
            ]);
        } else {
            echo json_encode([ 
                "response" => "error", 
                "message" => "Error al enviar mensaje: ".json_encode($response->getData()) 
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([ 
            "response" => "error", 
            "message" => "Error al enviar mensaje: ".$e->getMessage() 
        ]);
    }
}, $entidad . "_post_contacto");

// =============== GET VALIDAR SUSCRIPCION EXISTENTE =====================
$router->map('GET', "$entidad/validar_suscripcion_existente/", function() {
    global $database, $INSTANCIA;

    $email = $_REQUEST["email"];

    if (!$email) {
        echo json_encode([
            "response" => "error",
            "message" => "Email requerido"
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use (&$mensaje_error, $INSTANCIA, $email, &$suscripcion_existente) {

        // 1) Buscar usuario por email
        $usuario = $database->select("TBL_CUSTOM_LIBROS_USUARIOS", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "EMAIL" => $email
        ]);

        if (empty($usuario)) {
            $suscripcion_existente = null;
            return true;
        }

        $user_id = $usuario[0]["ID"];

        // 2) Traer todas las suscripciones del usuario y ordenar por FECHA_CREACION DESC
        $suscripciones = $database->select("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID_USUARIO" => $user_id,
            "ORDER" => ["FECHA_CREACION" => "DESC"]
        ]);

        // 3) Tomar la más reciente
        if (!empty($suscripciones)) {
            $suscripcion_existente = $suscripciones[0];
        } else {
            $suscripcion_existente = null;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "data" => $suscripcion_existente
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_validar_suscripcion_existente");

// =============== PUT USUARIOS, ACTUALIZAR USUARIO =====================
$router->map('PUT', "$entidad/usuarios/[i:id]/", function($id) {
    global $database, $INSTANCIA;

    $body = file_get_contents("php://input");
    $input = json_decode($body, true);

    if(!$input) {
        echo json_encode([
            "response" => "error",
            "message" => "Datos vacíos"
        ]);
        return;
    }

    // Solo campos permitidos
    $allowed = ["NOMBRE_USUARIO","EMAIL","CALLE","NUMERO_INTERIOR","NUMERO_EXTERIOR","COLONIA","MUNICIPIO","CIUDAD","ESTADO","CODIGO_POSTAL","PAIS","REFERENCIAS","TELEFONO"];
    $update = [];
    foreach($allowed as $k) {
        if(isset($input[$k])) $update[$k] = $input[$k];
    }

    if(empty($update)) {
        echo json_encode([
            "response" => "error",
            "message" => "No hay campos para actualizar"
        ]);
        return;
    }

    $exists = $database->has("TBL_CUSTOM_LIBROS_USUARIOS", [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    if(!$exists) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $database->update("TBL_CUSTOM_LIBROS_USUARIOS", $update, [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if($database->error()[1] > 0) {
        echo json_encode([
            "response" => "error",
            "message" => "No se pudo actualizar el usuario: ".$database->error()[2]
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message" => "Usuario actualizado",
        "user_id" => $id
    ]);
}, $entidad . "_put_libros_usuarios");

// =============== POST CANCELAR SUSCRIPCION =====================
$router->map('POST', "$entidad/cancelar_suscripcion/", function() {
    global $database, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data["subscription_id"])) {
        echo json_encode([
            "response" => "error",
            "message" => "ID de suscripción requerido"
        ]);
        return;
    }

    $subscription_id = (int)$data["subscription_id"];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $subscription_id, &$other_returns)
    {
        // Verificar que la suscripción existe
        $existe = $database->has("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $subscription_id
        ]);

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Suscripción no encontrada";
            $mensaje_error = "No se encontró la suscripción especificada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Actualizar status a "Cancelada"
        $data_update = $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
            "STATUS" => "Cancelada"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $subscription_id
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Suscripción cancelada!",
            "message" => "La suscripción ha sido cancelada correctamente",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al cancelar suscripción",
            "message" => $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_cancelar_suscripcion");

// =============== POST GENERAR ENVIO MENSUAL =====================
$router->map('POST', "$entidad/generar_envio_mensual/", function() {
    global $database, $INSTANCIA;
    
    $body = file_get_contents("php://input");
    $data = json_decode($body, true);
    
    $subscription_id = $data["subscription_id"];
    $mes_envio = $data["mes_envio"]; // YYYY-MM
    $libro_asignado = $data["libro_asignado"];
    
    // Verificar que la suscripción existe y está activa
    $suscripcion = $database->get("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", "*", [
        "ID" => $subscription_id,
        "ID_INSTANCIA" => $INSTANCIA,
        "STATUS" => "Activa",
        "ARCHIVADO" => 0
    ]);
    
    if (!$suscripcion) {
        echo json_encode([
            "response" => "error",
            "message" => "Suscripción no encontrada o no activa"
        ]);
        return;
    }
    
    // Verificar que no existe ya un envío para ese mes
    $envio_existente = $database->has("TBL_CUSTOM_LIBROS_ENVIOS", [
        "ID_SUSCRIPCION" => $subscription_id,
        "MES_ENVIO" => $mes_envio,
        "ARCHIVADO" => 0
    ]);
    
    if ($envio_existente) {
        echo json_encode([
            "response" => "error",
            "message" => "Ya existe un envío para este mes"
        ]);
        return;
    }
    
    // Crear el envío
    $envio_id = $database->insert("TBL_CUSTOM_LIBROS_ENVIOS", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_SUSCRIPCION" => $subscription_id,
        "MES_ENVIO" => $mes_envio,
        "LIBRO_ASIGNADO" => $libro_asignado,
        "STATUS_ENVIO" => "Pendiente"
    ]);
    
    echo json_encode([
        "response" => "success",
        "envio_id" => $database->id(),
        "message" => "Envío mensual creado correctamente"
    ]);
}, $entidad . "_generar_envio_mensual");

// =============== GET MONITOREO PAGOS FALLIDOS =====================
$router->map('GET', "$entidad/monitoreo_pagos_fallidos/", function() {
    global $database, $INSTANCIA;
    
    // Buscar suscripciones activas que deberían haberse cobrado pero no tienen pago
    $hoy = date('Y-m-d');
    $hace_3_dias = date('Y-m-d', strtotime('-3 days'));
    
    $suscripciones_problema = $database->select(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        [
            "[>]TBL_CUSTOM_LIBROS_USUARIOS" => ["ID_USUARIO" => "ID"],
            "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.PROXIMO_COBRO",
            "TBL_CUSTOM_LIBROS_USUARIOS.NOMBRE_USUARIO",
            "TBL_CUSTOM_LIBROS_USUARIOS.EMAIL",
            "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN"
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.STATUS" => "Activa",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.PROXIMO_COBRO[<=]" => $hace_3_dias,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ARCHIVADO" => 0
        ]
    );
    
    echo json_encode([
        "response" => "success",
        "data" => $suscripciones_problema,
        "total" => count($suscripciones_problema)
    ]);
});

// ====================== API PARA EL FLUJO DE CANCELACION ================== 
// ================ ENVIAR CORREO PARA LA CANCELACION DE LA SUSCRIPCION =================
$router->map('PUT', "$entidad/suscripciones/precancelar/", function() {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    // Obtener específicamente la configuración de rutaLibros
    $ruta_libros_config = $database->get(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        "VALUE",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => "rutaLibros"
        ]
    );

    $ruta_libros = $ruta_libros_config ?: 'https://librosquetellegan.mx';

    $config_row = $database->get(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE"],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => "MailjetTemplateCancelar"
        ]
    );

    if (!$data || !isset($data['email'])) {
        echo json_encode([
            "response" => "error",
            "message" => "Correo requerido"
        ]);
        return;
    }

    $email = trim($data['email']);

    $usuario = $database->get("TBL_CUSTOM_LIBROS_USUARIOS", [
        "ID", 
        "NOMBRE_USUARIO"
    ], [
        "ID_INSTANCIA" => $INSTANCIA,
        "EMAIL" => $email,
        "ARCHIVADO" => 0
    ]);

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $user_id = $usuario['ID'];

    $suscripcion = $database->get(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        [
            "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.FINAL_SUSCRIPCION",
            "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN",
            "TBL_CUSTOM_LIBROS_PLANES.PRECIO_PLAN"
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_USUARIO" => $user_id,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.STATUS" => ["Activa", "Pendiente"],
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ARCHIVADO" => 0
        ]
    );

    if (!$suscripcion) {
        echo json_encode([
            "response" => "error",
            "message" => "El usuario no tiene suscripciones activas"
        ]);
        return;
    }

    $subscription_id = $suscripcion['ID'];
    $template = json_decode($config_row['VALUE'], true);

    try {
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreplay@clevertechnology.com.mx',
                        'Name'  => 'Libros Que Te Llegan'
                    ],
                    'To' => [
                        [ 'Email' => $email ]
                    ],
                    'TemplateID' =>  (int)$template['template_id'], 
                    'TemplateLanguage' => true,
                    'Subject' => $template['asunto'],
                    
                    'Variables' => [
                        "nombre_receptor"   => $usuario['NOMBRE_USUARIO'],
                        "tipo_plan"         => $suscripcion['NOMBRE_PLAN'],
                        "fecha_cancelacion" => date('d-m-Y'),
                        "fin_periodo"       => date('d-m-Y', strtotime($suscripcion['FINAL_SUSCRIPCION'])),
                        "monto_ultimo_cobro"=> number_format((float)$suscripcion['PRECIO_PLAN'], 2, '.', ''),
                        "link" => $ruta_libros . "/cancelar-suscripcion?email=" . urlencode($email) . "&subscription_id=" . $subscription_id
                    ],
                ]
            ]
        ];

        $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

        if ($response->success()) {
            echo json_encode([
                "response" => "success",
                "subscription_id" => $subscription_id,
                "usuario" => $email,
                "message" => "Correo de confirmación enviado correctamente"
            ]);
        } else {
            echo json_encode([
                "response" => "error",
                "message" => "Error al enviar correo: " . json_encode($response->getData())
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Excepción al enviar correo: " . $e->getMessage()
        ]);
    }
}, $entidad . "_cancel_subscription_email");

// ================ CANCELAR SUSCRIPCION POR EMAIL Y ACTUALIZAR PAGOS =================
$router->map('PUT', "$entidad/suscripciones/cancelar/", function() {
    global $database, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if (!$data || !isset($data['email'])) {
        echo json_encode([
            "response" => "error",
            "message" => "Parámetro requerido: email"
        ]);
        return;
    }

    $email = trim($data['email']);

    // Obtener AccessToken de Mercado Pago
    $config_rows = $database->select("TBL_SUPERADMIN_INSTANCIA_CONFIG", ["KEY", "VALUE"], [
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    $config = [];
    foreach ($config_rows as $row) {
        $config[$row["KEY"]] = $row["VALUE"];
    }

    if (!isset($config['AccessToken'])) {
        echo json_encode([
            "response" => "error",
            "message" => "AccessToken de Mercado Pago no configurado"
        ]);
        return;
    }

    $MP_ACCESS_TOKEN = $config['AccessToken'];

    // Obtener usuario
    $usuario = $database->get("TBL_CUSTOM_LIBROS_USUARIOS", "*", [
        "ID_INSTANCIA" => $INSTANCIA,
        "EMAIL" => $email,
        "ARCHIVADO" => 0
    ]);

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $user_id = $usuario['ID'];

    // Obtener suscripciones activas o pendientes
    $suscripciones = $database->select("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", "*", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $user_id,
        "STATUS" => ["Activa", "Pendiente"],
        "ARCHIVADO" => 0
    ]);

    if (!$suscripciones) {
        echo json_encode([
            "response" => "error",
            "message" => "El usuario no tiene suscripciones activas o pendientes"
        ]);
        return;
    }

    $updated_ids = [];
    $errores_mp = [];

    foreach ($suscripciones as $suscripcion) {
        $pago = $database->get("TBL_CUSTOM_LIBROS_PAGOS", "*", [
            "ID_SUSCRIPCION" => $suscripcion['ID'],
            "ARCHIVADO" => 0
        ]);

        $mp_id = $pago['MP_PREAPPROVAL_ID'] ?? null;

        if ($mp_id) {
            $url = "https://api.mercadopago.com/preapproval/" . $mp_id;
            $payload = json_encode(["status" => "cancelled"]);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Authorization: Bearer $MP_ACCESS_TOKEN"
            ]);

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $resp_json = json_decode($response, true);

            if ($http_code >= 200 && $http_code < 300 && isset($resp_json['status']) && $resp_json['status'] === 'cancelled') {
                $fecha_actual = date("Y-m-d H:i:s");

                $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
                    "STATUS" => "Cancelada",
                    "FECHA_ACTUALIZACION" => $fecha_actual,
                    "USUARIO_ACTUALIZACION" => "sys"
                ], [
                    "ID" => $suscripcion['ID'],
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $database->update("TBL_CUSTOM_LIBROS_PAGOS", [
                    "STATUS" => "Cancelada",
                    "FECHA_ACTUALIZACION" => $fecha_actual,
                    "USUARIO_ACTUALIZACION" => "sys"
                ], [
                    "ID" => $pago['ID'],
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $updated_ids[] = $suscripcion['ID'];
            } else {
                $errores_mp[] = [
                    "id_suscripcion" => $suscripcion['ID'],
                    "mp_id" => $mp_id,
                    "error" => $resp_json ?: $response
                ];
            }
        } else {
            $errores_mp[] = [
                "id_suscripcion" => $suscripcion['ID'],
                "error" => "No tiene MP_PREAPPROVAL_ID"
            ];
        }
    }

    echo json_encode([
        "response" => "success",
        "usuario" => $email,
        "updated_subscriptions" => $updated_ids,
        "errores_mp" => $errores_mp
    ]);
}, $entidad . "_update_subscription_status_email");

// ================ OBTENER DATOS ESPECÍFICOS DE SUSCRIPCIÓN POR EMAIL=================
$router->map('GET', "$entidad/suscripciones/detalle/", function() {
    global $database, $INSTANCIA;

    $email = $_REQUEST['email'] ?? null;

    if (!$email) {
        echo json_encode([
            "response" => "error",
            "message" => "Correo requerido"
        ]);
        return;
    }

    $usuario = $database->get("TBL_CUSTOM_LIBROS_USUARIOS", [
        "ID", 
        "NOMBRE_USUARIO"
    ], [
        "ID_INSTANCIA" => $INSTANCIA,
        "EMAIL" => $email,
        "ARCHIVADO" => 0
    ]);

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $user_id = $usuario['ID'];

    $suscripcion = $database->get(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        [
            "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
        ],
        [
            "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN",
            "TBL_CUSTOM_LIBROS_PLANES.PRECIO_PLAN",
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.FINAL_SUSCRIPCION"
        ],
        [
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID_USUARIO" => $user_id,
            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ARCHIVADO" => 0
        ]
    );

    if (!$suscripcion) {
        echo json_encode([
            "response" => "error",
            "message" => "El usuario no tiene suscripciones"
        ]);
        return;
    }

    $fecha_cancelacion_actual = date('d-m-Y H:i:s');

    echo json_encode([
        "response" => "success",
        "usuario" => $usuario['NOMBRE_USUARIO'],
        "suscripcion" => [
            "nombre_plan" => $suscripcion['NOMBRE_PLAN'],
            "precio_plan" => number_format((float)$suscripcion['PRECIO_PLAN'], 2, '.', ''),
            "fecha_cancelacion" => $fecha_cancelacion_actual,
            "acceso_valido_hasta" => date('d-m-Y', strtotime($suscripcion['FINAL_SUSCRIPCION']))
        ]
    ]);
}, $entidad . "_monitoreo_pagos_fallidos");

// ====================== APIS PARA EL FLUJO DE MODIFICACION DE DATOS ================== 
// =============== Mandar correo para la confirmacion de datos de usuario ================
$router->map('PUT', "$entidad/usuarios/enviar-correo-modificacion/", function() {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    // Validar que venga el email
    if (!$data || !isset($data['email'])) {
        echo json_encode([
            "response" => "error",
            "message" => "Correo requerido"
        ]);
        return;
    }

    $email = trim($data['email']);

    // Obtener específicamente la configuración de rutaLibros
    $ruta_libros_config = $database->get(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        "VALUE",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => "rutaLibros"
        ]
    );

    $ruta_libros = $ruta_libros_config ?: 'https://librosquetellegan.mx';

    // ===== Obtener la plantilla desde la BD =====
    $config_row = $database->get(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["KEY", "VALUE"],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => "MailjetTemplateModificarDatos"
        ]
    );

    $usuario = $database->get(
        "TBL_CUSTOM_LIBROS_USUARIOS",
        ["NOMBRE_USUARIO", "CALLE", "NUMERO_INTERIOR", "NUMERO_EXTERIOR", "COLONIA", "MUNICIPIO", "CIUDAD", "CODIGO_POSTAL", "ESTADO", "PAIS", "TELEFONO"],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "EMAIL" => $email,
            "ARCHIVADO" => 0
        ]
    );

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    $direccion = trim(
        ($usuario['CALLE'] ?? '') . ' ' .
        ($usuario['NUMERO_EXTERIOR'] ?? '') . ' ' .
        ($usuario['NUMERO_INTERIOR'] ? 'Int. ' . $usuario['NUMERO_INTERIOR'] : '') . ', ' .
        ($usuario['COLONIA'] ?? '') . ', ' .
        ($usuario['MUNICIPIO'] ?? '') . ', ' .
        ($usuario['CIUDAD'] ?? '') . ', ' .
        ($usuario['ESTADO'] ?? '') . ', ' .
        ($usuario['PAIS'] ?? '') . ' C.P. ' .
        ($usuario['CODIGO_POSTAL'] ?? '')
    );

    $template = json_decode($config_row['VALUE'], true);

    try {
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreplay@clevertechnology.com.mx',
                        'Name'  => 'Libros Que Te Llegan'
                    ],
                    'To' => [
                        [ 'Email' => $email ]
                    ],
                    'TemplateID' => (int)$template['template_id'],
                    'TemplateLanguage' => true,
                    'Subject' => $template['asunto'],
                    'Variables' => [
                        "nombre_receptor" => $usuario['NOMBRE_USUARIO'],
                        "nombre_completo" =>  $usuario['NOMBRE_USUARIO'],
                        "direccion_envio" => $direccion,
                        "telefono_contacto" => $usuario['TELEFONO'],
                        "link" => $ruta_libros . "/modificar-datos?email=" . urlencode($email)
                    ],
                ]
            ]
        ];

        $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

        if ($response->success()) {
            echo json_encode([
                "response" => "success",
                "usuario" => $email,
                "message" => "Correo de modificación de datos enviado correctamente"
            ]);
        } else {
            echo json_encode([
                "response" => "error",
                "message" => "Error al enviar correo: " . json_encode($response->getData())
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Excepción al enviar correo: " . $e->getMessage()
        ]);
    }

}, $entidad . "_send_modify_user_email");

// ====================== API PARA OBTENER DATOS DEL USUARIO ==================
$router->map('GET', "$entidad/usuarios/obtener-datos/modificar/", function() {
    global $database, $INSTANCIA;

    $email = $_GET['email'] ?? null;

    if (!$email) {
        echo json_encode([
            "response" => "error",
            "message" => "Correo requerido"
        ]);
        return;
    }

    // Obtener datos del usuario
    $usuario = $database->get(
        "TBL_CUSTOM_LIBROS_USUARIOS",
        [
            "NOMBRE_USUARIO",
            "CALLE",
            "NUMERO_INTERIOR",
            "NUMERO_EXTERIOR",
            "COLONIA",
            "MUNICIPIO",
            "CIUDAD",
            "CODIGO_POSTAL",
            "ESTADO",
            "PAIS",
            "TELEFONO",
            "REFERENCIAS"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "EMAIL" => $email,
            "ARCHIVADO" => 0
        ]
    );

    if (!$usuario) {
        echo json_encode([
            "response" => "error",
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $usuario
    ]);

}, $entidad . "_get_user_details");

// ====================== API PARA ACTUALIZAR DATOS DEL USUARIO ==================
$router->map('PUT', "$entidad/usuarios/modificar-datos/", function() {
    global $database, $INSTANCIA;

    // Leer datos JSON enviados en el body
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "response" => "error",
            "message" => "Correo electrónico inválido."
        ]);
        return;
    }
    if (!empty($input['numero_exterior']) && !preg_match('/^[0-9a-zA-Z]{1,10}$/', $input['numero_exterior'])) {
        echo json_encode([
            "response" => "error",
            "message" => "Número exterior inválido."
        ]);
        return;
    }

    if (!empty($input['numero_interior']) && !preg_match('/^[0-9a-zA-Z\-]{1,5}$/', $input['numero_interior'])) {
        echo json_encode([
            "response" => "error",
            "message" => "Número interior inválido."
        ]);
        return;
    }

    $dataToUpdate = [
        "NOMBRE_USUARIO"   => trim($input['nombre_usuario'] ?? ''),
        "CALLE"            => trim($input['calle'] ?? ''),
        "NUMERO_INTERIOR"  => trim($input['numero_interior'] ?? ''),
        "NUMERO_EXTERIOR"  => trim($input['numero_exterior'] ?? ''),
        "COLONIA"          => trim($input['colonia'] ?? ''),
        "MUNICIPIO"        => trim($input['municipio'] ?? ''),
        "CIUDAD"           => trim($input['ciudad'] ?? ''),
        "CODIGO_POSTAL"    => trim($input['codigo_postal'] ?? ''),
        "ESTADO"           => trim($input['estado'] ?? ''),
        "PAIS"             => trim($input['pais'] ?? ''),
        "REFERENCIAS"      => trim($input['referencias'] ?? ''),
        "TELEFONO"         => trim($input['telefono'] ?? '')
    ];

    try {
        $affected = $database->update(
            "TBL_CUSTOM_LIBROS_USUARIOS",
            $dataToUpdate,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "EMAIL" => $email
            ]
        );

        if ($affected->rowCount() > 0) {
            echo json_encode([
                "response" => "success",
                "message" => "Datos actualizados correctamente."
            ]);
        } else {
            echo json_encode([
                "response" => "error",
                "message" => "No se realizaron cambios o el usuario no fue encontrado."
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Error al actualizar los datos: " . $e->getMessage()
        ]);
    }
}, $entidad . "_update_user_data");
