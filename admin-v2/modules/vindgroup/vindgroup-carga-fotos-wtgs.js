axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue ({
	el: "#vue-content",
	data: {		
        dropzone_fotos: "",
        button_quitar_archivo: "",             
        filenames: [],        
        base: GLOBAL_REPOSERVER + '/visus_fotos/temp/',
        bandFotos: false,
        proyectos: [],
        proyecto: "",
        parques: [],
        parque: "",
        aeros: [],
        aero: "",
        wtg: false,
	},
	mounted: function(){
        let th = this;        
        this.get_images();
        this.obtener_parques();
	},
	methods: {		
        get_images: async function(){
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/get_fotos_aeros_parque/")
				.then(response => {
					console.log(response);
					this.filenames = response.data.files;
                    // this.filenames = [];
                    if (this.filenames.length > 0) {
                        this.bandFotos = true;
                    }				
				})
				.catch(error => {
					console.log(error);
				})
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_fotos.removeAllFiles(true);
        },
        obtener_parques: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/parques/")
                .then(response => {
                    this.parques = response.data.data;
                    this.$nextTick(() => {
                        $('#selectParque').select2({
                            placeholder: "Elige un parque"
                        });
                        $('#selectParque').on("change", function (e) {
                            th.parque = $(this).val();
                            th.obtener_proyectos();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_proyectos: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/proyectos_by_parque/?parque=" + this.parque)
                .then(response => {
                    this.proyectos = response.data.data;
                    this.$nextTick(() => {
                        $('#selectProyecto').select2({
                            placeholder: "Elige un proyecto"
                        });
                        $('#selectProyecto').on("change", function (e) {
                            th.proyecto = $(this).val();
                            th.obtener_wtgs();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_wtgs: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/wtgs_in_project/?proyecto=" + this.proyecto)
                .then(response => {
                    this.aeros = response.data.data;
                    this.$nextTick(() => {
                        $('#selectAero').select2({
                            placeholder: "Elige un aerogenerador"
                        });
                        $('#selectAero').on("change", function (e) {
                            th.aero = $(this).val();
                            console.log(this.aero);
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        guardarImagenes: async function(){
            let th = this;
            if(this.wtg == false){
                this.aero = "";
            }
            console.log("wtg",this.aero);
            console.log("proyecto",this.proyecto);
            console.log("parque",this.parque);
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/insert_imagen_aero/subida_ia/?parque=" + this.parque + "&proyecto=" + this.proyecto + "&wtg=" + this.aero)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: 'Excelente',
                        text: 'Fotos cargadas correctamente',
                        icon: 'success',
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    });
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se han podido cargar las fotos, intentalo de nuevo',
                        icon: 'error',
                        textButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        }
	}
});