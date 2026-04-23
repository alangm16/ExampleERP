axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNoPreguntas: false,
        errors_inputs: [],
        nombre: "",
        id: "",
        preguntas: [],
        num_preguntas: "",
        pregunta_activa: [],
        evi: "",
        pregunta_a_agregar: {}, // agregar nuevo material
        selectEvidencia: false,
        selectorEvidencia: false,
        tipo_evidenciaFoto: "",
        tipo_evidenciaVideo: "",
        evidenciaFoto: "",
        evidenciaVideo: ""
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.obtener_servicio();
            this.carga_preguntas();
        }
    },
    methods: {
        obtener_servicio: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/servicio/?id=' + id
                )
            .then(response => {
                let servicio = response.data.data[0];
                this.nombre = servicio.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        carga_preguntas: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/checklist/?servicio=' + id)
                .then(response => {
                    let preguntas = response.data.data;
                    th.preguntas = preguntas;
                    if (preguntas) {
                        th.num_preguntas = preguntas.length;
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
                this.selectEvidencia = false;
            } else {
                this.pregunta_a_agregar.EVIDENCIA = 1;
                this.selectEvidencia = true;
            }
        },
        agregar_pregunta: function() {
            if(!this.pregunta_a_agregar.PREGUNTA) return toastr.error("Por favor escribe una pregunta");
            let tipoEvidencia = null;
            if(this.pregunta_a_agregar.EVIDENCIA == 1){
                if((!this.tipo_evidenciaFoto && !this.tipo_evidenciaVideo) || (this.tipo_evidenciaFoto == "" && this.tipo_evidenciaVideo == "")) return toastr.error("Selecciona un tipo de evidencia");
                if(this.tipo_evidenciaFoto == true && this.tipo_evidenciaVideo == true){
                    tipoEvidencia = 2;
                }else if(this.tipo_evidenciaFoto == true){
                    tipoEvidencia = 0;
                }else if(this.tipo_evidenciaVideo == true){
                    tipoEvidencia = 1;
                }
            }
            let post_data = {
                ID_SERVICIO: this.id,
                PREGUNTA: this.pregunta_a_agregar.PREGUNTA,
                EVIDENCIA: this.pregunta_a_agregar.EVIDENCIA,
                ORDEN: this.num_preguntas+1,
                TIPO_EVIDENCIA: tipoEvidencia
            }
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/pregunta_checklist/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        //console.log(response.data);
                        return toastr.error(response.data.message);  
                    } 
                    Swal.fire("Excelente!","Pregunta agregada", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_pregunta: function(orden_pregunta) {
            let tipoEvidencia = null;
            if(this.pregunta_activa.EVIDENCIA == 1){
                if((!this.evidenciaFoto && !this.evidenciaVideo) || (this.evidenciaFoto == "" && this.evidenciaVideo == "")) return toastr.error("Selecciona un tipo de evidencia");
                if(this.evidenciaFoto == true && this.evidenciaVideo == true){
                    tipoEvidencia = 2;
                }else if(this.evidenciaFoto == true){
                    tipoEvidencia = 0;
                }else if(this.evidenciaVideo == true){
                    tipoEvidencia = 1;
                }
            }            
            let num = orden_pregunta -1;
            let put_data = {
                ID: this.pregunta_activa.ID,
                ID_SERVICIO: this.id,
                PREGUNTA: $("#txtPreguntaA_"+num).text(),
                EVIDENCIA: this.pregunta_activa.EVIDENCIA,
                ORDEN: this.pregunta_activa.ORDEN,
                TIPO_EVIDENCIA: tipoEvidencia
            }            
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/pregunta_checklist/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Pregunta actualizada", "success").then(function(response){
                            location.reload();
                            }); 
                })
                .catch(error => {
                    console.log(error);
                })
        },
        cambiar_pregunta: function (orden_pregunta) {
            let th= this;
            let num = orden_pregunta -1;
            console.log("numero" + num);
            this.evidenciaFoto = false;
            this.evidenciaVideo = false;
            th.pregunta_activa = th.preguntas[num]; 
            console.log(th.pregunta_activa);
            if (th.pregunta_activa.EVIDENCIA > 0) {
                this.evi = 1;
                th.selectorEvidencia = true;
                if(th.pregunta_activa.TIPO_EVIDENCIA == 0){
                    th.evidenciaFoto = true;
                }else if (th.pregunta_activa.TIPO_EVIDENCIA == 1) {
                    th.evidenciaVideo = true;
                } else if (th.pregunta_activa.TIPO_EVIDENCIA == 2) {
                    th.evidenciaFoto = true;
                    th.evidenciaVideo = true;
                }
            } else {
                this.evi = 0;
                th.selectorEvidencia = false;
            }
            $( ".evidencia" ).click(function() {
                if (th.pregunta_activa.EVIDENCIA > 0) {
                    th.pregunta_activa.EVIDENCIA = 0;
                    th.selectorEvidencia = false;
                } else {
                    th.pregunta_activa.EVIDENCIA = 1;
                    th.selectorEvidencia = true;
                }                
            });
        },
        mover_pregunta: function(_pos, _pregunta) {
            axios
                .put(GLOBAL_APISERVER + '/private/vindgroup/mover_pregunta/?pos=' + _pos + '&pregunta=' + _pregunta)
                .then(response => {
                    if(response.data.response === "error") return;
                    Swal.fire("Movimiento realizado", "La pregunta fue movida", "success");
                    this.carga_preguntas(); 
                })
                .catch(error => {
                    console.log(error);
                });
        },
        validar_eliminar_pregunta: async function(id_pregunta){
            let th = this;
            console.log(id_pregunta);
           
            Swal.fire({
                title: '¿Estas seguro?',
                text: "Se eliminara la pregunta permanentemente",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_pregunta(id_pregunta);
                }
              })
        },
        eliminar_pregunta: async function(id_pregunta) {
            let th = this;
            await axios.delete(GLOBAL_APISERVER + '/private/vindgroup/pregunta-servicio/?pregunta=' + id_pregunta +
                '&id=' + this.id ) 
             .then(function(response) {
                if(response.data.response === "success") {
                    Swal.fire("Removida!", "La pregunta fue removida","success").then(function(response){
                            location.reload();
                            });     
                        }
                else {
                    Swal.fire('¡Algo salio mal!',"Por favor intentalo más tarde",'error');
                }
             })
             .catch(function(error){
                 console.log(error);
             });
        }
    },
});