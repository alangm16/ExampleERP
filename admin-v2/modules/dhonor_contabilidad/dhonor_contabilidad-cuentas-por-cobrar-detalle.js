axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        cuenta: {},
        ingresos: [],
        ingresos_filtrados: [],
        personas: [],
        filtro_actual: null,
        ticket_html: ''
    },
    mounted: function(){
        this.cargar_datos_iniciales();
        this.cargar_cuenta();
    },
    computed: {
        total_pagos() {
            return this.ingresos_filtrados.reduce((sum, i) => sum + Number(i.MONTO_INGRESO || 0), 0);
        }
    },
    watch: {
        ingresos: {
            handler: function(newIngresos) {
                if (appSearch) {
                    appSearch.num_pagos = newIngresos.length;
                }
            },
            deep: true
        },
        ingresos_filtrados: 
        {
            handler: function(newIngresosFiltrados) 
            {
                if (appSearch) 
                {
                    appSearch.num_pagos = newIngresosFiltrados.length;
                }
            },
            deep: true
        }
    },
    methods: {
        cargar_datos_iniciales: async function() {
            try {
                bloquear_elemento('body', '#000000', 0.2, null, "Cargando datos...");

                let id_cuenta = new URLSearchParams(window.location.search).get('id');
                
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/contabilidad/obtener_personas_detalle/?id_cuenta_cobrar=' + id_cuenta);
                this.personas = response.data.data;

                if (typeof appSearch !== 'undefined' && appSearch) {
                    appSearch.personas = this.personas;
                }
                
            } catch (error) {
                console.error('Error cargando datos iniciales:', error);
                toastr.error('Error al cargar datos iniciales');
            } finally {
                desbloquear_elemento('body');
            }
        },
        
        cargar_cuenta: async function() {
            try {
                bloquear_elemento('body', '#000000', 0.2, null, "Cargando orden...");
                
                let id_cuenta = new URLSearchParams(window.location.search).get('id');
                const response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/contabilidad/detalle_cuenta_cobrar/?id_cuenta_cobrar=' + id_cuenta);
                
                if (response.data.response === 'success') {
                    this.cuenta = response.data.data.cuenta;
                    this.ingresos = response.data.data.ingresos;
                    this.ingresos_filtrados = this.ingresos;
                    console.log(this.ingresos);
                } else {
                    toastr.error('Error al cargar la cuenta por cobrar');
                }
                
            } catch (error) {
                console.error('Error cargando cuenta:', error);
                toastr.error('Error al cargar la cuenta por cobrar');
            } finally {
                desbloquear_elemento('body');
            }
        },
        
        establecer_filtro: function(filtro = null) {
            this.filtro_actual = filtro;
            
            if (!filtro && filtro !== 0) {
                this.ingresos_filtrados = this.ingresos;
            } else if (filtro === 0) {
                this.ingresos_filtrados = this.ingresos.filter(ingreso => 
                    !ingreso.ID_CUENTA_DETALLE || 
                    ingreso.ID_CUENTA_DETALLE === null || 
                    ingreso.ID_CUENTA_DETALLE == 0 || 
                    ingreso.ID_CUENTA_DETALLE === '0'
                );
            } else {
                this.ingresos_filtrados = this.ingresos.filter(ingreso => 
                    ingreso.ID_CUENTA_DETALLE == filtro
                );
            }
        },
        
        formatear_fecha: function(fecha) {
            if (!fecha) return 'Sin programar';
            const partes = fecha.split('-');
            if(partes.length === 3) {
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            }
            return fecha;
        },
        
        formatear_fecha_hora: function(fecha) {
            if (!fecha) return 'No disponible';
            return new Date(fecha).toLocaleString('es-ES');
        },

        formatear_moneda: function(valor)
        {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(valor);
        },

        formatear_metodo_pago: function(metodo)
        {
            if(!metodo) return '-';
            return metodo.replace('_', ' ').toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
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

        ver_ticket: async function(ingreso)
        {
            const response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/contabilidad/obtener_movimiento_ingreso/?id_ingreso=' + ingreso.ID_INGRESO);
            
            if(response.data.response == "success")
            {
                const movimiento = response.data.data;
                const detalle_persona = movimiento.detalle_persona || null;
                this.generar_ticket(ingreso, movimiento, detalle_persona);
                $('#modal-ticket-pago').modal('show');
            }
            else
            {
                toastr.error(response.data.message);
            }
        },

        generar_ticket: function(ingreso, movimiento, detalle_persona = null)
        {
            const es_individual = detalle_persona !== null;
            
            const formatear_fecha_ticket = function(fecha)
            {
                if(!fecha) return '';
                const partes = fecha.split('-');
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            };

            const formatear_hora = function(fecha_creacion)
            {
                if(!fecha_creacion) return '';
                const fecha = new Date(fecha_creacion);
                return fecha.toLocaleTimeString('es-MX',
                {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };

            const formatear_moneda = function(valor)
            {
                return new Intl.NumberFormat('es-MX', 
                {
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

            const estado_en_ese_momento = parseFloat(movimiento.SALDO_POSTERIOR) > 0 ? 'PARCIAL' : this.cuenta.ESTADO_PAGO;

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
                                    <span style="float: center; font-size: 15px;">${formatear_hora(ingreso.FECHA_CREACION)}</span>
                                    <span style="float: right; font-size: 15px; padding-right:3px;">${formatear_fecha_ticket(fecha_ingreso_formateada)}</span>
                                </p>
                                <p style="margin: 1px 0; font-size: 14px; text-align: left; border-top: solid 1.5px #ABABAB; padding-top: 5px;">
                                    <strong>Cliente:</strong> ${this.cuenta.NOMBRE_CLIENTE || 'Sin cliente'}<br>
                                    <strong>Orden:</strong> ${this.cuenta.FOLIO_ORDEN || 'Sin folio'}<br>
                                    <strong>Estado:</strong> ${estado_en_ese_momento}<br>
                                    ${es_individual ? `<strong>Abono de:</strong> ${detalle_persona.NOMBRE_COMPLETO} (${detalle_persona.RELACION_CLIENTE})` : '<strong>Tipo:</strong> Abono general'}
                                </p>
                            </div>
                        </center>
            `;

            html += `
                <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 14px; margin-top: 10px;">
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Fecha de pago:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${formatear_fecha_ticket(fecha_ingreso_formateada)}</td>
                    </tr>
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Método de pago:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${formatear_metodo(ingreso.METODO_PAGO)}</td>
                    </tr>
            `;

            if(movimiento.REFERENCIA_PAGO)
            {
                html += `
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Referencia:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${movimiento.REFERENCIA_PAGO}</td>
                    </tr>
                `;
            }

            if(movimiento.OBSERVACIONES)
            {
                html += `
                    <tr>
                        <td style="text-align:left; padding: 5px 0;"><strong>Descripción:</strong></td>
                        <td style="text-align:right; padding: 5px 0;">${movimiento.OBSERVACIONES}</td>
                    </tr>
                `;
            }

            html += `
                    <tr style="border-top: solid 1.5px #ABABAB;">
                        <td style="text-align:left; padding: 8px 0;"><strong>Monto pagado:</strong></td>
                        <td style="text-align:right; padding: 8px 0; font-size: 18px;"><strong>${formatear_moneda(movimiento.MONTO_MOVIMIENTO || 0)}</strong></td>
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
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(this.cuenta.TOTAL_ORDEN || 0)}</td>
                        </tr>
                `;

                if(parseFloat(movimiento.SALDO_ANTERIOR) !== parseFloat(this.cuenta.TOTAL_ORDEN))
                {
                    html += `
                        <tr>
                            <td style="text-align:left; padding: 5px;">Saldo anterior:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(movimiento.SALDO_ANTERIOR || 0)}</td>
                        </tr>
                        <tr>
                            <td style="text-align:left; padding: 5px;">Total pagado:</td>
                            <td style="text-align:right; padding: 5px;">${formatear_moneda(movimiento.TOTAL_PAGADO_POSTERIOR || 0)}</td>
                        </tr>
                    `;
                }

                html += `
                        <tr style="border-top: solid 1px #ddd;">
                            <td style="text-align:left; padding: 5px;"><strong>Saldo pendiente:</strong></td>
                            <td style="text-align:right; padding: 5px;"><strong>${formatear_moneda(movimiento.SALDO_POSTERIOR || 0)}</strong></td>
                        </tr>
                    </table>
                `;
            }

            html += `
                        <div style="text-align:center; margin-top: 20px; border-top: solid 1.5px #ABABAB; padding-top: 15px;">
                            <br>
                            <p style="font-size:15px">FOLIO INGRESO: ${ingreso.FOLIO_INGRESO || 'S/F'}</p>
                            <p style="font-size:15px">FOLIO MOVIMIENTO: ${movimiento.FOLIO_MOVIMIENTO || 'S/F'}</p>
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
        },

        cerrar_modal_ticket: function()
        {
            $('#modal-ticket-pago').modal('hide');
        }
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    vuetify: new Vuetify(),
    data: {
        num_pagos: 0,
        personas: [],
        persona: null
    },
    computed: 
    {
        opciones_filtro() 
        {
            let opciones = [];
            const tiene_generales = app.ingresos && app.ingresos.some(ing => 
                !ing.ID_CUENTA_DETALLE || 
                ing.ID_CUENTA_DETALLE === null || 
                ing.ID_CUENTA_DETALLE == 0 || 
                ing.ID_CUENTA_DETALLE === '0'
            );
            if(tiene_generales) 
            {
                opciones.push(
                {
                    ID: 0,
                    NOMBRE_COMPLETO: 'Abonos generales (sin persona)'
                });
            }
            return opciones.concat(this.personas);
        }
    },
    mounted: function(){
    },
    watch: {
        persona: function() {
            app.establecer_filtro(this.persona);
        }
    }
}); 