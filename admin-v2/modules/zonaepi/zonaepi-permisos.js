axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",        
        total_de_resultados:"" 
    },
    mounted: function function_name() {
        if (global_busqueda !== null) { this.busqueda = global_busqueda; }        
    },
    methods: {
        ejecutar_busqueda: function(){            
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);            
            window.location.href = _url;
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        tecnicos: [],
        parques: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        asignaciones: [],
        reporte: "",
        id: "",
        tecnico: []
    },
    mounted: function(){        
        this.get_tecnicos();
        // this.obtenerParques();
    },
    methods: {
        abrirModal: async function (id, index){
            $("#modal-usuario").modal("show");
            this.id = id;
            this.tecnico = this.tecnicos[index].NOMBRE;
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_simple_superadmin/?id='+id)
            this.parques = response.data.data;
            console.log(id);
        },
        cerrarModal: async function (){
            $("#modal-usuario").modal("hide");
        },
        guardarPermisos: async function (){
            console.log("hola alberto");
            let data = {
                ID: this.id,
                PARQUES: this.parques
            }
            axios
            .post( GLOBAL_APISERVER + "/private/zonaepi/update_permisos_superadmin/",data)
            .then(response => {
                console.log(response);
                if (response.data.message == "success"){
                    Swal.fire("Excelente!","Los permisos se modificaron correctamente", "success").then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    })
                }
                else{
                    return toastr.error(response.data.message);
                }
            })
            .catch(error => {
                console.log(error);
            })
        },

        get_tecnicos: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_usuarios_superadmin/?p='+th.pagina_actual)
                th.tecnicos = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/usuarios/?b='+global_busqueda+'&p='+th.pagina_actual)                
                th.tecnicos = response.data.data;
                appSearch.total_de_resultados = response.data.total;                
            }
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
        },
        mover_pagina: function(_p){
            var _url = new URL(window.location.href);
            _url.searchParams.set('p', _p);
            window.location.href = _url;
        },
        format_date(_f){
            if (_f) {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },  
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "./assets/css/style.doc.zona.epi.css",
                base: true,
            });
        },      
    },
});