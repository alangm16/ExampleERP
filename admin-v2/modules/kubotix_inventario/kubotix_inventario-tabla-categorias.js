axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        categoria:"",
        todas_categorias:[]
    },
    mounted: function () {

    },
    methods: {
        ejecutar_busqueda: function(){
            var _url = new URL(window.location.href);
            _url.searchParams.set('b', this.busqueda);
            _url.searchParams.set('p', 1);
            _url.searchParams.set('c', this.categoria);
            window.location.href = _url;
        },
        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";

            $("#modal-titulo").html('Agregar categoría');
            $('a[href="#categoria_general"]').tab('show');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    vuetify: new Vuetify(),
        data: {
            opcion:"", //puede ser "insertar" o "editar",
            ID:"",
            CLAVE_INTERNA_CATEGORIA: "",
            NOMBRE_CORTO_CATEGORIA: "",
            NOMBRE_LARGO_CATEGORIA: "",
            
            // Campos de impuestos
            busqueda_producto_servicio: "",
            menu_abierto_producto_servicio: false,
            todos_producto_servicio: [],
            producto_servicio_seleccionado: null,
            unidad_medida: null,
            objeto_impuesto: null,
            todos_unidad_producto: [],
            todos_objeto_impuesto: [],
            todos_tipo_factor: [],
            impuestos_categoria: [],
        },
    mounted: async function () {
        await this.cargar_datos_impuestos();
    },
    watch: {
        objeto_impuesto: function(newVal) {
            let impuesto_iva = this.impuestos_categoria.find(impuesto => impuesto.IMPUESTO === 'IVA');
            if (!impuesto_iva) return;
            
            if (newVal !== '02') {
                impuesto_iva.SELECTED = false;
                impuesto_iva.TIPO_FACTOR = null;
                impuesto_iva.TASA_CUOTA_SELECTED = null;
                impuesto_iva.CLAVE_IMPUESTO = null;
            }
        }
    },
    methods: {
        limpiar_campos: async function (){
            this.ID = "";
            this.CLAVE_INTERNA_CATEGORIA = "";
            this.NOMBRE_CORTO_CATEGORIA = "";
            this.NOMBRE_LARGO_CATEGORIA = "";
            
            // Limpiar campos de impuestos
            this.busqueda_producto_servicio = "";
            this.producto_servicio_seleccionado = null;
            this.unidad_medida = null;
            this.objeto_impuesto = null;
            
            // Recargar impuestos limpios
            await this.cargar_datos_impuestos();
        },
        guardar: function(){
            let th = this;
            
            // Validaciones obligatorias
            if (!this.CLAVE_INTERNA_CATEGORIA.trim()) {
                Swal.fire("¡Error!", "La clave interna es obligatoria", "error");
                return;
            }
            
            if (!this.NOMBRE_CORTO_CATEGORIA.trim()) {
                Swal.fire("¡Error!", "El nombre corto es obligatorio", "error");
                return;
            }
            
            // Validaciones fiscales
            if (this.objeto_impuesto === '02') {
                let impuesto_iva = this.impuestos_categoria.find(impuesto => 
                    impuesto.IMPUESTO === 'IVA' && impuesto.SELECTED === true
                );
                
                if (!impuesto_iva) {
                    Swal.fire("¡Error!", "Debe activar el IVA cuando el objeto de impuesto es 'Sí aplica'", "error");
                    return;
                }
                
                if (!impuesto_iva.TIPO_FACTOR) {
                    Swal.fire("¡Error!", "Debe seleccionar un tipo factor (Tasa o Exento)", "error");
                    return;
                }
                
                if (impuesto_iva.TIPO_FACTOR === 'Tasa' && !impuesto_iva.TASA_CUOTA_SELECTED) {
                    Swal.fire("¡Error!", "Debe seleccionar un valor de tasa cuando el tipo factor es 'Tasa'", "error");
                    return;
                }
            }
            
           let tipo_factor_impuesto = null;
           let valor_asignado_impuesto = null;
           let clave_impuesto = null;
           let clave_tasa_cuota = null;
           
           if (this.objeto_impuesto === '01') {
               tipo_factor_impuesto = null;
               valor_asignado_impuesto = null;
               clave_impuesto = null;
               clave_tasa_cuota = null;
           } else if (this.impuestos_categoria && Array.isArray(this.impuestos_categoria)) {
               let impuesto_iva = this.impuestos_categoria.find(impuesto => 
                   impuesto.IMPUESTO === 'IVA' && impuesto.SELECTED === true
               );
               
               if (impuesto_iva) {
                   tipo_factor_impuesto = impuesto_iva.TIPO_FACTOR;
                   clave_impuesto = impuesto_iva.CLAVE_IMPUESTO;
                   
                   if (tipo_factor_impuesto === 'Exento') {
                       valor_asignado_impuesto = '0.000000';
                       clave_tasa_cuota = '1';
                   } else if (tipo_factor_impuesto === 'Tasa') {
                       valor_asignado_impuesto = impuesto_iva.TASA_CUOTA_SELECTED;
                       if (impuesto_iva.TASAS_CUOTAS && Array.isArray(impuesto_iva.TASAS_CUOTAS)) {
                           let tasa_seleccionada = impuesto_iva.TASAS_CUOTAS.find(tasa => tasa.VALOR_MAXIMO === valor_asignado_impuesto);
                           if (tasa_seleccionada) {
                               clave_tasa_cuota = tasa_seleccionada.CLAVE;
                           }
                       }
                   }
               }
           }
            
            let send_data = {
                CLAVE_INTERNA_CATEGORIA: this.CLAVE_INTERNA_CATEGORIA,
                NOMBRE_CORTO_CATEGORIA: this.NOMBRE_CORTO_CATEGORIA,
                NOMBRE_LARGO_CATEGORIA: this.NOMBRE_LARGO_CATEGORIA,
                DESCRIPCION_PRODUCTO_SERVICIO: this.producto_servicio_seleccionado ? this.producto_servicio_seleccionado.DESCRIPCION : null,
                CLAVE_PRODUCTO_SERVICIO: this.producto_servicio_seleccionado ? this.producto_servicio_seleccionado.CLAVE : null,
                UNIDAD_MEDIDA: this.unidad_medida,
                OBJETO_IMPUESTO: this.objeto_impuesto,
                CLAVE_IMPUESTO: clave_impuesto,
                CLAVE_TASA_CUOTA: clave_tasa_cuota,
                TIPO_FACTOR_IMPUESTO: tipo_factor_impuesto,
                VALOR_ASIGNADO_IMPUESTO: valor_asignado_impuesto
            };
            
            console.log('Datos a enviar:', send_data);
            if (th.opcion == "insertar"){
                axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/categoria/', send_data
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
                                    app.get_all_categorias();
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
                axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/categoria/', send_data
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
                                    app.get_all_categorias();
                                }
                            })
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            
        },
        
        // Métodos para manejar impuestos
        cargar_datos_impuestos: async function() {
            try {
                // Cargar unidades de producto
                let response_unidades = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/unidad_producto/');
                this.todos_unidad_producto = response_unidades.data.data;
                
                // Cargar objetos de impuesto
                let response_objetos = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/objeto_impuesto/');
                this.todos_objeto_impuesto = response_objetos.data.data;
                
                // Cargar tipos de factor
                let response_tipos = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_tipo_factor/');
                this.todos_tipo_factor = response_tipos.data.data;
                
                // Cargar impuestos disponibles (ya incluyen TASAS_CUOTAS y CLAVE_IMPUESTO)
                let response_impuestos = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_impuestos/');
                this.impuestos_categoria = response_impuestos.data.data.map(impuesto => ({
                    ...impuesto,
                    SELECTED: false,
                    TIPO_FACTOR: null,
                    TASA_CUOTA_SELECTED: null,
                    CLAVE_IMPUESTO: impuesto.CLAVE_IMPUESTO
                    // TASAS_CUOTAS y CLAVE_IMPUESTO ya vienen incluidos en la respuesta
                }));
            } catch (error) {
                console.error('Error al cargar datos de impuestos:', error);
            }
        },
        
        get_all_producto_servicio: async function() {
            if (this.busqueda_producto_servicio.length >= 4) {
                try {
                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/producto_servicio/?busqueda=' + this.busqueda_producto_servicio);
                    this.todos_producto_servicio = response.data.data;
                } catch (error) {
                    console.error('Error al buscar productos/servicios:', error);
                }
            }
        },
        
        producto_servicio_fue_seleccionado: function() {
            if (!this.producto_servicio_seleccionado) {
                this.busqueda_producto_servicio = "";
            }
        },
        
        seleccionar_producto_servicio: function(producto) {
            this.producto_servicio_seleccionado = producto;
            this.busqueda_producto_servicio = producto.DESCRIPCION;
            this.menu_abierto_producto_servicio = false;
        },
        
        actualizar_impuesto_categoria: function(index) {
            this.impuestos_categoria[index].SELECTED = !this.impuestos_categoria[index].SELECTED;
            
            if (this.impuestos_categoria[index].SELECTED && this.impuestos_categoria[index].IMPUESTO === 'IVA') {
                this.impuestos_categoria[index].CLAVE_IMPUESTO = '002';
                if (!this.impuestos_categoria[index].TIPO_FACTOR) {
                    this.impuestos_categoria[index].TIPO_FACTOR = 'Tasa';
                }
            } else if (!this.impuestos_categoria[index].SELECTED) {
                this.impuestos_categoria[index].TIPO_FACTOR = null;
                this.impuestos_categoria[index].TASA_CUOTA_SELECTED = null;
                this.impuestos_categoria[index].CLAVE_IMPUESTO = null;
            }
        },
        
        
        actualizar_tipo_factor_categoria: function(index) {
            // Resetear tasa seleccionada cuando cambia el tipo factor
            this.impuestos_categoria[index].TASA_CUOTA_SELECTED = null;
            
            // Si se selecciona "Exento", establecer valor automáticamente
            if (this.impuestos_categoria[index].TIPO_FACTOR === 'Exento') {
                this.impuestos_categoria[index].TASA_CUOTA_SELECTED = '0.000000';
            }
        },
        
        actualizar_id_por_tasa_categoria: function(index) {
            // Aquí puedes agregar lógica adicional si es necesario
        }
    }
});



var app = new Vue({
    el: '#vue-content',
    data: {
        productos: [],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:global_pagina,
    },
    mounted: function(){
        this.get_all_categorias();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        show_modal_editar: async function (_id) {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando información...");
            
            appModal.ID = "";
            appModal.CLAVE_INTERNA_CATEGORIA = "";
            appModal.NOMBRE_CORTO_CATEGORIA = "";
            appModal.NOMBRE_LARGO_CATEGORIA = "";
            appModal.busqueda_producto_servicio = "";
            appModal.producto_servicio_seleccionado = null;
            appModal.unidad_medida = null;
            appModal.objeto_impuesto = null;
            
            try {
                await appModal.cargar_datos_impuestos();
                
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/categoria_by_id/?id='+_id);

                appModal.ID = response.data.data.ID;
                appModal.CLAVE_INTERNA_CATEGORIA = response.data.data.CLAVE_INTERNA_CATEGORIA;
                appModal.NOMBRE_CORTO_CATEGORIA = response.data.data.NOMBRE_CORTO_CATEGORIA;
                appModal.NOMBRE_LARGO_CATEGORIA = response.data.data.NOMBRE_LARGO_CATEGORIA;
                
                if (response.data.data.DESCRIPCION_PRODUCTO_SERVICIO) {
                    appModal.producto_servicio_seleccionado = {
                        DESCRIPCION: response.data.data.DESCRIPCION_PRODUCTO_SERVICIO,
                        CLAVE: response.data.data.CLAVE_PRODUCTO_SERVICIO
                    };
                    appModal.busqueda_producto_servicio = response.data.data.DESCRIPCION_PRODUCTO_SERVICIO;
                }
                
                appModal.unidad_medida = response.data.data.UNIDAD_MEDIDA;
                
                let impuesto_iva = appModal.impuestos_categoria.find(impuesto => impuesto.IMPUESTO === 'IVA');
                if (impuesto_iva) {
                    if (response.data.data.CLAVE_IMPUESTO) {
                        impuesto_iva.SELECTED = true;
                        impuesto_iva.TIPO_FACTOR = response.data.data.TIPO_FACTOR_IMPUESTO;
                        impuesto_iva.TASA_CUOTA_SELECTED = response.data.data.VALOR_ASIGNADO_IMPUESTO;
                        impuesto_iva.CLAVE_IMPUESTO = response.data.data.CLAVE_IMPUESTO;
                        
                        if (response.data.data.TIPO_FACTOR_IMPUESTO === 'Tasa' && !impuesto_iva.TASAS_CUOTAS) {
                            appModal.cargar_tasas_cuotas(appModal.impuestos_categoria.indexOf(impuesto_iva));
                        }
                    } else {
                        impuesto_iva.SELECTED = false;
                        impuesto_iva.TIPO_FACTOR = null;
                        impuesto_iva.TASA_CUOTA_SELECTED = null;
                        impuesto_iva.CLAVE_IMPUESTO = null;
                    }
                }
                
                appModal.objeto_impuesto = response.data.data.OBJETO_IMPUESTO;
                appModal.opcion = "editar";
                
                desbloquear_elemento("body");
                
                $("#modal-titulo").html('Editar categoría');
                $('a[href="#categoria_general"]').tab('show');
                $("#vue-modal-insertar-editar").modal('show');
            } catch (error) {
                desbloquear_elemento("body");
                Swal.fire("¡Error!", "No se pudo cargar la información de la categoría", "error");
            }
        },
        
        get_all_categorias: async function() {
            let th = this;

            if (global_busqueda == null) { //Cuando no hay búsqueda se obtienen todos los datos
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_categorias/')
                th.productos = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else{ //Cuando si hay búsqueda se solicita al servicio
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/buscar/productos/?b='+global_busqueda+'&p='+th.pagina_actual+'&c='+global_categoria)
                th.productos = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
            // console.log(th.total_de_paginas);
        },
        eliminar_registro: function(_id){
            let th = this;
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
                    axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/eliminar/categoria/', send_data
                        ).then(function(response) {
                            
                            Swal.fire(
                                "¡Eliminado!",
                                "El registro se ha eliminado",
                                "success"
                            );
                            th.get_all_categorias();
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
        calcular_margen(costo, precio) {
            return costo / precio * 100;
        }
    },
});

