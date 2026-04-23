axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        cuentas_por_cobrar: [],
        total_de_resultados: 0,
        busqueda: '',
        cantidad_registros_elegida: 10,
        cantidades_registros: [10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: 1,
        modal_abono_abierto: false,
        cuenta_seleccionada: null,
        abono_data:
        {
            MONTO_ABONO: null,
            METODO_PAGO: 'EFECTIVO',
            REFERENCIA: '',
            DESCRIPCION: ''
        },
        metodos_pago: [
            'EFECTIVO',
            'TRANSFERENCIA',
            'TARJETA_DEBITO',
            'TARJETA_CREDITO',
            'CHEQUE'
        ],
        tipo_pago_detallable: 0,
        persona_detalle: null,
        personas_detalle: [],
        ticket_html: '',
        ticket_desde_abono: false
    },

    mounted: async function()
    {
        await this.obtener_cuentas_por_cobrar();
    },

    methods:
    {
        obtener_cuentas_por_cobrar: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = this.busqueda;
            let pagina = this.pagina_actual;
            
            const response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/contabilidad/cuentas_por_cobrar/?cantidad=${cantidad}&pagina=${pagina}&busqueda=${busqueda}`);
            if(response.data.response == "success")
            {
                this.cuentas_por_cobrar = response.data.data;
                this.total_de_resultados = response.data.total_registros;
                this.total_de_paginas = response.data.total_paginas;
            }
            else
            {
                toastr.error(response.data.message);
            }
        },

        buscar_cuentas_por_cobrar: async function()
        {
            this.pagina_actual = 1;
            await this.obtener_cuentas_por_cobrar();
        },

        limpiar_busqueda: function()
        {
            this.busqueda = '';
            this.pagina_actual = 1;
            this.obtener_cuentas_por_cobrar();
        },

        show_modal_abono: async function(cuenta)
        {
            this.cuenta_seleccionada = cuenta;
            this.tipo_pago_detallable = 0;
            this.persona_detalle = null;
            this.personas_detalle = [];
            this.abono_data = {
                MONTO_ABONO: null,
                METODO_PAGO: 'EFECTIVO',
                REFERENCIA: '',
                DESCRIPCION: ''
            };
            await this.cargar_detalle_personas(cuenta.ID_CUENTA_COBRAR);
            this.modal_abono_abierto = true;
            $('#modal-abono').modal('show');
        },

        cargar_detalle_personas: async function(id_cuenta_cobrar) {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/contabilidad/obtener_personas_detalle/?id_cuenta_cobrar=' + id_cuenta_cobrar);
                if(response.data.response == 'success') {
                    this.personas_detalle = response.data.data;
                    if(this.personas_detalle.length === 1) {
                        this.persona_detalle = this.personas_detalle[0].ID_DETALLE_ORDEN;
                    }
                } else {
                    toastr.error(response.data.message);
                }
            } catch(error)
            {
                toastr.error("Error al obtener el detalle de personas");
            }
        },

        cerrar_modal_abono: function()
        {
            this.modal_abono_abierto = false;
            this.cuenta_seleccionada = null;
            $('#modal-abono').modal('hide');
        },

        registrar_abono: async function()
        {
            if(!this.validar_abono())
            {
                return;
            }

            const abono_data = {
                ID_CUENTA_COBRAR: this.cuenta_seleccionada.ID_CUENTA_COBRAR,
                MONTO_ABONO: parseFloat(this.abono_data.MONTO_ABONO),
                METODO_PAGO: this.abono_data.METODO_PAGO,
                REFERENCIA: this.abono_data.REFERENCIA,
                DESCRIPCION: this.abono_data.DESCRIPCION
            };

            if(this.tipo_pago_detallable == 1 && this.persona_detalle) {
                abono_data.ID_DETALLE_ORDEN = this.persona_detalle;
            }

            try
            {
                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/contabilidad/registrar_abono/', abono_data);
                
                if(response.data.response == "success")
                {
                    toastr.success(response.data.message);
                    
                    const ingreso_creado = response.data.data.ingreso;
                    const nuevo_saldo = response.data.data.nuevo_saldo;
                    const nuevo_total_pagado = response.data.data.nuevo_total_pagado;
                    const estado_pago = response.data.data.estado_pago;
                    const folio_movimiento = response.data.data.folio_movimiento;
                    const detalle_persona = response.data.data.detalle_persona;
                    
                    this.ticket_desde_abono = true;
                    this.generar_ticket_desde_abono(ingreso_creado, nuevo_saldo, nuevo_total_pagado, estado_pago, this.cuenta_seleccionada, folio_movimiento, detalle_persona);
                    $('#modal-ticket-pago').modal('show');

                    await this.obtener_cuentas_por_cobrar();
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error("Error al registrar el abono");
            }
        },

        validar_abono: function()
        {
            if(!this.abono_data.MONTO_ABONO || this.abono_data.MONTO_ABONO <= 0)
            {
                toastr.error("El monto del abono debe ser mayor a cero");
                return false;
            }

            if(parseFloat(this.abono_data.MONTO_ABONO) > parseFloat(this.cuenta_seleccionada.SALDO_PENDIENTE))
            {
                toastr.error("El monto del abono no puede ser mayor al saldo pendiente");
                return false;
            }

            if(!this.abono_data.METODO_PAGO)
            {
                toastr.error("Debe seleccionar un método de pago");
                return false;
            }

            if(this.tipo_pago_detallable == 1 && !this.persona_detalle)
            {
                toastr.error("Debe seleccionar la persona que realiza el abono");
                return false;
            }

            return true;
        },

        formatear_moneda: function(valor)
        {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(valor);
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return '-';
            const partes = fecha.split('-');
            if(partes.length === 3) {
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            }
            return fecha;
        },

        obtener_texto_estado: function(id_estado)
        {
            if(!id_estado || id_estado === null || id_estado === 'null') {
                return 'SIN ESTADO';
            }
            
            const estados = {
                1: 'PENDIENTE',
                2: 'PARCIAL', 
                3: 'PAGADO',
                4: 'CANCELADA'
            };
            return estados[id_estado] || 'DESCONOCIDO';
        },

        cambiar_cantidad_registros: function()
        {
            this.pagina_actual = 1;
            this.obtener_cuentas_por_cobrar();
        },

        ir_primera_pagina: function()
        {
            if(this.pagina_actual > 1)
            {
                this.pagina_actual = 1;
                this.obtener_cuentas_por_cobrar();
            }
        },

        ir_pagina_anterior: function()
        {
            if(this.pagina_actual > 1)
            {
                this.pagina_actual--;
                this.obtener_cuentas_por_cobrar();
            }
        },

        ir_pagina_siguiente: function()
        {
            if(this.pagina_actual < this.total_de_paginas)
            {
                this.pagina_actual++;
                this.obtener_cuentas_por_cobrar();
            }
        },

        ir_ultima_pagina: function()
        {
            if(this.pagina_actual < this.total_de_paginas)
            {
                this.pagina_actual = this.total_de_paginas;
                this.obtener_cuentas_por_cobrar();
            }
        },

        obtener_clase_estado: function(id_estado)
        {
            if(!id_estado || id_estado === null || id_estado === 'null') {
                return 'badge-light';
            }
            
            switch(parseInt(id_estado))
            {
                case 1: // PENDIENTE
                    return 'badge-warning';
                case 2: // PARCIAL
                    return 'badge-info';
                case 3: // PAGADO
                    return 'badge-success';
                case 4: // CANCELADA
                    return 'badge-danger';
                default:
                    return 'badge-secondary';
            }
        },

        obtener_clase_estado: function(estado)
        {
            if(!estado) return 'label-light-secondary';
            
            switch(estado)
            {
                case 'PENDIENTE':
                    return 'label-light-danger';
                case 'PARCIAL':
                    return 'label-light-warning';
                case 'PAGADO':
                    return 'label-light-success';
                case 'CANCELADA':
                    return 'label-light-purple';
                default:
                    return 'label-light-secondary';
            }
        },

        ver_detalle: function(_id) {
            window.location.href = '?view=dhonor_contabilidad-cuentas-por-cobrar-detalle&id=' + _id;
        },

        formatear_metodo_pago: function(metodo)
        {
            if(!metodo) return '-';
            return metodo.replace('_', ' ').toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
        },

        formatear_fecha_hora: function(fecha)
        {
            if(!fecha) return '-';
            const date = new Date(fecha);
            return date.toLocaleString('es-MX', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        cerrar_modal_ticket: function()
        {
            $('#modal-ticket-pago').modal('hide');
            
            if(this.ticket_desde_abono)
            {
                this.cerrar_modal_abono();
            }
            else
            {
                setTimeout(() => 
                {
                    if($('#modal-detalle-cuenta').hasClass('show'))
                    {
                        $('body').addClass('modal-open');
                    }
                }, 500);
            }
        },

        generar_ticket_desde_abono: function(ingreso, nuevo_saldo, nuevo_total_pagado, estado_pago, cuenta, folio_movimiento, detalle_persona = null)
        {
            const es_individual = detalle_persona !== null;
            
            const formatear_fecha_ticket = function(fecha)
            {
                if(!fecha) return '';
                const partes = fecha.split('-');
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            };

            const formatear_hora = function()
            {
                const ahora = new Date();
                return ahora.toLocaleTimeString('es-MX',
                {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };

            const formatear_moneda = function(valor)
            {
                return new Intl.NumberFormat('es-MX', {
                    style: 'currency',
                    currency: 'MXN'
                }).format(valor);
            };

            const formatear_metodo = function(metodo)
            {
                if(!metodo) return '-';
                return metodo.replace('_', ' ');
            };

            const fecha_ingreso_formateada = ingreso.FECHA_INGRESO ? ingreso.FECHA_INGRESO.split(' ')[0] : new Date().toISOString().split('T')[0];

            let html = `
                <div class="reporte" id="ticket-pago" style="color: black!important; font-weight: 600!important;">
                    <div class="" style="max-width: 500px; margin: 0 auto;">
                        <center>
                            <div class="" style="text-align: -webkit-center; margin-top:0;">
                                <p style="margin: 1px 0;"><h2 style="font-size: 22px;">D'Honor</h2></p>
                                <p style="margin: 1px 0; font-size: 16px;">Vestidos de Dama</p>
                                <p style="margin: 1px 0; font-size: 16px;">Comprobante de Pago</p>
                                <p style="margin: 2px 0;">
                                    <span style="float: left; font-size: 15px;">Folio: ${ingreso.FOLIO_INGRESO || 'S/F'}</span>
                                    <span style="float: center; font-size: 15px;">${formatear_hora()}</span>
                                    <span style="float: right; font-size: 15px; padding-right:3px;">${formatear_fecha_ticket(fecha_ingreso_formateada)}</span>
                                </p>
                                <p style="margin: 1px 0; font-size: 14px; text-align: left; border-top: solid 1.5px #ABABAB; padding-top: 5px;">
                                    <strong>Cliente:</strong> ${cuenta.NOMBRE_CLIENTE || 'Sin cliente'}<br>
                                    <strong>Orden:</strong> ${cuenta.FOLIO_ORDEN || 'Sin folio'}<br>
                                    <strong>Estado:</strong> ${estado_pago || 'PARCIAL'}<br>
                                    ${es_individual ? `<strong>Abono de:</strong> ${detalle_persona.NOMBRE_COMPLETO} (${detalle_persona.RELACION_CLIENTE})` : '<strong>Tipo:</strong> Abono general'}
                                </p>
                            </div>
                        </center>
            `;

            html += `
                <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 14px; margin-top: 10px;">
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Fecha de ingreso:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${formatear_fecha_ticket(fecha_ingreso_formateada)}</td>
                    </tr>
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Método de pago:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${formatear_metodo(ingreso.METODO_PAGO)}</td>
                    </tr>
            `;

            if(ingreso.REFERENCIA)
            {
                html += `
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Referencia:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${ingreso.REFERENCIA}</td>
                    </tr>
                `;
            }

            if(ingreso.DESCRIPCION)
            {
                html += `
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Descripción:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${ingreso.DESCRIPCION}</td>
                    </tr>
                `;
            }

            html += `
                    <tr style="border-top: solid 1.5px #ABABAB;">
                        <td style="text-align:left; padding: 8px 0;"><strong>Monto pagado:</strong></td>
                        <td style="text-align:right; padding: 8px 0; font-size: 18px;"><strong>${formatear_moneda(ingreso.MONTO_INGRESO || 0)}</strong></td>
                    </tr>
                </table>
            `;

            if(es_individual)
            {
                html += `
                    <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 13px; margin-top: 10px; background: #f8f9fa;">
                        <tr>
                            <td style="text-align:left; padding: 5px;">Total individual:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(detalle_persona.SUBTOTAL_ORDEN || 0)}</td>
                        </tr>
                        <tr>
                            <td style="text-align:left; padding: 5px;">Total pagado:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(detalle_persona.SUBTOTAL_PAGADO || 0)}</td>
                        </tr>
                        <tr style="border-top: solid 1px #ddd;">
                            <td style="text-align:left; padding: 5px;"><strong>Saldo pendiente:</strong></td>
                            <td style="text-align:right; padding: 5px;"><strong>${formatear_moneda(detalle_persona.SALDO_PENDIENTE || 0)}</strong></td>
                        </tr>
                    </table>
                `;
            }
            else
            {
                html += `
                    <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 13px; margin-top: 10px; background: #f8f9fa;">
                        <tr>
                            <td style="text-align:left; padding: 5px;">Total de la orden:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(cuenta.TOTAL_ORDEN || 0)}</td>
                        </tr>
                        <tr>
                            <td style="text-align:left; padding: 5px;">Total pagado:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(nuevo_total_pagado)}</td>
                        </tr>
                        <tr style="border-top: solid 1px #ddd;">
                            <td style="text-align:left; padding: 5px;"><strong>Saldo pendiente:</strong></td>
                            <td style="text-align:right; padding: 5px;"><strong>${formatear_moneda(nuevo_saldo)}</strong></td>
                        </tr>
                    </table>
                `;
            }

            html += `
                        <div style="text-align:center; margin-top: 20px; border-top: solid 1.5px #ABABAB; padding-top: 15px;">
                            <br>
                            <p style="font-size:15px">FOLIO INGRESO: ${ingreso.FOLIO_INGRESO || 'S/F'}</p>
                            <p style="font-size:15px">FOLIO MOVIMIENTO: ${folio_movimiento || 'S/F'}</p>
                            <br>
                            <h3 style="font-size:15px">¡GRACIAS POR SU PAGO!</h3>
                            <p style="font-size:12px; color: #666;">D'Honor - Vestidos de Dama</p>
                            <p style="font-size:11px; color: #999;">Este comprobante es válido como recibo de pago</p>
                        </div>
                    </div>
                </div>
            `;

            this.ticket_html = html;
        },

        imprimir_ticket: function()
        {
            $('#ticket_imprimir').printThis({
                importCSS: false,
                importStyle: true,
                printContainer: true,
                pageTitle: 'Comprobante de Pago',
                header: null,
                footer: null,
                loadCSS:
                [
                    "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
                ],
                printDelay: 1000,
                base: false,
                removeInline: false,
                removeInlineSelector: "*",
                formValues: true,
                canvas: false,
                doctypeString: '<!DOCTYPE html>',
                removeScripts: false,
                copyTagClasses: false,
                style: `
                    @media print
                    {
                        body { margin: 0 !important; padding: 0 !important; }
                        .reporte { max-width: 500px !important; margin: 0 auto !important; }
                        #ticket-pago { max-width: 500px !important; margin: 0 auto !important; }
                        table { max-width: 500px !important; }
                    }
                `
            });
        }
    }
});