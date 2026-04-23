<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/ecommerce";



// ================ GET CUPON BY ID ================= 

	$get_cupon = new GetByDBOperation("TBL_ECOMMERCE_CUPONES");
	$get_cupon->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR_USO"];
	$get_cupon->where = ["CUPON"=>$_REQUEST["cupon"], "ACTIVO"=>1, "ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/cupon/", function(){
		global $get_cupon, $database, $INSTANCIA;

		if($database->has("TBL_ECOMMERCE_CUPONES", ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "LIMITE[<=]CONTADOR"])) {
			$response = ["response" => "warning", "message" => "Este cupón ya no puede ser aplicado debido a que ya llegó a su límite"];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_ECOMMERCE_CUPONES", ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 0, "ID_INSTANCIA" => $INSTANCIA])) {
			$response = ["response" => "warning", "message" => "Este cupón caducó y no puede ser aplicado"];
			print_r(json_encode($response));
			die();
		}
		$response = $get_cupon->execute();
	
		print_r(json_encode($response));
	}, $entidad."_get_cupon");


// ================ UPDATE STATUS ORDEN ================= 

	$router->map( 'PUT', "$entidad/orden/status/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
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


		// Actualizar el status en la tabla de ordenes
		$database->update("TBL_ECOMMERCE_ORDENES", 
			[
				"STATUS"=>$orden->STATUS,
				"NOTAS_STATUS"=>$orden->NOTAS_STATUS
			],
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


		$response = ["response"=>"success", "message"=>"Se ha cambia el status a la orden de compra"];
		// print($database->last());
		print_r(json_encode($response));


	}, $entidad."_update_status_orden");


// ================ GET ORDEN BY ID ================= 

	$get_orden_de_compra = new GetByDBOperation("TBL_ECOMMERCE_ORDENES");
	$get_orden_de_compra->columns = ["ID", "NOMBRE", "APELLIDOS", "EMAIL", "TELEFONO", "PAIS", "ESTADO", "MUNICIPIO", "CALLE", "NUM_EXTERIOR", "NUM_INTERIOR", "CODIGO_POSTAL", "NOTAS_CLIENTE", "PRODUCTOS", "CUPON", "COSTOS_EXTRA", "PAGO_CON", "FECHA_CREACION","NOTIFICACION","COSTO_ENVIO","DATOS_FACTURACION"];
	$get_orden_de_compra->where = ["ID"=>$_REQUEST["orden"], "STATUS"=>["creada", "pago rechazado","pagada","pendientepago", "revision"]];
	$router->map( 'GET', "$entidad/orden/", function(){
		global $get_orden_de_compra, $INSTANCIA, $database;

		$response = $get_orden_de_compra->execute();
		$orden_de_compra = $response["data"];
		$productos_en_orden = json_decode($orden_de_compra["PRODUCTOS"], true);
		$cupon_aplicado = json_decode($orden_de_compra["CUPON"], true);
		$costos_extra = json_decode($orden_de_compra["COSTOS_EXTRA"], true);
		$costos_envio = json_decode($orden_de_compra["COSTO_ENVIO"], true);
		
		$subtotal = 0;
		$total = 0;
		for ($i=0; $i<count($productos_en_orden); $i++) {
		    $subtotal += $productos_en_orden[$i]["CANTIDAD"] * (double)filter_var($productos_en_orden[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
		}

		$descuento = 0;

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

			$costo_total += intval($costo["VALUE"]);
		}

		// Cálculo de descuento por cupón aplicado
		if ( !is_null($cupon_aplicado) ) {
		    if ($cupon_aplicado["TIPO"] == "cantidad") {
		        $descuento = $cupon_aplicado["VALOR"];
		    }
		    else if ($cupon_aplicado["TIPO"] == "porcentaje"){
		        $descuento = $subtotal * ($cupon_aplicado["VALOR"] / 100);
		    }
			if($descuento > $subtotal) $descuento = $subtotal;
			$subtotal -= $descuento;
		}
		$total += $subtotal;

		//Aplicar costos de envío
		if($costos_envio){
			$total += $costos_envio["COSTO_ENVIO"];
		}

		//Aplicar costos extra
		$total += $costo_total;


		$response["data"]["COSTOS_EXTRA"] = $nuevo_costos_extra;
		$response["data"]["SUBTOTAL"] = $subtotal;
		$response["data"]["DESCUENTO"] = $descuento;
		$response["data"]["TOTAL"] = $total;
		print_r(json_encode($response));
	}, $entidad."_get_orden_de_compra");



// ================ INSERT ORDEN ================= 

	$router->map( 'POST', "$entidad/ordenar/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
		$orden 	= 	json_decode($json);
		$carrito = json_decode($orden->PRODUCTOS, 1);
		$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];

		// ---- Validaciones
			if ($orden->NOMBRE == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un nombre para poder procesar su orden de compra";
				/* 	$response["data"] = json_decode($orden->COSTOS_ENVIO); */
				print_r(json_encode($response));
				die();
			}
			if ($orden->APELLIDOS == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes tus apellidos para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->EMAIL == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un email para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->TELEFONO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un teléfono para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->PAIS == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes tu país para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->ESTADO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes el estado en el que vives para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->MUNICIPIO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un municipio para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->CALLE == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes una calle para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->NUM_EXTERIOR == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un no. exterior para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->CODIGO_POSTAL == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un códio postal para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->PRODUCTOS == "") {
				$response["response"] = "error";
				$response["message"] = "El carrito no puede estar vacío para procesar una orden de compra";
				print_r(json_encode($response));
				die();
			}
			if (is_null($carrito)) {
				$response["response"] = "error";
				$response["message"] = "Hay un error al intentar procesar el carrito de compras";
				print_r(json_encode($response));
				die();
			}
			
			if ($orden->PAGO_CON == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que selecciones un método de pago para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}


		$cupon = NULL;
		if ( !is_null($orden->CUPON) ) {
			$cupon = $database->get("TBL_ECOMMERCE_CUPONES", 
				["CUPON", "TIPO", "VALOR"], 
				["ID_INSTANCIA" => $INSTANCIA, "CUPON"=>$orden->CUPON->CUPON]
			);
			// Incrementa contador de instancia en +1
			$database->update("TBL_ECOMMERCE_CUPONES", ["CONTADOR_USO[+]"=>1], 
				["CUPON"=>$orden->CUPON->CUPON, "ID_INSTANCIA" => $INSTANCIA]);
			$cupon = json_encode($cupon);
		}

		// obtener datos de cada producto NOMBRE, PRECIO, EXISTENCIAS
		$productos = $database->select("TBL_ECOMMERCE_PRODUCTOS", ["ID", "NOMBRE", "IMAGEN", "PRECIO", "EXISTENCIAS"], ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1, "ID" => array_keys($carrito)]);

		// validar que se tengan los productos solicitados en existencia
		for ($i=0; $i < count($productos); $i++) {

			$productos[$i]["CANTIDAD"] = $carrito[$productos[$i]["ID"]];
			if ($productos[$i]["CANTIDAD"] > $productos[$i]["EXISTENCIAS"]) {
				$response["response"] = "error";
				$response["message"] = "El producto <strong>" . $productos[$i]["NOMBRE"] . "</strong> no tiene en existencia la cantidad solicitada";
				print_r(json_encode($response));
				die();
			}
			else{
				unset($productos[$i]["EXISTENCIAS"]);
				$productos[$i]["PRECIO"] = str_replace(',','',$productos[$i]["PRECIO"]);
			}
		}
		$productos_json = json_encode($productos);

		// insertar orden de compra
		$database->insert("TBL_ECOMMERCE_ORDENES", 
			[
				"NOMBRE"=>$orden->NOMBRE,
				"APELLIDOS"=>$orden->APELLIDOS,
				"EMAIL"=>$orden->EMAIL,
				"TELEFONO"=>$orden->TELEFONO,
				"PAIS"=>$orden->PAIS,
				"ESTADO"=>$orden->ESTADO,
				"MUNICIPIO"=>$orden->MUNICIPIO,
				"CALLE"=>$orden->CALLE,
				"NUM_EXTERIOR"=>$orden->NUM_EXTERIOR,
				"NUM_INTERIOR"=>$orden->NUM_INTERIOR,
				"CODIGO_POSTAL"=>$orden->CODIGO_POSTAL,
				"NOTAS_CLIENTE"=>$orden->NOTAS_CLIENTE,
				"PRODUCTOS"=>$productos_json,
				"CUPON"=>$cupon,
				"COSTOS_EXTRA"=>$orden->COSTOS_EXTRA,
				"COSTO_ENVIO" => $orden->COSTOS_ENVIO,
				"RECOGER_TIENDA" => $orden->RECOGER_TIENDA,
				"PAGO_CON"=>$orden->PAGO_CON,
				"NOTIFICACION" => md5( date("YmdHmi") . $orden->ID . "-" . $orden->ID_INSTANCIA ),
				"ID_INSTANCIA"=>$INSTANCIA
			]
		);
		$response["last"] = $database->last();
		$response["id"] = $database->id();

		// decrementar existencias de productos en la orden de compra
		if ($INSTANCIA != 15){// Se omite si la instancia es El Desastre
		for ($i=0; $i < count($productos); $i++) {
			$r_update = $database->update("TBL_ECOMMERCE_PRODUCTOS", 
				["EXISTENCIAS[-]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID"]]);
		}
		}

		print_r(json_encode($response));

	}, $entidad."_insert_orden_de_compra");

// ================ INSERT ORDEN VARIANTES ================= 

	$router->map( 'POST', "$entidad/ordenar_variantes/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
		$orden 	= 	json_decode($json);
		$carrito = json_decode($orden->PRODUCTOS, 1);
		$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];

		// ---- Validaciones
			if ($orden->NOMBRE == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un nombre para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->APELLIDOS == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes tus apellidos para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->EMAIL == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un email para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->TELEFONO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario  que nos dejes un teléfono para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->PAIS == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes tu país para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->ESTADO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes el estado en el que vives para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->MUNICIPIO == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un municipio para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->CALLE == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes una calle para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->NUM_EXTERIOR == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un no. exterior para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->CODIGO_POSTAL == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que nos dejes un códio postal para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}
			if ($orden->PRODUCTOS == "") {
				$response["response"] = "error";
				$response["message"] = "El carrito no puede estar vacío para procesar una orden de compra";
				print_r(json_encode($response));
				die();
			}
			if (is_null($carrito)) {
				$response["response"] = "error";
				$response["message"] = "Hay un error al intentar procesar el carrito de compras";
				print_r(json_encode($response));
				die();
			}
			
			if ($orden->PAGO_CON == "") {
				$response["response"] = "error";
				$response["message"] = "Es necesario que selecciones un método de pago para poder procesar su orden de compra";
				print_r(json_encode($response));
				die();
			}


		$cupon = NULL;
		if ( isset($orden->CUPON) ) {
			$cupon = $database->get("TBL_ECOMMERCE_CUPONES", 
				["CUPON", "TIPO", "VALOR"], 
				["ID_INSTANCIA" => $INSTANCIA, "CUPON"=>$orden->CUPON]
			);
			// Incrementa contador de instancia en +1
			$database->update("TBL_ECOMMERCE_CUPONES", ["CONTADOR_USO[+]"=>1], 
				["CUPON"=>$orden->CUPON, "ID_INSTANCIA" => $INSTANCIA]);
			$cupon = json_encode($cupon);
		}

		// obtener datos de cada producto NOMBRE, PRECIO, EXISTENCIAS
		$productos = $database->select("TBL_ECOMMERCE_VARIANTES", ["ID", "ID_PRODUCTO", "NOMBRE_VARIANTE", "PRECIO", "EXISTENCIAS"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => array_keys($carrito)]);

		// validar que se tengan los productos solicitados en existencia
		for ($i=0; $i < count($productos); $i++) {

			$productos[$i]["CANTIDAD"] = $carrito[$productos[$i]["ID"]];
			if ($productos[$i]["CANTIDAD"] > $productos[$i]["EXISTENCIAS"]) {
				$response["response"] = "error";
				$response["message"] = "El producto <strong>" . $productos[$i]["NOMBRE_VARIANTE"] . "</strong> no tiene en existencia la cantidad solicitada";
				print_r(json_encode($response));
				die();
			}
			else{
				unset($productos[$i]["EXISTENCIAS"]);
			}
		}
		$productos_json = json_encode($productos);

		// insertar orden de compra
		$database->insert("TBL_ECOMMERCE_ORDENES", 
			[
				"NOMBRE"=>$orden->NOMBRE,
				"APELLIDOS"=>$orden->APELLIDOS,
				"EMAIL"=>$orden->EMAIL,
				"TELEFONO"=>$orden->TELEFONO,
				"PAIS"=>$orden->PAIS,
				"ESTADO"=>$orden->ESTADO,
				"MUNICIPIO"=>$orden->MUNICIPIO,
				"CALLE"=>$orden->CALLE,
				"NUM_EXTERIOR"=>$orden->NUM_EXTERIOR,
				"NUM_INTERIOR"=>$orden->NUM_INTERIOR,
				"CODIGO_POSTAL"=>$orden->CODIGO_POSTAL,
				"NOTAS_CLIENTE"=>$orden->NOTAS_CLIENTE,
				"PRODUCTOS"=>$productos_json,
				"CUPON"=>$cupon,
				"COSTOS_EXTRA"=>$orden->COSTOS_EXTRA,
				"PAGO_CON"=>$orden->PAGO_CON,
				"ID_INSTANCIA"=>$INSTANCIA
			]
		);
		$response["id"] = $database->id();

		// decrementar existencias de productos en la orden de compra
		for ($i=0; $i < count($productos); $i++) {
			$r_update = $database->update("TBL_ECOMMERCE_PRODUCTOS", 
				["EXISTENCIAS[-]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID_PRODUCTO"]]);
			$r_update2 = $database->update("TBL_ECOMMERCE_VARIANTES", 
				["EXISTENCIAS[-]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID"]]);
		}

		print_r(json_encode($response));

	}, $entidad."_insert_orden_de_compra_variantes");

// ================ GET SINGLE PRODUCTO BY PERMALINK OR ID ================= 

	$get_ecomm_producto = new GetByDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_ecomm_producto->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PRECIO_FLOAT", "DESCUENTO", "PERMALINK", "DESCRIPCION", "CATEGORIA", "ETIQUETAS", "SKU", "ACTIVO", "FECHA_CREACION", "URL_IMAGEN_META", "MONEDA"];
	$get_ecomm_producto->where = ["ID_INSTANCIA"=>$INSTANCIA, "ACTIVO"=>1];
	if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
		$get_ecomm_producto->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	}
	else { // Si no es "int" buscamos por permalink
		$get_ecomm_producto->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	}
	$router->map( 'GET', "$entidad/producto/", function(){
		global $get_ecomm_producto;
		$response = $get_ecomm_producto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_producto");



// ================ GET CARRITO BY IDs ================= 

	$get_ecomm_carrito = new GetDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_ecomm_carrito->columns = ["ID", "NOMBRE", "PERMALINK", "IMAGEN", "PRECIO", "EXISTENCIAS", "PRECIO_FLOAT", "DESCUENTO",  "CATEGORIA", "ETIQUETAS", "SKU", "ACTIVO"];
	$router->map( 'POST', "$entidad/carrito/", function(){
		global $get_ecomm_carrito, $INSTANCIA;
		$json 		= 	file_get_contents("php://input"); 
		$array_productos 	= 	json_decode($json);

		$get_ecomm_carrito->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1,"ID" => $array_productos];

		$response = $get_ecomm_carrito->execute();
		
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_carrito");

// ================ GET CARRITO BY IDs VARIANTES================= 

	$get_ecomm_carrito_variantes = new GetDBOperation("TBL_ECOMMERCE_VARIANTES");
	$get_ecomm_carrito_variantes->columns = ["TBL_ECOMMERCE_VARIANTES.ID", "NOMBRE_VARIANTE", "ID_PRODUCTO", "TBL_ECOMMERCE_VARIANTES.PRECIO", "TBL_ECOMMERCE_VARIANTES.SKU", "TBL_ECOMMERCE_VARIANTES.EXISTENCIAS", "TBL_ECOMMERCE_VARIANTES.CODIGO", "IMAGEN"];
	$router->map( 'POST', "$entidad/carrito_variantes/", function(){
		global $get_ecomm_carrito_variantes, $INSTANCIA;
		$json 		= 	file_get_contents("php://input"); 
		$array_productos 	= 	json_decode($json);

		$get_ecomm_carrito_variantes->where = ["TBL_ECOMMERCE_VARIANTES.ID_INSTANCIA" => $INSTANCIA, "TBL_ECOMMERCE_VARIANTES.ID" => $array_productos];
		$get_ecomm_carrito_variantes->join = ["[><]TBL_ECOMMERCE_PRODUCTOS" => ["ID_PRODUCTO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];

		$response = $get_ecomm_carrito_variantes->execute();
		
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_carrito_variantes");

// ================ GET CATEGORIAS ================= 

	$get_ecomm_categorias = new GetDBOperation("TBL_ECOMMERCE_CATEGORIAS");
	$get_ecomm_categorias->columns = ["ID", "CATEGORIA"];
	$get_ecomm_categorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER"=>["CATEGORIA"=>"ASC"]];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_ecomm_categorias;
		
		$response = $get_ecomm_categorias->execute();
		
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_categorias");

// ================ GET VARIANTES DE PRODUCTO ================= 
	$get_variantes_producto = new GetDBOperation("TBL_ECOMMERCE_VARIANTES");
	$get_variantes_producto->columns = ["ID", "ID_PRODUCTO", "PRECIO", "EXISTENCIAS", "NOMBRE_VARIANTE", "SKU", "CODIGO"];
	$get_variantes_producto->where = ["ID_INSTANCIA"=>$INSTANCIA, "ID_PRODUCTO"=>$_REQUEST["id"]];
	$router->map( 'GET', "$entidad/variantes_producto/", function(){
		global $get_variantes_producto;
		$response = $get_variantes_producto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_variantes_producto");



// ================ GET MAX-MIN PRECIO ================= 

	$router->map( 'GET', "$entidad/precio-max-min/", function(){
		global $database, $INSTANCIA;

		$response = [];
		$data = [];

		$data["MAX"] = $database->max("TBL_ECOMMERCE_PRODUCTOS", "PRECIO_FLOAT", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
		$data["MIN"] = $database->min("TBL_ECOMMERCE_PRODUCTOS", "PRECIO_FLOAT", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);

		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_precio_max_min");




// ================ GET ALL FOTOS DE PRODUCTO ================= 
	$get_fotos_de_producto = new GetDBOperation("TBL_ECOMMERCE_PRODUCTO_IMAGENES");
	$get_fotos_de_producto->columns = ["ID", "IMAGEN"];
	$get_fotos_de_producto->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/producto/fotos/", function(){
		global $get_fotos_de_producto;
		$response = $get_fotos_de_producto->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_de_producto");



// ================ GET ALL CAR-VAL DE PRODUCTO ================= 
	$get_car_val_de_producto = new GetDBOperation("TBL_ECOMMERCE_PRODUCTO_CAR_VAL");
	$get_car_val_de_producto->columns = ["KEY", "VALOR"];
	$get_car_val_de_producto->where = ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"]];
	$get_car_val_de_producto->join = ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$router->map( 'GET', "$entidad/producto/car-val/", function(){
		global $get_car_val_de_producto;

		$response = $get_car_val_de_producto->execute();
		for ($i=0; $i < count($response[data]) ; $i++) { 
			$new_data[$response[data][$i][KEY]] = $response[data][$i];
		}
		$response[data] = $new_data;
		print_r(json_encode($response));
	}, $entidad."get_car_val_de_producto");



// ================ GET ALL SIMILAES DE PRODUCTO ================= 
	$get_similares_de_producto = new GetDBOperation("TBL_ECOMMERCE_PRODUCTOS");
	$get_similares_de_producto->columns = ["ID","PERMALINK"];
	$get_similares_de_producto->where = [
		"PRECIO_FLOAT[<>]" => [floatval($_REQUEST["precio"]) * 0.8, floatval($_REQUEST["precio"]) * 1.2],
		"CATEGORIA" => $_REQUEST["categoria"],
		"ID[!]" => $_REQUEST["producto"],
		"LIMIT" => 3, 
		"ID_INSTANCIA" => $INSTANCIA,
		"ACTIVO" => "1"];
	$router->map( 'GET', "$entidad/producto/similares/", function(){
		global $get_similares_de_producto;
		$response = $get_similares_de_producto->execute();
		print_r(json_encode($response));
	}, $entidad."get_similares_de_producto");



// ================ SEARCH PRODUCTOS ================= 

$router->map( 'GET', "$entidad/buscar/", function(){
		global $database, $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$categoria = $_REQUEST["c"];
		$precio_menor = $_REQUEST["p1"];
		$precio_mayor = $_REQUEST["p2"];
		$response = [];
		$data = [];

		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];
		$where_categoria = [];
		$where_precios_between = [];

		if ($categoria != "") {
			$where_categoria = ["CATEGORIA" => $categoria];
		}
		if ($precio_menor != "" && $precio_mayor != "") {
			$where_precios_between = ["PRECIO_FLOAT[<>]" => [$precio_menor, $precio_mayor]];
		}
		$where = array_merge($where, $where_categoria);
		$where = array_merge($where, $where_precios_between);
		if ($busqueda == "") {
			$where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		else{
			$where_match =
				[
					'OR' => [
						"NOMBRE[~]" => $busqueda,
						"DESCRIPCION[~]" => $busqueda,
						"ETIQUETAS[~]" => $busqueda,
						"CATEGORIA[~]" => $busqueda,
					]
				];
			$where = array_merge($where, $where_match);
			// $where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
			// print($database->last());
		}
		// print( $database->last());
		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));
	}, $entidad."_buscar_productos");

// ================ SEARCH PRODUCTOS ================= 

$router->map( 'GET', "$entidad/buscar/marinos/", function(){
		global $database, $INSTANCIA;
		$categoria = $_REQUEST["c"];
		$busqueda = $_REQUEST["b"];
		$precio_menor = $_REQUEST["p1"];
		$precio_mayor = $_REQUEST["p2"];
		
		$response = [];
		$data = [];

		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "EXISTENCIAS[>]" => 0, "ORDER" => ["FECHA_ACTUALIZACION"=>"DESC"]];
		$where_precios_between = [];
		if($busqueda != ""){
			$where_match =
				[
					'OR' => [
						"NOMBRE[~]" => $busqueda,
						"DESCRIPCION[~]" => $busqueda,
						"ETIQUETAS[~]" => $busqueda,
						"CATEGORIA[~]" => $busqueda,
					]
				];
			$where = array_merge($where, $where_match);
		}
		if ($categoria == "1") {
			$where_match =
				[
					'OR' => [
						"CATEGORIA[~]" => ["Anclas y porta anclas","BOYAS Y DEFENSAS","Cabos o cuerdas","Cadenas y grilletes","Cornamusas"],
					]
				];
			$where = array_merge($where, $where_match);
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}else if($categoria == "2"){
			$where_match =
				[
					'OR' => [
						"CATEGORIA[~]" => ["ACTIVIDAD RECREATIVA","Banderas","Bisagras","Bombas de achique","Cables","Chalecos salvavidas","Corneta de aire","Ganchos y mosquetes","Generadores y plantas de luz","Metales de sacrificio","Poleas","Refacciones de motor"],
					]
				];
			$where = array_merge($where, $where_match);
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);

		}
		else if($categoria == "3"){
			$where_match =
				[
					'OR' => [
						"CATEGORIA" => ["REMOVEDOR DE OXIDOS", "TRAPOS","Cepillos","Ceras","Fibras","JABONES","Removedor de óxidos","ARTICULOS DE LIMPIEZA"],
					]
				];
			$where = array_merge($where, $where_match);
			
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		else if($categoria == "4"){
			$where_match =
				[
					'OR' => [
						"CATEGORIA" => ["Baterías","Cables","Porta fusibles","Selector baterías","Switches","Terminales eléctricos"],
					]
				];
			$where = array_merge($where, $where_match);
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		else if($categoria == "5"){
				$where_match =
				[
					'OR' => [
						"CATEGORIA" => ["Anzuelos","Cañas","Carretes","Estuche de pesca","Fish finders","Líneas de pesca y líderes","Porta cañas","Señuelos"],
					]
				];
			$where = array_merge($where, $where_match);
			
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		else if($categoria != null || $categoria != ""){
			$where_match =
				[
					'OR' => [
						"CATEGORIA[~]" => $categoria,
					]
				];
			$where = array_merge($where, $where_match);
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		else if ($categoria == "") {
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", "*", $where);
		}
		// print( $database->last());
		//$response["last"]= $database->last();
		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));
	}, $entidad."_buscar_marinos");


// ================ GET ALL PROPIEDADES DADA UNA COORDENADA ================= 
	$router->map( 'POST', "$entidad/busqueda/coordenadas/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $lat, $lng, $filtros;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json);

		$lat = 	$objeto->lat;
		$lng = 	$objeto->lng;
		$filtros = 	$objeto->filtros;

		$data = $database->action(function($database) {
			global $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $lat, $lng, $filtros;

			if (count($filtros) == 0) {
				$productos_to_insert = $database->select("TBL_ECOMMERCE_PRODUCTOS", ["ID(ID_PRODUCTO)"], ["ID_INSTANCIA"=>$INSTANCIA, "ACTIVO"=>1]);
			}
			else{
				$where = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA"=>$INSTANCIA, "ACTIVO"=>1];
				for ($i=0; $i < count($filtros) ; $i++) { 
					if ($filtros[$i]->tipo == "general") {
						if ($filtros[$i]->condicion == "equal") {
							$where["TBL_ECOMMERCE_PRODUCTOS.".$filtros[$i]->llave] = $filtros[$i]->valor;
						}
						else if ($filtros[$i]->condicion == "between") {
							$where["TBL_ECOMMERCE_PRODUCTOS.".$filtros[$i]->llave."[<>]"] = $filtros[$i]->valor;	
						}
					}
					else if ($filtros[$i]->tipo == "especifica") {
						if ($filtros[$i]->condicion == "equal") {
							$where["TBL_ECOMMERCE_CARACTERISTICAS.KEY"] = $filtros[$i]->llave;
							$where["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.VALOR"] = $filtros[$i]->valor;
						}
						else if ($filtros[$i]->condicion == "between") {
							$where["TBL_ECOMMERCE_CARACTERISTICAS.KEY"] = $filtros[$i]->llave;
							$where["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.VALOR[<>]"] = $filtros[$i]->valor;
						}
					}
				}
				$productos_to_insert = $database->select("TBL_ECOMMERCE_PRODUCTOS",
					[
						"[><]TBL_ECOMMERCE_PRODUCTO_CAR_VAL" => ["ID_INSTANCIA"=>"ID_INSTANCIA", "ID"=>"ID_PRODUCTO"],
						"[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_INSTANCIA"=>"ID_INSTANCIA", "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA"=>"ID"],
					],
					[
					    'ID_PRODUCTO' => $database::raw( 'DISTINCT (TBL_ECOMMERCE_PRODUCTOS.ID)' )
					  ],
					$where
				);

			}
			
			// var_dump($database->last());

	

			$database->query("CREATE TEMPORARY TABLE TMP_PRODUCTOS(
							    ID_PRODUCTO INT PRIMARY KEY
							);");


			$database->insert("TMP_PRODUCTOS", $productos_to_insert);

			// var_dump($database->error());


			// var_dump($database->select("TMP_PRODUCTOS", "*"));

			$data = $database->query(
				"SELECT LAT, LNG, (6371 * ACOS(SIN(RADIANS(LAT)) * SIN(RADIANS(:lat)) + COS(RADIANS(LNG- :lng)) * COS(RADIANS(LAT)) * COS(RADIANS(:lat)))) AS distance, COORDENADAS.ID_PRODUCTO, TBL_ECOMMERCE_PRODUCTOS.*
				FROM (SELECT SUBSTRING_INDEX(VALOR,', ',1) LAT, SUBSTRING_INDEX(VALOR,', ',-1) LNG, TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO, ID_INSTANCIA
						FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL
						INNER JOIN TMP_PRODUCTOS
							ON  TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO = TMP_PRODUCTOS.ID_PRODUCTO
							AND ID_INSTANCIA = :id_instancia 
						WHERE ID_CARACTERISTICA = '9') as COORDENADAS
				INNER JOIN TBL_ECOMMERCE_PRODUCTOS 
					ON TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA = COORDENADAS.ID_INSTANCIA
					AND TBL_ECOMMERCE_PRODUCTOS.ID = COORDENADAS.ID_PRODUCTO
				HAVING distance < 10;",
				 [
					":lat" => $lat,
					":lng" => $lng,
					":id_instancia" => $INSTANCIA
				]
			)->fetchAll();

			for ($i=0; $i < count($data) ; $i++) {
				$chars = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "*" ,["ID_INSTANCIA"=>$INSTANCIA, "ID_PRODUCTO"=>$data[$i]["ID_PRODUCTO"]]);
				for ($j=0; $j < count($chars) ; $j++) { 
					$data[$i]["CARACTERISTICAS"][$chars[$j]["ID_CARACTERISTICA"]] = $chars[$j];
				}

				$fotos = $database->select("TBL_ECOMMERCE_PRODUCTO_IMAGENES", "*" ,["ID_INSTANCIA"=>$INSTANCIA, "ID_PRODUCTO"=>$data[$i]["ID_PRODUCTO"], "ARCHIVADO" => 0]);
				$data[$i]["FOTOS"] = $fotos;
			}
		 
			// If you found something wrong, just return false value to rollback the whole transaction.
			// if ($database->has("post", ["user_id" => 2312]))
			// {
			// 	return false;
			// }
			return $data;
		});

		

		$response["data"] = $data;
		// $response["query"] = $database->last();
		// $response["error"] = $database->error();
		print_r(json_encode($response));
	}, $entidad."_search_all_by_coordenada");

// Busqueda de propiedades terrafirme
	$router->map( 'POST', "$entidad/busqueda/propiedades/", function(){
		global $database, $INSTANCIA;
		$response = ["response" => "success"];

		$json 		= 	file_get_contents("php://input"); 
		$filtros 	= 	json_decode($json, true)['filtros'];

		if($_REQUEST['orden'] == 'mayor'){
			$where = ['TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA' => $INSTANCIA,
		'TBL_ECOMMERCE_PRODUCTOS.ACTIVO' => 1,'ORDER'=>'TBL_ECOMMERCE_PRODUCTOS.PRECIO_FLOAT'];
		}else if ($_REQUEST['orden'] == 'menor') {
			$where = ['TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA' => $INSTANCIA,
		'TBL_ECOMMERCE_PRODUCTOS.ACTIVO' => 1,'ORDER'=>['TBL_ECOMMERCE_PRODUCTOS.PRECIO_FLOAT' => 'DESC']];
		}else{
		$where = ['TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA' => $INSTANCIA,
		'TBL_ECOMMERCE_PRODUCTOS.ACTIVO' => 1];
		}
		foreach($filtros as $filtro) {
			if ($filtro['tipo'] == "general") {
				if ($filtro['condicion'] == "equal") {
					$where["TBL_ECOMMERCE_PRODUCTOS." . $filtro['llave']] = $filtro['valor'];
				} else if ($filtro['condicion'] == "between") {
					$where["TBL_ECOMMERCE_PRODUCTOS." . $filtro['llave'] . "[<>]"] = $filtro['valor'];
				} else if ($filtro['condicion'] == "like") {
					$where["TBL_ECOMMERCE_PRODUCTOS." . $filtro['llave'] . "[~]"] = $filtro['valor'];
				}else if($filtro['condicion'] == '>=') {
					$where["TBL_ECOMMERCE_PRODUCTOS." . $filtro['llave'] . "[>=]"] = $filtro['valor'];
				}else if($filtro['condicion'] == '<=') {
					$where["TBL_ECOMMERCE_PRODUCTOS." . $filtro['llave'] . "[<=]"] = $filtro['valor'];
				}
			} else if ($filtro['tipo'] == "especifica") {
				if ($filtro['condicion'] == "equal") {
					$where["TBL_ECOMMERCE_CARACTERISTICAS.KEY"] = $filtro['llave'];
					$where["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.VALOR"] = $filtro['valor'];
				} else if ($filtro['condicion'] == "between") {
					$where["TBL_ECOMMERCE_CARACTERISTICAS.KEY"] = $filtro['llave'];
					$where["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.VALOR[<>]"] = $filtro['valor'];

				}
			}
		}

		$select_propiedades = $database->select('TBL_ECOMMERCE_PRODUCTOS',
		[
			"[><]TBL_ECOMMERCE_PRODUCTO_CAR_VAL" => 
			['ID' => 'ID_PRODUCTO'],
			"[><]TBL_ECOMMERCE_CARACTERISTICAS" =>
			['TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA' => 'ID']
		],
		['ID_PRODUCTO' => $database::raw( 'DISTINCT (TBL_ECOMMERCE_PRODUCTOS.ID)'), 'TBL_ECOMMERCE_PRODUCTOS.NOMBRE',
		'TBL_ECOMMERCE_PRODUCTOS.IMAGEN','TBL_ECOMMERCE_PRODUCTOS.PRECIO','TBL_ECOMMERCE_PRODUCTOS.PERMALINK',
		'TBL_ECOMMERCE_PRODUCTOS.CATEGORIA','TBL_ECOMMERCE_PRODUCTOS.PRECIO_FLOAT'],
		$where
		);
		foreach( $select_propiedades as $key => $propiedad ) {
			$select_propiedades[$key]['FOTOS'] = $database->select("TBL_ECOMMERCE_PRODUCTO_IMAGENES",
			["IMAGEN"],
			["ID_INSTANCIA"=>$INSTANCIA, "ID_PRODUCTO"=>$propiedad["ID_PRODUCTO"], "ARCHIVADO" => 0, "LIMIT" => 5]);

			$caracteristicas = $database->select('TBL_ECOMMERCE_PRODUCTO_CAR_VAL',
			[
				"[><]TBL_ECOMMERCE_CARACTERISTICAS" =>
				['ID_CARACTERISTICA' => 'ID']

			],
			['ID_CARACTERISTICA', 'VALOR', 'KEY'],
			[
				'TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO' => $propiedad["ID_PRODUCTO"],
				'TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_INSTANCIA'=>$INSTANCIA

			]);
			foreach($caracteristicas as $caracteristica) {
				$select_propiedades[$key]['CARACTERISTICAS'][$caracteristica['KEY']] = $caracteristica;
			}

			// $select_propiedades[$key]['CARACTERISTICAS'] = $caracteristicas;
		}
		$response['data'] = $select_propiedades;
		print_r(json_encode($response));
	}, $entidad."_search_propiedad_filtros");

	// ================  GET ALL PRODUCTS FILTERED ONLY ACTIVE BOOKSHOP ================= 
    $router->map( 'GET', "$entidad/productos/libreria/filtrado/", function() {
        global $INSTANCIA, $database;
        $response = ["response"=>"success", "message"=>"Datos obtenidos"];
        $editorial= $_REQUEST["editorial"];

        $where_activo=" AND ACTIVO = 1";
        $where .=$where_activo;

        $where_categoria= " AND CATEGORIA = 'librería'";
        $where .=$where_categoria;

        //SE DEBE SOLICITAR UN PARAMETRO CON EL VALOR DE LA EDITORIAL PARA OBTENERLA
        if($_REQUEST["editorial"] != "" ){ 
        $where_editorial=' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"'.$editorial.'"%\'';
        $where .=$where_editorial;
        }
    
        $ubicacion="1";

        $where_imagen = " AND NOT (IMAGEN IS NULL OR IMAGEN = '') ";
        $where .= $where_imagen;

        $response["data"] = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.ID, IMAGEN, SKU,NOMBRE,CATEGORIA,CONTABLE,CARACTERISTICAS, PRECIO,CANTIDAD,ID_PRODUCTO, LIMITE, ACTIVO, BORRADOR FROM TBL_INVENTARIO_PRODUCTOS JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_INVENTARIO_PRODUCTOS.ID=TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA AND ID_UBICACION = $ubicacion $where")->fetchAll();
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>$database->error()[2]];
            print_r(json_encode($response));
            die();
        }
        $productos = [];
        foreach ($response["data"] as $key => $value) {
            $value["SUCURSALES"] = $database->count("TBL_INVENTARIO_EXISTENCIAS", ["ID_PRODUCTO" => $value["ID_PRODUCTO"]]);
            $value["EXISTENCIAS"] = $database->select("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_PRODUCTO" => $value["ID_PRODUCTO"], "ID_UBICACION" => $_REQUEST['ubi']])[0];
            array_push($productos, $value);
        }
        $response["data"] = $productos;
        $response["where"] = $where;

        print_r(json_encode($response)); 
    }, $entidad."get_inventario_productos_filtrado");

   // ================ GET EDITORIALES EN CARACTERISTICAS "EL DESASTRE"  ================= 

	$router->map( 'GET', "$entidad/editoriales/caracteristicas/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$response["data"] = $database->query("SELECT DISTINCT VALOR FROM TBL_ECOMMERCE_PRODUCTO_CAR_VAL INNER JOIN TBL_ECOMMERCE_PRODUCTOS ON TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO = TBL_ECOMMERCE_PRODUCTOS.ID WHERE ACTIVO = 1 AND TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_INSTANCIA = $INSTANCIA AND ID_CARACTERISTICA = 19 ORDER BY VALOR ASC")->fetchAll();

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."get_editoriales_caracteristicas");

// ================ SEARCH PRODUCTOS WITH CARACTERISTICAS El desastre  ================= 
	$router->map( 'GET', "$entidad/buscar/productos/caracteristicas/", function(){
		global $database, $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$response = [];
		$data = [];
		$where_match = []; 
		$caracteristicas = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "VALOR[~]" => $busqueda]);
		$columnas = ['TBL_ECOMMERCE_PRODUCTOS.ID', "TBL_ECOMMERCE_PRODUCTOS.NOMBRE", "TBL_ECOMMERCE_PRODUCTOS.IMAGEN", "TBL_ECOMMERCE_PRODUCTOS.PRECIO", "TBL_ECOMMERCE_PRODUCTOS.PRECIO_ORIGINAL", "TBL_ECOMMERCE_PRODUCTOS.DESCUENTO", 
		"TBL_ECOMMERCE_PRODUCTOS.PERMALINK", "TBL_ECOMMERCE_PRODUCTOS.CATEGORIA", "TBL_ECOMMERCE_PRODUCTOS.ETIQUETAS", "TBL_ECOMMERCE_PRODUCTOS.URL_IMAGEN_META", "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.VALOR"];
		$join = ['[><]TBL_ECOMMERCE_PRODUCTO_CAR_VAL' => ['ID' => 'ID_PRODUCTO']];
		$where = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];	
		if ($busqueda == "") {
			$where_buscar_autor = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 18];
			$where = array_merge($where, $where_buscar_autor);
			$where["ORDER"] = ["TBL_ECOMMERCE_PRODUCTOS.FECHA_ACTUALIZACION" => "DESC"];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, $columnas, $where);
		}
		else {
			$where_buscar = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 18];
			$where = array_merge($where, $where_buscar);
			if($caracteristicas) {
				$where_match =
				[
					'OR' => [
						"TBL_ECOMMERCE_PRODUCTOS.NOMBRE[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.DESCRIPCION[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ETIQUETAS[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.CATEGORIA[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ID" => $caracteristicas,
					],
				];
			} else {
				$where_match =
				[
					'OR' => [
						"TBL_ECOMMERCE_PRODUCTOS.NOMBRE[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.DESCRIPCION[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ETIQUETAS[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.CATEGORIA[~]" => $busqueda,
					],
				];
			}
			$where = array_merge($where, $where_match);
			$where["ORDER"] = ["TBL_ECOMMERCE_PRODUCTOS.FECHA_ACTUALIZACION" => "DESC"];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, $columnas, $where);
		}
		//$response ["last"] = $database->last();
		$response["data"] = $data;
		$response["response"] = "success";		
		print_r(json_encode($response));
	}, $entidad."_buscar_productos_caracteristicas");
// ================ COSTOS ENVIO  =================
	$router->map( 'GET', "$entidad/costos-envio/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];
		$response["data"] = $database->select("TBL_ECOMMERCE_COSTOS_DE_ENVIO", "*", ["ID_INSTANCIA" => $INSTANCIA,"ACTIVO" => "1"]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_costos_envio");


	// ================ PAGO CON CUPON =================
	$router->map( 'PUT', "$entidad/pago-cupon/", function(){
		global $database, $INSTANCIA, $mailjet, $mailjet_resources;
		$response = ["response"=>"success", "message"=>"Pago actualizado"];

		$json 	= 	file_get_contents("php://input"); 
		$inscripcion 	= 	json_decode($json);

		$titulo = $database->get("TBL_SUPERADMIN_INSTANCIAS", "TITULO", ["ID" => $INSTANCIA]);
		$mailjet_key = "PaymentSuccessMail";
		
		if($database->has("TBL_ECOMMERCE_ORDENES",["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$inscripcion->ID, "STATUS" => "creada"])){
			$database->update("TBL_ECOMMERCE_ORDENES", 
				[
					"STATUS"=>"pagada",
				],
				[
					"ID_INSTANCIA"=>$INSTANCIA,
					"ID"=>$inscripcion->ID
				]
			);

			//armado del correo electrónico
			$datos_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["ID"=>$inscripcion->ID]);
            
			$fecha_info = date_parse($datos_orden["FECHA_CREACION"]);
			$fecha = mktime(0,0,0,$fecha_info["month"],$fecha_info["day"],$fecha_info["year"]);

			$envio_info = json_decode($datos_orden["COSTO_ENVIO"], true);
			$cupon_info = 0;
			$subtotal = 0;
			
			$datos_productos = json_decode($datos_orden["PRODUCTOS"], true);
			$resumen = "Tu pedido del ".date("d/m/Y",$fecha)."<br>";
			$resumen .= "Número de orden: ".$datos_orden["ID"]."<br>Productos:<br>";
			foreach($datos_productos as $prod) {
				$resumen .= "$".$prod["PRECIO"]." ".$prod["NOMBRE"]." x ".$prod["CANTIDAD"]."<br>";
				$subtotal += $prod["CANTIDAD"] * (double)filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
			}
			if(!is_null($datos_orden["CUPON"])) {
				$cupon_info = json_decode($datos_orden["CUPON"], true);
				if($cupon_info["TIPO"] == "cantidad") {
					$cupon_info = $cupon_info["VALOR"];
				} else {
					$cupon_info = $subtotal * ($cupon_info["VALOR"] / 100);
				}
				if($cupon_info > $subtotal) $cupon_info = $subtotal;
        // $resumen .= "Descuento: $".number_format(floatval($cupon_info),2)."<br>";
				$resumen .= "Descuento: $".number_format($cupon_info)."<br>";
			}
			$resumen .= "Envío: ".$envio_info["TIPO_ENVIO"]." - $".$envio_info["COSTO_ENVIO"]."<br>";
			$resumen .= "Total: $". number_format(($subtotal - $cupon_info + floatval($envio_info["COSTO_ENVIO"])), 2);

			$additional_variables = [
				'mensaje' => $resumen
			]; 
			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' =>"no-responder@clevercloudapp.com",
							'Name' => $titulo
						],
						'To' => [
							[
								'Email' => $datos_orden["EMAIL"],
								'Name' => $datos_orden["NOMBRE"]
							]
						],
						//'TemplateID' => 0,
						'TemplateLanguage'=> true,
						'Subject' => "$titulo - Actualización en el pago",
						'Variables' => $additional_variables
					]
				]
			];

			$template_id = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
			["ID_INSTANCIA" => $INSTANCIA, "KEY" => $mailjet_key]);

			$body['Messages'][0]['TemplateID'] = intval( $template_id );
			if(intval($template_id) != 0) {
				$respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body]); 
				//$content .= print_r($respmail,true);
			}

		}
		else {
			$response = ["response"=>"error", "message"=>"Este pago ya se había actualizado"];
		}
		
		print_r(json_encode($response));
	}, $entidad."_pago_cupon");

// ============== INSERTAR ORDEN EN TBL_ECOMMERCE_ORDENES ===================
$router->map("POST","$entidad/insertar/orden/de/ecommerce/",function(){
	global $INSTANCIA, $database;

	$json = file_get_contents("php://input");
    $orden = json_decode($json);
    $response = array("response"=>"success", "message"=>"orden insertada");

	$database->insert("TBL_ECOMMERCE_ORDENES",
	[
		"ID_INSTANCIA"=> $INSTANCIA, 
		"NOMBRE"=> $orden->NOMBRE,
		"APELLIDOS"=> $orden->APELLIDOS,
		"EMAIL"=> $orden->EMAIL,
		"TELEFONO"=> $orden->TELEFONO,
		"PAIS"=> $orden->PAIS,
		"ESTADO"=> $orden->ESTADO,
		"MUNICIPIO"=> $orden->MUNICIPIO,
		"CALLE"=> $orden->CALLE,
		"CODIGO_POSTAL"=> $orden->CODIGO_POSTAL,
		"NOTAS_CLIENTE"=> $orden->NOTAS_CLIENTE,
		"NUM_EXTERIOR"=> $orden->NUM_EXTERIOR,
	]);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
},$entidad."insertar_orden_de_ecommerce");


// ===========================Filtrando propiedades ===========================

	$router->map( 'GET', "$entidad/filtrar-propiedades/", function(){
		global $database, $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$status = $_REQUEST["s"];
		$categoria = $_REQUEST["c"];
		$habitaciones = $_REQUEST["h"];
		$bathroom = $_REQUEST["w"];
		$precio_menor = $_REQUEST["p1"];
		$precio_mayor = $_REQUEST["p2"];
		$tamanio_menor = $_REQUEST["t1"];
		$tamanio_mayor = $_REQUEST["t2"];
		$municipio = $_REQUEST["m"];
		$espacios = $_REQUEST["e"];
		$espaciosDecode = json_decode($espacios, true);
		$order_filtrado = $_REQUEST["order"];
		$response = [];
		$data = [];
		$where_match = [];
		$where_match_status = [];
		$where_match_categoria = [];
		$where_match_habitaciones = []; 
		$where_match_bathroom = [];
		$where_precios_between = [];
		$where_tamanio_between = [];
		//$where_order=[];
		$id_producto=[];

		
		$caracteristicas = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "VALOR[~]" => $busqueda]);
		$filtro_status = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>27, "VALOR[~]" => $status]);
		$filtro_municipio = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>46, "VALOR[~]" => $municipio]);
		$filtro_espacios = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>41, "VALOR[~]" => ["OR" => $espaciosDecode]]);
		$filtro_habitaciones = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>33, "VALOR[~]" => $habitaciones]);
		$filtro_bathroom = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>31, "VALOR[~]" => $bathroom]);
		$filtro_tamanio = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>28,"VALOR[<>]" =>[$tamanio_menor,$tamanio_mayor]]);
		$filtro_tamanio_min = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>28,"VALOR[>=]" => $tamanio_menor ]);
		$filtro_tamanio_max = $database->select("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", "ID_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>28,"VALOR[<=]" => $tamanio_mayor ]);

		$join = ['[><]TBL_ECOMMERCE_PRODUCTO_CAR_VAL' => ['ID' => 'ID_PRODUCTO']];
		$where = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];

		//status: tipo de inmueble
		if($status != ""){
			$id_producto = $filtro_status;
		}

		if($categoria != ""){
			$where_match_categoria = ["CATEGORIA" => $categoria];
			$where = array_merge($where, $where_match_categoria);
		}

		//habitaciones: elegir el numero de habitaciones
		if($habitaciones != ""){
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_habitaciones);
			}else{
				$id_producto = $filtro_habitaciones;
			}
		}

		//filtro baños
		if($bathroom != ""){
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_bathroom);
			}else{
				$id_producto = $filtro_bathroom;
			}
		}

		//filtro de precios
		if ($precio_menor != "" && $precio_mayor != "") {
			$where_precios_between = ["PRECIO_FLOAT[<>]" => [$precio_menor, $precio_mayor]];
			$where = array_merge($where, $where_precios_between);
		}
		if ($precio_menor != "" && $precio_mayor == "") {
			$where_precios_between = ["PRECIO_FLOAT[>=]" => $precio_menor];
			$where = array_merge($where, $where_precios_between);
		}
		if ($precio_menor == "" && $precio_mayor != "") {
			$where_precios_between = ["PRECIO_FLOAT[<=]" => $precio_mayor];
			$where = array_merge($where, $where_precios_between);
		}

		//filtro de tamaño
		if ($tamanio_menor != "" && $tamanio_mayor != "") {
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_tamanio);
			}else{
				$id_producto = $filtro_tamanio;
			}
		}

		if ($tamanio_menor != "" && $tamanio_mayor == "") {
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_min);
			}else{
				$id_producto = $filtro_tamanio_min;
			}
		}
		if ($tamanio_menor == "" && $tamanio_mayor != "") {
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_max);
			}else{
				$id_producto = $filtro_tamanio_max;
			}
		}

		//filtro ubicación
		if($municipio != ""){
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_municipio);
			}else{
				$id_producto = $filtro_municipio;
			}
		}

		//filtro espacios
		if($espacios != ""){
			if($id_producto){
				$id_producto = array_intersect($id_producto, $filtro_espacios);
			}else{
				$id_producto = $filtro_espacios;
			}
		}
		
		if($id_producto){
			$where_match_status = ["TBL_ECOMMERCE_PRODUCTOS.ID" => $id_producto];
			$where = array_merge($where, $where_match_status);
			//var_dump("entro");
		}
		

		//ordenamiento
		if($busqueda == "" && $order_filtrado == ""){
			$where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"],  "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 27];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, "*", $where);
		}else if($busqueda == "" && $order_filtrado == 'asc'){
			$where = ["AND"=>$where, "ORDER"=>["PRECIO_FLOAT"=>"ASC"],  "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 27];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, "*", $where);
		}else if ($busqueda == "" && $order_filtrado == 'desc') {
			$where = ["AND"=>$where, "ORDER"=>["PRECIO_FLOAT"=>"DESC"],  "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 27];
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, "*", $where);
		}
		else {
			$where_buscar = ["TBL_ECOMMERCE_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_CARACTERISTICA" => 27];
			$where = array_merge($where, $where_buscar);
			if($caracteristicas) {
				$where_match =
				[
					'OR' => [
						"TBL_ECOMMERCE_PRODUCTOS.NOMBRE[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.DESCRIPCION[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ETIQUETAS[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.CATEGORIA[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ID" => $caracteristicas,
					],
				];
			} else {
				$where_match =
				[
					'OR' => [
						"TBL_ECOMMERCE_PRODUCTOS.NOMBRE[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.DESCRIPCION[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.ETIQUETAS[~]" => $busqueda,
						"TBL_ECOMMERCE_PRODUCTOS.CATEGORIA[~]" => $busqueda,
					],
				];
			}
			$where = array_merge($where, $where_match);
			$data = $database->select("TBL_ECOMMERCE_PRODUCTOS", $join, "*", $where);
		}
		//$response ["last"] = $database->last();
		$response["data"] = $data;
		$response["response"] = "success";
		//$response['last'] = $database->last();
		//$response['last'] = $where;
		
		print_r(json_encode($response));
	}, $entidad."_filtro_de_propiedades_avanzado");

// ================ GET ALL CARACTERISTICAS ================= 
	$get_ecomm_caracteristicas = new GetDBOperation("TBL_ECOMMERCE_CARACTERISTICAS");
	$get_ecomm_caracteristicas->columns = ["ID", "CARACTERISTICA", "OPCIONES"];
	$get_ecomm_caracteristicas->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caracteristicas/", function(){
		global $get_ecomm_caracteristicas;
		$response = $get_ecomm_caracteristicas->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_caracteristicas");

// ================ Insertar usuarios en ecommerce ================= 
	$router->map('POST', "$entidad/usuario/", function(){
		global $database, $INSTANCIA, $usuario, $response;
		$json = file_get_contents("php://input"); 
		$usuario = json_decode($json);
		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		// Validaciones
		$where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario->email,];
		if($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS",$where)) {
			$response = ["response" => "error", "message" => "Ya existe un usuario registrado con ese email"];
			print_r(json_encode($response));
			die();
		}
		$validation = (preg_match('/[A-Z]+/', $usuario->PASSWORD) && preg_match('/[\d]+/', $usuario->PASSWORD) && strlen($usuario->PASSWORD) >= 8);
		if (!$validation) {
			$response = ["response" =>	"error", "message" => "Password no cumple los parámetros de seguridad"];
			print(json_encode($response));
			die();
		}
		$database->action(function($database) {
			global $usuario, $INSTANCIA;
			$password = password_hash($usuario->PASSWORD, PASSWORD_DEFAULT);
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $usuario->nombre,
					"APELLIDOS" => $usuario->apellido,
					"EMAIL" => $usuario->email,
					"TELEFONO" =>$usuario->telefono,
					"PASSWORD" => $password,
					"ACTIVO" => 1
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "error"=>$database->error()[2]];
				return false;
			}
			
			$database->insert("TBL_ECOMMERCE_USUARIOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO_PUBLICO" =>$database->id(),
					"NOMBRE" => $usuario->nombre,
					"APELLIDO" => $usuario->apellido,
					"EMAIL" => $usuario->email,
					"TELEFONO" =>$usuario->telefono
					
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "error"=>$database->error()[2]];
				return false;
			}
		});
		
		print_r(json_encode($response));

	}
	, $entidad."_post_ecomm_usuario");



// ================ GET USUARIO ECOMMERCE ================= 
	$get_usuario_ecomm = new GetByDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
	$get_usuario_ecomm->columns = ["TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE", "TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS", "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL", "TBL_WEBSITE_USUARIOS_PUBLICOS.TELEFONO", "FECHA_NACIMIENTO", "TBL_WEBSITE_USUARIOS_PUBLICOS.ID"];
	$get_usuario_ecomm->join = [ "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"], "[><]TBL_ECOMMERCE_USUARIOS" => ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID" => "ID_USUARIO_PUBLICO"] ];
	$get_usuario_ecomm->where = ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL" => $_REQUEST['email']]; 
	$router->map( 'GET', "$entidad/usuario/", function(){
		global $get_usuario_ecomm;
		$response = $get_usuario_ecomm->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ecomm_usuario");


// ================ UPDATE USUARIO ECOMMERCE ================= 
	$router->map('PUT', "$entidad/usuario/", function(){
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$usuario = json_decode($json);
		$response = ["response" => "success", "message" => "Dato(s) Actualizados(s)"];

		$database->action(function($database) use($usuario, $INSTANCIA, &$response) {
			$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"NOMBRE" => $usuario->nombre,
					"APELLIDOS" => $usuario->apellido,
					"TELEFONO" =>$usuario->telefono
				],
				["EMAIL" => $usuario->email, "ID_INSTANCIA" => $INSTANCIA]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"Error al actualizar el usuario público.", "error"=>$database->error()[2]];
				return false;
			}
			
			$database->update("TBL_ECOMMERCE_USUARIOS", 
				[
					"NOMBRE" => $usuario->nombre,
					"APELLIDO" => $usuario->apellido,
					"TELEFONO" =>$usuario->telefono,
					"FECHA_NACIMIENTO" => $usuario->fecha_nac
				],
				["EMAIL" => $usuario->email, "ID_INSTANCIA" => $INSTANCIA]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"Error al actualizar el usuario de ecommerce.", "error"=>$database->error()[2]];
				return false;
			}
		});
		
		print_r(json_encode($response));

	}
	, $entidad."_put_ecomm_usuario");


	// ================ GET ORDENES BY EMAIL =================  
	$router->map( 'GET', "$entidad/ordenes_by_email/", function(){
		global $database, $INSTANCIA;
		$email = $_REQUEST["email"];

		$data = $database->select("TBL_ECOMMERCE_ORDENES", ["ID","FECHA_CREACION", "PRODUCTOS"], ["ID_INSTANCIA" =>$INSTANCIA, "EMAIL" =>$email, "ORDER" => ["FECHA_CREACION" => "DESC"]]);

		foreach($data as $key => $reg){
			$orden = [];
			$orden["PRODUCTOS"] = json_decode($reg["PRODUCTOS"]);
			$total = 0;
			foreach($orden["PRODUCTOS"] as $reg2){
				$total += $reg2->CANTIDAD * (double)filter_var($reg2->PRECIO, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
			}
			$orden["FECHA"] = date("Y/m/d", strtotime($reg["FECHA_CREACION"]));
			$orden["TOTAL"] = number_format($total,2,".",",");
			$orden["ID"]=($reg["ID"]);
			$data[$key] = $orden;
		}

		$response = ["response" => "success", "data" => $data];
		print_r(json_encode($response));
	}, $entidad."_get_ordenes_by_email");



// ================ ENVIO EMAILS NOTIFICACIONES MENGUZ ===========
$router->map( 'POST', "$entidad/email_notificacion/registro/", function(){
	global $database, $mailjet, $mailjet_resources, $INSTANCIA;
	
	$webinar = $_REQUEST["webinar"];
	$notificacion = $_REQUEST["notificacion"];
	$correos = $_REQUEST["correos"];
	$asuntoEmail = $_REQUEST["asuntoEmail"];
	//Se convierten email a array
	$arrayEmails = explode(',',$correos);
	$to = [];
	foreach($arrayEmails as $email){
		//$to = [
		//	'Email' => $email
		//];
		//var_dump($email);
	
	$additional_variables = [
		"NOMBRE_CURSO" => $webinar,
		"TEXTO_NOTIFICACION" => $notificacion
	];
		$body = [
				'Messages' => [
				  [
								'From' => [
									  'Email' => "noreplay@clevertechnology.com.mx",
									  'Name' => "Sitio Menguz"
								],
								'To' => [
										[
												 'Email' => $email,
												 'Name' => "Suscriptor Menguz"
										]
								],
								'Cc' => [
										[
												 'Email' => "noreplymenguz@clevertechnology.com.mx",
												 'Name' => "Menguz"
										]
								],
								'Bcc'	=> [
										[
												 'Email' => "notificacionesmenguz@clevertechnology.com.mx",
												 'Name' => "Notificaciones Menguz"
										]
								],
								'TemplateID' => 4522468,
								'TemplateLanguage' => true,
								'Subject' => $asuntoEmail,
								'Variables' => $additional_variables
							  ]
							]
		 ];
	
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	
	}	
		//print_r(json_encode($email_result->getData()));
	
		$response = array("message"=>"Se envió mensaje", "response" =>"success", "emails"=>$arrayEmails[0]); 
		
		print_r(json_encode($response));
	
	}, $entidad."_email_notificacion_menguz");

// ================ EMAIL BIENVENIDA =================

	$get_superadmin_configuracion_email = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');
	$get_superadmin_configuracion_email->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE', 'TBL_WEBSITE_SITIOS.NOMBRE', 'TBL_WEBSITE_SITIOS.EMAILS'];
	$get_superadmin_configuracion_email->join = ['[><]TBL_WEBSITE_SITIOS' => ['ID_INSTANCIA' => 'ID_INSTANCIA']];

	$router->map( 'POST', "$entidad/email_usuario_publico/", function(){
		global $database, $mailjet, $mailjet_resources, $INSTANCIA, $get_superadmin_configuracion_email;
		$response = ['response' => 'success'];
		
		$get_superadmin_configuracion_email->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
		'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'MailjetTemplateId'];

		$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
		
		$data_template['info'] = json_decode($data_template['VALUE'], true);
		
		if(is_null($data_template['info'])) {
			$response['response'] = 'error';
			$response['message'] = 'No se encontró el template en las configuraciones';
			print_r(json_encode($response));
			die();
		}
		
		// envio de email
		$json =	file_get_contents("php://input"); 
		$additional_variables = ["name"=>$_REQUEST["nombre"]];

		$correo = $_REQUEST['correo'];

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => $data_template['NOMBRE']
					],
					'To' => [
						[
							'Email' => $correo,
						]
					],
					'TemplateID' => $data_template['info']['template_id'],
					'TemplateLanguage' => true,
					'Subject' => $data_template['info']['asunto'],
					'Variables' => $additional_variables
				]
			]
		];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		// end envio de email
		$envio_response = $email_result->getData()['Messages'][0];
		if($envio_response['Status'] === 'success'){
			$response['message'] = 'Se ha enviado el mensaje';
		} else {
			$response['success'] = 'warning';
			$response['message'] = 'No se ha enviado el mensaje';
		}

		$response['data'] = ['email_info' =>$envio_response];
		print_r(json_encode($response));

	}, $entidad."_email_bienvenida");


// ============ CONSEGUIR CODIGOS POSTALES =============
	$router->map('GET',"$entidad/getCodigosPostales/",function(){
		$cod = $_GET['codigo'];
		$ret = 0;
		global $database;
		$i = 0;
		$get_codigos_postales = new GetDBOperation("TBL_ECOMMERCE_CODIGOS_POSTALES");
		$get_codigos_postales->columns = [".ID","CODIGO"]; 
		$resp = $get_codigos_postales->execute();
		for($i = 0; $i < count($resp["data"]); $i++){
			//print_r($resp["data"][$i]["CODIGO"]);
			if($cod == $resp["data"][$i]["CODIGO"]){
				$ret = 1;
				print_r($ret);
				return $ret;

			}
		}
		$ret = 2;
		print_r($ret);
		return $ret;
		//return $resp;

},$entidad."_get_codigos_postales");

// ============ GET PRINCIPALES LIBROS POR ETIQUETAS =============
	$router->map('GET',"$entidad/principales_etiquetas/",function(){
	 // Obtener los 4 primeris libros mas populares por etiquetas
		global $database, $INSTANCIA;
		$etiquetas = $_GET['etiquetas'];
		$id_libro = $_GET['id_libro'];
		$num_libros = $_GET['num_libros'];
		$etiquetas = explode(",",$etiquetas);
		$libros = [];
		
		$libros_etiqueta = $database->select("TBL_ECOMMERCE_PRODUCTOS","*",[
			"ETIQUETAS[~]" => $etiquetas, "ID[!]" => $id_libro,"ID_INSTANCIA"=> $INSTANCIA, "ORDER" =>["FECHA_CREACION" => "DESC"]
		]);
		//Se agrega uno por 1 los libros hasta un maximo de 4
		if(count($libros_etiqueta) > 0){
			foreach($libros_etiqueta as $libro){
				if(count($libros) < $num_libros){
					array_push($libros,$libro);
				}
			}
			//pero si no se acompleta los 4 libros, obtener los libros mas populares hasta completar los 4
			if(count($libros) < $num_libros){
				$libros_etiqueta = $database->select("TBL_ECOMMERCE_PRODUCTOS","*",[
				"ID[!]" => $id_libro,"ID_INSTANCIA"=> $INSTANCIA, "ORDER" =>["FECHA_CREACION" => "DESC"]
			]);
				foreach($libros_etiqueta as $libro){
					if(count($libros) < $num_libros){
						array_push($libros,$libro);
					}
				}
			}
		}else{
			//si no hay libros con las etiquetas, obtener los 4 primeros libros mas populares
			$libros_etiqueta = $database->select("TBL_ECOMMERCE_PRODUCTOS","*",[
				"ID[!]" => $id_libro,"ID_INSTANCIA"=> $INSTANCIA, "ORDER" =>["FECHA_CREACION" => "DESC"]
			]);
			foreach($libros_etiqueta as $libro){
				if(count($libros) < $num_libros){
					array_push($libros,$libro);
				}
			}
		}
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

	$response["data"] = $libros;
	
		print_r(json_encode($response));
		
},$entidad."_get_LIBROS_ETIQUETAS");

// ================ GET ORDEN BY ID OF DATA STORED IN PRODUCTO_STATUS ================= 

$get_orden_de_compra_marinos = new GetByDBOperation("TBL_ECOMMERCE_ORDENES");
$get_orden_de_compra_marinos->columns = ["ID", "NOMBRE", "APELLIDOS", "EMAIL", "TELEFONO", "PAIS", "ESTADO", "MUNICIPIO", "CALLE", "NUM_EXTERIOR", "NUM_INTERIOR", "CODIGO_POSTAL", "PRODUCTOS_STATUS", "CUPON", "COSTOS_EXTRA", "PAGO_CON", "FECHA_CREACION","NOTIFICACION","COSTO_ENVIO","DATOS_FACTURACION"];
$get_orden_de_compra_marinos->where = ["ID"=>$_REQUEST["orden"], "STATUS"=>["creada", "pago rechazado","pagada","pendientepago", "revision"]];
$router->map( 'GET', "$entidad/orden-marinos/", function(){
	global $get_orden_de_compra_marinos, $INSTANCIA, $database;

	$response = $get_orden_de_compra_marinos->execute();
	$orden_de_compra = $response["data"];
	$productos_en_orden = json_decode($orden_de_compra["PRODUCTOS_STATUS"], true);
	$cupon_aplicado = json_decode($orden_de_compra["CUPON"], true);
	$costos_extra = json_decode($orden_de_compra["COSTOS_EXTRA"], true);
	$costos_envio = json_decode($orden_de_compra["COSTO_ENVIO"], true);
	
	$subtotal = 0;
	$total = 0;
	for ($i=0; $i<count($productos_en_orden); $i++) {
		if ($productos_en_orden[$i]["PRODUCTO_STATUS"] == "stocklimitado")	{
			$subtotal += $productos_en_orden[$i]["stockConfirmado"] * (double)filter_var($productos_en_orden[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
		}
		else if ($productos_en_orden[$i]["PRODUCTO_STATUS"] == "agotado")	{
			$subtotal += 0 * (double)filter_var($productos_en_orden[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
		}
		else{
			$subtotal += $productos_en_orden[$i]["CANTIDAD"] * (double)filter_var($productos_en_orden[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
		}
	}

	$descuento = 0;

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

		$costo_total += intval($costo["VALUE"]);
	}

	// Cálculo de descuento por cupón aplicado
	if ( !is_null($cupon_aplicado) ) {
		if ($cupon_aplicado["TIPO"] == "cantidad") {
			$descuento = $cupon_aplicado["VALOR"];
		}
		else if ($cupon_aplicado["TIPO"] == "porcentaje"){
			$descuento = $subtotal * ($cupon_aplicado["VALOR"] / 100);
		}
		if($descuento > $subtotal) $descuento = $subtotal;
		$subtotal -= $descuento;
	}
	$total += $subtotal;

	//Aplicar costos de envío
	if($costos_envio){
		$total += $costos_envio["COSTO_ENVIO"];
	}

	//Aplicar costos extra
	$total += $costo_total;


	$response["data"]["COSTOS_EXTRA"] = $nuevo_costos_extra;
	$response["data"]["SUBTOTAL"] = $subtotal;
	$response["data"]["DESCUENTO"] = $descuento;
	$response["data"]["TOTAL"] = $total;
	print_r(json_encode($response));
}, $entidad."_get_orden_de_compra_marinos");

// ================ INSERT ORDEN PENDIENTE DE CONFIRMACIÓN================= 

$router->map( 'POST', "$entidad/ordenar-pendiente-confirmacion/", function(){
	global  $INSTANCIA, $database,$mailjet,$mailjet_resources;
	$json 	= 	file_get_contents("php://input"); 
	$orden 	= 	json_decode($json);
	$carrito = json_decode($orden->PRODUCTOS, 1);
	$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];

	// ---- Validaciones
		if ($orden->NOMBRE == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario  que nos dejes un nombre para poder procesar su orden de compra";
			/* 	$response["data"] = json_decode($orden->COSTOS_ENVIO); */
			print_r(json_encode($response));
			die();
		}
		if ($orden->APELLIDOS == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario  que nos dejes tus apellidos para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->EMAIL == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario  que nos dejes un email para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->TELEFONO == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario  que nos dejes un teléfono para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->PAIS == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes tu país para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->ESTADO == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes el estado en el que vives para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->MUNICIPIO == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes un municipio para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->CALLE == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes una calle para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->NUM_EXTERIOR == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes un no. exterior para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->CODIGO_POSTAL == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que nos dejes un códio postal para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}
		if ($orden->PRODUCTOS == "") {
			$response["response"] = "error";
			$response["message"] = "El carrito no puede estar vacío para procesar una orden de compra";
			print_r(json_encode($response));
			die();
		}
		if (is_null($carrito)) {
			$response["response"] = "error";
			$response["message"] = "Hay un error al intentar procesar el carrito de compras";
			print_r(json_encode($response));
			die();
		}
		
		if ($orden->PAGO_CON == "") {
			$response["response"] = "error";
			$response["message"] = "Es necesario que selecciones un método de pago para poder procesar su orden de compra";
			print_r(json_encode($response));
			die();
		}

	$cupon = NULL;
	if ( !is_null($orden->CUPON) ) {
		$cupon = $database->get("TBL_ECOMMERCE_CUPONES", 
			["CUPON", "TIPO", "VALOR"], 
			["ID_INSTANCIA" => $INSTANCIA, "CUPON"=>$orden->CUPON->CUPON]
		);
		// Incrementa contador de instancia en +1
		$database->update("TBL_ECOMMERCE_CUPONES", ["CONTADOR_USO[+]"=>1], 
			["CUPON"=>$orden->CUPON->CUPON, "ID_INSTANCIA" => $INSTANCIA]);
		$cupon = json_encode($cupon);
	}

	// obtener datos de cada producto NOMBRE, PRECIO, EXISTENCIAS
	$productos = $database->select("TBL_ECOMMERCE_PRODUCTOS", ["ID", "NOMBRE", "IMAGEN", "PRECIO", "EXISTENCIAS"], ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1, "ID" => array_keys($carrito)]);

	// validar que se tengan los productos solicitados en existencia
	if($INSTANCIA == 64){ // Aplica distinto en el caso de Marinos
		for ($i=0; $i < count($productos); $i++) {
			$productos[$i]["CANTIDAD"] = $carrito[$productos[$i]["ID"]];
			if ($productos[$i]["CANTIDAD"] > 10) {
				$response["response"] = "error";
				$response["message"] = "No se pueden solicitar más de 10 productos de un mismo artículo.";
				print_r(json_encode($response));
				die();
			}
			else{
				unset($productos[$i]["EXISTENCIAS"]);
				$productos[$i]["PRECIO"] = str_replace(',','',$productos[$i]["PRECIO"]);
			}
		}
	}
	else{
		for ($i=0; $i < count($productos); $i++) {

			$productos[$i]["CANTIDAD"] = $carrito[$productos[$i]["ID"]];
			if ($productos[$i]["CANTIDAD"] > $productos[$i]["EXISTENCIAS"]) {
				$response["response"] = "error";
				$response["message"] = "El producto <strong>" . $productos[$i]["NOMBRE"] . "</strong> no tiene en existencia la cantidad solicitada";
				print_r(json_encode($response));
				die();
			}
			else{
				unset($productos[$i]["EXISTENCIAS"]);
				$productos[$i]["PRECIO"] = str_replace(',','',$productos[$i]["PRECIO"]);
			}
		}
	}
	$productos_json = json_encode($productos);

	$database->insert("TBL_ECOMMERCE_ORDENES", 
	[
		"NOMBRE"=>$orden->NOMBRE,
		"APELLIDOS"=>$orden->APELLIDOS,
		"EMAIL"=>$orden->EMAIL,
		"TELEFONO"=>$orden->TELEFONO,
		"PAIS"=>$orden->PAIS,
		"ESTADO"=>$orden->ESTADO,
		"MUNICIPIO"=>$orden->MUNICIPIO,
		"CALLE"=>$orden->CALLE,
		"DATOS_FACTURACION"=>$orden->DATOS_FACTURA,
		"NUM_EXTERIOR"=>$orden->NUM_EXTERIOR,
		"NUM_INTERIOR"=>$orden->NUM_INTERIOR,
		"CODIGO_POSTAL"=>$orden->CODIGO_POSTAL,
		"NOTAS_CLIENTE"=>$orden->NOTAS_CLIENTE,
		"PRODUCTOS"=>$productos_json,
		"CUPON"=>$cupon,
		"COSTOS_EXTRA"=>$orden->COSTOS_EXTRA,
		"COSTO_ENVIO" => $orden->COSTOS_ENVIO,
		"RECOGER_TIENDA" => $orden->RECOGER_TIENDA,
		"PAGO_CON"=>$orden->PAGO_CON,
		"NOTIFICACION" => md5( date("YmdHmi") . $orden->ID . "-" . $orden->ID_INSTANCIA ),
		"ID_INSTANCIA"=>$INSTANCIA,
		"STATUS"=>"revision"
	]);
	$id = $database->id();
	$response["id"] = $id;

	//OBTENER DATOS Y CONSTRUIR MENSAJE
	$datos_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL"=>$orden->EMAIL, "ID" => $id]);
	$response["last"] = $database->last();
	$fecha_info = date_parse($datos_orden["FECHA_CREACION"]);
	$fecha = mktime(0,0,0,$fecha_info["month"],$fecha_info["day"],$fecha_info["year"]);
	$envio_info = json_decode($datos_orden["COSTO_ENVIO"], true);
	$datos_productos = json_decode($datos_orden["PRODUCTOS"], true);
	$resumen = "Tu pedido del ".date("d/m/Y",$fecha)."<br>";
	$resumen .= "Número de orden: ".$datos_orden["ID"]."<br>Productos:<br>";
	foreach($datos_productos as $prod) {
		$resumen .= "&#8226; $".$prod["PRECIO"]." ".$prod["NOMBRE"]." x ".$prod["CANTIDAD"]."<br>";
		$subtotal += $prod["CANTIDAD"] * (double)filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
	}
	if(!is_null($datos_orden["CUPON"])) {
		$cupon_info = json_decode($datos_orden["CUPON"], true);
		if($cupon_info["TIPO"] == "cantidad") {
			$cupon_info = $cupon_info["VALOR"];
		} else {
			$cupon_info = $subtotal * ($cupon_info["VALOR"] / 100);
		}
		if($cupon_info > $subtotal) $cupon_info = $subtotal;
	// $resumen .= "Descuento: $".number_format(floatval($cupon_info),2)."<br>";
		$resumen .= "Descuento: $".number_format($cupon_info)."<br>";
	}
	$resumen .= "Envío: ".$envio_info["TIPO_ENVIO"]." - $".$envio_info["COSTO_ENVIO"]."<br>";
	$resumen .= "Total: $". number_format(($subtotal - $cupon_info + floatval($envio_info["COSTO_ENVIO"])), 2);

	$mensaje = $resumen;
	$correo = $datos_orden["EMAIL"];
	$asuntoEmail = "Actualización de tu pedido";
	$nombre_empresa = "Distribuidora Marinos";

	$response["datos_orden"] = $datos_orden;
	$response["mensaje"] = $mensaje;

	$additional_variables = [
		"mensaje" => $mensaje
	];

	$body = [
		'Messages' => [
			[
				'From' => [
						'Email' => "no-responder@clevercloudapp.com",
						'Name' => $nombre_empresa
				],
				'To' => [
						[
									'Email' => $correo,
						]
				],
				'TemplateID' => 5602017,
				'TemplateLanguage' => true,
				'Subject' => $asuntoEmail,
				'Variables' => $additional_variables
				]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	//ENVIO DE SEGUNDO CORREO
	$mensaje = $resumen;
	$correo ="joseluisierramontoya@hotmail.com";
	$asuntoEmail = "Actualización de pago";
	$nombre_empresa = "CleverCloud";
	/* $link = "https://dev.clevertechnology.com.mx/dev/helena/clevercloud/admin-v2/?view=ecommerce-orden-detalles&menu=ecommerce-ordenes&id=576"; */

	$additional_variables = [
		"mensaje" => $mensaje,
		/* "link" => $link */
	];

	$body = [
		'Messages' => [
			[
				'From' => [
						'Email' => "no-responder@clevercloudapp.com",
						'Name' => $nombre_empresa
				],
				'To' => [
						[
									'Email' => $correo,
						]
				],
				'TemplateID' => 5596948,
				'TemplateLanguage' => true,
				'Subject' => $asuntoEmail,
				'Variables' => $additional_variables
				]
		]
	];
	
	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	

	// decrementar existencias de productos en la orden de compra
	if ($INSTANCIA != 15){ // Se omite si la instancia es El Desastre
		for ($i=0; $i < count($productos); $i++) {
			$r_update = $database->update("TBL_ECOMMERCE_PRODUCTOS", 
				["EXISTENCIAS[-]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID"]]);
		}
	}

	// $response["email_result"] = $email_result;
	$response["mensaje"] = $mensaje;

	print_r(json_encode($response));

}, $entidad."_insert_orden_de_compra_pendiente_confirmacion");


// ================ CHECK IF BTB ECOMMERCE =================

$check_btb_key = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');
$check_btb_key->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE'];

$router->map( 'GET', "$entidad/check_btb/", function(){
	global $database, $INSTANCIA, $check_btb_key;

	$check_btb_key->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'ENABLE_B2B'];



	$response['data'] = $check_btb_key->execute();
	print_r(json_encode($response));

}, $entidad."_check_btb");

?>

