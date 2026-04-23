axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoProducto: true,
        repo: GLOBAL_REPOSERVER,
        table: "",
        table_canal_ventas: "",
        ubicaciones_by_usuario: [],
        ubicaciones_disp: [],
        id_ubicacion,
        id_producto,
        producto: { ACCESO_DIRECTO_INV: null },
        aux_producto: {},
        caracteristicas: {},
        button_quitar_imagen: false,
    	accesos_directos: [],
        categorias: [],
        caracteristica_adi: [],
        nueva_caracteristica: {selected: ""},
        valor_nueva_caracteristica: "",
        existencia: {},
        existencia_opcion_guardado: "",
        ventas: [],
        fecha_ventas: '',
        usar_fecha: false,
        tableVentas: {},
        id_instancia,
        precios_asociados: {
            canales: [],
            precios: []
        },
        nuevoProveedor : false,
        nuevaEditorial : false,
        editoriales : [],
        proveedores: [],
        edi: {selected: ""},
        editorial: "",
        prov: {selected: ""},
        proveedor: "",
        new_caracteristica : "",
        select_categoria:{selected: ""}
    },
    computed: {
        total_caracteristicas () {
            return Object.keys(this.caracteristicas).length;
        },
        total_existencias () {
            return this.table ? this.table.data().count() : '';
        },
        total_ventas () {
            return this.ventas.reduce((prev, current) => {
                const valueCurrent = current === 0 ? 0 : current.SUBTOTAL;
                return prev + valueCurrent;
            },0);
        },
        utilidad_total () {
            return this.ventas.reduce((prev, current) => {
                const valueCurrent = current === 0 ? 0 : current.UTILIDAD;
                return prev + valueCurrent;
            },0);
        },
    },
    watch: {
        async fecha_ventas() {
            await this.obtenerVentas();
            this.updateTable();
        },
        async usar_fecha() {
            await this.obtenerVentas();
            this.updateTable();

        }
    },
    mounted: async function() {
        this.id_instancia = id_instancia;
        console.log(this.id_instancia); 
        let th = this; 

        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
    	
        //input masks
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
        $(".txt-numero").inputmask({ alias : "numeric", min: 0, rightAlign: false, allowMinus: false });
        
        //Métodos
        await this.obtener_categorias();
        await this.obtener_accesos_directos();

        // Valida si hay un Id
        if(id_producto /*&& this.id_instancia != 15*/) {
        	this.producto.ID = id_producto;
            this.vistaNuevoProducto = false;
            await this.obtener_ubicaciones_by_usuario();
        	await this.obtener_producto();
            await this.obtener_existencias();
        }// else if(id_producto) {
        //     this.producto.ID = id_producto;
        //     this.vistaNuevoProducto = false;
        //     await this.obtener_ubicaciones_by_usuario();
        //     await this.obtener_producto_eldesastre();
        //     await this.obtener_existencias();
        // }

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-existencias').on( 'draw.dt', function () {
            $('#datatable-existencias [data-toggle="tooltip"]').tooltip();
        });

        $('#datatable-existencias').on("click", ".editar-existencia", function() {
            let existencia = $(this)[0];
            let id = $(existencia).attr("key");
            th.show_modal_existencia('editar', id);
        });
        
        $('a[data-toggle="tab"][href="#existencias"]').on('shown.bs.tab', function (e) {
            $('#datatable-existencias').DataTable().columns.adjust().responsive.recalc();
        });

        $('#datatable-ventas').on( 'draw.dt', function () {
            $('#datatable-ventas [data-toggle="tooltip"]').tooltip();
        });
        $('a[data-toggle="tab"][href="#ventas_historicas"]').on('shown.bs.tab', function (e) {
            $('#datatable-ventas').DataTable().columns.adjust().responsive.recalc();
        });

        $('#datatable-canal-ventas').on( 'draw.dt', function () {
            $('#datatable-canal-ventas [data-toggle="tooltip"]').tooltip();
        });

        $("#clevercloud-loading").hide();

        this.formatFecha();
        this.generarTablaVentas();
        this.crear_tabla_canal_ventas();
        this.obtener_proveedores();
        this.obtener_editoriales();
    },
    methods: {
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
        obtener_accesos_directos: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/shortcuts/' )
                .then(response => {
                    let { data: accesos_directos = [] } = response.data;
                    this.accesos_directos = accesos_directos;
                }).catch(error => {
                   	console.log(error);
                });
        },
        obtener_ubicaciones_by_usuario: async function() {
            await axios
                .get( GLOBAL_APISERVER + '/private/inventario/ubicaciones_by_usuario/' )
                .then(response => {
                    let { data: ubicaciones = [] } = response.data;
                    this.ubicaciones_by_usuario = ubicaciones;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_producto: function() {
        	axios
                .get(GLOBAL_APISERVER + '/private/inventario/productoo/?id=' + this.producto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { CARACTERISTICAS, CATEGORIA, ACCESO_DIRECTO_INV, SKU, NOMBRE, IMAGEN, DESCRIPCION, TIPO_CATEGORIA } = response.data.data;
                    let ID = this.producto.ID;
                    this.producto = { ID, CATEGORIA, ACCESO_DIRECTO_INV, SKU, NOMBRE, IMAGEN, DESCRIPCION, TIPO_CATEGORIA };
                    if(this.producto.IMAGEN) {
                        $("#imagen").css({ 'background-image' : '' });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.producto.IMAGEN}')`)
                        .css("background-position", `center`); 
                    }else {
                        $("#imagen").css({ 'background-image' : '' });
                        $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)
                        .css("background-position", `center`); 
                    }
                    this.caracteristicas = CARACTERISTICAS ? JSON.parse(CARACTERISTICAS) : {};
                    if (Array.isArray(this.caracteristicas)) {this.caracteristicas={}}
                    this.aux_producto = {... this.producto };
                    this.select_categoria.selected = this.producto.TIPO_CATEGORIA;
                    console.log("hola");
                    this.generar_barras();
                    this.obtener_caracteristicas();
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_producto_eldesastre: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/productoo/metabooks?id=' + this.producto.ID)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return;
                    let result = response.data.data;
                    // console.log(response.data.data);
                    this.producto.ACCESO_DIRECTO_INV = result[0].ACCESO_DIRECTO_INV;
                    this.producto.SKU = result[0].SKU;
                    this.producto.IMAGEN = result[0].IMAGEN;
                    this.producto.CATEGORIA = result[0].CATEGORIA;
                    if(this.producto.CATEGORIA == 'Libreria') this.producto.CATEGORIA = 'Librería'; 
                    //this.producto.SINOPSIS = result[0].SINOPSIS;
                    this.producto.CARACTERISTICAS = result[0].CARACTERISTICAS;
                    let { CARACTERISTICAS} = result[0].CARACTERISTICAS;
                    this.caracteristicas = result[0].CARACTERISTICAS ? JSON.parse(result[0].CARACTERISTICAS) : {};
                    this.select_categoria.selected = result[0].TIPO_CATEGORIA;
                    this.producto.TIPO_CATEGORIA = this.select_categoria.selected;
                    

                    if(result[0].EXISTENCIA_METABOOKS == 1) {
                        this.producto.NOMBRE = result[0].TITULO;
                        this.producto.DESCRIPCION = result[0].TITULO;
                        let autores  = JSON.parse(result[0].AUTOR);
                        const nom_autores = autores.map(function(autor) {
                            return ` ${autor.firstName} ${autor.lastName}`;
                        });
                        this.caracteristicas.EDITORIAL = result[0].EDITORIAL;
                        this.caracteristicas.AUTOR = nom_autores;
                    } else {
                        this.producto.NOMBRE = result[0].NOMBRE;
                    }

                    //console.log(this.producto);
                    if(this.producto.IMAGEN) {
                        $("#imagen").css({ 'background-image' : '' });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.producto.IMAGEN}')`)
                        .css("background-position", `center`); 
                    }else {
                        $("#imagen").css({ 'background-image' : '' });
                        $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)
                        .css("background-position", `center`); 
                    }
                    this.aux_producto = {... this.producto };
                    this.generar_barras();
                    this.obtener_caracteristicas();
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        generar_barras: function() {
            JsBarcode("#codigo", this.producto.SKU);
        },
        obtener_caracteristicas: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas_adicionales_segun_categoria/?categoria=' 
                    + this.producto.CATEGORIA)
                .then(response => {
                    if(response.data.response === "error"){
                        this.caracteristica_adi = {};
                        $('#select_caracteristica').select2({
                            placeholder: "Elige una característica"
                        });
                    } 
                    this.caracteristica_adi = response.data.data;
                    this.$nextTick(() => {
                        $('#select_caracteristica').select2({
                            placeholder: "Elige una característica"
                        });
                        $('#select_caracteristica').on("change", function (e) { 
                            th.nueva_caracteristica.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_proveedores: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/proveedores/')
                .then(response => {
                    if(response.data.response === "error"){
                        this.proveedores = {};
                        $('#select_proveedor').select2({
                            placeholder: "Elige un proveedor"
                        });
                    } 
                    this.proveedores = response.data.data;
                    this.$nextTick(() => {
                        $('#select_proveedor').select2({
                            placeholder: "Elige un proveedor"
                        });
                        $('#select_proveedor').on("change", function (e) { 
                            th.prov.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_editoriales: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/editoriales/')
                .then(response => {
                    if(response.data.response === "error"){
                        this.editoriales = {};
                        $('#select_editorial').select2({
                            placeholder: "Elige una editorial"
                        });
                    } 
                    this.editoriales = response.data.data;
                    this.$nextTick(() => {
                        $('#select_editorial').select2({
                            placeholder: "Elige una editorial"
                        });
                        $('#select_editorial').on("change", function (e) { 
                            th.edi.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_existencias: function() {
            KTApp.block('#card_existencias', {
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            let result = this.ubicaciones_by_usuario.map(u => u.ID);
            let data = {
                producto: this.producto.ID,
                ubicaciones: result
            }
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/existencias_by_producto_ubicaciones/', {params: data })
                .then(response => {
                    let { data: existencias = [] } = response.data;
                    // se obtienen las ubicaciones disponibles para realzar inserciones comparandolo con las existencias ya registradas
                    let result = existencias.map(e => e.ID_UBICACION);
                    let ubicaciones_disp = this.ubicaciones_by_usuario.filter(ubicacion => !(result.includes(ubicacion.ID)));
                    this.ubicaciones_disp = ubicaciones_disp;
                    existencias[0].VAL_COSTO = (existencias[0].TIPO_COSTO == "porcentaje" || existencias[0].TIPO_COSTO == "Porcentaje" || existencias[0].TIPO_COSTO == "PORCENTAJE") ? `${((existencias[0].VAL_COSTO)*100)}% = $${(((existencias[0].VAL_COSTO)*(existencias[0].PRECIO)).toFixed(2))}` : `$${existencias[0].VAL_COSTO}`
                    this.existencias = existencias;
                    this.crear_tabla_existencias(existencias);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblock('#card_producto');
                });
        },
        crear_tabla_existencias: function(existencias) {
            this.table = $('#datatable-existencias').DataTable({
                responsive: true,
                data: existencias,
                columns: [
                    {data: 'ID'},
                    {data: 'UBICACION', className: 'dt-center'},
                    {data: 'CANTIDAD', className: 'dt-center', width: "10%", render: function(data, type, row, meta) {
                        return row["CONTABLE"] === 'T' ? data : 'Disponible';
                    }},
                    {data: 'PRECIO', className: 'dt-right', width: "10%", render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'LIMITE', className: 'dt-center'},
                    {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                        return `
                        <a class="btn btn-icon btn-light btn-hover-primary btn-sm editar-existencia" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar existencia">
                            <i class="flaticon2-pen text-primary"></i>
                        </a>
                        `;
                    }},
                    // {data: 'ADQUISICION', render: function(data) {
                    //     return data ? data : "Sin adquisición";
                    // }},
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
            KTApp.unblock('#card_existencias');
        },
        obtener_caracteristicas_from_producto: function() {
            KTApp.block('#card_caracteristicas_especiales', {
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/producto/?id=' + this.producto.ID)
                .then(response => {
                    let { data: data = {} } = response.data;
                    this.caracteristicas = data ? JSON.parse(data.CARACTERISTICAS) : {};
                    this.$nextTick(() => {
                        KTApp.unblock('#card_caracteristicas_especiales');
                    });
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblock('#card_caracteristicas_especiales');
                });
        },
        agregar_caracteristica: function() {
            this.new_caracteristica = this.nueva_caracteristica.selected;
            if (this.new_caracteristica == "PROVEEDOR") {
                if (this.nuevoProveedor == false){
                    if (this.prov.selected == "") return toastr.error("Elige un proveedor");
                    this.valor_nueva_caracteristica = this.prov.selected;
                    this.prov.selected = ""; 
                } else{
                    if (this.proveedor.trim() == "") return toastr.error("Escribe un nombre para el proveedor");
                    this.valor_nueva_caracteristica = this.proveedor;
                    this.proveedor = "";
                    this.nuevoProveedor = false;
                }
            }else if (this.new_caracteristica == "Editorial") {
                if (this.nuevaEditorial == false){
                    if (this.edi.selected == "") return toastr.error("Elige una editorial");
                    this.valor_nueva_caracteristica = this.edi.selected;
                    this.edi.selected = "";
                } else{
                    if (this.editorial.trim() == "") return toastr.error("Escribe un nombre para la editorial");
                    this.valor_nueva_caracteristica =this.editorial;
                    this.editorial = "";
                    this.nuevaEditorial = false;
                }
            }else if (this.new_caracteristica != ""){
                if (this.valor_nueva_caracteristica.trim() == "") return toastr.error("Coloca un nombre para la característica");
            } else return toastr.error("Elige una característica");

            Vue.set(this.caracteristicas, this.new_caracteristica, this.valor_nueva_caracteristica);
            $("#modal-agregar-caracteristica").modal("hide");
            $('#select_caracteristica').select2({
                placeholder: "Elige una característica"
            });
            this.valor_nueva_caracteristica = "";
            this.nueva_caracteristica.selected = "";
        },
        eliminar_caracteristica: function (key) {
           Swal.fire({
            title: '¿Estas seguro?',
            text: "La caracteristica será eliminada",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText:'Cancelar',
            confirmButtonText: 'Si, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                  Vue.delete(this.caracteristicas, key);
                }
            })
        },
        guardar_caracteristicas: async function(show_message = true) {
            let put_data = {
                ID_PRODUCTO: this.producto.ID,
                CARACTERISTICAS: this.caracteristicas ? JSON.stringify(this.caracteristicas) : null
            }
            await axios
                .put(GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas/', put_data)
                .then(response =>  {
                    if(response.data.response === "success") {
                        if(show_message) toastr.success(response.data.message);
                        if(show_message) this.obtener_caracteristicas_from_producto();
                    } else {
                        if(show_message) toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                });
            this.valor_nueva_caracteristica.selected = "";
        },
        guardar_producto: async function() {
            if(!this.producto.SKU) return toastr("Escribe un sku");
            if(!this.producto.NOMBRE) return toastr("Escribe un nombre");
        	await this.subir_imagen();
            let post_data = this.producto;
            await axios.post(GLOBAL_APISERVER + '/private/inventario/producto/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
                        Swal.fire({title: "¡Excelente!",text: "Producto Guardado",icon: "success",comfirmButtonText: "Ok"})
                            .then(result => {
                                location.href ="./?view=inventario-productoo&menu=inventario-producto&id_producto=" + response.data.id;
                        });
            		}
            		else if(response.data.response === "warning") {
                        Swal.fire({title: "¡Atención!",text: response.data.message,icon: "warning",comfirmButtonText: "Ok"}).
                            then(result => {
                                location.href ="./?view=inventario-productoo&menu=inventario-producto&id_producto=" + response.data.id;
                        });
                    }
                    else {
                        toastr.error(response.data.message);   
                    }
            	})
            	.catch(function(error) {
            		console.log(error);
            	});
        },
        editar_producto: async function() {
            let th = this;
            KTApp.block('#card_producto', {
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0) {
                this.producto.IMAGEN = null;
            }else {
                await this.subir_imagen();
            }
            await this.guardar_caracteristicas(false);
            this.producto.TIPO_CATEGORIA = this.select_categoria.selected;
    		let put_data = this.producto;
            console.log(put_data);
            await axios
                    .put(GLOBAL_APISERVER + '/private/inventario/producto/', put_data)
                    .then(function(response) {
                        console.log(response);
                        if(response.data.response === "success") {
                            $("#imagen").css({ 'background-image' : '' });
                            Swal.fire({title: "¡Excelente!",text: "Producto Actualizado",icon: "success",comfirmButtonText: "Ok"})
                            .then(result => {
                                th.obtener_producto();
                            });
                        }
                        else if(response.data.response === "warning") {
                            Swal.fire({title: "¡Atención!",text: response.data.message,icon: "warning",comfirmButtonText: "Ok"}).
                            then(result => {
                                th.obtener_producto();
                            });
                        }
                        else {
                            toastr.error(response.data.message);   
                        }
                        KTApp.unblock('#card_producto');
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblock('#card_producto');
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
        			th.producto.IMAGEN = response.data.filename;
        		}
        	})
        	.catch(function(error) {
        		console.log(error);
        	});
        },
        show_modal_existencia: function(_op, _id) {
            if(_op === "insertar" && this.ubicaciones_disp.length === 0) {
                return Swal.fire({
                    title: "Ya no hay más sucursales o almacenes disponibles",
                    text: "¿Deseas agregar uno nuevo?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ir",
                    confirmButtonColor: "2B78C0",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#ccc",
                    }).then(function(result) {
                        if (result.value) {
                            location.href = "./?view=inventario-ubicaciones&menu=inventario-ubicaciones";
                        }
                    });
            }
            if (_op == "insertar") {
                this.existencia = { ID_UBICACION: "", ADQUISICION: null, TIPO_COSTO: null, LIMITE: 5, CANTIDAD: 1 };
                $("#modal-nueva-existencia-label").html("Agregar existencia");
                this.existencia_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
                $("#modal-nueva-existencia-label").html("Editar existencia");
                this.obtener_existencia(_id);
                this.existencia_opcion_guardado = "editar";
            }
            $("#modal-nueva-existencia").modal("show");
        },
        obtener_existencia: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/inventario/existencia/?existencia="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.existencia = response.data.data;
                    this.existencia.VAL_COSTO = this.existencia.TIPO_COSTO == 'porcentaje' ? Math.trunc((this.existencia.VAL_COSTO*100)) : this.existencia.VAL_COSTO;
                    this.existencia.CONTABLE = this.existencia.CONTABLE === 'T' ? true : false;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_existencia: function() {
            if (this.existencia_opcion_guardado == "insertar") {
                this.insertar_existencia();
            }
            else if (this.existencia_opcion_guardado == "editar") {
                this.editar_existencia();
            }
        },
        insertar_existencia: function () {
            let post_data = { ...this.existencia };
            post_data.PRECIO = post_data.PRECIO ? post_data.PRECIO.replace(/,/g, '') : post_data.PRECIO; 

            //validaciones 
            if(!post_data.ID_UBICACION) return toastr.error("Elije una ubicación");
            if(!post_data.PRECIO) return toastr.error("Escribe un precio");
            if(!post_data.CANTIDAD && post_data.CONTABLE) return toastr.error("Escribe la cantidad");
            if(post_data.TIPO_COSTO == 'porcentaje' && post_data.VAL_COSTO > 100) return toastr.error("El porcentaje no puede ser mayor a 100%");            

            post_data.ID_PRODUCTO = this.producto.ID;
            post_data.CONTABLE = post_data.CONTABLE ? 'T' : 'F';
            post_data.VAL_COSTO = (post_data.TIPO_COSTO == 'porcentaje') ? (post_data.VAL_COSTO/100) : post_data.VAL_COSTO;  

            axios
                .post(GLOBAL_APISERVER + "/private/inventario/existencia/", post_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-existencia").modal("hide");
                    this.actualizar_tabla(); 
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_existencia: function () {
            let put_data = { ...this.existencia };
            put_data.PRECIO = put_data.PRECIO ? put_data.PRECIO.replace(/,/g, '') : put_data.PRECIO; 
            //validaciones 
            if(!put_data.ID_UBICACION) return toastr.error("Elije una ubicación");
            if(!put_data.PRECIO) return toastr.error("Escribe un precio");
            if(put_data.CANTIDAD < 0 && put_data.CONTABLE) return toastr.error("Escribe la cantidad");
            if(put_data.TIPO_COSTO == 'porcentaje' && !put_data.VAL_COSTO) return toastr.error("Por favor ingresa un porcentaje");            
            if(put_data.TIPO_COSTO == 'porcentaje' && put_data.VAL_COSTO > 100) return toastr.error("El porcentaje no puede ser mayor a 100%");            

            put_data.CONTABLE = put_data.CONTABLE ? 'T' : 'F';
            put_data.VAL_COSTO = (put_data.TIPO_COSTO == 'porcentaje') ? (put_data.VAL_COSTO/100) : put_data.VAL_COSTO; 
            
            axios
                .put(GLOBAL_APISERVER + "/private/inventario/existencia/?producto=" + this.producto.ID, put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    if(response.data.response === "warning") return toastr.warning(response.data.message);
                    $("#modal-nueva-existencia").modal("hide");
                    toastr.success(response.data.message);
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_existencias();
        },
        formatFecha() {
            const now = new Date();
            this.fecha_ventas = moment(now).format('YYYY-MM-DD');
            let arrows = {
                leftArrow: '<i class="fas fa-chevron-left"></i>',
                rightArrow: '<i class="fas fa-chevron-right"></i>'
            }
            $('#fecha_seleccionada').datepicker({
                todayHighlight: true,
                orientation: "bottom left",
                templates: arrows,
                format: 'dd/mm/yyyy',
                language: "es",
                // startDate: new Date(),
                // endDate: new Date(now.setMonth(now.getMonth() + 1))
            }).datepicker('setDate', 'now');
            $('#fecha_seleccionada').change((e) => {
                this.fecha_ventas = e.target.value.split('/').reverse().join('-');
                console.log(this.fecha_ventas);
                console.log(this.usar_fecha);
            });
        },
        async obtenerVentas() {
            const params = this.usar_fecha ? `&fecha=${this.fecha_ventas}`: '';

            const url = 
                `${GLOBAL_APISERVER}/private/inventario/ventas-producto/?id=${this.producto.ID}${params}`;

            const respVentas = await axios.get(url);
            this.ventas = respVentas.data.data;
            console.log(this.ventas);
            const costo = respVentas.data.costo[0] || null;
            this.ventas = this.ventas.map(venta => {
                const venta_map = {
                    ID: venta.ID,
                    FECHA_CREACION: venta.FECHA_CREACION,
                    CANTIDAD_EN_CARRITO: parseFloat(venta.PRODUCTOS[0].CANTIDAD_EN_CARRITO),
                    PRECIO: parseFloat(venta.PRODUCTOS[0].PRECIO),
                    SUBTOTAL: parseFloat(venta.PRODUCTOS[0].CANTIDAD_EN_CARRITO) * parseFloat(venta.PRODUCTOS[0].PRECIO),
                    UTILIDAD: 0,
                    TIPO_COSTO: 'no aplica',
                    UBICACION: venta.UBICACION,
                    REMISION: venta.REMISION,
                    ID_REMISION: venta.ID_REMISION,
                    NOMBRE_REMISION: venta.NOMBRE_REMISION,
                };
                if(costo?.TIPO_COSTO === 'porcentaje') {
                    venta_map.TIPO_COSTO = `${costo.VAL_COSTO}%`;
                    venta_map.UTILIDAD = (100 - parseFloat(costo.VAL_COSTO))/100 * venta_map.PRECIO * venta_map.CANTIDAD_EN_CARRITO;
                }
                return venta_map;
            });
            console.log("VENTAS",this.ventas);
        },
        generarTablaVentas() {
            this.tableVentas = $('#datatable-ventas').DataTable({
                searching: false,
                responsive: true,
                dom: 'ftip',
                pageLength: 100,
                data: this.ventas,
                columns: [
                    {data: 'ID', width: "5%",
                    render: function(data, type, full, meta) { 
                        return `<div class="font-weight-bolder font-size-lg mb-0">${data}</div>`;
                    }},
                    {data: 'UTILIDAD', width: "19%", render : function(data, type, row, meta) {
                        return `<div class="font-weight-bolder font-size-lg mb-0">$${data}</div>`;
                    }},
                    {data: 'FECHA_CREACION', width: "19%", render: (data, type, row, meta) => {
                       if (this.id_instancia == 45) {
                                let fecha = new Date(data); 
                                let numberOfMlSeconds = fecha.getTime();
                                let addMlSeconds = 120 * 60000;
                                let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                                
                                return `<p>${fecha.toLocaleDateString()}<br>${newDateObj.toLocaleTimeString()}</p>`;
                            } else {
                                let fecha = new Date(data);
                                //fecha yyyy-mm-dd hh:mm:ss a  dd/mm/yyyy hh:mm:ss a
                                return `<p>${fecha.toLocaleDateString()} ${fecha.toLocaleTimeString()}</p>`;
                            }
                    }},
                    {data: 'CANTIDAD_EN_CARRITO', width: "19%", render: (data, type, row, meta) => {
                        return `<div class="font-weight-bolder font-size-lg mb-0 dt-center" style="padding-left: 35px;">${data}</div>`;
                    }},
                    {data: 'PRECIO', width: "19%", render : function(data, type, row, meta) {
                        return `<div class="font-size-lg mb-0" dt-right>$${data}</div>`;
                    }},
                    {data: 'SUBTOTAL', width: "19%", render : function(data, type, row, meta) {
                        // const subtotal = parseFloat(row.CANTIDAD_EN_CARRITO) * parseFloat(row.PRECIO)
                        return `<div class="font-size-lg mb-0" dt-right>$${data}</div>`;
                    }},
                    {data: 'UBICACION', width: "5%",
                    render: function(data, type, full, meta) { 
                        return `<div class="font-weight-bolder font-size-lg mb-0">${data}</div>`;
                    }},
                    {data: 'ID_REMISION', width: "2%",
                    render: function(data, type, full, meta) { 
                        if(data != null){
                            return `<div class="font-weight-bolder font-size-lg mb-0">
                            <a href="./?view=desastre-nueva-remision&menu=desastre-nueva-remision&id=${data}" target="_blank">${full['NOMBRE_REMISION']}</a>
                        </div>`;
                        }else{
                            return `<div class="font-weight-bolder font-size-lg mb-0">No Encontrado</div>`;
                            
                        }
                        
                    }},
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
                    // search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas",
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
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                    }
                ],
            });                    
            KTApp.unblockPage();
        },
        updateTable() {
            this.tableVentas.clear();
            this.tableVentas.rows.add(this.ventas);
            this.tableVentas.draw();
        },
        agregar_precio_modal: async function() {
            let canales = await axios.get(`${GLOBAL_APISERVER}/private/inventario/huaraches-canales-venta/`)
            if(canales.response === "error") return;
            canales = canales.data.data
            let disabled = false;
            if(canales.length === this.table_canal_ventas.data().count()) disabled = true;
            let html = `<select id="canal-select" ${disabled ? "disabled" : ""} class="custom-select form-control">`
            canales.forEach(canal => {
                html += `<option value="${canal.ID}">${canal.NOMBRE_CANAL_VENTA}</option>`
            })
            html += `</select>${disabled ? '<span class="text-muted text-justify d-block font-size-md">Ya hay registros con todos los canales de ventas</span>' : ''}<input id="precio-modal" ${disabled ? "disabled" : ""} class="form-control mt-5" type="number" required placeholder="Precio">`

            let result = await Swal.fire({
                title: 'Inserta un nuevo precio',
                html,
                focusConfirm: false,
                showCancelButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Agregar',
                showConfirmButton: !disabled,
                preConfirm: () => {
                    return {
                        id_producto: id_producto,
                        id_canal: parseInt(document.getElementById('canal-select').value),
                        precio: parseFloat(document.getElementById('precio-modal').value)
                    }
                }
            })

            if(result.isConfirmed) {
                let res = await axios.post(`${GLOBAL_APISERVER}/private/inventario/huaraches-precios-canales/`, result.value)
                if(res.data.response === 'success') {
                    Swal.fire(
                        'Agregado!',
                        'El precio ha sido agregado correctamente.',
                        'success'
                    )

                    this.actualizar_tabla_canales_venta();
                }
                else if(res.data.response === 'warning') {
                    toastr.warning(res.data.message);
                }
            }
        },
        crear_tabla_canal_ventas: async function() {
            let res = await axios.get(`${GLOBAL_APISERVER}/private/inventario/huaraches-precios-canales/${id_producto}/`)
            let canales = res.data.data

            // console.log(canales)

            this.table_canal_ventas = $('#datatable-canal-ventas').DataTable({
                data: canales,
                fixedHeader: true,
                responsive: true,
                dom: 'ftip',
                pageLength: 100,
                filter: false,
                columns: [
                    {data: 'NOMBRE_CANAL_VENTA'},
                    {data: 'PRECIO'},
                    {data: 'ID', render: (data) => {
                        return `<a class="btn btn-sm btn-clean btn-icon btn-icon-md btn-light btn-hover-primary mr-2" data-toggle="tooltip" data-placement="top" title="Editar" onclick="app.editar_precio_canal(${data})"><i class="flaticon2-pen text-primary"></i></a>
                                <a class="btn btn-sm btn-clean btn-icon btn-icon-md btn-light btn-hover-danger" data-toggle="tooltip" data-placement="top" title="Eliminar" onclick="app.eliminar_canal_venta(${data})"><i class="flaticon2-trash text-danger"></i></a>`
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
                    // search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas",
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
        editar_precio_canal: async function(id) {
            canal_venta = await this.obtener_canal_venta(id);
            let precios_rows = "";
            for (const u of this.existencias) {
                precios_rows += `${u.UBICACION} - ${u.PRECIO} \n`;
            }
            let modal = await Swal.fire({
                title: 'Editar precio',
                html: `
                    <div class="form-group row w-100" style="">
                        <label class="col-form-label col-12 text-left">
                            Precio(s) por defecto: <br>
                            <textarea rows="2" class="form-control" disabled>${precios_rows}</textarea>
                        </label> 
                        <label class="col-form-label col-md-4 text-left">
                            Canal de venta:
                        </label> 
                        <label class="col-form-label col-md-8 text-left">
                            ${canal_venta.NOMBRE_CANAL_VENTA}
                        </label> 
                        <label class="col-form-label col-md-4 text-left">Precio*</label> 
                        <div class="col-md-8">
                            <input id="precio-modal" class="form-control" type="number" value="${canal_venta.PRECIO}" required>
                        </div>
                    </div>
                `,
                focusConfirm: false,
                showCancelButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Guardar',
                preConfirm: () => {
                    return {
                        id_producto: id_producto,
                        id: id,
                        precio: parseFloat(document.getElementById('precio-modal').value)
                    }
                }
            })

            if(modal.isDismissed)
                return

            let res = await axios.put(`${GLOBAL_APISERVER}/private/inventario/huaraches-precios-canales/${modal.value.id}/`, modal.value)

            if(res.data.response === 'success'){
                await Swal.fire(
                    'Guardado!',
                    'El precio ha sido guardado correctamente.',
                    'success'
                )
                this.actualizar_tabla_canales_venta();
                return;
            }

            await Swal.fire(
                'Error!',
                'Ha ocurrido un error al guardar el precio.',
                'error'
            )
        },
        eliminar_canal_venta: async function (id) {
            Swal.fire({
                title: '¿Está seguro de eliminar esta venta?',
                text: "La venta ya no se mostrara en los diferentes reportes del punto de venta",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then(async (result) => {
                if (result.isConfirmed) {
                    let res = await axios.delete(`${GLOBAL_APISERVER}/private/inventario/huaraches-canal-venta/?id=${id}`);
                    if(res.data.response === 'success') {
                        await Swal.fire(
                            'Guardado!',
                            'El precio ha sido guardado correctamente.',
                            'success'
                        );
                        this.actualizar_tabla_canales_venta();
                    }else {
                        await Swal.fire(
                            'Error!',
                            'Ha ocurrido un error al eliminar el precio.',
                            'error'
                        );
                    }
                }
              });
        },
        obtener_canal_venta: async function (id) {
            let res = await axios.get(`${GLOBAL_APISERVER}/private/inventario/huaraches-canal-venta/?id=` + id);
            console.log(res);
            if(res.data.response === 'success') return res.data.data;
            return {};
        },
        actualizar_tabla_canales_venta: function() {
            this.table_canal_ventas.destroy();
            this.crear_tabla_canal_ventas();
        },
        ir_a_bitacora () {
            window.location.assign(`./?view=inventario-bitacora&menu=inventario-bitacora&new_sucursal=${this.id_ubicacion}&id_pro=${this.producto.ID}`); 
        }
    }
});
