<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/crm";

// ================ GET ALL CLIENTES ================= 
$get_crm_clientes = new GetDBOperation("TBL_CUSTOM_CRM_CLIENTES");
$get_crm_clientes->columns = "*";
$get_crm_clientes->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/clientes/", function(){
    global $get_crm_clientes;
    $response = $get_crm_clientes->execute();
    print_r(json_encode($response));
}, $entidad."get_crm_clientes");
// ================ GET SINGLE CLIENE ================= 

$get_crm_cliente = new GetByDBOperation("TBL_CUSTOM_CRM_CLIENTES");
$get_crm_cliente->columns ="*";
$get_crm_cliente->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/cliente/", function(){
    global $get_crm_cliente;
    $response = $get_crm_cliente->execute();
    print_r(json_encode($response));
}, $entidad."_get_crm_cliente");

// ================ UPDATE CLIENTE================= 

    $update_blog_articulo = new UpdateDBOperation("TBL_CUSTOM_CRM_CLIENTES",  ["NOMBRE", "EMAIL", "TELEFONO","TIPO"], "ID");
    $update_blog_articulo->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    $router->map( 'PUT', "$entidad/cliente/", function(){
        global $update_blog_articulo, $database;
        $response = $update_blog_articulo->execute();
        print_r(json_encode($response));
    }, $entidad."_update_blog_articulo");

// =============== INSERT CLIENTE ==================
	
    $insert_crm_cliente = new InsertDBOperation("TBL_CUSTOM_CRM_CLIENTES",["NOMBRE", "EMAIL", "TELEFONO","TIPO"]);
    $insert_crm_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
    $insert_crm_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $router->map("POST","$entidad/cliente/",function() { 
        global $insert_crm_cliente, $database;
        $response = $insert_crm_cliente->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_crm_cliente");


?>