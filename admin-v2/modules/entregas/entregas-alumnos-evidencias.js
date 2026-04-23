axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        alumnos: [],
        info_alumno: [],
        total_de_paginas:null,
        resultados_por_pagina:50,
        total_de_resultados:0,
        pagina_actual:global_pagina,      
        global_repo: "",
        id: 0
    },
    mounted: async function(){        
        await this.get_info_alumno();
        await this.get_entregas_by_alumno(); 
        let th = this;
        this.global_repo = GLOBAL_PUBLIC_REPO;        
    },
    methods: {       
        get_entregas_by_alumno: async function() {
            let th = this;
    
            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/entregas_alumnos_by_curso/?p='+th.pagina_actual+'&id_alumno='+id_alumno)
                th.alumnos = response.data.data;
                th.total_de_resultados = response.data.total;
            }

            th.total_de_paginas = Math.ceil(th.total_de_resultados / th.resultados_por_pagina);

        },
        get_info_alumno: async function () {
            let th = this;
                
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/info_general_alumno/?id_alumno='+id_alumno)
            th.info_alumno = response.data.data;            

        },
        detallesEntrega: async function(_id){            
            window.location.href = "./?view=entregas-evidencias-clase_alumno&id_clase="+_id+"&id_alumno="+id_alumno;                     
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