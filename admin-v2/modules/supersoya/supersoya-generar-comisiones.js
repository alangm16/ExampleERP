axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        tiendas: [],
        todasLasTiendas: [],
        meses: [],
        anios: [],
        datosTiendas: [],
        /* vendedoresVentas: [],
        gerentesVentas: [],
        datosExtra: {}, */
        tienda: "0", //selección
        mes: moment().month() + 1,
        anio: moment().year(),
        quincena: 1,

        existenElementos: false,
        completos: true,
        pdfBlob: null,
    },
    mounted: async function(){
        console.log("Ok Vue");
        moment.locale('es-MX');
        this.initFechas();
        //await this.getValores();
        await this.getTiendas();
        //await this.getDatos();
        this.cambiarNombreTitulo();
    },
    methods: {
        getTiendas: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                this.tiendas = response.data.data;

                this.todasLasTiendas.push({TCLAVE: "0", TNOMBRE: "TODAS LAS TIENDAS"})
                this.tiendas.forEach(tienda => {
                    this.todasLasTiendas.push(tienda);
                });
                KTApp.unblockPage();
            })
            .catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },

        getDatos: async function() {
            this.existenElementos = false;
            this.completos = true;
            this.datosTiendas = [];
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            let tiendasRequest = [];
            if(this.tienda === "0"){
                tiendasRequest = this.tiendas.map(tienda => {
                    return tienda.TCLAVE;
                })
            }
            else {
                tiendasRequest.push(this.tienda);
            }
            //console.log(this.tienda, tiendasRequest);
            for(tienda of tiendasRequest) {
            //tiendasRequest.forEach(async tienda => {
                await axios.get(`${GLOBAL_APISERVER}/private/supersoya/comisiones/ventas/?tienda=${tienda}&anio=${this.anio}&mes=${this.mes}&quincena=${this.quincena}`)
                .then(response => {
                    //console.log(response);
                    if(response.data.response === "success") {

                        let datosTienda = {
                            vendedoresVentas: response.data.data.VENDEDORES,
                            gerentesVentas: response.data.data.GERENTES,
                            datosExtra: response.data.extra
                        }

                        this.datosTiendas.push(datosTienda);
                        
                        /* this.vendedoresVentas = response.data.data.VENDEDORES;
                        this.gerentesVentas = response.data.data.GERENTES;
                        this.datosExtra = response.data.extra; */


                        if(response.data.data.VENDEDORES.length > 0)
                            this.existenElementos = true;
                        else {
                            this.completos = false;
                        }
                        
                        //KTApp.unblockPage();
                    }
                    else {
                        //KTApp.unblockPage();
                        // Swal.fire({
                        //     icon: "error",
                        //     title: "Error",
                        //     text: response.data.message
                        // });
                    }
                })
                .catch(error => {
                    console.log(error);
                    //KTApp.unblockPage();
                });
            //});
            }

            this.datosTiendas = this.datosTiendas.sort( (a,b) => {
                let datoA = a.datosExtra.TIENDA.TNOMBRE;
                let datoB = b.datosExtra.TIENDA.TNOMBRE;
                return datoA.localeCompare(datoB);
            });
            KTApp.unblockPage();
            if(!this.existenElementos) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "Sin registros"
                });
            } else if(!this.completos) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "Uno o más reportes no tienen registros"
                });
            }
            
        },
        initFechas:function () {
            let fecha = new Date(2000, 01, 01);
            let ultimoAnio = moment().year();
            for(let i = 2015; i <= ultimoAnio; i++){
                this.anios.push(i);
            }
            for(let i = 1; i <= 12; i++){
                fecha.setMonth(i-1);
                this.meses.push({val: i, mes: moment(fecha).format('MMMM')});
            }
        },
        modalPDF: function() {
            this.construirPDF(this.datosTiendas);
            $("#modal-imprimir").modal("show");
        },

        construirPDF: function(datosPDF){
            //TODO: si se cambia la estructura de los reportes, también se tiene que actualizar la estrucutra aquí
            this.pdfBlob = null;
            let doc = new jsPDF({format: 'a3', orientation: 'l'});

            let last = datosPDF.length -1;
            let idx = 0;

            for(tienda of datosPDF) {
                //resumen
                let head = [];
                if(tienda.datosExtra.QUINCENA == '1'){
                    head.push([{
                        content: `Adelanto por comisiones del ${tienda.datosExtra.FECHA_INICIO} al ${tienda.datosExtra.FECHA_FIN}`,
                        colSpan: 4
                    }]);
                    head.push(["Tienda", "Venta s/Imp", "Presupuesto", "% cumplimiento estimado"]);
                } else {
                    head.push([{
                        content: `Comisiones del ${tienda.datosExtra.FECHA_INICIO} al ${tienda.datosExtra.FECHA_FIN}`,
                        colSpan: 4
                    }]);
                    head.push(["Tienda", "Venta s/Imp", "Presupuesto", "% cumplimiento"]);
                }

                doc.autoTable( {
                    head: head,
                    body: [[`${tienda.datosExtra.TIENDA.TCLAVE} ${tienda.datosExtra.TIENDA.TNOMBRE}`, this.$options.filters.divisa(tienda.datosExtra.TOTAL_SIN_IMPUESTO), this.$options.filters.divisa(tienda.datosExtra.PRESUPUESTO), this.$options.filters.porcentaje(tienda.datosExtra.PORCENTAJE_CUMPL)]],
                });
                //cuerpo
                head = [];
                let body = [];
                let foot = [];
                if(tienda.datosExtra.QUINCENA == '1'){
                    head.push(['#NUMNOI','Vendedor', '# Ventas', 'Venta s/Imp', 'Venta c/Imp', 'Comisión %', '% Venta', 'Adelanto Com $', 'Ticket Prom c/Imp', 'Ticket Prom s/Imp', '# Transacciones']);
                    //body.push(['','','','','','','','','','','']);
                    tienda.vendedoresVentas.forEach(vendedor => {
                        body.push([
                            vendedor.NUMNOI === '0' ? '' : vendedor.NUMNOI,
                            vendedor.EMPLEADO,
                            vendedor.NUMERO_VENTAS,
                            this.$options.filters.divisa(vendedor.VENTA_SIN_IMPUESTO),
                            this.$options.filters.divisa(vendedor.VENTA_CON_IMPUESTO),
                            this.$options.filters.porcentaje(vendedor.PORCENTAJE_COM),
                            this.$options.filters.porcentaje(vendedor.PORCENTAJE_VENTA),
                            this.$options.filters.divisa(vendedor.ADELANTO_COM),
                            this.$options.filters.divisa(vendedor.PROMEDIO_TICKET_C_IMP),
                            this.$options.filters.divisa(vendedor.PROMEDIO_TICKET_S_IMP),
                            vendedor.NUM_TRANS,
                        ]);
                    });
                    let totalVendedores = [
                        '','Total','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL_SIN_IMPUESTO),'','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.ADELANTO_COM),'','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.COM_RESTANTE)
                    ];
                    totalVendedores = totalVendedores.map(elem => {
                        return { content: elem, styles: {fillColor: "#2980ba",textColor: "#ffffff",fontStyle: "bold"} }
                    })
                    body.push(totalVendedores);
                    tienda.gerentesVentas.forEach(gerente => {
                        body.push([
                            gerente.NUMNOI === '0' ? '' : gerente.NUMNOI,
                            `${gerente.EMPLEADO} (${gerente.emp_clave === 'GTE' ? 'Gerente' : 'Subgerente'})`,'',
                            this.$options.filters.divisa(gerente.VENTA_SIN_IMPUESTO),'',
                            this.$options.filters.porcentaje(gerente.PORCENTAJE_COM),'',
                            this.$options.filters.divisa(gerente.ADELANTO_COM),'','','','',
                        ]);
                    });
                    foot.push([
                        '','','','','','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.ADELANTO_COM),'','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.COM_RESTANTE)
                    ]);
                    foot.push([
                        '','','','',
                        `Total comisiones ${tienda.datosExtra.TIENDA.TNOMBRE}`,'','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.ADELANTO_COM),'','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.COM_RESTANTE)
                    ]);

                } else {
                    head.push(['#NUMNOI','Vendedor','# Ventas', 'Venta s/Imp', 'Venta c/Imp', 'Comisión %', 'Com Mensual $', '% Venta', 'Adelanto Com $', 'Com Restante $', '% Cumpl. Vendedor', 'Ticket Prom c/Imp', 'Ticket Prom s/Imp', '# Transacciones', 'Total $']);
                    //body.push(['','','','','','','','','','','','','','',''])
                    tienda.vendedoresVentas.forEach(vendedor => {
                        body.push([
                            vendedor.NUMNOI === '0' ? '' : vendedor.NUMNOI,
                            vendedor.EMPLEADO,
                            vendedor.NUMERO_VENTAS,
                            this.$options.filters.divisa(vendedor.VENTA_SIN_IMPUESTO),
                            this.$options.filters.divisa(vendedor.VENTA_CON_IMPUESTO),
                            this.$options.filters.porcentaje(vendedor.PORCENTAJE_COM),
                            this.$options.filters.divisa(vendedor.COM_MENSUAL),
                            this.$options.filters.porcentaje(vendedor.PORCENTAJE_VENTA),
                            this.$options.filters.divisa(vendedor.ADELANTO_COM),
                            this.$options.filters.divisa(vendedor.COM_RESTANTE),
                            this.$options.filters.porcentaje(vendedor.PORCENTAJE_CUMPL),
                            this.$options.filters.divisa(vendedor.PROMEDIO_TICKET_C_IMP),
                            this.$options.filters.divisa(vendedor.PROMEDIO_TICKET_S_IMP),
                            vendedor.NUM_TRANS,
                            this.$options.filters.divisa(vendedor.COM_RESTANTE),
                        ]);
                    });
                    let totalVendedores = [
                        '','Total','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL_SIN_IMPUESTO),'','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.COM_MENSUAL),'',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.ADELANTO_COM),
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.COM_RESTANTE),'','','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.VENDEDORES.COM_RESTANTE)
                    ];
                    totalVendedores = totalVendedores.map(elem => {
                        return { content: elem, styles: {fillColor: "#2980ba",textColor: "#ffffff",fontStyle: "bold"} }
                    })
                    body.push(totalVendedores);
                    tienda.gerentesVentas.forEach(gerente => {
                        body.push([
                            gerente.NUMNOI === '0' ? '' : gerente.NUMNOI,
                            `${gerente.EMPLEADO} (${gerente.emp_clave === 'GTE' ? 'Gerente' : 'Subgerente'})`,'',
                            this.$options.filters.divisa(gerente.VENTA_SIN_IMPUESTO),'',
                            this.$options.filters.porcentaje(gerente.PORCENTAJE_COM),
                            this.$options.filters.divisa(gerente.COM_MENSUAL),'',
                            this.$options.filters.divisa(gerente.ADELANTO_COM),
                            this.$options.filters.divisa(gerente.COM_RESTANTE),'','','','',
                            this.$options.filters.divisa(gerente.COM_RESTANTE)
                        ]);
                    });
                    foot.push([
                        '','','','','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.COM_MENSUAL),'',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.ADELANTO_COM),
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.COM_RESTANTE),'','','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.GERENTES.COM_RESTANTE)
                    ]);
                    foot.push([
                        '','','','',
                        `Total comisiones ${tienda.datosExtra.TIENDA.TNOMBRE}`,'',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.COM_MENSUAL),'',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.ADELANTO_COM),
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.COM_RESTANTE),'','','','',
                        this.$options.filters.divisa(tienda.datosExtra.TOTAL.COM_RESTANTE)
                    ]);
                }
                if(tienda.vendedoresVentas.length > 0){
                    doc.autoTable( {
                        head: head,
                        body: body,
                        foot: foot,
                    });
                }
                //agregar pág.
                if(idx < last){
                    doc.addPage("a3","landscape");
                }
                idx++;
            }
            //document.getElementById('objpdf').data = doc.output("datauristring");
            //FIXME: solución estrafalaria para que se actualice correctamente, al menos en chrome 17/08/22
            $( "#objpdf" ).replaceWith('<object id="objpdf" type="application/pdf" class="flex-grow-1" data="' + doc.output("datauristring") + '"></object>');
            this.pdfBlob = doc.output("blob");
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        },
        porcentaje: function(value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'percent',
                maximumFractionDigits: '2'
            });
            return formatter.format(value);
        }
    }
});