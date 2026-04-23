<?php

// =============== RUTA DE SERVICIOS ==================


$entidad = "private/kubotix/contabilidad";

// ******************************************************************************************
// *************************************** GENERALES ****************************************
// ******************************************************************************************

//GET ALL CUENTAS DEL CATALOGO DE CUENTAS
$router->map( 'GET', "$entidad/catalogo_tipos_cuentas/", function(){
    global $database, $INSTANCIA;


    $catalogo_cuentas = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $catalogo_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_catalogo_tipos_cuentas");

//GET ARRAY DE STATUS DE UNA CUENTA
$router->map( 'GET', "$entidad/status_cuentas/", function(){
    global $database, $INSTANCIA;

    $lista_status = ['BORRADOR', 'CONFIRMADO', 'CANCELADO', 'PROCESO', 'PAGADO'];
    $response["response"] = "success";
    $response["data"] = $lista_status;

    print_r(json_encode($response));

}, $entidad."_get_status_cuentas");

//GET ARRAY DE TIPOS DE FORMA DE PAGO
$router->map( 'GET', "$entidad/formas_pago/", function(){
    global $database, $INSTANCIA;

    $formas_pago = ['EFECTIVO', 'DEPOSITO', 'TRANSFERENCIA', 'CHEQUE', 'TARJETA'];    

    $response = [
        "response" => "success",
        "data" => $formas_pago
    ];
    
    print_r(json_encode($response));

}, $entidad."_get_formas_pago");

//UPLOAD ARCHIVOS AL REPOSITORIO DE APP CONTABILIDAD KUBOTIX
$router->map( 'POST', "$entidad/cuentas/upload_archivos/", function(){
    global $global_repopath;
    $carpeta = ""; //Variable que contendrá la carpeta que deberá estar dentro de repo->kubotix-> ...

    //En base a un parámetro folder de la url de llamada al servicio, se define que carpeta se tomará para almacenar el archivo [NO DEBEN DUPLICARSE].
    switch($_REQUEST["folder"])
    {
        case 'p':
            $carpeta = "archivos_cuentas_por_pagar";
            break;
        case 'c':
            $carpeta = "archivos_cuentas_por_cobrar";
            break;
        case 'i':
            $carpeta = "archivos_ingresos";
            break;
        case 'e':
            $carpeta = "archivos_egresos";
            break;
        default:
            $response["response"] = "error";
            $response["message"] = "Carpeta no disponible";
            echo json_encode($response);
            die();
    }
    $output_dir = $global_repopath."/kubotix/".$carpeta;
    
    if(isset($_FILES["myFile"]))
    {
        $response = array();

        if(!is_array($_FILES["myFile"]["name"]))
        {
            set_time_limit(0);

            // DEFAULT NAME
            $file = $_FILES["myFile"]["name"];

            // CHANGE NAME
            if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
                $file = $_REQUEST["name"];
            }

            // VALIDATE NAME
            if ($file == "") {
                $response["response"] = "error";
                $response["message"] = "No se pudo guardar el archivo";
                echo json_encode($response);
                die();
            }

            // FORMAT NAME
            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".webp", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

            // CHECK IF FILE EXISTS
            if (file_exists($output_dir . "/" . $fileName)) {
                $response["response"] = "error";
                $response["message"] = "El archivo ya existe";
                echo json_encode($response);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if ($moved) {
                $response["response"] = "ok";
                $response["message"] = "El archivo se ha guardado correctamente";
                $response["filename"] = $fileName;
                echo json_encode($response);
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
                echo json_encode($response);
            }
        }
        else
        {
            $response["response"] = "error";
            $response["message"] = "No se aceptan multiples archivos";
            echo json_encode($response);
            die();
        }
    }
}, $entidad."_upload_archivos_cuentas");

//Servicio de monitoreo de achivos en carpetas [USO EXCLUSIVO DE DEPURACIÓN/MONITOREO de archivos en carpetas]
$router->map( 'GET', "$entidad/cuentas/files_in_repo/", function(){
    global $global_repopath;
    $output_dir = $global_repopath."/kubotix/archivos_ingresos"; //agregar dinámicamente la ruta de la carpeta que se desea explorar
    $archivos = scandir($output_dir);
    $response["NUM_ARCHIVOS"] = count($archivos);
    $response["ARCHIVOS"] = $archivos;
    $response["NUM_ARCHIVOS"] = count($archivos);
    print_r(json_encode($response));
}, $entidad."_show_files_in_repo");



// ******************************************************************************************
// *********************************** CUENTAS POR PAGAR ************************************
// ******************************************************************************************

//GET ALL CUENTAS POR PAGAR 
$router->map( 'GET', "$entidad/cuentas_por_pagar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $status = $_REQUEST["status"];
    $tipo_cuenta = $_REQUEST["tipo_cuenta"];
    $proveedor = $_REQUEST["proveedor"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID" => "DESC"]
    ];

    if ($tipo_cuenta != 'null' && $tipo_cuenta != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_TIPO"] = $tipo_cuenta;
    }
    if ($status != 'null' && $status != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS"] = $status;
    }
    if ($proveedor != 'null' && $proveedor != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR"] = $proveedor;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ALMACEN"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_cuentas = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                [
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.RAZON_SOCIAL(PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(NOMBRE_PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO(ORDEN)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID(ID_TIPO_CUENTA)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ALMACEN",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_ESTIMADO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_TOTAL",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_PAGABLE",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.SALDO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_CREACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE"
                                                ],
                                                $where
    );        

    $num_cuentas = count($lista_cuentas);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_cuentas;
        $response["NUM_CUENTAS"] = $num_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_cuentas_x_pagar");

//GET ALL ARCHIVOS DE UNA CUENTA POR ID
$router->map( 'GET', "$entidad/archivos/cuenta_por_pagar_by_id/", function(){
    global $database, $INSTANCIA;

    $lista_archivos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CUENTA" => $_REQUEST["id_cuenta"]
                                                ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_archivos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_archivos_cuenta_x_pagar_by_id");

//INSERT CUENTA POR PAGAR (SIN ORDEN DE COMPRA)
$router->map( 'POST', "$entidad/cuenta_por_pagar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta_por_pagar = file_get_contents('php://input');
    $cuenta_por_pagar = json_decode($cuenta_por_pagar, true);

    $id_cuenta_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($cuenta_por_pagar, &$id_cuenta_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PROVEEDOR" => $cuenta_por_pagar["ID_PROVEEDOR"],
                                                    "ID_ALMACEN" => $cuenta_por_pagar["ID_ALMACEN"],
                                                    "ID_TIPO" => $cuenta_por_pagar["ID_TIPO"],
                                                    "MONTO_TOTAL" => $cuenta_por_pagar["MONTO_TOTAL"],
                                                    "MONTO_PAGABLE" => $cuenta_por_pagar["MONTO_TOTAL"],
                                                    "SALDO" => $cuenta_por_pagar["MONTO_TOTAL"],
                                                    "STATUS" => $cuenta_por_pagar["STATUS"],
                                                    "DETALLABLE" => "0",
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_cuenta_insertada = $database -> id();

        foreach ($cuenta_por_pagar["ARCHIVOS"] as $archivo)
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA" =>  $id_cuenta_insertada,
                                                        "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                        "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        

        $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $id_cuenta_insertada,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CUENTA_POR_PAGAR" =>  $id_cuenta_insertada,
                                                    "MONTO_PAGABLE_ANTERIOR" => "0",
                                                    "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                    "SALDO_ANTERIOR" => "0",
                                                    "MONTO_MOVIMIENTO" =>  $cuenta_bd["SALDO"],
                                                    "SALDO_NUEVO" => $cuenta_bd["SALDO"],
                                                    "STATUS_NUEVO" => $cuenta_por_pagar["STATUS"],
                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Cuenta creada correctamente!", 
                    "message"=>"Tu cuenta por pagar fue creada exitosamente con el ID <br><strong>".$id_cuenta_insertada."</strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear cuenta por pagar!", 
                    "message"=>"Hubo un problema interno al intentar crear tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_cuenta_por_pagar");

//UPDATE CUENTA POR PAGAR (MONTO PAGABLE, SALDO Y STATUS DINÁMICO)
$router->map( 'PUT', "$entidad/cuenta_por_pagar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta_por_pagar = file_get_contents('php://input');
    $cuenta_por_pagar = json_decode($cuenta_por_pagar, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", ["ID" => $cuenta_por_pagar["ID"], "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $cuenta_por_pagar["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($cuenta_por_pagar, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $pagable_anterior = 0;
            $pagable_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $cuenta_por_pagar["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_anterior = $cuenta_bd["SALDO"];
            $pagable_anterior = $cuenta_bd["MONTO_PAGABLE"];
            $status_anterior = $cuenta_bd["STATUS"];

            $monto_abonado_actual = floatval($cuenta_bd["MONTO_PAGABLE"]) - floatval($cuenta_bd["SALDO"]);

            if($monto_abonado_actual > floatval($cuenta_por_pagar["MONTO_PAGABLE"]))
            {
                $codigo_error ="INT-003";
                $mensaje_error = "El monto pagable no puede ser menor que lo ya abonado a la cuenta, contacte a su departamento financiero";
                return false;
            }

            $status_real = $cuenta_por_pagar["STATUS"];

            
            if($monto_abonado_actual == floatval($cuenta_por_pagar["MONTO_PAGABLE"]))
            {
                $status_real = "PAGADO";
            }
            $saldo = $cuenta_por_pagar["MONTO_PAGABLE"] - $monto_abonado_actual;

            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                    [
                                                        "MONTO_PAGABLE" => $cuenta_por_pagar["MONTO_PAGABLE"],
                                                        "SALDO" => $saldo,
                                                        "STATUS" => $status_real,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $cuenta_por_pagar["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            foreach ($cuenta_por_pagar["ARCHIVOS"] as $archivo)
            {
                if($archivo["ID"])
                {
                    $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR",
                                                            [
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $archivo["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                    );
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA" =>  $cuenta_por_pagar["ID"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                    );
                }
                

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $cuenta_por_pagar["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $pagable_nuevo = $cuenta_bd["MONTO_PAGABLE"];
            $movimiento = floatval($pagable_anterior) - floatval($pagable_nuevo);
            $movimiento = $movimiento < 0? (-1 * $movimiento) : $movimiento;
            $status_nuevo = $cuenta_bd["STATUS"];

            //Inserción de movimientos de la cuenta en bitáctora 
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_PAGAR" => $cuenta_por_pagar["ID"],
                                                        "MONTO_PAGABLE_ANTERIOR" => $pagable_anterior,
                                                        "MONTO_PAGABLE_NUEVO" => $pagable_nuevo,
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" =>  $movimiento,
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            return true;
        }, true);
    }
   
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada correctamente!", 
                    "message"=>"El monto pagable y archivos de la cuenta se actualizaron correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_cuenta_por_pagar");


//DELETE CUENTA POR PAGAR BY ID
$router->map('DELETE', "$entidad/cuenta_por_pagar/", function(){
    global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $codigo_error = null;
    $mensaje_error = "";

    //pruebas
    $ingresos = [];
    $ingresos_ids = [];
    $bitacora_data = [];

    //Recibir body
    $data_coment = file_get_contents('php://input');
    $data_coment = json_decode($data_coment, true);

    $comentarios = $data_coment['comentarios'] ?? '';


    $id_cuenta_por_borrar = $_REQUEST["id"];

    //Comprobar primero que la cuenta exista
    if(!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", ["ID" => $id_cuenta_por_borrar, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $id_cuenta_por_borrar . " no existe o ha sido eliminada anteriormente.";
    }
    else{
        $response = $database->action(function($database) use ($id_cuenta_por_borrar, &$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, $global_apiserver, &$ingresos, &$ingresos_ids,&$bitacora_data, &$comentarios){
            //Obtener egresos asociados con cuenta
            $ingresos = $database->select("TBL_KUBOTIX_CONTABILIDAD_EGRESOS", [
                "ID","DESCRIPCION", "MONTO", "FORMA", "REFERENCIA", "FECHA_MOVIMIENTO", "USUARIO_CREACION"
            ],
            [
                "ID_CUENTA_POR_PAGAR" => $id_cuenta_por_borrar,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
            );
            $err = $database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //Por cada EGRESO archivar cada detalle de egreso
            //Verificar que Medoo de el arreglo correcto y corregirlo
            $ingresos_ids = [];
            if ($ingresos) {
                foreach ($ingresos as $v) {
                    if (is_array($v) && isset($v['ID'])) $ingresos_ids[] = $v['ID'];
                    else $ingresos_ids[] = $v;
                }
            }
            //Cambiar cada uno de los detalles de egreso
            if(!empty($ingresos_ids)){
                // Archivar cada detalle
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
                [
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_EGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Archivar cada categorizacion de egreso 
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_EGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Archivar cada archivo de egreso
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_EGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Cambiar cada uno de los ingresos
                //No tiene USUARIO_ACTUALIZACION
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                [
                    "ARCHIVADO"=>1,
                ],
                [
                    "ID_CUENTA_POR_PAGAR"=>$id_cuenta_por_borrar,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
                
                //Ingresar en la bitacora por cada registro en $ingresos_ids
                $bitacora_data = [];
                foreach($ingresos as $ingreso){
                    //Obtener los datos para las bitacoras
                    $bitacora_data[]=[
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_EGRESO" => $ingreso["ID"],
                        "DESCRIPCION"=> $ingreso["DESCRIPCION"]??null,
                        "MONTO"=> $ingreso["MONTO"]??0.0,
                        "MONTO_ANTERIOR" => $ingreso["MONTO"]??0.0,
                        "MONTO_NUEVO"=> $ingreso["MONTO"]??0.0,
                        "TIPO_PAGO"=> $ingreso["FORMA"]??"",
                        "REFERENCIAS"=> $ingreso["REFERENCIA"]??null,
                        "COMENTARIOS" => "Archivado por eliminación de cuenta por pagar ligada",
                        "RESUMEN"=> "Archivado por eliminación de cuenta por pagar ligada",
                        "FECHA_MOVIMIENTO"=> $ingreso["FECHA_MOVIMIENTO"] ?? date("Y-m-d H:i:s"),
                        "USUARIO_MOVIMIENTO"=>$ingreso["USUARIO_CREACION"],
                        "USUARIO_CREACION"=>$USUARIO,
                        "USUARIO_ACTUALIZACION"=>$USUARIO
                    ];

                }

                // Ingresar datos a la bitacora
                if(!empty($bitacora_data)){
                    $ingreso_bitacora = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                    $bitacora_data
                    );
                    $err =$database->error();
                    if($err[2]){
                        $codigo_error = $err[1];
                        $mensaje_error = $err[2];
                        return false;
                    }
                }
            }

            //Consultar info de cuenta
            $detalle_cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",[
                "ID", "MONTO_TOTAL","MONTO_PAGABLE","SALDO", "STATUS", "FECHA_CREACION"
            ],
            ["ID" => $id_cuenta_por_borrar, "ID_INSTANCIA" => $INSTANCIA]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //VALIDACIÓN PARA SOLICITAR PERMISOS
            
            $permiso = 2;

            try {
                $url_permiso = rtrim($global_apiserver, '/') .
                    "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                    "fecha_movimiento=" . urlencode($detalle_cuenta["FECHA_CREACION"]) .
                    "&operacion=ELIMINACION";

                $ch = curl_init($url_permiso);

                $headers = [];
                if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
                if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
                if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }
                $cookieString = '';
                if (!empty($_COOKIE)) {
                    $pairs = [];
                    foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                    $cookieString = implode('; ', $pairs);
                }

                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 8,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
                if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

                $raw = curl_exec($ch);
                if ($raw !== false) {
                    $json = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                        $permiso = (int)$json["permiso"];
                    } else {
                        error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                        $permiso = 2;
                    }
                } else {
                    error_log("Privilegios cURL error: " . curl_error($ch));
                    $permiso = 2;
                }
                curl_close($ch);
            } catch (Throwable $e) {
                error_log("Privilegios exception: " . $e->getMessage());
                $permiso = 2;
            }

            if ($permiso === 2) {
                // Error interno al consultar privilegios
                $codigo_error = "INT-002";
                $mensaje_error = "Error interno al validar privilegios de eliminación.";
                return false;
            }

            if ($permiso === 0) {
                // Usuario NO tiene permitido eliminar esta cuenta
                $codigo_error = "PERM-001";
                $mensaje_error = "No tienes permiso para eliminar esta cuenta por pagar";
                return false;
            }

            //Archivar archivos de cuentas x cobrar
            $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_CUENTA" => $id_cuenta_por_borrar,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

            //Archivar la cuenta por cobrar
            $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION"=> $USUARIO
            ],
            [
                "ID"=>$id_cuenta_por_borrar,
                "ID_INSTANCIA"=>$INSTANCIA
            ]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //Agregar registro en bitacora TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS
            
            $result = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
            [
                "ID_INSTANCIA"=>$INSTANCIA,
                "ID_CUENTA_POR_PAGAR"=>$id_cuenta_por_borrar,
                "MONTO_PAGABLE_ANTERIOR"=>$detalle_cuenta["MONTO_PAGABLE"],
                "MONTO_PAGABLE_NUEVO"=> $detalle_cuenta["MONTO_PAGABLE"],
                "MONTO_MOVIMIENTO"=> $detalle_cuenta["MONTO_TOTAL"],
                "STATUS_ANTERIOR"=>$detalle_cuenta["STATUS"],
                "STATUS_NUEVO"=>"ELIMINADA",
                "USUARIO_MOVIMIENTO"=>$USUARIO,
                "RESUMEN"=>"Cuenta eliminada",
                "USUARIO_CREACION"=>$USUARIO,
                "USUARIO_ACTUALIZACION"=>$USUARIO,
                "COMENTARIOS"=>$comentarios
            ]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }
            return true;
            
        
        }, true);
    }
    
    //Enviar respuesta
    if($mensaje_error == "")
        {
            $response = [
                "response" => "success",
                "title" => "Cuenta por cobrar eliminada correctamente",
                "id_cuenta_eliminada" =>$id_cuenta_por_borrar,
                "COMMENT"=>$comentarios
                
            ];
        }
    else{
        $response = ["response"=>"error", "title" => "No fue posible eliminar la cuenta", 
                    "message"=>"Hubo un problema interno al intentar eliminar la cuenta.<br> Código de error: <strong>".
                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar eliminar la cuenta nuevamente.</strong>"];
    }

    print_r(json_encode($response));
}, $entidad."_delete_cuenta_por_pagar");





// ******************************************************************************************
// *************************************** EGRESOS ****************************************
// ******************************************************************************************

//Servicio de uso específico para agregar EGRESO (PAGO) ligado a una cuenta
$router->map( 'POST', "$entidad/agregar_pago_a_cuenta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $egreso = file_get_contents('php://input');
    $egreso = json_decode($egreso, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", ["ID" => $egreso["ID_CUENTA_POR_PAGAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $egreso["ID_CUENTA_POR_PAGAR"] . ", pues no existe o ha sido eliminada anteriormente.";
    }
    else if($egreso["MONTO"] <=0)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($egreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cuenta_bd["DETALLABLE"] === null)
            {
                $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                    [
                                                        "DETALLABLE" => "0",
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $cuenta_bd["DETALLABLE"] = "1";
            }
            $saldo_anterior = $cuenta_bd["SALDO"];
            $status_anterior = $cuenta_bd["STATUS"];

            if($cuenta_bd["STATUS"] == "BORRADOR")
            {
                $codigo_error ="INT-003";
                $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento a la cuenta";
                return false;
            }

            if($cuenta_bd["STATUS"] == "CANCELADO")
            {
                $codigo_error ="INT-004";
                $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago";
                return false;
            }


            $restante = floatval($cuenta_bd["SALDO"]) - floatval($egreso["MONTO"]);
            if($restante < 0)
            {
                $codigo_error ="INT-005";
                $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].")";
                return false;
            }

            $status_nuevo = "PROCESO";
            if($restante == 0)
                $status_nuevo = "PAGADO";

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA_POR_PAGAR" =>  $egreso["ID_CUENTA_POR_PAGAR"],
                                                                "MONTO" => $egreso["MONTO"],
                                                                "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                                "FORMA" => $egreso["FORMA"],
                                                                "REFERENCIA" => $egreso["REFERENCIA"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "FECHA_MOVIMIENTO" => $egreso["FECHA_HISTORICA"] ?? date("Y-m-d H:i:s"),
                                                                "ID_DOCUMENTO"          => $egreso["ID_DOCUMENTO"] ?? null,
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_egreso = $database -> id();

            //Permiso de categorizar movimientos:
            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            // PERMISOS DE MOVIMIENTO HISTORICO
            $CNT_GRL_PERMISO_MOVIMIENTO_HITORICO = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($egreso["FECHA_HISTORICA"] != null)
            {
                foreach($CNT_GRL_PERMISO_MOVIMIENTO_HITORICO as $permiso)
                {
                    if ($permiso["CLAVE"] === "CNT_GRL_PERMISO_MOV_HISTORICOS")
                    {
                        if($permiso["VALOR"] === "false")
                        {
                            $codigo_error = "INT-006";
                            $mensaje_error = "No tienes permiso para agregar movimientos con fecha histórica";
                            return false;
                        }
                        else
                        {
                            $resultado = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                            "FECHA_CREACION",
                                                            [
                                                                "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0"
                                                            ]
                                                        );

                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if(!$resultado)
                            {
                                $error_info = $database->errorInfo();
                                $codigo_error = $error_info[1];
                                $mensaje_error = "Error al obtener la fecha de creación" . $error_info[2];
                                return false;
                            }

                            $fecha_creacion = $resultado;

                            if($fecha_creacion === false)
                            {
                                $codigo_error = "INT-031";
                                $mensaje_error = "No se encontró la fecha creación de la cuenta";
                                return false;
                            }

                            $fecha_creacion = strtotime($fecha_creacion);

                            $fecha_hoy = strtotime(date("Y-m-d H:i:s"));

                            $fecha_historica = isset($egreso["FECHA_HISTORICA"]) ? strtotime($egreso["FECHA_HISTORICA"]) : strtotime(date("Y-m-d H:i:s"));

                            if($fecha_historica > $fecha_hoy)
                            {
                                $codigo_error = "INT-029";
                                $mensaje_error = "No puede seleccionar una fecha futura";
                                return false;
                            }

                            if($fecha_historica < $fecha_creacion)
                            {
                                $codigo_error = "INT-030";
                                $mensaje_error = "La fecha histórica no puede ser anterior a la fecha de creación";
                                return false;
                            }
                        }
                    }
                }
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($egreso["ID_CATEGORIA_PRIMARIA"]) || $egreso["ID_CATEGORIA_PRIMARIA"] == null || $egreso["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($egreso["ID_CATEGORIA_SECUNDARIA"]) || $egreso["ID_CATEGORIA_SECUNDARIA"] == null || $egreso["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_PRIMARIA"],
                                                                "ID_EGRESO" => $id_egreso,
                                                                "USUARIO_CREACION" => $USUARIO,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                    "ID_EGRESO" => $id_egreso,
                                                                    "USUARIO_CREACION" => $USUARIO,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
            {
                //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "EGRESO",
                                                                        "ORDEN" => "1",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-008";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                                "ID_EGRESO" => $id_egreso,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "EGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                    "ID_EGRESO" => $id_egreso,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
            }

            foreach($egreso["ARCHIVOS"] as $archivo)
            {
                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_EGRESO" =>  $id_egreso,
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
            }


            //Inserción en la bitácora de movimientos en egresos ligados a una cuenta
            $resumen = "Este es un egreso proveniente de un pago (ligado a una cuenta por pagar), con un saldo de: $" . $egreso["MONTO"];
            
            $egreso_cuenta_bd = $database -> insert(  "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_EGRESO" => $id_egreso,
                                                        "ID_PROVEEDOR" => $cuenta_bd["ID_PROVEEDOR"],
                                                        "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                        "MONTO" => $egreso["MONTO"],
                                                        "MONTO_ANTERIOR" => "0",
                                                        "MONTO_NUEVO" => $egreso["MONTO"],
                                                        "TIPO_PAGO" => $egreso["FORMA"],
                                                        "REFERENCIAS" => $egreso["REFERENCIA"],
                                                        "RESUMEN" => $resumen,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                    [
                                                        "SALDO[-]" => $egreso["MONTO"],
                                                        "STATUS" => $status_nuevo,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $status_nuevo = $cuenta_bd["STATUS"];

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_PAGAR" =>  $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                                        "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" => $egreso["MONTO"],
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
    
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada correctamente, el egreso quedó registrado!", 
                    "message"=>"El saldo de tu cuenta se ha actualizado y el egreso se registró exitosamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_egreso_agregar_pago_a_cuenta");

//VALIDAR PERMISO DE ESTAR EN VISTA PARA AGREGAR EGRESO DETALLADO
$router->map( 'GET', "$entidad/permiso_agregar_pago_egreso_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_cuenta = $_REQUEST["id_cuenta"];

    $codigo_error = "";
    $mensaje_error = "";

    $cuenta_db = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                    [
                                        "ID" => $id_cuenta
                                    ]
                                );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$cuenta_db)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad";
    }
    elseif($cuenta_db["DETALLABLE"] != 1 && $cuenta_db["DETALLABLE"] != null)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "Esta cuenta no puede tener egresos detallados";
    }
    elseif($cuenta_db["STATUS"] != "CONFIRMADO" && $cuenta_db["STATUS"] != "PROCESO")
    {
        if($cuenta_db["STATUS"] == "BORRADOR")
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Confirma la cuenta primero para poder agregar un egreso";
        }
        elseif($cuenta_db["STATUS"] == "CANCELADO")
        {
            $codigo_error = "INT-004";
            $mensaje_error = "Una cuenta que fue cancelada no puede tener ningún movimiento de dinero";
        }
        elseif($cuenta_db["STATUS"] == "PAGADO")
        {
            $codigo_error = "INT-005";
            $mensaje_error = "La cuenta ha sido saldada en su totalidad, si deseas detallar más egresos, debes hacerlo desde otro apartado";
        }
        else
        {
            $codigo_error = "INT-006";
            $mensaje_error = "Status de la cuenta desconocido";
        }
        
    }
    else
    {
        $cuenta_db["CODIGO_ORDEN"] = $database -> get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", "CODIGO_INTERNO",
                                                        [
                                                            "ID" => $cuenta_db["ID_ORDEN_ENTRADA"]
                                                        ]
                                                    );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    }

    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Permiso concedido!", 
                    "data"=>$cuenta_db];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡Permiso denegado!", 
                    "message"=>"No tienes permiso de estar en esta vista <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe entrar nuevamente desde el menú de cuentas por cobrar</strong>".$id_cuenta];
    }

    print_r(json_encode($response));
}, $entidad."_get_permiso_agregar_pago_a_cuenta_detallado");

//GET DETALLE DE PRODUCTOS POR PAGAR EN EGRESO
$router->map( 'GET', "$entidad/detalle_productos_para_egreso/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_cuenta = $_REQUEST["id_cuenta"];

    $codigo_error = "";
    $mensaje_error = "";

    $cuenta_db = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                    [
                                        "ID" => $id_cuenta,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0"
                                    ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$cuenta_db)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad";
    }
    else
    {
        $data = $database->query("  SELECT TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID AS ID_DETALLE_ENTRADA,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                        COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) AS CANTIDAD_DEVUELTA,
                                        (TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA - COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) - COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0)) AS POR_PAGAR,
                                        (0) AS PIEZAS_PAGABLES,
                                        COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0) AS PAGADOS,
                                        (0) AS SUBTOTAL
                                    
                                    FROM TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                    
                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                    
                                    LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE 
                                        ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA 
                                        AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0
                                    
                                    LEFT JOIN (
                                        SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                        FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                        WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                        GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                    ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                        ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO 
                                        AND TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA = ".$database->quote($cuenta_db["ID_ORDEN_ENTRADA"])."
                                    
                                    WHERE TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = ".$database->quote($cuenta_db["ID_ORDEN_ENTRADA"])."
                                        AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                        AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0
                                    
                                    GROUP BY
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA
                                    HAVING POR_PAGAR > 0;
                                    
        ")->fetchAll(PDO::FETCH_ASSOC);
        $error_info = $database->error();
        
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        else
        {
            foreach ($data as $key => $producto)
            {
                $piezas_vendidas_pv = 0; $piezas_pagadas_generales = 0; $piezas_cobradas = 0; $piezas_pagadas = 0;
                
                $piezas_pagadas = $database->get(  "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
                                                    [
                                                        "PIEZAS_PAGADAS" => Medoo\Medoo::raw("COALESCE(SUM(PIEZAS_PAGADAS), 0)"),
                                                    ],
                                                    [
                                                        "ID_ORDEN_ENTRADA" => $cuenta_db["ID_ORDEN_ENTRADA"],
                                                        "ID_PRODUCTO_ENTRADA" => $producto["ID_DETALLE_ENTRADA"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                )["PIEZAS_PAGADAS"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                $piezas_pagadas_generales = $database->get(  "TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                                [
                                                                    "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE" => ["ID" => "ID_PRODUCTO"],
                                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID" => "ID_PRODUCTO_ENTRADA"]
                                                                ],
                                                                [
                                                                    "PIEZAS_PAGADAS_GENERALES" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0)")
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.FECHA_CREACION[>=]" => $cuenta_db["FECHA_CREACION"],
                                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => $producto["ID_PRODUCTO"],
                                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA
                                                                ]
                )["PIEZAS_PAGADAS_GENERALES"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                
                $piezas_cobradas = $database->get(  "TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["ID" => "ID_PRODUCTO"],
                                                        "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID" => "ID_PRODUCTO_SALIDA"]
                                                    ],
                                                    [
                                                        "PIEZAS_COBRADAS" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS), 0)")
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.FECHA_CREACION[>=]" => $cuenta_db["FECHA_CREACION"],
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => $producto["ID_PRODUCTO"],
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA
                                                    ]
                )["PIEZAS_COBRADAS"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                $piezas_vendidas_pv = $database-> get(  "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                        [
                                                            "[><]TBL_KUBOTIX_POS_VENTAS_DETALLADAS" => ["ID" => "ID_PRODUCTO_ALMACEN"]
                                                        ],
                                                        [
                                                            "PIEZAS_VENDIDAS" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0)"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                            //"TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $cuenta_db["ID_ALMACEN"],
                                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[>=]" => $cuenta_db["FECHA_CREACION"],
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA
                                                        ]
                )["PIEZAS_VENDIDAS"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                $data[$key]["PG"] = $piezas_pagadas_generales;
                $data[$key]["CG"] = $piezas_cobradas;
                $data[$key]["PV"] = $piezas_vendidas_pv;
                $data[$key]["PAGADOS"] = intval( $piezas_pagadas);
                $data[$key]["POR_PAGAR"] = intval($producto["CANTIDAD_RECIBIDA"]) - intval( $piezas_pagadas) - $data[$key]["CANTIDAD_DEVUELTA"];
                $data[$key]["PIEZAS_PAGABLES"] = intval($piezas_cobradas) +  intval($piezas_vendidas_pv) - intval($piezas_pagadas_generales) ;//+ intval($piezas_pagadas) ;
                
                if($data[$key]["POR_PAGAR"] < 0 )
                    $data[$key]["POR_PAGAR"] = 0;
                if($data[$key]["PIEZAS_PAGABLES"] < 0)
                    $data[$key]["PIEZAS_PAGABLES"] = 0;
                if($data[$key]["PIEZAS_PAGABLES"] > $data[$key]["POR_PAGAR"])
                    $data[$key]["PIEZAS_PAGABLES"] = $data[$key]["POR_PAGAR"];
                $data[$key]["SUGERENCIA_PIEZAS_PAGAR"] = $data[$key]["PIEZAS_PAGABLES"];
                $data[$key]["SUBTOTAL"] = $data[$key]["PIEZAS_PAGABLES"] * $data[$key]["COSTO_INDIVIDUAL"];
                if($data[$key]["POR_PAGAR"] == 0)
                    unset($data[$key]);
            }
        }
    }

    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Permiso concedido!", 
                    "data"=>$data];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡Error durante la carga de productos para detallar egreso!", 
                    "message"=>"Te redirigiremos a la vista principal de las cuentas para que intentes nuevamente registrar un egreso: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                ".<br><br><strong>Contacte a su administrador y pruebe entrar nuevamente desde el menú de cuentas por cobrar</strong>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_detalle_productos_para_egreso");

//Servicio de uso específico para agregar EGRESO (PAGO) DETALLADO ligado a una cuenta
$router->map( 'POST', "$entidad/agregar/pago_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $egreso = file_get_contents('php://input');
    $egreso = json_decode($egreso, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", ["ID" => $egreso["ID_CUENTA_POR_PAGAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $egreso["ID_CUENTA_POR_PAGAR"] . ", pues no existe o ha sido eliminada anteriormente.";
    }
    else if($egreso["MONTO"] <=0)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($egreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cuenta_bd["DETALLABLE"] === null)
            {
                $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                    [
                                                        "DETALLABLE" => "1",
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $cuenta_bd["DETALLABLE"] = "1";
            }

            $saldo_anterior = $cuenta_bd["SALDO"];
            $status_anterior = $cuenta_bd["STATUS"];

            if($cuenta_bd["STATUS"] == "BORRADOR")
            {
                $codigo_error ="INT-003";
                $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento a la cuenta";
                return false;
            }

            if($cuenta_bd["STATUS"] == "CANCELADO")
            {
                $codigo_error ="INT-004";
                $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago";
                return false;
            }


            $restante = floatval($cuenta_bd["SALDO"]) - floatval($egreso["MONTO"]);

            if($restante < 0)
            {
                $codigo_error ="INT-005";
                $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].")";
                return false;
            }

            $status_nuevo = "PROCESO";

            if($restante == 0)
                $status_nuevo = "PAGADO";

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA_POR_PAGAR" =>  $egreso["ID_CUENTA_POR_PAGAR"],
                                                                "MONTO" => $egreso["MONTO"],
                                                                "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                                "FORMA" => $egreso["FORMA"],
                                                                "REFERENCIA" => $egreso["REFERENCIA"],
                                                                "DETALLADO" => "1",
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "FECHA_MOVIMIENTO" => $egreso["FECHA_HISTORICA"] ?? date("Y-m-d H:i:s"),
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_egreso = $database -> id();

            //Permiso de categorizar movimientos:
            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            // PERMISOS DE MOVIMIENTO HISTORICO
            $CNT_GRL_PERMISO_MOVIMIENTO_HITORICO = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($egreso["FECHA_HISTORICA"] != null)
            {
                foreach($CNT_GRL_PERMISO_MOVIMIENTO_HITORICO as $permiso)
                {
                    if ($permiso["CLAVE"] === "CNT_GRL_PERMISO_MOV_HISTORICOS")
                    {
                        if($permiso["VALOR"] === "false")
                        {
                            $codigo_error = "INT-048";
                            $mensaje_error = "No tienes permiso para agregar movimientos con fecha histórica";
                            return false;
                        }
                        else
                        {
                            $resultado = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                            "FECHA_CREACION",
                                                            [
                                                                "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0"
                                                            ]
                                                        );

                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if(!$resultado)
                            {
                                $error_info = $database->errorInfo();
                                $codigo_error = $error_info[1];
                                $mensaje_error = "Error al obtener la fecha de creación" . $error_info[2];
                                return false;
                            }

                            $fecha_creacion = $resultado;

                            if($fecha_creacion === false)
                            {
                                $codigo_error = "INT-045";
                                $mensaje_error = "No se encontró la fecha creación de la cuenta";
                                return false;
                            }

                            $fecha_creacion = strtotime($fecha_creacion);

                            $fecha_hoy = strtotime(date("Y-m-d H:i:s"));

                            $fecha_historica = isset($egreso["FECHA_HISTORICA"]) ? strtotime($egreso["FECHA_HISTORICA"]) : strtotime(date("Y-m-d H:i:s"));

                            if($fecha_historica > $fecha_hoy)
                            {
                                $codigo_error = "INT-046";
                                $mensaje_error = "No puede seleccionar una fecha futura";
                                return false;
                            }

                            if($fecha_historica < $fecha_creacion)
                            {
                                $codigo_error = "INT-047";
                                $mensaje_error = "La fecha histórica no puede ser anterior a la fecha de creación";
                                return false;
                            }
                        }
                    }
                }
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($egreso["ID_CATEGORIA_PRIMARIA"]) || $egreso["ID_CATEGORIA_PRIMARIA"] == null || $egreso["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($egreso["ID_CATEGORIA_SECUNDARIA"]) || $egreso["ID_CATEGORIA_SECUNDARIA"] == null || $egreso["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_PRIMARIA"],
                                                                "ID_EGRESO" => $id_egreso,
                                                                "USUARIO_CREACION" => $USUARIO,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                    "ID_EGRESO" => $id_egreso,
                                                                    "USUARIO_CREACION" => $USUARIO,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
            {
                //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "EGRESO",
                                                                        "ORDEN" => "1",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-008";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                                "ID_EGRESO" => $id_egreso,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "EGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                    "ID_EGRESO" => $id_egreso,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
            }

            $subtotal_detalle_productos = 0;
            
            foreach ($egreso["DETALLE_PRODUCTOS"] as $producto)
            {
                if( !( $database -> has("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_DETALLE_ENTRADA"], "ARCHIVADO" => "0"]) ) )
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "El ID de relación con el producto:".
                                     $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "NOMBRE_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_PRODUCTO"]])
                                     ."del detalle de la orden de compra no pudo encontrarse, esto puede deberse a un intento de vulnerar el sistema";
                    return false;
                }
                
                $producto_bd = $database -> query("     SELECT
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INCIDENCIA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO,
                                                            COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0) AS CANTIDAD_PAGADA,
                                                            COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) AS CANTIDAD_DEVUELTA
                                                        
                                                        FROM TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                        
                                                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                        
                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE 
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA 
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0
                                                        
                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                            FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                        ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES 
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO 
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA
                                                        
                                                        WHERE
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = '".$INSTANCIA."'
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = '0'
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = ". $database->quote($producto["ID_DETALLE_ENTRADA"]) ."                                                        
            
                ")->fetchAll(PDO::FETCH_ASSOC);
                $producto_bd = $producto_bd[0];

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!($producto_bd))
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Detalles del producto no encontrados, esto puede deberse a un intento de vulnerar el sistema";
                    return false;
                }

                if((intval($producto_bd["CANTIDAD_RECIBIDA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) - intval($producto_bd["CANTIDAD_PAGADA"])) < intval($producto["PIEZAS_PAGABLES"]))
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Estás intentando pagar más piezas de las que se han recibido, revisa tu captura nuevamente";
                    return false;
                }

                if(intval($producto["PIEZAS_PAGABLES"]) < 0)
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Estás intentando pagar menos de 0 piezas en algún producto, revisa tu captura nuevamente";
                    return false;
                }

                if(intval($producto["PIEZAS_PAGABLES"]) > 0)
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ORDEN_ENTRADA" =>  $cuenta_bd["ID_ORDEN_ENTRADA"],
                                                            "ID_EGRESO" => $id_egreso,
                                                            "ID_PRODUCTO_ENTRADA" => $producto["ID_DETALLE_ENTRADA"],
                                                            "PIEZAS_PAGADAS" => $producto["PIEZAS_PAGABLES"],
                                                            "COSTO_PIEZA" => $producto_bd["COSTO_INDIVIDUAL"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ]
                    );
                }

                $subtotal_detalle_productos += intval($producto["PIEZAS_PAGABLES"]) * floatval($producto_bd["COSTO_INDIVIDUAL"]);
            }

            $dif_ingreso_subtotal = abs(floatval($egreso["MONTO"]) - floatval($subtotal_detalle_productos));
            
            if($dif_ingreso_subtotal > 0.1) //0.1 es el umbral permitido de diferencia entre el cálculo del subtotal a detallar y el ingreso indicado es superado
            {
                $codigo_error = "INT-008";
                $mensaje_error = "El monto ingresado difiere del monto calculado por el detalle indicado por $ ".number_format($dif_ingreso_subtotal, 2).". Ajusta tu monto o el detalle (Se permite un máximo de 50 centavos de diferencia).";
                return false;
            }

            foreach ($egreso["ARCHIVOS"] as $archivo)
            {
                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_EGRESO" =>  $id_egreso,
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            //Inserción del egreso detallado ligado a una cuenta en la bitáctora 
            $resumen = "Este es un egreso proveniente de un pago detallado (ligado a una cuenta por pagar) \n de una orden de compra, con un saldo de: $" . $egreso["MONTO"];

            $egreso_cuenta_detallado_bd = $database -> insert(  "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_EGRESO" => $id_egreso,
                                                        "ID_PROVEEDOR" => $cuenta_bd["ID_PROVEEDOR"],
                                                        "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                        "MONTO" => $egreso["MONTO"],
                                                        "MONTO_ANTERIOR" => "0",
                                                        "MONTO_NUEVO" => $egreso["MONTO"],
                                                        "TIPO_PAGO" => $egreso["FORMA"],
                                                        "REFERENCIAS" => $egreso["REFERENCIA"],
                                                        "RESUMEN" => $resumen,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                    [
                                                        "SALDO[-]" => $egreso["MONTO"],
                                                        "STATUS" => $status_nuevo,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $status_nuevo = $cuenta_bd["STATUS"];

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_PAGAR" =>  $egreso["ID_CUENTA_POR_PAGAR"],
                                                        "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                                        "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" => $egreso["MONTO"],
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
    
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada correctamente, el egreso quedó registrado!", 
                    "message"=>"El saldo de tu cuenta se ha actualizado y el egreso junto con todo su detalle se registró exitosamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta ni registrar el egreso!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    
    print_r(json_encode($response));

}, $entidad."_insert_egreso_agregar_pago_a_cuenta_detallado");

//GET ALL EGRESOS SIN CUENTA POR PAGAR 
$router->map( 'GET', "$entidad/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $tipo = $_REQUEST["tipo"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $proveedor = $_REQUEST["proveedor"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO" => "DESC"]
    ];

    if ($tipo != 'null' && $tipo != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA"] = $tipo;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
    }
    if ($proveedor != 'null' && $proveedor != "") {
        $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    

    $respuesta = $database->action(function($database) use ($where, &$mensaje_error, &$codigo_error, $INSTANCIA, &$lista_egresos, &$monto_total, &$num_cuentas, &$monto_mensual)
    {
        $lista_egresos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                [
                                                    "[>]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA" => "ID"],
                                                    "[>]TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_DOCUMENTO" => "ID_DOCUMENTO"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.REFERENCIA",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_DOCUMENTO",
                                                    "TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS.NOMBRE(NOMBRE_DOCUMENTO)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                                    "SELECCIONADO" => Medoo\Medoo::raw("0"),
                                                ],
                                                $where
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        foreach ($lista_egresos as $key => $egreso) 
        {
            // Obtiene las categorizaciones para este egreso específico
            $categorizaciones = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                [
                                                    "[>]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID(ID_CATEGORIZACION_EGRESO)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID(ID_CATEGORIA)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN"
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO" => $egreso["ID"],
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO" => "EGRESO"
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        
            $lista_egresos[$key]["ID_CATEGORIA_PRIMARIA"] = null;
            $lista_egresos[$key]["ID_CATEGORIA_SECUNDARIA"] = null;
        
            foreach ($categorizaciones as $categoria) 
            {
                if ($categoria["ORDEN"] == 1) {
                    $lista_egresos[$key]["ID_CATEGORIA_PRIMARIA"] = $categoria["ID_CATEGORIA"];
                } elseif ($categoria["ORDEN"] == 2) {
                    $lista_egresos[$key]["ID_CATEGORIA_SECUNDARIA"] = $categoria["ID_CATEGORIA"];
                }
            }
        }
        
        $monto_total = $database->sum(
                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                        [
                                            "[>]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["ID_CUENTA_POR_PAGAR" => "ID"], 
                                            "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR" => "ID"] 
                                        ],
                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                        $where
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        $num_cuentas = count($lista_egresos);

        // Para obtención del total del mes actual/mes corriente
        $monto_mensual = $database->sum("TBL_KUBOTIX_CONTABILIDAD_EGRESOS", 
                                            "MONTO",
                                            [
                                                "FECHA_MOVIMIENTO[>=]" => date('Y-m-01')." 00:00:00",
                                                "FECHA_MOVIMIENTO[<=]" => date('Y-m-t')." 23:59:59",
                                                "ARCHIVADO" => 0,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$monto_mensual)
        { 
            $monto_mensual = 0;
        }
        return true;
    } , true);


    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $lista_egresos;
        $response["NUM_EGRESOS"] = $num_cuentas;
        $response["MONTO_TOTAL"] = $monto_total;
        $response["MONTO_MENSUAL"] = $monto_mensual;
        $response["LAST"] = $database->last();;
    }
    else
    {
        $response = [
            "response"=>"error",
            "title" => "¡No logramos obtener la lista de egresos!",
            "message"=>"No se pudo obtener la lista de egresos .<br> Código de error: <strong>".
                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                        " <br><strong>Contacte a su administrador y envie una captura del error para que puedan ayudarte.</strong>"
        ];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_egresos");

//INSERT EGRESO (SIN CUENTA POR PAGAR)
$router->map( 'POST', "$entidad/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $egreso = file_get_contents('php://input');
    $egreso = json_decode($egreso, true);

    $id_egreso_insertado = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($egreso, &$id_egreso_insertado, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        if($egreso["FECHA"])
        {
            $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_MOV_HISTORICOS"
                                    ]);
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($permiso_mov_historico[0]["VALOR"] == "false")
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                return false;
            }

            $fecha_hoy = (int)(date("Ymd"));
            $fecha_historica = (int)(implode("", explode("-", explode("T", $egreso["FECHA"])[0])));
            if($fecha_historica > $fecha_hoy)
            {
                $codigo_error = "INT-002";
                $mensaje_error = "Debe seleccionar una fecha pasada";
                return false;
            }

        }

        $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                    "MONTO" => $egreso["MONTO"],
                                                    "FORMA" => $egreso["FORMA"],
                                                    "REFERENCIA" => $egreso["REFERENCIA"],
                                                    "ID_DOCUMENTO" => $egreso["ID_DOCUMENTO"] ?? null,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_MOVIMIENTO" => $egreso["FECHA"] ? $egreso["FECHA"] : date("Y-m-d H:i:s")
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // Obtener el ID_EGRESO después de la inserción en la tabla "TBL_KUBOTIX_CONTABILIDAD_EGRESOS"
        $id_egreso_insertado = $database -> id();

        foreach ($egreso["ARCHIVOS"] as $archivo)
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_EGRESO" => $id_egreso_insertado,
                                                        "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                        "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        
        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
        {
            if( !isset($egreso["ID_CATEGORIA_PRIMARIA"]) || $egreso["ID_CATEGORIA_PRIMARIA"] == null || $egreso["ID_CATEGORIA_PRIMARIA"] == '')
            {
                $codigo_error = "INT-006";
                $mensaje_error = "Existe un error en la captura de categoría primaria";
                return false;
            }

            if( !isset($egreso["ID_CATEGORIA_SECUNDARIA"]) || $egreso["ID_CATEGORIA_SECUNDARIA"] == null || $egreso["ID_CATEGORIA_SECUNDARIA"] == '')
            {
                $codigo_error = "INT-007";
                $mensaje_error = "Existe un error en la captura de categoría secundaria";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_PRIMARIA"],
                                                            "ID_EGRESO" => $id_egreso_insertado,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "ID_EGRESO" => $id_egreso_insertado,
                                                                "USUARIO_CREACION" => $USUARIO,
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
        {
            //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
            $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "EGRESO",
                                                                    "ORDEN" => "1",
                                                                    "ARCHIVADO" => "0"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$categoria_general_primaria)
            {
                $codigo_error = "INT-008";
                $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                            "ID_EGRESO" => $id_egreso_insertado,
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
            $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "EGRESO",
                                                                    "ORDEN" => "2",
                                                                    "ARCHIVADO" => "0"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$categoria_general_secundaria)
            {
                $codigo_error = "INT-009";
                $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                "ID_EGRESO" => $id_egreso_insertado,
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
        }
        

        $egreso_bd = $database -> get( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS", "*",
        										[
        											"ID" => $id_egreso_insertado,
        											"ID_INSTANCIA" => $INSTANCIA,
        											"ARCHIVADO" => "0"
        											]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores
        {
        	$codigo_error = $error_info[1];
        	$mensaje_error = $error_info[2];
        	return false;
        }
        
        //Inserción a la tabla bitácora
        $resultado_bitacora = $database->insert(    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_EGRESO" => $id_egreso_insertado,
                                                            "DESCRIPCION" => $egreso_bd["DESCRIPCION"],
                                                            "MONTO" => $egreso_bd["MONTO"],
                                                            "MONTO_ANTERIOR" => "0",
                                                            "MONTO_NUEVO" => $egreso_bd["MONTO"],
                                                            "TIPO_PAGO" => $egreso_bd["FORMA"],
                                                            "REFERENCIAS" => $egreso_bd["REFERENCIA"],
                                                            "RESUMEN" => '',
                                                            "USUARIO_MOVIMIENTO" => $USUARIO,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                                            "FECHA_MOVIMIENTO" => $egreso_bd["FECHA_MOVIMIENTO"]
                                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
        
    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Egreso creado correctamente!", 
                    "message"=>"Tu egreso fue creado exitosamente con el ID <br><strong>".$id_egreso_insertado."</strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear el egreso!", 
                    "message"=>"Hubo un problema interno al intentar crear egreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_egreso");

//UPDATE EGRESO BY ID
$router->map( 'PUT', "$entidad/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $egreso = file_get_contents('php://input');
    $egreso = json_decode($egreso, true);
    if (isset($egreso["ID_CUENTA_X_PAGAR"])) {
        $egreso["ID_CUENTA_POR_PAGAR"] = $egreso["ID_CUENTA_X_PAGAR"];
    }
    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_EGRESOS", ["ID" => $egreso["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $egreso["ID"] . " no existe o ha sido eliminada anteriormente.";
    }/*
    else if ($egreso["ID_CUENTA_POR_PAGAR"] !== null) 
    {
        $codigo_error = "INT-002";
        $mensaje_error = "No se pueden actualizar egresos ligados a cuentas por pagar";
    }*/
    
    else
    {
        $respuesta = $database->action(function($database) use ($egreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_apiserver) 
        {
                $tiene_cuenta_ligada = isset($egreso["ID_CUENTA_POR_PAGAR"]) && $egreso["ID_CUENTA_POR_PAGAR"] !== null;
                $id_cuenta_por_pagar = $tiene_cuenta_ligada ? $egreso["ID_CUENTA_POR_PAGAR"] : null;
            if($egreso["FECHA"])
            {
                $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
                                        ]);
                
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $puede_modificar_fecha = true; //Variable para saber si mostrar o no el cambio de fecha histórica en el resumen

                if($permiso_mov_historico[0]["VALOR"] == "false")
                {
                    $puede_modificar_fecha = false;
                    $codigo_error = "INT-001";
                    $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                    return false;
                }

            }

            //Incio del código usado para rastrear los cambios y mostarlo en la bitácora
            $monto_anterior = 0;
            $monto_nuevo = 0;

            $egreso_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_EGRESOS", "*",
                                                        [
                                                            "ID" => $egreso["ID"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0"
                                                        ]
            );

            //VALIDACIÓN PARA SOLICITAR PERMISOS
            $permiso = 2;

            try {
                // Ruta correcta del servicio de privilegios
                $url_permiso = rtrim($global_apiserver, '/') .
                    "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                    "fecha_movimiento=" . urlencode($egreso_bd["FECHA_MOVIMIENTO"]) .
                    "&operacion=ACTUALIZACION";

                $ch = curl_init($url_permiso);

                // Reenvío de sesión/token al servicio
                $headers = [];
                if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
                if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
                if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }

                // Opcional: reenviar cookies si tu auth usa cookies
                $cookieString = '';
                if (!empty($_COOKIE)) {
                    $pairs = [];
                    foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                    $cookieString = implode('; ', $pairs);
                }

                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 8,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false, // desactiva si tu apiserver usa cert self-signed
                ]);
                if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
                if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

                $raw = curl_exec($ch);
                if ($raw !== false) {
                    $json = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                        $permiso = (int)$json["permiso"];
                    } else {
                        error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                        $permiso = 2;
                    }
                } else {
                    error_log("Privilegios cURL error: " . curl_error($ch));
                    $permiso = 2;
                }
                curl_close($ch);
            } catch (Throwable $e) {
                error_log("Privilegios exception: " . $e->getMessage());
                $permiso = 2;
            }

            if ($permiso === 2) {
                // Error interno al consultar privilegios
                $codigo_error = "INT-002";
                $mensaje_error = "Error interno al validar privilegios de eliminación.";
                return false;
            }

            if ($permiso === 0) {
                // Usuario NO tiene permitido eliminar esta cuenta
                $codigo_error = "PERM-001";
                $mensaje_error = "No tienes permiso para actualizar este egreso";
                return false;
            }

            // ===========================================================
            // AJUSTE CONTABLE SI EL EGRESO TIENE CUENTA POR PAGAR LIGADA
            // ===========================================================

            $tiene_cuenta_ligada = isset($egreso["ID_CUENTA_X_PAGAR"]) && $egreso["ID_CUENTA_POR_PAGAR"] !== null;

            if ($tiene_cuenta_ligada)
            {
                //Obtener cuenta
                $cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*", [
                    "ID" => $egreso["ID_CUENTA_POR_PAGAR"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]);

                if (!$cuenta)
                {
                    $codigo_error = "CTA-001";
                    $mensaje_error = "La cuenta ligada no existe.";
                    return false;
                }

                // Obtener montos anteriores y nuevos
                $monto_anterior_egreso = round($egreso_bd["MONTO"],2);
                $monto_nuevo_egreso    = round($egreso["MONTO"],2);

                // Diferencia (egresos RESTAN al saldo)
                $diferencia = round ($monto_nuevo_egreso - $monto_anterior_egreso,2);

                //Calcular nuevo saldo en la cuenta
                $saldo_anterior = round($cuenta["SALDO"],2);
                $saldo_nuevo    = round($saldo_anterior - $diferencia,2);

                // 1) Validar que el nuevo saldo NO sea mayor al monto total de la cuenta
                if ($saldo_nuevo > round($cuenta["MONTO_PAGABLE"],2)) {
                    $codigo_error = "SALDO-001";
                    $mensaje_error = "El nuevo saldo no puede ser mayor al monto total de la cuenta.";
                    return false;
                }

                // 2) Validar que el saldo NO sea negativo
                if ($saldo_nuevo < 0) {
                    $codigo_error = "SALDO-002";
                    $mensaje_error = "El nuevo saldo no puede quedar en negativo.";
                    return false;
                }

                // 3) Determinar nuevo estado
                if ($saldo_nuevo == 0) {
                    // Totalmente pagada
                    $estado_nuevo = "PAGADO";
                } else if ($saldo_nuevo > 0) {
                    // (incluye reabrir cuentas que ya estaban pagadas)
                    $estado_nuevo = "PROCESO";
                } else {
                    // Seguridad extra (no debería llegar aquí)
                    $estado_nuevo = $cuenta["STATUS"];
                }

                // Actualizar cuenta por pagar
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", [
                    "SALDO" => $saldo_nuevo,
                    "STATUS" => $estado_nuevo,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ], [
                    "ID" => $cuenta["ID"],
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                // Insertar bitácora de MOVIMIENTOS DE CUENTA
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS", [
                    "ID_INSTANCIA"=> $INSTANCIA,
                    "ID_CUENTA_POR_PAGAR"=> $cuenta["ID"],

                    // Montos correctos de la tabla
                    "MONTO_PAGABLE_ANTERIOR" => floatval($monto_anterior_egreso),
                    "MONTO_PAGABLE_NUEVO"    => floatval($monto_nuevo_egreso),

                    "SALDO_ANTERIOR"=> $saldo_anterior,
                    "MONTO_MOVIMIENTO"=> $diferencia,
                    "SALDO_NUEVO"=> $saldo_nuevo,

                    "STATUS_ANTERIOR" => $cuenta["STATUS"],
                    "STATUS_NUEVO"=> $estado_nuevo,

                    "COMENTARIOS"            => "Actualización de egreso ligada a cuenta por pagar",
                    "RESUMEN"                => "El egreso ID {$egreso["ID"]} fue modificado y se ajustó el saldo de la cuenta",

                    "USUARIO_MOVIMIENTO" => $USUARIO,
                    "USUARIO_CREACION"=> $USUARIO,
                    "USUARIO_ACTUALIZACION"  => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }


            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $monto_anterior = $egreso_bd["MONTO"];
            $monto_actual = floatval($egreso_bd["MONTO"]);
            $monto_nuevo = $egreso["MONTO"] - $monto_actual;

            //Variables y ciclos para rastrear los cambios hechos en el registro del egreso y que se muestren en la columna "RESUMEN"
            $guardar_cambios = ["DESCRIPCION", "FORMA", "REFERENCIA"]; //Variable que almacena en un arreglo las columnas de la tabla Egresos
            $fecha_movimiento_anterior = $egreso_bd["FECHA_MOVIMIENTO"];
            $valores_actuales = []; //Variable que almacena en un arreglo el contenido actual de las columnas de la tabla Egresos
            $cambios_realizados = []; //Variable que almacena en un arreglo los cambios que se hiceron a las columnas de la tabla Egresos

            foreach ($guardar_cambios as $columna) 
            {
                $valores_actuales[$columna] = $egreso_bd[$columna];
            }

            foreach ($guardar_cambios as $columna) 
            {
                $cambios_realizados[$columna] = 
                [
                    'anterior' => $egreso_bd[$columna],
                    'nuevo' => $egreso[$columna],
                ];
            }
            //Fin del código usado para rastrear los cambios y mostarlo en la bitácora
            
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                    [
                                                        "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                        "MONTO" => $egreso["MONTO"],
                                                        "FORMA" => $egreso["FORMA"],
                                                        "REFERENCIA" => $egreso["REFERENCIA"],
                                                        "ID_DOCUMENTO" => $egreso["ID_DOCUMENTO"] ?? null,
                                                        "FECHA_MOVIMIENTO" => $egreso["FECHA"] ? $egreso["FECHA"] : date("Y-m-d H:i:s")
                                                    ],
                                                    [
                                                        "ID" => $egreso["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
            );

            //Variables y ciclos para rastrear los cambios hechos en el registro del egreso y que se muestren en la columna "RESUMEN"
            $valores_actualizados = [];
            foreach ($guardar_cambios as $columna) 
            {
                $valores_actualizados[$columna] = $egreso[$columna];
            }

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            

            foreach ($egreso["ARCHIVOS"] as $archivo)
            {
                if($archivo["ID"])
                {
                    $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                            [
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $archivo["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                    );
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_EGRESO" => $egreso["ID"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                    );
                }

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                        [
                                                                            "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                        ],
                                                                        [
                                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                        ],
                                                                        [
                                                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                        ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                // validar si se agrego una categoria primaria
                if($egreso["ID_CATEGORIA_PRIMARIA"] != null && $egreso["ID_CATEGORIA_PRIMARIA"] != "")
                {
                    //validar si ya existe la categorizacion
                    $categoria_primaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS", 
                                                    [
                                                        "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID",
                                                    ], 
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO" => $egreso["ID"],
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 1,
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0
                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    //si existe se actualiza si no se inserta
                    if($categoria_primaria)
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                             [
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_PRIMARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_primaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                        );
                    }
                    else
                    {
                        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                             [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_PRIMARIA"],
                                                                "ID_EGRESO" => $egreso["ID"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                

                                                            ]
                        );
                        
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                //validar si se agrego una categoria secundaria
                if($egreso["ID_CATEGORIA_SECUNDARIA"] != null && $egreso["ID_CATEGORIA_SECUNDARIA"] != "")
                {
                    //validar si ya existe la categorizacion
                    $categoria_secundaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS", 
                                                    [
                                                        "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO" => $egreso["ID"],
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 2,
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0
                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    //si existe se actualiza si no se inserta
                    if($categoria_secundaria)
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                             [
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_secundaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                        );
                    }
                    else
                    {
                        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                             [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "ID_EGRESO" => $egreso["ID"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                

                                                            ]
                        );
                        
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
            }

            $egreso_bd = $database -> get(   "TBL_KUBOTIX_CONTABILIDAD_EGRESOS", "*",
                                                [
                                                    "ID" => $egreso["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]

            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $fecha_movimiento_actualizada = $egreso_bd["FECHA_MOVIMIENTO"];
            
            $monto_nuevo = $egreso_bd["MONTO"];
            $monto_total = $monto_nuevo - $monto_anterior;

            //Condiciones para rastrear los cambios hechos en el registro del egreso y que se muestren en la columna "RESUMEN"
            $resumen = [];

            if ($monto_nuevo != $monto_anterior) 
            {          
                $resumen[] = "Se ha actualizado el egreso con un saldo de: $" . $monto_anterior . " a: $" . $monto_nuevo;
            } else 
            {            
                $resumen[] = "No se realizaron cambios en el monto para el egreso";
            }

            if ($puede_modificar_fecha && $fecha_movimiento_anterior !== $fecha_movimiento_actualizada) 
            {           
                $resumen[] = "Cambio de fecha de: " . $fecha_movimiento_anterior . " a: " . $fecha_movimiento_actualizada;
            }

            $mostrado_cambios = false;
            foreach ($cambios_realizados as $columna => $valores) 
            { 
                if ($valores['anterior'] !== $valores['nuevo']) 
                {   
                    if (!$mostrado_cambios) 
                    {
                        $resumen[] = "Cambio(s) en: \n";
                        $mostrado_cambios = true;
                    }
                    
                    if ($columna === 'REFERENCIA') 
                    {
                        if (empty($valores['anterior']) && !empty($valores['nuevo'])) 
                        {
                            // Caso 1: No hay valor anterior en la columa referencia porque el tipo de pago anterior registrado fue efectivo
                            $mensaje_cambio = "Referencia: (No hay valor anterior porque el tipo de pago es en efectivo) → " . $valores['nuevo'] . ", ";
                        } elseif (!empty($valores['anterior']) && empty($valores['nuevo'])) 
                        {
                            // Caso 2: No hay valor nuevo en la columna referencia porque el tipo de pago es en efectivo
                            $mensaje_cambio = "Referencia: " . $valores['anterior'] . " → (No hay cambio porque el tipo de pago es en efectivo), ";
                        } else 
                        {
                            // Caso 3: Cambio normal en la referencia
                            $mensaje_cambio = "Referencia: " . $valores['anterior'] . " → " . $valores['nuevo'] . ", ";
                        }
                    } else 
                    {
                        // Mostrar el resto de cambios de las columnas
                        $mensaje_cambio = ucfirst($columna) . ": " . $valores['anterior'] . " → " . $valores['nuevo'] . ", ";
                    }

                    $resumen[] = $mensaje_cambio;
                }
            }
            
            $resumen_final = implode("\n", $resumen);

            //Inserción de movimientos del egreso en bitácora
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_EGRESO" => $egreso["ID"],
                                                        "DESCRIPCION" => $egreso["DESCRIPCION"],
                                                        "MONTO" => $monto_total,
                                                        "MONTO_ANTERIOR" => $monto_anterior,
                                                        "MONTO_NUEVO" => $monto_nuevo,
                                                        "TIPO_PAGO" => $egreso_bd["FORMA"],
                                                        "REFERENCIAS" => $egreso_bd["REFERENCIA"],
                                                        "RESUMEN" => $resumen_final,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => $egreso_bd["FECHA_MOVIMIENTO"]
                                                    ]

            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
   
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Egreso actualizado correctamente!", 
                    "message"=>"El egreso y archivos del egreso se actualizaron correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar el egreso!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu egreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_egreso_by_id");

//DELETE LÓGICO DEL EGRESO BY ID (SIN CUENTA POR PAGAR)
$router->map('DELETE', "$entidad/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $id_egreso = $_REQUEST['ID'];
    $cambio = $_REQUEST['cambio'];
    $codigo_error = "";
    $mensaje_error = "";

    //Para pruebasr
    $data_cuenta= null;
    $saldo_nuevo= null;

    $respuesta = $database->action(function($database) use ($id_egreso,$cambio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_apiserver, &$data_cuenta, &$saldo_nuevo) 
    {
        // Verificar si el egreso tiene ID_CUENTA_POR_PAGAR
        $egreso_bd = $database->get("TBL_KUBOTIX_CONTABILIDAD_EGRESOS", 
                                                    "*", 
                                                    [
                                                        "ID" => $id_egreso
                                                    ]
        );
        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        //VALIDACIÓN PARA SOLICITAR PERMISOS
        $permiso = 2;

        try {
            $url_permiso = rtrim($global_apiserver, '/') .
                "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                "fecha_movimiento=" . urlencode($egreso_bd["FECHA_CREACION"]) .
                "&operacion=ELIMINACION";

            $ch = curl_init($url_permiso);

            $headers = [];
            if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
            if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
            if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }
            $cookieString = '';
            if (!empty($_COOKIE)) {
                $pairs = [];
                foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                $cookieString = implode('; ', $pairs);
            }

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
            if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

            $raw = curl_exec($ch);
            if ($raw !== false) {
                $json = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                    $permiso = (int)$json["permiso"];
                } else {
                    error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                    $permiso = 2;
                }
            } else {
                error_log("Privilegios cURL error: " . curl_error($ch));
                $permiso = 2;
            }
            curl_close($ch);
        } catch (Throwable $e) {
            error_log("Privilegios exception: " . $e->getMessage());
            $permiso = 2;
        }

        if ($permiso === 2) {
            // Error interno al consultar privilegios
            $codigo_error = "INT-002";
            $mensaje_error = "Error interno al validar privilegios de eliminación.";
            return false;
        }

        if ($permiso === 0) {
            // Usuario NO tiene permitido eliminar esta cuenta
            $codigo_error = "PERM-001";
            $mensaje_error = "No tienes permiso para eliminar este ingreso";
            return false;
        }

        //SI TIENE CUENTA POR PAGAR
        if($egreso_bd["ID_CUENTA_POR_PAGAR"] !== null){
             $data_cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", 
                                                    [
                                                        "SALDO", "STATUS", "MONTO_PAGABLE", "MONTO_TOTAL"
                                                    ], 
                                                    [
                                                        "ID" => $egreso_bd["ID_CUENTA_POR_PAGAR"],
                                                        "ARCHIVADO"=>0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            //Calcular el saldo nuevo
            $saldo_anterior = floatval($data_cuenta["SALDO"]);
            $saldo_egreso = floatval($egreso_bd["MONTO"]);
            $saldo_nuevo = $saldo_anterior+$saldo_egreso;

            //Evaluar para cambiar STATUS y SALDO de la cuenta por pagar
            if($cambio && $saldo_nuevo>0 && ($data_cuenta["STATUS"] == "PAGADA" || $data_cuenta["STATUS"] == "PAGADO") ){
                //Hacer update a la cuenta_por_pagar en STATUS y SALDO
                $update_cuenta_data=
                [
                    "SALDO"=>$saldo_nuevo,
                    "STATUS"=>"PROCESO",
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ];
            }else{
                $update_cuenta_data=
                [
                    "SALDO"=>$saldo_nuevo,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ];
            }
            //ACTUALIZAR LA CUENTA POR PAGAR
            $resultado = $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                $update_cuenta_data,
                [
                    "ID" => $egreso_bd["ID_CUENTA_POR_PAGAR"],
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
                //Añadir registro a la bitacora de cuentas
                $resultado = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                [
                    "ID_INSTANCIA"=>$INSTANCIA,
                    "ID_CUENTA_POR_PAGAR"=>$egreso_bd["ID_CUENTA_POR_PAGAR"],
                    "MONTO_PAGABLE_ANTERIOR"=>$data_cuenta["MONTO_PAGABLE"],
                    "MONTO_PAGABLE_NUEVO"=> $data_cuenta["MONTO_PAGABLE"],
                    "MONTO_MOVIMIENTO"=> $saldo_egreso,
                    "SALDO_ANTERIOR"=>$saldo_anterior,
                    "SALDO_NUEVO"=>$saldo_nuevo,
                    "STATUS_ANTERIOR"=>$data_cuenta["STATUS"],
                    "STATUS_NUEVO"=>($cambio)?"PROCESO":$data_cuenta["STATUS"],
                    "USUARIO_MOVIMIENTO"=>$USUARIO,
                    "RESUMEN"=>($cambio)?"Modificación de saldo y status":"Modificación de saldo" ,
                    "USUARIO_CREACION"=>$USUARIO,
                    "USUARIO_ACTUALIZACION"=>$USUARIO,
                    "COMENTARIOS"=>($cambio)?"Modificación de saldo y status por eliminación de egreso":"Modificación de saldo por eliminación de egreso"
                ]);
                $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
        }
        //SI NO TIENE CUENTA POR PAGAR, SIGUE EL PROCESO NORMAL
        //Archivar el egreso -> No tiene USUARIO_ACTUALIZACION
        $resultado = $database -> update(
            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
            ["ARCHIVADO" => "1"],
            ['ID' => $id_egreso]
        );

        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Archivar detalles de egreso:
        $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
        ["ARCHIVADO" => "1", "USUARIO_ACTUALIZACION"=>$USUARIO],
        ['ID_EGRESO' => $id_egreso]
        );
        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Archivar los archivos de egreso
        $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
        ["ARCHIVADO" => "1", "USUARIO_ACTUALIZACION"=>$USUARIO],
        ['ID_EGRESO' => $id_egreso]
        );
        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Inserción de movimientos del ingreso en bitáctora 
        $resultado = $database -> insert( "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
        [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_EGRESO" => $egreso_bd["ID"],
        "DESCRIPCION" => $egreso_bd["DESCRIPCION"],
        "MONTO" => $egreso_bd["MONTO"],
        "MONTO_ANTERIOR" => $egreso_bd["MONTO"],
        "MONTO_NUEVO" => 0.00,
        "TIPO_PAGO" => $egreso_bd["FORMA"],
        "REFERENCIAS" => $egreso_bd["REFERENCIA"],
        "RESUMEN" => "Egreso eliminado con los datos presentados en este registro",
        "USUARIO_MOVIMIENTO" => $USUARIO,
        "USUARIO_CREACION" => $USUARIO,
        "FECHA_MOVIMIENTO" => $egreso_bd["FECHA_MOVIMIENTO"]
        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
        }
        
        return true;
        
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "Egreso eliminado correctamente!", 
                    "message"=>"Tu egreso fue actualizada con éxito.",
                    "OE" => $_REQUEST['ID']
                ];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar el egreso!", 
                    "message"=>"Hubo un problema interno al intentar eliminar el egreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_egreso_by_id");

//GET ALL ARCHIVOS DE EGRESO POR ID
$router->map( 'GET', "$entidad/archivos/egresos/", function(){
    global $database, $INSTANCIA;

    $lista_archivos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_EGRESO" => $_REQUEST["id_egreso"]
                                                ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_archivos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_archivos_egreso_by_id");


// ******************************************************************************************
// *************************************** CUENTAS POR COBRAR *****************************************
// ******************************************************************************************

//Servicio de uso específico de combinación para info completa de todas las cuentas 
$router->map( 'GET', "$entidad/cuentas_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $status = $_REQUEST["status"];
    $tipo_cuenta = $_REQUEST["tipo_cuenta"];
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $codigo_orden_venta = $_REQUEST["codigo_orden_venta"];

    $id_orden_venta = $_REQUEST["id_orden_venta"];
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID" => "DESC"]
    ];

    if ($id_orden_venta && $id_orden_venta != 'null' && $id_orden_venta != "") {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID"] = $id_orden_venta;
    }
    if ($codigo_orden_venta && $codigo_orden_venta != 'null' && $codigo_orden_venta != "") {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO[~]"] = $codigo_orden_venta;
    }
    if ($status != 'null' && $status != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS"] = $status;
    }
    if ($tipo_cuenta != 'null' && $tipo_cuenta != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_TIPO"] = $tipo_cuenta;
    }
    if ($cliente != 'null' && $cliente != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE"] = $cliente;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ALMACEN"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_cuentas = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                [
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTe" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(CLIENTE)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(ORDEN)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID(ID_TIPO_CUENTA)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ALMACEN",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_TOTAL",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE"
                                                ],
                                                $where
    );        

    $num_cuentas = count($lista_cuentas);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_cuentas;
        $response["NUM_CUENTAS"] = $num_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_cuentas_x_cobrar");


// GET ALL ARCHIVOS DE UNA CUENTA POR COBRAR
$router->map( 'GET', "$entidad/archivos/cuenta_por_cobrar_by_id/", function(){
    global $database, $INSTANCIA;

    $lista_archivos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CUENTA" => $_REQUEST["id_cuenta"]
                                                ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_archivos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_archivos_cuenta_x_cobrar_by_id");

//INSERT CUENTA POR COBRAR SIN ORDEN DE VENTA LIGADA
$router->map( 'POST', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta_por_cobrar = file_get_contents('php://input');
    $cuenta_por_cobrar = json_decode($cuenta_por_cobrar, true);

    $id_cuenta_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($cuenta_por_cobrar, &$id_cuenta_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CLIENTE" => $cuenta_por_cobrar["ID_CLIENTE"],
                                                    "ID_ALMACEN" => $cuenta_por_cobrar["ID_ALMACEN"],
                                                    "ID_TIPO" => $cuenta_por_cobrar["ID_TIPO"],
                                                    "MONTO_TOTAL" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                                    "MONTO_PAGABLE" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                                    "SALDO" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                                    "STATUS" => $cuenta_por_cobrar["STATUS"],
                                                    "DETALLABLE" => "0",
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_cuenta_insertada = $database -> id();

        foreach ($cuenta_por_cobrar["ARCHIVOS"] as $archivo)
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA" =>  $id_cuenta_insertada,
                                                        "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                        "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        
        $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $id_cuenta_insertada,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CUENTA_POR_COBRAR" =>  $id_cuenta_insertada,
                                                    "MONTO_PAGABLE_ANTERIOR" => "0",
                                                    "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                    "SALDO_ANTERIOR" => "0",
                                                    "MONTO_MOVIMIENTO" =>  $cuenta_bd["SALDO"],
                                                    "SALDO_NUEVO" => $cuenta_bd["SALDO"],
                                                    "STATUS_NUEVO" => $cuenta_por_cobrar["STATUS"],
                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Cuenta creada correctamente!", 
                    "message"=>"Tu cuenta por cobrar fue creada exitosamente con el ID <br><strong>".$id_cuenta_insertada."</strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear la cuenta por cobrar!", 
                    "message"=>"Hubo un problema interno al intentar crear tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_cuenta_por_cobrar");

//UPDATE CUENTA POR COBRAR (MONTO_PAGABLE, SALDO Y STATUS DINÁMICAMENTE)
$router->map( 'PUT', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta_por_cobrar = file_get_contents('php://input');
    $cuenta_por_cobrar = json_decode($cuenta_por_cobrar, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["ID" => $cuenta_por_cobrar["ID"], "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $cuenta_por_cobrar["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($cuenta_por_cobrar, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $pagable_anterior = 0;
            $pagable_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $cuenta_por_cobrar["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_anterior = $cuenta_bd["SALDO"];
            $pagable_anterior = $cuenta_bd["MONTO_PAGABLE"];
            $status_anterior = $cuenta_bd["STATUS"];

            $monto_abonado_actual = floatval($cuenta_bd["MONTO_PAGABLE"]) - floatval($cuenta_bd["SALDO"]);

            if($monto_abonado_actual > floatval($cuenta_por_cobrar["MONTO_PAGABLE"]))
            {
                $codigo_error ="INT-003";
                $mensaje_error = "El monto pagable no puede ser menor que lo ya abonado a la cuenta, contacte a su departamento financiero";
                return false;
            }

            $status_real = $cuenta_por_cobrar["STATUS"];

            if($monto_abonado_actual == floatval($cuenta_por_cobrar["MONTO_PAGABLE"]))
            {
                $status_real = "PAGADO";
            }
            $saldo = $cuenta_por_cobrar["MONTO_PAGABLE"] - $monto_abonado_actual;

            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                    [
                                                        "MONTO_PAGABLE" => $cuenta_por_cobrar["MONTO_PAGABLE"],
                                                        "SALDO" => $saldo,
                                                        "STATUS" => $status_real,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $cuenta_por_cobrar["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            foreach ($cuenta_por_cobrar["ARCHIVOS"] as $archivo)
            {
                if($archivo["ID"])
                {
                    $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR",
                                                            [
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $archivo["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                    );
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA" =>  $cuenta_por_cobrar["ID"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                    );
                }
                

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            


            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $cuenta_por_cobrar["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $pagable_nuevo = $cuenta_bd["MONTO_PAGABLE"];
            $movimiento = floatval($pagable_anterior) - floatval($pagable_nuevo);
            $movimiento = $movimiento < 0? (-1 * $movimiento) : $movimiento;
            $status_nuevo = $cuenta_bd["STATUS"];

            //Inserción en bitácora de movimientos en cuenta
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_COBRAR" => $cuenta_por_cobrar["ID"],
                                                        "MONTO_PAGABLE_ANTERIOR" => $pagable_anterior,
                                                        "MONTO_PAGABLE_NUEVO" => $pagable_nuevo,
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" =>  $movimiento,
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
    
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada correctamente!", 
                    "message"=>"El monto pagable y archivos de la cuenta se actualizaron correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_update_cuenta_por_cobrar");

//DELETE CUENTA POR COBRAR BY ID
$router->map('DELETE', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $codigo_error = null;
    $mensaje_error = "";

    //pruebas
    $ingresos = [];
    $ingresos_ids = [];
    $bitacora_data = [];

    //Recibir body
    $data_coment = file_get_contents('php://input');
    $data_coment = json_decode($data_coment, true);

    $comentarios = $data_coment['comentarios'] ?? '';


    $id_cuenta_por_borrar = $_REQUEST["id"];

    //Comprobar primero que la cuenta exista
    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["ID" => $id_cuenta_por_borrar, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $id_cuenta_por_borrar . " no existe o ha sido eliminada anteriormente.";
    }
    else{
        $response = $database->action(function($database) use ($id_cuenta_por_borrar, &$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, $global_apiserver, &$ingresos, &$ingresos_ids,&$bitacora_data, &$comentarios){
            //Obtener ingresos asociados con cuenta
            $ingresos = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", [
                "ID","DESCRIPCION", "MONTO", "FORMA", "REFERENCIA", "FECHA_MOVIMIENTO", "USUARIO_CREACION"
            ],
            [
                "ID_CUENTA_POR_COBRAR" => $id_cuenta_por_borrar,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
            );
            $err = $database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //Por cada INGRESO archivar cada detalle de ingreso
            //Verificar que Medoo de el arreglo correcto y corregirlo
            $ingresos_ids = [];
            if ($ingresos) {
                foreach ($ingresos as $v) {
                    if (is_array($v) && isset($v['ID'])) $ingresos_ids[] = $v['ID'];
                    else $ingresos_ids[] = $v;
                }
            }
            //Cambiar cada uno de los detalles de ingreso
            if(!empty($ingresos_ids)){
                // Archivar cada detalle
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE",
                [
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_INGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Archivar cada categorizacion de ingreso 
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_INGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Archivar cada archivo de ingreso
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_INGRESO" => $ingresos_ids,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                //Cambiar cada uno de los ingresos
                //No tiene USUARIO_ACTUALIZACION
                $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                [
                    "ARCHIVADO"=>1,
                ],
                [
                    "ID_CUENTA_POR_COBRAR"=>$id_cuenta_por_borrar,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
                
                //Ingresar en la bitacora por cada registro en $ingresos_ids
                $bitacora_data = [];
                foreach($ingresos as $ingreso){
                    //Obtener los datos para las bitacoras
                    $bitacora_data[]=[
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_INGRESO" => $ingreso["ID"],
                        "DESCRIPCION"=> $ingreso["DESCRIPCION"]??null,
                        "MONTO"=> $ingreso["MONTO"]??0.0,
                        "MONTO_ANTERIOR" => $ingreso["MONTO"]??0.0,
                        "MONTO_NUEVO"=> $ingreso["MONTO"]??0.0,
                        "TIPO_PAGO"=> $ingreso["FORMA"]??"",
                        "REFERENCIAS"=> $ingreso["REFERENCIA"]??null,
                        "COMENTARIOS" => "Archivado por eliminación de cuenta por cobrar ligada",
                        "RESUMEN"=> "Archivado por eliminación de cuenta por cobrar ligada",
                        "FECHA_MOVIMIENTO"=> $ingreso["FECHA_MOVIMIENTO"] ?? date("Y-m-d H:i:s"),
                        "USUARIO_MOVIMIENTO"=>$ingreso["USUARIO_CREACION"],
                        "USUARIO_CREACION"=>$USUARIO,
                        "USUARIO_ACTUALIZACION"=>$USUARIO
                    ];

                }

                // Ingresar datos a la bitacora
                if(!empty($bitacora_data)){
                    $ingreso_bitacora = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                    $bitacora_data
                    );
                    $err =$database->error();
                    if($err[2]){
                        $codigo_error = $err[1];
                        $mensaje_error = $err[2];
                        return false;
                    }
                }
            }

            //Consultar info de cuenta
            $detalle_cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",[
                "ID", "MONTO_TOTAL","MONTO_PAGABLE","SALDO", "STATUS", "FECHA_CREACION"
            ],
            ["ID" => $id_cuenta_por_borrar, "ID_INSTANCIA" => $INSTANCIA]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //VALIDACIÓN PARA SOLICITAR PERMISOS
            $permiso = 2;

            try {
                $url_permiso = rtrim($global_apiserver, '/') .
                    "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                    "fecha_movimiento=" . urlencode($detalle_cuenta["FECHA_CREACION"]) .
                    "&operacion=ELIMINACION";

                $ch = curl_init($url_permiso);

                $headers = [];
                if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
                if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
                if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }
                $cookieString = '';
                if (!empty($_COOKIE)) {
                    $pairs = [];
                    foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                    $cookieString = implode('; ', $pairs);
                }

                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 8,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
                if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

                $raw = curl_exec($ch);
                if ($raw !== false) {
                    $json = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                        $permiso = (int)$json["permiso"];
                    } else {
                        error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                        $permiso = 2;
                    }
                } else {
                    error_log("Privilegios cURL error: " . curl_error($ch));
                    $permiso = 2;
                }
                curl_close($ch);
            } catch (Throwable $e) {
                error_log("Privilegios exception: " . $e->getMessage());
                $permiso = 2;
            }


            if ($permiso === 2) {
                // Error interno al consultar privilegios
                $codigo_error = "INT-002";
                $mensaje_error = "Error interno al validar privilegios de eliminación.";
                return false;
            }

            if ($permiso === 0) {
                // Usuario NO tiene permitido eliminar esta cuenta
                $codigo_error = "PERM-001";
                $mensaje_error = "No tienes permiso para eliminar esta cuenta por cobrar";
                return false;
            }

            //Archivar archivos de cuentas x cobrar
            $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR",[
                    "ARCHIVADO"=>1,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ],
                [
                    "ID_CUENTA" => $id_cuenta_por_borrar,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

            //Archivar la cuenta por cobrar
            $result = $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION"=> $USUARIO
            ],
            [
                "ID"=>$id_cuenta_por_borrar,
                "ID_INSTANCIA"=>$INSTANCIA
            ]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }

            //Agregar registro en bitacora TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS
            
            $result = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
            [
                "ID_INSTANCIA"=>$INSTANCIA,
                "ID_CUENTA_POR_COBRAR"=>$id_cuenta_por_borrar,
                "MONTO_PAGABLE_ANTERIOR"=>$detalle_cuenta["MONTO_PAGABLE"],
                "MONTO_PAGABLE_NUEVO"=> $detalle_cuenta["MONTO_PAGABLE"],
                "MONTO_MOVIMIENTO"=> $detalle_cuenta["MONTO_TOTAL"],
                "STATUS_ANTERIOR"=>$detalle_cuenta["STATUS"],
                "STATUS_NUEVO"=>"ELIMINADA",
                "USUARIO_MOVIMIENTO"=>$USUARIO,
                "RESUMEN"=>"Cuenta eliminada",
                "USUARIO_CREACION"=>$USUARIO,
                "USUARIO_ACTUALIZACION"=>$USUARIO,
                "COMENTARIOS"=>$comentarios
            ]);
            $err =$database->error();
            if($err[2]){
                $codigo_error = $err[1];
                $mensaje_error = $err[2];
                return false;
            }
            return true;
            
        
        }, true);
    }
    
    //Enviar respuesta
    if($mensaje_error == "")
        {
            $response = [
                "response" => "success",
                "title" => "Cuenta por cobrar eliminada correctamente",
                "id_cuenta_eliminada" =>$id_cuenta_por_borrar
                
            ];
        }
    else{
        $response = ["response"=>"error", "title" => "No fue posible eliminar la cuenta", 
                    "message"=>"Hubo un problema interno al intentar eliminar la cuenta.<br> Código de error: <strong>".
                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar eliminar la cuenta nuevamente.</strong>"];
    }

    print_r(json_encode($response));
}, $entidad."_delete_cuenta_por_cobrar");



// ******************************************************************************************
// *************************************** INGRESOS *****************************************
// ******************************************************************************************

//GET INGRESOS FITRO POR FECHA Y CLIENTE (Uso especifico para poder generar el excel)
$router->map( 'GET', "$entidad/ingresos_detalles_excel/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $proveedor = $_REQUEST["proveedor"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    // Log temporal para debug
    error_log("DEBUG - Proveedor recibido: " . $proveedor);

    //limites de paginacion
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $mensaje_error = '';
    $codigo_error = '';
    $data = [];

    $respuesta = $database ->action(function ($database)use ($limit, &$almacen,&$cliente, &$proveedor, &$fecha_inicial, &$fecha_final, &$pagina, &$registros_pagina, &$where, &$num_registros, &$data , &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $where = "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0";

        if($fecha_inicial != 'null' && $fecha_inicial != '' && $fecha_inicial != 'undefined')
        {
            $where .= " AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION >= '".$fecha_inicial." 00:00:00'";
        }

        if($fecha_final != 'null' && $fecha_final != '' && $fecha_final != 'undefined')
        {
            $where .= " AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION <= '".$fecha_final." 23:59:59'";
        }

        if($cliente != 'null' && $cliente != '' && $cliente != 'undefined')
        {
            $where .= " AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE = ".$database->quote($cliente);
        }

        if($almacen != 'null' && $almacen != '' && $almacen != 'undefined')
        {
            $where .= " AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ALMACEN = ".$database->quote($almacen);
        }

        if($proveedor != 'null' && $proveedor != '' && $proveedor != 'undefined')
        {
            $where .= " AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($proveedor);
        }

        if ($pagina != 'null' && $registros_pagina != 'null' &&  $pagina != 'undefined' &&  $pagina != '' && $registros_pagina != 'undefined' && $registros_pagina != '')
        {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }

        $data = $database->query("SELECT
                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID AS NO_CUENTA,
                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO AS CÓDIGO_REMISIÓN,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID AS ID_INGRESO,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.REFERENCIA,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA AS FORMA_DE_PAGO,
                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU AS ISBN,
                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                    TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE AS NOMBRE_PROVEEDOR,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS AS UNIDADES_COBRADAS,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA AS COSTO_UNITARIO,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA AS SUBTOTAL,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO AS MONTO_DEL_INGRESO,
                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE, -- Buscar cliente
                                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN, -- Buscar almacen
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION AS FECHA_DEL_INGRESO,
                                    TBL_SUPERADMIN_USUARIOS.NOMBRE AS USUARIO_CREADOR_DEL_INGRESO,
                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO


                                FROM
                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR

                                INNER JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                INNER JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID

                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                AND  TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0

                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESOS ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR
                                AND  TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA
                                AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0

                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INGRESO
                                AND  TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INSTANCIA
                                AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0

                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA= TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID
                                AND  TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA
                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                AND  TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA

                                INNER JOIN TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID

                                LEFT JOIN TBL_SUPERADMIN_USUARIOS ON TBL_KUBOTIX_CONTABILIDAD_INGRESOS.USUARIO_CREACION = TBL_SUPERADMIN_USUARIOS.ID

                                WHERE
                                    ".$where."
                                ORDER BY
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID DESC,
                                    TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION DESC
                                ".$limit.";"

        )->fetchAll( PDO::FETCH_ASSOC );

        $num_registros = count($data);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        else if(!$data)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se encontraron registros, asegurate de limpiar los filtros";
        }

        return true;
    }, true);

    if($mensaje_error == "")
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Se encontraron los datos correpondientes!", 
                        "message"=>"No hubo ningun inconvenienre al encontrar los datos",
                        "data" => $data,
                        "num_registros" => $num_registros
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ingresos_detalles_excel/",
                                    "UBICACION_ARCHIVO" => "kubotix-contabilidad.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los ingresos",
                            "message" => "No se pudo concretar la busqueda del los ingresos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los ingresos",
                            "message" => "No se pudo concretar la busqueda del los ingresos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_ingresos_detalles_excel");

$router->map( 'GET', "$entidad/all_almacenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database ->action(function ($database)use (&$almacenes, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $almacenes = $database->select(   "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                'ORDER' => ['NOMBRE_ALMACEN' => 'ASC',]
                                            ]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response"=>"success", 
            "title" => "Todos los almacenes fueron obtenidos correctamente.", 
            "message"=>"La lista de almacenes fue obtenida exitosamente.",
            "data" => $almacenes,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/all_almacenes/",
                                    "UBICACION_ARCHIVO" => "kubotix-contabilidad.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo concretar la busqueda del los alamacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo concretar la busqueda del los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_all_almacenes");

//Servicio de uso específico para agregar INGRESO (PAGO) ligado a una cuenta por cobrar
$router->map( 'POST', "$entidad/agregar_cobro_a_cuenta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["ID" => $ingreso["ID_CUENTA_POR_COBRAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $ingreso["ID_CUENTA_POR_COBRAR"] . ", pues no existe o ha sido eliminada anteriormente.";
    }
    else if($ingreso["MONTO"] <=0)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
    }
    else {
        $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";


            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cuenta_bd["DETALLABLE"] === null)
            {
                $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                    [
                                                        "DETALLABLE" => "0",
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $cuenta_bd["DETALLABLE"] = "0";
            }

            $saldo_anterior = $cuenta_bd["SALDO"];
            $status_anterior = $cuenta_bd["STATUS"];

            if($cuenta_bd["STATUS"] == "BORRADOR")
            {
                $codigo_error ="INT-003";
                $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento (ingreso) a la cuenta";
                return false;
            }

            if($cuenta_bd["STATUS"] == "CANCELADO")
            {
                $codigo_error ="INT-004";
                $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago, contacta a tu departamento financiero";
                return false;
            }


            $restante = floatval($cuenta_bd["SALDO"]) - floatval($ingreso["MONTO"]);
            if($restante < 0)
            {
                $codigo_error ="INT-005";
                $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].")";
                return false;
            }

            $status_nuevo = "PROCESO";
            if($restante == 0)
                $status_nuevo = "PAGADO";

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                                "MONTO" => $ingreso["MONTO"],
                                                                "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                                "FORMA" => $ingreso["FORMA"],
                                                                "REFERENCIA" => $ingreso["REFERENCIA"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                                                                "ID_DOCUMENTO"          => $ingreso["ID_DOCUMENTO"] ?? null,
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_ingreso = $database -> id();

            //Permiso de categorizar movimientos:
            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($ingreso["ID_CATEGORIA_PRIMARIA"]) || $ingreso["ID_CATEGORIA_PRIMARIA"] == null || $ingreso["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($ingreso["ID_CATEGORIA_SECUNDARIA"]) || $ingreso["ID_CATEGORIA_SECUNDARIA"] == null || $ingreso["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                            "ID_INGRESO" => $id_ingreso,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                            "ID_INGRESO" => $id_ingreso,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
            {
                //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "INGRESO",
                                                                        "ORDEN" => "1",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-008";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                                "ID_INGRESO" => $id_ingreso,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "INGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                    "ID_INGRESO" => $id_ingreso,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
            }

            foreach($ingreso["ARCHIVOS"] as $archivo)
            {
                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_INGRESO" =>  $id_ingreso,
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            //Inserción en la bitácora de movimientos en ingresos ligados a una cuenta
            $resumen = "Este es un ingreso proveniente de un cobro (ligado a una cuenta por cobrar), con un saldo de: $" . $ingreso["MONTO"];

            $ingreso_cuenta_bd = $database -> insert(  "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_INGRESO" => $id_ingreso,
                                                        "ID_CLIENTE" => $cuenta_bd["ID_CLIENTE"],
                                                        "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                        "MONTO" => $ingreso["MONTO"],
                                                        "MONTO_ANTERIOR" => "0",
                                                        "MONTO_NUEVO" => $ingreso["MONTO"],
                                                        "TIPO_PAGO" => $ingreso["FORMA"],
                                                        "REFERENCIAS" => $ingreso["REFERENCIA"],
                                                        "RESUMEN" => $resumen,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                    [
                                                        "SALDO[-]" => $ingreso["MONTO"],
                                                        "STATUS" => $status_nuevo,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $status_nuevo = $cuenta_bd["STATUS"];

            //Inserción en bitácora de movimientos en cuenta
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                                        "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" => $ingreso["MONTO"],
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
    
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada e ingreso registrado correctamente!", 
                    "message"=>"El saldo de tu cuenta se actualizó correctamente y el registro del ingreso fue guardado exitosamente."];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta ni registrar el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu cuenta y registrar el ingreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_ingreso_agregar_cobro_a_cuenta");

//GET ALL INGRESOS  
$router->map( 'GET', "$entidad/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $tipo = $_REQUEST["tipo"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => "0", 
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO" => "DESC"]
    ];

    if ($tipo != 'null' && $tipo != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA"] = $tipo;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_ingresos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                            [
                                                "[>]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR" => "ID"],
                                                "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA" => "ID"],
                                                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE" => "ID"]
                                            ],
                                            [

                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR",
                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.REFERENCIA",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE) ",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_DOCUMENTO",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO"
                                            ],
                                            $where
    );

    foreach ($lista_ingresos as $key => $ingreso) {
        $categorizaciones = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                            [
                                                "[>]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID(ID_CATEGORIZACION_INGRESO)",
                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID(ID_CATEGORIA)",
                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO",
                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA",
                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN"
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO" => $ingreso["ID"],
                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO" => "INGRESO",
                                            ]
        );
    
        $lista_ingresos[$key]["ID_CATEGORIA_PRIMARIA"] = null;
        $lista_ingresos[$key]["ID_CATEGORIA_SECUNDARIA"] = null;
    
        foreach ($categorizaciones as $categoria) {
            if ($categoria["ORDEN"] == 1) {
                $lista_ingresos[$key]["ID_CATEGORIA_PRIMARIA"] = $categoria["ID_CATEGORIA"];
            } elseif ($categoria["ORDEN"] == 2) {
                $lista_ingresos[$key]["ID_CATEGORIA_SECUNDARIA"] = $categoria["ID_CATEGORIA"];
            }
        }
    }

    $monto_total = $database->sum("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", 
                                    "MONTO"
                                    , 
                                    $where
    );

    $num_cuentas = count($lista_ingresos);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_ingresos;
        $response["NUM_INGRESOS"] = $num_cuentas;
        $response["MONTO_TOTAL"] = $monto_total;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_ingresos");

//INSERT INGRESO (SIN CUENTA POR PAGAR)
$router->map( 'POST', "$entidad/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $id_ingreso_insertado = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($ingreso, &$id_ingreso_insertado, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        if($ingreso["FECHA"])
        {
            $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_MOV_HISTORICOS"
                                    ]
            );
            if($permiso_mov_historico[0]["VALOR"] == "false")
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                return false;
            }
            
            $fecha_hoy = (int)(date("Ymd"));
            $fecha_historica = (int)(implode("", explode("-", explode("T", $ingreso["FECHA"])[0])));
            if($fecha_historica > $fecha_hoy)
            {
                $codigo_error = "INT-002";
                $mensaje_error = "Debe seleccionar una fecha pasada";
                return false;
            }
        }
        

        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                    "MONTO" => $ingreso["MONTO"],
                                                    "FORMA" => $ingreso["FORMA"],
                                                    "REFERENCIA" => $ingreso["REFERENCIA"],
                                                    "USUARIO_CREACION" => $ingreso["USUARIO_CREACION"],
                                                    "ID_DOCUMENTO" => $ingreso["ID_DOCUMENTO"] ?? null,
                                                    "FECHA_MOVIMIENTO" => $ingreso["FECHA"] ? $ingreso["FECHA"] : date("Y-m-d H:i:s")
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // Obtener el ID_INGRESO después de la inserción en la tabla "TBL_KUBOTIX_CONTABILIDAD_INGRESOS"
        $id_ingreso_insertado = $database -> id();

        foreach ($ingreso["ARCHIVOS"] as $archivo)
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_INGRESO" => $id_ingreso_insertado,
                                                        "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                        "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        //"FECHA_MOVIMIENTO" => $ingreso["FECHA"] ? $ingreso["FECHA"] : date("Y-m-d H:i:s")
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        //Permiso de categorizar movimientos:
        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
        {
            if( !isset($ingreso["ID_CATEGORIA_PRIMARIA"]) || $ingreso["ID_CATEGORIA_PRIMARIA"] == null || $ingreso["ID_CATEGORIA_PRIMARIA"] == '')
            {
                $codigo_error = "INT-001";
                $mensaje_error = "Existe un error en la captura de categoría primaria";
                return false;
            }

            if( !isset($ingreso["ID_CATEGORIA_SECUNDARIA"]) || $ingreso["ID_CATEGORIA_SECUNDARIA"] == null || $ingreso["ID_CATEGORIA_SECUNDARIA"] == '')
            {
                $codigo_error = "INT-002";
                $mensaje_error = "Existe un error en la captura de categoría secundaria";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                        "ID_INGRESO" => $id_ingreso_insertado,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                        "ID_INGRESO" => $id_ingreso_insertado,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
        {
            //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
            $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "INGRESO",
                                                                    "ORDEN" => "1",
                                                                    "ARCHIVADO" => "0"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$categoria_general_primaria)
            {
                $codigo_error = "INT-003";
                $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                            "ID_INGRESO" => $id_ingreso_insertado,
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
            $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "INGRESO",
                                                                    "ORDEN" => "2",
                                                                    "ARCHIVADO" => "0"
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$categoria_general_secundaria)
            {
                $codigo_error = "INT-004";
                $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                return false;
            }

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                "ID_INGRESO" => $id_ingreso_insertado,
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
        }

        $ingreso_bd = $database -> get( "TBL_KUBOTIX_CONTABILIDAD_INGRESOS", "*",
        										[
        											"ID" => $id_ingreso_insertado,
        											"ID_INSTANCIA" => $INSTANCIA,
        											"ARCHIVADO" => "0"
        											]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
        	$codigo_error = $error_info[1];
        	$mensaje_error = $error_info[2];
        	return false;
        }
        
        //Inserción a la tabla bitácota
        $resultado_bitacora = $database->insert( 	"TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
            											[
            											    "ID_INSTANCIA" => $INSTANCIA,
            											    "ID_INGRESO" => $id_ingreso_insertado,
            											    "DESCRIPCION" => $ingreso_bd["DESCRIPCION"],
            											    "MONTO" => $ingreso_bd["MONTO"],
            											    "MONTO_ANTERIOR" => "0",
            											    "MONTO_NUEVO" => $ingreso_bd["MONTO"],
            											    "TIPO_PAGO" => $ingreso_bd["FORMA"],
            											    "REFERENCIAS" => $ingreso_bd["REFERENCIA"],
                                                            "RESUMEN" => "",
            											    "USUARIO_MOVIMIENTO" => $USUARIO,
            											    "USUARIO_CREACION" => $USUARIO,
            											    "USUARIO_ACTUALIZACION" => $USUARIO,
            											    "FECHA_MOVIMIENTO" => $ingreso_bd["FECHA_MOVIMIENTO"]
            											]
      	);

      	$error_info = $database->error();
      	if ($error_info[2]) //Catch de errores
      	{
      		$codigo_error = $error_info[1];
      		$mensaje_error = $error_info[2];
      		return false;
      	}
      	return true;

    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Ingreso creado correctamente!", 
                    "message"=>"Tu ingreso fue creado exitosamente con el ID <br><strong>".$id_ingreso_insertado."</strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar crear ingreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_ingreso");

//UPDATE INGRESO BY ID
$router->map( 'PUT', "$entidad/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_apiserver) 
    {
        if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", ["ID" => $ingreso["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])))
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La cuenta con ID: " . $ingreso["ID"] . " no existe o ha sido eliminada anteriormente.";
            return false;
        }
        /*   
        if ($ingreso["ID_CUENTA_POR_COBRAR"] !== null) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se pueden actualizar ingresos ligados a cuentas por cobrar.";
            return false;
        }*/
        $tiene_cuenta_vinculada = isset($ingreso["ID_CUENTA_POR_COBRAR"]) && $ingreso["ID_CUENTA_POR_COBRAR"] !== null;
        $id_cuenta_por_cobrar = $tiene_cuenta_vinculada ? $ingreso["ID_CUENTA_POR_COBRAR"] : null;

        if($ingreso["FECHA"])
        {
            $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
                                    ]
            );

            $puede_modificar_fecha = true; //Variable para saber si en el resumen se muestra o no el cambio de fecha histórica

            if($permiso_mov_historico[0]["VALOR"] == "false")
            {   
                $puede_modificar_fecha = false;
                $codigo_error = "INT-003";
                $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                return false;
            }
        }

        //Inicio del código para rastrear los cambios y que se reflejen en la bitácora
        $monto_anterior = 0;
        $monto_nuevo = 0;
            
        $ingreso_bd = $database -> get( "TBL_KUBOTIX_CONTABILIDAD_INGRESOS", "*",
                                                        [
                                                            "ID" => $ingreso["ID"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0"
                                                        ]
        );

        //VALIDACIÓN PARA SOLICITAR PERMISOS
        $permiso = 2;

        try {
            // Ruta correcta del servicio de privilegios
            $url_permiso = rtrim($global_apiserver, '/') .
                "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                "fecha_movimiento=" . urlencode($ingreso_bd["FECHA_CREACION"]) .
                "&operacion=ACTUALIZACION";

            $ch = curl_init($url_permiso);

            // Reenvío de sesión/token al servicio
            $headers = [];
            if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
            if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
            if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }

            // Opcional: reenviar cookies si tu auth usa cookies
            $cookieString = '';
            if (!empty($_COOKIE)) {
                $pairs = [];
                foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                $cookieString = implode('; ', $pairs);
            }

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false, // desactiva si tu apiserver usa cert self-signed
            ]);
            if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
            if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

            $raw = curl_exec($ch);
            if ($raw !== false) {
                $json = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                    $permiso = (int)$json["permiso"];
                } else {
                    error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                    $permiso = 2;
                }
            } else {
                error_log("Privilegios cURL error: " . curl_error($ch));
                $permiso = 2;
            }
            curl_close($ch);
        } catch (Throwable $e) {
            error_log("Privilegios exception: " . $e->getMessage());
            $permiso = 2;
        }
        if ($permiso === 2) {
            // Error interno al consultar privilegios
            $codigo_error = "INT-002";
            $mensaje_error = "Error interno al validar privilegios de eliminación.";
            return false;
        }

        if ($permiso === 0) {
            // Usuario NO tiene permitido eliminar esta cuenta
            $codigo_error = "PERM-001";
            $mensaje_error = "No tienes permiso para actualizar este ingreso";
            return false;
        }
        // ===============================================
        // AJUSTE CONTABLE SI EL INGRESO TIENE CUENTA LIGADA
        // ===============================================
        $tiene_cuenta_vinculada = (
            isset($ingreso["ID_CUENTA_POR_COBRAR"]) &&
            $ingreso["ID_CUENTA_POR_COBRAR"] !== null &&
            $ingreso["ID_CUENTA_POR_COBRAR"] !== "" &&
            $ingreso["ID_CUENTA_POR_COBRAR"] != 0
        );

        if ($tiene_cuenta_vinculada)
        {
            // Obtener cuenta
            $cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*", [
                "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$cuenta)
            {
                $codigo_error = "CTA-001";
                $mensaje_error = "La cuenta ligada no existe.";
                return false;
            }

            // Monto anterior y nuevo del ingreso
            $monto_anterior_ingreso = round($ingreso_bd["MONTO"],2);
            $monto_nuevo_ingreso    = round($ingreso["MONTO"],2);

            // Diferencia causada por la edición
            $diferencia = round($monto_nuevo_ingreso - $monto_anterior_ingreso,2);

            // Nuevo saldo de la cuenta
            $saldo_anterior = round($cuenta["SALDO"],2);
            $saldo_nuevo    = round($saldo_anterior - $diferencia,2);

            // Nuevo estado de la cuenta
            // 1) Validar que el nuevo saldo NO sea mayor al monto total de la cuenta
            if ($saldo_nuevo > round($cuenta["MONTO_PAGABLE"],2)) {
                $codigo_error = "SALDO-001";
                $mensaje_error = "El nuevo saldo no puede ser mayor al monto total de la cuenta.";
                return false;
            }
            // 2) Validar que el saldo NO sea negativo
            if ($saldo_nuevo < 0) {
                $codigo_error = "SALDO-002";
                $mensaje_error = "El nuevo saldo no puede quedar en negativo.";
                return false;
            }
            // 3) Determinar nuevo estado de la cuenta
            if ($saldo_nuevo == 0) {
                // Totalmente pagada
                $status_nuevo = "PAGADO";
            } else if ($saldo_nuevo > 0) {
                // Cualquier saldo pendiente → PROCESO
                // (incluye reabrir cuentas pagadas)
                $status_nuevo = "PROCESO";
            } else {
                // Seguridad por si algo sale raro
                $status_nuevo = $cuenta["STATUS"];
            }

            //Actualizar cuenta
            $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", [
                "SALDO" => $saldo_nuevo,
                "STATUS" => $status_nuevo,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $cuenta["ID"],
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            //Registrar en bitácora movimientos cuentas
            $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS", [
                "ID_INSTANCIA"=> $INSTANCIA,
                "ID_CUENTA_POR_COBRAR"=> $cuenta["ID"],

                "MONTO_PAGABLE_ANTERIOR"=> floatval($cuenta["MONTO_PAGABLE"]),
                "MONTO_PAGABLE_NUEVO"=> floatval($cuenta["MONTO_PAGABLE"]), 

                "SALDO_ANTERIOR"=> $saldo_anterior,
                "MONTO_MOVIMIENTO"=> $diferencia,
                "SALDO_NUEVO"=> $saldo_nuevo,

                "STATUS_ANTERIOR"=> $cuenta["STATUS"],
                "STATUS_NUEVO"=> $status_nuevo,

                "COMENTARIOS"=> "Actualización por edición de ingreso",
                "RESUMEN"=> "Ingreso ID {$ingreso["ID"]} modificado. Ajuste al saldo de cuenta.",

                "USUARIO_MOVIMIENTO"=> $USUARIO,
                "USUARIO_CREACION"=> $USUARIO,
                "USUARIO_ACTUALIZACION"=> $USUARIO
            ]);
        }


        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $monto_anterior = $ingreso_bd["MONTO"];
        $monto_actual = floatval($ingreso_bd["MONTO"]);
        $monto_nuevo = $ingreso["MONTO"] - $monto_actual;

        //Variables y ciclos para rastrear los cambios hechos en el registro del ingreso y que se muestren en la columna "RESUMEN"
        $guardar_cambios = ["DESCRIPCION", "FORMA", "REFERENCIA"]; //Variable que almacena en un arreglo las columnas de la tabla Ingresos
        $fecha_movimiento_anterior = $ingreso_bd["FECHA_MOVIMIENTO"];
        $valores_actuales = []; //Variable que almacena en un arreglo el contenido actual de las columnas de la tabla Ingresos
        $cambios_realizados = []; //Variable que almacena en un arreglo los cambios que se hiceron a las columnas de la tabla Ingresos

        foreach ($guardar_cambios as $columna) 
        {
            $valores_actuales[$columna] = $ingreso_bd[$columna];
        }

        foreach ($guardar_cambios as $columna) 
        {
            $cambios_realizados[$columna] = 
            [
                'anterior' => $ingreso_bd[$columna],
                'nuevo' => $ingreso[$columna],
            ];
        }
        //Fin del código para rastrear los cambios y que se reflejen en la bitácora

        $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                [
                                    "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                    "MONTO" => $ingreso["MONTO"],
                                    "FORMA" => $ingreso["FORMA"],
                                    "REFERENCIA" => $ingreso["REFERENCIA"],
                                    "ID_DOCUMENTO"     => $ingreso["ID_DOCUMENTO"] ?? null,
                                    "FECHA_MOVIMIENTO" => $ingreso["FECHA"] ? $ingreso["FECHA"] : date("Y-m-d H:i:s")
                                ],
                                [
                                    "ID" => $ingreso["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            //Variables y ciclos para rastrear los cambios hechos en el registro del ingreso y que se muestren en la columna "RESUMEN"
            $valores_actualizados = [];
            foreach ($guardar_cambios as $columna) 
            {
                $valores_actualizados[$columna] = $ingreso[$columna];
            }

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            

            foreach ($ingreso["ARCHIVOS"] as $archivo)
            {
                if($archivo["ID"])
                {
                    $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                            [
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $archivo["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                    );
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_INGRESO" => $ingreso["ID"],
                                                                "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                                "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                    );
                }
                

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            //Permiso de categorizar movimientos:
            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if($ingreso["ID_CATEGORIA_PRIMARIA"] != null && $ingreso["ID_CATEGORIA_PRIMARIA"] != "")
                {
                    //validar si ya existe la categorizacion
                    $categoria_primaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID",
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO" => $ingreso["ID"],
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 1
                                                            ]
                                                            
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    if($categoria_primaria)
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_primaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                    else
                    {
                        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                                "ID_INGRESO" => $ingreso["ID"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                

                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                if($ingreso["ID_CATEGORIA_SECUNDARIA"] != null && $ingreso["ID_CATEGORIA_SECUNDARIA"] != "")
                {
                    //validar si ya existe la categorizacion
                    $categoria_secundaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID",
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO" => $ingreso["ID"],
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 2
                                                            ]
                                                            
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    if($categoria_secundaria)
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_secundaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                    else
                    {
                        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "ID_INGRESO" => $ingreso["ID"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                

                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
            }

            $ingreso_bd = $database -> get(     "TBL_KUBOTIX_CONTABILIDAD_INGRESOS", "*",
                                                    [
                                                        "ID" => $ingreso["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0"
                                                    ]

            );

            $fecha_movimiento_actualizada = $ingreso_bd["FECHA_MOVIMIENTO"];

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $monto_nuevo = $ingreso_bd["MONTO"];
            $monto_total = $monto_nuevo - $monto_anterior;

            //Condiciones para rastrear los cambios hechos en el registro del ingreso y que se muestren en la columna "RESUMEN"
            $resumen = [];

            if ($monto_nuevo != $monto_anterior) {
                $resumen[] = "Se ha actualizado el ingreso con un saldo de: $" . $monto_anterior . " a: $" . $monto_nuevo;
            } else {
                $resumen[] = "No se realizaron cambios en el monto para el ingreso";
            }

            if ($puede_modificar_fecha && $fecha_movimiento_anterior !== $fecha_movimiento_actualizada) 
            {
                $resumen[] = "Cambio de fecha de: " . $fecha_movimiento_anterior . " a: " . $fecha_movimiento_actualizada;
            }

            $mostrado_cambios = false;
            foreach ($cambios_realizados as $columna => $valores) 
            { 
                if ($valores['anterior'] !== $valores['nuevo']) 
                {   
                    if (!$mostrado_cambios) 
                    {
                        $resumen[] = "Cambio(s) en: \n";
                        $mostrado_cambios = true;
                    }
                    
                    if ($columna === 'REFERENCIA') 
                    {
                        if (empty($valores['anterior']) && !empty($valores['nuevo'])) 
                        {
                            // Caso 1: No hay valor anterior en la columa referencia porque el tipo de pago anterior registrado fue efectivo
                            $mensaje_cambio = "Referencia: (No hay valor anterior porque el tipo de pago es en efectivo) → " . $valores['nuevo'] . ", ";
                        } elseif (!empty($valores['anterior']) && empty($valores['nuevo'])) 
                        {
                            // Caso 2: No hay valor nuevo en la columna referencia porque el tipo de pago es en efectivo
                            $mensaje_cambio = "Referencia: " . $valores['anterior'] . " → (No hay cambio porque el tipo de pago es en efectivo), ";
                        } else 
                        {
                            // Caso 3: Cambio normal en la referencia
                            $mensaje_cambio = "Referencia: " . $valores['anterior'] . " → " . $valores['nuevo'] . ", ";
                        }
                    } else 
                    {
                        // Mostrar el resto de cambios de las columnas
                        $mensaje_cambio = ucfirst($columna) . ": " . $valores['anterior'] . " → " . $valores['nuevo'] . ", ";
                    }

                    $resumen[] = $mensaje_cambio;
                }
            }

            $resumen_final = implode("\n", $resumen);

            //Inserción de movimientos del ingreso en bitáctora 
            $resultado = $database -> insert(    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_INGRESO" => $ingreso["ID"],
                                                        "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                        "MONTO" => $monto_total,
                                                        "MONTO_ANTERIOR" => $monto_anterior,
                                                        "MONTO_NUEVO" => $monto_nuevo,
                                                        "TIPO_PAGO" => $ingreso_bd["FORMA"],
                                                        "REFERENCIAS" => $ingreso_bd["REFERENCIA"],
                                                        "RESUMEN" => $resumen_final,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => $ingreso_bd["FECHA_MOVIMIENTO"]
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
    }, true);
   
    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "¡Ingreso actualizado correctamente!", 
                    "message"=>"El ingreso y archivos de la cuenta se actualizaron correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar actualizar el ingreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_ingreso_by_id");

// =============== ELIMINAR LÓGICAMENTE LOS INGRESO BY ID ==================
$router->map('DELETE', "$entidad/ingresos/", function(){
global $database, $INSTANCIA, $USUARIO, $global_apiserver;

    $id_ingreso = $_REQUEST['ID'];
    $cambio = $_REQUEST['cambio'];
    $codigo_error = "";
    $mensaje_error = "";

    //Para pruebasr
    $data_cuenta= null;
    $saldo_nuevo= null;

    $respuesta = $database->action(function($database) use ($id_ingreso,$cambio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_apiserver, &$data_cuenta, &$saldo_nuevo) 
    {
        // Verificar si el egreso tiene ID_CUENTA_POR_PAGAR
        $egreso_bd = $database->get("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", 
                                                    "*", 
                                                    [
                                                        "ID" => $id_ingreso
                                                    ]
        );
        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //VALIDACIÓN PARA SOLICITAR PERMISOS
        $permiso = 2;

        try {
            // Ruta correcta del servicio de privilegios
            $url_permiso = rtrim($global_apiserver, '/') .
                "/private/kubotix/configuracion/privilegios_modificar_movimiento/?" .
                "fecha_movimiento=" . urlencode($egreso_bd["FECHA_CREACION"]) .
                "&operacion=ELIMINACION";

            $ch = curl_init($url_permiso);

            // Reenvío de sesión/token al servicio
            $headers = [];
            if (!empty($_SERVER['HTTP_TOKEN']))      { $headers[] = 'token: ' . $_SERVER['HTTP_TOKEN']; }
            if (!empty($_SERVER['HTTP_SESION']))     { $headers[] = 'sesion: ' . $_SERVER['HTTP_SESION']; }
            if (!empty($_SERVER['HTTP_AUTHORIZATION'])) { $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION']; }

            // Opcional: reenviar cookies si tu auth usa cookies
            $cookieString = '';
            if (!empty($_COOKIE)) {
                $pairs = [];
                foreach ($_COOKIE as $k => $v) { $pairs[] = $k . '=' . $v; }
                $cookieString = implode('; ', $pairs);
            }

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false, // desactiva si tu apiserver usa cert self-signed
            ]);
            if ($headers)     { curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); }
            if ($cookieString){ curl_setopt($ch, CURLOPT_COOKIE, $cookieString); }

            $raw = curl_exec($ch);
            if ($raw !== false) {
                $json = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($json["permiso"])) {
                    $permiso = (int)$json["permiso"];
                } else {
                    error_log("Privilegios JSON inválido: " . substr($raw, 0, 200));
                    $permiso = 2;
                }
            } else {
                error_log("Privilegios cURL error: " . curl_error($ch));
                $permiso = 2;
            }
            curl_close($ch);
        } catch (Throwable $e) {
            error_log("Privilegios exception: " . $e->getMessage());
            $permiso = 2;
        }

        if ($permiso === 2) {
            // Error interno al consultar privilegios
            $codigo_error = "INT-002";
            $mensaje_error = "Error interno al validar privilegios de eliminación.";
            return false;
        }

        if ($permiso === 0) {
            // Usuario NO tiene permitido eliminar esta cuenta
            $codigo_error = "PERM-001";
            $mensaje_error = "No tienes permiso para eliminar este ingreso";
            return false;
        }

        //SI TIENE CUENTA POR PAGAR
        if($egreso_bd["ID_CUENTA_POR_COBRAR"] !== null){
             $data_cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", 
                                                    [
                                                        "SALDO", "STATUS", "MONTO_PAGABLE", "MONTO_TOTAL"
                                                    ], 
                                                    [
                                                        "ID" => $egreso_bd["ID_CUENTA_POR_COBRAR"],
                                                        "ARCHIVADO"=>0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            //Calcular el saldo nuevo
            $saldo_anterior = floatval($data_cuenta["SALDO"]);
            $saldo_ingreso = floatval($egreso_bd["MONTO"]);
            $saldo_nuevo = $saldo_anterior+$saldo_ingreso;

            //Evaluar para cambiar STATUS y SALDO de la cuenta por pagar
            if($cambio && $saldo_nuevo>0 && ($data_cuenta["STATUS"] == "PAGADA" || $data_cuenta["STATUS"] == "PAGADO") ){
                //Hacer update a la cuenta_por_pagar en STATUS y SALDO
                $update_cuenta_data=
                [
                    "SALDO"=>$saldo_nuevo,
                    "STATUS"=>"PROCESO",
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ];
            }else{
                $update_cuenta_data=
                [
                    "SALDO"=>$saldo_nuevo,
                    "USUARIO_ACTUALIZACION"=>$USUARIO
                ];
            }
            //ACTUALIZAR LA CUENTA POR PAGAR
            $resultado = $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                $update_cuenta_data,
                [
                    "ID" => $egreso_bd["ID_CUENTA_POR_COBRAR"],
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
                $err = $database -> error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
                //Añadir registro a la bitacora de cuentas
                $resultado = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                [
                    "ID_INSTANCIA"=>$INSTANCIA,
                    "ID_CUENTA_POR_COBRAR"=>$egreso_bd["ID_CUENTA_POR_COBRAR"],
                    "MONTO_PAGABLE_ANTERIOR"=>$data_cuenta["MONTO_PAGABLE"],
                    "MONTO_PAGABLE_NUEVO"=> $data_cuenta["MONTO_PAGABLE"],
                    "MONTO_MOVIMIENTO"=> $saldo_ingreso,
                    "SALDO_ANTERIOR"=>$saldo_anterior,
                    "SALDO_NUEVO"=>$saldo_nuevo,
                    "STATUS_ANTERIOR"=>$data_cuenta["STATUS"],
                    "STATUS_NUEVO"=>($cambio)?"PROCESO":$data_cuenta["STATUS"],
                    "USUARIO_MOVIMIENTO"=>$USUARIO,
                    "RESUMEN"=>($cambio)?"Modificación de saldo y status":"Modificación de saldo" ,
                    "USUARIO_CREACION"=>$USUARIO,
                    "USUARIO_ACTUALIZACION"=>$USUARIO,
                    "COMENTARIOS"=>($cambio)?"Modificación de saldo y status por eliminación de ingreso":"Modificación de saldo por eliminación de ingreso"
                ]);
                $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }
        }
        //SI NO TIENE CUENTA POR COBRAR, SIGUE EL PROCESO NORMAL
        //Archivar el ingreso -> No tiene USUARIO_ACTUALIZACION
        $resultado = $database -> update(
            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
            ["ARCHIVADO" => "1"],
            ['ID' => $id_ingreso]
        );

        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Archivar detalles de egreso:
        $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE",
        ["ARCHIVADO" => "1", "USUARIO_ACTUALIZACION"=>$USUARIO],
        ['ID_INGRESO' => $id_ingreso]
        );
        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Archivar los archivos de ingreso
        $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
        ["ARCHIVADO" => "1", "USUARIO_ACTUALIZACION"=>$USUARIO],
        ['ID_INGRESO' => $id_ingreso]
        );
        $err =$database->error();
                if($err[2]){
                    $codigo_error = $err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

        //Inserción de movimientos del ingreso en bitáctora 
        $resultado = $database -> insert( "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
        [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_INGRESO" => $egreso_bd["ID"],
        "DESCRIPCION" => $egreso_bd["DESCRIPCION"],
        "MONTO" => $egreso_bd["MONTO"],
        "MONTO_ANTERIOR" => $egreso_bd["MONTO"],
        "MONTO_NUEVO" => 0.00,
        "TIPO_PAGO" => $egreso_bd["FORMA"],
        "REFERENCIAS" => $egreso_bd["REFERENCIA"],
        "RESUMEN" => "Ingreso eliminado con los datos presentados en este registro",
        "USUARIO_MOVIMIENTO" => $USUARIO,
        "USUARIO_CREACION" => $USUARIO,
        "FECHA_MOVIMIENTO" => $egreso_bd["FECHA_MOVIMIENTO"]
        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
        }
        
        return true;
        
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "Ingreso eliminado correctamente!", 
                    "message"=>"Tu ingreso fue actualizada con éxito.",
                    "OE" => $_REQUEST['ID']
                ];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar eliminar el ingreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_ingreso_by_id");

//GET ALL ARCHIVOS DE INGRESO POR ID
$router->map( 'GET', "$entidad/archivos/ingresos/", function(){
    global $database, $INSTANCIA;

    $lista_archivos = $database->select(  "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_INGRESO" => $_REQUEST["id_ingreso"]
                                                ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_archivos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_archivos_ingreso_by_id");

//VALIDAR PERMISO DE ESTAR EN VISTA PARA AGREGAR INGRESO DETALLADO
$router->map( 'GET', "$entidad/permiso_agregar_cobro_ingreso_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_cuenta = $_REQUEST["id_cuenta"];

    $codigo_error = "";
    $mensaje_error = "";

    $cuenta_db = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                    [
                                        "ID" => $id_cuenta
                                    ]
                                );
    $error_info = $database->error();
    
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$cuenta_db)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad";
    }
    elseif($cuenta_db["DETALLABLE"] != 1 && $cuenta_db["DETALLABLE"] != null)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "Esta cuenta no puede tener ingresos detallados";
    }
    elseif($cuenta_db["STATUS"] != "CONFIRMADO" && $cuenta_db["STATUS"] != "PROCESO")
    {
        if($cuenta_db["STATUS"] == "BORRADOR")
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Confirma la cuenta primero para poder agregar un ingreso";
        }
        elseif($cuenta_db["STATUS"] == "CANCELADO")
        {
            $codigo_error = "INT-004";
            $mensaje_error = "Una cuenta que fue cancelada no puede tener ningún movimiento de dinero";
        }
        elseif($cuenta_db["STATUS"] == "PAGADO")
        {
            $codigo_error = "INT-005";
            $mensaje_error = "La cuenta ha sido saldada en su totalidad, si deseas detallar más ingresos, debes hacerlo desde otro apartado";
        }
        else
        {
            $codigo_error = "INT-006";
            $mensaje_error = "Status de la cuenta desconocido";
        }
        
    }
    else
    {
        $cuenta_db["CODIGO_ORDEN"] = $database -> get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", "CODIGO_INTERNO",
                                                        [
                                                            "ID" => $cuenta_db["ID_ORDEN_SALIDA"]
                                                        ]
                                                    );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    }

    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Permiso concedido!", 
                    "data"=>$cuenta_db];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡Permiso denegado!", 
                    "message"=>"No tienes permiso de estar en esta vista <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe entrar nuevamente desde el menú de cuentas por cobrar</strong>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_permiso_agregar_cobro_a_cuenta_detallado");


//GET DETALLE DE PRODUCTOS POR COBRAR EN INGRESO
$router->map('GET', "$entidad/detalle_productos_para_ingreso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data)
    {
        $id_cuenta = $_REQUEST["id_cuenta"];
        $id_orden_salida = $_REQUEST["id_orden_salida"];

        $condicion_have_piezas = "";
        $calculo_piezas_cobrables = "";

        $configuracion_envio_parcial = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "INVENTARIO",
                                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "INV_ENVIO_PARCIAL_ORDEN_VENTA"
                                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $envio_parcial_config = $configuracion_envio_parcial["VALOR"];
        
        $envio_parcial_habilitado = filter_var($envio_parcial_config, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if($envio_parcial_habilitado === null)
        {
            $envio_parcial_habilitado = false;
        }

        if (!$envio_parcial_habilitado)
        {
            $condicion_have_piezas = "HAVING PIEZAS_COBRABLES > 0";
            $calculo_piezas_cobrables = "(COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) - COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS),0)) AS PIEZAS_COBRABLES";
        }
        else
        {
            $condicion_have_piezas = "HAVING PIEZAS_COBRABLES >= 0";
            $calculo_piezas_cobrables = "(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) - COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS),0)) AS PIEZAS_COBRABLES";
        }

        if (!isset($id_cuenta) || $id_cuenta == null)
        {
            $main_where = ["ID_ORDEN_SALIDA" => $id_orden_salida];
        }
        else
        {
            $main_where = ["ID" => $id_cuenta];
        }

        $cuenta_db = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                     array_merge($main_where, ["ID_INSTANCIA" => $INSTANCIA])
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$cuenta_db)
        {
            $codigo_error = "ERR-000000000 | Cuenta no encontrada";
            $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data = $database->query("  SELECT TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID AS ID_DETALLE_SALIDA,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA,
                                        COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) CANTIDAD_DEVUELTA,
                                        $calculo_piezas_cobrables,
                                        (0) AS COBRADOS,
                                        (0) AS SUBTOTAL
                                    
                                    FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                    
                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                    
                                    LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE 
                                        ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA 
                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                    
                                    LEFT JOIN (
                                        SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                        FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                        WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                        GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                    ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                        ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = :id_orden_salida
                                    
                                    WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = :id_orden_salida_where
                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = :id_instancia
                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                    
                                    GROUP BY
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA,
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA
                                    
                                    $condicion_have_piezas
                                    
        ", [
            ':id_orden_salida' => $cuenta_db['ID_ORDEN_SALIDA'],
            ':id_orden_salida_where' => $cuenta_db['ID_ORDEN_SALIDA'],
            ':id_instancia' => $INSTANCIA
        ])->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach ($data as $key => $producto)
        {
            $movimientos_ingresos = $database->select(
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE",
                [
                    "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESOS" => ["ID_INGRESO" => "ID"],
                    "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR" => "ID"],
                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE" => "ID"],
                    "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.USUARIO_CREACION" => "ID"],
                    "[>]TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"]
                ],
                [
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID(ID_INGRESO)",
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO(MONTO_INGRESO)",
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION(FECHA_INGRESO)",
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION(DESCRIPCION_INGRESO)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(NOMBRE_CLIENTE)",
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS",
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA(COSTO_UNITARIO_COBRADO)",
                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO_ANTERIOR",
                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO_NUEVO",
                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO"
                ],
                [
                    "AND" => [
                        "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => $producto['ID_DETALLE_SALIDA'],
                        "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ARCHIVADO" => 0,
                        "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0,
                        "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA
                    ],
                    "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_MOVIMIENTO" => "ASC"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $total_cobrado_producto = 0;
            $total_piezas_cobradas_movimientos = 0;
            
            foreach ($movimientos_ingresos as $mov_key => $movimiento)
            {
                $subtotal_producto = $movimiento['PIEZAS_COBRADAS'] * $movimiento['COSTO_UNITARIO_COBRADO'];
                $movimientos_ingresos[$mov_key]['SUBTOTAL_PRODUCTO'] = $subtotal_producto;
                
                $total_cobrado_producto += $subtotal_producto;
                $total_piezas_cobradas_movimientos += $movimiento['PIEZAS_COBRADAS'];
            }
            
            $data[$key]['MOVIMIENTOS_INGRESOS'] = $movimientos_ingresos ?: [];
            $data[$key]['TOTAL_COBRADO_PRODUCTO'] = $total_cobrado_producto;
            $data[$key]['TOTAL_PIEZAS_COBRADAS'] = $total_piezas_cobradas_movimientos;
            $data[$key]['CANTIDAD_INGRESOS'] = count($movimientos_ingresos);
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/detalle_productos_para_ingreso/",
                                    "UBICACION_ARCHIVO" => "kubotix-contabilidad.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_detalle_productos_para_ingreso");


//Servicio de uso específico para agregar INGRESO (PAGO) DETALLADO ligado a una cuenta por cobrar
$router->map( 'POST', "$entidad/agregar/cobro_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["ID" => $ingreso["ID_CUENTA_POR_COBRAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $ingreso["ID_CUENTA_POR_COBRAR"] . ", pues no existe o ha sido eliminada anteriormente.";
    }
    else if($ingreso["MONTO"] <=0)
    {
        $codigo_error = "INT-002";
        $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
    }
    else {
        $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            // Obtener la configuración de envíos parciales de la instancia
            $configuracion_envio_parcial = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                [
                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                ],
                [
                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                ],
                [
                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "INVENTARIO",
                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "INV_ENVIO_PARCIAL_ORDEN_VENTA"
                ]
            );

            $envio_parcial_config = $configuracion_envio_parcial["VALOR"];
            $envio_parcial_habilitado = filter_var($envio_parcial_config, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if($envio_parcial_habilitado === null)
            {
                $envio_parcial_habilitado = false;
            }

            $saldo_anterior = 0;
            $saldo_nuevo = 0;
            $status_anterior = null;
            $status_nuevo = "NA";


            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cuenta_bd["DETALLABLE"] === null)
            {
                $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                    [
                                                        "DETALLABLE" => "1",
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $cuenta_bd["DETALLABLE"] = "1";
            }


            $saldo_anterior = $cuenta_bd["SALDO"];
            $status_anterior = $cuenta_bd["STATUS"];

            if($cuenta_bd["STATUS"] == "BORRADOR")
            {
                $codigo_error ="INT-003";
                $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento (ingreso) a la cuenta";
                return false;
            }

            if($cuenta_bd["STATUS"] == "CANCELADO")
            {
                $codigo_error ="INT-004";
                $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago, contacta a tu departamento financiero";
                return false;
            }


            $restante = floatval($cuenta_bd["SALDO"]) - floatval($ingreso["MONTO"]);
            if($restante < 0)
            {
                $codigo_error ="INT-005";
                $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].")";
                return false;
            }

            $status_nuevo = "PROCESO";
            if($restante == 0)
                $status_nuevo = "PAGADO";

            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                                "MONTO" => $ingreso["MONTO"],
                                                                "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                                "FORMA" => $ingreso["FORMA"],
                                                                "REFERENCIA" => $ingreso["REFERENCIA"],
                                                                "DETALLADO" => "1",
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_ingreso = $database -> id();

            //Permiso de categorizar movimientos:
            $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($ingreso["ID_CATEGORIA_PRIMARIA"]) || $ingreso["ID_CATEGORIA_PRIMARIA"] == null || $ingreso["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($ingreso["ID_CATEGORIA_SECUNDARIA"]) || $ingreso["ID_CATEGORIA_SECUNDARIA"] == null || $ingreso["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                            "ID_INGRESO" => $id_ingreso,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" =>  $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                            "ID_INGRESO" => $id_ingreso,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
            {
                //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_primaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "INGRESO",
                                                                        "ORDEN" => "1",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-008";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                                "ID_INGRESO" => $id_ingreso,
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de egresos en el catálogo predefinido
                $categoria_general_secundaria = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "INGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                                    "ID_INGRESO" => $id_ingreso,
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
            }

            $subtotal_detalle_productos = 0;
            foreach ($ingreso["DETALLE_PRODUCTOS"] as $producto)
            {
                if( !( $database -> has("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_DETALLE_SALIDA"], "ARCHIVADO" => "0"]) ) )
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "El ID de relación con el producto:".
                                     $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "NOMBRE_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_PRODUCTO"]])
                                     ."del detalle de la orden de venta no pudo encontrarse, esto puede deberse a un intento de vulnerar el sistema";
                    return false;
                }
                
                $producto_bd = $database -> query("     SELECT
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INCIDENCIA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO,
                                                            COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COBRADOS, 0) CANTIDAD_COBRADA,
                                                            COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.DEVUELTOS, 0) CANTIDAD_DEVUELTA
                                                            
                                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO_SALIDA, ID_ORDEN_SALIDA, COALESCE(SUM(PIEZAS_COBRADAS), 0) as COBRADOS
                                                            FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                            WHERE ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO_SALIDA, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE 
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA 
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA

                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as DEVUELTOS
                                                            FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES 
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                                            
                                                        WHERE
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = '" . $INSTANCIA . "'
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = '0'
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = " . $database->quote($producto["ID_DETALLE_SALIDA"]) ."
                ")->fetchAll(PDO::FETCH_ASSOC);
                $producto_bd = $producto_bd[0];

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if (!$producto_bd)
                {
                    $codigo_error = "INT-010";
                    $mensaje_error = "Detalle de producto no encontrado";
                    return false;
                }

                if (!$envio_parcial_config)
                {
                    if( ( intval($producto_bd["CANTIDAD_ENVIADA"]) - intval($producto_bd["CANTIDAD_COBRADA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) ) < intval($producto["COBRADOS"]) )
                    {
                        $codigo_error = "INT-009";
                        $mensaje_error = "Se están intentando cobrar más unidades de las permitidas (se permiten la cantidad enviada menos las devoluciones y restando las piezas ya cobradas del producto con id: <b>" . $producto_bd["ID_PRODUCTO"] ."</b>).";
                        return false;
                    }
                }
                else
                {
                    if( ( intval($producto_bd["CANTIDAD_SOLICITADA"]) - intval($producto_bd["CANTIDAD_COBRADA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) ) < intval($producto["COBRADOS"]) )
                    {
                        $codigo_error = "INT-009";
                        $mensaje_error = "Se están intentando cobrar más unidades de las permitidas (se permiten la cantidad solicitada menos las devoluciones y restando las piezas ya cobradas del producto con id: <b>" . $producto_bd["ID_PRODUCTO"] ."</b>).";
                        return false;
                    }
                }

                if(intval($producto["COBRADOS"]) < 0)
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Estás intentando cobrar menos de 0 piezas en algún producto, revisa tu captura nuevamente";
                    return false;
                }

                if(intval($producto["COBRADOS"]) > 0)
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ORDEN_SALIDA" =>  $cuenta_bd["ID_ORDEN_SALIDA"],
                                                            "ID_INGRESO" => $id_ingreso,
                                                            "ID_PRODUCTO_SALIDA" => $producto["ID_DETALLE_SALIDA"],
                                                            "PIEZAS_COBRADAS" => $producto["COBRADOS"],
                                                            "COSTO_PIEZA" => $producto_bd["COSTO_INDIVIDUAL"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ]
                    );
                }

                $subtotal_detalle_productos += intval($producto["COBRADOS"]) * floatval($producto_bd["COSTO_INDIVIDUAL"]);
            }

            $dif_ingreso_subtotal = abs(floatval($ingreso["MONTO"]) - floatval($subtotal_detalle_productos));
            if($dif_ingreso_subtotal > 0.1) //0.5 es el umbral permitido de diferencia entre el cálculo del subtotal a detallar y el ingreso indicado es superado
            {
                $codigo_error = "INT-008";
                $mensaje_error = "El monto ingresado difiere del monto calculado por el detalle indicado por $ ".number_format($dif_ingreso_subtotal, 2).". Ajusta tu monto o el detalle (Se permite un máximo de 50 centavos de diferencia).";
                return false;
            }

            if($ingreso["ARCHIVO"])
            {
                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_INGRESO" =>  $id_ingreso,
                                                                "NOMBRE_REPOSITORIO" => $ingreso["ARCHIVO"]["NOMBRE_REPOSITORIO"],
                                                                "IDENTIFICADOR" => $ingreso["ARCHIVO"]["IDENTIFICADOR"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            //Inserción del ingreso detallado ligado a una cuenta en la bitáctora 
            $resumen = "Este es un ingreso proveniente de un cobro detallado (ligado a una cuenta por cobrar) \n de una orden de venta, con un saldo de: $" . $ingreso["MONTO"];
            
            $ingreso_cuenta_detallado_bd = $database -> insert(  "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_INGRESO" => $id_ingreso,
                                                        "ID_CLIENTE" => $cuenta_bd["ID_CLIENTE"],
                                                        "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                        "MONTO" => $ingreso["MONTO"],
                                                        "MONTO_ANTERIOR" => "0",
                                                        "MONTO_NUEVO" => $ingreso["MONTO"],
                                                        "TIPO_PAGO" => $ingreso["FORMA"],
                                                        "REFERENCIAS" => $ingreso["REFERENCIA"],
                                                        "RESUMEN" => $resumen,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                    [
                                                        "SALDO[-]" => $ingreso["MONTO"],
                                                        "STATUS" => $status_nuevo,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $cuenta_bd = $database -> get(  "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $status_nuevo = $cuenta_bd["STATUS"];

            //Inserción en bitácora de movimientos en cuenta
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                        "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                                        "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                        "SALDO_ANTERIOR" => $saldo_anterior,
                                                        "MONTO_MOVIMIENTO" => $ingreso["MONTO"],
                                                        "SALDO_NUEVO" => $saldo_nuevo,
                                                        "STATUS_ANTERIOR" => $status_anterior,
                                                        "STATUS_NUEVO" => $status_nuevo,
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    }
    
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Cuenta actualizada correctamente, el ingreso quedó registrado!", 
                    "message"=>"El saldo de tu cuenta se ha actualizado y el ingreso junto con todo su detalle se registró exitosamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta ni registrar el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar esta operación.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_ingreso_agregar_cobro_a_cuenta_detallado");

//GET ALL FECHAS PARA FILTRAR INGRESOS Y EGRESOS POR MES QUE CONTENGAN MOVIMIENTOS
$router->map( 'GET', "$entidad/filtro_mensual/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $fechas = [];
    $info_proyecto = [];
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$fechas,&$info_proyecto,&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $fechas = $database->query("SELECT 
                                            DISTINCT YEAR(FECHA_MOVIMIENTO) AS anio, MONTH(FECHA_MOVIMIENTO) AS mes
                                        FROM TBL_KUBOTIX_CONTABILIDAD_INGRESOS
                                        WHERE ARCHIVADO = 0 AND ID_INSTANCIA = $INSTANCIA
                                    UNION
                                    SELECT 
                                            DISTINCT YEAR(FECHA_MOVIMIENTO) AS anio, MONTH(FECHA_MOVIMIENTO) AS mes
                                        FROM TBL_KUBOTIX_CONTABILIDAD_EGRESOS
                                        WHERE ARCHIVADO = 0 AND ID_INSTANCIA = $INSTANCIA
                                    UNION
                                    SELECT 
                                            DISTINCT YEAR(FECHA_CREACION) AS anio, MONTH(FECHA_CREACION) AS mes
                                        FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                        WHERE ARCHIVADO = 0 AND ID_INSTANCIA = $INSTANCIA
                                    UNION
                                    SELECT 
                                            DISTINCT YEAR(FECHA_ACTUALIZACION) AS anio, MONTH(FECHA_ACTUALIZACION) AS mes 
                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA 
                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID 
                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = $INSTANCIA 
                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA' 
                                        ORDER BY anio ASC , mes ASC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $nombre_empresa = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                ],
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                                ,
                                                [
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "GRL_NOMBRE_EMPRESA"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $correo_contacto = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                            [
                                                "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                            ],
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                            ,
                                            [
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREO_CONTACTO"
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $correo_contacto = $correo_contacto?  $correo_contacto : $nombre_empresa;
        $info_proyecto["TITULO"] = $nombre_empresa;
        $info_proyecto["CORREO_CONTACTO"] = $correo_contacto;
        
        return true;
    }, true);

    //obtener la primera letra de info_proyecto titulo

    $titulo = $info_proyecto["TITULO"];
    $palabras = explode(' ', $titulo);
    $iniciales = '';

    foreach ($palabras as $palabra) {
        $iniciales .= strtoupper($palabra[0]) . '.';
    }

    $info_proyecto["INICIALES"] = $iniciales;
    

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $fechas;
        $response["info_proyecto"] = $info_proyecto;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }


    print_r(json_encode($response));

}, $entidad."_get_all_ingresos_mensuales");


// GET LISTA INGRESOS POR VENTAS DIRECTAS (INGRESOS DE UNA VENTA REALIZADA EN EL PUNTO DE VENTA POR PRODUCTO)
$router->map( 'GET', "$entidad/estado_resultados/ingreso/venta/producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = intval($_REQUEST["pagina"]);
    $registros_pagina = intval($_REQUEST["registros_pagina"]);
    $where = "";

    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $lista_ventas = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                            [
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN" => "ID"],
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO (PRODUCTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                "CANTIDAD" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                                "MONTO" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL)"),
                                            ],

                                            Medoo\Medoo::raw("WHERE 
                                                                    TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION BETWEEN '$fecha_inicio' AND '$fecha_fin'
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA GROUP BY TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO 
                                                                    $limit
                                                            ")
        );
        $num_ventas = count($lista_ventas);
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = $lista_ventas;
            $response["NUM_VENTAS"] = $num_ventas;
        }
        else
        {
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        }
    print_r(json_encode($response));

}, $entidad."_get_all_ventas_prueba_mensuales");

// GET LISTA INGRESOS POR VENTAS DIRECTAS (INGRESOS DE UNA VENTA REALIZADA EN EL PUNTO DE VENTA POR TICKET)
$router->map( 'GET', "$entidad/estado_resultados/ingreso/venta/ticket/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = intval($_REQUEST["pagina"]);
    $registros_pagina = intval($_REQUEST["registros_pagina"]);
    $where = "";

    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }
    $lista_ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_TICKETS',
                                            [
                                                '[>]TBL_KUBOTIX_COMERCIAL_CLIENTES' => ['ID_CLIENTE' => 'ID']
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID (TICKET)",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE (CLIENTE)",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION",
                                                
                                            ],
                                            Medoo\Medoo::raw("WHERE 
                                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION BETWEEN '$fecha_inicio' AND '$fecha_fin'
                                                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = $INSTANCIA 
                                                                    $limit
                                                            ")
        );

        $num_ventas = count($lista_ventas);
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = $lista_ventas;
            $response["NUM_VENTAS"] = $num_ventas;
        }
        else
        {
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        }

    print_r(json_encode($response));

}, $entidad."_get_all_ventas_generales_mensuales");

//GET INGRESOS POR VENTAS DIRECTAS, VENTAS GENERALES, INGRESOS POR CUENTAS Y OTROS INGRESOS PARA REPORTE GENERAL DE ESTADO DE RESULTADOS
$router->map( 'GET', "$entidad/estado_resultados/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $start_month_year = $_REQUEST["start_month_year"];
    $fecha = explode("-", $start_month_year);
    $mesInicio = $fecha[0];
    $añoInicio = $fecha[1];

    $end_month_year = $_REQUEST["end_month_year"];
    $fecha = explode("-", $end_month_year);
    $mesFin = $fecha[0];
    $añoFin = $fecha[1];

    $id = 0;    
    $ventas_directas = [];
    $info_ventas_directas = [];
    $ventas_generales = [];
    $otros_ingresos = [];
    $ingresos_cuentas = [];

    $codigo_error = "";
    $mensaje_error = "";
    // Verificar que la fecha de inicio sea menor o igual a la fecha de fin
    if ($añoInicio <= $añoFin && ($añoInicio < $añoFin || $mesInicio <= $mesFin)) 
    {
        while (($añoInicio < $añoFin) || ($añoInicio == $añoFin && $mesInicio <= $mesFin)) 
        {
            $respuesta = $database->action(function($database) use (&$ventas_directas,&$ventas_generales,&$otros_ingresos,&$ingresos_cuentas,&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $mesInicio, $añoInicio, $id)
            {
                $ventas_directas = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL",
                                                    Medoo\Medoo::raw("WHERE 
                                                                            MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mesInicio) . "
                                                                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($añoInicio) . "
                                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                                                                    ")
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $ingresos_cuentas = $database->sum("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["ID_CUENTA_POR_COBRAR" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
                                                ],
                                                Medoo\Medoo::raw("WHERE 
                                                                        MONTH(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = " . $database->quote($mesInicio) . "
                                                                        AND YEAR(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = " . $database->quote($añoInicio) . "
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA IS NULL
                                                                ")
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $ventas_generales = $database->sum("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["ID_CUENTA_POR_COBRAR" => "ID"],
                                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO"
                                                ],
                                                Medoo\Medoo::raw("WHERE 
                                                                        MONTH(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = $mesInicio 
                                                                        AND YEAR(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = $añoInicio 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                ")
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $otros_ingresos = $database->sum("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO"
                                                ],
                                                Medoo\Medoo::raw("WHERE 
                                                                        MONTH(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = $mesInicio 
                                                                        AND YEAR(TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO) = $añoInicio 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR IS NULL
                                                                ")
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                return true;
            }, true);

        
            if($respuesta)
            {
                // sumar el total de ingresos 
                $total_ingresos = $ventas_directas + $ingresos_cuentas + $ventas_generales + $otros_ingresos;
                $response["response"] = "success";
                $response["data"][$id] = [
                                    "VENTAS_DIRECTAS" => $ventas_directas,
                                    "INGRESOS_CUENTAS" => $ingresos_cuentas,
                                    "VENTAS_GENERALES" => $ventas_generales,
                                    "OTROS_INGRESOS" => $otros_ingresos,
                                    "TOTAL_INGRESOS" => $total_ingresos,
                                    "FECHA" => $mesInicio . "-" . $añoInicio
                                ];
            }
            else
            {
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
            }
            $id = $id + 1;
            $mesInicio++;
            if ($mesInicio > 12) {
                $mesInicio = 1;
                $añoInicio++;
            }
        }
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = [
            "CODIGO" => "FECHA_INVALIDA",
            "MENSAJE" => "La fecha de inicio debe ser menor o igual a la fecha de fin."
        ];
    }
    print_r(json_encode($response));

}, $entidad."_get_all_ingresos_ventas_mensuales");

// GET EGRESOS POR COMPRAS, EGRESOS POR GASTO GENERAL Y OTROS EGRESOS PARA REPORTE GENERAL DE ESTADO DE RESULTADOS
$router->map( 'GET', "$entidad/estado_resultados/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    //Lectura de parámetros de filtrado
    $start_month_year = $_REQUEST["start_month_year"];
    $fecha = explode("-", $start_month_year);
    $mesInicio = $fecha[0];
    $añoInicio = $fecha[1];

    $end_month_year = $_REQUEST["end_month_year"];
    $fecha = explode("-", $end_month_year);
    $mesFin = $fecha[0];
    $añoFin = $fecha[1];
    $id = 0;

    $total_compras = [];
    $total_gastos_generales = [];
    $total_otros_gastos = [];
    while (($añoInicio < $añoFin) || ($añoInicio == $añoFin && $mesInicio <= $mesFin)) 
    {
        $total_compras = $database->sum( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                        [
                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR" => "ID"],
                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                        ],
                                        Medoo\Medoo::raw("WHERE 
                                                                TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0
                                                                AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                AND MONTH(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $mesInicio 
                                                                AND YEAR(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $añoInicio
                                                        ")
    );
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if(!$mensaje_error)
    {
        $total_gastos_generales = $database->sum( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                    [
                                                        "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["ID_CUENTA_POR_PAGAR" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                    ],
                                                    Medoo\Medoo::raw("WHERE 
                                                                            TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA IS NULL
                                                                            AND MONTH(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $mesInicio 
                                                                            AND YEAR(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $añoInicio
                                                                    ")
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    }
    
    if(!$mensaje_error)
    {
        $total_otros_gastos = $database->sum( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                ],
                                                Medoo\Medoo::raw("WHERE 
                                                                        TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR IS NULL
                                                                        AND MONTH(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $mesInicio 
                                                                        AND YEAR(TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO) = $añoInicio
                                                                ")
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    }
    
    if(!$mensaje_error)
    {   
        //sumar los totales de egresos
        $total_egresos =$total_compras + $total_gastos_generales + $total_otros_gastos;

        $response["response"] = "success";
        $response["data"][$id] = [
                                "TOTAL_COMPRAS" => $total_compras,
                                "TOTAL_GASTOS_GENERALES" => $total_gastos_generales,
                                "TOTAL_OTROS_GASTOS" => $total_otros_gastos,
                                "TOTAL_EGRESOS" => $total_egresos
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al procesar resumen de totales de egresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de egresos <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }
    $id = $id + 1;
        $mesInicio++;
        if ($mesInicio > 12) {
            $mesInicio = 1;
            $añoInicio++;
        }
    }
    print_r(json_encode($response));
    
}, $entidad."_get_egresos_clasificados_estado_resultados");

// GET LISTA EGRESOS POR COMPRAS (EGRESOS DE CUENTAS POR PAGAR LIGADOS A ORDEN DE COMPRA)
$router->map( 'GET', "$entidad/estado_resultados/egresos/pagos_x_compras/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $egresos_compras = $database -> select( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                            [
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR" => "ID"],
                                                "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA" => "ID"],
                                                "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                                "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE PROVEEDOR",
                                                "DESCRIPCION" =>  Medoo\Medoo::raw("
                                                                                    CASE
                                                                                        WHEN TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                                                                                        ELSE TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION
                                                                                    END
                                                                                  "),
                                                "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO",
                                            ],
                                            Medoo\Medoo::raw("  WHERE 
                                                                    TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                    AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'

                                                                ORDER BY
                                                                    TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO ASC
                                                                $limit
                                                            ")
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $egresos_compras;
        $response["NUM_REGISTROS"] = count($egresos_compras);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al procesar lista de egresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de egresos por concepto de compras <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
    
}, $entidad."_get_egresos_x_compras_estado_resultados");

// GET LISTA EGRESOS POR GASTOS GENERALES (EGRESOS DE CUENTAS POR PAGAR SIN ORDEN DE COMPRA)
$router->map( 'GET', "$entidad/estado_resultados/egresos/gastos_generales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $egresos_gastos_generales = $database -> select( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR" => ["ID_CUENTA_POR_PAGAR" => "ID"],
                                                            "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE PROVEEDOR",
                                                            "DESCRIPCION" =>  Medoo\Medoo::raw("
                                                                                    CASE
                                                                                        WHEN TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                                                                                        ELSE TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION
                                                                                    END
                                                                                  "),
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO",
                                                        ],
                                                        Medoo\Medoo::raw("  WHERE 
                                                                                TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0
                                                                                AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA IS NULL
                                                                                AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'

                                                                            ORDER BY 
                                                                                TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO ASC
                                                                            
                                                                            $limit
                                                                        ")
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] =  $egresos_gastos_generales;
        $response["NUM_REGISTROS"] = count($egresos_gastos_generales);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al procesar lista de egresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de egresos por gastos generales <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
    
}, $entidad."_get_egresos_x_gastos_generales_estado_resultados");

// GET LISTA EGRESOS DIRECTOS (EGRESOS SIN LIGAR A CUENTA POR PAGAR)
$router->map( 'GET', "$entidad/estado_resultados/egresos/directos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $egresos_directos = $database -> select( "TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                    [
                                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID",
                                                        "DESCRIPCION" =>  Medoo\Medoo::raw("
                                                                                    CASE
                                                                                        WHEN TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                                                                                        ELSE TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION
                                                                                    END
                                                                                  "),
                                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                                        "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO",
                                                    ],
                                                    Medoo\Medoo::raw("  WHERE 
                                                                            TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO = 0
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR IS NULL
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'

                                                                        ORDER BY 
                                                                            TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO ASC
                                                                        
                                                                        $limit
                                                                    ")
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $egresos_directos;
        $response["NUM_REGISTROS"] = count($egresos_directos);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al procesar lista de egresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de otros egresos <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
    
}, $entidad."_get_egresos_x_otros_egresos_estado_resultados");


//GET LISTA INGRESOS POR VENTAS GENERALES (INGRESOS A LAS CUENTAS DE ORDENES DE VENTA)
$router->map( 'GET', "$entidad/estado_resultados/ingresos/ventas_generales/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $ingresos_x_ventas = $database -> select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["ID_CUENTA_POR_COBRAR" => "ID"],
                                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                    "DESCRIPCION" =>  Medoo\Medoo::raw("
                                                                                        CASE
                                                                                            WHEN TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                                                                                            ELSE TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION
                                                                                        END
                                                                                      "),
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO",
                                                ],
                                                Medoo\Medoo::raw("  WHERE 
                                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'
                                                                    ORDER BY
                                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO ASC
                                                                    
                                                                    $limit
                                                                ")
    );

    $error_info = $database->error();
    if ($error_info[2]) //Catch de errores al ejecutar consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $ingresos_x_ventas;
        $response["NUM_REGISTROS"] = count($ingresos_x_ventas);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al intentar obtener lista de ingresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de ingresos por ventas generales <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";

    }
    print_r(json_encode($response));
}, $entidad."_get_ingresos_x_ventas_generales_estado_resultados");

//GET LISTA INGRESOS POR CUENTAS (INGRESOS A LAS CUENTAS SIN ORDEN DE VENTA)
$router->map('GET', "$entidad/estado_resultados/ingresos/cuentas_sin_orden/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    // Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if ($pagina && $registros_pagina && $pagina != 'null' && $registros_pagina != 'null') 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $ingresos_x_cuentas = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
        [
            "[><]TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR" => ["ID_CUENTA_POR_COBRAR" => "ID"],
            "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE" => "ID"],
        ],
        [
            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
            "DESCRIPCION" => Medoo\Medoo::raw("
                CASE
                    WHEN TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                    ELSE TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION
                END
            "),
            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO",
        ],
        Medoo\Medoo::raw("WHERE 
            TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
            AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0
            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0
            AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'
            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA IS NULL
        ORDER BY
            TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO ASC
        $limit
        ")
    );

    $error_info = $database->error();
    if ($error_info[2]) 
    { // Captura de errores al ejecutar consulta
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) 
    {
        $response["response"] = "success";
        $response["data"] = $ingresos_x_cuentas;
        $response["NUM_REGISTROS"] = count($ingresos_x_cuentas);
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "Error al intentar obtener lista de ingresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de ingresos por cuentas <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
}, $entidad."_get_ingresos_x_cuentas_sin_orden_estado_resultados");

//GET LISTA INGRESOS DIRECTOS (INGRESOS SIN CUENTAS)
$router->map( 'GET', "$entidad/estado_resultados/ingresos/directos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    // Lectura de parámetros de filtrado
    $fecha_inicio = $_REQUEST["fecha_inicio"];
    $fecha_fin = $_REQUEST["fecha_fin"];

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $ingresos_directos = $database -> select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID",
                                                    "DESCRIPCION" =>  Medoo\Medoo::raw("
                                                                                        CASE
                                                                                            WHEN TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION = '' THEN 'Sin descripción'
                                                                                            ELSE TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION
                                                                                        END
                                                                                      "),
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO",
                                                ],
                                                Medoo\Medoo::raw("  WHERE 
                                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA = $INSTANCIA 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO = 0 
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO BETWEEN '$fecha_inicio' AND '$fecha_fin'
                                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR IS NULL 

                                                                    ORDER BY
                                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO ASC
                                                                    
                                                                    $limit
                                                                ")
    );

    $error_info = $database->error();
    if ($error_info[2]) //Catch de errores al ejecutar consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $ingresos_directos;
        $response["NUM_REGISTROS"] = count($ingresos_directos);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al intentar obtener lista de ingresos";
        $response["message"] = "Hubo un error al intentar obtener los datos de ingresos directos <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";

    }

    print_r(json_encode($response));
}, $entidad."_get_ingresos_directos_estado_resultados");

// ==================== INSERTAR FORMA FINANCIERA DEVOLUCION ========================
$router->map( 'PUT', "$entidad/ventas/devolucion/update_cuenta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden_venta = $_REQUEST["id_orden_venta"];
    $codigo_devolucion = $_REQUEST["codigo_devolucion"];
    $tipo_financiacion = $_REQUEST["tipo_financiacion"];

    $codigo_error = "";
    $mensaje_error = "";

    $response = [];
    $respuesta = $database->action(function($database) use ($id_orden_venta, $codigo_devolucion, $tipo_financiacion, &$codigo_error, &$response, &$mensaje_error, $INSTANCIA, $USUARIO)
    {

        //Validación de posibilidad de procesar sobre la orden, la cuenta, devoluciones por reglas de negocio
        $orden_venta_bd = $database -> get( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                                [
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_INTENCION_PAGO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.USUARIO_SALIDA",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.USUARIO_CREACION",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.USUARIO_ACTUALIZACION",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => "0",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $id_orden_venta,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$orden_venta_bd)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden de venta no existe o ha sido eliminada";
            return false;
        }
        if($orden_venta_bd["STATUS"] == "RECHAZADA" || $orden_venta_bd["STATUS"] == "CANCELADA")
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de venta ya fue rechazada o se canceló";
            return false;
        }

        $cuenta_por_cobrar_bd = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "ID_ORDEN_SALIDA" => $id_orden_venta,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$cuenta_por_cobrar_bd)
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Las cuenta por cobrar asignada a la orden de venta fue eliminada o no se ha creado";
            return false;
        }
        if($cuenta_por_cobrar_bd["STATUS"] == "CANCELADO" || $cuenta_por_cobrar_bd["STATUS"] == "PAGADO")
        {
            $codigo_error = "INT-004";
            $mensaje_error = "La cuenta está cerrada, no debería poder tener acceso a esta funcionalidad";
            return false;
        }
        if($cuenta_por_cobrar_bd["STATUS"] == "BORRADOR")
        {
            $codigo_error = "INT-007";
            $mensaje_error = "La cuenta que esta devolución afecta debe estar confirmada primero";
            return false;
        }

        if($database -> has("TBL_KUBOTIX_VENTAS_DEVOLUCIONES", ["ARCHIVADO" => "0", "STATUS" => "DEVUELTA","ID_INSTANCIA" => $INSTANCIA,"ID_ORDEN_SALIDA" => $id_orden_venta, "FOLIO_DEVOLUCION" => $codigo_devolucion]))
        {
            $codigo_error = "INT-008";
            $mensaje_error = "Esta devolución ya fue procesada, no puedes realizar el proceso de financiación";
            return false;
        }

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //Cálculo de monto total por retirar de la cuenta
        $monto_descuento = $database -> get("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                                [
                                                    "TOTAL" => Medoo\Medoo::raw(" SUM( COALESCE(CANTIDAD_DEVUELTA, 0) * COSTO_UNIDAD )")
                                                ],

                                                [
                                                    "ARCHIVADO" => "0",
                                                    "STATUS" => "INGRESADA",
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ORDEN_SALIDA" => $id_orden_venta,
                                                    "FOLIO_DEVOLUCION" => $codigo_devolucion,
                                                ]

        )["TOTAL"];

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }


        /*
            En el futuro, esta parte deberá desviarse a diferentes posibilidades de flujo según el tipo de financiación con el que 
            se desee "legalizar/validar" la devolución
        */


        //Validación previa de cambios a la cuenta
        $diferencia_saldo_descuento = floatval($cuenta_por_cobrar_bd["SALDO"]) - floatval($monto_descuento);
        $nuevo_status_cuenta = $cuenta_por_cobrar_bd["STATUS"];

        if($diferencia_saldo_descuento < 0)
        {
            $codigo_error = "INT-005";
            $mensaje_error = "No se puede generar una nota de crédito porque el saldo es menor que el monto de la devolución 
                                (Se han pagado efectivamente más productos), lo que indica que para esta devolución debería 
                                haber un reembolso, descuento en futura compra o alguna otra forma de manejarlo en la cuenta";
            return false;
        }
        elseif($diferencia_saldo_descuento > 0)
        {
            $nuevo_status_cuenta = "PROCESO";
        }
        elseif($diferencia_saldo_descuento == 0)
        {
            $nuevo_status_cuenta = "PAGADO";
        }
        else
        {
            $codigo_error = "INT-006";
            $mensaje_error = "No se pudo determinar una forma de resolver los montos de descuentos contra el saldo de la cuenta";
            return false;
        }

        //Operaciones sobre cuenta general y bitácora
        $resultado = $database -> update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                            [
                                                "SALDO[-]" => $monto_descuento,
                                                "STATUS" => $nuevo_status_cuenta,
                                            ],
                                            [
                                                "ID" => $cuenta_por_cobrar_bd["ID"]
                                            ]

        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }


        $cuenta_por_cobrar_actualizada = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID_ORDEN_SALIDA" => $id_orden_venta,
                                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
            
        $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CUENTA_POR_COBRAR" =>  $cuenta_por_cobrar_bd["ID"],
                                                "MONTO_PAGABLE_ANTERIOR" => $cuenta_por_cobrar_bd["MONTO_PAGABLE"],
                                                "MONTO_PAGABLE_NUEVO" => $cuenta_por_cobrar_actualizada["MONTO_PAGABLE"],
                                                "SALDO_ANTERIOR" =>  $cuenta_por_cobrar_bd["SALDO"],
                                                "MONTO_MOVIMIENTO" => $monto_descuento,
                                                "SALDO_NUEVO" => $cuenta_por_cobrar_actualizada["SALDO"],
                                                "STATUS_ANTERIOR" => $cuenta_por_cobrar_bd["STATUS"],
                                                "STATUS_NUEVO" => $cuenta_por_cobrar_actualizada["STATUS"],
                                                "RESUMEN" => "Cambio en el saldo de la cuenta por concepto de devolución de orden de venta (CODIGO: " .$codigo_devolucion. "), con la forma de validación/legalización: ".$tipo_financiacion." en la orden con ID: ".$orden_venta_bd["ID"]." y CÓDIGO INTERNO: ".$orden_venta_bd["CODIGO_INTERNO"]."",
                                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                                "USUARIO_CREACION" => $USUARIO,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //Actualización de los productos en tabla de devoluciones:
        $resultado = $database -> update("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                            [
                                                "FORMA" => $tipo_financiacion,
                                                "MONTO" => Medoo\Medoo::raw("CANTIDAD_DEVUELTA * COSTO_UNIDAD"),
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                                "USUARIO_FINANCIACION" => $USUARIO,
                                                "STATUS" => "DEVUELTA",
                                            ],
                                            [
                                                "ARCHIVADO" => "0",
                                                "STATUS" => "INGRESADA",
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_SALIDA" => $id_orden_venta,
                                                "FOLIO_DEVOLUCION" => $codigo_devolucion,
                                            ]

        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Devolución terminada con éxito!";
        $response["message"] = "La devolución ".$codigo_devolucion." fue terminada con éxito con la forma de financiación: ".$tipo_financiacion;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "No se pudo concretar la forma financiera de la devolución";
        $response["message"] = "La cuenta de tu orden de venta no pudo ser actualizada para financiar la devolución <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
}, $entidad."_update_cuenta_x_devolucion_venta");


// ==================== ACTULALIZAR CUENTA CON FORMA DE FINANCIAMIENTO POR DEVOLUCION COMPRAS ========================
$router->map( 'PUT', "$entidad/compras/devolucion/update_cuenta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden_compra = $_REQUEST["id_orden_compra"];
    $codigo_devolucion = $_REQUEST["codigo_devolucion"];
    $tipo_financiacion = $_REQUEST["tipo_financiacion"];

    $codigo_error = "";
    $mensaje_error = "";

    $response = [];
    $respuesta = $database->action(function($database) use ($id_orden_compra, $codigo_devolucion, $tipo_financiacion, &$codigo_error, &$response, &$mensaje_error, $INSTANCIA, $USUARIO)
    {

        //Validación de posibilidad de procesar sobre la orden, la cuenta, devoluciones por reglas de negocio
        $orden_compra_bd = $database -> get( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
                                                [
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.TIPO_INTENCION_PAGO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_SOLICITUD",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_PROGRAMADA_RECEPCION",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.DETALLE_CARGADO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_INTENCION_PAGO)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_ENTRADA",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_CREACION",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_ACTUALIZACION",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden_compra,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$orden_compra_bd)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden de compra no existe o ha sido eliminada";
            return false;
        }

        if($orden_compra_bd["STATUS"] == "RECHAZADA" || $orden_compra_bd["STATUS"] == "CANCELADA")
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de compra ya fue rechazada o se canceló";
            return false;
        }

        $cuenta_por_pagar_bd = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "ID_ORDEN_ENTRADA" => $id_orden_compra,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$cuenta_por_pagar_bd)
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Las cuenta por pagar asignada a la orden de compra fue eliminada o no se ha creado";
            return false;
        }

        if($cuenta_por_pagar_bd["STATUS"] == "CANCELADO" || $cuenta_por_pagar_bd["STATUS"] == "PAGADO")
        {
            $codigo_error = "INT-004";
            $mensaje_error = "La cuenta está cerrada, no debería poder tener acceso a esta funcionalidad";
            return false;
        }

        if($cuenta_por_pagar_bd["STATUS"] == "BORRADOR")
        {
            $codigo_error = "INT-007";
            $mensaje_error = "La cuenta que esta en devolución afecta debe estar confirmada primero";
            return false;
        }

        if($database -> has("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES", ["ARCHIVADO" => "0", "STATUS" => "DEVUELTA","ID_INSTANCIA" => $INSTANCIA,"ID_ORDEN_ENTRADA" => $id_orden_compra, "FOLIO_DEVOLUCION" => $codigo_devolucion]))
        {
            $codigo_error = "INT-008";
            $mensaje_error = "Esta devolución ya fue procesada, no puedes realizar el proceso de financiación";
            return false;
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //Cálculo de monto total por retirar de la cuenta
        $monto_descuento = $database -> get("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                                [
                                                    "TOTAL" => Medoo\Medoo::raw(" SUM( COALESCE(CANTIDAD_DEVUELTA, 0) * COSTO_UNIDAD )")
                                                ],

                                                [
                                                    "ARCHIVADO" => "0",
                                                    "STATUS" => "ENVIADA",
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ORDEN_ENTRADA" => $id_orden_compra,
                                                    "FOLIO_DEVOLUCION" => $codigo_devolucion,
                                                ]

        )["TOTAL"];

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }


        /*
            En el futuro, esta parte deberá desviarse a diferentes posibilidades de flujo según el tipo de financiación con el que 
            se desee "legalizar/validar" la devolución
        */


        //Validación previa de cambios a la cuenta
        $diferencia_saldo_descuento = floatval($cuenta_por_pagar_bd["SALDO"]) - floatval($monto_descuento);
        $nuevo_status_cuenta = $cuenta_por_pagar_bd["STATUS"];

        if($diferencia_saldo_descuento < 0)
        {
            $codigo_error = "INT-005";
            $mensaje_error = "No se puede generar una nota de crédito porque el saldo es menor que el monto de la devolución 
                                (Se han pagado efectivamente más productos), lo que indica que para esta devolución debería 
                                haber un reembolso, descuento en futura compra o alguna otra forma de manejarlo en la cuenta";
            return false;
        }

        elseif($diferencia_saldo_descuento > 0)
        {
            $nuevo_status_cuenta = "PROCESO";
        }

        elseif($diferencia_saldo_descuento == 0)
        {
            $nuevo_status_cuenta = "PAGADO";
        }

        else
        {
            $codigo_error = "INT-006";
            $mensaje_error = "No se pudo determinar una forma de resolver los montos de descuentos contra el saldo de la cuenta";
            return false;
        }

        //Operaciones sobre cuenta general y bitácora
        $resultado = $database -> update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                            [
                                                "SALDO[-]" => $monto_descuento,
                                                "STATUS" => $nuevo_status_cuenta,
                                            ],
                                            [
                                                "ID" => $cuenta_por_pagar_bd["ID"]
                                            ]

        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }


        $cuenta_por_pagar_actualizada = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID_ORDEN_ENTRADA" => $id_orden_compra,
                                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CUENTA_POR_PAGAR" =>  $cuenta_por_pagar_bd["ID"],
                                                "MONTO_PAGABLE_ANTERIOR" => $cuenta_por_pagar_bd["MONTO_PAGABLE"],
                                                "MONTO_PAGABLE_NUEVO" => $cuenta_por_pagar_actualizada["MONTO_PAGABLE"],
                                                "SALDO_ANTERIOR" =>  $cuenta_por_pagar_bd["SALDO"],
                                                "MONTO_MOVIMIENTO" => $monto_descuento,
                                                "SALDO_NUEVO" => $cuenta_por_pagar_actualizada["SALDO"],
                                                "STATUS_ANTERIOR" => $cuenta_por_pagar_bd["STATUS"],
                                                "STATUS_NUEVO" => $cuenta_por_pagar_actualizada["STATUS"],
                                                "RESUMEN" => "Cambio en el saldo de la cuenta por concepto de devolución de orden de compra (CODIGO: " .$codigo_devolucion. "), con la forma de validación/legalización: ".$tipo_financiacion." en la orden con ID: ".$orden_compra_bd["ID"]." y CÓDIGO INTERNO: ".$orden_compra_bd["CODIGO_INTERNO"]."",
                                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                                "USUARIO_CREACION" => $USUARIO,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //Actualización de los productos en tabla de devoluciones:
        $resultado = $database -> update("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                            [
                                                "FORMA" => $tipo_financiacion,
                                                "MONTO" => Medoo\Medoo::raw("CANTIDAD_DEVUELTA * COSTO_UNIDAD"),
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                                "USUARIO_FINANCIACION" => $USUARIO,
                                                "STATUS" => "DEVUELTA",
                                            ],
                                            [
                                                "ARCHIVADO" => "0",
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_ENTRADA" => $id_orden_compra,
                                                "FOLIO_DEVOLUCION" => $codigo_devolucion,
                                            ]

        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Devolución terminada con éxito!";
        $response["message"] = "La devolución ".$codigo_devolucion." fue terminada con éxito con la forma de financiación: ".$tipo_financiacion;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "No se pudo concretar la forma financiera de la devolución";
        $response["message"] = "La cuenta de tu orden de compra no pudo ser actualizada para financiar la devolución <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";
    }

    print_r(json_encode($response));
}, $entidad."_update_cuenta_x_devolucion_compra");


// **********************************************************************************
// ************************************ MOVIMIENTOS **********************************
// **********************************************************************************

// ================ GET ALL MOVIMIENTOS ================= 
$router->map( 'GET', "$entidad/all_movimientos_cuentas/", function(){
    global $database, $INSTANCIA;
     
    $response = array();
    
    //Lectura de parámetros de filtrado
    $status = $_REQUEST["status"];        
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $tipo_cuenta = $_REQUEST["tipo_cuenta"];
    $busqueda = $_REQUEST["busqueda"];
    $where = "WHERE TRUE ";
    

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where .= ("AND PERSONA LIKE " . $database->quote("%%".$busqueda."%%") . " ");
    }

    if ($status && $status != 'null' && $status != '' ) 
    {
        $where .= " AND STATUS_NUEVO = " . $database->quote($status);
    }

    if($fecha_inicial && $fecha_inicial != '' && $fecha_inicial != 'null' )
    {
        $where .= ( "AND FECHA_CREACION >= " . $database->quote(($fecha_inicial." 00:00:00")) . " ");
    }
    
    if($fecha_final && $fecha_final != '' && $fecha_final != 'null' ) 
    {
        $where .= ( "AND FECHA_CREACION <= " . $database->quote(($fecha_final." 00:00:00")) . " ");
    }

    if ($tipo_cuenta && $tipo_cuenta != 'null' && $tipo_cuenta !="" ) 
    {
        $where .= " AND TIPO = " . $database->quote($tipo_cuenta);
    }

    $limit = "";

    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $results = $database -> query(" SELECT  ID_CUENTA, TIPO, PERSONA, CODIGO_INTERNO, CUENTA, NOMBRE_ALMACEN, MONTO_PAGABLE_ANTERIOR,
                                            MONTO_PAGABLE_NUEVO, SALDO_ANTERIOR, SALDO_NUEVO, STATUS_ANTERIOR, STATUS_NUEVO, 
                                            MONTO_MOVIMIENTO, FECHA_CREACION, USUARIO_ACTUALIZACION, USUARIO_CREACION, 
                                            COALESCE(COMENTARIOS, 'Sin comentarios') COMENTARIOS, FECHA_MOVIMIENTO, FECHA_ACTUALIZACION, 
                                            COALESCE(RESUMEN, 'Sin resumen') RESUMEN, COALESCE(LEFT(COMENTARIOS, 50), 'Sin comentarios') COMENTARIO_RECORTADO,
                                            COALESCE(LEFT(RESUMEN, 50), 'Sin resumen') RESUMEN_RECORTADO, 
                                            CASE
                                                WHEN MONTO_PAGABLE_ANTERIOR = 0 AND MONTO_PAGABLE_NUEVO > 0 AND STATUS_ANTERIOR IS NULL THEN 'Creación de la cuenta'
                                                WHEN MONTO_PAGABLE_ANTERIOR != MONTO_PAGABLE_NUEVO AND SALDO_ANTERIOR != SALDO_NUEVO THEN 'Actualización de la cuenta y ajuste de saldos'
                                                WHEN MONTO_PAGABLE_ANTERIOR != MONTO_PAGABLE_NUEVO THEN 'Actualización de la cuenta'
                                                WHEN STATUS_ANTERIOR = 'BORRADOR' AND STATUS_NUEVO = 'CONFIRMADO' THEN 'Confirmación de la cuenta'
                                                WHEN SALDO_ANTERIOR > SALDO_NUEVO && RESUMEN LIKE '%devolucion%' THEN 'Abono/ajuste al saldo de la cuenta por devolución'
                                                WHEN SALDO_ANTERIOR > SALDO_NUEVO THEN 'Abono a la cuenta'
                                                WHEN STATUS_NUEVO = 'CANCELADO' AND STATUS_ANTERIOR != 'CANCELADO' THEN 'Cancelación de la cuenta'
                                                WHEN STATUS_NUEVO = 'PAGADO' AND STATUS_ANTERIOR != 'PAGADO' THEN 'Saldado total de la cuenta'
                                                WHEN MONTO_PAGABLE_ANTERIOR = MONTO_PAGABLE_NUEVO AND SALDO_NUEVO = SALDO_ANTERIOR 
                                                    AND STATUS_ANTERIOR = STATUS_NUEVO AND MONTO_MOVIMIENTO = 0 THEN 'Subida de archivos'
                                                WHEN STATUS_NUEVO != STATUS_ANTERIOR THEN 'Actualización manual de status'
                                                ELSE 'Otros movimientos'
                                            END MOVIMIENTO
                                    FROM
                                        (
                                        SELECT 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_COBRAR AS 'ID_CUENTA', 
                                                'POR COBRAR' AS TIPO,
                                                TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS 'PERSONA', 
                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO, 
                                                TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE AS 'CUENTA',
                                                TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_PAGABLE_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_PAGABLE_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.SALDO_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.SALDO_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.STATUS_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.STATUS_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_MOVIMIENTO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_CREACION,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_ACTUALIZACION, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_MOVIMIENTO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.COMENTARIOS,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.RESUMEN,
                                                TBL_USUARIO_CREACION.NOMBRE AS 'USUARIO_CREACION',
                                                TBL_USUARIO_ACTUALIZACION.NOMBRE AS 'USUARIO_ACTUALIZACION'

                                                
                                            FROM TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS 
                                                LEFT JOIN TBL_SUPERADMIN_USUARIOS TBL_USUARIO_CREACION ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.USUARIO_CREACION = TBL_USUARIO_CREACION.ID
                                                LEFT JOIN TBL_SUPERADMIN_USUARIOS TBL_USUARIO_ACTUALIZACION ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.USUARIO_ACTUALIZACION = TBL_USUARIO_ACTUALIZACION.ID
                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_COBRAR = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID
                                                LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA =TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_TIPO = TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID

                                            WHERE TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_COBRAR IS NOT NULL
                                                AND TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_INSTANCIA = $INSTANCIA AND TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ARCHIVADO = 0 

                                            UNION ALL 

                                            SELECT 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_PAGAR AS 'ID_CUENTA', 
                                                'POR PAGAR' AS TIPO,
                                                TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE AS 'PERSONA', 
                                                TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO,
                                                TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE AS 'CUENTA', 
                                                TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_PAGABLE_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_PAGABLE_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.SALDO_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.SALDO_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.STATUS_ANTERIOR, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.STATUS_NUEVO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.MONTO_MOVIMIENTO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_CREACION,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_ACTUALIZACION, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.FECHA_MOVIMIENTO, 
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.COMENTARIOS,
                                                TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.RESUMEN,
                                                TBL_USUARIO_CREACION.NOMBRE AS 'USUARIO_CREACION',
                                                TBL_USUARIO_ACTUALIZACION.NOMBRE AS 'USUARIO_ACTUALIZACION'
                                            
                                            FROM TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS 

                                                LEFT JOIN TBL_SUPERADMIN_USUARIOS TBL_USUARIO_CREACION ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.USUARIO_CREACION = TBL_USUARIO_CREACION.ID
                                                LEFT JOIN TBL_SUPERADMIN_USUARIOS TBL_USUARIO_ACTUALIZACION ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.USUARIO_ACTUALIZACION = TBL_USUARIO_ACTUALIZACION.ID
                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR ON TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_PAGAR = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID
                                                LEFT JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                LEFT JOIN TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_TIPO = TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID
                                                LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID

                                            WHERE TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_CUENTA_POR_PAGAR IS NOT NULL 
                                                AND TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ID_INSTANCIA = $INSTANCIA AND TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS.ARCHIVADO = 0

                                                                                    
                                        ) AS BITACORA_CUENTAS ". $where ." ORDER BY FECHA_CREACION DESC ". $limit ."

    ")->fetchAll();

    $total = count($results);
            
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "Ok";
        $response["data"] = $results;
        $response["total"] = $total;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al cargar movimientos !";
        $response["data"] = ["No se pudo obtener los movimientos de cuentas: <br> CODIGO: <b> $codigo_error </b> <br> MENSAJE: <b> $mensaje_error </b>"];
    }
    
    print_r(json_encode($response));
}, $entidad."_get_all_movimientos");


// ******************************************************************************************
// *************************************** CUENTAS EMPRESARIALES ****************************
// ******************************************************************************************

// ==================== GET ALL LISTA CUENTAS EMPRESARIALES VISIBLES EN PUNTO DE VENTA ========================
$router->map( 'GET', "$entidad/cuentas/empresariales/visibles_pos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $lista_cuentas = $database -> select("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "VISIBLE_POS" => 1,
                                                ]
    );

    $error_info = $database->error();
    if ($error_info[2]) //Catch de errores al ejecutar consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al intentar obtener lista de cuentas";
        $response["message"] = "Hubo un error al intentar obtener los datos de las cuentas disponibles para pago en punto de venta <br> <b> CODIGO: " . $codigo_error . "</b> <br> <b> MENSAJE: " . $mensaje_error . "</b>";

    }

    print_r(json_encode($response));
}, $entidad."_get_cuentas_empresarias_visibles_pos");

// ==================== INSERTAR CUENTA EMPRESARIAL ========================
$router->map('POST', "$entidad/cuenta_empresarial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta = file_get_contents('php://input');
    $cuenta = json_decode($cuenta, true);

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "BANCO" => $cuenta["BANCO"],
                                                    "NO_CUENTA" => $cuenta["NO_CUENTA"],
                                                    "CLABE_INTERBANCARIA" => $cuenta["CLABE_INTERBANCARIA"],
                                                    "NO_TARJETA" => $cuenta["NO_TARJETA"],
                                                    "VISIBLE_POS" => $cuenta["VISIBLE_POS"],
                                                    "TITULAR_CUENTA" => $cuenta["TITULAR_CUENTA"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    
    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "Cuenta empresarial creada correctamente!", 
                    "message"=>"¡Tu cuenta fue creada exitosamente!"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear el ingreso!", 
                    "message"=>"Hubo un problema interno al intentar crear egreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_cuenta_empresarial");

// ==================== GET ALL CUENTAS EMPRESARIALES ======================
$router->map('GET', "$entidad/cuenta_empresarial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $banco = $_REQUEST["banco"];
    
    // Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.ID" => "DESC"]
    ];

    if ($banco != 'null' && $banco != "") 
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.BANCO"] = $banco;
    } 

    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_cuentas = $database->select("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES","*",$where);

    $num_cuentas = count($lista_cuentas);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_cuentas;
        $response["NUM_INGRESOS"] = $num_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_cuenta_empresariales");

// ==================== UPDATE CUENTAS EMPRESARIALES BY ID ======================
$router->map('PUT', "$entidad/cuenta_empresarial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cuenta = file_get_contents('php://input');
    $cuenta = json_decode($cuenta, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES", ["ID" => $cuenta["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La cuenta con ID: " . $cuenta["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES",
                                                    [
                                                        "BANCO" => $cuenta["BANCO"],
                                                        "NO_CUENTA" => $cuenta["NO_CUENTA"],
                                                        "CLABE_INTERBANCARIA" => $cuenta["CLABE_INTERBANCARIA"],
                                                        "NO_TARJETA" => $cuenta["NO_TARJETA"],
                                                        "TITULAR_CUENTA" => $cuenta["TITULAR_CUENTA"],
                                                        "VISIBLE_POS" => $cuenta["VISIBLE_POS"],
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                    ],
                                                    [
                                                        "ID" => $cuenta["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            return true;
        }, true);
    }

    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "Cuenta empresarial actualizada correctamente!", 
                    "message"=>"La cuenta se actualizo correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la cuenta!", 
                    "message"=>"Hubo un problema interno al intentar actualizar la cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_cuenta_empresarial_by_id");

// ==================== ELIMINAR LÓGICAMENTE LOS EGRESO BY ID ===================
$router->map('DELETE', "$entidad/cuenta_empresarial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES",
                                            [
                                                "ARCHIVADO" => "1"
                                            ],
                                            [
                                                'ID' => $_REQUEST['ID']
                                            ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "Cuenta eliminada correctamente!", 
                    "message"=>"La cuenta fue eliminada con éxito.", "ID" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar la cuenta!", 
                    "message"=>"Hubo un problema interno al intentar eliminar la cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_cuenta_empresarial_by_id");

// ==================== GET ALL BANCOS CUENTA EMPRESARIAL =======================
$router->map( 'GET', "$entidad/cuenta_empresarial/all_bancos/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = ["BANCO" => Medoo\Medoo::raw(" DISTINCT (BANCO)")];

    $from = "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES";

    $where = [
                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.ARCHIVADO" => 0
            ];
    $where["ORDER"] = ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_EMPRESARIALES.BANCO" => "ASC"];

    $results = $database->select($from, $select, $where);

    $response["response"] = "ok";
    $response["data"] = $results;

    print_r(json_encode($response));

}, $entidad."get_all_bancos_cuenta_empresarial");

/*** *****************************************************************************
 * VISTA INDIVIDUAL DE CUENTAS POR COBRAR Y DATOS COMPLETOS (LIGADOS) DE INGRESOS
 **************************************************************************** ***/

// ==================== GET CUENTA POR COBRAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $cuenta = null;
    
    $respuesta = $database->action(function($database) use (&$cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta) 
    {
        $cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                        [
                                            "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                            "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA"=> "ID"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN"=> "ID"],
                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID",
                                            "CODIGO_INTERNO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO, 'GENERAL')"),
                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                            "ALMACEN" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN, 'GENERAL')"),
                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_CUENTA)",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_TOTAL",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE",
                                            "MONTO_COBRADO" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE - TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO"),
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_ACTUALIZACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                            "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID" => $id_cuenta,
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$cuenta)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La cuenta no se puede leer, fue eliminada o intenta acceder por un medio no autorizado";
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $cuenta
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la información de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_cuenta_por_cobrar_by_id");

// ==================== GET ALL ARCHIVOS DE CUENTA POR COBRAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/archivos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_archivos = null;
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function($database) use (&$lista_archivos, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {
        $where = [
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.ID_CUENTA" => $id_cuenta,
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.ARCHIVADO" => 0
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_archivos = $database->select("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.ID",
                                            "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.IDENTIFICADOR",
                                            "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.NOMBRE_REPOSITORIO",
                                            "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.FECHA_CREACION",
                                            "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR.FECHA_ACTUALIZACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                            "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_archivos
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de archivos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_archivos_from_cuenta_por_cobrar_by_id");

// ==================== GET ALL INGRESOS DE CUENTA POR COBRAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_ingresos = null;
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function($database) use (&$lista_ingresos, &$monto_total, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {
        $where = [
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR" => $id_cuenta,
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0
        ];
        
        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_ingresos = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.REFERENCIA",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO",
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.USUARIO_CREACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(TBL_SUPERADMIN_USUARIOS.NOMBRE, 'SISTEMA')"),
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $monto_total = $database->sum("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", "MONTO",
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CUENTA_POR_COBRAR" => $id_cuenta,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_ingresos,
                        "monto_total" => $monto_total ? $monto_total : 0
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de ingresos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_ingresos_from_cuenta_por_cobrar_by_id");

// ==================== GET ALL MOVIMIENTOS DE CUENTA POR PAGAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_movimientos = null;
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function($database) use (&$lista_movimientos, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {
        $where = [
                    "T_BITACORA.ID_CUENTA_POR_COBRAR" => $id_cuenta,
                    "T_BITACORA.ID_INSTANCIA" => $INSTANCIA,
                    "T_BITACORA.ARCHIVADO" => 0,
                    "ORDER" => ["T_BITACORA.FECHA_CREACION" => "ASC"]
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_movimientos = $database->select("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS(T_BITACORA)",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_BITACORA.USUARIO_CREACION" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_BITACORA.USUARIO_ACTUALIZACION" => "ID"],
                                        ],
                                        [
                                            'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                            'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                            'T_BITACORA.MONTO_PAGABLE_NUEVO',
                                            'T_BITACORA.SALDO_ANTERIOR',
                                            'T_BITACORA.SALDO_NUEVO',
                                            'T_BITACORA.STATUS_ANTERIOR',
                                            'T_BITACORA.STATUS_NUEVO',
                                            'T_BITACORA.MONTO_MOVIMIENTO',

                                            "MOVIMIENTO" => Medoo\Medoo::raw("
                                                                                CASE
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = 0 AND T_BITACORA.MONTO_PAGABLE_NUEVO > 0 
                                                                                        AND T_BITACORA.STATUS_ANTERIOR IS NULL 
                                                                                        THEN 'Creación de la cuenta'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        AND T_BITACORA.SALDO_ANTERIOR != T_BITACORA.SALDO_NUEVO 
                                                                                        THEN 'Actualización de la cuenta y ajuste de saldos'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        THEN 'Actualización de la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_ANTERIOR = 'BORRADOR' AND T_BITACORA.STATUS_NUEVO = 'CONFIRMADO' 
                                                                                        THEN 'Confirmación de la cuenta'
                                                                                    WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO && T_BITACORA.RESUMEN LIKE '%devolucion%' 
                                                                                        THEN 'Abono/ajuste al saldo de la cuenta por devolución'
                                                                                    WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO THEN 'Abono a la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO = 'CANCELADO' AND T_BITACORA.STATUS_ANTERIOR != 'CANCELADO' 
                                                                                        THEN 'Cancelación de la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO = 'PAGADO' AND T_BITACORA.STATUS_ANTERIOR != 'PAGADO' 
                                                                                        THEN 'Saldado total de la cuenta'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        AND T_BITACORA.SALDO_NUEVO = T_BITACORA.SALDO_ANTERIOR 
                                                                                        AND T_BITACORA.STATUS_ANTERIOR = T_BITACORA.STATUS_NUEVO AND T_BITACORA.MONTO_MOVIMIENTO = 0 
                                                                                        THEN 'Subida de archivos'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO != T_BITACORA.STATUS_ANTERIOR 
                                                                                        THEN 'Actualización manual de status'
                                                                                    ELSE 'Otros movimientos'
                                                                                END
                                                                            "),

                                            'T_BITACORA.RESUMEN',
                                            'T_BITACORA.COMENTARIOS',
                                            'T_BITACORA.FECHA_MOVIMIENTO',
                                            'T_BITACORA.FECHA_CREACION',
                                            'T_BITACORA.FECHA_ACTUALIZACION',
                                            'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                            'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_movimientos
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de movimientos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_movimientos_from_cuenta_por_cobrar_by_id");

// ==================== GET INFO GENERAL, DETALLADA Y ARCHIVOS DE INGRESO BY ID  ======================
$router->map('GET', "$entidad/ingreso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_ingreso = $_REQUEST["id_ingreso"];
    $codigo_error = "";
    $mensaje_error = "";
    $ingreso = null;
    
    $respuesta = $database->action(function($database) use (&$ingreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_ingreso) 
    {
        $ingreso = $database->get("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                            "[>]TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS" => ["ID_DOCUMENTO" => "ID_DOCUMENTO"],
                                        ],
                                        [
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.REFERENCIA',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_MOVIMIENTO',
                                            'TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_DOCUMENTO',
                                            "TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS.NOMBRE(NOMBRE_DOCUMENTO)",
                                            'TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_CREACION)'
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => $id_ingreso,
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$ingreso)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El ingreso buscado no pudo ser identificado, pudo haber sido eliminado o está intentando acceder sin permiso";
            return false;
        }

        $categorias_ingreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                        [
                                            "[>]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_CATEGORIA" => "ID"]
                                        ],
                                        [
                                            'TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_CATEGORIA',
                                            'TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA',
                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN"
                                        ],
                                        [
                                            "ID_INGRESO" => $id_ingreso,
                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                            "ORDER" => ["ORDEN" => "ASC"]
                                        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $ingreso["CATEGORIAS"] = [];

        foreach($categorias_ingreso as $key => $categoria)
        {
            if($categoria["ORDEN"] == 1)
            {
                $ingreso["CATEGORIAS"]["PRIMERA"] = $categoria;
            }
            elseif($categoria["ORDEN"] == 2)
            {
                $ingreso["CATEGORIAS"]["SEGUNDA"] = $categoria;
            }
        }

        $detalles_ingreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE(T_INGRESO_DETALLE)",
                                                [
                                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA(T_ORDEN)" => ["T_INGRESO_DETALLE.ID_ORDEN_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES(T_CLIENTE)" => ["T_ORDEN.ID_CLIENTE" => "ID"],
                                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE(T_DETALLE_ORDEN)" => ["T_INGRESO_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS(T_PRODUCTO)" => ["T_DETALLE_ORDEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_INGRESO_DETALLE.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_INGRESO_DETALLE.USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    'T_ORDEN.CODIGO_INTERNO(CODIGO_ORDEN)',
                                                    'T_CLIENTE.NOMBRE(CLIENTE)',
                                                    'T_PRODUCTO.SKU',
                                                    'T_PRODUCTO.NOMBRE_PRODUCTO',
                                                    'T_INGRESO_DETALLE.PIEZAS_COBRADAS',
                                                    'T_INGRESO_DETALLE.COSTO_PIEZA',
                                                    "SUBTOTAL" => Medoo\Medoo::raw("T_INGRESO_DETALLE.PIEZAS_COBRADAS * T_INGRESO_DETALLE.COSTO_PIEZA"),
                                                    'T_INGRESO_DETALLE.FECHA_CREACION',
                                                    'T_INGRESO_DETALLE.FECHA_ACTUALIZACION',
                                                    'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                                    'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                                ],
                                                [
                                                    "T_INGRESO_DETALLE.ID_INGRESO" => $id_ingreso,
                                                    "T_INGRESO_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                    "T_INGRESO_DETALLE.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($detalles_ingreso)
        {
            $ingreso["DETALLES"] = $detalles_ingreso;
        }
        else
        {
            $ingreso["DETALLES"] = [];
        }

        $archivos_ingreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS(T_ARCHIVOS)",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_ARCHIVOS.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_ARCHIVOS.USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    'T_ARCHIVOS.IDENTIFICADOR',
                                                    'T_ARCHIVOS.NOMBRE_REPOSITORIO',
                                                    'T_ARCHIVOS.FECHA_CREACION',
                                                    'T_ARCHIVOS.FECHA_ACTUALIZACION',
                                                    'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                                    'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                                ],
                                                [
                                                    "T_ARCHIVOS.ID_INGRESO" => $id_ingreso,
                                                    "T_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA,
                                                    "T_ARCHIVOS.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($archivos_ingreso)
        {
            $ingreso["ARCHIVOS"] = $archivos_ingreso;
        }
        else
        {
            $ingreso["ARCHIVOS"] = [];
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $ingreso
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la información del ingreso.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }
    //$response["query"] = $database->last();

    print_r(json_encode($response));

}, $entidad."_get_ingreso_by_id");

/*** *****************************************************************************
 * VISTA INDIVIDUAL DE CUENTAS POR PAGAR Y DATOS COMPLETOS (LIGADOS) DE EGRESOS
 **************************************************************************** ***/

// ==================== GET CUENTA POR PAGAR BY ID ======================
$router->map('GET', "$entidad/cuenta_por_pagar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $cuenta = null;

    $respuesta = $database->action(function($database) use (&$cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta) 
    {
        $cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                        [
                                            "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],
                                            "[>]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA"=> "ID"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN"=> "ID"],
                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID",
                                            "CODIGO_INTERNO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO, 'GENERAL')"),
                                            "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                            "ALMACEN" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN, 'GENERAL')"),
                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_CUENTA)",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_ESTIMADO",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_TOTAL",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_PAGABLE",
                                            "MONTO_PAGADO" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_PAGABLE - TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.SALDO"),
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.SALDO",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_CREACION",
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_ACTUALIZACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                            "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID" => $id_cuenta,
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$cuenta)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La cuenta no se puede leer, fue eliminada o intenta acceder por un medio no autorizado";
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $cuenta
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la información de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_cuenta_por_pagar_by_id");

// ==================== GET ALL ARCHIVOS DE CUENTA POR PAGAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_pagar/archivos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_archivos = null;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    
    $respuesta = $database->action(function($database) use (&$lista_archivos, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {

        $where = [
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.ID_CUENTA" => $id_cuenta,
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.ARCHIVADO" => 0
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_archivos = $database->select("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.ID",
                                                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.IDENTIFICADOR",
                                                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.NOMBRE_REPOSITORIO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.FECHA_CREACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR.FECHA_ACTUALIZACION",
                                                    "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                                    "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                                ],
                                                $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_archivos
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de archivos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_archivos_from_cuenta_por_pagar_by_id");

// ==================== GET ALL EGRESOS DE CUENTA POR PAGAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_pagar/egresos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_egresos = null;
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];


    $respuesta = $database->action(function($database) use (&$lista_egresos, &$monto_total, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {

        $where = [
                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR" => $id_cuenta,
                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => 0
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }


        $lista_egresos = $database->select("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.REFERENCIA",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_CREACION",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO",
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.USUARIO_CREACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(TBL_SUPERADMIN_USUARIOS.NOMBRE, 'SISTEMA')"),
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $monto_total = $database-> sum("TBL_KUBOTIX_CONTABILIDAD_EGRESOS", "MONTO",
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CUENTA_POR_PAGAR" => $id_cuenta,
                                                "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => 0
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_egresos,
                        "monto_total" => $monto_total ? $monto_total : 0
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de egresos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_egresos_from_cuenta_por_pagar_by_id");

// ==================== GET ALL MOVIMIENTOS DE CUENTA POR PAGAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_pagar/movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_movimientos = null;
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];


    $respuesta = $database->action(function($database) use (&$lista_movimientos, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_cuenta, $pagina, $registros_pagina) 
    {
        $where = [
                    "T_BITACORA.ID_CUENTA_POR_PAGAR" => $id_cuenta,
                    "T_BITACORA.ID_INSTANCIA" => $INSTANCIA,
                    "T_BITACORA.ARCHIVADO" => 0,
                    "ORDER" => ["T_BITACORA.FECHA_CREACION" => "ASC"]
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }


        $lista_movimientos = $database->select("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS(T_BITACORA)",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_BITACORA.USUARIO_CREACION" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_BITACORA.USUARIO_ACTUALIZACION" => "ID"],
                                        ],
                                        [
                                            'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                            'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                            'T_BITACORA.MONTO_PAGABLE_NUEVO',
                                            'T_BITACORA.SALDO_ANTERIOR',
                                            'T_BITACORA.SALDO_NUEVO',
                                            'T_BITACORA.STATUS_ANTERIOR',
                                            'T_BITACORA.STATUS_NUEVO',
                                            'T_BITACORA.MONTO_MOVIMIENTO',

                                            "MOVIMIENTO" => Medoo\Medoo::raw("
                                                                                CASE
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = 0 AND T_BITACORA.MONTO_PAGABLE_NUEVO > 0 
                                                                                        AND T_BITACORA.STATUS_ANTERIOR IS NULL 
                                                                                        THEN 'Creación de la cuenta'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        AND T_BITACORA.SALDO_ANTERIOR != T_BITACORA.SALDO_NUEVO 
                                                                                        THEN 'Actualización de la cuenta y ajuste de saldos'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        THEN 'Actualización de la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_ANTERIOR = 'BORRADOR' AND T_BITACORA.STATUS_NUEVO = 'CONFIRMADO' 
                                                                                        THEN 'Confirmación de la cuenta'
                                                                                    WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO && T_BITACORA.RESUMEN LIKE '%devolucion%' 
                                                                                        THEN 'Abono/ajuste al saldo de la cuenta por devolución'
                                                                                    WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO THEN 'Abono a la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO = 'CANCELADO' AND T_BITACORA.STATUS_ANTERIOR != 'CANCELADO' 
                                                                                        THEN 'Cancelación de la cuenta'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO = 'PAGADO' AND T_BITACORA.STATUS_ANTERIOR != 'PAGADO' 
                                                                                        THEN 'Saldado total de la cuenta'
                                                                                    WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                        AND T_BITACORA.SALDO_NUEVO = T_BITACORA.SALDO_ANTERIOR 
                                                                                        AND T_BITACORA.STATUS_ANTERIOR = T_BITACORA.STATUS_NUEVO AND T_BITACORA.MONTO_MOVIMIENTO = 0 
                                                                                        THEN 'Subida de archivos'
                                                                                    WHEN T_BITACORA.STATUS_NUEVO != T_BITACORA.STATUS_ANTERIOR 
                                                                                        THEN 'Actualización manual de status'
                                                                                    ELSE 'Otros movimientos'
                                                                                END
                                                                            "),

                                            'T_BITACORA.RESUMEN',
                                            'T_BITACORA.COMENTARIOS',
                                            'T_BITACORA.FECHA_MOVIMIENTO',
                                            'T_BITACORA.FECHA_CREACION',
                                            'T_BITACORA.FECHA_ACTUALIZACION',
                                            'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                            'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $lista_movimientos
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la lista de movimientos de la cuenta .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_movimientos_from_cuenta_por_pagar_by_id");

// ==================== GET INFO GENERAL, DETALLADA Y ARCHIVOS DE EGRESO BY ID  ======================
$router->map('GET', "$entidad/egreso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura de parámetros de límites de paginación (tablas)
    $id_egreso = $_REQUEST["id_egreso"];
    $codigo_error = "";
    $mensaje_error = "";
    $egreso = null;
    
    $respuesta = $database->action(function($database) use (&$egreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_egreso) 
    {
        $egreso = $database->get("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                            "[>]TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS " => ["ID_DOCUMENTO" => "ID_DOCUMENTO"],
                                        ],
                                        [
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.REFERENCIA',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_CREACION',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_MOVIMIENTO',
                                            'TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_DOCUMENTO',
                                            'TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS.NOMBRE(NOMBRE_DOCUMENTO)',
                                            'TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_CREACION)'
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID" => $id_egreso,
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$egreso)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El egreso buscado no pudo ser identificado, pudo haber sido eliminado o está intentando acceder sin permiso";
            return false;
        }

        $categorias_egreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                    [
                                                        "[>]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_CATEGORIA" => "ID"]
                                                    ],
                                                    [
                                                        'TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_CATEGORIA',
                                                        'TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA',
                                                        'TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN'
                                                    ],
                                                    [
                                                        "ID_EGRESO" => $id_egreso,
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0,
                                                        "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO" => 0,
                                                        "ORDER" => ["ORDEN" => "ASC"]
                                                    ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $egreso["CATEGORIAS"] = [];
        
        foreach ($categorias_egreso as $key => $categoria)
        {
            if($categoria["ORDEN"] == 1)
                $egreso["CATEGORIAS"]["PRIMERA"] = $categoria;
            elseif($categoria["ORDEN"] == 2)
                $egreso["CATEGORIAS"]["SEGUNDA"] = $categoria;
        }

        $detalles_egreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE(T_EGRESO_DETALLE)",
                                                [
                                                    "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA(T_ORDEN)" => ["T_EGRESO_DETALLE.ID_ORDEN_ENTRADA" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES(T_PROVEEDOR)" => ["T_ORDEN.ID_PROVEEDOR" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE(T_DETALLE_ORDEN)" => ["T_EGRESO_DETALLE.ID_PRODUCTO_ENTRADA" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS(T_PRODUCTO)" => ["T_DETALLE_ORDEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_EGRESO_DETALLE.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_EGRESO_DETALLE.USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    'T_ORDEN.CODIGO_INTERNO(CODIGO_ORDEN)',
                                                    'T_PROVEEDOR.NOMBRE(PROVEEDOR)',
                                                    'T_PRODUCTO.SKU',
                                                    'T_PRODUCTO.NOMBRE_PRODUCTO',
                                                    'T_EGRESO_DETALLE.PIEZAS_PAGADAS',
                                                    'T_EGRESO_DETALLE.COSTO_PIEZA',
                                                    "SUBTOTAL" => Medoo\Medoo::raw("T_EGRESO_DETALLE.PIEZAS_PAGADAS * T_EGRESO_DETALLE.COSTO_PIEZA"),
                                                    'T_EGRESO_DETALLE.FECHA_CREACION',
                                                    'T_EGRESO_DETALLE.FECHA_ACTUALIZACION',
                                                    'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                                    'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                                ],
                                                [
                                                    "T_EGRESO_DETALLE.ID_EGRESO" => $id_egreso,
                                                    "T_EGRESO_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                    "T_EGRESO_DETALLE.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($detalles_egreso)
        {
            $egreso["DETALLES"] = $detalles_egreso;
        }
        else
        {
            $egreso["DETALLES"] = [];
        }

        $archivos_egreso = $database->select("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS(T_ARCHIVOS)",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_ARCHIVOS.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_ARCHIVOS.USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    'T_ARCHIVOS.IDENTIFICADOR',
                                                    'T_ARCHIVOS.NOMBRE_REPOSITORIO',
                                                    'T_ARCHIVOS.FECHA_CREACION',
                                                    'T_ARCHIVOS.FECHA_ACTUALIZACION',
                                                    'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                                    'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                                ],
                                                [
                                                    "T_ARCHIVOS.ID_EGRESO" => $id_egreso,
                                                    "T_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA,
                                                    "T_ARCHIVOS.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($archivos_egreso)
        {
            $egreso["ARCHIVOS"] = $archivos_egreso;
        }
        else
        {
            $egreso["ARCHIVOS"] = [];
        }

        return true;
    }, true);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "data" => $egreso
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!", 
                        "message"=>"No se pudo obtener la información del egreso.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }
    //$response["query"] = $database->last();

    print_r(json_encode($response));

}, $entidad."_get_egreso_by_id");

// **********************************************************************************
// ************************************ CATEGORIAS INGRESOS Y EGRESOS **********************************
// **********************************************************************************

     // ==================== OBTENER CATEGORIAS =====================

     $router->map('GET', "$entidad/all_categorias/", function (){
        global $database, $INSTANCIA;

        //lectura de parametros por filtrado
        $busqueda = $_REQUEST["busqueda"];
        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];

        // lectura de paginación por limites de tablas
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];

         // Implementación de la condicion dinamica
         $where = [
            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO" => 0,
            "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.FECHA_CREACION" => "DESC"]
        ];

        if ($busqueda != 'null' && $busqueda != ''){
            $where["OR"] = [
                // La notación [~] indica una búsqueda que no distingue ni mayúsculas y minúsculas
                // realice una coincidencia parcial
                "NOMBRE_CATEGORIA[~]" => $busqueda,
                "TIPO[~]" => $busqueda
            ];
        }
        if($fecha_inicial != 'null' && $fecha_inicial != ''){
            $where["TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.FECHA_CREACION[>=]"] = $fecha_inicial." 00:00:00";
        }

        if($fecha_final != 'null' && $fecha_final != ''){
            $where["TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
        }

        if ($pagina != 'null' && $registros_pagina != '') {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_categorias = $database->select( "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*", $where);
        
        $total = count($lista_categorias);

        if ($database->error()[2]) {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if (!$mensaje_error) {
            $response["response"] = "success";
            $response["data"] = $lista_categorias;
            $response["total"] = $total;
        } 
        else {
            
            $response["response"] = "Ocurrio un error";
            $response["title"] = "!Error al encontrar las categorias¡";
            $response["message"] = ["No se pudieron encontrar las categorias: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
        }
            print_r(json_encode($response));

    }, $entidad . "_get_all_categorias");

    // ==================== INSERTAR CATEGORIAS =====================

    $router->map('POST', "$entidad/categoria/", function(){
        global $database, $INSTANCIA, $USUARIO;
    
        $categoria = file_get_contents('php://input');
        $categoria = json_decode($categoria, true);
    
        $codigo_error = "";
        $mensaje_error = "";
    
        $respuesta = $database->action(function($database) use ($categoria, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "NOMBRE_CATEGORIA" => $categoria["NOMBRE_CATEGORIA"],
                                                        "DESCRIPCION" => $categoria["DESCRIPCION"],
                                                        "TIPO" => $categoria["TIPO"],
                                                        "ORDEN" => $categoria["ORDEN"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                    ]
            );
    
            $error_info = $database->error();

            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
    
            return true;
        }, true);
        
        if($respuesta)
        {
            $response = ["response"=>"success", "title" => "Categoria creada correctamente!", 
                        "message"=>"¡Tu categoria fue creada exitosamente!"];
        }
        else
        {
            $response = ["response"=>"error", "title" => "¡No logramos crear la categoria!", 
                        "message"=>"Hubo un problema interno al intentar crear categoria.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    "<br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        }
        print_r(json_encode($response));
    
    }, $entidad."_insert_categoria");

    // ==================== UPDATE CATEGORIAS =====================

    $router->map('PUT', "$entidad/categoria/", function(){
        global $database, $INSTANCIA, $USUARIO;
    
        $categoria = file_get_contents('php://input');
        $categoria = json_decode($categoria, true);
    
        $codigo_error = "";
        $mensaje_error = "";
    
        if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", ["ID" => $categoria["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])))
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La cuenta con ID: " . $categoria["ID"] . " no existe o ha sido eliminada anteriormente.";
        }
        else
        {
            $respuesta = $database->action(function($database) use ($categoria, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
            {
                $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS",
                                                        [
                                                            "NOMBRE_CATEGORIA" => $categoria["NOMBRE_CATEGORIA"],
                                                            "DESCRIPCION" => $categoria["DESCRIPCION"],
                                                            "TIPO" => $categoria["TIPO"],
                                                            "ORDEN" => $categoria["ORDEN"],
                                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        ],
                                                        [
                                                            "ID" => $categoria["ID"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                );
    
                $error_info = $database->error();

                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                return true;
            }, true);
        }
    
        if($mensaje_error == "")
        {
            $response = ["response"=>"success", "title" => "Categoria  actualizada correctamente!", 
                        "message"=>"La categoria se actualizo correctamente"];
        }
        else
        {
            $response = ["response"=>"error", "title" => "¡No logramos actualizar la categoria!", 
                        "message"=>"Hubo un problema interno al intentar actualizar la categoria.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        }
    
        print_r(json_encode($response));
    
    }, $entidad."_update_categoria_by_id");
    
    // ==================== ELIMINAR LÓGICAMENTE CATEGORIA BY ID ===================

    $router->map('DELETE', "$entidad/categoria/", function(){
        global $database, $INSTANCIA, $USUARIO;
    
        $codigo_error = "";
        $mensaje_error = "";
    
        $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $categoria = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*", 
                                            [
                                                'ID' => $_REQUEST['ID'],
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($categoria["ELIMINABLE"] != 1)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se puede borrar esta categoría";
                return false;
            }
            
            $resultado = $database -> update( "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS",
                                                [
                                                    "ARCHIVADO" => "1"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
            );
    
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
    
            return true;
        }, true, $codigo_error, $mensaje_error, $INSTANCIA);
        
    
        if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
        {
            $response = ["response"=>"success", "title" => "Categoria eliminada correctamente!", 
                        "message"=>"La categoria fue eliminada con éxito.", "ID" => $_REQUEST['ID']];
            print_r(json_encode($response));
        }
        else
        {
            $response = ["response"=>"error", "title" => "¡No logramos eliminar la categoria!", 
                        "message"=>"Hubo un problema interno al intentar eliminar la categoria.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
            print_r(json_encode($response));
        }
    
    }, $entidad."_delete_categoria_by_id");

    // ==================== OBTENER CATEGORIAS DE EGRESOS E INGRESOS =====================

    $router->map('GET', "$entidad/all_categorias_egresos_ingresos/", function (){
        global $database, $INSTANCIA;

        $categoria_egresos_ingresos = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", 
                                                            [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN"
                                                            ],
                                                            [
                                                                "ARCHIVADO" => 0,
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA" => "ASC"]
                                                            ]
        );
        $total = count($categoria_egresos_ingresos);

        if ($database->error()[2]) {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if (!$mensaje_error) {
            $response["response"] = "success";
            $response["data"] = $categoria_egresos_ingresos;
            $response["total"] = $total;
        } 
        else {
            
            $response["response"] = "Ocurrio un error";
            $response["title"] = "¡Error al encontrar las categorias!";
            $response["message"] = ["No se pudieron encontrar las categorias: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
        }
        print_r(json_encode($response));

    }, $entidad . "_get_all_categorias_egresos");

    // ================ GET ALL MOVIMIENTOS INGRESOS-EGRESOS================= 
    $router->map( 'GET', "$entidad/all_movimientos_ingresos_egresos/" , function(){
	    global $database, $INSTANCIA, $USUARIO;

        //Lectura de parámetros de filtrado
        $busqueda = $_REQUEST["busqueda"];
        $tipo_movimiento = $_REQUEST["tipo_movimiento"];
        $proveedor = $_REQUEST["proveedor"];
        $cliente = $_REQUEST["cliente"];
        $tipo_pago = $_REQUEST["tipo_pago"];
        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];

        //Lectura de parámetros de límites de paginación (tablas)
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];

        //Implementación dinámica de condiciones de la consulta
        $where = [
            "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ARCHIVADO" => "0",
            "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_MOVIMIENTO" => "DESC"]
        ];

        if ($tipo_movimiento == "INGRESOS") {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_INGRESO[!]="] = NULL;
        } elseif ($tipo_movimiento == "EGRESOS")
        {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_EGRESO[!]="] = NULL;
        }
        
        $error_info = $database->error();

        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!empty($tipo_pago)) {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.TIPO_PAGO"] = $tipo_pago;
        }

        if ($proveedor != 'null' && $proveedor != '') {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_PROVEEDOR"] = $proveedor;
        }

        if ($cliente != 'null' && $cliente != '') {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_CLIENTE"] = $cliente;
        }

        if ($fecha_inicial != 'null' && $fecha_inicial != "") {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_MOVIMIENTO[>=]"] = $fecha_inicial." 00:00:00";
        }
        if ($fecha_final != 'null' && $fecha_final != "") {
            $where["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
        }
        if ($pagina != 'null' && $registros_pagina != 'null') {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        if ($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] = [
                "DESCRIPCION[~]" => $busqueda,
                "COMENTARIOS[~]" => $busqueda,
                "RESUMEN[~]" => $busqueda,
                "REFERENCIAS[~]" => $busqueda,
                "ID_INGRESO" => $busqueda,
                "ID_EGRESO" => $busqueda
            ];
        }

        $lista_bitacora = $database->select( "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                                [
                                                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_CLIENTE" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_PROVEEDOR" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.USUARIO_ACTUALIZACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.USUARIO_MOVIMIENTO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_INGRESO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.ID_EGRESO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.DESCRIPCION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO_ANTERIOR",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.MONTO_NUEVO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.TIPO_PAGO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.REFERENCIAS",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.COMENTARIOS",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.RESUMEN",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_MOVIMIENTO",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_CREACION",
                                                    "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_CREACION)",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_ACTUALIZACION)",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_MOVIMIENTO)"
                                                ],
                                                $where
        );

        $num_movimientos = count($lista_bitacora);

        if ($database->error()[2]) {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = $lista_bitacora;
            $response["total_movimientos"] = $num_movimientos;
        }
        else
        {
            $response["response"] = "Ocurrio un error";
            $response["title"] = ["¡Error al encontrar los movimientos en la bitácora!"];
            $response["message"] = ["No se pudieron encontrar los movimientos de ingresos o egresos en la bitácora: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
        }

        print_r(json_encode($response));

    }, $entidad."_get_all_movimientos_ingresos_egresos");

    // ==================== GET REPORTE GENERAL POR CATEGORIAS EXCEL =====================

    $router->map('GET', "$entidad/estado_resultados/reporte_categorias/excel/", function() {
        global $database, $INSTANCIA, $USUARIO;
    
        $codigo_error = "";
        $mensaje_error = "";
        $resultado = [];
        $fecha_inicial = "";
        $fecha_final = "";
    
        // Obtener y validar las fechas de inicio y fin
        $fecha_inicio = isset($_REQUEST["fecha_inicio"]) ? $_REQUEST["fecha_inicio"] : "";
        $fecha_fin = isset($_REQUEST["fecha_fin"]) ? $_REQUEST["fecha_fin"] : "";
    
        // Validar y ajustar el formato de las fechas si es necesario
        $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
        $fecha_fin = date('Y-m-d', strtotime($fecha_fin));
    
        // Verificar que las fechas sean válidas y que fecha_fin no sea anterior a fecha_inicio
        if ($fecha_inicio === false || $fecha_fin === false) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Las fechas proporcionadas no son válidas.";
        } 
        elseif ($fecha_inicio > $fecha_fin) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La fecha de inicio no puede ser posterior a la fecha de fin.";
        } 
        else 
        {
            $transaccion = ["INGRESO", "EGRESO"];
    
            $orden_categorias = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                    [
                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                    ],
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_ORDEN_CATEGORIAS_EDO_RESULTADOS",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                    ]
            );

            if(!$orden_categorias)
                $orden_categorias = "'GENERAL'";
            
            for ($i = 0; $i < sizeof($transaccion); $i++) 
            {
                $informacion = $database->query("   SELECT
                                                        CATEGORIA_PRIMARIA,
                                                        CATEGORIA_SECUNDARIA,
                                                        SUM(MONTO) AS MONTO_TOTAL
                                                    FROM
                                                    (
                                                        SELECT
                                                        TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID,
                                                        TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.MONTO,
                                                        COALESCE((
                                                            SELECT
                                                            TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA

                                                            FROM TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S
                                                            INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS 
                                                            ON TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_CATEGORIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0

                                                            WHERE
                                                            TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_".$transaccion[$i]." = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN = 1
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO = '".$transaccion[$i]."'

                                                            ORDER BY TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.FECHA_ACTUALIZACION DESC
                                                            LIMIT 1
                                                        ), 'SIN CATEGORIA') AS CATEGORIA_PRIMARIA,

                                                        COALESCE((
                                                            SELECT
                                                            TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA

                                                            FROM TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S
                                                            INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS 
                                                            ON TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_CATEGORIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0

                                                            WHERE
                                                            TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_".$transaccion[$i]." = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN = 2
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO = '".$transaccion[$i]."'

                                                            ORDER BY TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.FECHA_ACTUALIZACION DESC
                                                            LIMIT 1
                                                        ), 'SIN CATEGORIA') AS CATEGORIA_SECUNDARIA

                                                        FROM TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S

                                                        WHERE 
                                                        TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA = $INSTANCIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.FECHA_MOVIMIENTO >= '$fecha_inicio 00:00:00'
                                                        AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.FECHA_MOVIMIENTO <= '$fecha_fin 23:59:59'

                                                    ) AS ".$transaccion[$i]."S_CATEGORIAS

                                                    GROUP BY 
                                                    CATEGORIA_PRIMARIA, CATEGORIA_SECUNDARIA

                                                    ORDER BY 
                                                        FIELD(CATEGORIA_PRIMARIA, ".$orden_categorias."),
                                                        CATEGORIA_PRIMARIA ASC, CATEGORIA_SECUNDARIA ASC
                                                    ;
                ")->fetchAll(PDO::FETCH_ASSOC);
    
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                }
                array_push($resultado, $informacion);
            }
    
            array_push($resultado, $fecha_inicio);
            array_push($resultado, $fecha_fin);
    
            if (empty($resultado[0]) && empty($resultado[1])) 
            {
                $codigo_error = "INT-003";
                $mensaje_error = "No hay registros para las fechas seleccionadas.";
            }
        }
    
        if ($mensaje_error == "") 
        {
            $response = [
                "response" => "success",
                "title" => "¡Reporte generado correctamente!",
                "message" => "En pronto empezará la descarga.",
                "data" => $resultado,
                "fecha_inicial" => $fecha_inicio,
                "fecha_final" => $fecha_fin
            ];
        } 
        else 
        {
            $response = [
                "response" => "error",
                "title" => "¡No se logró generar el reporte!",
                "message" => "Hubo un problema interno al intentar generar el reporte.<br> Código de error: <strong>".$codigo_error.
                    "</strong> <br>Mensaje: ".$mensaje_error." <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
            ];
        }
    
        print_r(json_encode($response));
    }, $entidad."_get_estado_resultados_reporte_categorias_excel");    

// ==================== GET REPORTE GENERAL POR CATEGORIAS PDF
$router->map('GET', "$entidad/estado_resultados/reporte_categorias/pdf/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $resultado = [];
    $fecha_inicial = "";
    $fecha_final = "";

    // Obtener y validar las fechas de inicio y fin
    $fecha_inicio = isset($_REQUEST["fecha_inicio"]) ? $_REQUEST["fecha_inicio"] : "";
    $fecha_fin = isset($_REQUEST["fecha_fin"]) ? $_REQUEST["fecha_fin"] : "";

    // Validar y ajustar el formato de las fechas si es necesario
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio));
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    // Verificar que las fechas sean válidas y que fecha_fin no sea anterior a fecha_inicio
    if ($fecha_inicio === false || $fecha_fin === false) 
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Las fechas proporcionadas no son válidas.";
    } 
    elseif ($fecha_inicio > $fecha_fin) 
    {
        $codigo_error = "INT-002";
        $mensaje_error = "La fecha de inicio no puede ser posterior a la fecha de fin.";
    } 
    else 
    {
        $transaccion = ["INGRESO", "EGRESO"];
        
        $orden_categorias = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                ],
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                [
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_ORDEN_CATEGORIAS_EDO_RESULTADOS",
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                ]
        );

        if(!$orden_categorias)
            $orden_categorias = "'GENERAL'";
            
        for ($i = 0; $i < sizeof($transaccion); $i++) 
        {
            $informacion = $database->query("   SELECT
                                                    CATEGORIA_PRIMARIA,
                                                    CATEGORIA_SECUNDARIA,
                                                    SUM(MONTO) AS MONTO_TOTAL
                                                FROM
                                                (
                                                    SELECT
                                                    TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID,
                                                    TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.MONTO,
                                                    COALESCE((
                                                        SELECT
                                                        TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA

                                                        FROM TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S
                                                        INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS 
                                                        ON TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_CATEGORIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0

                                                        WHERE
                                                        TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_".$transaccion[$i]." = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN = 1
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO = '".$transaccion[$i]."'

                                                        ORDER BY TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.FECHA_ACTUALIZACION DESC
                                                        LIMIT 1
                                                    ), 'SIN CATEGORIA') AS CATEGORIA_PRIMARIA,

                                                    COALESCE((
                                                        SELECT
                                                        TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.NOMBRE_CATEGORIA

                                                        FROM TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S
                                                        INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS 
                                                        ON TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_CATEGORIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0

                                                        WHERE
                                                        TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_".$transaccion[$i]." = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN = 2
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.TIPO = '".$transaccion[$i]."'

                                                        ORDER BY TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_".$transaccion[$i]."S.FECHA_ACTUALIZACION DESC
                                                        LIMIT 1
                                                    ), 'SIN CATEGORIA') AS CATEGORIA_SECUNDARIA

                                                    FROM TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S

                                                    WHERE 
                                                    TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ID_INSTANCIA = $INSTANCIA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.FECHA_MOVIMIENTO >= '$fecha_inicio 00:00:00'
                                                    AND TBL_KUBOTIX_CONTABILIDAD_".$transaccion[$i]."S.FECHA_MOVIMIENTO <= '$fecha_fin 23:59:59'

                                                ) AS ".$transaccion[$i]."S_CATEGORIAS

                                                GROUP BY 
                                                CATEGORIA_PRIMARIA, CATEGORIA_SECUNDARIA

                                                ORDER BY 
                                                    FIELD(CATEGORIA_PRIMARIA, ".$orden_categorias."),
                                                    CATEGORIA_PRIMARIA ASC, CATEGORIA_SECUNDARIA ASC
                                                ;


            ")->fetchAll(PDO::FETCH_ASSOC);

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $ingresos_egresos_agrupados = [];

            // Recorrer los elementos y agruparlos por categoría primaria
            foreach ($informacion as $element) 
            {
                $categoria_primaria = $element['CATEGORIA_PRIMARIA'];
                // Si la categoría primaria no existe en el array agrupado, la inicializamos
                if (!array_key_exists($categoria_primaria, $ingresos_egresos_agrupados)) 
                {
                    $ingresos_egresos_agrupados[$categoria_primaria] = [];
                }
                // Agregar el elemento al grupo correspondiente
                $ingresos_egresos_agrupados[$categoria_primaria][] = $element;
            }

            $resultado[$transaccion[$i]] = $ingresos_egresos_agrupados;
        }
    }

    if ($mensaje_error == "") 
    {
        $response = [
            "response" => "success",
            "title" => "¡Reporte generado correctamente!",
            "message" => "En pronto empezará la descarga.",
            "data" => $resultado,
            "fecha_inicial" => $fecha_inicio,
            "fecha_final" => $fecha_fin
        ];
    } 
    else 
    {
        $response = [
            "response" => "error",
            "title" => "¡No se logró generar el reporte!",
            "message" => "Hubo un problema interno al intentar generar el reporte.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_get_estado_resultados_reporte_categorias_pdf");



// ============================== CARGA MASIVA DE INGRESOS DESDE EXCEL ================================ 

$router->map( 'POST', "$entidad/ingresos/carga_masiva/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    $response = array();

    // Obtener los datos de los ingresos desde la solicitud POST
    $ingresos_registro = $data["INGRESOS_REGISTRO"];
    $codigo_error = "";
    $mensaje_error = "";
    
    // Transacción
    $respuesta = $database->action(function($database) use (&$INSTANCIA, $ingresos_registro, &$codigo_error, &$mensaje_error, $USUARIO)
    {
        if(!$ingresos_registro)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se proporcionaron ingresos para cargar.";
            return false;
        }
         //Permiso de categorizar movimientos:
        $CNT_GRL_PERMISO_MOV_HISTORICOS = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                            [
                                                                "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_MOV_HISTORICOS"
                                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            }


        foreach ($ingresos_registro as $ingreso)
        {
            if(floatval($ingreso["MONTO"]) <= 0)
            {
                $codigo_error = "INT-002";
                $mensaje_error = "El monto del ingreso con referencia ".$ingreso["REFERENCIA"]." no puede ser menor o igual a cero.";
                return false;
            }
            if(!$ingreso["DESCRIPCION"])
            {
                $codigo_error = "INT-003";
                $mensaje_error = "No se proporcionó una descripción para el ingreso con referencia ".$ingreso["REFERENCIA"];
                return false;
            }
            if(!$ingreso["FORMA"])
            {
                $codigo_error = "INT-004";
                $mensaje_error = "No se proporcionó una forma de pago para el ingreso con referencia ".$ingreso["REFERENCIA"];
                return false;
            }
            if(!$ingreso["REFERENCIA"])
            {
                $codigo_error = "INT-005";
                $mensaje_error = "Algunos ingresos no tienen referencia.";
                return false;
            }
            $id_ingreso = "";
            if($CNT_GRL_PERMISO_MOV_HISTORICOS["VALOR"] == "true")
            {
                if(!$ingreso["FECHA"])
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "No se proporcionó una fecha para el ingreso con referencia ".$ingreso["REFERENCIA"];
                    return false;
                }
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "MONTO" => $ingreso["MONTO"],
                                        "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                        "FORMA" => $ingreso["FORMA"],
                                        "REFERENCIA" => $ingreso["REFERENCIA"],
                                        "FECHA_MOVIMIENTO" => $ingreso["FECHA"],
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_ingreso = $database->id();
            }
            else
            {
                if($ingreso["FECHA"])
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "No se tienen permisos para guardar fechas históricas";
                    return false;
                }
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "MONTO" => $ingreso["MONTO"],
                                        "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                        "FORMA" => $ingreso["FORMA"],
                                        "REFERENCIA" => $ingreso["REFERENCIA"],
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_ingreso = $database->id();
            }

            

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if(!$ingreso["CATEGORIA_PRIMARIA"] || !$ingreso["CATEGORIA_SECUNDARIA"] || !$ingreso["ID_CATEGORIA_PRIMARIA"] || !$ingreso["ID_CATEGORIA_SECUNDARIA"])
                {
                    $codigo_error = "INT-008";
                    $mensaje_error = "No se proporcionaron categorías para el ingreso con referencia ".$ingreso["REFERENCIA"];
                    return false;
                }

                $categoria_primaria = $database->has("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", 
                                                    [
                                                        "ID" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                        "TIPO" => "INGRESO",
                                                        "ORDEN" => "1",
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $categoria_secundaria = $database->has("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", 
                                                    [
                                                        "ID" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                        "TIPO" => "INGRESO",
                                                        "ORDEN" => "2",
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if(!$categoria_primaria || !$categoria_secundaria)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error = "Las categorías proporcionadas no existen en la tabla de catálogo o no cumplen con los criterios de validación.";
                    return false;
                }

                $database->insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                        "ID_INGRESO" => $id_ingreso,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $database->insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                        "ID_INGRESO" => $id_ingreso,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else
            {
                $categoria_primaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", 
                                                    [
                                                        "ID",
                                                        "NOMBRE_CATEGORIA"
                                                    ],
                                                    [
                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                        "TIPO" => "INGRESO",
                                                        "ORDEN" => "1",
                                                        "ELIMINABLE" => "0",
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $categoria_secundaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", 
                                                    [
                                                        "ID",
                                                        "NOMBRE_CATEGORIA"
                                                    ],
                                                    [
                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                        "TIPO" => "INGRESO",
                                                        "ORDEN" => "2",
                                                        "ELIMINABLE" => "0",
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_primaria || !$categoria_secundaria)
                {
                    $codigo_error = "INT-010";
                    $mensaje_error = "No tienes los permisos para categorizar ingresos.";
                    return false;
                }

                $database->insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => $categoria_primaria["ID"],
                                        "ID_INGRESO" => $id_ingreso,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $database->insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => $categoria_secundaria["ID"],
                                        "ID_INGRESO" => $id_ingreso,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Carga masiva de ingresos exitosa!";
        $response["message"] = "Se han cargado los ingresos exitosamente.";
        
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos crear la carga masiva de ingresos!";
        $response["message"] = "Hubo un problema interno al intentar crear guardar los ingresos nuevos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br> Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la transacción nuevamente.</strong>";
    }
    print_r(json_encode($response));

}, $entidad."_ingresos_carga_masiva");

    // ================ GET ALL categorias de ingresos por nombre categoria =====================
    $router->map( 'GET', "$entidad/ingresos/categoria/nombre_categoria/" , function(){
        global $database, $INSTANCIA, $USUARIO;

        $orden = $_REQUEST["ORDEN"];
        $nombre_categoria = $_REQUEST["NOMBRE_CATEGORIA"];
        $tipo = $_REQUEST["TIPO"];

        $mensaje_error = null;
        $codigo_error = null;

        $respuesta = $database->action(function($database) use( $INSTANCIA, $USUARIO, $orden,$nombre_categoria, &$categoria, &$codigo_error, &$mensaje_error, $tipo)
        {
            if($nombre_categoria == "" || $orden == "" || $tipo == "" )
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se han recibido datos en el servidor.<br> Verifique los datos enviados. <br>";
                return false;
            }

            $categoria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "NOMBRE_CATEGORIA" => $nombre_categoria,
                                            "ORDEN" => $orden,
                                            "TIPO" => $tipo
                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$categoria)
            {
                $codigo_error = "INT-002";
                $mensaje_error = "No se encontró la categoría con el nombre proporcionado.";
                return false;
            }

            return true;
        }, true);

        if($respuesta)
        {
            $response["response"] = "success";
            $response["data"] = $categoria;
        }
        else
        {
            $response["response"] = "error";
            $response["title"] = "¡Error al encontrar la categoría!";
            $response["message"] ="No se pudo encontrar la categoría: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
        }
        

        print_r(json_encode($response));

    }, $entidad."_get_categoria_by_nombre");

    //UPDATE INGRESO CUENTA POR COBRAR BY ID
$router->map( 'PUT', "$entidad/ingresos_cuenta_x_cobrar/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $cat_primaria_actualizada = true;
        $cat_secundaria_actualizada = true;
        $info_ingreso = $database ->get("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                        "*", 
                                        [
                                            "ID" => $ingreso["ID"],
                                            "ID_CUENTA_POR_COBRAR[!]" => null,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$info_ingreso)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontró el ingreso";
            return false;
        }

        //Permiso de categorizar movimientos:
        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
        {
            if($ingreso["ID_CATEGORIA_PRIMARIA"] != null && $ingreso["ID_CATEGORIA_PRIMARIA"] != "")
            {
                //validar si ya existe la categorizacion
                $categoria_primaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_CATEGORIA"
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO" => $ingreso["ID"],
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 1
                                                        ]
                                                        
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if($categoria_primaria)
                {
                    if($categoria_primaria["ID_CATEGORIA"] == $ingreso["ID_CATEGORIA_PRIMARIA"])
                    {
                        $cat_primaria_actualizada = false;
                    }
                    else
                    {
                        $resultado = $database -> update("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_primaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0,
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                else
                {
                    $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_PRIMARIA"],
                                                            "ID_INGRESO" => $ingreso["ID"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            

                                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
            }
            else
            {
                $codigo_error = "INT-003";
                $mensaje_error = "No se agregó una categoría primaria.";
                return false;
            }
            if($ingreso["ID_CATEGORIA_SECUNDARIA"] != null && $ingreso["ID_CATEGORIA_SECUNDARIA"] != "")
            {
                //validar si ya existe la categorizacion
                $categoria_secundaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_CATEGORIA"
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ID_INGRESO" => $ingreso["ID"],
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS.ARCHIVADO" => 0,
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 2
                                                        ]
                                                        
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if($categoria_secundaria)
                {
                    if($categoria_secundaria["ID_CATEGORIA"] == $ingreso["ID_CATEGORIA_SECUNDARIA"])
                    {
                        $cat_secundaria_actualizada = false;
                    }
                    else
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_secundaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0,
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" => $ingreso["ID_CATEGORIA_SECUNDARIA"],
                                                            "ID_INGRESO" => $ingreso["ID"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            

                                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
            }
            else
            {
                $codigo_error = "INT-004";
                $mensaje_error = "No se agregó una categoría secundaria.";
                return false;
            }
        }
        else
        {
            $codigo_error = "INT-003";
            $mensaje_error = "No tienes los permisos para categorizar ingresos.";
            return false;
        }

        //NOTA: En caso de modificar algo del servicio, debe consultarse con el líder como ajustar el resumen de la bitácora
        if($cat_primaria_actualizada || $cat_secundaria_actualizada)
        {
            $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_INGRESO" => $info_ingreso["ID"],
                                    "DESCRIPCION" => $info_ingreso["DESCRIPCION"],
                                    "MONTO_ANTERIOR" => $info_ingreso["MONTO"],
                                    "MONTO_NUEVO" => $info_ingreso["MONTO"],
                                    "TIPO_PAGO" => $info_ingreso["FORMA"],
                                    "REFERENCIAS" => $info_ingreso["REFERENCIA"],
                                    "RESUMEN" => "Actualización de categorías del ingreso: ".$info_ingreso["ID"],
                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        return true;
    }, true);

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response["response"] = "success";
        $response["title"] = "¡Ingreso actualizado correctamente!";
        $response["message"] = "El ingreso se actualizó correctamente.";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos actualizar el ingreso!";
        $response["message"] = "Hubo un problema interno al intentar actualizar el ingreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }

    print_r(json_encode($response));
}, $entidad."_update_ingreso_cuenta_x_cobrar");

//UPDATE INGRESO CUENTA POR PAGAR BY ID
$router->map( 'PUT', "$entidad/ingresos_cuenta_x_pagar/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $egreso = file_get_contents('php://input');
    $egreso = json_decode($egreso, true);

    $respuesta = $database->action(function($database) use ($egreso, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $cat_primaria_actualizada = true;
        $cat_secundaria_actualizada = true;
        $info_egreso = $database ->get("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                        "*", 
                                        [
                                            "ID" => $egreso["ID"],
                                            "ID_CUENTA_POR_PAGAR[!]" => null,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$info_egreso)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontró el egreso";
            return false;
        }
        //Permiso de categorizar movimientos:
        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
        {
            if($egreso["ID_CATEGORIA_PRIMARIA"] != null && $egreso["ID_CATEGORIA_PRIMARIA"] != "")
            {
                //validar si ya existe la categorizacion
                $categoria_primaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_CATEGORIA"
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO" => $egreso["ID"],
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0,
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 1
                                                        ]
                                                        
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if($categoria_primaria)
                {
                    if($categoria_primaria["ID_CATEGORIA"] == $egreso["ID_CATEGORIA_PRIMARIA"])
                    {
                        $cat_primaria_actualizada = false;
                    }
                    else
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_PRIMARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_primaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0,
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" => $egreso["ID_CATEGORIA_PRIMARIA"],
                                                            "ID_EGRESO" => $egreso["ID"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            

                                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
            }
            else
            {
                $codigo_error = "INT-003";
                $mensaje_error = "No tienes se agregó una categoría primaria.";
                return false;
            }
            if($egreso["ID_CATEGORIA_SECUNDARIA"] != null && $egreso["ID_CATEGORIA_SECUNDARIA"] != "")
            {
                //validar si ya existe la categorizacion
                $categoria_secundaria = $database->get("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS" => ["ID_CATEGORIA" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_CATEGORIA"
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ID_EGRESO" => $egreso["ID"],
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS.ARCHIVADO" => 0,
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS.ORDEN" => 2
                                                        ]
                                                        
                );
                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if($categoria_secundaria)
                {
                    if($categoria_secundaria["ID_CATEGORIA"] == $egreso["ID_CATEGORIA_SECUNDARIA"])
                    {
                        $cat_secundaria_actualizada = false;
                    }
                    else
                    {
                        $resultado = $database -> update(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                            [
                                                                "ID_CATEGORIA" => $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $categoria_secundaria["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }
                else
                {
                    $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CATEGORIA" => $egreso["ID_CATEGORIA_SECUNDARIA"],
                                                            "ID_EGRESO" => $egreso["ID"],
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            

                                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
            }
            else
            {
                $codigo_error = "INT-004";
                $mensaje_error = "No se agregó una categoría secundaria.";
                return false;
            }
        }
        else
        {
            $codigo_error = "INT-003";
            $mensaje_error = "No tienes los permisos para categorizar ingresos.";
            return false;
        }

        //NOTA: En caso de modificar algo del servicio, debe consultarse como ajustar el resume de la bitácora
        if($cat_primaria_actualizada || $cat_secundaria_actualizada)
        {
            $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_EGRESO" => $info_egreso["ID"],
                                    "DESCRIPCION" => $info_egreso["DESCRIPCION"],
                                    "MONTO_ANTERIOR" => $info_egreso["MONTO"],
                                    "MONTO_NUEVO" => $info_egreso["MONTO"],
                                    "TIPO_PAGO" => $info_egreso["FORMA"],
                                    "REFERENCIAS" => $info_egreso["REFERENCIA"],
                                    "RESUMEN" => " Actualización de categorías del egreso: ".$info_egreso["ID"],
                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        return true;
    }, true);

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response["response"] = "success";
        $response["title"] = "¡Ingreso actualizado correctamente!";
        $response["message"] = "El egreso se actualizó correctamente.";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos actualizar el egreso!";
        $response["message"] = "Hubo un problema interno al intentar actualizar el egreso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }

    print_r(json_encode($response));
}, $entidad."_update_ingreso_cuenta_x_pagar");

// ******************************************************************************************
// *********************************** COBRO MASIVO *****************************************
// ******************************************************************************************

//UPDATE STATUS CUENTA POR COBRAR (uso especifico para agregar items al corte)
$router->map('PUT', "$entidad/status_cuenta/", function(){
    global $database, $INSTANCIA;

    $cuenta = file_get_contents('php://input');
    $cuenta = json_decode($cuenta, true);

    $codigo_error = "";
    $mensaje_error = "";
    $respuesta = $database->action(function($database) use ($cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        if (!($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["ID" => $cuenta["ID_CUENTA_POR_COBRAR"], "ARCHIVADO" => "0", "ID_INSTANCIA" => $INSTANCIA])))
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La cuenta con ID: " . $cuenta["ID_CUENTA_POR_COBRAR"] . " no existe o ha sido eliminada anteriormente.";
            return false;
        }
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        //ACTUALIZAR EN BD
        $resultado_cuenta = $database -> update(
                                        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                        [
                                            "STATUS" => $cuenta["STATUS"]
                                        ],
                                        [
                                            "ID" => $cuenta["ID_CUENTA_POR_COBRAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);
        

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response["response"] = "success";
        $response["title"] = "¡Cuenta actualizada correctamente!";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos actualizar la cuenta!";
        $response["message"] = "Hubo un problema interno al intentar actualizar la cuenta.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_actualizar_status_by_id_cuenta");

//GET DETALLES DE COBRO MASIVO POR ID
$router->map('GET', "$entidad/cobro_masivo/detalle/", function(){
    global $database, $INSTANCIA;

    $id_cobro = $_REQUEST['cobro'];

    $mensaje_error = "";
    $codigo_error = "";
    $detalles_cobro_masivo = [];
    $detalles_items_cobro_masivo = [];
    $detalles_ingresos_cobro_masivo = [];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$detalles_cobro_masivo, &$detalles_items_cobro_masivo, &$detalles_ingresos_cobro_masivo, $id_cobro, $INSTANCIA ) 
    {
        if (!($database->has(
                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL", 
                            [
                                "ID" => $id_cobro,
                                "ARCHIVADO" => "0",
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        )))
        {
            $codigo_error = "INT-001 ";
            $mensaje_error = "El Corte Global con ID: " . $id_cobro . " no existe o ha sido eliminada anteriormente.";
            return false;
        }
        else
        {
            $detalles_cobro_masivo = $database->select(
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
                                            [
                                                "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE" => "ID"],
                                                "[><]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_USUARIO" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE(VENDEDOR)",
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.MONTO_TOTAL",
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FORMA_DE_PAGO",
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FECHA_CREACION",
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.DESCRIPCION",
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => $id_cobro,
                                                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => "DESC"]
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $detalles_items_cobro_masivo = $database->select(
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                            [
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                                                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA" => "ID"],
                                                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID(ID_INGRESO)",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA",
                                                "TOTAL_PRODUCTO" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $id_cobro,
                                                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "DESC"] 
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $detalles_ingresos_cobro_masivo = $database->select(
                                            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                            [
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                                                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID(ID_INGRESO)",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.MONTO(MONTO_INGRESO)",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FORMA",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.FECHA_CREACION",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.DESCRIPCION",
                                                "CODIGO_INTERNO" => Medoo\Medoo::raw("MAX(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO)"),
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $id_cobro,
                                                "GROUP" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID"],
                                                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "DESC"],
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos con exito!";
        $response["data"] = [
                                "detalles_cobro_masivo" => $detalles_cobro_masivo,
                                "detalles_items" => $detalles_items_cobro_masivo,
                                "detalles_ingresos" => $detalles_ingresos_cobro_masivo
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al encontrar datos";
        $response["message"] = "Hubo un problema interno al intentar encontrar los detalles del cobro masivo.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_detalles_cobro_masivo");

//GET DETALLES DE PAGO MASIVO POR ID
$router->map('GET', "$entidad/pago_masivo/detalle/", function(){
    global $database, $INSTANCIA;

    $id_pago = $_REQUEST['pago'];

    $mensaje_error = "";
    $codigo_error = "";
    $detalles_pago_masivo = [];
    $detalles_items_pago_masivo = [];
    $detalles_egresos_pago_masivo = [];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$detalles_pago_masivo, &$detalles_items_pago_masivo, &$detalles_egresos_pago_masivo, $id_pago, $INSTANCIA ) 
    {
        if(!($database->has("TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL",
                            [
                                "ID" => $id_pago,
                                "ARCHIVADO" => "0",
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        )))
        {
            $codigo_error = "INT-012";
            $mensaje_error = "El Pago Global con ID: " . $id_pago . " no existe o ha sido eliminado.";
            return false;
        }
        else
        {
            $detalles_pago_masivo = $database->select("TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL",
                                                        [
                                                            "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_PROVEEDOR" => "ID"],
                                                            "[><]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_USUARIO" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID",
                                                            "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO)",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.MONTO_TOTAL",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.FORMA_DE_PAGO",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.FECHA_CREACION",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.DESCRIPCION",
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ARCHIVADO" => "0",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID" => $id_pago,
                                                            "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID" => "DESC"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $detalles_items_pago_masivo = $database->select("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID" => "ID_EGRESO"],
                                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_ORDEN_ENTRADA" => "ID"],
                                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA" => "ID"],
                                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID(ID_EGRESO)",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA",
                                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO",
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.COSTO_PIEZA",
                                                            "TOTAL_PRODUCTO" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS * TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.COSTO_PIEZA"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => "0",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CORTE_GLOBAL" => $id_pago,
                                                            "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID" => "DESC"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $detalles_egresos_pago_masivo = $database->select("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                                        [
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID" => "ID_EGRESO"],
                                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_ORDEN_ENTRADA" => "ID"]
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID(ID_EGRESO)",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.MONTO(MONTO_EGRESO)",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FORMA",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.FECHA_CREACION",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.DESCRIPCION",
                                                            "CODIGO_INTERNO" => Medoo\Medoo::raw("MAX(TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO)"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ARCHIVADO" => "0",
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID_CORTE_GLOBAL" => $id_pago,
                                                            "GROUP" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID"],
                                                            "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_EGRESOS.ID" => "DESC"],
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos con éxito!";
        $response["data"] = [
                                "detalles_pago_masivo" => $detalles_pago_masivo,
                                "detalles_items" => $detalles_items_pago_masivo,
                                "detalles_egresos" => $detalles_egresos_pago_masivo
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al encontrar datos";
        $response["message"] = "Hubo un problema interno al intentar encontrar los detalles del pago masivo.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_detalles_pago_masivo");

///GET ALL COBROS MASIVOS
$router->map('GET', "$entidad/cobros_masivos/", function(){
    global  $database, $INSTANCIA;
    //filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $cliente = $_REQUEST["cliente"];
    //paginacion
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    //variables
    $mensaje_error = "";
    $codigo_error = "";
    $lista_cobros = [];
    $total = null;
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ARCHIVADO" => 0,
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => "DESC"]
    ];

    if ($pagina != 'null' && $registros_pagina != 'null' ) 
    {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    if($fecha_inicial != 'null' && $fecha_inicial != '')
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FECHA_CREACION[>=]"] = $fecha_inicial." 00:00:00";
    }

    if($fecha_final != 'null' && $fecha_final != '')
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }

    if ($cliente != 'null' && $cliente != '') 
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE"] = $cliente;
    }

    $respuesta = $database->action(function($database) use (&$lista_cobros, &$total, &$codigo_error, &$mensaje_error, $where)
    {

        $lista_cobros = $database->select(
            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
            [
                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_FACTURA" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => "ID_COBRO_MASIVO"]
            ],  
            [
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.MONTO_TOTAL",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FECHA_CREACION",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID (ID_CLIENTE)",
                "TBL_KUBOTIX_FACTURACION_FACTURA.ID (ID_FACTURA)"
            ],
            $where
        );
        $total = count($lista_cobros);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos con exito!";
        $response["data"] = $lista_cobros;
        $response["total"] = $total;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al encontrar datos";
        $response["message"] = "Hubo un problema interno al intentar encontrar los cobros masivos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_get_cobros_masivos");

///GET ALL PAGOS MASIVOS
$router->map('GET', "$entidad/pagos_masivos/", function(){
    global  $database, $INSTANCIA;

    // Filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $proveedor = $_REQUEST["proveedor"];

    // Paginación
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    // Variables
    $mensaje_error = "";
    $codigo_error = "";
    $lista_pagos = [];
    $total = null;
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ARCHIVADO" => 0,
        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID" => "DESC"]
    ];


    if($fecha_inicial != 'null' && $fecha_inicial != '')
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.FECHA_CREACION[>=]"] = $fecha_inicial." 00:00:00";
    }

    if($fecha_final != 'null' && $fecha_final != '')
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }

    if($proveedor != 'null' && $proveedor != '')
    {
        $where["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_PROVEEDOR"] = $proveedor;
    }

    if($pagina != 'null' && $registros_pagina != 'null' )
    {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database) use (&$lista_pagos, &$total, &$codigo_error, &$mensaje_error, $where)
    {

        $lista_pagos = $database->select("TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL",
                                    [
                                        "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID_PROVEEDOR" => "ID"],
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.ID",
                                        "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.MONTO_TOTAL",
                                        "TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL.FECHA_CREACION",
                                        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE"
                                    ],
                                    $where
        );

        
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $total = count($lista_pagos);
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos con éxito!";
        $response["data"] = $lista_pagos;
        $response["total"] = $total;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al encontrar datos";
        $response["message"] = "Hubo un problema interno al intentar encontrar los pagos masivos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_get_pagos_masivos");

//GET CUENTAS POR COBRAR SEGUN ID_CLIENTE (uso especifico para la vista agregar cobros masivos)
$router->map('GET', "$entidad/cuentas_x_cobrar_cliente/", function(){
    global  $database, $INSTANCIA, $USUARIO;

    $cliente = $_REQUEST["cliente"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    $busqueda = $_REQUEST["busqueda"];

    //variables
    $mensaje_error = "";
    $codigo_error = "";
    $totales = [];
    $cuentas_x_cobrar = [];

    $where = "";
    if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
        $where .= " AND (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . ")";
    }

    if($fecha_inicial && $fecha_inicial != '' && $fecha_inicial != 'null' )
    {
        $where .= ( "AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION >= " . $database->quote(($fecha_inicial." 00:00:00")) . " ");
    }

    if($fecha_final && $fecha_final != '' && $fecha_final != 'null' ) 
    {
        $where .= ( "AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION <= " . $database->quote(($fecha_final." 23:59:59")) . " ");
    }

    $respuesta = $database->action(function($database) use (&$cuentas_x_cobrar, &$totales, &$mensaje_error, &$codigo_error, $cliente, $INSTANCIA, $where)
    {
            
        if (!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID" => $cliente, "ARCHIVADO" => "0", "ID_INSTANCIA" => $INSTANCIA])))
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El cliente con ID: " . $cliente . " no existe o ha sido eliminada anteriormente.";
            return false;
        }
        else
        {
            $cuentas_x_cobrar = $database->query("SELECT
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID ID_ORDEN_SALIDA,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO AS REMISION,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS PRODUCTO,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID AS ID_CUENTA_POR_COBRAR,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID AS ID_ORDEN_SALIDA_DETALLE,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL AS COSTO_INDIVIDUAL,
                                                    TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE AS PAGO,
                                                    (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)) CANTIDAD_ENVIADA,

                                                    SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0)) COBRADOS,
                                                    
                                                    (
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA  - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                        - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                    ) AS POR_COBRAR,
                                                    
                                                    DATE_FORMAT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION, '%d-%m-%Y a las %h:%i %p') AS FECHA
                                                    
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')
                                                    
                                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO= TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ARCHIVADO = 0

                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                LEFT JOIN (
                                                    SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                    FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                    WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                    GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA

                                                WHERE 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($cliente) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS IN ('BORRADOR', 'PROCESO', 'CONFIRMADO')
                                                    AND (TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE = 1 OR TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE IS NULL)
                                                    " . $where . "

                                                GROUP BY
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID
                                                
                                                HAVING POR_COBRAR > 0 AND CANTIDAD_ENVIADA > 0
                                                
                                                ORDER BY 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION ASC,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO ASC

                                                ;"
            )->fetchAll(PDO::FETCH_ASSOC);
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            // NO BORRAR ESTE CÓDIGO COMENTADO SIN AUTORIZACIÓN DE POLO O LIDER
            /*$totales = $database->query("SELECT 
                                            SUM((COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)) * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL) AS MONTO_TOTAL,
                                            SUM((COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) - COALESCE(PIEZAS_COBRADAS, 0)) * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL) AS SALDO_TOTAL
                                        FROM 
                                            TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR
                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ARCHIVADO = 0
                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                        LEFT JOIN (
                                            SELECT 
                                                ID_PRODUCTO_SALIDA,
                                                ID_ORDEN_SALIDA,
                                                COALESCE(SUM(PIEZAS_COBRADAS), 0) AS PIEZAS_COBRADAS
                                            FROM 
                                                TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                            WHERE 
                                                ARCHIVADO = 0
                                            GROUP BY 
                                                ID_PRODUCTO_SALIDA, ID_ORDEN_SALIDA
                                        ) AS TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                        LEFT JOIN (
                                            SELECT 
                                                ID_PRODUCTO,
                                                ID_ORDEN_SALIDA,
                                                COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                            FROM 
                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                            WHERE 
                                                STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                            GROUP BY 
                                                ID_PRODUCTO, ID_ORDEN_SALIDA
                                        ) AS TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                        WHERE 
                                            TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS IN ('BORRADOR', 'PROCESO', 'CONFIRMADO')
                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND (TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE = 1 OR TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE IS NULL)
                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0
                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA IS NOT NULL
                                            AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE = " . $database->quote($cliente) . ";
            ")->fetch(PDO::FETCH_ASSOC);
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }*/

            $totales["MONTO_TOTAL"] = array_sum(
                array_map(  function($producto)
                            {
                                return $producto["CANTIDAD_ENVIADA"] * $producto["COSTO_INDIVIDUAL"];
                            }, $cuentas_x_cobrar)
            );

            $totales["SALDO_TOTAL"] = array_sum(
                array_map(  function($producto)
                            {
                            return $producto["POR_COBRAR"] * $producto["COSTO_INDIVIDUAL"];
                            }, $cuentas_x_cobrar)
            );
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Datos obtenidos con exito!";
        $response["data"] = [
                                "items_por_cobrar" => $cuentas_x_cobrar,
                                "totales" => $totales,
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se pudieron obtener datos!";
        $response["message"] = "Hubo un problema interno al intentar encontrar las cuentas por cobrar.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_cuentas_x_cobrar_cliente");

//GET CUENTAS POR PAGAR SEGUN ID_PROVEEDOR (uso especifico para la vista agregar pagos masivos)
$router->map('GET', "$entidad/cuentas_x_pagar_proveedor/", function(){
    global  $database, $INSTANCIA, $USUARIO;

    $proveedor = $_REQUEST["proveedor"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    $busqueda = $_REQUEST["busqueda"];

    //variables
    $mensaje_error = "";
    $codigo_error = "";
    $totales = [];
    $cuentas_x_pagar = [];

    $where = "";

    if($busqueda && $busqueda != 'null' && $busqueda != '' )
    {
        $where .= " AND (TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . ")";
    }

    if($fecha_inicial && $fecha_inicial != '' && $fecha_inicial != 'null' )
    {
        $where .= ( "AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION >= " . $database->quote(($fecha_inicial." 00:00:00")) . " ");
    }

    if($fecha_final && $fecha_final != '' && $fecha_final != 'null' )
    {
        $where .= ( "AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION <= " . $database->quote(($fecha_final." 23:59:59")) . " ");
    }

    $respuesta = $database->action(function($database) use (&$cuentas_x_pagar, &$totales, &$mensaje_error, &$codigo_error, $proveedor, $INSTANCIA, $where)
    {
        if(!($database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ["ID" => $proveedor, "ARCHIVADO" => "0", "ID_INSTANCIA" => $INSTANCIA])))
        {
            $codigo_error = "INT-014";
            $mensaje_error = "El proveedor con ID: " . $proveedor . " no existe o ha sido eliminado anteriormente.";
            return false;
        }
        else
        {
            $cuentas_x_pagar = $database->query("SELECT
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID AS ID_ORDEN_ENTRADA,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO AS ORDEN_COMPRA,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS PRODUCTO,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID AS ID_CUENTA_POR_PAGAR,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID AS ID_ORDEN_ENTRADA_DETALLE,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL AS COSTO_INDIVIDUAL,
                                                    TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE AS PAGO,
                                                    (TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA - COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)) AS CANTIDAD_RECIBIDA,

                                                    SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0)) AS PAGADOS,
                                                    (
                                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA - COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                        - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0))
                                                    ) AS POR_PAGAR,

                                                    DATE_FORMAT(TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION, '%d-%m-%Y a las %h:%i %p') AS FECHA

                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID = TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('RECIBIDA', 'COMPLETADA')

                                                INNER JOIN TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.TIPO_INTENCION_PAGO = TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ARCHIVADO = 0

                                                LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0

                                                LEFT JOIN (
                                                    SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                    FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                    WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                    GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA

                                                WHERE
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR = " . $database->quote($proveedor) . "
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS IN ('BORRADOR', 'PROCESO', 'CONFIRMADO')
                                                    AND (TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE = 1 OR TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE IS NULL)
                                                    " . $where . "

                                                GROUP BY
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE,
                                                    TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID

                                                HAVING POR_PAGAR > 0 AND CANTIDAD_RECIBIDA > 0

                                                ORDER BY
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION ASC,
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO ASC
                                                ;"
            )->fetchAll(PDO::FETCH_ASSOC);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $totales["MONTO_TOTAL"] = number_format(array_sum(
                array_map(  function($producto)
                            {
                                return floatval($producto["CANTIDAD_RECIBIDA"]) * floatval($producto["COSTO_INDIVIDUAL"]);
                            }, $cuentas_x_pagar)
            ), 2, '.', '');

            $totales["SALDO_TOTAL"] = number_format(array_sum(
                array_map(  function($producto)
                            {
                                return floatval($producto["POR_PAGAR"]) * floatval($producto["COSTO_INDIVIDUAL"]);
                            }, $cuentas_x_pagar)
            ), 2, '.', '');
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Datos obtenidos con éxito!";
        $response["data"] = [
                                "items_por_pagar" => $cuentas_x_pagar,
                                "totales" => $totales,
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se pudieron obtener datos!";
        $response["message"] = "Hubo un problema interno al intentar encontrar las cuentas por pagar.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_cuentas_x_pagar_proveedor");

//INSERT COBRO MASIVO
$router->map('POST', "$entidad/cobros_masivos/", function(){
    global  $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);
                
    $codigo_error = "";
    $mensaje_error = "";

    $monto_total = 0;

    $respuesta = $database->action(function($database) use ($datos, $monto_total, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $forma = $datos["FORMA_DE_PAGO"];
        $cliente = $datos["ID_CLIENTE"];
        $fecha_historica = null;

        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
        );

        if($datos["FECHA_HISTORICA"])
        {
            $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_MOV_HISTORICOS"
                                    ]);
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($permiso_mov_historico[0]["VALOR"] == "false")
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                return false;
            }

            // Las fechas se pasan al formato ISO 8601 (YYYY-MM-DD), y posteriormente se separan
            // por las lineas y se convierte en entero. El numero final es YYYYMMDD. Esto es implementado
            // ya que el formato UNIX deja un numero grande en caso de que el año es mayor a 5 digitos,
            // en donde una variable de entero no puede almacenarlo (32 bits). Asi se pueden comparar
            // las fechas y validar si la fecha es una fecha historica comparado con la actual sin
            // pasarse del limite de un valor entero.
            $fecha_hoy = (int)(date("Ymd"));
            $fecha_historica = (int)(implode("", explode("-", explode("T", $datos["FECHA"])[0])));

            if($fecha_historica > $fecha_hoy)
            {
                $codigo_error = "INT-002";
                $mensaje_error = "Debe seleccionar una fecha pasada";
                return false;
            }
            $fecha_historica = $datos["FECHA"];
        }
        $agrupar_x_orden = [];
        foreach ($datos['ITEMS'] as $item)
        {
            $index = $item['ID_ORDEN_SALIDA'];
            if (!isset($agrupar_x_orden[$index])) {
                $agrupar_x_orden[$index] = [
                    'ID_CLIENTE' => $datos['ID_CLIENTE'],
                    'ID_CUENTA_POR_COBRAR' => $item['ID_CUENTA_POR_COBRAR'],
                    'ID_ORDEN_SALIDA' => $index,
                    'REMISION' => $item['REMISION'],
                    'ITEMS' => []
                ];
            }
            // Se añade el elemento al índice correspondiente
            $agrupar_x_orden[$index]['ITEMS'][] = $item;
        }
        $agrupar_x_orden = array_values($agrupar_x_orden);
        $saldo_general = 0;
        foreach($agrupar_x_orden as $index => $orden)
        {
            $info_orden_salida = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA","*",
                                                [
                                                    "ID" => $orden["ID_ORDEN_SALIDA"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CLIENTE" => $cliente,
                                                    "ARCHIVADO" => 0

                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$info_orden_salida)
            {
                $codigo_error = "INT-003";
                $mensaje_error = "La orden de salida con ID: ".$orden["ID_ORDEN_SALIDA"]." no existe o no pertenece al cliente seleccionado.";
                return false;
            }

            $info_cuentas_x_cobrar = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR","*",
                                                            [
                                                                "ID" => $orden["ID_CUENTA_POR_COBRAR"],
                                                                "ID_CLIENTE" => $orden["ID_CLIENTE"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0
                                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$info_cuentas_x_cobrar)
            {
                $codigo_error = "INT-007";
                $mensaje_error = "No se encontraron detalles de la cuenta por cobrar con ID: ".$item["ID_CUENTA_POR_COBRAR"].".";
                return false;
            }
            if($info_cuentas_x_cobrar["STATUS"] != "PROCESO" && $info_cuentas_x_cobrar["STATUS"] != "CONFIRMADO")
            {
                $codigo_error = "INT-008";
                $mensaje_error = "La cuenta por cobrar con ID: ".$item["ID_CUENTA_POR_COBRAR"]." no se encuentra en estado de proceso o confirmado.";
                return false;
            }
            if($info_cuentas_x_cobrar["DETALLABLE"] != 1 && $info_cuentas_x_cobrar["DETALLABLE"] != NULL)
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                    [
                                        "DETALLABLE" => 1
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_COBRAR"]
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            if($info_cuentas_x_cobrar["STATUS"] == "CONFIRMADO")
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                    [
                                        "STATUS" => "PROCESO"
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_COBRAR"]
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            $saldo_movimiento = 0;
            foreach($orden["ITEMS"] as $item)
            {
                $detalles_orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA"
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID" => $item["ID_ORDEN_SALIDA_DETALLE"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if(!$detalles_orden)
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "No se encontraron detalles de la orden de salida con ID: ".$item["ID_ORDEN_SALIDA_DETALLE"].".";
                    return false;
                
                }
                $por_pagar = $database->query(" SELECT 
                                                    (
                                                        COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA,0) 
                                                        - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) 
                                                        - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                    ) AS POR_COBRAR,
                                                    (
                                                        (
                                                            COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA,0) 
                                                            - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) 
                                                            - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                        ) 
                                                        * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL
                                                    ) AS TOTAL
                                                FROM 
                                                    `TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR`
                                                INNER JOIN 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA 
                                                    ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                INNER JOIN 
                                                    TBL_KUBOTIX_ORDENES_CATALOGO_STATUS 
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')
                                                INNER JOIN 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE 
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE 
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                                LEFT JOIN (
                                                    SELECT 
                                                        ID_PRODUCTO, 
                                                        ID_ORDEN_SALIDA, 
                                                        COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                    FROM 
                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                    WHERE 
                                                        STATUS != 'CANCELADA' 
                                                        AND STATUS != 'CREADA' 
                                                        AND ARCHIVADO = 0
                                                    GROUP BY 
                                                        ID_PRODUCTO, 
                                                    ID_ORDEN_SALIDA
                                            ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES 
                                            ON 
                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                            WHERE 
                                                TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS IN ('PROCESO', 'CONFIRMADO')
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA = " . $INSTANCIA . "
                                                AND (
                                                        TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE = 1 
                                                        OR TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE IS NULL
                                                    )
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA IS NOT NULL
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = " . $item["ID_ORDEN_SALIDA_DETALLE"] . "
                                                ;"
                )->fetchAll(PDO::FETCH_ASSOC);
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($por_pagar[0]["POR_COBRAR"] <= 0)
                {
                    $codigo_error = "INT-004";
                    $mensaje_error = "No debería poder cobrarse algo más, revisa los movimientos de la cuenta [".$orden["ID_CUENTA_POR_COBRAR"]."].";
                    return false;
                }

                if((floatval($por_pagar[0]["POR_COBRAR"]) - floatval($item["CANTIDAD_POR_PAGAR"])) < 0) //POR COBRAR ES LO QUE ESTÁ EN BD Y POR PAGAR LA CAPTURA DEL USUARIO
                {
                    $codigo_error = "INT-005";
                    $mensaje_error = "No hay existencias para cobrar la cantidad solicitada del producto ".$item["ID_ORDEN_SALIDA_DETALLE"]." de la remisión ".$item["REMISION"].".";
                    return false;
                }
                $saldo_movimiento += floatval($item["CANTIDAD_POR_PAGAR"]) * floatval($detalles_orden["COSTO_INDIVIDUAL"]);
            }

            $agrupar_x_orden[$index]["INFO_ORDEN"] = $info_orden_salida;
            $agrupar_x_orden[$index]["INFO_CUENTA"] = $info_cuentas_x_cobrar;
            $agrupar_x_orden[$index]["TOTAL_INGRESO"] = $saldo_movimiento;

            if((floatval($info_cuentas_x_cobrar["SALDO"]) - $saldo_movimiento) < 0)
            {
                $codigo_error = "INT-006";
                $mensaje_error = "El saldo de la cuenta por cobrar es insuficiente para realizar el cobro.";
                return false;
            }

            if((floatval($info_cuentas_x_cobrar["SALDO"]) - $saldo_movimiento) == 0.0)
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                    [
                                        "SALDO" => 0,
                                        "STATUS" => "PAGADO"
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_COBRAR"],
                                        "ID_CLIENTE" => $cliente,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

            }
            else
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                    [
                                        "SALDO[-]" => $saldo_movimiento
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_COBRAR"],
                                        "ID_CLIENTE" => $cliente,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $saldo_general += $saldo_movimiento;
        }

        $database->insert("TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $cliente,
                                "ID_USUARIO" => $USUARIO,
                                "DESCRIPCION" => $datos["DESCRIPCION"] ? $datos["DESCRIPCION"] : null,
                                "MONTO_TOTAL" => $saldo_general,
                                "FORMA_DE_PAGO" => $forma,
                                "USUARIO_CREACION" => $USUARIO
                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $cobro_id = $database->id();

        foreach($agrupar_x_orden as $orden)
        {
            $database->insert("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_COBRAR" => $orden["ID_CUENTA_POR_COBRAR"],
                                    "MONTO" => $orden["TOTAL_INGRESO"],
                                    "DESCRIPCION" => "Ingreso por cobro masivo [ID: ".$cobro_id."] a la cuenta ".$orden["ID_CUENTA_POR_COBRAR"]." del cliente ".$datos["ID_CLIENTE"]." con el monto total de $".$orden["TOTAL_INGRESO"],
                                    "FORMA" => $forma,
                                    "REFERENCIA" => $datos["REFERENCIA"],
                                    "ID_CORTE_GLOBAL" => $cobro_id,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()')
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $ingreso_id = $database->id();

            foreach ($datos["ARCHIVOS"] as $archivo)
            {
                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_INGRESO" => $ingreso_id,
                                                    "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                    "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($datos["ID_CATEGORIA_PRIMARIA"]) || $datos["ID_CATEGORIA_PRIMARIA"] == null || $datos["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-008";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($datos["ID_CATEGORIA_SECUNDARIA"]) || $datos["ID_CATEGORIA_SECUNDARIA"] == null || $datos["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-009";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $datos["ID_CATEGORIA_PRIMARIA"],
                                                    "ID_INGRESO" => $ingreso_id,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $datos["ID_CATEGORIA_SECUNDARIA"],
                                                    "ID_INGRESO" => $ingreso_id,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else //Caso donde las categorías no se podrán elegir por el usuario, es decir, que no tiene permiso para hacerlo
            {
                //Se creará el registro de la categoría primaria asignando la categoría de orden 1 GENERAL, valor default para todos los movimientos de ingresos en el catálogo predefinido
                $categoria_general_primaria = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "INGRESO",
                                                                    "ORDEN" => "1",
                                                                    "ARCHIVADO" => "0"
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-010";
                    $mensaje_error ="No existe un catálogo de categorías generales de ingresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                    "ID_INGRESO" => $ingreso_id,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                //Se creará el registro de la categoría secundaria asignando la categoría de orden 2 "GENERAL", valor default para todos los movimientos de ingresos en el catálogo predefinido
                $categoria_general_secundaria = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "INGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-011";
                    $mensaje_error ="No existe un catálogo de categorías generales de ingresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_INGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                    "ID_INGRESO" => $ingreso_id,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            foreach($orden["ITEMS"] as $item)
            {
                $detalles_orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR"
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID" => $item["ID_ORDEN_SALIDA_DETALLE"],
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0
                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ORDEN_SALIDA" => $item["ID_ORDEN_SALIDA"],
                                        "ID_INGRESO" => $ingreso_id,
                                        "ID_PRODUCTO_SALIDA" => $item["ID_ORDEN_SALIDA_DETALLE"],
                                        "PIEZAS_COBRADAS" => $item["CANTIDAD_POR_PAGAR"],
                                        "COSTO_PIEZA" => $detalles_orden["COSTO_INDIVIDUAL"],
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            $database-> insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_COBRAR" => $orden["ID_CUENTA_POR_COBRAR"],
                                    "MONTO_PAGABLE_ANTERIOR" => $orden["INFO_CUENTA"]["MONTO_PAGABLE"],
                                    "MONTO_PAGABLE_NUEVO" => $orden["INFO_CUENTA"]["MONTO_PAGABLE"],
                                    "SALDO_ANTERIOR" => $orden["INFO_CUENTA"]["SALDO"],
                                    "MONTO_MOVIMIENTO" => $orden["TOTAL_INGRESO"],
                                    "SALDO_NUEVO" => $orden["INFO_CUENTA"]["SALDO"] - $orden["TOTAL_INGRESO"],
                                    "STATUS_ANTERIOR" => $orden["INFO_CUENTA"]["STATUS"],
                                    "STATUS_NUEVO" => $orden["INFO_CUENTA"]["STATUS"] - $orden["TOTAL_INGRESO"] == 0 ? "PAGADO" : "PROCESO",
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()'),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "RESUMEN" => "Ingreso por cobro masivo [ID: ".$cobro_id."] a cuenta por cobrar ".$orden["ID_CUENTA_POR_COBRAR"]." del cliente ".$cliente." con el monto total de $".$orden["TOTAL_INGRESO"],
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            $database-> insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_INGRESO" => $ingreso_id,
                                    "ID_CLIENTE" => $cliente,
                                    "DESCRIPCION" => $datos["DESCRIPCION"] ? $datos["DESCRIPCION"] : null,
                                    "MONTO" => $orden["TOTAL_INGRESO"],
                                    "MONTO_ANTERIOR" => 0,
                                    "MONTO_NUEVO" => $orden["TOTAL_INGRESO"],
                                    "TIPO_PAGO" => $forma,
                                    "REFERENCIAS" => $datos["REFERENCIA"],
                                    "RESUMEN" => "Ingreso por cobro masivo [ID: ".$cobro_id."] de la cuenta por cobrar ".$orden["ID_CUENTA_POR_COBRAR"]." del cliente ".$cliente." con el monto total de ".$orden["TOTAL_INGRESO"],
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()'),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
        }
        return true;
    }, true, $datos, $codigo_error, $mensaje_error, $INSTANCIA, $USUARIO);

    if ($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Cobro masivo generado correctamente!";
        $response["message"] = "El cobro masivo ha sido procesado.";
    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se logró generar el cobro masivo!";
        $response["message"] = "Hubo un problema interno al intentar generar el cobro masivo.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_post_cobros_masivos");

//INSERT PAGO MASIVO
$router->map('POST', "$entidad/pagos_masivos/", function(){
    global  $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    $codigo_error = "";
    $mensaje_error = "";

    $monto_total = 0;

    $respuesta = $database->action(function($database) use ($datos, $monto_total, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $forma = $datos["FORMA_DE_PAGO"];
        $proveedor = $datos["ID_PROVEEDOR"];
        $fecha_historica = null;

        $CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                                [
                                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR"
                                                                ]
        );

        if($datos["FECHA_HISTORICA"])
        {
            $permiso_mov_historico = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                    [
                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_MOV_HISTORICOS"
                                                    ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($permiso_mov_historico[0]["VALOR"] == "false")
            {
                $codigo_error = "INT-015";
                $mensaje_error = "No tienes permisos para agregar movimientos históricos";
                return false;
            }

            $fecha_hoy = (int)(date("Ymd"));
            $fecha_historica = (int)(implode("", explode("-", explode("T", $datos["FECHA"])[0])));

            if($fecha_historica > $fecha_hoy)
            {
                $codigo_error = "INT-016";
                $mensaje_error = "Debe seleccionar una fecha pasada";
                return false;
            }
            $fecha_historica = $datos["FECHA"];
        }

        $agrupar_x_orden = [];

        foreach($datos['ITEMS'] as $item)
        {
            $index = $item['ID_ORDEN_ENTRADA'];
            if(!isset($agrupar_x_orden[$index]))
            {
                $agrupar_x_orden[$index] = [
                                                'ID_PROVEEDOR' => $datos['ID_PROVEEDOR'],
                                                'ID_CUENTA_POR_PAGAR' => $item['ID_CUENTA_POR_PAGAR'],
                                                'ID_ORDEN_ENTRADA' => $index,
                                                'REMISION' => $item['REMISION'],
                                                'ITEMS' => []
                                            ];
            }

            $agrupar_x_orden[$index]['ITEMS'][] = $item;
        }

        $agrupar_x_orden = array_values($agrupar_x_orden);
        $saldo_general = 0;

        foreach($agrupar_x_orden as $index => $orden)
        {
            $info_orden_entrada = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA","*",
                                                    [
                                                        "ID" => $orden["ID_ORDEN_ENTRADA"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_PROVEEDOR" => $proveedor,
                                                        "ARCHIVADO" => 0
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$info_orden_entrada)
            {
                $codigo_error = "INT-017";
                $mensaje_error = "La orden de entrada con ID: ".$orden["ID_ORDEN_ENTRADA"]." no existe o no pertenece al proveedor seleccionado. $proveedor";
                return false;
            }

            $info_cuentas_x_pagar = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR","*",
                                                                [
                                                                    "ID" => $orden["ID_CUENTA_POR_PAGAR"],
                                                                    "ID_PROVEEDOR" => $orden["ID_PROVEEDOR"],
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => 0
                                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if(!$info_cuentas_x_pagar)
            {
                $codigo_error = "INT-018";
                $mensaje_error = "No se encontraron detalles de la cuenta por pagar con ID: ".$item["ID_CUENTA_POR_PAGAR"].".";
                return false;
            }

            if($info_cuentas_x_pagar["STATUS"] != "PROCESO" && $info_cuentas_x_pagar["STATUS"] != "CONFIRMADO")
            {
                $codigo_error = "INT-019";
                $mensaje_error = "La cuenta por pagar con ID: ".$item["ID_CUENTA_POR_PAGAR"]." no se encuentra en estado de proceso o confirmado.";
                return false;
            }

            if($info_cuentas_x_pagar["DETALLABLE"] != 1 && $info_cuentas_x_pagar["DETALLABLE"] == NULL)
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                    [
                                        "DETALLABLE" => 1
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_PAGAR"]
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            if($info_cuentas_x_pagar["STATUS"] == "CONFIRMADO")
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                    [
                                        "STATUS" => "PROCESO"
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_PAGAR"]
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $saldo_movimiento = 0;
            foreach($orden["ITEMS"] as $item)
            {
                $detalles_orden = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE",
                                                    [
                                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL",
                                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA"
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID" => $item["ID_ORDEN_ENTRADA_DETALLE"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$detalles_orden)
                {
                    $codigo_error = "INT-020";
                    $mensaje_error = "No se encontraron detalles de la orden de entrada con ID: ".$item["ID_ORDEN_ENTRADA_DETALLE"].".";
                    return false;
                }

                $por_pagar = $database->query(" SELECT
                                                    (
                                                        COALESCE(TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,0)
                                                        - COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                        - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0))
                                                    ) AS POR_PAGAR,
                                                    (
                                                        (
                                                            COALESCE(TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,0)
                                                            - COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                            - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0))
                                                        )
                                                        * TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                                                    ) AS TOTAL
                                                FROM
                                                    `TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR`
                                                INNER JOIN
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA
                                                    ON TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO = 0
                                                INNER JOIN
                                                    TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                                                    ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('RECIBIDA', 'COMPLETADA')
                                                INNER JOIN
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                    ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0
                                                LEFT JOIN
                                                    TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE
                                                    ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA
                                                    AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0
                                                LEFT JOIN (
                                                    SELECT
                                                        ID_PRODUCTO,
                                                        ID_ORDEN_ENTRADA,
                                                        COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                    FROM
                                                        TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                    WHERE
                                                        STATUS != 'CANCELADA'
                                                        AND STATUS != 'CREADA'
                                                        AND ARCHIVADO = 0
                                                    GROUP BY
                                                        ID_PRODUCTO,
                                                    ID_ORDEN_ENTRADA
                                            ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                            ON
                                                TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO
                                                AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA
                                            WHERE
                                                TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS IN ('PROCESO', 'CONFIRMADO')
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_INSTANCIA = " . $INSTANCIA . "
                                                AND (
                                                        TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE = 1
                                                        OR TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.DETALLABLE IS NULL
                                                    )
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA IS NOT NULL
                                                AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = " . $item["ID_ORDEN_ENTRADA_DETALLE"] . "
                                                ;"
                )->fetchAll(PDO::FETCH_ASSOC);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($por_pagar[0]["POR_PAGAR"] <= 0)
                {
                    $codigo_error = "INT-021";
                    $mensaje_error = "No debería poder pagarse algo más, revisa los movimientos de la cuenta [".$orden["ID_CUENTA_POR_PAGAR"]."].";
                    return false;
                }

                if((floatval($por_pagar[0]["POR_PAGAR"]) - floatval($item["CANTIDAD_POR_PAGAR"])) < 0)
                {
                    $codigo_error = "INT-022";
                    $mensaje_error = "No hay existencias para pagar la cantidad solicitada del producto ".$item["ID_ORDEN_ENTRADA_DETALLE"]." de la remisión ".$item["REMISION"].".";
                    return false;
                }

                $saldo_movimiento += floatval($item["CANTIDAD_POR_PAGAR"]) * floatval($detalles_orden["COSTO_INDIVIDUAL"]);
            }

            $agrupar_x_orden[$index]["INFO_ORDEN"] = $info_orden_entrada;
            $agrupar_x_orden[$index]["INFO_CUENTA"] = $info_cuentas_x_pagar;
            $agrupar_x_orden[$index]["TOTAL_EGRESO"] = $saldo_movimiento;

            if((floatval($info_cuentas_x_pagar["SALDO"]) - $saldo_movimiento) < 0)
            {
                $codigo_error = "INT-023";
                $mensaje_error = "El saldo de la cuenta por pagar es insuficiente para realizar el pago.";
                return false;
            }

            if((floatval($info_cuentas_x_pagar["SALDO"]) - $saldo_movimiento) == 0.0)
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                    [
                                        "SALDO" => 0,
                                        "STATUS" => "PAGADO"
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_PAGAR"],
                                        "ID_PROVEEDOR" => $proveedor,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else
            {
                $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                    [
                                        "SALDO[-]" => $saldo_movimiento
                                    ],
                                    [
                                        "ID" => $orden["ID_CUENTA_POR_PAGAR"],
                                        "ID_PROVEEDOR" => $proveedor,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $saldo_general += $saldo_movimiento;
        }

        $database->insert("TBL_KUBOTIX_CONTABILIDAD_CORTE_PAGOS_GLOBAL",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PROVEEDOR" => $proveedor,
                                "ID_USUARIO" => $USUARIO,
                                "DESCRIPCION" => $datos["DESCRIPCION"] ? $datos["DESCRIPCION"] : null,
                                "MONTO_TOTAL" => $saldo_general,
                                "FORMA_DE_PAGO" => $forma,
                                "USUARIO_CREACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $pago_id = $database->id();

        foreach($agrupar_x_orden as $orden)
        {
            $database->insert("TBL_KUBOTIX_CONTABILIDAD_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_PAGAR" => $orden["ID_CUENTA_POR_PAGAR"],
                                    "MONTO" => $orden["TOTAL_EGRESO"],
                                    "DESCRIPCION" => "Egreso por pago masivo [ID: ".$pago_id."] a la cuenta ".$orden["ID_CUENTA_POR_PAGAR"]." del proveedor ".$datos["ID_PROVEEDOR"]." con el monto total de $".$orden["TOTAL_EGRESO"],
                                    "FORMA" => $forma,
                                    "REFERENCIA" => $datos["REFERENCIA"],
                                    "ID_CORTE_GLOBAL" => $pago_id,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()')
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $egreso_id = $database->id();

            foreach ($datos["ARCHIVOS"] as $archivo)
            {
                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_EGRESO" => $egreso_id,
                                                    "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                    "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                ]
                );

                if(!$resultado)
                {
                    $codigo_error = "INT-024";
                    $mensaje_error = "Error al intentar guardar los archivos adjuntos";
                    return false;
                }

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            if($CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR["VALOR"] == "true")
            {
                if( !isset($datos["ID_CATEGORIA_PRIMARIA"]) || $datos["ID_CATEGORIA_PRIMARIA"] == null || $datos["ID_CATEGORIA_PRIMARIA"] == '')
                {
                    $codigo_error = "INT-025";
                    $mensaje_error = "Existe un error en la captura de categoría primaria";
                    return false;
                }

                if( !isset($datos["ID_CATEGORIA_SECUNDARIA"]) || $datos["ID_CATEGORIA_SECUNDARIA"] == null || $datos["ID_CATEGORIA_SECUNDARIA"] == '')
                {
                    $codigo_error = "INT-026";
                    $mensaje_error = "Existe un error en la captura de categoría secundaria";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $datos["ID_CATEGORIA_PRIMARIA"],
                                                    "ID_EGRESO" => $egreso_id,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $datos["ID_CATEGORIA_SECUNDARIA"],
                                                    "ID_EGRESO" => $egreso_id,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            else
            {
                $categoria_general_primaria = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "NOMBRE_CATEGORIA" => "GENERAL",
                                                                    "TIPO" => "EGRESO",
                                                                    "ORDEN" => "1",
                                                                    "ARCHIVADO" => "0"
                                                                ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_primaria)
                {
                    $codigo_error = "INT-027";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general primaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $categoria_general_primaria["ID"],
                                                    "ID_EGRESO" => $egreso_id,
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $categoria_general_secundaria = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_INGRESOS_EGRESOS", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "NOMBRE_CATEGORIA" => "GENERAL",
                                                                        "TIPO" => "EGRESO",
                                                                        "ORDEN" => "2",
                                                                        "ARCHIVADO" => "0"
                                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$categoria_general_secundaria)
                {
                    $codigo_error = "INT-028";
                    $mensaje_error ="No existe un catálogo de categorías generales de egresos, contacta a soporte para que asignen la categoría general secundaria de egresos.";
                    return false;
                }

                $resultado = $database -> insert("TBL_KUBOTIX_CONTABILIDAD_CATEGORIZACION_EGRESOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CATEGORIA" =>  $categoria_general_secundaria["ID"],
                                                    "ID_EGRESO" => $egreso_id,
                                                ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            foreach($orden["ITEMS"] as $item)
            {
                $detalles_orden = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR"
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID" => $item["ID_ORDEN_ENTRADA_DETALLE"],
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO" => 0
                                                ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $database->insert("TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ORDEN_ENTRADA" => $item["ID_ORDEN_ENTRADA"],
                                        "ID_EGRESO" => $egreso_id,
                                        "ID_PRODUCTO_ENTRADA" => $item["ID_ORDEN_ENTRADA_DETALLE"],
                                        "PIEZAS_PAGADAS" => $item["CANTIDAD_POR_PAGAR"],
                                        "COSTO_PIEZA" => $detalles_orden["COSTO_INDIVIDUAL"],
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_PAGAR" => $orden["ID_CUENTA_POR_PAGAR"],
                                    "MONTO_PAGABLE_ANTERIOR" => $orden["INFO_CUENTA"]["MONTO_PAGABLE"],
                                    "MONTO_PAGABLE_NUEVO" => $orden["INFO_CUENTA"]["MONTO_PAGABLE"],
                                    "SALDO_ANTERIOR" => $orden["INFO_CUENTA"]["SALDO"],
                                    "MONTO_MOVIMIENTO" => $orden["TOTAL_EGRESO"],
                                    "SALDO_NUEVO" => $orden["INFO_CUENTA"]["SALDO"] - $orden["TOTAL_EGRESO"],
                                    "STATUS_ANTERIOR" => $orden["INFO_CUENTA"]["STATUS"],
                                    "STATUS_NUEVO" => $orden["INFO_CUENTA"]["SALDO"] - $orden["TOTAL_EGRESO"] == 0 ? "PAGADO" : "PROCESO",
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()'),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "RESUMEN" => "Egreso por pago masivo [ID: ".$pago_id."] a cuenta por pagar ".$orden["ID_CUENTA_POR_PAGAR"]." del proveedor ".$proveedor." con el monto total de $".$orden["TOTAL_EGRESO"],
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_EGRESO" => $egreso_id,
                                    "ID_PROVEEDOR" => $proveedor,
                                    "DESCRIPCION" => $datos["DESCRIPCION"] ? $datos["DESCRIPCION"] : null,
                                    "MONTO" => $orden["TOTAL_EGRESO"],
                                    "MONTO_ANTERIOR" => 0,
                                    "MONTO_NUEVO" => $orden["TOTAL_EGRESO"],
                                    "TIPO_PAGO" => $forma,
                                    "REFERENCIAS" => $datos["REFERENCIA"],
                                    "RESUMEN" => "Egreso por pago masivo [ID: ".$pago_id."] de la cuenta por pagar ".$orden["ID_CUENTA_POR_PAGAR"]." del proveedor ".$proveedor." con el monto total de ".$orden["TOTAL_EGRESO"],
                                    "FECHA_MOVIMIENTO" => $fecha_historica ? $fecha_historica : Medoo\Medoo::raw('NOW()'),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

        }

        return true;
    }, true, $datos, $codigo_error, $mensaje_error, $INSTANCIA, $USUARIO);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Pago masivo generado correctamente!";
        $response["message"] = "El pago masivo ha sido procesado.";
    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se logró generar el pago masivo!";
        $response["message"] = "Hubo un problema interno al intentar generar el pago masivo.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }

    print_r(json_encode($response));
}, $entidad."_post_pagos_masivos");

//UPLOAD ARCHIVOS CER Y KEY DEL CLIENTE
$router->map('POST', "$entidad/upload_archivos_cer_key/", function() {
    global $global_repopath, $INSTANCIA, $database, $USUARIO;

    $carpeta = "archivos_f";
    $output_dir = $global_repopath . "/kubotix/" . $carpeta;
    $codigo_error = null;
    $mensaje_error = null;
    $respuesta = $database->action(function($database) use ($INSTANCIA, &$columna_archivo, &$archivo_nombre_nuevo, &$output_dir, &$mensaje_error, &$codigo_error)
    {
        if(isset($_FILES["myFile"]))
        {
            $temp_name = $_FILES["myFile"]['tmp_name'];
            $archivo_nombre_original = $_FILES["myFile"]['name'];
            $tipo_archivo = isset($_REQUEST['tipo']) ? $_REQUEST['tipo'] : 'desconocido';
            if($tipo_archivo != "cer" && $tipo_archivo != "key")
            {
                $codigo_error = "KCC-000000001";
                $mensaje_error = 'Los archivos no tienen la extensión requerida';
                return false;
            }

            $archivo_nombre_nuevo = $INSTANCIA . '_' . $tipo_archivo;
            $extension = pathinfo($archivo_nombre_original, PATHINFO_EXTENSION);
            $archivo_nombre_nuevo = $archivo_nombre_nuevo . md5(date("YmdHisu").uniqid()) . "." . $extension;
            $archivo_destino = $output_dir . '/' . $archivo_nombre_nuevo;
            
            // Intentar mover el archivo al directorio de destino
            if(move_uploaded_file($temp_name, $archivo_destino)) 
            {
                $mensaje_error = 'Archivo subido correctamente.';
                return true;
            } 
            else 
            {
                $codigo_error = "KCC-000000002";
                $mensaje_error = 'Error al mover el archivo al directorio de destino.';
                return false;
            }
        } 
        else 
        {
            $codigo_error = "KCC-000000003";
            // Manejo de errores específicos para la subida de archivos
            switch ($_FILES["myFile"]['error'])
            {
                case UPLOAD_ERR_INI_SIZE:
                    $response['message'] = 'El archivo excede el tamaño máximo permitido especificado.';
                    return false;
                case UPLOAD_ERR_FORM_SIZE:
                    $response['message'] = 'El tamaño del archivo supera el límite permitido por el servidor.';
                    return false;
                case UPLOAD_ERR_PARTIAL:
                    $response['message'] = 'El archivo se subió parcialmente.';
                    return false;
                case UPLOAD_ERR_NO_FILE:
                    $response['message'] = 'No se subió ningún archivo.';
                    return false;
                case UPLOAD_ERR_NO_TMP_DIR:
                    $response['message'] = 'Falta la carpeta temporal para subir archivos.';
                    return false;
                case UPLOAD_ERR_CANT_WRITE:
                    $response['message'] = 'No se pudo escribir el archivo en el disco.';
                    return false;
                case UPLOAD_ERR_EXTENSION:
                    $response['message'] = 'La subida del archivo fue detenida por una extensión PHP.';
                    return false;
                default:
                    $response['message'] = 'Error al subir el archivo.';
                    return false;
            }

            $response['message'] = 'Error general, contacte a su asesor';
            return false;
        }
    }, true);

    if ($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Subida exitosa!";
        $response["message"] = $mensaje_error;
        $response["nombre_archivo"] = $archivo_nombre_nuevo;

    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se logró subir el archivo!";
        $response["message"] = $mensaje_error;
    }
    print_r(json_encode($response));
});

//UPLOAD CONTRASEÑA EFIRMA
$router->map('POST', "$entidad/actualizar_datos_csd/", function() {
    global $database, $INSTANCIA, $USUARIO;
    $data = json_decode(file_get_contents('php://input'), true);

    $codigo_error = null;
    $mensaje_error = null;

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$contrasenia_cifrada, $USUARIO, &$codigo_error, &$mensaje_error, $data)
    {
        if(!isset($data['CONTRASENIA']) || !isset($data['ARCHIVO_CER']) || !isset($data['ARCHIVO_KEY'])) 
        {
            $codigo_error = "KCC-000000004";
            $mensaje_error = "Faltan parámetros en su solicitud";
            return false;
        }
        $clave = random_bytes(32);
        $clave_hex = bin2hex($clave);
        $contrasenia_cifrada = openssl_encrypt($data['CONTRASENIA'], 'aes-256-cbc', $clave, 0);

        $data_emisor_bd = $database -> get("TBL_KUBOTIX_FACTURACION_EMISOR", "*",
                                                [
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0,
                                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$data_emisor_bd)
        {
            $codigo_error = "KCC-000000004";
            $mensaje_error = "Contacta a un asesor para que registre tus datos de emisión";
            return false;
        }
        
        $database->update("TBL_KUBOTIX_FACTURACION_EMISOR",
                            [
                                'ARCHIVO_CER' => $data['ARCHIVO_CER'],
                                'ARCHIVO_KEY' => $data['ARCHIVO_KEY'],
                                'PASSWORD_CER' => $contrasenia_cifrada,
                                'USUARIO_ACTUALIZACION' => $USUARIO
                            ],
                            [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ARCHIVADO' => 0,
                            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $llave_csd_cifrado = $database -> get("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD", "*",
                                                [
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0,
                                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($llave_csd_cifrado)
        {
            // Intentar realizar la actualización
            $resultado = $database->update("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD",
                                            [
                                                'CLAVE' => $clave_hex,
                                                'USUARIO_ACTUALIZACION' => $USUARIO,
                                            ],
                                            [
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => 0,
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        else
        {
             $database->insert("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD",
                                [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'CLAVE' => $clave_hex,
                                    'USUARIO_CREACION' => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        
        return true;
    });
    if ($respuesta)
    {
        $response["response"] = "success";
        $response["tittle"] = "¡Carga de datos CSD exitosa!";
        $response["message"] = "Sus archivos CSD han sido subidos y son los que ahora podrá utilizar para facturar en el sistema";

    }
    else
    {
        $response["response"] = "error";
        $response["tittle"] = "¡No se logró subir la información del CSD!";
        $response["message"] = $mensaje_error;
    }
    print_r(json_encode($response));
});

//================ GET PRODUCTOS PARA COBROS MASIVOS - CORREGIDO ==================
$router->map('GET', "$entidad/productos_ordenes_cobros_masivos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_cobro_masivo = $_REQUEST["id_cobro_masivo"] ?? null;
    $tipo_pago_seleccionado = $_REQUEST["tipo_pago"] ?? null;
    $data = [];


    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id_cobro_masivo, $tipo_pago_seleccionado, &$data, $INSTANCIA, $USUARIO)
    {
        // ============ VALIDACIONES INICIALES ============
        if (!$id_cobro_masivo) {
            $codigo_error = "SCM0001";
            $mensaje_error = "No se recibió el ID del cobro masivo";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        // ============ OBTENER COBRO MASIVO ============
        $cobro_masivo = $database->get("TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
            [
                "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE", 
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.MONTO_TOTAL",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FECHA_CREACION",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FORMA_DE_PAGO",
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.DESCRIPCION",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE_NOMBRE)",
                "TBL_SUPERADMIN_USUARIOS.NOMBRE(VENDEDOR_NOMBRE)"
            ], 
            [
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => $id_cobro_masivo,
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDS-000001 | " . $error_info[1];
            $mensaje_error = "Error en consulta de corte masivo: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$cobro_masivo) {
            $codigo_error = "SCM0002";
            $mensaje_error = "No se encontró el cobro masivo ID: $id_cobro_masivo";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }


        // ============ VERIFICAR FACTURA EXISTENTE ============
        $factura_existente = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
            ["ID", "FOLIO_FACTURA", "STATUS"],
            [
                "ID_ORDEN_VENTA" => $id_cobro_masivo,
                "TIPO_FACTURA" => "I", 
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDS-000001A | " . $error_info[1];
            $mensaje_error = "Error al verificar factura existente: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($factura_existente) {
            $codigo_error = "SCM0001A";
            $mensaje_error = "El cobro masivo ya fue facturado. Folio: " . $factura_existente["FOLIO_FACTURA"];
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        // ============ OBTENER DATOS DEL CLIENTE ============
        $info_cliente = [];
        if (!empty($cobro_masivo["ID_CLIENTE"])) {
            
            $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                [
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                    "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                ],
                [
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                ],
                [
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cobro_masivo["ID_CLIENTE"], 
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDS-000001A | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        }

        // Datos por defecto del cliente si no se encuentran
        if (empty($info_cliente)) {

            $codigo_error = "SCM0001B";
            $mensaje_error = "No se encontró el cliente";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
            // $info_cliente = [
            //     "ID_CLIENTE" => $cobro_masivo["ID_CLIENTE"] ?? "",
            //     "NOMBRE" => $cobro_masivo["CLIENTE_NOMBRE"] ?? "",
            //     "RFC_RECEPTOR" => "",
            //     "NOMBRE_RECEPTOR" => "",
            //     "CLAVE_REGIMEN_FISCAL" => "",
            //     "REGIMEN_FISCAL_RECEPTOR" => "",
            //     "CLAVE_USO_CFDI" => "",
            //     "USO_CFDI_RECEPTOR" => "",
            //     "CODIGO_POSTAL_RECEPTOR" => ""
            // ];
        }

        // ============ OBTENER DETALLES DEL COBRO - QUERY MEJORADA ============
        
        // Query más robusta con manejo de campos nulos
        $detalles = $database->select(
            "TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
            [
                "[>]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID(ID_INGRESO)",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                // Usar COALESCE para campos que pueden ser nulos
                "CLAVE_PRODUCTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO, '01010101')"),
                "CLAVE_IMPUESTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE, '01')"),
                "OBJETO_IMPUESTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION, 'Sin objeto de impuesto')"),
                "NO_IDENTIFICACION" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU, '')"),
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS(CANTIDAD)",
                "CLAVE_UNIDAD" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA, 'H87')"),
                "UNIDAD" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE, 'Pieza')"),
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA(VALOR_UNITARIO)",
                "DESCRIPCION" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO, 'Producto')"),
                "DESCUENTO_PORCENTUAL" => Medoo\Medoo::raw("'0'"),
                "DESCUENTO_EFECTIVO" => Medoo\Medoo::raw("'0'"),
                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $id_cobro_masivo,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS[>]" => 0,
                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "DESC"] 
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDS-000003 | " . $error_info[1];
            $mensaje_error = "Error en consulta de detalles: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }


        if (empty($detalles)) {
            // Diagnóstico adicional
            $count_ingresos = $database->count("TBL_KUBOTIX_CONTABILIDAD_INGRESOS", [
                "ID_CORTE_GLOBAL" => $id_cobro_masivo,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDS-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            $codigo_error = "SCM0003";
            $mensaje_error = "No se encontraron productos facturables en el cobro masivo (Ingresos: $count_ingresos)";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }

        // ============ PROCESAR DETALLES CON VALIDACIÓN MEJORADA ============
        $subtotal = 0;
        $total_impuestos_trasladados = 0;
        $conceptos_procesados = [];

        foreach($detalles as $index => $detalle) {

            // Validación más flexible - solo verificar los campos críticos
            $cantidad = floatval($detalle["CANTIDAD"] ?? 0);
            $valor_unitario = floatval($detalle["VALOR_UNITARIO"] ?? 0);

            if ($cantidad <= 0 || $valor_unitario <= 0) {
                continue; 
            }

            // Asegurar valores por defecto para todos los campos
            $detalle["CLAVE_PRODUCTO"] = $detalle["CLAVE_PRODUCTO"] ?: "01010101"; // Código genérico
            $detalle["CLAVE_IMPUESTO"] = $detalle["CLAVE_IMPUESTO"] ?: "01"; // Sin objeto de impuesto
            $detalle["CLAVE_UNIDAD"] = $detalle["CLAVE_UNIDAD"] ?: "H87"; // Pieza por defecto
            $detalle["UNIDAD"] = $detalle["UNIDAD"] ?: "Pieza";
            $detalle["NO_IDENTIFICACION"] = $detalle["NO_IDENTIFICACION"] ?: "";
            $detalle["DESCRIPCION"] = $detalle["DESCRIPCION"] ?: "Producto";

            // Calcular importes
            $importe = $cantidad * $valor_unitario;
            $detalle["IMPORTE"] = $importe;

            // Procesar impuestos si aplican
            if($detalle["CLAVE_IMPUESTO"] == "02") { // Sí objeto de impuesto
                $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                    [
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$importe} - ({$importe} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$cantidad}, 2)"),
                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$importe}) - (({$importe}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),
                    ],
                    [
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000004 | " . $error_info[1]; 
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($impuestos && count($impuestos) > 0) {
                    $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                    $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($cantidad) {
                        return floatval($impuesto["IMPORTE_UNITARIO"]) * $cantidad;
                    }, $impuestos));
                    
                    $detalle["VALOR_UNITARIO"] = round(($valor_unitario - ($SUM_IMPUESTO_UNITARIO / $cantidad)), 2);
                    $detalle["IMPORTE"] = round(($importe - $SUM_IMPUESTO), 2);
                    $detalle["IMPUESTOS"] = $impuestos;

                    $subtotal += floatval($detalle["IMPORTE"]);
                    $total_impuestos_trasladados += $SUM_IMPUESTO;
                } else {
                    
                    $detalle["IMPUESTOS"] = [];
                    $detalle["CLAVE_IMPUESTO"] = "01"; // Sin objeto de impuesto
                    $subtotal += $importe;
                }
            } else {
                // Sin objeto de impuesto
                $detalle["IMPUESTOS"] = [];
                $detalle["VALOR_UNITARIO"] = round($valor_unitario, 2);
                $detalle["IMPORTE"] = round($importe, 2);
                $subtotal += $importe;
            }

            $conceptos_procesados[] = $detalle;
        }

        // Verificar que se procesaron conceptos
        if (empty($conceptos_procesados)) {
            $codigo_error = "SCM0004";
            $mensaje_error = "No se pudieron procesar los productos del cobro masivo - todos los detalles tienen datos incompletos";
            $tipo_error = "PROCESAMIENTO DE DATOS";
            return false;
        }

        // ============ PREPARAR RESPUESTA FINAL ============
        $total_calculado = $subtotal + $total_impuestos_trasladados;
        $forma_pago_final = $tipo_pago_seleccionado ?? $cobro_masivo["FORMA_DE_PAGO"] ?? "Efectivo";

        $data["CLIENTE"] = $info_cliente;
        $data["PRODUCTOS"] = [
            "CONCEPTOS" => $conceptos_procesados,
            "MONEDA" => "MXN",
            "METODO_PAGO" => "PUE",
            "FORMA_PAGO" => $forma_pago_final,
            "SUBTOTAL" => round($subtotal, 2),
            "IMPUESTOS_TRASLADADOS" => round($total_impuestos_trasladados, 2),
            "TOTAL" => round($total_calculado, 2)
        ];


        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success", 
            "title" => "Datos obtenidos exitosamente", 
            "message" => "Productos del cobro masivo preparados para facturación.",
            "data" => $data
        ];                
    } else {
        
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/productos_ordenes_cobros_masivos/",
                    "UBICACION_ARCHIVO" => "kubotix-cobros-masivos.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "Error al obtener productos para facturación",
                "message" => "No se pudo obtener la información de los productos del cobro masivo. <br><br><b>Contacte a su administrador o soporte y facilite el número de seguimiento:</b> <span class='font-size-h4 text-dark'>". $id_error . "</span><br><br><small>Detalles técnicos: $codigo_error - $mensaje_error</small>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error al obtener productos para facturación",
                "message" => "No se pudo obtener la información de los productos del cobro masivo.<br><br><strong>Código de error:</strong> $codigo_error<br><strong>Mensaje:</strong> $mensaje_error<br><br><strong>Contacte a su administrador.</strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_productos_ordenes_cobros_masivos");

// ==================== GENERAR Y TIMBRAR XML DE FACTURA POR ID_COBRO_MASIVO - CORREGIDO =================
$router->map('POST', "$entidad/crear_factura_cobro_masivo/", function() {
    global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;

    $json_data = file_get_contents('php://input');
    $data_recibido = json_decode($json_data, true);

    $id_cobro_masivo = $data_recibido["ID_COBRO_MASIVO"];
    $id_cliente = $data_recibido["ID_CLIENTE"];
    $fiscales = $data_recibido["FISCALES"];

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";
    $timbrado = null;
    
    // $ruta_xml = __DIR__ . "/../../common/facturacion/plantilla_factura_basica.xml";
    $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";    
    $contenido_xml = file_get_contents($ruta_xml);
    
    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path, $id_cobro_masivo, $id_cliente, $fiscales, &$mensaje_error, &$codigo_error, &$tipo_error, $contenido_xml, &$timbrado)
    {
        $certificados = obtener_efirma();
        $certificado = $certificados['data']['certificado'] ?? null;
        $llave = $certificados['data']['llave'] ?? null;
        $password = $certificados['data']['password'] ?? null;

        if(empty($certificados) || $certificados['success'] === false)
        {
            $mensaje_error = $certificados['error']['mensaje'] ?? 'Error al obtener certificados';
            $codigo_error = $certificados['error']['codigo'] ?? 'EFIRMA_001';
            $tipo_error = $certificados['error']['tipo'] ?? 'EFIRMA';
            return false;
        }

        // Permisos de facturación
        $permisos_factura = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                [
                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                ],
                                [
                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                ],
                                [
                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_GENERALES"
                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(count($permisos_factura) == 0)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Variables de configuración no encontradas";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        $permisos_factura = array_reduce($permisos_factura, function($variable, $variable_arreglo)
        {
            if($variable_arreglo["TIPO_DATO"] == "boolean")
                $variable[$variable_arreglo["CLAVE"]] = filter_var($variable_arreglo["VALOR"], FILTER_VALIDATE_BOOLEAN);
            elseif($variable_arreglo["TIPO_DATO"] == "integer")
                $variable[$variable_arreglo["CLAVE"]] = intval($variable_arreglo["VALOR"]);
            elseif($variable_arreglo["TIPO_DATO"] == "decimal")
                $variable[$variable_arreglo["CLAVE"]] = floatval($variable_arreglo["VALOR"]);
            elseif($variable_arreglo["TIPO_DATO"] == "array")
                $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);
            else
                $variable[$variable_arreglo["CLAVE"]] = $variable_arreglo["VALOR"];
            return $variable;
        }, array());

        if(empty($permisos_factura["CNT_GRL_PERMISO_FACTURACION"]))
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No tienes permisos para facturar";
            $tipo_error = "PERMISOS";
            return false;
        }

        //Datos del emisor
        $datos_emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
            [
                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
            ],
            [
                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",
            ],
            [
                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000014 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$datos_emisor)
        {
            $codigo_error = "KBF-000004";
            $mensaje_error = "No se encontró el emisor para la instancia especificada.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        if(empty($id_cobro_masivo))
        {
            $codigo_error = "KBF-000005";
            $mensaje_error = "No se recibió el id del cobro masivo.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        // Cobro masivo
        $cobro_masivo = $database->get("TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
            [
                "ID_CLIENTE",
                "MONTO_TOTAL",
                "FECHA_CREACION"
            ], 
            [
                "ID" => $id_cobro_masivo,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$cobro_masivo) 
        {
            $codigo_error = "KBF-000001";
            $mensaje_error = "No se encontró el cobro masivo especificado.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;   
        }

        // VALIDACIÓN DIRECTA DESDE LA TABLA DE FACTURAS (usar ID_ORDER_VENTA)
        $factura_existente = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
            [
                "ID",
                "FOLIO_FACTURA", 
                "STATUS"
            ],
            [
                "ID_ORDEN_VENTA" => $id_cobro_masivo,
                "TIPO_FACTURA" => "I",
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000013 | " . $error_info[1];
            $mensaje_error = "Error al verificar factura existente: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($factura_existente)
        {
            $codigo_error = "KBF-000002";
            $mensaje_error = "El cobro masivo ya ha sido facturado. Folio: " . $factura_existente["FOLIO_FACTURA"];
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        // Determinar cliente
        $cliente = !empty($cobro_masivo["ID_CLIENTE"]) ? $cobro_masivo["ID_CLIENTE"] : $id_cliente;
        
        // Datos del receptor
        $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
            [
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
            ],
            [
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
            ],
            [
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cliente,
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDS-000013 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        
        $detalles = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
            [
                "[>]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID(ID_INGRESO)",
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID(ID_DETALLE_COBRO)",
                // USAR COALESCE PARA CAMPOS NULOS
                "CLAVE_PRODUCTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO, '01010101')"),
                "CLAVE_IMPUESTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE, '01')"),
                "OBJETO_IMPUESTO" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION, 'Sin objeto de impuesto')"),
                "NO_IDENTIFICACION" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU, '')"),
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS(CANTIDAD)",
                "CLAVE_UNIDAD" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA, 'H87')"),
                "UNIDAD" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE, 'Pieza')"),
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA(VALOR_UNITARIO)",
                "DESCRIPCION" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO, 'Producto')"),
                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                "IMPORTE_UNITARIO" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
                "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
                "PORCENTAJE_DESCUENTO" => Medoo\Medoo::raw("0"),
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $id_cobro_masivo,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => "0",
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS[>]" => 0,
                "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "DESC"] 
            ]
        );
    
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        } 
        else if (count($detalles) <= 0) 
        {
            $codigo_error = "KBF-000001";
            $mensaje_error = "No se encontraron productos en el cobro masivo especificado.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;   
        }

        $subtotal = 0;
        $total_impuestos_trasladados = 0;
        $impuestos_generales = [];

        foreach($detalles as &$detalle)
        {
            
            $cantidad = floatval($detalle["CANTIDAD"] ?? 0);
            $valor_unitario = floatval($detalle["VALOR_UNITARIO"] ?? 0);

            if ($cantidad <= 0 || $valor_unitario <= 0) {
                error_log("Detalle saltado por cantidad o valor inválido: cantidad=$cantidad, valor=$valor_unitario");
                continue; 
            }

            // Asegurar valores por defecto
            $detalle["CLAVE_PRODUCTO"] = $detalle["CLAVE_PRODUCTO"] ?: "01010101";
            $detalle["CLAVE_IMPUESTO"] = $detalle["CLAVE_IMPUESTO"] ?: "01";
            $detalle["CLAVE_UNIDAD"] = $detalle["CLAVE_UNIDAD"] ?: "H87";
            $detalle["UNIDAD"] = $detalle["UNIDAD"] ?: "Pieza";
            $detalle["NO_IDENTIFICACION"] = $detalle["NO_IDENTIFICACION"] ?: "";
            $detalle["DESCRIPCION"] = $detalle["DESCRIPCION"] ?: "Producto";

            if($detalle["CLAVE_IMPUESTO"] == "02")
            {
                $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                    [
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.CLAVE_IMPUESTO",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),
                    ],
                    [
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_DETALLE_COBRO"],
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    error_log("Advertencia: Error al obtener impuestos para detalle {$detalle["ID_DETALLE_COBRO"]}: " . $error_info[2]);
                    
                    $impuestos = [];
                }

                $detalle["IMPUESTOS"] = $impuestos;

                
                if(!empty($impuestos))
                {
                    $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                    $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                        return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                    }, $impuestos));
                    
                    $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                    $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);

                    $subtotal += floatval($detalle["IMPORTE"]);
                    $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                    { 
                        return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                    }), "IMPORTE"));

                    // Colocar para el XML por concepto
                    $detalle["IMPUESTOS"] = $impuestos;
                }
                else
                {
                    // Sin impuestos encontrados - tratar como exento
                    error_log("Sin impuestos para detalle {$detalle["ID_DETALLE_COBRO"]} - tratando como exento");
                    $detalle["IMPUESTOS"] = [];
                    $detalle["CLAVE_IMPUESTO"] = "01"; // Sin objeto de impuesto
                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                    $subtotal += floatval($detalle["IMPORTE"]);
                }
            }
            else 
            {
                $detalle["IMPUESTOS"] = [];
                $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                $subtotal += floatval($detalle["IMPORTE"]);
            }

            // Construcción de nodo concepto
            $producto_servicio= [
                "ClaveProdServ" => $detalle["CLAVE_PRODUCTO"],
                "Cantidad" => $detalle["CANTIDAD"],
                "ClaveUnidad" => $detalle["CLAVE_UNIDAD"],
                "Unidad" => $detalle["UNIDAD"],
                "Descripcion" => $detalle["DESCRIPCION"],
                "ValorUnitario" => $detalle["VALOR_UNITARIO"],
                "Importe" => number_format(floatval(($detalle["IMPORTE"])), 2, '.', ''),
                "Descuento" => 0,
                "ObjetoImp" => $detalle["CLAVE_IMPUESTO"],
                "NoIdentificacion" => $detalle["NO_IDENTIFICACION"],
            ];

            $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto_servicio);
            if($xml_written["response"] == "success")
            {
                $contenido_xml = $xml_written["XML"];
            }
            else
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML con el concepto.";
                $tipo_error = "XMLUpdateError";
                return false;
            }

            if(!empty($detalle["IMPUESTOS"]))
            {
                $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                if ($xml_written["response"] != "success")
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML (Impuestos concepto).";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
                $contenido_xml = $xml_written["XML"];

                $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                if ($xml_written["response"] != "success")
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML (Traslados concepto).";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
                $contenido_xml = $xml_written["XML"];

                foreach($detalle["IMPUESTOS"] as $impuesto)
                {
                    $impuesto_trasladado = [];
                    if($impuesto["IMPUESTO"] == "IVA")
                    {
                        if($impuesto["FACTOR"] == "Exento")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                        }
                        else if($impuesto["FACTOR"] == "Tasa")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                            $impuesto_trasladado["TasaOCuota"] = $impuesto["TASA_CUOTA"];
                            $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE"]), 2, '.', '');
                        }     
                    }

                    if(!empty($impuesto_trasladado))
                    {
                        // Para totales agrupados después
                        $impuestos_generales[] = $impuesto_trasladado;

                        $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                        if ($xml_written["response"] != "success")
                        {
                            $codigo_error = "XML_UPDATE_ERROR";
                            $mensaje_error = "Error al actualizar el XML (Traslado concepto).";
                            $tipo_error = "XMLUpdateError";
                            return false;
                        }
                        $contenido_xml = $xml_written["XML"];
                    }
                }
            }
        }

        // Agrupar impuestos trasladados a nivel Comprobante
        $impuestos_traladados = [];
        $valid_impuesto_tasa = false;
        $total_impuestos_trasladados = 0;

        foreach($impuestos_generales as $impuesto_agrupado)
        {
            if ($impuesto_agrupado['TipoFactor'] === 'Exento') {
                $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'];
                if (!isset($impuestos_traladados[$key])) {
                    $impuestos_traladados[$key] = [
                        "Base" => 0,
                        "Impuesto" => $impuesto_agrupado['Impuesto'],
                        "TipoFactor" => $impuesto_agrupado['TipoFactor']
                    ];
                }
                $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
            } 
            else if ($impuesto_agrupado['TipoFactor'] === 'Tasa')
            {
                $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'] . '_' . $impuesto_agrupado['TasaOCuota'];
                if (!isset($impuestos_traladados[$key])) {
                    $impuestos_traladados[$key] = [
                        "Base" => 0,
                        "Impuesto" => $impuesto_agrupado['Impuesto'],
                        "TipoFactor" => $impuesto_agrupado['TipoFactor'],
                        "TasaOCuota" => $impuesto_agrupado['TasaOCuota'],
                        "Importe" => 0
                    ];
                }
                $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                $impuestos_traladados[$key]["Importe"] += $impuesto_agrupado["Importe"];
                $total_impuestos_trasladados += $impuesto_agrupado["Importe"];
                $valid_impuesto_tasa = true;
            }
        }

        if($impuestos_traladados)
        {
            if($valid_impuesto_tasa)
                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => number_format($total_impuestos_trasladados,2,'.','')], []);
            else
                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', [], []);

            if ($xml_written["response"] != "success")
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML (Impuestos).";
                $tipo_error = "XMLUpdateError";
                return false;
            }
            $contenido_xml = $xml_written["XML"];

            $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
            $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
            if ($xml_written["response"] != "success")
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML (Traslados).";
                $tipo_error = "XMLUpdateError";
                return false;
            }
            $contenido_xml = $xml_written["XML"];

            foreach($impuestos_traladados as $impuesto_traladado)
            {
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2 . '/cfdi:Traslados', 'cfdi:Traslado', [
                    "Base" => number_format($impuesto_traladado["Base"],2,'.',''),
                    "Impuesto" => $impuesto_traladado["Impuesto"],
                    "TipoFactor" => $impuesto_traladado["TipoFactor"],
                ] + (isset($impuesto_traladado["TasaOCuota"]) ? [
                    "TasaOCuota" => $impuesto_traladado["TasaOCuota"],
                    "Importe" => number_format($impuesto_traladado["Importe"],2,'.','')
                ] : []));

                if ($xml_written["response"] != "success")
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML (Traslado).";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
                $contenido_xml = $xml_written["XML"];
            }
        }

        $total_calculado = $subtotal + $total_impuestos_trasladados;

        // Comprobante
        $comprobante =  [
            "Version" => "4.0",
            "Serie" => "NCMCG",
            "Folio" => "CM-".$id_cobro_masivo,
            "Fecha" => $fiscales["FECHA"],
            "FormaPago" => $fiscales["TIPO_PAGO"],
            "CondicionesDePago" => $fiscales["DESCRIPCION_METODO_PAGO"],
            "SubTotal" => number_format($subtotal, 2, '.', ''),
            "Descuento" => number_format(0, 2, '.', ''),
            "Moneda" => $fiscales["CLAVE_MONEDA"],
            "Total" => number_format($total_calculado, 2, '.', ''),
            "TipoDeComprobante" => $fiscales["EFECTO_COMPROBANTE"],
            "Exportacion" => $fiscales["EXPORTACION"],
            "MetodoPago" => $fiscales["METODO_PAGO"],
            "LugarExpedicion" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
        ];

        foreach ($comprobante as $clave => $valor)
        {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
            if($xml_written["response"] != "success")
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                $tipo_error = "XMLUpdateError";
                return false;
            }
            $contenido_xml = $xml_written["XML"];
        }

        // Emisor
        $emisor = [
            "Rfc" => $datos_emisor["RFC_EMISOR"],
            "Nombre" => $datos_emisor["NOMBRE_EMISOR"],
            "RegimenFiscal" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
        ];

        foreach ($emisor as $clave => $valor)
        {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);
            if($xml_written["response"] != "success")
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                $tipo_error = "XMLUpdateError";
                return false;
            }
            $contenido_xml = $xml_written["XML"];
        }

        // Receptor
        $receptor = [
            "Rfc" => $info_cliente["RFC_RECEPTOR"],
            "Nombre" => $info_cliente["NOMBRE_RECEPTOR"],
            "DomicilioFiscalReceptor" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
            "RegimenFiscalReceptor" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
            "UsoCFDI" => $info_cliente["CLAVE_USO_CFDI"],
        ];

        foreach ($receptor as $clave => $valor)
        {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);
            if($xml_written["response"] != "success")
            {
                $codigo_error = "XML_UPDATE_ERROR";
                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                $tipo_error = "XMLUpdateError";
                return false;
            }
            $contenido_xml = $xml_written["XML"];
        }

        // Verificación de timbres disponibles
        $cantidad_timbres = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES",
            [
                "CANTIDAD_TIMBRADOS",
                "ID"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000021 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(intval($cantidad_timbres["CANTIDAD_TIMBRADOS"]) <= 0)
        {
            $codigo_error = "1115";
            $mensaje_error = "No hay timbres disponibles para facturar";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        // Timbrado
        $xml_string = $contenido_xml;
        $timbrado = timbrar_cfdi_40($xml_string, $llave, $certificado, $password);

        if(isset($timbrado["response"]) && $timbrado["response"] == "error")
        {
            $codigo_error = $timbrado["codigo_error"] ?? 'TIMB_001';
            $mensaje_error = $timbrado["mensaje_error"] ?? 'Error al timbrar';
            $tipo_error = "TimbradoError";
            return false;
        }

        // Descontar timbre
        $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES",
            [
                "CANTIDAD_TIMBRADOS[-]" => 1,                                                             
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000022 | " . $error_info[1];
            $mensaje_error = "Error en la actualización". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
            
        // Bitácora timbres
        $database->insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_TIMBRADO" => $cantidad_timbres["ID"],
                "TIMBRES_ANTERIORES" => $cantidad_timbres["CANTIDAD_TIMBRADOS"],
                "TIMBRES_NUEVOS" => $cantidad_timbres["CANTIDAD_TIMBRADOS"]-1,
                "TIMBRES_MOVIMIENTO" => 1,
                "TIPO_MOVIMIENTO" => "DESCUENTO POR FACTURA DE COBRO MASIVO",
            ]                                          
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000023 | " . $error_info[1];
            $mensaje_error = "Error en la inserción". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Decodificar XML timbrado
        $xml_timbrado = base64_decode($timbrado["data"]["xml"]);
        if($xml_timbrado == false)
        {
            $codigo_error = "XML_DECODE_ERROR";
            $mensaje_error = "Error al decodificar el XML del timbrado.";
            $tipo_error = "XMLDecodeError";
            return false;
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xml_timbrado);
        if ($xml === false)
        {
            $codigo_error = "XML_PARSE_ERROR";
            $mensaje_error = "Error al parsear el XML del timbrado.";
            $tipo_error = "XMLParseError";
            return false;
        }

        $namespaces = $xml->getNamespaces(true);
        $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
        $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

        $fecha = (string) $xml->attributes()->Fecha;
        $sello = (string) $xml->attributes()->Sello;
        $version = (string) $xml->attributes()->Version;
        $certificado_attr = (string) $xml->attributes()->Certificado;
        $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
        $total_cfdi = (string) $xml->attributes()->Total;
        $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
        $no_certificado = (string) $xml->attributes()->NoCertificado;
        $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
        $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
        
        $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
        $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
        $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
        $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
        $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
        $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
        $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
        $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

        // Insertar datos de factura
        $database->insert("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
            [
                // DATOS GENERALES
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CLIENTE" => $info_cliente["ID_CLIENTE"],
                "CLAVE_METODO_PAGO" => $fiscales["METODO_PAGO"],
                "CLAVE_FORMA_PAGO" => $fiscales["TIPO_PAGO"],
                "CLAVE_MONEDA" => $fiscales["CLAVE_MONEDA"],
                "CLAVE_TIPO_DE_COMPROBANTE" => $fiscales["EFECTO_COMPROBANTE"],
                
                // EMISOR
                "RAZON_SOCIAL_EMISOR" => $datos_emisor["NOMBRE_EMISOR"],
                "RFC_EMISOR" => $datos_emisor["RFC_EMISOR"],
                "CODIGO_POSTAL_EMISOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
                "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],

                // RECEPTOR
                "RAZON_SOCIAL_CLIENTE" => $info_cliente["NOMBRE_RECEPTOR"],
                "RFC_RECEPTOR" => $info_cliente["RFC_RECEPTOR"],
                "CODIGO_POSTAL_RECEPTOR" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                "CLAVE_REGIMEN_FISCAL" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                "CLAVE_USO_CFDI" => $info_cliente["CLAVE_USO_CFDI"],

                // FACTURA
                "FECHA_EXPEDICION_FACTURA" => $fecha_timbrado,
                "LUGAR_EXPEDICION_FACTURA" => $lugar_expedicion_cfdi,

                // TIMBRADO
                "UUID" => $uuid,
                "CERTIFICADO_SAT" => $no_cert_sat, 
                "CERTIFICADO_CSD_EMISOR" => $certificado_attr,
                "SELLO_DIGITAL_CFDI" => $sello_cfdi, 
                "SELLO_DIGITAL_SAT" => $sello_sat,
                
                // OPERACION
                "SUBTOTAL" => $subtotal_cfdi,
                "TOTAL" => $total_cfdi,

                // XML crudo
                "ARCHIVO_XML_NO_TIMBRADO" => $xml_string,
                "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000026 | " . $error_info[1];
            $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_datos_factura = $database->id();

        // INSERTAR EN FACTURA 
        $database->insert("TBL_KUBOTIX_FACTURACION_FACTURA",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_COBRO_MASIVO" => $id_cobro_masivo,         
                "ID_DATOS_FACTURA" => $id_datos_factura,
                "FOLIO_FACTURA" => "CM-".$id_cobro_masivo,
                "TIPO_FACTURA" => $fiscales["EFECTO_COMPROBANTE"], // "I"
                "TICKET_GENERAL_O_ABIERTO" => "COBRO_MASIVO",
                "COMENTARIOS" => "Factura generada para cobro masivo ID: " . $id_cobro_masivo,
                "STATUS" => "Creado",
                "USUARIO_CREACION" => $USUARIO
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000027 | " . $error_info[1];
            $mensaje_error = "Error en la inserción de factura: ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $productos_cobro_masivo = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
            [
                "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => "ID"],
                "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"]
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA"
            ],
            [
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $id_cobro_masivo
            ]
        );


        $ordenes_agrupadas = [];
        foreach ($productos_cobro_masivo as $producto)
        {
            $id_orden = $producto["ID_ORDEN_SALIDA"];
            if (!isset($ordenes_agrupadas[$id_orden]))
            {
                $ordenes_agrupadas[$id_orden] = [];
            }
            $ordenes_agrupadas[$id_orden][] = $producto["ID_PRODUCTO_SALIDA"];
        }

        foreach ($ordenes_agrupadas as $id_orden => $productos_facturados) 
        {
            $productos_con_piezas = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                [
                    "[>]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID" => "ID_PRODUCTO_SALIDA"]
                ],
                [
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID",
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA",
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA",
                    "TOTAL_PIEZAS_COBRADAS" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS), 0)")
                ],
                [
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO" => 0,
                    "GROUP" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID"]
                ]
            );

            if (count($productos_con_piezas) == 0)
            {
                continue;
            }

            $total_productos = count($productos_con_piezas);
            $productos_totalmente_facturados = 0;
            $productos_parcialmente_facturados = 0;

            foreach ($productos_con_piezas as $producto)
            {
                $cantidad_esperada = floatval($producto["CANTIDAD_ENVIADA"]);
                $piezas_cobradas = floatval($producto["TOTAL_PIEZAS_COBRADAS"]);

                $estado_producto = 0;
                if ($piezas_cobradas >= $cantidad_esperada)
                {
                    $estado_producto = 1;
                    $productos_totalmente_facturados++;
                }
                elseif ($piezas_cobradas > 0)
                {
                    $estado_producto = 2;
                    $productos_parcialmente_facturados++;
                }

                $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                    [
                        "FACTURADO" => $estado_producto
                    ],
                    [
                        "ID" => $producto["ID"],
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
            }

            $estado_orden = 0;
            if ($productos_totalmente_facturados == $total_productos)
            {
                $estado_orden = 1;
            }
            elseif ($productos_totalmente_facturados > 0 || $productos_parcialmente_facturados > 0)
            {
                $estado_orden = 2;
            }

            $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                [
                    "FACTURADO" => $estado_orden
                ],
                [
                    "ID" => $id_orden,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );
        }

        // Empaquetar datos de timbrado útiles
        $timbrado["data"]["xml"] = $xml_timbrado;
        $timbrado["data"]["sello_digital_sat"] = $sello_sat;
        $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
        $timbrado["data"]["numero_certificado"] = $no_certificado;
        $timbrado["data"]["certificado_sat"] = $no_cert_sat;
        $timbrado["data"]["rfc_prov_certif"] = $rfc_prov_certif;
        $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
        $timbrado["data"]["version_timbrado"] = $version;
        $timbrado["data"]["leyenda"] = $leyenda;
        $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
        $timbrado["data"]["total"] = $total_cfdi;
        $timbrado["data"]["rfc_emisor"] = $rfc_emisor;
        $timbrado["data"]["rfc_receptor"] = $rfc_receptor;
        $timbrado["data"]["sello"] = $sello;

        return true;
    }, true);            

    if ($respuesta)                
    {
        $response = [
            "response" => "success",
            "title" => "¡Factura de cobro masivo creada!",
            "message" => $timbrado["data"]["mensaje"] ?? "Timbrado exitoso.",
            "data" => $timbrado
        ];
    }
    else 
    {                                
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {                
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/crear_factura_cobro_masivo/",
                    "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "¡No se puede generar la factura del cobro masivo!",
                "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al generar la factura del cobro masivo",
                "message" => "No se cargaron todos los datos de la factura correctamente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }   
    }

    print_r(json_encode($response));

}, $entidad . "_crear_factura_cobro_masivo_xml");
// GET CATÁLOGO DE DOCUMENTOS
$router->map('GET', "$entidad/documentos/", function () {
    global $database, $INSTANCIA;

    $documentos = $database->select(
        "TBL_KUBOTIX_FINANZAS_CATALOGO_DOCUMENTOS",
        [
            "ID_DOCUMENTO",
            "NOMBRE"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        echo json_encode([
            "response" => "error",
            "message" => $error_info[2]
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $documentos
    ]);

}, $entidad . "_get_documentos");
?>