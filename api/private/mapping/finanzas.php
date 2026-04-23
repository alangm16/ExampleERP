<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/finanzas";

// ================ GET CLIENTES =================
    $get_finanzas_clientes = new GetDBOperation("TBL_FINANZAS_PROYECTOS");
    $get_finanzas_clientes->columns = ["ID", "NOMBRE_CLIENTE"];
    $get_finanzas_clientes->where = ["ID_INSTANCIA" => $INSTANCIA];
    $router->map('GET', "$entidad/clientes/get_all/", function(){
        global $get_finanzas_clientes;
        $response = $get_finanzas_clientes->execute();
        echo json_encode($response);
    }, $entidad."get_finanzas_clientes");


// ================ GET CLIENTES NO BORRADOS =================
    $get_finanzas_clientes_no_borrados = new GetDBOperation("TBL_FINANZAS_PROYECTOS");
    $get_finanzas_clientes_no_borrados->columns = ["ID", "NOMBRE_CLIENTE"];
    $get_finanzas_clientes_no_borrados->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
    $router->map('GET', "$entidad/clientes/no_borrados/", function(){
        global $get_finanzas_clientes_no_borrados;
        $response = $get_finanzas_clientes_no_borrados->execute();
        echo json_encode($response);
    }, $entidad."get_finanzas_clientes_no_borrados");


// ================ GET CLIENTE BY ID =================
    $get_finanzas_cliente = new GetByDBOperation("TBL_FINANZAS_PROYECTOS");
    $get_finanzas_cliente->columns = ["ID", "NOMBRE_CLIENTE"];
    $get_finanzas_cliente->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"], "ARCHIVADO" => 0];
    $router->map('GET', "$entidad/cliente/", function(){
        global $get_finanzas_cliente;
        $response = $get_finanzas_cliente->execute();
        echo json_encode($response);
    }, $entidad."get_finanzas_cliente");


// ================ INSERT CLIENTE =================
    $insert_finanzas_cliente = new InsertDBOperation("TBL_FINANZAS_PROYECTOS", ["NOMBRE_CLIENTE"]);
	$insert_finanzas_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/cliente/", function(){
		global $insert_finanzas_cliente, $database, $INSTANCIA;
		$response = $insert_finanzas_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_finanzas_cliente");


// ================ UPDATE CLIENTE =================
    $update_finanzas_cliente = new UpdateDBOperation("TBL_FINANZAS_PROYECTOS",  ["NOMBRE_CLIENTE"], "ID");
	$router->map( 'PUT', "$entidad/cliente/", function(){
		global $update_finanzas_cliente, $database;
		$response = $update_finanzas_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."_update_finanzas_cliente");


// ================ DELETE CLIENTE =================
    $router->map( 'DELETE', "$entidad/cliente/", function(){
    global $database, $INSTANCIA;

    $response = ["response"=>"success", "message"=>"El cliente fue borrado"];
    $database->update("TBL_FINANZAS_PROYECTOS",
    [
        "ARCHIVADO" => 1
    ], 
    [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $_REQUEST["id"]
    ]);

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    print_r(json_encode($response));
}, $entidad."_delete_finanzas_cliente");


// ================ GET COBROS =================
    $router->map('GET', "$entidad/cobros/get_all/", function(){
        global $INSTANCIA, $database;

        $data = $database->select(
            "TBL_FINANZAS_COBROS",
            ["[><]TBL_FINANZAS_PROYECTOS" => ["ID_PROYECTO" => "ID"]],
            ["TBL_FINANZAS_PROYECTOS.NOMBRE_PROYECTO", "TBL_FINANZAS_COBROS.MONTO", "TBL_FINANZAS_COBROS.FECHA_COBRO", "TBL_FINANZAS_COBROS.NUM_COBRO", "TBL_FINANZAS_COBROS.TOTAL_COBROS", "TBL_FINANZAS_COBROS.STATUS", "TBL_FINANZAS_COBROS.CONCEPTO"],
            ["TBL_FINANZAS_PROYECTOS.ID_INSTANCIA" => $INSTANCIA]
        );

        $response = ["response" => "success", "message" => "Datos obtenidos.", "data" => $data];

        echo json_encode($response);
    }, $entidad."get_finanzas_cobros");

// ================ POST COBROS  =================
    $router->map('POST', "$entidad/cobros/insert/", function() {
        global $INSTANCIA, $database;

        $json = file_get_contents("php://input");
        $cobro = json_decode($json);

        $response = array();
        $response["data"] = $cobro;
        $response["response"] = "success";
        $response["message"] = "Cobro(s) insertado(s) correctamente";

        $database->action(function ($database) use (&$INSTANCIA, &$cobro, &$response) {

            $limite = 12;
            $mes = intval($cobro->MES);

            if (boolval($cobro->INDEFINIDO)) {
                $database->insert(
                    "TBL_FINANZAS_COBROS_INDEFINIDOS",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PROYECTO" => $cobro->ID_PROYECTO,
                        "MONTO" => $cobro->MONTO,
                        "DIA_COBRO" => $cobro->DIA
                    ]
                );
                if ($database->error()[1] > 0) {
                    $response["response"] = "error";
                    $response["message"] = "Error al insertar cobro indefinido";
                    return false;
                }
            } else {
                $limite = $mes + intval($cobro->TOTAL_COBROS) - 1;
            }

            $anio = intval($cobro->ANIO);

            $meses30 = [4, 6, 9, 11];
            $meses28 = [2];

            $aux_mes = $mes;
            $num_cobro = 1;

            for ($i = $mes; $i <= $limite; $i++) {

                $dia = intval($cobro->DIA);
                if (in_array($i, $meses30) && $dia > 30) {
                    $dia = 30;
                } else if (in_array($i, $meses28) && $dia > 28) {
                    $dia = 28;
                }

                if ($aux_mes > 12) {
                    $anio++;
                    $aux_mes = 1;
                }

                $database->insert(
                    "TBL_FINANZAS_COBROS",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PROYECTO" => $cobro->ID_PROYECTO,
                        "MONTO" => $cobro->MONTO,
                        "FECHA_COBRO" => $anio."-".$aux_mes."-".$dia,
                        "NUM_COBRO" => $num_cobro,
                        "TOTAL_COBROS" => $cobro->TOTAL_COBROS,
                        "CONCEPTO" => $cobro->CONCEPTO
                    ]
                );
                if ($database->error()[1] > 0) {
                    $response["response"] = "error";
                    $response["message"] = "Error al insertar cobro(s)";
                    return false;
                }

                $num_cobro++;
                $aux_mes++;
            }

        });

        echo json_encode($response);
    }, $entidad."post_finanzas_costos");

?>