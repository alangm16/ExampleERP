axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        vistaNoPreguntas: false,
        errors_inputs: [],
        nombre: "",
        id: "",
        preguntas: [],
        num_preguntas: "",
        pregunta_activa: [],
        pregunta_a_agregar: {}, // agregar nuevo material
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            this.carga_preguntas();
        }

        $( ".evidencia" ).click(function() {
            if (th.pregunta_activa.EVIDENCIA > 0) {
                th.pregunta_activa.EVIDENCIA = 0;
            } else {
                th.pregunta_activa.EVIDENCIA = 1;
            }
            console.log(th.pregunta_activa);
        });
    },
    methods: {
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.nombre = proyecto.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        carga_preguntas: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/preguntas_in_project/?proyecto=' + id)
                .then(response => {
                    let preguntas = response.data.data;
                    th.preguntas = preguntas;
                    if (preguntas) {
                        th.num_preguntas = preguntas.length;
                        th.pregunta_activa = preguntas[0];
                    } else {
                        th.num_preguntas = 0;
                        th.vistaNoPreguntas = true;
                    }
                    th.pregunta_a_agregar.EVIDENCIA = 0;
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        requiere_evidencia: function() {
            if (this.pregunta_a_agregar.EVIDENCIA > 0) {
                this.pregunta_a_agregar.EVIDENCIA = 0;
            } else {
                this.pregunta_a_agregar.EVIDENCIA = 1;
            }
        },
        agregar_pregunta: function() {
            if(!this.pregunta_a_agregar.PREGUNTA) return toastr.error("Por favor escribe una pregunta");
            let post_data = {
                ID_PROYECTO: this.id,
                PREGUNTA: this.pregunta_a_agregar.PREGUNTA,
                EVIDENCIA: this.pregunta_a_agregar.EVIDENCIA,
                ORDEN: this.num_preguntas+1
            }
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/pregunta/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        console.log(response.data);
                        return toastr.error(response.data.message);  
                    } 
                    Swal.fire("Excelente!","Pregunta agregada al proyecto", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_pregunta: function() {
            let put_data = {
                ID: this.pregunta_activa.ID,
                ID_PROYECTO: this.id,
                PREGUNTA: $("#txtPreguntaA").val(),
                EVIDENCIA: this.pregunta_activa.EVIDENCIA,
                ORDEN: this.pregunta_activa.ORDEN
            }
            console.log(put_data);
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/pregunta/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Pregunta actualizada", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        remover_actividad: function(id_act) {
            axios
                .delete(GLOBAL_APISERVER + '/private/vindgroup/actividad_in_project/?actividad=' + id + "&actividad=" + id_act)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Removida!", "La actividad fue removida", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        cambiar_pregunta: function (orden_pregunta) {
            let th= this;
            th.pregunta_activa = th.preguntas[orden_pregunta-1]; 
            if (th.pregunta_activa.EVIDENCIA > 0) {
                $("#label_checkbox_evidencia").html('Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" checked type="checkbox" name="checkboxes3_1"><span></span>');
            } else {
                $("#label_checkbox_evidencia").html('Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" type="checkbox" name="checkboxes3_1"><span></span>');
            }
        },
    },
});