axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        parque: "",
        estado: "",
        parques: [],
        estados: [],
        sitios: [],
        seleccion: "Selecciona un sitio",
        info_sitio: [],
        envioCorreo: false,
        colum_excel: [10, 60, 30, 25, 50, 20, 15, 60],
        sitiosSeleccionados: []       
    },
    mounted: function function_name() {    

        if (global_busqueda !== null) { this.busqueda = global_busqueda; }  
        this.get_sitios();

    },
    methods: {
        ejecutar_busqueda: function(){
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);     
            _url.searchParams.set('parq', this.parque);       
            _url.searchParams.set('estado', this.estado);       
            window.location.href = _url;
        },      
        get_sitios: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + "/private/zonaepi/solicitudes/sitios/");
            th.sitios = response.data.data;
        },  
        sitio_seleccionado: async function(opcion){
            await axios.get(GLOBAL_APISERVER + "/private/zonaepi/solicitudes/sitio/detalles/?SITIO=" + opcion)
            .then(response => {
                this.info_sitio.push(...response.data.data);
                this.seleccion = this.sitiosSeleccionados.join(", ");
                //console.log(this.info_sitio);
            })
            .catch(error => {
                console.log(error);
            })
        },
        mostrar_modal_lista_sitios: function(){
            $("#modal-lista-sitios").modal("show");
        },
        seleccionar_y_mostrar_detalles: async function(sitio) {
            $("#modal-lista-sitios").modal("hide");
            $("#modal-detalles-sitio").modal("show");
        },
        descargar: async function() {
            let sitiosSeleccionadosIds = this.sitiosSeleccionados;
            if (sitiosSeleccionadosIds.length === 0) {
                toastr.warning("Debe seleccionar al menos un sitio para descargar las solicitudes.");
                return;
            }

            this.info_sitio = [];

            for (let i = 0; i < sitiosSeleccionadosIds.length; i++) {
                let idSitio = sitiosSeleccionadosIds[i];
                await this.sitio_seleccionado(idSitio);
            }

            toastr.success("En breve se descargarán los excels de las solicitudes de los sitios seleccionados.");

            let info_sitio = this.info_sitio;

            // Filtrar los datos en dos conjuntos según el atributo TIPO_SOLICITUD
            let solicitudesEPI = info_sitio.filter(opcion => opcion.TIPO_SOLICITUD == 0);
            let solicitudesRopaTrabajo = info_sitio.filter(opcion => opcion.TIPO_SOLICITUD == 1);

            // Crear y descargar los archivos Excel
            if (solicitudesEPI.length > 0) {
                this.descargar_excel_sitio(solicitudesEPI, 'EPI');
            }
            if (solicitudesRopaTrabajo.length > 0) {
                this.descargar_excel_sitio(solicitudesRopaTrabajo, 'Ropa Trabajo');
            }
        },
        
        ver_solicitudes: async function() {
            let sitiosSeleccionadosIds = this.sitiosSeleccionados;
            if (sitiosSeleccionadosIds.length === 0) {
                toastr.warning("Debe seleccionar al menos un sitio para ver las solicitudes.");
                return;
            }

            this.info_sitio = [];

            for (let i = 0; i < sitiosSeleccionadosIds.length; i++) {
                let idSitio = sitiosSeleccionadosIds[i];
                await this.sitio_seleccionado(idSitio);
            }
            //console.log(this.info_sitio);
            
            this.seleccionar_y_mostrar_detalles();
        },

        descargar_excel_sitio: function(solicitudes, tipoSolicitud){
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);

            let solicitud = `Solicitudes de ${tipoSolicitud} `;
            let nombre_archivo = solicitud + `${this.seleccion}`;
            nombre_archivo += `_${dia}-${mes}-${anio}`;

            // Crear una tabla virtual en el documento para TableToExcel
            let tabla_virtual = document.createElement('table');
            tabla_virtual.setAttribute('id', `tabla-virtual-${tipoSolicitud}`);
            tabla_virtual.classList.add('table', 'table-bordered');
            tabla_virtual.setAttribute('data-cols-width', this.colum_excel.join(", ")); // Agregar el atributo data-cols-width

            // Construir la estructura de la tabla
            let thead = `
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Tecnología</th>
                        <th scope="col">Sitio</th>
                        <th scope="col">Razón Social</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Talla</th>
                        <th scope="col">Comentarios</th>
                        <th scope="col">Solicitante</th>
                    </tr>
                </thead>
            `;
            let tbody = '<tbody>';
            // Agregar filas con datos
            solicitudes.forEach((opcion, index) => {
                tbody += `
                    <tr>
                        <th scope="row">${index + 1}</th>
                        <td>${opcion.NOMBRE}</td>
                        <td class="text-center">${opcion.TECNOLOGIA}</td>
                        <td class="text-center">${opcion.SITIO}</td>
                        <td>${opcion.RAZON_SOCIAL}</td>
                        <td>${opcion.CANTIDAD}</td>
                        <td>${opcion.TALLAS || ''}</td>
                        <td style="max-width: 400px; word-wrap: break-word;">${opcion.COMENTARIOS}</td>
                        <td>${opcion.NOMBRE_CREADOR ? opcion.NOMBRE_CREADOR + ' ' + opcion.FECHA_CREACION : opcion.SOLICITANTE + ' ' + opcion.FECHA_CREACION}</td>
                    </tr>
                `;
            });
            tbody += '</tbody>';

            // Completar la tabla virtual
            tabla_virtual.innerHTML = thead + tbody;

            // Agregar la tabla virtual al documento
            document.body.appendChild(tabla_virtual);

            // Convertir la tabla virtual a Excel utilizando TableToExcel
            TableToExcel.convert(tabla_virtual, {
                name: nombre_archivo + ".xlsx",
                sheet: {
                    name: 'Solicitudes',
                },
            });

            // Eliminar la tabla virtual del documento después de la descarga
            document.body.removeChild(tabla_virtual);

        }

    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        ajeno: {
            NOMBRE: '',
            CORREO: '',
            AREA: '',
            OTRO_AREA: '',
            SITIO: '',
            JEFE: '',
            SITUACION: '',
            PERIORICIDAD: '',
            PRIMER_VISITA: '',
            VISITA: '',
            OTRO_VISITA: '',
            ACTIVIDAD: ''
        },
        areas: [],        
        epis: [],
        ropa: [],
        sitios: [], 
        articulos_solicitados: [],
        solicitudes: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        hoy: "",        
        observaciones: "",        
        global_repo: "",
        id: 0,
        nuevaFI: "",        
        solicitante: "",
        vista_mostrar: 0,
        colum_excel: [10, 60, 30, 25, 50, 20, 60],
        estatus_filtro: 'RECIBIDO',
        dropzones:{
            acuse: null
        },
        folio_solicitud: "",
        id_solicitud_seleccionada: "",
        acuse_info: {
            FILENAME: "",
            NAME: ""
        }
    },
    mounted: function(){     
        this.bucket= GLOBAL_PUBLIC_REPO;
        // Obtener el estatus de la URL si existe
        const urlParams = new URLSearchParams(window.location.search);
        const estatusParam = urlParams.get('estatus');   

        if (estatusParam) {
            this.estatus_filtro = estatusParam;
            
            // También debemos activar la pestaña correspondiente
            if (estatusParam === 'COMPLETADO') {
                // Activar manualmente la pestaña COMPLETADOS
                $('button[data-toggle="tab"][href="#Cont-Completados"]').tab('show');
            } else {
                // Por defecto, activar la pestaña RECIBIDOS
                $('button[data-toggle="tab"][href="#Cont-Recibidos"]').tab('show');
            }
        } else {
            this.estatus_filtro = 'RECIBIDO'; // Valor por defecto
        }

        this.get_all_solicitudes(this.estatus_filtro); 
        this.tab_seleccionado();
        this.buscar_catalogos();    
        this.inicializa_dropzone('acuse'); 
        this.global_repo = GLOBAL_PUBLIC_REPO;

    },
    methods: {       
        tab_seleccionado: function()
        {
            let th = this;
            $('button[data-toggle="tab"]').on('shown.bs.tab', (e) => {
                const targetTab = $(e.target).attr('href');
                let nuevo_estatus = '';

                if (targetTab === '#Cont-Recibidos') {
                    nuevo_estatus = 'RECIBIDO';
                }
                else if (targetTab === '#Cont-Completados'){
                    nuevo_estatus = 'COMPLETADO'; 
                } 
                
                th.estatus_filtro = nuevo_estatus;
                
                th.pagina_actual = 1;
                
                // Actualizar la URL sin recargar la página
                var _url = new URL(window.location.href);
                _url.searchParams.set('p', 1);
                _url.searchParams.set('estatus', nuevo_estatus);
                window.history.pushState({}, '', _url);
                
                // Cargar los datos con el nuevo estatus
                th.get_all_solicitudes(nuevo_estatus);
            });
        },
        get_all_solicitudes: async function(estatus) {
            let th = this;

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando solicitudes...'
            });


            th.solicitudes = [];

             try {
                if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                    let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/solicitudes/?p='+th.pagina_actual+'&estatus='+estatus)
                    th.solicitudes = response.data.data;
                    appSearch.total_de_resultados = response.data.total;
                }

                th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            } catch (error) {
                console.error("Error al cargar solicitudes:", error);
            } finally {
                KTApp.unblockPage();
            }

        },
        buscar_catalogos: async function (){                   
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/solicitudes/catalogos/")
                .then(response => {                                            
                    this.epis = response.data.data.EPIS;
                    this.ropa = response.data.data.ROPA;
                    this.sitios = response.data.data.SITIOS;        
                    this.areas = response.data.data.AREAS;                                
                })
            .catch(error => {
                console.log(error);
            })
        },
        mover_pagina: function(_p){
            if (_p < 1 || _p > this.total_de_paginas) {
                return;
            }
            
            this.pagina_actual = _p;
            
            // Actualizar la URL sin recargar la página (para mantener la navegación del historial)
            var _url = new URL(window.location.href);
            _url.searchParams.set('p', _p);
            _url.searchParams.set('estatus', this.estatus_filtro);
            window.history.pushState({}, '', _url);
            
            // Cargar los datos con la nueva página
            this.get_all_solicitudes(this.estatus_filtro);
        },
        format_date(_f){
            if (_f) {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },
        exportar_excel_solicitud: async function(id, solicitud)
        {   
            toastr.success("En breve se descargará el excel de la solicitud.");

            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/solicitudes/detalles_solicitud/?ID_SOLICITUD="+id)
            .then(response => {
                this.articulos_solicitados = response.data.data; 
                this.solicitante = response.data.solicitante;                         
            })
            .catch(error => {
                console.log(error);
            }) 
            //establecer el nombre del archivo
            let nombre_archivo_2 = "Solicitud";       
            
            if(solicitud == 0){
                nombre_archivo_2 += " de EPIs";
            }
            else{
                nombre_archivo_2 += " de Ropa de Trabajo"
            }
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_2 += `_${dia}-${mes}-${anio}`;
                
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("datatable-solicitud-excel");
                
                $('#datatable-solicitud-excel').find('tr').css('border', '1px solid #000');
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Solicitud',
                    },
                });
                
                })            
            
        },      
        visualizar_detalle: async function(id, solicitud){
            this.vista_mostrar = solicitud;
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/solicitudes/detalles_solicitud/?ID_SOLICITUD="+id)
            .then(response => {                                            
                console.log(response);  
                this.articulos_solicitados = response.data.data;                          
            })
            .catch(error => {
                console.log(error);
            }) 

            $("#modal-detalle-solicitud").modal("show");
        },
        visualizar_formulario: async function(solicitud){
            this.ajeno = solicitud;        
            $("#modal-formulario").modal("show");
        },
        descargarFormulario: async function(){
            toastr.success("En breve se descargará el excel del formulario.");

            this.$nextTick(() => {
                let tabla_formulario = document.getElementById("datatable-formulario-excel");
              
                $('#datatable-formulario-excel').find('tr').css('border', '1px solid #000');
              
                // Exportar la tabla
                TableToExcel.convert(tabla_formulario, {
                  name: "Formulario Solicitud" + ".xlsx",
                  sheet: {
                    name: 'Formulario',
                  },
                });
              });
        },
        abrir_modal_para_archivo: function(tipo, index, folio)
        {
            this.folio_solicitud = folio;
            this.id_solicitud_seleccionada = index;
            
            if (this.dropzones[tipo]) 
            {
                this.dropzones[tipo].removeAllFiles(false);
            }

            if (this.acuse_info.FILENAME) {
                $('#dz-acuse-solicitud').hide();
            } else {
                $('#dz-acuse-solicitud').show();
            }

            $(`#modal-${tipo}-dz`).modal('show');
        },
        inicializa_dropzone: function(tipo)
        { 
            const opcion = { 
                acuse: {
                    id_dropzone: "#dz-acuse-solicitud",
                    id_modal: '#modal-acuse-dz',
                }
            }

            if (this.dropzones[tipo]) 
            {
                this.dropzones[tipo].destroy();
            }
   
            let thiss = this;
            
            this.dropzones[tipo] = new Dropzone(opcion[tipo].id_dropzone, //según los datos de 'opcion' y 'tipo'
            { 
                url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/',
                paramName: "myfile",
                maxFiles: 1,
                addRemoveLinks: true,
                dictRemoveFile: "Eliminar",
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                acceptedFiles: ".pdf",
                dictInvalidFileType: "El tipo de archivo que deseas subir no se encuentra entre los admitidos.",
                init: function() 
                {
                    this.on("addedfile", function(file) 
                    {
                        file.index = thiss.id_solicitud_seleccionada;

                    });
                    
                    this.on("sending", function(file, xhr, formData) 
                    {
                        formData.append("solicitud_index", thiss.id_solicitud_seleccionada);
                    });
                    
                    this.on("success", function(file, response) 
                    {        
                        if (response.response === "success") 
                        {
                            thiss.acuse_info = {
                                FILENAME: response.filename,
                                NAME: response.name
                            };

                            $(opcion[tipo].id_dropzone).hide();
                            
                            toastr.success('Archivo agregado correctamente', '¡Éxito!');
                        } 
                        else 
                        {
                            toastr.error('Algo salió mal.', '¡Error!');
                        }
                    });
                    
                    this.on("removedfile", function(file) 
                    {
                        if (file.status === "success") 
                        {
                            thiss.acuse_info = {
                                FILENAME: "",
                                NAME: ""
                            };
                        }
                    });
                    
                    this.on("error", function(file, errorMessage) 
                    {
                        console.error("Error en Dropzone:", errorMessage);

                        if (file.type !== "application/pdf") 
                        {
                            toastr.error('El tipo de archivo no es válido', '¡Error!');
                            setTimeout(() => {
                                this.removeFile(file);
                            }, 3500);
                        } 
                        else 
                        {
                            toastr.error('Error al subir el archivo', '¡Error!');
                        }
                    });
                }
            });
        },
        eliminar_archivo_cargado: function() {
            // Limpiar la información del archivo
            this.acuse_info = {
                FILENAME: "",
                NAME: ""
            };
            
            // Limpiar Dropzone y mostrarlo nuevamente
            if (this.dropzones.acuse) {
                this.dropzones.acuse.removeAllFiles(true);
                $('#dz-acuse-solicitud').show();
            }
            
            toastr.info('Archivo eliminado', 'Información');
        },
        obtener_datos_y_generar_pdf: async function() {
            try {
                // Obtener datos de la solicitud usando el mismo endpoint que usas para Excel
                const response = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/solicitudes/detalles_solicitud/?ID_SOLICITUD=${this.id_solicitud_seleccionada}`);
                
                if (response.data && response.data.response === "success") {
                    // Filtrar solo los registros que tienen nombre (no null)
                    const equiposValidos = response.data.data.filter(item => item.NOMBRE != null);
                    
                    // Procesar los datos para el PDF
                    const datos_solicitud = {
                        folio: this.folio_solicitud,
                        solicitante: response.data.solicitante,
                        tipo_solicitud: response.data.tipo_solicitud,
                        sitio_trabajo: equiposValidos[0]?.SITIO || 'Zopiloapan', // Usar el primer equipo válido
                        departamento: equiposValidos[0]?.TECNOLOGIA || 'WIND', // Usar la tecnología como departamento
                        equipos: this.procesar_equipos_para_pdf(equiposValidos)
                    };
                    
                    // Generar el PDF
                    this.generar_pdf_acuse(datos_solicitud);
                    
                    // Mostrar mensaje para que el usuario imprima y firme el documento
                    Swal.fire({
                        title: 'Acuse generado',
                        text: 'El acuse ha sido generado. Por favor, imprime el documento, completa los campos restantes y subre el archivo firmado.',
                        icon: 'info',
                        confirmButtonText: 'Entendido'
                    });
                }
            } catch (error) {
                console.error("Error al obtener datos:", error);
                Swal.fire({
                    title: 'Error',
                    text: 'Ocurrió un error al obtener los datos de la solicitud',
                    icon: 'error',
                    confirmButtonText: 'Continuar'
                });
            }
        },
        procesar_equipos_para_pdf: function(articulos_solicitados) {
            if (!articulos_solicitados || articulos_solicitados.length === 0) {
                return [];
            }
            
            // Convertir los artículos al formato esperado para el PDF
            return articulos_solicitados.map(articulo => {
                let descripcion = articulo.NOMBRE || '';
                
                // Agregar talla si existe
                if (articulo.TALLA && articulo.TALLA !== '') {
                    descripcion += ' | Talla: ' + articulo.TALLA;
                }
                
                return {
                    cantidad: articulo.CANTIDAD || '1', // Si no hay cantidad, poner 1 como default
                    descripcion: descripcion
                    // No incluimos tipo_entrega ya que ahora los campos se dejan vacíos
                };
            });
        },
        generar_filas_tabla_pdf: function(equipos) {
            // Encabezados de la tabla
            const headers = [
                [
                    { text: 'Cantidad', style: 'tableHeader', rowSpan: 2, alignment: 'center' },
                    { text: 'Descripción Equipo de\nProtección Personal', style: 'tableHeader', rowSpan: 2, alignment: 'center' },
                    { text: 'Tipo de Entrega', style: 'tableHeader', colSpan: 3, alignment: 'center' },
                    {},
                    {},
                    { text: 'Fecha de\nEntrega', style: 'tableHeader', rowSpan: 2, alignment: 'center' },
                    { text: 'Firma Recibido', style: 'tableHeader', rowSpan: 2, alignment: 'center' },
                    { text: 'Entregó', style: 'tableHeader', rowSpan: 2, alignment: 'center' }
                ],
                [
                    {},
                    {},
                    { text: 'Nuevo', style: 'tableHeader', alignment: 'center' },
                    { text: 'Reposición\npor daño', style: 'tableHeader', alignment: 'center' },
                    { text: 'Reposición por\npérdida', style: 'tableHeader', alignment: 'center' },
                    {},
                    {},
                    {}
                ]
            ];
            
            // Agregar filas de equipos
            const filas = headers;
            
            // Si hay equipos, agregarlos
            if (equipos && equipos.length > 0) {
                equipos.forEach(equipo => {
                    filas.push([
                        { text: equipo.cantidad || '', alignment: 'center' },
                        { text: equipo.descripcion || '', alignment: 'left' },
                        { text: '', alignment: 'center' }, // Tipo de entrega vacío
                        { text: '', alignment: 'center' }, // Tipo de entrega vacío
                        { text: '', alignment: 'center' }, // Tipo de entrega vacío
                        { text: '', alignment: 'center' }, // Fecha de entrega (vacío para llenar)
                        { text: '', alignment: 'center' }, // Firma recibido (vacío para llenar)
                        { text: '', alignment: 'center' }  // Entregó (vacío para llenar)
                    ]);
                });
            }
            
            // Si no hay equipos, agregar al menos una fila vacía
            if (filas.length <= 2) {
                filas.push([
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'left' },
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'center' },
                    { text: '', alignment: 'center' }
                ]);
            }
            
            return filas;
        },
        generar_pdf_acuse: function(datos_solicitud) {
            // Fecha actual para el PDF
            const fechaActual = new Date();
            const fechaFormateada = fechaActual.toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            // Definir el contenido del PDF
            const docDefinition = {
                content: [
                    // Encabezado con título
                    {
                        columns: [
                            // Placeholder para logo
                            {
                                image: 'data:image/png;base64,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',
                                width: 80,
                                height: 40,
                                margin: [0, 0, 0, 10]
                            },
                            // Título y formato
                            {
                                text: [
                                    { text: 'Formato GRE_CAM_QSE_FR_016 Versión no. 2\n', fontSize: 10, color: '#666' },
                                    { text: `Asunto: ${parseInt(datos_solicitud.tipo_solicitud) == 0 ? 'Entrega de EPIs' : 'Entrega de Ropa de trabajo'}\n`, fontSize: 14, bold: true }
                                ],
                                alignment: 'right',
                                margin: [0, 10, 0, 0]
                            }
                        ]
                    },
                    
                    // Información general
                    { text: '\n' },
                    {
                        table: {
                            widths: ['*', '*'],
                            body: [
                                [
                                    { text: 'NOMBRE', style: 'tableHeader' },
                                    { text: 'SITIO DE TRABAJO', style: 'tableHeader', alignment: 'center' }
                                ],
                                [
                                    { text: '', border: [true, true, true, true], height: 25, alignment: 'center', valign: 'middle' },
                                    { text: datos_solicitud.sitio_trabajo || '', alignment: 'center', valign: 'middle', border: [true, true, true, true], height: 25 }
                                ],
                                [
                                    { text: 'PUESTO', style: 'tableHeader' },
                                    { text: 'DEPARTAMENTO', style: 'tableHeader', alignment: 'center' }
                                ],
                                [
                                    { text: '', border: [true, true, true, true], height: 25, alignment: 'center', valign: 'middle' },
                                    { text: datos_solicitud.departamento || '', alignment: 'center', valign: 'middle', border: [true, true, true, true], height: 25 }
                                ]
                            ]
                        },
                        layout: 'noBorders'
                    },
                    
                    // Espacio
                    { text: '\n\n' },
                    
                    // Tabla principal de equipos
                    {
                        style: 'tableExample',
                        table: {
                            //widths: [60, '*', 80, 80, 80, 80, 80, 80], // Anchos ajustados para ocupar todo el espacio
                            widths: ['10%', '25%', '10%', '10%', '10%', '10%', '10%', '15%'],
                            headerRows: 2,
                            keepWithHeaderRows: true,
                            body: this.generar_filas_tabla_pdf(datos_solicitud.equipos)
                        },
                        layout: {
                            fillColor: function (rowIndex, node, columnIndex) {
                                return (rowIndex === 0 || rowIndex === 1) ? '#387a5b' : null;
                            },
                            hLineWidth: function (i, node) {
                                return 1;
                            },
                            vLineWidth: function (i, node) {
                                return 1;
                            },
                            hLineColor: function (i, node) {
                                return 'gray';
                            },
                            vLineColor: function (i, node) {
                                return 'gray';
                            }
                        }
                    },
                    
                    // Pie de página con notas
                    { text: '\n\n' },
                    {
                        text: 'Por medio de la firma de recepción del EPP el colaborador se compromete a cuidarlo y utilizarlo de manera adecuada tomando en cuenta la obligatoriedad de su uso de acuerdo a los riesgos a los que está expuesto.',
                        fontSize: 9,
                        alignment: 'justify',
                        margin: [40, 0, 40, 0] // Agregar márgenes para respetar los bordes
                    },
                    { text: '\n' },
                    {
                        text: 'NOTA. En el caso de ser reposición por extravío deberá autorizarlo y firmarlo el Gerente/Superintendente de Sitio y/o jefe de HSEQ.',
                        fontSize: 9,
                        alignment: 'justify',
                        italics: true,
                        margin: [40, 0, 40, 0] // Agregar márgenes para respetar los bordes
                    },
                    
                    // Pie de página con información de la solicitud
                    { text: '\n\n' },
                    {
                        text: [
                            { text: 'Solicitante: ', fontSize: 8 },
                            { text: datos_solicitud.solicitante || '', fontSize: 8, bold: true },
                            { text: ' | Folio: ', fontSize: 8 },
                            { text: datos_solicitud.folio || '', fontSize: 8, bold: true },
                            { text: ' | Fecha: ', fontSize: 8 },
                            { text: fechaFormateada, fontSize: 8, bold: true }
                        ],
                        alignment: 'right',
                        margin: [0, 20, 40, 0] // Margen derecho para respetar los bordes
                    }
                ],
                
                // Estilos
                styles: {
                    tableHeader: {
                        bold: true,
                        fontSize: 10,
                        color: 'white',
                        alignment: 'center',
                        fillColor: '#387a5b'
                    },
                    tableExample: {
                        margin: [40, 5, 40, 15] // Márgenes para respetar los bordes de la página
                    }
                },
                
                // Configuración de página
                pageMargins: [40, 60, 40, 60],
                defaultStyle: {
                    fontSize: 10
                },
                pageSize: 'LETTER',
                pageOrientation: 'landscape' // Orientación landscape para mejor visualización
            };
            
            // Crear el PDF con nombre descriptivo
            const nombreArchivo = `ACUSE_FOLIO_${datos_solicitud.folio || ''}_${fechaActual.getDate()}-${(fechaActual.getMonth() + 1).toString().padStart(2, '0')}-${fechaActual.getFullYear()}.pdf`;
            pdfMake.createPdf(docDefinition).download(nombreArchivo);
        },
        cambiar_estado_completado: async function() 
        {
            const estado_solicitud  = "COMPLETADO"
            
            const data_finalizacion = {
                ESTATUS: estado_solicitud,
                ACUSE: this.acuse_info.FILENAME,
                NOMBRE_ACUSE: this.acuse_info.NAME, 
                ID: parseInt(this.id_solicitud_seleccionada)
            }

            if (!data_finalizacion.ACUSE || !data_finalizacion.NOMBRE_ACUSE) {
                toastr.error('Debes subir un acuse antes de cambiar el estado a Completado', '¡Error!');
                return;
            }

            let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/solicitudes/completadas/`, data_finalizacion);
            if(response.data.response === "success")
            {
                //reseteamos los datos
                this.acuse_info = {
                    FILENAME: "",
                    NAME: ""
                };
                this.id_solicitud_seleccionada = "";
                this.folio_solicitud = "";

                Swal.fire(
                {
                    title: 'El estado de la solicitud ha cambiado a "Completados"',
                    icon: 'success',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: response.data.response,
                    text: response.data.message,
                    icon: 'error',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.reload();
                    }
                });
            }
        },
        descargar_comprobante: function(comprobante, folio){
            axios({
                  url: this.bucket+"/"+comprobante,
                  method: 'GET',
                  responseType: 'blob'
            }).then((response) => {
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', `Comprobante_Solicitud_${folio}.${ts}`);
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
        }
    },
});