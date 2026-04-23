<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/directorio-maiz";

// ================ GET ALL PROYECTOS ================= 
	$get_directorio_maiz_proyectos = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS");
	$get_directorio_maiz_proyectos->columns = ["ID","ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM_TEXTO","INSTAGRAM","WEBSITE","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS","FECHA_CREACION"];
	$router->map( 'GET', "$entidad/proyectos/", function(){
		global $get_directorio_maiz_proyectos;
		$response = $get_directorio_maiz_proyectos->execute();
		print_r(json_encode($response));
	}, $entidad."get_proyectos");

// ================ GET SINGLE PROYECTO ================= 
	$get_directorio_maiz_proyecto = new GetByDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS");
	$get_directorio_maiz_proyecto->columns = ["ID","ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM_TEXTO","INSTAGRAM","WEBSITE","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS"];
	if (is_numeric($_REQUEST["proyecto"])) { // Si es "int" buscamos por ID
		$get_directorio_maiz_proyecto->where = ["ID" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA];
	}
	else { // Si no es "int" buscamos por permalink
		$get_directorio_maiz_proyecto->where = ["PERMALINK" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA];
	}
	$router->map( 'GET', "$entidad/proyecto/", function(){
		global $get_directorio_maiz_proyecto;
		$response = $get_directorio_maiz_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_proyecto");

// ================ GET SINGLE CATEGORIA_N2 ================= 
	$get_directorio_maiz_categoria_n2 = new GetByDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2");
	$get_directorio_maiz_categoria_n2->columns = ["NOMBRE_CATEGORIA_N2"];
	$get_directorio_maiz_categoria_n2->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/categoria_n2/", function(){
		global $get_directorio_maiz_categoria_n2;
		$response = $get_directorio_maiz_categoria_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_get_categoria_n2");

// ================ GET SINGLE UBICACION_N2 ================= 
	$get_directorio_maiz_ubicacion_n2 = new GetByDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2");
	$get_directorio_maiz_ubicacion_n2->columns = ["NOMBRE_UBICACION_N2"];
	$get_directorio_maiz_ubicacion_n2->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/ubicacion_n2/", function(){
		global $get_directorio_maiz_ubicacion_n2;
		$response = $get_directorio_maiz_ubicacion_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_get_ubicacion_n2");

// ================ GET ALL FOTOS DE PROYECTO ================= 
	$get_fotos_proyecto = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS");
	$get_fotos_proyecto->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_fotos_proyecto->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"]], "BORRADO" => 0,
										 "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/proyecto/fotos/", function(){
		global $get_fotos_proyecto;
		$response = $get_fotos_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_proyecto");

// ================ BÚSQUEDA DE PROYECTOS ================= 
	$router->map( 'GET', "$entidad/proyectos/search/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$response = [];
		$busqueda = $_REQUEST["b"];
		$categoria = $_REQUEST["cat"];
		$ubicacion = $_REQUEST["ubi"];

		$db_response = [];
		$requested_fields = [
			'P.ID', 'P.ID_INSTANCIA', 'PC.ID_CATEGORIA_N1', 'PC.ID_CATEGORIA_N2', 'PU.ID_UBICACION_N1',
			'PU.ID_UBICACION_N2', 'P.NOMBRE_PROYECTO', 'P.IMAGEN_PRINCIPAL', 'P.PERMALINK',
			'P.DESCRIPCION_PROYECTO', 'P.PRODUCTOS_SERVICIOS', 'P.DIRECCION_COMPLETA',
			'P.MAPA_GOOGLE', 'P.TELEFONO', 'P.EMAIL', 'P.WEBSITE', 'P.FACEBOOK_TEXTO',
			'P.FACEBOOK', 'P.INSTAGRAM_TEXTO', 'P.INSTAGRAM', 'P.HORARIOS',
			'P.TIPO_MAIZ', 'P.ENTREGAS_DOMICILIO', 'P.ENVIOS', 'P.ACTIVO',
			'P.FECHA_CREACION', 'P.FECHA_ACTUALIZACION', 'P.USUARIO_CREACION',
			'P.USUARIO_ACTUALIZACION', 'PC.ID_PROYECTO', 'P.ACTIVO',
			'NOMBRE_CATEGORIA_N1', 'NOMBRE_UBICACION_N1',
			'NOMBRE_CATEGORIA_N2', 'NOMBRE_UBICACION_N2','PC.ARCHIVADO'
		];
		$join_request = [
			'[><]TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS (PC)' => ['P.ID' => 'ID_PROYECTO'],
			'[><]TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES (PU)' => ['P.ID' => 'ID_PROYECTO'],
			'[><]TBL_CUSTOM_TORTILLA_CATEGORIAS_N1' => ['PC.ID_CATEGORIA_N1' => 'ID'],
			'[>]TBL_CUSTOM_TORTILLA_CATEGORIAS_N2' => ['PC.ID_CATEGORIA_N2' => 'ID'],
			'[><]TBL_CUSTOM_TORTILLA_UBICACION_N1' => ['PU.ID_UBICACION_N1' => 'ID'],
			'[>]TBL_CUSTOM_TORTILLA_UBICACION_N2' => ['PU.ID_UBICACION_N2' => 'ID'],
		];

		if (boolval($busqueda) && boolval($categoria) && boolval($ubicacion)) { // 1 - 1 - 1
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_principal' => [
						"NOMBRE_PROYECTO[~]" => $busqueda,
						"DESCRIPCION_PROYECTO[~]" => $busqueda,
						"PRODUCTOS_SERVICIOS[~]" => $busqueda
					],
					'OR #query_categorias' => [
						'NOMBRE_CATEGORIA_N1' => $categoria, 'NOMBRE_CATEGORIA_N2' => $categoria,
					],
					'OR #query_ubicacion' => [
						'NOMBRE_UBICACION_N1' => $ubicacion, 'NOMBRE_UBICACION_N2' => $ubicacion
					],
					'P.ACTIVO' => 1, 'PC.ARCHIVADO' => 0,
				]
			);
		}
		if (boolval($busqueda) && boolval($categoria) && !boolval($ubicacion)) { // 1 - 1 - 0
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_principal' => [
						"NOMBRE_PROYECTO[~]" => $busqueda,
						"DESCRIPCION_PROYECTO[~]" => $busqueda,
						"PRODUCTOS_SERVICIOS[~]" => $busqueda
					],
					'OR #query_categorias' => [
						'NOMBRE_CATEGORIA_N1' => $categoria, 'NOMBRE_CATEGORIA_N2' => $categoria,
					],
					'P.ACTIVO' => 1, 'PC.ARCHIVADO' => 0,
				]
			);
		}
		if (boolval($busqueda) && !boolval($categoria) && boolval($ubicacion)) { // 1 - 0 - 1
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_principal' => [
						"NOMBRE_PROYECTO[~]" => $busqueda,
						"DESCRIPCION_PROYECTO[~]" => $busqueda,
						"PRODUCTOS_SERVICIOS[~]" => $busqueda
					],
					'OR #query_ubicacion' => [
						'NOMBRE_UBICACION_N1' => $ubicacion, 'NOMBRE_UBICACION_N2' => $ubicacion
					],
					'P.ACTIVO' => 1
				]
			);
		}
		if (boolval($busqueda) & !boolval($categoria) && !boolval($ubicacion)) { // 1 - 0 - 0
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_principal' => [
						"NOMBRE_PROYECTO[~]" => $busqueda,
						"DESCRIPCION_PROYECTO[~]" => $busqueda,
						"PRODUCTOS_SERVICIOS[~]" => $busqueda
					],
					'P.ACTIVO' => 1
				]
			);
		}
		if (!boolval($busqueda) & boolval($categoria) && boolval($ubicacion)) { // 0 - 1 - 1
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_categorias' => [
						'NOMBRE_CATEGORIA_N1' => $categoria, 'NOMBRE_CATEGORIA_N2' => $categoria, 
					],
					'OR #query_ubicacion' => [
						'NOMBRE_UBICACION_N1' => $ubicacion, 'NOMBRE_UBICACION_N2' => $ubicacion
					],
					'P.ACTIVO' => 1, 'PC.ARCHIVADO' => 0,
				]
			);
		}
		if (!boolval($busqueda) & boolval($categoria) && !boolval($ubicacion)) { // 0 - 1 - 0
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_categorias' => [
						'NOMBRE_CATEGORIA_N1' => $categoria, 'NOMBRE_CATEGORIA_N2' => $categoria,
					],
					'P.ACTIVO' => 1, 'PC.ARCHIVADO' => 0,
				]
			);
		}
		if (!boolval($busqueda) & !boolval($categoria) && boolval($ubicacion)) { // 0 - 0 - 1
			$db_response = $database->select(
				'TBL_CUSTOM_TORTILLA_PROYECTOS (P)',
				$join_request,
				$requested_fields,
				[
					'OR #query_ubicaciones' => [
						'NOMBRE_UBICACION_N1' => $ubicacion, 'NOMBRE_UBICACION_N2' => $ubicacion
					],
					'P.ACTIVO' => 1
				]
			);
		}
		if (!boolval($busqueda) & !boolval($categoria) && !boolval($ubicacion)) { // 0 - 0 - 0
			$db_response = [];
		}

		$tempArr = array_unique(array_column($db_response, 'NOMBRE_PROYECTO'));
		$res = array_intersect_key($db_response, $tempArr);
		$res = array_values($res);

		$response["response"] = 'ok';
		$response["data"] = $res;
		$response["busqueda"] = $busqueda;
		$response["ubi"] = $ubicacion;
		$response["cat"] = $categoria;

		print_r(json_encode($response));
	}, $entidad."_search_proyecto");

// ================ GET ALL CATEGORIAS WITH SUBCATEGORIAS ================= 
	$router->map( 'GET', "$entidad/categorias_subcategorias/", function(){

		global $database, $INSTANCIA;

		$response = [];
		$data = [];
		
		$instancia = $INSTANCIA;

		$categorias = $database->select("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ID","NOMBRE_CATEGORIA_N1"],["ACTIVO"=>1,"ORDER"=>"ORDEN"]);
		foreach ($categorias as $key => $value) {
			array_push($data, $value);
			$subcategorias = $database->select("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ID(ID_SUBCATEGORIA)","NOMBRE_CATEGORIA_N2"], ["ID_CATEGORIA_N1"=>$value["ID"],"ACTIVO"=>1,"ORDER"=>"ORDEN"]);
			if ($subcategorias != []) {
				$data[$key]["SUBCATEGORIAS"] = $subcategorias;
			}
		}

		$response["response"] = "success";
		$response["data"] = $data;
		
		print_r(json_encode($response));
	}, $entidad."_categorias_subcategorias");

// ================ GET ALL PAISES WITH ESTADOS ================= 
	$router->map( 'GET', "$entidad/ubicaciones_n1_n2/", function(){

		global $database, $INSTANCIA;

		$response = [];
		$data = [];
		
		$instancia = $INSTANCIA;

		$paises = $database->select("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ID","NOMBRE_UBICACION_N1"],["ACTIVO"=>1,"ORDER"=>"ORDEN"]);
		foreach ($paises as $key => $value) {
			array_push($data, $value);
			$estados = $database->select("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ID(ID_ESTADO)","NOMBRE_UBICACION_N2"], ["ID_UBICACION_N1"=>$value["ID"],"ACTIVO"=>1,"ORDER"=>"ORDEN"]);
			if ($estados != []) {
				$data[$key]["ESTADOS"] = $estados;
			}
		}

		$response["response"] = "success";
		$response["data"] = $data;
		
		print_r(json_encode($response));
	}, $entidad."_ubicaciones_n1_n2");

// ================ GET SINGLE PROYECTO NOMBRE CATEGORIA_N1 Y UBICACION_N1 ================= 
	$get_directorio_maiz_proyecto_cat_ubi = new GetByDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS");
	$get_directorio_maiz_proyecto_cat_ubi->columns = ["TBL_CUSTOM_TORTILLA_PROYECTOS.ID","NOMBRE_CATEGORIA_N1","NOMBRE_CATEGORIA_N2","NOMBRE_UBICACION_N1","NOMBRE_UBICACION_N2", "TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N1", "TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N2", "NOMBRE_PROYECTO"];
	$get_directorio_maiz_proyecto_cat_ubi->join=[
	"[><]TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS" => ["ID" => "ID_PROYECTO"], 
	"[><]TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES" => ["TBL_CUSTOM_TORTILLA_PROYECTOS.ID" => "ID_PROYECTO"],
	"[><]TBL_CUSTOM_TORTILLA_CATEGORIAS_N1" => ["TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_CATEGORIA_N1" => "ID"],
	"[><]TBL_CUSTOM_TORTILLA_CATEGORIAS_N2" => ["TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_CATEGORIA_N2" => "ID"],
	"[><]TBL_CUSTOM_TORTILLA_UBICACION_N1 " => ["TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N1" => "ID"],
	"[><]TBL_CUSTOM_TORTILLA_UBICACION_N2 " => ["TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N2" => "ID"]];
	$get_directorio_maiz_proyecto_cat_ubi->where = ["PERMALINK" => $_REQUEST["proyecto"], "TBL_CUSTOM_TORTILLA_PROYECTOS.ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/proyecto/cat_ubi/", function(){
		global $get_directorio_maiz_proyecto_cat_ubi;
		$response = $get_directorio_maiz_proyecto_cat_ubi->execute();
		print_r(json_encode($response));
	}, $entidad."_get_proyecto_cat_ubi");
// ================ GET ID CATEGORIA_N2 BY NOMBRE  ================= 
	$get_directorio_maiz_categoria_n2_by_nombre = new GetByDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2");
	$get_directorio_maiz_categoria_n2_by_nombre->columns = ["ID"];
	$get_directorio_maiz_categoria_n2_by_nombre->where = ["NOMBRE_CATEGORIA_N2" => $_REQUEST["nombre"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cat_n2_by_nombre/", function(){
		global $get_directorio_maiz_categoria_n2_by_nombre;
		$response = $get_directorio_maiz_categoria_n2_by_nombre->execute();
		print_r(json_encode($response));
	}, $entidad."_get_categoria_n2_by_nombre");
// ================ GET ID UBICACION_N2 BY NOMBRE  ================= 
	$get_directorio_maiz_ubicacion_n2_by_nombre = new GetByDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2");
	$get_directorio_maiz_ubicacion_n2_by_nombre->columns = ["ID"];
	$get_directorio_maiz_ubicacion_n2_by_nombre->where = ["NOMBRE_UBICACION_N2" => $_REQUEST["nombre"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/ubi_n2_by_nombre/", function(){
		global $get_directorio_maiz_ubicacion_n2_by_nombre;
		$response = $get_directorio_maiz_ubicacion_n2_by_nombre->execute();
		print_r(json_encode($response));
	}, $entidad."get_ubicacion_n2_by_nombre");
?>