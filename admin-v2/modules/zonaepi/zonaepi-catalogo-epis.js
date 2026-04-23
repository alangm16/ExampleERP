axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        envioCorreo: false        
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
        },        
        descargar_excel: async function()
        {
            app.exportar_excel_reporte();
        },

    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        equipos_proteccion: [],
        equipos_proteccion_excel: [],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,   
        global_repo: "",
        id: 0,        
        colum_excel: [10, 10, 60, 50, 50]
    },
    mounted: function(){        
        let th = this;
        this.global_repo = GLOBAL_PUBLIC_REPO;   
        this.get_all_equipos_proteccion();                        
    },
    methods: {       
        get_all_equipos_proteccion: async function() {
            let th = this;
            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_proteccion_catalogo/?p='+th.pagina_actual)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/buscar/equipos_proteccion_catalogo/?b='+global_busqueda+'&p='+th.pagina_actual)
                th.equipos_proteccion = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }

            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
        },

        mover_pagina: function(_p){
            var _url = new URL(window.location.href);
            _url.searchParams.set('p', _p);
            window.location.href = _url;
        },

        exportar_excel_reporte: async function()
        {     
            let th = this;

            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/equipos_proteccion_catalogo/descarga_excel/')
            th.equipos_proteccion_excel = response.data.data;            

            //establecer el nombre del archivo
            let nombre_archivo_2 = "Equipos de Protección";     
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_2 += `_${dia}-${mes}-${anio}`;

                toastr.success("En breve se descargará el excel del reporte de Equipos de Protección");
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("datatable-equipos-excel");
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Equipos de Protección',
                    },
                });
                })            
        },

        archivar_equipo: async function(_id){
            Swal.fire({
                title: "Confirmación",
                text: "¿Estas seguro de dar de baja el equipo?",
                icon: "warning",
                comfirmButtonText: "Ok"
            }).then(result => {
                console.log(result);
                if (result.isConfirmed) {                    
                    // location.reload();
                    let response = axios.post(GLOBAL_APISERVER + '/private/zonaepi/archivar/equipo_catalogo/?id='+_id);

                    if(response.response === "error"){
                        return toastr.error(response.data.message);  
                    }
                    else{
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se dio de baja el Equipo",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            console.log(result);
                            if (result.isConfirmed) {        
                                KTApp.blockPage({
                                    overlayColor: '#000000',
                                    state: 'danger',
                                    message: 'Cargando...'
                                });                
                                this.get_all_equipos_proteccion();
                                KTApp.unblockPage();
                            }
                        })
                    }
                }
            })
        }
    },
});