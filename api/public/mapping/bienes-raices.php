<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/bienes-raices";

// ================ GET SINGLE PRODUCTO BY PERMALINK OR ID =================

	$get_bienes_propiedad_perma = new GetByDBOperation("TBL_BIENES_RAICES_PROPIEDADES");
	$get_bienes_propiedad_perma->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PRECIO_FLOAT", "PERMALINK", "DESCRIPCION", "CATEGORIA", "CATEGORIA_2", "ACTIVO", "FECHA_CREACION", "PRECIO_2"];
	$get_bienes_propiedad_perma->where = ["ID_INSTANCIA"=>$INSTANCIA, "ACTIVO"=>1];
	if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
		$get_bienes_propiedad_perma->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	}
	else { // Si no es "int" buscamos por permalink
		$get_bienes_propiedad_perma->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	}
	$router->map( 'GET', "$entidad/producto/", function(){
		global $get_bienes_propiedad_perma;
		$response = $get_bienes_propiedad_perma->execute();
		print_r(json_encode($response));
	}, $entidad."_get_bienes_propiedad_perma_");

// ================ GET CATEGORIAS =================

	$get_bienes_categorias = new GetDBOperation("TBL_BIENES_RAICES_CATEGORIAS");
	$get_bienes_categorias->columns = ["ID", "CATEGORIA"];
	$get_bienes_categorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER"=>["CATEGORIA"=>"ASC"]];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_bienes_categorias;
		
		$response = $get_bienes_categorias->execute();
		
		print_r(json_encode($response));
	}, $entidad."_get_bienes_categorias");

// ================ GET ALL FOTOS DE PROPIEDAD =================
	$get_fotos_de_propiedad = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES");
	$get_fotos_de_propiedad->columns = ["ID", "IMAGEN"];
	$get_fotos_de_propiedad->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROPIEDAD" => $_REQUEST["producto"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/producto/fotos/", function(){
		global $get_fotos_de_propiedad;
		$response = $get_fotos_de_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_de_propiedad");

// ================ GET ALL CAR-VAL DE PRODUCTO =================
	$get_car_val_de_propiedad_bienes = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL");
	$get_car_val_de_propiedad_bienes->columns = ["KEY", "VALOR"];
	$get_car_val_de_propiedad_bienes->where = ["TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_INSTANCIA" => $INSTANCIA, "ID_PROPIEDAD" => $_REQUEST["producto"]];
	$get_car_val_de_propiedad_bienes->join = ["[><]TBL_BIENES_RAICES_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$router->map( 'GET', "$entidad/producto/car-val/", function(){
		global $get_car_val_de_propiedad_bienes;

		$response = $get_car_val_de_propiedad_bienes->execute();
		for ($i=0; $i < count($response[data]) ; $i++) { 
			$new_data[$response[data][$i][KEY]] = $response[data][$i];
		}
		$response[data] = $new_data;
		print_r(json_encode($response));
	}, $entidad."_get_car_val_de_propiedad_bienes_");



// ================ GET ALL SIMILAES DE PRODUCTO =================
	$get_similares_de_propiedad = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES");
	$get_similares_de_propiedad->columns = ["ID","PERMALINK"];
	$get_similares_de_propiedad->where = [
		"PRECIO_FLOAT[<>]" => [floatval($_REQUEST["precio"]) * 0.8, floatval($_REQUEST["precio"]) * 1.2],
		"CATEGORIA" => $_REQUEST["categoria"],
		"CATEGORIA_2" => $_REQUEST["categoria_2"],
		"ID[!]" => $_REQUEST["producto"],
		"LIMIT" => 3, 
		"ID_INSTANCIA" => $INSTANCIA,
		"ACTIVO" => "1"];
	$router->map( 'GET', "$entidad/producto/similares/", function(){
		global $get_similares_de_propiedad;
		$response = $get_similares_de_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."get_similares_de_propiedad");

// ================ SEARCH PRODUCTOS =================

$router->map( 'GET', "$entidad/buscar/", function(){
		global $database, $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$categoria = $_REQUEST["c"];
		$categoria_2 = $_REQUEST["c"];
		$precio_menor = $_REQUEST["p1"];
		$precio_mayor = $_REQUEST["p2"];
		$response = [];
		$data = [];

		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];
		$where_categoria = [];
		$where_categoria_2 = [];

		$where_precios_between = [];

		if ($categoria != "") {
			$where_categoria = ["CATEGORIA" => $categoria];
		}

		if ($categoria_2 != "") {
			$where_categoria_2 = ["CATEGORIA_2" => $categoria_2];
		}
		if ($precio_menor != "" && $precio_mayor != "") {
			$where_precios_between = ["PRECIO_FLOAT[<>]" => [$precio_menor, $precio_mayor]];
		}
		$where = array_merge($where, $where_categoria);
		$where = array_merge($where, $where_categoria_2);
		$where = array_merge($where, $where_precios_between);
		if ($busqueda == "") {
			$where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];
			$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", "*", $where);
		}
		else{
			$where_match =
				[
					'OR' => [
						"NOMBRE[~]" => $busqueda,
						"DESCRIPCION[~]" => $busqueda,
						"ETIQUETAS[~]" => $busqueda,
						"CATEGORIA[~]" => $busqueda,
						"CATEGORIA_2[~]" => $busqueda
					]
				];
			$where = array_merge($where, $where_match);
			// $where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];
			$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", "*", $where);
			// print($database->last());
		}
		// print( $database->last());
		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));
	}, $entidad."_buscar_propiedades");

	// ================  GET ALL PRODUCTS FILTERED ONLY ACTIVE BOOKSHOP ================= 
    $router->map( 'GET', "$entidad/productos/libreria/filtrado/", function() {
        global $INSTANCIA, $database;
        $response = ["response"=>"success", "message"=>"Datos obtenidos"];
        $editorial= $_REQUEST["editorial"];

        $where_activo=" AND ACTIVO = 1";
        $where .=$where_activo;

        $where_categoria= " AND CATEGORIA = 'librería'";
        $where .=$where_categoria;

		$where_categoria_2= " AND CATEGORIA_2 = 'librería'";
        $where .=$where_categoria_2;

        //SE DEBE SOLICITAR UN PARAMETRO CON EL VALOR DE LA EDITORIAL PARA OBTENERLA
        if($_REQUEST["editorial"] != "" ){ 
        $where_editorial=' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"'.$editorial.'"%\'';
        $where .=$where_editorial;
        }
    
        $ubicacion="1";

        $where_imagen = " AND NOT (IMAGEN IS NULL OR IMAGEN = '') ";
        $where .= $where_imagen;

        $response["data"] = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.ID, IMAGEN, SKU,NOMBRE,CATEGORIA,CATEGORIA_2,CONTABLE,CARACTERISTICAS, PRECIO,CANTIDAD,ID_PRODUCTO, LIMITE, ACTIVO, BORRADOR FROM TBL_INVENTARIO_PRODUCTOS JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_INVENTARIO_PRODUCTOS.ID=TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA AND ID_UBICACION = $ubicacion $where")->fetchAll();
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

// ===========================Filtrando propiedades ===========================

	$router->map( 'GET', "$entidad/filtrar-propiedades/", function(){
		global $database, $INSTANCIA;
		$busqueda = $_REQUEST["b"];
		$status = $_REQUEST["s"];
		$categoria = $_REQUEST["c"];
		//$categoria_2 = $_REQUEST["c"];
		$habitaciones = $_REQUEST["h"];
		$bathroom = $_REQUEST["w"];
		$precio_menor = $_REQUEST["p1"];
		$precio_mayor = $_REQUEST["p2"];
		$tamanio_menor = $_REQUEST["t1"];
		$tamanio_mayor = $_REQUEST["t2"];
		$tamanio_menor_cons = $_REQUEST["s1"];
		$tamanio_mayor_cons = $_REQUEST["s2"];
		$municipio = $_REQUEST["m"];
		$espacios = str_replace("'","\"",$_REQUEST["e"]);
		$espaciosDecode = json_decode($espacios, true);
		$order_filtrado = $_REQUEST["order"];
		$response = [];
		$data = [];
		$where_match = [];
		$where_match_status = [];
		$where_match_categoria = [];
		//$where_match_categoria_2 = [];
		$where_match_habitaciones = []; 
		$where_match_bathroom = [];
		$where_precios_between = [];
		$where_tamanio_between = [];
		$where_tamanio_cons_between = [];
		//$where_order=[];
		$id_producto=[];
		$flag_car_val = 0;

		
		$caracteristicas = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "VALOR[~]" => $busqueda]);
		$filtro_status = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>1, "VALOR[~]" => $status]);
		$filtro_municipio = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>20, "VALOR[~]" => $municipio]);
		$filtro_espacios = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>15, "VALOR[~]" => ["AND" => $espaciosDecode]]);
		$filtro_habitaciones = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>7, "VALOR[~]" => $habitaciones]);
		$filtro_bathroom = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_CARACTERISTICA" =>5, "VALOR[~]" => $bathroom]);
		$filtro_tamanio = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>2,"VALOR[<>]" =>[$tamanio_menor,$tamanio_mayor]]);
		$filtro_tamanio_min = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>2,"VALOR[>=]" => $tamanio_menor ]);
		$filtro_tamanio_max = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>2,"VALOR[<=]" => $tamanio_mayor ]);
		$filtro_tamanio_cons = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>3,"VALOR[<>]" =>[$tamanio_menor_cons,$tamanio_mayor_cons]]);
		$filtro_tamanio_cons_min = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>3,"VALOR[>=]" => $tamanio_menor_cons ]);
		$filtro_tamanio_cons_max = $database->select("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", "ID_PROPIEDAD", ["ID_INSTANCIA" => $INSTANCIA,"ID_CARACTERISTICA" =>3,"VALOR[<=]" => $tamanio_mayor_cons ]);

		//$join = ['[><]TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL' => ['ID' => 'ID_PROPIEDAD']];
		$where = ["TBL_BIENES_RAICES_PROPIEDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];

		//status: tipo de inmueble
		if($status != "" && $flag_car_val == 0){
			if($filtro_status){
				$id_producto = $filtro_status;
			}else{
				$flag_car_val = 1;
			}
		}

		if($categoria != "" && $flag_car_val == 0){
			$where_match_categoria = ['OR #categoria' => ["CATEGORIA" => $categoria, "CATEGORIA_2" => $categoria]];
			$where = array_merge($where, $where_match_categoria);
		}

		/* if($categoria_2 != ""){
			$where_match_categoria_2 = ["CATEGORIA" => $categoria_2];
			$where = array_merge($where, $where_match_categoria_2);
		} */

		//habitaciones: elegir el numero de habitaciones
		if($habitaciones != "" && $flag_car_val == 0){
			if($id_producto && $filtro_habitaciones){
				$id_producto = array_intersect($id_producto, $filtro_habitaciones);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_habitaciones){
				$id_producto = $filtro_habitaciones;
			}else if(!$filtro_habitaciones){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}

		//filtro baños
		if($bathroom != "" && $flag_car_val == 0){
			if($id_producto && $filtro_bathroom){
				$id_producto = array_intersect($id_producto, $filtro_bathroom);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_bathroom){
				$id_producto = $filtro_bathroom;
			}else if(!$filtro_bathroom){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}

		//filtro de precios
		if ($precio_menor != "" && $precio_mayor != "" && $flag_car_val == 0) {
			$where_precios_between = ["PRECIO_FLOAT[<>]" => [$precio_menor, $precio_mayor]];
			$where = array_merge($where, $where_precios_between);
		}
		if ($precio_menor != "" && $precio_mayor == "" && $flag_car_val == 0) {
			$where_precios_between = ["PRECIO_FLOAT[>=]" => $precio_menor];
			$where = array_merge($where, $where_precios_between);
		}
		if ($precio_menor == "" && $precio_mayor != "" && $flag_car_val == 0) {
			$where_precios_between = ["PRECIO_FLOAT[<=]" => $precio_mayor];
			$where = array_merge($where, $where_precios_between);
		}

		//filtro de tamaño
		if ($tamanio_menor != "" && $tamanio_mayor != "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio){
				$id_producto = array_intersect($id_producto, $filtro_tamanio);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio){
				$id_producto = $filtro_tamanio;
			}else if(!$filtro_tamanio){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}
		if ($tamanio_menor != "" && $tamanio_mayor == "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio_min){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_min);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio_min){
				$id_producto = $filtro_tamanio_min;
			}else if(!$filtro_tamanio_min){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}
		if ($tamanio_menor == "" && $tamanio_mayor != "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio_max){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_max);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio_max){
				$id_producto = $filtro_tamanio_max;
			}else if(!$filtro_tamanio_max){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}

		//filtro de total construido
		if ($tamanio_menor_cons != "" && $tamanio_mayor_cons != "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio_cons){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_cons);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio_cons){
				$id_producto = $filtro_tamanio_cons;
			}else if(!$filtro_tamanio_cons){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}
		if ($tamanio_menor_cons != "" && $tamanio_mayor_cons == "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio_cons_min){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_cons_min);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio_cons_min){
				$id_producto = $filtro_tamanio_cons_min;
			}else if(!$filtro_tamanio_cons_min){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}
		if ($tamanio_menor_cons == "" && $tamanio_mayor_cons != "" && $flag_car_val == 0) {
			if($id_producto && $filtro_tamanio_cons_max){
				$id_producto = array_intersect($id_producto, $filtro_tamanio_cons_max);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_tamanio_cons_max){
				$id_producto = $filtro_tamanio_cons_max;
			}else if(!$filtro_tamanio_cons_max){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}

		//filtro ubicación
		if($municipio != "" && $flag_car_val == 0){
			if($id_producto && $filtro_municipio){
				$id_producto = array_intersect($id_producto, $filtro_municipio);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_municipio){
				$id_producto = $filtro_municipio;
			}else if(!$filtro_municipio){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}

		//filtro espacios
		if($espacios != "" && $flag_car_val == 0){
			if($id_producto && $filtro_espacios){
				$id_producto = array_intersect($id_producto, $filtro_espacios);
				if(!$id_producto){
					$flag_car_val = 1;
				}
			}else if(!$id_producto && $filtro_espacios){
				$id_producto = $filtro_espacios;
			}else if(!$filtro_espacios){
				$flag_car_val = 1;
				$id_producto = [];
			}
		}
		
		if($id_producto){
			$where_match_status = ["TBL_BIENES_RAICES_PROPIEDADES.ID" => $id_producto];
			$where = array_merge($where, $where_match_status);
			//var_dump("entro");
		}

		if($busqueda != "" && $flag_car_val == 0){
			if($caracteristicas){
				$where_match =
				[
					'OR #caracteristica' => [
						"TBL_BIENES_RAICES_PROPIEDADES.NOMBRE[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.DESCRIPCION[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA_2[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.ID" => $caracteristicas,
					],
				];
			}else{
				$where_match =
				[
					'OR #caracteristica' => [
						"TBL_BIENES_RAICES_PROPIEDADES.NOMBRE[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.DESCRIPCION[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA[~]" => $busqueda,
						"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA_2[~]" => $busqueda,
					],
				];
			}
			$where = array_merge($where, $where_match);
		}
		
		if($flag_car_val == 0){
			//ordenamiento
			if(/* $busqueda == "" &&  */$order_filtrado == ""){
				$where = ["AND #final"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]/* ,  "TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_CARACTERISTICA" => 1 */];
				$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", /* $join, */ "*", $where);
			}else if(/* $busqueda == "" &&  */$order_filtrado == 'asc'){
				$where = ["AND #final"=>$where, "ORDER"=>["PRECIO_FLOAT"=>"ASC"]/* ,  "TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_CARACTERISTICA" => 1 */];
				$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", /* $join, */ "*", $where);
			}else if (/* $busqueda == "" &&  */$order_filtrado == 'desc') {
				$where = ["AND #final"=>$where, "ORDER"=>["PRECIO_FLOAT"=>"DESC"]/* ,  "TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_CARACTERISTICA" => 1 */];
				$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", /* $join, */ "*", $where);
			}
			/* else {
				$where_buscar = ["TBL_BIENES_RAICES_PROPIEDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_CARACTERISTICA" => 1];
				$where = array_merge($where, $where_buscar);
				if($caracteristicas){
					$where_match =
					[
						'OR' => [
							"TBL_BIENES_RAICES_PROPIEDADES.NOMBRE[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.DESCRIPCION[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA_2[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.ID" => $caracteristicas,
						],
					];
				}else{
					$where_match =
					[
						'OR' => [
							"TBL_BIENES_RAICES_PROPIEDADES.NOMBRE[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.DESCRIPCION[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA[~]" => $busqueda,
							"TBL_BIENES_RAICES_PROPIEDADES.CATEGORIA_2[~]" => $busqueda,
						],
					];
				}
				$where = array_merge($where, $where_match);
				$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", $join, "*", $where);
			} */
		}else{
			$data = [];
		}
		
		//$response ["last"] = $database->last();
		$response["data"] = $data;
		$response["response"] = "success";
		//$response['last'] = $database->last();
		//$response['last'] = $where;
		
		print_r(json_encode($response));
	}, $entidad."_bienes_filtro_de_propiedades_avanzado");

// ================ GET ALL CARACTERISTICAS =================
	$get_bienes_caracteristicas = new GetDBOperation("TBL_BIENES_RAICES_CARACTERISTICAS");
	$get_bienes_caracteristicas->columns = ["ID", "CARACTERISTICA", "OPCIONES"];
	$get_bienes_caracteristicas->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caracteristicas/", function(){
		global $get_bienes_caracteristicas;
		$response = $get_bienes_caracteristicas->execute();
		print_r(json_encode($response));
	}, $entidad."_get_bienes_caracteristicas");

// ================ GET PROPIEDADES EN PREVENTA =================
	$router->map( 'GET', "$entidad/propiedades/preventa/", function(){
		global $database, $INSTANCIA,$get_bienes_propiedades_preventa;
		$ids =  array();
		$casas_preventa = $database->select("TBL_BIENES_RAICES_PROPIEDADES",["ID"],["ID_INSTANCIA" => $INSTANCIA, "CATEGORIA"=>"Preventa","ORDER"=>["ID"=>"DESC"]]);		
		foreach ($casas_preventa as $key => $casa) {
			array_unshift($ids, $casa["ID"]);
        }	
        $response = $ids;
		print_r(json_encode($response));
	}, $entidad."_get_bienes_propiedades_preventa_");

// ================ SEARCH PROPIEDADES RECIENTES =================
	$router->map( 'GET', "$entidad/buscar/propiedades/recientes/", function(){
		global $database, $INSTANCIA;
		$response = [];
		$data = [];
		
		$data = $database->select("TBL_BIENES_RAICES_PROPIEDADES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1", "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"], "LIMIT" => 8]);

		// print( $database->last());
		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));
	}, $entidad."_buscar_propiedades_recientes");
// ================== GET PROPIEDADES RECIENTES ================
$router->map('GET', "$entidad/propiedades/recientes/", function(){
	global $database, $INSTANCIA;
	$columnas = ["ID_INSTANCIA,","NOMBRE","IMAGEN","PRECIO","PERMALINK","FECHA_ACTUALIZACION", "ACTIVO"];
	$tabla = "TBL_BIENES_RAICES_PROPIEDADES";
	$where = ['ID_INSTANCIA' => $INSTANCIA, "ACTIVO" => "1", "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"], "LIMIT" => 3];
	$data = $database->select($tabla, $columnas, $where);
	$response["data"] = $data;
	print_r(json_encode($response));
	}, $entidad."_get_propiedades_recientes");
?>