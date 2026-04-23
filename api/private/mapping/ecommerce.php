<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/ecommerce";


// ================ UPDATE STATUS ORDEN ================= 
	$router->map( 'PUT', "$entidad/orden/cambiar_status/", function(){
		global $database, $INSTANCIA;

		$json 		= 	file_get_contents("php://input"); 
		$orden 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success", "message"=>"Status actualizado"); 

		// Obtener status actual de la orden y moverlo a la tabla de historial
		$status_anterior = $database->get("TBL_ECOMMERCE_ORDENES", ["ID", "STATUS", "NOTAS_STATUS"], ["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$orden->ID]);

		$database->insert("TBL_ECOMMERCE_ORDEN_HISTORIAL", 
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID_ORDEN"=>$status_anterior[ID],
				"STATUS"=>$status_anterior[STATUS],
				"NOTAS"=>$status_anterior[NOTAS_STATUS]
			]
		);
		if($orden->SUBTOTAL == 0){
			$orden->STATUS = "cancelada";
		}
		$actualizar_status = [
			"STATUS"=>$orden->STATUS,
			"NOTAS_STATUS"=>$orden->NOTAS_STATUS
		];
		if ($status_anterior[STATUS] === "revision") {
			$actualizar_status["PRODUCTOS_STATUS"] = json_encode($orden->PRODUCTO_STATUS);
		}
		// Actualizar el status en la tabla de ordenes
		$database->update("TBL_ECOMMERCE_ORDENES", 
			$actualizar_status,
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$orden->ID
			]
		);

		// Si la orden se cancela o se rechaza se regresa la cantidad de existencias
		if ($orden->STATUS == "cancelada" || $orden->STATUS == "pago rechazado") {
			$productos = $database->get("TBL_ECOMMERCE_ORDENES", "PRODUCTOS", 
				["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$orden->ID]
			);
			$productos = json_decode($productos,1);
			for ($i=0; $i < count($productos); $i++) {
				$database->update("TBL_ECOMMERCE_PRODUCTOS", 
					["EXISTENCIAS[+]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID"]]);
			}	
		}
		print_r(json_encode($response));

	}, $entidad."_ecommerce_cambiar_status");


// ================ GET SINGLE ORDEN ================= 

	$get_orden_de_compra = new GetByDBOperation("TBL_ECOMMERCE_ORDENES");
	$get_orden_de_compra->columns = ["ID", "NOMBRE", "APELLIDOS", "EMAIL", "TELEFONO", "PAIS", "ESTADO", "MUNICIPIO", "CALLE", "NUM_EXTERIOR", "NUM_INTERIOR", "CODIGO_POSTAL", "NOTAS_CLIENTE", "PRODUCTOS", "PRODUCTOS_STATUS","CUPON", "COSTOS_EXTRA", "PAGO_CON", "STATUS", "NOTAS_STATUS", "FECHA_CREACION","COSTO_ENVIO", "RECOGER_TIENDA","DATOS_FACTURACION"];
	$get_orden_de_compra->where = ["ID"=>$_REQUEST["id"], "ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/orden/", function(){
		global $get_orden_de_compra, $INSTANCIA, $database;

		$response = $get_orden_de_compra->execute();
		$orden_de_compra = $response[data];
		$productos_en_orden = json_decode($orden_de_compra[PRODUCTOS], true);
		$cupon_aplicado = json_decode($orden_de_compra[CUPON], true);
		$costos_extra = json_decode($orden_de_compra[COSTOS_EXTRA], true);
		$costo_envio = json_decode($orden_de_compra[COSTO_ENVIO], true);
		// var_dump($cupon_aplicado);
		$subtotal = 0;
		for ($i=0; $i<count($productos_en_orden); $i++) {
		    $subtotal += $productos_en_orden[$i][CANTIDAD] * $productos_en_orden[$i][PRECIO];
		}

		$descuento = 0;
		if(!$costo_envio){
		$total = $subtotal;
		}else{
		$total = $subtotal; //+ $costo_envio[COSTO_ENVIO];
		}
		$nuevo_costos_extra = array();
		$costo_total = 0;
		for ($i=0; $i < count($costos_extra); $i++) {			
			$costo = $database->get("TBL_ECOMMERCE_COSTOS_EXTRA", ["VALUE", "CONCEPTO"], 
						[
							"KEY"=>$costos_extra[$i]
						]
					);
			// var_dump( $database->last());
			array_push($nuevo_costos_extra, $costo);

			$costo_total += intval($costo[VALUE]);
		}

		// Cálculo de descuento por cupón aplicado
		if ( !is_null($cupon_aplicado) ) {
		    if ($cupon_aplicado[TIPO] == "cantidad") {
		        $descuento = $cupon_aplicado[VALOR];
		        $total = $subtotal - $descuento;
		    }
		    else if ($cupon_aplicado[TIPO] == "porcentaje"){
		        $descuento = $subtotal * ($cupon_aplicado[VALOR] / 100);
		        $total = $subtotal - $descuento;
		    }
		}

		$total += $costo_total;

		$response[data][COSTOS_EXTRA] = $nuevo_costos_extra;
		$response[data][SUBTOTAL] = $subtotal;
		$response[data][DESCUENTO] = $descuento;
		$response[data][TOTAL] = $total;
		
		print_r(json_encode($response));
	}, $entidad."_get_orden_de_compra");



// ================ GET ORDENES ================= 
	$get_ecommerce_ordenes = new GetDBOperation("TBL_ECOMMERCE_ORDENES");
	$get_ecommerce_ordenes->columns = ["ID", "NOMBRE", "APELLIDOS", "EMAIL", "TELEFONO", "PAIS", "ESTADO", "MUNICIPIO", "CALLE", "NUM_EXTERIOR", "NUM_INTERIOR", "CODIGO_POSTAL", "NOTAS_CLIENTE", "PRODUCTOS", "PAGO_CON", "STATUS", "NOTAS_STATUS", "FECHA_CREACION", "FECHA_ACTUALIZACION", "USUARIO_CREACION", "USUARIO_ACTUALIZACION", "RECOGER_TIENDA"];
	if ($_REQUEST["status"] == "") {
		$get_ecommerce_ordenes->where = ["ID_INSTANCIA" => $INSTANCIA];
	}
	else{
		$get_ecommerce_ordenes->where = ["ID_INSTANCIA" => $INSTANCIA, "STATUS" => $_REQUEST["status"]];
	}
	$router->map( 'GET', "$entidad/ordenes/", function(){
		global $get_ecommerce_ordenes;
		$response = $get_ecommerce_ordenes->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_ordenes");

// ================ GET RECOGER EN TIENDA ORDENES ================
	$get_ecommerce_recoger = new GetDBOperation("TBL_ECOMMERCE_ORDENES");
	$get_ecommerce_recoger->columns = ["RECOGER_TIENDA"];
	$get_ecommerce_recoger->where = ["ID_INSTANCIA" => $INSTANCIA, "RECOGER_TIENDA" => 1];
	$router->map( 'GET', "$entidad/recoger/", function(){
		global $get_ecommerce_recoger;
		$response = $get_ecommerce_recoger->execute();
		$recoger = ($response["data"]) ? 1 : 0;

		print_r(json_encode(["recoger" => $recoger]));
	}, $entidad."get_ecommerce_recoger");

// ================ GET ALL PRODUCTOS ================= 
	$get_ecommerce_productos = new GetDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_ecommerce_productos->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "MONEDA", "ACTIVO"];
	$get_ecommerce_productos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/productos/", function(){
		global $get_ecommerce_productos;
		$response = $get_ecommerce_productos->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_productos");

// ================ GET ALL CUPONES ================= 
	$get_ecommerce_cupones = new GetDBOperation("TBL_ECOMMERCE_CUPONES");
	$get_ecommerce_cupones->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR_USO", "LIMITE", "ACTIVO", "FECHA_CREACION", "FECHA_ACTUALIZACION"];
	$get_ecommerce_cupones->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupones/", function(){
		global $get_ecommerce_cupones;
		$response = $get_ecommerce_cupones->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_cupones");	

// ================ GET ALL COSTOS EXTRA ================= 
	$get_ecommerce_costos_extra = new GetDBOperation("TBL_ECOMMERCE_COSTOS_EXTRA");
	$get_ecommerce_costos_extra->columns = ["ID", "KEY", "VALUE", "CONCEPTO"];
	$get_ecommerce_costos_extra->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/costos-extra/", function(){
		global $get_ecommerce_costos_extra;
		$response = $get_ecommerce_costos_extra->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_costos_extra");	

// ================ GET ALL PRODUCTOS ACTIVOS ================= 
	$get_ecommerce_productos_activos = new GetDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_ecommerce_productos_activos->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "MONEDA",  "ACTIVO"];
	$get_ecommerce_productos_activos->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];
	$router->map( 'GET', "$entidad/productos_activos/", function(){
		global $get_ecommerce_productos_activos, $database,$response,$INSTANCIA;
		$bienes_raices = $database->select("TBL_BIENES_RAICES_PROPIEDADES", "*", ["ACTIVO" => "1","ID_INSTANCIA" => $INSTANCIA]);
		if($bienes_raices){
			$response = $bienes_raices;
		}else{
			$response = $get_ecommerce_productos_activos->execute();
		}
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_productos_activos");
// ============== GET ALL PRODUCTOS ACTIVOS BY FILTRO ==============
	$router->map( 'GET', "$entidad/productos_ecommerce/", function(){
		global $database , $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$proveedor = $_REQUEST["prov"];
		$editorial = $_REQUEST["edit"];

		$response = [];
		$data = [];

		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];

		if ($proveedor != "") {
			$product_ids = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", [
				"AND" => [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CARACTERISTICA" => 47,
					"VALOR[~]" => $proveedor
				]
			]);
			$where["ID"] = $product_ids;
		}

		if ($editorial != "") {
			$product_ids = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", [
				"AND" => [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CARACTERISTICA" => 19,
					"VALOR[~]" => $editorial
				]
			]);
			$where["ID"] = $product_ids;
		}

		if($busqueda == ""){
			$where = ["AND"=>$where, "ORDER"=>["TBL_ECOMMERCE_PRODUCTOS.FECHA_ACTUALIZACION"=>"DESC"]];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}else{

			$where_match =	
			[
				"MATCH" =>[
					"columns" => ["NOMBRE", "DESCRIPCION", "ETIQUETAS"],
					"keyword" => $busqueda,
					"mode" => "natural"
				]
			];

			$where = ["AND"=>$where, 'LIMIT' => 20];
			$where = array_merge($where, $where_match);

			$where_order_match = ['ORDER' => Medoo\Medoo::raw('MATCH (`NOMBRE`, `DESCRIPCION`, `ETIQUETAS`) AGAINST (\'"'.$busqueda.'"\' IN BOOLEAN MODE) DESC')];
			$where = array_merge($where, $where_order_match);

			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);

			$producto = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", ["SKU" => $busqueda,"ACTIVO"=>1,"ID_INSTANCIA"=>$INSTANCIA]);
			
			if($producto[0]["ID"]){

				$response["producto"] = $producto[0]["ID"];
			}
		}
		$response["data"] = $data;
		$response["response"] = "success";
		
		//$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_productos_activos_filtro");

// ================ SINCRONIZAR PROVEEDOR, EDITORIAL Y AUTOR DE INVENTARIO A ECOMMERCE ===========
$router->map( 'PUT', "$entidad/sincronizar_productos/", function(){
	global $database , $INSTANCIA;

		$producto_query = "
		SELECT p.ID, p.SKU, i.CARACTERISTICAS
		FROM TBL_ECOMMERCE_PRODUCTOS p
		INNER JOIN TBL_INVENTARIO_PRODUCTOS i ON p.SKU = i.SKU
		WHERE p.ID_INSTANCIA = $INSTANCIA AND p.ACTIVO = 1 AND i.ID_INSTANCIA = $INSTANCIA AND i.ACTIVO = 1
	";

	$productos = $database->query($producto_query)->fetchAll();

	foreach ($productos as $producto) {
		$caracteristicas = json_decode($producto['CARACTERISTICAS']);
		$id_ecommerce = $producto['ID'];

			// Verificar si ya existe el registro de AUTOR
			$autor_query = "SELECT ID, VALOR FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL WHERE ID_PRODUCTO = $id_ecommerce AND ID_CARACTERISTICA = 18";
			$autor = $database->query($autor_query)->fetch();
			if (!$autor) {
				$database->insert("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'ID_INSTANCIA' => $INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 18,
					'VALOR' => $caracteristicas->AUTOR
				]);
			} elseif (empty($autor['VALOR'])) {
				$database->update("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'VALOR' => $caracteristicas->AUTOR
				], [
					'ID' => $autor['ID']
				]);
			}
			
			// Verificar si ya existe el registro de EDITORIAL
			$editorial_query = "SELECT ID, VALOR FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL WHERE ID_PRODUCTO = $id_ecommerce AND ID_CARACTERISTICA = 19";
			$editorial = $database->query($editorial_query)->fetch();
			if (!$editorial) {
				$database->insert("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'ID_INSTANCIA' => $INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 19,
					'VALOR' => $caracteristicas->EDITORIAL
				]);
			} elseif (empty($editorial['VALOR'])) {
				$database->update("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'VALOR' => $caracteristicas->EDITORIAL
				], [
					'ID' => $editorial['ID']
				]);
			}
			
			// Verificar si ya existe el registro de PROVEEDOR
			$proveedor_query = "SELECT ID, VALOR FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL WHERE ID_PRODUCTO = $id_ecommerce AND ID_CARACTERISTICA = 47";
			$proveedor = $database->query($proveedor_query)->fetch();
			if (!$proveedor) {
				$database->insert("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'ID_INSTANCIA' => $INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 47,
					'VALOR' => $caracteristicas->PROVEEDOR
				]);
			} elseif (empty($proveedor['VALOR'])) {
				$database->update("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", [
					'VALOR' => $caracteristicas->PROVEEDOR
				], [
					'ID' => $proveedor['ID']
				]);
			}
	}

	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
	} else {
		$response = ["response"=>"success", "message"=>"Datos actualizados"];
	}

	print_r(json_encode($response));

	}, $entidad."ecommerce_sincronizar_productos");


// ================ GET EDITORIALES "EL DESASTRE"  ================= 

$router->map( 'GET', "$entidad/productos/editoriales/", function(){
	global $database, $INSTANCIA;
	$response = ["response"=>"success", "message"=>"Datos obtenidos"];
	$response["data"] = $database->query("SELECT DISTINCT VALOR AS 'NOMBRE' 
		FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL 
		WHERE 
			ID_INSTANCIA = $INSTANCIA 
			AND ID_CARACTERISTICA = 19 
			AND VALOR IS NOT NULL 
			AND ID_PRODUCTO IN (
				SELECT ID 
				FROM TBL_ECOMMERCE_PRODUCTOS 
				WHERE ID_INSTANCIA = $INSTANCIA 
					AND ACTIVO = 1
			)
		ORDER BY NOMBRE")->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad."get_ecommerce_productos_editoriales");

// ================ GET PROVEEDORES "EL DESASTRE"  ================= 

$router->map( 'GET', "$entidad/productos/proveedores/", function(){
	global $database, $INSTANCIA;
	$response = ["response"=>"success", "message"=>"Datos obtenidos"];
	$response["data"] = $database->query("SELECT DISTINCT VALOR AS 'NOMBRE' 
	FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL 
	WHERE 
		ID_INSTANCIA = $INSTANCIA 
		AND ID_CARACTERISTICA = 47 
		AND VALOR IS NOT NULL 
		AND ID_PRODUCTO IN (
			SELECT ID 
			FROM TBL_ECOMMERCE_PRODUCTOS 
			WHERE ID_INSTANCIA = $INSTANCIA 
				AND ACTIVO = 1
		)
	ORDER BY NOMBRE")->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad."get_ecommerce_productos_proveedores");

// ================ GET SINGLE PRODUCTO ================= 

	$get_ecomm_producto = new GetByDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_ecomm_producto->columns = ["ID", "NOMBRE", "IMAGEN", "URL_IMAGEN_META", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "ACTIVO", "ALT_IMAGEN", "CAPTION_IMAGEN", "MONEDA"];
	$get_ecomm_producto->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/producto/", function(){
		global $get_ecomm_producto;
		$response = $get_ecomm_producto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_producto");

// ================ GET SINGLE CUPON ================= 

	$get_ecomm_cupon = new GetByDBOperation("TBL_ECOMMERCE_CUPONES");
	$get_ecomm_cupon->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR_USO", "LIMITE", "ACTIVO", "FECHA_CREACION", "FECHA_ACTUALIZACION"];
	$get_ecomm_cupon->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupon/", function(){
		global $get_ecomm_cupon;
		$response = $get_ecomm_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_cupon");

// ================ GET SINGLE COSTO EXTRA ================= 

	$get_ecomm_costo_extra = new GetByDBOperation("TBL_ECOMMERCE_COSTOS_EXTRA");
	$get_ecomm_costo_extra->columns = ["ID", "KEY", "VALUE", "CONCEPTO"];
	$get_ecomm_costo_extra->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/costo-extra/", function(){
		global $get_ecomm_costo_extra;
		$response = $get_ecomm_costo_extra->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_costo_extra");


// ================ INSERT PRODUCTO ================= 

	$insert_ecomm_producto = new InsertDBOperation("TBL_ECOMMERCE_PRODUCTOS", ["NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PRECIO_FLOAT", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "MONEDA", "ACTIVO"]);
	$insert_ecomm_producto->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/producto/", function(){
		global $insert_ecomm_producto, $database, $INSTANCIA;

		$request_data = file_get_contents("php://input");
		$json_data = json_decode($request_data, true);

		// validacion de campos
		$validadores = [
			"CATEGORIA" 	  => FILTER_DEFAULT,
			"DESCRIPCION"     => FILTER_DEFAULT,
			"ETIQUETAS"       => FILTER_DEFAULT,
			// "EXISTENCIAS"     => FILTER_VALIDATE_INT,
			"IMAGEN"          => FILTER_DEFAULT,
			"NOMBRE"          => FILTER_DEFAULT,
			"PERMALINK"       => FILTER_DEFAULT,
			// "PRECIO_FLOAT"    => FILTER_VALIDATE_FLOAT,
			"PRECIO_ORIGINAL" => FILTER_DEFAULT,
			"MONEDA" => FILTER_DEFAULT,
			// "PRECIO"      	  => FILTER_DEFAULT
			//"SKU"			  => FILTER_DEFAULT,
		];
		$errors = [];
		foreach( $json_data as $key => $val) {
			if($key=="PRECIO_ORIGINAL" and $val == null) {
				continue;
			}
			if( array_key_exists($key, $validadores) ) {
				$validation = filter_var($val, $validadores[$key]);
				if($key == "EXISTENCIAS") {
					$validation = filter_var($val, $validadores[$key]) === 0 || filter_var($val, $validadores[$key]);
				}
				if (!$validation) {
					$errors[] = $key;
				}
			}
		}
		if(sizeof($errors) > 0) {
			print_r(json_encode(["response" => "warning","errors" =>$errors, "message" => "Algunos campos faltan o son incorrectos"]));
			die();
		}

		$response = $insert_ecomm_producto->execute();
		$response["id"] = $database->id();
		print_r(json_encode($response));
	}, $entidad."_insert_ecomm_producto");

// ================ INSERT CUPON ================= 

	$insert_ecomm_cupon = new InsertDBOperation("TBL_ECOMMERCE_CUPONES", ["CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR_USO", "FECHA_CREACION", "FECHA_ACTUALIZACION"]);
	$insert_ecomm_cupon->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/insert_ecomm_cupon/", function(){
		global $insert_ecomm_cupon, $database, $INSTANCIA;
		$response = $insert_ecomm_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_ecomm_cupon");

// ================ UPDATE PRODUCTO ================= 

	$update_ecomm_producto = new UpdateDBOperation("TBL_ECOMMERCE_PRODUCTOS",  ["NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PRECIO_FLOAT", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "MONEDA", "ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/producto/", function(){

		global $update_ecomm_producto, $database;

		$request_data = file_get_contents("php://input");
		$json_data = json_decode($request_data, true);

		// validacion de campos
		$validadores = [
			"CATEGORIA" 	  => FILTER_DEFAULT,
			"DESCRIPCION"     => FILTER_DEFAULT,
			"ETIQUETAS"       => FILTER_DEFAULT,
			// "EXISTENCIAS"     => FILTER_VALIDATE_INT,
			"IMAGEN"          => FILTER_DEFAULT,
			"NOMBRE"          => FILTER_DEFAULT,
			"PERMALINK"       => FILTER_DEFAULT,
			// "PRECIO_FLOAT"    => FILTER_VALIDATE_FLOAT,
			"PRECIO_ORIGINAL" => FILTER_DEFAULT,
			"MONEDA" => FILTER_DEFAULT,
			// "PRECIO"      	  => FILTER_DEFAULT
			//"SKU"			  => FILTER_DEFAULT,
		];
		$errors = [];
		foreach( $json_data as $key => $val) {
			if($key=="PRECIO_ORIGINAL" and $val == null) {
				continue;
			}
			if( array_key_exists($key, $validadores) ) {
				$validation = filter_var($val, $validadores[$key]);
				if($key == "EXISTENCIAS") {
					$validation = filter_var($val, $validadores[$key]) === 0 || filter_var($val, $validadores[$key]);
				}
				if (!$validation) {
					$errors[] = $key;
				}
			}
		}
		if(sizeof($errors) > 0) {
			print_r(json_encode(["response" => "warning","errors" =>$errors, "message" => "Algunos campos faltan o son incorrectos"]));
			die();
		}


		$response = $update_ecomm_producto->execute();
		print_r(json_encode($response));
	}, $entidad."_update_ecomm_producto");

// ================ UPDATE CUPON ================= 

	$update_ecomm_cupon = new UpdateDBOperation("TBL_ECOMMERCE_CUPONES", ["CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR_USO", "FECHA_CREACION", "FECHA_ACTUALIZACION"], "ID");
	$router->map( 'PUT', "$entidad/update_ecomm_cupon/", function(){
		global $update_ecomm_cupon, $database;
		$response = $update_ecomm_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."_update_ecomm_cupon");

// ================ UPDATE COSTO-EXTRA ================= 

	$update_ecomm_costo_extra = new UpdateDBOperation("TBL_ECOMMERCE_COSTOS_EXTRA", ["KEY", "VALUE", "CONCEPTO"], "ID");
	$router->map( 'PUT', "$entidad/costo-extra/", function(){
		global $update_ecomm_costo_extra, $database;
		$response = $update_ecomm_costo_extra->execute();
		print_r(json_encode($response));
	}, $entidad."_update_ecomm_costo_extra");

// ================ GET ALL CATEGORIAS ================= 
	$get_ecommerce_categorias = new GetDBOperation("TBL_ECOMMERCE_CATEGORIAS");
	$get_ecommerce_categorias->columns = ["ID", "CATEGORIA"];
	$get_ecommerce_categorias->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_ecommerce_categorias;
		$response = $get_ecommerce_categorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_categorias");


// ================ GET ALL FOTOS DE PRODUCTO ================= 
	$get_fotos_de_producto = new GetDBOperation("TBL_ECOMMERCE_PRODUCTO_IMAGENES");
	$get_fotos_de_producto->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_fotos_de_producto->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"]],
										 "ORDER" => "ORDEN", "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/producto/fotos/", function(){
		global $get_fotos_de_producto;
		$response = $get_fotos_de_producto->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_de_producto");


// ================ GET ALL CARACTERISTICAS ================= 
	$get_ecommerce_caracteristicas = new GetDBOperation("TBL_ECOMMERCE_CARACTERISTICAS");
	$get_ecommerce_caracteristicas->columns = ["ID", "CARACTERISTICA"];
	$get_ecommerce_caracteristicas->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caracteristicas/", function(){
		global $get_ecommerce_caracteristicas;
		$response = $get_ecommerce_caracteristicas->execute();
		print_r(json_encode($response));
	}, $entidad."get_ecommerce_caracteristicas");


// ================ GET ALL CARACTERISTICAS NO ASIGNADAS ================= 
	$router->map( 'GET', "$entidad/caracteristicas/no-asignadas/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_producto = 	$_REQUEST["producto"];  
		$response 	 = 	array("response"=>"success"); 

		$data = $database->query(
			"SELECT ID, CARACTERISTICA
			FROM TBL_ECOMMERCE_CARACTERISTICAS
			WHERE ID NOT IN (
				SELECT ID_CARACTERISTICA
				FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL
				WHERE ID_INSTANCIA=:id_instancia
					AND ID_PRODUCTO=:id_producto
			) AND ID_INSTANCIA = :id_instancia;",
			 [
				":id_producto" => $id_producto,
				":id_instancia" => $INSTANCIA
			]
		)->fetchAll();

		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."get_caracteristicas_no_asignadas");

// ================ GET VARIANTES DE PRODUCTO ================= 
	$get_variantes_producto = new GetDBOperation("TBL_ECOMMERCE_VARIANTES");
	$get_variantes_producto->columns = ["ID", "ID_PRODUCTO", "PRECIO", "EXISTENCIAS", "NOMBRE_VARIANTE", "SKU", "CODIGO"];
	$get_variantes_producto->where = ["ID_INSTANCIA"=>$INSTANCIA, "ID_PRODUCTO"=>$_REQUEST["id"]];
	$router->map( 'GET', "$entidad/variantes_producto/", function(){
		global $get_variantes_producto;
		$response = $get_variantes_producto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_variantes_producto");

// ================ GET SINGLE VARIANTE ================= 
	$get_ecomm_variante = new GetByDBOperation("TBL_ECOMMERCE_VARIANTES");
	$get_ecomm_variante->columns = ["ID", "ID_PRODUCTO", "PRECIO", "EXISTENCIAS", "NOMBRE_VARIANTE", "SKU", "CODIGO"];
	$get_ecomm_variante->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/producto/variante/", function(){
		global $get_ecomm_variante;
		$response = $get_ecomm_variante->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_variante");

// ================ INSERT VARIANTE ================= 
	$insert_ecomm_variante = new InsertDBOperation("TBL_ECOMMERCE_VARIANTES", ["ID_PRODUCTO", "PRECIO", "EXISTENCIAS", "NOMBRE_VARIANTE", "SKU", "CODIGO"]);
	$insert_ecomm_variante->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/variante/", function(){
		global $insert_ecomm_variante, $database, $INSTANCIA;
		$response = $insert_ecomm_variante->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_ecomm_variante");

// ================ UPDATE VARIANTE ================= 
	$update_ecomm_variante = new UpdateDBOperation("TBL_ECOMMERCE_VARIANTES",  ["ID_PRODUCTO", "PRECIO", "EXISTENCIAS", "NOMBRE_VARIANTE", "SKU", "CODIGO"], "ID");
	$router->map( 'PUT', "$entidad/variante/", function(){
		global $update_ecomm_variante, $database;
		$response = $update_ecomm_variante->execute();
		print_r(json_encode($response));
	}, $entidad."_update_ecomm_variante");

// ================ INSERT PRODUCTO CAR-VAL ================= 
	$insert_producto_car = new InsertDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", ["ID_PRODUCTO", "ID_CARACTERISTICA"]);
	$insert_producto_car->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/producto/caracteristica/", function(){
		global $insert_producto_car, $database, $INSTANCIA;
		$response = $insert_producto_car->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_producto_car");


// ================ GET CAR-VAL DE PRODUCTO ================= 
	$get_car_val_de_producto = new GetDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL");
	$get_car_val_de_producto->columns = ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID", "ID_CARACTERISTICA", "CARACTERISTICA", 
											"TIPO", "OPCIONES", "PLACEHOLDER", "TOOLTIP", "VALOR"];
	$get_car_val_de_producto->where = ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"]];
	$get_car_val_de_producto->join = ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$router->map( 'GET', "$entidad/producto/car-val/", function(){
		global $get_car_val_de_producto;
		$response = $get_car_val_de_producto->execute();
		print_r(json_encode($response));
	}, $entidad."get_car_val_de_producto");


// ================ UPDATE CAR-VAL DE PRODUCTO ================= 
	$update_producto_car_val = new UpdateDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL",  ["VALOR"], "ID");
	$router->map( 'PUT', "$entidad/producto/car-val/", function(){
		global $update_producto_car_val;
		$response = $update_producto_car_val->execute();
		print_r(json_encode($response));
	}, $entidad."_update_producto_car_val");



// ================ UPLOAD FOTOS A PRODUCTO ADICIONALES ================= 
$router->map( 'POST', "$entidad/producto/fotos/upload/adicionales/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath."/public/foto_producto_adicionales";

	if (!file_exists($output_dir)) {
		mkdir($output_dir, 0755, true);
	}
	
	if(!empty($_FILES))
	{
		$ret = array();
		$response= array();
		
		
		$error =$_FILES["file"]["error"];
		//You need to handle  both cases
		//If Any browser does not support serializing of multiple files using FormData() 
		if(!is_array($_FILES["file"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
			  $fileName = md5(date("YmdHis") . $_FILES["file"]["name"]).".".$ext;
			 $moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
			 $caracteristica=["TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID"]];

			 if ($moved) {

				 print_r($_POST["padre"]);
				$insert_carpeta_archivo_adicionales = new InsertDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", []);
				$insert_carpeta_archivo_adicionales->add_external_value("ID_PRODUCTO", $_POST["id_producto"]);
				$insert_carpeta_archivo_adicionales->add_external_value("ID_INSTANCIA", $INSTANCIA);	
				$insert_carpeta_archivo_adicionales->add_external_value("VALOR", $fileName);

				
				$response = $insert_carpeta_archivo_adicionales->execute();

				$response["response"] = "ok";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				  echo json_encode($response);
			 }
			else{
				$response["response"] = "error";
				$response["message"] = "No se guardó el archivo";
				$response["error"] = $error;
				  echo json_encode($response);
			}
		}
		else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			$response["error"] = $error;
			  echo json_encode($response);
			die();
		
		}
	   
	 }
}, $entidad."upload_fotos_producto_adicionales");

// ================ UPLOAD FOTOS A PRODUCTO ================= 
	$router->map( 'POST', "$entidad/producto/fotos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/public/foto_producto";

		if (!file_exists($output_dir)) {
		    mkdir($output_dir, 0755, true);
		}
		
		if(!empty($_FILES))
		{
			$ret = array();
			$response= array();
			
			
			$error =$_FILES["file"]["error"];
			//You need to handle  both cases
			//If Any browser does not support serializing of multiple files using FormData() 
			if(!is_array($_FILES["file"]["name"])) //single file
			{
				$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
		 	 	$fileName = md5(date("YmdHis") . $_FILES["file"]["name"]).".".$ext;
		 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
		 		$orden_max = $database->max("TBL_ECOMMERCE_PRODUCTO_IMAGENES", "ORDEN",
										["ID_INSTANCIA"=>$INSTANCIA, 
										"ID_PRODUCTO"=>$_POST["id_producto"],"ARCHIVADO" => 0]
									);
		 		if ($moved) {

		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_ECOMMERCE_PRODUCTO_IMAGENES", []);
					$insert_carpeta_archivo->add_external_value("ID_PRODUCTO", $_POST["id_producto"]);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);					
					$insert_carpeta_archivo->add_external_value("NOMBRE_ORI", $_FILES["file"]["name"]);
					$insert_carpeta_archivo->add_external_value("TIPO", $ext);
					$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
					$insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
					$insert_carpeta_archivo->add_external_value("ORDEN", $orden_max+1);
					
					$response = $insert_carpeta_archivo->execute();

		 			$response["response"] = "ok";
			    	$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
				  	echo json_encode($response);
		 		}
		    	else{
		    		$response["response"] = "error";
			    	$response["message"] = "No se guardó el archivo";
			    	$response["error"] = $error;
				  	echo json_encode($response);
		    	}
			}
			else  //Multiple files, file[]
			{
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				$response["error"] = $error;
			  	echo json_encode($response);
				die();
			
			}
		   
		 }
	}, $entidad."upload_fotos_producto");

// ================ MOVER FOTO DE PRODUCTO ================= 
	$router->map( 'PUT', "$entidad/producto/foto/mover/", function(){
		global $database, $INSTANCIA;


		$registro_actual = $database->get("TBL_ECOMMERCE_PRODUCTO_IMAGENES", "*", ["ID"=>$_REQUEST["foto"]]);
		$orden_min = 1;
		$orden_max = $database->count("TBL_ECOMMERCE_PRODUCTO_IMAGENES", ["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"], "ID_PRODUCTO"=>$registro_actual["ID_PRODUCTO"], "ARCHIVADO" => 0]);
		$response= array();
		//var_dump($orden_max);

		if ($_REQUEST["pos"] == "izquierda") {
			if(($registro_actual["ORDEN"]-1) <= 0){
				$response["response"] = "error";
				print_r(json_encode($response));
				die();
			}else{
				$database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]-1]);	
				$database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID"=>$registro_actual["ID"]]);
				$response["response"] = "success";
			}	
		}

		if ($_REQUEST["pos"] == "derecha") {
			if(($registro_actual["ORDEN"]+1) >= ($orden_max + 1)){
				$response["response"] = "error";
				print_r(json_encode($response));
				die();
			}else{
				$database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]+1]);
				$database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID"=>$registro_actual["ID"]]);
				$response["response"] = "success";
			}	
		}

		print_r(json_encode($response));

	}, $entidad."_mover_ecommerce_producto_foto");

// ================== DELETE FOTO_PRODUCTO =======================
	$router->map( 'DELETE', "$entidad/producto/foto/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_foto	= 	$_REQUEST["foto"];
		$response 	= 	array("response"=>"success"); 
		$registro_select = $database->get("TBL_ECOMMERCE_PRODUCTO_IMAGENES", "*", ["ID"=>$_REQUEST["foto"]]);

		// Recorrer -1 el ORDEN de todos los registros posteriores al registro seleccionado
		$database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", 
			["ORDEN[-]"=>1], 
			["ORDEN[>]"=>$registro_select["ORDEN"],  "ID_PRODUCTO"=>$registro_select["ID_PRODUCTO"], "ARCHIVADO" => 0]
		);

		$data = $database->update("TBL_ECOMMERCE_PRODUCTO_IMAGENES", // FROM
			[
				"ARCHIVADO" => 1
			],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_foto]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_foto_producto");

// ================ GET ORDENES CREADAS ================= 
	$get_ecommerce_ordenes_creadas = new GetDBOperation("TBL_ECOMMERCE_ORDENES");
	$get_ecommerce_ordenes_creadas->columns = ["ID", "NOMBRE", "APELLIDOS", "EMAIL", "PRODUCTOS", "STATUS", "FECHA_CREACION", "USUARIO_CREACION"];
		$get_ecommerce_ordenes_creadas->where = ["ID_INSTANCIA" => $INSTANCIA, "STATUS" => "creada",  "ORDER"=>["FECHA_CREACION"=>"DESC"]];
	$router->map( 'GET', "$entidad/ordenes/creadas/", function(){
		global $get_ecommerce_ordenes_creadas;
		$response = $get_ecommerce_ordenes_creadas->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecommerce_ordenes_creadas");
// ================ UPDATE ARTICULO-ACTIVO ================= 

	$update_producto_activo = new UpdateDBOperation("TBL_ECOMMERCE_PRODUCTOS",  ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/producto/activo/", function(){
		global $update_producto_activo, $database;
		$response = $update_producto_activo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_producto_activo");

	// =================== INSERT COSTO DE ENVIO===================
	$insert_costo_envio = new InsertDBOperation("TBL_ECOMMERCE_COSTOS_DE_ENVIO",["MIN", "MAX", "COSTO_ENVIO","TIPO_ENVIO", "ESTADO"]);
	$insert_costo_envio->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/costo_envio/", function(){
		global $insert_costo_envio, $database, $INSTANCIA;
		$response = $insert_costo_envio->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_costo_envio");

	// =================== GET ALL COSTOS DE ENVIO =================== 
	$get_costos_envio = new GetDBOperation("TBL_ECOMMERCE_COSTOS_DE_ENVIO");
	$get_costos_envio->columns = "*";
	$get_costos_envio->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/costos_envio/", function(){
		global $get_costos_envio;
		$response = $get_costos_envio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_costos_envio"); 

	// =================== GET COSTOS BY ID =================== 
	$get_costo_envio = new GetDBOperation("TBL_ECOMMERCE_COSTOS_DE_ENVIO");
	$get_costo_envio->columns = "*";
	$get_costo_envio->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/costo_envio/", function(){
		global $get_costo_envio;
		$response = $get_costo_envio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_costo_envio");

	// =================== UPDATE COSTO DE ENVIO =================== 
	$update_costo_envio = new UpdateDBOperation("TBL_ECOMMERCE_COSTOS_DE_ENVIO",["MIN", "MAX", "COSTO_ENVIO", "TIPO_ENVIO"], "ID");
	$router->map( 'PUT', "$entidad/costo_envio/", function(){
		global $update_costo_envio, $database;
		$response = $update_costo_envio->execute();
		print_r(json_encode($response));
	}, $entidad."_update_costo_envio");

	// =================== DELETE COSTO DE ENVIO=================== 
	$delete_costo_envio = new UpdateDBOperation("TBL_ECOMMERCE_COSTOS_DE_ENVIO", ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/eliminar_costo/", function(){
		global $delete_costo_envio, $database;
		$response = $delete_costo_envio->execute();
		print_r(json_encode($response));
	}, $entidad."delete_costo_envio");

// ================ GET CAR-VAL DE PRODUCTO ALT ================= 
	$get_car_val_de_producto_alt = new GetDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL");
	$get_car_val_de_producto_alt->columns = ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID", "ID_CARACTERISTICA", "CARACTERISTICA", "TIPO", "OPCIONES", "PLACEHOLDER", "TOOLTIP", "VALOR"];
	$get_car_val_de_producto_alt->where = ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"]];
	$get_car_val_de_producto_alt->join = ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$router->map( 'GET', "$entidad/producto/car-val-alt/", function(){
		global $get_car_val_de_producto_alt, $database, $INSTANCIA;
		$id_producto = 	$_REQUEST["producto"];  
		$data = $database->query(
			"SELECT ID, CARACTERISTICA
			FROM TBL_ECOMMERCE_CARACTERISTICAS
			WHERE ID NOT IN (
				SELECT ID_CARACTERISTICA
				FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL
				WHERE ID_INSTANCIA=:id_instancia
					AND ID_PRODUCTO=:id_producto
			) AND ID_INSTANCIA = :id_instancia;",
			 [
				":id_producto" => $id_producto,
				":id_instancia" => $INSTANCIA
			]
		)->fetchAll();
		if(count($data)>0){
			foreach ($data as $key => $value) {
				$database->insert("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $id_producto,
					"ID_CARACTERISTICA" => $data[$key]["ID"]
				]);	
			}			
		}
		$response = $get_car_val_de_producto_alt->execute();
		print_r(json_encode($response));
	}, $entidad."get_car_val_de_producto_alt");

	
  // ======================= GET GRAFICAS =========================
  $router->map( 'GET', "$entidad/ordenesventas/", function(){
	global $database, $INSTANCIA;

	$fecha_ini_prod = $_REQUEST["fecha_ini_prod"]." 00:00:00";
	$fecha_fin_prod = $_REQUEST["fecha_fin_prod"]." 23:59:59";
	$fecha_ini_orden = $_REQUEST["fecha_ini_orden"]." 00:00:00";
	$fecha_fin_orden = $_REQUEST["fecha_fin_orden"]." 23:59:59";
	$response = [];

	//productos vendidos
	$productos_rango = $database->select("TBL_ECOMMERCE_ORDENES", "PRODUCTOS", ["ID_INSTANCIA" => $INSTANCIA, "FECHA_CREACION[<>]" => [$fecha_ini_prod, $fecha_fin_prod]]);
	//$response["last"] = $database->last();
	
	$a_productos = [];
	foreach($productos_rango as $productos_json){
		$productos = json_decode($productos_json, true);
		foreach($productos as $producto) {
			if(empty($a_productos[$producto["ID"]])){
				$a_productos[$producto["ID"]] = $producto;
				$a_productos[$producto["ID"]]["CANTIDAD"] = intval($producto["CANTIDAD"]);
			} else {
				$a_productos[$producto["ID"]]["CANTIDAD"] += intval($producto["CANTIDAD"]);
			}
		}
	}
	$a_productos = array_values($a_productos);
	$response["PRODUCTOS"] = $a_productos;
	//$response["PRODUCTOS"] = $productos_rango;

	//ordenes
	$response["TOTAL_ORDENES"] = $database->count("TBL_ECOMMERCE_ORDENES", ["ID_INSTANCIA" => $INSTANCIA, "FECHA_CREACION[<>]" => [$fecha_ini_orden, $fecha_fin_orden]]); 
	$response["TOTAL_PAGADAS"] = $database->count("TBL_ECOMMERCE_ORDENES", ["ID_INSTANCIA" => $INSTANCIA, "FECHA_CREACION[<>]" => [$fecha_ini_orden, $fecha_fin_orden], "STATUS" => "pagada"]);
	$response["ORDENES_MESES"] = $database->select("TBL_ECOMMERCE_ORDENES", ["FECHA" => Medoo\Medoo::raw("CONCAT(YEAR(FECHA_CREACION),'-',LPAD(MONTH(FECHA_CREACION),2,'0'),'-01')"), "ORDENES" => Medoo\Medoo::raw("COUNT(<ID>)")], Medoo\Medoo::raw("WHERE ID_INSTANCIA = :instancia AND FECHA_CREACION BETWEEN :ini AND :fin GROUP BY YEAR(FECHA_CREACION), MONTH(FECHA_CREACION)", [ ":instancia" => $INSTANCIA, ":ini" => $fecha_ini_orden, ":fin" => $fecha_fin_orden ])); 
	//$response["last"] = $database->last();

	print_r(json_encode($response));

}, $entidad."get_ordenes" );


// ================== Reporte Ventas ========================
$get_ecommerce_reporte = new GetDBOperation("TBL_ECOMMERCE_ORDENES");
$get_ecommerce_reporte -> columns = [

"TBL_ECOMMERCE_ORDENES.ID",
"ID_INSTANCIA",
"PAGO_CON",
"STATUS",
"PRODUCTOS",
"COSTO_ENVIO",
"COSTOS_EXTRA",
"FECHA_CREACION",
"NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDOS>)")
]; 
$get_ecommerce_reporte->where = ["ID_INSTANCIA" => $INSTANCIA, "TBL_ECOMMERCE_ORDENES.FECHA_CREACION[<>]" => [date("Y-m-d", strtotime('today - 30 days')) . ' 00:00:00', date("Y-m-d") . ' 23:59:59'], "ORDER" => ["FECHA_CREACION" => "DESC"]];

/*$get_ecommerce_reporte->join = [
	"[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
	"[>]TBL_POS_FACTURA" => ["ID" => "ID_VENTA"]
];*/

$router->map( 'GET', "$entidad/ecommerce_reporte/", function(){
	global $get_ecommerce_reporte, $database, $INSTANCIA;
	$response = $get_ecommerce_reporte->execute();
	//var_dump($database -> last());
	/* $response['last']= $database -> last(); */
	if($response["response"] === "success"){
		$total_ventas = 0;
		foreach($response["data"] as $orden){
			$productos = json_decode($orden["PRODUCTOS"], true);
			foreach($productos as $producto){
				$total_ventas += floatval($producto["PRECIO"]) * intval($producto["CANTIDAD"]);
			}
		}
		$response["total_ventas"] = $total_ventas;
	}

	print_r(json_encode($response));
}, $entidad."get_ecommerce_reporte");


// ======= filtros ecommerce ==========

$router->map( 'GET', "$entidad/ecommerce_reporte/filtros/", function(){
	global $database, $INSTANCIA;
	$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
	
	$total_ventas = 0;

	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	//$tipo_pago = $_REQUEST["tipo_pago"];
	//$usuario= $_REQUEST["usuario"];
	//$categoria= $_REQUEST["cat"];
	//$tipo_servicio_entrega= $_REQUEST["tipo_servicio_entrega"];
	//$tipo_tarjeta= $_REQUEST["tipo_tarjeta"];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["TBL_ECOMMERCE_ORDENES.FECHA_CREACION" => "DESC"]];

	if($fecha_inicial != "" && $fecha_final != "") {
		$where_fecha = ["TBL_ECOMMERCE_ORDENES.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}


	$ventas = $database->select("TBL_ECOMMERCE_ORDENES",
	[
		"TBL_ECOMMERCE_ORDENES.ID",
		"ID_INSTANCIA",
		"PAGO_CON",
		"STATUS",
		"PRODUCTOS",
		"COSTO_ENVIO",
		"COSTOS_EXTRA",
		"FECHA_CREACION",
		"NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDOS>)")
	], $where);

	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();  
	}

	$total_ventas = 0;
	foreach($ventas as $orden){
		$productos = json_decode($orden["PRODUCTOS"], true);
		foreach($productos as $producto){
			$total_ventas += floatval($producto["PRECIO"]) * intval($producto["CANTIDAD"]);
		}
	}
	$response["total_ventas"] = $total_ventas;


	$response["data"] = $ventas;
	print_r(json_encode($response));

}, $entidad."get_ecommerce_reporte_filtro");


// ================ GET ALL USUARIOS ================= 
$get_ecommerce_usuarios = new GetDBOperation("TBL_ECOMMERCE_USUARIOS");
$get_ecommerce_usuarios->columns = ["ID", "NOMBRE", "APELLIDO", "EMAIL", "TELEFONO"];
$router->map( 'GET', "$entidad/usuarios/", function(){
	global $get_ecommerce_usuarios;
	$response = $get_ecommerce_usuarios->execute();
	print_r(json_encode($response));
}, $entidad."get_ecommerce_usuarios");

// ================ GET SINGLE USUARIO ================= 
$get_ecommerce_usuario = new GetDBOperation("TBL_ECOMMERCE_USUARIOS");
$get_ecommerce_usuario->columns = ["ID", "NOMBRE", "APELLIDO", "EMAIL", "TELEFONO", "FECHA_NACIMIENTO"];
  $get_ecommerce_usuario->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/get/usuario/", function(){
	global $get_ecommerce_usuario;
	$response = $get_ecommerce_usuario->execute();
	print_r(json_encode($response));
}, $entidad."get_ecommerce_usuario");

// ================ GET ORDENES BY EMAIL ================= 
$get_ecommerce_orden = new GetDBOperation("TBL_ECOMMERCE_ORDENES");
$get_ecommerce_orden->columns = ["ID", "PAGO_CON", "MUNICIPIO", "FECHA_CREACION", "PRODUCTOS"];
$get_ecommerce_orden->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST];
$router->map( 'GET', "$entidad/orden/mail/", function(){
	global $get_ecommerce_orden;
	$response = $get_ecommerce_orden->execute();
	print_r(json_encode($response));
}, $entidad."get_ecommerce_orden");

// ================ GET PAQUETERIAS ================= 
$get_ecommerce_paqueterias = new GetDBOperation("TBL_ECOMMERCE_PAQUETERIAS");
$get_ecommerce_paqueterias->columns = ["ID", "PAQUETERIA"];
$get_ecommerce_paqueterias->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/all-paqueterias/", function(){
	global $get_ecommerce_paqueterias;
	$response = $get_ecommerce_paqueterias->execute();
	print_r(json_encode($response));
}, $entidad."get_ecommerce_paqueterias");

// ================ GET AGREGAR IMAGENES AL REPOSITORIO DESDE METABOOKS ================= 
$router->map( 'GET', "$entidad/guardar_imagenes/", function(){
	global $global_repopath;
	$output_dir = $global_repopath."/public";
	$url = $_REQUEST["url"];
	$nombre_file = $_REQUEST["nombre_file"];
	$fileName = $nombre_file.".png";
	$ch = curl_init($url);
	$fp = fopen($output_dir."/".$fileName, "wb");
	curl_setopt($ch, CURLOPT_FILE, $fp);
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_exec($ch);
	curl_close($ch);
	fclose($fp);
	$response["filename"] = $fileName;
	print_r(json_encode($response));
}, $entidad."get_guardar_imagenes");

// ================  PUT AGREGAR VENTA A REMISIONES ================= 
$router->map( 'PUT', "$entidad/agregar_venta_remision/", function(){
	global $database, $INSTANCIA;
	$json = file_get_contents('php://input');
	$productos = json_decode($json, true);
	foreach ($productos as $key => $producto) {
		$ecomeerce_producto[$key] = $database->select("TBL_ECOMMERCE_PRODUCTOS", ["NOMBRE","SKU"], ["ID" => $producto["ID"]]);
		foreach ($ecomeerce_producto[$key] as $key2 => $value) {
			$producto_inv[$key] = $database->select("TBL_INVENTARIO_PRODUCTOS", ["ID"], ["SKU" => $value["SKU"],"NOMBRE" => $value["NOMBRE"],"ACTIVO" => 1]);
		}
	}
	foreach ($producto_inv as $key => $value) {
		var_dump($value[0]["ID"]);
		var_dump($productos[$key]["CANTIDAD"]);
		$id_producto = $value[0]["ID"];
		//var_dump("ID_PRODUC: ".$value->ID_PRODUCTO." Cant: ".$value->CANTIDAD_EN_CARRITO);
			$vendidos= $productos[$key]["CANTIDAD"];
			$remisiones["activas"] = $database->select("TBL_CUSTOM_ELDESASTRE_REMISIONES",["[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]],["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID","TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CANTIDAD_RECIBIDA","TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TOTAL_VENDIDOS","TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO","TBL_CUSTOM_ELDESASTRE_REMISIONES.FECHA_CREACION"],["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO"=> $id_producto,"TBL_CUSTOM_ELDESASTRE_REMISIONES.ACTIVO"=> 1, "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO"=> 1,"ORDER" => [ "FECHA_CREACION" => "ASC", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => "ASC" ]]);
			if ($remisiones["activas"]) {
				$response["success"] = "success";
				$response["message"] = "Remisiones activas encontrad@s";
				foreach ($remisiones["activas"] as $key => $value) {
					if ( $value["CANTIDAD_RECIBIDA"] >= 0) {
						$restantes[$key] = $value["CANTIDAD_RECIBIDA"] - $value["TOTAL_VENDIDOS"];
						if($vendidos >  0){
							$vendidos= $vendidos - $restantes[$key];
							if ($vendidos < 0) {
								$prueba[$key] =$value["CANTIDAD_RECIBIDA"] + $vendidos;
								$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",["TOTAL_VENDIDOS"=>$prueba[$key]],["ID"=>$value["ID"]]);
								//var_dump($prueba[$key]." ID ".$value["ID"]);
							}else{
								$prueba[$key] = $value["CANTIDAD_RECIBIDA"];
								$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",["TOTAL_VENDIDOS"=>$prueba[$key]],["ID"=>$value["ID"]]);
								//var_dump($prueba[$key]." ID ".$value["ID"]);
							}
							//var_dump($vendidos);
							
						}
					}
				}
			}else{
				$response["error"] = "error";
				$response["message"] = "No se encontraron remisiones activas para".$ecomeerce_producto[$key][0]["NOMBRE"];
			}
	}
		
	

	
	print_r(json_encode($response));
}, $entidad."put_agregar_venta_remision");

// ================ GET ID INSTANCIA ================= 
$router->map( 'GET', "$entidad/id_instancia/", function(){
	global $INSTANCIA;
	$response["response"] = "success";
	$response["data"] = $INSTANCIA;
	print_r(json_encode($response));
}, $entidad."get_id_instancia");

// ================ CHECK IF BTB ECOMMERCE =================

$check_btb_key = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');
$check_btb_key->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE'];

$router->map( 'GET', "$entidad/check_btb/", function(){
	global $database, $INSTANCIA, $check_btb_key;

	$check_btb_key->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'ENABLE_B2B'];

	$response = $check_btb_key->execute();
	print_r(json_encode($response));

}, $entidad."_check_btb");

?>