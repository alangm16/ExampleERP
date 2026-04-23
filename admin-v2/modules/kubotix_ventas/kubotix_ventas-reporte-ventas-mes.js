axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',

});

var app = new Vue({
    el: '#vue-content',
    data: {
        fechas_disponibles: [],
        info: [], 
        lista_ventas:[],
        almacenes: [],
        fecha_inicial: null,
        fecha_final: null,
        almacen: null,
        total_de_registros: null,
        total_de_paginas: null,
        cantidad_de_registros: [10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
        orden_ascendente: true,
        
        //Excel
        colum_excel_reporte: [20, 40, 20, 30, 20, 20, 20, 20],
        datos_excel_agrupados:[],
        info_reporte_ventas_ticket:[],
    },
    watch: {
        fecha_inicial: function() {
            if (this.fecha_inicial && this.fecha_final) {
                this.pagina_actual = 1;
            }
        },
        fecha_final: function() {
            if (this.fecha_inicial && this.fecha_final) {
                this.pagina_actual = 1;
            }
        },
    },
    mounted: async function() {
    
        await this.get_info_instancia();
        await this.get_all_almacenes();
        const self = this;
    },
    methods: {
        fechas_recientes() {
            const fecha_mas_reciente = this.fechas_disponibles.reduce((fecha_maxima, fecha_actual) => {
                const momento_actual = moment(`${fecha_actual.anio}-${fecha_actual.mes}`, 'YYYY-MM');
                if (!fecha_maxima || momento_actual.isAfter(fecha_maxima)) {
                    return momento_actual.toDate();
                }
                return fecha_maxima;
            }, null);
    
            return fecha_mas_reciente;
        },
        convertir_numero_a_moneda: function(_valor_numerico) {
            return global_numero_a_moneda_mxn(_valor_numerico);
        },

        get_info_instancia: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/ventas/filtro_mensual/');
            if(response.data.response == "success")   
                this.info = response.data.info_proyecto;
        }, 

        get_all_almacenes: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/all_almacenes/');
            if(response.data.response = "success")
                this.almacenes = response.data.data;
        },
        
        obtener_reporte_venta: async function () {
                const response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/reporte/filtro_x_fechas/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&almacen=${this.almacen}`);
                this.lista_ventas = response.data.data;
                this.total_de_registros = parseInt(response.data.NUM_VENTAS); 
                this.total_de_paginas = 0; 
                if (this.lista_ventas.length > 0) {
                    this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
                }
        },
        
        limpiar_registros: function () {
            this.lista_ventas = [];
            this.fecha_inicial = null;
            this.fecha_final = null;
        },
        
        cambiar_cantidad_registros: async function () { 
            if (this.registros_elegidos === -1) {
                this.registros_elegidos = this.total_de_registros;
            }        
            this.pagina_actual = 1;
            await this.obtener_reporte_venta();  
        },
    
        mover_pagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_de_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.obtener_reporte_venta();
            
            this.pagina_actual == this.total_de_paginas               
        },
    
        obtener_reporte_orden: async function() {           
            const response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/reporte/filtro_x_fechas/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&almacen=${this.almacen}`);
            
            if (this.orden_ascendente) {
                this.lista_ventas = response.data.data.sort((a, b) => new Date(a.FECHA_VENTA) - new Date(b.FECHA_VENTA));
            } 
            else 
            {
                this.lista_ventas = response.data.data.sort((a, b) => new Date(b.FECHA_VENTA) - new Date(a.FECHA_VENTA));
            }

            this.total_de_registros = parseInt(response.data.NUM_VENTAS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;            
        },

        alternar_orden() {
            this.orden_ascendente = !this.orden_ascendente;
            this.obtener_reporte_orden();
        },

        agrupar_datos_excel: function() {
            const grupos = {};
        
            this.info_reporte_ventas_ticket.forEach(item => {
                const ticket = item.TICKET;
                if (!grupos[ticket]) {
                    grupos[ticket] = [];
                }
                grupos[ticket].push(item);
            });
        
            const datos_agrupados = Object.values(grupos).slice().reverse(); 
            this.datos_excel_agrupados = datos_agrupados;
        },

        columnas_excel:async function ()
        {
            this.fecha = this.fecha_inicial || this.fecha_final ? true : false;    
        },

        exportar_reporte_excel: async function() 
        {
            await this.columnas_excel();
        
            let nombre_archivo = "Reporte ventas";

            if (this.fecha) 
            {
                nombre_archivo += ` [${this.fecha_inicial} al ${this.fecha_final}]`;
            }
            
            const fecha_actual = new Date();
            const dia = fecha_actual.getDate().toString().padStart(2, '0');
            const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fecha_actual.getFullYear().toString().slice(-2);
            nombre_archivo += `_${dia}-${mes}-${anio}`;
        
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/ventas/reporte/ventas_ticket_excel/?fecha_inicial=${this.fecha_inicial}&fecha_final=${this.fecha_final}&almacen=${this.almacen}`); 
            this.info_reporte_ventas_ticket = response.data.data;
            if(this.info_reporte_ventas_ticket == '' || this.info_reporte_ventas_ticket == null || this.info_reporte_ventas_ticket == undefined) {
                Swal.fire({
                    title: "¡No se encontraron datos!",
                    html: "No hay datos para exportar <br> <strong>Parece que no hay datos asociados a la fecha</strong>",
                    icon: "warning",
                    comfirmButtonText: "OK"
                });
                return;
            }
            else
            {
                this.agrupar_datos_excel();
        
                toastr.success("En breve se descargará el Excel del Reporte");
                this.$nextTick(() => {
                    let tabla_reporte = document.getElementById("tabla-reporte-ticket");
                    TableToExcel.convert(tabla_reporte, {
                        name: nombre_archivo + ".xlsx",
                        sheet: {
                            name: 'Ventas por ticket',
                        },
                    });
                });
            }
        },

        descargar_archivo: async function()
        {
            app.exportar_reporte_excel();
        },
    }
});