axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNoActividades: false,
        errors_inputs: [],
        nombre: "",
        id: "",
        actividades: [],
        num_actividades: "",
        actividad_activa: [],
        evi: "",
        actividad_a_agregar: {}, // agregar nuevo material
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.obtener_servicio();
            this.carga_actividades();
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
        carga_actividades: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades/?servicio=' + id)
                .then(response => {
                    let actividades = response.data.data;
                    th.actividades = actividades;
                    if (actividades) {
                        th.num_actividades = actividades.length;
                    } else {
                        th.num_actividades = 0;
                        th.vistaNoActividades = true;
                    }
                    th.actividad_a_agregar.EVIDENCIA = 0;
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        requiere_evidencia: function() {
            if (this.actividad_a_agregar.EVIDENCIA > 0) {
                this.actividad_a_agregar.EVIDENCIA = 0;
            } else {
                this.actividad_a_agregar.EVIDENCIA = 1;
            }
        },
        agregar_actividad: function() {
            if(!this.actividad_a_agregar.ACTIVIDAD) return toastr.error("Por favor escribe una actividad");
            let post_data = {
                ID_SERVICIO: this.id,
                ACTIVIDAD: this.actividad_a_agregar.ACTIVIDAD,
                EVIDENCIA: this.actividad_a_agregar.EVIDENCIA,
                ORDEN: this.num_actividades+1
            }
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/actividad_servicio/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        console.log(response.data);
                        return toastr.error(response.data.message);  
                    } 
                    Swal.fire("Excelente!","Actividad agregada", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_actividad: function(orden_actividad) {
            let num = orden_actividad -1;
            let put_data = {
                ID: this.actividad_activa.ID,
                ID_SERVICIO: this.id,
                ACTIVIDAD: $("#txtActividad_" + num).text(),
                EVIDENCIA: this.actividad_activa.EVIDENCIA,
                ORDEN: this.actividad_activa.ORDEN
            }
            console.log(put_data);
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/actividad_servicio/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Actividad actualizada", "success").then(function(response){
                            location.reload();
                            }); 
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
        cambiar_actividad: function (orden_actividad) {
            let th= this;
            th.actividad_activa = th.actividades[orden_actividad-1]; 
            if (th.actividad_activa.EVIDENCIA > 0) {
                this.evi = 1;
            } else {
                this.evi = 0;
            }
            $( ".evidencia" ).click(function() {
                if (th.actividad_activa.EVIDENCIA > 0) {
                    th.actividad_activa.EVIDENCIA = 0;
                } else {
                    th.actividad_activa.EVIDENCIA = 1;
                }
                console.log(th.actividad_activa);
            });
        },
        mover_actividad: function(_pos, _actividad) {
            axios
                .put(GLOBAL_APISERVER + '/private/vindgroup/mover_actividad/?pos=' + _pos + '&actividad=' + _actividad)
                .then(response => {
                    if(response.data.response === "error") return;
                    Swal.fire("Movimiento realizado", "La actividad fue movida", "success");
                    this.carga_actividades(); 
                })
                .catch(error => {
                    console.log(error);
                });
        },
        validar_eliminar_actividad: async function(id_actividad){
            let th = this;
            console.log(id_actividad);
           
            Swal.fire({
                title: '¿Estas seguro?',
                text: "Se eliminara la actividad permanentemente",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_actividad(id_actividad);
                }
              })
        },
        eliminar_actividad: async function(id_actividad) {
            let th = this;
            await axios.delete(GLOBAL_APISERVER + '/private/vindgroup/actividad-servicio/?actividad=' + id_actividad +
                '&id=' + this.id ) 
             .then(function(response) {
                if(response.data.response === "success") {
                    Swal.fire("Removida!", "La actividad fue removida","success").then(function(response){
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