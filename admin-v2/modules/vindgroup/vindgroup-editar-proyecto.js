axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        proyect: {},
        vistaNuevoProyecto: true,
        validar_wgts: false,
        activo: true,
        id: null,
        nombre: "",
        codigo: "",
        clientes: [],
        op_cliente_selected: { selected: null },
        op_status_selected: { selected: null },
        op_etapa_selected: { selected: null },
        parques: [],
        op_parque_selected: { selected: null },
        servicios: [],
        catalogo_checklist: [],
        catalogo_actividades: [],
        status_opciones: ["Activo", "Finalizado", "Próximo a comenzar"],
        etapas_opciones: ["Operación", "Pruebas per-operativas", "Construcción", "Desarrollo"],
        op_servicio_selected: { selected: null },
        errors_inputs: [],
        acrom_parque: "",
        acrom_serv: "",
        inicio: "",
        fin: "",
        wtg: "",
        wtgs_iniciales: 0,
        encargado: "",
        puesto: "",
        en_telefono: "",
        en_correo: "",
        wtgs: 1,
        servicio: { selected: null },
        tecnico: {},
        fabricante: "",
        contratista: "",
        supervisor: "",
        nombre_parque: "",
        numero_aero: 0,
        estado: "",
        empresas: ["Vind Group", "Visus", "Zona Epi", "Salvacon"],
        etapa: "",
        encargadosExistentes: [],
        encargadoE: "",
        showEncargadoNuevo: false,
        showListaEncargados: true,
        encargadoSeleccionado: {},
        op_encargado: { selected: '' },
        aerogeneradores_maximos: "",
    },
    mounted: function () { // init
        let th = this;
        this.obtener_clientes();
        //this.obtener_parques();
        //this.obtener_servicios();
        if (id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();

            /*    this.obtener_aerogeneradores(); */
        }
        document.getElementById('select_parque').disabled = true;
        this.getEncargadosProyectos();
        this.obtener_proyecto_f();
    },
    methods: {
        crear_codigo() {
            this.codigo = $("#select_parque").find('option').filter(':selected').attr("acrom") + '-'
                //+ $("#select_serv").find('option').filter(':selected').attr("acrom") + "-" 
                + String(new Date().getFullYear()).substr(2);
            if (this.codigo.startsWith("undefined"))
                this.codigo = "";
            this.obtener_fabricante();
            this.obtener_aerogeneradoresM();
            this.etapa = $("#select_parque").find('option').filter(':selected').attr("estado");
        },

        /*obtener_aerogeneradores: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/wtgs_in_project/?proyecto=' + this.id
                )
            .then(response => {
                if (response.data.data) {
                    this.wtgs_iniciales = response.data.data.length;
                    this.wtg = this.wtgs_iniciales;
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },*/
        obtener_proyecto: function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id
                )
                .then(response => {
                    console.log(response);
                    let proyecto = response.data.data[0];
                    this.nombre = proyecto.NOMBRE;
                    this.codigo = proyecto.CODIGO;
                    this.op_cliente_selected.selected = proyecto.ID_CLIENTE;
                    this.op_parque_selected.selected = proyecto.ID_PARQUE;
                    this.op_servicio_selected.selected = proyecto.ID_SERVICIO;
                    this.estado = proyecto.STATUS;
                    this.etapa = proyecto.ETAPA;
                    this.acrom_parque = proyecto.ACROM_PARQUE;
                    this.acrom_serv = proyecto.ACROM_SERVICIO;
                    this.inicio = proyecto.FECHA_INICIO;
                    this.fin = proyecto.FECHA_FIN;
                    this.wtg = proyecto.WTGS;
                    this.encargado = proyecto.ENCARGADO_NOMBRE;
                    this.puesto = proyecto.ENCARGADO_PUESTO;
                    this.en_correo = proyecto.ENCARGADO_CORREO;
                    this.en_telefono = proyecto.ENCARGADO_TELEFONO;
                    this.servicio = proyecto.ID_SERVICIO;
                    if (this.servicio != null) {
                        this.validar_wgts = true;
                    }
                    this.tecnico.NOMBRE = proyecto.TECNICO_NOMBRE;
                    this.tecnico.TEL = proyecto.TECNICO_TELEFONO;
                    this.tecnico.EMAIL = proyecto.TECNICO_CORREO;
                    this.fabricante = proyecto.FABRICANTE;
                    this.contratista = proyecto.CONTRATISTA;
                    this.supervisor = proyecto.SUPERVISOR_NOMBRE;
                    this.nombre_parque = proyecto.PARQUE;
                    this.numero_aero = proyecto.AEROGENERADORES;
                    if (this.numero_aero <= this.wtg) {
                        this.validar_wgts = false;
                    }

                })

                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_proyecto_f: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id)
                .then(response => {
                    console.log(response);
                    /*   console.log(response.data); */
                    const { SUPERVISOR_NOMBRE , ENCARGADO_NOMBRE } = response.data.data[0];
                    const { TECNICOS, ACREDITADO , LIDER , TECNICOS_N } = response.data;
                    this.tecnicos_f = TECNICOS;
                    this.acreditado = ACREDITADO;
                    this.supervisor = SUPERVISOR_NOMBRE;
                    this.lider = LIDER.ID;
                    this.encargadoE = ENCARGADO_NOMBRE;
                    let nombre_tecnicos = TECNICOS_N;
                    th.nombre_tecnicos = "";
                    nombre_tecnicos.forEach(element => {
                        th.nombre_tecnicos += element + "<br>";
                    });
                    console.log(th.nombre_tecnicos);
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_fabricante() {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/fabricante/?id=' + this.op_parque_selected.selected
                )
                .then(response => {
                    //console.log(response);
                    let fabricante = response.data.data.FABRICANTE;
                    console.log(fabricante);
                    th.fabricante = fabricante;
                    th.etapa = response.data.data.ESTADO;
                    console.log(th.etapa);
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_aerogeneradoresM() {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/parque/?id=' + this.op_parque_selected.selected
                )
                .then(response => {

                    aerogeneradores_maximos = response.data.data[0].AEROGENERADORES;
                    console.log(aerogeneradores_maximos);
                    //let parquesA= response.data.AEROGENERADORES;
                    //console.log(parquesA);
                })
        },
        obtener_clientes: async function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/clientes/'
                )
                .then(response => {
                    this.clientes = response.data.data;
                    $('#select_cliente').on("change", function (e) {
                        //th.op_cliente_selected.selected = $(this).val();
                        document.getElementById('select_parque').disabled = false;
                        th.obtener_parques();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_parques: async function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/parques/id_cliente/info/?id=' + th.op_cliente_selected.selected
                )
                .then(response => {
                    console.log(response);
                    if (response.data.response == "error") {
                        th.op_cliente_selected.selected = "";
                        document.getElementById('select_parque').disabled = true;
                        this.parques = [];
                        this.codigo = "";
                        $("#mensaje-label").html("El cliente que fue seleccionado no tiene parques asignados.");
                    } else {
                        this.parques = response.data.data;
                        $("#mensaje-label").html("");
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        /*obtener_servicios: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/servicios/'
                )
            .then(response => {
                this.servicios = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },*/
        guardar_proyecto: async function (opcion) {
            if (this.showEncargadoNuevo) {
                const pattern = new RegExp('^[0-9]+');
                if (!this.nombre) return toastr.error("Escribe un Nombre para el proyecto.");
                if (!this.op_cliente_selected.selected) return toastr.error("Elige un Cliente.");
                if (!this.op_parque_selected.selected) return toastr.error("Elige un Parque eólico.");
                if (!this.codigo) return toastr.error("Elige nuevamente un Parque eólico por favor, se borró el código.");
                if (!this.encargado) return toastr.error("Escribe el nombre del Encargado.");
                if (!this.puesto) return toastr.error("Escribe el Puesto del encargado.");
                if (!this.en_telefono) return toastr.error("Escribe el Teléfono del encargado.");
                if (!this.en_correo) return toastr.error("Escribe el Correo del encargado.");
                if (!this.tecnico.NOMBRE) return toastr.error("Escribe el nombre del Técnico del Parque.");
                if (!this.tecnico.EMAIL) return toastr.error("Escribe el Correo del Técnico del parque.");
                if (!this.tecnico.TEL) return toastr.error("Escribe el Teléfono del Técnico del parque.");
                if (!this.wtg) return toastr.error("Escribe cuántos WTGS están asignados.");
                if (!pattern.test(this.wtg)) return toastr.error("Los WTGS asignados deben ser mayores o iguales a 0.");
                if (parseInt(this.wtg) > parseInt(aerogeneradores_maximos)) return toastr.error("El parque no cuenta con esa cantidad de WTGS");
                if (!this.inicio) return toastr.error("Elige una Fecha de inicio.");
                if (!this.fin) return toastr.error("Elige una Fecha de fin.");

                // Animacion de carga
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                let th = this;
                //  th.get_checklist_catalogo();
                /*  th.get_actividades_catalogo(); */
                let post_data = {
                    NOMBRE: this.nombre,
                    CODIGO: this.codigo,
                    ID_CLIENTE: this.op_cliente_selected.selected,
                    ID_PARQUE: this.op_parque_selected.selected,
                    //ID_SERVICIO: this.op_servicio_selected.selected,
                    ID_SERVICIO: null,
                    STATUS: this.estado,
                    ETAPA: this.etapa,
                    FECHA_INICIO: this.inicio,
                    FECHA_FIN: this.fin,
                    WTGS: this.wtg,
                    ENCARGADO_NOMBRE: this.encargado,
                    ENCARGADO_PUESTO: this.puesto,
                    ENCARGADO_CORREO: this.en_correo,
                    ENCARGADO_TELEFONO: this.en_telefono,
                    TECNICO_NOMBRE: this.tecnico.NOMBRE,
                    TECNICO_CORREO: this.tecnico.EMAIL,
                    TECNICO_TELEFONO: this.tecnico.TEL,
                    FABRICANTE: this.fabricante,
                    CONTRATISTA: this.contratista,
                    SUPERVISOR_NOMBRE: this.supervisor,
                }
                await axios.post(GLOBAL_APISERVER + '/private/vindgroup/proyecto/?nuevo=true', post_data
                ).then(function (response) {
                    console.log(response);
                    KTApp.unblockPage();
                    if (response.data.response === 'warning') {
                        const { message, errors } = response.data;
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto creado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.id = response.data.ID_PROYECTO;
                                //this.ultimo_id="<?php echo $id_proyecto; ?>";     
                                console.log(th.id);
                                console.log(response)
                                th.opciones(4);
                            } else {
                                //th.opciones(opcion);
                            }
                        })
                    }
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            } else {
                const pattern = new RegExp('^[0-9]+');
                if (!this.nombre) return toastr.error("Escribe un Nombre para el proyecto.");
                if (!this.op_cliente_selected.selected) return toastr.error("Elige un Cliente.");
                if (!this.op_parque_selected.selected) return toastr.error("Elige un Parque eólico.");
                if (!this.codigo) return toastr.error("Elige nuevamente un Parque eólico por favor, se borró el código.");
                if (!this.tecnico.NOMBRE) return toastr.error("Escribe el nombre del Técnico del Parque.");
                if (!this.tecnico.EMAIL) return toastr.error("Escribe el Correo del Técnico del parque.");
                if (!this.tecnico.TEL) return toastr.error("Escribe el Teléfono del Técnico del parque.");
                if (!this.wtg) return toastr.error("Escribe cuántos WTGS están asignados.");
                if (!pattern.test(this.wtg)) return toastr.error("Los WTGS asignados deben ser mayores o iguales a 0.");
                if (parseInt(this.wtg) > parseInt(aerogeneradores_maximos)) return toastr.error("El parque no cuenta con esa cantidad de WTGS");
                if (!this.inicio) return toastr.error("Elige una Fecha de inicio.");
                if (!this.fin) return toastr.error("Elige una Fecha de fin.");
                // Animacion de carga
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                let th = this;
                //  th.get_checklist_catalogo();
                /*  th.get_actividades_catalogo(); */
                let post_data = {
                    NOMBRE: this.nombre,
                    CODIGO: this.codigo,
                    ID_CLIENTE: this.op_cliente_selected.selected,
                    ID_PARQUE: this.op_parque_selected.selected,
                    //ID_SERVICIO: this.op_servicio_selected.selected,
                    ID_SERVICIO: null,
                    STATUS: this.estado,
                    ETAPA: this.etapa,
                    FECHA_INICIO: this.inicio,
                    FECHA_FIN: this.fin,
                    WTGS: this.wtg,
                    ENCARGADO_NOMBRE: this.encargadoSeleccionado.NOMBRE,
                    ENCARGADO_PUESTO: this.encargadoSeleccionado.PUESTO,
                    ENCARGADO_CORREO: this.encargadoSeleccionado.EMAIL,
                    ENCARGADO_TELEFONO: this.encargadoSeleccionado.TELEFONO,
                    TECNICO_NOMBRE: this.tecnico.NOMBRE,
                    TECNICO_CORREO: this.tecnico.EMAIL,
                    TECNICO_TELEFONO: this.tecnico.TEL,
                    FABRICANTE: this.fabricante,
                    CONTRATISTA: this.contratista,
                    SUPERVISOR_NOMBRE: this.supervisor,

                }
                await axios.post(GLOBAL_APISERVER + '/private/vindgroup/proyecto/?nuevo=false', post_data
                ).then(function (response) {
                    console.log(response);
                    KTApp.unblockPage();
                    if (response.data.response === 'warning' || response.data.response === 'error') {
                        const { message, errors } = response.data;
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto creado",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.id = response.data.ID_PROYECTO;
                                //this.ultimo_id="<?php echo $id_proyecto; ?>";     
                                console.log(th.id);
                                console.log(response)
                                th.opciones(4);
                            } else {
                                //th.opciones(opcion);
                            }
                        })
                    }
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        },
        validar_servicio: async function (op) {
            let th = this;
            if (this.servicio != this.op_servicio_selected.selected) {
                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Al cambiar el servicio del proyecto se eliminarán todas las evidencias (checklist y planning) para todos sus aerogeneradores. Esta acción será permanente.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Aceptar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        th.editar_proyecto(op);
                    }
                })
            } else {
                th.editar_proyecto(op);
            }


        },
        editar_proyecto: async function (opcion) {
            const pattern = new RegExp('^[0-9]+');
            if (!this.nombre) return toastr.error("Escribe un Nombre para el proyecto.");
            if (!this.op_cliente_selected.selected) return toastr.error("Elige un Cliente.");
            if (!this.op_parque_selected.selected) return toastr.error("Elige un Parque eólico.");
            if (!this.codigo) return toastr.error("Elige nuevamente un Parque eólico por favor, se borró el código.");
            if (!this.encargado) return toastr.error("Escribe el nombre del Encargado.");
            if (!this.puesto) return toastr.error("Escribe el Puesto del encargado.");
            if (!this.en_telefono) return toastr.error("Escribe el Teléfono del encargado.");
            if (!this.en_correo) return toastr.error("Escribe el Correo del encargado.");
            if (!this.tecnico.NOMBRE) return toastr.error("Escribe el nombre del Técnico del Parque.");
            if (!this.tecnico.EMAIL) return toastr.error("Escribe el Correo del Técnico del parque.");
            if (!this.tecnico.TEL) return toastr.error("Escribe el Teléfono del Técnico del parque.");
            if (!this.wtg) return toastr.error("Escribe cuántos WTGS están asignados.");
            if (!pattern.test(this.wtg)) return toastr.error("Los WTGS asignados deben ser mayores o iguales a 0.");
            if (!this.inicio) return toastr.error("Elige una Fecha de inicio.");
            if (!this.fin) return toastr.error("Elige una Fecha de fin.");

            // Animacion de carga
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            let put_data = {
                ID: this.id,
                NOMBRE: this.nombre,
                CODIGO: this.codigo,
                ID_CLIENTE: this.op_cliente_selected.selected,
                ID_PARQUE: this.op_parque_selected.selected,
                ID_SERVICIO: this.op_servicio_selected.selected,
                STATUS: this.estado,
                ETAPA: this.etapa,
                FECHA_INICIO: this.inicio,
                FECHA_FIN: this.fin,
                WTGS: this.wtg,
                ENCARGADO_NOMBRE: this.encargado,
                ENCARGADO_PUESTO: this.puesto,
                ENCARGADO_CORREO: this.en_correo,
                ENCARGADO_TELEFONO: this.en_telefono,
                TECNICO_NOMBRE: this.tecnico.NOMBRE,
                TECNICO_CORREO: this.tecnico.EMAIL,
                TECNICO_TELEFONO: this.tecnico.TEL,
                FABRICANTE: this.fabricante,
                CONTRATISTA: this.contratista,
                SUPERVISOR_NOMBRE: this.supervisor
            }
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/proyecto/', put_data
            ).then(function (response) {
                KTApp.unblockPage();
                console.log(put_data);
                if (response.data.response === "success") {
                    th.errors_inputs = [];
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Proyecto actualizado",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.opciones(opcion);
                        } else {
                            th.opciones(opcion);
                        }
                    })
                }
                else if (response.data.response === 'warning') {
                    let { message, errors } = response.data;

                    th.errors_inputs = errors;

                    toastr.warning(`${message}`);
                }
                else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function (error) {
                    console.log(error);
                });
        },
        validar_agregar_wgts: async function () {
            let th = this;

            Swal.fire({
                title: '¿Estas seguro?',
                text: "Se agregará un WTGS al proyecto",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Agregar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    th.agregar_wgts();
                }

            })

        },
        agregar_wgts: async function () {
            let th = this;
            let post_data = {
                ID_PROYECTO: this.id,
                WTGS: this.wtgs
            }
            await axios.post(GLOBAL_APISERVER + '/private/vindgroup/proyecto_wgts/', post_data).then(function (response) {
                console.log(response);
                if (response.data.response == "success") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "WTGS agregadp",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.opciones(1);
                        }
                    })
                }
            })
        },
        opciones(opcion) {
            //Actualizar y Seguir
            console.log(opcion);
            if (opcion === 1) { return location.href = "./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=" + this.id; }

            //Guardar/Actualizar
            if (opcion === 2) { return location.href = "./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos"; }

            //Guardar/Actualizar y Salir
            if (opcion === 3) { location.href = "./?view=vindgroup-proyectos&menu=vindgroup-proyectos"; }

            // Agregar Nuevo
            if (opcion === 4) { return location.href = "./?view=vindgroup-wizard&menu=vindgroup-proyectos&id=" + this.id; }

        },
        getEncargadosProyectos: function () {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/todos/encargados/proyectos/")
                .then(response => {
                    this.encargadosExistentes = response.data.data;
                    this.$nextTick(() => {
                        $('#selectEncargado').select2({
                            placeholder: `${this.encargado}`
                        });
                        $('#selectEncargado').on("change", function (e) {
                            th.op_encargado.selected = $(this).val();
                            th.getEncargadoEspecifico();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        getEncargadoEspecifico: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/encargado_info/espec/?id=" + this.op_encargado.selected)
                .then(response => {
                    this.encargadoSeleccionado = response.data.data[0];
                    KTApp.unblockPage();
                }).catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        nuevoEncargado: function () {
            this.showEncargadoNuevo = true;
            this.showListaEncargados = false;
        }
    }
});