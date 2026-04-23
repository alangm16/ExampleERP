axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        editorial:"",
        total_editoriales:[]
    },
    mounted: function () {

    },
    methods: {
        ejecutar_busqueda: function() {
            var _url = new URL(window.location.href);
            if(this.busqueda && this.busqueda.trim() != "") {
                _url.searchParams.set('b', this.busqueda);
            } else {
                _url.searchParams.delete('b');
            }
            _url.searchParams.set('p', 1); // Reiniciar a página 1
            window.location.href = _url;
        },
        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";

            $("#modal-titulo").html('Agregar editorial');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion:"", //puede ser "insertar" o "editar",
        ID:"",
        NOMBRE:"",
        LOGO: "",
        DESCRIPCION: ""
    },
    mounted: function () {

    },
    methods: {
        limpiar_campos: function (){
            this.ID = "";
            this.NOMBRE = "";
            this.LOGO = "";
            this.DESCRIPCION = "";
        },
        guardar: function(){
            let th = this;
            let send_data = {
                NOMBRE: this.NOMBRE,
                LOGO: this.LOGO,
                DESCRIPCION: this.DESCRIPCION,
            };
            if (th.opcion == "insertar"){
                axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/editorial/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro insertado",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    $("#vue-modal-insertar-editar").modal('hide');
                                    app.get_all_editoriales();
                                }
                            })
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            else if (th.opcion == "editar"){
                send_data.ID = th.ID;
                axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/editorial/', send_data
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
                                    $("#vue-modal-insertar-editar").modal('hide');
                                    app.get_all_editoriales();
                                }
                            })
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            
        }
    }
});



var app = new Vue({
    el: '#vue-content',
    data: {
        editoriales: [],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
    },
    mounted: function(){
        this.get_all_editoriales();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        show_modal_editar: async function (_id) {
            appModal.limpiar_campos();
           
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/editorial_by_id/?id='+_id);

            appModal.ID = response.data.data.ID;
            appModal.NOMBRE = response.data.data.NOMBRE;
            appModal.LOGO = response.data.data.LOGO;
            appModal.DESCRIPCION = response.data.data.DESCRIPCION;
            appModal.opcion = "editar";
            
            
            $("#modal-titulo").html('Editar editorial');
            $("#vue-modal-insertar-editar").modal('show');
        },
        get_all_editoriales: async function() {
            let th = this;

            let url = GLOBAL_APISERVER + '/private/kubotix/inventario/all_editoriales/';
            
            // Agregar parámetro de búsqueda si existe
            if (global_busqueda != null && global_busqueda != "") {
                url += '?busqueda=' + encodeURIComponent(global_busqueda);
            }

            let response = await axios.get(url);
            th.editoriales = response.data.data;
            appSearch.total_de_resultados = response.data.total;
            
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
        },
        eliminar_registro: function(_id){
            let th = this;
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
                    axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/delete_editorial/', send_data
                        ).then(function(response) {
                            
                            Swal.fire(
                                "¡Eliminado!",
                                "El registro se ha eliminado",
                                "success"
                            );
                            th.get_all_editoriales();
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
        }
    },
});

