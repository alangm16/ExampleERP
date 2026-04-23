axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue ({
	el: "#vue-content",
	data: {
        car_to_insert: {},
    	caracteristicas: [],
		car_val: [],
		repo: GLOBAL_PUBLIC_REPO,
		dropzone_propiedad_imagen: "",
		nombre_imagen: "",
		contador_car_val: 0,
		contador_aciertos: 0,
		contador_errores: 0,
		//dropzone_productos_excel: "",
		existe_imagen: false,
		//KTDropzoneDemo: function() {},
	},
	mounted: function() {
        this.init();
        this.verificar_variante();
		let th=this;
		/* this.KTDropzoneDemo = function () {
			// Private functions
			var demo1 = function () {	
																				
				// multiple file upload;
			
			
				$('#kt_dropzone_2').dropzone({
					url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
					paramName: "myFile", // The name that will be used to transfer the file
					maxFiles: 1,
					maxFilesize: 10, // MB
					addRemoveLinks: true,
					headers: { 
						"token": GLOBAL_TOKEN,
						"sesion": GLOBAL_SESION
					},
					accept: function (file, done) {
						if (file.name == "justinbieber.jpg") {
							done("Naha, you don't.");
						} else {
							done();
						}
					},					
					success : function(file, response) { 
					console.log(response);
					if(response.response === "ok") {
						th.nombre_imagen = response.filename;
					}
					},
					init: function () {
						var e = this;
						$("#clear-dropzone").on("click", function () {
							e.removeAllFiles()
						}),
						this.on("sending", function (file, xhr, formData) {
							formData.append("id_producto", id_producto);							
						}),
						this.on("maxfilesexceeded", function(file) {
							toastr.warning("Solo se puede subir una imagen");
							this.removeFile(this.files[1]);
							// this.addFile(file);
					  });							
					}
				})
			}
			console.log("3");
			return {
				// public functions
				init: function () {
					demo1();
				}
			};								
		}(); */
	},
	methods: {	
		init: function () {
			let th = this;
			axios
			.get(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val-alt/?producto=" +id_producto)
			.then(response =>{
				//$("#form-caracteristicas").html("");
				this.car_val = response.data.data;
				this.contador_car_val = this.car_val.length;
            	$.each( response.data.data, function( key, value ) {
            		if (value.TIPO == "NUM") {
            			//$("#form-caracteristicas").append(th.html_seccion_num(value));
            		}
            		else if (value.TIPO == "TXT") {
            			//$("#form-caracteristicas").append(th.html_seccion_txt(value));
            		}
            		else if (value.TIPO == "BOOL") {
                    // $("#form-caracteristicas").append(html_seccion_youtube(value));
                	}
                	else if (value.TIPO == "MULTI") {
						arr_opciones = jQuery.parseJSON(value.OPCIONES);
                		let opciones = [];
                		$.each(arr_opciones, function( key, value ) {
                			opciones.push(value.TIPO);						          
				        });				        
                		value.OPCIONES = opciones;
                		//$("#form-caracteristicas").append(th.html_seccion_multi(value));
                	}
					else if (value.TIPO == "MULTI_SELECT"){
						arr_opciones = jQuery.parseJSON(value.OPCIONES);
						arr_valores = jQuery.parseJSON(value.VALOR);
						let opciones = [];
						let valores = [];
				        $.each(arr_opciones, function( key, value ) {
				        	opciones.push(value.TIPO);			        	
				        });
				        $.each(arr_valores, function( key, value ) {
				        	valores.push(value.VALOR);	
				        });	
				        value.OPCIONES = opciones;
				        value.VALOR = valores;
						//$("#form-caracteristicas").append(th.html_seccion_multi_select(value));
						$(document).ready(function() {
							$(`.multiple-select-${value.ID_CARACTERISTICA}`).select2({
								placeholder: "Selecciona multiples opciones"
							});
						});

					}
					else if (value.TIPO == "IMG") {
						//console.log("1");
						//console.log(value.VALOR);						
						if (value.VALOR == null){
							existe_imagen=false;
						}
						else if (value.VALOR == ""){
							existe_imagen=false;							
						}
						else {
							existe_imagen=true;							
						}								
						/* $("#form-caracteristicas").append(th.html_seccion_img(value));
							KTUtil.ready(function () {
									console.log("5");
									th.KTDropzoneDemo.init();								
						}); */
						if(value.VALOR == null || value.VALOR == ''){
							$(document).ready(function () {							
								const el = document.getElementById('columnas-'+value.ID_CARACTERISTICA);
								el.classList.add('col-12');
								el.classList.remove('col-sm-4');		
								
								this.dropzone_propiedad_imagen = {
									url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
									paramName: "myFile", // The name that will be used to transfer the file
									maxFiles: 1,
									maxFilesize: 10, // MB
									addRemoveLinks: true,
									headers: { 
										"token": GLOBAL_TOKEN,
										"sesion": GLOBAL_SESION
									},
									accept: function (file, done) {
										if (file.name == "justinbieber.jpg") {
											done("Naha, you don't.");
										} else {
											done();
										}
									},					
									success : function(file, response) { 
										if(response.response === "ok") {
											th.nombre_imagen = response.filename;
											th.actualizar_valor_img(response.filename);
										}
									},
									init: function () {
										var e = this;
										$("#clear-dropzone").on("click", function () {
											console.log("reomiviendo");
											e.removeAllFiles()
										}),
										this.on("sending", function (file, xhr, formData) {
												formData.append("id_producto", id_producto);							
										}),
										this.on("maxfilesexceeded", function(file) {
											toastr.warning("Solo se puede subir una imagen");
											this.removeFile(this.files[1]);
										});							
									}
								}; 
								this.dropzone_propiedad_imagen = new Dropzone("#kt_dropzone_2", this.dropzone_propiedad_imagen);
							});	
						}else if(value.VALOR != null && value.VALOR != ''){
							$(document).ready(function () {
								const el = document.getElementById('columnas-'+value.ID_CARACTERISTICA);
								el.classList.add('col-12');
								el.classList.remove('col-sm-4');
							});
						}
					}
            	});
				/* this.limpiar_dropzone();
            	this.listener_btn_save_txt();
            	this.listener_btn_save_multi();
            	this.listener_btn_save_num();
				this.listener_btn_save_multi_select();

				this.listener_btn_save_img(); */

            	$('[data-toggle="tooltip"]').tooltip();
			})
			.catch(error => {
				console.log(error);
			})			
		},		
		/* html_seccion_txt: function(obj) {
        	html =  `
            <div class="form-group row align-items-start">
                <label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-theme="dark" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
                    `+obj.CARACTERISTICA+`
                    <i class="far fa-question-circle"></i>
                </label>
                <div class="col-lg-8 col-xl-6">
                    <textarea id="seccion-`+obj.ID+`" rows="6" class="form-control" placeholder="`+obj.PLACEHOLDER+`">`+obj.VALOR+`</textarea>
                </div>
                <div class="col-md-1 pl-lg-0 align-self-end">
                    <button type="button" class="btn btn-icon btn-outline-primary btn-sm mt-2 mt-lg-0 mb-lg-1 my- btn-save-txt" key="`+obj.ID+`">
                        <i class="fas fa-save"></i>
                    </button>
                </div
            </div>
        	<hr>
        	`;			
        	return html;			
    	}, */
		/* html_seccion_multi: function (obj) {
        	arr_opciones = jQuery.parseJSON( obj.OPCIONES );
        	str_options = "";
        	selected = false;
	        $.each( arr_opciones, function( key, value ) {
	            if (obj.VALOR == value.TIPO) {
	                selected = true;
	                str_options = str_options + '<option value="'+value.TIPO+'" selected>'+value.TIPO+'</option>';
	            }
	            else{
	                str_options = str_options + '<option value="'+value.TIPO+'">'+value.TIPO+'</option>';   
	            }	            
	        });
	        if (!selected){
	            str_options = '<option value="none" selected="" disabled="">'+obj.PLACEHOLDER+'</option>' + str_options;
	        }
        	html =  `
            <div class="form-group row align-items-start">
                <label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
                    `+obj.CARACTERISTICA+`
                    <i class="far fa-question-circle"></i>
                </label>
                <div class="col-lg-8 col-xl-6">
                    <select id="seccion-`+obj.ID+`" class="form-control custom-select">
                        `+str_options+`
                    </select>
                </div>
                <div class="col-md-1 pl-lg-0 align-self-center">
                    <button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-multi" key="`+obj.ID+`">
                        <i class="fas fa-save"></i>
                    </button>
                </div>
            </div>
        	`;
        	return html;
    	}, */
		/* html_seccion_num: function(obj) {
       	 html =  `
            <div class="form-group row align-items-start">
                <label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
                    `+obj.CARACTERISTICA+`
                    <i class="far fa-question-circle"></i>
                </label>
                <div class="col-lg-8 col-xl-6">
                    <input type="number" step="any" id="seccion-`+obj.ID+`" class="form-control" placeholder="`+obj.PLACEHOLDER+`" value="`+obj.VALOR+`"/>
                </div>
                <div class="col-md-1 pl-lg-0 align-self-center">
                    <button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-num" key="`+obj.ID+`">
                        <i class="fas fa-save"></i>
                    </button>
                </div
            </div>
        	<hr>
        	`;
        	return html;
    	}, */
		/* html_seccion_img: function(obj) {
			console.log("2");
			console.log(existe_imagen);
		if (existe_imagen != true){
       	 html =  `
			<div class="form-group row align-items-start">
				<label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
					`+obj.CARACTERISTICA+`
					<i class="far fa-question-circle"></i>
				</label>
				<div class="col-lg-8 col-xl-6">				
				<div class="col-md-12" >
					<button id="clear-dropzone" class="btn btn-danger mb-1 d-none" ><i class="ft-trash"></i>Clear Dropzone</button>
						<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
							<div class="dropzone-msg dz-message needsclick">
								<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
							</div>
						</div>
				</div>
		       </div>
				<div class="col-md-1 pl-lg-0 align-self-end">
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-img" key="`+obj.ID+`">
						<i class="fas fa-save"></i>
					</button>
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-clear-dropzone" key="`+obj.ID+`">
						<i class="fas fa-trash"></i>
					</button>
				</div
			</div>			
        	`;
        	return html;
		}
		else if(existe_imagen != false){
			html =  `
			<div class="form-group row align-items-start">
				<label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
					`+obj.CARACTERISTICA+`
					<i class="far fa-question-circle"></i>
				</label>
				<div class="col-lg-8 col-xl-6">				
				<div class="symbol symbol-150 symbol-sm flex-shrink-0 ml-5"><img src="${GLOBAL_PUBLIC_REPO}/${obj.VALOR}" alt="Sin imágen"></div>
		       </div>
				<div class="col-md-1 pl-lg-0 align-self-end">
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-img" key="`+obj.ID+`">
						<i class="fas fa-trash"></i>
					</button>
				</div
			</div>			
        	`;
        	return html;

		}


    	}, */
		limpiar_dropzone: function () {
			$(".btn-clear-dropzone").on("click", function () {
				$("#clear-dropzone").click();
			});
		},
		/* listener_btn_save_img: function () {
			let th=this;
    		$( ".btn-save-img" ).click(function() {
				console.log("5");
    			var key = $(this).attr("key");
    			var value = $("#seccion-"+key).val();
                // if ($(this).attr("tipo") == "ckeditor") {
                //     value = CKEDITOR.instances["txt-"+$(this).attr("key")].getData();
                // }
                var obj_seccion = {
            	   ID:key,
            	   VALOR:th.nombre_imagen
                }
                axios
                	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
               	    .then(response => {
            		  let { message, response: res } = response.data;
            		  if(res === "error") return toastr.error(message);
            		  toastr.success("CORRECTO\n Registro(s) Actualizado(s) correctamente");
					  location.reload();
            	    })
            	   .catch(error => {
            		  console.log(response);
            	   })
        	});
    	}, */
    	/* listener_btn_save_txt: function () {
    		$( ".btn-save-txt" ).click(function() {
    			var key = $(this).attr("key");
    			var value = $("#seccion-"+key).val();
                // if ($(this).attr("tipo") == "ckeditor") {
                //     value = CKEDITOR.instances["txt-"+$(this).attr("key")].getData();
                // }
                var obj_seccion = {
            	   ID:key,
            	   VALOR:value
                }
                axios
                	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
               	    .then(response => {
            		  let { message, response: res } = response.data;
            		  if(res === "error") return toastr.error(message);
            		  toastr.success("CORRECTO\n Registro(s) Actualizado(s) correctamente");
            	    })
            	   .catch(error => {
            		  console.log(response);
            	   })
        	});
    	}, */
		/* listener_btn_save_multi: function () {
    		$( ".btn-save-multi" ).click(function() {
    			var key = $(this).attr("key");
    			var value = $("#seccion-"+key).val();  
    			var obj_seccion = {
    				ID:key,
    				VALOR:value
    			}
    		axios
            	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
            	.then(response => {
            		let { message, response: res } = response.data;
            		if(res === "error") return toastr.error(message);
            		toastr.success("CORRECTO\n Registro(s) Actualizado(s) correctamente");
            	})
            	.catch(error => {
            		console.log(response);
            	})
    		});
    	}, */
		/* listener_btn_save_num: function () {
    		$( ".btn-save-num" ).click(function() {
    			var key = $(this).attr("key");
    			var value = $("#seccion-"+key).val();  
    			var obj_seccion = {
    				ID:key,
    				VALOR:value
    			}
    			axios
            	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
            	.then(response => {
            		let { message, response: res } = response.data;
            		if(res === "error") return toastr.error(message);
            		toastr.success("CORRECTO\n Registro(s) Actualizado(s) correctamente");
            	})
            	.catch(error => {
            		console.log(response);
            	})
    		});
    	}, */		
         verificar_variante: async function() {
            //console.log("hola");
            var variantes = document.getElementById("variantes");
            let th = this;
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
    	/* open_modal_caracteristicas: function() {
    		axios
    			.get(GLOBAL_APISERVER + "/private/ecommerce/caracteristicas/no-asignadas/?producto="+id_producto)
    			.then(response => {
    				console.log(response);
    				this.caracteristicas = response.data.data
    				$("#modal-agregar-caracteristica").modal("show");
    			})
    			.catch(error => {
    				console.log(error);
    			});
    	}, */
    	/* btn_agregar_caracteristica: function () {
        	this.open_modal_caracteristicas();
    	}, */
    	/* btn_insertar_producto_car: function () {
    		this.car_to_insert.ID_PRODUCTO = id_producto;
    		var obj_producto_car = angular.toJson(this.car_to_insert);
    		if (id_producto) {
    			axios
    			.post(GLOBAL_APISERVER + "/private/ecommerce/producto/caracteristica/", obj_producto_car)
    			.then(response => {
    				toastr.success("CORRECTO\n Característica agregada correctamente");
    				location.reload();
    			})
    			.catch(error => {
    				console.log(error);
    			})
    		}
    	}, */
		/* html_seccion_multi_select: function (obj) {
			arr_opciones = jQuery.parseJSON( obj.OPCIONES );
			arr_valores = jQuery.parseJSON( obj.VALOR );
        	str_options = "";

	        $.each( arr_opciones, function( key, value ) {
				if(Array.isArray(arr_valores)){
					var igual = false;
					$.each( arr_valores, function( key, val ){
						if ( val.VALOR == value.TIPO ) {
							igual = true;
						}
					});
					if ( igual === true ) {
						str_options = str_options + '<option value="'+value.TIPO+'" selected>'+value.TIPO+'</option>';
					} else {
						str_options = str_options + '<option value="'+value.TIPO+'">'+value.TIPO+'</option>';   
					}
				} else {
					str_options = str_options + '<option value="'+value.TIPO+'">'+value.TIPO+'</option>';
				}
	        });

        	html =  `
            <div class="form-group row align-items-start">
                <label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="`+obj.TOOLTIP+`" for="seccion-`+obj.ID+`">
                    `+obj.CARACTERISTICA+`
                    <i class="far fa-question-circle"></i>
                </label>
                <div class="col-lg-8 col-xl-6">
                    <select id="seccion-`+obj.ID+`" class="form-control custom-select multiple-select-`+obj.ID+`" multiple="multiple">
                        `+str_options+`
                    </select>
                </div>
                <div class="col-md-1 pl-lg-0 align-self-center">
                    <button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-multi-select" key="`+obj.ID+`">
                        <i class="fas fa-save"></i>
                    </button>
                </div>
            </div>
        	`;
        	return html;
		}, */
		/* listener_btn_save_multi_select: function () {
			$( ".btn-save-multi-select" ).click(function() {
    			var key = $(this).attr("key");
    			var arr_value = $("#seccion-"+key).val();
				var string_value = "[";

				if (arr_value.length > 0) {
					$.each( arr_value, function( key, value ) {
						string_value += "{\"VALOR\":\"" + value + "\"},";
					});
					string_value = string_value.substring(0,string_value.length-1) + "]";
				} else{
					string_value = null;
				}
				
				var obj_seccion = {
    				ID:key,
    				VALOR:string_value
    			}

				axios
					.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
					.then(response => {
						let { message, response: res } = response.data;
						if(res === "error") return toastr.error(message);
						toastr.success("CORRECTO\n Registro(s) Actualizado(s) correctamente");
					})
					.catch(error => {
						console.log(error);
					})
    		});
		}, */
		listener_btn_save_img: function (id,value,opcion) {
			let th=this;
            var obj_seccion = {
               ID:id,
               VALOR:value
            }
               axios
              	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
             	    .then(response => {
             	    	console.log(response);
            		  let { message, response: res } = response.data;
            		  if(res === "error"){
							this.contador_carga_errores(1,opcion);
						}else{
            		  		this.contador_carga_aciertos(1,opcion);
            		  }
            	    })
            	.catch(error => {
            		  console.log(response);
            	})
    	},
    	listener_btn_save_txt: function (id,value,opcion) {
                var obj_seccion = {
            	   ID:id,
            	   VALOR:value
                }
                axios
                	.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
               	    .then(response => {
               	    	console.log(response);
            		  let { message, response: res } = response.data;
            		  if(res === "error"){
							this.contador_carga_errores(1,opcion);
						}else{
            		  		this.contador_carga_aciertos(1,opcion);
            		  }
            	    })
            	   .catch(error => {
            		  console.log(response);
            	   })
    	},	
		listener_btn_save_multi_select: function (id,value,opcion) {				
				var obj_seccion = {
    				ID:id,
    				VALOR:value
    			}

				axios
					.put(GLOBAL_APISERVER + "/private/ecommerce/producto/car-val/", obj_seccion)
					.then(response => {
						console.log(response);
						let { message, response: res } = response.data;
						if(res === "error"){
							this.contador_carga_errores(1,opcion);
						}else{
            		  		this.contador_carga_aciertos(1,opcion);
            		  }
					})
					.catch(error => {
						console.log(error);
					})
		},
		contador_carga_aciertos: function (num,opcion){
	        this.contador_aciertos +=num;
	        let cont_aciertos = this.contador_aciertos;
	            if(cont_aciertos == this.contador_car_val){
	            	let res = "acierto";
					this.mensaje_redireccionamiento(res,opcion);
				}
		},
		contador_carga_errores: function (num,opcion){
				this.contador_errores +=num;
	            if(this.contador_errores >0){
	            	let res = "error";
					this.mensaje_redireccionamiento(res,opcion);
				}
		},
		mensaje_redireccionamiento: function (res,opcion){
			if(res=="acierto"){
				Swal.fire("Excelente!","Datos actualizados correctamente", "success");  
				this.opciones(opcion);
			}else if(res="error"){
				Swal.fire('Error!', 'No se actualizaron los datos', 'warning');
			}
		},
		opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { location.reload(); }
        
            //Guardar/Actualizar y Salir
            if(opcion === 2) { location.href ="./?view=ecommerce-productos&menu=ecommerce-productos"; }
            
        },
		guardar_caracteristicas: function (opcion) {
			let th=this;
			let valor = 0;
			$.each( this.car_val, function( key, value ) {
            	if (value.TIPO == "NUM") {
            		th.listener_btn_save_txt(value.ID,value.VALOR,opcion);          		
            	}
            	else if (value.TIPO == "TXT") {
            		th.listener_btn_save_txt(value.ID,value.VALOR,opcion);
            	}
            	else if (value.TIPO == "BOOL") {                
              	}
               	else if (value.TIPO == "MULTI") {  
               		th.listener_btn_save_txt(value.ID,value.VALOR,opcion);
                }
				else if (value.TIPO == "MULTI_SELECT"){
					if(!value.FORMATO){
						let string_value = "[";				 
						var arr_value = $("#seccion-"+value.ID_CARACTERISTICA).val();			
							if (arr_value.length > 0) {
								$.each( arr_value, function( key, value ) {
									string_value += '{"VALOR":"'+value+'"},';
								});
								string_value = string_value.substring(0,string_value.length-1) + "]";
							} else{
								string_value = null;
							}
						value.VALOR = string_value;
						th.listener_btn_save_multi_select(value.ID,value.VALOR,opcion);
					}else if (value.FORMATO == 1){
						th.listener_btn_save_multi_select(value.ID,value.VALOR,opcion);
					}
				}
				else if (value.TIPO == "IMG") {																	
					th.listener_btn_save_img(value.ID,value.VALOR,opcion);
				}
            });
		},
		actualizar_valor: function (indice,id_caract){        	
			let input_value =document.getElementById(id_caract).value;
			console.log(input_value);
			$.each( this.car_val, function( key, value ) {
				if(value.ID_CARACTERISTICA == id_caract){
					value.VALOR = input_value;
				}
	        });
		},
		actualizar_valor_img: function(nombre){
			$.each( this.car_val, function( key, value ) {
				if (value.TIPO == "IMG") {	
				value.VALOR =  nombre;
				}															
			});
		},
		actualizar_valor_multi_select: function (indice,id_caract){		
			let th=this;	
			$(document).ready(function () {
				$("#seccion-"+id_caract).on('change', function(){	
					let string_value = "[";				 
					var arr_value = $("#seccion-"+id_caract).val();			
					if (arr_value.length > 0) {
						$.each( arr_value, function( key, value ) {
							string_value += '{"VALOR":"'+value+'"},';
						});
						string_value = string_value.substring(0,string_value.length-1) + "]";
					} else{
						string_value = null;
					}
					th.agregar_valor_multi_select(id_caract,string_value);
				});
			});
		},
		agregar_valor_multi_select: function (id_caract,value){
			$.each( this.car_val, function(k, val) {
				if(val.ID_CARACTERISTICA == id_caract){
					val.VALOR = value;
					val.FORMATO = 1;
				}
			});
		},
		elimiar_archivo: function(){
			//this.dropzone_propiedad_imagen.removeAllFiles(true);
			this.actualizar_valor_img('');
        },
		incluye_dato: function (opc,index) {
			if(this.car_val[index].VALOR!=null && this.car_val[index].VALOR!=""){
				if(this.car_val[index].VALOR.indexOf(opc) > -1) {
				    return true;
				}else{
				    return false;
				}
			}
		},
	}
});




