<?php

$entidad = "public/ultra";

// ==================== SINCRONIZADOR DE PRODUCTOS NODUM ===================== 
$router->map('POST', "$entidad/nodum_from_json/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $instancia_nodum = intval(getenv('NODUM_INSTANCIA') ?: '143');

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // ====== Helpers ======
    $norm = function ($s) 
    {
        if ($s === null) return '';
        $sx = preg_replace('/\s+/', ' ', strtoupper(trim((string)$s)));
        return $sx ?? '';
    };
    $restr = function ($x) 
    {
        if ($x === null) return 'NO';
        $sx = strtoupper(trim((string)$x));
        return in_array($sx, ['SI','S','1','TRUE','T'], true) ? 'SI' : 'NO';
    };

    // ====== Validación de entrada ======
    $json_payload = file_get_contents("php://input");
    if ($json_payload === false || $json_payload === '') 
    {
        $response = [
            "response" => "error", 
            "message" => "El cuerpo de la petición está vacío"
        ];
        print_r(json_encode($response));
        die();
    }

    $payload = json_decode($json_payload, true);
    if (!is_array($payload)) 
    {
        $response = [
            "response" => "error", 
            "message" => "El cuerpo debe ser JSON válido"
        ];
        print_r(json_encode($response));
        die();
    }

    // Arrays requeridos
    $productos            = $payload['productos'] ?? null;
    $categorias           = $payload['categorias'] ?? null;
    $caracteristicas      = $payload['caracteristicas'] ?? null;
    $prod_categoria       = $payload['prod_categoria'] ?? null;
    $prod_caracteristicas = $payload['prod_caracteristicas'] ?? null;
    $producto_almacen     = $payload['prod_almacen'] ?? [];
    $producto_lote        = $payload['prod_lote'] ?? [];

    if (!is_array($productos) || !is_array($categorias) || !is_array($caracteristicas)
        || !is_array($prod_categoria) || !is_array($prod_caracteristicas)) 
    {
        $response = [
            "response" => "error", 
            "message" => "Faltan uno o más arrays requeridos: productos, categorias, caracteristicas, prod_categoria, prod_caracteristicas"
        ];
        print_r(json_encode($response));
        die();
    }

    // ====== Métricas ======
    $metrics = [
        "caracteristicas"        => ["inserted" => 0, "updated" => 0],
        "categorias"             => ["inserted" => 0, "updated" => 0],
        "productos"              => ["inserted" => 0, "updated" => 0],
        "producto_categoria"     => ["inserted" => 0, "skipped" => 0],
        "producto_caracteristica"=> ["inserted" => 0, "updated" => 0, "skipped" => 0],
        "producto_almacen"       => ["inserted" => 0, "updated" => 0, "skipped" => 0],
        "producto_lote"          => ["inserted" => 0, "updated" => 0, "skipped" => 0],
    ];

    $respuesta = $database->action(function($database)use(
        $instancia_nodum, 
        $productos, $categorias, $caracteristicas, 
        $prod_categoria, $prod_caracteristicas,
        $producto_almacen,
        $producto_lote,
        $norm, $restr, 
        &$codigo_error, &$mensaje_error, &$tipo_error, 
        &$metrics
    )
    {
        // ---------- UPSERT: CARACTERÍSTICAS ----------
        $ins = 0; $upd = 0;
        foreach ($caracteristicas as $r) 
        {
            $C    = $r["CARACTERISTICA"] ?? null;
            $D    = $r["DESCRIPCION"]    ?? null;
            $arch = isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0;

            $found = $database->get("TBL_NODUM_INVENTARIO_CARACTERISTICAS", ["CLAVE"], 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "CARACTERISTICA" => $C,
                    "DESCRIPCION" => $D
                ]
            );

            if ($found) 
            {
                $database->update("TBL_NODUM_INVENTARIO_CARACTERISTICAS", 
                    [
                        "CARACTERISTICA" => $C,
                        "DESCRIPCION" => $D,
                        "ARCHIVADO" => $arch,
                        "USUARIO_ACTUALIZACION" => "sys"
                        // "FECHA_ACTUALIZACION" => $database->raw("CURRENT_TIMESTAMP")
                    ], 
                    [
                        "CLAVE" => $found["CLAVE"]
                    ]
                );
                $upd++;
            } 
            else 
            {
                $database->insert("TBL_NODUM_INVENTARIO_CARACTERISTICAS", 
                    [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_EXTERNO" => $r["ID_EXTERNO"] ?? null,
                        "CARACTERISTICA" => $C,
                        "DESCRIPCION" => $D,
                        "ARCHIVADO" => $arch,
                        "USUARIO_CREACION" => "sys"
                    ]
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<a>";
                    return false;
                }
                $ins++;
            }
        }
        $metrics["caracteristicas"] = ["inserted" => $ins, "updated" => $upd];

        // Mapa características: (CARACTERISTICA|DESCRIPCION) => CLAVE
        $rows = $database->select("TBL_NODUM_INVENTARIO_CARACTERISTICAS", ["CLAVE","CARACTERISTICA","DESCRIPCION"], 
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "ARCHIVADO[!]" => 1
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2]."<b>";
            return false;
        }
        
        $M_CAR = [];
        foreach ($rows as $row) 
        {
            $M_CAR[$norm($row["CARACTERISTICA"]) . "|" . $norm($row["DESCRIPCION"])] = $row["CLAVE"];
        }

        // ---------- UPSERT: CATEGORÍAS ----------
        $ins = 0; $upd = 0;
        foreach ($categorias as $r) 
        {
            $CIC   = $r["CLAVE_INTERNA_CATEGORIA"] ?? null;
            $found = $database->get("TBL_NODUM_INVENTARIO_CATEGORIA",
                ["ID"], 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "CLAVE_INTERNA_CATEGORIA" => $CIC
                ]
            );

            $set = [
                "NOMBRE_CORTO_CATEGORIA" => $r["NOMBRE_CORTO_CATEGORIA"] ?? null,
                "NOMBRE_LARGO_CATEGORIA" => $r["NOMBRE_LARGO_CATEGORIA"] ?? null,
                "ARCHIVADO" => isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0,
            ];

            if ($found) 
            {
                $set["USUARIO_ACTUALIZACION"] = "sys";
                $database->update("TBL_NODUM_INVENTARIO_CATEGORIA", $set, ["ID" => $found["ID"]]);
                $upd++;
            } 
            else 
            {
                $database->insert("TBL_NODUM_INVENTARIO_CATEGORIA", 
                    array_merge($set, [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_EXTERNO" => $r["ID_EXTERNO"] ?? null,
                        "CLAVE_INTERNA_CATEGORIA" => $CIC,
                        "USUARIO_CREACION" => "sys"
                    ])
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<c>";
                    return false;
                }
                $ins++;
            }
        }
        $metrics["categorias"] = ["inserted" => $ins, "updated" => $upd];

        // Mapas categorías: por clave interna y por nombre largo
        $rows = $database->select("TBL_NODUM_INVENTARIO_CATEGORIA", 
            ["ID","CLAVE_INTERNA_CATEGORIA","NOMBRE_LARGO_CATEGORIA"], 
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "ARCHIVADO[!]" => 1
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2]."<d>";
            return false;
        }
        
        $M_CAT_CLAVE = []; 
        $M_CAT_LARGO = [];
        foreach ($rows as $row) 
        {
            if (!empty($row["CLAVE_INTERNA_CATEGORIA"])) 
            {
                $M_CAT_CLAVE[$norm($row["CLAVE_INTERNA_CATEGORIA"])] = $row["ID"];
            }
            if (!empty($row["NOMBRE_LARGO_CATEGORIA"])) 
            {
                $M_CAT_LARGO[$norm($row["NOMBRE_LARGO_CATEGORIA"])] = $row["ID"];
            }
        }

        // ---------- UPSERT: PRODUCTOS ----------
        $ins = 0; $upd = 0;
        foreach ($productos as $r) 
        {
            $SKU = $r["SKU"] ?? null;

            $found = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS",
                ["ID"], 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "SKU" => $SKU
                ]
            );

            $PERMITE = isset($r["PERMITE_PICKUP"]) ? (int)$r["PERMITE_PICKUP"] : 0;
            $RESTR   = $restr($r["RESTRINGIDO"] ?? null);
            $AGOTADO = isset($r["PRODUCTO_AGOTADO"]) ? (int)$r["PRODUCTO_AGOTADO"] : 0;
            $ARCH    = isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0;

            $set = [
                "NOMBRE_PRODUCTO"    => $r["NOMBRE_PRODUCTO"] ?? null,
                "ID_PROVEEDOR"       => $r["ID_PROVEEDOR"] ?? null,
                "UNIDAD_MEDIDA"      => $r["UNIDAD_MEDIDA"] ?? null,
                "DESCRIPCION"        => $r["DESCRIPCION"] ?? null,
                "COSTO_REFERENCIA"   => $r["COSTO_REFERENCIA"] ?? null,
                "PESO_KG"            => $r["PESO_KG"] ?? null,
                "ALTO_CM"            => $r["ALTO_CM"] ?? null,
                "ANCHO_CM"           => $r["ANCHO_CM"] ?? null,
                "LARGO_CM"           => $r["LARGO_CM"] ?? null,
                "TIPO"               => $r["TIPO"] ?? null,
                "PERMITE_PICKUP"     => $PERMITE,
                "RESTRINGIDO"        => $RESTR,
                "PRODUCTO_AGOTADO"   => $AGOTADO,
                "ARCHIVADO"          => $ARCH
            ];

            if ($found) 
            {
                $set["USUARIO_ACTUALIZACION"] = "sys";
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS", 
                    $set, 
                    [
                        "ID" => $found["ID"],
                        "ID_INSTANCIA" => $instancia_nodum
                    ]
                );
                $upd++;
            } 
            else 
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS", 
                    array_merge($set, [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_EXTERNO"   => $r["ID_EXTERNO"] ?? null,
                        "ID_PROVEEDOR" => $r["ID_PROVEEDOR"] ?? null,
                        "SKU"          => $SKU,
                        "PUBLICAR"     => 1,
                        "USUARIO_CREACION" => "sys"
                    ])
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<e>";
                    return false;
                }
                $ins++;
            }
        }
        $metrics["productos"] = ["inserted" => $ins, "updated" => $upd];

        // Map productos: SKU => ID
        $rows = $database->select("TBL_NODUM_INVENTARIO_PRODUCTOS",
            ["ID","SKU"], 
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "ARCHIVADO[!]" => 1
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2]."<f>";
            return false;
        }
        
        $M_PROD = [];
        foreach ($rows as $row) 
        {
            $M_PROD[$norm($row["SKU"])] = $row["ID"];
        }

        // ---------- UPSERT: PRODUCTO–ALMACÉN ----------
        $ins = 0; $upd = 0; $sk = 0;
        foreach ($producto_almacen as $r) 
        {
            $sku = $r["SKU"] ?? "";
            $pid = $M_PROD[$norm($sku)] ?? null;
            if (!$pid) { 
                $sk++; continue;
            }

            $id_almacen = isset($r["ID_ALMACEN"]) ? (int)$r["ID_ALMACEN"] : 3;
            $arch = isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0;

            $costo_ref = isset($r["COSTO_REFERENCIA"]) ? $r["COSTO_REFERENCIA"] : null;
            $exist = isset($r["EXISTENCIAS"]) ? $r["EXISTENCIAS"] : null;

            if ($exist !== null) {
                $exist = is_numeric($exist) ? 0 + $exist : null;
            }

            $found = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "ID"
                ],
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ID_PRODUCTO"  => $pid,
                    "ID_ALMACEN"   => $id_almacen
                ]
            );

            if ($found) 
            {
                $set = [
                    "COSTO_REFERENCIA"       => $costo_ref,
                    "EXISTENCIAS"            => $exist,
                    "ARCHIVADO"              => $arch,
                    "USUARIO_ACTUALIZACION"  => "sys",
                ];
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", $set, ["ID" => $found["ID"]]);

                $error_info = $database->error();
                if ($error_info[2]) { 
                    $codigo_error = $error_info[1]; 
                    $mensaje_error = $error_info[2]."<i>"; 
                    return false; 
                }
                $upd++;
            } 
            else 
            {
                $insData = [
                    "ID_INSTANCIA"      => $instancia_nodum,
                    "ID_PRODUCTO"       => $pid,
                    "ID_ALMACEN"        => $id_almacen,
                    "COSTO_REFERENCIA"  => $costo_ref,
                    "EXISTENCIAS"       => $exist,
                    "ARCHIVADO"         => $arch,
                    "USUARIO_CREACION"  => "sys"
                ];
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", $insData);

                $error_info = $database->error();
                if ($error_info[2]) { 
                    $codigo_error = $error_info[1]; 
                    $mensaje_error = $error_info[2]."<j>"; 
                    return false; 
                }
                $ins++;
            }
        }
        $metrics["producto_almacen"] = ["inserted" => $ins, "updated" => $upd, "skipped" => $sk];

        // ---------- UPSERT: PRODUCTO–LOTE ----------
        $ins = 0; $upd = 0; $sk = 0;

        foreach ($producto_lote as $r)
        {
            $sku = $r["SKU"] ?? "";
            $pid = $M_PROD[$norm($sku)] ?? null;
            if (!$pid) { $sk++; continue; }

            $lote = trim((string)($r["LOTE"] ?? ""));
            if ($lote === "") { $sk++; continue; }

            // FECHA_CADUCIDAD debe venir como 'YYYY-MM-DD' o null
            $fecha_cad = $r["FECHA_CADUCIDAD"] ?? null;
            if ($fecha_cad !== null) {
                $fecha_cad = trim((string)$fecha_cad);
                if ($fecha_cad === "") $fecha_cad = null;
            }

            $arch = isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0;

            $found = $database->get("TBL_NODUM_INVENTARIO_LOTES_PRODUCTOS",
                ["ID"],
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ID_PRODUCTO"  => $pid,
                    "LOTE"         => $lote
                ]
            );

            if ($found)
            {
                $database->update("TBL_NODUM_INVENTARIO_LOTES_PRODUCTOS",
                    [
                        "FECHA_CADUCIDAD"       => $fecha_cad,
                        "ARCHIVADO"             => $arch,
                        "USUARIO_ACTUALIZACION" => "sys",
                    ],
                    ["ID" => $found["ID"]]
                );

                $error_info = $database->error();
                if ($error_info[2]) { $codigo_error = $error_info[1]; $mensaje_error = $error_info[2]."<l1>"; return false; }

                $upd++;
            }
            else
            {
                $database->insert("TBL_NODUM_INVENTARIO_LOTES_PRODUCTOS",
                    [
                        "ID_INSTANCIA"     => $instancia_nodum,
                        "ID_PRODUCTO"      => $pid,
                        "LOTE"             => $lote,
                        "FECHA_CADUCIDAD"  => $fecha_cad,
                        "ARCHIVADO"        => $arch,
                        "USUARIO_CREACION" => "sys"
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) { $codigo_error = $error_info[1]; $mensaje_error = $error_info[2]."<l2>"; return false; }

                $ins++;
            }
        }

        $metrics["producto_lote"] = ["inserted" => $ins, "updated" => $upd, "skipped" => $sk];


        // ---------- RELACIÓN: PRODUCTO-CATEGORÍA ----------
        $ins = 0; $sk = 0;
        foreach ($prod_categoria as $r) 
        {
            $pid = $M_PROD[$norm($r["SKU"] ?? "")] ?? null;

            $cid = null;
            if (!empty($r["CLAVE_INTERNA_CATEGORIA"])) 
            {
                $cid = $M_CAT_CLAVE[$norm($r["CLAVE_INTERNA_CATEGORIA"])] ?? null;
            }
            if ($cid === null && !empty($r["NOMBRE_LARGO_CATEGORIA"])) 
            {
                $cid = $M_CAT_LARGO[$norm($r["NOMBRE_LARGO_CATEGORIA"])] ?? null;
            }

            if (!$pid || !$cid) 
            { 
                $sk++; 
                continue; 
            }

            $exists = $database->has("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA", 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ID_PRODUCTO" => $pid,
                    "ID_CATEGORIA" => $cid
                ]
            );
            if (!$exists) 
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA", 
                    [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_PRODUCTO" => $pid,
                        "ID_CATEGORIA" => $cid,
                        "USUARIO_CREACION" => "sys"
                    ]
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<g>";
                    return false;
                }
                $ins++;
            }
        }
        $metrics["producto_categoria"] = ["inserted" => $ins, "skipped" => $sk];

        // ---------- RELACIÓN: PRODUCTO-CARACTERÍSTICA ----------
        $ins = 0; $upd = 0; $sk = 0;
        foreach ($prod_caracteristicas as $r) 
        {
            $pid = $M_PROD[$norm($r["SKU"] ?? "")] ?? null;
            $key = $norm($r["CARACTERISTICA"] ?? "") . "|" . $norm($r["DESCRIPCION"] ?? "");
            $cid = $M_CAR[$key] ?? null;

            if (!$pid || !$cid) 
            { 
                $sk++; 
                continue; 
            }

            $found = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", 
                ["CLAVE"], 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ID_PRODUCTO" => $pid,
                    "ID_CARACTERISTICA" => $cid
                ]
            );
            $detalle = $r["DETALLE"] ?? null;
            $arch = isset($r["ARCHIVADO"]) ? (int)$r["ARCHIVADO"] : 0;

            if ($found) 
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", 
                    [
                        "DETALLE" => $detalle,
                        "ARCHIVADO" => $arch,
                        "USUARIO_ACTUALIZACION" => "sys"
                    ], 
                    [
                        "CLAVE" => $found["CLAVE"]
                    ]
                );
                $upd++;
            } 
            else 
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", 
                    [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_PRODUCTO" => $pid,
                        "ID_CARACTERISTICA" => $cid,
                        "DETALLE" => $detalle,
                        "ARCHIVADO" => $arch,
                        "USUARIO_CREACION" => "sys"
                    ]
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<h>";
                    return false;
                }
                $ins++;
            }
        }
        $metrics["producto_caracteristica"] = ["inserted" => $ins, "updated" => $upd, "skipped" => $sk];

        $database->query("
            UPDATE TBL_NODUM_INVENTARIO_PRODUCTOS p
            INNER JOIN TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA pc
                ON pc.ID_PRODUCTO = p.ID
                AND pc.ID_INSTANCIA = p.ID_INSTANCIA
            SET p.ARCHIVADO = 1
            WHERE p.ID_INSTANCIA = 143
            AND p.ARCHIVADO = 0
            AND pc.ID_CATEGORIA = 133
        ");

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2]."<arch>";
            return false;
        }


        return true;
    },true);
    
    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "API" => 'PUBLICA',
                "TIPO" => 'SYNC',
                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                "RUTA_SERVICIO" => "public/ultra/nodum_from_json/",
                "UBICACION_ARCHIVO" => "ultra.php",
                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "message" => "Sincronización completada exitosamente.",
            "metrics" => $metrics,
            "log_id" => $id_error ?? null
        ];
        $response["service_version"] = "nodum_from_json con lotes 2025-12-30";
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al procesar la sincronización",
            "message" => "No se pudo sincronizar los productos <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            "metrics" => $metrics
        ];
    }

    print_r(json_encode($response));

}, $entidad . "nodum_from_json");

// ==================== SINCRONIZADOR DE LISTAS DE PRECIOS NODUM ===================== 
$router->map('POST', "$entidad/nodum_listas_precios_from_json/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $instancia_nodum = intval(getenv('NODUM_INSTANCIA') ?: '143');

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $norm = function ($s) 
    {
        if ($s === null) return '';
        $sx = preg_replace('/\s+/', ' ', strtoupper(trim((string)$s)));
        return $sx ?? '';
    };

    $json_payload = file_get_contents("php://input");
    if ($json_payload === false || $json_payload === '') 
    {
        $response = [
            "response" => "error", 
            "message" => "El cuerpo de la petición está vacío"
        ];
        print_r(json_encode($response));
        die();
    }

    $payload = json_decode($json_payload, true);
    if (!is_array($payload)) 
    {
        $response = [
            "response" => "error", 
            "message" => "El cuerpo debe ser JSON válido"
        ];
        print_r(json_encode($response));
        die();
    }

    $listas_precios_data = null;
    if (isset($payload["listas_precios"]) && is_array($payload["listas_precios"]))
    {
        $listas_precios_data = $payload["listas_precios"];
        if (isset($payload["id_instancia"]) && is_numeric($payload["id_instancia"]))
        {
            $instancia_nodum = intval($payload["id_instancia"]);
        }
    }
    else
    {
        $listas_precios_data = $payload;
    }

    if (!is_array($listas_precios_data))
    {
        $response = [
            "response" => "error", 
            "message" => "El payload debe contener listas_precios o ser un objeto con listas de precios"
        ];
        print_r(json_encode($response));
        die();
    }

    $metrics = [
        "listas_precios" => ["inserted" => 0, "updated" => 0],
        "productos_lista" => ["inserted" => 0, "updated" => 0, "skipped" => 0],
        "precios_clientes" => ["updated" => 0]
    ];

    $listas_procesadas = [];

    $respuesta = $database->action(function($database)use(
        $instancia_nodum, 
        $listas_precios_data,
        $norm, 
        &$codigo_error, &$mensaje_error, &$tipo_error, 
        &$metrics,
        &$listas_procesadas
    )
    {
        $rows = $database->select("TBL_NODUM_INVENTARIO_PRODUCTOS",
            ["ID","SKU"], 
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "ARCHIVADO[!]" => 1
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2]."<a>";
            return false;
        }
        
        $M_PROD = [];
        foreach ($rows as $row) 
        {
            $M_PROD[$norm($row["SKU"])] = $row["ID"];
        }

        foreach ($listas_precios_data as $id_lista_externo => $productos_lista) 
        {
            if (!is_array($productos_lista))
            {
                continue;
            }

            $id_lista_externo_int = intval($id_lista_externo);
            if ($id_lista_externo_int <= 0)
            {
                continue;
            }

            $listas_procesadas[] = $id_lista_externo_int;

            $nombre_lista = "Lista de precios " . $id_lista_externo_int;
            $descripcion_lista = "Lista de precios sincronizada #" . $id_lista_externo_int;

            $lista_existente = $database->get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS",
                ["ID"], 
                [
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ID" => $id_lista_externo_int
                ]
            );

            if ($lista_existente) 
            {
                $database->update("TBL_NODUM_INVENTARIO_LISTA_PRECIOS", 
                    [
                        "NOMBRE" => $nombre_lista,
                        "ARCHIVADO" => 0,
                        "USUARIO_ACTUALIZACION" => "sys"
                    ], 
                    [
                        "ID" => $lista_existente["ID"],
                        "ID_INSTANCIA" => $instancia_nodum
                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<b1>";
                    return false;
                }
                $id_lista_interno = $lista_existente["ID"];
                $metrics["listas_precios"]["updated"]++;
            } 
            else 
            {
                $database->query("INSERT IGNORE INTO TBL_NODUM_INVENTARIO_LISTA_PRECIOS (ID, ID_INSTANCIA, NOMBRE, DESCRIPCION, USUARIO_CREACION, ARCHIVADO) VALUES (" . 
                    intval($id_lista_externo_int) . ", " . 
                    intval($instancia_nodum) . ", " . 
                    $database->quote($nombre_lista) . ", " . 
                    $database->quote($descripcion_lista) . ", " . 
                    $database->quote("sys") . ", 0)");
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<b>";
                    return false;
                }

                $lista_insertada = $database->get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS",
                    ["ID"], 
                    [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID" => $id_lista_externo_int
                    ]
                );

                if ($lista_insertada)
                {
                    $id_lista_interno = $lista_insertada["ID"];
                    $metrics["listas_precios"]["inserted"]++;
                }
                else
                {
                    $codigo_error = "ERR-000001";
                    $mensaje_error = "No se pudo crear la lista de precios con ID: " . $id_lista_externo_int;
                    return false;
                }
            }

            $database->update("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                [
                    "ARCHIVADO" => 1,
                    "USUARIO_ACTUALIZACION" => "sys"
                ],
                [
                    "ID_LISTA_PRECIOS" => $id_lista_interno,
                    "ID_INSTANCIA" => $instancia_nodum,
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2]."<b2>";
                return false;
            }

            foreach ($productos_lista as $producto_data) 
            {
                $sku = $producto_data["sku"] ?? null;
                $precio = isset($producto_data["price"]) ? floatval($producto_data["price"]) : null;

                if (!$sku || $precio === null) 
                {
                    $metrics["productos_lista"]["skipped"]++;
                    continue;
                }

                $id_producto = $M_PROD[$norm($sku)] ?? null;
                if (!$id_producto) 
                {
                    $metrics["productos_lista"]["skipped"]++;
                    continue;
                }

                $relacion_existente = $database->get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                    "*",
                    [
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ID_LISTA_PRECIOS" => $id_lista_interno,
                        "ID_PRODUCTO" => $id_producto
                    ]
                );

                if ($relacion_existente) 
                {
                    $database->update("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                        [
                            "PRECIO" => $precio,
                            "ARCHIVADO" => 0,
                            "USUARIO_CREACION" => $relacion_existente["ARCHIVADO"] == 0 ? $relacion_existente["USUARIO_CREACION"] : "sys",
                            "USUARIO_ACTUALIZACION" => "sys"
                        ],
                        [
                            "ID_INSTANCIA" => $instancia_nodum,
                            "ID_LISTA_PRECIOS" => $id_lista_interno,
                            "ID_PRODUCTO" => $id_producto
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2]."<c>";
                        return false;
                    }
                    $metrics["productos_lista"]["updated"]++;
                } 
                else 
                {
                    $database->insert("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                        [
                            "ID_INSTANCIA" => $instancia_nodum,
                            "ID_LISTA_PRECIOS" => $id_lista_interno,
                            "ID_PRODUCTO" => $id_producto,
                            "PRECIO" => $precio,
                            "USUARIO_CREACION" => "sys"
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2]."<d>";
                        return false;
                    }
                    $metrics["productos_lista"]["inserted"]++;
                }

                if($id_lista_externo_int == 1)
                {
                    $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                        [
                            "PRECIO_REFERENCIA" => $precio,
                            "USUARIO_ACTUALIZACION" => "sys"
                        ],
                        [
                            "ID" => $id_producto,
                            "ID_INSTANCIA" => $instancia_nodum
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2]."<d1>";
                        return false;
                    }
                }
            }

            $clientes_con_lista = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                [
                    "ID_LISTA_PRECIOS" => $id_lista_interno,
                    "ID_INSTANCIA" => $instancia_nodum,
                    "ARCHIVADO" => "0",
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2]."<e>";
                return false;
            }

            if ($clientes_con_lista) 
            {
                $productos_lista_actual = $database->select("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "*",
                    [
                        "ID_LISTA_PRECIOS" => $id_lista_interno,
                        "ID_INSTANCIA" => $instancia_nodum,
                        "ARCHIVADO" => "0",
                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<f>";
                    return false;
                }

                foreach ($productos_lista_actual as $producto_en_lista) 
                {
                    foreach ($clientes_con_lista as $cliente_lista) 
                    {
                        $cliente_tiene_precio_producto = $database->get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", "*",
                            [
                                "ID_CLIENTE" => $cliente_lista["ID"],
                                "ID_PRODUCTO" => $producto_en_lista["ID_PRODUCTO"],
                                "ID_INSTANCIA" => $instancia_nodum,
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2]."<g>";
                            return false;
                        }

                        if ($cliente_tiene_precio_producto) 
                        {
                            $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                [
                                    "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                    "ARCHIVADO" => "0",
                                    "USUARIO_ACTUALIZACION" => "sys",
                                ], 
                                [
                                    "ID_PRODUCTO" => $producto_en_lista['ID_PRODUCTO'],
                                    "ID_INSTANCIA" => $instancia_nodum,
                                    "ID_CLIENTE" => $cliente_lista["ID"],
                                ]       
                            );
                
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2]."<h>";
                                return false;
                            }
                            $metrics["precios_clientes"]["updated"]++;
                        } 
                        else 
                        {
                            $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                [
                                    "ID_INSTANCIA" => $instancia_nodum,
                                    "ID_CLIENTE" => $cliente_lista["ID"],
                                    "ID_PRODUCTO" => $producto_en_lista['ID_PRODUCTO'],
                                    "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                    "USUARIO_CREACION" => "sys"
                                ]     
                            );
                
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2]."<i>";
                                return false;
                            }
                            $metrics["precios_clientes"]["updated"]++;
                        }
                    }
                }
            }
        }

        return true;
    },true);
    
    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO, $listas_procesadas, $metrics)
    {
        $descripcion_log = 'success';
        if($respuesta && !empty($listas_procesadas))
        {
            sort($listas_procesadas);
            $listas_str = implode(', ', $listas_procesadas);
            $total_productos = $metrics["productos_lista"]["inserted"] + $metrics["productos_lista"]["updated"];
            $descripcion_log = 'success - Listas de precios actualizadas: ' . $listas_str . ' - Total productos actualizados: ' . $total_productos;
        }
        else if(!$respuesta)
        {
            $descripcion_log = $mensaje_error;
        }

        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
            [
                "ID_INSTANCIA" => $instancia_nodum,
                "API" => 'PUBLICA',
                "TIPO" => 'SYNC',
                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                "DESCRIPCION" => $descripcion_log,
                "RUTA_SERVICIO" => "public/ultra/nodum_listas_precios_from_json/",
                "UBICACION_ARCHIVO" => "ultra.php",
                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "message" => "Sincronización de listas de precios completada exitosamente",
            "metrics" => $metrics,
            "log_id" => $id_error ?? null
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al procesar la sincronización",
            "message" => "No se pudo sincronizar las listas de precios <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
            "metrics" => $metrics
        ];
    }

    print_r(json_encode($response));

}, $entidad . "nodum_listas_precios_from_json");

$router->map('POST', "$entidad/descartar_proveedores_de_categorias/", function(){
    global $database; 
    $INSTANCIA = 143;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $metrics = ["found" => 0, "archived" => 0];

    $ok = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$metrics)
    {
        $categorias_a_descartar = $database->select("TBL_NODUM_INVENTARIO_CATEGORIA",
            [
                "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["NOMBRE_LARGO_CATEGORIA" => "ID_PROVEEDOR"],
            ],
            [
                "TBL_NODUM_INVENTARIO_CATEGORIA.ID",
                "TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_LARGO_CATEGORIA",
            ],
            [
                "TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                "GROUP" => "TBL_NODUM_INVENTARIO_CATEGORIA.ID",
                "TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO[!]" => 1
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDF-0000064 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $metrics["found"] = is_array($categorias_a_descartar) ? count($categorias_a_descartar) : 0;

        if($categorias_a_descartar)
        {
            foreach ($categorias_a_descartar as $categoria) 
            {
                $archivar_categoria = $database->update("TBL_NODUM_INVENTARIO_CATEGORIA",
                    [
                        "ARCHIVADO" => "1",
                        "USUARIO_ACTUALIZACION" => "sys"
                    ],
                    [
                        "ID" => $categoria["ID"]
                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000014 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $metrics["archived"]++;
            }
        }
        return true;
    }, true);

    if ($ok) {
        echo json_encode([
            "response" => "success",
            "message" => "Categorías-proveedor archivadas correctamente",
            "metrics" => $metrics,
            "instancia" => $INSTANCIA
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "title" => "Error al descartar proveedores de categorías",
            "message" => "CODIGO: $codigo_error | MENSAJE: $mensaje_error",
            "tipo" => $tipo_error
        ]);
    }
}, $entidad . "descartar_proveedores_de_categorias");

?>