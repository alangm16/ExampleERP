axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#content-tablero-noticias',
    data: {        
        proyectos: [],
        usuario: { },
        proyecto: "",
        noticias: [],
        loanding: false,
        proyecto_sesion: null,
        notigen: [],
    },
    mounted: async function() {

        let th = this           
        this.obtener_noticias_generales(); 

        if(id) {
            this.usuario.ID = id;
            if(id_proyecto) {
                this.proyecto_sesion = id_proyecto;
            }
            await this.obtener_proyectos();
        }
    },
    methods: {
        obtener_proyectos: async function() {
            try {
                let params = {
                    user: this.usuario.ID
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyectos_by_user/`, { params });
                let { data: proyectos = [] } = response.data;
                this.proyectos = proyectos;
                if (this.proyecto_sesion) {
                    this.proyecto = this.proyecto_sesion;
                    this.obtener_noticias();
                }

            } catch (error) {
                console.log(error);
            }
        },
        obtener_noticias: async function() {
            try {
                let params = {
                    proyecto: this.proyecto,
                    inversionista: this.usuario.ID
                }
                this.loanding = true;
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/noticias/`, { params });
                let { data: noticias = [] } = response.data;
                this.noticias = noticias;
                this.$nextTick(() => {
                        $('.test-popup-link').magnificPopup({
                          type: 'image'
                          // other options
                        });
                    })      
                this.loanding = false;
            } catch (error) {
                console.log(error);
            }
        },

        obtener_noticias_generales: async function() {
            try {               
                let response = await axios.get(global_apiserver+ '/public/crowfounding/noticias/generales/');
                let { data: notigen = [] } = response.data;
                this.notigen = notigen;
                this.$nextTick(() => {
                        $('.test-popup-link').magnificPopup({
                          type: 'image'
                          // other options
                        });
                    })                
            } catch (error) {
                console.log(error);
            }
        }
    
    },
});