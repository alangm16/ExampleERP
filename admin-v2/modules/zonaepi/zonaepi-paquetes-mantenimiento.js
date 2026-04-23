axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.component('v-select', VueSelect.VueSelect)

const eventBus = new Vue();

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        fecha_busqueda:  "",
        total_de_resultados:""        
    },
    mounted: function() {
        $('#datepicker-busqueda').datepicker({
            todayHighlight: true,
            format: 'dd/mm/yyyy',
            autoclose: true,
        });
    
        this.inicializarValores();
    },
    methods: {
        ejecutar_busqueda: function() {
            this.fecha_busqueda = $("input[name='fecha_busqueda']").val();
        
            eventBus.$emit('realizar-busqueda', {
                busqueda: this.busqueda,
                fecha: this.fecha_busqueda
            });

            this.busqueda = "";
            this.fecha_busqueda = "";
            $("input[name='fecha_busqueda']").val("");
        },

        limpiar_date: function(){
            $("input[name='fecha_busqueda']").val("");
        },
        inicializarValores: function() {
            if (global_busqueda !== null) {
                this.busqueda = global_busqueda;
            }
            if (global_fecha !== null) {
                this.fecha_busqueda = global_fecha;
            }
            $("input[name='fecha_busqueda']").val(this.fecha);
        },
        filtrarNumeros: function(event) {
            this.busqueda = event.target.value.replace(/[^0-9]/g, '');
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: 
    {
        dropzones:{//según el dropzone que vaya a usar en la op
            certificado: null,
            checklist: null,
            informe: null
        },
        currentArticuloIndex: 0,//para traer la posicion del registro y enlazarlo
        recibe_paq: "",
        estado_equipo: "", //aqui vamos a guardar el estado del producto (segun 'options')
        options: [//para estado_equipo
            { label: "Utilizable", value: "retorno de mantenimiento"},
            { label: "No Utilizable", value: "no utilizable"},
        ],
        optionsFaltantes: [
            { label: "Extraviado", value: "Extraviado"},
            { label: "Localizado", value: "Localizado"},
        ],
        folio_paq: "", //folio del paquete para cambiar su estado y mostrarlo en los modal
        fecha_estimada_paq: "", //para pasar a "trabajando"
        estado_paquete: "", //para cambiar de estados
        lista_paquetes: {//para guardar mi response según la opcion
            recibido: [],
            pendiente: [],
            trabajando: [],
            finalizado: []
        },
        lista_equipos_paq: [], //aqui se guardan los equipos por paquete (esta se usa en todos los estados, solo se debe reinciar)
        equipos_seleccionados: [], //Lista de equipos validados (recibidos)
        nombre_receptor: '', // nombre de la persona que recibe los equipos 
        busqueda_equipo: '',
        estatus_filtro: 'recibido', //lo inicializo en pendiente para el primer tab
        equipo_datos: [], //aqui se guardan los datos a enviar cuando se finaliza
        usuario_creacion: "",//para enviar el correo a quien mando el paquete
    },
    mounted: function()
    {
        this.obtener_paquetes(this.estatus_filtro, 0);
        this.tab_seleccionado();
        this.iniciar_dropzones();
        eventBus.$on('realizar-busqueda', (data) => {
            // Verificar si hay algún criterio de búsqueda
            if (data.busqueda || data.fecha) {
                this.obtener_paquetes(this.estatus_filtro, this.estatus_filtro === "recibido" ? 0 : 1, data.busqueda, data.fecha);
            } else {

                this.obtener_paquetes(this.estatus_filtro, this.estatus_filtro === "recibido" ? 0 : 1);
            }
        });
    },
    methods: 
    {
        tab_seleccionado: function() //según el tab que se seleccione (pendientes, trabajando, finalizado)
        {
            $('button[data-toggle="tab"]').on('shown.bs.tab', (e) => {
                const targetTab = $(e.target).attr('href');
                let nuevo_estatus = '';
        
                if (targetTab === '#Cont-Recibidos') 
                {
                    nuevo_estatus = 'recibido';
                }
                else if (targetTab === '#Cont-Pendientes') //los identifico por el id
                {
                    nuevo_estatus = 'pendiente'; //asigno estado
                } 
                else if (targetTab === '#Cont-Trabajando') 
                {
                    nuevo_estatus = 'trabajando';
                } 
                else if (targetTab === '#Cont-Finalizado') 
                {
                    nuevo_estatus = 'finalizado';
                }

                this.estatus_filtro = nuevo_estatus;
                let verificado = nuevo_estatus === "recibido" ? 0 : 1;
                this.obtener_paquetes(nuevo_estatus, verificado);
            });
        },
        obtener_paquetes: async function(estatus, verificado, folio = '', fecha = '')
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Obteniendo paquetes...'
            });

            let url = `${GLOBAL_APISERVER}/private/zonaepi/paquetes_mantenimiento/?ESTATUS=${estatus}&VERIFICADO=${verificado}`;
            if (folio) {
                url += `&FOLIO=${folio}`;
            }
            if (fecha) {
                url += `&FECHA=${fecha}`;
            }

            try {
                let response = await axios.get(url);
                this.lista_paquetes[estatus] = response.data.data;
                appSearch.total_de_resultados = response.data.data.length;
            } catch (error) {
                console.error("Error al obtener los paquetes:", error);
            } finally {
                KTApp.unblockPage();
            }
        },
        obtener_equipos: async function(folio, verificado) 
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando equipos...'
            });

            this.lista_equipos_paq = ''; //limpio la variable

            let response = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/equipos_folio/?FOLIO=${folio}&VERIFICADO=${verificado}`);
            this.lista_equipos_paq = response.data.data;

            this.recibe_paq = response.data.data[0].RECEPTOR

            KTApp.unblockPage();

            this.inicializar_datos_a_enviar();
        },
        inicializar_datos_a_enviar: function() //aqui le agrego los datos de equipos al array "equipo_datos" para enviarlos
        { 
            this.equipo_datos = this.lista_equipos_paq.map(equipo => ({
                id_equipo_mant: equipo.ID_EQUIPO_MANTENIMIENTO,
                id_equipo_prot: equipo.ID_EQUIPO_PROTECCION,
                id_bitacora: equipo.ID_BITACORA_MANTENIMIENTO,
                id_proveedor: equipo.ID_PROVEEDOR,
                periocidad: equipo.PERIOCIDAD,
                estado_equipo: "", //los defino en blanco para usarlos luego
                observacion: null,
                certificado: [],
                informe: [],
                checklist: []
            }));
        },
        iniciar_dropzones: function() //inicio los dropzones que voy a usar para los 3 archivos
        { 
            this.inicializa_dropzone('certificado');
            this.inicializa_dropzone('checklist');
            this.inicializa_dropzone('informe');
        },
        inicializa_dropzone: function(tipo) //recibo de que tipo es
        { 
            const opcion = { //guardo los id de sus elementos segun la op
                certificado: { //me falta enviar el tipo de archivo porque igual cambia en uno
                    id_dropzone: "#dz-certificado-producto",
                    id_modal: '#modal-certificado-dz',
                },
                checklist: {
                    id_dropzone: "#dz-checklist-producto",
                    id_modal: '#modal-checklist-dz',
                },
                informe: {
                    id_dropzone: "#dz-informe-producto",
                    id_modal: '#modal-informe-dz',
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
                        file.index = thiss.currentArticuloIndex;
                    });
                    
                    this.on("sending", function(file, xhr, formData) 
                    {
                        formData.append("articulo_index", thiss.currentArticuloIndex);
                    });
                    
                    this.on("success", function(file, response) 
                    {
                        const fileIndex = thiss.currentArticuloIndex;
                        
                        if (response.response === "success") 
                        {
                            thiss.equipo_datos[fileIndex][tipo].push({
                                FILENAME: response.filename, 
                                NAME: response.name,
                                articulo_index: fileIndex
                            });
                            
                            toastr.success('Archivo agregado correctamente', '¡Éxito!');
                            
                            setTimeout(() => {
                                $(opcion[tipo].id_modal).modal('hide');
                            }, 1000);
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
                            const fileIndex = thiss.currentArticuloIndex;
                            thiss.equipo_datos[fileIndex][tipo] = []; //según el tipo se limpia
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
        abrir_modal_para_archivo: function(tipo, index)
        {
            this.currentArticuloIndex = index; 
            
            if (this.dropzones[tipo]) 
            {
                this.dropzones[tipo].removeAllFiles(false);
            }

            $(`#modal-${tipo}-dz`).modal('show'); //según el tipo es el que muestro
        },
        eliminar_archivo_cargado: function(tipo, index)
        {
            this.equipo_datos[index][tipo] = []; //solo limpio el array
            toastr.success('Archivo eliminado', '¡Éxito!');
        },
        abrir_modal_equipos_pendiente: async function(folio) 
        {
            this.folio_paq = folio; //guardo el folio para enviarlo 
            await this.obtener_equipos(folio,1);

            $('#datepicker-estimada').datepicker('destroy');
            $('#datepicker-estimada').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                startDate: new Date(),
            });

            $("#modal-productos-estatus").modal("show");

            $("#modal-productos-estatus").on('hidden.bs.modal', () => {
                $('#datepicker-estimada').datepicker('clearDates');//limpio el datepicker al cerrar el modal
            });
        },
        abrir_modal_equipos_faltantes : async function(folio){
            this.folio_paq = folio;
            await this.obtener_equipos(folio,0);
            $("#modal-equipos-faltantes").modal("show");
        },
        abrir_modal_equipos_recibidos: async function(folio) 
        {
            this.folio_paq = folio; //guardo el folio para enviarlo 
            await this.obtener_equipos(folio,0);

            $("#modal-equipos-recibidos").modal("show");

        },
        cambiar_estado_equipos_faltantes: async function(){
            if (this.equipos_filtrados.some(equipo => !equipo.estado_seleccionado)){
                toastr.warning("Debe seleccionar un estado para los equipos", '¡Advertencia!');
                return
            }

            const payload = {
                EQUIPOS: this.equipos_filtrados
                    .filter(e => e.estado_seleccionado) // solo equipos con estado
                    .map(e => ({
                        ID_EQUIPO_MANTENIMIENTO: e.ID_EQUIPO_MANTENIMIENTO,
                        ID_BITACORA_MANTENIMIENTO: e.ID_BITACORA_MANTENIMIENTO,
                        ID_EQUIPO_PROTECCION: e.ID_EQUIPO_PROTECCION,
                        ID_PROVEEDOR: e.ID_PROVEEDOR,
                        ESTADO: e.estado_seleccionado
                    }))
            };

            let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/equipos_faltantes/`, payload);
            if(response.data.response === "success")
            {
                Swal.fire(
                {
                    title: 'Se ha registrado el estado para cada equipo. En el siguiente modal podra continuar con el proceso',
                    icon: 'success',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        $("#modal-equipos-faltantes").modal("hide");
                        this.abrir_modal_equipos_pendiente(this.folio_paq);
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
        cambiar_estado_pendiente: async function() 
        {
            this.estado_paquete = 'pendiente';

            if (this.equipos_seleccionados.length === 0) {
                toastr.warning("Selecciona al menos un equipo para continuar.", '¡Advertencia!');
                return;
            }

            if (!this.nombre_receptor.trim()) {
                toastr.warning("Por favor, escribe el nombre del receptor.", '¡Advertencia!');
                return;
            }

            // Primero creamos un mapeo entre ID_EQUIPO_MANTENIMIENTO y ID_EQUIPO_PROTECCION
            const mapeoEquipos = {};
            this.lista_equipos_paq.forEach(equipo => {
            mapeoEquipos[equipo.ID_EQUIPO_MANTENIMIENTO] = equipo.ID_EQUIPO_PROTECCION;
            });

            // Obtenemos los IDs de equipos de mantenimiento NO seleccionados
            const ids_mantenimiento_no_seleccionados = this.lista_equipos_paq
            .map(equipo => equipo.ID_EQUIPO_MANTENIMIENTO)
            .filter(id => !this.equipos_seleccionados.includes(id));

            // Convertimos esos IDs a IDs de equipos de protección
            const equipos_no_seleccionados = ids_mantenimiento_no_seleccionados
            .map(id_mantenimiento => mapeoEquipos[id_mantenimiento])
            .filter(id => id !== undefined); 
        
            const payload = {
                FOLIO: this.folio_paq,
                EQUIPOS_SELECCIONADOS: this.equipos_seleccionados, // Equipos seleccionados con ID de ZONAEPI_EQUIPOS_MANTENIMIENTO
                EQUIPOS_NO_SELECCIONADOS: equipos_no_seleccionados, //Equipos no Seleccionados con ID de EQUIPO_PROTECCION
                RECEPTOR: this.nombre_receptor,
                ESTATUS: this.estado_paquete
            };  
        
            let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/equipos_mantenimiento/`, payload);
            if(response.data.response === "success")
            {
                Swal.fire(
                {
                    title: 'El estado del paquete ha cambiado a "Pendientes"',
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
        abrir_modal_equipos_trabajando: async function(folio, usuario) 
        {
            this.folio_paq = folio; //guardo el folio para enviarlo 
            this.usuario_creacion = usuario;
            await this.obtener_equipos(folio,1);

            $("#modal-productos-retorno").modal("show");
        },
        cambiar_estado_trabajando: async function() 
        {
            this.estado_paquete = 'trabajando'; //asigno estado a trabajando
            this.fecha_estimada_paq = $("input[name='fecha-estimada']").val(); //obtengo fecha

            if (!this.fecha_estimada_paq) 
            {
                toastr.error('Debe seleccionar una fecha estimada', '¡Error!');
                return;
            }

            const data_trabajando = {
                FECHA_ESTIMADA: this.fecha_estimada_paq,
                FOLIO: this.folio_paq,
                ESTATUS: this.estado_paquete
            }

            let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/equipos_mantenimiento/`, data_trabajando);
            if(response.data.response === "success")
            {
                Swal.fire(
                {
                    title: 'El estado del paquete ha cambiado a "trabajando"',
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
        cambiar_estado_finalizado: async function()
        {
            this.estado_paquete = 'finalizado'

            //verifico que se hayan agregado certificado, chercklist y estado para cada registro
            const validaciones = [
                { condicion: this.equipo_datos.some(equipo => equipo.checklist.length === 0), 
                  mensaje: 'Debe agregar un checklist para cada equipo' },
                { condicion: this.equipo_datos.some(equipo => equipo.certificado.length === 0), 
                  mensaje: 'Debe agregar un certificado para cada equipo' },
                { condicion: this.equipo_datos.some(equipo => !equipo.estado_equipo), 
                  mensaje: 'Debe seleccionar un estado para cada equipo' }
            ];

            for (const validacion of validaciones) 
            {
                if (validacion.condicion) 
                {
                    toastr.warning(validacion.mensaje, '¡Advertencia!');//muestro el mensaje según lo que defini arriba
                    return;
                }
            }

            const data_finalizado = { //preparo los datos
                FOLIO: this.folio_paq,
                USUARIO_CREACION: this.usuario_creacion,
                ESTATUS: this.estado_paquete, 
                EQUIPOS: this.equipo_datos.map(equipo => ({
                    ID_EQUIPO_MANTENIMIENTO: equipo.id_equipo_mant,
                    ID_EQUIPO_PROTECCION: equipo.id_equipo_prot,
                    ID_BITACORA_MANTENIMIENTO: equipo.id_bitacora,
                    ID_PROVEEDOR: equipo.id_proveedor,
                    ESTADO_EQUIPO: equipo.estado_equipo,
                    CERTIFICADO: equipo.certificado.length > 0 ? equipo.certificado[0].FILENAME : null,
                    NOMBRE_CERTIFICADO: equipo.certificado.length > 0 ? equipo.certificado[0].NAME : null,
                    CHECKLIST: equipo.checklist.length > 0 ? equipo.checklist[0].FILENAME : null,
                    NOMBRE_CHECKLIST: equipo.checklist.length > 0 ? equipo.checklist[0].NAME : null,
                    INFORME: equipo.informe.length > 0 ? equipo.informe[0].FILENAME : null,
                    NOMBRE_INFORME: equipo.informe.length > 0 ? equipo.informe[0].NAME : null,
                    COMENTARIOS: equipo.observacion,
                    PERIOCIDAD: equipo.periocidad
                }))
            }

            let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/paquetes_mantenimiento/`, data_finalizado);
            if(response.data.response === "success")
            {
                Swal.fire(
                {
                    title: 'El estado del paquete ha cambiado a "Finalizado"',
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
        download: function(folio, NOMBRE_ARCHIVO) {
            this.repo = GLOBAL_PUBLIC_REPO;
            axios({
                url: this.repo +"/"+ folio,
                method: 'GET',
                responseType: 'blob'
            })
            .then((response) => {
                    const url = window.URL
                          .createObjectURL(new Blob([response.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', NOMBRE_ARCHIVO);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
            })
        },
        abrir_modal_finalizado: async function(folio) 
        {
            this.folio_paq = folio; //guardo el folio para enviarlo 
            await this.obtener_equipos(folio,1);

            $("#modal-productos-finalizado").modal("show");
        },
        limpiarBusqueda() {
            this.busqueda_equipo = '';
        }
    },
    computed: {
        equipos_filtrados() {
            if (!this.busqueda_equipo) return this.lista_equipos_paq;
    
            const termino = this.busqueda_equipo.toLowerCase();
    
            return this.lista_equipos_paq.filter(equipo =>
                equipo.NUMERO_SERIE.toLowerCase().includes(termino) ||
                equipo.NOMBRE.toLowerCase().includes(termino)
            );
        }
    }
});