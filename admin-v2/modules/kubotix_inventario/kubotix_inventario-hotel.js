axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

if (typeof XLSX === 'undefined') {
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.4/xlsx.full.min.js';
    script.onload = () => {
        console.log('SheetJS cargado correctamente.');
    };
    document.head.appendChild(script);
}

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

Vue.filter('moneda', function (value) {
    if (!value) {
        return "-";
    }
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    if (!value) {
        return "-";
    }
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        //appSearch.ocultarTablas();
        appSearch.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appModalEntradaMercancia = new Vue({
    el: "#vue-modal-entrada-mercancia",
    data: {
        todos_almacenes:[],

        ID:"",
        SKU: "",
        NOMBRE: "",

        ALMACEN:"",
        EXISTENCIAS:"",
        COSTO_COMPRA:"",

        EXISTENCIAS_ACTUALES: "",
        
    },
    mounted: async function(){
        $("#input-existencias").inputmask('integer', {
            numericInput: true,
        });
    },
    methods: {
        get_all_almacenes: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            th.todos_almacenes = response.data.data;
        },
        formato_costo_compra: function(){
            var numero = this.COSTO_COMPRA;
            numero = numero.replace(/[^0-9.]/g, '');
            // Limitar a la cantidad de decimales especificada
            var partes = numero.split('.');
            if (partes.length > 1) {
                partes[1] = partes[1].slice(0, 4);
                numero = partes.join('.');
            }
            this.COSTO_COMPRA = numero;

        },
        get_existencias_actuales: async function(){
            let th = this;
            th.EXISTENCIAS_ACTUALES = "";
            th.COSTO_COMPRA = "";
            th.EXISTENCIAS = "";

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/existencias/?id_producto='+th.ID+'&id_almacen='+th.ALMACEN);
            
            if (response.data.data.EXISTENCIAS) {
                th.EXISTENCIAS_ACTUALES = response.data.data.EXISTENCIAS;
                th.COSTO_COMPRA = response.data.data.COSTO_COMPRA;
            }
            else
            {
                response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+th.ID);
                th.EXISTENCIAS_ACTUALES = 0;
                th.COSTO_COMPRA = response.data.data.COSTO_REFERENCIA;
            }
        },
        limpiar_campos: function () {
            this.ID = ""; //ID_PRODUCTO
            this.SKU =  "";
            this.NOMBRE =  "";
           
            this.ALMACEN = "";
            this.EXISTENCIAS = "";
            this.COSTO_COMPRA = "";
            this.EXISTENCIAS_ACTUALES = "";

            $("#input-existencias").val("");
            $("#input-costo").val("");
        },
        entrada_mercancia: function(){
            let th = this;
            let send_data = {
                ID_PRODUCTO : this.ID,
                ID_ALMACEN : this.ALMACEN,
                CANTIDAD_SUMA_EXISTENCIAS : $("#input-cantidad-entrada").val(),
                COSTO_COMPRA : $("#input-costo").val()
            };

            if(send_data.CANTIDAD_SUMA_EXISTENCIAS <0)
                return toastr.error("Las existencias no pueden ser menor a cero");

            axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/entrada_mercancia/', send_data
                ).then(function(response) {
                    if(response.data.response === "success"){                       
                        Swal.fire({
                            title: response.data.message,
                            text: "Ahora tienes " + response.data.existencias +  " existencias en el inventario",
                            icon: "success",
                            comfirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#vue-modal-entrada-mercancia").modal('hide');
                                app.get_all_productos();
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
        },
    }
});

var appModalSalidaMercancia = new Vue({
    el: "#vue-modal-salida-mercancia",
    data: {
        ID_PRODUCTO: "",
        SKU: "",
        NOMBRE: "",
        ALMACEN: "",
        ID_ALMACEN: "",
        EXISTENCIAS_ACTUALES: "",
        CANTIDAD_SALIDA: "0",
        COMENTARIOS: "",
    },
    mounted: function(){
    },
    methods: {
        limpiar_campos: function ()
        {
            this.ID_PRODUCTO =  "";
            this.SKU =  "";
            this.NOMBRE =  "";
            this.ALMACEN = "";
            this.ID_ALMACEN = "";
            this.EXISTENCIAS_ACTUALES = "";
            this.CANTIDAD_SALIDA = "0";
            this.COMENTARIOS = "";
        },
        guardar_salida_mercancia: async function()
        {
            let th = this;
            let send_data = {
                ID_PRODUCTO: th.ID_PRODUCTO,
                ID_ALMACEN: th.ID_ALMACEN,
                CANTIDAD_SALIDA: th.CANTIDAD_SALIDA,
                COMENTARIOS: th.COMENTARIOS
            }
            if(this.EXISTENCIAS_ACTUALES - this.CANTIDAD_SALIDA <0)
                return toastr.error("Cantidad de salida inválida");
            axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/salida_mercancia/', send_data
                ).then(function(response) {
                    if(response.data.response === "success")
                    {                       
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: "success",
                            comfirmButtonText: "Aceptar"
                        }).then(result => {
                            if (result.isConfirmed) 
                            {
                                $("#vue-modal-salida-mercancia").modal('hide');
                                app.get_all_productos();
                            }
                        })
                    }
                    else
                    {
                        Swal.fire({
                            title: response.data.title,
                            html:  response.data.message,
                            icon: response.data.response,
                            comfirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error){
                    Swal.fire({
                        title: "¡Error inesperado!",
                        html:  error,
                        icon: "error",
                        comfirmButtonText: "Aceptar"
                    });
                }
            );
        }
    }
});

var appModalInsertEdit = new Vue({
    el: "#vue-modal-insertar-editar",
    vuetify: new Vuetify(),
    data: {
        todas_categorias:[],
        lista_proveedores: [],
        kt_img_producto:null,

        opcion:"", //puede ser "insertar" o "editar",
        isConvertible:false,
        ID:"",
        SKU: "",
        IMAGEN: "",
        CATEGORIA: "",
        PROVEEDOR: "",
        UMBRAL: "",
        UMBRAL_MAX: "",
        NOMBRE: "",
        DESCRIPCION:"",
        ALMACEN:"",
        EXISTENCIAS:"",
        PRECIO_VENTA:"",
        COSTO_COMPRA:"",


        CONFIG: {},


        // --- Validación ---

        reglas_cantidad: [
            v => !!v || 'La cantidad es obligatoria',
            v => (v > 0) || 'La cantidad debe ser mayor a 0',
        ],
        reglas_unidad: [
        v => !!v || 'La unidad es obligatoria',
        ]
    },
    watch: {
    },
    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
       // await this.get_productos_no_convertibles();
        await this.cargar_lista_productos();

    },
    methods: {
        valida_sku: async function(){
            let th = this;
            if (th.opcion == "insertar"){
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku='+th.SKU);
                if (response.data.data.response = "error") {
                    th.limpiar_campos();
                    Swal.fire({
                        title: "¡Atención!",
                        text: "Ya existe un producto con este SKU",
                        icon: "warning",
                        comfirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.SKU = "";
                        }
                    });
                }
            }
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_categorias/');
            th.todas_categorias = response.data.data;
        },
        getl_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            th.lista_proveedores = response.data.data;
        },
        limpiar_campos: function () {
            this.ID = ""; //ID_PRODUCTO
            this.SKU =  "";
            this.CATEGORIA =  "";
            this.PROVEEDOR =  "";
            this.UMBRAL = "";
            this.UMBRAL_MAX = "";
            this.NOMBRE =  "";
            this.DESCRIPCION = "";
            this.ALMACEN = "";
            this.EXISTENCIAS = "";
            this.PRECIO_VENTA = "";
            this.COSTO_COMPRA = "";
            this.UNIDAD_MEDIDA = ""; 
    
            
            this.uso_elegido = null;
            this.kt_img_producto.cancel.click();
        },
        subir_imagen: function(imagen_){
            let formData = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0) {
                return;
            }

            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;   
            var newFile = new File([imagen[0]], newName, {type: "image/webp", lastModified: imagen[0].lastModified});
            if (imagen.length > 0) {
                formData.append('myFile', newFile);
            }

            //Subimos la imagen al repositorio y nos regresa el nombre de la imagen
            return axios.post(GLOBAL_APISERVER + `/private/kubotix/inventario/upload_by_name/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    return response.data.filename
                } else {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        guardar: async function(){
            let th = this;

            if(document.querySelector(`[name="input_imagen_producto"]`).files.length !== 0) {
                // Subimos una imagen solamente si el usuario seleccionó una nueva imagen
                th.IMAGEN = await th.subir_imagen("input_imagen_producto");
            }
            /*if(this.CONFIG)
                return toastr.error("No se permite");*/
            if(this.UMBRAL <0 || this.UMBRAL_MAX <0)
                return toastr.error("El umbral no puede ser menor a cero");

            let send_data = {
                ID_PRODUCTO : this.ID,
                SKU : this.SKU,
                ID_CATEGORIA : this.CATEGORIA,
                ID_PROVEEDOR : this.PROVEEDOR,
                UMBRAL: this.UMBRAL,
                UMBRAL_MAX: this.UMBRAL_MAX,
                NOMBRE_PRODUCTO : this.NOMBRE,
                DESCRIPCION : this.DESCRIPCION   
            };

            if (th.IMAGEN) {
                send_data.IMAGEN = th.IMAGEN;
            }
 
            
            if (th.opcion == "insertar"){
                axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/', send_data
                    ).then(async function(response) {
                        if(response.data.response === "success")
                        {                       
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            });

                            setTimeout(() => {
                                Swal.close();
                            }, 1500);

                            $("#vue-modal-insertar-editar").modal('hide');
                            await app.get_all_productos();
                        }
                        else{
                            Swal.fire({
                                title: response.data.title,
                                html:  response.data.message,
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
            else if (th.opcion == "editar"){
                send_data.ID = th.ID;
                axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/', send_data
                    ).then(async function(response) {
                        if(response.data.response === "success")
                        {                          
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            });

                            setTimeout(() => {
                                Swal.close();
                            }, 1500);

                            $("#vue-modal-insertar-editar").modal('hide');
                            await app.get_all_productos();
                        }
                        else{
                            Swal.fire({
                                title: response.data.title,
                                html:  response.data.message,
                                icon: response.data.response,
                                comfirmButtonText: "aceptar"
                            });
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            
        },
        
        cargar_lista_productos: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/inventario/lista_producto_insumos/');
            this.lista_productos = response.data.data;
        },

        agregar_insumo: function()
        {
            const esValido = this.$refs.formInsumos.validate();

            if (!esValido) 
                return;

            const producto = this.insumo_Seleccionado;

            if(producto)
            {
                const insumo_existente = this.lista_insumos.find(insumo => insumo.ID_PRODUCTO_INSUMO === producto.ID && insumo.ARCHIVADO === "0");
                if (insumo_existente) 
                {
                    global_crear_swalfire_sin_accion("¡Atención!", "El insumo ya está agregado", "warning", "Aceptar");
                    setTimeout(() => {
                        Swal.close();
                    }, 2000);
                }
                else
                {
                    this.lista_insumos.push(
                    {
                        "ID": null,
                        ID_PRODUCTO_INSUMO: producto.ID,
                        SKU: producto.SKU,
                        NOMBRE_PRODUCTO: producto.NOMBRE_PRODUCTO,
                        CANTIDAD_NECESARIA: this.insumo_cantidad,
                        UNIDAD_MEDIDA: this.insumo_unidad,
                        ARCHIVADO: "0",
                        OPERACION: "INSERTAR"
                    });

                    global_crear_swalfire_sin_accion("¡Atención!", "Insumo agregado correctamente", "success", "Aceptar");

                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                    
                }
                // Reiniciar campos
                this.insumo_Seleccionado = null;
                this.insumo_cantidad = null;
                this.insumo_unidad = null;

                this.$nextTick(() => { 
                    this.$refs.formInsumos.resetValidation();
                });
                    
            }
        },
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        categoria:"",
        almacen:"",
        todas_categorias:[],
        todos_almacenes:[],

    },
    mounted: async function () {
        this.get_all_categorias();
        this.get_all_almacenes();

        this.$nextTick(function () {
            //this.ocultarTablas();
        });

        await this.get_all_config();

    },
    methods: {
        get_all_config: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/all_variables/');
            this.CONFIG = response.data.data;
            appModalInsertEdit.CONFIG = this.CONFIG;
            app.CONFIG = this.CONFIG;

        },
        ejecutar_busqueda: async function(){
            app.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            app.get_all_productos();
            app.desbloquear_elemento('body');
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_categorias/');
            th.todas_categorias = response.data.data;
        },
        get_all_almacenes: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            th.todos_almacenes = response.data.data;
        },
        show_modal_insertar: async function () {
            appModalInsertEdit.limpiar_campos();
            await appModalInsertEdit.get_all_categorias();
            await appModalInsertEdit.getl_all_proveedores();
            //await appModalInsertEdit.get_productos_no_convertibles();
            appModalInsertEdit.opcion = "insertar";
            $("#modal-titulo").html('Nuevo artículo');
            await appModalInsertEdit.cargar_lista_productos();
            $("#vue-modal-insertar-editar").modal("show");
        },  
        
        descargar_inventario: async function(){
            app.generar_inventario();
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        productos: [],
        inventario:[],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:1,

        ocultarCategoria: false,
        ocultarAlmacen: false,
        ocultarProveedor: false,

        CONFIG: {},
    },
    mounted: function(){
        this.get_all_productos();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    computed: {
        anchoColumnas(){
            const ancho = [];
            !this.ocultarAlmacen ? ancho.push(30) : undefined,
            !this.ocultarProveedor ? ancho.push(35) : undefined,
            !this.ocultarCategoria ? ancho.push(35) : undefined,
            ancho.push(20, 50, 14, 15);
            return ancho.join(',');
        }
    },
    methods: {
        get_all_productos: async function() {
            let th = this;
 
            if(appSearch.busqueda === "" || appSearch.busqueda == null){
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/?p='+th.pagina_actual+
                    '&c='+appSearch.categoria+
                    '&a='+appSearch.almacen);

                if (response.data.response === "ok") {
                    th.productos = response.data.data.map(producto => ({
                        ...producto,
                        mostrarCaracteristicas: false // Inicializa mostrarCaracteristicas
                    }));
                    appSearch.total_de_resultados = response.data.total;
                    th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
                }
            } else {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/buscar/productos/?b=' + appSearch.busqueda + 
                    '&p=' + th.pagina_actual + 
                    '&c=' + appSearch.categoria + 
                    '&a=' + appSearch.almacen);
                th.productos = response.data.data.map(producto => ({
                    ...producto,
                    mostrarCaracteristicas: false // Inicializa mostrarCaracteristicas
                }));
                appSearch.total_de_resultados = response.data.total;
            }

            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
        },
        show_modal_editar: async function (_id) 
        {
            appModalInsertEdit.limpiar_campos();
            await appModalInsertEdit.get_all_categorias();
            await appModalInsertEdit.getl_all_proveedores();
            //await appModalInsertEdit.get_productos_no_convertibles();
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+_id);

            appModalInsertEdit.ID = response.data.data.ID;            
            appModalInsertEdit.SKU = response.data.data.SKU;
            appModalInsertEdit.CATEGORIA = response.data.data.ID_CATEGORIA;
            appModalInsertEdit.PROVEEDOR = response.data.data.ID_PROVEEDOR;
            appModalInsertEdit.UMBRAL = response.data.data.UMBRAL_STOCK_MIN || 0;
            appModalInsertEdit.UMBRAL_MAX = response.data.data.UMBRAL_STOCK_MAX || 0;
            appModalInsertEdit.NOMBRE = response.data.data.NOMBRE_PRODUCTO;
            appModalInsertEdit.DESCRIPCION = response.data.data.DESCRIPCION;
            appModalInsertEdit.IMAGEN = response.data.data.IMAGEN;

            // Colocamos la imagen que está en el servidor, solamente si existe en la BD
            if (appModalInsertEdit.IMAGEN) 
            {
                $("#image-wrapper-producto").css("background-image",`url('${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${appModalInsertEdit.IMAGEN}')`);    
            }

            appModalInsertEdit.opcion = "editar";

            $("#modal-titulo").html('Editar artículo');
            $("#vue-modal-insertar-editar").modal("show");
        },
        show_modal_entrada_mercancia: function (_id_producto, _sku_producto, _nombre_producto) {
            appModalEntradaMercancia.limpiar_campos();
            appModalEntradaMercancia.get_all_almacenes();
            appModalEntradaMercancia.ID = _id_producto;
            appModalEntradaMercancia.SKU = _sku_producto;
            appModalEntradaMercancia.NOMBRE = _nombre_producto;

            $("#vue-modal-entrada-mercancia").modal("show");
        },
        show_modal_salida_mercancia: async function (_id_producto, _sku_producto, _nombre_producto, _almacen, _existencias, _id_almacen) {
            appModalSalidaMercancia.limpiar_campos();
            appModalSalidaMercancia.ID_PRODUCTO = _id_producto;
            appModalSalidaMercancia.ID_ALMACEN = _id_almacen;
            appModalSalidaMercancia.SKU = _sku_producto;
            appModalSalidaMercancia.NOMBRE = _nombre_producto;
            appModalSalidaMercancia.ALMACEN = _almacen;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/existencias/?id_producto='+_id_producto+'&id_almacen='+_id_almacen);
            appModalSalidaMercancia.EXISTENCIAS_ACTUALES = response.data.data.EXISTENCIAS ?? (_existencias?? 0);
            
            $("#vue-modal-salida-mercancia").modal("show");
        },
       
        mover_pagina: async function(_p){
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.get_all_productos();
            this.desbloquear_elemento(document.body);
        },
        format_date(_f){
            if (_f) {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },
        calcular_margen(costo, precio) {
            return ((precio - costo) / precio) * 100;
        },
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },
        
        ver_detalles_producto: function(_id_producto, _operation)
        {
            $("#id_producto").val(_id_producto);
            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-articulo-perfil&operation="+_operation);
            document.querySelector('#form-operaciones-externas').submit();
        },

        generar_inventario: async function()
        {
            let th = this;
            this.bloquear_elemento(document.body, '#000000', 0.7, null, "Procesando");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/inventario/almacenes/hotel/?id_almacen='+appSearch.almacen+'&id_categoria='+appSearch.categoria);
            
            if(response.data.response == "error")
            {
                Swal.fire({
                    title: "¡Lo sentimos!",
                    html: "Lo sentimos, por el momento el servicio no se encuentra disponible.<br> Intente recargar la página y vuelva a intentarlo o contacte a su administrador. <br> Código: "+  (response.data.data.CODIGO?? "Desconocido") + "<br> Mensaje: " + (response.data.data.MENSAJE?? "Problema con los servicios"),
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
            else
            {
                this.inventario = response.data.data;

                this.$nextTick(() => {
                    th.exportar_excel();
                })
                
            }
            this.desbloquear_elemento(document.body);
        },

        exportar_excel: async function()
        {
            toastr.success("En breve se descargará el excel de tu inventario");
            let table = document.getElementById("tabla-inventario");
            
            let nombreArchivo = "";
            if(this.ocultarAlmacen == true || this.ocultarProveedor == true || this.ocultarCategoria == true){
                nombreArchivo = "Mi inventario ["
                if (this.ocultarCategoria) {
                    const categoria = document.getElementById('selectCategoria');
                    let categoriaTexto = categoria.options[categoria.selectedIndex].text;
                    nombreArchivo += categoriaTexto;
                }
                if (this.ocultarAlmacen) {
                    const almacen = document.getElementById('selectAlmacen');
                    let almacenTexto = almacen.options[almacen.selectedIndex].text;
                    nombreArchivo += (this.ocultarCategoria) ? (", " + almacenTexto) : (almacenTexto);;
                }
                if (this.ocultarProveedor) {
                    const proveedor = document.getElementById('selectProveedor');
                    let proveedorTexto = proveedor.options[proveedor.selectedIndex].text;
                    nombreArchivo += (this.ocultarCategoria || this.ocultarAlmacen) ? (", " + proveedorTexto) : (proveedorTexto);
                }
                
                nombreArchivo += "]";
            }
            else
            {
                nombreArchivo = "Inventario de todos mis almacenes"
            }
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombreArchivo += `_${dia}-${mes}-${anio}`;
            await TableToExcel.convert(table, {
                name: 'Inventario de'+ (appSearch.almacen == ""? " todos mis almacenes" : " almacen " + appSearch.almacen) + '.xlsx',
                name: nombreArchivo + ".xlsx",
                sheet: {
                    name: 'Inventario',
                    freeze:{
                        row: 1,
                    }
                }
            });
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
