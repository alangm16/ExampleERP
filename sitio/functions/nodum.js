//ESTE ARCHIVO SOLO PUEDE SER MODIFICADO CON PREVIO VISTO BUENO DEL LIDER DE EQUIPO O EL ING. HIPÓLITO
/**  Funcion antiguia de bloqueo de elementos
function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
{
    let block_options = {};
    if (_overlayColor)
        block_options.overlayColor = _overlayColor;
    if (_opacity)
        block_options.opacity = _opacity;
    if (_state)
        block_options.state = _state;
    if (_message)
        block_options.message = _message;
    KTApp.block(_obj, block_options);
};

function desbloquear_elemento(_obj) // Método para desbloquear cualquier elemento html
{
    KTApp.unblock(_obj);
};
**/


// function bloquear_pagina(_overlayColor = 'rgba(255, 255, 255, 0.7)', _opacity = 0.2, _message = 'Cargando...') {
//     // Configuración de opciones de bloqueo
//     let block_options = {
//         message: `<div style="font-size: 16px; padding: 10px 20px; border-radius: 8px; background: white; color: #333;">${_message}</div>`,
//         css: {
//             border: 'none',
//             backgroundColor: 'transparent',
//             opacity: 1,
//             color: '#fff',
//             fontSize: '16px',
//             padding: '0',
//             textAlign: 'center'
//         },
//         overlayCSS: {
//             backgroundColor: _overlayColor,
//             opacity: _opacity,
//             cursor: 'wait'
//         },
//         fadeIn: 300,
//         fadeOut: 300
//     };
//     // Bloquear toda la página
//     $.blockUI(block_options);
// }

// function desbloquear_pagina()
// {
//     // Desbloquear toda la página
//     $.unblockUI();
// }

// $(document).ready(function(){
//     $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    
//     toastr.options = {
//         "closeButton": true,
//         "debug": false,
//         "newestOnTop": false,
//         "progressBar": true,
//         "positionClass": "toast-top-right",
//         "preventDuplicates": true,
//         "onclick": null,
//         "showDuration": "300",
//         "hideDuration": "1000",
//         "timeOut": "5000",
//         "extendedTimeOut": "1000",
//         "showEasing": "swing",
//         "hideEasing": "linear",
//         "showMethod": "fadeIn",
//         "hideMethod": "fadeOut"
//     };
// });

// $("#kt_body").addClass("kt-primary--minimize aside-minimize");

/* ********************* BLOQUEAR PAGINA CON BLOCKUI **************** */

function bloquear_pagina(_overlayColor = 'rgba(255, 255, 255, 0.7)', _opacity = 0.2, _message = 'Cargando...')
{
    // Configuración de opciones de bloqueo
    let block_options = {
        message: `<div style="font-size: 16px; padding: 10px 20px; border-radius: 8px; background: white; color: #333;">${_message}</div>`,
        css: {
            border: 'none',
            backgroundColor: 'transparent',
            opacity: 1,
            color: '#fff',
            fontSize: '16px',
            padding: '0',
            textAlign: 'center'
        },
        overlayCSS: {
            backgroundColor: _overlayColor,
            opacity: _opacity,
            cursor: 'wait'
        },
        fadeIn: 300,
        fadeOut: 300
    };
    // Bloquear toda la página
    $.blockUI(block_options);
}

function desbloquear_pagina()
{
    // Desbloquear toda la página
    $.unblockUI();
}

/* ********************* FUNCIONES DE PROPÓSITO GENERAL **************** */

// FUNCIONES DE BLOQUEO DE PANTALLA

function bloquear_pagina(_overlayColor = 'rgba(255, 255, 255, 0.7)', _opacity = 0.2, _message = 'Cargando...')
{
    // Configuración de opciones de bloqueo
    let block_options = {
        message: `<div style="
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 8px;
            background: white;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            text-align: center;">
            ${_message}
        </div>`,
        css: {
            border: 'none',
            backgroundColor: 'transparent',
            opacity: 1,
            color: '#333',
            fontSize: '16px',
            padding: '0',
            textAlign: 'center',
            zIndex: 9999
        },
        overlayCSS: {
            backgroundColor: _overlayColor,
            opacity: _opacity,
            cursor: 'wait',
            zIndex: 9999
        },
        fadeIn: 300,
        fadeOut: 300
    };

    // Bloquear toda la página
    $.blockUI(block_options);
}

function desbloquear_pagina()
{
    // Desbloquear toda la página
    $.unblockUI();
}

// FORMATOS DE NUMEROS Y FECHAS
function global_formato_fecha_dd_mes_anio(_fecha)
{
    let fecha = new Date(_fecha);
    let options = { year: 'numeric', month: 'long', day: 'numeric' };
    return fecha.toLocaleDateString("es-ES", options);
}

function global_numero_a_moneda_mxn(_valor_numerico)
{
    if( _valor_numerico !== 0 && (isNaN(_valor_numerico) || _valor_numerico === null || _valor_numerico === ""))
    {
        return _valor_numerico;
    }
    const valor_redondeado = parseFloat(_valor_numerico).toFixed(2);
    const partes_numero = valor_redondeado.split('.');
    return "$ " + (partes_numero[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',')) + "." + partes_numero[1];
}

function global_esconder_modal(_id_modal)
{
    $( ("#"+_id_modal) ).modal('hide');
}

function global_mostrar_modal(_id_modal)
{
    $( ("#"+_id_modal) ).modal('show');
}

//ALERTAS CON SWEET ALERT 2
function global_crear_swalfire_redireccion_general(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _link_redireccion, _timer)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
        timer: _timer
    }).then( () => {
        window.location.href = _link_redireccion;
        window.history.pushState(null, null, "./");
    });
}

function global_crear_swalfire_sin_accion(_titulo, _html_mensaje, _icono, _html_texto_boton_accion)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
    });
}

function global_crear_swalfire_funcion_confirmado(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: true,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion(..._params);
        }
    });
}

function global_crear_swalfire_ejecutar_funcion_final(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: true,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        _funcion(..._params);
    });
}
function global_crear_factura_electronica(_logo_empresa, _nombre_empresa, _informacion_fiscal, _conceptos, _sellos_certificacion, _qr, _impuestos_locales)
{
    
   // //DATOS PARA REALIZAR PRUEBAS DE PREVISUALIZACIÓN DE PDF FACTURA
   // // ###### INFORMACIÓN FISCAL ######
   //  _informacion_fiscal = 
   //  {
   //      // DATOS GENERALES
   //          "FOLIO_FISCAL": "",
   //          "NO_SERIE_CSD": "",
   //          "CODIGO_POSTAL_FECHA_HORA_EMISION": "04318 2024-06-28T10:19:00",
   //          "EXPORTACION": "No aplica",
   //          "EFECTO_COMPROBANTE": "Ingreso",
   //          "CLAVE_MONEDA": "FRC",
   //          "TIPO_CAMBIO": "1.00",
   //       //EMISOR
   //          "RFC_EMISOR": "COED9510215Q6",
   //          "NOMBRE_EMISOR": "DANIEL CORONA ESQUIVIAS",
   //          "REGIMEN_FISCAL": "Personas Físicas con Actividades Empresariales y Profesionales",
   //       //RECEPTOR
   //          "RFC_RECEPTOR": "AELA0004062Q0",
   //          "NOMBRE_RECEPTOR": "ABRAHAM ACEVEDO LOPEZ",
   //          "CODIGO_POSTAL_RECEPTOR": "42056",
   //          "REGIMEN_FISCAL_RECEPTOR": "Régimen Simplificado de Confianza",
   //          "USO_CFDI_RECEPTOR": "Gastos en general."
   //  }
   //  //###### PRODUCTOS ######
   //  _conceptos = {
   //      "CONCEPTOS": [
   //          {
   //              "CLAVE_PRODUCTO": "50201708",
   //              "OBJETO_IMPUESTO": "Si objeto de impuesto",
   //              "NO_IDENTIFICACION": "sku-prueba51",
   //              "CANTIDAD": "1.00",
   //              "CLAVE_UNIDAD": "H87",
   //              "UNIDAD": "Pieza",
   //              "VALOR_UNITARIO": "60.00",
   //              "DESCUENTO": "5.00",
   //              "DESCRIPCION": "Café latte 600 ml",
   //              "NUMERO_PEDIMENTO": " ",
   //              "NUMERO_CUENTA_PREDIAL": " ",
   //              "IMPORTE": "55.00",
   //              "IMPUESTOS": [
   //                  {
   //                      "ID_PRODUCTO": "3856",
   //                      "IMPUESTO": "IVA",
   //                      "FACTOR": "TASA",
   //                      "TASA_CUOTA": "0.16",
   //                      "TIPO_IMPUESTO": "Traslado",
   //                      "IMPORTE": "5.00"
   //                  }
   //              ]
   //          }
   //      ],
   //      "MONEDA": "Peso Mexicano",
   //      "METODO_PAGO": "Pago en una sola exhibición",
   //      "FORMA_PAGO": "Tarjeta de débito",
   //      "SUBTOTAL": "55.00",
   //      "IMPUESTOS_TRASLADADOS": "5.00",
   //      "TOTAL": "60.00"
   //  }
   //  //###### SELLOS DE CERTIFICACIÓN ######
   //  _sellos_certificacion = {
   //      "SELLO_CFDI": "",
   //      "SELLO_SAT": "",
   //      "CADENA_ORIGINAL_SAT": "-",
   //      "RFC_PROVEEDOR": "-",
   //      "NO_SERIE_CERTIFICADO_SAT": "-",
   //      "FECHA_HORA_CERTIFICACION": " 2024-06-28T10:19:07"
   //  }
   //  //###### IMPUESTOS LOCALES ######
   //  _impuestos_locales = {
   //      "IMPUESTOS_LOCALES_RETENIDOS": [
   //          { "IMPUESTO": "ISH", "PORCENTAJE": "3.5", "MONTO": "35.00" },
   //          // Agrega más impuestos locales retenidos según sea necesario
   //      ],
   //      "IMPUESTOS_LOCALES_TRASLADADOS": [
   //          { "IMPUESTO": "ISH", "PORCENTAJE": "3.5", "MONTO": "35.00" },
   //          // Agrega más impuestos locales trasladados según sea necesario
   //      ],
   //      "TOTAL_IMPUESTOS_LOCALES_TRASLADADOS": 35.00,
   //      "TOTAL_IMPUESTOS_LOCALES_RETENIDOS": 35.00
   //  };
   // 
   // // Variables para hacer calculo de impuestos sobre costo de producto
    
    let base_impuesto = 0;
    let importe_impuesto = 0;
    
    let nombre_empresa = _nombre_empresa;
    let logo_empresa = _logo_empresa ? _logo_empresa : null;
    
    let moneda = "";
    let metodo_pago = "";
    let subtotal = 0.00;
    let importe_impuesto_acum = 0;
    let total_importe = 0.00;
    if(_conceptos)
    {
        moneda = _conceptos["MONEDA"] ? _conceptos["MONEDA"] : "";
        metodo_pago = _conceptos["METODO_PAGO"] ? _conceptos["METODO_PAGO"] : "";
        forma_pago = _conceptos["FORMA_PAGO"] ? _conceptos["FORMA_PAGO"] : "";
        importe_impuesto_acum = _conceptos["IMPUESTOS_TRASLADADOS"] ? _conceptos["IMPUESTOS_TRASLADADOS"] : 0.00;
        subtotal = _conceptos["SUBTOTAL"] ? _conceptos["SUBTOTAL"] : 0.00;
        total_importe = _conceptos["TOTAL"] ? _conceptos["TOTAL"] : 0.00;
    }
    conceptos_tabla = []
    //verificar si hay conceptos y existe el arreglo
    if (_conceptos && _conceptos["CONCEPTOS"] && _conceptos["CONCEPTOS"].length > 0)
    {
        for (let concepto of _conceptos["CONCEPTOS"])
        {
            
    
            let tableBody = [
                [
                    {
                        text: "Clave del producto y/o servicio",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "No. identificación",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Cantidad",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Clave de unidad",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Unidad",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Valor unitario",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Importe",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                ],
                [
                    {
                        text: concepto["CLAVE_PRODUCTO"] ? concepto["CLAVE_PRODUCTO"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {
                        text: concepto["NO_IDENTIFICACION"] ? concepto["NO_IDENTIFICACION"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {
                        text: concepto["CANTIDAD"] ? concepto["CANTIDAD"] : "0.00",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {
                        text: concepto["CLAVE_UNIDAD"] ? concepto["CLAVE_UNIDAD"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {
                        text: concepto["UNIDAD"] ? concepto["UNIDAD"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {                    
                        text: concepto["VALOR_UNITARIO"] ? global_numero_a_moneda_mxn(parseFloat(concepto["VALOR_UNITARIO"])) : "$ 0.00",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {                                      
                        text: concepto["IMPORTE"] ? global_numero_a_moneda_mxn(parseFloat(concepto["IMPORTE"])) : "$ 0.00",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                ],
                [
                    {
                        text: "Descripción",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        rowSpan: 2,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: concepto["DESCRIPCION"] ? concepto["DESCRIPCION"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        colSpan: 4,
                        rowSpan: 2,
                        alignment: "left",
                    },
                    '',
                    '',
                    '',
                    {
                        text: "Descuento",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    {
                        text: "Objeto impuesto",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                ],
                [
                    '',
                    '',
                    '',
                    '',
                    '',
                    {
                        text: concepto["DESCUENTO"] ? global_numero_a_moneda_mxn(parseFloat(concepto["DESCUENTO"])) : "0.00",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    },
                    {
                        text: concepto["OBJETO_IMPUESTO"] ? concepto["OBJETO_IMPUESTO"] : "",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        alignment: "center",
                    }
                ],
                [
                    {
                        text: "Número de pedimento",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        colSpan: 3,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    '',
                    '',
                    {
                        text: "Número de cuenta predial",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: true,
                        colSpan: 4,
                        alignment: "center",
                        fillColor: "#f4f5fc",
                    },
                    '',
                    '',
                    ''
                ],
                [
                    {
                        text: concepto["NUMERO_PEDIMENTO"] ? concepto["NUMERO_PEDIMENTO"] : "-",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        colSpan: 3,
                        alignment: "center",
                    },
                    '',
                    '',
                    {
                        text: concepto["NUMERO_CUENTA_PREDIAL"] ? concepto["NUMERO_CUENTA_PREDIAL"] : "-",
                        margin: [0, 0, 0, 0],
                        fontSize: 9,
                        bold: false,
                        colSpan: 4,
                        alignment: "center",
                    },
                    '',
                    '',
                    ''
                ],
            ];
    
    
            if(concepto["IMPUESTOS"] && concepto["IMPUESTOS"].length > 0)
            {
                for (let impuesto of concepto["IMPUESTOS"]) 
                {
                    tableBody.push(
                        [
                            {
                                text: "Impuesto",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                            },
                            {
                                text: "Tipo",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                            },
                            {
                                text: "Base",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                            },
                            {
                                text: "Tipo Factor",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                            },
                            {
                                text: "Tasa o Cuota",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                            },
                            {
                                text: "Importe",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                border: [true, true, true, true],
                                alignment: "center",
                                fillColor: "#f4f5fc",
                                colSpan: 2,
                            },
                            ''
                        ],      
                    );
                    tableBody.push(            
                        [
                            {
                                text: impuesto["IMPUESTO"] ? impuesto["IMPUESTO"] : "",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                            },
                            {                                                
                                text: impuesto["TIPO_IMPUESTO"] ? impuesto["TIPO_IMPUESTO"] : "",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                            },
                            {                        
                                text: concepto["IMPORTE"] ? global_numero_a_moneda_mxn(parseFloat(concepto["IMPORTE"])) : "$ 0.00",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                            },
                            {
                                text: impuesto["FACTOR"] ? impuesto["FACTOR"] : "",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                            },
                            {                                           
                                text: impuesto["TASA_CUOTA"] ? (parseFloat(impuesto["TASA_CUOTA"])).toFixed(2)+"%" : "0.00%",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                            },
                            {                        
                                text: impuesto["IMPORTE"] ? global_numero_a_moneda_mxn(parseFloat(impuesto["IMPORTE"])) : "$ 0.00",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: false,
                                border: [true, true, true, true],
                                alignment: "center",
                                colSpan: 2,
                            },
                            ''
                        ]
                    );
                }
            }
            tableBody.push(
                
            );
            conceptos_tabla.push(
                [
                    {
                        unbreakable: true,
                        table:
                        {                            
                            widths: ["15%", "15%", "10%", "12%", "12%", "18%", "18%"],
                            body: tableBody  
                        },
                        colSpan: 4,
                        border: [false, false, false, false],
                        // widths: ["*","*","*","*","*","*","*"]
                    },
                    '',
                    '',
                    '',
                ]        
            );
        }
    }
    
    // generacion del codigo qr dinamicamente
    const newQrCode = document.createElement("div");
    
    let qrcodjs = new QRCode(newQrCode, {
        text: _qr ? _qr : "https://verificacfdi.facturaelectronica.sat.gob.mx/",
        width: 100,
        height: 100,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    let imgBase64Data = qrcodjs._oDrawing._elCanvas.toDataURL("image/png");
    // Inicializa las variables para las tablas
    let impuestos_locales_tabla_retenidos = null;
    let impuestos_locales_tabla_trasladados = null;
    // Configurar la tabla de impuestos locales retenidos
    if(_impuestos_locales && _impuestos_locales["IMPUESTOS_LOCALES_RETENIDOS"] && _impuestos_locales["IMPUESTOS_LOCALES_RETENIDOS"].length > 0) 
    {
        let impuestos_locales_retenidos = [];
        for(let impuesto_local of _impuestos_locales["IMPUESTOS_LOCALES_RETENIDOS"]) 
        {
            impuestos_locales_retenidos.push([
                {
                    text: impuesto_local["IMPUESTO"],
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                },
                {
                    text: impuesto_local["PORCENTAJE"] + "%",
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                },
                {
                    text: global_numero_a_moneda_mxn(parseFloat(impuesto_local["MONTO"])),
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                }
            ]);
        }
        impuestos_locales_tabla_retenidos = {
                table: {
                    widths: ["33%", "33%", "34%"],
                    unbreakable: true,
                    body: [
                        [
                            {
                                text: "Impuestos locales retenidos",
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                alignment: "center",
                                fillColor: "#f4f5fc",
                                colSpan: 3
                            },
                            '',
                            ''
                        ],
                        [
                            {
                                text: _impuestos_locales["TOTAL_IMPUESTOS_LOCALES_RETENIDOS"] >= 0 ? global_numero_a_moneda_mxn(parseFloat(_impuestos_locales["TOTAL_IMPUESTOS_LOCALES_RETENIDOS"])) : "0.00",
                                colSpan: 3,
                                alignment: 'center',
                                fontSize: 9,
                                bold: false,
                            },
                            '',
                            ''
                        ],
                        [
                            {
                                text: 'Impuesto Local Retenido',
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                alignment: "center",
                                fillColor: "#f4f5fc"
                            },
                            {
                                text: 'Tasa de Retención',
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                alignment: "center",
                                fillColor: "#f4f5fc"
                            },
                            {
                                text: 'Importe',
                                margin: [0, 0, 0, 0],
                                fontSize: 9,
                                bold: true,
                                alignment: "center",
                                fillColor: "#f4f5fc"
                            }
                        ],
                        ...impuestos_locales_retenidos
                    ]
                }
            };
    }
    // Configurar la tabla de impuestos locales trasladados
    if(_impuestos_locales && _impuestos_locales["IMPUESTOS_LOCALES_TRASLADADOS"] && _impuestos_locales["IMPUESTOS_LOCALES_TRASLADADOS"].length > 0) 
    {
        let impuestos_locales_trasladados = [];
        for(let impuesto_local of _impuestos_locales["IMPUESTOS_LOCALES_TRASLADADOS"]) 
        {
            impuestos_locales_trasladados.push([
                {
                    text: impuesto_local["IMPUESTO"],
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                },
                {
                    text: impuesto_local["PORCENTAJE"] + "%",
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                },
                {
                    text: global_numero_a_moneda_mxn(parseFloat(impuesto_local["MONTO"])),
                    margin: [0, 0, 0, 0],
                    fontSize: 9,
                    bold: false,
                    alignment: "center"
                }
            ]);
    }
    impuestos_locales_tabla_trasladados = {
            table: {
                widths: ["33%", "33%", "34%"],
                unbreakable: true,
                body: [
                    [
                        {
                            text: "Impuestos locales trasladados",
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            fillColor: "#f4f5fc",
                            colSpan: 3
                        },
                        '',
                        ''
                    ],
                    [
                        {
                            text: _impuestos_locales["TOTAL_IMPUESTOS_LOCALES_TRASLADADOS"] >= 0 ? global_numero_a_moneda_mxn(parseFloat(_impuestos_locales["TOTAL_IMPUESTOS_LOCALES_TRASLADADOS"])) : "0.00",
                            colSpan: 3,
                            alignment: 'center',
                            fontSize: 9,
                            bold: false,
                        },
                        '',
                        ''
                    ],
                    [
                        {
                            text: 'Impuesto Local Trasladado',
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            fillColor: "#f4f5fc"
                        },
                        {
                            text: 'Tasa de Traslado',
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            fillColor: "#f4f5fc"
                        },
                        {
                            text: 'Importe',
                            margin: [0, 0, 0, 0],
                            fontSize: 9,
                            bold: true,
                            alignment: "center",
                            fillColor: "#f4f5fc"
                        }
                    ],
                    ...impuestos_locales_trasladados
                ]
            }
        };
    };
    // Definir el contenido del documento PDF
    let columnas = [];
    if (impuestos_locales_tabla_retenidos && impuestos_locales_tabla_trasladados) {
        columnas.push(impuestos_locales_tabla_retenidos);
        columnas.push({ width: 10, text: '' }); // Espacio entre las tablas
        columnas.push(impuestos_locales_tabla_trasladados);
    } 
    else if (impuestos_locales_tabla_retenidos) 
    {
        //cambiar el tamaño de la tabla
        impuestos_locales_tabla_retenidos.table.widths = ["16%", "16%", "16%"];
        columnas.push(impuestos_locales_tabla_retenidos);
    } 
    else if (impuestos_locales_tabla_trasladados) 
    {
        //cambiar el tamaño de la tabla
        impuestos_locales_tabla_trasladados.table.widths = ["16%", "16%", "16%"];
        columnas.push(impuestos_locales_tabla_trasladados);
    }
    
    let tabla_impuestos_locales = null;
    if (columnas.length > 0) 
    {
        tabla_impuestos_locales =
            [ 
                {
                    table: {
                        widths: [columnas.length > 1 ? '*' : '50%'],
                        unbreakable: true,
                        body: [
                            [
                                {text:'Complemento de Impuestos locales (V1.0):', 
                                    fontSize: 11,
                                    bold: true,
                                    alignment: "center",
                                    border: [false, false, false, false],
                                    color: "#3699FF",
                                    fillColor: '#D0E5F7',
                                },
                            ],
                            
                        ]
                    }
                },
                { columns: columnas }
            ];
        
    }
    //Tipo cambio de moneda
    let tipo_cambio = null;
    if(_informacion_fiscal["CLAVE_MONEDA"] !== "MXN")
    {
        tipo_cambio = [
            {
                text: "Tipo de cambio: ",
                margin: [0, 0, 0, 0],
                fontSize: 10,
                bold: true,
                alignment: "left",
                border: [false, false, false, false],
            },
            {
                text: _informacion_fiscal["TIPO_CAMBIO"] ? _informacion_fiscal["TIPO_CAMBIO"] : "",
                margin: [0, 0, 0, 0],
                fontSize: 10,
                bold: false,
                alignment: "left",
                border: [false, false, false, false],
            },
            {
                text: "",
                border: [false, false, false, false],
            },
            {
                text: "",
                border: [false, false, false, false],
            }
        ];
    }
    else if (_informacion_fiscal["CLAVE_MONEDA"] === "MXN")
    {
        tipo_cambio = [
            {
                text: "",
                margin: [0, 0, 0, 0],
                border: [false, false, false, false],
            },
            {
                text: "",
                margin: [0, 0, 0, 0],
                border: [false, false, false, false],
            },
            {
                text: "",
                margin: [0, 0, 0, 0],
                border: [false, false, false, false],
            },
            {
                text: "",
                margin: [0, 0, 0, 0],
                border: [false, false, false, false],
            }
        ]
    }
    let headerFunction = function () {
            return {
                margin: [40, 10, 40, 0],
                columns: [
                    logo_empresa ? { image: logo_empresa, width: 50, height: 50, margin: [0, 0, 0, 0] } : { text: "", width: 50, height: 50, margin: [0, 0, 0, 0] },
                    {
                        text: nombre_empresa,
                        fontSize: 14,
                        bold: true,
                        alignment: 'center',
                        margin: [0, 15, 0, 0]
                    },
                    {
                        text: [
                            { text: 'Fecha: ', bold: false },
                            { text: `${new Date().toLocaleDateString()}`, bold: true }
                        ],
                        alignment: 'right',
                        fontSize: 9,
                        margin: [0, 5, 0, 0]
                    }
                ],
                columnGap: 10
            };
    };
    let encabezado = headerFunction();


    let docDefinition = {};

    docDefinition = {
        info: {
            title: "Factura Electrónica",
            author: "System",
            subject: "-",
            keywords: "-",
            creator: "-",
            producer: "pdfmake-0.2.6",
            // creationDate: new Date(),
            modDate: new Date()
        },
        // Otras propiedades
        compress: false,
        version: "1.7",
        userPassword: "",
        ownerPassword: "123",
        
        permissions: {
            printing: "highResolution",
            modifying: false,
            copying: false,
            annotating: true,
            fillingForms: true,
            contentAccessibility: false,
            documentAssembly: false,
            exttractingPages: false,
            digitalSigning: false
        },
        pageSize: "LETTER",
        pageOrientation: "portrait",
        // left, top, right, bottom
        pageMargins: [50, 80, 54, 54],
        defaultStyle: {
            font: "Roboto",
            fontSize: 12,
            color: "#404040",
            normal: true,
            bold: false,
            italics: false,
            bolditalics: false
        },
        styles: {
            "text-left": {
                alignment: "left"
            },
            "text-center": {
                alignment: "center"
            },
            "text-right": {
                alignment: "right"
            },
            tableExample: {
                margin: [50, 20, 50, 0],
            },
            tableStyle: {
                border: undefined 
            },
            color_fondo: {
                fillColor: '#f0f8ff',
            },
        },   
        header: encabezado,
        footer: function(currentPage, pageCount) {
            return {
                columns: [
                // STACK 1
                {
                    stack: [
                    {
                        text: `${nombre_empresa} © ${new Date().getFullYear()} `,
                        // left, top, right, bottom
                        margin: [41, 21, 0, 0],
                        font: "Roboto",
                        fontSize: 7.5,
                        color: "#404040",
                        normal: true,
                        bold: true,
                        italics: false,
                        bolditalics: false
                    }
                    ],
                    width: "*",
                    style: "text-left"
                },
                // STACK 2
                {
                    stack: [
                    {
                        text: "Página " + currentPage.toString() + " de " + pageCount.toString(),
                        // left, top, right, bottom
                        margin: [0, 21, 41, 0],
                        font: "Roboto",
                        fontSize: 7.5,
                        color: "#404040",
                        normal: true,
                        bold: true,
                        italics: false,
                        bolditalics: false
                    }
                    ],
                    width: "*",
                    style: "text-right"
                }
                ]
            }
        },
        content:
            [            
                //TITULAR
                [
                    {   
                        table:
                        {
                                widths: ["*"],
                                body:
                                [
                                    [
                                        {
                                            text: "Factura Electrónica",
                                            margin: [0, 0, 0, 0],
                                            fontSize: 12,
                                            bold: true,
                                            alignment: "center",
                                            border: [false, false, false, false],
                                        },
                                    ]
                                ]
                        },
                    }
                ],
                //Información Fiscal
                [
                    {
                        table:
                        {
                            widths: ["*", "*", "*", 120],
                            body:
                            [
                                [
                                    {
                                        text: "Información Fiscal",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 11,
                                        bold: true,
                                        alignment: "center",
                                        border: [false, false, false, false],
                                        colSpan: 4,
                                        color: "#3699FF",
                                        fillColor: '#D0E5F7',
                                    },
                                    '', '', ''
                                ],
                                [
                                    {
                                        text: "RFC Emisor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.RFC_EMISOR ? _informacion_fiscal.RFC_EMISOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Folio Fiscal: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.FOLIO_FISCAL ? _informacion_fiscal.FOLIO_FISCAL : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Nombre Emisor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.NOMBRE_EMISOR ? _informacion_fiscal.NOMBRE_EMISOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "No. de serie del CSD: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.NO_SERIE_CSD ? _informacion_fiscal.NO_SERIE_CSD : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "RFC Receptor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.RFC_RECEPTOR ? _informacion_fiscal.RFC_RECEPTOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Código postal, fecha y hora de emisión: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.CODIGO_POSTAL_FECHA_HORA_EMISION ? _informacion_fiscal.CODIGO_POSTAL_FECHA_HORA_EMISION : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Nombre receptor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.NOMBRE_RECEPTOR ? _informacion_fiscal.NOMBRE_RECEPTOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Efecto de comprobante: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.EFECTO_COMPROBANTE ? _informacion_fiscal.EFECTO_COMPROBANTE : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Código postal del receptor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.CODIGO_POSTAL_RECEPTOR ? _informacion_fiscal.CODIGO_POSTAL_RECEPTOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Régimen fiscal: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.REGIMEN_FISCAL ? _informacion_fiscal.REGIMEN_FISCAL : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Régimen fiscal receptor: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.REGIMEN_FISCAL_RECEPTOR ? _informacion_fiscal.REGIMEN_FISCAL_RECEPTOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Exportación: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.EXPORTACION ? _informacion_fiscal.EXPORTACION : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Uso CFDI RECEPTOR: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _informacion_fiscal.USO_CFDI_RECEPTOR ? _informacion_fiscal.USO_CFDI_RECEPTOR : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                ],
                            ]
                        },
                    }
                ],
                //Conceptos
                [
                    {
                        table:
                        {
                            widths: ["25%", "25%", "25%", "25%"],
                            border: [false, false, false, false],
                            body:
                            [
                                [
                                    {
                                        text: "Conceptos",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 11,
                                        bold: true,
                                        alignment: "center",
                                        border: [false, false, false, false],
                                        colSpan: 4,
                                        color: "#3699FF",
                                        fillColor: '#D0E5F7',
                                    },
                                    '', '', ''
                                ],
                                ...conceptos_tabla,
                                [
                                    {
                                        text: "Moneda: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: moneda,
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Subtotal: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: global_numero_a_moneda_mxn(parseFloat(subtotal)),
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "right",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Forma de pago: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: forma_pago,
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Impuestos trasladados: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: global_numero_a_moneda_mxn(parseFloat(importe_impuesto_acum)),
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "right",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "Método de pago: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: metodo_pago,
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Total: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: global_numero_a_moneda_mxn(parseFloat(total_importe)),
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "right",
                                        border: [false, false, false, false],
                                    },
                                ],
                                tipo_cambio,
                            ]
                        },
                    }
                ],
                [
                    {
                        unbreakable: true,
                        table:
                        {
                            widths: ["*"],
                            body:
                            [
                                [
                                    tabla_impuestos_locales,
                                ],
                            ]
                        },
                        layout: 'noBorders'
                    }
                ],
                
                // //Sellos y certificación
                [
                    {
                        unbreakable: true,
                        table: 
                        {
                            widths: [100, 100, 100, 170],
                            dontBreakRows: true,
                            body:
                            [
                                [
                                    {
                                        text: "Sellos y certificación",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 11,
                                        bold: true,
                                        alignment: "center",
                                        border: [false, false, false, false],
                                        colSpan: 4,
                                        color: "#3699FF",
                                        fillColor: '#D0E5F7',
                                    },
                                    '', '', ''
                                ],
                                [
                                    {
                                        text: "Sello digital del CFDI: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }
                                ],
                                [
                                    {
                                        text: _sellos_certificacion["SELLO_CFDI"] ? _sellos_certificacion["SELLO_CFDI"] : "",
                                        margin: [0, 0, 0, 0],
                                        colSpan: 4,                                    
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "justify",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }
                                ],
                                [
                                    {
                                        text: "Sello digital del SAT: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }
                                ],
                                [
                                    {
                                        text: _sellos_certificacion["SELLO_SAT"] ? _sellos_certificacion["SELLO_SAT"] : "",
                                        margin: [0, 0, 0, 0],
                                        colSpan: 4,
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }, {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }, {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }
                                ],                            
                            ]
                        },
                    }
                ],
                [
                    {
                        unbreakable: true,
                        table: 
                        {
                            widths: [100, 100, 100, 170],
                            dontBreakRows: true,
                            body:
                            [                            
                                [
                                    {
                                        image: imgBase64Data,
                                        fit: [100, 100],
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        rowSpan: 3,
                                        border: [false, false, false, false],
                                    },                                
                                    {
                                        text: "Cadena Original del complemento de certificación digital del SAT: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left", 
                                        colSpan: 3,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    }
                                ],
                                [
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _sellos_certificacion["CADENA_ORIGINAL_SAT"] ? _sellos_certificacion["CADENA_ORIGINAL_SAT"] : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        colSpan: 3,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },                                
                                ],
                                [
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "RFC del proveedor de certificación: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _sellos_certificacion["RFC_PROVEEDOR"] ? _sellos_certificacion["RFC_PROVEEDOR"] : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "Fecha y hora de certificación:",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                ],
                                [
                                    {
                                        text: "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: "No. de serie del certificado SAT: ",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: true,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] ? _sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    },
                                    {
                                        text: _sellos_certificacion["FECHA_HORA_CERTIFICACION"] ? _sellos_certificacion["FECHA_HORA_CERTIFICACION"] : "",
                                        margin: [0, 0, 0, 0],
                                        fontSize: 10,
                                        bold: false,
                                        alignment: "left",
                                        border: [false, false, false, false],
                                    }
                                ]
                            ]
                        },
                    }
                ],
            ],
    };
    return docDefinition;
}

function global_crear_factura_electronica_maurten(_logo_empresa, _nombre_empresa, _informacion_fiscal, _conceptos, _sellos_certificacion, _qr, _impuestos_locales)
{
    let nombre_empresa = _nombre_empresa;
    let logo_empresa = _logo_empresa ? _logo_empresa : null;
    
    let moneda = "";
    let metodo_pago = "";
    let forma_pago = "";
    let subtotal = 0.00;
    let importe_impuesto_acum = 0;
    let total_importe = 0.00;
    
    if(_conceptos)
    {
        moneda = _conceptos["MONEDA"] ? _conceptos["MONEDA"] : "";
        metodo_pago = _conceptos["METODO_PAGO"] ? _conceptos["METODO_PAGO"] : "";
        forma_pago = _conceptos["FORMA_PAGO"] ? _conceptos["FORMA_PAGO"] : "";
        importe_impuesto_acum = _conceptos["IMPUESTOS_TRASLADADOS"] ? _conceptos["IMPUESTOS_TRASLADADOS"] : 0.00;
        subtotal = _conceptos["SUBTOTAL"] ? _conceptos["SUBTOTAL"] : 0.00;
        total_importe = _conceptos["TOTAL"] ? _conceptos["TOTAL"] : 0.00;
    }
    
    let domicilio_fiscal_emisor = "";
    if(_informacion_fiscal.VIALIDAD_EMISOR)
    {
        let partes_domicilio = [];
        if(_informacion_fiscal.TIPO_VIALIDAD_EMISOR) partes_domicilio.push(_informacion_fiscal.TIPO_VIALIDAD_EMISOR);
        if(_informacion_fiscal.VIALIDAD_EMISOR) partes_domicilio.push(_informacion_fiscal.VIALIDAD_EMISOR);
        if(_informacion_fiscal.NO_EXTERIOR_EMISOR) partes_domicilio.push("No. " + _informacion_fiscal.NO_EXTERIOR_EMISOR);
        if(_informacion_fiscal.NO_INTERIOR_EMISOR) partes_domicilio.push("Int. " + _informacion_fiscal.NO_INTERIOR_EMISOR);
        if(_informacion_fiscal.ENTRE_CALLES_EMISOR) partes_domicilio.push("Entre " + _informacion_fiscal.ENTRE_CALLES_EMISOR);
        if(_informacion_fiscal.CODIGO_POSTAL_EMISOR) partes_domicilio.push("C.P. " + _informacion_fiscal.CODIGO_POSTAL_EMISOR);
        domicilio_fiscal_emisor = partes_domicilio.join(", ");
    }
    
    let domicilio_fiscal_receptor = _informacion_fiscal.DIRECCION_RECEPTOR ? _informacion_fiscal.DIRECCION_RECEPTOR : "";
    if(!domicilio_fiscal_receptor && _informacion_fiscal.CODIGO_POSTAL_RECEPTOR)
    {
        domicilio_fiscal_receptor = "C.P. " + _informacion_fiscal.CODIGO_POSTAL_RECEPTOR;
    }
    
    let conceptos_tabla_body = [];
    if (_conceptos && _conceptos["PRODUCTOS"] && _conceptos["PRODUCTOS"].length > 0)
    {
        conceptos_tabla_body.push([
            {
                text: "Unidad",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "C. Prod/Serv",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "Cantidad",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "No. Ident.",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "Descripción",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "P. Unitario",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            },
            {
                text: "Importe",
                fontSize: 9,
                bold: true,
                alignment: "center",
                fillColor: "#f4f5fc",
            }
        ]);
        
        for (let concepto of _conceptos["PRODUCTOS"])
        {
            conceptos_tabla_body.push([
                {
                    text: concepto["CLAVE_UNIDAD"] + "/" + concepto["UNIDAD"],
                    fontSize: 9,
                    alignment: "center",
                },
                {
                    text: concepto["CLAVE_PRODUCTO"] ? concepto["CLAVE_PRODUCTO"] : "",
                    fontSize: 9,
                    alignment: "center",
                },
                {
                    text: concepto["CANTIDAD"] ? concepto["CANTIDAD"] : "0.00",
                    fontSize: 9,
                    alignment: "center",
                },
                {
                    text: concepto["NO_IDENTIFICACION"] ? concepto["NO_IDENTIFICACION"] : "",
                    fontSize: 9,
                    alignment: "center",
                },
                {
                    text: concepto["DESCRIPCION"] ? concepto["DESCRIPCION"] : "",
                    fontSize: 9,
                    alignment: "left",
                },
                {
                    text: concepto["VALOR_UNITARIO"] ? global_numero_a_moneda_mxn(parseFloat(concepto["VALOR_UNITARIO"])) : "$ 0.00",
                    fontSize: 9,
                    alignment: "right",
                },
                {
                    text: concepto["IMPORTE"] ? global_numero_a_moneda_mxn(parseFloat(concepto["IMPORTE"])) : "$ 0.00",
                    fontSize: 9,
                    alignment: "right",
                }
            ]);
        }
    }
    
    const newQrCode = document.createElement("div");
    let qrcodjs = new QRCode(newQrCode, {
        text: _qr ? _qr : "https://verificacfdi.facturaelectronica.sat.gob.mx/",
        width: 100,
        height: 100,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    let imgBase64Data = qrcodjs._oDrawing._elCanvas.toDataURL("image/png");
    
    let headerFunction = function () {
        return {
            margin: [40, 10, 40, 0],
            columns: [
                logo_empresa ? { image: logo_empresa, width: 100, height: 50, margin: [0, 0, 0, 0] } : { text: "", width: 50, height: 50, margin: [0, 0, 0, 0] },
                {
                    text: nombre_empresa,
                    fontSize: 14,
                    bold: true,
                    alignment: 'center',
                    margin: [0, 15, 0, 0]
                },
                {
                    text: [
                        { text: 'Fecha: ', bold: false },
                        { text: `${new Date().toLocaleDateString()}`, bold: true }
                    ],
                    alignment: 'right',
                    fontSize: 9,
                    margin: [0, 5, 0, 0]
                }
            ],
            columnGap: 10
        };
    };
    
    let encabezado = headerFunction();
    
    let docDefinition = {
        info: {
            title: "Factura Electrónica",
            author: "System",
            subject: "-",
            keywords: "-",
            creator: "-",
            producer: "pdfmake-0.2.6",
            modDate: new Date()
        },
        compress: false,
        version: "1.7",
        userPassword: "",
        ownerPassword: "123",
        permissions: {
            printing: "highResolution",
            modifying: false,
            copying: false,
            annotating: true,
            fillingForms: true,
            contentAccessibility: false,
            documentAssembly: false,
            exttractingPages: false,
            digitalSigning: false
        },
        pageSize: "LETTER",
        pageOrientation: "portrait",
        pageMargins: [50, 80, 54, 54],
        defaultStyle: {
            font: "Roboto",
            fontSize: 12,
            color: "#404040",
            normal: true,
            bold: false,
            italics: false,
            bolditalics: false
        },
        styles: {
            "text-left": {
                alignment: "left"
            },
            "text-center": {
                alignment: "center"
            },
            "text-right": {
                alignment: "right"
            },
            tableExample: {
                margin: [50, 20, 50, 0],
            },
            tableStyle: {
                border: undefined 
            },
            color_fondo: {
                fillColor: '#f0f8ff',
            },
        },   
        header: encabezado,
        footer: function(currentPage, pageCount) {
            return {
                columns: [
                {
                    stack: [
                    {
                        text: `${nombre_empresa} © ${new Date().getFullYear()} `,
                        margin: [41, 21, 0, 0],
                        font: "Roboto",
                        fontSize: 7.5,
                        color: "#404040",
                        normal: true,
                        bold: true,
                        italics: false,
                        bolditalics: false
                    }
                    ],
                    width: "*",
                    style: "text-left"
                },
                {
                    stack: [
                    {
                        text: "Página " + currentPage.toString() + " de " + pageCount.toString(),
                        margin: [0, 21, 41, 0],
                        font: "Roboto",
                        fontSize: 7.5,
                        color: "#404040",
                        normal: true,
                        bold: true,
                        italics: false,
                        bolditalics: false
                    }
                    ],
                    width: "*",
                    style: "text-right"
                }
                ]
            }
        },
        content: [
            {
                table: {
                    widths: ["*"],
                    body: [
                        [
                            {
                                text: "Factura Electrónica",
                                fontSize: 12,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                margin: [0, 0, 0, 20],
                            }
                        ]
                    ]
                }
            },
            {
                table: {
                    widths: ["*"],
                    body: [
                        [
                            {
                                text: "Datos de la Factura Electrónica",
                                fontSize: 11,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                color: "#3699FF",
                                fillColor: '#D0E5F7',
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Tipo de Comprobante: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.TIPO_COMPROBANTE_RECEPTOR ? _informacion_fiscal.TIPO_COMPROBANTE_RECEPTOR : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Folio Fiscal: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _sellos_certificacion.UUID ? _sellos_certificacion.UUID : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Fecha de Expedición: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.FECHA_EXPEDICION ? _informacion_fiscal.FECHA_EXPEDICION : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Lugar de Expedición: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.LUGAR_EXPEDICION ? _informacion_fiscal.LUGAR_EXPEDICION : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Exportación: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: "No aplica",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Certificado CSD: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _sellos_certificacion.CERTIFICADO_CSD_EMISOR ? _sellos_certificacion.CERTIFICADO_CSD_EMISOR : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Folio Interno: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.FOLIO_FACTURA ? _informacion_fiscal.FOLIO_FACTURA : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "No. Pedido: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.ID_PEDIDO ? _informacion_fiscal.ID_PEDIDO : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 10],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ]
                    ]
                },
                layout: 'noBorders'
            },
            {
                table: {
                    widths: ["*"],
                    body: [
                        [
                            {
                                text: "Datos del Emisor",
                                fontSize: 11,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                color: "#3699FF",
                                fillColor: '#D0E5F7',
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: _informacion_fiscal.RAZON_SOCIAL_EMISOR ? _informacion_fiscal.RAZON_SOCIAL_EMISOR : "",
                                        fontSize: 10,
                                        bold: true,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "RFC del Emisor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.RFC_EMISOR ? _informacion_fiscal.RFC_EMISOR : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Domicilio Fiscal del Emisor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: domicilio_fiscal_emisor,
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Régimen Fiscal del Emisor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.REGIMEN_FISCAL_EMISOR ? _informacion_fiscal.REGIMEN_FISCAL_EMISOR : "",
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 10],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ]
                    ]
                },
                layout: 'noBorders'
            },
            {
                table: {
                    widths: ["*"],
                    body: [
                        [
                            {
                                text: "Datos del Receptor",
                                fontSize: 11,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                color: "#3699FF",
                                fillColor: '#D0E5F7',
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: _informacion_fiscal.RAZON_SOCIAL_RECEPTOR ? _informacion_fiscal.RAZON_SOCIAL_RECEPTOR : "",
                                        fontSize: 10,
                                        bold: true,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Uso CFdi: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.CLAVE_USO_CFDI_RECEPTOR  + " - " + _informacion_fiscal.USO_CFDI_RECEPTOR,
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "RFC del Receptor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.RFC_RECEPTOR ? _informacion_fiscal.RFC_RECEPTOR : (_informacion_fiscal.RFC_RECEPTOR_CLIENTE ? _informacion_fiscal.RFC_RECEPTOR_CLIENTE : ""),
                                        fontSize: 10,
                                        bold: false,
                                        width: "*",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Domicilio Fiscal del Receptor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: domicilio_fiscal_receptor,
                                        fontSize: 10,
                                        bold: false,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                columns: [
                                    {
                                        text: "Régimen Fiscal del Receptor: ",
                                        fontSize: 10,
                                        bold: true,
                                        width: "auto",
                                        margin: [0, 5, 0, 0],
                                    },
                                    {
                                        text: _informacion_fiscal.CLAVE_REGIMEN_FISCAL_RECEPTOR + " - " + _informacion_fiscal.REGIMEN_FISCAL_RECEPTOR,
                                        fontSize: 10,
                                        bold: false,
                                        width: "auto",
                                        margin: [0, 5, 0, 10],
                                    }
                                ],
                                border: [false, false, false, false],
                            }
                        ]
                    ]
                },
                layout: 'noBorders'
            },
            {
                table: {
                    widths: ["*"],
                    body: [
                        [
                            {
                                text: "Conceptos",
                                fontSize: 11,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                color: "#3699FF",
                                fillColor: '#D0E5F7',
                            }
                        ],
                        [
                            {
                                table: {
                                    widths: ["12%", "12%", "10%", "12%", "*", "15%", "15%"],
                                    body: conceptos_tabla_body,
                                },
                                border: [false, false, false, false],
                                padding: [0, 10, 0, 10],
                                margin: [0, 10, 0, 10],
                            }
                        ],
                    ]
                },
                layout: 'noBorders'
            },
            {
                table: {
                    widths: ["*", "*"],
                    body: [
                        [
                            {
                                text: "Moneda: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: moneda,
                                fontSize: 10,
                                bold: false,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Método de Pago: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: metodo_pago,
                                fontSize: 10,
                                bold: false,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Forma de Pago: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: forma_pago,
                                fontSize: 10,
                                bold: false,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Subtotal: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: global_numero_a_moneda_mxn(parseFloat(subtotal)),
                                fontSize: 10,
                                bold: false,
                                alignment: "right",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Impuestos Trasladados: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: global_numero_a_moneda_mxn(parseFloat(importe_impuesto_acum)),
                                fontSize: 10,
                                bold: false,
                                alignment: "right",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Total: ",
                                fontSize: 10,
                                bold: true,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: global_numero_a_moneda_mxn(parseFloat(total_importe)),
                                fontSize: 10,
                                bold: true,
                                alignment: "right",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 10],
                            }
                        ]
                    ]
                },
                layout: 'noBorders'
            },
            {
                unbreakable: true,
                table:
                {
                    widths: [100, 100, 100, 170],
                    dontBreakRows: true,
                    body:
                    [
                        [
                            {
                                text: "Sellos y Certificación",
                                margin: [0, 0, 0, 0],
                                fontSize: 11,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                colSpan: 4,
                                color: "#3699FF",
                                fillColor: '#D0E5F7',
                                margin: [0, 5, 0, 0],
                            },
                            '', '', ''
                        ],
                        [
                            {
                                text: "Sello digital del CFDI: ",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "center",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: _sellos_certificacion["SELLO_DIGITAL_CFDI"] ? _sellos_certificacion["SELLO_DIGITAL_CFDI"] : "",
                                margin: [0, 0, 0, 0],
                                colSpan: 4,                                    
                                fontSize: 10,
                                bold: false,
                                alignment: "justify",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "Sello digital del SAT: ",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "left",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: _sellos_certificacion["SELLO_DIGITAL_SAT"] ? _sellos_certificacion["SELLO_DIGITAL_SAT"] : "",
                                margin: [0, 0, 0, 0],
                                colSpan: 4,
                                fontSize: 10,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ]
                    ]
                }
            },
            {
                unbreakable: true,
                table: 
                {
                    widths: [100, 100, 100, 170],
                    dontBreakRows: true,
                    body:
                    [
                        [
                            {
                                image: imgBase64Data,
                                fit: [100, 100],
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                rowSpan: 3,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "Cadena Original del complemento de certificación digital del SAT: ",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "left", 
                                colSpan: 3,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            }
                        ],
                        [
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: _sellos_certificacion["CADENA_ORIGINAL_SAT"] ? _sellos_certificacion["CADENA_ORIGINAL_SAT"] : "-",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                colSpan: 3,
                                bold: true,
                                alignment: "left",
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                text: "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                            },
                            {
                                text: "RFC del proveedor de certificación: ",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "left",
                                border: [false, false, false, false],
                                margin: [0, 5, 0, 0],
                            },
                            {
                                text: _sellos_certificacion["RFC_PROVEEDOR"] ? _sellos_certificacion["RFC_PROVEEDOR"] : "",
                                margin: [0, 5, 0, 0],
                                fontSize: 10,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                            },
                            {
                                text: "Fecha y hora de certificación:",
                                margin: [0, 5, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "left",
                                border: [false, false, false, false],
                            }
                        ],
                        [
                            {
                                text: "",
                                margin: [0, 5, 0, 0],
                                fontSize: 10,
                                border: [false, false, false, false],
                            },
                            {
                                text: "No. de serie del certificado SAT: ",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: true,
                                alignment: "left",
                                border: [false, false, false, false],
                            },
                            {
                                text: _sellos_certificacion["CERTIFICADO_SAT"] ? _sellos_certificacion["CERTIFICADO_SAT"] : "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                            },
                            {
                                text: _sellos_certificacion["FECHA_HORA_CERTIFICACION"] ? _sellos_certificacion["FECHA_HORA_CERTIFICACION"] : "",
                                margin: [0, 0, 0, 0],
                                fontSize: 10,
                                bold: false,
                                alignment: "left",
                                border: [false, false, false, false],
                            }
                        ]
                    ]
                }
            }
        ]
    };
    return docDefinition;
}

function global_crear_swalfire_sin_accion(_titulo, _html_mensaje, _icono, _html_texto_boton_accion)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
    });
}

function global_crear_swalfire_funcion_confirmado(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: true,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion(..._params);
        }
    });
}