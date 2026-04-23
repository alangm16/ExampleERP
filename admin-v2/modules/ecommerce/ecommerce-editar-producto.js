axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProducto: true,
        button_quitar_imagen: false,
        activo: true,
        id: null,
        imagen: null,
        urlImagen: '',
        nombre: "",
        permalink: "",
        caption: "",
        alternativo: "",
        descripcion_larga: null,
        editor_descripcion: "",
        existencias: "",
        sku: "",
        categorias: [],
        op_categoria_selected: {selected: null},
        precio_original: null,
        precio: "",
        etiquetas: null,
        errors_inputs: [],
        url: '',
        id_producto: null,
        moneda: null,
       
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
        this.verificar_variante();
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
        },
        producto_activo: async function  (){
           
            put_data ={
                ACTIVO: this.activo,
                ID:this.id
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/ecommerce/producto/activo/`,
                put_data
            ).then( response => {
              
             } )

        },
        obtener_producto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/ecommerce/producto/?id='+this.id
                )
            .then(response => {
                let producto = response.data.data;
               console.log(producto);
                this.editor_descripcion.setData( producto.DESCRIPCION );
                this.imagen = producto.IMAGEN;
                this.urlImagen = producto.URL_IMAGEN_META;
                if(this.imagen !== null && this.imagen != " " && this.imagen != '') {                    
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                this.nombre = producto.NOMBRE;
                this.activo=parseInt(producto.ACTIVO);
                this.caption = producto.CAPTION_IMAGEN;
                this.alternativo = producto.ALT_IMAGEN;
                this.op_categoria_selected.selected = producto.CATEGORIA;
                this.permalink = producto.PERMALINK;
                this.existencias = producto.EXISTENCIAS;
                this.sku = producto.SKU;
                this.precio = producto.PRECIO;
                this.precio_original = producto.PRECIO_ORIGINAL;
                this.etiquetas.addTags(producto.ETIQUETAS.split(","));
                this.moneda = producto.MONEDA;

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
                GLOBAL_APISERVER + '/private/ecommerce/categorias/'
                )
            .then(response => {
                this.categorias = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
         verificar_variante: async function() {
            var variantes = document.getElementById("variantes");
            let th = this;
            axios
            axios
                .get(GLOBAL_APISERVER + '/private/ecommerce/variantes_producto/?id=' + id_producto)
                .then(response => { 
                if(response.data.response == "error"){
        variantes.style.display = "none";
                }else{
        variantes.style.display = "block";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        verificar_datos_adicionales: async function() {
            var datos = document.getElementById("datos");
            let th = this;
            axios
            .get(GLOBAL_APISERVER + "/private/ecommerce/caracteristicas/")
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
                PRECIO_FLOAT: this.precio ? parseFloat(this.precio.replace(/,/g,"")) : 0.00,
                PRECIO_ORIGINAL: this.precio_original,
                EXISTENCIAS: this.existencias,
                SKU: this.sku,
                DESCRIPCION: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
                ETIQUETAS: this.etiquetas.value.map(function(elem){return elem.value;}).join(", "),
                CATEGORIA: this.op_categoria_selected.selected,
                MONEDA: this.moneda   
            }
            console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/ecommerce/producto/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        th.errors_inputs = [];
                        Swal.fire("¡Excelente!", "Producto Creado", "success");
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
                    th.id_producto = response.data.id;
                })
                .catch(function(error){
                    console.log(error);
                });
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
                PRECIO_ORIGINAL: this.precio_original,
                EXISTENCIAS: this.existencias,
                SKU: this.sku,
                DESCRIPCION: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
                ETIQUETAS: this.etiquetas.value.map(function(elem){return elem.value;}).join(", "),
                CATEGORIA: this.op_categoria_selected.selected,
                MONEDA: this.moneda                
            }
            console.log(put_data);
            await axios.put(GLOBAL_APISERVER + '/private/ecommerce/producto/', put_data
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        $("#imagen").css({ 'background-image' : '' });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Producto Actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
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
        },     
        subir_imagen:function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;
            if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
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
        guardar_y_continuar: async function() {
            await this.guardar_producto();
            location.href = `./?view=ecommerce-datos-adicionales&menu=ecommerce-productos&id=${this.id_producto}`;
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
            this.cantidad = 1;
            this.acceso_directo_select = {selected: null};
            this.categoria = {selected: null};
            this.caracteristicas = null;
            this.adquisicion = {selected: null};
            this.tipo_costo = {selected: null};
            this.valor_costo = null;
            this.moneda = null;
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_producto(); }

            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=ecommerce-editar-producto&menu=ecommerce-productos"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=ecommerce-productos&menu=ecommerce-productos"; }
            
        },
    }
});