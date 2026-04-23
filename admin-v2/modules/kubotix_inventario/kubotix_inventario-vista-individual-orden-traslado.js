axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",
        id_orden: 0,
        descargar_orden: false,
    },
    mounted: function () {
        this.id_orden = parseInt(global_id_orden);
    },
    methods: {
        show_modal_generar_pdf: async function ()
        {
            appModalGeneradorOrdenesPDF.mostrar_orden_compra();
        }
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        id_orden: 6,
        orden: [],
        detalles: [],

        total_de_registros: 0,
        total_de_paginas: 1,

        cantidad_registros_elegida: 10,

        pagina_actual: 1,
    },
    mounted: function () {
        this.$nextTick(function () {
            this.id_orden = parseInt(global_id_orden);
            this.get_orden();
        });

        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_orden: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/detallada/?ID_ORDEN=' + this.id_orden + "&operacion=vista_orden_general");

            this.desbloquear_elemento('body');

            if (response.data.response == "success") { //Si se pudo obtener la data de la orden y se concedió el permiso de acceso
                this.orden = response.data.data;
                appSearch.descargar_orden = this.orden.DETALLE_CARGADO == 1;
            } 
            else {
                Swal.fire({
                    title: "¡No se ha podido obtener la orden!",
                    html: response.data.data.MENSAJE,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        history.back();
                    }
                });
            }
        },

        establecer_filtro: async function (_filtro) //Filtros de tabs manejados directamente en el front para no sobrecargar el servicio (esta práctica solo debe manejarse en casos donde solo se requiera ESTRICTAMENTE VER información)
        {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            if(_filtro == 1)
                this.orden.PRODUCTOS_FILTRADOS = this.orden.PRODUCTOS.filter(producto => producto.CANTIDAD_ENVIADA != null && producto.CANTIDAD_ENVIADA > 0);
            
            else if(_filtro == 2)
                this.orden.PRODUCTOS_FILTRADOS = this.orden.PRODUCTOS.filter(producto => producto.CANTIDAD_RECIBIDA != null && producto.CANTIDAD_RECIBIDA > 0);
            
            else if(_filtro == 3)
                this.orden.PRODUCTOS_FILTRADOS = this.orden.PRODUCTOS.filter(producto => producto.NOMBRE_INCIDENCIA_ENVIO != null && producto.NOMBRE_INCIDENCIA_ENVIO != '');
            
            else if(_filtro == 4)
                this.orden.PRODUCTOS_FILTRADOS = this.orden.PRODUCTOS.filter(producto => producto.NOMBRE_INCIDENCIA_RECEPCION != null && producto.NOMBRE_INCIDENCIA_RECEPCION != '');
            
            else
                this.orden.PRODUCTOS_FILTRADOS = this.orden.PRODUCTOS;
                
            this.desbloquear_elemento('body');
        },
        
        bloquear_elemento: function (_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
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
        },

        desbloquear_elemento: function (_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        }
    }
});

var appModalGeneradorOrdenesPDF = new Vue({
    el: "#vue-modal-imprimir-orden",
    data: {
        reporte: "",
        status: '',
    },
    mounted: function () {
    },

    methods: {
        mostrar_orden_compra: async function ()
        {
            let orden = app.orden;
            this.status = orden.NOMBRE_STATUS;
            let th = this;
            let reporte =  `
                            <style>
                                ${this.get_estilo_remision()}
                            </style>
                            <div class="reporte">
                                <div class="contenedor">
                                    <div class="encab_orden">
                                        <div class="encab_orden_colum">
                                            <div class="encab_orden_contenido1">
                                                <h2 class="encab_orden_titulo">ORDEN DE TRASLADO <span>${orden.CODIGO_INTERNO}</span></h2>
                                            </div>
                                        </div>
                                        <div class="encab_orden_colum">
                                            <div class="encab_orden_contenido2">
                                                <h2 class="encab_orden_empresa">
                                                    ${orden.EMPRESA}
                                                </h2>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="tbl_info">
                                        <tr>
                                            <td> Solicitada por:</td>
                                            <td> ${orden.NOMBRE_USUARIO_CREACION}</td>
                                            <td> Creada el:</td>
                                            <td>${orden.FECHA_CREACION}</td>
                                        </tr>

                            `;
                if(orden.NOMBRE_STATUS == 'ENVIADA' || orden.NOMBRE_STATUS == 'COMPLETADA' || orden.NOMBRE_STATUS == 'CANCELADA')
                    reporte +=  `
                                        <tr>
                                            <td>Envió:</td>
                                            <td>
                                                ${orden.NOMBRE_USUARIO_ENVIO?? 'Orden cancelada'} <br>
                                                <span class="text-muted">  ${orden.FECHA_ENVIADO?? ''} </span>
                                            </td>
                                            <td>Recibió:</td>
                                            <td>
                                                ${orden.NOMBRE_USUARIO_RECEPCION?? 'No recibida'} <br>
                                                <span class="text-muted">  ${orden.FECHA_RECIBIDO?? ''} </span>
                                            </td>
                                        </tr>
                                `;
                else
                    reporte +=  `
                                        <tr>
                                            <td>Programado de envío</td>
                                            <td>
                                                ${orden.FECHA_PROGRAMADA_ENVIO?? 'Sin programar'} <br>
                                            </td>
                                            <td>Estimado a recibir:</td>
                                            <td>
                                                ${orden.FECHA_ESTIMADA_RECEPCION?? 'Sin programar'} <br>
                                            </td>
                                        </tr>
                                `;

                let num_productos = 0, total_planificados = 0, total_recibidos = 0, total_enviados = 0;

                num_productos = orden.PRODUCTOS.length;

                
                orden.PRODUCTOS.forEach(producto => {
                        total_planificados += parseInt(producto.CANTIDAD_PLANIFICADA);
                        total_enviados += parseInt(producto.CANTIDAD_ENVIADA);
                        total_recibidos += parseInt(producto.CANTIDAD_RECIBIDA);
                    })

                reporte +=  `
                                        <table class="tbl_info_productos">
                                                <tr>
                                                    <th>No. productos</th>
                                                    <th>Unidades solicitadas</th>
                                                    <th>Unidades enviadas</th>
                                                    <th>Unidades recibidas</th>
                                                </tr>
                                                <tr>
                                                    <td>${num_productos}</td>
                                                    <td>${total_planificados}</td>
                                                    <td>${ ( orden.NOMBRE_STATUS == 'ENVIADA' || orden.NOMBRE_STATUS == 'COMPLETADA' || total_enviados > 0 )? total_enviados : 'Sin enviar'}</td>
                                                    <td>${orden.NOMBRE_STATUS == 'COMPLETADA'? total_recibidos :  'Sin recibir'}</td>
                                                </tr>
                                        </table>
                                        <table class="tbl_productos">
                                            <tr>
                                                <th colspan="2">Producto</th>
                                                <th>Solicitados</th>
                                                <th>Enviados</th>
                                                <th>Recibidos</th>
                                            </tr>
                            `;
                                            
                orden.PRODUCTOS.forEach((producto, index) => {
                    reporte += `
                                            <tr>
                                                <td>${ (index + 1) }</td>
                                                <td>
                                                    <p> 
                                                        ${producto.NOMBRE_PRODUCTO}
                                                        <span>${producto.SKU}</span>
                                                    </p>
                                                </td>
                                                <td>${producto.CANTIDAD_PLANIFICADA}</td>
                                                <td>${producto.CANTIDAD_ENVIADA?? '-'}</td>
                                                <td>${producto.CANTIDAD_RECIBIDA?? '-'}</td>
                                            </tr>
                                `;
                });

                                    reporte += `
                                        </table>
                                            <div class="contenido_pie">
                                                <div class="info_subtotal">
                                                    <div class="info_subtotal_colum">
                                                        <table class="tbl_subinfo mt-5">
                                                            <tr>
                                                                <th>Comentarios</th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    ${orden.COMENTARIOS?? '- Sin comentarios -'}
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div> <br><br>
                                                <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta orden de traslado, contactar a: <span> ${orden.NOMBRE_ALMACEN_ORIGEN} </span></p>
                                            </div>
                            </div>`;
            this.reporte = reporte;

            $("#vue-modal-imprimir-orden").modal("show");
        },

        imprimir: async function () {
            await  $('#reporte').printThis({
                        importCSS: true,
                        importStyle: false,
                        style: '@page { size: Letter  portrait; }',
                        printDelay: 1000, 
                    });
        },

        get_estilo_remision: function() 
        {
            return `
            @page {
                size: letter;
            }
            @media print and (color) {
                * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                }
            }
            
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;600;700&display=swap');
            
            body{
                margin: 0;
            }
              
            .contenedor {
                position: static;
                width: 21.59cm;
                margin: auto;
                page-break-before: always;
                page-break-after: always;
                page-break-inside: avoid;
                font-family: 'Poppins', sans-serif;
            }
            
            /* -----------Encabezado---------- */
            .encab_orden{
                display: flex;
                height: 15%;
                width: 100%;
            }
            .encab_orden_colum{
                display: flex;
                flex-direction: column;
                width: 50%;
                height: 100%;
            }
            .encab_orden_titulo{
                font-size: 20px;
                font-weight: bold;
                margin-left: 5%;
            }
            .encab_orden_titulo span{
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
                margin-top: 5px;
                font-size: 18px;
                font-weight: bold;
                opacity: .6;
            
            }
            .encab_orden_contenido1{
                display: inline-flex;
                flex-direction: column;
                width: 100%;
                height: 100%;
                margin-top: 10%;
            }
            .encab_orden_contenido2{
                display: inline-flex;
                flex-direction: column;
                width: 100%;
                height: 100%;
                align-items: end;
                margin-top: 10%;
            }
            .encab_orden_empresa{
                font-size: 22px;
                margin-right: 5%;
                font-weight: 600;
                margin-bottom: 5px;
            }
            .encab_orden_empresa_direccion{
                font-size: 13px;
                margin-right: 5%;
                width: 80%;
                margin-bottom: 10%;
                text-align: end;
                color: #7e7e7e;
                opacity: 0;
            }
            
            /* -----------Tabla de información---------- */
            .tbl_info,.tbl_proveedor{
                border-collapse: collapse;
                width: 95%;
                margin: auto;
                border-top: #adadad 1px solid;
            }
            .tbl_info td, .tbl_proveedor td{
                    padding: 10px;
                    font-size: 14px;
                    width:  16.66%;
            }
            .tbl_info td:nth-child(1), .tbl_proveedor td:nth-child(1){
                width: 5%;
                text-align: right;
            }
            .tbl_info td:nth-child(2), .tbl_proveedor td:nth-child(2){
                width: 25%;
                text-align: left;
                font-weight: bold
            }
            .tbl_info td:nth-child(3), .tbl_proveedor td:nth-child(3){
                width: 5%;
                text-align: right;
            }
            .tbl_info td:nth-child(4), .tbl_proveedor td:nth-child(4){
                width: 30%;
                text-align: left;
                font-weight: bold;
            }
            .tbl_info td:nth-child(5), .tbl_proveedor td:nth-child(5){
                text-align: right;
            }
            .tbl_info td:nth-child(6), .tbl_proveedor td:nth-child(6){
                text-align: left;
                font-weight: bold;
            }
            .title_proverdor{
                font-size: 15px;
                font-weight: 600;
                text-align: center;
            }
            
            /* -----------Tabla de productos---------- */
            .tbl_productos{
                border-collapse: collapse;
                width: 95%;
                margin: auto;
                margin-top: 2%;
            }
            .tbl_productos th{
                font-size: 14px;
                width:  16.66%;
                text-align: left;
                font-weight: 600;
                border-bottom: #adadad 1px solid;
                opacity: .6;
                padding: 10px 0;
            }
            .tbl_productos th:nth-child(1){
                width: 5%;
                font-size: 15px;
                text-align: center;
            }
            .tbl_productos td:nth-child(1) {
                width: 5%;
                text-align: center;
                font-size: 12px;
                font-weight: 600;
                color: #3699FF;
            }
            .tbl_productos td:nth-child(2){
                font-weight: bold;
                width: 30%;
            }
            .tbl_productos th:nth-child(2),.tbl_productos td:nth-child(3){
                text-align: center;
            }
            .tbl_productos th:nth-child(3),.tbl_productos td:nth-child(4){
                width: 13%;
                text-align: center;
            }
            .tbl_productos th:nth-child(4),.tbl_productos td:nth-child(5){
                width: 13%;
                text-align: center;
            }
            .tbl_productos th:nth-child(5),.tbl_productos td:nth-child(6){
                width: 13%;
                text-align: center;
            }
            .tbl_productos th:nth-child(6),.tbl_productos td:nth-child(6){
                width: 13%;
                text-align: center;
            }
            .tbl_productos th:nth-child(7),.tbl_productos td:nth-child(7){
                width: 13%;
                text-align: center;
            }
            .tbl_productos td:last-child{
                text-align: center;
                color: #3699FF;
                font-weight: bold;
            }
            
            .tbl_productos td{
                font-size: 13px;
                height: 5%;
                text-align: left;
            }
            .tbl_productos td:nth-child(2) p{
                width: 100%;
                margin: 0;
                padding: 0;
            }
            .tbl_productos td:nth-child(2) p span{
                font-size: 12px;
                font-weight: 600;
                opacity: .6;
                display: block;
                margin-bottom: 5px;
            }
            .contenido_pie{
                page-break-inside: avoid;
                margin-top: 5%;
                
            }
            .tbl_info_productos{
                border-collapse: collapse;
                width: 95%;
                margin: auto;
                text-align: center;
            }
            .tbl_info_productos th{
                font-size: 14px;
                width:  16.66%;
                text-align: center;
                font-weight: 600;
                opacity: .6;
                border-bottom: #adadad 1px solid;
            }
            .tbl_info_productos td{
                font-size: 13px;
                width: 20%;
                height: 10px;
                text-align: center;
                font-weight: bold;
            }
            .info_subtotal{
                display: flex;
                width: 95%;
                margin: auto;
                border-top: #adadad 1px solid;
                margin-top: 2%;
            }
            .info_subtotal_colum{
                display: flex;
                flex-direction: column;
                width: 50%;
                height: 100%;
                justify-content: center;
            
            }
            .tbl_subinfo{
                border-collapse: collapse;
                width: 100%;
                margin: auto;
            }
            .tbl_subinfo th{
                font-size: 14px;
                width:  16.66%;
                text-align: left;
                font-weight: 600;
                border-bottom: #adadad 1px solid;
                opacity: .6;
                padding: 10px 0;
                padding-left: 5px;
            }
            .tbl_subinfo td{
                font-size: 13px;
                width: 20%;
                text-align: left;
                padding: 10px 0;
                padding-left: 5px;
                font-weight: bold;
            }
            .tbl_subtotal{
                border-collapse: collapse;
            }
            .tbl_subtotal td{
                font-size: 13px;
                text-align: right;
                font-weight: bold;
            }
            .tbl_subtotal td:nth-child(1){
                text-align: right;
                width: 50%;
                font-weight: bold;
                font-size: 14px;
                opacity: .7;
            }
            .tbl_subtotal td:nth-child(2){
                text-align: left;
                width: 50%;
                color: #3699FF;
            }
            /* aplicar al ultimo tr */
            .tbl_subtotal tr:last-child td{
                padding-top: 10px;
                font-weight: bold;
                font-size: 18px;
                border-top: #adadad 1px solid;
            }
            .aclaracion_pedido{
                display: blocks;
                width: 95%;
                font-weight: bold;
                font-size: 12px;
            }
            .aclaracion_pedido span{
                color: #3699FF;
                margin-left: 5px;
            }
            `;
        }
    }
});