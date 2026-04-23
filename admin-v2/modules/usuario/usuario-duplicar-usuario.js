axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        datosUsuOrig: {},
        datosUsuNuevo: {},

    },
    mounted: async function(){
        this.permalink = permalink;
        await this.obtenerUsuario();
    },
    methods: {
        async obtenerUsuario() {
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
                const usuario = response.data.data;
        
                const datosUsu = {
                    activo: usuario.ACTIVO = "1",
                    nombre: usuario.NOMBRE,
                    permalink: usuario.PERMALINK,
                    permalinkPublic: usuario.PERMALINK_PROFILE,
                    email: usuario.EMAIL
                };
        
                this.datosUsuOrig = { ...datosUsu }; // copia superficial
                this.datosUsuNuevo = { ...datosUsu };
            } catch (error) {
                console.error("Error al obtener el usuario:", error);
            }
        },        

        duplicarUsuario: function(opcion) {

            if(this.datosUsuOrig.permalink === this.datosUsuNuevo.permalink
            || this.datosUsuOrig.permalinkPublic === this.datosUsuNuevo.permalinkPublic
            || this.datosUsuOrig.email === this.datosUsuNuevo.email){
                Swal.fire({
                    icon: "error",
                    title: "Atención",
                    text: "El permalink, permalink público y correo del usuario a clonar deben ser diferentes"
                });
            } else {
                let post_data = {
                    ACTIVO: this.datosUsuNuevo.activo ? "1" : "0",
                    NOMBRE: this.datosUsuNuevo.nombre,
                    PERMALINK: this.datosUsuNuevo.permalink,
                    PERMALINK_PROFILE: this.datosUsuNuevo.permalinkPublic,
                    EMAIL: this.datosUsuNuevo.email,
                    PASSWORD: !this.datosUsuNuevo.pass || this.datosUsuNuevo.pass === "" ? null : this.datosUsuNuevo.pass
                };
                axios.post(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/duplicar/?correo=${this.datosUsuOrig.email}`, post_data)
                .then(response => {
                    console.log(response);
                    if(response.data.response != "success") {
                        let errores = response.data.errors.join("<br>");
                        Swal.fire({
                            icon: "error",
                            title: "Atención",
                            html: "No se duplicó el usuario:<br>"+errores
                        });
                    }
                    else {
                        Swal.fire({
                            icon: "success",
                            title: "¡Excelente!",
                            text: response.data.message
                        })
                        .then(result => {
                            if (opcion === 1) { location.href = `./?view=usuario-duplicar-usuario&menu=usuario-r-buzz&permalink=${permalink}`; }

                            if (opcion === 2) { location.href = "./?view=usuario-r-buzz&menu=usuario-r-buzz"; }
                        });
                    }
                })
                .catch(error => {
                    console.log(error);
                })
                
            }
        }
    },

});
