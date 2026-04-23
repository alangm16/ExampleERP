axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        configuraciones: [],
        configuraciones_eliminadas: [],
        pisos: [],
        activeTab: 'servicios-adicionales',
        serviciosAdicionales: [],
        bahiasFiltradas: [],
        nuevoServicio: {
            ID:'',
            NOMBRE: '',
            DESCRIPCION: '',
            PRECIO_ADICIONAL: 0,
            zona: '',
            subzona: []
        }
    },
    watch:{
        configuraciones: {
            handler(){
                const keys = [];
                for(config of this.configuraciones) {
                    const key = this.asignarKey(config);
                    if(keys.includes(key)) {
                        config.REPEAT = true;
                    } else {
                        config.REPEAT = false;
                        keys.push(key);
                    }
                }
            },
            deep: true,
        },
    },
    async mounted() {
        await this.getPisos();
        await this.getConfiguracionesDB();
        this.obtener_servicios();
    },
    methods: {
        async getConfiguracionesDB() {
            const respConfig = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/`);
            if(respConfig.data.response !== 'success') return;
            
            const data = respConfig.data.data;
            this.configuraciones = data.map(config => {
                return {...config, STATUS: 'db'};
            });
        },
        agregarConfiguracion() {
            const nuevaConfiguracion = {
                ID: '',
                KEY: '',
                REPEAT: false,
                ZONA: 'driving zone',
                TIEMPO: 1,
                JUGADORES: 1,
                CATEGORIA: '',
                PRECIO: 0,
                STATUS: 'no-db',
            };
            this.configuraciones.push(nuevaConfiguracion);
        },
        eliminarConfiguracion(idx) {
            if(this.configuraciones[idx].STATUS === 'db') {
                this.configuraciones_eliminadas.push(this.configuraciones[idx]);
            }
            this.configuraciones.splice(idx,1);
        },
        async guardarConfiguraciones() {
            const lengthConfig = this.configuraciones.length;
            this.configuraciones.forEach(config => {
                if(config.STATUS === 'db' && config.REPEAT) {
                    this.configuraciones_eliminadas.push(config);
                }
            });
            this.configuraciones = this.configuraciones.filter(config => !config.REPEAT);
            if(this.configuraciones.length !== lengthConfig) {
                await this.showAlert({icon: 'info', title: 'Configuraciones duplicadas', text: 'Se detectaron configuraciones repetidas y han sido eliminadas'});
            }
            let iteracionesTotales = this.configuraciones.length + 
                this.configuraciones_eliminadas.length;
            for(let config of this.configuraciones) {
                const peticion = await this.insertUpdateConfigDB(config);
                iteracionesTotales -= peticion;
            }
            for(let config of this.configuraciones_eliminadas) {
                const peticion = await this.deleteConfigDB(config);
                iteracionesTotales -= peticion
            }
            if(iteracionesTotales === 0) {
                await this.showAlert({icon: 'success', title: 'Configuraciones guardadas', text: 'Se han guardado tus configuraciones'});
            } else {
                await this.showAlert({icon: 'warning', title: 'Algo salió mal', text: 'Algunas configuraciones no fueron guardadas correctamente, intente nuevamente'});
            }
            window.location = '';
        },
        async deleteConfigDB(config) {
            await axios.delete(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/?id=${config.ID}`);
        },
        async insertUpdateConfigDB(config) {
            const post_data = {
                KEY: this.asignarKey(config),
                ZONA: config.ZONA,
                TIEMPO: config.TIEMPO,
                JUGADORES: config.JUGADORES,
                CATEGORIA: config.CATEGORIA,
                PRECIO: config.PRECIO,
            };
            if(config.STATUS === 'db') {
                const respConf = await axios.put(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/?id=${config.ID}`,
                    post_data);
                if(respConf.data.response === 'success') return 1;
                return 0;
            } else {
                const respConf = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/`,
                    post_data);
                if(respConf.data.response === 'success') return 1;
                return 0;
            }
        },
        async getPisos() {
            const respPisos = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/pisos/`);
            if(respPisos.data.response !== 'success') return;
            
            const data = respPisos.data.data;
            this.pisos = data;
            console.log(this.pisos);
        },
        asignarKey(config) {
            console.log(`Z${config.ZONA[0] || ''}-T${config.TIEMPO}-J${config.JUGADORES}-C${config.CATEGORIA[0] || ''}`);
            return `Z${config.ZONA[0] || ''}-T${config.TIEMPO}-J${config.JUGADORES}-C${config.CATEGORIA[0] || ''}`;
        },
        async showAlert(opts) {
            await Swal.fire({
                ...opts,
                showConfirmButton: false,
                timer: 1500
            });
        },
        obtener_servicios: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get( GLOBAL_APISERVER + "/private/golfhub/serviciosAdicionales/" )
                .then(response => {
                   // console.log(response);
                    this.crearTabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        crearTabla(serviciosAdicionales) {
            let self = this;
            if ($.fn.dataTable.isDataTable('#datatable-servicios')) {
                $('#datatable-servicios').DataTable().destroy();
            }
            this.table = $('#datatable-servicios').DataTable({
                pageLength: 100,
                dom: 'lrtip',
                lengthChange: false, 
                responsive: true,
                data: serviciosAdicionales,
                columns: [
                    { data: 'ID' },
                    { data: 'NOMBRE' },
                    { data: 'DESCRIPCION' },
                    { data: 'PRECIO_ADICIONAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { 
                        data: 'BAHIAS',
                        render: function (data) {
                            if (!Array.isArray(data) || data.length === 0) {
                                return "Sin bahías";
                            }
                            let nombresBahias = data.map(bahia => bahia.NOMBRE_BAHIA).join("<br>");
                            if (data.length > 1) {
                                return `
                                    <button type="button" class="btn btn-sm btn-light-primary mr-2" data-container="body" data-toggle="tooltip" data-placement="bottom" data-html="true" title="${nombresBahias}">
                                            ${data.length}
                                    </button>
                                `;
                            }
                            return data[0].NOMBRE_BAHIA;
                        }
                    },
                    {
                        data: 'ID', 
                    }
                ],
                columnDefs: [
                    {
                        targets: 5,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return `
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item editar-servicio" data-id="${row.ID}">Editar</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item eliminar-servicio" data-id="${row.ID}">Eliminar</a>
                                </div>
                            </div>
                            `;
                        },
                    },
                ],
                order: [[0, "asc"]],
                drawCallback: function () {
                    $('[data-toggle="tooltip"]').tooltip(); // Reinicializa tooltips cada vez que se redibuje la tabla
                }
            });
        
            $(document).on('click', '.editar-servicio', function() {
                let id = $(this).data('id');
                console.log('Editar servicio:', id);
                self.show_modal_editar(id); 
            });
        
            $(document).on('click', '.eliminar-servicio', (event) => {
                let id = $(event.currentTarget).data('id');
                self.eliminarServicio(id);
            });
        }, 
        agregarServicioAdicional: function() {
            this.limpiar_campos();
            this.opcion = "insertar";
            $("#modal-servicio-label").html('Agregar servicio adicional');
            $("#modal-servicio-adicional").modal("show");
        }, 
        onZonaChange() {
            if (this.nuevoServicio.zona === "Driving zone") {
                this.obtener_bahias("driving");
            } else if (this.nuevoServicio.zona === "Simulador") {
                this.obtener_bahias("simulador");
            } else if (this.nuevoServicio.zona === "Mini golf") {
                this.obtener_bahias("mini golf");
            } else {
                this.bahiasFiltradas = [];
                this.nuevoServicio.subzona = [];
            }
        },
        async obtener_bahias(zona){
            axios
                .get( GLOBAL_APISERVER + "/private/golfhub/bahias/all/?zona=" + zona)
                .then(response => {
                    const data = response.data.data.map(({ ID, NOMBRE }) => ({ ID, NOMBRE }));
                    this.bahiasFiltradas = data; 
                    //console.log("Bahías cargadas en Vue:", this.bahiasFiltradas);
                    this.nuevoServicio.subzona = [];
                    if (zona === "Simulador" || zona === "Mini golf") {
                        this.nuevoServicio.subzona = this.bahiasFiltradas.length > 0 ? this.bahiasFiltradas[0].ID : [];
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardarServicioAdicional: function(){
            if ((this.nuevoServicio.zona === "Simulador" || this.nuevoServicio.zona === "Mini golf") && this.bahiasFiltradas.length > 0) {
                this.nuevoServicio.subzona = [this.bahiasFiltradas[0].ID];
            }
            let send_data = this.nuevoServicio;
            let self = this;
            if (this.opcion == "insertar"){
                console.log("insertar");
                delete send_data.ID;
                console.log(send_data);
                axios.post(GLOBAL_APISERVER + '/private/golfhub/servicioAdicional/', send_data
                    ).then(function(response) {
                        // console.log(response)
                        if(response.data.response === "success"){ 
                            let servicioID = response.data.ID;
                            self.guardarBahias(servicioID, self.nuevoServicio.subzona);
                            self.obtener_servicios();          
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro insertado",
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    $("#modal-servicio-adicional").modal('hide');
                                }
                            })
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            else if (this.opcion == "editar"){
                console.log(send_data);
                axios.put(GLOBAL_APISERVER + '/private/golfhub/update_servicio/', send_data
                ).then(function(response) {
                    console.log("editar");
                    console.log(response)
                    if(response.data.response === "success"){                       
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Registro actualizado",
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#modal-servicio-adicional").modal('hide');
                                console.log("Actualizar");
                                self.obtener_servicios();
                            }
                        })
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
            }
        },
        guardarBahias: function(servicioID, bahias) {
            let bahiasArray = bahias.filter(item => typeof item === 'string' || typeof item === 'number');
            console.log(servicioID, bahias);
            if (bahiasArray.length > 0) {
                axios.post(GLOBAL_APISERVER + '/private/golfhub/guardarServicioBahias/', { servicioID, bahiasArray })
                    .then(function(response) {
                        if (response.data.response === "success") {
                            console.log("Bahías guardadas correctamente");
                        }
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
            }
        },
        limpiar_campos: function (){
            this.nuevoServicio.ID = "";
            this.nuevoServicio.NOMBRE = "";
            this.nuevoServicio.DESCRIPCION = "";
            this.nuevoServicio.PRECIO_ADICIONAL = "";
            this.nuevoServicio.zona = "";
            this.nuevoServicio.subzona = "";
        },
        show_modal_editar: async function (id) {
            this.limpiar_campos();
            console.log(id);
            let response = await axios.get(GLOBAL_APISERVER + '/private/golfhub/obtener_servicioAdicional/?id='+id);
            console.log(response);
            let servicio = response.data.data; // Accede al primer objeto del array
            console.log(servicio);

            this.nuevoServicio.ID = servicio.ID;
            this.nuevoServicio.NOMBRE = servicio.NOMBRE;
            this.nuevoServicio.DESCRIPCION = servicio.DESCRIPCION;
            this.nuevoServicio.PRECIO_ADICIONAL = servicio.PRECIO_ADICIONAL; 
            this.nuevoServicio.subzona = servicio.BAHIAS ? servicio.BAHIAS.map(bahia => bahia.ID_BAHIA) : []; // Extrae IDs de bahías
            this.nuevoServicio.zona = servicio.TIPO_BAHIA;
            
            // this.onZonaChange();
            
            console.log("Datos asignados:", this.nuevoServicio);
            
            this.opcion = "editar";
            console.log(this.opcion);
            $("#modal-servicio-label").html('Editar servicio adicional');
            $("#modal-servicio-adicional").modal('show');
        },
        eliminarServicio: function(_id){
            let th = this;
            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar este registro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(function(result) {
                if (result.value) {
                    axios.delete(GLOBAL_APISERVER + '/private/golfhub/delete_servicio/?id='+_id
                        ).then(function(response) {   
                            console.log(response);                         
                            Swal.fire(
                                "¡Eliminado!",
                                "El registro se ha eliminado",
                                "success"
                            );
                            th.obtener_servicios();
                        })
                        .catch(function(error){
                            console.log(error);
                        });                    
                }
            });
        },        
    },

});