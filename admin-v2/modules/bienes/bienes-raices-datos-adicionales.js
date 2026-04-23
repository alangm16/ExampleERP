axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: "#vue-content",
    data: {
        car_to_insert: {},
        caracteristicas: [],
        car_val: [],
        opc_checked: [],
        repo: GLOBAL_PUBLIC_REPO,
        dropzone_propiedad_imagen: "",
        nombre_imagen: "",
        button_quitar_archivo: "",
        contador_car_val: 0,
        contador_aciertos: 0,
        contador_errores: 0,
        existe_imagen: false,
        KTDropzoneDemo: function() {},
    },
    mounted: function() {
        this.init();
        //this.verificar_variante();        
        let th = this;
    },
    methods: {
        init: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + "/private/bienes-raices/producto/car-val/?producto=" + id_producto)
                .then(response => {
                    this.car_val = response.data.data;
                    this.contador_car_val = this.car_val.length;
                    $.each(response.data.data, function(key, value) {
                        if (value.TIPO == "NUM") {} else if (value.TIPO == "TXT") {} else if (value.TIPO == "BOOL") {
                            // $("#form-caracteristicas").append(html_seccion_youtube(value));
                        } else if (value.TIPO == "MULTI") {
                            arr_opciones = jQuery.parseJSON(value.OPCIONES);
                            let opciones = [];
                            $.each(arr_opciones, function(key, value) {
                                opciones.push(value.TIPO);
                            });
                            value.OPCIONES = opciones;
                            //$("#form-caracteristicas").append(th.html_seccion_multi(value));
                        } else if (value.TIPO == "MULTI_SELECT") {
                            arr_opciones = jQuery.parseJSON(value.OPCIONES);
                            arr_valores = jQuery.parseJSON(value.VALOR);
                            let opciones = [];
                            let valores = [];
                            $.each(arr_opciones, function(key, value) {
                                opciones.push(value.TIPO);
                            });
                            $.each(arr_valores, function(key, value) {
                                valores.push(value.VALOR);
                            });
                            value.OPCIONES = opciones;
                            value.VALOR = valores;
                            //$("#form-caracteristicas").append(th.html_seccion_multi_select(value));
                            $(document).ready(function() {
                                const el = document.getElementById('columnas-' + value.ID_CARACTERISTICA);
                                el.classList.add('col-12');
                                el.classList.remove('col-sm-4');
                            });

                        } else if (value.TIPO == "IMG") {
                            if (value.VALOR == null) {
                                existe_imagen = false;
                            } else if (value.VALOR == "") {
                                existe_imagen = false;
                            } else {
                                existe_imagen = true;
                            }
                            $("#form-caracteristicas").append(th.html_seccion_img(value));
                            $(document).ready(function() {
                                const el = document.getElementById('columnas-' + value.ID_CARACTERISTICA);
                                el.classList.add('col-12');
                                el.classList.remove('col-sm-4');
                                this.button_quitar_archivo = $('#remove_file_dropzone');
                                //if(!id_producto){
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
                                    transformFile: async function(file, done) {
                                        let imageCompres = await new Promise((resolve, reject) => {
                                            new Compressor(file, {
                                                quality: 0.6,
                                                success: resolve,
                                                error: reject
                                            });
                                        });
                                        let imageFinal = new File([imageCompres], imageCompres.name, { type: imageCompres.type });
                                        done(imageFinal);
                                    },
                                    accept: function(file, done) {
                                        if (file.name == "justinbieber.jpg") {
                                            done("Naha, you don't.");
                                        } else {
                                            done();
                                        }
                                    },
                                    success: function(file, response) {
                                        if (response.response === "ok") {
                                            th.nombre_imagen = response.filename;
                                            th.actualizar_valor_img(response.filename);
                                        }
                                    },
                                    init: function() {
                                        var e = this;
                                        $("#clear-dropzone").on("click", function() {
                                                console.log("reomiviendo");
                                                e.removeAllFiles()
                                            }),
                                            this.on("sending", function(file, xhr, formData) {
                                                formData.append("id_producto", id_producto);
                                            }),
                                            this.on("maxfilesexceeded", function(file) {
                                                toastr.warning("Solo se puede subir una imagen");
                                                this.removeFile(this.files[1]);
                                                // this.addFile(file);
                                            });
                                    }
                                };
                                this.dropzone_propiedad_imagen = new Dropzone("#kt_dropzone_2", this.dropzone_propiedad_imagen);
                                //}
                            });
                        }
                    });
                    $('[data-toggle="tooltip"]').tooltip();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        html_seccion_img: function(obj) {
            console.log(existe_imagen);
            if (existe_imagen != true) {
                html = `
			<div class="form-group row align-items-start">
				<label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="` + obj.TOOLTIP + `" for="seccion-` + obj.ID + `">
					` + obj.CARACTERISTICA + `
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
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-img" key="` + obj.ID + `">
						<i class="fas fa-save"></i>
					</button>
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-clear-dropzone" key="` + obj.ID + `">
						<i class="fas fa-trash"></i>
					</button>
				</div
			</div>			
        	`;
                return html;
            } else if (existe_imagen != false) {
                html = `
			<div class="form-group row align-items-start">
				<label class="col-xl-3 col-lg-3 text-right col-form-label" data-toggle="tooltip" data-placement="top" data-original-title="` + obj.TOOLTIP + `" for="seccion-` + obj.ID + `">
					` + obj.CARACTERISTICA + `
					<i class="far fa-question-circle"></i>
				</label>
				<div class="col-lg-8 col-xl-6">				
				<div class="symbol symbol-150 symbol-sm flex-shrink-0 ml-5"><img src="${GLOBAL_PUBLIC_REPO}/${obj.VALOR}" alt="Sin imágen"></div>
		       </div>
				<div class="col-md-1 pl-lg-0 align-self-end">
					<button type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-img" key="` + obj.ID + `">
						<i class="fas fa-trash"></i>
					</button>
				</div
			</div>			
        	`;
                return html;

            }
        },
        limpiar_dropzone: function() {
            $(".btn-clear-dropzone").on("click", function() {
                $("#clear-dropzone").click();
            });
        },
        elimiar_archivo: function() {
            //this.button_quitar_archivo.addClass("d-none");
            this.actualizar_valor_img('');
            var el = document.querySelector(".dz-remove");
            el.innerText = "Click para eliminar";
        },
        listener_btn_save_img: function(id, value, opcion) {
            let th = this;
            var obj_seccion = {
                ID: id,
                VALOR: value
            }
            axios
                .put(GLOBAL_APISERVER + "/private/bienes-raices/producto/car-val/", obj_seccion)
                .then(response => {
                    console.log(response);
                    let { message, response: res } = response.data;
                    if (res === "error") {
                        this.contador_carga_errores(1, opcion);
                    } else {
                        this.contador_carga_aciertos(1, opcion);
                    }
                })
                .catch(error => {
                    console.log(response);
                })
        },
        listener_btn_save_txt: function(id, value, opcion) {
            var obj_seccion = {
                ID: id,
                VALOR: value
            }
            axios
                .put(GLOBAL_APISERVER + "/private/bienes-raices/producto/car-val/", obj_seccion)
                .then(response => {
                    console.log(response);
                    let { message, response: res } = response.data;
                    if (res === "error") {
                        this.contador_carga_errores(1, opcion);
                    } else {
                        this.contador_carga_aciertos(1, opcion);
                    }
                })
                .catch(error => {
                    console.log(response);
                })
        },
        listener_btn_save_multi_select: function(id, value, opcion) {
            var obj_seccion = {
                ID: id,
                VALOR: value
            }

            axios
                .put(GLOBAL_APISERVER + "/private/bienes-raices/producto/car-val/", obj_seccion)
                .then(response => {
                    console.log(response);
                    let { message, response: res } = response.data;
                    if (res === "error") {
                        this.contador_carga_errores(1, opcion);
                    } else {
                        this.contador_carga_aciertos(1, opcion);
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        incluye_dato: function(opc, index) {
            if (this.car_val[index].VALOR != null && this.car_val[index].VALOR != "") {
                if (this.car_val[index].VALOR.indexOf(opc) > -1) {
                    return true;
                } else {
                    return false;
                }
            }
        },
        guardar_caracteristicas: function(opcion) {
            let th = this;
            let valor = 0;
            $.each(this.car_val, function(key, value) {
                if (value.TIPO == "NUM") {
                    th.listener_btn_save_txt(value.ID, value.VALOR, opcion);
                } else if (value.TIPO == "TXT") {
                    th.listener_btn_save_txt(value.ID, value.VALOR, opcion);
                } else if (value.TIPO == "BOOL") {} else if (value.TIPO == "MULTI") {
                    th.listener_btn_save_txt(value.ID, value.VALOR, opcion);
                } else if (value.TIPO == "MULTI_SELECT") {
                    let string_value = "[";
                    var arr_value = value.VALOR;
                    if (arr_value.length > 0) {
                        $.each(arr_value, function(key, value) {
                            string_value += '{"VALOR":"' + value + '"},';
                        });
                        string_value = string_value.substring(0, string_value.length - 1) + "]";
                    } else {
                        string_value = null;
                    }
                    value.VALOR = string_value;
                    console.log(value.VALOR);
                    th.listener_btn_save_multi_select(value.ID, value.VALOR, opcion);
                } else if (value.TIPO == "IMG") {
                    th.listener_btn_save_img(value.ID, value.VALOR, opcion);
                }
            });
        },
        opciones(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) { location.reload(); }

            //Guardar/Actualizar y Salir
            if (opcion === 2) { location.href = "./?view=bienes-raices-propiedades&menu=bienes-raices-propiedades"; }

        },
        actualizar_valor: function(indice, id_caract) {
            let input_value = document.getElementById(id_caract).value;
            console.log(input_value);
            $.each(this.car_val, function(key, value) {
                if (value.ID_CARACTERISTICA == id_caract) {
                    value.VALOR = input_value;
                }
            });
        },
        actualizar_valor_img: function(nombre) {
            $.each(this.car_val, function(key, value) {
                if (value.TIPO == "IMG") {
                    value.VALOR = nombre;
                }
            });
        },
        actualizar_valor_multi_select: function(indice, id_caract) {
            let th = this;
            $(document).ready(function() {
                const selectElement = document.querySelector('.multiple-select-' + id_caract + '-' + indice);
                let value = selectElement.value;
                th.agregar_valor_multi_select(id_caract, value);
            });
        },
        agregar_valor_multi_select: function(id_caract, value) {
            $.each(this.car_val, function(k, val) {
                if (val.ID_CARACTERISTICA == id_caract) {
                    if (val.VALOR.includes(value) == false) {
                        val.VALOR.push(value);
                    } else {
                        const filtered = val.VALOR.filter((item) => item !== value);
                        val.VALOR = filtered;
                    }
                }
            });
        },
        contador_carga_aciertos: function(num, opcion) {
            this.contador_aciertos += num;
            let cont_aciertos = this.contador_aciertos;
            if (cont_aciertos == this.contador_car_val) {
                let res = "acierto";
                this.mensaje_redireccionamiento(res, opcion);
            }
        },
        contador_carga_errores: function(num, opcion) {
            this.contador_errores += num;
            if (this.contador_errores > 0) {
                let res = "error";
                this.mensaje_redireccionamiento(res, opcion);
            }
        },
        mensaje_redireccionamiento: function(res, opcion) {
            if (res == "acierto") {
                toastr.success("Datos actualizados con éxito");
                this.opciones(opcion);
            } else if (res = "error") {
                toastr.error("No se actualizaron los datos");
            }
        }
    }
});