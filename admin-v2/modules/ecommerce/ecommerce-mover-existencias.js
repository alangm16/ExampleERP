axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
	components: {
		Pagination,
	},
	data: {
		no_image: 'assets/media/clever/no-image.png',
		image: GLOBAL_PUBLIC_REPO,
		busqueda: '',
		categorias: [],
		productos_ad: [],
		op_categoria: { selected: '' },
		productos: [],
		carrito: [],
		op_categoria_np: { selected: 'Cafetería' },		
		op_proveedor: { selected: '' },
		proveedores: [],
		op_editorial: { selected: '' },
		editoriales: [],
		sku_np: '',
		nombre_np: '',
		precio_np: '',
		cantidad_np: 1,
		pagina_actual: 1,
		por_pagina: 20,
		id_venta: '',
		instancia: '',
		ubicacion: $('#dropdownSucursal').attr('ubicacion'),
		existencias: 0,
		loading: false,
		ubicacion_destino: 'default',
		showSelectAll: false,
		isDisabled: true,
	},
	mounted: async function () {
		this.init();
		this.busca_productos();
		this.obtener_categorias();
		this.obtener_proveedores();		
		this.obtener_editoriales();
	},
	computed: {
		mostrar_productos_paginacion() {
			let startIndex = this.por_pagina * (this.pagina_actual - 1);
			let endIndex = startIndex + this.por_pagina;
			$('.VuePagination')
				.children('nav')
				.addClass('d-flex flex-column align-items-end');
			return this.productos.slice(startIndex, endIndex);
		},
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
			
		},
		busca_productos: function () {
			this.productos = [];
			this.loading = true;
			this.pagina_actual = 1;
			if (this.op_proveedor.selected || this.op_editorial.selected) {				
				this.showSelectAll = true;
				this.isDisabled = true;
			} else {				
				this.showSelectAll = false;
			}
			axios
				.get(
					GLOBAL_APISERVER +
						'/private/ecommerce/productos_ecommerce/?b=' + 
						this.busqueda +
						'&prov=' +
						this.op_proveedor.selected +
						'&edit=' +
						this.op_editorial.selected
				)
				.then((response) => {
					console.log(response);
					setTimeout(() => {
						this.loading = false;
						this.productos = response.data.data;
						this.isDisabled = false;
						if (response.data.producto) {
							this.agregar_a_carrito(response.data.producto);
						}
					}, 200);
				})
				.catch(function (error) {
					console.error(error);
				});
		},
		updateSelectorProv: function () {
			if (this.op_proveedor.selected !== '') {
				this.op_editorial = {selected: ''};
			}
		},
		updateSelectorEdit: function () {
			if (this.op_editorial.selected !== '') {
				this.op_proveedor = {selected: ''};
			}
		},
		seleccionar_todos: function (){
			let th=this;
			if (this.productos.length==0) {
				toastr.warning("Lo sentimos, no hay productos de este proveedor");
				return;	
			}
			KTApp.blockPage({
				overlayColor: '#000000',
				state: 'primary',
				message: 'Procesando...'
			});	
			console.log(this.productos);		
			let prodAgregar = this.productos.filter(prod=> Number(prod.EXISTENCIAS) > 0);
			console.log(prodAgregar);		
			function agregar_siguiente(i) {
				if (i === prodAgregar.length) {
					KTApp.unblockPage();
					return;
				}
				th.agregar_a_carrito(prodAgregar[i].ID)
					.then(() => {
						agregar_siguiente(i+1);
					});
			}
			agregar_siguiente(0);
		},
		deseleccionar_todos: function (){
			this.carrito = [];
		},
		agregar_a_carrito: async function (id_producto) {
			console.log(id_producto);
			await axios
				.get(
					GLOBAL_APISERVER +
						'/private/ecommerce/producto/?ubi=' +
						this.ubicacion +
						'&id=' +
						id_producto
				)
				.then((response) => {
					console.log(response);
					// console.log(response.data.data.VAL_COSTO);
					// console.log(response.data.data.TIPO_COSTO);
					if (
						response.data.errors ==
						'No hay datos para esta combinación de parámetros'
					) {
						console.log(response.data.data);
						let carrito = {};
						carrito.CANTIDAD_EN_CARRITO = 1;
						carrito.NOMBRE = this.nombre_np;
						//carrito.CATEGORIA = this.op_categoria_np.selected;
						carrito.PRECIO = this.precio_np;
						carrito.IMAGEN = null;
						carrito.VAL_COSTO = null;
						carrito.TIPO_COSTO = null;
						this.carrito.push(carrito);

					} else {
						var index = this.carrito.findIndex((c) => {
							return (
								c.ID === response.data.data.ID
							);
						});

						if (index != -1) {
							//alert("hellobo");
							console.log(index);
							this.carrito[index].CANTIDAD_EN_CARRITO += 1;
							if(this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].EXISTENCIAS){
                                toastr.warning("Lo sentimos, ya no tenemos existencias en el producto");
                            	this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                            }
						} else {
							//alert("holis");
							//response.data.data.CANTIDAD_EN_CARRITO = 1;
							//this.carrito.push(response.data.data);
							//this.existencias = response.data.data.EXISTENCIAS;

                            if(response.data.data.EXISTENCIAS <= 0){
								Swal.fire({
								   icon: 'error',
								   title: 'Oops...',
								   text: 'Producto no cuenta con suficientes existencias'
								   
								 })
 
							 }else{
							 	//alert("uno mas");
								let carritoprev = response.data.data;
								carritoprev.CANTIDAD_EN_CARRITO = 1;
							//response.data.data.CANTIDAD_EN_CARRITO = 1;
							this.carrito.push(carritoprev);
							this.existencias = response.data.data.EXISTENCIAS;
							 }
						}
					}
					//toastr.success('Producto agregado');
				})
				.catch(function (error) {
					console.error(error);
				});
		},
		eliminar_producto: function (id_producto) {
			var index = this.carrito.findIndex((p) => {
				return p.ID === id_producto;
			});
			this.carrito.splice(index, 1);
		},
		decrementar_cantidad: function (id_producto) {
			var index = this.carrito.findIndex((p) => {
				return p.ID === id_producto;
			});
			if (this.carrito[index].CANTIDAD_EN_CARRITO > 1) {
				this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
			}
		},
		aumentar_cantidad: function (id_producto) {
			var index = this.carrito.findIndex((p) => {
				return p.ID === id_producto;
			});
			
			this.carrito[index].CANTIDAD_EN_CARRITO += 1;
			console.log(this.carrito[index]);
			if (this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].EXISTENCIAS) {
				toastr.warning(
					'Lo sentimos, ya no tenemos existencias en el producto'
				);
				this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
			}
		},
		obtener_proveedores: function() {
            axios
				.get( GLOBAL_APISERVER + "/private/ecommerce/productos/proveedores/")
                .then(response => {					
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.proveedores =  response.data.data;
					this.proveedores = this.proveedores.filter(prov => prov.NOMBRE != "");					
                })
                .catch(error => {
                    console.log(error);
                });
        },
		obtener_editoriales: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/ecommerce/productos/editoriales/")
                .then(response => {					
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.editoriales =  response.data.data;
					this.editoriales = this.editoriales.filter(prov => prov.NOMBRE != "");					
                })
                .catch(error => {
                    console.log(error);
                });
        },
		obtener_categorias: function () {
			axios
				.get(GLOBAL_APISERVER + '/private/inventario/categorias/')
				.then((response) => {
					this.categorias = response.data.data;
				})
				.catch((error) => {
					console.error(error);
				});
		},
		confirmar_movimiento: async function () {
			if(this.carrito == []) {
				toastr.warning('Se deben seleccionar productos hacia el carrito')
				return;
			}

			if(this.ubicacion_destino == 'default'){
				toastr.warning('Se debe seleccionar una ubicación de destino')
				return;
			}

			let data = {
				origen: this.ubicacion,
				destino: this.ubicacion_destino,
				carrito: this.carrito,
			}
			
			let response = await axios.put(
				GLOBAL_APISERVER + '/private/inventario/existencias/mover-ecommerce-inventaro/',
				data

			)
			console.log(response);
			if(response.data.response === "error_existencias") {
			toastr.error(response.data.message);
			return toastr.error("Existen "+response.data.cantidad+" existencias en esta sucursal.");
			}
			console.log(response.data);
			toastr.success('Productos transferidos');
			location.reload();
		},
		sincronizar_inventario: async function () {
			let response = await axios.put(
				GLOBAL_APISERVER + '/private/ecommerce/sincronizar_productos/'
			)
			console.log(response);
			if(response.data.response === "error") {
			toastr.error(response.data.message);
			return toastr.error("No se realizó la sincronización.");
			}
			console.log(response.data);
			toastr.success('Productos sincronizados');
		}
	},
});
