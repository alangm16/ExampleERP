axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        id_usuario: null,
        checklist:[],
        id_proyecto: null, 
        id_aerogenerador: null,
        url:"",
    },
    async mounted () {
        this.obtener_checklist();
        this.id_proyecto= proyecto;
        this.id_aerogenerador= aerogenerador;
        this.url='../actividades/'+this.id_aerogenerador+'&proyecto='+this.id_proyecto;
    },
    methods: {
       /*  obtener_wtg:function() {
            axios
            .get( global_apiserver + '/private/vindgroup/wtg/?id=' + this.id )
            .then(response => {
                this.wtg = response.data.data[0];
            }).catch(error => {
                   console.log(error);
            });
        }, */
        /* obtener_servicio:function() {
            axios
            .get( global_apiserver + '/private/vindgroup/proyecto/?id=' + this.id_proy )
            .then(response => {
                this.proyecto = response.data.data[0];
            }).catch(error => {
                 console.log(error);
            });
        }, */
        obtener_checklist: async function() {
            try {
                let params = {
                  aprobada_vnd: true,
                  wtg: aerogenerador
                }
                let response = await axios.get(`${global_apiserver}/public/vindgroup/checklist_wtg/`, { params });
                let { data: checklist = [] } = response.data;
                this.checklist = checklist;
              } catch (error) {
                console.log(error);
              }
        },       
        guardar_cambios_check_preguntas: async function (ID, APROBADA_CLIENTE, COMENTARIOS_DE_CLIENTE) {
            try {
                let path_data = {
                    ID,
                    APROBADA_CLIENTE,
                    COMENTARIOS_DE_CLIENTE
                };
                let response = await axios.patch(`${global_apiserver}/public/vindgroup/aerogenerador/pregunta/`, path_data);
                if (response.data.response === 'success') {
                    Swal.fire('¡Excelente!', 'Cambios guardados', 'success');
                }else {
                    Swal.fire('Alo salio mal!', 'Intentalo más tarde', 'warning');
                }
            } catch (error) {
                console.log(error);
            }
        }  
    }
});