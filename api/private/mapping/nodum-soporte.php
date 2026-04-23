<?php
// =============== RUTA DE SERVICIOS ================

$entidad = "private/nodum/soporte";

// AQUÍ DEBEN DEJARSE LOS ÚLTIMOS CÓDIGOS DE ERROR USADOS. SERÁ UN NÚMERO ÚNICO POR ARCHIVO DE API 
// SOP-000014 -- Para validaciones generales
// BDS-000031 | -- Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

/* ************************************************************************************************** */
/* *********************** Servicios para traer información de una instancia a otra ***************** */
/* ************************************************************************************************** */

// ================ PROCESO: Mudanza de blogs de una instancia a otra================= 
$router->map( 'POST', "$entidad/instancia/mudar_datos/blogs/" , function(){
    global $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    $id_instancia_origen = $datos["ID_INSTANCIA_ORIGEN"];
    $id_instancia_destino = $datos["ID_INSTANCIA_DESTINO"];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$datos, $INSTANCIA, $USUARIO, &$id_instancia_origen, &$id_instancia_destino) 
    {
        // LISTA DE CATEGORÍAS BLOGS
            $categorias_blogs = $database->select(   "TBL_BLOG_CATEGORIAS",
                                                        [
                                                            "ID(ID_ANTERIOR)",
                                                            "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                            "CATEGORIA",
                                                            "ORDEN_CATEGORIA",
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $id_instancia_origen
                                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000016 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            foreach ($categorias_blogs as $index => $categoria) 
            {
                $categoria_insertar = array(
                                            "ID_INSTANCIA" => $categoria["ID_INSTANCIA"], 
                                            "CATEGORIA" => $categoria["CATEGORIA"],
                                            "ORDEN_CATEGORIA" => $categoria["ORDEN_CATEGORIA"],
                );

                $database->insert('TBL_BLOG_CATEGORIAS', $categoria_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000017 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $categorias_blogs[$index]['ID_NUEVO'] = $database->id();
            }


        // LISTA DE ARTÍCULOS BLOGS
            $articulos = $database->select(   "TBL_BLOG_ARTICULOS",
                                                    [
                                                        "ID(ID_ANTERIOR)",
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                        "CATEGORIA",
                                                        "TITULO_ARTICULO",
                                                        "RESUMEN",
                                                        "AUTOR_ARTICULO",
                                                        "IMAGEN",
                                                        "IMAGEN_M",
                                                        "IMAGEN_S",
                                                        "CAPTION_IMAGEN", 
                                                        "ALT_IMAGEN",
                                                        "LINK_IMAGEN",
                                                        "PERMALINK",
                                                        "ETIQUETAS",
                                                        "STATUS",
                                                        "ARCHIVADO",
                                                        "ACTIVO",
                                                        "FECHA_PUBLICACION",
                                                        "USUARIO_CREACION",
                                                        "USUARIO_ACTUALIZACION",
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $id_instancia_origen
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($articulos as $index => $articulo) 
            {
                $articulo_insertar = array(
                            "ID_INSTANCIA" => $articulo["ID_INSTANCIA"],
                            "CATEGORIA" => $articulo["CATEGORIA"],
                            "TITULO_ARTICULO" => $articulo["TITULO_ARTICULO"],
                            "RESUMEN" => $articulo["RESUMEN"],
                            "AUTOR_ARTICULO" => $articulo["AUTOR_ARTICULO"],
                            "IMAGEN" => $articulo["IMAGEN"],
                            "IMAGEN_M" => $articulo["IMAGEN_M"],
                            "IMAGEN_S" => $articulo["IMAGEN_S"],
                            "CAPTION_IMAGEN" => $articulo["CAPTION_IMAGEN"],
                            "ALT_IMAGEN" => $articulo["ALT_IMAGEN"],
                            "LINK_IMAGEN" => $articulo["LINK_IMAGEN"],
                            "PERMALINK" => $articulo["PERMALINK"],
                            "ETIQUETAS" => $articulo["ETIQUETAS"],
                            "STATUS" => $articulo["STATUS"],
                            "ARCHIVADO" => $articulo["ARCHIVADO"],
                            "ACTIVO" => $articulo["ACTIVO"],
                            "FECHA_PUBLICACION" => $articulo["FECHA_PUBLICACION"],
                            "USUARIO_CREACION" => $articulo["USUARIO_CREACION"],
                            "USUARIO_ACTUALIZACION" => $articulo["USUARIO_ACTUALIZACION"],
                );

                $database->insert('TBL_BLOG_ARTICULOS', $articulo_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000019 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $articulos[$index]['ID_NUEVO'] = $database->id();
            }

        // LISTA DE ARTICULOS_SECCIONES BLOGS
            $articulos_secciones = $database->select(   "TBL_BLOG_ARTICULO_SECCIONES",
                                                            [
                                                                "ID(ID_ANTERIOR)",
                                                                "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                                "ID_ARTICULO",
                                                                "TIPO",
                                                                "VALUE",
                                                                "ORDEN",
                                                                "ACTIVO",
                                                                "USUARIO_CREACION",
                                                                "USUARIO_ACTUALIZACION",
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $id_instancia_origen
                                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000022 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $IDS_ANTERIORES_ARTICULOS = array_column($articulos, 'ID_ANTERIOR');
            foreach ($articulos_secciones as $index => $articulo_seccion) 
            {
                $indice_articulo = array_search($articulo_seccion["ID_ARTICULO"], $IDS_ANTERIORES_ARTICULOS);
                if ($indice_articulo === false)
                {
                    $codigo_error = "SOP-000012";
                    $mensaje_error = "No se localizó uno de los artículos";
                    $tipo_error = "VALIDACION OPERATIVA";
                    return false;
                }

                $articulo_seccion_insertar = array(
                                                    "ID_INSTANCIA" => $articulo_seccion["ID_INSTANCIA"],
                                                    "ID_ARTICULO" => $articulos[$indice_articulo]['ID_NUEVO'],
                                                    "TIPO" => $articulo_seccion["TIPO"],
                                                    "VALUE" => $articulo_seccion["VALUE"], 
                                                    "ORDEN" => $articulo_seccion["ORDEN"],
                                                    "ACTIVO" => $articulo_seccion["ACTIVO"],
                                                    "USUARIO_CREACION" => $articulo_seccion["USUARIO_CREACION"],
                                                    "USUARIO_ACTUALIZACION" => $articulo_seccion["USUARIO_ACTUALIZACION"],
                );

                $database->insert('TBL_BLOG_ARTICULO_SECCIONES', $articulo_seccion_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000023 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $articulos_secciones[$index]['ID_NUEVO'] = $database->id();
            }
        
        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Blogs clonados correctamente en la nueva instancia!".$mensaje_error,
                        "message" => "La mudanza/clonado de blogs se ha completado correctamente y ha generado una copia de categorías, artículos y secciones independiente para la nueva instancia, es decir, las anteriores no se han modificado"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/instancia/mudar_datos/blogs/",
                                    "UBICACION_ARCHIVO" => "nodum_soporte.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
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
                            "title" =>  "Error en el de clonado de blogs",
                            "message" => "No se pudo concretar la mudanza/clonación de blogs de la instancia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el de clonado de blogs",
                            "message" => "No se pudo concretar la mudanza/clonación de blogs de la instancia <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_mudar_clonar_blogs_a_otra_instancia");