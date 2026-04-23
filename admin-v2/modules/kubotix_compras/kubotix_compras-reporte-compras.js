axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appSearch.ocultarTablas();
        appSearch.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        proveedor: "",
        estatus: "",
        remision: "",
        todos_almacenes:[],
        lista_proveedores:[],
        lista_estatus:[],
        lista_remisiones:[],
        columnas: [],    // Para la vista tabla (nuevo diseño)
        columnasExcel: [] // Para exportar Excel (formato original)
    },
    mounted: function () {
        this.get_all_almacenes();
        this.get_all_proveedores();
        this.get_all_remisiones();
        this.get_all_estatus();

        this.$nextTick(function () {
            this.ocultarTablas();
        });
    },
    methods: {
        ejecutar_busqueda: async function(){
            app.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            app.filtrar_registros();
            app.get_all_compras(app.cantidad_registros_elegida, app.pagina_actual);
            app.desbloquear_elemento('body');
        },
        get_all_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_almacenes/');
            this.todos_almacenes = response.data.data;
        },
        get_all_proveedores: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },
        get_all_remisiones: async function() {

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_remisiones/');
            console.log(response);
            this.lista_remisiones = response.data.data;
        },
        get_all_estatus: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_status/');
            this.lista_estatus = response.data.data;
        },
        descargar_reporte: async function(){
            app.generar_reporte_compras();
        },
        ocultarTablas: function() {
            app.ocultarAlmacen = this.almacen ? true : false;
            app.ocultarProveedor = this.proveedor ? true : false;
            app.ocultarRemision = this.remision ? true : false;
            app.ocultarEstatus = this.estatus ? true : false;
        },
    }
});


var app = new Vue({
    el: '#vue-content',
    data: {
        compras: [],
        columnas: [],
        reportes: [],

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        ocultarAlmacen: false,
        ocultarProveedor: false,
        ocultarRemision: false,
        ocultarEstatus: false,
    },
    mounted: function(){
        this.cargarColumnas();
        this.get_all_compras();
        this.filtrar_registros();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

            // NUEVO: Configuración de popovers
        $(document).on('mouseenter', '[data-toggle="popover"]', function () {
            $(this).popover({
                html: true,
                container: 'body',
                template: '<div class="popover" role="tooltip">' +
                            '<div class="arrow"></div>' +
                            '<h3 class="popover-header"></h3>' +
                            '<div class="popover-body"></div>' +
                            '</div>'
            }).popover('show');
            
        }).on('mouseleave', '[data-toggle="popover"]', function () {
                $(this).popover('hide');
        });
    },
    computed: {
        anchoColumnas(){
            const ancho = [];
            !this.ocultarAlmacen ? ancho.push(30) : undefined,
            !this.ocultarProveedor ? ancho.push(35) : undefined,
            !this.ocultarRemision ? ancho.push(35) : undefined,
            !this.ocultarEstatus ? ancho.push(35) : undefined,
            ancho.push(20, 50, 14, 15);
            return ancho.join(',');
        }
    },
    methods: {
        cargarColumnas: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/configuracion/obtener_columnas');

                // Estructura ORIGINAL para Excel (como estaba antes)
                const columnasOriginales = [
                    { nombre: 'REMISIÓN', campo: 'col_remision' },
                    { nombre: 'FECHA DE REMISIÓN', campo: 'col_fecha_recibida' },
                    { nombre: 'ISBN', campo: 'col_isbn' },
                    { nombre: 'LIBRO', campo: 'col_libro' },
                    { nombre: 'EXISTENCIAS', campo: 'col_existencias' },
                    { nombre: 'UNIDADES RECIBIDAS', campo: 'col_unidades_recibidas' },
                    { nombre: 'UNIDADES YA PAGADAS', campo: 'col_unidades_pagadas' },
                    { nombre: 'TOTAL PAGADO', campo: 'col_pago_total' },
                    { nombre: 'UNIDADES DEVUELTAS', campo: 'col_unidades_devueltas' },
                    { nombre: 'PRECIO POR UNIDAD', campo: 'col_precio_por_unidad' },
                    { nombre: 'DESCUENTO POR UNIDAD', campo: 'col_descuento_por_unidad' },
                    { nombre: 'COSTO POR UNIDAD', campo: 'col_costo_por_unidad' },
                    { nombre: 'COSTO EN PORCENTAJE', campo: 'col_costo_en_porcentaje' },
                    { nombre: 'COMENTARIOS', campo: 'col_comentarios' }
                ];

                // Estructura para la tabla visual
                const nuevoOrdenColumnas = [
                    { nombre: 'REMISIÓN', campo: 'col_remision', ancho: '100px' },
                    { nombre: 'PRODUCTO', campo: 'col_producto_combinado', ancho: '150px' },
                    { nombre: 'EXISTENCIAS', campo: 'col_existencias', ancho: '70px' },
                    { nombre: 'COSTO/PU', campo: 'col_costo_por_unidad', ancho: '100px' },
                    { nombre: 'COSTO %', campo: 'col_costo_en_porcentaje', ancho: '100px' },
                    { nombre: 'RECIBIDAS', campo: 'col_unidades_recibidas', ancho: '100px' },
                    { nombre: 'PAGADAS', campo: 'col_unidades_pagadas', ancho: '100px' },
                    { nombre: 'PRECIO/PU', campo: 'col_precio_por_unidad', ancho: '100px' },
                    { nombre: 'TOTAL PAGADO', campo: 'col_pago_total', ancho: '60px' }
                ];

                this.columnas = nuevoOrdenColumnas;
                this.columnasExcel = columnasOriginales;

            } catch (error) {
                console.error("Error al cargar las columnas: ", error);
            }
        },
        get_all_compras: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/reporte/compras?b='+appSearch.busqueda+'&rp='+null+'&p='+null+'&e='+appSearch.estatus+'&a='+appSearch.almacen+'&pr='+appSearch.proveedor+'&r='+appSearch.remision);            
            th.cantidad_total_registros = response.data.total;
            appSearch.total_de_resultados = th.cantidad_total_registros; 
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            
        },
        filtrar_registros: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/reporte/compras?b='+appSearch.busqueda+'&rp='+th.cantidad_registros_elegida+'&p='+th.pagina_actual+'&e='+appSearch.estatus+'&a='+appSearch.almacen+'&pr='+appSearch.proveedor+'&r='+appSearch.remision);
            th.compras = response.data.data;
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_all_compras();
        },
        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);  
            this.ir_inicio();
            await this.filtrar_registros();
            desbloquear_elemento('body');
        },
        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_registros();
            desbloquear_elemento('body');
        },
        obtenerValor(compra, campo) {
            // Para la columna de REMISIÓN
            if (campo === 'col_remision') {
                let comentario = compra['col_comentarios'] || 'Sin comentarios';
                let html = `<div style="position:relative">
                    <div style="display:inline-block; cursor: help;" 
                         data-toggle="popover" 
                         data-placement="right" 
                         data-trigger="hover"
                         data-container=".popover-container"
                         title="Comentario"
                         data-content="${comentario}">
                        ${compra[campo]||'-'}
                    </div>
                    <div class="text-muted small mt-1">${compra['col_fecha_recibida']||'-'}</div>
                </div>`;
                return html;
            }
            
            // Para la columna de PRODUCTO
            if (campo === 'col_producto_combinado') {
                return `<div>
                    <div>${compra['col_libro'] || '-'}</div>
                    <div class="text-muted small mt-1" style="font-size: 0.8rem; color: #6c757d;">
                        ${compra['col_isbn'] || '-'}
                    </div>
                </div>`;
            }
            
            return compra[campo] || '-';
        },
        generar_reporte_compras: async function()
        {
            let th = this;
            this.bloquear_elemento(document.body, '#000000', 0.7, null, "Procesando");

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/reporte/compras?b='+appSearch.busqueda+'&e='+appSearch.estatus+'&a='+appSearch.almacen+'&pr='+appSearch.proveedor+'&r='+appSearch.remision);

            if(response.data.response == "error")
            {
                Swal.fire({
                    title: "¡Lo sentimos!",
                    html: "Lo sentimos, por el momento el servicio no se encuentra disponible.<br> Intente recargar la página y vuelva a intentarlo o contacte a su administrador. <br> Código: "+  (response.data.data.CODIGO?? "Desconocido") + "<br> Mensaje: " + (response.data.data.MENSAJE?? "Problema con los servicios"),
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
            else
            {
                this.reportes = response.data.data;

                this.$nextTick(() => {
                    th.exportar_excel();
                })

            }
            this.desbloquear_elemento(document.body);
        },
        exportar_excel: async function() {
            try {
                toastr.success("En breve se descargará el excel de tu reporte de compras");
                
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js';
                document.head.appendChild(script);
                
                await new Promise((resolve) => {
                    script.onload = resolve;
                });
                
                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Reporte de compras');
                
                const headerStyle = {
                    font: {
                        bold: true
                    },
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'center'
                    }
                };
                
                const cellStyle = {
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };
                
                const headers = this.columnasExcel.map(col => col.nombre);
                const headerRow = worksheet.addRow(headers);
                
                headerRow.eachCell((cell) => {
                    cell.style = headerStyle;
                });
                
                this.reportes.forEach(compra => {
                    const rowData = this.columnasExcel.map(col => {
                        if (col.campo === 'col_remision') {
                            return compra['col_remision'] || '-';
                        } 
                        else if (col.campo === 'col_producto_combinado') {
                            return `${compra['col_libro'] || '-'} (${compra['col_isbn'] || '-'})`;
                        }
                        else if (col.campo.includes('fecha')) {
                            return compra[col.campo] || '-';
                        }
                        else if (col.campo.includes('cantidad') || col.campo.includes('precio')) {
                            return compra[col.campo] ? 
                                parseFloat(compra[col.campo]).toFixed(2) : '-';
                        }
                        else {
                            return compra[col.campo] || '-';
                        }
                    });
                    
                    const row = worksheet.addRow(rowData);
                    
                    row.eachCell((cell) => {
                        cell.style = cellStyle;
                        
                        const colNumber = cell.col;
                        const colConfig = this.columnasExcel[colNumber - 1];
                        if (colConfig.campo.includes('precio') || colConfig.campo.includes('total')) {
                            cell.numFmt = '"$"#,##0.00';
                        }
                    });
                });
                
                worksheet.columns.forEach(column => {
                    let maxLength = 0;
                    column.eachCell({ includeEmpty: true }, cell => {
                        let columnLength = cell.value ? cell.value.toString().length : 0;
                        if (columnLength > maxLength) {
                            maxLength = columnLength;
                        }
                    });
                    column.width = Math.min(Math.max(maxLength + 6, 15), 60); 
                });
                
                let nombreArchivo = this.generarNombreArchivo();
                
                const buffer = await workbook.xlsx.writeBuffer();
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = nombreArchivo;
                a.click();
                URL.revokeObjectURL(url);
                
            } catch (error) {
                toastr.error("Error al generar el archivo Excel: " + error.message);
                console.error("Error en exportar_excel:", error);
            }
        },
        
        generarNombreArchivo: function() {
            let nombreArchivo = "";
            if(this.ocultarAlmacen || this.ocultarProveedor || this.ocultarRemision || this.ocultarEstatus) {
                nombreArchivo = "Mi reporte de compras [";
                
                const parts = [];
                if (this.ocultarRemision) {
                    const remision = document.getElementById('selectRemision');
                    parts.push(remision.options[remision.selectedIndex].text);
                }
                if (this.ocultarAlmacen) {
                    const almacen = document.getElementById('selectAlmacen');
                    parts.push(almacen.options[almacen.selectedIndex].text);
                }
                if (this.ocultarProveedor) {
                    const proveedor = document.getElementById('selectProveedor');
                    parts.push(proveedor.options[proveedor.selectedIndex].text);
                }
                if (this.ocultarEstatus) {
                    const status = document.getElementById('selectEstatus');
                    parts.push(status.options[status.selectedIndex].text);
                }
                
                nombreArchivo += parts.join(", ") + "]";
            } else {
                nombreArchivo = "Reporte de todas las compras";
            }
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            
            return `${nombreArchivo}_${dia}-${mes}-${anio}.xlsx`;
        },
        
        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message) {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;
        
            KTApp.block(_obj, block_options);
        },
        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        }
    },
});

