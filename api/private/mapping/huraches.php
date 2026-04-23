<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/huaraches";

// ================ GET ALL SOCIOS ================= 
    $get_huaraches_socios = new GetDBOperation("TBL_CUSTOM_HUARACHES_SOCIOS");
    $get_huaraches_socios->columns = "*";
    $get_huaraches_socios->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map( 'GET', "$entidad/socios/", function() {
        global $get_huaraches_socios;
        $response = $get_huaraches_socios->execute();
        print_r(json_encode($response));
    }, $entidad."_get_huaraches_socios");

// ================ GET SINGLE SOCIO ================= 
    $get_huaraches_socio = new GetByDBOperation("TBL_CUSTOM_HUARACHES_SOCIOS");
    $get_huaraches_socio->columns = "*";
    $get_huaraches_socio->where = ["ID" => $_REQUEST["socio"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map( 'GET', "$entidad/socio/", function() {
        global $get_huaraches_socio;
        $response = $get_huaraches_socio->execute();
        print_r(json_encode($response));
    }, $entidad."_get_huaraches_socio");

// ================ INSERT SOCIO ================= 
    $insert_huaraches_socio = new InsertDBOperation("TBL_CUSTOM_HUARACHES_SOCIOS", ["NOMBRE", "TELEFONO", "DIRECCION", "PROCENTAJE"]);
    $insert_huaraches_socio->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $insert_huaraches_socio->add_external_value("USUARIO_CREACION", $USUARIO);
    $router->map( 'POST', "$entidad/socio/", function() {
        global $insert_huaraches_socio, $database;
        $response = $insert_huaraches_socio->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_huaraches_socio");

// ================ UPDATE SOCIO ================= 
    $update_huaraches_socio = new UpdateDBOperation("TBL_CUSTOM_HUARACHES_SOCIOS", ["NOMBRE", "TELEFONO", "DIRECCION", "PROCENTAJE"], "ID");
    $update_huaraches_socio->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    $router->map( 'PUT', "$entidad/socio/", function() {
        global $update_huaraches_socio, $database, $INSTANCIA;
        $response = $update_huaraches_socio->execute();
        print_r(json_encode($response));
    }, $entidad."_update_huaraches_socio");

// ================ DELETE SOCIO ================= 
    $router->map( 'DELETE', "$entidad/socio/", function() {
        global $database, $USUARIO, $INSTANCIA;
        $response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
        $database->update("TBL_CUSTOM_HUARACHES_SOCIOS", 
            [
                "ACTIVO" => 0,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $_REQUEST["socio"]
            ]);
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
        }
        print_r(json_encode($response));
    }, $entidad."_delete_huaraches_socio");

// ================ GET ALL CLIENTES ================= 
    $get_huaraches_clientes = new GetDBOperation("TBL_CUSTOM_HUARACHES_CLIENTES");
    $get_huaraches_clientes->columns = "*";
    $get_huaraches_clientes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map( 'GET', "$entidad/clientes/", function() {
        global $get_huaraches_clientes;
        $response = $get_huaraches_clientes->execute();
        print_r(json_encode($response));
    }, $entidad."_get_huaraches_clientes");

// ================ GET SINGLE CLIENTE ================= 
    $get_huaraches_cliente = new GetByDBOperation("TBL_CUSTOM_HUARACHES_CLIENTES");
    $get_huaraches_cliente->columns = "*";
    $get_huaraches_cliente->where = ["ID" => $_REQUEST["cliente"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map( 'GET', "$entidad/cliente/", function() {
        global $get_huaraches_cliente;
        $response = $get_huaraches_cliente->execute();
        print_r(json_encode($response));
    }, $entidad."_get_huaraches_cliente");

// ================ INSERT CLIENTE ================= 
    $insert_huaraches_cliente = new InsertDBOperation("TBL_CUSTOM_HUARACHES_CLIENTES", ["NOMBRE", "TELEFONO", "DIRECCION"]);
    $insert_huaraches_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $insert_huaraches_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
    $router->map( 'POST', "$entidad/cliente/", function() {
        global $insert_huaraches_cliente, $database;
        $response = $insert_huaraches_cliente->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_huaraches_cliente");

// ================ UPDATE CLIENTE ================= 
    $update_huaraches_cliente = new UpdateDBOperation("TBL_CUSTOM_HUARACHES_CLIENTES", ["NOMBRE", "TELEFONO", "DIRECCION"], "ID");
    $update_huaraches_cliente->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    $router->map( 'PUT', "$entidad/cliente/", function() {
        global $update_huaraches_cliente, $database, $INSTANCIA;
        $response = $update_huaraches_cliente->execute();
        print_r(json_encode($response));
    }, $entidad."_update_huaraches_cliente");

// ================ DELETE CLIENTE ================= 
    $router->map( 'DELETE', "$entidad/cliente/", function() {
        global $database, $USUARIO, $INSTANCIA;
        $response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
        $database->update("TBL_CUSTOM_HUARACHES_CLIENTES", 
            [
                "ACTIVO" => 0,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $_REQUEST["cliente"]
            ]);
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
        }
        print_r(json_encode($response));
    }, $entidad."_delete_huaraches_cliente");

// ================ GET ALL CLIENTES Y VENTAS ================= 
$router->map( 'GET', "$entidad/clientes-mayoreo/", function(){
    global $database, $INSTANCIA;
    $response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $usuario= $_REQUEST["usuario"];
    $ubicacion= $_REQUEST["ubi"];

    if($_REQUEST["ubi"]){
        $where = ["ID_UBICACION"=>$ubicacion,"TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];
    }else{
        $where = ["TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];
    }

    if($fecha_inicial != "" && $fecha_final != "") {
        $where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
        $where = array_merge($where, $where_fecha);
    }
    if($usuario != "") {
        $where_usuario = ["TBL_POS_VENTAS.CLIENTE_MAYOREO" => $usuario];
        $where = array_merge($where, $where_usuario);
    }
    $ventas = $database->select("TBL_POS_VENTAS", ["[><]TBL_CUSTOM_HUARACHES_CLIENTES" => ["CLIENTE_MAYOREO" => "ID"]],["TBL_POS_VENTAS.ID", "TBL_POS_VENTAS.ID_INSTANCIA", "TOTAL", "TBL_POS_VENTAS.FECHA_CREACION","TBL_POS_VENTAS.FECHA_CREACION","PRODUCTOS","TBL_CUSTOM_HUARACHES_CLIENTES.NOMBRE","TBL_CUSTOM_HUARACHES_CLIENTES.TELEFONO"], $where);
    $totalVetntasMayoreo_filtro = $database->sum("TBL_POS_VENTAS", ["[><]TBL_CUSTOM_HUARACHES_CLIENTES" => ["CLIENTE_MAYOREO" => "ID"]] ,"TOTAL", $where);

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
        print_r(json_encode($response));
        die();  
    }

    $response["data"] = $ventas;
    //print_r(json_encode($response));
    print_r(json_encode(array_merge($response,["total"=>$totalVetntasMayoreo_filtro])));
}, $entidad."_get_huaraches_clientes_mayoreo");
// // ================ GET SALES MAYOREO FILTER BY FECHA, CLIENTE ================= 

//     $router->map( 'GET', "$entidad/ventas/filtros/", function(){
//         global $database, $INSTANCIA;
//         $response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
//         $fecha_inicial = $_REQUEST["fecha_inicial"];
//         $fecha_final = $_REQUEST["fecha_final"];
//         $usuario= $_REQUEST["usuario"];
//         $ubicacion= $_REQUEST["ubi"];

//         $where = ["ID_UBICACION"=>$ubicacion,"TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];

//         if($fecha_final != "" && $fecha_final != "") {
//             $where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
//             $where = array_merge($where, $where_fecha);
//         }
//         if($usuario != "") {
//             $where_usuario = ["TBL_POS_VENTAS.CLIENTE_MAYOREO" => $usuario];
//             $where = array_merge($where, $where_usuario);
//         }
//         $ventas = $database->select("TBL_POS_VENTAS", ["[><]TBL_CUSTOM_HUARACHES_CLIENTES" => ["CLIENTE_MAYOREO" => "ID"]],["TBL_POS_VENTAS.ID", "TBL_POS_VENTAS.ID_INSTANCIA", "TOTAL", "TBL_POS_VENTAS.FECHA_CREACION","TBL_POS_VENTAS.FECHA_CREACION","PRODUCTOS","TBL_CUSTOM_HUARACHES_CLIENTES.NOMBRE","TBL_CUSTOM_HUARACHES_CLIENTES.TELEFONO"], $where);
//         $totalVetntasMayoreo_filtro = $database->sum("TBL_POS_VENTAS", ["[><]TBL_CUSTOM_HUARACHES_CLIENTES" => ["CLIENTE_MAYOREO" => "ID"]] ,"TOTAL", $where);

//         if ( $database->error()[1] > 0) {
//             $response = ["response"=>"error", "message"=>$database->error()[2]];
//             print_r(json_encode($response));
//             die();  
//         }

//         $response["data"] = $ventas;
//         //print_r(json_encode($response));
//         print_r(json_encode(array_merge($response,["total"=>$totalVetntasMayoreo_filtro])));
//     }, $entidad."get_ventas_filtros");

// ================ GET SALES FILTER BY FECHA, EDITORIAL OR PROVEEDOR ================= 

    $router->map( 'GET', "$entidad/ventas/inversion/utilidad/", function() {
            
        global $database, $INSTANCIA;
        $response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
        
        $totalVentas = 0;
        $totalInversion = 0;
        $totalUtilidad = 0;

        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];
        $ubicacion = $_REQUEST["ubi"];
        $productoId = $_REQUEST["producto"];

        if($_REQUEST["ubi"]) {
            $where = ["ID_UBICACION" => $ubicacion, "TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];
        } else {
            $where = ["TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];
        }

        if($fecha_final != "" && $fecha_final != "") {
            $where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
            $where = array_merge($where, $where_fecha);
        }

        $ventas = $database->select("TBL_POS_VENTAS", 
        [
            "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"], "[><]TBL_INVENTARIO_UBICACIONES" => ["ID_UBICACION" => "ID"]
        ],
        [
            "TBL_POS_VENTAS.ID", 
            "TBL_POS_VENTAS.ID_INSTANCIA", 
            "TBL_POS_VENTAS.TIPO_DE_PAGO", 
            "TOTAL(TOTAL_VENTAS)[Number]", 
            "TBL_POS_VENTAS.PAGO_DIVIDIDO", 
            "TBL_POS_VENTAS.PAGA_CON", 
            "TBL_POS_VENTAS.CAMBIO", 
            "TBL_POS_VENTAS.FECHA_CREACION",
            "TBL_POS_VENTAS.TIPO_TARJETA", 
            "TBL_POS_VENTAS.FOLIO_BAUCHER",
            "TBL_POS_VENTAS.FECHA_CREACION",
            "PRODUCTOS[JSON]",
            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
            "TBL_INVENTARIO_UBICACIONES.NOMBRE(SUCURSAL)"
        ], $where);
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message" => "No se encontraron datos con esos prámetros", "error"=>$database->error()[2]];
            print_r(json_encode($response));
            die();  
        }

        $totalVentas = $database->sum("TBL_POS_VENTAS", "TOTAL", $where);
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message" => "No se encontraron datos con esos prámetros", "error"=>$database->error()[2]];
            print_r(json_encode($response));
            die();  
        }

        // if ($productoId) {
        //     $aux = [];
        //     foreach ($ventas as $key => $venta) {
        //         $prod = [];
        //         foreach ($venta["PRODUCTOS"] as $key2 => $producto) {
        //             if($producto["ID_PRODUCTO"] == "2560") array_push($prod, $producto);
        //         }
        //         if(count($prod) > 0) {
        //             $venta["PRODUCTOS"] = $prod;
        //             array_push($aux, $venta);
        //         }
        //     }
        //     $ventas = $aux; 
        // }

        foreach ($ventas as $key => $venta) {
            
            $ventas[$key]["TOTAL_INVERSION"] = 0;
            $ventas[$key]["TOTAL_UTILIDAD"] = 0;
            
            foreach ($venta["PRODUCTOS"] as $key2 => $producto) {

                // Calculo de inversión y utilidad
                $inversion = 0;
                $vendido = 0;
                $utilidad = 0;
                switch (strtolower(trim($producto["TIPO_COSTO"]))) {
                    case 'valor':
                        //inversion 
                        $inversion = floatval($producto["VAL_COSTO"]) * intval($producto["CANTIDAD_EN_CARRITO"]);
                        //vendido 
                        $precio = $producto["DESCUENTO"] != "" ? $producto["PRECIO_DESCUENTO"] : $producto["PRECIO"];
                        $vendido = floatval($precio) * intval($producto["CANTIDAD_EN_CARRITO"]);
                    break;
                    case 'porcentaje':
                        //inversion 
                        $inversion = floatval($producto["VAL_COSTO"]) * floatval($producto["PRECIO"]) * intval($producto["CANTIDAD_EN_CARRITO"]);
                        //vendido 
                        $precio = $producto["DESCUENTO"] != "" ? $producto["PRECIO_DESCUENTO"] : $producto["PRECIO"];
                        $vendido = floatval($precio) * intval($producto["CANTIDAD_EN_CARRITO"]);
                    break;
                    default:
                        if($producto["PRECIO_DESCUENTO"] || $producto["PRECIO"]){
                            //Costos extras van directamente a utilidad
                            $precio = $producto["DESCUENTO"] != "" ? $producto["PRECIO_DESCUENTO"] : $producto["PRECIO"];
                            $vendido = floatval($precio) * intval($producto["CANTIDAD_EN_CARRITO"]);
                            $ventas[$key]["TOTAL_INVERSION"] += 0;
                            $producto["INVERSION"] += 0;
                        }else{
                            $ventas[$key]["TOTAL_INVERSION"] += 0;
                            $producto["INVERSION"] += 0;
                            $ventas[$key]["TOTAL_UTILIDAD"] += 0;
                        }            
                    break;
                }
                //inversion
                $producto["INVERSION"] = number_format($inversion, 2);
                $ventas[$key]["TOTAL_INVERSION"] += $inversion;
                $totalInversion += $inversion;
                //utilidad
                $utilidad = $vendido > 0 ? $vendido - $inversion : 0;
                $producto["VENDIDO"] = number_format($vendido,2);
                $producto["UTILIDAD"] = number_format($utilidad, 2);
                $ventas[$key]["TOTAL_VENTAS2"] += $vendido;
                $ventas[$key]["TOTAL_UTILIDAD"] += $utilidad;
                $totalUtilidad += $utilidad;
                
                $ventas[$key]["PRODUCTOS"][$key2] = $producto;

            }
            $ventas[$key]["IS_ACORD_VENTAS"] = $ventas[$key]["TOTAL_VENTAS2"] == $ventas[$key]["TOTAL"] ? true : false;

        }

        $response["data"] = $ventas;
        $response["totalVentas"] = $totalVentas;
        $response["totalInversion"] = $totalInversion;
        $response["totalUtilidad"] = $totalUtilidad;
        print_r(json_encode($response));

    }, $entidad."get_huraches_ventas_filtros");

// ================ GET ALL INVERSIONES ================= 
    $get_huaraches_inversiones = new GetDBOperation("TBL_CUSTOM_HUARACHES_INVERSIONES");
    $get_huaraches_inversiones->join = ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]];
    $get_huaraches_inversiones->columns = ["TBL_CUSTOM_HUARACHES_INVERSIONES.ID", "CANTIDAD", "PRECIO", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO", "NOMBRE(PRODUCTO)", "SKU", "TBL_CUSTOM_HUARACHES_INVERSIONES.FECHA_CREACION"];
    $router->map( 'GET', "$entidad/inversiones/", function() {
        global $get_huaraches_inversiones, $database, $INSTANCIA;
        
        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];
        $ubicacion = $_REQUEST["ubi"];

        if($_REQUEST["ubi"]){
            $where = ["TBL_CUSTOM_HUARACHES_INVERSIONES.ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $_REQUEST["ubi"], "ORDER" => ["TBL_CUSTOM_HUARACHES_INVERSIONES.FECHA_CREACION" => "DESC"]];
        }else{
            $where = ["TBL_CUSTOM_HUARACHES_INVERSIONES.ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["TBL_CUSTOM_HUARACHES_INVERSIONES.FECHA_CREACION" => "DESC"]];
        }
        if($fecha_final != "" && $fecha_final != "") {
            $where_fecha = ["TBL_CUSTOM_HUARACHES_INVERSIONES.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
            $where = array_merge($where, $where_fecha);
        }
        $get_huaraches_inversiones->where = $where;
        $response = $get_huaraches_inversiones->execute();
        
        $totalInversion = 0;
        $inversiones = $response["data"];

        foreach ($inversiones as $key => $inversion) {
            $val = 0;
            switch (strtolower(trim($inversion["TIPO_COSTO"]))) {
                case 'valor':
                    $val = floatval($inversion["VAL_COSTO"]) * intval($inversion["CANTIDAD"]);
                    $totalInversion += $val;
                break;
                case 'porcentaje':
                    $val = floatval($inversion["VAL_COSTO"]) * floatval($inversion["PRECIO"]) * intval($inversion["CANTIDAD"]);
                    $totalInversion += number_format($val, 2);
                break;
                default:
                    $val = 0;
                break;
            }
            $inversiones[$key]["INVERSION"] = $val;
        }
        $response["data"] = $inversiones;
        $response["totalInversion"] = $totalInversion;
        print_r(json_encode($response));
    }, $entidad."_get_huaraches_inversiones");

    // ============== Insert venta para cambios ===============
    $router->map( 'POST', "$entidad/venta/cambio/", function() {
        global $database, $USUARIO, $INSTANCIA;
        $json   =   file_get_contents("php://input"); 
        $venta = json_decode($json);
        $productos = json_encode($venta->PRODUCTOS,1);
        $database->insert("TBL_POS_VENTAS", 
            [   
                "ID_UBICACION" => $venta->ID_UBICACION,
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_DE_PAGO" => $venta->TIPO_DE_PAGO,
                "TOTAL" => $venta->TOTAL,
                "PRODUCTOS" => $productos,
                "FECHA" => $venta->FECHA,
                "HORA" => $venta->HORA,
                "USUARIO_CREACION" => $USUARIO
            ]
        );
        print_r($productos);
    }, $entidad."_post_huaraches_venta_cambio");

?>