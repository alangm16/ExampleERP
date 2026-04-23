<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsm;
/*
 * endpoint: GET /private/nodum-ventas-sitio/listar/
 * output:  JSON con los registros de TBL_NODUM_VENTAS_SITIO
 */

$entidad = "private/nodum-estadistica";






/*
 * endpoint: GET /ventas/obtener_resumen/
 * output:  objeto JSON con totales y agrupaciones por día o mes
 *
 * Parámetros (opcionales):
 *  - fecha_inicio=YYYY-MM-DD
 *  - fecha_fin=YYYY-MM-DD
 *  - tipo_envio=pickup|envio
 *  - cupon=<nombre_del_cupon>
 */

 $router->map('GET', "$entidad/obtener_resumen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $objeto        = [];

    // ---------- Utilidades ----------
    $validaFecha = function($f){
        if(!$f) return true;
        $d = DateTime::createFromFormat('Y-m-d', $f);
        return $d && $d->format('Y-m-d') === $f;
    };

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, $INSTANCIA, $USUARIO, $validaFecha)
    {
        // --------- Parámetros ----------
        $fecha_inicio = isset($_REQUEST['fecha_inicio']) ? trim($_REQUEST['fecha_inicio']) : null;  // YYYY-MM-DD
        $fecha_fin    = isset($_REQUEST['fecha_fin'])    ? trim($_REQUEST['fecha_fin'])    : null;  // YYYY-MM-DD
        $tipo_envio   = isset($_REQUEST['tipo_envio'])   ? mb_strtolower(trim($_REQUEST['tipo_envio'])) : null; // pickup|envio
        $cupon_nombre = isset($_REQUEST['cupon'])        ? trim($_REQUEST['cupon']) : null; // nombre del cupón
        $producto     = isset($_REQUEST['producto'])     ? trim($_REQUEST['producto']) : null; // ID o nombre de producto

        // Validación de fechas
        if (!$validaFecha($fecha_inicio) || !$validaFecha($fecha_fin)) {
            $tipo_error    = "VALIDACION";
            $codigo_error  = "NDC-000006";
            $mensaje_error = "Formato de fecha inválido. Use YYYY-MM-DD.";
            return false;
        }

        // Si viene solo una fecha, usar rango de 1 día
        if ($fecha_inicio && !$fecha_fin)    $fecha_fin    = $fecha_inicio;
        if ($fecha_fin    && !$fecha_inicio) $fecha_inicio = $fecha_fin;

        // LIKE para tipo de envío
        $tipo_envio_like = null;
        if ($tipo_envio) {
            if (in_array($tipo_envio, ['PICKUP','ENVÍO','envío'])) {
                $tipo_envio_like = $tipo_envio;
            } else {
                $tipo_envio_like = $tipo_envio; // patrón libre
            }
        }

        // Estados permitidos
        $allowedStatuses = ['PREPARANDO','ENTREGADO','ENVIADO'];

        // --------- Config base ----------
        $tablaPedidos = "TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)";
        $campoFecha   = "ps.FECHA_CREACION";

        $isProducto = ($producto !== null && $producto !== '');

        // --------- WHERE común ----------
        $whereBase = [
            "AND" => [
                "ps.ID_INSTANCIA" => $INSTANCIA,
                "ps.ARCHIVADO"    => 0,
                "ps.ESTATUS"      => $allowedStatuses,
            ],
        ];

        if ($tipo_envio_like) {
            $whereBase["AND"]["ps.TIPO[~]"] = $tipo_envio_like;
        }

        if ($fecha_inicio && $fecha_fin) {
            $whereBase["AND"]["{$campoFecha}[>=]"] = $fecha_inicio . " 00:00:00";
            $whereBase["AND"]["{$campoFecha}[<=]"] = $fecha_fin   . " 23:59:59";
        }

        // --------- SIN producto: totales por pedido ---------
        if (!$isProducto) {
            $joins = [
                "[>]TBL_NODUM_VENTAS_CARRITO(c)"   => ["ps.ID_CARRITO" => "ID"],
                "[>]TBL_NODUM_VENTAS_CUPONES(cu)"  => ["c.ID_CUPON"    => "ID"],
            ];

            $where = $whereBase;
            if ($cupon_nombre) {
                $where["AND"]["cu.CUPON"] = $cupon_nombre;
            }
            $where["ORDER"] = [$campoFecha => "ASC"];

            $rows = $database->select(
                $tablaPedidos,
                $joins,
                [
                    "ps.ID",
                    "ps.NOTAS",
                    "ps.FECHA_CREACION",
                    "ps.ID_CARRITO",
                    "c.ID_CUPON"
                ],
                $where
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // ---------- CAMBIO: precalcular descuentos por carrito (SUM(MONTO_DESCUENTO)) ----------
            $carritosConCupon = [];
            foreach ($rows as $r) {
                if (!empty($r["ID_CUPON"]) && !empty($r["ID_CARRITO"])) {
                    $carritosConCupon[] = (int)$r["ID_CARRITO"];
                }
            }
            $carritosConCupon = array_values(array_unique($carritosConCupon));

            $descuentoCarrito = [];
            if (!empty($carritosConCupon)) {
                $descRows = $database->select(
                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                    [
                        "ID_CARRITO",
                        "descuento" => \Medoo\Medoo::raw("SUM(IFNULL(MONTO_DESCUENTO,0))")
                    ],
                    [
                        "ID_CARRITO" => $carritosConCupon,
                        "ARCHIVADO"  => 0,
                        "GROUP"      => "ID_CARRITO"
                    ]
                );

                $err = $database->error();
                if ($err[2]) {
                    $tipo_error    = "CONSULTA SQL";
                    $codigo_error  = "SQL|".$err[1];
                    $mensaje_error = $err[2];
                    return false;
                }

                foreach ($descRows as $d) {
                    $descuentoCarrito[(int)$d["ID_CARRITO"]] = (float)$d["descuento"];
                }
            }
           

            $agruparPorDia = ($fecha_inicio && $fecha_fin);

            $total_pedidos = 0;
            $total_ventas  = 0.0;
            $total_ventas_cupones = 0.0;

            $buckets = []; 
            $carritosYaSumados = []; 

            foreach ($rows as $r) {
                $fecha = substr($r["FECHA_CREACION"], 0, 10);
                $clave = $agruparPorDia ? $fecha : substr($fecha, 0, 7);

                $importe = round((float)$r["NOTAS"], 2);

                if (!isset($buckets[$clave])) $buckets[$clave] = 0.0;
                $buckets[$clave] += $importe;

                $total_pedidos += 1;
                $total_ventas  += $importe;

                // ---------- CAMBIO: sumar el descuento real de ese carrito (si tiene cupón) ----------
                if (!empty($r["ID_CUPON"])) {
                    $cid = (int)$r["ID_CARRITO"];
                    if (empty($carritosYaSumados[$cid])) {
                        $total_ventas_cupones += round((float)($descuentoCarrito[$cid] ?? 0), 2);
                        $carritosYaSumados[$cid] = true;
                    }
                }
                // (ANTES sumabas el importe; eso ya NO)
            }

            ksort($buckets, SORT_STRING);

            $detalle = [];
            foreach ($buckets as $periodo => $importe) {
                $detalle[] = [
                    "periodo"      => $periodo,
                    "total_ventas" => round($importe, 2),
                ];
            }

            $objeto = [
                "resumen" => [
                    "total_pedidos"        => (int)$total_pedidos,
                    "total_ventas"         => round($total_ventas, 2),
                    "total_ventas_cupones" => round($total_ventas_cupones, 2), // CAMBIO
                ],
                "detalle" => $detalle
            ];

            return true;
        }

        // --------- CON producto: totales por producto ---------
        $joinsP = [
            "[>]TBL_NODUM_VENTAS_CARRITO(c)"            => ["ps.ID_CARRITO" => "ID"],
            "[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO(cp)"  => ["c.ID"          => "ID_CARRITO"],
            "[>]TBL_NODUM_VENTAS_CUPONES(cu)"           => ["c.ID_CUPON"    => "ID"],
        ];

        $whereP = $whereBase;
        $whereP["AND"]["cp.ARCHIVADO"] = 0;

        if ($cupon_nombre) {
            $whereP["AND"]["cu.CUPON"] = $cupon_nombre;
        }

        // Filtro por producto: ID (numérico) o por nombre
        if (preg_match('/^\d+$/', $producto)) {
            $whereP["AND"]["cp.ID_PRODUCTO"] = (int)$producto;
        } else {
            $whereP["AND"]["cp.NOMBRE_PRODUCTO[~]"] = $producto;
        }

        $whereP["ORDER"] = [$campoFecha => "ASC"];

        $rows = $database->select(
            $tablaPedidos,
            $joinsP,
            [
                "ps.FECHA_CREACION",
                "c.ID_CUPON",
                "c.ID(c_idcarrito)",        
                "cp.ID_PRODUCTO(cp_idprod)",
                "cp.CANTIDAD(cp_cant)",
                "cp.PRECIO_TOTAL(cp_total)",
                "cp.MONTO_DESCUENTO(cp_desc)"   // CAMBIO: traemos el descuento real de la línea
                // "cu.VENTAS_PRODUCTOS(cu_scope)" // (ya no se usa para el cálculo)
            ],
            $whereP
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $agruparPorDia = ($fecha_inicio && $fecha_fin);

        $total_unidades = 0;       
        $total_ventas   = 0.0;        // suma de cp.PRECIO_TOTAL
        $total_ventas_cupones = 0.0;  // CAMBIO: suma de cp.MONTO_DESCUENTO

        $buckets = []; // periodo => total_ventas (del producto)
        $carritos_vistos = [];

        foreach ($rows as $r) {
            $fecha = substr($r["FECHA_CREACION"], 0, 10);
            $clave = $agruparPorDia ? $fecha : substr($fecha, 0, 7);

            $cant    = (float)($r["cp_cant"]  ?? 0);
            $importe = round((float)($r["cp_total"] ?? 0), 2);

            if (!isset($buckets[$clave])) $buckets[$clave] = 0.0;
            $buckets[$clave] += $importe;

            $carritoId = $r["c_idcarrito"] ?? null;
            if ($carritoId !== null && empty($carritos_vistos[$carritoId])) {
                $carritos_vistos[$carritoId] = true;
                $total_unidades += 1; // cuenta 1 por carrito/pedido
            }
            $total_ventas   += $importe;

            // ---------- CAMBIO: si hay cupón, sumar el descuento real de la línea ----------
            if (!empty($r["ID_CUPON"])) {
                $total_ventas_cupones += round((float)($r["cp_desc"] ?? 0), 2);
            }
            // (Se elimina la lógica anterior basada en 'VENTAS_PRODUCTOS')
        }

        ksort($buckets, SORT_STRING);

        $detalle = [];
        foreach ($buckets as $periodo => $importe) {
            $detalle[] = [
                "periodo"      => $periodo,
                "total_ventas" => round($importe, 2),
            ];
        }

        $objeto = [
            "resumen" => [
                "total_pedidos"        => (int)$total_unidades,       // unidades del producto
                "total_ventas"         => round($total_ventas, 2),    // suma de cp.PRECIO_TOTAL
                "total_ventas_cupones" => round($total_ventas_cupones, 2), // CAMBIO
            ],
            "detalle" => $detalle
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title"    => "¡Datos obtenidos correctamente!",
            "message"  => "Se han obtenido los datos correctamente",
            "data"     => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA"      => $INSTANCIA,
                    "TIPO"              => $tipo_error,
                    "CODIGO"            => $codigo_error,
                    "DESCRIPCION"       => $mensaje_error,
                    "RUTA_SERVICIO"     => "GET::/obtener_resumen/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA"=> $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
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
                "title"    =>  "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title"    => "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    echo json_encode($response);
}, $entidad."_obtener_resumen");


$router->map('GET', "$entidad/distribucion_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $objeto        = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, $INSTANCIA, $USUARIO)
    {
        $fecha_inicio = isset($_REQUEST['fecha_inicio']) ? trim($_REQUEST['fecha_inicio']) : null;
        $fecha_fin    = isset($_REQUEST['fecha_fin'])    ? trim($_REQUEST['fecha_fin'])    : null;
        $tipo_envio   = isset($_REQUEST['tipo_envio'])   ? mb_strtolower(trim($_REQUEST['tipo_envio'])) : null;
        $cupon_nombre = isset($_REQUEST['cupon'])        ? trim($_REQUEST['cupon']) : null;
        $producto     = isset($_REQUEST['producto'])     ? trim($_REQUEST['producto']) : null;

        $allowedStatuses = ['PREPARANDO','ENTREGADO','ENVIADO'];

        $whereBase = [
            "AND" => [
                "ps.ID_INSTANCIA" => $INSTANCIA,
                "ps.ARCHIVADO"    => 0,
                "ps.ESTATUS"      => $allowedStatuses,
                "cp.ARCHIVADO"    => 0,
                
            ],
        ];

        if ($tipo_envio) {
            $whereBase["AND"]["ps.TIPO[~]"] = $tipo_envio;
        }

        if ($fecha_inicio && $fecha_fin) {
            $whereBase["AND"]["ps.FECHA_CREACION[>=]"] = $fecha_inicio . " 00:00:00";
            $whereBase["AND"]["ps.FECHA_CREACION[<=]"] = $fecha_fin   . " 23:59:59";
        }

        $joins = [
            "[>]TBL_NODUM_VENTAS_CARRITO(c)"            => ["ps.ID_CARRITO" => "ID"],
            "[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO(cp)"  => ["c.ID"          => "ID_CARRITO"],
            "[>]TBL_NODUM_VENTAS_CUPONES(cu)"           => ["c.ID_CUPON"    => "ID"],
            "[>]TBL_NODUM_INVENTARIO_PRODUCTOS(p)"      => ["cp.ID_PRODUCTO" => "ID"], // JOIN PRODUCTO
        ];

        $where = $whereBase;
        if ($cupon_nombre) {
            $where["AND"]["cu.CUPON"] = $cupon_nombre;
        }
        // Antes del filtro por producto
        // Solo aplicar el filtro por producto si se recibe un parámetro especial (por ejemplo, forzar_producto)
        $aplicar_filtro_producto = isset($_REQUEST['forzar_producto']) && $_REQUEST['forzar_producto'] == '1';
        if ($aplicar_filtro_producto && $producto !== null && $producto !== '') {
            if (preg_match('/^\d+$/', $producto)) {
                $where["AND"]["cp.ID_PRODUCTO"] = (int)$producto;
            } else {
                $where["AND"]["p.NOMBRE_PRODUCTO[~]"] = $producto;
            }
        }

        $rows = $database->select(
            "TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)",
            $joins,
            [
                "p.NOMBRE_PRODUCTO(nombre_producto)",
                "cp.CANTIDAD",
                "cp.PRECIO_TOTAL"
            ],
            $where
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $productos = [];
        foreach ($rows as $r) {
            $nombre = $r["nombre_producto"];
            $cantidad = (float)$r["CANTIDAD"];
            $precio = (float)$r["PRECIO_TOTAL"];

            if (!isset($productos[$nombre])) {
                $productos[$nombre] = [
                    "NOMBRE" => $nombre,
                    "total_vendido" => 0,
                    "cantidad_total" => 0
                ];
            }

            $productos[$nombre]["total_vendido"] += $precio;
            $productos[$nombre]["cantidad_total"] += $cantidad;
        }

        $objeto = array_values($productos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title"    => "¡Datos obtenidos correctamente!",
            "message"  => "Se han obtenido los datos correctamente",
            "data"     => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA"      => $INSTANCIA,
                    "TIPO"              => $tipo_error,
                    "CODIGO"            => $codigo_error,
                    "DESCRIPCION"       => $mensaje_error,
                    "RUTA_SERVICIO"     => "GET::/distribucion_productos/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA"=> $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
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
                "title"    =>  "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title"    => "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    echo json_encode($response);
}, $entidad."_distribucion_productos");

$router->map('GET', "$entidad/impacto_cupones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $objeto        = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, $INSTANCIA, $USUARIO)
    {
        $fecha_inicio = isset($_REQUEST['fecha_inicio']) ? trim($_REQUEST['fecha_inicio']) : null;
        $fecha_fin    = isset($_REQUEST['fecha_fin'])    ? trim($_REQUEST['fecha_fin'])    : null;
        $tipo_envio   = isset($_REQUEST['tipo_envio'])   ? mb_strtolower(trim($_REQUEST['tipo_envio'])) : null;
        $producto     = isset($_REQUEST['producto'])     ? trim($_REQUEST['producto']) : null;

        $allowedStatuses = ['PREPARANDO','ENTREGADO','ENVIADO'];

        // Primero obtener todos los cupones disponibles
        $todos_cupones = $database->select(
            "TBL_NODUM_VENTAS_CUPONES(cu)",
            ["cu.CUPON"],
            [
                "AND" => [
                    "cu.ID_INSTANCIA" => $INSTANCIA,
                    "cu.ARCHIVADO"    => 0
                ],
                "ORDER" => ["cu.CUPON" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Inicializar todos los cupones con 0 usos y 0 ventas
        $cupones = [];
        foreach ($todos_cupones as $cupon) {
            $cupones[$cupon["CUPON"]] = [
                "CODIGO" => $cupon["CUPON"],
                "usos" => 0,
                "total_ventas" => 0
            ];
        }

        // Ahora obtener los datos de uso de cupones (siempre, con o sin filtros)
        $whereBase = [
            "AND" => [
                "ps.ID_INSTANCIA" => $INSTANCIA,
                "ps.ARCHIVADO"    => 0,
                "ps.ESTATUS"      => $allowedStatuses,
            ],
        ];

        if ($tipo_envio) {
            $whereBase["AND"]["ps.TIPO[~]"] = $tipo_envio;
        }

        // Aplicar filtros de fecha solo si están presentes
        if ($fecha_inicio && $fecha_fin) {
            $whereBase["AND"]["ps.FECHA_CREACION[>=]"] = $fecha_inicio . " 00:00:00";
            $whereBase["AND"]["ps.FECHA_CREACION[<=]"] = $fecha_fin   . " 23:59:59";
        }

        $joins = [
            "[>]TBL_NODUM_VENTAS_CARRITO(c)"   => ["ps.ID_CARRITO" => "ID"],
            "[>]TBL_NODUM_VENTAS_CUPONES(cu)"  => ["c.ID_CUPON"    => "ID"],
        ];

        // Si hay filtro de producto, hacer join adicional y filtrar
        if ($producto !== null && $producto !== '') {
            $joins["[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO(cp)"] = ["c.ID" => "ID_CARRITO"];
            if (preg_match('/^\d+$/', $producto)) {
                $whereBase["AND"]["cp.ID_PRODUCTO"] = (int)$producto;

            } else {
                $whereBase["AND"]["cp.NOMBRE_PRODUCTO[~]"] = $producto;
            }
            $whereBase["AND"]["cp.ARCHIVADO"] = 0;
        }

        $where = $whereBase;
        $where["AND"]["c.ID_CUPON[!]"] = null;

        $rows = $database->select(
            "TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)",
            $joins,
            [
                "cu.CUPON",
                "ps.NOTAS"
            ],
            $where
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Actualizar los datos de uso de cupones
        foreach ($rows as $r) {
            $cupon = $r["CUPON"];
            $importe = (float)$r["NOTAS"];

            if (isset($cupones[$cupon])) {
                $cupones[$cupon]["usos"] += 1;
                $cupones[$cupon]["total_ventas"] += $importe;
            }
        }

        $objeto = array_values($cupones);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title"    => "¡Datos obtenidos correctamente!",
            "message"  => "Se han obtenido los datos correctamente",
            "data"     => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA"      => $INSTANCIA,
                    "TIPO"              => $tipo_error,
                    "CODIGO"            => $codigo_error,
                    "DESCRIPCION"       => $mensaje_error,
                    "RUTA_SERVICIO"     => "GET::/impacto_cupones/",
                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
                    "USUARIO_INCIDENCIA"=> $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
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
                "title"    =>  "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title"    => "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    echo json_encode($response);
}, $entidad."_impacto_cupones");

$router->map('GET', "$entidad/filtros/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $data          = [];

    $ok = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$tipo_error,&$data, $INSTANCIA, $USUARIO) {

        // ----------------- PRODUCTOS -----------------
        $productos = $database->select(
            "TBL_NODUM_INVENTARIO_PRODUCTOS(p)",
            [
                "p.ID(id)",
                "p.NOMBRE_PRODUCTO(nombre)"
            ],
            [
                "AND" => [
                    "p.ID_INSTANCIA" => $INSTANCIA,
                    "p.ARCHIVADO"    => 0,
                ],
                "ORDER" => ["p.NOMBRE_PRODUCTO" => "ASC"] // <- FIX
            ]
        );

        $err = $database->error();
        if ($err[2]) {
            $tipo_error    = "CONSULTA SQL";
            $codigo_error  = "PROD|".$err[1];
            $mensaje_error = $err[2];
            return false;
        }

    

        // ----------------- CUPONES -----------------
        $cupones = $database->select(
            "TBL_NODUM_VENTAS_CUPONES(cu)",
            ["cu.CUPON(cupon)"],
            [
                "AND" => [
                    "cu.ID_INSTANCIA" => $INSTANCIA,
                    "cu.ARCHIVADO"    => 0
                ],
                "ORDER" => ["cu.CUPON" => "ASC"]
            ]
        );

        $err = $database->error();
        if ($err[2]) {
            $tipo_error    = "CONSULTA SQL";
            $codigo_error  = "CUP|".$err[1];
            $mensaje_error = $err[2];
            return false;
        }


        // ----------------- TIPOS DE ENVÍO (PEDIDOS SITIO) -----------------
        $rowsTipos = $database->select(
            "TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)",
            ["ps.TIPO(tipo)"],
            [
                "AND" => [
                    "ps.ID_INSTANCIA" => $INSTANCIA,
                    "ps.ARCHIVADO"    => 0,
                ],
                "ORDER" => ["ps.TIPO" => "ASC"]
            ]
        );

        $err = $database->error();
        if ($err[2]) {
            $tipo_error    = "CONSULTA SQL";
            $codigo_error  = "TIPO|".$err[1];
            $mensaje_error = $err[2];
            return false;
        }

        $tipos_envio = [];
        $seenTipo    = [];
        foreach ($rowsTipos as $r) {
            $t = isset($r["tipo"]) ? trim((string)$r["tipo"]) : "";
            if ($t === "" || isset($seenTipo[$t])) continue;
            $seenTipo[$t] = true;
            $tipos_envio[] = $t;
        }

        // ----------------- Resultado -----------------
        $data = [
            "productos"   => $productos,   // [{id, nombre}]
            "cupones"     => $cupones,     // ["CUPON1","CUPON2",...]
            "tipos_envio" => $tipos_envio  // ["pickup","envio",...]
        ];

        return true;
    }, true);

    if ($ok && !$mensaje_error) {
        $response = [
            "response" => "success",
            "title"    => "¡Datos obtenidos correctamente!",
            "message"  => "Catálogos cargados",
            "data"     => $data
        ];
    } else {
        // Log de error
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA"      => $INSTANCIA,
            "TIPO"              => $tipo_error ?: "DESCONOCIDO",
            "CODIGO"            => $codigo_error ?: "N/A",
            "DESCRIPCION"       => $mensaje_error ?: "Error no especificado al obtener catálogos",
            "RUTA_SERVICIO"     => "GET::/filtros/",
            "UBICACION_ARCHIVO" => "nombre_archivo.php",
            "USUARIO_INCIDENCIA"=> $USUARIO ?? null
        ]);
        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title"    => "No se pudo obtener la información",
            "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
        ];
    }

    
   

    echo json_encode($response);
   
}, $entidad."_filtros");

$router->map('GET', "$entidad/exportar_ventas_xlsm/", function() {
    global $database, $INSTANCIA, $USUARIO;

    require_once __DIR__ . '/../../../vendor/autoload.php';

    $fecha_inicio = isset($_REQUEST['fecha_inicio']) ? trim($_REQUEST['fecha_inicio']) : null;
    $fecha_fin    = isset($_REQUEST['fecha_fin'])    ? trim($_REQUEST['fecha_fin'])    : null;
    $tipo_envio   = isset($_REQUEST['tipo_envio'])   ? mb_strtolower(trim($_REQUEST['tipo_envio'])) : null;
    $cupon_nombre = isset($_REQUEST['cupon'])        ? trim($_REQUEST['cupon']) : null;
    $producto     = isset($_REQUEST['producto'])     ? trim($_REQUEST['producto']) : null;

 

    $where = "p.ESTATUS IN ('ENVIADO', 'PREPARANDO', 'ENTREGADO')
              AND p.TIPO IN ('ENVÍO', 'PICKUP')
              AND p.ARCHIVADO = 0
              AND cp.ARCHIVADO = 0
              AND p.ID_INSTANCIA = :id_instancia";
    $params = [':id_instancia' => $INSTANCIA];

    // Si viene solo una fecha, usar rango de 1 día
    if ($fecha_inicio && !$fecha_fin)    $fecha_fin    = $fecha_inicio;
    if ($fecha_fin    && !$fecha_inicio) $fecha_inicio = $fecha_fin;

    if ($fecha_inicio) {
        $where .= " AND p.FECHA_CREACION >= :fecha_inicio";
        $params[':fecha_inicio'] = $fecha_inicio. " 00:00:00";
    }
    if ($fecha_fin) {
        $where .= " AND p.FECHA_CREACION <= :fecha_fin";
        $params[':fecha_fin'] = $fecha_fin . " 23:59:59";
    }
    if ($tipo_envio) {
        $where .= " AND p.TIPO LIKE :tipo_envio";
        $params[':tipo_envio'] = "%$tipo_envio%";
    }
    if ($cupon_nombre) {
        $where .= " AND cup.CUPON = :cupon";
        $params[':cupon'] = $cupon_nombre;
    }
    if ($producto) {
        $where .= " AND inv.NOMBRE_PRODUCTO LIKE :producto";
        $params[':producto'] = "%$producto%";
    }

    $sql = "
           SELECT DISTINCT
                p.FECHA_CREACION AS 'Fecha',
                p.ID AS 'Pedido #',
                p.ESTATUS AS 'Estado',
                p.TIPO AS 'Tipo',
                p.NOMBRE_CLIENTE AS 'Cliente',
                CASE
                    WHEN (SELECT COUNT(*)
                        FROM TBL_NODUM_VENTAS_PEDIDOS_SITIO p2
                        WHERE p2.EMAIL = p.EMAIL
                            AND p2.ID < p.ID
                            AND p2.ESTATUS IN ('ENVIADO', 'PREPARANDO', 'ENTREGADO')) > 0
                    THEN 'returning' ELSE 'new'
                END AS 'Tipo de cliente',
                inv.NOMBRE_PRODUCTO AS 'Producto(s)',
                cp.CANTIDAD AS 'Artículos vendidos',
                (cp.CANTIDAD * inv.PRECIO_REFERENCIA) AS 'Precio sin descuento',
                cp.MONTO_DESCUENTO AS 'Descuento aplicado',
                cp.PRECIO_TOTAL AS 'Precio final',
                /* Ventas netas = precio total de la línea */
                cp.PRECIO_TOTAL AS 'Ventas netas',

                /* === SOLO ESTA COLUMNA CAMBIA, LÓGICA SIMPLE === */
                CASE WHEN COALESCE(cp.MONTO_DESCUENTO, 0) > 0
                    THEN cup.CUPON
                    ELSE ''
                END AS 'Cupón(es)',

                cup.VALOR AS 'Valor cupón',
                cup.TIPO AS 'Tipo cupón',
                cup.MAXIMO_DESCUENTO AS 'Máximo descuento cupón',
                CASE
                    WHEN cup.ID IS NOT NULL AND EXISTS (
                        SELECT 1
                        FROM TBL_NODUM_VENTAS_CUPONES_PRODUCTOS
                        WHERE ID_CUPON = cup.ID
                        AND ID_PRODUCTO = cp.ID_PRODUCTO
                        AND ARCHIVADO = 0
                    ) THEN 'Sí'
                    WHEN cup.ID IS NOT NULL AND NOT EXISTS (
                        SELECT 1
                        FROM TBL_NODUM_VENTAS_CUPONES_PRODUCTOS
                        WHERE ID_CUPON = cup.ID
                        AND ID_PRODUCTO = cp.ID_PRODUCTO
                        AND ARCHIVADO = 0
                    ) THEN 'No (cupón general)'
                    ELSE 'Sin cupón'
                END AS 'Producto asociado al cupón'
            FROM TBL_NODUM_VENTAS_PEDIDOS_SITIO p
            INNER JOIN TBL_NODUM_VENTAS_CARRITO_PRODUCTO cp ON p.ID_CARRITO = cp.ID_CARRITO
            INNER JOIN TBL_NODUM_INVENTARIO_PRODUCTOS inv ON cp.ID_PRODUCTO = inv.ID
            LEFT JOIN TBL_NODUM_VENTAS_CARRITO c ON p.ID_CARRITO = c.ID
            LEFT JOIN TBL_NODUM_VENTAS_CUPONES cup ON c.ID_CUPON = cup.ID
                AND cup.ACTIVO = 1
                AND cup.ARCHIVADO = 0
               
            WHERE $where
            ORDER BY p.FECHA_CREACION ASC;


    ";

    $rows = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Encabezados
    $headers = [
        "Fecha", "Pedido #", "Estado", "Tipo", "Cliente", "Tipo de cliente",
        "Producto(s)", "Artículos vendidos", "Precio sin descuento", "Descuento aplicado", 
        "Precio final", "Ventas netas", "Cupón(es)", "Valor cupón", "Tipo cupón", "Máximo descuento cupón", "Producto asociado al cupón"
    ];
    $sheet->fromArray($headers, NULL, 'A1');

    // Datos
    $rowNum = 2;
    foreach ($rows as $row) {
        $sheet->fromArray(array_values($row), NULL, 'A' . $rowNum);
        $rowNum++;
    }

    // Exportar como .xlsm
    $writer = new Xlsm($spreadsheet);
    header('Content-Type: application/vnd.ms-excel.sheet.macroEnabled.12');
    header('Content-Disposition: attachment;filename="reporte_ventas.xlsm"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}, $entidad . "_exportar_ventas_xlsm");

$router->map('GET', "$entidad/ventas_detalle/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $fecha_inicio = isset($_REQUEST['fecha_inicio']) ? trim($_REQUEST['fecha_inicio']) : null;
    $fecha_fin    = isset($_REQUEST['fecha_fin'])    ? trim($_REQUEST['fecha_fin'])    : null;
    $tipo_envio   = isset($_REQUEST['tipo_envio'])   ? mb_strtolower(trim($_REQUEST['tipo_envio'])) : null;
    $cupon_nombre = isset($_REQUEST['cupon'])        ? trim($_REQUEST['cupon']) : null;
    $producto     = isset($_REQUEST['producto'])     ? trim($_REQUEST['producto']) : null;

    $where = "p.ESTATUS IN ('ENVIADO', 'PREPARANDO', 'ENTREGADO')
              AND p.TIPO IN ('ENVÍO', 'PICKUP')
              AND p.ARCHIVADO = 0
              AND cp.ARCHIVADO = 0
              AND p.ID_INSTANCIA = :id_instancia";
    $params = [':id_instancia' => $INSTANCIA];

    if ($fecha_inicio && !$fecha_fin)    $fecha_fin    = $fecha_inicio;
    if ($fecha_fin    && !$fecha_inicio) $fecha_inicio = $fecha_fin;

    if ($fecha_inicio) {
        $where .= " AND p.FECHA_CREACION >= :fecha_inicio";
        $params[':fecha_inicio'] = $fecha_inicio. " 00:00:00";
    }
    if ($fecha_fin) {
        $where .= " AND p.FECHA_CREACION <= :fecha_fin";
        $params[':fecha_fin'] = $fecha_fin . " 23:59:59";
    }

    if ($tipo_envio) {
        $where .= " AND p.TIPO LIKE :tipo_envio";
        $params[':tipo_envio'] = "%$tipo_envio%";
    }
    if ($cupon_nombre) {
        $where .= " AND cup.CUPON = :cupon";
        $params[':cupon'] = $cupon_nombre;
    }
    if ($producto) {
    $where .= " AND inv.NOMBRE_PRODUCTO = :producto";
    $params[':producto'] = $producto;
}

    $sql = "
/* === Consulta final con variables de usuario (MySQL 5.7+) === */
SELECT
  t.`Fecha`, t.`Pedido #`, CASE WHEN t.rn = 1 THEN t._folio_interno ELSE NULL END AS `Folio interno de factura`, t.`Estado`, t.`Tipo`, t.`Cliente`, t.`Tipo de cliente`,
  t.`Producto(s)`, t.`Artículos vendidos`, t.`Precio sin descuento`,
  t.`Descuento aplicado`, t.`Precio final`, t.`Ventas netas`,
  t.`Cupón(es)`, t.`Valor cupón`, t.`Tipo cupón`, t.`Máximo descuento cupón`,
  CASE WHEN t.rn = 1 THEN t._costo_envio   ELSE NULL END AS `Precio de envio`,
  CASE WHEN t.rn = 1 THEN t._total_carrito ELSE NULL END AS `Total de carrito`
FROM (
  SELECT
      /* === tus columnas originales === */
      p.FECHA_CREACION AS `Fecha`,
      p.ID             AS `Pedido #`,
      p.ESTATUS        AS `Estado`,
      p.TIPO           AS `Tipo`,
      p.NOMBRE_CLIENTE AS `Cliente`,
      CASE
        WHEN (SELECT COUNT(*)
              FROM TBL_NODUM_VENTAS_PEDIDOS_SITIO p2
              WHERE p2.EMAIL = p.EMAIL
                AND p2.ID < p.ID
                AND p2.ESTATUS IN ('ENVIADO','PREPARANDO','ENTREGADO')) > 0
        THEN 'returning' ELSE 'new'
      END AS `Tipo de cliente`,
      inv.NOMBRE_PRODUCTO                   AS `Producto(s)`,
      cp.CANTIDAD                           AS `Artículos vendidos`,
      (cp.CANTIDAD * inv.PRECIO_REFERENCIA) AS `Precio sin descuento`,
      cp.MONTO_DESCUENTO                    AS `Descuento aplicado`,
      cp.PRECIO_TOTAL                       AS `Precio final`,
      cp.PRECIO_TOTAL                       AS `Ventas netas`,

      /* Cupón: solo si hubo descuento */
      CASE WHEN COALESCE(cp.MONTO_DESCUENTO,0) > 0 THEN cup.CUPON ELSE ''   END AS `Cupón(es)`,
      CASE WHEN COALESCE(cp.MONTO_DESCUENTO,0) > 0 THEN cup.VALOR ELSE NULL END AS `Valor cupón`,
      CASE WHEN COALESCE(cp.MONTO_DESCUENTO,0) > 0 THEN cup.TIPO  ELSE NULL END AS `Tipo cupón`,
      CASE WHEN COALESCE(cp.MONTO_DESCUENTO,0) > 0 THEN cup.MAXIMO_DESCUENTO ELSE NULL END AS `Máximo descuento cupón`,

      /* === campos auxiliares para el CASE final === */
      p.COSTO_ENVIO                   AS _costo_envio,
      CAST(p.NOTAS AS DECIMAL(12,2))  AS _total_carrito,
      cp.ID_CARRITO                   AS _carrito,
      cp.FECHA_CREACION               AS _cp_fecha,
      cp.ID                           AS _cp_id,
      CASE WHEN fac.ARCHIVADO = 0 THEN fac.FOLIO_FACTURA ELSE '' END AS _folio_interno,

      /* === numeración por carrito con variables (después del WHERE) === */
      @rn := IF(@prev_car = cp.ID_CARRITO, @rn + 1, 1) AS rn,
      @prev_car := cp.ID_CARRITO                       AS _set_prev

  FROM (SELECT @rn := 0, @prev_car := NULL) vars,
       TBL_NODUM_VENTAS_PEDIDOS_SITIO p
  JOIN TBL_NODUM_VENTAS_CARRITO_PRODUCTO cp
       ON p.ID_CARRITO = cp.ID_CARRITO
  JOIN TBL_NODUM_INVENTARIO_PRODUCTOS inv
       ON cp.ID_PRODUCTO = inv.ID
  LEFT JOIN TBL_NODUM_VENTAS_CARRITO c
       ON p.ID_CARRITO = c.ID
  LEFT JOIN TBL_NODUM_VENTAS_CUPONES cup
       ON c.ID_CUPON = cup.ID
      AND cup.ACTIVO = 1
      AND cup.ARCHIVADO = 0
  LEFT JOIN TBL_NODUM_FACTURACION_FACTURA fac
       ON p.ID = fac.ID_PEDIDO
  /* Aquí mantienes exactamente tu filtro, incluido el de producto */
  WHERE $where
  /* MUY IMPORTANTE: ordena por carrito y por el criterio de primera fila */
  ORDER BY cp.ID_CARRITO, cp.FECHA_CREACION ASC, cp.ID ASC
) AS t
/* orden final de salida */
ORDER BY t.`Pedido #` ASC, t._cp_fecha ASC, t._cp_id ASC;

    ";

    try {
        $rows = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        $totales = [
        'ventas_netas'   => 0.0,
        'precio_envio'   => 0.0,
        'total_carrito'  => 0.0,
        ];

        foreach ($rows as $r) {
            // Si vienen como string, forzamos a float; NULL => 0
            $ventas     = isset($r['Ventas netas'])   ? (float)$r['Ventas netas']   : 0.0;
            $envio      = isset($r['Precio de envio'])? (float)$r['Precio de envio']: 0.0;
            $totalCart  = isset($r['Total de carrito'])? (float)$r['Total de carrito']: 0.0;

            $totales['ventas_netas']  += $ventas;
            $totales['precio_envio']  += $envio;
            $totales['total_carrito'] += $totalCart;
        }

        // Redondea a 2 decimales
   






        $response = [
            "response" => "success",
            "data" => $rows,
            "totales" => $totales
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => $e->getMessage()
        ];
    }
    echo json_encode($response);
}, $entidad . "_ventas_detalle");

?>

