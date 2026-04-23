<?php

// =============== RUTA DE SERVICIOS ==================

use PhpOffice\PhpSpreadsheet\Calculation\Database;

$entidad = "private/rentals";

// ================ INSERT PROPIEDAD  ================= 
    $insert_registro_propiedad = new InsertDBOperation("TBL_CUSTOM_RENTALS_PROPIEDADES", ["NOMBRE_INQUILINO", "EMAIL", "TELEFONO", "NOMBRE_PROPIEDAD", "CALLE", "NUMERO", "COLONIA", "ESTADO", "CODIGO_POSTAL" ]);
    $insert_registro_propiedad->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $router->map( 'POST', "$entidad/propiedad/", function(){
        global $insert_registro_propiedad, $database, $INSTANCIA;
        $response = $insert_registro_propiedad->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_registro_propiedad");

// ================ GET ALL PROPIEDADES ================= 
    $get_registro_propiedades = new GetDBOperation("TBL_CUSTOM_RENTALS_PROPIEDADES");
    $get_registro_propiedades->columns = ["ID", "NOMBRE_INQUILINO", "EMAIL", "TELEFONO", "NOMBRE_PROPIEDAD", "CALLE", "NUMERO", "COLONIA", "ESTADO", "CODIGO_POSTAL"];
    $get_registro_propiedades->where = ["ID_INSTANCIA" => $INSTANCIA];
    $router->map( 'GET', "$entidad/propiedades/", function(){
        global $get_registro_propiedades;
        $response = $get_registro_propiedades->execute();
        print_r(json_encode($response));
    }, $entidad."get_registro_propiedades");

// ================ GET SINGLE PROPIEDADES  ================= 
    $get_registro_propiedad = new GetByDBOperation("TBL_CUSTOM_RENTALS_PROPIEDADES");
    $get_registro_propiedad->columns = ["ID", "NOMBRE_INQUILINO", "EMAIL", "TELEFONO", "NOMBRE_PROPIEDAD", "CALLE", "NUMERO", "COLONIA", "ESTADO", "CODIGO_POSTAL"];
    $get_registro_propiedad->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
    $router->map( 'GET', "$entidad/propiedad/", function(){
        global $get_registro_propiedad;
        $response = $get_registro_propiedad->execute();
        print_r(json_encode($response));
    }, $entidad."_get_registro_propiedad");

    // ================ UPDATE PROPIEDADES  ================= 
	$update_gestor_propiedad = new UpdateDBOperation("TBL_CUSTOM_RENTALS_PROPIEDADES",  ["NOMBRE_INQUILINO", "EMAIL", "TELEFONO", "NOMBRE_PROPIEDAD", "CALLE", "NUMERO", "COLONIA", "ESTADO", "CODIGO_POSTAL"], "ID");
	$router->map( 'PUT', "$entidad/propiedad/", function(){
		global $update_gestor_propiedad, $database;
		$response = $update_gestor_propiedad->execute();
        $response["last"] = $database ->last();
		print_r(json_encode($response));
	}, $entidad."_update_gestor_propiedad");