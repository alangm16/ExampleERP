axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",

        id_vacante: 0,

        detalle_cargado: 0,

        busqueda:"",
        filtro: ""

    },
    mounted: function () {
        this.id_vacante = parseInt(global_id_vacante);
    },
    methods: {
        buscar: function() {
            console.log(this.busqueda);
            console.log(this.filtro);    
            app.obtenercandidatos(this.busqueda, this.filtro);
        },
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        id_vacante: 0,
        vacante: null, // Inicializar como null para indicar que aún no se ha cargado
        detalles: [],
        filtro: 2,
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        busqueda: "",
        lista_postulantes: [],
        fecha_salida: "",

        filtro_actual: 2,
        cargandoVacante: true, // Indicador de carga para la vacante
        totales_por_tab: {},

        // Estados Disponibles
        candidato_a_reactivar: null,
        nuevo_estado: null,
        estados_disponibles: {},

        // Mapeos dinámicos por pestaña
        seleccionados_por_tab: {}, 
        seleccionar_todos_por_tab: {},

        // POSTULANTES
        seleccionados: [],
        seleccionar_todos: false,

        // DESAFÍO
        seleccionados_desafio: [],
        seleccionar_todos_desafio: false,
        accion_masiva_en_progreso: false,
    },
    created() {
        this.actualizarFiltroDesdeURL();
    },
    mounted() {
        const params = new URLSearchParams(window.location.search);
        const id_vacante_URL = params.get("id");

        this.id_vacante = id_vacante_URL && !isNaN(parseInt(id_vacante_URL)) ? parseInt(id_vacante_URL) : 1;

        this.actualizarFiltroDesdeURL();
        this.get_vacante();
        this.obtener_totales_por_tab();
        this.cargar_estados_disponibles();
    },
    beforeDestroy() {
        window.removeEventListener('popstate', this.actualizarFiltroDesdeURL);
    },
    watch: {
        filtro_actual(newValue) {
            this.filtro = newValue;
            this.get_total_resultados();
            this.filtrar_detalles();
        }
    },
    computed: {
        // getter/setter para la selección actual (según filtro_actual)
        seleccionados_actuales: {
            get() {
                // si no existe la clave, crea array vacío para evitar errores
                if (!this.seleccionados_por_tab[this.filtro_actual]) {
                    this.$set(this.seleccionados_por_tab, this.filtro_actual, []);
                }
                return this.seleccionados_por_tab[this.filtro_actual];
            },
            set(val) {
                this.$set(this.seleccionados_por_tab, this.filtro_actual, val);
            }
        },

        seleccionar_todos_actual: {
            get() {
                if (this.seleccionar_todos_por_tab[this.filtro_actual] === undefined) {
                    this.$set(this.seleccionar_todos_por_tab, this.filtro_actual, false);
                }
                return this.seleccionar_todos_por_tab[this.filtro_actual];
            },
            set(val) {
                this.$set(this.seleccionar_todos_por_tab, this.filtro_actual, val);
            }
        }
    },
    methods: {
        // Metodos para reactivar 
        modal_reactivar_candidato(id, nombre) {
            appModalReactivar.candidato_a_reactivar = { id, nombre };
            appModalReactivar.nuevo_estado = 1; // valor por defecto
            appModalReactivar.estados_disponibles = this.estados_disponibles;
            $('#modal-reactivar-candidato').modal('show');
        },
        reactivar_candidato: async function() {
            if (!this.candidato_a_reactivar || !this.candidato_a_reactivar.id || !this.nuevo_estado) return;

            const payload = {
                ID: this.candidato_a_reactivar.id,
                NUEVO_STATUS: this.estados_disponibles[this.nuevo_estado]
            };

            bloquear_elemento('body', '#000000', 0.5, 'primary', 'Reactivando candidato');

            try {
                const response = await axios.put(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/reactivar/', payload);

                if (response.data.response === "success") {
                    toastr.success(response.data.message, response.data.title);
                    
                    // Actualiza la tabla localmente
                    const candidato = this.detalles.find(c => c.ID === this.candidato_a_reactivar.id);
                    if (candidato) candidato.STATUS_CANDIDATO = this.estados_disponibles[this.nuevo_estado];

                    this.obtener_totales_por_tab();
                    this.cambiar_cantidad_registros();
                } else {
                    toastr.error(response.data.message, response.data.title);
                }
            } catch (error) {
                console.error(error);
                toastr.error("Ocurrió un error al reactivar el candidato.");
            }

            $('#modal-reactivar-candidato').modal('hide');
            desbloquear_elemento('body');
        },
        // Método para obtener estados disponibles
        cargar_estados_disponibles: async function() {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/status_candidatos/');
                console.log("Respuesta completa:", response);
                if (response.data.response === "success") {
                    const estadosNoArchivados = response.data.data;
                    // Mapear a un objeto { ID: NOMBRE }
                    this.estados_disponibles = {};
                    estadosNoArchivados.forEach(e => {
                        this.estados_disponibles[e.ID] = e.NOMBRE;
                    });
                } else {
                    console.error("Error al cargar estados:", response.data.message);
                }
            } catch (error) {
                console.error("Error al obtener estados:", error);
            }
        },
        establecer_filtro(filtro) {
            if (this.filtro_actual !== filtro) {
                this.filtro_actual = filtro;

                const params = new URLSearchParams(window.location.search);
                params.set("filtro", filtro);
                window.history.pushState({}, "", `${window.location.pathname}?${params.toString()}`);
            }
        },
        actualizarFiltroDesdeURL() {
            const params = new URLSearchParams(window.location.search);
            const filtroURL = params.get("filtro");

            if (filtroURL && !isNaN(parseInt(filtroURL))) {
                this.filtro_actual = parseInt(filtroURL);
            }

            this.get_total_resultados();
            this.filtrar_detalles();
        },   
                
        get_vacante: async function () {
            this.cargandoVacante = true; // Mostrar indicador de carga

            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/vacante_by_id/?id=' + this.id_vacante);

                this.cargandoVacante = false; // Ocultar indicador de carga

                if (response.data.response === "success") {
                    this.vacante = response.data.data[0];

                    Vue.set(appSearch, "detalle_cargado", this.vacante.DETALLE_CARGADO);

                    if (this.vacante.DETALLES) {
                        this.vacante.DETALLES.forEach((detalle, index) => {
                            Vue.set(this.vacante.DETALLES, index, { ...detalle });
                        });
                    }

                    this.$forceUpdate();
                } else {
                    const error = response.data;
                    Swal.fire({
                        title: error.title,
                        html: error.message,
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
            } catch (error) {
                console.error("Error al obtener la vacante:", error);
                this.cargandoVacante = false; // Ocultar indicador de carga
                // Mostrar mensaje de error genérico al usuario
                Swal.fire({
                    title: "Error",
                    text: "Ha ocurrido un error al cargar la vacante. Por favor, inténtalo de nuevo más tarde.",
                    icon: "error",
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                });
            }
        },
              

        get_total_resultados: async function() {
    
            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_by_id/?id=${this.id_vacante}&filtro=${this.filtro}`);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },
    
        obtener_totales_por_tab: async function(busqueda = "") { 
            let filtros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11];
            let totales = {};

            let queryBusqueda = busqueda ? `&busqueda=${busqueda}` : '';

            let promesas = filtros.map(async (filtro) => {
                let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_by_id/?id=${this.id_vacante}&filtro=${filtro}${queryBusqueda}`);
                return { filtro: filtro, total: parseInt(response.data.total) || 0 };
            });

            let resultados = await Promise.all(promesas);

            resultados.forEach(res => {
                totales[res.filtro] = res.total;
            });

            this.totales_por_tab = totales;
        },

        get_all_detalles: async function () {

            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_by_id/?id=${this.id_vacante}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.detalles = response.data.data;        

        },

        filtrar_detalles: async function () {

            let response;

            if (this.filtro != null && this.filtro != 0) 
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_by_id/?id=${this.id_vacante}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&filtro=${this.filtro}`);
            }
            else 
            {
                response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/detalles_by_id/?id=${this.id_vacante}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            }

            this.detalles = response.data.data;

        },
        

        mover_pagina: async function (pagina) {
            this.pagina_actual = pagina;
            await this.filtrar_detalles();
        },

        ir_inicio: async function () {
            this.pagina_actual = 1;
        },

        postulante_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;            
            let data = {ID: _id};                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/postulante/?ID='+_id, data);
        
            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>¡Ha pasado a la etapa de postulantes!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        console.log('El usuario ha confirmado');
                        if (response.data.response == "success") {
                            Swal.close(); 
                        }
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]
                  
        },

        rechazar_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas rechazar este candidato?",
                html: "Esta acción no se puede deshacer y al candidato con ID: <strong>" + _id + "</strong> y NOMBRE: <strong> " + _nombre_vacante + "</strong> se moverá a rechazados.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, mover a rechazados"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };                    


                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/rechazar/?ID='+_id, data);
                    
                    if (response.data.response == "success") {
                        Swal.fire({
                            html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>Ha sido rechazado correctamente`,
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                console.log('El usuario ha confirmado');
                                if (response.data.response == "success") {
                                    Swal.close(); 
                                }
                            }
                        });
                    }
                    th.obtener_totales_por_tab();
                    th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]

                }
            });
        },
        
        desafio_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;            
            let data = {ID: _id};                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/desafio/?ID='+_id, data);
            
            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>¡Ha pasado a la etapa de desafío!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        console.log('El usuario ha confirmado');
                        if (response.data.response == "success") {
                            Swal.close(); 
                        }
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]
 
        },
        
        video_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;            
            let data = {ID: _id};                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/video/?ID='+_id, data);
            
            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>¡Ha pasado a la etapa de video recibido!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        console.log('El usuario ha confirmado');
                        if (response.data.response == "success") {
                            Swal.close(); 
                        }
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]
              
        },

        entrevista_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;            
            let data = {ID: _id};                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/entrevista/?ID='+_id, data);
            
            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>¡Ha pasado a la etapa de entrevista agendada!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        console.log('El usuario ha confirmado');
                        if (response.data.response == "success") {
                            Swal.close(); 
                        }
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]

        },
        
        //Metodo para el candidato que aceptó el on-boarding
        aceptar_candidato: async function(_id, _nombre_candidato){
            let th = this;
            let data = {ID: _id};
            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/aceptado/?ID='+_id, data);

            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_candidato +`</span><br><br>¡Ha sido Aceptado!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        Swal.close();
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros();
        },

        
        
        pendiente_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;            
            let data = {ID: _id};                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/pendiente/?ID='+_id, data);
            
            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_vacante +`</span><br><br>¡Ha pasado a la etapa de pendiente de aceptar!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        console.log('El usuario ha confirmado');
                        if (response.data.response == "success") {
                            Swal.close(); 
                        }
                    }
                });
            }
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros(); //Actualiza la tabla después de registrar [NO BORRAR LINEA]
                  
        },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.filtrar_detalles();
        },           
        
        show_modal_editar: function () {            
            appModalEditarVacante.experiencia = this.vacante.EXPERIENCIA;
            appModalEditarVacante.escolaridad = this.vacante.ESCOLARIDAD;
            appModalEditarVacante.sueldo = this.vacante.SUELDO;
            appModalEditarVacante.modalidad = this.vacante.MODALIDAD;

            $("#modal-editar-vacante").modal('show');
        },

        revisar_solicitud: function(_id_candidato)
        {
            $("#id_vacante_candidato").val(_id_candidato);            
            $('#form-cargar-detalle-candidato').attr("action", "./?view=nubira_talento-vista-individual-candidato");
            document.querySelector('#form-cargar-detalle-candidato').submit();
        },
        obtenercandidatos: async function (busqueda, filtro) {
            console.log("Buscando:", busqueda);
            
            this.obtener_totales_por_tab(busqueda);

            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/busqueda_candidato/`, {
                    params: {
                        buscarPos: busqueda,
                        pagina: this.pagina_actual,
                        registros_pagina: this.cantidad_registros_elegida,
                        id_vacante: this.id_vacante,
                        estatus: this.filtro
                    }
                });

                if (response.data.response === 'success') {
                    this.detalles = response.data.data;
                    this.total_de_registros = response.data.total;
                    this.total_de_paginas = Math.ceil(this.total_de_registros / this.cantidad_registros_elegida);
                    appSearch.total_de_resultados = this.total_de_registros; 
                }
            } catch (error) {
                console.error("Error en búsqueda:", error);
            }
        },

        generar_ambiente_fechas: async function (_id, _nombre_vacante, _fecha_ingreso) {
            console.log("Enviando datos de colaborador:", _id);

            try {
                // Función para calcular la fecha de salida (la dejamos en el frontend)
                function calcularFechaSalida(fechaIngreso) {
                    let [year, month, day] = fechaIngreso.split('-').map(Number);
                    let date = new Date(year, month - 1, day);
                    date.setMonth(date.getMonth() + 6);
                    
                    // Ajustar si cae en fin de semana
                    if (date.getDay() === 6) { // Sábado
                        date.setDate(date.getDate() + 2);
                    } else if (date.getDay() === 0) { // Domingo
                        date.setDate(date.getDate() + 1);
                    }
                    return date.toISOString().split('T')[0];
                }

                let fecha_salida = calcularFechaSalida(_fecha_ingreso);

                let dataPost = {
                    ID_CANDIDATO: _id,
                    FECHA_INGRESO: _fecha_ingreso,
                    FECHA_SALIDA: fecha_salida,
                    
                };

                
                const postResponse = await axios.post(GLOBAL_APISERVER + '/private/nubira/talento/colaborador_nuevo/', dataPost);

                console.log("Respuesta del POST:", postResponse.data);
            
            } catch (error) {
                console.error("Error al registrar/actualizar colaborador:", error);
            }
        },
          
        modal_fecha: async function(_id, _nombre_vacante)
        {
              let th = this;
  
              Swal.fire({
                  title: "Debe elegir la fecha de ingreso al programa para:",
                  html: `
                      Candidato(a): <br><span style="font-size: 24px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">${_nombre_vacante}</span></em><br><br>
                      <div>
                      <input type="date" id="fecha_ingreso" class="swal2-input" style="font-size: 14px; height: 30px; width: 200px; padding: 20px 20px;" />
                      </div>
                  `,
                  icon: "question",
                  showCancelButton: true,
                  confirmButtonText: "Guardar",
                  cancelButtonText: "Cancelar",
                  reverseButtons: true,
                  preConfirm: () => {
                      // Obtener el valor de la fecha seleccionada al intentar confirmar
                      const fechaSeleccionada = document.getElementById('fecha_ingreso').value;
                      if (!fechaSeleccionada) {
                          Swal.showValidationMessage('¡Necesitas elegir una fecha!');
                          Swal.c
                          return false; // No permite la acción hasta que se seleccione una fecha
                      }
                      return fechaSeleccionada;  // Retorna la fecha seleccionada si todo está bien
                  }
              }).then(async (result) => {
                  if (result.isConfirmed) {
                      const fechaSeleccionada = result.value;
                      console.log('Fecha seleccionada:', fechaSeleccionada);            
          
                      this.generar_ambiente_fechas(_id, _nombre_vacante, fechaSeleccionada);
                      this.onboarding_candidato(_id,_nombre_vacante);
                  }
              });
        },
        onboarding_candidato: async function(_id, _nombre_candidato){
        
            let th = this;
            let data = {ID: _id};

            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/onboarding/?ID='+_id, data);

            if (response.data.response == "success") {
                Swal.fire({
                    html: `Candidato(a): <br><span style="font-size: 18px; font-weight: bold; color:rgb(3, 15, 27); font-style: normal;">`+_nombre_candidato +`</span><br><br>¡Ha pasado a la etapa de On-Boarding!`,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        Swal.close();
                    }
                });
            }
            // Actualizamos la vista para que el cambio se refleje
            th.obtener_totales_por_tab();
            th.cambiar_cantidad_registros();
        },

        // --- Métodos de selección múltiple --- //

        toggle_seleccionar_todos() {
            if (this.seleccionar_todos_actual) {
                // marcar todos los IDs visibles en la pestaña actual
                this.seleccionados_actuales = this.detalles.map(item => item.ID);
            } else {
                // desmarcar todos
                this.seleccionados_actuales = [];
            }
        },
        async accion_masiva(tipo_accion) {
            if (!this.seleccionados_actuales || this.seleccionados_actuales.length === 0) {
                toastr.warning("No hay candidatos seleccionados");
                return;
            }

            const seleccionados_detalle = this.detalles.filter(c => this.seleccionados_actuales.includes(c.ID));
            const lista_candidatos_html = seleccionados_detalle
                .map(c => `<li style="text-align:left; margin-left:20px;">${c.NOMBRE}</li>`)
                .join("");

            // Manejo especial para onboarding
            if (tipo_accion === "onboarding") {
                try {
                    // Mostrar modal para elegir la fecha
                    const fecha_global = await this.modal_fecha_masiva(seleccionados_detalle);
                    if (!fecha_global) return;

                    // Mostrar pantalla de carga
                    Swal.fire({
                        title: "Procesando candidatos...",
                        html: "Por favor espera mientras se realiza el On-Boarding de los candidatos seleccionados.",
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    this.accion_masiva_en_progreso = true;
                    let exitos = 0;
                    let errores = 0;
                    const nombres_exitos = [];

                    for (const c of seleccionados_detalle) {
                        try {
                            await this.generar_ambiente_fechas(c.ID, c.NOMBRE, fecha_global);
                            await this.onboarding_candidato_sin_notificacion(c.ID, c.NOMBRE);
                            exitos++;
                            nombres_exitos.push(c.NOMBRE);
                        } catch (err) {
                            errores++;
                            console.error(err);
                        }
                    }

                    Swal.close(); // Cerrar la pantalla de carga

                    this.accion_masiva_en_progreso = false;
                    this.seleccionados_actuales = [];
                    this.seleccionar_todos_actual = false;

                    await this.obtener_totales_por_tab();
                    await this.cambiar_cantidad_registros();

                    // Mostrar notificación final
                    Swal.fire({
                        html: errores === 0
                            ? `<p>Los siguientes candidatos han pasado a la etapa de On-Boarding con la misma fecha de ingreso:</p>
                            <ul style="list-style-type:disc; max-height:200px; overflow-y:auto;">
                                ${nombres_exitos.map(n => `<li style="text-align:left; margin-left:20px;">${n}</li>`).join("")}
                            </ul>`
                            : `<p>Algunos candidatos no pudieron ser actualizados correctamente.</p>`,
                        icon: errores > 0 ? "warning" : "success",
                        confirmButtonText: "OK"
                    });
                } catch (err) {
                    console.error(err);
                    Swal.close();
                    this.accion_masiva_en_progreso = false;
                }

                return;
            }

            // Resto de acciones masivas
            let nombre_accion = "";
            let endpoint = "";
            let texto_confirmacion = "";

            switch (tipo_accion) {
                case "rechazar":
                    nombre_accion = "Rechazar candidatos";
                    endpoint = "/private/nubira/talento/vacantes/rechazar/?ID=";
                    texto_confirmacion = "¿Deseas rechazar a los siguientes candidatos?";
                    break;
                case "desafio":
                    nombre_accion = "Mover a Desafío";
                    endpoint = "/private/nubira/talento/vacantes/desafio/?ID=";
                    texto_confirmacion = "¿Deseas mover a Desafío a los siguientes candidatos?";
                    break;
                case "entrevista":
                    nombre_accion = "Mover a Entrevista";
                    endpoint = "/private/nubira/talento/vacantes/entrevista/?ID=";
                    texto_confirmacion = "¿Deseas mover a Entrevista a los siguientes candidatos?";
                    break;
                case "postulantes":
                    nombre_accion = "Mover a Postulantes";
                    endpoint = "/private/nubira/talento/vacantes/postulante/?ID=";
                    texto_confirmacion = "¿Deseas mover a Postulantes a los siguientes candidatos?";
                    break;
                case "video":
                    nombre_accion = "Mover a Video";
                    endpoint = "/private/nubira/talento/vacantes/video/?ID=";
                    texto_confirmacion = "¿Deseas mover a Video a los siguientes candidatos?";
                    break;
                case "pendiente":
                    nombre_accion = "Mover a Pendiente";
                    endpoint = "/private/nubira/talento/vacantes/pendiente/?ID=";
                    texto_confirmacion = "¿Deseas mover a Pendiente a los siguientes candidatos?";
                    break;
                case "aceptado":
                    nombre_accion = "Mover a Aceptados";
                    endpoint = "/private/nubira/talento/vacantes/aceptado/?ID=";
                    texto_confirmacion = "¿Deseas mover a Aceptados a los siguientes candidatos?";
                    break;
                default:
                    toastr.error("Acción masiva no válida");
                    return;
            }

            const confirmacion = await Swal.fire({
                title: nombre_accion,
                html: `<p>${texto_confirmacion}</p><ul style="list-style-type:disc; max-height:200px; overflow-y:auto;">${lista_candidatos_html}</ul>`,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, continuar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#aaa",
                reverseButtons: true
            });
            if (!confirmacion.isConfirmed) return;

            this.accion_masiva_en_progreso = true;
            let exitos = 0;
            let errores = 0;
            const nombres_exitos = [];

            for (const candidato of seleccionados_detalle) {
                try {
                    const response = await axios.delete(GLOBAL_APISERVER + endpoint + candidato.ID);
                    if (response.data.response === "success") {
                        exitos++;
                        nombres_exitos.push(candidato.NOMBRE);
                    } else errores++;
                } catch (err) {
                    errores++;
                    console.error(err);
                }
            }

            this.accion_masiva_en_progreso = false;
            this.seleccionados_actuales = [];
            this.seleccionar_todos_actual = false;

            await this.obtener_totales_por_tab();
            await this.cambiar_cantidad_registros();

            Swal.fire({
                html: errores === 0
                    ? `<p>Los siguientes candidatos fueron actualizados correctamente:</p>
                    <ul style="list-style-type:disc; max-height:200px; overflow-y:auto;">
                        ${nombres_exitos.map(n => `<li style="text-align:left; margin-left:20px;">${n}</li>`).join("")}
                    </ul>`
                    : `<p>Algunos candidatos no pudieron ser actualizados correctamente.</p>`,
                icon: errores > 0 ? "warning" : "success",
                confirmButtonText: "OK"
            });
        },
        // Modal fecha masiva
        async modal_fecha_masiva(candidatos) {
            const nombres = candidatos.map(c => `<li style="text-align:left; margin-left:20px;">${c.NOMBRE}</li>`).join("");
            const result = await Swal.fire({
                title: "Selecciona la fecha de ingreso para todos los candidatos",
                html: `
                    <p>Esta fecha se aplicará a los siguientes candidatos:</p>
                    <ul style="max-height:200px; overflow-y:auto;">${nombres}</ul>
                    <input type="date" id="fecha_global" class="swal2-input" />
                `,
                showCancelButton: true,
                confirmButtonText: "Guardar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
                preConfirm: () => {
                    const val = document.getElementById("fecha_global").value;
                    if (!val) Swal.showValidationMessage("¡Necesitas elegir una fecha!");
                    return val;
                }
            });

            if (!result.isConfirmed) throw "cancelado";
            return result.value;
        },

        // Onboarding sin notificación individual
        async onboarding_candidato_sin_notificacion(_id, _nombre_candidato) {
            let data = {ID: _id};
            await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/onboarding/?ID=' + _id, data);
            await this.obtener_totales_por_tab();
            await this.cambiar_cantidad_registros();
        },
    }
});

var appModalEditarVacante = new Vue({
    el: '#modal-editar-vacante',
    data: {
        experiencia: "",
        escolaridad: "",
        sueldo: "",
        modalidad: "",        
    },
    mounted: async function(){       
    },
    methods: {        

        editar: async function()
        {
            let th = this;

            let send_data = 
            {
                ID: appSearch.id_vacante,
                EXPERIENCIA: th.experiencia,
                ESCOLARIDAD: th.escolaridad,
                SUELDO: th.sueldo,
                MODALIDAD: th.modalidad,
            }        

            axios.put(GLOBAL_APISERVER + '/private/nubira/talento/vacante/actualizar/', send_data
                ).then(function(response) {
                    if(response.data.response === "success")
                    {                       
                        Swal.fire({
                            title: "¡Excelente!",
                            text: response.data.message,
                            icon: "success",
                            comfirmButtonText: "Aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#modal-editar-vacante").modal('hide');
                                app.get_vacante();
                            }
                        })
                    }
                    else
                    {                        
                        global_crear_swalfire_sin_accion(response.data.message, response.data.error, response.data.response, "Aceptar");
                    }
                })
                .catch(function(error)
                {
                    //console.log(error);
                }
            );                         
        },        
    },
});

var appModalReactivar = new Vue({
    el: '#modal-reactivar-candidato',
    data: {
        candidato_a_reactivar: {},
        nuevo_estado: 1,
        estados_disponibles: {}
    },
    methods: {
        reactivar_candidato: async function() {
            if (!this.candidato_a_reactivar || !this.candidato_a_reactivar.id || !this.nuevo_estado) return;

            // Estado destino
            const estadoDestino = this.estados_disponibles[this.nuevo_estado];

            Swal.fire({
                title: "¿Estás seguro que deseas reactivar este candidato?",
                html: `El candidato con ID: <strong>${this.candidato_a_reactivar.id}</strong> y NOMBRE: 
                    <strong>${this.candidato_a_reactivar.nombre}</strong> será movido al estado: 
                    <strong>${estadoDestino}</strong>.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, reactivar candidato",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if (result.value) {
                    const payload = {
                        ID: this.candidato_a_reactivar.id,
                        ID_STATUS_CANDIDATO: this.nuevo_estado
                    };

                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Reactivando candidato');

                    try {
                        const response = await axios.put(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/reactivar/', payload);

                        if (response.data.response === "success") {
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false
                            });

                            // Actualiza la tabla en el app principal
                            const candidato = app.detalles.find(c => c.ID === this.candidato_a_reactivar.id);
                            if (candidato) candidato.STATUS_CANDIDATO = estadoDestino;

                            app.obtener_totales_por_tab();
                            app.cambiar_cantidad_registros();
                        } else {
                            Swal.fire({
                                title: response.data.title || "Error",
                                html: response.data.message || "Ocurrió un error al reactivar el candidato.",
                                icon: "error",
                                confirmButtonText: "Aceptar"
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire({
                            title: "Error",
                            text: "No se pudo conectar con el servidor. Por favor, inténtalo de nuevo más tarde.",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }

                    $('#modal-reactivar-candidato').modal('hide');
                    desbloquear_elemento('body');
                }
            });
        }
    }
});