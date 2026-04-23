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
        cotizaciones: [],
        parques: [],
        archivos: [],
        articulos: [],
        table: "",
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        asignaciones: [],
        reporte: "",
        id: "",
        repo: "",
        cotizacion: []
    },
    mounted: function(){        
        this.get_cotizaciones();
        this.repo= GLOBAL_PUBLIC_REPO;
        // this.obtenerParques();
    },
    methods: {
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    // console.log(response);
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', 'archivo_cotización.'+ts);
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
                },
        cerrarModal: async function (){
            $("#modal-usuario").modal("hide");
            $("#modal-articulos").modal("hide");
        },
        obtener_archivos_cotizacion: async function(cotizacion){   
            let th = this;
            console.log(cotizacion.ID)         
                axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_archivos_cotizaciones/?id='+cotizacion.ID
                ).then(function(response) {
                    console.log(response.data.data)
                    if(response.data.response === "success"){                       
                        if (response.data.data.length == 0){
                            return toastr.error("Esta cotización no tiene archivos adjuntos");
                        }
                        else{
                            th.archivos = response.data.data;
                            console.log(th.archivos);
                            $("#modal-usuario").modal("show");
                        }                        
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
            });
        },
        obtener_articulos_cotizacion: async function(cotizacion){
            if(this.table != "") this.table.destroy(); 
            console.log(cotizacion);
            let th = this;
            console.log(cotizacion.ID)         
                axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_articulos_cotizaciones/?id='+cotizacion.ID
                ).then(function(response) {
                    console.log(response.data.data)
                    if(response.data.response === "success"){                       
                        if (response.data.data.length == 0){
                            return toastr.error("Esta cotización no tiene articulos adjuntos");
                        }
                        else{
                            th.articulos = response.data.data;
                            console.log(th.articulos);
                            th.buildTable();
                            $("#modal-articulos").modal("show");
                        }                        
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
            });
        },
        buildTable: function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.table = $('#datatable-colaboradores').DataTable({
                responsive: true,
                data: this.articulos,
                columns: [
                    // { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                    //     return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-colaborador" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar colaborador">
                    //         <i class="fas fa-plus"></i>
                    //     </a>                                      
                    //         `;
                    //     }
                    // },
                    {data: 'DESCRIPCION'},
                    {data: 'CATEGORIA'},
                    {data: 'CANTIDAD'},
                    {data: 'PRECIO_UNITARIO'},
                    {data: 'IMPORTE'}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 10
            });
            KTApp.unblockPage();
        },
        borrarCotizacion: async function(cotizacion, index){
            console.log(cotizacion,index);
            Swal.fire({
                title: "¡Advertencia!",
                text: "¿Esta seguro de eliminar esta cotización?",
                icon: "warning",
                comfirmButtonText: "aceptar"
            }).then(result => {
                if (result.isConfirmed) {
                    axios.post(GLOBAL_APISERVER + '/private/zonaepi/eliminar_cotizacion/?id='+cotizacion
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro actualizado",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;
    
                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
                }
            })
        },
        get_cotizaciones: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_cotizaciones/?p='+th.pagina_actual)
                th.cotizaciones = response.data.data;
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