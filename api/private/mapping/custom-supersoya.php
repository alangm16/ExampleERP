<?php 

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/supersoya";

// ================  GET TIENDAS CON SUS VENTAS ================= 

	$router->map( 'GET', "$entidad/tiendas/ventas/", function(){
		global $database;

		$fecha_ini = $_REQUEST["fecha_ini"];
		$fecha_fin = $_REQUEST["fecha_fin"];

		$data = $database->query(
			"SELECT t.TCLAVE AS ID_TIENDA, t.TNOMBRE AS NOMBRE_TIENDA, 
				t.TTAMANOTIPO AS TIPO_TIENDA, FORMAT(SUM(atmventa),2) AS VENTAS_TIENDA, FORMAT(SUM(atmcant),2) AS CANT_TIENDA, FORMAT(SUM(atmcosto),2) AS COSTO_TIENDA
				FROM CLEVER_SUPERSOYA.FTiendas t
				INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det mdet
				ON t.TCLAVE = mdet.tclave
				WHERE t.TCLAVE != 15
				AND mdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
				GROUP BY 1,2,3
				ORDER BY 2 ASC, 4 DESC", 
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();

		$response = ["response"=>"ok", "data"=>$data];

		print_r(json_encode($response)); 
	}, $entidad."_tiendas_ventas");

// ================  GET PRODUCTOS DE UNA TIENDA Y SUS VENTAS ================= 

	$router->map( 'GET', "$entidad/tienda/productos/", function(){
		global $database;

		$id_tienda = $_REQUEST["id_tienda"];
		$fecha_ini = $_REQUEST["fecha_ini"];
		$fecha_fin = $_REQUEST["fecha_fin"];
		$barra = $_REQUEST["barra"] == 2 ? 1 : $_REQUEST["barra"];
		$barrados = $_REQUEST["barra"] == 2 ? 0 : $barra;

		$data = $database->query(
			"SELECT a.ICLAVE AS ID_PRODUCTO, a.IDESC as NOMBRE_PRODUCTO, FORMAT(SUM(atmventa),2) AS VENTAS_PRODUCTO, FORMAT(SUM(atmcant),2) AS VENTAS_UNIDAD,
				CASE
					WHEN a.IDESC LIKE '%Recarga%' OR a.IINFO lIKE '%Tiempo aire%' THEN 'Tiempo aire'
					WHEN a.IBARRA = 1 THEN 'Barra'
					WHEN a.IBARRA = 0 THEN 'Normal / Sin Barra'
				END AS TIPO
				FROM CLEVER_SUPERSOYA.FTiendas t
				INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det mdet
				ON t.TCLAVE = mdet.tclave
				INNER JOIN CLEVER_SUPERSOYA.FArticulos a
				ON a.ICLAVE = mdet.iclave
				WHERE mdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin
					AND t.TCLAVE = :id_tienda
					AND (a.IBARRA = :barra OR a.IBARRA = :barrados)
				GROUP BY 1,2
				ORDER BY 3 DESC", 
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 00:00:00',
				":id_tienda" => $id_tienda,
				":barra" => $barra,
				":barrados" => $barrados
			]
		)->fetchAll();

		$nombre_tienda = $database->query("SELECT TNOMBRE FROM CLEVER_SUPERSOYA.FTiendas WHERE TCLAVE = :id_tienda LIMIT 1", [":id_tienda" => $id_tienda])->fetchAll()[0]['TNOMBRE'];

		$response = ["response"=>"ok", "data"=>$data, "nombre_tienda"=>$nombre_tienda];

		print_r(json_encode($response)); 
	}, $entidad."_tienda_productos");


// ================  GET PROVEEDORES CON SUS VENTAS ================= 

	$router->map( 'GET', "$entidad/proveedores/ventas/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];

		$fecha_ini = $_REQUEST["fecha_ini"];
		$fecha_fin = $_REQUEST["fecha_fin"];

		$data = $database->query(
			"SELECT fp.PCLAVE AS ID_PROVEEDOR, fp.PRAZON AS NOMBRE_PROVEEDOR, 
				fp.PRFC AS RFC_PROVEEDOR,
				FORMAT(SUM(atmventa),2) AS VENTAS_PROVEEDOR
				FROM CLEVER_SUPERSOYA.FProveedores fp
				INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det pmdet
				ON pmdet.pclave = fp.PCLAVE
				WHERE pmdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin
				GROUP BY 1,2
				ORDER BY 2", 
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();
		$response["data"] = $data;

		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
		}

		print_r(json_encode($response)); 
	}, $entidad."_proveedores_ventas");


// ================  GET PRODUCTOS DE UN PROVEEDOR Y SUS VENTAS ================= 

	$router->map( 'GET', "$entidad/proveedor/productos/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];

		$id_proveedor = $_REQUEST["id_proveedor"];
		$fecha_ini = $_REQUEST["fecha_ini"];
		$fecha_fin = $_REQUEST["fecha_fin"];

		$data = $database->query(
			"SELECT fa.iclave AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, fa.IUNIDAD AS UNIDAD_PRODUCTO, FORMAT(SUM(atmventa),2) AS VENTAS_PRODUCTO
				FROM CLEVER_SUPERSOYA.FProveedores p
				INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det pmdet
				ON p.PCLAVE = pmdet.pclave
				INNER JOIN CLEVER_SUPERSOYA.FArticulos fa
				ON fa.PCLAVE = pmdet.pclave
				WHERE pmdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin
				AND fa.PCLAVE = :id_proveedor AND p.PCLAVE = :id_proveedor
				GROUP BY 1,2
				ORDER BY 2", 
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 00:00:00',
				":id_proveedor" => $id_proveedor
			]
		)->fetchAll();
		$nombre_proveedor = $database->query("SELECT PRAZON FROM CLEVER_SUPERSOYA.FProveedores WHERE PCLAVE = :id_proveedor LIMIT 1", [":id_proveedor" => $id_proveedor])->fetchAll()[0]['PRAZON'];
		
		$response["data"] = $data;
		$response["nombre_proveedor"] = $nombre_proveedor;

		print_r(json_encode($response)); 
	}, $entidad."_proveedor_productos");

// ================  GET SINGLE TIENDA ================= 

	$router->map( 'GET', "$entidad/tienda/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_tienda = $_REQUEST["id_tienda"];
		
		$data = $database->query(
			"SELECT TCLAVE AS ID_TIENDA, TRAZON AS NOMBRE_TIENDA
				FROM CLEVER_SUPERSOYA.FTiendas ft
				WHERE TCLAVE = :id_tienda
				LIMIT 1",
				[
					":id_tienda" => $id_tienda
				]
		)->fetchAll()[0];
		
		$response["data"] = $data;
		print_r(json_encode($response)); 
	}, $entidad."_get_single_tienda");

// ================  GET SINGLE PRODUCTO ================= 
	$router->map( 'GET', "$entidad/producto/", function(){
		global  $database_super_soya;
		$response = $database_super_soya->get("FArticulos",["[>]farticulos_ext" => ["iclave" => "ICLAVE"], "[>]FIva" =>["IV_CLAVE"=> "IV_CLAVE"], "[>]FIEps"=> ["IE_CLAVE"=> "IE_CLAVE"],"[>]FProveedores"=>["PCLAVE"=>"PCLAVE"]], "*", ["FArticulos.ICLAVE" => $_REQUEST["ICLAVE"]]);
		print_r(json_encode($response)); 
	}, $entidad."_get_single_producto");

// ================ GET SINGLE PRODUCTO (DATOS DEL PRODUCTO)================= 
	
$router->map( 'GET', "$entidad/datos_producto/", function(){
	global  $database_super_soya;
	$response = ["response"=>"success", "message"=>"Datos obtenidos", 
	"data" => $database_super_soya->select("FArticulos", 
		["ICODIGOBARRAS", "ICB", "IDESC", "INOMREGIST", "ICLAVEPROV", 
		"IINFO", "IUNIDAD", "IV_CLAVE", "IE_CLAVE", "GCLAVE", "LCLAVE", "PCLAVE",
		"IDESCVENTA", "ICOSTO", "ICOSTONETO", "IVENTA", "IVENTANETO", "IVENTAS", "ICOSTOANT", 
		"IVENTAANT", "IACTIVO", "INOSURTESMN", "ITRASBARRA", "IBARRA", "IPEDMANUAL", 
		"ITECLA", "IEMPAQUE", "IMAX", "IMIN", "ITIPOTIENDA"], 
	["ICLAVE" => $_REQUEST["ICLAVE"]])];

	if ( $database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
		print_r(json_encode($response));
		die();
	}
print_r(json_encode($response));
}, $entidad."_get_single_producto_datos");

// ================ GET SINGLE PRODUCTO (DATOS_ext DEL PRODUCTO)================= 
	
$router->map( 'GET', "$entidad/datos_producto_extension/", function(){
	global  $database_super_soya;
	$response = ["response"=>"success", "message"=>"Datos obtenidos", 
	"data" => $database_super_soya->select("farticulos_ext", 
		["vch_3", "vch_2", "vch_4", "date_1", "date_2"], 
	["ICLAVE" => $_REQUEST["ICLAVE"]])];

	if ( $database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
		print_r(json_encode($response));
		die();
	}
print_r(json_encode($response));
}, $entidad."_get_single_producto_datos_ext");

// ================  GET SINGLE PRODUCTO SIMPLE ================= 
	$router->map( 'GET', "$entidad/producto/simple/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
		$response["data"] = $database_super_soya->get("FArticulos", ["ICLAVE", "IDESC"], ["ICLAVE" => $_REQUEST["id"]]);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response)); 
	}, $entidad."_get_single_producto_simple");

// ================  GET VENTAS DE UN PRODUCTO EN UNA TIENDA ================= 

	$router->map( 'GET', "$entidad/producto/tienda/ventas/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_producto = $_REQUEST["id_producto"];
		$id_tienda = $_REQUEST["id_tienda"];
		$fecha_ini = $_REQUEST["fecha_ini"];
		$fecha_fin = $_REQUEST["fecha_fin"];
		
		$data = $database->query(
			"SELECT num_ticket AS NUM_TICKET, atmcant AS CANTIDAD_PRODUCTO, FORMAT(atmventa,2) AS TOTAL_VENTA, atmfecha AS FECHA_VENTA
				FROM CLEVER_SUPERSOYA.pv_movimientos_det pmdet
				WHERE iclave = :id_producto
				AND tclave = :id_tienda
				AND atmfecha BETWEEN :fecha_ini AND :fecha_fin
				",
				[
					":id_producto" => $id_producto,
					":id_tienda" => $id_tienda,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59'
				]
		)->fetchAll();
		
		$response["data"] = $data;
		print_r(json_encode($response)); 
	}, $entidad."_get_producto_tienda_ventas");

// ================  GET PROVEEDORES ================= 

	$router->map( 'GET', "$entidad/proveedores/", function(){
		global $database_super_soya;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		$data = $database_super_soya->select("FProveedores", ["PCLAVE(ID_PROVEEDOR)", "PNOMBRE(NOMBRE_PROVEEDOR)", "PROVEEDOR_BUSCADOR" => Medoo\Medoo::raw("CONCAT(PRAZON,' (',PNOMBRE, ')')")], ["PNOMBRE[!]" => '', "PACTIVO" => 1, "ORDER" => "PRAZON"]);
		$response["data"] = $data;
		print_r(json_encode($response)); 
	}, $entidad."_get_proveedores");

// ================  GET PRODUCTOS POR PROVEEDORES ================= 

	$router->map( 'GET', "$entidad/productos_by_proveedor/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_proveedor = $_REQUEST["id_proveedor"];
		$req_tiendas = $_REQUEST["tiendas"];

		$productos = $database->query(
			"SELECT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, 
			fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE = '1' THEN '1 pieza'
				WHEN fa.IEMPAQUE > '1' THEN CONCAT(fa.IEMPAQUE,' piezas')
				END AS UNIDAD_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
				ELSE ''
				END AS TIPO_EMPAQUE_CLASS,
			fa.ICOSTO AS COSTO_PRODUCTO	
			FROM CLEVER_SUPERSOYA.FArticulos fa
			WHERE fa.PCLAVE = :id_proveedor
			AND fa.IACTIVO = 1
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
			]
		)->fetchAll(PDO::FETCH_ASSOC);

		$tiendas = $database->query(
			"SELECT DISTINCT ft.TCLAVE AS ID_TIENDA,
			ft.TNOMBRE AS NOMBRE_TIENDA , UBICACION , LOCAL , FORANEO
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti 
			ON farti.ICLAVE = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
			ON ft.TCLAVE = farti.TCLAVE
			LEFT JOIN CLEVER_SUPERSOYA.FTiendas_Ubicacion_CLEVER Ubi
			ON ft.TCLAVE = Ubi.TCLAVE
			LEFT JOIN CLEVER_SUPERSOYA.Fproveedores_Costo_CLEVER Cost
			ON fa.PCLAVE = Cost.PCLAVE
			WHERE fa.PCLAVE = :id_proveedor
			AND ft.TCLAVE in (".implode(",", $req_tiendas).")
			ORDER BY NOMBRE_TIENDA", 
			[
				":id_proveedor" => $id_proveedor,
				//":tiendas" => implode(",", $req_tiendas)
			]
		)->fetchAll(PDO::FETCH_ASSOC);
		//$response["data"]["LAST"]= $database->last();
		$nombres_tiendas = array();
		$idd = array();
		foreach($tiendas as $key => $tienda ){
			$nombretienda = $tienda[NOMBRE_TIENDA];
			if(!in_array($nombretienda, $nombres_tiendas)){ 
				array_push($nombres_tiendas, $nombretienda);
				array_push($idd, $tienda[ID_TIENDA]);
			}
		}
		$total_productos = 0;
		foreach ($productos as $key => $producto) {
			$id_producto = $producto['ID_PRODUCTO'];
			$empaque = intval($producto['TIPO_EMPAQUE']);
			$productos_existencias_en_tiendas = $database->query(
				"SELECT 
				ft.TCLAVE as ID_TIENDA,
				ft.TNOMBRE AS NOMBRE_TIENDA, 
				farti.ICLAVE AS ID_PRODUCTO,
				farti.ATINV AS EXISTENCIAS_INVENTARIO,
				farti.ATEXIST AS EXISTENCIAS,
				farti.ATMAX AS MAXIMO_PRODUCTO,
				faext.sint_1,
				CASE  
					WHEN faext.sint_1 = 1 AND farti.ATEXIST < 0 THEN 'bg-success'
					WHEN faext.sint_1 = 1 THEN 'bg-primary'
					WHEN farti.ATEXIST < 0 THEN 'bg-danger'
					ELSE ''
				END AS STATUS_PRODUCTO,
				CASE  
					WHEN farti.ATEXIST < 0 THEN 0
					WHEN faext.sint_1 = '1' THEN 0
					WHEN farti.ATEXIST > farti.ATMIN THEN 0
					WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
					ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
				END AS COMPRAR,
				CASE  
					WHEN farti.ATEXIST < 0 THEN 0
					WHEN faext.sint_1 = '1' THEN 0
					WHEN farti.ATEXIST > farti.ATMIN THEN 0
					WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
					ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
				END AS ORDENAR			
				FROM CLEVER_SUPERSOYA.FArTi farti
				INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
				ON ft.TCLAVE = farti.TCLAVE
				INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
				ON faext.tclave = ft.TCLAVE
				WHERE farti.ICLAVE = :id_producto
				AND faext.iclave = :id_producto
				AND ft.TCLAVE in (".implode(",", $req_tiendas).")
				ORDER BY ft.TRAZON",
				[
					":id_producto" => $id_producto,
					":empaque" => $empaque,
					//":tiendas" => implode(",", $req_tiendas)
				]
			)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
			$productos[$key]['EXISTENCIAS'] = $productos_existencias_en_tiendas;
			$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_existencias_en_tiendas, 'COMPRAR'), function($k) {
				return intval($k) > 0;
			}));
			$total_productos += $productos[$key]['TOTAL_COMPRAR'];
		}
		
		// SELECT farti.TCLAVE, 
		// SUM(farti.ATMAX - farti.ATEXIST) AS COMPRA
		// FROM CLEVER_SUPERSOYA.FArticulos fa
		// INNER JOIN CLEVER_SUPERSOYA.FArTi farti
		// ON farti.iclave = fa.ICLAVE
		// WHERE fa.PCLAVE = :id_proveedor
		// AND (farti.ATMAX - farti.ATEXIST) > 0
		// AND fa.IACTIVO = 1
		// GROUP BY farti.TCLAVE
		// ORDER BY 1
		$total_compras = $database->query(
			"SELECT farti.TCLAVE,
			FORMAT(
				SUM(
					CASE 
					WHEN fa.IEMPAQUE = 1 THEN farti.ATMAX - farti.ATEXIST
					WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.IEMPAQUE
					END
				),
			0) AS COMPRA
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti
			ON farti.iclave = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
			ON faext.iclave = farti.ICLAVE
			AND faext.tclave = farti.TCLAVE
			WHERE fa.PCLAVE = :id_proveedor
			AND fa.IACTIVO = 1
			AND faext.sint_1 = 0
			AND farti.ATEXIST <= farti.ATMIN
			AND farti.ATEXIST >= 0
			AND (farti.ATMAX - farti.ATEXIST) > 0
			AND farti.TCLAVE in (".implode(",", $req_tiendas).")
			GROUP BY farti.TCLAVE
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
				//":tiendas" => implode(",", $req_tiendas)
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

		// CASE  
		// 		WHEN SUM((ATMAX - ATEXIST) * fa.ICOSTO) < 0 THEN 0
		// 		ELSE FORMAT(SUM((ATMAX - ATEXIST) * fa.ICOSTO),2)
		$sum_compras =  $database->query(
			"SELECT farti.tclave,
			FORMAT(SUM(
				CASE 
				WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
				WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
				END
			),2)
			AS PAGAR,
			SUM(
				CASE 
				WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
				WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
				END
			)
			AS PAGAR_2
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti
			ON farti.iclave = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
			ON faext.iclave = farti.ICLAVE AND faext.tclave = farti.TCLAVE
			WHERE fa.PCLAVE = :id_proveedor
			AND fa.IACTIVO = 1
			AND (ATMAX - ATEXIST) > 0
			AND faext.sint_1 = 0
			AND ATEXIST <= ATMIN
			AND farti.ATEXIST >= 0
			AND farti.TCLAVE in (".implode(",", $req_tiendas).")
			GROUP BY farti.tclave
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
				//":tiendas" => implode(",", $req_tiendas)
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$total_sum_compras = array_sum(array_filter(array_column($sum_compras, 'PAGAR_2'), function($k) {
			return floatval($k) > 0;
		}));

		$response["data"]["NOMBRES"] = $nombres_tiendas;
		$response["data"]["IDES"] = $idd;
		$response["data"]["SUM_COMPRAS"] = $sum_compras;
		$response["data"]["TOTAL_COMPRAS"] = $total_compras;
		$response["data"]["TIENDAS"] = $tiendas;
		$response["data"]["PRODUCTOS"] = $productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = $total_sum_compras;
		print_r(json_encode($response)); 
	}, $entidad."_get_productos_by_proveedor");


// ================  GET PRODUCTOS POR PROVEEDORES SUPR MAYOREO NATURISTA================= 

	$router->map( 'GET', "$entidad/productos_by_proveedor/smn/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_proveedor = $_REQUEST["id_proveedor"];
		$req_tiendas = $_REQUEST["tiendas"];

		$productos = $database->query(
			"SELECT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, fa.ICLAVEPROV AS ID_CLAVE_PROV, 
			fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE = '1' THEN '1 pieza'
				WHEN fa.IEMPAQUE > '1' THEN CONCAT(fa.IEMPAQUE,' piezas')
				END AS UNIDAD_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
				ELSE ''
				END AS TIPO_EMPAQUE_CLASS,
			fa.ICOSTO AS COSTO_PRODUCTO	
			FROM CLEVER_SUPERSOYA.FArticulos fa
			WHERE fa.INOSURTESMN = 0 AND fa.IACTIVO = 1
			AND fa.ICLAVEPROV != ''
			ORDER BY 1",
			[
			]
		)->fetchAll(PDO::FETCH_ASSOC);

		$tiendas = $database->query(
			"SELECT DISTINCT ft.TCLAVE AS ID_TIENDA,
			ft.TNOMBRE AS NOMBRE_TIENDA , UBICACION , LOCAL , FORANEO
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti 
			ON farti.ICLAVE = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
			ON ft.TCLAVE = farti.TCLAVE
			LEFT JOIN CLEVER_SUPERSOYA.FTiendas_Ubicacion_CLEVER Ubi
			ON ft.TCLAVE = Ubi.TCLAVE
			LEFT JOIN CLEVER_SUPERSOYA.Fproveedores_Costo_CLEVER Cost
			ON fa.PCLAVE = Cost.PCLAVE
			WHERE fa.INOSURTESMN = 0 AND fa.IACTIVO = 1
			AND fa.ICLAVEPROV != ''
			AND ft.TCLAVE in (".implode(",", $req_tiendas).")
			ORDER BY NOMBRE_TIENDA", 
			[
			]
		)->fetchAll(PDO::FETCH_ASSOC);
		//$response["data"]["LAST"]= $database->last();
		$nombres_tiendas = array();
		$idd = array();
		foreach($tiendas as $key => $tienda ){
			$nombretienda = $tienda["NOMBRE_TIENDA"];
			if(!in_array($nombretienda, $nombres_tiendas)){ 
				array_push($nombres_tiendas, $nombretienda);
				array_push($idd, $tienda["ID_TIENDA"]);
			}
		}
		$total_productos = 0;
		foreach ($productos as $key => $producto) {
			$id_producto = $producto['ID_PRODUCTO'];
			$empaque = intval($producto['TIPO_EMPAQUE']);
			$productos_existencias_en_tiendas = $database->query(
				"SELECT 
				ft.TCLAVE as ID_TIENDA,
				ft.TNOMBRE AS NOMBRE_TIENDA, 
				farti.ICLAVE AS ID_PRODUCTO,
				farti.ATINV AS EXISTENCIAS_INVENTARIO,
				farti.ATEXIST AS EXISTENCIAS,
				farti.ATMAX AS MAXIMO_PRODUCTO,
				faext.sint_1,
				CASE  
					WHEN faext.sint_1 = 1 AND farti.ATEXIST < 0 THEN 'bg-success'
					WHEN faext.sint_1 = 1 THEN 'bg-primary'
					WHEN farti.ATEXIST < 0 THEN 'bg-danger'
					ELSE ''
				END AS STATUS_PRODUCTO,
				CASE  
					WHEN farti.ATEXIST < 0 THEN 0
					WHEN faext.sint_1 = '1' THEN 0
					WHEN farti.ATEXIST > farti.ATMIN THEN 0
					WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
					ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
				END AS COMPRAR,
				CASE  
					WHEN farti.ATEXIST < 0 THEN 0
					WHEN faext.sint_1 = '1' THEN 0
					WHEN farti.ATEXIST > farti.ATMIN THEN 0
					WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
					ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
				END AS ORDENAR			
				FROM CLEVER_SUPERSOYA.FArTi farti
				INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
				ON ft.TCLAVE = farti.TCLAVE
				INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
				ON faext.tclave = ft.TCLAVE
				WHERE farti.ICLAVE = :id_producto
				AND faext.iclave = :id_producto
				AND ft.TCLAVE in (".implode(",", $req_tiendas).")
				ORDER BY ft.TRAZON",
				[
					":id_producto" => $id_producto,
					":empaque" => $empaque,
					//":tiendas" => implode(",", $req_tiendas)
				]
			)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
			$productos[$key]['EXISTENCIAS'] = $productos_existencias_en_tiendas;
			$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_existencias_en_tiendas, 'COMPRAR'), function($k) {
				return intval($k) > 0;
			}));
			$total_productos += $productos[$key]['TOTAL_COMPRAR'];
		}
		
		$total_compras = $database->query(
			"SELECT farti.TCLAVE,
			FORMAT(
				SUM(
					CASE 
					WHEN fa.IEMPAQUE = 1 THEN farti.ATMAX - farti.ATEXIST
					WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.IEMPAQUE
					END
				),
			0) AS COMPRA
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti
			ON farti.iclave = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
			ON faext.iclave = farti.ICLAVE
			AND faext.tclave = farti.TCLAVE
			WHERE fa.INOSURTESMN = 0 AND fa.IACTIVO = 1
			AND fa.ICLAVEPROV != ''
			AND faext.sint_1 = 0
			AND farti.ATEXIST <= farti.ATMIN
			AND farti.ATEXIST >= 0
			AND (farti.ATMAX - farti.ATEXIST) > 0
			AND farti.TCLAVE in (".implode(",", $req_tiendas).")
			GROUP BY farti.TCLAVE
			ORDER BY 1",
			[
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

		$sum_compras =  $database->query(
			"SELECT farti.tclave,
			FORMAT(SUM(
				CASE 
				WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
				WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
				END
			),2)
			AS PAGAR,
			SUM(
				CASE 
				WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
				WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
				END
			)
			AS PAGAR_2
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN CLEVER_SUPERSOYA.FArTi farti
			ON farti.iclave = fa.ICLAVE
			INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
			ON faext.iclave = farti.ICLAVE AND faext.tclave = farti.TCLAVE
			WHERE fa.INOSURTESMN = 0 AND fa.IACTIVO = 1
			AND fa.ICLAVEPROV != ''
			AND (ATMAX - ATEXIST) > 0
			AND faext.sint_1 = 0
			AND ATEXIST <= ATMIN
			AND farti.ATEXIST >= 0
			AND farti.TCLAVE in (".implode(",", $req_tiendas).")
			GROUP BY farti.tclave
			ORDER BY 1",
			[
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$total_sum_compras = array_sum(array_filter(array_column($sum_compras, 'PAGAR_2'), function($k) {
			return floatval($k) > 0;
		}));

		$response["data"]["NOMBRES"] = $nombres_tiendas;
		$response["data"]["IDES"] = $idd;
		$response["data"]["SUM_COMPRAS"] = $sum_compras;
		$response["data"]["TOTAL_COMPRAS"] = $total_compras;
		$response["data"]["TIENDAS"] = $tiendas;
		$response["data"]["PRODUCTOS"] = $productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = $total_sum_compras;
		print_r(json_encode($response)); 
	}, $entidad."_get_productos_by_proveedor_smn");


// ================  GET PRODUCTOS POR PROVEEDORES CEDIS SUPER SOYA================= 

$router->map( 'GET', "$entidad/productos_by_proveedor/cedis/", function(){
	global $database;
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$req_tiendas = $_REQUEST["tiendas"];

	$productos = $database->query(
		"SELECT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, 
		fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE = '1' THEN '1 pieza'
			WHEN fa.IEMPAQUE > '1' THEN CONCAT(fa.IEMPAQUE,' piezas')
			END AS UNIDAD_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
			ELSE ''
			END AS TIPO_EMPAQUE_CLASS,
		fa.ICOSTO AS COSTO_PRODUCTO	
		FROM CLEVER_SUPERSOYA.FArticulos fa
		WHERE fa.ICLAVE IN (SELECT DISTINCT ICLAVE from CLEVER_SUPERSOYA.MultiProv)
		AND fa.IACTIVO = 1
		ORDER BY 1",
		[
		]
	)->fetchAll(PDO::FETCH_ASSOC);

	$tiendas = $database->query(
		"SELECT DISTINCT ft.TCLAVE AS ID_TIENDA,
		ft.TNOMBRE AS NOMBRE_TIENDA , UBICACION , LOCAL , FORANEO
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN CLEVER_SUPERSOYA.FArTi farti 
		ON farti.ICLAVE = fa.ICLAVE
		INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
		ON ft.TCLAVE = farti.TCLAVE
		LEFT JOIN CLEVER_SUPERSOYA.FTiendas_Ubicacion_CLEVER Ubi
		ON ft.TCLAVE = Ubi.TCLAVE
		LEFT JOIN CLEVER_SUPERSOYA.Fproveedores_Costo_CLEVER Cost
		ON fa.PCLAVE = Cost.PCLAVE
		WHERE fa.ICLAVE IN (SELECT DISTINCT ICLAVE from CLEVER_SUPERSOYA.MultiProv)
		AND fa.IACTIVO = 1
		AND ft.TCLAVE in (".implode(",", $req_tiendas).")
		ORDER BY NOMBRE_TIENDA", 
		[
		]
	)->fetchAll(PDO::FETCH_ASSOC);
	//$response["data"]["LAST"]= $database->last();
	$nombres_tiendas = array();
	$idd = array();
	foreach($tiendas as $key => $tienda ){
		$nombretienda = $tienda["NOMBRE_TIENDA"];
		if(!in_array($nombretienda, $nombres_tiendas)){ 
			array_push($nombres_tiendas, $nombretienda);
			array_push($idd, $tienda["ID_TIENDA"]);
		}
	}
	$total_productos = 0;
	foreach ($productos as $key => $producto) {
		$id_producto = $producto['ID_PRODUCTO'];
		$empaque = intval($producto['TIPO_EMPAQUE']);
		$productos_existencias_en_tiendas = $database->query(
			"SELECT 
			ft.TCLAVE as ID_TIENDA,
			ft.TNOMBRE AS NOMBRE_TIENDA, 
			farti.ICLAVE AS ID_PRODUCTO,
			farti.ATINV AS EXISTENCIAS_INVENTARIO,
			farti.ATEXIST AS EXISTENCIAS,
			farti.ATMAX AS MAXIMO_PRODUCTO,
			faext.sint_1,
			CASE  
				WHEN faext.sint_1 = 1 AND farti.ATEXIST < 0 THEN 'bg-success'
				WHEN faext.sint_1 = 1 THEN 'bg-primary'
				WHEN farti.ATEXIST < 0 THEN 'bg-danger'
				ELSE ''
			END AS STATUS_PRODUCTO,
			CASE  
				WHEN farti.ATEXIST < 0 THEN 0
				WHEN faext.sint_1 = '1' THEN 0
				WHEN farti.ATEXIST > farti.ATMIN THEN 0
				WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
				ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
			END AS COMPRAR,
			CASE  
				WHEN farti.ATEXIST < 0 THEN 0
				WHEN faext.sint_1 = '1' THEN 0
				WHEN farti.ATEXIST > farti.ATMIN THEN 0
				WHEN :empaque > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/:empaque) * :empaque
				ELSE FORMAT(farti.ATMAX - farti.ATEXIST, 0)
			END AS ORDENAR			
			FROM CLEVER_SUPERSOYA.FArTi farti
			INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
			ON ft.TCLAVE = farti.TCLAVE
			INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
			ON faext.tclave = ft.TCLAVE
			WHERE farti.ICLAVE = :id_producto
			AND faext.iclave = :id_producto
			AND ft.TCLAVE in (".implode(",", $req_tiendas).")
			ORDER BY ft.TRAZON",
			[
				":id_producto" => $id_producto,
				":empaque" => $empaque,
				//":tiendas" => implode(",", $req_tiendas)
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$productos[$key]['EXISTENCIAS'] = $productos_existencias_en_tiendas;
		$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_existencias_en_tiendas, 'COMPRAR'), function($k) {
			return intval($k) > 0;
		}));
		$total_productos += $productos[$key]['TOTAL_COMPRAR'];
	}
	
	$total_compras = $database->query(
		"SELECT farti.TCLAVE,
		FORMAT(
			SUM(
				CASE 
				WHEN fa.IEMPAQUE = 1 THEN farti.ATMAX - farti.ATEXIST
				WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.IEMPAQUE
				END
			),
		0) AS COMPRA
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN CLEVER_SUPERSOYA.FArTi farti
		ON farti.iclave = fa.ICLAVE
		INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
		ON faext.iclave = farti.ICLAVE
		AND faext.tclave = farti.TCLAVE
		WHERE fa.ICLAVE IN (SELECT DISTINCT ICLAVE from CLEVER_SUPERSOYA.MultiProv)
		AND fa.IACTIVO = 1
		AND faext.sint_1 = 0
		AND farti.ATEXIST <= farti.ATMIN
		AND farti.ATEXIST >= 0
		AND (farti.ATMAX - farti.ATEXIST) > 0
		AND farti.TCLAVE in (".implode(",", $req_tiendas).")
		GROUP BY farti.TCLAVE
		ORDER BY 1",
		[
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$sum_compras =  $database->query(
		"SELECT farti.tclave,
		FORMAT(SUM(
			CASE 
			WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
			WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
			END
		),2)
		AS PAGAR,
		SUM(
			CASE 
			WHEN fa.IEMPAQUE = 1 THEN (ATMAX - ATEXIST) * fa.ICOSTO
			WHEN fa.IEMPAQUE > 1 THEN CEIL((farti.ATMAX - farti.ATEXIST)/fa.IEMPAQUE) * fa.ICOSTO * fa.IEMPAQUE
			END
		)
		AS PAGAR_2
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN CLEVER_SUPERSOYA.FArTi farti
		ON farti.iclave = fa.ICLAVE
		INNER JOIN CLEVER_SUPERSOYA.farti_ext faext
		ON faext.iclave = farti.ICLAVE AND faext.tclave = farti.TCLAVE
		WHERE fa.ICLAVE IN (SELECT DISTINCT ICLAVE from CLEVER_SUPERSOYA.MultiProv)
		AND fa.IACTIVO = 1
		AND (ATMAX - ATEXIST) > 0
		AND faext.sint_1 = 0
		AND ATEXIST <= ATMIN
		AND farti.ATEXIST >= 0
		AND farti.TCLAVE in (".implode(",", $req_tiendas).")
		GROUP BY farti.tclave
		ORDER BY 1",
		[
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$total_sum_compras = array_sum(array_filter(array_column($sum_compras, 'PAGAR_2'), function($k) {
		return floatval($k) > 0;
	}));

	$response["data"]["NOMBRES"] = $nombres_tiendas;
	$response["data"]["IDES"] = $idd;
	$response["data"]["SUM_COMPRAS"] = $sum_compras;
	$response["data"]["TOTAL_COMPRAS"] = $total_compras;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = $total_sum_compras;
	print_r(json_encode($response)); 
}, $entidad."_get_productos_by_proveedor_cedis");


// ================  GET EXISTENCIA BY TIENDA PRODUCTO ================= 

	$router->map( 'GET', "$entidad/existencia_by_tienda_producto/", function(){
		global $database;
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_producto = $_REQUEST["id_producto"];
		$id_tienda = $_REQUEST["id_tienda"];
		
		$data = $database->query(
			"SELECT 
			ft.TNOMBRE AS NOMBRE_TIENDA,
			fa.IDESC NOMBRE_PRODUCTO,
			farti.ICLAVE AS ID_PRODUCTO, 
			ATEXIST AS EXISTENCIA,
			ATMAX AS TIENDA_MAXIMO, ATMIN AS TIENDA_MINIMO, 
			ATULTCOMPRA AS FECHA_ULTIMA_COMPRA, ATULTVENTA AS FECHA_ULTIMA_VENTA
			FROM 
			CLEVER_SUPERSOYA.FArTi farti
			INNER JOIN CLEVER_SUPERSOYA.FTiendas ft
			ON ft.TCLAVE = farti.TCLAVE
			INNER JOIN CLEVER_SUPERSOYA.FArticulos fa
			ON fa.ICLAVE = farti.ICLAVE
			WHERE farti.ICLAVE = :id_producto 
			AND farti.TCLAVE = :id_tienda
			LIMIT 1",
			[
				":id_producto" => $id_producto,
				":id_tienda" => $id_tienda
			]
		)->fetchAll(PDO::FETCH_ASSOC)[0];


		$day = date('w');
		$current_week = date('Y-m-d', strtotime('-'. $day + 1 .' days'));
		$suma_cantidad = 0;
		
		for ($i=1; $i <= 4; $i++) { 
			
			$fecha_ini = date('Y-m-d', strtotime("-$i week", strtotime($current_week)));
			$fecha_fin = date('Y-m-d', strtotime("+6 day", strtotime($fecha_ini)));	
			
			// CANTIDAD DE PRODUCTO POR VENTAS FECHAS
			$cantidad = $database->query(
				"SELECT SUM(pmdet.atmcant) AS CANTIDAD
				FROM CLEVER_SUPERSOYA.pv_movimientos_det pmdet
				WHERE pmdet.iclave = :id_producto 
				AND pmdet.tclave = :id_tienda
				AND pmdet.atmdesc = 'VT'
				AND pmdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin",
				[
					":id_producto" => $id_producto,
					":id_tienda" => $id_tienda,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59'
				]
			)->fetchAll(PDO::FETCH_ASSOC)[0];
				
			$data['SEMANA'.$i] = [
				"FECHA_INICIAL" => date('d-m-Y', strtotime($fecha_ini)), 
				"FECHA_FINAL" => date('d-m-Y', strtotime($fecha_fin)), 
				"CANTIDAD" => is_null($cantidad['CANTIDAD']) ? 0 : intval($cantidad['CANTIDAD'])
			];

			$suma_cantidad += is_null($cantidad['CANTIDAD']) ? 0 : intval($cantidad['CANTIDAD']);

		}
		
		$data['SEMANA_PROMEDIO'] = $suma_cantidad / 4;
		
		$response["data"] = $data;
		print_r(json_encode($response)); 
	}, $entidad."_get_existencia_by_tienda_producto");

// ================  INSERTAR ORDEN DE COMPRA ================= 

	$router->map( 'POST', "$entidad/orden_compra/", function(){
		global $database_super_soya, $response, $orden_de_compra, $USUARIO;
		$response = ["response" => "success", "message" => 'Dato(s) insertado(s)'];
		$json = file_get_contents("php://input"); 
		$orden_de_compra = json_decode($json);	
		$database_super_soya->action(function($database) {
			global $response, $orden_de_compra, $USUARIO;
			$errors = [];
			// DATA
			$proveedor = $orden_de_compra->PROVEEDOR;
			$total = $orden_de_compra->TOTAL;
			$productos = $orden_de_compra->PRODUCTOS;
			$folio = $orden_de_compra->FOLIO;
			$considerar = $orden_de_compra->CONSIDERAR;
			$fecha_limite = $orden_de_compra->FECHA_LIMITE;
			$plazo = $orden_de_compra->PLAZO;
			$idsTiendas = $orden_de_compra->TIENDAS;
			$retomarOrden = $orden_de_compra->RETOMAR_ORDEN;
			$response["tiendas"] = $idsTiendas;

			if($retomarOrden == "false"){
				// ORDEN NUEVA A PARTIR DE ORDEN CANCELADA
				$database->update("FDocCompras", 
					[
						"tclave" => 0,
						"pclave" => $proveedor,
						"dpmov" => 'CM',
						"fcomfechaini" => date('Y-m-d'),
						"fcomfechafin" => $fecha_limite,
						"fcomnotas" => 'Pedido Automatico/Tiendas-Autorizo: Compras (compras)',
						"fcomparcial" => 1,
						"uddate" => date('Y-m-d H:m:i'),
						"userid" => $USUARIO,
						"fcomtotal" => $total,
						"fcomiva" => 0.00,
						"fcomplazo" => $plazo,
						"fcomdesc_esp" => 0.0000,
						"fcomcerrado" => 0,
						"fcomfechaela" => date('Y-m-d'),
						"fcomfechaultcambio" => date('Y-m-d'),
					],
					[
						"dpfolio" => $folio
					]
				);
				$response["last false"] = $database->last();
				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				foreach ($productos as $key => $producto) {
					foreach ($producto->EXISTENCIAS as $id_tienda => $existencia) {
						// var_dump($id_tienda);
						//var_dump($existencia->ORDEN);
						//var_dump($producto->ID_PRODUCTO);
						$database->update("FMovArTiComp", 
							[
								"icant" => $existencia->ORDEN,
								"isaldo" => $existencia->ORDEN,
								//"pclave" => $proveedor,
								//"dpmov" => 'CM',
								//"msc" => $existencia->SUBTOTAL,
								//"almacen" => 0
							],
							[
								"iclave" => $producto->ID_PRODUCTO,
								"dpfolio" => $folio,
								"tclave" => $id_tienda
							]
						);
						
						if ($database->error()[2] > 0) {
							array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
						}
						if($existencia -> FLAG){
							$database->update("FMovArTiComp_notas", 
								[
									"iclave" => $producto->ID_PRODUCTO,
									"tclave" => $id_tienda,
									"comentario" => $existencia->COMENTARIO

								],
								[
									"dpfolio" => $folio
								]
							);
							if ($database->error()[2] > 0) {
								array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
							}
						}
						//sumar inmediatamente a inventarios
						if($considerar) {
							$database->update("FArTi", 
							[
								"ATEXIST[+]" => intval($existencia->ORDEN),
							],
							["TCLAVE" => $id_tienda, "ICLAVE" => $producto->ID_PRODUCTO]
						);
						}
					}
				}
				$database->update("FDocCompras_Entregadas_CLEVER",
					[
						"ENTREGADO" => 0
					],
					[
						"DPFOLIO" => $folio
				]);
				if(count($errors) > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
			}else{		
				// CREACION DE ORDEN
				$max_folio = $database->max("FDocCompras", "dpfolio");
				$nuevo_folio = $max_folio + 1;
				$database->insert("FDocCompras", 
					[
						"tclave" => 0,
						"pclave" => $proveedor,
						"dpfolio" => $nuevo_folio,
						"dpmov" => 'CM',
						"fcomfechaini" => date('Y-m-d'),
						"fcomfechafin" => $fecha_limite,
						"fcomnotas" => 'Pedido Automatico/Tiendas-Autorizo: Compras (compras)',
						"fcomparcial" => 1,
						"uddate" => date('Y-m-d H:m:i'),
						"userid" => $USUARIO,
						"fcomtotal" => $total,
						"fcomiva" => 0.00,
						"fcomplazo" => $plazo,
						"fcomdesc_esp" => 0.0000,
						"fcomcerrado" => 0,
						"fcomfechaela" => date('Y-m-d'),
						"fcomfechaultcambio" => date('Y-m-d'),
					]
				);
				$response["last true"] = $database->last();
				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				foreach($idsTiendas as $tienda){
					$database->insert("FDocCompras_Entregadas_CLEVER",
					[
						"DPFOLIO" => $nuevo_folio,
						"TCLAVE" => $tienda
					]);
				}

				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				$response["productos"] = $productos;
				foreach ($productos as $key => $producto) {
					foreach ($producto->EXISTENCIAS as $id_tienda => $existencia) {
						// var_dump($id_tienda);
						// var_dump($existencia->ORDEN);
						// var_dump($producto->ID_PRODUCTO);
						$database->insert("FMovArTiComp", 
							[
								"iclave" => $producto->ID_PRODUCTO,
								"icant" => $existencia->ORDEN,
								"isaldo" => $existencia->ORDEN,
								"tclave" => $id_tienda,
								"pclave" => $proveedor,
								"dpfolio" => $nuevo_folio,
								"dpmov" => 'CM',
								"msc" => $existencia->SUBTOTAL,
								"almacen" => 0
							]
						);
						$response["insert tiendas"] = $database->last();
						if ($database->error()[2] > 0) {
							array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
						}
						if($existencia -> FLAG){
							$database->insert("FMovArTiComp_notas", 
								[
									"iclave" => $producto->ID_PRODUCTO,
									"tclave" => $id_tienda,
									"dpfolio" => $nuevo_folio,
									"comentario" => $existencia->COMENTARIO

								]
							);
							if ($database->error()[2] > 0) {
								array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
							}
						}
						//sumar inmediatamente a inventarios
						if($considerar) {
							$database->update("FArTi", 
							[
								"ATEXIST[+]" => intval($existencia->ORDEN),
							],
							["TCLAVE" => $id_tienda, "ICLAVE" => $producto->ID_PRODUCTO]
						);
						}
					}
				}
				if(count($errors) > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
			}
		});
		print_r(json_encode($response)); 
	}, $entidad."_insert_orden_compra");

	// ================  INSERTAR BORRADOR DE  ORDEN DE COMPRA ================= 

	$router->map( 'POST', "$entidad/orden_compra_borrador/", function(){
		global $database_super_soya, $response, $orden_de_compra, $USUARIO;
		$response = ["response" => "success", "message" => 'Dato(s) insertado(s)'];
		$json = file_get_contents("php://input"); 
		$orden_de_compra = json_decode($json);	
		$database_super_soya->action(function($database) {
			global $response, $orden_de_compra, $USUARIO;
			$errors = [];
			// DATA
			$proveedor = $orden_de_compra->PROVEEDOR;
			$total = $orden_de_compra->TOTAL;
			$productos = $orden_de_compra->PRODUCTOS;
			$folio = $orden_de_compra->FOLIO;
			$considerar = $orden_de_compra->CONSIDERAR;
			$fecha_limite = $orden_de_compra->FECHA_LIMITE;
			$plazo = $orden_de_compra->PLAZO;
			$idsTiendas = $orden_de_compra->TIENDAS;
			$retomarOrden = $orden_de_compra->RETOMAR_ORDEN;
			$editarBorrador = $orden_de_compra->EDITAR_BORRADOR;
			$response["tiendas"] = $idsTiendas;

			if($editarBorrador == "false"){
				// ORDEN NUEVA A PARTIR DE ORDEN CANCELADA
				$database->update("FDocCompras_Borrador", 
					[
						"tclave" => 0,
						"pclave" => $proveedor,
						"dpmov" => 'CM',
						"fcomfechaini" => date('Y-m-d'),
						"fcomfechafin" => $fecha_limite,
						"fcomnotas" => 'Pedido Automatico/Tiendas-Autorizo: Compras (compras)',
						"fcomparcial" => 1,
						"uddate" => date('Y-m-d H:m:i'),
						"userid" => $USUARIO,
						"fcomtotal" => $total,
						"fcomiva" => 0.00,
						"fcomplazo" => $plazo,
						"fcomdesc_esp" => 0.0000,
						"fcomcerrado" => 0,
						"fcomfechaela" => date('Y-m-d'),
						"fcomfechaultcambio" => date('Y-m-d'),
					],
					[
						"dpfolio" => $folio
					]
				);
				$response["last false"] = $database->last();
				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				foreach ($productos as $key => $producto) {
					foreach ($producto->EXISTENCIAS as $id_tienda => $existencia) {
						// var_dump($id_tienda);
						//var_dump($existencia->ORDEN);
						//var_dump($producto->ID_PRODUCTO);
						$database->update("FMovArTiComp_Borrador", 
							[
								"icant" => $existencia->ORDEN,
								"isaldo" => $existencia->ORDEN,
								//"pclave" => $proveedor,
								//"dpmov" => 'CM',
								//"msc" => $existencia->SUBTOTAL,
								//"almacen" => 0
							],
							[
								"iclave" => $producto->ID_PRODUCTO,
								"dpfolio" => $folio,
								"tclave" => $id_tienda
							]
						);
						
						if ($database->error()[2] > 0) {
							array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
						}
						if($existencia -> FLAG){
							$database->update("FMovArTiComp_notas", 
								[
									"iclave" => $producto->ID_PRODUCTO,
									"tclave" => $id_tienda,
									"comentario" => $existencia->COMENTARIO

								],
								[
									"dpfolio" => $folio
								]
							);
							if ($database->error()[2] > 0) {
								array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
							}
						}
						//sumar inmediatamente a inventarios
						if($considerar) {
							$database->update("FArTi", 
							[
								"ATEXIST[+]" => intval($existencia->ORDEN),
							],
							["TCLAVE" => $id_tienda, "ICLAVE" => $producto->ID_PRODUCTO]
						);
						}
					}
					$response["last productos"] = $database->last();
					
				}
				$database->update("FDocCompras_Entregadas_CLEVER",
					[
						"ENTREGADO" => 0
					],
					[
						"DPFOLIO" => $folio
				]);
				if(count($errors) > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
			}else{		
				// CREACION DE ORDEN
				$max_folio = $database->max("FDocCompras_Borrador", "dpfolio");
				$nuevo_folio = $max_folio + 1;
				$database->insert("FDocCompras_Borrador", 
					[
						"tclave" => 0,
						"pclave" => $proveedor,
						"dpfolio" => $nuevo_folio,
						"dpmov" => 'CM',
						"fcomfechaini" => date('Y-m-d'),
						"fcomfechafin" => $fecha_limite,
						"fcomnotas" => 'Pedido Automatico/Tiendas-Autorizo: Compras (compras)',
						"fcomparcial" => 1,
						"uddate" => date('Y-m-d H:m:i'),
						"userid" => $USUARIO,
						"fcomtotal" => $total,
						"fcomiva" => 0.00,
						"fcomplazo" => $plazo,
						"fcomdesc_esp" => 0.0000,
						"fcomcerrado" => 0,
						"fcomfechaela" => date('Y-m-d'),
						"fcomfechaultcambio" => date('Y-m-d'),
					]
				);
				$response["last true"] = $database->last();
				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				foreach($idsTiendas as $tienda){
					$database->insert("FDocCompras_Entregadas_CLEVER",
					[
						"DPFOLIO" => $nuevo_folio,
						"TCLAVE" => $tienda
					]);
				}

				if ($database->error()[2] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
				$response["productos"] = $productos;
				foreach ($productos as $key => $producto) {
					foreach ($producto->EXISTENCIAS as $id_tienda => $existencia) {
						// var_dump($id_tienda);
						// var_dump($existencia->ORDEN);
						// var_dump($producto->ID_PRODUCTO);
						$database->insert("FMovArTiComp_Borrador", 
							[
								"iclave" => $producto->ID_PRODUCTO,
								"icant" => $existencia->ORDEN,
								"isaldo" => $existencia->ORDEN,
								"tclave" => $id_tienda,
								"pclave" => $proveedor,
								"dpfolio" => $nuevo_folio,
								"dpmov" => 'CM',
								"msc" => $existencia->SUBTOTAL,
								"almacen" => 0
							]
						);
						$response["insert tiendas"] = $database->last();
						if ($database->error()[2] > 0) {
							array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
						}
						if($existencia -> FLAG){
							$database->insert("FMovArTiComp_notas", 
								[
									"iclave" => $producto->ID_PRODUCTO,
									"tclave" => $id_tienda,
									"dpfolio" => $nuevo_folio,
									"comentario" => $existencia->COMENTARIO

								]
							);
							if ($database->error()[2] > 0) {
								array_push($errors, ["id_tienda" => $id_tienda, "id_producto" => $producto->ID_PRODUCTO, "error"=>$database->error()[2]]);
							}
						}
						//sumar inmediatamente a inventarios
						if($considerar) {
							$database->update("FArTi", 
							[
								"ATEXIST[+]" => intval($existencia->ORDEN),
							],
							["TCLAVE" => $id_tienda, "ICLAVE" => $producto->ID_PRODUCTO]
						);
						}
					}
				}
				if(count($errors) > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
			}
		});
		print_r(json_encode($response)); 
	}, $entidad."_insert_orden_compra_borrador");

// ================  GET ORDENES DE COMPRA POR PRODUCTO ================= 
	$router->map( 'GET', "$entidad/ordenes_de_compras_by_proveedor/", function(){
		global $database_super_soya;
		$response = ["response" => "success", "message" => 'Dato(s) obtenido(s)'];
		$proveedor = $_REQUEST['proveedor'];
		$fecha_ini = $_REQUEST['fecha_ini'];
		$fecha_fin = $_REQUEST['fecha_fin'];
		$where = ["pclave" => $proveedor, "ORDER" => ["fcomfechaini" => "DESC", "dpfolio" => "DESC"]];
		if($fecha_ini != "" && $fecha_fin != "") {
			$where = array_merge($where, ["OR" => ["fcomfechaini[<>]" => [$fecha_ini, $fecha_fin], "fcomfechafin[<>]" => [$fecha_ini, $fecha_fin], ]]);
		}
		$response['data'] = $database_super_soya->select(
			"FDocCompras",
			[
				"dpmov",
				"dpfolio(FOLIO)[Int]",
				"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),
				"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),
				"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),
			], 
			$where
		);
		$response['borrador'] = $database_super_soya->select(
			"FDocCompras_Borrador",
			[
				"dpmov",
				"dpfolio(FOLIO)[Int]",
				"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),
				"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),
				"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),
			], 
			$where
		);
		if ($database_super_soya->error()[2] > 0) {
			$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
		}
		print_r(json_encode($response)); 
	}, $entidad."_get_ordenes_de_compras_by_proveedor");

// ================  GET SINGLE ORDEN DE COMPRA ================= 
	$router->map( 'GET', "$entidad/orden_compra/", function() {
		global $database_super_soya, $database;		
		$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
		
		$id_proveedor = $_REQUEST["id_proveedor"];
		$folio = $_REQUEST["folio"];

		$info_orden_compra = $database_super_soya->get("FDocCompras", ["fcomtotal(INVERSION)[Number]"], ["dpfolio" => $folio]);

		$productos = $database_super_soya->query(
			"SELECT DISTINCT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, 
			fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE,comentario, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
			fa.IEMPAQUE as UNIDAD_PRODUCTO, 
			CASE  
				WHEN fa.IEMPAQUE = 1 THEN 'pieza'
				WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,'piezas')
				END AS EMPAQUE_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
				ELSE ''
				END AS TIPO_EMPAQUE_CLASS,
			fa.ICOSTO AS COSTO_PRODUCTO	
			FROM CLEVER_SUPERSOYA.FArticulos fa
			INNER JOIN FMovArTiComp fmovac ON
			fmovac.iclave = fa.ICLAVE 
			LEFT JOIN  FMovArTiComp_notas ON fmovac.ICLAVE = FMovArTiComp_notas.ICLAVE AND fmovac.tclave =  FMovArTiComp_notas.tclave 
			AND fmovac.pclave = :id_proveedor
			AND fmovac.dpfolio = :folio
			WHERE fa.PCLAVE = :id_proveedor
			AND fa.IACTIVO = 1
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
				":folio" => $folio
			]
		)->fetchAll(PDO::FETCH_ASSOC);
				$last=$database_super_soya->last();
		$tiendas = $database_super_soya->select("FMovArTiComp",
			["[><]FTiendas" => ["tclave" => "TCLAVE"]],
			[
				"ID_TIENDA" => Medoo\Medoo::raw('DISTINCT FMovArTiComp.tclave'),
				"FTiendas.TNOMBRE(NOMBRE_TIENDA)"
			],
			[
				"dpfolio" => $folio,
				"ORDER" => "FTiendas.TNOMBRE"
			]
		);
		
		$total_productos = 0;
		foreach ($productos as $key => $producto) {
			$id_producto = $producto['ID_PRODUCTO'];
			$productos_ordenados_por_tiendas = $database_super_soya->query(
				"SELECT 
				FMovArTiComp.tclave AS ID_TIENDA, 
				FMovArTiComp.iclave AS ID_PRODUCTO, 
				ROUND(icant, 0) AS ORDENADO, FMovArTiComp_notas.comentario,
				isaldo, 
				pclave AS ID_PROVEEDOR, 
				dpmov, 
				msc
				FROM FMovArTiComp
				LEFT JOIN  FMovArTiComp_notas ON FMovArTiComp.ICLAVE = FMovArTiComp_notas.ICLAVE AND FMovArTiComp.tclave =  FMovArTiComp_notas.tclave 
				WHERE 
				FMovArTiComp.dpfolio = :folio
				AND FMovArTiComp.iclave = :id_producto
				",
				[
					":id_producto" => $id_producto,
					":folio" => $folio
				]
			)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
			$productos[$key]['ORDENADO'] = $productos_ordenados_por_tiendas;
			$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_ordenados_por_tiendas, 'ORDENADO'), function($k) {
				return intval($k) > 0;
			}));
			$total_productos += $productos[$key]['TOTAL_COMPRAR'];
		}
		
		
		$total_compras = $database_super_soya->query(
			"SELECT 
			tclave AS ID_TIENDA, 
			FORMAT(SUM(icant),0) AS ORDENADO
			FROM FMovArTiComp
			WHERE dpfolio = :folio
			AND pclave = :id_proveedor
			GROUP BY tclave
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
				":folio" => $folio,
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

		$sum_compras =  $database_super_soya->query(
			"SELECT 
			tclave AS ID_TIENDA, 
			FORMAT(SUM(msc),2) AS PAGADO,
			SUM(msc) AS PAGADO_2
			FROM FMovArTiComp
			WHERE dpfolio = :folio
			AND pclave = :id_proveedor
			GROUP BY tclave
			ORDER BY 1",
			[
				":id_proveedor" => $id_proveedor,
				":folio" => $folio,
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

		$proveedor_rangos = $database_super_soya->select(
			"FDocCompras",
			[
				"[><]FProveedores" => ["pclave" => "PCLAVE"]
			],
			[
				"dpfolio (FOLIO)",
				"FDocCompras.pclave (CLAVE)",
				"PEMAIL (EMAIL)",
				"PRAZON (NOMBRE)",
				"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),
				"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),
				"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),
			], 
			[
				"dpfolio" => $folio
			]
		);
		

		$response["data"]["SUM_COMPRAS"] = $sum_compras;
		$response["data"]["TOTAL_COMPRAS"] = $total_compras;
		$response["data"]["TIENDAS"] = $tiendas;
		$response["data"]["PRODUCTOS"] = $productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
		$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = number_format($info_orden_compra["INVERSION"], 2);
		$response["data"]["PROVEEDOR"] = $proveedor_rangos;
		$response["data"]["LAST"] = $last;
		print_r(json_encode($response)); 
	}, $entidad."_get_orden_compra");


// ================  GET SINGLE ORDEN DE COMPRA SUPER MAYOREO NATURISTA ================= 
$router->map( 'GET', "$entidad/orden_compra/smn/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$info_orden_compra = $database_super_soya->get("FDocCompras", ["fcomtotal(INVERSION)[Number]"], ["dpfolio" => $folio]);

	$productos = $database_super_soya->query(
		"SELECT DISTINCT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, fa.ICLAVEPROV AS ID_CLAVE_PROV, 
		fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE,comentario, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
		fa.IEMPAQUE as UNIDAD_PRODUCTO, 
		CASE  
			WHEN fa.IEMPAQUE = 1 THEN 'pieza'
			WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,'piezas')
			END AS EMPAQUE_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
			ELSE ''
			END AS TIPO_EMPAQUE_CLASS,
		fa.ICOSTO AS COSTO_PRODUCTO	
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN FMovArTiComp fmovac ON
		fmovac.iclave = fa.ICLAVE 
		LEFT JOIN  FMovArTiComp_notas ON fmovac.ICLAVE = FMovArTiComp_notas.ICLAVE AND fmovac.tclave =  FMovArTiComp_notas.tclave
		AND fmovac.pclave = :id_proveedor
		AND fmovac.dpfolio = :folio
		WHERE fa.INOSURTESMN = 0 AND fa.IACTIVO = 1
		AND fa.ICLAVEPROV != ''
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio
		]
	)->fetchAll(PDO::FETCH_ASSOC);
			$last=$database_super_soya->last();
	$tiendas = $database_super_soya->select("FMovArTiComp",
		["[><]FTiendas" => ["tclave" => "TCLAVE"]],
		[
			"ID_TIENDA" => Medoo\Medoo::raw('DISTINCT FMovArTiComp.tclave'),
			"FTiendas.TNOMBRE(NOMBRE_TIENDA)",
			"FTiendas.TCLIENTESMN(NOMBRE_SMN)"
		],
		[
			"dpfolio" => $folio,
			"ORDER" => "FTiendas.TNOMBRE"
		]
	);
	
	$total_productos = 0;
	foreach ($productos as $key => $producto) {
		$id_producto = $producto['ID_PRODUCTO'];
		$productos_ordenados_por_tiendas = $database_super_soya->query(
			"SELECT 
			FMovArTiComp.tclave AS ID_TIENDA, 
			FMovArTiComp.iclave AS ID_PRODUCTO, 
			ROUND(icant, 0) AS ORDENADO, FMovArTiComp_notas.comentario,
			isaldo, 
			pclave AS ID_PROVEEDOR, 
			dpmov, 
			msc
			FROM FMovArTiComp
			LEFT JOIN  FMovArTiComp_notas ON FMovArTiComp.ICLAVE = FMovArTiComp_notas.ICLAVE AND FMovArTiComp.tclave =  FMovArTiComp_notas.tclave
			WHERE 
			FMovArTiComp.dpfolio = :folio
			AND FMovArTiComp.iclave = :id_producto
			",
			[
				":id_producto" => $id_producto,
				":folio" => $folio
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$productos[$key]['ORDENADO'] = $productos_ordenados_por_tiendas;
		$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_ordenados_por_tiendas, 'ORDENADO'), function($k) {
			return intval($k) > 0;
		}));
		$total_productos += $productos[$key]['TOTAL_COMPRAR'];
	}
	
	
	$total_compras = $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(icant),0) AS ORDENADO
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$sum_compras =  $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(msc),2) AS PAGADO,
		SUM(msc) AS PAGADO_2
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$proveedor_rangos = $database_super_soya->select(
		"FDocCompras",
		[
			"[><]FProveedores" => ["pclave" => "PCLAVE"]
		],
		[
			"dpfolio (FOLIO)",
			"FDocCompras.pclave (CLAVE)",
			"PEMAIL (EMAIL)",
			"PRAZON (NOMBRE)",
			"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),
			"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),
			"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),
		], 
		[
			"dpfolio" => $folio
		]
	);
	

	$response["data"]["SUM_COMPRAS"] = $sum_compras;
	$response["data"]["TOTAL_COMPRAS"] = $total_compras;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = number_format($info_orden_compra["INVERSION"], 2);
	$response["data"]["PROVEEDOR"] = $proveedor_rangos;
	$response["data"]["LAST"] = $last;
	print_r(json_encode($response)); 
}, $entidad."_get_orden_compra_smn");


// ================  GET SINGLE ORDEN DE COMPRA CEDIS SUPER SOYA ================= 
$router->map( 'GET', "$entidad/orden_compra/cedis/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$info_orden_compra = $database_super_soya->get("FDocCompras", ["fcomtotal(INVERSION)[Number]"], ["dpfolio" => $folio]);

	$productos = $database_super_soya->query(
		"SELECT DISTINCT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, fa.ICLAVEPROV AS ID_CLAVE_PROV, 
		fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE,comentario, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
		fa.IEMPAQUE as UNIDAD_PRODUCTO, 
		CASE  
			WHEN fa.IEMPAQUE = 1 THEN 'pieza'
			WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,'piezas')
			END AS EMPAQUE_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
			ELSE ''
			END AS TIPO_EMPAQUE_CLASS,
		fa.ICOSTO AS COSTO_PRODUCTO	
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN FMovArTiComp fmovac ON
		fmovac.iclave = fa.ICLAVE 
		LEFT JOIN  FMovArTiComp_notas ON fmovac.ICLAVE = FMovArTiComp_notas.ICLAVE AND fmovac.tclave =  FMovArTiComp_notas.tclave
		AND fmovac.pclave = :id_proveedor
		AND fmovac.dpfolio = :folio
		WHERE fa.ICLAVE IN (SELECT DISTINCT ICLAVE from CLEVER_SUPERSOYA.MultiProv)
		AND fa.IACTIVO = 1
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio
		]
	)->fetchAll(PDO::FETCH_ASSOC);
			$last=$database_super_soya->last();
	$tiendas = $database_super_soya->select("FMovArTiComp",
		["[><]FTiendas" => ["tclave" => "TCLAVE"]],
		[
			"ID_TIENDA" => Medoo\Medoo::raw('DISTINCT FMovArTiComp.tclave'),
			"FTiendas.TNOMBRE(NOMBRE_TIENDA)"
		],
		[
			"dpfolio" => $folio,
			"ORDER" => "FTiendas.TNOMBRE"
		]
	);
	
	$total_productos = 0;
	foreach ($productos as $key => $producto) {
		$id_producto = $producto['ID_PRODUCTO'];
		$productos_ordenados_por_tiendas = $database_super_soya->query(
			"SELECT 
			FMovArTiComp.tclave AS ID_TIENDA, 
			FMovArTiComp.iclave AS ID_PRODUCTO, 
			ROUND(icant, 0) AS ORDENADO, FMovArTiComp_notas.comentario,
			isaldo, 
			pclave AS ID_PROVEEDOR, 
			dpmov, 
			msc
			FROM FMovArTiComp
			LEFT JOIN  FMovArTiComp_notas ON FMovArTiComp.ICLAVE = FMovArTiComp_notas.ICLAVE AND FMovArTiComp.tclave =  FMovArTiComp_notas.tclave
			WHERE 
			FMovArTiComp.dpfolio = :folio
			AND FMovArTiComp.iclave = :id_producto
			",
			[
				":id_producto" => $id_producto,
				":folio" => $folio
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$productos[$key]['ORDENADO'] = $productos_ordenados_por_tiendas;
		$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_ordenados_por_tiendas, 'ORDENADO'), function($k) {
			return intval($k) > 0;
		}));
		$total_productos += $productos[$key]['TOTAL_COMPRAR'];
	}
	
	
	$total_compras = $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(icant),0) AS ORDENADO
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$sum_compras =  $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(msc),2) AS PAGADO,
		SUM(msc) AS PAGADO_2
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$proveedor_rangos = $database_super_soya->select(
		"FDocCompras",
		[
			"[><]FProveedores" => ["pclave" => "PCLAVE"]
		],
		[
			"dpfolio (FOLIO)",
			"FDocCompras.pclave (CLAVE)",
			"PEMAIL (EMAIL)",
			"PRAZON (NOMBRE)",
			"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),
			"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),
			"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),
		], 
		[
			"dpfolio" => $folio
		]
	);
	

	$response["data"]["SUM_COMPRAS"] = $sum_compras;
	$response["data"]["TOTAL_COMPRAS"] = $total_compras;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = number_format($info_orden_compra["INVERSION"], 2);
	$response["data"]["PROVEEDOR"] = $proveedor_rangos;
	$response["data"]["LAST"] = $last;
	print_r(json_encode($response)); 
}, $entidad."_get_orden_compra_cedis");


// ================  GET VENTAS POR PRODUCTO ================= 
	$router->map( 'GET', "$entidad/productos/ventas/", function(){
		global $database_super_soya;
		$response = ["response" => "success", "message" => 'Dato(s) obtenido(s)'];
		$response['data'] = $database_super_soya->select(
			"FArticulos", 
			["[><]pv_movimientos_det" => ["ICLAVE" => "iclave"]],
			[
				"FArticulos.ICLAVE(ID_PRODUCTO)[Int]",
				"FArticulos.IDESC(NOMBRE_PRODUCTO)",
				"PRECIO_UNITARIO" => Medoo\Medoo::raw("FORMAT(FArticulos.IVENTA, 2)"),
				"FArticulos.ICOSTO(COSTO)",
				"TIPO_EMPAQUE" => Medoo\Medoo::raw("CASE WHEN FArticulos.IEMPAQUE = 1 THEN '1 pieza' WHEN FArticulos.IEMPAQUE > 1 THEN CONCAT(FArticulos.IEMPAQUE,' piezas por empaque') END"),
				"VENTAS_PRODUCTO" => Medoo\Medoo::raw('FORMAT(SUM(atmventa),2)'),
				"VENTAS_UNIDAD" => Medoo\Medoo::raw('FORMAT(SUM(atmcant),2)')
			], 
			[
				"FArticulos.IACTIVO" => 1,
				"atmfecha[<>]" => [$_REQUEST['fecha_ini'], $_REQUEST['fecha_fin']],
				"pv_movimientos_det.atmdesc" => 'VT',
				"GROUP" => "FArticulos.ICLAVE"
			]
		);
		if ($database_super_soya->error()[2] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database_super_soya->error()[2]];
		}
		print_r(json_encode($response)); 
	}, $entidad."_get_productos_ventas");
// ================ OBTENER PROVEEDOR BY ID ============
	$router->map('GET',"$entidad/proveedor/", function(){
		global $database_super_soya;
		$data = $database_super_soya->get("FProveedores",["[><]fproveedores_ext"=> ["PCLAVE"=>"pclave"],"[>]FProveedores_Tipo_Clever"=>["PCLAVE"=>"PCLAVE"],"[>]Fproveedores_Costo_CLEVER"=> ["PCLAVE"=>"PCLAVE"]], "*", ["FProveedores.PCLAVE" => $_REQUEST['id_proveedor']]);
		$data["ext2"] = $database_super_soya->get("fproveedores_ext2", "*", ["pclave" => $_REQUEST['id_proveedor']]);
		$response = ["response" => "success", "message" => 'Dato(s) obtenido(s)', "data" => $data];		
		$response["last"] = $database_super_soya->last();
		print_r(json_encode($response));
	}, $entidad."_get_proveedor");

// ================ INSERTAR PROVEEDOR ================= 

$router->map( 'POST', "$entidad/proveedor/", function(){
	global  $database_super_soya;
	$json 	= 	file_get_contents("php://input"); 
	$proveedor 	= 	json_decode($json);
	
	$response = ["response"=>"success", "message"=>"éxito"];
	
	$database_super_soya->insert("FProveedores", 
		[	
			"PCLAVE" => $proveedor->PCLAVE,
			"PRAZON" => $proveedor->PRAZON,
			"PDIR" => $proveedor->PDIR,
			"PFAX"=>$proveedor->PFAX,
			"PTEL1" => $proveedor->PTEL1,
			"PTEL2" => $proveedor->PTEL2,
			"PTEL3" => $proveedor->PTEL3,
			"PATENCION" => $proveedor->PATENCION,
			"PACTIVO" => $proveedor->PACTIVO,
			"PFECHAINICIO" => $proveedor->PFECHAINICIO,
			"PPLAZO" => $proveedor->PPLAZO,
			"PDESC1" => $proveedor->PDESC1,
			"PDESC2" => $proveedor->PDESC2,
			"PDESC3" => $proveedor->PDESC3,
			"PNOMBRE" => $proveedor->PNOMBRE,
			"PRFC" => $proveedor->PRFC,
			"PFECHAULTREVICION" => $proveedor->PFECHAULTREVICION,
			"PEMAIL" => $proveedor->PEMAIL,
			"PTIEMPOENT" =>$proveedor->PTIEMPOENT,
			"PNOTAS" => $proveedor->PNOTAS,
			"UDDATE" => $date = date('Y/m/d H:i:s', time()),
			"PDETENERPAGO" => $proveedor->PDETENERPAGO,
			"PMOTIVONOPAGO" => $proveedor->PMOTIVONOPAGO,
			"PSALDO" => $proveedor->PSALDO,
			"PSURTE" => $proveedor-> PSURTE,
			"PFAXESTADISTICAS" => $proveedor-> PFAXESTADISTICAS,
			"PTIEMPOENTR" =>$proveedor->TIEMPOENTRR,
			//no se usan aún en la vista, es para que no aparezca null
			"USERID" => $proveedor->USERID,
		]
	);
	if ( $database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
		print_r(json_encode($response));
		die();
	} else {
		$database_super_soya->insert("fproveedores_ext", 
			[	
				"pclave" => $proveedor->PCLAVE,
				"vch_1" => $proveedor->VCH1,
				"vch_2" => $proveedor->VCH2,
				"vch_3" => $proveedor->VCH3,
				"vch_4" => $proveedor->VCH4,
				"vch_5" => $proveedor->VCH5,
				"sint_1" => $proveedor->SINT1,
				"sint_2" =>$proveedor->SINT2,
				"sint_3" =>$proveedor->SINT3,
				"sint_4" =>$proveedor->SINT4,
				"sint_5" =>$proveedor->SINT5,
				//no se usan aún en la vista, es para que no aparezca null
				"int_1" =>$proveedor->INT1,
				"int_2" =>$proveedor->INT2,
				"int_3" =>$proveedor->INT3,
				"int_4" =>$proveedor->INT4,
				"int_5" =>$proveedor->INT5,
				"num_1" =>$proveedor->NUM1,
				"num_2" =>$proveedor->NUM2,
				"num_3" =>$proveedor->NUM3,
				"date_1" =>$proveedor->DATE1,
				"date_2" =>$proveedor->DATE2,
				"date_3" =>$proveedor->DATE3,
				"dec_1" =>$proveedor->DEC1,
				"dec_2" =>$proveedor->DEC2,
				"dec_3" =>$proveedor->DEC3,
			]
		);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		} else {
			$database_super_soya->insert("fproveedores_ext2", 
				[	
					"pclave" => $proveedor->PCLAVE,
					"vch_2" => $proveedor->EMAIL_PAGO,
					//para que no aparezca null:
					"vch_1" => "",
					"vch_3" => "",
					"vch_4" => "",
					"vch_5" => ""
				]
			);
			if ( $database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
				print_r(json_encode($response));
				die();
			}else{
				$database_super_soya->insert(
					"Fproveedores_Costo_CLEVER",
					[
						"LOCAL" => $proveedor->LOCAL,
						"FORANEO" => $proveedor->FORANEO,
						"PCLAVE" => $proveedor->PCLAVE
					]
				);
				if ( $database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
					print_r(json_encode($response));
					die();
				}else{
					$lugares_que_distribuye = $proveedor ->PCLAVES;
					if($proveedor -> distribuidor == 1){
						foreach ($lugares_que_distribuye as $key => $value){
								$database_super_soya->insert("FProveedores_Tipo_Clever",
							[
								"PCLAVE" => $proveedor->PCLAVE,
								"PROVEEDOR" => $proveedor->proveedor,
								"DISTRIBUIDOR" => $proveedor->distribuidor,
								"PROVEEDOR_ID" => $value,
							]);
							if ( $database_super_soya->error()[1] > 0) {
								$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
								print_r(json_encode($response));
								die();
							}
						}
					}else {
						$database_super_soya->insert("FProveedores_Tipo_Clever",
						[
							"PCLAVE" => $proveedor->PCLAVE,
							"PROVEEDOR" => $proveedor->proveedor,
							"DISTRIBUIDOR" => $proveedor->distribuidor
						]);
						if ( $database_super_soya->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
							print_r(json_encode($response));
							die();
						}
					}
				}
			}
		}
	}
print_r(json_encode($response));
}, $entidad."_insert_proveedor");
	
// ================ UPDATE PROVEEDOR ================= 

$router->map( 'PUT', "$entidad/proveedor/", function(){
	global  $database_super_soya;
	$json 	= 	file_get_contents("php://input"); 
	$proveedor 	= 	json_decode($json);
	$tiendas = $proveedor->tiendas;
	$response = ["response"=>"success", "message"=>"éxito"];
	
	$database_super_soya->update("FProveedores", 
		[	
			"PRAZON" => $proveedor->PRAZON,
			"PDIR" => $proveedor->PDIR,
			"PFAX"=>$proveedor->PFAX,
			"PTEL1" => $proveedor->PTEL1,
			"PTEL2" => $proveedor->PTEL2,
			"PTEL3" => $proveedor->PTEL3,
			"PATENCION" => $proveedor->PATENCION,
			"PACTIVO" => $proveedor->PACTIVO,
			"PFECHAINICIO" => $proveedor->PFECHAINICIO,
			"PPLAZO" => $proveedor->PPLAZO,
			"PDESC1" => $proveedor->PDESC1,
			"PDESC2" => $proveedor->PDESC2,
			"PDESC3" => $proveedor->PDESC3,
			"PNOMBRE" => $proveedor->PNOMBRE,
			"PRFC" => $proveedor->PRFC,
			"PFECHAULTREVICION" => $proveedor->PFECHAULTREVICION,
			"PEMAIL" => $proveedor->PEMAIL,
			"PTIEMPOENT" =>$proveedor->PTIEMPOENT,
			"PNOTAS" => $proveedor->PNOTAS,
			"UDDATE" => $date = date('Y/m/d H:i:s', time()),
			"PDETENERPAGO" => $proveedor->PDETENERPAGO,
			"PMOTIVONOPAGO" => $proveedor->PMOTIVONOPAGO,
			"PSALDO" => $proveedor->PSALDO,
			"PSURTE" => $proveedor-> PSURTE,
			"PFAXESTADISTICAS" => $proveedor-> PFAXESTADISTICAS,
			"PTIEMPOENTR" =>$proveedor->TIEMPOENTRR,
			//no se usan aún en la vista, es para que no aparezca null
		],
		[
			"PCLAVE" => $proveedor->PCLAVE
		]
	);
	if ( $database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
		print_r(json_encode($response));
		die();
	} else {
		$database_super_soya->update("fproveedores_ext", 
			[	
				"vch_1" => $proveedor->VCH1,
				"vch_2" => $proveedor->VCH2,
				"vch_3" => $proveedor->VCH3,
				"vch_4" => $proveedor->VCH4,
				"vch_5" => $proveedor->VCH5,
				"sint_1" => $proveedor->SINT1,
				"sint_2" =>$proveedor->SINT2,
				"sint_3" =>$proveedor->SINT3,
				"sint_4" =>$proveedor->SINT4,
				"sint_5" =>$proveedor->SINT5,
			],
			[
				"pclave" => $proveedor->PCLAVE
			]
		);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		} else {
			$database_super_soya->update("fproveedores_ext2", 
				[	
					"vch_2" => $proveedor->EMAIL_PAGO,
					//para que no aparezca null:
				],
				[
					"PCLAVE" => $proveedor->PCLAVE
				]
			);
			if ( $database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
				print_r(json_encode($response));
				die();
			}else{
				if($proveedor->PCLAVE){
					$database_super_soya->update(
						"Fproveedores_Costo_CLEVER",
						[
							"LOCAL" => $proveedor->LOCAL,
							"FORANEO" => $proveedor->FORANEO,
						],
						[
							"PCLAVE" => $proveedor->PCLAVE
						]
					);
				}else{
					$database_super_soya->insert(
						"Fproveedores_Costo_CLEVER",
						[
							"LOCAL" => $proveedor->LOCAL,
							"FORANEO" => $proveedor->FORANEO,
							"PCLAVE" => $proveedor->PCLAVE
						]
					);
				}
				if ( $database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
					print_r(json_encode($response));
					die();
				} else {
					$lugares_que_distribuye = $proveedor ->PCLAVES;
					$database_super_soya->delete("FProveedores_Tipo_Clever", ["PCLAVE" => $proveedor->PCLAVE]);
					if($proveedor -> distribuidor == 1){
						foreach ($lugares_que_distribuye as $key => $value){
								$database_super_soya->insert("FProveedores_Tipo_Clever",
							[
								"PCLAVE" => $proveedor->PCLAVE,
								"PROVEEDOR" => $proveedor->proveedor,
								"DISTRIBUIDOR" => $proveedor->distribuidor,
								"PROVEEDOR_ID" => $value,
							]);
							if ( $database_super_soya->error()[1] > 0) {
								$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
								print_r(json_encode($response));
								die();
							}
						}
					} else{
						$database_super_soya->insert("FProveedores_Tipo_Clever",
						[
							"PCLAVE" => $proveedor->PCLAVE,
							"PROVEEDOR" => $proveedor->proveedor,
							"DISTRIBUIDOR" => $proveedor->distribuidor
						]);
						if ( $database_super_soya->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
							print_r(json_encode($response));
							die();
						}
					}
				}
			}
		}
	}
print_r(json_encode($response));
}, $entidad."_update_proveedor");


// ================ INSERTAR TIENDA ================= 

	$router->map( 'POST', "$entidad/tienda/", function(){
		global  $database_super_soya;
		$json 	= 	file_get_contents("php://input"); 
		$tienda 	= 	json_decode($json);

		$response = ["response"=>"success", "message"=>"éxito"];
		$clave1 = $database_super_soya->query("SELECT MAX(CAST(TCLAVE AS signed)) AS id_producto from FTiendas;")->fetchAll(PDO::FETCH_ASSOC)[0];
	    $clave2 = $database_super_soya->query("SELECT MAX(CAST(tclave AS signed)) AS id_producto from ftiendas_ext;")->fetchAll(PDO::FETCH_ASSOC)[0];
	    $clave1 = intval($clave1[id_producto]);
	    $clave2 = intval($clave2[id_producto]);
	    if($clave1 > $clave2)
	        $clave = $clave1;
	    else
	        $clave = $clave2;
	    $clave++;
		$database_super_soya->insert("FTiendas", 
			[	
				"TCLAVE" => $clave,
				"TRAZON" => $tienda->TRAZON,
				"TNOMBRE" => $tienda->TNOMBRE,
				"TRFC"=>$tienda->TRFC,
				"TNCRLINEA1" =>$tienda->TRAZON,
	            "TNCRLINEA2" =>$tienda->TLINEA2,
	            "TNCRLINEA3" =>$tienda->TLINEA3,
	            "TNCRLINEA4" =>$tienda->TLINEA4,
				"TDIR" => $tienda->TDIR,
				"TDIAS" => $tienda->TDIAS,
				"TCLIENTESMN" => $tienda->TCLIENTESMN,
				"TTELS" => $tienda->TTELS,
				"TFAX" => $tienda->TFAX,
				"TEMAIL" => $tienda->TEMAIL,
				"TGTE" => $tienda->TGTE,
				"TSUB" => $tienda->TSUB,
				"TPEDIDOCENTRALIZADO" => $tienda->TPEDIDOCENTRALIZADO,
				"TCONTROLPAGOSYBANCOS" => $tienda->TCONTROLPAGOSYBANCOS,
				"TTAMANOTIPO" => $tienda->TTAMANOTIPO,
				"TDPEDIDO" => $tienda->TDPEDIDO,
				"TFACTOR" => $tienda->TFACTOR,
				"ZPCLAVE" => $tienda->ZPCLAVE,
				"ZIEClave" => $tienda->ZIEClave,
				"TALMACEN" =>$tienda->TALMACEN,
				"UDDATE" => $date = date('Y/m/d H:i:s', time()),
				"TUltInvFisico" => $date = date('Y/m/d H:i:s', time()),
				"TDATOSARRENDADOR" => $tienda->TDATOSARRENDADOR,
				"TFRENTE" => $tienda->TFRENTE,
				"TPRODASURTIR" => $tienda->TPRODASURTIR,
				"TDIAS" => $tienda->TDIAS,
				//no se usan aún en la vista, es para que no aparezca null
				"USERID" => $tienda->USERID,
				"TINICIOCONTRATO" => $tienda->TINICIOCONTRATO,
				"TMODIFICACIONCONTRATO" => $tienda->TMODIFICACIONCONTRATO,
				"TFINCONTRATO" => $tienda->TFINCONTRATO,
				"TULTENVIODATOS" => $tienda->TULTENVIODATOS,
				"TMETROS2" => $tienda->TMETROS2,
				"TFONDO" => $tienda->TFONDO,
				"TRENTA" => $tienda->TRENTA,
				"TTAMANOTIPO" => $tienda->TTAMANOTIPO,
				"TPEDIDOFLETE" => $tienda->TPEDIDOFLETE,
				"TDIRECTORIO" => $tienda->TDIRECTORIO,
				"TNCRLINEA5" => $tienda->TNCRLINEA5,
				"TNCRLINEA4" => $tienda->TNCRLINEA4,
				"TNCRLINEA3" => $tienda->TNCRLINEA3,
				"TNCRLINEA2" => $tienda->TNCRLINEA2,
				"TNCRLINEA1" => $tienda->TNCRLINEA1,
				"TPUBLISHER" => $tienda->TPUBLISHER,
				"TEtiqLinea" => $tienda->TEtiqLinea,
				"TEtiqLineaGR" => $tienda->TEtiqLineaGR,
				"TNCRVendFlag" => $tienda->TNCRVendFlag,
				"TNCRMaqFlag1" => $tienda->TNCRMaqFlag1,
				"TNCRMaqFlag2" => $tienda->TNCRMaqFlag2,
				"TNCRMaqFlag3" => $tienda->TNCRMaqFlag3,
				"TFMAX" => $tienda->TFMAX,
				"TFMIN" => $tienda->TFMIN,

			]
		);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		} else {
			$database_super_soya->insert("ftiendas_ext", 
				[	
					"tclave" => $clave,
					"date_1" =>"",//Penúltimo
					"sint_4" =>$tienda->SINT4,
					"vch_1" => $tienda->VCH1,
					"vch_2" => $tienda->VCH2,
					"int_1" =>$tienda->INT1,
					//no se usan aún en la vista, es para que no aparezca null
					"sint_1" => $tienda->SINT1,
					"sint_2" =>$tienda->SINT2,
					"sint_3" =>$tienda->SINT3,
					"sint_5" =>$tienda->SINT5,
					"int_2" =>$tienda->INT2,
					"int_3" =>$tienda->INT3,
					"int_4" =>$tienda->INT4,
					"int_5" =>$tienda->INT5,
					"vch_3" => $tienda->VCH3,
					"vch_4" => $tienda->VCH4,
					"vch_5" => $tienda->VCH5,
					"num_1" =>$tienda->NUM1,
					"num_2" =>$tienda->NUM2,
					"num_3" =>$tienda->NUM3,
					"date_2" =>$tienda->DATE2,
					"date_3" =>$tienda->DATE3,
					"dec_1" =>$tienda->DEC1,
					"dec_2" =>$tienda->DEC2,
					"dec_3" =>$tienda->DEC3
				]
			);
			if ( $database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"ftiendas_ext: ".$database_super_soya->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
	print_r(json_encode($response));
	}, $entidad."_insert_tienda");

// ================ GET ALL TIENDAS ================= 
	$router->map( 'GET', "$entidad/tiendas/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FTiendas", ["TCLAVE", "TNOMBRE", "TEMAIL", "TGTE", "TRFC", "TSUB", "TTELS"]
		)];

		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
		foreach($response['data'] as $key => $value){
			$response['data'][$key]["TNOMBRE_TCLAVE"]=['TNOMBRE'=>$value["TNOMBRE"],'TCLAVE'=>$value["TCLAVE"]]; 
			$horas = array_merge($horas, $horas_stand_by);
		}

		foreach($response['data'] as $key => $tienda)
		{
			$fecha_ultimo_ticket = $database_super_soya->max("pv_movimientos_enc", "atmfecha", 
													[
														"tclave" => $tienda["TCLAVE"]
													]
												);
			$fi = explode(" ", $fecha_ultimo_ticket)[0]." 00:00:00";
			$ff = explode(" ", $fecha_ultimo_ticket)[0]." 23:59:59";

			$cantidad_tickets = $database_super_soya->count("pv_movimientos_enc",
													[
														"tclave" => $tienda["TCLAVE"],
														"atmfecha[<>]" => [$fi, $ff]
													]
												);

			$cantidad_articulos = $database_super_soya->sum("pv_movimientos_det", "atmcant",
													[
														"tclave" => $tienda["TCLAVE"],
														"atmfecha[<>]" => [$fi, $ff]
													]
												);
			$response['data'][$key]["NO_ARTICULOS"] = intval($cantidad_articulos);
			$response['data'][$key]["NO_TICKETS"] = $cantidad_tickets;
			$response['data'][$key]["FECHA_ULTIMA_VENTA"] = $fecha_ultimo_ticket;
			$response['data'][$key]["FI"] = $fi;
			$response['data'][$key]["FF"] = $ff;
		} 
	print_r(json_encode($response));
	}, $entidad."get_tiendas");

// ================ GET ALL TIENDAS ================= 
	$router->map( 'GET', "$entidad/tiendas-check/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FTiendas", ["TCLAVE", "TNOMBRE", "TEMAIL", "TGTE", "TRFC"])];
		//var_dump($response);
		foreach ($response["data"] as $key => $value) {
			$check = $database_super_soya->get("FTiendas_Ubicacion_CLEVER", "*", ["TCLAVE" => $value["TCLAVE"],"PCLAVE" => $_REQUEST["pclave"]]);
			//var_dump($database_super_soya-> last());
			if ($check["ID"]){
			$response["data"][$key]["UBICACION"] = intval($check["UBICACION"]);
			//var_dump($check["UBICACION"]);
			$response["data"][$key]["ID"] = $check["ID"];
			}else{
				//var_dump("aaaaaaaaaaaa");
				$response["data"][$key]["UBICACION"] = 0;
			}
		}
		//var_dump($response);
	print_r(json_encode($response));
	}, $entidad."get_tiendas_check");

// ================ GET ALL TIENDAS (ALMACENES) ================= 
	
	$router->map( 'GET', "$entidad/almacenes/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FTiendas", ["TCLAVE", "TNOMBRE"], ["TCLAVE[>=]" => 1000])];

		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
	print_r(json_encode($response));
	}, $entidad."get_almacenes");

// ================ GET ALL PROVEEDORES ================= 
	$router->map( 'GET', "$entidad/proveedores2/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FProveedores", ["PCLAVE", "PNOMBRE", "PRAZON","PEMAIL", "PDIR", "PRFC", "PACTIVO"])];
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
	print_r(json_encode($response));
	}, $entidad."get_proveedores2");

// ================ GET ALL PRODUCTOS FILTRADO ================= 
$router->map( 'GET', "$entidad/productos/", function(){
		global  $database_super_soya;
		$status=$_REQUEST["status"];
		if($_REQUEST["status"] == "activos") {
		$productos = $database_super_soya->select("FArticulos",["[><]FProveedores"=>["PCLAVE"=> "PCLAVE"],"[><]FGrupos"=>["GCLAVE"=> "GCLAVE"]], ["ICLAVE","IDESC","PNOMBRE","GDESC","IACTIVO","FArticulos.PCLAVE", "FArticulos.IVENTA", "ICOSTO", "IUNIDAD"], ["FArticulos.IACTIVO" => "1"], ["ORDER" => "ICLAVE",]);
		}if($_REQUEST["status"] == "archivados") {
		$productos = $database_super_soya->select("FArticulos",["[><]FProveedores"=>["PCLAVE"=> "PCLAVE"],"[><]FGrupos"=>["GCLAVE"=> "GCLAVE"]], ["ICLAVE","IDESC","PNOMBRE","GDESC","IACTIVO","FArticulos.PCLAVE", "FArticulos.IVENTA", "ICOSTO", "IUNIDAD"], ["FArticulos.IACTIVO" => "0"], ["ORDER" => "ICLAVE",]);
		} 
		if($_REQUEST["status"] == "todos") {
		$productos = $database_super_soya->select("FArticulos",["[><]FProveedores"=>["PCLAVE"=> "PCLAVE"],"[><]FGrupos"=>["GCLAVE"=> "GCLAVE"]], ["ICLAVE","IDESC","PNOMBRE","GDESC","IACTIVO","FArticulos.PCLAVE", "FArticulos.IVENTA", "ICOSTO", "IUNIDAD"], ["ORDER" => "ICLAVE",]);
		} 
		foreach ($productos as $key => $producto){			
			$producto["ICLAVE"]=$producto["ICLAVE"];
			$producto["IDESC"]=['IDESC' => $producto["IDESC"],'ICLAVE' => $producto["ICLAVE"]];
			$producto["PNOMBRE"]=['PNOMBRE' => $producto["PNOMBRE"],'PCLAVE' => $producto["PCLAVE"]];
			$producto["GDESC"]=$producto["GDESC"];
			$producto["ICOSTO"]=$producto["ICOSTO"];
			$producto["IVENTA"]=$producto["IVENTA"];
			$producto["IUNIDAD"]=$producto["IUNIDAD"];
			$productos[$key]= $producto;
		}
		$response["data"] = $productos;
		print_r(json_encode($response));
	}, $entidad."get_productos");

// ================ GET ALL GRUPOS ================= 
	$router->map( 'GET', "$entidad/grupos/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FGrupos", ["GCLAVE", "GDESC"])];
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
	print_r(json_encode($response));
	}, $entidad."get_grupos");

// ================ GET ALL LINEAS ================= 
	$router->map( 'GET', "$entidad/lineas/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", 
		"data" => $database_super_soya->select("FLineas", ["LCLAVE", "LDESC"], ["GCLAVE" => $_REQUEST["id"]])];
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
	print_r(json_encode($response));
	}, $entidad."get_lineas");

// ================ UPDATE PRODUCTO =================
    $router->map( 'PUT', "$entidad/producto/", function(){
        global  $database_super_soya;

		$json 	= 	file_get_contents("php://input"); 
		$producto	= 	json_decode($json);

		$response = ["response"=>"success", "message"=>"éxito"];
		
        $database_super_soya->update("FArticulos", 
			[
				"ICODIGOBARRAS"=> $producto->ICODIGOBARRAS,
				"ICB"=> $producto->ICB,
				"IDESC"=>  $producto->IDESC,
				"INOMREGIST"=>  $producto->INOMREGIST,
				"ICLAVEPROV"=>  $producto->ICLAVEPROV,
				"IINFO"=> $producto->IINFO,
				"IUNIDAD"=> $producto->IUNIDAD,
				"IV_CLAVE"=> $producto->IV_CLAVE,
				"IE_CLAVE"=> $producto->IE_CLAVE,
				"GCLAVE"=> $producto->GCLAVE,
				"LCLAVE"=> $producto->LCLAVE,
				"PCLAVE"=> $producto->PCLAVE,
				"IDESCVENTA"=> $producto->IDESCVENTA,
				"ICOSTO"=> $producto->ICOSTO,
				"ICOSTONETO"=> $producto->ICOSTONETO,
				"IVENTA"=> $producto->IVENTA,
				"IVENTANETO"=> $producto->IVENTANETO,
				"ICOSTOANT" => $producto->ICOSTOANT,
				"IVENTAANT" => $producto->IVENTAANT,
				"IACTIVO" => $producto->IACTIVO,
				"INOSURTESMN" => $producto->INOSURTESMN,
				"ITRASBARRA" => $producto->ITRASBARRA,
				"IBARRA" => $producto->IBARRA,
				"IPEDMANUAL" => $producto->IPEDMANUAL,
				"ITECLA" => $producto->ITECLA,
				"IEMPAQUE" => $producto->IEMPAQUE,
				"IMAX" => $producto->IMAX,
				"IMIN" => $producto->IMIN,
				"ITIPOTIENDA" => $producto->ITIPOTIENDA,
				//"ICLAVEMADRE" => "",
				//"IFECHAINICIO" => "",
				//"IDESCCOMPRA" => "",
				//"INOTAS"  => "",
				//"IOFERTAACTIVA" => "",
				//"IPESPECIALESACTIVA" => "",
				//"IEXISTSMN" => "",
				//"IMONEDASMN" => "",
				//"IFLAGIMPORTASMN" => "",
				//"IVENTAFLAG" => "",
				//"IDESGLOSE" => "",
				//"IFLAGFLETE" => "",
				//"icosto_b" => "",
				//"iventa_b" => "",
				"IVENTAS" => $producto->IVENTAS,
				"UDDATE" => $date = date('Y/m/d H:i:s', time()),
				"IFECHAULTCAMBIO" => $date = date('Y/m/d', time()),
				"IMODIFICADO" => "1",
				"USERID" => "1",
			],
			["ICLAVE" => $producto->ICLAVE]
		);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		} else {
			$database_super_soya->update("farticulos_ext", 
				[	
					//"vch_1" => "",
					//"vch_2" => "",
					"vch_3" => $producto->vch_3,
					"vch_4" => $producto->vch_4,
					//"vch_5" => "",
					//"sint_1" => "",
					//"sint_2" => "",
					////"sint_3" => "",
					//"sint_4" => "",
					//"sint_5" => "",
					//"int_1" => "",
					//"int_2" => "",
					//"int_3" => "",
					//"int_4" => "",
					//"int_5" => "",
					//"num_1" => "",
					//"num_2" => "",
					//"num_3" => "",
					"date_1" =>$producto->date_1,
					"date_2" =>$producto->date_2,
					//"date_3" => "",
					//"dec_1" => "",
					//"dec_2" => "",
					//"dec_3" => "",
				],
				["iclave" => $producto->ICLAVE]
			);
			if ( $database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
        print_r(json_encode($response));
    }, $entidad."update_producto");


// ================ CREATE PRODUCTO =================
    $router->map( 'POST', "$entidad/producto/", function(){
        global  $database_super_soya, $USUARIO;

		$json 	= 	file_get_contents("php://input"); 
		$producto	= 	json_decode($json);

		$response = ["response"=>"success", "message"=>"éxito"];
		$clave = $database_super_soya->max('FArticulos', 'ICLAVE');
		$clave++;
        $database_super_soya->insert("FArticulos", 
			[
				"ICLAVE" => $clave,
				"ICODIGOBARRAS"=> $producto->ICODIGOBARRAS,
				"ICB"=> $producto->ICB,
				"IDESC"=>  $producto->IDESC,
				"INOMREGIST"=>  $producto->INOMREGIST,
				"ICLAVEPROV"=>  $producto->ICLAVEPROV,
				"IINFO"=> $producto->IINFO,
				"IUNIDAD"=> $producto->IUNIDAD,
				"IV_CLAVE"=> $producto->IV_CLAVE,
				"IE_CLAVE"=> $producto->IE_CLAVE,
				"GCLAVE"=> $producto->GCLAVE,
				"LCLAVE"=> $producto->LCLAVE,
				"PCLAVE"=> $producto->PCLAVE,
				"IDESCVENTA"=> $producto->IDESCVENTA,
				"ICOSTO"=> $producto->ICOSTO,
				"ICOSTONETO"=> $producto->ICOSTONETO,
				"IVENTA"=> $producto->IVENTA,
				"IVENTANETO"=> $producto->IVENTANETO,
				"ICOSTOANT" => "",
				"IVENTAANT" => "",
				"IACTIVO" => $producto->IACTIVO,
				"INOSURTESMN" => $producto->INOSURTESMN,
				"ITRASBARRA" => $producto->ITRASBARRA,
				"IBARRA" => $producto->IBARRA,
				"IPEDMANUAL" => $producto->IPEDMANUAL,
				"ITECLA" => $producto->ITECLA,
				"IEMPAQUE" => $producto->IEMPAQUE,
				"IMAX" => $producto->IMAX,
				"IMIN" => $producto->IMIN,
				"ITIPOTIENDA" => $producto->ITIPOTIENDA,
				"IFECHAULTCAMBIO" => $date = date('Y/m/d', time()),
				"IMODIFICADO" => 0,
				//
				"ICLAVEMADRE" => "",
				"IFECHAINICIO" => "",
				"IDESCCOMPRA" => "",
				"INOTAS"  => "",
				"IOFERTAACTIVA" => "",
				"IPESPECIALESACTIVA" => "",
				"IEXISTSMN" => "",
				"IMONEDASMN" => "",
				"IFLAGIMPORTASMN" => "",
				"IVENTAFLAG" => "",
				"IDESGLOSE" => "",
				"IFLAGFLETE" => "",
				"icosto_b" => "",
				"iventa_b" => "",
				"IVENTAS" => $producto->IVENTAS,
				"UDDATE" =>$date = date('Y/m/d H:i:s', time()),
				"USERID" => $USUARIO
			]
		);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		} else {
			$database_super_soya->insert("farticulos_ext", 
				[	
					"iclave" => $clave,
					"vch_1" => "",
					"vch_2" => "",
					"vch_3" => $producto->vch_3,
					"vch_4" => $producto->vch_4,
					"vch_5" => "",
					"sint_1" => "",
					"sint_2" => "",
					"sint_3" => "",
					"sint_4" => "",
					"sint_5" => "",
					"int_1" => "",
					"int_2" => "",
					"int_3" => "",
					"int_4" => "",
					"int_5" => "",
					"num_1" => "",
					"num_2" => "",
					"num_3" => "",
					"date_1" =>$producto->date_1,
					"date_2" =>$producto->date_2,
					"date_3" => "",
					"dec_1" => "",
					"dec_2" => "",
					"dec_3" => "",
				]
			);
			if ( $database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"farticulos_ext".$database_super_soya->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
        print_r(json_encode($response));
    }, $entidad."create_producto");

// ================ GET INFO PARA CONTROLES =================
$router->map( 'GET', "$entidad/info/controles/", function(){
	global  $database_super_soya;
	$controles = $database_super_soya->select("FArTi",["[><]FTiendas"=>["TCLAVE"=>"TCLAVE"]],
	["TNOMBRE", "ATMIN", "ATMAX", "FArTi.TCLAVE", "ATCENEFA", "FTiendas.TCLAVE"],
	["ICLAVE" => $_REQUEST["ICLAVE"], "ORDER"=>"TNOMBRE"]);
	$response["last"]= $database_super_soya->last();
	foreach ($controles as $key => $control){
		$valor = $control["ATCENEFA"];
		$control["TNOMBRE"]=$control["TNOMBRE"];
		$control["ATMIN"]=$control["ATMIN"];
		$control["ATMAX"]=$control["ATMAX"];
		$control["ATCENEFA"]=['ATCENEFA' => ($valor > 0 ) ? true : false , 'TCLAVE' => $control["TCLAVE"]];
		//$control["ATCENEFA"]=$control["ATCENEFA"];
		$control["TCLAVE"]=$control["TCLAVE"];
		$controles[$key]= $control;
	}
	$response["data"] = $controles;
	print_r(json_encode($response));
}, $entidad."get_info_controles");

// ================ GET INFO PARA CONTROL (UNO SOLO) =================
$router->map( 'GET', "$entidad/info/controles/unico/", function(){
	global  $database_super_soya;
	$controles = $database_super_soya->select("FArTi",["[><]FTiendas"=>["TCLAVE"=>"TCLAVE"]],
	["TNOMBRE", "ATMIN", "ATMAX", "FArTi.TCLAVE", "ATCENEFA"],
	["ICLAVE" => $_REQUEST["ICLAVE"], "FArTi.TCLAVE" => $_REQUEST["TCLAVE"]] );
	$response["last"]= $database_super_soya->last();
	foreach ($controles as $key => $control){
		$valor = $control["ATCENEFA"];
		$control["TNOMBRE"]=$control["TNOMBRE"];
		$control["ATMIN"]=$control["ATMIN"];
		$control["ATMAX"]=$control["ATMAX"];
		$control["ATCENEFA"]=($valor > 0 ) ? true : false;
		//$control["ATCENEFA"]=$control["ATCENEFA"];
		$control["TCLAVE"]=$control["TCLAVE"];
		$controles[$key]= $control;
	}
	$response["data"] = $controles;
	print_r(json_encode($response));
}, $entidad."get_info_controles_uno_solo");

// ================ UPDATE CONTROLES (bloqueo) UN ARTICULO (a la vez) =================
$router->map( 'PUT', "$entidad/bloqueo_articulo/", function(){
	global  $database_super_soya;
	$iclave = $_REQUEST["ICLAVE"];
	$tclave = $_REQUEST["TCLAVE"];

	$actual = $database_super_soya->select("FArTi", "ATCENEFA", ["ICLAVE" => $iclave, "TCLAVE" => $tclave]);
	if($actual[0] == '0') $actual1 = '1';
	else if($actual[0] == '1') $actual1 = '0';
	
	$response = $database_super_soya->update("FArTi", 
	["ATCENEFA" => $actual1],
	["ICLAVE" => $iclave,"TCLAVE" => $tclave]);

	$response = ["response" => "success", "message" => "Datos Actualizados"];
	$response["datav"]=$actual[0];
	$response["datan"]=$actual1;
	$response["last"]= $database_super_soya->last();
	print_r(json_encode($response));
}, $entidad."update_bloqueo_articulo");

// ================ GET INFO PARA PRECIOS =================
$router->map( 'GET', "$entidad/info/precios/", function(){
	global  $database_super_soya;
	$precios = $database_super_soya->select("FArTi",
	["[><]FTiendas"=>["TCLAVE"=>"TCLAVE"]],
	["TNOMBRE", "ATVENTAREG", "ATVENTAREG1", "ATCOSTO", "FTiendas.TCLAVE"],
	["FArTi.ICLAVE" => $_REQUEST["ICLAVE"]]);
	foreach ($precios as $key => $prec){
		$venta = $prec["ATVENTAREG"];
		$costo = $prec["ATCOSTO"];
		$prec["TNOMBRE"]=$prec["TNOMBRE"];
		$prec["ATVENTAREG"]=$prec["ATVENTAREG"];
		$prec["ATVENTAREG1"]=$prec["ATVENTAREG1"];
		$prec["ATCOSTO"]=$prec["ATCOSTO"];
		$margen = number_format(floatval(($venta-$costo)/$venta*100), 2, '.',' ');
		$prec["MARGEN"]=strval($margen)."%";
		$prec["TCLAVE"]=$prec["TCLAVE"];
		$precios[$key]= $prec;
	}
	$response["last"]= $database_super_soya->last();
	$response["data"] = $precios;
	print_r(json_encode($response));
}, $entidad."get_info_precios");

// ================ GET INFO PARA PRECIOS (UNO SOLO) =================
$router->map( 'GET', "$entidad/info/precios/unico/", function(){
	global  $database_super_soya;
	$precios = $database_super_soya->select("FArTi",
	["[><]FTiendas"=>["TCLAVE"=>"TCLAVE"]],
	["TNOMBRE", "ATVENTAREG", "ATVENTAREG1", "ATCOSTO", "FTiendas.TCLAVE"],
	["FArTi.ICLAVE" => $_REQUEST["ICLAVE"], "FArTi.TCLAVE" => $_REQUEST["TCLAVE"]] );
	$response["last"]= $database_super_soya->last();
	$response["data"] = $precios;
	print_r(json_encode($response));
}, $entidad."get_info_precios_uno_solo");

// ================ UPDATE CONTROLES (supersoya-controles) UN ARTICULO =================
    $router->map( 'PUT', "$entidad/controles_articulo/", function(){
        global  $database_super_soya;

        $data = json_decode(file_get_contents("php://input"), true);
        $response = $database_super_soya->update("FArTi", 
        [
        	"ATMAX" => $data["ATMAX"],
            "ATMIN" => $data["ATMIN"],
			"ATCENEFA" => $data["ATCENEFA"]
        ],
        ["ICLAVE" => $data["ICLAVE"],"TCLAVE" => $data["TCLAVE"]]);
		$response = ["response" => "success", "message" => "Datos Obtenidos"];
        $response["last"]= $database_super_soya->last();
        print_r(json_encode($response));
    }, $entidad."update_controles_articulo");

// ================ UPDATE PRECIOS (supersoya-precio) UN ARTICULO UNA SUCURSAL =================
    $router->map( 'PUT', "$entidad/precios_articulo/", function(){
        global  $database_super_soya;

        $data = json_decode(file_get_contents("php://input"), true);
        $response = $database_super_soya->update("FArTi", 
        [
            "ATVENTAREG" => $data["ATVENTAREG"],
            "ATCOSTO" => $data["ATCOSTO"],
        ],
        ["ICLAVE" => $data["ICLAVE"],"TCLAVE" => $data["TCLAVE"]]);
        $response = ["response" => "success", "message" => "Datos Actualizados"];
        $response["last"]= $database_super_soya->last();
        print_r(json_encode($response));
    }, $entidad."update_precios_articulo");

// ================ UPDATE PRECIOS (supersoya-precio) UN ARTICULO TODAS LAS SUCURSALES =================
    $router->map( 'PUT', "$entidad/precios_articulo/todas/", function(){
        global  $database_super_soya;

        $data = json_decode(file_get_contents("php://input"), true);
        $response = $database_super_soya->update("FArTi", 
        [
            "ATVENTAREG" => $data["ATVENTAREG"],
            "ATCOSTO" => $data["ATCOSTO"]
        ],
        ["ICLAVE" => $data["ICLAVE"]]);
        
        //$response["last"][1]= $database_super_soya->last();

		$response = $database_super_soya->update("FArticulos", 
        [
            "ICOSTO" => $data["ATCOSTO"],
            "IVENTA" => $data["ATVENTAREG"]
        ],
        ["ICLAVE" => $data["ICLAVE"]]);
		//$response["last"][2]= $database_super_soya->last();
		$response = ["response" => "success", "message" => "Datos Actualizados"];
        print_r(json_encode($response));
    }, $entidad."update_precios_articulo_todas_sucursales");

// ================ GET FMovArTi by TCLAVE =================
    $router->map( 'GET', "$entidad/movimientos/", function(){
        global  $database_super_soya;
        $response = $database_super_soya->select("FMovArTi","*", ["TCLAVE" => $_REQUEST["TCLAVE"]]);
        $response["last"]= $database_super_soya->last();
        print_r(json_encode($response));
    }, $entidad."get_movimientos");

// ================ GET KARDEX INFORMACION =================
	$router->map( 'GET', "$entidad/kardex/", function(){
		global  $database_super_soya;
		$productos = $database_super_soya->select("View_FMovArTi", ["ACUMULADO","ATMSEQ", "ATMFECHA", "ATMCANT","ATMDESC", "ATMCOSTO","ATMVENTA","ATMDOC","ATMREF"], ["ICLAVE" => $_REQUEST["ICLAVE"]],["ORDER" =>"ATMFECHA",]);
		foreach ($productos as $key => $producto){			
		$producto["ACUMULADO"]=$producto["ACUMULADO"];
		$producto["ATMSEQ"]=$producto["ATMSEQ"];
		$producto["ATMFECHA"]=$producto["ATMFECHA"];
		$producto["ATMCANT"]=abs($producto["ATMCANT"]);
		$producto["ATMDESC"]=$producto["ATMDESC"];
		$producto["ATMREF"]=$producto["ATMREF"];

		//Quitar "-" a costo
		if (substr($producto["ATMCOSTO"],0,1)=="-"){
			$producto["ATMCOSTO"]= substr($producto["ATMCOSTO"],1);
		}else{
			$producto["ATMCOSTO"]=$producto["ATMCOSTO"];
		}
		//Quitar "-" a precio venta
		if (substr($producto["ATMVENTA"],0,1)=="-"){
			$producto["ATMVENTA"]= substr($producto["ATMVENTA"],1);
		}else{
			$producto["ATMVENTA"]=$producto["ATMVENTA"];
		}
		$producto["ATMDOC"]=$producto["ATMDOC"];
		$productos[$key]= $producto;
		}
		$response["data"] = $productos;
		print_r(json_encode($response));
	}, $entidad."get_kardex");  

// ================ GET TIENDAS SEGUN PRODUCTO PARA KARDEX =================
	$router->map( 'GET', "$entidad/tiendas/kardex/", function(){
		global  $database_super_soya;
		$id = $_REQUEST["id"];
		$data = $database_super_soya->query("SELECT DISTINCT(`FMovArTi`.`TCLAVE`), `TNOMBRE` FROM `FMovArTi` INNER JOIN `FTiendas` ON `FMovArTi`.`TCLAVE` = `FTiendas`.`TCLAVE` WHERE `FMovArTi`.`ICLAVE` = :clave ORDER BY `TNOMBRE`", 
		[
			":clave" => $id
		])->fetchAll(PDO::FETCH_ASSOC);
		$response = ["response"=>"ok", "data"=>$data];
		print_r(json_encode($response));
	}, $entidad."get_tiendas_kardex");  

// ================ GET KARDEX FILTER BY FECHA OR TIPO MOVIMIENTO ================= 

	$router->map( 'GET', "$entidad/kardex/filtros/", function(){
		global $database_super_soya;
		
		$fecha_inicial = $_REQUEST["fecha_inicial"];
		$fecha_final = $_REQUEST["fecha_final"];
		$tipo_mov = $_REQUEST["tipo_mov"];
		$sucursal = $_REQUEST["sucursal"];

		$where = ["ICLAVE" => $_REQUEST["ICLAVE"]];

		if($fecha_final != "" && $fecha_final != "") {
			$where_fecha = ["ATMFECHA[<>]" => [$fecha_inicial, $fecha_final]];
			$where = array_merge($where, $where_fecha);
		}
		if($tipo_mov != "") {
			$where_tipo_mov = ["ATMDESC" => $tipo_mov];
			$where = array_merge($where, $where_tipo_mov);
		}

		if($sucursal != "") {
			$where_sucursal = ["TCLAVE" => $sucursal];
			$where = array_merge($where, $where_sucursal);
		}

		$productos = $database_super_soya->select("View_FMovArTi", ["ACUMULADO","ATMSEQ", "ATMFECHA", "ATMCANT","ATMDESC", "ATMCOSTO","ATMVENTA","ATMDOC","ATMREF"], $where,["ORDER" =>"ATMFECHA",]);
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($where));
			die();  
		}
		foreach ($productos as $key => $producto){			
		$producto["ACUMULADO"]=$producto["ACUMULADO"];
		$producto["ATMSEQ"]=$producto["ATMSEQ"];
		$producto["ATMFECHA"]=$producto["ATMFECHA"];
		$producto["ATMCANT"]=abs($producto["ATMCANT"]);
		$producto["ATMDESC"]=$producto["ATMDESC"];
		//Quitar "-" a costo
		if (substr($producto["ATMCOSTO"],0,1)=="-"){
			$producto["ATMCOSTO"]= substr($producto["ATMCOSTO"],1);
		}else{
			$producto["ATMCOSTO"]=$producto["ATMCOSTO"];
		}
		//Quitar "-" a precio venta
		if (substr($producto["ATMVENTA"],0,1)=="-"){
			$producto["ATMVENTA"]= substr($producto["ATMVENTA"],1);
		}else{
			$producto["ATMVENTA"]=$producto["ATMVENTA"];
		}
		$producto["ATMDOC"]=$producto["ATMDOC"];
		$productos[$key]= $producto;
		}
		$response["data"] = $productos;
		print_r(json_encode($response));
	}, $entidad."get_kardex_filtros");

// =============== UPLOAD EXCEL SUPERSOYA PRODUCTO  ==================

$router->map( 'POST', "$entidad/upload/bulk/productos/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	//Por el momento se usa esta ruta en el servidor
	$output_dir = $global_repopath . '/bulk_insert/inventario/productos';;
	//print_r(scandir($output_dir));
	//print($output_dir);
	//print($_FILES["myFile"]);
	//var_dump($_FILES["myFile"]["name"]);
	if(isset($_FILES["myFile"]))
	{
		$ret = array();
		
		$response = array();
		
		$error = $_FILES["myFile"]["error"];
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
            $time = time();
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			//Al nombre se le concatena el valor de la variable time para no tener archivos con nombres duplicados
			  $fileName = $TOKEN.$time.".".$ext;
			  $fileExists = $output_dir."/".$fileName;
			  //var_dump($fileName);
			  //var_dump($fileExists);

			  if(file_exists($fileExists)){
				  $response["response"] = "error";
				  $response["message"] = "Hay un archivo en proceso";
				  echo json_encode($response);
				  die();
			  }
			 $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"],$output_dir."/".$fileName);
			 if ($moved) {
				 $response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				  echo json_encode($response);
			 }
			else{
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				  echo json_encode($response);
			}
		}
		else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			  echo json_encode($response);
			die();
		
		}
	   
	 }
	 
}, $entidad."_upload__bulk_productos");

// ================ CARGA MASIVA DE PRODUCTOS DESDE EXCEL CON OPCIONES DE CARGA ================= 

$router->map( 'POST', "$entidad/bulk_productos/", function(){

	global $global_repopath, $database_super_soya;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $sku_generados_autom, $valueF, $spreadsheet, $celdasColumnas;
	$response = [];
	$json = file_get_contents("php://input"); 
	$producto =	json_decode($json);

	$inputFileType = 'Xlsx';
	//Por el momento se usa esta ruta en el servidor
	$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/'.$producto->FILE;
	
	//Verifica que el archivo exista
	if ( ! file_exists($inputFileName) ) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}

	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);
	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);
	for ($i=0; $i < count($sheet_data); $i++) { 
		$sheet_data[$i] = array_map('trim', $sheet_data[$i]);
		//var_dump($sheet_data[$i]);
	}
	$columnas = $sheet_data[0];

	$i_columnas = [];
	$columnas_requeridas = ["CODIGO_BARRAS","NOMBRE","UNIDAD_PRODUCTO","PRECIO_COSTO","PRECIO_VENTA","INFORMACION_PRODUCTO","NOMBRE_CORTO","IVA","IEPS"];
	$columnas_opcionales = ["GRUPO","LINEA","ICLAVEMADRE","CLAVE_PROVISIONAL","IACTIVO","DESCUENTO_VENTA","IFECHAINICIO","IFECHAULTCAMBIO","IMODIFICADO","IDESCCOMPRA","MAXIMO","MINIMO","INOTAS","EMPAQUE","IOFERTAACTIVA","IPESPECIALESACTIVA","IEXISTSMN","IMONEDASMN","IFLAGIMPORTASMN","IVENTAFLAG","PRODUCTO_BARRA","SURTE_SMN","TRASPASO_BARRA","TIPO_TIENDA","IDESGLOSE","IFLAGFLETE","USERID","ITECLA","IPEDMANUAL","VENTA_SOCIOS","COSTO_ANTERIOR","VENTA_ANTERIOR","PRECIO_VENTA_NETO","COSTO_NETO","PRECIO_COSTO_B","VENTAS_PRECIO","CB_ALTERNO"];
	$columnas_adicionales = [];
	$columnas_faltantes = [];

	// Validar que existen todas las columnas requeridas
	for ($i=0; $i < count($columnas_requeridas); $i++) { 
		if ( ! in_array($columnas_requeridas[$i], $columnas) ) {
			array_push($columnas_faltantes, $columnas_requeridas[$i]);
		}
	}
	if(count($columnas_faltantes) > 0) {
		$response["response"] = "error";
		$response["message"] = "El archivo debe contener la(s) columna(s) " . implode(",",$columnas_faltantes);
		print_r(json_encode($response));
		unlink($inputFileName);
		die();
	}
	for ($i=0; $i < count($columnas) ; $i++) { 
		$columnas[$i] = trim($columnas[$i]);
		$i_columnas[$columnas[$i]] = $i; // Mapear columnas a indices
		if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas) && $columnas[$i] != "") {
			array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		}
	}
	//Mapeo celdas uso en formulas excel
	$celdasColumnas = [];
	$l = 'A';
	for($i = 0; $i < count($i_columnas); $i++){
		$celdasColumnas[$sheet_data[0][$i]] = $l;
		$l++;
	}
	$registros_insertados = 0;
	$registros_actualizados = 0;
	$sku_generados_autom = [];
	$lineas_de_error = [];
	$sku_cantidad = 0 ;
	$sku_duplicados = [];
	$sku = [];
	// Crea un rollback, en caso de algun error no inserta o actualiza los datos
	$database_super_soya->action(function($database_super_soya) {
		// se acceden a las variables del scope

		global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $tipo_de_costo, $costo, $valueF, $spreadsheet, $celdasColumnas;
		for ($i=1; $i < count($sheet_data); $i++) {
			$clave = $database_super_soya->query("SELECT MAX(ICLAVE+1) FROM FArticulos;")->fetchAll(PDO::FETCH_ASSOC)[0]["MAX(ICLAVE+1)"];
			//var_dump($sheet_data[$i][5]);
			//var_dump($i_columnas);
			if ( is_null($sheet_data[$i][0]) ) {
				break;
			}
			$producto_id = $database_super_soya->get("FArticulos", "ICLAVE",["ICODIGOBARRAS"=>trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]])]);
			//if( trim($sheet_data[$i][$i_columnas["ICODIGOBARRAS"]]) == "")

			//Calculo de valores de formulas de excel
			//Columnas requeridas
			$cCosto = $celdasColumnas["PRECIO_COSTO"].($i+1);
			$costo = $spreadsheet->getActiveSheet()->getCell($cCosto)->getCalculatedValue();
			$cVenta = $celdasColumnas["PRECIO_VENTA"].($i+1);
			$venta = $spreadsheet->getActiveSheet()->getCell($cVenta)->getCalculatedValue();
			$cIva = $celdasColumnas["IVA"].($i+1);
			$iva = $spreadsheet->getActiveSheet()->getCell($cIva)->getCalculatedValue();
			$cIeps = $celdasColumnas["IEPS"].($i+1);
			$ieps = $spreadsheet->getActiveSheet()->getCell($cIeps)->getCalculatedValue();
			//Columnas opcionales
			if(array_key_exists("COSTO_ANTERIOR", $celdasColumnas)){$cCostoAnt = $celdasColumnas["COSTO_ANTERIOR"].($i+1); $costoAnt = $spreadsheet->getActiveSheet()->getCell($cCostoAnt)->getCalculatedValue();}else{$costoAnt = $sheet_data[$i][$i_columnas["COSTO_ANTERIOR"]];}
			if(array_key_exists("DESCUENTO_VENTA", $celdasColumnas)){$cDescVenta = $celdasColumnas["DESCUENTO_VENTA"].($i+1); $descVenta = $spreadsheet->getActiveSheet()->getCell($cDescVenta)->getCalculatedValue();}else{$descVenta = $sheet_data[$i][$i_columnas["DESCUENTO_VENTA"]];}
			if(array_key_exists("IDESCCOMPRA", $celdasColumnas)){$cDescCompra = $celdasColumnas["IDESCCOMPRA"].($i+1); $descCompra = $spreadsheet->getActiveSheet()->getCell($cDescCompra)->getCalculatedValue();}else{$descCompra = $sheet_data[$i][$i_columnas["IDESCCOMPRA"]];}
			if(array_key_exists("MAXIMO", $celdasColumnas)){$cMax = $celdasColumnas["MAXIMO"].($i+1); $maximo = $spreadsheet->getActiveSheet()->getCell($cMax)->getCalculatedValue();}else{$maximo = $sheet_data[$i][$i_columnas["MAXIMO"]];}
			if(array_key_exists("MINIMO", $celdasColumnas)){$cMin = $celdasColumnas["MINIMO"].($i+1); $minimo = $spreadsheet->getActiveSheet()->getCell($cMin)->getCalculatedValue();}else{$minimo = $sheet_data[$i][$i_columnas["MINIMO"]];}
			if(array_key_exists("VENTA_ANTERIOR", $celdasColumnas)){$cVenAnte = $celdasColumnas["VENTA_ANTERIOR"].($i+1); $ventaAnt = $spreadsheet->getActiveSheet()->getCell($cVenAnte)->getCalculatedValue();}else{$ventaAnt = $sheet_data[$i][$i_columnas["VENTA_ANTERIOR"]];}
			if(array_key_exists("PRECIO_VENTA_NETO", $celdasColumnas)){$cPrecVentaNeto = $celdasColumnas["PRECIO_VENTA_NETO"].($i+1); $precVentaNeto = $spreadsheet->getActiveSheet()->getCell($cPrecVentaNeto)->getCalculatedValue();}else{$precVentaNeto = $sheet_data[$i][$i_columnas["PRECIO_VENTA_NETO"]];}
			if(array_key_exists("COSTO_NETO", $celdasColumnas)){$cCostoNeto = $celdasColumnas["COSTO_NETO"].($i+1); $costoNeto = $spreadsheet->getActiveSheet()->getCell($cCostoNeto)->getCalculatedValue();}else{$costoNeto = $sheet_data[$i][$i_columnas["COSTO_NETO"]];}
			if(array_key_exists("PRECIO_COSTO_B", $celdasColumnas)){$cPrecCostoB = $celdasColumnas["PRECIO_COSTO_B"].($i+1); $precCostoB = $spreadsheet->getActiveSheet()->getCell($cPrecCostoB)->getCalculatedValue();}else{$precCostoB = $sheet_data[$i][$i_columnas["PRECIO_COSTO_B"]];}
			if(array_key_exists("VENTAS_PRECIO", $celdasColumnas)){$cVentasPrecio = $celdasColumnas["VENTAS_PRECIO"].($i+1); $ventasPrecio = $spreadsheet->getActiveSheet()->getCell($cVentasPrecio)->getCalculatedValue();}else{$ventasPrecio = $sheet_data[$i][$i_columnas["VENTAS_PRECIO"]];}
			if(array_key_exists("VENTA_SOCIOS", $celdasColumnas)){$cVentaSocios = $celdasColumnas["VENTA_SOCIOS"].($i+1); $ventaSocios = $spreadsheet->getActiveSheet()->getCell($cVentaSocios)->getCalculatedValue();}else{$ventaSocios = $sheet_data[$i][$i_columnas["VENTA_SOCIOS"]];}

			if( trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]) == "")
				$producto_id = false;//existen registros en donde el ICODIGOBARRAS está vacío, por lo que así forzaremos que se entre al siguiente if
			if ( ! $producto_id ) { // Si no existe el producto en FArticulos se debe insertar
				if( trim($sheet_data[$i][$i_columnas["NOMBRE"]]) != ""){
					//la descripción no está vacía, por lo que asumimos que toda la fila tiene información
					$to_insert = [
                        "ICLAVE"=>$clave,
						"IV_CLAVE"=>trim($iva),
						"IE_CLAVE"=>trim($ieps),
						"GCLAVE"=>trim($sheet_data[$i][$i_columnas["GRUPO"]]),
						"LCLAVE"=>trim($sheet_data[$i][$i_columnas["LINEA"]]),
						"PCLAVE"=> $producto->PROVEEDOR,
						"ICLAVEMADRE"=>trim($sheet_data[$i][$i_columnas["ICLAVEMADRE"]]),
						"ICODIGOBARRAS"=>trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]),
						"ICLAVEPROV"=>trim($sheet_data[$i][$i_columnas["CLAVE_PROVISIONAL"]]),
						"IDESC"=>trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"IUNIDAD"=>trim($sheet_data[$i][$i_columnas["UNIDAD_PRODUCTO"]]),
						//"ICOSTO"=>floatval(str_replace("$","",$sheet_data[$i][$i_columnas["PRECIO_COSTO"]])),
						"ICOSTO"=>floatval(str_replace("$","",$costo)),
						"IVENTA"=>floatval(str_replace("$","",$venta)),
						"ICOSTOANT"=>floatval(str_replace("$","",$costoAnt)),
						"IVENTAANT"=>floatval(str_replace("$","",$ventaAnt)),
						"IACTIVO"=>trim($sheet_data[$i][$i_columnas["IACTIVO"]]),
						"IDESCVENTA"=>floatval(str_replace("$","",$descVenta)),
						"IFECHAINICIO"=>date("Y-m-d",strtotime(trim($sheet_data[$i][$i_columnas["IFECHAINICIO"]]))),
						"IFECHAULTCAMBIO"=>date("Y-m-d",strtotime(trim($sheet_data[$i][$i_columnas["IFECHAULTCAMBIO"]]))),
						"IMODIFICADO"=>trim($sheet_data[$i][$i_columnas["IMODIFICADO"]]),
						"IDESCCOMPRA"=>floatval(str_replace("$","",$descCompra)),
						"IVENTANETO"=>floatval(str_replace("$","",$precVentaNeto)),
						"ICOSTONETO"=>floatval(str_replace("$","",$costoNeto)),
						"IMAX"=>trim($maximo),
						"IMIN"=>trim($minimo),
						"INOTAS"=>trim($sheet_data[$i][$i_columnas["INOTAS"]]),
						"IEMPAQUE"=>trim($sheet_data[$i][$i_columnas["EMPAQUE"]]),
						"IOFERTAACTIVA"=>trim($sheet_data[$i][$i_columnas["IOFERTAACTIVA"]]),
						"IPESPECIALESACTIVA"=>trim($sheet_data[$i][$i_columnas["IPESPECIALESACTIVA"]]),
						"IINFO"=>trim($sheet_data[$i][$i_columnas["INFORMACION_PRODUCTO"]]),
						"IEXISTSMN"=>intval($sheet_data[$i][$i_columnas["IEXISTSMN"]]),
						"IMONEDASMN"=>trim($sheet_data[$i][$i_columnas["IMONEDASMN"]]),
						"IFLAGIMPORTASMN"=>trim($sheet_data[$i][$i_columnas["IFLAGIMPORTASMN"]]),
						"IVENTAFLAG"=>trim($sheet_data[$i][$i_columnas["IVENTAFLAG"]]),
						"IBARRA"=>trim($sheet_data[$i][$i_columnas["PRODUCTO_BARRA"]]),
						"INOSURTESMN"=>trim($sheet_data[$i][$i_columnas["SURTE_SMN"]]),
						"ITRASBARRA"=>trim($sheet_data[$i][$i_columnas["TRASPASO_BARRA"]]),
						"ITIPOTIENDA"=>trim($sheet_data[$i][$i_columnas["TIPO_TIENDA"]]),
						"IDESGLOSE"=>trim($sheet_data[$i][$i_columnas["IDESGLOSE"]]),
						"IFLAGFLETE"=>trim($sheet_data[$i][$i_columnas["IFLAGFLETE"]]),
						"INOMREGIST"=>trim($sheet_data[$i][$i_columnas["NOMBRE_CORTO"]]),
						"UDDATE"=>date("Y-m-d H:i:s"),
						"USERID"=>trim($sheet_data[$i][$i_columnas["USERID"]]),
						"ITECLA"=>trim($sheet_data[$i][$i_columnas["ITECLA"]]),
						"ICB"=>trim($sheet_data[$i][$i_columnas["CB_ALTERNO"]]),
						"IPEDMANUAL"=>trim($sheet_data[$i][$i_columnas["IPEDMANUAL"]]),
						"icosto_b"=>floatval(str_replace("$","",$precCostoB)),
						"iventa_b"=>floatval(str_replace("$","",$ventaSocios)),
						"IVENTAS"=>floatval(str_replace("$","",$ventasPrecio))
					];
					$database_super_soya->insert("FArticulos", $to_insert);
					if ( $database_super_soya->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database_super_soya->error()[2]]);
					}

					$producto_id = $database_super_soya->id();
					$registros_insertados++;
				}
			}
			else { // El producto ya existe, se omite la inserción y solamente remplaza/suma las existencias.

				$to_update = [
					"ICLAVE"=>$producto_id,
					"IV_CLAVE"=>trim($iva),
					"IE_CLAVE"=>trim($ieps),
					"GCLAVE"=>trim($sheet_data[$i][$i_columnas["GRUPO"]]),
					"LCLAVE"=>trim($sheet_data[$i][$i_columnas["LINEA"]]),
					"PCLAVE"=> $producto->PROVEEDOR,
					"ICLAVEMADRE"=>trim($sheet_data[$i][$i_columnas["ICLAVEMADRE"]]),
					//"ICODIGOBARRAS"=>trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]),
					"ICLAVEPROV"=>trim($sheet_data[$i][$i_columnas["CLAVE_PROVISIONAL"]]),
					"IDESC"=>trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
					"IUNIDAD"=>trim($sheet_data[$i][$i_columnas["UNIDAD_PRODUCTO"]]),
					//"ICOSTO"=>floatval(str_replace("$","",$sheet_data[$i][$i_columnas["PRECIO_COSTO"]])),
					"ICOSTO"=>floatval($costo),
					"IVENTA"=>floatval($venta),
					"ICOSTOANT"=>floatval(str_replace("$","",$costoAnt)),
					"IVENTAANT"=>floatval(str_replace("$","",$ventaAnt)),
					"IACTIVO"=>trim($sheet_data[$i][$i_columnas["IACTIVO"]]),
					"IDESCVENTA"=>floatval(str_replace("$","",$descVenta)),
					"IFECHAINICIO"=>date("Y-m-d",strtotime(trim($sheet_data[$i][$i_columnas["IFECHAINICIO"]]))),
					"IFECHAULTCAMBIO"=>date("Y-m-d",strtotime(trim($sheet_data[$i][$i_columnas["IFECHAULTCAMBIO"]]))),
					"IMODIFICADO"=>trim($sheet_data[$i][$i_columnas["IMODIFICADO"]]),
					"IDESCCOMPRA"=>floatval(str_replace("$","",$descCompra)),
					"IVENTANETO"=>floatval(str_replace("$","",$precVentaNeto)),
					"ICOSTONETO"=>floatval(str_replace("$","",$costoNeto)),
					"IMAX"=>trim($maximo),
					"IMIN"=>trim($minimo),
					"INOTAS"=>trim($sheet_data[$i][$i_columnas["INOTAS"]]),
					"IEMPAQUE"=>trim($sheet_data[$i][$i_columnas["EMPAQUE"]]),
					"IOFERTAACTIVA"=>trim($sheet_data[$i][$i_columnas["IOFERTAACTIVA"]]),
					"IPESPECIALESACTIVA"=>trim($sheet_data[$i][$i_columnas["IPESPECIALESACTIVA"]]),
					"IINFO"=>trim($sheet_data[$i][$i_columnas["INFORMACION_PRODUCTO"]]),
					"IEXISTSMN"=>intval($sheet_data[$i][$i_columnas["IEXISTSMN"]]),
					"IMONEDASMN"=>trim($sheet_data[$i][$i_columnas["IMONEDASMN"]]),
					"IFLAGIMPORTASMN"=>trim($sheet_data[$i][$i_columnas["IFLAGIMPORTASMN"]]),
					"IVENTAFLAG"=>trim($sheet_data[$i][$i_columnas["IVENTAFLAG"]]),
					"IBARRA"=>trim($sheet_data[$i][$i_columnas["PRODUCTO_BARRA"]]),
					"INOSURTESMN"=>trim($sheet_data[$i][$i_columnas["SURTE_SMN"]]),
					"ITRASBARRA"=>trim($sheet_data[$i][$i_columnas["TRASPASO_BARRA"]]),
					"ITIPOTIENDA"=>trim($sheet_data[$i][$i_columnas["TIPO_TIENDA"]]),
					"IDESGLOSE"=>trim($sheet_data[$i][$i_columnas["IDESGLOSE"]]),
					"IFLAGFLETE"=>trim($sheet_data[$i][$i_columnas["IFLAGFLETE"]]),
					"INOMREGIST"=>trim($sheet_data[$i][$i_columnas["NOMBRE_CORTO"]]),
					"UDDATE"=>date("Y-m-d H:i:s"),
					"USERID"=>trim($sheet_data[$i][$i_columnas["USERID"]]),
					"ITECLA"=>trim($sheet_data[$i][$i_columnas["ITECLA"]]),
					"ICB"=>trim($sheet_data[$i][$i_columnas["CB_ALTERNO"]]),
					"IPEDMANUAL"=>trim($sheet_data[$i][$i_columnas["IPEDMANUAL"]]),
					"icosto_b"=>floatval(str_replace("$","",$precCostoB)),
					"iventa_b"=>floatval(str_replace("$","",$ventaSocios)),
					"IVENTAS"=>floatval(str_replace("$","",$ventasPrecio))
				];
				$where = [
					"ICLAVE" => $producto_id
				];
				$database_super_soya->update("FArticulos", $to_update, $where);
				if ( $database_super_soya->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database_super_soya->error()[2]]);
				}
				$registros_actualizados++;
				
				if(in_array(trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]), $sku)) {
					if(!in_array(trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]), $sku_duplicados)) {
						array_push($sku_duplicados, trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]));
						$sku_cantidad ++;
					}
				}else {
					array_push($sku, trim($sheet_data[$i][$i_columnas["CODIGO_BARRAS"]]));
				}
			}
		}

		if(count($lineas_de_error) > 0) {
			$response = ["response"=>"error", 
						"message"=>(object) $lineas_de_error,
						"count"=>count($lineas_de_error)];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		if(count($sku_duplicados) > 0) {
		$response["response"] = "error";
		$response["message"] = "El archivo contiene los siguientes códigos de barras duplicado(s): " . implode(",",$sku_duplicados);
		print_r(json_encode($response));
		unlink($inputFileName);
		return false;
		
		}
	});
	// valida que no existan errores
	if(count($lineas_de_error) == 0 && $sku_cantidad == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de productos exitosa";
		$response["insertados"] = $registros_insertados;
		$response["actualizados"] = $registros_actualizados;
		if(!empty($sku_generados_autom))
			$response["autoskus"] = implode(", ",$sku_generados_autom);
		else
			$response["autoskus"] = 0;
		print_r(json_encode($response));
		unlink($inputFileName);	
	}
	
}, $entidad."_supersoya_bulk_productos");

// ================ GET VENTAS DASHBOAR  ================= 
	
	$router->map( 'GET', "$entidad/ventas/estadisticas/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
		$current_year = date('Y');
		// VENTAS TOTALES
		$total = $database_super_soya->query(
		"SELECT 
		FORMAT(SUM(md.atmventa), 2) AS INGRESO, 
		FORMAT(SUM(md.atmcant*a.icosto),2) AS COSTOS,
    	FORMAT(SUM(md.atmventa-md.atmcant*a.icosto), 2) AS GANANCIAS, 
		FORMAT(SUM(md.atmventa-md.atmcant*a.icosto)/SUM(md.atmventa)*100, 0) as MARGEN
		FROM CLEVER_SUPERSOYA.pv_movimientos_det md 
		INNER JOIN CLEVER_SUPERSOYA.FArticulos a
		ON md.iclave = a.iclave
		WHERE YEAR(atmfecha) in (:current_year)",
		[
			"current_year" => $current_year
		]
		)->fetchAll(PDO::FETCH_ASSOC)[0];

		$historico = $database_super_soya->query(
			"SELECT 
			SUM(atmventa) AS INGRESO, 
			SUM(md.atmcant*a.icosto) AS COSTO,
			SUM(md.atmventa-md.atmcant*a.icosto) AS GANANCIA,
			DATE_FORMAT(atmfecha,'%Y-%m') AS FECHA FROM 
			pv_movimientos_det md
			INNER JOIN CLEVER_SUPERSOYA.FArticulos a
			ON md.iclave = a.iclave
			WHERE 
			YEAR (atmfecha) = :current_year
			GROUP BY DATE_FORMAT(atmfecha,'%Y-%m')
			",
			[
				"current_year" => $current_year
			]
			)->fetchAll(PDO::FETCH_ASSOC);

		// VENTAS POR MES
		$database_super_soya->query("SET lc_time_names = 'es_ES'");
		$ventas_por_mes = $database_super_soya->query(
		"SELECT 
		DATE_FORMAT(atmfecha,'%b') AS NOMBRE_MES,
		MONTH(atmfecha) AS MES, 
		SUM(CASE WHEN YEAR(atmfecha) = :current_year THEN atmventa END) AS VENTA_ACTUAL, 
		SUM(CASE WHEN YEAR(atmfecha) = :last_year THEN atmventa END) AS VENTA_PASADA
		FROM CLEVER_SUPERSOYA.pv_movimientos_det md
		WHERE YEAR(atmfecha) in (:current_year, :last_year)
		GROUP BY 1,2
		ORDER BY 2;
		", 
		[
			"current_year" => $current_year,
			"last_year" => date("Y", strtotime("-1 year"))
		])->fetchAll(PDO::FETCH_ASSOC);

		// PRODUCTOS MAS VENDIDOS
		$top = $_REQUEST['top'] ? $_REQUEST['top'] : 25;
		$prod_mas_vendidos = $database_super_soya->query(
		"SELECT 
		md.ICLAVE, 
		a.IDESC AS PRODUCTO, 
		SUM(atmventa) AS VENTA
		FROM CLEVER_SUPERSOYA.pv_movimientos_det md 
		INNER JOIN CLEVER_SUPERSOYA.FArticulos a
		ON md.iclave = a.iclave
		WHERE YEAR(atmfecha) in (:current_year)
		GROUP BY 1,2
		ORDER BY SUM(atmventa) DESC
		LIMIT :top",
		[
			"current_year" => $current_year,
			"top" => intval($top)
		])->fetchAll(PDO::FETCH_ASSOC);
		
		// VENTAS POR SUCURSAL
		$ventas_por_sucursal = $database_super_soya->query(
		"SELECT 
		t.TCLAVE AS ID_TIENDA, 
		t.TNOMBRE AS NOMBRE_TIENDA, 
		t.TTAMANOTIPO AS TIPO_TIENDA, 
		CASE 
			WHEN t.TTAMANOTIPO = 'A' THEN '#356AFF'
            WHEN t.TTAMANOTIPO = 'B' THEN '#3BD973'
            WHEN t.TTAMANOTIPO = 'C' THEN '#E92828'
            ELSE '#FFFFFF'
        END AS TIPO_TIENDA_COLOR,
		SUM(atmventa) AS VENTA_TIENDA
		FROM CLEVER_SUPERSOYA.FTiendas t
		INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det mdet
		ON t.TCLAVE = mdet.tclave
		WHERE mdet.atmfecha >= :begin_date_year
		GROUP BY 1,2,3
		ORDER BY 3,2,5;
		", 
		[
			"begin_date_year" => $current_year.'-01-01 00:00:00',
		])->fetchAll(PDO::FETCH_ASSOC);

		// TOTALES
		$totales = $database_super_soya->query(
		"SELECT COUNT(DISTINCT m.TCLAVE) AS CANT_TIENDAS, 
		(select count(*) FROM CLEVER_SUPERSOYA.FProveedores WHERE PACTIVO = 1) AS CANT_PROVEEDORES_ACTIVOS,
		(select count(*) FROM CLEVER_SUPERSOYA.FArticulos WHERE IACTIVO = 1) AS CANT_PRODUCTOS_ACTIVOS,
		COUNT(DISTINCT m.ICLAVE) AS CANT_PRODUCTOS_VENDIDOS,
		(select count(*) FROM CLEVER_SUPERSOYA.FArticulos WHERE IACTIVO = 1) - COUNT(DISTINCT m.ICLAVE) AS CANT_PRODUCTOS_SIN_VENTAS,
		(select count(*) FROM CLEVER_SUPERSOYA.FArticulos WHERE IACTIVO = 1) AS TODOS_LOS_PRODUCTOS,
		COUNT(DISTINCT m.ICLAVE) AS PRODUCTOS_CON_VENTAS
		FROM CLEVER_SUPERSOYA.FTiendas t 
		INNER JOIN CLEVER_SUPERSOYA.pv_movimientos_det m
		ON t.TCLAVE = m.TCLAVE
		WHERE YEAR(atmfecha) in (2022)
		AND m.ICLAVE NOT IN (select ICLAVE FROM CLEVER_SUPERSOYA.FArticulos WHERE IACTIVO = 0)
		"
		)->fetchAll(PDO::FETCH_ASSOC)[0];
		$YESTEDAY= date("Y-m-d", strtotime("-2 day"));
		$total_today = $data = $database_super_soya->query(
			"SELECT SUM(FORMAT(atmventa,2)) AS TOTAL FROM CLEVER_SUPERSOYA.pv_movimientos_det pmdet WHERE atmfecha >= :today",
			[
				":today" => $YESTEDAY . " 00:00:00"
			]
		)->fetchAll(PDO::FETCH_ASSOC)[0];
		//$total_today["last"]= $database_super_soya->last();
		//$total_today["today"]= $TODAY;
		/* //FECHA DE AYER
		$yesterdays_date = date("Y-m-d", strtotime("-1 day")); */
		$response['data']['INGRESOS_TOTALES'] = ['INGRESOS' => $total['INGRESO'], 'HISTORICO' => $historico];
		$response['data']['COSTOS_TOTALES'] = ['COSTOS' => $total['COSTOS'], 'HISTORICO' => $historico];
		$response['data']['GANANCIAS_TOTALES'] = ['GANANCIAS' => $total['GANANCIAS'], 'HISTORICO' => $historico];
		$response['data']['MARGEN'] = ['MARGEN' => $total['MARGEN']];
		$response['data']['VENTAS_POR_MES'] = $ventas_por_mes;
		$response['data']['PRODUCTOS_MAS_VENDIDOS'] = $prod_mas_vendidos;
		$response['data']['VENTAS_POR_SUCURSAL'] = $ventas_por_sucursal;
		$response['data']['TOTALES'] = $totales;
		$response['data']['TOTAL_TODAY'] = $total_today;

		print_r(json_encode($response));
	}, $entidad."get_ventas_estadisticas");

// ================ GET REPORTE PRODUCTOS CON EXCEDENTE ================= 
	//Todos los productos cuya existencia excede el máximo definido
    $router->map( 'GET', "$entidad/reporte/productos/excedente/", function(){
        global  $database_super_soya;
        $response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
    	print_r(json_encode($response));
    }, $entidad."_get_reporte_productos_con_excedente");

// ================ GET REPORTE PRODUCTOS CON EXCEDENTE CON FILTRO ======
$router->map('GET', "$entidad/reporte/productos/excedente/filtro/", function(){
	$tienda = $_REQUEST["tienda"];
	$producto = $_REQUEST["producto"];
	$proveedor = $_REQUEST["proveedor"];
	global $database_super_soya;
	if($tienda != '' && $producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND t.TCLAVE = $tienda AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND t.TCLAVE = $tienda AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != '' && $tienda != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND t.TCLAVE = $tienda AND a.ICLAVE = $producto ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND t.TCLAVE = $tienda ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND a.ICLAVE = $producto ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else{
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, (ATEXIST - ATMAX) AS EXCEDENTE, CONCAT(FORMAT(((ATEXIST / ATMAX)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}
    	print_r(json_encode($response));
}, $entidad."get_reporte_productos_excedentes_filtro");

// ================ GET REPORTE PRODUCTOS POR AGOTARSE  ================= 
	//Todos aquellos que su existencia está por debajo del mínimo sin considerar los que ya quedaron en cero
	$router->map( 'GET', "$entidad/reporte/productos/agotarse/", function(){
        global  $database_super_soya;
        $response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
    	print_r(json_encode($response));
	}, $entidad."_get_reporte_productos_por_agotarse");

// ================ GET REPORTE PRODUCTOS POR AGOTARSE CON FILTRO ======
$router->map('GET', "$entidad/reporte/productos/agotarse/filtro/", function(){
	$tienda = $_REQUEST["tienda"];
	$producto = $_REQUEST["producto"];
	$proveedor = $_REQUEST["proveedor"];
	global $database_super_soya;
	if($tienda != '' && $producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND t.TCLAVE = $tienda AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND t.TCLAVE = $tienda AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != '' && $producto != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND a.ICLAVE = $producto AND t.TCLAVE = $tienda ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND a.ICLAVE = $producto ORDER BY t.TNOMBRE;")->fetchAll();
	}else if($tienda != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND t.TCLAVE = $tienda ORDER BY t.TNOMBRE;")->fetchAll();
	}else if($proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
	}else{
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE, CONCAT(FORMAT(((ATEXIST / ATMIN)*100),1),'%') AS PORCENTAJE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0 ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}
    	print_r(json_encode($response));
}, $entidad."get_reporte_productos_agotarse_filtro");
// ================ GET REPORTE PRODUCTOS EN CERO  ================= 
	//Productos cuya existencia es 0 o menor a cero
	$router->map( 'GET', "$entidad/reporte/productos/en_cero/", function(){
        global  $database_super_soya;
        $response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
    	print_r(json_encode($response));
	}, $entidad."_get_reporte_productos_en_cero");

// ================ GET REPORTE PRODUCTOS EN CERO CON FILTRO ======
$router->map('GET', "$entidad/reporte/productos/en_cero/filtro/", function(){
	$tienda = $_REQUEST["tienda"];
	$producto = $_REQUEST["producto"];
	$proveedor = $_REQUEST["proveedor"];
	global $database_super_soya;
	if($tienda != '' && $producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND t.TCLAVE = $tienda AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND t.TCLAVE = $tienda AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != '' && $proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND a.ICLAVE = $producto AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != '' && $tienda != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND a.ICLAVE = $producto AND t.TCLAVE = $tienda ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($producto != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND a.ICLAVE = $producto ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($tienda != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND t.TCLAVE = $tienda ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else if($proveedor != ''){
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 AND p.PCLAVE = $proveedor ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else{
		$response = $database_super_soya->query("SELECT t.TCLAVE, t.TNOMBRE, a.ICLAVE, a.IDESC, ATEXIST, ATMIN, ATMAX, ATULTCOMPRA, ATULTVENTA, p.PNOMBRE, p.PCLAVE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FTiendas t ON t.TCLAVE = farti.TCLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0 ORDER BY t.TNOMBRE;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}
    	print_r(json_encode($response));
}, $entidad."get_reporte_productos_en_cero_filtro");	
// ================ GET REPORTE PRODUCTOS EN CONSIGNACIÓN  ================= 
	$router->map( 'GET', "$entidad/reporte/productos/consignacion/", function(){
        global  $database_super_soya;
        $response = $database_super_soya->query("SELECT a.* FROM FArticulos a INNER JOIN farticulos_ext ae ON a.ICLAVE = ae.ICLAVE WHERE IACTIVO = 1 AND ae.int_2 = 1 AND  a.IBARRA = 0 AND a.ICLAVEMADRE = 1;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
    	print_r(json_encode($response));
	}, $entidad."_get_reporte_productos_en_consignacion");

// ================ GET REPORTE PRODUCTOS EN CONSIGNACIÓN CON FILTRO ======
$router->map('GET', "$entidad/reporte/productos/consignacion/filtro/", function(){
	$producto = $_REQUEST["producto"];
	global $database_super_soya;
	if($producto != ''){
		$response = $database_super_soya->query("SELECT a.* FROM FArticulos a INNER JOIN farticulos_ext ae ON a.ICLAVE = ae.ICLAVE WHERE IACTIVO = 1 AND ae.int_2 = 1 AND a.ICLAVE = $producto;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else{
		$response = $database_super_soya->query("SELECT a.* FROM FArticulos a INNER JOIN farticulos_ext ae ON a.ICLAVE = ae.ICLAVE WHERE IACTIVO = 1 AND ae.int_2 = 1;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}
    	print_r(json_encode($response));
}, $entidad."get_reporte_productos_consignacion_filtro");

// ================ GET REPORTE PRODUCTOS DE BAJA ROTACIÓN  ================= 
	//Productos que no se han vendido en los últimos 90 dias
$router->map( 'GET', "$entidad/reporte/productos/baja_rotacion/", function(){
	global  $database_super_soya;
	$response = $database_super_soya->query("SELECT * FROM FArticulos  WHERE IACTIVO = 1 AND IBARRA = 0 AND ICLAVEMADRE = 1 AND ICLAVE NOT IN (SELECT DISTINCT ICLAVE FROM pv_movimientos_det WHERE atmfecha BETWEEN NOW() - INTERVAL 90 DAY AND NOW());")->fetchAll();
	//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	print_r(json_encode($response));
}, $entidad."_get_reporte_productos_de_baja_rotacion");

// ================ GET REPORTE PRODUCTOS EN CONSIGNACIÓN CON FILTRO ======
$router->map('GET', "$entidad/reporte/productos/baja_rotacion/filtro/", function(){
	$producto = $_REQUEST["producto"];
	global $database_super_soya;
	if($producto != ''){
		$response = $database_super_soya->query("SELECT * FROM FArticulos  WHERE IACTIVO = 1 AND ICLAVE NOT IN (SELECT DISTINCT ICLAVE FROM pv_movimientos_det WHERE atmfecha BETWEEN NOW() - INTERVAL 90 DAY AND NOW()) AND ICLAVE = $producto;")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}else{
		$response = $database_super_soya->query("SELECT * FROM FArticulos  WHERE IACTIVO = 1 AND ICLAVE NOT IN (SELECT DISTINCT ICLAVE FROM pv_movimientos_det WHERE atmfecha BETWEEN NOW() - INTERVAL 90 DAY AND NOW());")->fetchAll();
		//con saltos de línea se descompone, para ver la consulta completa usa Alt+Z
	}
    	print_r(json_encode($response));
}, $entidad."get_reporte_productos_baja_rotacion_filtro");

// ================ GET TIENDAS PARA FILTRO REPORTE =========================
$router->map('GET',"$entidad/reporte/tiendas/filtro/", function(){
	global $database_super_soya;
	$response = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["ORDER" => "TNOMBRE", "TPRODASURTIR[!]" => "1"]);
	print_r(json_encode($response));
}, $entidad."get_reporte_tiendas_filtro");

// ============== GET PROVEEDORES PARA FILTRO REPORTE ======================
$router->map('GET',"$entidad/reporte/proveedores/filtro/", function(){
	global $database_super_soya;
	$reporte = $_REQUEST["reporte"];
	if($reporte == 'excedente'){
		$response = $database_super_soya->query("SELECT DISTINCT p.PCLAVE, p.PNOMBRE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST > ATMAX;")->fetchAll();
	}else if($reporte == 'agotarse'){
		$response = $database_super_soya->query("SELECT DISTINCT p.PCLAVE, p.PNOMBRE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST > 0;")->fetchAll();
	}else if($reporte == 'cero'){
		$response = $database_super_soya->query("SELECT DISTINCT p.PCLAVE, p.PNOMBRE FROM FArTi farti INNER JOIN FArticulos a ON a.ICLAVE = farti.ICLAVE INNER JOIN FProveedores p ON a.PCLAVE = p.PCLAVE WHERE a.IACTIVO = 1 AND ATEXIST < ATMIN AND ATEXIST <= 0;")->fetchAll();
	}
	print_r(json_encode($response));
}, $entidad."get_reporte_proveedores_filtro");

// ================ GET ALL PRODUCTOS DE UN PROVEEDOR =======================
$router->map('GET', "$entidad/all/productos/single/proveedor/", function(){
	global $database_super_soya;
	$response = array("response"=>"success");
	$data = $database_super_soya->select("FArticulos",["[><]FProveedores" => ["PCLAVE" => "PCLAVE"]],["ICLAVE","ICODIGOBARRAS","IDESC","IUNIDAD","ICOSTO","IVENTA","IINFO","INOMREGIST"],["FArticulos.PCLAVE" => $_REQUEST['id']]);
	$response["data"] = $data;
	print_r(json_encode($response));
}, $entidad."get_all_productos_single_proveedor");

// ================ GET NOMBRE PROVEEDOR CON ID =============================
$router->map('GET',"$entidad/get/name/proveedor/id/", function(){
	global $database_super_soya;
	$response = $database_super_soya->select("FProveedores",["PNOMBRE"],["PCLAVE" => $_REQUEST['id']]);
	print_r(json_encode($response));
}, $entidad."get_name_proveedor_id");

// ================  GET SINGLE ORDEN DE COMPRA CANCELACION ================= 
$router->map( 'GET', "$entidad/orden_compra/cancelacion/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$info_orden_compra = $database_super_soya->get("FDocCompras", ["fcomtotal(INVERSION)[Number]"], ["dpfolio" => $folio]);

	$productos = $database_super_soya->query(
		"SELECT DISTINCT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, 
		fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE,comentario, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE = 1 THEN '1 pieza'
			WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,' piezas')
			END AS UNIDAD_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
			ELSE ''
			END AS TIPO_EMPAQUE_CLASS,
		fa.ICOSTO AS COSTO_PRODUCTO	
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN FMovArTiComp fmovac ON
		fmovac.iclave = fa.ICLAVE 
		LEFT JOIN  FMovArTiComp_notas ON fmovac.ICLAVE = FMovArTiComp_notas.ICLAVE AND fmovac.tclave =  FMovArTiComp_notas.tclave 
		AND fmovac.pclave = :id_proveedor
		AND fmovac.dpfolio = :folio
		WHERE fa.PCLAVE = :id_proveedor
		AND fa.IACTIVO = 1
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio
		]
	)->fetchAll(PDO::FETCH_ASSOC);
			$last=$database_super_soya->last();
	$tiendas = $database_super_soya->select("FMovArTiComp",
		["[><]FTiendas" => ["tclave" => "TCLAVE"]],
		[
			"ID_TIENDA" => Medoo\Medoo::raw('DISTINCT FMovArTiComp.tclave'),
			"FTiendas.TNOMBRE(NOMBRE_TIENDA)"
		],
		[
			"dpfolio" => $folio,
			"ORDER" => "FTiendas.TNOMBRE"
		]
	);
	
	$total_productos = 0;
	foreach ($productos as $key => $producto) {
		$id_producto = $producto['ID_PRODUCTO'];
		$productos_ordenados_por_tiendas = $database_super_soya->query(
			"SELECT 
			FMovArTiComp.tclave AS ID_TIENDA, 
			FMovArTiComp.iclave AS ID_PRODUCTO, 
			ROUND(icant, 0) AS ORDENAR, FMovArTiComp_notas.comentario,
			isaldo, 
			pclave AS ID_PROVEEDOR, 
			dpmov, 
			msc
			FROM FMovArTiComp
			LEFT JOIN  FMovArTiComp_notas ON FMovArTiComp.ICLAVE = FMovArTiComp_notas.ICLAVE AND FMovArTiComp.tclave =  FMovArTiComp_notas.tclave 
			WHERE 
			FMovArTiComp.dpfolio = :folio
			AND FMovArTiComp.iclave = :id_producto
			",
			[
				":id_producto" => $id_producto,
				":folio" => $folio
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$productos[$key]['ORDENAR'] = $productos_ordenados_por_tiendas;
		$productos[$key]['EXISTENCIAS'] = $productos_ordenados_por_tiendas;
		$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_ordenados_por_tiendas, 'ORDENAR'), function($k) {
			return intval($k) > 0;
		}));
		$total_productos += $productos[$key]['TOTAL_COMPRAR'];
	}
	
	$total_compras = $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(icant),0) AS COMPRA
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$sum_compras =  $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(msc),2) AS PAGAR,
		SUM(msc) AS `PAGAR_2`
		FROM FMovArTiComp
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$response["data"]["SUM_COMPRAS"] = $sum_compras;
	$response["data"]["TOTAL_COMPRAS"] = $total_compras;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = $info_orden_compra["INVERSION"];
	$response["data"]["LAST"] = $last;
	print_r(json_encode($response)); 
}, $entidad."_get_orden_compra_cancelacion"); 


// ================ GET FTienda BY TCLAVE =================
    $router->map( 'GET', "$entidad/tienda/tclave/", function(){
        global  $database_super_soya;
        $data = $database_super_soya->get("FTiendas",["[><]ftiendas_ext"=> ["TCLAVE"=>"tclave"]],"*", ["FTiendas.TCLAVE" => $_REQUEST["tclave"]]);
        $response = ["response" => "success", "message" => 'Dato(s) obtenido(s)', "data" => $data];	
        print_r(json_encode($response));
    }, $entidad."get_tienda_tclave");

// ================ UPDATE FTienda ================= 
	$router->map( 'PUT', "$entidad/tienda/update/", function(){
		global  $database_super_soya;
		$json 	= 	file_get_contents("php://input"); 
		$tienda 	= 	json_decode($json);
		$response = ["response"=>"success", "message"=>"éxito"];

		$database_super_soya->update("FTiendas", 
			[	
				"TNOMBRE" => $tienda->TNOMBRE,
				"TRAZON" => $tienda->TRAZON,
				"TRFC" => $tienda->TRFC,
				"TCLIENTESMN" => $tienda->TCLIENTESMN,
				"TDIR" => $tienda->TDIR,
				"TDIAS" => $tienda->TDIAS,
				"TTELS" => $tienda->TTELS,
				"TEMAIL" => $tienda->TEMAIL,
				"TGTE" => $tienda->TGTE,
				"TSUB" => $tienda->TSUB,
				"TFRENTE" => $tienda->TFRENTE,
				"TFACTOR" => $tienda->TFACTOR,
				"TDATOSARRENDADOR" => $tienda->TDATOSARRENDADOR,
				"TPRODASURTIR" => $tienda->TPRODASURTIR,
				"TCONTROLPAGOSYBANCOS" => $tienda->TCONTROLPAGOSYBANCOS,
				"TPEDIDOCENTRALIZADO" => $tienda->TPEDIDOCENTRALIZADO,
				"TTAMANOTIPO" => $tienda->TTAMANOTIPO,
				"TDPEDIDO" => $tienda->TDPEDIDO,
			],
			[
				"TCLAVE" => $tienda->TCLAVE
			]
		);

		$database_super_soya->update("ftiendas_ext", 
			[	
				"vch_1" => $tienda->vch_1,
				"int_1" => $tienda->int_1,
				"sint_4" => $tienda->sint_4,
				"vch_2" => $tienda->vch_2,
			],
			[
				"tclave" => $tienda->TCLAVE
			]
		);
		
	print_r(json_encode($response));
	}, $entidad."_update_tienda_update");

// ================  GET EXISTENCIAS DE PRODUCTO EN TODAS LAS TIENDAS ================= 

$router->map( 'GET', "$entidad/existencia_de_producto_todas_tiendas/", function(){
	global $database_super_soya;
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	$id_producto = $_REQUEST["id_producto"];
	
	$data = $database_super_soya->select("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	["FTiendas.TCLAVE","TNOMBRE(NOMBRE_TIENDA)", "ATEXIST(EXISTENCIA)", "ATMIN(TIENDA_MINIMO)", "ATMAX(TIENDA_MAXIMO)","ATCOSTO(COSTO)", "ATVENTAREG(VENTA)"],
	["FArTi.ICLAVE" => $id_producto]);
	
	//$response["last"][1] = $database_super_soya->last();
	
	$suma_existencias = $database_super_soya->sum("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	"ATEXIST",
	["FArTi.ICLAVE" => $id_producto]);
	//$response["last"][2] = $database_super_soya->last();

	$suma_minimos = $database_super_soya->sum("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	"ATMIN",
	["FArTi.ICLAVE" => $id_producto]);
	//$response["last"][3] = $database_super_soya->last();

	$suma_maximos = $database_super_soya->sum("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	"ATMAX",
	["FArTi.ICLAVE" => $id_producto]);
	//$response["last"][4] = $database_super_soya->last();

	$promedio_costos = $database_super_soya->avg("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	"ATCOSTO",
	["FArTi.ICLAVE" => $id_producto]);
	//$response["last"][5] = $database_super_soya->last();

	$promedio_ventas = $database_super_soya->avg("FArTi", 
	["[><]FTiendas" => ["TCLAVE"=>"TCLAVE"]],
	"ATVENTAREG",
	["FArTi.ICLAVE" => $id_producto]); 
	//$response["last"][6] = $database_super_soya->last();

	$total_tiendas = $database_super_soya->count('FTiendas', 'TCLAVE', '');

	$response["data"] = $data;

	$arreglo = array(
		"COSTO" => number_format($promedio_costos * $suma_existencias, 2, '.', ' '),
		"EXISTENCIA" => $suma_existencias,
		"NOMBRE_TIENDA" => "<b>-TOTALES-</b>",
		"TIENDA_MAXIMO"=> $suma_maximos,
		"TIENDA_MINIMO" => $suma_minimos,
		"VENTA" => number_format($promedio_ventas * $suma_existencias, 2, '.', ' ')
	);
	$response["data"][$total_tiendas] = $arreglo;
	print_r(json_encode($response)); 
}, $entidad."_get_existencia_de_producto_todas_tiendas");

// ================ GET PRODUCTOS HISTORIAL DE VENTAS =======================
$router->map('GET',"$entidad/productos/tiendas/historial/ventas/", function() {
	global $database, $database_super_soya;
	$fecha_ini = $_REQUEST["fi"];
	$fecha_fin = $_REQUEST["ff"];
	$proveedor = $_REQUEST["p_id"];
	$nombre_proveedor =  $database_super_soya->get("FProveedores", ["PRAZON"], ["PCLAVE"=>$proveedor]);	
	$ids =  $database_super_soya->select("FProveedores", ["PCLAVE"], ["PRAZON"=>$nombre_proveedor]);
		foreach ($ids as $idbd) {
		$cadena_ids .= $idbd["PCLAVE"].",";
		}
	$cadena_ids = rtrim($cadena_ids,",");
	$productos = $database->query(
			"SELECT fa.ICLAVE, fa.IDESC, fa.ICLAVE AS ID_PRODUCTO,
			CASE  
				WHEN fa.IEMPAQUE = 1 THEN '1 pieza'
				WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,' piezas')
				END AS UNIDAD_PRODUCTO
			FROM CLEVER_SUPERSOYA.pv_movimientos_det pvmovdet
			INNER JOIN CLEVER_SUPERSOYA.FArticulos fa
			ON pvmovdet.iclave = fa.ICLAVE
			WHERE pvmovdet.pclave IN ($cadena_ids) AND pvmovdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$tiendas = $database_super_soya->query(
		"SELECT TCLAVE, TCLAVE AS ID_TIENDA, TNOMBRE AS NOMBRE_TIENDA FROM FTiendas ORDER BY TNOMBRE;")->fetchAll(PDO::FETCH_ASSOC);
		$total_productos = 0;
		foreach ($productos as $key => $producto) {
			$id_producto = $producto['ID_PRODUCTO'];
			foreach ($tiendas as $key1 => $tienda){
				$id_tienda = $tienda["ID_TIENDA"];
				$productos_ordenados_por_tiendas = $database_super_soya->query(
					"SELECT 
					pvmovdet.iclave AS iclave, 
					FORMAT(SUM(atmcant), 0) AS CANTIDAD_ARTICULOS, FORMAT(SUM(atmventa), 2) AS VALOR_TIENDA
					FROM pv_movimientos_det pvmovdet
					WHERE 
					pvmovdet.pclave IN ($cadena_ids)
					AND pvmovdet.iclave = :id_producto
					AND pvmovdet.tclave = :id_tienda
					AND pvmovdet.atmfecha BETWEEN :fecha_ini AND :fecha_fin
					AND pvmovdet.atmdesc = 'VT'
					",
					[
						":id_producto" => $id_producto,
						":id_tienda" => $id_tienda,
						":fecha_ini" => $fecha_ini . ' 00:00:00',
						":fecha_fin" => $fecha_fin . ' 23:59:59'
					]
				)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
				$productos[$key]['CANTIDAD_ARTICULOS'][$key1] = $productos_ordenados_por_tiendas;
			}
			$total_cada_costo_producto = $database_super_soya->query(
				"SELECT FORMAT(SUM(atmcant),0) AS TOTAL_PRODUCTOS, FORMAT(SUM(atmventa),0) AS TOTAL_VALOR 
				FROM pv_movimientos_det
				WHERE pclave IN ($cadena_ids) AND iclave = :id_producto AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND atmdesc = 'VT'
				",
				[
					":id_producto" => $id_producto,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59'
				]
			)->fetchAll();
			$productos[$key]['TOTALES'] = $total_cada_costo_producto;
			//$productos[$key]['CANTIDAD_ARTICULOS'] = $productos_ordenados_por_tiendas;
			$total_productos += $productos[$key]['TOTAL_COMPRAR'];
		}
		foreach ($tiendas as $key2 => $tienda){
			$id_tienda = $tienda["ID_TIENDA"];
			$total_ventas_tienda = $database_super_soya->query(
				"SELECT 0, FORMAT(SUM(atmcant),0) AS TOTAL_CANTIDAD, FORMAT(SUM(atmventa),2) AS TOTAL_VENTA
				FROM pv_movimientos_det
				WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND atmdesc = 'VT' AND pclave IN ($cadena_ids)
				",
				[
					":id_tienda" => $id_tienda,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59'
				]
			)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
			$tiendas[$key2]["TOTALES_TIENDAS"] = $total_ventas_tienda;
		}
	$total_precio_cantidad_total = $database_super_soya->query(
		"SELECT 0, FORMAT(SUM(atmcant),0) AS TOTAL_PRODUCTOS, FORMAT(SUM(atmventa),2) AS TOTAL_VALOR 
		FROM pv_movimientos_det
		WHERE pclave IN ($cadena_ids) AND atmfecha BETWEEN :fecha_ini AND :fecha_fin
		AND atmdesc = 'VT'
		",
		[
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["TOTALES"] = $total_precio_cantidad_total;
	print_r(json_encode($response));
}, $entidad."get_productos_tiendas_historial_ventas");

//============== GET CANTIDADES POR TIENDA P REPORTE ================
$router->map('GET',"$entidad/totales/cantidad_costo_por/tienda/", function(){
	global $database, $database_super_soya;
	$fecha_ini = $_REQUEST["fi"];
	$fecha_fin = $_REQUEST["ff"];
	$tiendas = $database_super_soya->query(
        "SELECT @rownum:=@rownum+1, TCLAVE AS ID_TIENDA, TNOMBRE AS NOMBRE_TIENDA FROM FTiendas t, (SELECT @rownum:=0) r WHERE TDATOSARRENDADOR = 1 AND TCLAVE != 15  ORDER BY TNOMBRE;"
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	foreach ($tiendas as $key => $tienda){
		$id_tienda = $tienda["ID_TIENDA"];
		$cantidades_tienda_ventas = $database_super_soya->query(
			"SELECT 0, FORMAT(SUM(importe_total),2) AS VENTA_C_IMP, FORMAT(SUM(importe_ieps),2) AS IEPS, FORMAT(SUM(importe_iva),2) AS IVA, SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_S_IMP, 
			COUNT(importe_total) AS MOVIMIENTOS, FORMAT(AVG(importe_total),2) AS TICKET_PROM
			FROM pv_movimientos_enc
			WHERE pv_movimientos_enc.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
			AND pv_movimientos_enc.tclave = :id_tienda
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$cantidades_tienda_costo = $database_super_soya->query(
			"SELECT 0, SUM(-FMovArTi.atmcosto) AS COSTO
			FROM FMovArTi
			WHERE FMovArTi.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
			AND FMovArTi.tclave = :id_tienda AND ATMDESC = 'VT'
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$cantidades_tienda_unidades_vendidas = $database_super_soya->query(
			"SELECT 0, FORMAT(SUM(atmcant),2) AS UNIDADES_VENDIDAS
			FROM pv_movimientos_det
			WHERE pv_movimientos_det.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
			AND pv_movimientos_det.tclave = :id_tienda
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$cantidades_devoluciones = $database_super_soya->query(
			"SELECT 0, FORMAT(SUM(FMovArTi.ATMVENTA),2) AS DEV_C_IMP, FORMAT(SUM(FArticulos.IVENTA * FIva.IV_FACTOR),2) AS DEV_IVA, SUM(FArticulos.IVENTA * FIEps.IE_FACTOR) AS DEV_IEPS, 
			(SUM(FMovArTi.ATMVENTA) - SUM(FArticulos.IVENTA * FIva.IV_FACTOR)) AS DEV_S_IMP
			FROM FMovArTi 
			INNER JOIN FArticulos
			ON FMovArTi.ICLAVE = FArticulos.ICLAVE
			INNER JOIN FIva
			ON FArticulos.IV_CLAVE = FIva.IV_CLAVE
			INNER JOIN FIEps
			ON FArticulos.IE_CLAVE = FIEps.IE_CLAVE
			WHERE ATMDESC = 'DC' AND TCLAVE = :id_tienda AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$tiendas[$key]["VENTAS"] = $cantidades_tienda_ventas;
		$tiendas[$key]["COSTO"] = $cantidades_tienda_costo;
		$tiendas[$key]["DEVOLUCIONES"] = $cantidades_devoluciones;
		$tiendas[$key]["UNIDADESVEND"] = $cantidades_tienda_unidades_vendidas;
	}
	$response["data"]["TIENDAS"] = $tiendas;
	print_r(json_encode($response));
},$entidad."get_totales_cantidad_costo_por_tienda");

//================== GET CANTIDADES POR TIENDA REPORTES DETALLADA ===========
$router->map('GET',"$entidad/totales/cantidad_tienda/detallada/", function(){
    global $database, $database_super_soya;
    $fecha_ini = $_REQUEST["fi"];
    $fecha_fin = $_REQUEST["ff"];
    $rango = $_REQUEST["rango"];
    $tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],
		["OR" => ["TCLAVE[!]" => [7,15]],
		"ORDER" => "TNOMBRE"]);
    if($rango == "d"){
        $hola = $database_super_soya -> query("SET SESSION lc_time_names = 'es_MX';");
        $dias = $database_super_soya->query(
            "SELECT ATMFECHA, DATE_FORMAT(`ATMFECHA`, '%M %d') AS DIA
            FROM FMovArTi
            WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
            GROUP BY ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA
            ",
            [
                ":fecha_ini" => $fecha_ini . ' 00:00:00',
                ":fecha_fin" => $fecha_fin . ' 23:59:59'
            ]
        )->fetchAll();
        foreach($dias as $key => $dia){
            $dia_esp = $dia["ATMFECHA"];
            $cantidades_tienda_ventas = $database_super_soya->query(
                "SELECT FMovArTi.TCLAVE, ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO,
                DAY(ATMFECHA) AS DIA
                FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
                WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY FMovArTi.TCLAVE, ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA, TNOMBRE
                ",
                [
                    ":fecha_ini" => $dia_esp . ' 00:00:00',
                    ":fecha_fin" => $dia_esp . ' 23:59:59'
                ]
            )->fetchAll();
            $totales_ventas_dia = $database_super_soya->query(
                "SELECT ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
                FROM FMovArTi
                WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY ATMFECHA
                ",
                [
                    ":fecha_ini" => $dia_esp . ' 00:00:00',
                    ":fecha_fin" => $dia_esp . ' 23:59:59'
                ]
            )->fetchAll();
            $dias[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
            $dias[$key]["TOTAL_DIA"] = $totales_ventas_dia;
        }
        $response["data"]["DIAS"] = $dias;
    } else if($rango == "s"){
        $semanas = $database_super_soya->query(
            "SELECT WEEK(ATMFECHA) AS ATMFECHA
            FROM FMovArTi
            WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
            GROUP BY WEEK(ATMFECHA) ORDER BY WEEK(ATMFECHA)",
            [
                ":fecha_ini" => $fecha_ini . ' 00:00:00',
                ":fecha_fin" => $fecha_fin . ' 23:59:59'
            ]
        )->fetchAll();
        foreach($semanas as $key => $semana){
            $semana_esp = $semana["ATMFECHA"];
            $cantidades_tienda_ventas = $database_super_soya->query(
                "SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
                FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
                WHERE WEEK(ATMFECHA) = :semana AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY FMovArTi.TCLAVE, WEEK(ATMFECHA) ORDER BY WEEK(ATMFECHA), TNOMBRE",
                [
                    ":semana" => $semana_esp,
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $totales_ventas_semana = $database_super_soya->query(
                "SELECT WEEK(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
                FROM FMovArTi 
                WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY WEEK(ATMFECHA)",
                [
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $semanas[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
            $semanas[$key]["TOTAL_DIA"] = $totales_ventas_semana;
        }
        $response["data"]["DIAS"] = $semanas;
    } else if($rango == "m"){
        $meses = $database_super_soya->query(
            "SELECT MONTH(ATMFECHA) AS ATMFECHA
            FROM FMovArTi
            WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
            GROUP BY MONTH(ATMFECHA) ORDER BY MONTH(ATMFECHA)",
            [
                ":fecha_ini" => $fecha_ini . ' 00:00:00',
                ":fecha_fin" => $fecha_fin . ' 23:59:59'
            ]
        )->fetchAll();
        foreach($meses as $key => $mes){
            $mes_esp = $mes["ATMFECHA"];
            $cantidades_tienda_ventas = $database_super_soya->query(
                "SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
                FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
                WHERE MONTH(ATMFECHA) = :mes AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY FMovArTi.TCLAVE, MONTH(ATMFECHA) ORDER BY MONTH(ATMFECHA), TNOMBRE",
                [
                    ":mes" => $mes_esp,
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $totales_ventas_mes = $database_super_soya->query(
                "SELECT MONTH(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
                FROM FMovArTi
                WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY MONTH(ATMFECHA)",
                [
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $meses[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
            $meses[$key]["TOTAL_DIA"] = $totales_ventas_mes;
        }
        $response["data"]["DIAS"] = $meses;
    } else if($rango == "a"){
        $years = $database_super_soya->query(
            "SELECT YEAR(ATMFECHA) AS ATMFECHA
            FROM FMovArTi
            WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
            GROUP BY YEAR(ATMFECHA) ORDER BY YEAR(ATMFECHA)",
            [
                ":fecha_ini" => $fecha_ini . ' 00:00:00',
                ":fecha_fin" => $fecha_fin . ' 23:59:59'
            ]
        )->fetchAll();
        foreach($years as $key => $year){
            $year_esp = $year["ATMFECHA"];
            $cantidades_tienda_ventas = $database_super_soya->query(
                "SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
                FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE
                WHERE YEAR(ATMFECHA) = :anio AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY FMovArTi.TCLAVE, YEAR(ATMFECHA) ORDER BY YEAR(ATMFECHA), TNOMBRE",
                [
                    ":anio" => $year_esp,
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $totales_ventas_a = $database_super_soya->query(
                "SELECT YEAR(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
                FROM FMovArTi
                WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
                GROUP BY YEAR(ATMFECHA)",
                [
                    ":fecha_ini" => $fecha_ini . ' 00:00:00',
                    ":fecha_fin" => $fecha_fin . ' 23:59:59'
                ]
            )->fetchAll();
            $years[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
            $years[$key]["TOTAL_DIA"] = $totales_ventas_a;
        }
        $response["data"]["DIAS"] = $years;
    }
    foreach($tiendas as $key1 => $tienda){
        $id_tienda = $tienda["TCLAVE"];
        $cantidades_totales_tienda = $database_super_soya->query(
            "SELECT TCLAVE, SUM(-ATMCANT) AS TOTAL_TOTAL_CANTIDAD, SUM(-ATMVENTA) AS TOTAL_TOTAL_PRECIO
            FROM FMovArTi
            WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :t_clave
            GROUP BY TCLAVE
            ",
            [
                ":fecha_ini" => $fecha_ini . ' 00:00:00',
                ":fecha_fin" => $fecha_fin . ' 23:59:59',
                ":t_clave" => $id_tienda
            ]
        )->fetchAll();
        $tiendas[$key1]["TOTALES"] = $cantidades_totales_tienda;
    }
    $sumatorias_totales_total = $database_super_soya->query(
        "SELECT 0, SUM(-ATMCANT) AS TOTAL_TOTALES_CANTIDAD, SUM(-ATMVENTA) AS TOTAL_TOTALES_PRECIO
        FROM FMovArTi
        WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
        ",
        [
            ":fecha_ini" => $fecha_ini . ' 00:00:00',
            ":fecha_fin" => $fecha_fin . ' 23:59:59'
        ]
    )->fetchAll();
    $response["data"]["TIENDAS"] = $tiendas;

    $response["data"]["SUMATORIAS"] = $sumatorias_totales_total;
    print_r(json_encode($response));
}, $entidad."get_totales_cantidad_tienda_detallada");

// ================  GET VENTAS DE PRODUCTO ================= 
$router->map( 'GET', "$entidad/ventas_de_producto/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$producto = $_REQUEST["producto"];
	$rango = $_REQUEST["rango"];
	$desde = $_REQUEST["fecha_ini"];
	$hasta = $_REQUEST["fecha_fin"];
	
	
	$sucursales = $database_super_soya->query(
		"SELECT TCLAVE AS ID, TNOMBRE AS NOMBRE FROM FTiendas ORDER BY TNOMBRE;"
	)->fetchAll(PDO::FETCH_ASSOC);

	$unidad_y_valor_de_rango_por_tienda = array();

	$ventas_por_rango = array();
	$range = array();
	$fechas = array();
	$ventas_totales_rango_unidad = array();
	$ventas_totales_rango_valor = array();

	$total_total_unidades = 0;
	$total_total_valor = 0;
	
	$hola = $database_super_soya -> query("SET SESSION lc_time_names = 'es_MX';");
	if($rango == "s"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%v %y') AS SEMANA FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%v %y');"
				)->fetchAll(PDO::FETCH_ASSOC);

			foreach($ventas_por_rango[$id_sucursal] as $key2 => $semana ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$semana[SEMANA]] = $semana;
				if(!in_array($semana[SEMANA], $range, true)){
					array_push($range, $semana[SEMANA]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		foreach($range as $key3 => $valor_semana){
			$ventas_totales_rango_unidad[$valor_semana] = 0;
			$ventas_totales_rango_valor[$valor_semana] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_semana){
				$ventas_totales_rango_unidad[$valor_semana] = $ventas_totales_rango_unidad[$valor_semana] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_semana]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_semana] = $ventas_totales_rango_valor[$valor_semana] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_semana]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "m"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%M %y') AS MES FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%M %y');"
				)->fetchAll(PDO::FETCH_ASSOC);
			
			foreach($ventas_por_rango[$id_sucursal] as $key2 => $mes ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$mes[MES]] = $mes;
				if(!in_array($mes[MES], $range, true)){
					array_push($range, $mes[MES]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		foreach($range as $key3 => $valor_mes){
			$ventas_totales_rango_unidad[$valor_mes] = 0;
			$ventas_totales_rango_valor[$valor_mes] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_mes){
				$ventas_totales_rango_unidad[$valor_mes] = $ventas_totales_rango_unidad[$valor_mes] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_mes]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_mes] = $ventas_totales_rango_valor[$valor_mes] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_mes]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "a"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%Y') AS AYEAR FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%Y');"
				)->fetchAll(PDO::FETCH_ASSOC);
			
			foreach($ventas_por_rango[$id_sucursal] as $key2 => $yeear ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$yeear[AYEAR]] = $yeear;
				if(!in_array($yeear[AYEAR], $range, true)){
					array_push($range, $yeear[AYEAR]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		sort($range, SORT_NUMERIC);
		foreach($range as $key3 => $valor_year){
			$ventas_totales_rango_unidad[$valor_year] = 0;
			$ventas_totales_rango_valor[$valor_year] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_year){
				$ventas_totales_rango_unidad[$valor_year] = $ventas_totales_rango_unidad[$valor_year] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_year]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_year] = $ventas_totales_rango_valor[$valor_year] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_year]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "d"){
		$fechas = $database_super_soya->query(
			"SELECT DISTINCT(ATMFECHA) AS FECHA, DATE_FORMAT(ATMFECHA, '%Y %M %d') AS DIA FROM FMovArTi WHERE ICLAVE = :producto AND ATMDESC = 'VT' AND ATMFECHA BETWEEN :inicio AND :fin ORDER BY ATMFECHA DESC",
			[
				":producto" => $producto,
				":inicio" => $desde,
				":fin" => $hasta
			]
		)->fetchAll();
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%Y %M %d') AS DIA FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%M %d'), DAY(`ATMFECHA`), MONTH(`ATMFECHA`) ORDER BY  MONTH(`ATMFECHA`);"
				)->fetchAll(PDO::FETCH_ASSOC);

			foreach($ventas_por_rango[$id_sucursal] as $key2 => $dia ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$dia[DIA]] = $dia;
				$day = $dia[DIA];
				if(!in_array($day, $range, true)){
					array_push($range, $day);
				}
			}
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		sort($range, SORT_REGULAR);
		foreach($range as $key3 => $valor_dia){
			$ventas_totales_rango_unidad[$valor_dia] = 0;
			$ventas_totales_rango_valor[$valor_dia] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_dia){
				$ventas_totales_rango_unidad[$valor_dia] = $ventas_totales_rango_unidad[$valor_dia] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_dia]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_dia] = $ventas_totales_rango_valor[$valor_dia] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_dia]["TOTAL_RANGO_VALOR"];
			}
		}
	}
	$last=$database_super_soya->last();
	
	$response["data"]["SUCURSALES"] = $sucursales;
	$response["data"]["SUCURSAL_TOTAL_UNIDADES"] = $total_total_unidades;
	$response["data"]["SUCURSAL_TOTAL_VALOR"] = $total_total_valor;
	$response["data"]["RANGOS"] = $range;
	$response["data"]["RANGOSS"] = $fechas;
	$response["data"]["VENTAS_RANGO_TIENDA"] = $unidad_y_valor_de_rango_por_tienda;
	$response["data"]["TOTAL_RANGO_UNIDADES"] = $ventas_totales_rango_unidad;
	$response["data"]["TOTAL_RANGO_VALORES"] = $ventas_totales_rango_valor;
	$response["data"]["LAST"] = $last;
	$response["data"]["rango"] = $rango;
	print_r(json_encode($response));
}, $entidad."_get_ventas_producto");

//=============================== GET NOMBRE TIENDA CON ID ============================
$router->map('GET',"$entidad/tienda_nombre/with_id/", function(){
	global $database_super_soya;
	$response = $database_super_soya->select("FTiendas",["TNOMBRE"],["TCLAVE" => $_REQUEST['id']]);
	print_r(json_encode($response));
}, $entidad."get_nombre_tienda_with_id");

$router->map('GET',"$entidad/tienda_info", function() {
	global $database_super_soya;
	$response = $database_super_soya->select("FTiendas",["TCLAVE", "TNOMBRE"]);
	print_r(json_encode($response));

}, $entidad."get_clave_tienda");

//============================== GET CANTIDADES SINGLE VENTA TIENDA P REPORTE ================
$router->map('GET',"$entidad/total/cantidad_costo_single/tienda/", function(){
	global $database, $database_super_soya;
	$fecha_ini = $_REQUEST["fi"];
	$fecha_fin = $_REQUEST["ff"];
	$id_tienda = $_REQUEST["id_t"];
	$cantidades_tienda_ventas = $database_super_soya->query(
		"SELECT 0, FORMAT(SUM(importe_total),2) AS VENTA_C_IMP, FORMAT(SUM(importe_ieps),2) AS IEPS, FORMAT(SUM(importe_iva),2) AS IVA, SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_S_IMP, 
		COUNT(importe_total) AS MOVIMIENTOS, FORMAT(AVG(importe_total),2) AS TICKET_PROM
		FROM pv_movimientos_enc
		WHERE pv_movimientos_enc.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
		AND pv_movimientos_enc.tclave = :id_tienda AND pv_movimientos_enc.atmdesc = 'VT'
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$cantidades_tienda_costo = $database_super_soya->query(
		"SELECT 0, SUM(-FMovArTi.atmcosto) AS COSTO
		FROM FMovArTi
		WHERE FMovArTi.atmfecha BETWEEN :fecha_ini AND :fecha_fin 
		AND FMovArTi.tclave = :id_tienda AND ATMDESC = 'VT'
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$cantidades_devoluciones = $database_super_soya->query(
		"SELECT 0, FORMAT(SUM(FMovArTi.ATMVENTA),2) AS DEV_C_IMP, FORMAT(SUM(FArticulos.IVENTA * FIva.IV_FACTOR),2) AS DEV_IVA, SUM(FArticulos.IVENTA * FIEps.IE_FACTOR) AS DEV_IEPS, 
		(SUM(FMovArTi.ATMVENTA) - SUM(FArticulos.IVENTA * FIva.IV_FACTOR)) AS DEV_S_IMP
		FROM FMovArTi 
		INNER JOIN FArticulos
		ON FMovArTi.ICLAVE = FArticulos.ICLAVE
		INNER JOIN FIva
		ON FArticulos.IV_CLAVE = FIva.IV_CLAVE
		INNER JOIN FIEps
		ON FArticulos.IE_CLAVE = FIEps.IE_CLAVE
		WHERE ATMDESC = 'DC' AND TCLAVE = :id_tienda AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
	$response["data"]["VENTAS"] = $cantidades_tienda_ventas;
	$response["data"]["COSTO"] = $cantidades_tienda_costo;
	$response["data"]["DEVOLUCIONES"] = $cantidades_devoluciones;
	//Get vendedores tienda
	$vendedores = $database_super_soya->query(
		"SELECT DISTINCT(ve_desc) AS NOMBRE_VENDEDOR FROM pv_movimientos_enc WHERE 
		atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
		)->fetchAll();
	foreach($vendedores as $key => $vendedor){
		$vendedorNombre = $vendedor["NOMBRE_VENDEDOR"];
		$valores = $database_super_soya->query(
			"SELECT FORMAT(AVG(importe_total),2) AS TICKET_PROM_C_IMP, FORMAT(AVG(importe_total - (importe_iva + importe_ieps)),2) AS TICKET_PROM_S_IMP, COUNT(num_ticket) AS NUM_TRANS,
			FORMAT(SUM(importe_total),2) AS VENTA_TOTAL FROM pv_movimientos_enc
			WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_desc = :vendedor AND atmdesc = 'VT';			
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59',
				":vendedor" => $vendedorNombre
			]
		)->fetchAll();
		$vendedores[$key]["VALORES"] = $valores;
	}
	$response["data"]["VENDEDORES"] = $vendedores;
	print_r(json_encode($response));
}, $entidad."get_total_cantidad_costo_single_tienda");

//============================== GET CANTIDADES SINGLE VENTA DETALLADA TIENDA P REPORTE ================
$router->map('GET', "$entidad/total/cantidad_costo_single/tienda/detallada/", function(){
	global $database, $database_super_soya;
	$fecha_ini = $_REQUEST["fi"];
	$fecha_fin = $_REQUEST["ff"];
	$id_tienda = $_REQUEST["id_t"];
	$dias = $database_super_soya->query(
		"SELECT ATMFECHA, DAY(ATMFECHA) AS DIA
		FROM FMovArTi
		WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND :id_tienda
		GROUP BY ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini,
			":fecha_fin" => $fecha_fin
		]
	)->fetchAll();
	foreach($dias as $key => $dia){
		$dia_esp = $dia["ATMFECHA"];
		$cantidades_venta_dia = $database_super_soya->query(
			"SELECT TCLAVE, ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO,
			DAY(ATMFECHA) AS DIA
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
			GROUP BY TCLAVE, ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA, TCLAVE
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $dia_esp,
				":fecha_fin" => $dia_esp
			]
		)->fetchAll();
		$totales_ventas_dia = $database_super_soya->query(
			"SELECT ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
			GROUP BY ATMFECHA
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $dia_esp,
				":fecha_fin" => $dia_esp
			]
		)->fetchAll();
		$dias[$key]["CANTIDADES"] = $cantidades_venta_dia;
		$dias[$key]["TOTAL_DIA"] = $totales_ventas_dia;
	}
	$sumatorias_totales_total = $database_super_soya->query(
		"SELECT 0, SUM(-ATMCANT) AS TOTAL_TOTALES_CANTIDAD, SUM(-ATMVENTA) AS TOTAL_TOTALES_PRECIO
		FROM FMovArTi
		WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll();
	$response["data"]["DIAS"] = $dias;
	$response["data"]["SUMATORIAS"] = $sumatorias_totales_total;
	print_r(json_encode($response));
}, $entidad."get_total_cantidad_costo_single_tienda_detallada");

//======================== PRESUPUESTOS API TIENDAS REFERENCIAS =====================
$router->map('GET', "$entidad/presupuestos/get_tiendas/", function(){
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	$fiAlt = $_REQUEST["fiAlt"];
	$ffAlt = $_REQUEST["ffAlt"];
	$mesPasado = $_REQUEST["actMonth"];
	global $database_super_soya;
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["ORDER" => "TNOMBRE"]);
	foreach($tiendas as $key => $tienda){
		$id_tienda = $tienda["TCLAVE"];
		$refBarraSImp = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')),
			(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS BARRA_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')),(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS BARRA_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_i_alt AND :fecha_f_alt AND tclave = :id_tienda AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra'))) AS BARRA_REF_S_IMP
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_i_alt" => $fiAlt . ' 00:00:00',
				":fecha_f_alt" => $ffAlt . ' 23:59:59',
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$refPisoSImp = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_clave != 5 AND ve_clave != 10),
			(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS PISO_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_clave != 5 AND ve_clave != 10),(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS PISO_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_i_alt AND :fecha_f_alt AND tclave = :id_tienda AND ve_clave != 5 AND ve_clave != 10)) AS PISO_REF_S_IMP
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_i_alt" => $fiAlt . ' 00:00:00',
				":fecha_f_alt" => $ffAlt . ' 23:59:59',
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$refTAESImp = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_desc = 'VtasTAE'),
			(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS TAE_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_desc = 'VtasTAE'),(SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS TAE_REF_S_IMP FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_i_alt AND :fecha_f_alt AND tclave = :id_tienda AND ve_desc = 'VtasTAE')) AS TAE_REF_S_IMP
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_i_alt" => $fiAlt . ' 00:00:00',
				":fecha_f_alt" => $ffAlt . ' 23:59:59',
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$impuestosRef = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda),
			(SELECT SUM(importe_iva + importe_ieps) AS IMPUESTOS_REF FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda),(SELECT SUM(importe_iva + importe_ieps) AS IMPUESTOS_REF FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_i_alt AND :fecha_f_alt AND tclave = :id_tienda)) AS IMPUESTOS_REF
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_i_alt" => $fiAlt . ' 00:00:00',
				":fecha_f_alt" => $ffAlt . ' 23:59:59',
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$numVendedores = $database_super_soya->query(
			"SELECT COUNT(VNCRNUMERO) AS TOTAL_VENDEDORES FROM FVendedores
			WHERE TCLAVE = :id_tienda AND VNCRNOMBRE != 'Vacio' AND VNCRNOMBRE != 'VtasBarra' AND VNCRNOMBRE != 'VtasDirectas' AND VNCRNOMBRE != 'VtasTAE'
			",
			[
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$barra = $database_super_soya->query(
			"SELECT pr_barra AS BARRA FROM fpresupuesto WHERE
			tclave = :id_tienda AND pr_fecha = :fecha
			",
			[
				":id_tienda" => $id_tienda,
				":fecha" => $mesPasado
			]
		)->fetchAll();
		$fecha_referencia = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda),
			(:fecha_ini),(:fecha_i_alt)) AS FECHA_REFERENCIA
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_i_alt" => $fiAlt . ' 00:00:00',
				":fecha_f_alt" => $ffAlt . ' 23:59:59',
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$tiendas[$key]["REF_BARRA_S_IMP"] = $refBarraSImp;
		$tiendas[$key]["REF_PISO_S_IMP"] = $refPisoSImp;
		$tiendas[$key]["REF_TAE_S_IMP"] = $refTAESImp;
		$tiendas[$key]["REF_IMPUESTOS"] = $impuestosRef;
		$tiendas[$key]["VENDEDORES"] = $numVendedores;
		$tiendas[$key]["T_BARRA"] = $barra;
		$tiendas[$key]["FECHA_REFERENCIA"] = $fecha_referencia;
	}
	$response["data"]["TIENDAS"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."get_presupuestos_tiendas");

//======================== CONSULTA PRESUPUESTOS API TIENDAS =====================
$router->map('GET', "$entidad/presupuestos_consulta/get_tiendas/", function(){
	$fecha = $_REQUEST["fecha"];
	global $database_super_soya;
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["ORDER" => "TNOMBRE"]);
	foreach($tiendas as $key => $tienda){
		$id_tienda = $tienda["TCLAVE"];
		$presupuestos = $database_super_soya->query(
			"SELECT FORMAT((pr_inflacion * 100),2) AS INFLACION, FORMAT((pr_crecimiento * 100),2) AS CRECIMIENTO, pr_barra AS BARRA, pr_vendedores AS VENDEDORES, pr_fecha_ref AS FECHA_REF, 
			FORMAT(pr_imp_barra_ref,2) AS BARRA_REF, FORMAT(pr_imp_piso_ref,2) AS PISO_REF, FORMAT(pr_imp_tae_ref,2) AS TAE_REF, FORMAT(pr_imp_subtotal_ref,2) AS SUBTOTAL_REF, 
			FORMAT(pr_imp_impuestos_ref,2) AS IMPUESTOS_REF, FORMAT(pr_imp_total_ref,2) AS TOTAL_REF, FORMAT(pr_imp_barra,2) BARRA_PR, FORMAT(pr_imp_piso,2) AS PISO_PR, FORMAT(pr_imp_tae,2) AS TAE_PR,
			FORMAT(pr_imp_subtotal,2) AS SUBTOTAL_PR FROM fpresupuesto WHERE pr_fecha = :fecha AND tclave = :id_tienda
			",
			[
				":id_tienda" => $id_tienda,
				":fecha" => $fecha
			]
		)->fetchAll();
		$tiendas[$key]["PRESUPUESTO"] = $presupuestos;
	}
	$response["data"]["TIENDAS"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."get_presupuestos_consulta_tiendas");

//===================== INSERTAR PRESUPUESTO TIENDAS ======================
$router->map('POST', "$entidad/insertar_presupuesto/tienda/", function(){
	global $database_super_soya;
	$json = file_get_contents("php://input"); 
	$tienda = json_decode($json);
	$response = ["response"=>"success"];
	$database_super_soya->insert("fpresupuesto",
	[
		"tclave" => $tienda->tclave,
		"pr_fecha" => $tienda->pr_fecha,
		"pr_inflacion" => $tienda->pr_inflacion,
		"pr_crecimiento" => $tienda->pr_crecimiento,
		"pr_barra" => $tienda->pr_barra,
		"pr_vendedores" => $tienda->pr_vendedores,
		"pr_imp_barra" => $tienda->pr_imp_barra,
		"pr_imp_piso" =>$tienda->pr_imp_piso,
		"pr_imp_tae" => $tienda->pr_imp_tae,
		"pr_imp_subtotal" => $tienda->pr_imp_subtotal,
		"pr_imp_barra_ref" => $tienda->pr_imp_barra_ref,
		"pr_imp_piso_ref" => $tienda->pr_imp_piso_ref,
		"pr_imp_tae_ref" => $tienda->pr_imp_tae_ref,
		"pr_imp_subtotal_ref" => $tienda->pr_imp_subtotal_ref,
		"pr_imp_impuestos_ref" => $tienda->pr_imp_impuestos_ref,
		"pr_imp_total_ref" => $tienda->pr_imp_total_ref,
		"pr_fecha_ref" => $tienda->pr_fecha_ref
	]);
	if($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad."insertar_presupuesto_tienda");

//=============== CONSULTAR SEMAFORO VENTAS ============================
$router->map('GET', "$entidad/consultar_semaforo_ventas/", function(){
	global $database_super_soya;
	$fecha = $_REQUEST["fecha"];
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["TPRODASURTIR[!]" => 1, "TCLAVE[!]" => "51", "ORDER" => "TNOMBRE"]);
	foreach($tiendas as $key => $tienda){
		$id_tienda = $tienda["TCLAVE"];
		$numVendedores = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin),(
				SELECT COUNT(DISTINCT(ve_clave)) AS TOTAL_VENDEDORES FROM pv_movimientos_enc WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_clave != 5 AND ve_clave != 6 AND ve_clave != 10),(SELECT COUNT(DISTINCT(ve_clave)) AS TOTAL_VENDEDORES FROM pv_movimientos_enc_historico WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_clave != 5 AND ve_clave != 6 AND ve_clave != 10)) AS TOTAL_VENDEDORES
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59'
			]
		)->fetchAll();
		$presupuestos = $database_super_soya->query(
			"SELECT FORMAT(pr_imp_barra,2) AS PRESUPUESTO_BARRA, FORMAT(pr_imp_piso,2) AS PRESUPUESTO_PISO, pr_imp_subtotal AS PRESUPUESTO_TOTAL FROM fpresupuesto
			WHERE tclave = :id_tienda AND pr_fecha = :fecha
			",
			[
				":id_tienda" => $id_tienda,
				":fecha" => $fecha
			]
		)->fetchAll();
		$ventas_tienda = $database_super_soya->query(
			"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin),(SELECT SUM(importe_total  - (importe_iva + importe_ieps)) AS VENTAS FROM pv_movimientos_enc WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_desc != 'VtasTAE'),(SELECT SUM(importe_total  - (importe_iva + importe_ieps)) AS VENTAS FROM pv_movimientos_enc_historico WHERE tclave = :id_tienda AND atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_desc != 'VtasTAE')) AS VENTAS
			",
			[
				":id_tienda" => $id_tienda,
				":fecha_ini" => $fi . ' 00:00:00',
				":fecha_fin" => $ff . ' 23:59:59',
			]
		)->fetchAll();
		$tiendas[$key]["VENDEDORES"] = $numVendedores;
		$tiendas[$key]["PRESUPUESTOS"] = $presupuestos;
		$tiendas[$key]["VENTAS"] = $ventas_tienda;
	}
	$ventaTotal = $database_super_soya->query(
		"SELECT IF(EXISTS(SELECT tclave FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave NOT IN (SELECT TCLAVE FROM FTiendas WHERE TPRODASURTIR = 1)),(SELECT SUM(importe_total  - (importe_iva + importe_ieps)) AS VENTAS_TOTAL FROM pv_movimientos_enc WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_desc != 'VtasTAE' AND tclave NOT IN (SELECT TCLAVE FROM FTiendas WHERE TPRODASURTIR = 1)),(SELECT SUM(importe_total  - (importe_iva + importe_ieps)) AS VENTAS_TOTAL FROM pv_movimientos_enc_historico WHERE atmfecha BETWEEN :fecha_ini AND :fecha_fin AND ve_desc != 'VtasTAE' AND tclave NOT IN (SELECT TCLAVE FROM FTiendas WHERE TPRODASURTIR = 1))) AS VENTAS_TOTAL
		",
		[
			":fecha_ini" => $fi . ' 00:00:00',
			":fecha_fin" => $ff . ' 23:59:59',
		]
	)->fetchAll();
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["TOTAL"] = $ventaTotal;
	print_r(json_encode($response));
}, $entidad."consultar_semaforo_ventas");

//============================== GET COMISIONES VENTAS VENDEDORES ================
$router->map('GET', "$entidad/comisiones/vendedores/ventas/", function(){
	global $database_super_soya;

	if(!isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === ""
	|| !isset($_REQUEST["anio"]) || $_REQUEST["anio"] === ""
	|| !isset($_REQUEST["mes"]) || $_REQUEST["mes"] === "") {
		$response = ["response" => "error", "message" => "Faltan uno o más parámetros"];
		print_r(json_encode($response));
		die();
	}

	$tienda = $_REQUEST["tienda"];
	$anio = $_REQUEST["anio"];
	$mes = $_REQUEST["mes"];

	$ts = mktime(0,0,0,$mes,1,$anio);

	$fecha_ini = date("Y-m-d", $ts).' 00:00:00';
	$fecha_fin = date("Y-m-t", $ts).' 23:59:59';

	$res = $database_super_soya->select(
		"pv_movimientos_enc",
		//joins
		[ 
			"[><]FVendedores" => ["ve_clave" => "VNCRNUMERO", "tclave" => "TCLAVE"],
			"[><]fvendedores_ext" => ["ve_clave" => "vncrnumero", "tclave" => "tclave"],
		],
		//columnas
		[
			"pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave", "fvendedores_ext.int_1",
			"VENDEDOR" => Medoo\Medoo::raw('CONCAT(FVendedores.VNCRNOMBRE, \' \', fvendedores_ext.vch_1)'),
			"NUMERO_VENTAS" => Medoo\Medoo::raw('COUNT(pv_movimientos_enc.importe_total)'),
			"VENTA_SIN_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total - pv_movimientos_enc.importe_iva - pv_movimientos_enc.importe_ieps)'),
			"VENTA_CON_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total)'),
		],
		//where
		[
			"FVendedores.VNCRNOMBRE[!]" => "VtasTAE", //investigar si de verdad no se ocupa

			"pv_movimientos_enc.fecha[<>]" => [$fecha_ini, $fecha_fin],
			"pv_movimientos_enc.tclave" => $tienda,
			"GROUP" => ["pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave"]
		]
	);

	//ajustes
	$total_sin_impuesto = 0;
	foreach($res as $vendedor) {
		$total_sin_impuesto += $vendedor["VENTA_SIN_IMPUESTO"];
	}

	$extra["FECHA_INICIO"] = date("d/m/Y", $ts);
	$extra["FECHA_FIN"] = date("t/m/Y", $ts);
	$extra["TOTAL_SIN_IMPUESTO"] = $total_sin_impuesto;

	$response = ["response" => "success", "message" => "datos obtenidos", "data" => $res, "extra" => $extra, /* "query" => $database_super_soya->last() */];
	print_r(json_encode($response));

}, $entidad."_get_comisiones_ventas_vendedores");

//============================== GET COMISIONES VENTAS GERENTES Y SUBGERENTES ================
$router->map('GET', "$entidad/comisiones/gerentes/ventas/", function(){
	global $database_super_soya;

	if(!isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === ""
	|| !isset($_REQUEST["anio"]) || $_REQUEST["anio"] === ""
	|| !isset($_REQUEST["mes"]) || $_REQUEST["mes"] === ""
	) {
		$response = ["response" => "error", "message" => "Faltan uno o más parámetros"];
		print_r(json_encode($response));
		die();
	}

	$tienda = $_REQUEST["tienda"];
	$anio = $_REQUEST["anio"];
	$mes = $_REQUEST["mes"];

	$ts = mktime(0,0,0,$mes,1,$anio);

	$fecha_ini = date("Y-m-d", $ts);

	$res = $database_super_soya->select(
		"Fpersonaltda",
		//joins
		/* [ 

		], */
		//columnas
		[
			"tclave", "emp_clave", "emp_numnoi",
			"EMPLEADO" => Medoo\Medoo::raw('CONCAT(<emp_nombre>, \' \', <emp_apellidos>)'),
		],
		//where
		[
			//"FVendedores.VNCRNOMBRE[!]" => "VtasTAE", //investigar si de verdad no se ocupa

			//"pv_movimientos_enc.fecha[<>]" => [$fecha_ini, $fecha_fin],
			"tclave" => $tienda,
		]
	);

	$extra["TIENDA"] = $database_super_soya->get("FTiendas", ["TCLAVE", "TNOMBRE"], ["TCLAVE" => $tienda]);
	$extra["PRESUPUESTO"] = $database_super_soya->get("fpresupuesto", ["tclave", "pr_imp_subtotal"], ["tclave" => $tienda, "pr_fecha" => $fecha_ini]);

	$response = ["response" => "success", "message" => "datos obtenidos", "data" => $res, "extra" => $extra/* "query" => $database_super_soya->last() */];
	print_r(json_encode($response));

}, $entidad."_get_comisiones_ventas_gerentes");

//==================== GET TIENDAS ORDENADAS ALFABETICAMENTE ============================
$router->map('GET',"$entidad/get_tiendas_nombres_alf/", function(){
	global $database_super_soya;
	$response = ["message" => "success","data" => $tiendas = $database_super_soya->query("SELECT TCLAVE,TNOMBRE FROM CLEVER_SUPERSOYA.FTiendas WHERE  TDATOSARRENDADOR=1 AND TPRODASURTIR>0 ORDER BY TNOMBRE")->fetchAll()];
	//query("SELECT TCLAVE, TNOMBRE FROM CLEVER_SUPERSOYA.FTiendas WHERE  TDATOSARRENDADOR=1 AND TPRODASURTIR=1 ORDER BY TNOMBRE")
	//select("FTiendas",["TCLAVE", "TNOMBRE"],["ORDER" => "TNOMBRE"], ["TDATOSARRENDADOR"=>0],["TPRODASURTIR"=>0])

	print_r(json_encode($response));
}, $entidad."get_tiendas_nombres_alf");

//=========== GET VENTAS POR DIA POR VENDEDOR PARA PRESUPUESTO VENDEDOR =================
$router->map('GET', "$entidad/get_ventas/vendedor/por_dia/", function(){
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	$id_tienda = $_REQUEST["id_tienda"];
	global $database_super_soya;
	$lang = $database_super_soya->query("SET lc_time_names = 'es_MX';");
	$presupuestoTienda = $database_super_soya->query(
		"SELECT pr_imp_subtotal AS PRESUPUESTO_TIENDA FROM fpresupuesto WHERE tclave = :id_tienda AND pr_fecha = :fecha_ini
		",
		[
			":id_tienda" => $id_tienda,
			":fecha_ini" => $fi
		]
	)->fetchAll();
	if($fi >= "2021-01-01"){
		$vendedores = $database_super_soya->query(
			"SELECT DISTINCT(ve_desc) AS VENDEDOR_NOMBRE FROM pv_movimientos_enc WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_desc != 'VtasTAE' AND ve_desc != 'VtasDirectas' AND ve_desc != 'Vtas Barra' AND ve_desc != 'VtasBarra'
			",
			[
				":fecha_ini" => $fi . " 00:00:00",
				":fecha_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$dias = $database_super_soya->query(
			"SELECT FECHA, DAYNAME(FECHA) AS NOMBRE_DIA FROM pv_movimientos_enc WHERE
			ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND TCLAVE = :id_tienda 
			GROUP BY FECHA, DAY(FECHA) ORDER BY FECHA
			",
			[
				":fecha_ini" => $fi . " 00:00:00",
				":fecha_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		foreach($dias as $key => $dia){
			$dia_esp = $dia["FECHA"];
			foreach($vendedores as $key1 => $vendedor){
				$nombreVend = $vendedor["VENDEDOR_NOMBRE"];
				$ventasByVendedor = $database_super_soya->query(
					"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS FROM pv_movimientos_enc WHERE
					tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = :vendedor
					",
					[
						":dia_ini" => $dia_esp . " 00:00:00",
						":dia_fin" => $dia_esp . " 23:59:59",
						":vendedor" => $nombreVend,
						":id_tienda" => $id_tienda
					]
				)->fetchAll();
				$dias[$key]["VENTAS_VENDEDORES_DIA"][$key1] = $ventasByVendedor;
			}
			$ventaDirectas = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_DIRECTAS FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasDirectas'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventasBarra = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_BARRA FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventasTAE = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TAE FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasTAE'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaDentroPresupuesto = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_DENTRO_PRESUPUESTO FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc != 'VtasTAE'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaSubtotal = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_SUBTOTAL FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaImpuestos = $database_super_soya->query(
				"SELECT SUM(importe_iva + importe_ieps) AS VENTA_IMPUESTOS FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaTotal = $database_super_soya->query(
				"SELECT SUM(importe_total) AS VENTA_TOTAL FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$dias[$key]["VENTAS_DIRECTAS_DIA"] = $ventaDirectas;
			$dias[$key]["VENTAS_BARRA_DIA"] = $ventasBarra;
			$dias[$key]["VENTAS_TAE_DIA"] = $ventasTAE;
			$dias[$key]["VENTA_DENTRO_PRESUPUESTO"] = $ventaDentroPresupuesto;
			$dias[$key]["VENTA_SUBTOTAL"] = $ventaSubtotal;
			$dias[$key]["VENTA_IMPUESTOS"] = $ventaImpuestos;
			$dias[$key]["VENTA_TOTAL"] = $ventaTotal;
		}
		$totalesVtasDirectas = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_DIRECTAS FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasDirectas'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasBarra = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_BARRA FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasDentroPresupuesto = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_DENTRO_PRESUPUESTO FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc != 'VtasTAE'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasTAE = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TAE FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasTAE'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasSubtotal = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_SUBTOTAL FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasImpuestos = $database_super_soya->query(
			"SELECT SUM(importe_iva + importe_ieps) AS VENTA_IMPUESTOS FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasTotal = $database_super_soya->query(
			"SELECT SUM(importe_total) AS VENTA_TOTAL FROM pv_movimientos_enc WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVentas = ["TOTAL_VENTA_DIRECTA"=>$totalesVtasDirectas, "TOTAL_VENTA_BARRA"=>$totalesVtasBarra, "TOTAL_VENTA_DENTRO_PRESUPUESTO"=>$totalesVtasDentroPresupuesto, "TOTAL_VENTA_TAE"=>$totalesVtasTAE, "TOTAL_VENTA_SUBTOTAL"=>$totalesVtasSubtotal, "TOTAL_VENTA_IMPUESTOS"=>$totalesVtasImpuestos, "TOTAL_VENTA_TOTAL"=>$totalesVtasTotal];
		$totalVendedores = [];
		foreach($vendedores as $keyv => $vendedor){
			$nombreVend = $vendedor["VENDEDOR_NOMBRE"];
			$ventasByVendedorTotal = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TOTAL FROM pv_movimientos_enc WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = :vendedor
				",
				[
					":dia_ini" => $fi . " 00:00:00",
					":dia_fin" => $ff . " 23:59:59",
					":vendedor" => $nombreVend,
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totalVendedores[$keyv]["TOTAL_VENDEDOR"] = $ventasByVendedorTotal;
		}
	}else{
		$vendedores = $database_super_soya->query(
			"SELECT DISTINCT(ve_desc) AS VENDEDOR_NOMBRE FROM pv_movimientos_enc_historico WHERE
			atmfecha BETWEEN :fecha_ini AND :fecha_fin AND tclave = :id_tienda AND ve_desc != 'VtasTAE' AND ve_desc != 'VtasDirectas' AND ve_desc != 'Vtas Barra' AND ve_desc != 'VtasBarra'
			",
			[
				":fecha_ini" => $fi . " 00:00:00",
				":fecha_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$dias = $database_super_soya->query(
			"SELECT FECHA, DAYNAME(FECHA) AS NOMBRE_DIA FROM pv_movimientos_enc_historico WHERE
			ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND TCLAVE = :id_tienda 
			GROUP BY FECHA, DAY(FECHA) ORDER BY FECHA
			",
			[
				":fecha_ini" => $fi . " 00:00:00",
				":fecha_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		foreach($dias as $key => $dia){
			$dia_esp = $dia["FECHA"];
			foreach($vendedores as $key1 => $vendedor){
				$nombreVend = $vendedor["VENDEDOR_NOMBRE"];
				$ventasByVendedor = $database_super_soya->query(
					"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS FROM pv_movimientos_enc_historico WHERE
					tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = :vendedor
					",
					[
						":dia_ini" => $dia_esp . " 00:00:00",
						":dia_fin" => $dia_esp . " 23:59:59",
						":vendedor" => $nombreVend,
						":id_tienda" => $id_tienda
					]
				)->fetchAll();
				$dias[$key]["VENTAS_VENDEDORES_DIA"][$key1] = $ventasByVendedor;
			}
			$ventaDirectas = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_DIRECTAS FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasDirectas'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventasBarra = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_BARRA FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventasTAE = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TAE FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasTAE'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaDentroPresupuesto = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_DENTRO_PRESUPUESTO FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc != 'VtasTAE'
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaSubtotal = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_SUBTOTAL FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaImpuestos = $database_super_soya->query(
				"SELECT SUM(importe_iva + importe_ieps) AS VENTA_IMPUESTOS FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$ventaTotal = $database_super_soya->query(
				"SELECT SUM(importe_total) AS VENTA_TOTAL FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
				",
				[
					":dia_ini" => $dia_esp . " 00:00:00",
					":dia_fin" => $dia_esp . " 23:59:59",
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$dias[$key]["VENTAS_DIRECTAS_DIA"] = $ventaDirectas;
			$dias[$key]["VENTAS_BARRA_DIA"] = $ventasBarra;
			$dias[$key]["VENTAS_TAE_DIA"] = $ventasTAE;
			$dias[$key]["VENTA_DENTRO_PRESUPUESTO"] = $ventaDentroPresupuesto;
			$dias[$key]["VENTA_SUBTOTAL"] = $ventaSubtotal;
			$dias[$key]["VENTA_IMPUESTOS"] = $ventaImpuestos;
			$dias[$key]["VENTA_TOTAL"] = $ventaTotal;
		}
		$totalesVtasDirectas = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_DIRECTAS FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasDirectas'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasBarra = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_BARRA FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND (ve_desc = 'VtasBarra' OR ve_desc = 'Vtas Barra')
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasDentroPresupuesto = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_DENTRO_PRESUPUESTO FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc != 'VtasTAE'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasTAE = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TAE FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = 'VtasTAE'
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasSubtotal = $database_super_soya->query(
			"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTA_SUBTOTAL FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasImpuestos = $database_super_soya->query(
			"SELECT SUM(importe_iva + importe_ieps) AS VENTA_IMPUESTOS FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVtasTotal = $database_super_soya->query(
			"SELECT SUM(importe_total) AS VENTA_TOTAL FROM pv_movimientos_enc_historico WHERE
			tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin
			",
			[
				":dia_ini" => $fi . " 00:00:00",
				":dia_fin" => $ff . " 23:59:59",
				":id_tienda" => $id_tienda
			]
		)->fetchAll();
		$totalesVentas = ["TOTAL_VENTA_DIRECTA"=>$totalesVtasDirectas, "TOTAL_VENTA_BARRA"=>$totalesVtasBarra, "TOTAL_VENTA_DENTRO_PRESUPUESTO"=>$totalesVtasDentroPresupuesto, "TOTAL_VENTA_TAE"=>$totalesVtasTAE, "TOTAL_VENTA_SUBTOTAL"=>$totalesVtasSubtotal, "TOTAL_VENTA_IMPUESTOS"=>$totalesVtasImpuestos, "TOTAL_VENTA_TOTAL"=>$totalesVtasTotal];
		$totalVendedores = [];
		foreach($vendedores as $keyv => $vendedor){
			$nombreVend = $vendedor["VENDEDOR_NOMBRE"];
			$ventasByVendedorTotal = $database_super_soya->query(
				"SELECT SUM(importe_total - (importe_iva + importe_ieps)) AS VENTAS_TOTAL FROM pv_movimientos_enc_historico WHERE
				tclave = :id_tienda AND atmfecha BETWEEN :dia_ini AND :dia_fin AND ve_desc = :vendedor
				",
				[
					":dia_ini" => $fi . " 00:00:00",
					":dia_fin" => $ff . " 23:59:59",
					":vendedor" => $nombreVend,
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totalVendedores[$keyv]["TOTAL_VENDEDOR"] = $ventasByVendedorTotal;
		}
	}
	$response["data"]["DIAS"] = $dias;
	$response["data"]["VENDEDORES"] = $vendedores;
	$response["data"]["PRESUPUESTO_TIENDA"] = $presupuestoTienda;
	$response["data"]["TOTAL_VENDEDORES"] = $totalVendedores;
	$response["data"]["TOTALES"] = $totalesVentas;
	print_r(json_encode($response));
}, $entidad."get_ventas_vendedor_por_dia");

//============================== GET COMISIONES VENTAS VENDEDORES ================
$router->map('GET', "$entidad/comisiones/ventas/", function(){
	global $database_super_soya;
	//validaciones
	if(!isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === ""
	|| !isset($_REQUEST["anio"]) || $_REQUEST["anio"] === ""
	|| !isset($_REQUEST["mes"]) || $_REQUEST["mes"] === ""
	|| !isset($_REQUEST["quincena"]) || $_REQUEST["quincena"] === "") {
		$response = ["response" => "error", "message" => "Faltan uno o más parámetros"];
		print_r(json_encode($response));
		die();
	}
	$tienda = $_REQUEST["tienda"];
	$anio = $_REQUEST["anio"];
	$mes = $_REQUEST["mes"];
	$quincena = $_REQUEST["quincena"];

	$inicio_mes = mktime(0,0,0,$mes,1,$anio);
	$fecha_ini = date("Y-m-d", $inicio_mes).' 00:00:00';
	//inicio de mes
	$extra["FECHA_INICIO"] = date("d/m/Y", $inicio_mes);
	if($mes === "2")
		$mitad_mes = mktime(0,0,0,$mes,14,$anio);
	else
		$mitad_mes = mktime(0,0,0,$mes,15,$anio);
	//mitad/fin de mes
	if( $quincena  === "1") {
		$fecha_fin = date("Y-m-d", $mitad_mes).' 23:59:59';
		$extra["FECHA_FIN"] = date("d/m/Y", $mitad_mes);
	}
	else {	
		$fecha_fin = date("Y-m-t", $inicio_mes).' 23:59:59';
		$extra["FECHA_FIN"] = date("t/m/Y", $inicio_mes);
	}
	$extra["QUINCENA"] = $quincena;

	//obtención de las ventas para el adelanto para 2da quincena
	$vendedores_adelanto = $database_super_soya->select("pv_movimientos_enc",
		[//joins
			"[><]FVendedores" => ["ve_clave" => "VNCRNUMERO", "tclave" => "TCLAVE"],
			"[><]fvendedores_ext" => ["ve_clave" => "vncrnumero", "tclave" => "tclave"],
		],
		[//columnas
			"pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave", "fvendedores_ext.int_1 (NUMNOI)",
			"VENTA_SIN_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total - pv_movimientos_enc.importe_iva - pv_movimientos_enc.importe_ieps)'),
		],
		[//where
			"FVendedores.VNCRNOMBRE[!] #uno" => "VtasTAE", //filtrando VtasTAE, Vacio parec ocuparse
			//"FVendedores.VNCRNOMBRE[!] #dos" => "Vacio",

			"pv_movimientos_enc.fecha[<>]" => [$fecha_ini, date("Y-m-d", $mitad_mes).' 23:59:59'],
			"pv_movimientos_enc.tclave" => $tienda,
			"GROUP" => ["pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave"],
		]
	);
	//$extra["LAST_ADELANTO"] = $database_super_soya->last();
	//obtención de las ventas para ambas quincenas
	$vendedores = $database_super_soya->select("pv_movimientos_enc",
		[//joins
			"[><]FVendedores" => ["ve_clave" => "VNCRNUMERO", "tclave" => "TCLAVE"],
			"[><]fvendedores_ext" => ["ve_clave" => "vncrnumero", "tclave" => "tclave"],
		],
		[//columnas
			"pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave", "fvendedores_ext.int_1 (NUMNOI)",
			"EMPLEADO" => Medoo\Medoo::raw('CONCAT(FVendedores.VNCRNOMBRE, \' \', fvendedores_ext.vch_1)'),
			"NUMERO_VENTAS" => Medoo\Medoo::raw('COUNT(pv_movimientos_enc.importe_total)'),
			"VENTA_SIN_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total - pv_movimientos_enc.importe_iva - pv_movimientos_enc.importe_ieps)'),
			"VENTA_CON_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total)'),
			"PROMEDIO_TICKET_C_IMP" => Medoo\Medoo::raw('AVG(pv_movimientos_enc.importe_total)'),
			"PROMEDIO_TICKET_S_IMP" => Medoo\Medoo::raw('AVG(pv_movimientos_enc.importe_total - (pv_movimientos_enc.importe_iva + pv_movimientos_enc.importe_ieps))'),
			"NUM_TRANS" => Medoo\Medoo::raw('COUNT(pv_movimientos_enc.num_ticket)')

		],
		[//where
			"FVendedores.VNCRNOMBRE[!] #uno" => "VtasTAE", //filtrando estos dos venderores
			//"FVendedores.VNCRNOMBRE[!] #dos" => "Vacio",

			"pv_movimientos_enc.fecha[<>]" => [$fecha_ini, $fecha_fin],
			"pv_movimientos_enc.tclave" => $tienda,
			"GROUP" => ["pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave"],
		]
	);
	//$extra["LAST"] = $database_super_soya->last();
	//obtención de gerente y subgerente
	$gerentes = $database_super_soya->select("Fpersonaltda",
		[//columnas
			"tclave", "emp_clave", "emp_numnoi (NUMNOI)",
			"EMPLEADO" => Medoo\Medoo::raw('CONCAT(<emp_nombre>, \' \', <emp_apellidos>)'),
		],
		[//where
			"tclave" => $tienda,
		]
	);
	//obtención de tienda
	$extra["TIENDA"] = $database_super_soya->get("FTiendas", ["TCLAVE", "TNOMBRE"], ["TCLAVE" => $tienda]);

	//Totales usados en otros cálculos
	$total_adelanto = 0;
	$total_sin_impuesto = 0;
	$total_vendedores = 0;

	foreach($vendedores_adelanto as $vendedor) {
		$vendedor["VENTA_SIN_IMPUESTO"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]);
		$total_adelanto += $vendedor["VENTA_SIN_IMPUESTO"];
	}
	foreach($vendedores as $vendedor) {
		$vendedor["VENTA_SIN_IMPUESTO"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]);
		$total_sin_impuesto += $vendedor["VENTA_SIN_IMPUESTO"];
		if($vendedor["NUMNOI"] != "0")
			$total_vendedores++;
	}

	//Obtención de presupuesto, porcentajes de comisión, y asignación de otras variables
	$extra["PRESUPUESTO"] = $database_super_soya->get("fpresupuesto", ["tclave", "pr_imp_subtotal"], 
	["tclave" => $tienda, "pr_fecha" => date("Y-m-d", $inicio_mes)])["pr_imp_subtotal"];
	$extra["TOTAL_SIN_IMPUESTO"] = $total_sin_impuesto;
	$extra["PORCENTAJE_CUMPL"] = $total_sin_impuesto / floatval($extra["PRESUPUESTO"]);
	$extra["PORCENTAJE_CUMPL_ESTIMADO"] = ($total_adelanto / floatval($extra["PRESUPUESTO"])) * 2;
	if( $quincena  === "1") {
		$extra["PORCENTAJE_CUMPL"] *= 2;
	}
	$vendedores_meta = floatval($extra["PRESUPUESTO"]) / $total_vendedores;

	$porcentaje_comision_adelanto = $database_super_soya->select("comisionesxtda_nva", ["[>]comisiones_cat_nva" => "com_id"], 
		["comision_vendedor", "comision_subgerente", "comision_gerente", "com_descripcion"],
		
		Medoo\Medoo::raw("WHERE <tclave> = :tclave AND :cumplimiento BETWEEN <porcentaje_vta_ini> AND <porcentaje_vta_fin>", 
		[":tclave" => $tienda, ":cumplimiento" => $extra["PORCENTAJE_CUMPL_ESTIMADO"] ] )
		
	)[0];
	$porcentaje_comision = $database_super_soya->select("comisionesxtda_nva", ["[>]comisiones_cat_nva" => "com_id"], 
		["comision_vendedor", "comision_subgerente", "comision_gerente", "com_descripcion"],

		Medoo\Medoo::raw("WHERE <tclave> = :tclave AND :cumplimiento BETWEEN <porcentaje_vta_ini> AND <porcentaje_vta_fin>", 
		[":tclave" => $tienda, ":cumplimiento" => $extra["PORCENTAJE_CUMPL"] ] )

	)[0];
	//$extra["porcentaje"] = $porcentaje_comision;
	//$extra["porcentaje_adelanto"] = $porcentaje_comision_adelanto;

	//Variables a retornar adicionales
	$extra["TOTAL"]["VENDEDORES"]["COM_MENSUAL"] = 0;
	$extra["TOTAL"]["VENDEDORES"]["ADELANTO_COM"] = 0;
	$extra["TOTAL"]["VENDEDORES"]["COM_RESTANTE"] = 0;
	$extra["TOTAL"]["GERENTES"]["COM_MENSUAL"] = 0;
	$extra["TOTAL"]["GERENTES"]["ADELANTO_COM"] = 0;
	$extra["TOTAL"]["GERENTES"]["COM_RESTANTE"] = 0;

	//Cálculo de datos para vendedores
	foreach($vendedores as $key => $vendedor) {
		$vendedores[$key]["PORCENTAJE_VENTA"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) / $extra["TOTAL_SIN_IMPUESTO"];
		$vendedores[$key]["PORCENTAJE_CUMPL"] = 0;
		$vendedores[$key]["PORCENTAJE_COM"] = 0;
		$vendedores[$key]["ADELANTO_COM"] = 0;
		if(trim($vendedores[$key]["EMPLEADO"]) != "VtasDirectas" && trim($vendedores[$key]["EMPLEADO"]) != "VtasBarra")
			$vendedores[$key]["PORCENTAJE_CUMPL"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) / $vendedores_meta;

		$key_adelanto = array_search($vendedor["NUMNOI"], array_column($vendedores_adelanto, "NUMNOI"));
		if($key_adelanto !== false) {
			$vendedores[$key]["VENTA_ADELANTO"] = floatval($vendedores_adelanto[$key_adelanto]["VENTA_SIN_IMPUESTO"]);
		}
		if(trim($vendedores[$key]["EMPLEADO"]) != "VtasDirectas" && trim($vendedores[$key]["EMPLEADO"]) != "VtasBarra")
			$vendedores[$key]["PORCENTAJE_COM"] = $porcentaje_comision["comision_vendedor"];

		if( $quincena  === "1") {
			$vendedores[$key]["ADELANTO_COM"] = $vendedores[$key]["VENTA_SIN_IMPUESTO"] * $vendedores[$key]["PORCENTAJE_COM"];
		}
		else {
			if(trim($vendedores[$key]["EMPLEADO"]) != "VtasDirectas" && trim($vendedores[$key]["EMPLEADO"]) != "VtasBarra")
				$vendedores[$key]["ADELANTO_COM"] = $vendedores[$key]["VENTA_ADELANTO"] * $porcentaje_comision_adelanto["comision_vendedor"];
		}
		if($vendedores[$key]["ADELANTO_COM"] < 0) $vendedores[$key]["ADELANTO_COM"] = 0;

		$vendedores[$key]["COM_MENSUAL"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) * $vendedores[$key]["PORCENTAJE_COM"];
		if($vendedores[$key]["COM_MENSUAL"] < 0) $vendedores[$key]["COM_MENSUAL"] = 0;

		$vendedores[$key]["COM_RESTANTE"] = $vendedores[$key]["COM_MENSUAL"] - $vendedores[$key]["ADELANTO_COM"];

		$extra["TOTAL"]["VENDEDORES"]["COM_MENSUAL"] += $vendedores[$key]["COM_MENSUAL"];
		$extra["TOTAL"]["VENDEDORES"]["ADELANTO_COM"] += $vendedores[$key]["ADELANTO_COM"];
		$extra["TOTAL"]["VENDEDORES"]["COM_RESTANTE"] += $vendedores[$key]["COM_RESTANTE"];

		//Obtener numero de productos vendidos por usuario
		// $id_vendedor = $vendedor["ve_clave"];
		// $prod_vend = $database_super_soya->select("pv_movimientos_enc", ["[><]pv_movimientos_det" => ["num_ticket" => "num_ticket"]],["NUMERO_VENTAS" => Medoo\Medoo::raw('COUNT(pv_movimientos_det.atmcant)')],["pv_movimientos_enc.ve_clave" => $id_vendedor, "pv_movimientos_enc.fecha[<>]" => [$fecha_ini, $fecha_fin], "pv_movimientos_det.tclave" => $tienda]);
		// $vendedores[$key]["NUMERO_VENTAS"] = $prod_vend;
	}
	//cálculo de datos para gerentes
	foreach($gerentes as $key => $gerente) {
		$gerentes[$key]["PORCENTAJE_VENTA"] = "";
		$gerentes[$key]["PORCENTAJE_CUMPL"] = "";
		$gerentes[$key]["NUMERO_VENTAS"] = "";
		$gerentes[$key]["VENTA_CON_IMPUESTO"] = "";
		$gerentes[$key]["VENTA_SIN_IMPUESTO"] = $extra["TOTAL_SIN_IMPUESTO"];

		$gerentes[$key]["VENTA_ADELANTO"] = $total_adelanto;

		if($gerentes[$key]["emp_clave"] == "GTE") $gerentes[$key]["PORCENTAJE_COM"] = $porcentaje_comision["comision_gerente"];
		else $gerentes[$key]["PORCENTAJE_COM"] = $porcentaje_comision["comision_subgerente"];

		if( $quincena  === "1") {
			$gerentes[$key]["ADELANTO_COM"] = $gerentes[$key]["VENTA_SIN_IMPUESTO"] * $gerentes[$key]["PORCENTAJE_COM"];
		}
		else {
			if($gerentes[$key]["emp_clave"] == "GTE") $gerentes[$key]["ADELANTO_COM"] = $gerentes[$key]["VENTA_ADELANTO"] * $porcentaje_comision_adelanto["comision_gerente"];
			else $gerentes[$key]["ADELANTO_COM"] = $gerentes[$key]["VENTA_ADELANTO"] * $porcentaje_comision_adelanto["comision_subgerente"];
		}

		$gerentes[$key]["COM_MENSUAL"] = $gerentes[$key]["VENTA_SIN_IMPUESTO"] * $gerentes[$key]["PORCENTAJE_COM"];
		$gerentes[$key]["COM_RESTANTE"] = $gerentes[$key]["COM_MENSUAL"] - $gerentes[$key]["ADELANTO_COM"];

		$extra["TOTAL"]["GERENTES"]["COM_MENSUAL"] += $gerentes[$key]["COM_MENSUAL"];
		$extra["TOTAL"]["GERENTES"]["ADELANTO_COM"] += $gerentes[$key]["ADELANTO_COM"];
		$extra["TOTAL"]["GERENTES"]["COM_RESTANTE"] += $gerentes[$key]["COM_RESTANTE"];
	}
	//Cálculo de totales generales
	$extra["TOTAL"]["COM_MENSUAL"] = $extra["TOTAL"]["VENDEDORES"]["COM_MENSUAL"] + $extra["TOTAL"]["GERENTES"]["COM_MENSUAL"];
	$extra["TOTAL"]["ADELANTO_COM"] = $extra["TOTAL"]["VENDEDORES"]["ADELANTO_COM"] + $extra["TOTAL"]["GERENTES"]["ADELANTO_COM"];
	$extra["TOTAL"]["COM_RESTANTE"] = $extra["TOTAL"]["VENDEDORES"]["COM_RESTANTE"] + $extra["TOTAL"]["GERENTES"]["COM_RESTANTE"];
	$data["VENDEDORES"] = $vendedores;
	$data["GERENTES"] = $gerentes;

	//respuesta final
	$response = ["response" => "success", "message" => "datos obtenidos", "data" => $data, "extra" => $extra, /* "query" => $query_debug */];
	print_r(json_encode($response));

}, $entidad."_get_comisiones_ventas");
//================== GET CANTIDADES POR TIENDA REPORTES DETALLADA ===========
$router->map('GET',"$entidad/totales/cantidad_tienda/detallada/grafica/", function(){
	global $database, $database_super_soya;
	$fecha_ini = $_REQUEST["fi"];
	$fecha_fin = $_REQUEST["ff"];
	$rango = $_REQUEST["rango"];
	$id_tienda = $_REQUEST["id_tienda"];
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["TCLAVE"=>$id_tienda,"ORDER" => "TNOMBRE"]);
	if($rango == "d"){
		$hola = $database_super_soya -> query("SET SESSION lc_time_names = 'es_MX';");
		$dias = $database_super_soya->query(
			"SELECT ATMFECHA, DATE_FORMAT(`ATMFECHA`, '%M %d') AS DIA
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
			GROUP BY ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA
			",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();
		foreach($dias as $key => $dia){
			$dia_esp = $dia["ATMFECHA"];
			$cantidades_tienda_ventas = $database_super_soya->query(
				"SELECT FMovArTi.TCLAVE, ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO,
				DAY(ATMFECHA) AS DIA
				FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
				WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND FMovArTi.TCLAVE = :id_tienda
				GROUP BY FMovArTi.TCLAVE, ATMFECHA, DAY(ATMFECHA) ORDER BY ATMFECHA, TNOMBRE
				",
				[
					":fecha_ini" => $dia_esp . ' 00:00:00',
					":fecha_fin" => $dia_esp . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totales_ventas_dia = $database_super_soya->query(
				"SELECT ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
				FROM FMovArTi
				WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
				GROUP BY ATMFECHA
				",
				[
					":fecha_ini" => $dia_esp . ' 00:00:00',
					":fecha_fin" => $dia_esp . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$dias[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
			$dias[$key]["TOTAL_DIA"] = $totales_ventas_dia;
		}
		$response["data"]["DIAS"] = $dias;
	} else if($rango == "s"){
		$semanas = $database_super_soya->query(
			"SELECT WEEK(ATMFECHA) AS ATMFECHA
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
			GROUP BY WEEK(ATMFECHA) ORDER BY WEEK(ATMFECHA)",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();
		foreach($semanas as $key => $semana){
			$semana_esp = $semana["ATMFECHA"];
			$cantidades_tienda_ventas = $database_super_soya->query(
				"SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
				FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
				WHERE WEEK(ATMFECHA) = :semana AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND FMovArTi.TCLAVE = :id_tienda
				GROUP BY FMovArTi.TCLAVE, WEEK(ATMFECHA) ORDER BY WEEK(ATMFECHA), TNOMBRE",
				[
					":semana" => $semana_esp,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totales_ventas_semana = $database_super_soya->query(
				"SELECT WEEK(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
				FROM FMovArTi 
				WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
				GROUP BY WEEK(ATMFECHA)",
				[
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$semanas[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
			$semanas[$key]["TOTAL_DIA"] = $totales_ventas_semana;
		}
		$response["data"]["DIAS"] = $semanas;
	} else if($rango == "m"){
		$meses = $database_super_soya->query(
			"SELECT MONTH(ATMFECHA) AS ATMFECHA
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
			GROUP BY MONTH(ATMFECHA) ORDER BY MONTH(ATMFECHA)",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();
		foreach($meses as $key => $mes){
			$mes_esp = $mes["ATMFECHA"];
			$cantidades_tienda_ventas = $database_super_soya->query(
				"SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
				FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE 
				WHERE MONTH(ATMFECHA) = :mes AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND FMovArTi.TCLAVE = :id_tienda
				GROUP BY FMovArTi.TCLAVE, MONTH(ATMFECHA) ORDER BY MONTH(ATMFECHA), TNOMBRE",
				[
					":mes" => $mes_esp,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totales_ventas_mes = $database_super_soya->query(
				"SELECT MONTH(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
				FROM FMovArTi
				WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
				GROUP BY MONTH(ATMFECHA)",
				[
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$meses[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
			$meses[$key]["TOTAL_DIA"] = $totales_ventas_mes;
		}
		$response["data"]["DIAS"] = $meses;
	} else if($rango == "a"){
		$years = $database_super_soya->query(
			"SELECT YEAR(ATMFECHA) AS ATMFECHA
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
			GROUP BY YEAR(ATMFECHA) ORDER BY YEAR(ATMFECHA)",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59'
			]
		)->fetchAll();
		foreach($years as $key => $year){
			$year_esp = $year["ATMFECHA"];
			$cantidades_tienda_ventas = $database_super_soya->query(
				"SELECT FMovArTi.TCLAVE, FORMAT(SUM(-ATMCANT),0) AS TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_PRECIO
				FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE
				WHERE YEAR(ATMFECHA) = :anio AND ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND FMovArTi.TCLAVE = :id_tienda
				GROUP BY FMovArTi.TCLAVE, YEAR(ATMFECHA) ORDER BY YEAR(ATMFECHA), TNOMBRE",
				[
					":anio" => $year_esp,
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$totales_ventas_a = $database_super_soya->query(
				"SELECT YEAR(ATMFECHA) AS ATMFECHA, FORMAT(SUM(-ATMCANT),0) AS TOTAL_TOTAL_CANTIDAD, FORMAT(SUM(-ATMVENTA),2) AS TOTAL_TOTAL_PRECIO
				FROM FMovArTi
				WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :id_tienda
				GROUP BY YEAR(ATMFECHA)",
				[
					":fecha_ini" => $fecha_ini . ' 00:00:00',
					":fecha_fin" => $fecha_fin . ' 23:59:59',
					":id_tienda" => $id_tienda
				]
			)->fetchAll();
			$years[$key]["CANTIDADES"] = $cantidades_tienda_ventas;
			$years[$key]["TOTAL_DIA"] = $totales_ventas_a;
		}
		$response["data"]["DIAS"] = $years;
	}
	/* foreach($tiendas as $key1 => $tienda){
		$id_tienda = $tienda["TCLAVE"];
		$cantidades_totales_tienda = $database_super_soya->query(
			"SELECT TCLAVE, SUM(-ATMCANT) AS TOTAL_TOTAL_CANTIDAD, SUM(-ATMVENTA) AS TOTAL_TOTAL_PRECIO
			FROM FMovArTi
			WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT' AND TCLAVE = :t_clave
			GROUP BY TCLAVE
			",
			[
				":fecha_ini" => $fecha_ini . ' 00:00:00',
				":fecha_fin" => $fecha_fin . ' 23:59:59',
				":t_clave" => $id_tienda
			]
		)->fetchAll();
		$tiendas[$key1]["TOTALES"] = $cantidades_totales_tienda;
	} */
	/* $sumatorias_totales_total = $database_super_soya->query(
		"SELECT 0, SUM(-ATMCANT) AS TOTAL_TOTALES_CANTIDAD, SUM(-ATMVENTA) AS TOTAL_TOTALES_PRECIO
		FROM FMovArTi
		WHERE ATMFECHA BETWEEN :fecha_ini AND :fecha_fin AND ATMDESC = 'VT'
		",
		[
			":fecha_ini" => $fecha_ini . ' 00:00:00',
			":fecha_fin" => $fecha_fin . ' 23:59:59'
		]
	)->fetchAll(); */
	$response["data"]["TIENDAS"] = $tiendas;
	
	/* $response["data"]["SUMATORIAS"] = $sumatorias_totales_total; */
	print_r(json_encode($response));
}, $entidad."get_totales_cantidad_tienda_detallada_grafica");


// ================  GET VENTAS DE PRODUCTO ================= 
$router->map( 'GET', "$entidad/ventas_de_producto/grafico/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$producto = $_REQUEST["producto"];
	$rango = $_REQUEST["rango"];
	$desde = $_REQUEST["fecha_ini"];
	$hasta = $_REQUEST["fecha_fin"];
	 $id_tienda = $_REQUEST["tienda"]; 
	
	
	$sucursales = $database_super_soya->query(
		"SELECT TCLAVE AS ID, TNOMBRE AS NOMBRE FROM FTiendas WHERE TCLAVE = $id_tienda  ORDER BY TNOMBRE;"
	)->fetchAll(PDO::FETCH_ASSOC);
	$response["last_query"] = $database_super_soya->last();

	$unidad_y_valor_de_rango_por_tienda = array();

	$ventas_por_rango = array();
	$range = array();
	$ventas_totales_rango_unidad = array();
	$ventas_totales_rango_valor = array();

	$total_total_unidades = 0;
	$total_total_valor = 0;
	
	if($rango == "s"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, WEEK(`ATMFECHA`) AS SEMANA FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, WEEK(`ATMFECHA`);"
				)->fetchAll(PDO::FETCH_ASSOC);

			foreach($ventas_por_rango[$id_sucursal] as $key2 => $semana ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$semana[SEMANA]] = $semana;
				if(!in_array($semana[SEMANA], $range, true)){
					array_push($range, $semana[SEMANA]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		foreach($range as $key3 => $valor_semana){
			$ventas_totales_rango_unidad[$valor_semana] = 0;
			$ventas_totales_rango_valor[$valor_semana] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_semana){
				$ventas_totales_rango_unidad[$valor_semana] = $ventas_totales_rango_unidad[$valor_semana] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_semana]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_semana] = $ventas_totales_rango_valor[$valor_semana] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_semana]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "m"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, MONTH(`ATMFECHA`) AS MES FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, MONTH(`ATMFECHA`);"
				)->fetchAll(PDO::FETCH_ASSOC);
			
			foreach($ventas_por_rango[$id_sucursal] as $key2 => $mes ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$mes[MES]] = $mes;
				if(!in_array($mes[MES], $range, true)){
					array_push($range, $mes[MES]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		foreach($range as $key3 => $valor_mes){
			$ventas_totales_rango_unidad[$valor_mes] = 0;
			$ventas_totales_rango_valor[$valor_mes] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_mes){
				$ventas_totales_rango_unidad[$valor_mes] = $ventas_totales_rango_unidad[$valor_mes] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_mes]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_mes] = $ventas_totales_rango_valor[$valor_mes] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_mes]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "a"){
		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			
				$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%Y') AS AYEAR FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%Y');"
				)->fetchAll(PDO::FETCH_ASSOC);
			
			foreach($ventas_por_rango[$id_sucursal] as $key2 => $yeear ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$yeear[AYEAR]] = $yeear;
				if(!in_array($yeear[AYEAR], $range, true)){
					array_push($range, $yeear[AYEAR]);
				}
			}
			sort($range, SORT_NUMERIC);
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		sort($range, SORT_NUMERIC);
		foreach($range as $key3 => $valor_year){
			$ventas_totales_rango_unidad[$valor_year] = 0;
			$ventas_totales_rango_valor[$valor_year] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_year){
				$ventas_totales_rango_unidad[$valor_year] = $ventas_totales_rango_unidad[$valor_year] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_year]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_year] = $ventas_totales_rango_valor[$valor_year] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_year]["TOTAL_RANGO_VALOR"];
			}
		}
	} else if($rango == "d"){

		foreach ($sucursales as $key => $sucursal) {
			$id_sucursal = $sucursal['ID'];
			$hola = $database_super_soya -> query("SET SESSION lc_time_names = 'es_MX';");
			$ventas_por_rango[$id_sucursal] = $database_super_soya->query(
"SELECT SUM(`ATMCANT`)*-1 AS TOTAL_RANGO_UNIDAD, SUM(`ATMVENTA`)*-1 AS TOTAL_RANGO_VALOR, DATE_FORMAT(`ATMFECHA`, '%M %d') AS DIA FROM `FMovArTi` WHERE `ICLAVE` = $producto AND `ATMDESC` = 'VT' AND `ATMFECHA` >= '$desde' AND `ATMFECHA` <= '$hasta' AND `TCLAVE` = $id_sucursal GROUP BY `TCLAVE`, DATE_FORMAT(`ATMFECHA`, '%M %d'), DAY(`ATMFECHA`), MONTH(`ATMFECHA`) ORDER BY  MONTH(`ATMFECHA`);"
				)->fetchAll(PDO::FETCH_ASSOC);

			foreach($ventas_por_rango[$id_sucursal] as $key2 => $dia ){
				$unidad_y_valor_de_rango_por_tienda[$id_sucursal][$dia[DIA]] = $dia;
				$day = $dia[DIA];
				if(!in_array($day, $range, true)){
					array_push($range, $day);
				}
			}
			$sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_UNIDAD'), function($k) {
				return intval($k) > 0;
			}));
			$sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'] = array_sum(array_filter(array_column($ventas_por_rango[$id_sucursal], 'TOTAL_RANGO_VALOR'), function($k) {
				return floatval($k) > 0;
			}));
			$total_total_unidades += $sucursales[$key]['TOTAL_UNIDAD_DE_SUCURSAL'];
			$total_total_valor += $sucursales[$key]['TOTAL_VALOR_DE_SUCURSAL'];
		}
		sort($range, SORT_REGULAR);
		foreach($range as $key3 => $valor_dia){
			$ventas_totales_rango_unidad[$valor_dia] = 0;
			$ventas_totales_rango_valor[$valor_dia] = 0;
		}
		foreach($sucursales as $key => $sucursal){
			$id_sucursal = $sucursal['ID'];
			foreach($range as $key3 => $valor_dia){
				$ventas_totales_rango_unidad[$valor_dia] = $ventas_totales_rango_unidad[$valor_dia] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_dia]["TOTAL_RANGO_UNIDAD"];
				$ventas_totales_rango_valor[$valor_dia] = $ventas_totales_rango_valor[$valor_dia] + $unidad_y_valor_de_rango_por_tienda[$id_sucursal][$valor_dia]["TOTAL_RANGO_VALOR"];
			}
		}
	}
	$last=$database_super_soya->last();
	
	$response["data"]["SUCURSALES"] = $sucursales;
	$response["data"]["SUCURSAL_TOTAL_UNIDADES"] = $total_total_unidades;
	$response["data"]["SUCURSAL_TOTAL_VALOR"] = $total_total_valor;
	$response["data"]["RANGOS"] = $range;
	$response["data"]["VENTAS_RANGO_TIENDA"] = $unidad_y_valor_de_rango_por_tienda;
	$response["data"]["TOTAL_RANGO_UNIDADES"] = $ventas_totales_rango_unidad;
	$response["data"]["TOTAL_RANGO_VALORES"] = $ventas_totales_rango_valor;
	$response["data"]["LAST"] = $last;
	$response["data"]["rango"] = $rango;
	print_r(json_encode($response));
}, $entidad."_get_ventas_producto_grafico");


// ================  ENVIAR CORREO PROVEEDOR ================= 
$router->map( 'POST', "$entidad/orden_compra/correo_proveedor/", function() {
	global $mailjet, $mailjet_resources;

	$response= array();
	$email = $_REQUEST["email"];

	if(empty($_FILES))
	{
		
		$response["response"] = "error";
		$response["message"] = "Ningún archivo a subir";
		echo json_encode($response);
		die();
	   
	}
	
	$error =$_FILES["file"]["error"];
	//You need to handle  both cases
	//If Any browser does not support serializing of multiple files using FormData() 
	if(is_array($_FILES["file"]["name"])) //Multiple files, file[]
	{
		$response["response"] = "error";
		$response["message"] = "No se aceptan multiples archivos";
		$response["error"] = $error;
		echo json_encode($response);
		die();
	}

	$pdf = file_get_contents($_FILES["file"]["tmp_name"]);
	$body = [
		'Messages' => [
			[
				'From' => ['Email' =>"no-responder@clevercloudapp.com",'Name' => "SuperSoya"],
				'To' => [
					['Email' => $email,'Name' => 'Usuario']
				],
				'Subject' => "Orden de Compras",
				'TextPart' => "Anexo pdf con orden de compras",
				'Attachments' => [
					[
						"ContentType" => "application/pdf",
						"Filename" => "Reporte.pdf",
						"Base64Content" => base64_encode($pdf)
					]
					
				]			
			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

	if(!$email_result->success()) {
		$response = ["response" => "error", "message" => 'No se envió el correo'];
		print_r(json_encode($response));
		die;
	}

	$response = ["response" => "success", "message" => 'Correo enviado'];
	print_r(json_encode($response));
	

}, $entidad."_enviar_correo_proveedor");

// ================  GET ORDENES DE COMPRA POR PROVEEDOR FILTRO ENTREGADAS ================= 
$router->map( 'GET', "$entidad/ordenes_de_compras_by_proveedor/filtro_entregada/", function(){
	global $database_super_soya;
	$response = ["response" => "success", "message" => 'Dato(s) obtenido(s)'];
	$proveedor = $_REQUEST['proveedor'];
	$fecha_ini = $_REQUEST['fecha_ini'];
	$fecha_fin = $_REQUEST['fecha_fin'];
	$tipoOrden = $_REQUEST['tipoOrden'];
	if($tipoOrden == "all"){
		$where = ["pclave" => $proveedor, "ORDER" => ["fcomfechaini" => "DESC", "FDocCompras.dpfolio" => "DESC"]];
	}else if($tipoOrden == "si"){
		$where = ["pclave" => $proveedor, "FDocCompras_Entregadas_CLEVER.ENTREGADO" => 1, "ORDER" => ["fcomfechaini" => "DESC", "FDocCompras.dpfolio" => "DESC"]];
	}else if($tipoOrden == "no"){
		$where = ["pclave" => $proveedor, "FDocCompras_Entregadas_CLEVER.ENTREGADO" => 0, "ORDER" => ["fcomfechaini" => "DESC", "FDocCompras.dpfolio" => "DESC"]];
	}
	if($fecha_ini != "" && $fecha_fin != "") {
		$where = array_merge($where, ["OR" => ["FDocCompras.fcomfechaini[<>]" => [$fecha_ini, $fecha_fin], "FDocCompras.fcomfechafin[<>]" => [$fecha_ini, $fecha_fin], ]]);
	}
	$response['data'] = $database_super_soya->select(
		"FDocCompras", 
		// [
		// 	"[><]FDocCompras_Entregadas_CLEVER" => ["FDocCompras.dpfolio" => "DPFOLIO"]
		// ],
		[
			"FDocCompras.dpmov",
			"FDocCompras.dpfolio(FOLIO)[Int]",
			"FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(FDocCompras.fcomfechaini, '%d-%m-%Y')"),
			"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(FDocCompras.fcomfechafin, '%d-%m-%Y')"),
			"IMPORTE" => Medoo\Medoo::raw("FORMAT(FDocCompras.fcomtotal, 2)"),
			//"FDocCompras_Entregadas_CLEVER.ENTREGADO"
		], 
		$where
	);
	//$response["LAST"]= $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	print_r(json_encode($response)); 
}, $entidad."_get_ordenes_de_compras_by_proveedor_filtro_entregada");

// ====================== MODIFICAR STATUS DE ORDEN DE COMPRA ===========================
$router->map('PUT', "$entidad/update_status/orden_compra/", function(){
	global $database_super_soya;
	$response = ["response"=>"success"];
	$database_super_soya->update("FDocCompras_Entregadas_CLEVER",
	[
		"ENTREGADO" => $_REQUEST["status"]
	],
	[
		"DPFOLIO" => $_REQUEST["folio"],
		"TCLAVE" => $_REQUEST["sucursal"]
	]);
	//$response["last"] = $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se cambio el status", "error"=>$database_super_soya->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad."update_status_orden_compra");

// ================ UPLOAD FACTURAS ================= 
$router->map( 'POST', "$entidad/upload/facturas/", function(){
	global $database_super_soya, $TOKEN, $INSTANCIA, $global_repopath;
	ini_set('memory_limit', '1024M');
	$output_dir = $global_repopath."/supersoya_xmls";
	$xmlExist=array();
	$xmlNoExistEntregada=array();
	$xmlNoExistNoEntregada=array();
	$start = microtime(true);
	/* subir archivo  de tipo zip y extraer*/
	//print_r(json_encode($_FILES));
	if(isset($_FILES["myFile"]))
	{
		/* borrar todos los archivos de la carpeta */
		// limpiar carpeta para subir nuevos
		$files = glob($output_dir.'/*'); // get all file names
		foreach($files as $file){ // iterate files
			if(is_file($file))
				unlink($file); // delete file
		}
		$ret = array();
		$error =$_FILES["myFile"]["error"];
		//You need to handle  both cases
		//If Any browser does not support serializing of multiple files using FormData() 
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
			$fileName = $_FILES["myFile"]["name"];
			move_uploaded_file($_FILES["myFile"]["tmp_name"],$output_dir."/".$fileName);
			$ret[]= $fileName;
		}
		else  //Multiple files, file[]
		{
			$fileCount = count($_FILES["myFile"]["name"]);
			for($i=0; $i < $fileCount; $i++)
			{
				$fileName = $_FILES["myFile"]["name"][$i];
				move_uploaded_file($_FILES["myFile"]["tmp_name"][$i],$output_dir."/".$fileName);
				$ret[]= $fileName;
			}
		}
		//print_r($ret);
		$zip = new ZipArchive;
		$res = $zip->open($output_dir."/".$fileName); 
		$zip->extractTo($output_dir."/");
		if ($res === TRUE) {
			$zip->extractTo($output_dir."/");
			$zip->close();
			//echo 'ok';
			//obtener nombre  de todos los archivos xml
			$files = glob($output_dir.'/*.xml');
			//print_r(json_encode($files));
			
		} else {
			print_r(json_encode(["response"=>"error", "message"=>"No se pudo descomprimir el archivo"]));
		}
		//obtener nombre de todos los archivos xml
		$files = glob($output_dir.'/*.xml');
		/* print_r(json_encode($files));
		die(); */
		$response["numXML"]=count($files);
		//$files = array_map('basename', $files);\
		
		foreach($files as $file){
			$file_factura = $file;
			$xml_content = file_get_contents($file_factura);
			$xml_content = str_replace("xsi:schemaLocation", "a", $xml_content);
			$xml_content = str_replace('&', '&amp;', $xml_content);
			$xml_content = preg_replace('/ "[a-zA-Z0-9]" /', ' ', $xml_content);
			$xml_content = str_replace("<tfd:", "<cfdi:", $xml_content);
			$xml_content = str_replace("<cfdi:", "<", $xml_content);
			$xml_content = str_replace("</cfdi:", "</", $xml_content);
			$xml_content = str_replace("<nomina12:", "<", $xml_content);
			$xml_content = str_replace("</nomina12:", "</", $xml_content);
			$xml_content = str_replace("<nomina11:", "<", $xml_content);
			$xml_content = str_replace("</nomina11:", "</", $xml_content);
			$xml_content = str_replace("<pago10:", "<", $xml_content);
			$xml_content = str_replace("</pago10:", "</", $xml_content);
			$xml_content = str_replace("@attributes", "attributes", $xml_content);
			libxml_use_internal_errors(true);
			$xml_content = simplexml_load_string(($xml_content));
			if($xml_content === false){
				$errors = libxml_get_errors();
				echo 'Errors are '.var_export($errors, true);
				/* print_r(json_encode(["response"=>"error", "message"=>"No se pudo leer el archivo xml"])); */
			}
			$xml_content = (array) $xml_content;

				//DATOS FACTURA
				$xml_data["version"] = $xml_content["Comprobante"]["Version"];
				$xml_data["fecha"] = $xml_content["@attributes"]["Fecha"];
				$xml_data["total"] = $xml_content["@attributes"]["Total"];
				$xml_data["subtotal"] = $xml_content["@attributes"]["SubTotal"];
				$xml_data["folio"] = $xml_content["@attributes"]["Folio"];
				$xml_data["moneda"] = $xml_content["@attributes"]["Moneda"];
				$xml_data["sello"] = $xml_content["@attributes"]["Sello"];
				$xml_data["serie"] = $xml_content["@attributes"]["Serie"];
				$xml_content["Emisor"] = (array) $xml_content["Emisor"];
				$xml_content["Receptor"] = (array) $xml_content["Receptor"];
				$xml_content["Complemento"] = (array) $xml_content["Complemento"];
				$xml_content["Complemento"]["TimbreFiscalDigital"] = (array) $xml_content["Complemento"]["TimbreFiscalDigital"];
				$xml_data["rfc_emisor"] = $xml_content["Emisor"]["@attributes"]["Rfc"];
				$xml_data["rfc_receptor"] = $xml_content["Receptor"]["@attributes"]["Rfc"];
				$xml_data["uuid"] = $xml_content["Complemento"]["TimbreFiscalDigital"]["@attributes"]["UUID"];
				$xml_data["fecha_timbrado"] = $xml_content["Complemento"]["TimbreFiscalDigital"]["@attributes"]["FechaTimbrado"];
				$xml_data["nombre_emisor"] = $xml_content["Emisor"]["@attributes"]["Nombre"];
				$xml_data["conceptos"] = (array) $xml_content["Conceptos"];
				$xml_data["impuestos"] = (array) $xml_content["Impuestos"];				

			//Comprobar si el archivo está procesado
			if (!$database_super_soya->has("FDocProvXML",["xmluuid" => $xml_data["uuid"]])) {
		
				//GET ID PROVEEDOR
				$id_prov = $database_super_soya->select("FDocProv",
															[
																"[><]FProveedores" => ["PCLAVE", "PCLAVE"]
															],
															[
																"FProveedores.PCLAVE"	
															],
															[
																"FDocProv.DPREFFACTURA" => $xml_data["folio"],
																"FProveedores.PRFC" => $xml_data["rfc_emisor"],
																"PACTIVO" => 1,
															]);
				$iva = 0;
				$ieps = 0;
				foreach($xml_data["impuestos"]["Traslados"] as $key => $impuesto){
					if($impuesto["Impuesto"] == "002"){//002 IVA
						$iva += floatval($impuesto["Importe"]);
					}else if($impuesto["Impuesto"] == "003"){//003 IEPS
						$ieps += floatval($impuesto["Importe"]);
					}
				}
				$xml_data["idProv"] = $id_prov[0]["PCLAVE"];
				//Obtención de tienda en donde se realizó la entrada en tienda
				if ($database_super_soya->has("FDocProv",["PCLAVE" => $id_prov[0]["PCLAVE"], "DPREFFACTURA" => $xml_data["folio"]])) {
					$infoGeneral = $database_super_soya->get("FDocProv",["TCLAVE"],["PCLAVE" => $id_prov[0]["PCLAVE"], "DPREFFACTURA" => $xml_data["folio"]]);
					$xml_data["tienda"]=$infoGeneral["TCLAVE"];
				}
				//Verificar si ya se tiene entrada de mercancia
				if($database_super_soya->has("FDocProv",["PCLAVE" => $id_prov[0]["PCLAVE"], "DPREFFACTURA" => $xml_data["folio"]])){
					$timestampFact = strtotime($xml_data["fecha"]);
					$fechaFact = date("Y", $timestampFact) . '-' . date("m", $timestampFact) . '-' . date("d", $timestampFact);
					$fechaFin = date("y-m-d", strtotime($fechaFact . ' +4 day'));

					//Si no se encuentra entrada de mercancia no se hace la inserción																	
					$fdocprov = $database_super_soya->get("FDocProv", ["PCLAVE", "TCLAVE", "DPFOLIO", "DPMOVIMIENTO"], 
					[
						"PCLAVE" => $id_prov[0]["PCLAVE"], 
						"DPREFFACTURA" => $xml_data["folio"], 
						"DPFECHAINGRESO[<>]" => [$fechaFact, $fechaFin]
					]);
						
					$database_super_soya->insert("FDocProvXML", 
					[	
						"pclave" => $fdocprov["PCLAVE"],
						"tclave" => $fdocprov["TCLAVE"],
						"dpfolio" => $fdocprov["DPFOLIO"],
						"dpmovimiento" => $fdocprov["DPMOVIMIENTO"],
						"xmlsubtotal" => $xml_data["subtotal"],
						"xmltotal" => $xml_data["total"],
						"xmliva" => $iva,
						"xmlieps" => $ieps,
						"xmlnombre" => $xml_data["nombre_emisor"],
						"xmlserie" => $xml_data["serie"],
						"xmlfolio" => $xml_data["folio"],
						"xmluuid" => $xml_data["uuid"], 
						"xmlFecha" => $xml_data["fecha"],
						"xmlFechaTimbrado" => $xml_data["fecha_timbrado"]
						]
					);

					array_push($xmlNoExistEntregada, $xml_data);										
				} else {
					array_push($xmlNoExistNoEntregada, $xml_data);
				}
			} else {
				array_push($xmlExist, $xml_data);
			}
        }
		$end = microtime(true);
		$time = $end-$start;
		$response["time"] = $time;
		$response["xmlExist"] = $xmlExist;
		$response["xmlNoExistEntregada"] = $xmlNoExistEntregada;
		$response["xmlNoExistNoEntregada"] = $xmlNoExistNoEntregada;
		$response["response"] = "ok";
		$response["message"] = "El archivo se ha guardado correctamente";
		$response["filename"] = $fileName;
		print_r(json_encode($response));
	}else{
		print_r(json_encode(["response"=>"error", "message"=>"No se recibio ningun archivo"]));
	}

}, $entidad."_upload_facturas");

// ===================== GET FACTURAS DE RANGO DE FECHAS =========================
$router->map('GET', "$entidad/get_facturas_proveedores_rango_fechas/", function(){
    $fi = $_REQUEST["fi"];
    $ff = $_REQUEST["ff"];
    $idProv = $_REQUEST["id"];
	$estado = $_REQUEST["estado"];
	$tienda = $_REQUEST["tienda"];
    global $database_super_soya;
    $response["response"] = "success";
    $idsProveedores = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.PCLAVE) AS 'ID', FProveedores.PRAZON AS 'NOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAINGRESO BETWEEN :fecha_ini AND :fecha_fin ORDER BY FDocProv.PCLAVE",
        [
            ":fecha_ini" => $fi,
            ":fecha_fin" => $ff
        ]
    )->fetchAll();
	//Configuración parámetros
	$where = ["FDocProv.DPFECHAINGRESO[<>]" => [$fi, $ff]];
	if($estado != "null" && $idProv != "null" && $tienda != "null"){
		$where = array_merge($where,["FDocProv.DPREVISADO" => $estado, "FDocProv.PCLAVE" => $idProv, "FDocProv.TCLAVE" => $tienda]);
	}else if($estado != "null" && $idProv != "null"){
		$where = array_merge($where,["FDocProv.DPREVISADO" => $estado, "FDocProv.PCLAVE" => $idProv]);
	}else if($estado != "null" && $tienda != "null"){
		$where = array_merge($where,["FDocProv.DPREVISADO" => $estado, "FDocProv.TCLAVE" => $tienda]);
	}else if($idProv != "null" && $tienda != "null"){
		$where = array_merge($where,["FDocProv.PCLAVE" => $idProv, "FDocProv.TCLAVE" => $tienda]);
	}else if($idProv != "null"){
		$where = array_merge($where,["FDocProv.PCLAVE" => $idProv]);
	}else if($estado != "null"){
		$where = array_merge($where, ["FDocProv.DPREVISADO" => $estado]);
	}else if($tienda != "null"){
		$where = array_merge($where, ["FDocProv.TCLAVE" => $tienda]);
	}

	$where = array_merge($where, ["TPRODASURTIR[!]" => "1"]);

	//Ordenamiento
	if($fi == $ff){
		$where = array_merge($where, ["ORDER" => "FDocProv.DPFOLIO"]);
	}else{
		$where = array_merge($where, ["ORDER" => "FDocProv.DPFECHAINGRESO"]);
	}
	//Identificación de arreglo a iterar
	if($idProv == "null"){
		$proveedor_arr = $database_super_soya->query(
			"SELECT DISTINCT(FDocProv.PCLAVE) AS 'ID', FProveedores.PRAZON AS 'NOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAINGRESO BETWEEN :fecha_ini AND :fecha_fin ORDER BY FDocProv.PCLAVE",
			[
				":fecha_ini" => $fi,
				":fecha_fin" => $ff
			]
		)->fetchAll();
	}else{
		$proveedor_arr = $database_super_soya->query(
            "SELECT DISTINCT(FDocProv.PCLAVE) AS 'ID', FProveedores.PRAZON AS 'NOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAINGRESO BETWEEN :fecha_ini AND :fecha_fin AND FProveedores.PCLAVE = :idSingle ORDER BY FDocProv.PCLAVE",
            [
                ":fecha_ini" => $fi,
                ":fecha_fin" => $ff,
                ":idSingle" => $idProv
            ]
        )->fetchAll();
	}
	//Obtención de facturas
	$facturasGral = $database_super_soya->select("FDocProv",
		["[><]FTiendas" => ["TCLAVE" => "TCLAVE"], 
		"[>]FDocProvXML" => ["DPFOLIO" => "dpfolio", "TCLAVE" => "tclave", "PCLAVE" => "pclave"]],
		["Fecha" => Medoo\Medoo::raw("DATE_FORMAT(FDocProv.DPFECHAINGRESO,'%d/%m/%Y')"), 
		 "Fecha_Pago" => Medoo\Medoo::raw("DATE_FORMAT(FDocProv.DPFECHAPAGO,'%d/%m/%Y')"), "FDocProvXML.xmlFechaTimbrado(Fecha_Timb)",
		 "FTiendas.TNOMBRE(Tienda)", "FTiendas.TCLAVE(id_tienda)", "FDocProv.DPMOVIMIENTO(TM)", "FDocProv.DPREFFACTURA(Factura)", "FDocProv.DPFOLIO(Folio)", 
		 "Subtotal" => Medoo\Medoo::raw("FORMAT((SELECT sum(atmcosto) FROM FMovArTi WHERE DPFOLIO = FDocProv.DPFOLIO AND DPMOVIMIENTO = FDocProv.DPMOVIMIENTO AND TCLAVE = FDocProv.TCLAVE), 2)"), // ("FORMAT((FDocProv.DPTOTAL - FDocProv.DPIVA),2)"), //
		 "IVA" => Medoo\Medoo::raw("FORMAT(FDocProv.DPIVA,2)"),
		 "Total" => Medoo\Medoo::raw("FORMAT(FDocProv.DPTOTAL,2)"), "FDocProvXML.xmluuid(XML_UUID)", "FDocProvXML.xmltotal(XML_Total)",  
		 "FDocProvXML.xmlsubtotal(XML_Subtotal)", "FDocProvXML.xmliva(XML_IVA)", "FDocProvXML.xmlieps(XML_IEPS)", 
		 "Estado" => Medoo\Medoo::raw("(CASE WHEN FDocProv.DPREVISADO = 0 THEN 'Revisada' 
		 		WHEN FDocProv.DPREVISADO = 1 THEN 'Se realizó la entrada en tienda' 
				WHEN FDocProv.DPREVISADO = 2 THEN 'Pagada' 
				WHEN FDocProv.DPREVISADO = 3 THEN 'Con incidencia' 
				WHEN FDocProv.DPREVISADO = 4 THEN 'Programada para pago' 
				WHEN FDocProv.DPREVISADO = 5 THEN 'Se solicitó Nota de Crédito' END)"), 
		 "FDocProv.PCLAVE(ID_PROV)", "FDocProv.TCLAVE(ID_TIEND)"], $where);
	
	foreach($facturasGral as $key => $factura)
	{
		/*$subtotal = $database_super_soya->sum("FMovArTi", "atmcosto", 
											[
												"DPFOLIO" => $factura["Folio"],
												"DPMOVIMIENTO" => $factura["TM"],
												"TCLAVE" => $factura["ID_TIEND"]
											]);*/
		$subtotal = str_replace(',', '', $facturasGral[$key]["Subtotal"]);
		$facturasGral[$key]["Total"] = str_replace(',', '', $factura["Total"]);
		$facturasGral[$key]["IVA"] = str_replace(',', '', $factura["IVA"]);
		$facturasGral[$key]["Subtotal"] = ($subtotal == null? 0.00 : $subtotal);
		$facturasGral[$key]["IEPS"] = $facturasGral[$key]["Total"] - $facturasGral[$key]["Subtotal"] - $facturasGral[$key]["IVA"];
		$facturasGral[$key]["IEPS"] = $facturasGral[$key]["IEPS"] < 0 ? 0.00 : $facturasGral[$key]["IEPS"];
	}	 
	//$queryFac = $database_super_soya->last();
	//$facs = $facturasGral;
	//$response["last"] = $database_super_soya->last();
	//$response["FACTURAS_ALL"] = $facturasGral;
	//Agrupar cada factura en un objeto donde su key es el id de proveedor
	$facturasFormat = array();
	foreach($facturasGral as $key => $factura){
		$facturasFormat[$factura["ID_PROV"]][] = $factura;
	}
	//$response["FACTURAS_FORMATO"] = $facturasFormat;
	//Agregar la factura correspondiente a cada proveedor
	foreach($proveedor_arr as $key1 => $proveedor){
		$proveedor_arr[$key1]["FACTURA"] = array();
		foreach($facturasFormat as $indice => $formato){
			if($proveedor["ID"] == $indice){
				$proveedor_arr[$key1]["FACTURA"][] = $formato;
			}
		}
	}
	$response["data"] = $proveedor_arr;
	//$response["cons"] = $queryFac;
	//$response["fac"] = $facs;
	$response["PROVEEDORES"] = $idsProveedores;
    print_r(json_encode($response));
}, $entidad."get_facturas_proveedores_rango_fechas");

// ===================== GET FILTRO PROVEEDORES FACTURAS PROGRAMACION DE PAGOS =========================
$router->map('GET', "$entidad/get_proveedores_programacion_pagos_fechas/", function(){    
    global $database_super_soya;
    $response["response"] = "success";        
    $idsProveedores = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.PCLAVE) AS 'PCLAVE', FProveedores.PRAZON AS 'PRAZON', FProveedores.PNOMBRE AS 'PNOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE (DPREVISADO = 0 OR DPREVISADO = 4) AND FDocProv.PCLAVE != 1 ORDER BY FDocProv.PCLAVE"        
    )->fetchAll();            
    $response["PROVEEDORES"] = $idsProveedores;
    print_r(json_encode($response));
}, $entidad."get_proveedores_programacion_pagos_fechas_");

// ===================== GET FILTRO TIENDAS FACTURAS PROGRAMACION DE PAGOS =========================
$router->map('GET', "$entidad/get_tiendas_programacion_pagos_fechas/", function(){
    global $database_super_soya;
    $response["response"] = "success";    
    $idsTiendas = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.TCLAVE) AS 'TCLAVE', FTiendas.TNOMBRE AS 'TNOMBRE' FROM FDocProv INNER JOIN FTiendas ON FDocProv.TCLAVE = FTiendas.TCLAVE WHERE (DPREVISADO = 0 OR DPREVISADO = 4) AND FTiendas.TDATOSARRENDADOR = 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FTiendas.TNOMBRE"        
    )->fetchAll();            
    $response["TIENDAS"] = $idsTiendas;      
    print_r(json_encode($response));
}, $entidad."get_tiendas_programacion_pagos_fechas_");

// ===================== GET REPORTE PROVEEDORES PROGRAMACION DE PAGOS  =========================
$router->map('GET', "$entidad/get_reporte_proveedores_programacion_pagos/", function(){
    global $database_super_soya;
    $response["response"] = "success";    
    /*$proveedores = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.PCLAVE), FProveedores.PRAZON, FProveedores.PSALDO, fproveedores_ext.vch_2, fproveedores_ext.vch_3
		FROM FDocProv
		INNER JOIN fproveedores_ext ON fproveedores_ext.pclave = FDocProv.PCLAVE 
		INNER JOIN FProveedores ON FProveedores.PCLAVE= FDocProv.PCLAVE
		WHERE fproveedores_ext.vch_2 != '' AND DPREVISADO = 4 OR DPREVISADO = 0 AND fproveedores_ext.vch_2 != ''"        
    )->fetchAll();  */    
	$proveedores = $database_super_soya->query(
        /*"SELECT FP.BANCO BANCO, DP.PCLAVE CLAVE, P.PRAZON RAZON, FP.NO_CUENTA CLABE, FORMAT(SUM(FP.IMPORTE),2) TOTAL 
		FROM FDocProv DP, FFacturasProgramadas FP, FProveedores P, FDocProvXML DX
		WHERE P.PCLAVE = DP.PCLAVE AND DP.PCLAVE = FP.PCLAVE AND DP.DPREFFACTURA = FP.FACTURA 
		AND DX.PCLAVE = P.PCLAVE AND DX.TCLAVE = DP.TCLAVE AND FP.IMPORTE = DX.xmltotal
		AND DP.DPFOLIO = DX.DPFOLIO AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND FP.FACTURA = DX.xmlfolio
		AND DP.DPFOLIO = FP.FOLIO AND DP.DPREVISADO = 4 AND FP.PROGRAMADO = 0 
		GROUP BY DP.PCLAVE, FP.BANCO, P.PRAZON, FP.NO_CUENTA"*/   
		"SELECT (CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS BANCO, 
		P.PCLAVE CLAVE, 
		P.PRAZON RAZON, 
		(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) AS CLABE,
		FORMAT(SUM((CASE WHEN (DP.DPMOVIMIENTO = 'DP' OR DP.DPMOVIMIENTO = 'NC') THEN ((-1) * DX.xmltotal) 
					  WHEN (DP.DPMOVIMIENTO != 'DP' AND DP.DPMOVIMIENTO != 'NC') THEN DX.xmltotal END )),2) TOTAL
						
		from FDocProv DP, FDocProvXML DX, 
		FProveedores P, fproveedores_ext PX
		
		WHERE 
		DP.TCLAVE = DX.TCLAVE AND P.PCLAVE = DP.PCLAVE AND P.PCLAVE = PX.PCLAVE AND DX.PCLAVE = DP.PCLAVE
		AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO  AND DP.DPREVISADO = 4 AND DP.DPFOLIO = DX.DPFOLIO AND DP.DPSALDO != 0 
		GROUP BY CLAVE, BANCO, PRAZON, CLABE"
    )->fetchAll();
	
	$total = 0;
	foreach($proveedores as $proveedor)
		$total += floatval(str_replace(",", "", $proveedor["TOTAL"]));

    $response["PROVEEDORES"] = $proveedores;
	$response["TOTAL"] = number_format($total, 2, ".", ",");

    print_r(json_encode($response));
}, $entidad."get_reporte_proveedores_programacion_pagos_");

// ===================== GET FACTURAS PROGRAMACION DE PAGOS  =========================
$router->map('GET', "$entidad/get_facturas_programacion_pagos_fechas/", function(){
    $fecha = $_REQUEST["fecha"];    
    $idProv = $_REQUEST["idProv"];
    $idTien = $_REQUEST["idTien"];
    global $database_super_soya;
    $response["response"] = "success";
    $facturas=null;
	$date = date('Y-m-d',strtotime($fecha . "+1 week"));     
    $current_year = date('Y');
    $month = date('m', strtotime($fecha));
    $month_int = (int) $month;
    if ($month_int < 4){
        $primerdia = date('Y-m-d',strtotime($fecha . "-12 month")); 
    }
    else{
        $primerdia = date('Y-m-d', strtotime('first day of january this year'));
    }	  
	$response["Dia"] = $fecha;
    $response["Primer Dia"] = $primerdia;   
    /*$idsProveedores = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.PCLAVE) AS 'PCLAVE', FProveedores.PRAZON AS 'PRAZON', FProveedores.PNOMBRE AS 'PNOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FDocProv.PCLAVE != 1 ORDER BY FDocProv.PCLAVE",
        [
            ":fecha" => $date,
        ]
    )->fetchAll();
    $idsTiendas = $database_super_soya->query(
        "SELECT DISTINCT(FDocProv.TCLAVE) AS 'TCLAVE', FTiendas.TNOMBRE AS 'TNOMBRE' FROM FDocProv INNER JOIN FTiendas ON FDocProv.TCLAVE = FTiendas.TCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FTiendas.TDATOSARRENDADOR = 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FTiendas.TNOMBRE",
        [
            ":fecha" => $date,
        ]
    )->fetchAll();   */ 
    if($idProv == "null" && $idTien == "null"){
        $facturas = $database_super_soya->query(
                    "SELECT CONCAT(SUBSTRING(FDocProv.DPFECHAINGRESO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAINGRESO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAINGRESO,1, 4)) AS 'Fecha_Ingreso', 
                    CONCAT(SUBSTRING(FDocProv.DPFECHAPAGO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAPAGO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAPAGO,1, 4)) 'Fecha_Pago', FDocProv.TCLAVE AS 'Tienda_Clave', FTiendas.TNOMBRE AS 'Tienda_Nombre', FDocProv.PCLAVE AS 'Prov_Clave', FProveedores.PRAZON AS 'Proveedor', FDocProv.DPMOVIMIENTO AS 'TM', FDocProv.DPFOLIO AS 'Folio',
                    FDocProv.DPREFFACTURA AS 'Factura', FORMAT(FDocProvXML.xmltotal,2) AS 'Importe',  (CASE WHEN fproveedores_ext.vch_2 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_2 != '' THEN fproveedores_ext.vch_2 END) AS 'Proveedor_Banco', (CASE WHEN fproveedores_ext.vch_3 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_3 != '' THEN fproveedores_ext.vch_3 END) AS 'Num_Cuenta', (CASE WHEN fproveedores_ext.vch_4 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_4 != '' THEN fproveedores_ext.vch_4 END) AS 'Clabe_Interbanc', (CASE WHEN FDocProv.DPREVISADO = 0 THEN 'Revisada' WHEN FDocProv.DPREVISADO = 4 THEN 'Programada para pago' END) AS 'Estado'
                    FROM FDocProv 
                    INNER JOIN FTiendas ON FTiendas.TCLAVE = FDocProv.TCLAVE 
                    INNER JOIN FProveedores ON FProveedores.PCLAVE = FDocProv.PCLAVE
                    INNER JOIN fproveedores_ext ON fproveedores_ext.pclave = FDocProv.PCLAVE  
					INNER JOIN FDocProvXML ON FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE  AND FDocProv.DPREFFACTURA LIKE concat('%',FDocProvXML.xmlfolio,'%') 
					WHERE (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND (FDocProv.DPREVISADO = 0 || FDocProv.DPREVISADO = 4) AND FDocProv.PCLAVE != 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FDocProv.DPFECHAPAGO DESC",
                    [
                        ":fecha" => $date,
                        ":primerdia" => $primerdia
                    ]
                )->fetchAll();
    }else{
    	if ($idProv != "null" && $idTien != "null") {
    		/*$idsTiendas = $database_super_soya->query(
		        "SELECT DISTINCT(FDocProv.TCLAVE) AS 'TCLAVE', FTiendas.TNOMBRE AS 'TNOMBRE' FROM FDocProv INNER JOIN FTiendas ON FDocProv.TCLAVE = FTiendas.TCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FDocProv.PCLAVE = :idProv AND FTiendas.TDATOSARRENDADOR = 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FTiendas.TNOMBRE",
		        [
		            ":fecha" => $date,
		            ":idProv" => $idProv,
		            ":estado" => $estado
		        ]
		    )->fetchAll();
		    $idsProveedores = $database_super_soya->query(
		        "SELECT DISTINCT(FDocProv.PCLAVE) AS 'PCLAVE', FProveedores.PRAZON AS 'PRAZON', FProveedores.PNOMBRE AS 'PNOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FDocProv.TCLAVE = :idTien AND FDocProv.PCLAVE != 1 ORDER BY FDocProv.PCLAVE",
		        [
		            ":fecha" => $date,
		            ":idTien" => $idTien,
		            ":estado" => $estado       
		        ]
		    )->fetchAll();*/
    		$facturas = $database_super_soya->query(
                    "SELECT CONCAT(SUBSTRING(FDocProv.DPFECHAINGRESO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAINGRESO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAINGRESO,1, 4)) AS 'Fecha_Ingreso', 
                    CONCAT(SUBSTRING(FDocProv.DPFECHAPAGO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAPAGO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAPAGO,1, 4)) 'Fecha_Pago', FDocProv.TCLAVE AS 'Tienda_Clave', FTiendas.TNOMBRE AS 'Tienda_Nombre', FDocProv.PCLAVE AS 'Prov_Clave', FProveedores.PRAZON AS 'Proveedor', FDocProv.DPMOVIMIENTO AS 'TM', FDocProv.DPFOLIO AS 'Folio',
                    FDocProv.DPREFFACTURA AS 'Factura', FORMAT(FDocProvXML.xmltotal,2) AS 'Importe',  (CASE WHEN fproveedores_ext.vch_2 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_2 != '' THEN fproveedores_ext.vch_2 END) AS 'Proveedor_Banco', (CASE WHEN fproveedores_ext.vch_3 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_3 != '' THEN fproveedores_ext.vch_3 END) AS 'Num_Cuenta', (CASE WHEN fproveedores_ext.vch_4 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_4 != '' THEN fproveedores_ext.vch_4 END) AS 'Clabe_Interbanc', (CASE WHEN FDocProv.DPREVISADO = 0 THEN 'Revisada' WHEN FDocProv.DPREVISADO = 4 THEN 'Programada para pago' END) AS 'Estado'
                    FROM FDocProv 
                    INNER JOIN FTiendas ON FTiendas.TCLAVE = FDocProv.TCLAVE 
                    INNER JOIN FProveedores ON FProveedores.PCLAVE = FDocProv.PCLAVE
                    INNER JOIN fproveedores_ext ON fproveedores_ext.pclave = FDocProv.PCLAVE
					INNER JOIN FDocProvXML ON FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE  AND FDocProv.DPREFFACTURA LIKE concat('%',FDocProvXML.xmlfolio,'%')                     
					WHERE (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND (FDocProv.DPREVISADO = 0 || FDocProv.DPREVISADO = 4) AND FDocProv.TCLAVE = :idTien AND FDocProv.PCLAVE = :idProv AND FDocProv.PCLAVE != 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FDocProv.DPFECHAPAGO DESC",
                    [
                        ":fecha" => $date,
                        ":idProv" => $idProv,
                        ":idTien" => $idTien,
						":primerdia" => $primerdia
                    ]
                )->fetchAll();
    	} elseif ($idProv != "null") {
    		/*$idsTiendas = $database_super_soya->query(
		        "SELECT DISTINCT(FDocProv.TCLAVE) AS 'TCLAVE', FTiendas.TNOMBRE AS 'TNOMBRE' FROM FDocProv INNER JOIN FTiendas ON FDocProv.TCLAVE = FTiendas.TCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FDocProv.PCLAVE = :idProv AND FTiendas.TDATOSARRENDADOR = 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FTiendas.TNOMBRE",
		        [
		            ":fecha" => $date,
		            ":idProv" => $idProv,
		            ":estado" => $estado
		        ]
		    )->fetchAll();*/
    		$facturas = $database_super_soya->query(
                    "SELECT CONCAT(SUBSTRING(FDocProv.DPFECHAINGRESO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAINGRESO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAINGRESO,1, 4)) AS 'Fecha_Ingreso', 
                    CONCAT(SUBSTRING(FDocProv.DPFECHAPAGO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAPAGO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAPAGO,1, 4)) 'Fecha_Pago', FDocProv.TCLAVE AS 'Tienda_Clave', FTiendas.TNOMBRE AS 'Tienda_Nombre', FDocProv.PCLAVE AS 'Prov_Clave', FProveedores.PRAZON AS 'Proveedor', FDocProv.DPMOVIMIENTO AS 'TM', FDocProv.DPFOLIO AS 'Folio',
                    FDocProv.DPREFFACTURA AS 'Factura', FORMAT(FDocProvXML.xmltotal,2) AS 'Importe',  (CASE WHEN fproveedores_ext.vch_2 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_2 != '' THEN fproveedores_ext.vch_2 END) AS 'Proveedor_Banco', (CASE WHEN fproveedores_ext.vch_3 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_3 != '' THEN fproveedores_ext.vch_3 END) AS 'Num_Cuenta', (CASE WHEN fproveedores_ext.vch_4 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_4 != '' THEN fproveedores_ext.vch_4 END) AS 'Clabe_Interbanc', (CASE WHEN FDocProv.DPREVISADO = 0 THEN 'Revisada' WHEN FDocProv.DPREVISADO = 4 THEN 'Programada para pago' END) AS 'Estado'
                    FROM FDocProv 
                    INNER JOIN FTiendas ON FTiendas.TCLAVE = FDocProv.TCLAVE 
                    INNER JOIN FProveedores ON FProveedores.PCLAVE = FDocProv.PCLAVE
                    INNER JOIN fproveedores_ext ON fproveedores_ext.pclave = FDocProv.PCLAVE   
					INNER JOIN FDocProvXML ON FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE  AND FDocProv.DPREFFACTURA LIKE concat('%',FDocProvXML.xmlfolio,'%')                  
					WHERE (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND (FDocProv.DPREVISADO = 0 || FDocProv.DPREVISADO = 4) AND FDocProv.PCLAVE = :idProv AND FDocProv.PCLAVE != 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FDocProv.DPFECHAPAGO DESC",
                    [
                        ":fecha" => $date,
                        ":idProv" => $idProv,
						":primerdia" => $primerdia                   
                    ]
                )->fetchAll();
    	} elseif ($idTien != "null") {
    		/*$idsProveedores = $database_super_soya->query(
		        "SELECT DISTINCT(FDocProv.PCLAVE) AS 'PCLAVE', FProveedores.PRAZON AS 'PRAZON', FProveedores.PNOMBRE AS 'PNOMBRE' FROM FDocProv INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE WHERE DPFECHAPAGO <= :fecha AND DPREVISADO = :estado AND FDocProv.TCLAVE = :idTien AND FDocProv.PCLAVE != 1 ORDER BY FDocProv.PCLAVE",
		        [
		            ":fecha" => $date,
		            ":idTien" => $idTien,
		            ":estado" => $estado    
		        ]
		    )->fetchAll();*/
    		$facturas = $database_super_soya->query(
                    "SELECT CONCAT(SUBSTRING(FDocProv.DPFECHAINGRESO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAINGRESO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAINGRESO,1, 4)) AS 'Fecha_Ingreso', 
                    CONCAT(SUBSTRING(FDocProv.DPFECHAPAGO,9, 2),'-',SUBSTRING(FDocProv.DPFECHAPAGO,6, 2), '-', SUBSTRING(FDocProv.DPFECHAPAGO,1, 4)) 'Fecha_Pago', FDocProv.TCLAVE AS 'Tienda_Clave', FTiendas.TNOMBRE AS 'Tienda_Nombre', FDocProv.PCLAVE AS 'Prov_Clave', FProveedores.PRAZON AS 'Proveedor', FDocProv.DPMOVIMIENTO AS 'TM', FDocProv.DPFOLIO AS 'Folio',
                    FDocProv.DPREFFACTURA AS 'Factura', FORMAT(FDocProvXML.xmltotal,2) AS 'Importe',  (CASE WHEN fproveedores_ext.vch_2 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_2 != '' THEN fproveedores_ext.vch_2 END) AS 'Proveedor_Banco', (CASE WHEN fproveedores_ext.vch_3 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_3 != '' THEN fproveedores_ext.vch_3 END) AS 'Num_Cuenta', (CASE WHEN fproveedores_ext.vch_4 = '' THEN 'No hay datos' WHEN fproveedores_ext.vch_4 != '' THEN fproveedores_ext.vch_4 END) AS 'Clabe_Interbanc', (CASE WHEN FDocProv.DPREVISADO = 0 THEN 'Revisada' WHEN FDocProv.DPREVISADO = 4 THEN 'Programada para pago' END) AS 'Estado'
                    FROM FDocProv 
                    INNER JOIN FTiendas ON FTiendas.TCLAVE = FDocProv.TCLAVE 
                    INNER JOIN FProveedores ON FProveedores.PCLAVE = FDocProv.PCLAVE
                    INNER JOIN fproveedores_ext ON fproveedores_ext.pclave = FDocProv.PCLAVE   
					INNER JOIN FDocProvXML ON FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE  AND FDocProv.DPREFFACTURA LIKE concat('%',FDocProvXML.xmlfolio,'%')                  
					WHERE (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND (FDocProv.DPREVISADO = 0 || FDocProv.DPREVISADO = 4) AND FDocProv.TCLAVE = :idTien AND FDocProv.PCLAVE != 1 AND FTiendas.TPRODASURTIR != 1 ORDER BY FDocProv.DPFECHAPAGO DESC",
                    [
                        ":fecha" => $date,                        
                        ":idTien" => $idTien,
						":primerdia" => $primerdia                   
                    ]
                )->fetchAll();
    	}
    }
    //$response["PROVEEDORES"] = $idsProveedores;
    //$response["TIENDAS"] = $idsTiendas;

	//Calculo del acumulado inicial
	$importeAcumulado = 0;
	foreach ($facturas as $factura) {
		$importeAcumulado += $factura["Estado"] == "Programada para pago" ? floatval(str_replace(",", "", $factura["Importe"])) : 0;
	}

    $response["FACTURAS"] = $facturas;
	$response["TOTAL"] = number_format($importeAcumulado, 2);
    print_r(json_encode($response));
}, $entidad."get_facturas_programacion_pagos_fechas_");



// ===================== GET FACTURAS PROGRAMACION DE PAGOS FINAL =========================
$router->map('GET', "$entidad/get_facturas_programacion_pagos_fechas2/", function(){
    $fecha = $_REQUEST["fecha"];    
    $idProv = $_REQUEST["idProv"];
    $idTien = $_REQUEST["idTien"];
    global $database_super_soya;
    $response["response"] = "success";
    $facturas=null;
	$date = date('Y-m-d',strtotime($fecha));     
    $current_year = date('Y');
    $month = date('m', strtotime($fecha));
    $month_int = (int) $month;
    if ($month_int < 4){
        $primerdia = date('Y-m-d',strtotime($fecha . "-12 month")); 
    }
    else{
        $primerdia = date('Y-m-d', strtotime('first day of january this year'));
    }	  
	$response["Dia"] = $fecha;
    $response["Primer Dia"] = $primerdia;
    if($idProv == "null" && $idTien == "null"){
        $facturas = $database_super_soya->query(
                    "SELECT DATE_FORMAT(DP.DPFECHAINGRESO, '%d-%m-%Y') Fecha_Ingreso, DATE_FORMAT(DP.DPFECHAPAGO, '%d-%m-%Y')  Fecha_Pago, 
					T.TCLAVE Tienda_Clave, T.TNOMBRE Tienda_Nombre, P.PCLAVE Prov_Clave, 
					P.PRAZON Proveedor, DP.DPMOVIMIENTO TM, DP.DPFOLIO Folio, DP.DPREFFACTURA Factura,  

					FORMAT(CASE WHEN DP.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * DX.xmltotal) 
								ELSE DX.xmltotal END, 2) Importe,

					(CASE WHEN DP.DPREVISADO = 0 THEN 'Revisada' WHEN DP.DPREVISADO = 4 THEN 'Programada para pago' END) AS Estado, 
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS Proveedor_Banco, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) AS Num_Cuenta, 
					(CASE WHEN PX.vch_4 = '' THEN 'No hay datos' WHEN PX.vch_4 != '' THEN PX.vch_4 END) AS Clabe_Interbanc
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					 
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND (DP.DPREVISADO = 0 || DP.DPREVISADO = 4)
					AND DP.DPFOLIO = DX.DPFOLIO  AND DP.DPSALDO != 0 AND (DP.DPFECHAPAGO BETWEEN :primerdia AND :fecha) 
					ORDER BY DP.DPFECHAPAGO DESC",
					[
						":fecha" => $date,    
						":primerdia" => $primerdia 
					]
                )->fetchAll();
    }else{
    	if ($idProv != "null" && $idTien != "null") {
    		$facturas = $database_super_soya->query(
                    "SELECT DATE_FORMAT(DP.DPFECHAINGRESO, '%d-%m-%Y') Fecha_Ingreso, DATE_FORMAT(DP.DPFECHAPAGO, '%d-%m-%Y')  Fecha_Pago, T.TCLAVE Tienda_Clave, T.TNOMBRE Tienda_Nombre, P.PCLAVE Prov_Clave, 
					P.PRAZON Proveedor, DP.DPMOVIMIENTO TM, DP.DPFOLIO Folio, DP.DPREFFACTURA Factura,

					FORMAT(CASE WHEN DP.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * DX.xmltotal) 
								ELSE DX.xmltotal END, 2) Importe,

					(CASE WHEN DP.DPREVISADO = 0 THEN 'Revisada' WHEN DP.DPREVISADO = 4 THEN 'Programada para pago' END) AS Estado, 
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS Proveedor_Banco, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) AS Num_Cuenta, 
					(CASE WHEN PX.vch_4 = '' THEN 'No hay datos' WHEN PX.vch_4 != '' THEN PX.vch_4 END) AS Clabe_Interbanc
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					 
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND (DP.DPREVISADO = 0 || DP.DPREVISADO = 4)
					AND DP.DPFOLIO = DX.DPFOLIO  AND DP.PCLAVE = :idProv AND T.TCLAVE = :idTien AND DP.DPSALDO != 0 
					AND DP.DPFECHAPAGO <= :fecha
					ORDER BY DP.DPFECHAPAGO DESC",
                    [
                        ":idProv" => $idProv,
                        ":idTien" => $idTien,
						":fecha" => $date
                    ]
                )->fetchAll();
    	} elseif ($idProv != "null") {
    		$facturas = $database_super_soya->query(
                    "SELECT DATE_FORMAT(DP.DPFECHAINGRESO, '%d-%m-%Y') Fecha_Ingreso, DATE_FORMAT(DP.DPFECHAPAGO, '%d-%m-%Y')  Fecha_Pago, T.TCLAVE Tienda_Clave, T.TNOMBRE Tienda_Nombre, P.PCLAVE Prov_Clave, 
					P.PRAZON Proveedor, DP.DPMOVIMIENTO TM, DP.DPFOLIO Folio, DP.DPREFFACTURA Factura, 

					FORMAT(CASE WHEN DP.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * DX.xmltotal) 
								ELSE DX.xmltotal END, 2) Importe,

					(CASE WHEN DP.DPREVISADO = 0 THEN 'Revisada' WHEN DP.DPREVISADO = 4 THEN 'Programada para pago' END) AS Estado, 
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS Proveedor_Banco, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) AS Num_Cuenta, 
					(CASE WHEN PX.vch_4 = '' THEN 'No hay datos' WHEN PX.vch_4 != '' THEN PX.vch_4 END) AS Clabe_Interbanc
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					 
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND (DP.DPREVISADO = 0 || DP.DPREVISADO = 4)
					AND DP.DPFOLIO = DX.DPFOLIO  AND DP.PCLAVE = :idProv AND DP.DPSALDO != 0 
					AND DP.DPFECHAPAGO <= :fecha 
					ORDER BY DP.DPFECHAPAGO DESC",
                    [
                        ":idProv" => $idProv,
						":fecha" => $date                
                    ]
                )->fetchAll();
    	} elseif ($idTien != "null") {
    		$facturas = $database_super_soya->query(
                    "SELECT DATE_FORMAT(DP.DPFECHAINGRESO, '%d-%m-%Y') Fecha_Ingreso, DATE_FORMAT(DP.DPFECHAPAGO, '%d-%m-%Y')  Fecha_Pago, T.TCLAVE Tienda_Clave, T.TNOMBRE Tienda_Nombre, P.PCLAVE Prov_Clave, 
					P.PRAZON Proveedor, DP.DPMOVIMIENTO TM, DP.DPFOLIO Folio, DP.DPREFFACTURA Factura, 
					
					FORMAT(CASE WHEN DP.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * DX.xmltotal) 
								ELSE DX.xmltotal END, 2) Importe,

					(CASE WHEN DP.DPREVISADO = 0 THEN 'Revisada' WHEN DP.DPREVISADO = 4 THEN 'Programada para pago' END) AS Estado, 
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS Proveedor_Banco, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) AS Num_Cuenta, 
					(CASE WHEN PX.vch_4 = '' THEN 'No hay datos' WHEN PX.vch_4 != '' THEN PX.vch_4 END) AS Clabe_Interbanc
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					 
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE 
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1 
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND (DP.DPREVISADO = 0 || DP.DPREVISADO = 4) 
					AND DP.DPFOLIO = DX.DPFOLIO AND T.TCLAVE = :idTien AND DP.DPSALDO != 0 
					AND DP.DPFECHAPAGO <= :fecha
					ORDER BY DP.DPFECHAPAGO DESC",
                    [                      
                        ":idTien" => $idTien,
						":fecha" => $date             
                    ]
                )->fetchAll();
    	}
    }
	//Calculo del acumulado inicial
	$importeAcumulado = 0;
	foreach ($facturas as $factura) {
		$importeAcumulado += $factura["Estado"] == "Programada para pago" ? floatval(str_replace(",", "", $factura["Importe"])) : 0;
	}

    $response["FACTURAS"] = $facturas;
	$response["TOTAL"] = number_format($importeAcumulado, 2);
    print_r(json_encode($response));
}, $entidad."get_facturas_programacion_pagos_fechas2_");

// ==================== UPDATE ESTADO DE FACTURAS PROGRAMACION DE PAGOS ====================
$router->map('PUT', "$entidad/cambiar_estado_facturas/", function(){
		global $database_super_soya;
		$response = ["response" => "success"];
		$request = json_decode( file_get_contents("php://input") );
		$facturas = $request->facturas;			
		foreach ($facturas as $factura){				
			$database_super_soya->update("FDocProv",
			[
				"DPREVISADO" => $_REQUEST["step"],
				"UDDATE" => Medoo\Medoo::raw('NOW()')	
			],
			[
				"DPREFFACTURA" => $factura->factura,
				"DPFOLIO" => $factura->folio
			]);
		}
		if ($database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Error al insertar pasos", "error"=>$database_super_soya->error()[2]];
			return false;
		}
		print_r(json_encode($response));
	}, $entidad."cambiar_estado_facturas_");

// ==================== GET INCIDENCIAS DE RANGO DE FECHAS ====================
// ==================== GET INCIDENCIAS DE RANGO DE FECHAS ====================
$router->map('GET', "$entidad/get_incidencias/rango_fechas/", function(){
    $fi = $_REQUEST["fi"];
    $ff = $_REQUEST["ff"];
    $idtienda = $_REQUEST["tienda"];
    $idproveedor = $_REQUEST["proveedor"];
    global $database_super_soya;
    $response["response"] = "success";
	$nombredetienda = $database_super_soya->GET("FTiendas",["TNOMBRE"],["TCLAVE" => $_REQUEST["select_tienda"]]);
	$response["nombretienda"] = $nombredetienda;
	$nombredeproveedor = $database_super_soya->GET("FProveedores",["PRAZON"],["PCLAVE" => $_REQUEST["select_proveedor"]]);
	$response["nombreproveedor"] = $nombredeproveedor;
    $idsTiendas = $database_super_soya->query(
        "SELECT DISTINCT(fmovincidencias.tclave) AS 'TCLAVE', FTiendas.TNOMBRE AS 'NOMBRE' FROM fmovincidencias
        INNER JOIN FTiendas ON fmovincidencias.tclave = FTiendas.TCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin ORDER BY FTiendas.TNOMBRE",
        [
            ":fecha_ini" => $fi,
            ":fecha_fin" => $ff
        ]
    )->fetchAll();
    $idsProveedores = $database_super_soya->query(
        "SELECT DISTINCT(FProveedores.PCLAVE) AS 'PCLAVE', FProveedores.PRAZON AS 'NOMBRE' FROM FProveedores ORDER BY FProveedores.PCLAVE"
    )->fetchAll();
    if($idtienda == "null"){
    	if ($idproveedor == "null"){
    		foreach($idsTiendas as $key => $tienda){ //Sin filtrado
            $idTienda = $tienda["TCLAVE"];
            $incidencias = $database_super_soya->query(
                "SELECT fMovInc.folio AS 'FOLIO', fMovInc.factura AS 'FACTURA', CONCAT(SUBSTRING(fMovInc.fecha,9, 2),'-',SUBSTRING(fMovInc.fecha,6, 2), '-', SUBSTRING(fMovInc.fecha,1, 4)) AS 'FECHA', FArticulos.IDESC AS 'PRODUCTO', fMovInc.cantidad AS 'CANTIDAD',
                FORMAT(fMovInc.importe,2) AS 'IMPORTE', fCatInc.inc_descripcion AS 'INCIDENCIA', (CASE WHEN FDocProv.DPREVISADO = 1 THEN 'Solicitada' WHEN FDocProv.DPREVISADO = 2 THEN 'Solucionada'
				 ELSE 'campovacio' END) AS 'ESTADO', FProveedores.PRAZON as 'PROVEEDOR', fMovInc.pclave AS 'PCLAVE', fMovInc.tclave AS 'TCLAVE', fMovInc.iclave AS ICLAVE
                FROM fmovincidencias fMovInc
                INNER JOIN fincidencias fCatInc ON fMovInc.inc_clave = fCatInc.inc_clave
                INNER JOIN FArticulos ON fMovInc.iclave = FArticulos.ICLAVE
                INNER JOIN FProveedores ON FArticulos.PCLAVE = FProveedores.PCLAVE
                INNER JOIN FDocProv ON fMovInc.folio = FDocProv.DPFOLIO AND fMovInc.pclave = FDocProv.PCLAVE AND fMovInc.tclave = FDocProv.tclave
                WHERE fMovInc.FECHA BETWEEN :fecha_ini AND :fecha_fin AND fMovInc.tclave = :idTienda AND fCatInc.inc_descripcion != 'Se pidió en ODC, no llegó y no se FACTURO' ORDER BY fMovInc.fecha",
                [
                    ":fecha_ini" => $fi,
                    ":fecha_fin" => $ff,
                    ":idTienda" => $idTienda
                ]
            )->fetchAll();
            $idsTiendas[$key]["INCIDENCIAS"] = $incidencias;
	        }
	        $response["data"] = $idsTiendas;
    	} else {  
			
			
				$idsProveedorSingle = $database_super_soya->query(
				"SELECT DISTINCT(fmovincidencias.pclave) AS 'PCLAVE', FProveedores.PNOMBRE AS 'NOMBRE' FROM fmovincidencias
				INNER JOIN FProveedores ON fmovincidencias.pclave = FProveedores.PCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin AND fmovincidencias.pclave = :proveedor ORDER BY FProveedores.PNOMBRE",
				[
					":fecha_ini" => $fi,
					":fecha_fin" => $ff,
					":proveedor" => $idproveedor
				]
				)->fetchAll();

    		foreach($idsProveedorSingle as $key1 => $proveedor){ //Filtrado proveedor    				        			
            $incidencias = $database_super_soya->query(
                "SELECT fMovInc.folio AS 'FOLIO', fMovInc.factura AS 'FACTURA', CONCAT(SUBSTRING(fMovInc.fecha,9, 2),'-',SUBSTRING(fMovInc.fecha,6, 2), '-', SUBSTRING(fMovInc.fecha,1, 4)) AS 'FECHA', FArticulos.IDESC AS 'PRODUCTO', fMovInc.cantidad AS 'CANTIDAD',
                FORMAT(fMovInc.importe,2) AS 'IMPORTE', fCatInc.inc_descripcion AS 'INCIDENCIA', (CASE WHEN FDocProv.DPREVISADO = 1 THEN 'Solicitada' WHEN FDocProv.DPREVISADO = 2 THEN 'Solucionada'
				 ELSE 'campovacio' END) AS 'ESTADO', FProveedores.PRAZON as 'PROVEEDOR', fMovInc.pclave AS 'PCLAVE', fMovInc.tclave AS 'TCLAVE', fMovInc.iclave AS ICLAVE
                FROM fmovincidencias fMovInc                
				INNER JOIN FArticulos ON fMovInc.iclave = FArticulos.ICLAVE              
				INNER JOIN fincidencias fCatInc ON fMovInc.inc_clave = fCatInc.inc_clave
				INNER JOIN FDocProv ON fMovInc.folio = FDocProv.DPFOLIO AND fMovInc.PCLAVE= FDocProv.PCLAVE AND fMovInc.TCLAVE= FDocProv.TCLAVE
				INNER JOIN FProveedores ON fMovInc.PCLAVE = FProveedores.PCLAVE
                WHERE fMovInc.FECHA BETWEEN :fecha_ini AND :fecha_fin AND fMovInc.pclave = :idProveedor AND fCatInc.inc_descripcion != 'Se pidió en ODC, no llegó y no se FACTURO'",
                [
                    ":fecha_ini" => $fi,
                    ":fecha_fin" => $ff,                    
                    ":idProveedor" => $idproveedor
                ]
            )->fetchAll();
            $idsProveedorSingle[$key1]["INCIDENCIAS"] = $incidencias;
	        }
	        $response["data"] = $idsProveedorSingle;
			
    	}
    }else{
    	if ($idproveedor == "null") {
    		$idsTiendasSingle = $database_super_soya->query(
            "SELECT DISTINCT(fmovincidencias.tclave) AS 'TCLAVE', FTiendas.TNOMBRE AS 'NOMBRE' FROM fmovincidencias
            INNER JOIN FTiendas ON fmovincidencias.tclave = FTiendas.TCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin AND fmovincidencias.tclave = :tienda ORDER BY FTiendas.TNOMBRE",
            [
                ":fecha_ini" => $fi,
                ":fecha_fin" => $ff,
                ":tienda" => $idtienda
            ]
        	)->fetchAll();
	        foreach($idsTiendasSingle as $key1 => $tienda){ //filtrado tienda
	            $incidenciasS = $database_super_soya->query(
	                "SELECT fMovInc.folio AS 'FOLIO', fMovInc.factura AS 'FACTURA', CONCAT(SUBSTRING(fMovInc.fecha,9, 2),'-',SUBSTRING(fMovInc.fecha,6, 2), '-', SUBSTRING(fMovInc.fecha,1, 4)) AS 'FECHA', FArticulos.IDESC AS 'PRODUCTO', fMovInc.cantidad AS 'CANTIDAD',
	                FORMAT(fMovInc.importe,2) AS 'IMPORTE', fCatInc.inc_descripcion AS 'INCIDENCIA', (CASE WHEN FDocProv.DPREVISADO = 1 THEN 'Solicitada' WHEN FDocProv.DPREVISADO = 2 THEN 'Solucionada'
				 ELSE 'campovacio' END) AS 'ESTADO', FProveedores.PRAZON as 'PROVEEDOR', fMovInc.pclave AS 'PCLAVE', fMovInc.tclave AS 'TCLAVE', fMovInc.iclave AS ICLAVE
	                FROM fmovincidencias fMovInc
	                INNER JOIN fincidencias fCatInc ON fMovInc.inc_clave = fCatInc.inc_clave
	                INNER JOIN FArticulos ON fMovInc.iclave = FArticulos.ICLAVE
	                INNER JOIN FProveedores ON FArticulos.PCLAVE = FProveedores.PCLAVE
	                INNER JOIN FDocProv ON fMovInc.folio = FDocProv.DPFOLIO AND fMovInc.pclave = FDocProv.PCLAVE AND fMovInc.tclave = FDocProv.tclave
	                WHERE fMovInc.FECHA BETWEEN :fecha_ini AND :fecha_fin AND fMovInc.tclave = :idTienda AND fCatInc.inc_descripcion != 'Se pidió en ODC, no llegó y no se FACTURO' ORDER BY fMovInc.fecha",
	                [
	                    ":fecha_ini" => $fi,
	                    ":fecha_fin" => $ff,
	                    ":idTienda" => $idtienda
	                ]
	            )->fetchAll();
	            $idsTiendasSingle[$key1]["INCIDENCIAS"] = $incidenciasS;
	        }
	        $response["data"] = $idsTiendasSingle;
    	} else {
    		$idsTiendasSingle = $database_super_soya->query(
            "SELECT DISTINCT(fmovincidencias.tclave) AS 'TCLAVE', FTiendas.TNOMBRE AS 'NOMBRE' FROM fmovincidencias
            INNER JOIN FTiendas ON fmovincidencias.tclave = FTiendas.TCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin AND fmovincidencias.tclave = :tienda ORDER BY FTiendas.TNOMBRE",
            [
                ":fecha_ini" => $fi,
                ":fecha_fin" => $ff,
                ":tienda" => $idtienda
            ]
        	)->fetchAll();
	        foreach($idsTiendasSingle as $key1 => $tienda){ //filtrado tienda y proveedor
	            $incidenciasS = $database_super_soya->query(
	                "SELECT fMovInc.folio AS 'FOLIO', fMovInc.factura AS 'FACTURA', CONCAT(SUBSTRING(fMovInc.fecha,9, 2),'-',SUBSTRING(fMovInc.fecha,6, 2), '-', SUBSTRING(fMovInc.fecha,1, 4)) AS 'FECHA', FArticulos.IDESC AS 'PRODUCTO', fMovInc.cantidad AS 'CANTIDAD',
	                FORMAT(fMovInc.importe,2) AS 'IMPORTE', fCatInc.inc_descripcion AS 'INCIDENCIA', (CASE WHEN FDocProv.DPREVISADO = 1 THEN 'Solicitada' WHEN FDocProv.DPREVISADO = 2 THEN 'Solucionada'
				 ELSE 'campovacio' END) AS 'ESTADO', FProveedores.PRAZON as 'PROVEEDOR', fMovInc.pclave AS 'PCLAVE', fMovInc.tclave AS 'TCLAVE', fMovInc.iclave AS ICLAVE
	                FROM fmovincidencias fMovInc
	                INNER JOIN FArticulos ON fMovInc.iclave = FArticulos.ICLAVE              
					INNER JOIN fincidencias fCatInc ON fMovInc.inc_clave = fCatInc.inc_clave
					INNER JOIN FDocProv ON fMovInc.folio = FDocProv.DPFOLIO AND fMovInc.PCLAVE= FDocProv.PCLAVE AND fMovInc.TCLAVE= FDocProv.TCLAVE
					INNER JOIN FProveedores ON fMovInc.PCLAVE = FProveedores.PCLAVE
	                WHERE fMovInc.FECHA BETWEEN :fecha_ini AND :fecha_fin AND fMovInc.tclave = :idTienda AND fCatInc.inc_descripcion != 'Se pidió en ODC, no llegó y no se FACTURO' AND FProveedores.PCLAVE = :idProveedor ORDER BY fMovInc.fecha",
	                [
	                    ":fecha_ini" => $fi,
	                    ":fecha_fin" => $ff,
	                    ":idTienda" => $idtienda,
	                    ":idProveedor" => $idproveedor
	                ]
	            )->fetchAll();
	            $idsTiendasSingle[$key1]["INCIDENCIAS"] = $incidenciasS;
	        }
	        $response["data"] = $idsTiendasSingle;
    	}     	       
    }
    $response["TIENDAS"] = $idsTiendas;
    $response["PROVEEDORES"] = $idsProveedores;
    print_r(json_encode($response));
}, $entidad."get_incidencias_rango_fechas");

// ==================== GET DESGLOSE SUCURSAL ORDEN DE COMPRA PARA STATUS ===================
$router->map('GET', "$entidad/get_desglose/sucursales_orden_compra/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$fechaFin = $database_super_soya->select("FDocCompras",["fcomfechafin"],["dpfolio" => $_REQUEST["folio"]]);
	$sucursales = $database_super_soya->select("FDocCompras_Entregadas_CLEVER",
		["[><]FTiendas" => ["tclave" => "TCLAVE"]],
		[
			"TCLAVE" => Medoo\Medoo::raw('DISTINCT FDocCompras_Entregadas_CLEVER.tclave'),
			"FTiendas.TNOMBRE(TNOMBRE)",
			"FDocCompras_Entregadas_CLEVER.dpfolio(DPFOLIO)",
			"FDocCompras_Entregadas_CLEVER.ENTREGADO",
			"FECHA_CREACION",
			"FECHA_ACTUALIZACION"
		],
		[
			"FDocCompras_Entregadas_CLEVER.dpfolio" => $_REQUEST["folio"],
			"ORDER" => "FTiendas.TNOMBRE"
		]
	);
	foreach($sucursales as $key => $sucursal){
		//var_dump(strtotime($fechaFin["fcomfechafin"]." 00:00:00"));
		//Validación si no se modificó su estatus y la fecha limite ya pasó
		$hoy = new DateTime("now");
		$fecha_limite = new DateTime($fechaFin[0]["fcomfechafin"]);
		if($sucursal["FECHA_CREACION"] == $sucursal["FECHA_ACTUALIZACION"] && $hoy > $fecha_limite){
			$status = "2";
		}else{
			$status = $sucursal["ENTREGADO"];
		}
		$sucursales[$key]["STATUS"] = $status;
	}
	//$response["last"] = $database_super_soya->last();
	$response["data"] = $sucursales;
	print_r(json_encode($response));
}, $entidad."get_desglose_sucursales_orden_compra");

// ================ CAMBIAR STATUS DE ORDEN CANCELADA =====================
$router->map('PUT', "$entidad/cancelar_orden/change/status/", function(){
	global $database_super_soya;
	$response = ["response" => "success", "message" => "Orden de compra cancelada correctamente"];
	$database_super_soya->update("FDocCompras_Entregadas_CLEVER",
	[
		"ENTREGADO" => 3
	],
	[
		"DPFOLIO" => $_REQUEST["folio"]
	]);
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	//Restar productos de ODC de inventarios
	$productos = $database_super_soya->select("FMovArTiComp",["iclave","icant","tclave","dpfolio"],["dpfolio" => $_REQUEST["folio"]]);
	foreach($productos as $key => $producto){
		$id_tienda = $producto["tclave"];
		$database_super_soya->update("FArTi",
		[
			"ATEXIST[-]" => intval($producto["icant"])
		],
		[
			"TCLAVE" => $id_tienda,
			"ICLAVE" => $producto["iclave"]
		]);
	}
	//$response["productos"] = $productos;
	print_r(json_encode($response));
}, $entidad."cancelar_orden_change_status");

// ============== GET TOTAL PRODUCTOS PARA FILL RATE PROVEEDORES =================
$router->map('GET', "$entidad/get_total_productos/fill_rate_proveedor/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$total = $database_super_soya->query(
		"SELECT SUM(icant) AS TOTAL_PRODUCTOS FROM FMovArTiComp WHERE pclave = :id_prov AND dpmov = 'CM'",
		[
			":id_prov" => $_REQUEST["proveedor"]
		]
	)->fetchAll();
	$entregado = $database_super_soya->query(
		"SELECT SUM(ATMCANT) AS PRODUCTOS_ENT FROM FMovArTi WHERE PCLAVE = :id_prov AND ICLAVE != ATMREF AND ATMDESC = 'EM'",
		[
			":id_prov" => $_REQUEST["proveedor"]
		]
	)->fetchAll();
	$response["data"]["TOTAL"] = $total;
	$response["data"]["ENTREGADO"] = $entregado;
	print_r(json_encode($response));
}, $entidad."get_total_productos_fill_rate_proveedor");

// ================= GET ORDENES DE COMPRA PARA PROVISIÓN ENTRADAS =====================
$router->map('GET', "$entidad/get_ordenes_compra/provision_entradas/", function(){
	$idProv = $_REQUEST["proveedor"];
	$fechaI = $_REQUEST["fecha_ini"];
	$folioODC = $_REQUEST["folio"];
	global $database_super_soya;
	$where = ["ORDER" => ["fcomfechaini" => "DESC", "dpfolio" => "DESC"]];
	//Validación con params que llegan
	if($idProv != "null" && $fechaI != "" && $folioODC != ""){
		$where = array_merge($where, ["pclave" => $idProv, "fcomfechaini" => $fechaI, "dpfolio" => $folioODC]);
	}else if($idProv != "null" && $fechaI != ""){
		$where = array_merge($where, ["pclave" => $idProv, "fcomfechaini" => $fechaI]);
	}else if($fechaI != "" && $folioODC != ""){
		$where = array_merge($where, ["fcomfechaini" => $fechaI, "dpfolio" => $folioODC]);
	}else if($idProv != "null" && $folioODC != ""){
		$where = array_merge($where, ["pclave" => $idProv, "dpfolio" => $folioODC]);
	}else if($idProv != "null"){
		$where = array_merge($where, ["pclave" => $idProv]);
	}else if($fechaI != ""){
		$where = array_merge($where, ["fcomfechaini" => $fechaI]);
	}else if($folioODC != ""){
		$where = array_merge($where, ["dpfolio" => $folioODC]);
	}
	$response["response"] = "success";
	$ordenes = $database_super_soya->select("FDocCompras",["dpmov[Int]","dpfolio(FOLIO)[Int]","FECHA_INICIO" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechaini, '%d-%m-%Y')"),"FECHA_FIN" => Medoo\Medoo::raw("DATE_FORMAT(fcomfechafin, '%d-%m-%Y')"),"IMPORTE" => Medoo\Medoo::raw("FORMAT(fcomtotal, 2)"),"pclave"],$where);
	//$response["last"] = $database_super_soya->last();
	$response["data"] = $ordenes;
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad."get_ordenes_compra_provision_entradas");

// =============== GET FOLIO FACTURAS ODC P. PROVISION ENTRADAS ================
$router->map('GET', "$entidad/get_facturas/orden_compra/provision_entradas/", function(){
	$folio = $_REQUEST["folio"];
	global $database_super_soya;
	$response["response"] = "success";
	$facturas = $database_super_soya->query(
		"SELECT DISTINCT(dpfolio) AS FOLIO_FACTURA, FTiendas.TNOMBRE, ATMREF, ATMFECHA AS ULT_ACT, FTiendas.TCLAVE FROM FMovArTi 
		INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE WHERE ATMREF = :folio ORDER BY FTiendas.TNOMBRE",
		[
			":folio" => $folio
		]
	)->fetchAll();
	$response["data"] = $facturas;
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad."get_facturas_orden_compra_provision_entradas");

// =============== GET INFO FACTURA ODC P MODIFICAR PROVISION ENTRADAS ==============
$router->map('GET', "$entidad/get_data_factura/provision_entradas/antes_actualizar/", function(){
	$odc = $_REQUEST["orden"];
	$factura = $_REQUEST["factura"];
	$tienda = $_REQUEST["tienda"];
	global $database_super_soya;
	$response["response"] = "success";
	$infoGeneral = $database_super_soya->select("FMovArTi",["[><]FTiendas" => ["TCLAVE" => "TCLAVE"]],["DPFOLIO","ATMREF","ATMFECHA","FTiendas.TNOMBRE","FTiendas.TCLAVE","DPFOLIO(FACT_ANT)"],["ATMREF" => $odc, "DPFOLIO" => $factura, "FMovArTi.TCLAVE" => $tienda, "LIMIT" => 1]);
	$response["data"]["INFORMACION"] = $infoGeneral;
	//$response["last1"] = $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	$infoFactura = $database_super_soya->select("FDocProvXML",["dpfolio","xmlsubtotal","xmltotal","xmliva","xmlieps","xmlnombre","xmlfolio","xmluuid","xmlFecha"],["dpfolio" => $factura, "tclave" => $tienda]);
	$response["data"]["FACTURA_BEFORE"] = $infoFactura;
	//$response["last2"] = $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad."get_data_factura_provision_entradas_antes_actualizar");

// ================ UPDATE FACTURA PROVISION INCIDENCIAS Y DESCARGAR NUEVA FACTURA ===========
$router->map('PUT',"$entidad/update_factura/provision_entradas/", function(){
	global $database_super_soya;
	$response = ["response" => "success", "message" => "Factura actualizada correctamente"];
	$database_super_soya->update("FMovArTi",
	[
		"DPFOLIO" => $_REQUEST["facturaN"]
	],
	[
		"ATMREF" => $_REQUEST["odc"],
		"DPFOLIO" => $_REQUEST["facturaV"],
		"TCLAVE" => $_REQUEST["tienda"]
	]);
	if ($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
	}	
	$infoFactura = $database_super_soya->select("FDocProvXML",["dpfolio","xmlsubtotal","xmltotal","xmliva","xmlieps","xmlnombre","xmlfolio","xmluuid","xmlFecha"],["dpfolio" => $_REQUEST["facturaN"], "tclave" => $_REQUEST["tienda"]]);
	$response["data"] = $infoFactura;
	print_r(json_encode($response));
}, $entidad."update_factura_provision_entradas");

// ==================== UPDATE VALOR DE INCIDENCIAS (ESTADO DE FACTURA) ====================
$router->map( 'PUT', "$entidad/actualizar_valor_incidencia/", function() {
	global $database_super_soya;
	$response = ["response" => "success", "message" => "Activo Actualizado"];
	$json = file_get_contents("php://input"); 
	$incidencia = json_decode($json);
	$database_super_soya->update("FDocProv", 
		[	
			"DPREVISADO" => $incidencia->VALOR,			
		],
		[
			"DPFOLIO" => $incidencia->FOLIO,
			"TCLAVE" => $incidencia->TCLAVE,
			"PCLAVE" => $incidencia->PCLAVE,
		]
	);
	if ( $database_super_soya->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
    }
	print_r(json_encode($response));
}, $entidad."actualizar_valor_inc");

// ================ GET PRODUCTOS PROVEEDOR PRUEBA CONCEPTO MAX-MIN ==================
$router->map('GET', "$entidad/get_productos_proveedor/prueba_concepto_maximos/", function(){
	global $database_super_soya;
	$response = ["response" => "success"];
	$productos = $database_super_soya->select("FArticulos",["ICLAVE","PCLAVE","IDESC"],["PCLAVE" => $_REQUEST["proveedor"]]);
	if($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	//Tiempo de reposición en días
	$tiempoRepo = $_REQUEST["tiempoR"];
	//Get tiendas
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["ORDER" => "TNOMBRE"]);
	$response["TIENDAS"] = $tiendas;
	if($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	//Get días en rango de tiempo seleccionado
	$dias = $database_super_soya->query("SELECT FECHA AS DIA FROM pv_movimientos_enc WHERE FECHA BETWEEN :fechaI AND :fechaF AND ATMDESC = 'VT' GROUP BY FECHA, DAY(FECHA) ORDER BY FECHA",
	[
		":fechaI" => $_REQUEST["fi"],
		":fechaF" => $_REQUEST["ff"]
	])->fetchAll();
	if($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	//Iteramos cada producto del proveedor
	foreach($productos as $key => $producto){
		$clave_prod = $producto["ICLAVE"];
		$diaas = [];
		//Iteramos cada día
		foreach($dias as $key2 => $dia){
			$dia_esp = $dia["DIA"];
			$cantidad = $database_super_soya->query(
			"SELECT SUM(atmcant) AS CANTIDAD, tclave FROM pv_movimientos_det WHERE iclave = :clave AND atmfecha BETWEEN :diaI AND :diaF AND atmdesc = 'VT' GROUP BY tclave",
				[
					":clave" => $clave_prod,
					":diaI" => $dia_esp." 00:00:00",
					":diaF" => $dia_esp." 23:59:59",
				]
			)->fetchAll();
			//Agregamos la cantidad de productos vendidos en cada tienda
			foreach($cantidad as $ind => $cant){
				$tienda = $cant["tclave"];
				$diaas[$tienda][] = $cant["CANTIDAD"];
			}
			//$dias[$key][$key2]["last"] = $database_super_soya->last();
			if($database_super_soya->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		foreach($diaas as $keyD => $dia){
			//Get minimos y maximos de sistema viejo
			$valoresAnt = $database_super_soya->select("FArTi",["ATEXIST","ATMAX","ATMIN","ATINV"],["TCLAVE" => $keyD, "ICLAVE" => $producto["ICLAVE"]]);
			//Calculo valores de nuevo algoritmo
			$minimo = MIN($dia);
			$maximo = MAX($dia);
			//Calcular consumo promedio
			$promedio = array_sum($dia)/count($dia);
			//Calculo existencia minima
			$existenciaMinima = intval($minimo) * intval($tiempoRepo);
			//Calculo existencia máxima
			$existenciaMaxima = (($maximo) * intval($tiempoRepo)) + $existenciaMinima;
			//Calculo de punto de pedido
			$puntoPedido = round(($promedio * intval($tiempoRepo)) + $existenciaMinima);
			//Calculo de cantidad de pedido
			$cantidad_pedido = $existenciaMaxima - intval($valoresAnt[0]["ATEXIST"]);
			$diaas[$keyD]["VALORES"]["CONSUMO_MINIMO"] = intval($minimo);
			$diaas[$keyD]["VALORES"]["CONSUMO_MAXIMO"] = intval($maximo);
			$diaas[$keyD]["VALORES"]["PROMEDIO"] = floatval($promedio);
			$diaas[$keyD]["VALORES"]["MINIMO"] = intval($existenciaMinima);
			$diaas[$keyD]["VALORES"]["MAXIMO"] = intval($existenciaMaxima);
			$diaas[$keyD]["VALORES"]["PUNTO_PEDIDO"] = intval($puntoPedido);
			$diaas[$keyD]["VALORES"]["CANTIDAD_PEDIDO"] = intval($cantidad_pedido);
			$diaas[$keyD]["CANTIDADES"] = $valoresAnt;
		}
		//En en el caso de que la tienda no tenga ventas de ese producto en el rango seleccionado
		foreach($tiendas as $keyT => $tienda){
			if(!isset($diaas[$tienda["TCLAVE"]])){
				//Get minimos y maximos de sistema viejo
				$valoresAnt = $database_super_soya->select("FArTi",["ATEXIST","ATMAX","ATMIN","ATINV"],["TCLAVE" => $tienda["TCLAVE"], "ICLAVE" => $producto["ICLAVE"]]);
				//Calculo valores de nuevo algoritmo
				$minimo = 1;
				$maximo = 1;
				$promedio = 0;
				//Calculo existencia minima
				$existenciaMinima = intval($minimo) * intval($tiempoRepo);
				//Calculo existencia máxima
				$existenciaMaxima = (($maximo) * intval($tiempoRepo)) + $existenciaMinima;
				//Calculo de punto de pedido
				$puntoPedido = round(($promedio * intval($tiempoRepo)) + $existenciaMinima);
				$tiendaas[$key1]["PUNTO_PEDIDO"] = $puntoPedido;
				//Calculo de cantidad de pedido
				$cantidad_pedido = $existenciaMaxima - intval($valoresAnt[0]["ATEXIST"]);
				$diaas[$tienda["TCLAVE"]]["VALORES"]["CONSUMO_MINIMO"] = $minimo;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["CONSUMO_MAXIMO"] = $maximo;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["PROMEDIO"] = $promedio;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["MINIMO"] = $existenciaMinima;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["MAXIMO"] = $existenciaMaxima;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["PUNTO_PEDIDO"] = $puntoPedido;
				$diaas[$tienda["TCLAVE"]]["VALORES"]["CANTIDAD_PEDIDO"] = $cantidad_pedido;
				$diaas[$tienda["TCLAVE"]]["CANTIDADES"] = $valoresAnt;
			}
		}
		$productos[$key]["CANTIDADES"] = $diaas;
	}
	$response["data"] = $productos;
	print_r(json_encode($response));
}, $entidad."get_productos_proveedor_prueba_concepto_maximos");

// =============== GET VENTAS POR VENDEDOR RANGO DE FECHAS ===================
$router->map('GET', "$entidad/get_ventas_vendedor/tienda_rango_fechas/", function(){
	$idTienda = $_REQUEST["tienda"];
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	global $database_super_soya;
	$response["response"] = "success";
	//get dias entre rango de fechas
	$lang = $database_super_soya->query("SET SESSION lc_time_names = 'es_MX';")->fetchAll();
	$dias = $database_super_soya->query(
		"SELECT FECHA, DAY(FECHA) AS DIA, DAYNAME(FECHA) AS DIA_SEMANA FROM pv_movimientos_enc WHERE ATMFECHA BETWEEN :fi AND :ff AND ATMDESC = 'VT' AND FECHA != '0000-00-00'
		AND TCLAVE = :tienda GROUP BY FECHA, DAY(FECHA) ORDER BY FECHA",
		[
			":tienda" => $idTienda,
			":fi" => $fi." 00:00:00",
			":ff" => $ff." 23:59:59"
		]
	)->fetchAll();
	//Iterar cada uno de los vendedores en cada día
	$response["dias"] = $dias;
	$vendedores = $database_super_soya->query("SELECT DISTINCT ve_clave, FVendedores.VNCRNOMBRE FROM pv_movimientos_enc INNER JOIN FVendedores ON FVendedores.VNCRNUMERO = pv_movimientos_enc.ve_clave AND FVendedores.TCLAVE = pv_movimientos_enc.tclave WHERE atmfecha BETWEEN :fi AND :ff AND pv_movimientos_enc.tclave = :tienda AND ve_clave != 5 AND ve_clave != 6 AND ve_clave != 10 ORDER BY ve_clave",[":tienda" => $idTienda,":fi" => $fi." 00:00:00",":ff" => $ff." 23:59:59"])->fetchAll();
	foreach($vendedores as $key => $vendedor){
		$vend_esp = $vendedor["ve_clave"];
		$dias = $database_super_soya->query(
			"SELECT FECHA, DAY(FECHA) AS DIA, DAYNAME(FECHA) AS DIA_SEMANA FROM pv_movimientos_enc WHERE ATMFECHA BETWEEN :fi AND :ff AND ATMDESC = 'VT' AND FECHA != '0000-00-00'
			AND TCLAVE = :tienda GROUP BY FECHA, DAY(FECHA) ORDER BY FECHA",[":tienda" => $idTienda,":fi" => $fi." 00:00:00",":ff" => $ff." 23:59:59"])->fetchAll();
		foreach($dias as $key1 => $dia){
			$dia_esp = $dia["FECHA"];
			$infoVenta = $database_super_soya->query(
				"SELECT FTiendas.TNOMBRE AS TIENDA, COUNT(DISTINCT pv_movimientos_enc.num_ticket) AS TICKETS, FORMAT(SUM(atmcant),0) AS PRODUCTOS FROM pv_movimientos_enc
				INNER JOIN FTiendas ON pv_movimientos_enc.tclave = FTiendas.TCLAVE INNER JOIN pv_movimientos_det ON pv_movimientos_det.num_ticket = pv_movimientos_enc.num_ticket 
				AND pv_movimientos_det.tclave = pv_movimientos_enc.tclave WHERE pv_movimientos_enc.TCLAVE = :tienda AND pv_movimientos_enc.ve_clave = :vendedor
				AND pv_movimientos_enc.atmfecha BETWEEN :diaI AND :diaF AND pv_movimientos_enc.atmdesc = 'VT'",
				[
					":tienda" => $idTienda,
					":vendedor" => $vend_esp,
					":diaI" => $dia_esp." 00:00:00",
					":diaF" => $dia_esp." 23:59:59"
				]
			)->fetchAll();
			$dias[$key1] = $infoVenta;
			$importe = $database_super_soya->query(
				"SELECT FORMAT(SUM(importe_total - (importe_iva + importe_ieps)),2) AS IMPORTE FROM pv_movimientos_enc WHERE pv_movimientos_enc.TCLAVE = :tienda AND pv_movimientos_enc.ve_clave = :vendedor AND pv_movimientos_enc.atmfecha BETWEEN :diaI AND :diaF AND pv_movimientos_enc.atmdesc = 'VT'",
				[
					":tienda" => $idTienda,
					":vendedor" => $vend_esp,
					":diaI" => $dia_esp." 00:00:00",
					":diaF" => $dia_esp." 23:59:59"
				]
			)->fetchAll();
			$dias[$key1]["IMPORTE"] = $importe[0]["IMPORTE"];
		}
		$vendedores[$key]["VENTAS"] = $dias;
		$totalprod = $database_super_soya->query(
			"SELECT COUNT(DISTINCT pv_movimientos_enc.num_ticket) AS TICKETS, FORMAT(SUM(atmcant),0) AS PRODUCTOS FROM pv_movimientos_enc
			INNER JOIN pv_movimientos_det ON pv_movimientos_det.num_ticket = pv_movimientos_enc.num_ticket 
			AND pv_movimientos_det.tclave = pv_movimientos_enc.tclave WHERE pv_movimientos_enc.TCLAVE = :tienda AND pv_movimientos_enc.ve_clave = :vendedor
			AND pv_movimientos_enc.atmfecha BETWEEN :fi AND :ff AND pv_movimientos_enc.atmdesc = 'VT'",
			[
				":tienda" => $idTienda,
				":fi" => $fi." 00:00:00",
				":ff" => $ff." 23:59:59",
				":vendedor" => $vend_esp
			]
			)->fetchAll();
		$vendedores[$key]["TOTAL"] = $totalprod;
		$totalVenta = $database_super_soya->query(
			"SELECT FORMAT(SUM(importe_total - (importe_iva + importe_ieps)),2) AS IMPORTE FROM pv_movimientos_enc WHERE pv_movimientos_enc.TCLAVE = :tienda AND pv_movimientos_enc.ve_clave = :vendedor AND pv_movimientos_enc.atmfecha BETWEEN :fi AND :ff AND pv_movimientos_enc.atmdesc = 'VT'",
			[
				":tienda" => $idTienda,
				":fi" => $fi." 00:00:00",
				":ff" => $ff." 23:59:59",
				":vendedor" => $vend_esp
			]
		)->fetchAll();
		array_push($vendedores[$key]["TOTAL"][0], $totalVenta[0]);
	}
	$response["VENTAS"] = $vendedores;
	print_r(json_encode($response));
}, $entidad."get_ventas_vendedor_tienda_rango_fechas");

// ================= GET PAGOS PROVEEDORES PROGRAMADOS PARA PAGO ====================
	$router->map('GET', "$entidad/obtener/pagos/proveedores/filtros/", function(){
		global $database_super_soya;
		$id_prov = $_REQUEST["proveedor"];
		$id_tienda = $_REQUEST["tienda"];
		$fechaPago = $_REQUEST["fecha"];
		$response["response"] = "success";

		$date = date('Y-m-d',strtotime($fechaPago));
		$month_int = (int) date('m', strtotime($fechaPago));
		if ($month_int < 4){
			$primerdia = date('Y-m-d',strtotime($fechaPago . "-12 month")); 
		}
		else{
			$primerdia = date('Y-m-d', strtotime('first day of january this year'));
		}

	/* 	$response["Dia"] = $date;
		$response["Primer Dia"] = $primerdia; */

		//Validar si no se recibió id_tienda
		if($id_tienda == "null"){
			//Si no se le manda una fecha
			if($fechaPago == ""){
				$resultados = $database_super_soya->query(
					"SELECT FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.TCLAVE AS TIENDA_CLAVE, FTiendas.TNOMBRE AS TIENDA_NOMBRE, FDocProv.PCLAVE AS PROV_CLAVE, FProveedores.PRAZON AS PROV_RAZON_SOCIAL, FDocProv.DPMOVIMIENTO AS TM, FDocProv.DPFOLIO AS FOLIO, FDocProv.DPREFFACTURA AS FACTURA,
					FORMAT(CASE WHEN FDocProv.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * FDocProvXML.xmltotal) 
									ELSE FDocProvXML.xmltotal END, 2) AS IMPORTE,
					fproveedores_ext.vch_2 AS BANCO, fproveedores_ext.vch_3 AS NO_CUENTA, FDocProvXML.xmlieps AS IEPS, FDocProvXML.xmluuid AS UUID, FDocProvXML.xmltotal AS TOTAL_SF, FDocProvXML.xmliva AS IVA_SF, FB_Cuentas.fbcta AS TNDA_CUENTA, FDocProv.DPCOMENTARIO AS COMENTARIO, FDocProv.DPTOTAL AS TOTAL FROM FDocProv INNER JOIN FTiendas ON FDocProv.tclave = FTiendas.TCLAVE INNER JOIN FProveedores ON FDocProv.pclave = FProveedores.PCLAVE INNER JOIN fproveedores_ext ON FDocProv.pclave = fproveedores_ext.PCLAVE INNER JOIN FDocProvXML 
					ON FDocProvXML.xmlfolio = FDocProv.DPREFFACTURA AND FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE AND FDocProvXML.dpfolio = FDocProv.DPFOLIO INNER JOIN FB_Cuentas ON FB_Cuentas.tclave = FDocProv.TCLAVE WHERE FDocProv.pclave = :id_prov AND FDocProv.DPREVISADO = 4 AND FB_Cuentas.fbactiva = 1 ORDER BY FDocProv.DPFECHAINGRESO, FTiendas.TNOMBRE",
					[
						":id_prov" => $id_prov,
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				/* $total = $database_super_soya->query(
					"SELECT FORMAT(SUM(DPTOTAL), 2) AS TOTAL FROM FDocProv WHERE FDocProv.pclave = :id_prov AND FDocProv.DPREVISADO = 4",
					[
						":id_prov" => $id_prov,	
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				$response["data"] = ["PAGOS" => $resultados, "TOTAL" => $total]; */
			}else{
				$resultados = $database_super_soya->query(
					"SELECT FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.TCLAVE AS TIENDA_CLAVE, FTiendas.TNOMBRE AS TIENDA_NOMBRE, FDocProv.PCLAVE AS PROV_CLAVE, FProveedores.PRAZON AS PROV_RAZON_SOCIAL, FDocProv.DPMOVIMIENTO AS TM, FDocProv.DPFOLIO AS FOLIO, FDocProv.DPREFFACTURA AS FACTURA,
					FORMAT(CASE WHEN FDocProv.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * FDocProvXML.xmltotal) 
									ELSE FDocProvXML.xmltotal END, 2) AS IMPORTE,
					fproveedores_ext.vch_2 AS BANCO, fproveedores_ext.vch_3 AS NO_CUENTA, FDocProvXML.xmlieps AS IEPS, FDocProvXML.xmluuid AS UUID, FDocProvXML.xmltotal AS TOTAL_SF, FDocProvXML.xmliva AS IVA_SF, FB_Cuentas.fbcta AS TNDA_CUENTA, FDocProv.DPCOMENTARIO AS COMENTARIO, FDocProv.DPTOTAL AS TOTAL FROM FDocProv INNER JOIN FTiendas ON FDocProv.tclave = FTiendas.TCLAVE INNER JOIN FProveedores ON FDocProv.pclave = FProveedores.PCLAVE INNER JOIN fproveedores_ext ON FDocProv.pclave = fproveedores_ext.PCLAVE INNER JOIN FDocProvXML 
					ON FDocProvXML.xmlfolio = FDocProv.DPREFFACTURA AND FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE AND FDocProvXML.dpfolio = FDocProv.DPFOLIO INNER JOIN FB_Cuentas ON FB_Cuentas.tclave = FDocProv.TCLAVE WHERE FDocProv.pclave = :id_prov AND (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND FDocProv.DPREVISADO = 4 AND FB_Cuentas.fbactiva = 1 ORDER BY FDocProv.DPFECHAINGRESO, FTiendas.TNOMBRE",
					[
						":id_prov" => $id_prov,
						":fecha" => $date,
						":primerdia" => $primerdia
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				/* $total = $database_super_soya->query(
					"SELECT FORMAT(SUM(DPTOTAL), 2) AS TOTAL FROM FDocProv WHERE FDocProv.pclave = :id_prov AND (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND FDocProv.DPREVISADO = 4",
					[
						":id_prov" => $id_prov,
						":fecha" => $date,
						":primerdia" => $primerdia
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				$response["data"] = ["PAGOS" => $resultados, "TOTAL" => $total]; */
			}
		}else{
			if($fechaPago == ""){
				$resultados = $database_super_soya->query(
					"SELECT FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.TCLAVE AS TIENDA_CLAVE, FTiendas.TNOMBRE AS TIENDA_NOMBRE, FDocProv.PCLAVE AS PROV_CLAVE, FProveedores.PRAZON AS PROV_RAZON_SOCIAL, FDocProv.DPMOVIMIENTO AS TM, FDocProv.DPFOLIO AS FOLIO, FDocProv.DPREFFACTURA AS FACTURA,
					FORMAT(CASE WHEN FDocProv.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * FDocProvXML.xmltotal) 
									ELSE FDocProvXML.xmltotal END, 2) AS IMPORTE,
					fproveedores_ext.vch_2 AS BANCO, fproveedores_ext.vch_3 AS NO_CUENTA, FDocProvXML.xmlieps AS IEPS, FDocProvXML.xmluuid AS UUID, FDocProvXML.xmltotal AS TOTAL_SF, FDocProvXML.xmliva AS IVA_SF, FB_Cuentas.fbcta AS TNDA_CUENTA, FDocProv.DPCOMENTARIO AS COMENTARIO, FDocProv.DPTOTAL AS TOTAL FROM FDocProv INNER JOIN FTiendas ON FDocProv.tclave = FTiendas.TCLAVE INNER JOIN FProveedores ON FDocProv.pclave = FProveedores.PCLAVE INNER JOIN fproveedores_ext ON FDocProv.pclave = fproveedores_ext.PCLAVE INNER JOIN FDocProvXML ON FDocProvXML.xmlfolio = FDocProv.DPREFFACTURA AND FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE AND FDocProvXML.dpfolio = FDocProv.DPFOLIO INNER JOIN FB_Cuentas ON FB_Cuentas.tclave = FDocProv.TCLAVE WHERE FDocProv.pclave = :id_prov AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4 AND FB_Cuentas.fbactiva = 1 ORDER BY FDocProv.DPFECHAINGRESO, FTiendas.TNOMBRE",
					[
						":id_prov" => $id_prov,
						":id_tienda" => $id_tienda
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				/* $total = $database_super_soya->query(
					"SELECT FORMAT(SUM(DPTOTAL), 2) AS TOTAL FROM FDocProv WHERE FDocProv.pclave = :id_prov AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4",
					[
						":id_prov" => $id_prov,
						":id_tienda" => $id_tienda
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				$response["data"] = ["PAGOS" => $resultados, "TOTAL" => $total]; */
			}else{
				$resultados = $database_super_soya->query(
					"SELECT FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.TCLAVE AS TIENDA_CLAVE, FTiendas.TNOMBRE AS TIENDA_NOMBRE, FDocProv.PCLAVE AS PROV_CLAVE, FProveedores.PRAZON AS PROV_RAZON_SOCIAL, FDocProv.DPMOVIMIENTO AS TM, FDocProv.DPFOLIO AS FOLIO, FDocProv.DPREFFACTURA AS FACTURA,
					FORMAT(CASE WHEN FDocProv.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * FDocProvXML.xmltotal) 
									ELSE FDocProvXML.xmltotal END, 2) AS IMPORTE,
					fproveedores_ext.vch_2 AS BANCO, fproveedores_ext.vch_3 AS NO_CUENTA, FDocProvXML.xmlieps AS IEPS, FDocProvXML.xmluuid AS UUID, FDocProvXML.xmltotal AS TOTAL_SF, FDocProvXML.xmliva AS IVA_SF, FB_Cuentas.fbcta AS TNDA_CUENTA, FDocProv.DPCOMENTARIO AS COMENTARIO, FDocProv.DPTOTAL AS TOTAL FROM FDocProv INNER JOIN FTiendas ON FDocProv.tclave = FTiendas.TCLAVE INNER JOIN FProveedores ON FDocProv.pclave = FProveedores.PCLAVE INNER JOIN fproveedores_ext ON FDocProv.pclave = fproveedores_ext.PCLAVE INNER JOIN FDocProvXML ON FDocProvXML.xmlfolio = FDocProv.DPREFFACTURA AND FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE AND FDocProvXML.dpfolio = FDocProv.DPFOLIO INNER JOIN FB_Cuentas ON FB_Cuentas.tclave = FDocProv.TCLAVE WHERE FDocProv.pclave = :id_prov AND (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4 AND FB_Cuentas.fbactiva = 1 ORDER BY FDocProv.DPFECHAINGRESO, FTiendas.TNOMBRE",
					[
						":id_prov" => $id_prov,
						":id_tienda" => $id_tienda,
						":fecha" => $date,
						":primerdia" => $primerdia
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				/* $total = $database_super_soya->query(
					"SELECT FORMAT(SUM(DPTOTAL), 2) AS TOTAL FROM FDocProv WHERE FDocProv.pclave = :id_prov AND (FDocProv.DPFECHAPAGO BETWEEN :primerdia AND :fecha) AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4",
					[
						":id_prov" => $id_prov,
						":id_tienda" => $id_tienda,
						":fecha" => $date,
						":primerdia" => $primerdia
					]
				)->fetchAll();
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
				}
				$response["data"] = ["PAGOS" => $resultados, "TOTAL" => $total]; */
			}
		}

		$importeAcumulado = 0;
		foreach ($resultados as $resultado) {
			$importeAcumulado += floatval(str_replace(",", "", $resultado["IMPORTE"]));
		}

		$response["data"] = ["PAGOS" => $resultados, "TOTAL" => number_format($importeAcumulado, 2)];

		print_r(json_encode($response));
	}, $entidad."obtener_pagos_proveedores_filtros_");

// ============== ACTUALIZAR ESTATUS PAGO PROVEEDORES PAGADO ========================
	$router->map('PUT', "$entidad/update/status/pago/proveedores/pagado/", function(){
		global $database_super_soya;
		/* $id_prov = $_REQUEST["proveedor"];
		$id_tienda = $_REQUEST["tienda"];
		$fecha = $_REQUEST["fecha"]; */
		//Verificar los filtros validos

		$json = file_get_contents("php://input"); 
		$pagos = json_decode($json);

		/* $where = "";
		$params = [];
		if($id_tienda == "null"){
			if($fecha == ""){
				$where = "WHERE FDocProv.pclave = :id_prov AND FDocProv.DPREVISADO = 4";
				$params = [
					":id_prov" => $id_prov
				];
			}else{
				$where = "WHERE FDocProv.pclave = :id_prov AND FDocProv.DPFECHAPAGO = :fecha_pago AND FDocProv.DPREVISADO = 4";
				$params = [
					":id_prov" => $id_prov,
					":fecha_pago" => $fecha
				];
			}
		}else{
			if($fecha == ""){
				$where = "WHERE FDocProv.pclave = :id_prov AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4";
				$params = [
					":id_prov" => $id_prov,
					":id_tienda" => $id_tienda
				];
			}else{
				$where = "WHERE FDocProv.pclave = :id_prov AND FDocProv.DPFECHAPAGO = :fecha_pago AND FDocProv.TCLAVE = :id_tienda AND FDocProv.DPREVISADO = 4";
				$params = [
					":id_prov" => $id_prov,
					":id_tienda" => $id_tienda,
					":fecha_pago" => $fecha
				];
			}
		} */
		//Obtener registros a modificar
		/* $pagosPagar = $database_super_soya->query(
			"SELECT TCLAVE, DPREFFACTURA, DPFOLIO FROM FDocProv $where",
			$params
		)->fetchAll();
		if ($database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
		}
		$response = ["response" => "success", "data" => $pagosPagar]; */

		$response = ["response" => "success"];

		//Actualizar estatus y fecha real de pago
		foreach($pagos as $key => $pago){
			$database_super_soya->update("FDocProv",[
				"DPREVISADO" => 2,
				"DPFECHAREALPAGO" => Medoo\Medoo::raw("NOW()"),
				"UDDATE" => Medoo\Medoo::raw("NOW()")
			],
			[
				"TCLAVE" => $pago->TIENDA_CLAVE,
				"DPREFFACTURA" => $pago->FACTURA
			]);
			if ($database_super_soya->error()[2] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database_super_soya->error()[2]];
			}
		}
		print_r(json_encode($response));
	}, $entidad."_update_status_pago_proveedores_pagado_");

// ================== INSERTAR INTERFAZ PAGO BANCARIO PROVEEDORES ====================
$router->map('POST', "$entidad/insertar/pago_bancario/proveedores/", function(){
	global $database_super_soya;
	$json = file_get_contents("php://input"); 
	$dataBancaria = json_decode($json);	
	$response = ["response" => "success", "messsage" => "Información insertada correctamente"];
	foreach ($dataBancaria->ARREGLO as $key => $item) {
		$database_super_soya->insert("Pagos_proveedores_interfaces_CLEVER",
		[
			"PCLAVE" => $item->pclave,
			"FOLIO" => $dataBancaria->FOLIO,
			"NO_CUENTA" => $item->numCuenta,
			"IMPORTE" => $item->importe,
			"CONCEPTO" => $dataBancaria->MOTIVO,
			"FOLIO_ALT" => $item->rfc,
			"FECHA" => $dataBancaria->FECHA1,
			"FECHA_2" => $dataBancaria->FECHA1,
		]);
		$response["IDs"][$key]=$database_super_soya->id();
		if ($database_super_soya->error()[2] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
			return false;
		}
	}	
	print_r(json_encode($response));
}, $entidad."_insertar_pago_bancario_proveedores_");

// ================ OBTENER INTERFAZ PAGO BANCARIO PROVEEDORES P REPORTE =================
$router->map('GET', "$entidad/obtener/interfaz/pago_bancario/proveedores/", function(){
	global $database_super_soya;
	$ids = $_REQUEST["ids"];
	$identificadores = explode(",", $ids);
	foreach ($identificadores as $key => $id) {
		$directo = $database_super_soya->query(
		"SELECT Pagos_proveedores_interfaces_CLEVER.PCLAVE, FOLIO, NO_CUENTA, IMPORTE, CONCEPTO, FOLIO_ALT, FECHA FROM Pagos_proveedores_interfaces_CLEVER INNER JOIN
		fproveedores_ext ON Pagos_proveedores_interfaces_CLEVER.PCLAVE = fproveedores_ext.pclave WHERE fproveedores_ext.vch_2 = 'Banorte' AND Pagos_proveedores_interfaces_CLEVER.ID = :id",
		[
			":id" => $id
		]
		)->fetchAll();
		if ($database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
		}
		$interbancario = $database_super_soya->query(
			"SELECT Pagos_proveedores_interfaces_CLEVER.PCLAVE, FOLIO, NO_CUENTA, IMPORTE, CONCEPTO, FOLIO_ALT, FECHA, FECHA_2 FROM Pagos_proveedores_interfaces_CLEVER INNER JOIN
			fproveedores_ext ON Pagos_proveedores_interfaces_CLEVER.PCLAVE = fproveedores_ext.pclave WHERE fproveedores_ext.vch_2 != 'Banorte' AND Pagos_proveedores_interfaces_CLEVER.ID = :id",
			[
				":id" => $id
			]
		)->fetchAll();
		if ($database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
		}
		$directos[$key] = $directo;
		$interbancarios[$key] = $interbancario;
	}
	$response["response"] = "success";
	$response["data"] = ["DIRECTOS" => $directos, "INTERBANCARIOS" => $interbancarios];
	print_r(json_encode($response));
}, $entidad."_obtener_interfaz_pago_bancario_proveedores_");

// ================ OBTENCION DATOS INTERFAZ PROVISION ENTRADAS DIA ===================
$router->map('GET', "$entidad/get_entrada_mercancias/diarias/interfaz/", function(){
	global $database_super_soya;
	$fecha = $_REQUEST["dia"];
	$response["response"] = "success";
	$entradas = $database_super_soya->query(
		"SELECT FDocProv.DPREVISADO, FDocProv.PCLAVE, FDocProv.DPFECHAINGRESO, FDocProvXML.xmlFecha, FDocProv.DPREFFACTURA, FDocProvXML.xmlsubtotal, FDocProvXML.xmltotal, FDocProvXML.xmliva, FDocProvXML.xmlieps, FDocProvXML.xmlnombre, FDocProvXML.xmluuid, FDocProv.UDDATE 
		FROM FDocProv 
		INNER JOIN FDocProvXML ON FDocProv.DPREFFACTURA = FDocProvXML.xmlfolio AND FDocProv.TCLAVE = FDocProvXML.tclave AND FDocProv.PCLAVE = FDocProvXML.pclave 
		INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE
		WHERE FDocProv.DPMOVIMIENTO = 'EM' AND DPFECHAINGRESO = :fecha AND FDocProv.DPREVISADO = 1 
		ORDER BY FProveedores.PRAZON, FDocProvXML.xmlFecha",
		[
			":fecha" => $fecha
		]
	)->fetchAll();
	if ($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
	}
	$response["data"] = $entradas;
	print_r(json_encode($response));
}, $entidad."_get_entrada_mercancias_diarias_interfaz_");

// ==================== OBTENCION DATOS INTERFAZ TRASPASOS DIA ======================
$router->map('GET', "$entidad/get_traspasos_mercancia/diarias/interfaz/", function(){
	global $database_super_soya;
	$fecha = $_REQUEST["fecha"];
	$response["response"] = "success";
	$traspasos = $database_super_soya->query(
		"SELECT FDocProv.TCLAVE AS TIENDA, FDocProv.DPREFFACTURA AS FACTURA, FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPTOTAL AS TOTAL, REPLACE(FORMAT((FDocProv.DPTOTAL - FDocProv.DPIVA),4),',','') AS SUBTOTAL, FDocProv.DPMOVIMIENTO AS TIPO_MOVIMIENTO, ftiendas_ext.vch_2, ftiendas_ext.vch_3 
		FROM FDocProv 
		INNER JOIN ftiendas_ext ON FDocProv.TCLAVE = ftiendas_ext.tclave 
		INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE 
		WHERE FDocProv.DPMOVIMIENTO = 'EM' AND FDocProv.PCLAVE = 1 AND FDocProv.DPFECHAINGRESO = :fecha 
		ORDER BY FProveedores.PRAZON ",
		[
			":fecha" => $fecha
		]
	)->fetchAll();
	if ($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
	}
	$response["data"] = $traspasos;
	print_r(json_encode($response));
}, $entidad."_get_traspasos_mercancia_diarias_interfaz_");

// ================= INSERTAR FACTURAS PROGRAMADOS EN TABLA =======================
$router->map('POST', "$entidad/insert_facturas_programados/historico/", function(){
	global $database_super_soya;
	$json = file_get_contents("php://input"); 
	$facturas = json_decode($json);	
	$response = ["response" => "success", "message" => "Facturas almacenadas correctamente"];
	//Si es estado 0 significa que se programan para pago
	if($facturas->ESTADO == "0"){
		foreach($facturas->FACTURAS as $key => $factura)
		{
			$idFactura = $database_super_soya->get("FFacturasProgramadas",["ID"],["FOLIO"=>$factura->folio, "FACTURA"=>$factura->factura, "TCLAVE"=>$factura->tclave, "PCLAVE"=>$factura->pclave, "PROGRAMADO"=>1, "ORDER"=>["ID"=>"DESC"]]);
			if($idFactura == null)
				$database_super_soya->insert("FFacturasProgramadas",[
					"PCLAVE" => $factura->pclave,
					"TCLAVE" => $factura->tclave,
					"NO_CUENTA" => $factura->numCuenta,
					"BANCO" => $factura->banco,
					"IMPORTE" => $factura->importe,
					"FOLIO" => $factura->folio,
					"FACTURA" => $factura->factura,
					"PROGRAMADO" => 0,
					"FECHA" => Medoo\Medoo::raw("NOW()")
				]);
			else
				$database_super_soya->update("FFacturasProgramadas",
				[
					"PROGRAMADO" => 0
				],
				[
					"FOLIO" => $factura->folio,
					"FACTURA" => $factura->factura,
					"ID" => $idFactura["ID"]
				]);
			if ($database_super_soya->error()[2] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
				return false;
			}
			$response = ["response" => "success", "message" => "Facturas almacenadas correctamente"];
		}
	}else{//Si es estado 1 significa que se desprograman de pago
		foreach($facturas->FACTURAS as $key => $factura){
			$idFactura = $database_super_soya->get("FFacturasProgramadas",["ID"],["FOLIO"=>$factura->folio, "FACTURA"=>$factura->factura,"TCLAVE"=>$factura->tclave,"PCLAVE"=>$factura->pclave,"PROGRAMADO"=>0, "ORDER"=>["ID"=>"DESC"]]);
			$database_super_soya->update("FFacturasProgramadas",
			[
				"PROGRAMADO" => 1
			],
			[
				"FOLIO" => $factura->folio,
				"FACTURA" => $factura->factura,
				"ID" => $idFactura["ID"]
			]);
			if ($database_super_soya->error()[2] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizaron los registro(s)", "error"=>$database->error()[2]];
				return false;
			}
			$response = ["response" => "success", "message" => "Facturas almacenadas correctamente"];
		}
	}
	$response["FACTURASS"] = $facturas;
	$response["IDF"] = $idFactura;
	print_r(json_encode($response));
}, $entidad."_insert_facturas_programados_historico_");

// ================ OBTENER FACTURAS PROGRAMADAS PAGO PARA INTERFAZ PAGO ==============
$router->map('GET', "$entidad/obtener/facturas_programadas_pago/interfaz_pago/", function(){
	global $database_super_soya;
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	$response["response"] = "success";
	$facturasP = /*$database_super_soya->select("FFacturasProgramadas",["[><]FProveedores" => ["PCLAVE" => "PCLAVE"]],["ID","FFacturasProgramadas.PCLAVE","TCLAVE","NO_CUENTA","BANCO","IMPORTE"=>Medoo\Medoo::raw("FORMAT(IMPORTE,2)"),"FOLIO","FACTURA","FECHA","FProveedores.PRFC(RFC)"],["FECHA[<>]" => [$fi,$ff], "PROGRAMADO" => 0, "ORDER" => "FECHA"]);*/
				$database_super_soya->query(
					"SELECT 
					P.PCLAVE PCLAVE, T.TCLAVE TCLAVE, DX.xmlfolio FACTURA, DP.DPFOLIO FOLIO, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) NO_CUENTA,
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS BANCO, 
					FORMAT(DX.xmltotal,2) IMPORTE, DATE_FORMAT(DP.DPFECHAPAGO, '%Y-%m-%d') FECHA, P.PRFC RFC
					
										
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = 'EM' AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND DP.DPREVISADO = 4
					AND DP.DPFOLIO = DX.DPFOLIO AND (DP.UDDATE BETWEEN :fi AND :ff)
					
					ORDER BY PCLAVE ASC, FECHA DESC",
					[
						":fi" => $fi,
						":ff" => $ff
					]
				)->fetchAll();


	$response["data"] = $facturasP;
	print_r(json_encode($response));
}, $entidad."_obtener_facturas_programadas_pago_interfaz_pago_");

// ======= OBTENER LISTA DE TIENDAS PARA EXCEL SOLICITAR COMPRAS SEND TO PROVEEDOR ========
$router->map('GET', "$entidad/obtener_lista_tiendas/nombres/excel_to_proveedor/", function(){
	global $database_super_soya;
	$response = ["response" => "success"];
	$ids = explode(",", $_REQUEST["ids"]);
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["TCLAVE" => $ids, "ORDER" => "TCLAVE"]);
	$response["data"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."_obtener_lista_tiendas_nombres_excel_to_proveedor");

// ====================== OBTENER PROVEEDORES LISTA DE FACTURAS =========================
$router->map('GET', "$entidad/get_all_proveedores/lista_facturas/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$proveedores = $database_super_soya->select("FProveedores",["PCLAVE(ID)","PRAZON(NOMBRE)"],["PACTIVO" => "1"]);
	$response["data"] = $proveedores;
	print_r(json_encode($response));
}, $entidad."_get_all_proveedores_lista_facturas_");

// ================== OBTENER EMAIL PROVEEDOR TO SEND NOTIFICACION ====================
$router->map('GET', "$entidad/get_email_proveedor/send_notificacion/", function(){
	$idProv = $_REQUEST["id"];
	global $database_super_soya;
	$response["response"] = "success";
	$email = $database_super_soya->select("FProveedores",["PCLAVE","PNOMBRE","PEMAIL"],["PCLAVE" => $idProv]);
	if ($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database->error()[2]];
	}
	$response["data"] = $email;
	print_r(json_encode($response));
}, $entidad."_get_email_proveedor_send_notificacion_");

// ================ UPDATE FECHA FACTURAS PROGRAMADAS INTERFAZ DE PAGO ===============
/*$router->map('PUT', "$entidad/update/fecha_factura/programadas_interfaces/", function(){
	global $database_super_soya;
	$json = file_get_contents("php://input"); 
	$ids = json_decode($json);
	$response = ["response" => "success", "message" => "Fechas actualizadas correctamente"];
	foreach($ids->ID as $key => $id){
		$database_super_soya->update("FFacturasProgramadas",
		[
			"FECHA" => $ids->FECHA,
			"UDDATE" => Medoo\Medoo::raw("NOW()")
		],
		[
			"ID" => $id
		]);
		if ($database_super_soya->error()[2] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database_super_soya->error()[2]];
		}
	}	
	print_r(json_encode($response));
}, $entidad."_update_fecha_factura_programadas_interfaces_");*/

$router->map('PUT', "$entidad/update/fecha_factura/programadas_interfaces/", function(){
	global $database_super_soya;
	$json = file_get_contents("php://input"); 
	$interfaces = json_decode($json);
	$response = ["response" => "success", "message" => "Fechas actualizadas correctamente"];
	$response["facturas"] = $interfaces->FACTURAS;
	$response["fecha"] = $interfaces->FECHA;
	foreach($interfaces->FACTURAS as $factura) 
	{
		$database_super_soya->update("FDocProv",
		[
			"DPFECHAPAGO" => $interfaces->FECHA,
			"UDDATE" => Medoo\Medoo::raw("NOW()")
		],
		[
			"DPREFFACTURA" => $factura->FACTURA,
			"DPFOLIO" => $factura->FOLIO
		]);
		$response["consulta"] = $database_super_soya->last();
		$response["registros"] = $database_super_soya->rowCount();
		if ($database_super_soya->error()[2] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database_super_soya->error()[2]];
		}
	}	
	print_r(json_encode($response));
}, $entidad."_update_fecha_factura_programadas_interfaces_");

// =============== GET ODC MARCADAS COMO ENTREGADAS ENTRE DOS FECHAS ================
$router->map('GET', "$entidad/get_ordenes_compra/entregadas/", function(){
	global $database_super_soya;
	$proveedor = $_REQUEST["id_prov"];
	$fi = $_REQUEST["fecha_ini"];
	$ff = $_REQUEST["fecha_fin"];
	$response["response"] = "success";
	$ordenes = $database_super_soya->query(
		"SELECT dpfolio AS FOLIO, DATE_FORMAT(fcomfechaini, '%d/%m/%Y') AS FECHA_ODC FROM FDocCompras WHERE pclave = :proveedor AND fcomfechaini BETWEEN :fechaI AND :fechaF",
		[
			":proveedor" => $proveedor,
			":fechaI" => $fi,
			":fechaF" => $ff
		]
	)->fetchAll();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	//Obtener lista de tiendas
	$tiendas = $database_super_soya->query("SELECT TCLAVE, TNOMBRE AS TIENDAS FROM FTiendas WHERE tprodasurtir != 1 ORDER BY TNOMBRE")->fetchAll();
	//Iterar todas las ODC
	foreach($ordenes as $key => $orden){
		$entregasODC = $database_super_soya->query(
			"SELECT DISTINCT(FMovArTi.TCLAVE) AS TIENDA_R, ATMREF AS ODC, FTiendas.TNOMBRE AS TIENDA, DATE_FORMAT(ATMFECHA, '%d/%m/%Y') AS FECHA_ENTRADA FROM FMovArTi INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE
			WHERE FMovArTi.ATMREF = :odc",
			[
				":odc" => $orden["FOLIO"]
			]
		)->fetchAll();
		$tiendasPedido = $database_super_soya->query(
			"SELECT DISTINCT(tclave) AS TCLAVE FROM FMovArTiComp WHERE dpfolio = :folio",
			[
				":folio" => $orden["FOLIO"]
			]
		)->fetchAll();
		//Arrelo de tiendas pedido
		$idPedidas = array();
		foreach($tiendasPedido as $ind => $pedido){
			array_push($idPedidas,$pedido["TCLAVE"]);
		}
		//Arreglo de tiendas surtido
		$idEntregadas = array();
		$fechasEntregas = array();
		foreach($entregasODC as $keyOrden => $entreg){
			array_push($idEntregadas,$entreg["TIENDA_R"]);
			$fechasEntregas[$entreg["TIENDA_R"]] = $entreg["FECHA_ENTRADA"];
		}
		//Identificar qué tiendas recibieron mercancia de las pedidas
		foreach($tiendasPedido as $key1 => $tiendaP){
			if(in_array($tiendaP["TCLAVE"], $idEntregadas)){
				$tiendasPedido[$key1]["LLEGO"] = true;
			}else{
				$tiendasPedido[$key1]["LLEGO"] = false;
			}
		}
		//Arreglo con información de entregas en tienda
		$entregas = array();
		foreach($tiendasPedido as $keyPed => $pedido){
			$entregas[$pedido["TCLAVE"]] = $pedido["LLEGO"];
		}
		$ordenes[$key]["ENTREGAS"] = $tiendasPedido;
		$ordenes[$key]["FECHAS_ENTRADAS"] = $fechasEntregas;
		$ordenes[$key]["ODC_ENTR"] = $entregas;
	}
	$response["data"]["ORDENES"] = $ordenes;
	$response["data"]["TIENDAS"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."_get_ordenes_compra_entregadas_");

// ============ DESGLOSE DE TIENDAS CON ENTREADA DE MERCANCIA EN BASE A UNA ODC ============
$router->map('GET', "$entidad/get_desglose_tiendas/entrada_mercancia_odc/", function(){
	global $database_super_soya;
	$proveedor = $_REQUEST["id_prov"];
	$fi = $_REQUEST["fecha_ini"];
	$ff = $_REQUEST["fecha_fin"];
	$odc = $_REQUEST["odc"];
	$response["response"];
	$tiendas = $database_super_soya->query(
	"SELECT DISTINCT(FMovArTi.TCLAVE) AS TIENDA_CLAVE, FDocCompras.dpfolio AS ODC, FDocProv.DPFECHAINGRESO AS FECHA_INGRESO,
	FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.DPMOVIMIENTO AS MOVIMIENTO, FDocProv.DPREFFACTURA AS FACTURA, FDocProv.DPFOLIO AS FOLIO, FMovArTi.PCLAVE AS PROVEEDOR, FTiendas.TNOMBRE AS TIENDA FROM FDocCompras
	INNER JOIN FMovArTi ON FDocCompras.dpfolio = FMovArTi.ATMREF AND FDocCompras.pclave = FMovArTi.PCLAVE INNER JOIN FDocProv ON FMovArTi.DPFOLIO = FDocProv.DPFOLIO
	AND FMovArTi.ATMDOC = FDocProv.DPREFFACTURA AND FMovArTi.PCLAVE = FDocProv.PCLAVE
	INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE
	WHERE FDocProv.DPREVISADO = 1 AND FDocCompras.PCLAVE = :proveedor AND FDocProv.DPFECHAINGRESO BETWEEN :fechaI AND :fechaF
	AND FDocCompras.dpfolio = :odc ORDER BY FDocProv.DPFECHAINGRESO",
	[
		":proveedor" => $proveedor,
		":fechaI" => $fi,
		":fechaF" => $ff,
		":odc" => $odc
	])->fetchAll();
	//$response["last"] = $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	$response["data"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."_get_desglose_tiendas_entrada_mercancia_odc");

// =============== OBTENER PRODUCTOS ENTREGADOS EN TIENDA EN ESPECIFICO ODC =================
$router->map('GET', "$entidad/obtener/productos_entregados_tienda_odc/", function(){
	global $database_super_soya;
	$odc = $_REQUEST["odc"];
	$tclave = $_REQUEST["tienda"];
	$response["response"] = "success";
	$productos = $database_super_soya->query(
		"SELECT FMovArTi.TCLAVE AS TIENDA_CLAVE, FMovArTi.ICLAVE AS PRODUCTO_CLAVE, FMovArTi.ATMCANT AS CANTIDAD, FORMAT(FMovArTi.ATMCOSTO,2) AS COSTO, FArticulos.IDESC AS PRODUCTO, FTiendas.TNOMBRE AS TIENDA, FArticulos.IEMPAQUE as UNIDAD_PRODUCTO, 
		CASE WHEN FArticulos.IEMPAQUE = 1 THEN 'pieza'
		WHEN FArticulos.IEMPAQUE > 1 THEN CONCAT(FArticulos.IEMPAQUE,'piezas')
		END AS EMPAQUE_PRODUCTO FROM FMovArTi INNER JOIN FArticulos ON FMovArTi.ICLAVE = FArticulos.ICLAVE INNER JOIN FTiendas ON FMovArTi.TCLAVE = FTiendas.TCLAVE WHERE FMovArTi.ATMREF = :odc AND FMovArTi.TCLAVE = :tienda",
		[
			":odc" => $odc,
			":tienda" => $tclave
		]
	)->fetchAll();
	//$response["last"] = $database_super_soya->last();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	$totales = $database_super_soya->query(
		"SELECT FORMAT(SUM(ATMCANT),2) AS TOTAL_PRODUCTOS, FORMAT(SUM(ATMCOSTO),2) AS TOTAL_COSTO FROM FMovArTi WHERE ATMREF = :odc AND TCLAVE = :tienda",
		[
			":odc" => $odc,
			":tienda" => $tclave
		]
	)->fetchAll();
	if ($database_super_soya->error()[2] > 0) {
		$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database_super_soya->error()[2]];
	}
	$response["data"] = $productos;
	$response["TOTAL"] = $totales;
	print_r(json_encode($response));
}, $entidad."_obtener_productos_entregados_tienda_odc_");


// ================  GET SINGLE ORDEN DE COMPRA BORRADOR================= 
$router->map( 'GET', "$entidad/orden_compra/borrador/", function() {
	global $database_super_soya, $database;		
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
	
	$id_proveedor = $_REQUEST["id_proveedor"];
	$folio = $_REQUEST["folio"];

	$info_orden_compra = $database_super_soya->get("FDocCompras_Borrador", ["fcomtotal(INVERSION)[Number]"], ["dpfolio" => $folio]);

	$productos = $database_super_soya->query(
		"SELECT DISTINCT fa.ICLAVE AS ID_PRODUCTO, fa.IDESC AS NOMBRE_PRODUCTO, 
		fa.IUNIDAD, fa.IEMPAQUE AS TIPO_EMPAQUE, fa.IMAX AS MAX_PRODUCTO, fa.IMIN AS MIN_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE = 1 THEN '1 pieza'
			WHEN fa.IEMPAQUE > 1 THEN CONCAT(fa.IEMPAQUE,' piezas')
			END AS UNIDAD_PRODUCTO,
		CASE  
			WHEN fa.IEMPAQUE > 1 THEN 'table-warning'
			ELSE ''
			END AS TIPO_EMPAQUE_CLASS,
		fa.ICOSTO AS COSTO_PRODUCTO	
		FROM CLEVER_SUPERSOYA.FArticulos fa
		INNER JOIN FMovArTiComp_Borrador fmovac ON
		fmovac.iclave = fa.ICLAVE 		
		AND fmovac.pclave = :id_proveedor
		AND fmovac.dpfolio = :folio
		WHERE fa.PCLAVE = :id_proveedor
		AND fa.IACTIVO = 1
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio
		]
	)->fetchAll(PDO::FETCH_ASSOC);
			$last=$database_super_soya->last();
	$tiendas = $database_super_soya->select("FMovArTiComp_Borrador",
		["[><]FTiendas" => ["tclave" => "TCLAVE"]],
		[
			"ID_TIENDA" => Medoo\Medoo::raw('DISTINCT FMovArTiComp_Borrador.tclave'),
			"FTiendas.TNOMBRE(NOMBRE_TIENDA)"
		],
		[
			"dpfolio" => $folio,
			"ORDER" => "FTiendas.TNOMBRE"
		]
	);
	
	$total_productos = 0;
	foreach ($productos as $key => $producto) {
		$id_producto = $producto['ID_PRODUCTO'];
		$productos_ordenados_por_tiendas = $database_super_soya->query(
			"SELECT 
			FMovArTiComp_Borrador.tclave AS ID_TIENDA, 
			FMovArTiComp_Borrador.iclave AS ID_PRODUCTO, 
			ROUND(icant, 0) AS ORDENAR,
			isaldo, 
			pclave AS ID_PROVEEDOR, 
			dpmov, 
			msc
			FROM FMovArTiComp_Borrador
			WHERE 
			FMovArTiComp_Borrador.dpfolio = :folio
			AND FMovArTiComp_Borrador.iclave = :id_producto
			",
			[
				":id_producto" => $id_producto,
				":folio" => $folio
			]
		)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);
		$productos[$key]['ORDENAR'] = $productos_ordenados_por_tiendas;
		$productos[$key]['EXISTENCIAS'] = $productos_ordenados_por_tiendas;
		$productos[$key]['TOTAL_COMPRAR'] = array_sum(array_filter(array_column($productos_ordenados_por_tiendas, 'ORDENAR'), function($k) {
			return intval($k) > 0;
		}));
		$total_productos += $productos[$key]['TOTAL_COMPRAR'];
	}
	
	$total_compras = $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(icant),0) AS COMPRA
		FROM FMovArTiComp_Borrador
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$sum_compras =  $database_super_soya->query(
		"SELECT 
		tclave AS ID_TIENDA, 
		FORMAT(SUM(msc),2) AS PAGAR,
		SUM(msc) AS `PAGAR_2`
		FROM FMovArTiComp_Borrador
		WHERE dpfolio = :folio
		AND pclave = :id_proveedor
		GROUP BY tclave
		ORDER BY 1",
		[
			":id_proveedor" => $id_proveedor,
			":folio" => $folio,
		]
	)->fetchAll(\PDO::FETCH_UNIQUE|\PDO::FETCH_ASSOC);

	$response["data"]["SUM_COMPRAS"] = $sum_compras;
	$response["data"]["TOTAL_COMPRAS"] = $total_compras;
	$response["data"]["TIENDAS"] = $tiendas;
	$response["data"]["PRODUCTOS"] = $productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUM_PRODUCTOS"] = $total_productos;
	$response["data"]["SUM_TOTAL"]["TOTAL_SUMA_COMPRAS"] = $info_orden_compra["INVERSION"];
	$response["data"]["LAST"] = $last;
	print_r(json_encode($response)); 
}, $entidad."_get_orden_compra_borrador"); 

// ====================== GET TIENDAS P. FILTRO ORDENES ENTREGADAS ==========================
$router->map('GET', "$entidad/tiendas_filtro_odc_entregadas/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$tiendas = $database_super_soya->select("FTiendas",["TCLAVE","TNOMBRE"],["tprodasurtir[!]" => 1, "ORDER" => "TNOMBRE"]);
	$response["data"] = $tiendas;
	print_r(json_encode($response));
}, $entidad."_tiendas_filtro_odc_entregadas_");

// ======================= OBTENER ODC ENTREGADAS POR TIENDA DESGLOSE ========================
$router->map('GET', "$entidad/odc_entregadas/tienda_desglose_em/", function(){
	global $database_super_soya;
	$tienda = $_REQUEST["tienda"];
	$fi = $_REQUEST["fi"];
	$ff = $_REQUEST["ff"];
	$response["response"] = "success";
	$ordenes = $database_super_soya->query(
	"SELECT DISTINCT(FMovArTiComp.PCLAVE), FDocCompras.pclave AS PROVEEDOR, FProveedores.PNOMBRE, FProveedores.PRAZON, FDocCompras.dpfolio AS ODC, DATE_FORMAT(FDocCompras.fcomfechaini, '%d/%m/%Y') AS FECHA_ODC, FMovArTiComp.tclave AS TIENDA FROM FDocCompras INNER JOIN FProveedores ON FDocCompras.pclave = FProveedores.PCLAVE INNER JOIN FMovArTiComp ON FDocCompras.dpfolio = FMovArTiComp.dpfolio 
	WHERE FMovArTiComp.tclave = :tienda AND FDocCompras.fcomfechaini BETWEEN :fechaI AND :fechaF ORDER BY FDocCompras.fcomfechaini",
		[
			":tienda" => $tienda,
			":fechaI" => $fi,
			":fechaF" => $ff
		]
	)->fetchAll();
	//Itearar todas las ODC obtenidas
	foreach($ordenes as $key => $orden){
		//Numero productos pedidos
		$pedido = $database_super_soya->query(
			"SELECT SUM(icant) AS PEDIDOS, FORMAT(SUM(icant),2) AS PEDIDOS_F, FORMAT(SUM(msc * icant),2) AS IMPORTE_ODC FROM FMovArTiComp WHERE dpfolio = :odc AND tclave = :tienda",
			[
				":odc" => $orden["ODC"],
				":tienda" => $tienda
			]
		)->fetchAll();
		//Número de productos entregados
		$recibido = $database_super_soya->query(
			"SELECT SUM(ATMCANT) AS RECIBIDO, FORMAT(SUM(ATMCANT),2) RECIBIDO_F, FORMAT(SUM(ATMCOSTO),2) AS IMPORTE_EM, DATE_FORMAT(MAX(ATMFECHA), '%d/%m/%Y') AS FECHA_EM FROM FMovArTi WHERE ATMREF = :odc AND TCLAVE = :tienda AND DPMOVIMIENTO = 'EM'",
			[
				":odc" => $orden["ODC"],
				":tienda" => $tienda
			]
		)->fetchAll();
		//Calculo de faltante y porcentaje
		if($recibido[0]["RECIBIDO"] != null){
			$faltante = number_format($pedido[0]["PEDIDOS"] - $recibido[0]["RECIBIDO"],2,'.',',');
			$porcentaje = number_format(($recibido[0]["RECIBIDO"] * 100) / $pedido[0]["PEDIDOS"], 2,'.',',');
		}else{
			$faltante = number_format($pedido[0]["PEDIDOS"],2,'.',',');
			$porcentaje = 0;
		}
		$ordenes[$key]["RECIBIDO"] = $recibido[0];
		$ordenes[$key]["PEDIDO"] = $pedido[0];
		$ordenes[$key]["FALTANTE"] = $faltante;
		$ordenes[$key]["PORCENTAJE"] = $porcentaje;
	}
	$response["data"] = $ordenes;
	print_r(json_encode($response));
}, $entidad."_odc_entregadas_tienda_desglose_em_");

// ======================= Obtener información detallada en compras entregadas ========================
$router->map('GET', "$entidad/compras_entregadas/detalles_tienda/", function(){
	global $database_super_soya;
	$tienda = $_REQUEST["tienda"];
	$proveedor = $_REQUEST["proveedor"];
	$fecha = $_REQUEST["fecha"];
	$response["response"] = "success";
	//Obtener pedidos e importe
	$orden = $database_super_soya->query(
		"SELECT DISTINCT FMovArTiComp.PCLAVE, FDocCompras.pclave AS PROVEEDOR, FProveedores.PNOMBRE, 
			FProveedores.PRAZON, FDocCompras.dpfolio AS ODC, DATE_FORMAT(FDocCompras.fcomfechaini, '%d/%m/%Y') AS FECHA_ODC, FMovArTiComp.tclave AS TIENDA 
		FROM FDocCompras 
			INNER JOIN FProveedores ON FDocCompras.pclave = FProveedores.PCLAVE 
			INNER JOIN FMovArTiComp ON FDocCompras.dpfolio = FMovArTiComp.dpfolio 
			INNER JOIN FTiendas ON FMovArTiComp.tclave = FTiendas.tclave 
		WHERE FTiendas.tnombre = :tienda AND FProveedores.PClave = :proveedor AND FDocCompras.fcomfechaini = :fecha;",
		[
			":tienda" => $tienda,
			":proveedor" => $proveedor,
			":fecha" => $fecha
		]
	)->fetchAll();
	//Numero productos pedidos
	$pedido = $database_super_soya->query(
		"SELECT SUM(icant) AS PEDIDOS, FORMAT(SUM(icant),2) AS PEDIDOS_F, FORMAT(SUM(msc * icant),2) AS IMPORTE_ODC 
		FROM FMovArTiComp 
		WHERE dpfolio = :odc AND tclave = :tienda",
		[
			":odc" => $orden[0]["ODC"],
			":tienda" => $orden[0]["TIENDA"]
		]
	)->fetchAll();
	//Número de productos entregados
	$recibido = $database_super_soya->query(
		"SELECT SUM(ATMCANT) AS RECIBIDO, FORMAT(SUM(ATMCANT),2) RECIBIDO_F, FORMAT(SUM(ATMCOSTO),2) AS IMPORTE_EM, DATE_FORMAT(MAX(ATMFECHA), '%d/%m/%Y') AS FECHA_EM 
		FROM FMovArTi 
		WHERE ATMREF = :odc AND TCLAVE = :cTienda AND DPMOVIMIENTO = 'EM'",
		[
			":odc" => $orden[0]["ODC"],
			":cTienda" => $orden[0]["TIENDA"]
		]
	)->fetchAll();
	//Calculo de faltante y porcentaje
	if($recibido[0]["RECIBIDO"] != null){
		$faltante = number_format($pedido[0]["PEDIDOS"] - $recibido[0]["RECIBIDO"], 2,'.',',');
		$porcentaje = number_format(($recibido[0]["RECIBIDO"] * 100) / $pedido[0]["PEDIDOS"], 2,'.',',');
	}else{
		$faltante = $pedido[0]["PEDIDOS"];
		$porcentaje = 0;
	}
	$resultados["PEDIDO"] = $pedido[0]["PEDIDOS"];
	$resultados["RECIBIDO"] = $recibido[0]["RECIBIDO"];
	$resultados["FALTANTE"] = $faltante;
	$resultados["IMPORTEODC"] = $pedido[0]["IMPORTE_ODC"];
	
	$response["data"] = $resultados;
	print_r(json_encode($response));
}, $entidad."_compras_entregadas_detalles_tienda_");

// ======================= Obtener datos de precio actuales para los productos en cambios masivos ========================
$router->map('GET', "$entidad/costos_masivos/detalles_costo_actual/", function(){
	global $database_super_soya;
	$ClaveSMN = $_GET['ClaveSMN'];
	//Obtener pedidos e importe
	$consulta = $database_super_soya->query(
		"SELECT iclave as 'ClaveSS', icosto_b as 'CostoSS' 
		FROM FArticulos 
		WHERE iclaveprov = :claveSMN",
		[
			":claveSMN" => $ClaveSMN
		]
	)->fetchAll();

	$resultados["ClaveSS"] = $consulta[0]["ClaveSS"];
	//$resultados["ClaveSMN"] = $ClaveSMN;
	$resultados["CostoSS"] = $consulta[0]["CostoSS"];
	//$resultados["Resultado"] = $consulta;
	
	$response["data"] = $resultados;
	print_r(json_encode($response));
}, $entidad."_costos_masivos_detalles_costo_actual_");

// ======================= Insertar datos de precios nuevos para los productos en cambios masivos ========================
$router->map('PUT', "$entidad/costos_masivos/actualizar_precios/", function () {

    global $database_super_soya;
    $response = ["response" => "success", "message" => "Precios Actualizados"];
	$datos = json_decode( file_get_contents("php://input"));
	
	$icostoAnt = $database_super_soya->get("FArticulos", "icosto", ["iclave" => $datos->iclave]);
	$iventaAnt = $database_super_soya->get("FArticulos", "iventa", ["iclave" => $datos->iclave]);
	$margen = ($iventaAnt - $icostoAnt)/$iventaAnt;//Margen = (PrecioVenta - Costo) / PrecioVenta
	$iventa = $datos->icosto/(1-$margen);//iventa = costoNuevo(1 - margenActual/costo)
	$database_super_soya->update(
		"FArticulos",
		[
			"icosto_b" => $datos->icosto,
			"icosto" => $datos->icosto,
			"iventa" => $iventa,
			"iventas" => $iventa,
			"icostoant" => $icostoAnt,
			"iventaant" => $iventaAnt,
		],
		[
			"iclave" => $datos->iclave,
		]
	);
	$miData["icosto"]=$datos->icosto;
	$miData["iventa"]=$iventa;
	$miData["icostoant"]=$icostoAnt;
	$miData["iventaant"]=$iventaAnt;
	$response["data"] = $miData;
	if ($database_super_soya->error()[1] > 0) {
		$response = ["response" => "errores", "message" => $database_super_soya->error()[2]];
	}
	
	print_r(json_encode($response));
}, $entidad . "costos_masivos_actualizar_precios_");

// ==================== GET INCIDENCIAS UNICAS DE RANGO DE FECHAS ====================
$router->map('GET', "$entidad/get_one_incidencias_by/rango_fechas/", function(){
    $fi = $_REQUEST["fi"];
    $ff = $_REQUEST["ff"];
    $idtienda = $_REQUEST["tienda"];
    global $database_super_soya;
    $response["response"] = "success";
	$nombredetienda = $database_super_soya->GET("FTiendas",["TNOMBRE"],["TCLAVE" => $_REQUEST["select_tienda"]]);
	$response["nombretienda"] = $nombredetienda;
    $idsTiendas = $database_super_soya->query(
        "SELECT DISTINCT(fmovincidencias.tclave) AS 'TCLAVE', FTiendas.TNOMBRE AS 'NOMBRE' FROM fmovincidencias
        INNER JOIN FTiendas ON fmovincidencias.tclave = FTiendas.TCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin ORDER BY FTiendas.TNOMBRE",
        [
            ":fecha_ini" => $fi,
            ":fecha_fin" => $ff
        ]
    )->fetchAll();
    if($idtienda == "null"){
    	foreach($idsTiendas as $key => $tienda){
            $idTienda = $tienda["TCLAVE"];
            $incidencias = $database_super_soya->query(
                "SELECT TCLAVE AS 'ID_TIENDA', DPFECHAINGRESO AS 'FECHA', DPFECHAPAGO AS 'FECHA_PAGO_INSIDENCIA', DPMOVIMIENTO AS 'TM_INSIDENCIA', DPFOLIO AS 'FOLIO', DPREFFACTURA AS 'FACTURA_DOCUMENTO_INSIDENCIA',(CASE WHEN DPREVISADO = 3 THEN 'Incidencia' ELSE 'Incidencia' END) AS 'R', FORMAT(DPTOTAL,2) AS 'XML_TOTAL', FORMAT(DPIVA,2) AS 'XML_IVA', FORMAT((DPTOTAL-DPIVA),2) AS 'XML_SUBTOTAL'
                FROM FDocProv
                WHERE DPFECHAINGRESO BETWEEN :fecha_ini AND :fecha_fin AND TCLAVE = :idTienda AND DPREVISADO = 3",
                [
                    ":fecha_ini" => $fi,
                    ":fecha_fin" => $ff,
                    ":idTienda" => $idTienda
                ]
            )->fetchAll();
            $idsTiendas[$key]["INCIDENCIAS"] = $incidencias;
	        }
	        $response["data"] = $idsTiendas;
    }else{
    	$idsTiendasSingle = $database_super_soya->query(
            "SELECT DISTINCT(fmovincidencias.tclave) AS 'TCLAVE', FTiendas.TNOMBRE AS 'NOMBRE' FROM fmovincidencias
            INNER JOIN FTiendas ON fmovincidencias.tclave = FTiendas.TCLAVE WHERE fmovincidencias.fecha BETWEEN :fecha_ini AND :fecha_fin AND fmovincidencias.tclave = :tienda ORDER BY FTiendas.TNOMBRE",
            [
                ":fecha_ini" => $fi,
                ":fecha_fin" => $ff,
                ":tienda" => $idtienda
            ]
        	)->fetchAll();
	        foreach($idsTiendasSingle as $key1 => $tienda){
	            $incidenciasS = $database_super_soya->query(
	                "SELECT TCLAVE AS 'ID_TIENDA', DPFECHAINGRESO AS 'FECHA', DPFECHAPAGO AS 'FECHA_PAGO_INSIDENCIA', DPMOVIMIENTO AS 'TM_INSIDENCIA', DPFOLIO AS 'FOLIO', DPREFFACTURA AS 'FACTURA_DOCUMENTO_INSIDENCIA',(CASE WHEN DPREVISADO = 3 THEN 'Incidencia' ELSE 'Incidencia' END) AS 'R', FORMAT(DPTOTAL,2) AS 'XML_TOTAL', FORMAT(DPIVA,2) AS 'XML_IVA', FORMAT((DPTOTAL-DPIVA),2) AS 'XML_SUBTOTAL'
                FROM FDocProv
                WHERE DPFECHAINGRESO BETWEEN :fecha_ini AND :fecha_fin AND TCLAVE = :idTienda AND DPREVISADO = 3",
                [
                    ":fecha_ini" => $fi,
                    ":fecha_fin" => $ff,
                    ":idTienda" => $idtienda
                ]
	            )->fetchAll();
	            $idsTiendasSingle[$key1]["INCIDENCIAS"] = $incidenciasS;
	        }
	        $response["data"] = $idsTiendasSingle;   	       
    }
    $response["TIENDAS"] = $idsTiendas;
    $response["PROVEEDORES"] = $idsProveedores;
    print_r(json_encode($response));
}, $entidad."get_one_incidencias_rango_fechas");

// ==================== GET ALL INCIDENCIAS BY STORE ====================
$router->map('GET', "$entidad/get_all_incidencias_by_store/", function(){
    $folio = $_REQUEST["folio"];
    $idtienda = $_REQUEST["tienda"];
    global $database_super_soya;
    $response["response"] = "success";
	$nombredetienda = $database_super_soya->GET("FTiendas",["TNOMBRE"],["TCLAVE" => $_REQUEST["select_tienda"]]);
	$response["nombretienda"] = $nombredetienda;
    $insidencias = $database_super_soya->query(
        "SELECT fmovincidencias.iclave AS 'Clave', fmovincidencias.pclave AS 'Clave_Prov', FArticulos.IDESC AS 'Descripcion',
		fmovincidencias.cantidad AS 'Cantidad', fmovincidencias.importe AS 'Importe', fincidencias.inc_descripcion AS 'Incidencia', (CASE WHEN FDocProv.DPREVISADO = 3 THEN 'Solicitada'
		ELSE 'Solucionada' END) AS 'Estado'
		FROM fmovincidencias 
		INNER JOIN FDocProv ON fmovincidencias.tclave = FDocProv.TCLAVE
		AND fmovincidencias.folio = FDocProv.DPFOLIO AND fmovincidencias.PCLAVE = FDocProv.PCLAVE
		INNER JOIN fincidencias ON fincidencias.inc_clave = fmovincidencias.inc_clave
		INNER JOIN FArticulos ON FArticulos.ICLAVE = fmovincidencias.iclave WHERE fmovincidencias.folio = :folio_insidencia
		AND fmovincidencias.tclave = :id_tienda",
        [
            ":folio_insidencia" => $folio,
            ":id_tienda" => $idtienda
        ]
    )->fetchAll();
    $response["INSIDENCIAS"] = $insidencias;
    print_r(json_encode($response));
}, $entidad."get_all_incidencias_by_store");

// ==================== ASOCIAR FACTURA A NOTA DE CREDITO ====================
$router->map('PUT', "$entidad/asociar_factura_nota_credito/", function(){
    global $database_super_soya;
    $response = ["response" => "success"];
    $request = json_decode( file_get_contents("php://input") );
    $factura = $request;
    //var_dump($factura);
    $database_super_soya->update("FDocProv",
        [
            "DPCOMENTARIO" => $factura->NOTACREDITO
        ],
        [
            "DPREFFACTURA" => $factura->FOLIOREF,
            "TCLAVE" => $factura->TIENDA,
            "DPMOVIMIENTO" => "NC"
    ]);
    if ($database_super_soya->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"Error al actualizar registros", "error"=>$database_super_soya->error()[2]];
        return false;
    }
    print_r(json_encode($response));
}, $entidad."asociar_factura_nota_credito_");

// ==================== ACTUALIZAR DOCUMENTO DE REFERENCIA DE FACTURA ====================
$router->map('PUT', "$entidad/actualizar_documento_factura/", function(){
    global $database_super_soya;
    $response = ["response" => "success"];
    $request = json_decode( file_get_contents("php://input") );
    $factura = $request;
    //var_dump($factura);
    $database_super_soya->update("FDocProv",
        [
            "DPREFFACTURA" => $factura->NVAFACTURA
        ],
        [
            "DPREFFACTURA" => $factura->FACTURA,
            "DPFOLIO" => $factura->FOLIO
    ]);
    if ($database_super_soya->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"Error al actualizar registros", "error"=>$database_super_soya->error()[2]];
        return false;
    }
    print_r(json_encode($response));
}, $entidad."actualizar_documento_factura_");

// ==================== UPDATE ESTADO DE FACTURAS ====================
$router->map( 'PUT', "$entidad/actualizar_estado_factura/", function() {
	global $database_super_soya;
	$response = ["response" => "success", "message" => "Estado Actualizado"];
	$json = file_get_contents("php://input"); 
	$factura = json_decode($json);	
	//var_dump($factura);
	$database_super_soya->update("FDocProv", 
		[	
			"DPREVISADO" => $factura->VALOR,			
		],
		[
			"DPFOLIO" => $factura->FOLIO,
			"TCLAVE" => $factura->TCLAVE,
			"DPREFFACTURA" => $factura->FACTURA,
		] 
	);
	if ( $database_super_soya->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
    }
	print_r(json_encode($response));
}, $entidad."actualizar_estado_factura_");

// ================ UPDATE FACTURAS XML =================
$router->map( 'POST', "$entidad/update_facturas_xml/", function(){
	global $database_super_soya, $TOKEN, $INSTANCIA, $global_repopath;
	$tclave = $_REQUEST["tclave"];
	$factura = $_REQUEST["factura"];
	$folio = $_REQUEST["folio"];
	$output_dir = $global_repopath."/supersoya_xmls";
	if (!file_exists($output_dir)) {
		mkdir($output_dir, 0755, true);
	}
	if(!empty($_FILES))
	{
		$ret = array();
		$response= array();
		$error =$_FILES["myFile"]["error"];
		$file_factura = $_FILES["myFile"];// ARCHIVO XML
		$xml_content = file_get_contents($file_factura["tmp_name"]);
		$xml_content = str_replace("xsi:schemaLocation", "a", $xml_content);
		$xml_content = str_replace('&', '&amp;', $xml_content);
		$xml_content = preg_replace('/ "[a-zA-Z0-9]" /', ' ', $xml_content);
		$xml_content = str_replace("<tfd:", "<cfdi:", $xml_content);
		$xml_content = str_replace("<cfdi:", "<", $xml_content);
		$xml_content = str_replace("</cfdi:", "</", $xml_content);
		$xml_content = str_replace("<nomina12:", "<", $xml_content);
		$xml_content = str_replace("</nomina12:", "</", $xml_content);
		$xml_content = str_replace("<nomina11:", "<", $xml_content);
		$xml_content = str_replace("</nomina11:", "</", $xml_content);
		$xml_content = str_replace("<pago10:", "<", $xml_content);
		$xml_content = str_replace("</pago10:", "</", $xml_content);
		$xml_content = str_replace("@attributes", "attributes", $xml_content);
		libxml_use_internal_errors(true);
		$xml_content = simplexml_load_string(($xml_content));
		if($xml_content === false){
			$errors = libxml_get_errors();
			echo 'Errors are '.var_export($errors, true);
		}
		$xml_content = (array) $xml_content;
		//DATOS FACTURA
		$xml_data["version"] = $xml_content["Comprobante"]["Version"];
		$xml_data["fecha"] = $xml_content["@attributes"]["Fecha"];
		$xml_data["total"] = $xml_content["@attributes"]["Total"];
		$xml_data["subtotal"] = $xml_content["@attributes"]["SubTotal"];
		$xml_data["folio"] = $xml_content["@attributes"]["Folio"];
		$xml_data["moneda"] = $xml_content["@attributes"]["Moneda"];
		$xml_data["sello"] = $xml_content["@attributes"]["Sello"];
		$xml_data["serie"] = $xml_content["@attributes"]["Serie"];
		$xml_content["Emisor"] = (array) $xml_content["Emisor"];
		$xml_content["Receptor"] = (array) $xml_content["Receptor"];
		$xml_content["Complemento"] = (array) $xml_content["Complemento"];
		$xml_content["Complemento"]["TimbreFiscalDigital"] = (array) $xml_content["Complemento"]["TimbreFiscalDigital"];
		$xml_data["rfc_emisor"] = $xml_content["Emisor"]["@attributes"]["Rfc"];
		$xml_data["rfc_receptor"] = $xml_content["Receptor"]["@attributes"]["Rfc"];
		$xml_data["uuid"] = $xml_content["Complemento"]["TimbreFiscalDigital"]["@attributes"]["UUID"];
		$xml_data["fecha_timbrado"] = $xml_content["Complemento"]["TimbreFiscalDigital"]["@attributes"]["FechaTimbrado"];
		$xml_data["nombre_emisor"] = $xml_content["Emisor"]["@attributes"]["Nombre"];
		$xml_data["conceptos"] = (array) $xml_content["Conceptos"];
		$xml_data["impuestos"] = (array) $xml_content["Impuestos"];
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = $xml_data["uuid"].".".$ext;
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"],$output_dir."/".$fileName);
			$response["datos"] = $xml_data["uuid"];
			if ($moved) 
			{
				//GET ID PROVEEDOR
				$id_prov = $database_super_soya->select("FProveedores",
															[
																"[><]FMovProv" => ["PCLAVE", "PCLAVE"]
															],
															[
																"FProveedores.PCLAVE", 
																"FMovProv.DPMOVIMIENTO"
															],
															[
																"DPFOLIO" => $folio, 
																"PRFC" => $xml_data["rfc_emisor"],
																"PACTIVO" => 1,
																"LIMIT" => 1,
																"ORDER" => "FProveedores.UDDATE"
															]);
			
				$iva = 0;
				$ieps = 0;
				foreach($xml_data["impuestos"]["Traslados"] as $key => $impuesto){
					if($impuesto["Impuesto"] == "002"){//002 IVA
						$iva += floatval($impuesto["Importe"]);
					}else if($impuesto["Impuesto"] == "003"){//003 IEPS
						$ieps += floatval($impuesto["Importe"]);
					}
				}
				$existe_xml = $database_super_soya->has("FDocProvXML", 
															[
																"xmlfolio[~]" => $factura,
																"dpfolio" => $folio,
																"tclave" => $tclave,
																"pclave" => $id_prov[0]["PCLAVE"]
															]
														);
			
				if($existe_xml)
				{
					$database_super_soya->update("FDocProvXML",
						[										
							"xmlsubtotal" => $xml_data["subtotal"],
							"xmltotal" => $xml_data["total"],
							"xmliva" => $iva,
							"xmlieps" => $ieps,
							"xmlnombre" => $xml_data["nombre_emisor"],
							"xmlserie" => $xml_data["serie"],					
							"xmluuid" => $xml_data["uuid"],
							"xmlFecha" => $xml_data["fecha"],
							"xmlFechaTimbrado" => $xml_data["fecha_timbrado"]
						],
						[
							"xmlfolio[~]" => $factura,
							"dpfolio" => $folio,
							"tclave" => $tclave,
							"pclave" => $id_prov[0]["PCLAVE"]
						]
					);
				}
				else
				{
					$database_super_soya->insert("FDocProvXML",
						[				
							"tclave" => $tclave,	
							"pclave" => $id_prov[0]["PCLAVE"],
							"dpfolio" => $folio,			
							"xmlfolio" => $factura,
							"dpmovimiento" => $id_prov[0]["DPMOVIMIENTO"],
							"xmlsubtotal" => $xml_data["subtotal"],
							"xmltotal" => $xml_data["total"],
							"xmliva" => $iva,
							"xmlieps" => $ieps,
							"xmlnombre" => $xml_data["nombre_emisor"],
							"xmlserie" => $xml_data["serie"],					
							"xmluuid" => $xml_data["uuid"],
							"xmlFecha" => $xml_data["fecha"],
							"xmlFechaTimbrado" => $xml_data["fecha_timbrado"]
						]
					);
				}	
			
				if ( $database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
					print_r(json_encode($response));
					die();
				}
				/*$database_super_soya->update("FDocProv",
					[										
						"DPCOMENTARIO" => "La mercancia fue entregada por: RICARDO/Gerente Gerentex0dLa factura es por $".$xml_data["total"]." y se calculo $".$xml_data["total"]." se pagara el menor. IVA: $".$iva." IEPS: $".$ieps,
						"DPTOTAL" => $xml_data["total"],
						"DPIVA" => $iva,
						"DPSALDO" => $xml_data["total"],					
						"DPIMPVENTAIVA" => $iva
					],
					[
						"DPREFFACTURA" => $factura,
						"DPFOLIO" => $folio,
						"TCLAVE" => $tclave
					]
				);		
				if ( $database_super_soya->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
					print_r(json_encode($response));
					die();
				}*/
				$response["response"] = "ok";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				  echo json_encode($response);
			}
			else
			{
				$response["response"] = "error";
				$response["message"] = $clavesTiendas;
				$response["error"] = $error;
				  echo json_encode($response);
			}
		}
	  
	}
	
}, $entidad."update_facturas_xml_");

// ===================== GET ARTICULOS FACTURA =========================
$router->map('GET', "$entidad/get_articulos_by_factura/", function(){
	global $database_super_soya;
    $response["response"] = "success";
    $tclave = $_REQUEST["tclave"];
    $pclave = $_REQUEST["pclave"];
    $dpfolio = $_REQUEST["dpfolio"];

	// Verificación de artículos con promoción
	$promocion = $database_super_soya->has("FMovArTi", 
										[
											"TCLAVE" => $tclave,
											"DPFOLIO" => $dpfolio,
											"ATMDOC" => "Promoción"
										]
	);

	$where = [
		"FMovArTi.TCLAVE" => $tclave,
		"FMovArTi.DPFOLIO" => $dpfolio
	];

	if ($promocion) 
	{
		$where["FMovArTi.PCLAVE"] = [$pclave, 0];
	}
	else
	{
		$where["FMovArTi.PCLAVE"] = $pclave;
	}
	
	//Obtención de articulos
	$articlesFactura = $database_super_soya->select("FMovArTi",
												[
													"[><]FArticulos" => ["ICLAVE" => "ICLAVE"]
												],
												[
													"FMovArTi.ICLAVE",
													"ATMCANT" => Medoo\Medoo::raw("FORMAT(FMovArTi.ATMCANT,2)"),
													"FArticulos.IDESC(IDESC)",
													"FArticulos.IUNIDAD(IUNIDAD)",
													"ICOSTO" => Medoo\Medoo::raw("FORMAT(FArticulos.ICOSTO,2)"),
													"ATMCOSTO" => Medoo\Medoo::raw("FORMAT(FMovArTi.ATMCOSTO,2)")
												],
												$where
	);
	
	$response["data"] = $articlesFactura;
    print_r(json_encode($response));
}, $entidad."get_articulos_by_factura");



// ===================== GET REPORTE PROVEEDORES PROGRAMACION DE PAGOS  =========================
$router->map('GET', "$entidad/get_reporte_detalles_integracion/", function(){
    global $database_super_soya;
    $response["response"] = "success";  
	$facturas = $database_super_soya->query(
		"SELECT T.TNOMBRE TIENDA, P.PRAZON PROVEEDOR,
		DP.DPREFFACTURA FACTURA,
		FORMAT(CASE WHEN DP.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * DX.xmltotal) ELSE DX.xmltotal END, 2) IMPORTE

		from FDocProv DP, FDocProvXML DX, 
		FProveedores P, fproveedores_ext PX, FTiendas T
		
		WHERE
		DP.TCLAVE = DX.TCLAVE AND P.PCLAVE = DP.PCLAVE AND P.PCLAVE = PX.PCLAVE AND DX.PCLAVE = DP.PCLAVE
		AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO  AND DP.DPREVISADO = 4 AND DP.DPFOLIO = DX.DPFOLIO AND DP.DPSALDO != 0
		AND T.TCLAVE = DP.TCLAVE
		ORDER BY PROVEEDOR DESC, FACTURA ASC;"
    )->fetchAll();

	$totales = $database_super_soya->query(
		"SELECT P.PRAZON PROVEEDOR,
		FORMAT(SUM((CASE WHEN (DP.DPMOVIMIENTO = 'DP' OR DP.DPMOVIMIENTO = 'NC') THEN ((-1) * DX.xmltotal) 
							 ELSE DX.xmltotal END )),2) TOTAL, COUNT(*) NO_FACTURAS
		from FDocProv DP, FDocProvXML DX, 
		FProveedores P, fproveedores_ext PX, FTiendas T
		WHERE
		DP.TCLAVE = DX.TCLAVE AND P.PCLAVE = DP.PCLAVE AND P.PCLAVE = PX.PCLAVE AND DX.PCLAVE = DP.PCLAVE
		AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO  AND DP.DPREVISADO = 4 AND DP.DPFOLIO = DX.DPFOLIO AND DP.DPSALDO != 0
		AND T.TCLAVE = DP.TCLAVE
		-- ORDER BY PROVEEDOR DESC, FACTURA ASC;
		 GROUP BY PROVEEDOR ORDER BY PROVEEDOR DESC"
    )->fetchAll();

	$total_general = 0;
	$facturas_con_totales = array();
	$i = 0;
	foreach($totales as $total)
	{
		for($i = $total["NO_FACTURAS"] - 1; $i >= 0 ; $i--)
		{
			array_push($facturas_con_totales, $facturas[$i]);
			unset($facturas[$i]);
			$facturas = array_values($facturas);
		}
		array_push($facturas_con_totales, array("TIENDA" => "", "PROVEEDOR" => "Total ".$total["PROVEEDOR"], "FACTURA" => "", "IMPORTE" => $total["TOTAL"])) ;
		$total_general += floatval(str_replace(",","",$total["TOTAL"]));
	}
	array_push($facturas_con_totales, array("TIENDA" => "", "PROVEEDOR" => "Total general", "FACTURA" => "", "IMPORTE" => number_format($total_general, 2, '.', ','))) ;
	$response["FACTURAS"]  = $facturas_con_totales;

    print_r(json_encode($response));
}, $entidad."get_reporte_detalles_integracion_");

// ======================= GET SEMANAS X MES CALENDARIO RETAIL ==============

$router->map('GET',"$entidad/semanas/mes/", function(){
	global $database, $database_super_soya;

	$response = ["response"=>"success", "message"=>"Datos obtenidos", 
	"data" => $database_super_soya->select("FCalendariosRetail", 
							["NO_SEMANA", "FECHA_INICIO", "FECHA_FIN"], 
							["MES" => $_REQUEST["mes"], "YEAR" => $_REQUEST["anio"]])];

	if ($database_super_soya->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad."get_semanas_por_mes");

//============================== GET COMISIONES VENTAS VENDEDORES ================
$router->map('GET', "$entidad/comisiones/ventas_2023/", function(){
	global $database_super_soya;
	//validaciones
	if(!isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === "" || !isset($_REQUEST["anio"]) || $_REQUEST["anio"] === "" || !isset($_REQUEST["semana"]) || $_REQUEST["semana"] === "")
	{
		$response = ["response" => "error", "message" => "Faltan uno o más parámetros"];
		print_r(json_encode($response));
		die();
	}

	//Procesamiento de entradas
	$tienda = $_REQUEST["tienda"];
	$anio = $_REQUEST["anio"];
	$semana = $_REQUEST["semana"];
	$semana = $database_super_soya ->select("FCalendariosRetail", ["FECHA_INICIO", "FECHA_FIN"], ["YEAR" => $anio, "NO_SEMANA" => $semana]);
	$fecha_inicio = date('Y-m-d H:i:s', strtotime($semana[0]["FECHA_INICIO"].' 00:00:00'));
	$fecha_final = date('Y-m-d H:i:s', strtotime($semana[0]["FECHA_FIN"].' 23:59:59'));

	$mes1 = date('m', strtotime($fecha_inicio));
	$mes2 = date('m', strtotime($fecha_final));
	$tipoSemana = $mes1 == $mes2? 'simple' : 'compuesta';
	
	$datos_generales["FECHA_INICIO"] = date("d/m/Y", strtotime($fecha_inicio));
	$datos_generales["FECHA_FIN"] = date("d/m/Y", strtotime($fecha_final));

	$tipoVendedor = ['Vendedor', 'VtasBarra', 'VtasDirectas'];
	$temVendedores = array();
	
	//Obtención de las ventas por vendedor
	$vendedores = $database_super_soya->select("pv_movimientos_enc",
		[//joins
			"[><]FVendedores" => ["ve_clave" => "VNCRNUMERO", "tclave" => "TCLAVE"],
			"[><]fvendedores_ext" => ["ve_clave" => "vncrnumero", "tclave" => "tclave"],
		],
		[//columnas
			"pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave", "fvendedores_ext.int_1 (NUMNOI)",
			"NOMBRE" => Medoo\Medoo::raw('CONCAT(FVendedores.VNCRNOMBRE, \' \', fvendedores_ext.vch_1)'),
			//"NUMERO_VENTAS" => Medoo\Medoo::raw('COUNT(pv_movimientos_enc.importe_total)'),
			"NUM_TICKETS" => Medoo\Medoo::raw('COUNT(pv_movimientos_enc.num_ticket)'),
			"VENTA_SIN_IMPUESTO" => Medoo\Medoo::raw('SUM(pv_movimientos_enc.importe_total - pv_movimientos_enc.importe_iva - pv_movimientos_enc.importe_ieps)')
		],
		[//where
			"FVendedores.VNCRNOMBRE[!] #uno" => "VtasTAE",
			"pv_movimientos_enc.atmfecha[<>]" => [$fecha_inicio, $fecha_final],
			"pv_movimientos_enc.tclave" => $tienda,
			"GROUP" => ["pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave"],
			//"ORDER" => [Medoo\Medoo::raw("CASE WHEN FVendedores.VNCRNOMBRE IN (\'VtasDirectas \', \'VtasBarra \') THEN 1 ELSE 0 END, NOMBRE")],
		]
	);

	$articulosVendidos = $database_super_soya->select("pv_movimientos_enc",
		[//joins
			"[><]FVendedores" => ["ve_clave" => "VNCRNUMERO", "tclave" => "TCLAVE"],
			"[><]pv_movimientos_det" => ["num_ticket" => "num_ticket", "tclave" => "tclave"],
		],
		[//columnas
			"ARTICULOS_VENDIDOS" => Medoo\Medoo::raw('SUM(pv_movimientos_det.atmcant)')
		],
		[//where
			"FVendedores.VNCRNOMBRE[!] #uno" => "VtasTAE",
			"pv_movimientos_enc.fecha[<>]" => [$fecha_inicio, $fecha_final],
			"pv_movimientos_enc.tclave" => $tienda,
			"GROUP" => ["pv_movimientos_enc.tclave", "pv_movimientos_enc.ve_clave"],
		]
	);

	$gerentes = $database_super_soya->select("Fpersonaltda",
		[//columnas
			"tclave", "emp_clave", "emp_numnoi (NUMNOI)",
			"NOMBRE" => Medoo\Medoo::raw('CONCAT(<emp_nombre>, \' \', <emp_apellidos>)'),
		], ["tclave" => $tienda,]
	);

	//obtención de datos de la tienda
	$datos_generales["TIENDA"] = $database_super_soya->get("FTiendas", ["TCLAVE", "TNOMBRE"], ["TCLAVE" => $tienda]);

	//Empiezan cálculos de datos consultados
	$total_sin_impuesto_general = 0;
	$total_sin_impuesto_piso = 0;
	$no_vendedores = $database_super_soya->get("ftiendas_ext", ["int_2"], ["tclave" => $tienda])["int_2"];

	foreach($vendedores as $key => $vendedor)
	{
		$vendedores[$key]["PUESTO"] = $vendedor["NOMBRE"] === "VtasBarra "? 'Ventas Barra' : ($vendedor["NOMBRE"] === "VtasDirectas "? 'Ventas Directas' : 'Vendedor de Tienda');
		$vendedores[$key]["VENTA_SIN_IMPUESTO"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]);
		$total_sin_impuesto_general += $vendedores[$key]["VENTA_SIN_IMPUESTO"];
		if($vendedor["NOMBRE"] != "VtasBarra ")
		{
			$total_sin_impuesto_piso += $vendedores[$key]["VENTA_SIN_IMPUESTO"];
		}

		/* $num_articulos = $database_super_soya->sum("pv_movimientos_enc",
			[//joins
				"[><]pv_movimientos_det" => ["num_ticket" => "num_ticket", "tclave" => "tclave"]
			],
			[//columnas
				"pv_movimientos_det.atmcant"
			],
			[//where
				"pv_movimientos_enc.fecha[<>]" => [$fecha_inicio, $fecha_final],
				"pv_movimientos_enc.ve_clave" => $vendedores[$key]["ve_clave"],
				"pv_movimientos_enc.tclave" => $tienda
			]
		); */
		$vendedores[$key]["NUM_ARTICULOS_VENDIDOS"] = intval($articulosVendidos[$key]["ARTICULOS_VENDIDOS"]);
	}

	foreach ($tipoVendedor as $key => $tVendedor) {
    foreach ($vendedores as $key => $vendedor) {
        if ($tVendedor == 'Vendedor') {
            if ($vendedor["NOMBRE"] != 'VtasBarra' && $vendedor["NOMBRE"] != 'VtasDirectas') {
                array_push($temVendedores, $vendedor);
            }
        } else if ($tVendedor == 'VtasBarra' && $vendedor["NOMBRE"] == 'VtasBarra') {
            array_push($temVendedores, $vendedor);
        } else if ($tVendedor == 'VtasDirectas' && $vendedor["NOMBRE"] == 'VtasDirectas') {
            array_push($temVendedores, $vendedor);
        }
    }
}


	$vendedores = $temVendedores;

	$datos_generales["RESUMEN_VENDEDORES"]["TOTAL_VENTA_SIN_IMPUESTO"] = $total_sin_impuesto_general;
	$datos_generales["RESUMEN_GERENTES"]["TOTAL_VENTA_SIN_IMPUESTO"] = $total_sin_impuesto_general;

	$presupuestoVendedores = 0;
	$presupuestoPiso = 0;
	$presupuestoGeneral = 0;
	$presupuestoBarra = 0;

	if($tipoSemana == "simple") //Semana compuesta por días de un solo mes
	{
		$numeroDiasMes1 = cal_days_in_month(CAL_GREGORIAN, $mes1, $anio);

		$datos_generales["PRESUPUESTOS_MES_1"] = $database_super_soya->get("fpresupuesto", ["tclave", "pr_imp_barra", "pr_imp_piso", "pr_imp_subtotal"], 
										["tclave" => $tienda, "pr_fecha" => ($anio."-".$mes1."-1")]);
		$presupuestoBarra = $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_barra"] / $numeroDiasMes1 * 7;
		$presupuestoPiso = $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_piso"] / $numeroDiasMes1 * 7;
		$presupuestoGeneral = $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_subtotal"] / $numeroDiasMes1 * 7;
	}
	else //Semana compuesta por días de 2 meses diferentes
	{
		$numeroDiasMes1 = cal_days_in_month(CAL_GREGORIAN, $mes1, $anio);
		$numeroDiasMes2 = cal_days_in_month(CAL_GREGORIAN, $mes2, $anio);

		$diasSemanaMes1 = $numeroDiasMes1 - date('d', strtotime($fecha_inicio)) + 1;
		$diasSemanaMes2 = date('d', strtotime($fecha_final)) + 0;

		$datos_generales["PRESUPUESTOS_MES_1"] = $database_super_soya->get("fpresupuesto", ["tclave", "pr_imp_barra", "pr_imp_piso", "pr_imp_subtotal"], 
										["tclave" => $tienda, "pr_fecha" => ($anio."-".$mes1."-1")]);
		$datos_generales["PRESUPUESTOS_MES_2"] = $database_super_soya->get("fpresupuesto", ["tclave", "pr_imp_barra", "pr_imp_piso", "pr_imp_subtotal"], 
										["tclave" => $tienda, "pr_fecha" => ($anio."-".$mes2."-1")]);
		
		$presupuestoBarra =  $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_barra"] / $numeroDiasMes1 * $diasSemanaMes1 + $datos_generales["PRESUPUESTOS_MES_2"]["pr_imp_barra"] / $numeroDiasMes2 * $diasSemanaMes2;
		$presupuestoPiso =  $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_piso"] / $numeroDiasMes1 * $diasSemanaMes1 + $datos_generales["PRESUPUESTOS_MES_2"]["pr_imp_piso"] / $numeroDiasMes2 * $diasSemanaMes2;						
		$presupuestoGeneral = $datos_generales["PRESUPUESTOS_MES_1"]["pr_imp_subtotal"] / $numeroDiasMes1 * $diasSemanaMes1 + $datos_generales["PRESUPUESTOS_MES_2"]["pr_imp_subtotal"] / $numeroDiasMes2 * $diasSemanaMes2;
	}

	$presupuestoVendedores = $presupuestoPiso / $no_vendedores;

	//datos_generales es parte del response que contiene los resumenes financieros procesados y generalidades de datos

	$datos_generales["RESUMEN_VENDEDORES"]["TOTAL_PRESUPUESTO_SIN_IMPUESTO"] = $presupuestoGeneral;
	$datos_generales["RESUMEN_GERENTES"]["TOTAL_PRESUPUESTO_SIN_IMPUESTO"] = $presupuestoGeneral;

	$datos_generales["PRESUPUESTO_GENERAL"] = $presupuestoGeneral;
	$datos_generales["PRESUPUESTO_PISO"] = $presupuestoVendedores;

	
	$datos_generales["TOTAL_SIN_IMPUESTO_GENERAL"] = $total_sin_impuesto_general;
	$datos_generales["TOTAL_SIN_IMPUESTO_PISO"] = $total_sin_impuesto_piso;
	$datos_generales["PORCENTAJE_CUMPLIMIENTO_GENERAL"] = $total_sin_impuesto_general / floatval($datos_generales["PRESUPUESTO_GENERAL"]);
	$datos_generales["PORCENTAJE_CUMPLIMIENTO_PISO"] = $total_sin_impuesto_piso / floatval($datos_generales["PRESUPUESTO_PISO"]);

	$comision = 0;
	
	$total_comisiones_vendedores = 0;	
	$individualVendedores = array();

	//Cálculo de datos para vendedores
	foreach($vendedores as $key => $vendedor){
		$comision = 0;
		if($vendedores[$key]["NOMBRE"] != "VtasBarra ")
		{
			if($vendedores[$key]["NOMBRE"] != "VtasDirectas ")
			{
				$vendedores[$key]["PORCENTAJE_DEPARTAMENTO"] = $total_sin_impuesto_piso / $presupuestoPiso;
				$vendedores[$key]["PRESUPUESTO"] = $presupuestoVendedores;
				$vendedores[$key]["PORCENTAJE_INDIVIDUAL"] = $vendedores[$key]["VENTA_SIN_IMPUESTO"] / $presupuestoVendedores;
			}	
			else
			{
				//$vendedores[$key]["PORCENTAJE_DEPARTAMENTO"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) / $presupuestoPiso; //Primer propuesta de porcentaje departamento
				$vendedores[$key]["PORCENTAJE_DEPARTAMENTO"] = $total_sin_impuesto_piso / $presupuestoPiso; // Jesús comentó que en general, para ventas directas el porcentaje de departamento es igual al de vendedores y el individual el que priginalmente se pensó que era el de dpto. 
				$vendedores[$key]["PRESUPUESTO"] = '0.00';
				$vendedores[$key]["PORCENTAJE_INDIVIDUAL"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) / $presupuestoPiso;
			}

			//$vendedores[$key]["PORCENTAJE_INDIVIDUAL"] = $vendedores[$key]["VENTA_SIN_IMPUESTO"] / $presupuestoVendedores; //Primer propuesta de porcentaje vendedores y vtas directas
		}
		else
		{
				$vendedores[$key]["PRESUPUESTO"] = $presupuestoBarra;
				$vendedores[$key]["PORCENTAJE_DEPARTAMENTO"] = $total_sin_impuesto_piso / $presupuestoPiso;
				$vendedores[$key]["PORCENTAJE_INDIVIDUAL"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) / $presupuestoPiso;
		}

		if(trim($vendedores[$key]["NOMBRE"]) != "VtasDirectas" && trim($vendedores[$key]["NOMBRE"]) != "VtasBarra")
		{
			$porcentaje_depto_persona = $vendedores[$key]["PORCENTAJE_DEPARTAMENTO"];
			if($porcentaje_depto_persona >= 0.85 && $porcentaje_depto_persona < 1)
				$comision = 0.0065;
			else
				if($porcentaje_depto_persona >= 1 && $porcentaje_depto_persona < 1.2)
					$comision = 0.0085;
				else
					if($porcentaje_depto_persona >= 1.2)
						$comision = 0.01;
					else
						$comision = 0;

			$vendedores[$key]["PORCENTAJE_COMISION"] = $comision;
			$vendedores[$key]["COMISION_EFECTIVA"] = floatval($vendedor["VENTA_SIN_IMPUESTO"]) * $vendedores[$key]["PORCENTAJE_COMISION"];
			if($vendedores[$key]["COMISION_EFECTIVA"] < 0) $vendedores[$key]["COMISION_EFECTIVA"] = 0;
			$total_comisiones_vendedores += $vendedores[$key]["COMISION_EFECTIVA"];
		}
		array_push($individualVendedores, $vendedores[$key]);
	}
	$datos_generales["RESUMEN_VENDEDORES"]["TOTAL_COMISIONES"] = $total_comisiones_vendedores;

	
	$total_comisiones_gerentes = 0;

	//Cálculo de datos para gerentes
	foreach($gerentes as $key => $gerente) {
		$comision = 0;
		$gerentes[$key]["PRESUPUESTO"] = $presupuestoGeneral;
		$gerentes[$key]["VENTA_SIN_IMPUESTO"] = $total_sin_impuesto_general;
		$gerentes[$key]["PORCENTAJE_INDIVIDUAL"] = $gerentes[$key]["VENTA_SIN_IMPUESTO"] / $gerentes[$key]["PRESUPUESTO"];
		$gerentes[$key]["PORCENTAJE_DEPARTAMENTO"] = $gerentes[$key]["VENTA_SIN_IMPUESTO"] / $gerentes[$key]["PRESUPUESTO"];

		$porcentaje_depto_persona = $gerentes[$key]["PORCENTAJE_DEPARTAMENTO"];
			if($porcentaje_depto_persona >= 0.85 && $porcentaje_depto_persona < 1)
				$comision = 0.0065;
			else
				if($porcentaje_depto_persona >= 1 && $porcentaje_depto_persona < 1.2)
					$comision = 0.0085;
				else
					if($porcentaje_depto_persona >= 1.2)
						$comision = 0.01;
					else
						$comision = 0;

		$gerentes[$key]["PORCENTAJE_COMISION"] = $comision;
		$gerentes[$key]["COMISION_EFECTIVA"] = floatval($gerentes[$key]["VENTA_SIN_IMPUESTO"]) * $comision;
		$total_comisiones_gerentes += floatval($gerentes[$key]["COMISION_EFECTIVA"]);

		if($gerentes[$key]["emp_clave"] == "GTE")
			$gerentes[$key]["PUESTO"] = "Gerente";
		else
			$gerentes[$key]["PUESTO"] = "Suberente";
	}
	
	$compro = array();

	$datos_generales["RESUMEN_GERENTES"]["TOTAL_COMISIONES"] = $total_comisiones_gerentes;

	$datos_generales["TOTAL_COMISIONES"] = $total_comisiones_gerentes + $total_comisiones_vendedores;
	$data["VENDEDORES"] = $individualVendedores;
	$data["GERENTES"] = $gerentes;

	//El siguiente comentario permite revisar la mayoría de parámetros procesados para depurar el servicio
	/*$response["PROCESADOS"] = ["ID_TIENDA" =>$tienda, "ANIO" =>$anio, "SEMANA" =>$semana, "FECHA_INICIO" =>$fecha_inicio, 
	"FECHA_FINAL" =>$fecha_final, "MES_1" =>$mes1, "MES_2" =>$mes2, "TIPO_SEMANA" =>$tipoSemana, "DIAS_MES_1" =>$numeroDiasMes1,
	"DIAS_MES_2" =>$numeroDiasMes2, "DIAS_SEMANA_MES_1" =>$diasSemanaMes1, "DIAS_SEMANA_MES_2" =>$diasSemanaMes2,
	"TOTAL_VENDEDORES" =>$total_vendedores, "TOTAL_SIN_IMPUESTO" =>$total_sin_impuesto	];
	$response["DATOS_GENERALES"] = $datos_generales;
	$response["VENDEDORES"] = $vendedores;
	$response["GERENTES"] = $gerentes;
	$response["data"] = $data;*/
	//respuesta final
	
	$response = ["response" => "success", "message" => "datos obtenidos", "data" => $data, "datos_generales" => $datos_generales, // "query" => $query_debug //
	];
	print_r(json_encode($response));
}, $entidad."_get_comisiones_ventas_2023");

// ================  GET EXISTENCIA BY TIENDA PRODUCTO ================= 
$router->map( 'GET', "$entidad/existencia_productos_by_tienda/", function(){
	global $database_super_soya;
	$response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];

	$data = $database_super_soya->select(
		"FArTi",
		[
			"[><]FArticulos" => ["ICLAVE" => "ICLAVE"],
			"[><]farti_ext" => ["iclave" => "ICLAVE"],
		],
		[
			"FArTi.TCLAVE",
			"FArticulos.IDESC(NOMBRE_PRODUCTO)",
			"FArTi.ATEXIST(EXISTENCIAS)",
			"FArTi.ATMAX(MINIMAS)",
			"FArTi.ATMIN(MAXIMAS)",
			"FArTi.ATCOSTO(COSTO)",
			"FArTi.ATVENTAREG(VENTA)",
			"FArticulos.IACTIVO(IACTIVO)",
			"farti_ext.sint_1(BLOQUEADO)"
		],
		[
			"FArTi.TCLAVE" => $_REQUEST['id_tienda'],
			"farti_ext.tclave" => $_REQUEST['id_tienda'],
			"FArticulos.IBARRA"=> "0",
			//"FArticulos.IACTIVO"=> "1"
		]
	);

	$response["query"] = $database_super_soya->last();
	$response["data"] = $data;
	print_r(json_encode($response)); 
}, $entidad."_get_existencia_productos_by_tienda");


// ================ OBTENER FACTURAS PROGRAMADAS PAGO PARA INTERFAZ PAGO (Modelo propuesto 2)==============
$router->map('GET', "$entidad/obtener/facturas_programadas_pago/interfaz_pago2/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$facturasP = 
				$database_super_soya->query(
					"SELECT 
					P.PCLAVE PCLAVE, T.TCLAVE TCLAVE, DX.xmlfolio FACTURA, DP.DPFOLIO FOLIO, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) NO_CUENTA,
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS BANCO,  DP.DPMOVIMIENTO MOVIMIENTO,
					FORMAT((CASE WHEN DX.DPMOVIMIENTO = 'DP' OR DX.DPMOVIMIENTO = 'NC' THEN -1 * DX.xmltotal ELSE DX.xmltotal END),2) IMPORTE,
					DATE_FORMAT(DP.DPFECHAPAGO, '%Y-%m-%d') FECHA, P.PRFC RFC
					
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND DP.DPREVISADO = 4
					AND DP.DPFOLIO = DX.DPFOLIO AND (DP.DPFECHAPAGO BETWEEN DATE_SUB(now(), INTERVAL 1 YEAR) AND now())
					
					ORDER BY PCLAVE ASC, FECHA DESC"
				)->fetchAll();

	$totalProgramado = 
				$database_super_soya->query(
					"SELECT 
					FORMAT(SUM(CASE WHEN DP.DPMOVIMIENTO = 'DP' OR DP.DPMOVIMIENTO = 'NC' THEN -1 * DX.xmltotal ELSE DX.xmltotal END),2) TOTAL
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND DP.DPREVISADO = 4
					AND DP.DPFOLIO = DX.DPFOLIO AND (DP.DPFECHAPAGO BETWEEN DATE_SUB(now(), INTERVAL 1 YEAR) AND now());"
				)->fetchAll();

	$response["TOTAL_PROGRAMADO"] = $totalProgramado[0]["TOTAL"];
	$response["data"] = $facturasP;
	print_r(json_encode($response));
}, $entidad."_obtener_facturas_programadas_pago_interfaz_pago_2");

// ================ OBTENER FACTURAS PROGRAMADAS PAGO PARA INTERFAZ PAGO (Modelo propuesto 2)==============
$router->map('GET', "$entidad/data/interfaces/interbancarias_proveedores/", function(){
	global $database_super_soya;
	$response["response"] = "success";
	$facturasP = 
				$database_super_soya->query(
					"SELECT 
					P.PCLAVE PCLAVE, 
					(CASE WHEN PX.vch_3 = '' THEN 'No hay datos' WHEN PX.vch_3 != '' THEN PX.vch_3 END) NO_CUENTA,
					(CASE WHEN PX.vch_2 = '' THEN 'No hay datos' WHEN PX.vch_2 != '' THEN PX.vch_2 END) AS BANCO, 
					SUM(CASE WHEN DX.DPMOVIMIENTO = 'DP' OR DX.DPMOVIMIENTO = 'NC' THEN -1 * DX.xmltotal ELSE DX.xmltotal END) IMPORTE
					
					from FDocProv DP, FDocProvXML DX, FTiendas T, FProveedores P, fproveedores_ext PX
					
					WHERE DP.TCLAVE = T.TCLAVE AND P.PCLAVE = DP.PCLAVE AND DP.tclave = DX.tclave AND P.PCLAVE = PX.PCLAVE
					AND P.PACTIVO = 1 AND DP.PCLAVE != 1 AND T.TPRODASURTIR != 1
					
					AND DP.DPMOVIMIENTO = DX.DPMOVIMIENTO AND DP.DPREVISADO = 4
					AND DP.DPFOLIO = DX.DPFOLIO AND (DP.UDDATE BETWEEN DATE_SUB(now(), INTERVAL 1 YEAR) AND now())
					
					GROUP BY PCLAVE, NO_CUENTA, BANCO
					ORDER BY PCLAVE ASC"
				)->fetchAll();

	$response["data"] = $facturasP;
	print_r(json_encode($response));
}, $entidad."_obtener_data_interfaces_interbancarias_y_proveedores");

// ================ OBTENCION DATOS INTERFAZ PAGO PROVEEDORES ===================
	$router->map('GET', "$entidad/get_pagos_proveedores/interfaz/", function(){
		global $database_super_soya;

		$fechaPagIni = $_REQUEST["fechaPagIni"];
		$fechaPagFin = $_REQUEST["fechaPagFin"];
		
		$response["response"] = "success";

		$fechaPagIni = date('Y-m-d',strtotime($fechaPagIni));
		$fechaPagFin = date('Y-m-d',strtotime($fechaPagFin));
		
		$proveedores = $database_super_soya->query(
			"SELECT DISTINCT FDocProv.PCLAVE, FProveedores.PRAZON 
			FROM FDocProv 
			INNER JOIN FProveedores ON FDocProv.PCLAVE = FProveedores.PCLAVE 
			WHERE FDocProv.DPREVISADO = 2 AND (FDocProv.DPFECHAREALPAGO BETWEEN :fechaPagIni AND :fechaPagFin) AND FProveedores.PACTIVO = 1 AND FProveedores.PDETENERPAGO = 0
			ORDER BY FProveedores.PRAZON ",
			[
				":fechaPagIni" => $fechaPagIni,
				":fechaPagFin" => $fechaPagFin,
			]
		)->fetchAll();
		if ($database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se obtuvieron registro(s)", "error"=>$database_super_soya->error()[2]];
		}

		$allPagosProveedores = [];

		foreach ($proveedores as $proveedor) {
			$pagosProveedor = $database_super_soya->query(
				"SELECT FDocProv.DPFECHAINGRESO AS FECHA_INGRESO, FDocProv.DPFECHAPAGO AS FECHA_PAGO, FDocProv.TCLAVE AS TIENDA_CLAVE, FTiendas.TNOMBRE AS TIENDA_NOMBRE, FDocProv.PCLAVE AS PROV_CLAVE, FProveedores.PRAZON AS PROV_RAZON_SOCIAL, FDocProv.DPMOVIMIENTO AS TM, FDocProv.DPFOLIO AS FOLIO, FDocProv.DPREFFACTURA AS FACTURA,
				FORMAT(CASE WHEN FDocProv.DPMOVIMIENTO IN ('DP', 'NC') THEN ((-1) * FDocProvXML.xmltotal) 
								ELSE FDocProvXML.xmltotal END, 2) AS IMPORTE,
				fproveedores_ext.vch_2 AS BANCO, fproveedores_ext.vch_3 AS NO_CUENTA, FDocProvXML.xmlieps AS IEPS, FDocProvXML.xmluuid AS UUID, FDocProvXML.xmltotal AS TOTAL_SF, FDocProvXML.xmliva AS IVA_SF, FB_Cuentas.fbcta AS TNDA_CUENTA, FDocProv.DPCOMENTARIO AS COMENTARIO, FDocProv.DPTOTAL AS TOTAL 
				FROM FDocProv 
				INNER JOIN FTiendas ON FDocProv.tclave = FTiendas.TCLAVE 
				INNER JOIN FProveedores ON FDocProv.pclave = FProveedores.PCLAVE 
				INNER JOIN fproveedores_ext ON FDocProv.pclave = fproveedores_ext.PCLAVE 
				INNER JOIN FDocProvXML ON FDocProvXML.xmlfolio = FDocProv.DPREFFACTURA AND FDocProvXML.tclave = FDocProv.TCLAVE AND FDocProvXML.pclave = FDocProv.PCLAVE AND FDocProvXML.dpfolio = FDocProv.DPFOLIO 
				INNER JOIN FB_Cuentas ON FB_Cuentas.tclave = FDocProv.TCLAVE 
				WHERE FDocProv.pclave = :id_prov AND (FDocProv.DPFECHAREALPAGO BETWEEN :fechaPagIni AND :fechaPagFin) AND FDocProv.DPREVISADO = 2",
				[
					":id_prov" => $proveedor["PCLAVE"],
					":fechaPagIni" => $fechaPagIni,
					":fechaPagFin" => $fechaPagFin,
				]
			)->fetchAll();
			if (!empty($pagosProveedor)) {
				array_push($allPagosProveedores, $pagosProveedor);
			}
		}
		
		$response["pagosProveedor"] = $allPagosProveedores;
		print_r(json_encode($response));
	}, $entidad."get_pagos_proveedores_interfaz");

// ================ OBTENCION DATOS INGRESOS TIENDAS ===================
	$router->map('GET', "$entidad/get_ingresos_tiendas/interfaz/", function(){
		global $database_super_soya;

		$response["response"] = "success";

		$fecha = $_REQUEST["fecha"];
		$fecha_fracc = explode("-", $fecha);
		$fecha = date('Y-m-d', strtotime($fecha));
		$fecha_formateada = strtoupper(date('d M Y', strtotime($fecha)));
		$interfaz_ingresos_tiendas = "";
		$med_string = "";

		$tiendas_facturacion = $database_super_soya->query(
			"SELECT DISTINCT FTiendas.TNOMBRE, FTiendas.TCLAVE FROM `FTiendas` JOIN `facturacion` ON FTiendas.TCLAVE = facturacion.tclave 
			WHERE facturacion.factura_fecha LIKE '%" . $fecha . "%' AND TPRODASURTIR <> '1' ORDER BY FTiendas.TNOMBRE ASC"
		)->fetchAll();

		foreach ($tiendas_facturacion as $key){
			$interfaz_ingresos_tiendas .= "P  " . $fecha_fracc[0] . $fecha_fracc[1] . $fecha_fracc[2] . "    1        10 1 0          VENTA " . $fecha_formateada . " " . $key['TNOMBRE'];
			for ($i = 0; $i < (82 - strlen($key['TNOMBRE'])); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$interfaz_ingresos_tiendas .= " 11 1 0                                      \n";
			
			$facturas_por_tienda = $database_super_soya->query(
				"SELECT FTiendas.TNOMBRE, facturacion.factura_total, facturacion.factura_ticket, ftiendas_ext.vch_2, facturacion.umtblcfds_uuid, facturacion.factura_serie, facturacion.factura_folio, facturacion.factura_t_importe_iva, facturacion.factura_t_importe_ieps, facturacion.factura_subtotal, facturacion.factura_formadepago 
				FROM `FTiendas` 
				JOIN `facturacion` ON FTiendas.TCLAVE = facturacion.tclave 
				JOIN `ftiendas_ext` ON FTiendas.TCLAVE = ftiendas_ext.tclave 
				WHERE facturacion.factura_fecha LIKE '%" . $fecha . "%' AND FTiendas.TCLAVE = '" . $key['TCLAVE'] . "' ORDER BY FTiendas.TNOMBRE ASC, facturacion.factura_fecha"
			)->fetchAll();

			$rango_tickets = $database_super_soya->query(
				"SELECT MIN(num_ticket) as PRIMER_TICKET, MAX(num_ticket) as SEGUNDO_TICKET FROM `pv_movimientos_enc` WHERE `tclave` = '" . $key['TCLAVE'] . "' AND `fecha` = '" . $fecha . "'"
			)->fetchAll();

			$cod_ingresos = $database_super_soya->query(
				"SELECT * FROM `fcatcc_ingresos`"
			)->fetchAll();

			$deposito = $database_super_soya->query(
				"SELECT XIMPORTE1 FROM `FX` WHERE `TCLAVE` = '" . $key['TCLAVE'] . "' AND `XNUMERO` = '127' AND `xfecha` = '" . $fecha . "'"
			)->fetchAll();

			$tarjetas = $database_super_soya->query(
				"SELECT XIMPORTE1 FROM `FX` WHERE `TCLAVE` = '" . $key['TCLAVE'] . "' AND `XNUMERO` = '42' AND `xfecha` = '" . $fecha . "'"
			)->fetchAll();

			$contable_gastos = $database_super_soya->query(
				"SELECT d_nuevo FROM `cat_param` WHERE clv_tienda = '" . $key['TCLAVE'] . "' AND depto = 'Gastos'"
			)->fetchAll();

			$contable_depositos = $database_super_soya->query(
				"SELECT d_nuevo FROM `cat_param` WHERE clv_tienda = '" . $key['TCLAVE'] . "' AND depto = 'Depositos'"
			)->fetchAll();

			$contable_tarjetas = $database_super_soya->query(
				"SELECT d_nuevo FROM `cat_param` WHERE clv_tienda = '" . $key['TCLAVE'] . "' AND depto = 'Tarjetas'"
			)->fetchAll();

			$cantidad_gastos = $database_super_soya->query(
				"SELECT SUM(-1 * cccant) as gastos FROM `FCC_mov` WHERE tclave = '" . $key['TCLAVE'] . "' AND date(ccfecha) = '" . $fecha . "'"
			)->fetchAll();

			$nota_credito = $database_super_soya->query(
				"SELECT factura_serie, factura_folio, factura_subtotal, factura_t_importe_iva, factura_t_importe_ieps, umtblcfds_uuid, factura_ticket FROM `facturacionNC` WHERE tclave = '" . $key['TCLAVE'] . "' AND factura_fecha LIKE '%" . $fecha . "%'"
			)->fetchAll();
		
			foreach ($facturas_por_tienda as $subkey){
				$interfaz_ingresos_tiendas .= "M1 102001010                      ";
				if ($subkey['factura_ticket'] === '0'){
					$med_string = "T" . $rango_tickets[0]['PRIMER_TICKET'] . "-" . $rango_tickets[0]['SEGUNDO_TICKET'];
					$interfaz_ingresos_tiendas .= $med_string;
				} else {
					$med_string = "T" . $subkey['factura_ticket'];
					$interfaz_ingresos_tiendas .= $med_string;
				}
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $subkey['factura_total'];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen($subkey['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";


				$interfaz_ingresos_tiendas .= "M1 102001009                      ";
				$med_string = $subkey['factura_serie'] . "-" . $subkey['factura_folio'];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $subkey['factura_total'];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen($subkey['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";


				$interfaz_ingresos_tiendas .= "M1 102001010                      ";
				if ($subkey['factura_ticket'] === '0'){
					$med_string = "T" . $rango_tickets[0]['PRIMER_TICKET'] . "-" . $rango_tickets[0]['SEGUNDO_TICKET'];
					$interfaz_ingresos_tiendas .= $med_string;
				} else {
					$med_string = "T" . $subkey['factura_ticket'];
					$interfaz_ingresos_tiendas .= $med_string;
				}
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $subkey['factura_total'];
				$interfaz_ingresos_tiendas .= " 1 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen($subkey['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";


				$interfaz_ingresos_tiendas .= "M1 102001009                      ";
				$med_string = $subkey['factura_serie'] . "-" . $subkey['factura_folio'];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $subkey['factura_total'];
				$interfaz_ingresos_tiendas .= " 1 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen($subkey['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . $subkey['vch_2'] . " " . $subkey['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";
			}

			$interfaz_ingresos_tiendas .= "M1 ";
			$med_string = $contable_depositos[0]["d_nuevo"];
			$interfaz_ingresos_tiendas .= $med_string;
			for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = "DEPOSITO";
			$interfaz_ingresos_tiendas .= $med_string;
			for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = $deposito[0]["XIMPORTE1"];
			$interfaz_ingresos_tiendas .= " 0 " . $med_string;
			for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
			$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
			for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			if (strlen(end($facturas_por_tienda)['vch_2']) == 2){
				$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['vch_2'] . " " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
			} else {
				$interfaz_ingresos_tiendas .= "  " . end($facturas_por_tienda)['vch_2'] . " " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
			}
			foreach ($facturas_por_tienda as $subkey){
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";
			}

			$interfaz_ingresos_tiendas .= "M1 ";
			$med_string = $contable_tarjetas[0]["d_nuevo"];
			$interfaz_ingresos_tiendas .= $med_string;
			for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = "TARJETAS";
			$interfaz_ingresos_tiendas .= $med_string;
			for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = $tarjetas[0]["XIMPORTE1"];
			$interfaz_ingresos_tiendas .= " 0 " . $med_string;
			for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
			$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
			for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
				$interfaz_ingresos_tiendas .= " ";
			}
			if (strlen(end($facturas_por_tienda)['vch_2']) == 2){
				$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['vch_2'] . " " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
			} else {
				$interfaz_ingresos_tiendas .= "  " . end($facturas_por_tienda)['vch_2'] . " " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
			}
			foreach ($facturas_por_tienda as $subkey){
				$interfaz_ingresos_tiendas .= "AM " . $subkey['umtblcfds_uuid'] . " \n";
			}

			$ultimo_elemento = count($facturas_por_tienda) - 1;
			end($facturas_por_tienda);
			while (key($facturas_por_tienda) !== null) {
				if (key($facturas_por_tienda) == $ultimo_elemento) {
					$detalle_factura = $database_super_soya->query(
						"SELECT detalle_noidentificacion, detalle_importe, id_seq, cci_numero 
						FROM `facturacion_detalle` 
						JOIN `fcatcc_ingresos` ON facturacion_detalle.detalle_noidentificacion = fcatcc_ingresos.id_seq 
						WHERE tclave = '" . $key['TCLAVE'] . "' AND detalle_folio = '" . current($facturas_por_tienda)['factura_folio'] . "'"
					)->fetchAll();
					
					foreach ($detalle_factura as $detalle){
						$interfaz_ingresos_tiendas .= "M1 ";
						$med_string = $detalle["cci_numero"];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $detalle["detalle_importe"];
						$interfaz_ingresos_tiendas .= " 1 " . $med_string;
						for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
						$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
						for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						if (strlen(current($facturas_por_tienda)['vch_2']) == 2){
							$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						} else {
							$interfaz_ingresos_tiendas .= "  " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						}
						$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					}
				} else {
					$VentaBarraTasa0 = 0;
					$VentaBarraTasa16 = 0;
					$VentaPisoTasa0 = 0;
					$VentaPisoTasa16 = 0;

					$deta_fact = $database_super_soya->query(
						"SELECT tclave, detalle_folio, detalle_noidentificacion, detalle_descripcion, detalle_importe 
						FROM `facturacion_detalle`
						WHERE tclave = '" . $key['TCLAVE'] . "' AND `detalle_folio` = '" . current($facturas_por_tienda)['factura_folio'] . "'"
					)->fetchAll();

					foreach ($deta_fact as $det){
						$IDESC = trim(explode("/", $det['detalle_descripcion'])[0]);
						$detalle_factura = $database_super_soya->query(
							"SELECT FArticulos.IBARRA, FIva.IV_FACTOR, facturacion_detalle.detalle_importe 
							FROM `facturacion_detalle` 
							JOIN `FArticulos` ON '" . $IDESC ."' = FArticulos.IDESC || '" . $det['detalle_noidentificacion'] . "' = FArticulos.ICODIGOBARRAS 
							JOIN `FIva` ON FArticulos.IV_CLAVE = FIva.IV_CLAVE 
							WHERE facturacion_detalle.tclave = '" . $det['tclave'] . "' AND facturacion_detalle.detalle_folio = '" . $det['detalle_folio'] . "' AND facturacion_detalle.detalle_noidentificacion = '" . $det['detalle_noidentificacion'] . "' AND facturacion_detalle.detalle_descripcion = '" . $det['detalle_descripcion'] . "' AND facturacion_detalle.detalle_importe = '" . $det['detalle_importe'] . "'"
						)->fetchAll();

						if ($detalle_factura[0]['IBARRA'] == '1' && $detalle_factura[0]['IV_FACTOR'] == '0.0000') {
							$VentaBarraTasa0 += $detalle_factura[0]['detalle_importe'];
						}

						if ($detalle_factura[0]['IBARRA'] == '1' && $detalle_factura[0]['IV_FACTOR'] == '.1600') {
							$VentaBarraTasa16 += $detalle_factura[0]['detalle_importe'];
						}

						if ($detalle_factura[0]['IBARRA'] == '0' && $detalle_factura[0]['IV_FACTOR'] == '0.0000') {
							$VentaPisoTasa0 += $detalle_factura[0]['detalle_importe'];
						}

						if ($detalle_factura[0]['IBARRA'] == '0' && $detalle_factura[0]['IV_FACTOR'] == '.1600') {
							$VentaPisoTasa16 += $detalle_factura[0]['detalle_importe'];
						}
					}

					$VentaBarraTasa0 = number_format($VentaBarraTasa0, 2);
					$VentaBarraTasa16 = number_format($VentaBarraTasa16, 2);
					$VentaPisoTasa0 = number_format($VentaPisoTasa0, 2);
					$VentaPisoTasa16 = number_format($VentaPisoTasa16, 2);

					/* $detalle_factura = $database_super_soya->query(
						"SELECT 
						SUM(CASE WHEN (FArticulos.IBARRA = 1 && FIva.IV_FACTOR = '0.0000') THEN facturacion_detalle.detalle_importe END) AS VentaBarraTasa0, 
						SUM(CASE WHEN (FArticulos.IBARRA = 1 && FIva.IV_FACTOR = '.1600') THEN facturacion_detalle.detalle_importe END) AS VentaBarraTasa16, 
						SUM(CASE WHEN (FArticulos.IBARRA = 0 && FIva.IV_FACTOR = '0.0000') THEN facturacion_detalle.detalle_importe END) AS VentaPisoTasa0, 
						SUM(CASE WHEN (FArticulos.IBARRA = 0 && FIva.IV_FACTOR = '.1600') THEN facturacion_detalle.detalle_importe END) AS VentaPisoTasa16 
						FROM `facturacion_detalle` 
						JOIN `FArticulos` ON facturacion_detalle.detalle_noidentificacion = FArticulos.ICODIGOBARRAS 
						JOIN `FIva` ON FArticulos.IV_CLAVE = FIva.IV_CLAVE 
						WHERE facturacion_detalle.tclave = '" . $key['TCLAVE'] . "' AND facturacion_detalle.detalle_folio = '" . current($facturas_por_tienda)['factura_folio'] . "'"
					)->fetchAll(); */

					if ($VentaBarraTasa0 != '0.00') {
						$interfaz_ingresos_tiendas .= "M1 ";
						$med_string = $cod_ingresos[0]['cci_numero'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $VentaBarraTasa0;
						$interfaz_ingresos_tiendas .= " 1 " . $med_string;
						for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
						$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
						for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						if (strlen(current($facturas_por_tienda)['vch_2']) == 2){
							$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						} else {
							$interfaz_ingresos_tiendas .= "  " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						}
						$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					}

					if ($VentaBarraTasa16 != '0.00') {
						$interfaz_ingresos_tiendas .= "M1 ";
						$med_string = $cod_ingresos[1]['cci_numero'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $VentaBarraTasa16;
						$interfaz_ingresos_tiendas .= " 1 " . $med_string;
						for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
						$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
						for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						if (strlen(current($facturas_por_tienda)['vch_2']) == 2){
							$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						} else {
							$interfaz_ingresos_tiendas .= "  " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						}
						$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					}

					if ($VentaPisoTasa0 != '0.00') {
						$interfaz_ingresos_tiendas .= "M1 ";
						$med_string = $cod_ingresos[2]['cci_numero'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $VentaPisoTasa0;
						$interfaz_ingresos_tiendas .= " 1 " . $med_string;
						for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
						$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
						for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						if (strlen(current($facturas_por_tienda)['vch_2']) == 2){
							$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						} else {
							$interfaz_ingresos_tiendas .= "  " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						}
						$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					}

					if ($VentaPisoTasa16 != '0.00') {
						$interfaz_ingresos_tiendas .= "M1 ";
						$med_string = $cod_ingresos[3]['cci_numero'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
						$interfaz_ingresos_tiendas .= $med_string;
						for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $VentaPisoTasa16;
						$interfaz_ingresos_tiendas .= " 1 " . $med_string;
						for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
						$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
						for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
							$interfaz_ingresos_tiendas .= " ";
						}
						if (strlen(current($facturas_por_tienda)['vch_2']) == 2){
							$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						} else {
							$interfaz_ingresos_tiendas .= "  " . current($facturas_por_tienda)['vch_2'] . " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
						}
						$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					}
				}
				
				if (floatval(current($facturas_por_tienda)['factura_t_importe_iva']) != 0) {
					$interfaz_ingresos_tiendas .= "M1 ";
					$med_string = $cod_ingresos[6]["cci_numero"];
					$interfaz_ingresos_tiendas .= $med_string;
					for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
					$interfaz_ingresos_tiendas .= $med_string;
					for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = current($facturas_por_tienda)['factura_t_importe_iva'];
					$interfaz_ingresos_tiendas .= " 1 " . $med_string;
					for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
					$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
					for ($i = 0; $i < (99 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
				}

				if (floatval(current($facturas_por_tienda)['factura_t_importe_ieps']) != 0) {
					$interfaz_ingresos_tiendas .= "M1 ";
					$med_string = $cod_ingresos[7]["cci_numero"];
					$interfaz_ingresos_tiendas .= $med_string;
					for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = current($facturas_por_tienda)['factura_serie'] . "-" . current($facturas_por_tienda)['factura_folio'];
					$interfaz_ingresos_tiendas .= $med_string;
					for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = current($facturas_por_tienda)['factura_t_importe_ieps'];
					$interfaz_ingresos_tiendas .= " 1 " . $med_string;
					for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
					$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
					for ($i = 0; $i < (99 - strlen($med_string)); $i++) {
						$interfaz_ingresos_tiendas .= " ";
					}
					$interfaz_ingresos_tiendas .= " " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
					$interfaz_ingresos_tiendas .= "AM " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
				}

				prev($facturas_por_tienda);
			}

			foreach ($nota_credito as $nota){
				$num_ticket = explode("-", $nota['factura_ticket'])[1];

				$atmfecha = $database_super_soya->query(
					"SELECT atmfecha FROM `pv_movimientos_enc` WHERE num_ticket = '" . $num_ticket . "' AND tclave = '" . $key['TCLAVE'] . "'"
				)->fetchAll();

				$factura_fecha = explode(" ", $atmfecha[0]['atmfecha'])[0];

				$factura_folio = $database_super_soya->query(
					"SELECT factura_folio FROM `facturacion` WHERE tclave = '" . $key['TCLAVE'] . "' AND factura_fecha LIKE '%" . $factura_fecha . "%'"
				)->fetchAll();

				$interfaz_ingresos_tiendas .= "M1 ";
				$med_string = $cod_ingresos[9]["cci_numero"];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota['factura_serie'] . "-" . $nota['factura_folio'] . " F-" . $factura_folio[0]['factura_folio'];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota["factura_subtotal"];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen(end($facturas_por_tienda)['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $nota['umtblcfds_uuid'] . " \n";

				$interfaz_ingresos_tiendas .= "M1 ";
				$med_string = $cod_ingresos[6]["cci_numero"];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota['factura_serie'] . "-" . $nota['factura_folio'] . " F-" . $factura_folio[0]['factura_folio'];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota["factura_t_importe_iva"];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen(end($facturas_por_tienda)['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $nota['umtblcfds_uuid'] . " \n";

				$interfaz_ingresos_tiendas .= "M1 ";
				$med_string = $cod_ingresos[7]["cci_numero"];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota['factura_serie'] . "-" . $nota['factura_folio'] . " F-" . $factura_folio[0]['factura_folio'];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $nota["factura_t_importe_ieps"];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (96 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				if (strlen(end($facturas_por_tienda)['vch_2']) == 2){
					$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				} else {
					$interfaz_ingresos_tiendas .= "  " . end($facturas_por_tienda)['vch_2'] . " " . $nota['umtblcfds_uuid'] . " \n";
				}
				$interfaz_ingresos_tiendas .= "AM " . $nota['umtblcfds_uuid'] . " \n";
			}

			if ($cantidad_gastos[0]["gastos"] != null) {
				$interfaz_ingresos_tiendas .= "M1 ";
				$med_string = $contable_gastos[0]["d_nuevo"];
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (31 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = "Gastos";
				$interfaz_ingresos_tiendas .= $med_string;
				for ($i = 0; $i < (30 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $cantidad_gastos[0]["gastos"];
				$interfaz_ingresos_tiendas .= " 0 " . $med_string;
				for ($i = 0; $i < (20 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$med_string = $fecha_formateada . " " . $key['TNOMBRE'];
				$interfaz_ingresos_tiendas .= " 0          0.0                  VENTA " . $med_string;
				for ($i = 0; $i < (99 - strlen($med_string)); $i++) {
					$interfaz_ingresos_tiendas .= " ";
				}
				$interfaz_ingresos_tiendas .= " " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
				$interfaz_ingresos_tiendas .= "AM " . end($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
			}

			end($facturas_por_tienda);
			while (key($facturas_por_tienda) !== null) {
				$interfaz_ingresos_tiendas .= "AD " . current($facturas_por_tienda)['umtblcfds_uuid'] . " \n";
				prev($facturas_por_tienda);
			}

			foreach ($nota_credito as $nota){
				$interfaz_ingresos_tiendas .= "AD " . $nota['umtblcfds_uuid'] . " \n";
			}
		}
		
		$response["interfaz_ingresos"] = $interfaz_ingresos_tiendas;
		$response["nombre_interfaz_ingresos"] = "Ingresos-" . $fecha_fracc[0] . $fecha_fracc[1] . $fecha_fracc[2] . "OSS990628CJA";
		print_r(json_encode($response));
	}, $entidad."get_ingresos_tiendas_interfaz");

// ================ GET PROVEEDORES FACTURAS SMN ================= 
	$router->map( 'GET', "$entidad/proveedores_smn/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$proveedores = $database_super_soya->select(
			"FProveedores", 
			["PCLAVE", "PRAZON"],
			["PACTIVO" => "1"]
		);

		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$response["proveedores"] = $proveedores;
		print_r(json_encode($response));
	}, $entidad."get_proveedores_smn");

// ================ GET FACTURAS DETALLE SMN =================
	function obtenerDatosFactura($importar_por, $clave_producto, $clave_tienda_proveedor) {
		global  $database_super_soya;

		if ($importar_por === 'clave_dasta') {
			$datos_factura = $database_super_soya->query(
				"SELECT FArticulos.ICLAVE, FArticulos.ICLAVEPROV, FArticulos.ICODIGOBARRAS, FArticulos.IDESC, FTiendasProv.tclave, FArticulos.IEMPAQUE, FArTi.ATCOSTO 
				FROM FArticulos 
				INNER JOIN FArTi ON FArticulos.ICLAVE = FArTi.ICLAVE 
				INNER JOIN FTiendasProv ON FArTi.TCLAVE = FTiendasProv.tclave 
				WHERE FArticulos.ICLAVE = '" . $clave_producto . "' AND FTiendasProv.tclaveprov = '" . $clave_tienda_proveedor . "'"
			)->fetchAll();
		} else if ($importar_por === 'clave_proveedor') {
			$datos_factura = $database_super_soya->query(
				"SELECT FArticulos.ICLAVE, FArticulos.ICLAVEPROV, FArticulos.ICODIGOBARRAS, FArticulos.IDESC, FTiendas.TCLAVE, FArticulos.IEMPAQUE, FArTi.ATCOSTO 
				FROM FArticulos 
				INNER JOIN FArTi ON FArticulos.ICLAVE = FArTi.ICLAVE 
				INNER JOIN FTiendas ON FArTi.TCLAVE = FTiendas.TCLAVE 
				WHERE FArticulos.ICLAVEPROV = '" . $clave_producto . "' AND FTiendas.TCLIENTESMN = '" . $clave_tienda_proveedor . "'"
			)->fetchAll();
		}
		
		return $datos_factura;
	}
	function costoBD($pieza_empaque, $empaque, $costo) {
		if ($pieza_empaque == "empaque") {
			$costo_final = round($empaque * $costo, 2);
			$costo_final = number_format($costo_final, 2);
			return $costo_final;
		} else {
			return $costo;
		}
	}
	$router->map( 'PUT', "$entidad/facturas_detalle_smn/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$json = file_get_contents("php://input"); 
		$factura = json_decode($json);

		$array_factura = explode("\r\n", $factura->CONTENIDO);
		array_pop($array_factura);
		$array_factura_detallado = [];
		$consec = 0;
		$folio_anterior = '';
		$ban_NEXIS = 0;

		if ($factura->PROVEEDOR == 1) {
			foreach ($array_factura as $indice => $detalle){
				$array_detalle = explode("\t", $detalle);
				if ($indice > 0) {
					if ($folio_anterior == $array_detalle[2]) {
						$consec++;
					} else {
						$consec = 0;
					}
				}
				$folio_anterior = $array_detalle[2];
				$consulta = obtenerDatosFactura($factura->IMPORTAR, $array_detalle[0], $array_detalle[3]);
				if (count($consulta) == 0) {
					$producto = "NEXIS";
					$codigobarras = "NEXIS";
					$descripcion = "NEXIS";
					$tienda = "NEXIS";
					$empaque = "NEXIS";
					$precio = "";
					if ($ban_NEXIS == 0) {
						$ban_NEXIS = 1;
					}
				} else {
					$producto = $consulta[0]['ICLAVEPROV'];
					$codigobarras = $consulta[0]['ICODIGOBARRAS'];
					$descripcion = $consulta[0]['IDESC'];
					$tienda = $consulta[0]['tclave'];
					$empaque = $consulta[0]['IEMPAQUE'];
					$precio = $consulta[0]['ATCOSTO'];
					$array_detalle[5] = round($array_detalle[5], 2);
					$array_detalle[5] = number_format($array_detalle[5], 2);
					$costo_BD = costoBD($factura->CANTIDAD, $consulta[0]['IEMPAQUE'], $consulta[0]['ATCOSTO']);
					if ($costo_BD == $array_detalle[5]) {
						$diferencia = "";
					} else {
						$diferencia = "Precio: " . $costo_BD . " - " . $array_detalle[5];
					}
				}
				$fecha_bd = date('Y-m-d', strtotime(str_replace('/', '-', $array_detalle[4])));
				$cantidad_bd = number_format($array_detalle[1], 3);
				array_push($array_factura_detallado, ["clave" => $array_detalle[0], "producto" => $producto, "codigobarras" => $codigobarras, "descripcion" => $descripcion, "cantidad" => $array_detalle[1], "cantidad_BD" => $cantidad_bd, "folio" => $array_detalle[2], "cliente" => $array_detalle[3], "fecha" => $array_detalle[4], "fecha_BD" => $fecha_bd, "tienda" => $tienda, "empaque" => $empaque, "loc" => $indice + 1, "consec" => $consec, "diferencias" => $diferencia, "costo" => $array_detalle[5]]);
			}
		} else if ($factura->PROVEEDOR == 2) {
			foreach ($array_factura as $indice => $detalle){
				$array_detalle = explode("\t", $detalle);
				if ($indice > 0) {
					if ($folio_anterior == $array_detalle[2]) {
						$consec++;
					} else {
						$consec = 0;
					}
				}
				$folio_anterior = $array_detalle[2];
				$consulta = obtenerDatosFactura($factura->IMPORTAR, $array_detalle[0], $array_detalle[3]);
				if (count($consulta) == 0) {
					$clave = "NEXIS";
					$codigobarras = "NEXIS";
					$descripcion = "NEXIS";
					$tienda = "NEXIS";
					$empaque = "NEXIS";
					$precio = "";
					if ($ban_NEXIS == 0) {
						$ban_NEXIS = 1;
					}
				} else {
					$clave = $consulta[0]['ICLAVE'];
					$codigobarras = $consulta[0]['ICODIGOBARRAS'];
					$descripcion = $consulta[0]['IDESC'];
					$tienda = $consulta[0]['TCLAVE'];
					$empaque = $consulta[0]['IEMPAQUE'];
					$costo_BD = costoBD($factura->CANTIDAD, $consulta[0]['IEMPAQUE'], $consulta[0]['ATCOSTO']);
					if ($array_detalle[7] == "") {
						$costo_F = round($array_detalle[5], 2);
						$costo_F = number_format($costo_F, 2);
					} else {
						$costo_F = round($array_detalle[5] - ($array_detalle[7] / 100 * $array_detalle[5]), 2);
						$costo_F = number_format($costo_F, 2);
					}
					if ($costo_BD == $costo_F) {
						$diferencia = "";
					} else {
						$diferencia = "Precio: " . $costo_BD . " - " . $costo_F;
					}
				}
				preg_match("/\d+/", $array_detalle[2], $coincidencia);
				$array_detalle[2] = $coincidencia[0];
				$array_detalle[4] = date('d/m/Y', strtotime($array_detalle[4]));
				$fecha_bd = date('Y-m-d', strtotime(str_replace('/', '-', $array_detalle[4])));
				$cantidad_bd = number_format($array_detalle[1], 3);
				array_push($array_factura_detallado, ["clave" => $clave, "producto" => $array_detalle[0], "codigobarras" => $codigobarras, "descripcion" => $descripcion, "cantidad" => $array_detalle[1], "cantidad_BD" => $cantidad_bd, "folio" => $array_detalle[2], "cliente" => $array_detalle[3], "fecha" => $array_detalle[4], "fecha_BD" => $fecha_bd, "tienda" => $tienda, "empaque" => $empaque, "loc" => $indice + 1, "consec" => $consec, "diferencias" => $diferencia, "costo" => $costo_F]);
			}
		} else if ($factura->PROVEEDOR == 7) {
			foreach ($array_factura as $indice => $detalle){
				$array_detalle = explode("\t", $detalle);
				if ($indice > 0) {
					if ($folio_anterior == $array_detalle[2]) {
						$consec++;
					} else {
						$consec = 0;
					}
				}
				$folio_anterior = $array_detalle[2];
				$consulta = obtenerDatosFactura($factura->IMPORTAR, $array_detalle[0], $array_detalle[3]);
				if (count($consulta) == 0) {
					$producto = "NEXIS";
					$codigobarras = "NEXIS";
					$descripcion = "NEXIS";
					$tienda = "NEXIS";
					$empaque = "NEXIS";
					$diferencia = "";
					if ($ban_NEXIS == 0) {
						$ban_NEXIS = 1;
					}
				} else {
					$producto = $consulta[0]['ICLAVEPROV'];
					$codigobarras = $consulta[0]['ICODIGOBARRAS'];
					$descripcion = $consulta[0]['IDESC'];
					$tienda = $consulta[0]['tclave'];
					$empaque = $consulta[0]['IEMPAQUE'];
					$array_detalle[5] = round($array_detalle[5], 2);
					$array_detalle[5] = number_format($array_detalle[5], 2);
					$costo_BD = costoBD($factura->CANTIDAD, $consulta[0]['IEMPAQUE'], $consulta[0]['ATCOSTO']);
					if ($costo_BD == $array_detalle[5]) {
						$diferencia = "";
					} else {
						$diferencia = "Precio: " . $costo_BD . " - " . $array_detalle[5];
					}
				}
				$fecha_bd = date('Y-m-d', strtotime(str_replace('/', '-', $array_detalle[4])));
				$cantidad_bd = number_format($array_detalle[1], 3);
				array_push($array_factura_detallado, ["clave" => $array_detalle[0], "producto" => $producto, "codigobarras" => $codigobarras, "descripcion" => $descripcion, "cantidad" => $array_detalle[1], "cantidad_BD" => $cantidad_bd, "folio" => $array_detalle[2], "cliente" => $array_detalle[3], "fecha" => $array_detalle[4], "fecha_BD" => $fecha_bd, "tienda" => $tienda, "empaque" => $empaque, "loc" => $indice + 1, "consec" => $consec, "diferencias" => $diferencia, "costo" => $array_detalle[5]]);
			}
		} else {
			$response["response"] = "provInv";
		}

		$response["bloq_import"] = $ban_NEXIS;
		$response["factura"] = $array_factura_detallado;
		print_r(json_encode($response));
	}, $entidad."put_facturas_detalle_smn");

// ================ POST IMPORTAR FACTURAS DETALLE SMN =================
	$router->map( 'POST', "$entidad/facturas_detalle_smn/importar/", function(){
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$json = file_get_contents("php://input"); 
		$factura = json_decode($json);


		foreach ($factura->FACTURA_DETALLADA as $indice => $detalle){

			# Verificar si existen los datos necesarios

			if ( !isset($detalle->tienda) || $detalle->tienda === null) {
				$response = ["response"=>"error", "error"=>"La clave de tienda no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($factura->PCLAVE) || $factura->PCLAVE === null) {
				$response = ["response"=>"error", "error"=>"La clave del provedor no existe. Escoje un provedor porfavor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->clave) || $detalle->clave === null) {
				$response = ["response"=>"error", "error"=>"La clave no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->folio) || $detalle->folio == null) {
				$response = ["response"=>"error", "error"=>"El folio no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->cantidad_BD) || $detalle->cantidad_BD === null) {
				$response = ["response"=>"error", "error"=>"La cantidad no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->fecha_BD) || $detalle->fecha_BD === null) {
				$response = ["response"=>"error", "error"=>"La fecha no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->consec) || $detalle->consec === null) {
				$response = ["response"=>"error", "error"=>" Consec no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			if (!isset($detalle->costo) || $detalle->costo === null) {
				$response = ["response"=>"error", "error"=>"El costo no existe. Verifica los datos de tu Factura o Provedor"];
				print_r(json_encode($response));
				die();
			}

			# Verificar si ya existe el registro
			if ($database_super_soya->has("FFacturasProv",["tclave" => $detalle->tienda, "pclave" => $factura->PCLAVE, "iclave" => $detalle->clave, "Factura" => $detalle->folio, "Cantidad" => $detalle->cantidad_BD, "odc" => $factura->ODC == "" ? null : $factura->ODC, "fecha" => $detalle->fecha_BD, "id_loc" => $detalle->consec, "otroc" => $detalle->costo])) {
				$response = ["response"=>"error", "error"=>"Ya existen algunos registros"];
				print_r(json_encode($response));
				die();
			}

		}

		try {
			// Iniciar una transacción
			$database_super_soya->beginTransaction();
		
			foreach ($factura->FACTURA_DETALLADA as $indice => $detalle) {
				$exists = $database_super_soya->has(
					"FFacturasProv",
					[
						"tclave" => $detalle->tienda,
						"pclave" => $factura->PCLAVE,
						"iclave" => $detalle->clave,
						"Factura" => $detalle->folio,
						"Cantidad" => $detalle->cantidad_BD,
						"odc" => $factura->ODC == "" ? null : $factura->ODC,
						"fecha" => $detalle->fecha_BD,
						"id_loc" => $detalle->consec,
						"otroc" => $detalle->costo,
						"otroi" => null
					]
				);
		
				if (!$exists) {
					$database_super_soya->insert(
						"FFacturasProv",
						[
							"tclave" => $detalle->tienda,
							"pclave" => $factura->PCLAVE,
							"iclave" => $detalle->clave,
							"Factura" => $detalle->folio,
							"Cantidad" => $detalle->cantidad_BD,
							"odc" => $factura->ODC == "" ? null : $factura->ODC,
							"fecha" => $detalle->fecha_BD,
							"id_loc" => $detalle->consec,
							"otroc" => $detalle->costo,
							"otroi" => null
						]
					);
		
					// Verificar si ocurrió algún error en la operación de inserción
					if ($database_super_soya->error()[1] > 0) {
						throw new Exception($database_super_soya->error()[2]);
					}
				}
			}
		
			// Si todo ha ido bien, confirmar la transacción
			$database_super_soya->commit();

		} catch (Exception $e) {
			// En caso de error, hacer rollback para deshacer las operaciones
			$database_super_soya->rollback();
		
			// Manejar el error adecuadamente, por ejemplo, imprimir un mensaje JSON con información del error.
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $e->getMessage()];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));
	}, $entidad."post_facturas_detalle_smn_importar");


	// ================ GET ARTICULOS INVENTARIO FISICO =================

	$router->map( 'GET', "$entidad/inventario_fisico/obtener/", function(){
		
		global  $database_super_soya;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		if ( !isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === "0") {
			$response = ["response"=>"error", "error"=>"No existe Tienda, Escoge la Tienda", "message"=> "No existe Tienda, Escoge la Tienda"];
			print_r(json_encode($response));
			die();
		}

		$tienda = $_REQUEST["tienda"];

		$articulos = [];

		try {

			$articulos = $database_super_soya->query("
			SELECT Inventario.iclave, FArticulos.ICODIGOBARRAS, FArticulos.IDESC, FArTi.atexist
			FROM FArticulos
			JOIN (
			
				SELECT FArTi1.iclave, FArTi1.atexist	
				FROM FArTi FArTi1
				JOIN(
					SELECT iclave, tclave
					FROM FArTi
						WHERE tclave = 36
					GROUP BY iclave
				) FArTi2 ON FArTi1.iclave = FArTi2.iclave AND FArTi1.tclave = FArTi2.tclave
				
			) FArTi ON FArticulos.ICLAVE = FArTi.iclave
                        JOIN (
			
				SELECT Inventario1.iclave, Inventario1.atexist	
				FROM Inventario Inventario1
				JOIN(
					SELECT iclave, MAX(fecha) as fecha_mas_reciente, tclave
					FROM Inventario
						WHERE tclave = ".$tienda."
					GROUP BY iclave
				) Inventario2 ON Inventario1.iclave = Inventario2.iclave AND Inventario1.fecha = Inventario2.fecha_mas_reciente AND Inventario1.tclave = Inventario2.tclave
				
			) Inventario ON FArticulos.ICLAVE = Inventario.iclave
			WHERE FArticulos.IBARRA = 0;
			")->fetchAll();

		} catch (\Throwable $th) {
			$response = ["response"=>"error", "error"=>"No se obtuvieron los datos", "message"=>$th->getMessage()];
			print_r(json_encode($response));
			die();
		}
		
		$response["articulos"] = $articulos;
		print_r(json_encode($response));
		//print_r($database_super_soya -> last());
	}, $entidad."get_inventario_fisico_obtener" );


	// ================ POST ARTICULOS CONTEO =================

	$router->map("PUT", "$entidad/conteo/importar/", function() {

		global $database_super_soya;
		$response = ["response" => "success", "message" => "Se ha importado el conteo"];
		date_default_timezone_set("America/Mexico_City");

		$json = file_get_contents("php://input");
		$datos = json_decode($json);

		$tienda = $datos->tienda;
		$conteos = $datos->objetos;

		if (($tienda == Null or $tienda == "0") or ($conteos == Null or $conteos == []		)) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => "No existe informacion"];
			print_r(json_encode($response));
			die();
		}

		try {

			// Iniciar una transacción
			$database_super_soya->beginTransaction();
			  
			$fechaHoy = date('Y-m-d');
			$fechaManana = date('Y-m-d', strtotime('+1 day'));
			$inicioIF = $database_super_soya->select(
				"FBitacoraProcesos",
				["BPCLASIFICACION"], 
				[
					"AND" => [
						"TCLAVE" => $tienda,
						"UDDATE[>=]" => $fechaHoy,
						"UDDATE[<=]" => $fechaManana
					]
				] 
			);
			$claveIIF = $inicioIF[0]['BPCLASIFICACION'];				

			if ($claveIIF === 'IIF') {
				$response = ["response" => "error", "message" => "Inventario físico ya iniciado", "error" => "Ya se inicio el inventario físico el día de hoy"];
				print_r(json_encode($response));
				die();				
			}
			else{				
				$ultimoRegistro = $database_super_soya->max("FBitacoraProcesos", "BPSEQ");			
				$ultimoRegistro ++;					
				$database_super_soya->insert(
					"FBitacoraProcesos",
					[
						"BPSEQ" => $ultimoRegistro,
						"TCLAVE" => $tienda,
						"BPTEXTO" => 'Inicio de inventario fisico',
						"BPCLASIFICACION" => 'IIF',
						"UDDATE" => Medoo\Medoo::raw("NOW()"),
						"USERID" => 1
					]
				);

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}
			}


			$datos = [
				['MCLAVE' => '99999', 'MDESCRIPCION' => 'MANUAL'],
				['MCLAVE' => '99998', 'MDESCRIPCION' => 'AJUSTE'],
				['MCLAVE' => '99997', 'MDESCRIPCION' => 'NO RELACIONADOS'],
				['MCLAVE' => '130', 'MDESCRIPCION' => 'Externo']				
			];
			
			foreach ($datos as $dato) {
				$database_super_soya->update(
					"FMuebles",
					[
						"MDESCRIPCION" => $dato['MDESCRIPCION'],
						"UDDATE" => Medoo\Medoo::raw("NOW()"),
						"USERID" => 1
					],
					[
						"TCLAVE" => $tienda,
						"MCLAVE" => $dato['MCLAVE']
					]
				);
				
				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}
			}			

				$ultimoCSEQ = $database_super_soya->max("FConteo", "CSEQ");

				foreach ($conteos as $conteo) {
					
					$clave = (int)$conteo->CLAVE;
					$fisico = sprintf("%.3f", floatval($conteo->FISICO)); 
					$ultimoCSEQ++;

					$database_super_soya->insert(
						"FConteo",
						[
							"MCLAVE" => '130',
							"TCLAVE" => $tienda,
							"ICLAVE" => $clave,
							"CCONTEO1" => $fisico,
							"CCONTEO2" => $fisico,
							"UDDATE" => Medoo\Medoo::raw("NOW()"),
							"USERID" => 1,
							"CSEQ" => $ultimoCSEQ
						]
					);			
					
					// Verificar si ocurrió algún error en la operación de inserción
					if ($database_super_soya->error()[1] > 0) {
						throw new Exception($database_super_soya->error()[2]);
					}

				}

				// Si todo ha ido bien, confirmar la transacción
			$database_super_soya->commit();
			
		} catch (\Exception $e) {
			
			$database_super_soya->rollback();
		
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $e->getMessage()];
			print_r(json_encode($response));
			die();

		}

		print_r(json_encode($response));
	}, $entidad."post_conteo_importar");

	// ================ GET INFORMACION PDF =================
	$router->map( 'GET', "$entidad/articulos/valuacion", function(){
		
		global  $database_super_soya;
		$tienda = $_REQUEST["tienda"];
		$fecha = $_REQUEST["fecha"];
		$informacion = [];

		if (($tienda == Null or $tienda == "0") or ($fecha == Null or $fecha == "")) {
			$response = ["response" => "error", "message" => "No se selecciono fecha o tienda", "error" => "No se selecciono fecha o tienda"];
			print_r(json_encode($response));
			die();
		}

		try {		
			$trazon = $database_super_soya->select(
				"FTiendas",
				["TRAZON"], 
				["TCLAVE" => $tienda] 
			);
			$informacion["TRAZON"] = $trazon[0]['TRAZON'];

			$folio = $database_super_soya->select(
				"FMovArTi",
				["DPFOLIO"], 
				["DPMOVIMIENTO" => 'AI', "TCLAVE" => $tienda, "ATMFECHA" => $fecha, "LIMIT" => 1] 
			);
			if($folio[0]['DPFOLIO'] == null){
				$response = ["response" => "error", "message" => "No se tiene registro de ajuste para la fecha o tienda seleccionada", "error" => "No se tiene registro de ajuste para la fecha o tienda seleccionada"];
				print_r(json_encode($response));
				die();
			}

			$informacion["FOLIO"] = $folio[0]['DPFOLIO'];

			$no_articulos = $database_super_soya->query("
			SELECT count(Inventario.iclave) as articuloscontados
			FROM FArticulos			
                        JOIN (			
				SELECT Inventario1.iclave, Inventario1.atexist	
				FROM Inventario Inventario1
				JOIN(
					SELECT iclave, fecha as fecha_mas_reciente, tclave
					FROM Inventario
						WHERE tclave = ".$tienda." and fecha = '".$fecha."'
					GROUP BY iclave
				) Inventario2 ON Inventario1.iclave = Inventario2.iclave AND Inventario1.fecha = Inventario2.fecha_mas_reciente AND Inventario1.tclave = Inventario2.tclave
				
			) Inventario ON FArticulos.ICLAVE = Inventario.iclave
			WHERE FArticulos.IBARRA = 0
			")->fetchAll();				
			$informacion["NO_ARTICULOS"] = $no_articulos[0]['articuloscontados'];
			
			$no_articulos_ajustados = $database_super_soya->query("
			SELECT count(FMovArTi.iclave) as articulosajustados
			FROM FMovArTi
			INNER JOIN FArticulos on FMovArTi.ICLAVE = FArticulos.ICLAVE and FArticulos.IBARRA = 0 and FMovArTi.ATMFECHA = '".$fecha."' and FMovArTi.TCLAVE = ".$tienda." and FMovArTi.DPMOVIMIENTO = 'AI'
			")->fetchAll();	
			if($no_articulos_ajustados[0]['articulosajustados'] == 0){
				$response = ["response" => "error", "message" => "No se tiene registro de ajuste para la fecha o tienda seleccionada", "error" => "No se tiene registro de ajuste para la fecha o tienda seleccionada",
			"query" => $database_super_soya->last()];
				print_r(json_encode($response));
				die();
			}		
			$informacion["NO_ARTICULOS_AJUSTADOS"] = $no_articulos_ajustados[0]['articulosajustados'];
						
			/* Código original
			$preinventario = $database_super_soya->query("
			SELECT Inventario.ICLAVE, Inventario.ATEXIST, FArticulos.ICOSTO, FArticulos.IVENTA FROM Inventario 
			INNER JOIN FArticulos ON Inventario.ICLAVE = FArticulos.ICLAVE
			WHERE TCLAVE = '".$tienda."' AND FECHA = '".$fecha."'")->fetchAll();	
			$informacion["PREINVENTARIO"] = $preinventario; */

			/* Código nuevo consulta ATEXIST */
			$preinventario = $database_super_soya->query("
    		SELECT Inventario.ICLAVE, FArTi_Escritorio.ATEXIST, FArticulos.ICOSTO, FArticulos.IVENTA 
    		FROM Inventario 
    		INNER JOIN FArticulos ON Inventario.ICLAVE = FArticulos.ICLAVE
    		INNER JOIN FArTi_Escritorio ON FArTi_Escritorio.ICLAVE = Inventario.ICLAVE 
    		AND FArTi_Escritorio.TCLAVE = '".$tienda."' 
    		WHERE Inventario.TCLAVE = '".$tienda."' AND Inventario.FECHA = '".$fecha."'")->fetchAll();	
			$informacion["PREINVENTARIO"] = $preinventario;


			$inventario = $database_super_soya->query("
			SELECT Inventario.ICLAVE, Inventario.FISICO, FArticulos.ICOSTO, FArticulos.IVENTA FROM Inventario 
			INNER JOIN FArticulos ON Inventario.ICLAVE = FArticulos.ICLAVE
			WHERE TCLAVE = '".$tienda."' AND FECHA = '".$fecha."'")->fetchAll();	
			$informacion["INVENTARIO"] = $inventario;

			$fecha_ultimo_inventario = $database_super_soya->query("
			SELECT FMovArTi.atmfecha
			FROM FMovArTi
			INNER JOIN FArticulos on FMovArTi.ICLAVE = FArticulos.ICLAVE and FArticulos.IBARRA = 0 and FMovArTi.ATMFECHA < '".$fecha."' and FMovArTi.TCLAVE = ".$tienda." and FMovArTi.DPMOVIMIENTO = 'AI' 
			order by atmfecha desc limit 1
			")->fetchAll();			
			
			$fecha_obj = date_create($fecha);			
			date_modify($fecha_obj, '-1 day');			
			$fecha_dia_anterior = date_format($fecha_obj, 'Y-m-d');
			$importe_venta_entre_inventarios = $database_super_soya->query("
			SELECT SUM(FArticulos.ICOSTO* det.atmcant) AS venta_a_costo, SUM(det.atmventa* det.atmcant) AS venta_a_venta
			FROM pv_movimientos_det det
			INNER JOIN FArticulos on det.iclave = FArticulos.ICLAVE
			WHERE atmfecha between '".$fecha_ultimo_inventario[0]['atmfecha']." 00-00-00' and '".$fecha_dia_anterior." 23-59-59' and tclave = '".$tienda."'
			")->fetchAll();			
			$informacion["IMPORTE_VENTAS_ENTRE_INVENTARIO_COSTO"] = $importe_venta_entre_inventarios[0]['venta_a_costo'];
			$informacion["IMPORTE_VENTAS_ENTRE_INVENTARIO_VENTA"] = $importe_venta_entre_inventarios[0]['venta_a_venta'];

		} catch (\Throwable $th) {
			$response = ["response"=>"error", "error"=>"No se obtuvieron los datos", "message"=>$th->getMessage()];
			print_r(json_encode($response));
			die();
		}
		
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => $informacion];
		print_r(json_encode($response));		
		//print_r($database_super_soya -> last());
	}, $entidad."get_atmseq" );
	

	// ================ PUT AJUSTE INVENTARIO FISICO =================

	$router->map("POST", "$entidad/ajuste-inventario/", function(){

		global $database_super_soya;
		$response = ["response" => "success", "message" => "Se realizo el ajuste"];

		$json = file_get_contents("php://input");
		$datos = json_decode($json);

		$tienda = $datos->tienda;
		$conteos = $datos->objetos;

		if (($tienda == Null or $tienda == "0") or ($conteos == Null or $conteos == [])) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => "No existe informacion"];
			print_r(json_encode($response));
			die();
		}

		$dpfolio = $database_super_soya->select(
			"FFolios",
			["FOFOLIO"], 
			["TCLAVE" => $tienda, "FOTIPOMOV" => "AI"] 
		);


		$dpfolio = intval($dpfolio);


		if ($dpfolio == 0 || $dpfolio == null) {
			$dpfolio = 1;
		} 
		else if($dpfolio > 0)  {
			$dpfolio = $dpfolio + 1;
		}


		try {

			
			$database_super_soya->beginTransaction();

			foreach ($conteos as $conteo) {
				
				$clave = $conteo->CLAVE;
				$fisico = sprintf("%.3f", floatval($conteo->FISICO)); 
				$teorico = sprintf("%.3f", floatval($conteo->TEORICO)); 
				$atmcant = $fisico - $teorico;
				$atmcosto = 0.00;
				$atmventa = 0.00;
				$tipo = 'P';
				$atmref = "";

				if ($atmcant == 0.000) {
					$tipo = 'T';
				}

				$datos_iclave = $database_super_soya->select(
					"FArticulos",         
					["ICOSTO", "IVENTA"], 
					["ICLAVE" => $clave]  
				);

				$strclave = strval($clave);

				if (strlen($strclave) < 5) {
					$falta = 5 - strlen($strclave);

					while ($falta != 0) {
						$strclave .= "0"; 

						$falta = $falta - 1;
					}

					$atmref = strval($tienda) . $strclave;  

				} else {
					$atmref = strval($tienda) . substr($strclave, 0, 5);
				}

				$atmref = intval($atmref);

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}

				$atmcosto = sprintf("%.3f",floatval($datos_iclave[0]["ICOSTO"]));
				$atmventa = sprintf("%.3f", floatval($datos_iclave[0]["IVENTA"]));

				$atmcosto_cant = $atmcant * $atmcosto;
				$atmventa_cant = $atmcant * $atmventa;

				$atmseq = $database_super_soya->query("
				SELECT ATMSEQ FROM FMovArTi ORDER BY ATMSEQ DESC LIMIT 1
				")->fetchAll();					
				$atmseqval = $atmseq[0]['ATMSEQ'] + 1;

				if ($atmcant != 0) {
					$database_super_soya->insert(
						"FMovArTi",
						[
							"ATMSEQ" => $atmseqval, // Autoincrement
							"TCLAVE" => $tienda,
							"ICLAVE" => $clave,
							"PCLAVE" => null,     
							"DPFOLIO" => $dpfolio,    
							"ATMREF" => $atmref,     
							"ATMFECHA" => Medoo\Medoo::raw("CURRENT_DATE()"),
							"ATMDESC" => 'AI',
							"ATMCANT" => $atmcant,
							"ATMDOC" => null,    
							"UDDATE" => Medoo\Medoo::raw("NOW()"),
							"USERID" => 1,
							"ATMCOSTO" => $atmcosto_cant,
							"ATMVENTA" => $atmventa_cant,
							"DPMOVIMIENTO" => 'AI'
						]
					);
				}


				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}


				$database_super_soya->insert(
					"Inventario",
					[
						"tclave" => $tienda,
						"iclave" => $clave,
						"fisico" => $fisico,
						"atexist" => $teorico,
						"atcostoprom" => $atmcosto,
						"atventareg" => $atmventa,
						"fecha" => Medoo\Medoo::raw("NOW()"),
						"atcosto" => $atmcosto,
						"tipo" => $tipo
					]
				);											

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}

			}

			//Ajuste articulos barra
			$articulos_barra = $database_super_soya->query("
			SELECT FArTi.iclave, FArticulos.ICODIGOBARRAS, FArticulos.IDESC, FArTi.atexist
			FROM FArticulos
			JOIN (
			
				SELECT FArTi1.iclave, FArTi1.atexist	
				FROM FArTi FArTi1
				JOIN(
					SELECT iclave, tclave
					FROM FArTi
						WHERE tclave = ".$tienda."
					GROUP BY iclave
				) FArTi2 ON FArTi1.iclave = FArTi2.iclave AND FArTi1.tclave = FArTi2.tclave AND FArTi1.atexist != 0
				
			) FArTi ON FArticulos.ICLAVE = FArTi.iclave                        
			WHERE FArticulos.IBARRA = 1
			")->fetchAll();

			foreach ($articulos_barra as $articulo) {

				$atmseq = $database_super_soya->query("
				SELECT ATMSEQ FROM FMovArTi ORDER BY ATMSEQ DESC LIMIT 1
				")->fetchAll();					
				$atmseqval = $atmseq[0]['ATMSEQ'] + 1;				
				$clave = $articulo["iclave"];
				$strclave = strval($clave);

				if (strlen($strclave) < 5) {
					$falta = 5 - strlen($strclave);

					while ($falta != 0) {
						$strclave .= "0"; 

						$falta = $falta - 1;
					}

					$atmref = strval($tienda) . $strclave;  

				} else {
					$atmref = strval($tienda) . substr($strclave, 0, 5);
				}

				$atmref = intval($atmref);

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}

				$atmcant = 0 - ($articulo['atexist']);

				$datos_iclave = $database_super_soya->select(
					"FArticulos",         
					["ICOSTO", "IVENTA"], 
					["ICLAVE" => $clave]  
				);

				$atmcosto = sprintf("%.3f",floatval($datos_iclave[0]["ICOSTO"]));
				$atmventa = sprintf("%.3f", floatval($datos_iclave[0]["IVENTA"]));

				$atmcosto_cant = $atmcant * $atmcosto;
				$atmventa_cant = $atmcant * $atmventa;


					$database_super_soya->insert(
						"FMovArTi",
						[
							"ATMSEQ" => $atmseqval, // Autoincrement
							"TCLAVE" => $tienda,
							"ICLAVE" => $clave,
							"PCLAVE" => null,     
							"DPFOLIO" => $dpfolio,    
							"ATMREF" => $atmref,     
							"ATMFECHA" => Medoo\Medoo::raw("DATE_SUB(CURRENT_DATE(), INTERVAL 1 DAY)"),
							"ATMDESC" => 'AI',
							"ATMCANT" => $atmcant,
							"ATMDOC" => null,    
							"UDDATE" => Medoo\Medoo::raw("NOW()"),
							"USERID" => 1,
							"ATMCOSTO" => $atmcosto_cant,
							"ATMVENTA" => $atmventa_cant,
							"DPMOVIMIENTO" => 'AI'
						]
					);

					if ($database_super_soya->error()[1] > 0) {
						throw new Exception($database_super_soya->error()[2]);
					}

					$database_super_soya->update("FArTi", 
							[
								"ATEXIST" => 0,								
							],
							[
								"ICLAVE" => $clave,								
								"TCLAVE" => $tienda
							]
						);
					if ($database_super_soya->error()[1] > 0) {
						throw new Exception($database_super_soya->error()[2]);
					}
				}


			$database_super_soya->commit();

		
		} catch (\Exception $e) {
			
			$database_super_soya->rollback();
		
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $e->getMessage()];
			print_r(json_encode($response));
			die();

		}

		print_r(json_encode($response));
	}, $entidad."post_ajuste_inventario");


	// =============== GET ARTICULOS EXCEL =========================

	$router->map("GET", "$entidad/reporte-inventario/", function() {

		global $database_super_soya;
		$response = ["response" => "success", "message" => "Se obtuvo el reporte"];

		if ( (!isset($_REQUEST["tienda"]) || $_REQUEST["tienda"] === 0 ) || (!isset($_REQUEST["fecha"]) || $_REQUEST["fecha"] === "")) {
			$response = ["response"=>"error", "error"=>"Escoge la Tienda o la Fecha", "message"=> "Escoge la Tienda o la Fecha"];
			print_r(json_encode($response));
			die();
		}

		$tienda = $_REQUEST["tienda"];
		$fecha = $_REQUEST["fecha"];

		$data = $database_super_soya->select('Inventario', [
			'[>]FArticulos' => ['iclave' => 'ICLAVE']
		], [
			'CLAVE' => Medoo\Medoo::raw('FArticulos.ICLAVE'),
			'CODIGOBARRAS' => Medoo\Medoo::raw('FArticulos.ICODIGOBARRAS'),
			'DESCRIPCION' => Medoo\Medoo::raw('FArticulos.IDESC'),
			'UNIDAD' => Medoo\Medoo::raw('FArticulos.IUNIDAD'),
			'FISICO' => Medoo\Medoo::raw('Inventario.fisico'),
			'TEORICO' => Medoo\Medoo::raw('Inventario.atexist'),
			'DIFERENCIA' => Medoo\Medoo::raw('(Inventario.fisico - Inventario.atexist)'),
			'COSTO' => Medoo\Medoo::raw('Inventario.atcostoprom * (Inventario.fisico - Inventario.atexist)'),
			'VENTA' => Medoo\Medoo::raw('Inventario.atventareg * (Inventario.fisico - Inventario.atexist)')
		], [
			'Inventario.tclave' => $tienda,
			'Inventario.fecha' => $fecha  // Personalizar por el front
		], [
			'ORDER' => ['DIFERENCIA' => 'ASC']
		]);

		$tienda = $database_super_soya->get('FTiendas', 'TNOMBRE', ['TCLAVE' => $tienda]);


		$response['tienda'] = $tienda;
		$response['articulos'] = $data;
		print_r(json_encode($response));
	}, $entidad."get_reporte_inventario");


	// ============ GET HISTORIAL COMPRAS A PROVEEDORES ===============
	$router->map("GET", "$entidad/productos/tiendas/historial/compras/", function() {
		global $database, $database_super_soya;
		$fecha_ini = $_REQUEST["fi"];
		$fecha_fin = $_REQUEST["ff"];
		$proveedor = $_REQUEST["p_id"];
		$ARTICULOS = [];
		$PRODUCTOS = [];
		$nombre_proveedor =  $database_super_soya->get("FProveedores", ["PRAZON"], ["PCLAVE"=>$proveedor]);	
		$lista_tiendas = $database_super_soya->query("SELECT TCLAVE, TNOMBRE FROM FTiendas WHERE TDATOSARRENDADOR = 1 ORDER BY TNOMBRE")->fetchAll(PDO::FETCH_ASSOC);
		$articulos_proveedor = $database_super_soya->select("FArticulos", [
			"[>]FProveedores" => ["PCLAVE" => "PCLAVE"]
		], [
			"ICLAVE" => Medoo\Medoo::raw("FArticulos.ICLAVE"),
			"IDESC" => Medoo\Medoo::raw("FArticulos.IDESC")
		], [
			"FProveedores.PCLAVE" => $proveedor
		]);
		foreach ($articulos_proveedor as $articulo) {
			$ARTICULOS = [];
			$data = $database_super_soya->query(
				"SELECT FMovArTi.TCLAVE, FTiendas.TNOMBRE, SUM(FMovArTi.ATMCANT) AS CANT, SUM(FMovArTi.ATMVENTA) AS VT, SUM(FMovArTi.ATMCOSTO) AS COST
				FROM FMovArTi
				INNER JOIN FTiendas
				ON FTiendas.TCLAVE = FMovArTi.TCLAVE
				WHERE ICLAVE = " . $articulo["ICLAVE"] . "
				AND DPMOVIMIENTO = 'EM'
				AND ATMFECHA BETWEEN '" . $fecha_ini . "' AND '" . $fecha_fin . "'
				GROUP BY TCLAVE
				ORDER BY FTiendas.TNOMBRE"

			)->fetchAll(PDO::FETCH_ASSOC);
			
			$ARTICULOS = [ "ICLAVE" => $articulo["ICLAVE"], "IDESC" => $articulo["IDESC"], "ARTICULOS" => $data];
			array_push($PRODUCTOS, $ARTICULOS);
		}
		

		$response["data"]["TIENDAS"] = $lista_tiendas;
		$response["data"]["ARTICULOS"] = $PRODUCTOS;
		print_r(json_encode($response));
	}, $entidad."historial-compras-proveedores");
	// =============== POST AJUSTES MANUALES =========================
	$router->map( "POST", $entidad."/inventario/ajuste/", function() {
		
		global $database_super_soya;
		$response = ["response" => "success", "message" => "Se realizo el ajuste"];

		$json = file_get_contents("php://input");
		$datos = json_decode($json, true);

		$tienda = $datos["Tienda"];
		$articulos = $datos["Articulos"];

		if ($tienda == 0 || $tienda == null) {
			$response = ["response" => "error", "message" => "No seleccionaste la tienda"];
			print_r(json_encode($response));
			die();
		}

		if ($articulos == []) {
			$response = ["response" => "error", "message" => "No hay articulos que actualizar"];
			print_r(json_encode($response));
			die();
		}

		$dpfolio = $database_super_soya->max("FMovArTi", "DPFOLIO", ["DPMOVIMIENTO"=>'AM', "TCLAVE"=>$tienda]);

		try {

			$database_super_soya->beginTransaction();

			foreach ($articulos as $articulo) {

				$iclave = $articulo["ICLAVE"];
				$cant = intval($articulo["CANTIDAD"]);
				$total = $cant + $articulo["PIEZAS"];
				$datos_iclave = $database_super_soya->select(
					"FArticulos",         
					["ICOSTO", "IVENTA"], 
					["ICLAVE" => $articulo["ICLAVE"]]  
				);

				$atmcosto = sprintf("%.3f", floatval($datos_iclave[0]["ICOSTO"]));
				$atmventa = sprintf("%.3f", floatval($datos_iclave[0]["IVENTA"]));

				$atmcosto_cant = $cant * $atmcosto;
				$atmventa_cant = $cant * $atmventa;

				$database_super_soya->insert(
					"FMovArTi",
					[
						"TCLAVE" => $tienda,
						"ICLAVE" => $iclave,
						"PCLAVE" => 0,     
						"DPFOLIO" => intval($dpfolio),    
						"ATMREF" => $iclave,     
						"ATMFECHA" => Medoo\Medoo::raw("CURRENT_DATE()"),
						"ATMDESC" => 'AM',
						"ATMCANT" => $cant,
						"ATMDOC" => null,    
						"UDDATE" => Medoo\Medoo::raw("NOW()"),
						"USERID" => 1,
						"ATMCOSTO" => $atmcosto_cant,
						"ATMVENTA" => $atmventa_cant,
						"DPMOVIMIENTO" => 'AM'
					]
				);

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}

				$database_super_soya->update(
					"FArTi",
					[
						"ATEXIST" => $total,
						"UDDATE" => Medoo\Medoo::raw("NOW()")
					],
					["TCLAVE" => $tienda, "ICLAVE" => $iclave]
				);

				if ($database_super_soya->error()[1] > 0) {
					throw new Exception($database_super_soya->error()[2]);
				}
			}

			$database_super_soya->commit();

		} catch (\Throwable $e) {

			$database_super_soya->rollback();
		
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $e->getMessage()];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));
	}, $entidad."post-ajustes-manuales");

	// ============= GET ARTICULO AJUSTE MANUAL ==================================
	$router->map( "GET", $entidad."/inventario/producto/info", function() {

		global $database_super_soya;
		
		$tclave = $_REQUEST["tclave"];
		$iclave = $_REQUEST["iclave"];
	
		// Obtener información del artículo
		$info_art = $database_super_soya->get('FArticulos', ['IDESC', 'IUNIDAD', 'GCLAVE', 'LCLAVE'], ['ICLAVE' => $iclave]);
	
		// Realizar el JOIN con FArTi_Escritorio para obtener el ATEXIST
		$cant_art = $database_super_soya->get('FArTi_Escritorio', 'ATEXIST', ['ICLAVE' => $iclave, 'TCLAVE' => $tclave]);
	
		// Preparar la respuesta
		$info = [
			"ICLAVE" => $iclave,
			"IDESC" => $info_art['IDESC'],
			"IUNIDAD" => $info_art['IUNIDAD'],
			"DEPTO" => $info_art['GCLAVE']."-".$info_art['LCLAVE'],
			"PIEZAS" => $cant_art,
			"CANTIDAD" => null
		];
	
		// Responder con los datos del artículo
		$response = ["Response" => "success", "Articulo" => $info];
		print_r(json_encode($response));
	}, $entidad."get-articulo-info" );
	

	//==================== INSERT PROMOCIONES ====================
	$router->map('POST', "$entidad/inserta/promociones/", function() {
    global $database_super_soya;

    // Validación de entrada de datos
	$promocion = json_decode(file_get_contents("php://input"));
    if (!$promocion || !isset($promocion->tipoDesc) || !isset($promocion->descripcion) || !isset($promocion->value) || !isset($promocion->valorX) || !isset($promocion->valor2X) || !isset($promocion->valorPorciento)) {
        $response = ["response" => "error", "message" => "Datos de entrada no válidos"];
        http_response_code(400); // Bad request
        echo json_encode($response);
        die();
    }

    // Validación de tipoDesc
    $tipoDesc_validos = [1, 2, 3, 4];
    if (!in_array($promocion->tipoDesc, $tipoDesc_validos)) {
        $response = ["response" => "error", "message" => "El valor de tipoDesc debe ser 1, 2, 3 o 4"];
        http_response_code(400); // Bad request
        echo json_encode($response);
        die();
    }

    // Verificación de existencia previa de la promoción
    $promocion_existente = $database_super_soya->select("pv_promociones", "*", [
        "TIPO_DESC" => $promocion->tipoDesc,
        "DESCRIPCION" => $promocion->descripcion,
        "VALUE" => $promocion->value,
    ]);

    if (!empty($promocion_existente)) {
        $response = ["response" => "error", "message" => "La promoción ya existe"];
        http_response_code(409); // Conflict
        echo json_encode($response);
        die();
    }

    $database_super_soya->insert("pv_promociones", [
        "TIPO_DESC" => $promocion->tipoDesc,
        "DESCRIPCION" => $promocion->descripcion,
        "VALUE" => $promocion->value,
		"CANTIDAD_REQUERIDA" => $promocion->valorX,
        "CANTIDAD_PRODUCTO_PROMOCIONAL" => $promocion->valor2X,
        "DESCUENTO" => $promocion->valorPorciento,
		
    ]);

    if ($database_super_soya->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error en la base de datos: " . $database_super_soya->error()[2]];
        http_response_code(500); // Internal server error
        echo json_encode($response);
        die();
    }

    $response = ["response" => "success", "message" => "Se ha agregado la nueva promoción"];
    echo json_encode($response);
	}, $entidad . "inserta_promociones");

	// ================  GET PRODUCTOS PROMOCIONES ================= 
	$router->map('GET', "$entidad/productospromociones/", function() use ($database_super_soya) {
		$response = $database_super_soya->select("FArticulos", ["ICLAVE", "IDESC", "IUNIDAD"], ["ICLAVEMADRE" => 1]);
		echo json_encode($response);
	}, $entidad . "productospromociones");

	// ================  GET PROMOCIONES POR TIPO UNIENDO 2 TABLAS ================= 
	$router->map('GET', "$entidad/promociones_completas/", function() use ($database_super_soya) {

		$response = [];
	
		if (isset($_REQUEST['tipo'])) {
	
			$tipo = $_REQUEST['tipo'] ?? null;
	
			// Filtrar por tipo si está presente
			$whereTipo = ($tipo) ? ["pv_promociones.TIPO_DESC" => $tipo] : [];
	
			// Obtener las promociones y sus productos asociados
			$promociones = $database_super_soya->select("pv_promociones", [
				"[><]pv_promociones_productos" => ["ID" => "ID_PROMOCION"], // Unir las dos tablas
				"[><]FArticulos" => ["pv_promociones_productos.ICLAVE" => "ICLAVE"],
				"[><]FTiendas" => ["pv_promociones_productos.TCLAVE" => "TCLAVE"]
			], [
				"pv_promociones.ID",
				"pv_promociones.TIPO_DESC",
				"pv_promociones_productos.ID(ID_PROMO)",
				"pv_promociones_productos.DESCRIPCION",
				"pv_promociones_productos.FECHA_INICIO",
				"pv_promociones_productos.FECHA_FIN",
				"pv_promociones_productos.CANTIDAD_PERMITIDA",
				"pv_promociones_productos.DIAS",
				"pv_promociones_productos.ARCHIVADO",
				"FArticulos.IDESC",
				"FTiendas.TRAZON",
				"FTiendas.TNOMBRE",
				"pv_promociones_productos.ID_PROMOCION"
			], $whereTipo);
		} else {
			$estatus = $_REQUEST['estatus'] ?? null;
	
			// Filtrar por tipo si está presente
			$whereEstatus = ($estatus) ? ["pv_promociones.FECHA_FIN" => $estatus] : [];
	
			// Obtener las promociones y sus productos asociados
			$promociones = $database_super_soya->select("pv_promociones", [
				"[><]pv_promociones_productos" => ["ID" => "ID_PROMOCION"], // Unir las dos tablas
				"[><]FArticulos" => ["pv_promociones_productos.ICLAVE" => "ICLAVE"],
				"[><]FTiendas" => ["pv_promociones_productos.TCLAVE" => "TCLAVE"]
			], [
				"pv_promociones.ID",
				"pv_promociones.TIPO_DESC",
				"pv_promociones_productos.ID(ID_PROMO)",
				"pv_promociones_productos.DESCRIPCION",
				"pv_promociones_productos.FECHA_INICIO",
				"pv_promociones_productos.FECHA_FIN",
				"pv_promociones_productos.CANTIDAD_PERMITIDA",
				"pv_promociones_productos.DIAS",
				"pv_promociones_productos.ARCHIVADO",
				"FArticulos.IDESC",
				"FArticulos.ICLAVE",
				"FTiendas.TRAZON",
				"FTiendas.TNOMBRE",
				"pv_promociones_productos.ID_PROMOCION"
			], $whereEstatus);
		}
	
		foreach($promociones as $key => $promo){
	
			$promociones[$key]["NOMBRE_PRODUCTO"] = $promo["ICLAVE"].' - '.$promo["IDESC"];
	
			if(intval($promo['ARCHIVADO']) == 1){
				continue;
			}
	
			foreach($promociones as $key1 => $promo1){
	
				if ($key === $key1) {
					continue;
				}            
	
				if(intval($promo1['ARCHIVADO']) == 1){
					continue;
				}
	
				if (
						$promo["FECHA_INICIO"] == $promo1["FECHA_INICIO"]  
						&& $promo["FECHA_FIN"] == $promo1["FECHA_FIN"] 
						&& $promo["DESCRIPCION"] == $promo1["DESCRIPCION"] 
						&& $promo["ID_PROMOCION"] == $promo1["ID_PROMOCION"]
						&& $promo["ICLAVE"] == $promo1["ICLAVE"]
						&& $promo["PRODUCTO_PROMOCIONAL"] == $promo1["PRODUCTO_PROMOCIONAL"]
						&& $promo["DIAS"] == $promo1["DIAS"]
				){            
	
						if (!$promo1["IDS_PROMOS"]){
							$promociones[$key1]["ARCHIVADO"] = '1';
							$promociones[$key]["TNOMBRE"] = $promociones[$key]["TNOMBRE"].'<br>'.$promociones[$key1]["TNOMBRE"];
							$promociones[$key]["ID_PROMO"] = $promociones[$key]["ID_PROMO"].','.$promociones[$key1]["ID_PROMO"];                                
							$promociones[$key]["IDS_PROMOS"] = $promociones[$key]["ID_PROMO"];
						}
	
				}
	
			}
	
		}
	
		$response["data"] = $promociones;
		$response["last"] = $database_super_soya->last();
	
		echo json_encode($response);
	}, $entidad . "promociones_completas");

// ================  DELETE PROMOCIONES ================= 
// $router->map('PUT', "$entidad/archivar_promocion/[i:id]", function($id) use ($database_super_soya) {
//     if (isset($id)) {

//         try {
//             $result = $database_super_soya->update('pv_promociones_productos', [
//                 'ARCHIVADO' => 1  
//             ], [
//                 'ID' => $id
//             ]);

//             if ($result->rowCount() > 0) {
//                 echo json_encode(['status' => 'success', 'message' => 'Promoción archivada con éxito']);
//             } else {
//                 echo json_encode(['status' => 'error', 'message' => 'No se encontró la promoción o ya está archivada']);
//             }
//         } catch (Exception $e) {
//             echo json_encode(['status' => 'error', 'message' => 'Error al archivar la promoción: ' . $e->getMessage()]);
//         }
//     } else {
//         echo json_encode(['status' => 'error', 'message' => 'ID de promoción no válida']);
//     }
// }, $entidad . "archivar_promocion");

// ================  DELETE PROMOCIONES ================= 
$router->map( 'PUT', "$entidad/archivar_promocion/", function(){
	global $database_super_soya, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$id = $_REQUEST["id"];

	$respuesta = $database_super_soya->action(function($database_super_soya) use (&$codigo_error, &$mensaje_error, &$id, $INSTANCIA, $USUARIO){		

		$update = $database_super_soya->update('pv_promociones_productos',
			[
				"ARCHIVADO" => 1
			],
			[
				'ID' => $id
			]
		);

		$error_info = $database_super_soya->error();

		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

	return true;

	},true);

	if($mensaje_error == ""){
		$response["status"] ="success";
		$response["message"] = "Promoción archivada con éxito";		
	}else{
		$response["status"] ="error";
		$response["message"] = "Error al archivar la promoción. <br> CÓDIGO: $codigo_error <br> MENSAJE: $mensaje_error";
	}
	print_r(json_encode($response));

}, $entidad."_put_archivar_promocion");

// ================  GET INFO PROMO FOR EDITION ================= 
$router->map( 'GET', "$entidad/get_info_promo_edition/", function(){
	global $database_super_soya, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$id = $_REQUEST["id"];
	$tclaves = [];
	$info_promo = [];

	$respuesta = $database_super_soya->action(function($database_super_soya) use (&$codigo_error, &$mensaje_error, &$id, &$tclaves, &$info_promo, $INSTANCIA, $USUARIO){		
		
		$ids= array_map('intval', explode(',', $id));

		$tclaves = $database_super_soya->select('pv_promociones_productos',
			[
				"TCLAVE",
			],
			[
				'ID' => $ids
			]
		);

		$error_info = $database_super_soya->error();

		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$info_promo = $database_super_soya->get('pv_promociones_productos',
			[
				"[><]pv_promociones" => ["ID_PROMOCION" => "ID"]
			],
			[
				'pv_promociones_productos.ICLAVE',
				'pv_promociones_productos.PRODUCTO_PROMOCIONAL',
				'pv_promociones_productos.FECHA_INICIO',
				'pv_promociones_productos.FECHA_FIN',
				'pv_promociones_productos.DESCRIPCION',
				'pv_promociones_productos.CANTIDAD_PERMITIDA',
				'pv_promociones_productos.ID_PROMOCION',
				'pv_promociones_productos.DIAS',
				"pv_promociones.TIPO_DESC"
			],
			[
				'pv_promociones_productos.ID' => $ids[0]
			]
		);

		$error_info = $database_super_soya->error();

		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}


	return true;

	},true);

	if($mensaje_error == ""){
		$response["status"] ="success";
		$response["message"] = "Información obtenida con éxito.";	
		$response["tclaves"] = $tclaves;	
		$response["data"] = $info_promo;
		$response["last"] = $database_super_soya->last();
	}else{
		$response["status"] ="error";
		$response["message"] = "Error al obtener información de la promoción. <br> CÓDIGO: $codigo_error <br> MENSAJE: $mensaje_error";
		$response["last"] = $database_super_soya->last();
	}
	print_r(json_encode($response));

}, $entidad."_get_info_promo_edition");


	// ================  GET PROMOCIONES POR TIPO ================= 

	$router->map('GET', "$entidad/promocionestipo/", function() use ($database_super_soya) {
		if (isset($_REQUEST['tipo'])) {
			// Filtrar por tipo si está presente
			$tipo = $_REQUEST['tipo'];
			
			// Obtener las promociones y sus productos asociados
			$response = $database_super_soya->select("pv_promociones", [
				"ID",                // Selecciona las columnas de pv_promociones
				"TIPO_DESC",
				"DESCRIPCION", 
			], [
				"TIPO_DESC" => $tipo // Filtra por el tipo especificado
			]);
			
		} else {
			// Si no hay tipo, devolver todas las promociones
			$response = $database_super_soya->select("pv_promociones", [
				"ID",                // Selecciona las columnas de pv_promociones
				"TIPO_DESC",
				"DESCRIPCION", 
			]);
		}
	
		// Devuelve la respuesta en formato JSON
		echo json_encode($response);
	}, $entidad . "promocionestipo");

	// ================  GET PROMOCIONES PRODUCTOS ================= 
	$router->map('GET', "$entidad/promocionesfinal/", function() use ($database_super_soya) {
		
		//Devolver todas las promociones
		$response = $database_super_soya->select("pv_promociones_productos", ["ID", "FECHA_FIN", "DIAS", "CANTIDAD_PERMITIDA", "ID_PROMOCION"]);
		echo json_encode($response);
	}, $entidad . "promocionesfinal");

	// ================  POST PROMOCIONES COMPLETAS ================= 
	$router->map('POST', "$entidad/inserta/promocionesfinal/", function() {
		global $database_super_soya;
		// Validación de campos
		$promocion = json_decode(file_get_contents("php://input"));
		if (!$promocion || !isset($promocion->tClave) || !isset($promocion->iClave) || !isset($promocion->fechaInicio) || !isset($promocion->fechaFinal) || !isset($promocion->dias) || !isset($promocion->descripcion) || !isset($promocion->cantidad) || !isset($promocion->selectedPromocion)) {
			$response = ["response" => "error", "message" => "Completas los campos correctamente"];
			http_response_code(400); // Bad request
			echo json_encode($response);
			die();
		}

		$dataToInsert = [];
		foreach ($promocion->tClave as $tClave) {
			foreach ($promocion->iClave as $iClave) {
				$dataToInsert[] = [
					"TCLAVE" => $tClave,
					"ICLAVE" => $iClave,
					"PRODUCTO_PROMOCIONAL" => $promocion->productoProm,
					"FECHA_INICIO" => $promocion->fechaInicio,
					"FECHA_FIN" => $promocion->fechaFinal,
					"DIAS" => $promocion->dias,
					"DESCRIPCION" => $promocion->descripcion,
					"CANTIDAD_PERMITIDA" => $promocion->cantidad,
					"ID_PROMOCION" => $promocion->selectedPromocion,
				];
			}
		}

		if($promocion->ids){

			$ids= array_map('intval', explode(',', $promocion->ids));

			foreach ($ids as $id) {
				$database_super_soya->update("pv_promociones_productos",["ARCHIVADO" => 1],["ID" => $id]);
			}

		}

		
			foreach ($dataToInsert as $data) {
				$database_super_soya->insert("pv_promociones_productos", $data);
				if ($database_super_soya->error()[1] > 0) {
					$response = ["response" => "error", "message" => "Error en la base de datos: " . $database_super_soya->error()[2]];
					http_response_code(500); // Internal server error
					echo json_encode($response);
					die();
				}
			}			


	

		$response = ["response" => "success", "message" => "Promoción guardada correctamente"];
		echo json_encode($response);
	}, $entidad . "inserta_promocionesfinal");

// ================ GET TIENDAS  ACTIVAS ================= 
	$router->map( 'GET', "$entidad/tiendas/activas/", function(){
		global  $database_super_soya;
		$response = [
			"response"=>"success", 
			"message"=>"Datos obtenidos", 
			"data" => $database_super_soya->select("FTiendas", [
				"TCLAVE", "TNOMBRE", "TEMAIL", "TGTE", "TRFC", "TSUB", "TTELS", "TDATOSARRENDADOR"
			],[
				"TDATOSARRENDADOR" => 1 
			]
		)];
		if ( $database_super_soya->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database_super_soya->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad . "get_tiendas_activas");
	
?>