axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",
        detalle_cargado: 0,
        busqueda: "",
        filtro: "",
        equipoSeleccionado: "",
        listaEquipos: []
    },
    mounted: function () {
        this.cargarEquipos();
    },
    methods: {
        
        cargarEquipos: async function () {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/listar_equipos/');
                if (response.data.response === 'success') {
                    this.listaEquipos = response.data.data.map(e => e.NOMBRE_EQUIPO);
                    console.log("Lista de equipos (off-boarding) cargada.");
                } else {
                    console.error("Error al cargar equipos:", response.data.message);
                }
            } catch (error) {
                console.error("Error de red al cargar equipos:", error);
            }
        },

        buscar: function () {
            console.log("Buscando:", this.busqueda);
            app.ir_inicio();
            app.llamar_api_filtrada();
        },

        filtrarPorEquipo: function (equipo) {
            console.log("Filtrando por equipo:", equipo);
            app.ir_inicio();
            app.llamar_api_filtrada();
        }
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        detalles: [],
        filtros: [4, 14],
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        filtro_actual: null,
        selectedId: null,
        nombre_candidato: null,
        estatus_candidato: null,
        restringido: []
    },
    mounted() {
        this.llamar_api_filtrada();
    },
    methods: {
        abrir_modalRestringidos: async function (id, nombre, estatus) {
            this.selectedId = id;
            modalRestringido.selectedId = id;
            this.nombre_candidato = nombre;
            modalRestringido.nombre_candidato = nombre;
            this.estatus_candidato = estatus;
            modalRestringido.estatus_candidato = estatus;

            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/offProceso_by_id/?id=${this.selectedId}`);
            this.restringido = response.data.data;
            console.log("restringidos por ID:", this.restringido);

            modalRestringido.evaluaEstatus();

            if (!this.restringido || this.restringido.length === 0 || !this.restringido[0].RESTRINGIDO) {
                modalRestringido.PROCESO_R = [];
                console.log("No hay procesos asignados, checklist vacío.");
            } else {
                let restringido = null;
                if (typeof this.restringido[0].RESTRINGIDO === 'string') {
                    try {
                        restringido = JSON.parse(this.restringido[0].RESTRINGIDO);
                        console.log("restringidos SLICE:", restringido);
                    } catch (error) {
                        console.error('Error al parsear el proceso:', error);
                        return;
                    }
                }

                if (Array.isArray(restringido)) {
                    modalRestringido.PROCESO_R = restringido.slice();
                    restringido.forEach(proc => {
                        modalRestringido.restringir_proceso(proc, true);
                    });
                } else {
                    console.error('El valor de proceso no es un arreglo:', restringido);
                }
            }

            $("#vue-modal-restringidos").modal('show');
        },

        llamar_api_filtrada: async function () {
            try {
                const params = {
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                    buscarPos: appSearch.busqueda,
                    equipo: appSearch.equipoSeleccionado
                };

                const response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/busqueda_bajas/`, { params });

                if (response.data.response === 'success') {
                    this.detalles = Array.isArray(response.data.data) ? response.data.data : [];
                    this.total_de_registros = response.data.total; 
                    appSearch.total_de_resultados = this.total_de_registros;
                    this.total_de_paginas = Math.ceil(this.total_de_registros / this.cantidad_registros_elegida);
                } else {
                    console.error("Error en la búsqueda:", response.data.message);
                    this.detalles = [];
                }
            } catch (error) {
                console.error("Error al hacer la solicitud de búsqueda:", error);
                this.detalles = [];
            }
        },

        mover_pagina: async function (pagina) {
            this.pagina_actual = pagina;
            await this.llamar_api_filtrada();
        },

        ir_inicio: function () {
            this.pagina_actual = 1;
        },

        cambiar_cantidad_registros: async function () {
            this.ir_inicio();
            await this.llamar_api_filtrada();
        },

        revisar_detalles: function (_id_candidato) {
            window.location.href = "./?view=nubira_talento-vista-individual-candidato&id=" + _id_candidato;
        },

        restaurar_candidato: async function(candidato) {
            const { value: nuevoStatus } = await Swal.fire({
                title: 'Restaurar Colaborador',
                text: `¿A qué estado deseas restaurar a ${candidato.NOMBRE}?`,
                icon: 'question',
                input: 'select',
                inputOptions: {
                    '1': 'Activo (Colaborador)',
                    '9': 'On-Boarding'
                },
                inputValue: '1',
                inputValidator: (value) => {
                    if (!value) {
                        return '¡Necesitas seleccionar una opción!'
                    }
                },
                showCancelButton: true,
                confirmButtonText: 'Restaurar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });

            if (nuevoStatus) {
                try {
                    const payload = {
                        ID_CANDIDATO: candidato.ID,
                        ID_STATUS_NUEVO: nuevoStatus 
                    };
                    
                    const response = await axios.put(
                        GLOBAL_APISERVER + '/private/nubira/talento/restaurar_candidato/',
                        payload
                    );

                    if (response.data.response === 'success') {
                        Swal.fire(
                            '¡Restaurado!',
                            `${candidato.NOMBRE} ha sido restaurado exitosamente.`,
                            'success'
                        );
                        this.llamar_api_filtrada(); 
                    } else {
                        Swal.fire('Error', response.data.message || 'No se pudo restaurar.', 'error');
                    }
                } catch (error) {
                    console.error("Error al restaurar candidato:", error);
                    Swal.fire('Error', 'Ocurrió un error de red.', 'error');
                }
            }
        },

        contarRestringidos(restringidoStr, estatus) {
            try {
                if (!restringidoStr) return false;
                const restrict = JSON.parse(restringidoStr);
                const total = Array.isArray(restrict) ? restrict.length : 0;
                const resultado = estatus === "OFF-BOARDING" ? 5 : 3;
                return total === resultado;
            } catch (e) {
                return false;
            }
        }
    }
});

const modalRestringido = new Vue({
    el: '#vue-modal-restringidos',
    data: {
        selectedId: null,
        nombre_candidato: null,
        estatus_candidato: null,
        restringidos: [
            "Bitbucket",
            "Ambiente",
            "Slack"
        ],
        PROCESO_R: []
    },
    methods: {
        evaluaEstatus() {
            console.log("probando evaluaEstatus:", this.estatus_candidato);
            const adicionales = ['Carta de recomendación', 'Certificado'];
            this.restringidos = this.restringidos.filter(item => !adicionales.includes(item));

            if (this.estatus_candidato === "OFF-BOARDING") {
                adicionales.forEach(item => {
                    if (!this.restringidos.includes(item)) {
                        this.restringidos.push(item);
                    }
                });
            }
        },

        restringir_proceso(_restringido, checked) {
            if (_restringido && _restringido !== "") {
                if (checked) {
                    if (!this.PROCESO_R.includes(_restringido) && _restringido === "Ambiente") {
                        this.eliminar_ambiente();
                        this.PROCESO_R.push(_restringido);
                        console.log("Se agrega:", this.PROCESO_R);
                    } else {
                        if (!this.PROCESO_R.includes(_restringido)) {
                            this.PROCESO_R.push(_restringido);
                            console.log("Se agrega:", this.PROCESO_R);
                        }
                    }
                } else {
                    const index = this.PROCESO_R.indexOf(_restringido);
                    if (index !== -1) {
                        this.PROCESO_R.splice(index, 1);
                        console.log("Se elimina:", this.PROCESO_R);
                    }
                }
            } else {
                console.log("No se agrega o elimina un valor vacío o indefinido.");
            }
        },

        async eliminar_ambiente() {
            if (this.selectedId) {
                try {
                    const response = await axios.put(GLOBAL_APISERVER + `/private/nubira/talento/eliminar_ambiente/?ID=${this.selectedId}`, {});
                    if (response.status === 200) {
                        console.log('Dato actualizado', response);
                    } else {
                        console.error('Error al eliminar el ambiente');
                    }
                } catch (error) {
                    console.error('Hubo un error al conectar con el endpoint:', error);
                }
            }
        },

        async guardar_restringidos() {
            if (!Array.isArray(this.PROCESO_R)) {
                console.error("PROCESO_R no es un arreglo.");
                return;
            }

            const restringidoJson = JSON.stringify(this.PROCESO_R);

            try {
                const response = await axios.put(`${GLOBAL_APISERVER}/private/nubira/talento/procesos_restringidos/?ID=${this.selectedId}`, {
                    ID_CANDIDATO: this.selectedId,
                    RESTRINGIDO: restringidoJson
                }, {
                    headers: { 'Content-Type': 'application/json' }
                });

                if (response.status === 200) {
                    console.log("Restringidos guardados correctamente");
                    app.llamar_api_filtrada();
                    this.cerrarModalRestringido();
                } else {
                    console.error("Error al guardar el proceso restringido");
                }
            } catch (error) {
                console.error("Hubo un error al conectar con el endpoint:", error);
            }
        },

        cerrarModalRestringido: function () {
            $("#vue-modal-restringidos").modal('hide');
        }
    }
});