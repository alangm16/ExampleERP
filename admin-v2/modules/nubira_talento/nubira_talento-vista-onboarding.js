axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

const EventBus = new Vue();

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",
        detalle_cargado: 0,
        busqueda:"",
        filtro: ""
    },
    mounted: function () {
    },
    methods: {
        buscar: function() {
            app.ir_inicio();
            
            app.llamar_api_filtrada(); 
        },
    }
});

const modalProceso = new Vue({
    el: '#vue-modal-procesos',
    data: {

        selectedId: null,
        nombre_candidato: null,
        procesos: [
            "Entró a bienvenida",
            "Asignación de ambiente",
            "Invitación a Dailys",
            "Asignación SFTP",
            "Invitación a Slack",
            "Asignación Base de Datos",
            "Creación de ambiente",
            "Presentación en Review",
            "Registro en Clever Cloud",
        ],
        PROCESO_OB: [],
        nombre_equipo: "",
        equipos_disponibles: [],
        nuevo_equipo: "",
        cargandoEquipos: false,
        creandoEquipo: false,
        mostrarError: false,
        mostrarWarning: false,
    },
    watch: {
        nombre_equipo(newValue) {
            if (newValue !== "") {
                this.mostrarError = false;
                const el = document.getElementById('equipos');
                if (el) el.style.borderColor = '';
            }
        }
    },
    mounted() {
            EventBus.$on('abrirModalProceso', (id, nombre) => {
            this.abrir_modalProceso(id, nombre);
            });
    },
    methods: {
        async cargar_equipos_lista() {
            this.cargandoEquipos = true;
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/nubira/talento/listar_equipos/`);
                this.equipos_disponibles = response.data.response === 'success' ? response.data.data : [];
            } catch (error) {
                console.error("Error al cargar los equipos:", error);
                this.equipos_disponibles = [];
            } finally {
                this.cargandoEquipos = false;
            }
        },
        async abrir_modalProceso(id, nombre) {
            this.selectedId = id;
            this.nombre_candidato = nombre;

            this.PROCESO_OB = [];
            this.nombre_equipo = "";
            this.nuevo_equipo = "";

            await this.cargar_equipos_lista();

            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/nubira/talento/colabProceso_by_id/?id=${id}`);
                const data = response.data?.data?.[0];

                if (data && data.PROCESO) {
                    let procesosGuardados = [];

                    if (typeof data.PROCESO === "string") {
                        procesosGuardados = JSON.parse(data.PROCESO);
                    } else if (Array.isArray(data.PROCESO)) {
                        procesosGuardados = data.PROCESO;
                    }

                    const normalizados = procesosGuardados.map(p => p.trim().toLowerCase());
                    this.PROCESO_OB = this.procesos.filter(p =>
                        normalizados.includes(p.trim().toLowerCase())
                    );
                } else {
                    this.PROCESO_OB = [];
                }
            } catch (error) {
                console.error("Error al obtener procesos:", error);
                this.PROCESO_OB = [];
            }

            this.$nextTick(() => {
                $("#vue-modal-procesos").modal("show");
            });
        },

        agregarProceso(_proceso, checked) {
            if (_proceso && _proceso !== "") {
                if (checked && !this.PROCESO_OB.includes(_proceso)) {
                    this.PROCESO_OB.push(_proceso);
                } else if (!checked) {
                    const index = this.PROCESO_OB.indexOf(_proceso);
                    if (index !== -1) this.PROCESO_OB.splice(index, 1);
                }
            }
        },

        status_select(event) {
            const valorSeleccionado = event.target.value;
            if (valorSeleccionado === 'NUEVO_EQUIPO') {
                this.nombre_equipo = 'NUEVO_EQUIPO';
                this.mostrarError = false;
            } else {
                this.nombre_equipo = valorSeleccionado;
                this.mostrarError = false;
            }
        },

        async crear_equipo() {
            if (!this.nuevo_equipo.trim()) {
                Swal.fire("Atención", "Por favor ingresa un nombre para el nuevo equipo.", "warning");
                return null;
            }

            this.creandoEquipo = true;
            try {
                const response = await axios.post(`${GLOBAL_APISERVER}/private/nubira/talento/agregar_equipo/`, {
                    NOMBRE_EQUIPO: this.nuevo_equipo.trim(),
                });

                if (response.data.response === "success") {
                    const nombreEquipoCreado = response.data.data?.NOMBRE_EQUIPO || this.nuevo_equipo.trim();
                    await this.cargar_equipos_lista();

                    const creado = this.equipos_disponibles.find(eq => 
                        eq.NOMBRE_EQUIPO.toLowerCase() === nombreEquipoCreado.toLowerCase()
                    );

                    if (creado) {
                        this.nombre_equipo = creado.NOMBRE_EQUIPO;
                    }

                    return creado; 
                } else {
                    Swal.fire("Error", "No se pudo crear el equipo. Intenta nuevamente.", "error");
                    return null;
                }
            } catch (error) {
                console.error("Error al crear el equipo:", error);
                Swal.fire("Error", "Ocurrió un error al crear el equipo.", "error");
                return null;
            } finally {
                this.creandoEquipo = false;
            }
        },

        async guardar_proceso() {
            if (!Array.isArray(this.PROCESO_OB)) return;

            let equipoSeleccionado = null;

            if (this.nombre_equipo === 'NUEVO_EQUIPO') {
                if (!this.nuevo_equipo.trim()) {
                    this.mostrarError = true;
                    document.getElementById('nuevo_equipo').style.borderColor = 'red';
                    await Swal.fire({
                        icon: 'warning',
                        title: 'Atención',
                        text: 'Ingresa un nombre para el nuevo equipo',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#f8bb86',
                    });
                    return;
                }

                const nuevoEquipo = await this.crear_equipo();

                if (!nuevoEquipo) {
                    return;
                }

                equipoSeleccionado = nuevoEquipo;
                this.nombre_equipo = nuevoEquipo.NOMBRE_EQUIPO;

            } else {
                equipoSeleccionado = this.equipos_disponibles.find(eq => eq.NOMBRE_EQUIPO === this.nombre_equipo);
            }

            const payload = {
                ID_CANDIDATO: this.selectedId,
                PROCESO: JSON.stringify(this.PROCESO_OB.slice()),
                ID_EQUIPO: equipoSeleccionado?.ID || null
            };

            try {
                const response = await axios.put(
                    `${GLOBAL_APISERVER}/private/nubira/talento/proceso_onboarding/?ID=${this.selectedId}`,
                    payload
                );

                if (response.data.response === "success") {
                    this.cerrarModalProceso();

                    const checklistCompleto = this.procesos.every(p => this.PROCESO_OB.includes(p));

                    if (checklistCompleto) {
                        await app.activar_candidato(this.selectedId, this.nombre_candidato);

                        await Swal.fire({
                            title: 'Colaborador activado',
                            html: `
                                <div style="text-align:center; line-height:1.6;">
                                    <strong>Nombre:</strong> ${this.nombre_candidato}<br>
                                    <strong>Equipo:</strong> ${this.nombre_equipo || 'N/A'}
                                </div>
                            `,
                            icon: 'success',
                            confirmButtonText: 'Aceptar',
                            confirmButtonColor: '#3085d6',
                            showClass: { popup: 'animate__animated animate__fadeInDown' },
                            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                        });
                    } else {
                        await Swal.fire({
                            title: 'Cambios guardados',
                            text: 'Los procesos y equipo del colaborador se actualizaron correctamente.',
                            icon: 'success',
                            confirmButtonText: 'Aceptar',
                            confirmButtonColor: '#3085d6',
                            showClass: { popup: 'animate__animated animate__fadeInDown' },
                            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                        });
                    }
                } else {
                    await Swal.fire({
                        title: 'Error',
                        text: response.data.message || "No se pudo actualizar el colaborador.",
                        icon: 'error',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#dc3545'
                    });
                }
            } catch (error) {
                console.error("Error al guardar procesos:", error);
                await Swal.fire({
                    title: 'Error',
                    text: 'Ocurrió un error al actualizar el colaborador.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#dc3545'
                });
            }
        },

        cerrarModalProceso() {
            $("#vue-modal-procesos").modal('hide');
        }
    },
});

var app = new Vue({
    el: "#vue-content",
    data: {
        detalles: [],
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        selectedId: null,
        nombre_candidato: null,
    },
    mounted() {
        this.llamar_api_filtrada();
    },
    methods: {
        abrirModal(id, nombre) {
            EventBus.$emit('abrirModalProceso', id, nombre);
        },
        abrirModalEditar(colaborador) {
            EventBus.$emit('abrirModalEdicion', colaborador);
        },
        
        llamar_api_filtrada: async function () {
            try {
                const params = {
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                    buscarPos: appSearch.busqueda
                };

                const response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_aceptados/`, { params });

                if (response.data.response === 'success') {
                    this.detalles = Array.isArray(response.data.data) ? response.data.data : [];
                    this.total_de_registros = response.data.total; 
                    appSearch.total_de_resultados = this.total_de_registros;
                    this.total_de_paginas = Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) || 1;
                } else {
                    console.error("Error en la búsqueda:", response.data.message);
                    this.detalles = [];
                    this.total_de_registros = 0;
                    appSearch.total_de_resultados = 0;
                    this.total_de_paginas = 1;
                }
            } catch (error) {
                console.error("Error al hacer la solicitud de búsqueda:", error);
                this.detalles = [];
                this.total_de_registros = 0;
                appSearch.total_de_resultados = 0;
                this.total_de_paginas = 1;
            }
        },
        
        mover_pagina: async function (pagina) {
            if (pagina < 1 || (pagina > this.total_de_paginas && this.total_de_paginas > 0)) return;
            this.pagina_actual = pagina;
            await this.llamar_api_filtrada();
        },

        ir_inicio: function () {
            this.pagina_actual = 1;
        },
            
        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.llamar_api_filtrada();
        },         

        ver_detalle: function(_id_candidato)
        {
            $("#id_vacante_candidato").val(_id_candidato);         
            $('#form-cargar-detalle-candidato').attr("action", "./?view=nubira_talento-vista-individual-candidato");
            document.querySelector('#form-cargar-detalle-candidato').submit();
        },

        baja_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;                               
            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/dar_baja/?ID='+_id);
            
            Swal.fire({
                html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">${_nombre_vacante}</span><br><br>¡Ha sido dado de baja!`,
                icon: "success",
                confirmButtonText: "OK", 
                confirmButtonColor: "#3085d6",
                showCancelButton: false,       
            }).then(async (result) => {
                if (result.isConfirmed) {
                    if (response.data.response == "success") {
                        Swal.close();
                    }
                }
            });
            th.llamar_api_filtrada(); 
        },

        activar_candidato: async function(_id, _nombre)
        {
            let th = this;           
            let data = {ID: _id};                   
            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/activo_colaborador/?ID='+_id, data);
            
            th.llamar_api_filtrada();
        },

        async asignar_motivo(_id, _nombre_vacante, _motivoD) {
            try {
                const response = await axios.put(GLOBAL_APISERVER + `/private/nubira/talento/agregar_motivo/?ID=${_id}`, {
                    ID_CANDIDATO: _id,
                    MOTIVO: _motivoD,
                });
        
                if (response.status === 200) {
                    console.log('Motivo registrado correctamente: ', _motivoD);
                    console.log('dato actualizado', response);
                } else {
                    console.error('Error al registrar motivo');
                }
            } catch (error) {
                console.error('Hubo un error al conectar con el endpoint:', error);
            }           
        },
        
        modal_motivoD: async function(_id, _nombre_vacante)
        {  
            Swal.fire({
                title: "¿Estás Seguro?",
                html: `
                    Estas a punto de dar de baja al candidato: <br><span style="font-size: 16px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">${_nombre_vacante} </span></em><br><br>proporciona el motivo de este movimiento<br>
                    <div>
                    <input type="text" id="motivo_d" class="swal2-input" style="font-size: 14px; height: 30px; width: 300px; padding: 20px 20px; background-color: rgb(191, 208, 224);" />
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
                    this.baja_candidato(_id,_nombre_vacante);
                }
            });
        },

        obtenerDiaSemana(fecha) {
            if (!fecha) return "";
            const diasSemana = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
            const [year, month, day] = fecha.split('-').map(Number);
            let date = new Date(year, month - 1, day);
            return diasSemana[date.getDay()];
        }
    } 
});

const appEditarColaborador = new Vue({
    el: '#vue-editar-colaborador-onboarding',
    data: {
        colaborador: {
            ID: null,
            NOMBRE: "",
            EMAIL: "",
            CELULAR: "",
            FECHA_INGRESO: "",
            FECHA_SALIDA: "",
            AMBIENTE: "",
            UNIVERSIDAD: "",
            ID_EQUIPO: null
        },
        equipos_disponibles: [],
        ambiente_loading: false
    },

    watch: {
        'colaborador.FECHA_INGRESO': function (nuevaFecha) {
            if (nuevaFecha) {
                this.calcularFechaSalida(nuevaFecha);
            } else {
                this.colaborador.FECHA_SALIDA = null;
            }
        }
    },

    mounted() {
        EventBus.$on('abrirModalEdicion', (colaborador) => {
            this.abrir_modal(colaborador);
        });
    },

    methods: {
        async abrir_modal(colaborador) {
            await this.cargar_equipos();

            this.colaborador = { ...colaborador };
            this.colaborador.CELULAR = colaborador.CELULAR || '';
            this.colaborador.FECHA_INGRESO = colaborador.FECHA_INGRESO || '';
            this.colaborador.FECHA_SALIDA = colaborador.FECHA_SALIDA || null;
            this.colaborador.AMBIENTE = colaborador.AMBIENTE || '';
            this.colaborador.EMAIL = colaborador.EMAIL || '';
            this.colaborador.UNIVERSIDAD = colaborador.UNIVERSIDAD || '';
            this.colaborador.ID_EQUIPO = colaborador.ID_EQUIPO ? Number(colaborador.ID_EQUIPO) : null;

            this.ambiente_loading = false;
            $("#modal_editar_colaborador_onboarding").modal("show");
        },

        async cargar_equipos() {
            try {
                const res = await axios.get(`${GLOBAL_APISERVER}/private/nubira/talento/listar_equipos/`);
                if (res.data.response === "success") {
                    this.equipos_disponibles = res.data.data;
                }
            } catch (err) {
                console.error("Error cargando equipos para modal editar:", err);
                this.equipos_disponibles = [];
            }
        },

        async generar_ambiente_sugerido() {
            if (!this.colaborador.NOMBRE) {
                Swal.fire("Atención", "El campo 'Nombre Completo' no puede estar vacío.", "warning");
                return;
            }

            this.ambiente_loading = true;
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/nubira/talento/obtener_ambiente/`, {
                    params: {
                        nombre_candidato: this.colaborador.NOMBRE
                    }
                });

                if (response.data.response === "success") {
                    this.colaborador.AMBIENTE = response.data.data.ambiente;
                } else {
                    Swal.fire("Error", response.data.message || "No se pudo generar el ambiente.", "error");
                }
            } catch (error) {
                console.error("Error al generar ambiente:", error);
                Swal.fire("Error", "Ocurrió un error al conectar con el servidor.", "error");
            } finally {
                this.ambiente_loading = false;
            }
        },

        calcularFechaSalida(fechaIngreso) {
            let [year, month, day] = fechaIngreso.split('-').map(Number);
            let date = new Date(year, month - 1, day);

            // Sumar 6 meses
            date.setMonth(date.getMonth() + 6);

            // Ajustar si cae en fin de semana
            if (date.getDay() === 6) {
                date.setDate(date.getDate() + 2);
            } else if (date.getDay() === 0) {
                date.setDate(date.getDate() + 1);
            }

            this.colaborador.FECHA_SALIDA = date.toISOString().split('T')[0];
        },

        async guardar_edicion() {
            const payload = { ...this.colaborador };
            if (payload.FECHA_SALIDA === '') {
                payload.FECHA_SALIDA = null;
            }

            try {
                const response = await axios.put(`${GLOBAL_APISERVER}/private/nubira/talento/editar_colaborador/`, payload);

                if (response.data.response === "success") {
                    $("#modal_editar_colaborador_onboarding").modal("hide");
                    await Swal.fire({
                        title: '¡Actualizado!',
                        text: 'El colaborador ha sido actualizado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#3085d6'
                    });

                    app.llamar_api_filtrada();

                } else {
                    Swal.fire("Error", response.data.message || "No se pudo actualizar el colaborador.", "error");
                }
            } catch (error) {
                console.error("Error al guardar edición:", error);
                Swal.fire("Error", "Ocurrió un error al guardar los cambios.", "error");
            }
        }
    }
});