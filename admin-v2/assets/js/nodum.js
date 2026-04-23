//ESTE ARCHIVO SOLO PUEDE SER MODIFICADO CON PREVIO VISTO BUENO DEL LIDER DE EQUIPO O EL ING. HIPÓLITO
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

function desbloquear_elemento(_obj) // Método para desbloquar cualquier elemento html
{
    KTApp.unblock(_obj);
};

$(document).ready(function(){
    $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
});

$("#kt_body").addClass("kt-primary--minimize aside-minimize");

/* ********************* FUNCIONES DE PROPÓSITO GENERAL **************** */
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
function global_crear_swalfire_redireccion_general(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _link_redireccion)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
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

function global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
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

function global_crear_swalfire_funcion_confirmado_y_accion_cancelar(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _html_texto_boton_cancelar,_funcion_confirmado, _params_confirmado = [], _funcion_cancelar, _params_cancelar = [])
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,   
        showCancelButton: true,     
        confirmButtonText: _html_texto_boton_accion,
        cancelButtonText:_html_texto_boton_cancelar,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
        
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion_confirmado(..._params_confirmado);
        }
        else if(result.dismiss === Swal.DismissReason.cancel)
        {
            _funcion_cancelar(..._params_cancelar);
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
                                    headerRows: 1,
                                    keepWithHeaderRows: 1,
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