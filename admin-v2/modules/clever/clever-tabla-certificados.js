axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

var appModalInsertEdit = new Vue({
    el: "#vue-modal-insertar-editar",
    data: {
        opcion:"",
        NOMBRE:"",
        EQUIPO:"",
        PERIODO:"",
        HASH:"",
        ID:"",
        read_only:true,
    },
    mounted: function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
    },
    methods: {
        limpiar_campos: function () {
            this.ID = "";
            this.NOMBRE =  "";
            this.PERIODO = "";
            this.HASH = "";
            this.EQUIPO = "";
        },
        guardar: async function(){
            let th = this;

            let send_data = {
                NOMBRE : this.NOMBRE,
                EQUIPO : this.EQUIPO,
                PERIODO : this.PERIODO,
            };

            if (th.opcion == "insertar"){
                axios.post(GLOBAL_APISERVER + '/private/internship/certificado/', send_data
                    ).then(function(response) {
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: response.data.message,
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    $("#vue-modal-insertar-editar").modal('hide');
                                    app.get_all_certificados();
                                }
                            })
                        }
                        else{
                            Swal.fire({
                                title: response.data.message,
                                text:  response.data.error,
                                icon: response.data.response,
                                comfirmButtonText: "aceptar"
                            });
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    }
                );
            }            
        }
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        categoria:"",
        almacen:"",
        proveedor: "",
        todas_categorias:[],
        todos_almacenes:[],
        lista_proveedores:[]


    },
    mounted: function () {

    },
    methods: {
        ejecutar_busqueda: function(){
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);
            //alert(_url);
            window.location.href = _url;
        },
        show_modal_insertar: function () {
            appModalInsertEdit.limpiar_campos();
            appModalInsertEdit.opcion = "insertar";
            appModalInsertEdit.read_only = true;

            $("#vue-modal-insertar-editar").modal("show");
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
        certificados: [],
        qrcode: {},
        qr: null,
    },
    mounted: function(){
        this.get_all_certificados();
        
    },

    methods: {
        generar_qr: async function(Elem,link_gato) {
            $("#kt_body").addClass("kt-primary--minimize aside-minimize");
                this.qrcode.init = new QRCode(Elem, {
                    width: 120,
                    height: 120
                });    
            this.qrcode.init.makeCode(link_gato);
            this.qrcode.link = link_gato;
        },
        generar_qr_detalles: async function(link_ver) {
            document.getElementById("qr_ver").innerHTML = "" 
            $("#kt_body").addClass("kt-primary--minimize aside-minimize");
            this.qrcode.init = new QRCode(document.getElementById("qr_ver"), {
                width: 200,
                height: 200
            }); 
            this.qrcode.init.makeCode(link_ver);
            this.qrcode.link = link_ver;
        },
        get_all_certificados: async function() {
            let th = this;
            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/internship/buscar/certificado/?p='+th.pagina_actual)
                th.certificados = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/internship/buscar/certificado/?b='+global_busqueda+'&p='+th.pagina_actual)
                th.certificados = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            th.$nextTick(()=>{
                /* console.log(th.$refs); */
                for(Elem of th.$refs.qr_gato){
                    Elem.innerHTML = "";
                    this.generar_qr(Elem,Elem.dataset.hash);
                }
                
            })
            // console.log(th.total_de_paginas);
        },
        show_modal_editar: async function (_id) {
            let response = await axios.get(GLOBAL_APISERVER + '/private/internship/certificado_by_id/?id='+_id);
            
            appModalInsertEdit.ID = response.data.data.ID;            
            appModalInsertEdit.HASH = response.data.data.HASH_VALIDACION;
            appModalInsertEdit.EQUIPO = response.data.data.EQUIPO;
            appModalInsertEdit.PERIODO = response.data.data.PERIODO;
            appModalInsertEdit.NOMBRE = response.data.data.NOMBRE_INTERN;
            appModalInsertEdit.opcion = "editar";
            appModalInsertEdit.read_only = false;
            let url = "http://certificado.clevercloud.mx/validar/" + response.data.data.HASH_VALIDACION;
            this.generar_qr_detalles(url)

            $("#modal-titulo").html('Detalles');
            $("#vue-modal-insertar-editar").modal("show");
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
                    axios.delete(GLOBAL_APISERVER + '/private/internship/certificado/?ID='+_id
                        ).then(function(response) {
                            if(response.data.response == "success")
                            {
                                Swal.fire(
                                    "¡Eliminado!",
                                    "El registro se ha eliminado correctamente",
                                    "success"
                                );
                                location.reload();
                            }
                            else
                            {
                                Swal.fire({
                                    title: "¡Error!",
                                    html: "Mensaje: " + response.data.message + " <br> " + response.data.error,
                                    icon: "error"
                                });
                                location.reload();
                            }
                            

                        })
                        .catch(function(error){
                            Swal.fire({
                                title: "¡Error!",
                                html: "Mensaje: " + error,
                                icon: "error"
                            });
                            location.reload();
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
        calcular_margen(costo, precio) {
            return ((precio - costo) / precio) * 100;
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
        {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        }
    },
});

