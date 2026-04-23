axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        busqueda: "",
        busqueda_autor: "",
        busqueda_editorial: "",
        resultado: "",
        res_tabla: [],
        table: '',
        op_tipo_busqueda: "",
        add_autor: "",
        add_editorial: "",
        token: "",
    },

    mounted: async function() {
        this.crear_tabla();
        this.op_tipo_busqueda = "isbn";
       await this.obtener_token ();
        console.log("token",this.token);
    },
    methods: {
        obtener_token: function(){
            let th = this;
            axios
            .get(GLOBAL_APISERVER + '/private/eldesastre/get/token/metabooks')
            .then(response => {
                console.log(response);
                let token = response.data;
                token =  token.replace(/\s/g, '');
               th.token = token;
               console.log(th.token);
            })
            .catch(function(error){
                console.log(error);
            })
        },
        limpiar_campos:function() {
            this.op_tipo_busqueda = "isbn";
            this.add_autor = false;
            this.add_editorial = false;
            this.busqueda_autor = "";
            this.busqueda_editorial = "";
            this.busqueda="";
            this.table.clear(); 
            this.table.destroy();
            this.crear_tabla();
        },
        obtener_busqueda: function() {
            console.log(this.op_tipo_busqueda);

            if(this.op_tipo_busqueda == "isbn") {
                axios
                    .get( GLOBAL_APISERVER + "/private/eldesastre/search/productos/meta?isbn="+this.busqueda)
                    .then(response => {
                        //Valida si ocurrio un error
                        if (response.data.causa) {
                            toastr.error(response.data.causa);
                        } else {
                            if(response.data.message == "No se encontraron datos") {
                                Swal.fire({
                                    title: 'No se encontraron resultados',
                                    text: 'Por favor verifica que los datos sean correctos',
                                    icon: 'warning',
                                    confirmButtonText: 'Aceptar',
                                }); 
                            } else {
                                let arr  =  response.data;
                                let res2 = JSON.parse(arr);
                                this.table.destroy();
                                this.table.clear(); 
                                this.crear_tabla(res2.content);
                            }
                        }
                    }).catch(error => {
                        console.log(error);
                    });
            }

            if(this.op_tipo_busqueda == "titulo") {
                let ruta_servicio = ""; 

                if(this.busqueda != "") {
                    ruta_servicio = "/private/eldesastre/search/producto/titulo/meta?titulo="+this.busqueda; 
                    if(this.busqueda_autor != "" && this.add_autor == true) {
                        ruta_servicio += "&autor="+this.busqueda_autor; 
                    }

                    if(this.busqueda_editorial != "" && this.add_editorial == true) {
                        ruta_servicio += "&editorial="+this.busqueda_editorial; 
                    }

                } else {
                    Swal.fire({
                        title: 'Por favor ingresa el texto a buscar!',
                        text: 'Puedes elegir cualquiera de nuestras busquedas disponibles',
                        icon: 'warning',
                        confirmButtonText: 'Aceptar',
                    }); 
                    return false; 
                }

                axios
                    .get( GLOBAL_APISERVER + ruta_servicio)
                    .then(response => {
                        //Valida si ocurrio un error
                        if (response.data.causa) {
                            toastr.error(response.data.causa);
                        } else {
                            if(response.data.message == "No se encontraron datos") {
                                Swal.fire({
                                    title: 'No se encontraron resultados',
                                    text: 'Por favor verifica que los datos sean correctos',
                                    icon: 'warning',
                                    confirmButtonText: 'Aceptar',
                                }); 
                            } else {
                                //console.log(response.data);
                                let arr  =  response.data;
                                let res2 = JSON.parse(arr);
                                this.table.destroy();
                                this.table.clear();
                                this.crear_tabla(res2.content);
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }

            if(this.op_tipo_busqueda == "editorial") {
                axios
                    .get( GLOBAL_APISERVER + "/private/eldesastre/search/editorial/meta?editorial="+this.busqueda)
                    .then(response => {
                        //Valida si ocurrio un error
                        if (response.data.causa) {
                            toastr.error(response.data.causa);
                        } else {
                            if(response.data.message == "No se encontraron datos") {
                                Swal.fire({
                                    title: 'No se encontraron resultados',
                                    text: 'Por favor verifica que los datos sean correctos',
                                    icon: 'warning',
                                    confirmButtonText: 'Aceptar',
                                }); 
                            } else {
                                let arr  =  response.data;
                                let res2 = JSON.parse(arr);
                                this.table.destroy();
                                this.table.clear(); 
                                this.crear_tabla(res2.content);
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }

            if(this.op_tipo_busqueda == "autor") {
                axios
                    .get( GLOBAL_APISERVER + "/private/eldesastre/search/autor/meta?autor="+this.busqueda)
                    .then(response => {
                        //Valida si ocurrio un error
                        if (response.data.causa) {
                            toastr.error(response.data.causa);
                        } else {
                            if(response.data.message == "No se encontraron datos") {
                                Swal.fire({
                                    title: 'No se encontraron resultados',
                                    text: 'Por favor verifica que los datos sean correctos',
                                    icon: 'warning',
                                    confirmButtonText: 'Aceptar',
                                }); 
                            } else {
                                let arr  =  response.data;
                                let res2 = JSON.parse(arr);
                                this.table.destroy();
                                this.table.clear(); 
                                this.crear_tabla(res2.content);
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }

            if(this.op_tipo_busqueda == "keywords") {
                axios
                    .get( GLOBAL_APISERVER + "/private/eldesastre/search/productos/keywords/meta?b="+this.busqueda)
                    .then(response => {
                        //Valida si ocurrio un error
                        if (response.data.causa) {
                            toastr.error(response.data.causa);
                        } else {
                            if(response.data.message == "No se encontraron datos") {
                                Swal.fire({
                                    title: 'No se encontraron resultados',
                                    text: 'Por favor verifica que los datos sean correctos',
                                    icon: 'warning',
                                    confirmButtonText: 'Aceptar',
                                }); 
                            } else {
                                let arr  =  response.data;
                                let res2 = JSON.parse(arr);
                                this.table.destroy();
                                this.table.clear(); 
                                this.crear_tabla(res2.content);
                            }
                        }
                    }).catch(error => {
                        console.log(error);
                    });
            }
        },
        crear_tabla: function(resultados)
        {
            let th = this;
             this.table = $('#datatable-resultados').DataTable({
                responsive: true,
                dom: 'tip',
                paging: false,
                data: resultados,
                fixedHeader: true,
                columns: [
                    {data: 'title', width: "30%", render: function (data, type, row) {                        
                            return `<div>        
                                <p class="font-weight-bold"><b>${data}</b></p>
                            </div>`
                        }
                    },
                    {data: 'gtin',  width: "20%", render: function (data, type, row) {                        
                            if (row['isbn']) {
                                return `<div>        
                                    <p class="font-weight-bold"><b>${row['isbn']}</b></p>
                                </div>`
                            } else {
                                return `<div>        
                                    <p class="font-weight-bold"><b>${row['gtin']}</b></p>
                                </div>`
                            }
                        }
                    },
                    {data: 'contributors', render: function (data, type, row) {
                                let autores = []; 

                                if (data.filter(e => e.firstName != '').length > 0) {
                                    data.forEach( function(nombre) {
                                        if(nombre.firstName != undefined || nombre.lastName != undefined) {
                                            autores.push(` ${nombre.firstName} ${nombre.lastName}`);
                                        }
                                    }
                                );

                                }
                                if(autores.length > 0) {
                                    return `${autores}`;
                                } else {
                                    return `Autor desconocido`;
                                }
                            }
                    },
                    {data: 'publisher'},
                    {data: 'publicationDate', width: "10%", render: function (data, type, row) {                        
                            return `<div>        
                                <p class="font-weight-bolder text-primary mb-0">${data}</p>
                            </div>`
                        }
                    },
                    {data: 'coverUrl', "defaultContent": "<i>Not set</i>"
                    , render: function (data, type, row) { 
                            
                           if (data==undefined){
                            return `<div>        
                                    <img width="50" height="60" src="assets/media/clever/no-image.png">
                                </div>`
                            
                            }else{
                                return `<div>        
                                    <img width="50" height="60" src="${row['coverUrl']}?access_token=${th.token}">
                                </div>`
                            }
                        }
                    },
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar productos",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "_TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron productos",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            });                    
        }, 
    }
});