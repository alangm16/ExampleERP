<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/buzzmexico";

// ================  GET ALL USUARIOS ================= 

	$get_usuarios_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
	$get_usuarios_buzz->columns = "*";
	$get_usuarios_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1];
	$router->map( 'GET', "$entidad/usuarios/", function(){
		global $get_usuarios_buzz, $database, $INSTANCIA;
		//$response = $get_usuarios_buzz->execute();
		//print_r(json_encode($response)); 
		$query = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ARCHIVADO" => 1
		]);		
		$response = [
			"response" => "success",
			"message" => "Datos obtenidos",		
			"data" => $query
		];			
		print_r(json_encode($response));
	}, $entidad."get_usuarios_buzz");

// ================ GET EMPRESAS =================
	$router->map('GET', "$entidad/empresas/", function() {
		global $INSTANCIA, $database;
		$response = ["response" => "success"];

		$response['data'] = $database->select('TBL_CUSTOM_BUZZ_EMPRESAS', ['ID','NOMBRE'],
		['ID_INSTANCIA' => $INSTANCIA,
		]);
		print_r(json_encode($response));
	}, $entidad.'get_empresas');
	
	// ================  GET ALL USUARIOS DE UNA EMPRESA ================= 
		$get_usuarios_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
		$get_usuarios_buzz->columns = "*";
		$get_usuarios_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "EMPRESA_ID" => $_REQUEST['empresa_id']];
		$router->map( 'GET', "$entidad/usuarios/empresa/", function(){
			global $get_usuarios_buzz;
			$response = $get_usuarios_buzz->execute();
			print_r(json_encode($response)); 
		}, $entidad."get_usuarios_empresa_buzz");
	
	// ================  GET ALL USUARIOS ESTADISTICAS EMPRESARIALES ================= 
	$router->map('GET', "$entidad/usuarios/estadisticas/empresariales/", function() {
		global $database, $INSTANCIA;
	
		// Variables para calcular la última semana y el último mes
		$ultimaSemana = time() - (7 * 24 * 60 * 60);
		$ultimoMes = time() - (30 * 24 * 60 * 60);
		$response = [];
	
		// Obtener el total de usuarios archivados y asociados a una empresa
		$response["TOTAL_USUARIOS"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ARCHIVADO" => 1,
			"EMPRESA_ID[!]" => NULL
		]);
	
		// Obtener el número de usuarios nuevos creados en el último mes
		$response["USUARIOS_NUEVOS"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ARCHIVADO" => 1,
			"FECHA_CREACION[>=]" => date('Y-m-d H:i:s', $ultimoMes)
		]);
	
		// Devolver la respuesta en formato JSON
		header('Content-Type: application/json');
		echo json_encode($response);
	}, $entidad."get_usuarios_estadisticas_empresariales");

	// ================ GET USUARIOS POR EMPRESAS =================
	$router->map('GET', "$entidad/usuarios/cantidad_por_empresa/", function() {
		global $database; // asumiendo que $database es tu instancia de Medoo
	
		// Consulta SQL para obtener la cantidad de usuarios por EMPRESA_ID con nombres de empresa
		$sql = "SELECT u.EMPRESA_ID, e.COLOR, e.NOMBRE, COUNT(u.ID) AS cantidad_usuarios 
				FROM TBL_CUSTOM_BUZZ_USUARIOS u
				LEFT JOIN TBL_CUSTOM_BUZZ_EMPRESAS e ON u.EMPRESA_ID = e.ID
				WHERE u.EMPRESA_ID IS NOT NULL 
				GROUP BY u.EMPRESA_ID";
	
		// Ejecutar la consulta
		$response = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	
		// Imprimir resultado como JSON
		echo json_encode($response);
	}, $entidad . "get_cantidad_usuarios_por_empresa");
	
	// ================ GET 5 USUARIOS CON MAS VISITAS GENERAL=================
	$router->map('GET', "$entidad/usuarios/masvisitas/general/", function() use ($database) {
		// Realiza la consulta para obtener los 5 usuarios con más visitas de todas las empresas
		$topUsuarios = $database->query("
			SELECT 
				TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO, 
				TBL_CUSTOM_BUZZ_USUARIOS.NOMBRE, 
				COUNT(TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO) AS visitas,
				TBL_CUSTOM_BUZZ_EMPRESAS.NOMBRE AS nombre_empresa
			FROM TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO
			INNER JOIN TBL_CUSTOM_BUZZ_USUARIOS ON TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO = TBL_CUSTOM_BUZZ_USUARIOS.ID
			INNER JOIN TBL_CUSTOM_BUZZ_EMPRESAS ON TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID = TBL_CUSTOM_BUZZ_EMPRESAS.ID
			GROUP BY TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO
			ORDER BY visitas DESC
			LIMIT 5
		")->fetchAll();
		// Verifica si la consulta devuelve resultados
		if (empty($topUsuarios)) {
			echo json_encode(['error' => 'No se encontraron resultados']);
			return;
		}
		// Imprime la respuesta en formato JSON
		echo json_encode($topUsuarios);
	}, $entidad . "get_usuarios_masvisitas_general_buzz");

	// ================ GET TOP 5 EMPRESAS CON MAS VISITAS =================
	$router->map('GET', "$entidad/usuarios/empresas/masvisitas/", function() use ($database) {
		// Realiza la consulta para obtener las 5 empresas con más visitas a sus usuarios
		$topEmpresas = $database->query("
			SELECT 
				TBL_CUSTOM_BUZZ_EMPRESAS.ID AS empresa_id,
				TBL_CUSTOM_BUZZ_EMPRESAS.NOMBRE AS nombre_empresa,
				COUNT(TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID) AS total_visitas
			FROM TBL_CUSTOM_BUZZ_EMPRESAS
			INNER JOIN TBL_CUSTOM_BUZZ_USUARIOS ON TBL_CUSTOM_BUZZ_EMPRESAS.ID = TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID
			INNER JOIN TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO ON TBL_CUSTOM_BUZZ_USUARIOS.ID = TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO
			GROUP BY TBL_CUSTOM_BUZZ_EMPRESAS.ID, TBL_CUSTOM_BUZZ_EMPRESAS.NOMBRE
			ORDER BY total_visitas DESC
			LIMIT 5
		")->fetchAll();

		// Verifica si la consulta devuelve resultados
		if (empty($topEmpresas)) {
			echo json_encode(['error' => 'No se encontraron resultados']);
			return;
		}

		// Imprime la respuesta en formato JSON
		echo json_encode($topEmpresas);
	}, $entidad . "get_empresas_masvisitas_buzz");


	// ================ GET 5 USUARIOS CON MAS VISITAS POR EMPRESA =================
	$router->map('GET', "$entidad/usuarios/masvisitas/", function() use ($database) {
		// Verifica si se proporciona el parámetro empresa_id
		if (!isset($_GET['empresa_id'])) {
			echo json_encode(['error' => 'No se proporcionó empresa_id']);
			return;
		}
		$empresa_id = $_GET['empresa_id'];
		// Realiza la consulta para obtener los 5 usuarios con más visitas de la empresa_id
		$topUsuarios = $database->query("
			SELECT TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO, TBL_CUSTOM_BUZZ_USUARIOS.NOMBRE, COUNT(TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO) AS visitas
			FROM TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO
			INNER JOIN TBL_CUSTOM_BUZZ_USUARIOS ON TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO = TBL_CUSTOM_BUZZ_USUARIOS.ID
			WHERE TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID = :empresa_id
			GROUP BY TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO
			ORDER BY visitas DESC
			LIMIT 5
		", [
			':empresa_id' => $empresa_id
		])->fetchAll();
		// Verifica si la consulta devuelve resultados
		if (empty($topUsuarios)) {
			echo json_encode(['error' => 'No se encontraron resultados para empresa_id: ' . $empresa_id]);
			return;
		}
		// Imprime la respuesta en formato JSON
		echo json_encode($topUsuarios);
	}, $entidad . "get_usuarios_masvisitas_buzz");

	// ================ GET USUARIOS NUEVOS GENERAL BY DATE RANGE =================
	$router->map('GET', "$entidad/usuarios/nuevosgeneral/rango/", function() use ($database) {
		$start_date = $_REQUEST['start_date'];
		$end_date = $_REQUEST['end_date'];

		// Contar los usuarios nuevos en el rango de fechas
		$total_usuarios_nuevos = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", "ID", [
			"EMPRESA_ID[!]" => null,
			"FECHA_CREACION[>=]" => $start_date,
			"FECHA_CREACION[<=]" => $end_date,
		]);

		// Contar el total de usuarios
		$total_usuarios = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", "ID", [
			"EMPRESA_ID[!]" => null
		]);

		// Preparar la respuesta
		$response = [
			"TOTAL_USUARIOS_NUEVOS" => $total_usuarios_nuevos,
			"TOTAL_USUARIOS" => $total_usuarios
		];

		// Imprimir la respuesta en formato JSON
		print_r(json_encode($response));
	}, $entidad . "get_usuarios_nuevosgeneral_rango_buzz");


	// ================ GET VISITAS POR EMPRESA BY DATE RANGE =================
	$router->map('GET', "$entidad/visitas/empresa/rango/", function() use ($database) {
		// Obtener los parámetros start_date, end_date y empresa_id desde la solicitud
		$empresa_id = $_REQUEST['empresa_id'];
		$start_date = $_REQUEST['start_date'];
		$end_date = $_REQUEST['end_date'];

		// Contar las visitas en el rango de fechas para la empresa especificada
		$total_visitas = $database->count("TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO", [
			"[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]
		], "TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.ID_USUARIO", [
			"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $empresa_id,
			"TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.FECHA_VISITA[>=]" => $start_date,
			"TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO.FECHA_VISITA[<=]" => $end_date
		]);

		// Preparar la respuesta
		$response = [
			"TOTAL_VISITAS" => $total_visitas
		];

		// Imprimir la respuesta en formato JSON
		echo json_encode($response);
	}, $entidad . "get_visitas_empresa_rango_buzz");

	// ================ GET SUMA DE VISITS POR EMPRESA =================
	$router->map('GET', "$entidad/usuarios/visits/suma/", function() use ($database) {
		// Obtener el parámetro empresa_id desde la solicitud
		$empresa_id = $_REQUEST['empresa_id'];

		// Sumar los valores del campo VISITS de los usuarios que pertenezcan a la empresa especificada
		$total_visits = $database->sum("TBL_CUSTOM_BUZZ_USUARIOS", "VISITS", [
			"EMPRESA_ID" => $empresa_id
		]);

		// Preparar la respuesta
		$response = [
			"VISTAS_TOTALES" => $total_visits
		];

		// Imprimir la respuesta en formato JSON
		echo json_encode($response);
	}, $entidad . "get_suma_visits_empresa_buzz");
	

// ================  GET EMPRESA BY ID ================= 
	$get_empresaid_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresaid_buzz->columns = ["NOMBRE"];
	$get_empresaid_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST['empresa_id']];
	$router->map( 'GET', "$entidad/empresaid/", function(){
		global $get_empresaid_buzz;
		$response = $get_empresaid_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_empresaid_buzz");

// ================ GET CLIENTE BY TERM =================
$router->map('GET', "$entidad/usuario/by_term/", function() {
	global $INSTANCIA, $database;
	$response = ["response" => "success"];

	$response['data'] = $database->select('TBL_CUSTOM_BUZZ_USUARIOS', ['ID','NOMBRE', 'EMAIL'],
	['ID_INSTANCIA' => $INSTANCIA,
	"OR" => [ 'EMAIL[~]' => $_REQUEST['term']],
	"LIMIT" => 5 
	]);
	print_r(json_encode($response));
}, $entidad.'get_usuario_by_term');

// ================  GET ESTADISTICA USUARIOS ================= 
	$get_usuario_estadistica_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
	$get_usuario_estadistica_buzz->columns = ["NOMBRE", "VIEWS", "VISITS"];
	$get_usuario_estadistica_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "ID" => $_REQUEST['usuario_id']];
	$router->map( 'GET', "$entidad/usuario/estadistica/", function(){
		global $get_usuario_estadistica_buzz;
		$response = $get_usuario_estadistica_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_usuario_estadistica_buzz");

// ================  GET ESTADISTICA MOSAICOS POR USUARIOS ================= 
	$get_usuario_mosaicos_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_MOSAICOS");
	$get_usuario_mosaicos_buzz->columns = ["ID", "TIPO", "CLICS_MOSAICO"];
	$get_usuario_mosaicos_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST['usuario_id']];
	$router->map( 'GET', "$entidad/usuario/mosaicos/", function(){
		global $get_usuario_mosaicos_buzz;
		$response = $get_usuario_mosaicos_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_usuario_mosaicos_buzz");

// ================  GET SUMA CLICS MOSAICOS POR USUARIO ================= 
	$router->map('GET', "$entidad/usuario/clicsmosaicos/", function() use ($database, $INSTANCIA) {
		$usuario_id = $_REQUEST['usuario_id'];
		$total_clics = $database->sum("TBL_CUSTOM_BUZZ_MOSAICOS", "CLICS_MOSAICO", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_USUARIO" => $usuario_id
		]);
		$response["TOTAL_CLICS"] = $total_clics;
		print_r(json_encode($response));
	}, $entidad . "get_usuario_clicsmosaicos_buzz");

// ================ GET VISITAS BY DATE RANGE =================
	$router->map('GET', "$entidad/usuario/visitasrango/", function() use ($database) {
		$usuario_id = $_REQUEST['usuario_id'];
		$start_date = $_REQUEST['start_date'];
		$end_date = $_REQUEST['end_date'];

		$total_visitas = $database->count("TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO", "ID", [
			"ID_USUARIO" => $usuario_id,
			"FECHA_VISITA[>=]" => $start_date,
			"FECHA_VISITA[<=]" => $end_date,
		]);

		$response["TOTAL_VISITAS"] = $total_visitas;
		print_r(json_encode($response));
	}, $entidad . "get_usuario_visitas_rango_buzz");

// ================ GET USUARIOS NUEVOS BY DATE RANGE =================
$router->map('GET', "$entidad/usuariosnuevosrango/", function() use ($database) {
    $empresa_id = $_REQUEST['empresa_id'];
    $start_date = $_REQUEST['start_date'];
    $end_date = $_REQUEST['end_date'];

    // Contar los usuarios nuevos en el rango de fechas
    $total_usuarios_nuevos = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", "ID", [
        "EMPRESA_ID" => $empresa_id,
        "FECHA_CREACION[>=]" => $start_date,
        "FECHA_CREACION[<=]" => $end_date,
    ]);

    // Contar el total de usuarios
    $total_usuarios = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", "ID", [
        "EMPRESA_ID" => $empresa_id
    ]);

    // Preparar la respuesta
    $response = [
        "TOTAL_USUARIOS_NUEVOS" => $total_usuarios_nuevos,
        "TOTAL_USUARIOS" => $total_usuarios
    ];

    // Imprimir la respuesta en formato JSON
    print_r(json_encode($response));
}, $entidad . "get_usuariosnuevosrango_buzz");


	// ================  GET USUARIOS ESTADISTICAS ================= 

	$router->map( 'GET', "$entidad/usuarios/estadisticas/", function(){
		global $database, $INSTANCIA;

		$ultimaSemana = time() - (7 * 24 * 60 * 60);
		$ultimoMes = time() - (30 * 24 * 60 * 60);
		$response = [];

		$response["TOTAL_USUARIOS"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1]);
		$response["USUARIOS_NUEVOS"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "FECHA_CREACION[>=]" => date('Y-m-d H:i:s', $ultimoMes)]);
		$response["USUARIOS_ACTIVOS"] = count(array_unique(
			$database->select("TBL_WEBSITE_SESIONES_PUBLICAS",
			["[><]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO" => "ID"] ], "ID_USUARIO", 
			["ID_INSTANCIA" => $INSTANCIA, "HEARTBEAT[>=]" => date('Y-m-d H:i:s', $ultimaSemana)])
		));
		//$response["USUARIOS_FREEMIUM"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "TIPO[!]" => "premium"]);
		$response["USUARIOS_PREMIUM"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "TIPO" => "premium"]);
		$response["NO_HAN_ENTRADO_A_PERFIL"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "AVISO_PRIVACIDAD[!]" => 1]);
		$response["VISTAS_TOTALES"] = $database->sum("TBL_CUSTOM_BUZZ_USUARIOS", "VIEWS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1]);

		print_r(json_encode($response)); 
	}, $entidad."get_usuarios_buzz_estadisticas");

	// ================  GET CONFIGURACION ================= 

	$get_custom_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_CONFIGURACION");
	$get_custom_buzz->columns = "*";
	$get_custom_buzz->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/gif/", function(){
		global $get_custom_buzz;
		$response = $get_custom_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_custom_buzz");


// ================ INSERT NUEVO USUARIO ================= 

	$router->map( 'POST', "$entidad/usuario/", function(){
		
		global $global_repopath, $USUARIO, $database, $INSTANCIA, $usuario_buzz, $response;
		$response = ["response"=>"success", "message"=>"Se ha guardado el Usuario", "id"=> 0];

		$json = file_get_contents("php://input"); 
		$usuario_buzz = json_decode($json);

		// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK" => $usuario_buzz->PERMALINK, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK_PROFILE" => $usuario_buzz->PERMALINK_PROFILE, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Usuario", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["EMAIL" => $usuario_buzz->EMAIL,"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Email", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		// if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["AND" => ["OR" => ["PERMALINK" => $usuario_buzz->PERMALINK, "PERMALINK_PROFILE" => $usuario_buzz->PERMALINK_PROFILE, "EMAIL" => $usuario_buzz->EMAIL],"ID_INSTANCIA" => $INSTANCIA,"ARCHIVADO" => 1]])) {
		// 	$response = ["response"=>"error", "message"=>"Ya existe un registro con ese Email o Permalink", "id"=>0];
		// 	print_r(json_encode($response));
		// 	die();
		// }
		

		$database->action(function($database) {
			global $USUARIO, $database, $INSTANCIA, $usuario_buzz, $response;
			$database->insert("TBL_CUSTOM_BUZZ_USUARIOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $usuario_buzz->NOMBRE,
					"PERMALINK" => $usuario_buzz->PERMALINK,
					"PERMALINK_PROFILE" => $usuario_buzz->PERMALINK_PROFILE,
					"EMAIL" => $usuario_buzz->EMAIL,
					"EMAIL_2"=> $usuario_buzz->EMAIL_2,
					"EMPRESA"=> $usuario_buzz->EMPRESA,
					"PUESTO" => $usuario_buzz->PUESTO,
					"HASHTAGS_USUARIO" => $usuario_buzz->HASHTAGS_USUARIO,
					"FOTO" => $usuario_buzz->FOTO,
					"FOTO_PROFILE" => $usuario_buzz->FOTO_PROFILE,
					"LOGO_EMPRESA" => $usuario_buzz->LOGO_EMPRESA,
					"TELEFONO" => $usuario_buzz->TELEFONO,
					"TELEFONO_2" => $usuario_buzz->TELEFONO_2,
					"FECHA_NACIMIENTO" => $usuario_buzz->FECHA_NACIMIENTO,
					"PAGINA_WEB" => $usuario_buzz->PAGINA_WEB,
					"ACTIVO" => $usuario_buzz->ACTIVO,
					"VERIFICADO" => $usuario_buzz->VERIFICADO,
					"FONDO" => $usuario_buzz->FONDO,
					"FONDO_PROFILE" => $usuario_buzz->FONDO_PROFILE,
					"COLOR" => $usuario_buzz->COLOR,
					"CONTACTAME" => $usuario_buzz->CONTACTAME,
					"USUARIO_CREACION" => $USUARIO,
					"TIPO" => $usuario_buzz ->TIPO,
					"BOTON_CUSTOM" => $usuario_buzz ->BOTON_CUSTOM,
					"URL_REDIRECCION" => $usuario_buzz->URL_REDIRECCION,
					"TAMANO_LOGO" => $usuario_buzz->TAMANO_LOGO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario_buzz->HABILITAR_PERFIL_PUBLICO
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				return false;
			}

			$idNuevoUsuario = $database->id();
			$response["id"] = $idNuevoUsuario;

			if(!$database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario_buzz->EMAIL])) {
				$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $usuario_buzz->NOMBRE,
						"USUARIO" => $usuario_buzz->NOMBRE,
						"EMAIL" => $usuario_buzz->EMAIL,
						"TELEFONO" => $usuario_buzz->TELEFONO,
						"ACTIVO" => 1, 
						"USUARIO_CREACION" => $USUARIO
					]
				);
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database->error()[2]];
					return false;
				}
			}
			
		});

		print_r(json_encode($response));
		
	}, $entidad."_insert_usuario");
// ================ INSERT CONFIGURACION================= 

	
	$get_insert_custom_buzz = new InsertDBOperation("TBL_CUSTOM_BUZZ_CONFIGURACION",["GIF"]);
	$get_insert_custom_buzz->add_external_value("USUARIO_CREACION", $USUARIO);
	$get_insert_custom_buzz->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/insert_custom/",function() { 

		global $get_insert_custom_buzz, $database;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 

		

		$response = $get_insert_custom_buzz->execute();
		print_r(json_encode($response));

	}, $entidad."_insert_custom");


	

// ================ UPDATE USUARIO =================
	
	$router->map( 'PUT', "$entidad/usuario/", function() {
		global  $INSTANCIA, $USUARIO, $database, $response, $usuario, $stripe_buzz;
		$response = ["response"=>"success", "message"=>"Se ha actualizado el Usuario", "id"=> 0];

		$json = file_get_contents("php://input"); 
		$usuario = json_decode($json);
		
		// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK" => $usuario->PERMALINK, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Usuario", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["EMAIL" => $usuario->EMAIL,"ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Email", "id"=>0];
			print_r(json_encode($response));
			die();
		}

		$usuario_tipo_anterior = $database->get(
			"TBL_CUSTOM_BUZZ_USUARIOS",
			"TIPO",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $usuario->ID
			]
		);

		if ( $usuario_tipo_anterior != $usuario->TIPO && $usuario->TIPO == "freemium" ) {
			$id_suscripcion_stripe = $database->get(
				"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",
				"ID_SUSCRIPCION_STRIPE",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $usuario->ID,
					"STATUS" => "activa"
				]
			);

			if($id_suscripcion_stripe) {
				$database->update(
					"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",
					[
						"STATUS" => "congelada"
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $usuario->ID,
						"STATUS" => "activa"
					]
				);
				$stripe_buzz->subscriptions->cancel($id_suscripcion_stripe, []);
			}
		}

		$database->action(function($database) {
			global  $INSTANCIA, $USUARIO, $response, $usuario;
			$old_email = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "EMAIL", ["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$usuario->ID]);
			$database->update("TBL_CUSTOM_BUZZ_USUARIOS",
				[
					"NOMBRE" => $usuario->NOMBRE,
					"PERMALINK" => $usuario->PERMALINK,
					"PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE,
					"EMAIL" => $usuario->EMAIL,
					"EMAIL_2" => $usuario->EMAIL_2,
					"EMPRESA" => $usuario->EMPRESA,
					"PUESTO" => $usuario->PUESTO,
					"HASHTAGS_USUARIO" => $usuario->HASHTAGS_USUARIO,
					"FOTO" => $usuario->FOTO,
					"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
					"LOGO_EMPRESA" => $usuario->LOGO_EMPRESA,
					"TELEFONO" => $usuario->TELEFONO,
					"TELEFONO_2" => $usuario->TELEFONO_2,
					"FECHA_NACIMIENTO" => $usuario->FECHA_NACIMIENTO,
					"PAGINA_WEB" => $usuario->PAGINA_WEB,
					"ACTIVO" => $usuario->ACTIVO,
					"VERIFICADO" => $usuario->VERIFICADO,
					"COLOR" => $usuario->COLOR,
					"FONDO" => $usuario->FONDO,
					"FONDO_PROFILE" => $usuario->FONDO_PROFILE,
					"CONTACTAME" => $usuario->CONTACTAME,
					"TIPO" => $usuario->TIPO,
					"BOTON_CUSTOM" => $usuario->BOTON_CUSTOM,
					"PRIMER_PAGO" => $usuario->PRIMER_PAGO,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
					"TAMANO_LOGO" => $usuario->TAMANO_LOGO,
					"PASSWORD_PERFIL" => $usuario->PASSWORD_PERFIL,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO,
					"CUSTOM_SAVE_CONTACT" => $usuario->CUSTOM_SAVE_CONTACT
				],
				[
					"ID_INSTANCIA"=>$INSTANCIA,
					"ID"=>$usuario->ID
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				return false;
			}
			$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"NOMBRE" => $usuario->NOMBRE,
					"USUARIO" => $usuario->PERMALINK_PROFILE,
					"EMAIL" => $usuario->EMAIL,
					"TELEFONO" => $usuario->TELEFONO,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"EMAIL" => $old_email
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				return false;
			}
		});
		print_r(json_encode($response));

	}, $entidad."_update_usuario");



// ================  GET SINGLE USUARIO ================= 

	// Dejó de funcionar este servicio
	// $get_usuario_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
	// $get_usuario_buzz->columns = ["FOTO", "FOTO_PROFILE","NOMBRE","EMAIL","EMAIL_2","FECHA_NACIMIENTO","PAGINA_WEB","PERMALINK","PERMALINK_PROFILE","ACTIVO","VERIFICADO","EMPRESA","PUESTO","TELEFONO","TELEFONO_2", "COLOR", "FONDO", "FONDO_PROFILE", "LOGO_EMPRESA", "ID", "CONTACTAME","TIPO", "BOTON_CUSTOM", "HASHTAGS_USUARIO", "VIEWS", "PERMALINK_REFIERE", "PRIMER_PAGO","URL_REDIRECCION", "TAMANO_LOGO"];
	// $get_usuario_buzz->where = ["TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_BUZZ_USUARIOS.PERMALINK" => $_REQUEST['permalink'], "ARCHIVADO" => 1]; 
	// $router->map( 'GET', "$entidad/usuario/", function(){
	// 	global $get_usuario_buzz;
	// 	$response = $get_usuario_buzz->execute();
	// 	print_r(json_encode($response)); 
	// }, $entidad."get_usuario_buzz");


	$router->map( 'GET', "$entidad/usuario/", function() {
		global $database, $INSTANCIA;

		$permalink = $_REQUEST["permalink"];

		$response = array();

		$select = [
			"FOTO", "FOTO_PROFILE","NOMBRE","EMAIL","EMAIL_2","FECHA_NACIMIENTO",
			"PAGINA_WEB","PERMALINK","PERMALINK_PROFILE","ACTIVO","VERIFICADO",
			"EMPRESA","PUESTO","TELEFONO","TELEFONO_2", "COLOR", "FONDO", "FONDO_PROFILE", 
			"LOGO_EMPRESA", "ID", "CONTACTAME","TIPO", "BOTON_CUSTOM", "HASHTAGS_USUARIO", 
			"VIEWS", "PERMALINK_REFIERE", "PRIMER_PAGO","URL_REDIRECCION", "TAMANO_LOGO","HABILITAR_PERFIL_PUBLICO", "CUSTOM_SAVE_CONTACT"
		];

		$from = "TBL_CUSTOM_BUZZ_USUARIOS";

		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"PERMALINK" => $permalink,
			"ARCHIVADO" => 1
		];

		$results = $database -> select($from, $select, $where);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
		} else {
			$response = ["response" => "success", "data" => $results];
		}

		print_r(json_encode($response));
	}, $entidad."get_usuario_buzz");

// ================  GET SINGLE USUARIO BY ID ================= 

$get_usuario_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
$get_usuario_buzz->columns = ["FOTO", "FOTO_PROFILE","NOMBRE","EMAIL","EMAIL_2","FECHA_NACIMIENTO","PAGINA_WEB","PERMALINK","PERMALINK_PROFILE","ACTIVO","VERIFICADO","EMPRESA","PUESTO","TELEFONO","TELEFONO_2", "COLOR", "FONDO", "FONDO_PROFILE", "LOGO_EMPRESA", "ID", "CONTACTAME","TIPO", "BOTON_CUSTOM", "HASHTAGS_USUARIO", "VIEWS", "PERMALINK_REFIERE", "PRIMER_PAGO","URL_REDIRECCION", "TAMANO_LOGO"];
$get_usuario_buzz->where = ["TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_BUZZ_USUARIOS.ID" => $_REQUEST['id'], "ARCHIVADO" => 1]; 
$router->map( 'GET', "$entidad/usuario_by_id/", function(){
	global $get_usuario_buzz;
	$response = $get_usuario_buzz->execute();
	print_r(json_encode($response)); 
}, $entidad."get_usuario_buzz_by_id");

// ===============GET REDES SOCIALES FROM USER ==============

$get_redes_sociales_from_usuario = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES");
$get_redes_sociales_from_usuario->join = ["[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO"=>"ID"], "[><]TBL_CUSTOM_BUZZ_REDES_SOCIALES" => ["ID_RED_SOCIAL" => "ID"]];
$get_redes_sociales_from_usuario->columns =  ["TBL_CUSTOM_BUZZ_REDES_SOCIALES.NOMBRE(NOMBRE_RED_SOCIAL)","ICONO","LINK","ORDEN", "PERMISO_EDICION",'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES.ID_RED_SOCIAL', 'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES.ID'];
if(is_numeric($_REQUEST ["usuario"])) {
	$get_redes_sociales_from_usuario->where = ["TBL_CUSTOM_BUZZ_USUARIOS.ID" => $_REQUEST["usuario"],"LIMIT" => 4,"TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "ORDER" => "ORDEN"];
}
else {
	$get_redes_sociales_from_usuario->where = ["TBL_CUSTOM_BUZZ_USUARIOS.PERMALINK" => $_REQUEST["usuario"],"LIMIT" => 4,"TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "ORDER" => "ORDEN"];
}
$router->map('GET', "$entidad/redessociales/from/usuario/", function(){
	global $get_redes_sociales_from_usuario;
	$response = $get_redes_sociales_from_usuario -> execute();
	print_r(json_encode($response));
},  $entidad."_get_redes_sociales_from_usuario");

// ================  GET ALL REDES SOCIALES ================= 

	$get_redes_sociales_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_REDES_SOCIALES");
	$get_redes_sociales_buzz->columns = ["ID","NOMBRE","ICONO","DOMINIO"];
	$get_redes_sociales_buzz->where = ["ID_INSTANCIA" => $INSTANCIA];
	
	$router->map( 'GET', "$entidad/redessociales/", function(){
		global $get_redes_sociales_buzz, $INSTANCIA, $database;
		$tipo = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "TIPO", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["usuario"]]);
		if($tipo && $tipo != "premium") {
			$get_redes_sociales_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "PREMIUM" => 0];
		}
		$response = $get_redes_sociales_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_redes_sociales_buzz");

// ================  GET ALL REDES SOCIALES ================= 

$router->map( 'GET', "$entidad/redessocialeslinks/", function(){
	global $database, $INSTANCIA;
	$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO"=> $_REQUEST["id"]];
	
	$datos = $database->select("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", ["ID_RED_SOCIAL", "LINK","ORDEN", "ID"], $where);
	
//	var_dump($datos);

	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$redes=count($datos);

	if ($redes == 0){
	  	$response["validacion"]=false;
	}else{
		$response["data"]=$datos;
		$response["validacion"]=true;
	}
				
	print_r(json_encode($response));

}, $entidad."get_redessocialeslinks");


// ================ UPDATE USUARIO =================
	
    $router->map( 'PUT', "$entidad/updete_link/", function() {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response"=>"success", "message"=>"Se ha Actualizado el Producto"];

	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json);
	
	$database->update("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES",
		[
			"ID_RED_SOCIAL" => $usuario->ID_RED_SOCIAL,
			"LINK" => $usuario->LINK,
				
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ORDEN"=>$_REQUEST['or']
		]

		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
	
	print_r(json_encode($response));

}, $entidad."_update_updete_link");


// ============== INSERT REDES ===========

    $insert_redes = new InsertDBOperation("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES",["ID_USUARIO","ID_RED_SOCIAL","LINK","ORDEN"]);
	$insert_redes->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_redes->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/insert_red/",function() { 

		global $insert_redes, $database;

		$json =	file_get_contents("php://input"); 
		$pago =	json_decode($json); 

		$response = $insert_redes->execute();
		print_r(json_encode($response));

	}, $entidad."insert_red");


// ================ UPDATE CONFIGURACION=================	
	$router->map( 'PUT', "$entidad/custom/", function() {
		global  $INSTANCIA, $USUARIO, $database;
		$response = ["response"=>"success", "message"=>"Se ha Actualizado el Producto", "id"=> 0];

		$json = file_get_contents("php://input"); 
		$usuario = json_decode($json);
		
		
		

		

			$database->update("TBL_CUSTOM_BUZZ_CONFIGURACION",
				[
					
					
					"GIF" => $usuario->GIF,
					"USUARIO_ACTUALIZACION" => $USUARIO
					
				],
				[
					"ID_INSTANCIA"=>$INSTANCIA,
					
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		
		
		print_r(json_encode($response));

	}, $entidad."_update_custom");
	
// ================ INSERT RED USUARIO=================	
	$router->map('POST', "$entidad/redes_usuario/", function() {
		global  $INSTANCIA, $database;

		$json = file_get_contents("php://input"); 
		$red_social = json_decode($json);

		$response = ["response" => "success", "message" => "Se ha agregado la nueva red de usuario"];


		$data = $database->insert('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
			[
				"ID_INSTANCIA" =>$INSTANCIA,
				"ID_USUARIO" => $_REQUEST['usuario_id'],
				"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
				"LINK" => $red_social->LINK,
				"ORDEN" => $red_social->ORDEN,
			]);
		

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}		
		
		print_r(json_encode($response));

	}, $entidad."insert_redes_usuario");

// ================ UPDATE RED USUARIO=================	
	$router->map('PUT', "$entidad/redes_usuario/", function() {
		global  $INSTANCIA, $database;

		$json = file_get_contents("php://input"); 
		$red_social = json_decode($json);

		$response = ["response" => "success", "message" => "Se ha actualizado la red de usuario"];


		$data = $database->update('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
			[
				"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
				"LINK" => $red_social->LINK,
				"ORDEN" => $red_social->ORDEN
			],
			["ID" => $_REQUEST['red_id'], "ID_INSTANCIA" => $INSTANCIA]
		);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$response["data"] = $data->rowCount();
		
		print_r(json_encode($response));

	}, $entidad."update_redes_usuario");

// ========== UPDATE MES GRATIS =============
	$router->map('PUT', "$entidad/usuario/mes_gratis/",function(){
		global $INSTANCIA, $database;
		$response = ["response" => "success", "message" => "Se ha actualizado el mes gratis"];
		$permalinkRefiere = $_REQUEST['permalinkRefiere'];
		$database->update('TBL_CUSTOM_BUZZ_USUARIOS',
		[
			"MESES_GRATIS[+]" => 1,
		],
		["PERMALINK_PROFILE" => $permalinkRefiere, "ID_INSTANCIA" => $INSTANCIA]
	);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
	}, $entidad."update_usuario_mes_gratis");

// ================ UPDATE MOSAICO USUARIO=================	
$router->map('PUT', "$entidad/mosaico/", function() {
	global  $INSTANCIA, $database,$USUARIO;

	$json = file_get_contents("php://input"); 
	$mosaico = json_decode($json);
	$redes = json_encode($mosaico->REDES_SOCIALES, 1);

	$response = ["response" => "success", "message" => "Se ha actualizado el mosaico"];


	$data = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS',
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO" => $mosaico->TIPO,
			"LINK" => $mosaico->LINK,
			"REDES_SOCIALES"=>$redes,
			"ORDEN" => $mosaico->ORDEN,
			"IMAGEN" => $mosaico-> IMAGEN,
			"TELEFONO" => $mosaico->TELEFONO,
			"TITULO" => $mosaico->TITULO,
			"TEXTO" => $mosaico->TEXTO,
			"MENSAJE" => $mosaico->MENSAJE,
			"FECHA_INICIO" => $mosaico->FECHA_INICIO,
			"FECHA_FIN" => $mosaico->FECHA_FIN,
			"USUARIO_ACTUALIZACION" => $USUARIO,
			"MOSTRAR" => $mosaico->MOSTRAR,
			"OCULTO" => $mosaico->OCULTO
		],
		["ID" => $_REQUEST['mosaico_id'], "ID_INSTANCIA" => $INSTANCIA]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$response["data"] = $data->rowCount();
	
	print_r(json_encode($response));

}, $entidad."update_mosaico_usuario");

// ================ DELETE RED USUARIO=================
	$router->map('DELETE', "$entidad/redes_usuario/", function() {
		global  $INSTANCIA, $database;

		$response = ["response" => "success", "message" => "Se ha eliminado la red de usuario"];

		$data= $database->delete('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
			["ID" => $_REQUEST['red_id'], "ID_INSTANCIA" => $INSTANCIA]);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] =$data->errorInfo();
		
		print_r(json_encode($response));

	}, $entidad."delete_redes_usuario");


// ================ DELETE MOSAICO USUARIO=================
$router->map('DELETE', "$entidad/mosaico/", function() {
	global  $INSTANCIA, $database;

	$response = ["response" => "success", "message" => "Se ha eliminado el mosaico"];

	$data= $database->delete('TBL_CUSTOM_BUZZ_MOSAICOS',
		["ID" => $_REQUEST['mosaico_id'], "ID_INSTANCIA" => $INSTANCIA]);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["data"] =$data->errorInfo();
	
	print_r(json_encode($response));

}, $entidad."delete_mosaico_usuario");	
// ================ INSERT MOSAICOS================
$router->map( 'POST', "$entidad/mosaicos/", function(){
	global  $INSTANCIA, $USUARIO, $database;
	$json 	= 	file_get_contents("php://input"); 
	$mosaico 	= 	json_decode($json);
	$redes = json_encode($mosaico->REDES_SOCIALES, 1);
	

	$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];


	$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", 
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO" => $mosaico->TIPO,
			"ID_USUARIO" =>  $_REQUEST['usuario_id'],
			"LINK" => $mosaico->LINK,
			"REDES_SOCIALES"=>$redes,
			"ORDEN" => $mosaico->ORDEN,
			"IMAGEN" => $mosaico-> IMAGEN,
			"TELEFONO" => $mosaico->TELEFONO,
			"TITULO" => $mosaico->TITULO,
			"TEXTO" => $mosaico->TEXTO,
			"MENSAJE" => $mosaico->MENSAJE,
			"FECHA_INICIO" => $mosaico->FECHA_INICIO,
			"FECHA_FIN" => $mosaico->FECHA_FIN,
			"USUARIO_CREACION" => $USUARIO,
			"MOSTRAR" => $mosaico->MOSTRAR,
			"OCULTO" => $mosaico->OCULTO
		]
	);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	
	
	print_r(json_encode($response));

}, $entidad."_insert_mosaico");
	

// ================ GET ALL MOSAICOS================
	$get_mosaico_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_MOSAICOS");
	$get_mosaico_buzz->columns = ["ID","ID_USUARIO","TIPO","LINK","TITULO","IMAGEN","TELEFONO","MENSAJE","TEXTO","REDES_SOCIALES", "FECHA_INICIO", "FECHA_FIN", "MOSTRAR", "OCULTO"];
	$get_mosaico_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST['id'],"ORDER"=>"ORDEN"]; 
	$router->map( 'GET', "$entidad/mosaicos/", function(){
		global $get_mosaico_buzz;
		$response = $get_mosaico_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_mosaico_buzz");

// ================ UPDATE ARCHIVADO ================= 
	$update_archivado_usuarios = new UpdateDBOperation("TBL_CUSTOM_BUZZ_USUARIOS",  ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/archivado/", function(){
		global $update_archivado_usuarios, $database;
		$email = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", ["EMAIL"], ["ID" => json_decode(file_get_contents("php://input"))->ID]);
		$email = $email[0]["EMAIL"];
		$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["EMAIL" => $email.rand(0,10000)], ["EMAIL" => $email]);
		$response = $update_archivado_usuarios->execute();
		print_r(json_encode($response));
	}, $entidad."_update_archivado_usuarios");


// =============== UPLOAD EXCEL USUARIOS  ==================

$router->map( 'POST', "$entidad/upload/bulk/cargar-usuarios-excel/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath . '/bulk_insert/webinars/usuarios/';
	if(isset($_FILES["myFile"]))
	{
		$ret = array();
		
		$response = array();
		
		$error = $_FILES["myFile"]["error"];
	
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
		 	$fileName = date('YmdHis').md5(date("YmdHisu").uniqid()).".".$ext;

			$fileExists = $output_dir."/".$fileName;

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
	 
}, $entidad."_upload_bulk_cargar-usuarios-excel");


// ================ CARGA MASIVA DE USUARIOS DESDE EXCEL ================= 

$router->map( 'POST', "$entidad/bulk/cargar-usuarios-excel/", function(){


	global $global_repopath, $database, $INSTANCIA, $USUARIO, $usuario_buzz, $response;
	$response = ["response"=>"success", "message"=>"Se ha guardado el Usuario", "id"=> 0];
	$json = file_get_contents("php://input"); 
		$usuario_buzz = json_decode($json);
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $lineas_de_error, $usuario, $usuarios_inscritos;
	
	$json = file_get_contents("php://input"); 
	$usuario =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/webinars/usuarios/'.$usuario->FILE;
	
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
	}
	$columnas = $sheet_data[0];

	$i_columnas = [];

	$columnas_requeridas = ["NOMBRE", "PERMALINK_PERFIL_PRIVADO", "PERMALINK_PERFIL_PÚBLICO", "EMAIL", "EMAIL_2", "TELEFONO", "TELEFONO_2", "TIPO_DE_CUENTA", 
	"EMPRESA","PUESTO", "HASHTAGS","FECHA_NACIMIENTO", "PÁGINA_WEB"];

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
	}
	
	$lineas_de_error = [];
	$database->action(function($database) {

		global $INSTANCIA, $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $usuarios_inscritos, $lineas_de_error, $response, $usuario_id, $usuario_id1;

		for ($i=1; $i < count($sheet_data); $i++) {
			if ( is_null($sheet_data[$i][0]) ) {
				break;
			}
			$usuario_id = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"EMAIL"=>trim($sheet_data[$i][$i_columnas["EMAIL"]])]);
			$usuario_id1 = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"PERMALINK"=>trim($sheet_data[$i][$i_columnas["PERMALINK_PERFIL_PRIVADO"]])]);

			if ( ! $usuario_id && ! $usuario_id1 ) {
			$database->insert("TBL_CUSTOM_BUZZ_USUARIOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
					"PERMALINK" => trim($sheet_data[$i][$i_columnas["PERMALINK_PERFIL_PRIVADO"]]),
					"PERMALINK_PROFILE" => trim($sheet_data[$i][$i_columnas["PERMALINK_PERFIL_PÚBLICO"]]),
					"EMAIL" => trim($sheet_data[$i][$i_columnas["EMAIL"]]),
					"EMAIL_2" => trim($sheet_data[$i][$i_columnas["EMAIL_2"]]),
					"EMPRESA" => trim($sheet_data[$i][$i_columnas["EMPRESA"]]),
					"PUESTO" => trim($sheet_data[$i][$i_columnas["PUESTO"]]),
					"HASHTAGS_USUARIO" => trim($sheet_data[$i][$i_columnas["HASHTAGS"]]),
					"TELEFONO" => trim($sheet_data[$i][$i_columnas["TELEFONO"]]),
					"TELEFONO_2" => trim($sheet_data[$i][$i_columnas["TELEFONO_2"]]),
					"TIPO" => trim($sheet_data[$i][$i_columnas["TIPO_DE_CUENTA"]]),
					"FECHA_NACIMIENTO" =>trim($sheet_data[$i][$i_columnas["FECHA_NACIMIENTO"]]),
					"PAGINA_WEB" => trim($sheet_data[$i][$i_columnas["PAGINA_WEB"]]),
				]
			);
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
					"EMAIL" => trim($sheet_data[$i][$i_columnas["EMAIL"]]),
					"TELEFONO" => trim($sheet_data[$i][$i_columnas["TELEFONO"]]),
					"ACTIVO" => 1
				]
			);
					}else{
					$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink o ese email"];
					print_r(json_encode($response));
					die();
					}

			}
			
		if(count($lineas_de_error) > 0) {
			$response = ["response"=>"error", 
						"message"=>$lineas_de_error,
						"count"=>count($lineas_de_error)];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});

	// valida que no existan errores
	if(count($lineas_de_error) == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de usuarios exitosa";
		print_r(json_encode($response));
		unlink($inputFileName);	
	}

}, $entidad."_webinars_bulk_cargar-usuarios-excel");


// ================ GET URLS REDIRECCION ================= 
$router->map( 'GET', "$entidad/urlredireccion/", function(){
	global $database, $INSTANCIA;
	$data = $database->select("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", ["[>]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]],
	 ["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID", "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO", "TBL_CUSTOM_BUZZ_USUARIOS.NOMBRE (USUARIO)","CLAVE","IMPRESA","PERDIDA","ENTREGADA","REGISTRO"], ["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_INSTANCIA" => $INSTANCIA, "ORDER"=>["ID" => "DESC"]]);

	$response = ["response"=>"success", "message"=>"datos recuperados", "data" => $data];
	//$response["last"]=$database->last();
	print_r(json_encode($response));
}, $entidad."_get_urlredireccion");

// ============= GET URLS REDIRECCION STATUS ============== 
$router->map( 'GET', "$entidad/urlredireccionstatus/", function () {
  global $database;
  $where = [ "ID" => $_REQUEST[ "id" ] ];
  $data = $database->select("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", [ " ID ", "IMPRESA", "PERDIDA", "ENTREGADA" ], $where);
  $response = [ "response"=>"success", "message"=>"Datos obtenidos", "data" => $data ];
  print_r(json_encode($response));
}, $entidad."_get_urlredireccion_status");

// ================ POST URLS REDIRECCION ================= 
$router->map( 'POST', "$entidad/urlredireccion/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$ultimo_id = $database->get("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", ["ID","CLAVE"], ["ID_INSTANCIA" => $INSTANCIA, "ORDER"=>["ID" => "DESC"]]);

	//primer registro de la tabla
	if(!$ultimo_id) $ultimo_id = 1;
	//registros posteriores
	else $ultimo_id = $ultimo_id["ID"] + 1;

	for($i = $ultimo_id; $i < $ultimo_id+$_REQUEST["cantidad"]; $i++){
		$clave = hash("crc32b", $i);
		$database->insert("TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"CLAVE" => $clave,
				"USUARIO_CREACION" => $USUARIO
			]
		);
	}

	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$response= ["response" => "success", "message" => $_REQUEST["cantidad"]." URLs generadas"];

	print_r(json_encode($response));
}, $entidad."_post_urlredireccion");



// ================ DUPLICAR USUARIO ================= 
$router->map( 'POST', "$entidad/usuario/duplicar/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$errors = [];

	$correo_orig = $_REQUEST["correo"];
	$json = file_get_contents("php://input"); 
	$usuario_nuevo = json_decode($json);

	//revisa si los datos a insertar ya existen
	if($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario_nuevo->EMAIL])
	|| $database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario_nuevo->EMAIL, "ARCHIVADO" => 1]) ) {
		$errors[] = "Ya existe un usuario con el email proporcionado.";
	}
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $usuario_nuevo->PERMALINK, "ARCHIVADO" => 1]) ) {
		$errors[] = "Ya existe un usuario con el permalink proporcionado.";
	}
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK_PROFILE" => $usuario_nuevo->PERMALINK_PROFILE, "ARCHIVADO" => 1]) ) {
		$errors[] = "Ya existe un usuario con el permalink público proporcionado.";
	}
	if(!empty($errors)){
		$response = ["response"=>"error", "message"=>"No se duplicó el usuario.", "errors" => $errors];
		print_r(json_encode($response));
		die();
	}

	$database->action(function($database) use (&$errors, $usuario_nuevo, $correo_orig) {
		global $INSTANCIA, $USUARIO;

		//obtiene usuario publico original
		$usu_publico_orig = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["APELLIDOS", "TELEFONO"],["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $correo_orig]);
		$usu_publico_insert = [
			"ID_INSTANCIA" => $INSTANCIA,
			"NOMBRE" => $usuario_nuevo->NOMBRE,
			"APELLIDOS" => $usu_publico_orig["APELLIDOS"],
			"USUARIO" => $usuario_nuevo->PERMALINK,
			"EMAIL" => $usuario_nuevo->EMAIL,
			"TELEFONO" => $usu_publico_orig["TELEFONO"],
			"ACTIVO" => $usuario_nuevo->ACTIVO,
			"USUARIO_CREACION" => $USUARIO,
			"USUARIO_ACTUALIZACION" => $USUARIO
		];
		if(!is_null($usuario_nuevo->PASSWORD)){
			$usu_publico_insert["PASSWORD"] = password_hash($usuario_nuevo->PASSWORD, PASSWORD_DEFAULT);
		}
		//inserta nuevo usuario publico con las modificaciones
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $usu_publico_insert);
		if ( $database->error()[1] > 0) {
			$errors[] = "No se pudo duplicar el usuario público.";
			//$errors[] = $database->error()[2];
			return false;
		}

		//obtiene usuario original
		$usu_buzz_orig = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "*",["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $correo_orig]);
		$id_usu_buzz_orig = $usu_buzz_orig["ID"];
		//inserta nuevo usuario con las modificaciones
		$usu_buzz_orig["NOMBRE"] = $usuario_nuevo->NOMBRE;
		$usu_buzz_orig["PERMALINK"] = $usuario_nuevo->PERMALINK;
		$usu_buzz_orig["PERMALINK_PROFILE"] = $usuario_nuevo->PERMALINK_PROFILE;
		$usu_buzz_orig["EMAIL"] = $usuario_nuevo->EMAIL;
		$usu_buzz_orig["ACTIVO"] = $usuario_nuevo->ACTIVO;
		$usu_buzz_orig["USUARIO_CREACION"] = $USUARIO;
		$usu_buzz_orig["USUARIO_ACTUALIZACION"] = $USUARIO;
		unset($usu_buzz_orig["ID"]);
		unset($usu_buzz_orig["CUSTOMER_STRIPE_ID"]);
		unset($usu_buzz_orig["PASSWORD"]);
		unset($usu_buzz_orig["TOKEN_PASSWORD"]);
		unset($usu_buzz_orig["ARCHIVADO"]);
		unset($usu_buzz_orig["AVISO_PRIVACIDAD"]);
		unset($usu_buzz_orig["VIEWS"]);
		unset($usu_buzz_orig["PERMALINK_REFIERE"]);
		unset($usu_buzz_orig["MESES_GRATIS"]);
		unset($usu_buzz_orig["FECHA_CREACION"]);
		unset($usu_buzz_orig["FECHA_ACTUALIZACION"]);
		$database->insert("TBL_CUSTOM_BUZZ_USUARIOS", $usu_buzz_orig);
		if ( $database->error()[1] > 0) {
			$errors[] = "No se pudo duplicar el usuario de buzz.";
			//$errors[] = $database->error()[2];
			return false;
		}
		$id_usu_buzz_nuevo = $database->id();

		//obten mosaicos usuario original
		$mosaicos = $database->select("TBL_CUSTOM_BUZZ_MOSAICOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usu_buzz_orig]);
		//inserta mosaicos con id del nuevo usuario
		foreach($mosaicos as $mosaico){
			$mosaico["ID_USUARIO"] = $id_usu_buzz_nuevo;
			$mosaico["USUARIO_CREACION"] = $USUARIO;
			$mosaico["USUARIO_ACTUALIZACION"] = $USUARIO;
			unset($mosaico["ID"]);
			unset($mosaico["FECHA_CREACION"]);
			unset($mosaico["FECHA_ACTUALIZACION"]);
			$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", $mosaico);
			if ( $database->error()[1] > 0) {
				$errors[] = "No se pudieron duplicar los mosaicos.";
				//$errors[] = $database->error()[2];
				return false;
			}
		}

		//obten redes sociales usuario original
		$redes = $database->select("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usu_buzz_orig]);
		//inserta redes sociales con id del nuevo usuario
		foreach($redes as $red){
			$red["ID_USUARIO"] = $id_usu_buzz_nuevo;
			$red["USUARIO_CREACION"] = $USUARIO;
			$red["USUARIO_ACTUALIZACION"] = $USUARIO;
			unset($red["ID"]);
			unset($red["FECHA_CREACION"]);
			unset($red["FECHA_ACTUALIZACION"]);
			$database->insert("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", $red);
			if ( $database->error()[1] > 0) {
				$errors[] = "No se pudieron duplicar las redes sociales.";
				//$errors[] = $database->error()[2];
				return false;
			}
		}
	});

	if(!empty($errors)){
		$response = ["response"=>"error", "message"=>"No se duplicó el usuario.", "errors" => $errors];
		print_r(json_encode($response));
		die();
	}

	$response = ["response"=>"success", "message"=>"Usuario duplicado."];
	print_r(json_encode($response));
}, $entidad."_post_usuario_duplicar");

// ================ USUARIOS BUZZ EXISTENTES SIN USUARIO PUBLICO ASIGNADO ================= 
$router->map( 'PUT', "$entidad/usuarios/usuario-publico/", function(){
	global $database, $INSTANCIA;
	$errores = [];
	$response = [];

	$usuariosPublicos = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS",
		"EMAIL",
	["ID_INSTANCIA" => $INSTANCIA]
	);
	$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS",
	[	
		"NOMBRE","EMAIL","TELEFONO"
	],
	["ID_INSTANCIA" => $INSTANCIA,"EMAIL[!]" => $usuariosPublicos]
	);
	
	foreach($usuariosBuzz as $usuario) {
			$comprobar = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS",		
			"EMAIL",	
			["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario["EMAIL"]]
			);
			if(!$comprobar){
				$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $usuario["NOMBRE"],
					"APELLIDOS" => "",
					"USUARIO" => "",
					"EMAIL" => $usuario["EMAIL"],
					"TELEFONO" => $usuario["TELEFONO"]
				]
				);
				if ($database->error) {
					$errores[] = $database->errorInfo;				
				}
			}
	}
	$response["data"]["Cantidad de usuarios sin registro publico"] = count(array_values(array_unique(array_column($usuariosBuzz, "EMAIL"))));
	$response["data"]["Usuarios sin registro"] = array_values(array_unique(array_column($usuariosBuzz, "EMAIL")));
	$response["data"]["errores"] = $errores;
	print_r(json_encode($response));
}, $entidad."_usuario_publico"); 

//================= UPDATE ESTADO URL (IMPRESA,PERDIDA,ENTREGADA) ==================
$router->map( 'PUT', "$entidad/update_estado_url/", function() {
		global $database,$INSTANCIA;
		$comprobacion = $database->get("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", "*", ["ID"=>$_REQUEST["id"],"ID_INSTANCIA"=>$INSTANCIA,$_REQUEST["opcion"]=>1]);
		if($comprobacion){
			$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION",[$_REQUEST["opcion"]=>0],["ID"=>$_REQUEST["id"],"ID_INSTANCIA"=>$INSTANCIA]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizó la URL", "error"=>$database->error()[2]];	
			}else{
				$response= ["response" => "success", "message" => "URL actualizada"];
			}			
		}else{
			$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION",[$_REQUEST["opcion"]=>1],["ID"=>$_REQUEST["id"],"ID_INSTANCIA"=>$INSTANCIA]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizó la URL", "error"=>$database->error()[2]];	
			}else{
				$response= ["response" => "success", "message" => "URL actualizada"];
			}
		}
		print_r(json_encode($response));
}, $entidad."_update_estado_url_");
// =============================== UPDATE REGISTRO URLS BUZZ ===============
$router->map( 'PUT', "$entidad/registro_url/", function() {
	global $database,$INSTANCIA;
		$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION",["REGISTRO"=>$_REQUEST["opcion"]],["ID"=>$_REQUEST["id"],"ID_INSTANCIA"=>$INSTANCIA]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualizó la URL", "error"=>$database->error()[2]];	
		}else{
			$response= ["response" => "success", "message" => "URL actualizada"];
		}			
	
	print_r(json_encode($response));
}, $entidad."_update_registro_url_");

// ================ GET ALL EMPRESAS ================= 
	$get_empresas_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresas_buzz->columns = "*";
	$get_empresas_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO[!]" => NULL];
	$router->map( 'GET', "$entidad/empresas/all/", function(){
		global $get_empresas_buzz;
		$response = $get_empresas_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_empresas_all");

// ================ ARCHIVAR EMPRESA ================= 
	$update_archivar_empresa = new UpdateDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS",  ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/archivar_empresa/", function(){
		global $update_archivar_empresa, $database;
		$response = $update_archivar_empresa->execute();
		print_r(json_encode($response));
	}, $entidad."_update_archivar_empresa");

// ================  GET SINGLE EMPRESA =================
	$get_empresa_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresa_buzz->columns = "*";
	$get_empresa_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $_REQUEST['permalink'], "ARCHIVADO" => 1]; 
	$router->map( 'GET', "$entidad/empresa/", function(){
		global $get_empresa_buzz;
		$response = $get_empresa_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_empresa_buzz");

// ================  GET ALL REDES SOCIALES BY EMPRESA ================= 
	$router->map( 'GET', "$entidad/redessocialeslinks_empresa/", function(){
		global $database, $INSTANCIA;

		$response = [
			"response"=>"success",
			"message"=>"Datos obtenidos",
			"data" => []
		];
		
		$datos = $database->select(
			"TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", 
			[
				"ID_RED_SOCIAL",
				"LINK",
				"ORDEN",
				"ID"
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"EMPRESA_ID"=> $_REQUEST["id"]
			]
		);

		if ( $database->error()[1] > 0) {
			$response = [
				"response"=>"error",
				"message"=>$database->error()[2]
			];

			print_r(json_encode($response));
			die();
		}

		$redes = count( $datos );

		if ($redes == 0){
			$response["validacion"] = false;
		}else{
			$response["data"] = $datos;
			$response["validacion"] = true;
		}
					
		print_r(json_encode($response));

	}, $entidad."get_redessocialeslinks_empresa");

// ================ GET ALL MOSAICOS EMPRESA ================
	$get_mosaicos_empresa_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_MOSAICOS");
	$get_mosaicos_empresa_buzz->columns = ["ID", "EMPRESA_ID", "TIPO", "LINK", "TITULO", "IMAGEN", "TELEFONO", "MENSAJE", "TEXTO", "REDES_SOCIALES", "FECHA_INICIO", "FECHA_FIN", "MOSTRAR", "OCULTO"];
	$get_mosaicos_empresa_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $_REQUEST['id'], "ORDER" => "ORDEN"]; 
	$router->map( 'GET', "$entidad/mosaicos_empresa/", function(){
		global $get_mosaicos_empresa_buzz;
		$response = $get_mosaicos_empresa_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_mosaicos_empresa_buzz");

// ================ INSERT NUEVA EMPRESA ================= 
	$router->map( 'POST', "$entidad/empresa/", function(){
		global $USUARIO, $database, $INSTANCIA, $empresa_buzz, $response;
		$response = ["response"=>"success", "message"=>"Se ha guardado la empresa", "id"=> 0];

		$json = file_get_contents("php://input"); 
		$empresa_buzz = json_decode($json);

		// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_EMPRESAS", ["PERMALINK" => $empresa_buzz->PERMALINK, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink", "id"=>0];
			print_r(json_encode($response));
			die();
		}

		$database->action(function($database) {
			global $USUARIO, $database, $INSTANCIA, $empresa_buzz, $response;
			$database->insert("TBL_CUSTOM_BUZZ_EMPRESAS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $empresa_buzz->NOMBRE,
					"PERMALINK" => $empresa_buzz->PERMALINK,
					"HASHTAG" => $empresa_buzz->HASHTAG,
					"TERMINACION_PERMALINK" => $empresa_buzz->TERMINACION_PERMALINK,
					"LOGO_FORMULARIO" => $empresa_buzz->LOGO_FORMULARIO,
					"PREMIUM_ACTIVO" => $empresa_buzz->PREMIUM_ACTIVO,
					"HABILITAR_PERFIL_PUBLICO" => $empresa_buzz->HABILITAR_PERFIL_PUBLICO,
					"HABILITAR_SECCION_SITIO_WEB" => $empresa_buzz->HABILITAR_SECCION_SITIO_WEB,
					"COLOR" => $empresa_buzz->COLOR,
					"COLOR_SECUNDARIO"=> $empresa_buzz->COLOR_SECUNDARIO,
					"COLORES_DEGRADADO" => $empresa_buzz->COLORES_DEGRADADO,
					"FOTO_PRESENTACION" => $empresa_buzz->FOTO_PRESENTACION,
					"PORTADA_PRESENTACION" => $empresa_buzz->PORTADA_PRESENTACION,
					"FOTO_PRESENTACION_ACTIVA" => $empresa_buzz->FOTO_PRESENTACION_ACTIVA,
					"PORTADA_PRESENTACION_ACTIVA" => $empresa_buzz->PORTADA_PRESENTACION_ACTIVA,
					"REDES_ACTIVAS" => $empresa_buzz->REDES_ACTIVAS,
					"BUTTON_CUSTOM_TEXT" => $empresa_buzz->BUTTON_CUSTOM_TEXT,
					"URL_CUSTOM_BUTTON" => $empresa_buzz->URL_CUSTOM_BUTTON,
					"FOTO_PUBLICO" => $empresa_buzz->FOTO_PUBLICO,
					"PORTADA_PUBLICO" => $empresa_buzz->PORTADA_PUBLICO,
					"FOTO_PUBLICO_ACTIVA" => $empresa_buzz->FOTO_PUBLICO_ACTIVA,
					"PORTADA_PUBLICO_ACTIVA" => $empresa_buzz->PORTADA_PUBLICO_ACTIVA,
					"PERFILES_VERIFICADOS" => $empresa_buzz->PERFILES_VERIFICADOS,
					"USUARIO_CREACION" => $USUARIO,
          			"TAMANO_LOGO" => $empresa_buzz->TAMANO_LOGO,
					"LOGO_EMPRESA_PERFIL" => $empresa_buzz->LOGO_EMPRESA_PERFIL,
					"TAMANO_LOGO_EMPRESA" => $empresa_buzz->TAMANO_LOGO_EMPRESA,
				]
			);
			$response["id"] = $database->id();
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				return false;
			}
		});

		print_r(json_encode($response));
		
	}, $entidad."_insert_empresa");

// ================ INSERT MOSAICOS EMPRESA ================
	$router->map( 'POST', "$entidad/mosaicos_empresa/", function(){
		global  $INSTANCIA, $USUARIO, $database;
		$json 	= 	file_get_contents("php://input"); 
		$mosaico 	= 	json_decode($json);
		$redes = json_encode($mosaico->REDES_SOCIALES, 1);
		

		$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];


		$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"TIPO" => $mosaico->TIPO,
				"EMPRESA_ID" => $_REQUEST['empresa_id'],
				"LINK" => $mosaico->LINK,
				"REDES_SOCIALES"=>$redes,
				"ORDEN" => $mosaico->ORDEN,
				"IMAGEN" => $mosaico-> IMAGEN,
				"TELEFONO" => $mosaico->TELEFONO,
				"TITULO" => $mosaico->TITULO,
				"TEXTO" => $mosaico->TEXTO,
				"MENSAJE" => $mosaico->MENSAJE,
				"FECHA_INICIO" => $mosaico->FECHA_INICIO,
				"FECHA_FIN" => $mosaico->FECHA_FIN,
				"USUARIO_CREACION" => $USUARIO,
				"MOSTRAR" => $mosaico->MOSTRAR,
				"OCULTO" => $mosaico->OCULTO
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		
		
		print_r(json_encode($response));

	}, $entidad."_insert_mosaico_empresa");

// ================ INSERT RED EMPRESA =================	
	$router->map('POST', "$entidad/redes_empresa/", function() {
		global  $INSTANCIA, $database;

		$json = file_get_contents("php://input"); 
		$red_social = json_decode($json);

		$response = ["response" => "success", "message" => "Se ha agregado la nueva red"];

		$data = $database->insert(
			'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
			[
				"ID_INSTANCIA" =>$INSTANCIA,
				"EMPRESA_ID" => $_REQUEST['empresa_id'],
				"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
				"LINK" => $red_social->LINK,
				"ORDEN" => $red_social->ORDEN,
			]
		);
		
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $_REQUEST['empresa_id']]);

		foreach ($usuariosBuzz as $key => $usuarioBuzz) {
			$data = $database->insert(
				'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
				[
					"ID_INSTANCIA" =>$INSTANCIA,
					"ID_USUARIO" => $usuariosBuzz[$key]["ID"],
					"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
					"LINK" => $red_social->LINK,
					"ORDEN" => $red_social->ORDEN,
				]
			);

			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		
		print_r(json_encode($response));
	}, $entidad."insert_redes_empresa");

// ================ UPDATE EMPRESA =================
	
	$router->map( 'PUT', "$entidad/empresa/", function() {
		global  $INSTANCIA, $USUARIO, $database, $response, $empresa;
		$response = ["response"=>"success", "message"=>"Se ha actualizado la empresa", "id"=> 0];
		
		$json = file_get_contents("php://input"); 
		$empresa = json_decode($json);

		$get_empresa = new GetDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
		$get_empresa->columns = "*";
		$get_empresa->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $empresa->ID];
		
		// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_EMPRESAS", ["PERMALINK" => $empresa->PERMALINK, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $empresa->ID, "ARCHIVADO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		$response_empresa = $get_empresa->execute();
		$original_empresa = $response_empresa['data'][0];
		$database->action(function($database) {
			global  $INSTANCIA, $USUARIO, $database, $response, $empresa;

			if ($empresa->HABILITAR_SECCION_SITIO_WEB == 0) {
				$empresa->HABILITAR_PERFIL_PUBLICO = 0;
			}
			$database->update("TBL_CUSTOM_BUZZ_EMPRESAS",
				[
					"NOMBRE" => $empresa->NOMBRE,
					"PERMALINK" => $empresa->PERMALINK,
					"HASHTAG" => $empresa->HASHTAG,
					"TERMINACION_PERMALINK" => $empresa->TERMINACION_PERMALINK,
					"LOGO_FORMULARIO" => $empresa->LOGO_FORMULARIO,
					"PREMIUM_ACTIVO" => $empresa->PREMIUM_ACTIVO,
					"HABILITAR_PERFIL_PUBLICO" => $empresa->HABILITAR_PERFIL_PUBLICO,
					"HABILITAR_SECCION_SITIO_WEB" => $empresa->HABILITAR_SECCION_SITIO_WEB,
					"COLOR" => $empresa->COLOR,
					"COLOR_SECUNDARIO"=> $empresa->COLOR_SECUNDARIO,
					"COLORES_DEGRADADO" => $empresa->COLORES_DEGRADADO,
					"FOTO_PRESENTACION" => $empresa->FOTO_PRESENTACION,
					"PORTADA_PRESENTACION" => $empresa->PORTADA_PRESENTACION,
					"FOTO_PRESENTACION_ACTIVA" => $empresa->FOTO_PRESENTACION_ACTIVA,
					"PORTADA_PRESENTACION_ACTIVA" => $empresa->PORTADA_PRESENTACION_ACTIVA,
					"REDES_ACTIVAS" => $empresa->REDES_ACTIVAS,
					"BUTTON_CUSTOM_TEXT" => $empresa->BUTTON_CUSTOM_TEXT,
					"URL_CUSTOM_BUTTON" => $empresa->URL_CUSTOM_BUTTON,
					"FOTO_PUBLICO" => $empresa->FOTO_PUBLICO,
					"PORTADA_PUBLICO" => $empresa->PORTADA_PUBLICO,
					"FOTO_PUBLICO_ACTIVA" => $empresa->FOTO_PUBLICO_ACTIVA,
					"PORTADA_PUBLICO_ACTIVA" => $empresa->PORTADA_PUBLICO_ACTIVA,
					"PERFILES_VERIFICADOS" => $empresa->PERFILES_VERIFICADOS,
					"USUARIO_ACTUALIZACION" => $USUARIO,
          			"TAMANO_LOGO" => $empresa->TAMANO_LOGO,
          			"LOGO_EMPRESA_PERFIL" => $empresa->LOGO_EMPRESA_PERFIL,
					"TAMANO_LOGO_EMPRESA" => $empresa->TAMANO_LOGO_EMPRESA,
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $empresa->ID
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				return false;
			}
		});

		$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $empresa->ID]);
		foreach ($usuariosBuzz as $key => $usuarioBuzz) {
			$database->update("TBL_CUSTOM_BUZZ_USUARIOS",
				[
					"TIPO" => $empresa->PREMIUM_ACTIVO == 1 ? "premium" : "freemium",
					"PERMALINK" => str_replace(" ", "-", $usuariosBuzz[$key]["NOMBRE"]) . "-" . $empresa->TERMINACION_PERMALINK,
					"PERMALINK_PROFILE" => str_replace(" ", "-", $usuariosBuzz[$key]["NOMBRE"]) . "-" . $empresa->TERMINACION_PERMALINK,
					// Nombre de la empresa, si no se cambio se usa el de usuario
					"EMPRESA" => ($empresa->NOMBRE == $original_empresa['NOMBRE'] ? $usuarioBuzz['EMPRESA'] : $empresa->NOMBRE),
					// Hashtag de la empresa, si no se cambio se usa el de usuario
					"HASHTAGS_USUARIO" => ($empresa->HASHTAG == $original_empresa['HASHTAG'] ? $usuarioBuzz['HASHTAGS_USUARIO'] : $empresa->HASHTAG),
					// Foto de la empresa, si no se cambio se usa el de usuario
					"FOTO" => ($empresa->FOTO_PRESENTACION == $original_empresa['FOTO_PRESENTACION'] ? $usuarioBuzz['FOTO'] : $empresa->FOTO_PRESENTACION),
					// Logo de la empresa, si no se cambio se usa el de usuario
					"LOGO_EMPRESA" => ($empresa->LOGO_EMPRESA_PERFIL == $original_empresa['LOGO_EMPRESA_PERFIL'] ? $usuarioBuzz['LOGO_EMPRESA'] : $empresa->LOGO_EMPRESA_PERFIL),
					// Tamaño del logo de la empresa, si no se cambio se usa el de usuario
					"TAMANO_LOGO" => ($empresa->TAMANO_LOGO_EMPRESA == $original_empresa['TAMANO_LOGO_EMPRESA'] ? $usuarioBuzz['TAMANO_LOGO'] : $empresa->TAMANO_LOGO_EMPRESA),
					// Color de la empresa, si no se cambio se usa el de usuario
					"COLOR" => ($empresa->COLOR == $original_empresa['COLOR'] ? $usuarioBuzz['COLOR'] : $empresa->COLOR),
					// Fondo de la empresa, si no se cambio se usa el de usuario
					"FONDO" => ($empresa->PORTADA_PRESENTACION == $original_empresa['PORTADA_PRESENTACION'] ? $usuarioBuzz['FONDO_PROFILE'] : $empresa->PORTADA_PRESENTACION),
					// Boton custom de la empresa, si no se cambio se usa el de usuario
					"BOTON_CUSTOM" => ('{"texto":"' . $empresa->BUTTON_CUSTOM_TEXT . '","link":"' . $empresa->URL_CUSTOM_BUTTON . '"}' == '{"texto":"' . $original_empresa['BUTTON_CUSTOM_TEXT'] . '","link":"' . $original_empresa['URL_CUSTOM_BUTTON'] . '"}' ? $usuarioBuzz['BOTON_CUSTOM'] : '{"texto":"' . $empresa->BUTTON_CUSTOM_TEXT . '","link":"' . $empresa->URL_CUSTOM_BUTTON . '"}'),
					"FOTO_PRESENTACION_ACTIVA" => $empresa->FOTO_PRESENTACION_ACTIVA,
					"PORTADA_PRESENTACION_ACTIVA" => $empresa->PORTADA_PRESENTACION_ACTIVA,
					"REDES_ACTIVAS" => $empresa->REDES_ACTIVAS,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"HABILITAR_PERFIL_PUBLICO" => $empresa->HABILITAR_PERFIL_PUBLICO,
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"EMPRESA_ID" => $empresa->ID,
					"ID" => $usuariosBuzz[$key]["ID"]
				]
			);

			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		print_r(json_encode($response));

	}, $entidad."_update_empresa");

// ================= LIMPIAR REDES DE USUARIOS DE UNA EMPRESA ==================	
	$router->map('DELETE', "$entidad/clean/redes_usuario/empresa/", function() {
		global  $INSTANCIA, $database;

		$response = ["response" => "success", "message" => "Se han limpiado las redes de los usuarios de la empresa"];

		$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $_REQUEST['empresa_id']]);

		foreach ($usuariosBuzz as $key => $usuarioBuzz) {
			$data = $database->delete(
				'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
				[
					"ID_USUARIO" => $usuariosBuzz[$key]["ID"], 
					"ID_INSTANCIA" => $INSTANCIA
				]
			);

			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		print_r(json_encode($response));
	}, $entidad."clean_redes_usuario_empresa");

// ================ UPDATE RED USUARIO=================	
	$router->map('PUT', "$entidad/redes_empresa/", function() {
		global  $INSTANCIA, $database;

		$json = file_get_contents("php://input"); 
		$red_social = json_decode($json);

		$response = ["response" => "success", "message" => "Se ha actualizado la red de usuario"];

		$data = $database->update('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
			[
				"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
				"LINK" => $red_social->LINK,
				"ORDEN" => $red_social->ORDEN
			],
			["ID" => $_REQUEST['red_id'], "ID_INSTANCIA" => $INSTANCIA]
		);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $_REQUEST['empresa_id']]);

		foreach ($usuariosBuzz as $key => $usuarioBuzz) {
			$data = $database->insert(
				'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $usuariosBuzz[$key]["ID"],
					"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
					"LINK" => $red_social->LINK,
					"ORDEN" => $red_social->ORDEN,
				]
			);

			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		
		print_r(json_encode($response));
	}, $entidad."update_redes_empresa");
	
// ================  GET USUARIOS BY EMPRESA ID =================
	$router->map( 'GET', "$entidad/empresa/obtener_usuarios/", function() {
		global $database, $INSTANCIA;

		$idEmpresa = $_REQUEST["idEmpresa"];

		$response = array();

		$select = "*";

		$from = "TBL_CUSTOM_BUZZ_USUARIOS";

		$where = [
			// "TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa,
			"TBL_CUSTOM_BUZZ_USUARIOS.ARCHIVADO" => 1
		];

		$results = $database -> select($from, $select, $where);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "data" => $results];
		}

		print_r(json_encode($response));
	}, $entidad."get_usuarios_by_empresa");

// ================  GET  USUARIOS ESTADISTICAS BY EMPRESA ID =================
$router->map( 'GET', "$entidad/usuarios/estadisticas_by_empresa/", function(){
	global $database, $INSTANCIA;
	$idEmpresa = $_REQUEST["idEmpresa"];

	$ultimaSemana = time() - (7 * 24 * 60 * 60);
	$ultimoMes = time() - (30 * 24 * 60 * 60);
	$response = [];
	
	// Seleccionando tabla de base de datos de los usuarios
	$from_usuarios = "TBL_CUSTOM_BUZZ_USUARIOS";

	// Condicionales para la validación de cada query
	$where_total_usuarios = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"TBL_CUSTOM_BUZZ_USUARIOS.ARCHIVADO" => 1,
		"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
	];
	$where_usuarios_nuevos = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"ARCHIVADO" => 1, 
		"FECHA_CREACION[>=]" => date('Y-m-d H:i:s', $ultimoMes),
		"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
	];
	$where_premium = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"ARCHIVADO" => 1, 
		"TIPO" => "premium",
		"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
	];
	$where_aviso = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"ARCHIVADO" => 1, "AVISO_PRIVACIDAD[!]" => 1,
		"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
	];
	$where_vistas = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"ARCHIVADO" => 1,
		"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
	];


	// Select para sesiones públicas
	$from_sesiones = "TBL_WEBSITE_SESIONES_PUBLICAS";
	$select_sesiones = [
		"[><]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO" => "ID"] 	
	];
	$where_sesiones = [
		// "ID_INSTANCIA" => $INSTANCIA, 
		"HEARTBEAT[>=]" => date('Y-m-d H:i:s', $ultimaSemana)
	];

	$response["TOTAL_USUARIOS"] = $database->count($from_usuarios, $where_total_usuarios);
	$response["USUARIOS_NUEVOS"] = $database->count($from_usuarios, $where_usuarios_nuevos);
	$response["USUARIOS_ACTIVOS"] = count(array_unique(
		$database->select($from_sesiones, $select_sesiones, "ID_USUARIO", $where_sesiones)
	));
	//$response["USUARIOS_FREEMIUM"] = $database->count("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "TIPO[!]" => "premium"]);
	$response["USUARIOS_PREMIUM"] = $database->count($from_usuarios, $where_premium);
	$response["NO_HAN_ENTRADO_A_PERFIL"] = $database->count($from_usuarios, $where_aviso);
	$response["VISTAS_TOTALES"] = $database->sum($from_usuarios, "VIEWS", $where_vistas);

	print_r(json_encode($response)); 
}, $entidad."get_usuarios_buzz_estadisticas_by_empresa");

// ================  GET ID Y NOMBRE DE EMPRESAS  =================
$router->map('GET', "$entidad/nombre_empresa/", function () {
    global $database;
    $data = $database->SELECT("TBL_CUSTOM_BUZZ_EMPRESAS", [" ID ", "NOMBRE"],["archivado" => 1]);
    $response = ["response" => "success", "message" => "Datos obtenidos", "data" => $data];
    print_r(json_encode($response));
}, $entidad . "get_nombre_empresa");

// ================ GET URLS REDIRECCION =================
$router->map('GET', "$entidad/urlredireccion_empresarial/", function () {
    global $database, $INSTANCIA;
    $data = $database->select("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", [
        "[>]TBL_CUSTOM_BUZZ_EMPRESAS" => ["ID_EMPRESA" => "ID"]
    ], [
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID",
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_EMPRESA",
        "TBL_CUSTOM_BUZZ_EMPRESAS.NOMBRE(EMPRESA)",
        "CLAVE",
        "IMPRESA",
        "PERDIDA",
        "ENTREGADA",
        "REGISTRO"
    ], [
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_INSTANCIA" => $INSTANCIA,
        "ORDER" => ["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID" => "DESC"],
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO" => NULL,
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_EMPRESA[!]" => NULL, // Excluir registros con ID_EMPRESA nulo
        "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_EMPRESA[!]" => ""
    ]);

    $response = ["response" => "success", "message" => "datos recuperados", "data" => $data];
    print_r(json_encode($response));
}, $entidad . "get_urlredireccion_empresarial");

// ================ POST URLS REDIRECCION =================
$router->map('POST', "$entidad/urlredireccion_empresarial/", function () {
    global $database, $INSTANCIA, $USUARIO, $ID_EMPRESA;

    $json = file_get_contents("php://input");
    $data = json_decode($json,true);

    $ultimo_id = $database->get("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", ["ID", "CLAVE"], ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["ID" => "DESC"]]);

    //primer registro de la tabla
    if (!$ultimo_id) {
        $ultimo_id = 1;
    }

    //registros posteriores
    else {
        $ultimo_id = $ultimo_id["ID"] + 1;
    }

    for ($i = $ultimo_id; $i < $ultimo_id + $_REQUEST["cantidad"]; $i++) {
        $clave = hash("crc32b", $i);
        $database->insert("TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "CLAVE" => $clave,
                "USUARIO_CREACION" => $USUARIO,
                "ID_EMPRESA" => $data["ID_EMPRESA"],
            ]
        );
    }

    if ($database->error()[1] > 0) { 
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $response = ["response" => "success", "message" => $_REQUEST["cantidad"] . " URLs generadas"];

    print_r(json_encode($response));
}, $entidad . "post_urlredireccion_empresarial");

// ================  GET ALL USUARIOS NOMBRE Y PERMALINK ================= 

$router->map( 'GET', "$entidad/usuarios_id/", function() {
	global $database, $INSTANCIA;

	$response = array();

	$select = [
		"ID","NOMBRE","PERMALINK"
	];

	$from = "TBL_CUSTOM_BUZZ_USUARIOS";

	$where = [
		"ID_INSTANCIA" => $INSTANCIA,
		"ACTIVO" => 1
	];

	$results = $database -> select($from, $select, $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "error" => $database->error()[2]];
	} else {
		$response = ["response" => "success", "data" => $results];
	}

	print_r(json_encode($response));
}, $entidad."get_usuarios_id_buzz");

// ============== PUT REDIRECCIÓN TRENDY CARD ==============
$router->map('PUT', "$entidad/redireccion_admin/", function() {
	global $database;
	$json = file_get_contents("php://input");
    $data = json_decode($json,true);

	$usuario_existe = $database->has(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		["ID_USUARIO" => $data['ID_USUARIO']]
	);

	$clave_existe = $database->has(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		[
			"CLAVE" => $data['CLAVE'],
			"ID_USUARIO" => NULL
		]
	);

	if (!$clave_existe) {
		$response = ["response"=>"error", "message"=>"La clave es incorrecta. Por favor, verifica e intenta de nuevo"];
		echo json_encode($response);
		die();
	}

	$database->update(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		["ID_USUARIO" => $data['ID_USUARIO'],
		"IMPRESA" => 1,
		"ENTREGADA" => 1],
		["CLAVE" => $data['CLAVE']]
	);

	$response = ["response"=>"success", "message"=>"Tu tarjeta se registró correctamente"];
	echo json_encode($response);
		
}, $entidad."put_redireccion_admin");

// ================ GET URLS REDIRECCION ================= 
	$router->map( 'GET', "$entidad/urlredireccionFiltradas/", function(){
		global $database, $INSTANCIA;

		$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : null;
		$empresaID = isset($_GET['empresa']) ? $_GET['empresa'] : null;

		$where = [
			"TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_INSTANCIA" => $INSTANCIA,
			"ORDER" => ["ID" => "DESC"]
		];

		if ($filtro === "Asignadas a un Usuario") {
			$where["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO[!]"] = null;
		} elseif ($filtro === "No Asignadas a un Usuario") {
			$where["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO"] = null;
		}

		if ($empresaID) {
			$where["TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_EMPRESA"] = $empresaID;
		}

		$data = $database->select("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", [
			"[>]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"],
			"[>]TBL_CUSTOM_BUZZ_EMPRESAS" => ["ID_EMPRESA" => "ID"]
			], 
			[
				"TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID",
				"TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO",
				"TBL_CUSTOM_BUZZ_USUARIOS.NOMBRE (USUARIO)",
				"TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_EMPRESA",
				"TBL_CUSTOM_BUZZ_EMPRESAS.NOMBRE (EMPRESA)",
				"CLAVE",
				"IMPRESA",
				"ENTREGADA"
			], 
			$where
		);

		$response = ["response" => "success", "message" => "datos recuperados", "data" => $data];
		print_r(json_encode($response));
	}, $entidad."_get_urlredireccionFiltradas");

// ============== PUT REDIRECCIÓN TRENDY CARD USUARIO Y/O EMPRESA ==============
	$router->map('PUT', "$entidad/conectar_tarjeta/", function() {
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$data = json_decode($json,true);

		$clave = $data['CLAVE'];
		$idUsuario = $data['ID_USUARIO'];
		$idEmpresa = $data['ID_EMPRESA'];

		$asociada_completamente = $database->has(
			"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
			[
				"CLAVE" => $clave,
				"ID_USUARIO[!]" => NULL,
				"ID_EMPRESA[!]" => NULL,
				"ID_EMPRESA[!]" => " ",
			]
		);
		$solo_usuario = $database->has(
			"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
			[
				"CLAVE" => $clave,
				"ID_USUARIO[!]" => NULL,
			]
		);
		$solo_empresa = $database->has(
			"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
			[
				"CLAVE" => $clave,
				"ID_EMPRESA[!]" => " "
			]
		);

		$empresaRegistrada = $database->get("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", "ID_EMPRESA" , ["CLAVE" => $clave]);
		$usuarioRegistrado = $database->get("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", "ID_USUARIO" , ["CLAVE" => $clave]);
		
		if ($asociada_completamente) {
			$response = ["response"=>"error", "message"=>"La tarjeta ya está conectada tanto a un usuario como a una empresa."];
			echo json_encode($response);
			die();
		}
		if ($solo_usuario && isset($idUsuario) && $idUsuario!=$usuarioRegistrado) {
			$response = ["response"=>"error", "message"=>"La tarjeta ya está conectada a un usuario."];
			echo json_encode($response);
			die();
		}
		if ($solo_empresa && isset($idEmpresa) && $idEmpresa!=$empresaRegistrada) {
			$response = ["response"=>"error", "message"=>"La tarjeta ya está conectada a una empresa."];
			echo json_encode($response);
			die();
		}

		if ($idUsuario) {
			$update = [
				"ID_USUARIO" => $idUsuario,
				"IMPRESA" => 1,
				"ENTREGADA" => 1
			];
		}
		if ($idEmpresa) {
			$update["ID_EMPRESA"] = $idEmpresa;
		}

		$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", $update, ["CLAVE" => $clave]);

		$response = ["response"=>"success", "message"=>"Tu tarjeta se registró correctamente"];
		echo json_encode($response);
			
	}, $entidad."put_conectar_tarjeta");

// ============== PUT DESCONECTAR EMPRESA ==============
	$router->map('PUT', "$entidad/desconectar_tarjeta_empresa/", function()  {
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$data = json_decode($json,true);
		
		$clave = $_REQUEST['clave'];

		if (empty($clave)) {
			echo json_encode(["message" => "Verifica la clave"]);
			return;
		}

		$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", 
			[
				"ID_EMPRESA" => NULL,
				"ID_USUARIO" => NULL,
				"IMPRESA" => 0,
				"PERDIDA" => 0,
				"ENTREGADA" => 0
			],
			["CLAVE" => $clave]
		);
		$response = ["response"=>"success", "message"=>"Tu tarjeta se desconectó correctamente"];

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			echo json_encode($response);
			return false;
		}

		echo json_encode($response);
			
	}, $entidad."put_desconectar_tarjeta_empresa");

// ============== PUT DESCONECTAR USUARIO ==============
	$router->map('PUT', "$entidad/desconectar_tarjeta_usuario/", function() {
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$data = json_decode($json,true);
		
		$clave = $_REQUEST['clave'];

		if (empty($clave)) {
			echo json_encode(["message" => "Verifica la clave"]);
			return;
		}

		$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", 
			[
				"ID_USUARIO" => NULL
			],
			["CLAVE" => $clave]
		);
		$response = ["response"=>"success", "message"=>"Tu tarjeta se desconectó correctamente"];

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			echo json_encode($response);
			return false;
		}

		echo json_encode($response);
			
	}, $entidad."desconectar_tarjeta_usuario");

// ================ GET USUARIOS DE UNA EMPRESA =================
	$router->map('GET', "$entidad/usuariosDeUnaEmpresa/", function() {
		global $INSTANCIA, $database;

		$empresa = isset($_GET['empresa']) ? $_GET['empresa'] : null;

		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ORDER" => ["ID" => "DESC"]
		];

		if ($empresa) {
			$where["EMPRESA_ID"] = $empresa;
		}

		$data = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", 
			[
				"ID",
				"NOMBRE",
				"EMAIL",
				"EMPRESA_ID"
			],
				$where
		);
		$response = ["response" => "success", "message" => "datos recuperados", "data" => $data];
		print_r(json_encode($response));

		
	}, $entidad.'get_usuariosDeUnaEmpresa');
?>