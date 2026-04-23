axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaOrden: true,
        table: "",
        orden: { PROVEEDOR: null, FACTURA: null },
        proveedores: [],
        categorias: [],
        ubicaciones: [],
        producto: { ID: null, CATEGORIA: null, ID_UBICACION: null, ADQUISICION: null, TIPO_COSTO: null, ID_UBICACION: $('#dropdownSucursal').attr('ubicacion') },
        producto_opcion_guardado: "",
        ubicacion: null,
        aux_producto: { ID: null, ID_PRODUCTO: null },
        nuevo_producto: true,
        agregar_inv: 0
    },
    mounted: async function() {
        KTApp.blockPage({
          overlayColor: '#000000',
          state: 'primary',
          message: 'Cargando...'
        });
        let th = this; 
        
        this.obtener_proveedores();
        
        this.dropzone_factura = new Dropzone('#factura',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/pdf,.psd",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.orden.FACTURA = response.filename;
                    th.dropzone_factura.removeAllFiles(true);
                }else{
                    toastr.error(response.message);
                }
            }
        });

        //input masks
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 1, rightAlign: false });
        $(".txt-numero").inputmask({ alias : "numeric", min: 0, rightAlign: false, allowMinus: false });
        
        // Valida si hay un Id
        if(id_orden) {
            this.orden.ID = id_orden;
            this.vistaNuevaOrden = false;
            this.obtener_orden();
            this.obtener_categorias();
            this.obtener_ubicaciones();
            this.obtener_productos_by_orden();
        }

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-orden-productos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $('#datatable-orden-productos').on("click", ".editar-orden-producto", function() {
            let orden_producto = $(this)[0];
            let id = $(orden_producto).attr("key");
            $("#caracteristicas_libro").hide();
            th.show_modal_orden_productos('editar', id);
        });

        $('#datatable-orden-productos').on("click", ".marcar-orden-producto-recibido", function() {
            let orden_producto = $(this)[0];
            let id = $(orden_producto).attr("key");
            let inv = $(orden_producto).attr("inv");
            if(inv === "true") {
                th.aux_producto = { ID: id, ID_PRODUCTO: true };
                $("#modal-orden-producto-recibido").modal("show");
            }else if(inv === "false") {
                th.aux_producto = { ID: id, ID_PRODUCTO: false };
                th.actualizar_orden_producto_recibido();
            }
        });
        
        $('#modal-orden-producto-recibido').on('hidden.bs.modal', function () {
            th.ubicacion = null;
        });

        KTApp.unblockPage();

         $( ".agregar_inv" ).click(function() {
            if (th.agregar_inv > 0) {
                th.agregar_inv = 0;
            } else {
                th.agregar_inv = 1;
            }
        });
    },
    computed: {
        validar_status() {
            switch(this.orden.STATUS) {
                case "creada":
                    return "solicitada";
                break;
                case "solicitada":
                    return "pagada";
                break;
                case "pagada":
                    return "cancelada";
                break;
                case "cancelada":
                    return "";
                break;
            }
        }
    },
    methods: {
        obtener_proveedores: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/productos/proveedores/' )
                .then(response => {
                    let { data: proveedores = [] } = response.data;
                    this.proveedores = proveedores;
                    this.$nextTick(() => {
                        $('#select-proveedores').select2({
                            placeholder: "Proveedor"
                        });
                        $('#select-proveedores').on("change", function (e) { 
                            th.orden.PROVEEDOR = $(this).val();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_orden: async function() {
            await axios
                .get( GLOBAL_APISERVER + '/private/compras/orden/?orden=' + this.orden.ID )
                .then(response => {
                    let { data: orden = {} } = response.data;
                    if(!orden.ID) return toastr.error(response.data.message);
                    let { ID, PROVEEDOR, NOMBRE, FACTURA, STATUS } = orden;
                    this.orden = { ID, PROVEEDOR, NOMBRE, FACTURA, STATUS };
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_categorias: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/categorias/' )
                .then(response => {
                    let { data: categorias = [] } = response.data;
                    this.categorias = categorias;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_ubicaciones: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/compras/ubicaciones_by_usuario/' )
                .then(response => {
                    let { data: ubicaciones = [] } = response.data;
                    this.ubicaciones = ubicaciones;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_productos_by_orden: function() {
            KTApp.block('#card_orden_productos', {
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });
            axios
                .get( GLOBAL_APISERVER + '/private/compras/productos_by_orden/?orden=' + this.orden.ID )
                .then(response => {
                    let { data: productos = [] } = response.data;
                    this.crear_tabla_orden_productos(productos);
                }).catch(error => {
                    console.log(error);
                    KTApp.unblock('#card_orden_productos');
                });
        },
        actualizar_orden_status: function(status) {
            let post_data = {
                STATUS: status,
                ID: this.orden.ID
            }
            axios
                .put( GLOBAL_APISERVER + '/private/compras/orden/status/', post_data )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    this.obtener_orden();
                }).catch(error => {
                    console.log(error);
                });
        },
        crear_tabla_orden_productos: function(productos) {
            this.table = $('#datatable-orden-productos').DataTable({
                responsive: true,
                data: productos,
                columns: [
                    {data: 'NOMBRE', render: function(data, type, row) {
                        let inv = row["ID_PRODUCTO"] ? 'Sí' : 'No';
                        return `${data} <br> <span class='text-muted'>(${row['SKU']})<br>¿En inventario? ${inv}</span>`;
                    }},
                    {data: 'CANTIDAD', className:'dt-center'},
                    {data: 'ENTREGADO', className:'dt-center', render: function(data, type, row) {
                        if(data === 'T') {
                            return moment(row["FECHA_ENTREGADO"]).format('DD/MM/YYYY HH:mm:ss');
                        }else {
                            return 'Sin fecha de recibido';
                        }
                    }},
                    {data: 'ID_UBICACION', className:'dt-center', render: function(data, type, row) {
                        return row["UBICACION"] ? row["UBICACION"] : "Sin ubicación";
                    }},
                    {data: 'ID', width:'10%', render: function(data, type, row) {
                        if(row["ENTREGADO"] === 'F') {
                            let inv = row["ID_PRODUCTO"] ? 'true' : 'false';
                            return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-orden-producto" key=${data} data-toggle="tooltip" data-placement="top" data-original-title="Editar producto">
                            <i class="fas fa-edit"></i>
                            </a>
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon marcar-orden-producto-recibido" key=${data} inv=${inv} data-toggle="tooltip" data-placement="top" data-original-title="Recibir producto">
                            <i class="flaticon2-delivery-package"></i>
                            </a>
                            `;
                        }
                        return "";
                    }},
                    {data: 'ADQUISICION', render: function(data) {
                        return data ? data : "Sin adquisición";
                    }},
                    {data: 'TIPO_COSTO', render: function(data) {
                        return data ? data : "Sin tipo de costo";
                    }},
                    {data: 'VAL_COSTO', render: function(data) {
                        return data ? data : "Sin valor de costo";
                    }}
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
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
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
            KTApp.unblock('#card_orden_productos');
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_productos_by_orden();
        },
        guardar_orden: function(opcion) {
            let th = this;
            let post_data = { ...this.orden };
            post_data.STATUS = "creada";
            if(!post_data.NOMBRE) return toastr.error("Escribe un nombre");
            if(!post_data.PROVEEDOR) return toastr.error("Elije un proveedor");
            axios
                .post( GLOBAL_APISERVER + '/private/compras/orden/', post_data )
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("!Excelente!", "Orden creada", "success").then((result) => {
                        location.href="./?view=compras-orden&menu=compras-orden&id_orden=" + response.data.id;
                    });
                }).catch(error => {
                    console.log(error);
                });
        },
        editar_orden: function(opcion) {
            let put_data = { ...this.orden };
            axios
                .put( GLOBAL_APISERVER + '/private/compras/orden/', put_data )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("!Excelente!", "Orden actualizada", "success").then((result) => {
                        this.obtener_orden();
                    });
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_producto_de_inventario_by_sku: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/compras/producto_by_sku/?sku=' + this.producto.SKU)
                .then(response => {
                    if(response.data.response === "success") {
                        this.nuevo_producto = false;
                        let { ID, SKU, CATEGORIA, NOMBRE, AUTOR, EDITORIAL, PROVEEDOR, PRECIO_SUGERIDO, CARACTERISTICAS } = response.data.data[0];
                        this.producto.ID_PRODUCTO = ID;
                        this.producto.SKU = SKU;
                        this.producto.CATEGORIA = CATEGORIA;
                        this.producto.NOMBRE = NOMBRE;
                        this.producto.AUTOR = AUTOR;
                        this.producto.EDITORIAL = EDITORIAL;
                        this.producto.PROVEEDOR = PROVEEDOR;
                        this.producto.PRECIO_SUGERIDO = PRECIO_SUGERIDO;
                        this.producto.CARACTERISTICAS = CARACTERISTICAS;
                        this.producto.ID_UBICACION = $('#dropdownSucursal').attr('ubicacion');
                    }else {
                        this.producto.ID_PRODUCTO = null;
                        return toastr.warning("No se encontró producto con el sku: " + this.producto.SKU);
                    }
                }).catch(error => {
                    console.log(error);
                });
        },
        show_modal_orden_productos: function(_op, _id) {
            if(_op === "insertar") {
                this.producto = { 
                    ID_PRODUCTO: null, 
                    CATEGORIA: null, 
                    ID_UBICACION: null, 
                    ADQUISICION: null, 
                    TIPO_COSTO: null, 
                    VAL_COSTO: null, 
                    ENTREGADO: 'F',
                    ID_UBICACION: $('#dropdownSucursal').attr('ubicacion')
                };
                $("#modal-orden-producto-label").html("Agregar producto");
                this.producto_opcion_guardado = "insertar";
            }else if(_op === "editar") {
                $("#modal-orden-producto-label").html("Editar producto");
                this.obtener_orden_producto(_id);
                this.producto_opcion_guardado = "editar";
            }
            $("#modal-orden-productos").modal("show");
        },
        guardar_orden_producto: function() {
            if(this.producto_opcion_guardado === "insertar") {
                this.insertar_orden_producto();
            }else if(this.producto_opcion_guardado === "editar") {
                this.editar_orden_producto();
            }
        },
        obtener_orden_producto: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/compras/orden_producto/?orden_producto=" + _id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    let { ID, ID_PRODUCTO, ID_UBICACION, SKU, NOMBRE, CATEGORIA, CANTIDAD, ADQUISICION, TIPO_COSTO, VAL_COSTO, ENTREGADO, PRECIO, CARACTERISTICAS } = response.data.data;
                    this.producto = { ID, ID_PRODUCTO, ID_UBICACION, SKU, NOMBRE, CATEGORIA, CANTIDAD, ADQUISICION, TIPO_COSTO, VAL_COSTO, ENTREGADO, CARACTERISTICAS };
                    this.producto.ENTREGADO = this.producto.ENTREGADO === 'T' ? true : false;
                    this.producto.PRECIO_SUGERIDO = PRECIO;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        insertar_orden_producto: function() {
            let post_data = { ...this.producto };
            if(!post_data.SKU) return toastr.error("Escribe el Sku");
            if(!post_data.NOMBRE) return toastr.error("Escribe el nombre");
            if(!post_data.CANTIDAD) return toastr.error("Escribe la cantidad");
            if(!post_data.ADQUISICION) return toastr.error("Elije un tipo de adquisición");
            if(!post_data.TIPO_COSTO) return toastr.error("Elije un tipo de costo");
            if(!post_data.VAL_COSTO) return toastr.error("Escribe el valor del costo");
            post_data.VAL_COSTO = post_data.VAL_COSTO ? post_data.VAL_COSTO.replace(/,/g, '') : post_data.VAL_COSTO; 
            post_data.ID_ORDEN = this.orden.ID;
            console.log(post_data);
            axios
                .post(GLOBAL_APISERVER + "/private/compras/orden_producto/", post_data)
                .then(response => {
                    if(response.data.response === "success") {
                        if (this.agregar_inv) {
                            this.agregar_producto_inventario(this.nuevo_producto, this.producto);
                        }
                        Swal.fire("!Excelente!", "Producto agregado a la orden", "success");
                        this.actualizar_tabla();
                        $("#modal-orden-productos").modal("hide");
                    }else if(response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },
        agregar_producto_inventario: function(nuevo_producto, producto_insert) {
            console.log(nuevo_producto);
            let product_data = {}
            if (producto_insert.CATEGORIA == "Librería") {
                let txt = { EDITORIAL: producto_insert.EDITORIAL,
                            AUTOR: producto_insert.AUTOR,
                            PROVEEDOR: producto_insert.PROVEEDOR }
                product_data = {
                    CATEGORIA: producto_insert.CATEGORIA,
                    SKU: producto_insert.SKU,
                    NOMBRE: producto_insert.NOMBRE,
                    PRECIO_SUGERIDO: producto_insert.PRECIO_SUGERIDO,
                    CARACTERISTICAS: JSON.stringify(txt)
                }
            } else {
                product_data = {
                    CATEGORIA: producto_insert.CATEGORIA,
                    SKU: producto_insert.SKU,
                    NOMBRE: producto_insert.NOMBRE,
                    PRECIO_SUGERIDO: producto_insert.PRECIO_SUGERIDO
                }
            }
            console.log(product_data);
            if (nuevo_producto) {
                axios
                .post( GLOBAL_APISERVER + '/private/inventario/producto/', product_data )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message); 
                    console.log(response.data);
                    let existencias_data = {
                        ID_UBICACION: producto_insert.ID_UBICACION,
                        ID_PRODUCTO: response.data.id,
                        CANTIDAD: producto_insert.CANTIDAD,
                        PRECIO: producto_insert.PRECIO_SUGERIDO,
                        ADQUISICION: producto_insert.ADQUISICION,
                        TIPO_COSTO: producto_insert.TIPO_COSTO,
                        VAL_COSTO: producto_insert.VAL_COSTO
                    }
                    axios
                    .post( GLOBAL_APISERVER + '/private/inventario/existencia/', existencias_data )
                    .then(response => {
                        if(response.data.response === "error") return toastr.error(response.data.message); 
                        console.log(response.data);
                    }).catch(error => {
                        console.log(error);
                    });
                }).catch(error => {
                    console.log(error);
                });
            } else {
                axios
                .get( GLOBAL_APISERVER + '/private/inventario/existencias_by_producto_ubicaciones/?producto=' + producto_insert.ID_PRODUCTO
                   + '&ubicaciones=' + producto_insert.ID_UBICACION ).then(response => {
                    if (response.data.message == "Datos obtenidos") {
                        let existencias_data = {
                            ID_UBICACION: producto_insert.ID_UBICACION,
                            ID_PRODUCTO: producto_insert.ID_PRODUCTO,
                            CANTIDAD: parseInt(producto_insert.CANTIDAD) + parseInt(response.data.data[0]["CANTIDAD"]),
                            PRECIO: producto_insert.PRECIO_SUGERIDO,
                            ADQUISICION: producto_insert.ADQUISICION,
                            TIPO_COSTO: producto_insert.TIPO_COSTO,
                            VAL_COSTO: producto_insert.VAL_COSTO
                        }
                        axios
                        .put( GLOBAL_APISERVER + '/private/inventario/existencia_by_producto_ubicacion/', existencias_data )
                        .then(response => {
                            if(response.data.response === "error") return toastr.error(response.data.message); 
                            console.log(response.data);
                        }).catch(error => {
                            console.log(error);
                        });
                    } else {
                        let existencias_data = {
                            ID_UBICACION: producto_insert.ID_UBICACION,
                            ID_PRODUCTO: producto_insert.ID_PRODUCTO,
                            CANTIDAD: producto_insert.CANTIDAD,
                            PRECIO: producto_insert.PRECIO_SUGERIDO,
                            ADQUISICION: producto_insert.ADQUISICION,
                            TIPO_COSTO: producto_insert.TIPO_COSTO,
                            VAL_COSTO: producto_insert.VAL_COSTO
                        }
                        axios
                        .post( GLOBAL_APISERVER + '/private/inventario/existencia/', existencias_data )
                        .then(response => {
                            if(response.data.response === "error") return toastr.error(response.data.message); 
                            console.log(response.data);
                        }).catch(error => {
                            console.log(error);
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });
            }
        },
        editar_orden_producto: function() {
            let put_data = { ...this.producto };
            if(put_data.ID_PRODUCTO) {
                put_data.NOMBRE = null;
                put_data.SKU = null;
                put_data.CATEGORIA = null;
            }else {
                if(!put_data.SKU) return toastr.error("Escribe el Sku");
                if(!put_data.NOMBRE) return toastr.error("Escribe el nombre");
            }
            if(!put_data.CANTIDAD) return toastr.error("Escribe la cantidad");
            if(!put_data.ADQUISICION) return toastr.error("Elije un tipo de adquisición");
            if(!put_data.TIPO_COSTO) return toastr.error("Elije un tipo de costo");
            if(!put_data.VAL_COSTO) return toastr.error("Escribe el valor del costo");
            put_data.VAL_COSTO = put_data.VAL_COSTO ? put_data.VAL_COSTO.replace(/,/g, '') : put_data.VAL_COSTO; 
            put_data.ID_ORDEN = this.orden.ID;
            axios
                .put(GLOBAL_APISERVER + "/private/compras/orden_producto/", put_data)
                .then(response => {
                    if(response.data.response === "success") {
                        Swal.fire("!Excelente!", "Producto actualizado", "success");
                        this.actualizar_tabla();
                        $("#modal-orden-productos").modal("hide");
                    }else if(response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualizar_orden_producto_recibido: function() {
            if(this.aux_producto.ID_PRODUCTO) {
                if(!this.ubicacion) return toastr.error("Elije una ubicación");
            }
            let date = new Date();
            fecha_entregado = moment(date).format("YYYY-MM-DD HH:mm:ss");
            let post_data = {
                ID: this.aux_producto.ID,
                ID_UBICACION: this.ubicacion,
                ID_ORDEN: this.orden.ID,
            }
            axios
                .put( GLOBAL_APISERVER + '/private/compras/orden_producto/entregado/?fecha_entregado='+fecha_entregado, post_data )
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-orden-producto-recibido").modal("hide");
                    this.actualizar_tabla();
                }).catch(error => {
                    console.log(error);
                });
            this.aux_producto = { ID: null, ID_PRODUCTO: null };
        },
        limpiar_datos_generales_producto: function() {
            this.producto.ID_PRODUCTO = null;
            this.producto.SKU = "";
            this.producto.NOMBRE = "";
            this.producto.CATEGORIA = null;
        },
    }
});
