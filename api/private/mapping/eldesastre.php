<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/eldesastre";

// =============== UPLOAD EXCEL INVENTARIO PRODUCTO  ==================
$router->map('POST', "$entidad/upload/bulk/remisiones/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath . '/bulk_insert/inventario/productos';
	//print_r(scandir($output_dir));
	//print($output_dir);
	//print($_FILES["myFile"]);
	if (isset($_FILES["myFile"])) {
		$ret = array();

		$response = array();

		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . "-" . $TOKEN . "." . $ext;

			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload__bulk_productos");



// =============== UPLOAD REMISIONES BY EXCEL  ==================

$router->map('POST', "$entidad/bulk/remisiones_excel/", function () {
	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $sku_generados_autom;
	$response = [];
	$json = file_get_contents("php://input");
	$producto =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/' . $producto->FILE;
	if (!file_exists($inputFileName)) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}
	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);
	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);
	for ($i = 0; $i < count($sheet_data); $i++) {
		$sheet_data[$i] = array_map('trim', $sheet_data[$i]);
	}
	$columnas = $sheet_data[0];

	$i_columnas = [];

	$columnas_requeridas = ["SKU", "TIPO_COSTO", "PRECIO", "CANTIDAD", "VAL_COSTO"];
	$columnas_opcionales = ["NOMBRE"];
	$columnas_adicionales = [];
	$columnas_faltantes = [];
	// Validar que existen todas las columnas requeridas
	for ($i = 0; $i < count($columnas_requeridas); $i++) {
		if (!in_array($columnas_requeridas[$i], $columnas)) {
			array_push($columnas_faltantes, $columnas_requeridas[$i]);
		}
	}
	if (count($columnas_faltantes) > 0) {
		$response["response"] = "error";
		$response["message"] = "El archivo debe contener la(s) columna(s) " . implode(",", $columnas_faltantes);
		print_r(json_encode($response));
		unlink($inputFileName);
		die();
	}
	for ($i = 0; $i < count($columnas); $i++) {
		$columnas[$i] = trim($columnas[$i]);
		$i_columnas[$columnas[$i]] = $i; // Mapear columnas a indices
		if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas) && $columnas[$i] != "") {
			array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		}
	}
	$database->action(function ($database) {
		// se acceden a las variables del scope

		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $tipo_de_costo, $costo,  $sku_generados_autom;
		for ($i = 1; $i < count($sheet_data); $i++) {
			if (is_null($sheet_data[$i][0])) {
				break;
			}
			if (trim($sheet_data[$i][$i_columnas["SKU"]]) == "")
				$producto_id = false;

			//quitar - de los sku
			$sheet_data[$i][$i_columnas["SKU"]] = str_replace("-", "", $sheet_data[$i][$i_columnas["SKU"]]);
			/* var_dump($sheet_data[$i][$i_columnas["SKU"]]) */ //;
			$sku = $sheet_data[$i][$i_columnas["SKU"]];
			$token = getTokenMetabooks();
			$cliente = curl_init();
			curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS=' . $sku);
			curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
			curl_setopt($cliente, CURLOPT_HEADER, 0);
			$data = curl_exec($cliente);
			curl_close($cliente);
			$resultados_encontrado = json_decode($data, true);
			$adicionales = [];
			//var_dump($resultados_encontrado);
			if (count($resultados_encontrado['content']) > 0) {

				//$resultados_encontrado['content'][0]['title']
				$validar = $database->has("TBL_INVENTARIO_PRODUCTOS", ["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]);
				if ($validar) {
					$id_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]);
					//var_dump($database->last());
					//var_dump($id_producto);

					$database->insert(
						"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
						[
							"ID_REMISION" => $producto->ID_REMISION,
							"ID_PRODUCTO" => $id_producto,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]],
							"CANTIDAD_RECIBIDA" =>  $sheet_data[$i][$i_columnas["CANTIDAD"]],
						]
					);
					//var_dump(trim($resultados_encontrado['content'][0]['publisher']));
					$adicionales['EDITORIAL'] = trim($resultados_encontrado['content'][0]['publisher']);
					$adicionales['AUTOR'] = trim($resultados_encontrado['content'][0]['publisher']);
					$adicionales = json_encode($adicionales, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
					//var_dump($adicionales);
					$database->update(
						"TBL_INVENTARIO_PRODUCTOS",
						[
							"NOMBRE" => $resultados_encontrado['content'][0]['title'],
							"PRECIO_SUGERIDO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"CARACTERISTICAS" => $adicionales,
						],
						["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]
					);
					$catidad_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]);
					$cantidad_actual = $catidad_anterior + $sheet_data[$i][$i_columnas["CANTIDAD"]];
					$database->update(
						"TBL_INVENTARIO_EXISTENCIAS",
						[
							"CANTIDAD" => $cantidad_actual,
							"PRECIO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"ADQUISICION" => $producto->ADQUISICION,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]]
						],
						["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]
					);
					$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]);
					//insert bitacora
					$database->insert(
						"TBL_INVENTARIO_BITACORA",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_UBICACION" => 1,
							"ID_PRODUCTO" => $id_producto,
							"NOMBRE_PRODUCTO" => $resultados_encontrado['content'][0]['title'],
							"ID_EXISTENCIA" => $id_existencia,
							"CANTIDAD_ANTERIOR" => $catidad_anterior,
							"CANTIDAD_NUEVA" => $cantidad_actual,
							"CONCEPTO" => "INGRESO POR REMISION",
							"NOMBRE_ARCHIVO" => $producto->FILE
						]
					);
				} else {
					//var_dump($resultados_encontrado['content'][0]["contributors"][0]["firstName"]);
					$adicionales['EDITORIAL'] = trim($resultados_encontrado['content'][0]['publisher']);
					$adicionales['AUTOR'] = trim($resultados_encontrado['content'][0]['publisher']);
					$adicionales = json_encode($adicionales, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
					//var_dump($adicionales);
					$database->insert(
						"TBL_INVENTARIO_PRODUCTOS",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"CATEGORIA" => "	Librería",
							"SKU" => $sku,
							"NOMBRE" => $resultados_encontrado['content'][0]['title'],
							"PRECIO_SUGERIDO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"CARACTERISTICAS" => $adicionales,
						]
					);
					$id_producto = $database->id();
					$database->insert(
						"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
						[
							"ID_REMISION" => $producto->ID_REMISION,
							"ID_PRODUCTO" => $id_producto,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]],
							"CANTIDAD_RECIBIDA" =>  $sheet_data[$i][$i_columnas["CANTIDAD"]],
						]
					);
					$database->insert(
						"TBL_INVENTARIO_EXISTENCIAS",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $id_producto,
							"ID_UBICACION" => 1,
							"CANTIDAD" => $sheet_data[$i][$i_columnas["CANTIDAD"]],
							"PRECIO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"ADQUISICION" => $producto->ADQUISICION,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]]
						]
					);
					$id_existencia = $database->id();
					//insert bitacora
					$database->insert(
						"TBL_INVENTARIO_BITACORA",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_UBICACION" => 1,
							"ID_PRODUCTO" => $id_producto,
							"NOMBRE_PRODUCTO" => $resultados_encontrado['content'][0]['title'],
							"ID_EXISTENCIA" => $id_existencia,
							"CANTIDAD_ANTERIOR" => $catidad_anterior,
							"CANTIDAD_NUEVA" => $cantidad_actual,
							"CONCEPTO" => "Nuevo producto por remisión",
							"NOMBRE_ARCHIVO" => $producto->FILE
						]
					);
				}
			} else {
				$validar = $validar = $database->has("TBL_INVENTARIO_PRODUCTOS", ["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]);
				if ($validar) {
					$id_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]);
					//var_dump($database->last());
					//var_dump($id_producto);
					$database->insert(
						"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
						[
							"ID_REMISION" => $producto->ID_REMISION,
							"ID_PRODUCTO" => $id_producto,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]],
							"CANTIDAD_RECIBIDA" =>  $sheet_data[$i][$i_columnas["CANTIDAD"]],
						]
					);
					//var_dump($resultados_encontrado['content'][0]["contributors"][0]["firstName"]);
					$adicionales['EDITORIAL'] = $sheet_data[$i][$i_columnas["EDITORIAL"]];
					$adicionales['AUTOR'] = $sheet_data[$i][$i_columnas["AUTOR"]];
					$adicionales = json_encode($adicionales, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
					//var_dump($adicionales);
					$database->update(
						"TBL_INVENTARIO_PRODUCTOS",
						[
							"NOMBRE" => $sheet_data[$i][$i_columnas["NOMBRE"]],
							"PRECIO_SUGERIDO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"CARACTERISTICAS" => $adicionales,
						],
						["SKU" => $sku, "ID_INSTANCIA" => $INSTANCIA]
					);
					$catidad_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]);
					$cantidad_actual = $catidad_anterior + $sheet_data[$i][$i_columnas["CANTIDAD"]];
					$database->update(
						"TBL_INVENTARIO_EXISTENCIAS",
						[
							"CANTIDAD" => $cantidad_actual,
							"PRECIO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"ADQUISICION" => $producto->ADQUISICION,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]]
						],
						["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]
					);
					$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => 1, "ID_PRODUCTO" => $id_producto]);
					//insert bitacora
					$database->insert(
						"TBL_INVENTARIO_BITACORA",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_UBICACION" => 1,
							"ID_PRODUCTO" => $id_producto,
							"NOMBRE_PRODUCTO" => $sheet_data[$i][$i_columnas["NOMBRE"]],
							"ID_EXISTENCIA" => $id_existencia,
							"CANTIDAD_ANTERIOR" => $catidad_anterior,
							"CANTIDAD_NUEVA" => $cantidad_actual,
							"CONCEPTO" => "INGRESO POR REMISION",
							"NOMBRE_ARCHIVO" => $producto->FILE
						]
					);
				} else {
					//var_dump($resultados_encontrado['content'][0]["contributors"][0]["firstName"]);
					$adicionales['EDITORIAL'] = $sheet_data[$i][$i_columnas["EDITORIAL"]];
					$adicionales['AUTOR'] = $sheet_data[$i][$i_columnas["AUTOR"]];
					$adicionales = json_encode($adicionales, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
					//var_dump($adicionales);
					$database->insert(
						"TBL_INVENTARIO_PRODUCTOS",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"CATEGORIA" => "	Librería",
							"SKU" => $sku,
							"NOMBRE" => $sheet_data[$i][$i_columnas["NOMBRE"]],
							"PRECIO_SUGERIDO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"CARACTERISTICAS" => $adicionales,
						]
					);
					$id_producto = $database->id();
					$database->insert(
						"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
						[
							"ID_REMISION" => $producto->ID_REMISION,
							"ID_PRODUCTO" => $id_producto,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]],
							"CANTIDAD_RECIBIDA" =>  $sheet_data[$i][$i_columnas["CANTIDAD"]],
						]
					);
					$database->insert(
						"TBL_INVENTARIO_EXISTENCIAS",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $id_producto,
							"ID_UBICACION" => 1,
							"CANTIDAD" => $sheet_data[$i][$i_columnas["CANTIDAD"]],
							"PRECIO" => $sheet_data[$i][$i_columnas["PRECIO"]],
							"ADQUISICION" => $producto->ADQUISICION,
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["VAL_COSTO"]]
						]
					);
					$id_existencia = $database->id();
					//insert bitacora
					$database->insert(
						"TBL_INVENTARIO_BITACORA",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_UBICACION" => 1,
							"ID_PRODUCTO" => $id_producto,
							"NOMBRE_PRODUCTO" => $sheet_data[$i][$i_columnas["NOMBRE"]],
							"ID_EXISTENCIA" => $id_existencia,
							"CANTIDAD_ANTERIOR" => $catidad_anterior,
							"CANTIDAD_NUEVA" => $cantidad_actual,
							"CONCEPTO" => "Nuevo producto por remisión",
							"NOMBRE_ARCHIVO" => $producto->FILE
						]
					);
				}
			}
		}
	});
	$response = ["response" => "Success", "message" => "Datos insertados"];
	print_r(json_encode($response));
}, $entidad . "_bulk_productos");

// =============== UDLOAD FILE REMISION ===============
$router->map('POST', "$entidad/upload/remisiones/archivo/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$id = $_REQUEST["id"];
	$output_dir = $global_repopath . '/public';
	if (isset($_FILES["myFile"])) {
		$ret = array();
		$response = array();
		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . "-" . $TOKEN . "." . $ext;

			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;

				$id_archivo = $_REQUEST["id_archivo"];
				if ($id_archivo != "undefined") {
					$database->update(
						"TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION",
						[
							"ARCHIVO" => $fileName,
							"NOMBRE" => $_REQUEST["nombre"],
							"FECHA" => date("Y-m-d"),
							"ID_REMISION" => $id,
							"COMENTARIO" => $_REQUEST["comentario"]
						],
						["ID" => $id_archivo]
					);
				} else {
					$database->insert(
						"TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION",
						[
							"ARCHIVO" => $fileName,
							"NOMBRE" => $_REQUEST["nombre"],
							"FECHA" => date("Y-m-d"),
							"ID_REMISION" => $id,
							"COMENTARIO" => $_REQUEST["comentario"]
						]
					);
				}
				$response["last"] = $database->last();
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload_archivos_cortes_factura");
// ============== GET ALL ARCHIVOS REMISIONES ==============
$router->map('GET', "$entidad/remisiones/archivos/[i:id]", function ($id) {
	global $database, $TOKEN, $INSTANCIA;
	$data = $database->select("TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION", "*", ["ID_REMISION" => $id, "ACTIVO" => 1]);
	print_r(json_encode($data));
}, $entidad . "_get_archivos_remisiones");
// ============== GET ARCHIVO REMISIONES ==============
$router->map('GET', "$entidad/remisiones/archivo/[i:id]", function ($id) {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$data = $database->get("TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION", "*", ["ID" => $id, "ACTIVO" => 1]);
	print_r(json_encode($data));
}, $entidad . "_get_archivo_remisiones");
// ================== DELETE ARCHIVO REMISION ===============
$router->map('DELETE', "$entidad/remisiones/archivos/[i:id]", function ($id) {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$database->update("TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION", ["ACTIVO" => 0], ["ID" => $id]);
	print_r(json_encode(["response" => "success", "message" => "Archivo eliminado"]));
}, $entidad . "_delete_archivo_remision");
// ====================== UPDATE DATOS ARCHIVO =======================
$router->map('PUT', "$entidad/archivo_datos/", function () {
	global $database, $INSTANCIA;
	$archivo = json_decode(file_get_contents('php://input'), true);
	$database->update(
		"TBL_CUSTOM_ELDESASTRE_ARCHIVO_REMISION",
		[
			"NOMBRE" => $archivo["NOMBRE"],
			"COMENTARIO" => $archivo["COMENTARIO"]
		],
		["ID" => $archivo["ID"]]
	);
	$response["response"] = "success";
	$response["message"] = "Datos actualizados";
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_archivo_datos");

// =============== UPLOAD FACTURA REMISION CORTE  ==================
$router->map('POST', "$entidad/upload/remisiones/cortes/factura/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$id = $_REQUEST["id"];

	$output_dir = $global_repopath . '/public';
	if (isset($_FILES["myFile"])) {
		$ret = array();
		$response = array();
		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . "-" . $TOKEN . "." . $ext;

			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;

				$database->update("TBL_CUSTOM_ELDESASTRE_CORTES", ["ARCHIVO" => $fileName], ["ID" => $id]);
				$response["id"] = $id;
				$response["last"] = $database->last();
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload_remisiones_cortes_factura");
// =============== UPLOAD FACTURA REMISION ==================
$router->map('POST', "$entidad/upload/remisiones/factura/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$id = $_REQUEST["id"];

	$output_dir = $global_repopath . '/public';
	if (isset($_FILES["myFile"])) {
		$ret = array();
		$response = array();
		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . "-" . $TOKEN . "." . $ext;

			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;

				$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["ARCHIVO" => $fileName], ["ID" => $id]);
				$response["id"] = $id;
				$response["last"] = $database->last();
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload_remisiones_factura");
// =============== UPLOAD ARCHIVO EXTRA REMISION CORTE  ==================
$router->map('POST', "$entidad/upload/remisiones/cortes/extra/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$id = $_REQUEST["id"];

	$output_dir = $global_repopath . '/public';
	if (isset($_FILES["myFile"])) {
		$ret = array();
		$response = array();
		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . "-" . $TOKEN . "." . $ext;

			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;

				$database->update("TBL_CUSTOM_ELDESASTRE_CORTES", ["ARCHIVO_EXTRA" => $fileName], ["ID" => $id]);
				$response["id"] = $id;
				$response["last"] = $database->last();
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload_remisiones_cortes_extra");


// ================ CREATE TOKEN_METABOOKS ==================
function CreateTokenMetabooks()
{
	global $database, $INSTANCIA;
	$hora_actual = new DateTime();
	$hora_mayor = new DateTime();
	$hora_mayor->modify('+55 minute');

	$fields = array("username" => "asalmeron", "password" => "d5273c8689");
	$fields_string = json_encode($fields);

	$cliente = curl_init();
	curl_setopt($cliente, CURLOPT_URL, "https://api.latam.metabooks.com/api/v2/login");
	curl_setopt($cliente, CURLOPT_POST, 1);
	curl_setopt($cliente, CURLOPT_POSTFIELDS, $fields_string);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultado = json_decode($data);

	if ($resultado->error_description) {
		$response = [
			"error" => $resultado->error,
			"message" => $resultado->error_description,
			"causa" => "Metabooks no esta disponible, intente mas tarde"
		];
		print_r(json_encode($response));
		die();
	} else {
		$database->insert(
			"TBL_CUSTOM_ELDESASTRE_TOKENS",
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
function getTokenMetabooks()
{
	global $database, $INSTANCIA;

	$hora_actual = new DateTime();

	//Valida que exista un token disponible
	$id_pro_meta_res = $database->query("SELECT * FROM TBL_CUSTOM_ELDESASTRE_TOKENS WHERE FECHA_EXPIRACION IS NOT NULL and FECHA_CREACION = (SELECT MAX(FECHA_CREACION) from TBL_CUSTOM_ELDESASTRE_TOKENS)")->fetchAll();

	//Si existe un error por parte de la BD se notifica. 
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	if ($id_pro_meta_res[0]['FECHA_CREACION'] != "" && $id_pro_meta_res[0]['FECHA_EXPIRACION'] != "") {
		$fecha_creacion = new DateTime($id_pro_meta_res[0]['FECHA_CREACION']);
		$fecha_expiracion = new DateTime($id_pro_meta_res[0]['FECHA_EXPIRACION']);

		//Valida que el token aun este disponible
		if (($hora_actual->format('d-m-Y H:i:s') >= $fecha_creacion->format('d-m-Y H:i:s')) && ($hora_actual->format('d-m-Y H:i:s') <= $fecha_expiracion->format('d-m-Y H:i:s'))) {

			//Valida que el token de la BD sea valido (longitud 36 caracteres)
			if (count(Str_split($id_pro_meta_res[0]['TOKEN'])) == 36) {
				return $id_pro_meta_res[0]['TOKEN'];
			} else {
				$response = ["response" => "error", "message" => "Token en la BD invalido"];
				print_r(json_encode($response));
				die();
			}
		} else {
			$newToken = CreateTokenMetabooks();
			return $newToken;
		}
	}
}

function insertar_prods_nuevos_en_Metabooks($productos_verificar)
{
	global $database, $INSTANCIA;
	$token = getTokenMetabooks();

	foreach ($productos_verificar as $libro_bd) {

		$isbn = $libro_bd['SKU'];
		$id_producto = $libro_bd['ID'];

		$cliente = curl_init();
		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS=' . $isbn . '&size=250');
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$cliente,
			CURLOPT_HTTPHEADER,
			array(
				"Authorization: Bearer " . $token,
				"Content-Type: application/json",
				"Accept: application/json",
			)
		);
		curl_setopt($cliente, CURLOPT_HEADER, 0);

		$data = curl_exec($cliente);
		curl_close($cliente);

		$resultados_encontrado = json_decode($data, true);

		if (count($resultados_encontrado['content']) > 0) {
			foreach ($resultados_encontrado['content'] as $key => $value) {
				if ($value['productId'] != "") {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $id_producto,
						"SKU" => $isbn,
						"EXISTENCIA_INVENTARIO" => 0,
						"EXISTENCIA_METABOOKS" => 1,
						"ID_PRODUCTO_METABOOKS" => $value['productId']
					];

					$database->insert("TBL_CUSTOM_METABOOKS_LIBROS", $to_insert);

					if ($database->error()[1] > 0) {
						$response = ["response" => "error", "message" => $database->error()[2]];
						print_r(json_encode($response));
						die();
					}

					insertar_caracteristicas_Metabooks($id_producto, $value['productId'], $token);
				}
			}
		} else {
			$to_insert = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $id_producto,
				"SKU" => $isbn,
				"EXISTENCIA_INVENTARIO" => 1,
				"EXISTENCIA_METABOOKS" => 0,
				"ID_PRODUCTO_METABOOKS" => ""
			];

			$database->insert("TBL_CUSTOM_METABOOKS_LIBROS", $to_insert);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
	}

	$response_res = ["Response" => "Success", "message" => "Datos insertados"];
	print_r(json_encode($response_res));
}

function insertar_caracteristicas_Metabooks($id_pro_invent, $id_pro_meta, $token_meta)
{
	global $database, $INSTANCIA;

	$id_pro_meta_res = $database->query("SELECT ID FROM TBL_CUSTOM_METABOOKS_LIBROS WHERE ID_PRODUCTO = $id_pro_invent")->fetchAll();
	$id_pro_local = $id_pro_meta_res[0]["ID"];
	$id_libro_metabooks = $id_pro_meta;


	$cliente = curl_init();
	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/product/' . $id_libro_metabooks);
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt(
		$cliente,
		CURLOPT_HTTPHEADER,
		array(
			"Authorization: Bearer " . $token_meta,
			"Content-Type: application/json",
			"Accept: application/json",
		)
	);
	curl_setopt($cliente, CURLOPT_HEADER, 0);
	$data2 = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado2 = json_decode($data2, true);

	if (count($resultados_encontrado2) > 0) {

		$palabras_clave = [];
		foreach ($resultados_encontrado2['subjects'] as $palabra) {
			if (!$palabra['subjectHeadingText'] == null) {
				array_push($palabras_clave, $palabra['subjectHeadingText']);
			}
		}

		$colecciones = [];
		foreach ($resultados_encontrado2['collections'] as $coleccion) {
			array_push($colecciones, $coleccion['title']);
		}

		$idiomas = [];
		foreach ($resultados_encontrado2['languages'] as $idioma) {
			array_push($idiomas, $idioma['languageCode']);
		}

		$descripciones = [];
		foreach ($resultados_encontrado2['textContents'] as $descripcion) {
			array_push($descripciones, $descripcion['text']);
		}


		$to_insert_caracteristicas = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_LIBRO_LOCACION" => $id_pro_local,
			"GTIN" => $resultados_encontrado2['identifiers'][1]['idValue'],
			"ESTADO_DE_DISPONIBILIDAD" => $resultados_encontrado2['productAvailability'],
			"EDITORIAL" => $resultados_encontrado2['publishers'][0]['adbName'],
			"ID_EDITORIAL" => $resultados_encontrado2['publishers'][0]['idValue'],
			"AUTOR" => json_encode($resultados_encontrado2['contributors']),
			"TITULO" => $resultados_encontrado2['titles'][0]['title'],
			"IDIOMAS_DEL_PRODUCTO" => json_encode($idiomas),
			"FECHA_DE_PUBLICACION" => $resultados_encontrado2['publicationDate'],
			"TIPO_DE_PRODUCTO" => $resultados_encontrado2['productType'],
			"PRECIO" => $resultados_encontrado2['prices'][0]['priceAmount'],
			"PALABRAS_CLAVE" => json_encode($palabras_clave),
			"SINOPSIS" => json_encode($descripciones),
			"CUBIERTA" => $resultados_encontrado2['supportingResources'][0]['exportedLink'],
			"CLASIFICACION_SEGUN_TEMA" => json_encode($colecciones),
			"SUBTITULO" => $resultados_encontrado2['titles'][0]['subtitle'],
			"NUMERO_DE_EDICION" => $resultados_encontrado2['edition']['editionNumber'],
			"FECHA_MODIFICACION" => $resultados_encontrado2['lastModificationDate'],
			"NUMERO_DE_PAGINAS" => $resultados_encontrado2['extent']['mainContentPageCount'],
			"ALTURA" => $resultados_encontrado2['form']['height'],
			"ANCHO" => $resultados_encontrado2['form']['width'],
			"PRODUNDIDAD" => $resultados_encontrado2['form']['thickness'],
			"PESO" => $resultados_encontrado2['form']['weight'],
			"PAIS_DE_ORIGEN" => $resultados_encontrado2['countryOfManufacture'],
			"TIPO_DE_PRODUCTO_DETALLADO" => json_encode($resultados_encontrado2['form']['productFormDetail']),
			"PREFIJO_ISBN" => json_encode($resultados_encontrado2['publisherData']['isbnPrefixes']),
			"CIUDAD" => $resultados_encontrado2['publicationCity'][0]
		];
	}

	// var_dump($to_insert_caracteristicas);

	$database->insert("TBL_CUSTOM_METABOOKS_CARACTERISTICAS", $to_insert_caracteristicas);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
}

function Actualizar_Libros_Metabooks($productos_verificar)
{
	global $database, $INSTANCIA;
	$token = getTokenMetabooks();

	foreach ($productos_verificar as $libro_bd) {

		$isbn = $libro_bd['SKU'];
		$id_producto = $libro_bd['ID_PRODUCTO'];


		$cliente = curl_init();
		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS=' . $isbn);
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$cliente,
			CURLOPT_HTTPHEADER,
			array(
				"Authorization: Bearer " . $token,
				"Content-Type: application/json",
				"Accept: application/json",
			)
		);
		curl_setopt($cliente, CURLOPT_HEADER, 0);

		$data = curl_exec($cliente);
		curl_close($cliente);

		$resultados_encontrado = json_decode($data, true);

		if (count($resultados_encontrado['content']) > 0) {
			foreach ($resultados_encontrado['content'] as $key => $value) {
				if ($value['productId'] != "") {
					$to_update = [
						"SKU" => $isbn,
						"EXISTENCIA_INVENTARIO" => 0,
						"EXISTENCIA_METABOOKS" => 1,
						"ID_PRODUCTO_METABOOKS" => $value['productId']
					];

					$where = ["ID_PRODUCTO" => $id_producto];
					$database->update("TBL_CUSTOM_METABOOKS_LIBROS", $to_update, $where);
					if ($database->error()[1] > 0) {
						$response = ["response" => "error", "message" => $database->error()[2]];
						print_r(json_encode($response));
						die();
					}
					insertar_caracteristicas_Metabooks($id_producto, $value['productId'], $token);
				}
			}
		}
	}

	$response_res = ["Response" => "Success", "message" => "Datos actualizados"];
	print_r(json_encode($response_res));
}

// ================ GET PRODUCTOS-METABOOKS (BUSQUEDA RAPIDA)================= 
$router->map('GET', "$entidad/search/productos/meta", function () {

	$busqueda = urlencode('"' . $_REQUEST["b"] . '"');
	$token = getTokenMetabooks();

	$cliente = curl_init();
	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=' . $busqueda . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);
	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		$response_res = ["Response" => "Success", "message" => "Datos obtenidos"];
		print_r(json_encode($response_res));
		print_r($data);
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_productos_meta");

// ================ GET PRODUCTOS-METABOOKS (BUSQUEDA PALABRAS CLAVE)================= 
$router->map('GET', "$entidad/search/productos/keywords/meta", function () {

	$busqueda = urlencode('"' . $_REQUEST["b"] . '"');
	$token = getTokenMetabooks();

	$cliente = curl_init();
	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=' . $busqueda . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);
	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		print_r(json_encode($data));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_productos_keywords_meta");


// ================ GET PRODUCTOS-METABOOKS (BY ISBN)================= 
$router->map('GET', "$entidad/search/producto/isbn/meta", function () {

	$isbn = $_REQUEST["isbn"];
	$token = getTokenMetabooks();
	$cliente = curl_init();

	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS=' . $isbn . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);

	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		print_r(json_encode($data));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_producto_by_isbn_meta");

// ================ GET PRODUCTOS-METABOOKS (BY TITULO)================= 
$router->map('GET', "$entidad/search/producto/titulo/meta", function () {

	$titulo = urlencode($_REQUEST["titulo"]);
	$autor = urlencode($_REQUEST["autor"]);
	$editorial = urlencode($_REQUEST["editorial"]);
	$token = getTokenMetabooks();

	$ruta = "";

	if ($_REQUEST["titulo"]) {
		$ruta = 'TI=' . $titulo;
		if ($_REQUEST["autor"]) {
			$ruta .= '%20AU=' . $autor;
		}
		if ($_REQUEST["editorial"]) {
			$ruta .= '%20VL=' . $editorial;
		}
	}

	$cliente = curl_init();

	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=' . $ruta . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);

	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		print_r(json_encode($data));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_producto_by_titulo_meta");

// ================ GET PRODUCTOS-METABOOKS (BY EDITORIAL)================= 
$router->map('GET', "$entidad/search/editorial/meta", function () {

	$editorial = urlencode($_REQUEST["editorial"]);
	$token = getTokenMetabooks();
	$cliente = curl_init();

	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=VL=' . $editorial . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);

	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		print_r(json_encode($data));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_editorial_productos_meta");

// ================ GET PRODUCTOS-METABOOKS (BY AUTOR)================= 
$router->map('GET', "$entidad/search/autor/meta", function () {

	$autor = urlencode($_REQUEST["autor"]);
	$token = getTokenMetabooks();
	$cliente = curl_init();

	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=AU=' . $autor . '&size=250');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);

	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);

	if (count($resultados_encontrado['content']) > 0) {
		print_r(json_encode($data));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_autor_productos_meta");

// ================ GET ALL PRODUCTOS-INVENTARIO IN METABOOKS (BY TITULO-AUTOR) ================= 
$router->map('GET', "$entidad/search/producto/titulo/meta", function () {

	$libros_encontrados = [];

	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$response["data"] = $database->query("SELECT DISTINCT `NOMBRE`, `CARACTERISTICAS` FROM `TBL_INVENTARIO_PRODUCTOS` WHERE `ID_INSTANCIA` = '15' AND `CATEGORIA` = 'Librería' ORDER BY `NOMBRE` LIMIT 20")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$token = getTokenMetabooks();

	foreach ($response["data"] as $libro_bd) {
		$cliente = curl_init();

		//Nombre del libro
		$nombre = urlencode('"' . $libro_bd[0] . '"');

		//Autor del libro
		$caracteristicas = json_decode($libro_bd['CARACTERISTICAS']);
		$autor = urlencode($caracteristicas->AUTOR);

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=TI=' . $nombre . 'AU=' . $autor . '&size=250');
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
		curl_setopt($cliente, CURLOPT_HEADER, 0);

		$data = curl_exec($cliente);
		curl_close($cliente);

		$resultados_encontrado = json_decode($data, true);

		if (count($resultados_encontrado['content']) > 0) {
			array_push($libros_encontrados, $resultados_encontrado['content']);
		}
	}

	if (count($libros_encontrados) > 0) {
		$response_res = ["Response" => "Success", "message" => "Datos obtenidos"];
		print_r(json_encode($response_res));
		print_r(json_encode($libros_encontrados));
	} else {
		$response_res = ["Response" => "Success", "message" => "No se encontraron datos"];
		print_r(json_encode($response_res));
	}
}, $entidad . "get_producto_by_titulo_autor_meta");


// ================ INSERT ALL PRODUCTOS-INVENTARIO (TBL_CUSTOM_METABOOKS_LIBROS) ================= 
$router->map('GET', "$entidad/insert/libros/meta", function () {

	global $database, $INSTANCIA;

	$response["data"] = $database->query("SELECT DISTINCT `SKU`, `ID` FROM `TBL_INVENTARIO_PRODUCTOS` WHERE `ID_INSTANCIA` = '15' AND `CATEGORIA` = 'Librería' ORDER BY `NOMBRE`")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$token = getTokenMetabooks();

	foreach ($response["data"] as $libro_bd) {

		//Nombre del libro
		$isbn = $libro_bd[0];
		//Id del producto
		$id_producto = $libro_bd[1];

		$cliente = curl_init();
		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/products?search=IS=' . $isbn);
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$cliente,
			CURLOPT_HTTPHEADER,
			array(
				"Authorization: Bearer " . $token,
				"Content-Type: application/json",
				"Accept: application/json",
			)
		);
		curl_setopt($cliente, CURLOPT_HEADER, 0);

		$data = curl_exec($cliente);
		curl_close($cliente);

		$resultados_encontrado = json_decode($data, true);

		if (count($resultados_encontrado['content']) > 0) {

			foreach ($resultados_encontrado['content'] as $key => $value) {
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $id_producto,
					"SKU" => $isbn,
					"EXISTENCIA_INVENTARIO" => 0,
					"EXISTENCIA_METABOOKS" => 1,
					"ID_PRODUCTO_METABOOKS" => $value['productId']
				];
			}

			$database->insert("TBL_CUSTOM_METABOOKS_LIBROS", $to_insert);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		} else {
			$to_insert = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $id_producto,
				"SKU" => $isbn,
				"EXISTENCIA_INVENTARIO" => 1,
				"EXISTENCIA_METABOOKS" => 0,
				"ID_PRODUCTO_METABOOKS" => ""
			];

			$database->insert("TBL_CUSTOM_METABOOKS_LIBROS", $to_insert);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
	}

	$response_res = ["Response" => "Success", "message" => "Datos insertados"];
	print_r(json_encode($response_res));
}, $entidad . "insert_producto_meta");


// ================ INSERT ALL CARACTERISTICAS-METABOOKS (TBL_CUSTOM_METABOOKS_CARACTERISTICAS) ================= 
$router->map('GET', "$entidad/insert/caracteristicas/meta", function () {


	global $database, $INSTANCIA;

	$response["data"] = $database->query("SELECT `ID`, `ID_PRODUCTO_METABOOKS` FROM `TBL_CUSTOM_METABOOKS_LIBROS` WHERE `EXISTENCIA_METABOOKS` = '1'")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$token = getTokenMetabooks();

	foreach ($response["data"] as $libro_bd) {

		$cliente = curl_init();
		//ID del libro
		$id_libro = $libro_bd['ID'];
		//ID del libro metabooks
		$id_libro_metabooks = $libro_bd['ID_PRODUCTO_METABOOKS'];

		curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/product/' . $id_libro_metabooks);
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$cliente,
			CURLOPT_HTTPHEADER,
			array(
				"Authorization: Bearer " . $token,
				"Content-Type: application/json",
				"Accept: application/json",
			)
		);
		curl_setopt($cliente, CURLOPT_HEADER, 0);
		$data = curl_exec($cliente);
		curl_close($cliente);

		$resultados_encontrado = json_decode($data, true);

		if (count($resultados_encontrado) > 0) {

			$palabras_clave = [];
			foreach ($resultados_encontrado['subjects'] as $palabra) {
				if (!$palabra['subjectHeadingText'] == null) {
					array_push($palabras_clave, $palabra['subjectHeadingText']);
				}
			}

			$colecciones = [];
			foreach ($resultados_encontrado['collections'] as $coleccion) {
				array_push($colecciones, $coleccion['title']);
			}

			$idiomas = [];
			foreach ($resultados_encontrado['languages'] as $idioma) {
				array_push($idiomas, $idioma['languageCode']);
			}

			$descripciones = [];
			foreach ($resultados_encontrado['textContents'] as $descripcion) {
				array_push($descripciones, $descripcion['text']);
			}



			$to_insert_caracteristicas = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_LIBRO_LOCACION" => $id_libro,
				"GTIN" => $resultados_encontrado['identifiers'][1]['idValue'],
				"ESTADO_DE_DISPONIBILIDAD" => $resultados_encontrado['productAvailability'],
				"EDITORIAL" => $resultados_encontrado['publishers'][0]['adbName'],
				"ID_EDITORIAL" => $resultados_encontrado['publishers'][0]['idValue'],
				"AUTOR" => json_encode($resultados_encontrado['contributors']),
				"TITULO" => $resultados_encontrado['titles'][0]['title'],
				"IDIOMAS_DEL_PRODUCTO" => json_encode($idiomas),
				"FECHA_DE_PUBLICACION" => $resultados_encontrado['publicationDate'],
				"TIPO_DE_PRODUCTO" => $resultados_encontrado['productType'],
				"PRECIO" => $resultados_encontrado['prices'][0]['priceAmount'],
				"PALABRAS_CLAVE" => json_encode($palabras_clave),
				"SINOPSIS" => json_encode($descripciones),
				"CUBIERTA" => $resultados_encontrado['supportingResources'][0]['exportedLink'],
				"CLASIFICACION_SEGUN_TEMA" => json_encode($colecciones),
				"SUBTITULO" => $resultados_encontrado['titles'][0]['subtitle'],
				"NUMERO_DE_EDICION" => $resultados_encontrado['edition']['editionNumber'],
				"FECHA_MODIFICACION" => $resultados_encontrado['lastModificationDate'],
				"NUMERO_DE_PAGINAS" => $resultados_encontrado['extent']['mainContentPageCount'],
				"ALTURA" => $resultados_encontrado['form']['height'],
				"ANCHO" => $resultados_encontrado['form']['width'],
				"PRODUNDIDAD" => $resultados_encontrado['form']['thickness'],
				"PESO" => $resultados_encontrado['form']['weight'],
				"PAIS_DE_ORIGEN" => $resultados_encontrado['countryOfManufacture'],
				"TIPO_DE_PRODUCTO_DETALLADO" => json_encode($resultados_encontrado['form']['productFormDetail']),
				"PREFIJO_ISBN" => json_encode($resultados_encontrado['publisherData']['isbnPrefixes']),
				"CIUDAD" => $resultados_encontrado['publicationCity'][0]
			];


			$database->insert("TBL_CUSTOM_METABOOKS_CARACTERISTICAS", $to_insert_caracteristicas);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
	}

	$response_res = ["Response" => "Success", "message" => "Datos insertados"];
	print_r(json_encode($response_res));
}, $entidad . "insert_caracteristicas_meta");


// ================  GET ALL PRODUCTS FILTRADO WITH METABOOKS ================= 
$router->map('GET', "$entidad/productos/filtrado/", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$categoria = $_REQUEST["categoria"];
	$proveedor = $_REQUEST["proveedor"];
	$editorial = $_REQUEST["editorial"];
	$buscar = $_REQUEST["buscar"];
	$orden_fecha = $_REQUEST["orden_fecha"];


	if ($_REQUEST["categoria"] != "") {
		$where_categoria = " AND CATEGORIA = '$categoria'";
		$where .= $where_categoria;
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] != "") {
		$where_proveedor_edit = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '"%\' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"' . $editorial . '"%\' ';
		$where .= $where_proveedor_edit;
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] == "") {
		$where_proveedor = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '"%\'';
		$where .= $where_proveedor;
	}
	if ($_REQUEST["editorial"] != "" && $_REQUEST["proveedor"] == "") {

		$where_editorial = ' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"' . $editorial . '"%\'';
		$where .= $where_editorial;
	}
	if ($_REQUEST["buscar"] != "") {
		$where_buscar = " AND (CATEGORIA LIKE '%$buscar%' OR TBL_CUSTOM_METABOOKS_LIBROS.SKU LIKE '%$buscar%' OR DESCRIPCION LIKE '%$buscar%' OR NOMBRE LIKE '%$buscar%' OR CARACTERISTICAS LIKE '%$buscar%') ";
		$where .= $where_buscar;
	}
	if ($_REQUEST["orden_fecha"] != "") {
		$where_fecha = " ORDER BY TBL_INVENTARIO_PRODUCTOS.FECHA_CREACION $orden_fecha";
		$where .= $where_fecha;
	}
	if ($_REQUEST["orden_nombre"] != "") {
		$where_nombre = " ORDER BY TBL_INVENTARIO_PRODUCTOS.NOMBRE $orden_nombre";
		$where .= $where_nombre;
	}
	if ($_REQUEST["orden_existencias"] != "") {
		$where_existencias = " ORDER BY TBL_INVENTARIO_EXISTENCIAS.CANTIDAD $orden_existencias";
		$where .= $where_existencias;
	}

	$response["data"] = $database->query("SELECT
				
				TBL_INVENTARIO_PRODUCTOS.ID,
				IMAGEN,
				TBL_INVENTARIO_PRODUCTOS.SKU,
				NOMBRE,
				CONTABLE,
				CARACTERISTICAS,
				LIMITE,
				ACTIVO,
				BORRADOR,
				TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO,
				TITULO,
				GTIN,
				EDITORIAL,
				AUTOR,
				EXISTENCIA_INVENTARIO,
				EXISTENCIA_METABOOKS,
				ID_PRODUCTO_METABOOKS,
				TBL_INVENTARIO_PRODUCTOS.PRECIO_SUGERIDO,
				TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION,
				CANTIDAD,
				CATEGORIA
			FROM TBL_INVENTARIO_PRODUCTOS
			LEFT JOIN TBL_CUSTOM_METABOOKS_LIBROS ON TBL_INVENTARIO_PRODUCTOS.ID=TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO
			LEFT JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO=TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO
			LEFT JOIN TBL_CUSTOM_METABOOKS_CARACTERISTICAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID=TBL_CUSTOM_METABOOKS_CARACTERISTICAS.ID_LIBRO_LOCACION
			WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA $where")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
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

	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_filtrado_eldesastre");

// ================  GET SINGLE PRODUCTOO (VISTA MULTISUCURSAL) WITH METABOOKS ================= 
$router->map('GET', "$entidad/productoo/metabooks", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$id_producto = $_REQUEST["id"];

	$response["data"] = $database->query("SELECT
				TBL_INVENTARIO_PRODUCTOS.ID,
				IMAGEN,
				TBL_INVENTARIO_PRODUCTOS.SKU,
				NOMBRE,
				CONTABLE,
				CARACTERISTICAS,
				TIPO_CATEGORIA,
				LIMITE,
				ACTIVO,
				BORRADOR,
				TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO,
				TITULO,
				ACCESO_DIRECTO_INV,
				GTIN,
				EDITORIAL,
				AUTOR,
				EXISTENCIA_INVENTARIO,
				EXISTENCIA_METABOOKS,
				ID_PRODUCTO_METABOOKS,
				TBL_INVENTARIO_PRODUCTOS.PRECIO_SUGERIDO,
				TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION,
				CANTIDAD,
				CATEGORIA,
				SINOPSIS
			FROM TBL_INVENTARIO_PRODUCTOS
			LEFT JOIN TBL_CUSTOM_METABOOKS_LIBROS ON TBL_INVENTARIO_PRODUCTOS.ID=TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO
			LEFT JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO=TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO
			LEFT JOIN TBL_CUSTOM_METABOOKS_CARACTERISTICAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID=TBL_CUSTOM_METABOOKS_CARACTERISTICAS.ID_LIBRO_LOCACION
			WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA AND TBL_INVENTARIO_PRODUCTOS.ID = $id_producto")->fetchAll();

	// $autores = $response["data"][0]['AUTOR'];

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "get_inventario_productoo_metabooks");

// ================  UPDATE PRODUCTOS ALL INVENTARIO METABOOKS ================= 
$router->map('GET', "$entidad/update/productos/inventario/metabooks", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$libros_meta_no_encontrados = $database->query("SELECT DISTINCT
			TBL_CUSTOM_METABOOKS_LIBROS.SKU,
			TBL_CUSTOM_METABOOKS_LIBROS.ID_PRODUCTO
		FROM TBL_CUSTOM_METABOOKS_LIBROS
		WHERE ID_INSTANCIA = 15 AND SKU != '' AND EXISTENCIA_METABOOKS = 0")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	Actualizar_Libros_Metabooks($libros_meta_no_encontrados);
}, $entidad . "update_inventario_metabooks");

// ================  UPDATE PRODUCTOS RECIEN AGREGADOS INVENTARIO METABOOKS ================= 
$router->map('GET', "$entidad/update/productos/recienAgregados/metabooks", function () {
	global $INSTANCIA, $database;

	$response["data"] = $database->query("SELECT SKU, ID FROM TBL_INVENTARIO_PRODUCTOS WHERE SKU not in (select sku from  TBL_CUSTOM_METABOOKS_LIBROS) and ID_INSTANCIA = 15 and CATEGORIA = 'Libreria' LIMIT 5")->fetchAll();

	insertar_prods_nuevos_en_Metabooks($response["data"]);
}, $entidad . "update_inventario_ra_metabooks");

//============== GET PRODUCTOS (NO METABOOKS) FROM TBL_CUSTOM_METABOOKS_LIBROS ==============
$get_metabooks_productos = new GetDBOperation("TBL_CUSTOM_METABOOKS_LIBROS");
$get_metabooks_productos->columns = ["TBL_INVENTARIO_PRODUCTOS.ID", "NOMBRE", "TBL_INVENTARIO_PRODUCTOS.SKU", "CARACTERISTICAS"];
$get_metabooks_productos->join = ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]];
$get_metabooks_productos->where = ["EXISTENCIA_INVENTARIO" => 1, "ORDER" => ["FECHA_CREACION" => "DESC"]];
$router->map('GET', "$entidad/all/productos/metabooks/", function () {
	global $get_metabooks_productos, $database, $INSTANCIA;
	$response = $get_metabooks_productos->execute();
	print_r(json_encode($response));
}, $entidad . "_get_all_productos_inv_metabooks");

//============== GET PRODUCTOS-METABOOKS FROM TBL_CUSTOM_METABOOKS_LIBROS ==============
$get_metabooks_productos_m = new GetDBOperation("TBL_CUSTOM_METABOOKS_LIBROS");
$get_metabooks_productos_m->columns = ["TBL_CUSTOM_METABOOKS_LIBROS.ID", "TITULO", "GTIN", "EDITORIAL", "AUTOR", "TBL_CUSTOM_METABOOKS_CARACTERISTICAS.FECHA_DE_PUBLICACION"];
$get_metabooks_productos_m->join = ["[><]TBL_CUSTOM_METABOOKS_CARACTERISTICAS" => ["ID" => "ID_LIBRO_LOCACION"], "[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]];
$get_metabooks_productos_m->where = ["EXISTENCIA_METABOOKS" => 1, "ORDER" => ["TBL_INVENTARIO_PRODUCTOS.FECHA_CREACION" => "DESC"]];
$router->map('GET', "$entidad/all/productos/metabooks/caracteristicas/", function () {
	global $get_metabooks_productos_m, $database, $INSTANCIA;
	$response = $get_metabooks_productos_m->execute();
	print_r(json_encode($response));
}, $entidad . "_get_all_productos_caracteristicas_metabooks");

// ================ GET ALL EDITORIALES METABOOKS================= 

$router->map('GET', "$entidad/editoriales/metabooks", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$response["data"] = $database->query("SELECT DISTINCT `EDITORIAL` FROM `TBL_CUSTOM_METABOOKS_CARACTERISTICAS`")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_editoriales_metabooks");

//================  GET ALL PRODUCTS FILTRADO ================= 
$router->map('GET', "$entidad/filtrado/productos/no_metabooks/", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$proveedor = $_REQUEST["proveedor"];
	$editorial = $_REQUEST["editorial"];


	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] != "") {
		$where_proveedor_edit = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '"%\' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"' . $editorial . '"%\' ';
		$where .= $where_proveedor_edit;
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] == "") {
		$where_proveedor = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '"%\'';
		$where .= $where_proveedor;
	}
	if ($_REQUEST["editorial"] != "" && $_REQUEST["proveedor"] == "") {

		$where_editorial = ' AND CARACTERISTICAS LIKE \'%"EDITORIAL":"' . $editorial . '"%\'';
		$where .= $where_editorial;
	}

	$response["data"] = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.SKU, NOMBRE, CARACTERISTICAS
			FROM TBL_CUSTOM_METABOOKS_LIBROS
			INNER JOIN TBL_INVENTARIO_PRODUCTOS ON ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID 
			WHERE EXISTENCIA_INVENTARIO = 1 $where")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "get_productos_filtrado_no_metabooks");

//================  GET ALL PRODUCTS FILTRADO METABOOKS================= 
$router->map('GET', "$entidad/filtrado/productos/metabooks/", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$editorial = $_REQUEST["editorial"];

	if ($_REQUEST["editorial"] != "") {
		$where_editorial = " AND EDITORIAL LIKE '" . $editorial . "%'";
		$where .= $where_editorial;
	}

	$response["data"] = $database->query("SELECT
				TBL_CUSTOM_METABOOKS_LIBROS.ID,
				TITULO, 
				GTIN, 
				EDITORIAL, 
				AUTOR, 
				TBL_CUSTOM_METABOOKS_CARACTERISTICAS.FECHA_DE_PUBLICACION
			FROM TBL_CUSTOM_METABOOKS_LIBROS
			INNER JOIN TBL_INVENTARIO_PRODUCTOS ON ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID
			INNER JOIN TBL_CUSTOM_METABOOKS_CARACTERISTICAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID = ID_LIBRO_LOCACION
			WHERE EXISTENCIA_METABOOKS  = 1 $where")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "get_productos_filtrado_metabooks");

//================  GET ALL PRODUCTS FILTRADO WITH METABOOKS ================= 
$router->map('GET', "$entidad/detalles/producto", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$id_pro = $_REQUEST["id"];

	$response["data"] = $database->query("SELECT 
				TITULO, 
				GTIN, 
				EDITORIAL, 
				AUTOR, 
				PRECIO,
				SINOPSIS,
				PALABRAS_CLAVE,
				NUMERO_DE_PAGINAS,
				ALTURA,
				ANCHO,
				PRODUNDIDAD,
				TBL_CUSTOM_METABOOKS_CARACTERISTICAS.FECHA_DE_PUBLICACION
			FROM TBL_CUSTOM_METABOOKS_LIBROS
			INNER JOIN TBL_INVENTARIO_PRODUCTOS ON ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID 
			INNER JOIN TBL_CUSTOM_METABOOKS_CARACTERISTICAS ON TBL_CUSTOM_METABOOKS_LIBROS.ID = ID_LIBRO_LOCACION
			WHERE ID_LIBRO_LOCACION = $id_pro")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "get_detalles_producto_metabooks");


// ================ GET REMISIONES ================= 
$router->map('GET', "$entidad/remisiones_vendidos/", function () {
	global $getall_remisiones, $database, $INSTANCIA;
	$response['vendidos'] = $database->query("SELECT SUM(D.TOTAL_VENDIDOS) AS VENDIDOS,R.ID, NOMBRE, PROVEEDOR, ID_INSTANCIA,FECHA_CREACION,ADQUISICION,R.ACTIVO, ID_REMISION FROM TBL_CUSTOM_ELDESASTRE_REMISIONES R INNER JOIN TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES D ON R.ID = D.ID_REMISION WHERE R.ACTIVO = 1 GROUP BY ID_REMISION ORDER BY R.FECHA_CREACION DESC")->fetchAll();;
	print_r(json_encode($response));
}, $entidad . "_get_all_remisiones_vendidos");


// ================ GET REMISIONES ================= 
$getall_remisiones = new GetDBOperation("TBL_CUSTOM_ELDESASTRE_REMISIONES");
$getall_remisiones->columns = ["ID", "NUMERO_DOCUMENTO", "NOMBRE", "PROVEEDOR", "ID_INSTANCIA", "FECHA_CREACION", "FECHA_RECEPCION", "FECHA_FIN", "FECHA_CARGADA", "ADQUISICION"];
$getall_remisiones->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "DESC"]];
$router->map('GET', "$entidad/remisiones/", function () {
	global $getall_remisiones, $database, $INSTANCIA;
	$response = $getall_remisiones->execute();
	print_r(json_encode($response));
}, $entidad . "_get_all_remisiones");

// ================ INSERT REMISIONES ================= 
$insert_nombre_proveedor_remision = new InsertDBOperation("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["ID_INSTANCIA", "NUMERO_DOCUMENTO", "FECHA_DOCUMENTO", "FECHA_FIN", "NOMBRE", "PROVEEDOR", "ADQUISICION", "FECHA_RECEPCION", "FECHA_CREACION", "ACTIVO"]);
$insert_nombre_proveedor_remision->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/nombre_proveedor_remision/", function () {
	global $insert_nombre_proveedor_remision, $database, $INSTANCIA;
	$response = $insert_nombre_proveedor_remision->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_nombre_proveedor_remision");
// ================ UPDATE REMISIONES =================
$router->map('PUT', "$entidad/nombre_proveedor_remision/", function () {
	global  $database, $INSTANCIA;
	$json = file_get_contents('php://input');
	$data = json_decode($json, true);

	$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES", [
		"NOMBRE" => $data["NOMBRE"],
		"PROVEEDOR" => $data["PROVEEDOR"],
		"ADQUISICION" => $data["ADQUISICION"],
		"NUMERO_DOCUMENTO" => $data["NUMERO_DOCUMENTO"],
		"FECHA_DOCUMENTO" => $data["FECHA_DOCUMENTO"],
		"FECHA_FIN" => $data["FECHA_FIN"],
		"FECHA_RECEPCION" => $data["FECHA_RECEPCION"],
		"FECHA_CREACION" => $data["FECHA_CREACION"],
	], ["ID" => $data["ID"]]);

	print_r(json_encode($response));
}, $entidad . "_update_nombre_proveedor_remision");

// ================ GET TOKEN DISPONIBLE METABOOKS ================= 
$router->map('GET', "$entidad/get/token/metabooks", function () {
	try {
		$token = getTokenMetabooks();
		print_r($token);
	} catch (Exception $e) {
		print_r($e);
	}
}, $entidad . "get_tokens_meta");


// ================ GET CUBIERTA DESDE METABOOKS ================= 
$router->map('GET', "$entidad/cubierta/producto/meta", function () {

	$id_pro = urlencode($_REQUEST["id_pro"]);
	$token = getTokenMetabooks();

	$cliente = curl_init();
	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/cover/' . $id_pro . '/s');
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
	curl_setopt($cliente, CURLOPT_HEADER, 0);
	$data = curl_exec($cliente);
	curl_close($cliente);

	$response['data'] = base64_encode($data);
	print_r($response['data']);
}, $entidad . "get_cubierta_producto_meta");

// ================ GET CUBIERTA DESDE BD ================= 
$getall_cubierta = new GetDBOperation("TBL_CUSTOM_METABOOKS_CARACTERISTICAS");
$getall_cubierta->columns = ["ARCHIVO_CUBIERTA"];
$getall_cubierta->where = ["ID_LIBRO_LOCACION" => $_REQUEST['id_libro']];
$router->map('GET', "$entidad/cubierta/libro/", function () {
	global $getall_cubierta, $database, $INSTANCIA;
	$response = $getall_cubierta->execute();
	print_r(json_encode($response));
}, $entidad . "_get_cubierta_libro");


// ================ INSERT CUBIERTA METABOOKS ================= 
$router->map('GET', "$entidad/insert/cubierta/producto/meta", function () {

	global $database, $INSTANCIA;
	$token = getTokenMetabooks();

	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$response["data"] = $database->query("SELECT ID, CUBIERTA
			FROM `TBL_CUSTOM_METABOOKS_CARACTERISTICAS` WHERE CUBIERTA != ''")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$cubiertas = array();

	foreach ($response["data"] as $libro) {
		// print_r($libro['CUBIERTA']."\n");

		$cliente = curl_init();
		curl_setopt($cliente, CURLOPT_URL, $libro['CUBIERTA']);
		curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($cliente, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $token));
		curl_setopt($cliente, CURLOPT_HEADER, 0);
		$data = curl_exec($cliente);
		curl_close($cliente);

		if ($data) {
			$url_cover = base64_encode($data);

			$to_update = [
				"ARCHIVO_CUBIERTA" => $url_cover
			];

			$where = ["ID" => $libro['ID']];
			$database->update("TBL_CUSTOM_METABOOKS_CARACTERISTICAS", $to_update, $where);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		} else {
			$response = ["response" => "error", "message" => "Cubierta no disponible"];
			print_r(json_encode($response));
		}
	}

	$response_res = ["Response" => "Success", "message" => "Cubiertas insertadas"];
	print_r(json_encode($response_res));
}, $entidad . "insert_cubierta_producto_meta");
// ============== OBETENER REMISIONES EL-DESASTRE =================
$router->map('GET', "$entidad/remision/", function () {
	global $database, $INSTANCIA;
	$id = $_REQUEST['id'];
	$remision = $database->get(
		"TBL_CUSTOM_ELDESASTRE_REMISIONES",
		"*",
		["ID" => $id, "ACTIVO" => 1]
	);

	$remision_detalles = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.NOMBRE AS title, TBL_INVENTARIO_EXISTENCIAS.CANTIDAD AS CANTIDAD_INVENTARIO, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID AS ID_DETALLES,SKU AS gtin,JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS publisher, JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.AUTOR')) AS AUTOR , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TIPO_COSTO AS tipo_de_costo, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.DESCUENTO AS descuento,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.VAL_COSTO AS valor_de_costo,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CARGADA AS CARGADA,TBL_CUSTOM_ELDESASTRE_REMISIONES.ADQUISICION AS ADQUISICION, TOTAL_VENDIDOS AS VENDIDOS, VENDIDOS_REMISION, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO AS ID_PRODUCTO,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_REMISION AS ID_REMISION, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.DEVUELTOS AS DEVUELTOS,
		TBL_INVENTARIO_EXISTENCIAS.PRECIO AS PRECIO, TBL_INVENTARIO_PRODUCTOS.PRECIO_SUGERIDO AS PRECIO2, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.CANTIDAD_RECIBIDA as cantidad , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID FROM TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES  INNER JOIN TBL_INVENTARIO_PRODUCTOS ON TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID INNER JOIN TBL_CUSTOM_ELDESASTRE_REMISIONES ON TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_REMISION = TBL_CUSTOM_ELDESASTRE_REMISIONES.ID  INNER JOIN TBL_INVENTARIO_EXISTENCIAS ON  TBL_INVENTARIO_PRODUCTOS.ID = TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO  WHERE ID_REMISION = $id AND TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO = 1 AND TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION = 1")->fetchAll();
	foreach ($remision_detalles as $key => $value) {
		$remision_detalles[$key]['contributors'][0]['firstName'] = $value['AUTOR'];
		$remision_detalles[$key]['contributors'][0]['lastName'] = "";
	}
	$variable = $database->error();
	$response["remision"] = $remision;
	$response["last"] = $database->last();
	$response["remision_detalles"] = $remision_detalles;
	print_r(json_encode($response));
}, $entidad . "_remision");

// ============== ELIMINAR REMISIONES EL-DESASTRE =================
$router->map('PUT', "$entidad/eliminar/remision/", function () {
	global  $database, $INSTANCIA;
	$json = file_get_contents('php://input');
	$datas = json_decode($json, true);

	$remisiones_detalles = $datas["remisiones_detalles"];

	$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES", [
		"ACTIVO" => 0,
	], ["ID" => $datas["remision"]["ID"]]);
	var_dump($database->last());
	var_dump($database->error());

	foreach ($remisiones_detalles as $data) {
		// Actualizamos la remisión con borrado lógico

		$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", [
			"ACTIVO" => 0,
		], ["ID" => $data["ID"]]);

		if ($data['CARGADA'] == 1) {
			$database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD[-]" => $data['cantidad']], ["ID_PRODUCTO" => $data['ID_PRODUCTO'], "ACTIVO" => 1]);

			//$response["last"]  = $database->last();
			// $cantidad=$database->select("TBL_INVENTARIO_EXISTENCIAS",["CANTIDAD"],["ID_PRODUCTO" => $data['ID_PRODUCTO']]);
			// if($cantidad<=0){
			// 	$database->update("TBL_INVENTARIO_PRODUCTOS",["ACTIVO" => 0],["ID" => $data['ID_PRODUCTO']]);
			// 	$response["last"]  = $database->last();
			// }
		}
	}
	print_r(json_encode($response));
}, $entidad . "eliminar_remision");

// =============== OBETENER REMISION EL-DESASTRE =================
$router->map('GET', "$entidad/remision_detalle/", function () {
	global $database, $INSTANCIA;
	$id = $_REQUEST['id'];
	//$remision = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES", "*", ["ID" => $id]);
	$remision_detalles = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.ID AS idl, NOMBRE AS title,SKU AS gtin,JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS publisher, JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.AUTOR')) AS AUTOR ,TOTAL_VENDIDOS AS vendidos ,PRECIO_SUGERIDO AS precio , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TIPO_COSTO AS tipo_de_costo, TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.DESCUENTO AS descuento,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.VAL_COSTO AS valor_de_costo,  CANTIDAD_RECIBIDA as cantidad , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID FROM TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES  INNER JOIN TBL_INVENTARIO_PRODUCTOS ON TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID INNER JOIN TBL_INVENTARIO_EXISTENCIAS ON  TBL_INVENTARIO_PRODUCTOS.ID = TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO  WHERE TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID = $id AND TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO = 1 AND TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION = 1")->fetchAll();
	foreach ($remision_detalles as $key => $value) {
		$remision_detalles[$key]['contributors'][0]['firstName'] = $value['AUTOR'];
		$remision_detalles[$key]['contributors'][0]['lastName'] = "";
	}
	$response["remision_detalles"] = $remision_detalles;
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_remision_detalle");

// ============== INSERT REMISIONES EL-DESASTRE =================
$router->map('POST', "$entidad/remision/producto/", function () {
	global $database, $INSTANCIA;
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	//var_dump($data);
	$validar = $database->has("TBL_INVENTARIO_PRODUCTOS", ["SKU" => $data['gtin']]);
	if (!$validar) {
		$editorial = $data['publisher'];
		$autor = trim($data['contributors'][0]['firstName'] . " " . $data['contributors'][0]['lastName']);
		$caracteristicas->EDITORIAL = $editorial;
		$caracteristicas->AUTOR = $autor;
		$caracteristicas->PROVEEDOR = $data['PROVEEDOR'];
		$caracteristicas = json_encode($caracteristicas);
		//var_dump($caracteristicas);


		$database->insert(
			"TBL_INVENTARIO_PRODUCTOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"CATEGORIA" => 	'Librería',
				"SKU" => $data['gtin'],
				"NOMBRE" => $data['title'],
				"PRECIO_SUGERIDO"  => 0,
				"CARACTERISTICAS" => $caracteristicas
			]
		);
		$id_producto = $database->id();
	} else {
		$id_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["SKU" => $data['gtin']]);
	}
	$validar2 = $database->has("TBL_INVENTARIO_EXISTENCIAS", ["ID_PRODUCTO" => $id_producto]);
	if (!$validar2) {
		$database->insert(
			"TBL_INVENTARIO_EXISTENCIAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $id_producto,
				"ID_UBICACION" => 1,
				"CANTIDAD" => 0,
				"PRECIO" => 0,
			]
		);
	}
	$database->insert(
		"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
		[
			"ID_REMISION" => $data['ID_REMISION'],
			"ID_PRODUCTO" => $id_producto
		]
	);
	$response = ["response" => "success", "message" => "Producto insertado"];
	print_r(json_encode($response));
}, $entidad . "_insert_remision");
// ================ DELETE REMISION "EL DESASTRE"  =================
$router->map('DELETE', "$entidad/remision_detalle/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$id = $_REQUEST["id"];
	$validarCargada = $database->has("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["ID" => $id, "CARGADA" => 1]);
	$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["ACTIVO" => 0], ["ID" => $id]);
	if ($validarCargada) {
		$CANTIDAD_RECIBIDA = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "CANTIDAD_RECIBIDA", ["ID" => $id]);
		$TOTAL_VENDIDOS = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "TOTAL_VENDIDOS", ["ID" => $id]);
		$id_producto = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "ID_PRODUCTO", ["ID" => $id]);
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_PRODUCTO" => $id_producto, "ID_UBICACION" => 1]);
		$diferencia = intval($CANTIDAD_RECIBIDA) - intval($TOTAL_VENDIDOS);
		$cantidad = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_PRODUCTO" => $id_producto]);
		$diferencia = $cantidad - $diferencia;
		$database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD" => $diferencia], ["ID_PRODUCTO" => $id_producto, "ID_UBICACION" => 1]);
		$response["last"] = $database->last();
		//insert bitacora
		$database->insert(
			"TBL_INVENTARIO_BITACORA",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => 1,
				"ID_PRODUCTO" => $id_producto,
				"NOMBRE_PRODUCTO" => $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", ["ID" => $id_producto]),
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cantidad,
				"CANTIDAD_NUEVA" => $diferencia,
				"CONCEPTO" => "Remisión eliminada",
				"USUARIO_ACTUALIZACION" => $USUARIO
			]
		);
	}
	//$response["last2"]  = $database->last();
	print_r(json_encode($response));
}, $entidad . "delete_inventario_remision");
// ================ UPDATE REMISION "EL DESASTRE"  =================
$router->map('PUT', "$entidad/remision_detalle/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidoss"];
	$id = $_REQUEST["id"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	$id_producto = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "ID_PRODUCTO", ["ID" => $id]);
	$cantidad = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "CANTIDAD_RECIBIDA", ["ID" => $id]);
	//convertir a entero 

	/* $diferencia = intval($data['CANTIDAD']) - intval($cantidad);
		if($diferencia != 0) {
			$cantidad_producto = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_PRODUCTO"=>$id_producto, "ID_UBICACION"=>1]);
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_PRODUCTO"=>$id_producto, "ID_UBICACION"=>1]);
			$cantidad_difetencia = $cantidad_producto + $diferencia;
			$database -> insert("TBL_INVENTARIO_BITACORA",
			 [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => 1,
				"ID_PRODUCTO" => $id_producto,
				"NOMBRE_PRODUCTO" => $data['NOMBRE'],
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cantidad_producto,
				"CANTIDAD_NUEVA" => $cantidad_difetencia,
				"CONCEPTO" => "Remisión",
				"USUARIO_ACTUALIZACION" => $USUARIO,
			 ]);
			 //actualizar existencia
			 $database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD"=>$cantidad_difetencia], ["ID_PRODUCTO"=>$id_producto, "ID_UBICACION"=>1]);
		} */
	$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["CANTIDAD_RECIBIDA" => $data['CANTIDAD'], "TIPO_COSTO" => $data['TIPO_COSTO'], "VAL_COSTO" => $data["VALOR_COSTO"], "DESCUENTO" => $data['VALOR_COSTO']], ["ID" => $id]);
	$response["last"]  = $database->last();
	$database->update("TBL_INVENTARIO_EXISTENCIAS", ["PRECIO"=>$data['PRECIO'], "TIPO_COSTO" => $data['TIPO_COSTO'],"VAL_COSTO" => $data["VALOR_COSTO"], "ADQUISICION" => $data["ADQUISICION"]], ["ID_PRODUCTO"=>$id_producto, "ID_UBICACION"=>1]);
	$caracteristicas->AUTOR = $data['AUTOR'];
	$caracteristicas->EDITORIAL = $data['EDITORIAL'];
	$caracteristicas->PROVEEDOR = $data['PROVEEDOR'];
	$database->update("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE" => $data['NOMBRE'], "SKU" => $data['SKU'], "CARACTERISTICAS" => json_encode($caracteristicas), "PRECIO_SUGERIDO" => $data['PRECIO']], ["ID" => $id_producto]);
	$response["last3"]  = $database->last();
	print_r(json_encode($response));
}, $entidad . "update_inventario_remision");
// ================ UPDATE VENDIDOS "EL DESASTRE"  =================
$router->map('PUT', "$entidad/remision_vendidos/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success"];
	$id = $_REQUEST["id"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["TOTAL_VENDIDOS[+]" => $data['TOTAL_VENDIDOS']], ["ID" => $id]);
	$response = $database->last();
	print_r(json_encode($response));
}, $entidad . "update_inventario_remision_vendidos");
// ================ INSERT EXISTECNIAS "EL DESASTRE"  =================
$router->map('POST', "$entidad/remision_exis/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$json = file_get_contents("php://input");
	$datas = json_decode($json, true);
	foreach ($datas as $data) {
		//validar carga
		$validar = $database->get("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", "CARGADA", ["ID" => $data['ID_DETALLES']]);
		if ($validar == 0) {
			$database->update("TBL_INVENTARIO_PRODUCTOS", ["ACTIVO" => 1, "ARCHIVADO" => 0], ["ID" => $data['ID_PRODUCTO']]);
			$response["last"]  = $database->last();
			$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", ["ID" => $data['ID_PRODUCTO']]);
			$existencias = $database->get("TBL_INVENTARIO_EXISTENCIAS", "*", ["ID_PRODUCTO" => $data['ID_PRODUCTO'], "ID_UBICACION" => 1]);

			$sumaExistencias = $existencias['CANTIDAD'] + $data['cantidad'];
			$database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD" => $sumaExistencias, "PRECIO" => $data["PRECIO2"]], ["ID_PRODUCTO" => $data['ID_PRODUCTO'],"ID_UBICACION" => 1]);
			$response["last"]  = $database->last();

			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", ["id"], ["ID_PRODUCTO" => $data['ID_PRODUCTO']]);
			//insert bitacora
			$database->insert(
				"TBL_INVENTARIO_BITACORA",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_UBICACION" => 1,
					"ID_PRODUCTO" => $data['ID_PRODUCTO'],
					"NOMBRE_PRODUCTO" => $nombre,
					"ID_EXISTENCIA" => $id_existencia['id'],
					"CANTIDAD_ANTERIOR" => $existencias['CANTIDAD'],
					"CANTIDAD_NUEVA" => $sumaExistencias,
					"CONCEPTO" => "Producto nuevo por remisión",
					"USUARIO_ACTUALIZACION" => $USUARIO,
				]
			);
			$response["last"]  = $database->last();
			$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["CARGADA" => 1], ["ID" => $data['ID_DETALLES']]);
			$fecha_actual = date('Y-m-d'); //Obtiene la fecha actual en formato yyyy-mm-dd
			$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES", ["FECHA_CARGADA" => $fecha_actual], ["ID" => $data['ID_REMISION']]);
		}
	}
	$response["last3"]  = $database->last();
	print_r(json_encode($response));
}, $entidad . "remision_exis");
// ================ INSERT REMISION "EL DESASTRE"  =================
$router->map('POST', "$entidad/remision_detalle/", function () {
	global $database, $INSTANCIA, $USUARIO;
	//$response = ["response"=>"success", "message"=>"Datos obtenidos"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	$validar = $database->get("TBL_INVENTARIO_PRODUCTOS", "*", ["SKU" => $data['SKU'], "ID_INSTANCIA" => $INSTANCIA]);
	$id = $validar['ID'];
	if ($validar) {
		$caracteristicas = new stdClass();
		$caracteristicas->AUTOR = $data['AUTOR'];
		$caracteristicas->EDITORIAL = $data['EDITORIAL'];
		$caracteristicas->PROVEEDOR = $data['PROVEEDOR'];
		$database->update(
			"TBL_INVENTARIO_PRODUCTOS",
			[
				"CATEGORIA" => 'Librería',
				"NOMBRE" => $data['NOMBRE'],
				"PRECIO_SUGERIDO" => $data['PRECIO'],
				"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE),
			],
			["ID" => $validar['ID']]
		);
		$database->update(
			"TBL_INVENTARIO_EXISTENCIAS",
			["TIPO_COSTO" => $data['TIPO_COSTO'], "VAL_COSTO" => $data['VALOR_COSTO']],
			["ID_PRODUCTO" => $validar['ID']]
		);
	} else {
		$caracteristicas = new stdClass();
		$caracteristicas->AUTOR = $data['AUTOR'];
		$caracteristicas->EDITORIAL = $data['EDITORIAL'];
		$caracteristicas->PROVEEDOR = $data['PROVEEDOR'];
		$database->insert(
			"TBL_INVENTARIO_PRODUCTOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"CATEGORIA" => 'Librería',
				"NOMBRE" => $data['NOMBRE'],
				"SKU" => $data['SKU'],
				"ACTIVO" => 0,
				"ARCHIVADO" => 1,
				"PRECIO_SUGERIDO" => $data['PRECIO'],
				"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE),
			]
		);
		$id = $database->id();
	}
	$validar_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "*", ["ID_PRODUCTO" => $validar['ID']]);
	if ($validar_existencia) {
		$database->update(
			"TBL_INVENTARIO_EXISTENCIAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"PRECIO" => $data['PRECIO'],
				"ADQUISICION" =>  $data['ADQUISICION'],
				"TIPO_COSTO" => $data['TIPO_COSTO'],
				"VAL_COSTO" => $data['VALOR_COSTO'],
				"USUARIO_CREACION" => $USUARIO
			],
			/* temporalmente se hardcodeo la variable en caso de que el futuro agreguen un selector de ID_UBICACION */
			["ID_PRODUCTO" => $validar['ID'],"ID_UBICACION" => 1]
		);
		$response = $database;
	} else {
		$database->insert(
			"TBL_INVENTARIO_EXISTENCIAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $id,
				"ID_UBICACION" => 1,
				"CANTIDAD" => 0,
				"PRECIO" => $data['PRECIO'],
				"ADQUISICION" =>  $data['ADQUISICION'],
				"TIPO_COSTO" => $data['TIPO_COSTO'],
				"VAL_COSTO" => $data['VALOR_COSTO'],
				"USUARIO_CREACION" => $USUARIO,
				"USUARIO_ACTUALIZACION" => $USUARIO
			]
		);
		$response = $database;
	}
	//INSERT DETALLE
	$database->insert(
		"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
		[
			"ID_REMISION" => $data['ID_REMISION'],
			"ID_PRODUCTO" => $id,
			"CANTIDAD_RECIBIDA" => $data['CANTIDAD'],
			"TIPO_COSTO" => $data['TIPO_COSTO'],
			"VAL_COSTO" => $data['VALOR_COSTO'],
			"CARGADA" => $data['CARGADA'],
			"DESCUENTO" => $data['VALOR_COSTO'],
		]
	);


	print_r(json_encode($response));
}, $entidad . "remision_detalle");
// ================ POST CORTE "EL DESASTRE"  =================
$router->map('POST', "$entidad/corte/", function () {
	global $database, $INSTANCIA, $USUARIO, $id_corte;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	if ($data[0]['cantidad']) {

		$database->action(function ($database) use ($USUARIO, $data, &$id_corte, &$response) {
			//INSERTA EL CORTE
			$database->insert(
				"TBL_CUSTOM_ELDESASTRE_CORTES",
				[
					"NOMBRE" => "Placeholder corte",
					"ID_REMISION" => $data[0]['ID_REMISION'],
					"FECHA" => date('Y-m-d H:i:s'),
					"ARCHIVO" => "",
					"ESTATUS" => "Corte",
					"USUARIO_CREACION" => $USUARIO,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "Error al insertar el corte.", "error" => $database->error()[2], "last" => $database->last()];
				return false;
			}

			$id_corte = $database->id();
			foreach ($data as $dat) {

				//INSERTA LAS EXISTENCIAS DEL CORTE
				$database->insert(
					"TBL_CUSTOM_ELDESASTRE_CORTES_DETALLES",
					[
						"CANTIDAD_CORTE" => $dat['VENDIDOS'],
						"REGRESADOS" => 0,
						"ID_CORTE" => $id_corte,
						"ID_PRODUCTOS" => $dat['ID_PRODUCTO'],
						"ID_REMISIONES_DETALLES" => $dat['ID_DETALLES'],
						"TIPO_COSTO" => $dat['tipo_de_costo'],
						"VAL_COSTO" => $dat['valor_de_costo'],
						"ACTIVO" => 1
					]
				);
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "Error al insertar el detalle de un corte.", "error" => $database->error()[2], "last" => $database->last()];
					return false;
				}

				//REGRESA LOS VENDIDOS DE LOS DETALLES DE LA REMISION A 0
				$database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", ["VENDIDOS_REMISION[-]" => $dat['VENDIDOS']], ["ID" => $dat['ID_DETALLES']]);
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "Error al actualizar los detalles de la remisión.", "error" => $database->error()[2], "last" => $database->last()];
					return false;
				}
			}
		});
	} else {
		//INSERT PRODUCTO
		/* $database->insert("TBL_CUSTOM_ELDESASTRE_CORTES",
			[
				"NOMBRE"=> $data['NOMBRE'],
				"ID_REMISION" => $data['ID_REMISIONs'],
				"FECHA" => date('Y-m-d H:i:s'),
				"COMENTARIOS" => "",
				"ESTATUS" => "",
				"USUARIO_CREACION" => $USUARIO,
			]); */

		$id_corte = $database->id();
		//INSERT EXISTENCIA
		/* $database->insert("TBL_CUSTOM_ELDESASTRE_CORTES_DETALLES",
			[	
				"CANTIDAD_CORTE" => ($dat['VENDIDOS']-"CANTIDAD_CORTE"),
				"REGRESADOS"=> 0,
				"ID_CORTE" => $id_corte,
				"ID_PRODUCTOS" => $data['ID_PRODUCTOS'],
				"ID_REMISIONES_DETALLES"=> $data['ID'],
				"TIPO_COSTO" => $data['TIPO_COSTO'],
				"VAL_COSTO" => $data['VALOR_COSTO'],
				"ACTIVO"=> 1
			]); */
	}
	//var_dump(($data[0]['cantidad']));
	print_r(json_encode($response));
}, $entidad . "corte");


// ================ GET REMISIONES BASE A DETALLE "EL DESASTRE"  =================
$router->map('GET', "$entidad/remisione/", function () {
	global $database, $INSTANCIA;
	$id = $_REQUEST['id'];
	$remision = $database->get('TBL_CUSTOM_ELDESASTRE_REMISIONES', ["[><]TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES" => ["ID" => "ID_REMISION"]], '*', ["TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID" => $id]);

	$remision_detalles = $database->query("SELECT NOMBRE AS title,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID AS ID_DETALLES,SKU AS gtin,JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS publisher, JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.AUTOR')) AS AUTOR , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.TIPO_COSTO AS tipo_de_costo,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.VAL_COSTO AS valor_de_costo, TOTAL_VENDIDOS AS VENDIDOS,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO AS ID_PRODUCTO,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_REMISION AS ID_REMISION,
	TBL_INVENTARIO_EXISTENCIAS.PRECIO AS PRECIO,CANTIDAD_RECIBIDA as cantidad , TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID FROM TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES  INNER JOIN TBL_INVENTARIO_PRODUCTOS ON TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID_PRODUCTO = TBL_INVENTARIO_PRODUCTOS.ID INNER JOIN TBL_INVENTARIO_EXISTENCIAS ON  TBL_INVENTARIO_PRODUCTOS.ID = TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO  WHERE TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID = $id AND TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ACTIVO = 1")->fetchAll();
	foreach ($remision_detalles as $key => $value) {
		$remision_detalles[$key]['contributors'][0]['firstName'] = $value['AUTOR'];
		$remision_detalles[$key]['contributors'][0]['lastName'] = "";
	}
	//$variable = $database->last();
	$response["remision"] = $remision;
	$response["remision_detalles"] = $remision_detalles;
	print_r(json_encode($response));
}, $entidad . "_remisione");
// ================ POST Fin_Remision "EL DESASTRE"  =================
$router->map('POST', "$entidad/finRemision/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$json = file_get_contents("php://input");
	$datas = json_decode($json, true);
	$database->insert(
		"TBL_CUSTOM_ELDESASTRE_CORTES",
		[
			"NOMBRE" => "placeholder corte",
			"ID_REMISION" => $datas[0]['ID_REMISION'],
			"FECHA" => date('Y-m-d H:i:s'),
			"ARCHIVO" => "",
			"ESTATUS" => "Devolucion",
			"USUARIO_CREACION" => $USUARIO,
		]
	);
	foreach ($datas as $data) {
		//validar
		$ecommerce = $database->has("TBL_ECOMMERCE_PRODUCTOS", ["SKU" => $data["gtin"]]);
		$inventario = $database->has("TBL_INVENTARIO_EXISTENCIAS", ["ID_PRODUCTO" => $data["ID_PRODUCTO"]]);
		$variable = $database->last();



		$id_corte = $database->id();
		//caso 1
		if (!$ecommerce && !$inventario) {
			$database->insert(
				"TBL_ECOMMERCE_PRODUCTOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $data['title'],
					"IMAGEN" => "",
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $data['PRECIO'],
					"SKU" => $data['gtin'],
					"EXISTENCIAS" => $data['ecommerce'],
					"PRECIO_FLOAT" => $data['PRECIO'],
					"DESCRIPCION" => "",
					"PERMALINK" => $data['title'],
					"ETIQUETAS" => "Librería"
				]
			);

			$database->insert(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $data['ID_PRODUCTO'],
					"ID_UBICACION" => 1,
					"CANTIDAD" => $data['totales'],
					"PRECIO" => $data['PRECIO'],
					"TIPO_COSTO" => $data['tipo_de_costo'],
					"VAL_COSTO" => $data['valor_de_costo'],
				]
			);

			//$variable = $database->last();
			//$variable = $database->error();
		}
		//caso 2
		elseif (!$inventario && $ecommerce) {
			$database->insert(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $data['ID_PRODUCTO'],
					"ID_UBICACION" => 1,
					"CANTIDAD" => $data['totales'],
					"PRECIO" => $data['PRECIO'],
					"TIPO_COSTO" => $data['tipo_de_costo'],
					"VAL_COSTO" => $data['valor_de_costo'],
				]
			);
			$database->update(
				"TBL_ECOMMERCE_PRODUCTOS",
				[
					"EXISTENCIAS[+]" => $data['ecommerce']
				],
				["SKU" => $data["gtin"]]
			);
		}
		//caso 3
		elseif ($inventario && !$ecommerce) {
			$database->insert(
				"TBL_ECOMMERCE_PRODUCTOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $data['title'],
					"IMAGEN" => "",
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $data['PRECIO'],
					"SKU" => $data['gtin'],
					"EXISTENCIAS" => $data['ecommerce'],
					"PRECIO_FLOAT" => $data['PRECIO'],
					"DESCRIPCION" => "",
					"PERMALINK" => $data['title'],
					"ETIQUETAS" => "Librería"
				]
			);
			$database->update(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"CANTIDAD[-]" => $data['totales']
				],
				["ID_PRODUCTO" => $data["ID_PRODUCTO"]]
			);
		}
		//caso 4
		elseif ($inventario && $ecommerce) {
			$database->update(
				"TBL_ECOMMERCE_PRODUCTOS",
				[
					"EXISTENCIAS[+]" => $data['ecommerce']
				],
				["SKU" => $data["gtin"]]
			);
			$database->update(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"CANTIDAD[-]" => $data['totales']
				],
				["ID_PRODUCTO" => $data["ID_PRODUCTO"]]
			);
		}
		//Siempre insertar en corte 
		$database->insert(
			"TBL_CUSTOM_ELDESASTRE_CORTES_DETALLES",
			[
				"CANTIDAD_CORTE" => ($data['VENDIDOS']),
				"REGRESADOS" => ($data['cantidad'] - $data['VENDIDOS']),
				"ID_CORTE" => $id_corte,
				"ID_PRODUCTOS" => $data['ID_PRODUCTO'],
				"ID_REMISIONES_DETALLES" => $data['ID_DETALLES'],
				"TIPO_COSTO" => $data['tipo_de_costo'],
				"VAL_COSTO" => $data['valor_de_costo'],
				"ACTIVO" => 1
			]
		);

		// Actualizar el campo "DEVUELTOS" de la tabla de TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES
		$database->update(
			"TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES",
			[
				"DEVUELTOS[+]" => $data['totales'],
			],
			[
				"ID" => $data['ID_DETALLES'],
				"ACTIVO" => 1
			]
		);

		//Insertar siempre la devolución en la Bítacora con el concepto de "Devolución a proveedor"
		$existencia = $database->get(
			"TBL_INVENTARIO_EXISTENCIAS",
			"*",
			[
				"ID_PRODUCTO" => $data['ID_PRODUCTO'],
			]
		);

		if($data['totales'] != 0){ // Esto para que no se inserte en la bitacora si no hay cantidad de devoluciones
			$to_insert = [
				"ID_UBICACION" => $existencia['ID_UBICACION'],
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $data['ID_PRODUCTO'],
				"NOMBRE_PRODUCTO" => $data['title'],
				"ID_EXISTENCIA" => $existencia['ID'],
				"CANTIDAD_ANTERIOR" => $data['cantidad'] - $data['VENDIDOS'] - $data['DEVUELTOS'],
				"CANTIDAD_NUEVA" => $data['cantidad'] - $data['VENDIDOS'] - $data['DEVUELTOS'] - $data['totales'],
				"CONCEPTO" => 'Devolución a proveedor',
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
		}
		

		// Insertar el registro de la devolucion en la tabla de TBL_ELDESASTRE_REM_DEVS
		$id_dev_bitacora = $database->get("TBL_INVENTARIO_BITACORA", "ID", ["ID_PRODUCTO" => $data['ID_PRODUCTO'], "CONCEPTO" => 'Devolución a proveedor']);
		$to_insert_rem_devs = [
			"ID_REMISION" => $data['ID_REMISION'],
			"ID_DEVOLUCION" => $id_dev_bitacora,
			"ID_PRODUCTO" => $data['ID_PRODUCTO'],
			"CANTIDAD" => $data['totales'],
		];
		$database->insert("TBL_CUSTOM_ELDESASTRE_REM_DEVS", $to_insert_rem_devs);
	}
	print_r(json_encode($variable));
}, $entidad . "cortes");

// ================ GET CORTES "EL DESASTRE"  =================
$router->map('GET', "$entidad/corte/", function () {
	global $database, $INSTANCIA;
	$id = $_REQUEST['id'];
	$data = [];
	$cortes = $database->QUERY("SELECT ID, FECHA, ID_REMISION, ARCHIVO, ESTATUS, ARCHIVO_EXTRA FROM `TBL_CUSTOM_ELDESASTRE_CORTES` WHERE ID_REMISION =$id")->fetchAll();
	foreach ($cortes as $key => $value) {
		$data[$key] = $value;
	}
	foreach ($data as $key => $value) {
		$cortes_det = $database->select('TBL_CUSTOM_ELDESASTRE_CORTES_DETALLES', ["[><]TBL_CUSTOM_ELDESASTRE_CORTES" => ["ID_CORTE" => "ID"]], '*', ["TBL_CUSTOM_ELDESASTRE_CORTES.ID" => $value["ID"], "TBL_CUSTOM_ELDESASTRE_CORTES.ID_REMISION" => $id, "ORDER" => ["TBL_CUSTOM_ELDESASTRE_CORTES.FECHA" => "DESC"]]);



		$total_prod = 0;
		$total_precio = 0;
		$total_pagar = 0;
		foreach ($cortes_det as $key2 => $value2) {
			$total_prod += $value2["CANTIDAD_CORTE"];
			$precio_unit = $database->get("TBL_INVENTARIO_PRODUCTOS", "PRECIO_SUGERIDO", ["ID" => $value2["ID_PRODUCTOS"]]);
			$precio = $precio_unit * $value2["CANTIDAD_CORTE"];
			$total_precio += $precio;
			if ($value2["TIPO_COSTO"] === "porcentaje") {

				$total_pagar += $precio * ($value2["VAL_COSTO"] / 100.0);
			} else {
				$total_pagar += $value2["VAL_COSTO"];
			}
		}
		$data[$key]["TOTAL_PRODUCTOS"] = $total_prod;
		$data[$key]["TOTAL_PRECIO"] = $total_precio;
		$data[$key]["TOTAL_PAGAR"] = $total_pagar;
		$data[$key]["GANANCIA"] = $total_precio - $total_pagar;
	}
	//$response =$database->select('TBL_CUSTOM_ELDESASTRE_CORTES_DETALLES',["[><]TBL_CUSTOM_ELDESASTRE_CORTES" => ["ID_CORTE"=> "ID"]],'*',["ORDER" => ["ID_CORTE" => "DESC"]],["TBL_CUSTOM_ELDESASTRE_CORTES.ID_REMISION"=>$id]);
	$response["data"] = $data;
	print_r(json_encode($response));
}, $entidad . "getCorte");

// ================ GET CORTES "EL DESASTRE"  =================
$router->map('GET', "$entidad/corte/modal/", function () {
	global $database, $INSTANCIA;
	$id = $_REQUEST['id'];
	$remisiones = $database->select('TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES', "*", ["ID_REMISION" => $id, "VENDIDOS_REMISION[>=]" => 0, "ACTIVO" => 1]);
	foreach ($remisiones as $key => $value) {
		$producto = $database->get("TBL_INVENTARIO_PRODUCTOS", "*", ["ID" => $value["ID_PRODUCTO"]]);
		$remisiones[$key]["NOMBRE"] = $producto["NOMBRE"];
		$remisiones[$key]["PRECIO"] = $producto["PRECIO_SUGERIDO"];
	}

	foreach ($remisiones as $key => $value) {
		if ($value["TIPO_COSTO"] === "porcentaje") {
			$remisiones[$key]["TOTAL"] = ($value["PRECIO"] * ($value["VAL_COSTO"] / 100.0)) * $value["VENDIDOS_REMISION"];
			$remisiones[$key]["VAL_COSTO"] = number_format($value["VAL_COSTO"], 1) . '%';
		} else if ($value["TIPO_COSTO"] === "valor") {
			$remisiones[$key]["VAL_COSTO"] = '$' . number_format($value["VAL_COSTO"], 2); // $60.00
			$remisiones[$key]["TOTAL"] = number_format($value["VAL_COSTO"] * $value["VENDIDOS_REMISION"], 2);
		} 
	}
	$response["data"] = $remisiones;
	print_r(json_encode($response));
}, $entidad . "getCorteModal");

// ================ GET SINGLE PRODUCTO ================= 
$get_inventario_producto = new GetByDBOperation("VI_INVENTARIO_EXISTENCIAS");
$get_inventario_producto->columns = ["ID_INSTANCIA", "ID_PRODUCTO", "CATEGORIA", "SKU", "NOMBRE", "DESCRIPCION", "CARACTERISTICAS", "IMAGEN", "ACTIVO", "ID_UBICACION", "CANTIDAD", "PRECIO", "CONTABLE", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inventario_producto->where = ["ID_PRODUCTO" => $_REQUEST["id"], "ID_UBICACION" => $_REQUEST["ubi"], "ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/producto/", function () {
	global $get_inventario_producto;
	$response = $get_inventario_producto->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_producto");

// ================ GET BUSCAR LIBRO METABOOKS OBTENER PALABRA CLAVE ================= 
$router->map('GET', "$entidad/libro/metabooks/", function () {


	global $database, $INSTANCIA;

	$id_libro = $_REQUEST["id_libro"];
	if ($id_libro == null || $id_libro == "" || $id_libro == " ") {
		$response = ["Response" => "Error", "message" => "No se ha encontrado el libro"];
		print_r(json_encode($response));
		return;
		die();
	}
	$token = getTokenMetabooks();
	$cliente = curl_init();
	//ID del libro metabooks
	$id_libro_metabooks = $id_libro;

	curl_setopt($cliente, CURLOPT_URL, 'https://api.latam.metabooks.com/api/v2/product/' . $id_libro_metabooks);
	curl_setopt($cliente, CURLOPT_RETURNTRANSFER, true);
	curl_setopt(
		$cliente,
		CURLOPT_HTTPHEADER,
		array(
			"Authorization: Bearer " . $token,
			"Content-Type: application/json",
			"Accept: application/json",
		)
	);
	curl_setopt($cliente, CURLOPT_HEADER, 0);
	$data = curl_exec($cliente);
	curl_close($cliente);

	$resultados_encontrado = json_decode($data, true);
	$response = ["Response" => "Success", "message" => "Datos obtenidos correctamente"];
	if (count($resultados_encontrado) > 0) {

		$palabras_clave = [];
		foreach ($resultados_encontrado['subjects'] as $palabra) {
			if (!$palabra['subjectHeadingText'] == null) {
				array_push($palabras_clave, $palabra['subjectHeadingText']);
			}
		}
	}
	//Unir palabras clave
	$palabras_clave = implode(", ", $palabras_clave);
	$response["data"] = $palabras_clave;

	print_r(json_encode($response));
}, $entidad . "Get_libro_metabooks1");