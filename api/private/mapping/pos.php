<?php


// =============== RUTA DE SERVICIOS ==================

$entidad = "private/pos";



// ================ INSERTAR VENTA ================= 

$router->map('POST', "$entidad/venta/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$json 	= 	file_get_contents("php://input");
	$venta 	= 	json_decode($json);
	$productos = json_encode($venta->PRODUCTOS, 1);
	$pago_dividido = json_encode($venta->PAGO_DIVIDIDO, 1);

	$response = ["response" => "success", "message" => "Se ha creado la orden de compra", "productos" => $productos];


	$database->insert(
		"TBL_POS_VENTAS",
		[
			"ID_UBICACION" => $venta->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO_DE_PAGO" => $venta->TIPO_DE_PAGO,
			"TOTAL" => $venta->TOTAL,
			"PRODUCTOS" => $productos,
			"PAGO_DIVIDIDO" => $pago_dividido,
			"PAGA_CON" => $venta->PAGA_CON,
			"TOTAL_COMISION" => $venta->TOTAL_COMISION,
			"CAMBIO" => $venta->CAMBIO,
			"TIPO_TARJETA" => $venta->TIPO_TARJETA,
			"FOLIO_BAUCHER" => $venta->FOLIO_BAUCHER,
			"BANCO" => $venta->BANCO,
			"CUENTA" => $venta->CUENTA,
			"REFERENCIA" => $venta->REFERENCIA,
			"FECHA" => $venta->FECHA,
			"HORA" => $venta->HORA,
			"TIPO_SERVICIO_ENTREGA" => $venta->TIPO_SERVICIO_ENTREGA,
			"NUMERO_ORDEN" => $venta->NUMERO_ORDEN,
			"USUARIO_CREACION" => $USUARIO,
			"CLIENTE_MAYOREO" => $venta->CLIENTE_MAYOREO
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["id"] = $database->id();

	// var_dump($database->last());


	// decrementar existencias de productos en la orden de compra
	for ($i = 0; $i < count($venta->PRODUCTOS); $i++) {

		$where = [
			"ID" => $venta->PRODUCTOS[$i]->ID_PRODUCTO,
			"ID_instancia" => $INSTANCIA
		];
		$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
		$where = [
			"ID_PRODUCTO" => $venta->PRODUCTOS[$i]->ID_PRODUCTO,
			"ID_UBICACION" => $venta->PRODUCTOS[$i]->ID_UBICACION
		];
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
		if ($venta->PRODUCTOS[$i]->ID_UBICACION == 1) {
			$carrito = $venta->PRODUCTOS[$i]->CANTIDAD_EN_CARRITO;
			$restante = $venta->PRODUCTOS[$i]->CANTIDAD_EN_CARRITO;
			$id_producto = $venta->PRODUCTOS[$i]->ID_PRODUCTO;
			do {
				$cantidad = $database->query("SELECT (CANTIDAD_RECIBIDA - TOTAL_VENDIDOS) AS CANTIDAD,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID AS ID, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_REMISION AS ID_REMISION, TOTAL_VENDIDOS AS VENDIDOS FROM TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES , TBL_CUSTOM_ELDESASTRE_REMISIONES WHERE TBL_CUSTOM_ELDESASTRE_REMISIONES.ID = ID_REMISION AND ID_PRODUCTO = $id_producto AND CANTIDAD_RECIBIDA != TOTAL_VENDIDOS AND ACTIVO = 1 ORDER BY FECHA_CREACION LIMIT 1")->fetchAll()[0]; // 10           5
				//var_dump($cantidad ["CANTIDAD"]);
				if (count($cantidad) > 0) {
					if ($cantidad["CANTIDAD"] >= $carrito) {
						//var_dump("entro");
						$cantidad["CANTIDAD"] =  $cantidad["CANTIDAD"] - $carrito;
						// actulizar vendidos en la remision
						$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", [
							"TOTAL_VENDIDOS" => $cantidad["VENDIDOS"] + $carrito,
							"VENDIDOS_REMISION[+]" => $carrito,
						], [
							"ID" => $cantidad["ID"]
						]);
						$restante = 0;
						break;	//3            5
					} else {
						//		var_dump("entroooo");
						$carrito = $carrito - $cantidad["CANTIDAD"];
						//	var_dump($carrito);
						// actulizar vendidos en la remision
						$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", [
							"TOTAL_VENDIDOS" => $cantidad["VENDIDOS"] + $cantidad["CANTIDAD"],
							"VENDIDOS_REMISION[+]" => $cantidad["CANTIDAD"],
						], [
							"ID" => $cantidad["ID"]
						]);
					}
				} else {
					//var_dump("no entro");
					$restante = 0;
					break;
				}
			} while ($restante == 0);
		}
		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
		$cant_nueva = $cant_anterior - $venta->PRODUCTOS[$i]->CANTIDAD_EN_CARRITO;
		$to_insert = [
			"ID_UBICACION" => $venta->PRODUCTOS[$i]->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $venta->PRODUCTOS[$i]->ID_PRODUCTO,
			"NOMBRE_PRODUCTO" => $nombre,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $cant_nueva,
			"CONCEPTO" => "Registra una nueva venta",
			"USUARIO_ACTUALIZACION" => $USUARIO
		];

		$r_update = $database->update(
			"TBL_INVENTARIO_EXISTENCIAS",
			[ // SET
				"CANTIDAD[-]" => $venta->PRODUCTOS[$i]->CANTIDAD_EN_CARRITO
			],
			[ // WHERE
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => $venta->PRODUCTOS[$i]->ID_UBICACION,
				"ID_PRODUCTO" => $venta->PRODUCTOS[$i]->ID_PRODUCTO,
				"CONTABLE" => 'T'
			]
		);
		$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
	}

	// Insertar el registro de la venta en TBL_CUSTOM_ELDESASTRE_REM_VENTAS por cada producto
	foreach ($venta->PRODUCTOS as $productoP) {
		$remision = $database->get(
			"TBL_CUSTOM_ELDESASTRE_REMISIONES",
			[
				"[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]
			],
			[
				"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_REMISION",
			],
			[
				"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO" => $productoP->ID_PRODUCTO,
				"TBL_CUSTOM_ELDESASTRE_REMISIONES.ACTIVO" => 1,
				"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO" => 1,
				"ORDER" => [
					"FECHA_CREACION" => "ASC",
					"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => "ASC"
				],
				"LIMIT" => [1, 0]
			]
		);
		$id_venta = $database->get("TBL_POS_VENTAS", ["ID"], ["TBL_POS_VENTAS.PRODUCTOS" => $productos]);
		$database->insert(
			"TBL_CUSTOM_ELDESASTRE_REM_VENTAS",
			[
				"ID_REMISION" => $remision['ID_REMISION'],
				//"ID_REMISION" => $cantidad2["ID_REMISION"],
				"ID_VENTA" => $id_venta['ID'], //PENDIENTE
				"ID_PRODUCTO" =>  $productoP->ID_PRODUCTO,
				"CANTIDAD" => $productoP->CANTIDAD_EN_CARRITO,
			]
		);
	}

	print_r(json_encode($response));
}, $entidad . "_insert_venta");

// ================ POST CONTAR VENTA EN REMISIONES ================= 

$router->map('POST', "$entidad/venta/remision/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$json = file_get_contents("php://input");
	$venta = json_decode($json);
	foreach ($venta as $key => $value) {
		$id_producto = $value->ID_PRODUCTO;
		//var_dump("ID_PRODUC: ".$value->ID_PRODUCTO." Cant: ".$value->CANTIDAD_EN_CARRITO);
		$vendidos = $value->CANTIDAD_EN_CARRITO;
		$remisiones["activas"] = $database->select("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CANTIDAD_RECIBIDA", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TOTAL_VENDIDOS", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO", "TBL_CUSTOM_ELDESASTRE_REMISIONES.FECHA_CREACION"], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO" => $id_producto, "TBL_CUSTOM_ELDESASTRE_REMISIONES.ACTIVO" => 1, "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "ASC", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => "ASC"]]);

		if ($remisiones["activas"]) {
			$response["success"] = "success";
			$response["message"] = "Remisiones activas encontrad@s";
			foreach ($remisiones["activas"] as $key => $value) {
				if ($value["CANTIDAD_RECIBIDA"] >= 0) { // 3
					$restantes[$key] = $value["CANTIDAD_RECIBIDA"] - $value["TOTAL_VENDIDOS"]; //3 - 0 = 3
					if ($vendidos >  0) { // 5
						$vendidos = $vendidos - $restantes[$key]; // 5 - 3 = 2
						if ($vendidos < 0) {
							$prueba[$key] = $value["CANTIDAD_RECIBIDA"] + $vendidos;
							$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["TOTAL_VENDIDOS" => $prueba[$key]], ["ID" => $value["ID"]]);
							//var_dump($prueba[$key]." ID ".$value["ID"]);
						} else {
							$prueba[$key] = $value["CANTIDAD_RECIBIDA"]; // 4 and 3
							$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["TOTAL_VENDIDOS" => $prueba[$key]], ["ID" => $value["ID"]]);
							//var_dump($prueba[$key]." ID ".$value["ID"]);
						}
						//var_dump($vendidos);

					}
				}
			}
		} else {
			$response["error"] = "error";
			$response["message"] = "No se encontraron remisiones activas";
		}
	}
	foreach ($venta as $key => $value) {
		$id_producto = $value->ID_PRODUCTO;
		//var_dump("ID_PRODUC: ".$value->ID_PRODUCTO." Cant: ".$value->CANTIDAD_EN_CARRITO);
		$vendidos = $value->CANTIDAD_EN_CARRITO; // 5
		$remisiones["activas"] = $database->select("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CANTIDAD_RECIBIDA", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TOTAL_VENDIDOS", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO", "TBL_CUSTOM_ELDESASTRE_REMISIONES.FECHA_CREACION", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.VENDIDOS_REMISION"], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO" => $id_producto, "TBL_CUSTOM_ELDESASTRE_REMISIONES.ACTIVO" => 1, "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "ASC", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => "ASC"]]);
		if ($remisiones["activas"]) {
			$response["success"] = "success";
			$response["message"] = "Remisiones activas encontrad@s";
			foreach ($venta as $key => $value) {
				$id_producto = $value->ID_PRODUCTO;
				$vendidos = $value->CANTIDAD_EN_CARRITO; // 5
				$remisiones["activas"] = $database->select("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CANTIDAD_RECIBIDA", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TOTAL_VENDIDOS", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO", "TBL_CUSTOM_ELDESASTRE_REMISIONES.FECHA_CREACION", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.VENDIDOS_REMISION"], ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO" => $id_producto, "TBL_CUSTOM_ELDESASTRE_REMISIONES.ACTIVO" => 1, "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "ASC", "TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => "ASC"]]);
				if ($remisiones["activas"]) {
					$response["success"] = "success";
					$response["message"] = "Remisiones activas encontrad@s";
					foreach ($remisiones["activas"] as $key => $value) {
						if ($value["VENDIDOS_REMISION"]  >= 0) { // 4 y 3
							$restantes[$key] = $value["TOTAL_VENDIDOS"] - $value["VENDIDOS_REMISION"]; // 4 - 4 = 0 y 3 - 1 = 2
							//var_dump("ID_PRODUC: ".$value["ID_PRODUCTO"]." Cant: ".$value["VENDIDOS_REMISION"]);
							if ($vendidos > 0) { // 5
								if ($vendidos > $restantes[$key]) {
									$vendidos = $vendidos - $restantes[$key]; // 5 - 0 = 5
									$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["VENDIDOS_REMISION" => $value["TOTAL_VENDIDOS"]], ["ID" => $value["ID"]]);
								} else {
									$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["VENDIDOS_REMISION[+]" => $vendidos], ["ID" => $value["ID"]]);
									$vendidos = 0;
								}
							}
						}
					}
				} else {
					$response["error"] = "error";
					$response["message"] = "No se encontraron remisiones activas";
				}
			}
		}
	}



	print_r(json_encode($response));
}, $entidad . "_update_venta_remision");

// ================ GET SINGLE PRODUCTO ================= 

$get_inventario_producto = new GetByDBOperation("VI_INVENTARIO_EXISTENCIAS");
$get_inventario_producto->columns = ["ID_INSTANCIA", "ID_PRODUCTO", "CATEGORIA", "SKU", "NOMBRE", "DESCRIPCION", "CARACTERISTICAS", "IMAGEN", "ACTIVO", "ID_UBICACION", "CANTIDAD", "PRECIO", "CONTABLE", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inventario_producto->where = ["ID_PRODUCTO" => $_REQUEST["id"], "ID_UBICACION" => $_REQUEST["ubi"], "ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/producto/", function () {
	global $get_inventario_producto;
	$response = $get_inventario_producto->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_producto");


// ================ SEARCH PRODUCTOS POS ================= 

$router->map('GET', "$entidad/buscar/", function () {
	global $database, $INSTANCIA;

	$busqueda = $_REQUEST["b"];
	$categoria = $_REQUEST["c"];
	$ubicacion = $_REQUEST["ubi"];
	$proveedor = $_REQUEST["prov"];
	$editorial = $_REQUEST["edit"];

	$response = [];
	$data = [];

	$where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION" => $ubicacion, "CANTIDAD[><]" => 0];
	$where_categoria = [];

	if ($categoria != "") {
		$where_categoria = ["CATEGORIA" => $categoria];
	}

	$where_proveedor = [];

	if ($proveedor != "") {
		$where_proveedor = ["CARACTERISTICAS[~]" => '"PROVEEDOR":"' . $proveedor . '"'];
	}

	$where_editorial = [];

	if ($editorial != "") {
		$where_editorial = ["CARACTERISTICAS[~]" => '"EDITORIAL":"' . $editorial . '"'];
	}

	$where = array_merge($where, $where_categoria);
	$where = array_merge($where, $where_proveedor);
	$where = array_merge($where, $where_editorial);

	if ($busqueda == "") {
		$where = ["AND" => $where, "ORDER" => ["TBL_INVENTARIO_PRODUCTOS.FECHA_ACTUALIZACION" => "DESC"]];
		$data = $database->select(
			"TBL_INVENTARIO_PRODUCTOS",
			["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO", "ID_INSTANCIA" => "ID_INSTANCIA"]],
			"*",
			$where
		);
		// var_dump($database->last());
		// print_r($database->last());
		// print_r($database->error());
	} else { // búsqueda

		$where_match =
			[
				"MATCH" => [
					"columns" => ["CATEGORIA", "NOMBRE", "DESCRIPCION", "CARACTERISTICAS", "SKU"],
					"keyword" => $busqueda,
					"mode" => "natural"
				]
			];

		$where = ["AND" => $where, 'LIMIT' => 20];
		$where = array_merge($where, $where_match);

		// $where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];
		//busqueda match
		$where_order_match = ['ORDER' => Medoo\Medoo::raw('MATCH (`CATEGORIA`, `NOMBRE`, `DESCRIPCION`, `CARACTERISTICAS`, `SKU`) AGAINST (\'"' . $busqueda . '"\' IN BOOLEAN MODE) DESC')];
		$where = array_merge($where, $where_order_match);

		$data = $database->select(
			"TBL_INVENTARIO_PRODUCTOS",
			["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO", "ID_INSTANCIA" => "ID_INSTANCIA"]],
			"*",
			$where
		);
		// print_r($database->last());
		// print_r($database->error());
		$producto = $database->select("TBL_INVENTARIO_PRODUCTOS", "*", ["SKU" => $busqueda, "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA]);

		if ($producto[0]["ID"]) {

			$response["producto"] = $producto[0]["ID"];
		}
	}

	// print( $database->last());

	$response["data"] = $data;
	$response["response"] = "success";

	print_r(json_encode($response));
}, $entidad . "_buscar_productos");


// ================ GET SALES  ================= 

$get_pos_ventas = new GetDBOperation("TBL_POS_VENTAS");
$get_pos_ventas->columns = ["TBL_POS_VENTAS.ID", "ID_INSTANCIA", "TIPO_DE_PAGO", "TOTAL", "PAGO_DIVIDIDO", "PAGA_CON", "CAMBIO", "TBL_POS_VENTAS.FECHA_CREACION", "TIPO_TARJETA", "FOLIO_BAUCHER", "PRODUCTOS", "TBL_SUPERADMIN_USUARIOS.NOMBRE"];
$get_pos_ventas->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["FECHA_CREACION" => "DESC"]];
$get_pos_ventas->join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]];
$router->map('GET', "$entidad/ventas/", function () {
	global $get_pos_ventas, $database, $INSTANCIA;
	$response = $get_pos_ventas->execute();
	/* $response['last']= $database -> last(); */
	if ($response["response"] === "success") {
		$total_ventas = $database->sum("TBL_POS_VENTAS", "TOTAL", ["ID_INSTANCIA" => $INSTANCIA]);
		$response["total_ventas"] = $total_ventas;
	}
	print_r(json_encode($response));
}, $entidad . "get_pos_ventas");

// ================ GET SALES UBI ================= 

$get_pos_ventas_ubi = new GetDBOperation("TBL_POS_VENTAS");
$get_pos_ventas_ubi->columns = [
	"TBL_POS_VENTAS.ID",
	"ID_INSTANCIA",
	"TIPO_DE_PAGO",
	"TOTAL",
	"PAGO_DIVIDIDO",
	"PAGA_CON",
	"CAMBIO",
	"TBL_POS_VENTAS.FECHA_CREACION",
	"TIPO_TARJETA",
	"FOLIO_BAUCHER",
	"BANCO",
	"CUENTA",
	"REFERENCIA",
	"FECHA",
	"NUMERO_ORDEN",
	"PRODUCTOS",
	"TIPO_SERVICIO_ENTREGA",
	"TOTAL_COMISION",
	"TBL_SUPERADMIN_USUARIOS.NOMBRE",
	"TBL_POS_FACTURA.ID (ID_FACTURA)"
];
$get_pos_ventas_ubi->where = ["TBL_POS_VENTAS.ID_UBICACION" => $_REQUEST["ubi"], "TBL_POS_VENTAS.ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.FECHA_CREACION[<>]" => [date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y"))) . ' 00:00:00', date("Y-m-d") . ' 23:59:59'], "ORDER" => ["FECHA_CREACION" => "DESC"]];
$get_pos_ventas_ubi->join = [
	"[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
	"[>]TBL_POS_FACTURA" => ["ID" => "ID_VENTA"]
];
$router->map('GET', "$entidad/ventas_ubi/", function () {
	global $get_pos_ventas_ubi, $database, $INSTANCIA;
	$response = $get_pos_ventas_ubi->execute();
	//var_dump($database -> last());
	$response['last']= $database -> last();
	if ($response["response"] === "success") {
		$total_ventas = $database->sum("TBL_POS_VENTAS", "TOTAL", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $_REQUEST["ubi"], "TBL_POS_VENTAS.FECHA_CREACION[<>]" => [date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y"))) . ' 00:00:00', date("Y-m-d") . ' 23:59:59']]);
		$response["total_ventas"] = $total_ventas;
	}
	print_r(json_encode($response));
}, $entidad . "get_pos_ventas_ubi");


// ================ DELETE (UPDATE) SALES UBI BORRADO LOGICO ================= 
$router->map('DELETE', "$entidad/venta/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];

	$database->action(function ($database) {
		global $response, $INSTANCIA, $USUARIO;
		$errores = false;
		$venta = $database->get("TBL_POS_VENTAS", ["ID", "ID_UBICACION", "PRODUCTOS", "ACTIVO"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["venta"]]);
		if (!$venta["ID"]) {
			$response = ["response" => "error", "message" => "El ID de venta no fue encontrado"];
			return false;
		}
		if ($venta["ACTIVO"] != 1) {
			$response = ["response" => "error", "message" => "La venta ya fue eliminada"];
			return false;
		}
		$venta_id = $venta["ID"];
		$productos_en_venta = json_decode($venta["PRODUCTOS"]);
		$ubicacion = $venta["ID_UBICACION"];

		$database->update("TBL_POS_VENTAS", ["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $venta_id]);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			return false;
		}
		// Suma las existencias de acurdo a la ubicacion de la venta
		foreach ($productos_en_venta as $key => $producto) {
			$where = ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $ubicacion, "ID_PRODUCTO" => $producto->ID_PRODUCTO];
			$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
			$database->update(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"CANTIDAD[+]" => $producto->CANTIDAD_EN_CARRITO,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				$where
			);
			if ($database->error()[2]) { //error en db
				$response = ["response" => "error", "message" => "Error al actualizar los datos"];
				$response["errors"]	= $database->error()[2];
				$errores = true;
			} else {
				$where = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $producto->ID_PRODUCTO
				];
				$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
				$where = [
					"ID_PRODUCTO" => $producto->ID_PRODUCTO,
					"ID_UBICACION" => $ubicacion
				];
				$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
				$cant_nueva = $cant_anterior + $producto->CANTIDAD_EN_CARRITO;
				$to_insert = [
					"ID_UBICACION" => $ubicacion,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $producto->ID_PRODUCTO,
					"NOMBRE_PRODUCTO" => $nombre,
					"ID_EXISTENCIA" => $id_existencia,
					"CANTIDAD_ANTERIOR" => $cant_anterior,
					"CANTIDAD_NUEVA" => $cant_nueva,
					"CONCEPTO" => "Cancela una venta y se elimina",
					"USUARIO_ACTUALIZACION" => $USUARIO
				];
				$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
			}
			//$response[$producto->ID_PRODUCTO] = $database->last();	
		}
		if ($errores) {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_delete_pos_venta");

// ================ GET SALE  ================= 

$get_pos_venta = new GetByDBOperation("TBL_POS_VENTAS");
$get_pos_venta->columns = ["ID", "ID_INSTANCIA", "TIPO_DE_PAGO", "TOTAL", "PAGA_CON", "CAMBIO", "FECHA_CREACION", "TIPO_TARJETA", "FOLIO_BAUCHER", "PRODUCTOS", "BANCO", "CUENTA", "REFERENCIA", "FECHA", "HORA"];
$get_pos_venta->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/venta/", function () {
	global $get_pos_venta;
	$response = $get_pos_venta->execute();
	print_r(json_encode($response));
}, $entidad . "_get_pos_venta");


// ================ GET SALES FILTER BY FECHA, EDITORIAL OR PROVEEDOR ================= 

$router->map('GET', "$entidad/ventas/filtros/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];

	$total_ventas = 0;

	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	$tipo_pago = $_REQUEST["tipo_pago"];
	$usuario = $_REQUEST["usuario"];
	$categoria = $_REQUEST["cat"];
	$tipo_servicio_entrega = $_REQUEST["tipo_servicio_entrega"];
	$tipo_tarjeta = $_REQUEST["tipo_tarjeta"];

	$where = ["ID_UBICACION" => $_REQUEST['ubi'], "ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];

	if ($fecha_inicial != "" && $fecha_final != "") {
		$where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}
	if ($tipo_pago != "") {
		$where_tipo_pago = ["OR" => ["TIPO_DE_PAGO" => $tipo_pago, "AND" => ["TIPO_DE_PAGO" => "dividido", "PAGO_DIVIDIDO[~]" => $tipo_pago]]];
		$where = array_merge($where, $where_tipo_pago);
	}
	if ($usuario != "") {
		$where_usuario = ["TBL_POS_VENTAS.USUARIO_CREACION" => $usuario];
		$where = array_merge($where, $where_usuario);
	}

	$ventas = $database->select(
		"TBL_POS_VENTAS",
		["[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]],
		[
			"TBL_POS_VENTAS.ID",
			"ID_INSTANCIA",
			"TIPO_DE_PAGO",
			"TOTAL",
			"PAGO_DIVIDIDO",
			"PAGA_CON",
			"CAMBIO",
			"TBL_POS_VENTAS.FECHA_CREACION",
			"TIPO_TARJETA",
			"BANCO",
			"CUENTA",
			"REFERENCIA",
			"FECHA",
			"NUMERO_ORDEN",
			"FOLIO_BAUCHER",
			"TBL_POS_VENTAS.FECHA_CREACION",
			"PRODUCTOS",
			"TIPO_SERVICIO_ENTREGA",
			"TBL_SUPERADMIN_USUARIOS.NOMBRE"
		],
		$where
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	if ($_REQUEST['cat'] && $categoria != "" && $categoria != null) {
		$ventas_por_cat = [];
		foreach ($ventas as $venta) {
			foreach (json_decode($venta['PRODUCTOS']) as $cat) {
				if ($cat->CATEGORIA === $categoria) {
					array_push($ventas_por_cat, $venta);
				}
			}
		}

		$ventas_unicas = array();
		$ventas_encontradas = array_unique($ventas_por_cat, SORT_REGULAR);
		foreach ($ventas_encontradas as $key) {
			array_push($ventas_unicas, $key);
		}

		$ventas = $ventas_unicas;

		$nuevas_ventas = array();

		foreach ($ventas as $venta) {
			$productos_nv = array();
			$total_productos = 0;
			foreach (json_decode($venta['PRODUCTOS']) as $cat) {
				if ($cat->CATEGORIA === $categoria) {
					array_push($productos_nv, $cat);
					$total_productos += $cat->PRECIO;
				}
			}
			$venta['PRODUCTOS'] = json_encode($productos_nv);
			$venta['TOTAL'] = $total_productos;
			$venta['PAGA_CON'] = null;
			$venta['CAMBIO'] = null;
			array_push($nuevas_ventas, $venta);
		}

		$ventas = $nuevas_ventas;
	}

	if (!isset($_REQUEST["editorial"]) && !isset($_REQUEST["proveedor"])) {
		$suma = 0;
		if ($tipo_pago != "" && $tipo_pago != "dividido") {
			foreach ($ventas as $key => $venta) {
				$pago_dividido = json_decode($venta["PAGO_DIVIDIDO"]);
				if ($pago_dividido) {
					$total_venta = 0;
					foreach ($pago_dividido as $key2 => $pd) {
						if (strcasecmp($pd->TIPO_DE_PAGO, $tipo_pago) == 0) {
							$suma += floatval($pd->PAGO);
							$total_venta += floatval($pd->PAGO);
						}
					}
					$ventas[$key]["TOTAL"] = $total_venta;
				} else {
					$suma += $venta["TOTAL"];
				}
			}
		} else {
			if ($_REQUEST['cat'] && $categoria != "" && $categoria != null) {
				foreach ($ventas as $key => $venta) {
					$pago_dividido = json_decode($venta["PAGO_DIVIDIDO"]);
					if ($pago_dividido) {
						$total_venta = 0;
						foreach ($pago_dividido as $key2 => $pd) {
							if (strcasecmp($pd->TIPO_DE_PAGO, $tipo_pago) == 0) {
								$suma += floatval($pd->PAGO);
								$total_venta += floatval($pd->PAGO);
							}
						}
						$ventas[$key]["TOTAL"] = $total_venta;
					} else {
						$suma += $venta["TOTAL"];
					}
				}
			} else {
				$suma = $database->sum("TBL_POS_VENTAS", "TOTAL", $where);
			}
		}
		$total_ventas = $suma;
		$response["total_ventas"] = $total_ventas;
		$response["data"] = $ventas;
		print_r(json_encode($response));
		die();
	}
	$productos_filtrados = [];

	$editorial = $_REQUEST["editorial"];
	$proveedor = $_REQUEST["proveedor"];

	foreach ($ventas as $venta) {
		$productos_en_venta = json_decode($venta["PRODUCTOS"]);
		foreach ($productos_en_venta as $producto_en_venta) {
			//var_dump($producto_en_venta);
			$id_producto = $producto_en_venta->ID_PRODUCTO;
			$producto = $database->get("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE", "SKU", "CARACTERISTICAS", "CATEGORIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_producto]);
			//var_dump($producto);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
			if ($producto["CATEGORIA"]) {
				$caracteristicas = json_decode($producto["CARACTERISTICAS"]);
				// Todos los editoriales y proveedores
				if ($editorial == "" && $proveedor == "") {
					if (isset($caracteristicas->EDITORIAL) || isset($caracteristicas->PROVEEDOR)) {
						// Datos de venta
						$producto["ID_VENTA"] = $venta["ID"];
						$producto["TIPO_DE_PAGO"] = $venta["TIPO_DE_PAGO"];
						$producto["FECHA_CREACION"] = $venta["FECHA_CREACION"];
						$producto["FECHA"] = $venta["FECHA_CREACION"];
						$producto["USUARIO"] = $venta["NOMBRE"];
						// Datos de producto en venta
						$producto["PRECIO"] = round($producto_en_venta->PRECIO * $producto_en_venta->CANTIDAD_EN_CARRITO, 2);
						$producto["CANTIDAD"] = $producto_en_venta->CANTIDAD_EN_CARRITO;
						array_push($productos_filtrados, $producto);
						$total_ventas += $producto["PRECIO"];
					}
				} else if ($editorial != "" && $proveedor != "") { //AND
					if ($caracteristicas->EDITORIAL === $editorial && $caracteristicas->PROVEEDOR === $proveedor) {
						// Datos de venta
						$producto["ID_VENTA"] = $venta["ID"];
						$producto["TIPO_DE_PAGO"] = $venta["TIPO_DE_PAGO"];
						$producto["FECHA_CREACION"] = $venta["FECHA_CREACION"];
						$producto["USUARIO"] = $venta["NOMBRE"];
						$producto["FECHA"] = $venta["FECHA_CREACION"];
						// Datos de producto en venta
						$producto["PRECIO"] = round($producto_en_venta->PRECIO * $producto_en_venta->CANTIDAD_EN_CARRITO, 2);
						$producto["CANTIDAD"] = $producto_en_venta->CANTIDAD_EN_CARRITO;
						array_push($productos_filtrados, $producto);
						$total_ventas += $producto["PRECIO"];
					}
				} else if ($editorial != "") {
					if (isset($caracteristicas->EDITORIAL)) {
						if ($caracteristicas->EDITORIAL === $editorial) {
							// Datos de venta
							$producto["ID_VENTA"] = $venta["ID"];
							$producto["TIPO_DE_PAGO"] = $venta["TIPO_DE_PAGO"];
							$producto["FECHA_CREACION"] = $venta["FECHA_CREACION"];
							$producto["USUARIO"] = $venta["NOMBRE"];
							$producto["FECHA"] = $venta["FECHA_CREACION"];
							// Datos de producto en venta
							$producto["PRECIO"] = round($producto_en_venta->PRECIO * $producto_en_venta->CANTIDAD_EN_CARRITO, 2);
							$producto["CANTIDAD"] = $producto_en_venta->CANTIDAD_EN_CARRITO;
							array_push($productos_filtrados, $producto);
							$total_ventas += $producto["PRECIO"];
						}
					}
				} else if ($proveedor != "") {
					if (isset($caracteristicas->PROVEEDOR)) {
						if ($caracteristicas->PROVEEDOR === $proveedor) {
							// Datos de venta
							$producto["ID_VENTA"] = $venta["ID"];
							$producto["TIPO_DE_PAGO"] = $venta["TIPO_DE_PAGO"];
							$producto["FECHA_CREACION"] = $venta["FECHA_CREACION"];
							$producto["USUARIO"] = $venta["NOMBRE"];
							$producto["FECHA"] = $venta["FECHA_CREACION"];
							// Datos de producto en venta
							$producto["PRECIO"] = round($producto_en_venta->PRECIO * $producto_en_venta->CANTIDAD_EN_CARRITO, 2);
							$producto["CANTIDAD"] = $producto_en_venta->CANTIDAD_EN_CARRITO;
							array_push($productos_filtrados, $producto);
							$total_ventas += $producto["PRECIO"];
						}
					}
				}
			}
		}
	}

	$response["data"] = $productos_filtrados;
	$response["total_ventas"] = $total_ventas;
	print_r(json_encode($response));
}, $entidad . "get_pos_ventas_filtros");


// ================ GET SALES PROVEEDOR ================= 

$router->map('GET', "$entidad/venta_pro/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	//	$categoria =  "Librería"; //$_REQUEST["categoria"];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "DESC"]];

	if ($fecha_final != "" && $fecha_final != "") {
		$where_fecha = ["FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}

	$ventas = $database->select("TBL_POS_VENTAS", ["ID_INSTANCIA", "FECHA_CREACION", "PRODUCTOS"], $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$Pro['PROVEEDORES'] = array();
	$Pro['TOTAL'] = array();
	$Pro['GANANCIA'] = array();


	foreach ($ventas as $key => $venta) {
		$productos = json_decode($venta['PRODUCTOS']);
		foreach ($productos as $k => $producto) {
			$id_producto = $producto->ID_PRODUCTO;
			$cantidad = $producto->CANTIDAD_EN_CARRITO;
			$precio = $producto->PRECIO;

			$tblproducto = $database->get("TBL_INVENTARIO_EXISTENCIAS", ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]], ["ID_PRODUCTO", "PRECIO", "TIPO_COSTO", "ADQUISICION", "VAL_COSTO", "CATEGORIA", "CARACTERISTICAS"], ["TBL_INVENTARIO_EXISTENCIAS.ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $id_producto]);
			$caracteristicas = json_decode($tblproducto['CARACTERISTICAS']);
			$proveedor = $caracteristicas->PROVEEDOR;

			if ($proveedor != null) {

				//var_dump($tblproducto);
				$cantidad = $producto->CANTIDAD;
				//var_dump($proveedor);
				$tipo = $tblproducto['TIPO_COSTO'];
				$valor = $tblproducto['VAL_COSTO'];

				//array_push($Pro['PROVEEDORES'],$proveedor);


				if (count($Pro['PROVEEDORES']) != 0) {
					$j = count($Pro['PROVEEDORES']) + 1;
					//var_dump($j);
					for ($i = 0; $i < $j; $i++) {
						if ($Pro['PROVEEDORES'][$i] == $proveedor) {
							if ($tipo == "porcentaje") {
								$total = (($precio / $cantidad) * $valor) * $cantidad;
								$ganancia = $precio - $total;
								$Pro['TOTAL'][$i] = $total + $Pro['TOTAL'][$i];
								$Pro['GANANCIA'][$i] = $ganancia + $Pro['GANANCIA'][$i];
							} else {
								$total = $valor;
								$ganancia = $precio - $total;
								$Pro['GANANCIA'][$i] = $ganancia + $Pro['GANANCIA'][$i];
								$Pro['TOTAL'][$i] = $total + $Pro['TOTAL'][$i];
							}
							$i = $j;
						}
						if (count($pro) == $i) {
							array_push($Pro['PROVEEDORES'], $proveedor);
							if ($tipo == "porcentaje") {
								$total = (($precio / $cantidad) * $valor) * $cantidad;
								$ganancia = $precio - $total;
								array_push($Pro['GANANCIA'], $ganancia);
								array_push($Pro['TOTAL'], $total);
							} else {
								$total = $valor;
								$ganancia = $precio - $total;
								array_push($Pro['GANANCIA'], $ganancia);
								array_push($Pro['TOTAL'], $total);
							}
						}
					}
				} else {
					array_push($Pro['PROVEEDORES'], $proveedor);
					if ($tipo == "porcentaje") {
						$total = (($precio / $cantidad) * $valor) * $cantidad;
						$ganancia = $precio - $total;
						array_push($Pro['GANANCIA'], $ganancia);
						array_push($Pro['TOTAL'], $total);
					} else {
						$total = $valor;
						$ganancia = $precio - $total;
						array_push($Pro['GANANCIA'], $ganancia);
						array_push($Pro['TOTAL'], $total);
					}
				}
			}

			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
	}
	//var_dump ($Pro);
	$datos = array(
		array(
			"PROVEEDOR" => $Pro["PROVEEDORES"][0], "TOTAL" => $Pro["TOTAL"][0], "GANANCIA" => $Pro["GANANCIA"][0]
		)
	);
	$j = count($Pro['PROVEEDORES']);
	for ($i = 1; $i < $j; $i++) {
		$a["PROVEEDOR"] = $Pro["PROVEEDORES"][$i];
		$a["TOTAL"] = $Pro["TOTAL"][$i];
		$a["GANANCIA"] = $Pro["GANANCIA"][$i];
		array_push($datos, $a);
	}

	$response["data"] = $datos;


	print_r(json_encode($response));
}, $entidad . "get_pos_venta_pro");

// ============== GET-USUARIOS =============================
$router->map('GET', "$entidad/usuarios/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$usuarios = $database->query(
		"SELECT DISTINCT TBL_SUPERADMIN_USUARIOS.ID, TBL_SUPERADMIN_USUARIOS.NOMBRE  FROM TBL_POS_VENTAS INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_POS_VENTAS.USUARIO_CREACION = TBL_SUPERADMIN_USUARIOS.ID WHERE ID_INSTANCIA = $INSTANCIA"
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	/* $response['last']= $database -> last();		 */
	$response["data"] = $usuarios;
	print_r(json_encode($response));
}, $entidad . "get_pos_usuarios");

// ================ INSERTAR FACTURA ================= 

$router->map('POST', "$entidad/factura/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Se ha creado el registro de la factura"];
	$json 	= 	file_get_contents("php://input");
	$data   =	json_decode($json);

	$database->insert(
		"TBL_POS_FACTURA",
		[
			"ID_UBICACION" => $data->ID_UBICACION,
			"ID_VENTA" => $data->ID_VENTA,
			"RFC" => $data->RFC,
			"NOMBRE" => $data->NOMBRE,
			"TIPO_FACTURA" => $data->TIPO_FACTURA,
			"EMAIL" => $data->EMAIL
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo (json_encode($response));
		die();
	}
	echo (json_encode($response));
});

// ================ UPDATE FACTURA ================= 

$router->map('PUT', "$entidad/factura/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Se ha actualizado el registro de la factura"];
	$json 	= 	file_get_contents("php://input");
	$data   =	json_decode($json);

	$database->update(
		"TBL_POS_FACTURA",
		[
			"STATUS" => $data->STATUS,
			"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
		],
		[
			"ID_VENTA" => $data->ID
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo (json_encode($response));
		die();
	}
	echo (json_encode($response));
});

// ================ UPDATE ALL FACTURA =================

$router->map('PUT', "$entidad/factura/all/[i:id]/", function ($id) {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Se ha actualizado el registro de la factura"];
	$json 	= 	file_get_contents("php://input");
	$data   =	json_decode($json);

	$database->update(
		"TBL_POS_FACTURA",
		[
			"NOMBRE" => $data->nombre,
			"RFC" => $data->rfc,
			"EMAIL" => $data->email,
			"TIPO_FACTURA" => $data->tipo
		],
		[
			"ID" => $id
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo (json_encode($response));
		die();
	}

	echo (json_encode($response));
});

// ================ GET FACTURAS ================= 

$router->map('GET', "$entidad/factura/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$sucursal = $_REQUEST["ubi"];
	$facturas = $database->query(
		"SELECT V.ID, TOTAL, RFC, NOMBRE, EMAIL, STATUS, TIPO_DE_PAGO,F.TIPO_FACTURA,V.FECHA_CREACION,V.PRODUCTOS, F.FECHA_ACTUALIZACION FROM TBL_POS_VENTAS V INNER JOIN TBL_POS_FACTURA F ON V.ID = F.ID_VENTA WHERE V.ID_UBICACION = $sucursal ORDER BY V.FECHA_CREACION DESC"
	)->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo (json_encode($response));
		die();
	}
	$response["data"] = $facturas;
	echo (json_encode($response));
});

// ================ GET FILTER FACTURAS ================= 

$get_facturas_filter = new GetDBOperation("TBL_POS_FACTURA");

$ubicacion = $_REQUEST['ubi'];
$fecha_inicial = $_REQUEST["fecha_inicial"];
$fecha_final = $_REQUEST["fecha_final"];
$status = $_REQUEST['status'];
$categoria = $_REQUEST['categoria'];

$get_facturas_filter->columns = ["ID_VENTA(ID)", "RFC", "NOMBRE", "TIPO_FACTURA", "TIPO_DE_PAGO", "TOTAL", "EMAIL", "PRODUCTOS", "TBL_POS_FACTURA.FECHA_CREACION(FECHA_CREACION_FACTURA)", "STATUS", "TBL_POS_VENTAS.FECHA_CREACION"];

$get_facturas_filter->join = ["[><]TBL_POS_VENTAS" => ["ID_VENTA" => "ID"]];

$where = ["TBL_POS_FACTURA.ID_UBICACION" => $ubicacion, "ORDER" => ["TBL_POS_FACTURA.FECHA_CREACION" => "DESC"]];

//Filtros

//Fecha
if ($fecha_inicial != "" && $fecha_final != "") {
	$where_fecha = ["TBL_POS_FACTURA.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
	$where = array_merge($where, $where_fecha);
}

//Status
if ($status) {
	$where_stat = ["STATUS" => $status];
	$where = array_merge($where, $where_stat);
}

$get_facturas_filter->where = $where;

$router->map('GET', "$entidad/filter/facturas", function () {
	global $get_facturas_filter;

	$response = $get_facturas_filter->execute();

	/**
	 * Filtro por categoria
	 * (Separa todos los productos de una venta por las diferentes categorias de estos)
	 **/

	if ($_REQUEST['categoria']) {
		$facturas_filtradas = array();
		foreach ($response['data'] as $factura) {
			$productos_filtrados_categoria = array();
			foreach (json_decode($factura['PRODUCTOS']) as $producto) {
				if ($producto->CATEGORIA == $_REQUEST['categoria']) {
					array_push($productos_filtrados_categoria, $producto);
				}
			}
			if (count($productos_filtrados_categoria) > 0) {
				$factura['PRODUCTOS'] = json_encode($productos_filtrados_categoria);
				array_push($facturas_filtradas, $factura);
			}
		}

		// print_r(json_encode($facturas_filtradas));
		$response['data'] = $facturas_filtradas;
		print_r(json_encode($response));
	} else {
		print_r(json_encode($response));
	}
}, $entidad . "get_filter_facturas");

// ================ GET FACTURA =================

$router->map('GET', "$entidad/factura/[i:id]/", function ($id) {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$factura = $database->query(
		"SELECT * FROM TBL_POS_FACTURA WHERE ID = $id"
	)->fetch();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo (json_encode($response));
		die();
	}

	$response["data"] = $factura;
	echo (json_encode($response));
}, $entidad . "_get_pos_factura_id");

// ================ GET SALES POR FECHA Y TIPO DE PAGO ================= 
$router->map('GET', "$entidad/ventas/fecha/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];

	$total_ventas = 0;
	$fecha = $_REQUEST["fecha"];
	$tipo_pago = $_REQUEST["tipo_pago"];
	$usuario = $_REQUEST["usuario"];
	$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	if ($fecha != "") {
		$where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[~]" => [$fecha]];
		$where = array_merge($where, $where_fecha);
	}
	if ($tipo_pago != "") {
		$where_tipo_pago = ["OR" => ["TIPO_DE_PAGO" => $tipo_pago, "AND" => ["TIPO_DE_PAGO" => "dividido", "PAGO_DIVIDIDO[~]" => $tipo_pago]]];
		$where = array_merge($where, $where_tipo_pago);
	}
	if ($usuario != "") {
		$where_usuario = ["TBL_POS_VENTAS.USUARIO_CREACION" => $usuario];
		$where = array_merge($where, $where_usuario);
	}

	$ventas = $database->select("TBL_POS_VENTAS", ["[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["ID_INSTANCIA", "TIPO_DE_PAGO", "TOTAL", "PAGO_DIVIDIDO", "TBL_POS_VENTAS.FECHA_CREACION", "TBL_SUPERADMIN_USUARIOS.NOMBRE"], $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$suma = 0;
	if ($tipo_pago != "" && $tipo_pago != "dividido") {
		foreach ($ventas as $key => $venta) {
			$pago_dividido = json_decode($venta["PAGO_DIVIDIDO"]);
			if ($pago_dividido) {
				$total_venta = 0;
				foreach ($pago_dividido as $key2 => $pd) {
					if (strcasecmp($pd->TIPO_DE_PAGO, $tipo_pago) == 0) {
						$suma += floatval($pd->PAGO);
						$total_venta += floatval($pd->PAGO);
					}
				}
				$ventas[$key]["TOTAL"] = $total_venta;
			} else {
				$suma += $venta["TOTAL"];
			}
		}
	} else {
		$suma = $database->sum("TBL_POS_VENTAS", "TOTAL", $where);
	}
	$total_ventas = $suma;
	$response["total_ventas"] = $total_ventas;
	$response["data"] = $ventas;
	print_r(json_encode($response));
}, $entidad . "_get_pos_ventas_fechas");

// ================ GET CORTES DIARIOS  =================
$get_pos_cortes = new GetDBOperation("TBL_POS_CORTE_DIARIO");
$get_pos_cortes->columns = ["TBL_POS_CORTE_DIARIO.ID", "FECHA", "TBL_SUPERADMIN_USUARIOS.NOMBRE", "FONDO_FINAL", "VENTAS_TOTALES"];
$get_pos_cortes->join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR" => "ID"]];
$get_pos_cortes->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/cortes/", function () {
	global $get_pos_cortes;
	$response = $get_pos_cortes->execute();
	print_r(json_encode($response));
}, $entidad . "_get_pos_cortes");

//================================= INSERT - CORTE===================
$insert_pos_corte = new InsertDBOperation("TBL_POS_CORTE_DIARIO", ["ID_VENDEDOR", "FECHA", "FONDO_INICIAL", "VENTAS_EFECTIVO", "VENTAS_TERMINAL", "TRANSFERENCIAS", "GASTOS", "PROPINAS", "RETIROS", "FONDO_FINAL", "VENTAS_TOTALES"]);
$insert_pos_corte->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map("POST", "$entidad/corte/", function () {
	global $insert_pos_corte, $database, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$ad = json_decode($json);

	$response = $insert_pos_corte->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pos_corte");

// ================ GET SINGLE CORTE  =================
$get_pos_corte = new GetByDBOperation("TBL_POS_CORTE_DIARIO");
$get_pos_corte->columns = ["ID_VENDEDOR", "FECHA", "FONDO_INICIAL", "VENTAS_EFECTIVO", "VENTAS_TERMINAL", "TRANSFERENCIAS", "GASTOS", "PROPINAS", "RETIROS", "FONDO_FINAL", "VENTAS_TOTALES"];
$get_pos_corte->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/corte/", function () {
	global $get_pos_corte;
	$response = $get_pos_corte->execute();
	print_r(json_encode($response));
}, $entidad . "_get_pos_corte");

// ================ UPDATE CORTE ================= 
$update_pos_corte = new UpdateDBOperation("TBL_POS_CORTE_DIARIO",  ["ID_VENDEDOR", "FECHA_ACTUALIZACION", "FONDO_INICIAL", "VENTAS_EFECTIVO", "VENTAS_TERMINAL", "TRANSFERENCIAS", "GASTOS", "PROPINAS", "RETIROS", "FONDO_FINAL", "VENTAS_TOTALES"], "ID");
$router->map('PUT', "$entidad/corte/", function () {
	global $update_pos_corte, $database;
	$response = $update_pos_corte->execute();
	print_r(json_encode($response));
}, $entidad . "_update_pos_corte");


// ============== GET-USUARIOS CON PERMISOS A MÓDULO Y CON VENTAS =============================
$router->map('GET', "$entidad/usuarios/modulo/", function () {
	global $database, $INSTANCIA;
	$fecha = $_REQUEST["fecha"];
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$usuarios = $database->query(
		"SELECT DISTINCT TBL_SUPERADMIN_USUARIOS.ID, TBL_SUPERADMIN_USUARIOS.NOMBRE  FROM TBL_POS_VENTAS INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_POS_VENTAS.USUARIO_CREACION = TBL_SUPERADMIN_USUARIOS.ID WHERE ID_INSTANCIA = $INSTANCIA AND TBL_POS_VENTAS.ACTIVO = 1 AND TBL_POS_VENTAS.FECHA_CREACION LIKE '%$fecha%'"
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["data"] = $usuarios;
	print_r(json_encode($response));
}, $entidad . "_get_pos_usuarios_modulo_ventas");

// ================ GET CORTES POR FECHA Y USUARIO ================= 
$router->map('GET', "$entidad/cortes/filtros/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];

	$total_ventas = 0;
	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];

	$usuario = $_REQUEST["usuario"];
	$where = ["ID_INSTANCIA" => $INSTANCIA];
	if ($fecha_final != "" && $fecha_final != "") {
		$where_fecha = ["TBL_POS_CORTE_DIARIO.FECHA[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}
	if ($usuario != "") {
		$where_usuario = ["TBL_POS_CORTE_DIARIO.ID_VENDEDOR" => $usuario];
		$where = array_merge($where, $where_usuario);
	}
	$cortes = $database->select("TBL_POS_CORTE_DIARIO", ["[><]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR" => "ID"]], ["TBL_POS_CORTE_DIARIO.ID", "FECHA", "TBL_SUPERADMIN_USUARIOS.NOMBRE", "FONDO_FINAL", "VENTAS_TOTALES"], $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["data"] = $cortes;
	print_r(json_encode($response));
}, $entidad . "_get_pos_cortes_filtros");

// ============== GET-USUARIOS CON CORTES =============================
$router->map('GET', "$entidad/usuarios/cortes/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$usuarios = $database->query(
		"SELECT DISTINCT TBL_SUPERADMIN_USUARIOS.ID, TBL_SUPERADMIN_USUARIOS.NOMBRE  FROM TBL_POS_CORTE_DIARIO INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_POS_CORTE_DIARIO.ID_VENDEDOR = TBL_SUPERADMIN_USUARIOS.ID WHERE ID_INSTANCIA = $INSTANCIA "
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["data"] = $usuarios;
	print_r(json_encode($response));
}, $entidad . "_get_pos_usuarios_cortes");

// ============== GET CANASTAS =============================
$router->map('GET', "$entidad/canastas/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$data = $database->query(
		"SELECT DATA FROM TBL_POS_CANASTAS WHERE ID_INSTANCIA = $INSTANCIA AND ID_USUARIO = $USUARIO "
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo json_encode($response);
		die();
	}
	if ($data == []) {
		$response["data"] = [];
	} else {
		$response["data"] = json_decode($data[0]['DATA']);
	}
	echo json_encode($response);
}, $entidad . "_get_pos_canastas");

// ============== GET CANASTAS LISTADO=============================
$router->map('GET', "$entidad/canastas/listado/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$id = $_REQUEST["id"];
	if ($id != "") {
		$where = "AND ID_USUARIO = $USUARIO";
	}
	$data = $database->query(
		"SELECT ID_USUARIO , NOMBRE as NOMBRE_USUARIO, DATA FROM TBL_POS_CANASTAS JOIN TBL_SUPERADMIN_USUARIOS ON TBL_SUPERADMIN_USUARIOS.ID=TBL_POS_CANASTAS.ID_USUARIO WHERE TBL_POS_CANASTAS.ID_INSTANCIA = $INSTANCIA $where"
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo json_encode($response);
		die();
	}
	if ($data == []) {
		$response["data"] = [];
	} else {
		$canastas = [];
		foreach ($data as $key => $value) {
			array_push($canastas, ["ID_USUARIO" => $value[ID_USUARIO], "NOMBRE_USUARIO" => $value[NOMBRE_USUARIO], "DATA" => json_decode($value[DATA])]);
		}
		$response["data"] = $canastas;
	}
	print_r(json_encode($response));
}, $entidad . "_get_pos_canastas_listado");

// ============== POST CANASTAS =============================
$router->map('POST', "$entidad/canastas/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$request = json_decode(file_get_contents("php://input"), true);
	$response = ["response" => "success", "message" => "Datos actualizados"];

	$data = $database->query(
		"SELECT DATA FROM TBL_POS_CANASTAS WHERE ID_INSTANCIA = $INSTANCIA AND ID_USUARIO = $USUARIO"
	)->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo json_encode($response);
		die();
	}

	if (count($data) == 0) {
		$database->insert(
			"TBL_POS_CANASTAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $USUARIO,
				"DATA" => json_encode($request["data"])
			]
		);
	} else {
		$database->update(
			"TBL_POS_CANASTAS",
			[
				"DATA" => json_encode($request["data"])
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $request["id_usuario"]
			]
		);
	}

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo json_encode($response);
		die();
	}

	echo json_encode($response);
}, $entidad . "_post_pos_canastas");

// ================ GET SINGLE COMISION  =================
$get_pos_comision = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
$get_pos_comision->columns = ["ID", "ID_INSTANCIA", "KEY", "VALUE"];
$get_pos_comision->where = ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "ComisionVendedor"];
$router->map('GET', "$entidad/comision/", function () {
	global $get_pos_comision;
	$response = $get_pos_comision->execute();
	print_r(json_encode($response));
}, $entidad . "get_pos_comision");

//================================= INSERT GARANTIA===================
$insert_pos_garantia = new InsertDBOperation("TBL_POS_DEVOLUCIONES_GARANTIAS", ["ID_VENTA", "ID_PRODUCTO", "ID_UBICACION", "CANTIDAD", "MOTIVO"]);
$insert_pos_garantia->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map("POST", "$entidad/garantia/", function () {
	global $insert_pos_garantia, $database, $INSTANCIA;
	$response = $insert_pos_garantia->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pos_garantia");

//================================= UPDATE STATUS GARANTIA===================
$router->map('PUT', "$entidad/status_garantia/", function () {
	global  $INSTANCIA, $USUARIO, $database;

	$id_garantia = $_REQUEST["id"];

	$garantia =  $database->select("TBL_POS_DEVOLUCIONES_GARANTIAS", "*", ["ID" => $id_garantia]);
	$estado_actual = $garantia[0]["STATUS"];
	$cantidad = $garantia[0]["CANTIDAD"];
	switch ($estado_actual) {
		case 'Devolución recibida':
			$r = $database->update("TBL_POS_DEVOLUCIONES_GARANTIAS", ["STATUS" => "Enviada a proveedor"], ["ID" => $id_garantia]);
			break;
		case 'Enviada a proveedor':
			$r = $database->update("TBL_POS_DEVOLUCIONES_GARANTIAS", ["STATUS" => "Cubierta por proveedor"], ["ID" => $id_garantia]);
			$i = $database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD[+]" => $cantidad], ["ID_PRODUCTO" => $garantia[0]["ID_PRODUCTO"], "ID_UBICACION" => $garantia[0]["ID_UBICACION"]]);
			break;
		case 'Cubierta por proveedor':
			$r = $database->update("TBL_POS_DEVOLUCIONES_GARANTIAS", ["STATUS" => "Devolución recibida"], ["ID" => $id_garantia]);
			break;
	}

	$response = ["response" => "success", "message" => "Datos actualizados"];
	$response["e"] = $i;

	print_r(json_encode($response));
}, $entidad . "_update_status_garantia");

// =================== INSERT CAMBIO ===================
$insert_pos_cambio = new InsertDBOperation("TBL_POS_DEVOLUCIONES_CAMBIOS", ["ID_VENTA", "ID_PRODUCTO_ANTERIOR", "ID_PRODUCTO_NUEVO", "ID_UBICACION", "CANTIDAD", "MOTIVO", "PAGO_ANTERIOR", "PAGO_NUEVO", "DIFERENCIA_DE_PRECIOS"]);
$insert_pos_cambio->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/cambio/", function () {
	global $insert_pos_cambio, $database, $INSTANCIA;
	$response = $insert_pos_cambio->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pos_cambio");

// =================== GET ALL GARANTIAS =================== 
$get_pos_garantias = new GetDBOperation("TBL_POS_DEVOLUCIONES_GARANTIAS");
$get_pos_garantias->columns = ["TBL_POS_DEVOLUCIONES_GARANTIAS.ID", "TBL_POS_DEVOLUCIONES_GARANTIAS.ID_INSTANCIA", "TBL_POS_DEVOLUCIONES_GARANTIAS.ID_VENTA", "TBL_POS_DEVOLUCIONES_GARANTIAS.ID_PRODUCTO", "TBL_POS_DEVOLUCIONES_GARANTIAS.ID_UBICACION", "TBL_POS_DEVOLUCIONES_GARANTIAS.CANTIDAD", "TBL_POS_DEVOLUCIONES_GARANTIAS.MOTIVO", "TBL_POS_DEVOLUCIONES_GARANTIAS.STATUS", "TBL_POS_DEVOLUCIONES_GARANTIAS.FECHA_CREACION", "NOMBRE", "IMAGEN", "TBL_POS_VENTAS.FECHA_CREACION (FECHA_VIEJA)"];
$get_pos_garantias->join = [
	"[><]TBL_POS_VENTAS" => ["ID_VENTA" => "ID"],
	"[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
];
//aquí modifiue
$get_pos_garantias->where = ["TBL_POS_DEVOLUCIONES_GARANTIAS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_DEVOLUCIONES_GARANTIAS.ARCHIVADO" => 0];
$router->map('GET', "$entidad/garantias/", function () {
	global $get_pos_garantias;
	$response = $get_pos_garantias->execute();
	print_r(json_encode($response));
}, $entidad . "_get_pos_garantias");

// =================== GET ALL CAMBIOS =================== 
$router->map('GET', "$entidad/cambios/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$response["data"] = [];
	$cambios = $database->select("TBL_POS_DEVOLUCIONES_CAMBIOS", ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO_ANTERIOR" => "ID"], "[><]TBL_POS_VENTAS" => ["ID_VENTA" => "ID"]], ["TBL_POS_DEVOLUCIONES_CAMBIOS.ID", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_INSTANCIA", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_VENTA", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_PRODUCTO_ANTERIOR", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_PRODUCTO_NUEVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_UBICACION", "TBL_POS_DEVOLUCIONES_CAMBIOS.CANTIDAD", "TBL_POS_DEVOLUCIONES_CAMBIOS.MOTIVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.PAGO_ANTERIOR", "TBL_POS_DEVOLUCIONES_CAMBIOS.PAGO_NUEVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.FECHA_CREACION", "TBL_POS_DEVOLUCIONES_CAMBIOS.ARCHIVADO", "NOMBRE", "IMAGEN", "TBL_POS_VENTAS.FECHA_CREACION (FECHA_VIEJA)"], ["TBL_POS_DEVOLUCIONES_CAMBIOS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_DEVOLUCIONES_CAMBIOS.ARCHIVADO" => 0]);
	$cambios2 = $database->select("TBL_POS_DEVOLUCIONES_CAMBIOS", ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO_NUEVO" => "ID"]],  ["TBL_POS_DEVOLUCIONES_CAMBIOS.ID", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_INSTANCIA", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_VENTA", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_PRODUCTO_ANTERIOR", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_PRODUCTO_NUEVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.ID_UBICACION", "TBL_POS_DEVOLUCIONES_CAMBIOS.CANTIDAD", "TBL_POS_DEVOLUCIONES_CAMBIOS.MOTIVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.PAGO_ANTERIOR", "TBL_POS_DEVOLUCIONES_CAMBIOS.PAGO_NUEVO", "TBL_POS_DEVOLUCIONES_CAMBIOS.FECHA_CREACION", "TBL_POS_DEVOLUCIONES_CAMBIOS.ARCHIVADO", "NOMBRE (PRODUCTO_NUEVO)", "IMAGEN"], ["TBL_POS_DEVOLUCIONES_CAMBIOS.ID_INSTANCIA" => $INSTANCIA, "TBL_POS_DEVOLUCIONES_CAMBIOS.ARCHIVADO" => 0]);
	for ($i = 0; $i < count($cambios); $i++) {
		$cambios[$i]["PRODUCTO_NUEVO"] = $cambios2[$i]["PRODUCTO_NUEVO"];
	}
	$response["data"] = $cambios;
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_get_pos_cambios");


// ================ GET SALES UBI NO ASOCIADAS A INVENTARIO ================= 

$get_pos_ventas_no_asociadas_a_inv = new GetDBOperation("TBL_POS_VENTAS");
$get_pos_ventas_no_asociadas_a_inv->columns = [
	"TBL_POS_VENTAS.ID",
	"ID_INSTANCIA",
	"TIPO_DE_PAGO",
	"TOTAL",
	"PAGO_DIVIDIDO",
	"PAGA_CON",
	"CAMBIO",
	"TBL_POS_VENTAS.FECHA_CREACION",
	"TIPO_TARJETA",
	"FOLIO_BAUCHER",
	"PRODUCTOS",
	"TIPO_SERVICIO_ENTREGA",
	"TOTAL_COMISION",
	"TBL_SUPERADMIN_USUARIOS.NOMBRE",
	"TBL_POS_FACTURA.ID (ID_FACTURA)"
];
$get_pos_ventas_no_asociadas_a_inv->join = [
	"[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
	"[>]TBL_POS_FACTURA" => ["ID" => "ID_VENTA"]
];
$router->map('GET', "$entidad/ventas/no_asociadas_a_inv/", function () {
	global $get_pos_ventas_no_asociadas_a_inv, $database, $INSTANCIA;
	$where = ["TBL_POS_VENTAS.ID_UBICACION" => $_REQUEST["ubi"], "TBL_POS_VENTAS.ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["FECHA_CREACION" => "DESC"]];
	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	if ($fecha_final != "" && $fecha_final != "") {
		$where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}
	$get_pos_ventas_no_asociadas_a_inv->where =  $where;
	$response = $get_pos_ventas_no_asociadas_a_inv->execute();
	if ($response["response"] === "success") {
		$ventas = $response["data"];
		$idVentas = [];
		$ventas_filtradas = [];
		foreach ($ventas as $venta) {
			$push = false;
			$productos_en_venta = json_decode($venta["PRODUCTOS"]);
			foreach ($productos_en_venta as $producto_en_venta) {
				if (!$producto_en_venta->ID_PRODUCTO) {
					$push = true;
				}
			}
			if ($push) {
				array_push($ventas_filtradas, $venta);
				array_push($idVentas, $venta["ID"]);
			}
		}
		$response["data"] = $ventas_filtradas;
		$total_ventas = $database->sum("TBL_POS_VENTAS", "TOTAL", ["ID" => $idVentas]);
		$response["total_ventas"] = $total_ventas;
	}
	print_r(json_encode($response));
}, $entidad . "get_pos_ventas_no_asociadas_a_inv");

// ================ GET SALES FILTER BY FECHA, NO ASOCIADAS A INVENTARIO ================= 

$router->map('GET', "$entidad/ventas/no_asociadas_a_inv/filtros/", function () {

	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];

	$total_ventas = 0;

	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	$tipo_pago = $_REQUEST["tipo_pago"];
	$usuario = $_REQUEST["usuario"];

	$where = ["ID_UBICACION" => $_REQUEST['ubi'], "ID_INSTANCIA" => $INSTANCIA, "TBL_POS_VENTAS.ACTIVO" => 1, "ORDER" => ["TBL_POS_VENTAS.FECHA_CREACION" => "DESC"]];

	if ($fecha_final != "" && $fecha_final != "") {
		$where_fecha = ["TBL_POS_VENTAS.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
		$where = array_merge($where, $where_fecha);
	}
	if ($tipo_pago != "") {
		$where_tipo_pago = ["OR" => ["TIPO_DE_PAGO" => $tipo_pago, "AND" => ["TIPO_DE_PAGO" => "dividido", "PAGO_DIVIDIDO[~]" => $tipo_pago]]];
		$where = array_merge($where, $where_tipo_pago);
	}
	if ($usuario != "") {
		$where_usuario = ["TBL_POS_VENTAS.USUARIO_CREACION" => $usuario];
		$where = array_merge($where, $where_usuario);
	}

	$ventas = $database->select("TBL_POS_VENTAS", ["[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]], ["TBL_POS_VENTAS.ID", "ID_INSTANCIA", "TIPO_DE_PAGO", "TOTAL", "PAGO_DIVIDIDO", "PAGA_CON", "CAMBIO", "TBL_POS_VENTAS.FECHA_CREACION", "TIPO_TARJETA", "FOLIO_BAUCHER", "TBL_POS_VENTAS.FECHA_CREACION", "PRODUCTOS", "TIPO_SERVICIO_ENTREGA", "TBL_SUPERADMIN_USUARIOS.NOMBRE"], $where);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$idVentas = [];
	$ventas_filtradas = [];
	foreach ($ventas as $venta) {
		$push = false;
		$productos_en_venta = json_decode($venta["PRODUCTOS"]);
		foreach ($productos_en_venta as $producto_en_venta) {
			if (!$producto_en_venta->ID_PRODUCTO) {
				$push = true;
			}
		}
		if ($push) {
			array_push($ventas_filtradas, $venta);
			array_push($idVentas, $venta["ID"]);
		}
	}
	$ventas = $ventas_filtradas;
	$suma = 0;
	if ($tipo_pago != "" && $tipo_pago != "dividido") {
		foreach ($ventas as $key => $venta) {
			$pago_dividido = json_decode($venta["PAGO_DIVIDIDO"]);
			if ($pago_dividido) {
				$total_venta = 0;
				foreach ($pago_dividido as $key2 => $pd) {
					if (strcasecmp($pd->TIPO_DE_PAGO, $tipo_pago) == 0) {
						$suma += floatval($pd->PAGO);
						$total_venta += floatval($pd->PAGO);
					}
				}
				$ventas[$key]["TOTAL"] = $total_venta;
			} else {
				$suma += $venta["TOTAL"];
			}
		}
	} else {
		$suma = $database->sum("TBL_POS_VENTAS", "TOTAL", ["ID" => $idVentas]);
	}
	$total_ventas = $suma;
	$response["total_ventas"] = $total_ventas;
	$response["data"] = $ventas;
	print_r(json_encode($response));
}, $entidad . "get_pos_ventas_no_asociadas_a_inv_filtros");


// ================ ACTUALIZAR PRODUCTOS DE UNA VENTA RESTANDO LAS EXISTENCIAS ================= 

$router->map('PUT', "$entidad/venta/productos/asociar_a_invetario/", function () {

	global $USUARIO, $database, $INSTANCIA, $venta, $response;

	$response = ["response" => "success", "message" => "Registro(s) Actualizado(s)"];
	$json = file_get_contents("php://input");
	$venta = json_decode($json);

	$database->action(function ($database) {
		global $USUARIO, $database, $INSTANCIA, $venta, $response;
		$database->update(
			"TBL_POS_VENTAS",
			[
				"PRODUCTOS" => json_encode($venta->PRODUCTOS, 1),
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID" => $venta->ID_VENTA,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => $venta->ID_UBICACION
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			return false;
		}
		$error = false;
		foreach ($venta->PRODUCTOS as $key => $producto) {
			$where = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"ID_UBICACION" => $venta->ID_UBICACION
			];
			$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
			$database->update(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"CANTIDAD[-]" => $producto->CANTIDAD_EN_CARRITO,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				$where
			);
			if ($database->error()[1] > 0) {
				$error = true;
			} else {
				$where = [
					"ID" => $producto->ID_PRODUCTO,
					"ID_INSTANCIA" => $INSTANCIA
				];
				$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
				$where = [
					"ID_PRODUCTO" => $producto->ID_PRODUCTO,
					"ID_UBICACION" => $venta->ID_UBICACION
				];
				$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
				$cant_nueva = $cant_anterior - $producto->CANTIDAD_EN_CARRITO;
				$to_insert = [
					"ID_UBICACION" => $venta->ID_UBICACION,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $producto->ID_PRODUCTO,
					"NOMBRE_PRODUCTO" => $nombre,
					"ID_EXISTENCIA" => $id_existencia,
					"CANTIDAD_ANTERIOR" => $cant_anterior,
					"CANTIDAD_NUEVA" => $cant_nueva,
					"CONCEPTO" => "Actualizar existencias al registrar una venta",
					"USUARIO_ACTUALIZACION" => $USUARIO
				];
				$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
			}
		}
		if ($error) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			return false;
		}
	});

	print_r(json_encode($response));
}, $entidad . "update_pos_ventas_productos_asociar_a_invetario");

// ================ DELETE (UPDATE) DEVOLUCIONES_CAMBIO BORRADO LOGICO ================= 
$router->map('DELETE', "$entidad/devoluciones-cambio/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];

	$database->action(function ($database) {
		global $response, $INSTANCIA, $USUARIO;
		$errores = false;
		$devolucion = $database->get("TBL_POS_DEVOLUCIONES_CAMBIOS", ["ID", "ID_UBICACION", "ARCHIVADO", "ID_PRODUCTO_NUEVO", "ID_PRODUCTO_ANTERIOR", "CANTIDAD"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["devolucion"]]);
		if (!$devolucion["ID"]) {
			$response = ["response" => "error", "message" => "El ID del cambio no fue encontrado"];
			return false;
		}
		if ($devolucion["ARCHIVADO"] != 0) {
			$response = ["response" => "error", "message" => "El cambio ya fue eliminado"];
			return false;
		}
		$devolucion_id = $devolucion["ID"];
		$ubicacion = $devolucion["ID_UBICACION"];
		$producto_id_nuevo = $devolucion["ID_PRODUCTO_NUEVO"];
		$producto_id_anterior = $devolucion["ID_PRODUCTO_ANTERIOR"];
		$cantidad = $devolucion["CANTIDAD"];

		$database->update("TBL_POS_DEVOLUCIONES_CAMBIOS", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $devolucion_id]);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			return false;
		}
		// resta las existencias (producto_anterior)
		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => $ubicacion,
			"ID_PRODUCTO" => $producto_id_anterior
		];
		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
		$database->update("TBL_INVENTARIO_EXISTENCIAS", ["USUARIO_ACTUALIZACION" => $USUARIO, "CANTIDAD[-]" => $cantidad], $where);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			$errores = true;
		} else {
			$where = [
				"ID" => $producto_id_anterior,
				"ID_INSTANCIA" => $INSTANCIA
			];
			$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
			$where = [
				"ID_PRODUCTO" => $producto_id_anterior,
				"ID_UBICACION" => $ubicacion
			];
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
			$cant_nueva = $cant_anterior - $cantidad;
			$to_insert = [
				"ID_UBICACION" => $ubicacion,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto_id_anterior,
				"NOMBRE_PRODUCTO" => $nombre,
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cant_anterior,
				"CANTIDAD_NUEVA" => $cant_nueva,
				"CONCEPTO" => "Modifica la existencia al realizar un cambio de producto",
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
		}
		//SUMA EXISTENCIAS (producto_nuevo)
		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => $ubicacion,
			"ID_PRODUCTO" => $producto_id_nuevo
		];
		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
		$database->update("TBL_INVENTARIO_EXISTENCIAS", ["USUARIO_ACTUALIZACION" => $USUARIO, "CANTIDAD[+]" => $cantidad], $where);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			$errores = true;
		} else {
			$where = [
				"ID" => $producto_id_nuevo,
				"ID_INSTANCIA" => $INSTANCIA
			];
			$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
			$where = [
				"ID_PRODUCTO" => $producto_id_nuevo,
				"ID_UBICACION" => $ubicacion
			];
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
			$cant_nueva = $cant_anterior + $cantidad;
			$to_insert = [
				"ID_UBICACION" => $ubicacion,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto_id_nuevo,
				"NOMBRE_PRODUCTO" => $nombre,
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cant_anterior,
				"CANTIDAD_NUEVA" => $cant_nueva,
				"CONCEPTO" => "Modifica la existencia al realizar una devolución",
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
		}
		if ($errores) {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_delete_pos_devolucion_cambio");
//
// ================ DELETE (UPDATE) DEVOLUCIONES_GARANTÍA BORRADO LOGICO ================= 
$router->map('DELETE', "$entidad/devoluciones-garantia/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];

	$database->action(function ($database) {
		global $response, $INSTANCIA, $USUARIO;
		$errores = false;
		$devolucion = $database->get("TBL_POS_DEVOLUCIONES_GARANTIAS", ["ID", "ID_UBICACION", "ARCHIVADO", "ID_PRODUCTO", "CANTIDAD"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["devolucion"]]);
		if (!$devolucion["ID"]) {
			$response = ["response" => "error", "message" => "El ID del cambio no fue encontrado"];
			return false;
		}
		if ($devolucion["ARCHIVADO"] != 0) {
			$response = ["response" => "error", "message" => "El cambio ya fue eliminado"];
			return false;
		}
		$devolucion_id = $devolucion["ID"];
		$ubicacion = $devolucion["ID_UBICACION"];
		$producto_id = $devolucion["ID_PRODUCTO"];
		$cantidad = $devolucion["CANTIDAD"];

		$database->update("TBL_POS_DEVOLUCIONES_GARANTIAS", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $devolucion_id]);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			return false;
		}
		// Suma las existencias de acuerdo a la ubicacion de la venta
		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => $ubicacion,
			"ID_PRODUCTO" => $producto_id
		];
		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
		$database->update("TBL_INVENTARIO_EXISTENCIAS", ["USUARIO_ACTUALIZACION" => $USUARIO, "CANTIDAD[+]" => $cantidad], $where);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => "Error al actualizar los datos"];
			$response["errors"]	= $database->error()[2];
			$errores = true;
		} else {
			$where = [
				"ID" => $producto_id,
				"ID_INSTANCIA" => $INSTANCIA
			];
			$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
			$where = [
				"ID_PRODUCTO" => $producto_id,
				"ID_UBICACION" => $ubicacion
			];
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
			$cant_nueva = $cant_anterior + $cantidad;
			$to_insert = [
				"ID_UBICACION" => $ubicacion,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto_id,
				"NOMBRE_PRODUCTO" => $nombre,
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cant_anterior,
				"CANTIDAD_NUEVA" => $cant_nueva,
				"CONCEPTO" => "Cancela una devolucion y se elimina",
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
		}
		if ($errores) {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_delete_pos_devolucion_garantia");

// ================ PUT VENTAS/PRODUCTOS CAMPO VAL_COSTO NULLO ================= 
$router->map('PUT', "$entidad/ventas/productos/val_costo_null/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
	$database->action(function ($database) {
		global $response, $INSTANCIA, $USUARIO;
		$errores = [];
		$ventas = $database->query("SELECT ID AS ID_VENTA, ID_UBICACION, PRODUCTOS FROM TBL_POS_VENTAS WHERE ID_INSTANCIA = 45 AND PRODUCTOS LIKE '%\"VAL_COSTO\":null%'")->fetchAll(PDO::FETCH_ASSOC);
		foreach ($ventas as $key => $venta) {
			$productos = json_decode($venta['PRODUCTOS']);
			foreach ($productos as $key2 => $producto) {
				if (is_null($productos[$key2]->VAL_COSTO) || is_null($productos[$key2]->ADQUISICION) || is_null($productos[$key2]->TIPO_COSTO)) {
					$existencias = $database->get(
						"TBL_INVENTARIO_EXISTENCIAS",
						["ADQUISICION", "TIPO_COSTO", "VAL_COSTO[Number]"],
						["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto->ID_PRODUCTO, "ID_UBICACION" => $venta['ID_UBICACION']]
					);
					if (is_null($productos[$key2]->VAL_COSTO)) $productos[$key2]->VAL_COSTO = $existencias['VAL_COSTO'];
					if (is_null($productos[$key2]->ADQUISICION)) $productos[$key2]->ADQUISICION = $existencias['ADQUISICION'];
					if (is_null($productos[$key2]->TIPO_COSTO)) $productos[$key2]->TIPO_COSTO = $existencias['TIPO_COSTO'];
				}
			}
			$database->update(
				"TBL_POS_VENTAS",
				[
					"PRODUCTOS" => json_encode($productos),
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID" => $venta['ID_VENTA'],
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_UBICACION" => $venta['ID_UBICACION']
				]
			);
			if ($database->error()[2]) { //error en db
				array_push($errores, ["ID_VENTA" => $venta['ID_VENTA'], "errors" => $database->error()[2]]);
			}
			$ventas[$key]['PRODUCTOS'] = json_encode($productos);
		}
		$response['count'] = count($ventas);
		$response['data'] = $ventas;
		if (count($errores) > 0) {
			$response = ["response" => "error", "message" => "Error al actualizar las ventas"];
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_put_ventas_productos_con_val_costo_null");
