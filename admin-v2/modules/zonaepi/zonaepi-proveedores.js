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
        proveedores: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
    },
    mounted: function(){        
        this.get_parques();
    },
    methods: {
        eliminarProveedor: async function (id){
            console.log(id);
            Swal.fire({
                title: '¡Advertencia!',
                text: 'Se eliminara el Proveedor',
                icon: 'warning',
                showConfirmButton: true,
                textConfirmButton: 'Aceptar'
            }).then(value => {
                if(value.isConfirmed){  
                    let data = {
                        CASE: 2,
                        ID: id
                    }                          
                    axios.post(GLOBAL_APISERVER + "/private/zonaepi/insert_proveedores/",data)
                    .then(response => {
                        console.log(response);
                        Swal.fire({
                            title: '¡Excelente!',
                            text: 'Se elimino el Proveedor',
                            icon: 'success',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        })
                        .then(value => {
                            if(value.isConfirmed){
                                location.reload();
                            }
                        })
                    })
                }
            })
        },
        get_parques: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/proveedores/?p='+th.pagina_actual)                
                th.proveedores = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/proveedores/?b='+global_busqueda+'&p='+th.pagina_actual) 
                console.log(response.data.data);
                th.proveedores = response.data.data;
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
    },
});