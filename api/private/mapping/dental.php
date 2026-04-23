<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/dental";

// ================ GET ALL PACIENTES ================= 

    $router->map( 'GET', "$entidad/pacientes/", function(){
        global $database, $INSTANCIA;

        $response = array();

        $genero = $_REQUEST['g'];

        $pagina_solicitada = intval($_REQUEST['p']);
        $registros_por_pagina = 50;
    
        $limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

        $select = "TBL_DENTAL_PACIENTES";
        $from = "*";
        $where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "LIMIT" => $limit];
        $where["ORDER"] = ["ID" => "DESC"];
        if ($genero) {
            $where["SEXO"]=$genero;
        }

        $results = $database->select($select, $from, $where);
        unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
        $total = $database->count($select, $where);

        $response["response"] = "ok";
        $response["data"] = $results;
        $response["total"] = $total;
        $response["query"] = $database->last();

        print_r(json_encode($response));

    }, $entidad."get_dental_pacientes_all");

// ================ GET SINGLE PACIENTE ================= 

    $get_single_paciente = new GetByDBOperation("TBL_DENTAL_PACIENTES");
    $get_single_paciente->columns ="*";
    $get_single_paciente->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
    $router->map( 'GET', "$entidad/paciente/", function(){
        global $get_single_paciente;
        $response = $get_single_paciente->execute();
        print_r(json_encode($response));
    }, $entidad."_get_single_paciente");

// ================ UPDATE PACIENTE================= 

    $update_paciente = new UpdateDBOperation("TBL_DENTAL_PACIENTES",  ["NOMBRE", "SEXO", "EDAD","FECHA_NACIMIENTO"], "ID");
    $update_paciente->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    $router->map( 'PUT', "$entidad/paciente/", function(){
        global $update_paciente, $database;
        $response = $update_paciente->execute();
        print_r(json_encode($response));
    }, $entidad."_update_paciente");

// =============== INSERT PACIENTE ==================
    
    $insert_paciente = new InsertDBOperation("TBL_DENTAL_PACIENTES",["NOMBRE", "SEXO", "EDAD","FECHA_NACIMIENTO"]);
    $insert_paciente->add_external_value("USUARIO_CREACION", $USUARIO);
    $insert_paciente->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $router->map("POST","$entidad/paciente/",function() { 
        global $insert_paciente, $database;
        $response = $insert_paciente->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_paciente");


// =============== DELETE PACIENTE ==================
    
    $eliminar_paciente = new UpdateDBOperation("TBL_DENTAL_PACIENTES", [], "ID");
    $eliminar_paciente->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    $eliminar_paciente->add_external_value("ARCHIVADO", 1);
    $router->map("PUT","$entidad/eliminar/paciente/",function() { 
        global $eliminar_paciente, $database;
        $response = $eliminar_paciente->execute();
        print_r(json_encode($response));
    }, $entidad."_eliminar_paciente");

// =============== BUSCAR PACIENTE ==================

    $router->map( 'GET', "$entidad/buscar/pacientes/", function(){
        global $database, $TOKEN, $INSTANCIA, $global_repopath;

        $response = array();
        $busqueda = $_REQUEST["b"];

        $and_genero = "";
        if ($_REQUEST['g']) {
            $and_genero = "AND SEXO = '" . $_REQUEST['g'] . "'";
        }

        $pagina_solicitada = intval($_REQUEST['p']);
        $registros_por_pagina = 50;
    
        $offset = (($pagina_solicitada-1)*$registros_por_pagina);
        $limit = ($registros_por_pagina);

        $total = $database->count("TBL_DENTAL_PACIENTES", "*", 
            Medoo\Medoo::raw( "WHERE (NOMBRE LIKE '%$busqueda%' OR ESTADO_CIVIL LIKE '%$busqueda%')
                AND ID_INSTANCIA = $INSTANCIA
                AND ARCHIVADO = 0
                $and_genero " )
        ); 

        $results = $database->select("TBL_DENTAL_PACIENTES", "*", 
            Medoo\Medoo::raw( "WHERE (NOMBRE LIKE '%$busqueda%' OR ESTADO_CIVIL LIKE '%$busqueda%')
                AND ID_INSTANCIA = $INSTANCIA
                AND ARCHIVADO = 0 
                $and_genero
                ORDER BY ID DESC 
                LIMIT $limit OFFSET $offset" )
        );  

        $response["response"] = "ok";
        $response["data"] = $results;
        $response["total"] = $total;
        // $response["buscar"] = $busqueda;
        // $response["query"] = $database->last();

        print_r(json_encode($response));

    }, $entidad."_search_articulo");



?>

