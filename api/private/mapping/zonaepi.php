<?php

// =============== RUTA DE SERVICIOS ==================

use Aurora\System\Router;
$entidad = "private/zonaepi";

// NDC-000006 Validaciones generales
// BDC-000017 Error de base de datos (Consulta)

// ===========================================================================
// ===========================================================================
// ============================= SUPERADMIN ==================================
// ===========================================================================
// ===========================================================================

// =============== INSERT USUARIO ==================

$router->map("POST","$entidad/usuario/",function() {
   // global $insert_zonaepi_usuario, $database, $INSTANCIA, $USUARIO;
    global $database, $INSTANCIA;
    
    $json = file_get_contents("php://input");
    $superadmin = json_decode($json);

    if ($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN", ["EMAIL" => $superadmin->EMAIL, "ID_INSTANCIA" => $INSTANCIA])) {
        echo json_encode(["response" => "error", "message" => "Este correo ya está registrado."]);
        return;
    }


    // Creación de Usuario Regular (sin acceso a Superadmin ni a Parques)
    if ($superadmin->SUPERADMIN == false){
        if($database->has("TBL_SUPERADMIN_USUARIOS",["EMAIL" => $superadmin->EMAIL])){

            $usuario = $database->get("TBL_SUPERADMIN_USUARIOS",["ID"],["EMAIL" => $superadmin->EMAIL, "ACTIVO" => 1]);            

            $id = $usuario["ID"];


            if(!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id])){
                $instancia = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id]); // Se da de alta la instancia
            }

            $modulos = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO",["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]],["ID_MODULO"],Medoo\Medoo::raw("WHERE 
            TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'ALMACEN DIGITAL' 
            OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'ASIGNACIONES' 
            OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'COLABORADORES'
            OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'PARQUES'
            OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'SOLICITUDES'
            OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'CATALOGOS'
            AND TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA = $INSTANCIA")); // Se obtienen los módulos que se darán de alta

            $and = "";

            foreach ($modulos as $modulo) {
                if (!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", ["ID_INSTANCIA" => $INSTANCIA, "ID_MODULO" => $modulo["ID_MODULO"], "ID_USUARIO" => $id])) {
                    // Inserción en la tabla
                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id,
                        "ID_MODULO" => $modulo["ID_MODULO"]
                    ]);
            
                    // Agregamos la condición al array
                    $conditions[] = "ID_MODULO = " . $modulo["ID_MODULO"];
                }
            }
                        
            $and = implode(" OR ", $conditions);
            
           $vistas = $database->select("TBL_SUPERADMIN_VISTAS",["ID"], Medoo\Medoo::raw( "WHERE ($and) AND ARCHIVADO = 0 ORDER BY ID DESC")); // Se obtienen las vistas que se darán de alta

            foreach ($vistas as $key => $vista) { // Se dan de alta las vistas
                if(!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]])){

                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]]);
                    
                }                
            }
            
            $superadminAssetTrack = $database->insert("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $superadmin->NOMBRE, "APELLIDO_PATERNO" => $superadmin->APELLIDO_PATERNO, "APELLIDO_MATERNO" => $superadmin->APELLIDO_MATERNO, "EMAIL" => $superadmin->EMAIL, "ID_PARQUE" => $superadmin->ID_PARQUE]);

            $response["response"] = "success";                
        }
        else{
            
            // Se da de alta el usuario para que pueda ingresar al panel

                $nombre = $superadmin->NOMBRE." ".$superadmin->APELLIDO_PATERNO." ".$superadmin->APELLIDO_MATERNO;
                $usuario = $superadmin->NOMBRE." ".$superadmin->APELLIDO_PATERNO;                    

                $response["data"] = $database->insert("TBL_SUPERADMIN_USUARIOS",["NOMBRE" => $nombre, "USUARIO" => $usuario,"EMAIL" => $superadmin->EMAIL, "PASSWORD" => "$2y$10$"."ATDBvaR.f1A1dRP7q054heEeH6/9wqXrjm98BTOnmDBN.xYrSok.C"]); // Se inserta el nuevo usuario para ingresar al Panel

                    $id = $database->id(); // ID del usuario en SUPERADMIN_USUARIOS

                    $instancia = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id]); // Se da de alta la instancia
                    $modulos = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO",["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]],["ID_MODULO"],Medoo\Medoo::raw("WHERE 
                    TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'ALMACEN DIGITAL' 
                    OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'ASIGNACIONES' 
                    OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'COLABORADORES'
                    OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'PARQUES'
                    OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'SOLICITUDES'
                    OR TBL_SUPERADMIN_MODULOS.NOMBRE LIKE 'CATALOGOS'
                    AND TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA = $INSTANCIA")); // Se obtienen los módulos que se darán de alta
                    $and = "";
                    foreach ($modulos as $key => $modulo) { // Se dan de alta los módulos
                        $count = count($modulos);
                        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_MODULO" => $modulo["ID_MODULO"]]); 
                        if ($key != $count-1){
                            $and .= " ID_MODULO = ". $modulo["ID_MODULO"]. " OR ";
                        }
                        else{
                            $and .= " ID_MODULO = ". $modulo["ID_MODULO"];
                        }                             
                    }               
                    $vistas = $database->select("TBL_SUPERADMIN_VISTAS",["ID"], Medoo\Medoo::raw( "WHERE ($and) AND ARCHIVADO = 0 ORDER BY ID DESC")); // Se obtienen las vistas que se darán de alta
                    foreach ($vistas as $key => $vista) { // Se dan de alta las vistas
                        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]]);
                    }

            // Se da de alta el usuario para que pueda tener parques asignados

                $database->insert("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $superadmin->NOMBRE, "APELLIDO_PATERNO" => $superadmin->APELLIDO_PATERNO, "APELLIDO_MATERNO" => $superadmin->APELLIDO_MATERNO, "EMAIL" => $superadmin->EMAIL, "ID_PARQUE" => $superadmin->ID_PARQUE]);
                                    
                $response["response"] = "success";                    
        }
    }
    // Creación de Usuario Superadmin
    else{
        if($database->has("TBL_SUPERADMIN_USUARIOS",["EMAIL" => $superadmin->EMAIL])){

            $usuario = $database->get("TBL_SUPERADMIN_USUARIOS",["ID"],["EMAIL" => $superadmin->EMAIL, "ACTIVO" => 1]);

            $id = $usuario["ID"];

            if(!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id])){
                $instancia = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id]); // Se da de alta la instancia
            }

            $modulos = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO",["ID_MODULO"],["ID_INSTANCIA" => $INSTANCIA]); // Se obtienen los módulos que se darán de alta

            $and = "";

            foreach ($modulos as $modulo) {
                if (!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", ["ID_INSTANCIA" => $INSTANCIA, "ID_MODULO" => $modulo["ID_MODULO"], "ID_USUARIO" => $id])) {
                    // Inserción en la tabla
                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id,
                        "ID_MODULO" => $modulo["ID_MODULO"]
                    ]);
            
                    // Agregamos la condición al array
                    $conditions[] = "ID_MODULO = " . $modulo["ID_MODULO"];
                }
            }
                        
            $and = implode(" OR ", $conditions);
            
            $vistas = $database->select("TBL_SUPERADMIN_VISTAS",["ID"], Medoo\Medoo::raw( "WHERE ($and) AND ARCHIVADO = 0 ORDER BY ID DESC")); // Se obtienen las vistas que se darán de alta
            

            foreach ($vistas as $key => $vista) { // Se dan de alta las vistas
                if(!$database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]])){

                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]]);
                    
                }                
            }

            $$superadminAssetTrack = $database->insert("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $superadmin->NOMBRE, "APELLIDO_PATERNO" => $superadmin->APELLIDO_PATERNO, "APELLIDO_MATERNO" => $superadmin->APELLIDO_MATERNO, "EMAIL" => $superadmin->EMAIL, "ID_PARQUE" => $superadmin->ID_PARQUE]);

            $response["response"] = "success";                
        }
        else{
            
            // Se da de alta el usuario para que pueda ingresar al panel

                $nombre = $superadmin->NOMBRE." ".$superadmin->APELLIDO_PATERNO." ".$superadmin->APELLIDO_MATERNO;
                $usuario = $superadmin->NOMBRE." ".$superadmin->APELLIDO_PATERNO;

                $response["data"] = $database->insert("TBL_SUPERADMIN_USUARIOS",["NOMBRE" => $nombre, "USUARIO" => $usuario,"EMAIL" => $superadmin->EMAIL, "PASSWORD" => "$2y$10$"."ATDBvaR.f1A1dRP7q054heEeH6/9wqXrjm98BTOnmDBN.xYrSok.C"]); // Se inserta el nuevo usuario para ingresar al Panel

                    $id = $database->id(); // ID del usuario en SUPERADMIN_USUARIOS

                    $instancia = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id]); // Se da de alta la instancia
                    $modulos = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO",["ID_MODULO"],["ID_INSTANCIA" => $INSTANCIA]); // Se obtienen los módulos que se darán de alta
                    $and = "";
                    foreach ($modulos as $key => $modulo) { // Se dan de alta los módulos
                        $count = count($modulos);
                        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_MODULO" => $modulo["ID_MODULO"]]); 
                        if ($key != $count-1){
                            $and .= " ID_MODULO = ". $modulo["ID_MODULO"]. " OR ";
                        }
                        else{
                            $and .= " ID_MODULO = ". $modulo["ID_MODULO"];
                        }                             
                    }               
                    $vistas = $database->select("TBL_SUPERADMIN_VISTAS",["ID"], Medoo\Medoo::raw( "WHERE ($and) AND ARCHIVADO = 0 ORDER BY ID DESC")); // Se obtienen las vistas que se darán de alta
                    foreach ($vistas as $key => $vista) { // Se dan de alta las vistas
                        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id, "ID_VISTA" => $vista["ID"]]);
                    }

            // Se da de alta el usuario para que pueda tener parques asignados

                $database->insert("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $superadmin->NOMBRE, "APELLIDO_PATERNO" => $superadmin->APELLIDO_PATERNO, "APELLIDO_MATERNO" => $superadmin->APELLIDO_MATERNO, "EMAIL" => $superadmin->EMAIL, "ID_PARQUE" => $superadmin->ID_PARQUE]);
                                    
                $response["response"] = "success";                    
        }
    }


    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    print_r(json_encode($response));
}, $entidad."insert_zonaepi_usuario_");

// ================ GET SINGLE USUARIO =================

$router->map( 'GET', "$entidad/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_zonaepi_usuario = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["data"] = $get_single_zonaepi_usuario;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del usuario.";
        $response["message"] = ["No se pudo obtener la información del usuario: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    print_r(json_encode($response));
}, $entidad."get_single_zonaepi_usuario_");

// ================ UPDATE USUARIO=================

$router->map( 'PUT', "$entidad/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $superadmin = json_decode($json);

    // Se actualiza la info en Superadmin Zonaepi

    $response["zonaepi"] = $database->update("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["NOMBRE" => $superadmin->NOMBRE, "APELLIDO_PATERNO" => $superadmin->APELLIDO_PATERNO, "APELLIDO_MATERNO" => $superadmin->APELLIDO_MATERNO, "EMAIL" => $superadmin->EMAIL, "ID_PARQUE" => $superadmin->ID_PARQUE],["ID_INSTANCIA" => $INSTANCIA,"ID"=>$superadmin->ID]);

    // Se actualiza la info en Superadmin Usuarios

    $response["superadmin"] = $database->update("TBL_SUPERADMIN_USUARIOS",["EMAIL" => $superadmin->EMAIL],["ID_INSTANCIA" => $INSTANCIA,"EMAIL"=>$superadmin->EMAIL_BACKUP]);

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["response"] = "success";        
    print_r(json_encode($response));
}, $entidad."update_zonaepi_usuario_");

// ================ BUSCAR USUARIOS =================

$router->map( 'GET', "$entidad/buscar/usuarios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $total = $database->count("TBL_CUSTOM_ZONAEPI_SUPERADMIN", "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_SUPERADMIN.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.APELLIDO_PATERNO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.APELLIDO_MATERNO LIKE '%$busqueda%')
            AND TBL_CUSTOM_ZONAEPI_SUPERADMIN.ARCHIVADO = 0
            AND TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID_INSTANCIA = $INSTANCIA
            ORDER BY TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID DESC
            LIMIT $limit OFFSET $offset" )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN", "*",
    Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_SUPERADMIN.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.APELLIDO_PATERNO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_SUPERADMIN.APELLIDO_MATERNO LIKE '%$busqueda%')
        AND TBL_CUSTOM_ZONAEPI_SUPERADMIN.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID_INSTANCIA = $INSTANCIA
        ORDER BY TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID DESC
        LIMIT $limit OFFSET $offset" )
    );

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."buscar_usuarios_");


// =============== UPDATE PERMISOS SUPERADMIN =============

$router->map( 'POST', "$entidad/update_permisos_superadmin/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $json = file_get_contents("php://input");
    $superadmin = json_decode($json);

    $response["data"] = $superadmin;
    $response["response"] = $superadmin->PARQUES;

    foreach($superadmin->PARQUES as $key => $super){

        if($super->CHECKED == true) { 

                if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_INSTANCIA" => $INSTANCIA,"ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID, "ARCHIVADO" => 1])){
                    $update = $database->update("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ARCHIVADO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID]);
                }
                elseif ($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID, "ARCHIVADO" => 0])){

                }
                else{
                    $update = $database->insert("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID]);
                }    

        }
        elseif($super->CHECKED == false){

            if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID, "ARCHIVADO" => 0])){
                $update = $database->update("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $superadmin->ID, "ID_PARQUE" => $super->ID]);
            }  

        }

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
        }

    }
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
    }
    $response["message"] = "success";
    print_r(json_encode($response));
}, $entidad."update_permisos_superadmin_");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// =========================== ASIGNACIONES ==================================
// ===========================================================================
// ===========================================================================

// =================== INSERT ASIGNACION EPP/EPC TECNICO ===================

$router->map( 'POST', "$entidad/insert_asignacion_eppepc_tecnico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response["response"] = "success";

    $json = file_get_contents("php://input");
    $infoAsignacion = json_decode($json);

    $eppepc = $infoAsignacion->EPPEPC;
    $asig = $infoAsignacion->ASIG; 
    
    $consumible = false;

    $checkConsumible = $database->get("TBL_CUSTOTBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION_CATEGORIAS","NOMBRE",["ID" => $asig]);

    if($checkConsumible == 'Equipo de Protección Colectiva'){
        $consumible = true;
    }

    foreach ($eppepc as $key => $epp) {            
        if ($consumible){

            $data = $database->insert("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                [
                    "ID_INSTANCIA"=>$INSTANCIA,
                    "ID_PARQUE"=>$infoAsignacion->ID_PARQUE,
                    "ID_TECNICO"=>$infoAsignacion->ID_TECNICO,
                    "ID_EQUIPO_PROTECCION"=>$epp->ID,
                    "NOMBRE_PROYECTO"=>$infoAsignacion->NOMBRE_PROYECTO,
                    "FECHA_INICIO"=>$infoAsignacion->FECHA_INICIO,
                    "FECHA_FIN"=>$infoAsignacion->FECHA_FIN,
                    "USUARIO_CREACION"=>$USUARIO
                ]
            );

        }
   
        else {

            $data = $database->insert("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                [
                    "ID_INSTANCIA"=>$INSTANCIA,
                    "ID_PARQUE"=>$infoAsignacion->ID_PARQUE,
                    "ID_TECNICO"=>$infoAsignacion->ID_TECNICO,
                    "ID_EQUIPO_PROTECCION"=>$epp->ID,
                    "NOMBRE_PROYECTO"=>$infoAsignacion->NOMBRE_PROYECTO,
                    "USUARIO_CREACION"=>$USUARIO
                ]
            );
            
        }    

        //if ($database->error()[1] > 0) {
        //    $response = ["response"=>"error", "message"=>"No se insertaron registros", "error"=>$database->error()[2]];
        //}

        $fechaServicio = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", "PUESTA_SERVICIO", [
            "ID" => $epp->ID,
            "ID_INSTANCIA" => $INSTANCIA
        ]);
       
        if (empty($fechaServicio) || $fechaServicio === '0000-00-00') {
       
            $data = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
            [
                "ESTADO"=>'asignado',
                "PUESTA_SERVICIO"=> date('Y-m-d')
            ],
            [
                "ID"=>$epp->ID,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );
    }   
        else {
        $data = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
            [
            "ESTADO" => 'asignado',
           
            ], 
            [
            "ID" => $epp->ID,
            "ID_INSTANCIA" => $INSTANCIA
             ]
        );
    }
        if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>"No se insertaron registros", "error"=>$database->error()[2]];
        }
    }

    print_r(json_encode($response));
}, $entidad."insert_asignacion_eppepc_tecnico_");

// ================ GET ALL ASIGNACIONES =================

$router->map( 'GET', "$entidad/get_all_asignaciones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $fecha = $_REQUEST['f'];
    $tecnico = $_REQUEST['t'];

    $and_fecha = "";
    $and_tecnico = "";

    if ($fecha != 'null' && $fecha != "") {
        $and_fecha = "AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION  LIKE '%$fecha%'";            
    }
    if ($tecnico != 'null' && $tecnico != '') {
        $and_tecnico = "AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO = '$tecnico'";           
    }

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $select = "TBL_CUSTOM_ZONAEPI_ASIGNACIONES";
    $join = [
             "[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"],
             "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS" => ["ID_EQUIPO_CONSUMIBLE" => "ID"], 
             "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"],   
             "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]
            ];
    $from = ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS",    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE", "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.COMENTARIOS_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION", "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.USUARIO_CREACION(CREADOR)", "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)",
            "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(NOMBRE_TEC)","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE(NOMBRE_G)","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA(MARCA_G)","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO(MODELO_G)", "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.CANTIDAD",
        ];
    $where = ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE" => $colabParqueId,"TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO" => 0, "LIMIT" => $limit];      
    
    $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
    $and_fecha
    $and_tecnico
    ORDER BY TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID DESC
    LIMIT $limit OFFSET $offset" ));

    $total = $database->count($select, $join, "*", Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
    $and_fecha
    $and_tecnico
    ORDER BY TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID DESC" ));

    // $response["last"] = $database->last();

    
    $response["response"] = "ok";
    $response["data"] = $results;        
    $response["total"] = $total;                

    print_r(json_encode($response));

}, $entidad."get_all_asignaciones_");

// =========== GET ASIGNACIONES BY COLABORADOR =============

$router->map( 'GET', "$entidad/get_asignaciones_by_colaborador/", function(){
    global $database, $INSTANCIA;
    $tecnicoID = $_REQUEST["tecnico"];
    $asignaciones = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                        [
                                            "[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]
                                        ],
                                        [
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_EQUIPO_PROTECCION",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_EQUIPO_CONSUMIBLE",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.CANTIDAD",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.NOMBRE_PROYECTO",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.COMENTARIOS_DEVOLUCION",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_DEVOLUCION",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO",
                                            "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(NOMBRE_PARQUE)",
                                            "TBL_CUSTOM_ZONAEPI_PARQUE.TIPO"
                                        ],        
                                        [
                                            "ID_TECNICO" => $tecnicoID, 
                                            "STATUS" => "activa",
                                            "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0,
                                            "TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA,
                                        ]
                                    );

    $response["last"] = $database->last();

    
    foreach($asignaciones as $key => $asig){
        if($asig["ID_EQUIPO_PROTECCION"]){
            $asignaciones[$key]["equipo"] = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $asig["ID_EQUIPO_PROTECCION"]]);
        }
        elseif($asig["ID_EQUIPO_CONSUMIBLE"]){
            $asignaciones[$key]["equipo"] = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $asig["ID_EQUIPO_CONSUMIBLE"]]);
        }

    }

    $tecnico = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO", "*", ["ID" => $tecnicoID, "ID_INSTANCIA" => $INSTANCIA]);

    $response["asignaciones"] = $asignaciones;
    $response["tecnico"] = $tecnico;

    print_r(json_encode($response));
}, $entidad."get_asignaciones_by_colabordaro");

// =============== BUSCAR ASIGNACIONES ==================

$router->map( 'GET', "$entidad/buscar/asignaciones/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $and_fecha = "";
    $and_tecnico = "";
    if ($_REQUEST['f']) {
        $and_fecha = "AND FECHA_INICIO = '" . $_REQUEST['f'] . "'";
    }
    if($_REQUEST['t'] != null && $_REQUEST['t'] != "null"){
        $and_tecnico = "AND ID_TECNICO = '" . $_REQUEST['t'] ."'";
    }                    

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $total = $database->count("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", [ "[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"],
    "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS" => ["ID_EQUIPO_CONSUMIBLE" => "ID"], 
    "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"],   
    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE LIKE '%$busqueda%')
            AND ($and)
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
            $and_fecha 
            $and_tecnico" )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", ["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"],
    "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS" => ["ID_EQUIPO_CONSUMIBLE" => "ID"], 
    "[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"],   
    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.COMENTARIOS_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION", "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.USUARIO_CREACION(CREADOR)",
    "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(NOMBRE_TEC)","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE(NOMBRE_G)","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA(MARCA_G)","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO(MODELO_G)", "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.CANTIDAD"],
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE LIKE '%$busqueda%')
        AND ($and)
        AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
            $and_fecha
            $and_tecnico
            ORDER BY TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID DESC
            LIMIT $limit OFFSET $offset" )
    );
    
    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    $response["last"] = $database->last();
    // $response["buscar"] = $busqueda;        

    print_r(json_encode($response));

}, $entidad."buscar_asignaciones");

// ===================== BUSCAR POR ASIGNACION =================

$router->map('GET', "$entidad/buscar_por_asignacion/", function(){
    global $database, $INSTANCIA;
    $tecnicoID = $_REQUEST["tecnico"];
    $fc = $_REQUEST["fc"];

    $asignacion = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_TECNICO" => $tecnicoID, "FECHA_CREACION" => $fc]);
    foreach($asignacion as $key => $asig){
        if($asig["ID_EQUIPO_PROTECCION"]){
            $asignacion[$key]["equipo"] = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $asig["ID_EQUIPO_PROTECCION"]]);
        }
        else if($asig["ID_EQUIPO_CONSUMIBLE"]){
            $asignacion[$key]["equipo"] = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $asig["ID_EQUIPO_CONSUMIBLE"]]);
        }        
    }
    $tecnico = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO", "*", ["ID_INSTANCIA" => $INSTANCIA,  "ID" => $tecnicoID]);
       
    $response["asignacion"] = $asignacion;
    $response["tecnico"] = $tecnico;
    print_r(json_encode($response));
}, $entidad."buscar_por_asignacion");

// ================ VERIFICAR CADUCIDAD ASIGNACIONES EQUIPOS PROTECCION =================

$router->map( 'GET', "$entidad/check_caducidad_eppepc/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION";
    $from = "*";
    $where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];

    $results = $database->select($select, $from, $where);
    foreach ($results as $key => $equipo) {            
        if ($equipo["ESTADO"] == "asignado" && $equipo["EPPEPC"] == 2) {

            $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES","FECHA_FIN",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION"=>$equipo["ID"],"ARCHIVADO"=>0,"STATUS"=>"activa"]);    
            $fechaActual = date('Y-m-d');     

            if($fechaActual > $fechaAsign){                
                $data = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                    [
                        "ESTADO"=>'por devolver'
                    ],
                    [
                        "ID"=>$equipo["ID"],
                        "ID_INSTANCIA" => $INSTANCIA, 
                    ]
                );
            }
        }
    }
    $results = $database->select($select, $from, $where);
    $response["response"] = "ok";
    $response["data"] = $results;

    print_r(json_encode($response));

}, $entidad."check_caducidad_eppepc_");

//servicio para 'necesita revision'

$router->map('GET', "$entidad/check_necesita_revision_eppepc/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION";
    $from = "*";
    $where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];

    // Obtener los equipos de protección de la base de datos
    $results = $database->select($select, $from, $where);
    
    foreach ($results as $key => $equipo) {            
        $fechaInsp = $equipo["PROXIMA_INSPECCION"];    
        $fechaActual = date('Y-m-d');     

        // Si la fecha actual es mayor a la fecha de la próxima inspección, se necesita revisión unicamente afectara a DISPONIBLE y ASIGNADO
        if ($fechaActual > $fechaInsp) {
            $data = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                [
                    "ESTADO" => 'necesita revision'
                ],
                [
                    "ID" => $equipo["ID"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ESTADO[!]" => ['no utilizable', 'baja', 'mantenimiento', 'extraviado']
                ]
            );
        }
    }

    $results = $database->select($select, $from, $where);

    $response["response"] = "ok";
    $response["data"] = $results;

    print_r(json_encode($response));

}, $entidad."check_necesita_revision_eppepc_");

// ================ BUSCAR ASIGNACIONES DE TECNICO  =================

$router->map( 'GET', "$entidad/search_asignaciones_tecnico/", function(){
    global $database, $INSTANCIA;
    $tecnico = $_REQUEST["idTec"];
    $asignaciones = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                    [
                                        "[><]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"]
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID(ID_EQUIPO)",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE",
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID",
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.NOMBRE_PROYECTO",
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO",
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION"
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO" => $tecnico,
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS" => "activa",
                                        "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO" => 0
                                    ]
                                );
    $response = $asignaciones;
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."search_asignaciones_tecnico_");

// ================ DEVOLVER EQUIPO DE PROTECCION =================

$router->map( 'PUT', "$entidad/devolver_equipo/", function(){
    global $database, $USUARIO, $INSTANCIA;
    $json = file_get_contents("php://input");
    $devolucion = json_decode($json);
    // var_dump($devolucion->ID);
    $response["response"] = "success";
    foreach ($devolucion as $key => $value) {
                $database->update("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                    [
                        "STATUS"=>'devuelta',
                        "COMENTARIOS_DEVOLUCION"=>$value->COMENTARIO,
                        "FECHA_DEVOLUCION"=>$value->FECHA_DEVOLUCION
                    ],
                    [
                        "ID"=>$value->ID,
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
                $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                    [
                        "ESTADO"=>'disponible'
                    ],
                    [
                        "ID"=>$value->ID_EQUIPO,
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>$database->error()[2]];
        }
    }


    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }    
    $response["last"] = $database->last();
    print_r(json_encode($response));
}, $entidad."devolver_equipo_");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// =========================== MANTENIMIENTO =================================
// ===========================================================================
// ===========================================================================

// ================ MANDAR EQUIPO A MANTENIMIENTO =================

$router->map( 'PUT', "$entidad/mandar_mantenimiento/", function(){
    global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA, $USUARIO;

        $select = "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION";
    $from = "*";
    $where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
    $json = file_get_contents("php://input");
    $accion = json_decode($json);

    $fecha_actual = date('Y-m-d'); // Fecha actual en formato YYYY - MM - DD
    $futureDate=date('Y-m-d', strtotime('+1 year')); // Fecha = hoy dentro de un año

    if ($accion->ACCION == "envio a mantenimiento"){ // Envio de equipo a mantenimiento

        if ($database->has("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ID" => $accion->ID, "ID_INSTANCIA" => $INSTANCIA, "ESTADO" => "asignado"])){ 
            // Si el equipo se encuentra asignado, se notifica al colaborador para que lo regrese
            $select = "TBL_CUSTOM_ZONAEPI_ASIGNACIONES"; $from = ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO"]; $where = ["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION" => $accion->ID, "STATUS" => "activa"]; $where["ORDER"] = ["ID" => "DESC"];
            $colaborador = $database->get($select,$from, $where);
            $colaboradorInfo = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO", ["NOMBRE", "EMAIL"],["ID" => $colaborador, "ID_INSTANCIA" => $INSTANCIA]);
            $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["NOMBRE","MARCA","MODELO","NUMERO_SERIE"],["ID"=> $accion->ID, "ID_INSTANCIA" => $INSTANCIA]);

            
            $additional_variables = [
                "nombre"=>$colaboradorInfo["NOMBRE"],
                "epp"=>$epp["NOMBRE"]
            ];

            $body = [
                'Messages' => [
                [
                    'From' => [
                    'Email' =>"no-responder@clevercloudapp.com",
                    'Name' => "Zona Epi"
                    ],
                    'To' => [
                    [
                        'Email' => $colaboradorInfo["EMAIL"],
                        'Name' => $colaboradorInfo["NOMBRE"]
                    ]
                    ],
                    'TemplateID' => 4768262,
                    'TemplateLanguage'=> true,
                    'Subject' => "Zona Epi - Retorno de Equipo para Mantenimiento",
                    'Variables' => $additional_variables

                ]
                ]
            ];

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $statusEmail = $email_result->getData();
        }
        $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["NOMBRE","MARCA","MODELO","NUMERO_SERIE"],["ID"=> $accion->ID, "ID_INSTANCIA" => $INSTANCIA]);
        $proveedor = $database->get("TBL_CUSTOM_ZONAEPI_PROVEEDORES","*", [ "ID_INSTANCIA" => $INSTANCIA, "ID" => $accion->PROVEEDOR, "ARCHIVADO" => 0 ]);

        $equiposHTML = "
            <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>
                <thead>
                    <tr style='background-color: #f2f2f2;'>
                        <th>Equipo</th>
                        <th>Modelo</th>
                        <th>Número de Serie</th>
                        <th>Fecha de Retorno</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>";

        if ($epp) {
            $equiposHTML .= "
            <tr>
                <td>".htmlspecialchars($epp["NOMBRE"])."</td>
                <td>".htmlspecialchars($epp["MODELO"])."</td>
                <td>".htmlspecialchars($epp["NUMERO_SERIE"])."</td>
                <td>".htmlspecialchars($accion->FECHA_DEVOLUCION)."</td>
                <td>".htmlspecialchars($accion->OBSERVACIONES)."</td>
            </tr>";
        }

        $equiposHTML .= "</tbody></table>";
            
        $template = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreplay@clevercloud.mx',
                        'Name' => 'ENEL'
                       ],
                    'To' => [
                        [
                            'Email' => $proveedor["EMAIL"],
                            'Name' => $proveedor["RAZON_SOCIAL"]
                        ]
                    ],
                    'TemplateID' => 6759297,
                    'TemplateLanguage' => true,
                            'Subject' => "Equipos enviados a Mantenimiento",
                            'Variables' => [
                                "enlace" => "https://clevercloudapp.com/login/",
                                "descripcion" => 
                                "
                                    <html>
                                        <head>
                                            <style>
                                                body { font-family: Arial, sans-serif;  font-size: 12px;}
                                                .container { padding: 20px; }
                                                h2 { color: #1b64b8; }
                                                table { width: 100%; border-collapse: collapse; }
                                                th { background-color: rgba(219, 235, 255, 0.962); text-align: left; }
                                                td, th { padding: 8px; border: 1px solid #ddd; }
                                                .footer { margin-top: 20px; font-size: 9px !important; color: #666; }
                                                th{ text-align: left; font-size: 10px; }
                                                td{font-size: 10px; text-align: left;}
                                                h2{
                                                    width: 100%;
                                                    border-bottom: 3px solid #1b64b8;
                                                    text-align: center;
                                                    padding-bottom: 9px;
                                                }
                                            </style>
                                        </head>
                                        <body>
                                            <div class='container'>
                                                <h2>Notificación de Mantenimiento de Equipos</h2>
                                                <p>Estimado(a) <strong>".htmlspecialchars($proveedor["RAZON_SOCIAL"])."</strong>,</p>
                                                <p>Le informamos que los siguientes equipos de protección han sido enviados a mantenimiento:</p>
                                                    
                                                ".$equiposHTML."
                                                    
                                                <p>Por favor, proceda con el mantenimiento programado lo antes posible.</p>
                                                    
                                                <div class='footer'>
                                                    <p>Este es un mensaje automático, por favor no responda a este correo.</p>
                                                    <p>© " . date('Y') . " ENEL. Todos los derechos reservados.</p>
                                                </div>
                                            </div>
                                        </body>
                                    </html>
                             ",
                        ]
                    ]
                ]
            ];

        $email_result_v2 = $mailjet->post($mailjet_resources::$Email, ['body' => $template]);
        $response_data = $email_result_v2->getData();

        $mantenimiento = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ESTADO" => "mantenimiento", "FECHA_DEVOLUCION" => $accion->FECHA_DEVOLUCION],["ID" => $accion->ID, "ID_INSTANCIA" => $INSTANCIA]); //Cambiar status a MANTENIMIENTO
        $dataBitacora = [ "ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "COMENTARIOS" => $accion->OBSERVACIONES, "TIPO_MOVIMIENTO" => "mantenimiento", "USUARIO_CREACION" => $USUARIO, "ID_PROVEEDOR" => $accion->PROVEEDOR, "FECHA_MOVIMIENTO" => $fecha_actual];
        
        if ($accion->ARCHIVO) {
            $dataBitacora["NOMBRE_ARCHIVO"] = $accion->NOMBRE_ARCHIVO;
            $dataBitacora["ARCHIVO"] = $accion->ARCHIVO;
        }
        
        $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", $dataBitacora);
        $ultimo_id = $database->id();
        
        $nuevo_equipo = $database->insert("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO", [ "ID_BITACORA_MANTENIMIENTO" => $ultimo_id, "ESTATUS" => "pendiente", "FOLIO" => $accion->FOLIO, "USUARIO_CREACION" => $USUARIO ]);
    }
    elseif ($accion->ACCION == "retorno mantenimiento"){ // Retorno de equio de mantenimientos
        $mantenimiento = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ESTADO" => "disponible", "PROXIMA_INSPECCION" => $futureDate],["ID" => $accion->ID, "ID_INSTANCIA" => $INSTANCIA]);

        if($accion->ARCHIVO){
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "retorno de mantenimiento", "COMENTARIOS" => $accion->OBSERVACIONES, "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual, "NOMBRE_ARCHIVO" => $accion->NOMBRE_ARCHIVO, "ARCHIVO" => $accion->ARCHIVO]); // Registrar en la bitacora
        }
        else{
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "retorno de mantenimiento", "COMENTARIOS" => $accion->OBSERVACIONES, "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual]); // Registrar en la bitacora
        }
    }


    elseif ($accion->ACCION == "no utilizable") { // Cambiar estado a no utilizable
        $mantenimiento = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", ["ESTADO" => "no utilizable"], ["ID" => $accion->ID, "ID_INSTANCIA" => $INSTANCIA]);
    
        if ($accion->ARCHIVO) {
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "no utilizable", "COMENTARIOS" => $accion->OBSERVACIONES, "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual, "NOMBRE_ARCHIVO" => $accion->NOMBRE_ARCHIVO, "ARCHIVO" => $accion->ARCHIVO]);
        } else {
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "no utilizable", "COMENTARIOS" => $accion->OBSERVACIONES, "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual]);
        }
    }


    elseif ($accion->ACCION == "baja de equipo"){ // Baja de equipo al regresar de mantenimiento            
        $mantenimiento = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ESTADO" => "baja de equipo", "ARCHIVADO" => 1],["ID" => $accion->ID, "ID_INSTANCIA" => $INSTANCIA,]);
        if($accion->ARCHIVO){
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "baja de equipo", "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual, "COMENTARIOS" => $accion->OBSERVACIONES ,"NOMBRE_ARCHIVO" => $accion->NOMBRE_ARCHIVO, "ARCHIVO" => $accion->ARCHIVO]); // Registrar en la bitacora
        }
        else{
            $bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO" => $accion->ID, "TIPO_MOVIMIENTO" => "baja de equipo", "USUARIO_CREACION" => $USUARIO, "FECHA_MOVIMIENTO" => $fecha_actual, "COMENTARIOS" => $accion->OBSERVACIONES]); // Registrar en la bitacora
        }
    }

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
    }
    $response = $mantenimiento;
    print_r(json_encode($response));
}, $entidad."mandar_mantenimiento_");



//manda equipo a no utilizable




// ================ GET BITACORA MANTENIMIENTO =================

$router->map( 'GET', "$entidad/get_bitacora_mantenimiento/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $fecha = $_REQUEST['f'];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $select = "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO";
    $join = ["[>]TBL_CUSTOM_ZONAEPI_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],"[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO" => "ID"]];
    $from = ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.NOMBRE_ARCHIVO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.TIPO_MOVIMIENTO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.FECHA_MOVIMIENTO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS", "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_EQUIPO", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE" ,"TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE", "TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL"];
    $where = ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO" => 0, "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE" => $colabParqueId, "LIMIT" => $limit];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID" => "DESC"];

    if($fecha){

        $fecha = strval($fecha);
        $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.FECHA_MOVIMIENTO = '$fecha'
        ORDER BY TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID DESC
        LIMIT $limit OFFSET $offset" ));

        $total = $database->count($select, $join, "*", Medoo\Medoo::raw( "WHERE ($and)
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.FECHA_MOVIMIENTO = '$fecha'
        ORDER BY TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID DESC
        LIMIT $limit OFFSET $offset" ));
        
    }
    else{
        $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
        ORDER BY TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID DESC
        LIMIT $limit OFFSET $offset" ));

        $total = $database->count($select, $join, "*", Medoo\Medoo::raw( "WHERE ($and)
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
        ORDER BY TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID DESC
        LIMIT $limit OFFSET $offset" ));
        
    }

    foreach($results as $key => $bitacora) {
        $asignacion = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", [
            "ID_TECNICO"
        ], [
            "ID_EQUIPO_PROTECCION" => $bitacora["ID_EQUIPO"],
            "ARCHIVADO" => 0,
            "STATUS" => "activa",
            "ORDER" => ["ID" => "DESC"]
        ]);
        
        if($asignacion && isset($asignacion["ID_TECNICO"])) {
            $tecnico = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO", [
                "NOMBRE", 
                "PLANTA"
            ], [
                "ID" => $asignacion["ID_TECNICO"]
            ]);

            $parque = $database->get("TBL_CUSTOM_ZONAEPI_PARQUE", [
                "NOMBRE", 
            ], [
                "ID" => $bitacora["ID_PARQUE"],
                "ARCHIVADO" => 0,
                "ID_INSTANCIA" => $INSTANCIA
            ]);
            
            if($tecnico) {
                $results[$key]["NOMBRE_TECNICO"] = $tecnico["NOMBRE"];
                $results[$key]["PLANTA_TECNICO"] = $tecnico["PLANTA"];
                $results[$key]["NOMBRE_PARQUE"] = $parque["NOMBRE"];
            }
        } else {
            $results[$key]["NOMBRE_TECNICO"] = null;
            $results[$key]["PLANTA_TECNICO"] = null;
            $results[$key]["NOMBRE_PARQUE"] = null;
        }
    }

    unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados

    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_bitacora_mantenimiento_");

// =============== BUSCAR EN BITACORA MANTENIMIENTO ==================

$router->map( 'GET', "$entidad/buscar/bitacora_mantenimiento/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $and_fecha = "";
    if ($_REQUEST['f']) {
        $and_fecha = "AND FECHA_MOVIMIENTO = '" . $_REQUEST['f'] . "'";
    }

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $total = $database->count("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", ["[>]TBL_CUSTOM_ZONAEPI_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],"[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO" => "ID"]], "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.TIPO_MOVIMIENTO LIKE '%$busqueda%')
            AND ($and)
            AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
            AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
            $and_fecha " )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", ["[>]TBL_CUSTOM_ZONAEPI_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],"[>]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO" => "ID"]], ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.TIPO_MOVIMIENTO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.FECHA_MOVIMIENTO","TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO", "TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL"],
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.TIPO_MOVIMIENTO LIKE '%$busqueda%')
        AND ($and)
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA = $INSTANCIA
        $and_fecha
            ORDER BY TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID DESC
            LIMIT $limit OFFSET $offset" )
    );
    
    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    // $response["buscar"] = $busqueda;        

    print_r(json_encode($response));

}, $entidad."buscar_bitacora_mantenimiento");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ======================= EQUIPOS DE PROTECCIÓN =============================
// ===========================================================================
// ===========================================================================

// ================ GET ALL EQUIPOS PROTECCION =================

$router->map( 'GET', "$entidad/equipos_proteccion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $parque = $_REQUEST['parq'];
    $equipos = $_REQUEST['estado'];


    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);


    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $select = "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION";
    $join = ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"], "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]];
    $from = ["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_DEVOLUCION(FECHA_MANTENIMIENTO)",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CREACION", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_ACTUALIZACION",
    "TBL_SUPERADMIN_USUARIOS.NOMBRE(CREADOR)",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"];
    $where = ["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE" => 0,"LIMIT" => $limit, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0, "TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA];
    $where["ORDER"] = ["PROXIMA_INSPECCION" => "DESC"];
    if ($parque) {
        $where["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE"]=$parque;
        if ($equipos){
            $where["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO"]= $equipos;
        }
        $results = $database->select($select, $join, $from, $where);            

        foreach ($results as $key => $equipo) {
            if ($equipo["ESTADO"] != "disponible") {
                $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES","FECHA_FIN",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION"=>$equipo["ID"],"ARCHIVADO"=>0,"STATUS"=>"activa", "ORDER" => ["ID" => "DESC"]]);
                $results[$key]["FECHA_DEVOLUCION"] = $fechaAsign;
                // var_dump($equipo["FECHA_DEVOLUCION"]);
            }
            if ($equipo["ESTADO"] === 'asignado' || $equipo["ESTADO"] === 'por devolver' || $equipo["ESTADO"] === 'necesita revision'){
                $encargado = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]],["TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID"],["ID_EQUIPO_PROTECCION"=>$equipo["ID"],"TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO"=>0,"STATUS"=>"activa", "ORDER" => ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID" => "DESC"]]);
                $results[$key]["ENCARGADO"] = $encargado;
            }                           
            $fecha_actual = date('Y-m-d');
            $fecha_formato = date('d/m/Y', strtotime($equipo["PROXIMA_INSPECCION"]));
            $fecha_timestamp = strtotime($equipo["PROXIMA_INSPECCION"]);
            $fecha_actual_timestamp = strtotime($fecha_actual);
            if ($fecha_timestamp < $fecha_actual_timestamp) {
                $results[$key]["PROXIMA_INSPECCION"] = "Vencida ".$fecha_formato;
            } else {
                $results[$key]["PROXIMA_INSPECCION"] = "Próxima ".$fecha_formato;
            }
        }
        unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
        $total = $database->count($select, $where);            
    }
    else{            
        if ($equipos){
            $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO = '$equipos'
            ORDER BY TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION DESC
            LIMIT $limit OFFSET $offset" ));
        }
        else{
            $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0
            ORDER BY TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION DESC
            LIMIT $limit OFFSET $offset" ));
        }            

        foreach ($results as $key => $equipo) {
            if ($equipo["ESTADO"] != "disponible") {
                $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES","FECHA_FIN",["ID_INSTANCIA" => $INSTANCIA,"ID_EQUIPO_PROTECCION"=>$equipo["ID"],"ARCHIVADO"=>0,"STATUS"=>"activa", "ORDER" => ["ID" => "DESC"]]);
                $results[$key]["FECHA_DEVOLUCION"] = $fechaAsign;
                // var_dump($equipo["FECHA_DEVOLUCION"]);
            }
            if ($equipo["ESTADO"] === 'asignado' || $equipo["ESTADO"] === 'por devolver' || $equipo["ESTADO"] === 'necesita revision'){
                $encargado = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]],["TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID"],["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION"=>$equipo["ID"],"TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO"=>0,"STATUS"=>"activa", "ORDER" => ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID" => "DESC"]]);
                $results[$key]["ENCARGADO"] = $encargado;
            }                
            $fecha_actual = date('Y-m-d');
            $fecha_formato = date('d/m/Y', strtotime($equipo["PROXIMA_INSPECCION"]));
            $fecha_timestamp = strtotime($equipo["PROXIMA_INSPECCION"]);
            $fecha_actual_timestamp = strtotime($fecha_actual);
            if ($fecha_timestamp < $fecha_actual_timestamp) {
                $results[$key]["PROXIMA_INSPECCION"] = "Vencida ".$fecha_formato;
            } else {
                $results[$key]["PROXIMA_INSPECCION"] = "Próxima ".$fecha_formato;
            }
        }
        unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
        if ($equipos){
            $total = $database->count($select, Medoo\Medoo::raw( "WHERE ($and)
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO = '$equipos'            
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0" ));            
        }else{
            $total = $database->count($select, Medoo\Medoo::raw( "WHERE ($and)
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA            
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0" ));            
        }            
    }

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    $response["response"] = $colabParque;        
    $response["data"] = $results;        
    $response["total"] = $total;


    print_r(json_encode($response));

}, $entidad."get_zonaepi_equipos_proteccion_all");

// =============== BUSCAR EPP ==================

$router->map( 'GET', "$entidad/buscar/equipos_proteccion/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];
    $parque = $_REQUEST['parq'];        
    $estado = $_REQUEST['estado'];

    $and_estado = "";
    $and_parque = "";
    if($estado){
        $and_estado = "AND ESTADO = '" .$estado."'";
    }
    if($parque){
        $and_parque = "AND ID_PARQUE = '" .$parque . "'";
    }

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);


    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }
    $total = $database->count("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", "*",
    Medoo\Medoo::raw( "WHERE (NOMBRE LIKE '%$busqueda%' OR NUMERO_SERIE LIKE '%$busqueda%' OR MARCA LIKE '%$busqueda%' OR MODELO LIKE '%$busqueda%')
        $and_parque
        $and_estado            
        AND ID_INSTANCIA = $INSTANCIA        
        AND VISIBLE = 0" )
    );
    
    $results = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_DEVOLUCION(FECHA_MANTENIMIENTO)","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CREACION", "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_ACTUALIZACION",
    "TBL_SUPERADMIN_USUARIOS.NOMBRE(CREADOR)",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"],
    Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE LIKE '%$busqueda%' 
        OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO LIKE '%$busqueda%')
        AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0        
        AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
        $and_parque
        $and_estado
        ORDER BY TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION DESC
        LIMIT $limit OFFSET $offset" )
    );    
    
    $response["last"] = $database->last();

    foreach ($results as $key => $equipo) {
        if ($equipo["ESTADO"] != "disponible") {
            $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES","FECHA_FIN",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION"=>$equipo["ID"],"ARCHIVADO"=>0,"STATUS"=>"activa"]);
            $results[$key]["FECHA_DEVOLUCION"] = $fechaAsign;
            // var_dump($equipo["FECHA_DEVOLUCION"]);
        }
        if ($equipo["ESTADO"] === 'asignado' || $equipo["ESTADO"] === 'por devolver' || $equipo["ESTADO"] === 'necesita revision'){
            $encargado = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]],["TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID"],["ID_EQUIPO_PROTECCION"=>$equipo["ID"],"TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO"=>0,"STATUS"=>"activa", "ORDER" => ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID" => "DESC"]]);
            $results[$key]["ENCARGADO"] = $encargado;
        }   
        $fecha_actual = date('Y-m-d');
        $fecha_formato = date('d/m/Y', strtotime($equipo["PROXIMA_INSPECCION"]));
        $fecha_timestamp = strtotime($equipo["PROXIMA_INSPECCION"]);
        $fecha_actual_timestamp = strtotime($fecha_actual);
        if ($fecha_timestamp < $fecha_actual_timestamp) {
            $results[$key]["PROXIMA_INSPECCION"] = "Vencida ".$fecha_formato;
        } else {
            $results[$key]["PROXIMA_INSPECCION"] = "Próxima ".$fecha_formato;
        }
    }

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    // $response["buscar"] = $busqueda;        

    print_r(json_encode($response));

}, $entidad."_search_equipos_proteccion");

// ================ GET SINGLE EPP =================

$router->map( 'GET', "$entidad/equipo_proteccion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["data"] = $get_single_epp;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del equipo de protección.";
        $response["message"] = ["No se pudo obtener la información del equipo de protección: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_single_equipos_proteccion");

// ================ BUSCAR SINGLE EPP / EPC  =================

$router->map( 'GET', "$entidad/search_eppepc/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];
    
    $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);        

    $and = "";
    // $and_genericos = "";

    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
            // $and_genericos .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
            // $and_genericos .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $equipo = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ID","NOMBRE","EPPEPC","MARCA","MODELO","NUMERO_SERIE"],     Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO = 'disponible'
    AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO = 0" ));        

    foreach($equipo as $key => $e){
        if ($e["EPPEPC"] == 1){
            $equipo[$key]["EPPEPC"] = "EPP";
        }
        else if ($e["EPPEPC"] == 2){
            $equipo[$key]["EPPEPC"] = "EPC";
        }
    }

    $response["data"] = $equipo;   
    // $response["last"] = $database->last();     

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2], "last"=>$database->last()];
    }
    print_r(json_encode($response));
}, $entidad."search_eppepc_");

// =============== INSERT EPP ==================

$router->map("POST","$entidad/equipo_proteccion/",function() {
    global $database, $INSTANCIA, $USUARIO;
    $json = file_get_contents("php://input");
    $epp = json_decode($json);

    $comprobacion = $database->has("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["MARCA"=>$epp->MARCA,"NUMERO_SERIE"=>$epp->NUMERO_SERIE,"ARCHIVADO"=>0]);

    if (!$comprobacion) {

        $epp->FAMILIA = $epp->FAMILIA !== '' ? $epp->FAMILIA : null;

        $insert = $database->insert("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                        [         
                                            "ID_INSTANCIA" => $INSTANCIA,                     
                                            "ID_PARQUE" => $epp->ID_PARQUE,
                                            "NOMBRE" => $epp->NOMBRE,
                                            "MARCA" => $epp->MARCA,
                                            "MODELO" => $epp->MODELO,
                                            "NUMERO_SERIE" => $epp->NUMERO_SERIE,
                                            "IMAGEN" => $epp->IMAGEN,
                                            "EPPEPC" => $epp->EPPEPC,
                                            "FAMILIA" => $epp->FAMILIA,
                                            "REVISION" => $epp->REVISION,
                                            "FECHA_FABRICACION" => $epp->FECHA_FABRICACION,
                                            "FECHA_COMPRA" => "0000-00-00",
                                            "FECHA_CADUCIDAD" => $epp->FECHA_CADUCIDAD,
                                            "PERIOCIDAD" => $epp->PERIOCIDAD,
                                            "PROXIMA_INSPECCION" => $epp->PROXIMA_INSPECCION,
                                            "PUESTA_SERVICIO" => $epp->PUESTA_SERVICIO,
                                            "DURACION" => $epp->DURACION,
                                            "CARACTERISTICAS" => $epp->CARACTERISTICAS,
                                            "PROVEEDOR" => $epp->PROVEEDOR,
                                            "NORMATIVA" => $epp->NORMATIVA, 
                                            "MANUAL_PDF" => $epp->MANUAL_PDF,
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                                    );

        $error_info = $database->error(); 

        if($error_info[2]){
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error){
            $response["response"] = "success";
            $response["message"] = "Registro ingresado con éxito.";
            $response["data"] = $insert;
        }            
        else{
            $response["response"] = "error";
            $response["message"] = $mensaje_error;
            $response["codigo"] = $codigo_error;
        }        
    } 
    else {
        $response=["response"=>"warning", "message"=>"La marca y número de serie ya pertenecen a un EPP/EPC","error"=>"Registro duplicado"];
    }
    print_r(json_encode($response));
}, $entidad."_insert_equipos_proteccion");

// ================ UPDATE EPP =================

$router->map( 'PUT', "$entidad/equipo_proteccion/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $json = file_get_contents("php://input");
    $epp = json_decode($json);

    $comprobacion = $database->has("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["MARCA"=>$epp->MARCA,"NUMERO_SERIE"=>$epp->NUMERO_SERIE,"ID[!]"=>$epp->ID,"ARCHIVADO"=>0]);
    if (!$comprobacion) {

        $epp->FAMILIA = $epp->FAMILIA !== '' ? $epp->FAMILIA : null;

        $update_epp = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                            [                          
                                                "ID_PARQUE" => $epp->ID_PARQUE,
                                                "NOMBRE" => $epp->NOMBRE,
                                                "MARCA" => $epp->MARCA,
                                                "MODELO" => $epp->MODELO,
                                                "NUMERO_SERIE" => $epp->NUMERO_SERIE,
                                                "IMAGEN" => $epp->IMAGEN,
                                                "EPPEPC" => $epp->EPPEPC,
                                                "FAMILIA" => $epp->FAMILIA,
                                                "REVISION" => $epp->REVISION,
                                                "FECHA_FABRICACION" => $epp->FECHA_FABRICACION,
                                                "FECHA_COMPRA" => $epp->FECHA_COMPRA,
                                                "FECHA_CADUCIDAD" => $epp->FECHA_CADUCIDAD,
                                                "PERIOCIDAD" => $epp->PERIOCIDAD,
                                                "PROXIMA_INSPECCION" => $epp->PROXIMA_INSPECCION,
                                                "PUESTA_SERVICIO" => $epp->PUESTA_SERVICIO,
                                                "DURACION" => $epp->DURACION,
                                                "CARACTERISTICAS" => $epp->CARACTERISTICAS,
                                                "PROVEEDOR" => $epp-> PROVEEDOR,
                                                "NORMATIVA" => $epp-> NORMATIVA,
                                                "MANUAL_PDF" => $epp->MANUAL_PDF,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,    
                                                "ID" => $epp->ID
                                            ]
                                        );

        $error_info = $database->error(); 

        if($error_info[2]){
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error){
            $response["response"] = "success";
            $response["message"] = "Registro ingresado con éxito.";
            $response["data"] = $update_epp;
            $response["last"] = $database->last();
        }            
        else{
            $response["response"] = "error";
            $response["message"] = $mensaje_error;
            $response["codigo"] = $codigo_error;
        }     
         
    } 
    else {
        $response=["response"=>"warning", "message"=>"La marca y número de serie ya pertenecen a un EPP/EPC","error"=>"Registro duplicado"];
    }
    print_r(json_encode($response));
}, $entidad."_update_equipos_proteccion");

//====================== OBTENER EPP/EPC DE TABLA NUEVA ==========================
$router->map('GET', "$entidad/epps/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $get_all_epps = $database->select("TBL_CUSTOM_ZONAEPI_EPP_EPC", 
                                        "*", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA, 
                                            "ARCHIVADO" => 0
                                        ]
                                    );

    $response = $get_all_epps;
    print_r(json_encode($response));
}, $entidad . "_get_all_epps");

// =============== OBTENER EPP/EPC PREDETERMINADOS ==================
$router->map( 'GET', "$entidad/agregar_equipo/epp_epc/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $condigo_error = "";
    $mensaje_error = "";
    $equipos = [];


    $respuesta = $database->action(function($database) use(&$equipos, &$codigo_error, &$mensaje_error, &$INSTANCIA, &$USUARIO)
    {
        $equipos = $database->query("SELECT MIN(ID) AS ID, DESCRIPCION_GENERAL, APOYO_VISUAL
        FROM TBL_CUSTOM_ZONAEPI_EPP_EPC
        WHERE ID_INSTANCIA = $INSTANCIA
        GROUP BY DESCRIPCION_GENERAL
        ORDER BY DESCRIPCION_GENERAL ASC")->fetchAll();
        
        if (!$equipos) {
            $codigo_error = "INT_001";
            $mensaje_error = "No se han encontrado los equipos predeterminados";
            return false;
        }

        if ($database->error()[2]) 
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach($equipos as $key => $equipo){
            $marca_modelo = $database->select("TBL_CUSTOM_ZONAEPI_EPP_EPC",
                [
                    "MARCA_REFERENCIA",
                    "MODELO"
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "DESCRIPCION_GENERAL" => $equipo["DESCRIPCION_GENERAL"]
                ]
            );
            $equipos[$key]["MARCAS_REFERENCIA"] = $marca_modelo; 
        }

        return true;
    }, true ,$equipos, $codigo_error, $mensaje_error, $INSTANCIA);

    
    
    if($respuesta)
    {        
        $response["response"] = "success";
        $response["message"] = "Datos obtenidos";
        $response["data"] = $equipos;      
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["title" => "¡No logramos obtener los equipos predeterminados!", 
                             "message"=>"Hubo un problema interno al intentar obtener los equipos, marcas y modelos..<br> Código de error: <strong>".
                              $codigo_error."</strong> <br>Mensaje: ".$mensaje_error." <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la consulta nuevamente.</strong>"];
        
    }

    print_r(json_encode($response));
    
    

}, $entidad."_get_equipos_predeterminados");

// =================== GET ESTADOS EQUIPOS DE PROTECCION FILTRO ===============

$router->map( 'GET', "$entidad/get_all_estados_equipos_proteccion/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $estados = $database -> query("SELECT 
                                   DISTINCT ESTADO
                                   FROM TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION
                                   WHERE ID_INSTANCIA = $INSTANCIA"
                                  )->fetchAll();

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "ok";
        $response["data"] = $estados;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información";
        $response["message"] = ["No se pudieron encontrar los estados de los equipos de protección: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
},$entidad."get_all_estados_equipos_proteccion");

// ================ GET ALL CATEGORIAS AND FAMILIAS =================

$router->map( 'GET', "$entidad/get_all_categorias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $categorias = $database->select("TBL_CUSTOTBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION_CATEGORIAS",
                                    "*",
                                    [                                                        
                                        "ARCHIVADO" => 0,
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
    );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $familias = $database->select("TBL_CUSTOTBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION_FAMILIAS",
                                "*",
                                [                                                        
                                    "ARCHIVADO" => 0,
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
    );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["CATEGORIAS"] = $categorias;
        $response["FAMILIAS"] = $familias;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información de categorías y familias.";
        $response["message"] = ["No se pudo obtener la información de las categorías y familias de equipos de protección: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_all_categorias");

// ================ GET FAMILIAS BY CATEGORIAS =================

$router->map( 'GET', "$entidad/get_familias_by_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $familias = $database->select("TBL_CUSTOTBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION_FAMILIAS",
                                "*",
                                [                                                        
                                    "ARCHIVADO" => 0,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CATEGORIA" => $_REQUEST["ID_CATEGORIA"]
                                ]
    );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";        
        $response["FAMILIAS"] = $familias;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información de familias.";
        $response["message"] = ["No se pudo obtener la información de las familias correspondientes a la categoría: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."_getr_familias_by_categoria");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ================== EQUIPOS DE PROTECCIÓN GENÉRICOS ========================
// ===========================================================================
// ===========================================================================

// =================== INSERT EQUIPO GENÉRICO ==========================

$router->map("POST", "$entidad/equipo_proteccion/generico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $equipo_generico = file_get_contents("php://input");
    $equipo_generico = json_decode($equipo_generico);

    $numeros_serie = $equipo_generico->NUMEROS_SERIE;

    $insert = $database->insert("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_PARQUE" => $equipo_generico->ID_PARQUE, 
                                    "NOMBRE" => $equipo_generico->NOMBRE, 
                                    "MARCA" => $equipo_generico->MARCA,
                                    "MODELO" => $equipo_generico->MODELO,
                                    "IMAGEN" => $equipo_generico->IMAGEN,
                                    "CANTIDAD" => $equipo_generico->CANTIDAD,
                                    "USUARIO_CREACION" => $USUARIO
                                ]
                                );

    $error_info = $database->error(); 

    if($error_info[2]){

        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
                            
    $id = $database->id();

    foreach($numeros_serie as $key => $numero){
        
        $database->insert("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS_NUMEROS_SERIE",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_EQUIPO" => $id,
                                "NUMERO_SERIE" => $numero
                            ]                    
                        );
        
        $error_info = $database->error(); 

        if($error_info[2]){

            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

    }

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro insertado con éxito";
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }

    print_r(json_encode($response));
},$entidad."_insert_equipo_generico");

// =================== UPDATE EQUIPO GENÉRICO ==========================
$router->map("PUT", "$entidad/equipo_proteccion/generico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $equipo_generico = file_get_contents("php://input");
    $equipo_generico = json_decode($equipo_generico);

    $numeros_serie = $equipo_generico->NUMEROS_SERIE;

    $insert = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                    [                                    
                                        "ID_PARQUE" => $equipo_generico->ID_PARQUE, 
                                        "NOMBRE" => $equipo_generico->NOMBRE, 
                                        "MARCA" => $equipo_generico->MARCA,
                                        "MODELO" => $equipo_generico->MODELO,
                                        "IMAGEN" => $equipo_generico->IMAGEN,
                                        "CANTIDAD" => $equipo_generico->CANTIDAD,
                                        "USUARIO_CREACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $equipo_generico->ID,
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                );

    $error_info = $database->error(); 

    if($error_info[2]){

        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
                            

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro actualizado con éxito";
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }

    print_r(json_encode($response));
},$entidad."_update_equipo_generico");

// ================ GET ALL EQUIPOS GENERICOS ==================

$router->map('GET', "$entidad/equipos_genericos/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $parque = $_REQUEST['parq'];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $and = [];

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    
    $colaborador_parques = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_SUPERADMIN" => ["ID_SUPERADMIN" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_PARQUE"
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL" => $colaborador["EMAIL"],
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ARCHIVADO" => 0
                                            ]
    );        

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    foreach($colaborador_parques as $key => $parques){
        array_push($and, $parques["ID_PARQUE"]);
    } 

    if($parque){
        $and_parque = "AND ID_PARQUE = '" .$parque . "'";
    }
    else{
        $and_parque = "AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE IN (". implode(',', $and) .")";
    }

    $from = "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS";
    $join = ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]];
    $columns = ["TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.CANTIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.FECHA_CREACION",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.USUARIO_CREACION(CREADOR)","TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"];        

    $equipos_genericos = $database->select($from,$join,$columns, 
                                            Medoo\Medoo::raw( "WHERE TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0
                                                                AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                               $and_parque
                                                               ORDER BY ID DESC
                                                               LIMIT $limit
                                                               OFFSET $offset" 
                                                            )
    );        

    $total = $database->count($from,$join,"*",
                                            Medoo\Medoo::raw( "WHERE TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0 
                                                                AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA 
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                                $and_parque"
                                                            )                
    );
    

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["and"] = $and;
    $response["total"] = $total;        
    $response["response"] = "success";
    $response["data"] = $equipos_genericos;

    print_r(json_encode($response));
}, $entidad."get_zonaepi_equipos_genericos_all");

// ================ BUSCAR EQUIPO GENERICO ==================

$router->map('GET', "$entidad/buscar/equipos_genericos/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $parque = $_REQUEST['parq'];
    $busqueda = $_REQUEST['b'];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $and = [];

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    
    $colaborador_parques = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_SUPERADMIN" => ["ID_SUPERADMIN" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_PARQUE"
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL" => $colaborador["EMAIL"],
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ARCHIVADO" => 0
                                            ]
    );        

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    foreach($colaborador_parques as $key => $parques){
        array_push($and, $parques["ID_PARQUE"]);
    } 

    if($parque){
        $and_parque = "AND ID_PARQUE = '" .$parque . "'";
    }
    else{
        $and_parque = "AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE IN (". implode(',', $and) .")";
    }

    $from = "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS";
    $join = ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]];
    $columns = ["TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.CANTIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.FECHA_CREACION",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.USUARIO_CREACION(CREADOR)","TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"];        

    $equipos_genericos = $database->select($from,$join,$columns, 
                                            Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA LIKE '%$busqueda%' OR        TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO LIKE '%$busqueda%')
                                                            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0
                                                            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA  
                                                            AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                            AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                            $and_parque
                                                            ORDER BY ID DESC
                                                            LIMIT $limit
                                                            OFFSET $offset" 
                                                            )
    );        

    $total = $database->count($from,$join,"*",
                                            Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA LIKE '%$busqueda%' OR        TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO LIKE '%$busqueda%')
                                                            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0 
                                                            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA  
                                                            AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                            AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                            $and_parque"
                                                            )                
    );
    

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["and"] = $and;
    $response["total"] = $total;        
    $response["response"] = "success";
    $response["data"] = $equipos_genericos;

    print_r(json_encode($response));
}, $entidad."get_zonaepi_equipos_genericos_single");

// =============== ARCHIVAR EQUIPO GENÉRICO =======================

$router->map( 'POST', "$entidad/archivar/equipo_generico/", function (){

    global $database, $INSTANCIA, $USUARIO;

    $equipo = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                    [
                                        "ARCHIVADO" => 1
                                    ],
                                    [
                                        "ID" => $_REQUEST["id"], 
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                );

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["response"] = "success";    
    print_r(json_encode($response));
}, $entidad."archivar_equipo_generico");

// =============== ARCHIVAR EQUIPO GENÉRICO =======================

$router->map( 'POST', "$entidad/archivar/equipo_proteccion/", function (){

    global $database, $INSTANCIA, $USUARIO;

    $equipo = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                    [
                                        "VISIBLE" => 1,
                                        "ARCHIVADO" => 1,
                                        "ESTADO" => "baja de equipo"
                                    ],
                                    [
                                        "ID" => $_REQUEST["id"], 
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                );

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["response"] = "success";    
    print_r(json_encode($response));
}, $entidad."archivar_equipo_proteccion");


// =============== INGRESAR EQUIPO GENÉRICO =======================

$router->map( 'POST', "$entidad/ingresar/equipo_generico/", function (){

    global $database, $INSTANCIA, $USUARIO;
    
    $cantidad = $_REQUEST["cantidad"];
    
    $equipo = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                    [
                                        "CANTIDAD[+]" => $cantidad
                                    ],
                                    [
                                        "ID" => $_REQUEST["id"], 
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                );
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["response"] = "success";    
    $response["last"] = $database->last();
    print_r(json_encode($response));
}, $entidad."ingresar_equipo_generico");

// =================== INSERT ASIGNACION EQUIPO GENÉRICO TECNICO ===================
$router->map( 'POST', "$entidad/insert_asignacion_generico_tecnico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response["response"] = "success";

    $json = file_get_contents("php://input");
    $infoAsignacion = json_decode($json);                  

    $data = $database->insert("TBL_CUSTOM_ZONAEPI_ASIGNACIONES_GENERICOS",
                                [
                                    "ID_INSTANCIA"=>$INSTANCIA,
                                    "ID_PARQUE"=>$infoAsignacion->ID_PARQUE,
                                    "ID_TECNICO"=>$infoAsignacion->ID_TECNICO,
                                    "ID_EQUIPO_GENERICO"=>$infoAsignacion->ID,
                                    "CANTIDAD"=>$infoAsignacion->CANTIDAD,
                                    "USUARIO_CREACION"=>$USUARIO
                                ]
    );        

    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se insertaron registros", "error"=>$database->error()[2]];
    }

    $data = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                [
                                    "CANTIDAD[-]"=>$infoAsignacion->CANTIDAD
                                ],
                                [
                                    "ID_INSTANCIA"=>$INSTANCIA,
                                    "ID"=>$infoAsignacion->ID
                                ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se insertaron registros", "error"=>$database->error()[2]];
    }
    
    $data = $database->insert("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                [
                                    "ID_INSTANCIA"=>$INSTANCIA,
                                    "ID_PARQUE"=>$infoAsignacion->ID_PARQUE,
                                    "ID_TECNICO"=>$infoAsignacion->ID_TECNICO,
                                    "ID_EQUIPO_CONSUMIBLE"=>$infoAsignacion->ID,
                                    "CANTIDAD"=>$infoAsignacion->CANTIDAD,
                                    "USUARIO_CREACION"=>$USUARIO
                                ]
    );         
    
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se insertaron registros", "error"=>$database->error()[2]];
    }
    
    $response["last"] = $database->last();
    print_r(json_encode($response));
}, $entidad."insert_asignacion_generico_tecnico_");

// ================ GET SINGLE EPP =================

$router->map( 'GET', "$entidad/equipo_generico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_generico = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["data"] = $get_single_generico;
        // $response["last"] = $database->last();
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del equipo genérico.";
        $response["message"] = ["No se pudo obtener la información del equipo genérico: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_single_equipo_generico");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ============================= TÉCNICOS ====================================
// ===========================================================================
// ===========================================================================

// ================ BUSCAR SINGLE TECNICO =================

$router->map( 'GET', "$entidad/search_tecnico/", function(){
    global $database, $INSTANCIA;
    $busqueda = $_REQUEST["b"];

    $tecnico = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO",
                                    [
                                        "[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
                                        "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(NOMBRE_PARQUE)"
                                    ],
                                    Medoo\Medoo::raw( 
                                        "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' 
                                        OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%') 
                                        AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA 
                                        AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
                                        AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                        AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0"
                                    )
                                );
    $response = $tecnico;
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."search_tecnico_");

// ================ BUSCAR TECNICOS SIN FILTRO=================

$router->map( 'GET', "$entidad/search_tecnicos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $tecnico = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO",
                                    [
                                        "[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
                                        "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(NOMBRE_PARQUE)"
                                    ],    
                                    Medoo\Medoo::raw( 
                                        "WHERE ($and)
                                        AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA
                                        AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
                                        AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                        AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                        ORDER BY TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE ASC" 
                                    )
                                );

    $response = $tecnico;
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."search_tecnicos_");

// ================ BUSCAR TECNICO SINGLE=================

$router->map( 'GET', "$entidad/buscar_tecnico/", function(){
    global $database, $INSTANCIA;
    $id = $_REQUEST["id"];
    $tecnico = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO",
                                    [
                                        "[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO",
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
                                        "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(NOMBRE_PARQUE)"
                                    ],
                                    [
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO" => 0, 
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID" => $id,
                                        "TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0
                                    ]
                                );
    $response = $tecnico;
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."buscar_tecnico_");

// ================ GET ALL TECNICOS =================

$router->map( 'GET', "$entidad/get_all_tecnicos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $select = "TBL_CUSTOM_ZONAEPI_TECNICO";
    $join = ["[>]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],
            "[>]TBL_CUSTOM_ZONAEPI_TECNICO_TIPO_PERSONAL" => ["AREA" => "ID"], // JOIN para obtener el nombre del área
            "[>]TBL_CUSTOM_ZONAEPI_TECNICO_PUESTO_TRABAJO" => ["PERFIL" => "ID"]
];
    $from = ["TBL_CUSTOM_ZONAEPI_TECNICO.ID","TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE","TBL_CUSTOM_ZONAEPI_TECNICO.ID_COLABORADOR","TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
            "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)","TBL_CUSTOM_ZONAEPI_TECNICO_TIPO_PERSONAL.NOMBRE(TIPO)","TBL_CUSTOM_ZONAEPI_TECNICO_PUESTO_TRABAJO.NOMBRE(PUESTO)","TBL_CUSTOM_ZONAEPI_TECNICO.PLANTA"];
    $where = ["TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE" => $colabParqueId, "TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO" => 0, "LIMIT" => $limit, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0, "TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_TECNICO.ID" => "DESC"];

    $results = $database->select($select, $join, $from, Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
    ORDER BY TBL_CUSTOM_ZONAEPI_TECNICO.ID DESC
    LIMIT $limit OFFSET $offset" ));

    unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
    $total = $database->count($select, $join, "*",Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
    ORDER BY TBL_CUSTOM_ZONAEPI_TECNICO.ID DESC
    LIMIT $limit OFFSET $offset" ));

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_all_tecnicos_");

// ================ GET ALL TECNICOS =================

$router->map( 'GET', "$entidad/get_usuarios_superadmin/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);


    $select = "TBL_CUSTOM_ZONAEPI_SUPERADMIN";
    $from = ["TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID","NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO_PATERNO>,' ',<APELLIDO_MATERNO>)"),"TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL"];
    $where = ["TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_SUPERADMIN.ARCHIVADO" => 0, "LIMIT" => $limit];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_SUPERADMIN.ID" => "DESC"];

    $results = $database->select($select, $from, $where);

    unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados

    $total = $database->count($select, "*", $where);

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_usuarios_superadmin_");


// ================ BUSCAR TECNICOS =================

$router->map( 'GET', "$entidad/buscar/tecnicos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_TECNICO.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $total = $database->count("TBL_CUSTOM_ZONAEPI_TECNICO", ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]], "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE LIKE '%$busqueda%')
            AND ($and)
            AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
            AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0"
        )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO", ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"]], ["TBL_CUSTOM_ZONAEPI_TECNICO.ID","TBL_CUSTOM_ZONAEPI_TECNICO.ID_COLABORADOR","TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL","TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)","TBL_CUSTOM_ZONAEPI_TECNICO.AREA","TBL_CUSTOM_ZONAEPI_TECNICO.PERFIL","TBL_CUSTOM_ZONAEPI_TECNICO.PLANTA"],
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE LIKE '%$busqueda%')
        AND ($and)
        AND TBL_CUSTOM_ZONAEPI_TECNICO.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_TECNICO.ARCHIVADO = 0
        AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
            ORDER BY TBL_CUSTOM_ZONAEPI_TECNICO.ID DESC
            LIMIT $limit OFFSET $offset" )
    );
    
    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."buscar_tecnicos_");

// ================ GET SINGLE TECNICO =================

$router->map( 'GET', "$entidad/tecnico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_zonaepi_tecnico = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $get_single_zonaepi_tecnico;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del técnico.";
        $response["message"] = ["No se pudo obtener la información del técnico: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }


    print_r(json_encode($response));
}, $entidad."get_single_zonaepi_tecnico_");


// ================ UPDATE TECNICO =================

$router->map( 'PUT', "$entidad/tecnico/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $tecnico = json_decode($json);  

    $update_zonaepi_tecnico = $database->update("TBL_CUSTOM_ZONAEPI_TECNICO",
                                                    [                                                    
                                                        "NOMBRE" => $tecnico->NOMBRE,
                                                        "ACRONIMO" => $tecnico->ACRONIMO,
                                                        "CURP" => $tecnico->CURP,
                                                        "EMAIL" => $tecnico->EMAIL,
                                                        "TELEFONO" => $tecnico->TELEFONO,
                                                        "AREA" => $tecnico->AREA,
                                                        "PERFIL" => $tecnico->PERFIL,
                                                        "PLANTA" => $tecnico->PLANTA,
                                                        "ID_COLABORADOR" => $tecnico->ID_COLABORADOR,
                                                        "ID_PARQUE" => $tecnico->ID_PARQUE
                                                    ],
                                                    [
                                                        "ID" => $tecnico->ID, 
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $get_single_zonaepi_tecnico;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al actualizar la información del técnico.";
        $response["message"] = ["No se pudo actualizar la información del técnico: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));
}, $entidad."update_zonaepi_tecnico_");

// =============== INSERT TECNICO ==================

$router->map("POST","$entidad/tecnico/",function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $tecnico = json_decode($json);  

    $insert_zonaepi_tecnico = $database->insert("TBL_CUSTOM_ZONAEPI_TECNICO",
                                                    [           
                                                        "ID_INSTANCIA" => $INSTANCIA,                                         
                                                        "NOMBRE" => $tecnico->NOMBRE,
                                                        "ACRONIMO" => $tecnico->ACRONIMO,
                                                        "CURP" => $tecnico->CURP,
                                                        "EMAIL" => $tecnico->EMAIL,
                                                        "TELEFONO" => $tecnico->TELEFONO,
                                                        "AREA" => $tecnico->AREA,
                                                        "PERFIL" => $tecnico->PERFIL,
                                                        "PLANTA" => $tecnico->PLANTA,
                                                        "ID_COLABORADOR" => $tecnico->ID_COLABORADOR,
                                                        "ID_PARQUE" => $tecnico->ID_PARQUE,
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $insert_zonaepi_tecnico;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al agregar nuevo ténico.";
        $response["message"] = ["No se pudo ingresar la información del nuevo técnico: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));
}, $entidad."insert_zonaepi_tecnico_");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ============================= PARQUES =====================================
// ===========================================================================
// ===========================================================================

// ================ BUSCAR PARQUES =================

$router->map( 'GET', "$entidad/buscar/parques/", function(){
    global $database, $INSTANCIA; $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $total = $database->count("TBL_CUSTOM_ZONAEPI_PARQUE", "*",
            Medoo\Medoo::raw( 
                "WHERE (TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PARQUE.TIPO LIKE '%$busqueda%')
                AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0" 
            )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_PARQUE", "*",
            Medoo\Medoo::raw( 
                "WHERE (TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PARQUE.TIPO LIKE '%$busqueda%')
                AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                ORDER BY TBL_CUSTOM_ZONAEPI_PARQUE.ID DESC
                LIMIT $limit OFFSET $offset" 
            )
    );

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."buscar_parques_");

// ================ GET ALL PARQUES =================

$router->map( 'GET', "$entidad/get_all_parques/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

    $select = "TBL_CUSTOM_ZONAEPI_PARQUE";
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0, "LIMIT" => $limit];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID" => "DESC"];

    $results = $database->select($select, $from, $where);
    unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
    $total = $database->count($select, "*", $where);

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_all_parques_");

// ================ GET ALL PARQUES FREE =================

$router->map( 'GET', "$entidad/get_all_parques_simple/", function(){
    global $database, $INSTANCIA;

    $response = array();


    $select = "TBL_CUSTOM_ZONAEPI_PARQUE";
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID" => "DESC"];

    $results = $database->select($select, $from, $where);
    $response["response"] = "ok";        
    $response["data"] = $results;

    print_r(json_encode($response));

}, $entidad."get_all_parques_simple");

// ================ GET ALL PARQUES FREE =================

$router->map( 'GET', "$entidad/get_all_parques_simple_superadmin/", function(){
    global $database, $INSTANCIA;

    $response = array();


    $select = "TBL_CUSTOM_ZONAEPI_PARQUE";
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0];
    $where["ORDER"] = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID" => "DESC"];

    $results = $database->select($select, $from, $where);

    foreach($results as $key1 => $parque){
        if ($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_INSTANCIA" => $INSTANCIA,"ID_SUPERADMIN" => $_REQUEST["id"], "ID_PARQUE" => $parque["ID"], "ARCHIVADO" => 0])){
            $results[$key1]["CHECKED"] = true;
        }
        else{
            $results[$key1]["CHECKED"] = false;
        }
    };

    $response["response"] = "ok";        
    $response["data"] = $results;

    print_r(json_encode($response));

}, $entidad."get_all_parques_simple_superadmin");

// =============== OBTENER PARQUES SUPERADMIN ==========

$router->map('GET', "$entidad/superadmin_parques/", function(){

    global $database, $INSTANCIA, $USUARIO;

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA,"ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parque){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " ID = ". $parque["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " ID = ". $parque["ID_PARQUE"];
        }
    }
    $parquesColab = $database->select("TBL_CUSTOM_ZONAEPI_PARQUE",["NOMBRE"],
    Medoo\Medoo::raw( "WHERE $and AND ID_INSTANCIA = $INSTANCIA AND ARCHIVADO = 0" ));

    $response["response"] = $parquesId;
    $response["parquesColab"] = $parquesColab;        
    print_r(json_encode($response));

}, $entidad."superadmin_parques");

// ================ GET SINGLE PARQUE =================

$router->map( 'GET', "$entidad/parque/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_zonaepi_parque = $database->get("TBL_CUSTOM_ZONAEPI_PARQUE",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["data"] = $get_single_zonaepi_parque;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del sitio.";
        $response["message"] = ["No se pudo obtener la información del sitio: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."get_single_zonaepi_parque_");


// ================ UPDATE PARQUE =================

$router->map( 'PUT', "$entidad/parque/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $parque = json_decode($json);   

    $update_zonaepi_parque = $database->update("TBL_CUSTOM_ZONAEPI_PARQUE",
                        [
                            "NOMBRE" => $parque->NOMBRE,
                            "TIPO" => $parque->TIPO
                        ],
                        [
                            "ID" => $parque->ID,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]
                    );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $update_zonaepi_parque;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al actualizar la información del parque.";
        $response["message"] = ["No se pudo actualizar la información del parque: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."update_zonaepi_parque_");

// =============== INSERT PARQUE ==================

$router->map("POST","$entidad/parque/",function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $parque = json_decode($json);   

    $insert_zonaepi_parque = $database->insert("TBL_CUSTOM_ZONAEPI_PARQUE",
                        [
                            "NOMBRE" => $parque->NOMBRE,
                            "TIPO" => $parque->TIPO,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] =  $insert_zonaepi_parque;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al insertar un nuevo parque.";
        $response["message"] = ["No se pudo cargar la información del nuevo parque: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."insert_zonaepi_parque_");


// ================ GET PARQUES FILTRO =================

$router->map( 'GET', "$entidad/get_all_parques_filtro/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabParqueId = $colabParque["ID_PARQUE"];

    $select = "TBL_CUSTOM_ZONAEPI_PARQUE";
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0];

    $results = $database->select($select, $from, $where);

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["parque"] = $colabParqueId;

    print_r(json_encode($response));

}, $entidad."get_all_parques_filtro_");

// ================ GET PARQUES FILTRO =================

$router->map( 'GET', "$entidad/get_all_parques_filtro_superadmin/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES","*", ["TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_SUPERADMIN" => $colabId, "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ARCHIVADO" => 0]);

    $response["last"] = $database->last();

    foreach($parquesId as $key => $parque){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_PARQUE.ID = ". $parque["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_PARQUE.ID = ". $parque["ID_PARQUE"];
        }
    }


    $select = "TBL_CUSTOM_ZONAEPI_PARQUE";
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0];

    $results = $database->select($select, $from,     Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
    AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0"));
    
    $response["response"] = "ok";
    $response["data"] = $results;
    $response["parque"] = $parquesId;
    

    print_r(json_encode($response));

}, $entidad."get_all_parques_filtro_superadmin");


// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// =========================== PROVEEDORES ==================================
// ===========================================================================
// ===========================================================================

// ================ GET ALL PROVEEDORES=================

$router->map( 'GET', "$entidad/proveedores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();


    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["EMAIL" => $colaborador["EMAIL"], "ID_INSTANCIA" => $INSTANCIA]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",
                                            [
                                                "ID_PARQUE"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA, 
                                                "ID_SUPERADMIN" => $colabId, 
                                                "ARCHIVADO" => 0
                                            ]
                                        );
    };

    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $select = "TBL_CUSTOM_ZONAEPI_PROVEEDORES";
    $from = ["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC","TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA", "TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE"];

    $results = $database->select($select,$from, Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO = 0
    AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA = $INSTANCIA
    ORDER BY TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID DESC
    LIMIT $limit OFFSET $offset"));
    foreach($results as $key => $result){
        $results[$key]["PARQUE"] = $database->get("TBL_CUSTOM_ZONAEPI_PARQUE",["NOMBRE","TIPO"],["ID"=>$result["ID_PARQUE"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
    }
           

    $total = $database->count($select,Medoo\Medoo::raw( "WHERE ($and)
    AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO = 0
    AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA = $INSTANCIA
    ORDER BY TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID DESC"));

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    

    print_r(json_encode($response));

}, $entidad."proveedores");

// ================ OBTENER INFO PROVEEDOR BY ID =================

$router->map( 'GET', "$entidad/get_proveedor_by_id/", function(){
    global $database, $INSTANCIA;

    $proveedor = $database->get("TBL_CUSTOM_ZONAEPI_PROVEEDORES",["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC","TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA","TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE"],["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA]);

    $response["proveedor"] = $proveedor;        
    $response["response"] = "success";
    print_r(json_encode($response));

}, $entidad."get_proveedor_by_id");

// ================ BUSCAR PROVEEDORES =================

$router->map( 'GET', "$entidad/buscar/proveedores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };

    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    $total = $database->count("TBL_CUSTOM_ZONAEPI_PROVEEDORES", "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO LIKE '%$busqueda%')
            AND ($and)    
            AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA = $INSTANCIA        
            AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO = 0" )
    );
    $results = $database->select("TBL_CUSTOM_ZONAEPI_PROVEEDORES", "*",
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO LIKE '%$busqueda%')
        AND ($and)        
        AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO = 0
            ORDER BY TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID DESC
            LIMIT $limit OFFSET $offset" )
    );
    foreach($results as $key => $result){
        $results[$key]["PARQUE"] = $database->get("TBL_CUSTOM_ZONAEPI_PARQUE",["NOMBRE","TIPO"],["ID"=>$result["ID_PARQUE"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
    }
    
    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."buscar_proveedores_");

// ================ GET PROVEEDORES MANTENIMIENTO=================

$router->map( 'GET', "$entidad/proveedores_mantenimiento/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "TBL_CUSTOM_ZONAEPI_PROVEEDORES";
    $from = ["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC","TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA"];
    $where = ["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO" => 0, "TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA" => 2];
    $where["ORDER"] = ["ID" => "DESC"];

    $results = $database->select($select, $from, $where);        

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."proveedores_mantenimiento");

// ================ GET PROVEEDORES COMPRAS=================

$router->map( 'GET', "$entidad/proveedores_compras/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "TBL_CUSTOM_ZONAEPI_PROVEEDORES";
    $from = ["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RAZON_SOCIAL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.RFC","TBL_CUSTOM_ZONAEPI_PROVEEDORES.TELEFONO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.EMAIL","TBL_CUSTOM_ZONAEPI_PROVEEDORES.CONTACTO","TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA"];
    $where = ["TBL_CUSTOM_ZONAEPI_PROVEEDORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_ZONAEPI_PROVEEDORES.ARCHIVADO" => 0, "TBL_CUSTOM_ZONAEPI_PROVEEDORES.AREA" => 1];
    $where["ORDER"] = ["ID" => "DESC"];

    $results = $database->select($select, $from, $where);    

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."proveedores_compras");

// ================ INSERT NUEVO PROVEEDOR =================

$router->map( 'POST', "$entidad/insert_proveedores/", function(){
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $proveedor = json_decode($json);

    if ($proveedor->CASE == 1){
        $nuevoPro = $database->insert("TBL_CUSTOM_ZONAEPI_PROVEEDORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "RAZON_SOCIAL"=>$proveedor->RAZON_SOCIAL,
                                            "RFC"=>$proveedor->RFC,
                                            "TELEFONO"=>$proveedor->TELEFONO,
                                            "EMAIL"=>$proveedor->EMAIL,
                                            "CONTACTO"=>$proveedor->CONTACTO,
                                            "AREA"=>$proveedor->AREA,
                                            "ID_PARQUE"=>$proveedor->PARQUE
                                        ]
                                    );
    }
    elseif ($proveedor->CASE == 2){
        $nuevoPro = $database->update("TBL_CUSTOM_ZONAEPI_PROVEEDORES",
                                        [
                                            "ARCHIVADO" => 1
                                        ],
                                        [
                                            "ID" => $proveedor->ID,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
                                    );
    }
    elseif ($proveedor->CASE == 0){
        $nuevoPro = $database->update("TBL_CUSTOM_ZONAEPI_PROVEEDORES",[
                                            "RAZON_SOCIAL"=>$proveedor->RAZON_SOCIAL,
                                            "RFC"=>$proveedor->RFC,
                                            "TELEFONO"=>$proveedor->TELEFONO,
                                            "EMAIL"=>$proveedor->EMAIL,
                                            "CONTACTO"=>$proveedor->CONTACTO,
                                            "AREA"=>$proveedor->AREA,
                                            "ID_PARQUE"=>$proveedor->PARQUE
                                        ],
                                        [
                                            "ID"=>$proveedor->ID,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
                                    );
    }

    $response["insert"] = $nuevoPro;        
    $response["response"] = "success";
    print_r(json_encode($response));

}, $entidad."insert_proveedores");


// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ========================= GALERÍA DE FOTOS ================================
// ===========================================================================
// ===========================================================================

// ================ UPDATE TITULO Y SUBTITULO FOTO ================= 
$router->map( 'PUT', "$entidad/foto/info/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $infoFoto = json_decode($json);   

    $update_info_foto = $database->update("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS",
                                            [
                                                "TITULO" => $infoFoto->TITULO,
                                                "SUBTITULO" => $infoFoto->SUBTITULO
                                            ],
                                            [
                                                "ID" => $infoFoto->ID
                                            ]
                                        );
    $response["data"] = $update_info_foto;
    $response["response"] = "success";
    print_r(json_encode($response));
}, $entidad."_update_info_foto");

// ================== DELETE FOTO_PRODUCTO =======================
$router->map( 'POST', "$entidad/delete_foto/", function(){

    global $database, $INSTANCIA, $USUARIO;

    $id_foto	= 	$_REQUEST["foto"];
    $response 	= 	array("response"=>"success"); 
    $registro_select = $database->get("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS", "*", ["ID"=>$_REQUEST["foto"], "ID_INSTANCIA" => $INSTANCIA]);

    $database->update("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS", 
                        [
                            "ORDEN[-]"=>1
                        ], 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ORDEN[>]"=>$registro_select["ORDEN"]
                        ]
                    );

    $database->update("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS",
                                [
                                    "ARCHIVADO" => 1
                                ],
                                [
                                    "ID" => $id_foto,
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
                            );

    print_r(json_encode($response));

}, $entidad."_delete_foto");

// ================= GET FOTOS FILTRO ===================
$router->map('GET', "$entidad/buscar_fotos/", function (){
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

        $busqueda = $_REQUEST["busqueda"];

        $response["data"] = $database->select("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS","*",Medoo\Medoo::raw( "WHERE
        TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS.ID_INSTANCIA = $INSTANCIA
        AND TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS.TITULO LIKE '%$busqueda%'
        ORDER BY TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS.ORDEN" ));

        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>$database->error()[2]];
        }
                
    print_r(json_encode($response));
}, $entidad."buscar_fotos");

// ================ GET ALL FOTOS  ================= 
$router->map( 'GET', "$entidad/fotos/", function(){
    global $database, $USUARIO, $INSTANCIA;
    $get_fotos_ = $database->select("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS", [
                                    "ID",
                                    "IMAGEN",
                                    "ORDEN",
                                    "TITULO",
                                    "SUBTITULO"
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ORDER" => ["ORDEN" => "ASC"]
                                ]
                            );
    $response["data"] = $get_fotos_;
    print_r(json_encode($response));
}, $entidad."get_fotos_");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ============================== SOLICITUDES ================================
// ===========================================================================
// ===========================================================================

// ==================== OBTENER CATALOGOS SITIOS EPIS ROPA DE TRABAJO ===================== 
$router->map('GET', "$entidad/solicitudes/catalogos/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $catalogo_epis = $database->select("TBL_CUSTOM_ZONAEPI_CATALOGO_EPIS_SOLICITUDES", "*", ["ID_INSTANCIA" => $INSTANCIA,"ARCHIVADO" => 0, "ORDER" => ["NOMBRE" => "ASC"]]); 

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $catalogo_sitios = $database->select("TBL_CUSTOM_ZONAEPI_CATALOGO_SITIOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ORDER" => ["SITIO" => "ASC"]]);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $catalogo_ropa = $database->select("TBL_CUSTOM_ZONAEPI_CATALOGO_ROPA_TRABAJO", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ORDER" => ["NOMBRE" => "ASC"]]);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    
    $catalogo_areas = $database->select("TBL_CUSTOM_ZONAEPI_CATALOGO_AREAS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ORDER" => ["AREAS" => "ASC"]]);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }


    $data = [];

    $data["EPIS"] = $catalogo_epis;
    $data["ROPA"] = $catalogo_ropa;
    $data["SITIOS"] = $catalogo_sitios;
    $data["AREAS"] = $catalogo_areas;

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener el catálogo de EPIs";
        $response["message"] = ["No se pudo encontrar el catálogo de EPIs: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_proveedores_mas_ventas_x_cliente");

// =================== INSERTAR NUEVA SOLICITUD ======================================
$router->map('POST', "$entidad/solicitudes/nueva_solicitud/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $infoSolicitud = json_decode($json);   

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function ($database) use (&$infoSolicitud, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        // Insertar la información general de la solicitud.
        $info_general = $database->insert("TBL_CUSTOM_ZONAEPI_SOLICITUDES",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO_SOLICITUD" => $infoSolicitud->TIPO_SOLICITUD,
                        "NOMBRE_CREADOR" => $infoSolicitud->SOLICITANTE,
                        "FOLIO" => $infoSolicitud->FOLIO,
                        "ESTATUS" => "RECIBIDO",
                        "ID_SOLICITANTE" => $USUARIO,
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

        $id_solicitud = $database->id();

        foreach($infoSolicitud->ARTICULOS as $articulo){

            $database->insert("TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_SOLICITUD" => $id_solicitud,
                                    "NOMBRE" => $articulo->NOMBRE,
                                    "TECNOLOGIA" => $articulo->SITIO->TECNOLOGIA,
                                    "SITIO" => $articulo->SITIO->SITIO,
                                    "RAZON_SOCIAL" => $articulo->SITIO->RAZON_SOCIAL,
                                    "CANTIDAD" => $articulo->CANTIDAD,
                                    "TALLA" => $articulo->TALLA,
                                    "COMENTARIOS" => $articulo->COMENTARIOS,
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
    
        }

        $respuestas = $infoSolicitud->RESPUESTAS;

        if($infoSolicitud->FORMULARIO){
            
            $formulario = $database->insert("TBL_CUSTOM_ZONAEPI_SOLICITUDES_FORMULARIO",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_SOLICITUD" => $id_solicitud,
                                                    "NOMBRE" => $respuestas->NOMBRE,
                                                    "CORREO" => $respuestas->CORREO,
                                                    "AREA" => $respuestas->AREA,
                                                    "OTRO_AREA" => $respuestas->OTRO_AREA,
                                                    "SITIO" => $respuestas->SITIO,
                                                    "JEFE" => $respuestas->JEFE,
                                                    "SITUACION" => $respuestas->SITUACION,
                                                    "PERIORICIDAD" => $respuestas->PERIORICIDAD,
                                                    "PRIMER_VISITA" => $respuestas->PRIMER_VISITA,
                                                    "VISITA" => $respuestas->VISITA,
                                                    "OTRO_VISITA" => $respuestas->OTRO_VISITA,
                                                    "ACTIVIDAD" => $respuestas->ACTIVIDAD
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

        $response ["response"] = "success";
        $response ["message"] = "La solicitud fue generada de manera exitosa.";
        $response ["title"] = "¡Solicitud generada correctamente!";
    } 
    else
    {
        
        $response ["response"] = "error";
        $response ["title"] = "Error al generar solicitud";
        $response ["message"] = "Hubo un problema al intentar generar la solicitud.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje:".$mensaje_error .
                                "<br><strong>Contacte a su administrador.</strong>";
    }
    print_r(json_encode($response));    

}, $entidad . "_insert_nueva_solicitud");

// ================ GET ALL SOLICITUDES =================
$router->map( 'GET', "$entidad/solicitudes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $codigo_error = "";
    $mensaje_error = "";

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $estatus = isset($_REQUEST['estatus']) ? $_REQUEST['estatus'] : null;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $select = "TBL_CUSTOM_ZONAEPI_SOLICITUDES";
    $join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["TBL_CUSTOM_ZONAEPI_SOLICITUDES.USUARIO_CREACION" => "ID"]];
    $from = [
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ID",        
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.FOLIO",  
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.TIPO_SOLICITUD",
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ESTATUS",                  
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.NOMBRE_CREADOR",   
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.FECHA_CREACION",
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ACUSE",
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.NOMBRE_ACUSE",
                "TBL_SUPERADMIN_USUARIOS.NOMBRE"
            ];
    $where =[
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ARCHIVADO" => 0,
                "LIMIT" => [$offset, $limit],
                "ORDER" => ["TBL_CUSTOM_ZONAEPI_SOLICITUDES.ID" => "DESC"]
            ];  

    if ($estatus) {
        $where["TBL_CUSTOM_ZONAEPI_SOLICITUDES.ESTATUS"] = $estatus;
    } 

    $data = $database->select($select, $join, $from, $where);      

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }    

    foreach($data as $key => $solicitud){
        $data[$key]["CANTIDAD"] = $database->count("TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_SOLICITUD" => $solicitud["ID"]]);

        if($database->has("TBL_CUSTOM_ZONAEPI_SOLICITUDES_FORMULARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_SOLICITUD" => $solicitud["ID"]])){
            $data[$key]["FORMULARIO"] = true;
            $data[$key]["RESPUESTAS"] = $database->get("TBL_CUSTOM_ZONAEPI_SOLICITUDES_FORMULARIO","*",["ID_INSTANCIA" => $INSTANCIA, "ID_SOLICITUD" => $solicitud["ID"]]);
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

    }    

    $total_where = [
        "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_CUSTOM_ZONAEPI_SOLICITUDES.ARCHIVADO" => 0
    ];

    if ($estatus) {
        $total_where["TBL_CUSTOM_ZONAEPI_SOLICITUDES.ESTATUS"] = $estatus;
    }

    $total = $database->count($select, $total_where);     

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
        $response["total"] = $total;
    } 
    else {
        $response["response"] = "error";           
        $response["title"] = "Error al obtener la bitácora de solicitudes.";
        $response["message"] = ["No se pudo encontrar la bitácora de solicitudes: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad."get_zonaepi_solicitudes");

// ================ GET SINGLE SOLICITUD =======================
$router->map('GET', "$entidad/solicitudes/detalles_solicitud/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $detalles_solicitud = [];
    $solicitante = "";
    $tipo_solicitud = "";

    $id_solicitud = $_REQUEST["ID_SOLICITUD"];

    $respuesta = $database->action(function ($database) use ( &$detalles_solicitud, &$solicitante, &$tipo_solicitud, &$id_solicitud, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        // Insertar la información general de la solicitud.
        $detalles_solicitud = $database->select("TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES",
                                [
                                    "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                    "[><]TBL_CUSTOM_ZONAEPI_SOLICITUDES" => ["ID_SOLICITUD" => "ID"]
                                ],
                                [
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_INSTANCIA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_SOLICITUD",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.NOMBRE",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.TECNOLOGIA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.SITIO",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.RAZON_SOCIAL",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.CANTIDAD",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.TALLA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.COMENTARIOS",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.FECHA_CREACION",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUDES.NOMBRE_CREADOR",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUDES.TIPO_SOLICITUD",
                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(SOLICITANTE)",
                                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                    "TBL_SUPERADMIN_USUARIOS.EMAIL"
                                ],
                                [
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_SOLICITUD" => $id_solicitud,
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ARCHIVADO" => 0
                                ]
        );
        if($database->has("TBL_CUSTOM_ZONAEPI_SOLICITUDES_FORMULARIO",["ID_INSTANCIA" => $INSTANCIA, "ID_SOLICITUD" => $id_solicitud])){
            $nombre = $database->get("TBL_CUSTOM_ZONAEPI_SOLICITUDES_FORMULARIO",["NOMBRE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SOLICITUD" => $id_solicitud]);
            $solicitante = $nombre["NOMBRE"];
        }
        else if($detalles_solicitud[0]["NOMBRE_CREADOR"] != null){
            $solicitante = $detalles_solicitud[0]["NOMBRE_CREADOR"];
        }
        else{
            $solicitante = $detalles_solicitud[0]["SOLICITANTE"];
        }        

        if($detalles_solicitud[0]["TIPO_SOLICITUD"] != null){
            $tipo_solicitud = $detalles_solicitud[0]["TIPO_SOLICITUD"];
        }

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

        $response ["response"] = "success";
        $response ["message"] = "Se obtuvieron los detalles de la solicitud de manera exitosa.";     
        $response["data"] = $detalles_solicitud;   
        $response["solicitante"] = $solicitante;
        $response["tipo_solicitud"] = $tipo_solicitud;
    } 
    else
    {
        
        $response ["response"] = "error";
        $response ["title"] = "Error al obtener los detalles de la solicitud";
        $response ["message"] = "Hubo un problema al intentar obtener los detalles de la solicitud.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje:".$mensaje_error .
                                "<br><strong>Contacte a su administrador.</strong>";
    }
    print_r(json_encode($response)); 

}, $entidad."get_detalles_solicitud");

// =================== PUT ESTATUS SOLICITUD ==================
$router->map('PUT', "$entidad/solicitudes/completadas/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = '';

    $respuesta = $database->action(function ($database) use ( &$data, &$codigo_error, &$tipo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $actualizacion = $database->update("TBL_CUSTOM_ZONAEPI_SOLICITUDES",
                [
                    "ESTATUS" => $data->ESTATUS,
                    "ACUSE" => $data->ACUSE,
                    "NOMBRE_ACUSE" => $data->NOMBRE_ACUSE,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "ID" => $data->ID,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
    }, true);

    $response = [
        "response" => $respuesta ? "success" : "error",
        "message" => $respuesta ? "Operación realizada correctamente" : $mensaje_error,
        "error_code" => $respuesta ? null : $codigo_error,
        "error_type" => $respuesta ? null : $tipo_error,
    ];

    print_r(json_encode($response)); 

}, $entidad."put_estatus_solicitud");

// =================== GET CANTIDAD CONTRACTUAL BY SITIO ==================
$router->map('GET', "$entidad/solicitudes/cantidad_contractual/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $cantidad = 0;

    $id_ropa = $_REQUEST["id_ropa"];
    $id_sitio = $_REQUEST["id_sitio"];

    $respuesta = $database->action(function ($database) use ( &$id_sitio, &$id_ropa, &$codigo_error, &$cantidad, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $id_situacion = $database->get("TBL_CUSTOM_ZONAEPI_CATALOGO_SITIOS", ["SITUACION_CONTRACTUAL"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_sitio]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $cantidad = $database->get("TBL_CUSTOM_ZONAEPI_CATALOGO_ROPA_TRABAJO_CANTIDADES",
                                [
                                    "CANTIDAD"
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ROPA_TRABAJO" => $id_ropa,
                                    "ID_SITUACION_CONTRACTUAL" => $id_situacion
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

        $response ["response"] = "success";
        $response ["message"] = "Se obtuvo la cantidad fija por sitio del equipo.";     
        $response["cantidad"] = $cantidad["CANTIDAD"]; 
        // $response["last"] = $database->last(); 
    }
    else
    {
        
        $response ["response"] = "error";
        $response ["title"] = "Error al obtener los detalles de la solicitud";
        $response ["message"] = "Hubo un problema al intentar obtener los detalles de la solicitud.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje:".$mensaje_error .
                                "<br><strong>Contacte a su administrador.</strong>";
    }
    print_r(json_encode($response)); 

}, $entidad."get_cantidad_contractual");

// ================ GET INFO SOLICITUD BY SITIO =================

$router->map('GET', "$entidad/solicitudes/sitio/detalles/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $detalles = [];
    $solicitud_sitio = $_REQUEST["SITIO"];

    $respuesta = $database->action(function ($database) use (&$detalles, &$solicitud_sitio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {

        $detalles = $database->select("TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES",
                                [
                                    "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                    "[><]TBL_CUSTOM_ZONAEPI_SOLICITUDES" => ["ID_SOLICITUD" => "ID"]
                                ],
                                [
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_INSTANCIA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_SOLICITUD",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.NOMBRE",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.TECNOLOGIA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.SITIO",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.RAZON_SOCIAL",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.CANTIDAD",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.TALLA",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.COMENTARIOS",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.FECHA_CREACION",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUDES.NOMBRE_CREADOR",
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUDES.TIPO_SOLICITUD",
                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(SOLICITANTE)",
                                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                    "TBL_SUPERADMIN_USUARIOS.EMAIL"
                                ],
                                [
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.SITIO" => $solicitud_sitio,
                                    "TBL_CUSTOM_ZONAEPI_SOLICITUD_DETALLES.ARCHIVADO" => 0
                                ]
        );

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
        $response["message"] = "Se obtuebieron los detalles del sitio de manera exitosa.";
        $response["data"] = $detalles;
    }

    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del sitio solicitado.";
        $response["message"] = ["Hubo un problema al intentar obtener los detalles del sitio: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));

}, $entidad."get_detalles_solicitud_sitio");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================


// ===========================================================================
// ===========================================================================
// ============================ DESCARGAS EXCEL ==============================
// ===========================================================================
// ===========================================================================

// ================ GET ALL EQUIPOS PROTECCION  DESCARGA EXCEL =================
$router->map( 'GET', "$entidad/equipos_proteccion/descarga_excel/", function(){

    global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];
    $parque = $_REQUEST['parq'];        
    $estado = $_REQUEST['estado'];

    $and_estado = "";
    $and_parque = "";
    if($estado){
        $and_estado = "AND ESTADO = '" .$estado."'";
    }
    if($parque){
        $and_parque = "AND ID_PARQUE = '" .$parque . "'";
    }

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    if($busqueda == null || $busqueda == "null"){
        $results = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
        ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_DEVOLUCION(FECHA_MANTENIMIENTO)","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CREACION",
        "TBL_SUPERADMIN_USUARIOS.NOMBRE(CREADOR)",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"],
        Medoo\Medoo::raw( "WHERE 
            TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA            
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0
            $and_parque
            $and_estado
            ORDER BY TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION DESC" )
        );  
    }  
    else{
        $results = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_DEVOLUCION(FECHA_MANTENIMIENTO)","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CREACION",
        "TBL_SUPERADMIN_USUARIOS.NOMBRE(CREADOR)",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"],
        Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO LIKE '%$busqueda%')
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA = $INSTANCIA        
            AND TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.VISIBLE = 0
            AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
            $and_parque
            $and_estado
            ORDER BY TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION DESC" )
        );   
    }

    foreach ($results as $key => $equipo) {
        if ($equipo["ESTADO"] != "disponible") {
            $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES","FECHA_FIN",["ID_INSTANCIA" => $INSTANCIA, "ID_EQUIPO_PROTECCION"=>$equipo["ID"],"ARCHIVADO"=>0,"STATUS"=>"activa"]);
            $results[$key]["FECHA_DEVOLUCION"] = $fechaAsign;
        }
        if ($equipo["ESTADO"] === 'asignado' || $equipo["ESTADO"] === 'por devolver'){
            $encargado = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE",
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO",
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_EQUIPO_PROTECCION"=>$equipo["ID"],
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO"=>0,
                                                "STATUS"=>"activa"
                                            ]
                                        );
            $results[$key]["ENCARGADO"] = $encargado;
        }   
        $fecha_actual = date('Y-m-d');
        $fecha_formato = date('d/m/Y', strtotime($equipo["PROXIMA_INSPECCION"]));
        $fecha_timestamp = strtotime($equipo["PROXIMA_INSPECCION"]);
        $fecha_actual_timestamp = strtotime($fecha_actual);
        if ($fecha_timestamp < $fecha_actual_timestamp) {
            $results[$key]["PROXIMA_INSPECCION"] = "Vencida ".$fecha_formato;
        } else {
            $results[$key]["PROXIMA_INSPECCION"] = "Próxima ".$fecha_formato;
        }
    }

    $response["response"] = "ok";
    $response["data"] = $results;         

    print_r(json_encode($response));

}, $entidad."get_zonaepi_equipos_proteccion_all_excel");

// =============== GET ALL ASIGNACIONES DESCARGA EXCEL ==================
$router->map( 'GET', "$entidad/asignaciones/descarga_excel/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $and_fecha = "";
    $and_tecnico = "";
    if ($_REQUEST['f']) {
        $and_fecha = "AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION LIKE '%" . $_REQUEST['f'] . "%'";
    }
    if($_REQUEST['t'] != null && $_REQUEST['t'] != "null"){
        $and_tecnico = "AND ID_TECNICO = '" . $_REQUEST['t'] ."'";
    }                    

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    $colabParque = $database->get("TBL_CUSTOM_ZONAEPI_SUPERADMIN","*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $colaborador["EMAIL"]]);
    $colabId = $colabParque["ID"];

    if($database->has("TBL_CUSTOM_ZONAEPI_SUPERADMIN",["EMAIL" => $colaborador["EMAIL"]])){
        $parquesId = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",["ID_PARQUE"],["ID_INSTANCIA" => $INSTANCIA, "ID_SUPERADMIN" => $colabId, "ARCHIVADO" => 0]);
    };
    
    $and = "";
    foreach($parquesId as $key => $parques){
        $count = count($parquesId);
        if ($key != $count-1){
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"]. " OR ";
        }
        else{
            $and .= " TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_PARQUE = ". $parques["ID_PARQUE"];
        }
    }

    if($busqueda == null || $busqueda == "null"){        
        $results = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", ["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"],"[><]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.COMENTARIOS_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION", "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.USUARIO_CREACION(CREADOR)",
        "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(NOMBRE_TEC)","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE"],
            Medoo\Medoo::raw( "WHERE ($and)
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
                $and_fecha
                $and_tecnico
                ORDER BY TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID DESC" )
        );
    }
    else{
        $results = $database->select("TBL_CUSTOM_ZONAEPI_ASIGNACIONES", ["[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"],"[><]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["ID_EQUIPO_PROTECCION" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_INICIO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_FIN","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.COMENTARIOS_DEVOLUCION","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.FECHA_CREACION", "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_ASIGNACIONES.USUARIO_CREACION(CREADOR)",
        "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(NOMBRE_TEC)","TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
        "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.EPPEPC","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO","TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE"],
            Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE LIKE '%$busqueda%')
            AND ($and)
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA = $INSTANCIA
            AND TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO = 0
                $and_fecha
                $and_tecnico
                ORDER BY TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID DESC" )
        );
    }

    $response["response"] = "ok";
    $response["data"] = $results;
    
 

    print_r(json_encode($response));

}, $entidad."buscar_asignaciones_excel");

// ================ GET ALL EQUIPOS GENERICOS DESCARGA EXCEL ==================
$router->map('GET', "$entidad/equipos_genericos/descarga_excel/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $parque = $_REQUEST['parq'];
    $busqueda = $_REQUEST['b'];

    $and = [];

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    
    $colaborador_parques = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_SUPERADMIN" => ["ID_SUPERADMIN" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_PARQUE"
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL" => $colaborador["EMAIL"],
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ARCHIVADO" => 0
                                            ]
    );        

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    foreach($colaborador_parques as $key => $parques){
        array_push($and, $parques["ID_PARQUE"]);
    } 

    if($parque){
        $and_parque = "AND ID_PARQUE = '" .$parque . "'";
    }
    else{
        $and_parque = "AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE IN (". implode(',', $and) .")";
    }

    $from = "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS";
    $join = ["[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],"[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]];
    $columns = ["TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_PARQUE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.IMAGEN","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.CANTIDAD","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO","TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.FECHA_CREACION",
    "TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.USUARIO_CREACION(CREADOR)","TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)","TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"];        

    if($busqueda == null || $busqueda == "null"){   
        $equipos_genericos = $database->select($from,$join,$columns, 
                                                Medoo\Medoo::raw( "WHERE TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0 
                                                                AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA 
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                                AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                                $and_parque
                                                                ORDER BY ID DESC" 
                                                                )
                                        );         
    }
    else{
        $equipos_genericos = $database->select($from,$join,$columns, 
                                                    Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.NOMBRE LIKE '%$busqueda%' OR TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MARCA LIKE '%$busqueda%' OR        TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.MODELO LIKE '%$busqueda%')
                                                                    AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ARCHIVADO = 0 
                                                                    AND TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS.ID_INSTANCIA = $INSTANCIA
                                                                    AND TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA = $INSTANCIA
                                                                    AND TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO = 0
                                                                    $and_parque
                                                                    ORDER BY ID DESC" 
                                                                    )
                                            );        
    }
    

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    $response["response"] = "success";
    $response["data"] = $equipos_genericos;

    print_r(json_encode($response));
}, $entidad."get_zonaepi_equipos_genericos_single_excel");

// =================== CORTE DE CAJA - EQUIPOS CADUCADOS =====================
$router->map('GET', "$entidad/corte_de_caja/equipos_caducados/", function(){
    global $database, $USUARIO, $INSTANCIA, $mailjet, $mailjet_resources, $email_result;

    $envioCorreo = $_REQUEST["envioCorreo"];
    $valorBooleano = filter_var($envioCorreo, FILTER_VALIDATE_BOOLEAN);
    
    $and = [];
    $correoFaltante = false;
    $fecha_actual = date('Y-m-d');
    $fechaSiguienteMes = date('Y-m-d', strtotime('+1 month', strtotime($fecha_actual)));

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);
    
    $colaborador_parques = $database->select("TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_SUPERADMIN" => ["ID_SUPERADMIN" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_PARQUE"
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN.EMAIL" => $colaborador["EMAIL"],
                                                "TBL_CUSTOM_ZONAEPI_SUPERADMIN_PARQUES.ARCHIVADO" => 0
                                            ]
    );        

    foreach($colaborador_parques as $key => $parques){
        array_push($and, $parques["ID_PARQUE"]);
    }              

    $equipos_caducados = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_PARQUE" => ["ID_PARQUE" => "ID"],
                                                "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]
                                            ], 
                                            [
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID",                                                                                                          
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE",                                                                                                         
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_FABRICACION", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_COMPRA", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_DEVOLUCION(FECHA_MANTENIMIENTO)", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CADUCIDAD", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PROXIMA_INSPECCION", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ESTADO", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.OBSERVACIONES", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.FECHA_CREACION", 
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.USUARIO_CREACION(CREADOR)",
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_CREADOR)",
                                                "TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE(PARQUE)"                                                     
                                            ], 
                                            [
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_PARQUE.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_CUSTOM_ZONAEPI_PARQUE.ARCHIVADO" => 0,
                                                "FECHA_CADUCIDAD[<]" => $fechaSiguienteMes,
                                                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ARCHIVADO" => 0,
                                                "AND" => [
                                                    "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE" => $and
                                                ],
                                                "ORDER" => ["FECHA_CADUCIDAD" => "DESC"]
                                            ]
    ); 
    
    foreach($equipos_caducados as $key => $equipo){

        if($equipo["FECHA_CADUCIDAD"] < $fecha_actual){
            $equipos_caducados[$key]["ESTADO_CADUCIDAD"] = "EQUIPO CADUCADO";
        }
        else{
            $equipos_caducados[$key]["ESTADO_CADUCIDAD"] = "PROXIMO A CADUCAR";
        }
        if ($equipo["ESTADO"] != "disponible") {
            $fechaAsign = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                            "FECHA_FIN",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_EQUIPO_PROTECCION"=>$equipo["ID"],
                                                "ARCHIVADO"=>0,"STATUS"=>"activa"
                                            ]
                                        );
            $resuequipos_caducadoslts[$key]["FECHA_DEVOLUCION"] = $fechaAsign;                
        }
        if ($equipo["ESTADO"] === 'asignado' || $equipo["ESTADO"] === 'por devolver'){

            $encargado = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                                            [
                                                "[><]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE",
                                                "TBL_CUSTOM_ZONAEPI_TECNICO.EMAIL",
                                                "TBL_CUSTOM_ZONAEPI_TECNICO.TELEFONO",
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO",
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID"
                                            ],
                                            [
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_INSTANCIA" => $INSTANCIA,
                                                "ID_EQUIPO_PROTECCION"=>$equipo["ID"],
                                                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ARCHIVADO"=>0,
                                                "STATUS"=>"activa"
                                            ]
                                        );

            $equipos_caducados[$key]["ENCARGADO"] = $encargado;       

            if($encargado["EMAIL"] != "" && $valorBooleano){                

                $additional_variables = [
                    "nombre_tecnico"=>$encargado["NOMBRE"],
                    "epp"=>$equipo["NOMBRE"],
                    "numero_serie"=>$equipo["NUMERO_SERIE"],
                    "status"=>" ha caducado o esta próximo a caducar"
                ];

                $body = [
                    'Messages' => [
                    [
                        'From' => [
                        'Email' =>"no-responder@clevercloudapp.com",
                        'Name' => "Enel"
                        ],
                        'To' => [
                        [
                            'Email' => $encargado["EMAIL"],
                            'Name' => $encargado["NOMBRE"]
                        ]
                        ],
                        'TemplateID' => 5317445,
                        'TemplateLanguage'=> true,
                        'Subject' => "Enel - Retorno de Equipo caducado",
                        'Variables' => $additional_variables

                    ]
                    ]
                ];
                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $statusEmail = $email_result->getData();

            }
            else if ($encargado["EMAIL"] == "" && $valorBooleano){
                $correoFaltante = true;
            }

        }                                         


        $fecha_actual = date('Y-m-d');
        $fecha_formato = date('d/m/Y', strtotime($equipo["PROXIMA_INSPECCION"]));
        $fecha_timestamp = strtotime($equipo["PROXIMA_INSPECCION"]);
        $fecha_actual_timestamp = strtotime($fecha_actual);

        if ($fecha_timestamp < $fecha_actual_timestamp) {
            $equipos_caducados[$key]["PROXIMA_INSPECCION"] = "Vencida ".$fecha_formato;
        } else {
            $equipos_caducados[$key]["PROXIMA_INSPECCION"] = "Próxima ".$fecha_formato;
        }
    }

    $response["correoFaltante"] = $correoFaltante;
    $response["envioCorreo"] = $valorBooleano;
    $response["total"] = count($equipos_caducados);
    $response["data"] = $equipos_caducados;


    print_r(json_encode($response));
}, $entidad."_get_equipos_caducados");

// ================ GET ALL SITIOS ZONAEPI =================

$router->map('GET', "$entidad/solicitudes/sitios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $sitios = $database->select("TBL_CUSTOM_ZONAEPI_CATALOGO_SITIOS", 
                                    "*", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA, 
                                        "ARCHIVADO" => 0, 
                                        "ORDER" => ["SITIO" => "ASC"]
                                    ]
                                );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["data"] = $sitios;
    }

    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener los sitios.";
        $response["message"] = ["No se pudo encontrar el catálogo de sitios: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));

}, $entidad."get_zonaepis_sitios");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ==================== FUNCIONALIDADES EXTRA - SERVICIO =====================
// ===========================================================================
// ===========================================================================

// ================ GET INFO USUARIO PANEL ============================
$router->map('GET', "$entidad/informacion/usuario_panel/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $colaborador = $database->get("TBL_SUPERADMIN_USUARIOS","*",["ID" => $USUARIO]);

    $response["response"] = "succes";
    $response["data"] = $colaborador;    
    print_r(json_encode($response));
}, $entidad."get_info_usuario_panel");

// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ========================== MÓDULO DE CATÁLOGOS ============================
// ===========================================================================
// ===========================================================================

// ================ GET ALL EPIS EN CATALOGO =================

$router->map( 'GET', "$entidad/equipos_proteccion_catalogo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $parque = $_REQUEST['parq'];
    $equipos = $_REQUEST['estado'];


    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $select = "TBL_CUSTOM_ZONAEPI_EPP_EPC";    
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_EPP_EPC.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_ZONAEPI_EPP_EPC.ARCHIVADO" => 0, "LIMIT" => [$offset, $limit]];
    $where["ORDER"] = ["DESCRIPCION_GENERAL" => "ASC"];

    $results = $database->select($select, $from, $where);            

    unset($where["LIMIT"]); 
    $total = $database->count($select, $where);            

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    $response["response"] = "success";        
    $response["data"] = $results;        
    $response["total"] = $total;


    print_r(json_encode($response));

}, $entidad."get_equipos_proteccion_catalogo_all");

// =============== BUSCAR EPP ==================

$router->map( 'GET', "$entidad/buscar/equipos_proteccion_catalogo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $total = $database->count("TBL_CUSTOM_ZONAEPI_EPP_EPC", "*",
    Medoo\Medoo::raw( "WHERE (DESCRIPCION_GENERAL LIKE '%$busqueda%' OR MARCA_REFERENCIA LIKE '%$busqueda%' OR MODELO LIKE '%$busqueda%')    
                       AND ID_INSTANCIA = $INSTANCIA
                       AND ARCHIVADO = 0" 
                    )
    );
    
    $results = $database->select("TBL_CUSTOM_ZONAEPI_EPP_EPC", "*",
    Medoo\Medoo::raw( "WHERE (DESCRIPCION_GENERAL LIKE '%$busqueda%' OR MARCA_REFERENCIA LIKE '%$busqueda%' OR MODELO LIKE '%$busqueda%')
                        AND TBL_CUSTOM_ZONAEPI_EPP_EPC.ID_INSTANCIA = $INSTANCIA
                        AND TBL_CUSTOM_ZONAEPI_EPP_EPC.ARCHIVADO = 0
                        ORDER BY TBL_CUSTOM_ZONAEPI_EPP_EPC.DESCRIPCION_GENERAL ASC
                        LIMIT $limit OFFSET $offset" 
                    )
    );    
    

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    // $response["buscar"] = $busqueda;        

    print_r(json_encode($response));

}, $entidad."_search_equipos_proteccion_catalogo");

// ================ GET ALL EPIS EN CATALOGO EXCEL =================

$router->map( 'GET', "$entidad/equipos_proteccion_catalogo/descarga_excel/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $select = "TBL_CUSTOM_ZONAEPI_EPP_EPC";    
    $from = "*";
    $where = ["TBL_CUSTOM_ZONAEPI_EPP_EPC.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_ZONAEPI_EPP_EPC.ARCHIVADO" => 0];
    $where["ORDER"] = ["DESCRIPCION_GENERAL" => "ASC"];

    $results = $database->select($select, $from, $where);                   

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    $response["response"] = "success";        
    $response["data"] = $results;        

    print_r(json_encode($response));

}, $entidad."get_equipos_proteccion_catalogo_excel");

// =============== ARCHIVAR EQUIPO EN CATALOGO =======================

$router->map( 'POST', "$entidad/archivar/equipo_catalogo/", function (){

    global $database, $INSTANCIA, $USUARIO;

    $equipo = $database->update("TBL_CUSTOM_ZONAEPI_EPP_EPC",
                                    [
                                        "ARCHIVADO" => 1
                                    ],
                                    [
                                        "ID" => $_REQUEST["id"], 
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                );

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response["response"] = "success";    
    print_r(json_encode($response));
}, $entidad."archivar_equipo_catalogo");

// ================ UPLOAD IMAGEN PRODUCTO =================
$router->map('POST', "$entidad/upload_by_name/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $output_dir = $global_repopath . "/public";

    if(isset($_FILES["myFile"])){
        $response = array();

        if(!is_array($_FILES["myFile"]["name"]))
        {
            set_time_limit(0);

            // DEFAULT NAME
            $file = $_FILES["myFile"]["name"];

            // CHANGE NAME
            if(isset($_REQUEST["name"]) && $_REQUEST["name"] != "") 
            {
                $file = $_REQUEST["name"];
            }

            // VALIDATE NAME
            if($file == "") 
            {
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "No se pudo guardar el archivo"
                            ];               
                echo json_encode($response);
                die();
            }

            // FORMAT NAME
            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".webp", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

            // CHECK IF FILE EXISTS
            if(file_exists($output_dir . "/" . $fileName)) 
            {                
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "El archivo ya existe"
                            ];     
                echo json_encode($response);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if($moved) 
            {                
                $response = [ 
                                "response" => "success",
                                "title" => "Error al guardar el archivo",
                                "message" => "El archivo se ha guardado correctamente",
                                "data" => $fileName
                            ];    
                echo json_encode($response);
            } 
            else 
            {
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "No se guardó el archivo: ".  $output_dir . "/" . $fileName
                            ];  
                echo json_encode($response);
            }
        } 
        else 
        {            
            $response = [ 
                "response" => "error",
                "title" => "Error al guardar el archivo",
                "message" => "No se aceptan multiples archivos"
            ];  
            echo json_encode($response);
            die();
        }
    }
}, $entidad."upload_by_name");

// ================ GET SINGLE EPP =================

$router->map( 'GET', "$entidad/equipo_proteccion_catalogo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $get_single_epp = $database->get("TBL_CUSTOM_ZONAEPI_EPP_EPC",
                                                    "*",
                                                    [
                                                        "ID" => $_REQUEST["id"], 
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                );

    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "succcess";
        $response["data"] = $get_single_epp;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del equipo de protección.";
        $response["message"] = ["No se pudo obtener la información del equipo de protección: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));
}, $entidad."_get_single_equipos_proteccion_catalogo");

// ================ INSERT EQUIPO CATALOGO =================

$router->map( 'POST', "$entidad/equipo_proteccion_catalogo/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $json = file_get_contents("php://input");
    $epp = json_decode($json);
        
    $update_epp = $database->insert("TBL_CUSTOM_ZONAEPI_EPP_EPC",
                                        [       
                                            "ID_INSTANCIA" => $INSTANCIA,                                                                 
                                            "DESCRIPCION_GENERAL" => $epp->NOMBRE,
                                            "MARCA_REFERENCIA" => $epp->MARCA,
                                            "MODELO" => $epp->MODELO,                                            
                                            "APOYO_VISUAL" => $epp->IMAGEN
                                        ]
                                    );

    $error_info = $database->error(); 

    if($error_info[2]){
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro insertado con éxito.";        
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }              

    print_r(json_encode($response));
}, $entidad."_insert_equipos_proteccion_catalogo");

// ================ UPDATE EQUIPO CATALOGO =================

$router->map( 'PUT', "$entidad/equipo_proteccion_catalogo/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $json = file_get_contents("php://input");
    $epp = json_decode($json);
        
    $update_epp = $database->update("TBL_CUSTOM_ZONAEPI_EPP_EPC",
                                        [                                                                      
                                            "DESCRIPCION_GENERAL" => $epp->NOMBRE,
                                            "MARCA_REFERENCIA" => $epp->MARCA,
                                            "MODELO" => $epp->MODELO,                                            
                                            "APOYO_VISUAL" => $epp->IMAGEN,
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,    
                                            "ID" => $epp->ID
                                        ]
                                    );

    $error_info = $database->error(); 

    if($error_info[2]){
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro actualizado con éxito.";        
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }              

    print_r(json_encode($response));
}, $entidad."_update_equipos_proteccion_catalogo");


// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================
// ===========================================================================

// ===========================================================================
// ===========================================================================
// ===================== DESPLEGABLES COLABORADORES ==========================
// ===========================================================================
// ===========================================================================

// ================ GET ALL TIPOS DE PERSONAL =================
$router->map('GET', "$entidad/get_all_tipos_personal/", function() {
    global $database, $INSTANCIA;
    
    $tipos_personal = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO_TIPO_PERSONAL", "*", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    
    $response = array(
        "response" => "ok",
        "data" => $tipos_personal
    );
    
    print_r(json_encode($response));
}, $entidad."get_all_tipos_personal");


// ================ GET ALL PUESTOS DE TRABAJO=================
$router->map('GET', "$entidad/get_all_puesto_trabajo/", function() {
    global $database, $INSTANCIA;

    $puesto_trabajo = $database->select("TBL_CUSTOM_ZONAEPI_TECNICO_PUESTO_TRABAJO", "*", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    
    $response = array(
        "response" => "ok",
        "data" => $puesto_trabajo
    );
    
    print_r(json_encode($response));
}, $entidad."get_all_puesto_trabajo");


// =============== NUEVO SERVICIO GET_INSTANCIA =============
$router->map('GET', "$entidad/get_instancia/", function() {
    global $database, $INSTANCIA;

    // Obtener la instancia de la base de datos usando el ID en $INSTANCIA
    $instancia = $database->get('TBL_SUPERADMIN_INSTANCIAS', '*', ['ID' => $INSTANCIA]);

    // Verificar si se encontró la instancia
    if ($instancia) {
        $response = [
            'response' => 'success',
            'data' => $instancia
        ];
    } else {
        $response = [
            'response' => 'error',
            'message' => 'No se encontró la instancia.'
        ];
    }

    // Enviar la respuesta en formato JSON
    echo json_encode($response);
});

//////////// NUEVO SERVICIO PARA PAQUETES DE PLANES ///////////

$router->map('GET', "$entidad/verificar_carga_equipos/", function() {
    global $database, $INSTANCIA;

    // Obtener el plan y los equipos registrados actuales
    $planInstancia = $database->get('TBL_CUSTOM_ZONAEPI_PLANES_INSTANCIAS', [
        'ID_PLAN', 'EQUIPOS_REG', 'EQUIPOS_GENER_REG'
    ], ['ID_INSTANCIA' => $INSTANCIA]);

    $plan = $database->get('TBL_CUSTOM_ZONAEPI_PLANES', [
        'EQUIPOS_CANT', 'EQUIPOS_GENER_CANT', 'NOMBRE_PLAN'
    ], ['ID' => $planInstancia['ID_PLAN']]);

    // Contar equipos de protección (COUNT)
    $equiposProteccionActuales = $database->count('TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION', [
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    // Sumar cantidades de equipos genéricos (SUM del campo CANTIDAD)
    $equiposGenericosActuales = $database->sum('TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS', 'CANTIDAD', [
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    // Ajuste del colchón de +10
    $colchonProteccion = 10;
    $colchonGenericos = 10;

    // Calcular los equipos restantes
    $equiposProteccionRestantes = ($plan['EQUIPOS_CANT'] + $colchonProteccion) - $equiposProteccionActuales;
    $equiposGenericosRestantes = ($plan['EQUIPOS_GENER_CANT'] + $colchonGenericos) - $equiposGenericosActuales;

    // Enviar los datos al frontend
    echo json_encode([
        'response' => 'success',
        'plan' => $plan['NOMBRE_PLAN'],
        'equiposProteccionRestantes' => $equiposProteccionRestantes,
        'equiposGenericosRestantes' => $equiposGenericosRestantes
    ]);
});


//////////// NUEVO SERVICIO PARA CONTAR EQUIPOS ACTUALES ////////////
$router->map('GET', "$entidad/contar_equipos_actuales/", function() {
    global $database, $INSTANCIA;

    // Contar equipos de protección (COUNT)
    $totalEquiposProteccion = $database->count('TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION', [
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    // Sumar cantidades de equipos genéricos (SUM de CANTIDAD)
    $totalEquiposGenericos = $database->sum('TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS', 'CANTIDAD', [
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    // Enviar el total de equipos de protección y la suma de equipos genéricos
    echo json_encode([
        'response' => 'success',
        'equiposProteccion' => $totalEquiposProteccion,
        'equiposGenericos' => $totalEquiposGenericos
    ]);
});


//////// NUEVO SERVICIO PARA ACTUALIZAR EL CONTEO DE EQUIPOS ////////
$router->map('POST', "$entidad/actualizar_conteo_equipos/", function() {
    global $database, $INSTANCIA;

    // Determinar el tipo de equipo (protección o genérico)
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    $tipoEquipo = $data['tipoEquipo']; // Puede ser 'proteccion' o 'generico'

    if ($tipoEquipo === 'proteccion') {
        $database->update('TBL_CUSTOM_ZONAEPI_PLANES_INSTANCIAS', [
            'EQUIPOS_REG[+]' => 1
        ], ['ID_INSTANCIA' => $INSTANCIA]);
    } else if ($tipoEquipo === 'generico') {
        $database->update('TBL_CUSTOM_ZONAEPI_PLANES_INSTANCIAS', [
            'EQUIPOS_GENER_REG[+]' => 1
        ], ['ID_INSTANCIA' => $INSTANCIA]);
    }

    echo json_encode(['response' => 'success', 'message' => 'Conteo actualizado']);
});

//////// NUEVO SERVICIO PARA VERIFICAR EL GUARDADO DE EQUIPO ////////
$router->map('POST', "$entidad/verificar_equipos_guardar/", function() {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    // Obtener el tipo de equipo
    $tipoEquipo = $data['tipoEquipo'];  // 'proteccion' o 'generico'
    $cantidadAInsertar = $data['cantidad']; // Cantidad de equipos a insertar

    // Obtener el plan asignado
    $planInstancia = $database->get('TBL_CUSTOM_ZONAEPI_PLANES_INSTANCIAS', [
        'ID_PLAN', 'EQUIPOS_REG', 'EQUIPOS_GENER_REG'
    ], ['ID_INSTANCIA' => $INSTANCIA]);

    $plan = $database->get('TBL_CUSTOM_ZONAEPI_PLANES', [
        'EQUIPOS_CANT', 'EQUIPOS_GENER_CANT', 'NOMBRE_PLAN'
    ], ['ID' => $planInstancia['ID_PLAN']]);

    if ($tipoEquipo === 'proteccion') {
        $equiposProteccionActuales = $database->count('TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION', [
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
    
        $colchonProteccion = 10;
        $limiteProteccion = $plan['EQUIPOS_CANT'];
        $equiposProteccionRestantes = ($limiteProteccion + $colchonProteccion) - $equiposProteccionActuales;
    
        // Actualizamos restando el equipo que se va a insertar
        $equiposProteccionRestantesDespues = $equiposProteccionRestantes - $cantidadAInsertar;
    
        if ($equiposProteccionRestantesDespues < 0) {
            // Límite superado, no permitir más adiciones
            echo json_encode([
                'response' => 'error',
                'message' => 'La cantidad de equipos supera el limite del plan adquirido.',
                'equiposProteccionRestantes' => 0
            ]);
            return;
        } elseif ($equiposProteccionRestantesDespues === 0 && $cantidadAInsertar === 1) {
            // Permitir añadir el último equipo y mostrar toastr.error
            echo json_encode([
                'response' => 'warning',
                'message' => 'Has alcanzado el límite de equipos de protección. Debes adquirir un paquete superior.',
                'equiposProteccionRestantes' => 0
            ]);
            return;
        } elseif ($equiposProteccionRestantesDespues <= $colchonProteccion) {
            // Advertencia si estamos dentro del colchón pero no en el límite
            echo json_encode([
                'response' => 'warning',
                'message' => 'Advertencia: Estás cerca del límite de equipos de protección. Restan ' . $equiposProteccionRestantesDespues . ' equipos.',
                'equiposProteccionRestantes' => $equiposProteccionRestantesDespues
            ]);
            return;
        } else {
            // Caso éxito, se añaden equipos sin advertencias
            echo json_encode([
                'response' => 'success',
                'equiposProteccionRestantes' => $equiposProteccionRestantesDespues,
                //'message' => 'Equipo de protección añadido correctamente. Restan ' . $equiposProteccionRestantesDespues . ' equipos.'
            ]);
        }
    }

    // Similar lógica para equipos genéricos (si aún es necesario)
    else if ($tipoEquipo === 'generico') {
        $equiposGenericosActuales = $database->sum('TBL_CUSTOM_ZONAEPI_EQUIPOS_GENERICOS', 'CANTIDAD', [
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
    
        $colchonGenericos = 10;
        $limiteGenericos = $plan['EQUIPOS_GENER_CANT'];
        $equiposGenericosRestantes = ($limiteGenericos + $colchonGenericos) - $equiposGenericosActuales;
    
        $equiposGenericosRestantesDespues = $equiposGenericosRestantes - $cantidadAInsertar;
    
        if ($equiposGenericosRestantesDespues < 0) {
            // Límite superado, no permitir más adiciones
            echo json_encode([
                'response' => 'error',
                'message' => 'La cantidad introducida supera el limite del plan adquirido. Solo puedes añadir ' . $equiposGenericosRestantes . ' equipos genericos.',
                'equiposGenericosRestantes' => 0
            ]);
            return;
        } elseif ($equiposGenericosRestantesDespues === 0 && $cantidadAInsertar > 0) {
            // Permitir añadir los últimos equipos y mostrar toastr.error
            echo json_encode([
                'response' => 'warning',
                'message' => 'Has alcanzado el límite de equipos genéricos. Debes adquirir un paquete superior.',
                'equiposGenericosRestantes' => 0
            ]);
            return;
        } elseif ($cantidadAInsertar > $equiposGenericosRestantes) {
            echo json_encode([
                'response' => 'error',
                'message' => 'Límite alcanzado. Solo puedes añadir hasta ' . $equiposGenericosRestantes . ' equipos genéricos.'
            ]);
            return;
        } elseif ($equiposGenericosRestantesDespues <= $colchonGenericos) {
            echo json_encode([
                'response' => 'warning',
                'message' => 'Advertencia: Estás cerca del límite. Solo puedes añadir ' . $equiposGenericosRestantesDespues . ' equipos más.',
                'equiposGenericosRestantes' => $equiposGenericosRestantesDespues
            ]);
            return;
        } else {
            echo json_encode([
                'response' => 'success',
                'equiposGenericosRestantes' => $equiposGenericosRestantesDespues,
                'message' => 'Equipos añadidos correctamente. Restantes: ' . $equiposGenericosRestantesDespues
            ]);
        }
    }
});

// ==================== GET PRODUCTOS EQUIPO PROTECCION (PARA ENVIAR A MANTENIMIENTO) =====================
$router->map('GET', "$entidad/enviar_mantenimiento/equipo_proteccion/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';

    $equipo_proteccion = [];
    $id_parque = $_REQUEST['id_parque'];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$equipo_proteccion, &$INSTANCIA, &$id_parque)
    {
        // 1. Obtener todos los equipos que necesitan revisión
        $equipos = $database->select(
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", 
            [
                "ID", "NOMBRE", "MARCA", "NUMERO_SERIE", "ID_PARQUE"
            ],
            [
                "ID_PARQUE" => $id_parque,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "VISIBLE" => 0,
                "ESTADO" => "necesita revision"
            ]
        );

        // 2. Para cada equipo, obtener su asignación más reciente
        $equipo_proteccion = [];
        foreach ($equipos as $equipo) {
            // Obtener la asignación más reciente para este equipo
            $asignacion = $database->get(
                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                [
                    "[>]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]
                ],
                [
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.NOMBRE_PROYECTO(PROYECTO)",
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS(ESTATUS_ASIGNACION)",
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID(ID_ASIGNACION)",
                    "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(TECNICO)",
                    "TBL_CUSTOM_ZONAEPI_TECNICO.PLANTA"
                ],
                [
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_EQUIPO_PROTECCION" => $equipo["ID"],
                    "ORDER" => ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID" => "DESC"],
                    "LIMIT" => 1
                ]
            );
            
            // Combinar los datos del equipo con su asignación más reciente
            $equipo_completo = array_merge($equipo, $asignacion ?: [
                "PROYECTO" => null,
                "ESTATUS_ASIGNACION" => null,
                "ID_ASIGNACION" => null,
                "TECNICO" => null
            ]);
            
            $equipo_proteccion[] = $equipo_completo;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000018 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;

    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Equipos obtenidos correctamente",
                        "data" => $equipo_proteccion
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "Error en la obtención de los equipos de protección",
                        "message" => "No se pudo obtener la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_equipo_para_mantenimiento");


// ==================== POST ARTICULOS MANTENIMIENTO V2 =====================
$router->map('PUT', "$entidad/enviar_mantenimiento/equipo_proteccion/", function (){
    global $database, $INSTANCIA, $USUARIO, $email, $mailjet, $mailjet_resources, $email_result;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $proveedor = [];
    $equiposHTML = "";
    $id_equipos = [];
    $fecha_actual = date('Y-m-d'); //para registrar en bitacora
    $tecnico_name= '';

    $respuesta = $database->action(function($database) use ($data, &$fecha_actual, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$USUARIO)
    {
        $folio_existe = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                                        "*",
                                        [
                                            "FOLIO" => $data->folio,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                        ]
        );

        if (!empty($folio_existe))
        {
            $codigo_error = "NDC-000007";
            $mensaje_error = "El folio '" . $data->folio . "' ya esta registrado";
            $tipo_error = "FOLIO DUPLICADO";
            return false;
        }        

        if (!isset($data->articulos) || !is_array($data->articulos)) {
            $codigo_error = "NDC-000007";
            $mensaje_error = "No existen equipos";
            $tipo_error = "EQUIPOS REQUERIDOS";
            return false;
        } 

        foreach ($data->articulos as $articulo) {

            $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                                [
                                    "ESTADO" => "mantenimiento",
                                    "FECHA_DEVOLUCION" => $articulo->fecha_retorno
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID" => $articulo->id_articulo
                                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            $dataToInsert = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_EQUIPO" => $articulo->id_articulo,
                "ID_PROVEEDOR" => $data->id_proveedor,
                "TIPO_MOVIMIENTO" => "mantenimiento",
                "USUARIO_CREACION" => $USUARIO,
                "FECHA_MOVIMIENTO" => $fecha_actual,
                "COMENTARIOS" => $articulo->observaciones
            ];
            
            if (isset($articulo->documento) && $articulo->documento !== null) {
                $dataToInsert["NOMBRE_ARCHIVO"] = $articulo->documento->NAME ?? "";
                $dataToInsert["ARCHIVO"] = $articulo->documento->FILENAME ?? "";
            } else {
                $dataToInsert["NOMBRE_ARCHIVO"] = null;
                $dataToInsert["ARCHIVO"] = null;
            }
            
            $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO", $dataToInsert);
            
            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_bitacora = $database->id();

            $database->insert("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                                [
                                    "ID_BITACORA_MANTENIMIENTO" => $id_bitacora,
                                    "ESTATUS" => "recibido",
                                    "FOLIO" => $data->folio,    
                                    "USUARIO_CREACION" => $USUARIO,
                                    "ID_INSTANCIA" => $INSTANCIA,                           
                                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        return true;

    }, true);

    $respuesta_proveedor = $database->action(function($database) use (&$proveedor, &$data, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA)
    {
        $proveedor = $database->get("TBL_CUSTOM_ZONAEPI_PROVEEDORES",
                                            "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $data->id_proveedor,
                                                "ARCHIVADO" => 0,
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000018 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;

    }, true);

    if ($respuesta_proveedor && $respuesta) {
        $respuesta_equipos = $database->action(function($database) use (&$equiposHTML, &$data, &$id_equipos, &$tecnico_name, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA)
        {

            $equiposHTML = "
            <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>
                <thead>
                    <tr style='background-color: #F2F2F2;'>
                        <th>Equipo</th>
                        <th>Número de serie</th>
                        <th style='width: 16%'>Fecha de fabricación</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>";
            if (isset($data->articulos) && is_array($data->articulos) && count($data->articulos) > 0) {
                foreach ($data->articulos as $articulo) {
                    $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                        ["NOMBRE", "MODELO", "NUMERO_SERIE", "FECHA_FABRICACION"],
                        ["ID" => $articulo->id_articulo]
                    );
                    
                    if ($epp) {
                        $equiposHTML .= "
                        <tr>
                            <td>".htmlspecialchars($epp["NOMBRE"])."</td>
                            <td>".htmlspecialchars($epp["NUMERO_SERIE"])."</td>
                            <td>".htmlspecialchars($epp["FECHA_FABRICACION"])."</td>
                            <td>".htmlspecialchars($articulo->observaciones)."</td>
                        </tr>";
                    }
                }
            } else {
                $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                    ["NOMBRE", "MODELO", "NUMERO_SERIE", "FECHA_FABRICACION"],
                    [
                        "ID" => $data->objeto_mapeado_idequipo,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                    
                    ]
                );
                
                if ($epp) {
                    $equiposHTML .= "
                    <tr>
                        <td>".htmlspecialchars($epp["NOMBRE"])."</td>
                        <td>".htmlspecialchars($epp["NUMERO_SERIE"])."</td>
                        <td>".htmlspecialchars($epp["FECHA_FABRICACION"])."</td>
                        <td>".htmlspecialchars($data->objeto_mapeado_observaciones)."</td>
                    </tr>";
                }
            }       
           
            $equiposHTML .= "</tbody></table>";
            
            return true;
        }, true);

      
        if ($respuesta_equipos) {
        
            $template = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevercloud.mx',
                            'Name' => 'ENEL'
                        ],
                        'To' => [
                            [
                                'Email' => $proveedor["EMAIL"],
                                'Name' => $proveedor["RAZON_SOCIAL"]
                            ]
                        ],
                        'TemplateID' => 6759297,
                        'TemplateLanguage' => true,
                                'Subject' => "Equipos enviados a Mantenimiento",
                                'Variables' => [
                                    "enlace" => "https://clevercloudapp.com/login/",
                                    "descripcion" => 
                                    "
                                        <html>
                                            <head>
                                                <style>
                                                    body { font-family: Arial, sans-serif;  font-size: 12px;
                                                    }
                                                    .container { padding: 20px; }
                                                    h2 { color: #1b64b8; }
                                                    table { width: 100%; border-collapse: collapse; }
                                                    th { background-color: rgba(219, 235, 255, 0.962); text-align: left; }
                                                    td, th { padding: 8px; border: 1px solid #ddd; }
                                                    .footer { margin-top: 20px; font-size: 9px !important; color: #666; }
                                                    th{
                                                        text-align: left;
                                                        font-size: 10px;
                                                    }
                                                    td{font-size: 10px; text-align: left;}
                                                    h2{
                                                        width: 100%;
                                                        border-bottom: 3px solid #1b64b8;
                                                        text-align: center;
                                                        padding-bottom: 9px;
                                                    }
                                                </style>
                                            </head>
                                            <body>
                                                <div class='container'>
                                                    <h2>Notificación de Mantenimiento de Equipos</h2>
                                                    <p>Estimado(a) <strong>".htmlspecialchars($proveedor["RAZON_SOCIAL"])."</strong>,</p>
                                                    <p>Le informamos que los siguientes equipos de protección han sido enviados a mantenimiento:</p>
                                                    
                                                    ".$equiposHTML."
                                                    
                                                    <p>Por favor, proceda con el mantenimiento programado lo antes posible.</p>
                                                    
                                                    <div class='footer'>
                                                        <p>Este es un mensaje automático, por favor no responda a este correo.</p>
                                                        <p>© " . date('Y') . " ENEL. Todos los derechos reservados.</p>
                                                    </div>
                                                </div>
                                            </body>
                                        </html>
                                    ",
                        ]
                    ]
                ]
            ];

            if (!$mailjet) {
                throw new Exception("Error en la configuración del servicio de correo");
            }

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $template]);
		    $response_data = $email_result->getData();
        }
    }

    $response = [
        "response" => $respuesta ? "success" : "error",
        "message" => $respuesta ? "Dato(s) Insertado(s)" : $mensaje_error,
        "error_code" => $respuesta ? null : $codigo_error,
        "error_type" => $respuesta ? null : $tipo_error,
    ];
    
    print_r(json_encode($response));

}, $entidad . "mandar_a_matenimiento");


// ==================== PUT INFORMACIÓN DEL PAQUETE =====================
$router->map('PUT', "$entidad/equipos_mantenimiento/", function () {
    global $database, $INSTANCIA, $USUARIO, $email, $mailjet, $mailjet_resources, $email_result;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $equiposHTML = '';


    function generarTablaEquipos($database, $equipos) {
        $encabezados = "
        <th>Número de serie</th>
        <th>Nombre</th>
        <th>Marca</th>
        <th>Modelo</th>";
    

        $equiposHTML = "
        <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>
            <thead>
                <tr style='background-color: #F2F2F2;'>
                    " . $encabezados . "
                </tr>
            </thead>
            <tbody>";
    
        foreach ($equipos as $EQUIPO) {
            $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                ["NOMBRE", "MODELO", "NUMERO_SERIE", "MARCA"],
                ["ID" => $EQUIPO]
            );
    
            if ($epp) {
                $filaDatos = "
                <td>".htmlspecialchars($epp["NUMERO_SERIE"])."</td>
                <td>".htmlspecialchars($epp["NOMBRE"])."</td>
                <td>".htmlspecialchars($epp["MARCA"])."</td>
                <td>".htmlspecialchars($epp["MODELO"])."</td>";
                $equiposHTML .= "<tr>" . $filaDatos . "</tr>";
            }
        }
    
        $equiposHTML .= "</tbody></table>";
        return $equiposHTML;
    }

    function enviarCorreo($mailjet, $mailjet_resources ,$email, $nombre, $equiposHTML, $folio) {
        $subject = "Notificación: Equipos no recibidos del paquete con folio {$folio}";

        $template = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreplay@clevercloud.mx',
                        'Name' => 'ZONA EPI'
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                            'Name' => $nombre
                        ]
                    ],
                    'TemplateID' => 6804778,
                    'TemplateLanguage' => true,
                    'Subject' => $subject,
                    'Variables' => [
                        "enlace" => "https://clevercloudapp.com/login/",
                        "descripcion" => 
                        "
                            <html>
                                <head>
                                    <style>
                                        body { font-family: Arial, sans-serif; font-size: 12px; }
                                        .container { padding: 20px; }
                                        h2 { color: #1b64b8; }
                                        table { width: 100%; border-collapse: collapse; }
                                        th { background-color: rgba(219, 235, 255, 0.962); text-align: left; }
                                        td, th { padding: 8px; border: 1px solid #ddd; }
                                        .footer { margin-top: 20px; font-size: 9px !important; color: #666; }
                                        th{ text-align: left; font-size: 10px; }
                                        td{ font-size: 10px; text-align: left; }
                                        h2{
                                            width: 100%;
                                            border-bottom: 3px solid #1b64b8;
                                            text-align: center;
                                            padding-bottom: 9px;
                                        }
                                    </style>
                                </head>
                                <body>
                                    <div class='container'>
                                        <h2>Notificación de Equipos No Recibidos</h2>
                                        
                                        <p>Estimado(a) <strong>" . htmlspecialchars($nombre) . "</strong>,</p>
                                        
                                        <p>Le informamos que algunos equipos de protección personal <strong>no fueron recibidos</strong> en el paquete con folio <strong>{$folio}</strong>.</p>
                                        
                                        <p>A continuación, se detallan los equipos que no fueron recibidos:</p>
                                        
                                        {$equiposHTML}
                                        
                                        <p>Para más detalles sobre el estado del paquete, por favor inicie sesión en su cuenta.</p>
                                        
                                        <div class='footer'>
                                            <p>Este es un mensaje automático, por favor no responda a este correo.</p>
                                            <p>© " . date('Y') . " ZONA EPI. Todos los derechos reservados.</p>
                                        </div>
                                    </div>
                                </body>
                            </html>
                        ",
                    ]
                ]
            ]
        ];
    
        if (!$mailjet) {
            throw new Exception("Error en la configuración del servicio de correo");
        }
    
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $template]);
        return $email_result->getData();
    }

    if ($data->ESTATUS === "trabajando") {
        // ==================== PUT INFORMACIÓN DEL PAQUETE =====================
        $respuesta = $database->action(function($database) use (&$data, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $actualizacion = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                [
                    "ESTATUS" => $data->ESTATUS,
                    "FECHA_ENTREGA_ESTIMADA" => $data->FECHA_ESTIMADA,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "FOLIO" => $data->FOLIO,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);
    } elseif ($data->ESTATUS === "pendiente") {
        $respuesta = $database->action(function($database) use (&$data, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            // Validar que EQUIPOS sea un array válido
            if (!is_array($data->EQUIPOS_SELECCIONADOS) || empty($data->EQUIPOS_SELECCIONADOS)) {
                $mensaje_error = "Lista de EQUIPOS vacía o no válida.";
                $codigo_error = "VALID-000002";
                $tipo_error = "VALIDACIÓN";
                return false;
            }
    
            // 1️⃣ Actualizar ESTATUS en todos los registros del mismo paquete (folio)
            $actualizar_estatus = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                [
                    "ESTATUS" => $data->ESTATUS,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "FOLIO" => $data->FOLIO,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );
    
            if ($database->error()[2]) {
                $codigo_error = "BDC-000021 | ".$database->error()[1];
                $mensaje_error = $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
    
            // 2️⃣ Solo para los EQUIPOS seleccionados, actualizar VERIFICADO y RECEPTOR
            $actualizar_equipo = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                [
                    "VERIFICADO" => 1,
                    "RECEPTOR" => $data->RECEPTOR,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "ID" => $data->EQUIPOS_SELECCIONADOS,
                    "FOLIO" => $data->FOLIO,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );
    
            if ($database->error()[2]) {
                $codigo_error = "BDC-000022 | ".$database->error()[1];
                $mensaje_error = $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
            
        }, true);

        // Al final, después de todas las transacciones
        if ($respuesta) {  // Verificamos que la transacción principal tuvo éxito
            if (isset($data->EQUIPOS_NO_SELECCIONADOS) && is_array($data->EQUIPOS_NO_SELECCIONADOS) && count($data->EQUIPOS_NO_SELECCIONADOS) > 0) {
                $tabla_equipos = generarTablaEquipos($database, $data->EQUIPOS_NO_SELECCIONADOS);
                $remitente = $database->get(
                    "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                    [
                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]
                    ],
                    [
                        "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE)",
                        "TBL_SUPERADMIN_USUARIOS.EMAIL(EMAIL)"
                    ],
                    [
                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO" => $data->FOLIO,
                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_SUPERADMIN_USUARIOS.ACTIVO" => 1
                    ]
                );
                
                if ($remitente && isset($remitente["EMAIL"]) && isset($remitente["NOMBRE"])) {
                    try {
                        enviarCorreo($mailjet, $mailjet_resources, $remitente["EMAIL"], $remitente["NOMBRE"], $tabla_equipos, $data->FOLIO);
                    } catch (Exception $e) {
                        // Opcional: registrar el error pero no afectar la respuesta principal
                        error_log("Error al enviar correo: " . $e->getMessage());
                    }
                }
            }
        }
    }else {
        $respuesta = false;
        $mensaje_error = "ESTATUS no válido: debe ser 'trabajando' o 'pendiente'";
        $codigo_error = "VALID-000001";
        $tipo_error = "VALIDACIÓN";
    }

    $response = [
        "response" => $respuesta ? "success" : "error",
        "message" => $respuesta ? "Operación realizada correctamente" : $mensaje_error,
        "error_code" => $respuesta ? null : $codigo_error,
        "error_type" => $respuesta ? null : $tipo_error,
    ];

    print_r(json_encode($response));

}, $entidad . "actualizar_paquetes_mantenimiento");


// ==================== GET PAQUETES MANTENIMIENTO =====================
$router->map('GET', "$entidad/paquetes_mantenimiento/", function () use ($router, $entidad) {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $paquetes = [];

    $estatus = isset($_GET['ESTATUS']) ? $_GET['ESTATUS'] : null;
    $verificado = isset($_GET['VERIFICADO']) ? $_GET['VERIFICADO'] : null;
    $folio_busqueda = isset($_GET['FOLIO']) ? $_GET['FOLIO'] : null;
    $fecha_busqueda = isset($_GET['FECHA']) ? $_GET['FECHA'] : null;

    $respuesta = $database->action(function ($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$USUARIO, $estatus, $verificado, $folio_busqueda, $fecha_busqueda) {

        $subquery_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];
        
        if (!is_null($estatus)) {
            $subquery_conditions["ESTATUS"] = $estatus;
        }
        
        if (!is_null($verificado)) {
            $subquery_conditions["VERIFICADO"] = $verificado;
        }
        
        if (!is_null($folio_busqueda) && $folio_busqueda !== '') {
            $subquery_conditions["FOLIO[~]"] = $folio_busqueda;
        }
        
        if (!is_null($fecha_busqueda) && $fecha_busqueda !== '') {
            $fecha_formateada = DateTime::createFromFormat('d/m/Y', $fecha_busqueda);
            if ($fecha_formateada) {
                $subquery_conditions["FECHA_CREACION[>=]"] = $fecha_formateada->format('Y-m-d 00:00:00');
                $subquery_conditions["FECHA_CREACION[<=]"] = $fecha_formateada->format('Y-m-d 23:59:59');
            } else {
                $mensaje_error = "Formato de fecha incorrecto. Debe ser dd/mm/yyyy.";
                $codigo_error = "BDC-000019";
                $tipo_error = "PARÁMETRO";
                return false;
            }
        }
        
        // Obtenemos los folios que cumplen con los criterios
        $folios_filtrados = $database->select(
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
            ["FOLIO"],
            $subquery_conditions
        );
        
        // Si no hay folios que cumplan con los criterios, retornamos un array vacío
        if (empty($folios_filtrados)) {
            return [];
        }
        
        // Extraemos los folios del resultado
        $folios = array_map(function($item) {
            return $item['FOLIO'];
        }, $folios_filtrados);

        $conditions = [
            "ARCHIVADO" => 0,
            "ID_INSTANCIA" => $INSTANCIA,
            "FOLIO" => $folios,  // Aquí proporcionamos un array directamente
            "GROUP" => ["FOLIO", "ESTATUS", "FECHA_ENTREGA_ESTIMADA"],
            "ORDER" => ["FECHA_ENTREGA_ESTIMADA" => "ASC"]
        ];
        

        if (!is_null($estatus)) {
            $conditions["ESTATUS"] = $estatus;
        }

        if (!is_null($folio_busqueda) && $folio_busqueda !== '') {
            $conditions["FOLIO[~]"] = $folio_busqueda; // Usamos [~] para LIKE '%valor%'
        }

        if (!is_null($fecha_busqueda) && $fecha_busqueda !== '') {
            // Convertir la fecha del formato dd/mm/yyyy a yyyy-mm-dd para la base de datos
            $fecha_formateada = DateTime::createFromFormat('d/m/Y', $fecha_busqueda);
            if ($fecha_formateada) {
                $conditions["FECHA_CREACION[>=]"] = $fecha_formateada->format('Y-m-d 00:00:00');
                $conditions["FECHA_CREACION[<=]"] = $fecha_formateada->format('Y-m-d 23:59:59');
            } else {
                $mensaje_error = "Formato de fecha incorrecto. Debe ser dd/mm/yyyy.";
                $codigo_error = "BDC-000019";
                $tipo_error = "PARÁMETRO";
                return false;
            }
        }

        $cantidadRaw = "(SELECT COUNT(*) FROM TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO t2 WHERE t2.FOLIO = TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO";

        if (!is_null($verificado)) {
            $cantidadRaw .= " AND t2.VERIFICADO = $verificado";
        }
        
        if (!is_null($estatus)) {
            $cantidadRaw .= " AND t2.ESTATUS = " . $database->quote($estatus);
        }

        if (!is_null($folio_busqueda) && $folio_busqueda !== '') {
            $cantidadRaw .= " AND t2.FOLIO LIKE " . $database->quote("%$folio_busqueda%");
        }

        if (!is_null($fecha_busqueda) && $fecha_busqueda !== '') {
            $fecha_formateada_subquery = DateTime::createFromFormat('d/m/Y', $fecha_busqueda);
            if ($fecha_formateada_subquery) {
                $cantidadRaw .= " AND t2.FECHA_CREACION >= " . $database->quote($fecha_formateada_subquery->format('Y-m-d 00:00:00'));
                $cantidadRaw .= " AND t2.FECHA_CREACION <= " . $database->quote($fecha_formateada_subquery->format('Y-m-d 23:59:59'));
            }
        }

        $cantidadRaw .= ")";

        $receptorRaw = "(SELECT t2.RECEPTOR FROM TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO t2 WHERE t2.FOLIO = TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO";

        if (!is_null($verificado)) {
            $receptorRaw .= " AND t2.VERIFICADO = $verificado";
        }

        if (!is_null($estatus)) {
            $receptorRaw .= " AND t2.ESTATUS = " . $database->quote($estatus);
        }

        if (!is_null($folio_busqueda) && $folio_busqueda !== '') {
            $receptorRaw .= " AND t2.FOLIO LIKE " . $database->quote("%$folio_busqueda%");
        }

        if (!is_null($fecha_busqueda) && $fecha_busqueda !== '') {
            $fecha_formateada_subquery_receptor = DateTime::createFromFormat('d/m/Y', $fecha_busqueda);
            if ($fecha_formateada_subquery_receptor) {
                $fecha_inicio = $database->quote($fecha_formateada_subquery_receptor->format('Y-m-d 00:00:00'));
                $fecha_fin = $database->quote($fecha_formateada_subquery_receptor->format('Y-m-d 23:59:59'));
        
                $receptorRaw .= " AND t2.FECHA_CREACION >= $fecha_inicio";
                $receptorRaw .= " AND t2.FECHA_CREACION <= $fecha_fin";
            }
        }

        $receptorRaw .= " LIMIT 1)";

        $response = $database->select(
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
            [
                "FOLIO",
                "ESTATUS",
                "FECHA_ENTREGA_ESTIMADA",
                "USUARIO_CREACION",
                "FECHA_MOVIMIENTO" => $database->raw("DATE_FORMAT(FECHA_CREACION, '%d/%m/%Y')"),
                "CANTIDAD" => $database->raw($cantidadRaw),
                "PARQUE" => $database->raw("(
                    SELECT TBL_CUSTOM_ZONAEPI_PARQUE.NOMBRE
                    FROM TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO
                    JOIN TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION ON TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_EQUIPO = TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID
                    JOIN TBL_CUSTOM_ZONAEPI_PARQUE ON TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_PARQUE = TBL_CUSTOM_ZONAEPI_PARQUE.ID
                    WHERE TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID = TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID_BITACORA_MANTENIMIENTO
                    LIMIT 1
                )"),
                "RECEPTOR" => $database->raw($receptorRaw),
                "FALTANTES" => $database->raw("(
                    CASE 
                        WHEN ESTATUS = 'pendiente' THEN (
                            SELECT COUNT(*) 
                            FROM TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO t3 
                            WHERE t3.FOLIO = TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO
                            AND t3.VERIFICADO = 0 
                            AND t3.ESTADO_EQUIPO IS NULL 
                            AND t3.ARCHIVADO = 0
                        )
                        ELSE 0
                    END
                )")
            ],
            $conditions
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000018 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return $response;
    }, true);

    $response = [
        "response" => $respuesta !== false ? "success" : "error",
        "message" => $respuesta !== false ? "Datos obtenidos correctamente" : $mensaje_error,
        "error_code" => $respuesta !== false ? null : $codigo_error,
        "error_type" => $respuesta !== false ? null : $tipo_error,
        "data" => $respuesta !== false ? $respuesta : null
    ];

    http_response_code($respuesta !== false ? 200 : 500);
    print_r(json_encode($response));
}, $entidad . "obtener_paquetes_mantenimiento");

// ==================== GET EQUIPOS POR FOLIO =====================
$router->map('GET', "$entidad/equipos_folio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $folio = isset($_GET['FOLIO']) ? $_GET['FOLIO'] : null;
    $verificado = isset($_GET['VERIFICADO']) ? $_GET['VERIFICADO'] : null;

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, $folio, $verificado) {
        
        
        $conditions = [
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVADO" => 0,
            "ORDER" => ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.FECHA_MOVIMIENTO" => "DESC"]
        ];

        
        if (!is_null($folio)) {
            $conditions["TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO"] = $folio;
        }

        if (!is_null($verificado)) {
            $conditions["TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.VERIFICADO"] = $verificado;
        }
        
        $res_mantenimiento = $database->select(
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
            [
                "[<]TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO" => ["ID_BITACORA_MANTENIMIENTO" => "ID"],
                "[<]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_EQUIPO" => "ID"]
            ],
            [
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.CERTIFICADO",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_CERTIFICADO",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.CHECKLIST",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_CHECKLIST",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.INFORME",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_INFORME",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ESTADO_EQUIPO",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.RECEPTOR",
                "ID_EQUIPO_MANTENIMIENTO" => $database->raw("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID"),
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NOMBRE",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MARCA",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.MODELO",
                "ID_EQUIPO_PROTECCION" => $database->raw("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID"),
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.NUMERO_SERIE",
                "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.PERIOCIDAD",
                "ID_BITACORA_MANTENIMIENTO" => $database->raw("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID"),
                "ID_PROVEEDOR" => $database->raw("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_PROVEEDOR"),
                "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ARCHIVO",
                "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.NOMBRE_ARCHIVO",
                "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS"
            ],
            $conditions
        );

        $equipos_info_completos = [];//aqi se guardara la info de los equipos concatenado con la asignacion
        foreach ($res_mantenimiento as $equipo) {
            // Obtener la asignación más reciente para este equipo
            $asignacion = $database->get(
                "TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                [
                    "[>]TBL_CUSTOM_ZONAEPI_TECNICO" => ["ID_TECNICO" => "ID"]
                ],
                [
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.NOMBRE_PROYECTO(PROYECTO)",
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.STATUS(ESTATUS_ASIGNACION)",
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID(ID_ASIGNACION)",
                    "TBL_CUSTOM_ZONAEPI_TECNICO.NOMBRE(TECNICO)"
                ],
                [
                    "TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_EQUIPO_PROTECCION" => $equipo["ID_EQUIPO_PROTECCION"],
                    "ORDER" => ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID" => "DESC"],
                    "LIMIT" => 1
                ]
            );
            
            // Combinar los datos del equipo con su asignación más reciente
            $equipo_completo = array_merge($equipo, $asignacion ?: [
                "PROYECTO" => null,
                "ESTATUS_ASIGNACION" => null,
                "ID_ASIGNACION" => null,
                "TECNICO" => null
            ]);
            
            $equipos_info_completos[] = $equipo_completo;
        }

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000018 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return $equipos_info_completos;
    }, true);

    $response = [
        "response" => $respuesta !== false ? "success" : "error",
        "message" => $respuesta !== false ? "Datos obtenidos correctamente" : $mensaje_error,
        "error_code" => $respuesta !== false ? null : $codigo_error,
        "error_type" => $respuesta !== false ? null : $tipo_error,
        "data" => $respuesta !== false ? $respuesta : null
    ];

    http_response_code($respuesta !== false ? 200 : 500);
    print_r(json_encode($response));
}, $entidad . "obtener_equipos_por_folio");

// ==================== PUT EQUIPOS FALTANTES =====================
$router->map('PUT', "$entidad/equipos_faltantes/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $fecha_actual = date('Y-m-d');

    $respuesta = $database->action(function($database) use (&$data, &$mensaje_error, &$codigo_error, &$tipo_error, &$fecha_actual, &$INSTANCIA, &$USUARIO)
    {
        if(isset($data->EQUIPOS) && is_array($data->EQUIPOS) && count($data->EQUIPOS) > 0){
            foreach($data->EQUIPOS as $EQUIPO){
                $actualizacion_equipos_mantenimiento = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                    [
                        "ESTADO_EQUIPO" => $EQUIPO->ESTADO,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                    ],
                    [
                        "ID" => $EQUIPO->ID_EQUIPO_MANTENIMIENTO,
                        "ARCHIVADO" => 0,
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000021 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($EQUIPO->ESTADO === "Extraviado") {
                    // Hacemos el INSERT si es extraviado
                    $actualizacion_bitacora_mantenimiento = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_EQUIPO" => $EQUIPO->ID_EQUIPO_PROTECCION,
                            "ID_PROVEEDOR" => $EQUIPO->ID_PROVEEDOR,
                            "TIPO_MOVIMIENTO" => $EQUIPO->ESTADO,
                            "FECHA_MOVIMIENTO" => $fecha_actual,
                            "COMENTARIOS" => "Equipo Extraviado",
                            "USUARIO_CREACION" => $USUARIO,
                            "USUARIO_ACTUALIZACION" => $USUARIO
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDC-000022 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                } elseif ($EQUIPO->ESTADO === "Localizado") {
                    // Actualizamos la bitacora anterior como archivado si el equipo fue localizado
                    $actualizacion_archivado = $database->update("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",
                        [
                            "ARCHIVADO" => 1,
                            "USUARIO_ACTUALIZACION" => $USUARIO
                        ],
                        [
                            "ID" => $EQUIPO->ID_BITACORA_MANTENIMIENTO,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDC-000023 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }

                $nuevo_estado = $EQUIPO->ESTADO === "Localizado" ? "necesita revision" : "extraviado";

                $actualizacion_EPP = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION", [
                    "ESTADO" => $nuevo_estado,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                ], [
                    "ID" => $EQUIPO->ID_EQUIPO_PROTECCION,
                    "ARCHIVADO" => 0,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $error_info = $database->error();
                if($error_info[2])
                {
                        $codigo_error = "BDC-000024 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                }
            }
        }
        return true;
    }, true);
    

    $response = [
        "response" => $respuesta ? "success" : "error",
        "message" => $respuesta ? "Dato(s) Actualizado(s)" : $mensaje_error,
        "error_code" => $respuesta ? null : $codigo_error,
        "error_type" => $respuesta ? null : $tipo_error,
    ];
    
    print_r(json_encode($response));

}, $entidad . "equipos_faltantes");

// ==================== PUT PAQUETE FINALIZADO =====================
$router->map('PUT', "$entidad/paquetes_mantenimiento/", function (){
    global $database, $INSTANCIA, $USUARIO, $email, $mailjet, $mailjet_resources, $email_result;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $fecha_actual = date('Y-m-d');
    $solicitante = [];
    $equiposHTML = "";
    $equipos_por_tecnico = [];


    function generarTablaEquipos($database, $equipos, $tipo_usuario = "") {
        $encabezados = "<th>Equipo</th>
                        <th style='width: 16%'>Próxima inspección</th>
                        <th>Número de serie</th>";
        
        if ($tipo_usuario == "solicitante") {

            $encabezados .= "<th style='width: 16%'>Estado</th>";
        } 
        
        // Agregar columna de observaciones
        $encabezados .= "<th>Observaciones</th>";
        
        $equiposHTML = "
        <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>
            <thead>
                <tr style='background-color: #F2F2F2;'>
                    " . $encabezados . "
                </tr>
            </thead>
            <tbody>";
    
        foreach ($equipos as $EQUIPO) {
            $epp = $database->get("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                ["NOMBRE", "MODELO", "NUMERO_SERIE", "FECHA_FABRICACION", "PROXIMA_INSPECCION", "ESTADO"],
                ["ID" => $EQUIPO->ID_EQUIPO_PROTECCION]
            );
    
            if ($epp) {
                $filaDatos = "
                <td>".htmlspecialchars($epp["NOMBRE"])."</td>
                <td>".htmlspecialchars($epp["PROXIMA_INSPECCION"])."</td>
                <td>".htmlspecialchars($epp["NUMERO_SERIE"])."</td>";
                
                if ($tipo_usuario == "solicitante") {
                    $estado = (strtolower($epp["ESTADO"]) == "disponible" || strtolower($epp["ESTADO"]) == "asignado") 
                    ? "Utilizable" 
                    : "No Utilizable";
          
                    $colorEstado = ($estado == "Utilizable") ? "green" : "red";
                    
                    $filaDatos .= "<td style='color: ".$colorEstado.";'>".htmlspecialchars(ucfirst($estado))."</td>";
                }
                
                $filaDatos .= "<td>".htmlspecialchars($EQUIPO->COMENTARIOS)."</td>";
                
                $equiposHTML .= "<tr>" . $filaDatos . "</tr>";
            }
        }
    
        $equiposHTML .= "</tbody></table>";
        return $equiposHTML;
    }

    function enviarCorreo($mailjet, $mailjet_resources ,$email, $nombre, $equiposHTML, $tipo_usuario) {
        $subject = ($tipo_usuario === "tecnico") ? "Retorno de mantenimiento - Equipo Técnico" : "Retorno de mantenimiento";

        $template = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreplay@clevercloud.mx',
                        'Name' => 'ZONA EPI'
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                            'Name' => $nombre
                        ]
                    ],
                    'TemplateID' => 6804778,
                    'TemplateLanguage' => true,
                    'Subject' => $subject,
                    'Variables' => [
                        "enlace" => "https://clevercloudapp.com/login/",
                        "descripcion" => 
                        "
                            <html>
                                <head>
                                    <style>
                                        body { font-family: Arial, sans-serif; font-size: 12px; }
                                        .container { padding: 20px; }
                                        h2 { color: #1b64b8; }
                                        table { width: 100%; border-collapse: collapse; }
                                        th { background-color: rgba(219, 235, 255, 0.962); text-align: left; }
                                        td, th { padding: 8px; border: 1px solid #ddd; }
                                        .footer { margin-top: 20px; font-size: 9px !important; color: #666; }
                                        th{ text-align: left; font-size: 10px; }
                                        td{ font-size: 10px; text-align: left; }
                                        h2{
                                            width: 100%;
                                            border-bottom: 3px solid #1b64b8;
                                            text-align: center;
                                            padding-bottom: 9px;
                                        }
                                    </style>
                                </head>
                                <body>
                                    <div class='container'>
                                        <h2>Notificación de Mantenimiento de Equipos</h2>
                                        <p>Estimado(a) <strong>".htmlspecialchars($nombre)."</strong>,</p>
                                        <p>Le informamos que el mantenimiento de los siguientes equipos de protección se ha completado con éxito:</p>
    
                                        ".$equiposHTML."
                                        
                                        <p>Para más detalles sobre los equipos, inicie sesión en su cuenta.</p>
                                        
                                        <div class='footer'>
                                            <p>Este es un mensaje automático, por favor no responda a este correo.</p>
                                            <p>© " . date('Y') . " ZONA EPI. Todos los derechos reservados.</p>
                                        </div>
                                    </div>
                                </body>
                            </html>
                        ",
                    ]
                ]
            ]
        ];
    
        if (!$mailjet) {
            throw new Exception("Error en la configuración del servicio de correo");
        }
    
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $template]);
        return $email_result->getData();
    }

    function calcularProximaInspeccion($periodicidad) {
        // Si es null, usar "mes" por defecto
        $periodicidad = empty($periodicidad) ? 'mes' : $periodicidad;
    
        switch ($periodicidad) {
            case 'dia':
                return date('Y-m-d', strtotime('+1 day'));
            case 'semana':
                return date('Y-m-d', strtotime('+1 week'));
            case 'mes':
                return date('Y-m-d', strtotime('+1 month'));
            case 'año':
                return date('Y-m-d', strtotime('+1 year'));
            default:
                return date('Y-m-d', strtotime('+1 month')); // Valor por defecto si viene vacio o null la periocidad
        }
    }
    
    

    $respuesta = $database->action(function($database) use (&$data, &$fecha_actual, &$equipos_por_tecnico, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$USUARIO)
    {
        
        if(isset($data->EQUIPOS) && is_array($data->EQUIPOS) && count($data->EQUIPOS) > 0){
            foreach($data->EQUIPOS as $EQUIPO){
               
                $actualizacion_bitacora = $database->insert("TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_EQUIPO" => $EQUIPO->ID_EQUIPO_PROTECCION,
                        "ID_PROVEEDOR" => $EQUIPO->ID_PROVEEDOR,
                        "TIPO_MOVIMIENTO" => $EQUIPO->ESTADO_EQUIPO,
                        "FECHA_MOVIMIENTO" => $fecha_actual,  
                        "COMENTARIOS" => $EQUIPO->COMENTARIOS,
                        "USUARIO_CREACION" => $USUARIO,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "ARCHIVO" => $EQUIPO->CERTIFICADO,
                        "NOMBRE_ARCHIVO" => $EQUIPO->NOMBRE_CERTIFICADO
                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) {
                    $codigo_error = "BDC-000018 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $nueva_bitacora = $database->id();
                $estado_equipo_conversion = (strtoupper($EQUIPO->ESTADO_EQUIPO) == "RETORNO DE MANTENIMIENTO") ? "utilizable" : "no utilizable";

                $actualizacion = $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                    [
                        "ESTATUS" => $data->ESTATUS,
                        "CERTIFICADO" => $EQUIPO->CERTIFICADO,
                        "NOMBRE_CERTIFICADO" => $EQUIPO->NOMBRE_CERTIFICADO,
                        "INFORME" => $EQUIPO->INFORME,
                        "NOMBRE_INFORME" => $EQUIPO->NOMBRE_INFORME,
                        "CHECKLIST" => $EQUIPO->CHECKLIST,
                        "NOMBRE_CHECKLIST" => $EQUIPO->NOMBRE_CHECKLIST,
                        "ESTADO_EQUIPO" => $estado_equipo_conversion,
                        "ID_BITACORA_MANTENIMIENTO" => $nueva_bitacora
                    ],
                    [
                        "ID" => $EQUIPO->ID_EQUIPO_MANTENIMIENTO,
                        "ID_INSTANCIA" => $INSTANCIA, 
                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) {
                    $codigo_error = "BDC-000019 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $informacion_asignacion = $database->get("TBL_CUSTOM_ZONAEPI_ASIGNACIONES",
                    [
                        "STATUS",
                        "ID_TECNICO"
                    ],
                    [
                        "ID_EQUIPO_PROTECCION" => $EQUIPO->ID_EQUIPO_PROTECCION,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "ORDER" => ["ID" => "DESC"]
                    ]
                );

                $estado_equipo = "";
                $proxima_inspeccion = null;

                // Primero verificamos si el equipo es "NO UTILIZABLE", sin importar la asignación
                if(strtoupper($EQUIPO->ESTADO_EQUIPO) == "NO UTILIZABLE") {
                    $estado_equipo = "no utilizable";
                    $proxima_inspeccion = null;
                }
                // Si no es "NO UTILIZABLE", entonces consideramos el estado de la asignación
                else if($informacion_asignacion) {

                    $id_tecnico = $informacion_asignacion["ID_TECNICO"];

                    if (!isset($equipos_por_tecnico[$id_tecnico])) {
                        $equipos_por_tecnico[$id_tecnico] = [
                            "TECNICO_ID" => $id_tecnico,
                            "EQUIPOS" => []
                        ];
                    }

                    $equipos_por_tecnico[$id_tecnico]["EQUIPOS"][] = $EQUIPO;

                    if($informacion_asignacion["STATUS"] == "activa") {
                        $estado_equipo = "asignado";
                    } else if($informacion_asignacion["STATUS"] == "devuelta") {
                        $estado_equipo = "disponible";
                    }
                }
                else {
                    $estado_equipo = "disponible";
                }

                if (in_array($estado_equipo, ["asignado", "disponible"])) {
                    $proxima_inspeccion = calcularProximaInspeccion($EQUIPO->PERIOCIDAD);
                }

                if($estado_equipo != "") {
                    $database->update("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",
                        [
                            "ESTADO" => $estado_equipo,
                            "PROXIMA_INSPECCION" => $proxima_inspeccion,
                            "USUARIO_ACTUALIZACION" => $USUARIO  
                        ],
                        [
                            "ID" => $EQUIPO->ID_EQUIPO_PROTECCION,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]) {
                        $codigo_error = "BDC-000020 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }

        return true;
    }, true);


    $respuesta_solicitante = $database->action(function($database) use (&$solicitante, &$data, &$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA)
    {
        $solicitante = $database->get("TBL_SUPERADMIN_USUARIOS",
                                            "*",
                                            [
                                                "ID" => $data->USUARIO_CREACION,
                                                "ACTIVO" => 1,
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000021 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;

    }, true);

    if($respuesta_solicitante && $respuesta){
        $respuesta_equipos = $database->action(function($database) use (&$equiposHTML, &$data, &$mensaje_error, &$codigo_error, &$tipo_error ){
            if (!isset($data->EQUIPOS) || !is_array($data->EQUIPOS)) {
                $codigo_error = "NDC-000007";
                $mensaje_error = "No existen equipos";
                $tipo_error = "EQUIPOS REQUERIDOS";
                return false;
            } 
            $equiposHTML = generarTablaEquipos($database, $data->EQUIPOS, "solicitante");
            return true;
        }, true);

        if($respuesta_equipos) {
            enviarCorreo($mailjet, $mailjet_resources , $solicitante["EMAIL"], $solicitante["NOMBRE"], $equiposHTML, "solicitante");

            foreach ($equipos_por_tecnico as $id_tecnico => $datos_tecnico) {
                $tecnico = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO",
                    "*",
                    ["ID" => $id_tecnico, "ARCHIVADO" => 0]
                );
            
                if ($tecnico) {
                    $equiposHTMLTecnico = generarTablaEquipos($database, $datos_tecnico["EQUIPOS"], "tecnico");
                    enviarCorreo($mailjet, $mailjet_resources, $tecnico["EMAIL"], $tecnico["NOMBRE"], $equiposHTMLTecnico, "tecnico");
                }
            }
        }
    }

    $response = [
        "response" => $respuesta ? "success" : "error",
        "message" => $respuesta ? "Dato(s) Actualizado(s)" : $mensaje_error,
        "error_code" => $respuesta ? null : $codigo_error,
        "error_type" => $respuesta ? null : $tipo_error,
    ];
    
    print_r(json_encode($response));

}, $entidad . "paquetes_mantenimiento");

// ==================== GET ARCHIVOS DE MANTENIMIENTO POR EQUIPO =====================
$router->map('GET', "$entidad/get_certificados_by_equipo/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $equipo_id = $_REQUEST["equipo_id"];
    $informacion_mantenimiento = [];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$equipo_id, &$informacion_mantenimiento) {
        $conditions = [
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ARCHIVADO" => 0,
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION.ID" => $equipo_id,
            "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ESTATUS" => "finalizado",
            "ORDER" => ["TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FECHA_ACTUALIZACION" => "DESC"]
        ];

        $informacion_mantenimiento = $database->select("TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO",
                                    [
                                        "[><]TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO" => ["TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ID_BITACORA_MANTENIMIENTO" => "ID"],
                                        "[><]TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION" => ["TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID_EQUIPO" => "ID"]
                                    ], 
                                    [
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.CERTIFICADO",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_CERTIFICADO",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.CHECKLIST",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_CHECKLIST",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.INFORME",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.NOMBRE_INFORME",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.ESTADO_EQUIPO",
                                        "TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FOLIO",
                                        "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.ID(ID_BITACORA_MANTENIMIENTO)",
                                        "TBL_CUSTOM_ZONAEPI_BITACORA_MANTENIMIENTO.COMENTARIOS",
                                        "FECHA_RETORNO" => $database->raw("DATE(TBL_CUSTOM_ZONAEPI_EQUIPOS_MANTENIMIENTO.FECHA_ACTUALIZACION)")
                                    ], 
                                    $conditions
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000018 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Información de mantenimiento obtenida correctamente",
                        "data" => $informacion_mantenimiento
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al obtener los datos",
                        "message" => "No se pudo obtener la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_certificados_by_equipo");

?>
