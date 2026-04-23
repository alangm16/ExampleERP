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
        appSearch.ocultarTablas();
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
        PRECIO_VENTA:"",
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
        formato_precio_venta: function(){
            var numero = this.PRECIO_VENTA;
            numero = numero.replace(/[^0-9.]/g, '');
            // Limitar a la cantidad de decimales especificada
            var partes = numero.split('.');
            if (partes.length > 1) {
                partes[1] = partes[1].slice(0, 4);
                numero = partes.join('.');
            }
            this.PRECIO_VENTA = numero;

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
            th.PRECIO_VENTA = "";
            th.COSTO_COMPRA = "";
            th.EXISTENCIAS = "";

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/existencias/?id_producto='+th.ID+'&id_almacen='+th.ALMACEN);
            
            if (response.data.data.EXISTENCIAS) {
                th.EXISTENCIAS_ACTUALES = response.data.data.EXISTENCIAS;
                th.PRECIO_VENTA = response.data.data.PRECIO_VENTA;
                th.COSTO_COMPRA = response.data.data.COSTO_COMPRA;
            }
            else
            {
                response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+th.ID);
                th.EXISTENCIAS_ACTUALES = 0;
                th.PRECIO_VENTA = response.data.data.PRECIO_REFERENCIA;
                th.COSTO_COMPRA = response.data.data.COSTO_REFERENCIA;
            }
        },
        limpiar_campos: function () {
            this.ID = ""; //ID_PRODUCTO
            this.SKU =  "";
            this.NOMBRE =  "";
           
            this.ALMACEN = "";
            this.EXISTENCIAS = "";
            this.PRECIO_VENTA = "";
            this.COSTO_COMPRA = "";
            this.EXISTENCIAS_ACTUALES = "";

            $("#input-existencias").val("");
            $("#input-precio").val("");
            $("#input-costo").val("");
        },
        entrada_mercancia: function(){
            let th = this;
            let send_data = {
                ID_PRODUCTO : this.ID,
                ID_ALMACEN : this.ALMACEN,
                CANTIDAD_SUMA_EXISTENCIAS : $("#input-cantidad-entrada").val(),
                PRECIO_VENTA : $("#input-precio").val(),
                COSTO_COMPRA : $("#input-costo").val()
            };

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
        PREFIJO: "SKU",
        CONTADOR_SKU: 0,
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
        uso_elegido: null,
        UNIDAD_MEDIDA: "",
        CONVERTIBLE: 0,
        ID_PRODUCTO_HIJO: "",
        FACTOR_CONVERSION: "",


        lista_usos: [],
        lista_convertible: [],
        CONFIG: {},
        TIENE_PERMISO_SKU: false,

        lista_productos: [],
        lista_insumos: [],
        ES_COMPUESTO: false,
        insumo_Seleccionado: null,
        insumo_cantidad: null, 
        insumo_unidad: null,
        // --- Validación ---
        formInsumosValido: true,
        reglas_insumo: [
            v => !!v || 'Debe seleccionar un insumo'
        ],
        reglas_cantidad: [
            v => !!v || 'La cantidad es obligatoria',
            v => (v > 0) || 'La cantidad debe ser mayor a 0',
        ],
        reglas_unidad: [
        v => !!v || 'La unidad es obligatoria',
        ]
    },
    watch: {
        isConvertible: function(newValue) {
            if (!newValue) {
                this.ID_PRODUCTO_HIJO = null;
                this.FACTOR_CONVERSION = null;
                this.UNIDAD_MEDIDA = null;
            }
        },
    },
    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
        await this.get_all_usos();
       // await this.get_productos_no_convertibles();
        await this.cargar_lista_productos();
    },
    methods: {
        obtener_nombre_insumo_sku(_item) 
        {
            if (!_item) return '';   
            return `${_item.NOMBRE_PRODUCTO} - (${_item.SKU})`;
        },
        construir_sku_completo: function()
        {
            if(!this.TIENE_PERMISO_SKU)
            {
                return (this.SKU && this.SKU.trim() !== "") ? this.SKU.trim() : "";
            }

            let resto = (this.SKU && this.SKU.trim() !== "") ? this.SKU.trim() : "";
            
            if(resto)
            {
                if(this.opcion === "editar" && (!this.PREFIJO || this.PREFIJO.trim() === ""))
                {
                    return resto;
                }

                let prefijo = (this.PREFIJO && this.PREFIJO.trim() !== "") ? this.PREFIJO.trim() : "SKU";
                return prefijo + "-" + resto;
            }
            return "";
        },
        separar_sku: function(sku_completo)
        {
            if(!sku_completo || sku_completo.trim() === "")
            {
                return { prefijo: "", resto: "" };
            }
            
            let indice_guion = sku_completo.indexOf("-");
            if(indice_guion > 0)
            {
                return {
                    prefijo: sku_completo.substring(0, indice_guion),
                    resto: sku_completo.substring(indice_guion + 1)
                };
            }
            else
            {
                return { prefijo: "", resto: sku_completo };
            }
        },
        valida_sku: async function(){
            let th = this;
            let sku_completo = th.construir_sku_completo();
            
            if(!sku_completo || sku_completo.trim() === "")
            {
                return;
            }
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + sku_completo);
            if(response.data && response.data.data)
            {
                if(th.opcion === "insertar" || (th.opcion === "editar" && response.data.data.ID != th.ID))
                {
                    Swal.fire({
                        title: "¡Atención!",
                        text: "Ya existe un producto con este SKU: " + sku_completo,
                        icon: "warning",
                        confirmButtonText: "Aceptar"
                    });
                            th.SKU = "";
                }
            }
        },
        cargar_insumos_producto: async function(idProducto) {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/inventario/producto_insumo/?id_producto=${idProducto}`);
                if (response.data.response === "success") 
                {
                    this.lista_insumos = response.data.data;
                }
            } catch (error) {
                console.error("Error al cargar insumos:", error);
                toastr.error("Ocurrió un error al cargar los insumos del producto");
            }
        },
        get_all_usos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_usos_productos/');
            this.lista_usos = response.data.data;
        },
        getl_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            th.lista_proveedores = response.data.data;
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_categorias/');
            th.todas_categorias = response.data.data;
        },
        get_productos_no_convertibles: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/?conv='+th.CONVERTIBLE+'&sl='+1);
            th.lista_convertible = response.data.data;
        },
        get_configuracion_sku: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/configuracion_sku/');
            if(response.data && response.data.response === "success")
            {
                this.TIENE_PERMISO_SKU = (response.data.tiene_permiso == true || response.data.tiene_permiso == "true" || response.data.tiene_permiso == 1 || response.data.tiene_permiso == "1");
                
                if(response.data.data && Array.isArray(response.data.data))
                {
                    let prefijo_sku = response.data.data.find(item => item.CLAVE === "PREFIJO_SKU");
                    this.PREFIJO = prefijo_sku ? prefijo_sku.VALOR : "SKU";
                    
                    let contador_sku = response.data.data.find(item => item.CLAVE === "CONTADOR_SKU");
                    this.CONTADOR_SKU = contador_sku ? parseInt(contador_sku.VALOR) || 0 : 0;
                }
                else
                {
                    this.PREFIJO = "SKU";
                    this.CONTADOR_SKU = 0;
                }
            }
            else
            {
                this.TIENE_PERMISO_SKU = false;
                this.PREFIJO = "SKU";
                this.CONTADOR_SKU = 0;
            }
        },
        validar_y_generar_sku: async function()
        {
            if(!this.TIENE_PERMISO_SKU)
            {
                return true;
            }

            if(this.opcion === "editar")
            {
                if(this.SKU && this.SKU.trim() !== "")
                {
                    let sku_completo = this.construir_sku_completo();
                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + sku_completo);
                    
                    if(response.data && response.data.data)
                    {
                        if(response.data.data.ID != this.ID)
                        {
                            toastr.error("Ya existe un producto con el SKU: " + sku_completo);
                            return false;
                        }
                    }
                }
                return true;
            }

            let prefijo_usar = (this.PREFIJO && this.PREFIJO.trim() !== "") ? this.PREFIJO.trim() : "SKU";
            this.PREFIJO = prefijo_usar;

            if(this.SKU && this.SKU.trim() !== "")
            {
                let sku_completo = prefijo_usar + "-" + this.SKU.trim();
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + sku_completo);
                
                if(response.data && response.data.data)
                {
                    if(this.opcion === "insertar" || (this.opcion === "editar" && response.data.data.ID != this.ID))
                    {
                        toastr.error("Ya existe un producto con el SKU: " + sku_completo);
                        return false;
                    }
                }
                return true;
            }

            if(this.opcion !== "insertar" && this.opcion !== "editar")
            {
                return true;
            }

            let max_intentos = 1000;
            let intentos = 0;

            while(intentos < max_intentos)
            {
                let contador_entero = parseInt(this.CONTADOR_SKU || 0);
                let contador_formateado = String(contador_entero).padStart(6, '0');
                let sku_completo = prefijo_usar + "-" + contador_formateado;
                
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + sku_completo);
                
                if(response.data && response.data.data)
                {
                    if(this.opcion === "editar" && response.data.data.ID == this.ID)
                    {
                        this.SKU = contador_formateado;
                        this.CONTADOR_SKU = parseInt(this.CONTADOR_SKU || 0) + 1;
                        return true;
                    }
                    this.CONTADOR_SKU = parseInt(this.CONTADOR_SKU || 0) + 1;
                    intentos++;
                }
                else
                {
                    this.SKU = contador_formateado;
                    this.CONTADOR_SKU = parseInt(this.CONTADOR_SKU || 0) + 1;
                    return true;
                }
            }

            toastr.error("No se pudo generar un SKU único después de múltiples intentos");
            return false;
        },
        actualizar_prefijo_sku: async function()
        {
            let prefijo_usar = (this.PREFIJO && this.PREFIJO.trim() !== "") ? this.PREFIJO : "SKU";
            
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/configuracion_sku/', {
                CLAVE: "PREFIJO_SKU",
                VALOR: prefijo_usar
            });
            
            if(!response.data || response.data.response !== "success")
            {
                toastr.error("No se pudo actualizar el prefijo SKU en la base de datos");
            }
        },
        actualizar_contador_sku: async function()
        {
            let contador_entero = parseInt(this.CONTADOR_SKU) || 0;

            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/configuracion_sku/', {
                CLAVE: "CONTADOR_SKU",
                VALOR: contador_entero.toString()
            });
            
            if(!response.data || response.data.response !== "success")
            {
                toastr.error("No se pudo actualizar el contador SKU en la base de datos");
            }
        },
        limpiar_campos: function () {
            this.ID = ""; //ID_PRODUCTO
            this.PREFIJO = "SKU";
            this.CONTADOR_SKU = 0;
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
            this.CONVERTIBLE = "";
            this.UNIDAD_MEDIDA = "";
            this.ID_PRODUCTO_HIJO = "";
            this.FACTOR_CONVERSION = "";

            this.isConvertible = false;

            this.ES_COMPUESTO = false;  
            this.lista_insumos = [];    
            this.insumo_Seleccionado = null;  
            this.insumo_cantidad = 0;   
            this.insumo_unidad = null;   
    
            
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

            let sku_estaba_vacio = !this.SKU || this.SKU.trim() === "";
            let sku_valido = await th.validar_y_generar_sku();
            if(!sku_valido)
            {
                return;
            }

            let sku_final = th.construir_sku_completo();
            if(!sku_final || sku_final.trim() === "")
            {
                return toastr.error("El SKU no puede estar vacío");
            }

            if(this.CONFIG && this.CONFIG.CNT_GRL_PERMISO_FABRICACION && (this.PROVEEDOR == null || this.PROVEEDOR == ''))
                return toastr.error("Elige un proveedor");
            if(this.NOMBRE == null || this.NOMBRE == '')
                return toastr.error("Escribe un nombre");
            if(this.CATEGORIA == null || this.CATEGORIA == '')
                return toastr.error("Elige una categoría");
            let send_data = {
                ID_PRODUCTO : this.ID,
                SKU : sku_final,
                ID_CATEGORIA : this.CATEGORIA,
                ID_PROVEEDOR : this.PROVEEDOR,
                UMBRAL: this.UMBRAL,
                UMBRAL_MAX: this.UMBRAL_MAX,
                NOMBRE_PRODUCTO : this.NOMBRE,
                DESCRIPCION : this.DESCRIPCION,   
                USO: this.uso_elegido,
                UNIDAD_MEDIDA: this.UNIDAD_MEDIDA,
                CONVERTIBLE: this.isConvertible ? 1 : 0,
                ID_PRODUCTO_HIJO: this.ID_PRODUCTO_HIJO,
                FACTOR_CONVERSION: this.FACTOR_CONVERSION,
                ES_COMPUESTO: this.ES_COMPUESTO ? 1 : 0,
                INSUMOS: th.ES_COMPUESTO ? th.lista_insumos : [],
            };

            if (th.IMAGEN) {
                send_data.IMAGEN = th.IMAGEN;
            }
 
            
            if (th.opcion == "insertar"){
                axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/', send_data
                    ).then(async function(response) {
                        if(response.data.response === "success")
                        {                       
                            if(th.TIENE_PERMISO_SKU)
                            {
                                await th.actualizar_prefijo_sku();
                                await th.actualizar_contador_sku();
                            }
                            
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
                            if(th.TIENE_PERMISO_SKU && sku_estaba_vacio)
                            {
                                await th.actualizar_contador_sku();
                            }
                            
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

        eliminar_insumo: function(_index)
        {
            global_crear_swalfire_funcion_confirmado("¡Atención!", "¿Está seguro de eliminar el insumo?", "warning", "Eliminar", 
                function() {
                    appModalInsertEdit.lista_insumos[_index].ARCHIVADO = "1";
                    appModalInsertEdit.lista_insumos[_index].OPERACION = "ELIMINAR";
                }
            );
        },
    }
});

var appModalConversion = new Vue({
    el: "#vue-modal-conversion",
    data: {
        ID_PRODUCTO_PADRE: "",
        ID_ALMACEN: "",
        EXISTENCIAS: null,
        NOMBRE_PRODUCTO_PADRE: "",
        CANTIDAD: 0,

        ID_PRODUCTO_HIJO: "",
        NOMBRE_PRODUCTO_HIJO: "",
        SKU_PRODUCTO_HIJO: "",
        FACTOR_CONVERSION: ""
    },
    mounted: function(){
        // this.get_all_usos();
        // this.get_all_productos();
    },
    methods: {
        limpiar_campos: function() {
            this.ID_PRODUCTO_PADRE = "";
            this.ID_ALMACEN = "";
            this.EXISTENCIAS = null;
            this.NOMBRE_PRODUCTO_PADRE = "";
            this.CANTIDAD = 0;

            this.ID_PRODUCTO_HIJO = "";
            this.NOMBRE_PRODUCTO_HIJO = "";
            this.SKU_PRODUCTO_HIJO = "";
            this.FACTOR_CONVERSION = "";
        },
        conversion: function() {
            const data = {
                ID_PRODUCTO_PADRE: this.ID_PRODUCTO_PADRE,
                ID_ALMACEN: this.ID_ALMACEN,
                CANTIDAD: this.CANTIDAD
            };
            if (parseInt(this.CANTIDAD) > parseInt(this.EXISTENCIAS) || this.CANTIDAD <= 0)
            {
                global_crear_swalfire_sin_accion("¡Atención!", "Elige una cantidad válida para convertir", "warning", "Aceptar");
            }
            else 
            {
                axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/convertir_producto/', data
                    ).then(function(response) {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                        if(response.data.response === "success"){      
                            $("#vue-modal-conversion").modal('hide');
                            app.get_all_productos();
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
        uso: null,
        convertible: null,
        todas_categorias:[],
        todos_almacenes:[],
        lista_proveedores:[],
        lista_usos: [],

        CONFIG: {}
    },
    mounted: async function () {
        this.get_all_categorias();
        this.get_all_almacenes();
        this.getl_all_proveedores();
        this.get_all_usos();

        this.$nextTick(function () {
            this.ocultarTablas();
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
        get_all_usos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_usos_productos/');
            this.lista_usos = response.data.data;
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
        getl_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            th.lista_proveedores = response.data.data;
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
            await appModalInsertEdit.get_configuracion_sku();
            //await appModalInsertEdit.get_productos_no_convertibles();
            appModalInsertEdit.opcion = "insertar";
            $("#modal-titulo").html('Nuevo producto');
            await appModalInsertEdit.cargar_lista_productos();
            $("#vue-modal-insertar-editar").modal("show");
        },  
        
        generar_excel_existencias_bajas: async function () {
            try { 
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_alerta/');
        
                 
                if (response.data.response === "success") {
                    let datos = response.data.data;
                    
        
                    
                    if (datos.length === 0) {
                        Swal.fire({
                            title: "No hay datos",
                            text: "No se encontraron productos con existencias bajas.",
                            icon: "info",
                            confirmButtonText: "Aceptar"
                        });
                        return;
                    }
        
                     
                    let datosExcel = [
                        ["Producto", "Almacén", "Existencias", "Umbral Stock Bajo"]  
                    ];
        
                    // Llenar el array con los datos de la API
                    datos.forEach(producto => {
                        datosExcel.push([
                            producto.producto_nombre || 'No disponible',  // Fallback si no hay dato
                            producto.nombre_almacen || 'No disponible',  // Fallback
                            producto.existencias_actuales || 0,           // Fallback para evitar valores nulos
                            producto.umbral_stock_min || 0                  // Fallback
                        ]);
                    });
        
                    // Crear un nuevo libro de Excel
                    let wb = XLSX.utils.book_new();
                    let ws = XLSX.utils.aoa_to_sheet(datosExcel);  
        
                    
                    let wscols = [
                        { wch: 30 },  // Ancho de columna para "Producto"
                        { wch: 20 },  // Ancho de columna para "Almacén"
                        { wch: 15 },  // Ancho de columna para "Existencias"
                        { wch: 15 }   // Ancho de columna para "Umbral Stock"
                    ];
                    ws['!cols'] = wscols;
        
                     
                    XLSX.utils.book_append_sheet(wb, ws, "Existencias Bajas");
        
                     
                    XLSX.writeFile(wb, "Existencias_Bajas.xlsx");
        
                     
                    toastr.success("Archivo Excel generado correctamente.");
                } else {
                     
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "No se pudieron obtener los datos.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            } catch (error) { 
                console.error(error);
                Swal.fire({
                    title: "Error",
                    text: "Ocurrió un error al generar el reporte.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
        },
        
        generar_excel_existencias_altas: async function () {
            try { 
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_max/');
        
                if (response.data.response === "success") {
                    let datos = response.data.data;
                            
                    if (datos.length === 0) {
                        Swal.fire({
                            title: "No hay datos",
                            text: "No se encontraron productos con existencias altas.",
                            icon: "info",
                            confirmButtonText: "Aceptar"
                        });
                        return;
                    }
        
                     
                    let datosExcel = [
                        ["Producto", "Almacén", "Existencias", "Umbral Stock Max"]  
                    ];
        
                    // Llenar el array con los datos de la API
                    datos.forEach(producto => {
                        datosExcel.push([
                            producto.producto_nombre || 'No disponible',  // Fallback si no hay dato
                            producto.nombre_almacen || 'No disponible',  // Fallback
                            producto.existencias_actuales || 0,           // Fallback para evitar valores nulos
                            producto.umbral_stock_max || 0                    // Fallback
                        ]);
                    });
        
                    // Crear un nuevo libro de Excel
                    let wb = XLSX.utils.book_new();
                    let ws = XLSX.utils.aoa_to_sheet(datosExcel);  
        
                    
                    let wscols = [
                        { wch: 30 },  // Ancho de columna para "Producto"
                        { wch: 20 },  // Ancho de columna para "Almacén"
                        { wch: 15 },  // Ancho de columna para "Existencias"
                        { wch: 15 }   // Ancho de columna para "Umbral Stock"
                    ];
                    ws['!cols'] = wscols;
        
                     
                    XLSX.utils.book_append_sheet(wb, ws, "Existencias Altas");
        
                     
                    XLSX.writeFile(wb, "Existencias_Altas.xlsx");
        
                     
                    toastr.success("Archivo Excel generado correctamente.");
                } else {
                     
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "No se pudieron obtener los datos.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            } catch (error) { 
                console.error(error);
                Swal.fire({
                    title: "Error",
                    text: "Ocurrió un error al generar el reporte.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
        },
        
        
        descargar_inventario: async function(){
            app.generar_inventario();
        },

        ocultarTablas: function() {
            app.ocultarAlmacen = this.almacen ? true : false;
            app.ocultarProveedor = this.proveedor ? true : false;
            app.ocultarCategoria = this.categoria ? true : false;
        },
        mostrarProductosBajoUmbral: async function()
        {
            $("#vue-modal-productos-bajo-umbral").modal("show");

            await appModalBajoUmbral.get_all_productos();
            
        },

        mostrarProductosAltoUmbral: function() {
            appModalAltoUmbral.get_all_productos();
            $("#vue-modal-productos-alto-umbral").modal("show");
        }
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

       // productosBajoUmbral: [], // Aquí se almacenarán todos los productos bajo umbral
       // paginaActualBajoUmbral: 1, // Página actual para la modal de productos bajo umbral
       // tamañoPaginaBajoUmbral: 10, // Número de elementos por página en la modal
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
                    '&a='+appSearch.almacen+
                    '&pr='+appSearch.proveedor+
                    '&uso='+appSearch.uso+ 
                    '&conv=' + appSearch.convertible);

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
                    '&a=' + appSearch.almacen + 
                    '&pr=' + appSearch.proveedor + 
                    '&uso=' + appSearch.uso + 
                    '&conv=' + appSearch.convertible);
                th.productos = response.data.data.map(producto => ({
                    ...producto,
                    mostrarCaracteristicas: false // Inicializa mostrarCaracteristicas
                }));
                appSearch.total_de_resultados = response.data.total;
            }

            th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);
        },
       mostrarProductosBajoUmbral: async function () {
            let th = this;
            th.bloquear_elemento(document.body, '#000000', 0.2, null, null);
        
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_alerta/');
        
                if (response.data.response === "success") {
                    th.productosBajoUmbral = response.data.data || [];
                    th.paginaActualBajoUmbral = 1; // Reinicia la página actual
        
                    if (th.productosBajoUmbral.length > 0) {
                        th.mostrarDatosPaginaBajoUmbral(th.paginaActualBajoUmbral); // Muestra la primera página
                        $("#vue-modal-productos-bajo-umbral").modal("show");
                    } else {
                        Swal.fire({
                            title: "Información",
                            text: "No hay productos por debajo del umbral de stock.",
                            icon: "info",
                            confirmButtonText: "Aceptar"
                        });
                    }
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "No se pudieron obtener los productos bajo umbral de stock.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            } catch (error) {
                console.error(error);
        
                let errorMessage = "Ocurrió un error al obtener los productos bajo umbral de stock.";
                if (error.response) {
                    errorMessage += ` (Código: ${error.response.status})`;
                    if (error.response.data && error.response.data.message) {
                        errorMessage += `: ${error.response.data.message}`;
                    }
                }
        
                Swal.fire({
                    title: "Error",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            } finally {
                th.desbloquear_elemento(document.body);
            }
        },

        mostrarProductosAltoUmbral: async function () {
            let th = this;
            th.bloquear_elemento(document.body, '#000000', 0.2, null, null);
        
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_max/');
        
                if (response.data.response === "success") {
                    th.productosAltoUmbral = response.data.data || [];
                    th.paginaActualAltoUmbral = 1; // Reinicia la página actual
        
                    if (th.productosAltoUmbral.length > 0) {
                        th.mostrarDatosPaginaAltoUmbral(th.paginaActualAltoUmbral); // Muestra la primera página
                        $("#vue-modal-productos-alto-umbral").modal("show");
                    } else {
                        Swal.fire({
                            title: "Información",
                            text: "No hay productos por arriba del umbral de stock.",
                            icon: "info",
                            confirmButtonText: "Aceptar"
                        });
                    }
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "No se pudieron obtener los productos arriba umbral de stock.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            } catch (error) {
                console.error(error);
        
                let errorMessage = "Ocurrió un error al obtener los productos arriba umbral de stock.";
                if (error.response) {
                    errorMessage += ` (Código: ${error.response.status})`;
                    if (error.response.data && error.response.data.message) {
                        errorMessage += `: ${error.response.data.message}`;
                    }
                }
        
                Swal.fire({
                    title: "Error",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            } finally {
                th.desbloquear_elemento(document.body);
            }
        },


        mostrarDatosPaginaBajoUmbral: function (pagina) {
            let th = this;
            let inicio = (pagina - 1) * th.tamañoPaginaBajoUmbral;
            let fin = inicio + th.tamañoPaginaBajoUmbral;
            let datosPagina = th.productosBajoUmbral.slice(inicio, fin);
        
            // Limpia la tabla antes de agregar nuevos datos
            $("#tabla-productos-bajo-umbral tbody").empty();
        
            // Agrega los datos de la página actual a la tabla
            datosPagina.forEach(producto => {
                $("#tabla-productos-bajo-umbral tbody").append(`
                    <tr>
                        <td>${producto.producto_nombre}</td>
                        <td>${producto.nombre_almacen}</td>
                        <td>${producto.existencias_actuales}</td>
                        <td>${producto.umbral_stock}</td>
                    </tr>
                `);
            });
        
            // Actualiza los controles de paginación
            th.actualizarControlesPaginacionBajoUmbral();
        },

        mostrarDatosPaginaAltoUmbral: function (pagina) {
            let th = this;
            let inicio = (pagina - 1) * th.tamañoPaginaAltoUmbral;
            let fin = inicio + th.tamañoPaginaAltoUmbral;
            let datosPagina = th.productosAltoUmbral.slice(inicio, fin);
        
            // Limpia la tabla antes de agregar nuevos datos
            $("#tabla-productos-alto-umbral tbody").empty();
        
            // Agrega los datos de la página actual a la tabla
            datosPagina.forEach(producto => {
                $("#tabla-productos-alto-umbral tbody").append(`
                    <tr>
                        <td>${producto.producto_nombre}</td>
                        <td>${producto.nombre_almacen}</td>
                        <td>${producto.existencias_actuales}</td>
                        <td>${producto.umbral_stock_max}</td>
                    </tr>
                `);
            });
        
            // Actualiza los controles de paginación
            th.actualizarControlesPaginacionAltoUmbral();
        },

        actualizarControlesPaginacionBajoUmbral: function () {
            let th = this;
            let totalPaginas = Math.ceil(th.productosBajoUmbral.length / th.tamañoPaginaBajoUmbral);
        
            // Limpia los controles de paginación
            $("#controles-paginacion-bajo-umbral").empty();
        
            // Agrega botón "Anterior"
            $("#controles-paginacion-bajo-umbral").append(`
                <button class="btn btn-secondary mr-2" ${th.paginaActualBajoUmbral === 1 ? 'disabled' : ''} onclick="app.mostrarDatosPaginaBajoUmbral(${th.paginaActualBajoUmbral - 1})">
                    Anterior
                </button>
            `);
        
            // Agrega botón "Siguiente"
            $("#controles-paginacion-bajo-umbral").append(`
                <button class="btn btn-secondary" ${th.paginaActualBajoUmbral === totalPaginas ? 'disabled' : ''} onclick="app.mostrarDatosPaginaBajoUmbral(${th.paginaActualBajoUmbral + 1})">
                    Siguiente
                </button>
            `);
        },

        actualizarControlesPaginacionAltoUmbral: function () {
            let th = this;
            let totalPaginas = Math.ceil(th.productosAltoUmbral.length / th.tamañoPaginaAltoUmbral);
        
            // Limpia los controles de paginación
            $("#controles-paginacion-alto-umbral").empty();
        
            // Agrega botón "Anterior"
            $("#controles-paginacion-alto-umbral").append(`
                <button class="btn btn-secondary mr-2" ${th.paginaActualAltoUmbral === 1 ? 'disabled' : ''} onclick="app.mostrarDatosPaginaAltoUmbral(${th.paginaActualAltoUmbral - 1})">
                    Anterior
                </button>
            `);
        
            // Agrega botón "Siguiente"
            $("#controles-paginacion-alto-umbral").append(`
                <button class="btn btn-secondary" ${th.paginaActualAltoUmbral === totalPaginas ? 'disabled' : ''} onclick="app.mostrarDatosPaginaAltoUmbral(${th.paginaActualAltoUmbral + 1})">
                    Siguiente
                </button>
            `);
        },
        
        alternar_visibilidad: function (producto, event) 
        {
            // Cambiar la visibilidad de las características
            if ((producto.CARACTERISTICAS && producto.CARACTERISTICAS.length > 0) || (producto.CONVERTIBLE == "1" && this.CONFIG.CNT_GRL_PERMISO_FABRICACION))
            {
                this.$set(producto, 'mostrarCaracteristicas', event.target.checked);
            }
        },
        show_modal_conversion: async function (_producto_padre) 
        {
            appModalConversion.limpiar_campos();
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+_producto_padre);
            appModalConversion.ID_PRODUCTO_PADRE = response.data.data.ID;
            appModalConversion.NOMBRE_PRODUCTO_PADRE = response.data.data.NOMBRE_PRODUCTO;
            appModalConversion.EXISTENCIAS = response.data.data.EXISTENCIAS;
            appModalConversion.ID_ALMACEN = response.data.data.ID_ALMACEN;
            
            appModalConversion.ID_PRODUCTO_HIJO = response.data.data_convertible.ID_PRODUCTO_HIJO;
            appModalConversion.FACTOR_CONVERSION = response.data.data_convertible.FACTOR_CONVERSION;
            let response_hijo = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+appModalConversion.ID_PRODUCTO_HIJO);
            appModalConversion.SKU_PRODUCTO_HIJO = response_hijo.data.data.SKU;
            appModalConversion.NOMBRE_PRODUCTO_HIJO = response_hijo.data.data.NOMBRE_PRODUCTO;
            $("#vue-modal-conversion").modal("show");
        },
        show_modal_editar: async function (_id) 
        {
            appModalInsertEdit.limpiar_campos();
            await appModalInsertEdit.get_all_categorias();
            await appModalInsertEdit.getl_all_proveedores();
            await appModalInsertEdit.get_configuracion_sku();
            //await appModalInsertEdit.get_productos_no_convertibles();
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_id/?id='+_id);

            appModalInsertEdit.ID = response.data.data.ID;            
            
            if(appModalInsertEdit.TIENE_PERMISO_SKU)
            {
                let sku_separado = appModalInsertEdit.separar_sku(response.data.data.SKU);
                if(sku_separado.prefijo && sku_separado.prefijo.trim() !== "")
                {
                    appModalInsertEdit.PREFIJO = sku_separado.prefijo;
                    appModalInsertEdit.SKU = sku_separado.resto;
                }
                else
                {
                    appModalInsertEdit.PREFIJO = "";
                    appModalInsertEdit.SKU = response.data.data.SKU || "";
                }
            }
            else
            {
                appModalInsertEdit.SKU = response.data.data.SKU || "";
            }
            appModalInsertEdit.CATEGORIA = response.data.data.ID_CATEGORIA;
            appModalInsertEdit.PROVEEDOR = response.data.data.ID_PROVEEDOR;
            appModalInsertEdit.UMBRAL = response.data.data.UMBRAL_STOCK_MIN || 0;
            appModalInsertEdit.UMBRAL_MAX = response.data.data.UMBRAL_STOCK_MAX || 0;
            appModalInsertEdit.ES_COMPUESTO = response.data.data.ES_COMPUESTO == 1;
            appModalInsertEdit.NOMBRE = response.data.data.NOMBRE_PRODUCTO;
            appModalInsertEdit.DESCRIPCION = response.data.data.DESCRIPCION;
            appModalInsertEdit.IMAGEN = response.data.data.IMAGEN;
            appModalInsertEdit.uso_elegido = response.data.data.USO;
            appModalInsertEdit.CONVERTIBLE = response.data.data.CONVERTIBLE;
            appModalInsertEdit.UNIDAD_MEDIDA = response.data.data.UNIDAD_MEDIDA;
            appModalInsertEdit.isConvertible = appModalInsertEdit.CONVERTIBLE == 1 ? 1 : 0;

            if(response.data.data_convertible != null)
            {
                appModalInsertEdit.ID_PRODUCTO_HIJO = response.data.data_convertible.ID_PRODUCTO_HIJO;
                appModalInsertEdit.FACTOR_CONVERSION = response.data.data_convertible.FACTOR_CONVERSION;
            }
            appModalInsertEdit.ES_COMPUESTO = parseInt(response.data.data.ES_COMPUESTO) == 1 ? true : false;

            // Colocamos la imagen que está en el servidor, solamente si existe en la BD
            if (appModalInsertEdit.IMAGEN) 
            {
                $("#image-wrapper-producto").css("background-image",`url('${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${appModalInsertEdit.IMAGEN}')`);    
            }
        
            // Cargar insumos si es producto compuesto
            if (appModalInsertEdit.ES_COMPUESTO) 
            {
                await appModalInsertEdit.cargar_lista_productos();
                await appModalInsertEdit.cargar_insumos_producto(_id);
            }

            appModalInsertEdit.opcion = "editar";

            $("#modal-titulo").html('Editar producto');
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
        show_modal_merma: async function(_id_producto, _id_almacen, _sku_producto, _nombre_producto) {

            appModalMerma.abrir_modal(_id_producto, _id_almacen, _sku_producto, _nombre_producto);
            appModalMerma.get_all_almacenes();
            $('#vue-modal-merma').modal('show');
        },
        marcar_agotado_individual: function(_id){
            Swal.fire({
                title: "¿Estás seguro que deseas marcar este producto como agotado?",
                text: "El producto será marcado como agotado pero mantendrá su historial",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, marcarlo como agotado"
            }).then(function(result) {
                if (result.value) {
                    axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/marcar_agotado/?ID='+_id
                        ).then(function(response) {
                            if(response.data.response == "success")
                            {
                                Swal.fire({
                                        title: response.data.title,
                                        html:  response.data.message,
                                        icon: response.data.response,
                                }).then(function(response){
                                    location.reload();
                                });
                                
                            }
                            else
                            {
                                Swal.fire({
                                    title: response.data.title,
                                    html:  response.data.message,
                                    icon: response.data.response,
                                }).then(function(response){
                                    location.reload();
                                });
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
        eliminar_registro: function(_id){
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
                    axios.delete(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/?ID='+_id
                        ).then(function(response) {
                            if(response.data.response == "success")
                            {
                                Swal.fire({ 
                                        title: response.data.title,
                                        html:  response.data.message,
                                        icon: response.data.response,
                                }).then(function(response){
                                    location.reload();
                                });
                                
                            }
                            else
                            {
                                Swal.fire({
                                    title: response.data.title,
                                    html:  response.data.message,
                                    icon: response.data.response,
                                }).then(function(response){
                                    location.reload();
                                });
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

        generar_inventario: async function()
        {
            let th = this;
            this.bloquear_elemento(document.body, '#000000', 0.7, null, "Procesando");
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/inventario/almacenes/?id_almacen='+appSearch.almacen+'&id_categoria='+appSearch.categoria+'&id_proveedor='+appSearch.proveedor);
            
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
                    name: 'Inventario'
                }
            });
        },

        ver_detalles_producto: function(_id_producto, _operation)
        {
            $("#id_producto").val(_id_producto);

            const nombre_pestania = 'producto_perfil_' + _id_producto + '_' + Date.now();
            const pesania_nueva = window.open('about:blank', nombre_pestania);

            if (!pesania_nueva) {
                toastr.warning('No se pudo abrir la pestaña. Revisa si tu navegador bloqueó popups.');
                return;
            }

            $('#form-operaciones-externas').attr("action", "./?view=kubotix_inventario-producto-perfil&operation=" + _operation);
            $('#form-operaciones-externas').attr("target", nombre_pestania);

            document.querySelector('#form-operaciones-externas').submit();

            pesania_nueva.addEventListener('load', () => {
                try {
                    let url_nueva_pestania = new URL(pesania_nueva.location.href);
                    url_nueva_pestania.searchParams.delete('operation');
                    pesania_nueva.history.replaceState(null, '', url_nueva_pestania.toString());
                } catch (e) {}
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

var appModalBajoUmbral = new Vue({
    el: '#vue-modal-productos-bajo-umbral',
    data: {
        productos: [],
        inventario:[],
        users:[],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:1,

    },
    mounted: function(){
        // this.get_all_productos();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_all_productos: async function() {
            let th = this;
            bloquear_elemento("#vue-modal-productos-bajo-umbral", '#000000', 0.2, null, null);
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_alerta/');
            th.productos = response.data.data || [];
            desbloquear_elemento("#vue-modal-productos-bajo-umbral");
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

        exportar_excel: async function()
        {
            appSearch.generar_excel_existencias_bajas();
        },

        exportar_excel_altas: async function()
        {
            appSearch.generar_excel_existencias_altas();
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


var appModalAltoUmbral = new Vue({
    el: '#vue-modal-productos-alto-umbral',
    data: {
        productos: [],
        productosPorPagina: 10,
        paginaActual: 1
    },
    computed: {
        totalPaginas() {
            return Math.ceil(this.productos.length / this.productosPorPagina);
        },
        productosPaginaActual() {
            const inicio = (this.paginaActual - 1) * this.productosPorPagina;
            const fin = inicio + this.productosPorPagina;
            return this.productos.slice(inicio, fin);
        },
        inicioPagina() {
            return (this.paginaActual - 1) * this.productosPorPagina;
        },
        finPagina() {  // Corregido el nombre de la propiedad (antes era finPagina)
            const fin = this.inicioPagina + this.productosPorPagina;
            return fin > this.productos.length ? this.productos.length : fin;
        }
    },
    methods: {
        get_all_productos: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/stock_max/');
            th.productos = response.data.data || [];
            th.paginaActual = 1; // Resetear a la primera página
        },
        
        paginaAnterior() {
            if (this.paginaActual > 1) {
                this.paginaActual--;
            }
        },
        
        paginaSiguiente() {
            if (this.paginaActual < this.totalPaginas) {
                this.paginaActual++;
            }
        },
        
        exportar_excel_altas: async function() {
            appSearch.generar_excel_existencias_altas();
        },
        
        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message) {
            let block_options = {};
            if(_overlayColor) block_options.overlayColor = _overlayColor;
            if(_opacity) block_options.opacity = _opacity;
            if(_state) block_options.state = _state;
            if(_message) block_options.message = _message;
            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj) {
            KTApp.unblock(_obj);
        }
    }
});
 
var appModalMerma = new Vue({
    el: "#app-modal-merma",
    data: {
        ID_PRODUCTO: null,
        ID_ALMACEN: null,
        SKU: "",
        NOMBRE: "",
        almacen: "",
        todos_almacenes: [],
        cantidad: 0,
        comentarios: "",
        loading: false,
        lista_archivos: [],
        control_numero_archivo: 0,

    },
    computed: {
        formValido() {
            return this.ID_ALMACEN !== "" && this.ID_ALMACEN !== null && this.cantidad > 0 && this.comentarios && this.comentarios.trim() !== "";
        }
    },
methods: {
        get_all_almacenes: async function() {
            // Tu código actual está bien
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
                this.todos_almacenes = response.data.data;
            }
            catch (error) {
                Swal.fire({
                    title: "Error",
                    text: "No se pudieron cargar los almacenes",
                    icon: "error"
                });
            }
        },
        abrir_modal: function(_id_producto, _id_almacen, _sku, _nombre_producto){
            this.ID_PRODUCTO = _id_producto;
            this.ID_ALMACEN = _id_almacen;
            this.SKU = _sku;
            this.NOMBRE = _nombre_producto;
            this.cantidad = 0;
            this.comentarios = "";
            this.loading = false;
            this.lista_archivos = [];
            this.control_numero_archivo = 0;

        },

        registrar_merma: async function()
        {
            bloquear_elemento('body', '#000000', 0.7, null, null);

            if (!this.formValido) {
                Swal.fire("Error", "Por favor complete todos los campos requeridos", "error");
                return;
            }

            this.loading = true;
            
            try
            {
                // Subir imágenes primero si existen
                const uploadPromises = [];

                // Recorre los Dropzones existentes y crea una promesa para cada subida de archivo
                for(var index = 0; index < this.lista_archivos.length; index ++)
                {
                    if(this.lista_archivos[index].DROPZONE)
                    {
                        const uploadPromise = new Promise((resolve, reject) => {
                            this.lista_archivos[index].DROPZONE.options.autoProcessQueue = false; // Desactiva la subida automática
                    
                            this.lista_archivos[index].DROPZONE.options.maxfilesexceeded = function (file) {
                                this.removeFile(file);
                                reject(new Error("Ya no se pueden agregar más archivos"));
                            };
                    
                            this.lista_archivos[index].DROPZONE.on("success", function (file, response) {
                                resolve(response.filename);
                            });
                    
                            this.lista_archivos[index].DROPZONE.on("error", function (file, errorMessage) {
                                reject(new Error(errorMessage));
                            });
                    
                            this.lista_archivos[index].DROPZONE.processQueue(); // Inicia la subida del archivo en el Dropzone actual
                        });
                    
                        uploadPromises.push(uploadPromise);
                    }
                }

                let mensaje = null;
                const filenames = await Promise.all(uploadPromises);
                this.lista_archivos.forEach((archivo, index) => {
                    if(archivo.NOMBRE_REPOSITORIO === '' || archivo.NOMBRE_REPOSITORIO == null) {
                        mensaje = 'El archivo ' + (index + 1) + " no se pudo subir correctamente";
                        return;
                    }
                });
                if(mensaje != null)
                {
                    return toastr.error(mensaje);
                }
                let archivos_registro = this.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));

                // Preparar datos para registrar la merma
                const payload = {
                    SKU: this.SKU,
                    ID_PRODUCTO: this.ID_PRODUCTO,
                    ID_ALMACEN: this.ID_ALMACEN,
                    CANTIDAD: this.cantidad,
                    COMENTARIOS: this.comentarios,
                    ARCHIVOS: archivos_registro
                };

                // Registrar la merma
                const response = await axios.post(
                    GLOBAL_APISERVER + '/private/kubotix/inventario/productos/salida_mercancia_merma/',
                    payload
                );

                if (response.data.response === "success") {
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    })
                }
                else {
                    throw new Error(response.data.message || "Error al registrar la merma");
                }
            }
            catch (error)
            {
                console.error("Error:", error);
                Swal.fire({
                    title: "Error",
                    html: error.message || "Ocurrió un error al registrar la merma",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
            finally {
                this.loading = false;
                $('#vue-modal-merma').modal('hide');
                await app.get_all_productos();
                desbloquear_elemento('body');
            }

            
        },
        agregar_archivo: function()
        {
            let index = this.lista_archivos.length;
            this.lista_archivos.push({IDENTIFICADOR: '', NOMBRE_REPOSITORIO: '', ID: '', CONTROL: this.control_numero_archivo++});
            bloquear_elemento('body', '#000000', 0.5, 'primary', 'Preparando');
            this.$nextTick(() => {
                this.lista_archivos[index].DROPZONE = this.get_generic_dropzone(this.lista_archivos[index].CONTROL, index);
            });
            desbloquear_elemento('body');
        },

        quitar_archivo: function(_index)
        {
            this.$nextTick(() => {
                    delete this.lista_archivos[_index].DROPZONE; 
                    this.$forceUpdate();
                    this.lista_archivos.splice(_index, 1);
                });
            
        },

        limpiar_dropzone: function(_index)
        {
            this.lista_archivos[_index].DROPZONE.removeAllFiles();
        },

        get_generic_dropzone: function(_id_control, _index)
        {
            let th = this;
            Dropzone.autoDiscover = false;
            return new Dropzone (   "#dropzone-archivo-"+_id_control,
                                    {
                                        url: GLOBAL_APISERVER + "/private/kubotix/inventario/upload_archivos/?folder=g",
                                        paramName: "myFile",
                                        autoProcessQueue: false, 
                                        acceptedFiles: ".jpg, .jpeg, .png, .gif",
                                        maxFiles: 1,
                                        headers: {
                                            'token': GLOBAL_TOKEN,
                                            'sesion': GLOBAL_SESION
                                        },
                                        maxfilesexceeded: function(file) {
                                            this.removeFile(file);
                                            return toastr.error("Ya no se pueden agregar más archivos, para agregar otro archivo da clic en el botón [+ Añadir]");
                                        },
                                        success: function(file, response)
                                        {
                                            //th.lista_archivos[_index].NOMBRE_REPOSITORIO = response.filename;
                                            const index = th.lista_archivos.findIndex(archivo => archivo.CONTROL === _id_control);
                                            th.lista_archivos[index].NOMBRE_REPOSITORIO = response.filename;
                                        }
                                    }
                                );
        },
        identificador_extension(_identificador, _nombre_en_repo) {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
        },
    }
});