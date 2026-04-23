axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        id_usuario: null,
        actividades:[],
        id_proyecto: null, 
        id_aerogenerador: null,
        url:"",
    },
    async mounted () {
        this.obtener_actividades();
        this.id_proyecto= proyecto;
        this.id_aerogenerador= aerogenerador;
        this.url='../checklist/'+this.id_aerogenerador+'&proyecto='+this.id_proyecto;
    },
    methods: {
      obtener_actividades: async function() {
        try {
          let params = {
            aprobada_vnd: true,
            proyecto,
            aerogenerador
          }
          let response = await axios.get(`${global_apiserver}/public/vindgroup/actividades_in_project_by_tecnico_aerogenerador/`, { params });
          let { data: actividades = [] } = response.data;
          this.actividades = actividades;
        } catch (error) {
          console.log(error);
        }
      },
      guardar_cambios_check_actividades: async function (ID, APROBADA_CLIENTE, COMENTARIOS_DE_CLIENTE) {
        try {
            let path_data = {
                ID,
                APROBADA_CLIENTE, 
                COMENTARIOS_DE_CLIENTE: COMENTARIOS_DE_CLIENTE ? COMENTARIOS_DE_CLIENTE : null
            };
            let response = await axios.patch(`${global_apiserver}/public/vindgroup/aerogenerador/actividad/`, path_data);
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