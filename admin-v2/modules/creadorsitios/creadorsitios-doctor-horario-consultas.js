axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoDoctor: true,
        doctor: {},
        doctor_aux: {},
        horario_citas: [{DIAS: "", DE: "", A:"", COSTO_CONSULTA: 0}],
        url: ""
    },
    mounted: async function() {
        $("#clevercloud-loanding").hide();
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        if(id) {
            this.vistaNuevoDoctor = false;
            this.doctor.ID = id;
            await this.obtener_doctor();
        }
    },
    methods: {
        obtener_doctor: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/?doctor=' + this.doctor.ID)
                .then(response => {
                    if(response.data.response === "success") {
                        let doctor = {};
                        ['HORARIO_CITAS', 'NOMBRE', 'ID', 'SITIO', 'KEY'].forEach(prop => doctor[prop] = response.data.data[prop]);
                        this.doctor = { ...doctor };
                        this.doctor_aux.NOMBRE = this.doctor.NOMBRE;
                        this.horario_citas = doctor.HORARIO_CITAS ? JSON.parse(doctor.HORARIO_CITAS) : this.horario_citas;
                        this.$nextTick(() => {
                            $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
                        });
                        this.obtener_website();
                    };
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_website: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/website/sitio/')
                .then(response => {
                    if(response.data.response === "error") return;
                    let link = response.data.data.LINK_HOME + this.doctor.KEY + '/inicio/' + this.doctor.SITIO;
                    this.url = link;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_doctor: function(opcion) {
            let post_data = {
                ID: this.doctor.ID,
                HORARIO_CITAS: JSON.stringify(this.horario_citas),
            };
            axios
                .put(GLOBAL_APISERVER + '/private/creadorsitios/doctor/', post_data )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("¡Excelente!", "Datos de doctor actualizados", "success");
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        opciones: function(opcion) {
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_doctor(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=creadorsitios-doctor&menu=creadorsitios-doctor"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=creadorsitios-doctores&menu=creadorsitios-doctores"; }
            
        },
        agregar_horario_citas: function () {
            this.horario_citas.push({
                DIAS: "",
                DE: "",
                A:"",
                COSTO_CONSULTA: 0
            });
            this.$nextTick(() => {
                $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
            });
        },
        eliminar_horario_citas: function (index) {
            this.horario_citas.splice(index, 1);
        },
        init_txt_moneda: function () {
            this.$nextTick(() => {
                $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
            });
        }
    },
});