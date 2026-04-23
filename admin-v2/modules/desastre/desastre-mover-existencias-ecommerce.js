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
		productos_ad: [],		
		op_proveedor: { selected: '' },
		proveedores: [],
		op_editorial: { selected: '' },
		editoriales: [],
		productos: [],
		carrito: [],
		carritoprev: [],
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
		showSelectAll: false,
		isDisabled: true,	
		res2: "",	
		res3: "",
		token: "",
		description: ""
	},
	mounted: async function () {
		this.init();
		await this.obtener_token ();
		this.busca_productos();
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
		obtener_token: function(){
            let th = this;
            axios
            .get(GLOBAL_APISERVER + '/private/eldesastre/get/token/metabooks')
            .then(response => {
                console.log(response);
                let token = response.data;
                token =  token.replace(/\s/g, '');
               th.token = token;
               console.log(th.token);
            })
            .catch(function(error){
                console.log(error);
            })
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
						'/private/pos/buscar/?ubi=' +
						this.ubicacion +
						'&c=' +
						"Librería" +
						'&b=' +
						this.busqueda +
						'&prov=' +
						this.op_proveedor.selected +
						'&edit=' +
						this.op_editorial.selected
				)
				.then((response) => {
					setTimeout(() => {
						this.loading = false;
						this.productos = response.data.data;
						this.isDisabled = false;
						// console.log(this.productos);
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
				return	
			}
			KTApp.blockPage({
				overlayColor: '#000000',
				state: 'primary',
				message: 'Procesando...'
			});			
			let prodAgregar = this.productos.filter(prod=> Number(prod.CANTIDAD) > 0);			
			function agregar_siguiente(i) {
				if (i === prodAgregar.length) {
					KTApp.unblockPage();
					return;
				}
				th.agregar_a_carrito(prodAgregar[i].ID_PRODUCTO)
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
			await axios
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
						//carrito.CATEGORIA = this.op_categoria_np.selected;
						let carrito = {};
						carrito.CANTIDAD_EN_CARRITO = 1;
						carrito.NOMBRE = this.nombre_np;						
						carrito.PRECIO = this.precio_np;
						carrito.VAL_COSTO = response.data.data.VAL_COSTO;
						carrito.TIPO_COSTO = response.data.data.TIPO_COSTO;
						carrito.IMAGEN = null;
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
								console.log("hola alberto", response.data.data.NOMBRE);
								let carritoprev = response.data.data;
								console.log("CARRITO PREV",carritoprev);
								axios
								.get(									
									GLOBAL_APISERVER +
									'/private/eldesastre/search/producto/isbn/meta?isbn=' +
									response.data.data.SKU
								)								
								.then((response) =>{									
									if (response.data.message != "No se encontraron datos"){
										let arr = response.data;
										let id_libro = "";
										this.res2 = JSON.parse(arr);
										this.res3 = this.res2.content[0].coverUrl;
										id_libro = this.res2.content[0].productId;
									this.description = this.res2.content[0].mainDescription;
									carritoprev.DESCRIPCION = this.description;
									carritoprev.URL = this.res3;
										let url = this.res3 + "?access_token=" + this.token;
										let nombre_file = carritoprev.NOMBRE.replace(/ /g, "-");
										console.log("URL", url);
												axios.get(GLOBAL_APISERVER +'/private/ecommerce/guardar_imagenes/?url='+url+'&nombre_file='+ nombre_file
													).then((response) => {
														console.log(response);
														carritoprev.IMAGEN = response.data.filename;
													})
													.catch((error) => {
														console.log(error);
													});
										
										axios.get(GLOBAL_APISERVER + '/private/eldesastre/libro/metabooks/?id_libro=' + id_libro
										).then((response) => {
											if (response.data.Response == "Success") {
												carritoprev["ETIQUETA"] = response.data.data;
											}else{
												carritoprev["ETIQUETA"] = "";
											}
										})
											.catch((error) => {
												console.log(error);
											});
										carritoprev.CANTIDAD_EN_CARRITO = 1;
									this.carrito.push(carritoprev);
									}
									else {			
										carritoprev["ETIQUETA"] = "";
										carritoprev.URL = "";
										carritoprev.CANTIDAD_EN_CARRITO = 1;
										this.carrito.push(carritoprev);
									}
								});
							// response.data.data.CANTIDAD_EN_CARRITO = 1;
							// response.data.data.URL = this.res3; 
							// console.log("response",response.data.data);
							// this.carrito.push(response.data.data);							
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
		obtener_proveedores: function() {
            axios
				.get( GLOBAL_APISERVER + "/private/inventario/productos/proveedores/libreria/")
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
                .get( GLOBAL_APISERVER + "/private/inventario/productos/editoriales/")
                .then(response => {					
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.editoriales =  response.data.data;
					this.editoriales = this.editoriales.filter(prov => prov.NOMBRE != "");					
                })
                .catch(error => {
                    console.log(error);
                });
        },
		confirmar_movimiento: async function () {
			if(this.carrito.length<=0) {
				toastr.warning('Se deben seleccionar productos hacia el carrito')
				return;
			}


			

			let data = {
				carrito: this.carrito,
			}
			
			let response = await axios 
			.put(
				GLOBAL_APISERVER + '/private/inventario/existencias/mover-ecommerce/',
				data
			)

			console.log(response);

			toastr.success('Productos transferidos');

			location.reload();
			
		
		}
	},
});
