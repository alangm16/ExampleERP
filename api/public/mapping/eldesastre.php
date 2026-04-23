<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "public/eldesastre";


// ================ CREATE TOKEN_METABOOKS ==================
	function CreateTokenMetabooks() {
		global $database, $INSTANCIA;
		$hora_actual = new DateTime();
		$hora_mayor = new DateTime();
		$hora_mayor->modify('+55 minute');

			$fields = array("username" => "asalmeron", "password"=>"d5273c8689");
			$fields_string = json_encode($fields);

			$cliente = curl_init();
				curl_setopt($cliente, CURLOPT_URL, "https://api.latam.metabooks.com/api/v2/login");
				curl_setopt($cliente, CURLOPT_POST, 1);
				curl_setopt($cliente, CURLOPT_POSTFIELDS, $fields_string);
				curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
				$data = curl_exec($cliente);
			curl_close($cliente);

			$resultado = json_decode($data); 

			if($resultado->error_description) {
				$response = [
					"error"=>$resultado->error, 
					"message"=>$resultado->error_description, 
					"causa"=>"Metabooks no esta disponible, intente mas tarde"
				];
 				print_r(json_encode($response)); 
				 print_r(json_encode($resultado)); 
				die();
			} else {
				$database->insert("TBL_CUSTOM_ELDESASTRE_TOKENS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"TOKEN" => $data,
						"FECHA_CREACION" => $hora_actual->format('Y-m-d H:i:s'),
						"FECHA_EXPIRACION" => $hora_mayor->format('Y-m-d H:i:s')
					]
				);
				return $data;
			}
	}


// ================ GET TOKEN_METABOOKS (LOGIN) ==================
	function getTokenMetabooks() {
		global $database, $INSTANCIA;

		$hora_actual = new DateTime();
			
		//Valida que exista un token disponible
		$id_pro_meta_res = $database->query("SELECT * FROM TBL_CUSTOM_ELDESASTRE_TOKENS WHERE FECHA_EXPIRACION IS NOT NULL and FECHA_CREACION = (SELECT MAX(FECHA_CREACION) from TBL_CUSTOM_ELDESASTRE_TOKENS)")->fetchAll();

		//Si existe un error por parte de la BD se notifica. 
		if ( $database->error()[1] > 0) {
 			$response = ["response"=>"error", "message"=>$database->error()[2]];
 			print_r(json_encode($response)); 
 			die();
 		}

 		if($id_pro_meta_res[0]['FECHA_CREACION'] != "" && $id_pro_meta_res[0]['FECHA_EXPIRACION'] != "") {
 			$fecha_creacion = new DateTime($id_pro_meta_res[0]['FECHA_CREACION']);
			$fecha_expiracion = new DateTime($id_pro_meta_res[0]['FECHA_EXPIRACION']);

			//Valida que el token aun este disponible
			if(($hora_actual->format('d-m-Y H:i:s') >= $fecha_creacion->format('d-m-Y H:i:s')) && ($hora_actual->format('d-m-Y H:i:s') <= $fecha_expiracion->format('d-m-Y H:i:s'))) {

				//Valida que el token de la BD sea valido (longitud 36 caracteres)
				if (count(Str_split($id_pro_meta_res[0]['TOKEN'])) == 36) {
					return $id_pro_meta_res[0]['TOKEN']; 
				} else {
					$response = ["response"=>"error", "message"=>"Token en la BD invalido"];
	 				print_r(json_encode($response)); 
	 				die();
				}
			} else {
				$newToken = CreateTokenMetabooks();
				return $newToken; 
			}
		} 
	}	
$router->map( 'GET', "$entidad/obtener/token", function(){

	$token= getTokenMetabooks();
	print_r($token);
}, $entidad."obtener_token");

    // ================ GET PRODUCTOS-METABOOKS (BUSQUEDA RAPIDA)================= 
$router->map( 'GET', "$entidad/search/productos/meta", function(){

	$busqueda = urlencode('"'.$_REQUEST["b"].'"');
	$token = getTokenMetabooks(); 

	$cliente = curl_init();
		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search='.$busqueda); 
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
		curl_setopt($cliente, CURLOPT_HEADER, 0);
		$data = curl_exec($cliente); 
	curl_close($cliente); 

	$resultados_encontrado = json_decode($data, true); 

	if(count($resultados_encontrado['content'])>0){
		$response_res = ["Response"=>"Success", "message"=>"Datos obtenidos"];
		print_r(json_encode($response_res));
		print_r($data);
	} else {
		$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
		print_r(json_encode($response_res));
	}
	
	}, $entidad."get_productos_meta");


// ================ GET PRODUCTOS-METABOOKS (BY ISBN)================= 
$router->map( 'GET', "$entidad/search/producto/isbn/meta", function(){

	$isbn = $_REQUEST["isbn"];
	$token = getTokenMetabooks(); 
	$cliente = curl_init();

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS='.$isbn); 
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
		curl_setopt($cliente, CURLOPT_HEADER, 0); 

	$data = curl_exec($cliente); 
	curl_close($cliente); 

	$resultados_encontrado = json_decode($data, true); 

	if(count($resultados_encontrado['content'])>0){
		print_r($data);
	} else {
		$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
		print_r(json_encode($response_res));
	}
	
	}, $entidad."get_producto_by_isbn_meta");

// ================ GET PRODUCTOS-METABOOKS (BY TITULO)================= 
$router->map( 'GET', "$entidad/search/producto/titulo/meta", function(){

	$titulo = urlencode($_REQUEST["titulo"]);
	$autor = urlencode($_REQUEST["autor"]);
	$editorial = urlencode($_REQUEST["editorial"]);
	$token = getTokenMetabooks(); 

	$ruta = ""; 

	if($_REQUEST["titulo"]) {
		$ruta = 'TI='.$titulo;
		if($_REQUEST["autor"]) {
			$ruta .= '%20AU='.$autor;
		}
		if($_REQUEST["editorial"]) {
			$ruta .= '%20VL='.$editorial;
		}
	}

	$cliente = curl_init();

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search='.$ruta); 
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
		curl_setopt($cliente, CURLOPT_HEADER, 0); 

	$data = curl_exec($cliente); 
	curl_close($cliente); 

	$resultados_encontrado = json_decode($data, true); 

	if(count($resultados_encontrado['content'])>0){
		print_r(json_encode($data));
	} else {
		$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
		print_r(json_encode($response_res));
	}
	
	}, $entidad."get_producto_by_titulo_meta");

// ================ GET PRODUCTOS-METABOOKS (BY EDITORIAL)================= 
$router->map( 'GET', "$entidad/search/editorial/meta", function(){

	$editorial = urlencode($_REQUEST["editorial"]);
	$token = getTokenMetabooks(); 
	$cliente = curl_init();

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=VL='.$editorial); 
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
		curl_setopt($cliente, CURLOPT_HEADER, 0); 

	$data = curl_exec($cliente); 
	curl_close($cliente); 

	$resultados_encontrado = json_decode($data, true); 

	if(count($resultados_encontrado['content'])>0){
		print_r(json_encode($data));
	} else {
		$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
		print_r(json_encode($response_res));
	}
	
	}, $entidad."get_editorial_productos_meta");

// ================ GET PRODUCTOS-METABOOKS (BY AUTOR)================= 
$router->map( 'GET', "$entidad/search/autor/meta", function(){

	$autor = urlencode($_REQUEST["autor"]);
	$token = getTokenMetabooks(); 
	$cliente = curl_init();

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=AU='.$autor); 
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
		curl_setopt($cliente, CURLOPT_HEADER, 0); 

	$data = curl_exec($cliente); 
	curl_close($cliente); 

	$resultados_encontrado = json_decode($data, true); 

	if(count($resultados_encontrado['content'])>0){
		print_r(json_encode($data));
	} else {
		$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
		print_r(json_encode($response_res));
	}
	
	}, $entidad."get_autor_productos_meta");

	// ================ GET ALL PRODUCTOS-INVENTARIO IN METABOOKS (BY TITULO-AUTOR) ================= 
$router->map( 'GET', "$entidad/search/producto/titulo/meta", function(){

	$libros_encontrados = []; 

	global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$response["data"] = $database->query("SELECT DISTINCT `NOMBRE`, `CARACTERISTICAS` FROM `TBL_INVENTARIO_PRODUCTOS` WHERE `ID_INSTANCIA` = '15' AND `CATEGORIA` = 'Librería' ORDER BY `NOMBRE` LIMIT 20")->fetchAll();

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$token = getTokenMetabooks(); 

		foreach ($response["data"] as $libro_bd) {
			$cliente = curl_init();

			//Nombre del libro
			$nombre = urlencode('"'.$libro_bd[0].'"');

			//Autor del libro
			$caracteristicas = json_decode($libro_bd['CARACTERISTICAS']);
			$autor = urlencode($caracteristicas->AUTOR); 

				curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=TI='.$nombre.'AU='.$autor); 
				curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true); 
				curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer ".$token));
				curl_setopt($cliente, CURLOPT_HEADER, 0); 

			$data = curl_exec($cliente); 
			curl_close($cliente); 

			$resultados_encontrado = json_decode($data, true);

			if(count($resultados_encontrado['content'])>0) {
				array_push($libros_encontrados, $resultados_encontrado['content']);
			}
		}

		if(count($libros_encontrados)>0) {
			$response_res = ["Response"=>"Success", "message"=>"Datos obtenidos"];
			print_r(json_encode($response_res));
			print_r(json_encode($libros_encontrados)); 
		} else {
			$response_res = ["Response"=>"Success", "message"=>"No se encontraron datos"];
			print_r(json_encode($response_res));
		}

	}, $entidad."get_producto_by_titulo_autor_meta");

	?>
