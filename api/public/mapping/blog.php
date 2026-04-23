<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/blog";


// ================ GET ALL ARTICULOS ================= 
	$get_blog_articulos = new GetDBOperation("TBL_BLOG_ARTICULOS");
	$get_blog_articulos->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "RESUMEN", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];
	$get_blog_articulos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/articulos/", function(){
		global $get_blog_articulos;
		$new_data = [];

		// Ajustamos el arreglo para que el índice sea el ID del artículo
		$response = $get_blog_articulos->execute();
		for ($i=0; $i < count($response[data]) ; $i++) { 
			$new_data[$response[data][$i][ID]] = $response[data][$i];
		}
		$response[data] = $new_data;

		print_r(json_encode($response));
	}, $entidad."get_blog_articulos");
// =============GET ALL ARTICULOS PRINCIPALES ============
	$router->map( 'GET', "$entidad/articulos/principales/", function(){
		global $INSTANCIA , $database;
		$articulo = $database->select("TBL_BLOG_ARTICULOS", ["ID"], ["ID_INSTANCIA" => $INSTANCIA,"ORDER" =>["FECHA_PUBLICACION"=> "DESC" ] , "LIMIT" => 3]);
		foreach ($articulo as $key => $value) {
			$articulo[$key] = $value["ID"];
		}
		$response = ["data" => $articulo];
		print_r(json_encode($response));
	}, $entidad."get_blog_articulos_principales");
// ================ GET SINGLE ARTICULO ================= 

	$get_blog_articulo = new GetByDBOperation("TBL_BLOG_ARTICULOS");
	$get_blog_articulo->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "RESUMEN", "IMAGEN", "IMAGEN_M", "IMAGEN_S", "CAPTION_IMAGEN", "ALT_IMAGEN", "LINK_IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];
	if (is_numeric($_REQUEST["articulo"])) { // Si es "int" buscamos por ID
		$get_blog_articulo->where = ["ID" => $_REQUEST["articulo"], "ID_INSTANCIA" => $INSTANCIA,"ACTIVO" => 1];
	}
	else { // Si no es "int" buscamos por permalink
		$get_blog_articulo->where = ["PERMALINK" => $_REQUEST["articulo"], "ID_INSTANCIA" => $INSTANCIA,"ACTIVO" => 1];
	}
	$router->map( 'GET', "$entidad/articulo/", function(){
		global $get_blog_articulo;
		$response = $get_blog_articulo->execute();
			$date_gatuna = new DateTimeImmutable($response["data"]["FECHA_PUBLICACION"]);
			$response["data"]["MES"] = strtoupper(date_format($date_gatuna,"M"));
			$response["data"]["DIA"] = strtoupper(date_format($date_gatuna,"j"));
		print_r(json_encode($response));
	}, $entidad."_get_blog_articulo");


// ================ GET ALL SECCIONES DE UN ARTICULO ================= 
	$get_secciones_de_articulo = new GetDBOperation("TBL_BLOG_ARTICULO_SECCIONES");
	$get_secciones_de_articulo->columns = ["TBL_BLOG_ARTICULO_SECCIONES.ID", "TIPO", "VALUE", "ORDEN"];
	if (is_numeric($_REQUEST["articulo"])) { // Si es "int" buscamos por ID
		$get_secciones_de_articulo->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_ARTICULO" => $_REQUEST["articulo"], "TBL_BLOG_ARTICULO_SECCIONES.ACTIVO"=>1 ],
										 "ORDER" => "ORDEN"];
	}
	else { // Si no es "int" buscamos por permalink
		$get_secciones_de_articulo->join = ["[><]TBL_BLOG_ARTICULOS" => ["ID_ARTICULO" => "ID"]];
		$get_secciones_de_articulo->where = ["AND" => ["TBL_BLOG_ARTICULO_SECCIONES.ACTIVO"=>1,"TBL_BLOG_ARTICULO_SECCIONES.ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $_REQUEST["articulo"] ],
										 "ORDER" => "ORDEN"];
	}
	$router->map( 'GET', "$entidad/articulo/secciones/", function(){
		global $get_secciones_de_articulo;
		$response = $get_secciones_de_articulo->execute();
		print_r(json_encode($response));
		// $get_secciones_de_articulo->print_last_query();
	}, $entidad."get_secciones_de_articulo");


// ================ GET ARTICULOS BY CATEGORIA ================= 

	$get_articulo_by_categoria = new GetDBOperation("TBL_BLOG_ARTICULOS");
	$get_articulo_by_categoria->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "RESUMEN", "IMAGEN", "CAPTION_IMAGEN", "ALT_IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];
	$get_articulo_by_categoria->where = ["AND" => ["CATEGORIA" => $_REQUEST["categoria"],"ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA], "ORDER" => ["FECHA_PUBLICACION" => "DESC"] ];
	$router->map( 'GET', "$entidad/articulos/bycategoria/", function(){
		global $get_articulo_by_categoria;
		$response = $get_articulo_by_categoria->execute();
		print_r(json_encode($response));
	}, $entidad."_get_articulo_by_categoria");


// ================ BÚSQUEDA SIMPLE DE ARTÍCULOS ================= 

	$router->map( 'GET', "$entidad/articulos/search/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$response = array();
		$busqueda = $_REQUEST["b"];
		$estatus="publicado";
			/*  "MATCH" => [
		"columns" => ["content", "title"],
		"keyword" => "foo",
 
		// [optional] Search mode.
		"mode" => "natural"
	]*/
		$results = $database->select("TBL_BLOG_ARTICULOS", 
		["ID","ID_INSTANCIA","CATEGORIA","TITULO_ARTICULO","RESUMEN","AUTOR_ARTICULO","IMAGEN","IMAGEN_M","IMAGEN_S","CAPTION_IMAGEN","ALT_IMAGEN","LINK_IMAGEN","PERMALINK","ETIQUETAS","STATUS","ARCHIVADO","ACTIVO","FECHA_CREACION","FECHA_ACTUALIZACION", "FECHA_PUBLICACION",
		"VALOR" => Medoo\Medoo::raw("MATCH (AUTOR_ARTICULO, TITULO_ARTICULO, RESUMEN, ETIQUETAS) AGAINST ('".$busqueda."')")], 
		Medoo\Medoo::raw( "WHERE (MATCH (AUTOR_ARTICULO, TITULO_ARTICULO, RESUMEN, ETIQUETAS) AGAINST ('".$busqueda."') AND ID_INSTANCIA = ".$INSTANCIA." AND ACTIVO = 1 AND FECHA_PUBLICACION <= '".date("Y-m-d")."' AND STATUS = '".$estatus."') OR (CATEGORIA LIKE '%".$busqueda."%' AND ID_INSTANCIA = ".$INSTANCIA.") AND STATUS = '".$estatus."' AND FECHA_PUBLICACION <= '".date("Y-m-d")."' ORDER BY VALOR DESC, FECHA_PUBLICACION DESC" )
		);	

		//print_r($database->last());

		$response["response"] = "ok";
		$response["last"] = $database->last();
		$response["data"] = $results;
		$response["buscar"] = $busqueda;

		print_r(json_encode($response));

	}, $entidad."_search_articulo");

// ================ GET ALL ARTICULOS ACTIVOS ================= 
	$get_blog_articulos_activos = new GetDBOperation("TBL_BLOG_ARTICULOS");
	$get_blog_articulos_activos->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "RESUMEN", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];
	$get_blog_articulos_activos->where = ["ID_INSTANCIA" => $INSTANCIA,"ACTIVO" => 1,"STATUS" => "publicado", "FECHA_PUBLICACION[<]" => date("Y-m-d H:i:s"),"ORDER" => ["FECHA_PUBLICACION" => "ASC"]];
	$router->map( 'GET', "$entidad/articulos/activos/", function(){
		global $get_blog_articulos_activos;
		$new_data = [];
		// Ajustamos el arreglo para que el índice sea el ID del artículo
		$response = $get_blog_articulos_activos->execute();
		for ($i=0; $i < count($response[data]) ; $i++) { 
			$new_data[$response[data][$i][ID]] = $response[data][$i];
		}
		$response[data] = $new_data;
		print_r(json_encode($response));
	}, $entidad."get_blog_articulos_activos");

// ================ GET ALL CATEGORIAS ================= 
	$get_blog_articulos_categorias = new GetDBOperation("TBL_BLOG_CATEGORIAS");
	$get_blog_articulos_categorias->columns = ["CATEGORIA"];
	$get_blog_articulos_categorias->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/articulos/categorias/", function(){
		global $get_blog_articulos_categorias;
		$response = $get_blog_articulos_categorias->execute();		
		print_r(json_encode($response));
	}, $entidad."get_blog_articulos_activos_categorias");

// ================ GET ALL CATEGORIAS ORDERED ================= 
$router->map( 'GET', "$entidad/articulos/categorias_ordenadas/", function(){
	global $INSTANCIA, $database;
	$response["response"] = "success";
	$categorias = $database->select(
		"TBL_BLOG_CATEGORIAS", 
		["ID", "CATEGORIA"], 
		["ORDER" => ["ORDEN_CATEGORIA" => "ASC"], "ID_INSTANCIA" => $INSTANCIA]
	);
	$response["data"] = $categorias;
	echo json_encode($response);
}, $entidad."get_blog_articulos_activos_categorias_ordenadas");

// ================ GET LAST ARTICULOS ================= 
$router->map( 'GET', "$entidad/articulos_by_date/", function(){
	global $INSTANCIA, $database;
	$response["response"] = "success";
	$nameArticulos = $database->select(
		"TBL_BLOG_ARTICULOS", 
		["ID", "TITULO_ARTICULO", "IMAGEN", "PERMALINK"], 
		["ORDER" => ["FECHA_CREACION" => "DESC"],"LIMIT" => 4 ,"ID_INSTANCIA" => $INSTANCIA]
	);
	$response["data"] = $nameArticulos;
	echo json_encode($response);
}, $entidad."get_blog_articulos_mas_recientes");

// ================ GET NUMBER OF ARTICLES BY CATEGORY ================= 
$router->map('GET', "$entidad/articulos/porcategoria/", function() {
    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
    $data = $database->query("SELECT A.CATEGORIA, COUNT(B.ID) as CANTIDAD_ARTICULOS
      FROM TBL_BLOG_CATEGORIAS A 
      LEFT JOIN TBL_BLOG_ARTICULOS B ON B.CATEGORIA = A.CATEGORIA AND B.ID_INSTANCIA = A.ID_INSTANCIA
      WHERE A.ID_INSTANCIA = :id
      GROUP BY A.CATEGORIA",
    [":id" => $INSTANCIA])->fetchAll(PDO::FETCH_ASSOC);
    $response["data"] = $data;
    print_r(json_encode($response));
}, $entidad."_get_cantidad_articulos_por_categoria");

// ================ OBTENER ARTICULOS CON PAGINACION ================= 

$router->map('GET', "$entidad/articulos/paginacion/", function () {
    global $database, $INSTANCIA;
    $response = array();

    $categoria = $_REQUEST['c'];
    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $limit = [((($pagina_solicitada - 1) * $registros_por_pagina)), $registros_por_pagina];

    $select = ["ID", "CATEGORIA", "TITULO_ARTICULO", "RESUMEN", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];

    $from = "TBL_BLOG_ARTICULOS";

    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "ACTIVO" => 1,
        "STATUS" => "publicado",
        "FECHA_PUBLICACION[<]" => date("Y-m-d H:i:s"),
		"LIMIT" => $limit,
		"ORDER" => ["ID" => "DESC"]
    ];

    if ($categoria) {
        $where["CATEGORIA"] = $categoria;
    }

  	$results = $database->select($from, $select, $where);
	foreach($results as $key => $row){
		$date_gatuna = new DateTimeImmutable($row["FECHA_PUBLICACION"]);
		$results[$key]["MES"] = strtoupper(date_format($date_gatuna,"M"));
		$results[$key]["DIA"] = strtoupper(date_format($date_gatuna,"j"));
	};
	unset($where["LIMIT"]);
	$total = $database->count($from, "*" ,$where);

	$response["response"] = "ok";
	$response["data"] = $results;
	$response["total"] = $total;
	
    print_r(json_encode($response));

}, $entidad . "get_blog_articulos_paginacion");

// ================ OBTENER ARTICULOS CON PAGINACION Y BUSQUEDA ================= 

$router->map('GET', "$entidad/articulos/buscar/", function () {
    global  $database, $TOKEN, $INSTANCIA, $global_repopath;
	$response = array();
	$busqueda = $_REQUEST["b"];

	$and_categoria = "";
	if ($_REQUEST['c']) {
		$and_categoria = "AND CATEGORIA = '" . $_REQUEST['c'] . "'";
	}

	$pagina_solicitada = intval($_REQUEST['p']);
	$registros_por_pagina = 50;

	$offset = (($pagina_solicitada-1)*$registros_por_pagina);
	$limit = ($registros_por_pagina);

	$busqueda = "TITULO_ARTICULO LIKE '%$busqueda%' 
				OR ETIQUETAS LIKE '%$busqueda%'
				OR AUTOR_ARTICULO LIKE '%$busqueda%'";

    $select = ["ID", "CATEGORIA", "TITULO_ARTICULO", "RESUMEN", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];

    $from = "TBL_BLOG_ARTICULOS";

	$where_to_count =  Medoo\Medoo::raw( "WHERE ($busqueda)
			AND ID_INSTANCIA = $INSTANCIA 
			AND ACTIVO = 1 
			$and_categoria" );

	$where_to_select = Medoo\Medoo::raw( "WHERE ($busqueda)
			AND ID_INSTANCIA = $INSTANCIA 
			AND ACTIVO = 1
			$and_categoria 
			ORDER BY ID DESC
			LIMIT $limit OFFSET $offset" );

	/* $response["cat"] = [$from, $select, $where_to_select]; */

	$total = $database->count($from, "*", $where_to_count); 
	$results = $database->select($from, $select, $where_to_select); 
	foreach($results as $key => $row){
		$date_gatuna = new DateTimeImmutable($row["FECHA_PUBLICACION"]);
		$results[$key]["MES"] = strtoupper(date_format($date_gatuna,"M"));
		$results[$key]["DIA"] = strtoupper(date_format($date_gatuna,"j"));
	};
	
	$response["response"] = "ok";
	$response["data"] = $results;
	$response["total"] = $total;
	
    print_r(json_encode($response));

}, $entidad . "get_blog_articulos_paginacion_buscar");

// ================ OBTENER 3 ARTICULOS MAS RECIENTES SIN CONTAR EL ACTUAL ================= 

$router->map('GET', "$entidad/articulos/featured/", function () {
    global $database, $INSTANCIA;
    $response = array();

    $id_articulo = $_REQUEST['id_art'];

    $select = ["ID", "CATEGORIA", "TITULO_ARTICULO", "RESUMEN", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];

    $from = "TBL_BLOG_ARTICULOS";

    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "ACTIVO" => 1,
        "STATUS" => "publicado",
		"ID[!]" => $id_articulo,
		"LIMIT" => 3
    ];

  	$results = $database->select($from, $select, $where);
	foreach($results as $key => $row){
		$date_gatuna = new DateTimeImmutable($row["FECHA_PUBLICACION"]);
		$results[$key]["MES"] = strtoupper(date_format($date_gatuna,"M"));
		$results[$key]["DIA"] = strtoupper(date_format($date_gatuna,"j"));
	};
	$response["response"] = "ok";
	$response["data"] = $results;
	
    print_r(json_encode($response));

}, $entidad . "get_blog_articulos_featured");
?>