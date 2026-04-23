<?php
$entidad = "public/dabar";
// ============= INICIO DE APIS CONEXION A MICROSIP ==========================

$router->map('GET', "$entidad/todos_pedidos/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $data = [];

    $desde = date('Y-m-d 00:00:00', strtotime('-45 days'));

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $desde)
    {
        $columns = [
                        'ID',
                        'FOLIO_MICROSIP',
                        'STATUS',
                        'PRIORIDAD',
                        'ID_FOLIO_ANTERIOR',
                        'ID_FOLIO_SIGUIENTE',
                        'FECHA'
                    ];

        $where = [
                    'AND' => [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ARCHIVADO' => 0,
                                'FECHA[>=]' => $desde
                            ],
                    'ORDER' => [
                                'FECHA' => 'DESC',
                                'ID' => 'DESC'
                            ]
                ];

        $data = $database->select('TBL_CUSTOM_DABAR_PEDIDOS', $columns, $where);

        $error_info = $database->error();
        if(!empty($error_info[2]))
        {
            $codigo_error = 'BDC-000001 | ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        return true;
    }, true);

    if(!$respuesta)
    {
        $response = [
                        'response' => 'error',
                        'title' => 'No fue posible obtener pedidos',
                        'message' => $mensaje_error ?: 'Error al consultar pedidos',
                        'data' => null,
                        'codigo_error' => $codigo_error
                    ];

        print_r(json_encode($response));
        return;
    }

    $response = [
                    'response' => 'success',
                    'title' => 'Pedidos',
                    'message' => 'OK',
                    'data' => $data
                ];

    print_r(json_encode($response));
}, $entidad . "_get_todos_pedidos");

$router->map('POST', "$entidad/nuevos_pedidos/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $id_error = null;
    $data = null;

    $normalizar_guardar = function($cadena, $conservar_acentos = true)
    {
        if(!is_string($cadena)) $cadena = (string)$cadena;
        $cadena = strtr($cadena, ["Ã±" => "ñ", "Ã'" => "Ñ"]);
        $enc = mb_detect_encoding($cadena, 'UTF-8, Windows-1252, ISO-8859-1, ISO-8859-15', true);
        if($enc && $enc !== 'UTF-8') $cadena = @iconv($enc, 'UTF-8//IGNORE', $cadena);
        $cadena = trim(preg_replace('/\s+/u', ' ', $cadena));
        if(!$conservar_acentos)
        {
            $map = [
                        'Á'=>'A','À'=>'A','Â'=>'A','Ä'=>'A','Ã'=>'A','Å'=>'A',
                        'á'=>'a','à'=>'a','â'=>'a','ä'=>'a','ã'=>'a','å'=>'a',
                        'É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
                        'Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
                        'Ó'=>'O','Ò'=>'O','Ô'=>'O','Ö'=>'O','Õ'=>'O','ó'=>'o','ò'=>'o','ô'=>'o','ö'=>'o','õ'=>'o',
                        'Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
                        'Ç'=>'C','ç'=>'c','Ý'=>'Y','Ÿ'=>'Y','ý'=>'y','ÿ'=>'y'
                    ];
            $cadena = strtr($cadena, $map);
        }
        $cadena = strtr($cadena, [
                                    '/' => '-', '\\' => '-', '|' => '-',
                                    '"' => '', "'" => '',
                                    '(' => ' ', ')' => ' ', '[' => ' ', ']' => ' ',
                                    '{' => ' ', '}' => ' ', ',' => ' ', ';' => ' ',
                                    ':' => ' ', '.' => ' ', '<' => ' ', '>' => ' ',
                                    '`' => '', '´' => '', '^' => '', '~' => ''
                                ]);
        return preg_replace(['/ {2,}/u', '/-{2,}/u'], [' ', '-'], $cadena);
    };

    $normalizar_validar = function($s) use ($normalizar_guardar)
    {
        $s = $normalizar_guardar($s, false);
        $s = mb_strtolower($s, 'UTF-8');
        $s = preg_replace('/[^a-z0-9\- ]/u', ' ', $s);
        $s = preg_replace('/\s+/u', ' ', trim($s));
        return mb_substr($s, 0, 100, 'UTF-8');
    };

    $limpiar_ws = function($s)
    {
        $s = str_replace(["\r\n","\n","\r","\t"], ' ', (string)$s);
        $s = preg_replace('/\s+/', ' ', $s);
        return trim($s);
    };

    $status_mapa = [
                        'C' => 'Cancelada',
                        'P' => 'Pendiente',
                        'E' => 'Cerrado',
                        'S' => 'Surtido',
                        'D' => 'Devuelta',
                        'N' => 'Facturado'
                    ];

    $normalizar_status = function($s) use ($status_mapa)
    {
        $s = trim((string)$s);
        $k = strtoupper($s);
        return isset($status_mapa[$k]) ? $status_mapa[$k] : $s;
    };

    $normalizar_num_ext = function($s) use ($normalizar_guardar)
    {
        $s = trim(preg_replace('/\s+/u', ' ', (string)$s));
        if($s === '' || mb_strtolower($s, 'UTF-8') === 's/n') return 'S/N';
        return $normalizar_guardar($s, true);
    };

    $agrupar_productos_payload = function($productos) use ($normalizar_guardar, $normalizar_validar)
    {
        $sumas = [];
        $nombres = [];
        if(!is_array($productos)) return ['sumas' => $sumas, 'nombres' => $nombres];

        foreach($productos as $p)
        {
            $raw = isset($p['NOMBRE_PRODUCTO']) ? (string)$p['NOMBRE_PRODUCTO'] : '';
            $cant = isset($p['CANTIDAD_REQUERIDA']) ? (int)round((float)$p['CANTIDAD_REQUERIDA']) : 0;
            if($raw === '' || $cant <= 0) continue;

            $clave = $normalizar_validar($raw);
            if($clave === '') continue;

            $nombre_guardar = mb_substr($normalizar_guardar($raw, true), 0, 100, 'UTF-8');
            if(!isset($sumas[$clave])) $sumas[$clave] = 0;
            $sumas[$clave] += $cant;
            if(!isset($nombres[$clave])) $nombres[$clave] = $nombre_guardar;
        }
        ksort($sumas);
        return ['sumas' => $sumas, 'nombres' => $nombres];
    };

    $leer_productos_db_cmp = function($id_pedido) use ($database, $INSTANCIA, $normalizar_validar)
    {
        if(!$id_pedido) return [];
        $rows = $database->select('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', [
                                                                            'NOMBRE_PRODUCTO',
                                                                            'CANTIDAD_REQUERIDA'
                                                                        ], [
                                                                            'ID_PEDIDO' => $id_pedido,
                                                                            'ARCHIVADO' => 0
                                                                        ]);
        $agg = [];
        foreach($rows as $r)
        {
            $clave = $normalizar_validar((string)$r['NOMBRE_PRODUCTO']);
            $cant = (int)$r['CANTIDAD_REQUERIDA'];
            if($clave === '' || $cant <= 0) continue;
            if(!isset($agg[$clave])) $agg[$clave] = 0;
            $agg[$clave] += $cant;
        }
        ksort($agg);
        return $agg;
    };

    $hash_productos = function($agg)
    {
        return md5(json_encode($agg, JSON_UNESCAPED_UNICODE));
    };

    $insert_reemplazar_productos = function($id_pedido, $sumas, $nombres) use ($database)
    {
        $database->delete('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', [
                                                                    'ID_PEDIDO' => $id_pedido
                                                                ]);
        $ins = 0;
        foreach($sumas as $clave => $cant)
        {
            $nombre = isset($nombres[$clave]) ? $nombres[$clave] : $clave;
            $database->insert('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', [
                                                                        'ID_PEDIDO' => $id_pedido,
                                                                        'NOMBRE_PRODUCTO' => $nombre,
                                                                        'CANTIDAD_REQUERIDA' => (int)$cant,
                                                                        'ARCHIVADO' => 0
                                                                    ]);
            $error = $database->error();
            if($error[2]) return ['ok' => false, 'ins' => $ins, 'err' => $error[2]];
            $ins++;
        }
        return ['ok' => true, 'ins' => $ins];
    };

    $buscar_id_por_folio = function($folio_buscar) use ($database, $INSTANCIA)
    {
        if(!$folio_buscar) return null;
        $row = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID'
                                                        ], [
                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                            'FOLIO_MICROSIP' => $folio_buscar,
                                                            'ARCHIVADO' => 0
                                                        ]);
        return $row ? (int)$row['ID'] : null;
    };

    $leer_row_pedido = function($id) use ($database, $INSTANCIA)
    {
        if(!$id) return null;
        return $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID',
                                                            'FOLIO_MICROSIP',
                                                            'ID_FOLIO_ANTERIOR',
                                                            'ID_FOLIO_SIGUIENTE'
                                                        ], [
                                                            'ID' => $id,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
    };

    $payload_raw = file_get_contents('php://input');
    $pedido = json_decode($payload_raw, true);

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, $pedido, $INSTANCIA, $USUARIO, $limpiar_ws, $normalizar_guardar, $normalizar_num_ext, $normalizar_status, $agrupar_productos_payload, $leer_productos_db_cmp, $hash_productos, $insert_reemplazar_productos, $buscar_id_por_folio, $leer_row_pedido)
    {
        if(!$pedido || !isset($pedido['FOLIO_MICROSIP']) || !isset($pedido['NOMBRE_CLIENTE']) || !isset($pedido['FECHA']))
        {
            $codigo_error = 'NDC-000101';
            $mensaje_error = 'Faltan parámetros requeridos: FOLIO_MICROSIP, NOMBRE_CLIENTE, FECHA.';
            $tipo_error = 'PARAMETROS';
            return false;
        }

        $folio = $limpiar_ws($pedido['FOLIO_MICROSIP']);
        $prefijo = strtoupper(substr($folio, 0, 2));

        $status_raw = isset($pedido['STATUS']) ? $pedido['STATUS'] : null;
        $status_norm = $status_raw !== null ? $normalizar_status($status_raw) : null;

        $fecha_raw = $limpiar_ws($pedido['FECHA']);
        if(strlen($fecha_raw) === 10) $fecha_raw .= ' 00:00:00';

        if(isset($pedido['HORA']) && $pedido['HORA'] !== null && $pedido['HORA'] !== '')
        {
            $hora_raw = $limpiar_ws($pedido['HORA']);
            $dt = date_create($fecha_raw);
            if(!$dt)
            {
                $codigo_error = 'NDC-000102';
                $mensaje_error = 'Formato de FECHA inválido.';
                $tipo_error = 'PARAMETROS';
                return false;
            }
            $fecha_iso = $dt->format('Y-m-d');
            $dt_hora = date_create($fecha_iso . ' ' . $hora_raw);
            if($dt_hora) $fecha_dt = $dt_hora;
            else
            {
                if(preg_match('/^\d{1,2}:\d{2}$/', $hora_raw))
                {
                    $dt_hora2 = date_create($fecha_iso . ' ' . $hora_raw . ':00');
                    $fecha_dt = $dt_hora2 ?: $dt;
                }
                else
                {
                    $fecha_dt = $dt;
                }
            }
        }
        else
        {
            $fecha_dt = date_create($fecha_raw);
            if(!$fecha_dt)
            {
                $codigo_error = 'NDC-000102';
                $mensaje_error = 'Formato de FECHA inválido.';
                $tipo_error = 'PARAMETROS';
                return false;
            }
        }

        $fecha_norm = $fecha_dt->format('Y-m-d H:i:s');

        $calcular_dias_habiles_transcurridos = function (DateTime $fecha_doc) use ($database)
        {
            $hoy = new DateTime('today');
            $fecha_doc_dia = new DateTime($fecha_doc->format('Y-m-d'));

            if($fecha_doc_dia > $hoy)
            {
                return 0;
            }

            $desde = $fecha_doc_dia->format('Y-m-d');
            $hasta = $hoy->format('Y-m-d');

            // Feriados oficiales y obligatorios entre fecha_doc y hoy
            $rows_feriados = $database->select('TBL_KUBOTIX_CATALOGO_DIAS_FERIADOS',
                                                                                    [
                                                                                        'FECHA'
                                                                                    ],
                                                                                    [
                                                                                        'AND' => [
                                                                                            'FECHA[>=]' => $desde,
                                                                                            'FECHA[<=]' => $hasta,
                                                                                            'FECHA_INICIO_VIGENCIA[<=]' => $hasta
                                                                                        ]
                                                                                    ]
                                            );

            $feriados_index = [];
            if(is_array($rows_feriados))
            {
                foreach($rows_feriados as $row)
                {
                    if(!empty($row['FECHA']))
                    {
                        $feriados_index[$row['FECHA']] = true;
                    }
                }
            }

            $dias = 0;
            $cursor = clone $fecha_doc_dia;

            while ($cursor < $hoy) {
                $cursor->modify('+1 day');

                $dow = (int)$cursor->format('w');
                $ymd = $cursor->format('Y-m-d');

                // Fines de semana
                if ($dow === 0 || $dow === 6) {
                    continue;
                }

                // Feriados
                if (isset($feriados_index[$ymd])) {
                    continue;
                }

                $dias++;
            }

            return $dias;
        };


        $calcular_prioridad_inicial = function (DateTime $fecha_doc, $horario_recepcion) use ($calcular_dias_habiles_transcurridos) {
            $dias_habiles = $calcular_dias_habiles_transcurridos($fecha_doc);

            if($horario_recepcion === 'AM')
            {
                // AM:
                //   0 días → BAJA
                //   1 día → ALTA
                //   2 días → CRITICA
                //   3+ → EXTREMA
                switch (true)
                {
                    case ($dias_habiles <= 0):
                        return 'BAJA';
                    case ($dias_habiles === 1):
                        return 'ALTA';
                    case ($dias_habiles === 2):
                        return 'CRITICA';
                    default:
                        return 'EXTREMA';
                }
            }

            // PM:
            //   0-1 días → BAJA
            //   2 días   → ALTA
            //   3 días   → CRITICA
            //   4+       → EXTREMA
            switch (true)
            {
                case ($dias_habiles <= 1):
                    return 'BAJA';
                case ($dias_habiles === 2):
                    return 'ALTA';
                case ($dias_habiles === 3):
                    return 'CRITICA';
                default:
                    return 'EXTREMA';
            }
        };


        $hora_int = (int)$fecha_dt->format('H');
        $dia_semana = (int)$fecha_dt->format('N');
        $horario_recepcion = ($dia_semana <= 5 && $hora_int < 13) ? 'AM' : 'PM';

        $nombre_cliente = $normalizar_guardar($pedido['NOMBRE_CLIENTE'], true);
        $calle = isset($pedido['CALLE']) ? $normalizar_guardar($pedido['CALLE'], true) : null;
        $num_exterior = isset($pedido['NUM_EXTERIOR']) ? $normalizar_num_ext($pedido['NUM_EXTERIOR']) : null;
        $colonia = isset($pedido['COLONIA']) ? $normalizar_guardar($pedido['COLONIA'], true) : null;
        $ciudad = isset($pedido['CIUDAD']) ? $normalizar_guardar($pedido['CIUDAD'], true) : null;
        $estado = isset($pedido['ESTADO']) ? $normalizar_guardar($pedido['ESTADO'], true) : null;
        $cp = isset($pedido['CODIGO_POSTAL']) ? $limpiar_ws($pedido['CODIGO_POSTAL']) : null;
        $direccion = isset($pedido['DIRECCION']) ? $normalizar_guardar($pedido['DIRECCION'], true) : null;
        $descripcion = isset($pedido['DESCRIPCION']) ? $normalizar_guardar($pedido['DESCRIPCION'], true) : null;
        if(!$direccion)
        {
            $partes = [];
            if($calle) $partes[] = $calle . ($num_exterior ? ' ' . $num_exterior : '');
            if($colonia) $partes[] = $colonia;
            if($ciudad) $partes[] = $ciudad;
            if($estado) $partes[] = $estado;
            if($cp) $partes[] = 'CP: ' . $cp;
            $direccion = count($partes) ? implode(', ', $partes) : null;
        }

        $precio = isset($pedido['PRECIO']) ? (float)$pedido['PRECIO'] : null;
        $nota = isset($pedido['NOTA']) ? $pedido['NOTA'] : null;

        $rfc = isset($pedido['RFC']) ? $pedido['RFC'] : null;
        $telefono1 = isset($pedido['TELEFONO1']) ? $pedido['TELEFONO1'] : null;
        $telefono2 = isset($pedido['TELEFONO2']) ? $pedido['TELEFONO2'] : null;

        $row_existente = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                                        'ID'
                                                                    ], [
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'FOLIO_MICROSIP' => $folio,
                                                                        'ARCHIVADO' => 0
                                                                    ]);

        $id_actual = null;
        $productos_insertados = 0;

        if($row_existente)
        {
            $id_actual = (int)$row_existente['ID'];
        }
        else
        {
            // Prioridad inicial:
            //   domingos y feriados) y horario AM/PM.
            $prioridad = null;
            if ( ($prefijo === 'PD' || $prefijo === 'DA') && strcasecmp($status_norm, 'Cancelado') !== 0 &&strcasecmp($status_norm, 'Cancelada') !== 0)
            {
                $prioridad = $calcular_prioridad_inicial($fecha_dt, $horario_recepcion);
            }

            $insert_pedido = [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'FOLIO_MICROSIP' => $folio,
                                'NOMBRE_CLIENTE' => $nombre_cliente,
                                'DIRECCION' => $direccion,
                                'CALLE' => $calle,
                                'NUM_EXTERIOR' => $num_exterior,
                                'COLONIA' => $colonia,
                                'CIUDAD' => $ciudad,
                                'ESTADO' => $estado,
                                'CODIGO_POSTAL' => $cp,
                                'STATUS' => $status_norm,
                                'DESCRIPCION' => $descripcion,
                                'FECHA' => $fecha_norm,
                                'PRECIO' => $precio,
                                'HORARIO_RECEPCION' => $horario_recepcion,
                                'NOTA' => $nota,
                                'RFC' => $rfc,
                                'TELEFONO' => $telefono1,
                                'TELEFONO_2' => $telefono2
                            ];

            if ($prioridad !== null)
            {
                $insert_pedido['PRIORIDAD'] = $prioridad;
            }

            $database->insert('TBL_CUSTOM_DABAR_PEDIDOS', $insert_pedido);
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = 'BDC-000202';
                $mensaje_error = $error_info[2];
                $tipo_error = 'INSERT PEDIDO';
                return false;
            }
            $id_actual = (int)$database->id();
        }

        $anterior_folio = isset($pedido['ANTERIOR_FOLIO']) ? $limpiar_ws($pedido['ANTERIOR_FOLIO']) : '';
        $siguiente_folio = isset($pedido['SIGUIENTE_FOLIO']) ? $limpiar_ws($pedido['SIGUIENTE_FOLIO']) : '';
        $id_anterior = $anterior_folio ? $buscar_id_por_folio($anterior_folio) : null;
        $id_siguiente = $siguiente_folio ? $buscar_id_por_folio($siguiente_folio) : null;

        if($id_anterior)
        {
            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID_FOLIO_ANTERIOR' => $id_anterior
                                                        ], [
                                                            'ID' => $id_actual,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
            $e = $database->error();
            if($e[2])
            {
                $codigo_error = 'BDC-000203';
                $mensaje_error = $e[2];
                $tipo_error = 'UPDATE LIGA ANTERIOR (SELF)';
                return false;
            }

            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID_FOLIO_SIGUIENTE' => $id_actual
                                                        ], [
                                                            'ID' => $id_anterior,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
            $e = $database->error();
            if($e[2])
            {
                $codigo_error = 'BDC-000204';
                $mensaje_error = $e[2];
                $tipo_error = 'UPDATE LIGA ANTERIOR (BACKLINK)';
                return false;
            }
        }

        if($id_siguiente)
        {
            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID_FOLIO_SIGUIENTE' => $id_siguiente
                                                        ], [
                                                            'ID' => $id_actual,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
            $e = $database->error();
            if($e[2])
            {
                $codigo_error = 'BDC-000205';
                $mensaje_error = $e[2];
                $tipo_error = 'UPDATE LIGA SIGUIENTE (SELF)';
                return false;
            }

            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID_FOLIO_ANTERIOR' => $id_actual
                                                        ], [
                                                            'ID' => $id_siguiente,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
            $e = $database->error();
            if($e[2])
            {
                $codigo_error = 'BDC-000206';
                $mensaje_error = $e[2];
                $tipo_error = 'UPDATE LIGA SIGUIENTE (BACKLINK)';
                return false;
            }
        }

        /* Ya no escribimos NOTA automática cuando no hay folio anterior.
        if(in_array($prefijo, ['PD','DA','NC'], true) && !$id_anterior)
        {
            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'NOTA' => 'Sin folio anterior al cual se le pudo ligar'
                                                        ], [
                                                            'ID' => $id_actual,
                                                            'ID_INSTANCIA' => $INSTANCIA
                                                        ]);
            $e = $database->error();
            if($e[2])
            {
                $codigo_error = 'BDC-000209';
                $mensaje_error = $e[2];
                $tipo_error = 'UPDATE NOTA SIN ANTERIOR';
                return false;
            }
        }*/

        $agg_payload = $agrupar_productos_payload(isset($pedido['PRODUCTOS']) ? $pedido['PRODUCTOS'] : []);
        $sumas_actual = $agg_payload['sumas'];
        $nombres_actual = $agg_payload['nombres'];

        /*Las reglas para que se inserten producto es:

        Si no hay referencia previa → inserta.
        Si hay referencia y cambian → inserta.
        Si hay referencia y son iguales → no hace nada (se conserva).
        */
        if(!empty($sumas_actual))
        {
            if($prefijo === 'CD')
            {
                $res = $insert_reemplazar_productos($id_actual, $sumas_actual, $nombres_actual);
                if(!$res['ok'])
                {
                    $codigo_error = 'BDC-000208';
                    $mensaje_error = $res['err'];
                    $tipo_error = 'INSERT PRODUCTOS CD';
                    return false;
                }
                $productos_insertados = $res['ins'];
            }
            elseif($prefijo === 'PD')
            {
                $agg_cd = $leer_productos_db_cmp($id_anterior);
                if(empty($agg_cd) || $hash_productos($sumas_actual) !== $hash_productos($agg_cd))
                {
                    $res = $insert_reemplazar_productos($id_actual, $sumas_actual, $nombres_actual);
                    if(!$res['ok'])
                    {
                        $codigo_error = 'BDC-000208';
                        $mensaje_error = $res['err'];
                        $tipo_error = 'INSERT PRODUCTOS PD';
                        return false;
                    }
                    $productos_insertados = $res['ins'];
                }
            }
            elseif($prefijo === 'DA')
            {
                $agg_pd = $leer_productos_db_cmp($id_anterior);
                $id_cd = null;
                if(empty($agg_pd) && $id_anterior)
                {
                    $row_pd = $leer_row_pedido($id_anterior);
                    $id_cd = $row_pd && !empty($row_pd['ID_FOLIO_ANTERIOR']) ? (int)$row_pd['ID_FOLIO_ANTERIOR'] : null;
                }
                $agg_ref = !empty($agg_pd) ? $agg_pd : ($id_cd ? $leer_productos_db_cmp($id_cd) : []);
                if(empty($agg_ref) || $hash_productos($sumas_actual) !== $hash_productos($agg_ref))
                {
                    $res = $insert_reemplazar_productos($id_actual, $sumas_actual, $nombres_actual);
                    if(!$res['ok'])
                    {
                        $codigo_error = 'BDC-000208';
                        $mensaje_error = $res['err'];
                        $tipo_error = 'INSERT PRODUCTOS DA';
                        return false;
                    }
                    $productos_insertados = $res['ins'];
                }
            }
            elseif($prefijo === 'NC')
            {
                $agg_ref = [];
                $id_ref = $id_anterior;
                if($id_ref) $agg_ref = $leer_productos_db_cmp($id_ref);
                if(empty($agg_ref) && $id_ref)
                {
                    $row_da = $leer_row_pedido($id_ref);
                    $id_pd = $row_da && !empty($row_da['ID_FOLIO_ANTERIOR']) ? (int)$row_da['ID_FOLIO_ANTERIOR'] : null;
                    if($id_pd)
                    {
                        $agg_ref = $leer_productos_db_cmp($id_pd);
                        if(empty($agg_ref))
                        {
                            $row_pd = $leer_row_pedido($id_pd);
                            $id_cd = $row_pd && !empty($row_pd['ID_FOLIO_ANTERIOR']) ? (int)$row_pd['ID_FOLIO_ANTERIOR'] : null;
                            if($id_cd) $agg_ref = $leer_productos_db_cmp($id_cd);
                        }
                    }
                }
                if(empty($agg_ref) || $hash_productos($sumas_actual) !== $hash_productos($agg_ref))
                {
                    $res = $insert_reemplazar_productos($id_actual, $sumas_actual, $nombres_actual);
                    if(!$res['ok'])
                    {
                        $codigo_error = 'BDC-000208';
                        $mensaje_error = $res['err'];
                        $tipo_error = 'INSERT PRODUCTOS NC';
                        return false;
                    }
                    $productos_insertados = $res['ins'];
                }
            }
        }

        if($prefijo === 'PD' && strcasecmp($status_norm, 'Pendiente') === 0)
        {
            $existe_web = $database->has('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID_PEDIDO' => $id_actual,
                                                                            'ARCHIVADO' => 0
                                                                        ]);
            if(!$existe_web)
            {
                $database->insert('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID_PEDIDO' => $id_actual,
                                                                    'STATUS_WEB' => 'REVISION DE INVENTARIO',
                                                                    'USUARIO_CREACION' => 'MICROSIP',
                                                                    'USUARIO_ACTUALIZACION' => 'MICROSIP',
                                                                    'ARCHIVADO' => 0
                                                                ]);
                $e = $database->error();
                if($e[2])
                {
                    $codigo_error = 'BDC-NE-PDWEB';
                    $mensaje_error = $e[2];
                    $tipo_error = 'INSERT PEDIDO_WEB (PD)';
                    return false;
                }
                $insert_objeto = [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'ID_PEDIDO' => $id_actual,
                                    'STATUS_WEB' => 'REVISION DE INVENTARIO',
                                    'STATUS_ORDEN' => 1,
                                    'USUARIO_CREACION' => 'MICROSIP'
                                ];
                $data_insert = $database->insert("TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL", $insert_objeto);
            }
        }
        elseif($prefijo === 'DA' && strcasecmp($status_norm, 'Facturado') === 0)
        {
            $existe_web = $database->has('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID_PEDIDO' => $id_actual,
                                                                            'ARCHIVADO' => 0
                                                                        ]);
            if(!$existe_web)
            {
                $database->insert('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID_PEDIDO' => $id_actual,
                                                                    'STATUS_WEB' => 'PREPARACIÓN DE PEDIDO',
                                                                    'FECHA_CREACION' => date('Y-m-d H:i:s'),
                                                                    'USUARIO_CREACION' => 'MICROSIP',
                                                                    'USUARIO_ACTUALIZACION' => 'MICROSIP',
                                                                    'ARCHIVADO' => 0
                                                                ]);
                $e = $database->error();
                if($e[2])
                {
                    $codigo_error = 'BDC-NE-DAWEB';
                    $mensaje_error = $e[2];
                    $tipo_error = 'INSERT PEDIDO_WEB (DA)';
                    return false;
                }
                $insert_objeto = [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'ID_PEDIDO' => $id_actual,
                                    'STATUS_WEB' => 'PREPARACIÓN DE PEDIDO',
                                    'STATUS_ORDEN' => 4,
                                    'USUARIO_CREACION' => 'MICROSIP'
                                ];
                $data_insert = $database->insert("TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL", $insert_objeto);
            }
        }

        $row_final = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                                    'ID',
                                                                    'FOLIO_MICROSIP',
                                                                    'STATUS',
                                                                    'FECHA',
                                                                    'ID_FOLIO_ANTERIOR',
                                                                    'ID_FOLIO_SIGUIENTE',
                                                                    'NOTA'
                                                                ], [
                                                                    'ID' => $id_actual,
                                                                    'ID_INSTANCIA' => $INSTANCIA
                                                                ]);

        $data = [
                    'ID_PEDIDO' => $id_actual,
                    'FOLIO_MICROSIP' => $folio,
                    'TIPO_DOCTO' => $prefijo,
                    'ANTERIOR_FOLIO' => isset($pedido['ANTERIOR_FOLIO']) ? $limpiar_ws($pedido['ANTERIOR_FOLIO']) : null,
                    'ANTERIOR_ID_RESUELTO' => $id_anterior,
                    'SIGUIENTE_FOLIO' => isset($pedido['SIGUIENTE_FOLIO']) ? $limpiar_ws($pedido['SIGUIENTE_FOLIO']) : null,
                    'SIGUIENTE_ID_RESUELTO' => $id_siguiente,
                    'PRODUCTOS_INSERTADOS' => $productos_insertados,
                    'ROW' => $row_final
                ];

        return true;
    }, true);

    if(!$respuesta)
    {
        $database->action(function($database) use (&$id_error, $codigo_error, $mensaje_error, $INSTANCIA, $USUARIO)
        {
            $database->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'TIPO' => 'ENDPOINT:NUEVOS_PEDIDOS',
                                                                    'CODIGO' => $codigo_error ?: 'SOP-000500',
                                                                    'DESCRIPCION' => $mensaje_error ?: 'Fallo no especificado',
                                                                    'RUTA_SERVICIO' => 'POST::/nuevos_pedidos/',
                                                                    'UBICACION_ARCHIVO' => 'dabar.php',
                                                                    'USUARIO_INCIDENCIA' => 'MICROSIP'
                                                                ]);
            $id_error = (int)$database->id();
            return true;
        }, true);

        $response = [
                        'response' => 'error',
                        'title' => 'Error al crear/ligar pedido',
                        'message' => $mensaje_error ?: 'No se pudo registrar o ligar el pedido.',
                        'data' => [
                                    'id_error' => $id_error,
                                    'codigo_error' => $codigo_error
                                ]
                    ];

        print_r(json_encode($response));
        return;
    }

    $response = [
                    'response' => 'success',
                    'title' => 'Pedido registrado y ligaduras resueltas',
                    'message' => 'OK',
                    'data' => $data
                ];

    print_r(json_encode($response));
}, $entidad . "_post_nuevos_pedidos");

$router->map('PUT', "$entidad/actualizar_estado_pedido/", function () 
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];
    $data = null;

    $raw = file_get_contents('php://input');
    $update_objeto = json_decode($raw, true);

    $respuesta = $database->action(function ($database) use (&$update_objeto, &$codigo_error, &$mensaje_error, &$tipo_error, &$other_returns, &$data, $INSTANCIA)
    {
        if(!is_array($update_objeto))
        {
            $codigo_error = 'NDC-000000';
            $mensaje_error = 'El cuerpo de la petición no es un JSON válido.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        if(!isset($update_objeto['FOLIO_MICROSIP']) || !isset($update_objeto['STATUS']))
        {
            $codigo_error = 'NDC-000001';
            $mensaje_error = 'FOLIO_MICROSIP y STATUS son obligatorios.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        $folio_microsip = trim((string)$update_objeto['FOLIO_MICROSIP']);
        $nuevo_status = trim((string)$update_objeto['STATUS']);

        // Nuevo mapeo de estatus válidos
        $estatus_validos = ['Cancelada', 'Pendiente', 'Cerrado', 'Surtido', 'Devuelta', 'Facturado'];
        if(!in_array($nuevo_status, $estatus_validos, true))
        {
            $codigo_error = 'NDC-000002';
            $mensaje_error = 'STATUS no válido.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // Obtener pedido actual
        $pedido = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
            'ID',
            'FECHA'
        ], [
            'ID_INSTANCIA' => $INSTANCIA,
            'FOLIO_MICROSIP' => $folio_microsip,
            'ARCHIVADO' => 0
        ]);

        if(!$pedido)
        {
            $codigo_error = 'NDC-000006';
            $mensaje_error = 'No se encontró el pedido con ese FOLIO_MICROSIP.';
            $tipo_error = 'PEDIDO NO ENCONTRADO';
            return false;
        }

        // Datos base de actualización
        $data_update = ['STATUS' => $nuevo_status];

        // Si el estatus es Cancelado o Cancelada → limpiar prioridad y horario
        if (strcasecmp($nuevo_status, 'Cancelado') === 0 || strcasecmp($nuevo_status, 'Cancelada') === 0) 
        {
            // A) Actualiza STATUS_WEB = INCOMPLETO
            $database->update('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                'STATUS_WEB' => 'INCOMPLETO'
            ], [
                'ID_PEDIDO' => $pedido['ID'],
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => 0
            ]);

            $error_info_web = $database->error();
            if (!empty($error_info_web[2])) {
                $codigo_error = 'BDC-000014';
                $mensaje_error = 'Error al actualizar STATUS_WEB: ' . $error_info_web[2];
                $tipo_error = 'CONSULTA SQL';
                return false;
            }

            // B) Limpia PRIORIDAD y HORARIO_RECEPCION
            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                'PRIORIDAD' => null,
                'HORARIO_RECEPCION' => null
            ], [
                'FOLIO_MICROSIP' => $folio_microsip,
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => 0
            ]);

            $error_info_clear = $database->error();
            if (!empty($error_info_clear[2])) {
                $codigo_error = 'BDC-000015';
                $mensaje_error = 'Error al limpiar prioridad y horario: ' . $error_info_clear[2];
                $tipo_error = 'CONSULTA SQL';
                return false;
            }
        }

        // Actualización principal del status
        $update_stmt = $database->update('TBL_CUSTOM_DABAR_PEDIDOS', $data_update, [
            'FOLIO_MICROSIP' => $folio_microsip,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        $error_info = $database->error();
        if(!empty($error_info[2]))
        {
            $codigo_error = 'BDC-000013';
            $mensaje_error = 'Error al actualizar el pedido: ' . $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(method_exists($update_stmt, 'rowCount') && $update_stmt->rowCount() === 0)
        {
            $codigo_error = 'NDC-000003';
            $mensaje_error = 'No se encontró el pedido o no hubo cambios.';
            $tipo_error = 'ACTUALIZACION SIN CAMBIOS';
            return false;
        }

        // Datos de salida
        $data = [
            'folio_microsip' => $folio_microsip,
            'status' => $nuevo_status,
            'filas_afectadas' => $update_stmt->rowCount()
        ];

        return true;
    }, true);

    if(!$respuesta)
    {
        $response = [
            'response' => 'error',
            'title' => 'No fue posible actualizar el estado',
            'message' => $mensaje_error ?: 'Error al actualizar el estado del pedido',
            'data' => null,
            'codigo_error' => $codigo_error
        ];

        print_r(json_encode($response));
        return;
    }

    $response = [
        'response' => 'success',
        'title' => 'Estado actualizado',
        'message' => 'El estado del pedido se actualizó correctamente.',
        'data' => $data
    ];

    print_r(json_encode($response));
}, $entidad . '_put_actualizar_estado_pedido');

$router->map('PUT', "$entidad/actualizar_prioridad_pedido_por_slots/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $other_returns = [];
    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$other_returns) {
        $slot = isset($_GET['slot']) ? trim($_GET['slot']) : (isset($_REQUEST['slot']) ? trim($_REQUEST['slot']) : null);
        if (!in_array($slot, ['SLOT_0800', 'SLOT_0930', 'SLOT_1730'], true))
        {
            $codigo_error = 'NDC-PRIO-0001';
            $mensaje_error = 'Debe especificar un slot válido (SLOT_0800, SLOT_0930 o SLOT_1730) para ejecutar el recálculo de prioridad. Slot recibido: ' . ($slot !== null ? $slot : 'null');
            $tipo_error = 'SLOT_INVALIDO';
            return false;
        }
        // 2) Cargar feriados oficiales en una ventana acotada hacia atrás
        // Máximo de días hábiles que usamos en las reglas
        // Para no quedarnos cortos si hay varios feriados seguidos, usamos
        $fecha_hoy_dt = new DateTime('today');
        $fecha_hoy_str = $fecha_hoy_dt->format('Y-m-d');
        $fecha_desde_dt = clone $fecha_hoy_dt;
        $fecha_desde_dt->modify('-15 days');
        $fecha_desde_str = $fecha_desde_dt->format('Y-m-d');
        // Feriados
        $rows_feriados = $database->select("TBL_KUBOTIX_CATALOGO_DIAS_FERIADOS",
                                                                                [
                                                                                    "FECHA"
                                                                                ],
                                                                                [
                                                                                    "AND" =>
                                                                                            [
                                                                                                "FECHA[>=]" => $fecha_desde_str,
                                                                                                "FECHA[<=]" => $fecha_hoy_str,
                                                                                                "FECHA_INICIO_VIGENCIA[<=]" => $fecha_hoy_str
                                                                                            ]
                                                                                ]
                                        );
        if (!is_array($rows_feriados))
        {
            $codigo_error = 'BDC-PRIO-0003';
            $mensaje_error = 'No se pudieron obtener los días feriados para el recálculo de prioridad.';
            $tipo_error = 'CONSULTA SQL';
            return false;
        }
        $feriados_index = [];
        foreach ($rows_feriados as $row)
        {
            if (!empty($row['FECHA']))
            {
                $feriados_index[$row['FECHA']] = true;
            }
        }
        $ventana_habiles = 6;

        $hoy_virtuales = [];
        $cursor = new DateTime('today');

        while (count($hoy_virtuales) < $ventana_habiles)
        {
            $dow = (int) $cursor->format('w');
            $ymd = $cursor->format('Y-m-d');

            if ($dow !== 0 && $dow !== 6 && !isset($feriados_index[$ymd]))
            {
                $hoy_virtuales[] = clone $cursor;
            }

            $cursor->modify('-1 day');
        }
        // 3) Función local para restar días hábiles
        $restar_dias_habiles_desde = function ($n, DateTime $base_dt) use ($feriados_index)
        {
            $fecha = clone $base_dt;
            while ($n > 0)
            {
                $fecha->modify('-1 day');
                $dow = (int) $fecha->format('w');
                $ymd = $fecha->format('Y-m-d');

                if ($dow === 0 || $dow === 6) { continue; }
                if (isset($feriados_index[$ymd])) { continue; }

                $n--;
            }
            return $fecha->format('Y-m-d');
        };
        // 4) Calcular fechas relativas usando días hábiles
        $fecha_hoy = $fecha_hoy_str;

        $fecha_menos_1 = $restar_dias_habiles_desde(1, $fecha_hoy_dt);
        $fecha_menos_2 = $restar_dias_habiles_desde(2, $fecha_hoy_dt);
        $fecha_menos_3 = $restar_dias_habiles_desde(3, $fecha_hoy_dt);
        $fecha_menos_4 = $restar_dias_habiles_desde(4, $fecha_hoy_dt);
        // 5) Preparar resumen
        $resumen = [
            'slot' => $slot,
            'fecha_hoy' => $fecha_hoy,
            'instancia_usada' => $INSTANCIA,
            'actualizados_extrema' => 0,
            'actualizados_alta' => 0,
            'actualizados_critica' => 0,
            'fechas_objetivo' => [],
            'feriados_considerados' => array_keys($feriados_index)
        ];
        // 6) Helper para ejecutar UPDATE puro con PDO
        $pdo = $database->pdo;
        $ejecutar_update_prioridad = function ($sql, $params, &$codigo_error, &$mensaje_error, &$tipo_error) use ($pdo)
        {
            $stmt = $pdo->prepare($sql);
            if(!$stmt)
            {
                $error_info = $pdo->errorInfo();
                $codigo_error = 'BDC-PRIO-0001';
                $mensaje_error = 'No se pudo preparar la consulta de actualización de prioridad: ' . $error_info[2];
                $tipo_error = 'CONSULTA SQL';
                return false;
            }
            $ok_exec = $stmt->execute($params);
            if(!$ok_exec)
            {
                $error_info = $stmt->errorInfo();
                if (!empty($error_info[2]))
                {
                    $codigo_error = 'BDC-PRIO-0002';
                    $mensaje_error = 'Error al ejecutar actualización de prioridad: ' . $error_info[2];
                    $tipo_error = 'CONSULTA SQL';
                    return false;
                }
            }
            return $stmt->rowCount();
        };
        // 7) Aplicar reglas según SLOT URL
        switch($slot)
        {
            case 'SLOT_0800':
                $sql_extrema_am = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'EXTREMA'
                    WHERE ID_INSTANCIA = :instancia
                        AND ARCHIVADO = 0
                        AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                        AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                        AND HORARIO_RECEPCION = 'AM'
                        AND DATE(FECHA) = :fecha_obj";

                $sql_extrema_pm = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'EXTREMA'
                    WHERE ID_INSTANCIA = :instancia
                        AND ARCHIVADO = 0
                        AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                        AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                        AND HORARIO_RECEPCION = 'PM'
                        AND DATE(FECHA) = :fecha_obj";

                /*
                    Backfill de 6 días hábiles:
                    - AM -> hoy_virtual - 3 hábiles
                    - PM -> hoy_virtual - 4 hábiles
                    Se deduplican fechas para no ejecutar UPDATE redundantes.
                */
                $fechas_am = [];
                $fechas_pm = [];

                foreach ($hoy_virtuales as $hoy_virtual_dt)
                {
                    $fecha_obj_am = $restar_dias_habiles_desde(3, $hoy_virtual_dt);
                    $fecha_obj_pm = $restar_dias_habiles_desde(4, $hoy_virtual_dt);

                    $fechas_am[$fecha_obj_am] = true;
                    $fechas_pm[$fecha_obj_pm] = true;
                }

                $resumen['fechas_objetivo'] = [
                    'extrema_am' => array_values(array_keys($fechas_am)),
                    'extrema_pm' => array_values(array_keys($fechas_pm))
                ];

                $total_actualizados_extrema = 0;

                foreach (array_keys($fechas_am) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_extrema_am,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_extrema += (int) $filas;
                }

                foreach (array_keys($fechas_pm) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_extrema_pm,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_extrema += (int) $filas;
                }

                $resumen['actualizados_extrema'] = $total_actualizados_extrema;

                break;
            case 'SLOT_0930':
                $sql_alta_am = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'ALTA'
                    WHERE ID_INSTANCIA = :instancia
                        AND ARCHIVADO = 0
                        AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                        AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                        AND HORARIO_RECEPCION = 'AM'
                        AND DATE(FECHA) = :fecha_obj
                        AND (PRIORIDAD IS NULL OR UPPER(PRIORIDAD) NOT IN ('EXTREMA', 'CRITICA', 'ALTA'))";

                /*
                    Backfill de 6 días hábiles:
                    - AM -> hoy_virtual - 1 hábil
                    Se deduplican fechas para no ejecutar UPDATE redundantes.
                */
                $fechas_obj = [];

                foreach ($hoy_virtuales as $hoy_virtual_dt)
                {
                    $fecha_obj = $restar_dias_habiles_desde(1, $hoy_virtual_dt);
                    $fechas_obj[$fecha_obj] = true;
                }

                $resumen['fechas_objetivo'] = [
                    'alta_am' => array_values(array_keys($fechas_obj))
                ];

                $total_actualizados_alta = 0;

                foreach (array_keys($fechas_obj) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_alta_am,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_alta += (int) $filas;
                }

                $resumen['actualizados_alta'] = $total_actualizados_alta;

                break;
            case 'SLOT_1730':
                $sql_critica_am = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'CRITICA'
                    WHERE ID_INSTANCIA = :instancia
                    AND ARCHIVADO = 0
                    AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                    AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                    AND HORARIO_RECEPCION = 'AM'
                    AND DATE(FECHA) = :fecha_obj
                    AND (PRIORIDAD IS NULL OR UPPER(PRIORIDAD) NOT IN ('EXTREMA', 'CRITICA'))";

                $sql_alta_pm_2dias = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'ALTA'
                    WHERE ID_INSTANCIA = :instancia
                    AND ARCHIVADO = 0
                    AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                    AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                    AND HORARIO_RECEPCION = 'PM'
                    AND DATE(FECHA) = :fecha_obj
                    AND (PRIORIDAD IS NULL OR UPPER(PRIORIDAD) NOT IN ('EXTREMA', 'CRITICA', 'ALTA'))";

                $sql_critica_pm_3dias = "UPDATE TBL_CUSTOM_DABAR_PEDIDOS
                    SET PRIORIDAD = 'CRITICA'
                    WHERE ID_INSTANCIA = :instancia
                    AND ARCHIVADO = 0
                    AND (FOLIO_MICROSIP LIKE 'DA%' OR FOLIO_MICROSIP LIKE 'PD%')
                    AND UPPER(STATUS) NOT IN ('CANCELADO', 'CANCELADA')
                    AND HORARIO_RECEPCION = 'PM'
                    AND DATE(FECHA) = :fecha_obj
                    AND (PRIORIDAD IS NULL OR UPPER(PRIORIDAD) NOT IN ('EXTREMA', 'CRITICA'))";

                /*
                    Backfill de 6 días hábiles:
                    - AM crítica -> hoy_virtual - 2 hábiles
                    - PM alta    -> hoy_virtual - 2 hábiles
                    - PM crítica -> hoy_virtual - 3 hábiles
                    Se deduplican fechas para no ejecutar UPDATE redundantes.
                */
                $fechas_critica_am = [];
                $fechas_alta_pm = [];
                $fechas_critica_pm = [];

                foreach ($hoy_virtuales as $hoy_virtual_dt)
                {
                    $fecha_menos_2 = $restar_dias_habiles_desde(2, $hoy_virtual_dt);
                    $fecha_menos_3 = $restar_dias_habiles_desde(3, $hoy_virtual_dt);

                    $fechas_critica_am[$fecha_menos_2] = true;
                    $fechas_alta_pm[$fecha_menos_2] = true;
                    $fechas_critica_pm[$fecha_menos_3] = true;
                }

                $resumen['fechas_objetivo'] = [
                    'critica_am' => array_values(array_keys($fechas_critica_am)),
                    'alta_pm' => array_values(array_keys($fechas_alta_pm)),
                    'critica_pm' => array_values(array_keys($fechas_critica_pm))
                ];

                $total_actualizados_critica = 0;
                $total_actualizados_alta = 0;

                foreach (array_keys($fechas_critica_am) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_critica_am,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_critica += (int) $filas;
                }

                foreach (array_keys($fechas_alta_pm) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_alta_pm_2dias,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_alta += (int) $filas;
                }

                foreach (array_keys($fechas_critica_pm) as $fecha_obj)
                {
                    $filas = $ejecutar_update_prioridad(
                        $sql_critica_pm_3dias,
                        [
                            ':instancia' => $INSTANCIA,
                            ':fecha_obj' => $fecha_obj
                        ],
                        $codigo_error,
                        $mensaje_error,
                        $tipo_error
                    );

                    if ($filas === false)
                    {
                        return false;
                    }

                    $total_actualizados_critica += (int) $filas;
                }

                $resumen['actualizados_critica'] = $total_actualizados_critica;
                $resumen['actualizados_alta'] = $total_actualizados_alta;
                break;
            default:
                $codigo_error = 'NDC-PRIO-0003';
                $mensaje_error = 'No se pudo determinar el slot de recálculo de prioridad.';
                $tipo_error = 'SLOT_INVALIDO';
                return false;
        }
        $other_returns = $resumen;
        return true;
    }, true);
    if (!$respuesta)
    {
        $slot_error = isset($_GET['slot']) ? trim($_GET['slot']) : (isset($_REQUEST['slot']) ? trim($_REQUEST['slot']) : 'N/A');
        $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO, $slot_error)
        {
            $mensaje_error_con_slot = $mensaje_error . ' | Slot: ' . $slot_error;
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "TIPO" => $tipo_error,
                                                                    "CODIGO" => $codigo_error,
                                                                    "DESCRIPCION" => $mensaje_error_con_slot,
                                                                    "RUTA_SERVICIO" => "PUT::/actualizar_prioridad_pedido_por_slots/",
                                                                    "UBICACION_ARCHIVO" => "dabar.php",
                                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                                ]
                            );
            $id_error = $database->id();
            return true;
        }, true);
        echo json_encode([
                            "response" => "error",
                            "title" => "Error en recálculo de prioridad",
                            "message" => "No se pudo ejecutar el recálculo de prioridad. <br><br><b>Reporte este código a soporte:</b> <span class='font-size-h4 text-dark'>{$id_error}</span>"
                        ]);
        return;
    }
    $slot_usado = isset($other_returns['slot']) ? $other_returns['slot'] : (isset($_GET['slot']) ? trim($_GET['slot']) : (isset($_REQUEST['slot']) ? trim($_REQUEST['slot']) : 'N/A'));
    $database->action(function($database) use ($INSTANCIA, $USUARIO, $slot_usado, $other_returns)
    {
        $mensaje_exito = 'Recálculo de prioridad ejecutado correctamente. Slot: ' . $slot_usado;
        if(isset($other_returns['actualizados_extrema']) || isset($other_returns['actualizados_alta']) || isset($other_returns['actualizados_critica']))
        {
            $mensaje_exito .= ' | Actualizados EXTREMA: ' . (isset($other_returns['actualizados_extrema']) ? $other_returns['actualizados_extrema'] : 0);
            $mensaje_exito .= ' | Actualizados ALTA: ' . (isset($other_returns['actualizados_alta']) ? $other_returns['actualizados_alta'] : 0);
            $mensaje_exito .= ' | Actualizados CRITICA: ' . (isset($other_returns['actualizados_critica']) ? $other_returns['actualizados_critica'] : 0);
        }
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "TIPO" => "INFO",
                                                            "CODIGO" => "OK EN MI API",
                                                            "DESCRIPCION" => $mensaje_exito,
                                                            "RUTA_SERVICIO" => "PUT::/actualizar_prioridad_pedido_por_slots/",
                                                            "UBICACION_ARCHIVO" => "dabar.php",
                                                            "USUARIO_INCIDENCIA" => 'MICROSIP'
                                                        ]
                    );
        return true;
    }, true);
    echo json_encode([
        "response" => "success",
        "title" => "Prioridades recalculadas",
        "message" => "El recálculo de prioridades se ejecutó correctamente para el slot indicado.",
        "data" => $other_returns
    ]);
}, $entidad."_put_actualizar_prioridad_pedido_por_slots");

$router->map('POST', "$entidad/log_error_estructurado/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = [
        "TIPO", "CODIGO", "DESCRIPCION", "UBICACION_ARCHIVO", "PRIORITARIO"
    ];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function ($database) use (
        &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO,
        &$insert_objeto, &$columnas_permitidas, &$other_returns
    ) {
        $keys = array_keys($insert_objeto);
        $campos_invalidos = array_diff($keys, $columnas_permitidas);
        if ($campos_invalidos) {
            $codigo_error = "ERR-PAYLOAD-001";
            $mensaje_error = "Campos no permitidos: " . implode(", ", $campos_invalidos);
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["campos_invalidos"] = $campos_invalidos;
            return false;
        }

        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_INCIDENCIA"] = $USUARIO;
        $insert_objeto["RUTA_SERVICIO"] = "POST::/actualizar_DB_Clever/";

        $data_insert = $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", $insert_objeto);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "SQL-ERR-001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_objeto;
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Error registrado correctamente",
            "message" => "Se registró el error exitosamente.",
            "data" => $other_returns
        ];
    } else {
        // Si falla la inserción, intenta registrar el propio error del log
        $respuesta_log_errores = $database->action(function ($database) use (
            &$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO
        ) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "POST::/log_error_estructurado/insert_error/",
                "UBICACION_ARCHIVO" => "dabar.php",
                "USUARIO_INCIDENCIA" => 'MICROSIP'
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

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "Error al registrar incidente",
                "message" => "Ocurrió un problema al guardar el error. <br><br>Contacte a soporte y facilite el número de seguimiento: <br><span class='font-size-h4 text-dark'>{$id_error}</span>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error fatal al guardar",
                "message" => "No se pudo guardar el error ni registrar el fallo. <br>Código: <b>{$codigo_error}</b><br>Mensaje: <b>{$mensaje_error}</b>"
            ];
        }
    }

    echo json_encode($response);
}, $entidad . "_log_error_estructurado_insert_error");

// ============= FIN DE APIS CONECCION A MICROSIP ==========================
