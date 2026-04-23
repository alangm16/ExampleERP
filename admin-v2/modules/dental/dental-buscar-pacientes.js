axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        genero:""
    },
    mounted: function function_name() {
        if (global_busqueda !== null) { this.busqueda = global_busqueda; }
        if (global_genero !== null) { this.genero = global_genero; }
    },
    methods: {
        ejecutar_busqueda: function(){
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);
            _url.searchParams.set('g', this.genero);
            window.location.href = _url;
        }

    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        pacientes: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
    },
    mounted: function(){
        this.get_all_pacientes();
    },
    methods: {
        get_all_pacientes: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/dental/pacientes/?p='+th.pagina_actual+'&g='+global_genero)
                th.pacientes = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/dental/buscar/pacientes/?b='+global_busqueda+'&p='+th.pagina_actual+'&g='+global_genero)
                th.pacientes = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
        },
        eliminar_registro: function(_id){
            //Sweetalert2
            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar este registro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(function(result) {
                if (result.value) {
                    let send_data = {
                        ID: _id
                    };
                    axios.put(GLOBAL_APISERVER + '/private/dental/eliminar/paciente/', send_data
                        ).then(function(response) {
                            
                            Swal.fire(
                                "¡Eliminado!",
                                "El registro se ha eliminado",
                                "success"
                            );
                            location.reload();

                        })
                        .catch(function(error){
                            console.log(error);
                        });                    
                }
            });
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
        format_genero(_g){
            let genero = "";
            switch(_g) {
              case "M": //Masculino
                genero = "Hombre";
                break;
              case "F": //Femenino
                genero = "Mujer";
                break;
              default:
                genero = _g;
            }
            return genero;
        },
        calcular_edad(fecha) {
            var hoy = new Date();
            var cumpleanos = new Date(fecha);
            var edad = hoy.getFullYear() - cumpleanos.getFullYear();
            var m = hoy.getMonth() - cumpleanos.getMonth();

            if (m < 0 || (m === 0 && hoy.getDate() < cumpleanos.getDate())) {
                edad--;
            }

            return edad;
        }
    },
});

