<?php
// Raw Object - customizable queries
use Medoo\Medoo;

// =============== SERVICIOS STANDARD ==================

$entidad = "private/website";


// ================ GET ALL SITIOS ================= 

	$get_all_sitios = new GetDBOperation("TBL_WEBSITE_SITIOS");
	$get_all_sitios->columns = ["TBL_WEBSITE_SITIOS.ID", "TBL_WEBSITE_SITIOS.NOMBRE(NOMBRE_SITIO)","ID_INSTANCIA",
								"EMAILS", "DOMINIO", "LINK_HOME", "LINK_ARTICULO", "LINK_PRODUCTO",
								"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)"];
	$get_all_sitios->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"] ];
	// $get_all_sitios->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/all_sitios/", function(){
		global $get_all_sitios;
		$response = $get_all_sitios->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_sitios");


	// ================ GET ALL INSTANCIAS ================= 

	$get_all_instancias= new GetDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$get_all_instancias->columns = ["ID", "NOMBRE"];
	
	// $get_all_sitios->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/all_instancias/", function(){
		global $get_all_instancias;
		$response = $get_all_instancias->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_instancias");


	// ================ GET INSTANCIA BY NOMBRE ================= 

	$get_instancia= new GetDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$get_instancia->columns = ["ID"];
	
	$get_instancia->where = ["NOMBRE" => $_REQUEST["NOMBRE"]];
	$router->map( 'GET', "$entidad/instancia_by_name/", function(){
		global $get_instancia;
		$response = $get_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_instancia_by_name");


	// ================ GET SINGLE SITIO ================= 

	$get_single_sitios = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_single_sitios->columns = ["ID", "NOMBRE", "DOMINIO", "TEMPLATE", "LOGOTIPO_IMAGEN", "EMAILS","ID_INSTANCIA",
											"LOGOTIPO_TEXTO", "LOGOTIPO_COLOR", "NAVBAR_COLOR", "PRIMARY_COLOR", "SECUNDARY_COLOR", 
											"TIENE_BLOG", "TIENE_ECOMMERCE", "TIENE_WEBINARS", "TIENE_CURSOS", "TIENE_BOLSA_TRABAJO", "LINK_HOME", "LINK_ARTICULO", "LINK_PRODUCTO"];
	$get_single_sitios->where = ["ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/sigle_sitios/", function(){
		global $get_single_sitios;
		$response = $get_single_sitios->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_sitios");


// ================ GET SINGLE SITIO ================= 

	$get_single_sitio = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_single_sitio->columns = ["ID", "NOMBRE", "DOMINIO", "TEMPLATE", "LOGOTIPO_IMAGEN", "EMAILS",
											"LOGOTIPO_TEXTO", "LOGOTIPO_COLOR", "NAVBAR_COLOR", "PRIMARY_COLOR", "SECUNDARY_COLOR", 
											"TIENE_BLOG", "TIENE_ECOMMERCE", "TIENE_WEBINARS", "TIENE_CURSOS", "TIENE_BOLSA_TRABAJO", "LINK_HOME", "LINK_ARTICULO", "LINK_PRODUCTO", "LINK_CARD"];
	$get_single_sitio->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/sitio/", function(){
		global $get_single_sitio;
		$response = $get_single_sitio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_sitio");

// ================ UPDATE SITIO ================= 

	$update_single_sitio = new UpdateDBOperation("TBL_WEBSITE_SITIOS", ["ID", "NOMBRE", "DOMINIO", "TEMPLATE", "LOGOTIPO_IMAGEN", 
											"LOGOTIPO_TEXTO", "LOGOTIPO_COLOR", "NAVBAR_COLOR", "PRIMARY_COLOR", "SECUNDARY_COLOR", 
											"TIENE_BLOG", "TIENE_ECOMMERCE", "TIENE_WEBINARS", "TIENE_CURSOS", "TIENE_BOLSA_TRABAJO"], "ID");
	$router->map( 'PUT', "$entidad/sitio/", function(){
		global $update_single_sitio;
		$response = $update_single_sitio->execute();
		print_r(json_encode($response));
	}, $entidad."_update_single_sitio");



// ================ GET SINGLE SECCION DE SITIO ================= 

	$get_single_seccion = new GetByDBOperation("TBL_WEBSITE_SECCIONES");
	$get_single_seccion->columns = ["ID", "ID_SITIO", "ID_TIPO", "PAGINA", "NOMBRE", "KEY", "AGRUPACION", "TITULO_AGRUPACION"];
	$get_single_seccion->where = ["ID"=>$_REQUEST["id_seccion"]];
	$router->map( 'GET', "$entidad/seccion/", function(){
		global $get_single_seccion;
		$response = $get_single_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_seccion");


// ================ INSERT SECCION COMPLETA ================= 
    $router->map('POST', "$entidad/seccion/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $objeto = json_decode($json_objeto);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, &$other_returns)
        {
            $toDbLang = function ($in) {
                $v = strtoupper(trim((string)$in));
                if ($v === 'ES' || $v === 'ESP') return 'ESP';
                if ($v === 'EN' || $v === 'ENG' || $v === 'ING') return 'ENG';
                return 'ESP';
            };

            if(!$objeto)
            {
                $codigo_error = "ERR-000000000 | JSON inválido";
                $mensaje_error = "JSON inválido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_sitio       = isset($objeto->ID_SITIO) ? (int)$objeto->ID_SITIO : 0;
            $id_tipo        = isset($objeto->ID_TIPO) ? (int)$objeto->ID_TIPO : null;
            $pagina         = isset($objeto->PAGINA) ? trim((string)$objeto->PAGINA) : '';
            $nombre         = isset($objeto->NOMBRE) ? trim((string)$objeto->NOMBRE) : '';
            $key            = isset($objeto->KEY) ? trim((string)$objeto->KEY) : '';
            $valor          = isset($objeto->VALOR) ? $objeto->VALOR : null;
            $agrupacion     = isset($objeto->AGRUPACION) ? (int)$objeto->AGRUPACION : 1;
            $titulo_grupo   = isset($objeto->TITULO_AGRUPACION) ? trim((string)$objeto->TITULO_AGRUPACION) : null;

            $idioma_req = $toDbLang(
                isset($objeto->IDIOMA) ? $objeto->IDIOMA :
                (isset($_REQUEST['idioma']) ? $_REQUEST['idioma'] : 'ESP')
            );

            $tamano = property_exists($objeto, 'TAMANO') ? $objeto->TAMANO : null;
            $fuente = property_exists($objeto, 'FUENTE') ? $objeto->FUENTE : null;
            $color  = property_exists($objeto, 'COLOR')  ? $objeto->COLOR  : null;

            if($id_sitio <= 0 || $id_tipo === null || $pagina === '' || $nombre === '' || $key === '')
            {
                $codigo_error = "ERR-000000000 | Campos requeridos faltantes";
                $mensaje_error = "Campos requeridos faltantes";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_instancia = $database->get("TBL_WEBSITE_SITIOS", "ID_INSTANCIA", ["ID" => $id_sitio]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $orden = (int)$database->max("TBL_WEBSITE_SECCIONES", "ORDEN", [
                "AND" => [
                    "PAGINA"      => $pagina,
                    "AGRUPACION"  => $agrupacion,
                    "IDIOMA"      => $idioma_req,
                    "ID_SITIO"    => $id_sitio,
                ]
            ]);
            $orden = $orden + 1;

            $insertData = [
                "ID_INSTANCIA"      => $id_instancia,
                "ID_SITIO"          => $id_sitio,
                "ID_TIPO"           => $id_tipo,
                "PAGINA"            => $pagina,
                "NOMBRE"            => $nombre,
                "KEY"               => $key,
                "VALOR"             => $valor,
                "AGRUPACION"        => $agrupacion,
                "TITULO_AGRUPACION" => $titulo_grupo,
                "ORDEN"             => $orden,
                "IDIOMA"            => $idioma_req        ];

            if(!is_null($tamano)) $insertData["TAMANO"] = $tamano;
            if(!is_null($fuente)) $insertData["FUENTE"] = $fuente;
            if(!is_null($color))  $insertData["COLOR"]  = $color;

            $data_insert = $database->insert("TBL_WEBSITE_SECCIONES", $insertData);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_insert->rowCount();
            $other_returns["id"] = $database->id();

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response" => "success",
                            "id" => $other_returns["id"]
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "POST::/seccion/",
                                        "UBICACION_ARCHIVO" => "website.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "message" => $mensaje_error
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "message" => $mensaje_error
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_insert_seccion");


// ================ UPDATE SECCION COMPLETA ================= 
    $router->map('PUT', "$entidad/seccion/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $objeto = json_decode($json_objeto, true);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, &$other_returns)
        {
            if(!isset($objeto["ID"]))
            {
                $codigo_error = "ERR-000000000 | Falta campo ID";
                $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $set = [];

            if(isset($objeto["ID_TIPO"]))            $set["ID_TIPO"]            = $objeto["ID_TIPO"];
            if(isset($objeto["PAGINA"]))             $set["PAGINA"]             = $objeto["PAGINA"];
            if(isset($objeto["NOMBRE"]))             $set["NOMBRE"]             = $objeto["NOMBRE"];
            if(isset($objeto["KEY"]))                $set["KEY"]                = $objeto["KEY"];
            if(isset($objeto["VALOR"]))              $set["VALOR"]              = $objeto["VALOR"];
            if(isset($objeto["AGRUPACION"]))         $set["AGRUPACION"]         = $objeto["AGRUPACION"];
            if(isset($objeto["TITULO_AGRUPACION"]))  $set["TITULO_AGRUPACION"]  = $objeto["TITULO_AGRUPACION"];
            if(isset($objeto["TAMANO"]))             $set["TAMANO"]             = $objeto["TAMANO"];
            if(isset($objeto["FUENTE"]))             $set["FUENTE"]             = $objeto["FUENTE"];
            if(isset($objeto["COLOR"]))              $set["COLOR"]              = $objeto["COLOR"];

            if(empty($set))
            {
                $codigo_error = "ERR-000000000 | Nada que actualizar";
                $mensaje_error = "No se proporcionaron campos para actualizar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $existe = $database->has("TBL_WEBSITE_SECCIONES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $objeto["ID"]
                                        ]
            );

            if(!$existe)
            {
                $codigo_error = "ERR-000000000 | Registro no encontrado";
                $mensaje_error = "No existe una sección con este ID o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $data_update = $database->update("TBL_WEBSITE_SECCIONES",
                                                $set,
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $objeto["ID"]
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["updated"] = $set;

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response" => "success",
                            "title" => "¡Datos actualizados correctamente!",
                            "message" => "Se ha(n) actualizado ".$other_returns["count"]." registro(s)",
                            "data" => $other_returns
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/seccion/",
                                        "UBICACION_ARCHIVO" => "website.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" =>  "No se pudo actualizar la información",
                                "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "No se pudo actualizar la información",
                                "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_update_seccion");

// ================ UPDATE VALOR DE SECCION ================= 
	$update = new UpdateDBOperation("TBL_WEBSITE_SECCIONES", ["VALOR"], "ID");
	$update->not_empty_constraint = ["VALOR"];
	$router->map( 'PUT', "$entidad/", function(){
		global $update;
		print_r(json_encode($update->execute()));
	}, $entidad."_update");

// ================ GET SECCIONES GROUP BY PAGINA ================= 
	$get_secciones_group_by_pagina = new GetGroupByDBOperation("TBL_WEBSITE_SECCIONES", "PAGINA");
	$get_secciones_group_by_pagina->columns = ["TBL_WEBSITE_SECCIONES.ID", "PAGINA", "NOMBRE", "KEY", "VALOR", "TIPO", "AGRUPACION", "TITULO_AGRUPACION"];
	$get_secciones_group_by_pagina->join = ["[><]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]];
	$get_secciones_group_by_pagina->where = ["AND"=>["ID_INSTANCIA"=>$INSTANCIA], "ORDER"=>["AGRUPACION","ORDEN","ID"]];
	$router->map( 'GET', "$entidad/", function(){
		global $get_secciones_group_by_pagina;
		$response = $get_secciones_group_by_pagina->execute();
		print_r(json_encode($response));
	}, $entidad."_get_secciones_group_by_pagina");

// ================ GET SECCIONES BY INSTANCIA GROUP BY PAGINA ================= 
    $router->map('GET', "$entidad/v2/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$grouped, &$get_idiomas, &$idioma, &$id_sitio)
        {
            $idioma = isset($_REQUEST['idioma']) && $_REQUEST['idioma'] !== '' ? $_REQUEST['idioma'] : 'ESP';

            // OBTENER EL ID_SITIO CORRESPONDIENTE A LA INSTANCIA
            $sitio = $database->get("TBL_WEBSITE_SITIOS", "ID", [
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL - OBTENER SITIO";
            return false;
            }

            $id_sitio = $sitio ? $sitio : null;

            $rows = $database->select(
                'TBL_WEBSITE_SECCIONES',
                [
                    "[><]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]
                ],
                [
                    "TBL_WEBSITE_SECCIONES.ID",
                    "TBL_WEBSITE_SECCIONES.PAGINA",
                    "TBL_WEBSITE_SECCIONES.NOMBRE",
                    "TBL_WEBSITE_SECCIONES.KEY",
                    "TBL_WEBSITE_SECCIONES.VALOR",
                    "TBL_WEBSITE_TIPOS.TIPO",
                    "TBL_WEBSITE_SECCIONES.AGRUPACION",
                    "TBL_WEBSITE_SECCIONES.TITULO_AGRUPACION",
                    "TBL_WEBSITE_SECCIONES.IDIOMA",
                    "TBL_WEBSITE_SECCIONES.TAMANO",
                    "TBL_WEBSITE_SECCIONES.COLOR",
                    "TBL_WEBSITE_SECCIONES.ARCHIVADO"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_SECCIONES.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_SECCIONES.IDIOMA"       => $idioma
                    ],
                    "ORDER" => [
                        "TBL_WEBSITE_SECCIONES.ARCHIVADO"   => "ASC",
                        "TBL_WEBSITE_SECCIONES.PAGINA"     => "ASC",
                        "TBL_WEBSITE_SECCIONES.AGRUPACION" => "ASC",
                        "TBL_WEBSITE_SECCIONES.ORDEN"      => "ASC",
                        "TBL_WEBSITE_SECCIONES.ID"         => "ASC"
                    ]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            $grouped = [];
            foreach ($rows as $row) {
                $pagina = $row['PAGINA'];
                $agr    = (string)$row['AGRUPACION'];

                if (!isset($grouped[$pagina])) {
                    $grouped[$pagina] = [];
                }
                if (!isset($grouped[$pagina][$agr])) {
                    $grouped[$pagina][$agr] = [];
                }
                $grouped[$pagina][$agr][] = $row;
            }

            $get_idiomas = $database->query("
                SELECT DISTINCT IDIOMA
                FROM TBL_WEBSITE_SECCIONES
                WHERE ID_INSTANCIA = {$INSTANCIA}
            ")->fetchAll();

            $error_info = $database->error();
            if($error_info[2])
            {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                "ok" => true,
                "data" => $grouped,
                "idiomas" => $get_idiomas,
                "meta" => [
                    "id_sitio" => $id_sitio,
                    "instancia" => $INSTANCIA,
                    "idioma" => $idioma
                ]
            ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/v2/",
                                        "UBICACION_ARCHIVO" => "website.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener la información",
                    "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener la información",
                    "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }, $entidad."_get_secciones_by_instancia_group_by_pagina_v2");

// ================ GET SECCIONES BY WEBSITEID GROUP BY PAGINA ================= 
	$get_secciones_by_id_group_by_pagina = new GetGroupByDBOperation("TBL_WEBSITE_SECCIONES", "PAGINA");
	$get_secciones_by_id_group_by_pagina->columns = ["TBL_WEBSITE_SECCIONES.ID", "PAGINA", "NOMBRE", "KEY", "VALOR", "TIPO", "AGRUPACION", "TITULO_AGRUPACION", "ORDEN"];
	$get_secciones_by_id_group_by_pagina->join = ["[><]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]];
	$get_secciones_by_id_group_by_pagina->where = ["AND"=>["ID_SITIO"=>$_REQUEST["id_website"]], "ORDER"=>["AGRUPACION","ORDEN","ID"]];
	$router->map( 'GET', "$entidad/secciones/", function(){
		global $get_secciones_by_id_group_by_pagina;
		$response = $get_secciones_by_id_group_by_pagina->execute();
		foreach ($response[data] as $key => $value) {
			$agrupador = [];
			for ($i=0; $i < count($value); $i++) {
				if (is_array($agrupador[$value[$i][AGRUPACION]])) {
					array_push($agrupador[$value[$i][AGRUPACION]], $value[$i]);
				}
				else{
					$agrupador[$value[$i][AGRUPACION]] = [$value[$i]];
				}
				$response[data][$key] = $agrupador;
			}
		}
		print_r(json_encode($response));
	}, $entidad."_get_secciones_by_id_group_by_pagina");

// PUT /{entidad}/archivar/{id} — Borrado lógico de una sección, es decir unicamente un REGISTRO (ACTIVO=0, ARCHIVADO=1)
    $router->map('PUT', "$entidad/archivar/[i:id]", function($id){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
        {
            $existe = $database->has("TBL_WEBSITE_SECCIONES",
                                        [
                                            "AND" => [
                                                "ID" => $id,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
                                        ]
            );

            if(!$existe)
            {
                $codigo_error = "ERR-000000000 | Registro no encontrado";
                $mensaje_error = "No existe una sección con este ID o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $data_update = $database->update("TBL_WEBSITE_SECCIONES",
                                                [
                                                    "ACTIVO" => 0,
                                                    "ARCHIVADO" => 1
                                                ],
                                                [
                                                    "AND" => [
                                                        "ID" => $id,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["id"] = $id;

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "ok" => true,
                            "message" => "Sección archivada correctamente",
                            "id" => $other_returns["id"]
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/archivar/[i:id]/",
                                        "UBICACION_ARCHIVO" => "nombre_archivo.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo archivar la información",
                                "tracking_id" => $id_error
                            ];
            }
            else
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo archivar la información",
                                "codigo" => $codigo_error,
                                "mensaje" => $mensaje_error
                            ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }, $entidad."_archivar_seccion");

// PUT /{entidad}/archivar-grupo — Borrado lógico por TITULO_AGRUPACION, es decir un grupo completo (opcional: filtrar por PAGINA e IDIOMA)
    $router->map('PUT', "$entidad/archivar-grupo", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $payload = json_decode($json_objeto, true);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$payload, &$other_returns)
        {
            $titulo = isset($payload['titulo_agrupacion']) ? trim($payload['titulo_agrupacion']) : '';
            $pagina = isset($payload['pagina']) ? trim($payload['pagina']) : null;
            $idioma = isset($payload['idioma']) ? trim($payload['idioma']) : null;

            if($titulo === '')
            {
                $codigo_error = "ERR-000000000 | Campo requerido faltante";
                $mensaje_error = "El campo 'titulo_agrupacion' es requerido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $where = [
                "AND" => [
                    "ID_INSTANCIA"      => $INSTANCIA,
                    "TITULO_AGRUPACION" => $titulo,
                    "ARCHIVADO"         => 0
                ]
            ];

            if(!empty($pagina))
            {
                $where["AND"]["PAGINA"] = $pagina;
            }
            if(!empty($idioma))
            {
                $where["AND"]["IDIOMA"] = $idioma;
            }

            $por_archivar = $database->count("TBL_WEBSITE_SECCIONES", $where);

            $error_info = $database->error();
            if($error_info[2])
            {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            if($por_archivar === 0)
            {
                $codigo_error = "ERR-000000000 | Registros no encontrados";
                $mensaje_error = "No se encontraron registros para archivar con los criterios proporcionados";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["filtros"] = [
                    "titulo_agrupacion" => $titulo,
                    "pagina"            => $pagina,
                    "idioma"            => $idioma
                ];
                return false;
            }

            $data_update = $database->update("TBL_WEBSITE_SECCIONES", [
                "ACTIVO"    => 0,
                "ARCHIVADO" => 1
            ], $where);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["filtros"] = [
                "titulo_agrupacion" => $titulo,
                "pagina"            => $pagina,
                "idioma"            => $idioma
            ];

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "ok" => true,
                            "message" => "Agrupación archivada correctamente",
                            "actualizados" => $other_returns["count"],
                            "filtros" => $other_returns["filtros"]
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/archivar-grupo/",
                                        "UBICACION_ARCHIVO" => "nombre_archivo.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo archivar la información",
                                "tracking_id" => $id_error
                            ];
            }
            else
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo archivar la información",
                                "codigo" => $codigo_error,
                                "mensaje" => $mensaje_error
                            ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }, $entidad."_archivar_grupo");

// PUT /{entidad}/desarchivar/{id} — Desarchivar una sección individual (ACTIVO=1, ARCHIVADO=0)
    $router->map('PUT', "$entidad/desarchivar/[i:id]", function($id){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
        {
            $existe = $database->has("TBL_WEBSITE_SECCIONES",
                                        [
                                            "AND" => [
                                                "ID" => $id,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
                                        ]
            );

            if(!$existe)
            {
                $codigo_error = "ERR-000000000 | Registro no encontrado";
                $mensaje_error = "No existe una sección con este ID o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $data_update = $database->update("TBL_WEBSITE_SECCIONES",
                                                [
                                                    "ACTIVO" => 1,
                                                    "ARCHIVADO" => 0
                                                ],
                                                [
                                                    "AND" => [
                                                        "ID" => $id,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["id"] = $id;

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "ok" => true,
                            "message" => "Sección desarchivada correctamente",
                            "id" => $other_returns["id"]
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/desarchivar/[i:id]/",
                                        "UBICACION_ARCHIVO" => "nombre_archivo.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo desarchivar la información",
                                "tracking_id" => $id_error
                            ];
            }
            else
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo desarchivar la información",
                                "codigo" => $codigo_error,
                                "mensaje" => $mensaje_error
                            ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }, $entidad."_desarchivar_seccion");

// PUT /{entidad}/desarchivar-grupo — Desarchivar un grupo completo por TITULO_AGRUPACION
    $router->map('PUT', "$entidad/desarchivar-grupo", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $payload = json_decode($json_objeto, true);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$payload, &$other_returns)
        {
            $titulo = isset($payload['titulo_agrupacion']) ? trim($payload['titulo_agrupacion']) : '';
            $pagina = isset($payload['pagina']) ? trim($payload['pagina']) : null;
            $idioma = isset($payload['idioma']) ? trim($payload['idioma']) : null;

            if($titulo === '')
            {
                $codigo_error = "ERR-000000000 | Campo requerido faltante";
                $mensaje_error = "El campo 'titulo_agrupacion' es requerido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $where = [
                "AND" => [
                    "ID_INSTANCIA"      => $INSTANCIA,
                    "TITULO_AGRUPACION" => $titulo,
                    "ARCHIVADO"         => 1
                ]
            ];

            if(!empty($pagina))
            {
                $where["AND"]["PAGINA"] = $pagina;
            }
            if(!empty($idioma))
            {
                $where["AND"]["IDIOMA"] = $idioma;
            }

            $por_desarchivar = $database->count("TBL_WEBSITE_SECCIONES", $where);

            $error_info = $database->error();
            if($error_info[2])
            {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            if($por_desarchivar === 0)
            {
                $codigo_error = "ERR-000000000 | Registros no encontrados";
                $mensaje_error = "No se encontraron registros archivados para desarchivar con los criterios proporcionados";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["filtros"] = [
                    "titulo_agrupacion" => $titulo,
                    "pagina"            => $pagina,
                    "idioma"            => $idioma
                ];
                return false;
            }

            $data_update = $database->update("TBL_WEBSITE_SECCIONES", [
                "ACTIVO"    => 1,
                "ARCHIVADO" => 0
            ], $where);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["filtros"] = [
                "titulo_agrupacion" => $titulo,
                "pagina"            => $pagina,
                "idioma"            => $idioma
            ];

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "ok" => true,
                            "message" => "Agrupación desarchivada correctamente",
                            "actualizados" => $other_returns["count"],
                            "filtros" => $other_returns["filtros"]
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/desarchivar-grupo/",
                                        "UBICACION_ARCHIVO" => "nombre_archivo.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo desarchivar la información",
                                "tracking_id" => $id_error
                            ];
            }
            else
            {
                $response = [
                                "ok" => false,
                                "error" => "No se pudo desarchivar la información",
                                "codigo" => $codigo_error,
                                "mensaje" => $mensaje_error
                            ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }, $entidad."_desarchivar_grupo");

// ================ REORDENAR AGRUPACIONES =================
    $router->map('POST', "$entidad/reorder_agrupaciones/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $body = json_decode($json_objeto, true);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$body, &$other_returns)
        {
            if(!$INSTANCIA)
            {
                $codigo_error = "ERR-000000000 | Instancia no válida";
                $mensaje_error = "No se detectó la instancia actual";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_sitio     = isset($body["id_sitio"]) ? intval($body["id_sitio"]) : null;
            $pagina       = isset($body["pagina"]) ? trim($body["pagina"]) : "";
            $idioma       = isset($body["idioma"]) ? trim($body["idioma"]) : "";
            $id_tipo      = isset($body["id_tipo"]) ? $body["id_tipo"] : null;
            $action       = isset($body["action"]) ? strtolower(trim($body["action"])) : "";
            $group        = isset($body["group"]) ? intval($body["group"]) : null;
            $group_index  = isset($body["group_index"]) ? intval($body["group_index"]) : null;
            $target_index = isset($body["target_index"]) ? intval($body["target_index"]) : null;
            $swap_by_index= isset($body["swap_with"]["by_index"]) ? intval($body["swap_with"]["by_index"]) : null;
            $swap_by_group= isset($body["swap_with"]["by_group"]) ? intval($body["swap_with"]["by_group"]) : null;

            if(is_null($id_sitio) || $pagina === "" || $idioma === "" || $action === "")
            {
                $codigo_error = "ERR-000000000 | Parámetros requeridos faltantes";
                $mensaje_error = "Debes enviar id_sitio, pagina, idioma y action en el cuerpo JSON";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $toDbLang = function ($in) {
                $v = strtoupper(trim((string)$in));
                if ($v === 'ES'  || $v === 'ESP') return 'ESP';
                if ($v === 'EN'  || $v === 'ING' || $v === 'ENG') return 'ENG';
                return $v ?: 'ESP';
            };
            $idioma_db = $toDbLang($idioma);

            $scope = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_SITIO"     => $id_sitio,
                "PAGINA"       => $pagina,
                "IDIOMA"       => $idioma_db,
                "ACTIVO"       => 1,
                "ARCHIVADO"    => 0
            ];
            if(!is_null($id_tipo) && $id_tipo !== "")
            {
                $scope["ID_TIPO"] = $id_tipo;
            }

            $valid_actions = ["up","down","move_to","swap"];
            if(!in_array($action, $valid_actions, true))
            {
                $codigo_error = "ERR-000000000 | Acción inválida";
                $mensaje_error = "Usa: up | down | move_to | swap";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if(in_array($action, ["up","down","move_to"], true)
                && ((is_null($group_index) || $group_index < 1) && (is_null($group) || $group < 1))
            )
            {
                $codigo_error = "ERR-000000000 | Parámetro inválido";
                $mensaje_error = "Debes indicar 'group_index' (1..N) o 'group' (AGRUPACION) >= 1";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($action === "move_to" && (is_null($target_index) || $target_index < 1))
            {
                $codigo_error = "ERR-000000000 | Parámetro 'target_index' inválido";
                $mensaje_error = "Para 'move_to' debes indicar 'target_index' >= 1";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($action === "swap" && is_null($swap_by_index) && is_null($swap_by_group))
            {
                $codigo_error = "ERR-000000000 | Parámetros de 'swap' inválidos";
                $mensaje_error = "Indica swap_with.by_index o swap_with.by_group";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $tabla = "TBL_WEBSITE_SECCIONES";
            $pdo = $database->pdo;

            $cond = [];
            $params = [];
            foreach($scope as $k => $v)
            {
                $cond[] = "$k = ?";
                $params[] = $v;
            }
            $where_sql = implode(" AND ", $cond);

            $sql = "
                SELECT
                    TITULO_AGRUPACION AS titulo,
                    MIN(ID) AS min_id,
                    MIN(NULLIF(AGRUPACION,0)) AS agr_min,
                    COUNT(*) AS registros
                FROM {$tabla}
                WHERE {$where_sql}
                GROUP BY TITULO_AGRUPACION
                ORDER BY
                    COALESCE(MIN(NULLIF(AGRUPACION,0)), 999999),
                    MIN(ID)
                FOR UPDATE
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(!$rows)
            {
                $codigo_error = "BDS-REORDER-0100";
                $mensaje_error = "No hay registros (activos/no archivados) en el scope indicado";
                $tipo_error = "VALIDACION";
                return false;
            }

            $titles = array_column($rows, 'titulo');
            $agr_min_list = array_column($rows, 'agr_min');
            $n = count($titles);

            $src_idx = null;
            if(!is_null($group_index) && $group_index >= 1)
            {
                if($group_index > $n)
                {
                    $codigo_error = "BDS-REORDER-0015";
                    $mensaje_error = "group_index fuera de rango (1..{$n})";
                    $tipo_error = "VALIDACION";
                    return false;
                }
                $src_idx = $group_index - 1;
            }
            else
            {
                $match = null;
                foreach($agr_min_list as $i => $gmin)
                {
                    if(!is_null($gmin) && intval($gmin) === intval($group))
                    {
                        $match = $i; break;
                    }
                }
                if($match === null)
                {
                    $codigo_error = "BDS-REORDER-0004";
                    $mensaje_error = "No se pudo localizar el grupo origen por AGRUPACION";
                    $tipo_error = "VALIDACION";
                    return false;
                }
                $src_idx = $match;
            }

            $after_titles = $titles;
            if(in_array($action, ["up","down","move_to"], true))
            {
                if($action === "up")
                {
                    if($src_idx === 0)
                    {
                        $codigo_error = "BDS-REORDER-0005";
                        $mensaje_error = "La agrupación ya está al inicio; no puede subir";
                        $tipo_error = "LIMITES";
                        return false;
                    }
                    [$after_titles[$src_idx-1], $after_titles[$src_idx]] = [$after_titles[$src_idx], $after_titles[$src_idx-1]];
                }
                elseif($action === "down")
                {
                    if($src_idx === $n - 1)
                    {
                        $codigo_error = "BDS-REORDER-0006";
                        $mensaje_error = "La agrupación ya está al final; no puede bajar";
                        $tipo_error = "LIMITES";
                        return false;
                    }
                    [$after_titles[$src_idx+1], $after_titles[$src_idx]] = [$after_titles[$src_idx], $after_titles[$src_idx+1]];
                }
                else
                {
                    if($target_index < 1 || $target_index > $n)
                    {
                        $codigo_error = "BDS-REORDER-0007";
                        $mensaje_error = "target_index fuera de rango (1..{$n})";
                        $tipo_error = "VALIDACION";
                        return false;
                    }
                    $to = $target_index - 1;
                    if($to !== $src_idx)
                    {
                        $val = $after_titles[$src_idx];
                        array_splice($after_titles, $src_idx, 1);
                        array_splice($after_titles, $to, 0, [$val]);
                    }
                }
            }
            else
            {
                if(!is_null($swap_by_index))
                {
                    if($swap_by_index < 1 || $swap_by_index > $n)
                    {
                        $codigo_error = "BDS-REORDER-0011";
                        $mensaje_error = "swap_with.by_index fuera de rango (1..{$n})";
                        $tipo_error = "VALIDACION";
                        return false;
                    }
                    $dst_idx = $swap_by_index - 1;
                    [$after_titles[$dst_idx], $after_titles[$src_idx]] = [$after_titles[$src_idx], $after_titles[$dst_idx]];
                }
                else
                {
                    $dst_idx = null;
                    foreach($agr_min_list as $i => $gmin)
                    {
                        if(!is_null($gmin) && intval($gmin) === intval($swap_by_group))
                        {
                            $dst_idx = $i; break;
                        }
                    }
                    if($dst_idx === null)
                    {
                        $codigo_error = "BDS-REORDER-0009";
                        $mensaje_error = "La agrupación destino (by_group) no existe";
                        $tipo_error = "VALIDACION";
                        return false;
                    }
                    [$after_titles[$dst_idx], $after_titles[$src_idx]] = [$after_titles[$src_idx], $after_titles[$dst_idx]];
                }
            }

            $offset_move = 50000;

            foreach($titles as $i => $t)
            {
                $database->update($tabla,
                    ["AGRUPACION" => $offset_move + ($i + 1)],
                    array_merge($scope, ["TITULO_AGRUPACION" => $t])
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-REORDER-0013";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "UPDATE SQL (FASE A)";
                    return false;
                }
            }

            foreach($after_titles as $i => $t)
            {
                $database->update($tabla,
                    ["AGRUPACION" => $i + 1],
                    array_merge($scope, ["TITULO_AGRUPACION" => $t])
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-REORDER-0014";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "UPDATE SQL (FASE B)";
                    return false;
                }
            }

            $other_returns["n_grupos"] = $n;
            $other_returns["titles_before"] = $titles;
            $other_returns["titles_after"] = $after_titles;
            $other_returns["agr_min_list"] = $agr_min_list;
            $other_returns["scope_in"] = array_merge(["ID_INSTANCIA" => $INSTANCIA], $scope);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response" => "success",
                            "title" => "Agrupaciones reordenadas",
                            "message" => "El orden de las agrupaciones se actualizó correctamente",
                            "data" => $other_returns
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "POST::/reorder_agrupaciones/",
                                        "UBICACION_ARCHIVO" => "website.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al reordenar las agrupaciones",
                                "message" => "No se pudo completar la operación.<br><b>CODIGO: ".$codigo_error."</b><br><b>MENSAJE: ".$mensaje_error."</b><br><strong>Núm. seguimiento:</strong> <span class='font-size-h4 text-dark'>". $id_error . "</span>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al reordenar las agrupaciones",
                                "message" => "Ocurrió un error interno y no fue posible registrar el incidente para seguimiento."
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_reorder_agrupaciones");

// ================ MOVER SECCION DE WEBSITE ================= 
	$router->map( 'GET', "$entidad/seccion/mover/", function(){
		global $database, $INSTANCIA;


		$registro_actual = $database->get("TBL_WEBSITE_SECCIONES", "*", ["ID"=>$_REQUEST["seccion"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_WEBSITE_SECCIONES", "ORDEN", ["PAGINA"=>$registro_actual[PAGINA], "AGRUPACION"=>$registro_actual[AGRUPACION]]);

		var_dump($orden_max);

		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$database->update("TBL_WEBSITE_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]-1,"PAGINA"=>$registro_actual[PAGINA], "AGRUPACION"=>$registro_actual[AGRUPACION]]);
			print_r($database->last());
			$database->update("TBL_WEBSITE_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID"=>$registro_actual["ID"]]);	
			print_r($database->last());
		}

		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$database->update("TBL_WEBSITE_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]+1,"PAGINA"=>$registro_actual[PAGINA], "AGRUPACION"=>$registro_actual[AGRUPACION]]);
			$database->update("TBL_WEBSITE_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID"=>$registro_actual["ID"]]);	
		}
		

		// print_r(json_encode($registro_actual));

	}, $entidad."_mover_blog_articulo_seccion");


// ================ UPDATE POPUP ================= 
	// $update_popup = new UpdateDBOperation("TBL_WEBSITE_POPUP", ["TITULO", "IMAGEN", "ACTIVO"], "ID");
	// $update_popup->not_empty_constraint = ["IMAGEN"];
	// $router->map( 'PUT', "$entidad/popup/", function(){
	// 	global $update_popup;
	// 	print_r(json_encode($update_popup->execute()));
	// }, $entidad."_update_popup");


// ================ ESTADISTICAS MOVIL DESKTOP ================= 
	$router->map( 'GET', "$entidad/estadisticas/movil_desktop/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;


		$response = array("response"=>"success"); 
		$data = array();

		$data = $database->select('TBL_WEBSITE_VISITAS', [
			'MOVIL_PC',
			'COUNT' => $database->raw('COUNT(MOVIL_PC)')
		], [
			'GROUP' => 'MOVIL_PC',
			'AND' => ['ID_INSTANCIA' => $INSTANCIA]
		]);

		// print_r($data);

		$response["data"] = $data;
		
		print_r(json_encode($response));

	}, $entidad."_estadisticas_movil_desktop");


// ================ ESTADISTICAS VISITAS POR URL ================= 
	$router->map( 'GET', "$entidad/estadisticas/visitas_por_url/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;


		$response = array("response"=>"success"); 
		$data = array();


		$data = $database->select('TBL_WEBSITE_VISITAS', [
			'URL',
			'COUNT' => $database->raw('COUNT(URL)')
		], [
			'GROUP' => 'URL',
			'LIMIT' => 10,
			'AND' => ['ID_INSTANCIA' => $INSTANCIA],
			'ORDER'=>["COUNT" => "DESC"]
		]);

		// print_r($data);

		$response["data"] = $data;
		
		print_r(json_encode($response));

	}, $entidad."_estadisticas_visitas_por_url");


// ================ ESTADISTICAS VISITAS POR MES ================= 
	$router->map( 'GET', "$entidad/estadisticas/visitas_por_mes/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;


		$response = array("response"=>"success"); 
		$data = array();


		$data = $database->select('TBL_WEBSITE_VISITAS', [
			'MONTH' => $database->raw('MONTH(TIMESTAMP)'),
			'COUNT' => $database->raw('COUNT(URL)')
		], [
			'GROUP' => 'MONTH',
			'AND' => ['ID_INSTANCIA' => $INSTANCIA]	
		]);

		$visitas = [0,0,0,0,0,0,0,0,0,0,0,0];
		for ($i=0; $i<count($data); $i++) { 
			$visitas[intval($data[$i]["MONTH"]) - 1] = $data[$i]["COUNT"];
		}

		// print_r($data);

		$response["data"] = $visitas;
		
		print_r(json_encode($response));

	}, $entidad."_estadisticas_visitas_por_mes");


// ================ GET ALL INSTAGRAM ================= 

	$get_single_instagram = new GetDBOperation("TBL_WEBSITE_INSTAGRAM");
	$get_single_instagram->columns = ["ID", "INSTAGRAM_LINK"];
	$get_single_instagram->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/instagram/", function(){
		global $get_single_instagram;
		$response = $get_single_instagram->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_instagram");

// ================ UPDATE INSTAGRAM ================= 

	$update_single_instagram = new UpdateDBOperation("TBL_WEBSITE_INSTAGRAM", ["INSTAGRAM_LINK"], "ID");
	$router->map( 'PUT', "$entidad/instagram/", function(){
		global $update_single_instagram;
		$response = $update_single_instagram->execute();
		print_r(json_encode($response));
	}, $entidad."_update_single_instagram");


// ================ GET ALL YOUTUBE ================= 

	$get_all_youtube = new GetDBOperation("TBL_WEBSITE_YOUTUBE");
	$get_all_youtube->columns = ["ID", "LINK_VIDEO", "TITULO"];
	$get_all_youtube->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/youtube/", function(){
		global $get_all_youtube;
		$response = $get_all_youtube->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_youtube");


// ================ UPDATE YOUTUBE ================= 
	$update_single_youtube = new UpdateDBOperation("TBL_WEBSITE_YOUTUBE", ["LINK_VIDEO", "TITULO"], "ID");
	$router->map( 'PUT', "$entidad/youtube/", function(){
		global $update_single_youtube;
		$response = $update_single_youtube->execute();
		print_r(json_encode($response));
	}, $entidad."_update_single_youtube");



// ================ GET ALL SUBSCRIPTORES ================= 
	$getall_subscriptores = new GetDBOperation("TBL_WEBSITE_SUBSCRIPTORES");
	$getall_subscriptores->columns = ["ID", "NOMBRE", "EMAIL", "NOTAS", "FECHA_CREACION" => Medoo::raw('DATE_FORMAT(FECHA_CREACION,\'%e de %M de %Y\')' ) ];
	$getall_subscriptores->where = ["AND"=>["ID_INSTANCIA" => $INSTANCIA], "ORDER"=>["ID"=>"DESC"]];
	$router->map( 'GET', "$entidad/subscriptores/", function(){
		global $getall_subscriptores, $database;
		$response = $database ->query("SET <lc_time_names> = es_MX")->fetchAll(); //Cambio idioma es-MX para fecha
		$response = $getall_subscriptores->execute();
		print_r(json_encode($response));
	}, $entidad."getall_subscriptores");


// ================ GET SINGLE SUBSCRIPTOR ================= 
	$get_single_subscriptor = new GetByDBOperation("TBL_WEBSITE_SUBSCRIPTORES");
	$get_single_subscriptor->columns = ["ID", "NOMBRE", "EMAIL", "NOTAS"];
	$get_single_subscriptor->where = ["TBL_WEBSITE_SUBSCRIPTORES.ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/subscriptor/", function(){
		global $get_single_subscriptor;
		$response = $get_single_subscriptor->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_subscriptor");


// ================ INSERT SUBSCRIPTORES ================= 
	$insert_subscriptor = new InsertDBOperation("TBL_WEBSITE_SUBSCRIPTORES", 
		["ID", "NOMBRE", "EMAIL", "NOTAS"]);
	$insert_subscriptor->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_subscriptor->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/subscriptor/", function(){
		global $insert_subscriptor;
		$response = $insert_subscriptor->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_subscriptor");


// ================ UPDATE SUBSCRIPTORES ================= 
	$update_subscriptor = new UpdateDBOperation("TBL_WEBSITE_SUBSCRIPTORES", ["ID", "NOMBRE", "EMAIL", "NOTAS"], "ID");
	$update_subscriptor->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/subscriptor/", function(){
		global $update_subscriptor;
		$response = $update_subscriptor->execute();
		// $update_subscriptor->last_query();
		print_r(json_encode($response));
	}, $entidad."_update_subscriptor");

	
// ================ UPDATE WEBSITE ================= 

	$update_website = new UpdateDBOperation("TBL_WEBSITE_SITIOS", ["ID","ID_INSTANCIA","NOMBRE","EMAILS","DOMINIO","LINK_HOME"], "ID");
	$router->map( 'PUT', "$entidad/update_web/", function(){
		global $update_website;
		$response = $update_website->execute();
		// $update_subscriptor->last_query();
		print_r(json_encode($response));
	}, $entidad."_update_website");


// ================ INSERT WEBSITE ================ 

	
	$insert_website = new InsertDBOperation("TBL_WEBSITE_SITIOS",["ID_INSTANCIA","NOMBRE","EMAILS","DOMINIO","LINK_HOME"]);

	
	$router->map("POST","$entidad/insert_web/",function() { 

		global $insert_website, $database;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json); 

		$response = $insert_website->execute();
		$response['last']= $database -> last();
		print_r(json_encode($response));

	}, $entidad."_insert_website");



// ================ GET ALL FOTOS  ================= 
	$get_fotos = new GetDBOperation("TBL_WEBSITE_GALERIA_FOTOS");
	$get_fotos->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_fotos->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA], "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/fotos/", function(){
		global $get_fotos;
		$response = $get_fotos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_fotos_");
	// ================ GET CATEGORIAS ================
	$get_categorias_ = new GetDBOperation("TBL_WEBSITE_CATEGORIAS_FOTOS");
	$get_categorias_->columns = ["ID", "ID_INSTANCIA", "CATEGORIA"];
	$get_categorias_->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/categorias/", function () {
		global $get_categorias_;
		$response = $get_categorias_->execute();
		print_r(json_encode($response));
	}, $entidad."get_categorias_");

// ================= GET FOTOS FILTRO ===================
	$router->map('GET', "$entidad/buscar_fotos/", function (){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

			$busqueda = $_REQUEST["busqueda"];

			$response["data"] = $database->select("TBL_WEBSITE_GALERIA_FOTOS","*",Medoo::raw( "WHERE
            TBL_WEBSITE_GALERIA_FOTOS.ID_INSTANCIA = $INSTANCIA
            AND TBL_WEBSITE_GALERIA_FOTOS.TITULO LIKE '%$busqueda%'
            ORDER BY TBL_WEBSITE_GALERIA_FOTOS.ORDEN" ));

			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
			}
			
		$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."buscar_fotos");

// ================ UPLOAD FOTOS ================= 
	$router->map( 'POST', "$entidad/fotos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/public/foto_producto";

		if (!file_exists($output_dir)) {
		    mkdir($output_dir, 0755, true);
		}
		
		if(!empty($_FILES))
		{
			$ret = array();
			$response= array();
			
			
			$error =$_FILES["file"]["error"];
			//You need to handle  both cases
			//If Any browser does not support serializing of multiple files using FormData() 
			if(!is_array($_FILES["file"]["name"])) //single file
			{
				$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
		 	 	$fileName = md5(date("YmdHis") . $_FILES["file"]["name"]).".".$ext;
		 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
				$id_categoria = isset($_POST["id_categoria"]) ? $_POST["id_categoria"] : "5";
		 		$orden_max = $database->max("TBL_WEBSITE_GALERIA_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$INSTANCIA]
										//"ID_SITIO"=>$_POST["id_sitio"]]
									);
		 		if ($moved) {
		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_WEBSITE_GALERIA_FOTOS", []);
					//$insert_carpeta_archivo->add_external_value("ID_SITIO", 2);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
					$insert_carpeta_archivo->add_external_value("NOMBRE_ORI", $_FILES["file"]["name"]);
					$insert_carpeta_archivo->add_external_value("TIPO", $ext);
					$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
					$insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
					$insert_carpeta_archivo->add_external_value("ID_CATEGORIA", $id_categoria);		
					$insert_carpeta_archivo->add_external_value("ORDEN", $orden_max+1);

					$response = $insert_carpeta_archivo->execute();

		 			$response["response"] = "ok";
			    	$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
				  	echo json_encode($response);
		 		}
		    	else{
		    		$response["response"] = "error";
			    	$response["message"] = "No se guardó el archivo";
			    	$response["error"] = $error;
				  	echo json_encode($response);
		    	}
			}
			else  //Multiple files, file[]
			{
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				$response["error"] = $error;
			  	echo json_encode($response);
				die();

			}

		 }
	}, $entidad."upload_fotos_");

// ================ MOVER FOTO DE PRODUCTO ================= 
	$router->map( 'PUT', "$entidad/foto/mover/", function(){
		global $database, $INSTANCIA;
		$registro_actual = $database->get("TBL_WEBSITE_GALERIA_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_WEBSITE_GALERIA_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"]]
										//,"ID_SITIO"=>$registro_actual["ID_SITIO"]]
									);
		if ($_REQUEST["pos"] == "izquierda") {
			$database->update("TBL_WEBSITE_GALERIA_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]-1]);	
			$database->update("TBL_WEBSITE_GALERIA_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID"=>$registro_actual["ID"]]);	
		}

		if ($_REQUEST["pos"] == "derecha") {
			$database->update("TBL_WEBSITE_GALERIA_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]+1]);
			$database->update("TBL_WEBSITE_GALERIA_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID"=>$registro_actual["ID"]]);	
		}

		print_r(json_encode($registro_actual));

	}, $entidad."_mover_foto");

// ================== DELETE FOTO_PRODUCTO =======================
	$router->map( 'DELETE', "$entidad/foto/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_foto	= 	$_REQUEST["foto"];
		$response 	= 	array("response"=>"success"); 
		$registro_select = $database->get("TBL_WEBSITE_GALERIA_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);

		// Recorrer -1 el ORDEN de todos los registros posteriores al registro seleccionado
		$database->update("TBL_WEBSITE_GALERIA_FOTOS", 
			["ORDEN[-]"=>1], 
			["ORDEN[>]"=>$registro_select["ORDEN"]]
		);

		$data = $database->delete(
			"TBL_WEBSITE_GALERIA_FOTOS", // FROM
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_foto]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_foto");


// ================ UPDATE TITULO Y SUBTITULO  ================= 
	$update_info_foto = new UpdateDBOperation("TBL_WEBSITE_GALERIA_FOTOS",  ["TITULO", "SUBTITULO"], "ID");
	$router->map( 'PUT', "$entidad/foto/info/", function(){
		global $update_info_foto, $database;
		$response = $update_info_foto->execute();
		print_r(json_encode($response));
	}, $entidad."_update_info_foto");

// ================ GET ALL PRODUCTOS EN MENU ================= 
	$router->map( 'GET', "$entidad/menu/", function(){
		global $database, $INSTANCIA;
		$response = $database->select(
			"TBL_WEBSITE_MENU",
			"*",
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ORDER" => "ORDEN"
			]
		);
		echo json_encode($response);
	}, $entidad."getall_menu");

// ================ GET SINGLE PRODUCTO EN MENU ================= 
		$get_single_menu = new GetByDBOperation("TBL_WEBSITE_MENU");
		$get_single_menu->columns = ["ID", "NOMBRE", "DESCRIPCION", "PRECIO", "PRECIO", "IMAGEN", "STATUS[Int]", "CATEGORIA"];
		$get_single_menu->where = ["ID_INSTANCIA" => $INSTANCIA,"ID" => $_REQUEST["id"]];
		$router->map( 'GET', "$entidad/single_menu/", function(){
			global $get_single_menu, $INSTANCIA,$database;
			$response = $get_single_menu->execute();
			//$response["last"]=$database->last();
			print_r(json_encode($response));
		}, $entidad."_get_single_menu");

// ================ INSERT PRODUCTO EN MENU ================= 
	$router->map( 'POST', "$entidad/menu/", function(){
	global $database, $INSTANCIA, $USUARIO;
	$data = json_decode(file_get_contents('php://input'), true);
	$count = $database->count("TBL_WEBSITE_MENU", ["ID_INSTANCIA"=>$INSTANCIA]);
	$count++;
	$database -> insert("TBL_WEBSITE_MENU", [
		"ID_INSTANCIA" => $INSTANCIA,
		"NOMBRE" => $data["NOMBRE"],
		"DESCRIPCION" => $data["DESCRIPCION"],
		"PRECIO" => $data["PRECIO"],
		"IMAGEN" => $data["IMAGEN"],
		"ORDEN" => $count,
		"STATUS" => $data["STATUS"],
		"CATEGORIA" => $data["CATEGORIA"],
		"USUARIO_CREACION" => $USUARIO
	]);
	$response = [
		"response" => "success",
		"data" => $database->last(),
		"message" => "Registro creado correctamente",
		"count" => $count
	];
	echo json_encode($response);
	}, $entidad."_insert_menu");

// ================ UPDATE PRODUCTO EN MENU  ================= 
	$update_menu = new UpdateDBOperation("TBL_WEBSITE_MENU",  ["NOMBRE", "DESCRIPCION", "PRECIO","PRECIO","IMAGEN", "STATUS", "CATEGORIA"], "ID");
	$update_menu->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/menu/", function(){
		global $update_menu, $database;
		$response = $update_menu->execute();
		print_r(json_encode($response));
	}, $entidad."_update_menu");

// ================ PATCH ORDEN PRODUCTOS ================
	$router->map('PATCH', "$entidad/menu/orden/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$data = json_decode(file_get_contents('php://input'), true);
		$registro_actual = $database->get("TBL_WEBSITE_MENU", "*", ["ID"=>$data["id"]]);
		$max_cant = $database->max("TBL_WEBSITE_MENU", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA]);
		$response = [
			"response" => "success",
			"message" => "Orden actualizado"
		];

		if($data['orden'] == 'subir' && $registro_actual['ORDEN'] > 1){
			$registro_anterior =
				$database->get(
					"TBL_WEBSITE_MENU",
					"*",
					[
						"ORDEN" => $registro_actual["ORDEN"]-1,
						"ID_INSTANCIA" => $INSTANCIA
					]
				);
			$database->update(
				"TBL_WEBSITE_MENU",
				["ORDEN" => $registro_actual["ORDEN"]],
				["ID" => $registro_anterior["ID"]]
			);
			$database->update(
				"TBL_WEBSITE_MENU",
				["ORDEN[-]" => 1],
				["ID" => $registro_actual["ID"]]
			);
		}
		else if ($data['orden'] == 'bajar' && $registro_actual['ORDEN'] < $max_cant) {
			$registro_siguiente =
				$database->get(
					"TBL_WEBSITE_MENU",
					"*",
					[
						"ORDEN" => $registro_actual["ORDEN"]+1,
						"ID_INSTANCIA" => $INSTANCIA
					]
				);
			$database->update(
				"TBL_WEBSITE_MENU",
				["ORDEN" => $registro_actual["ORDEN"]],
				["ID" => $registro_siguiente["ID"]]
			);
			$database->update(
				"TBL_WEBSITE_MENU",
				["ORDEN[+]" => 1],
				["ID" => $registro_actual["ID"]]
			);
		}
		else{
			$response = [
				"response" => "error",
				"message" => "Orden no actualizado"
			];
		}

		echo json_encode($response);
	}, $entidad."_patch_orden_menu");

// ================ GET CATEGORIAS MENU ================
	$router->map( 'GET', "$entidad/menu/categorias/", function(){
		global $INSTANCIA, $database;
		$response = $database->select("TBL_WEBSITE_MENU_CATEGORIAS", ["ID", "NOMBRE"], ["ID_INSTANCIA"=>$INSTANCIA]);
		echo json_encode($response);
	}, $entidad."_get_menu_categorias");


	// ================ GET ALL RECURSOS ================= 
	$getall_recursos = new GetDBOperation("TBL_WEBSITE_RECURSOS");
	$getall_recursos -> columns = ["ID", "FECHA", "ARCHIVO", "NOMBRE_DOCUMENTO", "COMENTARIOS"];
	$getall_recursos -> where = ["AND"=>["ID_INSTANCIA"=>$INSTANCIA, "ARCHIVADO"=>"0"]];
	$router->map( 'GET', "$entidad/recursos/", function(){
		global $getall_recursos;
		$response = $getall_recursos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_recursos");

	// ================ GET SINGLE RECURSO ================= 
	$get_single_recurso = new GetByDBOperation("TBL_WEBSITE_RECURSOS");
	$get_single_recurso->columns = ["ID", "FECHA", "ARCHIVO", "NOMBRE_DOCUMENTO", "COMENTARIOS"];
	$get_single_recurso->where = ["ID" => $_REQUEST["ID"]];
	$router->map( 'GET', "$entidad/recurso/", function(){
		global $get_single_recurso;
		$response = $get_single_recurso->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_recurso");

	// =============== INSERT RECURSO ==================
	
	$superadmin_insert_recurso = new InsertDBOperation("TBL_WEBSITE_RECURSOS",["ARCHIVO", "NOMBRE_DOCUMENTO", "COMENTARIOS"]);
	$superadmin_insert_recurso->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map("POST","$entidad/recurso/",function() { 

		global $superadmin_insert_recurso, $database;

		$json =	file_get_contents("php://input"); 
		$recurso =	json_decode($json); 
		$response = $superadmin_insert_recurso->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_insert_recursos");


	// =============== UPDATE RECURSO (CON ARCHIVO) ==================

	$superadmin_update_recurso = new UpdateDBOperation("TBL_WEBSITE_RECURSOS",["ARCHIVO", "NOMBRE_DOCUMENTO", "COMENTARIOS"],"ID");
	$router->map("PUT","$entidad/recurso/", function() {
		
		global $superadmin_update_recurso;

		$json =	file_get_contents("php://input"); 
		$recurso =	json_decode($json);

		$response = $superadmin_update_recurso->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_recursos");

	// =============== UPDATE RECURSO (SIN ARCHIVO) ==================
	$superadmin_update_recurso = new UpdateDBOperation("TBL_WEBSITE_RECURSOS",["NOMBRE_DOCUMENTO", "COMENTARIOS"],"ID");
	$router->map("PUT","$entidad/recurso_sin_archivo/", function() {
		
		global $superadmin_update_recurso;

		$json =	file_get_contents("php://input"); 
		$recurso =	json_decode($json);

		$response = $superadmin_update_recurso->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_recursos_sin_archivo");

	// =============== DELETE RECURSO ==================

	$superadmin_delete_recurso = new UpdateDBOperation("TBL_WEBSITE_RECURSOS",["ARCHIVADO"],"ID");

	$router->map("PUT","$entidad/delete_recurso/", function() {
		
		global $superadmin_delete_recurso;

		$json =	file_get_contents("php://input"); 
		$recurso =	json_decode($json);

		$response = $superadmin_delete_recurso->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_delete_recurso");


    // =============== WEBSITE PROYECTOS ==================
    /*
    * endpoint: GET /get_proyecto_by_id
    * parameters:
    *   - ID_PROYECTO: ID del proyecto a obtener [number] (requerido)
    *   - id_idioma: idioma a consultar (por defecto: 'es')
    * output: objeto JSON con el proyecto solicitado
    */
    $router->map('GET', "$entidad/get_proyecto_by_id/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $id_proyecto = $_GET['ID_PROYECTO'] ?? null;
        $id_idioma = $_GET['id_idioma'] ?? 'es';

        if (!$id_proyecto) {
            echo json_encode([
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "El parámetro ID_PROYECTO es requerido."
            ]);
            return;
        }

        $proyecto = $database->get("TBL_WEBSITE_PROYECTOS(p)", [
            "[>]TBL_WEBSITE_PROYECTOS_TRAD(pt)" => ["p.ID" => "ID_PROYECTO"]
        ], [
            "p.ID",
            "p.ID_INSTANCIA",
            "p.ID_COLECCION",
            "p.IMAGEN",
            "p.NOMBRE_IMAGEN",
            "p.ETIQUETAS",
            "p.ENLACE",
            "p.ACTIVO",
            "p.FECHA_CREACION",
            "p.FECHA_ACTUALIZACION",
            "pt.TITULO",
            "pt.RESUMEN",
            "pt.DESCRIPCION",
            "pt.AUTOR",
            "pt.PERMALINK"
        ], [
            "p.ID" => $id_proyecto,
            "p.ID_INSTANCIA" => $INSTANCIA,
            "pt.ID_IDIOMA" => $id_idioma
        ]);

        if (!$proyecto) {
            echo json_encode([
                "response" => "error",
                "title" => "Proyecto no encontrado",
                "message" => "No se encontró el proyecto solicitado."
            ]);
            return;
        }

        $traducciones = $database->select(
            "TBL_WEBSITE_PROYECTOS_TRAD",
            [
                "ID_IDIOMA",
                "TITULO",
                "PERMALINK",
                "RESUMEN",
                "DESCRIPCION",
                "AUTOR"
            ],
            [
                "ID_PROYECTO" => $id_proyecto
            ]
        );

        $proyecto['TRADUCCIONES'] = [];

        foreach ($traducciones as $traduccion) {
            $proyecto['TRADUCCIONES'][$traduccion['ID_IDIOMA']] = [
                'TITULO' => $traduccion['TITULO'],
                'PERMALINK' => $traduccion['PERMALINK'],
                'RESUMEN' => $traduccion['RESUMEN'],
                'DESCRIPCION' => $traduccion['DESCRIPCION'],
                'AUTOR' => $traduccion['AUTOR']
            ];
        }
        $proyecto['IDIOMAS'] = array_column($traducciones, 'ID_IDIOMA');

        if (!empty($proyecto['ID_COLECCION'])) {
            $nombre_coleccion = $database->get("TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD", "NOMBRE", [
                "ID_COLECCION" => $proyecto['ID_COLECCION'],
                "ID_IDIOMA" => $id_idioma
            ]);
            $proyecto['NOMBRE_COLECCION'] = $nombre_coleccion ?: null;
        }

        $secciones = $database->select("TBL_WEBSITE_PROYECTOS_SECCIONES", [
            "ID",
            "TIPO",
            "ORDEN",
            "ACTIVO",
            "FECHA_CREACION",
            "FECHA_ACTUALIZACION"
        ], [
            "ID_PROYECTO" => $id_proyecto,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        foreach ($secciones as &$seccion) {
            $traducciones = $database->select("TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD", [
                "ID_IDIOMA",
                "VALUE",
                "VALUE_MOBILE",
                "TITULO",
                "PREVIEW",
                "VIDEO_MOBILE",
                "ENLACE"
            ], [
                "ID_SECCION" => $seccion['ID']
            ]);

            $traducciones_formateadas = [];
            foreach ($traducciones as $traduccion) {
                $traducciones_formateadas[$traduccion['ID_IDIOMA']] = [
                    'contenido' => $traduccion['VALUE'],
                    'contenido_mobile' => $traduccion['VALUE_MOBILE'] ?? '',
                    'titulo' => $traduccion['TITULO'] ?? '',
                    'preview' => $traduccion['PREVIEW'] ?? '',
                    'video_mobile' => $traduccion['VIDEO_MOBILE'] ?? '',
                    'enlace' => $traduccion['ENLACE'] ?? ''
                ];
            }

            $seccion['ID'] = $seccion['ID'];
            $seccion['TRADUCCIONES'] = $traducciones_formateadas;

            if (isset($traducciones_formateadas[$id_idioma])) {
                $seccion['contenido'] = $traducciones_formateadas[$id_idioma]['contenido'];
            }
        }

        usort($secciones, function ($a, $b) {
            return $a['ORDEN'] <=> $b['ORDEN'];
        });

        $proyecto['SECCIONES'] = $secciones;
        $proyecto['TOTAL_SECCIONES'] = count($secciones);

        echo json_encode([
            "response" => "success",
            "data" => $proyecto
        ]);
    }, $entidad . "_get_proyecto_by_id");

    /*
    * endpoint: GET /get_all_proyectos
    * output:  objeto JSON con todos los proyectos por instancia
    */
    $router->map('GET', "$entidad/get_all_proyectos/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        // Parámetros opcionales
        $id_coleccion = isset($_GET['id_coleccion']) ? $_GET['id_coleccion'] : null;
        $id_idioma = isset($_GET['id_idioma']) ? $_GET['id_idioma'] : 'es';

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$proyectos, $id_coleccion, $id_idioma) {

            // Condiciones base
            $where = [
                "p.ID_INSTANCIA" => $INSTANCIA,
                "p.ARCHIVADO" => 0,
                "pt.ID_IDIOMA" => $id_idioma,
                "ORDER" => ["p.ORDEN" => "ASC"]
            ];

            if ($id_coleccion !== null) {
                $where["p.ID_COLECCION"] = $id_coleccion;
            }

            $proyectos = $database->select("TBL_WEBSITE_PROYECTOS(p)", [
                "[>]TBL_WEBSITE_PROYECTOS_TRAD(pt)" => ["p.ID" => "ID_PROYECTO"]
            ], [
                "p.ID",
                "p.ID_INSTANCIA",
                "p.ID_COLECCION",
                "p.IMAGEN",
                "p.NOMBRE_IMAGEN",
                "p.ETIQUETAS",
                "p.ACTIVO",
                "p.ORDEN",
                "p.FECHA_CREACION",
                "p.FECHA_ACTUALIZACION",
                "pt.TITULO",
                "pt.RESUMEN",
                "pt.DESCRIPCION",
                "pt.AUTOR",
                "pt.PERMALINK"
            ], $where);

            $ids_proyectos = array_column($proyectos, 'ID');

            if (!empty($ids_proyectos)) {
                $proyectos_trad = $database->select("TBL_WEBSITE_PROYECTOS_TRAD", [
                    "ID_PROYECTO",
                    "ID_IDIOMA"
                ], [
                    "ID_PROYECTO" => $ids_proyectos
                ]);

                // Agrupar idiomas por ID_PROYECTO
                $idiomas_por_proyecto = [];
                foreach ($proyectos_trad as $row) {
                    $id = $row['ID_PROYECTO'];
                    $idioma = $row['ID_IDIOMA'];
                    if (!isset($idiomas_por_proyecto[$id])) {
                        $idiomas_por_proyecto[$id] = [];
                    }
                    if (!in_array($idioma, $idiomas_por_proyecto[$id])) {
                        $idiomas_por_proyecto[$id][] = $idioma;
                    }
                }

                // Obtener secciones para cada proyecto
                $secciones_raw = $database->select("TBL_WEBSITE_PROYECTOS_SECCIONES(ps)", [
                    "[>]TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD(st)" => ["ps.ID" => "ID_SECCION"]
                ], [
                    "ps.ID(seccion_id)",
                    "ps.ID_PROYECTO",
                    "ps.TIPO",
                    "ps.ORDEN",
                    "ps.ACTIVO",
                    "ps.FECHA_CREACION",
                    "ps.FECHA_ACTUALIZACION",
                    "st.value(contenido)"
                ], [
                    "AND" => [
                        "ps.ID_PROYECTO" => $ids_proyectos,
                        "ps.ID_INSTANCIA" => $INSTANCIA,
                        "st.ID_IDIOMA" => $id_idioma
                    ]
                ]);

                $secciones_por_proyecto = [];
                $total_secciones_por_proyecto = [];
                foreach ($secciones_raw as $seccion) {
                    $id_proyecto = $seccion['ID_PROYECTO'];
                    if (!isset($secciones_por_proyecto[$id_proyecto])) {
                        $secciones_por_proyecto[$id_proyecto] = [];
                        $total_secciones_por_proyecto[$id_proyecto] = [];
                    }

                    $secciones_por_proyecto[$id_proyecto][] = [
                        'ID' => $seccion['seccion_id'],
                        'TIPO' => $seccion['TIPO'],
                        'ORDEN' => $seccion['ORDEN'],
                        'ACTIVO' => $seccion['ACTIVO'],
                        'CONTENIDO' => $seccion['contenido'],
                        'FECHA_CREACION' => $seccion['FECHA_CREACION'],
                        'FECHA_ACTUALIZACION' => $seccion['FECHA_ACTUALIZACION']
                    ];

                    if (!in_array($seccion['seccion_id'], $total_secciones_por_proyecto[$id_proyecto])) {
                        $total_secciones_por_proyecto[$id_proyecto][] = $seccion['seccion_id'];
                    }
                }

                // Ordenar secciones por orden
                foreach ($secciones_por_proyecto as &$secciones) {
                    usort($secciones, function ($a, $b) {
                        return $a['ORDEN'] <=> $b['ORDEN'];
                    });
                }

                // Agregar idiomas y secciones a cada proyecto
                foreach ($proyectos as &$proyecto) {
                    $proyecto['IDIOMAS'] = $idiomas_por_proyecto[$proyecto['ID']] ?? [];
                    $proyecto['SECCIONES'] = $secciones_por_proyecto[$proyecto['ID']] ?? [];
                    $proyecto['TOTAL_SECCIONES'] = count($total_secciones_por_proyecto[$proyecto['ID']] ?? []); // Usar el conteo de IDs únicos
                }
            }


            $ids_colecciones = array_unique(
                array_filter(array_column($proyectos, 'ID_COLECCION'))
            );

            $colecciones_trad = [];
            if (!empty($ids_colecciones)) {
                $colecciones_trad_rows = $database->select(
                    "TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD",
                    ["ID_COLECCION", "NOMBRE"],
                    [
                        "ID_COLECCION" => $ids_colecciones,
                        "ID_IDIOMA" => $id_idioma
                    ]
                );

                foreach ($colecciones_trad_rows as $row) {
                    $colecciones_trad[$row['ID_COLECCION']] = $row['NOMBRE'];
                }
            }

            foreach ($proyectos as &$proyecto) {
                $id_col = $proyecto['ID_COLECCION'];
                $proyecto['NOMBRE_COLECCION'] = $colecciones_trad[$id_col] ?? null;
            }

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        });

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Datos obtenidos correctamente!",
                "message" => "Se han obtenido los datos correctamente",
                "data" => $proyectos
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_all_proyectos/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => $respuesta_log_errores
                    ? "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }

        print_r(json_encode($response));
    }, $entidad . "_get_all_proyectos");

    /*
    * endpoint: POST /crear_proyecto
    * parameters: objeto JSON con los siguientes campos:
    *   - ID_COLECCION: ID de la colección a la que pertenece el proyecto (opcional) [number]
    *   - ETIQUETAS: String de etiquetas asociadas al proyecto, separadas por comas [string[]] (opcional) {ejemplo: "tag1,tag2,tag3"}
    *   - IMAGEN: Nombre del archivo de la imagen grande del proyecto (opcional) [string]
    *   - IMAGEN_M: Nombre del archivo de la imagen mediana del proyecto (requerido) [string] (opcional)
    *   - IMAGEN_S: Nombre del archivo de la imagen pequeña del proyecto (opcional) [string]
    *   - CAPTION_IMAGEN: Texto de la leyenda de la imagen del proyecto (opcional) [string]
    *   - ALT_IMAGEN: Texto alternativo de la imagen del proyecto (opcional) [string]
    *   - LINK_IMAGEN: Enlace asociado a la imagen del proyecto (opcional) [string]
    *   - IDIOMAS: Array de códigos de idioma disponibles para el proyecto (requerido) [string[]] {ejemplo: ["es", "en"]}
    *   - TRADUCCIONES: Objeto con las traducciones del proyecto por idioma (requerido) [object]
    *      {ejemplo: {
    *        "es": {
    *          "AUTOR": "[string]",
    *          "TITULO": "[string]",
    *          "RESUMEN": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        },
    *        "en": {
    *          "AUTOR": "[string]",
    *          "TITULO": "[string]",
    *          "RESUMEN": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        }
    *      }}
    */
    $router->map('POST', "$entidad/crear_proyecto/", function () {
        // Este endpoint crea un nuevo proyecto, pero ademas,
        // crea las traducciones del proyecto y las relaciones con los idiomas
        // asi que por cada traduccion que venga en el objeto JSON, se debe crear una entrada en la TBL_WEBSITE_PROYECTOS_TRAD
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $proyecto = json_decode($json, true);

        if (!$proyecto) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta_principal = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$proyecto_id, $INSTANCIA, $USUARIO, $proyecto) {
            try {
                $id_coleccion = $proyecto['ID_COLECCION'] ?? null;
                $id_padre = $proyecto['ID_PADRE'] ?? null;
                $etiquetas = $proyecto['ETIQUETAS'] ?? null;
                $imagen = $proyecto['IMAGEN'] ?? null;
                $nombre_imagen = $proyecto['NOMBRE_IMAGEN'] ?? null;
                $enlace = $proyecto['ENLACE'] ?? null;
                // $imagen_m = $proyecto['IMAGEN_M'] ?? null;
                // $imagen_s = $proyecto['IMAGEN_S'] ?? null;
                // $caption_imagen = $proyecto['CAPTION_IMAGEN'] ?? null;
                // $alt_imagen = $proyecto['ALT_IMAGEN'] ?? null;
                // $link_imagen = $proyecto['LINK_IMAGEN'] ?? null;
                $archivado = $proyecto['ARCHIVADO'] ?? 0;
                $activo = $proyecto['ACTIVO'] ?? 1;

                if (empty($imagen) || !isset($proyecto['IDIOMAS']) || !is_array($proyecto['IDIOMAS']) || empty($proyecto['IDIOMAS']) || !isset($proyecto['TRADUCCIONES'])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000001";
                    $mensaje_error = "Campos requeridos faltantes";
                    return false;
                }

                // Validar enlace si se proporciona
                if (isset($enlace)) {
                    $enlace = trim($enlace);
                    
                    // Si después del trim está vacío, permitir (es opcional)
                    if (empty($enlace)) {
                        $enlace = '';
                    } else {
                        // Validar que comience con https://
                        if (strpos(strtolower($enlace), 'https://') !== 0) {
                            $tipo_error = "VALIDATION_ERROR";
                            $codigo_error = "VAL-000000011";
                            $mensaje_error = "El enlace debe comenzar con https://";
                            return false;
                        }
                        
                        // Validar que sea una URL válida
                        if (!filter_var($enlace, FILTER_VALIDATE_URL)) {
                            $tipo_error = "VALIDATION_ERROR";
                            $codigo_error = "VAL-000000012";
                            $mensaje_error = "El enlace no es una URL válida";
                            return false;
                        }
                    }
                }

                $database->insert('TBL_WEBSITE_PROYECTOS', [
                    'ID_INSTANCIA'      => $INSTANCIA,
                    'ID_PADRE'          => $id_padre,
                    'ID_COLECCION'      => $id_coleccion,
                    'ETIQUETAS'         => $etiquetas,
                    'IMAGEN'            => $imagen,
                    'NOMBRE_IMAGEN'     => $nombre_imagen,
                    'ENLACE'            => $enlace,
                    // 'IMAGEN_M'          => $imagen_m,
                    // 'IMAGEN_S'          => $imagen_s,
                    // 'CAPTION_IMAGEN'    => $caption_imagen,
                    // 'ALT_IMAGEN'        => $alt_imagen,
                    // 'LINK_IMAGEN'       => $link_imagen,
                    'ACTIVO'            => $activo,
                    'ARCHIVADO'         => $archivado,
                    'FECHA_CREACION'    => date('Y-m-d H:i:s'),
                    'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                    'USUARIO_CREACION'        => $USUARIO,
                    'USUARIO_ACTUALIZACION'   => $USUARIO
                ]);

                $proyecto_id = $database->id();

                if (!$proyecto_id) {
                    $error_info = $database->error();
                    $codigo_error = "BD-000000003 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERTAR PROYECTO";
                    return false;
                }

                foreach ($proyecto['IDIOMAS'] as $idioma_code) {
                    if (isset($proyecto['TRADUCCIONES'][$idioma_code])) {
                        $traduccion = $proyecto['TRADUCCIONES'][$idioma_code];

                        $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_TRAD', 'ID', [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'PERMALINK' => $traduccion['PERMALINK']
                        ]);

                        if ($permalink_existente) {
                            $contador = 1;
                            $permalink_base = $traduccion['PERMALINK'];
                            do {
                                $nuevo_permalink = $permalink_base . '-' . $contador;
                                $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_TRAD', 'ID', [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'PERMALINK' => $nuevo_permalink
                                ]);
                                $contador++;
                            } while ($permalink_existente);

                            $traduccion['PERMALINK'] = $nuevo_permalink;
                        }

                        if (empty($traduccion['AUTOR']) || empty($traduccion['TITULO']) || empty($traduccion['PERMALINK'])) {
                            $tipo_error = "VALIDATION_ERROR";
                            $codigo_error = "VAL-000000002";
                            $mensaje_error = "Campos de traducción requeridos faltantes para el idioma '{$idioma_code}'.";
                            return false;
                        }

                        $database->insert('TBL_WEBSITE_PROYECTOS_TRAD', [
                            'ID_PROYECTO' => $proyecto_id,
                            'ID_IDIOMA' => $idioma_code,
                            'AUTOR' => $traduccion['AUTOR'] ?? null,
                            'TITULO' => $traduccion['TITULO'] ?? null,
                            'RESUMEN' => $traduccion['RESUMEN'] ?? null,
                            'DESCRIPCION' => $traduccion['DESCRIPCION'] ?? null,
                            'PERMALINK' => $traduccion['PERMALINK'] ?? null
                        ]);

                        $db_error_info = $database->error();
                        if ($db_error_info[2]) {
                            $codigo_error = "BD-000000004 | " . $db_error_info[1];
                            $mensaje_error = $db_error_info[2];
                            $tipo_error = "INSERTAR TRADUCCION";
                            return false;
                        }
                    } else {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000003";
                        $mensaje_error = "Traducción faltante para el idioma '{$idioma_code}'.";
                        return false;
                    }
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000001";
                $mensaje_error = "Error al crear el proyecto: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta_principal === true) {
            $response = [
                "response" => "success",
                "title" => "¡Proyecto creado correctamente!",
                "message" => "El proyecto ha sido creado exitosamente.",
                "data" => ["ID_PROYECTO" => $proyecto_id]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/crear_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo crear el proyecto",
                    "message" => $mensaje_error,
                    "data" => ["ID_ERROR" => $id_error_log]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al registrar el error",
                    "message" => "No se pudo registrar el error en el log. Por favor, contacte a su administrador o soporte.",
                    "data" => ["CODIGO_ERROR" => $codigo_error, "MENSAJE_ERROR" => $mensaje_error]
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_crear_proyecto");

    /*
    * endpoint: PUT /actualizar_proyecto
    * parameters: objeto JSON con los siguientes campos:
    *  - ID_PROYECTO: ID del proyecto a actualizar [number] (requerido)
    * - ID_COLECCION: ID de la colección a la que pertenece el proyecto (opcional) [number]
    * - ETIQUETAS: String de etiquetas asociadas al proyecto, separadas por comas [string[]] (opcional) {ejemplo: "tag1,tag2,tag3"}
    * - IMAGEN: Nombre del archivo de la imagen grande del proyecto (opcional) [string]
    * - IDIOMAS: Array de códigos de idioma disponibles para el proyecto (requerido) [string[]] {ejemplo: ["es", "en"]}
    * - TRADUCCIONES: Objeto con las traducciones del proyecto por idioma (requerido) [object]
    */
    $router->map('PUT', "$entidad/actualizar_proyecto/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido.",
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data) {
            if (!$data || !isset($data['ID_PROYECTO'])) {
                $tipo_error = "VALIDATION_ERROR";
                $codigo_error = "VAL-000000001";
                $mensaje_error = "ID_PROYECTO es requerido.";
                return false;
            }

            $id_proyecto = $data['ID_PROYECTO'];

            // Verificar si el proyecto existe
            $proyecto_existente = $database->get("TBL_WEBSITE_PROYECTOS", "ID", [
                "ID" => $id_proyecto,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$proyecto_existente) {
                $tipo_error = "NOT_FOUND";
                $codigo_error = "NF-000000001";
                $mensaje_error = "Proyecto no encontrado o ya está archivado.";
                return false;
            }

            $campos_permitidos = ['ID_COLECCION', 'ETIQUETAS', 'IMAGEN', 'ENLACE', 'ACTIVO'];
            $datos_actualizacion = [
                'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                'USUARIO_ACTUALIZACION' => $USUARIO
            ];

            // Validar enlace si se proporciona
            if (isset($data['ENLACE'])) {
                $enlace = trim($data['ENLACE']);
                
                // Si después del trim está vacío, permitir (es opcional)
                if (empty($enlace)) {
                    $data['ENLACE'] = '';
                } else {
                    // Validar que comience con https://
                    if (strpos(strtolower($enlace), 'https://') !== 0) {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000011";
                        $mensaje_error = "El enlace debe comenzar con https://";
                        return false;
                    }
                    
                    // Validar que sea una URL válida
                    if (!filter_var($enlace, FILTER_VALIDATE_URL)) {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000012";
                        $mensaje_error = "El enlace no es una URL válida";
                        return false;
                    }
                    
                    // Usar el valor limpio
                    $data['ENLACE'] = $enlace;
                }
            }

            foreach ($campos_permitidos as $campo) {
                if (isset($data[$campo])) {
                    $datos_actualizacion[$campo] = $data[$campo];
                }
            }

            // Actualizar el proyecto en la base de datos
            $database->update("TBL_WEBSITE_PROYECTOS", $datos_actualizacion, [
                "ID" => $id_proyecto,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ACTUALIZAR PROYECTO";
                return false;
            }

            // Actualizar traducciones si se proporcionan
            if (isset($data['TRADUCCIONES']) && is_array($data['TRADUCCIONES'])) {

                foreach ($data['TRADUCCIONES'] as $idioma_code => $traduccion) {
                    if (is_array($traduccion)) {
                        // Verificar si la traducción ya existe
                        $traduccion_existente = $database->has('TBL_WEBSITE_PROYECTOS_TRAD', [
                            'ID_PROYECTO' => $id_proyecto,
                            'ID_IDIOMA' => $idioma_code
                        ]);

                        $datos_traduccion = [];
                        if (isset($traduccion['AUTOR'])) $datos_traduccion['AUTOR'] = $traduccion['AUTOR'];
                        if (isset($traduccion['TITULO'])) $datos_traduccion['TITULO'] = $traduccion['TITULO'];
                        if (isset($traduccion['RESUMEN'])) $datos_traduccion['RESUMEN'] = $traduccion['RESUMEN'];
                        if (isset($traduccion['DESCRIPCION'])) $datos_traduccion['DESCRIPCION'] = $traduccion['DESCRIPCION'];
                        if (isset($traduccion['PERMALINK'])) {
                            // Verificar que el permalink no exista en otro proyecto
                            $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_TRAD', 'ID_PROYECTO', [
                                'PERMALINK' => $traduccion['PERMALINK'],
                                'ID_PROYECTO[!]' => $id_proyecto
                            ]);

                            if ($permalink_existente) {
                                $contador = 1;
                                $permalink_base = $traduccion['PERMALINK'];
                                do {
                                    $nuevo_permalink = $permalink_base . '-' . $contador;
                                    $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_TRAD', 'ID_PROYECTO', [
                                        'PERMALINK' => $nuevo_permalink,
                                        'ID_PROYECTO[!]' => $id_proyecto
                                    ]);
                                    $contador++;
                                } while ($permalink_existente);
                                $traduccion['PERMALINK'] = $nuevo_permalink;
                            }
                            $datos_traduccion['PERMALINK'] = $traduccion['PERMALINK'];
                        }

                        if (!empty($datos_traduccion)) {
                            if ($traduccion_existente) {
                                // Actualizar traducción existente
                                $database->update('TBL_WEBSITE_PROYECTOS_TRAD', $datos_traduccion, [
                                    'ID_PROYECTO' => $id_proyecto,
                                    'ID_IDIOMA' => $idioma_code
                                ]);
                            } else {
                                // Insertar nueva traducción
                                $datos_traduccion['ID_PROYECTO'] = $id_proyecto;
                                $datos_traduccion['ID_IDIOMA'] = $idioma_code;
                                $database->insert('TBL_WEBSITE_PROYECTOS_TRAD', $datos_traduccion);
                            }

                            $db_error_info = $database->error();
                            if ($db_error_info[2]) {
                                $codigo_error = "BD-000000006 | " . $db_error_info[1];
                                $mensaje_error = $db_error_info[2];
                                $tipo_error = "ACTUALIZAR TRADUCCION";
                                return false;
                            }
                        }
                    }
                }
            }

            return true;
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Proyecto actualizado correctamente!",
                "message" => "El proyecto ha sido actualizado exitosamente.",
                "data" => ["ID_PROYECTO" => $data['ID_PROYECTO']],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar el proyecto",
                    "message" => "No se pudo actualizar el proyecto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error_log . "</span></b>",
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar el proyecto",
                    "message" => "No se pudo actualizar el proyecto. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_actualizar_proyecto");

  $router->map('PUT', "$entidad/eliminar_proyecto/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data) {
            if (!$data || !isset($data['ID_PROYECTO'])) {
                $tipo_error = "VALIDATION_ERROR";
                $codigo_error = "VAL-000000004";
                $mensaje_error = "ID_PROYECTO es requerido.";
                return false;
            }

            $id_proyecto = $data['ID_PROYECTO'];

            $proyecto_existente = $database->get("TBL_WEBSITE_PROYECTOS", "ID", [
                "ID" => $id_proyecto,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$proyecto_existente) {
                $tipo_error = "NOT_FOUND";
                $codigo_error = "NF-000000001";
                $mensaje_error = "Proyecto no encontrado o ya está archivado.";
                return false;
            }

            $database->update("TBL_WEBSITE_PROYECTOS", [
                "ARCHIVADO" => 1,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id_proyecto,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ARCHIVAR PROYECTO";
                return false;
            }

            return true;
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Proyecto eliminado correctamente!",
                "message" => "El proyecto ha sido archivado exitosamente.",
                "data" => ["ID_PROYECTO" => $data['ID_PROYECTO']]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/eliminar_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo eliminar el proyecto",
                    "message" => "No se pudo eliminar el proyecto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error_log . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo eliminar el proyecto",
                    "message" => "No se pudo eliminar el proyecto. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_eliminar_proyecto");

    /*
    * endpoint: PUT /actualizar_orden_proyectos
    * parameters: objeto JSON con los siguientes campos:
    *   - orden: Array de IDs de proyectos en el nuevo orden deseado (requerido) [array]
    *      {ejemplo: ["28", "11", "5", "3"]}
    */
    $router->map('PUT', "$entidad/actualizar_orden_proyectos/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;
        $proyectos_actualizados = 0;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta_principal = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$proyectos_actualizados, $INSTANCIA, $USUARIO, $data) {
            try {
                // Validar que se envió el array de orden
                if (!isset($data['orden']) || !is_array($data['orden']) || empty($data['orden'])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000001";
                    $mensaje_error = "Se requiere un array de IDs en el campo 'orden' y no puede estar vacío.";
                    return false;
                }

                $orden = $data['orden'];

                // Validar que todos los elementos sean números
                foreach ($orden as $id) {
                    if (!is_numeric($id) || $id <= 0) {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000002";
                        $mensaje_error = "Todos los IDs deben ser números enteros positivos.";
                        return false;
                    }
                }

                // Verificar que todos los IDs existen en la base de datos y pertenecen a la instancia
                $ids_placeholders = str_repeat('?,', count($orden) - 1) . '?';
                $proyectos_existentes = $database->select('TBL_WEBSITE_PROYECTOS', 'ID', [
                    'AND' => [
                        'ID_INSTANCIA' => $INSTANCIA,
                        'ACTIVO' => 1,
                        'ID' => $orden
                    ]
                ]);

                if (count($proyectos_existentes) !== count($orden)) {
                    $ids_existentes = array_map('strval', $proyectos_existentes);
                    $ids_no_encontrados = array_diff($orden, $ids_existentes);

                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000003";
                    $mensaje_error = "Los siguientes IDs de proyecto no existen o están inactivos: " . implode(', ', $ids_no_encontrados);
                    return false;
                }

                // Actualizar el orden de cada proyecto
                foreach ($orden as $posicion => $proyecto_id) {
                    $nuevo_orden = $posicion + 1;

                    $resultado = $database->update('TBL_WEBSITE_PROYECTOS', [
                        'ORDEN' => $nuevo_orden,
                        'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                        'USUARIO_ACTUALIZACION' => $USUARIO
                    ], [
                        'AND' => [
                            'ID' => $proyecto_id,
                            'ID_INSTANCIA' => $INSTANCIA
                        ]
                    ]);

                    $db_error_info = $database->error();
                    if ($db_error_info[2]) {
                        $codigo_error = "BD-000000001 | " . $db_error_info[1];
                        $mensaje_error = "Error al actualizar el orden del proyecto ID {$proyecto_id}: " . $db_error_info[2];
                        $tipo_error = "ACTUALIZAR_ORDEN";
                        return false;
                    }

                    if ($resultado->rowCount() > 0) {
                        $proyectos_actualizados++;
                    }
                }

                // Verificar que se actualizó al menos un proyecto
                if ($proyectos_actualizados === 0) {
                    $tipo_error = "UPDATE_ERROR";
                    $codigo_error = "UPD-000000001";
                    $mensaje_error = "No se pudo actualizar el orden de ningún proyecto.";
                    return false;
                }

                return true;

            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000001";
                $mensaje_error = "Error al actualizar el orden de los proyectos: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta_principal === true) {
            $response = [
                "response" => "success",
                "title" => "¡Orden actualizado correctamente!",
                "message" => "El orden de los proyectos ha sido actualizado exitosamente.",
                "data" => [
                    "proyectos_actualizados" => $proyectos_actualizados,
                    "nuevo_orden" => $data['orden']
                ]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_orden_proyectos/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar el orden",
                    "message" => $mensaje_error,
                    "data" => ["ID_ERROR" => $id_error_log]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al registrar el error",
                    "message" => "No se pudo registrar el error en el log. Por favor, contacte a su administrador o soporte.",
                    "data" => ["CODIGO_ERROR" => $codigo_error, "MENSAJE_ERROR" => $mensaje_error]
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_actualizar_orden_proyectos");

    /*
    * endpoint: GET /get_all_idiomas
    * output: objeto JSON con todos los idiomas disponibles
    */
    $router->map('GET', "$entidad/get_all_idiomas/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$idiomas) {

            $idiomas = $database->select("TBL_WEBSITE_PROYECTOS_IDIOMAS", [
                "ID",
                "NOMBRE",
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000001 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Datos obtenidos correctamente!",
                "message" => "Se han obtenido los datos correctamente",
                "data" => $idiomas
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_all_idiomas/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => $respuesta_log_errores
                    ? "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }

        print_r(json_encode($response));
    }, $entidad . "_get_all_idiomas");

    /*
    * endpoint: GET /get_all_colecciones
    * output: objeto JSON con todas las colecciones de proyectos
    */
    $router->map('GET', "$entidad/get_all_colecciones/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        // Parámetro opcional para idioma específico
        $id_idioma = $_GET['id_idioma'] ?? null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$colecciones, $id_idioma) {

            // Primero obtenemos las colecciones base
            $colecciones_base = $database->select("TBL_WEBSITE_PROYECTOS_COLECCIONES", [
                "ID",
                "ID_INSTANCIA",
                "IMAGEN",
                "NOMBRE_IMAGEN",
                "ORDEN",
                "ACTIVO",
                "FECHA_CREACION",
                "FECHA_ACTUALIZACION"
            ], [
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000002 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL COLECCIONES";
                return false;
            }

            if (empty($colecciones_base)) {
                $colecciones = [];
                return true;
            }

            $ids_colecciones = array_column($colecciones_base, 'ID');

            // Condiciones para las traducciones
            $where_traducciones = ["ID_COLECCION" => $ids_colecciones];
            if ($id_idioma) {
                $where_traducciones["ID_IDIOMA"] = $id_idioma;
            }

            // Obtenemos todas las traducciones
            $traducciones_raw = $database->select("TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD", [
                "ID_COLECCION",
                "ID_IDIOMA",
                "NOMBRE",
                "DESCRIPCION",
                "PERMALINK"
            ], $where_traducciones);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL TRADUCCIONES";
                return false;
            }

            // Agrupar traducciones por ID_COLECCION
            $traducciones_por_coleccion = [];
            foreach ($traducciones_raw as $traduccion) {
                $id_col = $traduccion['ID_COLECCION'];
                if (!isset($traducciones_por_coleccion[$id_col])) {
                    $traducciones_por_coleccion[$id_col] = [];
                }
                $traducciones_por_coleccion[$id_col][] = [
                    'ID_IDIOMA' => $traduccion['ID_IDIOMA'],
                    'NOMBRE' => $traduccion['NOMBRE'],
                    'DESCRIPCION' => $traduccion['DESCRIPCION'],
                    'PERMALINK' => $traduccion['PERMALINK']
                ];
            }

            // Combinar colecciones con sus traducciones
            $colecciones = [];
            foreach ($colecciones_base as $coleccion) {
                $coleccion['TRADUCCIONES'] = $traducciones_por_coleccion[$coleccion['ID']] ?? [];
                $coleccion['IDIOMAS'] = array_column($coleccion['TRADUCCIONES'], 'ID_IDIOMA');

                // Si se especifica un idioma, agregar los datos de traducción directamente
                if ($id_idioma && !empty($coleccion['TRADUCCIONES'])) {
                    $traduccion_actual = array_filter($coleccion['TRADUCCIONES'], function ($trad) use ($id_idioma) {
                        return $trad['ID_IDIOMA'] === $id_idioma;
                    });

                    if (!empty($traduccion_actual)) {
                        $traduccion_actual = array_values($traduccion_actual)[0];
                        $coleccion['NOMBRE'] = $traduccion_actual['NOMBRE'];
                        $coleccion['DESCRIPCION'] = $traduccion_actual['DESCRIPCION'];
                        $coleccion['PERMALINK'] = $traduccion_actual['PERMALINK'];
                    }
                }

                $colecciones[] = $coleccion;
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Datos obtenidos correctamente!",
                "message" => "Se han obtenido los datos correctamente",
                "data" => $colecciones
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_all_colecciones/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => $respuesta_log_errores
                    ? "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        print_r(json_encode($response));
    }, $entidad . "_get_all_colecciones");

    /*
    * endpoint: GET /get_coleccion_by_id
    * output: objeto JSON con la coleccion y sus traducciones por id
    */
    $router->map('GET', "$entidad/get_coleccion_by_id/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        // Parámetro requerido ID_COLECCION
        $id_coleccion = $_GET['id_coleccion'] ?? null;

        if (!$id_coleccion) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "El parámetro 'id_coleccion' es requerido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$coleccion, $id_coleccion) {

            // Obtenemos la colección base
            $coleccion_base = $database->get("TBL_WEBSITE_PROYECTOS_COLECCIONES", [
                "ID",
                "ID_INSTANCIA",
                "IMAGEN",
                "NOMBRE_IMAGEN",
                "ORDEN",
                "ACTIVO",
                "FECHA_CREACION",
                "FECHA_ACTUALIZACION"
            ], [
                "ID" => $id_coleccion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            if (!$coleccion_base) {
                $tipo_error = "NOT_FOUND";
                $codigo_error = "NF-000000001";
                $mensaje_error = "Colección no encontrada.";
                return false;
            }

            // Obtenemos las traducciones de la colección
            $traducciones_raw = $database->select("TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD", [
                "ID_COLECCION",
                "ID_IDIOMA",
                "NOMBRE",
                "DESCRIPCION",
                "PERMALINK"
            ], [
                "ID_COLECCION" => $id_coleccion
            ]);

            if ($database->error()[2]) {
                $codigo_error = "BD-000000002 | Error al obtener las traducciones.";
                return false;
            }

            // Agrupar traducciones por ID_IDIOMA
            $traducciones_por_idioma = [];

            foreach ($traducciones_raw as $traduccion) {
                $id_idioma = $traduccion['ID_IDIOMA'];
                if (!isset($traducciones_por_idioma[$id_idioma])) {
                    $traducciones_por_idioma[$id_idioma] = [];
                }
                $traducciones_por_idioma[$id_idioma][] = [
                    'NOMBRE' => $traduccion['NOMBRE'],
                    'DESCRIPCION' => $traduccion['DESCRIPCION'],
                    'PERMALINK' => $traduccion['PERMALINK']
                ];
            }

            // Construir la colección con sus traducciones
            $coleccion = [
                'ID' => $coleccion_base['ID'],
                'ID_INSTANCIA' => $coleccion_base['ID_INSTANCIA'],
                'IMAGEN' => $coleccion_base['IMAGEN'],
                'NOMBRE_IMAGEN' => $coleccion_base['NOMBRE_IMAGEN'],
                'ORDEN' => $coleccion_base['ORDEN'],
                'ACTIVO' => $coleccion_base['ACTIVO'],
                'FECHA_CREACION' => $coleccion_base['FECHA_CREACION'],
                'FECHA_ACTUALIZACION' => $coleccion_base['FECHA_ACTUALIZACION'],
                'TRADUCCIONES' => $traducciones_por_idioma
            ];

            // Si hay traducciones, agregar los idiomas
            if (!empty($coleccion['TRADUCCIONES'])) {
                $coleccion['IDIOMAS'] = array_keys($coleccion['TRADUCCIONES']);
            } else {
                $coleccion['IDIOMAS'] = [];
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Datos obtenidos correctamente!",
                "message" => "Se han obtenido los datos correctamente",
                "data" => $coleccion
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_coleccion_by_id/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => $respuesta_log_errores
                    ? "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        print_r(json_encode($response));
    }, $entidad . "_get_coleccion_by_id");

    /*
    * endpoint: PUT /cambiar_estatus_coleccion
    * parameters: objeto JSON con los siguientes campos:
    *  - ID_COLECCION: ID de la colección a la que pertenece el proyecto (requerido) [number]
    * - ESTATUS: Nuevo estatus de la colección (1 para activo, 0 para inactivo) [number]
    * output: objeto JSON con el resultado de la eliminación de la colección
    */
    $router->map('PUT', "$entidad/cambiar_estatus_coleccion/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data) {
            if (!$data || !isset($data['ID_COLECCION']) || !isset($data['ACTIVO'])) {
                $tipo_error = "VALIDATION_ERROR";
                $codigo_error = "VAL-000000004";
                $mensaje_error = "ID_COLECCION y ACTIVO son requeridos.";
                return false;
            }

            $id_coleccion = $data['ID_COLECCION'];
            $activo = $data['ACTIVO'];

            $coleccion_existente = $database->get("TBL_WEBSITE_PROYECTOS_COLECCIONES", "ID", [
                "ID" => $id_coleccion,
                "ID_INSTANCIA" => $INSTANCIA,
            ]);

            if (!$coleccion_existente) {
                $tipo_error = "NOT_FOUND";
                $codigo_error = "NF-000000001";
                $mensaje_error = "Colección no encontrada.";
                return false;
            }

            $database->update("TBL_WEBSITE_PROYECTOS_COLECCIONES", [
                "ACTIVO" => $activo,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id_coleccion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ARCHIVAR COLECCIÓN";
                return false;
            }

            return true;
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Colección actualizada correctamente!",
                "message" => "La colección ha sido actualizada exitosamente.",
                "data" => ["ID_COLECCION" => $data['ID_COLECCION']]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/eliminar_coleccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar la colección",
                    "message" => "No se pudo actualizar la colección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error_log . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar la colección",
                    "message" => "No se pudo actualizar la colección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_cambiar_estatus_coleccion");

    /*
    * endpoint: POST /crear_coleccion
    * parameters: objeto JSON con los siguientes campos:
    *   - IMAGEN: Nombre del archivo de imagen de la colección (opcional) [string]
    *   - NOMBRE_IMAGEN: Nombre descriptivo de la imagen (opcional) [string]
    *   - ORDEN: Orden de la colección (opcional, por defecto 0) [number]
    *   - ACTIVO: Estado de la colección (opcional, por defecto 1) [boolean]
    *   - IDIOMAS: Array de códigos de idioma disponibles para la colección (requerido) [string[]]
    *   - TRADUCCIONES: Objeto con las traducciones de la colección por idioma (requerido) [object]
    *      {ejemplo: {
    *        "es": {
    *          "NOMBRE": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        },
    *        "en": {
    *          "NOMBRE": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        }
    *      }}
    * output: objeto JSON con la información de la colección creada
    */
    $router->map('POST', "$entidad/crear_coleccion/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $coleccion = json_decode($json, true);

        if (!$coleccion) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta_principal = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$coleccion_id, $INSTANCIA, $USUARIO, $coleccion) {
            try {
                $imagen = $coleccion['IMAGEN'] ?? null;
                $nombre_imagen = $coleccion['NOMBRE_IMAGEN'] ?? null;
                $orden = $coleccion['ORDEN'] ?? 0;
                $activo = $coleccion['ACTIVO'] ?? 1;

                if (!isset($coleccion['IDIOMAS']) || !is_array($coleccion['IDIOMAS']) || empty($coleccion['IDIOMAS']) || !isset($coleccion['TRADUCCIONES'])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000020";
                    $mensaje_error = "Campos requeridos faltantes: IDIOMAS y TRADUCCIONES son requeridos";
                    return false;
                }

                // Insertar la colección principal
                $database->insert('TBL_WEBSITE_PROYECTOS_COLECCIONES', [
                    'ID_INSTANCIA'      => $INSTANCIA,
                    'IMAGEN'            => $imagen,
                    'NOMBRE_IMAGEN'     => $nombre_imagen,
                    'ORDEN'             => $orden,
                    'ACTIVO'            => $activo,
                    'FECHA_CREACION'    => date('Y-m-d H:i:s'),
                    'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                    'USUARIO_CREACION'        => $USUARIO,
                    'USUARIO_ACTUALIZACION'   => $USUARIO
                ]);

                $coleccion_id = $database->id();

                if (!$coleccion_id) {
                    $error_info = $database->error();
                    $codigo_error = "BD-000000021 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERTAR COLECCIÓN";
                    return false;
                }

                // Insertar las traducciones para cada idioma
                foreach ($coleccion['IDIOMAS'] as $idioma_code) {
                    if (isset($coleccion['TRADUCCIONES'][$idioma_code])) {
                        $traduccion = $coleccion['TRADUCCIONES'][$idioma_code];

                        // Verificar que el permalink no exista
                        if (isset($traduccion['PERMALINK'])) {
                            $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', 'ID', [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'PERMALINK' => $traduccion['PERMALINK']
                            ]);

                            if ($permalink_existente) {
                                $contador = 1;
                                $permalink_base = $traduccion['PERMALINK'];
                                do {
                                    $nuevo_permalink = $permalink_base . '-' . $contador;
                                    $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', 'ID', [
                                        'ID_INSTANCIA' => $INSTANCIA,
                                        'PERMALINK' => $nuevo_permalink
                                    ]);
                                    $contador++;
                                } while ($permalink_existente);

                                $traduccion['PERMALINK'] = $nuevo_permalink;
                            }
                        }

                        // Validar campos requeridos de traducción
                        if (empty($traduccion['NOMBRE']) || empty($traduccion['DESCRIPCION']) || empty($traduccion['PERMALINK'])) {
                            $tipo_error = "VALIDATION_ERROR";
                            $codigo_error = "VAL-000000021";
                            $mensaje_error = "Campos de traducción requeridos faltantes para el idioma '{$idioma_code}': NOMBRE, DESCRIPCION y PERMALINK son requeridos.";
                            return false;
                        }

                        $database->insert('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', [
                            'ID_COLECCION' => $coleccion_id,
                            'ID_IDIOMA' => $idioma_code,
                            'NOMBRE' => $traduccion['NOMBRE'],
                            'DESCRIPCION' => $traduccion['DESCRIPCION'] ?? null,
                            'PERMALINK' => $traduccion['PERMALINK'] ?? null
                        ]);

                        $db_error_info = $database->error();
                        if ($db_error_info[2]) {
                            $codigo_error = "BD-000000022 | " . $db_error_info[1];
                            $mensaje_error = $db_error_info[2];
                            $tipo_error = "INSERTAR TRADUCCION COLECCIÓN";
                            return false;
                        }
                    } else {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000022";
                        $mensaje_error = "Traducción faltante para el idioma '{$idioma_code}'.";
                        return false;
                    }
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000008";
                $mensaje_error = "Error al crear la colección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta_principal === true) {
            $response = [
                "response" => "success",
                "title" => "¡Colección creada correctamente!",
                "message" => "La colección ha sido creada exitosamente.",
                "data" => ["ID_COLECCION" => $coleccion_id]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/crear_coleccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo crear la colección",
                    "message" => $mensaje_error,
                    "data" => ["ID_ERROR" => $id_error_log]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al registrar el error",
                    "message" => "No se pudo registrar el error en el log. Por favor, contacte a su administrador o soporte.",
                    "data" => ["CODIGO_ERROR" => $codigo_error, "MENSAJE_ERROR" => $mensaje_error]
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_crear_coleccion");

    /*
    * endpoint: PUT /actualizar_coleccion
    * parameters: objeto JSON con los siguientes campos:
    *   - ID_COLECCION: ID de la colección a actualizar (requerido) [number]
    *   - IMAGEN: Nombre del archivo de imagen de la colección (opcional) [string]
    *   - NOMBRE_IMAGEN: Nombre descriptivo de la imagen (opcional) [string]
    *   - ORDEN: Orden de la colección (opcional) [number]
    *   - ACTIVO: Estado de la colección (opcional) [boolean]
    *   - IDIOMAS: Array de códigos de idioma disponibles para la colección (opcional) [string[]]
    *   - TRADUCCIONES: Objeto con las traducciones de la colección por idioma (opcional) [object]
    *      {ejemplo: {
    *        "es": {
    *          "NOMBRE": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        },
    *        "en": {
    *          "NOMBRE": "[string]",
    *          "DESCRIPCION": "[string]",
    *          "PERMALINK": "[string]"
    *        }
    *      }}
    * output: objeto JSON con el resultado de la actualización
    */
    $router->map('PUT', "$entidad/actualizar_coleccion/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $coleccion = json_decode($json, true);

        if (!$coleccion) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta_principal = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$coleccion_id, $INSTANCIA, $USUARIO, $coleccion) {
            try {
                if (!isset($coleccion['ID_COLECCION'])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000023";
                    $mensaje_error = "ID_COLECCION es requerido.";
                    return false;
                }

                $coleccion_id = $coleccion['ID_COLECCION'];

                // Verificar si la colección existe
                $coleccion_existente = $database->get("TBL_WEBSITE_PROYECTOS_COLECCIONES", "*", [
                    "ID" => $coleccion_id,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                if (!$coleccion_existente) {
                    $tipo_error = "NOT_FOUND";
                    $codigo_error = "NF-000000002";
                    $mensaje_error = "Colección no encontrada.";
                    return false;
                }

                // Preparar datos para actualizar la colección principal
                $datos_coleccion = [
                    'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                    'USUARIO_ACTUALIZACION' => $USUARIO
                ];

                if (isset($coleccion['IMAGEN'])) {
                    $datos_coleccion['IMAGEN'] = $coleccion['IMAGEN'];
                }
                if (isset($coleccion['NOMBRE_IMAGEN'])) {
                    $datos_coleccion['NOMBRE_IMAGEN'] = $coleccion['NOMBRE_IMAGEN'];
                }
                if (isset($coleccion['ORDEN'])) {
                    $datos_coleccion['ORDEN'] = $coleccion['ORDEN'];
                }
                if (isset($coleccion['ACTIVO'])) {
                    $datos_coleccion['ACTIVO'] = $coleccion['ACTIVO'];
                }

                // Actualizar la colección principal
                $database->update("TBL_WEBSITE_PROYECTOS_COLECCIONES", $datos_coleccion, [
                    "ID" => $coleccion_id,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000024 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZAR COLECCIÓN";
                    return false;
                }

                // Actualizar traducciones si se proporcionan
                if (isset($coleccion['TRADUCCIONES']) && is_array($coleccion['TRADUCCIONES'])) {
                    foreach ($coleccion['TRADUCCIONES'] as $idioma_code => $traduccion) {
                        if (is_array($traduccion)) {
                            // Verificar que el permalink no exista en otra colección
                            if (isset($traduccion['PERMALINK'])) {
                                $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', 'ID_COLECCION', [
                                    'PERMALINK' => $traduccion['PERMALINK'],
                                    'ID_COLECCION[!]' => $coleccion_id
                                ]);

                                if ($permalink_existente) {
                                    $contador = 1;
                                    $permalink_base = $traduccion['PERMALINK'];
                                    do {
                                        $nuevo_permalink = $permalink_base . '-' . $contador;
                                        $permalink_existente = $database->get('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', 'ID_COLECCION', [
                                            'PERMALINK' => $nuevo_permalink,
                                            'ID_COLECCION[!]' => $coleccion_id
                                        ]);
                                        $contador++;
                                    } while ($permalink_existente);

                                    $traduccion['PERMALINK'] = $nuevo_permalink;
                                }
                            }

                            // Verificar si la traducción ya existe
                            $traduccion_existente = $database->has('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', [
                                'ID_COLECCION' => $coleccion_id,
                                'ID_IDIOMA' => $idioma_code
                            ]);

                            $datos_traduccion = [];
                            if (isset($traduccion['NOMBRE'])) {
                                $datos_traduccion['NOMBRE'] = $traduccion['NOMBRE'];
                            }
                            if (isset($traduccion['DESCRIPCION'])) {
                                $datos_traduccion['DESCRIPCION'] = $traduccion['DESCRIPCION'];
                            }
                            if (isset($traduccion['PERMALINK'])) {
                                $datos_traduccion['PERMALINK'] = $traduccion['PERMALINK'];
                            }

                            if (!empty($datos_traduccion)) {
                                if ($traduccion_existente) {
                                    // Actualizar traducción existente
                                    $database->update('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', $datos_traduccion, [
                                        'ID_COLECCION' => $coleccion_id,
                                        'ID_IDIOMA' => $idioma_code
                                    ]);
                                } else {
                                    // Insertar nueva traducción
                                    $datos_traduccion['ID_COLECCION'] = $coleccion_id;
                                    $datos_traduccion['ID_IDIOMA'] = $idioma_code;
                                    $database->insert('TBL_WEBSITE_PROYECTOS_COLECCIONES_TRAD', $datos_traduccion);
                                }

                                $db_error_info = $database->error();
                                if ($db_error_info[2]) {
                                    $codigo_error = "BD-000000025 | " . $db_error_info[1];
                                    $mensaje_error = $db_error_info[2];
                                    $tipo_error = "ACTUALIZAR TRADUCCION COLECCIÓN";
                                    return false;
                                }
                            }
                        }
                    }
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000009";
                $mensaje_error = "Error al actualizar la colección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta_principal === true) {
            $response = [
                "response" => "success",
                "title" => "¡Colección actualizada correctamente!",
                "message" => "La colección ha sido actualizada exitosamente.",
                "data" => ["ID_COLECCION" => $coleccion_id]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_coleccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar la colección",
                    "message" => $mensaje_error,
                    "data" => ["ID_ERROR" => $id_error_log]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al registrar el error",
                    "message" => "No se pudo registrar el error en el log. Por favor, contacte a su administrador o soporte.",
                    "data" => ["CODIGO_ERROR" => $codigo_error, "MENSAJE_ERROR" => $mensaje_error]
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_actualizar_coleccion");

    // ======== Secciones de Proyectos =========

    /*
    * endpoint: GET /get_all_secciones_proyectos
    * output: objeto JSON con todas las secciones de proyectos agrupadas por proyecto
    */
    $router->map('GET', "$entidad/get_all_secciones_proyectos/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$secciones_data) {

            // Obtener todas las secciones con sus relaciones
            $secciones_raw = $database->select("TBL_WEBSITE_PROYECTOS_SECCIONES(ps)", [
                "[>]TBL_WEBSITE_PROYECTOS(p)" => ["ps.ID_PROYECTO" => "ID"],
                "[>]TBL_WEBSITE_PROYECTOS_TRAD(pt)" => ["p.ID" => "ID_PROYECTO"],
                "[>]TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD(st)" => ["ps.ID" => "ID_SECCION"]
            ], [
                // Datos de la sección
                "ps.ID(seccion_id)",
                "ps.ID_PROYECTO",
                "ps.TIPO",
                "ps.ORDEN",
                "ps.ACTIVO",
                "ps.FECHA_CREACION",
                "ps.FECHA_ACTUALIZACION",

                // Datos del proyecto
                "p.ID(proyecto_id)",
                "p.IMAGEN(proyecto_imagen)",
                "p.NOMBRE_IMAGEN(proyecto_nombre_imagen)",
                "p.ETIQUETAS",
                "p.STATUS",
                "p.ARCHIVADO",
                "pt.TITULO(proyecto_titulo)",
                "pt.RESUMEN(proyecto_resumen)",
                "pt.DESCRIPCION(proyecto_descripcion)",
                "pt.AUTOR",
                "pt.PERMALINK(proyecto_permalink)",

                "st.value(seccion_contenido)",
                "st.TITULO(seccion_titulo)"
            ], [
                "AND" => [
                    "ps.ID_INSTANCIA" => $INSTANCIA,
                    "ps.ACTIVO" => 1,
                    "p.ACTIVO" => 1,
                ]
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $secciones_data = [];

            foreach ($secciones_raw as $row) {
                $proyecto_id = $row['proyecto_id'];

                if (!isset($secciones_data[$proyecto_id])) {
                    $secciones_data[$proyecto_id] = [
                        'proyecto_info' => [
                            'id' => $row['proyecto_id'],
                            'titulo' => $row['proyecto_titulo'],
                            'resumen' => $row['proyecto_resumen'],
                            'descripcion' => $row['proyecto_descripcion'],
                            'autor' => $row['AUTOR'],
                            'permalink' => $row['proyecto_permalink'],
                            'imagen' => $row['proyecto_imagen'],
                            'nombre_imagen' => $row['proyecto_nombre_imagen'],
                            'etiquetas' => $row['ETIQUETAS'],
                            'status' => $row['STATUS'],
                            'archivado' => $row['ARCHIVADO']
                        ],
                        'secciones' => []
                    ];
                }

                $secciones_data[$proyecto_id]['secciones'][] = [
                    'id' => $row['seccion_id'],
                    'tipo' => $row['TIPO'],
                    'orden' => $row['ORDEN'],
                    'activo' => $row['ACTIVO'],
                    'contenido' => $row['seccion_contenido'],
                    'titulo' => $row['seccion_titulo'],
                    'fecha_creacion' => $row['FECHA_CREACION'],
                    'fecha_actualizacion' => $row['FECHA_ACTUALIZACION']
                ];
            }

            foreach ($secciones_data as &$proyecto) {
                usort($proyecto['secciones'], function ($a, $b) {
                    return $a['orden'] <=> $b['orden'];
                });
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Datos obtenidos correctamente!",
                "message" => "Se han obtenido los datos correctamente",
                "data" => $secciones_data
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_all_secciones_proyectos/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => $respuesta_log_errores
                    ? "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        print_r(json_encode($response));
    }, $entidad . "_get_all_secciones_proyectos");

    /*
    * endpoint: POST /crear_seccion_vacia
    * parameters:
    * ID_PROYECTO [number] - ID del proyecto al que se le agregará la sección
    * TIPO [string] - Tipo de sección (ejemplo: "texto", "imagen", "video")
    * ORDEN [number] - Orden de la sección (opcional, por defecto 0)
    * ACTIVO [boolean] - Estado de la sección (opcional, por defecto true)
    * output: objeto JSON con el resultado de la operación
    */

    $router->map('POST', "$entidad/crear_seccion_vacia/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para crear la sección"
            ]);
            return;
        }

        $id_proyecto = $data['ID_PROYECTO'] ?? null;
        $tipo = $data['TIPO'] ?? null;
        $orden = $data['ORDEN'] ?? 0;
        $activo = $data['ACTIVO'] ?? 1;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_proyecto, $tipo, $orden, $activo, &$seccion_id) {
            try {
                if (empty($id_proyecto) || empty($tipo)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000005";
                    $mensaje_error = "ID_PROYECTO y TIPO son requeridos.";
                    return false;
                }

                $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ID_PROYECTO' => $id_proyecto,
                    'TIPO' => $tipo,
                    'ORDEN' => $orden,
                    'ACTIVO' => $activo,
                ]);

                $seccion_id = $database->id();

                if (!$seccion_id) {
                    $error_info = $database->error();
                    $codigo_error = "BD-000000012 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERTAR SECCION";
                    return false;
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000007";
                $mensaje_error = $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Sección creada correctamente!",
                "message" => "La sección ha sido creada exitosamente.",
                "data" => ["ID_SECCION" => $seccion_id, "ID_PROYECTO" => $id_proyecto]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/crear_seccion_vacia/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo crear la sección",
                    "message" => "No se pudo crear la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al registrar el error",
                    "message" => "No se pudo registrar el error en el log. Por favor, contacte a su administrador o soporte.",
                    "data" => ["CODIGO_ERROR" => $codigo_error, "MENSAJE_ERROR" => $mensaje_error]
                ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_crear_seccion_vacia");

    /*
    * endpoint: POST /agregar_seccion_proyecto
    * parameters:
    *  ID_PROYECTO [number]
    *  SECCIONES [array] - Array de objetos con los siguientes campos:
    *      - TIPO: Tipo de sección (ejemplo: "texto", "imagen", "video") [string]
    *      - CONTENIDO: Contenido de la sección [string]
    *      - ORDEN: Orden de la sección [number]
    *      - ACTIVO: Estado de la sección (true/false) [boolean]
    * output: objeto JSON con el resultado de la operación
    */
    $router->map('POST', "$entidad/agregar_seccion_proyecto/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para agregar la sección"
            ]);
            return;
        }

        $id_proyecto = $data['ID_PROYECTO'] ?? null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data, $id_proyecto) {
            try {

                $secciones = $data['SECCIONES'] ?? [];

                if (empty($id_proyecto) || !is_array($secciones) || empty($secciones)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000005";
                    $mensaje_error = "ID_PROYECTO y SECCIONES son requeridos.";
                    return false;
                }

                foreach ($secciones as $index => $seccion) {
                    $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                        'ID_INSTANCIA' => $INSTANCIA,
                        'ID_PROYECTO' => $id_proyecto,
                        'TIPO' => $seccion['TIPO'],
                        'ORDEN' => $seccion['ORDEN'] ?? 0,
                        'ACTIVO' => $seccion['ACTIVO'] ?? 1,
                    ]);

                    $seccion_id = $database->id();

                    if (!$seccion_id) {
                        $error_info = $database->error();
                        $codigo_error = "BD-000000006 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "INSERTAR SECCION";
                        return false;
                    }

                    $traducciones = $seccion['TRADUCCIONES'] ?? [];

                    if (!is_array($traducciones) || (is_array($traducciones) && !isset($traducciones[0]))) {
                        $traducciones_array = [];
                        foreach ($traducciones as $idioma => $contenido) {

                            if ($idioma !== 'null' && !empty($contenido['contenido'])) {
                                $traducciones_array[] = [
                                    'ID_IDIOMA' => $idioma,
                                    'CONTENIDO' => $contenido['contenido'] ?? ''
                                ];
                            }
                        }
                        $traducciones = $traducciones_array;
                    }

                    foreach ($traducciones as $trad_index => $traduccion) {
                        $insert_data = [
                            'ID_SECCION' => $seccion_id,
                            'ID_IDIOMA' => $traduccion['ID_IDIOMA'],
                            'VALUE' => $traduccion['CONTENIDO'] ?? '',
                        ];

                        $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', $insert_data);

                        $traduccion_id = $database->id();

                        if (!$traduccion_id) {
                            $error_info = $database->error();
                            $codigo_error = "BD-000000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "INSERTAR TRADUCCION";
                            return false;
                        }
                    }
                }
                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000002";
                $mensaje_error = "Error al agregar secciones: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Secciones agregadas correctamente!",
                "message" => "Las secciones han sido agregadas exitosamente.",
                "data" => ["ID_PROYECTO" => $id_proyecto],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/agregar_seccion_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo agregar la sección",
                "message" => $respuesta_log_errores
                    ? "No se pudo agregar la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo agregar la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            ];
        }

        print_r(json_encode($response));
    }, $entidad . "_agregar_seccion_proyecto");

    /*
    * endpoint: GET /agregar_seccion_individual
    * parameters:
    * ID_PROYECTO [number] - ID del proyecto al que se le agregará la sección
    * ID_SECCION [number] - ID de la sección a agregar
    * TIPO [string] - Tipo de sección (ejemplo: "texto", "imagen", "video")
    * CONTENIDO [string] - Contenido de la sección
    * ORDEN [number] - Orden de la sección
    * ACTIVO [boolean] - Estado de la sección (true/false)
    * TRADUCCIONES [array] - Array de traducciones con los siguientes campos:
    *      - ID_IDIOMA [string/number] - ID del idioma
    *      - CONTENIDO [string] - Contenido de la traducción
    * output: objeto JSON con el resultado de la operación
    * */
    $router->map('GET', "$entidad/agregar_seccion_individual/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para agregar la sección"
            ]);
            return;
        }

        $id_proyecto = $data['ID_PROYECTO'] ?? null;
        $id_seccion = $data['ID_SECCION'] ?? null;

        if (empty($id_proyecto) || empty($id_seccion)) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "ID_PROYECTO e ID_SECCION son requeridos."
            ]);
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data, $id_proyecto, $id_seccion) {
            try {

                // Verificar si el proyecto existe
                $proyecto_existe = $database->has('TBL_WEBSITE_PROYECTOS', [
                    'ID' => $id_proyecto,
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ARCHIVADO' => 0
                ]);

                if (!$proyecto_existe) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000006";
                    $mensaje_error = "El proyecto especificado no existe o ya está archivado.";
                    return false;
                }

                // Verificar si la sección ya existe
                if ($database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000007";
                    $mensaje_error = "La sección ya existe.";
                    return false;
                }
                // Insertar la nueva sección
                $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ID_PROYECTO' => $id_proyecto,
                    'TIPO' => $data['TIPO'],
                    'ORDEN' => $data['ORDEN'] ?? 0,
                    'ACTIVO' => $data['ACTIVO'] ?? 1,
                ]);
                $seccion_id = $database->id();
                if (!$seccion_id) {
                    $error_info = $database->error();
                    $codigo_error = "BD-000000008 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERTAR SECCION";
                    return false;
                }
                // Insertar las traducciones
                $traducciones = $data['TRADUCCIONES'] ?? [];
                foreach ($traducciones as $traduccion) {
                    $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES_TRADUCCIONES', [
                        'ID_SECCION' => $seccion_id,
                        'ID_IDIOMA' => $traduccion['ID_IDIOMA'],
                        'CONTENIDO' => $traduccion['CONTENIDO']
                    ]);
                }
                // Verificar si se insertaron traducciones
                $traducciones_insertadas = $database->rowCount();
                if ($traducciones_insertadas === 0) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000008";
                    $mensaje_error = "No se han insertado traducciones.";
                    return false;
                }
                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000003";
                $mensaje_error = "Error al agregar sección individual: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Sección agregada correctamente!",
                "message" => "La sección ha sido agregada exitosamente.",
                "data" => ["ID_PROYECTO" => $id_proyecto, "ID_SECCION" => $id_seccion],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/agregar_seccion_individual/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo agregar la sección",
                "message" => $respuesta_log_errores
                    ? "No se pudo agregar la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo agregar la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            ];
        }
        print_r(json_encode($response));
    }, $entidad . "_agregar_seccion_individual");

    /*
    * endpoint: PUT /actualizar_contenido_seccion
    * parameters:
    * ID_SECCION [number] - ID de la sección a actualizar
    * TRADUCCIONES [array] - Array de traducciones con los siguientes campos:
    *    - ID_IDIOMA: ID del idioma [string/number]
    *   - CONTENIDO: Contenido de la traducción [string]
    * output: objeto JSON con el resultado de la operación
    */
    $router->map('PUT', "$entidad/actualizar_contenido_seccion/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Log para depuración
        error_log("actualizar_contenido_seccion - Datos recibidos: " . json_encode($data));

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para actualizar el contenido de la sección"
            ]);
            return;
        }

        $id_seccion = $data['ID_SECCION'] ?? null;

        if (empty($id_seccion)) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "ID_SECCION es requerido."
            ]);
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data, $id_seccion) {
            try {
                if (!$database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000008";
                    $mensaje_error = "La sección especificada no existe.";
                    return false;
                }

                if (isset($data['TRADUCCIONES']) && is_array($data['TRADUCCIONES'])) {
                    foreach ($data['TRADUCCIONES'] as $traduccion) {
                        // Log para depuración
                        error_log("actualizar_contenido_seccion - Procesando traducción: " . json_encode($traduccion));
                        
                        if (isset($traduccion['ID_IDIOMA']) && (isset($traduccion['CONTENIDO']) || isset($traduccion['CONTENIDO_MOBILE']) || isset($traduccion['TITULO']) || isset($traduccion['PREVIEW']) || isset($traduccion['ENLACE']))) {
                            $existe = $database->has('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', [
                                'ID_SECCION' => $id_seccion,
                                'ID_IDIOMA' => $traduccion['ID_IDIOMA']
                            ]);

                            // Preparar los datos a actualizar/insertar
                            $datos_traduccion = [
                                'VALUE' => $traduccion['CONTENIDO'] ?? ''
                            ];
                            
                            if (isset($traduccion['CONTENIDO_MOBILE'])) {
                                $datos_traduccion['VALUE_MOBILE'] = $traduccion['CONTENIDO_MOBILE'];
                            }
                            
                            // Si viene el título, agregarlo
                            if (isset($traduccion['TITULO'])) {
                                $datos_traduccion['TITULO'] = $traduccion['TITULO'];
                            }
                            
                            // Si viene el preview, agregarlo
                            if (isset($traduccion['PREVIEW'])) {
                                $datos_traduccion['PREVIEW'] = $traduccion['PREVIEW'];
                            }
                            
                            // Si viene el video_mobile, agregarlo
                            if (isset($traduccion['VIDEO_MOBILE'])) {
                                $datos_traduccion['VIDEO_MOBILE'] = $traduccion['VIDEO_MOBILE'];
                            }
                            
                            // Si viene el enlace, validarlo y agregarlo (con trim para limpiar espacios)
                            if (isset($traduccion['ENLACE'])) {
                                $enlace = trim($traduccion['ENLACE']);
                                
                                // Si el enlace no está vacío, validar que sea HTTPS
                                if (!empty($enlace)) {
                                    if (strpos(strtolower($enlace), 'https://') !== 0) {
                                        $tipo_error = "VALIDATION_ERROR";
                                        $codigo_error = "VAL-000000011";
                                        $mensaje_error = "El enlace debe comenzar con https://";
                                        return false;
                                    }
                                    
                                    // Validar que sea una URL válida
                                    if (!filter_var($enlace, FILTER_VALIDATE_URL)) {
                                        $tipo_error = "VALIDATION_ERROR";
                                        $codigo_error = "VAL-000000012";
                                        $mensaje_error = "El enlace no es una URL válida";
                                        return false;
                                    }
                                }
                                
                                $datos_traduccion['ENLACE'] = $enlace;
                            }

                            if ($existe) {
                                // Log para depuración
                                error_log("actualizar_contenido_seccion - Actualizando traducción: " . json_encode($datos_traduccion));
                                
                                $resultado_update = $database->update('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', 
                                    $datos_traduccion, 
                                    [
                                        'ID_SECCION' => $id_seccion,
                                        'ID_IDIOMA' => $traduccion['ID_IDIOMA']
                                    ]
                                );

                                if ($resultado_update === false) {
                                    $error_info = $database->error();
                                    $codigo_error = "BD-000000009 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "ACTUALIZAR TRADUCCION";
                                    return false;
                                }
                            } else {
                                $datos_insert = [
                                    'ID_SECCION' => $id_seccion,
                                    'ID_IDIOMA' => $traduccion['ID_IDIOMA'],
                                    'VALUE' => $traduccion['CONTENIDO'] ?? ''
                                ];
                                
                                if (isset($traduccion['CONTENIDO_MOBILE'])) {
                                    $datos_insert['VALUE_MOBILE'] = $traduccion['CONTENIDO_MOBILE'];
                                }
                                
                                // Si viene el título, agregarlo
                                if (isset($traduccion['TITULO'])) {
                                    $datos_insert['TITULO'] = $traduccion['TITULO'];
                                }
                                
                                // Si viene el preview, agregarlo
                                if (isset($traduccion['PREVIEW'])) {
                                    $datos_insert['PREVIEW'] = $traduccion['PREVIEW'];
                                }
                                
                                // Si viene el video_mobile, agregarlo
                                if (isset($traduccion['VIDEO_MOBILE'])) {
                                    $datos_insert['VIDEO_MOBILE'] = $traduccion['VIDEO_MOBILE'];
                                }
                                
                                // Si viene el enlace, validarlo y agregarlo (con trim para limpiar espacios)
                                if (isset($traduccion['ENLACE'])) {
                                    $enlace = trim($traduccion['ENLACE']);
                                    
                                    // Si el enlace no está vacío, validar que sea HTTPS
                                    if (!empty($enlace)) {
                                        if (strpos(strtolower($enlace), 'https://') !== 0) {
                                            $tipo_error = "VALIDATION_ERROR";
                                            $codigo_error = "VAL-000000011";
                                            $mensaje_error = "El enlace debe comenzar con https://";
                                            return false;
                                        }
                                        
                                        // Validar que sea una URL válida
                                        if (!filter_var($enlace, FILTER_VALIDATE_URL)) {
                                            $tipo_error = "VALIDATION_ERROR";
                                            $codigo_error = "VAL-000000012";
                                            $mensaje_error = "El enlace no es una URL válida";
                                            return false;
                                        }
                                    }
                                    
                                    $datos_insert['ENLACE'] = $enlace;
                                }
                                
                                // Log para depuración
                                error_log("actualizar_contenido_seccion - Insertando traducción: " . json_encode($datos_insert));
                                
                                $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', $datos_insert);

                                $traduccion_id = $database->id();
                                if (!$traduccion_id) {
                                    $error_info = $database->error();
                                    $codigo_error = "BD-000000009 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "INSERTAR/ACTUALIZAR TRADUCCION";
                                    return false;
                                }
                            }
                        } else {
                            $tipo_error = "VALIDATION_ERROR";
                            $codigo_error = "VAL-000000009";
                            $mensaje_error = "ID_IDIOMA y CONTENIDO son requeridos en las traducciones.";
                            return false;
                        }
                    }
                } else {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000010";
                    $mensaje_error = "TRADUCCIONES debe ser un array.";
                    return false;
                }
                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000004";
                $mensaje_error = "Error al actualizar contenido de sección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Contenido actualizado correctamente!",
                "message" => "El contenido de la sección ha sido actualizado exitosamente.",
                "data" => ["ID_SECCION" => $id_seccion],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_contenido_seccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar el contenido",
                "message" => $respuesta_log_errores
                    ? "No se pudo actualizar el contenido <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo actualizar el contenido. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            ];
        }
        print_r(json_encode($response));
    }, $entidad . "_actualizar_contenido_seccion");

    /*
    * endpoint: PUT /actualizar_seccion_proyecto
    * parameters:
    *  ID [number] - ID de la sección a actualizar
    *  TIPO: Tipo de sección (ejemplo: "texto", "imagen", "video") [string]
    *  ORDEN: Orden de la sección [number]
    *  ACTIVO: Estado de la sección (true/false) [boolean]
    *  TRADUCCIONES [array] - Array de traducciones con los siguientes campos:
    *      - ID_IDIOMA: ID del idioma [string/number]
    *      - CONTENIDO: Contenido de la traducción [string]
    * output: objeto JSON con el resultado de la operación
    */
    $router->map('PUT', "$entidad/actualizar_seccion_proyecto/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para actualizar la sección"
            ]);
            return;
        }

        $id_seccion = $data['ID'] ?? null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data, $id_seccion) {
            try {

                if (empty($id_seccion)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000008";
                    $mensaje_error = "ID de sección es requerido.";
                    return false;
                }

                $seccion_existe = $database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ]);

                if (!$seccion_existe) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000009";
                    $mensaje_error = "La sección especificada no existe.";
                    return false;
                }

                $datos_actualizacion = [
                    'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s')
                ];

                if (isset($data['TIPO'])) {
                    $datos_actualizacion['TIPO'] = $data['TIPO'];
                }
                if (isset($data['ORDEN'])) {
                    $datos_actualizacion['ORDEN'] = $data['ORDEN'];
                }
                if (isset($data['ACTIVO'])) {
                    $datos_actualizacion['ACTIVO'] = $data['ACTIVO'];
                }

                $update_result = $database->update('TBL_WEBSITE_PROYECTOS_SECCIONES', $datos_actualizacion, [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ]);

                if ($update_result->rowCount() === 0) {
                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000010 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZAR SECCION";
                        return false;
                    }
                }

                $traducciones = $data['TRADUCCIONES'] ?? [];

                // Log para depuración
                error_log("Traducciones recibidas: " . json_encode($traducciones));

                if (!empty($traducciones) && is_array($traducciones)) {
                    if (!isset($traducciones[0])) {
                        $traducciones_array = [];
                        foreach ($traducciones as $idioma => $contenido) {
                            if ($idioma !== 'null' && is_array($contenido)) {
                                $traducciones_array[] = [
                                    'ID_IDIOMA' => $idioma,
                                    'CONTENIDO' => $contenido['contenido'] ?? '',
                                    'CONTENIDO_MOBILE' => $contenido['contenido_mobile'] ?? '',
                                    'TITULO' => $contenido['titulo'] ?? '',
                                    'PREVIEW' => $contenido['preview'] ?? '',
                                    'VIDEO_MOBILE' => $contenido['video_mobile'] ?? '',
                                    'ENLACE' => $contenido['enlace'] ?? ''
                                ];
                            }
                        }
                        $traducciones = $traducciones_array;
                    }

                    $database->delete('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', [
                        'ID_SECCION' => $id_seccion
                    ]);

                    foreach ($traducciones as $traduccion) {
                        $insert_data = [
                            'ID_SECCION' => $id_seccion,
                            'ID_IDIOMA' => $traduccion['ID_IDIOMA'],
                            'VALUE' => $traduccion['CONTENIDO'] ?? '',
                            'VALUE_MOBILE' => $traduccion['CONTENIDO_MOBILE'] ?? '',
                            'TITULO' => $traduccion['TITULO'] ?? '',
                            'PREVIEW' => $traduccion['PREVIEW'] ?? '',
                            'VIDEO_MOBILE' => $traduccion['VIDEO_MOBILE'] ?? '',
                            'ENLACE' => $traduccion['ENLACE'] ?? ''
                        ];

                        // Log para depuración
                        error_log("Insertando traducción: " . json_encode($insert_data));

                        $database->insert('TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD', $insert_data);

                        $traduccion_id = $database->id();

                        if (!$traduccion_id) {
                            $error_info = $database->error();
                            $codigo_error = "BD-000000011 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "INSERTAR TRADUCCION";
                            return false;
                        }
                    }
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000003";
                $mensaje_error = "Error al actualizar sección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Sección actualizada correctamente!",
                "message" => "La sección ha sido actualizada exitosamente.",
                "data" => ["ID_SECCION" => $id_seccion],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_seccion_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar la sección",
                "message" => $respuesta_log_errores
                    ? "No se pudo actualizar la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo actualizar la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            ];
        }

        print_r(json_encode($response));
    }, $entidad . "_actualizar_seccion_proyecto");

    /**
     * Eliminar una sección de un proyecto.
     * @param {Object} seccion - Objeto que contiene el ID de la sección a eliminar.
     * @returns {void}
     */
    $router->map('PUT', "$entidad/eliminar_seccion/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $response = [
                "response" => "error",
                "title" => "Error al procesar la solicitud",
                "message" => "No se ha recibido un objeto JSON válido."
            ];
            print_r(json_encode($response));
            return;
        }

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data) {
            if (!$data || !isset($data['ID_SECCION'])) {
                $tipo_error = "VALIDATION_ERROR";
                $codigo_error = "VAL-000000004";
                $mensaje_error = "ID_SECCION es requerido.";
                return false;
            }

            $id_seccion = $data['ID_SECCION'];

            $seccion_existente = $database->get("TBL_WEBSITE_PROYECTOS_SECCIONES", "ID", [
                "ID" => $id_seccion,
                "ID_INSTANCIA" => $INSTANCIA,
                "ACTIVO" => 1
            ]);

            if (!$seccion_existente) {
                $tipo_error = "NOT_FOUND";
                $codigo_error = "NF-000000001";
                $mensaje_error = "Sección no encontrada o ya está archivada.";
                return false;
            }

            $database->update("TBL_WEBSITE_PROYECTOS_SECCIONES", [
                "ACTIVO" => 0,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id_seccion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ARCHIVAR SECCIÓN";
                return false;
            }

            return true;
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "Sección eliminada correctamente!",
                "message" => "La sección ha sido archivada exitosamente.",
                "data" => ["ID_SECCION" => $data['ID_SECCION']]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/eliminar_seccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo eliminar la sección",
                    "message" => "No se pudo eliminar la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error_log . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo eliminar la sección",
                    "message" => "No se pudo eliminar la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_eliminar_seccion");

    /**
     * Actualiza el estado activo de una sección.
     * @param {Object} seccion
     * @param {Event} event
     * @returns {void}
     */
    $router->map('PUT', "$entidad/actualizar_estado_seccion/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error_log = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || !isset($data['ID']) || !isset($data['ACTIVO'])) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para actualizar el estado de la sección"
            ]);
            return;
        }

        $id_seccion = $data['ID'];
        $activo = (bool)$data['ACTIVO'];

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_seccion, $activo) {
            try {
                // Verificar si la sección existe
                if (!$database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000010";
                    $mensaje_error = "La sección especificada no existe.";
                    return false;
                }

                // Actualizar el estado activo de la sección
                $database->update('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ACTIVO' => (int)$activo,
                    'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
                    'USUARIO_ACTUALIZACION' => $USUARIO
                ], [
                    'ID' => $id_seccion,
                    'ID_INSTANCIA' => $INSTANCIA
                ]);

                // Verificar si hubo un error en la actualización
                if ($database->error()[2]) {
                    throw new Exception("Error al actualizar el estado de la sección: " . implode(", ", $database->error()));
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000004";
                $mensaje_error = "Error al actualizar el estado de la sección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Estado de la sección actualizado correctamente!",
                "message" => "El estado de la sección ha sido actualizado exitosamente.",
                "data" => ["ID_SECCION" => $id_seccion, "ACTIVO" => $activo]
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error_log, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar_estado_seccion/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error_log = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores === true) {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar efl estado de la sección",
                    "message" => "No se pudo actualizar el estado de la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error_log . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar el estado de la sección",
                    "message" => "No se pudo actualizar el estado de la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_actualizar_estado_seccion");

    /*
    * endpoint: PUT /reordenar_seccion_proyecto
    * parameters:
    *  ID_PROYECTO [number] - ID del proyecto
    *  SECCION_ID [number] - ID de la sección a mover
    *  DIRECCION [string] - Dirección del movimiento ("arriba" o "abajo")
    *  ORDEN_SECCIONES [array] - Array con el nuevo orden de todas las secciones:
    *      - ID: ID de la sección [number]
    *      - ORDEN: Nuevo orden de la sección [number]
    * output: objeto JSON con el resultado de la operación
    */
    $router->map('PUT', "$entidad/reordenar_seccion_proyecto/", function () {
        global $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            echo json_encode([
                "response" => "error",
                "title" => "Datos incompletos",
                "message" => "Faltan datos necesarios para reordenar la sección"
            ]);
            return;
        }

        $id_proyecto = $data['ID_PROYECTO'] ?? null;
        $seccion_id = $data['SECCION_ID'] ?? null;
        $direccion = $data['DIRECCION'] ?? null;
        $orden_secciones = $data['ORDEN_SECCIONES'] ?? [];

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data, $id_proyecto, $seccion_id, $direccion, $orden_secciones) {
            try {
                // Validaciones
                if (empty($id_proyecto)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000012";
                    $mensaje_error = "ID de proyecto es requerido.";
                    return false;
                }

                if (empty($seccion_id)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000013";
                    $mensaje_error = "ID de sección es requerido.";
                    return false;
                }

                if (empty($direccion) || !in_array($direccion, ['arriba', 'abajo'])) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000014";
                    $mensaje_error = "Dirección debe ser 'arriba' o 'abajo'.";
                    return false;
                }

                if (empty($orden_secciones) || !is_array($orden_secciones)) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000015";
                    $mensaje_error = "Orden de secciones es requerido y debe ser un array.";
                    return false;
                }

                // Verificar que el proyecto existe
                $proyecto_existe = $database->has('TBL_WEBSITE_PROYECTOS', [
                    'ID' => $id_proyecto,
                    'ID_INSTANCIA' => $INSTANCIA
                ]);

                if (!$proyecto_existe) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000016";
                    $mensaje_error = "El proyecto especificado no existe.";
                    return false;
                }

                // Verificar que la sección existe y pertenece al proyecto
                $seccion_existe = $database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                    'ID' => $seccion_id,
                    'ID_PROYECTO' => $id_proyecto,
                    'ID_INSTANCIA' => $INSTANCIA
                ]);

                if (!$seccion_existe) {
                    $tipo_error = "VALIDATION_ERROR";
                    $codigo_error = "VAL-000000017";
                    $mensaje_error = "La sección especificada no existe o no pertenece al proyecto.";
                    return false;
                }

                // Actualizar el orden de todas las secciones
                foreach ($orden_secciones as $seccion_orden) {
                    if (!isset($seccion_orden['ID']) || !isset($seccion_orden['ORDEN'])) {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000018";
                        $mensaje_error = "Cada elemento del orden debe tener ID y ORDEN.";
                        return false;
                    }

                    // Verificar que la sección pertenece al proyecto
                    $seccion_proyecto = $database->has('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                        'ID' => $seccion_orden['ID'],
                        'ID_PROYECTO' => $id_proyecto,
                        'ID_INSTANCIA' => $INSTANCIA
                    ]);

                    if (!$seccion_proyecto) {
                        $tipo_error = "VALIDATION_ERROR";
                        $codigo_error = "VAL-000000019";
                        $mensaje_error = "Una de las secciones no pertenece al proyecto especificado.";
                        return false;
                    }

                    // Actualizar el orden de la sección
                    $update_result = $database->update('TBL_WEBSITE_PROYECTOS_SECCIONES', [
                        'ORDEN' => $seccion_orden['ORDEN'],
                        'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s')
                    ], [
                        'ID' => $seccion_orden['ID'],
                        'ID_PROYECTO' => $id_proyecto,
                        'ID_INSTANCIA' => $INSTANCIA
                    ]);

                    if ($update_result->rowCount() === 0) {
                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BD-000000020 | " . $error_info[1];
                            $mensaje_error = "Error al actualizar orden de sección ID: " . $seccion_orden['ID'] . " - " . $error_info[2];
                            $tipo_error = "REORDENAR SECCION";
                            return false;
                        }
                    }
                }

                return true;
            } catch (Exception $e) {
                $tipo_error = "EXCEPTION";
                $codigo_error = "EXC-000000004";
                $mensaje_error = "Error al reordenar sección: " . $e->getMessage();
                return false;
            }
        }, true);

        if ($respuesta === true) {
            $response = [
                "response" => "success",
                "title" => "¡Sección reordenada correctamente!",
                "message" => "La sección ha sido reordenada exitosamente.",
                "data" => [
                    "ID_PROYECTO" => $id_proyecto,
                    "SECCION_ID" => $seccion_id,
                    "DIRECCION" => $direccion
                ],
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/reordenar_seccion_proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudo reordenar la sección",
                "message" => $respuesta_log_errores
                    ? "No se pudo reordenar la sección <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudo reordenar la sección. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            ];
        }

        print_r(json_encode($response));
    }, $entidad . "_reordenar_seccion_proyecto");


// ================ GET ALL CARRUSEL BANNERS ================= 

	$router->map('GET', "$entidad/all_carrusel_banners/", function () {
		global $database, $INSTANCIA, $USUARIO;
		// REGISTROS
		$pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : null;
		$registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : null;
		$busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";
		//VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$lista_banners = [];

		// ACTION 
		$respuesta = $database->action(function ($database) use (&$lista_banners, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $busqueda, $pagina, $registros_pagina) {
			// WHERE DINAMICO
			$where = "TBL_WEBSITE_CARRUSEL_BANNERS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
					AND TBL_WEBSITE_CARRUSEL_BANNERS.ARCHIVADO = 0 ";

			if ($busqueda !== '') {
				$where .= " AND (
					TBL_WEBSITE_CARRUSEL_BANNERS.ID_CARRUSEL LIKE " . $database->quote('%' . $busqueda . '%') . " OR
					TBL_WEBSITE_CARRUSEL_BANNERS.TITULO LIKE " . $database->quote('%' . $busqueda . '%') . " OR
					TBL_WEBSITE_CARRUSEL_BANNERS.DESCRIPCION LIKE " . $database->quote('%' . $busqueda . '%') . " OR
					TBL_WEBSITE_CARRUSEL_BANNERS.LINK_URL LIKE " . $database->quote('%' . $busqueda . '%') . "
				)";
			}
			// LIMITE DE PAGINACION
			$limit = "";
			if (!is_null($pagina) && !is_null($registros_pagina) && $pagina > 0 && $registros_pagina > 0) {
				$offset = ($pagina - 1) * $registros_pagina;
				$limit = "LIMIT $offset, $registros_pagina";
			}
			// CONSULTA PRINCIPAL
			$lista_banners = $database->query("SELECT
												TBL_WEBSITE_CARRUSEL_BANNERS.ID,
												TBL_WEBSITE_CARRUSEL_BANNERS.ID_INSTANCIA,
												TBL_WEBSITE_CARRUSEL_BANNERS.ID_CARRUSEL,
												TBL_WEBSITE_CARRUSEL_BANNERS.TIPO,
												TBL_WEBSITE_CARRUSEL_BANNERS.IMAGEN,
												TBL_WEBSITE_CARRUSEL_BANNERS.TITULO,
												TBL_WEBSITE_CARRUSEL_BANNERS.DESCRIPCION,
												TBL_WEBSITE_CARRUSEL_BANNERS.MENSAJE,
												TBL_WEBSITE_CARRUSEL_BANNERS.LINK_URL,
												TBL_WEBSITE_CARRUSEL_BANNERS.ORDEN,
												TBL_WEBSITE_CARRUSEL_BANNERS.ESTATUS,
												TBL_WEBSITE_CARRUSEL_BANNERS.ARCHIVADO,
												TBL_SUPERADMIN_INSTANCIAS.NOMBRE AS NOMBRE_INSTANCIA
											FROM
												TBL_WEBSITE_CARRUSEL_BANNERS
											INNER JOIN
												TBL_SUPERADMIN_INSTANCIAS 
												ON TBL_WEBSITE_CARRUSEL_BANNERS.ID_INSTANCIA = TBL_SUPERADMIN_INSTANCIAS.ID
											WHERE
												$where
											ORDER BY
												TBL_WEBSITE_CARRUSEL_BANNERS.ORDEN ASC
											$limit
			")->fetchAll(PDO::FETCH_ASSOC);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000013 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error) {
			$response = [
				"response" => "success",
				"title" => "Banners obtenidos correctamente",
				"message" => "Se obtuvieron todos los banners del carrusel",
				"data" => $lista_banners,
				"TOTAL_REGISTROS" => count($lista_banners),
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/all_carrusel_banners/",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los banners",
					"message" => "No se pudo obtener la lista de banners debido a un error interno <br><br> 
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los banners",
					"message" => "No se pudo obtener la lista de banners debido a un error interno <br>
								<b>CODIGO: " . $codigo_error . "</b><br>
								<b>MENSAJE: " . $mensaje_error . "</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_get_all_carrusel_banners");

// ================ GET SINGLE CARRUSEL BANNER ================= 

	$router->map('GET', "$entidad/single_carrusel_banner/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$banner = [];

		// ACTION
		$respuesta = $database->action(function($database) use (&$banner, $id, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCIPAL
			$banner = $database->get("TBL_WEBSITE_CARRUSEL_BANNERS", "*", 
										[
											"ID" => $id,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000014 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error && $banner) {
			$response = [
				"response" => "success",
				"message" => "Banner obtenido correctamente",
				"data" => $banner
			];
		} 
		else if (!$mensaje_error && !$banner) {
			$response = [
				"response" => "error",
				"title" => "Banner no encontrado",
				"message" => "El banner solicitado no existe o fue archivado."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/single_carrusel_banner/$id",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener el banner",
					"message" => "No se pudo obtener el banner por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener el banner",
					"message" => "No se pudo obtener el banner por un error interno <br>
								<b>CODIGO: " . $codigo_error . "</b><br>
								<b>MENSAJE: " . $mensaje_error . "</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_get_single_carrusel_banner");

// ================ GET LISTA DE CARRUSELES (Solo ID y TITULO) =================

	$router->map('GET', "$entidad/lista_id_carruseles/", function () {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$carruseles = [];

		// ACTION 
		$respuesta = $database->action(function($database) use (&$carruseles, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCÍPAL
			$carruseles = $database->select("TBL_WEBSITE_CARRUSELES",
												[
													"ID",
													"TITULO"
												], 
													[
														"ID_INSTANCIA" => $INSTANCIA,
														"ARCHIVADO" => 0,
														"ORDER" => ["ID" => "ASC"]
													]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000XXX | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error && is_array($carruseles)) {
			$response = [
				"response" => "success",
				"message" => "Lista de carruseles obtenida correctamente",
				"data" => $carruseles
			];
		} 
		else if (!$mensaje_error && !$carruseles) {
			$response = [
				"response" => "error",
				"title" => "No hay carruseles",
				"message" => "No se encontraron carruseles disponibles."
			];
		} 
		// LOG DE ERRORES
		else {
			$id_error = 0;
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/lista_id_carruseles/",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los carruseles",
					"message" => "No se pudo obtener la lista por un error interno <br><br>
						<b> Contacte a su administrador o soporte y facilite el 
						<u>número de seguimiento: </u> 
						<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los carruseles",
					"message" => "No se pudo obtener la lista por un error interno <br>
						<b>CODIGO: " . $codigo_error . "</b><br>
						<b>MENSAJE: " . $mensaje_error . "</b><br>
						<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_get_lista_id_carruseles");

// ================ INSERT CARRUSEL BANNER ================= 

	$router->map('POST', "$entidad/post_carrusel_banner/", function() {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;
		$errors = [];
		// LEER Y DECODIFICAR PUT
		$json = file_get_contents("php://input");
		$objeto = json_decode($json);

		// ACTION 
		$respuesta = $database->action(function($database) use ($objeto, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) {
			// VALIDACIONES
			if ($objeto->TIPO === 'URL_IMAGEN') {
				if (empty($objeto->IMAGEN)) {
					$errors[] = "La URL de la imagen es obligatoria.";
				} 
				elseif (!filter_var($objeto->IMAGEN, FILTER_VALIDATE_URL)) {
					$errors[] = "La URL de la imagen no es válida.";
				}
			}
			elseif ($objeto->TIPO === 'URL_VIDEO_YT') {
				if (empty($objeto->IMAGEN)) {
					$errors[] = "La URL del video es obligatoria.";
				}
				elseif (!filter_var($objeto->IMAGEN, FILTER_VALIDATE_URL)) {
					$errors[] = "La URL del video no es válida.";
				}
				elseif (
					strpos($objeto->IMAGEN, "youtube.com") === false &&
					strpos($objeto->IMAGEN, "youtu.be") === false
				) {
					$errors[] = "La URL debe ser de YouTube.";
				}
			} 
			elseif ($objeto->TIPO === 'SUBIR_IMAGEN') {
				if (empty($objeto->IMAGEN)) {
					$errors[] = "Debes subir una imagen.";
				}
			}
			if (!empty($objeto->TITULO) && strlen($objeto->TITULO) > 150) {
				$errors[] = "El título no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->DESCRIPCION) && strlen($objeto->DESCRIPCION) > 150) {
				$errors[] = "La descripción no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->MENSAJE) && strlen($objeto->MENSAJE) > 150) {
				$errors[] = "El mensaje no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->LINK_URL) && !filter_var($objeto->LINK_URL, FILTER_VALIDATE_URL)) {
				$errors[] = "El enlace no es una URL válida.";
			}
			if (isset($objeto->ORDEN) && (!is_numeric($objeto->ORDEN) || $objeto->ORDEN < 0)) {
				$errors[] = "El orden debe ser un número entero positivo.";
			}
			if (count($errors) > 0) {
				$codigo_error = "VALID-001";
				$mensaje_error = implode(" | ", $errors);
				$tipo_error = "VALIDACIÓN";
				return false;
			}
			// CONSULTA PRINCIPAL
			$insert_banner = $database->insert(	"TBL_WEBSITE_CARRUSEL_BANNERS", 
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_CARRUSEL" => $objeto->ID_CARRUSEL,
										"TIPO" => isset($objeto->TIPO) ? trim($objeto->TIPO) : 'URL_IMAGEN',
										"IMAGEN" => $objeto->IMAGEN,
										"TITULO" => $objeto->TITULO ?? null,
										"DESCRIPCION" => $objeto->DESCRIPCION ?? null,
										"MENSAJE" => $objeto->MENSAJE ?? null,
										"LINK_URL" => $objeto->LINK_URL ?? null,
										"ORDEN" => isset($objeto->ORDEN) ? intval($objeto->ORDEN) : 0,
										"ESTATUS" => isset($objeto->ESTATUS) ? intval($objeto->ESTATUS) : 0,
										"ARCHIVADO" => 0,
										"USUARIO_CREACION" => $USUARIO,
										"USUARIO_ACTUALIZACION" => $USUARIO,
										"FECHA_CREACION" => date("Y-m-d H:i:s"),
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
									]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000015 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "INSERCIÓN SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Inserción exitosa",
				"message" => "El banner fue insertado correctamente."
			];
		} 
		else if ($tipo_error === "VALIDACIÓN") {
			$response = [
				"response" => "validacion",
				"title" => "Errores de validación",
				"message" => "Corrige los siguientes errores y vuelve a intentarlo:",
				"errors" => explode(" | ", $mensaje_error)
			];
		}
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "POST::/post_carrusel_banner/",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al insertar el banner",
					"message" => "No se pudo insertar el banner por un error interno <br><br>
						<b> Contacte a su administrador o soporte y facilite el 
						<u>número de seguimiento: </u> 
						<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al insertar el banner",
					"message" => "Ocurrió un error interno durante la inserción <br>
						<b>CODIGO: " . $codigo_error . "</b><br>
						<b>MENSAJE: " . $mensaje_error . "</b><br>
						<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_post_carrusel_banner");

// =============== UPLOAD BANNER IMAGE ====================

	$router->map('POST', "$entidad/upload_banner_image/", function () {
		global $database, $INSTANCIA, $USUARIO, $global_repopath;
		// RUTA FISICA DONDE GUARDAR LA IMAGEN
		$output_dir = $global_repopath."/public";

		$file = $_FILES["myFile"];

		if (!is_uploaded_file($file["tmp_name"])) {
			echo json_encode([
				"response" => "error",
				"title" => "Archivo no válido",
				"message" => "El archivo no fue subido correctamente al servidor temporal."
			]);
			return;
		}
		if (is_array($file["name"])) {
			echo json_encode([
				"response" => "error",
				"title" => "Múltiples archivos no permitidos",
				"message" => "Solo se puede subir un archivo a la vez."
			]);
			return;
		}
		if ($file["error"] !== UPLOAD_ERR_OK) {
			echo json_encode([
				"response" => "error",
				"title" => "Error en la subida",
				"message" => "Código de error: " . $file["error"]
			]);
			return;
		}

		$nombre_original = $file["name"];
		$ext_permitidas = ["jpg", "jpeg", "png", "gif", "webp"];
		$extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

		if (!in_array($extension, $ext_permitidas)) {
			echo json_encode([
				"response" => "error",
				"title" => "Extensión no permitida",
				"message" => "Solo se permiten archivos JPG, JPEG, PNG, GIF y WEBP."
			]);
			return;
		}

		$nombre_archivo = "banner_" . md5(uniqid() . date("YmdHisu")) . "." . $extension;

		$ruta_destino = $output_dir . "/" . $nombre_archivo;

		if (file_exists($ruta_destino)) {
			echo json_encode([
				"response" => "error",
				"title" => "Conflicto de archivo",
				"message" => "El archivo ya existe. Intenta subirlo nuevamente."
			]);
			return;
		}

		if (move_uploaded_file($file["tmp_name"], $ruta_destino)) {
			echo json_encode([
				"response" => "success",
				"title" => "¡Archivo subido correctamente!",
				"message" => "Tu archivo ha sido guardado exitosamente.",
				"filename" => $nombre_archivo
			]);
		} 
		else {
			echo json_encode([
				"response" => "error",
				"title" => "Error al subir archivo",
				"message" => "No se pudo guardar el archivo. Inténtalo de nuevo."
			]);
		}
	}, $entidad . "_upload_banner_image");

// ================ UPDATE CARRUSEL BANNER ================= 
	$router->map('PUT', "$entidad/put_carrusel_banner/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES 
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;
		$errors = [];
		// LEER Y DECODIFICAR PUT
		$put_vars = json_decode(file_get_contents("php://input"), true);
		$objeto = (object) $put_vars;

		// ACTION 
		$respuesta = $database->action(function($database) use ($objeto, $INSTANCIA, $USUARIO, $id, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) {
			// VALIDACIONES
			if ($objeto->TIPO === 'URL_IMAGEN') {
				if (empty($objeto->IMAGEN)) {
					$errors[] = "La URL de la imagen es obligatoria.";
				} 
				elseif (!filter_var($objeto->IMAGEN, FILTER_VALIDATE_URL)) {
					$errors[] = "La URL de la imagen no es válida.";
				}
			} 
			elseif ($objeto->TIPO === 'SUBIR_IMAGEN') {
				if (empty($objeto->IMAGEN)) {
					$errors[] = "Debes subir una imagen.";
				}
			}
			if (!empty($objeto->TITULO) && strlen($objeto->TITULO) > 150) {
				$errors[] = "El título no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->DESCRIPCION) && strlen($objeto->DESCRIPCION) > 150) {
				$errors[] = "La descripción no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->MENSAJE) && strlen($objeto->MENSAJE) > 150) {
				$errors[] = "La descripción no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->LINK_URL) && !filter_var($objeto->LINK_URL, FILTER_VALIDATE_URL)) {
				$errors[] = "El enlace no es una URL válida.";
			}
			if (isset($objeto->ORDEN) && (!is_numeric($objeto->ORDEN) || $objeto->ORDEN < 0)) {
				$errors[] = "El orden debe ser un número entero positivo.";
			}
			if (count($errors) > 0) {
				echo json_encode([
					"response" => "error",
					"title" => "Errores de validación",
					"message" => "No se pudo actualizar el banner debido a errores de validación.",
					"errors" => $errors
				]);
				return;
			}
			// ===== CONSULTA PRINCIPAL =====
			$update_banner = $database->update(	"TBL_WEBSITE_CARRUSEL_BANNERS",
													[
														"ID_CARRUSEL" => $objeto->ID_CARRUSEL,
														"TIPO" => isset($objeto->TIPO) ? trim($objeto->TIPO) : 'URL_IMAGEN',
														"IMAGEN" => $objeto->IMAGEN,
														"TITULO" => $objeto->TITULO ?? null,
														"DESCRIPCION" => $objeto->DESCRIPCION ?? null,
														"MENSAJE" => $objeto->MENSAJE ?? null,
														"LINK_URL" => $objeto->LINK_URL ?? null,
														"ORDEN" => intval($objeto->ORDEN ?? 0),
														"ESTATUS" => isset($objeto->ESTATUS) ? intval($objeto->ESTATUS) : 0,
														"ARCHIVADO" => isset($objeto->ARCHIVADO) ? intval($objeto->ARCHIVADO) : 0,
														"USUARIO_ACTUALIZACION" => $USUARIO,
														"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
													],
														[
															"ID" => $id,
															"ID_INSTANCIA" => $INSTANCIA
														]
													
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000016 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "ACTUALIZACIÓN SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Actualización exitosa",
				"message" => "El banner fue actualizado correctamente."
			];
		} 
		else if ($tipo_error === "VALIDACIÓN") {
			$response = [
				"response" => "validacion",
				"title" => "Errores de validación",
				"message" => "Corrige los siguientes errores y vuelve a intentarlo:",
				"errors" => explode(" | ", $mensaje_error)
			];
		}
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "PUT::/put_carrusel_banner/[i:id]",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al actualizar el banner",
					"message" => "No se pudo actualizar el banner por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al actualizar el banner",
					"message" => "Ocurrió un error interno durante la actualización <br>
								<b>CODIGO: $codigo_error</b><br>
								<b>MENSAJE: $mensaje_error</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_put_carrusel_banner");

// ================ DELETE CARRUSEL BANNER ================= 

	$router->map('DELETE', "$entidad/delete_carrusel_banner/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;

		// ACTION 
		$respuesta = $database->action(function($database) use ($id, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCIPAL
			$delete_banner = $database->update(	"TBL_WEBSITE_CARRUSEL_BANNERS", 
													[
														"ARCHIVADO" => 1,
														"USUARIO_ACTUALIZACION" => $USUARIO,
														"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
													],
														[
															"ID" => $id,
															"ID_INSTANCIA" => $INSTANCIA
														]				
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000017 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "BORRADO LÓGICO SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Banner archivado correctamente",
				"message" => "El banner fue archivado (borrado lógico) correctamente."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "DELETE::/delete_carrusel_banner/[i:id]",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al archivar el banner",
					"message" => "No se pudo archivar el banner por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al archivar el banner",
					"message" => "Ocurrió un error interno durante el archivado <br>
								<b>CODIGO: $codigo_error</b><br>
								<b>MENSAJE: $mensaje_error</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_delete_carrusel_banner");

// ================ GET ALL CARRUSELES ================= 

	$router->map('GET', "$entidad/all_carruseles/", function () {
		global $database, $INSTANCIA, $USUARIO;
		// REGISTROS
		$pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : null;
		$registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : null;
		$busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$lista_carruseles = [];

		// ACTION
		$respuesta = $database->action(function ($database) use (&$lista_carruseles, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $busqueda, $pagina, $registros_pagina) {
			// WHERE DINAMICO
			$where = "TBL_WEBSITE_CARRUSELES.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
					AND TBL_WEBSITE_CARRUSELES.ARCHIVADO = 0 ";

			if ($busqueda !== '') {
				$where .= " AND (
					TBL_WEBSITE_CARRUSELES.ID LIKE " . $database->quote('%' . $busqueda . '%') . " OR
					TBL_WEBSITE_CARRUSELES.TITULO LIKE " . $database->quote('%' . $busqueda . '%') . " OR
					TBL_WEBSITE_CARRUSELES.DESCRIPCION LIKE " . $database->quote('%' . $busqueda . '%') . "
				)";
			}
			// LIMITE DE PAGINACION
			$limit = "";
			if (!is_null($pagina) && !is_null($registros_pagina) && $pagina > 0 && $registros_pagina > 0) {
				$offset = ($pagina - 1) * $registros_pagina;
				$limit = "LIMIT $offset, $registros_pagina";
			}
			// CONSULTA PRINCIPAL
			$lista_carruseles = $database->query("SELECT
												TBL_WEBSITE_CARRUSELES.ID,
												TBL_WEBSITE_CARRUSELES.ID_INSTANCIA,
												TBL_WEBSITE_CARRUSELES.TITULO,
												TBL_WEBSITE_CARRUSELES.DESCRIPCION,
												TBL_WEBSITE_CARRUSELES.ESTATUS,
												TBL_WEBSITE_CARRUSELES.TIPO,
												TBL_WEBSITE_CARRUSELES.ARCHIVADO,
												TBL_SUPERADMIN_INSTANCIAS.NOMBRE AS NOMBRE_INSTANCIA
											FROM
												TBL_WEBSITE_CARRUSELES
											INNER JOIN
												TBL_SUPERADMIN_INSTANCIAS 
												ON TBL_WEBSITE_CARRUSELES.ID_INSTANCIA = TBL_SUPERADMIN_INSTANCIAS.ID
											WHERE
												$where
											ORDER BY
												TBL_WEBSITE_CARRUSELES.ID ASC
											$limit
			")->fetchAll(PDO::FETCH_ASSOC);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000013 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error) {
			$response = [
				"response" => "success",
				"title" => "Carruseles obtenidos correctamente",
				"message" => "Se obtuvieron todos los carruseles disponibles",
				"data" => $lista_carruseles,
				"TOTAL_REGISTROS" => count($lista_carruseles),
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/all_carruseles/",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los carruseles",
					"message" => "No se pudo obtener la lista de carruseles debido a un error interno <br><br> 
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los carruseles",
					"message" => "No se pudo obtener la lista de carruseles debido a un error interno <br>
								<b>CODIGO: " . $codigo_error . "</b><br>
								<b>MENSAJE: " . $mensaje_error . "</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_get_all_carruseles");

// ================ GET SINGLE CARRUSEL ================= 

	$router->map('GET', "$entidad/single_carrusel/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$carrusel = [];

		//ACTION
		$respuesta = $database->action(function($database) use (&$carrusel, $id, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCIPAL
			$carrusel = $database->get("TBL_WEBSITE_CARRUSELES", "*",
								[
									"ID" => $id,
									"ID_INSTANCIA" => $INSTANCIA,
									"ARCHIVADO" => 0
								]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000014 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error && $carrusel) {
			$response = [
				"response" => "success",
				"message" => "Carrusel obtenido correctamente",
				"data" => $carrusel
			];
		} 
		else if (!$mensaje_error && !$carrusel) {
			$response = [
				"response" => "error",
				"title" => "Carrusel no encontrado",
				"message" => "El carrusel solicitado no existe o fue archivado."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/single_carrusel/$id",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener el carrusel",
					"message" => "No se pudo obtener el carrusel por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener el carrusel",
					"message" => "No se pudo obtener el carrusel por un error interno <br>
								<b>CODIGO: " . $codigo_error . "</b><br>
								<b>MENSAJE: " . $mensaje_error . "</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_single_carrusel");

// ================ INSERT CARRUSEL ================= 

	$router->map('POST', "$entidad/post_carrusel/", function() {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;
		$errors = [];
		// LEER Y DECODIFICAR PUT
		$json = file_get_contents("php://input");
		$objeto = json_decode($json);

		// ACTION
		$respuesta = $database->action(function($database) use ($objeto, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) {
			// VALIDACIONES
			if (!empty($objeto->TITULO) && strlen($objeto->TITULO) > 150) {
				$errors[] = "El título no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->DESCRIPCION) && strlen($objeto->DESCRIPCION) > 150) {
				$errors[] = "La descripción no debe exceder 150 caracteres.";
			}
			if (count($errors) > 0) {
				$response = [
					"response" => "error",
					"title" => "Errores de validación",
					"message" => "No se pudo insertar el carrusel debido a errores de validación.",
					"errors" => $errors
				];
				return;
			}
			// CONSULTA PRINCIPAL
			$insert_carrusel = $database->insert("TBL_WEBSITE_CARRUSELES", 
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"TIPO" => isset($objeto->TIPO) ? intval($objeto->TIPO) : 0,
										"TITULO" => $objeto->TITULO ?? null,
										"DESCRIPCION" => $objeto->DESCRIPCION ?? null,
										"ESTATUS" => isset($objeto->ESTATUS) ? intval($objeto->ESTATUS) : 0,
										"TIPO" => isset($objeto->TIPO) ? intval($objeto->TIPO) : 0,
										"ARCHIVADO" => 0,
										"USUARIO_CREACION" => $USUARIO,
										"USUARIO_ACTUALIZACION" => $USUARIO,
										"FECHA_CREACION" => date("Y-m-d H:i:s"),
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
									]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000015 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "INSERCIÓN SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Inserción exitosa",
				"message" => "El carrusel fue insertado correctamente."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "POST::/post_carrusel/",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al insertar el carrusel",
					"message" => "No se pudo insertar el carrusel por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al insertar el carrusel",
					"message" => "Ocurrió un error interno durante la inserción <br>
								<b>CODIGO: $codigo_error</b><br>
								<b>MENSAJE: $mensaje_error</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_post_carrusel");

// ================ UPDATE CARRUSEL ================= 

	$router->map('PUT', "$entidad/put_carrusel/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;
		$errors = [];
		// LEER Y DECODIFICAR PUT
		$put_vars = json_decode(file_get_contents("php://input"), true);
		$objeto = (object) $put_vars;

		// ACTION
		$respuesta = $database->action(function($database) use ($objeto, $INSTANCIA, $USUARIO, $id, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) {
			// VALIDACIONES
			if (!empty($objeto->TITULO) && strlen($objeto->TITULO) > 150) {
				$errors[] = "El título no debe exceder 150 caracteres.";
			}
			if (!empty($objeto->DESCRIPCION) && strlen($objeto->DESCRIPCION) > 150) {
				$errors[] = "La descripción no debe exceder 150 caracteres.";
			}
			if (count($errors) > 0) {
				$response = [
					"response" => "error",
					"title" => "Errores de validación",
					"message" => "No se pudo actualizar el carrusel debido a errores de validación.",
					"errors" => $errors
				];
				return;
			}
			// CONSULTA PRINCIPAL
			$update_carrusel = $database->update("TBL_WEBSITE_CARRUSELES",
									[
										"TITULO" => $objeto->TITULO ?? null,
										"DESCRIPCION" => $objeto->DESCRIPCION ?? null,
										"ESTATUS" => isset($objeto->ESTATUS) ? intval($objeto->ESTATUS) : 0,
										"TIPO" => isset($objeto->TIPO) ? intval($objeto->TIPO) : 0,								
										"ARCHIVADO" => isset($objeto->ARCHIVADO) ? intval($objeto->ARCHIVADO) : 0,
										"USUARIO_ACTUALIZACION" => $USUARIO,
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
									],
										[
											"ID" => $id,
											"ID_INSTANCIA" => $INSTANCIA
										]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000016 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "ACTUALIZACIÓN SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Actualización exitosa",
				"message" => "El carrusel fue actualizado correctamente."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "PUT::/put_carrusel/[i:id]",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al actualizar el carrusel",
					"message" => "No se pudo actualizar el carrusel por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al actualizar el carrusel",
					"message" => "Ocurrió un error interno durante la actualización <br>
								<b>CODIGO: $codigo_error</b><br>
								<b>MENSAJE: $mensaje_error</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_put_carrusel");

// ================ DELETE CARRUSEL ================= 

	$router->map('DELETE', "$entidad/delete_carrusel/[i:id]", function($id) {
		global $database, $INSTANCIA, $USUARIO;
		// VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$id_error = null;

		// ACTION
		$respuesta = $database->action(function($database) use ($id, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCIPAL
			$delete_carrusel = $database->update("TBL_WEBSITE_CARRUSELES", 
									[
										"ARCHIVADO" => 1,
										"USUARIO_ACTUALIZACION" => $USUARIO,
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
									],
										[
											"ID" => $id,
											"ID_INSTANCIA" => $INSTANCIA
										]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000017 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "BORRADO LÓGICO SQL";
				return false;
			}
			return true;
		}, true);

		if ($respuesta) {
			$response = [
				"response" => "success",
				"title" => "Carrusel archivado correctamente",
				"message" => "El carrusel fue archivado (borrado lógico) correctamente."
			];
		} 
		// LOG DE ERRORES
		else {
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "DELETE::/delete_carrusel/[i:id]",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al archivar el carrusel",
					"message" => "No se pudo archivar el carrusel por un error interno <br><br>
								<b> Contacte a su administrador o soporte y facilite el 
								<u>número de seguimiento: </u> 
								<span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al archivar el carrusel",
					"message" => "Ocurrió un error interno durante el archivado <br>
								<b>CODIGO: $codigo_error</b><br>
								<b>MENSAJE: $mensaje_error</b><br>
								<strong>Contacte a su administrador o soporte con esta información.</strong>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_delete_carrusel");


  $router->map('GET', "$entidad/get_titulos_secciones/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $id_error = null;

        $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$titulos_data) {

            $titulos_raw = $database->select("TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD(st)", [
                "[>]TBL_WEBSITE_PROYECTOS_SECCIONES(ps)" => ["st.ID_SECCION" => "ID"]
            ], [
                "ps.ID(seccion_id)",
                "ps.ID_PROYECTO(proyecto_id)",
                "st.ID_IDIOMA(idioma_id)",
                "st.TITULO(titulo)"
            ], [
                "AND" => [
                    "ps.ID_INSTANCIA" => $INSTANCIA,
                    "st.TITULO[!]" => null
                ]
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $titulos_data = [];
            foreach ($titulos_raw as $row) {
                $proyecto_id = $row['proyecto_id'];
                $seccion_id = $row['seccion_id'];
                $idioma_id = $row['idioma_id'];
                
                if (!isset($titulos_data[$proyecto_id])) {
                    $titulos_data[$proyecto_id] = [];
                }
                if (!isset($titulos_data[$proyecto_id][$seccion_id])) {
                    $titulos_data[$proyecto_id][$seccion_id] = [];
                }
                
                $titulos_data[$proyecto_id][$seccion_id][$idioma_id] = $row['titulo'];
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "¡Títulos obtenidos correctamente!",
                "message" => "Se han obtenido los títulos correctamente",
                "data" => $titulos_data
            ];
        } else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_titulos_secciones/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            $response = [
                "response" => "error",
                "title" => "No se pudieron obtener los títulos",
                "message" => $respuesta_log_errores
                    ? "No se pudieron obtener los títulos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    : "No se pudieron obtener los títulos. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        
        print_r(json_encode($response));
    }, $entidad . "_get_titulos_secciones");
    

// ================================================================
// ========== GET ALL POPUPS (CON BÚSQUEDA Y PAGINACIÓN) ==========
// ================================================================
$router->map('GET', "$entidad/popups/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $search = $_GET['search'] ?? null;
    $pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
    $registros_pagina = isset($_GET["registros_pagina"]) ? (int)$_GET["registros_pagina"] : 10;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];
    $total_registros = 0;
    $id_error = null;

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error,&$data, &$total_registros, $search, $pagina, $registros_pagina) 
    {
        $conditions_where = [
            "AND" =>
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
        ];

        if(!empty($search))
        {
            $conditions_where["AND"]["OR"] =
                                            [
                                                "TITULO[~]" => $search,
                                                "SUBTITULO[~]" => $search,
                                                "TEXTO[~]" => $search
                                            ];
        }

        $total_registros = $database->count("TBL_WEBSITE_POPUP", $conditions_where);
        $error_info_count = $database->error();

        if ($error_info_count[2])
        {
            $codigo_error = "BDC-WBP-001 | " . $error_info_count[1];
            $mensaje_error = $error_info_count[2];
            $tipo_error = "CONSULTA SQL (COUNT)";
            return false;
        }

        $conditions_full = $conditions_where;
        $conditions_full["ORDER"] = ["ID" => "DESC"];
        $offset = ($pagina - 1) * $registros_pagina;
        $conditions_full["LIMIT"] = [$offset, $registros_pagina];

        $data = $database->select("TBL_WEBSITE_POPUP",
                                            [
                                                "ID", "ID_INSTANCIA", "ID_SITIO", "ID_VISTA", "TITULO", "SUBTITULO", "TEXTO",
                                                "DESCRIPCION_LARGA", "TEXTO_DESTACADO", "BOTON_LINK", "BOTON_TEXTO", "IMAGEN", "ACTIVO", "ARCHIVADO", "FECHA_CREACION",
                                                "FECHA_ACTUALIZACION", "USUARIO_CREACION", "USUARIO_ACTUALIZACION"
                                            ], $conditions_full);

        $error_info_select = $database->error();
        if ($error_info_select[2])
        {
            $codigo_error = "BDC-WBP-002 | " . $error_info_select[1];
            $mensaje_error = $error_info_select[2];
            $tipo_error = "CONSULTA SQL (SELECT)";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Popups obtenidos!",
                    "data" => $data,
                    "total_registros" => (int)$total_registros
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA) 
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "GET::/popups/",
                                                    "UBICACION_ARCHIVO" => "website-popups.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2]) {
                 $codigo_error = "LOG-000001 | " . $error_info_log[1];
                 $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener los popups",
                        "message" => "No se pudo concretar la búsqueda de los popups. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener los popups",
                        "message" => "No se pudo concretar la búsqueda de los popups. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_popups");


// ================================================================
// ================ GET POPUP BY ID ===============================
// ================================================================
$router->map('GET', "$entidad/popup/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];
    $id_error = null;

    if (!isset($_REQUEST["id"]) || !is_numeric($_REQUEST["id"]))
    {
        $response =
                [
                    "response" => "error",
                    "title" => "Error de validación",
                    "message" => "El parámetro ID es obligatorio y debe ser numérico. <br><b>CODIGO: NDC-WBP-003</b><br><b>MENSAJE: Parámetro 'id' faltante o inválido.</b>"
                ];
        print_r(json_encode($response));
        return;
    }

    $id = $_REQUEST["id"];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$id)
    {
        $data = $database->get("TBL_WEBSITE_POPUP", "*", 
            [
                "AND" =>
                        [
                            "ID" => $id,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]
            ]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WBP-003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error && $data)
    {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Popup encontrado!",
                    "data" => $data
                ];
    }
    elseif (!$mensaje_error && !$data)
    {
        $response =
                [
                    "response" => "error",
                    "title" => "Popup no encontrado",
                    "message" => "El popup solicitado no existe o fue eliminado. <br><b>CODIGO: NDC-WBP-004</b>"
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TIPO" => $tipo_error,
                                                "CODIGO" => $codigo_error,
                                                "DESCRIPCION" => $mensaje_error,
                                                "RUTA_SERVICIO" => "GET::/popup/",
                                                "UBICACION_ARCHIVO" => "website-popups.php",
                                                "USUARIO_INCIDENCIA" => $USUARIO
                                            ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2])
            {
                $codigo_error = "LOG-000001 | " . $error_info_log[1];
                $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener el popup",
                        "message" => "No se pudo concretar la consulta del popup. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener el popup",
                        "message" => "No se pudo concretar la consulta del popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_popup_by_id");

// ================================================================
// ================ CREATE POPUP ==================================
// ================================================================
$router->map('POST', "$entidad/popup/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data_id = null;
    $id_error = null;

    $post_data = json_decode(file_get_contents('php://input'), true);

    if (!isset($post_data['ID_VISTA']) || empty($post_data['ID_VISTA']))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo ID_VISTA es obligatorio. <br><b>CODIGO: NDC-WBP-005</b>"
        ]));
        return;
    }

    if (!isset($post_data['TITULO']) || empty(trim($post_data['TITULO'])))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo TITULO es obligatorio. <br><b>CODIGO: NDC-WBP-006</b>"
        ]));
        return;
    }

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$post_data, &$codigo_error, &$mensaje_error, &$tipo_error, &$data_id)
    {
        $id_sitio = $database->get("TBL_WEBSITE_SITIOS", "ID", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ORDER" => ["ID" => "ASC"]
                                        ]);

        $error_info_get = $database->error();
        if ($error_info_get[2])
        {
            $codigo_error = "BDC-WBP-004 | " . $error_info_get[1];
            $mensaje_error = $error_info_get[2];
            $tipo_error = "CONSULTA SQL (GET SITIO)";
            return false;
        }

        if (!$id_sitio)
        {
            $id_sitio = 1;
        }

        $insert_data = 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_SITIO" => $id_sitio,
                        "ID_VISTA" => $post_data['ID_VISTA'],
                        "TITULO" => trim($post_data['TITULO']),
                        "SUBTITULO" => isset($post_data['SUBTITULO']) ? trim($post_data['SUBTITULO']) : null,
                        "TEXTO" => isset($post_data['TEXTO']) ? trim($post_data['TEXTO']) : null,
                        "DESCRIPCION_LARGA" => isset($post_data['DESCRIPCION_LARGA']) ? trim($post_data['DESCRIPCION_LARGA']) : null,
                        "TEXTO_DESTACADO" => isset($post_data['TEXTO_DESTACADO']) ? trim($post_data['TEXTO_DESTACADO']) : null,
                        "BOTON_LINK" => isset($post_data['BOTON_LINK']) ? trim($post_data['BOTON_LINK']) : null,
                        "BOTON_TEXTO" => isset($post_data['BOTON_TEXTO']) ? trim($post_data['BOTON_TEXTO']) : null,
                        "IMAGEN" => $post_data['IMAGEN'] ?? null,
                        "ACTIVO" => $post_data['ACTIVO'] ?? 0,
                        "ARCHIVADO" => 0,
                        "USUARIO_CREACION" => $USUARIO,
                        "USUARIO_ACTUALIZACION" => $USUARIO
                    ];

        $database->insert("TBL_WEBSITE_POPUP", $insert_data);

        $error_info_insert = $database->error();
        if ($error_info_insert[2])
        {
            $codigo_error = "BDC-WBP-005 | " . $error_info_insert[1];
            $mensaje_error = $error_info_insert[2];
            $tipo_error = "INSERCIÓN SQL";
            return false;
        }

        $data_id = $database->id();
        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Popup creado!",
                    "message" => "El popup se ha creado correctamente",
                    "data" => ["ID" => $data_id]
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "POST::/popup/",
                                                    "UBICACION_ARCHIVO" => "website-popups.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2])
            {
                $codigo_error = "LOG-000001 | " . $error_info_log[1];
                $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al crear el popup",
                        "message" => "No se pudo crear el popup. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al crear el popup",
                        "message" => "No se pudo crear el popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_create_popup");

// ================================================================
// ================ UPDATE POPUP ==================================
// ================================================================
$router->map('PUT', "$entidad/popup/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = null;

    $put_data = json_decode(file_get_contents('php://input'), true);

    if (!isset($put_data['ID']) || empty($put_data['ID']))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo ID es obligatorio. <br><b>CODIGO: NDC-WBP-007</b>"
        ]));
        return;
    }

    if (!isset($put_data['ID_VISTA']) || empty($put_data['ID_VISTA']))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo ID_VISTA es obligatorio. <br><b>CODIGO: NDC-WBP-008</b>"
        ]));
        return;
    }

    if (!isset($put_data['TITULO']) || empty(trim($put_data['TITULO'])))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo TITULO es obligatorio. <br><b>CODIGO: NDC-WBP-009</b>"
        ]));
        return;
    }

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$put_data, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        $update_data =
                    [
                        "ID_VISTA" => $put_data['ID_VISTA'],
                        "TITULO" => trim($put_data['TITULO']),
                        "SUBTITULO" => $put_data['SUBTITULO'] ?? null,
                        "TEXTO" => $put_data['TEXTO'] ?? null,
                        "DESCRIPCION_LARGA" => $put_data['DESCRIPCION_LARGA'] ?? null,
                        "TEXTO_DESTACADO" => $put_data['TEXTO_DESTACADO'] ?? null,
                        "BOTON_LINK" => $put_data['BOTON_LINK'] ?? null,
                        "BOTON_TEXTO" => $put_data['BOTON_TEXTO'] ?? null,
                        "IMAGEN" => $put_data['IMAGEN'] ?? null,
                        "ACTIVO" => $put_data['ACTIVO'] ?? 0,
                        "USUARIO_ACTUALIZACION" => $USUARIO
                    ];

        $database->update("TBL_WEBSITE_POPUP", $update_data,
                                [
                                    "AND" => [
                                        "ID" => $put_data['ID'],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WBP-006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "ACTUALIZACIÓN SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Popup actualizado!",
                    "message" => "El popup se ha actualizado correctamente"
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "PUT::/popup/",
                                                    "UBICACION_ARCHIVO" => "website-popups.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2])
            {
                $codigo_error = "LOG-000001 | " . $error_info_log[1];
                $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al actualizar el popup",
                        "message" => "No se pudo actualizar el popup. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al actualizar el popup",
                        "message" => "No se pudo actualizar el popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_update_popup");


// ================================================================
// ================ DELETE POPUP ==================================
// ================================================================
$router->map('DELETE', "$entidad/popup/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = null;

    $delete_data = json_decode(file_get_contents('php://input'), true);

    if (!isset($delete_data['ID']) || !is_numeric($delete_data['ID']))
    {
        print_r(json_encode([
            "response" => "error",
            "title" => "Error de validación",
            "message" => "El campo ID es obligatorio y debe ser numérico. <br><b>CODIGO: NDC-WBP-010</b>"
        ]));
        return;
    }

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$delete_data, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        $database->update("TBL_WEBSITE_POPUP",
                                [
                                    "ARCHIVADO" => 1,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "AND" =>
                                    [
                                        "ID" => $delete_data['ID'],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                                ]
    );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WBP-007 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "ACTUALIZACIÓN SQL (ARCHIVAR)";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Popup eliminado!",
                    "message" => "El popup se ha eliminado correctamente"
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TIPO" => $tipo_error,
                                                "CODIGO" => $codigo_error,
                                                "DESCRIPCION" => $mensaje_error,
                                                "RUTA_SERVICIO" => "DELETE::/popup/",
                                                "UBICACION_ARCHIVO" => "website-popups.php",
                                                "USUARIO_INCIDENCIA" => $USUARIO
                                            ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2])
            {
                $codigo_error = "LOG-000001 | " . $error_info_log[1];
                $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al eliminar el popup",
                        "message" => "No se pudo eliminar el popup. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al eliminar el popup",
                        "message" => "No se pudo eliminar el popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_delete_popup");


// ================================================================
// ================ GET ALL VISTAS ================================
// ================================================================
$router->map('GET', "$entidad/sitios-vistas/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];
    $id_error = null;

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select("TBL_WEBSITE_SITIOS_VISTAS",
                                                [
                                                    "ID", "ID_INSTANCIA", "ID_SITIO", "PAGINA", "NOMBRE", "PERMALINK",
                                                    "USUARIO_CREACION", "USUARIO_ACTUALIZACION", "FECHA_CREACION",
                                                    "FECHA_ACTUALIZACION", "ARCHIVADO"
                                                ],
                                                [
                                                    "AND" => [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ],
                                                    "ORDER" => ["NOMBRE" => "ASC"]
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WBP-008 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response =
                [
                    "response" => "success",
                    "title" => "¡Vistas obtenidas!",
                    "data" => $data
                ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA) 
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "GET::/sitios-vistas/",
                                                    "UBICACION_ARCHIVO" => "website-popups.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                ]
            );

            $error_info_log = $database->error();
            if($error_info_log[2])
            {
                $codigo_error = "LOG-000001 | " . $error_info_log[1];
                $mensaje_error = $error_info_log[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener vistas",
                        "message" => "No se pudo obtener las vistas. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                    ];
        }
        else
        {
            $response =
                    [
                        "response" => "error",
                        "title" => "Error al obtener vistas",
                        "message" => "No se pudo obtener las vistas. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_sitios_vistas");

// ================================================================
// ================ UPDATE METADATOS DE SECCION ==================
// ================================================================
    $router->map('PUT', "$entidad/seccion/actualizar_metadatos/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $columnas_permitidas = ["ID", "NOMBRE", "KEY", "ID_TIPO", "TITULO_AGRUPACION"];

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $json_objeto = file_get_contents("php://input");
        $update_seccion = json_decode($json_objeto, true);

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_seccion, &$columnas_permitidas, &$other_returns)
        {
            if(!isset($update_seccion["ID"]))
            {
                $codigo_error = "ERR-000000000 | Falta campo ID";
                $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $keys = array_keys($update_seccion);
            if(array_diff($keys, $columnas_permitidas))
            {
                $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
                $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
                return false;
            }

            $existe = $database->has("TBL_WEBSITE_SECCIONES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $update_seccion["ID"]
                                        ]
            );

            if(!$existe)
            {
                $codigo_error = "ERR-000000000 | Registro no encontrado";
                $mensaje_error = "No existe una sección con este ID o no está vinculada con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_seccion = $update_seccion["ID"];
            unset($update_seccion["ID"]);

            $data_update = $database->update("TBL_WEBSITE_SECCIONES",
                                                $update_seccion,
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $id_seccion
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ". $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["updated"] = $update_seccion;

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response" => "success",
                            "title" => "¡Datos actualizados correctamente!",
                            "message" => "Se ha(n) actualizado ".$other_returns["count"]." registro(s)",
                            "data" => $other_returns
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/seccion/actualizar_metadatos/",
                                        "UBICACION_ARCHIVO" => "website.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" =>  "No se pudo actualizar la información",
                                "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "No se pudo actualizar la información",
                                "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_update_metadatos_seccion");

    // ================ CONSTRUCTOR DE PÁGINAS: GET PAGINAS DISPONIBLES =================
$router->map('GET', "$entidad/constructor/paginas_disponibles/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$paginas_disponibles)
    {
        $permisos_permalink = ['nosotros', 'programa-integral', 'vida-sana', 'congreso', 'para-empresas', 'food-for-life']; 
     
        $vistas = $database->select("TBL_WEBSITE_SITIOS_VISTAS",
        [
         "PERMALINK"
        ],
        [
         "ID_INSTANCIA" => $INSTANCIA,
         "ARCHIVADO" => 0,
         "PERMALINK" => $permisos_permalink,
         "GROUP" => "PERMALINK"
        ]);
        
        $error_info = $database->error();
        if($error_info[2])
        {
         $codigo_error = "BD-000000000 | ".$error_info[1];
         $mensaje_error = $error_info[2];
         $tipo_error = "CONSULTA SQL";
         return false;
        }
        
        $paginas_disponibles = [];
        foreach($vistas as $vista)
        {
         if(!empty($vista["PERMALINK"]))
         {
          $paginas_disponibles[] = $vista["PERMALINK"];
         }
        }
        
        $paginas_disponibles = array_unique($paginas_disponibles);
        $paginas_disponibles = array_values($paginas_disponibles);
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido las páginas disponibles correctamente",
      "data" => $paginas_disponibles
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "GET::/constructor/paginas_disponibles/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_paginas_disponibles");
   
   // ================ CONSTRUCTOR DE PÁGINAS: GET/CREATE PAGINA POR PERMALINK =================
   $router->map('GET', "$entidad/constructor/pagina_por_permalink/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $permalink = isset($_REQUEST["permalink"]) ? trim($_REQUEST["permalink"]) : '';
   
    if($permalink === '')
    {
     $response = [
      "response" => "error",
      "title" => "Parámetro faltante",
      "message" => "El parámetro 'permalink' es requerido"
     ];
     print_r(json_encode($response));
     return;
    }
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $permalink, &$pagina, &$fue_creada)
    {
     $pagina = $database->get("TBL_WEBSITE_CONSTRUCTOR_PAGINAS", "*",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "PERMALINK" => $permalink,
      "ARCHIVADO" => 0
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     if(!$pagina)
     {
      $nombre_pagina = ucfirst(str_replace('-', ' ', $permalink));
      
      $data_insert = [
       "ID_INSTANCIA" => $INSTANCIA,
       "NOMBRE" => $nombre_pagina,
       "PERMALINK" => $permalink,
       "ESTADO" => "publicado",
       "USUARIO_CREACION" => $USUARIO
      ];
   
      $database->insert("TBL_WEBSITE_CONSTRUCTOR_PAGINAS", $data_insert);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = "BD-000000000 | ". $error_info[1];
       $mensaje_error = $error_info[2];
       $tipo_error = "CONSULTA SQL";
       return false;
      }
   
      $id_insertado = $database->id();
      $fue_creada = true;
   
      $pagina = $database->get("TBL_WEBSITE_CONSTRUCTOR_PAGINAS", "*",
      [
       "ID" => $id_insertado
      ]);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = "BD-000000000 | ".$error_info[1];
       $mensaje_error = $error_info[2];
       $tipo_error = "CONSULTA SQL";
       return false;
      }
     }
     else
     {
      $fue_creada = false;
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => $fue_creada ? "Página creada automáticamente" : "Página obtenida correctamente",
      "data" => $pagina,
      "fue_creada" => $fue_creada
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "GET::/constructor/pagina_por_permalink/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_pagina_por_permalink");
   
   // ================ CONSTRUCTOR DE PÁGINAS: GET BLOQUES TIPOS (PLANTILLAS) =================
   $router->map('GET', "$entidad/constructor/bloques_tipos/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tipos)
    {
     $tipos = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS", "*",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ACTIVO" => 1,
      "ARCHIVADO" => 0,
      "ORDER" => ["ORDEN" => "ASC", "ID" => "ASC"]
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido los tipos de bloques correctamente",
      "data" => $tipos
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "GET::/constructor/bloques_tipos/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloques_tipos");
   
   // ================ CONSTRUCTOR DE PÁGINAS: GET BLOQUES DE UNA PÁGINA =================
   $router->map('GET', "$entidad/constructor/bloques/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $id_pagina = isset($_REQUEST["id_pagina"]) ? (int)$_REQUEST["id_pagina"] : 0;
   
    if($id_pagina <= 0)
    {
     $response = [
      "response" => "error",
      "title" => "Parámetro faltante",
      "message" => "El parámetro 'id_pagina' es requerido y debe ser mayor a 0"
     ];
     print_r(json_encode($response));
     return;
    }
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_pagina, &$bloques)
    {
     $existe_pagina = $database->has("TBL_WEBSITE_CONSTRUCTOR_PAGINAS",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_pagina,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_pagina)
     {
      $codigo_error = "ERR-000000000 | Página no encontrada";
      $mensaje_error = "No existe una página con este ID o no está vinculada con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $bloques_raw = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "[><]TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS" => ["ID_TIPO_BLOQUE" => "ID"]
     ],
     [
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_PAGINA",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_TIPO_BLOQUE",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ORDEN",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ACTIVO",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ARCHIVADO",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS.NOMBRE(PLANTILLA_NOMBRE)",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS.KEY_TIPO"
     ],
     [
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_INSTANCIA" => $INSTANCIA,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_PAGINA" => $id_pagina,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ARCHIVADO" => 0,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS.ARCHIVADO" => 0,
      "ORDER" => ["TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ORDEN" => "ASC", "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID" => "ASC"]
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     $bloques = [];
     foreach($bloques_raw as $bloque)
     {
      $config_raw = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "*",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "ID_BLOQUE" => $bloque["ID"],
       "ARCHIVADO" => 0,
       "ORDER" => ["ORDEN" => "ASC", "ID" => "ASC"]
      ]);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = "BD-000000000 | ".$error_info[1];
       $mensaje_error = $error_info[2];
       $tipo_error = "CONSULTA SQL";
       return false;
      }
   
      $configuracion = [];
      foreach($config_raw as $config)
      {
       $clave = $config["CLAVE"];
       if($config["TIPO_DATO"] === "number")
       {
        $configuracion[$clave] = (float)$config["VALOR"];
       }
       else if($config["TIPO_DATO"] === "boolean")
       {
        $configuracion[$clave] = $config["VALOR"] === "1" || $config["VALOR"] === "true";
       }
       else
       {
        $configuracion[$clave] = $config["VALOR"];
       }
      }
   
      $bloque["CONFIGURACION"] = $configuracion;
      $bloques[] = $bloque;
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido los bloques correctamente",
      "data" => $bloques
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "GET::/constructor/bloques/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloques");
   
   // ================ CONSTRUCTOR DE PÁGINAS: POST CREAR BLOQUE =================
   $router->map('POST', "$entidad/constructor/bloque/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $json_objeto = file_get_contents("php://input");
    $insert_bloque = json_decode($json_objeto, true);
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_bloque, &$other_returns)
    {
     if(!isset($insert_bloque["ID_PAGINA"]) || !isset($insert_bloque["ID_TIPO_BLOQUE"]))
     {
      $codigo_error = "ERR-000000000 | Campos requeridos faltantes";
      $mensaje_error = "Los campos ID_PAGINA e ID_TIPO_BLOQUE son requeridos";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $id_pagina = (int)$insert_bloque["ID_PAGINA"];
     $id_tipo_bloque = (int)$insert_bloque["ID_TIPO_BLOQUE"];
   
     if($id_pagina <= 0 || $id_tipo_bloque <= 0)
     {
      $codigo_error = "ERR-000000000 | Valores inválidos";
      $mensaje_error = "ID_PAGINA e ID_TIPO_BLOQUE deben ser mayores a 0";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe_pagina = $database->has("TBL_WEBSITE_CONSTRUCTOR_PAGINAS",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_pagina,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_pagina)
     {
      $codigo_error = "ERR-000000000 | Página no encontrada";
      $mensaje_error = "No existe una página con este ID o no está vinculada con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe_tipo = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_tipo_bloque,
      "ACTIVO" => 1,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_tipo)
     {
      $codigo_error = "ERR-000000000 | Tipo de bloque no encontrado";
      $mensaje_error = "No existe un tipo de bloque con este ID o no está activo";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $orden_max = (int)$database->max("TBL_WEBSITE_CONSTRUCTOR_BLOQUES", "ORDEN",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_PAGINA" => $id_pagina,
      "ARCHIVADO" => 0
     ]);
   
     $nuevo_orden = $orden_max + 1;
   
     $data_insert = [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_PAGINA" => $id_pagina,
      "ID_TIPO_BLOQUE" => $id_tipo_bloque,
      "ORDEN" => $nuevo_orden,
      "ACTIVO" => 1,
      "USUARIO_CREACION" => $USUARIO
     ];
   
     $data_insert_result = $database->insert("TBL_WEBSITE_CONSTRUCTOR_BLOQUES", $data_insert);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ". $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $other_returns["count"] = $data_insert_result->rowCount();
     $other_returns["id"] = $database->id();
     $other_returns["inserted"] = $data_insert;
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos insertados correctamente!",
      "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "POST::/constructor/bloque/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo guardar la información",
       "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo guardar la información",
       "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloque_insert");
   
   // ================ CONSTRUCTOR DE PÁGINAS: DELETE ARCHIVAR BLOQUE =================
   $router->map('DELETE', "$entidad/constructor/bloque/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $id = $_REQUEST["id"];
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
     if(!$id || $id <= 0)
     {
      $codigo_error = "ERR-000000000 | ID inválido";
      $mensaje_error = "El ID es requerido y debe ser mayor a 0";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ARCHIVADO" => 0,
      "ID" => $id
     ]);
   
     if(!$existe)
     {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un bloque con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $data_update = $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ARCHIVADO" => 1
     ],
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id
     ]);
   
     $error_info = $database->error();
     if ($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
     [
      "ARCHIVADO" => 1
     ],
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_BLOQUE" => $id
     ]);
   
     $error_info = $database->error();
     if ($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $other_returns["count"] = $data_update->rowCount();
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos eliminados correctamente!",
      "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "DELETE::/constructor/bloque/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo eliminar la información",
       "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo eliminar la información",
       "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloque_delete");
   
   // ================ CONSTRUCTOR DE PÁGINAS: GET CONFIGURACIÓN DE BLOQUE =================
   $router->map('GET', "$entidad/constructor/bloque/config/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $id_bloque = isset($_REQUEST["id_bloque"]) ? (int)$_REQUEST["id_bloque"] : 0;
   
    if($id_bloque <= 0)
    {
     $response = [
      "response" => "error",
      "title" => "Parámetro faltante",
      "message" => "El parámetro 'id_bloque' es requerido y debe ser mayor a 0"
     ];
     print_r(json_encode($response));
     return;
    }
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_bloque, &$configuracion)
    {
     $existe_bloque = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_bloque,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_bloque)
     {
      $codigo_error = "ERR-000000000 | Bloque no encontrado";
      $mensaje_error = "No existe un bloque con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $config_raw = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "*",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_BLOQUE" => $id_bloque,
      "ARCHIVADO" => 0,
      "ORDER" => ["ORDEN" => "ASC", "ID" => "ASC"]
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     $configuracion = [];
     foreach($config_raw as $config)
     {
      $clave = $config["CLAVE"];
      if($config["TIPO_DATO"] === "number")
      {
       $configuracion[$clave] = (float)$config["VALOR"];
      }
      else if($config["TIPO_DATO"] === "boolean")
      {
       $configuracion[$clave] = $config["VALOR"] === "1" || $config["VALOR"] === "true";
      }
      else
      {
       $configuracion[$clave] = $config["VALOR"];
      }
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se ha obtenido la configuración correctamente",
      "data" => $configuracion
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "GET::/constructor/bloque/config/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo obtener la información",
       "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloque_config_get");
   
   // ================ CONSTRUCTOR DE PÁGINAS: POST GUARDAR CONFIGURACIÓN DE BLOQUE =================
   $router->map('POST', "$entidad/constructor/bloque/config/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $json_objeto = file_get_contents("php://input");
    $config_data = json_decode($json_objeto, true);
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$config_data, &$other_returns)
    {
     if(!isset($config_data["ID_BLOQUE"]) || !isset($config_data["configuraciones"]))
     {
      $codigo_error = "ERR-000000000 | Campos requeridos faltantes";
      $mensaje_error = "Los campos ID_BLOQUE y configuraciones son requeridos";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $id_bloque = (int)$config_data["ID_BLOQUE"];
     $configuraciones = $config_data["configuraciones"];
     $claves_a_eliminar = isset($config_data["claves_a_eliminar"]) && is_array($config_data["claves_a_eliminar"]) ? $config_data["claves_a_eliminar"] : [];
   
     if($id_bloque <= 0)
     {
      $codigo_error = "ERR-000000000 | ID inválido";
      $mensaje_error = "ID_BLOQUE debe ser mayor a 0";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     if(!is_array($configuraciones))
     {
      $codigo_error = "ERR-000000000 | Formato inválido";
      $mensaje_error = "El campo configuraciones debe ser un objeto/array";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe_bloque = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_bloque,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_bloque)
     {
      $codigo_error = "ERR-000000000 | Bloque no encontrado";
      $mensaje_error = "No existe un bloque con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $tipos_dato_map = [
      "string" => "text",
      "number" => "number",
      "boolean" => "boolean"
     ];
   
     $other_returns["inserted"] = 0;
     $other_returns["updated"] = 0;
     $other_returns["archived"] = 0;
   
     foreach($configuraciones as $clave => $valor)
     {
      $clave_clean = trim((string)$clave);
      if($clave_clean === '') continue;

      if($valor === null || $valor === 'null' || $valor === 'undefined' || (is_string($valor) && trim($valor) === ''))
      {
       continue;
      }
   
      $tipo_dato = "text";
      if(is_numeric($valor))
      {
       $tipo_dato = "number";
      }
      else if(is_bool($valor))
      {
       $tipo_dato = "boolean";
       $valor = $valor ? "1" : "0";
      }
      else
      {
       $valor = (string)$valor;
      }
   
      $config_existente = $database->get("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "*",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "ID_BLOQUE" => $id_bloque,
       "CLAVE" => $clave_clean,
       "ARCHIVADO" => 0
      ]);
   
      if($config_existente)
      {
       $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
       [
        "VALOR" => $valor,
        "TIPO_DATO" => $tipo_dato,
        "USUARIO_ACTUALIZACION" => $USUARIO
       ],
       [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_BLOQUE" => $id_bloque,
        "CLAVE" => $clave_clean
       ]);
   
       $error_info = $database->error();
       if($error_info[2])
       {
        $codigo_error = "BD-000000000 | ". $error_info[1];
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";
        return false;
       }
   
       $other_returns["updated"]++;
      }
      else
      {
       $orden_max = (int)$database->max("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "ORDEN",
       [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_BLOQUE" => $id_bloque
       ]);
   
       $database->insert("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
       [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_BLOQUE" => $id_bloque,
        "CLAVE" => $clave_clean,
        "VALOR" => $valor,
        "TIPO_DATO" => $tipo_dato,
        "ORDEN" => $orden_max + 1,
        "USUARIO_CREACION" => $USUARIO
       ]);
   
       $error_info = $database->error();
       if($error_info[2])
       {
        $codigo_error = "BD-000000000 | ". $error_info[1];
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";
        return false;
       }
   
       $other_returns["inserted"]++;
      }
     }
   
     if(!empty($claves_a_eliminar))
     {
      foreach($claves_a_eliminar as $clave_eliminar)
      {
       $clave_clean = trim((string)$clave_eliminar);
       if($clave_clean === '') continue;

       $existe_config = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
       [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_BLOQUE" => $id_bloque,
        "CLAVE" => $clave_clean,
        "ARCHIVADO" => 0
       ]);
       
       if($existe_config)
       {
        $data_update = $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
        [
         "ARCHIVADO" => 1,
         "USUARIO_ACTUALIZACION" => $USUARIO
        ],
        [
         "ID_INSTANCIA" => $INSTANCIA,
         "ID_BLOQUE" => $id_bloque,
         "CLAVE" => $clave_clean,
         "ARCHIVADO" => 0
        ]);
       
        $error_info = $database->error();
        if($error_info[2])
        {
         $codigo_error = "BD-000000000 | ". $error_info[1];
         $mensaje_error = $error_info[2];
         $tipo_error = "CONSULTA SQL";
         return false;
        }
       
        if($data_update->rowCount() > 0)
        {
         $other_returns["archived"]++;
        }
       }
      }
     }
   
     $config_existentes_bd = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "CLAVE",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_BLOQUE" => $id_bloque,
      "ARCHIVADO" => 0
     ]);
   
     $claves_enviadas = array_keys($configuraciones);
     foreach($config_existentes_bd as $config_bd)
     {
      $clave_bd = $config_bd["CLAVE"];
      if(!in_array($clave_bd, $claves_enviadas))
      {
       $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
       [
        "ARCHIVADO" => 1,
        "USUARIO_ACTUALIZACION" => $USUARIO
       ],
       [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_BLOQUE" => $id_bloque,
        "CLAVE" => $clave_bd
       ]);
   
       $error_info = $database->error();
       if($error_info[2])
       {
        $codigo_error = "BD-000000000 | ". $error_info[1];
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";
        return false;
       }
   
       $other_returns["archived"]++;
      }
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos guardados correctamente!",
      "message" => "Se ha guardado la configuración correctamente (Insertados: ".$other_returns["inserted"].", Actualizados: ".$other_returns["updated"].", Archivados: ".$other_returns["archived"].")",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "POST::/constructor/bloque/config/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo guardar la información",
       "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo guardar la información",
       "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloque_config_post");
   
   // ================ CONSTRUCTOR DE PÁGINAS: PUT REORDENAR BLOQUES =================
   $router->map('PUT', "$entidad/constructor/bloques/reordenar/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $json_objeto = file_get_contents("php://input");
    $reorden_data = json_decode($json_objeto, true);
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$reorden_data, &$other_returns)
    {
     if(!isset($reorden_data["ID_PAGINA"]) || !isset($reorden_data["bloques"]))
     {
      $codigo_error = "ERR-000000000 | Campos requeridos faltantes";
      $mensaje_error = "Los campos ID_PAGINA y bloques son requeridos";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $id_pagina = (int)$reorden_data["ID_PAGINA"];
     $bloques = $reorden_data["bloques"];
   
     if($id_pagina <= 0)
     {
      $codigo_error = "ERR-000000000 | ID inválido";
      $mensaje_error = "ID_PAGINA debe ser mayor a 0";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     if(!is_array($bloques))
     {
      $codigo_error = "ERR-000000000 | Formato inválido";
      $mensaje_error = "El campo bloques debe ser un array";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe_pagina = $database->has("TBL_WEBSITE_CONSTRUCTOR_PAGINAS",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id_pagina,
      "ARCHIVADO" => 0
     ]);
   
     if(!$existe_pagina)
     {
      $codigo_error = "ERR-000000000 | Página no encontrada";
      $mensaje_error = "No existe una página con este ID o no está vinculada con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $other_returns["updated"] = 0;
   
     foreach($bloques as $bloque_item)
     {
      if(!isset($bloque_item["ID"]) || !isset($bloque_item["ORDEN"]))
      {
       continue;
      }
   
      $id_bloque = (int)$bloque_item["ID"];
      $nuevo_orden = (int)$bloque_item["ORDEN"];
   
      if($id_bloque <= 0) continue;
   
      $existe_bloque = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "ID_PAGINA" => $id_pagina,
       "ID" => $id_bloque,
       "ARCHIVADO" => 0
      ]);
   
      if(!$existe_bloque) continue;
   
      $data_update = $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
      [
       "ORDEN" => $nuevo_orden,
       "USUARIO_ACTUALIZACION" => $USUARIO
      ],
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "ID_PAGINA" => $id_pagina,
       "ID" => $id_bloque
      ]);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = "BD-000000000 | ". $error_info[1];
       $mensaje_error = $error_info[2];
       $tipo_error = "CONSULTA SQL";
       $other_returns["query"] = $database->last();
       return false;
      }
   
      $other_returns["updated"] += $data_update->rowCount();
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) actualizado ".$other_returns["updated"]." registro(s)",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "PUT::/constructor/bloques/reordenar/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloques_reordenar");
   
   // ================ CONSTRUCTOR DE PÁGINAS: PUT ACTUALIZAR PÁGINA =================
   $router->map('PUT', "$entidad/constructor/pagina/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $json_objeto = file_get_contents("php://input");
    $update_pagina = json_decode($json_objeto, true);
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_pagina, &$other_returns)
    {
     if(!isset($update_pagina["ID"]))
     {
      $codigo_error = "ERR-000000000 | Falta campo ID";
      $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $existe = $database->has("TBL_WEBSITE_CONSTRUCTOR_PAGINAS",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ARCHIVADO" => 0,
      "ID" => $update_pagina["ID"]
     ]);
   
     if(!$existe)
     {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe una página con este ID o no está vinculada con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $set = [];
     if(isset($update_pagina["NOMBRE"])) $set["NOMBRE"] = $update_pagina["NOMBRE"];
     if(isset($update_pagina["ESTADO"])) $set["ESTADO"] = $update_pagina["ESTADO"];
     if(isset($update_pagina["META_TITULO"])) $set["META_TITULO"] = $update_pagina["META_TITULO"];
     if(isset($update_pagina["META_DESCRIPCION"])) $set["META_DESCRIPCION"] = $update_pagina["META_DESCRIPCION"];
     $set["USUARIO_ACTUALIZACION"] = $USUARIO;
   
     if(empty($set))
     {
      $codigo_error = "ERR-000000000 | Sin campos para actualizar";
      $mensaje_error = "No se proporcionaron campos válidos para actualizar";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $data_update = $database->update("TBL_WEBSITE_CONSTRUCTOR_PAGINAS",
     $set,
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ARCHIVADO" => 0,
      "ID" => $update_pagina["ID"]
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ". $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $other_returns["count"] = $data_update->rowCount();
     $other_returns["updated"] = $set;
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) actualizado ".$other_returns["count"]." registro(s)",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "PUT::/constructor/pagina/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_pagina_update");

   // ================ CONSTRUCTOR DE PÁGINAS: PUT DESARCHIVAR BLOQUE =================
$router->map('PUT', "$entidad/constructor/bloque/desarchivar/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $id = isset($_REQUEST["id"]) ? (int)$_REQUEST["id"] : 0;
   
    if($id <= 0)
    {
     $response = [
      "response" => "error",
      "title" => "Parámetro faltante",
      "message" => "El parámetro 'id' es requerido y debe ser mayor a 0"
     ];
     print_r(json_encode($response));
     return;
    }
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
     $existe = $database->has("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ARCHIVADO" => 1,
      "ID" => $id
     ]);
   
     if(!$existe)
     {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un bloque archivado con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $data_update = $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "ARCHIVADO" => 0
     ],
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID" => $id
     ]);
   
     $error_info = $database->error();
     if ($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $database->update("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG",
     [
      "ARCHIVADO" => 0
     ],
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_BLOQUE" => $id
     ]);
   
     $error_info = $database->error();
     if ($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
     }
   
     $other_returns["count"] = $data_update->rowCount();
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) desarchivado ".$other_returns["count"]." registro(s)",
      "data" => $other_returns
     ];
    }
    else
    {
     $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
     {
      $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "TIPO" => $tipo_error,
       "CODIGO" => $codigo_error,
       "DESCRIPCION" => $mensaje_error,
       "RUTA_SERVICIO" => "PUT::/constructor/bloque/desarchivar/",
       "UBICACION_ARCHIVO" => "website.php",
       "USUARIO_INCIDENCIA" => $USUARIO
      ]);
   
      $error_info = $database->error();
      if ($error_info[2])
      {
       $codigo_error = $error_info[1];
       $mensaje_error = $error_info[2];
       return false;
      }
   
      $id_error = $database->id();
      return true;
     },true);
   
     if($respuesta_log_errores)
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
      ];
     }
     else
     {
      $response = [
       "response" => "error",
       "title" => "No se pudo actualizar la información",
       "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
     }
    }
   
    print_r(json_encode($response));
   }, $entidad."_constructor_bloque_desarchivar");
?>