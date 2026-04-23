<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/inventario";


// =============== UPLOAD EXCEL INVENTARIO PRODUCTO  ==================

$router->map('POST', "$entidad/upload/bulk/productos/", function () {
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


// ================ CARGA MASIVA DE PRODUCTOS DESDE EXCEL CON OPCIONES DE CARGA ================= 

$router->map('POST', "$entidad/bulk/productos/", function () {

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $sku_generados_autom;
	$response = [];
	$json = file_get_contents("php://input");
	$producto =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/' . $producto->FILE;
	//$inputFileName = $producto->FILE;

	//Valida método para agregar existencias
	if ($producto->METODO_EXISTENCIAS != "remplazo" && $producto->METODO_EXISTENCIAS != "suma") {
		$response["response"] = "error";
		$response["message"] = "No se envió un método valido";
		print_r(json_encode($response));
		unlink($inputFileName);
		die();
	}


	//Verifica que el archivo exista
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

	$columnas_requeridas = ["SKU", "NOMBRE", "PRECIO", "CANTIDAD", "CATEGORIA"];
	$columnas_opcionales = ["ADQUISICION", "TIPO_COSTO", "COSTO", "IMAGEN", "DESCRIPCION", "LIMITE"];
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

	$registros_insertados = 0;
	$registros_actualizados = 0;
	$sku_generados_autom = [];
	$lineas_de_error = [];
	$sku_cantidad = 0;
	$sku_duplicados = [];
	$sku = [];
	// Crea un rollback, en caso de algun error no inserta o actualiza los datos
	$database->action(function ($database) {
		// se acceden a las variables del scope

		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku, $tipo_de_costo, $costo,  $sku_generados_autom;

		$insertInversion = false;
		if ($database->has("TBL_SUPERADMIN_INSTANCIA_CONFIG", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "InsertInversiones"])) $insertInversion = true;
		for ($i = 1; $i < count($sheet_data); $i++) {
			if (is_null($sheet_data[$i][0])) {
				break;
			}
			$producto_id = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "SKU" => trim($sheet_data[$i][$i_columnas["SKU"]])]);
			if (trim($sheet_data[$i][$i_columnas["SKU"]]) == "")
				$producto_id = false; //existen registros en donde el SKU está vacío, por lo que así forzaremos que se entre al siguiente if

			//Validacion en el tipo de costo y formato
			$tipo_de_costo = $sheet_data[$i][$i_columnas["TIPO_COSTO"]];

			if ($tipo_de_costo == "porcentaje" || $tipo_de_costo == "PORCENTAJE" || $tipo_de_costo == "Porcentaje") {
				$costo = number_format($sheet_data[$i][$i_columnas["COSTO"]], 2);
				$costo = ($costo / 100);
			}
			if ($tipo_de_costo == "valor" || $tipo_de_costo == "VALOR" || $tipo_de_costo == "Valor") {
				$costo = number_format(str_replace("$", "", $sheet_data[$i][$i_columnas["COSTO"]]), 2);
			}

			if ($tipo_de_costo == "" || $tipo_de_costo == null || $tipo_de_costo == 'null') {
				$costo = null;
			}

			$existencia_id = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto_id, "ID_UBICACION" => $producto->UBICACION]);
			if (!$producto_id) { // Si no existe el producto en TBL_INVENTARIO_PRODUCTOS se debe insertar
				if (trim($sheet_data[$i][$i_columnas["NOMBRE"]]) != "") {
					//el nombre no está vacío, por lo que asumimos que toda la fila tiene información
					$caracteristicas = [];
					for ($j = 0; $j < count($columnas_adicionales); $j++) {
						$c = trim($columnas_adicionales[$j]);
						$caracteristicas[$c] = trim($sheet_data[$i][$i_columnas[$c]]);
					}
					if ($_REQUEST['proveedor']) {
						array_push($caracteristicas['PROVEEDOR'] = $_REQUEST['proveedor'], $caracteristicas);
					}
					if ($_REQUEST['editorial']) {
						array_push($caracteristicas['EDITORIAL'] = $_REQUEST['editorial'], $caracteristicas);
					}
					if ($_REQUEST['subcategoria']) {
						array_push($caracteristicas['SUBCATEGORIA'] = $_REQUEST['subcategoria'], $caracteristicas);
					}
					if ($_REQUEST['segmento']) {
						array_push($caracteristicas['SEGMENTO'] = $_REQUEST['segmento'], $caracteristicas);
					}
					if ($_REQUEST['subsegmento']) {
						array_push($caracteristicas['SUBSEGMENTO'] = $_REQUEST['subsegmento'], $caracteristicas);
					}
					if (trim($sheet_data[$i][$i_columnas["SKU"]]) == "") {
						$c = trim($sheet_data[$i][$i_columnas["CATEGORIA"]]);
						$n = trim($sheet_data[$i][$i_columnas["NOMBRE"]]);
						$c = strtoupper(substr($c, 0, 2));
						$n = strtoupper(substr($n, 0, 2));
						$nuevo_sku = $c . "-" . strval(rand(0, 999)) . "-" . $n . "-" . strval(rand(0, 999));
						//	var_dump($nuevo_sku);
						array_push($sku_generados_autom, $nuevo_sku);
						$to_insert = [
							"ID_INSTANCIA" => $INSTANCIA,
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"SKU" => $nuevo_sku,
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"IMAGEN" => $sheet_data[$i][$i_columnas["IMAGEN"]] ? trim($sheet_data[$i][$i_columnas["IMAGEN"]]) : null,
							"DESCRIPCION" => trim($sheet_data[$i][$i_columnas["DESCRIPCION"]]),
							"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"USUARIO_CREACION" => $USUARIO
						];
					} else { //Se utiliza el SKU definido
						if ($_REQUEST['proveedor']) {
							array_push($caracteristicas['PROVEEDOR'] = $_REQUEST['proveedor'], $caracteristicas);
						}
						if ($_REQUEST['editorial']) {
							array_push($caracteristicas['EDITORIAL'] = $_REQUEST['editorial'], $caracteristicas);
						}
						if ($_REQUEST['subcategoria']) {
							array_push($caracteristicas['SUBCATEGORIA'] = $_REQUEST['subcategoria'], $caracteristicas);
						}
						if ($_REQUEST['segmento']) {
							array_push($caracteristicas['SEGMENTO'] = $_REQUEST['segmento'], $caracteristicas);
						}
						if ($_REQUEST['subsegmento']) {
							array_push($caracteristicas['SUBSEGMENTO'] = $_REQUEST['subsegmento'], $caracteristicas);
						}
						$to_insert = [
							"ID_INSTANCIA" => $INSTANCIA,
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"SKU" => trim($sheet_data[$i][$i_columnas["SKU"]]),
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"IMAGEN" => $sheet_data[$i][$i_columnas["IMAGEN"]] ? trim($sheet_data[$i][$i_columnas["IMAGEN"]]) : null,
							"DESCRIPCION" => trim($sheet_data[$i][$i_columnas["DESCRIPCION"]]),
							"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"USUARIO_CREACION" => $USUARIO
						];
					}
					$database->insert("TBL_INVENTARIO_PRODUCTOS", $to_insert);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					}

					$producto_id = $database->id();

					$to_insert = [
						"ID_UBICACION" => $producto->UBICACION,
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $producto_id,
						"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
						"LIMITE" => intval($sheet_data[$i][$i_columnas["LIMITE"]]) > 0 ? intval($sheet_data[$i][$i_columnas["LIMITE"]]) : 5,
						"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
						"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
						"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
						"VAL_COSTO" => $costo,
						"USUARIO_CREACION" => $USUARIO
					];
					$database->insert("TBL_INVENTARIO_EXISTENCIAS", $to_insert);

					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					} else {
						$to_insert = [
							"ID_UBICACION" => $producto->UBICACION,
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $producto_id,
							"NOMBRE_PRODUCTO" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"ID_EXISTENCIA" => $database->id(),
							"CANTIDAD_ANTERIOR" => "0",
							"CANTIDAD_NUEVA" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"CONCEPTO" => "Inserta existencias de uno/varios productos cargando un archivo Excel",
							"USUARIO_ACTUALIZACION" => $USUARIO,
							"NOMBRE_ARCHIVO" => $producto->FILE
						];
						$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
					}

					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					}
					if ($insertInversion) {
						$to_insert_inv = [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $producto_id,
							"ID_UBICACION" => $producto->UBICACION,
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]], 2) : null,
							"USUARIO_CREACION" => $USUARIO
						];
						$database->insert("TBL_CUSTOM_HUARACHES_INVERSIONES", $to_insert_inv);
						if ($database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
						}
					}
					$registros_insertados++;
				}
			} else if ($producto_id && !$existencia_id) { // El producto ya existe, pero las existencias no, se inserta la existencia haciendo referencia al producto.
				$to_insert = [
					"ID_UBICACION" => $producto->UBICACION,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $producto_id,
					"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
					"LIMITE" => intval($sheet_data[$i][$i_columnas["LIMITE"]]) > 0 ? intval($sheet_data[$i][$i_columnas["LIMITE"]]) : 5,
					"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
					"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
					"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
					"VAL_COSTO" => $costo,
					"USUARIO_CREACION" => $USUARIO
				];
				$database->insert("TBL_INVENTARIO_EXISTENCIAS", $to_insert);

				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
				} else {
					$to_insert = [
						"ID_UBICACION" => $producto->UBICACION,
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $producto_id,
						"NOMBRE_PRODUCTO" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"ID_EXISTENCIA" => $database->id(),
						"CANTIDAD_ANTERIOR" => "0",
						"CANTIDAD_NUEVA" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
						"CONCEPTO" => "Insertar existencias Excel",
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"NOMBRE_ARCHIVO" => $producto->FILE
					];
					$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
				}
				$registros_insertados++;
				if ($insertInversion) {
					$to_insert_inv = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $producto_id,
						"ID_UBICACION" => $producto->UBICACION,
						"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
						"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
						"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
						"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
						"VAL_COSTO" => $costo,
						"USUARIO_CREACION" => $USUARIO
					];
					$database->insert("TBL_CUSTOM_HUARACHES_INVERSIONES", $to_insert_inv);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					}
				}
			} else { // El producto ya existe, se omite la inserción y solamente remplaza/suma las existencias.

				// Actualizar Datos de Producto
				if (!$producto->ACUALIZALIZAR_SOLO_EXISTENCIAS) {
					$caracteristicas = [];
					for ($j = 0; $j < count($columnas_adicionales); $j++) {
						$c = trim($columnas_adicionales[$j]);
						$caracteristicas[$c] = trim($sheet_data[$i][$i_columnas[$c]]);
					}
					if ($_REQUEST['proveedor']) {
						array_push($caracteristicas['PROVEEDOR'] = $_REQUEST['proveedor'], $caracteristicas);
					}
					if ($_REQUEST['editorial']) {
						array_push($caracteristicas['EDITORIAL'] = $_REQUEST['editorial'], $caracteristicas);
					}
					if ($_REQUEST['subcategoria']) {
						array_push($caracteristicas['SUBCATEGORIA'] = $_REQUEST['subcategoria'], $caracteristicas);
					}
					if ($_REQUEST['segmento']) {
						array_push($caracteristicas['SEGMENTO'] = $_REQUEST['segmento'], $caracteristicas);
					}
					if ($_REQUEST['subsegmento']) {
						array_push($caracteristicas['SUBSEGMENTO'] = $_REQUEST['subsegmento'], $caracteristicas);
					}
					$to_update_producto = [
						"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
						//"SKU"=>trim($sheet_data[$i][$i_columnas["SKU"]]),
						"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						//"IMAGEN"=> $sheet_data[$i][$i_columnas["IMAGEN"]] ? trim($sheet_data[$i][$i_columnas["IMAGEN"]]) : null,
						"DESCRIPCION" => trim($sheet_data[$i][$i_columnas["DESCRIPCION"]]),
						"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
						"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"ACTIVO" => 1
					];
					$where_update_producto = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID" => $producto_id,
					];
					$database->update("TBL_INVENTARIO_PRODUCTOS", $to_update_producto, $where_update_producto);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					}
				}
				// Se remplazan o Suman Existencias
				if ($producto->METODO_EXISTENCIAS === "remplazo") {
					$concepto = "Reemplaza existencias con un archivo de Excel";
					$cantidad_nueva = intval($sheet_data[$i][$i_columnas["CANTIDAD"]]);
					//Si se quiere actualizar solo existencias
					if ($producto->ACUALIZALIZAR_SOLO_EXISTENCIAS) {
						$to_update = [
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
					} else {
						$to_update = [
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => trim($sheet_data[$i][$i_columnas["ADQUISICION"]]),
							"TIPO_COSTO" => trim($sheet_data[$i][$i_columnas["TIPO_COSTO"]]),
							"VAL_COSTO" => $costo,
							"USUARIO_ACTUALIZACION" => $USUARIO,
						];
						if ($i_columnas["LIMITE"]) $to_update["LIMITE"] = intval($sheet_data[$i][$i_columnas["LIMITE"]]);
					}
				} else if ($producto->METODO_EXISTENCIAS === "suma") {
					$concepto = "Suma existencias de productos con un archivo de Excel";
					// Se recupera la cantidad
					$producto_cantidad = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto_id, "ID_UBICACION" => $producto->UBICACION]);
					$cantidad_nueva = intval($sheet_data[$i][$i_columnas["CANTIDAD"]] + $producto_cantidad);
					//echo intval($sheet_data[$i][$i_columnas["CANTIDAD"]] + $producto_cantidad).'<br>';
					if ($producto->ACUALIZALIZAR_SOLO_EXISTENCIAS) {
						$to_update = [
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]] + $producto_cantidad),
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
					} else {
						$to_update = [
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]] + $producto_cantidad),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => trim($sheet_data[$i][$i_columnas["ADQUISICION"]]),
							"TIPO_COSTO" => trim($sheet_data[$i][$i_columnas["TIPO_COSTO"]]),
							"VAL_COSTO" => $costo,
							"USUARIO_ACTUALIZACION" => $USUARIO,
						];
						if ($i_columnas["LIMITE"]) $to_update["LIMITE"] = intval($sheet_data[$i][$i_columnas["LIMITE"]]);
					}
					if ($insertInversion) {
						$to_insert = [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $producto_id,
							"ID_UBICACION" => $producto->UBICACION,
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $costo,
							"USUARIO_CREACION" => $USUARIO
						];
						$database->insert("TBL_CUSTOM_HUARACHES_INVERSIONES", $to_insert);
						if ($database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
						}
					}
				}
				$where = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $producto_id,
					"ID_UBICACION" => $producto->UBICACION,
				];
				$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
				$database->update("TBL_INVENTARIO_EXISTENCIAS", $to_update, $where);
				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
				} else {
					$to_insert = [
						"ID_UBICACION" => $producto->UBICACION,
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $producto_id,
						"NOMBRE_PRODUCTO" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"ID_EXISTENCIA" => $existencia_id,
						"CANTIDAD_ANTERIOR" => $cant_anterior,
						"CANTIDAD_NUEVA" => $cantidad_nueva,
						"CONCEPTO" => $concepto,
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"NOMBRE_ARCHIVO" => $producto->FILE
					];
					$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
				}
				$registros_actualizados++;
				if (in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku)) {
					if (!in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku_duplicados)) {
						array_push($sku_duplicados, trim($sheet_data[$i][$i_columnas["SKU"]]));
						$sku_cantidad++;
					}
				} else {
					array_push($sku, trim($sheet_data[$i][$i_columnas["SKU"]]));
				}
			}
		}

		if (count($lineas_de_error) > 0) {
			$response = [
				"response" => "error",
				"message" => (object) $lineas_de_error,
				"count" => count($lineas_de_error)
			];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		if (count($sku_duplicados) > 0) {
			$response["response"] = "error";
			$response["message"] = "El archivo contiene los siguientes SKU duplicado(s): " . implode(",", $sku_duplicados) .
				"\nSe puede dejar vacía la celda del SKU para generar uno automáticamente";
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});
	// valida que no existan errores
	if (count($lineas_de_error) == 0 && $sku_cantidad == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de productos exitosa";
		$response["insertados"] = $registros_insertados;
		$response["actualizados"] = $registros_actualizados;
		if (!empty($sku_generados_autom))
			$response["autoskus"] = implode(", ", $sku_generados_autom);
		else
			$response["autoskus"] = 0;
		print_r(json_encode($response));
		//unlink($inputFileName);	
	}
}, $entidad . "_inventario_bulk_productos");

// =============== UPLOAD EXCEL INVENTARIO PRODUCTO PRECIOS CANAL DE VENTAS  ==================

$router->map('POST', "$entidad/upload/bulk/productos/precios/canales-venta/", function () {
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
			$fileName = $TOKEN . "preciosCanalesVenta." . $ext;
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
}, $entidad . "_upload__bulk_productos_precios_canales_venta");

// ================ CARGA MASIVA DE PRECIOS POR CANAL DE VENTAS DESDE EXCEL ================= 

$router->map('POST', "$entidad/bulk/productos/precios/canales-venta/", function () {

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $productos_no_encontrados, $producto, $sku_cantidad, $sku_duplicados, $sku;
	$response = [];
	$json = file_get_contents("php://input");
	$producto =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/' . $producto->FILE;


	//Valida método para agregar existencias
	if (!$database->has("TBL_CUSTOM_HUARACHES_CANALES_VENTA", ["ID" => $producto->ID_CANAL_VENTA])) {
		$response["response"] = "error";
		$response["message"] = "No se envió un canal de venta registrado";
		print_r(json_encode($response));
		unlink($inputFileName);
		die();
	}


	//Verifica que el archivo exista
	if (!file_exists($inputFileName)) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}

	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);
	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);

	$columnas = $sheet_data[0];

	$i_columnas = [];

	$columnas_requeridas = ["SKU", "PRECIO"];
	$columnas_opcionales = ["ADQUISICION", "TIPO_COSTO", "COSTO", "IMAGEN", "DESCRIPCION", "LIMITE"];
	//$columnas_adicionales = [];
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
		// if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas) && $columnas[$i] != "") {
		// 	array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		// }
	}

	$registros_insertados = 0;
	$registros_actualizados = 0;
	$lineas_de_error = [];
	$productos_no_encontrados = [];
	$sku_cantidad = 0;
	$sku_duplicados = [];
	$sku = [];

	// Crea un rollback, en caso de algun error no inserta o actualiza los datos

	$database->action(function ($database) {
		// se acceden a las variables del scope
		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $productos_no_encontrados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku;
		for ($i = 1; $i < count($sheet_data); $i++) {
			if (is_null($sheet_data[$i][0])) {
				break;
			}
			$skuTrim = trim(utf8_decode($sheet_data[$i][$i_columnas["SKU"]]), " \t\n\r\0\x0B\xA0");
			$producto_id = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "SKU" => $skuTrim]);
			if ($producto_id) {
				// Busca si ya existe un registro de ese precio asociado
				$precios_asociados_id = $database->get("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", "ID", ["ID_PRODUCTO" => $producto_id, "ID_CANAL" => $producto->ID_CANAL_VENTA]);
				if (!is_numeric(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]]))) {
					array_push($productos_no_encontrados, ["linea" => $i + 1, "message" => "El precio del producto con SKU " . $skuTrim . " no es un valor numérico"]);
				}
				if ($precios_asociados_id) {
					$to_update = [
						"PRECIO" => floatval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
						"ACTIVO" => 1,
						"USUARIO_ACTUALIZACION" => $USUARIO
					];
					$where = [
						"ID" => $precios_asociados_id,
						"ID_PRODUCTO" => $producto_id,
						"ID_CANAL" => $producto->ID_CANAL_VENTA
					];
					$database->update("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", $to_update, $where);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "error" => $database->error()[2]]);
					}
					$registros_actualizados++;
				} else {
					$to_insert = [
						//"ID_INSTANCIA"=>$INSTANCIA,
						"ID_PRODUCTO" => $producto_id,
						"ID_CANAL" => $producto->ID_CANAL_VENTA,
						"PRECIO" => floatval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
						"ACTIVO" => 1,
						"USUARIO_CREACION" => $USUARIO
					];
					$database->insert("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", $to_insert);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "error" => $database->error()[2]]);
					}
					$registros_insertados++;
				}

				if (in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku)) {
					if (!in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku_duplicados)) {
						if (trim($sheet_data[$i][$i_columnas["SKU"]]) != "") {
							array_push($sku_duplicados, trim($sheet_data[$i][$i_columnas["SKU"]]));
							$sku_cantidad++;
						}
					}
				} else {
					array_push($sku, trim($sheet_data[$i][$i_columnas["SKU"]]));
				}
				if (trim($sheet_data[$i][$i_columnas["SKU"]]) == "") {
					$registros_actualizados--;
				}
			} else { // El producto no existe, se omite la inserción/actualización y solamente remplaza/suma las existencias.
				array_push($productos_no_encontrados, ["linea" => $i + 1, "message" => "No se encontro el producto con el Sku " . $skuTrim]);
				$registros_actualizados++;
			}
		}
		if (count($lineas_de_error) > 0) {
			$response = [
				"response" => "error",
				"message" => (object) $lineas_de_error,
				"count" => count($lineas_de_error)
			];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		if (count($sku_duplicados) > 0) {
			$response["response"] = "error";
			$response["message"] = "El archivo contiene SKU duplicado(s): " . implode(",", $sku_duplicados);
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		if (count($productos_no_encontrados) > 0) {
			$response = [
				"response" => "error",
				"message" => (object) $productos_no_encontrados,
				"count" => count($productos_no_encontrados)
			];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});
	// valida que no existan errores
	if (count($lineas_de_error) == 0 && $sku_cantidad == 0 && count($productos_no_encontrados) == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de productos exitosa";
		$response["insertados"] = $registros_insertados;
		$response["actualizados"] = $registros_actualizados;
		print_r(json_encode($response));
		unlink($inputFileName);
	}
}, $entidad . "_inventario_bulk_productos_precios_canales_venta");

// ================ CARGA MASIVA DE PRODUCTOS DESDE EXCEL ================= 

$router->map('GET', "$entidad/bulk/productos/eldesastre/", function () {

	global $global_repopath, $database, $INSTANCIA;

	$response = [];

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/nuevas_existencias.xlsx';

	if (!file_exists($inputFileName)) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}

	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);

	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);

	$columnas = $sheet_data[0];
	$i_columnas = [];

	$columnas_requeridas = ["SKU", "NOMBRE", "PRECIO", "CANTIDAD", "CATEGORIA"];
	$columnas_opcionales = ["ADQUISICION", "TIPO_COSTO", "COSTO", "IMAGEN", "DESCRIPCION"];
	$columnas_adicionales = [];

	// Validar que existen todas las columnas requeridas
	for ($i = 0; $i < count($columnas_requeridas); $i++) {
		if (!in_array($columnas_requeridas[$i], $columnas)) {
			$response["response"] = "error";
			$response["message"] = "El archivo debe contener la columna " . $columnas_requeridas[$i];
			print_r(json_encode($response));
			die();
		}
	}


	for ($i = 0; $i < count($columnas); $i++) {
		$columnas[$i] = trim($columnas[$i]);
		$i_columnas[$columnas[$i]] = $i; // Mapear columnas a indices
		if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas)) {
			array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		}
	}

	$registros_insertados = 0;
	for ($i = 1; $i < count($sheet_data); $i++) {
		if (is_null($sheet_data[$i][0])) {
			break;
		}
		$producto_id = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["SKU" => $sheet_data[$i][$i_columnas["SKU"]]]);
		if (!$producto_id) { // Si no existe el producto en TBL_INVENTARIO_PRODUCTOS se debe insertar
			$caracteristicas = [];
			for ($j = 0; $j < count($columnas_adicionales); $j++) {
				$c = $columnas_adicionales[$j];
				$caracteristicas[$c] = $sheet_data[$i][$i_columnas[$c]];
			}
			$to_insert = [
				"ID_INSTANCIA" => $INSTANCIA,
				"CATEGORIA" => $sheet_data[$i][$i_columnas["CATEGORIA"]],
				"SKU" => $sheet_data[$i][$i_columnas["SKU"]],
				"NOMBRE" => $sheet_data[$i][$i_columnas["NOMBRE"]],
				"IMAGEN" => $sheet_data[$i][$i_columnas["IMAGEN"]],
				"DESCRIPCION" => $sheet_data[$i][$i_columnas["DESCRIPCION"]],
				"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
				"CARACTERISTICAS" => json_encode($caracteristicas)
			];
			$database->insert("TBL_INVENTARIO_PRODUCTOS", $to_insert);

			$producto_id = $database->id();
		}

		$to_insert = [
			"ID_PRODUCTO" => $producto_id,
			"ID_UBICACION" => 1,
			"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
			"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
			"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
			"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
			"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]]
		];
		$database->insert("TBL_INVENTARIO_EXISTENCIAS", $to_insert);

		$registros_insertados++;
	}

	$response["response"] = "success";
	$response["message"] = "Se ha insertado " . $registros_insertados . " registros";
	print_r(json_encode($response));

	unlink($inputFileName);
}, $entidad . "_inventario_bulk_productos_eldesastre");


// ================ INSERT NUEVO PRODUCTO ================= 
$insert_inventario_producto = new InsertDBOperation("TBL_INVENTARIO_PRODUCTOS", ["CATEGORIA", "ACCESO_DIRECTO_INV", "SKU", "NOMBRE", "IMAGEN", "PRECIO_SUGERIDO", "DESCRIPCION", "CARACTERISTICAS"]);
$insert_inventario_producto->add_external_value("USUARIO_CREACION", $USUARIO);
$insert_inventario_producto->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/producto/", function () {
	global  $INSTANCIA, $database, $insert_inventario_producto;
	$response = ["response" => "success", "message" => "Se ha guardado el Producto", "id" => 0];

	$json = file_get_contents("php://input");
	$producto = json_decode($json);

	// Corroborar que no exista producto con mismo sku
	if ($database->has("TBL_INVENTARIO_PRODUCTOS", ["SKU" => $producto->SKU, "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1])) {
		$response = ["response" => "error", "message" => "Ya existe un registro con ese Sku", "id" => 0];
		print_r(json_encode($response));
		die();
	}
	// Lanzar warning de producto con el mismo nombre
	if ($database->has("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE" => $producto->NOMBRE, "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1])) {
		$response = ["response" => "warning", "message" => "El producto se ha guardado, aunque detectamos que hay otro producto con el mismo nombre", "id" => 0];
		$response_2 = $insert_inventario_producto->execute();
		if ($response_2["response"] == "success") {
			$response["id"] = $database->id();
			print_r(json_encode($response));
		} else {
			print_r(json_encode($response_2));
		}
		die();
	}
	$response = $insert_inventario_producto->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inventario_producto");


// ================ UPDATE PRODUCTO =================
$update_inv_producto = new UpdateDBOperation("TBL_INVENTARIO_PRODUCTOS", ["CATEGORIA", "ACCESO_DIRECTO_INV", "SKU", "NOMBRE", "IMAGEN", "PRECIO_SUGERIDO", "DESCRIPCION", "CARACTERISTICAS", "TIPO_CATEGORIA"], "ID");
$update_inv_producto->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/producto/", function () {
	global  $INSTANCIA, $database, $update_inv_producto;
	$response = ["response" => "success", "message" => "Se ha Actualizado el Producto", "id" => 0];

	$json = file_get_contents("php://input");
	$producto = json_decode($json);

	// Corroborar que no exista producto con mismo sku
	// if($database->has("TBL_INVENTARIO_PRODUCTOS",["SKU" => $producto->SKU, "ID_INSTANCIA" => $INSTANCIA,"ID[!]" => $producto->ID,"ACTIVO" => 1])){
	// 	$response = ["response"=>"error", "message"=>"Ya existe un registro con ese Sku", "id"=>0];
	// 	print_r(json_encode($response));
	// 	die();
	// }
	// Lanzar warning de producto con el mismo nombre
	if ($database->has("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE" => $producto->NOMBRE, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $producto->ID, "ACTIVO" => 1])) {
		$response = ["response" => "warning", "message" => "Detectamos que hay otro producto con el mismo nombre, se actualizó solamente este registro", "id" => 0];
		$response_2 = $update_inv_producto->execute();
		if ($response_2["response"] == "success") {
			print_r(json_encode($response_2));
		} else {
			print_r(json_encode($response));
		}
		die();
	}

	$response = $update_inv_producto->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inventario_producto");


// =============== DELETE: INACTIVE PRODUCTO (tomar aqui) ==================

$router->map("DELETE", "$entidad/producto/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Producto Archivado"];
	if (!$database->has("TBL_INVENTARIO_PRODUCTOS", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]])) {
		$response = ["response" => "error", "message" => "El producto que buscas no existe"];
		print_r(json_encode($response));
		die();
	}
	$id_producto = $_REQUEST["id"];
	$producto = $database->query("SELECT NOMBRE FROM `TBL_INVENTARIO_PRODUCTOS` WHERE `ID` = $id_producto")->fetchAll();
	$nombre_producto = $producto[0][0];
	$existencias = $database->query("SELECT * FROM `TBL_INVENTARIO_EXISTENCIAS` WHERE `ID_PRODUCTO`= '$id_producto'")->fetchAll();
	$id_existencias = $existencias[0]["ID"];
	$id_ubicacion = $existencias[0]["ID_UBICACION"];
	$cantidad = $existencias[0]["CANTIDAD"];
	$database->insert(
		"TBL_INVENTARIO_BITACORA",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => 1,
			"ID_PRODUCTO" => $_REQUEST["id"],
			"NOMBRE_PRODUCTO" => $nombre_producto,
			"ID_EXISTENCIA" => $id_existencias,
			"CANTIDAD_ANTERIOR" => $cantidad,
			"CANTIDAD_NUEVA" => 0,
			"CONCEPTO" => "Producto eliminado",
			"USUARIO_ACTUALIZACION" => $USUARIO,
		]
	);
	$database->update(
		"TBL_INVENTARIO_PRODUCTOS",
		["ACTIVO" => 0, "ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $_REQUEST["id"]
		]
	);
	$database->update(
		"TBL_INVENTARIO_EXISTENCIAS",
		["CANTIDAD" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $_REQUEST["id"]
		]
	);
	var_dump($database->last());
	//Condición para eliminar todos productos que se encuentren en diferentes sucursales de HUARACHES
	if ($database->has("TBL_INVENTARIO_PRODUCTOS", ["ID_INSTANCIA" => 45, "ID" => $_REQUEST["id"]])) {
		$response = ["response" => "success", "message" => "Producto Eliminado de todas las sucursales"];
		print_r(json_encode($response));
		$database->update(
			"TBL_INVENTARIO_PRODUCTOS",
			["ACTIVO" => 0, "ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $_REQUEST["id"]
			]
		);
		$database->update(
			"TBL_INVENTARIO_EXISTENCIAS",
			["CANTIDAD" => 0, "ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $_REQUEST["id"],
				"ID_UBICACION" => [3, 5, 11]
			]
		);
		die();
	}
	//var_dump($database->last());
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_eliminar_lote");

// =============== DELETE: INACTIVE PRODUCTO ==================

$router->map("DELETE", "$entidad/productos/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Productos eliminados"];
	$request = json_decode(file_get_contents("php://input"));
	$productos = $request->productos;

	foreach ($productos as $producto) {
		$productos = $database->get("TBL_INVENTARIO_PRODUCTOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto->id]);
		$existencias = $database->select("TBL_INVENTARIO_EXISTENCIAS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto]);
		$nombre = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", ["ID" => $producto]);
		foreach ($existencias as $key => $value) {
			/* bitacora */
			$database->insert("TBL_INVENTARIO_BITACORA", [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => $value['ID_UBICACION'],
				"ID_PRODUCTO" => $value['ID_PRODUCTO'],
				"NOMBRE_PRODUCTO" => $nombre,
				"ID_EXISTENCIA" => $value['ID'],
				"CANTIDAD_ANTERIOR" => $value['CANTIDAD'],
				"CANTIDAD_NUEVA" => 0,
				"CONCEPTO" => "Producto eliminado",
				"USUARIO_ACTUALIZACION" => $USUARIO,
			]);
			$response["last"] = $database->last();
		}
		$database->update(
			"TBL_INVENTARIO_PRODUCTOS",
			["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto]
		);
		$database->update(
			"TBL_INVENTARIO_EXISTENCIAS",
			["CANTIDAD" => 0],
			["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto]
		);
	}

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		echo json_encode($response);
		die();
	}

	echo json_encode($response);
}, $entidad . "_inventario_eliminar_en_lote");





// ================ GET EDITORIALES "EL DESASTRE"  ================= 

$router->map('GET', "$entidad/productos/editoriales/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1 AND CATEGORIA = 'Librería' AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL') IS NOT NULL ORDER BY NOMBRE")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_editoriales");

// ================ GET EDITORIALES "EL DESASTRE" FILTRADO ================= 

$router->map('GET', "$entidad/productos/editoriales/filtrado/", function () {
	global $database, $INSTANCIA;
	$proveedor = $_REQUEST['proveedor'];
	$categoria = 'Librería';
	$status = $_REQUEST["status"];
	if ($status == "activos") :
		$where = "AND ACTIVO = 1";
	endif;
	if ($status == "archivados") :
		$where = "AND ACTIVO = 0";
	endif;
	if ($status == "borradores") :
		$where = "AND BORRADOR = 1";
	endif;
	if ($proveedor != "") :
		$where = " AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')= '$proveedor'";
	elseif ($_REQUEST['cat'] == "Cafetería") :
		$categoria = $_REQUEST['cat'];
	endif;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL') IS NOT NULL AND CATEGORIA = '$categoria' $where")->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_editoriales_filtrado");


// ================ GET CATEGORIAS "EL DESASTRE" FILTRADO  ================= 

$router->map('GET', "$entidad/productos/categorias/filtrado/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$proveedor = $_REQUEST["proveedor"];
	$editorial = $_REQUEST["edit"];
	$status = $_REQUEST["status"];
	if ($status == "activos") :
		$where = "AND ACTIVO = 1";
	endif;
	if ($status == "archivados") :
		$where = "AND ACTIVO = 0";
	endif;
	if ($status == "borradores") :
		$where = "AND BORRADOR = 1";
	endif;
	if ($proveedor != "" && $editorial != "") :
		$where = " AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS)  AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') IS NOT NULL AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') = '$proveedor' AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')= '$editorial' ";
	elseif ($proveedor != "") :
		$where = "AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS)  AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') IS NOT NULL AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') = '$proveedor'";
	elseif ($editorial != "") :
		$where = "AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS)  AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL') IS NOT NULL AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')= '$editorial' ";
	endif;
	$response["data"] = $database->query("SELECT DISTINCT CATEGORIA FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA $where")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_categorias_filtrado");

// ================ GET PROVEEDORES "EL DESASTRE"  ================= 

$router->map('GET', "$entidad/productos/proveedores/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1 AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') IS NOT NULL ORDER BY JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) ASC")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_proveedores");


// ================ GET PROVEEDORES "EL DESASTRE"  ================= 
$router->map('GET', "$entidad/productos/proveedores/libreria/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1 AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND  CATEGORIA = 'Librería' AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') IS NOT NULL ORDER BY JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) ASC")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_proveedores_libreria");

// ================ GET PROVEEDORES "EL DESASTRE" FILTRADO  ================= 

$router->map('GET', "$entidad/productos/proveedores/filtrado/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$categoria = $_REQUEST["cat"];
	$editorial = $_REQUEST["edit"];
	$status = $_REQUEST["status"];
	if ($status == "activos") :
		$where = "AND ACTIVO = 1";
	endif;
	if ($status == "archivados") :
		$where = "AND ACTIVO = 0";
	endif;
	if ($status == "borradores") :
		$where = "AND BORRADOR = 1";
	endif;
	if ($categoria != "" && $editorial != "") :
		$where = "AND CATEGORIA = '$categoria' AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')= '$editorial' ";
	elseif ($categoria != "") :
		$where = "AND CATEGORIA = '$categoria'";
	elseif ($editorial != "") :
		$where = "AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')= '$editorial' ";
	endif;

	$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR') IS NOT NULL $where")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_proveedores_filtrado");


// ================  GET ALL PRODUCTS ================= 
$get_inventario_productos = new GetDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inventario_productos->columns = ["TBL_INVENTARIO_PRODUCTOS.ID", "IMAGEN", "SKU", "NOMBRE", "CATEGORIA", "CONTABLE", "CARACTERISTICAS", "PRECIO", "CANTIDAD", "ID_PRODUCTO", "LIMITE"];
$get_inventario_productos->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$router->map('GET', "$entidad/productos/", function () {
	global $get_inventario_productos, $INSTANCIA, $database;
	$where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $_REQUEST['ubi'], "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1, "ORDER" => ["TBL_INVENTARIO_PRODUCTOS.FECHA_CREACION" => "DESC"]];
	if ($_REQUEST["categoria"] != "") {
		$where_categoria = ["CATEGORIA" => $_REQUEST["categoria"]];
		$where = array_merge($where, $where_categoria);
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] != "") {
		$where_prov_edit = ["CARACTERISTICAS[~]" => ["AND" => ['"PROVEEDOR":' . '"' . $_REQUEST["proveedor"] . '"', '"EDITORIAL":' . '"' . $_REQUEST["editorial"] . '"']]];
		$where = array_merge($where, $where_prov_edit);
	} else if ($_REQUEST["proveedor"] != "") {
		$where_proveedor = ["CARACTERISTICAS[~]" =>  '"PROVEEDOR":' . '"' . $_REQUEST["proveedor"] . '"'];
		$where = array_merge($where, $where_proveedor);
	} else if ($_REQUEST["editorial"] != "") {
		$where_proveedor = ["CARACTERISTICAS[~]" =>  '"EDITORIAL":' . '"' . $_REQUEST["editorial"] . '"'];
		$where = array_merge($where, $where_proveedor);
	}
	$get_inventario_productos->where = $where;
	$response = $get_inventario_productos->execute();

	$productos = [];
	foreach ($response["data"] as $key => $value) {
		$value["SUCURSALES"] = $database->count("TBL_INVENTARIO_EXISTENCIAS", ["ID_PRODUCTO" => $value["ID_PRODUCTO"]]);
		$value["EXISTENCIAS"] = $database->select("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_PRODUCTO" => $value["ID_PRODUCTO"], "ID_UBICACION" => $_REQUEST['ubi']])[0];
		array_push($productos, $value);
	}
	$response["data"] = $productos;

	print_r(json_encode($response));
}, $entidad . "get_inventario_productos");

// ================  GET ALL PRODUCTS SIN FILTROS ================= 
$get_inventario_all_productos = new GetDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inventario_all_productos->columns = ["TBL_INVENTARIO_PRODUCTOS.ID", "IMAGEN", "SKU", "NOMBRE", "CATEGORIA", "DESCRIPCION", "ACTIVO", "CONTABLE", "CARACTERISTICAS", "PRECIO", "CANTIDAD", "TBL_INVENTARIO_EXISTENCIAS.ID_INSTANCIA", "ID_PRODUCTO", "ID_UBICACION", "LIMITE", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inventario_all_productos->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inventario_all_productos->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $_REQUEST['ubi'], "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1, "ORDER" => ["TBL_INVENTARIO_PRODUCTOS.FECHA_CREACION" => "DESC"]];
$router->map('GET', "$entidad/all/productos/", function () {
	global $get_inventario_all_productos, $INSTANCIA, $database;
	$response = $get_inventario_all_productos->execute();
	print_r(json_encode($response));
}, $entidad . "get_inventario_all_productos");

// ================  GET ALL PRODUCTS FILTRADO ================= 
$router->map('GET', "$entidad/productos/filtrado/", function () {
	global $INSTANCIA, $database;
	$caracteristicas = []; // Arreglo para almacenar productos con características
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$categoria = $_REQUEST["categoria"];
	$proveedor = $_REQUEST["proveedor"];
	$editorial = $_REQUEST["editorial"];
	$ubicacion = $_REQUEST['ubi'];
	$buscar = $_REQUEST["buscar"];
	$status = $_REQUEST["status"];
	$orden_fecha = $_REQUEST["orden_fecha"];
	$orden_nombre = $_REQUEST["orden_nombre"];
	$orden_existencias = $_REQUEST["orden_existencias"];

	if ($_REQUEST["status"] == "activos") {
		$where_activo = " AND ACTIVO = 1";
		$where .= $where_activo;
	}
	if ($_REQUEST["status"] == "archivados") {
		$where_archivados = " AND ACTIVO = 0";
		$where .= $where_archivados;
	}
	if ($_REQUEST["status"] == "borradores") {
		$where_borradores = " AND BORRADOR = 1";
		$where .= $where_borradores;
	}


	if ($_REQUEST["status"] == "archivados") {
		$where_archivado = " AND ARCHIVADO = 0";
		$where .= $where_archivado;
	}
	if ($_REQUEST["status"] == "todos") {
		$where_todos = " AND ARCHIVADO = 0";
		$where .= $where_todos;
	}


	if ($_REQUEST["categoria"] != "") {
		$where_categoria = " AND CATEGORIA = '$categoria'";
		$where .= $where_categoria;
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] != "") {
		//seprar por espacios
		$editoriales = explode(" ", $editorial);
		if (count($editoriales) <= 2) {
			$editoriales = $editorial;
		}
		$where_proveedor_edit = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '%\' AND CARACTERISTICAS LIKE \'%\"EDITORIAL\":\"' . $editoriales[0] . '%\'';
		$where .= $where_proveedor_edit;
	}
	if ($_REQUEST["proveedor"] != "" && $_REQUEST["editorial"] == "") {
		$where_proveedor = ' AND CARACTERISTICAS LIKE \'%"PROVEEDOR":"' . $proveedor . '"%\'';
		$where .= $where_proveedor;
	}
	if ($_REQUEST["editorial"] != "" && $_REQUEST["proveedor"] == "") {
		//seprar por espacios
		$editoriales = explode(" ", $editorial);
		if (count($editoriales) <= 2) {
			$editoriales = $editorial;
		}
		$where_editorial = ' AND CARACTERISTICAS LIKE \'%\"EDITORIAL\":\"' . $editoriales[0] . '%\'';
		$where .= $where_editorial;
	}
	if ($_REQUEST["buscar"] != "") {
		$where_buscar = " AND (CATEGORIA LIKE '%$buscar%' OR SKU LIKE '%$buscar%' OR DESCRIPCION LIKE '%$buscar%' OR NOMBRE LIKE '%$buscar%' OR CARACTERISTICAS LIKE '%$buscar%') ";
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
	$response["data"] = $database->query("SELECT TBL_INVENTARIO_PRODUCTOS.ID, IMAGEN, SKU,NOMBRE,CATEGORIA,CONTABLE,CARACTERISTICAS, PRECIO,CANTIDAD,ID_PRODUCTO, LIMITE, ACTIVO, BORRADOR FROM TBL_INVENTARIO_PRODUCTOS JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_INVENTARIO_PRODUCTOS.ID=TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA AND ID_UBICACION = $ubicacion $where")->fetchAll();
	$response["last"] = $database->last();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$productos = [];
	foreach ($response["data"] as $key => $value) {
		// Decodificar las características JSON en un objeto PHP
		$caracteristicas = json_decode($value["CARACTERISTICAS"]);
		// Agregar el objeto de características al arreglo
        $value["CARACTERISTICAS"] = $caracteristicas;
		$value["SUCURSALES"] = $database->count("TBL_INVENTARIO_EXISTENCIAS", ["ID_PRODUCTO" => $value["ID_PRODUCTO"]]);
		$value["EXISTENCIAS"] = $database->select("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_PRODUCTO" => $value["ID_PRODUCTO"], "ID_UBICACION" => $_REQUEST['ubi']])[0];
		array_push($productos, $value);
	}
	$response["data"] = $productos;
	$response["where"] = $where;

	print_r(json_encode($response));
}, $entidad . "get_inventario_productos_filtrado");

// ================  GET SINGLE PRODUCT ================= 

$get_inv_producto = new GetByDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inv_producto->columns = ["CATEGORIA", "ACCESO_DIRECTO_INV", "SKU", "NOMBRE", "IMAGEN", "PRECIO", "DESCRIPCION", "LIMITE", "CARACTERISTICAS", "ID_PRODUCTO", "ID_UBICACION", "CONTABLE", "CANTIDAD", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inv_producto->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inv_producto->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1, "TBL_INVENTARIO_PRODUCTOS.ID" => $_REQUEST['id']];
$router->map('GET', "$entidad/producto/", function () {
	global $get_inv_producto;
	$response = $get_inv_producto->execute();
	print_r(json_encode($response));
}, $entidad . "get_inv_producto");

// ================  GET SINGLE PRODUCTOO (VISTA MULTISUCURSAL) ================= 

$get_inv_productoo = new GetByDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inv_productoo->columns = ["CATEGORIA", "ACCESO_DIRECTO_INV", "SKU", "NOMBRE", "IMAGEN", "DESCRIPCION", "CARACTERISTICAS", "TIPO_CATEGORIA"];
$get_inv_productoo->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_PRODUCTOS.ID" => $_REQUEST['id']];
$router->map('GET', "$entidad/productoo/", function () {
	global $get_inv_productoo;
	$response = $get_inv_productoo->execute();
	print_r(json_encode($response));
}, $entidad . "get_inv_productoo");

// ================  GET SINGLE PRODUCT SKU ================= 

$get_inv_sku_producto = new GetByDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inv_sku_producto->columns = ["CATEGORIA", "SKU", "NOMBRE", "PRECIO", "ID_PRODUCTO", "ID_UBICACION", "CANTIDAD", "CARACTERISTICAS", "TIPO_COSTO", "VAL_COSTO"];
$get_inv_sku_producto->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inv_sku_producto->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "SKU" => $_REQUEST['sku']];
$router->map('GET', "$entidad/sku/producto/", function () {
	global $get_inv_sku_producto;
	$response = $get_inv_sku_producto->execute();
	print_r(json_encode($response));
}, $entidad . "get_inv_sku_producto");


// ================  GET SINGLE PRODUCT CON CARACTERISTICAS ================= 

$get_inv_producto_ = new GetByDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inv_producto_->columns = ["CARACTERISTICAS", "ID_PRODUCTO", "NOMBRE", "ID_UBICACION", "CATEGORIA"];
$get_inv_producto_->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inv_producto_->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $_REQUEST['ubi'], "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1, "TBL_INVENTARIO_PRODUCTOS.ID" => $_REQUEST['id']];
$router->map('GET', "$entidad/producto/caracteristicas/", function () {
	global $get_inv_producto_;
	$response = $get_inv_producto_->execute();
	print_r(json_encode($response));
}, $entidad . "get_inv_producto_");

// ================  GET CARACTERISTICAS=============== 
$get_inv_adicionales1_ = new GetDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_inv_adicionales1_->columns = ["CARACTERISTICA", "TBL_INVENTARIO_CATEGORIAS.CATEGORIA", "TBL_INVENTARIO_CARACTERISTICAS.ID", "DESCRIPCION"];
$get_inv_adicionales1_->join = ["[><]TBL_INVENTARIO_CARACTERISTICAS" => ["ID" => "ID_CATEGORIA"]];
$get_inv_adicionales1_->where = ["TBL_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_CATEGORIAS.ACTIVO" => '1'];

//CARACTERÍSTICAS PARA TODAS LAS CATEGORÍAS
$get_inv_adicionales2_ = new GetDBOperation("TBL_INVENTARIO_CARACTERISTICAS");
$get_inv_adicionales2_->columns = ["CARACTERISTICA", "ID", "DESCRIPCION"];
$get_inv_adicionales2_->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CATEGORIA" => null];

$router->map('GET', "$entidad/producto/caracteristicas_adicionales/", function () {
	global $get_inv_adicionales1_, $get_inv_adicionales2_;
	$response1 = $get_inv_adicionales1_->execute();
	$response2 = $get_inv_adicionales2_->execute();
	$data = [];

	if ($response1["response"] == "success") {
		$data = $response1["data"];
	}

	if ($response2["response"] == "success") {
		$data = array_merge($data, $response2["data"]);
	}

	$response = array(
		"response" => "success",
		"message" => "Datos obtenidos",
		"data" => $data
	);

	print_r(json_encode($response));
}, $entidad . "get_inv_adicionales_");
// ================  GET SINGLE CATEGORIA ================= 

$get_inv_categoria_ = new GetDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_inv_categoria_->columns = ["ID", "TBL_INVENTARIO_CATEGORIAS.CATEGORIA"];
$get_inv_categoria_->where = ["TBL_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => '1'];
$router->map('GET', "$entidad/producto/carategoria/", function () {
	global $get_inv_categoria_;
	$response = $get_inv_categoria_->execute();

	print_r(json_encode($response));
}, $entidad . "get_inv_categoria_");
// ================  GET SINGLE CARACTERISTICAS ================= 

$get_inv_adicional_ = new GetByDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_inv_adicional_->columns = ["CARACTERISTICA", "ID_CATEGORIA", "TBL_INVENTARIO_CATEGORIAS.CATEGORIA", "TBL_INVENTARIO_CARACTERISTICAS.ID", "DESCRIPCION"];
$get_inv_adicional_->join = ["[><]TBL_INVENTARIO_CARACTERISTICAS" => ["ID" => "ID_CATEGORIA"]];
$get_inv_adicional_->where = ["TBL_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_CARACTERISTICAS.ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/producto/caracteristica_adicional/", function () {
	global $get_inv_adicional_;
	$response = $get_inv_adicional_->execute();

	print_r(json_encode($response));
}, $entidad . "get_inv_adicional_");

// ================  GET SINGLE CARACTERISTICAS (CATEGORIA NULL) ================= 

$get_inv_cat_null_ = new GetByDBOperation("TBL_INVENTARIO_CARACTERISTICAS");
$get_inv_cat_null_->columns = ["CARACTERISTICA", "ID_CATEGORIA", "ID", "DESCRIPCION"];
$get_inv_cat_null_->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/producto/caracteristica_cat_null/", function () {
	global $get_inv_cat_null_;
	$response = $get_inv_cat_null_->execute();

	print_r(json_encode($response));
}, $entidad . "get_inv_cat_null_");

// ================ UPDATE CARACTERISTICAS PRODUCTO =================

$router->map('PUT', "$entidad/producto/caracteristicas/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Datos Actualizados", "id" => 0];

	$json = file_get_contents("php://input");
	$producto = json_decode($json);

	$database->update(
		"TBL_INVENTARIO_PRODUCTOS",
		[
			"CARACTERISTICAS" => $producto->CARACTERISTICAS,
			"USUARIO_ACTUALIZACION" => $USUARIO,
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $producto->ID_PRODUCTO
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "_update_inventario_producto_caracteristicas");

$router->map('GET', "$entidad/inventario_agotar/", function () {
	global $database, $INSTANCIA;
	$ubi = $_REQUEST['ubi'];
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$usuarios = $database->query(
		"SELECT IMAGEN,SKU,NOMBRE,CATEGORIA,CARACTERISTICAS,PRECIO,CANTIDAD,ID_PRODUCTO,LIMITE FROM TBL_INVENTARIO_PRODUCTOS INNER JOIN TBL_INVENTARIO_EXISTENCIAS ON TBL_INVENTARIO_PRODUCTOS.ID = TBL_INVENTARIO_EXISTENCIAS.ID_PRODUCTO
		WHERE TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA AND ID_UBICACION =  $ubi AND TBL_INVENTARIO_PRODUCTOS.ACTIVO = 1 AND LIMITE >= CANTIDAD AND CONTABLE = 'T' ORDER BY TBL_INVENTARIO_PRODUCTOS.FECHA_CREACION DESC"
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	/* $response['last']= $database -> last();		 */
	$response["data"] = $usuarios;
	print_r(json_encode($response));
}, $entidad . "get_inventario_agotar");

// ================ GET DETALLES ADICIONALES SEGUN CATEGORÍA ================= 
$get_caracteristicas_producto_segun_categoria1 = new GetDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_caracteristicas_producto_segun_categoria1->columns = ["CARACTERISTICA", "CATEGORIA", "TBL_INVENTARIO_CARACTERISTICAS.ID", "DESCRIPCION"];
$get_caracteristicas_producto_segun_categoria1->join = ["[><]TBL_INVENTARIO_CARACTERISTICAS" => ["TBL_INVENTARIO_CATEGORIAS.ID" => "ID_CATEGORIA"]];
$get_caracteristicas_producto_segun_categoria1->where = ["TBL_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_CATEGORIAS.ACTIVO" => '1', "CATEGORIA" => $_REQUEST["categoria"]];

//CARACTERÍSTICAS PARA TODAS LAS CATEGORÍAS
$get_caracteristicas_producto_segun_categoria2 = new GetDBOperation("TBL_INVENTARIO_CARACTERISTICAS");
$get_caracteristicas_producto_segun_categoria2->columns = ["CARACTERISTICA", "ID", "DESCRIPCION"];
$get_caracteristicas_producto_segun_categoria2->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CATEGORIA" => null];

$router->map('GET', "$entidad/producto/caracteristicas_adicionales_segun_categoria/", function () {
	global $get_caracteristicas_producto_segun_categoria1, $get_caracteristicas_producto_segun_categoria2;
	$response1 = $get_caracteristicas_producto_segun_categoria1->execute();
	$response2 = $get_caracteristicas_producto_segun_categoria2->execute();
	$data = [];

	if ($response1["response"] == "success") {
		$data = $response1["data"];
	}

	if ($response2["response"] == "success") {
		$data = array_merge($data, $response2["data"]);
	}

	$response = array(
		"response" => "success",
		"message" => "Datos obtenidos",
		"data" => $data
	);
	print_r(json_encode($response));
}, $entidad . "get_caracteristicas_del_producto_segun_categoria");

// ================ GET DETALLES ADICIONALES ================= 
$router->map('GET', "$entidad/producto/caracteristicas_adicionales_/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$categoria = $_REQUEST["categoria"];
	$id = $_REQUEST["id"];
	$where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id];
	$producto = $database->select("TBL_INVENTARIO_PRODUCTOS", ["ID", "CARACTERISTICAS"], $where);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$where_2 = ["TBL_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, "CATEGORIA" => $categoria, "ACTIVO" => "1"];
	$car['CARACTERISTICA'] = array();
	foreach ($producto as $key => $carateristica) {
		$nombre = json_decode($carateristica['CARACTERISTICAS']);
		foreach ($nombre as $k => $clave) {
			array_push($car['CARACTERISTICA'], $k);
		}
	}
	if (count($car['CARACTERISTICA']) > 0) $where_2 = $where_2 + ["CARACTERISTICA[!]" => $car['CARACTERISTICA']];
	$get_caracteristica = new GetDBOperation("TBL_INVENTARIO_CATEGORIAS");
	$get_caracteristica->columns = ["CARACTERISTICA", "TBL_INVENTARIO_CATEGORIAS.CATEGORIA", "TBL_INVENTARIO_CARACTERISTICAS.ID"];
	$get_caracteristica->join = ["[><]TBL_INVENTARIO_CARACTERISTICAS" => ["ID" => "ID_CATEGORIA"]];
	$get_caracteristica->where = $where_2;
	$response = $get_caracteristica->execute();
	/* $response['last']= $database -> last(); */
	print_r(json_encode($response));
}, $entidad . "get_inventario_carateritica");

// ================ DELETE DETALLES ADICIONALES ================= 
$router->map("DELETE", "$entidad/producto/caracteristicas_delete/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Producto Inactivado"];

	$database->update(
		"TBL_INVENTARIO_CARACTERISTICAS",
		["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $_REQUEST["id"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_eliminar_carateristica");

//================================= INSERT - CARACTERISTICA===================
$insert_caracteristica = new InsertDBOperation("TBL_INVENTARIO_CARACTERISTICAS", ["CARACTERISTICA", "ID_CATEGORIA", "DESCRIPCION"]);
$insert_caracteristica->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_caracteristica->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map("POST", "$entidad/producto_carateristica/", function () {
	global $insert_caracteristica, $database, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$ad = json_decode($json);

	$response = $insert_caracteristica->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inven_caracteristica");

// ==================== UPDATE-CARACTERISTICA==========================
$update_inv_caracteristica = new UpdateDBOperation("TBL_INVENTARIO_CARACTERISTICAS", ["CARACTERISTICA", "ID_CATEGORIA", "DESCRIPCION"], "ID");
$update_inv_caracteristica->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map("PUT", "$entidad/carateristica_editar/", function () {
	global $update_inv_caracteristica, $database, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$ad = json_decode($json);

	$response = $update_inv_caracteristica->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inv_caracteristica");


// ================ GET CATEGORIAS ================= 


$get_inventario_categorias = new GetDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_inventario_categorias->columns = ["ID", "CATEGORIA"];
$get_inventario_categorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/categorias/", function () {
	global $get_inventario_categorias;
	$response = $get_inventario_categorias->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_categorias");

// ================ GET SUCURSALES ================= 

$get_inventario_ubicaciones = new GetDBOperation("TBL_INVENTARIO_UBICACIONES");
$get_inventario_ubicaciones->columns = ["ID", "NOMBRE", "DIRECCION", "TIPO"];
$get_inventario_ubicaciones->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/ubicaciones/", function () {
	global $get_inventario_ubicaciones;
	$response = $get_inventario_ubicaciones->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_ubicaciones");

// ================ GET SUCURSALES FOR USER ================= 

$get_inventario_ubicaciones_user = new GetDBOperation("TBL_INVENTARIO_UBICACIONES");
$get_inventario_ubicaciones_user->columns = ["ID", "NOMBRE"];
$get_inventario_ubicaciones_user->join = ["[><]TBL_INVENTARIO_UBICACION_USUARIO" => ["ID" => "ID_UBICACION"]];
$get_inventario_ubicaciones_user->where = ["TBL_INVENTARIO_UBICACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_UBICACION_USUARIO.ID_USUARIO" => $USUARIO, "TBL_INVENTARIO_UBICACIONES.ACTIVO" => 1];
$router->map('GET', "$entidad/ubicaciones_user/", function () {
	global $get_inventario_ubicaciones_user;
	$response = $get_inventario_ubicaciones_user->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_ubicaciones_user");

// ================ GET URL SITIO FOR USER ================= 

$get_url_sitio_user = new GetDBOperation("TBL_WEBSITE_SITIOS");
$get_url_sitio_user->columns = ["DOMINIO"];
$get_url_sitio_user->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/url_sitio_user/", function () {
	global $get_url_sitio_user;
	$response = $get_url_sitio_user->execute();
	print_r(json_encode($response));
}, $entidad . "url_sitio_user_");

// ================ GET SUCURSAL BY ID =============== 

$get_inv_ubi_by_id = new GetDBOperation("TBL_INVENTARIO_UBICACIONES");
$get_inv_ubi_by_id->columns = ["ID", "NOMBRE"];
$get_inv_ubi_by_id->where = ["ID" => $_REQUEST["ubi"]];
$router->map('GET', "$entidad/get_ubicacion/", function () {
	global $get_inv_ubi_by_id;
	$response = $get_inv_ubi_by_id->execute();

	print_r(json_encode($response));
}, $entidad . "get_inv_ubi_by_id");


// ================ GET SINGLE UBICACION ================= 

$get_inventario_ubicacion = new GetByDBOperation("TBL_INVENTARIO_UBICACIONES");
$get_inventario_ubicacion->columns = ["ID", "NOMBRE", "DIRECCION", "TIPO"];
$get_inventario_ubicacion->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["ubicacion"]];
$router->map('GET', "$entidad/ubicacion/", function () {
	global $get_inventario_ubicacion;
	$response = $get_inventario_ubicacion->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_ubicacion");

// ================ INSERT UBICACION ================= 

$insert_inventario_ubicacion = new InsertDBOperation("TBL_INVENTARIO_UBICACIONES", ["NOMBRE", "DIRECCION", "TIPO"]);
$insert_inventario_ubicacion->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_inventario_ubicacion->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map('POST', "$entidad/ubicacion/", function () {
	global $insert_inventario_ubicacion;
	$response = $insert_inventario_ubicacion->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inventario_ubicacion");

// ================ UPDATE UBICACION ================= 

$update_inventario_ubicacion = new UpdateDBOperation("TBL_INVENTARIO_UBICACIONES", ["NOMBRE", "DIRECCION", "TIPO"], "ID");
$update_inventario_ubicacion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/ubicacion/", function () {
	global $update_inventario_ubicacion;
	$response = $update_inventario_ubicacion->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inventario_ubicacion");

// ================ GET SHORCUTS  =================


$router->map('GET', "$entidad/shortcuts/", function () {
	global $INSTANCIA, $database;
	if ($_REQUEST["status"] == "todos") {
		$where = ["ID_INSTANCIA" => $INSTANCIA];
	} else if ($_REQUEST["status"] == "archivados") {
		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 0];
	} else {
		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	}
	$get_inventario_shortcuts = new GetDBOperation("TBL_INVENTARIO_ACCESOS_DIRECTOS");
	$get_inventario_shortcuts->columns = "*";
	$get_inventario_shortcuts->where = $where;
	$response = $get_inventario_shortcuts->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_shortcuts");

// ================ GET SHORCUT  =================

$get_inventario_shortcut = new GetByDBOperation("TBL_INVENTARIO_ACCESOS_DIRECTOS");
$get_inventario_shortcut->columns = "*";
$get_inventario_shortcut->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"], "ACTIVO" => 1];
$router->map('GET', "$entidad/shortcut/", function () {
	global $get_inventario_shortcut;
	$response = $get_inventario_shortcut->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_shortcut");

// ================ INSERT SHORTCUT ==================

$insert_inventario_shortcut = new InsertDBOperation("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["NOMBRE", "IMAGEN"]);
$insert_inventario_shortcut->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_inventario_shortcut->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map("POST", "$entidad/shortcut/", function () {
	global $insert_inventario_shortcut, $database, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$ad = json_decode($json);
	if ($database->has("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $ad->NOMBRE, "ACTIVO" => 1])) {
		$response = ["response" => "warning", "message" => "Existe un acceso directo con el mismo nombre"];
		print_r(json_encode($response));
		die();
	} else if ($database->has("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $ad->NOMBRE, "ACTIVO" => 0])) {
		$database->update("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["ACTIVO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $ad->NOMBRE]);
		$response = ["response" => "success", "message" => "Shortcut activado"];
		print_r(json_encode($response));
		die();
	}
	$response = $insert_inventario_shortcut->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inventario_shortcut");

// ================ UPDATE SHORCUT ==================

$update_inventario_shortcut = new UpdateDBOperation("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["NOMBRE", "IMAGEN"], "ID");
$update_inventario_shortcut->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map("PUT", "$entidad/shortcut/", function () {
	global $update_inventario_shortcut, $database, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$ad = json_decode($json);
	if ($database->has("TBL_INVENTARIO_ACCESOS_DIRECTOS", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => $ad->NOMBRE, "ID[!]" => $ad->ID])) {
		$response = ["response" => "warning", "message" => "Existe un acceso directo con el mismo nombre"];
		print_r(json_encode($response));
		die();
	}
	$response = $update_inventario_shortcut->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inventario_shortcut");


// ================ GET SHORCUTS JOIN PRODUCTS =================

$get_inventario_shortcuts_products = new GetDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inventario_shortcuts_products->columns = ["TBL_INVENTARIO_PRODUCTOS.ID", "TBL_INVENTARIO_PRODUCTOS.NOMBRE", "PRECIO' ", "TBL_INVENTARIO_PRODUCTOS.IMAGEN"];
$get_inventario_shortcuts_products->join = ["[><]TBL_INVENTARIO_ACCESOS_DIRECTOS" => ["ACCESO_DIRECTO_INV" => "ID"], "[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inventario_shortcuts_products->where = ["TBL_INVENTARIO_ACCESOS_DIRECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_ACCESOS_DIRECTOS.ID" => $_REQUEST['id_ad'], "TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION" => $_REQUEST["ubi"], "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1];
$router->map('GET', "$entidad/shortcuts/productos/", function () {
	global $get_inventario_shortcuts_products;
	$response = $get_inventario_shortcuts_products->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_shortcuts_products");

// ================ GET UBICACIONES BY USUARIO ================= 

$get_inventario_ubicaciones_by_usuario = new GetDBOperation("TBL_INVENTARIO_UBICACION_USUARIO");
$get_inventario_ubicaciones_by_usuario->join = ["[><]TBL_INVENTARIO_UBICACIONES" => ["ID_UBICACION" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
$get_inventario_ubicaciones_by_usuario->columns = ["ID", "NOMBRE"];
$get_inventario_ubicaciones_by_usuario->where = ["TBL_INVENTARIO_UBICACION_USUARIO.ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $USUARIO];
$router->map('GET', "$entidad/ubicaciones_by_usuario/", function () {
	global $get_inventario_ubicaciones_by_usuario;
	$response = $get_inventario_ubicaciones_by_usuario->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_ubicaciones_by_usuario");

// ================ GET EXISTENCIAS BY PRODUCTO - UBICACIONES(permisos) ================= 

$get_inventario_existencias_by_producto_ubicaciones = new GetDBOperation("TBL_INVENTARIO_EXISTENCIAS");
$get_inventario_existencias_by_producto_ubicaciones->columns = ["TBL_INVENTARIO_EXISTENCIAS.ID", "ID_UBICACION", "CONTABLE", "CONTABLE", "CANTIDAD", "LIMITE", "PRECIO", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO", "NOMBRE(UBICACION)"];
$get_inventario_existencias_by_producto_ubicaciones->join = ["[><]TBL_INVENTARIO_UBICACIONES" => ["ID_UBICACION" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
$get_inventario_existencias_by_producto_ubicaciones->where = ["TBL_INVENTARIO_EXISTENCIAS.ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $_REQUEST["producto"], "ID_UBICACION" => $_REQUEST["ubicaciones"]];
$router->map('GET', "$entidad/existencias_by_producto_ubicaciones/", function () {
	global $get_inventario_existencias_by_producto_ubicaciones;
	$response = $get_inventario_existencias_by_producto_ubicaciones->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_existencias_by_producto_ubicaciones");

// ================ GET SINGLE EXISTENCIA ================= 

$get_inventario_existencia = new GetByDBOperation("TBL_INVENTARIO_EXISTENCIAS");
$get_inventario_existencia->columns = ["ID", "ID_UBICACION", "CONTABLE", "CONTABLE", "CANTIDAD", "LIMITE", "PRECIO", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inventario_existencia->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["existencia"]];
$router->map('GET', "$entidad/existencia/", function () {
	global $get_inventario_existencia;
	$response = $get_inventario_existencia->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_existencia");

// ================= INSERT EXISTENCIA ================= 

$insert_inventario_existencia = new InsertDBOperation("TBL_INVENTARIO_EXISTENCIAS", ["ID_UBICACION", "ID_PRODUCTO", "CONTABLE", "CANTIDAD", "LIMITE", "PRECIO", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"]);
$insert_inventario_existencia->add_external_value("USUARIO_CREACION", $USUARIO);
$insert_inventario_existencia->add_external_value("ID_INSTANCIA", $INSTANCIA);

$router->map("POST", "$entidad/existencia/", function () {
	global $insert_inventario_existencia, $database, $INSTANCIA;

	$json =	file_get_contents("php://input");
	$existencia = json_decode($json);
	$id = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $existencia->ID_UBICACION, "ID_PRODUCTO" => $existencia->ID_PRODUCTO]);
	if ($id) {
		$response = ["response" => "warning", "message" => "Ya hay un registro de existencias de este producto en esta ubicación", "id" => $id];
		print_r(json_encode($response));
		die();
	}
	$response = $insert_inventario_existencia->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inventario_existencia");

// ================= UPDATE EXISTENCIA ================= 
$router->map("PUT", "$entidad/existencia/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$json = file_get_contents("php://input");
	$existencia = json_decode($json);

	$edit = [];
	$where = ["ID_INSTANCIA" => $INSTANCIA];

	if ($existencia->ID) {
		$where = array_merge($where, ["ID" => $existencia->ID]);
	}

	if ($existencia->ID_UBICACION) {
		$edit = array_merge($where, ["ID_UBICACION" => $existencia->ID_UBICACION]);
	}
	if ($existencia->CONTABLE) {
		$edit = array_merge($edit, ["CONTABLE" => $existencia->CONTABLE]);
	}
	if ($existencia->CANTIDAD >= 0) {
		$edit = array_merge($edit, ["CANTIDAD" => $existencia->CANTIDAD]);
	}
	if ($existencia->LIMITE) {
		$edit = array_merge($edit, ["LIMITE" => $existencia->LIMITE]);
	}
	if ($existencia->PRECIO) {
		$edit = array_merge($edit, ["PRECIO" => $existencia->PRECIO]);
	}
	if ($existencia->ADQUISICION) {
		$edit = array_merge($edit, ["ADQUISICION" => $existencia->ADQUISICION]);
	}
	if ($existencia->TIPO_COSTO) {
		$edit = array_merge($edit, ["TIPO_COSTO" => $existencia->TIPO_COSTO]);
	}
	if ($existencia->VAL_COSTO) {
		$edit = array_merge($edit, ["VAL_COSTO" => $existencia->VAL_COSTO]);
	}
	$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
	$idproducto = $_REQUEST["producto"];
	$id = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $existencia->ID_UBICACION, "ID_PRODUCTO" => $idproducto, "ID[!]" => $existencia->ID]);
	if ($id) {
		$response = ["response" => "warning", "message" => "Ya hay un registro de existencias de este producto en esta ubicación", "id" => $id];
		print_r(json_encode($response));
		die();
	}
	$database->update("TBL_INVENTARIO_EXISTENCIAS", $edit, $where);

	$response = ["response" => "success", "message" => "Datos actualizados", "id" => $id . 'ww'];

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	} else if ($existencia->CONTABLE == "T") {
		$where = [
			"ID" => $idproducto,
			"ID_INSTANCIA" => $INSTANCIA
		];
		$articulo = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
		$where = [
			"ID_PRODUCTO" => $idproducto,
			"ID_UBICACION" => $existencia->ID_UBICACION
		];
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
		$cantidad_nueva = $cant_anterior - $existencia->CANTIDAD;
		$to_insert = [
			"ID_UBICACION" => $existencia->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $idproducto,
			"NOMBRE_PRODUCTO" => $articulo,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $existencia->CANTIDAD,
			"CONCEPTO" => 'Modifica las existencias de un producto en la vista (actualizar un producto)',
			"USUARIO_ACTUALIZACION" => $USUARIO
		];
		$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
	}
	print_r(json_encode($response));
}, $entidad . "_update_inventario_existencia");

// ================= UPDATE EXISTENCIA BY PRODUCTO================= 
$router->map("PUT", "$entidad/existencia_by_producto/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$json = file_get_contents("php://input");
	$existencia = json_decode($json);

	$edit = [];
	$where = ["ID_INSTANCIA" => $INSTANCIA];
	if ($existencia->ID_PRODUCTO) {
		$where = array_merge($where, ["ID_PRODUCTO" => $existencia->ID_PRODUCTO]);
	}
	if ($existencia->ID_UBICACION) {
		$where = array_merge($where, ["ID_UBICACION" => $existencia->ID_UBICACION]);
	}

	if ($existencia->CONTABLE) {
		$edit = array_merge($edit, ["CONTABLE" => $existencia->CONTABLE]);
	}
	if ($existencia->CANTIDAD >= 0) {
		$edit = array_merge($edit, ["CANTIDAD" => $existencia->CANTIDAD]);
	}
	if ($existencia->LIMITE) {
		$edit = array_merge($edit, ["LIMITE" => $existencia->LIMITE]);
	}
	if ($existencia->PRECIO) {
		$edit = array_merge($edit, ["PRECIO" => $existencia->PRECIO]);
	}
	if ($existencia->ADQUISICION) {
		$edit = array_merge($edit, ["ADQUISICION" => $existencia->ADQUISICION]);
	}
	if ($existencia->TIPO_COSTO) {
		$edit = array_merge($edit, ["TIPO_COSTO" => $existencia->TIPO_COSTO]);
	}
	if ($existencia->VAL_COSTO) {
		$edit = array_merge($edit, ["VAL_COSTO" => $existencia->VAL_COSTO]);
	}
	$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
	$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_existencia]);

	$database->update("TBL_INVENTARIO_EXISTENCIAS", $edit, $where);

	$response = ["response" => "success", "message" => "Datos actualizados"];

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	} else if ($existencia->CONTABLE == "T") {
		$where = [
			"ID" => $existencia->ID_PRODUCTO,
			"ID_INSTANCIA" => $INSTANCIA
		];
		$articulo = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
		$where = [
			"ID_PRODUCTO" => $existencia->ID_PRODUCTO,
			"ID_UBICACION" => $existencia->ID_UBICACION
		];
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
		$to_insert = [
			"ID_UBICACION" => $existencia->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $existencia->ID_PRODUCTO,
			"NOMBRE_PRODUCTO" => $articulo,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $existencia->CANTIDAD,
			"CONCEPTO" => 'Modifica la existencia en la vista (actualizar un producto)',
			"USUARIO_ACTUALIZACION" => $USUARIO
		];
		$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
	}
	print_r(json_encode($response));
}, $entidad . "_update_inventario_existencia_by_id");


// ================= UPDATE EXISTENCIA BY PRODUCTO-UBICACION ================= 
$router->map('PUT', "$entidad/existencia_by_producto_ubicacion/", function () {
	global  $INSTANCIA, $USUARIO, $database;

	$json = file_get_contents("php://input");
	$existencia = json_decode($json);

	$edit = [];
	$where = ["ID_INSTANCIA" => $INSTANCIA];
	if ($existencia->ID_PRODUCTO) {
		$where = array_merge($where, ["ID_PRODUCTO" => $existencia->ID_PRODUCTO]);
	}
	if ($existencia->ID_UBICACION) {
		$where = array_merge($where, ["ID_UBICACION" => $existencia->ID_UBICACION]);
	}

	if ($existencia->CONTABLE) {
		$edit = array_merge($edit, ["CONTABLE" => $existencia->CONTABLE]);
	}
	if ($existencia->CANTIDAD >= 0) {
		$edit = array_merge($edit, ["CANTIDAD" => $existencia->CANTIDAD]);
	}
	if ($existencia->LIMITE) {
		$edit = array_merge($edit, ["LIMITE" => $existencia->LIMITE]);
	}
	if ($existencia->PRECIO) {
		$edit = array_merge($edit, ["PRECIO" => $existencia->PRECIO]);
	}
	if ($existencia->ADQUISICION) {
		$edit = array_merge($edit, ["ADQUISICION" => $existencia->ADQUISICION]);
	}
	if ($existencia->TIPO_COSTO) {
		$edit = array_merge($edit, ["TIPO_COSTO" => $existencia->TIPO_COSTO]);
	}
	if ($existencia->VAL_COSTO) {
		$edit = array_merge($edit, ["VAL_COSTO" => $existencia->VAL_COSTO]);
	}
	$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
	$database->update("TBL_INVENTARIO_EXISTENCIAS", $edit, $where);

	$response = ["response" => "success", "message" => "Datos actualizados"];

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	} else {
		$where = [
			"ID" => $existencia->ID_PRODUCTO,
			"ID_INSTANCIA" => $INSTANCIA
		];
		$articulo = $database->get("TBL_INVENTARIO_PRODUCTOS", "NOMBRE", $where);
		$where = [
			"ID_PRODUCTO" => $existencia->ID_PRODUCTO,
			"ID_UBICACION" => $existencia->ID_UBICACION
		];
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
		$cantidad_nueva = $cant_anterior - $existencia->CANTIDAD;
		if ($cant_anterior < $existencia->CANTIDAD) {
			$concepto = "Modificación en la existencia por devolución";
		} else {
			$concepto = "Modificación en la existencia por cambio";
		}
		$to_insert = [
			"ID_UBICACION" => $existencia->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $existencia->ID_PRODUCTO,
			"NOMBRE_PRODUCTO" => $articulo,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $existencia->CANTIDAD,
			"CONCEPTO" => $concepto,
			"USUARIO_ACTUALIZACION" => $USUARIO
		];
		$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
	}

	print_r(json_encode($response));
}, $entidad . "_update_existencia_by_producto_ubicacion");

// ================ GET CATEGORIAS ACTIVAS =================

$router->map('GET', "$entidad/categorias/activas/", function () {
	global $database, $INSTANCIA;
	$db_response = $database->query(
		"SELECT ID, CATEGORIA FROM TBL_INVENTARIO_CATEGORIAS WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1"
	)->fetchAll();

	$db_response_2 = $database->query(
		"
				SELECT C.ID, C.CATEGORIA, COUNT(*) AS 'CANTIDAD'
				FROM TBL_INVENTARIO_CATEGORIAS C
				INNER JOIN TBL_INVENTARIO_PRODUCTOS P
				ON C.CATEGORIA = P.CATEGORIA
				WHERE C.ID_INSTANCIA =45 AND C.ACTIVO = 1
				GROUP BY C.ID
			"
	)->fetchAll();

	for ($i = 0; $i < count($db_response); $i++) {
		$db_response[$i]["CANTIDAD"] = 0;
		for ($j = 0; $j < count($db_response_2); $j++) {
			if ($db_response[$i]["ID"] == $db_response_2[$j]["ID"]) {
				$db_response[$i]["CANTIDAD"] = $db_response_2[$j]["CANTIDAD"];
			}
		}
	}

	$response = [
		"response" => "success",
		"message" => "Datos obtenidos",
		"data" => $db_response
	];

	print_r(json_encode($response));
}, $entidad . "_get_inventario_categorias_activas");

// ================  GET SINGLE CATEGORIA ================= 

$get_inventario_categoria = new GetByDBOperation("TBL_INVENTARIO_CATEGORIAS");
$get_inventario_categoria->columns = ["ID", "CATEGORIA"];
$get_inventario_categoria->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/categoria/", function () {
	global $get_inventario_categoria;
	$response = $get_inventario_categoria->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inventario_categoria");

// ================ INSERTAR CATEGORIA ================= 
$insert_inventario_categoria = new InsertDBOperation("TBL_INVENTARIO_CATEGORIAS", ["CATEGORIA", "FECHA_CREACION"]);
$insert_inventario_categoria->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_inventario_categoria->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map("POST", "$entidad/categoria/", function () {
	global $insert_inventario_categoria, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$response = $insert_inventario_categoria->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_inventario_categoria");

// ==================== UPDATE-CATEGORIA==========================
$update_inv_categoria = new UpdateDBOperation("TBL_INVENTARIO_CATEGORIAS", ["CATEGORIA", "FECHA_ACTUALIZACION"], "ID");
$update_inv_categoria->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map("PUT", "$entidad/categoria/", function () {
	global $update_inv_categoria, $INSTANCIA;
	$json =	file_get_contents("php://input");
	$response = $update_inv_categoria->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inv_categoria");

// =============== DELETE: INACTIVE CATEGORIA ==================

$router->map("DELETE", "$entidad/categoria/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Categoria deshabiliatada"];
	if (!$database->has("TBL_INVENTARIO_CATEGORIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]])) {
		$response = ["response" => "error", "message" => "La categoría que buscas no existe"];
		print_r(json_encode($response));
		die();
	}
	$database->update(
		"TBL_INVENTARIO_CATEGORIAS",
		["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $_REQUEST["id"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_eliminar_categoria");

// =============== PUT: MOVER EXISTENCIAS ==================
$router->map("PUT", "$entidad/existencias/mover/", function () {
	global  $INSTANCIA, $USUARIO, $database;

	$request =	json_decode(file_get_contents("php://input"));
	$response = ["response" => "success", "message" => "Existencias actualizadas"];

	$carrito = $request->carrito;

	foreach ($carrito as $producto) {
		$existe_en_destino = $database->has(
			'TBL_INVENTARIO_EXISTENCIAS',
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $producto->ID_PRODUCTO,
				'ID_UBICACION' => $request->destino
			]
		);

		$where = [
			"ID_PRODUCTO" => $producto->ID_PRODUCTO,
			"ID_UBICACION" => $request->origen,
		];
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);

		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => $request->origen,
			"ID_PRODUCTO" => $producto->ID_PRODUCTO
		];
		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
		$cant_nueva = $cant_anterior - $producto->CANTIDAD_EN_CARRITO;

		$to_insert = [
			"ID_UBICACION" => $request->origen,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $producto->ID_PRODUCTO,
			"NOMBRE_PRODUCTO" => $producto->NOMBRE,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $cant_nueva,
			"CONCEPTO" => "Modifica la existencia (resta) al realizar una transferencia",
			"USUARIO_ACTUALIZACION" => $USUARIO
		];
		$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);


		$cantidad_actual = $database->get(
			"TBL_INVENTARIO_EXISTENCIAS",
			"CANTIDAD",
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $producto->ID_PRODUCTO,
				'ID_UBICACION' => $request->origen
			]
		);
		if ($cantidad_actual - $producto->CANTIDAD_EN_CARRITO < 0) {
			$response = [
				"response" => "error_existencias",
				"message" => "No existen las existencias necesarias para realizar esta transferencia.",
				"cantidad" => $cantidad_actual
			];
			print_r(json_encode($response));
			die();
		}

		$database->update(
			'TBL_INVENTARIO_EXISTENCIAS',
			[
				'CANTIDAD[-]' => $producto->CANTIDAD_EN_CARRITO,
			],
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $producto->ID_PRODUCTO,
				'ID_UBICACION' => $request->origen,
				'TIPO_COSTO' => $producto->TIPO_COSTO,
				'VAL_COSTO' => $producto->VAL_COSTO
			]
		);

		if ($existe_en_destino) {
			$where = [
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"ID_UBICACION" => $request->destino,
			];
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);

			$where = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_UBICACION" => $request->destino,
				"ID_PRODUCTO" => $producto->ID_PRODUCTO
			];
			$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);
			$cant_nueva = $cant_anterior + $producto->CANTIDAD_EN_CARRITO;

			$to_insert = [
				"ID_UBICACION" => $request->destino,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"NOMBRE_PRODUCTO" => $producto->NOMBRE,
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => $cant_anterior,
				"CANTIDAD_NUEVA" => $cant_nueva,
				"CONCEPTO" => "Modifica la existencia (suma) al realizar una transferencia",
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);

			$database->update(
				'TBL_INVENTARIO_EXISTENCIAS',
				[
					'CANTIDAD[+]' => $producto->CANTIDAD_EN_CARRITO,
				],
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $producto->ID_PRODUCTO,
					'ID_UBICACION' => $request->destino,
				]
			);
			//Revisión de null o vacíos en TIPO_COSTO, VAL_COSTO y ADQUISICIÓN en el destino.
			$tipo_costo_destinatario = $database->get(
				"TBL_INVENTARIO_EXISTENCIAS",
				"TIPO_COSTO",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $producto->ID_PRODUCTO,
					'ID_UBICACION' => $request->destino
				]
			);
			$val_costo_destinatario = $database->get(
				"TBL_INVENTARIO_EXISTENCIAS",
				"VAL_COSTO",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $producto->ID_PRODUCTO,
					'ID_UBICACION' => $request->destino
				]
			);
			$adquisicion_destinatario = $database->get(
				"TBL_INVENTARIO_EXISTENCIAS",
				"ADQUISICION",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $producto->ID_PRODUCTO,
					'ID_UBICACION' => $request->destino
				]
			);

			if ($tipo_costo_destinatario === null || $val_costo_destinatario === NULL || $tipo_costo_destinatario === "") {
				$database->update(
					'TBL_INVENTARIO_EXISTENCIAS',
					[
						'TIPO_COSTO' => $producto->TIPO_COSTO,
					],
					[
						'ID_INSTANCIA' => $producto->ID_INSTANCIA,
						'ID_PRODUCTO' => $producto->ID_PRODUCTO,
						'ID_UBICACION' => $request->destino,
					]
				);
			}
			if ($val_costo_destinatario === null || $val_costo_destinatario === NULL || $val_costo_destinatario === "") {
				$database->update(
					'TBL_INVENTARIO_EXISTENCIAS',
					[
						'VAL_COSTO' => $producto->VAL_COSTO,
					],
					[
						'ID_INSTANCIA' => $producto->ID_INSTANCIA,
						'ID_PRODUCTO' => $producto->ID_PRODUCTO,
						'ID_UBICACION' => $request->destino,
					]
				);
			}
			if ($adquisicion_destinatario === null || $adquisicion_destinatario === NULL || $adquisicion_destinatario === "") {
				$database->update(
					'TBL_INVENTARIO_EXISTENCIAS',
					[
						'ADQUISICION' => $producto->ADQUISICION,
					],
					[
						'ID_INSTANCIA' => $producto->ID_INSTANCIA,
						'ID_PRODUCTO' => $producto->ID_PRODUCTO,
						'ID_UBICACION' => $request->destino,
					]
				);
			}
			//Fin revisión
		} else {
			$database->insert(
				'TBL_INVENTARIO_EXISTENCIAS',
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $producto->ID_PRODUCTO,
					'ID_UBICACION' => $request->destino,
					'CANTIDAD' => $producto->CANTIDAD_EN_CARRITO,
					'PRECIO' => $producto->PRECIO,
					'TIPO_COSTO' => $producto->TIPO_COSTO,
					'VAL_COSTO' => $producto->VAL_COSTO
				]
			);

			$where = [
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"ID_UBICACION" => $request->destino,
			];
			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);

			$to_insert = [
				"ID_UBICACION" => $request->destino,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"NOMBRE_PRODUCTO" => $producto->NOMBRE,
				"ID_EXISTENCIA" => $id_existencia,
				"CANTIDAD_ANTERIOR" => 0,
				"CANTIDAD_NUEVA" => $producto->CANTIDAD_EN_CARRITO,
				"CONCEPTO" => "Nueva existencia al realizar una transferencia",
				"USUARIO_ACTUALIZACION" => $USUARIO
			];
			$database->insert("TBL_INVENTARIO_BITACORA", $to_insert);
		}
	}

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_mover_existencias");

// =============== GET: VENTAS POR PRODUCTO CON y SIN FECHA ==================

$router->map("GET", "$entidad/ventas-producto/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success"];
	$id_producto = $_REQUEST['id'];
	// Detalles de costo
	$detalles_costo = $database->select(
		'TBL_INVENTARIO_EXISTENCIAS',
		["TIPO_COSTO", "VAL_COSTO"],
		["ID" => $_REQUEST['id'], "ID_INSTANCIA" => $INSTANCIA]
	);

	// consulta con condición de fecha
	$WHERE = "WHERE `TBL_POS_VENTAS`.`ID_INSTANCIA`={$INSTANCIA} AND `TBL_POS_VENTAS`.`ACTIVO`=1 AND `TBL_CUSTOM_ELDESASTRE_REM_VENTAS`.`ID_PRODUCTO`={$id_producto} AND `TBL_CUSTOM_ELDESASTRE_REMISIONES`.`ACTIVO`=1";
	if (@$_REQUEST['fecha']) {
		$FECHA = $_REQUEST['fecha'];
		$WHERE .= " AND DATE(FECHA_CREACION) = '$FECHA'";
	}
	$ventas_totales = $database->select('TBL_POS_VENTAS', [
		"[><]TBL_INVENTARIO_UBICACIONES" => ["ID_UBICACION" => "ID"],
		"[><]TBL_CUSTOM_ELDESASTRE_REM_VENTAS" => ["ID" => "ID_VENTA"],
		"[><]TBL_CUSTOM_ELDESASTRE_REMISIONES" => ["TBL_CUSTOM_ELDESASTRE_REM_VENTAS.ID_REMISION" => "ID"]
	], [
		"TBL_POS_VENTAS.ID",
		"TBL_POS_VENTAS.FECHA_CREACION",
		"TBL_POS_VENTAS.PRODUCTOS",
		"TBL_POS_VENTAS.ID_UBICACION",
		"TBL_INVENTARIO_UBICACIONES.NOMBRE(NOMBRE_UBICACION)",
		"TBL_CUSTOM_ELDESASTRE_REMISIONES.NOMBRE(NOMBRE_REMISION)",
		"TBL_CUSTOM_ELDESASTRE_REM_VENTAS.ID_REMISION"
	], $database->raw($WHERE));

	// [ "[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"] ];
	
	// $remision = $database->select(
	// 	'TBL_CUSTOM_ELDESASTRE_REM_VENTAS',
	// 	[
	// 		'[>]TBL_CUSTOM_ELDESASTRE_REMISIONES' => ['ID_REMISION' => 'ID']
	// 	],
	// 	[
	// 		'TBL_CUSTOM_ELDESASTRE_REM_VENTAS.ID_REMISION',
	// 		'TBL_CUSTOM_ELDESASTRE_REMISIONES.NOMBRE',
	// 		'TBL_CUSTOM_ELDESASTRE_REM_VENTAS.ID_VENTA'
	// 	],
	// 	[
	// 		'ID_PRODUCTO' => $id_producto,
	// 		// "ORDER" => [
	// 		// 	'TBL_CUSTOM_ELDESASTRE_REM_VENTAS.ID_REMISION' => 'DESC'
	// 		// ],
	// 		"LIMIT" => 1
	// 	]
	// );

	// mapeo de array
	$ventas = array_map(function ($venta) {

		$venta_return = ["ID" => $venta['ID'], "UBICACION" => $venta['NOMBRE_UBICACION'], "ID_REMISION" => $venta['ID_REMISION'], "NOMBRE_REMISION" => $venta["NOMBRE_REMISION"], "FECHA_CREACION" => $venta['FECHA_CREACION'], 'PRODUCTOS' => []];

		$venta['PRODUCTOS'] = json_decode($venta['PRODUCTOS']);

		$venta['PRODUCTOS'] = array_filter($venta['PRODUCTOS'], function ($producto) {
			return $producto->ID_PRODUCTO == $_REQUEST['id'];
		});

		if (sizeof($venta['PRODUCTOS']) > 0) {
			foreach ($venta['PRODUCTOS'] as $producto) {
				$venta_return['PRODUCTOS'][] = $producto;
			}
		}
		return $venta_return;
	}, $ventas_totales);

	$ventas_return = [];
	foreach ($ventas as $ventaResult) {
		if (sizeof($ventaResult['PRODUCTOS']) > 0) {
			$ventas_return[] = $ventaResult;
		}
	}




	$response['data'] = $ventas_return;
	$response['costo'] = $detalles_costo;

	print_r(json_encode($response));
}, $entidad . "_ventas_producto");

// =============== GET: HUARACHES CANALES DE VENTA ==================

$router->map("GET", "$entidad/huaraches-canales-venta/", function () {
	global $database;
	$response = ["response" => "success"];

	$canales_venta = $database->select('TBL_CUSTOM_HUARACHES_CANALES_VENTA', ['ID', 'NOMBRE_CANAL_VENTA']);

	$response['data'] = $canales_venta;

	print_r(json_encode($response));
}, $entidad . "_huaraches_canales_venta");

// =============== GET: HUARACHES CANAL DE VENTA ==================
$get_inventario_canal_venta = new GetByDBOperation("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS");
$get_inventario_canal_venta->columns = ["TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS.ID", "PRECIO", "NOMBRE_CANAL_VENTA"];
$get_inventario_canal_venta->join = ["[><]TBL_CUSTOM_HUARACHES_CANALES_VENTA" => ["ID_CANAL" => "ID"]];
$get_inventario_canal_venta->where = ["TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS.ID" => $_REQUEST["id"]];
$router->map("GET", "$entidad/huaraches-canal-venta/", function () {
	global $get_inventario_canal_venta;
	$response = $get_inventario_canal_venta->execute();
	print_r(json_encode($response));
}, $entidad . "_huaraches_canal_venta");

// =============== DELETE: HUARACHES CANAL DE VENTA ==================
$router->map("DELETE", "$entidad/huaraches-canal-venta/", function () {
	global $database;
	$response = ["response" => "success", "messsage" => "Datos actualizado(s)"];
	$canales_venta = $database->update("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", ["ACTIVO" => null], ["ID" => $_REQUEST["id"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "messsage" => "No se actualizaron registros", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_delete_huaraches_canal_venta");

// =============== GET: HUARACHES PRECIOS ASOCIADOS CANALES ==================

$router->map("GET", "$entidad/huaraches-precios-canales/[i:id]/", function ($id) {
	global $database;
	$response = ["response" => "success"];

	$precios_canales = $database->select('TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS', [
		"[><]TBL_CUSTOM_HUARACHES_CANALES_VENTA" => ["ID_CANAL" => "ID"]
	], [
		"TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS.ID (ID)",
		"TBL_CUSTOM_HUARACHES_CANALES_VENTA.NOMBRE_CANAL_VENTA (NOMBRE_CANAL_VENTA)",
		"TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS.PRECIO (PRECIO)"
	], [
		"ID_PRODUCTO" => $id,
		"TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS.ACTIVO" => 1
	]);

	$response['data'] = $precios_canales;

	print_r(json_encode($response));
}, $entidad . "_huaraches_precios_canales");

// =============== POST: HUARACHES PRECIOS ASOCIADOS CANALES ==================

$router->map("POST", "$entidad/huaraches-precios-canales/", function () {
	global $database;
	$response = ["response" => "success"];
	$data = json_decode(file_get_contents('php://input'));
	// VALIDACIONES
	if ($database->has("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", ['ID_PRODUCTO' => $data->id_producto, 'ID_CANAL' => $data->id_canal, "ACTIVO" => 1])) {
		$response = ["response" => "warning", "message" => "Ya se le asigno un producto un precio a este canal de ventas", "error" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$res = $database->insert('TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS', [
		'ID_PRODUCTO' => $data->id_producto,
		'ID_CANAL' => $data->id_canal,
		'PRECIO' => $data->precio
	]);

	$response['data'] = $res;

	print_r(json_encode($response));
}, $entidad . "_post_huaraches_precios_canales");

// =============== PUT: HUARACHES PRECIOS ASOCIADOS CANALES ==================

$router->map("PUT", "$entidad/huaraches-precios-canales/[i:id]/", function ($id) {
	global $database;
	$response = ["response" => "success"];
	$data = json_decode(file_get_contents('php://input'));

	$database->update('TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS', [
		'PRECIO' => $data->precio
	], [
		'ID' => $id
	]);

	print_r(json_encode($response));
}, $entidad . "_put_huaraches_precios_canales");

// ================ UPDATE UBICACION ================= 

$update_inventario_eliminar = new UpdateDBOperation("TBL_INVENTARIO_UBICACIONES", ["ACTIVO"], "ID");
$update_inventario_eliminar->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/eliminar_ubicacion/", function () {
	global $update_inventario_eliminar;
	$response = $update_inventario_eliminar->execute();
	print_r(json_encode($response));
}, $entidad . "_update_inventario_eliminar");

// ================ DELETE SHORTCUTS =================
$router->map("DELETE", "$entidad/shortcut/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response" => "success", "message" => "Accesos eliminados"];
	$request = json_decode(file_get_contents("php://input"));
	$accesos = $request->accesos;

	foreach ($accesos as $acceso) {
		$database->update(
			"TBL_INVENTARIO_ACCESOS_DIRECTOS",
			["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO],
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $acceso]
		);
	}

	if ($database->error()[1] > 0) {
		$response = ["response" => "errorr", "message" => $database->error()[2]];
		$response["last"] = $database->last();
		echo json_encode($response);
		die();
	}


	echo json_encode($response);
}, $entidad . "_inventario_eliminar_shortcut");

// ================  GET SINGLE PRODUCTO-EXISTANICAS ================= 

$get_inv_producto_existencias = new GetByDBOperation("TBL_INVENTARIO_PRODUCTOS");
$get_inv_producto_existencias->columns = ["CATEGORIA", "ACCESO_DIRECTO_INV", "SKU", "NOMBRE", "IMAGEN", "PRECIO", "DESCRIPCION", "LIMITE", "CARACTERISTICAS", "ID_PRODUCTO", "ID_UBICACION", "CONTABLE", "CANTIDAD", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO"];
$get_inv_producto_existencias->join = ["[><]TBL_INVENTARIO_EXISTENCIAS" => ["ID" => "ID_PRODUCTO"]];
$get_inv_producto_existencias->where = ["TBL_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_PRODUCTOS.ACTIVO" => 1, "TBL_INVENTARIO_PRODUCTOS.ID" => $_REQUEST['id'], "TBL_INVENTARIO_EXISTENCIAS.ID_UBICACION" => $_REQUEST['ubicacion']];
$router->map('GET', "$entidad/producto/existencias/", function () {
	global $get_inv_producto_existencias;
	$response = $get_inv_producto_existencias->execute();
	print_r(json_encode($response));
}, $entidad . "_get_inv_producto_exitencias");
// ============== GET SINGLE PRECIO POR MAYOREO =================
$router->map('GET', "$entidad/producto/precio_mayoreo/", function () {
	global $database;
	$id = $_REQUEST['id'];
	$canal = $_REQUEST['canal'];
	$nombre_canal = $database->get("TBL_CUSTOM_HUARACHES_CANALES_VENTA", "ID", ["NOMBRE_CANAL_VENTA" => $canal]);
	$precio = $database->get("TBL_CUSTOM_HUARACHES_PRECIOS_ASOCIADOS", "PRECIO", ["ID_PRODUCTO" => $id, "ID_CANAL" => $nombre_canal, "ACTIVO" => 1]);
	$response = ["response" => "success", "data" => $precio];
	print_r(json_encode($response));
}, $entidad . "_get_producto_precio_mayoreo");

// ================  GET BITACORA ================= 
$get_bitacora = new GetDBOperation("TBL_INVENTARIO_BITACORA");
$id_producto = $_REQUEST['id_pro'];
$fecha_inicial = $_REQUEST["fecha_inicial"];
$fecha_final = $_REQUEST["fecha_final"];
$tipo_movimiento = $_REQUEST["tipo_movimiento"];
$ubicacion_sucursal = $_REQUEST['ubi'];

//Verificacion de numero de sucursal
if ($ubicacion_sucursal == "" || $ubicacion_sucursal == null) {
	$ubicacion_sucursal = 1;
}

$where = ["TBL_INVENTARIO_BITACORA.ID_INSTANCIA" => $INSTANCIA, "TBL_INVENTARIO_BITACORA.ID_UBICACION" => $ubicacion_sucursal, "ORDER" => ["TBL_INVENTARIO_BITACORA.FECHA_CREACION" => "DESC"]];

$get_bitacora->join = ["[><]TBL_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"], "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_ACTUALIZACION" => "ID"]];
$get_bitacora->columns = [
	"TBL_INVENTARIO_BITACORA.ID", "TBL_INVENTARIO_BITACORA.ID_INSTANCIA", "TBL_INVENTARIO_BITACORA.NOMBRE_PRODUCTO", "TBL_INVENTARIO_PRODUCTOS.SKU", "TBL_INVENTARIO_PRODUCTOS.IMAGEN", "TBL_SUPERADMIN_USUARIOS.NOMBRE", "TBL_INVENTARIO_BITACORA.CANTIDAD_ANTERIOR", "TBL_INVENTARIO_BITACORA.CANTIDAD_NUEVA", "TBL_INVENTARIO_BITACORA.CONCEPTO",
	"TBL_INVENTARIO_BITACORA.NOMBRE_ARCHIVO", "TBL_INVENTARIO_BITACORA.FECHA_CREACION"
];

//Filtros
//Producto
if ($id_producto) {
	$where_pro = ["TBL_INVENTARIO_BITACORA.ID_PRODUCTO" => $id_producto];
	$where = array_merge($where, $where_pro);
}

//Fecha
if ($fecha_final != "" && $fecha_final != "") {
	$where_fecha = ["TBL_INVENTARIO_BITACORA.FECHA_CREACION[<>]" => [$fecha_inicial, $fecha_final]];
	$where = array_merge($where, $where_fecha);
}

//Movimiento
if ($tipo_movimiento) {
	$where_movimiento = ['OR' => ["TBL_INVENTARIO_BITACORA.CONCEPTO[~]" => $tipo_movimiento]];
	$where = array_merge($where, $where_movimiento);
}

$get_bitacora->where = $where;

$router->map('GET', "$entidad/bitacora/", function () {
	global $get_bitacora;
	$response = $get_bitacora->execute();
	print_r(json_encode($response));
}, $entidad . "get_bitacora");

// ================ GET CONCEPTOS EN BITACORA  ================= 

$router->map('GET', "$entidad/bitacora/conceptos/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos obtenidos"];

	$response["data"] = $database->query("SELECT DISTINCT CONCEPTO FROM TBL_INVENTARIO_BITACORA WHERE ID_INSTANCIA = $INSTANCIA  ORDER BY CONCEPTO ASC")->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "get_bitacora_conceptos");

// ================ CARGA MASIVA DE PRECIOS POR CANAL DE VENTAS DESDE EXCEL ================= 

$router->map('PUT', "$entidad/bulk/productos/costos_nulos/", function () {

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_actualizados, $lineas_de_error, $productos_no_encontrados, $producto, $sku_cantidad, $sku_duplicados, $sku;
	$response = [];

	$json = file_get_contents("php://input");
	$producto =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/public/' . $producto->FILE;

	//Verifica que el archivo exista
	if (!file_exists($inputFileName)) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}

	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);
	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);

	$columnas = $sheet_data[0];

	$i_columnas = [];

	$columnas_requeridas = ["SKU", "COSTO"];
	$columnas_opcionales = ["NOMBRE", "ADQUISICION", "TIPO_COSTO", "BORRADOR"];
	//$columnas_adicionales = [];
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
		// if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas) && $columnas[$i] != "") {
		// 	array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		// }
	}

	$registros_actualizados = 0;
	$lineas_de_error = [];
	$productos_no_encontrados = [];
	$sku_cantidad = 0;
	$sku_duplicados = [];
	$sku = [];

	// Crea un rollback, en caso de algun error no inserta o actualiza los datos

	$database->action(function ($database) {
		// se acceden a las variables del scope
		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $productos_no_encontrados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku;
		for ($i = 1; $i < count($sheet_data); $i++) {
			if (is_null($sheet_data[$i][0])) {
				break;
			}
			$skuTrim = trim(utf8_decode($sheet_data[$i][$i_columnas["SKU"]]), " \t\n\r\0\x0B\xA0");
			$producto_id = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "SKU" => $skuTrim]);
			if ($producto_id && $database->has("TBL_INVENTARIO_EXISTENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto_id, "VAL_COSTO" => null])) {
				$borrador = intval(trim($sheet_data[$i][$i_columnas["BORRADOR"]]));
				if ($borrador >= 0 && $borrador <= 1) {
					$database->update("TBL_INVENTARIO_PRODUCTOS", ["BORRADOR" => $borrador, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto_id]);
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "error" => $database->error()[2]]);
					}
				}
				$to_update = [
					"VAL_COSTO" => floatval(str_replace("$", "", $sheet_data[$i][$i_columnas["COSTO"]])),
					"USUARIO_ACTUALIZACION" => $USUARIO
				];
				$adquisicon = trim($sheet_data[$i][$i_columnas["ADQUISICION"]]);
				$tipo_costo = trim($sheet_data[$i][$i_columnas["TIPO_COSTO"]]);
				if ($adquisicon) $to_update['ADQUISICION'] = $adquisicon;
				if ($tipo_costo) $to_update['TIPO_COSTO'] = $tipo_costo;
				$where = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $producto_id,
					"VAL_COSTO" => null
				];
				$database->update("TBL_INVENTARIO_EXISTENCIAS", $to_update, $where);
				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i + 1, "sku" => $skuTrim, "error" => $database->error()[2]]);
				}
				$registros_actualizados++;
			} else { // El producto no existe, se omite la actualización
				array_push($productos_no_encontrados, ["linea" => $i + 1, "message" => "No se encontro el producto con el Sku " . $skuTrim]);
			}
		}
		if (count($lineas_de_error) > 0) {
			$response = [
				"response" => "error",
				"message" => (object) $lineas_de_error,
				"count" => count($lineas_de_error)
			];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		// if(count($sku_duplicados) > 0) {
		// 	$response["response"] = "error";
		// 	$response["message"] = "El archivo contiene SKU duplicado(s): " . implode(",",$sku_duplicados);
		// 	print_r(json_encode($response));
		// 	// unlink($inputFileName);
		// 	return false;
		// }
		// if(count($productos_no_encontrados) > 0) {
		// 	$response = ["response"=>"error", 
		// 				"message"=>(object) $productos_no_encontrados,
		// 				"count"=>count($productos_no_encontrados)];
		// 	print_r(json_encode($response));
		// 	// unlink($inputFileName);
		// 	return false;
		// }
	});
	// valida que no existan errores
	if (count($lineas_de_error) == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de productos exitosa";
		$response["actualizados"] = $registros_actualizados;
		print_r(json_encode($response));
		unlink($inputFileName);
	}
}, $entidad . "_inventario_bulk_productos_costos_nulos");



// =============== PUT: MOVER EXISTENCIAS DE ECOMMERCE A INVENTARIO ==================
$router->map("PUT", "$entidad/existencias/mover-ecommerce-inventaro/", function () {
	global  $INSTANCIA, $USUARIO, $database;

	$request =	json_decode(file_get_contents("php://input"));
	$response = ["response" => "success", "message" => "Existencias trasladadas"];

	$carrito = $request->carrito;
	$destino = $request->destino;
	//$response = ["response"=>"success", "message"=>"Existencias trasladadas"];
	foreach ($carrito as $producto) {
		$autor = $database->get("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID"]], "VALOR", ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO" => $producto->ID, "KEY" => "autor-libro"]);
		$editorial = $database->get("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID"]], "VALOR", ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO" => $producto->ID, "KEY" => "editorial-libro"]);
		$proveedor = $database->get("TBL_ECOMMERCE_PRODUCTO_CAR_VAL", ["[><]TBL_ECOMMERCE_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID"]], "VALOR", ["TBL_ECOMMERCE_PRODUCTO_CAR_VAL.ID_PRODUCTO" => $producto->ID, "KEY" => "proveedor-libro"]);
		$caracteristicas = new stdClass();
		if ($proveedor) $caracteristicas->PROVEEDOR = $proveedor;
		if ($editorial) $caracteristicas->EDITORIAL = $editorial;
		if ($autor) $caracteristicas->AUTOR = $autor;
		$validar = $database->has("TBL_INVENTARIO_PRODUCTOS", ["ID_INSTANCIA" => $INSTANCIA, "SKU" => $producto->SKU, "ID_INSTANCIA" => $INSTANCIA]);
		if ($validar) {
			$id_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "SKU" => $producto->SKU]);
			$validar_existencia = $database->has("TBL_INVENTARIO_EXISTENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $id_producto, "ID_UBICACION" => $destino]);
			//var_dump($validar_existencia);
			if ($validar_existencia) {
				$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $id_producto, "ID_UBICACION" => $destino]);
				$cantidad = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", ["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $id_producto, "ID_UBICACION" => $destino]);
				$database->update("TBL_INVENTARIO_EXISTENCIAS", ["CANTIDAD" => $cantidad + $producto->CANTIDAD_EN_CARRITO], ["ID" => $id_existencia]);

				$database->insert(
					"TBL_INVENTARIO_BITACORA",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_UBICACION" => $destino,
						"ID_PRODUCTO" => $id_producto,
						"NOMBRE_PRODUCTO" => $producto->NOMBRE,
						"ID_EXISTENCIA" => $id_existencia,
						"CANTIDAD_ANTERIOR" => $cantidad,
						"CANTIDAD_NUEVA" => $cantidad + $producto->CANTIDAD_EN_CARRITO,
						"CONCEPTO" => "Movimineto de ecommerce a inventario (suma)",
						"NOMBRE_ARCHIVO" => ""
					]
				);
				$existencias = $database->get("TBL_ECOMMERCE_PRODUCTOS", "EXISTENCIAS", ["ID" => $producto->ID]);
				$existencias = $existencias - $producto->CANTIDAD_EN_CARRITO;
				//var_dump($existencias);
				$database->update("TBL_ECOMMERCE_PRODUCTOS", ["EXISTENCIAS" => $existencias], ["ID" => $producto->ID]);
			} else {
				$database->insert(
					"TBL_INVENTARIO_EXISTENCIAS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $id_producto,
						"ID_UBICACION" => $destino,
						"CANTIDAD" => $producto->CANTIDAD_EN_CARRITO,
						"PRECIO" => $producto->PRECIO_ORIGINAL,
					]

				);
				$id_existencia = $database->id();
				$database->insert(
					"TBL_INVENTARIO_BITACORA",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_UBICACION" => $destino,
						"ID_PRODUCTO" => $id_producto,
						"NOMBRE_PRODUCTO" => $producto->NOMBRE,
						"ID_EXISTENCIA" => $id_existencia,
						"CANTIDAD_ANTERIOR" => 0,
						"CANTIDAD_NUEVA" => $producto->CANTIDAD_EN_CARRITO,
						"CONCEPTO" => "Insercion por tienda en linea",
						"NOMBRE_ARCHIVO" => ""
					]
				);
				$existencias = $database->get("TBL_ECOMMERCE_PRODUCTOS", "EXISTENCIAS", ["ID" => $producto->ID]);
				$existencias = $existencias - $producto->CANTIDAD_EN_CARRITO;
				//var_dump($existencias);
				$database->update("TBL_ECOMMERCE_PRODUCTOS", ["EXISTENCIAS" => $existencias], ["ID" => $producto->ID]);
			}
		} else {
			//var_dump($descripcion);
			$database->insert(
				"TBL_INVENTARIO_PRODUCTOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"CATEGORIA" => "Librería",
					"SKU" => $producto->SKU,
					"NOMBRE" => $producto->NOMBRE,
					"IMAGEN" => $producto->IMAGEN,
					"PRECIO_SUGERIDO" => $producto->PRECIO_ORIGINAL,
					"CARACTERISTICAS" => json_encode($caracteristicas),
				]
			);
			$id_producto = $database->id();
			$database->insert(
				"TBL_INVENTARIO_EXISTENCIAS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PRODUCTO" => $id_producto,
					"ID_UBICACION" => $destino,
					"CANTIDAD" => $producto->CANTIDAD_EN_CARRITO,
					"PRECIO" => $producto->PRECIO_ORIGINAL,
				]

			);
			$id_existencia = $database->id();
			$database->insert(
				"TBL_INVENTARIO_BITACORA",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_UBICACION" => $destino,
					"ID_PRODUCTO" => $id_producto,
					"NOMBRE_PRODUCTO" => $producto->NOMBRE,
					"ID_EXISTENCIA" => $id_existencia,
					"CANTIDAD_ANTERIOR" => 0,
					"CANTIDAD_NUEVA" => $producto->CANTIDAD_EN_CARRITO,
					"CONCEPTO" => "Insercion por tienda en linea",
					"NOMBRE_ARCHIVO" => ""
				]
			);
			$existencias = $database->get("TBL_ECOMMERCE_PRODUCTOS", "EXISTENCIAS", ["ID" => $producto->ID]);
			$existencias = $existencias - $producto->CANTIDAD_EN_CARRITO;
			//var_dump($existencias);
			$database->update("TBL_ECOMMERCE_PRODUCTOS", ["EXISTENCIAS" => $existencias], ["ID" => $producto->ID]);
		}
	}

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_mover_existencias-a-inventario");
// =============== PUT: MOVER EXISTENCIAS A eCommerce ==================
$router->map("PUT", "$entidad/existencias/mover-ecommerce/", function () {
	global  $INSTANCIA, $USUARIO, $database;
	$request =	json_decode(file_get_contents("php://input"));
	$response = ["response" => "success", "message" => "Existencias trasladadas"];
	$carrito = $request->carrito;

	foreach ($carrito as $producto) {
		$checar = json_decode($producto->CARACTERISTICAS);
		if ($producto->ETIQUETA != "") {
			$etiquetas = $producto->ETIQUETA;
		} else {
			$autores = explode(';', $checar->AUTOR);
			$autores = array_map('trim', $autores);
			$autores_con_comas = implode(', ', $autores);
			$etiquetas = $checar->EDITORIAL . ', ' . $autores_con_comas;
		}
		$caracteristicas = $checar;
		$existe_en_destino = $database->has(
			'TBL_ECOMMERCE_PRODUCTOS',
			[
				'ID_INSTANCIA' => $INSTANCIA,
				"NOMBRE" => $producto->NOMBRE,
			]
		);

		$where = [
			"ID_PRODUCTO" => $producto->ID_PRODUCTO,
			"ID_UBICACION" => $producto->ID_UBICACION,
		];
		/* validar que IMAGEN */
		$permalink = $producto->NOMBRE;
		$permalink = strtr($permalink, " ", "-");
		$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);

		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_UBICACION" => $producto->ID_UBICACION,
			"ID_PRODUCTO" => $producto->ID_PRODUCTO
		];

		$cant_anterior = $database->get("TBL_INVENTARIO_EXISTENCIAS", "CANTIDAD", $where);

		$cant_nueva = $cant_anterior - $producto->CANTIDAD_EN_CARRITO;

		$variable = $database->last();

		$producto->IMAGEN == NULL || $producto->IMAGEN == "" ? $producto->IMAGEN = " " : $producto->IMAGEN = $producto->IMAGEN;

		$producto->DESCRIPCION == NULL || $producto->DESCRIPCION == "" ? $producto->DESCRIPCION = " " : $producto->DESCRIPCION = $producto->DESCRIPCION;

		$to_insertB = [
			"ID_UBICACION" => $producto->ID_UBICACION,
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PRODUCTO" => $producto->ID_PRODUCTO,
			"NOMBRE_PRODUCTO" => $producto->NOMBRE,
			"ID_EXISTENCIA" => $id_existencia,
			"CANTIDAD_ANTERIOR" => $cant_anterior,
			"CANTIDAD_NUEVA" => $cant_nueva,
			"CONCEPTO" => "Modifica la existencia (resta) al realizar una transferencia",
			"USUARIO_ACTUALIZACION" => $USUARIO
		];

		$database->insert("TBL_INVENTARIO_BITACORA", $to_insertB);

		if ($producto->IMAGEN != "" || $producto->IMAGEN != NULL) {
			if ("URL" != "" || "URL" != NULL) {
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $producto->NOMBRE,
					"IMAGEN" => $producto->IMAGEN,
					"URL_IMAGEN_META" => $producto->URL,
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $producto->PRECIO,
					"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
					"PRECIO_FLOAT" => $producto->PRECIO,
					"DESCUENTO" => null,
					"DESCRIPCION" => $producto->DESCRIPCION,
					"PERMALINK" => $permalink,
					"ETIQUETAS" => $etiquetas,
					"SKU" => $producto->SKU,
					"STATUS" => null,
					"ACTIVO" => $producto->ACTIVO,
					"FECHA_CREACION" => $request->FECHA_CREACION,
					"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"USUARIO_CREACION" => $USUARIO
				];
			} else {
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $producto->NOMBRE,
					"IMAGEN" => $producto->IMAGEN,
					"URL_IMAGEN_META" => "",
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $producto->PRECIO,
					"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
					"PRECIO_FLOAT" => $producto->PRECIO,
					"DESCUENTO" => null,
					"DESCRIPCION" => $producto->DESCRIPCION,
					"PERMALINK" => $permalink,
					"ETIQUETAS" => $etiquetas,
					"SKU" => $producto->SKU,
					"STATUS" => null,
					"ACTIVO" => $producto->ACTIVO,
					"FECHA_CREACION" => $request->FECHA_CREACION,
					"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"USUARIO_CREACION" => $USUARIO
				];
			}
		} else {
			if ("URL" != "" || "URL" != NULL) {
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $producto->NOMBRE,
					"IMAGEN" => "",
					"URL_IMAGEN_META" => $producto->URL,
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $producto->PRECIO,
					"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
					"PRECIO_FLOAT" => $producto->PRECIO,
					"DESCUENTO" => null,
					"DESCRIPCION" => $producto->DESCRIPCION,
					"PERMALINK" => $permalink,
					"ETIQUETAS" => $etiquetas,
					"SKU" => $producto->SKU,
					"STATUS" => null,
					"ACTIVO" => $producto->ACTIVO,
					"FECHA_CREACION" => $request->FECHA_CREACION,
					"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"USUARIO_CREACION" => $USUARIO
				];
			} else {
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $producto->NOMBRE,
					"IMAGEN" => "",
					"URL_IMAGEN_META" => "",
					"ALT_IMAGEN" => "",
					"CAPTION_IMAGEN" => "",
					"PRECIO" => $producto->PRECIO,
					"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
					"PRECIO_FLOAT" => $producto->PRECIO,
					"DESCUENTO" => null,
					"DESCRIPCION" => $producto->DESCRIPCION,
					"PERMALINK" => $permalink,
					"ETIQUETAS" => $etiquetas,
					"SKU" => $producto->SKU,
					"STATUS" => null,
					"ACTIVO" => $producto->ACTIVO,
					"FECHA_CREACION" => $request->FECHA_CREACION,
					"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"USUARIO_CREACION" => $USUARIO
				];
			}
		}

		$database->insert("TBL_ECOMMERCE_PRODUCTOS", $to_insert);

		$id_ecommerce = $database->id();

		$database->insert(
			"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $id_ecommerce,
				'ID_CARACTERISTICA' => 18,
				'VALOR' => $caracteristicas->AUTOR
			]
		);

		$database->insert(
			"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $id_ecommerce,
				'ID_CARACTERISTICA' => 19,
				'VALOR' => $caracteristicas->EDITORIAL
			]
		);

		$database->insert(
			"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $id_ecommerce,
				'ID_CARACTERISTICA' => 69,
				'VALOR' => $caracteristicas->PROVEEDOR
			]
		);

		$response['erro'] = $database->last();

		$database->update(
			'TBL_INVENTARIO_EXISTENCIAS',
			[
				'CANTIDAD[-]' => $producto->CANTIDAD_EN_CARRITO,
			],
			[
				'ID_INSTANCIA' => $producto->ID_INSTANCIA,
				'ID_PRODUCTO' => $producto->ID_PRODUCTO,
				"ID_UBICACION" => $producto->ID_UBICACION,
				'TIPO_COSTO' => $producto->TIPO_COSTO,
				'VAL_COSTO' => $producto->VAL_COSTO
			]
		);
		if ($existe_en_destino) {
			$database->update(
				'TBL_ECOMMERCE_PRODUCTOS',
				[
					'ETIQUETAS' => $etiquetas,
					'IMAGEN' => $producto->IMAGEN,
					'EXISTENCIAS[+]' => $producto->CANTIDAD_EN_CARRITO,
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $producto->NOMBRE,
				]
			);
		} else {
			if ($producto->IMAGEN != "" || $producto->IMAGEN != NULL) {
				if ("URL" != "" || "URL" != NULL) {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $producto->NOMBRE,
						"IMAGEN" => $producto->IMAGEN,
						"URL_IMAGEN_META" => $producto->URL,
						"ALT_IMAGEN" => "",
						"CAPTION_IMAGEN" => "",
						"PRECIO" => $producto->PRECIO,
						"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
						"PRECIO_FLOAT" => $producto->PRECIO,
						"DESCUENTO" => null,
						"DESCRIPCION" => $producto->DESCRIPCION,
						"PERMALINK" => $permalink,
						"ETIQUETAS" => $etiquetas,
						"SKU" => $producto->SKU,
						"STATUS" => null,
						"ACTIVO" => $producto->ACTIVO,
						"FECHA_CREACION" => $request->FECHA_CREACION,
						"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"USUARIO_CREACION" => $USUARIO
					];
				} else {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $producto->NOMBRE,
						"IMAGEN" => $producto->IMAGEN,
						"URL_IMAGEN_META" => "",
						"ALT_IMAGEN" => "",
						"CAPTION_IMAGEN" => "",
						"PRECIO" => $producto->PRECIO,
						"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
						"PRECIO_FLOAT" => $producto->PRECIO,
						"DESCUENTO" => null,
						"DESCRIPCION" => $producto->DESCRIPCION,
						"PERMALINK" => $permalink,
						"ETIQUETAS" => $etiquetas,
						"SKU" => $producto->SKU,
						"STATUS" => null,
						"ACTIVO" => $producto->ACTIVO,
						"FECHA_CREACION" => $request->FECHA_CREACION,
						"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"USUARIO_CREACION" => $USUARIO
					];
				}
			} else {
				if ("URL" != "" || "URL" != NULL) {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $producto->NOMBRE,
						"IMAGEN" => " ",
						"URL_IMAGEN_META" => $producto->URL,
						"ALT_IMAGEN" => "",
						"CAPTION_IMAGEN" => "",
						"PRECIO" => $producto->PRECIO,
						"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
						"PRECIO_FLOAT" => $producto->PRECIO,
						"DESCUENTO" => null,
						"DESCRIPCION" => $producto->DESCRIPCION,
						"PERMALINK" => $permalink,
						"ETIQUETAS" => $etiquetas,
						"SKU" => $producto->SKU,
						"STATUS" => null,
						"ACTIVO" => $producto->ACTIVO,
						"FECHA_CREACION" => $request->FECHA_CREACION,
						"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"USUARIO_CREACION" => $USUARIO
					];
				} else {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $producto->NOMBRE,
						"IMAGEN" => " ",
						"URL_IMAGEN_META" => "",
						"ALT_IMAGEN" => "",
						"CAPTION_IMAGEN" => "",
						"PRECIO" => $producto->PRECIO,
						"EXISTENCIAS" => $producto->CANTIDAD_EN_CARRITO,
						"PRECIO_FLOAT" => $producto->PRECIO,
						"DESCUENTO" => null,
						"DESCRIPCION" => $producto->DESCRIPCION,
						"PERMALINK" => $permalink,
						"ETIQUETAS" => $etiquetas,
						"SKU" => $producto->SKU,
						"STATUS" => null,
						"ACTIVO" => $producto->ACTIVO,
						"FECHA_CREACION" => $request->FECHA_CREACION,
						"FECHA_ACTUALIZACION" => $request->FECHA_ACTUALIZACION,
						"USUARIO_ACTUALIZACION" => $USUARIO,
						"USUARIO_CREACION" => $USUARIO
					];
				}
			}
			$database->insert("TBL_ECOMMERCE_PRODUCTOS", $to_insert);

			$id_ecommerce = $database->id();

			$database->insert(
				"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 18,
					'VALOR' => $caracteristicas->AUTOR
				]
			);
			$database->insert(
				"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 19,
					'VALOR' => $caracteristicas->EDITORIAL
				]
			);
			$database->insert(
				"TBL_ECOMMERCE_PRODUCTO_CAR_VAL",
				[
					'ID_INSTANCIA' => $producto->ID_INSTANCIA,
					'ID_PRODUCTO' => $id_ecommerce,
					'ID_CARACTERISTICA' => 69,
					'VALOR' => $caracteristicas->PROVEEDOR
				]
			);
			//$variable = $database ->error();
			$where = [
				"ID_PRODUCTO" => $producto->ID_PRODUCTO,
				"ID_UBICACION" => $producto->ID_UBICACION,
			];

			$id_existencia = $database->get("TBL_INVENTARIO_EXISTENCIAS", "ID", $where);
		}
	}
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad . "_inventario_mover_existencias-ecommerce");

/* metodo secreto para obtener ventas de producto por categoria y periodo */

$router->map( 'GET', "$entidad/ventas-periodo/", function(){
	global $database, $INSTANCIA;

	$response = array();

	$id_ubicacion = 1;
	$fecha_inicial = "2022-07-01";
	$fecha_final = "2023-08-31";

	$select = [
			"TBL_POS_VENTAS.ID",
			"TBL_POS_VENTAS.TIPO_DE_PAGO",
			"TBL_POS_VENTAS.TOTAL",
			"TBL_POS_VENTAS.CAMBIO",
			"TBL_POS_VENTAS.PRODUCTOS",
			"TBL_POS_VENTAS.TIPO_TARJETA",
			"TBL_POS_VENTAS.FECHA_CREACION",
		];

	$from = "TBL_POS_VENTAS";

	$where = [
				'FECHA_CREACION[<>]' => [$fecha_inicial, $fecha_final],
				"TBL_POS_VENTAS.ID_INSTANCIA" => $INSTANCIA, 
				"TBL_POS_VENTAS.ID_UBICACION" => $id_ubicacion,
			];


	/* if ($database->error()[1] > 0) {
		$response["error"] = $database->error()[2];
	} */

	$results = $database->select($from, $select, $where);
	$total = $database->count($from, "*" ,$where);

	for ($i = 0; $i < $total; $i++){
		$productos = json_decode($results[$i]['PRODUCTOS'],true);
		$libreria = [];
		$cafeteria = [];
		$total_libreria = 0;
		$total_cafeteria = 0;
		$articulos_libreria = [];
		$articulos_cafeteria = [];
		foreach ($productos as $p){
			$precio_float = floatval(str_replace(',', '', $p['PRECIO']));
			if($p['CATEGORIA'] == "Cafetería"){
				$articulos_cafeteria[] = $p['ID_PRODUCTO'].' '.$p['NOMBRE'].': Cantidad '.$p['CANTIDAD_EN_CARRITO'].' - $'.$p['PRECIO']; 
				$cafeteria[] = $p;
				$total_cafeteria += $p['CANTIDAD_EN_CARRITO']*$precio_float;
			}
			else{
				$articulos_libreria[] = $p['ID_PRODUCTO'].' '.$p['NOMBRE'].': Cantidad '.$p['CANTIDAD_EN_CARRITO'].' - $'.$p['PRECIO']; 
				$libreria[] = $p;
				$total_libreria += $p['CANTIDAD_EN_CARRITO']*$precio_float;
			}
		}
		$results[$i]["LIBRERIA"] = implode("<br>",$articulos_libreria);
		$results[$i]["CAFETERIA"] = implode("<br>",$articulos_cafeteria);
		$results[$i]["TOTAL_LIBRERIA"] = $total_libreria;
		$results[$i]["TOTAL_CAFETERIA"] = $total_cafeteria;
		unset($results[$i]['PRODUCTOS']);
	}

	
	$response["response"] = "ok";

	$response["data"] = $results;
	$response["total"] = $total;        


	print_r(json_encode($response));

}, $entidad."get_all_ventas");