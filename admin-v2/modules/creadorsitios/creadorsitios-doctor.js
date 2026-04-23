axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoDoctor: true,
        doctor: {},
        doctor_aux: {},
        plugins: { SOBRE_EL_DOCTOR: "", ENFERMEDADES_TRATADAS: "" },
        templates: [],
        button_quitar_foto_doctor: false,
        button_quitar_logo: false,
        url: ""
    },
    mounted: function() {
        $("#clevercloud-loanding").hide();
        BalloonEditor
            .create( document.querySelector( '#textarea_sobre_mi' ) )
            .then(editor => {
                this.plugins.SOBRE_EL_DOCTOR = editor;
            })
            .catch(error => {
                console.error(error);
            });
        
        var tag_control = document.querySelector('#input_enfermedades');
        this.plugins.ENFERMEDADES_TRATADAS = new Tagify(tag_control);

        let th = this;
        this.doctor.ID_TEMPLATE = null;
        if(id) {
            this.vistaNuevoDoctor = false;
            this.doctor.ID = id;
            this.obtener_doctor();
        } else {
            th.doctor.COLOR_HEADER = "#29E09A";
            th.doctor.COLOR_PAGE = "#29E09A";
        }
        this.obtener_templates();
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        let foto_doctor = new KTImageInput('foto_doctor');
        foto_doctor.on('change', function(imageInput) {
             $("#image-wrapper-foto-doctor").css("background-position", `center`);
        });
        let logo = new KTImageInput('foto_logo');
        foto_doctor.on('change', function(imageInput) {
             $("#image-wrapper-logo").css("background-position", `center`);
        });
    },
    watch: {
        'doctor.SITIO' (n, o) {
            if (this.doctor.SITIO) {
                this.doctor.SITIO = n.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'')
            }
        },
        // 'doctor.DOMINIO' (n, o) {
        //     if (this.doctor.DOMINIO) {
        //       this.doctor.DOMINIO = n.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'')
        //     }
        // }
    },
    methods: {
        obtener_doctor: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctor/?doctor=' + this.doctor.ID)
                .then(response => {
                    if(response.data.response === "success") {
                        let doctor = {};
                        [
                            'ID',
                            'ID_TEMPLATE',
                            'SITIO',
                            'DOMINIO',
                            'NOMBRE',
                            'FOTO_DOCTOR',
                            'LOGO_SITIO',
                            'SLOGAN_FOOTER',
                            'ESPECIALIDAD',
                            'CEDULA_PROFESIONAL',
                            'NOMBRE_ENFERMEDADES',
                            'ENFERMEDADES_TRATADAS',
                            'COSTO_CONSULTA',
                            'UBICACION_CONSULTORIO',
                            'UBICACION_IFRAME',
                            "CENTRO_MEDICO",
                            'NUMERO_CONSULTORIO',
                            'EMAIL',
                            'TELEFONO',
                            'WHATSAPP',
                            'ASEGURADORAS_RECIBIDAS',
                            'SOBRE_EL_DOCTOR',
                            'FORMACION',
                            'COLOR_HEADER',
                            'COLOR_PAGE',
                            'KEY'
                        ]
                        .forEach(prop => doctor[prop] = response.data.data[prop]);
                        this.doctor = { ...doctor };
                        this.doctor_aux.NOMBRE = this.doctor.NOMBRE;
                        this.plugins.SOBRE_EL_DOCTOR.setData( doctor.SOBRE_EL_DOCTOR ? doctor.SOBRE_EL_DOCTOR : "" );
                        this.plugins.ENFERMEDADES_TRATADAS.addTags(doctor.ENFERMEDADES_TRATADAS.split(","));
                        // IMAGENES
                        if(this.doctor.FOTO_DOCTOR) {
                            $("#image-wrapper-foto-doctor").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.doctor.FOTO_DOCTOR}')`)
                                                           .css("background-position", `center`);
                        }
                        if(this.doctor.LOGO_SITIO) {
                            $("#image-wrapper-logo").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.doctor.LOGO_SITIO}')`)
                                                           .css("background-position", `center`);
                        }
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
        obtener_templates: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/templates/')
                .then(response => {
                    let { data: templates = [] } = response.data;
                    this.templates = templates;
                    if(this.vistaNuevoDoctor && this.templates.length === 1) this.doctor.ID_TEMPLATE = this.templates[0].ID;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_doctor: async function(opcion) {
            if(this.button_quitar_foto_doctor && document.querySelector('[name="foto_doctor"]').files.length === 0){
                this.doctor.FOTO_DOCTOR = null;
            }else{
                await this.subir_imagen("foto_doctor", 'FOTO_DOCTOR');
            }
            if(this.button_quitar_logo && document.querySelector('[name="foto_logo"]').files.length === 0){
                this.doctor.LOGO_SITIO = null;
            }else{
                await this.subir_imagen("foto_logo", 'LOGO_SITIO');
            }
            let post_data = {
                ID_TEMPLATE: this.doctor.ID_TEMPLATE,
                SITIO: this.doctor.SITIO,
                DOMINIO: this.doctor.DOMINIO,
                NOMBRE: this.doctor.NOMBRE,
                FOTO_DOCTOR: this.doctor.FOTO_DOCTOR,
                LOGO_SITIO: this.doctor.LOGO_SITIO,
                SLOGAN_FOOTER: this.doctor.SLOGAN_FOOTER,
                ESPECIALIDAD: this.doctor.ESPECIALIDAD,
                CEDULA_PROFESIONAL: this.doctor.CEDULA_PROFESIONAL,
                NOMBRE_ENFERMEDADES: this.doctor.NOMBRE_ENFERMEDADES,
                ENFERMEDADES_TRATADAS: this.plugins.ENFERMEDADES_TRATADAS.value.map(function(elem){return elem.value;}).join(", "),
                COSTO_CONSULTA: this.doctor.COSTO_CONSULTA ? this.doctor.COSTO_CONSULTA.replaceAll(",","") : 0.00,
                UBICACION_CONSULTORIO: this.doctor.UBICACION_CONSULTORIO,
                UBICACION_IFRAME: this.doctor.UBICACION_IFRAME,
                CENTRO_MEDICO: this.doctor.CENTRO_MEDICO,
                NUMERO_CONSULTORIO: this.doctor.NUMERO_CONSULTORIO,
                EMAIL: this.doctor.EMAIL,
                TELEFONO: this.doctor.TELEFONO,
                WHATSAPP: this.doctor.WHATSAPP,
                ASEGURADORAS_RECIBIDAS: this.doctor.ASEGURADORAS_RECIBIDAS,
                SOBRE_EL_DOCTOR: this.plugins.SOBRE_EL_DOCTOR.getData() !== "" ? this.plugins.SOBRE_EL_DOCTOR.getData() : null,
                FORMACION: this.doctor.FORMACION,
                COLOR_HEADER: this.doctor.COLOR_HEADER,
                COLOR_PAGE: this.doctor.COLOR_PAGE
            };
            axios
                .post(GLOBAL_APISERVER + '/private/creadorsitios/doctor/', post_data)
                .then(response => {
                    if(response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Datos de doctor guardados", "success");
                        if(opcion === 1) {
                            return location.href = "./?view=creadorsitios-doctor&menu=creadorsitios-doctor&id=" + response.data.id;
                        }
                        this.opciones(opcion);
                    }
                    else if(response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        editar_doctor: async function(opcion) {
            if(this.button_quitar_foto_doctor && document.querySelector('[name="foto_doctor"]').files.length === 0){
                this.doctor.FOTO_DOCTOR = null;
            }else{
                await this.subir_imagen("foto_doctor", 'FOTO_DOCTOR');
            }
            if(this.button_quitar_logo && document.querySelector('[name="foto_logo"]').files.length === 0){
                this.doctor.LOGO_SITIO = null;
            }else{
                await this.subir_imagen("foto_logo", 'LOGO_SITIO');
            }
            let put_data = {
                ID: this.doctor.ID,
                ID_TEMPLATE: this.doctor.ID_TEMPLATE,
                DOMINIO: this.doctor.DOMINIO,
                SITIO: this.doctor.SITIO,
                NOMBRE: this.doctor.NOMBRE,
                FOTO_DOCTOR: this.doctor.FOTO_DOCTOR,
                LOGO_SITIO: this.doctor.LOGO_SITIO,
                SLOGAN_FOOTER: this.doctor.SLOGAN_FOOTER,
                ESPECIALIDAD: this.doctor.ESPECIALIDAD,
                CEDULA_PROFESIONAL: this.doctor.CEDULA_PROFESIONAL,
                NOMBRE_ENFERMEDADES: this.doctor.NOMBRE_ENFERMEDADES,
                ENFERMEDADES_TRATADAS: this.plugins.ENFERMEDADES_TRATADAS.value.map(function(elem){return elem.value;}).join(", "),
                COSTO_CONSULTA: this.doctor.COSTO_CONSULTA.replaceAll(",",""),
                UBICACION_CONSULTORIO: this.doctor.UBICACION_CONSULTORIO,
                UBICACION_IFRAME: this.doctor.UBICACION_IFRAME,
                CENTRO_MEDICO: this.doctor.CENTRO_MEDICO,
                NUMERO_CONSULTORIO: this.doctor.NUMERO_CONSULTORIO,
                EMAIL: this.doctor.EMAIL,
                TELEFONO: this.doctor.TELEFONO,
                WHATSAPP: this.doctor.WHATSAPP,
                ASEGURADORAS_RECIBIDAS: this.doctor.ASEGURADORAS_RECIBIDAS,
                SOBRE_EL_DOCTOR: this.plugins.SOBRE_EL_DOCTOR.getData() !== "" ? this.plugins.SOBRE_EL_DOCTOR.getData() : null,
                FORMACION: this.doctor.FORMACION,
                COLOR_HEADER: this.doctor.COLOR_HEADER,
                COLOR_PAGE: this.doctor.COLOR_PAGE
            };
            axios
                .put(GLOBAL_APISERVER + '/private/creadorsitios/doctor/', put_data )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    if(response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Datos de doctor actualizados", "success");
                        this.opciones(opcion);
                    }else if(response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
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
        subir_imagen:function(name = "", op) {
            let formData = new FormData();
            let th = this;
            if(document.querySelector(`[name="${name}"]`).files.length === 0 && name !== "") {
                return;
            }
            let imagen = document.querySelector(`[name="${name}"]`).files;
            if (imagen.length > 0) {
                formData.append('myFile', imagen[0]);
            }
            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.doctor[op] = response.data.filename;
                }
                document.querySelector(`[name="${name}"]`).value = "";
            })
            .catch(function(error) {
                console.log(error);
                document.querySelector(`[name="${name}"]`).value = "";
            });
        },
    },
});