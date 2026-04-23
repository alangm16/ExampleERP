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
	},
	mounted: function () {
		this.init();
		this.busca_productos();
		this.obtener_categorias();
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
		busca_productos: function () {
			this.productos = [];
			this.loading = true;
			axios
				.get(
					GLOBAL_APISERVER +
						'/private/pos/buscar/?ubi=' +
						this.ubicacion +
						'&c=' +
						this.op_categoria.selected +
						'&b=' +
						this.busqueda
				)
				.then((response) => {
					setTimeout(() => {
						this.loading = false;
						this.productos = response.data.data;

						if (response.data.producto) {
							this.agregar_a_carrito(response.data.producto);
						}
					}, 200);
				})
				.catch(function (error) {
					console.error(error);
				});
		},
		agregar_a_carrito: function (id_producto) {
			axios
				.get(
					GLOBAL_APISERVER +
						'/private/pos/producto/?ubi=' +
						this.ubicacion +
						'&id=' +
						id_producto
				)
				.then((response) => {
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
						carrito.VAL_COSTO = response.data.data.VAL_COSTO;
						carrito.TIPO_COSTO = response.data.data.TIPO_COSTO;
						this.carrito.push(carrito);
					} else {
						var index = this.carrito.findIndex((c) => {
							return (
								c.ID_PRODUCTO === response.data.data.ID_PRODUCTO
							);
						});
						if (index != -1) {
							this.carrito[index].CANTIDAD_EN_CARRITO += 1;
							if(this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].CANTIDAD){
                                toastr.warning("Lo sentimos, ya no tenemos existencias en el producto");
                            	this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                            }
						} else {  
                            if(response.data.data.CANTIDAD <= 0){
								Swal.fire({
								   icon: 'error',
								   title: 'Oops...',
								   text: 'Producto no cuenta con suficientes existencias'
								   
								 })
 
							 }else{
							response.data.data.CANTIDAD_EN_CARRITO = 1;
							this.carrito.push(response.data.data);
							this.existencias = response.data.data.CANTIDAD;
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
				return p.ID_PRODUCTO === id_producto;
			});
			this.carrito.splice(index, 1);
		},
		decrementar_cantidad: function (id_producto) {
			var index = this.carrito.findIndex((p) => {
				return p.ID_PRODUCTO === id_producto;
			});
			if (this.carrito[index].CANTIDAD_EN_CARRITO > 1) {
				this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
			}
		},
		aumentar_cantidad: function (id_producto) {
			var index = this.carrito.findIndex((p) => {
				return p.ID_PRODUCTO === id_producto;
			});
			
			this.carrito[index].CANTIDAD_EN_CARRITO += 1;
			console.log(this.carrito[index]);
			if (this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].CANTIDAD) {
				toastr.warning(
					'Lo sentimos, ya no tenemos existencias en el producto'
				);
				this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
			}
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
				GLOBAL_APISERVER + '/private/inventario/existencias/mover/',
				data
			)
			if(response.data.response === "error_existencias") {
			toastr.error(response.data.message);
			return toastr.error("Existen "+response.data.cantidad+" existencias en esta sucursal.");
			}
			console.log(response.data);

			toastr.success('Productos transferidos');
			
			location.reload();
		}
	},
});
