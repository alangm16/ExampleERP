axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProducto: true,
        ubicacion: $("#dropdownSucursal").attr("ubicacion"),
        accesos_directos: [],
        button_quitar_imagen: false,
        id_producto: null,
        imagen: null,
        sku: "",
        nombre: "",
        descripcion: null,
        precio: "",
        cantidad: 1,
        acceso_directo_select: { selected: null },
        categorias: [],
        categoria: { selected: 'Cafetería' },
        //variables editoria 
        editoriales: [],
        editorial: "",
        op_editorial: '',
        nuevoEditorial: false,
        //variables proveedor
        proveedores: [],
        proveedor: "",
        op_proveedor: '',
        nuevoProveedor: false,
        adquisicion: { selected: null },
        tipo_costo: { selected: null },
        valor_costo: null,
        limite: 5,
        cantidad_no_contable: false,
        codigo_barras: null,
        autor: "",
    },
    mounted: async function() {
        


        let th = this;
        let skuBarras;
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image': '' });
            $("#image-wrapper").css("background-position", `center`);
        });
        // set autosize textareas
        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);
        //input masks
        $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
        $(".txt-numero").inputmask({ alias: "numeric", min: 0, rightAlign: false });
        //Métodos
        this.obtener_proveedores();
        this.obtener_categorias();
        this.obtener_editoriales();
        this.obtener_accesos_directos();
        this.init();

        //Funciones para los selects de Provedor y Editorial
        $('#op_proveedor').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });
        $('#op_proveedor').on("change", function (e) { 
            th.op_proveedor = $(this).val();
        });

        $('#op_editorial').select2({
        placeholder: "Selecciona una opción",
        width: "100%",
        language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });
        $('#op_editorial').on("change", function (e) { 
            th.op_editorial = $(this).val();
        });

        // Valida si hay un Id
        if (id_producto) {
            this.id_producto = id_producto;
            this.vistaNuevoProducto = false;
            await this.obtener_producto();
            await this.generar_barras(this.sku);

        }

        if (window.location.href.includes("producto_datos_entrada")) {
            document.getElementById("datosGenerales").className = " nav-link";
            document.getElementById("producto_datos_generales").className = "tab-pane px-7";
            document.getElementById("datosEntrada").className = " nav-link active";
            document.getElementById("producto_datos_entradas").className = "tab-pane show active px-7";
        } else if (window.location.href.includes("producto_datos_adquisicion")) {
            document.getElementById("datosGenerales").className = " nav-link";
            document.getElementById("producto_datos_generales").className = "tab-pane px-7";
            document.getElementById("datosAdquisicion").className = " nav-link active";
            document.getElementById("producto_datos_adquisicion").className = "tab-pane show active px-7";
        }

    },
    methods: {

        init: function () {
            if (KTUtil.isRTL()) {
                arrows = {
                    leftArrow: '<i class="la la-angle-right"></i>',
                    rightArrow: '<i class="la la-angle-left"></i>',
                };
            } else {
                arrows = {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                };
            }
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/ubicaciones_user/')
                .then((response) => {
                    if (typeof response.data.data === 'undefined') {
                        if (typeof this.ubicacion != 'undefined') {
                            location.replace(
                                './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=0'
                            );
                        }
                        Swal.fire(
                            '¡Atención!',
                            'Contacta a tu administrador para asignarte sucursales',
                            'warning'
                        );
                    } else {
                        if (!this.ubicacion) {
                            if (response.data.data.length > 1) {
                                $('#modal-permisos-a-ubicacion').modal('show');
                            } else {
                                location.replace(
                                    './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=' +
                                        response.data.data[0]['ID']
                                );
                            }
                        }
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },


        obtener_categorias: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/categorias/')
                .then(response => {
                    this.categorias = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_editoriales: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/editoriales/')
                .then(response => {
                    this.editoriales = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_proveedores: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/proveedores/')
                .then(response => {
                    this.proveedores = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_accesos_directos: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/shortcuts/')
                .then(response => {
                    this.accesos_directos = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_producto: async function() {
            let th = this;
            await axios
                .get(
                    GLOBAL_APISERVER + '/private/inventario/producto/?ubi=' + this.ubicacion + '&id=' + this.id_producto
                )
                .then(response => {
                    console.log(response);
                    let producto = response.data.data;
                    this.imagen = producto.IMAGEN;
                    if (this.imagen !== null) {
                        $("#imagen").css({ 'background-image': '' });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)
                            .css("background-position", `center`);
                    }
                    this.sku = producto.SKU;
                    this.nombre = producto.NOMBRE;
                    this.descripcion = producto.DESCRIPCION;
                    this.precio = producto.PRECIO;
                    this.cantidad = producto.CANTIDAD;
                    this.acceso_directo_select.selected = producto.ACCESO_DIRECTO_INV;
                    this.categoria.selected = producto.CATEGORIA;
                    this.adquisicion.selected = producto.ADQUISICION;
                    this.tipo_costo.selected = producto.TIPO_COSTO;
                    this.valor_costo = producto.VAL_COSTO;
                    this.limite = producto.LIMITE;
                    this.cantidad_no_contable = producto.CONTABLE == 'T';
                    if (!this.cantidad_no_contable) {
                        this.on_change_cantidad_no_contable()
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        guardar_producto: async function(opcion) {
            let th = this;
            let caracteristicas = null;
            let proveedorSeleccionado = this.op_proveedor;
            let editorialSeleccionado = this.op_editorial;
            let editorialCorrecto = false, proveedorCorrecto = false;  

            switch (this.categoria.selected) {
                case 'Librería':
                    caracteristicas = JSON.stringify({
                        EDITORIAL: this.nuevoEditorial == true ? this.editorial : editorialSeleccionado,
                        AUTOR: this.autor,
                        PROVEEDOR: this.nuevoProveedor == true ? this.proveedor : proveedorSeleccionado,
                    });
                    break;
                case 'Cafetería':
                    caracteristicas = JSON.stringify({
                        PROVEEDOR: this.nuevoProveedor == true ? this.proveedor : proveedorSeleccionado,
                    });
                    break;
                default:
                    caracteristicas = null;
            };
            verificarCaracteristicas = JSON.parse(caracteristicas); 

            await this.subir_imagen();
            let post_data = {
                IMAGEN: this.imagen,
                SKU: this.sku,
                NOMBRE: this.nombre,
                DESCRIPCION: this.descripcion !== "" ? this.descripcion : null,
                CARACTERISTICAS: caracteristicas,
                PRECIO_SUGERIDO: this.precio,
                ACCESO_DIRECTO_INV: this.acceso_directo_select.selected,
                CATEGORIA: this.categoria.selected
            }
            if(this.categoria.selected == "Librería") {
                if(this.nuevoProveedor == true) {
                    (this.proveedor == "") ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'El nombre del proveedor no puede estar vacio',
                    }) 
                    : proveedorCorrecto = true; 
                } else {
                    (proveedorSeleccionado == "" || proveedorSeleccionado == null) ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Por favor selecciona el proveedor',
                    })  
                    : proveedorCorrecto = true; 
                }
                if(this.nuevoEditorial == true) {
                    (this.editorial == "") ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'El nombre de la editorial no puede estar vacio',
                    })  
                    : editorialCorrecto = true; 
                } else {
                    (editorialSeleccionado == "" || editorialSeleccionado == null) ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Por favor selecciona la editorial',
                    }) 
                    : editorialCorrecto = true; 
                }
            }
            if(this.categoria.selected == "Cafetería") {
                if(this.nuevoProveedor == true) {
                    (this.proveedor == "") ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'El nombre del proveedor no puede estar vacio',
                    }) 
                    : proveedorCorrecto = true; 
                } else {
                    (proveedorSeleccionado == "" || proveedorSeleccionado == null) ? 
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Por favor selecciona el proveedor',
                    })  
                    : proveedorCorrecto = true; 
                }
            }
            if((editorialCorrecto == true && proveedorCorrecto == true) || this.categoria.selected != "Librería") { 
                 await axios.post(GLOBAL_APISERVER + '/private/inventario/producto/', post_data).then(function(response) {
                    if (response.data.response == "success") {
                        th.guardar_existencias(response.data.id, "success", opcion, "");
                    } else if (response.data.response === "warning") {
                        th.guardar_existencias(response.data.id, "warning", opcion, response.data.message);
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });   
            }
        },
        guardar_existencias: async function(id_producto, status, opcion, mensaje) {
            let th = this;
            let put_data_existencias = {
                ID_PRODUCTO: id_producto,
                PRECIO: this.precio,
                ADQUISICION: this.adquisicion.selected,
                TIPO_COSTO: this.tipo_costo.selected,
                VAL_COSTO: this.valor_costo,
                ID_UBICACION: this.ubicacion,
                CANTIDAD: this.cantidad,
                LIMITE: this.limite,
                CONTABLE: this.cantidad_no_contable ? 'T' : 'F'
            }

            if (put_data_existencias.TIPO_COSTO == 'porcentaje') put_data_existencias.VAL_COSTO = (put_data_existencias.VAL_COSTO/100); 

            console.log(put_data_existencias); 

            if(put_data_existencias.TIPO_COSTO == 'porcentaje' && put_data_existencias.VAL_COSTO > 100) return toastr.error("El porcentaje no puede ser mayor a 100%");            

                await axios.post(GLOBAL_APISERVER + '/private/inventario/existencia/', put_data_existencias).then(function(response) {
                    if (status == "success") {
                        Swal.fire("¡Excelente!", "Producto Guardado", "success");
                        $("#imagen").css({ 'background-image': '' });
                        th.opciones(opcion);
                    } else if (status === "warning") {
                        Swal.fire({
                            title: "¡Atención!",
                            text: mensaje,
                            icon: "warning",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            } else {
                                th.opciones(opcion);
                            }
                        })
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        editar_producto: async function(opcion) {
            let th = this;
            if (this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0) {
                this.imagen = null;
            } else {
                await this.subir_imagen();
            }
            let put_data_producto = {
                ID: this.id_producto,
                IMAGEN: this.imagen,
                SKU: this.sku,
                NOMBRE: this.nombre,
                DESCRIPCION: this.descripcion !== "" ? this.descripcion : null,
                PRECIO_SUGERIDO: this.precio,
                ACCESO_DIRECTO_INV: this.acceso_directo_select.selected,
                CATEGORIA: this.categoria.selected,
                // PRECIO: this.precio,
                // ADQUISICION : this.adquisicion.selected,
                // TIPO_COSTO : this.tipo_costo.selected,
                // VAL_COSTO : this.valor_costo,
                // ID_UBICACION: this.ubicacion,
                // CANTIDAD: this.cantidad,
                // LIMITE: this.limite,
                // CONTABLE: this.cantidad_no_contable ? 'T' : 'F'
            }
            console.log(put_data_producto);
            await axios.put(GLOBAL_APISERVER + '/private/inventario/producto/', put_data_producto).then(function(response) {
                    if (response.data.response === "success") {
                        th.editar_existencias();
                        $("#imagen").css({ 'background-image': '' });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Producto Actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            } else {
                                th.opciones(opcion);
                            }
                        })
                    } else if (response.data.response === "warning") {
                        Swal.fire({
                            title: "¡Atención!",
                            text: response.data.message,
                            icon: "warning",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            } else {
                                th.opciones(opcion);
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        editar_existencias: async function(opcion) {
            let th = this;
            let put_data_existencias = {
                ID_PRODUCTO: this.id_producto,
                PRECIO: this.precio,
                ADQUISICION: this.adquisicion.selected,
                TIPO_COSTO: this.tipo_costo.selected,
                VAL_COSTO: this.valor_costo,
                ID_UBICACION: this.ubicacion,
                CANTIDAD: this.cantidad,
                LIMITE: this.limite,
                CONTABLE: this.cantidad_no_contable ? 'T' : 'F'
            }
            await axios.put(GLOBAL_APISERVER + '/private/inventario/existencia_by_producto/', put_data_existencias).then(function(response) {})
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_imagen: function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen"]').files.length === 0) {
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
                    if (response.data.response === "ok") {
                        th.imagen = response.data.filename;
                        //console.log(th.imagen);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        on_change_tipo_costo: function(value) {
            this.valor_costo = null;
        },
        on_change_cantidad_no_contable: function() {
            // this.cantidad = 1;
            if (!this.cantidad_no_contable) {
                $('#txt-cantidad').hide();
            } else {
                $('#txt-cantidad').show();
            }
            console.log(this.cantidad);
        },
        limpiar_campos: function() {
            $('[data-action="cancel"]').click();
            this.imagen = null;
            this.sku = "";
            this.nombre = "";
            this.descripcion = null;
            this.precio = "";
            this.cantidad = 1;
            this.acceso_directo_select = { selected: null };
            this.categoria = { selected: null };
            this.adquisicion = { selected: null };
            this.tipo_costo = { selected: null };
            this.valor_costo = null;
            this.cantidad_no_contable = true;
        },
        opciones(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) { return this.obtener_producto(); }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) { return location.href = "./?view=inventario-producto&menu=inventario-producto"; }

            //Guardar/Actualizar y Salir
            if (opcion === 3) { location.href = "./?view=inventario-productos&menu=inventario-productos"; }

        },
        generar_barras: async function(_sku) {
            JsBarcode("#codigo", _sku);
        },
    }


});
