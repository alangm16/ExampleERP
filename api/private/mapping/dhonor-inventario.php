<?php
$entidad = "private/dhonor/inventario";

//INVENTARIO ALMACENES
$router->map('GET', "$entidad/almacenes/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
  $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
  $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$almacenes, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda) {
    $where_conditions = [
      "ID_INSTANCIA" => $INSTANCIA,
      "ARCHIVADO" => 0
    ];

    if ($busqueda !== "") {
      $where_conditions["OR"] = [
        "CODIGO_ALMACEN[~]" => $busqueda,
        "NOMBRE[~]" => $busqueda,
        "DESCRIPCION[~]" => $busqueda,
        "UBICACION[~]" => $busqueda
      ];
    }

    $total_registros = $database->count("TBL_DHONOR_INVENTARIO_ALMACENES", $where_conditions);
    $total_paginas = ceil($total_registros / $cantidad);

    $where_conditions["ORDER"] = ["CODIGO_ALMACEN" => "ASC"];
    $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

    $almacenes = $database->select("TBL_DHONOR_INVENTARIO_ALMACENES", "*", $where_conditions);

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se han obtenido los almacenes correctamente",
      "data" => $almacenes,
      "total_registros" => $total_registros,
      "total_paginas" => $total_paginas,
      "pagina_actual" => $pagina,
      "cantidad_por_pagina" => $cantidad
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/almacenes/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_almacenes");

$router->map('GET', "$entidad/almacenes/get_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id_almacen = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$almacen, $id_almacen) {
    if ($id_almacen <= 0) {
      $codigo_error = "ERR-000000000 | ID de almacén inválido";
      $mensaje_error = "El ID de almacén debe ser un número válido";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $almacen = $database->get(
      "TBL_DHONOR_INVENTARIO_ALMACENES",
      "*",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_ALMACEN" => $id_almacen
      ]
    );

    if (!$almacen) {
      $codigo_error = "ERR-000000000 | Almacén no encontrado";
      $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se ha obtenido el almacén correctamente",
      "data" => $almacen
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/almacenes/get_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_almacenes_get_almacen");

$router->map('POST', "$entidad/almacenes/insert_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_almacen = file_get_contents("php://input");
  $insert_almacen = json_decode($json_almacen, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_almacen, &$other_returns) {
    $insert_almacen["ID_INSTANCIA"] = $INSTANCIA;
    $insert_almacen["USUARIO_CREACION"] = $USUARIO;

    $data_insert = $database->insert("TBL_DHONOR_INVENTARIO_ALMACENES", $insert_almacen);

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_insert->rowCount();
    $other_returns["inserted"] = $insert_almacen;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos guardados correctamente!",
      "message" => "Se ha(n) insertado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "POST::/almacenes/insert_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo guardar la información",
        "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo guardar la información",
        "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_almacenes_insert_almacen");

$router->map('PUT', "$entidad/almacenes/update_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_almacen = file_get_contents("php://input");
  $update_almacen = json_decode($json_almacen, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_almacen, &$other_returns) {
    if (!isset($update_almacen["ID_ALMACEN"])) {
      $codigo_error = "ERR-000000000 | Falta campo ID_ALMACEN";
      $mensaje_error = "El endpoint requiere el campo ID_ALMACEN para actualizar el registro";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_ALMACENES",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_ALMACEN" => $update_almacen["ID_ALMACEN"]
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_ALMACENES",
      $update_almacen,
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_ALMACEN" => $update_almacen["ID_ALMACEN"]
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    $other_returns["updated"] = $update_almacen;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "PUT::/almacenes/update_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_almacenes_update_almacen");

$router->map('DELETE', "$entidad/almacenes/delete_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id = $_REQUEST["id"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_ALMACENES",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_ALMACEN" => $id
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_ALMACENES",
      [
        "ARCHIVADO" => 1
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_ALMACEN" => $id
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos eliminados correctamente!",
      "message" => "Se ha(n) eliminado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "DELETE::/almacenes/delete_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_almacenes_delete_almacen");

//INVENTARIO PRODUCTOS EN ALMACÉN
$router->map('GET', "$entidad/productos/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
  $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
  $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos_almacen, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda) {
    $where_conditions = [
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0
    ];

    if ($busqueda !== "") {
      $where_conditions["OR"] = [
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU[~]" => $busqueda,
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE[~]" => $busqueda,
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO[~]" => $busqueda,
        "TBL_DHONOR_INVENTARIO_ALMACENES.CODIGO_ALMACEN[~]" => $busqueda,
        "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE[~]" => $busqueda
      ];
    }

    $total_registros = $database->count(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
        "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
      ],
      "*",
      $where_conditions
    );
    $total_paginas = ceil($total_registros / $cantidad);

    $where_conditions["ORDER"] = ["TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU" => "ASC"];
    $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

    $productos_almacen = $database->select(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
        "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
        "[>]TBL_DHONOR_CATALOGOS_CATEGORIAS" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID_CATEGORIA"],
        "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"]
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INVENTARIO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_ACTUAL",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_MINIMO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA_ALMACEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.UBICACION_FISICA",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.COSTO_PROMEDIO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
        "TBL_DHONOR_INVENTARIO_ALMACENES.CODIGO_ALMACEN",
        "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
        "TBL_DHONOR_CATALOGOS_CATEGORIAS.NOMBRE_CATEGORIA",
        "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL"
      ],
      $where_conditions
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se han obtenido los productos en almacén correctamente",
      "data" => $productos_almacen,
      "total_registros" => $total_registros,
      "total_paginas" => $total_paginas,
      "pagina_actual" => $pagina,
      "cantidad_por_pagina" => $cantidad
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/productos/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos");

$router->map('GET', "$entidad/productos/get_producto_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id_inventario = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$producto_almacen, $id_inventario) {
    if ($id_inventario <= 0) {
      $codigo_error = "ERR-000000000 | ID de inventario inválido";
      $mensaje_error = "El ID de inventario debe ser un número válido";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $producto_almacen = $database->get(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
        "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INVENTARIO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_ACTUAL",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_MINIMO",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA_ALMACEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.UBICACION_FISICA",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.COSTO_PROMEDIO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR"
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INVENTARIO" => $id_inventario
      ]
    );

    if (!$producto_almacen) {
      $codigo_error = "ERR-000000000 | Producto en almacén no encontrado";
      $mensaje_error = "No existe un producto en almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se ha obtenido el producto en almacén correctamente",
      "data" => $producto_almacen
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/productos/get_producto_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_get_producto_almacen");

$router->map('POST', "$entidad/productos/insert_producto_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_data = file_get_contents("php://input");
  $insert_data = json_decode($json_data, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_data, &$other_returns) {
    // Primero crear o obtener el producto
    $producto_existente = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTOS", "*", [
      "ID_INSTANCIA" => $INSTANCIA,
      "SKU" => $insert_data["SKU"],
      "ARCHIVADO" => 0
    ]);

    $id_producto = null;
    if ($producto_existente) {
      $id_producto = $producto_existente["ID_PRODUCTO"];
      // Actualizar datos del producto si es necesario
      $database->update("TBL_DHONOR_INVENTARIO_PRODUCTOS", [
        "NOMBRE" => $insert_data["NOMBRE"],
        "IMAGEN" => $insert_data["IMAGEN"],
        "TIPO_PRODUCTO" => $insert_data["TIPO_PRODUCTO"],
        "ID_CATEGORIA" => $insert_data["ID_CATEGORIA"],
        "ID_PROVEEDOR" => $insert_data["ID_PROVEEDOR"],
        "USUARIO_ACTUALIZACION" => $USUARIO
      ], [
        "ID_PRODUCTO" => $id_producto
      ]);
    } else {
      // Crear nuevo producto
      $id_producto = $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTOS", [
        "ID_INSTANCIA" => $INSTANCIA,
        "SKU" => $insert_data["SKU"],
        "NOMBRE" => $insert_data["NOMBRE"],
        "IMAGEN" => $insert_data["IMAGEN"],
        "TIPO_PRODUCTO" => $insert_data["TIPO_PRODUCTO"],
        "ID_CATEGORIA" => $insert_data["ID_CATEGORIA"],
        "ID_PROVEEDOR" => $insert_data["ID_PROVEEDOR"],
        "USUARIO_CREACION" => $USUARIO
      ]);
    }

    // Verificar si ya existe el producto en este almacén
    $existe_en_almacen = $database->has("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_ALMACEN" => $insert_data["ID_ALMACEN"],
      "ID_PRODUCTO" => $id_producto,
      "ARCHIVADO" => 0
    ]);

    if ($existe_en_almacen) {
      $codigo_error = "ERR-000000000 | Producto ya existe en almacén";
      $mensaje_error = "Este producto ya está registrado en el almacén seleccionado";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    // Crear registro en producto_almacen
    $data_insert = $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_ALMACEN" => $insert_data["ID_ALMACEN"],
      "ID_PRODUCTO" => $id_producto,
      "STOCK_ACTUAL" => $insert_data["STOCK_ACTUAL"],
      "STOCK_DISPONIBLE" => $insert_data["STOCK_DISPONIBLE"],
      "STOCK_MINIMO" => $insert_data["STOCK_MINIMO"],
      "PRECIO_VENTA_ALMACEN" => $insert_data["PRECIO_VENTA_ALMACEN"],
      "UBICACION_FISICA" => $insert_data["UBICACION_FISICA"],
      "COSTO_PROMEDIO" => $insert_data["COSTO_PROMEDIO"],
      "USUARIO_CREACION" => $USUARIO
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_insert->rowCount();
    $other_returns["inserted"] = $insert_data;
    $other_returns["id_producto"] = $id_producto;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos guardados correctamente!",
      "message" => "Se ha(n) insertado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "POST::/productos/insert_producto_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo guardar la información",
        "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo guardar la información",
        "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_insert_producto_almacen");

$router->map('PUT', "$entidad/productos/update_producto_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_data = file_get_contents("php://input");
  $update_data = json_decode($json_data, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_data, &$other_returns) {
    if (!isset($update_data["ID_INVENTARIO"])) {
      $codigo_error = "ERR-000000000 | Falta campo ID_INVENTARIO";
      $mensaje_error = "El endpoint requiere el campo ID_INVENTARIO para actualizar el registro";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_INVENTARIO" => $update_data["ID_INVENTARIO"]
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un producto en almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    // Actualizar datos del producto
    $database->update("TBL_DHONOR_INVENTARIO_PRODUCTOS", [
      "NOMBRE" => $update_data["NOMBRE"],
      "IMAGEN" => $update_data["IMAGEN"],
      "TIPO_PRODUCTO" => $update_data["TIPO_PRODUCTO"],
      "ID_CATEGORIA" => $update_data["ID_CATEGORIA"],
      "ID_PROVEEDOR" => $update_data["ID_PROVEEDOR"],
      "USUARIO_ACTUALIZACION" => $USUARIO
    ], [
      "ID_PRODUCTO" => $update_data["ID_PRODUCTO"]
    ]);

    // Actualizar datos del almacén
    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "STOCK_ACTUAL" => $update_data["STOCK_ACTUAL"],
        "STOCK_DISPONIBLE" => $update_data["STOCK_DISPONIBLE"],
        "STOCK_MINIMO" => $update_data["STOCK_MINIMO"],
        "PRECIO_VENTA_ALMACEN" => $update_data["PRECIO_VENTA_ALMACEN"],
        "UBICACION_FISICA" => $update_data["UBICACION_FISICA"],
        "COSTO_PROMEDIO" => $update_data["COSTO_PROMEDIO"],
        "USUARIO_ACTUALIZACION" => $USUARIO
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_INVENTARIO" => $update_data["ID_INVENTARIO"]
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    $other_returns["updated"] = $update_data;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "PUT::/productos/update_producto_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_update_producto_almacen");

$router->map('PUT', "$entidad/productos/ajustar_stock/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_data = file_get_contents("php://input");
  $ajuste_data = json_decode($json_data, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$ajuste_data, &$other_returns) {
    if (!isset($ajuste_data["ID_INVENTARIO"]) || !isset($ajuste_data["STOCK_NUEVO"])) {
      $codigo_error = "ERR-000000000 | Faltan campos requeridos";
      $mensaje_error = "El endpoint requiere ID_INVENTARIO y STOCK_NUEVO";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_INVENTARIO" => $ajuste_data["ID_INVENTARIO"]
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un producto en almacén con este ID";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "STOCK_ACTUAL" => $ajuste_data["STOCK_NUEVO"],
        "STOCK_DISPONIBLE" => $ajuste_data["STOCK_NUEVO"],
        "USUARIO_ACTUALIZACION" => $USUARIO
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_INVENTARIO" => $ajuste_data["ID_INVENTARIO"]
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    $other_returns["ajuste"] = $ajuste_data;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Stock ajustado correctamente!",
      "message" => "Se ha ajustado el stock correctamente",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "PUT::/productos/ajustar_stock/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo ajustar el stock",
        "message" => "No se pudo ajustar el stock <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo ajustar el stock",
        "message" => "No se pudo ajustar el stock. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_ajustar_stock");

$router->map('DELETE', "$entidad/productos/delete_producto_almacen/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id = $_REQUEST["id"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_INVENTARIO" => $id
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un producto en almacén con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "ARCHIVADO" => 1
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_INVENTARIO" => $id
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos eliminados correctamente!",
      "message" => "Se ha(n) eliminado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "DELETE::/productos/delete_producto_almacen/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_delete_producto_almacen");

//PRODUCTOS BASE
$router->map('GET', "$entidad/productos_base/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 50;
  $pagina = isset($_REQUEST["p"]) ? intval($_REQUEST["p"]) : 1;
  $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";
  $categoria = isset($_REQUEST["c"]) ? intval($_REQUEST["c"]) : null;
  $proveedor = isset($_REQUEST["pr"]) ? intval($_REQUEST["pr"]) : null;
  $tipo = isset($_REQUEST["t"]) ? trim($_REQUEST["t"]) : null;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda, $categoria, $proveedor, $tipo) {
    $where_sql = "WHERE p.ID_INSTANCIA = " . $INSTANCIA . " AND p.ARCHIVADO = 0";

    if ($busqueda !== "") {
      $where_sql .= " AND (p.SKU LIKE '%" . $busqueda . "%' OR p.NOMBRE LIKE '%" . $busqueda . "%')";
    }

    if ($categoria !== null) {
      $where_sql .= " AND p.ID_CATEGORIA = " . $categoria;
    }

    if ($proveedor !== null) {
      $where_sql .= " AND p.ID_PROVEEDOR = " . $proveedor;
    }

    if ($tipo !== null && $tipo !== "") {
      $where_sql .= " AND p.TIPO_PRODUCTO = '" . $tipo . "'";
    }

    $total_registros = $database->query(
      "
            SELECT COUNT(*) as total
            FROM TBL_DHONOR_INVENTARIO_PRODUCTOS p
            LEFT JOIN TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN pa ON p.ID_PRODUCTO = pa.ID_PRODUCTO AND pa.ID_INSTANCIA = " . $INSTANCIA . " AND pa.ARCHIVADO = 0
            " . $where_sql
    )->fetch()['total'];
    $total_paginas = ceil($total_registros / $cantidad);

    $productos = $database->query(
      "
            SELECT 
                p.ID_PRODUCTO,
                pa.ID_ALMACEN,
                p.SKU,
                p.NOMBRE,
                p.IMAGEN,
                p.TIPO_PRODUCTO,
                p.ID_CATEGORIA,
                p.ID_PROVEEDOR,
                COALESCE(pa.PRECIO_VENTA_ALMACEN, p.PRECIO_VENTA, 0) AS PRECIO_VENTA,
                c.NOMBRE_CATEGORIA as CATEGORIA_NOMBRE,
                pr.NOMBRE_COMERCIAL as PROVEEDOR_NOMBRE,
                a.NOMBRE as ALMACEN_NOMBRE,
                pa.STOCK_ACTUAL,
                pa.STOCK_DISPONIBLE,
                pa.STOCK_RESERVADO,
                pa.STOCK_MINIMO,
                pa.STOCK_MAXIMO,
                CASE
                    WHEN pa.STOCK_ACTUAL > pa.STOCK_MAXIMO THEN 'SOBRANTE'
                    WHEN pa.STOCK_ACTUAL < pa.STOCK_MINIMO THEN 'FALTANTE'
                    WHEN pa.STOCK_ACTUAL BETWEEN pa.STOCK_MINIMO AND pa.STOCK_MAXIMO THEN 'NORMAL'
                    ELSE 'SIN DEFINIR'
                END AS ESTADO_STOCK
            FROM TBL_DHONOR_INVENTARIO_PRODUCTOS p
            LEFT JOIN TBL_DHONOR_CATALOGOS_CATEGORIAS c ON p.ID_CATEGORIA = c.ID_CATEGORIA
            LEFT JOIN TBL_DHONOR_COMPRAS_PROVEEDORES pr ON p.ID_PROVEEDOR = pr.ID_PROVEEDOR
            LEFT JOIN TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN pa ON p.ID_PRODUCTO = pa.ID_PRODUCTO AND pa.ID_INSTANCIA = " . $INSTANCIA . " AND pa.ARCHIVADO = 0
            LEFT JOIN TBL_DHONOR_INVENTARIO_ALMACENES a ON pa.ID_ALMACEN = a.ID_ALMACEN
            " . $where_sql . "
            ORDER BY p.NOMBRE ASC, p.SKU ASC
            LIMIT " . (($pagina - 1) * $cantidad) . ", " . $cantidad
    )->fetchAll(PDO::FETCH_ASSOC);

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se han obtenido los productos correctamente",
      "data" => $productos,
      "total_registros" => $total_registros,
      "total_paginas" => $total_paginas,
      "pagina_actual" => $pagina,
      "cantidad_por_pagina" => $cantidad
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/productos/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_productos_base");

$router->map('GET', "$entidad/productos_base/get_producto/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id = $_REQUEST["id"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$producto, $id) {
    $producto = $database->get(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      [
        "[>]TBL_DHONOR_CATALOGOS_CATEGORIAS" => ["ID_CATEGORIA" => "ID_CATEGORIA"],
        "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["ID_PROVEEDOR" => "ID_PROVEEDOR"],
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.PRECIO_VENTA",
        "TBL_DHONOR_CATALOGOS_CATEGORIAS.NOMBRE_CATEGORIA(CATEGORIA_NOMBRE)",
        "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL(PROVEEDOR_NOMBRE)"
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PRODUCTO" => $id
      ]
    );

    // Obtener características del producto
    $caracteristicas = $database->select(
      "TBL_DHONOR_INVENTARIO_CARACTERISTICAS_PRODUCTO",
      ["ID_CARACTERISTICA", "NOMBRE_CARACTERISTICA", "VALOR_CARACTERISTICA"],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_PRODUCTO" => $id,
        "ARCHIVADO" => 0
      ]
    );

    // Formatear características para el frontend
    $producto["caracteristicas"] = [];
    foreach ($caracteristicas as $caracteristica) {
      $producto["caracteristicas"][] = [
        "id_caracteristica" => $caracteristica["ID_CARACTERISTICA"],
        "nombre" => $caracteristica["NOMBRE_CARACTERISTICA"],
        "valor" => $caracteristica["VALOR_CARACTERISTICA"]
      ];
    }

    // Obtener insumos del producto
    $insumos = $database->select(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
      [
      "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_INSUMO" => "ID_PRODUCTO"],
      "[>]TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA" => ["ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
      ],
      [
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSUMO(ID)",
      "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
      "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE",
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.CANTIDAD_NECESARIA",
      "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.ABREVIATURA(UNIDAD_MEDIDA)",
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_UNIDAD_MEDIDA",
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.OBSERVACIONES",
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ES_OPCIONAL"
      ],
      [
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_PRODUCTO_PRINCIPAL" => $id,
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ARCHIVADO" => 0
      ]
    );

    // Formatear insumos para el frontend
    $producto["insumos"] = [];
    foreach ($insumos as $insumo) {
      $producto["insumos"][] = [
        "id" => $insumo["ID"],
        "sku" => $insumo["SKU"],
        "nombre" => $insumo["NOMBRE"],
        "cantidad_necesaria" => $insumo["CANTIDAD_NECESARIA"],
        "id_unidad_medida" => $insumo["ID_UNIDAD_MEDIDA"],
        "unidad_medida" => $insumo["UNIDAD_MEDIDA"],
        "observaciones" => $insumo["OBSERVACIONES"],
        "es_opcional" => $insumo["ES_OPCIONAL"]
      ];
    }

    // Obtener tallas del producto
    $tallas = $database->select(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS",
      [
        "[>]TBL_DHONOR_CATALOGOS_TALLAS" => ["ID_TALLA" => "ID_TALLA"]
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_TALLA",
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.PRECIO_ADICIONAL",
        "TBL_DHONOR_CATALOGOS_TALLAS.NOMBRE_TALLA"
      ],
      [
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_PRODUCTO" => $id,
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ARCHIVADO" => 0
      ]
    );

    // Formatear tallas para el frontend
    $producto["tallas"] = [];
    foreach ($tallas as $talla) {
      $producto["tallas"][] = [
        "id_talla" => $talla["ID_TALLA"],
        "precio_adicional" => $talla["PRECIO_ADICIONAL"]
      ];
    }

    // obtener stock minimo y maximo si existe en almacén
    // como el producto puede estar en varios almacenes, solo traeremos el primero que se encuentre
    $inventario_almacen = $database->get(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      ["STOCK_MINIMO", "STOCK_MAXIMO"],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_PRODUCTO" => $id,
        "ARCHIVADO" => 0,
      ]
    );
    if ($inventario_almacen) {
      $producto["STOCK_MINIMO"] = $inventario_almacen["STOCK_MINIMO"];
      $producto["STOCK_MAXIMO"] = $inventario_almacen["STOCK_MAXIMO"];
    } else {
      $producto["STOCK_MINIMO"] = null;
      $producto["STOCK_MAXIMO"] = null;
    }


    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se ha obtenido el producto correctamente",
      "data" => $producto
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/productos/get_producto/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_get_producto_base");

$router->map('GET', "$entidad/productos_base/get_producto_by_sku/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $sku = $_REQUEST["sku"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$producto, $sku) {
    $producto = $database->get(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      "*",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "SKU" => $sku
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se ha obtenido el producto correctamente",
      "data" => $producto
    ];
  } else {
    $response = [
      "response" => "error",
      "title" => "No se pudo obtener la información",
      "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
    ];
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_get_producto_by_sku_base");

$router->map('POST', "$entidad/productos_base/insert_producto/", function () {
  global $database, $INSTANCIA, $USUARIO;


  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_producto = file_get_contents("php://input");
  $insert_producto = json_decode($json_producto, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_producto, &$other_returns) {
    // Separar características y tallas del producto
    $caracteristicas = isset($insert_producto["caracteristicas"]) ? $insert_producto["caracteristicas"] : [];
    $tallas = isset($insert_producto["tallas"]) ? $insert_producto["tallas"] : [];
    $insumos = isset($insert_producto["insumos"]) ? $insert_producto["insumos"] : [];
    $stock_minimo = isset($insert_producto["STOCK_MINIMO"]) ? floatval($insert_producto["STOCK_MINIMO"]) : null;
    $stock_maximo = isset($insert_producto["STOCK_MAXIMO"]) ? floatval($insert_producto["STOCK_MAXIMO"]) : null;
    unset($insert_producto["caracteristicas"]);
    unset($insert_producto["tallas"]);
    unset($insert_producto["insumos"]);
    unset($insert_producto["STOCK_MINIMO"]);
    unset($insert_producto["STOCK_MAXIMO"]);

    $insert_producto["ID_INSTANCIA"] = $INSTANCIA;
    $insert_producto["USUARIO_CREACION"] = $USUARIO;

    $data_insert = $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTOS", $insert_producto);

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $id_producto = $database->id();

    // Insertar características si existen
    if (!empty($caracteristicas) && $id_producto) {
      foreach ($caracteristicas as $caracteristica) {
        if (!empty($caracteristica["nombre"]) && !empty($caracteristica["valor"])) {
          $database->insert("TBL_DHONOR_INVENTARIO_CARACTERISTICAS_PRODUCTO", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO" => $id_producto,
            "NOMBRE_CARACTERISTICA" => $caracteristica["nombre"],
            "VALOR_CARACTERISTICA" => $caracteristica["valor"],
            "USUARIO_CREACION" => $USUARIO
          ]);
        }
      }
    }

    // Insertar tallas si existen
    if (!empty($tallas) && $id_producto) {
      foreach ($tallas as $talla) {
        if (!empty($talla["id_talla"])) {
          $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO" => $id_producto,
            "ID_TALLA" => $talla["id_talla"],
            "PRECIO_ADICIONAL" => $talla["precio_adicional"] ?? 0,
            "USUARIO_CREACION" => $USUARIO
          ]);
        }
      }
    }
  

    // insertar stock minimo y maximo en inventario si vienen en el request
    // IMPORTANTE, YA QUE EL MODAL NO TIENE IMPLEMENTADO LA SELECCION DE ALMACEN,
    // SE ASIGNARÁ AL PRIMER ALMACÉN QUE EXISTA EN LA INSTANCIA
    if (!is_null($stock_minimo) && $id_producto && !is_null($stock_maximo)) {
      $almacen = $database->get(
        "TBL_DHONOR_INVENTARIO_ALMACENES", 
        [
          "ID_ALMACEN"
        ], 
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "ARCHIVADO" => 0
        ]);
      $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_PRODUCTO" => $id_producto,
        "ID_ALMACEN" => $almacen["ID_ALMACEN"],
        "STOCK_ACTUAL" => 0,
        "STOCK_RESERVADO" => 0,
        "STOCK_DISPONIBLE" => 0,
        "STOCK_MINIMO" => $stock_minimo,
        "STOCK_MAXIMO" => $stock_maximo,
        "USUARIO_CREACION" => $USUARIO
      ]);
    }
    

    // Insertar insumos si existen
    if (!empty($insumos) && $id_producto) {
      foreach ($insumos as $insumo) {
        if (!empty($insumo["id"]) && !empty($insumo["cantidad_necesaria"]) && !empty($insumo["id_unidad_medida"])) {
          $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO_PRINCIPAL" => $id_producto,
            "ID_INSUMO" => $insumo["id"],
            "CANTIDAD_NECESARIA" => $insumo["cantidad_necesaria"],
            "ID_UNIDAD_MEDIDA" => $insumo["id_unidad_medida"],
          ]);
        }
      }
    }

    $other_returns["count"] = $data_insert->rowCount();
    $other_returns["inserted"] = $insert_producto;
    $other_returns["id_producto"] = $id_producto;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos insertados correctamente!",
      "message" => "Se ha(n) insertado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "POST::/productos/insert_producto/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo guardar la información",
        "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo guardar la información",
        "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_insert_producto_base");

// ENDPOINT PARA OBTENER TALLAS
$router->map('GET', "$entidad/catalogos/tallas/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tallas) {
    $tallas = $database->select(
      "TBL_DHONOR_CATALOGOS_TALLAS",
      "*",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ORDER" => ["ORDEN_MOSTRAR" => "ASC", "NOMBRE_TALLA" => "ASC"]
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
    }

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Tallas obtenidas correctamente!",
      "message" => "Se han obtenido las tallas correctamente",
      "data" => $tallas
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/catalogos/tallas/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_get_tallas");

//Enpoint para obtener unidades de medida
$router->map('GET', "$entidad/catalogos/unidades_medida/", function () {
  global $database, $INSTANCIA, $USUARIO;
  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;
  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$unidades_medida) {
    $unidades_medida = $database->select(
      "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA",
      [
        "ID_UNIDAD_MEDIDA",
        "NOMBRE",
        "ABREVIATURA",
        "PERMITE_DECIMALES"
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ORDER" => ["NOMBRE_UNIDAD_MEDIDA" => "ASC"]
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
    }

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Unidades de medida obtenidas correctamente!",
      "message" => "Se han obtenido las unidades de medida correctamente",
      "data" => $unidades_medida
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/catalogos/unidades_medida/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener la información",
        "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener la información",
        "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }

    print_r(json_encode($response));
  }
}, $entidad . "_inventario_get_unidades_medida");





  $router->map('PUT', "$entidad/productos_base/update_producto/", function () {
  global $database, $INSTANCIA, $USUARIO;


  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_producto = file_get_contents("php://input");
  $update_producto = json_decode($json_producto, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_producto, &$other_returns) {
    if (!isset($update_producto["ID_PRODUCTO"])) {
      $codigo_error = "ERR-000000000 | Falta campo ID_PRODUCTO";
      $mensaje_error = "El endpoint requiere el campo ID_PRODUCTO para actualizar el registro";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_PRODUCTO" => $update_producto["ID"]
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $id_producto = $update_producto["ID"];
    unset($update_producto["ID"]);

    // Separar características y tallas del producto
    $caracteristicas = isset($update_producto["caracteristicas"]) ? $update_producto["caracteristicas"] : [];
    $caracteristicas_eliminadas = isset($update_producto["caracteristicas_eliminadas"]) ? $update_producto["caracteristicas_eliminadas"] : [];
    $stock_minimo = isset($update_producto["STOCK_MINIMO"]) ? $update_producto["STOCK_MINIMO"] : null;
    $stock_maximo = isset($update_producto["STOCK_MAXIMO"]) ? $update_producto["STOCK_MAXIMO"] : null;
    $tallas = isset($update_producto["tallas"]) ? $update_producto["tallas"] : [];
    $insumos = isset($update_producto["insumos"]) ? $update_producto["insumos"] : [];
    unset($update_producto["caracteristicas"]);
    unset($update_producto["caracteristicas_eliminadas"]);
    unset($update_producto["tallas"]);
    unset($update_producto["STOCK_MINIMO"]);
    unset($update_producto["STOCK_MAXIMO"]);
    unset($update_producto["insumos"]);
    $update_producto["USUARIO_ACTUALIZACION"] = $USUARIO;

    //contador de rows actualizadas
    $rows_updated = 0;

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      $update_producto,
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_PRODUCTO" => $id_producto
      ]
    );

    $rows_updated = $data_update->rowCount();

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    // Eliminar características existentes y agregar las nuevas
    if ($id_producto) {

      if (!empty($caracteristicas_eliminadas)) {
        foreach ($caracteristicas_eliminadas as $caracteristica) {
          $database->update(
            "TBL_DHONOR_INVENTARIO_CARACTERISTICAS_PRODUCTO",
            ["ARCHIVADO" => 1],
            [
              "ID_INSTANCIA" => $INSTANCIA,
              "ID_PRODUCTO" => $id_producto,
              "ID_CARACTERISTICA" => $caracteristica["id_caracteristica"]
            ]
          );
        }
      }

      // Insertar nuevas características
      if (!empty($caracteristicas)) {
        foreach ($caracteristicas as $caracteristica) {
          if (!empty($caracteristica["nombre"]) && !empty($caracteristica["valor"])) {
            if (!empty($caracteristica["id_caracteristica"])) {
              // Actualizar característica existente
              $database->update(
                "TBL_DHONOR_INVENTARIO_CARACTERISTICAS_PRODUCTO",
                [
                  "NOMBRE_CARACTERISTICA" => $caracteristica["nombre"],
                  "VALOR_CARACTERISTICA" => $caracteristica["valor"],
                  "ARCHIVADO" => 0
                ],
                [
                  "ID_INSTANCIA" => $INSTANCIA,
                  "ID_PRODUCTO" => $id_producto,
                  "ID_CARACTERISTICA" => $caracteristica["id_caracteristica"]
                ]
              );
            } else {
              // Insertar nueva característica
              $database->insert("TBL_DHONOR_INVENTARIO_CARACTERISTICAS_PRODUCTO", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO" => $id_producto,
                "NOMBRE_CARACTERISTICA" => $caracteristica["nombre"],
                "VALOR_CARACTERISTICA" => $caracteristica["valor"],
                "USUARIO_CREACION" => $USUARIO
              ]);
            }
          }
        }
      }

      $id_tallas_seleccionadas = array_map(function ($talla) {
        return $talla["id_talla"];
      }, $tallas);
      // Eliminar tallas no seleccionadas logicamente
      $data_update = $database->update(
        "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS",
        ["ARCHIVADO" => 1],
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "ID_PRODUCTO" => $id_producto,
          "ID_TALLA[!]" => $id_tallas_seleccionadas
        ]
      );

      $rows_updated += $data_update->rowCount();

      // upsert tallas seleccionadas
      if (!empty($tallas)) {
        foreach ($tallas as $talla) {
          $ya_registrada = $database->has(
            "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS",
            [
              "ID_INSTANCIA" => $INSTANCIA,
              "ID_PRODUCTO" => $id_producto,
              "ID_TALLA" => $talla["id_talla"],
            ]
          );
          if (!empty($talla["id_talla"])) {
            if (!$ya_registrada) {
              $data_insert = $database->insert(
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS",
                [
                  "ID_INSTANCIA" => $INSTANCIA,
                  "ID_PRODUCTO" => $id_producto,
                  "ID_TALLA" => $talla["id_talla"],
                  "PRECIO_ADICIONAL" => $talla["precio_adicional"] ?? 0,
                  "USUARIO_CREACION" => $USUARIO
                ]
              );
              $rows_updated += $data_insert->rowCount();
            } else {
              // Actualizar precio adicional si la talla ya existe, se sobrescribe el borrado lógico
              $data_update = $database->update(
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS",
                [
                  "PRECIO_ADICIONAL" => $talla["precio_adicional"] ?? 0,
                  "ARCHIVADO" => 0,
                ],
                [
                  "ID_INSTANCIA" => $INSTANCIA,
                  "ID_PRODUCTO" => $id_producto,
                  "ID_TALLA" => $talla["id_talla"]
                ]
              );
              $rows_updated += $data_update->rowCount();
            }
          }
        }
      }

      if ($stock_minimo !== null && $stock_maximo !== null) {
        $existe_almacen = $database->has(
          "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
          [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO" => $id_producto,
            "ARCHIVADO" => 0,
          ]
        );

        if ($existe_almacen) {
          // Actualizar stock mínimo y máximo en todos los almacenes donde esté el producto

            $data_update = $database->update(
              "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
              [
                "STOCK_MINIMO" => $stock_minimo ?? 0,
                "STOCK_MAXIMO" => $stock_maximo ?? 0,
              ],
              [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO" => $id_producto,
                "ARCHIVADO" => 0,
              ]
            );
            
            $rows_updated += $data_update->rowCount();
          }
          // TODO: Si no existe en ningún almacén, no se hace nada por ahora
          // se debe considerar una forma de asignar el producto a un almacén
      }


      if (!empty($insumos)) {
        // Eliminar insumos no seleccionados logicamente
        $ids_insumos_seleccionados = array_map(function ($insumo) {
          return $insumo["id"];
        }, $insumos);

        $data_update = $database->update(
          "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
          ["ARCHIVADO" => 1],
          [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO_PRINCIPAL" => $id_producto,
            "ID_INSUMO[!]" => $ids_insumos_seleccionados
          ]
        );

        $rows_updated += $data_update->rowCount();
      }

      // Actualizar insumos
      if (!empty($insumos)) {
        foreach ($insumos as $insumo) {
          // comprobar si esta registrado el insumo
          $ya_registrado = $database->has(
            "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
            [
              "ID_INSTANCIA" => $INSTANCIA,
              "ID_PRODUCTO_PRINCIPAL" => $id_producto,
              "ID_INSUMO" => $insumo["id"]
            ]
          );

          if ($ya_registrado) {
              /// actualizar insumo existente
              $data_update = $database->update(
                "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
                [
                  "CANTIDAD_NECESARIA" => $insumo["cantidad_necesaria"]?? 0,
                  "ID_UNIDAD_MEDIDA" => $insumo["id_unidad_medida"] ?? null,
                  "OBSERVACIONES" => $insumo["observaciones"]??"",
                  "ES_OPCIONAL" => $insumo["es_opcional"] ?? 0,
                  "ARCHIVADO" => 0,
                ],
                [
                  "ID_INSTANCIA" => $INSTANCIA,
                  "ID_PRODUCTO_PRINCIPAL" => $id_producto,
                  "ID_INSUMO" => $insumo["id"]
                ]
              );
              $rows_updated += $data_update->rowCount();
          } elseif (!empty($insumo["id"])) {
              $data_insert = $database->insert(
                "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
                [
                  "ID_INSTANCIA" => $INSTANCIA,
                  "ID_PRODUCTO_PRINCIPAL" => $id_producto,
                  "ID_INSUMO" => $insumo["id"],
                  "ID_UNIDAD_MEDIDA" => $insumo["id_unidad_medida"] ?? null,
                  "CANTIDAD_NECESARIA" => $insumo["cantidad_necesaria"]?? 0,
                  "OBSERVACIONES" => $insumo["observaciones"]??"",
                  "ES_OPCIONAL" => $insumo["es_opcional"] ?? 0,
                  "USUARIO_CREACION" => $USUARIO,
                ]
              );
              $rows_updated += $data_insert->rowCount();
          }
        }
      }
    }

    $other_returns["count"] = $rows_updated;
    $other_returns["updated"] = $update_producto;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos actualizados correctamente!",
      "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "PUT::/productos_base/update_producto/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo actualizar la información",
        "message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_update_producto_base");

$router->map('DELETE', "$entidad/productos_base/delete_producto/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id = $_REQUEST["id"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_PRODUCTO" => $id
      ]
    );

    if (!$existe) {
      $codigo_error = "ERR-000000000 | Registro no encontrado";
      $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    $data_update = $database->update(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      [
        "ARCHIVADO" => 1
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_PRODUCTO" => $id
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = $data_update->rowCount();
    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos eliminados correctamente!",
      "message" => "Se ha(n) eliminado " . $other_returns["count"] . " registro(s)",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "DELETE::/productos/delete_producto/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo eliminar la información",
        "message" => "No se pudo eliminar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_delete_producto_base");

$router->map('GET', "$entidad/productos_almacen/get_stock/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $id_producto = $_REQUEST["id_producto"];
  $id_almacen = $_REQUEST["id_almacen"];

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_producto, $id_almacen, &$stock) {
    $stock = $database->get(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      "*",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_PRODUCTO" => $id_producto,
        "ID_ALMACEN" => $id_almacen
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
    }

    return true;
  }, true);

  if (!$mensaje_error) {
    // Si no existe el registro, retornar stock 0
    if (!$stock) {
      $stock = [
        "STOCK_ACTUAL" => 0
      ];
    }

    $response = [
      "response" => "success",
      "title" => "¡Stock obtenido correctamente!",
      "message" => "Se ha obtenido el stock correctamente",
      "data" => $stock
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "GET::/productos_almacen/get_stock/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo obtener el stock",
        "message" => "No se pudo obtener el stock <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo obtener el stock",
        "message" => "No se pudo obtener el stock. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_get_stock");

$router->map('POST', "$entidad/productos_almacen/entrada_stock/", function () {
  global $database, $INSTANCIA, $USUARIO;

  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $json_stock = file_get_contents("php://input");
  $insert_stock = json_decode($json_stock, true);

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_stock, &$other_returns) {
    if (!isset($insert_stock["ID_PRODUCTO"]) || !isset($insert_stock["ID_ALMACEN"])) {
      $codigo_error = "ERR-000000000 | Faltan campos obligatorios";
      $mensaje_error = "El endpoint requiere los campos ID_PRODUCTO e ID_ALMACEN";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
    }

    // Verificar si ya existe stock para este producto en este almacén
    $existe = $database->has(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"],
        "ID_ALMACEN" => $insert_stock["ID_ALMACEN"]
      ]
    );

    if ($existe) {
      // Actualizar stock existente
      $stock_datos = $database->get(
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
        [
          "STOCK_ACTUAL",
          "STOCK_DISPONIBLE",
          "STOCK_RESERVADO"
        ],
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "ARCHIVADO" => 0,
          "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"],
          "ID_ALMACEN" => $insert_stock["ID_ALMACEN"]
        ]
      );

      $stock_actual_anterior = $stock_datos["STOCK_ACTUAL"];
      $stock_disponible_anterior = $stock_datos["STOCK_DISPONIBLE"];
      $stock_reservado_actual = $stock_datos["STOCK_RESERVADO"];

      $nuevas_existencias = $stock_actual_anterior + $insert_stock["CANTIDAD"];
      $nuevo_disponible = $stock_disponible_anterior + $insert_stock["CANTIDAD"];

      $data_update = $database->update(
        "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
        [
          "STOCK_ACTUAL" => $nuevas_existencias,
          "STOCK_DISPONIBLE" => $nuevo_disponible,
          "USUARIO_ACTUALIZACION" => $USUARIO
        ],
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "ARCHIVADO" => 0,
          "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"],
          "ID_ALMACEN" => $insert_stock["ID_ALMACEN"]
        ]
      );

      // Registrar movimiento de entrada
      $folio_movimiento = "ENT-" . date('Ymd') . "-" . str_pad($database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA]) + 1, 4, "0", STR_PAD_LEFT);

      $movimiento_data = [
        "ID_INSTANCIA" => $INSTANCIA,
        "FOLIO_MOVIMIENTO" => $folio_movimiento,
        "ID_ALMACEN" => $insert_stock["ID_ALMACEN"],
        "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"],
        "TIPO_MOVIMIENTO" => "ENTRADA",
        "MOTIVO_MOVIMIENTO" => "ENTRADA_MANUAL",
        "STOCK_ANTERIOR" => $stock_actual_anterior,
        "RESERVA_ANTERIOR" => $stock_reservado_actual,
        "CANTIDAD" => $insert_stock["CANTIDAD"],
        "CANTIDAD_RESERVA" => 0,
        "STOCK_POSTERIOR" => $nuevas_existencias,
        "RESERVA_POSTERIOR" => $stock_reservado_actual,
        "DISPONIBLE_POSTERIOR" => $nuevo_disponible,
        "COSTO_UNITARIO" => 0,
        "COSTO_TOTAL" => 0,
        "OBSERVACIONES" => "Entrada manual de stock",
        "USUARIO_MOVIMIENTO" => $USUARIO,
        "FECHA_HORA_MOVIMIENTO" => date('Y-m-d H:i:s'),
        "USUARIO_CREACION" => $USUARIO
      ];

      $database->insert("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", $movimiento_data);

      $other_returns["accion"] = "actualizado";
      $other_returns["existencias_anteriores"] = $stock_actual_anterior;
      $other_returns["disponible_anterior"] = $stock_disponible_anterior;
      $other_returns["existencias_nuevas"] = $nuevas_existencias;
      $other_returns["disponible_nuevo"] = $nuevo_disponible;
      $other_returns["folio_movimiento"] = $folio_movimiento;
    } else {
      // Crear nuevo registro de stock
      $cantidad_entrada = $insert_stock["CANTIDAD"];
      $insert_stock["ID_INSTANCIA"] = $INSTANCIA;
      $insert_stock["STOCK_ACTUAL"] = $cantidad_entrada;
      $insert_stock["STOCK_DISPONIBLE"] = $cantidad_entrada;
      $insert_stock["STOCK_RESERVADO"] = 0;
      $insert_stock["USUARIO_CREACION"] = $USUARIO;
      unset($insert_stock["CANTIDAD"]);

      // Obtener el PRECIO_VENTA del producto para asignarlo al almacén
      $producto_base = $database->get(
        "TBL_DHONOR_INVENTARIO_PRODUCTOS",
        ["PRECIO_VENTA"],
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "ARCHIVADO" => 0,
          "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"]
        ]
      );

      // Asignar PRECIO_VENTA_ALMACEN (si no existe, poner 0)
      $insert_stock["PRECIO_VENTA_ALMACEN"] = $producto_base && $producto_base["PRECIO_VENTA"] ? floatval($producto_base["PRECIO_VENTA"]) : 0;

      $data_insert = $database->insert("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", $insert_stock);

      // Registrar movimiento de entrada para nuevo stock
      $folio_movimiento = "ENT-" . date('Ymd') . "-" . str_pad($database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA]) + 1, 4, STR_PAD_LEFT);

      $movimiento_data = [
        "ID_INSTANCIA" => $INSTANCIA,
        "FOLIO_MOVIMIENTO" => $folio_movimiento,
        "ID_ALMACEN" => $insert_stock["ID_ALMACEN"],
        "ID_PRODUCTO" => $insert_stock["ID_PRODUCTO"],
        "TIPO_MOVIMIENTO" => "ENTRADA",
        "MOTIVO_MOVIMIENTO" => "ENTRADA_MANUAL",
        "STOCK_ANTERIOR" => 0,
        "RESERVA_ANTERIOR" => 0,
        "CANTIDAD" => $cantidad_entrada,
        "CANTIDAD_RESERVA" => 0,
        "STOCK_POSTERIOR" => $cantidad_entrada,
        "RESERVA_POSTERIOR" => 0,
        "DISPONIBLE_POSTERIOR" => $cantidad_entrada,
        "COSTO_UNITARIO" => 0,
        "COSTO_TOTAL" => 0,
        "OBSERVACIONES" => "Primera entrada de stock",
        "USUARIO_MOVIMIENTO" => $USUARIO,
        "FECHA_HORA_MOVIMIENTO" => date('Y-m-d H:i:s'),
        "USUARIO_CREACION" => $USUARIO
      ];

      $database->insert("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", $movimiento_data);

      $other_returns["accion"] = "creado";
      $other_returns["existencias_nuevas"] = $cantidad_entrada;
      $other_returns["disponible_nuevo"] = $cantidad_entrada;
      $other_returns["folio_movimiento"] = $folio_movimiento;
    }

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      $other_returns["query"] = $database->last();
      return false;
    }

    $other_returns["count"] = isset($data_update) ? $data_update->rowCount() : $data_insert->rowCount();
    $other_returns["inserted"] = $insert_stock;

    return true;
  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Stock actualizado correctamente!",
      "message" => "Se ha actualizado el stock correctamente",
      "data" => $other_returns
    ];
  } else {
    $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
      $database->insert(
        "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
        [
          "ID_INSTANCIA" => $INSTANCIA,
          "TIPO" => $tipo_error,
          "CODIGO" => $codigo_error,
          "DESCRIPCION" => $mensaje_error,
          "RUTA_SERVICIO" => "POST::/productos_almacen/entrada_stock/",
          "UBICACION_ARCHIVO" => "dhonor-inventario.php",
          "USUARIO_INCIDENCIA" => $USUARIO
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
    }, true);

    if ($respuesta_log_errores) {
      $response = [
        "response" => "error",
        "title" =>  "No se pudo actualizar el stock",
        "message" => "No se pudo actualizar el stock <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
      ];
    } else {
      $response = [
        "response" => "error",
        "title" => "No se pudo actualizar el stock",
        "message" => "No se pudo actualizar el stock. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
      ];
    }
  }

  print_r(json_encode($response));
}, $entidad . "_inventario_entrada_stock");

$router->map('PUT', "$entidad/productos_almacen/update_precio_venta/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $update_data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_data, &$other_returns)
    {
        if(!isset($update_data["ID_PRODUCTO"]) || !isset($update_data["ID_ALMACEN"]))
        {
            $codigo_error = "ERR-000000000 | Faltan campos obligatorios";
            $mensaje_error = "El endpoint requiere los campos ID_PRODUCTO e ID_ALMACEN";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($update_data["PRECIO_VENTA_ALMACEN"]) || $update_data["PRECIO_VENTA_ALMACEN"] < 0)
        {
            $codigo_error = "ERR-000000000 | Precio inválido";
            $mensaje_error = "El precio de venta debe ser un valor válido mayor o igual a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_PRODUCTO" => $update_data["ID_PRODUCTO"],
                                        "ID_ALMACEN" => $update_data["ID_ALMACEN"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe este producto en el almacén especificado o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update_result = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                                            [
                                                "PRECIO_VENTA_ALMACEN" => $update_data["PRECIO_VENTA_ALMACEN"],
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID_PRODUCTO" => $update_data["ID_PRODUCTO"],
                                                "ID_ALMACEN" => $update_data["ID_ALMACEN"]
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

        $other_returns["count"] = $data_update_result->rowCount();
        $other_returns["precio_anterior"] = $update_data["PRECIO_VENTA_ALMACEN"];
        $other_returns["precio_nuevo"] = $update_data["PRECIO_VENTA_ALMACEN"];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Precio actualizado correctamente!",
                        "message" => "Se ha actualizado el precio del almacén correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/productos_almacen/update_precio_venta/",
                                    "UBICACION_ARCHIVO" => "dhonor-inventario.php",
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
                            "title" =>  "No se pudo actualizar el precio",
                            "message" => "No se pudo actualizar el precio <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar el precio",
                            "message" => "No se pudo actualizar el precio. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_inventario_productos_almacen_update_precio_venta");

//UPLOAD DE IMÁGENES
$router->map('POST', "$entidad/upload_by_name/", function () {
  global $database, $TOKEN, $INSTANCIA, $global_repopath;

  $output_dir = $global_repopath . "/kubotix/inventario-productos";

  if (isset($_FILES["myFile"])) {
    $response = array();

    if (!is_array($_FILES["myFile"]["name"])) {
      set_time_limit(0);

      // DEFAULT NAME
      $file = $_FILES["myFile"]["name"];

      // CHANGE NAME
      if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
        $file = $_REQUEST["name"];
      }

      // VALIDATE NAME
      if ($file == "") {
        $response["response"] = "error";
        $response["message"] = "No se pudo guardar el archivo";
        echo json_encode($response);
        die();
      }

      // FORMAT NAME
      $fileName = str_replace(" ", "_", $file);
      $ext = pathinfo($fileName, PATHINFO_EXTENSION);
      $fileName = str_replace(".webp", "", $fileName);
      $fileName = $fileName . md5(date("YmdHisu") . uniqid()) . "." . $ext;

      // CHECK IF FILE EXISTS
      if (file_exists($output_dir . "/" . $fileName)) {
        $response["response"] = "error";
        $response["message"] = "El archivo ya existe";
        echo json_encode($response);
        die();
      }

      $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

      if ($moved) {
        $response["response"] = "ok";
        $response["message"] = "El archivo se ha guardado correctamente";
        $response["filename"] = $fileName;
        echo json_encode($response);
      } else {
        $response["response"] = "error";
        $response["message"] = "No se guardó el archivo";
        echo json_encode($response);
      }
    } else {
      $response["response"] = "error";
      $response["message"] = "No se aceptan multiples archivos";
      echo json_encode($response);
      die();
    }
  }
}, $entidad . "_inventario_upload_by_name");


// ENDPOINT PARA OBTENER PRODUCTOS CON STOCK FUERA DE RANGO MINIMO-MAXIMO

$router->map('GET', "$entidad/productos_base/stock_fuera_rango/", function (){
  global $database, $INSTANCIA, $USUARIO;
  // fuera_minimo, fuera_maximo deben ser 1 o true para activar el filtro
  $fuera_maximo = isset($_REQUEST["fuera_maximo"]) ? $_REQUEST["fuera_maximo"] : null;

  $fuera_minimo = isset($_REQUEST["fuera_minimo"]) ? $_REQUEST["fuera_minimo"] : null;


  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $fuera_maximo, $fuera_minimo, &$productos) {

    if ($fuera_maximo && $fuera_minimo) {
      $where_sql = " WHERE (pa.STOCK_ACTUAL > pa.STOCK_MAXIMO OR pa.STOCK_ACTUAL < pa.STOCK_MINIMO) ";
    } else if ($fuera_maximo) {
      $where_sql = " WHERE pa.STOCK_ACTUAL > pa.STOCK_MAXIMO ";
    } else if ($fuera_minimo) {
      $where_sql = " WHERE pa.STOCK_ACTUAL < pa.STOCK_MINIMO ";
    } else {
      $where_sql = "";
    }

    $productos = $database->query(
      "
            SELECT 
                p.ID_PRODUCTO,
                p.SKU,
                p.NOMBRE,
                p.TIPO_PRODUCTO,
                p.ID_CATEGORIA,
                p.ID_PROVEEDOR,
                p.PRECIO_VENTA,
                c.NOMBRE_CATEGORIA as CATEGORIA_NOMBRE,
                pr.NOMBRE_COMERCIAL as PROVEEDOR_NOMBRE,
                a.NOMBRE as ALMACEN_NOMBRE,
                pa.STOCK_MINIMO,
                pa.STOCK_ACTUAL,
                pa.STOCK_MAXIMO,
                CASE
                    WHEN pa.STOCK_ACTUAL > pa.STOCK_MAXIMO THEN 'SOBRANTE'
                    WHEN pa.STOCK_ACTUAL < pa.STOCK_MINIMO THEN 'FALTANTE'
                    WHEN pa.STOCK_ACTUAL BETWEEN pa.STOCK_MINIMO AND pa.STOCK_MAXIMO THEN 'NORMAL'
                    ELSE 'SIN DEFINIR'
                END AS ESTADO_STOCK
            FROM TBL_DHONOR_INVENTARIO_PRODUCTOS p
            LEFT JOIN TBL_DHONOR_CATALOGOS_CATEGORIAS c ON p.ID_CATEGORIA = c.ID_CATEGORIA
            LEFT JOIN TBL_DHONOR_COMPRAS_PROVEEDORES pr ON p.ID_PROVEEDOR = pr.ID_PROVEEDOR
            LEFT JOIN TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN pa ON p.ID_PRODUCTO = pa.ID_PRODUCTO AND pa.ID_INSTANCIA = " . $INSTANCIA . " AND pa.ARCHIVADO = 0
            LEFT JOIN TBL_DHONOR_INVENTARIO_ALMACENES a ON pa.ID_ALMACEN = a.ID_ALMACEN
            " . $where_sql . "
            ORDER BY p.SKU ASC"
    )->fetchAll();

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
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
      "message" => "Se han obtenido los productos correctamente",
      "data" => $productos,
    ];
  } else
  {
    $response = [
      "response" => "error",
      "title" => "No se pudo obtener la información",
      "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
    ];
  }

  print_r(json_encode($response));
}, $entidad . "_stock_fuera_rango");


//<-- endpoint para insumos -->
$router->map('GET', "$entidad/insumos/", function (){
  global $database, $INSTANCIA, $USUARIO;
  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $response = null;
  $insumos_output = [];

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insumos_output) {

    $insumos = $database->select(
      "TBL_DHONOR_INVENTARIO_PRODUCTOS",
      [
        "ID_PRODUCTO",
        "SKU",
        "NOMBRE",
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "TIPO_PRODUCTO" => "Insumo",
      ]
    );
    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
    }

    // dar formato a los datos para el front
    foreach ($insumos as $insumo) {
      $insumos_output[] = [
        "id" => $insumo["ID_PRODUCTO"],
        "sku" => $insumo["SKU"],
        "nombre" => $insumo["NOMBRE"],
      ];
    }

  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido los insumos correctamente",
      "data" => $insumos_output,
    ];
  } else
  {
    $response = [
      "response" => "error",
      "title" => "No se pudo obtener la información",
      "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
    ];
  }
  print_r(json_encode($response));
}, $entidad . "_insumos");



$router->map('GET', "$entidad/insumos/get_insumos/", function (){
  global $database, $INSTANCIA, $USUARIO;
  $codigo_error = null;
  $mensaje_error = null;
  $tipo_error = null;

  $id = isset($_REQUEST["id"]) ? $_REQUEST["id"] : null;

  $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insumos , $id) {

    $insumos = $database->select(
      "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
      [ // joins
        "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_INSUMO" => "ID_PRODUCTO"],
        "[>]TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA" => ["ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
      ],
      [
        "ID_INSUMO (ID)",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU (SKU)",
        "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE (NOMBRE)",
        "CANTIDAD_NECESARIA",
        "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.ABREVIATURA (UNIDAD_MEDIDA)",
        "OBSERVACIONES",
        "ES_OPCIONAL",
      ],
      [
        "ID_PRODUCTO_PRINCIPAL" => $id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
      ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
      $codigo_error = "BD-000000000 | " . $error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
    }

  }, true);

  if (!$mensaje_error) {
    $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido los insumos correctamente",
      "data" => $insumos,
    ];
  } else
  {
    $response = [
      "response" => "error",
      "title" => "No se pudo obtener la información",
      "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
    ];
  }
  print_r(json_encode($response));
}, $entidad . "_get_insumos");

// ================ BITÁCORA DE MOVIMIENTOS =================

$router->map('GET', "$entidad/bitacora_movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$movimientos)
    {
        $fecha_inicial = isset($_REQUEST["fecha_inicial"]) ? $_REQUEST["fecha_inicial"] : null;
        $fecha_final = isset($_REQUEST["fecha_final"]) ? $_REQUEST["fecha_final"] : null;
        $tipo_movimiento = isset($_REQUEST["tipo_movimiento"]) ? $_REQUEST["tipo_movimiento"] : null;
        $id_almacen = isset($_REQUEST["id_almacen"]) ? $_REQUEST["id_almacen"] : null;
        $id_producto = isset($_REQUEST["id_producto"]) ? $_REQUEST["id_producto"] : null;
        $busqueda_global = isset($_REQUEST["busqueda_global"]) ? trim($_REQUEST["busqueda_global"]) : null;

        $where_conditions = [
            "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ARCHIVADO" => 0
        ];

        if($fecha_inicial && $fecha_final)
        {
            $where_conditions["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO[>=]"] = $fecha_inicial;
            $where_conditions["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO[<=]"] = $fecha_final;
        }

        if($tipo_movimiento)
        {
            $where_conditions["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.TIPO_MOVIMIENTO"] = $tipo_movimiento;
        }

        if($id_almacen)
        {
            $where_conditions["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_ALMACEN"] = $id_almacen;
        }

        if($id_producto)
        {
            $where_conditions["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_PRODUCTO"] = $id_producto;
        }

        if($busqueda_global && $busqueda_global !== "")
        {
            $where_conditions["OR"] = [
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU[~]" => $busqueda_global,
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE[~]" => $busqueda_global,
                "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda_global
            ];
        }

        // Primero verificar si hay movimientos
        $total_movimientos = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", 
                                                  [
                                                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                                                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                                                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES(almacen_destino)" => ["ID_ALMACEN_DESTINO" => "ID_ALMACEN"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_MOVIMIENTO" => "ID"]
                                                  ],
                                                  "*",
                                                  $where_conditions_simple
            );
        
        // Si hay error en el count, intentar sin filtros de fecha para debug
        if($total_movimientos === null)
        {
            $where_conditions_simple = [
                "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ARCHIVADO" => 0
            ];
            
            // Incluir búsqueda global en el fallback también
            if($busqueda_global && $busqueda_global !== "")
            {
                $where_conditions_simple["OR"] = [
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU[~]" => $busqueda_global,
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE[~]" => $busqueda_global,
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda_global
                ];
            }
            
            $total_movimientos = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", 
                                                  [
                                                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                                                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                                                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES(almacen_destino)" => ["ID_ALMACEN_DESTINO" => "ID_ALMACEN"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_MOVIMIENTO" => "ID"]
                                                  ],
                                                  "*",
                                                  $where_conditions_simple
            );
        }
        
        if($total_movimientos > 0)
        {
            $movimientos = $database->select(
                "TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
                [
                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES(almacen_destino)" => ["ID_ALMACEN_DESTINO" => "ID_ALMACEN"],
                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_MOVIMIENTO" => "ID"]
                ],
                [
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FOLIO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.TIPO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.MOTIVO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.STOCK_ANTERIOR",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.STOCK_POSTERIOR",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.CANTIDAD",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.COSTO_UNITARIO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.COSTO_TOTAL",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.DOCUMENTO_REFERENCIA",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.OBSERVACIONES",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(ALMACEN_ORIGEN)",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
                    "almacen_destino.NOMBRE(ALMACEN_DESTINO)",
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)"
                ],
                array_merge($where_conditions, [
                    "ORDER" => ["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO" => "DESC"]
                ])
            );
        }
        else
        {
            $movimientos = [];
        }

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
            "message" => "Se han obtenido los movimientos correctamente",
            "data" => $movimientos,
            "debug" => [
                "total_movimientos" => $total_movimientos,
                "where_conditions" => $where_conditions,
                "fecha_inicial" => isset($_REQUEST["fecha_inicial"]) ? $_REQUEST["fecha_inicial"] : null,
                "fecha_final" => isset($_REQUEST["fecha_final"]) ? $_REQUEST["fecha_final"] : null,
                "tipo_movimiento" => isset($_REQUEST["tipo_movimiento"]) ? $_REQUEST["tipo_movimiento"] : null,
                "id_almacen" => isset($_REQUEST["id_almacen"]) ? $_REQUEST["id_almacen"] : null,
                "instancia" => $INSTANCIA,
                "usuario" => $USUARIO,
                "error_info" => $database->error()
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
                                    "RUTA_SERVICIO" => "GET::/bitacora_movimientos/",
                                    "UBICACION_ARCHIVO" => "dhonor-inventario.php",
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
}, $entidad."_bitacora_movimientos");

//============== INSERTAR MERMA DE PRODUCTOS =================
$router->map('POST', "$entidad/productos/salida_mercancia_merma/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, &$id_movimiento_insertado, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {
        $required_fields = ['ID_PRODUCTO', 'ID_ALMACEN', 'CANTIDAD', 'COMENTARIOS'];
        foreach ($required_fields as $field)
        {
            if (!isset($data[$field]) || $data[$field] === '')
            {
                $codigo_error = "ERR-000000001";
                $mensaje_error = "El campo ".$field." es obligatorio";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $producto_bd = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTOS", "*",
                                        [
                                            "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto_bd)
        {
            $codigo_error = "ERR-000000002";
            $mensaje_error = "El producto no existe";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $producto_almacen = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                            [
                                                "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                                "ID_ALMACEN" => $data["ID_ALMACEN"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto_almacen)
        {
            $codigo_error = "ERR-000000003";
            $mensaje_error = "No existe el producto en el almacén indicado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(floatval($producto_almacen["STOCK_DISPONIBLE"]) < floatval($data["CANTIDAD"]))
        {
            $codigo_error = "ERR-000000004";
            $mensaje_error = "No puedes quitar más existencias de las disponibles: ".$producto_almacen["STOCK_DISPONIBLE"];
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $nuevo_stock_actual = floatval($producto_almacen["STOCK_ACTUAL"]) - floatval($data["CANTIDAD"]);
        $nuevo_stock_disponible = floatval($producto_almacen["STOCK_DISPONIBLE"]) - floatval($data["CANTIDAD"]);

        $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                            [
                                "STOCK_ACTUAL" => $nuevo_stock_actual,
                                "STOCK_DISPONIBLE" => $nuevo_stock_disponible,
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                            ],
                            [
                                "ID_INVENTARIO" => $producto_almacen["ID_INVENTARIO"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $folio_movimiento = "MERMA-" . date('Ymd') . "-" . str_pad($database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA]) + 1, 4, "0", STR_PAD_LEFT);

        $registro_bitacora = $database->insert("TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "FOLIO_MOVIMIENTO" => $folio_movimiento,
                                                    "ID_ALMACEN" => $data["ID_ALMACEN"],
                                                    "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                                    "TIPO_MOVIMIENTO" => "SALIDA",
                                                    "MOTIVO_MOVIMIENTO" => "MERMA",
                                                    "STOCK_ANTERIOR" => $producto_almacen["STOCK_ACTUAL"],
                                                    "RESERVA_ANTERIOR" => $producto_almacen["STOCK_RESERVADO"],
                                                    "CANTIDAD" => $data["CANTIDAD"],
                                                    "CANTIDAD_RESERVA" => 0,
                                                    "STOCK_POSTERIOR" => $nuevo_stock_actual,
                                                    "RESERVA_POSTERIOR" => $producto_almacen["STOCK_RESERVADO"],
                                                    "DISPONIBLE_POSTERIOR" => $nuevo_stock_disponible,
                                                    "COSTO_UNITARIO" => $producto_almacen["COSTO_PROMEDIO"] ?? 0,
                                                    "COSTO_TOTAL" => floatval($producto_almacen["COSTO_PROMEDIO"] ?? 0) * floatval($data["CANTIDAD"]),
                                                    "ID_ALMACEN_DESTINO" => null,
                                                    "DOCUMENTO_REFERENCIA" => null,
                                                    "ID_ORDEN_VENTA" => null,
                                                    "ID_ORDEN_FABRICACION" => null,
                                                    "OBSERVACIONES" => $data["COMENTARIOS"],
                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                    "FECHA_HORA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_CREACION" => date("Y-m-d H:i:s")
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_movimiento_insertado = $database->id();

        if(isset($data["ARCHIVOS"]) && is_array($data["ARCHIVOS"]))
        {
            foreach ($data["ARCHIVOS"] as $archivo)
            {
                $resultado = $database->insert("TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_MOVIMIENTO" => $id_movimiento_insertado,
                                                    "NOMBRE_EVIDENCIA" => $archivo["IDENTIFICADOR"],
                                                    "EVIDENCIA" => $archivo["NOMBRE_REPOSITORIO"],
                                                    "EXISTENCIA_NUEVA" => $nuevo_stock_actual,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_CREACION" => date("Y-m-d H:i:s")
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000005 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Registro de merma exitoso!",
                        "message" => "La merma ha sido registrada con éxito"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/productos/salida_mercancia_merma/",
                                    "UBICACION_ARCHIVO" => "dhonor-inventario.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo registrar la merma",
                            "message" => "No se pudo registrar la merma <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo registrar la merma",
                            "message" => "No se pudo registrar la merma. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_productos_salida_mercancia_merma");

//============== //UPLOAD DE ARCHIVOS PARA EVIDENCIAS DE MERMAS =================
$router->map('POST', "$entidad/upload_archivos/", function()
{
    global $global_repopath;
    $carpeta = "";

    switch($_REQUEST["folder"])
    {
        case 'g':
            $carpeta = "inventario-generales";
            break;
        case 'evidencias':
            $carpeta = "inventario-evidencias";
            break;
        default:
            $response["response"] = "error";
            $response["message"] = "Carpeta no disponible";
            echo json_encode($response);
            die();
    }

    $output_dir = $global_repopath."/dhonor/".$carpeta;

    if(!file_exists($output_dir))
    {
        mkdir($output_dir, 0777, true);
    }

    if(isset($_FILES["myFile"]))
    {
        $response = array();

        if(!is_array($_FILES["myFile"]["name"]))
        {
            set_time_limit(0);

            $file = $_FILES["myFile"]["name"];

            if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "")
            {
                $file = $_REQUEST["name"];
            }

            if ($file == "")
            {
                $response["response"] = "error";
                $response["message"] = "No se pudo guardar el archivo";
                echo json_encode($response);
                die();
            }

            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".webp", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

            if (file_exists($output_dir . "/" . $fileName))
            {
                $response["response"] = "error";
                $response["message"] = "El archivo ya existe";
                echo json_encode($response);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if ($moved)
            {
                $response["response"] = "ok";
                $response["message"] = "El archivo se ha guardado correctamente";
                $response["filename"] = $fileName;
                echo json_encode($response);
            }
            else
            {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
                echo json_encode($response);
            }
        }
        else
        {
            $response["response"] = "error";
            $response["message"] = "No se aceptan multiples archivos";
            echo json_encode($response);
            die();
        }
    }
}, $entidad."_upload_archivos_inventario");


$router->map('GET', "$entidad/tipos_movimiento/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tipos_movimiento)
    {
        $tipos_movimiento = $database->select(
            "TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
            [
                "TIPO_MOVIMIENTO"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "GROUP" => "TIPO_MOVIMIENTO",
                "ORDER" => ["TIPO_MOVIMIENTO" => "ASC"]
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los tipos de movimiento correctamente",
            "data" => $tipos_movimiento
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

    print_r(json_encode($response));
}, $entidad."_tipos_movimiento");

$router->map('GET', "$entidad/debug_movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$debug_info)
    {
        // Verificar si la tabla existe y tiene datos
        $total_tabla = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS");
        $total_instancia = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA]);
        $total_activos = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        
        // Obtener algunos registros de muestra
        $muestra_registros = $database->select("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "LIMIT" => 5
        ]);

        $debug_info = [
            "total_tabla" => $total_tabla,
            "total_instancia" => $total_instancia,
            "total_activos" => $total_activos,
            "instancia" => $INSTANCIA,
            "usuario" => $USUARIO,
            "muestra_registros" => $muestra_registros,
            "error_info" => $database->error()
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "Debug información",
            "message" => "Información de debug obtenida",
            "data" => $debug_info
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "Error en debug",
            "message" => $mensaje_error,
            "data" => $debug_info
        ];
    }

    print_r(json_encode($response));
}, $entidad."_debug_movimientos");


// ================ CORREO ALERTA_STOCK_ALTA ======================
$router->map('POST', "$entidad/enviar_correo_stock_alto/", function () {
  global $database, $mailjet, $mailjet_resources, $INSTANCIA, $USUARIO, $global_clevercloudpath;

  // Consulta para obtener productos con stock alto
  $data = $database->query(
      "
      SELECT 
        p.SKU as sku,
        p.NOMBRE as nombre,
        a.NOMBRE as almacen,
        pr.NOMBRE_COMERCIAL as proveedor,
        pa.STOCK_ACTUAL as existencias,
        pa.STOCK_MAXIMO as umbral_max, 
        CASE
          WHEN pa.STOCK_MAXIMO = 0 THEN 'Sin definir'
          ELSE 'Definido'
        END AS estado_umbral
        FROM TBL_DHONOR_INVENTARIO_PRODUCTOS p
        LEFT JOIN TBL_DHONOR_COMPRAS_PROVEEDORES pr ON p.ID_PROVEEDOR = pr.ID_PROVEEDOR
        LEFT JOIN TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN pa ON p.ID_PRODUCTO = pa.ID_PRODUCTO AND pa.ID_INSTANCIA = " . $INSTANCIA . "
        AND pa.ARCHIVADO = 0
        LEFT JOIN TBL_DHONOR_INVENTARIO_ALMACENES a ON pa.ID_ALMACEN = a.ID_ALMACEN
        WHERE pa.STOCK_ACTUAL > pa.STOCK_MAXIMO
        AND p.ARCHIVADO = 0
        AND p.ID_INSTANCIA = " . $INSTANCIA . "
        ORDER BY p.SKU ASC"
      )->fetchAll();


  if (empty($data)) {
    echo json_encode([
      "response" => "success", 
      "message" => "No hay productos con existencias altas.",
    ]);
    return;
  }

  $total_productos = count($data);
  $vista_incompleta = ($total_productos > 20);
  $datos_correo = $vista_incompleta ? array_slice($data, 0, 20) : $data;
  $adjuntar_excel = ($total_productos > 1);

  // Construir contenido HTML del correo
  $fecha_actual = date("d/m/Y");
  $tableRows = "";
  $enlace_inventario = $global_clevercloudpath . "/?view=dhonor_inventario-productos&menu=dhonor_inventario-productos";
  foreach ($datos_correo as $producto) {
    $tableRows .= "<tr>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['sku']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['nombre']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['almacen']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['existencias']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['umbral_max']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['estado_umbral']}</td>
            </tr>";
  }

  $mensaje_adicional = $vista_incompleta
    ? "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se muestran solo 20 de $total_productos productos. Se adjunta Excel con la información completa.</p>"
    : "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se adjunta Excel con la información completa de los productos.</p>";

  $htmlContent = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f8f8f8;'>
                <h2 style='color: #d9534f; text-align: center;'>📦 Alerta de Existencias Altas – {$fecha_actual}</h2>
                <p style='text-align: center;'>Los siguientes productos han superado el umbral máximo de stock establecido:</p>

                ".$mensaje_adicional."

                <div style='display: flex; justify-content: center; width: 100%; margin: 0 auto;'>
                  <table style='width: 100%; border-collapse: collapse; margin: 10px auto;'>
                  <thead>
                    <tr style='background-color: #d9534f; color: white;'>
                    <th style='padding: 8px; border: 1px solid #ddd;'>SKU</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Almacén</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Existencias</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Umbral Máx.</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Estado Umbral</th>
                    </tr>
                  </thead>
                  <tbody>
                    $tableRows
                  </tbody>
                  </table>
                </div>
    
                <p style='text-align: center; margin-top: 20px; font-style: italic;'>Por favor, revisa estos productos para evitar sobrestock.</p>
    
                <p style='text-align: center; font-size: 12px; color: #666; margin-top: 20px;'>Para más detalles, accede a tu panel de administración.</p>
    
                <div style='text-align: center; margin-top: 15px;'>
                    <a href='$enlace_inventario' style='background-color: #d9534f; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold; display: inline-block;'>Ir al panel de inventario</a>
                </div>
            </div>
        ";

  // Preparar adjunto CSV si es necesario
  $attachment = null;
  if ($adjuntar_excel) {
    $csv_content = "Producto,Almacén,Existencias,Umbral Máximo,Estado Umbral\n";
    foreach ($data as $producto) {
      $nombre_producto = str_replace('"', '""', $producto['nombre']);
      $nombre_almacen = str_replace('"', '""', $producto['almacen']);
      $estado_umbral = str_replace('"', '""', $producto['estado_umbral']);
      $csv_content .= "\"$nombre_producto\",\"$nombre_almacen\",{$producto['existencias']},{$producto['umbral_max']},\"$estado_umbral\"\n";
    }

    $temp_file = tempnam(sys_get_temp_dir(), 'stock_alto_');
    file_put_contents($temp_file, $csv_content);

    $attachment = [
      'ContentType' => 'text/csv',
      'Filename' => "alerta_stock_alto_" . date("Ymd_His") . ".csv",
      'Base64Content' => base64_encode(file_get_contents($temp_file))
    ];

    unlink($temp_file);
  }

  $correo_cliente = "210300543@ucaribe.edu.mx";

  // Configurar y enviar correo
  $body = [
    'Messages' => [
      [
        'From' => [
          'Email' => 'noreply@clevertechnology.com.mx',
          'Name' => 'Sistema de Inventario'
        ],
        'To' => [
          [
            'Email' => $correo_cliente,
            'Name' => "Prueba"
          ]
        ],
        'Subject' => "⚠️ Alerta: Existencias por encima del umbral - {$fecha_actual}",
        'HTMLPart' => $htmlContent
      ]
    ]
  ];

  if ($attachment) {
    $body['Messages'][0]['Attachments'] = [$attachment];
  }

  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
  $mail_response = $email_result->getData();

  $response = $email_result->success()
    ? [
      "response" => "success",
      "message" => "Correo de alerta por existencias altas enviado correctamente.",
      "total_productos" => $total_productos,
      "excel_adjunto" => $adjuntar_excel,
      "mailjet" => $mail_response
    ]
    : [
      "response" => "error",
      "message" => "Error al enviar el correo de alerta por existencias altas.",
      "mailjet" => $mail_response
    ];

  print_r(json_encode($response));
}, $entidad . "_enviar_correo_stock_alto");

// ================ CORREO ALERTA_STOCK_BAJO ======================
$router->map('POST', "$entidad/enviar_correo_stock_bajo/", function () {
  global $database, $mailjet, $mailjet_resources, $INSTANCIA, $USUARIO, $correo_cliente, $global_clevercloudpath;

  // Consulta para obtener productos con stock bajo
  $data = $database->query(
      "
      SELECT 
        p.SKU as sku,
        p.NOMBRE as nombre,
        a.NOMBRE as almacen,
        pr.NOMBRE_COMERCIAL as proveedor,
        pa.STOCK_ACTUAL as existencias,
        pa.STOCK_MINIMO as umbral_min, 
        CASE
          WHEN pa.STOCK_MAXIMO = 0 THEN 'Sin definir'
          ELSE 'Definido'
        END AS estado_umbral
        FROM TBL_DHONOR_INVENTARIO_PRODUCTOS p
        LEFT JOIN TBL_DHONOR_COMPRAS_PROVEEDORES pr ON p.ID_PROVEEDOR = pr.ID_PROVEEDOR
        LEFT JOIN TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN pa ON p.ID_PRODUCTO = pa.ID_PRODUCTO AND pa.ID_INSTANCIA = " . $INSTANCIA . "
        AND pa.ARCHIVADO = 0
        LEFT JOIN TBL_DHONOR_INVENTARIO_ALMACENES a ON pa.ID_ALMACEN = a.ID_ALMACEN
        WHERE pa.STOCK_ACTUAL < pa.STOCK_MINIMO
        AND p.ARCHIVADO = 0
        AND p.ID_INSTANCIA = " . $INSTANCIA . "
        ORDER BY p.SKU ASC"
      )->fetchAll();


  if (empty($data)) {
    echo json_encode([
      "response" => "success", 
      "message" => "No hay productos con existencias bajas.",
    ]);
    return;
  }

  $total_productos = count($data);
  $vista_incompleta = ($total_productos > 20);
  $adjuntar_excel = ($total_productos >= 1);
  $datos_correo = $vista_incompleta ? array_slice($data, 0, 20) : $data;

  // Construir contenido HTML del correo
  $fecha_actual = date("d/m/Y");
  $enlace_inventario = $global_clevercloudpath . "/?view=dhonor_inventario-productos&menu=dhonor_inventario-productos";
  $tableRows = "";
  foreach ($datos_correo as $producto) {
    $tableRows .= "<tr>
                <td style='padding: 8px; border: 1px solid #ddd; word-break: break-word; max-width: 100px;'>{$producto['sku']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['nombre']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['almacen']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['existencias']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['umbral_min']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['estado_umbral']}</td>
            </tr>";
  }

  $mensaje_adicional = $vista_incompleta
    ? "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se muestran solo 20 de $total_productos productos. Se adjunta Excel con la información completa.</p>"
    : "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se muestran $total_productos productos. Se adjunta Excel con la información completa.</p>";

  $htmlContent = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f8f8f8;'>
                <h2 style='color: #d9534f; text-align: center;'>📦 Alerta de Existencias Bajas – {$fecha_actual}</h2>
                <p style='text-align: center;'>Los siguientes productos han alcanzado el umbral mínimo de stock establecido:</p>
                
                $mensaje_adicional
                
                <div style='display: flex; justify-content: center; width: 100%;'>
                  <table style='width: 100%; border-collapse: collapse; margin: 10px auto;'>
                  <thead>
                    <tr style='background-color: #d9534f; color: white;'>
                    <th style='padding: 8px; border: 1px solid #ddd;'>SKU</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Almacén</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Existencias</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Umbral Min.</th>
                    <th style='padding: 8px; border: 1px solid #ddd;'>Estado Umbral</th>
                    </tr>
                  </thead>
                  <tbody>
                    $tableRows
                  </tbody>
                  </table>
                </div>

                <p style='text-align: center; margin-top: 20px; font-style: italic;'>Por favor, revisa estos productos para evitar desabastecimiento.</p>

                <p style='text-align: center; font-size: 12px; color: #666; margin-top: 20px;'>Para más detalles, accede a tu panel de administración.</p>
    
                <div style='text-align: center; margin-top: 15px;'>
                    <a href='$enlace_inventario' style='background-color: #d9534f; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold; display: inline-block;'>Ir al panel de inventario</a>
                </div>
            </div>
        ";

  // Preparar adjunto CSV si es necesario
  $attachment = null;
  if ($adjuntar_excel) {
    $csv_content = "Producto,Almacén,Existencias,Umbral Minimo,Estado Umbral\n";
    foreach ($data as $producto) {
      $nombre_producto = str_replace('"', '""', $producto['nombre']);
      $nombre_almacen = str_replace('"', '""', $producto['almacen']);
      $estado_umbral = str_replace('"', '""', $producto['estado_umbral']);
      $csv_content .= "\"$nombre_producto\",\"$nombre_almacen\",{$producto['existencias']},{$producto['umbral_min']},\"$estado_umbral\"\n";
    }

    $temp_file = tempnam(sys_get_temp_dir(), 'stock_bajo_');
    file_put_contents($temp_file, $csv_content);

    $attachment = [
      'ContentType' => 'text/csv',
      'Filename' => "alerta_stock_bajo_" . date("Ymd_His") . ".csv",
      'Base64Content' => base64_encode(file_get_contents($temp_file))
    ];

    unlink($temp_file);
  }

  $correo_cliente = "210300543@ucaribe.edu.mx";

  // Configurar y enviar correo
  $body = [
    'Messages' => [
      [
        'From' => [
          'Email' => 'noreply@clevertechnology.com.mx',
          'Name' => 'Sistema de Inventario'
        ],
        'To' => [
          [
            'Email' => $correo_cliente,
            'Name' => "Prueba"
          ]
        ],
        'Subject' => "⚠️ Alerta: Existencias por debajo del umbral - {$fecha_actual}",
        'HTMLPart' => $htmlContent
      ]
    ]
  ];

  if ($attachment) {
    $body['Messages'][0]['Attachments'] = [$attachment];
  }

  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
  $mail_response = $email_result->getData();

  $response = $email_result->success()
    ? [
      "response" => "success",
      "message" => "Correo de alerta por existencias bajas enviado correctamente.",
      "total_productos" => $total_productos,
      "excel_adjunto" => $adjuntar_excel,
      "mailjet" => $mail_response
    ]
    : [
      "response" => "error",
      "message" => "Error al enviar el correo de alerta por existencias bajas.",
      "mailjet" => $mail_response
    ];

  print_r(json_encode($response));
}, $entidad . "_enviar_correo_stock_bajo");


// ================ GET ALL movimiento filtrado con paginación =================
$router->map('GET', "$entidad/all_movimiento/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $resultado_data = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$resultado_data)
    {
        $busqueda = $_REQUEST["busqueda"];
        $tipo_movimiento = $_REQUEST["tipo_movimiento"];
        $motivo_movimiento = $_REQUEST["motivo_movimiento"];
        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];

        $where_count = 
        [
            "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ARCHIVADO" => 0
        ];

        if ($busqueda != 'null' && $busqueda != '')
        {
            $where_count["OR"] = 
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE[~]" => $busqueda,
                "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.OBSERVACIONES[~]" => $busqueda
            ];
        }

        if($tipo_movimiento != 'null' && $tipo_movimiento != '')
        {
            $where_count["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.TIPO_MOVIMIENTO"] = $tipo_movimiento;
        }

        if($motivo_movimiento != 'null' && $motivo_movimiento != '')
        {
            $where_count["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.MOTIVO_MOVIMIENTO"] = $motivo_movimiento;
        }

        if($fecha_inicial != 'null' && $fecha_inicial != '')
        {
            $where_count["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO[>=]"] = $fecha_inicial." 00:00:00";
        }

        if($fecha_final != 'null' && $fecha_final != '')
        {
            $where_count["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
        }

        $total_registros = $database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", 
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
            ],
            "*",
            $where_count
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $lista_inventario = [];
        $where_data = $where_count;
        $where_data["ORDER"] = ["TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO" => "DESC"];
        
        if ($pagina != 'null' && $registros_pagina != '') 
        {
            $where_data["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }
        
        $lista_inventario = $database->select(
                "TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
                [
                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                    "[>]TBL_DHONOR_INVENTARIO_ALMACENES(almacen_destino)" => ["ID_ALMACEN_DESTINO" => "ID_ALMACEN"],
                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_MOVIMIENTO" => "ID"]
                ],
                [
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.ID_MOVIMIENTO(ID)",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FOLIO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.TIPO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.MOTIVO_MOVIMIENTO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.STOCK_ANTERIOR(EXISTENCIA_ANTERIOR)",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.STOCK_POSTERIOR(EXISTENCIA_NUEVA)",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.CANTIDAD",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.COSTO_UNITARIO",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.COSTO_TOTAL",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.DOCUMENTO_REFERENCIA",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.OBSERVACIONES(COMENTARIOS)",
                    "TBL_DHONOR_INVENTARIO_MOVIMIENTOS.FECHA_HORA_MOVIMIENTO(FECHA_MOVIMIENTO)",
                    "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU(SKU_PRODUCTO)",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
                    "almacen_destino.NOMBRE(ALMACEN_DESTINO)",
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO_MOVIMIENTO)"
                ],
                $where_data
            );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resultado_data = 
        [
            "NUM_INVENTARIO" => $total_registros,
            "data" => $lista_inventario
        ];

        return true;
    }, true);
    
    if(!$mensaje_error)
    {
        $response = array_merge(["response" => "success"], $resultado_data);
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
                    "RUTA_SERVICIO" => "GET::/private/dhonor/inventario/all_movimiento/",
                    "UBICACION_ARCHIVO" => "dhonor-inventario.php",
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
            $response = 
            [
                "response" => "error",
                "title" => "No se pudo completar la consulta",
                "message" => "No se pudo obtener los movimientos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = 
            [
                "response" => "error",
                "title" => "No se pudo completar la consulta",
                "message" => "No se pudo obtener los movimientos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
    
}, $entidad."_get_movimiento_all");

// ================ GET ALL EVIDENCIA MOVIMIENTO BITÁCORA ================= 
$router->map('GET', "$entidad/bitacora/evidencias_movimiento/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = 
    [
        "ID_BITACORA_EVIDENCIA",
        "ID_INSTANCIA",
        "ID_MOVIMIENTO",
        "NOMBRE_EVIDENCIA",
        "EVIDENCIA(NOMBRE_REPOSITORIO)",
        "EXISTENCIA_NUEVA",
        "USUARIO_CREACION",
        "FECHA_CREACION",
        "USUARIO_ACTUALIZACION",
        "FECHA_ACTUALIZACION",
        "ARCHIVADO"
    ];

    $from = "TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA";

    $where = 
    [
        "TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA.ID_INSTANCIA" => $INSTANCIA, 
        "TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA.ARCHIVADO" => 0,
        "TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA.ID_MOVIMIENTO" => $_REQUEST["id_movimiento"],
    ];
    $where["ORDER"] = ["TBL_DHONOR_INVENTARIO_BITACORA_EVIDENCIA.NOMBRE_EVIDENCIA" => "ASC"];

    $results = $database->select($from, $select, $where);
    $total = $database->count($from, "*" ,$where);

    $response["response"] = "success";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_all_evidencias");
