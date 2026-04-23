axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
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
        lista_status: [],
        status_elegido: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:""
    },
    mounted: function () {        
        this.get_lista_status();
    },
    methods: {
        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/lista/status_vacantes/');
            this.lista_status = response.data.data;
        },
        buscar: async function()
        {

            appContent.ir_inicio();
            appContent.filtrar_vacantes_disponibles();

        },   
        abrir_modal: function() {
            modalAgregarVacante.limpiar();
            modalAgregarVacante.switch_PROGRAMA_DE_BECARIOS = false;
            modalAgregarVacante.obtener_requisitos();
            modalAgregarVacante.obtener_departamentos();
            modalAgregarVacante.modo_edicion = false;
            $("#vue-modal-agregar-editar-vacante").modal('show');
        },        
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_vacantes: [],

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_vacantes_disponibles();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/?status=' + appSearch.status_elegido + '&busqueda=' + appSearch.busqueda + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.data.NUM_VACANTES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_vacantes_disponibles: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/vacantes/?status=${appSearch.status_elegido}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_vacantes = response.data.data.LISTA_VACANTES;
        },               
        eliminar_vacante: async function(_id, _nombre_vacante)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar esta vacante?",
                html: "Esta acción no se puede deshacer y la vacante con ID: <strong>" + _id + "</strong> y NOMBRE: <strong> " + _nombre_vacante + "</strong> no podrá ser recuperado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };                   


                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/?ID='+_id, data);
                    
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
        
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]

                }
            });
        },       
        revisar_detalle_vacante: function(_id_vacante) {
            let url = `./?view=nubira_talento-vista-individual-vacante&id=${_id_vacante}`;
            window.location.href = url;
        },    
        abrir_modal_editar: function(_id_vacante) {
            modalAgregarVacante.obtener_vacante_a_actualizar(_id_vacante);
            modalAgregarVacante.obtener_requisitos();
            modalAgregarVacante.obtener_departamentos();
            modalAgregarVacante.modo_edicion = true;
            modalAgregarVacante.id_vacante_editar = _id_vacante;
            $("#vue-modal-agregar-editar-vacante").modal('show');
        },        
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.filtrar_vacantes_disponibles();
        },
        mover_pagina: async function(_p){
            this.pagina_actual = _p;
            await this.filtrar_vacantes_disponibles();
            
        },
    }        
});

const modalAgregarVacante = new Vue({
    el: '#vue-modal-agregar-editar-vacante',
    data: {
        tab_activa: 'tab_descripcion',
        modo_edicion: false,
        id_vacante_editar: null,

        NOMBRE_PUESTO: null,
        MODALIDAD: null,
        TIPO_DE_EMPLEO: null,
        PROGRAMA_DE_BECARIOS: false, // PERSONAL_LABORAL
        SALARIO_PUESTO: 0, // SUELDO
        EXPERIENCIA: null,
        DESCRIPCION_DEL_PUESTO: null,
        NUMERO_DE_SOLICITUDES: null,
        ESCOLARIDAD: null,
        REQUISITOS_VACANTE: [],
        DEPARTAMENTO: null,
        FECHA_INICIO_INTERNSHIP: null,
        FECHA_FIN_INTERNSHIP: null,
        BENEFICIOS_OPORTUNIDADES_INTERNSHIP: null,

        NUEVO_REQUISITO: '',
        requisitos: [],
        departamentos: [],

        switch_PROGRAMA_DE_BECARIOS: false
    },
    computed: {
        fecha_minima() {
            return new Date().toISOString().split('T')[0];
        },
    },
    methods: {
        cerrar_modal() {
            $("#vue-modal-agregar-editar-vacante").modal('hide');
        },
        cambiar_estado() {
           // $('#inputs_programa_becarios').collapse(this.PROGRAMA_DE_BECARIOS ? 'show': 'hide');
           this.switch_PROGRAMA_DE_BECARIOS = !this.switch_PROGRAMA_DE_BECARIOS;
        },
        cambiar_tab(tab_activa) {
            this.tab_activa = tab_activa;
        },
        async obtener_requisitos() {
            const response = await axios.get(GLOBAL_APISERVER + "/private/nubira/talento/habilidades/");
            if (response.data.response === 'success') {
                this.requisitos = response.data.data.map(habilidad => {
                    if (habilidad.NOMBRE_HABILIDAD.startsWith("'") && habilidad.NOMBRE_HABILIDAD.endsWith("'")) {
                        habilidad.NOMBRE_HABILIDAD = habilidad.NOMBRE_HABILIDAD.slice(1, -1);
                    }
                    return habilidad;
                });
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
        },
        async obtener_departamentos() {
            const response = await axios.get(GLOBAL_APISERVER + "/private/nubira/talento/departamentos/");
            if (response.data.response === 'success') {
                this.departamentos = response.data.data;
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
        },
        agregar_requisito(habilidad_id) {
            if (this.REQUISITOS_VACANTE.includes(habilidad_id)) {
                const index = this.REQUISITOS_VACANTE.indexOf(habilidad_id);
                this.REQUISITOS_VACANTE.splice(index, 1);
            } else {
                this.REQUISITOS_VACANTE.push(habilidad_id);
            }
        },
        async agregar_nuevo_requisito() {
            const response = await axios.post(GLOBAL_APISERVER + "/private/nubira/talento/habilidades/", { NOMBRE_HABILIDAD: this.NUEVO_REQUISITO });
            if (response.data.response === 'success') {
                this.NUEVO_REQUISITO = '';
                this.requisitos.push(response.data.data);
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
        },
        submit_vacante() {
            if (this.modo_edicion) {
                this.actualizar_vacante();
            }
            else {
                this.guardar_vacante();
            }
        },
        async guardar_vacante() {

            const payload = {
                NOMBRE_PUESTO: this.NOMBRE_PUESTO,
                MODALIDAD: this.MODALIDAD,
                TIPO_DE_EMPLEO: this.TIPO_DE_EMPLEO,
                PROGRAMA_DE_BECARIOS: this.PROGRAMA_DE_BECARIOS,
                SALARIO_PUESTO: this.SALARIO_PUESTO,
                EXPERIENCIA: this.EXPERIENCIA,
                DESCRIPCION_DEL_PUESTO: this.DESCRIPCION_DEL_PUESTO,
                NUMERO_DE_SOLICITUDES: this.NUMERO_DE_SOLICITUDES,
                ESCOLARIDAD: this.ESCOLARIDAD,
                REQUISITOS_VACANTE: this.REQUISITOS_VACANTE,
                DEPARTAMENTO: this.DEPARTAMENTO,
                FECHA_INICIO_INTERNSHIP: this.FECHA_INICIO_INTERNSHIP,
                FECHA_FIN_INTERNSHIP: this.FECHA_FIN_INTERNSHIP,
                BENEFICIOS_OPORTUNIDADES_INTERNSHIP: this.BENEFICIOS_OPORTUNIDADES_INTERNSHIP,
            };
            const response = await axios.post(GLOBAL_APISERVER + "/private/nubira/talento/vacantes/", payload);
            if (response.data.response === 'success') {
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Vacante registrada correctamente",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        this.cerrar_modal();
                    }
                });
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }

            await appContent.get_total_resultados();
            await appContent.filtrar_vacantes_disponibles();

        },
        limpiar: function ()
        {
            this.NOMBRE_PUESTO = "";
            this.MODALIDAD = "";
            this.TIPO_DE_EMPLEO = "";
            this.PROGRAMA_DE_BECARIOS = false;
            this.SALARIO_PUESTO = "";
            this.EXPERIENCIA = "";
            this.DESCRIPCION_DEL_PUESTO = "";
            this.NUMERO_DE_SOLICITUDES = "";
            this.ESCOLARIDAD = "";
            this.REQUISITOS_VACANTE = "";
            this.DEPARTAMENTO = "";
            this.FECHA_INICIO_INTERNSHIP =  null;
            this.FECHA_FIN_INTERNSHIP = null;
            this.BENEFICIOS_OPORTUNIDADES_INTERNSHIP = null;
            this.switch_PROGRAMA_DE_BECARIOS = false;
        },
        async obtener_vacante_a_actualizar(id_vacante) {

            const response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/vacantes/${id_vacante}/`);
            if (response.data.response === 'success') {
                this.NOMBRE_PUESTO = response.data.data.NOMBRE_PUESTO;
                this.MODALIDAD = response.data.data.MODALIDAD;
                this.TIPO_DE_EMPLEO = response.data.data.TIPO_DE_EMPLEO ;
                this.PROGRAMA_DE_BECARIOS = response.data.data.PROGRAMA_DE_BECARIOS == 'Becario';
                this.SALARIO_PUESTO = response.data.data.SALARIO_PUESTO;
                this.EXPERIENCIA = response.data.data.EXPERIENCIA;
                this.DESCRIPCION_DEL_PUESTO = response.data.data.DESCRIPCION_DEL_PUESTO;
                this.NUMERO_DE_SOLICITUDES = response.data.data.NUMERO_DE_SOLICITUDES;
                this.ESCOLARIDAD = response.data.data.ESCOLARIDAD;
                this.REQUISITOS_VACANTE = response.data.data.REQUISITOS_VACANTE;
                this.DEPARTAMENTO = response.data.data.DEPARTAMENTO;
                this.FECHA_INICIO_INTERNSHIP = response.data.data.FECHA_INICIO_INTERNSHIP;
                this.FECHA_FIN_INTERNSHIP = response.data.data.FECHA_FIN_INTERNSHIP;
                this.BENEFICIOS_OPORTUNIDADES_INTERNSHIP = response.data.data.BENEFICIOS_OPORTUNIDADES_INTERNSHIP;
                this.switch_PROGRAMA_DE_BECARIOS = this.PROGRAMA_DE_BECARIOS;

            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
        },
        async actualizar_vacante() {
            const payload = {
                NOMBRE_PUESTO: this.NOMBRE_PUESTO,
                MODALIDAD: this.MODALIDAD,
                TIPO_DE_EMPLEO: this.TIPO_DE_EMPLEO,
                PROGRAMA_DE_BECARIOS: this.PROGRAMA_DE_BECARIOS,
                SALARIO_PUESTO: this.SALARIO_PUESTO,
                EXPERIENCIA: this.EXPERIENCIA,
                DESCRIPCION_DEL_PUESTO: this.DESCRIPCION_DEL_PUESTO,
                NUMERO_DE_SOLICITUDES: this.NUMERO_DE_SOLICITUDES,
                ESCOLARIDAD: this.ESCOLARIDAD,
                REQUISITOS_VACANTE: this.REQUISITOS_VACANTE,
                DEPARTAMENTO: this.DEPARTAMENTO,
                FECHA_INICIO_INTERNSHIP: this.FECHA_INICIO_INTERNSHIP,
                FECHA_FIN_INTERNSHIP: this.FECHA_FIN_INTERNSHIP,
                BENEFICIOS_OPORTUNIDADES_INTERNSHIP: this.BENEFICIOS_OPORTUNIDADES_INTERNSHIP,
            };
            const response = await axios.put(GLOBAL_APISERVER + `/private/nubira/talento/vacantes/${this.id_vacante_editar}/`, payload);
            if (response.data.response === 'success') {
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Vacante registrada correctamente",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        this.cerrar_modal();
                    }
                });
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
            this.modo_edicion = false;
        },
    },
});