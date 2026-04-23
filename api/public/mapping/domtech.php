<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "public/domtech";
// ================ GET ALL VISITAS ================= 
    $get_domtech_visitas = new GetDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO");
    $get_domtech_visitas->columns = ["ID", "ID_CASA", "NOMBRE","FECHA_ENTRADA","FECHA_SALIDA","LINK_QR","STATUS"];
    $get_domtech_visitas->where = ["ID_INSTANCIA" => $INSTANCIA];
    $router->map( 'GET', "$entidad/visitas/", function() {
        global $get_domtech_visitas, $INSTANCIA;
        $response = $get_domtech_visitas->execute();
        print_r(json_encode($response));
    }, $entidad."_get_domtech_visitas");
// ================ GET Visitas LINK================= 
$get_domtech_visitas_by_link = new GetByDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO");
$get_domtech_visitas_by_link->columns = ["ID", "IMAGEN_AMBERSO", "IMAGEN_REVERSO", "NUMERO_CASA", "PASEO", "FECHA_ENTRADA","FOLIO","STATUS"];
$get_domtech_visitas_by_link->where = ["FOLIO" => $_REQUEST["folio"], "STATUS" => "ACTIVO"];
$router->map( 'GET', "$entidad/visitas_hash/", function() {
    global $get_domtech_visitas_by_link;
    $response = $get_domtech_visitas_by_link->execute();
    print_r(json_encode($response));
}, $entidad."_get_domtech_visitas_by_qr");
// ================ GET Visitas ID================= 
    $get_domtech_visitas_by_id = new GetByDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO");
    $get_domtech_visitas_by_id->columns = ["ID", "ID_CASA", "NOMBRE","FECHA_ENTRADA","FECHA_SALIDA","LINK_QR","STATUS"];
    $get_domtech_visitas_by_id->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
    $router->map( 'GET', "$entidad/visitas_id/", function() {
        global $get_domtech_visitas_by_id, $INSTANCIA;
        $response = $get_domtech_visitas_by_id->execute();
        print_r(json_encode($response));
    }, $entidad."_get_domtech_visitas_by_id");
// ================ GET Casa by ID================= 
$get_domtech_casa_by_id = new GetByDBOperation("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO");
$get_domtech_casa_by_id->columns = ["ID","NUMERO_DE_PREDIO","PASEO"];
$get_domtech_casa_by_id->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/casa_id/", function() {
    global $get_domtech_casa_by_id, $INSTANCIA;
    $response = $get_domtech_casa_by_id->execute();
    print_r(json_encode($response));
}, $entidad."_get_domtech_casa_by_id");
?>