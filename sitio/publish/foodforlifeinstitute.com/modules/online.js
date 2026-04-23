axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
    email: '',
    id_usuario: '',
    id_curso: '',
    curso:{},
    modulos:[],
    repo:'',
    total:0,
    LINK:'',
    porcentaje:50,
    },
    async mounted () {
        console.log('Ok Vue JS');
        this.email=email;
        await this.obtener_id_web_usuario();
        await this.obtener_curso_by_permalink();
        this.repo=global_public_repo;
    },
    methods: {
        async obtener_id_web_usuario() {
            const resId= await axios.get(global_apiserver + "/public/webinars/usuario_by_email/?email="+ email);
          //  console.log(resId);
            if(resId.data.response==='success') {
               this.id_usuario = resId.data.data.ID;
            }
           },
           obtener_curso_by_permalink: async function() {
           await axios.get(global_apiserver + "/public/cursos/curso_by_permalink/?permalink="+ permalink).then(response => {
               //console.log(response);
                if(response.data.response==='success') {
                     this.curso = response.data.data;
                     this.id_curso = response.data.data.ID;
                     this.obtener_modulos_by_curso();
                }
            }).catch(error => {
                console.log(error);
            });
           },
           obtener_modulos_by_curso: async function() {
              await axios.get(global_apiserver + "/public/cursos/modulos_curso/?id_curso="+ this.id_curso+"&id_usuario="+this.id_usuario).then(response => {
                 if(response.data.response==='success') {
                    response.data.data.sort((a, b) => {
                        return a.ORDEN - b.ORDEN;
                    });
                        this.modulos = response.data.data;
                        this.total=response.data.total;
                      this.LINK = this.modulos[0].CLASES.ID_CLASE;
                 }
                }).catch(error => {
                 console.log(error);
                });
              },
    }
});