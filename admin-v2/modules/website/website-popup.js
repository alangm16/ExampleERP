axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        busqueda: "",
        es_nuevo: false,
        button_quitar_imagen: false,
        popups: [],
        vistas: [],
        id_popup: null,
        id_vista: "",
        active: 1,
        imagen: null,
        titulo: "",
        subtitulo: "",
        texto: "",
        descripcion_larga: "",
        texto_destacado: "",
        texto_boton: "",
        link_boton: "",
        previsualizacion_imagen: null,
        nombre_archivo_seleccionado: "",
        imagen_eliminada: false,
        errors: {},
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: 1,
        pagina_actual: 1,
        cantidad_registros_elegida: 10,
        cantidad_total_registros: 0,
    },

    mounted: function()
    {
        let th = this;
        const input_imagen = document.querySelector('[name="imagen"]');
        if(input_imagen)
        {
            input_imagen.addEventListener('change', (event) =>
            {
                const archivo = event.target.files[0];
                if(!archivo)
                {
                    th.previsualizacion_imagen = null;
                    th.nombre_archivo_seleccionado = "";
                    return;
                }
                const tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png'];
                if(!tipos_permitidos.includes(archivo.type))
                {
                    toastr.error('Formato de imagen no válido. Usa JPG o PNG.');
                    event.target.value = '';
                    return;
                }
                const tamaño_maximo = 5 * 1024 * 1024;
                if(archivo.size > tamaño_maximo)
                {
                    toastr.error('La imagen es demasiado grande. Máximo 5MB.');
                    event.target.value = '';
                    return;
                }
                th.nombre_archivo_seleccionado = archivo.name;
                const reader = new FileReader();
                reader.onload = (e) =>
                {
                    th.previsualizacion_imagen = e.target.result;
                    th.imagen_eliminada = false;
                    th.button_quitar_imagen = false;
                };
                reader.readAsDataURL(archivo);
            });
        }
        let text_area = $('#textarea_descripcion');
        if(text_area.length)
        {
            autosize(text_area);
        }
        let text_area_larga = $('#textarea_descripcion_larga');
        if(text_area_larga.length)
        {
            autosize(text_area_larga);
        }
        this.cargar_vistas();
        this.cargar_popups();
    },

    methods:
    {
        async cargar_vistas()
        {
            let th = this;
            th.bloquear_elemento(document.body, '#000000', 0.3, null, 'Cargando vistas...');
            let response = await axios.get(GLOBAL_APISERVER + '/private/website/sitios-vistas/');
            th.desbloquear_elemento(document.body);
            if(response.data && response.data.response === "success")
            {
                th.vistas = response.data.data || [];
            }
            else
            {
                toastr.warning(response.data.message || "No se pudieron cargar las vistas");
            }
        },

        async cargar_popups()
        {
            let th = this;
            th.bloquear_elemento(document.body, '#000000', 0.3, null, 'Cargando popups...');
            let url = GLOBAL_APISERVER + '/private/website/popups/';
            let params = {
                pagina: th.pagina_actual,
                registros_pagina: th.cantidad_registros_elegida
            };
            if(th.busqueda && th.busqueda.trim() !== "")
            {
                params.search = th.busqueda.trim();
            }
            let response = await axios.get(url, { params: params });
            th.desbloquear_elemento(document.body);
            if(!response.data || response.data.response !== "success")
            {
                toastr.error(response.data && response.data.message ? response.data.message : "Error al cargar las ventanas emergentes", "Error");
                th.popups = [];
                th.cantidad_total_registros = 0;
                th.total_de_paginas = 1;
                th.pagina_actual = 1;
                return;
            }
            th.popups = response.data.data || [];
            const total_api = parseInt(response.data.total_registros ?? response.data.total ?? 0, 10) || 0;
            th.cantidad_total_registros = total_api;
            const registros = Number(th.cantidad_registros_elegida) || 1;
            th.total_de_paginas = Math.max(1, Math.ceil(th.cantidad_total_registros / registros));
            if(th.pagina_actual > th.total_de_paginas)
            {
                th.pagina_actual = th.total_de_paginas;
            }
        },

        async ejecutar_busqueda()
        {
            this.pagina_actual = 1;
            this.cargar_popups();
        },

        cambiar_cantidad_registros: function()
        {
            this.pagina_actual = 1;
            this.cantidad_registros_elegida = Number(this.cantidad_registros_elegida) || 10;
            this.cargar_popups();
        },

        mover_pagina: function(_p)
        {
            _p = Number.isInteger(_p) ? _p : parseInt(_p, 10) || 1;
            if(_p < 1) _p = 1;
            if(this.total_de_paginas && _p > this.total_de_paginas) _p = this.total_de_paginas;
            if(_p === this.pagina_actual) return;
            this.pagina_actual = _p;
            this.cargar_popups();
        },

        ruta_imagen(nombre)
        {
            if(!nombre)
            {
                return "assets/media/clever/no-image.png";
            }
            if(nombre.startsWith("http"))
            {
                return nombre;
            }
            return `${GLOBAL_PUBLIC_REPO}/${nombre}`;
        },

        nuevo_popup: function()
        {
            this.limpiar_campos();
            this.es_nuevo = true;
            this.id_popup = null;
            setTimeout(() =>
            {
                $("#imagen").css(
                {
                    'background-image': 'url(assets/media/clever/no-image.png)'
                });
                $("#image-wrapper").css("background-image", "");
            }, 100);
            $('#modal_popup').modal('show');
        },

        async editar_popup_seleccionado(id)
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/website/popup/?id=' + id);
            if(response.data && response.data.response === "success")
            {
                let popup = response.data.data;
                th.id_popup = popup.ID;
                th.id_vista = popup.ID_VISTA;
                th.active = popup.ACTIVO;
                th.titulo = popup.TITULO || "";
                th.subtitulo = popup.SUBTITULO || "";
                th.texto = popup.TEXTO || "";
                th.descripcion_larga = popup.DESCRIPCION_LARGA || "";
                th.texto_destacado = popup.TEXTO_DESTACADO || "";
                th.texto_boton = popup.BOTON_TEXTO || "";
                th.link_boton = popup.BOTON_LINK || "";
                th.imagen = popup.IMAGEN;
                th.button_quitar_imagen = false;
                setTimeout(() =>
                {
                    if(th.imagen !== null && th.imagen !== "")
                    {
                        $("#imagen").css(
                        {
                            'background-image': ''
                        });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${th.imagen}')`)
                            .css("background-position", `center`);
                        th.previsualizacion_imagen = `${GLOBAL_PUBLIC_REPO}/${th.imagen}`;
                    }
                    else
                    {
                        $("#imagen").css(
                        {
                            'background-image': 'url(assets/media/clever/no-image.png)'
                        });
                        $("#image-wrapper").css("background-image", "");
                        th.previsualizacion_imagen = null;
                    }
                }, 100);
                th.es_nuevo = false;
                $('#modal_popup').modal('show');
            }
            else
            {
                toastr.error(response.data.message || "Error al cargar la ventana emergente");
            }
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
        {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;
            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        },

        guardar_popup: async function()
        {
            let th = this;
            if(!this.id_vista || this.id_vista === "" || this.id_vista === null)
            {
                toastr.error("Debe seleccionar una vista");
                return;
            }
            if(!this.titulo || this.titulo.trim() === "")
            {
                toastr.error("El título es obligatorio");
                return;
            }
            Swal.fire(
            {
                title: 'Guardando...',
                text: 'Por favor espera',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () =>
                {
                    Swal.showLoading()
                }
            });
            let subida_exitosa = true;
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0)
            {
                this.imagen = null;
            }
            else if(document.querySelector('[name="imagen"]').files.length > 0)
            {
                subida_exitosa = await this.subir_imagen();
            }
            if(!subida_exitosa)
            {
                Swal.close();
                toastr.error("No se pudo guardar el popup porque la imagen falló al subirse.");
                return;
            }
            let data = {
                ID_VISTA: parseInt(this.id_vista),
                TITULO: this.titulo.trim(),
                SUBTITULO: this.subtitulo.trim(),
                TEXTO: this.texto !== "" ? this.texto.trim() : null,
                DESCRIPCION_LARGA: this.descripcion_larga !== "" ? this.descripcion_larga.trim() : null,
                TEXTO_DESTACADO: this.texto_destacado !== "" ? this.texto_destacado.trim() : null,
                BOTON_TEXTO: this.texto_boton.trim(),
                BOTON_LINK: this.link_boton.trim(),
                IMAGEN: this.imagen,
                ACTIVO: this.active
            };
            let request;
            let mensaje;
            let response;
            if(this.es_nuevo)
            {
                request = axios.post(GLOBAL_APISERVER + '/private/website/popup/', data);
                mensaje = "Ventana emergente creada exitosamente";
            }
            else
            {
                data.ID = this.id_popup;
                request = axios.put(GLOBAL_APISERVER + '/private/website/popup/', data);
                mensaje = "Ventana emergente actualizada exitosamente";
            }
            response = await request;
            if(response.data && response.data.response === "success")
            {
                Swal.fire(
                {
                    title: "¡Excelente!",
                    text: mensaje,
                    icon: "success",
                    confirmButtonText: "Ok"
                }).then(result =>
                {
                    $('#modal_popup').modal('hide');
                    th.limpiar_campos();
                    th.cargar_popups();
                });
            }
            else
            {
                Swal.close();
                toastr.error(response.data.message || "Error al guardar");
            }
        },

        eliminar_popup: function(id)
        {
            let th = this;
            Swal.fire(
            {
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    th.bloquear_elemento(document.body, '#000000', 0.4, null, 'Eliminando...');
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/website/popup/', { data: { ID: id } });
                    th.desbloquear_elemento(document.body);
                    if(response.data && response.data.response === "success")
                    {
                        Swal.fire(
                            '¡Eliminado!',
                            'La ventana emergente ha sido eliminada.',
                            'success'
                        );
                        th.cargar_popups();
                    }
                    else
                    {
                        toastr.error(response.data.message || "Error al eliminar");
                    }
                }
            });
        },

        async subir_imagen()
        {
            let form_data = new FormData();
            let th = this;
            let imagen_input = document.querySelector('[name="imagen"]');
            if(!imagen_input || imagen_input.files.length === 0)
            {
                return true;
            }
            let imagen_anuncio = imagen_input.files;
            if(imagen_anuncio.length > 0)
            {
                form_data.append('myFile', imagen_anuncio[0]);
            }
            else
            {
                return true;
            }
            let response = await axios.post(GLOBAL_APISERVER + '/public/repository/upload/', form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
            if(response.data && response.data.response === "ok")
            {
                th.imagen = response.data.filename;
                return true;
            }
            else
            {
                toastr.error(response.data.message || "Error al subir la imagen");
                return false;
            }
        },

        limpiar_campos: function()
        {
            let cancel_button = $('[data-action="cancel"]');
            if(cancel_button.length)
            {
                cancel_button.click();
            }
            let file_input = document.querySelector('[name="imagen"]');
            if(file_input)
            {
                file_input.value = "";
            }
            this.id_popup = null;
            this.id_vista = "";
            this.active = 1;
            this.imagen = null;
            this.titulo = "";
            this.subtitulo = "";
            this.texto = "";
            this.descripcion_larga = "";
            this.texto_destacado = "";
            this.texto_boton = "";
            this.link_boton = "";
            this.button_quitar_imagen = false;
            this.previsualizacion_imagen = null;
            this.nombre_archivo_seleccionado = "";
            this.imagen_eliminada = false;
        },

        obtener_nombre_vista: function(id_vista)
        {
            if(!id_vista) return "Sin asignar";
            let vista = this.vistas.find(v => v.ID == id_vista);
            return vista ? vista.PERMALINK : "Vista no encontrada";
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return "";
            let date = new Date(fecha);
            return new Intl.DateTimeFormat('es-ES',
            {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(date);
        },

        eliminar_nueva_imagen: function()
        {
            this.previsualizacion_imagen = null;
            this.nombre_archivo_seleccionado = "";
            this.imagen = null;
            this.imagen_eliminada = true;
            const input = document.querySelector('[name="imagen"]');
            if(input) input.value = "";
        },

        eliminar_imagen_actual: function()
        {
            this.previsualizacion_imagen = null;
            this.imagen = null;
            this.imagen_eliminada = true;
            this.nombre_archivo_seleccionado = "";
            const input = document.querySelector('[name="imagen"]');
            if(input) input.value = "";
        },
    }
});
