axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el:'#vueSeeBundle',
    data: {
        bundles:[],
        bundlesFiltered:[],
        search:"",
        per_page:5,
        pagina_actual:1,
        cantidades_registros: [5, 10, 25, 50, 100],
        selectedBundle:[],
        selectedBundleCourses:[],
        image: GLOBAL_PUBLIC_REPO,
        no_image: 'assets/media/clever/no-image.png',
    },
    components:{
        Pagination
    },
    computed: {
        paginar() {
            let startIndex = this.per_page * (this.pagina_actual - 1);
            let endIndex = startIndex + this.per_page;
            $(".VuePagination").children('nav').addClass("d-flex flex-column align-items-end");
            return this.bundlesFiltered.slice(startIndex, endIndex);
        }
    },
    mounted() {
        this.getBundles()
    },
    methods: {
        getBundles: async function(){
            let response = await axios.get(GLOBAL_APISERVER + "/private/webinars/buscar/bundles/");
            if(response.data.data){
                this.bundles = response.data.data
                this.searchBundles()
            }else{
                this.throwAlert('error','Error','Hubo un error al mostrar los paquetes.')
            }
        },
        getBundle: async function(bundle){
            this.selectedBundle = bundle
            let response = await axios.get(GLOBAL_APISERVER + "/private/webinars/buscar/bundle/cursos/", {
                params:{
                    ID: bundle.ID
                }
            })
            if(response.data.data){
                this.selectedBundleCourses = response.data.data
            }else{
                this.throwAlert('error','Error','Hubo un error al mostrar el paquete.')
            }
        },
        searchBundles: function () {
            this.bundlesFiltered = this.bundles.filter((bundle) => (bundle.NOMBRE.toLowerCase().includes(this.search.toLowerCase())));
            this.pagina_actual=1
        },
        archivarBundle: function(id){
            Swal.fire({
                icon:'warning',
                title:'Confirma',
                text:'¿Estás seguro de que quieres eliminar el paquete?',
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Borrar",
                showCancelButton: true
            }).then( async (result) =>{
                if(result.isConfirmed){
                    let data = {
                        "ID": id
                    }
                    let response = await axios.put(GLOBAL_APISERVER + "/private/webinars/bundles/archivar/", data);
                    if(response.data.response == "success"){
                        this.throwAlert('success','Exito','El paquete ha sido eliminado con exito')
                        this.getBundles()
                    }else{
                        Swal.fire({
                            icon: 'error',
                            title: response.data.title,
                            html: response.data.message
                        })
                    }
                    
                }
                
            })
        },
        throwAlert: function (type, title, text) {
            Swal.fire({
                icon: type,
                title: title,
                text: text
            })
        }
    },
});