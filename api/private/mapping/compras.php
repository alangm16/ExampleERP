<?php

$entidad = "private/compras";

// =============== UPLOAD EXCEL PRODUCTOS ORDEN COMPRAS  ==================
	$router->map( 'POST', "$entidad/upload/bulk/productos/en/orden-compra/", function() {
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath . '/bulk_insert/inventario/productos';
		//$output_dir = $global_repopath . '/bulk_insert/inventario/productos';;
		//print_r(scandir($output_dir));
		//print($output_dir);
		//print($_FILES["myFile"]);
		if(isset($_FILES["myFile"]))
		{
			$ret = array();
			
			$response = array();
			
			$error = $_FILES["myFile"]["error"];
		
			if(!is_array($_FILES["myFile"]["name"])) //single file
			{
				$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
				$fileName = $TOKEN."productosParaOrdenCompra.".$ext;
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
		
	}, $entidad."_compras_upload_bulk_productos_ordenes_compra");

// ================ CARGA MASIVA DE PRODUCTOS A ORDENES DE COMPRA DESDE EXCEL ================= 

	$router->map( 'POST', "$entidad/bulk/productos/en/orden-compra/", function(){

		global $global_repopath, $database, $INSTANCIA, $USUARIO;
		global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto,$sku_cantidad,$sku_duplicados,$sku;
		$response = [];
		$json = file_get_contents("php://input"); 
		$producto =	json_decode($json);

		$inputFileType = 'Xlsx';
		$inputFileName = $global_repopath . '/bulk_insert/inventario/productos/'.$producto->FILE;

		
		//Valida que exista orden de compra
		if(!$database->has("TBL_COMPRAS_ORDENES", ["ID" => $producto->ID_ORDEN])){
			$response["response"] = "error";
			$response["message"] = "No se reconocio la orden a la que se agregaran los productos";
			print_r(json_encode($response));
			unlink($inputFileName);
			die();
		}

		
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
			if(is_null($sheet_data[$i]) || $sheet_data[$i] != "") break;
			$sheet_data[$i] = array_map('trim', $sheet_data[$i]);
		}
		$columnas = $sheet_data[0];

		$i_columnas = [];

		$columnas_requeridas = ["SKU", "NOMBRE", "PRECIO", "CANTIDAD", "CATEGORIA"];
		$columnas_opcionales = ["ADQUISICION", "TIPO_COSTO", "COSTO", "IMAGEN", "DESCRIPCION", "LIMITE"];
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
		
		$registros_insertados = 0;
		$registros_actualizados = 0;
		$lineas_de_error = [];
		$sku_cantidad = 0 ;
		$sku_duplicados = [];
		$sku = [];

		// Crea un rollback, en caso de algun error no inserta o actualiza los datos

		$database->action(function($database) {
			// se acceden a las variables del scope
			global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $producto, $sku_cantidad, $sku_duplicados, $sku;
			if($producto->PARA_INVENTARIO) {
				for ($i = 1; $i < count($sheet_data); $i++) {
					if (is_null($sheet_data[$i][0]) ) {
						break;
					}
					for ($j=0; $j < count($columnas_adicionales) ; $j++) { 
						$c = trim($columnas_adicionales[$j]);
						$caracteristicas[$c] = trim($sheet_data[$i][$i_columnas[$c]]);
					}

					$skuTrim = trim(utf8_decode($sheet_data[$i][$i_columnas["SKU"]]), " \t\n\r\0\x0B\xA0");
					$producto_id = $database->get("TBL_INVENTARIO_PRODUCTOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA, "SKU" => $skuTrim]);

					if($producto_id) {
						$to_update = [
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
						$where = [
							"ID" => $producto_id,
							"ID_INSTANCIA" => $INSTANCIA,
						];
						$database->update("TBL_INVENTARIO_PRODUCTOS", $to_update, $where);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}
						$registros_actualizados++;

					} else {
						$to_insert = [
							"ID_INSTANCIA" => $INSTANCIA,
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"SKU" => trim($sheet_data[$i][$i_columnas["SKU"]]),
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"PRECIO_SUGERIDO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"USUARIO_CREACION" => $USUARIO
						];
						$database->insert("TBL_INVENTARIO_PRODUCTOS", $to_insert);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
						}
						$producto_id = $database->id();
						$registros_insertados++;
					}

					// AGREGA O ACTUALIZA LOS DATOS DE PRODUCTO EN LA ORDEN DE COMPRA
					if($database->has("TBL_COMPRAS_ORDENES_PRODUCTOS", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $producto->ID_UBICACION, "ID_ORDEN" => $producto->ID_ORDEN, "ID_PRODUCTO" => $producto_id])) {
						$to_update = [
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"CANTIDAD[+]" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"FECHA_ENTREGADO" => date("Y-m-d H:i:s"),
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
						$where = [
							"ID_INSTANCIA" => $INSTANCIA, 
							"ID_UBICACION" => $producto->ID_UBICACION, 
							"ID_ORDEN" => $producto->ID_ORDEN, 
							"ID_PRODUCTO" => $producto_id
						];
						$database->update("TBL_COMPRAS_ORDENES_PRODUCTOS", $to_update, $where);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}

					} else {
						$to_insert = [
							"ID_INSTANCIA"=>$INSTANCIA,
							"ID_ORDEN" => $producto->ID_ORDEN,
							"ID_PRODUCTO" => $producto_id,
							"ID_UBICACION" => $producto->ID_UBICACION,
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"ENTREGADO" => "T",
							"FECHA_ENTREGADO" => date("Y-m-d H:i:s"),
							"USUARIO_CREACION" => $USUARIO
						];

						$database->insert("TBL_COMPRAS_ORDENES_PRODUCTOS", $to_insert);

						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}

					}

					// ACTUALIZA O AGREGA EXISTENCIAS SI YA EXISTE UN REGISTRO 
					if($database->has("TBL_INVENTARIO_EXISTENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION" => $producto->ID_UBICACION, "ID_PRODUCTO" => $producto_id])) {

						$to_update = [
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CANTIDAD[+]" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
						$where = [
							"ID_INSTANCIA" => $INSTANCIA, 
							"ID_PRODUCTO" => $producto_id,
							"ID_UBICACION" => $producto->ID_UBICACION
						];
						$database->update("TBL_INVENTARIO_EXISTENCIAS", $to_update, $where);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}

					} else {

						$to_insert = [
							"ID_INSTANCIA"=>$INSTANCIA,
							"ID_PRODUCTO" => $producto_id,
							"ID_UBICACION" => $producto->ID_UBICACION,
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"USUARIO_CREACION" => $USUARIO
						];
						$database->insert("TBL_INVENTARIO_EXISTENCIAS", $to_insert);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}

					}
					// VALIDA SKUS DUPLICADOS
					if(in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku)) {
						if(!in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku_duplicados)) {
							array_push($sku_duplicados, trim($sheet_data[$i][$i_columnas["SKU"]]));
							$sku_cantidad ++;
						}
					}
					else {
						array_push($sku, trim($sheet_data[$i][$i_columnas["SKU"]]));
					}
					
				}
			}
			else {
				for ($i = 1; $i < count($sheet_data); $i++) {
					if (is_null($sheet_data[$i][0]) ) {
						break;
					}					
					for ($j=0; $j < count($columnas_adicionales) ; $j++) { 
						$c = trim($columnas_adicionales[$j]);
						$caracteristicas[$c] = trim($sheet_data[$i][$i_columnas[$c]]);
					}
					$skuTrim = trim(utf8_decode($sheet_data[$i][$i_columnas["SKU"]]), " \t\n\r\0\x0B\xA0");
					// AGREGA O ACTUALIZA LOS DATOS DE PRODUCTO EN LA ORDEN DE COMPRA
					if($database->has("TBL_COMPRAS_ORDENES_PRODUCTOS", ["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN" => $producto->ID_ORDEN, "ID_UBICACION" => $producto->ID_UBICACION, "ID_PRODUCTO" => null, "SKU" => $skuTrim])) {
						$to_update = [
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
							"CANTIDAD[+]" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"FECHA_ENTREGADO" => date("Y-m-d H:i:s"),
							"USUARIO_ACTUALIZACION" => $USUARIO
						];
						$where = [
							"ID_INSTANCIA" => $INSTANCIA,  
							"ID_ORDEN" => $producto->ID_ORDEN,
							"ID_UBICACION" => $producto->ID_UBICACION,
							"ID_PRODUCTO" => null, 
							"SKU" => $skuTrim
						];
						$database->update("TBL_COMPRAS_ORDENES_PRODUCTOS", $to_update, $where);
						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}
						$registros_actualizados++;

					} else {
						$to_insert = [
							"ID_INSTANCIA"=>$INSTANCIA,
							"ID_ORDEN" => $producto->ID_ORDEN,
							"ID_PRODUCTO" => null,
							"ID_UBICACION" => $producto->ID_UBICACION,
							"SKU" => $skuTrim,
							"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
							"CATEGORIA" => trim($sheet_data[$i][$i_columnas["CATEGORIA"]]),
							"CARACTERISTICAS" => json_encode($caracteristicas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),							
							"PRECIO" => intval(str_replace("$", "", $sheet_data[$i][$i_columnas["PRECIO"]])),
							"CANTIDAD" => intval($sheet_data[$i][$i_columnas["CANTIDAD"]]),
							"ADQUISICION" => $sheet_data[$i][$i_columnas["ADQUISICION"]],
							"TIPO_COSTO" => $sheet_data[$i][$i_columnas["TIPO_COSTO"]],
							"VAL_COSTO" => $sheet_data[$i][$i_columnas["COSTO"]] ? number_format($sheet_data[$i][$i_columnas["COSTO"]],2) : null,
							"ENTREGADO" => "T",
							"FECHA_ENTREGADO" => date("Y-m-d H:i:s"),
							"USUARIO_CREACION" => $USUARIO
						];

						$database->insert("TBL_COMPRAS_ORDENES_PRODUCTOS", $to_insert);

						if ( $database->error()[1] > 0) {
							array_push($lineas_de_error, ["linea" => $i+1, "error"=> $database->error()[2]]);
						}

						$registros_insertados++;

					}

					// VALIDA SKUS DUPLICADOS
					if(in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku)) {
						if(!in_array(trim($sheet_data[$i][$i_columnas["SKU"]]), $sku_duplicados)) {
							array_push($sku_duplicados, trim($sheet_data[$i][$i_columnas["SKU"]]));
							$sku_cantidad ++;
						}
					}
					else {
						array_push($sku, trim($sheet_data[$i][$i_columnas["SKU"]]));
					}
				}
			}
			//validacion de errores troncar la transaccion si hubo errores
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
				$response["message"] = "El archivo contine SKU duplicado(s): " . implode(",",$sku_duplicados);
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
			print_r(json_encode($response));
			unlink($inputFileName);	
		}

	}, $entidad."_compras_bulk_productos_orden_compra");

// ================ GET ALL ORDENES ================= 
	$get_compras_ordenes = new GetDBOperation("TBL_COMPRAS_ORDENES");
	$get_compras_ordenes->columns = "*";
	$get_compras_ordenes->where = ["TBL_COMPRAS_ORDENES.ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["TBL_COMPRAS_ORDENES.FECHA_CREACION" => "DESC"]];
	$router->map( 'GET', "$entidad/ordenes/", function() {
		global $get_compras_ordenes;
		$response = $get_compras_ordenes->execute();
		print_r(json_encode($response));
	}, $entidad."_get_compras_ordenes");

// ================ GET SINGLE ORDEN ================= 
	$get_compras_orden = new GetByDBOperation("TBL_COMPRAS_ORDENES");
	$get_compras_orden->columns = ["ID", "PROVEEDOR", "NOMBRE", "FACTURA", "STATUS", "FECHA_CREACION", "FECHA_ACTUALIZACION"];
	$get_compras_orden->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["orden"]];
	$router->map( 'GET', "$entidad/orden/", function() {
		global $get_compras_orden;
		$response = $get_compras_orden->execute();
		print_r(json_encode($response));
	}, $entidad."_get_compras_orden");

// ================ INSERT ORDEN ================= 
	$insert_compra_orden = new InsertDBOperation("TBL_COMPRAS_ORDENES", ["PROVEEDOR", "NOMBRE", "FACTURA", "STATUS"]);
	$insert_compra_orden->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_compra_orden->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/orden/", function() {
		global $insert_compra_orden;
		$response = $insert_compra_orden->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_compra_orden");

// ================ UPDATE ORDEN ================= 
	$update_compra_orden = new UpdateDBOperation("TBL_COMPRAS_ORDENES", ["PROVEEDOR", "NOMBRE", "FACTURA", "STATUS"], "ID");
	$update_compra_orden->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/orden/", function() {
		global $update_compra_orden;
		$response = $update_compra_orden->execute();
		print_r(json_encode($response));
	}, $entidad."_update_compra_orden");

// ================ UPDATE ORDEN-STATUS ================= 
	$update_compra_orden_status = new UpdateDBOperation("TBL_COMPRAS_ORDENES", ["STATUS"], "ID");
	$update_compra_orden_status->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/orden/status/", function() {
		global $update_compra_orden_status;
		$response = $update_compra_orden_status->execute();
		print_r(json_encode($response));
	}, $entidad."_update_compra_orden_status");

// ================ GET ALL PROVEEDORES ================= 
	$get_compras_proveedores = new GetDBOperation("TBL_COMPRAS_PROVEEDORES");
	$get_compras_proveedores->columns = "*";
	$get_compras_proveedores->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => "NOMBRE"];
	$router->map( 'GET', "$entidad/proveedores/", function() {
		global $get_compras_proveedores;
		$response = $get_compras_proveedores->execute();
		print_r(json_encode($response));
	}, $entidad."_get_compras_proveedores");

// ================ GET SINGLE ORDEN-PRODUCTO ================= 
	$get_compras_orden_producto = new GetByDBOperation("TBL_COMPRAS_ORDENES_PRODUCTOS");
	$get_compras_orden_producto->columns = "*";
	$get_compras_orden_producto->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["orden_producto"]];
	$router->map( 'GET', "$entidad/orden_producto/", function() {
		global $get_compras_orden_producto, $INSTANCIA, $database;
		$response = $get_compras_orden_producto->execute();
		if($response["response"] == "success") {
			$producto = $response["data"];
			if($producto["ID_PRODUCTO"]) {
				$inv_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE", "SKU", "CATEGORIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto["ID_PRODUCTO"] ]);
				$producto["NOMBRE"] = $inv_producto["NOMBRE"];
				$producto["SKU"] = $inv_producto["SKU"];
				$producto["CATEGORIA"] = $inv_producto["CATEGORIA"];

				$inv_ubicacion = $database->get("TBL_INVENTARIO_UBICACIONES", ["NOMBRE"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto["ID_UBICACION"]]);
				$producto["UBICACION"] = $inv_ubicacion["NOMBRE"];
				$response["data"] = $producto;
			}
		}
		print_r(json_encode($response));
	}, $entidad."_get_compras_orden_producto");

// ================ INSERT ORDEN-PRODUCTO ================= 
	$router->map( 'POST', "$entidad/orden_producto/", function() {
		global $INSTANCIA, $USUARIO, $database, $orden_producto, $response;
		$response = ["response" => "success", "message" => "Registro(s) insertado(s) correctamente"];
		$json = file_get_contents("php://input"); 
		$orden_producto = json_decode($json); 
		$database->insert("TBL_COMPRAS_ORDENES_PRODUCTOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_ORDEN" => $orden_producto->ID_ORDEN,
				"ID_PRODUCTO" => $orden_producto->ID_PRODUCTO,
				"ID_UBICACION" => $orden_producto->ID_UBICACION,
				"SKU" => $orden_producto->SKU,
				"NOMBRE" => $orden_producto->NOMBRE,
				"CATEGORIA" => $orden_producto->CATEGORIA,
				"CANTIDAD" => $orden_producto->CANTIDAD,
				"ADQUISICION" => $orden_producto->ADQUISICION,
				"TIPO_COSTO" => $orden_producto->TIPO_COSTO,
				"VAL_COSTO" => $orden_producto->VAL_COSTO,
				"ENTREGADO" => 'F',
				"USUARIO_CREACION" => $USUARIO,
				"PRECIO" => $orden_producto->PRECIO_SUGERIDO,
				"CARACTERISTICAS" => $orden_producto->CARACTERISTICAS
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se insertaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_insert_compra_orden_producto");

// ================ UPDATE ORDEN-PRODUCTO ================= 
	$router->map( 'PUT', "$entidad/orden_producto/", function() {
		global $INSTANCIA, $USUARIO, $database, $orden_producto, $response;
		$response = ["response" => "success", "message" => "Registro(s) actualizados(s) correctamente"];
		$json = file_get_contents("php://input"); 
		$orden_producto = json_decode($json); 
		$database->update("TBL_COMPRAS_ORDENES_PRODUCTOS", 
			[	
				"ID_PRODUCTO" => $orden_producto->ID_PRODUCTO,
				"SKU" => $orden_producto->SKU,
				"NOMBRE" => $orden_producto->NOMBRE,
				"CATEGORIA" => $orden_producto->CATEGORIA,
				"CANTIDAD" => $orden_producto->CANTIDAD,
				"ADQUISICION" => $orden_producto->ADQUISICION,
				"TIPO_COSTO" => $orden_producto->TIPO_COSTO,
				"VAL_COSTO" => $orden_producto->VAL_COSTO,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $orden_producto->ID,
				"ID_ORDEN" => $orden_producto->ID_ORDEN,
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualziaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_update_compras_orden_producto");

// ================ UPDATE ORDEN-PRODUCTO (SE MARCA CAMPO COMO RECIBIDO) ================= 
	$router->map( 'PUT', "$entidad/orden_producto/entregado/", function() {
		global $INSTANCIA, $USUARIO, $database, $orden_producto, $response;
		$response = ["response" => "success", "message" => "Producto recibido correctamente"];
		$json = file_get_contents("php://input"); 
		$orden_producto = json_decode($json); 
		
		$producto = $database->get("TBL_COMPRAS_ORDENES_PRODUCTOS", ["ID_PRODUCTO", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO", "CANTIDAD"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $orden_producto->ID]);
		
		if($producto["ID_PRODUCTO"]) {
			$orden_producto->ID_PRODUCTO = $producto["ID_PRODUCTO"];
			$orden_producto->ADQUISICION = $producto["ADQUISICION"];
			$orden_producto->TIPO_COSTO = $producto["TIPO_COSTO"];
			$orden_producto->VAL_COSTO = $producto["VAL_COSTO"];
			$orden_producto->CANTIDAD = $producto["CANTIDAD"];
		}

		$database->action(function($database) {
			global $INSTANCIA, $USUARIO, $orden_producto, $response;
			$errores = false;
			$database->update("TBL_COMPRAS_ORDENES_PRODUCTOS", 
				[	
					"ID_UBICACION" => $orden_producto->ID_UBICACION,
					"ENTREGADO" => 'T',
					"FECHA_ENTREGADO" => $_REQUEST["fecha_entregado"],
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $orden_producto->ID,
					"ID_ORDEN" => $orden_producto->ID_ORDEN,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualziaron registro(s)", "error"=>$database->error()[2]];
				$errores = true;
			}
			if($orden_producto->ID_PRODUCTO) {
				$cantidad = $database->get("TBL_INVENTARIO_EXISTENCIAS", ["ID","CANTIDAD"],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PRODUCTO" => $orden_producto->ID_PRODUCTO,
						"ID_UBICACION" => $orden_producto->ID_UBICACION
					]
				);
				if($cantidad) {
					$database->update("TBL_INVENTARIO_EXISTENCIAS",
						[	
							"CANTIDAD" => intval($orden_producto->CANTIDAD) + intval($cantidad["CANTIDAD"]),
							"ADQUISICION" => $orden_producto->ADQUISICION,
							"TIPO_COSTO" => $orden_producto->TIPO_COSTO,
							"VAL_COSTO" => $orden_producto->VAL_COSTO,
							"USUARIO_ACTUALIZACION" => $USUARIO
						],
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $orden_producto->ID_PRODUCTO,
							"ID_UBICACION" => $orden_producto->ID_UBICACION,
						]
					);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"No se actualziaron registro(s)", "error"=>$database->error()[2]];
						$errores = true;
					}
				}else {
					$database->insert("TBL_INVENTARIO_EXISTENCIAS",
						[	
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PRODUCTO" => $orden_producto->ID_PRODUCTO,
							"ID_UBICACION" => $orden_producto->ID_UBICACION,
							"CANTIDAD" => $orden_producto->CANTIDAD,
							"CONTABLE" => 'T',
							"ADQUISICION" => $orden_producto->ADQUISICION,
							"TIPO_COSTO" => $orden_producto->TIPO_COSTO,
							"VAL_COSTO" => $orden_producto->VAL_COSTO,
							"USUARIO_CREACION" => $USUARIO
						]
					);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"No se actualziaron registro(s)", "error"=>$database->error()[2]];
						$errores = true;
					}
				}
			}
			if($errores) {
				return false;
			}
		});
		print_r(json_encode($response));
	}, $entidad."_update_compras_orden_producto_entregado");

// ================ GET ALL PRODUCTOS BY ORDEN ID ================= 
	$get_productos_by_orden = new GetDBOperation("TBL_COMPRAS_ORDENES_PRODUCTOS");
	$get_productos_by_orden->columns = "*";
	$get_productos_by_orden->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN" => $_REQUEST["orden"], "ORDER" => ["FECHA_CREACION" => "DESC"]];
	$router->map( 'GET', "$entidad/productos_by_orden/", function() {
		global $get_productos_by_orden, $database, $INSTANCIA;
		$response = $get_productos_by_orden->execute();
		if($response["response"] == "success") {
			$productos = $response["data"];
			foreach ($productos as $key => $producto) {
				if($producto["ID_PRODUCTO"]) {
					$inv_producto = $database->get("TBL_INVENTARIO_PRODUCTOS", ["NOMBRE", "SKU", "CATEGORIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto["ID_PRODUCTO"] ]);
					$productos[$key]["NOMBRE"] = $inv_producto["NOMBRE"];
					$productos[$key]["SKU"] = $inv_producto["SKU"];
					$productos[$key]["CATEGORIA"] = $inv_producto["CATEGORIA"];
					
					$inv_ubicacion = $database->get("TBL_INVENTARIO_UBICACIONES", ["NOMBRE"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $producto["ID_UBICACION"]]);
					$productos[$key]["UBICACION"] = $inv_ubicacion["NOMBRE"];
				}
			}
			$response["data"] = $productos;
		}
		print_r(json_encode($response));
	}, $entidad."_get_productos_by_orden");

// ================ GET DATOS GENERALES PRODUCTO BY SKU ================= 
	$router->map( 'GET', "$entidad/producto_by_sku/", function(){
		global $database, $INSTANCIA;
		$sku=$_REQUEST['sku'];

		$response = ["response"=>"success", "message"=>"Datos obtenidos"];

		$response["data"] = $database->query("SELECT ID, CATEGORIA, SKU, NOMBRE, CARACTERISTICAS, PRECIO_SUGERIDO, JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')) AS 'PROVEEDOR', JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS 'EDITORIAL', JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.AUTOR')) AS 'AUTOR' FROM `TBL_INVENTARIO_PRODUCTOS` WHERE SKU = $sku")->fetchAll();

		if ( $database->error()[1] > 0 ||  count($response["data"]) <= 0 ) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			if (count($response["data"]) <= 0) {
				$response["message"] = 'Producto no encontrado con ese SKU';
			}
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."get_inventario_productos_editoriales_filtrado");

// ================ GET UBICACIONES BY USUARIO================= 

	$get_compras_inv_ubicaciones_by_usuario = new GetDBOperation("TBL_INVENTARIO_UBICACION_USUARIO");
	$get_compras_inv_ubicaciones_by_usuario->join = ["[><]TBL_INVENTARIO_UBICACIONES" => ["ID_UBICACION" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_compras_inv_ubicaciones_by_usuario->columns = ["ID", "NOMBRE"];
	$get_compras_inv_ubicaciones_by_usuario->where = ["TBL_INVENTARIO_UBICACION_USUARIO.ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $USUARIO]; 
	$router->map( 'GET', "$entidad/ubicaciones_by_usuario/", function(){
		global $get_compras_inv_ubicaciones_by_usuario;
		$response = $get_compras_inv_ubicaciones_by_usuario->execute();
		print_r(json_encode($response)); 
	}, $entidad."_get_compras_inv_ubicaciones_by_usuario");

// ================ GET HISTORICO DE VENTAS DE UN PRODUCTO REPORTE CONCILIACION COMPRA-VENTAS) ================= 
	$router->map( 'GET', "$entidad/reporte_ventas_from_producto/", function() {
		global $database, $INSTANCIA, $orden_producto;
		$response = ["response" => "success", "message" => "Datos obtenidos"];
		
		$orden_producto = $database->get("TBL_COMPRAS_ORDENES_PRODUCTOS", ["ID_PRODUCTO", "SKU", "ID_UBICACION", "CANTIDAD", "ADQUISICION", "TIPO_COSTO", "VAL_COSTO", "FECHA_ACTUALIZACION"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["orden_producto"]]);
		
		if(!$orden_producto) {
			$response = ["response" => "error", "message" => "No se encontraron datos con esos parámentros"];
			print_r(json_encode($response));
			die();
		}
		
		$ventas = [];
		$where = ["ID_INSTANCIA" => $INSTANCIA, "FECHA_CREACION[>=]" => $orden_producto["FECHA_ACTUALIZACION"]];
		$columns = ["ID", "PRODUCTOS", "FECHA_CREACION", "TOTAL"];
		
		// Valida si el producto viene del inventario 
		if($orden_producto["ID_PRODUCTO"]) {
			$where = array_merge($where, ["ID_UBICACION" => $orden_producto["ID_UBICACION"], "PRODUCTOS[~]" => '%"ID_PRODUCTO":"'.$orden_producto["ID_PRODUCTO"].'"%', "ORDER" => "FECHA_CREACION"]);
			$ventas = $database->select("TBL_POS_VENTAS", $columns, $where);
			//print_r($database->last());
		}
		else {
			$where = array_merge($where, ["PRODUCTOS[~]" => '%"SKU":"'.$orden_producto["SKU"].'"%', "ORDER" => "FECHA_CREACION"]);
			$ventas = $database->select("TBL_POS_VENTAS", $columns, $where);
			//print_r($database->last());
		}

		if(count($ventas) == 0) {
			$response = ["response" => "error", "message" => "No se encontraron ventas con esos parámentros"];
			$response["por_vender"] = intval($orden_producto["CANTIDAD"]);
			print_r(json_encode($response));
			die();
		}
		//var_dump($productos);
		$historico = [];
		$vendidos = 0;
		$break_ventas = false;
		foreach ($ventas as $key => $venta) {
			$productos = json_decode($venta["PRODUCTOS"]);
			$prod_filter = array_filter($productos, function($prod) {
				global $orden_producto;
				return $prod->ID_PRODUCTO == $orden_producto["ID_PRODUCTO"];
			});
			//var_dump($productos);
			//var_dump($prod_filter);
			foreach ($prod_filter as $key2 => $producto) {
				$hist = new stdClass();
				$hist->ID_VENTA = $venta["ID"];
				$hist->FECHA_VENTA = $venta["FECHA_CREACION"];
				$sum = $vendidos + intval($producto->CANTIDAD_EN_CARRITO);
				if($sum <= $orden_producto["CANTIDAD"]) {
					$hist->CANTIDAD = $producto->CANTIDAD_EN_CARRITO;
					$vendidos = $sum;
					array_push($historico, $hist);
				}else if ($sum >= $orden_producto["CANTIDAD"]) {
					$hist->CANTIDAD = $orden_producto["CANTIDAD"] - $vendidos;
					$vendidos = $orden_producto["CANTIDAD"];
					array_push($historico, $hist);
					$break_ventas = true;
					break;
				}
			}
			if($break_ventas) {
				break;
			}
		}

		$response["data"] = $historico;
		$response["por_vender"] = intval($orden_producto["CANTIDAD"]) - $vendidos;
		$response["vendidos"] = $vendidos;
		print_r(json_encode($response));

	}, $entidad."_get_reporte_ventas_de_un_producto");

// ================ UPDATE ESTATUS PRODUCTO VENDIDO Y PAGADO ================= 
	$router->map( 'PUT', "$entidad/orden/productos/estatus/vendido-pagado/", function() {
		global $database, $INSTANCIA, $USUARIO;
		$response = ["response" => "success", "message" => "Datos obtenidos"];
		$json = file_get_contents("php://input"); 
		$producto = json_decode($json); 

		$database->update("TBL_COMPRAS_ORDENES_PRODUCTOS", 
		[
			"ESTAUS_PRODUCTO_ORDEN" => "vendido y pagado",
			"USUARIO_ACTUALIZACION" => $USUARIO
		], 
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $producto->PRODUCTOS
		]);
		$response["last"] = $database->last();
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualziaron registro(s)", "error"=>$database->error()[2]];
			$errores = true;
		}

		print_r(json_encode($response)); 
	}, $entidad."_update_estatus_producto_vendido_pagado");