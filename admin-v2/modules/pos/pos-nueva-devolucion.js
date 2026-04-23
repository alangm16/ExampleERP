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
		fecha: '',
		carrito: [],
		devolucionGarantia: true,
		producto: "",
		id_producto: "",
		devolucion: "",
		ubicacion: $('#dropdownSucursal').attr('ubicacion'),
		cantidad_agregar: "",
		cantidad: "",
		motivo: "",
		pago_anterior: "",
		pago_nuevo: "",
		producto_nuevo: {selected: ''},
		cantidad_max_nuevo: "",
		cantidad_actual: "",
		p_a: "",
		p_n: "",
		diferencia: 0,
		productos: [],
		mensaje: "",
		instancia:0,
		canal:"",
	},
	mounted: async function () {
		this.init();
		this.instancia = id_instancia;
		
		this.busca_productos_venta();
		this.carga_productos();
		await this.eventos();

		$('#select_producto').select2({
         placeholder: "Selecciona un producto",
         language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });
	},
	computed: {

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
		carga_productos: async function (){
			let th = this;
			axios
            .get(
                GLOBAL_APISERVER + '/private/inventario/productos/?ubi=' + this.ubicacion
                )
            .then(response => {
                    this.productos = response.data.data;
                })
            .catch(function (error) {
                console.log(error);
            });
		},
		busca_productos_venta: function () {
			axios
				.get(
					GLOBAL_APISERVER +
						'/private/pos/venta/?id=' + id_venta
				)
				.then((response) => {
					setTimeout(() => {
						this.fecha = response.data.data.FECHA_CREACION;
						this.carrito = JSON.parse(response.data.data.PRODUCTOS);
					}, 200);
				})
				.catch(function (error) {
					console.error(error);
				});
		},
		producto_devolucion: async function (id_producto, nombre_producto, pago_anterior,canal,cantidad) {
			this.id_producto = id_producto;
			this.producto = nombre_producto;
			this.cantidad_agregar = "1";
			this.cantidad = cantidad;
			console.log(cantidad);

			canal ? this.canal = canal : this.canal = "";
			this.p_a = pago_anterior;
			this.pago_anterior = pago_anterior;
			// console.log(this.canal);
			axios
				.get(
					GLOBAL_APISERVER +
						'/private/inventario/existencias_by_producto_ubicaciones/?producto=' + this.id_producto + "&ubicaciones=" + this.ubicacion
				)
				.then((response) => {
					setTimeout(() => {
						this.cantidad_actual = response.data.data[0].CANTIDAD;
					}, 200);
				})
				.catch(function (error) {
					console.error(error);
				});
		},
		tipo_devolucion: function (){
			if (this.devolucion == "Garantía") {
				this.devolucionGarantia = true;
			} else {
				this.devolucionGarantia = false;
			}
		},
		agregar_devolucion: async function (){
			if(parseInt(this.cantidad_agregar) > parseInt(this.cantidad)) 
				return toastr.error("Cantidad no disponible.");

			let th = this;
			if (th.devolucionGarantia) {
	            let post_data = {
	                ID_VENTA: id_venta,
	                ID_PRODUCTO: th.id_producto,
	                ID_UBICACION: th.ubicacion,
	                CANTIDAD: th.cantidad_agregar,
	                MOTIVO: th.motivo                  
	            }
	            if(parseInt(th.cantidad_agregar) > parseInt(th.cantidad_actual)){
					Swal.fire("Aviso!", "Stock insuficiente", "warning");
	            } else {
	            await axios.post(GLOBAL_APISERVER + '/private/pos/garantia/', post_data
	                ).then(function(response) {
	                    if (response.data.response == "success") {
	                        th.errors_inputs = [];
	                        Swal.fire("¡Excelente!", "Devolución agregada", "success");
	                        let put_data2 = {
		                    	ID_PRODUCTO: th.id_producto,
		                    	CANTIDAD: th.cantidad_actual - th.cantidad_agregar,
		                    	ID_UBICACION: th.ubicacion
		                    }
		                    axios.put(GLOBAL_APISERVER + '/private/inventario/existencia_by_producto_ubicacion/', put_data2).then(function(response3){
		                    
		                    })
	                        location.reload();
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
	        } else {
	        	let post_data = {
	                ID_VENTA: id_venta,
	                ID_PRODUCTO_ANTERIOR: th.id_producto,
	                ID_PRODUCTO_NUEVO: th.producto_nuevo.selected,
	                ID_UBICACION: th.ubicacion,
	                CANTIDAD: th.cantidad_agregar,
	                MOTIVO: th.motivo,
	                PAGO_ANTERIOR: th.pago_anterior,
	                PAGO_NUEVO: th.pago_nuevo,
	                DIFERENCIA_DE_PAGOS: parseInt(th.pago_nuevo) - parseInt(th.pago_anterior)
	            }        
	            if(parseInt(th.cantidad_agregar) > parseInt(th.cantidad_max_nuevo)){
					Swal.fire("Aviso!", "Stock insuficiente", "warning");
	            } 
	            else {
	            await axios.post(GLOBAL_APISERVER + '/private/pos/cambio/', post_data
	                ).then(async function(response) {
	                    if (response.data.response == "success") {
		                    th.errors_inputs = [];
		                    let put_data = {
		                    	ID_PRODUCTO: th.id_producto,
		                    	CANTIDAD: parseInt(th.cantidad_actual) + parseInt(th.cantidad_agregar),
		                    	ID_UBICACION: th.ubicacion
		                    }
		                    let put_data2 = {
		                    	ID_PRODUCTO: th.producto_nuevo.selected,
		                    	CANTIDAD: th.cantidad_max_nuevo - th.cantidad_agregar,
		                    	ID_UBICACION: th.ubicacion
		                    }
		                    await axios.put(GLOBAL_APISERVER + '/private/inventario/existencia_by_producto_ubicacion/', put_data).then(function(response2){
		                    })
		                    await axios.put(GLOBAL_APISERVER + '/private/inventario/existencia_by_producto_ubicacion/', put_data2).then(function(response3){
		                    })
		                    //solo para la instancia de huaraches
		                    if ((th.instancia == 45 || th.instancia == "45") &&  parseInt(th.pago_nuevo) > parseInt(th.pago_anterior)) {
			            		console.log(th.id_producto +'---->'+th.producto_nuevo.selected);
			            		console.log(parseInt(th.pago_nuevo) - parseInt(th.pago_anterior));
								var productos_v = [];

								await axios.get(GLOBAL_APISERVER + '/private/pos/producto/?ubi=' + th.ubicacion + '&id='+th.id_producto).then(response => {
								    console.log(response.data.data);
								    productos_v.push(response.data.data);
								})
								await axios.get(GLOBAL_APISERVER + '/private/pos/producto/?ubi=' + th.ubicacion + '&id='+th.producto_nuevo.selected).then(response => {
								    console.log(response.data.data);
								    productos_v.push(response.data.data);
								})

								console.log(productos_v);
								post_data_huaraches = {
								    ID_UBICACION: th.ubicacion,
								    ID_INSTANCIA: th.instancia,
								    TIPO_DE_PAGO: "Cambio",
								    TOTAL: parseInt(th.pago_nuevo) - parseInt(th.pago_anterior),
								    PRODUCTOS: productos_v
								}
								console.log('=========================');
								console.log(post_data_huaraches);
								await axios.post(GLOBAL_APISERVER + '/private/huaraches/venta/cambio/', post_data_huaraches).then(function(response4){
									console.log(response4);
								})

			            	}
							await Swal.fire("¡Excelente!", "Devolución agregada", "success");
		                    location.reload();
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
	        }
		},
		precio_nuevo:  function () {
			let th = this;
			let params = {
				id: this.producto_nuevo.selected,
				ubicacion: this.ubicacion,
			}
			 axios
	            .get(
	                GLOBAL_APISERVER + '/private/inventario/producto/existencias/', { params }
	                )
	            .then(response => {
					console.log(response.data.data.PRECIO);
	            	th.p_n = response.data.data.PRECIO;
					th.pago_nuevo = th.cantidad_agregar * th.p_n;

	                th.cantidad_max_nuevo = response.data.data.CANTIDAD;
	                th.ajustar_diferencia();
	            })
	            .catch(function (error) {
	                console.log(error);
	            });
		},
		obtener_precio: async function () {
			let th = this;
			console.log('entro');
			axios
				.get(
					GLOBAL_APISERVER + '/private/inventario/producto/precio_mayoreo/?id=' + th.producto_nuevo.selected + '&canal=' + th.canal
					)
				.then(response => {
					th.p_n = response.data.data;
				}
				)
				.catch(error => {
					console.log(error);
				}
				)
		},
        ajustar_diferencia: function (){
			this.diferencia = parseInt(this.pago_nuevo) - parseInt(this.pago_anterior);

	        if (parseInt(this.pago_nuevo) < parseInt(this.pago_anterior)){
	            this.mensaje = "Se debe al cliente: $" + Math.abs(this.diferencia); 
	        } else if (parseInt(this.pago_nuevo) == parseInt(this.pago_anterior)) {
	            this.mensaje = "No hay diferencia de precios";
	        } else {
	            this.mensaje = "El cliente debe: $" + this.diferencia;
	        }
        },
        eventos: async function()
        {
        	let th = this;
            $('#select_producto').on("change", function (e) { 
                if ($(this).val()!=""){
                	th.producto_nuevo.selected = $(this).val();
                    th.precio_nuevo();
                    
                    } 
            });
        },
		ajustar_precios: function () {
			if(parseInt(this.cantidad_agregar) > parseInt(this.cantidad)) 
				return toastr.error("Cantidad no disponible.");
			
			// console.log(response.data.data.PRECIO);
			let th = this;
			this.pago_anterior = this.cantidad_agregar * this.p_a;
			this.pago_nuevo = this.cantidad_agregar * this.p_n;	
			th.ajustar_diferencia();
		}
	},
});
