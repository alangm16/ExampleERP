let appArticulo = new Vue({
    el: "#guardados-app",
    data: {
        mostrarModalGlobal: false,
        enlaceCompartir: "",
        articulos: [],
        articulosFiltrados: [],
        nombre: "",
        user: "",
        bio: "",
        categorias: [],
        visibility: 1,
        categoria: "",
        botonSeleccionado: 0,
        highlights: [],
        bookmarks: [],
        categoriaSeleccionada: -1,
        selectedAuthor: 0,
        articulosPopup: [],
        showPopup: false,
        usuario: {
            seguido: false
        },
        showComent: false,
        //Adiciones
        idUsuario: null,
        usuario: null,
        articuloActual: null,
        totalSeguidores: 0,
        articulo: Object,
        tutorialKey: 'intro_bloguiteca_v1'
    },
    
    mounted: async function () {

        // Registrar pageshow ANTES de cualquier operación asíncrona para capturar la navegación de atrás desde el bfcache
        window.addEventListener('pageshow', (event) => {
            const highlightsUpdated = localStorage.getItem('blogui_highlights_updated');
            const bookmarksUpdated = localStorage.getItem('blogui_bookmarks_updated');
            
            if (event.persisted || highlightsUpdated || bookmarksUpdated) {
                console.log('Pageshow: Recargando página por cambios detectados...');
                localStorage.removeItem('blogui_highlights_updated');
                localStorage.removeItem('blogui_bookmarks_updated');
                // Forzar recarga completa cuando viene del bfcache
                window.location.reload();
            }
        });
        
        // Tambien aqui se verifica inmediatamente al cargar (por si ya hay flags)
        const highlightsUpdated = localStorage.getItem('blogui_highlights_updated');
        const bookmarksUpdated = localStorage.getItem('blogui_bookmarks_updated');
        if (highlightsUpdated || bookmarksUpdated) {
            console.log('Cambios detectados al cargar, forzando recarga completa...');
            localStorage.removeItem('blogui_highlights_updated');
            localStorage.removeItem('blogui_bookmarks_updated');
            // Forzar recarga completa para obtener datos actualizados del servidor
            window.location.reload();
            return;
        }

        // Verificar si hay sesión antes de hacer la consulta
        if (window.BLOGUI_USER_EMAIL) {
            try{
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                const esUsuarioActivo=responseUser.data.data.ACTIVO==1 ?? true;
                if (!esUsuarioActivo){
                    window.location.href = "./404";
                }
            } catch {window.location.href = "./404";}
        }
        
        window.waitForBloguiSession(async () => {
            try {
                await Promise.all([
                    this.cargarArticulos(),
                    this.cargarHighlightsUsuario(),
                    this.cargarBookmarksUsuario(),
                    this.obtenerColoresArticulos()
                ]);
                this.ajustarEstilos();
                window.addEventListener("resize", this.ajustarEstilos);
                // Recargar datos cuando el usuario regresa con la flecha atras
                window.addEventListener('pageshow', this.handlePageShow);
                // También detectar cuando la pestaña vuelve a ser visible
                document.addEventListener('visibilitychange', this.handleVisibilityChange);
                setTimeout(() => {
                    const loader = document.getElementById('contenido-loader');
                    if (loader) {
                        loader.style.opacity = '0';
                        loader.style.visibility = 'hidden';
                    }
                    document.getElementById('vue-guardados').classList.remove('hidden-contenido');
                });
                setTimeout(() => {
                    this.verificarSiDebeMostrarTutorial();
                }, 2000);
            } catch (error) {
                console.error('Error al cargar datos:', error);
                this.ajustarEstilos();
                window.addEventListener("resize", this.ajustarEstilos);
                setTimeout(() => {
                    const loader = document.getElementById('contenido-loader');
                    if (loader) {
                        loader.style.opacity = '0';
                        loader.style.visibility = 'hidden';
                    }
                    document.getElementById('vue-guardados').classList.remove('hidden-contenido');
                });
                setTimeout(() => {
                    this.verificarSiDebeMostrarTutorial();
                }, 2000);
            }
        });
    },
    beforeDestroy: function () {
        document.getElementById('vue-guardados').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
        // Limpia el listener de resize
        window.removeEventListener("resize", this.ajustarEstilos);
        // Remueve el listener de visibilitychange
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        // Remueve el listener de pageshow
        window.removeEventListener('pageshow', this.handlePageShow);
        
    },
    methods: {
        handlePageShow: function(event) {
            // Recargar si viene del bfcache O si hay cambios pendientes en localStorage
            const highlightsUpdated = localStorage.getItem('blogui_highlights_updated');
            const bookmarksUpdated = localStorage.getItem('blogui_bookmarks_updated');
            
            if (event.persisted || highlightsUpdated || bookmarksUpdated) {
                console.log('Recargando datos (bfcache o cambios detectados)...');
                // Limpiar los flags
                localStorage.removeItem('blogui_highlights_updated');
                localStorage.removeItem('blogui_bookmarks_updated');
                this.recargarDatos();
            }
        },

        recargarDatos: async function() {
            try {
                await Promise.all([
                    this.cargarArticulos(),
                    this.cargarHighlightsUsuario(),
                    this.cargarBookmarksUsuario()
                ]);
            } catch (error) {
                console.error('Error al recargar datos:', error);
            }
        },

        handleVisibilityChange: function() {
            if (document.visibilityState === 'visible') {
                const highlightsUpdated = localStorage.getItem('blogui_highlights_updated');
                const bookmarksUpdated = localStorage.getItem('blogui_bookmarks_updated');
                
                if (highlightsUpdated || bookmarksUpdated) {
                    console.log('Pestaña visible, recargando datos por cambios...');
                    localStorage.removeItem('blogui_highlights_updated');
                    localStorage.removeItem('blogui_bookmarks_updated');
                    this.recargarDatos();
                }
            }
        },
        redirectToArticle(articulo) {
                const url = `articulo?id=${articulo.id}&edit=false`;
                window.location.href = url;
            },
        cargarCategoria: async function (idCategoria) {
            try {
                if (!idCategoria) {
                    return {
                        id: null,
                        nombre_categoria: "Sin categoría" 
                    };
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/categoria/${idCategoria}`);

                if (response.data && response.data.data && response.data.data.NOMBRE) {
                    return {
                        id: idCategoria,
                        nombre_categoria: response.data.data.NOMBRE 
                    };
                } else {
                    return {
                        id: idCategoria,
                        nombre_categoria: "Sin categoría"
                    };
                }

            } catch (error) {
                console.log(`Error al cargar la categoría ${idCategoria}:`, error);
                return {
                    id: idCategoria,
                    nombre_categoria: "Sin categoría"
                };
            }
        },

        cargarContenidoCompleto: async function (idArticulo) {
            try {
                if (!idArticulo) {
                    console.log('ID de artículo no proporcionado');
                    return "";
                }

                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${idArticulo}`);

                if (response.data && response.data.data && response.data.data.CONTENIDO) {
                    // CAMBIO: Usar limpiarContenidoCompleto en lugar de limpiarHTML
                    let contenidoCompleto = this.limpiarContenidoCompleto(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                    return contenidoCompleto;
                } else {
                    console.log(`No se encontró contenido para el artículo ${idArticulo}`);
                    return "";
                }

            } catch (error) {
                console.log(`Error al cargar contenido completo del artículo ${idArticulo}:`, error);
                return "";
            }
        },

        cargarContenidosCompletos: async function (idsArticulos) {
            try {
                const contenidosPromises = idsArticulos.map(async (id) => {
                    if (!id) return { id: id, contenidoCompleto: "" };

                    try {
                        let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${id}`);
                        let contenidoCompleto = "";

                        if (response.data?.data?.CONTENIDO) {
                            // CAMBIO: Usar this.limpiarContenidoCompleto en lugar de limpiarHTML
                            contenidoCompleto = this.limpiarContenidoCompleto(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                        }

                        return {
                            id: id,
                            contenidoCompleto: contenidoCompleto
                        };
                    } catch (error) {
                        console.log(`Error al cargar contenido completo del artículo ${id}:`, error);
                        return { id: id, contenidoCompleto: "" };
                    }
                });

                return await Promise.all(contenidosPromises);
            } catch (error) {
                console.error('Error cargando contenidos completos:', error);
                return [];
            }
        },

        limpiarContenidoCompleto: function (contenido) {
            if (!contenido) return "";

            let contenidoLimpio = contenido;

            const entidadesHTML = {
                '&lt;': '<',
                '&gt;': '>',
                '&amp;': '&',
                '&quot;': '"',
                '&#39;': "'",
                '&apos;': "'",
                '&nbsp;': ' ',
                '&mdash;': '—',
                '&ndash;': '–',
                '&hellip;': '…',
                '&copy;': '©',
                '&reg;': '®',
                '&trade;': '™',
                '&laquo;': '«',
                '&raquo;': '»',
                '&bull;': '•'
            };

            for (const [entidad, caracter] of Object.entries(entidadesHTML)) {
                contenidoLimpio = contenidoLimpio.replace(new RegExp(entidad, 'g'), caracter);
            }

            contenidoLimpio = contenidoLimpio.replace(/&#(\d+);/g, (match, dec) => {
                return String.fromCharCode(dec);
            });
            contenidoLimpio = contenidoLimpio.replace(/&#x([0-9A-Fa-f]+);/g, (match, hex) => {
                return String.fromCharCode(parseInt(hex, 16));
            });

            contenidoLimpio = contenidoLimpio.replace(/<!--[\s\S]*?-->/g, '');
            contenidoLimpio = contenidoLimpio.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');
            contenidoLimpio = contenidoLimpio.replace(/<style\b[^<]*(?:(?!<\/style>)<[^<]*)*<\/style>/gi, '');
            contenidoLimpio = contenidoLimpio.replace(/<[^>]*>/g, '');
            contenidoLimpio = contenidoLimpio
                .replace(/\s+/g, ' ')              
                .replace(/\n\s*\n/g, '\n')        
                .replace(/^\s+|\s+$/g, '')    
                .trim();

            return contenidoLimpio;
        },

        cargarDatosAutor: async function (autorId) {
            try {
                if (!autorId) return null;

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}`);

                if (response.data && response.data.data) {
                    const autor = response.data.data;
                    return {
                        id: autor.ID,
                        nombre: autor.NOMBRE_USUARIO || "Sin nombre",
                        nombreCompleto: autor.NOMBRE_USUARIO || autor.USUARIO, 
                        username: autor.USUARIO,
                        biografia: autor.BIOGRAFIA || "",
                        seguidores: autor.SEGUIDORES || 0,
                        imagen: autor.FOTO_PERFIL ?
                            (global_reposerver + '/public/' + autor.FOTO_PERFIL) :
                            './assets/images/perfil_cuadrado.svg'
                    };
                }

                return null;
            } catch (error) {
                console.error(`Error al cargar datos del autor ${autorId}:`, error);
                return null;
            }
        },

        cargarBiografiaAutor: async function (autorId) {
            try {
                if (!autorId) return "";

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/biografia`);

                if (response.data && response.data.data && response.data.data.BIOGRAFIA) {
                    return response.data.data.BIOGRAFIA;
                }

                return "";
            } catch (error) {
                console.error(`Error al cargar biografía del autor ${autorId}:`, error);
                return "";
            }
        },

        cargarSeguidoresAutor: async function (autorId) {
            try {
                if (!autorId) return 0;

                let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/seguidores`);

                if (response.data && response.data.data && typeof response.data.data.SEGUIDORES !== 'undefined') {
                    return parseInt(response.data.data.SEGUIDORES) || 0;
                }

                return 0;
            } catch (error) {
                console.error(`Error al cargar seguidores del autor ${autorId}:`, error);
                return 0;
            }
        },

        formatearSeguidores: function (numero) {
            if (!numero || numero === 0) return '0';

            if (numero >= 1000000) {
                return (numero / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
            } else if (numero >= 1000) {
                return (numero / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
            }

            return numero.toString();
        },
        //fecha edicion cambio
         formatearFechaCompleta: function(fecha, tipo = 'publicacion') {
            if (!fecha) return null;        
            try {
                if (tipo === 'edicion') {
                    const partes = fecha.split(/[- :]/);
                    const date = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                    if (isNaN(date.getTime())) return null;
                    
                    const nombresMeses = [
                        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                    ];
                    const dia = date.getUTCDate();
                    const mes = nombresMeses[date.getUTCMonth()];
                    const horas = date.getUTCHours().toString().padStart(2, '0');
                    const minutos = date.getUTCMinutes().toString().padStart(2, '0');
                    
                    return `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                }
                
                const date = new Date(fecha);
                if (isNaN(date.getTime())) return null;
                const mes = date.toLocaleDateString("es-Mx", { month: 'long' });
                const mesFormatted = mes.charAt(0).toUpperCase() + mes.slice(1);
                const hora = date.toLocaleTimeString('es-MX', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true 
                });
                return `Publicado el ${date.getDate()} de ${mesFormatted} de ${date.getFullYear()} a las ${hora}`;
            } catch (e) {
                console.error('Error formateando fecha:', e);
                return null;
            }
        },
        inicializarAutor: async function () {
            if (this.id && (!this.biografiaAutor || !this.seguidores)) {
                try {
                    const datosAutor = await this.cargarDatosAutor(this.id);
                    if (datosAutor) {
                        if (!this.biografiaAutor && datosAutor.biografia) {
                            this.$emit('update-biografia', datosAutor.biografia);
                        }
                        if (!this.seguidores && datosAutor.seguidores) {
                            this.$emit('update-seguidores', datosAutor.seguidores);
                        }
                    }
                } catch (error) {
                    console.error('Error inicializando datos del autor:', error);
                }
            }
        },
        // Método para ajustar los estilos dinámicamente
        ajustarEstilos() {
            const anchoVentana = window.innerWidth;

            // Aplica lógica según el tamaño de la ventana
            if (anchoVentana <= 480) {
                this.estilosTarjeta = "mobile-card";
            } else if (anchoVentana <= 768) {
                this.estilosTarjeta = "tablet-card";
            } else {
                this.estilosTarjeta = "desktop-card";
            }
        },
        async obtenerColoresArticulos() {
            try {

                let response = await axios.get(`${global_apiserver}/public/blogui/colores`);
                

                if (response.data.response === 'success' && Array.isArray(response.data.data)) {
                    this.coloresArticulos = response.data.data.map(color => ({
                        id_color: color.ID, 
                        color_hex: color.VALOR_HEX
                    }));
                } else {
                    console.log("No se pudieron obtener los colores disponibles");
                    this.coloresArticulos = [];
                }
            } catch (error) {
                console.error("Error al obtener los colores disponibles:", error.message);
                this.coloresArticulos = [];
            }
        },

        alertaPopup(alerta) {
            this.selectedAuthor = alerta[0];
            this.openPopup(alerta[0]);
        },
        closePopup: async function () {
            this.showPopup = false;
            this.usuario = {
            };
        },
        openPopup: async function (idUser) {
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUser}`);
            this.articulosPopup = [];

            for (let i = 0; i < Math.min(response.data.data.length, 3); i++) {
                let articulo = response.data.data[i];

                let date = new Date(articulo.FECHA_PUBLICACION);
                let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                let imagenPerfil = articulo.FOTO_PERFIL ? (global_reposerver + '/public/' + articulo.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg';
                
                console.log('foto de perfil usuario', imagenPerfil);
                this.articulosPopup.push({
                    id: articulo.ID,
                    ia: articulo.ASISTIDO_IA,
                    titulo: articulo.TITULO,
                    contenido: articulo.DESCRIPCION,
                    status: parseInt(articulo.STATUS),
                    author: { "nombre": articulo.USUARIO, "imagen": imagenPerfil },
                    fecha_publicacion: `Publicado el ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                    fecha_edicion: this.formatearFechaCompleta(articulo.FECHA_EDICION, 'edicion'), //fecha edicion cambio
                    has_edicion: !!articulo.FECHA_EDICION,
                    likes: this.calcMiles(articulo.LIKES),
                    categoria: articulo.NOMBRE,
                    comentarios: this.calcMiles(articulo.COMENTARIOS),
                    vistas: this.calcMiles(articulo.VISTAS),
                    img: 'article-img2.png',
                    id_color: articulo.ID_COLOR || null,
                    color_hex: articulo.VALOR_HEX || "#000000",
                    destacado: articulo.DESTACADO || 0
                });
            }

            console.log(this.articulosPopup);

            this.showPopup = false;
            // se simula delay 
            this.selectedAuthor = idUser;
            await this.getUser();
        },

        async followUser(idUser) {

            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            
            let follow = {
                id_usuario: window.BLOGUI_USER_ID,
                id_follow: idUser

            };
            if (follow.id_usuario === follow.id_follow) {
                return;
            }
            await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);
            await this.getUser();

        },
        async unfollowUser(idUser) {

            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            
            let follow = {
                id_usuario: window.BLOGUI_USER_ID,
                id_follow: idUser
            };
            if (follow.id_usuario === follow.id_follow) {
                return;
            }
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);
            await this.getUser();

        },
        async getUser() {
            if (!window.isUserAuthenticated()) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }

            let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.selectedAuthor}`);
            let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.selectedAuthor}&id_usuario=${window.BLOGUI_USER_ID}`);

            // se asigna el valor a usuario.seguido si el usuario es seguido antes de renderizar el componente
            responseUser.data.data.seguido = responseSeguido.data.seguido;
            this.usuario = responseUser.data.data;
            // si el autor tiene la sesión actual, lo redirige a la vista "mis-articulos"
            if (this.selectedAuthor == window.BLOGUI_USER_ID) {
                window.location.href = "./mis-articulos"
            } else {
                this.usuario.seguido = responseSeguido.data.seguido;
                await this.getTotalSeguidoresPopup();
                await this.getArticulosPopup();
                this.showPopup = true;
            }
            this.$nextTick();
        },
        async getTotalSeguidoresPopup() {
            const iduser = this.usuario.ID;
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers/?ID_USUARIO=${iduser}`);
                console.log("Respuesta API:", response.data);  // Verifica la respuesta completa

                if (response.data && response.data.count !== undefined) {
                    this.usuario = { ...this.usuario, totalSeguidores: response.data.count };
                } else {
                    console.error("La respuesta no contiene la propiedad count", response.data);
                    this.usuario = { ...this.usuario, totalSeguidores: 0 };
                }
            } catch (error) {
                console.error("Error al obtener seguidores", error);
            }
        },
        closeComents(){
            this.$root.$emit('close-comentarios');
            console.log('comentario cerrado', );
        }, 
        async getArticulosPopup(){
            try {
                const iduser = this.usuario.ID;
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${iduser}`);

                if (responseUser.data.response == "success") {
                    let articulos = responseUser.data.data;
                    let articulosActivos = articulos.filter(articulo => articulo.STATUS === "1" || articulo.STATUS === "-1");
                    this.usuario = { ...this.usuario, bloguis: articulosActivos.length };
                    console.log('total de bloguis = ', articulosActivos.length);
                    console.log('total de bloguis = ', articulosActivos);
                }
            } catch (error) {
                console.log('Error al obtener articulos del usuario: ', error);
            }
        },

        verificarLikesBatch: async function (articulosIds) {
            try {
                // Obtener ID de usuario con fallbacks
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando verificación de likes');
                    return [];
                }
                
                const response = await axios.post(`${global_apiserver}/public/blogui/likes/batch`, {
                    usuario_id: userId,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando likes en lote:', error);
                return [];
            }
        },

        verificarGuardadosBatch: async function (articulosIds) {
            try {
                // Obtener ID de usuario con fallbacks
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando verificación de guardados');
                    return [];
                }
                
                const response = await axios.post(`${global_apiserver}/public/blogui/guardados/batch`, {
                    usuario_id: userId,
                    articulos_ids: articulosIds
                });
                return response.data.data || [];
            } catch (error) {
                console.log('Error verificando guardados en lote:', error);
                return [];
            }
        },

        // Método para cargar los Guardados del usuario
        cargarArticulos: async function () {
            try {
                // Si no hay autenticación, intentar obtener el ID del usuario de diferentes fuentes
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    // Fallback 1: Intentar obtener de localStorage
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }
                
                if (!userId) {
                    // Fallback 2: Intentar obtener de la API usando email
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.EMAIL) {
                            const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
                            if (response.data && response.data.data) {
                                userId = response.data.data.ID;
                            }
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de la API');
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando carga de artículos');
                    return;
                }

                // Cargar artículos y verificar likes/guardados en paralelo para mayor velocidad
                const [response, likesMap, guardadosMap] = await Promise.all([
                    axios.get(`${global_apiserver}/public/blogui/guardados?id=${userId}`),
                    this.prepararLikesMap(),
                    this.prepararGuardadosMap()
                ]);

                if (response.data.data) {
                    const articulosNoArchivados = response.data.data.filter(articulo => articulo.ARCHIVADO == 0);

                    if (articulosNoArchivados.length > 0) {
                        const articulosIds = articulosNoArchivados.map(art => art.ID);
                        
                        // Actualizar los maps con los datos específicos de esta página
                        await this.actualizarLikesYGuardadosMaps(articulosIds, likesMap, guardadosMap);
                    }

                    const articulosProcessed = articulosNoArchivados.map((articulo) => {
                        try {
                            let date = new Date(articulo.FECHA_PUBLICACION);
                            let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                            month = month.charAt(0).toUpperCase() + month.slice(1);

                            fechaEdicionStr = null;
                            let hasEdicion = false;  
                            if (articulo.FECHA_EDICION) {
                                try {
                                    const partes = articulo.FECHA_EDICION.split(/[- :]/);
                                    const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                                    if (!isNaN(fechaEd.getTime())) {
                                        const nombresMeses = [
                                            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                                        ];
                                        const dia = fechaEd.getUTCDate();
                                        const mes = nombresMeses[fechaEd.getUTCMonth()];
                                        const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                                        const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                                        fechaEdicionStr = `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                                        hasEdicion = true;
                                    }
                                } catch (e) {
                                    console.error('Error procesando fecha de edición:', e);
                                }
                            }

                            let isLike = likesMap.get(articulo.ID) || false;
                            let isSave = true; // En la página de guardados, todos los artículos están guardados

                            let imagenPerfil = articulo.FOTO_PERFIL ?
                                (global_reposerver + '/public/' + articulo.FOTO_PERFIL) :
                                './assets/images/perfil.svg';

                            const seguidores = articulo.SEGUIDORES ? this.formatearSeguidores(articulo.SEGUIDORES) : '0';

                            return {
                                id: articulo.ID,
                                ia: articulo.ASISTIDO_IA,
                                titulo: articulo.TITULO,
                                contenido: this.limpiarContenidoCompleto(articulo.DESCRIPCION || ""),
                                contenidoCompleto: this.limpiarContenidoCompleto(articulo.CONTENIDO || articulo.DESCRIPCION || ""),
                                author: {
                                    id: articulo.AUTHOR,
                                    nombre: articulo.NOMBRE_USUARIO || articulo.USUARIO,
                                    username: articulo.USUARIO,
                                    nombreCompleto: articulo.NOMBRE_USUARIO || articulo.USUARIO,
                                    biografia: articulo.BIOGRAFIA || "",
                                    seguidores: seguidores,
                                    imagen: imagenPerfil,
                                    verificado: Number(articulo.OFICIAL) === 1 || Number(articulo.OFICIAL) === 2
                                },
                                categoria: {
                                    id: articulo.ID_CATEGORIA,
                                    nombre_categoria: articulo.NOMBRE_CATEGORIA || "Sin categoría"
                                },
                                fecha_publicacion: `${date.getDate()} de ${month} ${date.getFullYear()}`,
                                fecha_edicion: fechaEdicionStr,
                                has_edicion: hasEdicion, //fecha edicion cambio
                                likes: this.calcMiles(articulo.LIKES),
                                comentarios: this.calcMiles(articulo.COMENTARIOS),
                                vistas: this.calcMiles(articulo.VISTAS),
                                img: 'article-img2.png',
                                isLike: isLike,
                                isSave: isSave,
                                time: Math.round(articulo.TIEMPO_LECTURA),
                                color: this.articulos.length % 2 === 0 ? 'red-card' : 'white-card',
                                id_color: articulo.ID_COLOR || null,
                                color_hex: articulo.VALOR_HEX || "#000000",
                                destacado: articulo.DESTACADO || 0
                            };
                        } catch (error) {
                            console.error(`Error procesando artículo ${articulo.ID}:`, error);
                            return null;
                        }
                    });

                    this.articulos = articulosProcessed.filter(articulo => articulo !== null);
                }

            } catch (error) {
                console.error('Error cargando artículos guardados:', error);
            }
        },
        
        // Método auxiliar para preparar el map de likes
        async prepararLikesMap() {
            return new Map();
        },
        
        // Método auxiliar para preparar el map de guardados
        async prepararGuardadosMap() {
            return new Map();
        },
        
        // Método auxiliar para actualizar los maps de likes y guardados
        async actualizarLikesYGuardadosMaps(articulosIds, likesMap, guardadosMap) {
            try {
                const [likesResponse, guardadosResponse] = await Promise.all([
                    this.verificarLikesBatch(articulosIds),
                    this.verificarGuardadosBatch(articulosIds)
                ]);

                likesResponse.forEach(item => likesMap.set(item.articulo_id, item.isLike));
                guardadosResponse.forEach(item => guardadosMap.set(item.articulo_id, item.isSave));
            } catch (error) {
                console.log('Error verificando likes/guardados en lote:', error);
            }
        },
        
        async verificarGuardado(id_articulo) {
            // Obtener ID de usuario con fallbacks
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.ID) {
                        userId = userData.ID;
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de localStorage');
                }
            }
            
            if (!userId) {
                console.log('No se pudo obtener ID de usuario, saltando verificación de guardado');
                return null;
            }
            
            let response = await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${userId}`);
            return response.data;
        },
        cambiarColor(color, id) {
            enlace = document.getElementById(id);

            if (id == this.botonSeleccionado) {
                enlace.style.backgroundColor = 'rgba(241,146,141,0.5)';
            } else {
                enlace.style.backgroundColor = color;
            }
        },
        calcMiles(num) {
            if (num >= 1000 && num < 1000000) {
                return (num / 1000) + ' mil';
            } else if (num >= 1000000) {
                return (num / 1000000) + ' millones';
            }
            return num;
        },
        isImparElement(i) {
            if (i === 0 || ((i + 1) % 2 === 0 && i === this.articulos.length - 1)) {
                return 'large';
            } else {
                return 'short';
            }
        },

        async getUsuario() {
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return null;
            }
            return userId;
        },
        // funcionalidad para dar quitar likes
        async darLike(index, id_articulo) {
            // Obtener ID de usuario con fallbacks
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.ID) {
                        userId = userData.ID;
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de usuario, saltando like');
                    return;
                }
            }
            
            if (!userId) {
                console.log('No se pudo obtener ID de usuario, saltando like');
                return;
            }
            
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`, { id_usuario: userId, id_articulo });
            this.$nextTick(() => {
                this.articulos[index].isLike = response.data.data.like;
                this.articulos[index].likes = response.data.data.count;
        
                let likeButton = document.querySelector(`#like-button-${id_articulo}`);
        
                // Asegurar que solo modificamos las tarjetas rojas
                if (this.articulos[index].estado === 'especial') {
                    if (response.data.data.like) {
                        likeButton.classList.add('clicked');
                    } else {
                        likeButton.classList.remove('clicked');
                    }
                }
            });
        },

        async verificarLike(id_articulo) {
            // Obtener ID de usuario con fallbacks
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.ID) {
                        userId = userData.ID;
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de usuario, saltando verificación de like');
                    return false;
                }
            }
            
            if (!userId) {
                console.log('No se pudo obtener ID de usuario, saltando verificación de like');
                return false;
            }
            
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${userId}`);
            return response.data.like;
        },

        async quitarLike(index, id_articulo) {
            // Obtener ID de usuario con fallbacks
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
                try {
                    const userData = JSON.parse(localStorage.getItem('usuario'));
                    if (userData && userData.ID) {
                        userId = userData.ID;
                    }
                } catch (e) {
                    console.log('No se pudo obtener ID de usuario, saltando quitar like');
                    return;
                }
            }
            
            if (!userId) {
                console.log('No se pudo obtener ID de usuario, saltando quitar like');
                return;
            }
            
            let response = await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`, { id_usuario: userId, id_articulo });
            this.$nextTick(() => {
                this.articulos[index].isLike = response.data.data.like;
                this.articulos[index].likes = response.data.data.count;
        
                let likeButton = document.querySelector(`#like-button-${id_articulo}`);
        
                // Asegurar que solo modificamos las tarjetas rojas
                if (this.articulos[index].estado === 'especial') {
                    if (!response.data.data.like) {
                        likeButton.classList.remove('clicked');
                    }
                }
            });
        },

        // Método para cargar los Highlights del usuario
        async cargarHighlightsUsuario() {
            try {
                // Si no hay autenticación, intentar obtener el ID del usuario de diferentes fuentes
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    // Fallback 1: Intentar obtener de localStorage
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }
                
                if (!userId) {
                    // Fallback 2: Intentar obtener de la API usando email
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.EMAIL) {
                            const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
                            if (response.data && response.data.data) {
                                userId = response.data.data.ID;
                            }
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de la API');
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando carga de highlights');
                    return;
                }

                const response = await axios.get(`${global_apiserver}/public/blogui/highlights_usuario?id_usuario=${userId}`);

                if (response.data && response.data.response === "success" && response.data.data.length > 0) {
                    const highlightsNoArchivados = response.data.data.filter(highlight => highlight.ARCHIVADO === "0");

                    if (highlightsNoArchivados.length > 0) {
                        const articulosIds = highlightsNoArchivados.map(highlight => highlight.ID_ARTICULO);
                        
                        // Verificar likes en paralelo con el procesamiento de datos
                        const likesResponse = await this.verificarLikesBatch(articulosIds);
                        const likesMap = new Map();
                        likesResponse.forEach(item => likesMap.set(item.articulo_id, item.isLike));

                        this.highlights = highlightsNoArchivados.map(highlight => {
                        const fecha = new Date(highlight.FECHA_PUBLICACION);
                        const month = fecha.toLocaleDateString("es-MX", { month: 'long' }).charAt(0).toUpperCase() + fecha.toLocaleDateString("es-MX", { month: 'long' }).slice(1);                   
                        let fechaEdicionStr = null;
                        if (highlight.FECHA_EDICION) {
                            try {
                                const partes = highlight.FECHA_EDICION.split(/[- :]/);
                                const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                                if (!isNaN(fechaEd.getTime())) {
                                    const nombresMeses = [
                                        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                                    ];
                                    const dia = fechaEd.getUTCDate();
                                    const mes = nombresMeses[fechaEd.getUTCMonth()];
                                    const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                                    const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                                    fechaEdicionStr = `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                                }
                            } catch (e) {
                                console.error('Error procesando fecha de edición:', e);
                            }
                        }
                        const isLike = likesMap.get(highlight.ID_ARTICULO) || false;
                        let imagenPerfil = highlight.FOTO_PERFIL ? (global_reposerver + '/public/' + highlight.FOTO_PERFIL) : './assets/images/perfil.svg';

                        const seguidores = highlight.SEGUIDORES ? this.formatearSeguidores(highlight.SEGUIDORES) : '0';

                        return {
                            id: highlight.ID,
                            textoHighlight: highlight.TEXTO_HIGHLIGHT || 'No se proporcionó texto',
                            nota: highlight.TEXTO_NOTA || 'Sin notas adicionales',
                            idArticulo: highlight.ID_ARTICULO,
                            tituloArticulo: highlight.TITULO_ARTICULO || 'Título no disponible',
                            descripcionArticulo: highlight.DESCRIPCION_ARTICULO || 'Descripcion no disponible',
                            contenido: highlight.CONTENIDO || highlight.DESCRIPCION_ARTICULO || 'Contenido no disponible',
                            contenidoCompleto: this.limpiarContenidoCompleto(highlight.CONTENIDO || highlight.DESCRIPCION_ARTICULO || ""),
                            autor: {
                                nombre: highlight.AUTOR_ARTICULO || 'Autor desconocido',
                                id: highlight.ID_ARTICULO,
                                imagen: imagenPerfil
                            },
                            autorArticulo: highlight.AUTOR_ARTICULO || highlight.NOMBRE_USUARIO || 'Autor desconocido',
                            nombreUsuario: highlight.NOMBRE_USUARIO || highlight.AUTOR_ARTICULO || 'Usuario desconocido',
                            biografia: highlight.BIOGRAFIA || "",
                            seguidores: seguidores,
                            categoria: {
                                id: highlight.ID_CATEGORIA,
                                nombre_categoria: highlight.NOMBRE_CATEGORIA || "Sin categoría"
                            },
                            nombreCategoria: highlight.NOMBRE_CATEGORIA || "Sin categoría",
                            fecha_publicacion: `${fecha.getDate()} de ${month} ${fecha.getFullYear()}`,
                            fecha_edicion: fechaEdicionStr,
                            has_edicion: !!highlight.FECHA_EDICION,//fecha edicion cambio
                            url: `articulo?id=${highlight.ID_ARTICULO}&edit=false&highlight=${highlight.ID}`,
                            likes: this.calcMiles(parseInt(highlight.LIKES) || 0),
                            comentarios: this.calcMiles(parseInt(highlight.COMENTARIOS) || 0),
                            tiempoLectura: Math.round(highlight.TIEMPO_LECTURA),
                            vistas: this.calcMiles(parseInt(highlight.VISTAS) || 0),
                            isLike: isLike,
                            idAutor: highlight.AUTHOR,
                            id_color: highlight.ID_COLOR || null,
                            color_hex: highlight.VALOR_HEX || "#ffffff",
                            verificado: Number(highlight.OFICIAL) === 1 || Number(highlight.OFICIAL) === 2,
                            destacado: highlight.DESTACADO
                        };
                    });

                    this.highlights = this.highlights.filter((highlight, index, self) =>
                        index === self.findIndex(h => h.idArticulo === highlight.idArticulo)
                    );
                    } // Cerrar el if (highlightsNoArchivados.length > 0)
                } else {
                    this.highlights = [];
                }
            } catch (error) {
                console.error("Error al cargar los highlights:", error);
                this.highlights = [];
            }
        },

        // Método para cargar los bookmarks del usuario
        async cargarBookmarksUsuario() {
            try {
                // Si no hay autenticación, intentar obtener el ID del usuario de diferentes fuentes
                let userId = window.BLOGUI_USER_ID;
                
                if (!userId) {
                    // Fallback 1: Intentar obtener de localStorage
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.ID) {
                            userId = userData.ID;
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de localStorage');
                    }
                }
                
                if (!userId) {
                    // Fallback 2: Intentar obtener de la API usando email
                    try {
                        const userData = JSON.parse(localStorage.getItem('usuario'));
                        if (userData && userData.EMAIL) {
                            const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${userData.EMAIL}`);
                            if (response.data && response.data.data) {
                                userId = response.data.data.ID;
                            }
                        }
                    } catch (e) {
                        console.log('No se pudo obtener ID de la API');
                    }
                }
                
                if (!userId) {
                    console.log('No se pudo obtener ID de usuario, saltando carga de bookmarks');
                    return;
                }

                const response = await axios.get(`${global_apiserver}/public/blogui/bookmarks_usuario?id_usuario=${userId}`);

                if (response.data && response.data.response === "success" && response.data.data.length > 0) {
                    const noArchivados = response.data.data.filter((bookmark) => bookmark.ARCHIVADO === "0");

                    let likesMap = new Map();
                    let guardadosMap = new Map();

                    if (noArchivados.length > 0) {
                        const articulosIds = noArchivados.map(bookmark => bookmark.ID_ARTICULO);

                        try {
                            const [likesResponse, guardadosResponse] = await Promise.all([
                                this.verificarLikesBatch(articulosIds),
                                this.verificarGuardadosBatch(articulosIds)
                            ]);

                            likesResponse.forEach(item => likesMap.set(item.articulo_id, item.isLike));
                            guardadosResponse.forEach(item => guardadosMap.set(item.articulo_id, item.isSave));
                        } catch (error) {
                            console.log('Error verificando likes/guardados en lote:', error);
                        }
                    }

                    const buscarYResaltarTexto = (contenidoHTML, textoBuscar) => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(contenidoHTML, 'text/html');
                        const parrafos = doc.querySelectorAll('p');
                        let paragraph = '';

                        parrafos.forEach(p => {
                            if (p.textContent.includes(textoBuscar)) {
                                paragraph = p.textContent;
                                p.innerHTML = p.innerHTML.replace(new RegExp(`(${textoBuscar})`, 'gi'), '<mark>$1</mark>');
                            }
                        });

                        return { contenidoConResaltado: doc.body.innerHTML, paragraph };
                    };

                    this.bookmarks = noArchivados.map((bookmark, index) => {
                        const fechaPublicacion = new Date(bookmark.FECHA_PUBLICACION);
                        const monthPublicacion = fechaPublicacion.toLocaleDateString("es-MX", { month: 'long' }).charAt(0).toUpperCase() + fechaPublicacion.toLocaleDateString("es-MX", { month: 'long' }).slice(1);
                        let imagenPerfil = bookmark.FOTO_PERFIL ? (global_reposerver + '/public/' + bookmark.FOTO_PERFIL) : './assets/images/perfil.svg';
                        let fechaEdicionTexto = null;
                        if (bookmark.FECHA_EDICION) {
                            try {
                                const partes = bookmark.FECHA_EDICION.split(/[- :]/);
                                const fechaEd = new Date(Date.UTC(partes[0], partes[1] - 1, partes[2], partes[3], partes[4], partes[5]));
                                if (!isNaN(fechaEd.getTime())) {
                                    const nombresMeses = [
                                        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                                    ];
                                    const dia = fechaEd.getUTCDate();
                                    const mes = nombresMeses[fechaEd.getUTCMonth()];
                                    const horas = fechaEd.getUTCHours().toString().padStart(2, '0');
                                    const minutos = fechaEd.getUTCMinutes().toString().padStart(2, '0');
                                    fechaEdicionTexto = `Editado ${dia} de ${mes} a las ${horas}:${minutos}`;
                                }
                            } catch (e) {
                                console.error('Error procesando fecha de edición:', e);
                            }
                        }

                        let contenidoArticulo = bookmark.CONTENIDO_ARTICULO || '';
                        let textoBookmark = bookmark.TEXTO_BOOKMARK || 'No se proporcionó texto';
                        let { contenidoConResaltado, paragraph } = buscarYResaltarTexto(contenidoArticulo, textoBookmark);

                        const isLike = likesMap.get(bookmark.ID_ARTICULO) || false;
                        const isSave = guardadosMap.get(bookmark.ID_ARTICULO) || false;

                        const seguidores = bookmark.SEGUIDORES ? this.formatearSeguidores(bookmark.SEGUIDORES) : '0';

                        return {
                            id: bookmark.ID,
                            tituloArticulo: bookmark.TITULO_ARTICULO || 'Título no disponible',
                            textoBookmark: textoBookmark,
                            contenidoResaltado: contenidoConResaltado,
                            contenidoCompleto: this.limpiarContenidoCompleto(bookmark.CONTENIDO || bookmark.CONTENIDO_ARTICULO || ""),
                            contenidoArticulo: bookmark.CONTENIDO_ARTICULO || bookmark.CONTENIDO || '',
                            idArticulo: bookmark.ID_ARTICULO,
                            fecha_publicacion_articulo: `${fechaPublicacion.getDate()} de ${monthPublicacion} ${fechaPublicacion.getFullYear()}`,
                            fecha_edicion: fechaEdicionTexto, // Usamos la variable correcta aquí
                            has_edicion: !!bookmark.FECHA_EDICION, //fecha edicion cambio
                            likes: this.calcMiles(parseInt(bookmark.LIKES) || 0),
                            comentarios: this.calcMiles(parseInt(bookmark.COMENTARIOS) || 0),
                            autorArticulo: bookmark.AUTOR_ARTICULO || bookmark.NOMBRE_USUARIO || 'Autor desconocido',
                            nombreUsuario: bookmark.NOMBRE_USUARIO || bookmark.AUTOR_ARTICULO || 'Usuario desconocido',
                            biografia: bookmark.BIOGRAFIA || "",
                            seguidores: seguidores,
                            categoria: {
                                id: bookmark.ID_CATEGORIA,
                                nombre_categoria: bookmark.NOMBRE_CATEGORIA || "Sin categoría"
                            },
                            tiempoLectura: Math.round(bookmark.TIEMPO_LECTURA),
                            vistas: this.calcMiles(parseInt(bookmark.VISTAS) || 0),
                            url: `articulo?id=${bookmark.ID_ARTICULO}&edit=false`,
                            foto_perfil: imagenPerfil,
                            idAutor: bookmark.AUTHOR,
                            color: index % 2 === 0 ? 'red-card' : 'white-card',
                            parrafo: paragraph,
                            id_color: bookmark.ID_COLOR || null,
                            color_hex: bookmark.VALOR_HEX || "#ffffff",
                            isLike: isLike,
                            isSave: isSave,
                            verificado: Number(bookmark.OFICIAL) === 1 || Number(bookmark.OFICIAL) === 2,
                            destacado: bookmark.DESTACADO 
                        };
                    });
                } else {
                    this.bookmarks = [];
                }
            } catch (error) {
                console.error("Error al cargar los bookmarks:", error);
                this.bookmarks = [];
            }
        },

        irALink(url) {
            console.log("Redirigiendo a URL:", url);
            window.location.href = url; // Redirige al enlace
            setTimeout(() => {
                const hash = window.location.hash; // Obtén el hash actualizado después de la redirección
                console.log("Hash actual:", hash);
                if (hash) {
                    const targetElement = document.querySelector(hash); // Busca el marcador
                    if (targetElement) {
                        console.log("Elemento encontrado:", targetElement);
                        targetElement.scrollIntoView({ behavior: 'smooth' }); // Desplázate suavemente
                    } else {
                        console.log("Elemento no encontrado para el hash:", hash);
                    }
                }
            }, 300); // Aumenta el tiempo si el contenido tarda más en renderizar
        },

        seleccionarCategoria(categoria) {
            console.log('categoria seleccionada= ',categoria );
            if (this.categoriaSeleccionada == "") {
                this.categoriaSeleccionada = categoria;
                document.getElementById(categoria).style.backgroundColor = 'rgba(241,146,141,0.5)';
            }
            if(this.categoriaSeleccionada != categoria){
                document.getElementById(categoria).style = 'text-decoration: underline; ';
                if(document.getElementById(this.categoriaSeleccionada)){
                    document.getElementById(this.categoriaSeleccionada).style.textDecoration = '';
                }                
                this.categoriaSeleccionada = categoria;
            }
        },
        articulosCategoria(id) {
            console.log('entro, el id es = ', id );
            this.seleccionarCategoria(id);
        },
        abrirModalDesdeHijo(url) {
                try {
                    const parsedUrl = new URL(url, window.location.origin);
                    const id = parsedUrl.searchParams.get('id');
                    const pathname = window.location.pathname;
                    const newPathname = pathname.replace(/\/(inicio|mis-articulos|guardados|perfil)$/, '/articulo');
                    const baseUrl = window.location.origin + newPathname;
                    this.enlaceCompartir = id ? `${baseUrl}?id=${id}` : baseUrl;

                    // Asignar al input
                    this.$nextTick(() => {
                    const input = document.getElementById('input-link');
                    if (input) input.value = this.enlaceCompartir;
                    });

                    this.mostrarModalGlobal = true;
                } catch (e) {
                    console.error("URL inválida:", url);
                }
            },
            cerrarModal() {
                this.mostrarModalGlobal = false;
            },
            copiarDesdeModal() {
                const input = document.getElementById("input-link");
                if (input) {
                    try {
                        input.value = this.enlaceCompartir; 
                        input.select();
                        input.setSelectionRange(0, 99999); 

                        navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                            console.log("¡Enlace copiado al portapapeles!");
                           Swal.fire({
                            title: '<strong>CORRECTO</strong>',
                            html: '<p>Se ha copiado el enlace correctamente</p>',
                            icon: 'success',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-content',
                            }
                            });
                            const el = document.querySelector('.swal2-toast');
                            console.log("Enlace copiado:", this.enlaceCompartir);
                        });
                    } catch (error) {
                        console.error("Error al copiar:", error);
                    }
                } else {
                    console.error("Elemento #input-link no encontrado.");
                }
            },
            copiarEnlace() {
                navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                    console.log("¡Enlace copiado al portapapeles!");
                }).catch(err => {
                    console.error("Error al copiar el enlace:", err);
                });
            },
            abrirInstagram() {
                const isAndroid = /Android/i.test(navigator.userAgent);
                const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
                const webUrlDirect = `https://www.instagram.com/direct/inbox/`;
                const webUrlFallback = `https://www.instagram.com/`;
                
                let appUrl;
                if (isIOS) {
                    appUrl = `instagram://direct-inbox`;
                } else if (isAndroid) {
                    appUrl = `intent://direct-inbox#Intent;package=com.instagram.android;scheme=instagram;end;`;
                } else {
                    window.open(webUrlDirect, '_blank');
                    return;
                }
                
                let appOpened = false;
                let timeoutId;
                
                const checkAppOpened = () => {
                    if (document.hidden || document.webkitHidden) {
                        appOpened = true;
                        if (timeoutId) clearTimeout(timeoutId);
                    }
                };
                
                const openWebFallback = () => {
                    if (!appOpened) {
                        try {
                            window.open(webUrlDirect, '_blank');
                        } catch (e) {
                            window.open(webUrlFallback, '_blank');
                        }
                    }
                };
                
                document.addEventListener('visibilitychange', checkAppOpened);
                window.addEventListener('blur', checkAppOpened);
                window.addEventListener('pagehide', checkAppOpened);
                
                timeoutId = setTimeout(openWebFallback, 2000);
                
                try {
                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.style.width = '1px';
                    iframe.style.height = '1px';
                    iframe.src = appUrl;
                    document.body.appendChild(iframe);
                    
                    setTimeout(() => {
                        document.body.removeChild(iframe);
                        if (!appOpened) {
                            window.location.href = appUrl;
                        }
                    }, 500);
                } catch (e) {
                    window.location.href = appUrl;
                }
                
                setTimeout(() => {
                    document.removeEventListener('visibilitychange', checkAppOpened);
                    window.removeEventListener('blur', checkAppOpened);
                    window.removeEventListener('pagehide', checkAppOpened);
                }, 3000);
            },
            compartirRed(red) {
                console.log("🔵 Botón de compartir presionado para:", red);

                const url = encodeURIComponent(this.enlaceCompartir); // Usa enlaceCompartir

                let link = "";
                let esMovil = /android|iphone|ipad|ipod/i.test(navigator.userAgent);
                switch (red) {
                    case "whatsapp":
                        link = `https://api.whatsapp.com/send?text=${url}`;
                        break;
                    case "facebook":
                        if (esMovil) {
                            link = `fb://share?link=${url}`;
                            setTimeout(() => {
                                window.location.href = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                            }, 2000);
                        } else {
                            link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        }
                        break;
                    case "instaStories":
                        navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                            console.log("Enlace copiado para Instagram Stories:", url);
                            this.cerrarModal();
                            // Mostrar alerta de éxito
                            Swal.fire({
                                title: "¡Enlace copiado! 🔗",
                                html: `<img src="./assets/images/icono-instagram.png" 
                                alt="Instagram" style="width: 64px; margin-bottom: 10px;"> 
                                <p style="color: #333333;">Abre Instagram y pégalo en tu historia usando el sticker de enlace.</p>`,
                                confirmButtonText: "Abrir Instagram",
                                showCancelButton: true,
                                cancelButtonText: "Cancelar",
                                confirmButtonColor: "#E2988F",
                                customClass: {
                                    confirmButton: 'confirmar-instagram'
                                }     
                            }).then((result) => {
                            if (result.isConfirmed) {
                                this.abrirInstagram();
                            } else if (result.isDismissed) {
                                console.log("Usuario canceló la acción de abrir Instagram");
                                this.abrirModalDesdeHijo(); // Reabre el modal si cancela
                            }
                            });
                        }).catch((err) => {
                            console.error("Error al copiar el enlace:", err);
                            Swal.fire("Error", "No se pudo copiar el enlace.", "error");
                        });
                        break;
                    case "twitter":
                        link = `https://twitter.com/intent/tweet?url=${url}`;
                        break;
                    case "telegram":
                        link = `https://t.me/share/url?url=${url}`;
                        break;
                    case "messenger":
                        if (esMovil) {
                            link = `fb-messenger://share?link=${url}`;
                        } else {
                            link = `https://www.messenger.com/share?link=${url}`;
                        }
                        break;
                    default:
                        console.error("Red no soportada");
                        return;
                }
                if (link) {
                    const ventana = window.open(link, "_blank", "width=600,height=600");
                    if (!ventana) {
                        alert("Permite las ventanas emergentes para compartir en redes sociales.");
                    }
                }
            },

        iniciarTutorial() {
            if (!window.driver || !window.driver.js) {
                setTimeout(() => {
                    this.iniciarTutorial();
                }, 500);
                return;
            }
            window.scrollTo({ top: 0, behavior: 'instant' });

            const driver = window.driver.js.driver;
            
            const isMobileView = () => {
                return window.innerWidth <= 1023;
            };
            
            let stepsList = [];
            
            if (isMobileView()) {
                stepsList = [
                    { 
                        popover: { 
                            title: '¡Bienvenido a tu Bloguiteca!', 
                            description: 'Tu biblioteca personal donde puedes guardar, marcar y subrayar tus artículos favoritos. Aprende a organizar tu contenido.', 
                            side: 'center', 
                            align: 'center' 
                        } 
                    },
                    { 
                        popover: { 
                            title: 'Artículos guardados', 
                            description: 'Aquí encontrarás todos los artículos que has guardado usando el icono de marcador en cualquier publicación. Perfecto para leer más tarde.', 
                            side: 'center', 
                            align: 'center'
                        } 
                    },
                    { 
                        popover: { 
                            title: 'Marcadores', 
                            description: 'Los marcadores te permiten guardar párrafos específicos de un artículo. Selecciona texto en cualquier artículo y crea un marcador para encontrarlo fácilmente después.', 
                            side: 'center', 
                            align: 'center'
                        } 
                    },
                    { 
                        popover: { 
                            title: 'Subrayados', 
                            description: 'Los subrayados son textos que has resaltado mientras lees. Úsalos para guardar frases importantes o citas que quieras recordar.', 
                            side: 'center', 
                            align: 'center'
                        } 
                    },
                ];
            } else {
                stepsList = [
                    { 
                        popover: { 
                            title: '¡Bienvenido a tu Bloguiteca!', 
                            description: 'Tu biblioteca personal donde puedes guardar, marcar y subrayar tus artículos favoritos. Aprende a organizar tu contenido.', 
                            side: 'center', 
                            align: 'center' 
                        } 
                    },
                    { 
                        element: '.seccion-comunidad:first-of-type', 
                        popover: { 
                            title: 'Artículos guardados', 
                            description: 'Aquí encontrarás todos los artículos que has guardado usando el icono de marcador en cualquier publicación. Perfecto para leer más tarde.', 
                            side: 'bottom', 
                            align: 'center' 
                        } 
                    },
                    { 
                        element: '.seccion-comunidad:nth-of-type(2)', 
                        popover: { 
                            title: 'Marcadores', 
                            description: 'Los marcadores te permiten guardar párrafos específicos de un artículo. Selecciona texto en cualquier artículo y crea un marcador para encontrarlo fácilmente después.', 
                            side: 'bottom', 
                            align: 'center' 
                        } 
                    },
                    { 
                        element: '.seccion-comunidad:last-of-type', 
                        popover: { 
                            title: 'Subrayados', 
                            description: 'Los subrayados son textos que has resaltado mientras lees. Úsalos para guardar frases importantes o citas que quieras recordar.', 
                            side: 'bottom', 
                            align: 'center' 
                        } 
                    },
                ];
            }
            
            stepsList = stepsList.concat([
                { 
                    popover: { 
                        title: '¿Cómo guardar un artículo?', 
                        description: 'Para guardar un artículo, ve a cualquier publicación y haz clic en el icono de marcador <a alt="Save Icon" class="bookmark-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="iconos-responsive"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path></svg></a> que aparece en la parte superior. El artículo aparecerá automáticamente en tu sección de Guardados.', 
                        side: 'center', 
                        align: 'center' 
                    } 
                },
                { 
                    popover: { 
                        title: '¿Cómo crear un marcador?', 
                        description: 'Mientras lees un artículo, selecciona el texto que quieres marcar. Aparecerá un menú con opciones, incluyendo "Marcar". Al hacer clic, ese párrafo se guardará en tu sección de Marcadores.', 
                        side: 'center', 
                        align: 'center' 
                    } 
                },
                { 
                    popover: { 
                        title: '¿Cómo crear un subrayado?', 
                        description: 'Similar a los marcadores, selecciona el texto que quieres subrayar mientras lees. Elige la opción "Subrayar" y ese texto se guardará en tu sección de Subrayados con un resaltado visual.', 
                        side: 'center', 
                        align: 'center' 
                    } 
                },
                { 
                    popover: { 
                        title: '¡Todo listo!', 
                        description: 'Ya conoces cómo usar tu Bloguiteca. Organiza tu contenido favorito y nunca pierdas de vista lo que más te interesa. ¡Disfruta de tu biblioteca personal!', 
                        side: 'center', 
                        align: 'center' 
                    } 
                }
            ]);

            const driverObj = driver({
                showProgress: true,
                animate: true,
                allowClose: true,
                overlayClickable: false,
                overlayColor: 'rgba(0, 0, 0, 0.95)',
                stagePadding: 5,
                disableActiveInteraction: false,
                doneBtnText: 'Finalizar',
                nextBtnText: 'Siguiente',
                prevBtnText: 'Anterior',
                steps: stepsList,
                onCloseClick: () => {
                    driverObj.destroy();
                },
                onNextClick: () => {
                    const currentIndex = driverObj.getActiveIndex();
                    if (currentIndex === stepsList.length - 1) {
                        this.marcarTutorialComoVisto();
                        driverObj.destroy();
                    } else {
                        driverObj.moveNext();
                    }
                },
                onPopoverRendered: (popover, step) => {
                    if (popover && popover.wrapper) {
                        popover.wrapper.style.pointerEvents = 'auto';
                        popover.wrapper.style.zIndex = '1000000';
                        
                        const popoverEl = popover.wrapper.querySelector('.driver-popover');
                        if (popoverEl) {
                            popoverEl.style.pointerEvents = 'auto';
                            popoverEl.style.position = 'fixed';
                            
                        }
                    }
                    
                    const description = popover.wrapper.querySelector('.driver-popover-description');
                    const footer = popover.wrapper.querySelector('.driver-popover-footer');
                    
                    if (description && footer) {
                        let progressSection = popover.wrapper.querySelector('.driver-popover-progress-section');
                        
                        if (!progressSection) {
                            progressSection = document.createElement('div');
                            progressSection.className = 'driver-popover-progress-section';
                            footer.parentNode.insertBefore(progressSection, footer);
                        }
                        
                        progressSection.innerHTML = '';
                        
                        const existingDots = popover.wrapper.querySelector('.custom-driver-dots');
                        if (existingDots) existingDots.remove();
                        
                        const progressText = popover.wrapper.querySelector('.driver-popover-progress-text');
                        if (progressText) {
                            progressText.style.textAlign = 'center';
                            progressText.style.width = '100%';
                            progressText.style.margin = '0';
                            progressText.style.position = 'relative';
                            progressSection.appendChild(progressText);
                        }
                        
                        const dotsContainer = document.createElement('div');
                        dotsContainer.className = 'custom-driver-dots';
                        const currentStepIndex = driverObj.getActiveIndex(); 
                        stepsList.forEach((_, index) => {
                            const dot = document.createElement('div');
                            dot.className = 'custom-driver-dot';
                            if (index === currentStepIndex) dot.classList.add('active');
                            dotsContainer.appendChild(dot);
                        });
                        progressSection.appendChild(dotsContainer);
                        
                        const isFirstStep = currentStepIndex === 0;
                        
                        const navBtns = popover.wrapper.querySelector('.driver-popover-navigation-btns');
                        const doneBtn = popover.wrapper.querySelector('.driver-popover-done-btn');
                        const prevBtn = popover.wrapper.querySelector('.driver-popover-prev-btn');
                        const nextBtn = popover.wrapper.querySelector('.driver-popover-next-btn');
                        
                        if (footer) {
                            footer.style.display = 'flex';
                            footer.style.flexDirection = 'row';
                            footer.style.alignItems = 'center';
                            footer.style.justifyContent = 'space-between';
                        }
                        
                        if (navBtns) {
                            navBtns.style.display = 'flex';
                            navBtns.style.flexDirection = 'row';
                            navBtns.style.alignItems = 'center';
                            navBtns.style.gap = '10px';
                            navBtns.style.width = '100%';
                        }
                        
                        if (prevBtn) {
                            prevBtn.style.visibility = isFirstStep ? 'hidden' : 'visible';
                            prevBtn.style.marginRight = 'auto';
                            prevBtn.style.marginLeft = '0';
                        }
                        
                        if (nextBtn) {
                            nextBtn.style.pointerEvents = 'auto';
                            nextBtn.style.zIndex = '1000001';
                            nextBtn.style.marginLeft = 'auto';
                            nextBtn.style.marginRight = '0';
                        }
                        
                        if (doneBtn) {
                            doneBtn.style.pointerEvents = 'auto';
                            doneBtn.style.zIndex = '1000001';
                            doneBtn.style.marginLeft = 'auto';
                            doneBtn.style.marginRight = '0';
                        }
                    }
                },
                onHighlightStarted: (element) => {
                    const previousHighlighted = document.querySelectorAll('.driver-js-active-element');
                    previousHighlighted.forEach(el => {
                        if (el !== element) {
                            el.style.zIndex = '';
                            el.style.position = '';
                            el.style.boxShadow = '';
                            el.style.top = '';
                            el.style.left = '';
                            el.style.transform = '';
                        }
                    });
                    if (element && (element.id === 'categories-comunidad' || element.closest('#categories-comunidad'))) {
                        const targetElement = element.closest('#categories-comunidad') || element;
                        const rect = targetElement.getBoundingClientRect();
                        const originalPosition = window.getComputedStyle(targetElement).position;
                        targetElement.setAttribute('data-original-position', originalPosition);
                        targetElement.setAttribute('data-original-top', targetElement.style.top || '');
                        targetElement.setAttribute('data-original-left', targetElement.style.left || '');
                        targetElement.setAttribute('data-original-transform', targetElement.style.transform || '');
                    }
                },
                onHighlighted: (element) => {
                    if (element && element.closest('#categories-comunidad')) {
                        const categoriesSection = document.querySelector('#categories-comunidad');
                        if (categoriesSection) {
                            requestAnimationFrame(() => {
                                requestAnimationFrame(() => {
                                    categoriesSection.style.setProperty('position', 'static', 'important');
                                    categoriesSection.style.setProperty('top', 'auto', 'important');
                                    categoriesSection.style.setProperty('left', 'auto', 'important');
                                    categoriesSection.style.setProperty('right', 'auto', 'important');
                                    categoriesSection.style.setProperty('bottom', 'auto', 'important');
                                    categoriesSection.style.setProperty('transform', 'none', 'important');
                                    categoriesSection.style.setProperty('margin', '0', 'important');
                                    categoriesSection.style.setProperty('padding', '0', 'important');
                                    categoriesSection.style.setProperty('width', 'auto', 'important');
                                    categoriesSection.style.setProperty('height', 'auto', 'important');
                                    categoriesSection.style.setProperty('inset', 'auto', 'important');
                                });
                            });
                        }
                    }
                },
                onDeselected: (element) => {
                    if (element) {
                        element.style.zIndex = '';
                        element.style.position = '';
                        element.style.boxShadow = '';
                    }
                },
                onDestroyed: () => {
                    const allHighlighted = document.querySelectorAll('.driver-js-active-element');
                    allHighlighted.forEach(el => {
                        el.style.zIndex = '';
                        const originalPosition = el.getAttribute('data-original-position');
                        const originalTransform = el.getAttribute('data-original-transform');
                        if (originalPosition !== null) {
                            el.style.position = originalPosition;
                            el.removeAttribute('data-original-position');
                        } else {
                            el.style.position = '';
                        }
                        if (originalTransform !== null) {
                            el.style.transform = originalTransform;
                            el.removeAttribute('data-original-transform');
                        } else {
                            el.style.transform = '';
                        }
                        el.style.boxShadow = '';
                        el.style.top = '';
                        el.style.left = '';
                        el.style.right = '';
                        el.style.bottom = '';
                    });
                },
                onDestroyStarted: () => {
                    driverObj.destroy();
                    return true;
                }
            });

            setTimeout(() => {
                driverObj.drive();
            }, 250);
        },

        async verificarSiDebeMostrarTutorial() {
            if (!window.isUserAuthenticated()) return;

            try {
                const idUsuario = window.BLOGUI_USER_ID;
                const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                
                if (response.data.response === 'success') {
                    const user = response.data.data;
                    let vistos = {};

                    if (user.TUTORIALES_VISTOS) {
                        try {
                            vistos = typeof user.TUTORIALES_VISTOS === 'string' 
                                ? JSON.parse(user.TUTORIALES_VISTOS) 
                                : user.TUTORIALES_VISTOS;
                        } catch (e) {
                            vistos = {};
                        }
                    }
                    if (!vistos || !vistos[this.tutorialKey]) {
                        setTimeout(() => {
                            this.iniciarTutorial();
                        }, 500);
                    }
                }
            } catch (error) {
                console.error("Error tutorial:", error);
            }
        },

        async marcarTutorialComoVisto() {
            try {
                const idUsuario = window.BLOGUI_USER_ID;
                await axios.put(`${global_apiserver}/public/blogui/usuario/tutorial-visto`, {
                    id_usuario: idUsuario,
                    tutorial_key: this.tutorialKey
                });
            } catch (error) {}
        },
    },
});

//ocultacion momentanea de likedComputed que ocupa mucho espacio en consola, ver despues
Vue.config.warnHandler = function (msg, vm, trace) {
  if (msg.includes('already defined in data')) return;
  console.error(`[Vue warn]: ${msg}${trace}`);
};