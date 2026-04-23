axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProducto: true,
        button_quitar_imagen: false,
        activo: true,
        id: null,
        id_nueva_propiedad: 0, 
        imagen: null,
        nombre: "",
        permalink: "",
        caption: "",
        alternativo: "",
        descripcion_larga: null,
        editor_descripcion: "",
        existencias: "",
        sku: "",
        categorias: [],
        categorias2: [],
        op_categoria_selected: {selected: null},
        op_categoria_selected_2: {selected: null},
        precio_original: "",
        precio: "",
        precio2: "",
        etiquetas: null,
        errors_inputs: [],
        url: '',
       
    },
    mounted: function() { // init
        let th = this;
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
        // set autosize textareas
        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);
        //input masks
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 1, rightAlign: false });
        $(".txt-numero").inputmask({ alias : "numeric", min: 0, rightAlign: false });
        //Métodos
        // Valida si hay un Id
        this.obtener_categorias();
        this.obtener_categorias_2();

        //this.verificar_variante();
        this.verificar_datos_adicionales();
        if(id) {
            this.id = id;
            this.vistaNuevoProducto = false;
            this.obtener_producto();
        }
        BalloonEditor
            .create( document.querySelector( '#textarea_descripcion' ) )
            .then( editor => {
                // console.log( editor );
                this.editor_descripcion = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
            var tag_control = document.querySelector('#input_etiquetas');
            this.etiquetas = new Tagify(tag_control);

            let arrows;
            if (KTUtil.isRTL()) {
                arrows = {
                 leftArrow: '<i class="la la-angle-right"></i>',
                 rightArrow: '<i class="la la-angle-left"></i>'
                }
            } else {
                arrows = {
                 leftArrow: '<i class="la la-angle-left"></i>',
                 rightArrow: '<i class="la la-angle-right"></i>'
                }
            }
        $("#clevercloud-loading").hide();
    },
    methods: {
        crear_permalink(){
            this.permalink=this.nombre.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'')
            axios
            .get(
                GLOBAL_APISERVER + '/private/bienes-raices/comprobar/permalink/?permalink='+this.permalink
                )
            .then(response => {
                console.log(response.data.data);
                if(response.data.response == "error"){
                    this.permalink = response.data.data;
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        producto_activo: async function  (){
           
            put_data ={
                ACTIVO: this.activo,
                ID:this.id
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/bienes-raices/producto/activo/`,
                put_data
            ).then( response => {
              
             } )

        },
        obtener_producto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/bienes-raices/producto/?id='+this.id
                )
            .then(response => {
                let producto = response.data.data;
               // console.log(producto);
                this.editor_descripcion.setData( producto.DESCRIPCION );
                this.imagen = producto.IMAGEN;
                if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                this.nombre = producto.NOMBRE;
                this.activo=parseInt(producto.ACTIVO);
                this.op_categoria_selected.selected = producto.CATEGORIA;
                this.op_categoria_selected_2.selected = producto.CATEGORIA_2;
                this.permalink = producto.PERMALINK;
                this.sku = producto.SKU;
                this.existencias = producto.EXISTENCIAS;
                this.precio = producto.PRECIO;
                this.precio2 = producto.PRECIO_2;
                this.precio_original = producto.PRECIO_ORIGINAL;
            })
            .catch(function (error) {
                console.log(error);
            });

            axios.get(GLOBAL_APISERVER + '/public/website/sitio/').then(response => {
                if(response.data.data['LINK_PRODUCTO'] != '')
                    this.url = response.data.data['LINK_PRODUCTO'] + this.permalink
            });
        },
        obtener_categorias: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/bienes-raices/categorias/'
                )
            .then(response => {
                this.categorias = response.data.data;


            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_categorias_2: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/bienes-raices/categorias/'
                )
            .then(response => {
                this.categorias2 = response.data.data;


            })
            .catch(function (error) {
                console.log(error);
            });
        },
        verificar_datos_adicionales: async function() {
            var datos = document.getElementById("datos");
            let th = this;
            axios
            .get(GLOBAL_APISERVER + "/private/bienes-raices/caracteristicas/")
            .then(response =>{
                if(response.data.response == "error"){
        datos.style.display = "none";
                }else{
        datos.style.display = "block";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_producto:async function(opcion) {
            let th = this;
            await this.subir_imagen();
            let post_data = {
                IMAGEN: this.imagen,
                NOMBRE: this.nombre,
                PERMALINK: this.permalink,
                PRECIO: this.precio,
                PRECIO_2: this.precio2,
                SKU: this.sku,
                PRECIO_FLOAT: this.precio ? parseFloat(this.precio.replace(/,/g,"")) : 0.00,
                PRECIO_FLOAT_2: this.precio2 ? parseFloat(this.precio2.replace(/,/g,"")) : 0.00,
                DESCRIPCION: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
                CATEGORIA: this.op_categoria_selected.selected,   
                CATEGORIA_2: this.op_categoria_selected_2.selected   

            }

            if (post_data.CATEGORIA == post_data.CATEGORIA_2) {
                Swal.fire(
                    'Espera un momento',
                    'Las categorias son iguales',
                    'error');                
            } else {      
            //console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/bienes-raices/producto/', post_data
                ).then(function(response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        th.id_nueva_propiedad = response.data.data;
                        th.errors_inputs = [];                        
                        toastr.success("Propiedad creada con éxito");
                        $("#imagen").css({ 'background-image' : '' });
                        th.opciones(opcion);
                    }
                    else if (response.data.response === 'warning') {
                        const {message, errors} = response.data;
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
            }
        },
        editar_producto: async function(opcion){
            let th = this;
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
            }else{
                await this.subir_imagen();
            }
            let put_data = {
                ID: this.id,
                IMAGEN: this.imagen,
                NOMBRE: this.nombre,
                PERMALINK: this.permalink,
                PRECIO: this.precio,
                PRECIO_FLOAT: parseFloat(this.precio.replace(/,/g,"")),
                PRECIO_2: this.precio2,
                PRECIO_FLOAT_2: parseFloat(this.precio2.replace(/,/g,"")),
                PRECIO_ORIGINAL: this.precio_original,
                EXISTENCIAS: this.existencias,
                SKU: this.sku,
                DESCRIPCION: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
                CATEGORIA: this.op_categoria_selected.selected,
                CATEGORIA_2: this.op_categoria_selected_2.selected                
               
            }
            if (put_data.CATEGORIA == put_data.CATEGORIA_2) {
                Swal.fire(
                    'Espera un momento',
                    'Las categorias son iguales',
                    'error');
            } else {     
            //console.log(put_data);
            await axios.put(GLOBAL_APISERVER + '/private/bienes-raices/producto/', put_data
                ).then(function(response) {
                    //console.log(response)
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        $("#imagen").css({ 'background-image' : '' });
                        toastr.success("Propiedad actualizada con éxito");
                        th.opciones(opcion);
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
        },
        subir_imagen: async function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;

            //Compresión imagen
            var imagenCompress = await new Promise((resolve, reject) => {
                new Compressor(imagen_producto[0], {
                    quality: 0.6,
                    success: resolve,
                    error: reject
                });
            });
            //Convertir de tipo Blob a File
            let imagenCompressFile = new File([imagenCompress], imagenCompress.name, { type: imagenCompress.type });
            

            if (imagen_producto.length > 0) {
                formData.append('myFile', imagenCompressFile);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.imagen = response.data.filename;
                    //console.log(th.imagen);
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        limpiar_campos: function(){
            $('[data-action="cancel"]').click();
            this.imagen = null;
            this.sku = "";
            this.nombre = "";
            this.permalink = "";
            this.etiquetas = null;
            this.descripcion_corta = null;
            this.descripcion_larga = null;
            this.precio = "";
            this.precio2 = "";
            this.cantidad = 1;
            this.acceso_directo_select = {selected: null};
            this.categoria = {selected: null};
            this.categoria2 = {selected: null};
            this.caracteristicas = null;
            this.adquisicion = {selected: null};
            this.tipo_costo = {selected: null};
            this.valor_costo = null;
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { 
                if(this.id_nueva_propiedad != 0){
                    return location.href ="./?view=bienes-raices-editar-propiedad&menu=bienes-raices-propiedades&id="+this.id_nueva_propiedad;
                }else{

                }
            }
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=bienes-raices-editar-propiedad&menu=bienes-raices-propiedades"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=bienes-raices-propiedades&menu=bienes-raices-propiedades"; }
            
        },
    }
});