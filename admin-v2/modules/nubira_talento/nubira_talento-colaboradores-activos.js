axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",
        nombre_equipo: null,
        detalle_cargado: 0,
        busqueda: "",
        filtro: "",
        equipos_disponibles: [] 
    },
    mounted() {
        this.cargar_equipos();
    },
    methods: {
        buscar() {
            app.ir_inicio();
            app.filtrar_detalles();
        },
        filtrar_equipo() {
            app.ir_inicio();
            app.filtrar_detalles();
        },
        modal_gestionar_equipos() {
            app.modal_gestionar_equipos();
        },
        async cargar_equipos() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/listar_equipos/`);
                if (res.data.response === "success") {
                    this.equipos_disponibles = res.data.data;
                } else {
                    console.error("Error al cargar equipos:", res.data.message);
                }
            } catch (err) {
                console.error("Error al cargar equipos:", err);
            }
        }
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        detalles: [],
        filtro: 1,
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        busqueda: "",
        nombre_equipo: null,
        filtro_actual: 1,
        equipos_lista: [],
        nuevo_equipo: "",
        id_colaborador_seleccionado: null,
        nombre_colaborador_seleccionado: "",
        equipo_seleccionado: "",
        equipos_disponibles: [],
    },

    mounted() {
        this.filtrar_detalles(); 

        appSearch.$watch('busqueda', () => { this.ir_inicio(); this.filtrar_detalles(); });
        appSearch.$watch('nombre_equipo', () => { this.ir_inicio(); this.filtrar_detalles(); });

        this.equipos_disponibles = appSearch.equipos_disponibles;
        if (this.equipos_disponibles.length === 0) {
            setTimeout(() => {
                this.equipos_disponibles = appSearch.equipos_disponibles;
            }, 1000);
        }
    },

    watch: {
        filtro_actual(newValue) {
            this.filtro = newValue;
            this.filtrar_detalles();
        }
    },

    methods: {
        
        modal_motivo: async function(_id, _nombre_vacante)
        {  
            Swal.fire({
                title: "¿Estás Seguro?",
                html: `
                    Estas a punto de dar de baja al colaborador: <br>
                    <span style="font-size: 16px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">
                        ${_nombre_vacante}
                    </span><br><br>
                    Proporciona el motivo de este movimiento<br>
                    <div>
                        <input type="text" id="motivo_d" class="swal2-input" 
                        style="font-size: 14px; height: 30px; width: 300px; padding: 20px 20px; background-color: rgb(191, 208, 224);" />
                    </div>
                `,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Guardar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const motivoD = document.getElementById('motivo_d').value;
                    console.log('Motivo agregado:', motivoD);            
                    this.asignar_motivo(_id, _nombre_vacante, motivoD);
                    this.baja_colaborador(_id,_nombre_vacante);
                }
            });
        },
        
        async asignar_motivo(_id, _nombre_vacante, _motivoD) {
            try {
                const response = await axios.put(GLOBAL_APISERVER + `/private/nubira/talento/agregar_motivo/?ID=${_id}`, {
                    ID_CANDIDATO: _id,
                    MOTIVO: _motivoD,
                });
                if (response.status === 200) {
                    console.log('Motivo registrado correctamente:', _motivoD);
                } else {
                    console.error('Error al registrar motivo');
                }
            } catch (error) {
                console.error('Hubo un error al conectar con el endpoint de motivo:', error);
            }
        },

        baja_colaborador: async function(_id, _nombre_vacante) {
            let th = this;
            try {
                let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/dar_baja/?ID='+_id); 
                
                if (response.data.response == "success") {
                    Swal.fire({
                        html: `Colaborador: <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">${_nombre_vacante}</span><br><br>¡Ha sido dado de baja!`,
                        icon: "success",
                        confirmButtonText: "OK", 
                        confirmButtonColor: "#3085d6",
                    });
                    th.filtrar_detalles(); 
                } else {
                    Swal.fire("Error", response.data.message || "No se pudo dar de baja.", "error");
                }
            } catch (error) {
                console.error("Error en baja_colaborador:", error);
                Swal.fire("Error", "Ocurrió un error al procesar la baja.", "error");
            }
        },

        async cargar_equipos_disponibles() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/listar_equipos/`);
                if (res.data.response === "success") {
                    this.equipos_disponibles = res.data.data;
                } else {
                    console.error("Error al cargar equipos:", res.data.message);
                }
            } catch (err) {
                console.error("Error al cargar equipos:", err);
            }
        },
        
        obtenerDiaSemana(fecha) {
            if (!fecha) return "";
            const dias = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
            const [y, m, d] = fecha.split("-").map(Number);
            const date = new Date(y, m - 1, d);
            return dias[date.getDay()];
        },

        async filtrar_detalles() {
            try {
                const params = {
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                    equipo: appSearch.nombre_equipo || '',
                    busqueda: (appSearch.busqueda || '').trim()
                };

                const res = await axios.get(
                    GLOBAL_APISERVER + `/private/nubira/talento/detalles_activos/`, 
                    { params: params }
                );

                if (res.data.response === "success") {
                    this.detalles = res.data.data;
                    this.total_de_registros = res.data.total || this.detalles.length;
                    this.total_de_paginas = Math.ceil(this.total_de_registros / this.cantidad_registros_elegida);
                    appSearch.total_de_resultados = this.total_de_registros;
                    this.generar_lista_equipos();
                } else {
                    console.warn("Error al filtrar detalles:", res.data.message);
                    this.detalles = [];
                    this.total_de_registros = 0;
                    this.total_de_paginas = 1;
                    appSearch.total_de_resultados = 0;
                }
            } catch (err) {
                console.error("Error al filtrar detalles:", err);
                this.detalles = [];
                this.total_de_registros = 0;
                this.total_de_paginas = 1;
                appSearch.total_de_resultados = 0;
            }
        },

        async mover_pagina(pagina) {
            if (pagina < 1 || (pagina > this.total_de_paginas && this.total_de_paginas > 0)) return;
            this.pagina_actual = pagina;
            await this.filtrar_detalles();
        },

        async cambiar_cantidad_registros() {
            this.ir_inicio();
            await this.filtrar_detalles();
        },

        ir_inicio() {
            this.pagina_actual = 1;
        },

        generar_lista_equipos() {
            let equipos = this.detalles
                .map(d => d.EQUIPO)
                .filter(e => e && e.trim() !== "");
            this.equipos_lista = [...new Set(equipos)].sort();
        },

        modal_equipo(id) {
            const colaborador = this.detalles.find(c => c.ID === id);
            if (colaborador) {
                appAsignarEquipo.abrir_modal(colaborador);
            }
        },
        async asignar_equipo() {
            if (!this.id_colaborador_seleccionado || !this.equipo_seleccionado) return;
        },

        modal_gestionar_equipos() {
            const modal = $("#modal_gestionar_equipos");

            modal.off("shown.bs.modal"); 
            modal.on("shown.bs.modal", function () {
                if (appEquipos && typeof appEquipos.cargar_equipos_lista === "function") {
                    appEquipos.cargar_equipos_lista();
                }
            });

            modal.modal("show");
        },

        async cargar_equipos_lista() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/listar_equipos/`);
                if (res.data.response === "success") {
                        this.equipos_lista = res.data.data.map(eq => ({
                        ID: eq.ID,
                        nombre: eq.NOMBRE_EQUIPO,
                        seleccionado: false,
                        color: "#34bfa3",
                    }));
                } else {
                    this.mensaje_error("Error", res.data.message);
                }
            } catch (err) {
                console.error("Error al cargar equipos:", err);
            }
        },

        async crear_equipo() {
            const nombre = this.nuevo_equipo.trim();
            if (!nombre) return;
        },

        editar_equipo(equipo) {
            this.equipo_editar = { ...equipo };
            $("#modal_editar_equipo").modal("show");
        },


        iniciar_offboarding: async function(_id, _nombre) {
            Swal.fire({
                title: '¿Iniciar Off-boarding?',
                html: `Esto marcará que <strong>${_nombre}</strong> ha completado su proceso satisfactoriamente y será transferido a Off-boarding.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, iniciar',
                confirmButtonColor: '#3085d6', 
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(async (result) => {
                if (result.isConfirmed) {
                    this.llamar_api_offboarding(_id, _nombre);
                }
            });
        },

        llamar_api_offboarding: async function(_id, _nombre) {
            let th = this;
            try {
                let response = await axios.put(GLOBAL_APISERVER + '/private/nubira/talento/iniciar_offboarding/?ID='+_id); 

                if (response.data.response == "success") {
                    Swal.fire({
                        title: '¡Proceso Completado!',
                        html: `${_nombre} ha sido movido a Off-boarding.`,
                        icon: "success",
                        confirmButtonText: "OK", 
                        confirmButtonColor: "#3085d6",
                    });
                    th.filtrar_detalles(); 
                } else {
                    Swal.fire("Error", response.data.message || "No se pudo actualizar el estado.", "error");
                }
            } catch (error) {
                console.error("Error en llamar_api_offboarding:", error);
                Swal.fire("Error", "Ocurrió un error al procesar la solicitud.", "error");
            }
        }
        
        
    }
});

var appEquipos = new Vue({
    el: "#vue-equipos",
    data: {
        equipos_lista: [],
        nuevo_equipo: ""
    },
    mounted() {
        this.cargar_equipos_lista();
    },
    methods: {
        abrir_modal() {
            $("#modal_gestionar_equipos").modal("show");
        },

        async cargar_equipos_lista() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + "/private/nubira/talento/listar_equipos/");
                if (res.data.response === "success") {
                    this.equipos_lista = res.data.data.map(eq => ({
                        ID: eq.ID,
                        nombre: eq.NOMBRE_EQUIPO,
                        editando: false 
                    }));
                }
            } catch (err) {
                console.error("Error al cargar equipos:", err);
            }
        },

        activar_edicion(equipo) {
            equipo.editando = true;
        },

        async guardar_edicion_equipo(equipo) {
            if (!equipo.ID || !equipo.nombre.trim()) return;
            try {
                const res = await axios.put(GLOBAL_APISERVER + "/private/nubira/talento/editar_equipo/", {
                    ID_EQUIPO: equipo.ID,
                    NOMBRE_EQUIPO: equipo.nombre
                });
                if (res.data.response === "success") {
                    equipo.editando = false; 
                    Swal.fire("Éxito", res.data.message, "success");
                    await this.cargar_equipos_lista();
                    appSearch.cargar_equipos(); 
                } else {
                    Swal.fire("Error", res.data.message, "error");
                }
            } catch (err) {
                console.error("Error al editar equipo:", err);
                Swal.fire("Error", "No se pudo editar el equipo", "error");
            }
        },

        async crear_equipo() {
            const nombre = this.nuevo_equipo.trim();
            if (!nombre) return;

            try {
                const res = await axios.post(GLOBAL_APISERVER + "/private/nubira/talento/agregar_equipo/", { NOMBRE_EQUIPO: nombre });
                if (res.data.response === "success") {
                    this.nuevo_equipo = "";
                    await this.cargar_equipos_lista();
                    Swal.fire("Éxito", res.data.message, "success");
                    appSearch.cargar_equipos(); 
                } else {
                    Swal.fire("Error", res.data.message, "error");
                }
            } catch (err) {
                console.error("Error al crear equipo:", err);
                Swal.fire("Error", "No se pudo crear el equipo", "error");
            }
        },

        confirmar_eliminar_equipo(equipo) {
            Swal.fire({
                icon: "warning",
                title: "Eliminar equipo",
                text: `¿Estás seguro de eliminar el equipo "${equipo.nombre}"?`,
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(result => {
                if (result.isConfirmed) {
                    this.eliminar_equipo(equipo);
                }
            });
        },

        async eliminar_equipo(equipo) {
            try {
                const res = await axios.delete(GLOBAL_APISERVER + "/private/nubira/talento/eliminar_equipo/", {
                    params: { ID_EQUIPO: equipo.ID }
                });
                if (res.data.response === "success") {
                    Swal.fire("Éxito", res.data.message, "success");
                    await this.cargar_equipos_lista();
                    appSearch.cargar_equipos(); 
                } else {
                    Swal.fire("Error", res.data.message, "error");
                }
            } catch (err) {
                console.error("Error al eliminar equipo:", err);
                Swal.fire("Error", "No se pudo eliminar el equipo", "error");
            }
        }
    }
});

var appAsignarEquipo = new Vue({
    el: "#vue-asignar-equipo",
    data: {
        colaborador: {
            ID: null,
            NOMBRE: "",
            EMAIL: "",
            CELULAR: "",
            FECHA_INGRESO: "",
            FECHA_SALIDA: "",
            EQUIPO: "",
            AMBIENTE: "",
            ID_UNIVERSIDAD: null,
            ID_EQUIPO: null
        },
        universidades_disponibles: [],
        equipos_disponibles: []
    },
    methods: {
        async cargar_universidades() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + "/private/nubira/talento/listar_universidades/");
                if (res.data.response === "success") this.universidades_disponibles = res.data.data;
            } catch (err) { console.error(err); }
        },

        async cargar_equipos() {
            try {
                const res = await axios.get(GLOBAL_APISERVER + "/private/nubira/talento/listar_equipos/");
                if (res.data.response === "success") this.equipos_disponibles = res.data.data;
            } catch (err) { console.error(err); }
        },

        async obtener_equipo_por_id(id) {
            try {
                const res = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/obtener_equipo/`, {
                    params: { ID_EQUIPO: id }
                });
                if (res.data.response === "success") {
                    return res.data.data; 
                } else {
                    console.warn("No se encontró el equipo:", res.data.message);
                    return null;
                }
            } catch (err) {
                console.error(err);
                return null;
            }
        },

        async abrir_modal(colaborador) {
            await this.cargar_equipos();
            this.colaborador = { ...colaborador };
            this.colaborador.ID_EQUIPO = colaborador.ID_EQUIPO ? Number(colaborador.ID_EQUIPO) : null;
            $("#modal_asignar_equipo").modal("show");
        },
        
        async guardar_edicion() {
            try {
                const payload = {
                    ID: this.colaborador.ID,
                    NOMBRE: this.colaborador.NOMBRE,
                    EMAIL: this.colaborador.EMAIL,
                    CELULAR: this.colaborador.CELULAR,
                    FECHA_INGRESO: this.colaborador.FECHA_INGRESO,
                    FECHA_SALIDA: this.colaborador.FECHA_SALIDA,
                    AMBIENTE: this.colaborador.AMBIENTE,
                    ID_EQUIPO: this.colaborador.ID_EQUIPO,
                    UNIVERSIDAD: this.colaborador.UNIVERSIDAD
                };

                const res = await axios.put(GLOBAL_APISERVER + "/private/nubira/talento/editar_colaborador/", payload);

                if (res.data.response === "success") {
                    Swal.fire("Éxito", res.data.message, "success");
                    $("#modal_asignar_equipo").modal("hide");
                    app.filtrar_detalles(); 
                } else {
                    Swal.fire("Error", res.data.message, "error");
                }

            } catch (err) {
                console.error(err);
                Swal.fire("Error", err.message || "No se pudo guardar la edición.", "error");
            }
        },
    }
    
});