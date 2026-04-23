axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;


Vue.directive('select2-appSubheader', {
    inserted: function (el, binding, vnode) {
    $(el).select2();

    $(el).on('change', function (_elemento) {
        appSubheader.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appSubheader.$forceUpdate();
    });
    },
    unbind: function (el) {
    $(el).select2('destroy');
    }
});

var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: 
    {
        busqueda:"",
        total_de_resultados:"", 
        filtros_activos: false,
    },

    mounted: function(){},
    
    methods: 
    {
        ejecutar_busqueda: async function () 
        {
            app.busqueda = this.busqueda;
            app.bloquear_elemento('body', '#000000', 0.2, null, null);
            await app.cambiar_cantidad_registros();
            app.desbloquear_elemento('body');
        },

        limpiar_filtros: function() 
        {
            this.filtros_activos = false;
            app.bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio_banner().then(() => 
            {
            app.desbloquear_elemento('body');
            });
        },

        show_modal_insertar: function () 
        {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";            
            $("#modal-titulo").html('Nuevo banner');
            $("#modal-banner").modal('show');
        }
    }
});

var app = new Vue({
    el: '#vue-app',
    data: 
    {
        lista_banners: [],
        base_image_url: GLOBAL_PUBLIC_REPO + "/", //URL implicito
        lista_carruseles: [],
        fila_expandida: null,
        filtros_activos: false,
        cantidades_registros: [5, 10, 15, 20],
        total_de_paginas: 0,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
		valid_thumbnails: {}, // Almacena URLs válidas por ID
    },

    mounted() 
    {
        this.obtener_banners();  // Solo cuenta y calcula páginas
        this.filtrar_banners();  // Carga banners página 1
        this.cargar_carruseles();
    },

    methods: 
    {
        alternar_fila(_id) 
        {
            this.fila_expandida = (this.fila_expandida === _id) ? null : _id;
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
        // Calcula la cantidad total de registros
        obtener_banners: async function() 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/website/all_carrusel_banners/`, 
            {
                params: 
                {
                    busqueda: appSubheader.busqueda
                }
            });
            this.cantidad_total_registros = parseInt(response.data.TOTAL_REGISTROS);
            appSubheader.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        async cargar_carruseles()
        {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/website/lista_id_carruseles/');
                if (response.data.response === 'success') 
                {
                    this.lista_carruseles = response.data.data;
                } 
                else 
                {
                    console.error("Error al cargar carruseles:", response.data.message);
                }
            } 
            catch (error) 
            {
                console.error("Error en petición de carruseles:", error);
            }
        },

        obtener_titulo_carrusel(_id)
        {
            const carrusel = this.lista_carruseles.find(c => c.ID === _id);
            return carrusel ? `${carrusel.ID} - ${carrusel.TITULO}` : _id;
        },
        // Realiza la búsqueda de banners y aplica la paginación según la página y registros seleccionados
        filtrar_banners: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/website/all_carrusel_banners/`, 
            {
            params: 
                {
                    busqueda: appSubheader.busqueda,
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                }
            });
            this.lista_banners = response.data.data; //Este es el que sirve para actualizar la tabla
        },

        
        ir_inicio_banner: async function()
        {
            this.pagina_actual = 1;
            await this.obtener_banners();
        },

        cambiar_cantidad_registros: async function()
        {
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            await this.ir_inicio_banner();
            await this.filtrar_banners();     // Carga banner actualizados
            this.desbloquear_elemento(document.body);
        },


        mover_pagina: async function(_p)
        {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_banners();
            this.desbloquear_elemento('body');
        },

        archivar_banner(_id)
        {
            Swal.fire({
                title: '¿Deseas eliminar este banner?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar'
            }).then(result => 
            {
                if (result.isConfirmed) 
                {
                    axios.delete(GLOBAL_APISERVER + '/private/website/delete_carrusel_banner/' + _id)
                        .then(() => 
                        {
                            Swal.fire('Eliminado', 'El banner fue archivado correctamente', 'success');
                            this.obtener_banners();  // Solo cuenta y calcula páginas
                            this.filtrar_banners();  // Carga banners página 1
                        }).catch(() => 
                        {
                            Swal.fire('Error', 'No se pudo eliminar el banner', 'error');
                        });
                }
            });
        },

        show_modal_editar: async function (_id)
        {
            appModal.limpiar_campos();
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/website/single_carrusel_banner/' + _id);
                const banner = response.data.data;
                if (banner && banner.ID) 
                {
                    appModal.obj_banner = 
                    {
                        ID: banner.ID,
                        ID_CARRUSEL: banner.ID_CARRUSEL,
                        TIPO: banner.TIPO,
                        IMAGEN: banner.IMAGEN,
                        TITULO: banner.TITULO,
                        DESCRIPCION: banner.DESCRIPCION,
                        MENSAJE: banner.MENSAJE,
                        LINK_URL: banner.LINK_URL,
                        ORDEN: banner.ORDEN,
                        ESTATUS: banner.ESTATUS
                    };

                    appModal.opcion = "editar";
                    $("#modal-titulo").html('Editar banner');
                    $("#modal-banner").modal('show');
                } 
                else 
                {
                    console.error("No se encontró el banner con ese ID");
                    Swal.fire('Error', 'No se encontró el banner solicitado', 'error');
                }
            } 
            catch (error) 
            {
                console.error("Error al obtener banner:", error);
                Swal.fire('Error', 'Ocurrió un error al obtener el banner', 'error');
            }
        },
        // Comprueba que el link sea de YouTube
        es_youtube(_url) 
        {
            const regex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\//;
            return regex.test(_url);
        },
        // Obtiene el id de la url de YouTube
        obtener_id_youtube(_url) 
        {
            const regex = /(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w\-]{11})/;
            const match = _url.match(regex);
            return match ? match[1] : null;
        },
        // Obtiene el thumbnail construyendo la url
        get_youtube_thumbnail(_url) 
        {
            const id = this.obtener_id_youtube(_url);
            if (!id) return null;
            // Verifica si ya hay una miniatura funcional guardada
            if (this.valid_thumbnails && this.valid_thumbnails[id]) 
            {
                return this.valid_thumbnails[id];
            }
            // Inicia con la de mayor resolución
            const resolutions = ['maxresdefault', 'sddefault', 'hqdefault', 'mqdefault', 'default'];
            let index = 0;

            const check_next = () => 
            {
                if (index >= resolutions.length) return;

                const current_url = `https://img.youtube.com/vi/${id}/${resolutions[index]}.jpg`;

                const img = new Image();
                img.onload = () => 
                {
                    // Si la imagen tiene un ancho válido (YouTube muestra una genérica de 120x90 si no existe)
                    if (img.width > 120) 
                    {
                        this.$set(this.valid_thumbnails, id, current_url);
                    }
                    else 
                    {
                        index++;
                        check_next();
                    }
                };
                img.onerror = () => 
                {
                    index++;
                    check_next();
                };
                img.src = current_url;
            };
            check_next();
            // Retorna la de mayor calidad por defecto mientras carga
            return `https://img.youtube.com/vi/${id}/maxresdefault.jpg`;
        }
    }
});

var appModal = new Vue({
    el: '#modal-banner',
    data: 
    {
        opcion:"", //puede ser "insertar" o "editar",
        selected_file: null, // ← Selecciona un archivo del dispositivo!
        base_image_url: GLOBAL_PUBLIC_REPO + "/", //URL implicito
        lista_carruseles: [],         // Nuevo: lista de carruseles para el select
        carrusel_seleccionado: null,  // ID seleccionado :D
		valid_thumbnails: {}, // Almacena URLs válidas por ID
        obj_banner: 
        {
            ID: '',
            ID_CARRUSEL: '',
            TIPO: '',
            IMAGEN: '',
            TITULO: '',
            DESCRIPCION: '',
            MENSAJE: '',
            LINK_URL: '',
            ORDEN: '',
            ESTATUS: '',
        }
    },

    mounted: async function()
    {
        await this.cargar_carruseles();
        this.get_youtube_thumbnail();
    },

    methods: 
    {
        guardar_banner: async function ()
        {
            let data = Object.assign({}, this.obj_banner);
            
            // Validación detallada con mensajes específicos
            let errores = [];
            
            if (!data.ID_CARRUSEL) {
                errores.push("• Debes seleccionar un carrusel");
            }
            
            if (!data.TIPO || data.TIPO === "") {
                errores.push("• Debes seleccionar un tipo de imagen");
            }
            
            if (!data.TITULO || data.TITULO.trim() === "") {
                errores.push("• El título es obligatorio");
            }
            
            if (data.TIPO === 'URL_IMAGEN' && (!data.IMAGEN || data.IMAGEN.trim() === "")) {
                errores.push("• Debes ingresar la URL de la imagen");
            }
            
            if (data.TIPO === 'URL_VIDEO_YT' && (!data.IMAGEN || data.IMAGEN.trim() === "")) {
                errores.push("• Debes ingresar la URL del video de YouTube");
            }
            
            if (data.TIPO === 'SUBIR_IMAGEN' && (!data.IMAGEN || data.IMAGEN.trim() === "")) {
                errores.push("• Debes subir una imagen");
            }
            
            if (!data.ORDEN || data.ORDEN === "" || data.ORDEN === null || data.ORDEN === undefined) {
                errores.push("• Debes especificar un orden");
            }
            
            if (errores.length > 0) {
                Swal.fire({
                    title: 'Error de validación',
                    html: '<div style="text-align: left;">' + 
                           '<p><strong>Corrige los siguientes errores:</strong></p>' +
                           '<ul style="margin: 0; padding-left: 20px;">' +
                           errores.map(error => '<li>' + error + '</li>').join('') +
                           '</ul></div>',
                    icon: 'error',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            try 
            {
                if (this.opcion === 'insertar') 
                {
                    // Insertar nuevo banner 
                    const res = await axios.post(GLOBAL_APISERVER + '/private/website/post_carrusel_banner/', data);

                    if (res.data.response === 'success') 
                    {
                        Swal.fire('¡Listo!', 'Banner agregado correctamente', 'success');
                        $('#modal-banner').modal('hide');
                        app.obtener_banners();
                        app.filtrar_banners();
                    } 
                    else 
                    {
                        Swal.fire('Error', res.data.message || 'No se pudo guardar el banner', 'error');
                    }
                } 
                else {
                    // Actualizar banner existente
                    const res = await axios.put(GLOBAL_APISERVER + '/private/website/put_carrusel_banner/' + data.ID, data);

                    if (res.data.response === 'success') 
                    {
                        Swal.fire('¡Listo!', 'Banner actualizado correctamente', 'success');
                        $('#modal-banner').modal('hide');
                        app.obtener_banners();
                        app.filtrar_banners();
                    } 
                    else 
                    {
                        Swal.fire('Error', res.data.message || 'No se pudo actualizar el banner', 'error');
                    }
                }
            } 
            catch (error) 
            {
                console.error(error);
                Swal.fire('Error', 'Ocurrió un error inesperado al guardar el banner', 'error');
            }
        },

        limpiar_campos: function ()
        {
            this.obj_banner.ID = "";
            this.obj_banner.ID_CARRUSEL = "";
            this.obj_banner.TIPO = "URL_IMAGEN",
            this.obj_banner.IMAGEN = "";
            this.obj_banner.TITULO = "";
            this.obj_banner.DESCRIPCION = "";
            this.obj_banner.MENSAJE = "";
            this.obj_banner.LINK_URL = "";
            this.obj_banner.ORDEN = "";
            this.obj_banner.ESTATUS = 0;
            this.selected_file = null;
        },
  
        handleFileChange(_event)
        {
            this.selected_file = _event.target.files[0] || null;
        },

        async uploadImage()
        {
            if (!this.selected_file) 
            {
                Swal.fire('Advertencia', 'Debes seleccionar una imagen para subir.', 'warning');
                return;
            }

            const formData = new FormData();
            formData.append('myFile', this.selected_file);
            // Validar extensión
            const extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            const extension = this.selected_file.name.split('.').pop().toLowerCase();

            if (!extensiones_permitidas.includes(extension)) 
            {
                Swal.fire('Error', 'Extensión no permitida. Solo se permiten imágenes JPG, PNG, GIF y WEBP.', 'error');
                return;
            }
            try 
            {
                const response = await axios.post(
                    GLOBAL_APISERVER + '/private/website/upload_banner_image/',
                    formData,
                    {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }
                );
                if (response.data.response === 'success') 
                {
                    this.obj_banner.IMAGEN = response.data.filename;
                    Swal.fire('¡Listo!', 'Imagen subida correctamente.', 'success');
                    this.selected_file = null;
                }
                else 
                {
                    Swal.fire('Error', response.data.message || 'Error al subir imagen.', 'error');
                }
            } 
            catch (error) 
            {
                console.error(error);
                Swal.fire('Error', 'Ocurrió un error inesperado al subir la imagen.', 'error');
            }
        },

        async cargar_carruseles()
        {
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/website/lista_id_carruseles/');
                if (response.data.response === 'success') 
                {
                    this.lista_carruseles = response.data.data;
                    if(this.lista_carruseles.length > 0) 
                    {
                        this.carrusel_seleccionado = this.lista_carruseles[0].ID; // Valor inicial
                    }
                } 
                else 
                {
                    console.error("Error al cargar carruseles:", response.data.message);
                }
            } 
            catch (error)
            {
                console.error("Error en petición de carruseles:", error);
            }
        },
        
        es_youtube(_url) 
        {
            const regex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\//;
            return regex.test(_url);
        },

        obtener_id_youtube(_url) 
        {
            const regex = /(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w\-]{11})/;
            const match = _url.match(regex);
            return match ? match[1] : null;
        },

        get_youtube_thumbnail(_url) 
        {
            const id = this.obtener_id_youtube(_url);
            if (!id) return null;

            // Verifica si ya hay una miniatura funcional guardada
            if (this.valid_thumbnails && this.valid_thumbnails[id]) 
            {
                return this.valid_thumbnails[id];
            }
            // Inicia con la de mayor resolución
            const resolutions = ['maxresdefault', 'sddefault', 'hqdefault', 'mqdefault', 'default'];
            let index = 0;

            const check_next = () => 
            {
                if (index >= resolutions.length) return;

                const current_url = `https://img.youtube.com/vi/${id}/${resolutions[index]}.jpg`;

                const img = new Image();
                img.onload = () => 
                {
                    // Si la imagen tiene un ancho válido (YouTube muestra una genérica de 120x90 si no existe)
                    if (img.width > 120)
                    {
                        this.$set(this.valid_thumbnails, id, current_url);
                    } 
                    else 
                    {
                        index++;
                        check_next();
                    }
                };
                img.onerror = () => 
                {
                    index++;
                    check_next();
                };
                img.src = current_url;
            };
            check_next();
            // Retorna la de mayor calidad por defecto mientras carga
            return `https://img.youtube.com/vi/${id}/maxresdefault.jpg`;
        }
    }
});
