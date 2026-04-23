<?php

function encryptMessage($message, $key = null) {
    if ($key === null){
        $key = '1d13a38e31018a53a8567f5c2437d54e';
    }

    $cipher = 'aes-256-cbc';
    $iv = random_bytes(openssl_cipher_iv_length($cipher));
    $encrypted = openssl_encrypt($message, $cipher, $key, 0, $iv);

    return base64_encode($iv . $encrypted);
}

function decryptMessage($encryptedMessage, $key = null) {
    if ($key === null) {
        $key = '1d13a38e31018a53a8567f5c2437d54e';
    }

    $cipher = 'aes-256-cbc';
    $data = base64_decode($encryptedMessage);

    if ($data === false) {
        return false;
    }

    $iv_length = openssl_cipher_iv_length($cipher);
    $iv = substr($data, 0, $iv_length);
    $encrypted = substr($data, $iv_length);

    return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
}

//  ============== RUTA SERVICIOS
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Medoo\Medoo;
use PHPixie\Slice\Data;

$entidad = "public/blogui";

/**
 * Helper para identificar menciones de articulos en el contenido de un articulo o comentario.
 */
function extractMentionedArticleIds($html) {
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $xpath = new DOMXPath($doc);
    $nodes = $xpath->query("//a[@href]");
    $ids = [];

    foreach ($nodes as $a) {
        $href = $a->getAttribute('href');
        $parts = parse_url($href);
        $q = [];

        if (!empty($parts['query'])) {
            parse_str($parts['query'], $q);
        }
 
        // Aceptar solo mention=article o mention=article-in-comment
        if (
            !empty($q['mention']) &&
            in_array($q['mention'], ['article', 'article-in-comment'], true) &&
            !empty($q['id'])
        ) {
            $ids[] = (int)$q['id'];
        }
    }

    // Eliminar duplicados y reindexar
    return array_values(array_unique($ids));
}

/**
 * Helper para enviar notificaciones por email para menciones
 */
function sendMentionEmailNotification(
    Medoo $db,
    int $instanciaId,
    int $toUserId,
    int $fromUserId,
    string $notificationType,
    int $sourceArticleId,
    ?int $commentId = null
): bool {
    global $mailjet, $mailjet_resources;

    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }

    // Verificar si el usuario receptor tiene notificaciones activadas
    $userEmailSettings = $db->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $instanciaId,
        "ID" => $toUserId
    ]);

    if (!$userEmailSettings || $userEmailSettings != 1) {
        return false;
    }

    // Datos del usuario receptor
    $receiverUser = $db->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "NOMBRE",
        "EMAIL",
        "FOTO_PERFIL"
    ], [
        "ID_INSTANCIA" => $instanciaId,
        "ID" => $toUserId
    ]);

    if (!$receiverUser || !$receiverUser['EMAIL']) {
        return false;
    }

    // Datos del usuario que menciona
    $fromUser = $db->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "NOMBRE",
        "FOTO_PERFIL"
    ], [
        "ID_INSTANCIA" => $instanciaId,
        "ID" => $fromUserId
    ]);

    if (!$fromUser) {
        return false;
    }

    // Datos del artículo donde está la mención — AQUI SE OBTIENE EL TITULO
    $articulo = $db->get("TBL_CUSTOM_BLOGUI_ARTICULOS", [
        "TITULO"
    ], [
        "ID_INSTANCIA" => $instanciaId,
        "ID" => $sourceArticleId
    ]);

    // Decodificar emojis si hay título
    $titulo_articulo = $articulo && $articulo["TITULO"]
        ? descifrarEmojis($articulo["TITULO"])
        : "";

    // Tipos de notificación
    $emailData = [];
    switch ($notificationType) {
        case 'mention-blogui':
            $emailData = [
                'subject' => '¡Tu blogui ha sido mencionado!',
                'tipo_interaccion' => 'ha mencionado tu blogui en su',
                'contenido_interactuado' => 'Artículo'
            ];
            break;
        case 'mention-blogui-comment':
            $emailData = [
                'subject' => '¡Tu blogui ha sido mencionado en un comentario!',
                'tipo_interaccion' => 'ha mencionado tu blogui en un',
                'contenido_interactuado' => 'Comentario'
            ];
            break;
        case 'mention-user':
            $emailData = [
                'subject' => '¡Has sido mencionado!',
                'tipo_interaccion' => 'te ha mencionado',
                'contenido_interactuado' => 'Artículo'
            ];
            break;
        case 'mention-user-comment':
            $emailData = [
                'subject' => '¡Has sido mencionado en un comentario!',
                'tipo_interaccion' => 'te ha mencionado en un',
                'contenido_interactuado' => 'Comentario'
            ];
            break;
        default:
            return false;
    }

    // URL del sitio
    $sitio_url = $db->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
        "ID_INSTANCIA" => $instanciaId,
        "KEY" => "SitioBlogui"
    ]) ?? "https://blogui.com";

    // Link al artículo o comentario
    $link = $sitio_url . "/articulo?id=" . $sourceArticleId;
    if ($commentId) {
        $link .= "&edit=false#comentario-" . $commentId;
    }

    // Armado del email
    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $receiverUser['EMAIL'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => $emailData['subject'],
                'Variables' => [
                    'imagen_circular' => $fromUser['FOTO_PERFIL'] ?? '',
                    'usuario_receptor' => $receiverUser['NOMBRE'],
                    'usuario_interactor' => $fromUser['NOMBRE'],
                    'tipo_interaccion' => $emailData['tipo_interaccion'],
                    'contenido_interactuado' => $emailData['contenido_interactuado'],
                    'titulo_articulo' => $titulo_articulo,   // ← AQUI SE ENVIA
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $envio_response = $email_result->getData()['Messages'][0];
        return $envio_response['Status'] === 'success';
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Helper para crear o reactivar notificaciones "mention-blogui" "mention-blogui-comment".
 */
function notifyArticleMentions(
    Medoo $db,
    int $instanciaId,
    int $fromUserId,
    int $sourceArticleId,
    array $mentionedArticleIds,
    ?int $commentId = null
): array {
    $mentionedArticleIds = array_values(array_unique(array_map('intval', $mentionedArticleIds)));

     // Determinar tipo según si viene de comentario o artículo
    $tipo = $commentId !== null ? 'mention-blogui-comment' : 'mention-blogui';

    // Traer autores de los artículos mencionados
    $rows = $db->select('TBL_CUSTOM_BLOGUI_ARTICULO', ['ID','AUTHOR'], ['ID'=>$mentionedArticleIds]);
    $byId = [];
    foreach ($rows as $r) $byId[(int)$r['ID']] = (int)$r['AUTHOR'];

    // Notificaciones de menciones existentes para ese articulo o comentario
    $currentNotifications = $db->select('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', [
        'ID', 'FROM_ARTICLE'
    ], [
        'AND' => [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'FROM_USER'    => $fromUserId,
            'ID_ARTICLE'   => $sourceArticleId,
            'ID_COMMENT'   => $commentId,
            'ARCHIVADO'    => 0
        ]
    ]);

    $created=[]; $reactivated=[]; $existing=[]; $skipped=[]; $toArchive = []; $archived = [];

    // Determina cuáles notificaciones deben ser archivadas (en caso que se retiren menciones)
    foreach ($currentNotifications as $r) {
        $fromArticle = (int)$r['FROM_ARTICLE'];
        if (!isset($byId[$fromArticle])) {
            $toArchive[] = (int)$r['ID'];
        }
    }

    // Archiva las notificaciones de menciones retiradas
    if ($toArchive) {
        $db->update('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', [
            'ARCHIVADO' => 1,
            'NUEVA'     => 0,
            'VISTO'     => 1
        ], [
            'ID' => $toArchive
        ]);
        $archived = $toArchive;
    }

    // Si no hay menciones o todas fueron removidas se detiene el procesamiento
    if (!$mentionedArticleIds) return compact('created', 'reactivated', 'existing', 'skipped', 'archived');

    foreach ($mentionedArticleIds as $targetArticleId) {
        if (!isset($byId[$targetArticleId])) {
            $skipped[] = ['articleId'=>$targetArticleId, 'reason'=>'article_not_found'];
            continue;
        }
        $toUserId = $byId[$targetArticleId];

        // ¿Ya existe?
        $row = $db->get('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', ['ID','ARCHIVADO'], [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'ID_USUARIO'   => $toUserId,
            'FROM_USER'    => $fromUserId,
            'ID_ARTICLE'   => $sourceArticleId,  // el artículo donde está la mención
            'FROM_ARTICLE' => $targetArticleId,      // el artículo mencionado
            'ID_COMMENT'   => $commentId,
        ]);

        if ($row) {
            if ((int)$row['ARCHIVADO'] === 1) {
                $db->update('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', [
                    'ARCHIVADO' => 0,
                    'NUEVA'      => 1,
                    'VISTO'      => 0
                ], ['ID'=>(int)$row['ID']]);
                $reactivated[] = (int)$row['ID'];
            } else {
                $existing[] = (int)$row['ID'];
            }
            continue;
        }

        // Crear nueva
        $db->insert('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'ID_USUARIO'   => $toUserId,        // destinatario (autor del mencionado)
            'FROM_USER'    => $fromUserId,      // quien menciona
            'NUEVA'        => 1,
            'VISTO'        => 0,
            'ID_ARTICLE'   => $sourceArticleId,  // el artículo donde está la mención
            'FROM_ARTICLE' => $targetArticleId,      // el artículo mencionado
            'ID_COMMENT'   => $commentId,
            'ARCHIVADO'   => 0
        ]);
        $notificationId = (int)$db->id();
        $created[] = $notificationId;
        
        // Enviar notificación por email
        sendMentionEmailNotification($db, $instanciaId, $toUserId, $fromUserId, $tipo, $sourceArticleId, $commentId);
    }

    return compact('created', 'reactivated', 'existing', 'skipped', 'archived');
}

function extractMentionedUserIds($html) {
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $xpath = new DOMXPath($doc);
    $nodes = $xpath->query("//a[@href]");
    $ids = [];
    foreach ($nodes as $a) {
        $href = $a->getAttribute('href');
        $parts = parse_url($href);
        $q = [];
        if (!empty($parts['query'])) parse_str($parts['query'], $q);
        if (!empty($q['mention']) && in_array($q['mention'], ['user','user-in-comment'], true) && !empty($q['id'])) {
            $ids[] = (int)$q['id'];
        }
    }
    return array_values(array_unique($ids));
}

function notifyUserMentions(
    Medoo $db,
    int $instanciaId,
    int $fromUserId,
    int $sourceArticleId,
    array $mentionedUserIds,
    ?int $commentId = null
): array {
    $mentionedUserIds = array_values(array_unique(array_map('intval', $mentionedUserIds)));
    $tipo = $commentId !== null ? 'mention-user-comment' : 'mention-user';

    if (!$mentionedUserIds) return ['created'=>[], 'reactivated'=>[], 'existing'=>[], 'archived'=>[]];

    // Notificaciones activas actuales para decidir cuáles archivar
    $current = $db->select('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', ['ID','ID_USUARIO'], [
        'AND' => [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'FROM_USER'    => $fromUserId,
            'ID_ARTICLE'   => $sourceArticleId,
            'ID_COMMENT'   => $commentId,
            'ARCHIVADO'    => 0
        ]
    ]);

    $keep = array_flip($mentionedUserIds);
    $toArchive = [];
    foreach ($current as $r) if (!isset($keep[(int)$r['ID_USUARIO']])) $toArchive[] = (int)$r['ID'];
    $archived = [];
    if ($toArchive) {
        $db->update('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', ['ARCHIVADO'=>1,'NUEVA'=>0,'VISTO'=>1], ['ID'=>$toArchive]);
        $archived = $toArchive;
    }

    $created=[]; $reactivated=[]; $existing=[];
    foreach ($mentionedUserIds as $toUserId) {
        $row = $db->get('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', ['ID','ARCHIVADO'], [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'ID_USUARIO'   => $toUserId,
            'FROM_USER'    => $fromUserId,
            'ID_ARTICLE'   => $sourceArticleId,
            'ID_COMMENT'   => $commentId,
        ]);

        if ($row) {
            if ((int)$row['ARCHIVADO'] === 1) {
                $db->update('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', ['ARCHIVADO'=>0,'NUEVA'=>1,'VISTO'=>0], ['ID'=>(int)$row['ID']]);
                $reactivated[] = (int)$row['ID'];
            } else {
                $existing[] = (int)$row['ID'];
            }
            continue;
        }

        $db->insert('TBL_CUSTOM_BLOGUI_NOTIFICACIONES', [
            'TIPO'         => $tipo,
            'ID_INSTANCIA' => $instanciaId,
            'ID_USUARIO'   => $toUserId,
            'FROM_USER'    => $fromUserId,
            'NUEVA'        => 1,
            'VISTO'        => 0,
            'ID_ARTICLE'   => $sourceArticleId,
            'ID_COMMENT'   => $commentId,
            'ARCHIVADO'    => 0
        ]);
        $notificationId = (int)$db->id();
        $created[] = $notificationId;
        
        // Enviar notificación por email
        sendMentionEmailNotification($db, $instanciaId, $toUserId, $fromUserId, $tipo, $sourceArticleId, $commentId);
    }

    return compact('created','reactivated','existing','archived');
}
/**
 * Extrae el ID del grupo asociado a un artículo
 * 
 * @param Medoo $database Instancia de la base de datos
 * @param int $instancia ID de la instancia
 * @param int $articuloId ID del artículo
 * @return int|null ID del grupo o null si no está asociado a ninguno
 */
function extractArticleGroupId($database, $instancia, $articuloId) {
    $publicacion = $database->get(
        "TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES",
        ["ID_GRUPO"],
        [
            "ID_ARTICULO" => $articuloId,
            "ID_INSTANCIA" => $instancia
        ]
    );
    
    return $publicacion ? (int)$publicacion['ID_GRUPO'] : null;
}
/**
 * Notifica a los miembros del grupo cuando se publica un artículo
 * Solo notifica si el artículo está completamente publicado (STATUS = 1)
 * 
 * @param Medoo $database Instancia de la base de datos
 * @param int $instancia ID de la instancia
 * @param int $idGrupo ID del grupo
 * @param int $idAutor ID del autor del artículo
 * @param int $idArticulo ID del artículo publicado
 */
function notifyGroupPublication($database, $instancia, $idGrupo, $idAutor, $idArticulo) {
    $articulo = $database->get(
        "TBL_CUSTOM_BLOGUI_ARTICULO",
        ["STATUS"],
        ["ID" => $idArticulo]
    );
    
    // Solo notificar si está publicado
    if (!$articulo || $articulo['STATUS'] != 1) {
        return;
    }
    
    // Obtener miembros del grupo excepto el autor
    $miembros = $database->select(
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS",
        ["ID_MIEMBRO"],
        [
            "ID_GRUPO" => $idGrupo,
            "ID_INSTANCIA" => $instancia,
            "ESTADO" => 'aceptado',
            "ID_MIEMBRO[!]" => $idAutor
        ]
    );

    if (!$miembros || count($miembros) == 0) {
        return;
    }

    // Crear notificaciones para cada miembro
    foreach ($miembros as $m) {
        $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
            "ID_INSTANCIA" => $instancia,
            "ID_USUARIO" => $m["ID_MIEMBRO"],
            "FROM_USER" => $idAutor,
            "TIPO" => "group-publication",
            "NUEVA" => 1,
            "VISTO" => 0,
            "ID_ARTICLE" => $idArticulo,
            "ID_SUGGESTION" => $idGrupo,
            "ARCHIVADO" => 0,
        ]);
    }
}

/**
 * Acción interna para crear un artículo de Blogui.
 * Se usa en la creación global y en la creación desde grupos de lectura.
 *
 * - Respeta la lógica original de creación.
 * - Si $blogui_id_grupo_actual > 0, fuerza PRIVACIDAD "oculta" para el artículo (valor 3 en la tabla de artículos).
 *   PRIVACIDAD = 3 está reservado como estado interno de "artículos exclusivos de grupos de lectura";
 *   el esquema de base de datos (TINYINT(4) con valores 0,1,2) permanece sin cambios.
 * - Cuando PRIVACIDAD = 3, crea el vínculo correspondiente en TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES con PRIVACIDAD = 'oculto'.
 */
function bloguiCrearArticuloAction(Medoo $database) {
    global $INSTANCIA, $articulo_blogui, $categoria, $response, $blogui_id_grupo_actual, $blogui_id_grupo_publicacion;

    // Forzar uso de utf8mb4 para que se guarden emojis correctamente
    $pdo = $database->pdo;
    $pdo->exec("SET NAMES utf8mb4");

    // Manejo de categoría (igual a lógica existente)
    $categoria = $articulo_blogui->categoria ?? null;

    if (is_object($categoria) && isset($categoria->NOMBRE)) {
        $categoria->RESULT = $database->insert("TBL_CUSTOM_BLOGUI_CATEGORIA", [
            "NOMBRE" => $categoria->NOMBRE
        ]);
        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "error" => "Error al crear categoria"];
            return false;
        }
    }

    if (is_object($categoria) && isset($categoria->RESULT)) {
        $categoria->ID = $database->id();
        $articulo_blogui->categoria = $categoria->ID;
    }

    // Determinar privacidad numérica
    $requestedPrivacidad = isset($articulo_blogui->privacidad) ? (int)$articulo_blogui->privacidad : 0;
    if (!empty($blogui_id_grupo_actual) && (int)$blogui_id_grupo_actual > 0) {
        // Valor 3 reservado para contenidos "ocultos" de grupos de lectura
        $requestedPrivacidad = 3;
        $articulo_blogui->privacidad = $requestedPrivacidad;
    }

    $columns = [
        "AUTHOR"       => $articulo_blogui->author,
        "TITULO"       => $articulo_blogui->titulo,
        "DESCRIPCION"  => $articulo_blogui->descripcion,
        "CONTENIDO"    => $articulo_blogui->contenido . '',
        "ID_CATEGORIA" => $articulo_blogui->categoria,
        "ETIQUETAS"    => $articulo_blogui->tags,
        "TIEMPO_LECTURA" => $articulo_blogui->time,
        "APTO_MENORES" => $articulo_blogui->is_suitable,
        "ASISTIDO_IA"  => $articulo_blogui->is_IA,
        "ID_COLOR"     => 2,
        "PRIVACIDAD"   => $requestedPrivacidad
    ];

    date_default_timezone_set('America/Mexico_City');

    // Generar URL_TOKEN solo para artículos con privacidad "por enlace" (valor 2)
    if ($requestedPrivacidad === 2) {
        $columns["URL_TOKEN"] = bin2hex(random_bytes(32));
    }

    // Status y fecha de publicación
    if (isset($articulo_blogui->status) && $articulo_blogui->status == 1) {
        $columns["STATUS"] = 1;
        $columns["FECHA_PUBLICACION"] = date("Y-m-d H:i:s");
    }
    if (isset($articulo_blogui->status) && $articulo_blogui->status == -1) {
        $timestamp = strtotime($articulo_blogui->fecha_publicacion ?? '');
        if ($timestamp !== false) {
            $columns["FECHA_PUBLICACION"] = date("Y-m-d H:i:s", $timestamp);
            $columns["STATUS"] = -1;
        }
    }

    // Insertar artículo
    $database->insert("TBL_CUSTOM_BLOGUI_ARTICULO", $columns);

    if ($database->error()[1] > 0) {
        http_response_code(500);
        $response = ["response" => "error", "error" => "Error al crear artículo"];
        return false;
    }

    $articulo_blogui->id = (int)$database->id();

    // Si está asociado a un grupo de lectura, crear la relación en TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES
    $blogui_id_grupo_publicacion = null;
    if (!empty($blogui_id_grupo_actual) && (int)$blogui_id_grupo_actual > 0) {
        $database->insert("TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES", [
            "ID_INSTANCIA"       => $INSTANCIA,
            "ID_ARTICULO"        => $articulo_blogui->id,
            "ID_GRUPO"           => (int)$blogui_id_grupo_actual,
            "ID_AUTOR"           => $articulo_blogui->author,
            "PRIVACIDAD"         => 'oculto',
            "FECHA_PUBLICACION"  => $database->raw("CURRENT_TIMESTAMP"),
            "USUARIO_CREACION"   => (string)$articulo_blogui->author,
            "USUARIO_ACTUALIZACION" => (string)$articulo_blogui->author
        ]);

        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "error" => "Error al vincular artículo con el grupo"];
            return false;
        }

        $blogui_id_grupo_publicacion = (int)$database->id();
        $articulo_blogui->id_grupo_publicacion = $blogui_id_grupo_publicacion;
    }

    // Procesar notificaciones para menciones de otros artículos en este artículo
    $mentionedArticleIds = extractMentionedArticleIds($articulo_blogui->contenido);
    notifyArticleMentions($database, $INSTANCIA, $articulo_blogui->author, $articulo_blogui->id, $mentionedArticleIds);

    // Procesar menciones de usuarios
    $mentionedUserIds = extractMentionedUserIds($articulo_blogui->contenido);
    notifyUserMentions($database, $INSTANCIA, $articulo_blogui->author, $articulo_blogui->id, $mentionedUserIds);

    // Notificación cuando se publica el artículo
    if (isset($articulo_blogui->status) && $articulo_blogui->status == 1) {
        $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
            "ID_INSTANCIA"      => $INSTANCIA,
            "ID_USUARIO"        => $articulo_blogui->author,
            "FROM_USER"         => null,
            "TIPO"              => "blogui-published",
            "NUEVA"             => 1,
            "VISTO"             => 0,
            "ID_ARTICLE"        => $articulo_blogui->id,
            "ARCHIVADO"         => 0,
            "FECHA_CREACION"    => date("Y-m-d H:i:s")
        ]);

        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "error" => "Error al crear notificación de publicación"];
            return false;
        }
    }

    $groupId = extractArticleGroupId($database, $INSTANCIA, $articulo_blogui->id);
    if ($groupId) {
        notifyGroupPublication($database, $INSTANCIA, $groupId, $articulo_blogui->author, $articulo_blogui->id);
    }

    $response = ["response" => "success", "message" => "Se creó nuevo artículo", "data" => $articulo_blogui];
    return true;
}

// ================= GET SINGLE USUARIO
$router->map('GET', "$entidad/usuario/", function () {
    global $database, $INSTANCIA;

    $id_usuario = isset($_REQUEST["ID"]) ? $_REQUEST["ID"] : null;
    $email      = isset($_REQUEST["EMAIL"]) ? $_REQUEST["EMAIL"] : null;

    if (!$id_usuario && !$email) {
        $response = [
            "response" => "error",
            "message"  => "Indique un ID o un EMAIL para consultar el usuario"
        ];
        print_r(json_encode($response));
        die();
    }

    $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "ID",
        "ID_INSTANCIA",
        "NOMBRE",
        "EMAIL",
        "FECHA_CREACION",
        "BIOGRAFIA",
        "USUARIO",
        "FOTO_PERFIL",
        "INSIGNIA",
        "LINK_EXTERNO",
        "NOTIFICACIONES_EMAIL",
        "VERIFICADO",
        "TERMINOS_ACEPTADOS",
        "ACTIVO",
        "TUTORIALES_VISTOS",
        "SEXO",
        "FECHA_NACIMIENTO",
        "TELEFONO",
        "PERFIL_DEMOGRAFICO_COMPLETO",
        "OFICIAL"
    ], [
        "AND" => [
            "OR" => [
                "EMAIL" => $email,
                "ID"    => $id_usuario
            ],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO"    => 0
        ]
    ]);

    if (!$usuario) {
        $response = [
            "response" => "error",
            "message"  => "Usuario no encontrado"
        ];
        print_r(json_encode($response));
        die();
    }

    // Normalización
    $usuario["NOTIFICACIONES_EMAIL"] = isset($usuario["NOTIFICACIONES_EMAIL"]) 
        ? (bool)$usuario["NOTIFICACIONES_EMAIL"] 
        : true;

    if (isset($usuario["TERMINOS_ACEPTADOS"])) {
        $usuario["TERMINOS_ACEPTADOS"] = (bool)$usuario["TERMINOS_ACEPTADOS"];
    }

    // Normalizar PERFIL_DEMOGRAFICO_COMPLETO
    if (isset($usuario["PERFIL_DEMOGRAFICO_COMPLETO"])) {
        $usuario["PERFIL_DEMOGRAFICO_COMPLETO"] = (bool)$usuario["PERFIL_DEMOGRAFICO_COMPLETO"];
    }

    // Verificar bloqueos
    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? intval($_REQUEST["usuario_actual"]) : 0;
    $bloqueado = false;

    if ($usuario_actual > 0 && $usuario_actual != $usuario["ID"]) {
        $bloqueo1 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
            "ID_USUARIO_BLOQUEADO" => $usuario["ID"],
            "ARCHIVADO" => 0
        ]);

        $bloqueo2 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $usuario["ID"],
            "ID_USUARIO_BLOQUEADO" => $usuario_actual,
            "ARCHIVADO" => 0
        ]);

        $bloqueado = !empty($bloqueo1) || !empty($bloqueo2);

        if ($bloqueado) {
            $usuario["BLOQUEADO"] = true;
        }
    }

    if ($usuario["ACTIVO"] == 0 && $usuario_actual > 0 && !$bloqueado) {
        $usuario["NOMBRE"]      = "Cuenta Eliminada";
        $usuario["USUARIO"]     = "UsuarioDeBlogui";
        $usuario["BIOGRAFIA"]   = "Este usuario de blogui no está disponible en este momento.";
        $usuario["FOTO_PERFIL"] = null;
    } elseif ($usuario["ACTIVO"] == 0 && $usuario_actual == 0) {
        $response = [
            "response" => "error",
            "message"  => "Usuario no encontrado"
        ];
        print_r(json_encode($response));
        die();
    }

    // =====================================================
    // VERIFICAR INSCRIPCIONES Y RECORDATORIOS
    // =====================================================

    $log_acciones = []; // <-- Registro de acciones y errores

    try {
        $inscripciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", [
            "ID_CHALLENGE",
            "FECHA_INSCRIPCION"
        ], [
            "AND" => [
                "ID_USUARIO" => $usuario["ID"],
                "ESTADO_INSCRIPCION" => "activa",
                "ARCHIVADO" => 0
            ]
        ]);

        if (!empty($inscripciones)) {
            foreach ($inscripciones as $inscripcion) {
                $id_challenge = $inscripcion["ID_CHALLENGE"];
                $fecha_inscripcion = $inscripcion["FECHA_INSCRIPCION"];
                $dias_transcurridos = (strtotime(date('Y-m-d')) - strtotime($fecha_inscripcion)) / (60 * 60 * 24);

                $log_entry = [
                    "ID_CHALLENGE" => $id_challenge,
                    "dias_transcurridos" => round($dias_transcurridos),
                    "accion" => "",
                    "error" => null
                ];

                if ($dias_transcurridos >= 3) {
                    try {
                        $publicacion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", "ID", [
                            "AND" => [
                                "ID_USUARIO" => $usuario["ID"],
                                "ID_CHALLENGE" => $id_challenge,
                                "ESTADO" => "publicado",
                                "ARCHIVADO" => 0
                            ]
                        ]);

                        if ($publicacion) {
                            $log_entry["accion"] = "Ya publicó contenido, no se envía recordatorio.";
                        } else {
                            $ya_enviada = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                                "AND" => [
                                    "ID_USUARIO" => $usuario["ID"],
                                    "ID_CHALLENGE" => $id_challenge,
                                    "TIPO" => "challenge-second-reminder",
                                    "ARCHIVADO" => 0
                                ]
                            ]);

                            if ($ya_enviada) {
                                $log_entry["accion"] = "Ya existía un reminder previo.";
                            } else {
                                $fecha_creacion = date('Y-m-d', strtotime($fecha_inscripcion . ' +3 days'));

                                $insert = $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                                    "ID_USUARIO" => $usuario["ID"],
                                    "FROM_USER" => null,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "challenge-second-reminder",
                                    "ID_CHALLENGE" => $id_challenge,
                                    "FECHA_CREACION" => $fecha_creacion,
                                    "VISTO" => 0,
                                    "NUEVA" => 1,
                                    "ARCHIVADO" => 0
                                ]);

                                if ($insert->rowCount() > 0) {
                                    $log_entry["accion"] = "Recordatorio creado exitosamente.";
                                } else {
                                    $log_entry["accion"] = "Intento de insertar reminder fallido.";
                                }
                            }
                        }
                    } catch (Exception $e) {
                        $log_entry["error"] = "Error al procesar challenge: " . $e->getMessage();
                    }
                } else {
                    $log_entry["accion"] = "Aún no han pasado 3 días desde la inscripción.";
                }

                $log_acciones[] = $log_entry;
            }
        } else {
            $log_acciones[] = ["accion" => "Usuario sin inscripciones activas."];
        }
    } catch (Exception $e) {
        $log_acciones[] = ["error" => "Error general al obtener inscripciones: " . $e->getMessage()];
    }

    // =====================================================
    // RESPUESTA FINAL
    // =====================================================

    $response = [
        "response" => "success",
        "message"  => "Usuario encontrado",
        "data"     => $usuario,
        "debug"    => $log_acciones // 👈 aquí se incluyen los logs
    ];

    print_r(json_encode($response));
    die();
}, $entidad . "_get_usuario");

/*
 * endpoint: GET /public/blogui/usuarios/{id}/insignia
 * output:  { insignia: 0-3, estado: "no_solicitada|pendiente|otorgada|rechazada" }
*/
$router->map('GET', "$entidad/usuarios/[i:id_usuario]/insignia", function ($id_usuario) {
    global $database, $INSTANCIA, $USUARIO;

    $ARCHIVADO = 0;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $insignia = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $ARCHIVADO, &$insignia, $id_usuario)
    {
        if(!$id_usuario || $id_usuario <= 0)
        {
            $codigo_error = "ERR-000000000 | Usuario no valido";
            $mensaje_error = "Se requiere un id de usuario valido";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "ID"
        ], [
            "ID" => $id_usuario,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => $ARCHIVADO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if(!$usuario)
        {
            $codigo_error = "ERR-000000000 | Usuario no encontrado";
            $mensaje_error = "No se encontro el usuario solicitado";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $solicitud_actual = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ESTATUS"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario
        ],
        [
            "ORDER" => ["FECHA_CREACION" => "DESC"]
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if($solicitud_actual && $solicitud_actual["ESTATUS"] === "pendiente")
        {
            $insignia = 1;
        }
        else if($solicitud_actual && $solicitud_actual["ESTATUS"] === "aprobada")
        {
            $insignia = 2;
        }
        else if($solicitud_actual && $solicitud_actual["ESTATUS"] === "rechazada")
        {
            $insignia = 3;
        }
        else
        {
            $insignia = 0;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $estado_map = [
            0 => "no_solicitada",
            1 => "pendiente",
            2 => "otorgada",
            3 => "rechazada"
        ];
        $estado = isset($estado_map[$insignia]) ? $estado_map[$insignia] : "no_solicitada";

        http_response_code(200);
        $response = [
            "response" => "success",
            "title" => "Insignia consultada",
            "message" => "Estado de insignia obtenido correctamente",
            "data" => [
                "insignia" => $insignia,
                "estado" => $estado
            ]
        ];
    }
    else if($tipo_error === "VALIDACION DE PARAMETROS")
    {
        http_response_code(404);
        $response = [
            "response" => "error",
            "message" => $mensaje_error
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $id_usuario)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/usuarios/[i:id_usuario]/insignia",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => $id_usuario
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
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" =>  "No se pudo obtener la insignia",
                "message" => "No se pudo obtener la insignia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>numero de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la insignia",
                "message" => "No se pudo obtener la insignia. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_usuarios_insignia");

/*
 * endpoint: POST /public/blogui/insignia/solicitar/
 * input:   { "hash": "session_hash" }
 * output:  { insignia: 1, estado: "pendiente" }
*/
$router->map('POST', "$entidad/insignia/solicitar", function () {
    global $database, $INSTANCIA, $USUARIO;

    $ARCHIVADO = 0;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $insignia = null;
    $usuario_id = null;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $hash = null;
    $usuario_id_payload = null;
    if (is_array($data) && isset($data["hash"])) {
        $hash = trim($data["hash"]);
    }
    if (is_array($data) && isset($data["usuarioId"])) {
        $usuario_id_payload = intval($data["usuarioId"]);
    }
    else if(isset($_SERVER["HTTP_SESION"]))
    {
        $hash = trim($_SERVER["HTTP_SESION"]);
    }
    else if(isset($_COOKIE["sesion"]))
    {
        $hash = trim($_COOKIE["sesion"]);
    }

    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    $session_usuario = null;
    if(isset($_SESSION["usuario"]) && is_array($_SESSION["usuario"]))
    {
        $session_usuario = $_SESSION["usuario"];
    }
    else if(isset($_SESSION["usuario"]) && is_object($_SESSION["usuario"]))
    {
        $session_usuario = (array)$_SESSION["usuario"];
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $ARCHIVADO, &$insignia, &$usuario_id, $hash, $session_usuario, $usuario_id_payload)
    {
        if(!$hash && !$usuario_id_payload && (!$session_usuario || empty($session_usuario["ID"])))
        {
            $codigo_error = "ERR-000000000 | Sesion no valida";
            $mensaje_error = "No se encontro una sesion activa";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if($usuario_id_payload && $usuario_id_payload > 0)
        {
            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "ID" => $usuario_id_payload,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario || empty($usuario["ID"]))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario especificado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_id = intval($usuario["ID"]);
        }
        else if($hash)
        {
            $sesion = $database->get("TBL_WEBSITE_SESIONES_PUBLICAS", [
                "ID_USUARIO",
                "ACTIVA"
            ], [
                "HASH" => $hash,
                "ACTIVA" => 1
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$sesion)
            {
                $codigo_error = "ERR-000000000 | Sesion no valida";
                $mensaje_error = "No se encontro una sesion activa";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", [
                "EMAIL",
                "ID_INSTANCIA"
            ], [
                "ID" => $sesion["ID_USUARIO"],
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario_publico || empty($usuario_publico["EMAIL"]))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "EMAIL" => $usuario_publico["EMAIL"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario)
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_id = intval($usuario["ID"]);
        }
        else
        {
            $usuario_id = isset($session_usuario["ID"]) ? intval($session_usuario["ID"]) : null;

            if(!$usuario_id || $usuario_id <= 0 || !isset($session_usuario["ID_INSTANCIA"]) || intval($session_usuario["ID_INSTANCIA"]) !== intval($INSTANCIA))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "ID" => $usuario_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);
        }

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if(!$usuario)
        {
            $codigo_error = "ERR-000000000 | Usuario no encontrado";
            $mensaje_error = "No se encontro el usuario autenticado";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $usuario_id = intval($usuario["ID"]);

        $solicitud_existente = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ID",
            "ESTATUS"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $usuario_id
        ],
        [
            "ORDER" => ["FECHA_CREACION" => "DESC"]
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if($solicitud_existente)
        {
            $estatus_existente = $solicitud_existente["ESTATUS"];

            if($estatus_existente === "pendiente")
            {
                $codigo_error = "ERR-000000000 | Solicitud pendiente existente";
                $mensaje_error = "Ya existe una solicitud pendiente para este usuario";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            if($estatus_existente === "aprobada")
            {
                $codigo_error = "ERR-000000000 | Insignia ya otorgada";
                $mensaje_error = "La insignia ya ha sido otorgada a este usuario";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            if($estatus_existente === "rechazada" || $estatus_existente === "cancelada")
            {
                $update_solicitud = $database->update("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                [
                    "ESTATUS" => "pendiente"
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $usuario_id,
                    "ID" => $solicitud_existente["ID"]
                ]);

                $error_info = $database->error();
                if($error_info[2])
                {
                   $codigo_error = "BD-000000000 | ".$error_info[1];
                   $mensaje_error = $error_info[2];
                   $tipo_error = "CONSULTA SQL";
                   return false;
                }

                if(!$update_solicitud->rowCount())
                {
                    $codigo_error = "ERR-000000000 | No se pudo actualizar la solicitud";
                    $mensaje_error = "No se pudo reactivar la solicitud de insignia";
                    $tipo_error = "VALIDACION DE PARAMETROS";
                    return false;
                }
            }
        }
        else
        {
            $insert_solicitud = $database->insert("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $usuario_id,
                "ESTATUS" => "pendiente"
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$insert_solicitud)
            {
                $codigo_error = "ERR-000000000 | No se pudo solicitar insignia";
                $mensaje_error = "No se pudo crear la solicitud de insignia";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }
        }

        $insignia = 1;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
            "response" => "success",
            "title" => "Solicitud registrada",
            "message" => "Solicitud de insignia registrada",
            "data" => [
                "insignia" => $insignia,
                "estado" => "pendiente"
            ]
        ];
    }
    else if($tipo_error === "VALIDACION DE PARAMETROS")
    {
        http_response_code(400);
        $response = [
            "response" => "error",
            "message" => $mensaje_error
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $usuario_id)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/insignia/solicitar",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => $usuario_id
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
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" =>  "No se pudo solicitar la insignia",
                "message" => "No se pudo solicitar la insignia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>numero de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" => "No se pudo solicitar la insignia",
                "message" => "No se pudo solicitar la insignia. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_insignia_solicitar");

/*
 * endpoint: POST /public/blogui/insignia/cancelar/
 * input:   { "hash": "session_hash" }
 * output:  { insignia: 0, estado: "no_solicitada" }
*/
$router->map('POST', "$entidad/insignia/cancelar", function () {
    global $database, $INSTANCIA, $USUARIO;

    $ARCHIVADO = 0;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $insignia = null;
    $usuario_id = null;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $hash = null;
    $usuario_id_payload = null;
    if (is_array($data) && isset($data["hash"])) {
        $hash = trim($data["hash"]);
    }
    if (is_array($data) && isset($data["usuarioId"])) {
        $usuario_id_payload = intval($data["usuarioId"]);
    }
    else if(isset($_SERVER["HTTP_SESION"]))
    {
        $hash = trim($_SERVER["HTTP_SESION"]);
    }
    else if(isset($_COOKIE["sesion"]))
    {
        $hash = trim($_COOKIE["sesion"]);
    }

    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    $session_usuario = null;
    if(isset($_SESSION["usuario"]) && is_array($_SESSION["usuario"]))
    {
        $session_usuario = $_SESSION["usuario"];
    }
    else if(isset($_SESSION["usuario"]) && is_object($_SESSION["usuario"]))
    {
        $session_usuario = (array)$_SESSION["usuario"];
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $ARCHIVADO, &$insignia, &$usuario_id, $hash, $session_usuario, $usuario_id_payload)
    {
        if(!$hash && !$usuario_id_payload && (!$session_usuario || empty($session_usuario["ID"])))
        {
            $codigo_error = "ERR-000000000 | Sesion no valida";
            $mensaje_error = "No se encontro una sesion activa";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if($usuario_id_payload && $usuario_id_payload > 0)
        {
            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "ID" => $usuario_id_payload,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario || empty($usuario["ID"]))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario especificado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_id = intval($usuario["ID"]);
        }
        else if($hash)
        {
            $sesion = $database->get("TBL_WEBSITE_SESIONES_PUBLICAS", [
                "ID_USUARIO",
                "ACTIVA"
            ], [
                "HASH" => $hash,
                "ACTIVA" => 1
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$sesion)
            {
                $codigo_error = "ERR-000000000 | Sesion no valida";
                $mensaje_error = "No se encontro una sesion activa";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", [
                "EMAIL",
                "ID_INSTANCIA"
            ], [
                "ID" => $sesion["ID_USUARIO"],
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario_publico || empty($usuario_publico["EMAIL"]))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "EMAIL" => $usuario_publico["EMAIL"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario)
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_id = intval($usuario["ID"]);
        }
        else
        {
            $usuario_id = isset($session_usuario["ID"]) ? intval($session_usuario["ID"]) : null;

            if(!$usuario_id || $usuario_id <= 0 || !isset($session_usuario["ID_INSTANCIA"]) || intval($session_usuario["ID_INSTANCIA"]) !== intval($INSTANCIA))
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID"
            ], [
                "ID" => $usuario_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => $ARCHIVADO
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            if(!$usuario)
            {
                $codigo_error = "ERR-000000000 | Usuario no encontrado";
                $mensaje_error = "No se encontro el usuario autenticado";
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
            }

            $usuario_id = intval($usuario["ID"]);
        }

        $solicitud_pendiente = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ID"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $usuario_id,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if(!$solicitud_pendiente)
        {
            $codigo_error = "ERR-000000000 | Solicitud no encontrada";
            $mensaje_error = "No se encontro una solicitud pendiente para este usuario";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $update_solicitud = $database->update("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ESTATUS" => "cancelada"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $usuario_id,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if(!$update_solicitud->rowCount())
        {
            $codigo_error = "ERR-000000000 | No se pudo cancelar la solicitud";
            $mensaje_error = "No se pudo cancelar la solicitud de insignia";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $insignia = 0;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
            "response" => "success",
            "title" => "¡Solicitud cancelada!",
            "message" => "Se canceló la solicitud de insignia correctamente",
            "data" => [
                "insignia" => $insignia,
                "estado" => "no_solicitada"
            ]
        ];
    }
    else if($tipo_error === "VALIDACION DE PARAMETROS")
    {
        http_response_code(404);
        $response = [
            "response" => "error",
            "title" => "No se pudo cancelar la solicitud",
            "message" => $mensaje_error
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $usuario_id)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/insignia/cancelar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => $usuario_id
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
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" =>  "No se pudo cancelar la solicitud",
                "message" => "No se pudo cancelar la solicitud <br><br> <b> Contacte a su administrador o soporte y facilite el <u>numero de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            http_response_code(500);
            $response = [
                "response" => "error",
                "title" => "No se pudo cancelar la solicitud",
                "message" => "No se pudo cancelar la solicitud. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_insignia_cancelar");


// =============== INSERT USUARIO

$router->map('POST', "$entidad/usuario/", function () {
    global   $database, $INSTANCIA, $usuario_blogui, $response;
    http_response_code(201);
    $json = file_get_contents("php://input");
    $usuario_blogui = json_decode($json);

    // Validaciones 
    if (!isset($usuario_blogui->nombre) || empty($usuario_blogui->nombre)) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "El nombre es requerido"];
        print_r(json_encode($response));
        die();
    }
    if (!isset($usuario_blogui->usuario) || empty($usuario_blogui->usuario)) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "El usuario es requerido"];
        print_r(json_encode($response));
        die();
    }
    if (!isset($usuario_blogui->password) || empty($usuario_blogui->password)) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "El password es requerido"];
        print_r(json_encode($response));
        die();
    }
    if (!isset($usuario_blogui->email) || empty($usuario_blogui->email)) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "El email es requerido"];
        print_r(json_encode($response));
        die();
    }
    if ($usuario_blogui->password != $usuario_blogui->password_confirm) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "Las contraseñas no coinciden"];
        print_r(json_encode($response));
        die();
    }

    $validation = (preg_match('/[A-Z]+/', $usuario_blogui->password) && preg_match('/[\d]+/', $usuario_blogui->password) && strlen($usuario_blogui->password) >= 8);
    if (!$validation) {
        $response = ["response" =>    "error", "message" => "Password no cumple los parámetros de seguridad"];
        print(json_encode($response));
        die();
    }
    $where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario_blogui->email, "ARCHIVADO" => 0];
    if ($database->has("TBL_CUSTOM_BLOGUI_USUARIOS", $where)) {
        $response = ["response" => "error", "message" => "Ya existe un usuario registrado con ese email"];
        print_r(json_encode($response));
        die();
    }



    $usuario_blogui->password = password_hash($usuario_blogui->password, PASSWORD_DEFAULT);

    $regex = "/\s+$/";
    $usuario_blogui->nombre = rtrim($usuario_blogui->nombre);
    $usuario = $usuario_blogui->nombre;
    if (preg_match($regex, $usuario)) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "El nombre no puede contener espacios al final"];
        print_r(json_encode($response));
        die();
    }


    $response = ["response" => "success", "message" => "Se agregó nuevo usuario" . $INSTANCIA, "usuario" => $usuario_blogui->usuario];
    $database->action(function ($database) {
        global $usuario_blogui, $response, $INSTANCIA;
        $database->insert("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "NOMBRE" => $usuario_blogui->nombre,
            "ID_INSTANCIA" => $INSTANCIA,
            "USUARIO" => $usuario_blogui->usuario,
            "EMAIL" => $usuario_blogui->email,
            "PASSWORD" => $usuario_blogui->password
        ]);
        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "error" => $database->error()[2]];
            return false;
        }
        $database->insert(
            "TBL_WEBSITE_USUARIOS_PUBLICOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $usuario_blogui->nombre,
                "USUARIO" => $usuario_blogui->nombre,
                "EMAIL" => $usuario_blogui->email,
                "PASSWORD" => $usuario_blogui->password,
                "ACTIVO" => 1
            ]
        );
        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "error" => $database->error()[2]];
            return false;
        }
    });
    print_r(json_encode($response));
    die();
}, $entidad . "_insert_usuario");

$router->map('GET', "$entidad/usuario/validar", function () {
    global $database, $INSTANCIA, $response, $usuario, $endChar;

    $usuario = $_REQUEST["u"];
    $where = ["ID_INSTANCIA" => $INSTANCIA, "USUARIO" => $usuario, "ARCHIVADO" => 0];

    if ($database->has("TBL_CUSTOM_BLOGUI_USUARIOS", $where)) {

        // se obtiene el ultimo carácter
        $endChar = substr($usuario, -1);
        // si es un número se suma 1
        if (is_numeric($endChar)) {
            (int) $endChar++;
            $usuario = substr($usuario, 0, -1) . $endChar;
        } else {
            // si el usuario existe se le agrega un 1 al final
            $usuario = $usuario . "1";
        }

        $response = ["response" => "error", "message" => "Nombre de usuario no disponible, disponible $usuario", "usuario" => $usuario];
    } else {

        $response = ["response" => "success", "message" => "Nombre de usuario disponible", "usuario" => $usuario];
    }

    print_r(json_encode($response));
    die();
}, $entidad . "_validar_usuario");


// ============================== INSERT Articulo
$router->map('POST', "$entidad/articulo/", function () {
    global $database, $INSTANCIA, $articulo_blogui, $response, $tags, $blogui_id_grupo_actual, $blogui_id_grupo_publicacion;

    // Forzar cabecera de salida en UTF-8
    header('Content-Type: application/json; charset=utf-8');

    // Leer y forzar UTF-8 para el input
    $json = file_get_contents("php://input");
    $json = mb_convert_encoding($json, 'UTF-8', 'auto');
    $articulo_blogui = json_decode($json);

    // ====== Funciones de cifrado y descifrado de emojis ======
    function cifrarEmojis($texto) {
        return preg_replace_callback(
            '/[\x{1F300}-\x{1FAFF}\x{1F600}-\x{1F64F}\x{1F680}-\x{1F6FF}]/u',
            function($match) {
                return '[EMOJI:' . base64_encode($match[0]) . ']';
            },
            $texto
        );
    }

    // Cifrar emojis antes de guardar
    if (isset($articulo_blogui->titulo))
        $articulo_blogui->titulo = cifrarEmojis($articulo_blogui->titulo);
    if (isset($articulo_blogui->descripcion))
        $articulo_blogui->descripcion = cifrarEmojis($articulo_blogui->descripcion);
    if (isset($articulo_blogui->contenido))
        $articulo_blogui->contenido = cifrarEmojis($articulo_blogui->contenido);

    // Verificar si es un autoguardado o guardado completo
    $isAutoSave = isset($articulo_blogui->status) && $articulo_blogui->status === 0;

    if (!$isAutoSave) {
        if (!isset($articulo_blogui->titulo) || empty($articulo_blogui->titulo)) {
            $response = ["response" => "error", "message" => "El título es obligatorio"];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        if (!isset($articulo_blogui->descripcion) || empty($articulo_blogui->descripcion)) {
            $response = ["response" => "error", "message" => "El contenido es obligatorio"];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
    } else {
        $titulo_limpio = isset($articulo_blogui->titulo) ? trim($articulo_blogui->titulo) : "";
        $descripcion_limpia = isset($articulo_blogui->descripcion) ? trim($articulo_blogui->descripcion) : "";
        $contenido_limpio = isset($articulo_blogui->contenido) ? trim(strip_tags($articulo_blogui->contenido)) : "";
        
        if(empty($titulo_limpio) && empty($descripcion_limpia) && empty($contenido_limpio))
        {
            $response = ["response" => "error", "message" => "No se puede guardar un artículo completamente vacío"];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if (!isset($articulo_blogui->titulo)) $articulo_blogui->titulo = null;
        if (!isset($articulo_blogui->descripcion)) $articulo_blogui->descripcion = null;
    }

    // Inicializar contexto de grupo (si aplica)
    $blogui_id_grupo_actual = 0;
    $blogui_id_grupo_publicacion = null;

    // Si viene un id_grupo en la carga, validar membresía y forzar privacidad oculta
    $id_grupo_asociado = 0;
    if (isset($articulo_blogui->id_grupo) && is_numeric($articulo_blogui->id_grupo)) {
        $id_grupo_asociado = (int)$articulo_blogui->id_grupo;
    }

    if ($id_grupo_asociado > 0) {
        $id_autor = isset($articulo_blogui->author) ? (int)$articulo_blogui->author : 0;
        if ($id_autor <= 0) {
            $response = ["response" => "error", "message" => "Autor inválido para la publicación."];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }

        $esMiembro = $database->has('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            "ID_GRUPO"     => $id_grupo_asociado,
            "ID_MIEMBRO"   => $id_autor,
            "ID_INSTANCIA" => $INSTANCIA,
            "ESTADO"       => 'aceptado'
        ]);

        if (!$esMiembro) {
            http_response_code(403);
            $response = ["response" => "error", "message" => "No tienes permiso para publicar en este grupo."];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }

        // Forzar privacidad oculta (valor 3) para artículos creados desde o vinculados a un grupo
        $articulo_blogui->privacidad = 3;
        $blogui_id_grupo_actual = $id_grupo_asociado;
    }

    // Ejecutar lógica interna de creación (incluye vínculo con grupo si aplica)
    $database->action('bloguiCrearArticuloAction');

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
}, $entidad . "_crear_articulo");

$router->map('GET', "$entidad/articulo/", function () {
    global $database, $INSTANCIA;

    // Función para descifrar los emojis codificados
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Primero decodificamos los emojis válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Si quedan restos de patrones sospechosos "[EMOJI", los eliminamos
        if (preg_match('/\[EMOJI[^]]*/', $texto_decodificado)) {
            $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        }

        // También eliminamos los casos donde quedó una codificación mal cerrada
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Eliminamos espacios dobles o saltos innecesarios tras limpiar
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }

    $id_articulo = isset($_REQUEST["id"]) ? $_REQUEST["id"] : null;
    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? intval($_REQUEST["usuario_actual"]) : 0;

    if (!$id_articulo || !is_numeric($id_articulo)) {
        $response = [
            "response" => "error",
            "message"  => "ID de artículo inválido"
        ];
        print_r(json_encode($response));
        die();
    }

    $get_articulo_blogui = new GetByDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    $get_articulo_blogui->join = [
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"]
    ];

    $get_articulo_blogui->columns = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
        "TITULO", "DESCRIPCION", "CONTENIDO", "DESTACADO", "AUTHOR", "STATUS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION",
        "USUARIO", "BIOGRAFIA", "ETIQUETAS", "TIEMPO_LECTURA", "ID_CATEGORIA",
        "COMENTARIOS", "LIKES", "VISTAS", "ANCLADO", "ASISTIDO_IA",
        "APTO_MENORES", "ID_COLOR", "PRIVACIDAD", "URL_TOKEN",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL(EMAIL)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(AUTHOR_ACTIVO)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO(AUTHOR_ARCHIVADO)"
    ];

    $get_articulo_blogui->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID"        => $id_articulo,
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0
    ];

    $response = $get_articulo_blogui->execute();

    if ($response["data"] == null) {
        $response = [
            "response" => "error",
            "message"  => "Artículo no encontrado"
        ];
        print_r(json_encode($response));
        die();
    }

    $articulo = $response["data"];

    // Agregar conteo de seguidores del autor
    $autor_id = $articulo["AUTHOR"];
    $seguidores_query = $database->select(
        "TBL_CUSTOM_BLOGUI_FOLLOWER",
        ["ID"],
        [
            "ID_USUARIO" => $autor_id,
            "ARCHIVADO" => 0
        ]
    );
    $articulo["SEGUIDORES"] = count($seguidores_query);

    // Si el autor está archivado → no devolver artículo
    if ($articulo["AUTHOR_ARCHIVADO"] == 1) {
        $response = [
            "response" => "error",
            "message"  => "Artículo no disponible"
        ];
        print_r(json_encode($response));
        die();
    }

    // Si el autor está inactivo → mostrar datos genéricos
    if ($articulo["AUTHOR_ACTIVO"] == 0) {
        $articulo["USUARIO"]     = "Cuenta Eliminada";
        $articulo["NOMBRE"]      = "Cuenta Eliminada";
        $articulo["BIOGRAFIA"]   = "Este usuario de blogui no está disponible en este momento.";
        $articulo["FOTO_PERFIL"] = null;
    }

    $es_autor = ($usuario_actual > 0 && $usuario_actual == $articulo["AUTHOR"]);
    $privacidad = (int)($articulo["PRIVACIDAD"] ?? 0);

    // Privacidad 3: artículos ocultos para grupos de lectura
    if ($privacidad === 3 && !$es_autor) {
        $gruposArticulo = $database->select("TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES", "ID_GRUPO", [
            "ID_ARTICULO"  => $id_articulo,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (empty($gruposArticulo)) {
            $response = [
                "response" => "error",
                "message"  => "Este artículo pertenece a un grupo de lectura y no está disponible."
            ];
            print_r(json_encode($response));
            die();
        }

        $gruposArticulo = array_map('intval', $gruposArticulo);

        $gruposInfo = $database->select("TBL_CUSTOM_BLOGUI_GRUPOS", [
            "ID",
            "PRIVACIDAD"
        ], [
            "ID" => $gruposArticulo,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $tieneGrupoPublico = false;
        foreach ($gruposInfo as $grupoInfo) {
            $privacidad_grupo = strtolower(trim($grupoInfo["PRIVACIDAD"] ?? ''));
            if ($privacidad_grupo === 'publico') {
                $tieneGrupoPublico = true;
                break;
            }
        }

        if (!$tieneGrupoPublico) {
            if ($usuario_actual === 0) {
                $response = [
                    "response" => "error",
                    "message"  => "Este artículo solo está disponible dentro de tus grupos de lectura.",
                    "codigo"   => "GRUPO_SOLO_MIEMBROS_SIN_SESION"
                ];
                print_r(json_encode($response));
                die();
            }

            $esMiembroGrupo = $database->has("TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS", [
                "ID_GRUPO"     => $gruposArticulo,
                "ID_MIEMBRO"   => $usuario_actual,
                "ID_INSTANCIA" => $INSTANCIA,
                "ESTADO"       => 'aceptado'
            ]);

            if (!$esMiembroGrupo) {
                $response = [
                    "response" => "error",
                    "message"  => "No tienes permisos para ver este artículo dentro del grupo.",
                    "codigo"   => "GRUPO_SOLO_MIEMBROS"
                ];
                print_r(json_encode($response));
                die();
            }
        }
    }

    if ($privacidad == 2 && !$es_autor) {
        $token_proporcionado = isset($_REQUEST["token"]) ? trim($_REQUEST["token"]) : null;
        
        if (!$token_proporcionado || $token_proporcionado !== $articulo["URL_TOKEN"]) {
            $response = [
                "response" => "error",
                "message"  => "Este artículo es privado y solo es accesible mediante enlace directo válido.",
                "codigo" => "TOKEN_INVALIDO"
            ];
            print_r(json_encode($response));
            die();
        }
    }

    if ($privacidad == 1 && !$es_autor) {
        if ($usuario_actual == 0) {
            $response = [
                "response" => "error",
                "message" => "Este artículo es privado. Debes iniciar sesión para verificar tu acceso.",
                "codigo" => "PRIVADO_SIN_SESION"
            ];
            print_r(json_encode($response));
            die();
        }
        
        $tiene_invitacion = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
            "ID_ARTICULO" => $id_articulo,
            "ID_USUARIO_INVITADO" => $usuario_actual,
            "ESTADO" => 1,
            "ARCHIVADO" => 0
        ]);
        
        if (!$tiene_invitacion) {
            $response = [
                "response" => "error",
                "message" => "Este artículo es privado. Necesitas una invitación para acceder.",
                "codigo" => "SIN_INVITACION"
            ];
            print_r(json_encode($response));
            die();
        }
    }

    // Verificar bloqueo mutuo si hay usuario autenticado
    if ($usuario_actual > 0) {
        // Verificar bloqueo 1: usuario_actual bloquea a autor_articulo
        $bloqueo1 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
            "ID_USUARIO_BLOQUEADO" => $articulo["AUTHOR"],
            "ARCHIVADO" => 0
        ]);
        
        // Verificar bloqueo 2: autor_articulo bloquea a usuario_actual
        $bloqueo2 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $articulo["AUTHOR"],
            "ID_USUARIO_BLOQUEADO" => $usuario_actual,
            "ARCHIVADO" => 0
        ]);
        
        $bloqueado = !empty($bloqueo1) || !empty($bloqueo2);
        
        // Si hay bloqueo mutuo, devolver información básica pero suficiente para mostrar el mensaje
        if ($bloqueado) {
            $response = [
                "response" => "success",
                "data" => [
                    "ID" => $articulo['ID'],
                    "TITULO" => $articulo['TITULO'],
                    "AUTHOR" => $articulo['AUTHOR'],
                    "USUARIO" => $articulo['USUARIO'],
                    "FOTO_PERFIL" => $articulo['FOTO_PERFIL'],
                    "INSIGNIA" => $articulo['INSIGNIA'],
                    "VERIFICADO" => $articulo['VERIFICADO'],
                    "BIOGRAFIA" => $articulo['BIOGRAFIA'],
                    "BLOQUEADO" => true
                ],
                "id" => $id_articulo
            ];
        } else {
            $response = [
                "response" => "success",
                "message"  => "Artículo encontrado",
                "data"     => $articulo
            ];
        }
    } else {
        $response = [
            "response" => "success",
            "message"  => "Artículo encontrado",
            "data"     => $articulo
        ];
    }
    print_r(json_encode($response));
    die();
}, $entidad . "_obtener_articulo");

// ============================== POST Enviar Invitación
$router->map('POST', "$entidad/articulo/invitar", function () {
    global $database, $INSTANCIA;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    $id_articulo = $data['id_articulo'] ?? null;
    $id_usuario_invitado = $data['id_usuario'] ?? null;
    $usuario_actual = $data['usuario_actual'] ?? 0;
    
    if (!$id_articulo || !$id_usuario_invitado || !$usuario_actual) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "ID", "AUTHOR", "PRIVACIDAD", "TITULO"
    ], [
        "ID" => $id_articulo,
        "ARCHIVADO" => 0
    ]);
    
    if (!$articulo) {
        $response = ["response" => "error", "message" => "Artículo no encontrado"];
        print_r(json_encode($response));
        die();
    }
    
    if ($articulo["AUTHOR"] != $usuario_actual) {
        $response = ["response" => "error", "message" => "No tienes permiso para enviar invitaciones"];
        print_r(json_encode($response));
        die();
    }
    
    if ($articulo["PRIVACIDAD"] != 1) {
        $response = ["response" => "error", "message" => "Solo se pueden enviar invitaciones a artículos privados"];
        print_r(json_encode($response));
        die();
    }
    
    if ($usuario_actual == $id_usuario_invitado) {
        $response = ["response" => "error", "message" => "No puedes invitarte a ti mismo"];
        print_r(json_encode($response));
        die();
    }
    
    $existe_invitacion = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
        "ID_ARTICULO" => $id_articulo,
        "ID_USUARIO_INVITADO" => $id_usuario_invitado,
        "ARCHIVADO" => 0
    ]);
    
    if ($existe_invitacion) {
        $response = ["response" => "error", "message" => "Ya existe una invitación para este usuario"];
        print_r(json_encode($response));
        die();
    }
    
    $token_invitacion = bin2hex(random_bytes(32));
    
    $database->insert("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_ARTICULO" => $id_articulo,
        "ID_USUARIO_INVITADO" => $id_usuario_invitado,
        "ID_USUARIO_INVITADOR" => $usuario_actual,
        "ESTADO" => 0,
        "TOKEN_INVITACION" => $token_invitacion,
        "FECHA_EXPIRACION" => date("Y-m-d H:i:s", strtotime("+30 days")),
        "USUARIO_CREACION" => $usuario_actual,
        "USUARIO_ACTUALIZACION" => $usuario_actual
    ]);
    
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al crear invitación: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    
    $invitacion_id = $database->id();
    
    $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
        "ARCHIVADO" => 1
    ], [
        "TIPO" => "request-access",
        "ID_ARTICLE" => $id_articulo,
        "FROM_USER" => $id_usuario_invitado,
        "ID_USUARIO" => $usuario_actual,
        "ARCHIVADO" => 0
    ]);
    
    $response = [
        "response" => "success",
        "message" => "Invitación enviada correctamente",
        "data" => [
            "id" => $invitacion_id,
            "token" => $token_invitacion
        ]
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_enviar_invitacion");

// ============================== PUT Aceptar Invitación
$router->map('PUT', "$entidad/articulo/aceptar-invitacion", function () {
    global $database;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    $id_invitacion = $data['id_invitacion'] ?? null;
    $usuario_actual = $data['usuario_actual'] ?? 0;
    
    if (!$id_invitacion || !$usuario_actual) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    $invitacion = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", "*", [
        "ID" => $id_invitacion,
        "ID_USUARIO_INVITADO" => $usuario_actual,
        "ARCHIVADO" => 0
    ]);
    
    if (!$invitacion) {
        $response = ["response" => "error", "message" => "Invitación no encontrada"];
        print_r(json_encode($response));
        die();
    }
    
    if ($invitacion["ESTADO"] == 1) {
        $response = ["response" => "success", "message" => "Invitación ya aceptada"];
        print_r(json_encode($response));
        die();
    }
    
    if ($invitacion["FECHA_EXPIRACION"] && strtotime($invitacion["FECHA_EXPIRACION"]) < time()) {
        $response = ["response" => "error", "message" => "Esta invitación ha expirado"];
        print_r(json_encode($response));
        die();
    }
    
    $database->update("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
        "ESTADO" => 1,
        "FECHA_ACEPTACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => $usuario_actual
    ], [
        "ID" => $id_invitacion
    ]);
    
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al aceptar invitación: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    
    $response = [
        "response" => "success",
        "message" => "Invitación aceptada. Ya puedes ver el artículo.",
        "data" => [
            "id_articulo" => $invitacion["ID_ARTICULO"]
        ]
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_aceptar_invitacion");

// ============================== GET Listar Invitados
$router->map('GET', "$entidad/articulo/invitados", function () {
    global $database;
    
    $id_articulo = $_REQUEST['id_articulo'] ?? null;
    $usuario_actual = $_REQUEST['usuario_actual'] ?? 0;
    
    if (!$id_articulo || !$usuario_actual) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    $es_autor = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "ID" => $id_articulo,
        "AUTHOR" => $usuario_actual,
        "ARCHIVADO" => 0
    ]);
    
    if (!$es_autor) {
        $response = ["response" => "error", "message" => "No tienes permiso para ver las invitaciones"];
        print_r(json_encode($response));
        die();
    }
    
    $invitados = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION",
        [
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO_INVITADO" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ID",
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ESTADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.FECHA_ACEPTACION",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID(ID_USUARIO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL"
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ID_ARTICULO" => $id_articulo,
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ARCHIVADO" => 0,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.FECHA_CREACION" => "DESC"]
        ]
    );
    
    $response = [
        "response" => "success",
        "data" => $invitados,
        "total" => count($invitados)
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_listar_invitados");

// ============================== GET Mis Invitaciones Pendientes
$router->map('GET', "$entidad/mis-invitaciones", function () {
    global $database;
    
    $usuario_actual = $_REQUEST['usuario_id'] ?? 0;
    
    if (!$usuario_actual) {
        $response = ["response" => "error", "message" => "Usuario no especificado"];
        print_r(json_encode($response));
        die();
    }
    
    $invitaciones = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ID",
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ESTADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID(ID_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID(ID_AUTOR)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_AUTOR)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(USERNAME_AUTOR)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(FOTO_AUTOR)"
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ID_USUARIO_INVITADO" => $usuario_actual,
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ESTADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.FECHA_CREACION" => "DESC"]
        ]
    );
    
    $response = [
        "response" => "success",
        "data" => $invitaciones,
        "total" => count($invitaciones)
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_mis_invitaciones");

// ============================== DELETE Cancelar Invitación
$router->map('DELETE', "$entidad/articulo/invitacion", function () {
    global $database;
    
    $id_invitacion = $_REQUEST['id'] ?? null;
    $usuario_actual = $_REQUEST['usuario_actual'] ?? 0;
    
    if (!$id_invitacion || !$usuario_actual) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    // Verificar que la invitación existe y no está archivada
    $invitacion = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
        "ID", "ID_ARTICULO", "ID_USUARIO_INVITADO", "ARCHIVADO"
    ], [
        "ID" => $id_invitacion
    ]);
    
    if (!$invitacion) {
        $response = ["response" => "error", "message" => "Invitación no encontrada"];
        print_r(json_encode($response));
        die();
    }
    
    if ($invitacion["ARCHIVADO"] == 1) {
        $response = ["response" => "error", "message" => "La invitación ya está cancelada"];
        print_r(json_encode($response));
        die();
    }
    
    $es_autor = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "ID" => $invitacion["ID_ARTICULO"],
        "AUTHOR" => $usuario_actual,
        "ARCHIVADO" => 0
    ]);
    
    if (!$es_autor) {
        $response = ["response" => "error", "message" => "No tienes permiso para cancelar esta invitación"];
        print_r(json_encode($response));
        die();
    }
    
    // Usar una transacción para asegurar la operación atómica
    $database->action(function($database) use ($id_invitacion, $usuario_actual, $invitacion) {
        // Primero verificar que no hay conflicto
        $existe_conflicto = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
            "ID_ARTICULO" => $invitacion["ID_ARTICULO"],
            "ID_USUARIO_INVITADO" => $invitacion["ID_USUARIO_INVITADO"],
            "ARCHIVADO" => 1
        ]);
        
        if ($existe_conflicto) {
            // Si ya existe un registro archivado, eliminar el actual en lugar de archivarlo
            $database->delete("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
                "ID" => $id_invitacion
            ]);
        } else {
            // Si no hay conflicto, archivar normalmente
            $database->update("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $usuario_actual,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "ID" => $id_invitacion
            ]);
        }
        
        return true;
    });
    
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al cancelar invitación: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    
    $response = [
        "response" => "success",
        "message" => "Invitación cancelada correctamente"
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_cancelar_invitacion");

// ============================== POST Solicitar Acceso a Artículo Privado
$router->map('POST', "$entidad/articulo/solicitar-acceso", function () {
    global $database, $INSTANCIA;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    $id_articulo = $data['id_articulo'] ?? null;
    $id_usuario_solicitante = $data['id_usuario_solicitante'] ?? null;
    
    if (!$id_articulo || !$id_usuario_solicitante) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "ID", "AUTHOR", "PRIVACIDAD", "TITULO"
    ], [
        "ID" => $id_articulo,
        "ARCHIVADO" => 0
    ]);
    
    if (!$articulo) {
        $response = ["response" => "error", "message" => "Artículo no encontrado"];
        print_r(json_encode($response));
        die();
    }
    
    if ($articulo["PRIVACIDAD"] != 1) {
        $response = ["response" => "error", "message" => "Este artículo no es privado"];
        print_r(json_encode($response));
        die();
    }
    
    if ($articulo["AUTHOR"] == $id_usuario_solicitante) {
        $response = ["response" => "error", "message" => "No puedes solicitar acceso a tu propio artículo"];
        print_r(json_encode($response));
        die();
    }
    
    $ya_tiene_acceso = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION", [
        "ID_ARTICULO" => $id_articulo,
        "ID_USUARIO_INVITADO" => $id_usuario_solicitante,
        "ESTADO" => 1,
        "ARCHIVADO" => 0
    ]);
    
    if ($ya_tiene_acceso) {
        $response = ["response" => "error", "message" => "Ya tienes acceso a este artículo"];
        print_r(json_encode($response));
        die();
    }
    
    $solicitud_existente = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ['ID','ARCHIVADO'], [
        "TIPO" => "request-access",
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $articulo["AUTHOR"],
        "FROM_USER" => $id_usuario_solicitante,
        "ID_ARTICLE" => $id_articulo,
        "ARCHIVADO" => 0
    ]);
    
    if ($solicitud_existente) {
        $response = ["response" => "info", "message" => "Ya has enviado una solicitud de acceso a este artículo"];
        print_r(json_encode($response));
        die();
    }
    
    $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
        "TIPO" => "request-access",
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $articulo["AUTHOR"],
        "FROM_USER" => $id_usuario_solicitante,
        "NUEVA" => 1,
        "VISTO" => 0,
        "ID_ARTICLE" => $id_articulo,
        "ARCHIVADO" => 0
    ]);
    
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al enviar solicitud: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    
    $response = [
        "response" => "success",
        "message" => "Tu solicitud de acceso ha sido enviada al autor. Te notificaremos cuando responda."
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_solicitar_acceso");

// ============================== GET Buscar Usuarios
$router->map('GET', "$entidad/buscar-usuarios", function () {
    global $database;
    
    $query = $_REQUEST['q'] ?? '';
    $id_articulo = $_REQUEST['id_articulo'] ?? null;
    $usuario_actual = $_REQUEST['usuario_actual'] ?? 0;
    
    if (strlen($query) < 2) {
        $response = ["response" => "success", "data" => [], "message" => "Escribe al menos 2 caracteres"];
        print_r(json_encode($response));
        die();
    }
    
    $where_conditions = [
        "AND" => [
            "ARCHIVADO" => 0,
            "ACTIVO" => 1,
            "OR" => [
                "NOMBRE[~]" => $query,
                "USUARIO[~]" => $query
            ]
        ],
        "LIMIT" => 10
    ];
    
    // Excluir al usuario actual de los resultados
    if ($usuario_actual > 0) {
        $where_conditions["AND"]["ID[!]"] = $usuario_actual;
    }
    
    $usuarios = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "ID",
            "NOMBRE",
            "USUARIO",
            "FOTO_PERFIL"
        ],
        $where_conditions
    );
    
    if ($id_articulo) {
        $invitados_ids = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION",
            "ID_USUARIO_INVITADO",
            [
                "ID_ARTICULO" => $id_articulo,
                "ARCHIVADO" => 0
            ]
        );
        
        $usuarios = array_filter($usuarios, function($usuario) use ($invitados_ids) {
            return !in_array($usuario['ID'], $invitados_ids);
        });
        $usuarios = array_values($usuarios);
    }
    
    $response = [
        "response" => "success",
        "data" => $usuarios,
        "total" => count($usuarios)
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_buscar_usuarios");

// ============================== GET Artículos Invitados (con invitación aceptada)
$router->map('GET', "$entidad/articulos-invitados", function () {
    global $database;
    
    $usuario_id = $_REQUEST['usuario_id'] ?? 0;
    
    if (!$usuario_id) {
        $response = ["response" => "error", "message" => "Usuario no especificado"];
        print_r(json_encode($response));
        die();
    }
    
    $articulos = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ASISTIDO_IA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
            "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID(AUTHOR_ID)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
            "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX"
        ],
        [
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ID_USUARIO_INVITADO" => $usuario_id,
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ESTADO" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO_INVITACION.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION" => "DESC"]
        ]
    );
    
    $response = [
        "response" => "success",
        "data" => $articulos,
        "total" => count($articulos)
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_articulos_invitados");

// ============================== PUT Actualizar solo PRIVACIDAD
$router->map('PUT', "$entidad/articulo/privacidad", function () {
    global $database, $INSTANCIA;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    $id_articulo = $_REQUEST['id'] ?? null;
    $nueva_privacidad = $data['privacidad'] ?? null;
    $usuario_actual = $data['usuario_actual'] ?? 0;
    
    if (!$id_articulo || $nueva_privacidad === null) {
        $response = ["response" => "error", "message" => "Parámetros incompletos"];
        print_r(json_encode($response));
        die();
    }
    
    $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "ID", "AUTHOR", "PRIVACIDAD", "URL_TOKEN"
    ], [
        "ID" => $id_articulo,
        "ARCHIVADO" => 0
    ]);
    
    if (!$articulo) {
        $response = ["response" => "error", "message" => "Artículo no encontrado"];
        print_r(json_encode($response));
        die();
    }
    
    if ($articulo["AUTHOR"] != $usuario_actual) {
        $response = ["response" => "error", "message" => "No tienes permiso para modificar este artículo"];
        print_r(json_encode($response));
        die();
    }
    
    // Validar rango permitido de privacidad (0,1,2,3). El valor 3 está reservado para artículos de grupos.
    $nueva_privacidad = (int)$nueva_privacidad;
    if (!in_array($nueva_privacidad, [0,1,2,3], true)) {
        $response = ["response" => "error", "message" => "Valor de privacidad inválido."];
        print_r(json_encode($response));
        die();
    }

    $columns_update = [
        "PRIVACIDAD" => $nueva_privacidad,
        "FECHA_MODIFICACION" => date("Y-m-d H:i:s")
    ];
    
    if ($nueva_privacidad === 2) {
        if (empty($articulo["URL_TOKEN"])) {
            $columns_update["URL_TOKEN"] = bin2hex(random_bytes(32));
        }
    } else {
        $columns_update["URL_TOKEN"] = null;
    }
    
    $database->update("TBL_CUSTOM_BLOGUI_ARTICULO", $columns_update, [
        "ID" => $id_articulo
    ]);
    
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al actualizar privacidad: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    
    $articulo_actualizado = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "PRIVACIDAD", "URL_TOKEN"
    ], [
        "ID" => $id_articulo
    ]);
    
    $response = [
        "response" => "success", 
        "message" => "Privacidad actualizada correctamente",
        "privacidad" => (int)$articulo_actualizado["PRIVACIDAD"],
        "url_token" => $articulo_actualizado["URL_TOKEN"]
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . "_actualizar_privacidad");

// Actualizar Articulo
$router->map('PUT', "$entidad/articulo/", function () {
    global $database, $INSTANCIA, $articulo_blogui, $response;

    // Configuración de charset (se mantiene igual)
    header('Content-Type: application/json; charset=utf-8');
    $json = file_get_contents("php://input");
    $json = mb_convert_encoding($json, 'UTF-8', 'auto');
    $articulo_blogui = json_decode($json);

    $pdo = $database->pdo;
    $pdo->exec("SET NAMES 'utf8mb4'");
    $pdo->exec("SET CHARACTER SET utf8mb4");
    $pdo->exec("SET character_set_connection=utf8mb4");

    date_default_timezone_set('America/Mexico_City');

    $database->action(function ($database) {
        global $articulo_blogui, $response, $columns, $INSTANCIA;

        // Verificar si es autoguardado (no se envía status o status = 0)
        $isAutoSave = !isset($articulo_blogui->status) || $articulo_blogui->status === 0;
        
        if($isAutoSave)
        {
            $titulo_limpio = isset($articulo_blogui->titulo) ? trim($articulo_blogui->titulo) : "";
            $descripcion_limpia = isset($articulo_blogui->descripcion) ? trim($articulo_blogui->descripcion) : "";
            $contenido_limpio = isset($articulo_blogui->contenido) ? trim(strip_tags($articulo_blogui->contenido)) : "";
            
            if(empty($titulo_limpio) && empty($descripcion_limpia) && empty($contenido_limpio))
            {
                $response = ["response" => "error", "message" => "No se puede guardar un artículo completamente vacío"];
                echo json_encode($response, JSON_UNESCAPED_UNICODE);
                die();
            }
        }

        // 1. Obtener más datos del artículo actual para comparación
        $articulo_actual = $database->get(
            'TBL_CUSTOM_BLOGUI_ARTICULO',
            [
                "TITULO", "DESCRIPCION", "CONTENIDO", "ID_CATEGORIA", 
                "ETIQUETAS", "STATUS", "FECHA_PUBLICACION", "PRIVACIDAD", "URL_TOKEN"
            ],
            ['ID' => $_REQUEST['id'], 'AUTHOR' => $articulo_blogui->author]
        );

        // Columnas base para actualizar
        $columns = [
            "AUTHOR" => $articulo_blogui->author,
            "TITULO" => $articulo_blogui->titulo,
            "DESCRIPCION" => $articulo_blogui->descripcion,
            "CONTENIDO" => $articulo_blogui->contenido . '',
            "ID_CATEGORIA" => $articulo_blogui->categoria,
            "ETIQUETAS" => $articulo_blogui->tags,
            "TIEMPO_LECTURA" => $articulo_blogui->time,
            "APTO_MENORES" => $articulo_blogui->is_suitable,
            "ASISTIDO_IA" => $articulo_blogui->is_IA,
            "ID_COLOR" => 2,
            "STATUS" => 0,
            // Si no se envía privacidad en el payload, conservar el valor actual (incluido 3 para artículos de grupo).
            "PRIVACIDAD" => isset($articulo_blogui->privacidad)
                ? (int)$articulo_blogui->privacidad
                : (int)$articulo_actual['PRIVACIDAD'],
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s") // Siempre actualizamos modificación
        ];
        //fecha edicion cambio
        // Verificar si es una edición de artículo ya publicado/programado
        $esEdicionDePublicado = ($articulo_actual['STATUS'] == 1 || $articulo_actual['STATUS'] == -1);
        
        // Verificar si hay cambios en contenido importante
        $huboCambios = (
            trim($articulo_blogui->titulo) !== trim($articulo_actual['TITULO']) ||
            trim($articulo_blogui->descripcion) !== trim($articulo_actual['DESCRIPCION']) ||
            trim($articulo_blogui->contenido) !== trim($articulo_actual['CONTENIDO']) ||
            $articulo_blogui->categoria != $articulo_actual['ID_CATEGORIA'] ||
            trim($articulo_blogui->tags) !== trim($articulo_actual['ETIQUETAS'])
        );

        // Actualizar FECHA_EDICION solo si:
        // 1. El artículo ya estaba publicado/programado
        // 2. Hubo cambios en contenido importante
        if ($esEdicionDePublicado && $huboCambios) {
            $columns["FECHA_EDICION"] = date("Y-m-d H:i:s");
        }

        // Lógica para publicación/programación (se mantiene igual)
        if ($articulo_blogui->status == 1) {
            $columns["STATUS"] = 1;
            if (empty($articulo_actual['FECHA_PUBLICACION'])) {
                $columns["FECHA_PUBLICACION"] = date("Y-m-d H:i:s");
            }
        }

        if ($articulo_blogui->status == -1) {
            $timestamp = strtotime($articulo_blogui->fecha_publicacion);
            if ($timestamp !== false) {
                $columns["FECHA_PUBLICACION"] = date("Y-m-d H:i:s", $timestamp);
                $columns["STATUS"] = -1;
            }
        }

        if (isset($articulo_blogui->privacidad) && $articulo_blogui->privacidad == 2) {
            if (empty($articulo_actual['URL_TOKEN'])) {
                $columns["URL_TOKEN"] = bin2hex(random_bytes(32));
            }
        }

        if (isset($articulo_blogui->privacidad) && $articulo_blogui->privacidad != 2) {
            $columns["URL_TOKEN"] = null;
        }
        
        // Ejecutar actualización
        $data = $database->update(
            'TBL_CUSTOM_BLOGUI_ARTICULO',
            $columns,
            ["ID" => $_REQUEST['id'], "AUTHOR" => $articulo_blogui->author]
        );

        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "message" => $database->error()[2]];
            return false;
        }
        
        // Limpiar notificaciones existentes de menciones antes de crear las nuevas
        limpiarNotificacionesArticulo($database, (int)$_REQUEST['id'], "mention-blogui");
        limpiarNotificacionesArticulo($database, (int)$_REQUEST['id'], "mention-user");
        
        // Procesar notificaciones para menciones de otros artículos en este artículo
        $mentionedArticleIds = extractMentionedArticleIds($articulo_blogui->contenido);
        $result = notifyArticleMentions($database, $INSTANCIA, $articulo_blogui->author, (int)$_REQUEST['id'], $mentionedArticleIds);

        $mentionedUserIds = extractMentionedUserIds($articulo_blogui->contenido);
        notifyUserMentions($database, $INSTANCIA, $articulo_blogui->author, (int)$_REQUEST['id'], $mentionedUserIds);
        
        // === Notificación blogui-published ===
        // Solo crear/actualizar notificación si el STATUS cambió a 1 (de 0 o -1 a 1)
        // No actualizar si ya estaba publicado (evita que autoguardado actualice notificaciones)
        if ($columns["STATUS"] == 1 && $articulo_actual['STATUS'] != 1) {

            $idArticulo = (int)$_REQUEST['id'];
            $idUsuario  = (int)$articulo_blogui->author;
            $now = date("Y-m-d H:i:s");

            // Revisar si YA existe la notificación
            $notificacion = $database->get(
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                ["ID"],
                [
                    "ID_ARTICLE" => $idArticulo,
                    "ID_USUARIO" => $idUsuario,
                    "TIPO"       => "blogui-published",
                    "FROM_USER"  => null
                ]
            );

            if ($notificacion) {
                // Actualizar
                $database->update(
                    "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                    [
                        "NUEVA"          => 1,
                        "VISTO"          => 0,
                        "ARCHIVADO"      => 0,
                        "FECHA_CREACION" => $now
                    ],
                    ["ID" => $notificacion["ID"]]
                );
            } else {
                // Crear
                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "ID_INSTANCIA"   => $INSTANCIA,
                    "ID_USUARIO"     => $idUsuario,
                    "FROM_USER"      => null,
                    "TIPO"           => "blogui-published",
                    "NUEVA"          => 1,
                    "VISTO"          => 0,
                    "ID_ARTICLE"     => $idArticulo,
                    "ARCHIVADO"      => 0,
                    "FECHA_CREACION" => $now
                ]);
            }
        }

        $groupId = extractArticleGroupId($database, $INSTANCIA, (int)$_REQUEST['id']);
        if ($groupId) {
            notifyGroupPublication($database, $INSTANCIA, $groupId, $articulo_blogui->author, (int)$_REQUEST['id']);
        }

        $response = ["response" => "success", "data" => $data->rowCount()];
        return true;
    });

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
    die();
}, $entidad . "_actualizar_articulo");

$router->map('PUT', "$entidad/articulo/publicar", function () {
    global $database, $INSTANCIA;

    date_default_timezone_set('America/Mexico_City');
    $now = date("Y-m-d H:i:s");

    // Obtener los artículos que se van a publicar
    $articulos = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO",
        ["ID", "AUTHOR"],
        [
            "FECHA_PUBLICACION[>=]" => $now,
            "FECHA_PUBLICACION[<]"  => date("Y-m-d H:i:s", strtotime("+5 minutes")),
            "STATUS" => -1
        ]
    );

    // Actualizar a publicado
    $database->update(
        "TBL_CUSTOM_BLOGUI_ARTICULO",
        ["STATUS" => 1],
        [
            "FECHA_PUBLICACION[>=]" => $now,
            "FECHA_PUBLICACION[<]"  => date("Y-m-d H:i:s", strtotime("+5 minutes")),
            "STATUS" => -1
        ]
    );

    // Crear o actualizar notificaciones
    foreach ($articulos as $art) {

        $notificacion = $database->get(
            "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
            ["ID"],
            [
                "ID_ARTICLE" => $art["ID"],
                "ID_USUARIO" => $art["AUTHOR"],
                "TIPO"       => "blogui-published",
                "FROM_USER"  => null
            ]
        );

        if ($notificacion) {
            // Actualizar notificación existente
            $database->update(
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "NUEVA"          => 1,
                    "VISTO"          => 0,
                    "ARCHIVADO"      => 0,
                    "FECHA_CREACION" => $now
                ],
                ["ID" => $notificacion["ID"]]
            );
        } else {
            // Crear notificación nueva
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "ID_INSTANCIA"   => $INSTANCIA,
                "ID_USUARIO"     => $art["AUTHOR"],
                "FROM_USER"      => null,
                "TIPO"           => "blogui-published",
                "NUEVA"          => 1,
                "VISTO"          => 0,
                "ID_ARTICLE"     => $art["ID"],
                "ARCHIVADO"      => 0,
                "FECHA_CREACION" => $now
            ]);
        }
    }

    $response = [
        "response" => "success",
        "message"  => "Artículos programados publicados",
        "cantidad" => count($articulos)
    ];

    echo json_encode($response);
    die();
});

$router->map('GET',"$entidad/articulo/usuario",function(){
    global $database;
    // $tables
    $table = "TBL_CUSTOM_BLOGUI_ARTICULO";
    $categoria_table = "TBL_CUSTOM_BLOGUI_CATEGORIA";
    $usuarios_table = "TBL_CUSTOM_BLOGUI_USUARIOS";
    $likes_table = "TBL_CUSTOM_BLOGUI_LIKE";
    $saved_table = "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO";
    $color_table = "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR"; 

    // Joins
    $join = [
        "[><]$categoria_table" => ["ID_CATEGORIA"=>"ID"],
        "[><]$usuarios_table" => ["AUTHOR"=>"ID"],
        "[>]$saved_table" => ["AUTHOR" => "AUTOR", "ID" => "ID_ARTICULO"],
        "[><]$color_table" => ["ID_COLOR" => "ID"] 
    ];

    // columns
    $table_columns = [
        "$table.ID","$table.AUTHOR","$table.ASISTIDO_IA","$table.TITULO(TITULO_ARTICULO)","$table.TITULO",
        "$table.CONTENIDO","$table.CONTENIDO(CONTENIDO_ARTICULO)","$table.STATUS","$table.DESCRIPCION",
        "$table.FECHA_CREACION","$table.FECHA_EDICION","$table.FECHA_MODIFICACION", "$table.FECHA_PUBLICACION",
        "$table.DESCRIPCION","$table.LIKES","$table.VISTAS","$table.COMENTARIOS","$table.TIEMPO_LECTURA",
        "$table.ANCLADO","$table.ARCHIVADO","$table.ID_CATEGORIA","$table.DESTACADO","$table.PRIVACIDAD","$table.URL_TOKEN"
    ];
    $categorias_columns = [
        "$categoria_table.NOMBRE","$categoria_table.NOMBRE(NOMBRE_CATEGORIA)",
    ];
    $usuarios_columns = [
        "$usuarios_table.USUARIO","$usuarios_table.NOMBRE(AUTOR_ARTICULO)",
        "$usuarios_table.NOMBRE(NOMBRE_USUARIO)","$usuarios_table.BIOGRAFIA",
        "$usuarios_table.FOTO_PERFIL","$usuarios_table.USUARIO","$usuarios_table.INSIGNIA",
        "$usuarios_table.VERIFICADO","$usuarios_table.OFICIAL","$usuarios_table.ACTIVO"
    ];
    $color_columns = [
        "$color_table.VALOR_HEX", 
    ];
    $columns = array_merge($table_columns,$categorias_columns,$usuarios_columns,$color_columns);

    // Where
    $where = [
        "$table.AUTHOR"   => $_REQUEST["id"],
        "$table.ARCHIVADO"=> 0,
        "ORDER"           => ["$table.FECHA_PUBLICACION"=>"DESC"]
    ];
    
    // Verificar si el usuario actual es el dueño del perfil
    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? intval($_REQUEST["usuario_actual"]) : 0;
    $id_perfil = intval($_REQUEST["id"]);
    $es_dueno = ($usuario_actual > 0 && $usuario_actual == $id_perfil);
    
    // Si NO es el dueño, solo mostrar artículos públicos
    if (!$es_dueno) {
        $where["$table.PRIVACIDAD"] = 0;
    }

    // Soporte para múltiples categorías
    if (!empty($_REQUEST["id_categorias"])) {
        $listaCategorias = array_map('intval', explode(",", $_REQUEST["id_categorias"]));
        if (!empty($listaCategorias)) {
            $where["$table.ID_CATEGORIA"] = $listaCategorias; // WHERE ID_CATEGORIA IN (...)
        }
    }

    // Campos extra según parámetros
    if(isset($_REQUEST['liked'])){
        $columns = array_merge($columns,[
            "LIKED[Int]" => Medoo\Medoo::raw("CASE WHEN $likes_table.ID IS NOT NULL THEN 1 ELSE 0 END")
        ]);
    }
    if(isset($_REQUEST['saved'])){
        $columns = array_merge($columns,[
            "SAVED[Int]" => Medoo\Medoo::raw("CASE WHEN $saved_table.ID IS NOT NULL THEN 1 ELSE 0 END")
        ]);
    }

    // Ejecutar query
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    $get_articulo_blogui->join= $join;
    $get_articulo_blogui->columns = $columns;
    $get_articulo_blogui->where = $where;

    $response = $get_articulo_blogui->execute();

    // ======================== DESCIFRADO DE EMOJIS ========================
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Primero decodificamos los emojis válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Si quedan restos de patrones sospechosos "[EMOJI", los eliminamos
        if (preg_match('/\[EMOJI[^]]*/', $texto_decodificado)) {
            $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        }

        // También eliminamos los casos donde quedó una codificación mal cerrada
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Eliminamos espacios dobles o saltos innecesarios tras limpiar
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }

    if ($response["response"] === "success" && !empty($response["data"])) {
        $autores_ids = array_unique(array_column($response["data"], 'AUTHOR'));
        
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }

        // ================== Modificar datos de usuario inactivo ==================
        foreach ($response["data"] as $key => &$articulo) {
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;

            // === DESCIFRAR EMOJIS EN CAMPOS DE TEXTO ===
            if (isset($articulo["TITULO"]))        $articulo["TITULO"] = descifrarEmojis($articulo["TITULO"]);
            if (isset($articulo["DESCRIPCION"]))   $articulo["DESCRIPCION"] = descifrarEmojis($articulo["DESCRIPCION"]);
            if (isset($articulo["CONTENIDO"]))     $articulo["CONTENIDO"] = descifrarEmojis($articulo["CONTENIDO"]);
            if (isset($articulo["NOMBRE_CATEGORIA"])) $articulo["NOMBRE_CATEGORIA"] = descifrarEmojis($articulo["NOMBRE_CATEGORIA"]);

            // === Usuario inactivo ===
            if (isset($articulo["ACTIVO"]) && $articulo["ACTIVO"] == 0) {
                $articulo["USUARIO"] = "UsuarioDeBlogui";
                $articulo["NOMBRE"] = "Cuenta Eliminada";
                $articulo["AUTOR_ARTICULO"] = "Cuenta Eliminada";
                $articulo["BIOGRAFIA"] = "Este usuario de blogui no está disponible en este momento.";
                $articulo["FOTO_PERFIL"] = null;
                $articulo["INSIGNIA"] = null;
            }
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad . 'get_articulos_usuario');

// ============================== GET Conversaciones por usuarios
$router->map('GET', "$entidad/conversaciones/", function () {
    global $database;

    // Validación básica
    if (!isset($_REQUEST['id']) || !is_numeric($_REQUEST['id']) || $_REQUEST['id'] === '') {
        echo json_encode([
            'response' => 'error',
            'message'  => 'id vacío o inválido'
        ]);
        die();
    }

    $userId = (int) $_REQUEST['id'];

    // Traer TODAS las conversaciones
    $conversaciones = $database->select('TBL_CUSTOM_BLOGUI_CONVERSACIONES', [
        'ID',
        'ID_USUARIO_1',
        'ID_USUARIO_2',
        'ID_ULTIMO_MENSAJE',
        'ID_USUARIO_MENOR',
        'ID_USUARIO_MAYOR',
        'ES_GRUPO',
        'ARCHIVADO'
    ], [
        'AND' => [
            'ARCHIVADO' => 0,
            'OR' => [
                'ID_USUARIO_1' => $userId,
                'ID_USUARIO_2' => $userId
            ]
        ],
        'ORDER' => ['ID_ULTIMO_MENSAJE' => 'DESC']
    ]);

    echo json_encode([
        'response' => 'success',
        'message'  => 'Datos obtenidos',
        'id'       => $userId,
        'data'     => $conversaciones           // siempre será un array (vacío o con varias filas)
    ]);
    die();
}, $entidad . '_obtener_conversaciones');

// ============================== Crear Conversación
$router->map('POST', "$entidad/conversaciones", function () {
    global $database;

    // Validar que vengan ambos IDs
    $data = json_decode(file_get_contents("php://input"), true);

    if (
        isset($data["ID_USUARIO_1"]) && is_numeric($data["ID_USUARIO_1"]) &&
        isset($data["ID_USUARIO_2"]) && is_numeric($data["ID_USUARIO_2"])
    ) 
    {
        $usuario1 = (int)$data["ID_USUARIO_1"];
        $usuario2 = (int)$data["ID_USUARIO_2"];


        if ($usuario1 === $usuario2) {
            print_r(json_encode(["response" => "error", "message" => "Los usuarios no pueden ser iguales"]));
            die();
        }

        // Ordenar los IDs para evitar duplicidad invertida
        $usuario_menor = min($usuario1, $usuario2);
        $usuario_mayor = max($usuario1, $usuario2);

        // Verificar si ya existe la conversación entre los mismos usuarios
        $existe = $database->has("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
            "AND" => [
                "ID_USUARIO_MENOR" => $usuario_menor,
                "ID_USUARIO_MAYOR" => $usuario_mayor,
                "ES_GRUPO" => 0,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($existe) {
            // Obtener el ID de la conversación existente para devolverlo en la respuesta
            $conversacion_existente = $database->get("TBL_CUSTOM_BLOGUI_CONVERSACIONES", 
                ["ID"], 
                [
                    "AND" => [
                        "ID_USUARIO_MENOR" => $usuario_menor,
                        "ID_USUARIO_MAYOR" => $usuario_mayor,
                        "ES_GRUPO" => 0,
                        "ARCHIVADO" => 0
                    ]
                ]
            );
            
            http_response_code(409); // 409 Conflict - el recurso ya existe
            print_r(json_encode([
                "response" => "error", 
                "message" => "Ya existe una conversación entre estos usuarios", 
                "data" => [
                    "conversation_id" => $conversacion_existente["ID"]
                ],
                "error_code" => "CONVERSATION_ALREADY_EXISTS"
            ]));
            die();
        }

        // Insertar la nueva conversación
        $inserted = $database->insert("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
            "ID_USUARIO_1" => $usuario1,
            "ID_USUARIO_2" => $usuario2,
            "ID_USUARIO_MENOR" => $usuario_menor,
            "ID_USUARIO_MAYOR" => $usuario_mayor,
            "ES_GRUPO" => 0,
            "ARCHIVADO" => 0,
            "FECHA_CREACION" => date("Y-m-d H:i:s"),
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
            "USUARIO_CREACION" => $usuario1,
            "USUARIO_ACTUALIZACION" => $usuario1
        ]);

        if ($inserted->rowCount() > 0) {
            http_response_code(201); // 201 Created
            print_r(json_encode([
                "response" => "success", 
                "message" => "Conversación creada exitosamente", 
                "data" => [
                    "conversation_id" => $database->id()
                ]
            ]));
        } else {
            http_response_code(500); // 500 Internal Server Error
            print_r(json_encode([
                "response" => "error", 
                "message" => "No se pudo crear la conversación",
                "error_code" => "CREATION_FAILED"
            ]));
        }
    } else {
        http_response_code(400); // 400 Bad Request
        print_r(json_encode([
            "response" => "error", 
            "message" => "Parámetros incompletos o inválidos. Se requieren ID_USUARIO_1 e ID_USUARIO_2 como números válidos",
            "error_code" => "INVALID_PARAMETERS"
        ]));
    }

    die();
}, $entidad . "_crear_conversacion");


// ================== GET COLORES BLOGUIS ===========================
$router->map('GET', "$entidad/colores", function () {
    $get_colores = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO_COLOR");
    $get_colores->columns = ["ID as id_color", "VALOR_HEX as color_hex"];

    $response = $get_colores->execute();
    print_r(json_encode($response));

    die();
}, $entidad . 'get_colores');

$router->map('GET',"$entidad/articulo/all",function(){
    global $database;
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Primero decodificamos los emojis válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Si quedan restos de patrones sospechosos "[EMOJI", los eliminamos
        if (preg_match('/\[EMOJI[^]]*/', $texto_decodificado)) {
            $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        }

        // También eliminamos los casos donde quedó una codificación mal cerrada
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Eliminamos espacios dobles o saltos innecesarios tras limpiar
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }
    // Obtener parámetros de paginación y ordenamiento
    $ordenamiento = isset($_REQUEST["ordenamiento"]) ? (int)$_REQUEST["ordenamiento"] : 0;
    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $porPagina = isset($_REQUEST["por_pagina"]) ? (int)$_REQUEST["por_pagina"] : 10;
    $usuario_id = isset($_REQUEST["usuario_id"]) ? (int)$_REQUEST["usuario_id"] : null;
    $seen_ids = isset($_REQUEST["seen_ids"]) ? $_REQUEST["seen_ids"] : "";

    // Inicializar variables del algoritmo para evitar errores
    $articulos_novedades = [];
    $articulos_tendencias = [];
    $articulos_aleatorios = [];

    // Validar parámetros
    if ($pagina < 1) $pagina = 1;
    if ($porPagina < 1 || $porPagina > 50) $porPagina = 10;
    
    // Calcular offset
    $offset = ($pagina - 1) * $porPagina;
    
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    
    $get_articulo_blogui->join = [
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA"=>"ID"],
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR"=>"ID"],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"]
    ];
    //fecha edicion cambio
    $get_articulo_blogui->columns = [ 
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
        "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
        "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ASISTIDO_IA",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
        "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO",
        "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
        "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
    ];
    
    // Configurar ordenamiento y paginación
    if ($ordenamiento == 1) {
        // Para "Para ti" - obtener artículos de los últimos 30 días
        $fecha_limite = date('Y-m-d H:i:s', strtotime('-30 days'));
        $where_conditions = [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "STATUS" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[>]" => $fecha_limite,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]" => null, // Asegurar que ID no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]" => null, // Asegurar que AUTHOR no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[!]" => null, // Asegurar que TITULO no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[!]" => null, // Asegurar que FECHA_PUBLICACION no sea NULL
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[!]" => null, // Asegurar que NOMBRE_USUARIO no sea NULL
            "LIMIT" => [0, 500], // Obtener más artículos para compensar filtrado
            "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
        ];
        
        // Excluir artículos del propio usuario si hay usuario_id
        if ($usuario_id) {
            $where_conditions["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]"] = $usuario_id;
            
            // Obtener artículos vistos y leídos ≥100% para referencia, pero NO excluirlos completamente
            // Esto permite obtener más artículos y decidir después cuáles mostrar
            $vistas_usuario = $database->select("TBL_CUSTOM_BLOGUI_VISTA", [
                "ID_ARTICULO"
            ], [
                "ID_USUARIO" => $usuario_id,
                "ARCHIVADO" => 0
            ]);
            
            $articulos_leidos = $database->select("TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", [
                "ID_ARTICULO"
            ], [
                "ID_USUARIO" => $usuario_id,
                "PROGRESO_LECTURA[>=]" => 100
            ]);
            
            // Guardar para usar después en el filtro, pero NO excluir de la consulta inicial
            // Solo excluir leídos completamente (≥100%) para dar prioridad a artículos no completados
            $articulos_leidos_ids = array_column($articulos_leidos, 'ID_ARTICULO');
            if (!empty($articulos_leidos_ids)) {
                $where_conditions["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = $articulos_leidos_ids;
            }
        }
        
        $get_articulo_blogui->where = $where_conditions;
    } else {
        // Ordenamiento por fecha (Todos)
        $get_articulo_blogui->where = [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "STATUS" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1, // Excluir usuarios inactivos
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]" => null, // Asegurar que ID no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]" => null, // Asegurar que AUTHOR no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[!]" => null, // Asegurar que TITULO no sea NULL
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[!]" => null, // Asegurar que FECHA_PUBLICACION no sea NULL
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[!]" => null, // Asegurar que NOMBRE_USUARIO no sea NULL
            "LIMIT" => [$offset, $porPagina * 3],
            "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
        ];
    }

    $response = $get_articulo_blogui->execute();

    if (!isset($response["data"]) || !is_array($response["data"])) {
        $response["data"] = [];
    }

    if ($response["response"] === "error" && empty($response["data"])) {
        $response["response"] = "success";
        $response["data"] = [];
        $response["message"] = "No se encontraron artículos disponibles";
    }

    // ====== DESCIFRAR EMOJIS ======
    if ($response["response"] === "success" && !empty($response["data"])) {
        foreach ($response["data"] as &$art) {
            if (isset($art["TITULO"])) 
                $art["TITULO"] = descifrarEmojis($art["TITULO"]);

            if (isset($art["DESCRIPCION"])) 
                $art["DESCRIPCION"] = descifrarEmojis($art["DESCRIPCION"]);

            if (isset($art["CONTENIDO"])) 
                $art["CONTENIDO"] = descifrarEmojis($art["CONTENIDO"]);
        }
    }
    
    // Filtrar artículos de autores bloqueados y mantener tamaño de página en Explorar
    if ($usuario_id > 0 && $response["response"] === "success" && !empty($response["data"]))
    {
        $response["data"] = filtrarArticulosBloqueados($database, $response["data"], $usuario_id);
        if($ordenamiento != 1)
        {
            $response["data"] = array_slice($response["data"], 0, $porPagina);
        }
        else
        {
            // Para "Para ti", si hay menos de 20 artículos después del filtrado, obtener más
            if (count($response["data"]) < 20) {
                
                // Obtener más artículos sin límite de fecha para "Para ti"
                $where_conditions_mas = [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                    "STATUS" => 1,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]" => null,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]" => null,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[!]" => null,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[!]" => null,
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[!]" => null,
                    "LIMIT" => [0, 500],
                    "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
                ];
                
                if ($usuario_id) {
                    $where_conditions_mas["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]"] = $usuario_id;
                }
                
                $get_articulo_blogui->where = $where_conditions_mas;
                $response_mas = $get_articulo_blogui->execute();
                
                if ($response_mas["response"] === "success" && !empty($response_mas["data"])) {
                    $response_mas["data"] = filtrarArticulosBloqueados($database, $response_mas["data"], $usuario_id);
                    
                    // Evitar duplicados al hacer merge
                    $ids_existentes = array_column($response["data"], 'ID');
                    $articulos_nuevos = array_filter($response_mas["data"], function($articulo) use ($ids_existentes) {
                        return !in_array($articulo['ID'], $ids_existentes);
                    });
                    
                    $response["data"] = array_merge($response["data"], $articulos_nuevos);
                }
            }
            
            // Para "Para ti", NO limitar aquí - dejar que el algoritmo trabaje con todos los artículos disponibles
        }
    }
    
    // Filtrar artículos ya vistos en páginas anteriores para "Para ti"
    if ($ordenamiento == 1 && !empty($seen_ids)) {
        if (!isset($response["data"]) || !is_array($response["data"])) {
            $response["data"] = [];
        }
        
        $seen_ids_array = explode(',', $seen_ids);
        $seen_ids_array = array_map('intval', $seen_ids_array);
        
        $response["data"] = array_filter($response["data"], function($articulo) use ($seen_ids_array) {
            return !in_array($articulo["ID"], $seen_ids_array);
        });
        
        // Reindexar el array después del filtro
        $response["data"] = array_values($response["data"]);
    }

    if ($response["response"] === "success" && !empty($response["data"])) {
        if (!isset($response["data"]) || !is_array($response["data"])) {
            $response["data"] = [];
        }
        
        $autores_ids = !empty($response["data"]) ? array_unique(array_column($response["data"], 'AUTHOR')) : [];
        
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        
        foreach ($response["data"] as $key => &$articulo) {
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;
        }
    }
    

    
    // Aplicar algoritmo de recomendación si es "Para ti" y hay usuario_id
    if ($ordenamiento == 1 && $usuario_id) {
        // Si no hay datos iniciales, obtener artículos adicionales (incluso vistos)
        if (empty($response["data"])) {
            // Obtener artículos sin restricciones de vistos para asegurar que siempre haya contenido
            $where_conditions_respaldo = [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "STATUS" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]" => null,
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[!]" => null,
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[!]" => null,
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[!]" => null,
                "LIMIT" => [0, 200],
                "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
            ];
            
            if ($usuario_id) {
                $where_conditions_respaldo["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]"] = $usuario_id;
            }
            
            $get_articulo_blogui->where = $where_conditions_respaldo;
            $response_respaldo = $get_articulo_blogui->execute();
            
            if (!isset($response_respaldo["data"]) || !is_array($response_respaldo["data"])) {
                $response_respaldo["data"] = [];
            }
            
            if ($response_respaldo["response"] === "success" && !empty($response_respaldo["data"])) {
                // Filtrar bloqueados
                if ($usuario_id > 0) {
                    $response_respaldo["data"] = filtrarArticulosBloqueados($database, $response_respaldo["data"], $usuario_id);
                }
                
                // Marcar todos como vistos para que tengan menor prioridad
                foreach ($response_respaldo["data"] as &$art_respaldo) {
                    $art_respaldo["YA_VISTO"] = true;
                }
                
                $response["data"] = $response_respaldo["data"];
                $response["response"] = "success";
            }
        }
        
        // Continuar con el procesamiento si hay datos
        if (!empty($response["data"])) {
            // Obtener datos del usuario para calcular intereses
            $usuario_data = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ID", "NOMBRE", "EMAIL", "FECHA_CREACION"
            ], ["ID" => $usuario_id]);
            
            if ($usuario_data) {
            // Obtener historial de interacciones del usuario
            $likes_usuario = $database->select("TBL_CUSTOM_BLOGUI_LIKE", [
                "ID_ARTICULO"
            ], [
                "ID_USUARIO" => $usuario_id,
                "ARCHIVADO" => 0
            ]);
            
            $vistas_usuario = $database->select("TBL_CUSTOM_BLOGUI_VISTA", [
                "ID_ARTICULO"
            ], [
                "ID_USUARIO" => $usuario_id,
                "ARCHIVADO" => 0
            ]);
            
            $guardados_usuario = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO", [
                "ID_ARTICULO"
            ], [
                "AUTOR" => $usuario_id,
                "ARCHIVADO" => 0
            ]);
            
            // Obtener artículos que el usuario ha interactuado
            $articulos_likeados = array_column($likes_usuario, 'ID_ARTICULO');
            $articulos_vistos = array_column($vistas_usuario, 'ID_ARTICULO');
            $articulos_guardados = array_column($guardados_usuario, 'ID_ARTICULO');
            
            // Combinar todos los artículos con los que el usuario ha interactuado
            $articulos_interactuados = array_unique(array_merge($articulos_likeados, $articulos_vistos, $articulos_guardados));
            
            // Obtener artículos que el usuario ya ha visto
            $articulos_vistos_ids = array_column($vistas_usuario, 'ID_ARTICULO');
            
            if (!isset($response["data"]) || !is_array($response["data"])) {
                $response["data"] = [];
            }
            
            // Separar artículos en dos grupos: no vistos y vistos
            $articulos_no_vistos = [];
            $articulos_vistos_array = [];
            
            foreach ($response["data"] as $articulo) {
                if (!in_array($articulo["ID"], $articulos_vistos_ids)) {
                    $articulos_no_vistos[] = $articulo;
                } else {
                    // Marcar como visto para que el algoritmo lo priorice menos
                    $articulo["YA_VISTO"] = true;
                    $articulos_vistos_array[] = $articulo;
                }
            }
            
            // Priorizar artículos no vistos, pero si hay menos de 50, agregar vistos como respaldo
            $minimo_articulos_necesarios = 50;
            
            if (count($articulos_no_vistos) < $minimo_articulos_necesarios) {
                // Calcular cuántos artículos vistos necesitamos
                $articulos_faltantes = $minimo_articulos_necesarios - count($articulos_no_vistos);
                
                // Mezclar los vistos y tomar solo los necesarios
                shuffle($articulos_vistos_array);
                $articulos_vistos_respaldo = array_slice($articulos_vistos_array, 0, $articulos_faltantes);
                
                // Combinar: primero los no vistos, luego los vistos como respaldo
                $response["data"] = array_merge($articulos_no_vistos, $articulos_vistos_respaldo);
            } else {
                // Si hay suficientes no vistos, usar solo esos
                $response["data"] = $articulos_no_vistos;
            }
            
            // Reindexar el array después del filtro
            $response["data"] = array_values($response["data"]);
            
            // Si aún no hay suficientes artículos después del filtro, obtener más artículos como respaldo adicional
            if (count($response["data"]) < 10) {
                // Obtener artículos leídos ≥100% para excluirlos también
                $articulos_leidos = $database->select("TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", [
                    "ID_ARTICULO"
                ], [
                    "ID_USUARIO" => $usuario_id,
                    "PROGRESO_LECTURA[>=]" => 100
                ]);
                
                $articulos_leidos_ids = array_column($articulos_leidos, 'ID_ARTICULO');
                // Solo excluir leídos completamente, permitir vistos como respaldo
                $articulos_excluir_completos = $articulos_leidos_ids;
                
                // Obtener más artículos excluyendo solo los leídos completamente y del propio usuario
                $where_conditions = [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                    "STATUS" => 1,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                    "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]" => null,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[!]" => null,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[!]" => null,
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[!]" => null,
                    "LIMIT" => [0, 100],
                    "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
                ];
                
                if (!empty($articulos_excluir_completos)) {
                    $where_conditions["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = $articulos_excluir_completos;
                }
                
                // Excluir artículos del propio usuario
                if ($usuario_id) {
                    $where_conditions["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR[!]"] = $usuario_id;
                }
                
                $get_articulo_blogui->where = $where_conditions;
                
                $response_respaldo = $get_articulo_blogui->execute();
                
                if (!isset($response_respaldo["data"]) || !is_array($response_respaldo["data"])) {
                    $response_respaldo["data"] = [];
                }
                
                // Filtrar artículos de autores bloqueados
                if ($usuario_id > 0 && $response_respaldo["response"] === "success" && !empty($response_respaldo["data"]))
                {
                    $response_respaldo["data"] = filtrarArticulosBloqueados($database, $response_respaldo["data"], $usuario_id);
                }
                
                if ($response_respaldo["response"] === "success" && !empty($response_respaldo["data"])) {
                    // Marcar todos como vistos para que tengan menor prioridad
                    foreach ($response_respaldo["data"] as &$art_respaldo) {
                        $art_respaldo["YA_VISTO"] = true;
                    }
                    
                    // Combinar con los existentes
                    $ids_existentes = array_column($response["data"], 'ID');
                    $articulos_nuevos_respaldo = array_filter($response_respaldo["data"], function($art) use ($ids_existentes) {
                        return !in_array($art["ID"], $ids_existentes);
                    });
                    
                    $response["data"] = array_merge($response["data"], $articulos_nuevos_respaldo);
                    $response["data"] = array_values($response["data"]);
                    
                    // Recalcular seguidores para los nuevos artículos
                    $autores_ids = array_unique(array_column($response["data"], 'AUTHOR'));
                    
                    $seguidores_query = $database->select(
                        "TBL_CUSTOM_BLOGUI_FOLLOWER",
                        [
                            "ID_USUARIO",
                            "total_seguidores" => $database->raw("COUNT(*)")
                        ],
                        [
                            "ID_USUARIO" => $autores_ids,
                            "ARCHIVADO" => 0,
                            "GROUP" => "ID_USUARIO"
                        ]
                    );
                    
                    $seguidores_map = [];
                    foreach ($seguidores_query as $seguidor) {
                        $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
                    }
                    
                    foreach ($response["data"] as $key => &$articulo) {
                        $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;
                    }
            }
        }
    }
            
        // Si hay pocos artículos, usar algoritmo simple
        if (count($response["data"]) < 10) {
            // Aplicar ordenamiento aleatorio simple pero NO limitar aquí
            shuffle($response["data"]);
            
            // Aplicar paginación después del algoritmo simple
            $response["data"] = array_slice($response["data"], $offset, $porPagina);
        } else {
            
            $categorias_interes = [];
            $etiquetas_interes = [];
            
            if (!empty($articulos_interactuados)) {
                $articulos_data = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", [
                    "ID_CATEGORIA", "ETIQUETAS"
                ], [
                    "ID" => $articulos_interactuados
                ]);
                
                foreach ($articulos_data as $art) {
                    if ($art["ID_CATEGORIA"]) {
                        $categorias_interes[$art["ID_CATEGORIA"]] = ($categorias_interes[$art["ID_CATEGORIA"]] ?? 0) + 1;
                    }
                    if ($art["ETIQUETAS"]) {
                        $etiquetas = explode(',', $art["ETIQUETAS"]);
                        foreach ($etiquetas as $etiqueta) {
                            $etiqueta = trim($etiqueta);
                            if ($etiqueta) {
                                $etiquetas_interes[$etiqueta] = ($etiquetas_interes[$etiqueta] ?? 0) + 1;
                            }
                        }
                    }
                }
            }
            
            // Calcular scores para cada artículo usando una semilla más dinámica
            $nueva_semilla = isset($_REQUEST["nueva_semilla"]) ? (int)$_REQUEST["nueva_semilla"] : 0;
            
            if ($nueva_semilla) {
                // Si se solicita nueva semilla, usar timestamp actual + microsegundos + usuario_id
                $semilla = $usuario_id + time() + (int)(microtime(true) * 1000000);
            } else {
                // Semilla normal que cambia cada 5 minutos (300 segundos)
                $semilla = $usuario_id + (int)(time() / 300);
            }
            
            // Usar una semilla más robusta
            srand($semilla);
            mt_srand($semilla);
            
            // Función para ordenamiento híbrido (score + aleatoriedad)
            function ordenarConScoreYAleatoriedad($articulos, $cantidad_necesaria, $semilla) {
                if (empty($articulos)) return [];
                
                // Eliminar duplicados antes de procesar
                $ids_unicos = [];
                $articulos = array_filter($articulos, function($articulo) use (&$ids_unicos) {
                    if (!in_array($articulo['ID'], $ids_unicos)) {
                        $ids_unicos[] = $articulo['ID'];
                        return true;
                    }
                    return false;
                });
                $articulos = array_values($articulos);
                
                // Ordenar por score primero
                usort($articulos, function($a, $b) {
                    return $b["SCORE"] <=> $a["SCORE"];
                });
                
                // Dividir en buckets por score
                $total_articulos = count($articulos);
                $bucket_size = max(1, floor($total_articulos / 3)); // 3 buckets
                
                $bucket_alto = array_slice($articulos, 0, $bucket_size);
                $bucket_medio = array_slice($articulos, $bucket_size, $bucket_size);
                $bucket_bajo = array_slice($articulos, $bucket_size * 2);
                
                // Mezclar dentro de cada bucket usando la semilla
                srand($semilla + 1); // Semilla diferente para cada bucket
                shuffle($bucket_alto);
                
                srand($semilla + 2);
                shuffle($bucket_medio);
                
                srand($semilla + 3);
                shuffle($bucket_bajo);
                
                // Combinar buckets con prioridad: alto (60%), medio (30%), bajo (10%)
                $resultado = [];
                $ids_resultado = [];
                
                // Función auxiliar para agregar sin duplicados
                $agregar_sin_duplicados = function($articulo) use (&$resultado, &$ids_resultado) {
                    if (!in_array($articulo['ID'], $ids_resultado)) {
                        $resultado[] = $articulo;
                        $ids_resultado[] = $articulo['ID'];
                        return true;
                    }
                    return false;
                };
                
                // Agregar artículos del bucket alto (60% de la cantidad necesaria)
                $alto_count = min(count($bucket_alto), floor($cantidad_necesaria * 0.6));
                for ($i = 0; $i < $alto_count; $i++) {
                    $agregar_sin_duplicados($bucket_alto[$i]);
                }
                
                // Agregar artículos del bucket medio (30% de la cantidad necesaria)
                $medio_count = min(count($bucket_medio), floor($cantidad_necesaria * 0.3));
                for ($i = 0; $i < $medio_count; $i++) {
                    $agregar_sin_duplicados($bucket_medio[$i]);
                }
                
                // Agregar artículos del bucket bajo (10% de la cantidad necesaria)
                $bajo_count = min(count($bucket_bajo), floor($cantidad_necesaria * 0.1));
                for ($i = 0; $i < $bajo_count; $i++) {
                    $agregar_sin_duplicados($bucket_bajo[$i]);
                }
                
                // Si no tenemos suficientes artículos, llenar con lo que tengamos
                while (count($resultado) < $cantidad_necesaria && count($resultado) < $total_articulos) {
                    $agregado = false;
                    
                    if ($alto_count < count($bucket_alto)) {
                        $agregado = $agregar_sin_duplicados($bucket_alto[$alto_count++]);
                    }
                    
                    if (!$agregado && $medio_count < count($bucket_medio)) {
                        $agregado = $agregar_sin_duplicados($bucket_medio[$medio_count++]);
                    }
                    
                    if (!$agregado && $bajo_count < count($bucket_bajo)) {
                        $agregado = $agregar_sin_duplicados($bucket_bajo[$bajo_count++]);
                    }
                    
                    if (!$agregado) {
                        break;
                    }
                }
                
                return array_slice($resultado, 0, $cantidad_necesaria);
            }
            
            // Separar artículos por categorías: novedades, tendencias y aleatorios
            $articulos_novedades = [];
            $articulos_tendencias = [];
            $articulos_aleatorios = [];
            
            $fecha_limite_novedades = date('Y-m-d H:i:s', strtotime('-5 days')); // Artículos de los últimos 5 días
            $fecha_limite_tendencias = date('Y-m-d H:i:s', strtotime('-15 days')); // Artículos de los últimos 15 días
            $fecha_limite_aleatorios = date('Y-m-d H:i:s', strtotime('-3 days')); // Artículos de los últimos 3 días
            
            foreach ($response["data"] as &$articulo) {
                // Calcular score de popularidad
                $max_likes = max(array_column($response["data"], 'LIKES'));
                $max_vistas = max(array_column($response["data"], 'VISTAS'));
                $max_comentarios = max(array_column($response["data"], 'COMENTARIOS'));
                
                $score_popularidad = 0;
                if ($max_likes > 0) $score_popularidad += ($articulo["LIKES"] / $max_likes) * 0.4;
                if ($max_vistas > 0) $score_popularidad += ($articulo["VISTAS"] / $max_vistas) * 0.4;
                if ($max_comentarios > 0) $score_popularidad += ($articulo["COMENTARIOS"] / $max_comentarios) * 0.2;
                
                // Calcular score personalizado del usuario
                $score_personalizado = 0;
                
                // Interés por categoría
                if (isset($categorias_interes[$articulo["ID_CATEGORIA"]])) {
                    $max_cat = max($categorias_interes);
                    $score_personalizado += ($categorias_interes[$articulo["ID_CATEGORIA"]] / $max_cat) * 0.4;
                }
                
                // Interés por etiquetas
                if ($articulo["ETIQUETAS"] && !empty($etiquetas_interes)) {
                    $etiquetas_articulo = explode(',', $articulo["ETIQUETAS"]);
                    $coincidencias = 0;
                    foreach ($etiquetas_articulo as $etiqueta) {
                        $etiqueta = trim($etiqueta);
                        if (isset($etiquetas_interes[$etiqueta])) {
                            $coincidencias += $etiquetas_interes[$etiqueta];
                        }
                    }
                    if ($coincidencias > 0) {
                        $max_etiquetas = max($etiquetas_interes);
                        $score_personalizado += ($coincidencias / $max_etiquetas) * 0.3;
                    }
                }
                
                // Interés por autor (si ha interactuado con otros artículos del mismo autor)
                $articulos_autor = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO", [
                    "ID" => $articulos_interactuados,
                    "AUTHOR" => $articulo["AUTHOR"]
                ]);
                if ($articulos_autor > 0) {
                    $score_personalizado += 0.3;
                }
                
                // Penalizar artículos ya vistos para que tengan menor prioridad
                $penalizacion_visto = 0.0;
                if (isset($articulo["YA_VISTO"]) && $articulo["YA_VISTO"] === true) {
                    // Reducir el score personalizado en un 50% si ya fue visto
                    $penalizacion_visto = 0.5;
                }
                
                // Aplicar penalización al score personalizado
                $score_personalizado_ajustado = $score_personalizado * (1 - $penalizacion_visto);
                
                // Categorizar artículos (cada artículo solo en una categoría)
                if ($articulo["FECHA_PUBLICACION"] >= $fecha_limite_novedades) {
                    // Novedades (últimos 5 días) - Score basado únicamente en interacciones
                    $articulo["CATEGORIA_ALGORITMO"] = "novedad";
                    $articulo["SCORE"] = ($score_personalizado_ajustado * 0.8) + ($score_popularidad * 0.2); // 80% personalizado ajustado, 20% popularidad
                    $articulos_novedades[] = $articulo;
                } elseif ($articulo["FECHA_PUBLICACION"] >= $fecha_limite_tendencias && $score_popularidad > 0.4 && $articulo["FECHA_PUBLICACION"] < $fecha_limite_novedades) {
                    // Tendencias (últimos 15 días con alta interacción, pero no en los últimos 5 días)
                    $articulo["CATEGORIA_ALGORITMO"] = "tendencia";
                    $articulo["SCORE"] = ($score_personalizado_ajustado * 0.6) + ($score_popularidad * 0.4); // 60% personalizado ajustado, 40% popularidad
                    $articulos_tendencias[] = $articulo;
                } elseif ($articulo["FECHA_PUBLICACION"] >= $fecha_limite_aleatorios && $articulo["FECHA_PUBLICACION"] < $fecha_limite_novedades) {
                    // Aleatorios (últimos 3 días, pero no en los últimos 5 días para evitar duplicados con novedades)
                    $articulo["CATEGORIA_ALGORITMO"] = "aleatorio";
                    $articulo["SCORE"] = ($score_personalizado_ajustado * 0.7) + ($score_popularidad * 0.3); // 70% personalizado ajustado, 30% popularidad
                    $articulos_aleatorios[] = $articulo;
                } else {
                    // Artículos más antiguos o que no cumplen las condiciones anteriores
                    $articulo["CATEGORIA_ALGORITMO"] = "aleatorio";
                    $articulo["SCORE"] = ($score_personalizado_ajustado * 0.5) + ($score_popularidad * 0.5); // 50% personalizado ajustado, 50% popularidad
                    $articulos_aleatorios[] = $articulo;
                }
            }
            
            
            // Ordenar cada categoría por su score
            usort($articulos_novedades, function($a, $b) {
                return $b["SCORE"] <=> $a["SCORE"];
            });
            
            usort($articulos_tendencias, function($a, $b) {
                return $b["SCORE"] <=> $a["SCORE"];
            });
            
            usort($articulos_aleatorios, function($a, $b) {
                return $b["SCORE"] <=> $a["SCORE"];
            });
            
            // Calcular cuántos artículos tomar de cada categoría
            // Generar suficientes artículos para múltiples páginas
            $articulos_por_pagina = $porPagina;
            $paginas_a_generar = 5; // Generar artículos para 5 páginas
            $total_articulos_necesarios = $articulos_por_pagina * $paginas_a_generar;
            
            $novedades_count = (int)($total_articulos_necesarios * 0.6); // 60% novedades
            $tendencias_count = (int)($total_articulos_necesarios * 0.3); // 30% tendencias  
            $aleatorios_count = $total_articulos_necesarios - $novedades_count - $tendencias_count; // 10% aleatorios (resto)
            

            
            // Ajustar si no hay suficientes artículos en alguna categoría
            $ajustes = [];
            
            if (count($articulos_novedades) < $novedades_count) {
                $exceso = $novedades_count - count($articulos_novedades);
                $novedades_count = count($articulos_novedades);
                $aleatorios_count += $exceso;
                $ajustes[] = "Novedades insuficientes, exceso=$exceso va a aleatorios";
            }
            
            if (count($articulos_tendencias) < $tendencias_count) {
                $exceso = $tendencias_count - count($articulos_tendencias);
                $tendencias_count = count($articulos_tendencias);
                $aleatorios_count += $exceso;
                $ajustes[] = "Tendencias insuficientes, exceso=$exceso va a aleatorios";
            }
            
            if (count($articulos_aleatorios) < $aleatorios_count) {
                $aleatorios_count = count($articulos_aleatorios);
                $ajustes[] = "Aleatorios insuficientes, usando todos disponibles";
            }
            

            
            // PASO 1: Ordenamiento híbrido para novedades (score + aleatoriedad)
            $articulos_novedades_seleccionados = ordenarConScoreYAleatoriedad($articulos_novedades, $novedades_count, $semilla);
            
            // PASO 2: Ordenamiento híbrido para tendencias (score + aleatoriedad)
            $articulos_tendencias_seleccionados = ordenarConScoreYAleatoriedad($articulos_tendencias, $tendencias_count, $semilla);
            
            // PASO 3: Ordenamiento híbrido para aleatorios (score + aleatoriedad)
            $articulos_aleatorios_seleccionados = ordenarConScoreYAleatoriedad($articulos_aleatorios, $aleatorios_count, $semilla);
            

            
            // Verificar que tenemos suficientes artículos para generar el patrón
            $total_seleccionados = count($articulos_novedades_seleccionados) + count($articulos_tendencias_seleccionados) + count($articulos_aleatorios_seleccionados);
            
            if ($total_seleccionados == 0) {
                // Si no hay artículos seleccionados, usar todos los disponibles
                $articulos_aleatorios_seleccionados = $articulos_aleatorios;
                $total_seleccionados = count($articulos_aleatorios_seleccionados);
            }
            
            // Crear patrón de acomodo: 2 novedades, 1 tendencia, 2 novedades, 1 tendencia...
            // Aplicado exactamente para bloques de $porPagina artículos
            $response["data"] = [];
            $novedades_index = 0;
            $tendencias_index = 0;
            $aleatorios_index = 0;
            

            
            // Aplicar paginación simple después del algoritmo
            $offset = ($pagina - 1) * $porPagina;
            
            // Crear paquetes de 10 artículos con distribución 2-1-2-1
            $paquetes = [];
            $novedades_index = 0;
            $tendencias_index = 0;
            $aleatorios_index = 0;
            
            // Calcular cuántos paquetes completos podemos crear
            $total_articulos = count($articulos_novedades_seleccionados) + count($articulos_tendencias_seleccionados) + count($articulos_aleatorios_seleccionados);
            $total_paquetes = floor($total_articulos / $porPagina);
            
            for ($paquete = 0; $paquete < $total_paquetes; $paquete++) {
                $paquete_actual = [];
                $ids_en_paquete = []; // Para evitar duplicados dentro del paquete
                
                // Función auxiliar para agregar artículo sin duplicados
                $agregar_articulo = function($articulo) use (&$paquete_actual, &$ids_en_paquete) {
                    if (!in_array($articulo['ID'], $ids_en_paquete)) {
                        $paquete_actual[] = $articulo;
                        $ids_en_paquete[] = $articulo['ID'];
                        return true;
                    }
                    return false;
                };
                
                // Patrón 2-1-2-1 para cada paquete de 10
                // Posiciones 0,1: 2 novedades
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                
                // Posición 2: 1 tendencia
                if ($tendencias_index < count($articulos_tendencias_seleccionados)) {
                    $agregar_articulo($articulos_tendencias_seleccionados[$tendencias_index++]);
                }
                
                // Posiciones 3,4: 2 novedades
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                
                // Posición 5: 1 tendencia
                if ($tendencias_index < count($articulos_tendencias_seleccionados)) {
                    $agregar_articulo($articulos_tendencias_seleccionados[$tendencias_index++]);
                }
                
                // Posiciones 6,7: 2 novedades
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                if ($novedades_index < count($articulos_novedades_seleccionados)) {
                    $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                }
                
                // Posición 8: 1 aleatorio
                if ($aleatorios_index < count($articulos_aleatorios_seleccionados)) {
                    $agregar_articulo($articulos_aleatorios_seleccionados[$aleatorios_index++]);
                }
                
                // Posición 9: 1 tendencia
                if ($tendencias_index < count($articulos_tendencias_seleccionados)) {
                    $agregar_articulo($articulos_tendencias_seleccionados[$tendencias_index++]);
                }
                
                // Si no tenemos suficientes artículos para completar el patrón, llenar con lo que tengamos
                while (count($paquete_actual) < $porPagina) {
                    $articulo_agregado = false;
                    
                    if ($novedades_index < count($articulos_novedades_seleccionados)) {
                        $articulo_agregado = $agregar_articulo($articulos_novedades_seleccionados[$novedades_index++]);
                    }
                    
                    if (!$articulo_agregado && $tendencias_index < count($articulos_tendencias_seleccionados)) {
                        $articulo_agregado = $agregar_articulo($articulos_tendencias_seleccionados[$tendencias_index++]);
                    }
                    
                    if (!$articulo_agregado && $aleatorios_index < count($articulos_aleatorios_seleccionados)) {
                        $articulo_agregado = $agregar_articulo($articulos_aleatorios_seleccionados[$aleatorios_index++]);
                    }
                    
                    if (!$articulo_agregado) {
                        break; // No hay más artículos disponibles o todos son duplicados
                    }
                }
                
                $paquetes[] = $paquete_actual;
            }
            
            // Obtener el paquete correspondiente a la página solicitada
            $indice_paquete = $pagina - 1;
            if (isset($paquetes[$indice_paquete])) {
                $response["data"] = $paquetes[$indice_paquete];
            } else {
                $response["data"] = [];
            }
            
            } // Cerrar el else del algoritmo complejo

        } else {
            // Si no hay usuario, aplicar ordenamiento aleatorio simple
            shuffle($response["data"]);
            $response["data"] = array_slice($response["data"], $offset, $porPagina);
        }
    } elseif ($ordenamiento == 1 && !empty($response["data"])) {
        // Si es "Para ti" pero no hay usuario_id, aplicar ordenamiento aleatorio
        // Si hay usuario_id pero no se procesó arriba, aplicar filtro suave (no eliminar todos los vistos)
        if ($usuario_id) {
            $vistas_usuario = $database->select("TBL_CUSTOM_BLOGUI_VISTA", [
                "ID_ARTICULO"
            ], [
                "ID_USUARIO" => $usuario_id,
                "ARCHIVADO" => 0
            ]);
            
            $articulos_vistos_ids = array_column($vistas_usuario, 'ID_ARTICULO');
            
            // Separar vistos y no vistos
            $articulos_no_vistos = [];
            $articulos_vistos_array = [];
            
            foreach ($response["data"] as $articulo) {
                if (!in_array($articulo["ID"], $articulos_vistos_ids)) {
                    $articulos_no_vistos[] = $articulo;
                } else {
                    $articulo["YA_VISTO"] = true;
                    $articulos_vistos_array[] = $articulo;
                }
            }
            
            // Priorizar no vistos, pero incluir vistos si no hay suficientes
            if (count($articulos_no_vistos) >= 10) {
                $response["data"] = $articulos_no_vistos;
            } else {
                // Combinar: primero no vistos, luego vistos
                shuffle($articulos_vistos_array);
                $articulos_vistos_respaldo = array_slice($articulos_vistos_array, 0, 50 - count($articulos_no_vistos));
                $response["data"] = array_merge($articulos_no_vistos, $articulos_vistos_respaldo);
            }
            
            $response["data"] = array_values($response["data"]);
        }
        
        shuffle($response["data"]);
        $response["data"] = array_slice($response["data"], $offset, $porPagina);
    }
    // Si ordenamiento == 0, mantener orden por fecha (más reciente primero)
    
    // Obtener el total de artículos para la paginación
    $totalArticulos = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO", [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0
    ]);
    

    
    // Calcular hay_mas basado en el algoritmo personalizado para "Para ti"
    $hay_mas = false;
    if ($ordenamiento == 1) {
        // Para "Para ti", usar lógica simplificada
        if (isset($articulos_novedades) && isset($articulos_tendencias) && isset($articulos_aleatorios)) {
            // Algoritmo complejo: calcular paquetes disponibles
            $total_articulos_disponibles = count($articulos_novedades) + count($articulos_tendencias) + count($articulos_aleatorios);
            $total_paquetes = floor($total_articulos_disponibles / $porPagina);
            $hay_mas = $pagina < $total_paquetes;
        } else {
            // Algoritmo simple: usar cálculo normal basado en total de artículos
            $hay_mas = ($pagina * $porPagina) < $totalArticulos;
        }
        
        // Si no hay artículos en la respuesta pero hay_mas es true, corregir
        if (count($response["data"]) == 0 && $hay_mas) {
            $hay_mas = false;
        }
    } else {
        // Para otras categorías, usar el cálculo normal
        $hay_mas = ($pagina * $porPagina) < $totalArticulos;
    }
    
    // Agregar información de paginación a la respuesta
    $response["paginacion"] = [
        "pagina_actual" => $pagina,
        "por_pagina" => $porPagina,
        "total_articulos" => $totalArticulos,
        "total_paginas" => ceil($totalArticulos / $porPagina),
        "hay_mas" => $hay_mas
    ];
    

    
    // Obtener progreso de lectura si hay usuario_id
    $progreso_lectura_map = [];
    if ($usuario_id) {
        $articulos_ids = array_column($response["data"], 'ID');
        $progreso_lectura_query = $database->select(
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
            ["ID_ARTICULO", "PROGRESO_LECTURA"],
            [
                "ID_USUARIO" => $usuario_id,
                "ID_ARTICULO" => $articulos_ids
            ]
        );
        
        foreach ($progreso_lectura_query as $progreso) {
            $progreso_lectura_map[$progreso["ID_ARTICULO"]] = (float)$progreso["PROGRESO_LECTURA"];
        }
    }
    
    // Obtener información de seguimiento
    $siguiendo_map = [];
    if ($usuario_id) {
        if (!isset($response["data"]) || !is_array($response["data"])) {
            $response["data"] = [];
        }
        
        $autores_ids = !empty($response["data"]) ? array_unique(array_column($response["data"], 'AUTHOR')) : [];
        $siguiendo_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            ["ID_USUARIO"],
            [
                "ID_FOLLOWER" => $usuario_id,
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0
            ]
        );
        
        foreach ($siguiendo_query as $siguiendo) {
            $siguiendo_map[$siguiendo["ID_USUARIO"]] = true;
        }
    }
    
    // Eliminar duplicados y filtrar artículos inválidos antes de agregar campos adicionales
    if (!isset($response["data"]) || !is_array($response["data"])) {
        $response["data"] = [];
    }
    
    $ids_unicos = [];
    $response["data"] = array_filter($response["data"], function($articulo) use (&$ids_unicos) {
        // Validar que el artículo tenga todos los campos críticos
        if (!isset($articulo['ID']) || empty($articulo['ID']) || !is_numeric($articulo['ID'])) {
            return false;
        }
        
        if (!isset($articulo['AUTHOR']) || empty($articulo['AUTHOR']) || !is_numeric($articulo['AUTHOR'])) {
            return false;
        }
        
        if (!isset($articulo['TITULO']) || trim($articulo['TITULO']) === '') {
            return false;
        }
        
        if (!isset($articulo['NOMBRE_USUARIO']) || trim($articulo['NOMBRE_USUARIO']) === '') {
            return false;
        }
        
        if (!isset($articulo['FECHA_PUBLICACION']) || empty($articulo['FECHA_PUBLICACION'])) {
            return false;
        }
        
        // Evitar duplicados
        if (in_array($articulo['ID'], $ids_unicos)) {
            return false;
        }
        
        $ids_unicos[] = $articulo['ID'];
        return true;
    });
    
    // Reindexar el array después de eliminar duplicados y artículos inválidos
    $response["data"] = array_values($response["data"]);
    
    // Agregar campos adicionales a cada artículo
    foreach ($response["data"] as $key => &$articulo) {
        $articulo["PROGRESO_LECTURA"] = $progreso_lectura_map[$articulo["ID"]] ?? 0.0;
        $articulo["SIGUIENDO"] = isset($siguiendo_map[$articulo["AUTHOR"]]) ? true : false;
        
        // Asegurar que el campo SCORE se mantenga si existe
        if (!isset($articulo["SCORE"])) {
            $articulo["SCORE"] = 0.0; // Valor por defecto si no se calculó
        }
        
        // Debug: verificar que el SCORE esté presente
        if ($ordenamiento == 1) {
            error_log("DEBUG - Artículo ID: " . $articulo["ID"] . ", SCORE: " . $articulo["SCORE"]);
        }
    }
    // Reemplazar datos de usuarios inactivos y validar campos críticos
    foreach ($response["data"] as $key => &$articulo) {
        if (isset($articulo["ACTIVO"]) && $articulo["ACTIVO"] == 0) {
            $articulo["NOMBRE_USUARIO"] = "Cuenta Eliminada";
            $articulo["USUARIO"] = "UsuarioDeBlogui";
        }
        
        // Validación final: asegurar que todos los campos críticos tengan valores válidos
        if (!isset($articulo["ID"]) || empty($articulo["ID"]) || !is_numeric($articulo["ID"])) {
            unset($response["data"][$key]);
            continue;
        }
        
        if (!isset($articulo["AUTHOR"]) || empty($articulo["AUTHOR"]) || !is_numeric($articulo["AUTHOR"])) {
            unset($response["data"][$key]);
            continue;
        }
        
        if (!isset($articulo["TITULO"]) || trim($articulo["TITULO"]) === '') {
            unset($response["data"][$key]);
            continue;
        }
        
        if (!isset($articulo["NOMBRE_USUARIO"]) || trim($articulo["NOMBRE_USUARIO"]) === '') {
            unset($response["data"][$key]);
            continue;
        }
        
        if (!isset($articulo["FECHA_PUBLICACION"]) || empty($articulo["FECHA_PUBLICACION"])) {
            unset($response["data"][$key]);
            continue;
        }
        
        // Asegurar valores por defecto para campos opcionales
        if (!isset($articulo["NOMBRE_CATEGORIA"]) || empty($articulo["NOMBRE_CATEGORIA"])) {
            $articulo["NOMBRE_CATEGORIA"] = null;
        }
        
        if (!isset($articulo["VALOR_HEX"]) || empty($articulo["VALOR_HEX"])) {
            $articulo["VALOR_HEX"] = "#ffffff";
        }
        
        if (!isset($articulo["TIEMPO_LECTURA"]) || !is_numeric($articulo["TIEMPO_LECTURA"])) {
            $articulo["TIEMPO_LECTURA"] = 0;
        }
        
        if (!isset($articulo["LIKES"]) || !is_numeric($articulo["LIKES"])) {
            $articulo["LIKES"] = 0;
        }
        
        if (!isset($articulo["VISTAS"]) || !is_numeric($articulo["VISTAS"])) {
            $articulo["VISTAS"] = 0;
        }
        
        if (!isset($articulo["COMENTARIOS"]) || !is_numeric($articulo["COMENTARIOS"])) {
            $articulo["COMENTARIOS"] = 0;
        }
    }
    
    // Reindexar después de eliminar artículos inválidos
    $response["data"] = array_values($response["data"]);
    print_r(json_encode($response));
    die();
}, $entidad . 'get_all_articulos');

/*
 * endpoint: GET /blogui/articulo/siguiente
 * Obtiene el siguiente artículo sugerido según el contexto de navegación
 * params: articulo_actual, contexto, autor_id, categoria_id, tag
 * output: objeto JSON con el siguiente artículo recomendado
*/
$router->map('GET', "$entidad/articulo/siguiente", function(){
    global $database, $INSTANCIA;
    
    $articulo_actual = isset($_REQUEST["articulo_actual"]) ? intval($_REQUEST["articulo_actual"]) : null;
    $contexto = isset($_REQUEST["contexto"]) ? $_REQUEST["contexto"] : 'inicio';
    $autor_id = isset($_REQUEST["autor_id"]) ? intval($_REQUEST["autor_id"]) : null;
    $categoria_id = isset($_REQUEST["categoria_id"]) ? intval($_REQUEST["categoria_id"]) : null;
    $tag = isset($_REQUEST["tag"]) ? trim($_REQUEST["tag"]) : null;
    $articulos_vistos = isset($_REQUEST["articulos_vistos"]) ? $_REQUEST["articulos_vistos"] : '';
    $usuario_id = isset($_REQUEST["usuario_id"]) ? intval($_REQUEST["usuario_id"]) : null;
    
    $articulos_vistos_array = [];
    if(!empty($articulos_vistos))
    {
        $articulos_vistos_array = array_map('intval', explode(',', $articulos_vistos));
        $articulos_vistos_array = array_filter($articulos_vistos_array);
    }
    
    $ids_articulos_leidos = [];
    if($usuario_id && $usuario_id > 0)
    {
        $articulos_leidos_raw = $database->select(
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
            ["ID_ARTICULO"],
            [
                "AND" => [
                    "ID_USUARIO" => $usuario_id,
                    "LEIDO" => 1
                ]
            ]
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error al obtener artículos leídos: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(!empty($articulos_leidos_raw) && is_array($articulos_leidos_raw))
        {
            $ids_articulos_leidos = array_filter(array_column($articulos_leidos_raw, 'ID_ARTICULO'), function($id) {
                return !empty($id) && $id > 0;
            });
            $ids_articulos_leidos = array_values($ids_articulos_leidos);
        }
    }
    
    $where_conditions = [
        "AND" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
        ]
    ];
    
    $ids_excluir_condicion = [];
    if($articulo_actual && $articulo_actual > 0)
    {
        $ids_excluir_condicion[] = $articulo_actual;
    }
    
    $usar_algoritmo_fallback_directo = ($contexto === 'inicio' || $contexto === null || $contexto === '');
    $tiene_contexto_valido = ($contexto === 'autor' && $autor_id) || ($contexto === 'categoria' && $categoria_id) || ($contexto === 'tag' && $tag);
    
    if($tiene_contexto_valido && !empty($articulos_vistos_array))
    {
        $ids_excluir_condicion = array_merge($ids_excluir_condicion, $articulos_vistos_array);
    }
    
    if(!empty($ids_excluir_condicion))
    {
        $where_conditions["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = array_unique($ids_excluir_condicion);
    }
    
    if($contexto === 'autor' && $autor_id)
    {
        $where_conditions["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR"] = $autor_id;
    } 
    elseif($contexto === 'categoria' && $categoria_id)
    {
        $where_conditions["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA"] = $categoria_id;
    }
    elseif($contexto === 'tag' && $tag)
    {
        $tag_limpio = trim($tag);
        $tag_limpio = ltrim($tag_limpio, '#');
        $where_conditions["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS[~]"] = $tag_limpio;
    }
    
    $hizo_fallback = false;
    $articulos_aleatorios = [];
    $articulos_challenge = [];
    $articulos_destacados = [];
    $articulos_antiguos = [];
    $secuencia_patron = [];
    $fecha_maxima_aleatorios = null;
    
    if(!$usar_algoritmo_fallback_directo && $tiene_contexto_valido)
    {
        $articulos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
            ],
            $where_conditions
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error en consulta: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(empty($articulos))
        {
            $hizo_fallback = true;
        }
    }
    else
    {
        $articulos = [];
        if($usar_algoritmo_fallback_directo)
        {
            $hizo_fallback = false;
        }
        else
        {
            $hizo_fallback = true;
        }
        }
        
    if(empty($articulos) && ($usar_algoritmo_fallback_directo || $hizo_fallback))
    {
        $fecha_maxima_aleatorios = date('Y-m-d H:i:s', strtotime('-15 days'));
        
        $ids_articulos_challenge_para_excluir = [];
        $challenges_activos = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            ["ID", "FECHA_INICIO"],
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ESTADO" => "activo"
                ],
                "ORDER" => ["FECHA_INICIO" => "DESC"]
            ]
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error al obtener challenges activos: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(!empty($challenges_activos) && is_array($challenges_activos))
        {
            $ids_challenges_activos = array_column($challenges_activos, 'ID');
            
            if(!empty($ids_challenges_activos))
            {
                $ids_articulos_challenge_raw = $database->select(
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                    ["ID_BLOGUI"],
                    [
                        "AND" => [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_CHALLENGE" => $ids_challenges_activos,
                            "ARCHIVADO" => 0
                        ]
                    ]
                );
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $response = [
                        "response" => "error",
                        "message" => "Error al obtener IDs de artículos de challenge: " . $error_info[2],
                        "query" => $database->last()
                    ];
                    echo json_encode($response, JSON_UNESCAPED_UNICODE);
                    die();
                }
                
                if(!empty($ids_articulos_challenge_raw) && is_array($ids_articulos_challenge_raw))
                {
                    $ids_articulos_challenge_para_excluir = array_filter(array_column($ids_articulos_challenge_raw, 'ID_BLOGUI'), function($id) {
                        return !empty($id) && $id > 0;
                    });
                    $ids_articulos_challenge_para_excluir = array_values($ids_articulos_challenge_para_excluir);
                }
            }
        }
        
        $where_aleatorios = [
            "AND" => [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[>=]" => $fecha_maxima_aleatorios,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
            ]
        ];
        
        $ids_excluir_aleatorios = [];
        if($articulo_actual && $articulo_actual > 0)
        {
            $ids_excluir_aleatorios[] = $articulo_actual;
        }
        if(!empty($ids_articulos_challenge_para_excluir))
        {
            $ids_excluir_aleatorios = array_merge($ids_excluir_aleatorios, $ids_articulos_challenge_para_excluir);
        }
        if(!empty($ids_articulos_leidos))
        {
            $ids_excluir_aleatorios = array_merge($ids_excluir_aleatorios, $ids_articulos_leidos);
        }
        if(!empty($ids_excluir_aleatorios))
        {
            $where_aleatorios["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = array_unique($ids_excluir_aleatorios);
        }
        $where_aleatorios["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO[!]"] = 1;
        
        $articulos_aleatorios = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
            ],
            $where_aleatorios
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error al obtener artículos aleatorios: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(!is_array($articulos_aleatorios))
        {
            $articulos_aleatorios = [];
        }
        
        shuffle($articulos_aleatorios);
        
        $articulos_challenge = [];
        if(!empty($ids_articulos_challenge_para_excluir))
        {
            $where_challenge = [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID" => $ids_articulos_challenge_para_excluir,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                    "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                    "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
                ]
            ];
            
            $ids_excluir_challenge = [];
            if($articulo_actual && $articulo_actual > 0)
            {
                $ids_excluir_challenge[] = $articulo_actual;
            }
            if(!empty($ids_articulos_leidos))
            {
                $ids_excluir_challenge = array_merge($ids_excluir_challenge, $ids_articulos_leidos);
            }
            if(!empty($ids_excluir_challenge))
            {
                $where_challenge["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = array_unique($ids_excluir_challenge);
            }
            
            $articulos_challenge = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                [
                    "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
                ],
                $where_challenge
            );
            
            $error_info = $database->error();
            if($error_info[2])
            {
                $response = [
                    "response" => "error",
                    "message" => "Error al obtener artículos de challenge: " . $error_info[2],
                    "query" => $database->last()
                ];
                echo json_encode($response, JSON_UNESCAPED_UNICODE);
                die();
            }
            
            if(!is_array($articulos_challenge))
            {
                $articulos_challenge = [];
            }
            
            shuffle($articulos_challenge);
        }
        
        $articulos_destacados = [];
        $ids_excluir_destacados = [];
        if($articulo_actual && $articulo_actual > 0)
        {
            $ids_excluir_destacados[] = $articulo_actual;
        }
        if(!empty($ids_articulos_challenge_para_excluir))
        {
            $ids_excluir_destacados = array_merge($ids_excluir_destacados, $ids_articulos_challenge_para_excluir);
        }
        if(!empty($articulos_aleatorios))
        {
            $ids_aleatorios = array_column($articulos_aleatorios, 'ID');
            $ids_excluir_destacados = array_merge($ids_excluir_destacados, $ids_aleatorios);
        }
        if(!empty($ids_articulos_leidos))
        {
            $ids_excluir_destacados = array_merge($ids_excluir_destacados, $ids_articulos_leidos);
        }
        if(!empty($ids_excluir_destacados))
        {
            $ids_excluir_destacados = array_unique($ids_excluir_destacados);
        }
        
        $where_destacados = [
            "AND" => [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO" => 1,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
            ]
        ];
        
        if(!empty($ids_excluir_destacados))
        {
            $where_destacados["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = $ids_excluir_destacados;
        }
        
        $articulos_destacados = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
            ],
            $where_destacados
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error al obtener artículos destacados: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(!is_array($articulos_destacados))
        {
            $articulos_destacados = [];
        }
        
        shuffle($articulos_destacados);
        
        $articulos_antiguos = [];
        $ids_excluir_antiguos = [];
        if($articulo_actual && $articulo_actual > 0)
        {
            $ids_excluir_antiguos[] = $articulo_actual;
        }
        if(!empty($ids_articulos_challenge_para_excluir))
        {
            $ids_excluir_antiguos = array_merge($ids_excluir_antiguos, $ids_articulos_challenge_para_excluir);
        }
        if(!empty($articulos_aleatorios))
        {
            $ids_aleatorios = array_column($articulos_aleatorios, 'ID');
            $ids_excluir_antiguos = array_merge($ids_excluir_antiguos, $ids_aleatorios);
        }
        if(!empty($articulos_destacados))
        {
            $ids_destacados = array_column($articulos_destacados, 'ID');
            $ids_excluir_antiguos = array_merge($ids_excluir_antiguos, $ids_destacados);
        }
        if(!empty($ids_articulos_leidos))
        {
            $ids_excluir_antiguos = array_merge($ids_excluir_antiguos, $ids_articulos_leidos);
        }
        if(!empty($ids_excluir_antiguos))
        {
            $ids_excluir_antiguos = array_unique($ids_excluir_antiguos);
        }
        
        $where_antiguos = [
            "AND" => [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[<]" => $fecha_maxima_aleatorios,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO[!]" => 1
            ]
        ];
        
        if(!empty($ids_excluir_antiguos))
        {
            $where_antiguos["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = $ids_excluir_antiguos;
        }
        
        $articulos_antiguos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
            ],
            $where_antiguos
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $response = [
                "response" => "error",
                "message" => "Error al obtener artículos antiguos: " . $error_info[2],
                "query" => $database->last()
            ];
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            die();
        }
        
        if(!is_array($articulos_antiguos))
        {
            $articulos_antiguos = [];
        }
        
        shuffle($articulos_antiguos);
        
        if(empty($articulos_aleatorios) && empty($articulos_challenge) && empty($articulos_destacados) && empty($articulos_antiguos))
        {
            $articulos = [];
        }
        else
        {
            $indice_aleatorios = 0;
            $indice_challenge = 0;
            $indice_destacados = 0;
            $indice_antiguos = 0;
            $contador_aleatorios = 0;
            $max_aleatorios_por_ciclo = 3;
            
            $secuencia_patron = [];
            
            while(true)
            {
                $aleatorios_restantes = count($articulos_aleatorios) - $indice_aleatorios;
                $challenges_restantes = count($articulos_challenge) - $indice_challenge;
                $destacados_restantes = count($articulos_destacados) - $indice_destacados;
                $antiguos_restantes = count($articulos_antiguos) - $indice_antiguos;
                
                $tiene_aleatorios = ($aleatorios_restantes > 0 || $antiguos_restantes > 0);
                $tiene_especiales = ($challenges_restantes > 0 || $destacados_restantes > 0);
                
                if(!$tiene_aleatorios && !$tiene_especiales)
                {
                    break;
                }
                
                if(!$tiene_aleatorios && $tiene_especiales)
                {
                    while($indice_challenge < count($articulos_challenge))
                    {
                        $secuencia_patron[] = $articulos_challenge[$indice_challenge];
                        $indice_challenge++;
                    }
                    while($indice_destacados < count($articulos_destacados))
                    {
                        $secuencia_patron[] = $articulos_destacados[$indice_destacados];
                        $indice_destacados++;
                    }
                    break;
                }
                
                if($tiene_aleatorios && !$tiene_especiales)
                {
                    while($indice_aleatorios < count($articulos_aleatorios))
                    {
                        $secuencia_patron[] = $articulos_aleatorios[$indice_aleatorios];
                        $indice_aleatorios++;
                    }
                    while($indice_antiguos < count($articulos_antiguos))
                    {
                        $secuencia_patron[] = $articulos_antiguos[$indice_antiguos];
                        $indice_antiguos++;
                    }
                    break;
                }
                
                while($contador_aleatorios < $max_aleatorios_por_ciclo && $tiene_aleatorios)
                {
                    if($aleatorios_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_aleatorios[$indice_aleatorios];
                        $indice_aleatorios++;
                        $contador_aleatorios++;
                    }
                    elseif($antiguos_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_antiguos[$indice_antiguos];
                        $indice_antiguos++;
                        $contador_aleatorios++;
                    }
                    else
                    {
                        break;
                    }
                }
                
                if($contador_aleatorios >= $max_aleatorios_por_ciclo && $tiene_especiales)
                {
                    if($challenges_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_challenge[$indice_challenge];
                        $indice_challenge++;
                    }
                    elseif($destacados_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_destacados[$indice_destacados];
                        $indice_destacados++;
                    }
                    $contador_aleatorios = 0;
                    continue;
                }
                
                if($contador_aleatorios > 0 && $contador_aleatorios < $max_aleatorios_por_ciclo && !$tiene_aleatorios && $tiene_especiales)
                {
                    if($challenges_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_challenge[$indice_challenge];
                        $indice_challenge++;
                    }
                    elseif($destacados_restantes > 0)
                    {
                        $secuencia_patron[] = $articulos_destacados[$indice_destacados];
                        $indice_destacados++;
                    }
                    $contador_aleatorios = 0;
                    continue;
                }
                
                if(!$tiene_aleatorios && !$tiene_especiales)
                {
                    break;
                }
                
                break;
            }
            
            if(!empty($secuencia_patron))
            {
                $articulo_seleccionado = $secuencia_patron[0];
                
                if($articulo_seleccionado['ID'] == $articulo_actual && count($secuencia_patron) > 1)
                {
                    $articulo_seleccionado = $secuencia_patron[1];
                }
                
                if($articulo_seleccionado['ID'] != $articulo_actual)
                {
                    $articulos = [$articulo_seleccionado];
                }
                else
                {
                    $articulos = [];
                }
            }
            else
            {
                $articulos = [];
            }
        }
    }
    
    if(!empty($articulos))
    {
        if(count($articulos) == 1)
        {
            $articulo_seleccionado = $articulos[0];
        }
        else
        {
            $articulo_seleccionado = $articulos[array_rand($articulos)];
        }
        
        if(isset($secuencia_patron) && !empty($secuencia_patron))
        {
            $articulos_aleatorios_ids = array_column($articulos_aleatorios, 'ID');
            $articulos_challenge_ids = array_column($articulos_challenge, 'ID');
            
            $aleatorios_vistos_count = 0;
            $challenges_vistos_count = 0;
            
            if(!empty($articulos_vistos_array))
            {
                foreach($articulos_vistos_array as $id_visto)
                {
                    if(in_array($id_visto, $articulos_aleatorios_ids))
                    {
                        $aleatorios_vistos_count++;
                    }
                    elseif(in_array($id_visto, $articulos_challenge_ids))
                    {
                        $challenges_vistos_count++;
                    }
                }
            }
        }
        
        $response = [
            "response" => "success",
            "message" => "Siguiente artículo obtenido correctamente",
            "data" => $articulo_seleccionado,
            "contexto_usado" => $contexto,
            "fallback" => $hizo_fallback,
            "articulos_disponibles" => count($articulos)
        ];
        
        if(isset($secuencia_patron) && !empty($secuencia_patron))
        {
            if(($hizo_fallback || $usar_algoritmo_fallback_directo) && !$tiene_contexto_valido)
            {
                $response["secuencia_completa"] = $secuencia_patron;
            }
        }
    }
    else
    {
        $response = [
            "response" => "error",
            "message" => "No se encontraron artículos disponibles"
        ];
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad."_articulo_siguiente");

/*
 * endpoint: GET /blogui/articulo/siguiente/leidos
 * Obtiene artículos ya leídos (LEIDO = 1) de forma aleatoria
 * params: articulo_actual, usuario_id
 * output: objeto JSON con artículos leídos (máximo 50)
*/
$router->map('GET', "$entidad/articulo/siguiente/leidos", function(){
    global $database, $INSTANCIA;
    
    $articulo_actual = isset($_REQUEST["articulo_actual"]) ? intval($_REQUEST["articulo_actual"]) : null;
    $usuario_id = isset($_REQUEST["usuario_id"]) ? intval($_REQUEST["usuario_id"]) : null;
    
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $usuario_id, $articulo_actual, &$articulos_leidos_resultado)
    {
        if(!$usuario_id || $usuario_id <= 0)
        {
            $codigo_error = "ERR-000000000 | Usuario no válido";
            $mensaje_error = "Se requiere un usuario_id válido para obtener artículos leídos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        
        $ids_articulos_leidos = [];
        $articulos_leidos_raw = $database->select(
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
            ["ID_ARTICULO"],
            [
                "AND" => [
                    "ID_USUARIO" => $usuario_id,
                    "LEIDO" => 1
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
        
        if(!empty($articulos_leidos_raw) && is_array($articulos_leidos_raw))
        {
            $ids_articulos_leidos = array_filter(array_column($articulos_leidos_raw, 'ID_ARTICULO'), function($id) {
                return !empty($id) && $id > 0;
            });
            $ids_articulos_leidos = array_values($ids_articulos_leidos);
        }
        
        if(empty($ids_articulos_leidos))
        {
            $articulos_leidos_resultado = [];
            return true;
        }
        
        $where_conditions = [
            "AND" => [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID" => $ids_articulos_leidos,
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
                "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
            ]
        ];
        
        if($articulo_actual && $articulo_actual > 0)
        {
            $where_conditions["AND"]["TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]"] = $articulo_actual;
        }
        
        $articulos_leidos_resultado = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTOR_USUARIO)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(AUTOR_FOTO)"
            ],
            $where_conditions
        );
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        if(!is_array($articulos_leidos_resultado))
        {
            $articulos_leidos_resultado = [];
        }
        
        shuffle($articulos_leidos_resultado);
        
        $articulos_leidos_resultado = array_slice($articulos_leidos_resultado, 0, 50);
        
        return true;
    }, true);
    
    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "message" => "Artículos leídos obtenidos correctamente",
            "data" => $articulos_leidos_resultado,
            "total" => count($articulos_leidos_resultado)
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $usuario_id)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/articulo/siguiente/leidos/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => $usuario_id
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
                "title" =>  "No se pudieron obtener los artículos leídos",
                "message" => "No se pudieron obtener los artículos leídos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudieron obtener los artículos leídos",
                "message" => "No se pudieron obtener los artículos leídos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad."_articulo_siguiente_leidos");

// Endpoint para verificar likes 
$router->map('POST', "$entidad/likes/batch", function() {
    global $database;
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['usuario_id']) || !isset($input['articulos_ids'])) {
        echo json_encode(["response" => "error", "message" => "Parámetros faltantes"]);
        die();
    }
    
    $usuario_id = (int)$input['usuario_id'];
    $articulos_ids = $input['articulos_ids'];
    
    if (empty($articulos_ids)) {
        echo json_encode(["response" => "success", "data" => []]);
        die();
    }
    
    $likes = $database->select(
        "TBL_CUSTOM_BLOGUI_LIKE",
        ["ID_ARTICULO"],
        [
            "ID_USUARIO" => $usuario_id,
            "ID_ARTICULO" => $articulos_ids,
            "ARCHIVADO" => 0
        ]
    );
    
    $likes_map = array_column($likes, 'ID_ARTICULO');
    $result = [];
    
    foreach ($articulos_ids as $articulo_id) {
        $result[] = [
            "articulo_id" => $articulo_id,
            "isLike" => in_array($articulo_id, $likes_map)
        ];
    }
    
    echo json_encode(["response" => "success", "data" => $result]);
    die();
}, $entidad . 'likes_batch');
// Endpoint para verificar guardados 
$router->map('POST', "$entidad/guardados/batch",function(){
    global $database;
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['usuario_id']) || !isset($input['articulos_ids'])) {
        echo json_encode(["response" => "error", "message" => "Parámetros faltantes"]);
        die();
    }
    
    $usuario_id = (int)$input['usuario_id'];
    $articulos_ids = $input['articulos_ids'];
    
    if (empty($articulos_ids)) {
        echo json_encode(["response" => "success", "data" => []]);
        die();
    }
    
    $guardados = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO",
        ["ID_ARTICULO"],
        [
            "AUTOR" => $usuario_id,
            "ID_ARTICULO" => $articulos_ids,
            "ARCHIVADO" => 0
        ]
    );
    
    $guardados_map = array_column($guardados, 'ID_ARTICULO');
    $result = [];
    
    foreach ($articulos_ids as $articulo_id) {
        $result[] = [
            "articulo_id" => $articulo_id,
            "isSave" => in_array($articulo_id, $guardados_map)
        ];
    }
    
    echo json_encode(["response" => "success", "data" => $result]);
    die();
}, $entidad . 'guardados_batch');

//============== get total followers ========================
$router->map('GET', "$entidad/usuario/followers/", function () {
    global   $database, $INSTANCIA;
    // Obtener el ID del usuario de la URL
    $id_usuario = $_REQUEST["ID_USUARIO"];
    // Obtener los registros
    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_FOLLOWER",
        ["ID"],
        [
            "ID_USUARIO" => $id_usuario,
            "ARCHIVADO" => 0
        ]
    );
    $count = count($data); // Contar el número de registros obtenidos
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "message" => "datos recuperados", "data" => $data, "count" => $count];
    }
    print_r(json_encode($response));
}, $entidad . 'get_total_followers');

// ===================== Seguir un usuario =======================
$router->map('POST', "$entidad/usuario/seguir", function () {
    global $INSTANCIA, $database, $blogui_follow, $response;
    $json           = file_get_contents("php://input");
    $blogui_follow  = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_follow, $response;

        // 1) Verificar existencia de follow
        $get_follow = new GetByDBOperation("TBL_CUSTOM_BLOGUI_FOLLOW");
        $get_follow->where = [
            "ID_USUARIO" => $blogui_follow->id_usuario,
            "ID_FOLLOW"  => $blogui_follow->id_follow
        ];
        $response = $get_follow->execute();

        // 2) Si existe pero está archivado, reactivamos
        if (isset($response["data"])) {
            if ($response["data"]["ARCHIVADO"] == 0) {
                $response = ["response" => "error", "message" => "Ya existe follow"];
                print_r(json_encode($response));
                die();
            }

            // 3) Manejo de notificación
            $get_notification = new GetByDBOperation("TBL_CUSTOM_BLOGUI_NOTIFICACIONES");
            $get_notification->where = [
                "ID_USUARIO" => $blogui_follow->id_follow,
                "FROM_USER"  => $blogui_follow->id_usuario,
                "TIPO"       => "follow"
            ];
            $notification_response = $get_notification->execute();

            // Siempre crear una nueva notificación de follow
            $database->insert(
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "ID_USUARIO"   => $blogui_follow->id_follow,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NUEVA"        => 1,
                    "VISTO"        => 0,
                    "FROM_USER"    => $blogui_follow->id_usuario,
                    "TIPO"         => "follow",
                    "ARCHIVADO"    => 0
                ]
            );

            // 4) Reactivar fila follow
            $database->update(
                "TBL_CUSTOM_BLOGUI_FOLLOW",
                ["ARCHIVADO" => 0],
                [
                    "ID_USUARIO" => $blogui_follow->id_usuario,
                    "ID_FOLLOW"  => $blogui_follow->id_follow
                ]
            );
            valida_error_medoo_and_die();

            // 5) Reactivar fila follower
            $database->update(
                "TBL_CUSTOM_BLOGUI_FOLLOWER",
                ["ARCHIVADO" => 0],
                [
                    "ID_USUARIO"   => $blogui_follow->id_follow,
                    "ID_FOLLOWER"  => $blogui_follow->id_usuario
                ]
            );
            valida_error_medoo_and_die();

            $response = [
                "response" => "success",
                "message"  => "Se reactivó follow y follower de manera correcta"
            ];

        } else {
            // 6) Nuevo follow: misma lógica de notificación
            $get_notification = new GetByDBOperation("TBL_CUSTOM_BLOGUI_NOTIFICACIONES");
            $get_notification->where = [
                "ID_USUARIO" => $blogui_follow->id_follow,
                "FROM_USER"  => $blogui_follow->id_usuario,
                "TIPO"       => "follow"
            ];
            $notification_response = $get_notification->execute();

            // Siempre crear una nueva notificación de follow
            $database->insert(
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "ID_USUARIO"   => $blogui_follow->id_follow,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NUEVA"        => 1,
                    "VISTO"        => 0,
                    "FROM_USER"    => $blogui_follow->id_usuario,
                    "TIPO"         => "follow",
                    "ARCHIVADO"    => 0
                ]
            );

            // 7) Insert follow y follower
            $data[] = $database->insert(
                "TBL_CUSTOM_BLOGUI_FOLLOW",
                [
                    "ID_USUARIO" => $blogui_follow->id_usuario,
                    "ID_FOLLOW"  => $blogui_follow->id_follow,
                    "ARCHIVADO"  => 0
                ]
            );
            valida_error_medoo_and_die();

            $data[] = $database->insert(
                "TBL_CUSTOM_BLOGUI_FOLLOWER",
                [
                    "ID_USUARIO"  => $blogui_follow->id_follow,
                    "ID_FOLLOWER" => $blogui_follow->id_usuario,
                    "ARCHIVADO"   => 0
                ]
            );
            valida_error_medoo_and_die();

            $response = [
                "response" => "success",
                "message"  => "Se creó follow y follower de manera correcta"
            ];
        }
    });

    print_r(json_encode($response));
    die();
}, $entidad . 'follow_usuario');

// ===================== Dejar de seguir un usuario =======================
$router->map('PUT', "$entidad/usuario/noseguir", function () {
    global $INSTANCIA, $database, $blogui_follow, $response;
    $json = file_get_contents("php://input");
    $blogui_follow = json_decode($json);
    $database->action(function () {

        global $INSTANCIA, $database, $blogui_follow, $response;

        $get_follow = new GetByDBOperation("TBL_CUSTOM_BLOGUI_FOLLOW");
        $get_follow->where = ["ID_USUARIO" => $blogui_follow->id_usuario, "ID_FOLLOW" => $blogui_follow->id_follow, "ARCHIVADO" => 0];
        $response = $get_follow->execute();

        // busca que el follow no este archivado para proceder a eliminar
        if (isset($response["data"])) {
            if ($response["data"]["ARCHIVADO"] = 1) {
                // usuario seguido
                $database->update(
                    "TBL_CUSTOM_BLOGUI_FOLLOW",
                    [
                        "ARCHIVADO" => 1
                    ],

                    ["ID_USUARIO" => $blogui_follow->id_usuario, "ID_FOLLOW" => $blogui_follow->id_follow, "ARCHIVADO" => 0]
                );
                if ($database->error()[1] > 0) {
                    $response = ["response" => "error", "message" => $database->error()[2]];
                    print_r(json_encode($response));
                    die();
                }
                // usuario que sigue
                $database->update(
                    "TBL_CUSTOM_BLOGUI_FOLLOWER",
                    [
                        "ARCHIVADO" => 1
                    ],

                    ["ID_USUARIO" => $blogui_follow->id_follow, "ID_FOLLOWER" => $blogui_follow->id_usuario, "ARCHIVADO" => 0]
                );
                if ($database->error()[1] > 0) {
                    $response = ["response" => "error", "message" => $database->error()[2]];
                    print_r(json_encode($response));
                    die();
                }

                // Archivar la notificación correspondiente
                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                    [
                        "ARCHIVADO" => 1
                    ],
                    [
                        "ID_USUARIO" => $blogui_follow->id_follow,
                        "FROM_USER" => $blogui_follow->id_usuario,
                        "TIPO" => "follow"
                    ]
                );
            }
        }
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'unfollow_usuario');

$router->map('GET', "$entidad/usuario/seguir/", function () {
    global $response, $database;

    // cuando se revisa follow
    if (isset($_REQUEST["id_follow"]) && isset($_REQUEST["id_usuario"])) {
        // Usar consulta SQL directa para verificar seguimiento
        $query_seguimiento = "
            SELECT COUNT(*) as total
            FROM TBL_CUSTOM_BLOGUI_FOLLOW f
            WHERE f.ID_USUARIO = :id_usuario 
                AND f.ID_FOLLOW = :id_follow 
                AND f.ARCHIVADO = 0
        ";
        
        $statement = $database->pdo->prepare($query_seguimiento);
        $statement->bindParam(':id_usuario', $_REQUEST["id_usuario"]);
        $statement->bindParam(':id_follow', $_REQUEST["id_follow"]);
        $statement->execute();
        $resultado = $statement->fetch(PDO::FETCH_ASSOC);
        
        $seguido = ($resultado["total"] > 0);
        
        if ($seguido) {
            $response = ["response" => "success", "message" => "ya se siguen", "seguido" => true];
        } else {
            $response = ["response" => "success", "message" => "No se siguen", "seguido" => false];
        }
    } else {
        // Obtener lista de seguidos
        $get_follow = new GetDBOperation("TBL_CUSTOM_BLOGUI_FOLLOW");
        $get_follow->join = [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_FOLLOW" => "ID"]
        ];
        $get_follow->columns = [
            "TBL_CUSTOM_BLOGUI_FOLLOW.ID_USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO"
        ];
        $get_follow->where = [
            "ID_USUARIO" => $_REQUEST["id_usuario"],
            "ARCHIVADO" => 0
        ];
        $response = $get_follow->execute();
    }

    print_r(json_encode($response));
    die();
}, $entidad . "usuario_seguido");

//GET articulos por categoria
$router->map('GET', "$entidad/articulo/categoria", function () {
    global $database;
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");

    if (isset($_REQUEST["id"]) && is_numeric($_REQUEST["id"]) && $_REQUEST["id"] != "") {
        $get_articulo_blogui->join = [
            "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"],
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
            "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"]
        ];
        
        $get_articulo_blogui->columns = [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
            "TITULO",
            "DESCRIPCION",
            "CONTENIDO",
            "AUTHOR",
            "STATUS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION",
            "USUARIO",
            "BIOGRAFIA",
            "VISTAS",
            "LIKES",
            "COMENTARIOS",
            "FECHA_PUBLICACION",
            "TIEMPO_LECTURA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(AUTHOR_ACTIVO)", // 👈 nuevo
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD",
            "TBL_CUSTOM_BLOGUI_ARTICULO.URL_TOKEN"
        ];
        
        $get_articulo_blogui->where = [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => $_REQUEST["id"],
            "STATUS" => 1,
            "LIMIT" => 40,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0
        ];

        $response = $get_articulo_blogui->execute();

        if ($response["response"] === "success" && !empty($response["data"])) {
            $autores_ids = array_unique(array_column($response["data"], 'AUTHOR'));
            
            $seguidores_query = $database->select(
                "TBL_CUSTOM_BLOGUI_FOLLOWER",
                [
                    "ID_USUARIO",
                    "total_seguidores" => $database->raw("COUNT(*)")
                ],
                [
                    "ID_USUARIO" => $autores_ids,
                    "ARCHIVADO" => 0,
                    "GROUP" => "ID_USUARIO"
                ]
            );
            
            $seguidores_map = [];
            foreach ($seguidores_query as $seguidor) {
                $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
            }
            
            foreach ($response["data"] as &$articulo) {
                $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;

                // 👇 reemplazo si el autor está inactivo
                if (isset($articulo["AUTHOR_ACTIVO"]) && $articulo["AUTHOR_ACTIVO"] == 0) {
                    $articulo["USUARIO"]        = "UsuarioDeBlogui";
                    $articulo["NOMBRE_USUARIO"] = "Cuenta Eliminada";
                    $articulo["BIOGRAFIA"]      = null;
                    $articulo["FOTO_PERFIL"]    = null;
                }
            }
            unset($articulo);
        }

    } else {
        $response = ["response" => "error", "message" => "id vacio"];
    }

    print_r(json_encode($response));
    die();
}, $entidad . 'get_articulos_categoria');

//GET categorias
$router->map('GET', "$entidad/categoria", function () {
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_CATEGORIA");

    $get_articulo_blogui->columns =  ["ID", "NOMBRE"];

    $response = $get_articulo_blogui->execute();

    print_r(json_encode($response));
    die();
}, $entidad . 'get_categoria');

$router->map('GET', "$entidad/articulos/seguidos/", function () {
    global $database, $response;

    if (!isset($_REQUEST["id"])) {
        $response = ["response" => "error", "message" => "Se necesita el valor de id de usuario"];
        print_r(json_encode($response));
        die();
    }

    $user_id = intval($_REQUEST["id"]);
    
    $seguidos_query = $database->select("TBL_CUSTOM_BLOGUI_FOLLOWER", "ID_USUARIO", [
        "ID_FOLLOWER" => $user_id,
        "ARCHIVADO" => 0
    ]);
    
    if (empty($seguidos_query)) {
        $response = ["response" => "success", "data" => [], "count" => 0];
        print_r(json_encode($response));
        die();
    }
    
    $where_conditions = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => $seguidos_query,
        "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
        "LIMIT" => 50,
        "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION" => "DESC"]
    ];

    if (isset($_REQUEST["fdate"]) && isset($_REQUEST["tdate"])) {
        $where_conditions["TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION[<>]"] = [$_REQUEST["fdate"], $_REQUEST["tdate"]];
    }

    $get_articulos = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    $get_articulos->columns = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
        "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(AUTHOR_ACTIVO)",
        "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_MODIFICACION", //fecha modificacion cambio
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION",//fecha edicion cambio
        "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
        "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
        "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
        "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO"
    ];
    
    $get_articulos->join = [
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"
        ],
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"
        ],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR" => "ID"
        ]
    ];
    
    $get_articulos->where = $where_conditions;
    $response = $get_articulos->execute();

    if ($response["response"] == "success" && !empty($response["data"])) {
        $autores_ids = array_unique(array_column($response["data"], 'AUTHOR'));
        
        // Usar la misma lógica que funciona en categorías
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        
        foreach ($response["data"] as &$articulo) {
            // Agregar el número de seguidores
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;

            // Si el autor está inactivo, sustituir datos
            if (isset($articulo["AUTHOR_ACTIVO"]) && $articulo["AUTHOR_ACTIVO"] == 0) {
                $articulo["USUARIO"]     = "UsuarioDeBlogui";
                $articulo["NOMBRE_USUARIO"] = "Cuenta Eliminada";
                $articulo["BIOGRAFIA"]   = null;
                $articulo["FOTO_PERFIL"] = null;
            }
        }
        unset($articulo);
    }

    $response["count"] = count($response["data"]);
    print_r(json_encode($response));
    die();
}, $entidad . "feed_articulos_seguidos");

// ================== OBTENER CATEGORÍAS DEL USUARIO =====================
$router->map('GET', "$entidad/categorias_usuario", function () {
    global $database;

    header('Content-Type: application/json; charset=utf-8');

    $id_usuario = (int)($_GET['id_usuario'] ?? 0);

    if ($id_usuario <= 0) {
        echo json_encode([
            "response" => "error",
            "message"  => "Falta parámetro id_usuario",
            "data"     => []
        ], JSON_UNESCAPED_UNICODE);
        die();
    }

    try {
        $get_categorias = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
        $get_categorias->join = [
            "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
        ];
        $get_categorias->columns = [
            "TBL_CUSTOM_BLOGUI_CATEGORIA.ID",
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE"
        ];
        $get_categorias->where = [
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR"    => $id_usuario,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS"    => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0
        ];

        // Ejecutar consulta (puede devolver duplicados)
        $categorias = $get_categorias->execute();
        $categorias = is_array($categorias) && isset($categorias["data"])
            ? $categorias["data"]   // si viene con response/message/data
            : $categorias;          // si viene array plano

        // Deduplicar por ID
        $categoriasUnicas = [];
        foreach ($categorias as $cat) {
            $categoriasUnicas[$cat["ID"]] = $cat; // sobreescribe duplicados
        }
        $categoriasUnicas = array_values($categoriasUnicas);

        //  Respuesta final en JSON
        echo json_encode([
            "response" => "success",
            "message"  => "Datos obtenidos",
            "data"     => $categoriasUnicas
        ], JSON_UNESCAPED_UNICODE);

    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message"  => $e->getMessage(),
            "data"     => []
        ], JSON_UNESCAPED_UNICODE);
    }
    die();
}, $entidad . "get_categorias_usuario");



// =========================== dar like 
$router->map('POST', "$entidad/articulo/like", function () {
    global $INSTANCIA, $database, $blogui_like, $response;
    $json = file_get_contents("php://input");
    $blogui_like = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_like, $response;

        $get_like = new GetByDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
        $get_like->where = ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null];
        $response = $get_like->execute();

        // Obtenemos el autor del artículo
        $author_id = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", "AUTHOR", ["ID" => $blogui_like->id_articulo]);

        // Verificamos si ya existe una notificación para el usuario que recibe el like
        $notificacion = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_like->id_usuario,
                                        "TIPO" => "like",
                                        "ID_ARTICLE" => $blogui_like->id_articulo,
                                        "ID_COMMENT" => null
                                    ]
        );

        // Si no existe la notificación, la creamos
        if(!$notificacion) 
        {
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                            [
                                "ID_USUARIO" => $author_id,
                                "FROM_USER" => $blogui_like->id_usuario,
                                "TIPO" => "like",
                                "NUEVA" => 1,
                                "ID_ARTICLE" => $blogui_like->id_articulo,
                                "ID_COMMENT" => null,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
            );
        }

        // si ya existe el like pero esta archivado
        if (isset($response["data"])) {

            if ($response["data"]["ARCHIVADO"] == 0) {
                $response = ["response" => "error", "message" => "Ya existe like"];
                print_r(json_encode($response));
                die();
            }

            // Si existe la notificación, la reactivamos
            $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "ARCHIVADO" => 0,
                    "NUEVA" => 1,
                    "VISTO" => 0
                ],
                [
                    "ID_USUARIO" => $author_id,
                    "FROM_USER" => $blogui_like->id_usuario,
                    "TIPO" => "like",
                    "ID_ARTICLE" => $blogui_like->id_articulo,
                    "ID_COMMENT" => null
                ]   
            );

            // usuario que sigue
            $database->update(
                "TBL_CUSTOM_BLOGUI_LIKE",
                [
                    "ARCHIVADO" => 0
                ],

                ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null]
            );
            $count = $database->count("TBL_CUSTOM_BLOGUI_LIKE", "*", ["ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null, "ARCHIVADO" => 0]);
            $database->update(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                ["LIKES" => $count],
                ["ID" => $blogui_like->id_articulo]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }
            $response = ["response" => "success", "message" => "Se creó like de manera correcta", "data" => ["like" => true, "count" => $count]];
        } else {

            $data[] = $database->insert("TBL_CUSTOM_BLOGUI_LIKE", [
                "ID_USUARIO" => $blogui_like->id_usuario,
                "ID_ARTICULO" => $blogui_like->id_articulo,
                "ID_COMMENT" => null
            ]);
            $count = $database->count("TBL_CUSTOM_BLOGUI_LIKE", "*", ["ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null, "ARCHIVADO" => 0]);
            $database->update(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                ["LIKES" => $count],
                ["ID" => $blogui_like->id_articulo]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }

            $response = ["response" => "success", "message" => "Se creó like de manera correcta", "data" => ["like" => true, "count" => $count]];
        }
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'like_articulo');

// =========================== quitar like 
$router->map('PUT', "$entidad/articulo/quitarlike", function () {
    global $INSTANCIA, $database, $blogui_like, $response;
    $json = file_get_contents("php://input");
    $blogui_like = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_like, $response;

        $get_like = new GetByDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
        $get_like->where = ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null];
        $response = $get_like->execute();

        // Obtenemos el autor del artículo
        $author_id = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", "AUTHOR", ["ID" => $blogui_like->id_articulo]);

        // Verificamos si ya existe una notificación para el usuario que recibe el like
        $notificacion = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_like->id_usuario,
                                        "TIPO" => "like",
                                        "ID_ARTICLE" => $blogui_like->id_articulo,
                                        "ID_COMMENT" => null
                                    ]
        );

        // si ya existe el like pero esta archivado
        if (isset($response["data"])) {

            if ($response["data"]["ARCHIVADO"] == 1) {
                $response = ["response" => "error", "message" => "No existe el like"];
                print_r(json_encode($response));
                die();
            }

            // Archivar la notificación correspondiente
            if ($notificacion)
            {
                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ARCHIVADO" => 1,
                                        "NUEVA" => 0,
                                        "VISTO" => 0
                                    ],
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_like->id_usuario,
                                        "TIPO" => "like",
                                        "ID_ARTICLE" => $blogui_like->id_articulo,
                                        "ID_COMMENT" => null
                                    ]   
                );
            }

            // usuario que sigue
            $database->update(
                "TBL_CUSTOM_BLOGUI_LIKE",
                [
                    "ARCHIVADO" => 1
                ],

                ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null]
            );
            $count = $database->count("TBL_CUSTOM_BLOGUI_LIKE", "*", ["ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => null, "ARCHIVADO" => 0]);
            $database->update(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                [
                    "LIKES" => $count
                ],
                [
                    "ID" => $blogui_like->id_articulo
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }

            $response = ["response" => "success", "message" => "Se quito like de manera correcta", "data" => ["like" => false, "count" => $count]];
        }
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'quitarlike_articulo');

// ============= verificar like
$router->map('GET', "$entidad/articulo/usuariolikes/", function () {
    global $response;
    $get_like = new GetDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
    // cuando se revisa el like
    if (isset($_REQUEST["id_articulo"]) && isset($_REQUEST["id_usuario"])) {
        $get_like->where = ["ID_ARTICULO" => $_REQUEST["id_articulo"], "ID_COMMENT" => null, "ID_USUARIO" => $_REQUEST["id_usuario"], "ARCHIVADO" => 0];
        $response = $get_like->execute();
        if (!isset($response["data"])) {
            $response = ["response" => "error", "message" => "No existe like de usuario al articulo", "like" => false];
        } else {
            $response = ["response" => "success", "message" => "existe like de usuario al articulo", "like" => true];
        }
    } else {
        $get_like->where = ["ID_USUARIO" => $_REQUEST["id_usuario"], "ARCHIVADO" => 0];
        $response = $get_like->execute();
    }
    print_r(json_encode($response));
    die();
}, $entidad . "get_like_articulo");

$router->map('POST', "$entidad/articulo/vista", function () {
    global $INSTANCIA, $database, $blogui_vista, $response;
    $json = file_get_contents("php://input");
    $blogui_vista = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_vista, $response;

        $condiciones_vista = [
            "ID_ARTICULO" => $blogui_vista->id_articulo,
            "ARCHIVADO" => 0
        ];

        if($blogui_vista->id_usuario !== null && $blogui_vista->id_usuario !== "")
        {
            $condiciones_vista["ID_USUARIO"] = $blogui_vista->id_usuario;
        }

        $existe_vista = $database->has("TBL_CUSTOM_BLOGUI_VISTA", $condiciones_vista);

        if(!$existe_vista)
        {
            $data[] = $database->insert("TBL_CUSTOM_BLOGUI_VISTA", [
                "ID_USUARIO" => $blogui_vista->id_usuario,
                "ID_ARTICULO" => $blogui_vista->id_articulo
            ]);

            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }
        }

        $count = $database->count("TBL_CUSTOM_BLOGUI_VISTA", "*", ["ID_ARTICULO" => $blogui_vista->id_articulo, "ARCHIVADO" => 0]);
        
        $database->update(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["VISTAS" => $count],
            ["ID" => $blogui_vista->id_articulo]
        );

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $response = ["response" => "success", "message" => "Vista procesada correctamente", "data" => ["vista" => !$existe_vista, 
        "count" => $count]];
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'vista_articulo');

//==================GET usuarios que dieron like ==========================
$router->map('GET', "$entidad/articulo/likes-users/", function () {
    global $response, $database;
    
    if (!isset($_REQUEST["id_articulo"])) {
        $response = [
            "response" => "error", 
            "message" => "Se requiere el ID del artículo"
        ];
        print_r(json_encode($response));
        die();
    }
    
    $id_articulo = $_REQUEST["id_articulo"];
    $id_usuario_actual = isset($_REQUEST["id_usuario"]) ? $_REQUEST["id_usuario"] : null;
    
    try {
        // Solo usuarios ACTIVOS y NO ARCHIVADOS
        $query_likes = "
            SELECT 
                u.ID,
                u.NOMBRE,
                u.USUARIO,
                u.FOTO_PERFIL
            FROM TBL_CUSTOM_BLOGUI_LIKE l
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON l.ID_USUARIO = u.ID
            WHERE l.ID_ARTICULO = :id_articulo 
                AND l.ID_COMMENT IS NULL
                AND l.ARCHIVADO = 0 
                AND u.ACTIVO = 1
                AND u.ARCHIVADO = 0
            ORDER BY l.FECHA_CREACION DESC
        ";
        
        $statement = $database->pdo->prepare($query_likes);
        $statement->bindParam(':id_articulo', $id_articulo);
        $statement->execute();
        $usuarios_likes = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($usuarios_likes)) {
            $response = [
                "response" => "success",
                "message" => "No hay usuarios que hayan dado like a este artículo",
                "data" => []
            ];
            print_r(json_encode($response));
            die();
        }
        
        $usuarios_con_seguimiento = [];
        
        foreach ($usuarios_likes as $usuario) {
            // Verificar bloqueo bidireccional si hay usuario actual
            $bloqueado = false;
            if ($id_usuario_actual != null && $id_usuario_actual != $usuario["ID"]) {
                // Verificar bloqueo 1: usuario_actual bloquea a usuario_like
                $bloqueo1 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
                    "ID_USUARIO_QUE_BLOQUEA" => $id_usuario_actual,
                    "ID_USUARIO_BLOQUEADO" => $usuario["ID"],
                    "ARCHIVADO" => 0
                ]);
                
                // Verificar bloqueo 2: usuario_like bloquea a usuario_actual
                $bloqueo2 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
                    "ID_USUARIO_QUE_BLOQUEA" => $usuario["ID"],
                    "ID_USUARIO_BLOQUEADO" => $id_usuario_actual,
                    "ARCHIVADO" => 0
                ]);
                
                $bloqueado = !empty($bloqueo1) || !empty($bloqueo2);
            }
            
            // Si está bloqueado, usar datos genéricos
            if ($bloqueado) {
                $usuario_info = [
                    "ID" => $usuario["ID"],
                    "NOMBRE" => "Usuario bloqueado",
                    "USUARIO" => "usuario_bloqueado",
                    "FOTO_PERFIL" => null,
                    "esSeguido" => false,
                    "BLOQUEADO" => true
                ];
            } else {
                $usuario_info = [
                    "ID" => $usuario["ID"],
                    "NOMBRE" => $usuario["NOMBRE"],
                    "USUARIO" => $usuario["USUARIO"],
                    "FOTO_PERFIL" => $usuario["FOTO_PERFIL"],
                    "esSeguido" => false,
                    "BLOQUEADO" => false
                ];
                
                // Solo verificar seguimiento si no está bloqueado
                if ($id_usuario_actual != null && $id_usuario_actual != $usuario["ID"]) {
                    $query_seguimiento = "
                        SELECT COUNT(*) as total
                        FROM TBL_CUSTOM_BLOGUI_FOLLOW f
                        WHERE f.ID_USUARIO = :id_usuario_actual 
                            AND f.ID_FOLLOW = :id_usuario_seguido 
                            AND f.ARCHIVADO = 0
                    ";
                    
                    $statement_follow = $database->pdo->prepare($query_seguimiento);
                    $statement_follow->bindParam(':id_usuario_actual', $id_usuario_actual);
                    $statement_follow->bindParam(':id_usuario_seguido', $usuario["ID"]);
                    $statement_follow->execute();
                    $resultado_seguimiento = $statement_follow->fetch(PDO::FETCH_ASSOC);
                    
                    $usuario_info["esSeguido"] = ($resultado_seguimiento["total"] > 0);
                }
            }
            
            $usuarios_con_seguimiento[] = $usuario_info;
        }
        
        $response = [
            "response" => "success",
            "message" => "Usuarios que dieron like obtenidos correctamente",
            "data" => $usuarios_con_seguimiento,
            "total" => count($usuarios_con_seguimiento)
        ];
        
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error al obtener usuarios: " . $e->getMessage()
        ];
    }
    
    print_r(json_encode($response));
    die();
    
}, $entidad . 'get_likes_users');

//==================GET usuarios que dieron like a un comentario ==========================
$router->map('GET', "$entidad/comentario/likes-users/", function () {
    global $response, $database;
    
    // PASO 1: Verificar que lleguen los parámetros necesarios
    if (!isset($_REQUEST["id_comentario"])) {
        $response = [
            "response" => "error", 
            "message" => "Se requiere el ID del comentario"
        ];
        print_r(json_encode($response));
        die();
    }
    
    $id_comentario = $_REQUEST["id_comentario"];
    $id_usuario_actual = isset($_REQUEST["id_usuario"]) ? $_REQUEST["id_usuario"] : null;
    
    try {
        // PASO 2: Obtener todos los usuarios que dieron like al comentario
        // Solo usuarios ACTIVOS y NO ARCHIVADOS (likes y usuarios)
        $query_likes = "
            SELECT 
                u.ID,
                u.NOMBRE,
                u.USUARIO,
                u.FOTO_PERFIL
            FROM TBL_CUSTOM_BLOGUI_LIKE l
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u 
                ON l.ID_USUARIO = u.ID
            WHERE l.ID_COMMENT = :id_comentario 
                AND l.ARCHIVADO = 0 
                AND u.ACTIVO = 1 
                AND u.ARCHIVADO = 0
            ORDER BY l.FECHA_CREACION DESC
        ";
        
        $statement = $database->pdo->prepare($query_likes);
        $statement->bindParam(':id_comentario', $id_comentario);
        $statement->execute();
        $usuarios_likes = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // PASO 3: Si no hay usuarios que dieron like
        if (empty($usuarios_likes)) {
            $response = [
                "response" => "success",
                "message" => "No hay usuarios que hayan dado like a este comentario",
                "data" => []
            ];
            print_r(json_encode($response));
            die();
        }
        
        // PASO 4: Para cada usuario, verificar si el usuario actual lo sigue
        $usuarios_con_seguimiento = [];
        
        foreach ($usuarios_likes as $usuario) {
            // Verificar bloqueo bidireccional si hay usuario actual
            $bloqueado = false;
            if ($id_usuario_actual != null && $id_usuario_actual != $usuario["ID"]) {
                // Verificar bloqueo 1: usuario_actual bloquea a usuario_like
                $bloqueo1 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
                    "ID_USUARIO_QUE_BLOQUEA" => $id_usuario_actual,
                    "ID_USUARIO_BLOQUEADO" => $usuario["ID"],
                    "ARCHIVADO" => 0
                ]);
                
                // Verificar bloqueo 2: usuario_like bloquea a usuario_actual
                $bloqueo2 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
                    "ID_USUARIO_QUE_BLOQUEA" => $usuario["ID"],
                    "ID_USUARIO_BLOQUEADO" => $id_usuario_actual,
                    "ARCHIVADO" => 0
                ]);
                
                $bloqueado = !empty($bloqueo1) || !empty($bloqueo2);
            }
            
            // Si está bloqueado, usar datos genéricos
            if ($bloqueado) {
                $usuario_info = [
                    "ID" => $usuario["ID"],
                    "NOMBRE" => "Usuario bloqueado",
                    "USUARIO" => "usuario_bloqueado",
                    "FOTO_PERFIL" => null,
                    "esSeguido" => false,
                    "BLOQUEADO" => true
                ];
            } else {
                $usuario_info = [
                    "ID" => $usuario["ID"],
                    "NOMBRE" => $usuario["NOMBRE"],
                    "USUARIO" => $usuario["USUARIO"],
                    "FOTO_PERFIL" => $usuario["FOTO_PERFIL"],
                    "esSeguido" => false,
                    "BLOQUEADO" => false
                ];
                
                // Solo verificar seguimiento si no está bloqueado
                if ($id_usuario_actual != null && $id_usuario_actual != $usuario["ID"]) {
                    $query_seguimiento = "
                        SELECT COUNT(*) as total
                        FROM TBL_CUSTOM_BLOGUI_FOLLOW f
                        WHERE f.ID_USUARIO = :id_usuario_actual 
                            AND f.ID_FOLLOW = :id_usuario_seguido 
                            AND f.ARCHIVADO = 0
                    ";
                    
                    $statement_follow = $database->pdo->prepare($query_seguimiento);
                    $statement_follow->bindParam(':id_usuario_actual', $id_usuario_actual);
                    $statement_follow->bindParam(':id_usuario_seguido', $usuario["ID"]);
                    $statement_follow->execute();
                    $resultado_seguimiento = $statement_follow->fetch(PDO::FETCH_ASSOC);
                    
                    $usuario_info["esSeguido"] = ($resultado_seguimiento["total"] > 0);
                }
            }
            
            $usuarios_con_seguimiento[] = $usuario_info;
        }
        
        // PASO 5: Devolver la respuesta exitosa
        $response = [
            "response" => "success",
            "message" => "Usuarios que dieron like al comentario obtenidos correctamente",
            "data" => $usuarios_con_seguimiento,
            "total" => count($usuarios_con_seguimiento)
        ];
        
    } catch (Exception $e) {
        // PASO 6: Manejo de errores
        $response = [
            "response" => "error",
            "message" => "Error al obtener usuarios: " . $e->getMessage()
        ];
    }
    
    print_r(json_encode($response));
    die();
    
}, $entidad . 'get_comment_likes_users');

//================= Get vistas articulos ====================================
$router->map('GET', "$entidad/articulo/get_vista", function () {
    global $INSTANCIA, $database, $response;
    $id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;

    if ($id_usuario) {
        $database->action(function () use ($database, $id_usuario, &$response) {
            $ids_articulos = $database->select(
                "TBL_CUSTOM_BLOGUI_VISTA",
                ["ID_ARTICULO"],
                ["ID_USUARIO" => $id_usuario]
            );

            if ($ids_articulos) {
                // Extraer los IDs de artículos
                $ids_articulosArray = array_column($ids_articulos, "ID_ARTICULO");


                $result = $database->select(
                    "TBL_CUSTOM_BLOGUI_ARTICULO",
                    ["TITULO", "ETIQUETAS", "ID_CATEGORIA", "ARCHIVADO","FECHA_EDICION"],//fecha edicion cambio
                    ["ID" => $ids_articulosArray]
                );
                if ($result) {
                    $ids_categoriasArray = array_unique(array_column($result, "ID_CATEGORIA"));
                    $categorias = $database->select(
                        "TBL_CUSTOM_BLOGUI_CATEGORIA",
                        ["ID", "NOMBRE"],
                        ["ID" => $ids_categoriasArray]
                    );
                    $categoriasMap = [];
                    foreach ($categorias as $categoria) {
                        $categoriasMap[$categoria["ID"]] = $categoria["NOMBRE"];
                    }

                    foreach ($result as &$articulo) {
                        $articulo["NOMBRE_CATEGORIA"] = $categoriasMap[$articulo["ID_CATEGORIA"]] ?? "Sin categoría";
                    }
                    $response = ["success" => true, "data" => $result];
                } else {
                    $response = ["success" => false, "message" => "No se encontraron artículos en tabla articulos para los id proporcionados."];
                }

                if ($result) {
                    $response = ["success" => true, "data" => $result];
                } else {
                    $response = ["success" => false, "message" => "No se encontraron artículos en tabla articulos para los id proporcionados."];
                }
            } else {
                $response = ["success" => false, "message" => "No se encontraron artículos para el usuario proporcionado en TBL_CUSTOM_BLOGUI_VISTA."];
            }
        });
    } else {
        $response = ["success" => false, "message" => "Parámetro id_usuario faltante."];
    }

    print_r(json_encode($response));
    die();
}, $entidad . 'get_vista_articulo');

// ========= articulos relacionados
    $router->map('GET',"$entidad/articulo/relacionados",function(){
        global $database, $id, $tags;
        $id = $_REQUEST['id'];
        $tags = $_REQUEST['tags'];
        $tags = explode(',', $tags);
        
        $database->action(function () {
            global $database, $id, $tags;

            // Primera consulta: buscar artículos relacionados por etiquetas
            $result = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO",[
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"],
                "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"]
                ],//fecha edicion cambio
                ["TBL_CUSTOM_BLOGUI_ARTICULO.ID", "USUARIO", "TIEMPO_LECTURA", "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",  "AUTHOR", "ETIQUETAS", "LIKES", "VISTAS", "TITULO", "DESCRIPCION", "ID_CATEGORIA", "FECHA_PUBLICACION","FECHA_EDICION","TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL","TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR","TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX","TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO","TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA","TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)","TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)", "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA"],
                [
                    "OR" => [
                        "ETIQUETAS[~]" => $tags,
                        "ID_CATEGORIA" => $_REQUEST["c"],
                    ],
                    "AND" => [
                        "COMENTARIOS[<=]" => $database->max("TBL_CUSTOM_BLOGUI_ARTICULO", "COMENTARIOS"),
                        "LIKES[<=]" => $database->max("TBL_CUSTOM_BLOGUI_ARTICULO", "LIKES"),
                        "VISTAS[<=]" => $database->max("TBL_CUSTOM_BLOGUI_ARTICULO", "VISTAS")
                    ],
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]" => $_REQUEST["id_art"],
                    "ORDER" => ["VISTAS" => "DESC"],
                    "STATUS" => 1,
                    "ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                    "LIMIT" => 5
                ]
            );

            $count_data = 5 - count($result);
            // Verificar si no se encontraron artículos relacionados por etiquetas
            if ($count_data > 0) {
                // Segunda consulta: buscar artículos solo por categoría
                $extras = $database->select(
                    "TBL_CUSTOM_BLOGUI_ARTICULO",
                    [
                    "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
                    "[>]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"],
                    "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => [
                        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"
                    ]
                    ], //fecha edicion cambio
                    ["TBL_CUSTOM_BLOGUI_ARTICULO.ID", "USUARIO", "TIEMPO_LECTURA", "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR", "AUTHOR", "ETIQUETAS", "LIKES", "VISTAS", "TITULO", "DESCRIPCION", "ID_CATEGORIA", "FECHA_PUBLICACION","FECHA_EDICION","TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL","TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR","TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX","TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO","TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA","TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)","TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)", "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA"],
                    [
                        "TBL_CUSTOM_BLOGUI_ARTICULO.ID[!]" => $_REQUEST["id_art"],
                        "ORDER" => ["VISTAS" => "DESC"],
                        "STATUS" => 1,
                        "ARCHIVADO" => 0,
                        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
                        "LIMIT" => 16
                    ]
                );
                $result = array_merge($result, $extras);
            }

            // Manejo de errores
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }

            if (!empty($result)) {
            foreach ($result as $key => &$articulo) {
                $seguidores = $database->select(
                    "TBL_CUSTOM_BLOGUI_FOLLOWER",
                    ["ID"],
                    [
                        "ID_USUARIO" => $articulo["AUTHOR"],
                        "ARCHIVADO" => 0
                    ]
                );
                
                // Conteo de seguidores 
                $articulo["SEGUIDORES"] = count($seguidores);
            }
            }

            // Respuesta de éxito con datos
            print_r(json_encode(["response" => "success", "message" => "se obtuvieron datos", "result" => ["data" => $result, "tags" => $tags]]));
            die();
        });
    }, $entidad.'articulos_relacionados');

// servicio para dejar comentarios
$router->map('POST', "$entidad/comentario", function () {
    global $database, $blogui_coment, $response, $INSTANCIA;

    $json = file_get_contents("php://input");
    $blogui_coment = json_decode($json);

    // Función para cifrar solo emojis usando base64
    function cifrarEmojis($texto) {
        return preg_replace_callback(
            '/[\x{1F300}-\x{1FAFF}\x{1F600}-\x{1F64F}\x{1F680}-\x{1F6FF}]/u',
            function($match) {
                return '[EMOJI:' . base64_encode($match[0]) . ']';
            },
            $texto
        );
    }

    // Aplicar cifrado solo a los emojis
    $blogui_coment->contenido = cifrarEmojis($blogui_coment->contenido);

    $database->action(function () {
        global $database, $response, $blogui_coment, $INSTANCIA;

        // VALIDACIÓN DE BLOQUEO - Solo para respuestas (comentarios con thread)
        if ($blogui_coment->thread != null) {
            // Obtener el autor del comentario padre
            $author_id = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "AUTHOR", ["ID" => $blogui_coment->thread]);
            
            // Verificar si hay un bloqueo bidireccional
            $bloqueo_existe = $database->has("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
                "OR" => [
                    "AND" => [
                        "ID_USUARIO_QUE_BLOQUEA" => $blogui_coment->author,
                        "ID_USUARIO_BLOQUEADO" => $author_id,
                        "ARCHIVADO" => 0
                    ],
                    "AND" => [
                        "ID_USUARIO_QUE_BLOQUEA" => $author_id,
                        "ID_USUARIO_BLOQUEADO" => $blogui_coment->author,
                        "ARCHIVADO" => 0
                    ]
                ]
            ]);

            if ($bloqueo_existe) {
                $response = ["response" => "error", "message" => "No puedes responder a este comentario. El usuario está bloqueado."];
                print_r(json_encode($response));
                die();
            }
        }

        $query = [
            "ID_ARTICULO" => $blogui_coment->id_articulo,
            "AUTHOR" => $blogui_coment->author,
            "CONTENIDO" => $blogui_coment->contenido
        ];
        if ($blogui_coment->extracto != null) {
            $query["EXTRACTO"] = $blogui_coment->extracto;
        }
        if ($blogui_coment->thread != null) {
            $query["THREAD"] = $blogui_coment->thread;
        }
        $database->insert(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            $query
        );

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" =>  $blogui_coment];
            print_r(json_encode($response));
            die();
        }

        // Capturar el ID del comentario recién insertado
        $new_comment_id = $database->id();

        $count = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", ["ID_ARTICULO" => $blogui_coment->id_articulo, "ARCHIVADO" => 0]);
        $database->update(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["COMENTARIOS" => $count],
            ["ID" => $blogui_coment->id_articulo]
        );

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $blogui_coment];
            print_r(json_encode($response));
            die();
        }
        
        // Actualizar contador de respuestas si es una respuesta
        if ($blogui_coment->thread != null) {
            // Actualizar el contador del comentario padre inmediato
            $count = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", ["THREAD" => $blogui_coment->thread, "ARCHIVADO" => 0]);
            $database->update(
                "TBL_CUSTOM_BLOGUI_COMENTARIO",
                ["TOTAL_RESPUESTAS" => $count],
                ["ID" => $blogui_coment->thread]
            );
            
            // Actualizar contadores de todos los comentarios ancestros en el thread
            $current_thread = $blogui_coment->thread;
            while ($current_thread !== null) {
                // Obtener el comentario padre del thread actual
                $parent_comment = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "THREAD", ["ID" => $current_thread, "ARCHIVADO" => 0]);
                
                if ($parent_comment !== null) {
                    // Contar todas las respuestas directas al comentario padre
                    $parent_count = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", ["THREAD" => $parent_comment, "ARCHIVADO" => 0]);
                    $database->update(
                        "TBL_CUSTOM_BLOGUI_COMENTARIO",
                        ["TOTAL_RESPUESTAS" => $parent_count],
                        ["ID" => $parent_comment]
                    );
                    $current_thread = $parent_comment;
                } else {
                    // Si no hay más padres, salir del bucle
                    break;
                }
            }
        }
        
        // Obtener el autor del artículo para crear la notificación
        $article_author_id = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", "AUTHOR", ["ID" => $blogui_coment->id_articulo]);

        // Si el comentarista no es el mismo que el autor del artículo, crear notificación
        if ($article_author_id != $blogui_coment->author) {
            // Siempre crear una nueva notificación para cada comentario
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
            [
                "ID_USUARIO" => $article_author_id,
                "FROM_USER" => $blogui_coment->author,
                "TIPO" => "comment",
                "NUEVA" => 1,
                "VISTO" => 0,
                "ID_ARTICLE" => $blogui_coment->id_articulo,
                "ID_COMMENT" => $new_comment_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
            );
        }
        
        // Si es respuesta a comentario, notificar también al autor del comentario original
        if ($blogui_coment->thread != null) {
            // Obtener el autor del comentario original
            $comment_author_id = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "AUTHOR", [
                "ID" => $blogui_coment->thread,
                "ARCHIVADO" => 0
            ]);
            
            // No notificar si el autor de la respuesta es el mismo que el autor del comentario original
            if ($comment_author_id != $blogui_coment->author) {
                // Siempre crear una nueva notificación para cada respuesta
                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                    [
                        "ID_USUARIO" => $comment_author_id,
                        "FROM_USER" => $blogui_coment->author,
                        "TIPO" => "reply",
                        "NUEVA" => 1,
                        "VISTO" => 0,
                        "ID_ARTICLE" => $blogui_coment->id_articulo,
                        "ID_COMMENT" => $blogui_coment->thread,
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
            }
        }
        // Procesar notificaciones para menciones de otros aritculos en este comentario
        $mentionedArticleIds = extractMentionedArticleIds($blogui_coment->contenido);
        $result = notifyArticleMentions($database, $INSTANCIA, $blogui_coment->author, $blogui_coment->id_articulo, $mentionedArticleIds, $new_comment_id);

        $mentionedUserIds = extractMentionedUserIds($blogui_coment->contenido);
        notifyUserMentions($database, $INSTANCIA, $blogui_coment->author, $blogui_coment->id_articulo, $mentionedUserIds, $new_comment_id);

        // Crear un nuevo objeto con todas las propiedades necesarias
        $comentario_respuesta = [
            "id" => $new_comment_id,
            "id_articulo" => $blogui_coment->id_articulo,
            "author" => $blogui_coment->author,
            "contenido" => $blogui_coment->contenido, // guardado con emojis cifrados
            "thread" => $blogui_coment->thread,
            "extracto" => $blogui_coment->extracto ?? null,
            "mentionedArticleIds" => $mentionedArticleIds,
            "result" => $result
        ];
        $response = ["response" => "success", "data" => $comentario_respuesta];
    });

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
    die();
}, $entidad . 'comentar_articulo');

// servicio para actualizar comentarios
$router->map('PUT', "$entidad/comentario", function () {
    global $database, $blogui_comentario, $response, $blogui_coment, $INSTANCIA;
    $json = file_get_contents("php://input");
    $blogui_coment = json_decode($json);

    $database->action(function () {
        global $database, $response, $blogui_coment, $INSTANCIA;

        // Verificar que el comentario existe y obtener información del autor
        $comentario_existente = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", 
            ["ID", "AUTHOR", "CONTENIDO", "ID_ARTICULO"], 
            ["ID" => $_REQUEST["id"], "ARCHIVADO" => 0]
        );

        if (!$comentario_existente) {
            $response = ["response" => "error", "message" => "Comentario no encontrado"];
            print_r(json_encode($response));
            die();
        }

        // Verificar que el usuario que intenta editar es el autor del comentario
        if ($comentario_existente["AUTHOR"] != $blogui_coment->author) {
            $response = ["response" => "error", "message" => "No tienes permisos para editar este comentario"];
            print_r(json_encode($response));
            die();
        }

        // Actualizar solo el contenido del comentario
        $database->update(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            [
                "CONTENIDO" => $blogui_coment->contenido,
                "EXTRACTO" => $blogui_coment->extracto,
                "FECHA_EDICION" => date("Y-m-d H:i:s")
            ],
            [
                "ID" => $_REQUEST["id"]
            ]
        );
        
        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }
        
        // Limpiar notificaciones existentes de menciones antes de crear las nuevas
        limpiarNotificacionesComentario($database, $comentario_existente["ID"], "mention-blogui");
        limpiarNotificacionesComentario($database, $comentario_existente["ID"], "mention-blogui-comment");
        limpiarNotificacionesComentario($database, $comentario_existente["ID"], "mention-user");
        limpiarNotificacionesComentario($database, $comentario_existente["ID"], "mention-user-comment");
        
        // Procesar notificaciones para menciones de otros artículos en este comentario
        $mentionedArticleIds = extractMentionedArticleIds($blogui_coment->contenido);
        $result = notifyArticleMentions($database, $INSTANCIA, $comentario_existente["AUTHOR"], $comentario_existente["ID_ARTICULO"], $mentionedArticleIds, $comentario_existente["ID"]);
        
        // Procesar notificaciones para menciones de usuarios en este comentario
        $mentionedUserIds = extractMentionedUserIds($blogui_coment->contenido);
        $result = notifyUserMentions($database, $INSTANCIA, $comentario_existente["AUTHOR"], $comentario_existente["ID_ARTICULO"], $mentionedUserIds, $comentario_existente["ID"]);
        
        $response = ["response" => "success", "message" => "Comentario actualizado correctamente", "data" => $blogui_coment];
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'actualizar_comentario_articulo');

// servicio para obtener comentarios
$router->map('GET', "$entidad/comentario", function () {
    global $database, $response;

    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? (int)$_REQUEST["usuario_actual"] : 0;

    // Obtener comentarios con filtrado de bloqueos
    if ($usuario_actual > 0) {
        // Usar query SQL para incluir filtrado de bloqueos
        $comentarios = $database->query(
            "SELECT 
                c.AUTHOR,
                c.ID,
                c.ID_ARTICULO,
                c.CONTENIDO,
                c.FECHA_CREACION,
                c.THREAD,
                u.USUARIO,
                u.FOTO_PERFIL,
                u.NOMBRE,
                c.TOTAL_RESPUESTAS,
                c.LIKES,
                c.EXTRACTO,
                u.INSIGNIA,
                u.VERIFICADO,
                c.FECHA_MODIFICACION,
                c.FECHA_EDICION,
                a.AUTHOR as AUTHOR_BLOGUI,
                c.OCULTO,
                CASE 
                    WHEN c.AUTHOR != :usuario_actual AND (b1.ID IS NOT NULL OR b2.ID IS NOT NULL) THEN 1 
                    ELSE 0 
                END as BLOQUEADO
            FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON c.ID_ARTICULO = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :usuario_actual 
                AND b1.ID_USUARIO_BLOQUEADO = c.AUTHOR 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = c.AUTHOR 
                AND b2.ID_USUARIO_BLOQUEADO = :usuario_actual 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                c.ID_ARTICULO = :id_articulo
                " . (isset($_REQUEST["id_grupo"]) && $_REQUEST["id_grupo"] > 0 ? "AND c.ID_GRUPO = :id_grupo" : "AND (c.ID_GRUPO IS NULL OR c.ID_GRUPO = 0)") . "
                AND c.OCULTO = 0
                AND c.ARCHIVADO = 0
                AND c.THREAD " . ($_REQUEST["thread"] != null ? "= :thread" : "IS NULL") . "
            ORDER BY c.FECHA_CREACION ASC",
            array_merge(
                [
                    ":usuario_actual" => $usuario_actual,
                    ":id_articulo" => $_REQUEST["id"],
                    ":thread" => $_REQUEST["thread"]
                ],
                (isset($_REQUEST["id_grupo"]) && $_REQUEST["id_grupo"] > 0 ? [":id_grupo" => $_REQUEST["id_grupo"]] : [])
            )
        )->fetchAll();
        
        $response = ["response" => "success", "data" => $comentarios];
    } else {
        // Sin usuario autenticado, usar consulta normal
        $getComentarios = new GetDBOperation("TBL_CUSTOM_BLOGUI_COMENTARIO");
        $getComentarios->columns = [
            "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.TOTAL_RESPUESTAS",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.EXTRACTO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_MODIFICACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR(AUTHOR_BLOGUI)",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO",
            "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_EDICION"
        ];
        $getComentarios->join = [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => [
                "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"
            ],
            "[><]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO" => "ID"
            ]
        ];
        $where = [
            "ID_ARTICULO" => $_REQUEST["id"],
            "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
            "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
            "THREAD" => NULL,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "ASC"]
        ];
        if ($_REQUEST["thread"] != null) {
            $where["THREAD"] = $_REQUEST["thread"];
        }
        if (isset($_REQUEST["id_grupo"]) && $_REQUEST["id_grupo"] > 0) {
            $where["TBL_CUSTOM_BLOGUI_COMENTARIO.ID_GRUPO"] = $_REQUEST["id_grupo"];
        } else {
            $where["TBL_CUSTOM_BLOGUI_COMENTARIO.ID_GRUPO"] = null;
        }
        $getComentarios->where = $where;

        $response = $getComentarios->execute();
    }

    // Función para descifrar emojis
    function descifrarEmojis($texto) {
        return preg_replace_callback(
            '/\[EMOJI:(.*?)\]/',
            function($match) {
                return base64_decode($match[1]);
            },
            $texto
        );
    }

    // Recorrer comentarios y descifrar emojis
    foreach ($response as $key => $value) {
        foreach ($value as $clav => $coment) {
            // Descifrar CONTENIDO y EXTRACTO si existen
            if (isset($coment["CONTENIDO"])) {
                $response[$key][$clav]["CONTENIDO"] = descifrarEmojis($coment["CONTENIDO"]);
            }
            if (isset($coment["EXTRACTO"])) {
                $response[$key][$clav]["EXTRACTO"] = descifrarEmojis($coment["EXTRACTO"]);
            }

            // Si el comentario es de un usuario bloqueado, modificar información
            if (isset($coment["BLOQUEADO"]) && $coment["BLOQUEADO"] == 1) {
                $response[$key][$clav]["NOMBRE"] = "Usuario bloqueado";
                $response[$key][$clav]["USUARIO"] = "usuario_bloqueado";
                $response[$key][$clav]["FOTO_PERFIL"] = null;
                $response[$key][$clav]["INSIGNIA"] = null;
                $response[$key][$clav]["VERIFICADO"] = 0;
            }

            // Última respuesta
            if ($usuario_actual > 0) {
                // Con usuario autenticado, usar query con filtrado de bloqueos
                $ultimaRespuesta = $database->query(
                    "SELECT 
                        c.AUTHOR,
                        c.ID,
                        c.CONTENIDO,
                        u.USUARIO,
                        u.FOTO_PERFIL,
                        u.NOMBRE,
                        c.FECHA_CREACION,
                        u.INSIGNIA,
                CASE 
                    WHEN c.AUTHOR != :usuario_actual AND (b1.ID IS NOT NULL OR b2.ID IS NOT NULL) THEN 1 
                    ELSE 0 
                END as BLOQUEADO
                    FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
                    INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID
                    LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                        b1.ID_USUARIO_QUE_BLOQUEA = :usuario_actual 
                        AND b1.ID_USUARIO_BLOQUEADO = c.AUTHOR 
                        AND b1.ARCHIVADO = 0
                    )
                    LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                        b2.ID_USUARIO_QUE_BLOQUEA = c.AUTHOR 
                        AND b2.ID_USUARIO_BLOQUEADO = :usuario_actual 
                        AND b2.ARCHIVADO = 0
                    )
                    WHERE 
                        c.ARCHIVADO = 0
                        AND c.THREAD = :thread_id
                    ORDER BY c.FECHA_CREACION DESC
                    LIMIT 1",
                    [
                        ":usuario_actual" => $usuario_actual,
                        ":thread_id" => $coment["ID"]
                    ]
                )->fetch();
                
                if ($ultimaRespuesta && isset($ultimaRespuesta["CONTENIDO"])) {
                    $ultimaRespuesta["CONTENIDO"] = descifrarEmojis($ultimaRespuesta["CONTENIDO"]);
                    
                    // Si la última respuesta es de un usuario bloqueado, modificar información
                    if ($ultimaRespuesta["BLOQUEADO"] == 1) {
                        $ultimaRespuesta["NOMBRE"] = "Usuario bloqueado";
                        $ultimaRespuesta["USUARIO"] = "usuario_bloqueado";
                        $ultimaRespuesta["FOTO_PERFIL"] = null;
                        $ultimaRespuesta["INSIGNIA"] = null;
                    }
                }
            } else {
                // Sin usuario autenticado, usar consulta normal
                $ultimaRespuesta = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
                    [
                        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA"
                    ],
                    [
                        "ARCHIVADO" => 0,
                        "THREAD" => $coment["ID"],
                        "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "DESC"]
                    ]
                );

                if ($ultimaRespuesta && isset($ultimaRespuesta["CONTENIDO"])) {
                    $ultimaRespuesta["CONTENIDO"] = descifrarEmojis($ultimaRespuesta["CONTENIDO"]);
                }
            }
            
            $response[$key][$clav]["ULTIMA_RESPUESTA"] = !empty($ultimaRespuesta) ? $ultimaRespuesta : null;
        }
    }

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
    die();
}, $entidad . 'obtener_comentarios_articulo');

// servicio para buscar y cargar el árbol completo de un comentario objetivo
$router->map('GET', "$entidad/comentario/buscar_objetivo", function () {
    global $database, $response;

    $id_articulo = $_REQUEST["id"];
    $comentario_objetivo = isset($_REQUEST["comentario_objetivo"]) ? (int)$_REQUEST["comentario_objetivo"] : null;

    if (!$comentario_objetivo) {
        $response = ["response" => "error", "message" => "ID de comentario objetivo requerido"];
        print_r(json_encode($response));
        die();
    }

    $database->action(function () use ($database, $id_articulo, $comentario_objetivo, &$response) {
        
        // Función para descifrar emojis
        function descifrarEmojis($texto) {
            return preg_replace_callback(
                '/\[EMOJI:(.*?)\]/',
                function($match) {
                    return base64_decode($match[1]);
                },
                $texto
            );
        }

        // Función para obtener el árbol de comentarios padre
        function obtenerArbolComentario($database, $comentario_id) {
            $arbol = [];
            $comentario_actual = $comentario_id;
            
            while ($comentario_actual) {
                $comentario = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
                    [
                        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO", 
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.TOTAL_RESPUESTAS",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.EXTRACTO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_MODIFICACION",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_EDICION"
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ID" => $comentario_actual,
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0
                    ]
                );
                
                if ($comentario) {
                    // Descifrar emojis
                    if (isset($comentario["CONTENIDO"])) {
                        $comentario["CONTENIDO"] = descifrarEmojis($comentario["CONTENIDO"]);
                    }
                    if (isset($comentario["EXTRACTO"])) {
                        $comentario["EXTRACTO"] = descifrarEmojis($comentario["EXTRACTO"]);
                    }
                    if (isset($comentario["ACTIVO"]) && $comentario["ACTIVO"] == 0) {
                        $comentario["USUARIO"] = "UsuarioDeBlogui";
                        $comentario["NOMBRE"] = "Cuenta Eliminada";
                        $comentario["FOTO_PERFIL"] = null;
                    }
                    
                    // Obtener ULTIMA_RESPUESTA si tiene respuestas
                    if ($comentario["TOTAL_RESPUESTAS"] > 0) {
                        $ultima_respuesta = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
                            [
                                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                            ],
                            [
                                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL"
                            ],
                            [
                                "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => $comentario["ID"],
                                "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                                "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
                                "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "DESC"],
                                "LIMIT" => 1
                            ]
                        );
                        $comentario["ULTIMA_RESPUESTA"] = $ultima_respuesta;
                    } else {
                        $comentario["ULTIMA_RESPUESTA"] = null;
                    }
                    
                    array_unshift($arbol, $comentario);
                    $comentario_actual = $comentario["THREAD"];
                } else {
                    break;
                }
            }
            
            return $arbol;
        }

        // Función para cargar recursivamente todas las respuestas de un comentario
        function cargarRespuestasCompletas($database, $comentario_id) {
            $respuestas = $database->select("TBL_CUSTOM_BLOGUI_COMENTARIO",
                [
                    "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.TOTAL_RESPUESTAS",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.EXTRACTO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_MODIFICACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_EDICION"
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => $comentario_id,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
                    "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "ASC"]
                ]
            );

            foreach ($respuestas as &$respuesta) {
                // Descifrar emojis
                if (isset($respuesta["CONTENIDO"])) {
                    $respuesta["CONTENIDO"] = descifrarEmojis($respuesta["CONTENIDO"]);
                }
                if (isset($respuesta["EXTRACTO"])) {
                    $respuesta["EXTRACTO"] = descifrarEmojis($respuesta["EXTRACTO"]);
                }
                if (isset($respuesta["ACTIVO"]) && $respuesta["ACTIVO"] == 0) {
                    $respuesta["USUARIO"] = "UsuarioDeBlogui";
                    $respuesta["NOMBRE"] = "Cuenta Eliminada";
                    $respuesta["FOTO_PERFIL"] = null;
                }
                // Obtener ULTIMA_RESPUESTA si tiene respuestas
                if ($respuesta["TOTAL_RESPUESTAS"] > 0) {
                    $ultima_respuesta = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
                        [
                            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                        ],
                        [
                            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL"
                        ],
                        [
                            "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => $respuesta["ID"],
                            "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                            "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
                            "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "DESC"],
                            "LIMIT" => 1
                        ]
                    );
                    $respuesta["ULTIMA_RESPUESTA"] = $ultima_respuesta;
                } else {
                    $respuesta["ULTIMA_RESPUESTA"] = null;
                }
                
                // Cargar recursivamente las respuestas de esta respuesta
                $respuesta["respuestas"] = cargarRespuestasCompletas($database, $respuesta["ID"]);
            }

            return $respuestas;
        }

        $comentarios_resultado = [];

        // Obtener el árbol del comentario objetivo
        $arbol_comentario = obtenerArbolComentario($database, $comentario_objetivo);
        if (!empty($arbol_comentario)) {
            // El primer elemento del árbol es el comentario padre (THREAD = NULL)
            $comentario_padre = $arbol_comentario[0];
            
            // Cargar TODAS las respuestas del comentario padre recursivamente
            $comentario_padre["respuestas"] = cargarRespuestasCompletas($database, $comentario_padre["ID"]);
            
            $comentarios_resultado[] = $comentario_padre;
        }

        // DEBUG: Log para verificar qué se está devolviendo
        error_log("DEBUG buscar_objetivo - Comentarios resultado: " . json_encode($comentarios_resultado, JSON_UNESCAPED_UNICODE));
        
        $response = [
            "response" => "success",
            "message" => "Comentario objetivo cargado correctamente",
            "data" => $comentarios_resultado,
            "comentario_objetivo" => $comentario_objetivo,
            "total" => count($comentarios_resultado)
        ];
    });

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
    die();
}, $entidad . 'buscar_comentario_objetivo');

// servicio para obtener comentarios recientes (sin comentario objetivo)
$router->map('GET', "$entidad/comentario/recientes", function () {
    global $database, $response;

    $id_articulo = $_REQUEST["id"];
    $offset = isset($_REQUEST["offset"]) ? (int)$_REQUEST["offset"] : 0;
    $limit = isset($_REQUEST["limit"]) ? (int)$_REQUEST["limit"] : 5;
    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? (int)$_REQUEST["usuario_actual"] : 0;

    $database->action(function () use ($database, $id_articulo, $offset, $limit, $usuario_actual, &$response) {
        
        // Función para descifrar emojis
        function descifrarEmojis($texto) {
            return preg_replace_callback(
                '/\[EMOJI:(.*?)\]/',
                function($match) {
                    return base64_decode($match[1]);
                },
                $texto
            );
        }

        // Obtener comentarios recientes con información de bloqueos
        if ($usuario_actual > 0) {
            // Usar query SQL para incluir información de bloqueos (pero mostrar todos los comentarios)
            $comentarios_recientes = $database->query(
                "SELECT 
                    c.AUTHOR,
                    c.ID,
                    c.ID_ARTICULO,
                    c.CONTENIDO,
                    c.FECHA_CREACION,
                    c.THREAD,
                    u.USUARIO,
                    u.FOTO_PERFIL,
                    u.NOMBRE,
                    u.ACTIVO,
                    c.TOTAL_RESPUESTAS,
                    c.LIKES,
                    c.EXTRACTO,
                    u.INSIGNIA,
                    u.VERIFICADO,
                    c.FECHA_MODIFICACION,
                    c.FECHA_EDICION,
                CASE 
                    WHEN c.AUTHOR != :usuario_actual AND (b1.ID IS NOT NULL OR b2.ID IS NOT NULL) THEN 1 
                    ELSE 0 
                END as BLOQUEADO
                FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
                INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID
                LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                    b1.ID_USUARIO_QUE_BLOQUEA = :usuario_actual 
                    AND b1.ID_USUARIO_BLOQUEADO = c.AUTHOR 
                    AND b1.ARCHIVADO = 0
                )
                LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                    b2.ID_USUARIO_QUE_BLOQUEA = c.AUTHOR 
                    AND b2.ID_USUARIO_BLOQUEADO = :usuario_actual 
                    AND b2.ARCHIVADO = 0
                )
                WHERE 
                    c.ID_ARTICULO = :id_articulo
                    AND c.THREAD IS NULL
                    AND c.ARCHIVADO = 0
                    AND c.OCULTO = 0
                ORDER BY c.FECHA_CREACION DESC
                LIMIT :limit OFFSET :offset",
                [
                    ":usuario_actual" => $usuario_actual,
                    ":id_articulo" => $id_articulo,
                    ":limit" => $limit,
                    ":offset" => $offset
                ]
            )->fetchAll();
        } else {
            // Sin usuario autenticado, usar consulta normal
            $comentarios_recientes = $database->select("TBL_CUSTOM_BLOGUI_COMENTARIO",
                [
                    "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.TOTAL_RESPUESTAS",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.EXTRACTO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_MODIFICACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_EDICION"
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO" => $id_articulo,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => null,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
                    "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "DESC"],
                    "LIMIT" => [$offset, $limit]
                ]
            );
        }

        // Procesar cada comentario
        foreach ($comentarios_recientes as &$comentario) {
            
            if (isset($comentario["CONTENIDO"])) {
                $comentario["CONTENIDO"] = descifrarEmojis($comentario["CONTENIDO"]);
            }
            if (isset($comentario["EXTRACTO"])) {
                $comentario["EXTRACTO"] = descifrarEmojis($comentario["EXTRACTO"]);
            }
            
            // Si el comentario es de un usuario bloqueado, modificar información
            if (isset($comentario["BLOQUEADO"]) && $comentario["BLOQUEADO"] == 1) {
                $comentario["NOMBRE"] = "Usuario bloqueado";
                $comentario["USUARIO"] = "usuario_bloqueado";
                $comentario["FOTO_PERFIL"] = null;
                $comentario["INSIGNIA"] = null;
                $comentario["VERIFICADO"] = 0;
            }
            
            // Última respuesta con información de bloqueos
            if ($usuario_actual > 0) {
                $ultimaRespuesta = $database->query(
                    "SELECT 
                        c.AUTHOR,
                        c.ID,
                        c.CONTENIDO,
                        u.USUARIO,
                        u.FOTO_PERFIL,
                        u.NOMBRE,
                        c.FECHA_CREACION,
                        u.INSIGNIA,
                CASE 
                    WHEN c.AUTHOR != :usuario_actual AND (b1.ID IS NOT NULL OR b2.ID IS NOT NULL) THEN 1 
                    ELSE 0 
                END as BLOQUEADO
                    FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
                    INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID
                    LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                        b1.ID_USUARIO_QUE_BLOQUEA = :usuario_actual 
                        AND b1.ID_USUARIO_BLOQUEADO = c.AUTHOR 
                        AND b1.ARCHIVADO = 0
                    )
                    LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                        b2.ID_USUARIO_QUE_BLOQUEA = c.AUTHOR 
                        AND b2.ID_USUARIO_BLOQUEADO = :usuario_actual 
                        AND b2.ARCHIVADO = 0
                    )
                    WHERE 
                        c.ARCHIVADO = 0
                        AND c.THREAD = :thread_id
                    ORDER BY c.FECHA_CREACION DESC
                    LIMIT 1",
                    [
                        ":usuario_actual" => $usuario_actual,
                        ":thread_id" => $comentario["ID"]
                    ]
                )->fetch();
                
                if ($ultimaRespuesta && isset($ultimaRespuesta["CONTENIDO"])) {
                    $ultimaRespuesta["CONTENIDO"] = descifrarEmojis($ultimaRespuesta["CONTENIDO"]);
                    
                    // Si la última respuesta es de un usuario bloqueado, modificar información
                    if ($ultimaRespuesta["BLOQUEADO"] == 1) {
                        $ultimaRespuesta["NOMBRE"] = "Usuario bloqueado";
                        $ultimaRespuesta["USUARIO"] = "usuario_bloqueado";
                        $ultimaRespuesta["FOTO_PERFIL"] = null;
                        $ultimaRespuesta["INSIGNIA"] = null;
                    }
                }
            } else {
                $ultimaRespuesta = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
                    [
                        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                        "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA"
                    ],
                    [
                        "ARCHIVADO" => 0,
                        "THREAD" => $comentario["ID"],
                        "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "DESC"]
                    ]
                );

                if ($ultimaRespuesta && isset($ultimaRespuesta["CONTENIDO"])) {
                    $ultimaRespuesta["CONTENIDO"] = descifrarEmojis($ultimaRespuesta["CONTENIDO"]);
                }
            }
            
            $comentario["ULTIMA_RESPUESTA"] = !empty($ultimaRespuesta) ? $ultimaRespuesta : null;
        }

        // Contar total de comentarios para paginación
        $total_comentarios = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", [
            "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO" => $id_articulo,
            "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => null,
            "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0
        ]);
        // Reemplazar datos de usuarios inactivos
        foreach ($comentarios_recientes as &$comentario) {
            if (isset($comentario["ACTIVO"]) && $comentario["ACTIVO"] == 0) {
                $comentario["NOMBRE"] = "Cuenta Eliminada";
                $comentario["USUARIO"] = "UsuarioDeBlogui";
                $comentario["FOTO_PERFIL"] = null; // o una imagen default si quieres
            }

            // También aplicar a la última respuesta
            if (!empty($comentario["ULTIMA_RESPUESTA"]) && isset($comentario["ULTIMA_RESPUESTA"]["ACTIVO"]) && $comentario["ULTIMA_RESPUESTA"]["ACTIVO"] == 0) {
                $comentario["ULTIMA_RESPUESTA"]["NOMBRE"] = "Cuenta Eliminada";
                $comentario["ULTIMA_RESPUESTA"]["USUARIO"] = "UsuarioDeBlogui";
                $comentario["ULTIMA_RESPUESTA"]["FOTO_PERFIL"] = null; // o imagen default
            }
        }

        $response = [
            "response" => "success",
            "message" => "Comentarios recientes obtenidos correctamente",
            "data" => $comentarios_recientes,
            "total" => $total_comentarios,
            "has_more" => ($offset + $limit) < $total_comentarios
        ];
    });

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
    die();
}, $entidad . 'obtener_comentarios_recientes');

// servicio para ocultar comentarios (solo dueños del blogui)
$router->map('PUT', "$entidad/comentario/ocultar/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);
    
    $id_comentario = $data['id_comentario'];
    $id_usuario = $data['id_usuario'];
    $id_blogui = $data['id_blogui'];
    
    // Lógica para ocultar el comentario
    $response = $database->action(function($database) use ($id_comentario, $id_usuario, $id_blogui) {
        // Cambiar OCULTO a 1 (ocultar)
        $result = $database->update("TBL_CUSTOM_BLOGUI_COMENTARIO", 
            ["OCULTO" => 1], 
            ["ID" => $id_comentario]
        );
        
        if ($result) {
            return true;
        }
        return false;
    }, true);
    
    if ($response) {
        echo json_encode([
            "response" => "success",
            "message" => "Comentario ocultado correctamente"
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "Error al ocultar el comentario"
        ]);
    }
}, $entidad . "_ocultar_comentario");

// servicio para eliminar comentario
$router->map('DELETE', "$entidad/comentario", function () {
    global $database, $response;

    $database->action(function () {
        global $database, $response;

        $comentario_existente = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", 
            ["ID", "AUTHOR", "ID_ARTICULO", "THREAD"], 
            ["ID" => $_REQUEST["id"], "ARCHIVADO" => 0]
        );

        if (!$comentario_existente) {
            $response = ["response" => "error", "message" => "Comentario no encontrado"];
            print_r(json_encode($response));
            die();
        }

        if ($comentario_existente["AUTHOR"] != $_REQUEST["author"]) {
            $response = ["response" => "error", "message" => "No tienes permisos para eliminar este comentario"];
            print_r(json_encode($response));
            die();
        }

        $database->update(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            [
                "ARCHIVADO" => 1
            ],
            [
                "ID" => $_REQUEST["id"]
            ]
        );

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        if ($comentario_existente["THREAD"] != null) {
            // Actualizar contadores de todos los comentarios ancestros en el thread
            $current_thread = $comentario_existente["THREAD"];
            while ($current_thread !== null) {
                // Obtener el comentario padre del thread actual
                $parent_comment = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "THREAD", ["ID" => $current_thread, "ARCHIVADO" => 0]);
                
                if ($parent_comment !== null) {
                    // Contar todas las respuestas directas al comentario padre
                    $parent_count = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", ["THREAD" => $parent_comment, "ARCHIVADO" => 0]);
                    $database->update(
                        "TBL_CUSTOM_BLOGUI_COMENTARIO",
                        ["TOTAL_RESPUESTAS" => $parent_count],
                        ["ID" => $parent_comment]
                    );
                    
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => $database->error()[2]];
                        print_r(json_encode($response));
                        die();
                    }
                    
                    $current_thread = $parent_comment;
                } else {
                    // Si no hay más padres, salir del bucle
                    break;
                }
            }
            
            // Actualizar el contador del comentario padre inmediato
            $comentario_padre = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", 
                ["TOTAL_RESPUESTAS"], 
                ["ID" => $comentario_existente["THREAD"], "ARCHIVADO" => 0]
            );
            
            if ($comentario_padre && $comentario_padre["TOTAL_RESPUESTAS"] > 0) {
                $nuevo_total = $comentario_padre["TOTAL_RESPUESTAS"] - 1;
                
                $database->update(
                    "TBL_CUSTOM_BLOGUI_COMENTARIO",
                    ["TOTAL_RESPUESTAS" => $nuevo_total],
                    ["ID" => $comentario_existente["THREAD"]]
                );
                
                if ($database->error()[1] > 0) {
                    $response = ["response" => "error", "message" => $database->error()[2]];
                    print_r(json_encode($response));
                    die();
                }
            }
        }

        // Función recursiva para archivar todo el árbol de comentarios
        function archivarComentarioYRespuestas($database, $comentario_id) {
            // Archivar el comentario actual
            $database->update(
                "TBL_CUSTOM_BLOGUI_COMENTARIO",
                ["ARCHIVADO" => 1],
                ["ID" => $comentario_id]
            );
            
            // Obtener todas las respuestas directas a este comentario
            $respuestas = $database->select(
                "TBL_CUSTOM_BLOGUI_COMENTARIO",
                ["ID"],
                ["THREAD" => $comentario_id, "ARCHIVADO" => 0]
            );
            
            // Recursivamente archivar cada respuesta y sus sub-respuestas
            foreach ($respuestas as $respuesta) {
                archivarComentarioYRespuestas($database, $respuesta["ID"]);
            }
        }
        
        // Archivar recursivamente todo el árbol de comentarios
        archivarComentarioYRespuestas($database, $_REQUEST["id"]);

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $count = $database->count("TBL_CUSTOM_BLOGUI_COMENTARIO", "*", ["ID_ARTICULO" => $comentario_existente["ID_ARTICULO"], "ARCHIVADO" => 0]);
        $database->update(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["COMENTARIOS" => $count],
            ["ID" => $comentario_existente["ID_ARTICULO"]]
        );

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        // Función recursiva para limpiar notificaciones de todo el árbol
        function limpiarNotificacionesRecursivo($database, $comentario_id) {
            // Limpiar notificaciones del comentario actual
            limpiarNotificacionesComentario($database, $comentario_id);
            
            // Obtener todas las respuestas directas a este comentario
            $respuestas = $database->select(
                "TBL_CUSTOM_BLOGUI_COMENTARIO",
                ["ID"],
                ["THREAD" => $comentario_id, "ARCHIVADO" => 0]
            );
            
            // Recursivamente limpiar notificaciones de cada respuesta
            foreach ($respuestas as $respuesta) {
                limpiarNotificacionesRecursivo($database, $respuesta["ID"]);
            }
        }
        
        // Limpiar notificaciones de todo el árbol de comentarios
        limpiarNotificacionesRecursivo($database, $_REQUEST["id"]);
        
        $response = ["response" => "success", "message" => "Comentario eliminado de manera correcta", "data" => "comentario eliminado"];
    });

    print_r(json_encode($response));
    die();
}, $entidad . 'eliminar_comentarios_articulo');

// =========================== Servicio para dar like a un comentario ===========================
$router->map('POST', "$entidad/comentario/like", function () {
    global $INSTANCIA, $database, $blogui_comment_like, $response;
    $json = file_get_contents("php://input");
    $blogui_comment_like = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_comment_like, $response;

        // VALIDACIÓN DE BLOQUEO
        $author_id = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "AUTHOR", ["ID" => $blogui_comment_like->id_comentario]);
        
        // Verificar si hay un bloqueo bidireccional
        $bloqueo_existe = $database->has("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
            "OR" => [
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $blogui_comment_like->id_usuario,
                    "ID_USUARIO_BLOQUEADO" => $author_id,
                    "ARCHIVADO" => 0
                ],
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $author_id,
                    "ID_USUARIO_BLOQUEADO" => $blogui_comment_like->id_usuario,
                    "ARCHIVADO" => 0
                ]
            ]
        ]);

        if ($bloqueo_existe) {
            $response = ["response" => "error", "message" => "No puedes dar like a este comentario. El usuario está bloqueado."];
            print_r(json_encode($response));
            die();
        }

        $get_like = new GetByDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
        $get_like->where = ["ID_USUARIO" => $blogui_comment_like->id_usuario, "ID_ARTICULO" => $blogui_comment_like->id_articulo, "ID_COMMENT" => $blogui_comment_like->id_comentario];
        $response = $get_like->execute();

        // Verificamos si ya existe una notificación para el usuario que recibe el like
        $notificacion = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_comment_like->id_usuario,
                                        "TIPO" => "like-comment",
                                        "ID_ARTICLE" => $blogui_comment_like->id_articulo,
                                        "ID_COMMENT" => $blogui_comment_like->id_comentario,
                                    ]
        );

        // Si no existe la notificación, la creamos
        if(!$notificacion) 
        {
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                            [
                                "ID_USUARIO" => $author_id,
                                "FROM_USER" => $blogui_comment_like->id_usuario,
                                "TIPO" => "like-comment",
                                "NUEVA" => 1,
                                "ID_ARTICLE" => $blogui_comment_like->id_articulo,
                                "ID_COMMENT" => $blogui_comment_like ->id_comentario,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
            );
        }

        // Si ya existe el like 
        if (isset($response["data"])) {

            // Si esta activa
            if ($response["data"]["ARCHIVADO"] == 0) {
                $response = ["response" => "error", "message" => "Ya existe like en el comentario"];
                print_r(json_encode($response));
                die();
            }

            // Si existe la notificación pero archivada, la reactivamos
            $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "ARCHIVADO" => 0,
                    "NUEVA" => 1,
                    "VISTO" => 0
                ],
                [
                    "ID_USUARIO" => $author_id,
                    "FROM_USER" => $blogui_comment_like->id_usuario,
                    "TIPO" => "like-comment",
                    "ID_ARTICLE" => $blogui_comment_like->id_articulo,
                    "ID_COMMENT" => $blogui_comment_like ->id_comentario
                ]   
            );

            // Reactivar like en comentario
            $database->update(
                "TBL_CUSTOM_BLOGUI_LIKE",
                [
                    "ARCHIVADO" => 0
                ],

                ["ID_USUARIO" => $blogui_comment_like->id_usuario, "ID_ARTICULO" => $blogui_comment_like->id_articulo, "ID_COMMENT" => $blogui_comment_like->id_comentario]
            );
        } else {
            // Crear nuevo like para el comentario
            $data[] = $database->insert("TBL_CUSTOM_BLOGUI_LIKE", [
                "ID_USUARIO" => $blogui_comment_like->id_usuario,
                "ID_ARTICULO" => $blogui_comment_like->id_articulo,
                "ID_COMMENT" => $blogui_comment_like->id_comentario
            ]);
        }
        $count = $database->count("TBL_CUSTOM_BLOGUI_LIKE", "*", ["ID_ARTICULO" => $blogui_comment_like->id_articulo, "ID_COMMENT" => $blogui_comment_like->id_comentario, "ARCHIVADO" => 0]);
        $database->update(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            ["LIKES" => $count],
            ["ID" => $blogui_comment_like->id_comentario]
        );
        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $response = ["response" => "success", "message" => "Se creó like en el comentario de manera correcta", "data" => ["like" => true, "count" => $count]];
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'like_comentario');

// =========================== Servicio para quitar like a un comentario ===========================
$router->map('PUT', "$entidad/comentario/quitarlike", function () {
    global $INSTANCIA, $database, $blogui_like, $response;
    $json = file_get_contents("php://input");
    $blogui_like = json_decode($json);

    $database->action(function () {
        global $INSTANCIA, $database, $blogui_like, $response;

        // VALIDACIÓN DE BLOQUEO
        $author_id = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO", "AUTHOR", ["ID" => $blogui_like->id_comentario]);
        
        // Verificar si hay un bloqueo bidireccional
        $bloqueo_existe = $database->has("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
            "OR" => [
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $blogui_like->id_usuario,
                    "ID_USUARIO_BLOQUEADO" => $author_id,
                    "ARCHIVADO" => 0
                ],
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $author_id,
                    "ID_USUARIO_BLOQUEADO" => $blogui_like->id_usuario,
                    "ARCHIVADO" => 0
                ]
            ]
        ]);

        if ($bloqueo_existe) {
            $response = ["response" => "error", "message" => "No puedes quitar like a este comentario. El usuario está bloqueado."];
            print_r(json_encode($response));
            die();
        }

        $get_like = new GetByDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
        $get_like->where = ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => $blogui_like->id_comentario];
        $response = $get_like->execute();

        // Verificamos si ya existe una notificación para el usuario que recibe el like
        $notificacion = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_like->id_usuario,
                                        "TIPO" => "like-comment",
                                        "ID_ARTICLE" => $blogui_like->id_articulo,
                                        "ID_COMMENT" => $blogui_like->id_comentario
                                    ]
        );

        // Si ya existe el like
        if (isset($response["data"])) {

            // Si esta archivado
            if ($response["data"]["ARCHIVADO"] == 1) {
                $response = ["response" => "error", "message" => "No existe el like en el comentario"];
                print_r(json_encode($response));
                die();
            }

            // Archivar la notificación correspondiente
            if ($notificacion)
            {
                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                    [
                                        "ARCHIVADO" => 1,
                                        "NUEVA" => 0,
                                        "VISTO" => 0
                                    ],
                                    [
                                        "ID_USUARIO" => $author_id,
                                        "FROM_USER" => $blogui_like->id_usuario,
                                        "TIPO" => "like-comment",
                                        "ID_ARTICLE" => $blogui_like->id_articulo,
                                        "ID_COMMENT" => $blogui_like->id_comentario
                                    ]   
                );
            }

            // Archivar like
            $database->update(
                "TBL_CUSTOM_BLOGUI_LIKE",
                [
                    "ARCHIVADO" => 1
                ],

                ["ID_USUARIO" => $blogui_like->id_usuario, "ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => $blogui_like->id_comentario]
            );
            $count = $database->count("TBL_CUSTOM_BLOGUI_LIKE", "*", ["ID_ARTICULO" => $blogui_like->id_articulo, "ID_COMMENT" => $blogui_like->id_comentario, "ARCHIVADO" => 0]);
            $database->update(
                "TBL_CUSTOM_BLOGUI_COMENTARIO",
                [
                    "LIKES" => $count
                ],
                [
                    "ID" => $blogui_like->id_comentario
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }

            $response = ["response" => "success", "message" => "Se quito like del comentario de manera correcta", "data" => ["like" => false, "count" => $count]];
        }
    });
    print_r(json_encode($response));
    die();
}, $entidad . 'quitarlike_comentario');


// =========================== Servicio para verificar like en un comentario ===========================
$router->map('GET', "$entidad/comentario/usuariolikes/", function () {
    global $response;
    $get_like = new GetDBOperation("TBL_CUSTOM_BLOGUI_LIKE");
    // cuando se revisa el like
    if (isset($_REQUEST["id_articulo"]) && isset($_REQUEST["id_usuario"]) && isset($_REQUEST["id_comentario"])) {
        $get_like->where = ["ID_ARTICULO" => $_REQUEST["id_articulo"], "ID_COMMENT" => $_REQUEST["id_comentario"], "ID_USUARIO" => $_REQUEST["id_usuario"], "ARCHIVADO" => 0];
        $response = $get_like->execute();
        if (!isset($response["data"])) {
            $response = ["response" => "error", "message" => "No existe like de usuario al comentario", "like" => false];
        } else {
            $response = ["response" => "success", "message" => "Existe like de usuario al comentario", "like" => true];
        }
    } else {
        $response = ["response" => "error", "message" => "Parametros faltantes, asegurese de enviar id_articulo, id_usuario, id_comentario"];
    }
    print_r(json_encode($response));
    die();
}, $entidad . "get_like_comentario");


// =========================== Servicio para obtener respuestas de un comentario específico ===========================
$router->map('GET', "$entidad/comentario/respuestas/", function () {
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $response = null;
    $usuario_actual = isset($_REQUEST["usuario_actual"]) ? (int)$_REQUEST["usuario_actual"] : 0;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$response, &$usuario_actual)
    {
        if(!isset($_REQUEST["thread_id"]))
        {
            $codigo_error = "ERR-000000000 | Falta parámetro thread_id";
            $mensaje_error = "El endpoint requiere el parámetro thread_id para obtener las respuestas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $thread_id = (int)$_REQUEST["thread_id"];

        // Verificar que el comentario padre existe
        $comentario_padre = $database->get("TBL_CUSTOM_BLOGUI_COMENTARIO",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO"
            ],
            [
                "TBL_CUSTOM_BLOGUI_COMENTARIO.ID" => $thread_id,
                "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0
            ]
        );

        if(!$comentario_padre)
        {
            $codigo_error = "ERR-000000000 | Comentario padre no encontrado";
            $mensaje_error = "No existe un comentario con el ID especificado o está archivado/oculto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener todas las respuestas del comentario padre con información de bloqueos
        if ($usuario_actual > 0) {
            // Usar query SQL para incluir información de bloqueos (pero mostrar todas las respuestas)
            $respuestas = $database->query(
                "SELECT 
                    c.AUTHOR,
                    c.ID,
                    c.ID_ARTICULO,
                    c.CONTENIDO,
                    c.FECHA_CREACION,
                    c.THREAD,
                    u.USUARIO,
                    u.FOTO_PERFIL,
                    u.NOMBRE,
                    c.TOTAL_RESPUESTAS,
                    c.LIKES,
                    c.EXTRACTO,
                    u.INSIGNIA,
                    u.VERIFICADO,
                    c.FECHA_MODIFICACION,
                    c.FECHA_EDICION,
                CASE 
                    WHEN c.AUTHOR != :usuario_actual AND (b1.ID IS NOT NULL OR b2.ID IS NOT NULL) THEN 1 
                    ELSE 0 
                END as BLOQUEADO
                FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
                INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID
                LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                    b1.ID_USUARIO_QUE_BLOQUEA = :usuario_actual 
                    AND b1.ID_USUARIO_BLOQUEADO = c.AUTHOR 
                    AND b1.ARCHIVADO = 0
                )
                LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                    b2.ID_USUARIO_QUE_BLOQUEA = c.AUTHOR 
                    AND b2.ID_USUARIO_BLOQUEADO = :usuario_actual 
                    AND b2.ARCHIVADO = 0
                )
                WHERE 
                    c.THREAD = :thread_id
                    AND c.ARCHIVADO = 0
                    AND c.OCULTO = 0
                ORDER BY c.FECHA_CREACION ASC",
                [
                    ":usuario_actual" => $usuario_actual,
                    ":thread_id" => $thread_id
                ]
            )->fetchAll();
        } else {
            // Sin usuario autenticado, usar consulta normal
            $respuestas = $database->select("TBL_CUSTOM_BLOGUI_COMENTARIO",
                [
                    "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR" => "ID"]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.AUTHOR",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ID_ARTICULO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.CONTENIDO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.TOTAL_RESPUESTAS",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.EXTRACTO",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
                    "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_MODIFICACION",
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_EDICION"
                ],
                [
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.THREAD" => $thread_id,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.OCULTO" => 0,
                    "ORDER" => ["TBL_CUSTOM_BLOGUI_COMENTARIO.FECHA_CREACION" => "ASC"]
                ]
            );
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Función para descifrar emojis
        function descifrarEmojis($texto) {
            return preg_replace_callback(
                '/\[EMOJI:(.*?)\]/',
                function($match) {
                    return base64_decode($match[1]);
                },
                $texto
            );
        }

        // Procesar respuestas y descifrar emojis
        foreach ($respuestas as &$respuesta) {
            if (isset($respuesta["CONTENIDO"])) {
                $respuesta["CONTENIDO"] = descifrarEmojis($respuesta["CONTENIDO"]);
            }
            if (isset($respuesta["EXTRACTO"])) {
                $respuesta["EXTRACTO"] = descifrarEmojis($respuesta["EXTRACTO"]);
            }
            
            // Si la respuesta es de un usuario bloqueado, modificar información
            if (isset($respuesta["BLOQUEADO"]) && $respuesta["BLOQUEADO"] == 1) {
                $respuesta["NOMBRE"] = "Usuario bloqueado";
                $respuesta["USUARIO"] = "usuario_bloqueado";
                $respuesta["FOTO_PERFIL"] = null;
                $respuesta["INSIGNIA"] = null;
                $respuesta["VERIFICADO"] = 0;
            }
        }

        $response = [
            "response" => "success",
            "data" => $respuestas
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        print_r(json_encode($response));
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/comentario/respuestas/",
                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                    "USUARIO_INCIDENCIA" => "SISTEMA"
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
                "title" =>  "No se pudieron obtener las respuestas",
                "message" => "No se pudieron obtener las respuestas <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudieron obtener las respuestas",
                "message" => "No se pudieron obtener las respuestas. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        
        print_r(json_encode($response));
    }
    die();
}, $entidad . "obtener_respuestas_comentario");

//servicio para validar si el usuario esta bloqueado
$get_usuarios_bloqueados = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
$get_usuarios_bloqueados->columns = "TBL_CUSTOM_BLOGUI_USUARIOS.BLOQUEADO";
$get_usuarios_bloqueados->where = [
    "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL" => $_REQUEST["email"],
    "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0
];


$router->map('GET', "$entidad/usuario_bloqueado/", function () {
    global $get_usuarios_bloqueados;


    $response = $get_usuarios_bloqueados->execute();
    print_r(json_encode($response));
    die();
}, $entidad . "get_usuarios_bloqueados");

//Get bloguis guardados de un usuario
$router->map('GET', "$entidad/guardados", function () {
    global $database;
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO");

    $get_articulo_blogui->join = [
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"], 
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"]
    ];
    
    $get_articulo_blogui->columns = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID", "FECHA_PUBLICACION", "TITULO", "DESCRIPCION", "CONTENIDO", "AUTHOR", 
        "STATUS", "ASISTIDO_IA", "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION", 
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION", "ETIQUETAS", "USUARIO", 
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)", "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
        "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)", "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
        "TIEMPO_LECTURA", "COMENTARIOS", "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO.ARCHIVADO", 
        "LIKES", "VISTAS", "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR", "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA", "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO", "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO"
    ];
    
    $get_articulo_blogui->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO.AUTOR" => (int)$_REQUEST["id"],

        "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,

        "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,

        "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO.FECHA_MODIFICACION" => "DESC"]
    ];

    $response = $get_articulo_blogui->execute();

    if ($response["response"] === "success" && !empty($response["data"])) {

        $autores_ids = array_unique(array_column($response["data"], 'AUTHOR'));

        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );

        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }

        foreach ($response["data"] as &$articulo) {
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad . 'get_guardados');

//Comprobar blogui guardado por un usuario
$router->map('GET', "$entidad/guardado", function () {
    header('Content-Type: application/json'); // Asegura respuesta en JSON

    $get_guardado = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO");

    $get_guardado->columns = ["ID", "AUTOR", "ID_ARTICULO", "ARCHIVADO"];
    $get_guardado->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO.AUTOR" => $_REQUEST["autor"],
        "TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO.ID_ARTICULO" => $_REQUEST["id"]
    ];

    $response = $get_guardado->execute();

    $resultado = [
        "guardado" => 0 // valor por defecto: no está guardado
    ];

    if (
        $response["response"] === "success" &&
        isset($response["data"][0]) &&
        $response["data"][0]["ARCHIVADO"] == 0
    ) {
        $resultado["guardado"] = 1;
    }
    echo json_encode($resultado);
    die();
}, $entidad . 'get_blogui_guardado');

// ============================== Guardar blogui
$router->map('POST', "$entidad/guardar/", function () {
    global   $database, $INSTANCIA, $articulo_blogui, $response, $tags;
    $json = file_get_contents("php://input");
    $articulo_blogui = json_decode($json);
    //print_r($articulo_blogui);  
    //print_r($articulo_blogui->idarticulo);


    $database->action(function ($database) {
        global $articulo_blogui, $categoria, $response;
        $categoria = $articulo_blogui->categoria;
        //Se hace un get para verificar que el guardado no existia previamente
        $get_save = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO");
        $get_save->where = ["ID_ARTICULO" => $articulo_blogui->idarticulo, "AUTOR" => $articulo_blogui->autor];
        $res = $get_save->execute();

        //Si  existia, solamente se actualiza el estado de archivado a 0
        if (isset($res["data"])) {

            global $columns;
            // default borrador
            $columns = [
                "ARCHIVADO" => 0,
            ];
            $data = $database->update(
                'TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO',
                $columns,
                ["ID_ARTICULO" => $articulo_blogui->idarticulo, "AUTOR" => $articulo_blogui->autor]
            );
            //print_r($data["data"]);  
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }
            $response = ["response" => "success", "data" => $data->rowCount()];

            //Si no existia, se hace la insercion del nuevo guardado
        } else {

            $columns = [
                "AUTOR" => $articulo_blogui->autor,
                "ID_ARTICULO" => $articulo_blogui->idarticulo
            ];

            $database->insert("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO", $columns);

            if ($database->error()[1] > 0) {
                http_response_code(500);
                $response = ["response" => "error", "error" => "Error al guardar el blogui"];
                return false;
            }
            $response = ["response" => "success", "message" => "Se guardo el blogui", "data" => $articulo_blogui];
        }
        return true;
    });

    print_r(json_encode($response));
}, $entidad . "guardar_blogui");

// Actualizar Articulo
$router->map('PUT', "$entidad/guardado", function () {
    global   $database, $INSTANCIA, $articulo_blogui, $response;
    $json = file_get_contents("php://input");
    $articulo_blogui = json_decode($json);
    //print("HOLA");
    //print($_REQUEST["id"]);
    //print($_REQUEST["autor"]);


    $database->action(function ($database) {
        global $articulo_blogui, $response, $columns;
        // default borrador
        $columns = [
            "ARCHIVADO" => 1,
        ];
        $data = $database->update(
            'TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO',
            $columns,
            ["ID_ARTICULO" => $_REQUEST['id'], "AUTOR" => $_REQUEST["autor"]]
        );
        //print_r($data);
        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }
        $response = ["response" => "success", "data" => $data->rowCount()];
    });
    print_r(json_encode($response));
    die();
}, $entidad . "archivar_guardado");



// ============================== Get articulos por busqueda
function normalizarTag($tag) {
    $tag = str_replace('#', '', $tag);
    $tag = trim($tag);
    $tag = mb_strtolower($tag, 'UTF-8');
    
    $acentos = array(
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N'
    );
    return strtr($tag, $acentos);
}

function limpiarNotificacionesComentario(Medoo $db, int $commentId, ?string $tipoEspecifico = null): bool {
    try {
        $condiciones = ["ID_COMMENT" => $commentId, "ARCHIVADO" => 0];
        
        // Si se especifica un tipo, solo archivar notificaciones de ese tipo
        if ($tipoEspecifico !== null) {
            $condiciones["TIPO"] = $tipoEspecifico;
        }
        
        // Archivar notificaciones relacionadas con este comentario específico
        $db->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ["ARCHIVADO" => 1], $condiciones);
        
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function limpiarNotificacionesArticulo(Medoo $db, int $articleId, ?string $tipoEspecifico = null): bool {
    try {
        $condiciones = ["ID_ARTICLE" => $articleId, "ARCHIVADO" => 0];
        
        // Si se especifica un tipo, solo archivar notificaciones de ese tipo
        if ($tipoEspecifico !== null) {
            $condiciones["TIPO"] = $tipoEspecifico;
        }
        
        // Archivar notificaciones relacionadas con este artículo específico
        $db->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ["ARCHIVADO" => 1], $condiciones);
        
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// ================ FUNCIÓN PARA FILTRAR USUARIOS BLOQUEADOS =================
function filtrarUsuariosBloqueados(Medoo $database, array $usuarios, int $usuario_actual): array {
    if (empty($usuarios) || $usuario_actual <= 0) {
        return $usuarios;
    }
    
    // Obtener IDs de usuarios bloqueados en una sola consulta
    $usuarios_bloqueados = $database->select(
        "TBL_CUSTOM_BLOGUI_BLOQUEOS",
        ["ID_USUARIO_QUE_BLOQUEA", "ID_USUARIO_BLOQUEADO"],
        [
            "OR" => [
                "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
                "ID_USUARIO_BLOQUEADO" => $usuario_actual
            ],
            "ARCHIVADO" => 0
        ]
    );
    
    // Crear array de IDs bloqueados
    $ids_bloqueados = [];
    foreach ($usuarios_bloqueados as $bloqueo) {
        if ($bloqueo["ID_USUARIO_QUE_BLOQUEA"] == $usuario_actual) {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_BLOQUEADO"];
        } else {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_QUE_BLOQUEA"];
        }
    }
    
    // Filtrar usuarios bloqueados
    $resultado = array_filter($usuarios, function($usuario) use ($ids_bloqueados) {
        return !in_array($usuario["ID"], $ids_bloqueados);
    });
    
    return $resultado;
}

// ================ FUNCIÓN PARA FILTRAR ARTÍCULOS DE USUARIOS BLOQUEADOS =================
function filtrarArticulosBloqueados(Medoo $database, array $articulos, int $usuario_actual): array {
    if (empty($articulos) || $usuario_actual <= 0) {
        return $articulos;
    }
    
    // Obtener IDs de usuarios bloqueados en una sola consulta
    $usuarios_bloqueados = $database->select(
        "TBL_CUSTOM_BLOGUI_BLOQUEOS",
        ["ID_USUARIO_QUE_BLOQUEA", "ID_USUARIO_BLOQUEADO"],
        [
            "OR" => [
                "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
                "ID_USUARIO_BLOQUEADO" => $usuario_actual
            ],
            "ARCHIVADO" => 0
        ]
    );
    
    // Crear array de IDs bloqueados
    $ids_bloqueados = [];
    foreach ($usuarios_bloqueados as $bloqueo) {
        if ($bloqueo["ID_USUARIO_QUE_BLOQUEA"] == $usuario_actual) {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_BLOQUEADO"];
        } else {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_QUE_BLOQUEA"];
        }
    }
    
    // Filtrar artículos de usuarios bloqueados
    $filtrados = array_filter($articulos, function($articulo) use ($ids_bloqueados) {
        $author_id = isset($articulo["AUTHOR_ID"]) ? $articulo["AUTHOR_ID"] : $articulo["AUTHOR"];
        return !in_array($author_id, $ids_bloqueados);
    });
    
    return array_values($filtrados);
}

// ================ FUNCIÓN PARA ARCHIVAR GUARDADOS BIDIRECCIONAL =================
function archivarGuardadosBidireccional(Medoo $database, int $instanciaId, int $usuarioBloqueador, int $usuarioBloqueado): bool {
    try {
        // Obtener IDs de artículos publicados de ambos usuarios
        $articulosUsuarioBloqueador = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", [
            "AUTHOR" => $usuarioBloqueador,
            "STATUS" => 1,
            "ARCHIVADO" => 0
        ]);
        
        $articulosUsuarioBloqueado = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", [
            "AUTHOR" => $usuarioBloqueado,
            "STATUS" => 1,
            "ARCHIVADO" => 0
        ]);
        
        if (empty($articulosUsuarioBloqueador) && empty($articulosUsuarioBloqueado)) {
            return true;
        }
        
        $total_archivados = 0;
        
        // 1. Archivar highlights: usuario bloqueador -> artículos del bloqueado
        if (!empty($articulosUsuarioBloqueado)) {
            $resultado1 = $database->update("TBL_CUSTOM_BLOGUI_HIGHLIGHTS", 
                ["ARCHIVADO" => 1], 
                [
                    "ID_USUARIO" => $usuarioBloqueador,
                    "ID_ARTICULO" => $articulosUsuarioBloqueado,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado1->rowCount();
        }
        
        // 2. Archivar highlights: usuario bloqueado -> artículos del bloqueador
        if (!empty($articulosUsuarioBloqueador)) {
            $resultado2 = $database->update("TBL_CUSTOM_BLOGUI_HIGHLIGHTS", 
                ["ARCHIVADO" => 1], 
                [
                    "ID_USUARIO" => $usuarioBloqueado,
                    "ID_ARTICULO" => $articulosUsuarioBloqueador,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado2->rowCount();
        }
        
        // 3. Archivar bookmarks: usuario bloqueador -> artículos del bloqueado
        if (!empty($articulosUsuarioBloqueado)) {
            $resultado3 = $database->update("TBL_CUSTOM_BLOGUI_BOOKMARK", 
                ["ARCHIVADO" => 1], 
                [
                    "ID_USUARIO" => $usuarioBloqueador,
                    "ID_ARTICULO" => $articulosUsuarioBloqueado,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado3->rowCount();
        }
        
        // 4. Archivar bookmarks: usuario bloqueado -> artículos del bloqueador
        if (!empty($articulosUsuarioBloqueador)) {
            $resultado4 = $database->update("TBL_CUSTOM_BLOGUI_BOOKMARK", 
                ["ARCHIVADO" => 1], 
                [
                    "ID_USUARIO" => $usuarioBloqueado,
                    "ID_ARTICULO" => $articulosUsuarioBloqueador,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado4->rowCount();
        }
        
        // 5. Archivar artículos guardados: usuario bloqueador -> artículos del bloqueado
        if (!empty($articulosUsuarioBloqueado)) {
            $resultado5 = $database->update("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO", 
                ["ARCHIVADO" => 1], 
                [
                    "AUTOR" => $usuarioBloqueador,
                    "ID_ARTICULO" => $articulosUsuarioBloqueado,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado5->rowCount();
        }
        
        // 6. Archivar artículos guardados: usuario bloqueado -> artículos del bloqueador
        if (!empty($articulosUsuarioBloqueador)) {
            $resultado6 = $database->update("TBL_CUSTOM_BLOGUI_ARTICULO_GUARDADO", 
                ["ARCHIVADO" => 1], 
                [
                    "AUTOR" => $usuarioBloqueado,
                    "ID_ARTICULO" => $articulosUsuarioBloqueador,
                    "ARCHIVADO" => 0
                ]
            );
            $total_archivados += $resultado6->rowCount();
        }
        return true;
        
    } catch (Exception $e) {
        error_log("Error en archivarGuardadosBidireccional: " . $e->getMessage());
        return false;
    }
}

// ================ ENDPOINT PARA VERIFICAR BLOQUEO MUTUO =================
$router->map('GET', "$entidad/verificar_bloqueo_mutuo/", function () {
    global $database, $response;
    
    $usuario_actual = intval($_REQUEST["usuario_actual"] ?? 0);
    $autor_articulo = intval($_REQUEST["autor_articulo"] ?? 0);
    
    if ($usuario_actual <= 0 || $autor_articulo <= 0) {
        $response = ["response" => "error", "message" => "Parámetros inválidos"];
        print_r(json_encode($response));
        return;
    }
    
    try {
        // Verificar bloqueo 1: usuario_actual bloquea a autor_articulo
        $bloqueo1 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
            "ID_USUARIO_BLOQUEADO" => $autor_articulo,
            "ARCHIVADO" => 0
        ]);
        
        // Verificar bloqueo 2: autor_articulo bloquea a usuario_actual
        $bloqueo2 = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", "*", [
            "ID_USUARIO_QUE_BLOQUEA" => $autor_articulo,
            "ID_USUARIO_BLOQUEADO" => $usuario_actual,
            "ARCHIVADO" => 0
        ]);
        
        $response = [
            "response" => "success",
            "bloqueado" => !empty($bloqueo1) || !empty($bloqueo2)
        ];
        
    } catch (Exception $e) {
        error_log("Error en verificar_bloqueo_mutuo: " . $e->getMessage());
        $response = ["response" => "error", "message" => "Error interno del servidor"];
    }
    
    print_r(json_encode($response));
}, $entidad . "_verificar_bloqueo_mutuo");

$router->map('GET', "$entidad/buscar", function () {
    global $database;
    
    // Validar que existe el parámetro de búsqueda
    if (!isset($_REQUEST["s"]) || empty($_REQUEST["s"])) {
        $response = [
            "response" => "error",
            "message" => "Parámetro de búsqueda requerido"
        ];
        print_r(json_encode($response));
        die();
    }
    
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    $get_autor = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
    $get_categoria = new GetDBOperation("TBL_CUSTOM_BLOGUI_CATEGORIA");
    $get_tags = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");

    //Query para los articulos
    /*
        $get_articulo_blogui->join=["[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA"=>"ID"],"[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR"=>"ID"]];
        $get_articulo_blogui->columns =  [ "TBL_CUSTOM_BLOGUI_ARTICULO.ID","TITULO","DESCRIPCION", "CONTENIDO","AUTHOR","STATUS","TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION","USUARIO","BIOGRAFIA","ETIQUETAS","TIEMPO_LECTURA","ID_CATEGORIA","COMENTARIOS","LIKES","VISTAS"];
        $get_articulo_blogui->where = [
            "OR" =>[
                 "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO[~]" => "%". $_REQUEST["s"]."%",
                 "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[~]" => "%". $_REQUEST["s"]."%" ,
                 "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS[~]" => "%". $_REQUEST["s"]."%" 
            ]
            , "LIMIT"=>3];*/

    $get_articulo_blogui->join = ["[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"], "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]];
    $get_articulo_blogui->columns =  [ // fecha edicion cambio
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID", "TITULO", "DESCRIPCION", "CONTENIDO", "AUTHOR", "STATUS", 
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION", "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION", "USUARIO", "BIOGRAFIA", "ETIQUETAS", "TIEMPO_LECTURA", 
        "ID_CATEGORIA", "COMENTARIOS", "LIKES", "VISTAS", "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL", 
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA", "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO", "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL", "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)"
    ];
    $get_articulo_blogui->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
        "OR" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[~]" => "%" . $_REQUEST["s"] . "%",
        ],
        "LIMIT" => 3
    ];

    // Configurar consulta de autores con foto de perfil
    $get_autor->columns = ["ID", "NOMBRE", "USUARIO", "FOTO_PERFIL", "BIOGRAFIA", "INSIGNIA", "VERIFICADO", "OFICIAL"];
    $get_autor->where = [
        "OR" => [
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[~]" => "%" . $_REQUEST["s"] . "%",
        ],
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO" => 1,
        "LIMIT" => 3
    ];

    // Configurar consulta de categorías
    $get_categoria->columns = ["ID", "NOMBRE"];
    $get_categoria->where = [
        "OR" => [
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE[~]" => "%" . $_REQUEST["s"] . "%",
        ],
        "LIMIT" => 3
    ];

    $get_tags->columns = ["ETIQUETAS"];
    $get_tags->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,      
        "OR" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS[~]" => "%" . $_REQUEST["s"] . "%",
        ],
        "LIMIT" => 6
    ];

    try {
        $resArticulos = $get_articulo_blogui->execute();
        $resAutores = $get_autor->execute();
        $resCategorias = $get_categoria->execute();
        $resTags = $get_tags->execute();
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error en la búsqueda: " . $e->getMessage()
        ];
        print_r(json_encode($response));
        die();
    }

    // Agregar conteo de seguidores a los autores
    if ($resAutores["response"] === "success" && !empty($resAutores["data"])) {
        try {
            $autores_ids = array_column($resAutores["data"], 'ID');
            
            if (!empty($autores_ids)) {
                $seguidores_query = $database->select(
                    "TBL_CUSTOM_BLOGUI_FOLLOWER",
                    [
                        "ID_USUARIO",
                        "total_seguidores" => $database->raw("COUNT(*)")
                    ],
                    [
                        "ID_USUARIO" => $autores_ids,
                        "ARCHIVADO" => 0,
                        "GROUP" => "ID_USUARIO"
                    ]
                );
                
                $seguidores_map = [];
                foreach ($seguidores_query as $seguidor) {
                    $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
                }
                
                foreach ($resAutores["data"] as &$autor) {
                    $autor["SEGUIDORES"] = $seguidores_map[$autor["ID"]] ?? 0;
                }
            }
        } catch (Exception $e) {
            // Si hay error al obtener seguidores, continuar sin esa información
            foreach ($resAutores["data"] as &$autor) {
                $autor["SEGUIDORES"] = 0;
            }
        }
    }

    // Filtrar usuarios bloqueados si hay usuario_id
    if (isset($_REQUEST["usuario_id"]) && !empty($_REQUEST["usuario_id"])) {
        $usuario_actual = intval($_REQUEST["usuario_id"]);
        
        // Debug: Log del usuario actual
        error_log("DEBUG BUSCAR - usuario_actual: " . $usuario_actual);
        error_log("DEBUG BUSCAR - autores antes del filtro: " . count($resAutores["data"] ?? []));
        
        // Filtrar autores bloqueados
        if ($resAutores["response"] === "success" && !empty($resAutores["data"])) {
            $resAutores["data"] = filtrarUsuariosBloqueados($database, $resAutores["data"], $usuario_actual);
            error_log("DEBUG BUSCAR - autores después del filtro: " . count($resAutores["data"]));
        }
    }

    // Filtrar artículos de usuarios bloqueados si hay usuario_id
    if (isset($_REQUEST["usuario_id"]) && !empty($_REQUEST["usuario_id"])) {
        $usuario_actual = intval($_REQUEST["usuario_id"]);
        
        // Obtener IDs de usuarios bloqueados para filtrar artículos
        $usuarios_bloqueados = $database->select(
            "TBL_CUSTOM_BLOGUI_BLOQUEOS",
            ["ID_USUARIO_QUE_BLOQUEA", "ID_USUARIO_BLOQUEADO"],
            [
                "OR" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $usuario_actual,
                    "ID_USUARIO_BLOQUEADO" => $usuario_actual
                ],
                "ARCHIVADO" => 0
            ]
        );
        
        $ids_bloqueados = [];
        foreach ($usuarios_bloqueados as $bloqueo) {
            if ($bloqueo["ID_USUARIO_QUE_BLOQUEA"] == $usuario_actual) {
                $ids_bloqueados[] = $bloqueo["ID_USUARIO_BLOQUEADO"];
            } else {
                $ids_bloqueados[] = $bloqueo["ID_USUARIO_QUE_BLOQUEA"];
            }
        }
        
        // Filtrar artículos de autores bloqueados
        if ($resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
            $articulos_filtrados = [];
            
            foreach ($resArticulos["data"] as $articulo) {
                // Solo incluir si el autor no está bloqueado
                if (!in_array($articulo["AUTHOR"], $ids_bloqueados)) {
                    $articulos_filtrados[] = $articulo;
                }
            }
            
            $resArticulos["data"] = $articulos_filtrados;
        }
    }

    //procesa los tags y extrae tags individuales
    $tagsUnicos = [];
    $tagsNormalizados = [];
    
    // Normalizar el término de búsqueda del usuario
    $terminoBusqueda = normalizarTag($_REQUEST["s"]);
    
    foreach ($resTags["data"] as $articulo) {
        if (!empty($articulo["ETIQUETAS"])) {
            $tagsArticulo = explode(",", $articulo["ETIQUETAS"]);
            foreach ($tagsArticulo as $tag) {
                $tag = trim($tag);
                
                // Normalizar el tag usando la función auxiliar
                $tagNormalizado = normalizarTag($tag);
                
                // Comparar términos normalizados
                if (strpos($tagNormalizado, $terminoBusqueda) !== false) {
                    if (!isset($tagsNormalizados[$tagNormalizado])) {
                        $tagsNormalizados[$tagNormalizado] = $tag;
                        $tagsUnicos[] = $tag;
                    }
                }
            }
        }
    }

    $tagsFormateados = [];
    foreach ($tagsUnicos as $index => $tag) {
        $tagsFormateados[] = [
            "ID" => $index,
            "NOMBRE" => $tag
        ];
    }

    $response = [
        "response" => "success",
        "message" => "Búsqueda completada",
        "autores" => $resAutores["data"] ?? [],
        "articulos" => $resArticulos["data"] ?? [],
        "categorias" => $resCategorias["data"] ?? [],
        "tags" => $tagsFormateados
    ];

    print_r(json_encode($response));
    die();
}, $entidad . "buscar_articulo");


//================= GET ENDPOINT PARA BÚSQUEDA GENERAL DE ARTÍCULOS =================
$router->map('GET', "$entidad/buscar-general", function () {
    global $database;
    
    // Validar que existe el parámetro de búsqueda
    if (!isset($_REQUEST["s"]) || empty($_REQUEST["s"])) {
        $response = [
            "response" => "error",
            "message" => "Parámetro de búsqueda requerido"
        ];
        print_r(json_encode($response));
        die();
    }
    
    // Obtener usuario actual para filtrado de bloqueos
    $usuario_actual = intval($_REQUEST["usuario_id"] ?? 0);
    
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    
    // JOINs completos
    $get_articulo_blogui->join = [
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"]
    ];
    
    // Columnas completas
    $get_articulo_blogui->columns = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
        "TITULO",
        "DESCRIPCION", 
        "CONTENIDO",
        "AUTHOR",
        "STATUS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
        "USUARIO",
        "BIOGRAFIA",
        "VISTAS",
        "LIKES",
        "COMENTARIOS",
        "FECHA_PUBLICACION",
        "TIEMPO_LECTURA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
        "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
        "ETIQUETAS",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
        "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO"
    ];
    
    // Búsqueda en título, descripción, contenido y etiquetas
    $get_articulo_blogui->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
        "OR" => [
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ETIQUETAS[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE[~]" => "%" . $_REQUEST["s"] . "%",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO[~]" => "%" . $_REQUEST["s"] . "%"
        ],
        "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
    ];
    
    $resArticulos = $get_articulo_blogui->execute();
    
    // Filtrar artículos de autores bloqueados
    if ($usuario_actual > 0 && $resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
        $resArticulos["data"] = filtrarArticulosBloqueados($database, $resArticulos["data"], $usuario_actual);
    }
    
    // === Agregar cantidad de seguidores de cada autor ===
    if ($resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
        $autores_ids = array_unique(array_column($resArticulos["data"], 'AUTHOR'));
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        
        foreach ($resArticulos["data"] as &$articulo) {
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;
        }
    }

    $response = [
        "response" => "success",
        "message" => "Búsqueda general completada",
        "data" => $resArticulos["data"] ?? [],
        "total" => count($resArticulos["data"] ?? [])
    ];

    print_r(json_encode($response));
    die();
}, $entidad . "buscar_general_articulos");


//================= GET ENDPOINT PARA FILTRAR BLOGUIS POR TAG =================
$router->map('GET', "$entidad/articulos-por-tag", function () {
    global $database;
    
    // Obtener usuario actual para filtrado de bloqueos
    $usuario_actual = intval($_REQUEST["usuario_id"] ?? 0);

    $source = $_REQUEST['source'] ?? '';
    
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO");
    
    // JOINs completos - igual que el endpoint /articulo/all
    $get_articulo_blogui->join = [
        "[><]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"],
        "[><]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["ID_COLOR" => "ID"]
    ];
    
    // Columnas completas - igual que el endpoint /articulo/all
    $get_articulo_blogui->columns = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
        "TITULO",
        "DESCRIPCION", 
        "CONTENIDO",
        "AUTHOR",
        "STATUS",
        "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION",
        "USUARIO",
        "BIOGRAFIA",
        "VISTAS",
        "LIKES",
        "COMENTARIOS",
        "FECHA_PUBLICACION",
        "FECHA_EDICION", //fecha edicion cambio
        "TIEMPO_LECTURA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
        "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
        "ETIQUETAS",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
        "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
        "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
        "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO",
        "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO",
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD",
        "TBL_CUSTOM_BLOGUI_ARTICULO.URL_TOKEN"
    ];
    
    // Conditions WHERE - obtener todos los artículos y filtrar después
    $get_articulo_blogui->where = [
        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
        "STATUS" => 1,
        "TBL_CUSTOM_BLOGUI_ARTICULO.BLOQUEADO" => 0,
        "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,
        "ORDER" => ["FECHA_PUBLICACION" => "DESC"]
    ];
    
    $resArticulos = $get_articulo_blogui->execute();
    
    if ($resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
        $tagBuscado = normalizarTag($_REQUEST["tag"]);
        
        $articulosFiltrados = [];
        foreach ($resArticulos["data"] as $articulo) {
            if (!empty($articulo["ETIQUETAS"])) {
                $tagsArticulo = explode(",", $articulo["ETIQUETAS"]);
                $contieneTag = false;
                foreach ($tagsArticulo as $tag) {
                    $tag = trim($tag);
                    $tagNormalizado = normalizarTag($tag);
                    
                    // Permitir coincidencias exactas y parciales para mayor flexibilidad
                    if ($tagNormalizado === $tagBuscado || strpos($tagNormalizado, $tagBuscado) !== false) {
                        $contieneTag = true;
                        break;
                    }
                }
                if ($contieneTag) {
                    $articulosFiltrados[] = $articulo;
                }
            }
        }
        $resArticulos["data"] = $articulosFiltrados;
    }
    
    if (
        $source === 'challenge' &&
        $resArticulos["response"] === "success" &&
        !empty($resArticulos["data"])
    ) {

        // IDs de artículos actuales
        $ids_articulos = array_column($resArticulos["data"], 'ID');

        // publicaciones válidas en challenge (no archivadas)
        $publicaciones = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            ["ID_BLOGUI"],
            [
                "AND" => [
                    "ID_BLOGUI" => $ids_articulos,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if (!$publicaciones) {
            // ninguno está inscrito → vaciar resultado
            $resArticulos["data"] = [];
        } else {

            $ids_blogui_validos = array_column($publicaciones, 'ID_BLOGUI');

            // filtrar artículos NO inscritos
            $resArticulos["data"] = array_values(
                array_filter($resArticulos["data"], function ($articulo) use ($ids_blogui_validos) {
                    return in_array($articulo['ID'], $ids_blogui_validos, true);
                })
            );
        }
    }

    // Filtrar artículos de autores bloqueados
    if ($usuario_actual > 0 && $resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
        $resArticulos["data"] = filtrarArticulosBloqueados($database, $resArticulos["data"], $usuario_actual);
    }

    // === Agregar cantidad de seguidores de cada autor ===
    if ($resArticulos["response"] === "success" && !empty($resArticulos["data"])) {
        $autores_ids = array_unique(array_column($resArticulos["data"], 'AUTHOR'));
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        foreach ($resArticulos["data"] as $key => &$articulo) {
            $articulo["SEGUIDORES"] = $seguidores_map[$articulo["AUTHOR"]] ?? 0;
        }
    }
    
    print_r(json_encode($resArticulos["data"]));
    die();
}, $entidad . "articulos_por_tag");

// ================ EMAIL BIENVENIDA BLOGUI =================

$router->map('POST', "$entidad/email_bienvenida/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    $response = ['response' => 'success', "message" => "Se ha enviado correctamente el email"];
    $json = file_get_contents("php://input");

    $mailjet_key = "MailjetTemplateId";
    $template = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => $mailjet_key]);
    /*
		$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
		
		$data_template['info'] = json_decode($data_template['VALUE'], true);
		
		if(is_null($data_template['info'])) {
			$response['response'] = 'error';
			$response['message'] = 'No se encontró el template en las configuraciones';
			print_r(json_encode($response));
			die();
		}
		// envio de email
		$additional_variables = ["name"=>$_REQUEST["nombre"]];
        */

    $correo = $_REQUEST['correo'];
    $nombre = $_REQUEST['nombre'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "blogui.com",
                ],
                'To' => [
                    [
                        'Email' => $correo,
                    ]
                ],
                'TemplateID' => 6283691,
                'TemplateLanguage' => true,
                'Subject' => '¡Bienvenido a blogui.com!',
                'Variables' => ['name' => $nombre],
            ]
        ]
    ];

    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

    // end envio de email
    $envio_response = $email_result->getData()['Messages'][0];
    if ($envio_response['Status'] === 'success') {
        $response['message'] = 'Se ha enviado el mensaje';
    } else {
        $response['success'] = 'warning';
        $response['message'] = 'No se ha enviado el mensaje';
    }

    $response['data'] = ['email_info' => $envio_response];
    print_r(json_encode($response));
}, $entidad . "_email_bienvenida_buzz");
//===================GET FOLLOWERS =================================
$router->map('GET', "$entidad/usuario/followers_completos/", function () {
    global $database, $INSTANCIA;

    // Obtener el ID del usuario desde la solicitud
    $id_usuario = $_REQUEST["ID_USUARIO"];

    // Realizar la consulta para obtener todos los campos especificados
    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_FOLLOWER",
        [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_FOLLOWER" => "ID"],
        ],
        [
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ID",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ID_USUARIO",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ID_FOLLOWER",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.FECHA_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.USUARIO_CREACION",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.USUARIO_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ARCHIVADO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        ],
        [
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ID_USUARIO" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO"=> 1,
            "TBL_CUSTOM_BLOGUI_FOLLOWER.ARCHIVADO" => 0
        ]
    );

    // Contar el número de registros obtenidos
    $count = count($data);

    // Verificar si hubo algún error en la consulta
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = [
            "response" => "success",
            "message" => "datos recuperados",
            "data" => $data,
            "count" => $count
        ];
    }

    // Enviar la respuesta como JSON
    print_r(json_encode($response));
}, $entidad . 'get_followers');

//===================GET USER FOLLOWS =================================
$router->map('GET', "$entidad/usuario/follows_completos/", function () {
    global $database, $INSTANCIA;

    // Obtener el ID del usuario desde la solicitud
    $id_usuario = $_REQUEST["ID_USUARIO"];

    // Realizar la consulta para obtener todos los campos especificados
    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_FOLLOW",
        [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_FOLLOW" => "ID"],
        ],
        [
            "TBL_CUSTOM_BLOGUI_FOLLOW.ID",
            "TBL_CUSTOM_BLOGUI_FOLLOW.ID_USUARIO",
            "TBL_CUSTOM_BLOGUI_FOLLOW.ID_FOLLOW",
            "TBL_CUSTOM_BLOGUI_FOLLOW.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_FOLLOW.FECHA_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_FOLLOW.USUARIO_CREACION",
            "TBL_CUSTOM_BLOGUI_FOLLOW.USUARIO_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_FOLLOW.ARCHIVADO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.INSIGNIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
        ],
        [
            "TBL_CUSTOM_BLOGUI_FOLLOW.ID_USUARIO" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO"=> 1,
            "TBL_CUSTOM_BLOGUI_FOLLOW.ARCHIVADO" => 0
        ]
    );

    // Contar el número de registros obtenidos
    $count = count($data);

    // Verificar si hubo algún error en la consulta
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = [
            "response" => "success",
            "message" => "datos recuperados",
            "data" => $data,
            "count" => $count
        ];
    }

    // Enviar la respuesta como JSON
    print_r(json_encode($response));
}, $entidad . 'get_follows');

// =================== BLOQUEOS DE USUARIOS ===================
$router->map('GET', "$entidad/usuarios_bloqueados/", function () {
    global $database, $response;

    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;

    if ($id_usuario <= 0) {
        $response = ["response" => "error", "message" => "ID_USUARIO requerido"];
        print_r(json_encode($response));
        die();
    }

    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_BLOQUEOS",
        [
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_BLOQUEOS.ID_USUARIO_BLOQUEADO" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_BLOQUEOS.ID",
            "TBL_CUSTOM_BLOGUI_BLOQUEOS.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_BLOQUEOS.FECHA_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID(USUARIO_ID)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL"
        ],
        [
            "TBL_CUSTOM_BLOGUI_BLOQUEOS.ID_USUARIO_QUE_BLOQUEA" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_BLOQUEOS.ARCHIVADO" => 0,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_BLOQUEOS.FECHA_ACTUALIZACION" => "DESC", "TBL_CUSTOM_BLOGUI_BLOQUEOS.FECHA_CREACION" => "DESC"]
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "data" => $data];
    }
    print_r(json_encode($response));
}, $entidad . "_usuarios_bloqueados");

$router->map('POST', "$entidad/bloquear_usuario/", function () {
    global $database, $response;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $id_quien = intval($payload["ID_USUARIO_QUE_BLOQUEA"] ?? 0);
    $id_bloqueado = intval($payload["ID_USUARIO_BLOQUEADO"] ?? 0);

    if ($id_quien <= 0 || $id_bloqueado <= 0) {
        $response = ["response" => "error", "message" => "Parámetros inválidos"];
        print_r(json_encode($response));
        die();
    }

    $existe = $database->get("TBL_CUSTOM_BLOGUI_BLOQUEOS", ["ID", "ARCHIVADO"], [
        "ID_USUARIO_QUE_BLOQUEA" => $id_quien,
        "ID_USUARIO_BLOQUEADO" => $id_bloqueado
    ]);

    if ($existe) {
        if (intval($existe["ARCHIVADO"]) === 1) {
            $database->update("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
                "ARCHIVADO" => 0,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                "USUARIO_ACTUALIZACION" => "sys"
            ], ["ID" => $existe["ID"]]);
        } else {
            $response = ["response" => "error", "message" => "Este usuario ya está bloqueado"];
            print_r(json_encode($response));
            die();
        }
    } else {
        $database->insert("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
            "ID_USUARIO_QUE_BLOQUEA" => $id_quien,
            "ID_USUARIO_BLOQUEADO" => $id_bloqueado,
            "USUARIO_CREACION" => "sys"
        ]);
    }

    // Eliminar relaciones de seguimiento mutuo al bloquear
    // 1. Eliminar follow: quien bloquea deja de seguir al bloqueado
    $database->update("TBL_CUSTOM_BLOGUI_FOLLOW", [
        "ARCHIVADO" => 1,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => "sys"
    ], [
        "ID_USUARIO" => $id_quien,
        "ID_FOLLOW" => $id_bloqueado,
        "ARCHIVADO" => 0
    ]);

    // 2. Eliminar follower: el bloqueado deja de seguir a quien lo bloquea
    $database->update("TBL_CUSTOM_BLOGUI_FOLLOW", [
        "ARCHIVADO" => 1,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => "sys"
    ], [
        "ID_USUARIO" => $id_bloqueado,
        "ID_FOLLOW" => $id_quien,
        "ARCHIVADO" => 0
    ]);

    // 3. Eliminar follower: quien bloquea ya no es seguidor del bloqueado
    $database->update("TBL_CUSTOM_BLOGUI_FOLLOWER", [
        "ARCHIVADO" => 1,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => "sys"
    ], [
        "ID_USUARIO" => $id_bloqueado,
        "ID_FOLLOWER" => $id_quien,
        "ARCHIVADO" => 0
    ]);

    // 4. Eliminar follower: el bloqueado ya no es seguidor de quien lo bloquea
    $database->update("TBL_CUSTOM_BLOGUI_FOLLOWER", [
        "ARCHIVADO" => 1,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => "sys"
    ], [
        "ID_USUARIO" => $id_quien,
        "ID_FOLLOWER" => $id_bloqueado,
        "ARCHIVADO" => 0
    ]);

    // 3. Archivar guardados bidireccional (highlights, bookmarks, artículos guardados)
    global $INSTANCIA;
    archivarGuardadosBidireccional($database, $INSTANCIA, $id_quien, $id_bloqueado);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
    } else {
        $response = ["response" => "success"];
    }
    print_r(json_encode($response));
}, $entidad . "_bloquear_usuario");

$router->map('PUT', "$entidad/desbloquear_usuario/", function () {
    global $database, $response;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $id_quien = intval($payload["ID_USUARIO_QUE_BLOQUEA"] ?? 0);
    $id_bloqueado = intval($payload["ID_USUARIO_BLOQUEADO"] ?? 0);
    $id_registro = intval($payload["ID"] ?? 0);

    $where = [];
    if ($id_registro > 0) {
        $where["ID"] = $id_registro;
    } else {
        $where = [
            "ID_USUARIO_QUE_BLOQUEA" => $id_quien,
            "ID_USUARIO_BLOQUEADO" => $id_bloqueado
        ];
    }

    if (empty($where)) {
        $response = ["response" => "error", "message" => "Parámetros inválidos"];
        print_r(json_encode($response));
        die();
    }

    $database->update("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
        "ARCHIVADO" => 1,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => "sys"
    ], $where);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
    } else {
        $response = ["response" => "success"];
    }
    print_r(json_encode($response));
}, $entidad . "_desbloquear_usuario");

// ================ ACTUALIZACIÓN DEL STATUS DE UN ARTÍCULO DE PROGRAMADO A PUBLICADO  =================
$router->map('PUT', "$entidad/articulo/evaluar_programados/", function () {
    global $database;

    // Obtener la fecha actual
    date_default_timezone_set('America/Mexico_City');
    $fecha_actual = date("Y-m-d H:i:s");

    // Actualizar el status de los artículos programados que ya debieron ser publicados
    $data = $database->update('TBL_CUSTOM_BLOGUI_ARTICULO', [
        "STATUS" => 1  // Cambiar el estado a "Publicado"
    ], [
        "AND" => [
            "STATUS" => -1,  // Solo artículos programados
            "FECHA_PUBLICACION[<=]" => $fecha_actual  // Fecha de publicación igual o menor a la fecha actual
        ]
    ]);

    // Verificar si se actualizaron filas
    $rowCount = $data->rowCount();
    if ($rowCount > 0) {
        // Si se actualizaron artículos
        $response = ["response" => "success", "message" => "Artículos programados actualizados a publicados.", "cantidad" => $rowCount];
    } else {
        // Si no había artículos para actualizar
        $response = ["response" => "success", "message" => "No hay artículos programados para actualizar."];
    }

    // Devolver respuesta en JSON
    print_r(json_encode($response));
    die();
}, $entidad . "_evaluar_articulos_programados");

// =============== EMAIL CONFIRMACIÓN DE CUENTA (MailJet) BLOGUI==================
$router->map('POST', "$entidad/confirmacion_cuenta", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    // Intentar obtener el valor de la cabecera 'Referer'
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'No disponible';
    $partes = explode('/', $referer);
    array_pop($partes);

    // Reconstruir la URL sin la última parte
    $url_modificada = implode('/', $partes);

    $response = ['response' => 'error', 'message' => 'No se ha enviado el correo de confirmación'];

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    $correo = $data['email'];
    $nombre = $data['nombre'];
    $usuario = $data['usuario'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $sexo = isset($data['sexo']) ? $data['sexo'] : null;
    $fecha_nacimiento = isset($data['fecha_nacimiento']) ? $data['fecha_nacimiento'] : null;
    $telefono = isset($data['telefono']) ? $data['telefono'] : null;

    // Validacion de datos demograficos
    $validacion_ok = true;
    $mensaje_error = '';

    // Validar SEXO
    if (!$sexo || !in_array($sexo, ['M', 'H', 'NB'])) {
        $validacion_ok = false;
        $mensaje_error = 'El sexo seleccionado no es válido';
    }

    // Validar FECHA_NACIMIENTO
    if (!$fecha_nacimiento || $fecha_nacimiento === '2000-01-01') {
        $validacion_ok = false;
        $mensaje_error = 'La fecha de nacimiento es obligatoria';
    } else {
        // Validar edad minima (18 años - mayor de edad)
        $fecha_nac_obj = new DateTime($fecha_nacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fecha_nac_obj)->y;
        
        if ($edad < 18) {
            $validacion_ok = false;
            $mensaje_error = 'Debes ser mayor de edad (18 años) para registrarte';
        }
    }

    // Validar TELEFONO
    if (!$telefono || trim($telefono) === '') {
        $validacion_ok = false;
        $mensaje_error = 'El teléfono es obligatorio';
    } else {
        $telefono_limpio = preg_replace('/\D/', '', $telefono);
        if (strlen($telefono_limpio) < 10) {
            $validacion_ok = false;
            $mensaje_error = 'El teléfono debe tener al menos 10 dígitos';
        }
    }

    if (!$validacion_ok) {
        $response = [
            'response' => 'error',
            'message' => $mensaje_error
        ];
        print_r(json_encode($response));
        die();
    }

    // Template de confirmación de Mailjet
    $mailjet_key = "MailjetTemplateIdConfirmacion";
    $template_config = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
        "ID_INSTANCIA" => $INSTANCIA,
        "KEY" => $mailjet_key
    ]);

    $template_info = json_decode($template_config, true);
    $template_id = $template_info['template_id'];

    // Token de confirmación
    $token = bin2hex(random_bytes(16)); // Token aleatorio
    $verification_link = "$url_modificada/verificar?token=$token";

    $get_usuario = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
    $get_usuario->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA", "USUARIO"];
    $get_usuario->where = ["TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL" => $correo, 
    "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0];

    $resUsuario = $get_usuario->execute();

    if ($resUsuario["data"] == null) {
        $nuevo_usuario = [
            'ID_INSTANCIA' => $INSTANCIA,
            'NOMBRE' => $nombre,
            'EMAIL' => $correo,
            'USUARIO' => $usuario,
            'PASSWORD' => $password,
            'TOKEN_VERIFICACION' => $token,
            'TERMINOS_ACEPTADOS' => 1,
            'SEXO' => $sexo,
            'FECHA_NACIMIENTO' => $fecha_nacimiento,
            'TELEFONO' => trim($telefono),
            'PERFIL_DEMOGRAFICO_COMPLETO' => 1

        ];

        // Insertamos el nuevo usuario
        $insert_usuario = $database->insert("TBL_CUSTOM_BLOGUI_USUARIOS", $nuevo_usuario);

        if ($insert_usuario->rowCount() > 0) {
            // 2. Crear usuario público inmediatamente (sin esperar verificación)
            $usuario_publico = [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $nombre,
                "USUARIO" => $usuario,
                "EMAIL" => $correo,
                "PASSWORD" => $password,
                "ACTIVO" => 1
            ];
            
            $insert_publico = $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $usuario_publico);

            if ($insert_publico->rowCount() > 0) {
                // Usuario público creado exitosamente
                $response['response'] = 'success';
                $response['message'] = 'Usuario registrado exitosamente';
                $response['data'] = [
                    'ID' => $database->id(),
                    'NOMBRE' => $nombre,
                    'EMAIL' => $correo,
                    'USUARIO' => $usuario,
                    'ACTIVO' => 1
                ];
            } else {
                // Si no se pudo insertar, intentamos actualizar
                if ($database->error()[1] > 0) {
                    $database->update(
                        "TBL_WEBSITE_USUARIOS_PUBLICOS",
                        [
                            "NOMBRE"  => $nombre,
                            "USUARIO" => $usuario,
                            "PASSWORD" => $password,
                            "ACTIVO"  => 1
                        ],
                        [
                            "EMAIL" => $correo,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );

                    if ($database->error()[1] > 0) {
                        $response['message'] = 'Error al registrar/actualizar usuario público';
                    } else {
                        $response['response'] = 'success';
                        $response['message'] = 'Usuario actualizado exitosamente';
                    }
                } else {
                    $response['message'] = 'Error al crear usuario público';
                }
            }

            // Enviar correo de verificación (aunque el login ya puede ser inmediato)
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreply@clevertechnology.com.mx',
                            'Name' => 'Blogui'
                        ],
                        'To' => [
                            [
                                'Email' => $correo,
                                'Name' => $nombre
                            ]
                        ],
                        'TemplateID' => $template_id,
                        'TemplateLanguage' => true,
                        'Subject' => $template_info['asunto'],
                        'Variables' => [
                            'name' => $nombre,
                            'link_verificacion' => $verification_link
                        ]
                    ]
                ]
            ];

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if ($envio_response['Status'] === 'success') {
                $response['message'] .= ' Se ha enviado el correo de confirmación.';
            } else {
                $response['message'] .= ' Error al enviar el correo de confirmación.';
            }

        } else {
            $response['message'] = 'Error al registrar el usuario';
        }
    } else {
        $response['message'] = 'El correo ingresado ya está registrado';
    }

    print_r(json_encode($response));
}, $entidad . "confirmacion_cuenta");

// =============== ACEPTAR TÉRMINOS Y CONDICIONES ==================
$router->map('POST', "$entidad/aceptar_terminos", function () {
    global $database, $INSTANCIA;
    
    $response = ['response' => 'error', 'message' => 'No se pudo aceptar los términos'];
    
    // Debug: Verificar variables globales
    error_log("DEBUG aceptar_terminos - INSTANCIA: " . $INSTANCIA);
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    error_log("DEBUG aceptar_terminos - Data recibida: " . json_encode($data));
    
    if (isset($data['aceptar']) && $data['aceptar'] === true && isset($data['id_usuario'])) {
        $id_usuario = $data['id_usuario'];
        
        // Verificar que tenemos los datos necesarios
        if (!$INSTANCIA || !$id_usuario) {
            $response['message'] = 'Error: Faltan datos de instancia o usuario';
            error_log("DEBUG aceptar_terminos - Error: INSTANCIA o id_usuario no definidos");
        } else {
            // Actualizar TERMINOS_ACEPTADOS en la base de datos
            $update_result = $database->update(
                "TBL_CUSTOM_BLOGUI_USUARIOS",
                ['TERMINOS_ACEPTADOS' => 1],
                [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ID' => $id_usuario
                ]
            );
            
            // Verificar si hubo error en la consulta
            $error_info = $database->error();
            if ($error_info[2]) {
                $response['message'] = 'Error en la consulta: ' . $error_info[2];
                error_log("DEBUG aceptar_terminos - Error SQL: " . $error_info[2]);
            } elseif ($update_result->rowCount() > 0) {
                $response = [
                    'response' => 'success', 
                    'message' => 'Términos y condiciones aceptados correctamente'
                ];
                error_log("DEBUG aceptar_terminos - Actualización exitosa para usuario: " . $id_usuario);
            } else {
                $response['message'] = 'No se encontró el usuario para actualizar';
                error_log("DEBUG aceptar_terminos - No se encontró usuario con ID: " . $id_usuario . " e INSTANCIA: " . $INSTANCIA);
            }
        }
    } else {
        $response['message'] = 'Datos inválidos - se requiere aceptar: true e id_usuario';
        error_log("DEBUG aceptar_terminos - Datos inválidos recibidos");
    }
    
    print_r(json_encode($response));
}, $entidad . "aceptar_terminos");

// =============== REENVIAR CORREO DE VERIFICACIÓN ==================

$router->map('POST', "$entidad/reenviar_verificacion", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $response = ['response' => 'error', 'message' => 'No se pudo reenviar el correo de verificación'];

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (!$data || !isset($data['email'])) {
        $response['message'] = 'Datos incompletos';
        print_r(json_encode($response));
        return;
    }

    $correo = $data['email'];
    $link = $data['link'] ?? '';
    $titulo = $data['titulo'] ?? 'Blogui';

    try {
        // Verificar que el usuario existe y no está verificado
        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "ID", "NOMBRE", "EMAIL", "TOKEN_VERIFICACION", "VERIFICADO"
        ], [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$usuario) {
            $response['message'] = 'Usuario no encontrado';
            print_r(json_encode($response));
            return;
        }

        if ($usuario['VERIFICADO'] == 1) {
            $response['message'] = 'El usuario ya está verificado';
            print_r(json_encode($response));
            return;
        }

        // Generar nuevo token de verificación
        $nuevo_token = bin2hex(random_bytes(16));
        
        // Actualizar el token en la base de datos
        $database->update("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "TOKEN_VERIFICACION" => $nuevo_token
        ], [
            "ID" => $usuario['ID']
        ]);

        // Obtener template de confirmación
        $mailjet_key = "MailjetTemplateIdConfirmacion";
        $template_config = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => $mailjet_key
        ]);

        if (!$template_config) {
            $response['message'] = 'Template de correo no configurado';
            print_r(json_encode($response));
            return;
        }

        $template_info = json_decode($template_config, true);
        $template_id = $template_info['template_id'];

        // Construir link de verificación
        $verification_link = $link . "token=" . $nuevo_token;

        // Preparar correo
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreply@clevertechnology.com.mx',
                        'Name' => $titulo
                    ],
                    'To' => [
                        [
                            'Email' => $correo,
                            'Name' => $usuario['NOMBRE']
                        ]
                    ],
                    'TemplateID' => $template_id,
                    'TemplateLanguage' => true,
                    'Subject' => $template_info['asunto'] ?? 'Verifica tu cuenta',
                    'Variables' => [
                        'name' => $usuario['NOMBRE'],
                        'link_verificacion' => $verification_link
                    ]
                ]
            ]
        ];

        // Enviar correo
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $envio_response = $email_result->getData()['Messages'][0];

        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Correo de verificación reenviado exitosamente';
        } else {
            $response['message'] = 'Error al enviar el correo';
        }

    } catch (Exception $e) {
        $response['message'] = 'Error interno del servidor';
        error_log("Error reenviando verificación: " . $e->getMessage());
    }

    print_r(json_encode($response));
}, $entidad . "reenviar_verificacion");

// ================== CREAR CUENTA MEDIANTE GOOGLE ==========================
$router->map('POST', "$entidad/usuarios/google", function () {
    global $database, $INSTANCIA;
    $TABLE = 'TBL_CUSTOM_BLOGUI_USUARIOS';

    $token_url = "https://oauth2.googleapis.com/token";
    $user_info_url = "https://www.googleapis.com/oauth2/v2/userinfo?access_token=";
    $client_id = "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com";
    $client_secret = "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";

    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['code'])) {
        print_r(json_encode(["response" => 'warning', "message" => "No se recibió el codigo"]));
        exit;
    }

    $code = $data['code'];

    $params = [
        "code" => $code,
        "client_id" => $client_id,
        "client_secret" => $client_secret,
        "redirect_uri" => "postmessage", // Para no redireccionar
        "grant_type" => "authorization_code",
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $http_code !== 200) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error en el servicio de Google",
            "status" => $http_code,
            "details" => $error,
            "data" => $response
        ]));
        exit;
    }

    $result = json_decode($response, true);

    if (!isset($result['access_token'])) {
        print_r(json_encode(["response" => "error", "message" => "Token de acceso denegado"]));
        exit;
    }

    $access_token = $result['access_token'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $user_info_url . $access_token);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response_user = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $http_code !== 200) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error Con el usuario de Google",
            "status" => $http_code,
            "details" => $error,
            "data" => $response
        ]));
        exit;
    }

    $payload = json_decode($response_user, true);

    // Verificar si el usuario ya existe en blogui
    $data = $database->get(
        $TABLE,
        ["ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA", "USUARIO", "FOTO_PERFIL", "INSIGNIA", "LINK_EXTERNO"],
        [
            "EMAIL" => $payload['email'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    if ($database->error()[2]) { //error en db
        print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos", "errors" => $database->error()[2]]));
        exit;
    }

    if (!$data) {
        $username = substr($payload['given_name'], 0, 2) . substr($payload['family_name'], 0, 2);

        // Agregar la fecha (año y mes)
        $fecha = date("ymd"); // formato YYMMdd
        $username .= $fecha;

        do {
            $usernameExist = $database->has($TABLE, ['USUARIO' => $username]);
            $username = $usernameExist ? $username . rand(10, 99) : $username;
        } while ($usernameExist);

        $nuevo_usuario = [
            'ID_INSTANCIA' => $INSTANCIA,
            'NOMBRE' => $payload['name'],
            'EMAIL' => $payload['email'],
            'USUARIO' => $username,
            'VERIFICADO' => 1
        ];

        // Insertamos el nuevo usuario en BLOGUI
        $insert_usuario = $database->insert($TABLE, $nuevo_usuario);

        if ($insert_usuario->rowCount() <= 0) {
            print_r(json_encode(["response" => 'error', "message" => "Error al registrar el usuario"]));
            exit;
        }

        // Insertamos el nuevo usuario en WEBSITE
        $randomPassword = bin2hex(random_bytes(16)); // genera 32 caracteres aleatorios
        $hashedPassword = password_hash($randomPassword, PASSWORD_BCRYPT);

        $database->insert(
            "TBL_WEBSITE_USUARIOS_PUBLICOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE"       => $nuevo_usuario['NOMBRE'],
                "USUARIO"      => $nuevo_usuario['USUARIO'],
                "EMAIL"        => $nuevo_usuario['EMAIL'],
                "PASSWORD"     => $hashedPassword,
                "ACTIVO"       => 1
            ]
        );

        if ($database->error()[1] > 0) {
            // Si ya existe, actualizamos
            $database->update(
                "TBL_WEBSITE_USUARIOS_PUBLICOS",
                [
                    "NOMBRE"  => $nuevo_usuario['NOMBRE'],
                    "USUARIO" => $nuevo_usuario['USUARIO'],
                    "ACTIVO"  => 1
                ],
                [
                    "EMAIL" => $nuevo_usuario['EMAIL'],
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );

            if ($database->error()[1] > 0) {
                print_r(json_encode(["response" => "error", "message" => "Error al registrar/actualizar en WEBSITE", "error" => $database->error()[2]]));
                exit;
            }
        }
    }

    $usuario_blogui = $database->get(
        $TABLE,
        [
            "ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA",
            "USUARIO", "FOTO_PERFIL", "INSIGNIA", "LINK_EXTERNO", "TERMINOS_ACEPTADOS"
        ],
        [
            "EMAIL" => $payload['email'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    if ($database->error()[2]) {
        print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos del usuario", "errors" => $database->error()[2]]));
        exit;
    }

    if (!$usuario_blogui) {
        print_r(json_encode(["response" => 'error', "message" => "No se pudo obtener el usuario creado"]));
        exit;
    }

    if ($usuario_blogui["BIOGRAFIA"] == null) {
        $usuario_blogui["BIOGRAFIA"] = "";
    }

    print_r(json_encode(["response" => 'success', "message" => "Usuario creado", "data" => $usuario_blogui]));
}, $entidad . "_crear_usuarios_google");

// ================== CREAR CUENTA MEDIANTE GOOGLE MOBILE ==========================
$router->map('POST', "$entidad/usuarios/google-mobile", function () {
    global $database, $INSTANCIA;
    $TABLE = 'TBL_CUSTOM_BLOGUI_USUARIOS';

    $token_url = "https://oauth2.googleapis.com/token";
    $user_info_url = "https://www.googleapis.com/oauth2/v2/userinfo?access_token=";
    $client_id = "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com";
    $client_secret = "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";

    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['code'])) {
        print_r(json_encode(["response" => 'warning', "message" => "No se recibió el codigo"]));
        exit;
    }

    $code = $data['code'];
    
    // MOBILE-SPECIFIC: Siempre usar redirect_uri vacío para mobile apps
    // Los códigos de autorización de mobile apps (serverAuthCode) requieren redirect_uri vacío
    $redirect_uri = "";

    $params = [
        "code" => $code,
        "client_id" => $client_id,
        "client_secret" => $client_secret,
        "redirect_uri" => $redirect_uri,
        "grant_type" => "authorization_code",
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $http_code !== 200) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error en el servicio de Google",
            "status" => $http_code,
            "details" => $error,
            "data" => $response
        ]));
        exit;
    }

    $result = json_decode($response, true);

    if (!isset($result['access_token'])) {
        print_r(json_encode(["response" => "error", "message" => "Token de acceso denegado"]));
        exit;
    }

    $access_token = $result['access_token'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $user_info_url . $access_token);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response_user = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $http_code !== 200) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error Con el usuario de Google",
            "status" => $http_code,
            "details" => $error,
            "data" => $response
        ]));
        exit;
    }

    $payload = json_decode($response_user, true);

    // Verificar si el usuario ya existe en blogui
    $data = $database->get(
        $TABLE,
        ["ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA", "USUARIO", "FOTO_PERFIL", "INSIGNIA", "LINK_EXTERNO"],
        [
            "EMAIL" => $payload['email'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    if ($database->error()[2]) { //error en db
        print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos", "errors" => $database->error()[2]]));
        exit;
    }

    if (!$data) {
        $username = substr($payload['given_name'], 0, 2) . substr($payload['family_name'], 0, 2);

        // Agregar la fecha (año y mes)
        $fecha = date("ymd"); // formato YYMMdd
        $username .= $fecha;

        do {
            $usernameExist = $database->has($TABLE, ['USUARIO' => $username]);
            $username = $usernameExist ? $username . rand(10, 99) : $username;
        } while ($usernameExist);

        $nuevo_usuario = [
            'ID_INSTANCIA' => $INSTANCIA,
            'NOMBRE' => $payload['name'],
            'EMAIL' => $payload['email'],
            'USUARIO' => $username,
            'VERIFICADO' => 1
        ];

        // Insertamos el nuevo usuario en BLOGUI
        $insert_usuario = $database->insert($TABLE, $nuevo_usuario);

        if ($insert_usuario->rowCount() <= 0) {
            print_r(json_encode(["response" => 'error', "message" => "Error al registrar el usuario"]));
            exit;
        }

        // Insertamos el nuevo usuario en WEBSITE
        $randomPassword = bin2hex(random_bytes(16)); // genera 32 caracteres aleatorios
        $hashedPassword = password_hash($randomPassword, PASSWORD_BCRYPT);

        $database->insert(
            "TBL_WEBSITE_USUARIOS_PUBLICOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE"       => $nuevo_usuario['NOMBRE'],
                "USUARIO"      => $nuevo_usuario['USUARIO'],
                "EMAIL"        => $nuevo_usuario['EMAIL'],
                "PASSWORD"     => $hashedPassword,
                "ACTIVO"       => 1
            ]
        );

        if ($database->error()[1] > 0) {
            // Si ya existe, actualizamos
            $database->update(
                "TBL_WEBSITE_USUARIOS_PUBLICOS",
                [
                    "NOMBRE"  => $nuevo_usuario['NOMBRE'],
                    "USUARIO" => $nuevo_usuario['USUARIO'],
                    "ACTIVO"  => 1
                ],
                [
                    "EMAIL" => $nuevo_usuario['EMAIL'],
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );

            if ($database->error()[1] > 0) {
                print_r(json_encode(["response" => "error", "message" => "Error al registrar/actualizar en WEBSITE", "error" => $database->error()[2]]));
                exit;
            }
        }
    }

    $usuario_blogui = $database->get(
        $TABLE,
        [
            "ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA",
            "USUARIO", "FOTO_PERFIL", "INSIGNIA", "LINK_EXTERNO", "TERMINOS_ACEPTADOS"
        ],
        [
            "EMAIL" => $payload['email'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    if ($database->error()[2]) {
        print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos del usuario", "errors" => $database->error()[2]]));
        exit;
    }

    if (!$usuario_blogui) {
        print_r(json_encode(["response" => 'error', "message" => "No se pudo obtener el usuario creado"]));
        exit;
    }

    if ($usuario_blogui["BIOGRAFIA"] == null) {
        $usuario_blogui["BIOGRAFIA"] = "";
    }

    print_r(json_encode(["response" => 'success', "message" => "Usuario creado", "data" => $usuario_blogui]));
}, $entidad . "_crear_usuarios_google_mobile");

// =============== VERIFICACIÓN DE CUENTA (Token) BLOGUI ==================
$router->map('POST', "$entidad/verificar_cuenta", function () {
    global $database, $usuario, $response;

    $response = ['response' => 'error', 'message' => 'Token no válido o expirado', 'redirect' => false];

    // Obtener el JSON de la solicitud
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    // Verificar que se haya enviado el token
    if (isset($data['token']) && !empty($data['token'])) {
        $token = $data['token'];

        // Buscar el usuario con el token proporcionado
        $get_usuario = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
        $get_usuario->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "USUARIO", "PASSWORD", "VERIFICADO"];
        $get_usuario->where = ["TOKEN_VERIFICACION" => $token];

        $resUsuario = $get_usuario->execute();

        if ($resUsuario["data"] != null) {
            // Si se encontró el usuario, verificar su estado
            $usuario = $resUsuario["data"][0];

            if ($usuario['VERIFICADO'] == 0) {
                // Iniciar la transacción
                $database->action(function ($database) {
                    global $response, $INSTANCIA, $usuario, $response;
                    // Actualizar el estado del usuario a verificado
                    $update_usuario = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS", [
                        'VERIFICADO' => 1,
                        'TOKEN_VERIFICACION' => null // Limpiar el token después de la verificación
                    ], [
                        "ID" => $usuario['ID']
                    ]);
                    if ($database->error()[1] > 0) {
                        http_response_code(500);
                        $response = ["response" => "error", "error" => $database->error()[2]];
                        return false;
                    }
                    if ($update_usuario->rowCount() > 0) {
                        $response['response'] = 'success';
                        $response['message'] = 'Cuenta verificada exitosamente';
                        
                        // Verificar si el usuario público ya existe antes de intentar crearlo
                        $usuario_publico_existe = $database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "EMAIL" => $usuario['EMAIL']
                        ]);
                        
                        if (!$usuario_publico_existe) {
                            // Solo crear si no existe
                            $database->insert(
                                "TBL_WEBSITE_USUARIOS_PUBLICOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE" => $usuario['NOMBRE'],
                                    "USUARIO" => $usuario['USUARIO'],
                                    "EMAIL" => $usuario['EMAIL'],
                                    "PASSWORD" => $usuario['PASSWORD'],
                                    "ACTIVO" => 1
                                ]
                            );
                            if ($database->error()[1] > 0) {
                                http_response_code(500);
                                $response = ["response" => "error", "error" => $database->error()[2]];
                                return false;
                            }
                        }
                    } else {
                        $response['message'] = 'Error al actualizar el estado de verificación';
                    }
                });
            } else {
                $response['message'] = 'La cuenta ya ha sido verificada previamente';
            }
        } else {
            $response['message'] = 'No se encontró un usuario con ese token';
        }
    } else {
        $response['message'] = 'No se ha proporcionado un token';
    }

    // Si hay un error, agregar la redirección
    if ($response['response'] === 'error') {
        $response['redirect'] = './registro';
    }

    // Responder con el resultado
    print_r(json_encode($response));
}, $entidad . "_verificar_cuenta");

// ================ REGISTRAR PROGRESO DE LECTURA =================

$router->map('POST', "$entidad/registrar_progreso_lectura", function () {
    global $database, $INSTANCIA;
    $response = ['response' => 'success', "message" => "Progreso de lectura registrado exitosamente"];

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    // Validar los datos recibidos
    if (!isset($data['id_usuario']) || !isset($data['id_articulo']) || !isset($data['progreso_lectura'])) {
        $response['response'] = 'error';
        $response['message'] = 'Datos incompletos para registrar el progreso de lectura';
        print_r(json_encode($response));
        die();
    }

    // Obtener los datos del progreso
    $id_usuario = intval($data['id_usuario']);
    $id_articulo = intval($data['id_articulo']);
    $progreso_lectura = floatval($data['progreso_lectura']);
    $usuario = 'sys';

    // Verificar si el registro ya existe
    $sql_check = "SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA 
                    WHERE ID_USUARIO = $id_usuario AND ID_ARTICULO = $id_articulo";

    $result_check = $database->query($sql_check);
    $count = $result_check->fetchColumn();

    if ($count > 0) {
        // Si existe, actualiza el registro
        $sql_update = "UPDATE TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA 
                        SET PROGRESO_LECTURA = $progreso_lectura, 
                            FECHA_ACTUALIZACION = CURRENT_TIMESTAMP, 
                            USUARIO_ACTUALIZACION = '$usuario' 
                        WHERE ID_USUARIO = $id_usuario AND ID_ARTICULO = $id_articulo";

        $result_update = $database->query($sql_update);

        // Verificar si la operación fue exitosa
        if ($result_update) {
            $response['message'] = 'El progreso de lectura se ha actualizado correctamente';
        } else {
            $response['response'] = 'error';
            $response['message'] = 'Error al actualizar el progreso de lectura';
        }
    } else {
        // Si no existe, inserta un nuevo registro
        $sql_insert = "INSERT INTO TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA 
                        (ID_USUARIO, ID_ARTICULO, PROGRESO_LECTURA, USUARIO_CREACION, USUARIO_ACTUALIZACION)
                        VALUES ($id_usuario, $id_articulo, $progreso_lectura, '$usuario', '$usuario')";

        $result_insert = $database->query($sql_insert);

        // Verificar si la operación fue exitosa
        if ($result_insert) {
            $response['message'] = 'El progreso de lectura se ha guardado correctamente';
        } else {
            $response['response'] = 'error';
            $response['message'] = 'Error al guardar el progreso de lectura';
        }
    }

    print_r(json_encode($response));
}, $entidad . "_registrar_progreso_lectura");

// ================ ACTUALIZAR ESTADO LEIDO POR PROGRESO =================
$router->map('PATCH', "$entidad/actualizar_estado_leido/", function () {
    global $database, $INSTANCIA;
    
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (!isset($data['id_usuario']) || !isset($data['id_articulo']) || !isset($data['progreso_lectura'])) {
        http_response_code(400);
        $response = [
            'response' => 'error',
            'message' => 'Datos incompletos. Se requieren id_usuario, id_articulo y progreso_lectura'
        ];
        print_r(json_encode($response));
        die();
    }
    
    $id_usuario = intval($data['id_usuario']);
    $id_articulo = intval($data['id_articulo']);
    $progreso_lectura = floatval($data['progreso_lectura']);
    $usuario = 'sys';
    
    if ($progreso_lectura <= 80) {
        http_response_code(400);
        $response = [
            'response' => 'error',
            'message' => 'El progreso de lectura debe ser mayor a 80 para marcar como leído'
        ];
        print_r(json_encode($response));
        die();
    }
    
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $usuario, $id_usuario, $id_articulo, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
                                    [
                                        "ID_USUARIO" => $id_usuario,
                                        "ID_ARTICULO" => $id_articulo
                                    ]
        );
        
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un registro de lectura con este ID_USUARIO e ID_ARTICULO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        
        $data_update = $database->update("TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
                                            [
                                                "LEIDO" => 1
                                            ],
                                            [
                                                "ID_USUARIO" => $id_usuario,
                                                "ID_ARTICULO" => $id_articulo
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
        return true;
    }, true);
    
    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
            "response" => "success",
            "title" => "¡Estado actualizado correctamente!",
            "message" => "El artículo ha sido marcado como leído",
            "data" => $other_returns
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $usuario)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PATCH::/actualizar_estado_leido/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => $usuario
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
            http_response_code(400);
            $response = [
                "response" => "error",
                "title" =>  "No se pudo actualizar el estado",
                "message" => "No se pudo actualizar el estado <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            http_response_code(400);
            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar el estado",
                "message" => "No se pudo actualizar el estado. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad . "_actualizar_estado_leido");


// ================ OBTENER PROGRESO DE LECTURA CON TITULO =================
$router->map('GET', "$entidad/progreso_lectura", function () {
    global $database;
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Primero decodificamos los emojis válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Si quedan restos de patrones sospechosos "[EMOJI", los eliminamos
        if (preg_match('/\[EMOJI[^]]*/', $texto_decodificado)) {
            $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        }

        // También eliminamos los casos donde quedó una codificación mal cerrada
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Eliminamos espacios dobles o saltos innecesarios tras limpiar
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }

    $response = ['response' => 'success', 'message' => 'Progreso de lectura obtenido exitosamente'];

    // Obtener el ID de usuario desde la query string
    $id_usuario = isset($_REQUEST['user_id']) ? intval($_REQUEST['user_id']) : null;
    if (!$id_usuario) {
        $response['response'] = 'error';
        $response['message'] = 'ID de usuario no proporcionado';
        print_r(json_encode($response));
        die();
    }

    // Modificar la consulta para excluir artículos con progreso al 100% e incluir datos del autor
    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA.ID_ARTICULO",
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA.PROGRESO_LECTURA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
            "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA.FECHA_ACTUALIZACION",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(AUTHOR_USERNAME)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTHOR_NAME)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(AUTHOR_ACTIVO)" // 👈 nuevo
        ],
        [
            "AND" => [
                "ID_USUARIO" => $id_usuario,
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "PROGRESO_LECTURA[!]" => 100, // Excluir progreso del 100%
            ]
        ]
    );

    if ($data && is_array($data)) {
        foreach ($data as &$item) {
            if (isset($item['TITULO'])) {
                $item['TITULO'] = descifrarEmojis($item['TITULO']);
            }
            // Reemplazo si el autor está inactivo
            if (isset($item["AUTHOR_ACTIVO"]) && intval($item["AUTHOR_ACTIVO"]) === 0) {
                $item["AUTHOR_USERNAME"] = "UsuarioDeBlogui";
                $item["AUTHOR_NAME"]     = "Cuenta Eliminada";
            }
        }
        unset($item);

        $response['data'] = $data;
    } else {
        $response['response'] = 'error';
        $response['message'] = 'No se encontró ningún progreso de lectura para el usuario';
    }

    // Devolver la respuesta en formato JSON
    print_r(json_encode($response));
}, $entidad . 'get_progreso_lectura');

// =============== POST HIGHLIGHTS ==================
$router->map('POST', "$entidad/highlight", function () {
    global $database, $INSTANCIA, $usuario_blogui, $response;

    // Obtén el contenido de la solicitud
    $data = json_decode(file_get_contents('php://input'), true);

    // Verifica que todos los campos necesarios estén presentes
    if (!isset($data['id_usuario']) || !isset($data['id_articulo']) || !isset($data['start_position']) || !isset($data['end_position']) || !isset($data['texto_highlight'])) {
        echo json_encode(['response' => 'error', 'message' => 'Faltan datos necesarios']);
        return;
    }

    // Sanitiza y valida los datos
    $id_usuario = $data['id_usuario'];
    $id_articulo = $data['id_articulo'];
    $start_position = $data['start_position'];
    $end_position = $data['end_position'];
    $texto_highlight = $data['texto_highlight'];
    $texto_nota = isset($data['texto_nota']) ? $data['texto_nota'] : null;

    // Inserta el nuevo highlight en la base de datos
    $result = $database->insert('TBL_CUSTOM_BLOGUI_HIGHLIGHTS', [
        'ID_USUARIO' => $id_usuario,
        'ID_ARTICULO' => $id_articulo,
        'START_POSITION' => $start_position,
        'END_POSITION' => $end_position,
        'TEXTO_HIGHLIGHT' => $texto_highlight,
        'TEXTO_NOTA' => $texto_nota,
        'FECHA_CREACION' => date('Y-m-d H:i:s'),
        'FECHA_MODIFICACION' => date('Y-m-d H:i:s'), //Fecha modificacion
        'USUARIO_CREACION' => 'sys',
        'USUARIO_MODIFICACION' => 'sys',
    ]);

    // Verifica el resultado y devuelve una respuesta
    if ($result && $result->rowCount() > 0) {
        echo json_encode(['response' => 'success', 'message' => 'Highlight guardado con éxito']);
    } else {
        echo json_encode(['response' => 'error', 'message' => 'No se pudo guardar el highlight']);
    }
}, "$entidad/guardar_hightlights");

// =============== GET HIGHLIGHTS ==================
$router->map('GET', "$entidad/highlights", function () {
    global $database, $INSTANCIA;
    $id_articulo = $_REQUEST['id_articulo'];
    $id_usuario = $_REQUEST['id_usuario'];
    $get_highlights = new GetDBOperation("TBL_CUSTOM_BLOGUI_HIGHLIGHTS");
    $get_highlights->columns = ["ID", "START_POSITION", "END_POSITION", "TEXTO_HIGHLIGHT", "TEXTO_NOTA"];
    $get_highlights->where = ["ID_ARTICULO" => $id_articulo, "ID_USUARIO" => $id_usuario, "ARCHIVADO" => 0];
    $response = $get_highlights->execute();
    if ($response["data"] == null) {
        http_response_code(404);
        print_r(json_encode(["response" => "error", "message" => "No highlights."]));
        die();
    }
    print_r(json_encode(["response" => "success", "data" => $response["data"]]));
}, "$entidad/get_highlights");

// ================= DELETE HIGHLIGHTS =============================
$router->map('DELETE', "$entidad/delete_highlights/", function () {
    global $database, $response;

    // Se extraen query params de la peticion
    $ID = $_REQUEST['ID'];
    $ID_ARTICULO = $_REQUEST['ID_ARTICULO'];
    $ID_USUARIO = $_REQUEST['ID_USUARIO'];

    // Validación de parámetros
    if (
        !$ID || !$ID_ARTICULO || !$ID_USUARIO || !is_numeric($ID) || !is_numeric($ID_ARTICULO) || !is_numeric($ID_USUARIO)
    ) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "Missing or invalid parameters."];
        print_r(json_encode($response));
        die();
    }

    // Eliminar el highlight
    $data = $database->update(
        "TBL_CUSTOM_BLOGUI_HIGHLIGHTS",
        [
            "ARCHIVADO" => 1
        ],
        [
            "ID" => $ID,
            "ID_USUARIO" => $ID_USUARIO,
            "ID_ARTICULO" => $ID_ARTICULO
        ]
    );

    // Verificar si hay errores en la eliminación
    if ($database->error()[1] > 0) {
        $log_message = "Error en la eliminación: " . $database->error()[2];
        error_log($log_message);
        $response = ["response" => "error", "message" => $database->error()[2], "log" => $log_message, "data_sent" => $_REQUEST];
        print_r(json_encode($response));
        die();
    }

    // Confirma si no hubieron celdas afectadas
    if ($data->rowCount() === 0) {
        // Si no hubieron celdas afectadas entonces no se elimino el highlight, es decir, no se encontro
        http_response_code(404);
        $response = [
            "response" => "error",
            "message" => "Highlight not found.",
            // "count_after_deletion" => $count,
            // "log" => $log_message,
            "data_sent" => [
                "ID" => $ID,
                "ID_USUARIO" => $ID_USUARIO,
                "ID_ARTICULO" => $ID_ARTICULO
            ]
        ];
    } else {
        // Si hubo celdas afectadas manda mensaje de exitoso,
        $response = [
            "response" => "success",
            "message" => "Highlight deleted successfully.",
            "data_sent" => [
                "ID" => $ID,
                "ID_USUARIO" => $ID_USUARIO,
                "ID_ARTICULO" => $ID_ARTICULO,
                "CELDAS_AFECTADAS" => $data->rowCount(),
            ]
        ];
    }

    print_r(json_encode($response));
    die();
}, "$entidad/delete_highlights");

// =============== GET HIGHLIGHTS POR USUARIO ==================
$router->map('GET', "$entidad/highlights_usuario", function () {
    global $database;
    $id_usuario = $_REQUEST['id_usuario'];

    $result = $database->select(
        "TBL_CUSTOM_BLOGUI_HIGHLIGHTS",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.ID",
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.TEXTO_HIGHLIGHT",
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.TEXTO_NOTA",
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.ID_ARTICULO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(TITULO_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION(DESCRIPCION_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO", 
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION", 
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION", //fecha edicion cambio
            "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO", "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX",
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA"
        ],
        [
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.ID_USUARIO" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_HIGHLIGHTS.ARCHIVADO" => 0,

            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,

            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,

            "ORDER" => ["TBL_CUSTOM_BLOGUI_HIGHLIGHTS.FECHA_MODIFICACION" => "DESC"]
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
    } elseif (empty($result)) {
        $response = ["response" => "success", "data" => [], "message" => "No se encontraron highlights para este usuario"];
    } else {
        $autores_ids = array_unique(array_column($result, 'AUTHOR'));
        
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        
        foreach ($result as $key => &$highlight) {
            $highlight["SEGUIDORES"] = $seguidores_map[$highlight["AUTHOR"]] ?? 0;
        }
        
        $response = ["response" => "success", "data" => $result];
    }

    echo json_encode($response);
    die();
}, $entidad . "_obtener_highlights_usuario");

// =============== GET BOOKMARKS POR USUARIO ==================
$router->map('GET', "$entidad/bookmarks_usuario", function () {
    global $database;
    $id_usuario = $_REQUEST['id_usuario'];
    
    $result = $database->select(
        "TBL_CUSTOM_BLOGUI_BOOKMARK",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICULO" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO_COLOR" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_BOOKMARK.ID",
            "TBL_CUSTOM_BLOGUI_BOOKMARK.TEXTO_BOOKMARK",
            "TBL_CUSTOM_BLOGUI_BOOKMARK.ID_ARTICULO",
            "TBL_CUSTOM_BLOGUI_BOOKMARK.MARCA_BOOKMARK",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(TITULO_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_PUBLICACION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_EDICION", //fecha edicion cambio
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESCRIPCION",
            "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO.TIEMPO_LECTURA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS",
            "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
            "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.BIOGRAFIA",
            "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.VERIFICADO", "TBL_CUSTOM_BLOGUI_USUARIOS.OFICIAL",
            "TBL_CUSTOM_BLOGUI_ARTICULO.DESTACADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO",
            "TBL_CUSTOM_BLOGUI_ARTICULO.AUTHOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO.CONTENIDO(CONTENIDO_ARTICULO)",
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(NOMBRE_CATEGORIA)",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_CATEGORIA",
            "TBL_CUSTOM_BLOGUI_ARTICULO.ID_COLOR",
            "TBL_CUSTOM_BLOGUI_ARTICULO_COLOR.VALOR_HEX"
        ],
        [
            "TBL_CUSTOM_BLOGUI_BOOKMARK.ID_USUARIO" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_BOOKMARK.ARCHIVADO" => "0",

            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.PRIVACIDAD" => 0,

            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,

            "ORDER" => ["TBL_CUSTOM_BLOGUI_BOOKMARK.FECHA_MODIFICACION" => "DESC"]
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
    } elseif (empty($result)) {
        $response = ["response" => "success", "data" => [], "message" => "No se encontraron bookmarks para este usuario"];
    } else {
        $autores_ids = array_unique(array_column($result, 'AUTHOR'));
        
        $seguidores_query = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER",
            [
                "ID_USUARIO",
                "total_seguidores" => $database->raw("COUNT(*)")
            ],
            [
                "ID_USUARIO" => $autores_ids,
                "ARCHIVADO" => 0,
                "GROUP" => "ID_USUARIO"
            ]
        );
        
        $seguidores_map = [];
        foreach ($seguidores_query as $seguidor) {
            $seguidores_map[$seguidor["ID_USUARIO"]] = (int)$seguidor["total_seguidores"];
        }
        
        foreach ($result as $key => &$bookmark) {
            $bookmark["SEGUIDORES"] = $seguidores_map[$bookmark["AUTHOR"]] ?? 0;
        }
        
        $response = ["response" => "success", "data" => $result];
    }

    echo json_encode($response);
    die();
}, $entidad . "_obtener_bookmarks_usuario");

//=================== POST ANCLAR ARTICULO =======================
$router->map('POST', "$entidad/usuario/anclar_articulo/", function () {
    global $database, $response;

    $articulo_blogui = json_decode(file_get_contents("php://input"), true);
    $id_articulo = isset($articulo_blogui['id']) ? $articulo_blogui['id'] : (isset($_GET['ID']) ? $_GET['ID'] : null);

    if ($id_articulo) {
        $columns = [
            "ANCLADO" => 1,
        ];

        $data = $database->update('TBL_CUSTOM_BLOGUI_ARTICULO', $columns, [
            "ID" => $id_articulo
        ]);

        if ($data) {
            $response['status'] = 'success';
            $response['message'] = 'Artículo anclado exitosamente.';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Error al intentar anclar el artículo.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'El ID del artículo es requerido.';
    }

    echo json_encode($response);
}, $entidad . "post_anclar_articulos");


//=================== QUITAR ANCLADO DE ARTICULO =======================
$router->map('PUT', "$entidad/usuario/desanclar_articulo/", function () {
    global $database, $response;

    // Obtener el ID del cuerpo de la solicitud o de los parámetros de la URL
    $json = file_get_contents("php://input");
    $articulo_blogui = json_decode($json, true);
    $id_articulo = isset($articulo_blogui['id']) ? $articulo_blogui['id'] : (isset($_GET['ID']) ? $_GET['ID'] : null);

    if ($id_articulo) {
        $columns = [
            "ANCLADO" => null,  // Establece el valor de ANCLADO a NULL
        ];

        // Ejecutar la actualización solo con el ID
        $data = $database->update('TBL_CUSTOM_BLOGUI_ARTICULO', $columns, [
            "ID" => $id_articulo
        ]);

        if ($data) {
            $response['status'] = 'success';
            $response['message'] = 'Artículo desanclado exitosamente.';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Error al intentar desanclar el artículo.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'El ID del artículo es requerido.';
    }

    echo json_encode($response);
}, $entidad . "post_desanclar_articulos");



// ============== ACTUALIZAR INFO PERFIL USUARIO =====================
$router->map('PUT', "$entidad/actualizarInfo_profile/", function () {
    global $database, $INSTANCIA, $response;
    $json = file_get_contents("php://input");
    $usuario = json_decode($json);

    if (!isset($usuario->ID)) {
        $response = ["response" => "error", "message" => "ID de usuario no proporcionado"];
        print_r(json_encode($response));
        die();
    }
    error_log("ID de usuario recibido: " . $usuario->ID);

    $database->action(function ($database) use ($usuario) {
            global $response, $columns;
            
            // VALIDACIONES DATOS DEMOGRÁFICOS
            
            // Solo validar si se están enviando los campos demográficos
            if (isset($usuario->SEXO) || isset($usuario->FECHA_NACIMIENTO) || isset($usuario->TELEFONO)) {
                
                // Validar SEXO (si se envía)
                if (isset($usuario->SEXO)) {
                    $sexos_validos = ['M', 'H', 'NB', 'PREFIERO_NO_DECIR'];
                    if (!in_array($usuario->SEXO, $sexos_validos)) {
                        $response = ["response" => "error", "message" => "El sexo seleccionado no es válido"];
                        print_r(json_encode($response));
                        die();
                    }
                    
                    // Si intenta guardar, no permitir el default
                    if ($usuario->SEXO === 'PREFIERO_NO_DECIR') {
                        $response = ["response" => "error", "message" => "Debes seleccionar tu sexo"];
                        print_r(json_encode($response));
                        die();
                    }
                }
                
                // Validar FECHA_NACIMIENTO (si se envía)
                if (isset($usuario->FECHA_NACIMIENTO)) {
                    if (empty($usuario->FECHA_NACIMIENTO) || $usuario->FECHA_NACIMIENTO === '2000-01-01') {
                        $response = ["response" => "error", "message" => "La fecha de nacimiento es obligatoria"];
                        print_r(json_encode($response));
                        die();
                    }
                    
                    // Validar edad mínima (18 años - mayor de edad)
                    $fecha_nacimiento = new DateTime($usuario->FECHA_NACIMIENTO);
                    $hoy = new DateTime();
                    $edad = $hoy->diff($fecha_nacimiento)->y;

                    if ($edad < 18) {
                        $response = ["response" => "error", "message" => "Debes ser mayor de edad (18 años)"];
                        print_r(json_encode($response));
                        die();
                    }
                }
                
                // Validar TELEFONO (si se envía)
                if (isset($usuario->TELEFONO)) {
                    $telefono = trim($usuario->TELEFONO);
                    if (empty($telefono)) {
                        $response = ["response" => "error", "message" => "El teléfono es obligatorio"];
                        print_r(json_encode($response));
                        die();
                    }
                    
                    // Validar longitud mínima del teléfono (10 dígitos)
                    $telefono_limpio = preg_replace('/\D/', '', $telefono); // Solo números
                    if (strlen($telefono_limpio) < 10) {
                        $response = ["response" => "error", "message" => "El teléfono debe tener al menos 10 dígitos"];
                        print_r(json_encode($response));
                        die();
                    }
                }
            }
            
            // COLUMNAS PARA ACTUALIZAR
            $columns = [
                "NOMBRE"                => $usuario->NOMBRE,
                "USUARIO"               => $usuario->USUARIO,
                "BIOGRAFIA"             => $usuario->BIOGRAFIA,
                "FOTO_PERFIL"           => $usuario->FOTO_PERFIL,
                "LINK_EXTERNO"          => $usuario->LINK_EXTERNO,
                "NOTIFICACIONES_EMAIL"  => $usuario->NOTIFICACIONES_EMAIL ? 1 : 0,
            ];
            
            // AGREGAR DATOS DEMOGRÁFICOS SI SE ENVIARON
            if (isset($usuario->SEXO)) {
                $columns['SEXO'] = $usuario->SEXO;
            }
            if (isset($usuario->FECHA_NACIMIENTO)) {
                $columns['FECHA_NACIMIENTO'] = $usuario->FECHA_NACIMIENTO;
            }
            if (isset($usuario->TELEFONO)) {
                $columns['TELEFONO'] = trim($usuario->TELEFONO);
            }
            
            // MARCAR PERFIL COMO COMPLETO si se enviaron los 3 campos demográficos
            if (isset($usuario->SEXO) && isset($usuario->FECHA_NACIMIENTO) && isset($usuario->TELEFONO)) {
                $columns['PERFIL_DEMOGRAFICO_COMPLETO'] = 1;
            }
            
            $data = $database->update('TBL_CUSTOM_BLOGUI_USUARIOS', $columns, ["ID" => $usuario->ID]);

            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }
            $response = ["response" => "success", "data" => $data->rowCount()];
        });

    print_r(json_encode($response));
    die();
}, $entidad . "_actualizar_infoPerfilUsuario");

//======================= GET ALL USERS =======================
$router->map('GET', "$entidad/usuarios/", function () {
    global $database, $INSTANCIA;

    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "USUARIO"]
    );

    $count = count($data);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        if ($count === 0) {
            // Si no se encuentran usuarios
            $response = ["response" => "error", "message" => "No se encontraron usuarios"];
        } else {
            $response = ["response" => "success", "message" => "Usuarios recuperados", "data" => $data, "count" => $count];
        }
    }

    // Imprimir la respuesta en formato JSON
    print_r(json_encode($response));
    die();
}, $entidad . '_obtener_all_usuarios');


//================== POST BOOKMARKS ========================
$router->map('POST', "$entidad/crear_bookmark", function () {
    global $database, $INSTANCIA, $usuario_blogui, $response;

    // Obtén el contenido de la solicitud
    $data = json_decode(file_get_contents('php://input'), true);

    // Verifica que todos los campos necesarios estén presentes
    if (!isset($data['id_usuario']) || !isset($data['id_articulo']) || !isset($data['texto_bookmark'])) {
        echo json_encode(['response' => 'error', 'message' => 'Faltan datos necesarios']);
        return;
    }

    // Sanitiza y valida los datos
    $id_usuario = $data['id_usuario'];
    $id_articulo = $data['id_articulo'];
    $start_position = $data['start_position'];
    $end_position = $data['end_position'];
    $texto_bookmark = $data['texto_bookmark'];
    $marca_bookmark = isset($data['marca_bookmark']) ? $data['marca_bookmark'] : null;

    // Inserta el nuevo highlight en la base de datos
    $result = $database->insert('TBL_CUSTOM_BLOGUI_BOOKMARK', [
        'ID_USUARIO' => $id_usuario,
        'ID_ARTICULO' => $id_articulo,
        'MARCA_BOOKMARK' => $marca_bookmark,
        'START_POSITION' => $start_position,
        'END_POSITION' => $end_position,
        'TEXTO_BOOKMARK' => $texto_bookmark,
        'FECHA_CREACION' => date('Y-m-d H:i:s'),
        'FECHA_MODIFICACION' => date('Y-m-d H:i:s'),
        'USUARIO_CREACION' => 'sys',
        'USUARIO_MODIFICACION' => 'sys',
        'ARCHIVADO' => 0,
    ]);

    // Verifica el resultado y devuelve una respuesta
    if ($result && $result->rowCount() > 0) {
        echo json_encode(['response' => 'success', 'message' => 'BookMark guardado con éxito']);
    } else {
        echo json_encode(['response' => 'error', 'message' => 'No se pudo guardar el BookMark']);
    }
}, "$entidad/crear_bookmark");

// ================= UPDATE BOOKMARKS ============================= 
$router->map('PUT', "$entidad/update_bookmark/", function () {
    global $database, $response;

    // Extraer query params de la petición
    $ID = $_REQUEST['ID'] ?? null;
    $ID_ARTICULO = $_REQUEST['ID_ARTICULO'] ?? null;
    $ID_USUARIO = $_REQUEST['ID_USUARIO'] ?? null;
    $start_position = $_REQUEST['start_position'] ?? null; // Usar null si no está definido
    $end_position = $_REQUEST['end_position'] ?? null; // Usar null si no está definido
    $texto_bookmark = $_REQUEST['texto_bookmark'] ?? null; // Usar null si no está definido
    $archivado = isset($_REQUEST['archivado']) ? (int)$_REQUEST['archivado'] : 0; // Recibir 'archivado'
    $marca_bookmark = $_REQUEST['marca_bookmark'] ?? null; // Usar null si no está definido

    error_log("Datos recibidos: " . json_encode($_REQUEST));

    // Validación de parámetros obligatorios
    if (
        !$ID || !$ID_ARTICULO || !$ID_USUARIO ||
        !is_numeric($ID) || !is_numeric($ID_ARTICULO) || !is_numeric($ID_USUARIO)
    ) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "Missing or invalid parameters."];
        print_r(json_encode($response));
        die();
    }

    // Preparar datos para la actualización
    $dataToUpdate = [
        "ARCHIVADO" => $archivado, // Siempre incluir 'archivado'
    ];

    // Solo agregar parámetros que no son null
    if ($start_position !== null) {
        $dataToUpdate["START_POSITION"] = $start_position;
    }

    if ($end_position !== null) {
        $dataToUpdate["END_POSITION"] = $end_position;
    }

    if ($texto_bookmark !== null) {
        $dataToUpdate["TEXTO_BOOKMARK"] = $texto_bookmark;
    }

    if ($marca_bookmark !== null) {
        $dataToUpdate["MARCA_BOOKMARK"] = $marca_bookmark;
    }
    // Actualizar el bookmark con los nuevos datos
    $data = $database->update(
        "TBL_CUSTOM_BLOGUI_BOOKMARK",
        $dataToUpdate,
        [
            "ID" => $ID,
            "ID_USUARIO" => $ID_USUARIO,
            "ID_ARTICULO" => $ID_ARTICULO
        ]
    );

    // Verificar si hay errores en la actualización
    if ($database->error()[1] > 0) {
        $log_message = "Error en la actualización: " . $database->error()[2];
        error_log($log_message);
        $response = [
            "response" => "error",
            "message" => "Update failed. " . $database->error()[2],
            "log" => $log_message,
            "data_sent" => $_REQUEST
        ];
        print_r(json_encode($response));
        die();
    }

    // Confirmar si no hubo celdas afectadas
    if ($data->rowCount() === 0) {
        // Si no hubo celdas afectadas entonces no se actualizó el bookmark
        http_response_code(404);
        $response = [
            "response" => "error",
            "message" => "BOOKMARK not found.",
            "data_sent" => [
                "ID" => $ID,
                "ID_USUARIO" => $ID_USUARIO,
                "ID_ARTICULO" => $ID_ARTICULO
            ]
        ];
    } else {
        // Si hubo celdas afectadas, enviar mensaje de éxito
        $response = [
            "response" => "success",
            "message" => "BOOKMARK updated successfully.",
            "data_sent" => [
                "ID" => $ID,
                "ID_USUARIO" => $ID_USUARIO,
                "ID_ARTICULO" => $ID_ARTICULO,
                "CELDAS_AFECTADAS" => $data->rowCount(),
            ]
        ];
    }

    print_r(json_encode($response));
    die();
}, "$entidad/update_bookmark");

//====================== GET BOOKMARKS =============================
$router->map('GET', "$entidad/bookmarks", function () {
    global $database, $INSTANCIA;
    $id_articulo = $_REQUEST['id_articulo'];
    $id_usuario = $_REQUEST['id_usuario'];
    $get_highlights = new GetDBOperation("TBL_CUSTOM_BLOGUI_BOOKMARK");
    $get_highlights->columns = ["ID", "ID_USUARIO", "ID_ARTICULO", "START_POSITION", "END_POSITION", "TEXTO_BOOKMARK", "ARCHIVADO", "MARCA_BOOKMARK"];
    $get_highlights->where = ["ID_ARTICULO" => $id_articulo, "ID_USUARIO" => $id_usuario];
    $response = $get_highlights->execute();
    if ($response["data"] == null) {
        http_response_code(404);
        print_r(json_encode(["response" => "error", "message" => "No bookmarks."]));
        die();
    }
    print_r(json_encode(["response" => "success", "data" => $response["data"]]));
}, "$entidad/get_bookmarks");
// ============== ARCHIVAR ARTICULO =====================
$router->map('PUT', "$entidad/archivar_articulo", function () {
    global $database, $response;

    $articulo_blogui = json_decode(file_get_contents("php://input"), true);
    error_log('Datos recibidos: ' . print_r($articulo_blogui, true));

    $id_articulo = isset($articulo_blogui['id_articulo']) ? $articulo_blogui['id_articulo'] : null;

    if ($id_articulo) {
        // Verificar si el artículo no está archivado y obtener su status
        $query_check = "SELECT ARCHIVADO, STATUS FROM TBL_CUSTOM_BLOGUI_ARTICULO WHERE ID = " . $id_articulo;
        $resultado_check = $database->query($query_check)->fetch();

        if ($resultado_check && $resultado_check['ARCHIVADO'] == 0) {
            // Registra la consulta de actualización para archivar el artículo
            $query = "UPDATE TBL_CUSTOM_BLOGUI_ARTICULO SET ARCHIVADO = 1 WHERE ID = " . $id_articulo;
            error_log('Consulta SQL: ' . $query);

            // Realiza la actualización
            $data = $database->update('TBL_CUSTOM_BLOGUI_ARTICULO', ['ARCHIVADO' => 1], ['ID' => $id_articulo]);

            if ($data) {
                // Solo actualizar notificaciones si el artículo está publicado (STATUS = 1)
                // Los borradores (STATUS = 0) y programados (STATUS = -1) no tienen notificaciones
                if ($resultado_check['STATUS'] == 1) {
                    $data_notifications = $database->update(
                        'TBL_CUSTOM_BLOGUI_NOTIFICACIONES',
                        ['ARCHIVADO' => 1],
                        ['ID_ARTICLE' => $id_articulo]
                    );
                }

                $response['status'] = 'success';
                $response['message'] = 'Artículo archivado exitosamente.';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error al intentar archivar el artículo.';
            }
        } else {
            // Si el artículo ya está archivado o no existe
            $response['status'] = 'error';
            $response['message'] = 'El artículo ya está archivado o no existe.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'El ID del artículo es requerido.';
    }

    echo json_encode($response);
}, $entidad . "put_archivar_articulos");

// ================== GET ALL USUARIOS ===========================
$router->map('GET', "$entidad/usuarios/all", function () {
    global $database;
    
    $usuario_actual = isset($_REQUEST["usuario_id"]) ? intval($_REQUEST["usuario_id"]) : null;
    
    // Obtener todos los usuarios activos
    $usuarios = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "NOMBRE", "USUARIO", "EMAIL", "BIOGRAFIA", "FOTO_PERFIL", "ACTIVO", "ID_INSTANCIA", "INSIGNIA", "OFICIAL"],
        ["ACTIVO" => 1]
    );
    
    // Filtrar usuarios bloqueados si hay usuario_id
    if ($usuario_actual) {
        $usuarios = filtrarUsuariosBloqueados($database, $usuarios, $usuario_actual);
    }
    
    // Agregar campo BLOQUEADO = false
    $usuarios = array_map(function($usuario) {
        $usuario["BLOQUEADO"] = false;
        return $usuario;
    }, $usuarios);
    
    // Mantener shuffle
    if (!empty($usuarios)) {
        $final = array_shift($usuarios);
        shuffle($usuarios);
        array_unshift($usuarios, $final);
    }
    
    $response = [
        "response" => "success", 
        "data" => $usuarios
    ];
    
    print_r(json_encode($response));
    die();
}, $entidad . 'get_all_usuarios');

// =============== GESTIÓN DE TOKENS Y VERIFICACIÓN DE USUARIOS ==================
$router->map('GET', "$entidad/usuarios/token/", function(){
    global $database, $INSTANCIA;
    $email = $_REQUEST["email"];
    $accion = isset($_REQUEST["accion"]) ? $_REQUEST["accion"] : "consultar"; 
    
    $response = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $token = "";
    
    if ($accion == "generar") {
        // Generar nuevo token
        $token_usuario = md5($email.microtime());
        
        $respuesta = $database->action(function($database) use ($INSTANCIA, &$email, &$token_usuario, &$codigo_error, &$mensaje_error, &$tipo_error)
        {
            $usuario = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                      [
                                          "TOKEN" => $token_usuario
                                      ],
                                      [
                                          "EMAIL" => $email,
                                          "ID_INSTANCIA" => $INSTANCIA
                                      ]
            );
            
            if (!$usuario->rowCount()) {
                $codigo_error = "BDS-000001";
                $mensaje_error = "Usuario no encontrado";
                $tipo_error = "CONSULTA SQL";
                return false;
            };
            
            $token = $token_usuario;
            return true;
        }, true);
        
        if ($respuesta) {
            $response = [
                "response" => "success",
                "message" => "Token generado exitosamente",
                "token" => $token
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "No se pudo generar la solicitud correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
            ];
        }
    } else {
        // Consultar token existente
        $respuesta = $database->action(function($database) use ($INSTANCIA, &$email, &$token, &$codigo_error, &$mensaje_error, &$tipo_error)
        {
            $consulta = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", 
                                        [
                                            "TOKEN"
                                        ],
                                        [
                                            "EMAIL" => $email,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
            );
            
            if (empty($consulta)) {
                $codigo_error = "BDS-000002";
                $mensaje_error = "Usuario no encontrado";
                $tipo_error = "CONSULTA SQL";
                return false;
            };
            
            $token = $consulta[0]["TOKEN"];
            return true;
        }, true);
        
        if ($respuesta) {
            $response = [
                "response" => "success",
                "message" => "Token consultado exitosamente",
                "token" => $token
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "No se pudo realizar la consulta correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
            ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."_usuarios_token");

// Endpoint para obtener usuarios con paginación 
$router->map('GET', "$entidad/usuarios", function() {
    global $database, $INSTANCIA;
    try {
        // Verificar autenticación y permisos (simplificado)
        // if (!$auth->isAuthenticated() || !$auth->hasPermission('admin_usuarios')) {
        //     http_response_code(403);
        //     echo json_encode([
        //         "status" => "error",
        //         "message" => "No tiene permisos para acceder a esta información"
        //     ]);
        //     return;
        // }
        
        // Parámetros de paginación
        $pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
        $porPagina = isset($_GET['limite']) ? min(100, max(10, intval($_GET['limite']))) : 20;
        $offset = ($pagina - 1) * $porPagina;
        
        $count_operation = new CountDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
        $total = $database->executeOperation($count_operation);
        
        $get_usuarios = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
        $get_usuarios->columns = ["ID", "NOMBRE", "EMAIL", "USUARIO", "VERIFICADO", "FECHA_CREACION"];
        $get_usuarios->pagination = [
            "limit" => $porPagina,
            "offset" => $offset
        ];
        $get_usuarios->orderBy = ["ID DESC"];
        
        $usuarios = $database->executeOperation($get_usuarios);
        
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $usuarios,
            "pagination" => [
                "page" => $pagina,
                "per_page" => $porPagina,
                "total_items" => $total,
                "total_pages" => ceil($total / $porPagina)
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Error al obtener usuarios: " . $e->getMessage()
        ]);
    }
});

// =============== EMAIL CONFIRMACIÓN BLOGUI ==================
$router->map('POST', "$entidad/confirmacion-email/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    $response = ["response" => "success", "message" => "Se ha enviado correctamente el email de confirmación"];
    
    $correo = $_REQUEST['correo'] ?? null;
    $nombre = $_REQUEST['nombre'] ?? "Usuario";
    
    if (!$correo) {
        $response = ["response" => "error", "message" => "El correo electrónico es obligatorio"];
        print_r(json_encode($response));
        return;
    }
    
    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => 'Blogui'
                ],
                'To' => [
                    [
                        'Email' => $correo,
                        'Name' => $nombre, 
                    ]
                ],
                'TemplateID' => 6984706, 
                'TemplateLanguage' => true,
                'Subject' => 'Confirmación de correo Blogui',
                'Variables' => [
                    'name' => $nombre, 
                ]
            ]
        ]
    ];
    
    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
    
    $envio_response = $email_result->getData()['Messages'][0];
    if ($envio_response['Status'] === 'success') {
        $response['message'] = 'Se ha enviado el email de confirmación exitosamente';
    } else {
        $codigo_error = "SOP-000001";
        $mensaje_error = "No se logró enviar un correo a " . $correo;
        $tipo_error = "VALIDACION DATA OBTENIDA ";
        
        $response['response'] = 'error';
        $response['message'] = $mensaje_error;
        $response['codigo_error'] = $codigo_error;
        $response['tipo_error'] = $tipo_error;
        $response['data'] = ['email_info' => $envio_response]; 
        
        return false;
    }
    
    print_r(json_encode($response));
}, $entidad . "_confirmacion_email");

// =============== EMAIL PASSWORD TOKEN DE CUENTA (MailJet) BLOGUI==================

$router->map('GET', "$entidad/password_token/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $tabla_token = "TBL_CUSTOM_BLOGUI_CLAVE_INICIO_SESION";

    // Mensaje de error 
    $response = ['response' => 'error', 'message' => 'No se ha enviado el correo del código'];

    $correo = $_REQUEST['email'];

    // Template de confirmación de Mailjet
    $mailjet_key = "MailjetTemplateIdCodigo";
    $template_config = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
        "ID_INSTANCIA" => $INSTANCIA,
        "KEY" => $mailjet_key
    ]);

    $template_info = json_decode($template_config, true);
    $template_id = $template_info['template_id'];

    // Obtener datos del usuario
    $get_usuario = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
    $get_usuario->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "EMAIL", "FECHA_CREACION", "BIOGRAFIA", "USUARIO"];
    $get_usuario->where = ["TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL" => $correo];

    $resUsuario = $get_usuario->execute();

    if ($resUsuario["data"] != null) {
        $usuario = $resUsuario["data"][0];

        // Token de inicio de sesion

        $token = random_int(0, 999999); // Token aleatorio
        $token = str_pad($token, 6, "0", STR_PAD_LEFT); // Asegurar que el token tenga 6 caracteres


        $get_token_usuario = new GetDBOperation($tabla_token);
        $get_token_usuario->columns = ["ID", "CLAVE"];
        $get_token_usuario->where = [$tabla_token . ".ID_USUARIO" => $usuario["ID"]];
        $resToken = $get_token_usuario->execute();

        // Datos del token
        $nuevo_token = [
            'ID_USUARIO' => $usuario["ID"],
            'CLAVE' => $token
        ];

        if ($resToken["data"] == null) {
            // Insertamos el nuevo usuario
            $database->insert($tabla_token, $nuevo_token);
            if ($database->error()[2]) { //error en db
                $response["response"]    =    "error";
                $response["message"]    =    "Hubo un error al crear el código, intentelo mas tarde.";
                $response["errors"]        =    $database->error()[2];
                print_r(json_encode($response));
                die();
            } else {
                $pass = true;
            }
        } else {
            $db_token = $database->update(
                $tabla_token,
                $nuevo_token,
                ["ID" => $resToken["data"][0]["ID"], "ID_USUARIO" => $usuario["ID"]]
            );

            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => $database->error()[2]];
                print_r(json_encode($response));
                die();
            }

            if ($db_token->rowCount() > 0) {
                $pass = true;
            } else {
                $pass = false;
            }
        }

        if ($pass) {
            // Codigo creado exitosamente enviar correo al usuario

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreply@clevertechnology.com.mx',
                            'Name' => 'Blogui'
                        ],
                        'To' => [
                            [
                                'Email' => $usuario["EMAIL"],
                                'Name' => $usuario["NOMBRE"]
                            ]
                        ],
                        'TemplateID' => $template_id,
                        'TemplateLanguage' => true,
                        'Subject' => $template_info['asunto'],
                        'Variables' => [
                            'nombre' => $usuario["NOMBRE"],
                            'codigo_verificacion' => $token
                        ]
                    ]
                ]
            ];

            // Enviar el correo 
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            // Verificar si el correo se envió exitosamente
            if ($envio_response['Status'] === 'success') {
                $response['response'] = 'success';
                $response['message'] = 'Se ha enviado el correo del codigo de acceso';
            } else {
                $response['message'] = 'Error al enviar el correo del codigo de acceso';
            }
        } else {
            $response['message'] = 'Error al crear código de acceso';
        }
    } else {
        $response['message'] = 'El correo ingresado no está registrado';
    }

    // Responder con el resultado
    print_r(json_encode($response));
}, $entidad . "password_token");

// =============== LOGIN NORMAL PARA USUARIOS BLOGUI  ==================
$router->map( 'GET', "$entidad/login/usuarios/blogui/", function(){
    global $database, $TOKEN, $INSTANCIA;

    $email = $_REQUEST["email"];
    $pass = $_REQUEST["pass"];

    $response = array(); 
    $data = array();
    $cliente = array();
     //print_r("$TOKEN - $INSTANCIA");
    $data = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
        [
            "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS" => ["EMAIL" => "EMAIL", "ID_INSTANCIA" => "ID_INSTANCIA"]
        ], //INNER JOIN
        [
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO",
            "TBL_SUPERADMIN_INSTANCIAS.ID(ID_INSTANCIA)",
            "TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
            "TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
            "TBL_SUPERADMIN_INSTANCIAS.HASH",
            "TBL_SUPERADMIN_INSTANCIAS.CSS",
                
        ], // SELECT
        [
            "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL"=>$email,
            "TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA"=>$INSTANCIA,
            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO"=>0
        ] //WHERE
    );

    $variable_global = $database -> select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "LOGIN_SITIO",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "VALIDAR_CLIENTE_USUARIO_PUBLICO"
                                    ]
    );

    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $cliente = false;
    
    if($variable_global)
    {
        $variable_global = array_reduce($variable_global, function($variable, $variable_arreglo)
        {
            if($variable_arreglo["TIPO_DATO"] == "boolean")
            {
                $variable[$variable_arreglo["CLAVE"]] = filter_var($variable_arreglo["VALOR"], FILTER_VALIDATE_BOOLEAN);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "integer")
            {
                $variable[$variable_arreglo["CLAVE"]] = intval($variable_arreglo["VALOR"]);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "decimal")
            {
                $variable[$variable_arreglo["CLAVE"]] = floatval($variable_arreglo["VALOR"]);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "array")
            {
                $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);;
            }
            else
            {
                $variable[$variable_arreglo["CLAVE"]] = $variable_arreglo["VALOR"];
            }
            return $variable;
        }, array());

        if($variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"])
        {
            $cliente = $database->has(
                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", //FROM
                [
                    "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"]
                ], // LEFT JOIN
                [
                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_USUARIO_PUBLICO" => $data["ID_USUARIO"],
                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO" => 0,
                ] // WHERE
            );
        }
    }


    // print_r($database->last());
    $verify = password_verify($pass, $data["PASSWORD"]);

    if ( ! $data ) {
        $response["response"]	=	"error";
        $response["message"]	=	"No existe una cuenta activa con ese correo electrónico";
    }
    else if ( ! $verify ) {
        $response["response"]	=	"error";
        $response["message"]	=	"Login inválido, vuelva a escribir su contraseña";
    }
    else if ( ! $cliente && $variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"]) {
        $response["response"]	=	"error";
        $response["message"]	=	"No existe una cuenta activa con ese correo electrónico";
    }
    else if ($database->error()[2]) { //error en db
        $response["response"]	=	"error";
        $response["message"]	=	"Error al intentar obtener datos";
        $response["errors"]		=	$database->error()[2];
    }
    else{
        unset($data["PASSWORD"]);
    
        $hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
        $sesion = [
            "ID_USUARIO"=>$data["ID_USUARIO"],
            "ACTIVA"=>1,
            "HASH"=>$hash
        ];
        $database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
        valida_error_medoo_and_die();
        $data["HASH"] = $hash;

        $response["response"]	=	"success";
        $response["message"]	=	"Login correcto";
        $response["data"]		=	$data;	
    }

    print_r(json_encode($response));
}, $entidad."_login_usuarios_blogui");

// =============== UPDATE PASSWORD USUARIOS BLOGUI ==================

$router->map( 'PUT', "$entidad/password/usuarios/blogui/", function(){
    global $database, $TOKEN, $INSTANCIA;

    $response	=	array(); 
    $json 		= 	file_get_contents("php://input"); 
    $objeto 	= 	json_decode($json); 

    $token = $objeto->TOKEN;
    $password = $objeto->PASSWORD;

    if (is_null($token) or $token == "") { //error en db
        $response["response"]	=	"error";
        $response["message"]	=	"Token inválido";
        print(json_encode($response));
        die();
    }

    if (is_null($password) or $password == "") { //error en db
        $response["response"]	=	"error";
        $response["message"]	=	"Password inválido";
        print(json_encode($response));
        die();
    }

    $validation = (preg_match('/[A-Z]+/', $password) && preg_match('/[\d]+/', $password) && strlen($password) >= 8);

    if (!$validation) {
        $response["response"]	=	"error";
        $response["message"]	=	"Password no cumple los parámetros de seguridad";
        print(json_encode($response));
        die();
    }

    $response = array(); 
    $password = password_hash($password, PASSWORD_DEFAULT);

    $respuesta = $database->action(function($database) use ($password, $token, &$data_publicos, &$data_blogui)
    {
        // Actualizar en TBL_WEBSITE_USUARIOS_PUBLICOS
        $data_publicos = $database->update(
            "TBL_WEBSITE_USUARIOS_PUBLICOS", 
            [
                "PASSWORD" => $password,
                "TOKEN" => NULL,
            ], 
            ["TOKEN"=>$token] 
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           return false;
        }

        // Si se actualizó en usuarios públicos, también actualizar en blogui
        if($data_publicos->rowCount() > 0)
        {
            // Obtener el EMAIL del usuario desde TBL_WEBSITE_USUARIOS_PUBLICOS
            $usuario_info = $database->get(
                "TBL_WEBSITE_USUARIOS_PUBLICOS",
                ["EMAIL"],
                ["TOKEN" => $token]
            );

            if($usuario_info && $usuario_info["EMAIL"])
            {
                // Actualizar en TBL_CUSTOM_BLOGUI_USUARIOS
                $data_blogui = $database->update(
                    "TBL_CUSTOM_BLOGUI_USUARIOS", 
                    [
                        "PASSWORD" => $password,
                    ], 
                    [
                        "EMAIL" => $usuario_info["EMAIL"],
                        "ID_INSTANCIA" => $INSTANCIA
                    ] 
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                   return false;
                }
            }
        }

        return true;
    }, true);

    if(!$respuesta)
    {
        $response["response"]	=	"error";
        $response["message"]	=	"Error al actualizar password";
        print(json_encode($response));
        die();
    }

    if ($data_publicos->rowCount()) {
        $response["response"]	=	"success";
        $response["message"]	=	"Password actualizado";	
    }
    else {
        $response["response"]	=	"error";
        $response["message"]	=	"Usuario no encontrado";
    }
    print(json_encode($response));

}, $entidad."_update_password_usuarios_blogui");

// =============== EMAIL PASSWORD TOKEN DE CUENTA (MailJet) BLOGUI==================
$router->map('POST', "$entidad/login_password_token", function () {
    global $database, $INSTANCIA;
    $tabla_token = "TBL_CUSTOM_BLOGUI_CLAVE_INICIO_SESION";
    // Mensaje de error 
    $response = ['response' => 'error', 'message' => 'El correo no esta registrado en Blogui'];
    // Datos del usuario
    $correo = $_REQUEST['email'];
    $token = $_REQUEST['token'];
    // Obtener datos del usuario
    $usuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
        [
            "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
            "[<]TBL_CUSTOM_BLOGUI_USUARIOS" => ["EMAIL" => "EMAIL"] // LEFT JOIN
        ], //INNER JOIN
        [
            "TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
            "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
            "TBL_SUPERADMIN_INSTANCIAS.ID",
            "TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
            "TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
            "TBL_SUPERADMIN_INSTANCIAS.HASH",
            "TBL_SUPERADMIN_INSTANCIAS.CSS",
            "TBL_CUSTOM_BLOGUI_USUARIOS.ID(BLOGUI_ID)",
            "TBL_CUSTOM_BLOGUI_USUARIOS.TERMINOS_ACEPTADOS"

        ], // SELECT
        ["TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL" => $correo, "TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0 ] //WHERE
    );

    if (!$usuario) {
        print_r(json_encode($response));
        return;
    }
    // Obtener el token del usuario activo
    $columns = ["ID", "CLAVE"];
    // Que no sea mayor a 20 minutos para que sea un token activo
    $where = [$tabla_token . ".ID_USUARIO" => $usuario["BLOGUI_ID"], $tabla_token . ".FECHA_ACTUALIZACION[>=]" => date("Y-m-d H:i:s", strtotime("-20 minutes"))];
    $db_toke = $database->get($tabla_token, $columns, $where);

    // verificar si el usuario tiene un token activo
    if (!$db_toke) {
        $response["message"] = "Código de validacion activo no encontrado intentelo de nuevo";
        print_r(json_encode($response));
        return;
    }

    // validar si el codigo (token) es el mismo
    if ($db_toke["CLAVE"] != $token) {
        $response["message"] = "Código de validacion incorrecto intentelo de nuevo";
        print_r(json_encode($response));
        return;
    }

    // validar que no haya un error en la base de datos
    if ($database->error()[2]) {
        $response["message"] = "Error al solicitar los datos intentelo de nuevo";
        print_r(json_encode($response));
        return;
    }

    $hash = md5(date("YmdHmi") . $usuario["ID_USUARIO"]);
    $sesion = [
        "ID_USUARIO" => $usuario["ID_USUARIO"],
        "ACTIVA" => 1,
        "HASH" => $hash
    ];
    $database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
    valida_error_medoo_and_die();

    unset($usuario["BLOGUI_ID"]);
    $usuario["HASH"] = $hash;

    $response["response"]    =    "success";
    $response["message"]    =    "Login correcto";
    $response["data"]        =    $usuario;

    print_r(json_encode($response));
}, $entidad . "login_password_token");

// =============== CATEGORIAS ENDPOINT =============================================
$router->map('GET', "$entidad/categorias/getAll", function () {
    global $database;
    $table = "TBL_CUSTOM_BLOGUI_CATEGORIA";
    $columns = ["NOMBRE", "ID", "IMAGEN_URL"]; 
    $where = ["ARCHIVADO" => 0]; 
    $categories = $database->select($table, $columns, $where); // <-- Se pasa el filtro $where
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "message" => "datos recuperados", "data" => $categories];
    }

    print_r(json_encode($response));
}, $entidad . "_categorias_getAll");


$router->map('PUT', "$entidad/categorias/getByName", function () {
    global $database;
    $table = "TBL_CUSTOM_BLOGUI_CATEGORIA";
    $columns = ["NOMBRE", "ID"];
    $json = file_get_contents("php://input");
    $elements = json_decode($json, true);
    $nombre = strtoupper($elements['nombre']);

    $category = $database->get($table, $columns, ["NOMBRE" => $nombre]);
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "message" => "datos recuperados", "data" => $category];
    }
    // Si no se encontro entonces se crea
    if (!$category) {

        // se inserta y se toma el id generado
        $database->insert($table, ['NOMBRE' => $nombre]);

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "error" => $database->error()[2]];
        } else {

            // se busca por medio del nombre
            $category = $database->get($table, $columns, ["NOMBRE" => $nombre]);

            $response = ["response" => "success", "message" => "Categoria creada", "data" => $category];
            http_response_code(201);
        }
    }

    print_r(json_encode($response));
}, $entidad . "_categorias_getByName");

// ================== GET ALL CATEGORIAS POR USUARIO ===========================
$router->map('GET', "$entidad/categoria_usuario/[i:id_usuario]", function ($id_usuario) {
    $get_categorias = new GetDBOperation("TBL_CUSTOM_BLOGUI_CATEGORIAS_INTERES");

    $get_categorias->columns = ["ID", "ID_USUARIO", "ID_CATEGORIA", "ID_INSTANCIA"];
    $get_categorias->where = ["ID_USUARIO" => $id_usuario, "ARCHIVADO" => 0];

    $response = $get_categorias->execute();

    $final = array_shift($response["data"]);
    shuffle($response["data"]);
    array_unshift($response["data"], $final);
    print_r(json_encode($response));

    die();
}, $entidad . '_categoria_usuario');

// ================== CREATE CATEGORIA FAVORITA ===========================
$router->map('POST', "$entidad/add", function () {
    global $database, $INSTANCIA, $usuario_blogui, $response;
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data["id_usuario"]) || !isset($data["id_categoria"])) {
        echo json_encode(["response" => "error", "message" => "Faltan datos requeridos"]);
        die();
    }

    $insert_categoria = new InsertDBOperation("TBL_CUSTOM_BLOGUI_CATEGORIAS_INTERES", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $data["id_usuario"],
        "ID_CATEGORIA" => $data["id_categoria"],
    ]);

    $response = $insert_categoria->execute();
    $final = array_shift($response["data"]);
    shuffle($response["data"]);
    array_unshift($response["data"], $final);
    print_r(json_encode($response));
}, $entidad . '_add');

// ================== DELETE (ARCHIVAR) CATEGORIA FAVORITA ===========================
$router->map('DELETE', "$entidad/eliminar_categoria/[i:id]", function ($id) {
    global $database;
    
    $result = $database->update("TBL_CUSTOM_BLOGUI_CATEGORIAS_INTERES", 
        ["ARCHIVADO" => 1], 
        ["ID" => $id]
    );
    
    if ($result && $result->rowCount() > 0) {
        $response = ["response" => "success", "message" => "Categoría archivada correctamente"];
    } else {
        $response = ["response" => "error", "message" => "No se pudo archivar la categoría"];
    }
    print_r(json_encode(["response" => "success", "message" => "Categoría eliminada", "data" => $response]));
    die();
}, $entidad . '_delete');

// ================== GET IF NEED FILL THE CATEGORY FORM ===========================
$router->map('GET', "$entidad/need_fill_category_form/[i:id_usuario]", function ($id_usuario) {
    global $database;
    $categorias_interes_table = "TBL_CUSTOM_BLOGUI_CATEGORIAS_INTERES";
    $where_categorias = [
        "ID_USUARIO" => $id_usuario,
        "ARCHIVADO" => 0
    ];

    $response_categorias = $database->has($categorias_interes_table, $where_categorias);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "message" => "datos recuperados", "need" => !$response_categorias];
    }

    print_r(json_encode($response));
}, $entidad . "_need_fill_category_form");

// ================== CREATE CATEGORY PREFERENCE ===========================

$router->map('POST', "$entidad/create_preference_categories", function () {
    global $database, $INSTANCIA;

    $categorias_interes_table = "TBL_CUSTOM_BLOGUI_CATEGORIAS_INTERES";
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data["ID_USUARIO"]) || !isset($data["CATEGORIAS"]) || empty($data["PREFERENCIA"])) {
        print_r(json_encode(["response" => "error", "message" => "Faltan datos requeridos"]));
        die();
    }
    $preferences = [
        "ID_USUARIO" => $data["ID_USUARIO"],
        "ID_INSTANCIA" => $INSTANCIA,
        "LONGITUD" => $data["PREFERENCIA"],
        "ID_CATEGORIA1" => isset($data["CATEGORIAS"][0]) ? $data["CATEGORIAS"][0] : null,
        "ID_CATEGORIA2" => isset($data["CATEGORIAS"][1]) ? $data["CATEGORIAS"][1] : null,
        "ID_CATEGORIA3" => isset($data["CATEGORIAS"][2]) ? $data["CATEGORIAS"][2] : null,
        "ID_CATEGORIA4" => isset($data["CATEGORIAS"][3]) ? $data["CATEGORIAS"][3] : null,
    ];

    $database->insert($categorias_interes_table, $preferences);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = ["response" => "success", "message" => "preferencias creadas"];
    }

    print_r(json_encode($response));
}, $entidad . '_create_preference_categories');

// ================== GET COLOR BLOGUI ===========================
$router->map('GET', "$entidad/color", function () {
    $get_articulo_blogui = new GetDBOperation("TBL_CUSTOM_BLOGUI_ARTICULO_COLOR");

    $get_articulo_blogui->columns =  ["ID", "NOMBRE", "VALOR_HEX"];

    $response = $get_articulo_blogui->execute();

    print_r(json_encode($response));
    die();
}, $entidad . 'get_color');

// ================ GET LIKE NOTIFICATIONS =======================
$router->map('GET', "$entidad/user/like-notifications/", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];
    $date = date('Y-m-d', strtotime('-1 month'));
    $notifications = array();

    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_usuario, &$notifications, &$date) {
        $notifications = $database->query(
            "SELECT 
                a.ID,
                a.TITULO,
                a.LIKES,
                u.USUARIO,
                u.FOTO_PERFIL,
                n.TIPO,
                n.VISTO,
                n.NUEVA,
                n.ID as NOTIFICATION_ID,
                l.FECHA_MODIFCACION AS FECHA_MODIFICACION
            FROM (
                SELECT l1.ID_ARTICULO, l1.FECHA_MODIFCACION, l1.ID_USUARIO
                FROM TBL_CUSTOM_BLOGUI_LIKE l1
                INNER JOIN (
                    SELECT ID_ARTICULO, MAX(FECHA_MODIFCACION) AS FECHA_MAX
                    FROM TBL_CUSTOM_BLOGUI_LIKE
                    WHERE ARCHIVADO = 0
                    GROUP BY ID_ARTICULO
                ) latest 
                ON l1.ID_ARTICULO = latest.ID_ARTICULO 
                AND l1.FECHA_MODIFCACION = latest.FECHA_MAX
            ) l
            INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES n 
                ON n.ID_ARTICLE = l.ID_ARTICULO AND n.FROM_USER = l.ID_USUARIO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON l.ID_USUARIO = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON l.ID_ARTICULO = a.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'like'
                AND n.ARCHIVADO = 0
                AND l.FECHA_MODIFCACION > :fecha
            ORDER BY l.FECHA_MODIFCACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $date
            ]
        )->fetchAll();

        if(!$notifications) {
            $codigo_error = "BDS-000002";
            $mensaje_error = "No existen artículos con notificaciones actualmente";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "message" => "Notificaciones recuperadas",
            "data" => $notifications
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "No se pudo generar la solicitud correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_like_notifications");

// ================ GET HAS NEW NOTIFICATIONS ====================
$router->map('GET', "$entidad/user/notifications/new/", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"] ?? null;

    if (!$id_usuario) {
        echo json_encode([
            "response" => "error",
            "message"  => "Falta el parámetro id_usuario"
        ]);
        die();
    }

    $nuevas_not   = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (
        &$codigo_error,
        &$mensaje_error,
        &$id_usuario,
        &$nuevas_not
    ) {

        $oneMonthAgo = date('Y-m-d H:i:s', strtotime('-1 month'));
        $now         = date('Y-m-d H:i:s');
        $total       = 0;

        // ================= LIKE NOTIFICATIONS =================
        $likeCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM (
                SELECT l1.ID_ARTICULO, l1.FECHA_MODIFCACION, l1.ID_USUARIO
                FROM TBL_CUSTOM_BLOGUI_LIKE l1
                INNER JOIN (
                    SELECT ID_ARTICULO, MAX(FECHA_MODIFCACION) AS FECHA_MAX
                    FROM TBL_CUSTOM_BLOGUI_LIKE
                    WHERE ARCHIVADO = 0
                    GROUP BY ID_ARTICULO
                ) latest 
                ON l1.ID_ARTICULO = latest.ID_ARTICULO 
                AND l1.FECHA_MODIFCACION = latest.FECHA_MAX
            ) l
            INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES n 
                ON n.ID_ARTICLE = l.ID_ARTICULO AND n.FROM_USER = l.ID_USUARIO
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = l.ID_USUARIO 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = l.ID_USUARIO 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'like'
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND l.FECHA_MODIFCACION > :fecha
                AND l.FECHA_MODIFCACION <= :now
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();

        $total += (int)$likeCount;

        // ================= FOLLOW NOTIFICATIONS =================
        $followCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'follow'
                AND n.ARCHIVADO = 0
              AND n.NUEVA = 1
              AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();

        $total += (int)$followCount;

        // ================= COMMENT / REPLY / LIKE-COMMENT =================
        $commentCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c ON n.ID_COMMENT = c.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND c.ARCHIVADO = 0
                AND n.TIPO IN ('comment', 'reply', 'like-comment')
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();

        $total += (int)$commentCount;

        // ================= MENTION NOTIFICATIONS =================
        $mentionCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.TIPO IN ('mention-blogui', 'mention-blogui-comment', 'mention-user', 'mention-user-comment')
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND a.STATUS = 1
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();

        $total += (int)$mentionCount;

        // ================= CHALLENGE NOTIFICATIONS =================
        $challengeCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGES c ON n.ID_CHALLENGE = c.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.TIPO IN (
                    'challenge-notification',
                    'challenge-inscription',
                    'challenge-podium',
                    'challenge-ended',
                    'challenge-first-reminder',
                    'challenge-second-reminder'
                )
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();
        $total += (int)$challengeCount;

        // ================= BLOGUI-PUBLISHED NOTIFICATIONS =================
        $publishedCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'blogui-published'
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND a.STATUS = 1
                AND a.ARCHIVADO = 0
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();
        $total += (int)$publishedCount;

        // ================= INSIGNIA-ACEPTADA NOTIFICATIONS COUNT =================
        $insigniaAceptadaCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'insignia'
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchColumn();
        $total += (int)$insigniaAceptadaCount;

        // ================= APPROVED-CATEGORY =================
        $categoriaAprobadaCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS s 
                ON s.ID_USUARIO = n.ID_USUARIO
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.TIPO = 'approved-category'
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND s.ESTATUS = 'APROBADO'
                AND s.ARCHIVADO = 0",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();
        $total += (int)$categoriaAprobadaCount;

        // ================= FOLLOWER-NEW-CATEGORY =================
        $followerNewCategoryCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.TIPO = 'follower-new-category'
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();
        $total += (int)$followerNewCategoryCount;

        // ================= REQUEST-ACCESS =================
        $requestAccessCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.TIPO = 'request-access'
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();
        $total += (int)$requestAccessCount;

        // ================= GROUP NOTIFICATIONS (NUEVO) =================
        $groupCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO IN (
                    'GROUP_JOIN_PUBLIC', 
                    'GROUP_REQUEST_PRIVATE', 
                    'GROUP_ACCEPT_PRIVATE',
                    'group-publication'
                )
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchColumn();

        $total += (int)$groupCount;

        // ================= CHAT NOTIFICATIONS =================
        $chatMessageCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'chat-message'
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchColumn();

        $total += (int)$chatMessageCount;

        // ================= CUSTOM NOTIFICATIONS =================
        global $INSTANCIA;
        $customCount = $database->query(
            "SELECT COUNT(*) AS total
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS p
                ON n.ID_PLANTILLA = p.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ID_INSTANCIA = :id_instancia
                AND n.TIPO = 'custom'
                AND n.ARCHIVADO = 0
                AND n.NUEVA = 1
                AND n.VISTO = 0
                AND n.FECHA_CREACION >= :fecha
                AND n.FECHA_CREACION <= :now
                AND n.ID_PLANTILLA IS NOT NULL
                AND p.ARCHIVADO = 0
                AND p.ACTIVO = 1",
            [
                ":id_usuario" => $id_usuario,
                ":id_instancia" => $INSTANCIA,
                ":fecha" => $oneMonthAgo,
                ":now" => $now
            ]
        )->fetchColumn();

        $total += (int)$customCount;

        $nuevas_not = $total;
        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message"  => $nuevas_not > 0
                ? "Existen nuevas notificaciones"
                : "No hay notificaciones nuevas",
            "data" => [
                "NOTIFICACIONES_NUEVAS" => $nuevas_not
            ]
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message"  => "Error: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ]);
    }

    die();
}, $entidad."_new_notifications");


// ================ PUT VIEWED NOTIFICATIONS ======================
$router->map('PUT', "$entidad/user/notifications/viewed/", function(){
    global $database;
    $data = json_decode(file_get_contents("php://input"), true);
    $id_usuario = $data["id_usuario"];
    $notificaciones = array();

    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_usuario, &$notificaciones) {
        $notificaciones = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                            [
                                                "ID_USUARIO" => $id_usuario,
                                                "TIPO[!]" => NULL,
                                                "VISTO" => 0,
                                                "ARCHIVADO" => 0
                                            ]    
        );

        if(!$notificaciones) 
        {
            $codigo_error = "BDS-000004";
            $mensaje_error = "No hay notificaciones nuevas";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                        [
                            "VISTO" => 1,
                            "NUEVA" => 0
                        ],
                        [
                            "ID_USUARIO" => $id_usuario,
                            "TIPO[!]" => NULL,
                            "VISTO" => 0,
                            "ARCHIVADO" => 0
                        ]
        );

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
            "response" => "success",
            "message" => "Notificaciones vistas"
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "message" => "No se pudo generar la solicitud correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ];
    }
    
    print_r(json_encode($response));
}, $entidad . '_user_notifications_put');

// ================ PUT CHAT NOTIFICATION AS VIEWED ============================
$router->map('PUT', "$entidad/user/notifications/chat-seen", function() {
    global $database, $INSTANCIA;
    
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    $id_usuario = $data['id_usuario'] ?? null;
    $from_user = $data['from_user'] ?? null;
    
    if (!$id_usuario || !$from_user) {
        echo json_encode(["response" => "error", "message" => "Faltan parámetros"]);
        die();
    }
    
    $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
        "VISTO" => 1,
        "NUEVA" => 0
    ], [
        "ID_USUARIO" => $id_usuario,
        "FROM_USER" => $from_user,
        "TIPO" => "chat-message",
        "ARCHIVADO" => 0
    ]);
    
    echo json_encode(["response" => "success", "message" => "Notificación marcada como vista"]);
    die();
    
}, $entidad."_chat_notification_seen");

// ================ PUT MARK SINGLE NOTIFICATION AS READ ================
$router->map('PUT', "$entidad/user/notification/mark-read/", function(){
    global $database;
    $data = json_decode(file_get_contents("php://input"), true);
    $id_notification = $data["id"];
    
    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_notification) {
        // Verificar que la notificación existe
        $exists = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                [
                                    "ID" => $id_notification,
                                    "ARCHIVADO" => 0
                                ]    
        );

        if(!$exists) 
        {
            $codigo_error = "BDS-000005";
            $mensaje_error = "No se encontró la notificación";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Obtener la fecha de modificación actual para mantenerla
        $current_fecha_modificacion = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", "FECHA_MODIFICACION", ["ID" => $id_notification]);
        
        // Marcar la notificación como vista
        $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                        [
                            "VISTO" => 1,
                            "NUEVA" => 0,
                            "FECHA_MODIFICACION" => $current_fecha_modificacion
                        ],
                        [
                            "ID" => $id_notification,
                            "ARCHIVADO" => 0
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000006 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
            "response" => "success",
            "message" => "Notificación marcada como vista"
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "message" => "No se pudo marcar la notificación como vista: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ];
    }
    
    print_r(json_encode($response));
}, $entidad . '_mark_single_notification_read');

// ================ GET FOLLOW NOTIFICATIONS ============================
$router->map('GET', "$entidad/user/follow-notifications/", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];
    $notificaciones = array();

    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_usuario, &$notificaciones)
    {
        // Obtener notificaciones de tipo "follow" que no estén archivadas
        $notificaciones = $database->select("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                                      [
                                          "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["FROM_USER" => "ID"]
                                      ],
                                      [
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FROM_USER",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_MODIFICACION",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.VISTO",
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.NUEVA",
                                          "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                                          "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                                          "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL"
                                      ],
                                      [
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO" => $id_usuario,
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ARCHIVADO" => 0,
                                          "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO" => "follow",
                                          "ORDER" => ["TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_CREACION" => "DESC"]
                                      ]
        );

        if(!$notificaciones) {
            $codigo_error = "BDS-000004";
            $mensaje_error = "No existen notificaciones de seguidores actualmente";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "message" => "Notificaciones de seguidores recuperadas",
            "data" => $notificaciones
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "No se pudo generar la solicitud correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ];
    }

    print_r(json_encode($response));
    die();
}, $entidad."_follow_notifications");

// ================ GET COMMENT NOTIFICATIONS ============================

$router->map('GET', "$entidad/user/comment-notifications", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];
    $notifications = array();

    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_usuario, &$notifications)
    {
        $oneMonthAgo = date('Y-m-d H:i:s', strtotime('-1 month'));

        $notifications = $database->select("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["FROM_USER" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICLE" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_COMENTARIO" => ["ID_COMMENT" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FROM_USER",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_ARTICLE",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_COMMENT",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_MODIFICACION",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.NUEVA",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.VISTO",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO" => $id_usuario,
                    "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ARCHIVADO" => 0, // notificación no archivada
                    "TBL_CUSTOM_BLOGUI_COMENTARIO.ARCHIVADO" => 0, // comentario no archivado
                    "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO" => ["comment", "reply", "like-comment"],
                    "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_CREACION[>=]" => $oneMonthAgo
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_CREACION" => "DESC"]
            ]
        );

        if(!$notifications) {
            $codigo_error = "BDS-000005";
            $mensaje_error = "No comments notifications found";
            $tipo_error = "SQL QUERY";
            return false;
        }

        return true;

    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "message" => "Comment and reply notifications retrieved successfully",
            "data" => $notifications
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "Could not generate request correctly: <br> ERROR CODE: <b>".$codigo_error."</b> <br> Message: <b>".$mensaje_error."</b>"
        ];
    }

    print_r(json_encode($response));
    die();
}, $entidad."_comment_notifications");

// ================ GET CONVERSACIONES POR USUARIO ============================
$router->map('GET', "$entidad/user/conversaciones", function() {
    global $database, $INSTANCIA;
    
    $id_usuario = $_REQUEST["id_usuario"] ?? null;
    
    if (!$id_usuario) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "ID de usuario es requerido"];
        print_r(json_encode($response));
        die();
    }
    
    $get_conversaciones = new GetDBOperation("TBL_CUSTOM_BLOGUI_CONVERSACIONES");
    
    $get_conversaciones->join = [
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS(U1)" => ["ID_USUARIO_1" => "ID"],
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS(U2)" => ["ID_USUARIO_2" => "ID"]
    ];
    
    $get_conversaciones->columns = [
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_1", 
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_2",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_ULTIMO_MENSAJE",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_MENOR",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_MAYOR", 
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ES_GRUPO",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.FECHA_CREACION",
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.FECHA_ACTUALIZACION",
        "U1.NOMBRE(NOMBRE_USUARIO_1)",
        "U1.USUARIO(USERNAME_USUARIO_1)",
        "U1.FOTO_PERFIL(FOTO_USUARIO_1)",
        "U1.ACTIVO(ACTIVO_USUARIO_1)",
        "U1.OFICIAL(OFICIAL_USUARIO_1)",
        "U2.NOMBRE(NOMBRE_USUARIO_2)",
        "U2.USUARIO(USERNAME_USUARIO_2)",
        "U2.FOTO_PERFIL(FOTO_USUARIO_2)",
        "U2.ACTIVO(ACTIVO_USUARIO_2)",
        "U2.OFICIAL(OFICIAL_USUARIO_2)"
    ];
    
    // Primero obtener IDs de usuarios bloqueados
    $usuarios_bloqueados = $database->select(
        "TBL_CUSTOM_BLOGUI_BLOQUEOS",
        ["ID_USUARIO_QUE_BLOQUEA", "ID_USUARIO_BLOQUEADO"],
        [
            "OR" => [
                "ID_USUARIO_QUE_BLOQUEA" => $id_usuario,
                "ID_USUARIO_BLOQUEADO" => $id_usuario
            ],
            "ARCHIVADO" => 0
        ]
    );
    
    // Crear array de IDs bloqueados
    $ids_bloqueados = [];
    foreach ($usuarios_bloqueados as $bloqueo) {
        if ($bloqueo["ID_USUARIO_QUE_BLOQUEA"] == $id_usuario) {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_BLOQUEADO"];
        } else {
            $ids_bloqueados[] = $bloqueo["ID_USUARIO_QUE_BLOQUEA"];
        }
    }
    
    // Construir condiciones WHERE
    $where_conditions = [
        "OR" => [
            "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_1" => $id_usuario,
            "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ID_USUARIO_2" => $id_usuario
        ],
        "TBL_CUSTOM_BLOGUI_CONVERSACIONES.ARCHIVADO" => 0
    ];
    
    // NO excluir conversaciones con usuarios bloqueados - las mostraremos con información modificada
    
    $where_conditions["ORDER"] = ["TBL_CUSTOM_BLOGUI_CONVERSACIONES.FECHA_ACTUALIZACION" => "DESC"];
    
    $get_conversaciones->where = $where_conditions;
    
    $response = $get_conversaciones->execute();
    
    if ($response["response"] === "success" && !empty($response["data"])) {
        foreach ($response["data"] as $key => &$conversacion) {
            // ===================== REEMPLAZAR USUARIOS INACTIVOS =====================
            if (isset($conversacion["ACTIVO_USUARIO_1"]) && $conversacion["ACTIVO_USUARIO_1"] != 1) {
                $conversacion["NOMBRE_USUARIO_1"] = "Cuenta Eliminada";
                $conversacion["USERNAME_USUARIO_1"] = null;
                $conversacion["FOTO_USUARIO_1"] = null;
            }

            if (isset($conversacion["ACTIVO_USUARIO_2"]) && $conversacion["ACTIVO_USUARIO_2"] != 1) {
                $conversacion["NOMBRE_USUARIO_2"] = "Cuenta Eliminada";
                $conversacion["USERNAME_USUARIO_2"] = null;
                $conversacion["FOTO_USUARIO_2"] = null;
            }
            // ========================================================================

            // Identificar el otro usuario en la conversación
            $id_otro_usuario = ($conversacion["ID_USUARIO_1"] == $id_usuario) ? 
                $conversacion["ID_USUARIO_2"] : $conversacion["ID_USUARIO_1"];
            
            // Verificar si el otro usuario está bloqueado
            $usuario_bloqueado = in_array($id_otro_usuario, $ids_bloqueados);
            
            // Si el usuario está bloqueado, modificar la información mostrada
            if ($usuario_bloqueado) {
                if ($conversacion["ID_USUARIO_1"] == $id_usuario) {
                    // El usuario actual es USUARIO_1, modificar información de USUARIO_2
                    $conversacion["NOMBRE_USUARIO_2"] = "Usuario bloqueado";
                    $conversacion["USERNAME_USUARIO_2"] = "usuario_bloqueado";
                    $conversacion["FOTO_USUARIO_2"] = null; // Sin foto de perfil
                } else {
                    // El usuario actual es USUARIO_2, modificar información de USUARIO_1
                    $conversacion["NOMBRE_USUARIO_1"] = "Usuario bloqueado";
                    $conversacion["USERNAME_USUARIO_1"] = "usuario_bloqueado";
                    $conversacion["FOTO_USUARIO_1"] = null; // Sin foto de perfil
                }
                
                // Marcar la conversación como bloqueada
                $conversacion["BLOQUEADO"] = true;
            } else {
                $conversacion["BLOQUEADO"] = false;
            }
            // Obtener último mensaje
            if ($conversacion["ID_ULTIMO_MENSAJE"]) {
                $ultimo_mensaje = $database->get("TBL_CUSTOM_BLOGUI_MENSAJES", 
                    [
                        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_MENSAJES.ID",
                        "TBL_CUSTOM_BLOGUI_MENSAJES.CONTENIDO",
                        "TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_CREACION",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(AUTOR_ULTIMO_MENSAJE)",
                        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(ACTIVO_AUTOR_ULTIMO_MENSAJE)"
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_MENSAJES.ID" => $conversacion["ID_ULTIMO_MENSAJE"]
                    ]
                );

                if ($ultimo_mensaje && !empty($ultimo_mensaje["CONTENIDO"])) {
                    $contenido_descifrado = decryptMessage($ultimo_mensaje["CONTENIDO"]);
                    
                    if ($contenido_descifrado !== false) {
                        $ultimo_mensaje["CONTENIDO"] = $contenido_descifrado;
                    } else {
                        $ultimo_mensaje["CONTENIDO"] = "[Error al descifrar mensaje]";
                        error_log("Error al descifrar último mensaje ID: " . $ultimo_mensaje["ID"]);
                    }
                }

                // ===================== REEMPLAZAR AUTOR INACTIVO =====================
                if (isset($ultimo_mensaje["ACTIVO_AUTOR_ULTIMO_MENSAJE"]) && $ultimo_mensaje["ACTIVO_AUTOR_ULTIMO_MENSAJE"] != 1) {
                    $ultimo_mensaje["AUTOR_ULTIMO_MENSAJE"] = "Usuario de Blogui";
                }
                // ====================================================================
                
                // Si el usuario está bloqueado, modificar el nombre del autor del último mensaje
                if ($usuario_bloqueado && $ultimo_mensaje) {
                    $ultimo_mensaje["AUTOR_ULTIMO_MENSAJE"] = "Usuario bloqueado";
                }
                
                $conversacion["ULTIMO_MENSAJE"] = $ultimo_mensaje ?: null;
            } else {
                $conversacion["ULTIMO_MENSAJE"] = null;
            }

            // Calcular mensajes no leídos enviados por el otro usuario
            $mensajes_no_leidos = $database->count("TBL_CUSTOM_BLOGUI_MENSAJES", [
                "ID_CONVERSACION" => $conversacion["ID"],
                "AUTHOR" => $id_otro_usuario,
                "VISTO" => 0,
                "ARCHIVADO" => 0
            ]);
            
            $conversacion["MENSAJES_NO_LEIDOS"] = $mensajes_no_leidos;
        }
    }
    
    http_response_code(200);
    print_r(json_encode($response));
    die();
    
}, $entidad."_get_conversaciones");

// ================ GET MESSAGES ============================
$router->map('GET', "$entidad/user/conversaciones/[i:id_conversacion]/mensajes", function($id_conversacion) {
    global $database, $INSTANCIA;
    
    // Validar que se proporcione el ID de la conversación
    if (!$id_conversacion) {
        $response = ["response" => "error", "message" => "ID de conversación es requerido"];
        print_r(json_encode($response));
        die();
    }
    
    // Parámetros de paginación
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $limit = isset($_GET['limit']) ? min(50, max(10, intval($_GET['limit']))) : 30;
    $offset = ($page - 1) * $limit;
    
    // Obtener el total de mensajes para calcular la paginación
    $total_mensajes = $database->count("TBL_CUSTOM_BLOGUI_MENSAJES", [
        "ID_CONVERSACION" => $id_conversacion,
        "ARCHIVADO" => 0
    ]);
    
    $get_mensajes = new GetDBOperation("TBL_CUSTOM_BLOGUI_MENSAJES");
    
    $get_mensajes->join = [
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
    ];
    
    $get_mensajes->columns = [
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID",
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID_CONVERSACION",
        "TBL_CUSTOM_BLOGUI_MENSAJES.AUTHOR",
        "TBL_CUSTOM_BLOGUI_MENSAJES.CONTENIDO",
        "TBL_CUSTOM_BLOGUI_MENSAJES.VISTO",
        "TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_CREACION",
        "TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_ACTUALIZACION",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(USERNAME_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(FOTO_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(ACTIVO_AUTOR)"
    ];
    
    $get_mensajes->where = [
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID_CONVERSACION" => $id_conversacion,
        "TBL_CUSTOM_BLOGUI_MENSAJES.ARCHIVADO" => 0,
        "ORDER" => ["TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_CREACION" => "DESC"],
        "LIMIT" => [$offset, $limit]
    ];
    
    $response = $get_mensajes->execute();
    
    if ($response["response"] === "success" && !empty($response["data"])) {
        // Obtener información de la conversación para detectar usuarios bloqueados
        $conversacion = $database->get("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
            "ID_USUARIO_1",
            "ID_USUARIO_2"
        ], [
            "ID" => $id_conversacion
        ]);
        
        // Obtener el ID del usuario actual desde el token/sesión
        $id_usuario_actual = null;
        if (isset($_REQUEST["id_usuario"])) {
            $id_usuario_actual = $_REQUEST["id_usuario"];
        }
        
        // Detectar usuarios bloqueados si tenemos el ID del usuario actual
        $usuarios_bloqueados = [];
        if ($id_usuario_actual && $conversacion) {
            $usuarios_bloqueados_query = $database->select(
                "TBL_CUSTOM_BLOGUI_BLOQUEOS",
                ["ID_USUARIO_QUE_BLOQUEA", "ID_USUARIO_BLOQUEADO"],
                [
                    "OR" => [
                        "ID_USUARIO_QUE_BLOQUEA" => $id_usuario_actual,
                        "ID_USUARIO_BLOQUEADO" => $id_usuario_actual
                    ],
                    "ARCHIVADO" => 0
                ]
            );
            
            foreach ($usuarios_bloqueados_query as $bloqueo) {
                if ($bloqueo["ID_USUARIO_QUE_BLOQUEA"] == $id_usuario_actual) {
                    $usuarios_bloqueados[] = $bloqueo["ID_USUARIO_BLOQUEADO"];
                } else {
                    $usuarios_bloqueados[] = $bloqueo["ID_USUARIO_QUE_BLOQUEA"];
                }
            }
        }
        
        // Invertir el array para mostrar los mensajes más antiguos primero
        $response["data"] = array_reverse($response["data"]);
        
        // Descifrar cada mensaje y modificar información si el autor está bloqueado
        foreach ($response["data"] as $key => &$mensaje) {
            // ===================== REEMPLAZAR USUARIO INACTIVO =====================
            if (isset($mensaje["ACTIVO_AUTOR"]) && $mensaje["ACTIVO_AUTOR"] != 1) {
                $mensaje["NOMBRE_AUTOR"] = "Usuario de Blogui";
                $mensaje["USERNAME_AUTOR"] = null;
                $mensaje["FOTO_AUTOR"] = null;
            }
            // =======================================================================

            // Descifrar mensaje
            $contenido_descifrado = decryptMessage($mensaje["CONTENIDO"]);
            
            if ($contenido_descifrado !== false) {
                $mensaje["CONTENIDO"] = $contenido_descifrado;
            } else {
                $mensaje["CONTENIDO"] = "[Error al descifrar mensaje]";
                error_log("Error al descifrar mensaje ID: " . $mensaje["ID"]);
            }
            
            // Si el autor del mensaje está bloqueado, modificar su información
            if (in_array($mensaje["AUTHOR"], $usuarios_bloqueados)) {
                $mensaje["NOMBRE_AUTOR"] = "Usuario bloqueado";
                $mensaje["USERNAME_AUTOR"] = "usuario_bloqueado";
                $mensaje["FOTO_AUTOR"] = null;
            }
        }
    }
    
    // Agregar información de paginación
    $total_pages = ceil($total_mensajes / $limit);
    $has_next = $page < $total_pages;
    $has_prev = $page > 1;
    
    $response["pagination"] = [
        "current_page" => $page,
        "limit" => $limit,
        "total_messages" => $total_mensajes,
        "total_pages" => $total_pages,
        "has_next" => $has_next,
        "has_prev" => $has_prev,
        "next_page" => $has_next ? $page + 1 : null,
        "prev_page" => $has_prev ? $page - 1 : null
    ];
    
    print_r(json_encode($response));
    die();
    
}, $entidad."_get_mensajes");

// ================ MARCAR MENSAJES COMO VISTOS ============================
$router->map('PUT', "$entidad/user/conversaciones/[i:id_conversacion]/mensajes/visto", function($id_conversacion) {
    global $database, $INSTANCIA;
    
    // Obtener los datos del cuerpo de la solicitud
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (!isset($data['id_usuario']) || !$data['id_usuario']) {
        $response = ["response" => "error", "message" => "ID de usuario es requerido"];
        print_r(json_encode($response));
        die();
    }
    
    $id_usuario = $data['id_usuario'];
    
    // Validar que la conversación exista
    if (!$database->has("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
        "ID" => $id_conversacion,
        "ARCHIVADO" => 0,
        "OR" => [
            "ID_USUARIO_1" => $id_usuario,
            "ID_USUARIO_2" => $id_usuario
        ]
    ])) {
        $response = ["response" => "error", "message" => "Conversación no encontrada o no tienes acceso"];
        print_r(json_encode($response));
        die();
    }
    
    // Obtener el ID del otro usuario en la conversación
    $conversacion = $database->get("TBL_CUSTOM_BLOGUI_CONVERSACIONES", ["ID_USUARIO_1", "ID_USUARIO_2"], ["ID" => $id_conversacion]);
    $id_otro_usuario = ($conversacion["ID_USUARIO_1"] == $id_usuario) ? $conversacion["ID_USUARIO_2"] : $conversacion["ID_USUARIO_1"];
    
    // Actualizar mensajes no vistos enviados por el otro usuario
    $database->update("TBL_CUSTOM_BLOGUI_MENSAJES", 
        ["VISTO" => 1],
        [
            "ID_CONVERSACION" => $id_conversacion,
            "AUTHOR" => $id_otro_usuario,
            "VISTO" => 0,
            "ARCHIVADO" => 0
        ]
    );
    
    $affected_rows = $database->affectedRows();
    
    $response = [
        "response" => "success", 
        "message" => "Mensajes marcados como vistos", 
        "data" => ["affected_rows" => $affected_rows]
    ];
    
    print_r(json_encode($response));
    die();
    
}, $entidad."_marcar_mensajes_vistos");

// ================ POST NUEVO MENSAJE ============================
$router->map('POST', "$entidad/user/conversaciones/[i:id_conversacion]/mensajes", function($id_conversacion) {
    global $database, $INSTANCIA;
    
    if (!$id_conversacion) {
        $response = ["response" => "error", "message" => "ID de conversación es requerido"];
        print_r(json_encode($response));
        die();
    }
    
    $json = file_get_contents("php://input");
    $mensaje_data = json_decode($json, true);
    
    // Validaciones básicas
    if (!isset($mensaje_data['author']) || !isset($mensaje_data['contenido'])) {
        $response = ["response" => "error", "message" => "Faltan datos requeridos (author, contenido)"];
        print_r(json_encode($response));
        die();
    }
    
    if (empty(trim($mensaje_data['contenido']))) {
        $response = ["response" => "error", "message" => "El contenido del mensaje no puede estar vacío"];
        print_r(json_encode($response));
        die();
    }

    // CIFRAR EL CONTENIDO DEL MENSAJE ANTES DE VALIDACIONES
    $contenido_original = trim($mensaje_data['contenido']);
    $contenido_cifrado = encryptMessage($contenido_original);
    
    if ($contenido_cifrado === false) {
        $response = ["response" => "error", "message" => "Error al cifrar el mensaje"];
        print_r(json_encode($response));
        die();
    }
    
    // VALIDACIÓN DE SEGURIDAD: Verificar que el usuario pertenezca a la conversación
    $conversacion = $database->get("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
        "ID_USUARIO_1",
        "ID_USUARIO_2", 
        "ES_GRUPO",
        "ARCHIVADO"
    ], [
        "ID" => $id_conversacion
    ]);
    
    // Verificar que la conversación existe
    if (!$conversacion) {
        http_response_code(404);
        $response = ["response" => "error", "message" => "La conversación no existe"];
        print_r(json_encode($response));
        die();
    }
    
    // Verificar que la conversación no esté archivada
    if ($conversacion["ARCHIVADO"] == 1) {
        http_response_code(403);
        $response = ["response" => "error", "message" => "No se puede enviar mensajes a una conversación archivada"];
        print_r(json_encode($response));
        die();
    }
    
    $usuario_id = $mensaje_data['author'];
    
    // Validación principal: verificar permisos del usuario
    if ($conversacion["ES_GRUPO"] == 0) {
        // Para conversaciones privadas (no grupos): el usuario debe ser uno de los dos participantes
        if ($usuario_id != $conversacion["ID_USUARIO_1"] && $usuario_id != $conversacion["ID_USUARIO_2"]) {
            http_response_code(403);
            $response = [
                "response" => "error", 
                "message" => "No tienes permisos para enviar mensajes a esta conversación. Solo los participantes pueden enviar mensajes."
            ];
            print_r(json_encode($response));
            die();
        }
    } else {
        // Para grupos: verificar que el usuario sea miembro del grupo
        // Aquí puedes agregar la lógica para verificar membresía en grupos si tienes una tabla de participantes
        $es_miembro = $database->has("TBL_CUSTOM_BLOGUI_CONVERSACION_PARTICIPANTES", [
            "ID_CONVERSACION" => $id_conversacion,
            "ID_USUARIO" => $usuario_id,
            "ARCHIVADO" => 0
        ]);
        
        if (!$es_miembro) {
            http_response_code(403);
            $response = [
                "response" => "error", 
                "message" => "No tienes permisos para enviar mensajes a este grupo. Solo los miembros pueden enviar mensajes."
            ];
            print_r(json_encode($response));
            die();
        }
    }
    
    // VALIDACIÓN DE BLOQUEO: Verificar si el usuario está bloqueado por el otro participante
    if ($conversacion["ES_GRUPO"] == 0) {
        // Para conversaciones privadas, verificar bloqueo bidireccional
        $id_otro_usuario = ($usuario_id == $conversacion["ID_USUARIO_1"]) ? 
            $conversacion["ID_USUARIO_2"] : $conversacion["ID_USUARIO_1"];
        
        $bloqueo_existe = $database->has("TBL_CUSTOM_BLOGUI_BLOQUEOS", [
            "OR" => [
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $usuario_id,
                    "ID_USUARIO_BLOQUEADO" => $id_otro_usuario
                ],
                "AND" => [
                    "ID_USUARIO_QUE_BLOQUEA" => $id_otro_usuario,
                    "ID_USUARIO_BLOQUEADO" => $usuario_id
                ]
            ],
            "ARCHIVADO" => 0
        ]);
        
        if ($bloqueo_existe) {
            http_response_code(403);
            $response = [
                "response" => "error", 
                "message" => "No puedes enviar mensajes a este usuario. La conversación está bloqueada."
            ];
            print_r(json_encode($response));
            die();
        }
    }
    
    // Si llega aquí, el usuario tiene permisos para enviar el mensaje
    $database->action(function($database) use ($id_conversacion, $mensaje_data, $contenido_cifrado,&$response) {
        global $INSTANCIA;
        
        // Insertar el nuevo mensaje
        $nuevo_mensaje = [
            "ID_CONVERSACION" => $id_conversacion,
            "AUTHOR" => $mensaje_data['author'],
            "CONTENIDO" => $contenido_cifrado,
            "VISTO" => 0,
            "ARCHIVADO" => 0
        ];
        
        $database->insert("TBL_CUSTOM_BLOGUI_MENSAJES", $nuevo_mensaje);
        
        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => "Error al crear el mensaje: " . $database->error()[2]];
            return false;
        }
        
        $mensaje_id = $database->id();

        // ================== CREAR/ACTUALIZAR NOTIFICACION DE CHAT ==================
        $conv_info = $database->get("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
            "ID_USUARIO_1",
            "ID_USUARIO_2",
            "ES_GRUPO"
        ], [
            "ID" => $id_conversacion
        ]);
        
        if ($conv_info && $conv_info["ES_GRUPO"] == 0) {
            $id_remitente = $mensaje_data['author'];
            $id_destinatario = ($id_remitente == $conv_info["ID_USUARIO_1"]) 
                ? $conv_info["ID_USUARIO_2"] 
                : $conv_info["ID_USUARIO_1"];
            
            // Buscar notificacion existente del mismo remitente al mismo destinatario
            $notif_existente = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ["ID"], [
                "ID_USUARIO" => $id_destinatario,
                "FROM_USER" => $id_remitente,
                "TIPO" => "chat-message",
                "ARCHIVADO" => 0
            ]);
            
            if ($notif_existente) {
                // Actualizar la notificación existente: nueva fecha, marcarla como nueva y no vista
                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
                    "NUEVA" => 1,
                    "VISTO" => 0
                ], [
                    "ID" => $notif_existente["ID"]
                ]);
            } else {
                // Crea Una nueva notificación
                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $id_destinatario,
                    "FROM_USER" => $id_remitente,
                    "TIPO" => "chat-message",
                    "NUEVA" => 1,
                    "VISTO" => 0,
                    "ARCHIVADO" => 0
                ]);
            }
        }
        
        // Actualizar la conversación con el último mensaje y la fecha de actualización
        $database->update("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
            "ID_ULTIMO_MENSAJE" => $mensaje_id,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID" => $id_conversacion
        ]);
        
        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => "Error al actualizar la conversación: " . $database->error()[2]];
            return false;
        }
        
        $response = [
            "response" => "success", 
            "message" => "Mensaje enviado correctamente",
            "data" => [
                "id" => $mensaje_id,
                "id_conversacion" => $id_conversacion,
                "author" => $mensaje_data['author'],
                "contenido" => trim($mensaje_data['contenido']),
                "fecha_creacion" => date("Y-m-d H:i:s")
            ]
        ];
        
        return true;
    });
    
    print_r(json_encode($response));
    die();
    
}, $entidad."_post_mensaje");

// ================ GET NEW MESSAGES SINCE LAST MESSAGE ID ============================
$router->map('GET', "$entidad/user/conversaciones/[i:id_conversacion]/mensajes/nuevos", function($id_conversacion){
    global $database, $INSTANCIA;

    // Validate that conversation ID is provided
    if (!$id_conversacion) {
        http_response_code(400);
        $response = ["response" => "error", "message" => "Conversation ID is required"];
        print_r(json_encode($response));
        die();
    }

    // Get the last message ID from query parameters
    $last_message_id = isset($_GET['last_message_id']) ? intval($_GET['last_message_id']) : 0;

    if (!$last_message_id || $last_message_id <= 0) {
        http_response_code(422);
        $response = [
            "response" => "error",
            "message" => "Last message ID is required and must be a positive integer"
        ];
        print_r(json_encode($response));
        die();
    }

    // Verify that the conversation exists and is not archived
    $conversation_exists = $database->has("TBL_CUSTOM_BLOGUI_CONVERSACIONES", [
        "ID" => $id_conversacion,
        "ARCHIVADO" => 0
    ]);

    if (!$conversation_exists) {
        http_response_code(404);
        $response = ["response" => "error", "message" => "Conversation not found"];
        print_r(json_encode($response));
        die();
    }

    // Validate that the provided last_message_id belongs to this conversation
    $message_belongs_to_conversation = $database->has("TBL_CUSTOM_BLOGUI_MENSAJES", [
        "ID" => $last_message_id,
        "ID_CONVERSACION" => $id_conversacion,
        "ARCHIVADO" => 0
    ]);

    if (!$message_belongs_to_conversation) {
        http_response_code(400);
        $response = [
            "response" => "error", 
            "message" => "The provided message ID does not belong to this conversation"
        ];
        print_r(json_encode($response));
        die();
    }

    $get_new_messages = new GetDBOperation("TBL_CUSTOM_BLOGUI_MENSAJES");

    $get_new_messages->join = [
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["AUTHOR" => "ID"]
    ];

    $get_new_messages->columns = [
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID",
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID_CONVERSACION", 
        "TBL_CUSTOM_BLOGUI_MENSAJES.AUTHOR",
        "TBL_CUSTOM_BLOGUI_MENSAJES.CONTENIDO",
        "TBL_CUSTOM_BLOGUI_MENSAJES.VISTO",
        "TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_CREACION",
        "TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_ACTUALIZACION",
        "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(NOMBRE_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(USERNAME_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL(FOTO_AUTOR)",
        "TBL_CUSTOM_BLOGUI_USUARIOS.ACTIVO(ACTIVO_AUTOR)"
    ];

    $get_new_messages->where = [
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID_CONVERSACION" => $id_conversacion,
        "TBL_CUSTOM_BLOGUI_MENSAJES.ID[>]" => $last_message_id,
        "TBL_CUSTOM_BLOGUI_MENSAJES.ARCHIVADO" => 0,
        "ORDER" => ["TBL_CUSTOM_BLOGUI_MENSAJES.FECHA_CREACION" => "ASC"]
    ];

    $response = $get_new_messages->execute();

    if ($response["response"] === "success" && !empty($response["data"])) {
        foreach ($response["data"] as $key => &$mensaje) {
            // ===================== REEMPLAZAR USUARIO INACTIVO =====================
            if (isset($mensaje["ACTIVO_AUTOR"]) && $mensaje["ACTIVO_AUTOR"] != 1) {
                $mensaje["NOMBRE_AUTOR"] = "Cuenta Eliminada";
                $mensaje["USERNAME_AUTOR"] = null;
                $mensaje["FOTO_AUTOR"] = null;
            }
            // =======================================================================

            $contenido_descifrado = decryptMessage($mensaje["CONTENIDO"]);
            
            if ($contenido_descifrado !== false) {
                $mensaje["CONTENIDO"] = $contenido_descifrado;
            } else {
                $mensaje["CONTENIDO"] = "[Error al descifrar mensaje]";
                error_log("Error al descifrar mensaje ID: " . $mensaje["ID"]);
            }
        }
    }

    if (empty($response["data"])) {
        http_response_code(200);
        $response = [
            "response" => "success",
            "message" => "No new messages found",
            "data" => []
        ];
    }

    $response["metadata"] = [
        "conversation_id" => $id_conversacion,
        "since_message_id" => $last_message_id,
        "new_messages_count" => count($response["data"]),
        "last_message_id" => !empty($response["data"]) ? end($response["data"])["ID"] : $last_message_id
    ];

    http_response_code(200);
    print_r(json_encode($response));
    die();

}, $entidad."_get_new_messages");

// ================ CHECK IF USER HAS NEW MESSAGES ============================
$router->map('GET', "$entidad/user/has-new-messages", function() {
    global $database;
    
    // Get user ID from request
    $id_usuario = $_REQUEST["id_usuario"] ?? null;
    
    // Basic validation
    if (!$id_usuario || !is_numeric($id_usuario)) {
        echo json_encode([
            'response' => 'error', 
            'message' => 'Invalid user ID',
            'has_new_messages' => false
        ]);
        die();
    }
    
    $id_usuario = (int) $id_usuario;
    
    try {
        // Get user's conversations
        $user_conversations = $database->select(
            "TBL_CUSTOM_BLOGUI_CONVERSACIONES",
            ["ID"],
            [
                "OR" => [
                    "ID_USUARIO_1" => $id_usuario,
                    "ID_USUARIO_2" => $id_usuario
                ],
                "ARCHIVADO" => 0
            ]
        );
        
        $has_new_messages = false;
        
        // If user has conversations, check for unread messages
        if (!empty($user_conversations)) {
            $conversation_ids = array_column($user_conversations, 'ID');
            
            // Check if there are any unread messages in user's conversations
            $unread_count = $database->count(
                "TBL_CUSTOM_BLOGUI_MENSAJES",
                [
                    "ID_CONVERSACION" => $conversation_ids,
                    "AUTHOR[!]" => $id_usuario, // Not sent by current user
                    "VISTO" => 0, // Not viewed
                    "ARCHIVADO" => 0 // Not archived
                ]
            );
            
            $has_new_messages = $unread_count > 0;
        }
        
        // Return simple response
        echo json_encode([
            'response' => 'success',
            'has_new_messages' => $has_new_messages
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'response' => 'error',
            'message' => 'Database error occurred',
            'has_new_messages' => false
        ]);
    }
    
    die();
    
}, $entidad."_has_new_messages");


//=========== OBTENER ACTUALIZACIONES =============
$router->map('GET', "$entidad/actualizaciones", function() {
    global $database;

   $actualizaciones = $database->select("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES",
                                        [
                                            "ID",
                                            "TITULO",
                                            "DESCRIPCION",
                                            "VIDEO_URL",
                                            "VERSION",
                                            "FECHA_LIBERACION"
                                        ],
                                        [
                                            "ARCHIVADO" => 0,
                                            "FECHA_LIBERACION[<=]" => date("Y-m-d H:i:s"),
                                            "ORDER" => ["FECHA_LIBERACION" => "DESC"],
                                            "LIMIT" => 1
                                        ]
    );

    if ($actualizaciones) {
        $response = [
            "response" => "success",
            "message" => "Se encontraron actualizaciones activas",
            "data" => $actualizaciones
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "No hay actualizaciones activas"
        ];
    }

    print_r(json_encode($response));
    die();
}, $entidad."_actualizaciones");


$router->map('GET', "$entidad/usuario/actualizaciones", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];
    $id_actualizacion = $_REQUEST["id_actualizacion"];

    if(!$id_usuario) {
            $response = [
                "response" => "error",
                "message" => "índique un id de usuario"
            ];
    } 
    
    if(!$id_actualizacion) {
            $response = [
                "response" => "error",
                "message" => "índique un id de actualización"
            ];
    } 

    if ($id_usuario && $id_actualizacion){
        // Verificar si el usuario ya vio esta actualización
        $vioActualizaciones = $database->has("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES_USUARIO", [
            "ID_USUARIO" => $id_usuario,
            "ID_ACTUALIZACION" => $id_actualizacion,
            "VISTO" => 1
        ]);

        if ($vioActualizaciones) {
            $response = [
                "response" => "success",
                "message" => "El usuario ya vio la actualización",
                "data" => ["mostrar_modal" => false] 
            ];
        } else {
            $response = [
                "response" => "success",
                "message" => "El usuario no ha visto la actualización",
                "data" => ["mostrar_modal" => true]
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_usuario_actualizaciones"); 

$router->map('GET', "$entidad/usuario/hasPassword/", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];

    if (!$id_usuario) {
        $response = [
            "response" => "error",
            "message" => "Indique un id de usuario"
        ];
    } else {
        $password = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "PASSWORD", [
            "ID" => $id_usuario
        ]);

        if (is_null($password)) {
            $response = [
                "response" => "success",
                "message" => "El usuario no tiene contraseña",
                "data" => ["hasPassword" => false]
            ];
        } else {
            $response = [
                "response" => "success",
                "message" => "El usuario tiene contraseña",
                "data" => ["hasPassword" => true]
            ];
        }
    }
    print_r(json_encode($response));
    die();
}, $entidad."_usuario_hasPassword");

// ================ ELIMINAR CUENTA DE USUARIO ============================
$router->map('POST', "$entidad/usuario/eliminarCuenta/", function() {
    global $database, $INSTANCIA; 
    $id_usuario = $_REQUEST["id_usuario"];
    $tipo = $_REQUEST["tipo"]; // "temporal" o "permanente"

    if (!$id_usuario || !$tipo) {
        $response = [
            "response" => "error",
            "message" => "Indique id_usuario y tipo de eliminación (temporal|permanente)"
        ];
    } else {
        if ($tipo === "temporal") {
            $update = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ACTIVO" => 0
            ], [
                "ID" => $id_usuario
            ]);

            if ($update->rowCount() > 0) {
                $response = [
                    "response" => "success",
                    "message" => "Cuenta dada de baja temporalmente",
                    "data" => ["tipo" => "temporal"]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "message" => "No se pudo dar de baja la cuenta (temporal)"
                ];
            }
        } elseif ($tipo === "permanente") {
            // Obtener email del usuario
            $usuarioData = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["EMAIL"], ["ID" => $id_usuario]);

            if (!$usuarioData || empty($usuarioData["EMAIL"])) {
                print_r(json_encode(["response" => "error", "message" => "No se encontró el usuario o su email"]));
                die();
            }

            $emailUsuario = $usuarioData["EMAIL"];

            // Desactivar y archivar usuario
            $updateUsuario = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS", [
                "ACTIVO" => 0,
                "ARCHIVADO" => 1
            ], [
                "ID" => $id_usuario
            ]);

            // Archivar artículos del usuario
            $updateArticulos = $database->update("TBL_CUSTOM_BLOGUI_ARTICULO", [
                "ARCHIVADO" => 1
            ], [
                "AUTHOR" => $id_usuario
            ]);

            // Archivar comentarios del usuario
            $updateComentarios = $database->update("TBL_CUSTOM_BLOGUI_COMENTARIO", [
                "ARCHIVADO" => 1
            ], [
                "AUTHOR" => $id_usuario
            ]);

            // === Archivar likes del usuario y actualizar conteo ===

            // 1. Likes en artículos
            $likesArticulos = $database->select("TBL_CUSTOM_BLOGUI_LIKE", ["ID_ARTICULO"], [
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0,
                "ID_COMMENT" => null
            ]);

            // 2. Likes en comentarios
            $likesComentarios = $database->select("TBL_CUSTOM_BLOGUI_LIKE", ["ID_COMMENT"], [
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0,
                "ID_COMMENT[!]" => null
            ]);

            // 3. Archivar todos los likes
            $updateLikes = $database->update("TBL_CUSTOM_BLOGUI_LIKE", [
                "ARCHIVADO" => 1
            ], [
                "ID_USUARIO" => $id_usuario
            ]);

            // 4. Restar likes a los artículos afectados
            if (!empty($likesArticulos)) {
                foreach ($likesArticulos as $like) {
                    $database->pdo->prepare("
                        UPDATE TBL_CUSTOM_BLOGUI_ARTICULO 
                        SET LIKES = CASE WHEN LIKES > 0 THEN LIKES - 1 ELSE 0 END
                        WHERE ID = :id_articulo
                    ")->execute([
                        ":id_articulo" => $like["ID_ARTICULO"]
                    ]);
                }
            }

            // 5. Restar likes a los comentarios afectados
            if (!empty($likesComentarios)) {
                foreach ($likesComentarios as $like) {
                    $database->pdo->prepare("
                        UPDATE TBL_CUSTOM_BLOGUI_COMENTARIO 
                        SET LIKES = CASE WHEN LIKES > 0 THEN LIKES - 1 ELSE 0 END
                        WHERE ID = :id_comentario
                    ")->execute([
                        ":id_comentario" => $like["ID_COMMENT"]
                    ]);
                }
            }

            // === Desactivar en TBL_WEBSITE_USUARIOS_PUBLICOS ===
            $updateWebsiteUser = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", [
                "ACTIVO" => 0
            ], [
                "ID_INSTANCIA" => $INSTANCIA,
                "EMAIL" => $emailUsuario
            ]);

            if ($updateUsuario->rowCount() > 0) {
                $response = [
                    "response" => "success",
                    "message" => "Cuenta eliminada permanentemente y datos relacionados archivados",
                    "data" => [
                        "tipo" => "permanente",
                        "articulos_afectados" => $updateArticulos->rowCount(),
                        "comentarios_afectados" => $updateComentarios->rowCount(),
                        "likes_afectados" => $updateLikes->rowCount(),
                        "website_usuario_afectado" => $updateWebsiteUser->rowCount()
                    ]
                ];
            } else {
                $response = [
                    "response" => "error",
                    "message" => "No se pudo eliminar la cuenta (permanente)"
                ];
            }
        } else {
            $response = [
                "response" => "error",
                "message" => "El tipo debe ser 'temporal' o 'permanente'"
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_usuario_eliminarCuenta");

// ================ DAR DE ALTA CUENTA DE USUARIO ============================
$router->map('POST', "$entidad/usuario/altaCuenta/", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];

    if (!$id_usuario) {
        $response = [
            "response" => "error",
            "message" => "Indique id_usuario"
        ];
    } else {
        $update = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "ACTIVO" => 1,
        ], [
            "ID" => $id_usuario
        ]);

        if ($update->rowCount() > 0) {
            $response = [
                "response" => "success",
                "message" => "Cuenta reactivada correctamente",
                "data" => ["id_usuario" => $id_usuario]
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "No se pudo reactivar la cuenta",
                "data" => ["id_usuario" => $id_usuario],
                "error" => $update
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_usuario_altaCuenta");


$router->map('POST', "$entidad/usuario/actualizaciones", function() {
    global $database;
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $id_usuario = $data["id_usuario"] ?? null;
    $id_actualizacion = $data["id_actualizacion"] ?? null;

    if(!$id_usuario) {
        $response = [
            "response" => "error",
            "message" => "índique un id de usuario"
        ];
    } 

    if(!$id_actualizacion) {
            $response = [
                "response" => "error",
                "message" => "índique un id de actualización"
            ];
    } 

    if ($id_usuario && $id_actualizacion){
        // Validar si ya existe
        $vioActualizaciones = $database->has("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES_USUARIO", [
            "ID_USUARIO" => $id_usuario,
            "ID_ACTUALIZACION" => $id_actualizacion
        ]);

        if ($vioActualizaciones) {
            // Si ya existe, actualizamos el campo VISTO
            $database->update("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES_USUARIO", [
                "VISTO" => 1,
                "FECHA_VISTA" => date("Y-m-d H:i:s")
            ], [
                "ID_USUARIO" => $id_usuario,
                "ID_ACTUALIZACION" => $id_actualizacion
            ]);
                    $response = [
                    "response" => "success",
                    "message" => "El visto del usuario ha sido actualizado"];
        } else {
            // Si no existe, lo insertamos
            $database->insert("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES_USUARIO", [
                "ID_USUARIO" => $id_usuario,
                "ID_ACTUALIZACION" => $id_actualizacion,
                "VISTO" => 1,
                "FECHA_VISTA" => date("Y-m-d H:i:s")
            ]);
                    $response = [
                    "response" => "success",
                    "message" => "El visto del usuario ha sido registrado"];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad."_usuario_actualizaciones_POST");


// ================ SUBIDA DE ARCHIVOS ==================
$router->map('POST', "$entidad/upload", function () {
    global $database, $INSTANCIA;
    
    // Validar que se haya enviado un archivo
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "No se ha enviado ningún archivo o ha ocurrido un error"
        ]);
        die();
    }
    
    $file = $_FILES['file'];
    
    // Obtener datos adicionales
    $json_data = json_decode($_POST['data'] ?? '{}', true);
    $id_usuario = $json_data['id_usuario'] ?? null;
    $descripcion = $json_data['descripcion'] ?? null;
    $tipo = $json_data['tipo'] ?? 'chat';
    
    if (!$id_usuario) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "ID de usuario es requerido"
        ]);
        die();
    }
    
    // Configuración de subida
    $max_file_size = 5 * 1024 * 1024; // 5MB
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt'];
    
    // Validar tamaño del archivo
    if ($file['size'] > $max_file_size) {
        http_response_code(413);
        echo json_encode([
            "response" => "error",
            "message" => "El archivo es demasiado grande. Tamaño máximo: 5MB"
        ]);
        die();
    }
    
    // Validar tipo MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        http_response_code(415);
        echo json_encode([
            "response" => "error",
            "message" => "Tipo de archivo no permitido"
        ]);
        die();
    }
    
    // Validar extensión
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions)) {
        http_response_code(415);
        echo json_encode([
            "response" => "error",
            "message" => "Extensión de archivo no permitida"
        ]);
        die();
    }
    
    // Crear directorio por fecha
    $upload_dir = 'uploads/blogui/' . date('Y/m/');
    $full_dir = $_SERVER['DOCUMENT_ROOT'] . '/' . $upload_dir;
    
    if (!is_dir($full_dir)) {
        mkdir($full_dir, 0755, true);
    }
    
    // Generar nombre único para el archivo
    $unique_name = uniqid() . '_' . time() . '.' . $extension;
    $file_path = $upload_dir . $unique_name;
    $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . $file_path;
    
    // Mover archivo a su ubicación final
    if (!move_uploaded_file($file['tmp_name'], $full_path)) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error al guardar el archivo en el servidor"
        ]);
        die();
    }
    
    // Generar URL completa
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $url_archivo = $protocol . '://' . $host . '/' . $file_path;
    
    // Respuesta exitosa
    http_response_code(201);
    echo json_encode([
        "response" => "success",
        "message" => "Archivo subido exitosamente",
        "data" => [
            "id" => uniqid(), // ID temporal
            "nombre_original" => $file['name'],
            "nombre_archivo" => $unique_name,
            "url" => $url_archivo,
            "file_path" => '/' . $file_path,
            "tipo_mime" => $mime_type,
            "tamaño" => $file['size'],
            "tipo" => $tipo,
            "fecha_creacion" => date("Y-m-d H:i:s")
        ]
    ]);
    die();
    
}, $entidad . "_upload_archivo");

// ================ ENDPOINTS PARA MENCION DE BLOGUIS============================

// ================ BUSCAR BLOGUIS PARA MENCIÓN ============================
$router->map('GET', "$entidad/buscar-blogui-mencion", function () {
    global $database;
    
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Decodifica los emojis base64 válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Elimina cualquier fragmento corrupto tipo "[EMOJI..."
        $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Limpieza final
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }

    header('Content-Type: application/json; charset=utf-8');

    $q = isset($_GET["q"]) ? trim($_GET["q"]) : '';
    if ($q === '') {
        http_response_code(400);
        echo json_encode(["response"=>"error","message"=>"Parámetro de búsqueda requerido"]);
        die();
    }

    if (mb_strlen($q) < 1) {
        echo json_encode(["response"=>"success","message"=>"Consulta muy corta","data"=>[]]);
        die();
    }

    $resultados = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO (a)", [
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS (u)" => ["a.AUTHOR" => "ID"]   
    ], [
        "a.ID",
        "a.TITULO",
        "a.DESCRIPCION",
        "u.ID(AUTHOR_ID)",
        "u.USUARIO(AUTHOR_USER)",
        "u.NOMBRE(AUTHOR_NAME)",
        "u.FOTO_PERFIL(AUTHOR_PHOTO)",
        "u.INSIGNIA(AUTHOR_INSIGNIA)",
        "FOLLOWERS" => Medoo::raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_FOLLOWER WHERE ID_USUARIO = u.ID)")
    ], [
        "a.ARCHIVADO" => 0,
        "a.BLOQUEADO" => 0,
        "a.STATUS"    => 1,
        "OR" => [
            "a.TITULO[~]"      => "%{$q}%",
            "a.DESCRIPCION[~]" => "%{$q}%"
        ],
        "ORDER" => ["a.FECHA_PUBLICACION" => "DESC"],
        "LIMIT" => 4
    ]) ?: [];

    // DESCIFRAR EMOJIS
    foreach ($resultados as &$r) {
        $r["TITULO"]      = descifrarEmojis($r["TITULO"]);
        $r["DESCRIPCION"] = descifrarEmojis($r["DESCRIPCION"]);
    }
    unset($r);

    echo json_encode([
        "response" => "success",
        "message"  => "Resultados de búsqueda para menciones",
        "data"     => $resultados
    ]);
    die();
}, $entidad . "buscar_blogui_mencion");

// ================ BUSCAR MIS BLOGUIS PARA MENCIÓN ============================
$router->map('GET', "$entidad/buscar-mis-blogui-mencion", function () {
    global $database;
    header('Content-Type: application/json; charset=utf-8');

    $q = isset($_GET["q"]) ? trim($_GET["q"]) : '';
    $id_usuario = isset($_GET["id_usuario"]) ? (int)$_GET["id_usuario"] : 0;

    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode(["response"=>"error","message"=>"ID de usuario requerido"]);
        die();
    }

    // Caso 1: solo “/” → últimos 4 bloguis del usuario
    if ($q === '') {
        $resultados = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO (a)", [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS (u)" => ["a.AUTHOR" => "ID"]
        ], [
            "a.ID","a.TITULO", "a.DESCRIPCION", "u.ID(AUTHOR_ID)","u.USUARIO(AUTHOR_USER)","u.NOMBRE(AUTHOR_NAME)",
            "u.FOTO_PERFIL(AUTHOR_PHOTO)","u.INSIGNIA(AUTHOR_INSIGNIA)",
            "FOLLOWERS" => Medoo::raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_FOLLOWER WHERE ID_USUARIO = u.ID)")
        ], [
            "a.ARCHIVADO" => 0,
            "a.BLOQUEADO" => 0,
            "a.STATUS"    => 1,
            "a.AUTHOR"    => $id_usuario,
            "ORDER"       => ["a.FECHA_PUBLICACION" => "DESC"],
            "LIMIT"       => 4
        ]) ?: [];
        echo json_encode(["response"=>"success","data"=>$resultados]); die();
    }

    // Caso 2: hay texto → filtrar por título del usuario
    if (mb_strlen($q) < 1) {
        echo json_encode(["response"=>"success","data"=>[]]); die();
    }

    $resultados = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO (a)", [
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS (u)" => ["a.AUTHOR" => "ID"]
    ], [
        "a.ID","a.TITULO", "a.DESCRIPCION",
        "u.ID(AUTHOR_ID)", "u.USUARIO(AUTHOR_USER)", "u.NOMBRE(AUTHOR_NAME)",
        "u.FOTO_PERFIL(AUTHOR_PHOTO)", "u.INSIGNIA(AUTHOR_INSIGNIA)",
        "FOLLOWERS" => Medoo::raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_FOLLOWER WHERE ID_USUARIO = u.ID)")
    ], [
        "a.ARCHIVADO" => 0,
        "a.BLOQUEADO" => 0,
        "a.STATUS"    => 1,
        "a.AUTHOR"    => $id_usuario,
        "OR" => [
            "a.TITULO[~]"      => "%{$q}%",
            "a.DESCRIPCION[~]" => "%{$q}%"
        ],
        "ORDER" => ["a.FECHA_PUBLICACION" => "DESC"],
        "LIMIT" => 4
    ]) ?: [];

    // 🔥 DESCIFRAR EMOJIS AQUÍ
    foreach ($resultados as &$r) {
        $r["TITULO"]      = descifrarEmojis($r["TITULO"]);
        $r["DESCRIPCION"] = descifrarEmojis($r["DESCRIPCION"]);
    }
    unset($r);

    echo json_encode(["response"=>"success","data"=>$resultados]); 
    die();

}, $entidad . "buscar_mis_blogui_mencion");

// ================ BUSCAR USUARIOS PARA MENCIÓN ============================
$router->map('GET', "$entidad/buscar-usuarios-mencion", function () {
    global $database;
    header('Content-Type: application/json; charset=utf-8');

    $q = isset($_GET["q"]) ? trim($_GET["q"]) : '';
    if ($q === '') {
        http_response_code(400);
        echo json_encode(["response"=>"error","message"=>"Parámetro de búsqueda requerido"]);
        die();
    }

    if (mb_strlen($q) < 1) {
        echo json_encode(["response"=>"success","message"=>"Consulta muy corta","data"=>[]]);
        die();
    }

    $resultados = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "ID","USUARIO","NOMBRE","FOTO_PERFIL","INSIGNIA",
        "FOLLOWERS" => Medoo::raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_FOLLOWER WHERE ID_USUARIO = TBL_CUSTOM_BLOGUI_USUARIOS.ID)")
    ], [
        "ACTIVO"    => 1,
        "OR" => [
            "USUARIO[~]" => "%{$q}%",
            "NOMBRE[~]"  => "%{$q}%",
        ],
        "ORDER" => ["NOMBRE" => "ASC"],
        "LIMIT" => 8
    ]) ?: [];

    echo json_encode(["response"=>"success","data"=>$resultados]);
    die();
}, $entidad . "_buscar_usuarios_mencion");

// ================ BUSCAR USUARIOS SEGUIDOS PARA MENCIÓN ============================
$router->map('GET', "$entidad/buscar-usuarios-seguidos-mencion", function () {
    global $database;
    header('Content-Type: application/json; charset=utf-8');

    $q = isset($_GET["q"]) ? trim($_GET["q"]) : '';
    $id_usuario = isset($_GET["id_usuario"]) ? (int)$_GET["id_usuario"] : 0;
    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode(["response"=>"error","message"=>"ID de usuario requerido"]);
        die();
    }

    $whereNombre = $q !== '' ? [
        "OR" => [
            "u.USUARIO[~]" => "%{$q}%",
            "u.NOMBRE[~]"  => "%{$q}%",
        ]
    ] : [];

    $resultados = $database->select("TBL_CUSTOM_BLOGUI_FOLLOWER (f)", [
        "[><]TBL_CUSTOM_BLOGUI_USUARIOS (u)" => ["f.ID_FOLLOWER" => "ID"]
    ], [
        "u.ID","u.USUARIO","u.NOMBRE","u.FOTO_PERFIL","u.INSIGNIA",
        "FOLLOWERS" => Medoo::raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_FOLLOWER WHERE ID_USUARIO = u.ID)")
    ], [
        "AND" => array_merge([
            "f.ID_USUARIO" => $id_usuario,
            "f.ARCHIVADO"  => 0,
            "u.ACTIVO"     => 1
        ], $whereNombre),
        "ORDER" => ["u.NOMBRE" => "ASC"],
        "LIMIT" => 8
    ]) ?: [];

    echo json_encode(["response"=>"success","data"=>$resultados]);
    die();
}, $entidad . "_buscar_usuarios_seguidos_mencion");

// ================ OBTENER NOTIFICACIONES DEL USUARIO ============================
$router->map('GET', "$entidad/user/mention-notifications", function() {
    global $database;
    $id_usuario = $_REQUEST["id_usuario"];
    $notifications = array();

    $codigo_error = "";
    $tipo_error = "";
    $mensaje_error = "";

    // Execute database operation within a transaction-like action
    $respuesta = $database->action(function($database) use (&$codigo_error, &$tipo_error, &$mensaje_error, &$id_usuario, &$notifications)
    {
        // Calculate date one month ago for filtering
        $oneMonthAgo = date('Y-m-d H:i:s', strtotime('-1 month'));
        // Database query to get comment notifications
        $notifications = $database->select("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["FROM_USER" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_ARTICLE" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_COMENTARIO" => ["ID_COMMENT" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FROM_USER",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_ARTICLE",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FROM_ARTICLE",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_COMMENT",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_MODIFICACION",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.NUEVA",
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.VISTO",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                "TBL_CUSTOM_BLOGUI_USUARIOS.FOTO_PERFIL",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_COMENTARIO.LIKES"
            ],
            [
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ID_USUARIO" => $id_usuario,
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.TIPO" => ["mention-blogui", "mention-blogui-comment"],
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_CREACION[>=]" => $oneMonthAgo,
                "ORDER" => ["TBL_CUSTOM_BLOGUI_NOTIFICACIONES.FECHA_CREACION" => "DESC"]
            ]
    );
    // Check if notifications were found
    if(!$notifications) {
        $codigo_error = "BDS-000005";
        $mensaje_error = "No comments notifications found";
        $tipo_error = "SQL QUERY";
        return false;
    }

    return true;

    }, true);

    // Check the result of the database operation
    if ($respuesta) {
        $response = [
            "response" => "success",
            "message" => "Mention notifications retrieved successfully",
            "data" => $notifications
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "Could not generate request correctly: <br> ERROR CODE: <b>".$codigo_error."</b> <br> Message: <b>".$mensaje_error."</b>"
        ];
    }

    print_r(json_encode($response));
    die();
}, $entidad."_mention_notifications");

// ================ GET ALL NOTIFICATIONS DE HACE 1 MES (MÁS RECIENTE PRIMERO) ============================
$router->map('GET', "$entidad/user/notifications", function() {
    global $database;
    function descifrarEmojis($texto) {
        if (!is_string($texto) || trim($texto) === '') return $texto;

        // Primero decodificamos los emojis válidos
        $texto_decodificado = preg_replace_callback(
            '/\[EMOJI:([A-Za-z0-9+\/=]+)\]/',
            function($match) {
                $decoded = base64_decode($match[1], true);
                return $decoded !== false ? $decoded : '';
            },
            $texto
        );

        // Si quedan restos de patrones sospechosos "[EMOJI", los eliminamos
        if (preg_match('/\[EMOJI[^]]*/', $texto_decodificado)) {
            $texto_decodificado = preg_replace('/\[EMOJI[^]]*/', '', $texto_decodificado);
        }

        // También eliminamos los casos donde quedó una codificación mal cerrada
        $texto_decodificado = preg_replace('/\[EMOJI.*?\]/', '', $texto_decodificado);

        // Eliminamos espacios dobles o saltos innecesarios tras limpiar
        return trim(preg_replace('/\s{2,}/', ' ', $texto_decodificado));
    }
    $id_usuario = $_REQUEST["id_usuario"] ?? null;

    if (!$id_usuario) {
        echo json_encode([
            "response" => "error",
            "message"  => "Falta el parámetro id_usuario"
        ]);
        die();
    }

    $codigo_error = "";
    $mensaje_error = "";
    $notifications = [];

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$id_usuario, &$notifications) {
        $oneMonthAgo = date('Y-m-d H:i:s', strtotime('-1 month'));

        // ================= LIKE NOTIFICATIONS =================
        $likeNotifications = $database->query(
            "SELECT 
                a.ID AS ARTICLE_ID,
                a.TITULO,
                a.LIKES,
                u.USUARIO,
                u.FOTO_PERFIL,
                u.ACTIVO,
                n.TIPO,
                n.VISTO,
                n.NUEVA,
                n.ID as NOTIFICATION_ID,
                n.FECHA_CREACION,
                l.FECHA_MODIFCACION AS FECHA_MODIFICACION
            FROM (
                SELECT l1.ID_ARTICULO, l1.FECHA_MODIFCACION, l1.ID_USUARIO
                FROM TBL_CUSTOM_BLOGUI_LIKE l1
                INNER JOIN (
                    SELECT ID_ARTICULO, MAX(FECHA_MODIFCACION) AS FECHA_MAX
                    FROM TBL_CUSTOM_BLOGUI_LIKE
                    WHERE ARCHIVADO = 0
                    GROUP BY ID_ARTICULO
                ) latest 
                ON l1.ID_ARTICULO = latest.ID_ARTICULO 
                AND l1.FECHA_MODIFCACION = latest.FECHA_MAX
            ) l
            INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES n 
                ON n.ID_ARTICLE = l.ID_ARTICULO AND n.FROM_USER = l.ID_USUARIO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON l.ID_USUARIO = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON l.ID_ARTICULO = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = l.ID_USUARIO 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = l.ID_USUARIO 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'like'
                AND n.ARCHIVADO = 0
                AND l.FECHA_MODIFCACION > :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY l.FECHA_MODIFCACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= FOLLOW NOTIFICATIONS =================
        $followNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.VISTO,
                n.NUEVA,
                n.FROM_USER,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'follow'
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= COMMENT / REPLY / LIKE-COMMENT NOTIFICATIONS =================
        $commentNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.ID_ARTICLE,
                n.ID_COMMENT,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                n.FROM_USER,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.TITULO,
                c.LIKES
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c ON n.ID_COMMENT = c.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND c.ARCHIVADO = 0
                AND n.TIPO IN ('comment', 'reply', 'like-comment')
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= MENTION NOTIFICATIONS =================
        $mentionNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.ID_ARTICLE,
                n.FROM_ARTICLE,
                n.ID_COMMENT,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.TITULO,
                c.LIKES
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c ON n.ID_COMMENT = c.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO IN ('mention-blogui', 'mention-blogui-comment', 'mention-user', 'mention-user-comment')
                AND n.FECHA_CREACION >= :fecha
                AND a.STATUS = 1
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= REQUEST-ACCESS NOTIFICATIONS =================
        $requestAccessNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.ID_ARTICLE,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.TITULO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'request-access'
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= APPROVED-CATEGORY NOTIFICATIONS =================
        $categoriaAprobadaNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.VISTO,
                n.NUEVA,
                n.ID_SUGGESTION,
                n.FROM_USER,
                n.FROM_ARTICLE,
                c.NOMBRE AS CATEGORIA_NOMBRE,
                c.ID as CATEGORIA_ID,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.STATUS AS ARTICULO_STATUS
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_CATEGORIA c ON c.ID = n.ID_SUGGESTION
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON u.ID = n.FROM_USER
            LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON a.ID = n.FROM_ARTICLE
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'approved-category'
                AND n.FECHA_CREACION >= :fecha
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= FOLLOWER-NEW-CATEGORY NOTIFICATIONS =================
        $followerNewCategoryNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.VISTO,
                n.NUEVA,
                n.ID_SUGGESTION AS CATEGORIA_ID,
                n.FROM_USER,
                n.FROM_ARTICLE,
                c.NOMBRE AS CATEGORIA_NOMBRE,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_CATEGORIA c ON c.ID = n.ID_SUGGESTION
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON u.ID = n.FROM_USER
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'follower-new-category'
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();
        
        // ================= CHALLENGE-NOTIFICATIONS =================
        $challengeNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.ID_CHALLENGE,
                n.ID_ARTICLE,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                c.TITULO,
                c.TIPO AS CHALLENGE_TIPO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGES c
                ON n.ID_CHALLENGE = c.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO IN ('challenge-notification', 'challenge-inscription', 'challenge-podium',
                'challenge-ended', 'challenge-first-reminder', 'challenge-second-reminder')
                AND n.FECHA_CREACION >= :fecha
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();
// ================= GROUP NOTIFICATIONS =================
        $groupNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION, 
                n.VISTO,
                n.NUEVA,
                n.FROM_USER,
                n.ID_SUGGESTION AS ID_GRUPO, 
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                g.NOMBRE AS GRUPO_NOMBRE 
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_GRUPOS g ON n.ID_SUGGESTION = g.ID 
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO IN ('GROUP_JOIN_PUBLIC', 'GROUP_REQUEST_PRIVATE', 'GROUP_ACCEPT_PRIVATE')
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= BLOGUI-PUBLISHED NOTIFICATIONS =================
        $publishedNotifications = $database->query("
            SELECT 
                n.ID,
                CASE 
                    WHEN cp.ID_BLOGUI IS NOT NULL THEN 'blogui-published-bc'
                    ELSE n.TIPO
                END AS TIPO,
                n.ID_ARTICLE,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.TITULO,
                ch.TITULO AS CHALLENGE_NOMBRE
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n

            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a 
                ON n.ID_ARTICLE = a.ID

            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u 
                ON n.FROM_USER = u.ID

            LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES cp
                ON cp.ID_BLOGUI = n.ID_ARTICLE
                AND cp.ARCHIVADO = 0

            LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGES ch
                ON ch.ID = cp.ID_CHALLENGE
                AND ch.ARCHIVADO = 0

            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario
                AND b2.ARCHIVADO = 0
            )

            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'blogui-published'
                AND n.ARCHIVADO = 0
                AND n.FECHA_CREACION >= :fecha
                AND a.STATUS = 1
                AND a.ARCHIVADO = 0
                AND b1.ID IS NULL
                AND b2.ID IS NULL

            ORDER BY n.FECHA_CREACION DESC
        ", [
            ":id_usuario" => $id_usuario,
            ":fecha" => $oneMonthAgo
        ])->fetchAll();

        // ================= INSIGNIA-ACEPTADA NOTIFICATIONS =================
        $insigniaAceptadaNotifications = $database->query("
            SELECT 
                n.ID,
                n.TIPO,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'insignia'
                AND n.FROM_USER IS NULL
                AND n.ARCHIVADO = 0
                AND n.FECHA_CREACION >= :fecha
            ORDER BY n.FECHA_CREACION DESC
        ", [
            ":id_usuario" => $id_usuario,
            ":fecha" => $oneMonthAgo
        ])->fetchAll();

        // ================= CUSTOM NOTIFICATIONS =================
        global $INSTANCIA;
        $customNotificationsQuery = "
            SELECT 
                n.ID,
                n.TIPO,
                n.ID_CHALLENGE,
                n.ID_ARTICLE,
                n.FROM_USER,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.NUEVA,
                n.VISTO,
                n.ID_INSTANCIA,
                p.TITULO AS PLANTILLA_TITULO,
                p.TEXTO AS PLANTILLA_TEXTO,
                p.TEXTO_HTML AS PLANTILLA_TEXTO_HTML,
                p.ICONO AS PLANTILLA_ICONO,
                p.URL_REDIRECCION AS PLANTILLA_URL_REDIRECCION,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                a.TITULO AS ARTICULO_TITULO,
                c.TITULO AS CHALLENGE_TITULO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS p
                ON n.ID_PLANTILLA = p.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGES c ON n.ID_CHALLENGE = c.ID
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ID_INSTANCIA = :id_instancia
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'custom'
                AND p.ARCHIVADO = 0
                AND p.ACTIVO = 1
                AND n.FECHA_CREACION >= :fecha
                AND n.ID_PLANTILLA IS NOT NULL
            ORDER BY n.FECHA_CREACION DESC
        ";

        try {
            $customNotifications = $database->query($customNotificationsQuery, [
                ":id_usuario" => $id_usuario,
                ":id_instancia" => $INSTANCIA,
                ":fecha" => $oneMonthAgo
            ])->fetchAll();
        } catch (\Exception $e) {
            $customNotificationsQuery = "
                SELECT 
                    n.ID,
                    n.TIPO,
                    n.ID_CHALLENGE,
                    n.ID_ARTICLE,
                    n.FROM_USER,
                    n.FECHA_CREACION,
                    n.FECHA_MODIFICACION,
                    n.NUEVA,
                    n.VISTO,
                    n.ID_INSTANCIA,
                    p.TITULO AS PLANTILLA_TITULO,
                    p.TEXTO AS PLANTILLA_TEXTO,
                    p.TEXTO_HTML AS PLANTILLA_TEXTO_HTML,
                    p.ICONO AS PLANTILLA_ICONO,
                    p.URL_REDIRECCION AS PLANTILLA_URL_REDIRECCION,
                    u.USUARIO,
                    u.NOMBRE,
                    u.FOTO_PERFIL,
                    u.ACTIVO,
                    a.TITULO AS ARTICULO_TITULO,
                    c.TITULO AS CHALLENGE_TITULO
                FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
                INNER JOIN TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS p
                    ON n.ID_PLANTILLA = p.ID
                LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
                LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON n.ID_ARTICLE = a.ID
                LEFT JOIN TBL_CUSTOM_BLOGUI_CHALLENGES c ON n.ID_CHALLENGE = c.ID
                WHERE 
                    n.ID_USUARIO = :id_usuario
                    AND n.ID_INSTANCIA = :id_instancia
                    AND n.ARCHIVADO = 0
                    AND n.TIPO = 'custom'
                    AND p.ARCHIVADO = 0
                    AND p.ACTIVO = 1
                    AND n.FECHA_CREACION >= :fecha
                ORDER BY n.FECHA_CREACION DESC
            ";
            $customNotifications = $database->query($customNotificationsQuery, [
                ":id_usuario" => $id_usuario,
                ":id_instancia" => $INSTANCIA,
                ":fecha" => $oneMonthAgo
            ])->fetchAll();
        }

        // ================= GROUP PUBLICATION =================
        $groupPublicationNotifications = $database->query(
            "SELECT
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.VISTO,
                n.NUEVA,
                n.FROM_USER,
                n.ID_SUGGESTION AS ID_GRUPO,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO,
                g.NOMBRE AS GRUPO_NOMBRE
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_GRUPOS g 
                ON n.ID_SUGGESTION = g.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario
                AND b2.ARCHIVADO = 0
            )
            WHERE
                n.ID_USUARIO = :id_usuario
                AND n.TIPO = 'group-publication'
                AND n.ARCHIVADO = 0
                AND b1.ID IS NULL
                AND b2.ID IS NULL
        
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario
            ]
        )->fetchAll();

        // ================= CHAT MESSAGE NOTIFICATIONS =================
        $chatMessageNotifications = $database->query(
            "SELECT 
                n.ID,
                n.TIPO,
                n.FECHA_CREACION,
                n.FECHA_MODIFICACION,
                n.VISTO,
                n.NUEVA,
                n.FROM_USER,
                u.USUARIO,
                u.NOMBRE,
                u.FOTO_PERFIL,
                u.ACTIVO
            FROM TBL_CUSTOM_BLOGUI_NOTIFICACIONES n
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON n.FROM_USER = u.ID
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b1 ON (
                b1.ID_USUARIO_QUE_BLOQUEA = :id_usuario 
                AND b1.ID_USUARIO_BLOQUEADO = n.FROM_USER 
                AND b1.ARCHIVADO = 0
            )
            LEFT JOIN TBL_CUSTOM_BLOGUI_BLOQUEOS b2 ON (
                b2.ID_USUARIO_QUE_BLOQUEA = n.FROM_USER 
                AND b2.ID_USUARIO_BLOQUEADO = :id_usuario 
                AND b2.ARCHIVADO = 0
            )
            WHERE 
                n.ID_USUARIO = :id_usuario
                AND n.ARCHIVADO = 0
                AND n.TIPO = 'chat-message'
                AND n.FECHA_CREACION >= :fecha
                AND b1.ID IS NULL
                AND b2.ID IS NULL
            ORDER BY n.FECHA_CREACION DESC",
            [
                ":id_usuario" => $id_usuario,
                ":fecha" => $oneMonthAgo
            ]
        )->fetchAll();

        // ================= CONSOLIDAR LIKES DE COMENTARIOS =================
        $likeCommentMap = [];
        $otherCommentNotifications = [];
        
        foreach ($commentNotifications ?: [] as $notif) {
            if ($notif["TIPO"] === 'like-comment') {
                $key = $notif["ID_COMMENT"];
                $current = $likeCommentMap[$key] ?? null;
                
                if (!$current || new DateTime($notif["FECHA_CREACION"]) > new DateTime($current["FECHA_CREACION"])) {
                    $likeCommentMap[$key] = $notif;
                }
            } else {
                $otherCommentNotifications[] = $notif;
            }
        }
        $consolidatedLikeComments = array_values($likeCommentMap);

        // ================= MERGE ALL =================
        $notifications = array_merge(
            $likeNotifications ?: [],
            $followNotifications ?: [],
            $consolidatedLikeComments,
            $otherCommentNotifications,
            $mentionNotifications ?: [],
            $requestAccessNotifications ?: [],
            $challengeNotifications ?: [],
            $publishedNotifications ?: [],
            $insigniaAceptadaNotifications ?: [],
            $categoriaAprobadaNotifications ?: [],
            $followerNewCategoryNotifications ?: [],
            $customNotifications ?: [],
            $groupNotifications ?: [],
            $groupPublicationNotifications ?: [],
            $chatMessageNotifications ?: []
        );

        // ================= NORMALIZAR FORMATO ESCALABLE =================
        $aliases = [
            "challenge-notification" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "challenge-inscription" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "challenge-podium" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "challenge-ended" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "challenge-first-reminder" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "challenge-second-reminder" => [
                "USER_USUARIO" => "BloguiChallenge",
                "USER_NOMBRE" => "BloguiChallenge",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            ],
            "blogui-published" => [
                "USER_USUARIO" => "Blogui",
                "USER_NOMBRE" => "Blogui",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-published" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M3 3h18v4H3zm3 6h12v12H6z"/></svg>'
            ],
            "insignia" => [
                "USER_USUARIO" => "Blogui",
                "USER_NOMBRE" => "Blogui",
                "USER_FOTO_PERFIL" => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"><path fill="#F1928D" d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4" stroke="white" stroke-width="2" fill="none"/></svg>'
            ],
            "custom" => [
                "USER_USUARIO" => "Blogui",
                "USER_NOMBRE" => "Blogui",
            ],
        ];

        $notifications = array_map(function($n) use ($aliases) {
            $tipo = $n["TIPO"] ?? '';
            $base = [
                "ID" => $n["ID"] ?? $n["NOTIFICATION_ID"] ?? null,
                "TIPO" => $n["TIPO"],
                "FECHA_CREACION" => $n["FECHA_CREACION"],
                "FECHA_MODIFICACION" => $n["FECHA_MODIFICACION"],
                "VISTO" => $n["VISTO"] ?? null,
                "NUEVA" => $n["NUEVA"] ?? null,
                "USER_USUARIO" => $n["USUARIO"] ?? null,
                "USER_NOMBRE" => $n["NOMBRE"] ?? null,
                "USER_FOTO_PERFIL" => $n["FOTO_PERFIL"] ?? null,
                "ACTIVO" => $n["ACTIVO"] ?? null,
                "ARTICLE_ID" => $n["ARTICLE_ID"] ?? $n["ID_ARTICLE"] ?? null,
                "CHALLENGE_ID" => $n["CHALLENGE_ID"] ?? $n["ID_CHALLENGE"] ?? null,
                "TITULO" => $n["TITULO"] ?? null,
                "COMMENT_ID" => $n["ID_COMMENT"] ?? null,
                "LIKES" => $n["LIKES"] ?? null,
                "FROM_USER" => $n["FROM_USER"] ?? null,
                "FOLLOWER_USUARIO" => $n["USUARIO"] ?? null,
                "FOLLOWER_NOMBRE" => $n["NOMBRE"] ?? null,
                "FOLLOWER_FOTO_PERFIL" => $n["FOTO_PERFIL"] ?? null,
                "CATEGORIA_NOMBRE" => $n["CATEGORIA_NOMBRE"] ?? null,
                "CATEGORIA_ID" => $n["CATEGORIA_ID"] ?? null,
                "ARTICULO_STATUS" => $n["ARTICULO_STATUS"] ?? null,
                "CHALLENGE_NOMBRE" => $n["CHALLENGE_NOMBRE"] ?? null,
                "PLANTILLA_TITULO" => $n["PLANTILLA_TITULO"] ?? null,
                "PLANTILLA_TEXTO" => $n["PLANTILLA_TEXTO"] ?? null,
                "PLANTILLA_TEXTO_HTML" => $n["PLANTILLA_TEXTO_HTML"] ?? null,
                "PLANTILLA_ICONO" => $n["PLANTILLA_ICONO"] ?? null,
                "PLANTILLA_URL_REDIRECCION" => $n["PLANTILLA_URL_REDIRECCION"] ?? null,
                "ARTICULO_TITULO" => $n["ARTICULO_TITULO"] ?? null,
                "CHALLENGE_TITULO" => $n["CHALLENGE_TITULO"] ?? null,
                "CHALLENGE_TIPO" => $n["CHALLENGE_TIPO"] ?? null,
                "ID_CHALLENGE" => $n["ID_CHALLENGE"] ?? null,
                "GRUPO_NOMBRE" => $n["GRUPO_NOMBRE"] ?? null,
                "ID_GRUPO" => $n["ID_GRUPO"] ?? null
            ];

            //Descifrar emojis en TITULO
            if (isset($base["TITULO"])) {
                $base["TITULO"] = descifrarEmojis($base["TITULO"]);
            }

            // Aplicar alias si existe para el tipo
            if (isset($aliases[$tipo])) {
                foreach ($aliases[$tipo] as $key => $valor) {
                    $base[$key] = $valor;
                }
            }
        
            // Reemplazo de usuarios inactivos
            if (isset($base['ACTIVO']) && $base['ACTIVO'] == 0) {
                $base['USER_USUARIO'] = "UsuarioDeBlogui";
                $base['USER_NOMBRE']  = "Cuenta Eliminada";
                $base['USER_FOTO_PERFIL'] = null;
            }
        
            // Sustituciones específicas según tipo
            switch($n["TIPO"]) {
                case "like":
                    break;
                case "follow":
                    break;
                case "comment":
                case "reply":
                case "like-comment":
                    break;
                case "mention-blogui":
                case "mention-blogui-comment":
                case "mention-user":
                case "mention-user-comment":
                    break;
            }

            return $base;
        }, $notifications);
        // ================= FILTRAR NOTIFICACIONES POR FECHA =================
        $nowTs = time();
        $notifications = array_filter($notifications, function($n) use ($nowTs) {
            $fecha = $n['FECHA_CREACION'];
            return strtotime($fecha) <= $nowTs;
        });

        // ================= REEMPLAZAR DATOS DE USUARIOS INACTIVOS =================
        // Solo aplicar esta lógica si el usuario no está bloqueado (ya fueron filtrados en las consultas SQL)
        foreach ($notifications as &$notif) {
            if (isset($notif['ACTIVO']) && $notif['ACTIVO'] == 0) {
                $notif['USER_USUARIO'] = "UsuarioDeBlogui";
                $notif['USER_NOMBRE']  = "Cuenta Eliminada";
                $notif['USER_FOTO_PERFIL'] = null;
                $notif['FOLLOWER_USUARIO'] = "UsuarioDeBlogui";
                $notif['FOLLOWER_NOMBRE']  = "Cuenta Eliminada";
                $notif['FOLLOWER_FOTO_PERFIL'] = null;
            }
        }

        // ================= ORDENAR =================
        usort($notifications, function($a, $b) {
            return strtotime($b['FECHA_CREACION']) <=> strtotime($a['FECHA_CREACION']);
        });

        if (empty($notifications)) {
            $codigo_error = "BDS-000006";
            $mensaje_error = "No existen notificaciones actualmente";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message"  => "Notificaciones recuperadas correctamente",
            "data"     => $notifications
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message"  => "Error: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ]);
    }
    die();
}, $entidad."_all_notifications");

// ================ EMAIL NOTIFICACIÓN LIKE BLOGUI =================
$router->map('POST', "$entidad/email_notificacion_like/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_articulo = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_articulo = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_articulo,
    ]);
    
    if (!$usuario_articulo || $usuario_articulo != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "le ha dado like a tu blogui";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Artículo";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Nuevo like en tu blogui!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de like';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de like';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_like");

// ================ EMAIL NOTIFICACIÓN COMENTARIO BLOGUI =================
$router->map('POST', "$entidad/email_notificacion_comentario/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_articulo = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_seguido = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_articulo
    ]);

    if (!$usuario_seguido || $usuario_seguido != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "ha comentado en tu blogui";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Artículo";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Nuevo comentario en tu blogui!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de comentario';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de comentario';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_comentario");

// ================ EMAIL NOTIFICACIÓN SEGUIDOR BLOGUI =================
$router->map('POST', "$entidad/email_notificacion_seguidor/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_seguido = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_seguido = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_seguido
    ]);

    if (!$usuario_seguido || $usuario_seguido != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "te está siguiendo";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Tu perfil";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Nuevo seguidor en tu perfil!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de seguimiento';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de seguimiento';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_seguidor");

// ================ EMAIL NOTIFICACIÓN LIKE COMENTARIO =================
$router->map('POST', "$entidad/email_notificacion_like_comentario/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_receptor = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_receptor = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_receptor
    ]);

    if (!$usuario_receptor || $usuario_receptor != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "ha dado like a tu comentario";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Comentario";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Nuevo like en tu comentario!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de like al comentario';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de like al comentario';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_like_comentario");

// ================ EMAIL NOTIFICACIÓN MENCION BLOGUI =================
$router->map('POST', "$entidad/email_notificacion_mencion_blogui/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_receptor = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_receptor = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_receptor
    ]);

    if (!$usuario_receptor || $usuario_receptor != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "ha mencionado tu blogui";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Artículo";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Tu blogui ha sido mencionado!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de mención de blogui';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de mención de blogui';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_mencion_blogui");

// ================ EMAIL NOTIFICACIÓN MENCION USUARIO =================
$router->map('POST', "$entidad/email_notificacion_mencion_usuario/", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario_receptor = $datos['id_usuario_receptor'];

    // AGREGAR ESTA VALIDACIÓN ANTES DEL ENVÍO DEL CORREO
    $usuario_receptor = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "NOTIFICACIONES_EMAIL", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_usuario_receptor
    ]);

    if (!$usuario_receptor || $usuario_receptor != 1) {
        $response = [
            "response" => "warning",
            "message" => "Usuario no tiene notificaciones de email activadas"
        ];
        print_r(json_encode($response));
        return;
    }

    // Validar que se reciban los datos necesarios
    if (!$datos || !isset($datos['email_receptor'])) {
        $response = [
            "response" => "error",
            "message" => "Datos de correo incompletos. Recibido: " . ($datos)
        ];
        print_r(json_encode($response));
        return;
    }

    // Extraer datos del correo (con valores por defecto si no están presentes)
    $imagen_circular = $datos['imagen_circular'];
    $usuario_receptor = $datos['usuario_receptor'] ?? "Usuario";
    $usuario_interactor = $datos['usuario_interactor'] ?? "Usuario";
    $tipo_interaccion = $datos['tipo_interaccion'] ?? "te ha mencionado";
    $contenido_interactuado = $datos['contenido_interactuado'] ?? "Artículo";
    $link = $datos['link'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name' => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $datos['email_receptor'],
                    ]
                ],
                'TemplateID' => 7220707,
                'TemplateLanguage' => true,
                'Subject' => '¡Has sido mencionado!',
                'Variables' => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_receptor' => $usuario_receptor,
                    'usuario_interactor' => $usuario_interactor,
                    'tipo_interaccion' => $tipo_interaccion,
                    'contenido_interactuado' => $contenido_interactuado,
                    'link' => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        
        // end envio de email
        $envio_response = $email_result->getData()['Messages'][0];
        if ($envio_response['Status'] === 'success') {
            $response['response'] = 'success';
            $response['message'] = 'Se ha enviado la notificación de mención de usuario';
        } else {
            $response['response'] = 'warning';
            $response['message'] = 'No se ha enviado la notificación de mención de usuario';
        }

        $response['data'] = ['email_info' => $envio_response];
    } catch (Exception $e) {
        $response['response'] = 'error';
        $response['message'] = 'Excepción al enviar correo: ' . $e->getMessage();
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_mencion_usuario");

// ================ GET SITIO BLOGUI CONFIG =================
$router->map('GET', "$entidad/config/sitio_blogui/", function () {
    global $database, $INSTANCIA;
    
    try {
        $sitio_config = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => "SitioBlogui"
        ]);

        if ($sitio_config) {
            $response = [
                "response" => "success",
                "data" => [
                    "sitio_url" => $sitio_config
                ]
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "Configuración de sitio no encontrada"
            ];
        }
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error al obtener configuración: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_get_sitio_blogui_config");

// ================== ENDPOINT PARA REPORTE DE COMENTARIOS ===========================
$router->map('GET', "$entidad/comentario/reportes-abiertos", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    try {

        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        if ($limit <= 0) { $limit = 100; }
        if ($limit > 1000) { $limit = 1000; } 


        $sql = "
            SELECT
                r.ID_COMENTARIO                                AS id_comentario,
                c.AUTHOR                                       AS autor_comentario,
                c.CONTENIDO                                    AS contenido_comentario,
                a.TITULO                                       AS titulo_articulo,
                COUNT(*)                                       AS cantidad_reportes
            FROM TBL_CUSTOM_BLOGUI_REPORTES r
            INNER JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c
                ON c.ID = r.ID_COMENTARIO
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
                ON a.ID = c.ID_ARTICULO
            WHERE
                r.STATUS = 'open'
                AND r.ARCHIVADO = 0
                /* Si manejas instancias, filtramos por la actual */
                " . (isset($INSTANCIA) ? "AND r.ID_INSTANCIA = :instancia" : "") . "
            GROUP BY
                r.ID_COMENTARIO, c.AUTHOR, c.CONTENIDO, a.TITULO
            ORDER BY
                cantidad_reportes DESC,
                r.ID_COMENTARIO ASC
            LIMIT :lim
        ";


        $stmt = $database->pdo->prepare($sql);

        if (isset($INSTANCIA)) {
            $stmt->bindValue(':instancia', (int)$INSTANCIA, PDO::PARAM_INT);
        }
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $data = array_map(function ($r) {
            return [
                "id_comentario"       => (int)($r['id_comentario'] ?? 0), 
                "autor_comentario"    => $r['autor_comentario'] ?? '',
                "contenido_comentario"=> $r['contenido_comentario'] ?? '',
                "titulo_articulo"     => $r['titulo_articulo'] ?? '',
                "cantidad_reportes"   => (int)($r['cantidad_reportes'] ?? 0),
            ];
        }, $rows);

        echo json_encode([
            "response" => "success",
            "message"  => count($data) ? "OK" : "No hay reportes abiertos.",
            "data"     => $data
        ], JSON_UNESCAPED_UNICODE);
        return;

    } catch (Throwable $e) {
        // Error controlado
        echo json_encode([
            "response" => "error",
            "message"  => "Error al consultar reportes de comentarios: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
}, $entidad . "_comentario_reportes_abiertos");

// ================== RESOLVER REPORTE DE COMENTARIO (ENDPOINT MODIFICADO) ===========================

$router->map('POST', "$entidad/comentario/resolver-reporte", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    // Leer JSON
    $raw  = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    $idComentario = isset($body['id_comentario']) ? (int)$body['id_comentario'] : 0;
    $accion       = isset($body['accion']) ? trim((string)$body['accion']) : '';
    $confirmacion = $body['confirmacion'] ?? null;

    // Validaciones
    if ($idComentario <= 0) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: id_comentario debe ser un entero > 0"]);
        return;
    }
    if ($accion !== 'mantener' && $accion !== 'eliminar') {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: accion debe ser 'mantener' o 'eliminar'"]);
        return;
    }
    if ($accion === 'eliminar' && $confirmacion !== true) {
        echo json_encode(["response"=>"error","message"=>"Se requiere confirmación explícita (confirmacion=true) para eliminar el comentario."]);
        return;
    }

    // Transacción
    $result = $database->action(function(\Medoo\Medoo $db) use ($idComentario, $accion, $INSTANCIA) {

        $comentario = $db->get('TBL_CUSTOM_BLOGUI_COMENTARIO',
            ['ID','AUTHOR','ID_ARTICULO','THREAD','ARCHIVADO'],
            ['ID' => $idComentario, 'ARCHIVADO' => 0]
        );
        if (!$comentario) {
            return ['ok'=>false, 'msg'=>'Comentario no encontrado o ya archivado.'];
        }

        $repWhereBase = ['ID_COMENTARIO' => $idComentario];
        if (isset($INSTANCIA)) $repWhereBase['ID_INSTANCIA'] = $INSTANCIA;

        if ($accion === 'mantener') {
            // ---- MANTENER ----

            $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [
                'STATUS'            => 'close',
                'ARCHIVADO'         => 1,
                'FECHA_ELIMINACION' => $db->raw('NOW()')
            ], $repWhereBase);


            return ['ok'=>true, 'msg'=>'¡Reporte resuelto correctamente! El comentario se mantiene.'];
        }


        $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO', ['ARCHIVADO' => 1], ['ID' => $idComentario]);
        if ($db->error()[1] > 0) {
            return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al archivar el comentario.'];
        }

        if (!is_null($comentario['THREAD'])) {
            $padre = $db->get('TBL_CUSTOM_BLOGUI_COMENTARIO',
                ['TOTAL_RESPUESTAS'],
                ['ID' => (int)$comentario['THREAD'], 'ARCHIVADO' => 0]
            );
            if ($padre && (int)$padre['TOTAL_RESPUESTAS'] > 0) {
                $nuevoTotal = max(0, ((int)$padre['TOTAL_RESPUESTAS']) - 1);
                $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO',
                    ['TOTAL_RESPUESTAS' => $nuevoTotal],
                    ['ID' => (int)$comentario['THREAD']]
                );
                if ($db->error()[1] > 0) {
                    return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al actualizar TOTAL_RESPUESTAS.'];
                }
            }
        }
        $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO',
            ['ARCHIVADO' => 1],
            ['THREAD' => $idComentario, 'ARCHIVADO' => 0]
        );
        if ($db->error()[1] > 0) {
            return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al archivar respuestas del comentario.'];
        }

        $count = $db->count('TBL_CUSTOM_BLOGUI_COMENTARIO', '*',
            ['ID_ARTICULO' => (int)$comentario['ID_ARTICULO'], 'ARCHIVADO' => 0]
        );
        $db->update('TBL_CUSTOM_BLOGUI_ARTICULO',
            ['COMENTARIOS' => (int)$count],
            ['ID' => (int)$comentario['ID_ARTICULO']]
        );
        if ($db->error()[1] > 0) {
            return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al actualizar contador de comentarios del artículo.'];
        }
        $hijos = $db->select('TBL_CUSTOM_BLOGUI_COMENTARIO','ID', ['THREAD'=>$idComentario]) ?: [];
        $idsForReports = array_map('intval', $hijos);
        $idsForReports[] = $idComentario;

        $repWhere = [
            'ID_COMENTARIO' => $idsForReports
        ];
        if (isset($INSTANCIA)) $repWhere['ID_INSTANCIA'] = $INSTANCIA;

        $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [
            'STATUS'            => 'close',
            'ARCHIVADO'         => 1,
            'FECHA_ELIMINACION' => $db->raw('NOW()')
        ], $repWhere);


        return ['ok'=>true, 'msg'=>'Comentario eliminado y reportes cerrados correctamente.'];
    }, true);

    // Respuesta final
    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al resolver el/los reporte(s).') : 'Error al resolver el/los reporte(s).';
        echo json_encode(["response"=>"error","message"=>$message], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode(["response"=>"success","message"=>$result['msg']], JSON_UNESCAPED_UNICODE);
}, $entidad . "_resolver_reporte_comentario");


// ================== CREAR REPORTE DE COMENTARIO===========================
$router->map('POST', "$entidad/comentario/reporte", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    // Leer JSON
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];

    $id_comentario = isset($data['id_comentario']) ? (int)$data['id_comentario'] : 0;
    $id_reporter   = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;
    $reason        = trim($data['reason'] ?? '');
    $details       = trim($data['details'] ?? '');

    // Validaciones básicas
    if ($id_comentario <= 0 || $id_reporter <= 0) {
        echo json_encode([
            "response" => "error",
            "message"  => "Parámetros inválidos. El comentario no es válido o no has iniciado sesión."
        ]);
        return;
    }

    // Validar catálogo de motivos
    $allowedReasons = ['sexual','violence','hate','harassment','dangerous','self-harm','other'];
    if (!in_array($reason, $allowedReasons, true)) {
        echo json_encode(["response" => "error", "message" => "Motivo inválido."]);
        return;
    }
    
    if ($reason === 'other' && mb_strlen($details) < 10) {
        echo json_encode(["response" => "error", "message" => "Para el motivo 'otro' debes especificar detalles (mínimo 10 caracteres)."]);
        return;
    }

    // Transacción
    $result = $database->action(function($database) use ($id_comentario, $id_reporter, $reason, $details, $INSTANCIA) {

        $comentario = $database->get('TBL_CUSTOM_BLOGUI_COMENTARIO', ['ID', 'AUTHOR', 'ID_ARTICULO'], ['ID' => $id_comentario]);

        if (!$comentario) {
            return ['ok' => false, 'code' => 'NOT_FOUND', 'msg' => 'El comentario no existe.'];
        }
        
        $articleId = (int)$comentario['ID_ARTICULO'];
        $existente = $database->get('TBL_CUSTOM_BLOGUI_REPORTES', ['ID'], [
            'ID_COMENTARIO'       => $id_comentario,
            'ID_USUARIO_REPORTA' => $id_reporter,
            'TIPO_REPORTE'     => 'comentario',
            'STATUS'           => 'open',
            'ARCHIVADO'        => 0
        ]);

        if ($existente) {
            return ['ok' => true, 'dup' => true, 'id' => (int)$existente['ID'], 'msg' => 'Ya existe un reporte abierto para este comentario por este usuario.'];
        }

        $database->insert('TBL_CUSTOM_BLOGUI_REPORTES', [
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_COMENTARIO'        => $id_comentario,
            'ID_USUARIO_REPORTA'  => $id_reporter,
            'TIPO_REPORTE'      => 'comentario',
            'ID_USUARIO_REPORTADO' => (int)$comentario['AUTHOR'],
            'ID_ARTICULO'        => $articleId,
            'MOTIVO'            => $reason,
            'DETALLES'           => $details !== '' ? $details : null,
            'STATUS'            => 'open',
            'ARCHIVADO'         => 0
        ]);

        $newId = (int)$database->id();
        if ($newId <= 0) {
            return ['ok' => false, 'code' => 'INSERT_FAIL', 'msg' => 'No fue posible crear el reporte.'];
        }

        return ['ok' => true, 'dup' => false, 'id' => $newId, 'msg' => 'Reporte creado correctamente.'];
    }, true);


    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al crear el reporte') : 'Error al crear el reporte';
        echo json_encode(["response" => "error", "message"  => $message]);
        return;
    }

    if (!empty($result['dup'])) {
        echo json_encode([
            "response"       => "success",
            "message"        => $result['msg'],
            "already_exists" => true,
            "data"           => ["id" => $result['id'], "status" => "open"]
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id" => $result['id'], "status" => "open"]
    ]);
}, $entidad . "_crear_reporte_comentario");

// ================== CREAR REPORTE DE ARTICULO ============================
$router->map('POST', "$entidad/articulo/reporte", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];

    $id_articulo = isset($data['id_articulo']) ? (int)$data['id_articulo'] : 0;
    $id_reporter   = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;
    $reason        = trim($data['reason'] ?? '');
    $details       = trim($data['details'] ?? '');

    if ($id_articulo <= 0 || $id_reporter <= 0) {
        echo json_encode([
            "response" => "error",
            "message"  => "Parámetros inválidos. El artículo no es válido o no has iniciado sesión."
        ]);
        return;
    }

    $allowedReasons = ['sexual','violence','hate','harassment','dangerous','self-harm','spam','misinformation','other'];
    if (!in_array($reason, $allowedReasons, true)) {
        echo json_encode(["response" => "error", "message" => "Motivo inválido."]);
        return;
    }
    
    if ($reason === 'other' && mb_strlen($details) < 10) {
        echo json_encode(["response" => "error", "message" => "Para el motivo 'otro' debes especificar detalles (mínimo 10 caracteres)."]);
        return;
    }

    $result = $database->action(function($database) use ($id_articulo, $id_reporter, $reason, $details, $INSTANCIA) {

        $articulo = $database->get('TBL_CUSTOM_BLOGUI_ARTICULO', ['ID', 'AUTHOR'], ['ID' => $id_articulo]);

        if (!$articulo) {
            return ['ok' => false, 'code' => 'NOT_FOUND', 'msg' => 'El artículo no existe.'];
        }
        
        $existente = $database->get('TBL_CUSTOM_BLOGUI_REPORTES', ['ID'], [
            'ID_ARTICULO'       => $id_articulo,
            'ID_USUARIO_REPORTA' => $id_reporter,
            'TIPO_REPORTE'     => 'articulo',
            'STATUS'           => 'open',
            'ARCHIVADO'        => 0
        ]);

        if ($existente) {
            return ['ok' => true, 'dup' => true, 'id' => (int)$existente['ID'], 'msg' => 'Ya existe un reporte abierto para este artículo por este usuario.'];
        }

        $database->insert('TBL_CUSTOM_BLOGUI_REPORTES', [
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_ARTICULO'       => $id_articulo,
            'ID_USUARIO_REPORTA'  => $id_reporter,
            'TIPO_REPORTE'      => 'articulo',
            'ID_USUARIO_REPORTADO' => (int)$articulo['AUTHOR'],
            'MOTIVO'            => $reason,
            'DETALLES'           => $details !== '' ? $details : null,
            'STATUS'            => 'open',
            'ARCHIVADO'         => 0
        ]);

        $newId = (int)$database->id();
        if ($newId <= 0) {
            return ['ok' => false, 'code' => 'INSERT_FAIL', 'msg' => 'No fue posible crear el reporte.'];
        }

        return ['ok' => true, 'dup' => false, 'id' => $newId, 'msg' => 'Reporte creado correctamente.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al crear el reporte') : 'Error al crear el reporte';
        echo json_encode(["response" => "error", "message"  => $message]);
        return;
    }

    if (!empty($result['dup'])) {
        echo json_encode([
            "response"       => "success",
            "message"        => $result['msg'],
            "already_exists" => true,
            "data"           => ["id" => $result['id'], "status" => "open"]
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id" => $result['id'], "status" => "open"]
    ]);
}, $entidad . "_crear_reporte_articulo");

// ================== CREAR REPORTE DE USUARIO ============================
$router->map('POST', "$entidad/usuario/reporte", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];

    $id_usuario_reportado = isset($data['id_usuario_reportado']) ? (int)$data['id_usuario_reportado'] : 0;
    $id_reporter   = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;
    $reason        = trim($data['reason'] ?? '');
    $details       = trim($data['details'] ?? '');

    if ($id_usuario_reportado <= 0 || $id_reporter <= 0) {
        echo json_encode([
            "response" => "error",
            "message"  => "Parámetros inválidos. El usuario no es válido o no has iniciado sesión."
        ]);
        return;
    }

    if ($id_usuario_reportado === $id_reporter) {
        echo json_encode([
            "response" => "error",
            "message"  => "No puedes reportarte a ti mismo."
        ]);
        return;
    }

    $allowedReasons = ['sexual','violence','hate','harassment','dangerous','self-harm','spam','impersonation','other'];
    if (!in_array($reason, $allowedReasons, true)) {
        echo json_encode(["response" => "error", "message" => "Motivo inválido."]);
        return;
    }
    
    if ($reason === 'other' && mb_strlen($details) < 10) {
        echo json_encode(["response" => "error", "message" => "Para el motivo 'otro' debes especificar detalles (mínimo 10 caracteres)."]);
        return;
    }

    $result = $database->action(function($database) use ($id_usuario_reportado, $id_reporter, $reason, $details, $INSTANCIA) {

        $usuario = $database->get('TBL_CUSTOM_BLOGUI_USUARIOS', ['ID'], ['ID' => $id_usuario_reportado]);

        if (!$usuario) {
            return ['ok' => false, 'code' => 'NOT_FOUND', 'msg' => 'El usuario no existe.'];
        }
        
        $existente = $database->get('TBL_CUSTOM_BLOGUI_REPORTES', ['ID'], [
            'ID_USUARIO_REPORTADO' => $id_usuario_reportado,
            'ID_USUARIO_REPORTA' => $id_reporter,
            'TIPO_REPORTE'     => 'usuario',
            'STATUS'           => 'open',
            'ARCHIVADO'        => 0
        ]);

        if ($existente) {
            return ['ok' => true, 'dup' => true, 'id' => (int)$existente['ID'], 'msg' => 'Ya existe un reporte abierto para este usuario por este usuario.'];
        }

        $database->insert('TBL_CUSTOM_BLOGUI_REPORTES', [
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_USUARIO_REPORTA'  => $id_reporter,
            'TIPO_REPORTE'      => 'usuario',
            'ID_USUARIO_REPORTADO' => $id_usuario_reportado,
            'MOTIVO'            => $reason,
            'DETALLES'           => $details !== '' ? $details : null,
            'STATUS'            => 'open',
            'ARCHIVADO'         => 0
        ]);

        $newId = (int)$database->id();
        if ($newId <= 0) {
            return ['ok' => false, 'code' => 'INSERT_FAIL', 'msg' => 'No fue posible crear el reporte.'];
        }

        return ['ok' => true, 'dup' => false, 'id' => $newId, 'msg' => 'Reporte creado correctamente.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al crear el reporte') : 'Error al crear el reporte';
        echo json_encode(["response" => "error", "message"  => $message]);
        return;
    }

    if (!empty($result['dup'])) {
        echo json_encode([
            "response"       => "success",
            "message"        => $result['msg'],
            "already_exists" => true,
            "data"           => ["id" => $result['id'], "status" => "open"]
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id" => $result['id'], "status" => "open"]
    ]);
}, $entidad . "_crear_reporte_usuario");

// ============= ENDPOINT PARA OBTENER APELACIONES ====================
$router->map('GET', "$entidad/comentario/apelaciones", function () {
    global $database, $INSTANCIA;
    header('Content-Type: application/json; charset=utf-8');
    try {
        $bindings = [':status' => 'pendiente'];
        $sql = "SELECT ap.ID AS id_apelacion, ap.TEXTO_APELACION AS texto_apelacion, ap.FECHA_CREACION AS fecha_apelacion, r.ID_COMENTARIO AS id_comentario, c.CONTENIDO AS contenido_comentario, u.USUARIO AS autor_comentario, art.TITULO AS titulo_articulo, (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_REPORTES WHERE ID_COMENTARIO = r.ID_COMENTARIO) as cantidad_reportes FROM TBL_CUSTOM_BLOGUI_APELACIONES ap JOIN TBL_CUSTOM_BLOGUI_REPORTES r ON ap.ID_REPORTE = r.ID JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c ON r.ID_COMENTARIO = c.ID JOIN TBL_CUSTOM_BLOGUI_USUARIOS u ON c.AUTHOR = u.ID JOIN TBL_CUSTOM_BLOGUI_ARTICULO art ON c.ID_ARTICULO = art.ID WHERE ap.STATUS = :status";
        if (isset($INSTANCIA)) {
            $sql .= " AND ap.ID_INSTANCIA = :instancia";
            $bindings[':instancia'] = (int)$INSTANCIA;
        }
        $sql .= " ORDER BY ap.FECHA_CREACION ASC";
        $stmt = $database->pdo->prepare($sql);
        $stmt->execute($bindings);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $data = array_map(function ($r) {
            return ["id_apelacion" => (int)($r['id_apelacion']), "texto_apelacion" => $r['texto_apelacion'], "fecha_apelacion" => $r['fecha_apelacion'], "id_comentario" => (int)($r['id_comentario']), "contenido_comentario" => $r['contenido_comentario'], "autor_comentario" => $r['autor_comentario'], "titulo_articulo" => $r['titulo_articulo'], "cantidad_reportes" => (int)($r['cantidad_reportes'])];
        }, $rows);
        echo json_encode(["response" => "success", "message"  => count($data) ? "OK" : "No hay apelaciones pendientes.", "data" => $data], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        echo json_encode(["response" => "error", "message"  => "Error al consultar apelaciones: " . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_get_apelaciones");

// ============= NUEVO ENDPOINT PARA CREAR APELACIONES ==================
$router->map('POST', "$entidad/comentario/crear-apelacion", function () {
    global $database, $INSTANCIA;
    header('Content-Type: application/json; charset=utf-8');

    // Leer JSON del body
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];

    // Capturar y limpiar datos
    $id_reporte = isset($data['id_reporte']) ? (int)$data['id_reporte'] : 0;
    $texto_apelacion = trim($data['texto_apelacion'] ?? '');

    // Validaciones básicas
    if ($id_reporte <= 0) {
        echo json_encode(["response" => "error", "message" => "Parámetro inválido: id_reporte debe ser un entero > 0."]);
        return;
    }
    if (mb_strlen($texto_apelacion) < 20) {
        echo json_encode(["response" => "error", "message" => "La justificación de la apelación debe tener al menos 20 caracteres."]);
        return;
    }

    // Transacción para garantizar la integridad de los datos
    $result = $database->action(function($db) use ($id_reporte, $texto_apelacion, $INSTANCIA) {


        $reporte = $db->get('TBL_CUSTOM_BLOGUI_REPORTES', ['ID'], ['ID' => $id_reporte]);
        if (!$reporte) {
            return ['ok' => false, 'msg' => 'El reporte especificado no existe.'];
        }


        $existente = $db->get('TBL_CUSTOM_BLOGUI_APELACIONES', ['ID'], ['ID_REPORTE' => $id_reporte]);
        if ($existente) {
            return ['ok' => true, 'dup' => true, 'id' => (int)$existente['ID'], 'msg' => 'Ya se ha enviado una apelación para este caso. Nuestro equipo la revisará pronto.'];
        }


        $db->insert('TBL_CUSTOM_BLOGUI_APELACIONES', [
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_REPORTE'        => $id_reporte,
            'TEXTO_APELACION'   => $texto_apelacion,
            'STATUS'            => 'pendiente' 
        ]);

        $newId = (int)$db->id();
        if ($newId <= 0) {
            return ['ok' => false, 'msg' => 'No fue posible registrar tu apelación. Inténtalo de nuevo.'];
        }

        return ['ok' => true, 'dup' => false, 'id' => $newId, 'msg' => 'Tu apelación ha sido enviada correctamente.'];
    }, true);


    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al procesar la apelación') : 'Error al procesar la apelación';
        echo json_encode(["response" => "error", "message"  => $message], JSON_UNESCAPED_UNICODE);
        return;
    }

    if (!empty($result['dup'])) {
        echo json_encode([
            "response"       => "success",
            "message"        => $result['msg'],
            "already_exists" => true,
            "data"           => ["id_apelacion" => $result['id']]
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id_apelacion" => $result['id']]
    ], JSON_UNESCAPED_UNICODE);

}, $entidad . "_crear_apelacion");

// ============== CREAR REPORTE DE SOPORTE =====================
$router->map('POST', "$entidad/soporte/reporte", function () {
    global $database, $INSTANCIA, $response;

    $json = file_get_contents("php://input");
    $reporte = json_decode($json);

    // Validaciones mínimas
    if (!isset($reporte->ID_USUARIO) || !isset($reporte->ASUNTO) || !isset($reporte->TIPO) || !isset($reporte->DETALLES)) {
        $response = [
            "response" => "error",
            "message" => "Faltan campos obligatorios (ID_USUARIO, ASUNTO, TIPO, DETALLES)"
        ];
        print_r(json_encode($response));
        die();
    }

    // Validar tipo permitido
    $tiposValidos = ['Soporte técnico','Sugerencia','Reporte de bugs','Consulta general','Feedback','Otros'];
    if (!in_array($reporte->TIPO, $tiposValidos)) {
        $response = ["response" => "error", "message" => "Tipo de reporte no válido"];
        print_r(json_encode($response));
        die();
    }

    $database->action(function ($database) use ($reporte) {
        global $response;

        $columns = [
            "ID_USUARIO"           => $reporte->ID_USUARIO,
            "ASUNTO"               => $reporte->ASUNTO,
            "TIPO"                 => $reporte->TIPO,
            "DETALLES"             => $reporte->DETALLES,
            "ARCHIVO_ADJUNTO"      => isset($reporte->ARCHIVO_ADJUNTO) ? $reporte->ARCHIVO_ADJUNTO : null,
            "USUARIO_CREACION"     => isset($reporte->USUARIO_CREACION) ? $reporte->USUARIO_CREACION : "sys",
            "USUARIO_ACTUALIZACION"=> isset($reporte->USUARIO_CREACION) ? $reporte->USUARIO_CREACION : "sys",
            "FECHA_CREACION"       => date("Y-m-d H:i:s")
        ];

        $database->insert("TBL_CUSTOM_BLOGUI_SOPORTE", $columns);

        if ($database->error()[1] > 0) {
            $response = [
                "response" => "error",
                "message"  => $database->error()[2]
            ];
            print_r(json_encode($response));
            die();
        }

        $response = [
            "response"    => "success",
            "id_reporte"  => $database->id(),
            "data"        => $columns
        ];
    });

    print_r(json_encode($response));
    die();
}, $entidad . "_crear_reporteSoporte");

// ============== ARCHIVAR REPORTE DE SOPORTE =====================
$router->map('POST', "$entidad/soporte/archivar", function () {
    global $database, $INSTANCIA, $response;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    // Validaciones mínimas
    if (!isset($data->ID) || !isset($data->ID_USUARIO)) {
        $response = ["response" => "error", "message" => "Faltan campos obligatorios (ID, ID_USUARIO)"];
        print_r(json_encode($response));
        die();
    }

    $id_reporte = intval($data->ID);
    $id_usuario = intval($data->ID_USUARIO);

    $database->action(function ($database) use ($id_reporte, $id_usuario) {
        global $response;

        // Verificar que el reporte existe y pertenece al usuario
        $existe = $database->has("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $response = ["response" => "error", "message" => "El reporte no existe, ya está archivado o no pertenece al usuario"];
            print_r(json_encode($response));
            die();
        }

        // Actualizar campo ARCHIVADO
        $actualizado = $database->update("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $id_usuario,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario
            ]
        ]);

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $response = [
            "response" => "success",
            "id_archivado" => $id_reporte,
            "message" => "Reporte archivado correctamente"
        ];
    });

    print_r(json_encode($response));
    die();
}, $entidad . "_archivar_reporteSoporte");

// ============== CONSULTAR REPORTES DE SOPORTE DE UN USUARIO =====================
$router->map('GET', "$entidad/soporte/reportes", function () {
    global $database, $INSTANCIA, $response;

    // Validar que venga el id_usuario
    if (!isset($_REQUEST["id_usuario"])) {
        $response = ["response" => "error", "message" => "Falta el parámetro id_usuario"];
        print_r(json_encode($response));
        die();
    }

    $id_usuario = intval($_REQUEST["id_usuario"]);

    $reportes = $database->select("TBL_CUSTOM_BLOGUI_SOPORTE", [
        "ID",
        "ASUNTO",
        "TIPO",
        "STATUS",
        "DETALLES",
        "ARCHIVO_ADJUNTO",
        "FECHA_CREACION",
        "FECHA_ACTUALIZACION"
    ], [
        "ID_USUARIO" => $id_usuario,
        "ARCHIVADO" => 0, // Solo los no archivados
        "ORDER" => ["FECHA_CREACION" => "DESC"]
    ]);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "total" => count($reportes),
        "reportes" => $reportes
    ];

    print_r(json_encode($response));
    die();
}, $entidad . "_consultar_reportes");

// ================ EMAIL NOTIFICACIÓN SOPORTE =================
$router->map('POST', "$entidad/soporte/notificar_usuario", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $json = file_get_contents("php://input");
    $datos = json_decode($json, true);

    $id_usuario     = $datos['id_usuario'] ?? null;
    $email_directo  = $datos['email'] ?? null;
    $id_reporte     = $datos['id_reporte'] ?? null;
    $mensaje_extra  = $datos['mensaje'] ?? "";
    $imagen_circular = $datos['imagen_circular'] ?? "https://via.placeholder.com/150";
    $link            = $datos['link'] ?? "https://blogui.com/soporte";

    if (!$id_usuario && !$email_directo) {
        print_r(json_encode([
            "response" => "error",
            "message"  => "Se requiere id_usuario o email"
        ]));
        return;
    }

    if (!$id_reporte) {
        print_r(json_encode([
            "response" => "error",
            "message"  => "Falta id_reporte"
        ]));
        return;
    }

    // --- Obtener usuario ---
    $usuario = null;
    if ($id_usuario) {
        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["EMAIL","NOMBRE"], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_usuario
        ]);
    }

    // Si no se encontró por id_usuario o no fue pasado, usar email directo
    $email_receptor = $usuario['EMAIL'] ?? $email_directo;
    $usuario_nombre = $usuario['NOMBRE'] ?? "Usuario";

    if (!$email_receptor) {
        print_r(json_encode([
            "response" => "error",
            "message"  => "No se encontró un email válido para el usuario"
        ]));
        return;
    }

    // --- Obtener reporte ---
    $reporte = $database->get("TBL_CUSTOM_BLOGUI_SOPORTE", ["ASUNTO", "ID", "FECHA_CREACION", "DETALLES"], [
        "ID_USUARIO" => $id_usuario,
        "ID" => $id_reporte
    ]);

    if (!$reporte) {
        print_r(json_encode([
            "response" => "error",
            "message"  => "Reporte no encontrado: $id_reporte"
        ]));
        return;
    }

    $fecha = strtotime($reporte['FECHA_CREACION']);

    $meses = [
        1 => "enero", 2 => "febrero", 3 => "marzo", 4 => "abril",
        5 => "mayo", 6 => "junio", 7 => "julio", 8 => "agosto",
        9 => "septiembre", 10 => "octubre", 11 => "noviembre", 12 => "diciembre"
    ];

    $dia   = date("j", $fecha);   // Día sin ceros
    $mes   = $meses[(int)date("n", $fecha)];
    $anio  = date("Y", $fecha);
    $hora  = date("H:i", $fecha);

    $fecha_formateada = " El $dia de $mes del $anio a las $hora";

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => 'noresponder@blogui.com',
                    'Name'  => "Blogui",
                ],
                'To' => [
                    [
                        'Email' => $email_receptor,
                    ]
                ],
                'TemplateID'       => 7341126,
                'TemplateLanguage' => true,
                'Subject'          => 'Soporte Blogui - Actualización de tu reporte',
                'Variables'        => [
                    'imagen_circular' => $imagen_circular,
                    'usuario_nombre'  => $usuario_nombre,
                    'asunto'          => $reporte['ASUNTO'],
                    'mensaje'         => $reporte['DETALLES'],
                    'ticket_id'       => $reporte['ID'],
                    'fecha'           => $fecha_formateada,
                    'link'            => $link
                ],
            ]
        ]
    ];

    try {
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $envio_response = $email_result->getData()['Messages'][0];

        if ($envio_response['Status'] === 'success') {
            $response = [
                "response" => "success",
                "message"  => "Correo de notificación enviado correctamente",
                "data"     => [
                    "usuario" => $usuario_nombre,
                    "email"   => $email_receptor,
                    "reporte" => $reporte
                ],
                "envio"     => $envio_response
            ];
        } else {
            $response = [
                "response" => "warning",
                "message"  => "El correo no se pudo enviar",
                "data"     => $envio_response
            ];
        }
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message"  => "Excepción al enviar correo: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_email_notificacion_soporte");

$router->map('GET', "public/blogui/obtener_faqs", function () {
    global $database;

    header('Content-Type: application/json; charset=utf-8');

    try {
        $data = $database->query("
            SELECT 
                ID,
                PREGUNTA,
                RESPUESTA,
                LINK_EXTERNO
            FROM 
                TBL_CUSTOM_BLOGUI_FAQ
            WHERE 
                ARCHIVADO = 0
            ORDER BY 
                ORDEN ASC
        ")->fetchAll();

        echo json_encode([
            "response" => "success",
            "data" => $data
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Error al obtener preguntas frecuentes: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}, "obtener_faqs_publico");
//=================Obtener Articulos archivados =1 =================
$router->map('GET', "$entidad/eliminados", function () {
    global $database, $response;
    
    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;
    
    if ($id_usuario <= 0) {
        http_response_code(400);
        print_r(json_encode([
            "response" => "error",
            "message"  => "ID_USUARIO es requerido"
        ]));
        die();
    }
    try {
        $query = "
            SELECT
                a.ID AS id,
                a.TITULO AS titulo,
                c.NOMBRE AS categoria,
                a.VISTAS AS lecturas,
                DATE_FORMAT(a.FECHA_MODIFICACION, '%d/%m/%Y') AS fecha_eliminacion
            FROM TBL_CUSTOM_BLOGUI_ARTICULO a
            INNER JOIN TBL_CUSTOM_BLOGUI_CATEGORIA c ON a.ID_CATEGORIA = c.ID
            WHERE a.ARCHIVADO = 1
              AND a.AUTHOR = :user_id
              AND a.FECHA_MODIFICACION >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ORDER BY a.FECHA_MODIFICACION DESC
        ";
        $stmt = $database->pdo->prepare($query);
        $stmt->bindValue(':user_id', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        $articulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "response" => "success",
            "message"  => "Artículos eliminados del usuario obtenidos correctamente",
            "data"     => $articulos,
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message"  => "Error al obtener artículos eliminados: " . $e->getMessage()
        ];
    }
    print_r(json_encode($response));
    die();
}, $entidad . 'get_eliminados');

//================Restaurar blogui eliminado========================00
$router->map('POST', "$entidad/restaurar_articulo", function () {
    global $database, $response;
    header('Content-Type: application/json; charset=utf-8');
    
    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;
    
    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message"  => "ID_USUARIO es requerido"
        ]);
        die();
    }
    
    $json = file_get_contents("php://input");
    $json = mb_convert_encoding($json, 'UTF-8', 'auto');
    $data = json_decode($json);
    if (!isset($data->id) || empty($data->id)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "ID de artículo no proporcionado"]);
        die();
    }
    $articulo = $database->get(
        'TBL_CUSTOM_BLOGUI_ARTICULO',
        ['FECHA_MODIFICACION', 'AUTHOR'],
        ['ID' => $data->id]
    );
    if (!$articulo) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "Artículo no encontrado"]);
        die();
    }
    
    if ($articulo['AUTHOR'] != $id_usuario) {
        http_response_code(403);
        echo json_encode(["response" => "error", "message" => "No tienes permiso para restaurar este artículo"]);
        die();
    }
    $fecha_modificacion = new DateTime($articulo['FECHA_MODIFICACION']);
    $fecha_actual = new DateTime();
    $interval = $fecha_actual->diff($fecha_modificacion);
    $dias = (int)$interval->format('%a');
    if ($dias > 30) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "No se puede restaurar el artículo. Tiene más de 30 días desde su última modificación."
        ]);
        exit;
    }
    $database->action(function ($database) use ($data, &$response) {
        $updateData = [
            "ARCHIVADO" => 0,
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s")
        ];
        $result = $database->update(
            'TBL_CUSTOM_BLOGUI_ARTICULO',
            $updateData,
            ["ID" => $data->id]
        );
        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = ["response" => "error", "message" => $database->error()[2]];
            return false;
        }
        $response = ["response" => "success", "data" => $result->rowCount()];
        return true;
    });
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad . "_restaurar_articulo");
//====================Eliminar articulo definitivamente (archivado = 2)======================
$router->map('POST', "$entidad/eliminar_articulo", function () {
    global $database, $response;
    header('Content-Type: application/json; charset=utf-8');
    
    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;
    
    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message"  => "ID_USUARIO es requerido"
        ]);
        die();
    }
    
    $json = file_get_contents("php://input");
    $json = mb_convert_encoding($json, 'UTF-8', 'auto');
    $data = json_decode($json);
    if (!isset($data->id) || empty($data->id)) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "ID de artículo no proporcionado"
        ]);
        die();
    }
    $articulo = $database->get(
        'TBL_CUSTOM_BLOGUI_ARTICULO',
        ['FECHA_MODIFICACION', 'AUTHOR'],
        ['ID' => $data->id]
    );
    if (!$articulo) {
        http_response_code(404);
        echo json_encode([
            "response" => "error",
            "message" => "Artículo no encontrado"
        ]);
        die();
    }
    
    if ($articulo['AUTHOR'] != $id_usuario) {
        http_response_code(403);
        echo json_encode(["response" => "error", "message" => "No tienes permiso para eliminar este artículo"]);
        die();
    }
    $fecha_modificacion = new DateTime($articulo['FECHA_MODIFICACION']);
    $fecha_actual = new DateTime();
    $interval = $fecha_actual->diff($fecha_modificacion);
    $dias = (int)$interval->format('%a');
    if ($dias > 30) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "No se puede eliminar el artículo. Tiene más de 30 días desde su última modificación."
        ]);
        exit;
    }
    // Solo si tiene menos de 30 días se hace la eliminación
    $database->action(function ($database) use ($data, &$response) {
        $updateData = [
            "ARCHIVADO" => 2,
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s")
        ];
        $result = $database->update(
            'TBL_CUSTOM_BLOGUI_ARTICULO',
            $updateData,
            ["ID" => $data->id]
        );
        if ($database->error()[1] > 0) {
            http_response_code(500);
            $response = [
                "response" => "error",
                "message" => $database->error()[2]
            ];
            return false;
        }
        $response = [
            "response" => "success",
            "data" => $result->rowCount()
        ];
        return true;
    });
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad . "_eliminar_articulo");
///=========================Mostrar eliminados en pagina de eliminado=================
function fechaEnEspanol($fechaString) {
    if (!$fechaString) return '';
    $timestamp = strtotime($fechaString);
    if (!$timestamp) return '';
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];
    $dia = date('j', $timestamp);
    $mes = $meses[(int)date('n', $timestamp)];
    $anio = date('Y', $timestamp);
    return "$dia de $mes de $anio";
}
$router->map('GET', "$entidad/get_articulo_eliminado", function () {
    global $database, $response;
    header('Content-Type: application/json; charset=utf-8');
    
    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;
    
    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message"  => "ID_USUARIO es requerido"
        ]);
        die();
    }
    $articuloId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$articuloId) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "ID de artículo no proporcionado"]);
        exit;
    }
    $database->action(function ($database) use ($articuloId, $id_usuario, &$response) {
        $articulo = $database->get(
            'TBL_CUSTOM_BLOGUI_ARTICULO',
            '*',
            [
                "ID" => $articuloId,
                "ARCHIVADO" => 1,
                "AUTHOR" => $id_usuario
            ]
        );
        if (!$articulo) {
            http_response_code(403);
            $response = ["response" => "error", "message" => "No tienes permiso para ver este artículo o no existe"];
            return false;
        }
        $articulo['FECHA_PUBLICACION_FORMAT'] = fechaEnEspanol($articulo['FECHA_PUBLICACION']);
        $articulo['FECHA_MODIFICACION_FORMAT'] = fechaEnEspanol($articulo['FECHA_MODIFICACION']);
        $articulo['TIEMPO_LECTURA_FORMAT'] = isset($articulo['TIEMPO_LECTURA'])
            ? round($articulo['TIEMPO_LECTURA']) . ' min de lectura'
            : '';
        $author = $database->get(
            'TBL_CUSTOM_BLOGUI_USUARIOS',
            ['USUARIO', 'FOTO_PERFIL', 'BIOGRAFIA', 'INSIGNIA'],
            ["ID" => $articulo['AUTHOR']]
        );
        if ($author) {
             $author['FOTO_PERFIL'] = !empty($author['FOTO_PERFIL']) ? ltrim($author['FOTO_PERFIL'], '/') : '';
            if (!isset($author['BIOGRAFIA'])) $author['BIOGRAFIA'] = '';
            if (!isset($author['INSIGNIA'])) $author['INSIGNIA'] = 0;
            if (!isset($author['USUARIO'])) $author['USUARIO'] = '';
        } else {
            $author = [
                "USUARIO" => "Usuario desconocido",
                "FOTO_PERFIL" => "",
                "BIOGRAFIA" => "",
                "INSIGNIA" => 0
            ];
        }
        $response = [
            "response" => "success",
            "data" => [
                "articulo" => $articulo,
                "author" => $author
            ]
        ];
        return true;
    });
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad . "_get_articulo_eliminado");

//==================Vaciar todos los eliminados recientes===============
$router->map('POST', "$entidad/vaciar_papelera", function () {
    global $database, $response;
    header('Content-Type: application/json; charset=utf-8');
    date_default_timezone_set('America/Mexico_City');
    
    $id_usuario = isset($_REQUEST["ID_USUARIO"]) ? intval($_REQUEST["ID_USUARIO"]) : 0;
    
    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message"  => "ID_USUARIO es requerido"
        ]);
        die();
    }
    try {
        $updateData = [
            "ARCHIVADO" => 2,
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s")
        ];
        $pdo = $database->pdo;
        $stmt = $pdo->prepare("
            UPDATE TBL_CUSTOM_BLOGUI_ARTICULO
            SET ARCHIVADO = :archivado, FECHA_MODIFICACION = :fecha
            WHERE ARCHIVADO = 1
              AND FECHA_MODIFICACION >= DATE_SUB(NOW(), INTERVAL 30 DAY)
              AND AUTHOR = :user_id
        ");
        $stmt->execute([
            ":archivado" => $updateData["ARCHIVADO"],
            ":fecha"     => $updateData["FECHA_MODIFICACION"],
            ":user_id"   => $id_usuario
        ]);
        $filas = $stmt->rowCount();
        $response = [
            "response" => "success",
            "message"  => "Papelera vaciada correctamente",
            "data"     => $filas
        ];
    } catch (Exception $e) {
        http_response_code(500);
        $response = [
            "response" => "error",
            "message"  => "Error al vaciar papelera: " . $e->getMessage()
        ];
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}, $entidad . "_vaciar_papelera");

// ================== ENDPOINT PARA OBTENER INFORMACIÓN DEL REPORTE ===========================
$router->map('GET', "$entidad/reporte-info/", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $idReporte = isset($_GET['id_reporte']) ? (int)$_GET['id_reporte'] : 0;

    if ($idReporte <= 0) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: id_reporte debe ser un entero > 0"]);
        return;
    }

    try {
        // Obtener información básica del reporte
        $reporte = $database->get('TBL_CUSTOM_BLOGUI_REPORTES', [
            'ID', 'TIPO_REPORTE', 'ID_COMENTARIO', 'ID_ARTICULO', 'ID_USUARIO_REPORTADO', 'ID_INSTANCIA', 'FECHA_ACTUALIZACION'
        ], [
            'ID' => $idReporte
        ]);

        if (!$reporte) {
            echo json_encode(["response"=>"error","message"=>"Reporte no encontrado"]);
            return;
        }

        $data = [
            'id_reporte' => (int)$reporte['ID'],
            'tipo_reporte' => $reporte['TIPO_REPORTE'],
            'id_comentario' => (int)($reporte['ID_COMENTARIO'] ?? 0),
            'id_articulo' => (int)($reporte['ID_ARTICULO'] ?? 0),
            'id_usuario_reportado' => (int)($reporte['ID_USUARIO_REPORTADO'] ?? 0),
            'FECHA_ACTUALIZACION' => $reporte['FECHA_ACTUALIZACION'] ?? null,
            'id_autor_comentario' => 0,
            'id_autor_articulo' => 0
        ];

        // Obtener ID del autor según el tipo de reporte
        if ($reporte['TIPO_REPORTE'] === 'comentario' && $reporte['ID_COMENTARIO']) {
            $comentario = $database->get('TBL_CUSTOM_BLOGUI_COMENTARIO', [
                'AUTHOR'
            ], [
                'ID' => $reporte['ID_COMENTARIO']
            ]);
            if ($comentario) {
                $data['id_autor_comentario'] = (int)$comentario['AUTHOR'];
            }
        } elseif ($reporte['TIPO_REPORTE'] === 'articulo' && $reporte['ID_ARTICULO']) {
            $articulo = $database->get('TBL_CUSTOM_BLOGUI_ARTICULO', [
                'AUTHOR'
            ], [
                'ID' => $reporte['ID_ARTICULO']
            ]);
            if ($articulo) {
                $data['id_autor_articulo'] = (int)$articulo['AUTHOR'];
            }
        }

        echo json_encode([
            "response" => "success",
            "data" => $data
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode([
            "response" => "error",
            "message" => "Error al obtener información del reporte: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_reporte_info");

// ================== ENDPOINT PARA OBTENER BLOGUI CHALLENGES ===========================
/*
 * endpoint: GET /public/blogui/challenges/
 * output: objeto JSON con todos los challenges activos y no archivados
*/

$router->map('GET', "$entidad/challenges/", function () {
    global $database, $INSTANCIA;

    // --- Determinar repo según entorno ---
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, 'dev') !== false) {
        $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
    } elseif (strpos($host, 'testing') !== false) {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    } else {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    }

    try {

        @date_default_timezone_set('America/Mexico_City');

        /* =========================
         * PARAMETROS
         * ========================= */
        $categoria_filtro = $_GET['categoria'] ?? null;
        $is_landing = isset($_REQUEST['landing']) && $_REQUEST['landing'] === 'true';

        /* =========================
         * ACTUALIZAR CHALLENGES VENCIDOS
         * ========================= */
        $fecha_hoy = date('Y-m-d');

        $challenges_vencidos = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            ["ID", "FECHA_FIN"],
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ESTADO" => "activo",
                    "FECHA_FIN[<]" => $fecha_hoy
                ]
            ]
        );

        if ($challenges_vencidos) {
            $ids = array_column($challenges_vencidos, 'ID');
            if ($ids) {
                $database->update(
                    "TBL_CUSTOM_BLOGUI_CHALLENGES",
                    ["ESTADO" => "finalizado"],
                    ["ID" => $ids]
                );
            }
        }

        /* =========================
         * CONDICION BASE
         * ========================= */
        $base_where = [
            "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0
        ];

        if ($categoria_filtro) {
            $base_where["TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE"] = $categoria_filtro;
        }

        /* =========================
         * CHALLENGES ACTIVOS
         * ========================= */
        $challenges_activos = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ORGANIZADOR",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.IMAGEN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TIPO",
                "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)"
            ],
            [
                "AND" => array_merge($base_where, [
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO" => "activo",
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN[>=]" => $fecha_hoy
                ]),
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN" => "ASC"]
            ]
        );

        /* =========================
         * CHALLENGES FINALIZADOS
         * ========================= */
        $challenges_finalizados = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ORGANIZADOR",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.IMAGEN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TIPO",
                "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)"
            ],
            [
                "AND" => array_merge($base_where, [
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO" => "finalizado"
                ]),
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN" => "DESC"]
            ]
        );

        if ($challenges_activos === false || $challenges_finalizados === false) {
            throw new Exception($database->error()[2] ?? 'Error DB');
        }

        /* =========================
         * COMBINAR
         * ========================= */
        $challenges = array_merge($challenges_activos ?: [], $challenges_finalizados ?: []);

        /* =========================
         * LANDING
         * ========================= */
        if ($is_landing) {
            $challenges = array_slice($challenges, 0, 3);
        }

        /* =========================
         * CONTADORES
         * ========================= */
        foreach ($challenges as &$c) {

            $c['IMAGEN'] = $c['IMAGEN']
                ? $reposerver . '/public/' . $c['IMAGEN']
                : null;

            $c['PARTICIPANTES'] = (int)$database->count(
                "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
                [
                    "ID_CHALLENGE" => $c['ID'],
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            );

            $publicaciones = $database->select(
                "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                [
                    "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                        "ID_BLOGUI" => "ID"
                    ],
                    "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => [
                        "ID_CHALLENGE" => "ID"
                    ]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_BLOGUI"
                ],
                [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $c['ID'],
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                ]
            );

            if (!$publicaciones) {
                $c['PUBLICACIONES'] = 0;
                $c['LIKES_TOTALES'] = 0;
                $c['VISUALIZACIONES'] = 0;
                continue;
            }

            $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');
            $tag_challenge = strtolower(ltrim($c['TAG'], '#'));

            $articulos = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                ["LIKES", "VISTAS", "ETIQUETAS"],
                [
                    "AND" => [
                        "ID" => $ids_blogui,
                        "ARCHIVADO" => 0,
                        "STATUS" => 1
                    ]
                ]
            );

            $c['PUBLICACIONES'] = 0;
            $c['LIKES_TOTALES'] = 0;
            $c['VISUALIZACIONES'] = 0;

            foreach ($articulos as $a) {
                $tags = array_map(
                    'trim',
                    explode(',', strtolower($a['ETIQUETAS']))
                );

                if (!in_array($tag_challenge, $tags, true)) {
                    continue;
                }

                $c['PUBLICACIONES']++;
                $c['LIKES_TOTALES'] += (int)$a['LIKES'];
                $c['VISUALIZACIONES'] += (int)$a['VISTAS'];
            }
        }
        unset($c);

        /* =========================
         * CATEGORIAS UNICAS
         * ========================= */
        $categorias = [];
        foreach ($challenges as $c) {
            if ($c['CATEGORIA_NOMBRE'] && !in_array($c['CATEGORIA_NOMBRE'], $categorias)) {
                $categorias[] = $c['CATEGORIA_NOMBRE'];
            }
        }
        /* =========================
        * STATS
        * ========================= */
        $stats = [
            "activos" => count($challenges_activos ?: []),
            "finalizados" => count($challenges_finalizados ?: []),
            "total" => count($challenges ?: [])
        ];

        echo json_encode([
            "response" => "success",
            "data" => $challenges,
            "categorias" => $categorias,
            "stats" => $stats
        ]);

    } catch (Exception $e) {

        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }

}, $entidad . "_challenges");

/*
 * endpoint: POST /public/blogui/crear_challenge/
 * output: JSON con resultado de creación
*/
$router->map('POST', "$entidad/crear_challenge/", function() {
    global $database, $INSTANCIA;

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode([
            "response" => "error",
            "title" => "Datos inválidos",
            "message" => "No se recibieron datos válidos para crear el challenge"
        ]);
        return;
    }

    try {
        $titulo = trim($data['TITULO'] ?? '');
        $descripcion_challenge = trim($data['DESCRIPCION'] ?? '');
        $imagen = trim($data['IMAGEN'] ?? '');
        $id_categoria = trim($data['ID_CATEGORIA'] ?? '');
        $organizador = trim($data['ORGANIZADOR'] ?? '');
        $tag = trim($data['TAG'] ?? '');
        $fecha_inicio = $data['FECHA_INICIO'] ?? null;
        $fecha_fin = $data['FECHA_FIN'] ?? null;
        $usuario_creacion = (int)($data['USUARIO_CREACION'] ?? 0);
        $reglas_text = trim($data['REGLAS'] ?? '');
        $criterios_text = trim($data['CRITERIOS_EVALUACION'] ?? '');
        $premios_text = trim($data['PREMIOS'] ?? '');

        if (!$titulo || !$descripcion_challenge || !$organizador || !$tag || !$fecha_inicio || 
        !$fecha_fin || !$usuario_creacion || !$imagen || !$id_categoria) {
            echo json_encode([
                "response" => "error",
                "title" => "Campos incompletos",
                "message" => "Todos los campos son obligatorios"
            ]);
            return;
        }

        // ---- FORMATEO A HTML ----
        // Reglas -> lista <ul><li>
        $reglas = '';
        if (!empty($data['REGLAS']) && is_array($data['REGLAS'])) {
            $items = '';
            foreach ($data['REGLAS'] as $linea) {
                $items .= "<li>" . htmlspecialchars($linea, ENT_QUOTES, 'UTF-8') . "</li>";
            }
            $reglas = "<ul>{$items}</ul>";
        }

        // Criterios -> lista con porcentaje <ul><li>
        $criterios = '';
        if (!empty($data['CRITERIOS_EVALUACION']) && is_array($data['CRITERIOS_EVALUACION'])) {
            $items = '';
            foreach ($data['CRITERIOS_EVALUACION'] as $criterio) {
                $texto = htmlspecialchars($criterio['texto'], ENT_QUOTES, 'UTF-8');
                $porcentaje = (int)$criterio['porcentaje'];
                $items .= "<li><strong>{$texto}</strong> ({$porcentaje}%)</li>";
            }
            $criterios = "<ul>{$items}</ul>";
        }

        // Premios -> lista <ul><li> con data-lugar
        $premios = '';
        if (!empty($data['PREMIOS']) && is_array($data['PREMIOS'])) {
            $items = '';
            foreach ($data['PREMIOS'] as $premio_item) {
                $nombre = htmlspecialchars($premio_item['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
                $descripcion = htmlspecialchars($premio_item['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
                $badge = htmlspecialchars($premio_item['badge'] ?? '', ENT_QUOTES, 'UTF-8');

                $lugar_attr = '';
                if($nombre === 'Primer Lugar')      $lugar_attr = ' data-lugar="1"';
                elseif($nombre === 'Segundo Lugar') $lugar_attr = ' data-lugar="2"';
                elseif($nombre === 'Tercer Lugar')  $lugar_attr = ' data-lugar="3"';
                else                                 $lugar_attr = ' data-lugar="custom" data-nombre-custom="' . $nombre . '"';

                $contenido = $badge
                    ? "<strong>{$descripcion}</strong> + Badge <span class=\"badge\">{$badge}</span>"
                    : "<strong>{$descripcion}</strong>";

                $items .= "<li{$lugar_attr}><span class=\"premio-lugar\"><strong>{$nombre}</strong></span>: <span class=\"premio-texto\">{$contenido}</span></li>";
            }

            $premios = "<ul class=\"premios-container\">{$items}</ul>";
        }

        $insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TITULO" => $titulo,
            "DESCRIPCION" => $descripcion_challenge,
            "IMAGEN" => $imagen,
            "ID_CATEGORIA" => $id_categoria,
            "TAG" => $tag,
            "ESTADO" => "pendiente_aprobacion",
            "FECHA_INICIO" => $fecha_inicio,
            "FECHA_FIN" => $fecha_fin,
            "ORGANIZADOR" => $organizador,
            "REGLAS" => $reglas,
            "CRITERIOS_EVALUACION" => $criterios,
            "PREMIOS" => $premios,
            "USUARIO_CREACION" => $usuario_creacion
        ]);

        if ($insert) {
            echo json_encode([
                "response" => "success",
                "title" => "Challenge creado correctamente",
                "message" => "Tu challenge fue creado y está pendiente de aprobación."
            ]);
        } else {
            echo json_encode([
                "response" => "error",
                "title" => "Error al guardar",
                "message" => "No se pudo crear el challenge. Verifica los datos."
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "title" => "Error interno",
            "message" => "Error al crear challenge: " . $e->getMessage()
        ]);
    }
}, $entidad."_crear_challenge");

/*
 * endpoint: GET /public/blogui/challenge_detalle/
 * params: id (ID del challenge)
 * output: objeto JSON con todos los detalles del challenge
*/

$router->map('GET', "$entidad/challenge_detalle/", function(){
    global $database, $INSTANCIA;

    $id = $_REQUEST["id"]; // @param

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id, &$challenge)
    {
        if(!isset($id) || empty($id))
        {
            $codigo_error = "ERR-000000001 | Falta parámetro ID";
            $mensaje_error = "El endpoint requiere el parámetro ID para obtener el challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Debug info
        error_log("DEBUG CHALLENGE DETAIL - ID solicitado: " . $id);
        error_log("DEBUG CHALLENGE DETAIL - ID_INSTANCIA: " . $INSTANCIA);

        $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "ID",
                "TITULO",
                "DESCRIPCION",
                "TAG",
                "ESTADO",
                "FECHA_INICIO",
                "FECHA_FIN",
                "ORGANIZADOR",
                "REGLAS",
                "CRITERIOS_EVALUACION",
                "PREMIOS",
                "IMAGEN",
                "TIPO"
            ],
            [
                "AND" => [
                    "ID" => $id,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if(!$challenge)
        {
            $codigo_error = "ERR-000000002 | Challenge no encontrado";
            $mensaje_error = "No existe un challenge con este ID o no está disponible";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $num_participantes = $database->count("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            [
                "ID_CHALLENGE" => $id,
                "ARCHIVADO" => 0,
                "ESTADO_INSCRIPCION" => "activa"
            ]
        );
        
        $publicaciones = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                    "ID_BLOGUI" => "ID"
                ],
                "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => [
                    "ID_CHALLENGE" => "ID"
                ]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_BLOGUI"
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $id,
                "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
            ]
        );
        
        $num_publicaciones = 0;
        $likes_totales = 0;
        $comentarios_totales = 0;
        $vistas_totales = 0;

        $tag_challenge = $database->get(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            "TAG",
            ["ID" => $id]
        );

        $tag_challenge = strtolower(ltrim($tag_challenge, '#'));
        
        if ($publicaciones && count($publicaciones) > 0) {
            $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');

            $articulos = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                ["ID", "LIKES", "VISTAS", "COMENTARIOS", "ETIQUETAS"],
                [
                    "AND" => [
                        "ID" => $ids_blogui,
                        "ARCHIVADO" => 0,
                        "STATUS" => 1
                    ]
                ]
            );

            if ($articulos) {
                foreach ($articulos as $articulo) {

                    $tags = array_map(
                        'trim',
                        explode(',', strtolower($articulo['ETIQUETAS']))
                    );

                    if (!in_array($tag_challenge, $tags, true)) {
                        continue;
                    }

                    $num_publicaciones++;
                    $likes_totales += (int)$articulo['LIKES'];
                    $vistas_totales += (int)$articulo['VISTAS'];
                    $comentarios_totales += (int)$articulo['COMENTARIOS'];
                }
            }
        }
        
        $challenge['PARTICIPANTES'] = (int)$num_participantes;
        $challenge['PUBLICACIONES'] = (int)$num_publicaciones;
        $challenge['LIKES_TOTALES'] = $likes_totales;
        $challenge['COMENTARIOS_TOTALES'] = $comentarios_totales;
        $challenge['VISUALIZACIONES'] = $vistas_totales;

        $response = [
            "response" => "success",
            "title" => "Challenge obtenido correctamente",
            "message" => "Se ha obtenido el challenge: " . $challenge['TITULO'],
            "data" => $challenge,
            "debug" => [
                "id_solicitado" => $id,
                "id_instancia" => $INSTANCIA,
                "challenge_encontrado" => $challenge ? "si" : "no"
            ]
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/public/blogui/challenge_detalle/",
                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                    "USUARIO_INCIDENCIA" => 0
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
                "title" =>  "No se pudo obtener la información",
                "message" => "No se pudo obtener la información del challenge <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información del challenge. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_challenge_detalle");

$router->map('GET', "$entidad/challenges_participantes/", function() {
    global $database, $INSTANCIA;

    $challenge_id = $_REQUEST["challenge_id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $participantes = [];

    $respuesta = $database->action(function($database) use (
        &$codigo_error,
        &$mensaje_error,
        &$tipo_error,
        $INSTANCIA,
        $challenge_id,
        &$participantes
    ) {

        if (empty($challenge_id)) {
            $codigo_error = "ERR-000000101 | Falta challenge_id";
            $mensaje_error = "El endpoint requiere el parámetro challenge_id";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $inscripciones = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES (I)",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS (U)" => ["I.ID_USUARIO" => "ID"]
            ],
            [
                "I.ID_USUARIO",
                "U.NOMBRE",
                "U.USUARIO",
                "U.FOTO_PERFIL"
            ],
            [
                "AND" => [
                    "I.ID_CHALLENGE" => $challenge_id,
                    "I.ARCHIVADO" => 0,
                    "I.ESTADO_INSCRIPCION" => "activa",
                    "U.ARCHIVADO" => 0,
                    "U.ACTIVO" => 1
                ]
            ]
        );

        if (!$inscripciones) {
            return true;
        }

        $publicaciones = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES (CP)",
            [
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO (A)" => ["CP.ID_BLOGUI" => "ID"]
            ],
            [
                "CP.ID_USUARIO",
                "CP.ID_BLOGUI",
                "A.TITULO"
            ],
            [
                "AND" => [
                    "CP.ID_CHALLENGE" => $challenge_id,
                    "CP.ARCHIVADO" => 0,
                    "A.ARCHIVADO" => 0,
                    "A.STATUS" => 1
                ]
            ]
        );

        // --- Determinar repo según entorno ---
        $host = $_SERVER['HTTP_HOST'];
        if (strpos($host, 'dev') !== false) {
            $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
        } elseif (strpos($host, 'testing') !== false) {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        } else {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        }

        foreach ($inscripciones as $inscrito) {
            $participantes[$inscrito["ID_USUARIO"]] = [
                "ID_USUARIO" => $inscrito["ID_USUARIO"],
                "NOMBRE" => $inscrito["NOMBRE"],
                "USERNAME" => $inscrito["USUARIO"],
                "FOTO_PERFIL" => $reposerver . '/public/' . $inscrito["FOTO_PERFIL"],
                "PUBLICACIONES" => []
            ];
        }

        if ($publicaciones) {
            foreach ($publicaciones as $pub) {
                if (isset($participantes[$pub["ID_USUARIO"]])) {
                    $participantes[$pub["ID_USUARIO"]]["PUBLICACIONES"][] = [
                        "ID_BLOGUI" => $pub["ID_BLOGUI"],
                        "TITULO" => $pub["TITULO"]
                    ];
                }
            }
        }

        $participantes = array_values($participantes);

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Participantes obtenidos",
            "message" => "Listado de participantes y publicaciones",
            "data" => $participantes
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener participantes",
            "message" => $mensaje_error
        ];
    }

    echo json_encode($response);
}, $entidad."_challenges_participantes");

/*
 * endpoint: POST /public/blogui/challenge_inscripcion/
 * input: objeto JSON con ID_CHALLENGE
 * output: objeto JSON con el resultado de la inscripción
*/

$router->map('POST', "$entidad/challenge_inscripcion/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_inscripcion = file_get_contents("php://input");
    $inscripcion_data = json_decode($json_inscripcion, true);


    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$inscripcion_data, &$other_returns)
    {
        if(!isset($inscripcion_data["ID_CHALLENGE"]) || empty($inscripcion_data["ID_CHALLENGE"]))
        {
            $codigo_error = "ERR-000000003 | Falta campo ID_CHALLENGE";
            $mensaje_error = "El endpoint requiere el campo ID_CHALLENGE para la inscripción";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($inscripcion_data["ID_USUARIO"]) || empty($inscripcion_data["ID_USUARIO"]))
        {
            $codigo_error = "ERR-000000004 | Falta campo ID_USUARIO";
            $mensaje_error = "El endpoint requiere el campo ID_USUARIO para la inscripción";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_challenge = $inscripcion_data["ID_CHALLENGE"];
        $id_usuario = $inscripcion_data["ID_USUARIO"];


        // Verificar que el challenge existe y está activo
        $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES",
            ["ID", "TITULO", "ESTADO", "FECHA_FIN"],
            [
                "AND" => [
                    "ID" => $id_challenge,
                    "ARCHIVADO" => 0,
                    "ESTADO" => "activo",
                    "FECHA_FIN[>=]" => date('Y-m-d')
                ]
            ]
        );

        if(!$challenge)
        {
            $codigo_error = "ERR-000000004 | Challenge no disponible";
            $mensaje_error = "El challenge no existe, no está activo o ya expiró";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si el usuario ya está inscrito activamente
        $inscripcion_activa = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            ["ID"],
            [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]
        );

        if($inscripcion_activa)
        {
            $codigo_error = "ERR-000000005 | Ya inscrito";
            $mensaje_error = "Ya estás inscrito en este challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si existe una inscripción archivada para reactivarla
        $inscripcion_archivada = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            ["ID"],
            [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 1
                ]
            ]
        );

        if($inscripcion_archivada)
        {
            // Reactivar la inscripción existente
            $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
                [
                    "ESTADO_INSCRIPCION" => "activa",
                    "ARCHIVADO" => 0,
                    "FECHA_INSCRIPCION" => date('Y-m-d H:i:s'),
                    "USUARIO_ACTUALIZACION" => $id_usuario,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID" => $inscripcion_archivada["ID"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $other_returns["inscripcion_id"] = $inscripcion_archivada["ID"];
            $other_returns["reactivado"] = true;
        }
        else
        {
            // Insertar nueva inscripción
            $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "FECHA_INSCRIPCION" => date('Y-m-d H:i:s'),
                    "ESTADO_INSCRIPCION" => "activa",
                    "USUARIO_CREACION" => $id_usuario,
                    "USUARIO_ACTUALIZACION" => $id_usuario
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["inscripcion_id"] = $database->id();
            $other_returns["reactivado"] = false;
        }

        // ==============================
        //   CREAR NOTIFICACIONES DIRECTAS
        // ==============================
        $tipos_notificaciones = ['challenge-inscription', 'challenge-first-reminder'];
        $authorId = null;
        $toUserId = $id_usuario;

        $notif_result = [];

        foreach ($tipos_notificaciones as $tipo) {
            $notif_result[$tipo] = [
                'created'=>[], 'reactivated'=>[], 'existing'=>[], 'skipped'=>[], 'archived'=>[], 'debug'=>[]
            ];

            // Evitar auto-notificación
            if($authorId === $toUserId) {
                $notif_result[$tipo]['skipped'][] = ['reason'=>'self_inscription'];
                continue;
            }

            $row = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ["ID", "ARCHIVADO"], [
                "TIPO" => $tipo,
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $toUserId,
                "FROM_USER" => $authorId,
                "ID_CHALLENGE" => $id_challenge
            ]);

            if($row) {
                if((int)$row['ARCHIVADO'] === 1) {
                    $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                        "ARCHIVADO" => 0,
                        "NUEVA" => 1,
                        "VISTO" => 0,
                        "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    ], ["ID" => (int)$row['ID']]);
                    $notif_result[$tipo]['reactivated'][] = (int)$row['ID'];
                } else {
                    $notif_result[$tipo]['existing'][] = (int)$row['ID'];
                }
            } else {
                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "TIPO" => $tipo,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $toUserId,
                    "FROM_USER" => $authorId,
                    "NUEVA" => 1,
                    "VISTO" => 0,
                    "ID_CHALLENGE" => $id_challenge,
                    "ARCHIVADO" => 0
                ]);
                $notificationId = (int)$database->id();
                if($notificationId) $notif_result[$tipo]['created'][] = $notificationId;
                else $notif_result[$tipo]['skipped'][] = ['reason'=>'failed '.$toUserId. ' '.$authorId];
            }

            $notif_result[$tipo]['debug']['error'] = $database->error();
        }

        $other_returns["notification"] = $notif_result;
        $other_returns["challenge_titulo"] = $challenge["TITULO"];
        $other_returns["fecha_inscripcion"] = date('Y-m-d H:i:s');

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Inscripción exitosa!",
            "message" => "Te has inscrito correctamente al challenge: " . $other_returns["challenge_titulo"],
            "data" => $other_returns
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo completar la inscripción",
            "message" => "No se pudo completar la inscripción. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_challenge_inscripcion");

/*
 * endpoint: GET /public/blogui/challenge_email/
 * output: objeto JSON con el resultado del envío de recordatorios
*/
$router->map('GET', "$entidad/challenge_email/", function(){
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    @date_default_timezone_set('America/Mexico_City');
    $ahora = date('Y-m-d H:i:s');

    // Buscar inscripciones que ya deberían recibir recordatorio
    $inscripciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", [
        "ID_CHALLENGE",
        "ID_USUARIO"
    ], [
        "AND" => [
            "FECHA_RECORDATORIO[<=]" => $ahora,
            "ESTADO_INSCRIPCION" => "activa",
            "ARCHIVADO" => 0
        ]
    ]);

    $enviados = 0;
    $omitidos = 0;
    $errores  = [];

    foreach ($inscripciones as $i) {
        $id_usuario   = $i["ID_USUARIO"];
        $id_challenge = $i["ID_CHALLENGE"];

        // --- Verificar si el usuario ya publicó ---
        $ya_publico = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", [
            "AND" => [
                "ID_USUARIO"   => $id_usuario,
                "ID_CHALLENGE" => $id_challenge,
                "ESTADO"       => "publicado",
                "ARCHIVADO"    => 0
            ]
        ]);

        if ($ya_publico) {
            $omitidos++;
            continue;
        }

        // --- Obtener info del usuario ---
        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["EMAIL", "NOMBRE"], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_usuario,
            "NOTIFICACIONES_EMAIL" => 1
        ]);

        if (!$usuario || empty($usuario['EMAIL'])) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "sin email válido o notificaciones desactivadas"
            ];
            continue;
        }

        // --- Obtener info del challenge ---
        $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", [
            "TITULO", "FECHA_FIN", "TAG", "IMAGEN"
        ], [
            "ID" => $id_challenge,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$challenge) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "challenge no encontrado"
            ];
            continue;
        }

        // --- Determinar repo según entorno ---
        $host = $_SERVER['HTTP_HOST'];
        if (strpos($host, 'dev') !== false) {
            $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
        } elseif (strpos($host, 'testing') !== false) {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        } else {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        }

        // --- Preparar datos del correo ---
        $email_receptor = $usuario["EMAIL"];
        $usuario_nombre = $usuario["NOMBRE"];
        $imagen_challenge = $reposerver . "/public/" . $challenge["IMAGEN"];
        $titulo_challenge = $challenge["TITULO"];
        $hashtag = $challenge["TAG"];
        $fecha_fin = date("d/m/Y", strtotime($challenge["FECHA_FIN"]));

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noresponder@blogui.com',
                        'Name'  => "Blogui",
                    ],
                    'To' => [
                        [ 'Email' => $email_receptor ]
                    ],
                    'TemplateID'       => 7468167, 
                    'TemplateLanguage' => true,
                    'Subject'          => "¡Aun no has participado! - ".$titulo_challenge,
                    'Variables'        => [
                        'encabezado'        => "¡Recuerda participar!",
                        'imagen_challenge'  => $imagen_challenge,
                        'nombre_challenge'  => $titulo_challenge,
                        'hashtag'           => $hashtag,
                        'descripcion'       => "Han pasado 3 días desde que te inscribiste, ¡Aún puedes publicar tu Blogui sobre este tema!",
                        'link_challenge'    => "https://blogui.com/crear-articulo",
                        'boton_texto'       => "Escribir mi Blogui",
                        'mensaje_footer'    => "Tu voz cuenta, ¡No dejes pasar la oportunidad!"
                    ],
                ]
            ]
        ];

        // --- Envío del correo ---
        try {
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if ($envio_response['Status'] === 'success') {
                $enviados++;
                // Desactivar FECHA_RECORDATORIO para no reenviar
                $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", [
                "FECHA_RECORDATORIO" => null
                ], ["ID_USUARIO" => $id_usuario, "ID_CHALLENGE" => $id_challenge]);
            } else {
                $errores[] = [
                    "usuario" => $id_usuario,
                    "motivo"  => "fallo envío",
                    "detalle" => $envio_response
                ];
            }
        } catch (Exception $e) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "excepción",
                "detalle" => $e->getMessage()
            ];
        }
    }

    // ACTUALIZAR CHALLENGES VENCIDOS
    // Un challenge vence al día siguiente de su FECHA_FIN
    $fecha_hoy = date('Y-m-d');
    
    $challenges_vencidos = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES", ["ID", 
        "TITULO", 
        "FECHA_FIN", 
        "USUARIO_CREACION"], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ESTADO" => "activo",
            "FECHA_FIN[<]" => $fecha_hoy
        ]
    ]);

    if ($challenges_vencidos && count($challenges_vencidos) > 0) {
        $ids_vencidos = array_column($challenges_vencidos, 'ID');

        // Actualizar estado a "finalizado"
        $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES", [
            "ESTADO" => "finalizado",
            "ARCHIVADO" => 0
        ], [
            "ID" => $ids_vencidos
        ]);
        // === ENVIAR NOTIFICACIONES POR CHALLENGE FINALIZADO ===
        foreach ($challenges_vencidos as $challenge) {
            $id_challenge = $challenge['ID'];
            $from_user = $challenge['USUARIO_CREACION'];

            // Obtener participantes activos
            $participantes = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", ["ID_USUARIO"], [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]);

            if ($participantes && count($participantes) > 0) {
                foreach ($participantes as $p) {
                    $id_usuario = $p['ID_USUARIO'];
                    $fecha_fin = $challenge['FECHA_FIN'];
                    $hoy = date('Y-m-d H:i:s');

                    // Si la fecha_fin es mayor que hoy, usamos la fecha actual
                    $fecha_creacion = ($fecha_fin > $hoy) ? $hoy : $fecha_fin;

                    $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                        "ID_USUARIO" => $id_usuario,
                        "FROM_USER" => null,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => "challenge-ended",
                        "ID_CHALLENGE" => $id_challenge,
                        "VISTO" => 0,
                        "NUEVA" => 1,
                        "FECHA_CREACION" => $fecha_creacion
                    ]);
                }
            }
        }
    }

    $challenges_finalizados_sin_notif = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES", [
        "ID",
        "TITULO",
        "FECHA_FIN",
        "USUARIO_CREACION"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ESTADO" => "finalizado",
        ]
    ]);

    if ($challenges_finalizados_sin_notif && count($challenges_finalizados_sin_notif) > 0) {
        foreach ($challenges_finalizados_sin_notif as $challenge) {
            $id_challenge = $challenge["ID"];

            // Verificar si YA existe una notificación para este challenge
            $existe_notif = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "AND" => [
                    "TIPO" => "challenge-ended",
                    "ID_CHALLENGE" => $id_challenge
                ]
            ]);

            if ($existe_notif) continue; // ya tiene notificación, saltar

            // Obtener participantes activos
            $participantes = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", ["ID_USUARIO"], [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]);

            if ($participantes && count($participantes) > 0) {
                foreach ($participantes as $p) {
                    $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                        "ID_USUARIO" => $p["ID_USUARIO"],
                        "FROM_USER" => null,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => "challenge-ended",
                        "ID_CHALLENGE" => $id_challenge,
                        "VISTO" => 0,
                        "NUEVA" => 1,
                        "FECHA_CREACION" => $challenge["FECHA_FIN"]
                    ]);
                }
            }
        }
    }

    echo json_encode([
        "status"    => "ok",
        "total"     => count($inscripciones),
        "enviados"  => $enviados,
        "omitidos"  => $omitidos,
        "errores"   => $errores
    ]);
});


/*
 * endpoint: PUT /public/blogui/challenge_desinscripcion/
 * input: objeto JSON con ID_CHALLENGE y ID_USUARIO
 * output: objeto JSON con el resultado de la desinscripción
*/

$router->map('PUT', "$entidad/challenge_desinscripcion/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_desinscripcion = file_get_contents("php://input");
    $desinscripcion_data = json_decode($json_desinscripcion, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$desinscripcion_data, &$other_returns)
    {
        if(!isset($desinscripcion_data["ID_CHALLENGE"]) || empty($desinscripcion_data["ID_CHALLENGE"]))
        {
            $codigo_error = "ERR-000000005 | Falta campo ID_CHALLENGE";
            $mensaje_error = "El endpoint requiere el campo ID_CHALLENGE para la desinscripción";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($desinscripcion_data["ID_USUARIO"]) || empty($desinscripcion_data["ID_USUARIO"]))
        {
            $codigo_error = "ERR-000000006 | Falta campo ID_USUARIO";
            $mensaje_error = "El endpoint requiere el campo ID_USUARIO para la desinscripción";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_challenge = $desinscripcion_data["ID_CHALLENGE"];
        $id_usuario = $desinscripcion_data["ID_USUARIO"];

        $inscripcion_existente = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            ["ID"],
            [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]
        );

        if(!$inscripcion_existente)
        {
            $codigo_error = "ERR-000000007 | Inscripción no encontrada";
            $mensaje_error = "No existe una inscripción activa para este challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // ===============================
        // DESINSCRIPCIÓN (ARCHIVAR)
        // ===============================
        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            [
                "ESTADO_INSCRIPCION" => "inactiva",
                "ARCHIVADO" => 1,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000002 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();

        // ========================================
        // ARCHIVAR PUBLICACIONES DEL USUARIO EN ESTE CHALLENGE
        // ========================================
        $publicaciones_usuario = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            ["ID"],
            [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000003 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $publicaciones_archivadas = 0;
        if($publicaciones_usuario && count($publicaciones_usuario) > 0)
        {
            $ids_publicaciones = array_column($publicaciones_usuario, 'ID');
            
            $data_update_publicaciones = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                [
                    "ARCHIVADO" => 1
                ],
                [
                    "ID" => $ids_publicaciones
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000004 | ". $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $publicaciones_archivadas = $data_update_publicaciones->rowCount();
        }

        $other_returns["publicaciones_archivadas"] = $publicaciones_archivadas;

        // ========================================
        // ARCHIVAR NOTIFICACIONES RELACIONADAS
        // ========================================
        $tipos_notificaciones = ['challenge-inscription', 'challenge-first-reminder'];
        $archivadas = [];

        foreach ($tipos_notificaciones as $tipo) {
            $notificacion = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", ["ID"], [
                "AND" => [
                    "TIPO" => $tipo,
                    "ID_CHALLENGE" => $id_challenge,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0
                ]
            ]);

            if($notificacion) {
                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "ARCHIVADO" => 1,
                    "NUEVA" => 0,
                    "VISTO" => 1
                ], [
                    "ID" => $notificacion["ID"]
                ]);

                $archivadas[] = [
                    "tipo" => $tipo,
                    "id" => $notificacion["ID"]
                ];
            }
        }

        $other_returns["notifications_archived"] = $archivadas;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Desinscripción exitosa!",
            "message" => "Te has desuscrito del challenge exitosamente",
            "data" => $other_returns
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo completar la desinscripción",
            "message" => "No se pudo completar la desinscripción. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_challenge_desinscripcion");

/*
 * endpoint: GET /public/blogui/challenges_inscripciones_usuario/
 * output: objeto JSON con los IDs de challenges donde el usuario está inscrito
*/

$router->map('GET', "$entidad/challenges_inscripciones_usuario/", function(){
    global $database, $INSTANCIA;

    try {
        // Obtener ID de usuario
        $id_usuario = null;
        
        if(isset($_REQUEST["id_usuario"]) && !empty($_REQUEST["id_usuario"])) {
            $id_usuario = $_REQUEST["id_usuario"];
        }

        if(!$id_usuario) {
            echo json_encode([
                "response" => "error",
                "title" => "ID de usuario requerido",
                "message" => "Se requiere el parámetro id_usuario"
            ]);
            return;
        }

        error_log("DEBUG INSCRIPCIONES - ID_USUARIO solicitado: " . $id_usuario);

        // Obtener inscripciones activas del usuario
        $inscripciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            ["ID_CHALLENGE"],
            [
                "AND" => [
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]
        );

        if($inscripciones === false) {
            $error_info = $database->error();
            echo json_encode([
                "response" => "error",
                "title" => "Error en base de datos",
                "message" => "Error al consultar inscripciones: " . ($error_info[2] ?: "Error desconocido")
            ]);
            return;
        }

        $challenge_ids = array_column($inscripciones, 'ID_CHALLENGE');

        error_log("DEBUG INSCRIPCIONES - IDs extraídos: " . json_encode($challenge_ids));

        // Forzar zona horaria a Ciudad de México para cálculos de fecha
        @date_default_timezone_set('America/Mexico_City');
        
        // Actualizar estado de challenges vencidos
        // Un challenge vence al día siguiente de su FECHA_FIN
        $fecha_hoy = date('Y-m-d');
        $actualizados = 0;

        if(!empty($challenge_ids)) {
            // Buscar los challenges activos del usuario que ya vencieron
            $challenges_vencidos = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES", ["ID"], [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ESTADO" => "activo",
                    "ID" => $challenge_ids,
                    "FECHA_FIN[<]" => $fecha_hoy
                ]
            ]);

            if($challenges_vencidos && count($challenges_vencidos) > 0) {
                $ids_vencidos = array_column($challenges_vencidos, 'ID');

                // Actualizar a "finalizado"
                $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES", [
                    "ESTADO" => "finalizado"
                ], [
                    "ID" => $ids_vencidos
                ]);

                $actualizados = count($ids_vencidos);
            }

            //  Consultar nuevamente los challenges del usuario
            $tipo_escritura = isset($_REQUEST["tipo_escritura"]) && $_REQUEST["tipo_escritura"] == "1";
            
            if($tipo_escritura) {
                $where_conditions = [
                    "AND" => [
                        "ID" => $challenge_ids,
                        "ARCHIVADO" => 0,
                        "ESTADO" => "activo",
                        "TIPO" => 0
                    ]
                ];
            } else {
                $where_conditions = [
                    "ID" => $challenge_ids,
                    "ARCHIVADO" => 0
                ];
            }

            $challenges_usuario = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES",
                [
                    "ID",
                    "TITULO",
                    "DESCRIPCION",
                    "FECHA_INICIO",
                    "FECHA_FIN",
                    "ESTADO",
                    "IMAGEN",
                    "ORGANIZADOR",
                    "TAG",
                    "TIPO"
                ],
                $where_conditions
            );

        } else {
            $challenges_usuario = [];
        }

        // Verificar si el usuario tiene publicaciones en los challenges inscritos
        $has_publications = false;
        if(!empty($challenge_ids)) {
            $active_challenges = array_filter($challenges_usuario, function($challenge) {
                return isset($challenge["ESTADO"]) && $challenge["ESTADO"] === "activo";
            });
            $active_challenge_ids = array_column($active_challenges, "ID");

            if(!empty($active_challenge_ids)) {
                $publicaciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                    [
                        "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
                    ],
                    [
                        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID"
                    ],
                    [
                        "AND" => [
                            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_USUARIO" => $id_usuario,
                            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $active_challenge_ids,
                            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
                            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
                            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0
                        ]
                    ],
                    ["LIMIT" => 1]
                );

                $has_publications = !empty($publicaciones);
            }
        }

        // Respuesta final
        $response = [
            "response" => "success",
            "title" => "Inscripciones actualizadas",
            "message" => "Se encontraron " . count($challenge_ids) . " inscripciones activas",
            "data" => [
                "challenges" => $challenges_usuario,
                "ids" => $challenge_ids,
                "has_publications" => $has_publications
            ],
            "meta" => [
                "id_usuario" => $id_usuario,
                "challenges_actualizados" => $actualizados
            ]
        ];

    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "title" => "Error interno",
            "message" => "Error interno del servidor: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad."_challenges_inscripciones_usuario");

/*
 * endpoint: POST /public/blogui/challenge_publicacion/
 * Registra la participación de un artículo en un challenge
 * input:   objeto JSON con ID_BLOGUI e ID_CHALLENGE
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/challenge_publicacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_BLOGUI", "ID_CHALLENGE"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $publicacion_data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$publicacion_data, &$columnas_permitidas, &$other_returns)
    {
        if(!isset($publicacion_data["ID_BLOGUI"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_BLOGUI";
            $mensaje_error = "El endpoint requiere el campo ID_BLOGUI para registrar la participación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($publicacion_data["ID_CHALLENGE"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_CHALLENGE";
            $mensaje_error = "El endpoint requiere el campo ID_CHALLENGE para registrar la participación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($publicacion_data);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe_articulo = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $publicacion_data["ID_BLOGUI"]
                                    ]
        );

        if(!$existe_articulo)
        {
            $codigo_error = "ERR-000000000 | Artículo no encontrado";
            $mensaje_error = "No existe un artículo con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_challenge = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                    [
                                        "ARCHIVADO" => 0,
                                        "ESTADO" => "activo",
                                        "ID" => $publicacion_data["ID_CHALLENGE"]
                                    ]
        );

        if(!$existe_challenge)
        {
            $codigo_error = "ERR-000000000 | Challenge no encontrado";
            $mensaje_error = "No existe un challenge activo con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $ya_participa = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                                    [
                                        "ID_BLOGUI" => $publicacion_data["ID_BLOGUI"],
                                        "ID_CHALLENGE" => $publicacion_data["ID_CHALLENGE"],
                                        "ARCHIVADO" => 0
                                    ]
        );

        if($ya_participa)
        {
            $codigo_error = "ERR-000000000 | Ya participa en este challenge";
            $mensaje_error = "Este artículo ya está participando en este challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $publicacion_data["ID_INSTANCIA"] = $INSTANCIA;
        $publicacion_data["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", $publicacion_data);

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
        $other_returns["inserted"] = $publicacion_data;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Participación registrada correctamente!",
                        "message" => "Se ha registrado la participación del artículo en el challenge",
                        "data" => $other_returns
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo registrar la participación",
                        "message" => "No se pudo registrar la participación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_challenge_publicacion");

/*
 * endpoint: POST /public/blogui/challenge_publicacion_insert/
 * Inserta un artículo en la tabla TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES
 * input:   objeto JSON con ID_BLOGUI e ID_CHALLENGE
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/challenge_publicacion_insert/", function(){
    global $database, $INSTANCIA, $USUARIO,$mailjet, $mailjet_resources;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $publicacion_data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$publicacion_data, &$other_returns)
    {
        if(!isset($publicacion_data["ID_BLOGUI"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_BLOGUI";
            $mensaje_error = "El endpoint requiere el campo ID_BLOGUI para insertar la publicación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($publicacion_data["ID_CHALLENGE"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_CHALLENGE";
            $mensaje_error = "El endpoint requiere el campo ID_CHALLENGE para insertar la publicación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener datos del artículo
        $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", 
            ["ID", "TITULO", "CONTENIDO", "ETIQUETAS", "AUTHOR", "STATUS"], 
            [
                "ID" => $publicacion_data["ID_BLOGUI"]
            ]
        );

        if(!$articulo)
        {
            $codigo_error = "ERR-000000000 | Artículo no encontrado";
            $mensaje_error = "No existe un artículo con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar que el artículo esté publicado o programado (NO borrador)
        if($articulo["STATUS"] == 0)
        {
            $codigo_error = "ERR-000000000 | Artículo es borrador";
            $mensaje_error = "No se puede registrar un borrador en challenges. El artículo debe estar publicado o programado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar que el artículo tenga contenido
        $titulo_limpio = trim($articulo["TITULO"] ?? "");
        $contenido_limpio = trim(strip_tags($articulo["CONTENIDO"] ?? ""));
        
        if(empty($titulo_limpio) && empty($contenido_limpio))
        {
            $codigo_error = "ERR-000000000 | Artículo vacío";
            $mensaje_error = "No se puede registrar un artículo sin título ni contenido en challenges";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener datos del challenge
        $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", 
            ["ID", "TITULO", "TAG"], 
            [
                "ARCHIVADO" => 0,
                "ESTADO" => "activo",
                "ID" => $publicacion_data["ID_CHALLENGE"]
            ]
        );

        if(!$challenge)
        {
            $codigo_error = "ERR-000000000 | Challenge no encontrado";
            $mensaje_error = "No existe un challenge activo con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener la inscripción del usuario al challenge
        $inscripcion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", 
            ["ID"], 
            [
                "ID_USUARIO" => $articulo["AUTHOR"],
                "ID_CHALLENGE" => $publicacion_data["ID_CHALLENGE"],
                "ARCHIVADO" => 0,
                "ESTADO_INSCRIPCION" => "activa"
            ]
        );

        if(!$inscripcion)
        {
            $codigo_error = "ERR-000000000 | Usuario no inscrito";
            $mensaje_error = "El usuario no está inscrito en este challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si ya existe la publicación
        $ya_existe = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                                    [
                                        "ID_BLOGUI" => $publicacion_data["ID_BLOGUI"],
                                        "ID_CHALLENGE" => $publicacion_data["ID_CHALLENGE"],
                                        "ARCHIVADO" => 0
                                    ]
        );

        if($ya_existe)
        {
            $codigo_error = "ERR-000000000 | Ya existe la publicación";
            $mensaje_error = "Este artículo ya está publicado en este challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Preparar datos para insertar - VERSION CORREGIDA
        $datos_insert = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_CHALLENGE" => $publicacion_data["ID_CHALLENGE"],
            "ID_INSCRIPCION" => $inscripcion["ID"],
            "ID_BLOGUI" => $publicacion_data["ID_BLOGUI"],
            "ID_USUARIO" => $articulo["AUTHOR"],
            "ESTADO" => "publicado",
            "FECHA_PUBLICACION" => $database->raw("CURRENT_TIMESTAMP"),
            "USUARIO_CREACION" => $USUARIO,
            "FECHA_CREACION" => $database->raw("CURRENT_TIMESTAMP"),
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "FECHA_ACTUALIZACION" => $database->raw("CURRENT_TIMESTAMP"),
            "ARCHIVADO" => 0
        ];

        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", $datos_insert);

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
        $other_returns["inserted"] = $datos_insert;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", 
            ["ID", "TITULO", "CONTENIDO", "ETIQUETAS", "AUTHOR"], 
            [
                "ID" => $publicacion_data["ID_BLOGUI"]
            ]
        );
        // llamar internamente a la función de envío
        sendChallengeParticipationEmail(
            $database,
            $publicacion_data["ID_BLOGUI"],
            $publicacion_data["ID_CHALLENGE"],
            $articulo["AUTHOR"],
            $INSTANCIA
        );
        $response = [
                        "response" => "success",
                        "title" => "¡Artículo insertado en challenge correctamente!",
                        "message" => "Se ha insertado el artículo en el challenge: " . $other_returns["challenge_titulo"],
                        "data" => $other_returns
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo insertar el artículo en el challenge",
                        "message" => "No se pudo insertar el artículo en el challenge. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_challenge_publicacion_insert");

function sendChallengeParticipationEmail(
    $database,
    $id_articulo,
    $id_challenge,
    $id_usuario,
    $INSTANCIA
){
    global $mailjet, $mailjet_resources;

    @date_default_timezone_set('America/Mexico_City');

    // === Challenge ===
    $challenge = $database->get(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        [
            "TITULO", "TAG", "IMAGEN",
            "REGLAS", "DESCRIPCION",
            "CRITERIOS_EVALUACION"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_challenge
        ]
    );

    if (!$challenge) return false;

    // === Usuario ===
    $usuario = $database->get(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        ["EMAIL", "NOMBRE"],
        [
            "ID" => $id_usuario,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if (!$usuario) return false;

    // === Repo ===
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, 'dev') !== false) {
        $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
    } elseif (strpos($host, 'testing') !== false) {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    } else {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    }

    $imagen_challenge = $reposerver . "/public/" . $challenge["IMAGEN"];
    $tagLimpio = ltrim($challenge["TAG"], '#');

    // === Mailjet ===
    $body = [
        'Messages' => [[
            'From' => [
                'Email' => 'noreplay@clevertechnology.com.mx',
                'Name'  => "Blogui",
            ],
            'To' => [[ 'Email' => $usuario["EMAIL"] ]],
            'TemplateID'       => 7468167,
            'TemplateLanguage' => true,
            'Subject'          => "¡Participas en el Challenge: {$challenge['TITULO']}!",
            'Variables'        => [
                'encabezado'       => "🎉 ¡Tu Blogui está participando!",
                'imagen_challenge' => $imagen_challenge,
                'nombre_challenge' => $challenge["TITULO"],
                'hashtag'          => $challenge["TAG"],
                'reglas'           => $challenge["REGLAS"],
                'criterios'        => $challenge["CRITERIOS_EVALUACION"],
                'descripcion'      => $challenge["DESCRIPCION"],
                'link_challenge'   => "https://blogui.com/inicio?tag={$tagLimpio}",
                'boton_texto'      => "Explorar Challenge",
                'mensaje_footer'   => "¡Tu artículo ya forma parte del BloguiChallenge!"
            ],
        ]]
    ];

    $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
    $result = $response->getData()['Messages'][0] ?? null;

    return ($result && $result['Status'] === 'success');
}


/*
 * endpoint: GET /public/blogui/articulo_challenge/
 * Obtiene el ID del challenge al que está vinculado un artículo
 * params:  id_articulo
 * output:  objeto JSON con el ID del challenge o null si no está vinculado
*/

$router->map('GET', "$entidad/articulo_challenge/", function(){
    global $database, $INSTANCIA;

    $id_articulo = $_REQUEST["id_articulo"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_articulo, &$challenge_data)
    {
        if(!isset($id_articulo) || empty($id_articulo))
        {
            $codigo_error = "ERR-000000000 | Falta parámetro id_articulo";
            $mensaje_error = "El endpoint requiere el parámetro id_articulo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $publicacion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            ["ID_CHALLENGE", "ID_USUARIO"],
            [
                "ID_BLOGUI" => $id_articulo,
                "ARCHIVADO" => 0
            ]
        );

        if(!$publicacion)
        {
            $challenge_data = null;
            return true;
        }

        $id_challenge = $publicacion["ID_CHALLENGE"];
        $id_usuario = $publicacion["ID_USUARIO"];

        $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO",
            ["AUTHOR"],
            [
                "ID" => $id_articulo,
                "ARCHIVADO" => 0
            ]
        );

        if(!$articulo)
        {
            $challenge_data = null;
            return true;
        }

        $id_autor = $articulo["AUTHOR"];

        $inscripcion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            ["ID"],
            [
                "ID_USUARIO" => $id_autor,
                "ID_CHALLENGE" => $id_challenge,
                "ARCHIVADO" => 0,
                "ESTADO_INSCRIPCION" => "activa"
            ]
        );

        if(!$inscripcion)
        {
            $challenge_data = null;
            return true;
        }

        $challenge_data = $publicacion;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Challenge obtenido correctamente",
                        "message" => "Se ha obtenido el challenge del artículo",
                        "data" => $challenge_data ? $challenge_data["ID_CHALLENGE"] : null
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo obtener el challenge",
                        "message" => "No se pudo obtener el challenge del artículo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_articulo_challenge");

/*
 * endpoint: PUT /public/blogui/articulo_challenge_update/
 * Actualiza o archiva la vinculación de un artículo con un challenge
 * input:   objeto JSON con ID_BLOGUI y ID_CHALLENGE (puede ser null para desvincular)
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('PUT', "$entidad/articulo_challenge_update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $update_data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_data, &$other_returns)
    {
        if(!isset($update_data["ID_BLOGUI"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_BLOGUI";
            $mensaje_error = "El endpoint requiere el campo ID_BLOGUI";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_blogui = $update_data["ID_BLOGUI"];
        $id_challenge_nuevo = isset($update_data["ID_CHALLENGE"]) && $update_data["ID_CHALLENGE"] !== "" ? $update_data["ID_CHALLENGE"] : null;

        // Si se intenta vincular a un challenge, validar que el artículo esté publicado o programado
        if($id_challenge_nuevo)
        {
            $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO",
                ["ID", "STATUS", "TITULO", "CONTENIDO", "AUTHOR"],
                [
                    "ID" => $id_blogui
                ]
            );

            if(!$articulo)
            {
                $codigo_error = "ERR-000000000 | Artículo no encontrado";
                $mensaje_error = "No existe un artículo con este ID";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Validar que el artículo esté publicado o programado (NO borrador)
            if($articulo["STATUS"] == 0)
            {
                $codigo_error = "ERR-000000000 | Artículo es borrador";
                $mensaje_error = "No se puede vincular un borrador a un challenge. El artículo debe estar publicado o programado";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Validar que el artículo tenga contenido
            $titulo_limpio = trim($articulo["TITULO"] ?? "");
            $contenido_limpio = trim(strip_tags($articulo["CONTENIDO"] ?? ""));
            
            if(empty($titulo_limpio) && empty($contenido_limpio))
            {
                $codigo_error = "ERR-000000000 | Artículo vacío";
                $mensaje_error = "No se puede vincular un artículo sin título ni contenido a un challenge";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $publicacion_actual = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            ["ID", "ID_CHALLENGE"],
            [
                "ID_BLOGUI" => $id_blogui,
                "ARCHIVADO" => 0
            ]
        );

        if($publicacion_actual)
        {
            $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                [
                    "ARCHIVADO" => 1,
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "ID" => $publicacion_actual["ID"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $other_returns["archivado"] = $publicacion_actual["ID"];
        }

        if($id_challenge_nuevo)
        {
            // El artículo ya fue obtenido y validado anteriormente

            $registro_archivado = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                ["ID", "ID_INSCRIPCION"],
                [
                    "ID_BLOGUI" => $id_blogui,
                    "ID_CHALLENGE" => $id_challenge_nuevo,
                    "ARCHIVADO" => 1
                ]
            );

            if($registro_archivado)
            {
                $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                    [
                        "ARCHIVADO" => 0,
                        "ESTADO" => "publicado",
                        "FECHA_PUBLICACION" => $database->raw("CURRENT_TIMESTAMP"),
                        "USUARIO_ACTUALIZACION" => $USUARIO
                    ],
                    [
                        "ID" => $registro_archivado["ID"]
                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $other_returns["reactivado"] = $registro_archivado["ID"];
            }
            else
            {
                $inscripcion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
                    ["ID"],
                    [
                        "ID_USUARIO" => $articulo["AUTHOR"],
                        "ID_CHALLENGE" => $id_challenge_nuevo,
                        "ARCHIVADO" => 0,
                        "ESTADO_INSCRIPCION" => "activa"
                    ]
                );

                if(!$inscripcion)
                {
                    $codigo_error = "ERR-000000000 | Usuario no inscrito";
                    $mensaje_error = "El usuario no está inscrito en este challenge";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                $datos_insert = [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CHALLENGE" => $id_challenge_nuevo,
                    "ID_INSCRIPCION" => $inscripcion["ID"],
                    "ID_BLOGUI" => $id_blogui,
                    "ID_USUARIO" => $articulo["AUTHOR"],
                    "ESTADO" => "publicado",
                    "FECHA_PUBLICACION" => $database->raw("CURRENT_TIMESTAMP"),
                    "USUARIO_CREACION" => $USUARIO
                ];

                $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", $datos_insert);

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $other_returns["insertado"] = $database->id();
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Vinculación actualizada correctamente!",
                        "message" => "Se ha actualizado la vinculación del artículo con el challenge",
                        "data" => $other_returns
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo actualizar la vinculación",
                        "message" => "No se pudo actualizar la vinculación del artículo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_articulo_challenge_update");

// ================== CREAR GRUPO NUEVO (con Privilegios) ===========================
$router->map('POST', "$entidad/grupos/crear-grupo-nuevo", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    // --- Lectura de Datos ---
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];
    
    // Datos existentes
    $id_creador   = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0; 
    $nombre       = trim($data['nombre'] ?? '');
    $descripcion  = trim($data['descripcion'] ?? '');
    $banner_url   = trim($data['banner_url'] ?? '');
    $privacidad   = trim($data['privacidad'] ?? '');
    $id_categoria = isset($data['id_categoria']) ? (int)$data['id_categoria'] : 0;
    
    // --- ¡NUEVO CAMPO! ---
    $privilegios  = trim($data['privilegios'] ?? ''); // Leer el nuevo campo

    // --- Validaciones ---
    // Validación existente
    if ($id_creador <= 0 || $nombre === '' || $privacidad === '' || $id_categoria <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message"  => "Parámetros inválidos. Faltan campos requeridos."]);
        return;
    }

    // Validación existente
    $allowedPrivacidad = ['publico','privado'];
    if (!in_array($privacidad, $allowedPrivacidad, true)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Valor de privacidad inválido."]);
        return;
    }
    
    // --- ¡NUEVA VALIDACIÓN para Privilegios! ---
    $allowedPrivilegios = ['Lector','Comentador','Escritor'];
    if ($privilegios === '' || !in_array($privilegios, $allowedPrivilegios, true)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Valor de privilegios inválido o faltante."]);
        return;
    }
    // --- FIN NUEVA VALIDACIÓN ---
    
    // --- Transacción ---
    $result = $database->action(function($database) use ($id_creador, $nombre, $descripcion, $banner_url, $privacidad, $id_categoria, $privilegios, $INSTANCIA) { // <-- Añadir $privilegios aquí
        
        // Validación de nombre duplicado (existente)
        $existente = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID'], ['NOMBRE' => $nombre,'ID_INSTANCIA' => $INSTANCIA,'ARCHIVADO' => 0]);
        if ($existente) {
            return ['ok' => false, 'code' => 'DUPLICATE', 'msg' => 'Ya existe un grupo con este nombre.'];
        }
        
        // --- ¡CAMBIO EN EL INSERT! ---
        // Insertar el grupo principal
        $database->insert('TBL_CUSTOM_BLOGUI_GRUPOS', [
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_CATEGORIA'      => $id_categoria,
            'ID_CREADOR'        => $id_creador,
            'NOMBRE'            => $nombre,
            'DESCRIPCION'       => $descripcion !== '' ? $descripcion : null,
            'BANNER_URL'        => $banner_url !== '' ? $banner_url : null,
            'PRIVACIDAD'        => $privacidad,
            'PRIVILEGIOS'       => $privilegios,
            'ARCHIVADO'         => 0,
            'USUARIO_CREACION'  => $id_creador 
        ]);
        // --- FIN CAMBIO EN EL INSERT ---

        $id_grupo_nuevo = (int)$database->id();
        if ($id_grupo_nuevo <= 0) {
            return ['ok' => false, 'code' => 'INSERT_FAIL_GRUPO', 'msg' => 'No fue posible crear el grupo.'];
        }

        // Insertar al creador como miembro (sin cambios aquí)
        $database->insert('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            'ID_MIEMBRO'        => $id_creador,
            'ID_INSTANCIA'      => $INSTANCIA,
            'ID_GRUPO'          => $id_grupo_nuevo,
            'ROL'               => 'admin',
            'ESTADO'            => 'aceptado',
            'PRIVILEGIO'        => 'Escritor',
            'ARCHIVADO'         => 0,
            'USUARIO_CREACION'  => $id_creador 
        ]);
        
        $id_miembro_nuevo = (int)$database->id();
        if ($id_miembro_nuevo <= 0) {
            return ['ok' => false, 'code' => 'INSERT_FAIL_MIEMBRO', 'msg' => 'Error al asignar el creador al grupo.'];
        }

        return ['ok' => true, 'id' => $id_grupo_nuevo, 'msg' => 'Grupo creado correctamente.'];

    }, true); 

    // --- Manejo de Respuestas (sin cambios) ---
    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al crear el grupo') : 'Error al crear el grupo';
        http_response_code(400); 
        echo json_encode(["response" => "error", "message"  => $message]);
        return;
    }

    http_response_code(201); 
    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id_grupo_nuevo" => $result['id']]
    ]);

}, $entidad . "_crear_grupo");

// ================== OBTENER LISTA DE GRUPOS  ===========================
$router->map('GET', "$entidad/grupos/obtener-grupos", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    try {
        $miembro_id = isset($_GET['miembro_id']) ? (int)$_GET['miembro_id'] : 0;
        $filtrar_por_miembro = isset($_GET['filtrar_por_miembro']) && $_GET['filtrar_por_miembro'] === 'true';
        $creatorId = isset($_GET['id_creador']) ? (int)$_GET['id_creador'] : 0;

        $sql = "
            SELECT
                G.ID AS id_grupo,
                G.NOMBRE AS nombre_grupo,
                G.DESCRIPCION AS descripcion,
                G.BANNER_URL AS banner_url,
                G.PRIVACIDAD AS privacidad,
                G.ID_CREADOR AS creador_id,
                G.ID_CATEGORIA AS id_categoria,
                CAT.NOMBRE AS categoria_nombre,
                USR.NOMBRE AS creador_nombre,
                (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS WHERE ID_GRUPO = G.ID AND ESTADO = 'aceptado' AND ARCHIVADO = 0) AS num_miembros,
                (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS WHERE ID_GRUPO = G.ID AND ESTADO = 'pendiente' AND ARCHIVADO = 0) AS num_pendientes";

        // Si pedimos info de miembro, usamos MAX() para evitar problemas con el GROUP BY si hubiera datos sucios,
        // aunque idealmente solo debería haber 1 registro por usuario/grupo.
        if ($miembro_id > 0) {
            $sql .= ",
            MAX(MA.ESTADO) AS estado_miembro_actual,
            MAX(MA.ROL) AS rol_usuario_actual,
            MAX(MA.ID) AS id_membresia_actual,
            MAX(MA.PRIVILEGIO) AS privilegio_usuario_actual"; // <--- ¡ESTA ES LA LÍNEA MÁGICA!
        } else {
            $sql .= ",
            NULL AS estado_miembro_actual,
            NULL AS rol_usuario_actual,
            NULL AS id_membresia_actual,
            NULL AS privilegio_usuario_actual"; // <--- Y ESTA PARA MANTENER ORDEN
        }

        $sql .= "
            FROM
                TBL_CUSTOM_BLOGUI_GRUPOS G
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_CATEGORIA CAT ON G.ID_CATEGORIA = CAT.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_USUARIOS USR ON G.ID_CREADOR = USR.ID";

        $params = [':instancia_id' => (int)$INSTANCIA];

        if ($miembro_id > 0) {
             $sql .= "
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS MA ON G.ID = MA.ID_GRUPO AND MA.ID_MIEMBRO = :miembro_id AND MA.ARCHIVADO = 0";
             $params[':miembro_id'] = $miembro_id;
        }

        $sql .= " WHERE G.ID_INSTANCIA = :instancia_id AND G.ARCHIVADO = 0";

        if ($filtrar_por_miembro && $miembro_id > 0) {
            $sql .= " AND MA.ESTADO = 'aceptado' AND MA.ARCHIVADO = 0";
        }

        if ($creatorId > 0) {
            $sql .= " AND G.ID_CREADOR = :creator_id";
            $params[':creator_id'] = $creatorId;
        }

        // --- FIX DUPLICADOS: GROUP BY AQUÍ ---
        $sql .= " GROUP BY G.ID ";
        // ------------------------------------

        $sql .= " ORDER BY G.FECHA_CREACION DESC";

        $stmt = $database->pdo->prepare($sql);
        $stmt->execute($params);
        $grupos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message"  => "Grupos obtenidos correctamente.",
            "data"     => $grupos ?: []
        ]);
        die();

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message"  => $e->getMessage()]);
        die();
    }

}, $entidad . "_obtener_grupos");

// ================== OBTENER DETALLE DE UN GRUPO ESPECÍFICO ===========================
$router->map('GET', "$entidad/grupos/[i:id_grupo]", function ($id_grupo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    try {
        $id_usuario_actual = isset($_GET['id_usuario']) ? (int)$_GET['id_usuario'] : 0;

        $num_miembros_subquery = $database->raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS WHERE ID_GRUPO = TBL_CUSTOM_BLOGUI_GRUPOS.ID AND ESTADO = 'aceptado' AND ARCHIVADO = 0)");
        $num_pendientes_subquery = $database->raw("(SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS WHERE ID_GRUPO = TBL_CUSTOM_BLOGUI_GRUPOS.ID AND ESTADO = 'pendiente' AND ARCHIVADO = 0)");
        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', [
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA (CAT)" => ["ID_CATEGORIA" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_USUARIOS (USR)" => ["ID_CREADOR" => "ID"]
        ], [

            "TBL_CUSTOM_BLOGUI_GRUPOS.ID (id_grupo)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_CREADOR (id_creador)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_CATEGORIA (id_categoria)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.NOMBRE (nombre_grupo)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.DESCRIPCION (descripcion)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.BANNER_URL (banner_url)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.PRIVACIDAD (privacidad)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.PRIVILEGIOS (privilegios)",
            "CAT.NOMBRE (categoria_nombre)",
            "USR.NOMBRE (creador_nombre)",
            "num_miembros" => $num_miembros_subquery,
            "num_pendientes" => $num_pendientes_subquery
        ], [

            "TBL_CUSTOM_BLOGUI_GRUPOS.ID" => (int)$id_grupo,
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_INSTANCIA" => (int)$INSTANCIA,
            "TBL_CUSTOM_BLOGUI_GRUPOS.ARCHIVADO" => 0
        ]);

        if (!$grupo) {
             http_response_code(404); 
             throw new Exception("Grupo no encontrado o no pertenece a esta instancia.");
        }

     if ($id_usuario_actual > 0) {
            $miembro = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
                "ROL",
                "ESTADO",
                "PRIVILEGIO"
            ], [
                "ID_GRUPO"     => (int)$id_grupo,
                "ID_MIEMBRO"   => $id_usuario_actual,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO"    => 0
            ]);

            $rolActual = null;
            $estadoActual = null;
            $privilegioActual = 'Lector';

            if ($miembro) {
                $rolActual = $miembro['ROL'] ?? null;
                $estadoActual = $miembro['ESTADO'] ?? null;
                $privilegioActual = !empty($miembro['PRIVILEGIO']) ? $miembro['PRIVILEGIO'] : 'Lector';
            }

            if (!array_key_exists('estado_miembro_actual', $grupo)) {
                $grupo['estado_miembro_actual'] = $estadoActual;
            } else {
                $grupo['estado_miembro_actual'] = $estadoActual ?? $grupo['estado_miembro_actual'];
            }
            
            $grupo['rol_usuario_actual'] = $rolActual;
            $grupo['privilegio_usuario_actual'] = $privilegioActual; 
            
            $grupo['es_admin_actual'] = in_array(
                strtolower((string)$rolActual),
                ['admin', 'administrador', 'creador'],
                true
            );
        }      

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message"  => "Grupo obtenido correctamente.",
            "data"     => $grupo 
        ]);
        
        die(); 

    } catch (Exception $e) {

        $codigo_error = ($e->getCode() === 404) ? 404 : 500;
        
        http_response_code($codigo_error);
        echo json_encode([
            "response" => "error",
            "message"  => $e->getMessage()
        ]);
        
        die(); 
    }

}, $entidad . "_obtener_grupo_detalle");

// ================== UNIRSE A UN GRUPO (CORREGIDO) ===========================
$router->map('POST', "$entidad/grupos/[i:id_grupo]/miembros/unirse", function ($id_grupo) {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];
    $id_miembro = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0; 

    if ($id_miembro <= 0 || $id_grupo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message"  => "Parámetros inválidos."]);
        return;
    }

    $result = $database->action(function($database) use ($id_grupo, $id_miembro, $INSTANCIA) {
        
        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', [
            'ID', 'PRIVACIDAD', 'ID_CREADOR', 'PRIVILEGIOS'
        ], [
            'ID' => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$grupo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'Este grupo no existe.'];
        }
        
        $privacidad = $grupo['PRIVACIDAD'];
        $privilegioDefault = !empty($grupo['PRIVILEGIOS']) ? $grupo['PRIVILEGIOS'] : 'Lector';

        $existente_activo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID', 'ESTADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_miembro,
            'ARCHIVADO' => 0
        ]);

        if ($existente_activo) {
            if ($existente_activo['ESTADO'] === 'aceptado') {
                return ['ok' => true, 'dup' => true, 'msg' => 'Ya eres miembro de este grupo.', 'estado_actual' => 'aceptado'];
            }
            if ($existente_activo['ESTADO'] === 'pendiente') {
                return ['ok' => true, 'dup' => true, 'msg' => 'Tu solicitud ya está pendiente.', 'estado_actual' => 'pendiente'];
            }
            return ['ok' => true, 'dup' => true, 'msg' => 'Ya existe un registro.', 'estado_actual' => $existente_activo['ESTADO']];
        }

        $existente_archivado = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID', 'ESTADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_miembro,
            'ARCHIVADO' => 1,
            'ORDER' => ['ID' => 'DESC'],
            'LIMIT' => 1
        ]);

        $estado_inicial = 'pendiente';
        $message_success = 'Solicitud enviada.';

        if ($privacidad === 'publico') {
            $estado_inicial = 'aceptado';
            $message_success = '¡Te has unido al grupo exitosamente!';
        }

        $id_miembro_nuevo = 0;

        if ($existente_archivado) {
            $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
                'ARCHIVADO' => 0,
                'ESTADO' => $estado_inicial,
                'ROL' => 'miembro',
                'PRIVILEGIO' => $privilegioDefault
            ], [
                'ID' => $existente_archivado['ID']
            ]);

            $error_info = $database->error();
            if($error_info[2]) {
                return ['ok' => false, 'code' => 500, 'msg' => 'Error al reactivar la membresía: ' . $error_info[2]];
            }

            $id_miembro_nuevo = (int)$existente_archivado['ID'];
        } else {
            $database->insert('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
                'ID_MIEMBRO'        => $id_miembro,
                'ID_INSTANCIA'      => $INSTANCIA,
                'ID_GRUPO'          => $id_grupo,
                'ROL'               => 'miembro', 
                'ESTADO'            => $estado_inicial,
                'PRIVILEGIO'        => $privilegioDefault,
                'ARCHIVADO'         => 0,
                'USUARIO_CREACION'  => $id_miembro 
            ]);

            $error_info = $database->error();
            if($error_info[2]) {
                return ['ok' => false, 'code' => 500, 'msg' => 'Error al crear la membresía: ' . $error_info[2]];
            }

            $id_miembro_nuevo = (int)$database->id();
        }

        if ($id_miembro_nuevo <= 0) {
            return ['ok' => false, 'code' => 500, 'msg' => 'Error al registrar membresía.'];
        }

        $id_creador_grupo = (int)($grupo['ID_CREADOR'] ?? 0);
        if ($id_creador_grupo > 0 && $id_creador_grupo !== $id_miembro) { 
            $tipo_notificacion = ($estado_inicial === 'aceptado') ? 'GROUP_JOIN_PUBLIC' : 'GROUP_REQUEST_PRIVATE';
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "ID_INSTANCIA"      => $INSTANCIA,
                "ID_USUARIO"        => $id_creador_grupo,   
                "FROM_USER"         => $id_miembro,             
                "TIPO"              => $tipo_notificacion,
                "ID_SUGGESTION"     => $id_grupo,
                "NUEVA"             => 1,
                "VISTO"             => 0,
                "ARCHIVADO"         => 0,
                "USUARIO_CREACION"  => $id_miembro 
            ]);
        }

        return ['ok' => true, 'dup' => false, 'id' => $id_miembro_nuevo, 'msg' => $message_success, 'estado_nuevo' => $estado_inicial];

    }, true); 

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        if (!is_numeric($codigo_error)) $codigo_error = 400;
        
        $message = is_array($result) ? ($result['msg'] ?? 'Error al procesar') : 'Error al procesar';
        
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message"  => $message]);
        return;
    }

    if (!empty($result['dup'])) {
        http_response_code(200); 
        echo json_encode([
            "response"       => "success",
            "message"        => $result['msg'],
            "already_exists" => true,
            "data"           => ["estado" => $result['estado_actual']]
        ]);
        return;
    }

    http_response_code(201);
    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => ["id_membresia" => $result['id'], "estado" => $result['estado_nuevo']]
    ]);

}, $entidad . "_unirse_grupo");


// ================== OBTENER MIEMBROS DE UN GRUPO ===========================
$router->map('GET', "$entidad/grupos/[i:id_grupo]/miembros/obtener-miembros", function ($id_grupo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    if ($id_grupo <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(["response" => "error", "message" => "ID de grupo inválido."]);
        die();
    }

    try {
        
        $sql = "
            SELECT 
                MIEMBROS.ID AS id_membresia,
                MIEMBROS.ID_MIEMBRO AS id_usuario,
                MIEMBROS.ROL AS rol,
                MIEMBROS.ESTADO AS estado,
                MIEMBROS.PRIVILEGIO AS privilegio,
                USR.NOMBRE AS nombre_usuario,
                USR.FOTO_PERFIL AS foto_perfil,
                USR.USUARIO AS username
            FROM 
                TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS AS MIEMBROS
            LEFT JOIN 
                TBL_CUSTOM_BLOGUI_USUARIOS AS USR ON MIEMBROS.ID_MIEMBRO = USR.ID
            WHERE 
                MIEMBROS.ID_GRUPO = :id_grupo 
                AND MIEMBROS.ID_INSTANCIA = :id_instancia
                AND MIEMBROS.ARCHIVADO = 0
        ";
        
        
        $stmt = $database->pdo->prepare($sql);
        
        $stmt->execute([
            ':id_grupo' => (int)$id_grupo,
            ':id_instancia' => (int)$INSTANCIA
        ]);
        
        $miembros = $stmt->fetchAll(PDO::FETCH_ASSOC);


        if ($miembros === false) {
             throw new Exception("Error al ejecutar la consulta.");
        }


        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message"  => "Miembros del grupo obtenidos correctamente.",
            "data"     => $miembros
        ]);
        
        die(); 

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message"  => $e->getMessage()
        ]);
        
        die(); 
    }

}, $entidad . "_obtener_miembros_grupo");

// ================== ADMINISTRAR MIEMBRO (Aprobar/Rechazar/Promover) ===========================
$router->map('PUT', "$entidad/grupos/[i:id_grupo]/miembros/administrar-miembro/[i:id_miembro_objetivo]", function ($id_grupo, $id_miembro_objetivo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');


    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];
    $id_admin_actor = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0; 
    $nuevo_rol    = trim($data['rol'] ?? '');
    $nuevo_estado = trim($data['estado'] ?? '');

    if ($id_admin_actor <= 0 || $id_grupo <= 0 || $id_miembro_objetivo <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(["response" => "error", "message" => "Parámetros inválidos. Faltan IDs."]);
        die();
    }

    if ($nuevo_rol === '' && $nuevo_estado === '') {
        http_response_code(400); // Bad Request
        echo json_encode(["response" => "error", "message" => "No se especificó ninguna acción (rol o estado)."]);
        die();
    }

    $result = $database->action(function($database) use ($id_grupo, $id_admin_actor, $id_miembro_objetivo, $nuevo_rol, $nuevo_estado, $INSTANCIA) {
        $rol_admin = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 'ROL', [
            'ID_GRUPO'     => $id_grupo,
            'ID_MIEMBRO'   => $id_admin_actor,
            'ID_INSTANCIA' => $INSTANCIA,
            'ESTADO'       => 'aceptado',
            'ARCHIVADO'    => 0
        ]);

        if (!$rol_admin || $rol_admin !== 'admin') {
            return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos de administrador para realizar esta acción.'];
        }

       
        $miembro_objetivo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 'ID', [
            'ID_GRUPO'     => $id_grupo,
            'ID_MIEMBRO'   => $id_miembro_objetivo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO'    => 0
        ]);
        
        if (!$miembro_objetivo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El miembro que intentas modificar no existe en este grupo.'];
        }
        
        
        if ($id_admin_actor === $id_miembro_objetivo && $nuevo_rol === 'miembro') {
             return ['ok' => false, 'code' => 400, 'msg' => 'No puedes quitarte el rol de administrador a ti mismo.'];
        }

        $update_data = [];
        if ($nuevo_rol !== '') {
            $allowedRoles = ['admin', 'miembro'];
            if (in_array($nuevo_rol, $allowedRoles, true)) {
                $update_data['ROL'] = $nuevo_rol;
            }
        }
        if ($nuevo_estado !== '') {
            $allowedEstados = ['aceptado', 'rechazado', 'pendiente']; // 'pendiente' por si acaso
            if (in_array($nuevo_estado, $allowedEstados, true)) {
                $update_data['ESTADO'] = $nuevo_estado;
            }
        }
        
        if (empty($update_data)) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Valores de rol o estado inválidos.'];
        }
        
        $update_data['USUARIO_ACTUALIZACION'] = $id_admin_actor;

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', $update_data, [
            "ID" => $miembro_objetivo 
        ]);

        if ($nuevo_estado === 'aceptado' && $id_admin_actor !== $id_miembro_objetivo) { 
            
            $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "ID_INSTANCIA"      => $INSTANCIA,
                "ID_USUARIO"        => $id_miembro_objetivo,
                "FROM_USER"         => $id_admin_actor,
                "TIPO"              => 'GROUP_ACCEPT_PRIVATE',
                "ID_SUGGESTION"     => $id_grupo,
                "NUEVA"             => 1,
                "VISTO"             => 0,
                "ARCHIVADO"         => 0,
                "USUARIO_CREACION"  => $id_admin_actor 
            ]);
        }

        return ['ok' => true, 'msg' => 'Miembro actualizado correctamente.'];

    }, true); 


    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        $message = is_array($result) ? ($result['msg'] ?? 'Error al procesar la solicitud') : 'Error al procesar la solicitud';
        
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message"  => $message]);
        die();
    }

    http_response_code(200); 
    echo json_encode([
        "response" => "success",
        "message"  => $result['msg']
    ]);
    
    die();

}, $entidad . "_administrar_miembro_grupo");

// ================== SALIR / CANCELAR / EXPULSAR MIEMBROS  ===========================
$router->map('DELETE', "$entidad/grupos/[i:id_grupo]/miembros/eliminar-miembro/[i:id_miembro_objetivo]", function ($id_grupo, $id_miembro_objetivo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $id_usuario_actor   = isset($_GET['actor_id']) ? (int)$_GET['actor_id'] : 0;
    $id_grupo           = (int)$id_grupo;
    $id_miembro_objetivo= (int)$id_miembro_objetivo;

    if ($id_usuario_actor <= 0 || $id_grupo <= 0 || $id_miembro_objetivo <= 0) {
        http_response_code(400);
        echo json_encode(array("response" => "error", "message" => "Parámetros inválidos. Faltan IDs."));
        die();
    }

    $result = $database->action(function($database) use ($id_grupo, $id_usuario_actor, $id_miembro_objetivo, $INSTANCIA) {

        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR','ARCHIVADO'], [
            'ID' => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
        if (!$grupo) {
            return array('ok' => false, 'code' => 404, 'msg' => 'El grupo no existe.');
        }
        $id_creador_original = (int)$grupo['ID_CREADOR'];
        $actor = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ROL','ESTADO','ARCHIVADO'], [
            'ID_GRUPO' => $id_grupo, 
            'ID_MIEMBRO' => $id_usuario_actor, 
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
        $objetivo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID','ID_MIEMBRO','ROL','ESTADO','ARCHIVADO'], [
            'ID_GRUPO' => $id_grupo, 
            'ID_MIEMBRO' => $id_miembro_objetivo, 
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$objetivo) {
            return array('ok' => true, 'msg' => 'El miembro ya no está en el grupo.');
        }

        $es_auto_borrado = ($id_usuario_actor === $id_miembro_objetivo);
        if ($es_auto_borrado) {
            if ($objetivo['ESTADO'] === 'pendiente') {
                $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
                    ['ARCHIVADO' => 1], 
                    ['ID' => $objetivo['ID']]
                );
                
                $error_info = $database->error();
                if($error_info[2]) {
                    return array('ok' => false, 'code' => 500, 'msg' => 'Error al cancelar la solicitud: ' . $error_info[2]);
                }
                
                return array('ok' => true, 'msg' => 'Solicitud cancelada.');
            }

            if ($objetivo['ESTADO'] === 'aceptado') {
                $conteo = $database->count('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
                    'ID_GRUPO' => $id_grupo,
                    'ESTADO' => 'aceptado',
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ARCHIVADO' => 0
                ]);

                if ((int)$objetivo['ID_MIEMBRO'] === $id_creador_original) {
                    if ($conteo <= 1) {
                        $database->update('TBL_CUSTOM_BLOGUI_GRUPOS', 
                            ['ARCHIVADO' => 1], 
                            ['ID' => $id_grupo, 'ID_INSTANCIA' => $INSTANCIA]
                        );
                        
                        $error_info = $database->error();
                        if($error_info[2]) {
                            return array('ok' => false, 'code' => 500, 'msg' => 'Error al archivar el grupo: ' . $error_info[2]);
                        }
                        
                        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
                            ['ARCHIVADO' => 1], 
                            ['ID' => $objetivo['ID']]
                        );
                        
                        $error_info = $database->error();
                        if($error_info[2]) {
                            return array('ok' => false, 'code' => 500, 'msg' => 'Error al archivar la membresía: ' . $error_info[2]);
                        }
                        
                        return array('ok' => true, 'msg' => 'Has salido del grupo y el grupo ha sido eliminado.');
                    }

                    $nuevo_admin = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID','ID_MIEMBRO','ROL'], [
                        'ID_GRUPO' => $id_grupo,
                        'ID_INSTANCIA' => $INSTANCIA,
                        'ESTADO' => 'aceptado',
                        'ARCHIVADO' => 0,
                        'ID_MIEMBRO[!]' => $id_creador_original,
                        'ROL' => 'admin',
                        'ORDER' => ['FECHA_CREACION' => 'ASC'],
                        'LIMIT' => 1
                    ]);

                    if (!$nuevo_admin) {
                        $nuevo_admin = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID','ID_MIEMBRO','ROL'], [
                            'ID_GRUPO' => $id_grupo,
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ESTADO' => 'aceptado',
                            'ARCHIVADO' => 0,
                            'ID_MIEMBRO[!]' => $id_creador_original,
                            'ORDER' => ['FECHA_CREACION' => 'ASC'],
                            'LIMIT' => 1
                        ]);
                    }

                    if ($nuevo_admin) {
                        $database->update('TBL_CUSTOM_BLOGUI_GRUPOS', 
                            ['ID_CREADOR' => $nuevo_admin['ID_MIEMBRO']], 
                            ['ID' => $id_grupo, 'ID_INSTANCIA' => $INSTANCIA]
                        );
                        
                        $error_info = $database->error();
                        if($error_info[2]) {
                            return array('ok' => false, 'code' => 500, 'msg' => 'Error al transferir la administración: ' . $error_info[2]);
                        }
                        
                        if ($nuevo_admin['ROL'] !== 'admin') {
                            $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
                                ['ROL' => 'admin'], 
                                ['ID' => $nuevo_admin['ID']]
                            );
                            
                            $error_info = $database->error();
                            if($error_info[2]) {
                                return array('ok' => false, 'code' => 500, 'msg' => 'Error al actualizar el rol del nuevo administrador: ' . $error_info[2]);
                            }
                        }
                    }

                    $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
                        ['ARCHIVADO' => 1], 
                        ['ID' => $objetivo['ID']]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2]) {
                        return array('ok' => false, 'code' => 500, 'msg' => 'Error al archivar la membresía: ' . $error_info[2]);
                    }
                    
                    return array('ok' => true, 'msg' => 'Has salido del grupo y se ha asignado un nuevo administrador.');
                }

                if ($conteo <= 1) {
                    return array('ok' => false, 'code' => 403, 'msg' => 'Eres el único miembro del grupo. No puedes dejarlo vacío.');
                }

                $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
                    ['ARCHIVADO' => 1], 
                    ['ID' => $objetivo['ID']]
                );
                
                $error_info = $database->error();
                if($error_info[2]) {
                    return array('ok' => false, 'code' => 500, 'msg' => 'Error al salir del grupo: ' . $error_info[2]);
                }
                
                return array('ok' => true, 'msg' => 'Has salido del grupo.');
            }
        }
        $es_actor_admin = ($actor && $actor['ESTADO'] === 'aceptado' && in_array($actor['ROL'], ['admin', 'creador']));
        if (!$es_actor_admin) {
            return array('ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para expulsar miembros.');
        }
        if ((int)$objetivo['ID_MIEMBRO'] === $id_creador_original) {
             return array('ok' => false, 'code' => 403, 'msg' => 'No puedes expulsar al creador principal del grupo.');
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
            ['ARCHIVADO' => 1], 
            ['ID' => $objetivo['ID']]
        );
        
        $error_info = $database->error();
        if($error_info[2]) {
            return array('ok' => false, 'code' => 500, 'msg' => 'Error al expulsar al miembro: ' . $error_info[2]);
        }
        
        return array('ok' => true, 'msg' => 'Miembro eliminado del grupo.');

    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo = is_array($result) ? ($result['code'] ?? 400) : 400;
        $msg = is_array($result) ? ($result['msg'] ?? 'Error al procesar') : 'Error';
        http_response_code($codigo);
        echo json_encode(array("response" => "error", "message" => $msg));
        die();
    }

    http_response_code(200);
    echo json_encode(array("response" => "success", "message" => $result['msg']));
    die();

}, $entidad . "_eliminar_miembro_grupo");

// ================== ACTUALIZAR ROL DE UN MIEMBRO ===========================
$router->map('PUT', "$entidad/grupos/[i:id_grupo]/miembros/[i:id_miembro_objetivo]/actualizar-rol", function ($id_grupo, $id_miembro_objetivo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $payload = json_decode(file_get_contents("php://input"), true) ?: [];
    $id_actor = isset($payload['actor_id']) ? (int)$payload['actor_id'] : (int)($payload['id_usuario'] ?? 0);
    $nuevo_rol = strtolower(trim($payload['rol'] ?? ''));

    if ($id_actor <= 0 || $id_grupo <= 0 || $id_miembro_objetivo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Parámetros inválidos. Faltan IDs."]);
        die();
    }

    $allowed_roles = ['admin', 'miembro'];
    if (!in_array($nuevo_rol, $allowed_roles, true)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Rol inválido."]);
        die();
    }

    $result = $database->action(function($database) use ($id_actor, $id_grupo, $id_miembro_objetivo, $nuevo_rol, $INSTANCIA) {
        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR'], [
            'ID' => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$grupo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El grupo no existe.'];
        }

        $id_creador = (int)$grupo['ID_CREADOR'];
        $actor = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ROL', 'ESTADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_actor,
            'ID_INSTANCIA' => $INSTANCIA
        ]);

        if (!$actor || $actor['ESTADO'] !== 'aceptado' || !in_array($actor['ROL'], ['admin'], true)) {
            if ($id_actor !== $id_creador) {
                return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para actualizar roles.'];
            }
        }

        $objetivo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID', 'ROL', 'ID_MIEMBRO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_miembro_objetivo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$objetivo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El miembro no existe en este grupo.'];
        }

        $objetivo_es_creador = ((int)$objetivo['ID_MIEMBRO'] === $id_creador);
        $actor_es_creador = ($id_actor === $id_creador);

        if ($objetivo_es_creador && !$actor_es_creador) {
            return ['ok' => false, 'code' => 403, 'msg' => 'No puedes modificar el rol del creador del grupo.'];
        }

        if (!$actor_es_creador && $objetivo['ROL'] === 'admin' && $nuevo_rol !== 'admin') {
            return ['ok' => false, 'code' => 403, 'msg' => 'Solo el creador puede cambiar el rol de otros administradores.'];
        }

        if ($objetivo['ROL'] === $nuevo_rol) {
            return ['ok' => true, 'msg' => 'El rol ya se encuentra actualizado.'];
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            'ROL' => $nuevo_rol,
            'USUARIO_ACTUALIZACION' => $id_actor
        ], [
            'ID' => $objetivo['ID']
        ]);

        return ['ok' => true, 'msg' => 'Rol actualizado correctamente.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        $mensaje = is_array($result) ? ($result['msg'] ?? 'Error al actualizar el rol.') : 'Error al actualizar el rol.';
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message" => $mensaje]);
        die();
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "message" => $result['msg']
    ]);
    die();
}, $entidad . "_actualizar_rol_miembro_grupo");

// ================== ACTUALIZAR PRIVILEGIO DE UN MIEMBRO ===========================
$router->map('PUT', "$entidad/grupos/[i:id_grupo]/miembros/[i:id_miembro_objetivo]/actualizar-privilegio", function ($id_grupo, $id_miembro_objetivo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $payload = json_decode(file_get_contents("php://input"), true) ?: [];
    $id_actor = isset($payload['actor_id']) ? (int)$payload['actor_id'] : (int)($payload['id_usuario'] ?? 0);
    $nuevo_privilegio_raw = trim($payload['privilegio'] ?? '');
    $nuevo_privilegio = ucfirst(strtolower($nuevo_privilegio_raw));

    if ($id_actor <= 0 || $id_grupo <= 0 || $id_miembro_objetivo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Parámetros inválidos. Faltan IDs."]);
        die();
    }

    $allowed_privilegios = ['Lector', 'Comentador', 'Escritor'];
    if (!in_array($nuevo_privilegio, $allowed_privilegios, true)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Privilegio inválido."]);
        die();
    }

    $result = $database->action(function($database) use ($id_actor, $id_grupo, $id_miembro_objetivo, $nuevo_privilegio, $INSTANCIA) {
        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR'], [
            'ID' => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$grupo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El grupo no existe.'];
        }

        $id_creador = (int)$grupo['ID_CREADOR'];
        $actor = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ROL', 'ESTADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_actor,
            'ID_INSTANCIA' => $INSTANCIA
        ]);

        if (!$actor || $actor['ESTADO'] !== 'aceptado' || !in_array($actor['ROL'], ['admin'], true)) {
            if ($id_actor !== $id_creador) {
                return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para actualizar privilegios.'];
            }
        }

        $objetivo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID', 'ROL', 'ESTADO', 'ID_MIEMBRO', 'PRIVILEGIO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_miembro_objetivo,
            'ID_INSTANCIA' => $INSTANCIA
        ]);

        if (!$objetivo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El miembro no existe en este grupo.'];
        }

        if ($objetivo['ESTADO'] !== 'aceptado') {
            return ['ok' => false, 'code' => 400, 'msg' => 'Solo puedes actualizar privilegios de miembros aceptados.'];
        }

        $objetivo_es_creador = ((int)$objetivo['ID_MIEMBRO'] === $id_creador);
        $actor_es_creador = ($id_actor === $id_creador);

        if ($objetivo_es_creador && !$actor_es_creador) {
            return ['ok' => false, 'code' => 403, 'msg' => 'No puedes modificar el privilegio del creador del grupo.'];
        }

        if ($objetivo['PRIVILEGIO'] === $nuevo_privilegio) {
            return ['ok' => true, 'msg' => 'El privilegio ya se encuentra actualizado.'];
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            'PRIVILEGIO' => $nuevo_privilegio,
            'USUARIO_ACTUALIZACION' => $id_actor
        ], [
            'ID' => $objetivo['ID']
        ]);

        return ['ok' => true, 'msg' => 'Privilegio actualizado correctamente.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        $mensaje = is_array($result) ? ($result['msg'] ?? 'Error al actualizar el privilegio.') : 'Error al actualizar el privilegio.';
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message" => $mensaje]);
        die();
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "message" => $result['msg'],
        "data" => [
            "id_grupo" => (int)$id_grupo,
            "id_usuario" => (int)$id_miembro_objetivo,
            "privilegio" => $nuevo_privilegio
        ]
    ]);
    die();
}, $entidad . "_actualizar_privilegio_miembro_grupo");

// ================== EXPULSAR UN MIEMBRO ===========================
$router->map('DELETE', "$entidad/grupos/[i:id_grupo]/miembros/[i:id_miembro_objetivo]/expulsar", function ($id_grupo, $id_miembro_objetivo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $id_actor = isset($_GET['actor_id']) ? (int)$_GET['actor_id'] : 0;

    if ($id_actor <= 0 || $id_grupo <= 0 || $id_miembro_objetivo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Parámetros inválidos. Faltan IDs."]);
        die();
    }

    $result = $database->action(function($database) use ($id_actor, $id_grupo, $id_miembro_objetivo, $INSTANCIA) {
        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR','ARCHIVADO'], [
            'ID' => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$grupo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El grupo no existe.'];
        }

        $id_creador = (int)$grupo['ID_CREADOR'];
        $actor = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ROL', 'ESTADO','ARCHIVADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_actor,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
        $objetivo = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ID', 'ROL', 'ID_MIEMBRO','ARCHIVADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_miembro_objetivo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$objetivo) {
            return ['ok' => true, 'msg' => 'El miembro ya no está en el grupo.'];
        }

        $objetivo_es_creador = ((int)$objetivo['ID_MIEMBRO'] === $id_creador);
        if ($objetivo_es_creador) {
            return ['ok' => false, 'code' => 403, 'msg' => 'No puedes expulsar al creador del grupo.'];
        }

        $actor_es_creador = ($id_actor === $id_creador);
        if (!$actor_es_creador) {
            if (!$actor || $actor['ESTADO'] !== 'aceptado' || $actor['ROL'] !== 'admin') {
                return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para expulsar miembros.'];
            }
            if ($objetivo['ROL'] === 'admin') {
                return ['ok' => false, 'code' => 403, 'msg' => 'Solo el creador puede expulsar a otros administradores.'];
            }
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
            ['ARCHIVADO' => 1], 
            ['ID' => $objetivo['ID']]
        );
        
        $error_info = $database->error();
        if($error_info[2]) {
            return ['ok' => false, 'code' => 500, 'msg' => 'Error al expulsar al miembro: ' . $error_info[2]];
        }
        
        return ['ok' => true, 'msg' => 'Miembro expulsado correctamente.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        $mensaje = is_array($result) ? ($result['msg'] ?? 'Error al expulsar al miembro.') : 'Error al expulsar al miembro.';
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message" => $mensaje]);
        die();
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "message" => $result['msg']
    ]);
    die();
}, $entidad . "_expulsar_miembro_grupo");

// ================== ENDPOINTS PÚBLICOS PARA GANADORES DE CHALLENGES ===========================

/*
 * endpoint: GET /public/blogui/articulo_es_ganador/
 * params: id_articulo
 * output: objeto JSON indicando si el artículo es ganador y sus datos
*/

$router->map('GET', "$entidad/articulo_es_ganador/", function(){
    global $database, $INSTANCIA;

    $id_articulo = isset($_REQUEST["id_articulo"]) ? $_REQUEST["id_articulo"] : null;

    if(!$id_articulo)
    {
        echo json_encode([
            "response" => "error",
            "message" => "El parámetro id_articulo es obligatorio"
        ]);
        return;
    }

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_articulo, &$ganador_data)
    {
        $ganador = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => ["ID_CHALLENGE" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.LUGAR",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PUESTO_NOMBRE",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PREMIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_CHALLENGE",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_BLOGUI",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO(CHALLENGE_TITULO)",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG(CHALLENGE_TAG)",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(ARTICULO_TITULO)"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_BLOGUI" => $id_articulo,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ARCHIVADO" => 0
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

        if($ganador)
        {
            $ganador_data = [
                "es_ganador" => true,
                "CHALLENGE_ID" => $ganador["ID_CHALLENGE"],
                "CHALLENGE_TITULO" => $ganador["CHALLENGE_TITULO"],
                "CHALLENGE_TAG" => $ganador["CHALLENGE_TAG"],
                "LUGAR" => $ganador["LUGAR"],
                "PUESTO_NOMBRE" => $ganador["PUESTO_NOMBRE"],
                "PREMIO" => $ganador["PREMIO"],
                "tag_challenge" => $ganador["CHALLENGE_TAG"]
            ];
        }
        else
        {
            $ganador_data = [
                "es_ganador" => false
            ];
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "data" => $ganador_data
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/articulo_es_ganador/",
                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                    "USUARIO_INCIDENCIA" => null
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
                "title" =>  "No se pudo obtener la información",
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
}, $entidad."_articulo_es_ganador");

/*
 * endpoint: GET /public/blogui/challenge_ganadores/
 * params: id_challenge
 * output: objeto JSON con los ganadores públicos del challenge
*/

$router->map('GET', "$entidad/challenge_ganadores/", function(){
    global $database, $INSTANCIA;

    $id_challenge = isset($_REQUEST["id_challenge"]) ? $_REQUEST["id_challenge"] : null;

    if(!$id_challenge)
    {
        echo json_encode([
            "response" => "error",
            "message" => "El parámetro id_challenge es obligatorio"
        ]);
        return;
    }

    try {
        $ganadores = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.LUGAR",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PUESTO_NOMBRE",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PREMIO",
                "TBL_CUSTOM_BLOGUI_USUARIOS.ID(USUARIO_ID)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(USUARIO_USERNAME)",
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID(BLOGUI_ID)",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(BLOGUI_TITULO)"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_CHALLENGE" => $id_challenge,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ARCHIVADO" => 0
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.LUGAR" => "ASC"]
            ]
        );

        $response = [
            "response" => "success",
            "data" => $ganadores
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Error al obtener ganadores: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
}, $entidad."_challenge_ganadores_publico");



// ================== ACTUALIZAR DATOS DE UN GRUPO ===========================
$router->map('PUT', "$entidad/grupos/actualizar-detalles/[i:id_grupo]", function ($id_grupo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');


    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];
    $id_admin_actor = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;

    $nombre_proporcionado       = array_key_exists('nombre', $data);
    $descripcion_proporcionada  = array_key_exists('descripcion', $data);
    $banner_proporcionado       = array_key_exists('banner_url', $data);
    $privacidad_proporcionada   = array_key_exists('privacidad', $data);
    $categoria_proporcionada    = array_key_exists('id_categoria', $data);
    $privilegios_proporcionados = array_key_exists('privilegios', $data);

    $nombre      = $nombre_proporcionado ? trim((string)$data['nombre']) : null;
    $descripcion = $descripcion_proporcionada ? trim((string)$data['descripcion']) : null;
    $banner_url  = $banner_proporcionado ? trim((string)$data['banner_url']) : null;
    $privacidad  = $privacidad_proporcionada ? strtolower(trim((string)$data['privacidad'])) : null;
    $id_categoria = $categoria_proporcionada ? (int)$data['id_categoria'] : null;
    $privilegios = $privilegios_proporcionados ? trim((string)$data['privilegios']) : null;


    if ($id_admin_actor <= 0 || $id_grupo <= 0) {
        http_response_code(400); 
        echo json_encode(["response" => "error", "message" => "Parámetros inválidos. Faltan IDs."]);
        die();
    }


    $updatePayload = [];

    if ($nombre_proporcionado) {
        if ($nombre === '') {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "El nombre del grupo es obligatorio."]);
            die();
        }
        $updatePayload['NOMBRE'] = $nombre;
    }

    if ($descripcion_proporcionada) {
        if ($descripcion === '') {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "La descripción del grupo es obligatoria."]);
            die();
        }
        $updatePayload['DESCRIPCION'] = $descripcion;
    }

    if ($banner_proporcionado) {
        $updatePayload['BANNER_URL'] = $banner_url !== '' ? $banner_url : null;
    }

    if ($privacidad_proporcionada) {
        $allowedPrivacidad = ['publico','privado'];
        if (!in_array($privacidad, $allowedPrivacidad, true)) {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "Valor de privacidad inválido."]);
            die();
        }
        $updatePayload['PRIVACIDAD'] = $privacidad;
    }

    if ($categoria_proporcionada) {
        if ($id_categoria <= 0) {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "Selecciona una categoría válida."]);
            die();
        }
        $updatePayload['ID_CATEGORIA'] = $id_categoria;
    }

    if ($privilegios_proporcionados) {
        $allowedPrivilegios = ['Lector','Comentador','Escritor'];
        if ($privilegios === '' || !in_array($privilegios, $allowedPrivilegios, true)) {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "Selecciona privilegios iniciales válidos."]);
            die();
        }
        $updatePayload['PRIVILEGIOS'] = $privilegios;
    }

    if (empty($updatePayload)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "No se enviaron datos para actualizar."]);
        die();
    }


    $result = $database->action(function($database) use ($id_grupo, $id_admin_actor, $INSTANCIA, $updatePayload) {
        $grupoActual = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', [
            'ID',
            'ID_CREADOR'
        ], [
            'ID'           => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        if (!$grupoActual) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El grupo no existe.'];
        }

        $esCreador = (int)$grupoActual['ID_CREADOR'] === $id_admin_actor;

        if (!$esCreador) {
            $rol_admin = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 'ROL', [
                'ID_GRUPO'     => $id_grupo,
                'ID_MIEMBRO'   => $id_admin_actor,
                'ID_INSTANCIA' => $INSTANCIA,
                'ESTADO'       => 'aceptado'
            ]);

            $rolNormalizado = strtolower((string)$rol_admin);
            if (!$rol_admin || !in_array($rolNormalizado, ['admin', 'administrador'], true)) {
                return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para editar este grupo.'];
            }
        }

        $update_data = $updatePayload;
        $update_data['USUARIO_ACTUALIZACION'] = $id_admin_actor;

        $update_result = $database->update('TBL_CUSTOM_BLOGUI_GRUPOS', $update_data, [
            "ID"          => $id_grupo,
            "ID_INSTANCIA"=> $INSTANCIA 
        ]);

        if ($update_result === false) {
            return ['ok' => false, 'code' => 500, 'msg' => 'No se pudo actualizar el grupo.'];
        }

        $grupoActualizado = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', [
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA (CAT)" => ["ID_CATEGORIA" => "ID"]
        ], [
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID (id_grupo)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_CREADOR (id_creador)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_CATEGORIA (id_categoria)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.NOMBRE (nombre_grupo)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.DESCRIPCION (descripcion)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.BANNER_URL (banner_url)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.PRIVACIDAD (privacidad)",
            "TBL_CUSTOM_BLOGUI_GRUPOS.PRIVILEGIOS (privilegios)",
            "CAT.NOMBRE (categoria_nombre)"
        ], [
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID" => $id_grupo,
            "TBL_CUSTOM_BLOGUI_GRUPOS.ID_INSTANCIA" => $INSTANCIA 
        ]);

        $mensaje = ($update_result instanceof \PDOStatement && $update_result->rowCount() > 0)
            ? 'Grupo actualizado correctamente.'
            : 'No se detectaron cambios en los datos.';

        return ['ok' => true, 'msg' => $mensaje, 'grupo' => $grupoActualizado];

    }, true); 

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $codigo_error = is_array($result) ? ($result['code'] ?? 400) : 400;
        $message = is_array($result) ? ($result['msg'] ?? 'Error al procesar la solicitud') : 'Error al procesar la solicitud';
        
        http_response_code($codigo_error);
        echo json_encode(["response" => "error", "message"  => $message]);
        die();
    }

    
    http_response_code(200); 
    echo json_encode([
        "response" => "success",
        "message"  => $result['msg'],
        "data"     => isset($result['grupo']) && is_array($result['grupo']) ? ['grupo' => $result['grupo']] : null
    ]);
    
    die();

}, $entidad . "_editar_grupo");


// ================== ELIMINAR (ARCHIVAR) UN GRUPO COMPLETO ===========================
$router->map('DELETE', "$entidad/grupos/eliminar-grupo/[i:id_grupo]", function ($id_grupo): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];

    $id_usuario_actor = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;

    if ($id_usuario_actor <= 0 || $id_grupo <= 0) {
        http_response_code(400);
        print_r(json_encode([
            "success" => false,
            "message" => "Parámetros inválidos. Faltan IDs."
        ]));
        die();
    }

    $result = $database->action(function($database) use ($id_grupo, $id_usuario_actor, $INSTANCIA) {

        $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR', 'ARCHIVADO'], [
            'ID'           => $id_grupo,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO'    => 0
        ]);

        if (!$grupo) {
            return ['ok' => false, 'code' => 404, 'msg' => 'El grupo no existe o no pertenece a esta instancia.'];
        }
        
        $id_creador_grupo = (int)$grupo['ID_CREADOR']; 
        $es_creador = ($id_creador_grupo === $id_usuario_actor);
        
        $miembro_usuario = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', ['ROL', 'ESTADO'], [
            'ID_GRUPO' => $id_grupo,
            'ID_MIEMBRO' => $id_usuario_actor,
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);
        
        $es_admin = ($miembro_usuario && $miembro_usuario['ROL'] === 'admin');
        
        $conteo_miembros = $database->count('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            'ID_GRUPO' => $id_grupo,
            'ESTADO' => 'aceptado',
            'ID_INSTANCIA' => $INSTANCIA,
            'ARCHIVADO' => 0
        ]);

        $es_ultimo_miembro = false;
        if ($conteo_miembros <= 1) {
            $ultimo_miembro_id = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 'ID_MIEMBRO', [
                'ID_GRUPO' => $id_grupo,
                'ESTADO' => 'aceptado',
                'ID_INSTANCIA' => $INSTANCIA,
                'ID_MIEMBRO' => $id_usuario_actor,
                'ARCHIVADO' => 0
            ]);
            if ($ultimo_miembro_id) {
                $es_ultimo_miembro = true;
            }
        }
        
        if (!$es_creador && !$es_admin && !$es_ultimo_miembro) {
            return ['ok' => false, 'code' => 403, 'msg' => 'No tienes permisos para eliminar este grupo. Solo el creador, un administrador o el último miembro pueden hacerlo.'];
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', 
            ['ARCHIVADO' => 1], 
            [
                'ID_GRUPO' => $id_grupo,
                'ID_INSTANCIA' => $INSTANCIA
            ]
        );

        $error_info = $database->error();
        if($error_info[2]) {
            return ['ok' => false, 'code' => 500, 'msg' => 'Error al archivar los miembros del grupo: ' . $error_info[2]];
        }

        $database->update('TBL_CUSTOM_BLOGUI_GRUPOS', 
            ['ARCHIVADO' => 1], 
            [
                'ID' => $id_grupo,
                'ID_INSTANCIA' => $INSTANCIA
            ]
        );

        $error_info = $database->error();
        if($error_info[2]) {
            return ['ok' => false, 'code' => 500, 'msg' => 'Error al archivar el grupo: ' . $error_info[2]];
        }

        return ['ok' => true, 'msg' => 'Grupo eliminado correctamente.'];

    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        http_response_code($result['code'] ?? 400);
        print_r(json_encode([
            "response" => "error",
            "message"  => $result['msg'] ?? "Error al procesar la solicitud"
        ]));
        die();
    }

    http_response_code(200);
    print_r(json_encode([
        "response" => "success",
        "message"  => "Grupo eliminado correctamente"
    ]));
    die();
}, $entidad . "_eliminar_grupo");

// ================== COMPARTIR ARTÍCULO EXISTENTE EN UN GRUPO ===========================
$router->map('POST', "$entidad/grupos-publicaciones/compartir", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json = file_get_contents("php://input");
    $data = json_decode($json, true) ?: [];

    $id_grupo    = isset($data['id_grupo']) ? (int)$data['id_grupo'] : 0;
    $id_articulo = isset($data['id_articulo']) ? (int)$data['id_articulo'] : 0;
    $id_usuario  = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;

    if ($id_grupo <= 0 || $id_articulo <= 0 || $id_usuario <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message"  => "Parámetros inválidos."]);
        die();
    }

    $miembro = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
        "[>]TBL_CUSTOM_BLOGUI_GRUPOS" => ["ID_GRUPO" => "ID"]
    ], [
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ROL',
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ESTADO',
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.PRIVILEGIO(priv_miembro)',
        'TBL_CUSTOM_BLOGUI_GRUPOS.PRIVILEGIOS(priv_grupo_default)'
    ], [
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_GRUPO"     => $id_grupo,
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_MIEMBRO"   => $id_usuario,
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ARCHIVADO"    => 0,
        "TBL_CUSTOM_BLOGUI_GRUPOS.ARCHIVADO"            => 0
    ]);

    if (!$miembro || $miembro['ESTADO'] !== 'aceptado') {
        http_response_code(403);
        echo json_encode(["response" => "error", "message"  => "No eres miembro de este grupo."]);
        die();
    }

    // Lógica: Si NO es admin, verificamos privilegios
    if (!in_array($miembro['ROL'], ['admin', 'creador'])) {
        // Usamos el privilegio del miembro, si está vacío, usamos el default del grupo
        $privilegioActual = !empty($miembro['priv_miembro']) ? $miembro['priv_miembro'] : $miembro['priv_grupo_default'];
        
        // Solo 'Escritor' puede compartir
        if ($privilegioActual !== 'Escritor') {
            http_response_code(403);
            echo json_encode(["response" => "error", "message"  => "Tu nivel de privilegio ($privilegioActual) no permite compartir contenido."]);
            die();
        }
    }

    $articulo = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", ["ID", "ARCHIVADO"], ["ID" => $id_articulo]);

    if (!$articulo || (isset($articulo['ARCHIVADO']) && (int)$articulo['ARCHIVADO'] === 1)) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message"  => "El artículo no existe."]);
        die();
    }

    // Evitar duplicados
    $yaExiste = $database->has("TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_GRUPO"     => $id_grupo,
        "ID_ARTICULO"  => $id_articulo
    ]); // Quitamos ID_AUTOR para que nadie pueda repetir el mismo artículo en el grupo

    if ($yaExiste) {
        http_response_code(409);
        echo json_encode(["response" => "error", "message"  => "Este artículo ya está en el grupo."]);
        die();
    }

    // Insertar
    $database->insert("TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES", [
        "ID_INSTANCIA"      => $INSTANCIA,
        "ID_ARTICULO"       => $id_articulo,
        "ID_GRUPO"          => $id_grupo,
        "ID_AUTOR"          => $id_usuario,
        "PRIVACIDAD"        => 'oculto',
        "FECHA_PUBLICACION" => $database->raw("CURRENT_TIMESTAMP"),
        "USUARIO_CREACION"  => (string)$id_usuario
    ]);

    if ($database->error()[1] > 0) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message"  => "Error en base de datos."]);
        die();
    }

    echo json_encode(["response" => "success", "message"  => "Artículo compartido.", "data" => ["id" => $database->id()]]);
    die();
}, $entidad . "_grupos_publicaciones_compartir");

// ================== CREAR NUEVO ARTÍCULO DESDE UN GRUPO ===========================
$router->map('POST', "$entidad/grupos-publicaciones/crear-desde-grupo", function (): never {
    global $database, $INSTANCIA, $articulo_blogui, $response, $blogui_id_grupo_actual;

    header('Content-Type: application/json; charset=utf-8');
    $json = file_get_contents("php://input");
    $articulo_blogui = json_decode($json);
    $isAutoSave = isset($articulo_blogui->status) && $articulo_blogui->status === 0;
    if (!$isAutoSave) {
        if (empty($articulo_blogui->titulo) || empty($articulo_blogui->descripcion)) {
             echo json_encode(["response" => "error", "message" => "Faltan datos obligatorios"]); die();
        }
    } else {
        if (!isset($articulo_blogui->titulo)) $articulo_blogui->titulo = null;
        if (!isset($articulo_blogui->descripcion)) $articulo_blogui->descripcion = null;
    }

    $id_grupo = isset($articulo_blogui->id_grupo) ? (int)$articulo_blogui->id_grupo : 0;
    $id_autor = isset($articulo_blogui->author) ? (int)$articulo_blogui->author : 0;

    if ($id_grupo <= 0 || $id_autor <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Datos de grupo o autor inválidos."]); die();
    }

    $miembro = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
        "[>]TBL_CUSTOM_BLOGUI_GRUPOS" => ["ID_GRUPO" => "ID"]
    ], [
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ROL',
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ESTADO',
        'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.PRIVILEGIO(priv_miembro)',
        'TBL_CUSTOM_BLOGUI_GRUPOS.PRIVILEGIOS(priv_grupo_default)'
    ], [
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_GRUPO"     => $id_grupo,
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_MIEMBRO"   => $id_autor,
        "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_INSTANCIA" => $INSTANCIA
    ]);

    if (!$miembro || $miembro['ESTADO'] !== 'aceptado') {
        http_response_code(403);
        echo json_encode(["response" => "error", "message" => "No tienes permiso (no eres miembro)."]); die();
    }

    if (!in_array($miembro['ROL'], ['admin', 'creador'])) {
        $privilegioActual = !empty($miembro['priv_miembro']) ? $miembro['priv_miembro'] : $miembro['priv_grupo_default'];
        if ($privilegioActual !== 'Escritor') {
            http_response_code(403);
            echo json_encode(["response" => "error", "message" => "Solo los Escritores pueden crear publicaciones."]); die();
        }
    }


    $blogui_id_grupo_actual = $id_grupo;
    $articulo_blogui->privacidad = 3; 
    $database->action('bloguiCrearArticuloAction'); // Tu función global existente
    if(empty($response)) $response = ["response" => "success", "message" => "Procesado"];
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();

}, $entidad . "_grupos_publicaciones_crear_desde_grupo");

// ================== LISTAR PUBLICACIONES DE UN GRUPO (VERSIÓN ESTABLE) ===========================
$router->map('GET', "$entidad/grupos-publicaciones/listar", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $id_grupo   = isset($_GET['id_grupo']) ? (int)$_GET['id_grupo'] : 0;
    $id_usuario = isset($_GET['id_usuario']) ? (int)$_GET['id_usuario'] : 0;

    if ($id_grupo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Falta id_grupo."]);
        die();
    }

    $grupo_existe = $database->has('TBL_CUSTOM_BLOGUI_GRUPOS', [
        'ID' => $id_grupo,
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    if (!$grupo_existe) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "El grupo no existe o ha sido eliminado."]);
        die();
    }
    
    $mis_amigos = [];
    if ($id_usuario > 0) {
        $mis_amigos = $database->select("TBL_CUSTOM_BLOGUI_FOLLOW", "ID_FOLLOW", ["ID_USUARIO" => $id_usuario]);
        if (!$mis_amigos) $mis_amigos = [];
    }

    $sql = "
        SELECT 
            GP.ID_GRUPO,
            GP.ID_ARTICULO,
            MAX(GP.FECHA_PUBLICACION) as ultima_interaccion,
            
            A.TITULO,
            A.DESCRIPCION,
            A.CONTENIDO,
            A.AUTHOR as id_autor_articulo,
            
            U_ART.NOMBRE as nombre_autor_art,
            U_ART.USUARIO as usuario_autor_art,
            U_ART.FOTO_PERFIL as foto_autor_art,
            U_ART.VERIFICADO as verificado_art,
            
            GROUP_CONCAT(DISTINCT GP.ID_AUTOR) as ids_compartidores,
            COUNT(DISTINCT GP.ID_AUTOR) as total_compartidos,
            
            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_LIKE L 
             WHERE L.ID_ARTICULO = GP.ID_ARTICULO AND L.ID_GRUPO = GP.ID_GRUPO AND L.ARCHIVADO = 0) as likes_hilo,
            
            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_LIKE L 
             WHERE L.ID_ARTICULO = GP.ID_ARTICULO 
               AND L.ID_GRUPO = GP.ID_GRUPO 
               AND L.ID_USUARIO = :usuario
               AND L.ARCHIVADO = 0) as ya_di_like,
             
            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_COMENTARIO C 
             WHERE C.ID_ARTICULO = GP.ID_ARTICULO AND C.ID_GRUPO = GP.ID_GRUPO) as comentarios_hilo,
             
            C.NOMBRE as nombre_categoria,
            CL.VALOR_HEX as color_hex

        FROM TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES GP
        INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO A ON GP.ID_ARTICULO = A.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS U_ART ON A.AUTHOR = U_ART.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_CATEGORIA C ON A.ID_CATEGORIA = C.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO_COLOR CL ON A.ID_COLOR = CL.ID

        WHERE 
            GP.ID_INSTANCIA = :instancia
            AND GP.ID_GRUPO = :id_grupo
            AND A.STATUS = 1 
            AND A.ARCHIVADO = 0
        
        GROUP BY GP.ID_ARTICULO
        ORDER BY ultima_interaccion DESC
        LIMIT 50
    ";

    try {
        $stmt = $database->pdo->prepare($sql);
        $stmt->execute([':instancia' => $INSTANCIA, ':id_grupo' => $id_grupo, ':usuario' => $id_usuario]);
        $raw_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $feed_procesado = [];

        foreach ($raw_posts as $post) {
            $compartidores = array_unique(explode(',', $post['ids_compartidores']));
            $amigos_en_hilo = array_intersect($compartidores, $mis_amigos);
            $cnt_amigos = count($amigos_en_hilo);
            $cnt_total = (int)$post['total_compartidos'];

            $header_type = 'NORMAL'; 
            $header_data = [];

            if ($cnt_amigos == 1) {
                $header_type = 'AMIGO_UNICO';
                $header_data = ['id_amigo' => reset($amigos_en_hilo)]; 
            } elseif ($cnt_amigos >= 2) {
                $header_type = 'VARIOS_AMIGOS';
                $header_data = ['ids_amigos' => array_values($amigos_en_hilo), 'total' => $cnt_amigos];
            } elseif ($cnt_total > 1) {
                $header_type = 'POPULAR';
                $header_data = ['total' => $cnt_total];
            }

            $feed_procesado[] = [
                'id_articulo' => $post['ID_ARTICULO'],
                'titulo' => $post['TITULO'],
                'contenido' => $post['CONTENIDO'] ?? $post['DESCRIPCION'],
                'fecha_publicacion' => $post['ultima_interaccion'],
                'likes' => (int)$post['likes_hilo'],
                'ya_di_like' => (int)$post['ya_di_like'],
                'comentarios' => (int)$post['comentarios_hilo'],
                'grupo_origen' => [ 'id' => $id_grupo, 'nombre' => '' ], 
                'author' => [
                    'id' => $post['id_autor_articulo'],
                    'nombre' => $post['nombre_autor_art'],
                    'usuario' => $post['usuario_autor_art'],
                    'fotoPerfil' => $post['foto_autor_art'],
                    'verificado' => $post['verificado_art'] == 1
                ],
                'categoria' => [ 'nombre_categoria' => $post['nombre_categoria'] ],
                'header_info' => [
                    'type' => $header_type,
                    'data' => $header_data
                ]
            ];
        }

        http_response_code(200);
        echo json_encode(["response" => "success", "data" => $feed_procesado]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message" => $e->getMessage()]);
    }
    die();

}, $entidad . "_grupos_publicaciones_listar");

// ================== FEED GLOBAL GRUPPOS (LÓGICA SOCIAL CORREGIDA) ===========================
$router->map('GET', "$entidad/grupos-publicaciones/feed-mis-grupos", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $id_usuario = isset($_GET['id_usuario']) ? (int)$_GET['id_usuario'] : 0;

    if ($id_usuario <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Falta ID usuario."]);
        die();
    }

    $mis_amigos = $database->select("TBL_CUSTOM_BLOGUI_FOLLOW", "ID_FOLLOW", [
        "ID_USUARIO" => $id_usuario
    ]);
    if (!$mis_amigos) $mis_amigos = [];

    // --- LA CONSULTA SQL SE QUEDA EXACTAMENTE IGUAL ---
    $sql = "
        SELECT 
            GP.ID_GRUPO,
            GP.ID_ARTICULO,
            MAX(GP.FECHA_PUBLICACION) as ultima_interaccion,
            
            G.NOMBRE as nombre_grupo,
            G.PRIVACIDAD as privacidad_grupo,
            
            A.TITULO,
            A.DESCRIPCION,
            A.CONTENIDO,
            A.AUTHOR as id_autor_articulo,
            
            U_ART.NOMBRE as nombre_autor_art,
            U_ART.USUARIO as usuario_autor_art,
            U_ART.FOTO_PERFIL as foto_autor_art,
            U_ART.VERIFICADO as verificado_art,
            
            GROUP_CONCAT(DISTINCT GP.ID_AUTOR) as ids_compartidores,
            COUNT(DISTINCT GP.ID_AUTOR) as total_compartidos,
            
            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_LIKE L 
             WHERE L.ID_ARTICULO = GP.ID_ARTICULO AND L.ID_GRUPO = GP.ID_GRUPO AND L.ARCHIVADO = 0) as likes_hilo,

            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_LIKE L 
             WHERE L.ID_ARTICULO = GP.ID_ARTICULO 
               AND L.ID_GRUPO = GP.ID_GRUPO 
               AND L.ID_USUARIO = :usuario
               AND L.ARCHIVADO = 0) as ya_di_like,

             
            (SELECT COUNT(*) FROM TBL_CUSTOM_BLOGUI_COMENTARIO C 
             WHERE C.ID_ARTICULO = GP.ID_ARTICULO AND C.ID_GRUPO = GP.ID_GRUPO) as comentarios_hilo,
             
            C.NOMBRE as nombre_categoria,
            CL.VALOR_HEX as color_hex,

            CASE 
                WHEN G.ID_CREADOR = :usuario THEN 'Creador'
                ELSE COALESCE(
                    (SELECT ROL FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS 
                     WHERE ID_GRUPO = G.ID AND ID_MIEMBRO = :usuario AND ESTADO = 'aceptado' AND ARCHIVADO = 0
                     LIMIT 1),
                    'Miembro'
                )
            END as mi_rol,

            CASE 
                WHEN G.ID_CREADOR = :usuario THEN 'Escritor'
                ELSE COALESCE(
                    (SELECT PRIVILEGIO FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS 
                     WHERE ID_GRUPO = G.ID AND ID_MIEMBRO = :usuario AND ESTADO = 'aceptado' AND ARCHIVADO = 0
                     LIMIT 1),
                    'Lector'
                )
            END as mi_privilegio

        FROM TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES GP
        INNER JOIN TBL_CUSTOM_BLOGUI_GRUPOS G ON GP.ID_GRUPO = G.ID
        INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO A ON GP.ID_ARTICULO = A.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS U_ART ON A.AUTHOR = U_ART.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_CATEGORIA C ON A.ID_CATEGORIA = C.ID
        LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO_COLOR CL ON A.ID_COLOR = CL.ID

        WHERE 
            GP.ID_INSTANCIA = :instancia
            AND A.STATUS = 1 
            AND A.ARCHIVADO = 0
            AND G.ARCHIVADO = 0
            AND (
                G.ID_CREADOR = :usuario
                OR EXISTS (
                    SELECT 1 FROM TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS GM 
                    WHERE GM.ID_GRUPO = G.ID AND GM.ID_MIEMBRO = :usuario AND GM.ESTADO = 'aceptado' AND GM.ARCHIVADO = 0
                )
            )
        
        GROUP BY GP.ID_GRUPO, GP.ID_ARTICULO
        ORDER BY ultima_interaccion DESC
        LIMIT 50
    ";

    try {
        $stmt = $database->pdo->prepare($sql);
        $stmt->execute([':instancia' => $INSTANCIA, ':usuario' => $id_usuario]);
        $raw_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $feed_procesado = [];
        foreach ($raw_posts as $post) {

            $compartidores = array_unique(explode(',', $post['ids_compartidores']));

            $amigos_en_hilo = array_intersect($compartidores, $mis_amigos);
            
            $cnt_amigos = count($amigos_en_hilo);
            $cnt_total = (int)$post['total_compartidos'];
            
            $header_type = 'NORMAL'; 
            $header_data = [];
            if ($cnt_total >= 4) { 
                $header_type = 'POPULAR';
                $header_data = ['total' => $cnt_total];
            }

            elseif ($cnt_amigos >= 2) {
                $header_type = 'VARIOS_AMIGOS';
                $header_data = ['ids_amigos' => array_values($amigos_en_hilo), 'total' => $cnt_amigos];
            } 

            elseif ($cnt_amigos == 1) {
                $id_target = reset($amigos_en_hilo);
                $datos_user = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["NOMBRE", "USUARIO", "FOTO_PERFIL"], ["ID" => $id_target]);
                $nombre_mostrar = !empty($datos_user['NOMBRE']) ? $datos_user['NOMBRE'] : $datos_user['USUARIO'];
                
                $header_type = 'AMIGO_UNICO';
                $header_data = [
                    'nombre_amigo' => $nombre_mostrar, 
                    'foto_amigo' => $datos_user['FOTO_PERFIL']
                ];
            }

            elseif ($cnt_total == 1) {
                $id_target = $compartidores[0];
                $datos_user = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["NOMBRE", "USUARIO", "FOTO_PERFIL"], ["ID" => $id_target]);
                $nombre_mostrar = !empty($datos_user['NOMBRE']) ? $datos_user['NOMBRE'] : $datos_user['USUARIO'];

                $header_type = 'AMIGO_UNICO'; // Reusamos el diseño
                $header_data = [
                    'nombre_amigo' => $nombre_mostrar, 
                    'foto_amigo' => $datos_user['FOTO_PERFIL']
                ];
            }

            $feed_procesado[] = [
                'id_articulo' => $post['ID_ARTICULO'],
                'titulo' => $post['TITULO'],
                'contenido' => $post['CONTENIDO'] ?? $post['DESCRIPCION'],
                'fecha_publicacion' => $post['ultima_interaccion'], 
                'likes' => (int)$post['likes_hilo'],
                'ya_di_like' => (int)$post['ya_di_like'],
                'comentarios' => (int)$post['comentarios_hilo'],
                'grupo_origen' => [
                    'id' => $post['ID_GRUPO'],
                    'nombre' => $post['nombre_grupo'],
                    'mi_rol' => $post['mi_rol'] ?? 'Miembro',
                    'mi_privilegio' => $post['mi_privilegio'] ?? 'Lector'
                ],
                'author' => [
                    'id' => $post['id_autor_articulo'],
                    'nombre' => $post['nombre_autor_art'],
                    'usuario' => $post['usuario_autor_art'],
                    'fotoPerfil' => $post['foto_autor_art'],
                    'verificado' => $post['verificado_art'] == 1
                ],
                'categoria' => [
                    'nombre_categoria' => $post['nombre_categoria']
                ],
                'header_info' => [
                    'type' => $header_type,
                    'data' => $header_data
                ],
                'color_hex' => $post['color_hex']
            ];
        }

        http_response_code(200);
        echo json_encode(["response" => "success", "data" => $feed_procesado]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message" => $e->getMessage()]);
    }
    die();

}, $entidad . "_grupos_feed_global");

// ================== OBTENER USUARIOS QUE COMPARTIERON (CORREGIDO) ===========================
$router->map('GET', "$entidad/grupos-publicaciones/obtener-compartidores", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');
    $id_grupo    = isset($_GET['id_grupo']) ? (int)$_GET['id_grupo'] : 0;
    $id_articulo = isset($_GET['id_articulo']) ? (int)$_GET['id_articulo'] : 0;

    if ($id_grupo <= 0 || $id_articulo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Faltan parámetros."]);
        die();
    }

    // Traemos usuario, foto y fecha de quienes compartieron
    $usuarios = $database->select("TBL_CUSTOM_BLOGUI_GRUPO_PUBLICACIONES (GP)", [
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS (U)" => ["GP.ID_AUTOR" => "ID"]
    ], [
        "U.NOMBRE",
        "U.USUARIO",
        "U.FOTO_PERFIL",
        "GP.FECHA_PUBLICACION"
    ], [
        "GP.ID_GRUPO" => $id_grupo,
        "GP.ID_ARTICULO" => $id_articulo,
        "GP.ID_INSTANCIA" => $INSTANCIA,
        "ORDER" => ["GP.FECHA_PUBLICACION" => "DESC"]
    ]);

    http_response_code(200);
    echo json_encode([
        "response" => "success", 
        "data" => $usuarios ?: []
    ]);
    die();

}, $entidad . "_grupos_obtener_compartidores");

// ================== DAR LIKE A PUBLICACIÓN DE GRUPO ===========================
$router->map('POST', "$entidad/grupos-publicaciones/like", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');
    $json = file_get_contents("php://input");
    $data = json_decode($json, true) ?: [];

    $id_articulo = isset($data['id_articulo']) ? (int)$data['id_articulo'] : 0;
    $id_grupo    = isset($data['id_grupo']) ? (int)$data['id_grupo'] : 0;
    $id_usuario  = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;

    if ($id_articulo <= 0 || $id_usuario <= 0 || $id_grupo <= 0) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Faltan datos."]); die();
    }

    $esMiembro = $database->has('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
        "ID_GRUPO"     => $id_grupo,
        "ID_MIEMBRO"   => $id_usuario,
        "ID_INSTANCIA" => $INSTANCIA,
        "ESTADO"       => 'aceptado'
    ]);

    if (!$esMiembro) {
        http_response_code(403);
        echo json_encode(["response" => "error", "message" => "Debes unirte al grupo para dar like."]);
        die();
    }

    $likeExistente = $database->get("TBL_CUSTOM_BLOGUI_LIKE", ["ID", "ARCHIVADO"], [
        "ID_ARTICULO" => $id_articulo,
        "ID_USUARIO"  => $id_usuario,
        "ID_GRUPO"    => $id_grupo
    ]);

    if ($likeExistente && !empty($likeExistente)) {
        $id_like = isset($likeExistente["ID"]) ? (int)$likeExistente["ID"] : 0;
        $esta_archivado = isset($likeExistente["ARCHIVADO"]) ? (int)$likeExistente["ARCHIVADO"] : 0;

        if ($esta_archivado == 1) {
            $database->update("TBL_CUSTOM_BLOGUI_LIKE", [
                "ARCHIVADO" => 0
            ], [
                "ID" => $id_like
            ]);
            $accion = "added";
        } else {
            $database->update("TBL_CUSTOM_BLOGUI_LIKE", [
                "ARCHIVADO" => 1
            ], [
                "ID" => $id_like
            ]);
            $accion = "removed";
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            http_response_code(500);
            echo json_encode(["response" => "error", "message" => "Error al actualizar el like: " . $error_info[2]]);
            die();
        }
    } else {
        $database->insert("TBL_CUSTOM_BLOGUI_LIKE", [
            "ID_ARTICULO"  => $id_articulo,
            "ID_USUARIO"   => $id_usuario,
            "ID_GRUPO"     => $id_grupo, 
            "ARCHIVADO"    => 0
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            http_response_code(500);
            echo json_encode(["response" => "error", "message" => "Error al guardar el like: " . $error_info[2]]);
            die();
        }

        $id_like_nuevo = (int)$database->id();
        if ($id_like_nuevo <= 0) {
            http_response_code(500);
            echo json_encode(["response" => "error", "message" => "No se pudo crear el registro de like."]);
            die();
        }

        $accion = "added";
    }

    echo json_encode(["response" => "success", "action" => $accion]);
    die();

}, $entidad . "_grupos_toggle_like");

// ================== COMENTAR EN PUBLICACIÓN DE GRUPO ===========================
$router->map('POST', "$entidad/grupos-publicaciones/comentar", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');
    $json = file_get_contents("php://input");
    $data = json_decode($json, true) ?: [];

    $id_articulo = isset($data['id_articulo']) ? (int)$data['id_articulo'] : 0;
    $id_grupo    = isset($data['id_grupo']) ? (int)$data['id_grupo'] : 0;
    $author      = isset($data['author']) ? (int)$data['author'] : 0;
    $contenido   = isset($data['contenido']) ? trim($data['contenido']) : '';

    if ($id_articulo <= 0 || $id_grupo <= 0 || $author <= 0 || empty($contenido)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Datos incompletos."]);
        die();
    }

    $grupo = $database->get('TBL_CUSTOM_BLOGUI_GRUPOS', ['ID_CREADOR', 'ARCHIVADO'], [
        'ID' => $id_grupo,
        'ID_INSTANCIA' => $INSTANCIA,
        'ARCHIVADO' => 0
    ]);

    if (!$grupo) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "El grupo no existe o ha sido archivado."]);
        die();
    }

    $es_creador = ((int)$grupo['ID_CREADOR'] === $author);

    if (!$es_creador) {
        $miembro = $database->get('TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS', [
            "[>]TBL_CUSTOM_BLOGUI_GRUPOS" => ["ID_GRUPO" => "ID"]
        ], [
            'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ROL',
            'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ESTADO',
            'TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.PRIVILEGIO(priv_miembro)',
            'TBL_CUSTOM_BLOGUI_GRUPOS.PRIVILEGIOS(priv_grupo_default)'
        ], [
            "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_GRUPO"     => $id_grupo,
            "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_MIEMBRO"   => $author,
            "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_BLOGUI_GRUPO_MIEMBROS.ARCHIVADO"    => 0,
            "TBL_CUSTOM_BLOGUI_GRUPOS.ARCHIVADO"            => 0
        ]);

        if (!$miembro || $miembro['ESTADO'] !== 'aceptado') {
            http_response_code(403);
            echo json_encode(["response" => "error", "message" => "No eres miembro del grupo."]);
            die();
        }

        if (!in_array($miembro['ROL'], ['admin', 'creador'])) {
            $privilegioActual = !empty($miembro['priv_miembro']) ? $miembro['priv_miembro'] : $miembro['priv_grupo_default'];
            $privilegioActual = ucfirst(strtolower(trim($privilegioActual)));
            $permiteComentar = in_array($privilegioActual, ['Comentador', 'Escritor']);
            
            if (!$permiteComentar) {
                http_response_code(403);
                echo json_encode(["response" => "error", "message" => "Tu nivel de privilegio ($privilegioActual) no permite comentar. Se requiere privilegio de Comentador o Escritor."]);
                die();
            }
        }
    }

    $database->insert("TBL_CUSTOM_BLOGUI_COMENTARIO", [
        "ID_ARTICULO"  => $id_articulo,
        "ID_GRUPO"     => $id_grupo,
        "AUTHOR"       => $author,
        "CONTENIDO"    => $contenido,
        "FECHA_CREACION" => $database->raw("CURRENT_TIMESTAMP"),
        "USUARIO_CREACION" => "sys",
        "USUARIO_MODIFICACION" => "sys"
    ]);

    if ($database->id()) {
        echo json_encode(["response" => "success", "message" => "Comentario agregado."]);
    } else {
        http_response_code(500);
        echo json_encode(["response" => "error", "message" => "Error al guardar comentario."]);
    }
    die();

}, $entidad . "_grupos_comentar");

// ========== Verificar si perfil demográfico está completo ========== 
$router->map('GET', "$entidad/verificar-perfil/", function () {
    global $database, $INSTANCIA;
    
    header('Content-Type: application/json; charset=utf-8');
    
    $usuario_id = isset($_REQUEST["user_id"]) ? $_REQUEST["user_id"] : null;
    
    // Validar parametr
    if (!$usuario_id || !is_numeric($usuario_id)) {
        $response = [
            "response" => "error",
            "message"  => "ID de usuario inválido o no proporcionado"
        ];
        print_r(json_encode($response));
        die();
    }
    
    try {
        // Obtener datos
        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "SEXO",
            "FECHA_NACIMIENTO",
            "TELEFONO",
            "PERFIL_DEMOGRAFICO_COMPLETO"
        ], [
            "ID" => $usuario_id
        ]);
        
        if (!$usuario) {
            $response = [
                "response" => "error",
                "message"  => "Usuario no encontrado"
            ];
            print_r(json_encode($response));
            die();
        }
        
        // Verificar si el perfil está completo usando el flag
        $perfil_completo = (int)$usuario["PERFIL_DEMOGRAFICO_COMPLETO"] === 1;
        
        // Identificar campos faltantes (solo si no está completo)
        $campos_faltantes = [];
        if (!$perfil_completo) {
            // Detectar si tiene valores default
            $tiene_default = (
                $usuario["SEXO"] === "PREFIERO_NO_DECIR" &&
                $usuario["FECHA_NACIMIENTO"] === "2000-01-01" &&
                trim($usuario["TELEFONO"]) === ""
            );
            
            if ($tiene_default) {
                $campos_faltantes = ["SEXO", "FECHA_NACIMIENTO", "TELEFONO"];
            }
        }
        
        $response = [
            "response" => "success",
            "data"     => [
                "mostrar_modal"       => !$perfil_completo,
                "perfil_completado"   => $perfil_completo,
                "campos_faltantes"    => $campos_faltantes
            ]
        ];
        
        print_r(json_encode($response));
        die();
        
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message"  => "Error al verificar perfil: " . $e->getMessage()
        ];
        print_r(json_encode($response));
        die();
    }
}, $entidad . "_verificar_perfil");

$router->map('POST', "$entidad/insert_sugerencia_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_sugerencia = file_get_contents("php://input");
    $insert_sugerencia = json_decode($json_sugerencia, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_sugerencia, &$other_returns)
    {
        if(strlen($insert_sugerencia['NOMBRE'])>100){
            $codigo_error = "ERR-000000000 | Validación de longitud";
            $mensaje_error = "El nombre no puede exceder 100 caracteres";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(strlen($insert_sugerencia['MOTIVO']) > 255){
            $codigo_error = "ERR-000000000 | Validación de longitud";
            $mensaje_error = "El motivo no puede exceder los 255 caracteres";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $insert_sugerencia['NOMBRE'] = strtoupper(trim($insert_sugerencia['NOMBRE']));
        $insert_sugerencia['ID_INSTANCIA'] = $INSTANCIA;
        if(!isset($insert_sugerencia['ESTATUS'])){
            $insert_sugerencia['ESTATUS'] = 'PENDIENTE';
        }

        $usuario_existente = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", "ID", [
            "ID" => $insert_sugerencia['ID_USUARIO'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if(!$usuario_existente) {
            $codigo_error = "ERR-000000000 | Usuario no encontrado";
            $mensaje_error = "El usuario especificado no existe";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $sugerencia_existente = $database->get("TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS", "*", [
            "NOMBRE" => $insert_sugerencia['NOMBRE'],
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if ($sugerencia_existente) {
            $codigo_error = "ERR-000000000 | Sugerencia duplicada";
            $mensaje_error = "Ya existe una sugerencia con ese nombre";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(isset($insert_sugerencia['ID_ARTICULO']) && !empty($insert_sugerencia['ID_ARTICULO'])){
            $sugerencia_articulo = $database->get("TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS", "*", [
                "ID_ARTICULO" => $insert_sugerencia['ID_ARTICULO'],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if ($sugerencia_articulo) {
                $codigo_error = "ERR-000000000 | Sugerencia duplicada para artículo";
                $mensaje_error = "Ya existe una sugerencia activa para este artículo";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $campos_permitidos = ['ID_INSTANCIA', 'ID_USUARIO', 'NOMBRE', 'MOTIVO', 'ESTATUS', 'ACTUALIZAR_ARTICULO'];
        $datos_insert = [];
        foreach($campos_permitidos as $campo){
            if(isset($insert_sugerencia[$campo])){
                $datos_insert[$campo] = $insert_sugerencia[$campo];
            }
        }

        if(isset($insert_sugerencia['ID_ARTICULO']) && !empty($insert_sugerencia['ID_ARTICULO'])){
            $datos_insert['ID_ARTICULO'] = $insert_sugerencia['ID_ARTICULO'];
        }

        if(isset($insert_sugerencia['ARCHIVADO'])){
            $datos_insert['ARCHIVADO'] = $insert_sugerencia['ARCHIVADO'];
        }

        if(!isset($datos_insert['ACTUALIZAR_ARTICULO'])){
            $datos_insert['ACTUALIZAR_ARTICULO'] = 0;
        }

        $data_insert = $database->insert(
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS",
            $datos_insert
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

        $other_returns["count"] = $data_insert->rowCount();
        $datos_insert['ID'] = $database->id();
        $other_returns["inserted"] = $datos_insert;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => "Se ha registrado la sugerencia correctamente",
                        "data" => $other_returns
                    ];
    }
    else
    {
        if($tipo_error == "VALIDACIÓN DE PARÁMETROS")
        {
            $response = [
                            "response" => "error",
                            "title" => "Error de validación",
                            "message" => $mensaje_error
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
                                        "RUTA_SERVICIO" => "POST::/insert_sugerencia_categoria/",
                                        "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                                "title" =>  "No se pudo guardar la información",
                                "message" => "No se pudo guardar la información. Número de seguimiento: ". $id_error
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "No se pudo guardar la información",
                                "message" => "No se pudo guardar la información. Código: ".$codigo_error.". Mensaje: ".$mensaje_error
                            ];
            }
        }
    }

    print_r(json_encode($response));
}, $entidad . "_insert_sugerencia_categoria");

$router->map('GET', "$entidad/banner-contextual/", function(){
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $ruta = isset($_REQUEST["ruta"]) ? trim($_REQUEST["ruta"]) : '';
    
    if(empty($ruta))
    {
        $response = [
            "response" => "error",
            "message" => "El parámetro 'ruta' es requerido"
        ];
        print_r(json_encode($response));
        return;
    }

    $pdo = $database->pdo;
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("SET CHARACTER SET utf8mb4");
    $pdo->exec("SET character_set_connection=utf8mb4");

    $banner = $database->get("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", "*",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "RUTA" => $ruta,
            "ACTIVO" => 1,
            "ARCHIVADO" => 0,
            "ORDER" => ["PRIORIDAD" => "DESC", "FECHA_CREACION" => "DESC"]
        ]
    );

    if($banner)
    {
        if($banner["TIPO"] === 'challenge' && !empty($banner["ID_CHALLENGE"]))
        {
            $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", 
                ["ID", "NOMBRE", "HASHTAG", "ESTADO"],
                [
                    "ID" => $banner["ID_CHALLENGE"],
                    "ARCHIVADO" => 0
                ]
            );
            
            if($challenge)
            {
                $banner["CHALLENGE_NOMBRE"] = $challenge["NOMBRE"];
                $banner["CHALLENGE_HASHTAG"] = $challenge["HASHTAG"];
                $banner["CHALLENGE_ESTADO"] = $challenge["ESTADO"];
            }
        }

        $response = [
            "response" => "success",
            "data" => $banner
        ];
    }
    else
    {
        $response = [
            "response" => "success",
            "data" => null
        ];
    }

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad . "_get_banner_contextual");

$router->map('GET', "$entidad/banner-challenge-global/", function(){
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $pdo = $database->pdo;
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("SET CHARACTER SET utf8mb4");
    $pdo->exec("SET character_set_connection=utf8mb4");

    $etapa = isset($_REQUEST["etapa"]) ? trim($_REQUEST["etapa"]) : null;
    
    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "TIPO" => "challenge",
        "RUTA[IS]" => null,
        "ACTIVO" => 1,
        "ARCHIVADO" => 0
    ];
    
    if($etapa && in_array($etapa, ['discovery', 'pending', 'progress', 'article', 'winner'])) {
        $where["ETAPA_CHALLENGE"] = $etapa;
    }
    
    $banner = $database->get("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", "*",
        array_merge($where, [
            "ORDER" => ["PRIORIDAD" => "DESC", "FECHA_CREACION" => "DESC"]
        ])
    );
    
    if(!$banner)
    {
        $where_alt = [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => "challenge",
            "RUTA[=]" => "",
            "ACTIVO" => 1,
            "ARCHIVADO" => 0
        ];
        
        if($etapa && in_array($etapa, ['discovery', 'pending', 'progress', 'article', 'winner'])) {
            $where_alt["ETAPA_CHALLENGE"] = $etapa;
        }
        
        $banner = $database->get("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", "*",
            array_merge($where_alt, [
                "ORDER" => ["PRIORIDAD" => "DESC", "FECHA_CREACION" => "DESC"]
            ])
        );
    }

    if($banner)
    {
        $response = [
            "response" => "success",
            "data" => $banner
        ];
    }
    else
    {
        $response = [
            "response" => "success",
            "data" => null
        ];
    }

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad . "_get_banner_challenge_global");

// ============================================== GET ALL REDES ==============================================
$router->map('GET', "$entidad/redes-sociales/", function () {
    global $database, $INSTANCIA;

    // Obtener todos los registros de la tabla TBL_CUSTOM_BLOGUI_REDES_SOCIALES
    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_REDES_SOCIALES",
        ["ID", "NOMBRE", "ICONO", "DOMINIO"],
        [
            "ARCHIVADO" => 0
        ]
    );

    $count = count($data);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        if ($count === 0) {
            $response = ["response" => "error", "message" => "No se encontraron redes sociales"];
        } else {
            $response = [
                "response" => "success",
                "message" => "Redes sociales recuperadas",
                "data" => $data,
                "count" => $count
            ];
        }
    }

    print_r(json_encode($response));
    die();
}, $entidad . '_obtener_all_redes_sociales');
// ============================================== GET REDES DEL USUARIO ==============================================
$router->map('GET', "$entidad/redes-sociales/usuario/", function () {
    global $database, $INSTANCIA;

    $usuarioId = $_REQUEST["usuarioId"] ?? null;

    if (!$usuarioId) {
        $response = ["response" => "error", "message" => "ID de usuario requerido"];
        print_r(json_encode($response));
        die();
    }

    $data = $database->select(
        "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO",
        [
            "[>]TBL_CUSTOM_BLOGUI_REDES_SOCIALES" => ["ID_RED_SOCIAL" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ID",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ID_RED_SOCIAL",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.LINK(ENLACE)",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ORDEN",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ACTIVO",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES.NOMBRE",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES.ICONO",
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES.DOMINIO"
        ],
        [
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ID_USUARIO" => $usuarioId,
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ACTIVO" => 1,
            "TBL_CUSTOM_BLOGUI_REDES_SOCIALES.ARCHIVADO" => 0,
            "ORDER" => ["TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO.ORDEN" => "ASC"]
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    } else {
        $response = [
            "response" => "success",
            "message" => "Redes sociales del usuario recuperadas",
            "data" => $data,
            "count" => count($data)
        ];
    }

    print_r(json_encode($response));
    die();
}, $entidad . '_obtener_redes_sociales_usuario');

// ============================================== POST REDES ==============================================
$router->map('POST', "$entidad/redes-sociales/guardar", function () {
    global $database, $INSTANCIA;

    // Obtener los datos enviados en el cuerpo de la solicitud
    $body = json_decode(file_get_contents('php://input'), true);
    $usuarioId = $body['usuarioId']; 
    $redes = $body['redes'];

    // Validación de los datos
    if (!isset($usuarioId) || !is_array($redes)) {
        $response = [
            "response" => "error",
            "message" => "Faltan datos o el formato de redes no es correcto"
        ];
        print_r(json_encode($response));
        die();
    }

    $insertedIds = [];
    $updatedIds = [];

    foreach ($redes as $red) {
        $enlaceTemporal = trim($red['enlaceTemporal'] ?? '');
        $activo = $red['activo'] ?? false;
        $registroId = $red['registroId'] ?? null;

        if (!$activo || $enlaceTemporal === '') {
            continue;
        }

        $orden = isset($red['orden']) ? (int)$red['orden'] : 0;
        $idRedSocial = $red['idRedSocial'] ?? null;

        if (!$idRedSocial) {
            continue;
        }

        if ($registroId) {
            $updateResult = $database->update("TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO", [
                "ID_RED_SOCIAL" => $idRedSocial,
                "LINK" => $enlaceTemporal,
                "ORDEN" => $orden,
                "ACTIVO" => 1,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                "USUARIO_ACTUALIZACION" => 'sys'
            ], [
                "ID" => $registroId,
                "ID_USUARIO" => $usuarioId,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            if ($database->error()[1] > 0) {
                $response = [
                    "response" => "error",
                    "error" => $database->error()[2]
                ];
                print_r(json_encode($response));
                die();
            }

            if ($updateResult && $updateResult->rowCount() > 0) {
                $updatedIds[] = (int)$registroId;
            }
        } else {
            $insertResult = $database->insert("TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $usuarioId,
                "ID_RED_SOCIAL" => $idRedSocial,
                "LINK" => $enlaceTemporal,
                "ORDEN" => $orden,
                "ACTIVO" => 1,
                "FECHA_CREACION" => date('Y-m-d H:i:s'),
                "USUARIO_CREACION" => 'sys'
            ]);

            if ($database->error()[1] > 0) {
                $response = [
                    "response" => "error",
                    "error" => $database->error()[2]
                ];
                print_r(json_encode($response));
                die();
            }

            if ($insertResult && $insertResult->rowCount() > 0) {
                $nuevoId = (int)$database->id();
                if ($nuevoId > 0) {
                    $insertedIds[] = $nuevoId;
                }
            }
        }
    }

    if (empty($insertedIds) && empty($updatedIds)) {
        $response = [
            "response" => "error",
            "message" => "No se proporcionaron redes activas con enlace"
        ];
        print_r(json_encode($response));
        die();
    }
    
    $response = [
        "response" => "success",
        "message" => "Redes sociales guardadas correctamente",
        "insertedIds" => $insertedIds,
        "updatedIds" => $updatedIds
    ];

    print_r(json_encode($response));
    die();
}, $entidad . '_guardar_redes_sociales');

// ============================================== POST BORRADO (LOGICO) RED SOCIAL ==============================================
$router->map('POST', "$entidad/redes-sociales/eliminar", function () {
    global $database, $INSTANCIA;

    $body = json_decode(file_get_contents('php://input'), true);
    $usuarioId = $body['usuarioId'] ?? null;
    $registroId = $body['registroId'] ?? null;

    if (!$usuarioId || !$registroId) {
        $response = [
            "response" => "error",
            "message" => "Se requieren los parámetros usuarioId y registroId"
        ];
        print_r(json_encode($response));
        die();
    }

    $updateResult = $database->update("TBL_CUSTOM_BLOGUI_REDES_SOCIALES_USUARIO", [
        "ACTIVO" => 0,
        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
        "USUARIO_ACTUALIZACION" => 'sys'
    ], [
        "ID" => $registroId,
        "ID_USUARIO" => $usuarioId,
        "ID_INSTANCIA" => $INSTANCIA,
        "ACTIVO" => 1
    ]);

    if ($database->error()[1] > 0) {
        $response = [
            "response" => "error",
            "error" => $database->error()[2]
        ];
    } else {
        if ($updateResult && $updateResult->rowCount() > 0) {
            $response = [
                "response" => "success",
                "message" => "Red social eliminada correctamente"
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "No se encontró el registro solicitado o ya se encontraba inactivo"
            ];
        }
    }

    print_r(json_encode($response)); 

},$entidad . "_eliminar_red_social");

// ================== ACTUALIZAR TUTORIAL VISTO (JSON) ===========================
$router->map('PUT', "$entidad/usuario/tutorial-visto", function (): never {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true) ?: [];
    
    $id_usuario = isset($data['id_usuario']) ? (int)$data['id_usuario'] : 0;
    $tutorial_key = isset($data['tutorial_key']) ? trim((string)$data['tutorial_key']) : '';

    if ($id_usuario <= 0 || empty($tutorial_key)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Datos incompletos."]);
        die();
    }

    // 1. Obtener datos actuales del usuario
    $usuario = $database->get('TBL_CUSTOM_BLOGUI_USUARIOS', ['TUTORIALES_VISTOS'], [
        'ID' => $id_usuario, 
        'ID_INSTANCIA' => $INSTANCIA
    ]);

    if (!$usuario) {
        http_response_code(404); 
        die();
    }

    // 2. Decodificar lo que haya en la BD (ahora vendrá como texto plano)
    $raw_vistos = $usuario['TUTORIALES_VISTOS'] ?? '';
    $tutoriales = json_decode($raw_vistos, true);

    if (!is_array($tutoriales)) {
        $tutoriales = [];
    }
    
    // 3. Agregar o actualizar la llave del tutorial actual
    $tutoriales[$tutorial_key] = 1; 

    // 4. Guardar de nuevo como string JSON
    $database->update('TBL_CUSTOM_BLOGUI_USUARIOS', [
        'TUTORIALES_VISTOS' => json_encode($tutoriales, JSON_UNESCAPED_UNICODE)
    ], ['ID' => $id_usuario, 'ID_INSTANCIA' => $INSTANCIA]);

    echo json_encode(["response" => "success"]);
    die();

}, $entidad . "_tutorial_visto");

$router->map('GET', "$entidad/stats/kpis/[i:id]", function($id){
    global $database;

    header('Content-type: application/json; charset=utf-8');

    if (!$id || !is_numeric($id)) {
        echo json_encode([
            "response" => "error",
            "message" => "ID de usuario inválido o no proporcionado"
        ]);
        die();
    }

    $periodo = $_GET['periodo'] ?? null; 
    $startDate = null;
    if ($periodo) {
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
    }

    try {
        // ===== TOTAL POSTS =====
        $conditionsPosts = [
            "AUTHOR" => $id,
            "STATUS" => 1,
            "ARCHIVADO" => 0
        ];
        if ($startDate) $conditionsPosts["FECHA_PUBLICACION[>=]"] = $startDate;

        $totalPosts = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO", $conditionsPosts);

        // ===== OBTENER IDS DE ARTICULOS =====
        $articleIds = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $conditionsPosts);

        // Valores por defecto
        $totalLikes = 0;
        $totalReaders = 0;
        $readingRate = 0;

        if (is_array($articleIds) && count($articleIds) > 0) {
            
            // ===== TOTAL LIKES =====
            $conditionsLikes = [
                "ID_ARTICULO" => $articleIds,
                "ARCHIVADO" => 0
            ];
            if ($startDate) $conditionsLikes["FECHA_CREACION[>=]"] = $startDate;
            
            $totalLikes = $database->count("TBL_CUSTOM_BLOGUI_LIKE", $conditionsLikes);

            // ===== TOTAL READERS (usuarios únicos al 100%) =====
            $conditionsReaders = [
                "ID_ARTICULO" => $articleIds,
                "PROGRESO_LECTURA" => 100
            ];
            if ($startDate) $conditionsReaders["FECHA_CREACION[>=]"] = $startDate;
            
            $readersData = $database->select(
                "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", 
                "ID_USUARIO", 
                $conditionsReaders
            );
            
            if (is_array($readersData) && count($readersData) > 0) {
                $totalReaders = count(array_unique($readersData));
            }

            // ===== READING RATE =====
            $conditionsCompleted = [
                "ID_ARTICULO" => $articleIds,
                "PROGRESO_LECTURA" => 100
            ];
            $conditionsTotalReads = [
                "ID_ARTICULO" => $articleIds
            ];
            
            if ($startDate) {
                $conditionsCompleted["FECHA_CREACION[>=]"] = $startDate;
                $conditionsTotalReads["FECHA_CREACION[>=]"] = $startDate;
            }

            $completedData = $database->select(
                "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", 
                "ID_USUARIO", 
                $conditionsCompleted
            );
            
            $allReadsData = $database->select(
                "TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", 
                "ID_USUARIO", 
                $conditionsTotalReads
            );

            $totalCompleted = (is_array($completedData) && count($completedData) > 0) 
                ? count(array_unique($completedData)) 
                : 0;
            
            $totalReads = (is_array($allReadsData) && count($allReadsData) > 0) 
                ? count(array_unique($allReadsData)) 
                : 0;

            $readingRate = $totalReads > 0 ? round(($totalCompleted / $totalReads) * 100, 2) : 0;
        }

        echo json_encode([
            "response" => "success",
            "message" => "KPIs obtenidos correctamente",
            "data" => [
                "totalPosts" => $totalPosts,
                "totalLikes" => $totalLikes,
                "totalReaders" => $totalReaders,
                "readingRate" => $readingRate
            ]
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "message" => "No se pudieron obtener los KPIs",
            "error" => $e->getMessage()
        ]);
        die();
    }

}, $entidad . "_stats_kpis");

$router->map('GET', "$entidad/stats/contenido/[i:id]", function ($id) {
    global $database;

    header('Content-type:application/json; charset=utf-8');

    if (!$id || !is_numeric($id)) {
        $response = [
            "response" => "error",
            "message" => "El id proporcionado no es valido"
        ];
        print_r(json_encode($response));
        die();
    }

    // Obtener periodo
    $periodo = $_GET['periodo'] ?? null;
    $whereDate = "";
    $params = [":idUsuario" => $id];

    if ($periodo) {
        $startDate = null;
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
        
        if ($startDate) {
            $whereDate = "AND a.FECHA_PUBLICACION >= :startDate";
            $params[":startDate"] = $startDate;
        }
    }

    try {
        $data = $database->query("
            SELECT 
                a.ID AS id_articulo,
                a.TITULO AS titulo,

                COALESCE(
                    ROUND(
                        AVG(
                            CASE 
                                WHEN r.PROGRESO_LECTURA = 100
                                THEN LEAST(
                                    TIMESTAMPDIFF(
                                        SECOND,
                                        r.FECHA_CREACION,
                                        r.FECHA_ACTUALIZACION
                                    ),
                                    1800
                                )
                            END
                        ) / 60,
                        2
                    ),
                    0
                ) AS tiempo_lectura_promedio,

                ROUND(
                    SUM(CASE WHEN r.PROGRESO_LECTURA = 100 THEN 1 ELSE 0 END)
                    / NULLIF(COUNT(r.ID_ARTICULO), 0) * 100,
                    2
                ) AS tasa_finalizacion

            FROM TBL_CUSTOM_BLOGUI_ARTICULO a
            LEFT JOIN TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
                ON r.ID_ARTICULO = a.ID

            WHERE a.AUTHOR = :idUsuario
              AND a.ARCHIVADO = 0
              AND a.STATUS = 1
              $whereDate

            GROUP BY a.ID, a.TITULO
            ORDER BY tasa_finalizacion DESC, tiempo_lectura_promedio DESC;", 
        $params)->fetchAll(PDO::FETCH_ASSOC);

        $whereDateAudiencia = "";
        $paramsAudiencia = [":idUsuario" => $id];
        
        if ($periodo) {
            $startDate = null;
            switch($periodo) {
                case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
                case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
                case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
            }
            
            if ($startDate) {
                $whereDateAudiencia = "AND r.FECHA_CREACION >= :startDateAudiencia";
                $paramsAudiencia[":startDateAudiencia"] = $startDate;
            }
        }

        $audienciaPorSexo = $database->query(
            "SELECT
               COALESCE(u.SEXO, 'PREFIERO_NO_DECIR') AS sexo,
               COUNT(DISTINCT r.ID_USUARIO) AS total_usuarios
            FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
               ON a.ID = r.ID_ARTICULO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
               ON u.ID = r.ID_USUARIO
            WHERE a.AUTHOR = :idUsuario
              AND u.ARCHIVADO = 0
              AND u.BLOQUEADO = 0
              $whereDateAudiencia
            GROUP BY COALESCE(u.SEXO, 'PREFIERO_NO_DECIR')
            ORDER BY total_usuarios DESC",
            $paramsAudiencia
        )->fetchAll(PDO::FETCH_ASSOC);

        $audienciaPorEdad = $database->query(
            "SELECT
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) < 18 THEN 'Menores de 18'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 18 AND 24 THEN '18-24 años'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 25 AND 34 THEN '25-34 años'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 35 AND 44 THEN '35-44 años'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 45 AND 54 THEN '45-54 años'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 55 AND 64 THEN '55-64 años'
                    ELSE '65+ años'
                END AS rango_edad,
                COUNT(DISTINCT r.ID_USUARIO) AS total_usuarios
             FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
             INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
                ON a.ID = r.ID_ARTICULO
             INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
                ON u.ID = r.ID_USUARIO
             WHERE a.AUTHOR = :idUsuario
               AND u.ARCHIVADO = 0
               AND u.BLOQUEADO = 0
               AND u.FECHA_NACIMIENTO IS NOT NULL
               $whereDateAudiencia
             GROUP BY rango_edad
             ORDER BY 
                CASE rango_edad
                    WHEN 'Menores de 18' THEN 1
                    WHEN '18-24 años' THEN 2
                    WHEN '25-34 años' THEN 3
                    WHEN '35-44 años' THEN 4
                    WHEN '45-54 años' THEN 5
                    WHEN '55-64 años' THEN 6
                    WHEN '65+ años' THEN 7
                    ELSE 8
                END",
            $paramsAudiencia
        )->fetchAll(PDO::FETCH_ASSOC);

        $response = [
            "response" => "success",
            "message" => "Contenido obtenido correctamente",
            "data" => $data,
            "audiencia_por_sexo" => $audienciaPorSexo,
            "audiencia_por_edad" => $audienciaPorEdad
        ];
        print_r(json_encode($response));
    } catch (Exception $e) {
        $response=[
            "response" => "error",
            "message" => "No se pudo obtener el contenido"
        ];
        print_r(json_encode($response)); 
        die();
    }
}, $entidad . "_stats_content");

$router->map('GET', "$entidad/stats/profundidad_scroll/[i:id]", function ($id) {
    global $database;

    header('Content-type: application/json; charset=utf-8');

    if (!$id || !is_numeric($id)) {
        $response = [
            "response" => "error",
            "message" => "El id proporcionado no es válido"
        ];
        print_r(json_encode($response));
        die();
    }

    $periodo = $_GET['periodo'] ?? null;
    $whereDate = "";
    $params = [":idUsuario" => $id];

    if ($periodo) {
        $startDate = null;
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
        
        if ($startDate) {
            $whereDate = "AND a.FECHA_PUBLICACION >= :startDate";
            $params[":startDate"] = $startDate;
        }
    }

    try {
        $stats = $database->query("
            SELECT 
                COALESCE(ROUND(AVG(r.PROGRESO_LECTURA), 2), 0) as promedio_scroll,
                COALESCE(ROUND(SUM(CASE WHEN r.PROGRESO_LECTURA < 33 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(r.ID), 0), 2), 0) as abandona_antes_tercio,
                COALESCE(ROUND(SUM(CASE WHEN r.PROGRESO_LECTURA >= 50 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(r.ID), 0), 2), 0) as llega_mitad,
                COALESCE(ROUND(SUM(CASE WHEN r.PROGRESO_LECTURA = 100 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(r.ID), 0), 2), 0) as completa_todo
            FROM TBL_CUSTOM_BLOGUI_ARTICULO a
            INNER JOIN TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
                ON r.ID_ARTICULO = a.ID
            WHERE a.AUTHOR = :idUsuario
              AND a.ARCHIVADO = 0
              AND a.STATUS = 1
              $whereDate
        ", $params)->fetch(PDO::FETCH_ASSOC);

        $response = [
            "response" => "success",
            "message" => "Profundidad de scroll obtenida correctamente",
            "data" => [
                "promedio_scroll" => (float)$stats['promedio_scroll'],
                "abandona_antes_tercio" => (float)$stats['abandona_antes_tercio'],
                "llega_mitad" => (float)$stats['llega_mitad'],
                "completa_todo" => (float)$stats['completa_todo']
            ]
        ];
        print_r(json_encode($response));
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "No se pudo obtener la profundidad de scroll"
        ];
        print_r(json_encode($response));
        die();
    }
}, $entidad . "_stats_profundidad_scroll");

$router->map('GET',"$entidad/stats/interacciones/[i:id]",function($id){
    global $database;

    header('Content-Type: application/json; charset=utf-8');

    if(!$id || !is_numeric($id)){
        $response = [
            "response" => "error",
            "message" => "El id proporcionado no es valido"
        ];
        print_r(json_encode($response));
        die();
    }

    // Obtener periodo
    $periodo = $_GET['periodo'] ?? null;
    $whereDate = "";
    $whereDateFollower = "";
    $whereDateLike = "";
    $params = [":idUsuario" => $id];

    if ($periodo) {
        $startDate = null;
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
        
        if ($startDate) {
            $whereDate = "AND c.FECHA_CREACION >= :startDate";
            $whereDateFollower = "AND f.FECHA_CREACION >= :startDate";
            $whereDateLike = "AND l.FECHA_CREACION >= :startDate";
            $params[":startDate"] = $startDate;
        }
    }

    try {
        // Top Comentadores
        $topComentadores = $database->query(
            "SELECT
                c.AUTHOR AS id_usuario,
                u.NOMBRE,
                u.USUARIO AS username,
                u.FOTO_PERFIL,
                COUNT(*) AS total_comentarios
            FROM TBL_CUSTOM_BLOGUI_COMENTARIO c
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
                ON a.ID = c.ID_ARTICULO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
                ON u.ID = c.AUTHOR
            WHERE 
                a.AUTHOR = :idUsuario
                AND u.ACTIVO = 1
                AND u.ARCHIVADO = 0
                $whereDate
            GROUP BY c.AUTHOR, u.NOMBRE, u.USUARIO, u.FOTO_PERFIL
            ORDER BY total_comentarios DESC
            LIMIT 5",
            $params
        )->fetchAll(PDO::FETCH_ASSOC);

        // Seguidores Recientes
        $conditionsFollowers = [
            "f.ID_USUARIO" => $id,
            "f.ARCHIVADO" => 0,
            "u.ACTIVO" => 1,
            "u.ARCHIVADO" => 0,
            "ORDER" => ["f.FECHA_CREACION" => "DESC"],
            "LIMIT" => 10
        ];
        
        if (isset($params[":startDate"])) {
            $conditionsFollowers["f.FECHA_CREACION[>=]"] = $params[":startDate"];
        }

        $seguidoresRecientes = $database->select(
            "TBL_CUSTOM_BLOGUI_FOLLOWER (f)",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS (u)" => [
                    "f.ID_FOLLOWER" => "ID"
                ]
            ],
            [
                "f.ID_FOLLOWER",
                "f.FECHA_CREACION",
                "u.NOMBRE",
                "u.USUARIO",
                "u.FOTO_PERFIL"
            ],
            $conditionsFollowers
        );

        // Nuevos Seguidores por período (filtrado según periodo seleccionado)
        $whereDateSeguidores = "";
        $paramsSeguidores = [":idUsuario" => $id];
        $groupByFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m')";
        $selectFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m') as mes";
        $selectFormatDisplay = "DATE_FORMAT(f.FECHA_CREACION, '%b %Y') as mes_formateado";

        if ($periodo) {
            switch($periodo) {
                case 'semana':
                    $whereDateSeguidores = "AND f.FECHA_CREACION >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                    $groupByFormat = "DATE(f.FECHA_CREACION)";
                    $selectFormat = "DATE(f.FECHA_CREACION) as mes";
                    $selectFormatDisplay = "DATE_FORMAT(f.FECHA_CREACION, '%d %b') as mes_formateado";
                    break;
                case 'mes':
                    $whereDateSeguidores = "AND f.FECHA_CREACION >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                    $groupByFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m-%d')";
                    $selectFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m-%d') as mes";
                    $selectFormatDisplay = "DATE_FORMAT(f.FECHA_CREACION, '%d %b') as mes_formateado";
                    break;
                case 'anio':
                    $whereDateSeguidores = "AND f.FECHA_CREACION >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
                    $groupByFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m')";
                    $selectFormat = "DATE_FORMAT(f.FECHA_CREACION, '%Y-%m') as mes";
                    $selectFormatDisplay = "DATE_FORMAT(f.FECHA_CREACION, '%b %Y') as mes_formateado";
                    break;
            }
        } else {
            $whereDateSeguidores = "AND f.FECHA_CREACION >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }

        $querySeguidores = "
            SELECT 
                $selectFormat,
                $selectFormatDisplay,
                COUNT(*) as total_seguidores
            FROM TBL_CUSTOM_BLOGUI_FOLLOWER f
            WHERE f.ID_USUARIO = :idUsuario
              AND f.ARCHIVADO = 0
              $whereDateSeguidores
            GROUP BY $groupByFormat
            ORDER BY mes ASC
        ";

        $seguidoresPorMes = $database->query($querySeguidores, $paramsSeguidores)->fetchAll(PDO::FETCH_ASSOC);

        // Top Likes
        $topLikes = $database->query("
            SELECT 
                u.ID AS id_usuario,
                u.NOMBRE AS nombre,
                u.USUARIO AS username,
                u.FOTO_PERFIL,
                COUNT(l.ID) AS total_likes
            FROM TBL_CUSTOM_BLOGUI_LIKE l
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
                ON a.ID = l.ID_ARTICULO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
                ON u.ID = l.ID_USUARIO
            WHERE a.AUTHOR = :idUsuario
              AND u.ACTIVO = 1
              AND u.ARCHIVADO = 0
              $whereDateLike
            GROUP BY u.ID, u.NOMBRE, u.USUARIO, u.FOTO_PERFIL
            ORDER BY total_likes DESC
            LIMIT 5",
            $params
        )->fetchAll(PDO::FETCH_ASSOC);

        $data = [
            "topComentadores" => $topComentadores,
            "seguidoresRecientes" => $seguidoresRecientes,
            "topLikes" => $topLikes,
            "seguidoresPorMes" => $seguidoresPorMes
        ];

        $response = [
            "response" => "success",
            "message" => "Interacciones obtenidas correctamente",
            "data" => $data
        ];
        print_r(json_encode($response));
        
    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "No se pudieron obtener las interacciones correctamente"
        ];
        print_r(json_encode($response));
        die();
     }
}, $entidad . "_stats_interacciones");

$router->map('GET', "$entidad/stats/descubrimiento/[i:id]", function ($id) {
    global $database;

    if (!$id || !is_numeric($id)) {
        $response = [
            "response" => "error",
            "message" => "El id proporcionado es invalido"
        ];
        print_r(json_encode($response));
        die();
    }

    // Obtener periodo
    $periodo = $_GET['periodo'] ?? null;
    $startDate = null;

    if ($periodo) {
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
    }

    try {
        // Mejores Posts
        $conditionsPosts = [
            "AUTHOR" => $id,
            "STATUS" => 1,
            "ARCHIVADO" => 0,
            "BLOQUEADO" => 0,
            "ORDER" => [
                "LIKES" => "DESC",
                "COMENTARIOS" => "DESC",
                "VISTAS" => "DESC"
            ],
            "LIMIT" => 5
        ];
        
        if ($startDate) {
            $conditionsPosts["FECHA_PUBLICACION[>=]"] = $startDate;
        }

        $mejoresPost = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "ID",
                "TITULO",
                "VISTAS",
                "LIKES",
                "COMENTARIOS",
                "FECHA_PUBLICACION"
            ],
            $conditionsPosts
        );

        // Audiencia por Sexo
        $whereDate = $startDate ? "AND r.FECHA_CREACION >= :startDate" : "";
        $params = [":idAutor" => $id];
        if ($startDate) {
            $params[":startDate"] = $startDate;
        }

        $audienciaPorSexo = $database->query(
            "SELECT
               u.SEXO,
               COUNT(DISTINCT r.ID_USUARIO) AS total_usuarios
            FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
            INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
               ON a.ID = r.ID_ARTICULO
            INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
               ON u.ID = r.ID_USUARIO
            WHERE a.AUTHOR = :idAutor
              AND u.ARCHIVADO = 0
              AND u.BLOQUEADO = 0
              AND u.SEXO IS NOT NULL
              $whereDate
            GROUP BY u.SEXO
            ORDER BY total_usuarios DESC",
            $params
        )->fetchAll(PDO::FETCH_ASSOC);

        // Audiencia por Edad
        $audienciaPorEdad = $database->query(
            "SELECT
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) < 30 THEN 'Jóvenes'
                    WHEN TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) BETWEEN 30 AND 49 THEN 'Adultos'
                    ELSE 'Mayores'
                END AS rango_edad,
                COUNT(DISTINCT r.ID_USUARIO) AS total_usuarios
             FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
             INNER JOIN TBL_CUSTOM_BLOGUI_ARTICULO a
                ON a.ID = r.ID_ARTICULO
             INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS u
                ON u.ID = r.ID_USUARIO
             WHERE a.AUTHOR = :idAutor
               AND u.ARCHIVADO = 0
               AND u.BLOQUEADO = 0
               AND u.FECHA_NACIMIENTO IS NOT NULL
               $whereDate
             GROUP BY rango_edad
             ORDER BY total_usuarios DESC",
            $params
        )->fetchAll(PDO::FETCH_ASSOC);

        // Mejores Categorías
        $conditionsCategorias = [
            "a.AUTHOR" => $id,
            "a.ARCHIVADO" => 0,
            "a.BLOQUEADO" => 0,
            "c.ARCHIVADO" => 0,
            "GROUP" => "a.ID_CATEGORIA",
            "ORDER" => ["total_vistas" => "DESC"],
            "LIMIT" => 5
        ];
        
        if ($startDate) {
            $conditionsCategorias["a.FECHA_PUBLICACION[>=]"] = $startDate;
        }

        $mejoresCategorias = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO (a)",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA (c)" => ["a.ID_CATEGORIA" => "ID"]
            ],
            [
                "c.ID",
                "c.NOMBRE",
                "total_vistas" => Medoo::raw("SUM(a.VISTAS)"),
                "total_likes" => Medoo::raw("SUM(a.LIKES)"),
                "total_comentarios" => Medoo::raw("SUM(a.COMENTARIOS)")
            ],
            $conditionsCategorias
        );

        $data = [
            "mejores_articulos" => $mejoresPost,
            "audiencia" => [
                "por_sexo" => $audienciaPorSexo,
                "por_edad" => $audienciaPorEdad
            ],
            "mejores_categorias" => $mejoresCategorias
        ];

        $response = [
            "response" => "success",
            "message" => "Datos obtenidos correctamente",
            "data" => $data
        ];
        print_r(json_encode($response));

    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "No se pudo obtener tus descubrimientos"
        ];
        print_r(json_encode($response));
        die();
    }
}, $entidad . "_stats_descubrimiento"); 

$router->map('GET', "$entidad/stats/actividad/[i:id]", function ($id) {
    global $database;

    if (!$id || !is_numeric($id)) {
        $response = [
            "response" => "error",
            "message" => "El id es invalido"
        ];
        print_r(json_encode($response));
        die();
    }

    // Obtener periodo
    $periodo = $_GET['periodo'] ?? null;
    $startDate = null;

    if ($periodo) {
        switch($periodo) {
            case 'semana': $startDate = date('Y-m-d H:i:s', strtotime('-7 days')); break;
            case 'mes': $startDate = date('Y-m-d H:i:s', strtotime('-1 month')); break;
            case 'anio': $startDate = date('Y-m-d H:i:s', strtotime('-1 year')); break;
        }
    }

    try {
        // Total Comentarios
        $conditionsComentarios = [
            "AUTHOR" => $id,
            "ARCHIVADO" => 0,
            "OCULTO" => 0
        ];
        if ($startDate) {
            $conditionsComentarios["FECHA_CREACION[>=]"] = $startDate;
        }

        $totalComentarios = $database->count(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            $conditionsComentarios
        );

        // Total Likes
        $conditionsLikes = [
            "ID_USUARIO" => $id,
            "ARCHIVADO" => 0
        ];
        if ($startDate) {
            $conditionsLikes["FECHA_CREACION[>=]"] = $startDate;
        }

        $totalLikes = $database->count(
            "TBL_CUSTOM_BLOGUI_LIKE",
            $conditionsLikes
        );

        // Total Leídos
        $whereDate = $startDate ? "AND FECHA_CREACION >= :startDate" : "";
        $params = [":idUsuario" => $id];
        if ($startDate) {
            $params[":startDate"] = $startDate;
        }

        $totalLeidos = $database->query(
            "SELECT COUNT(DISTINCT ID_ARTICULO) AS total
             FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA
             WHERE ID_USUARIO = :idUsuario
               AND PROGRESO_LECTURA = 100
               $whereDate",
            $params
        )->fetchColumn();

        $data = [
            "comentarios" => $totalComentarios,
            "likes" => $totalLikes,
            "bloguis_leidos" => $totalLeidos
        ];

        $response = [
            "response" => "success",
            "message" => "Actividad obtenida correctamente",
            "data" => $data
        ];

        print_r(json_encode($response));

    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "message" => "Actividad no encontrada"
        ];
        print_r(json_encode($response));
        die();
    }
}, $entidad . "_stats_actividad");

$router->map('GET', "$entidad/stats/sitio/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$other_returns)
    {
        $total_escritores = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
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

        $total_bloguis = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "STATUS" => 1,
                "ARCHIVADO" => 0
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

        $other_returns["total_escritores"] = (int)$total_escritores;
        $other_returns["total_bloguis"] = (int)$total_bloguis;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido las estadísticas del sitio correctamente",
                        "data" => $other_returns
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/stats/sitio/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
                                    "USUARIO_INCIDENCIA" => null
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
                            "title" =>  "No se pudo obtener la información",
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
}, $entidad."_stats_sitio"); 