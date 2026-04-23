let appCrearArticulo = new Vue({
    el: '#app-crear-articulo',
    data: {
        menu_toggle: 0,
        show: 0,
        showModal: false,
        strFecha: '',
        strHora: '',
        articulo: {
            id: null, // Para almacenar el ID del borrador existente
            author: null,
            titulo: '',
            descripcion: '',
            contenido: '',
            tags: '',
            categoria: 1,
            color: null,
            challenge_selected: '',
        },
        editArticle : false,
        extraDataProcessed: false,
        fecha_publicacion: null,  // Asegúrate de que esta propiedad esté definida
        textareaRows: 1,
        isCreated: false,
        listaHoras: [ ],
        components:[ModalExtraData],
        isWriting: true,

        invitacionesPendientes: [],

        mentionBox: {
            visible: false,
            items: [],
            index: 0,
            query: "",
            editorName: null,     
            anchorRect: null,  
            anchorXY: null,
            type: 'article'       
        },
        _debounceMentionTimer: null,
        _mentionJustInserted: false,
        esUsuarioActivo:false,
        
        // Challenges del usuario
        userChallenges: [],
        articleChallenge: null,
        challengesSectionHidden: false,
        tutorialKey: 'intro_editor_v1',
    },

    created() {
        this.generarListaHoras();
    },

    mounted: async function () {
        document.getElementById('app-crear-articulo').classList.add('hidden-contenido');
        document.getElementById('contenido').classList.add('hidden-contenido');
        let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
        this.esUsuarioActivo=response.data.data.ACTIVO==1 ?? true;
            if (!this.esUsuarioActivo){
                window.location.href = "./404";
            }
        
        // Cargar challenges del usuario
        await this.loadUserChallenges();
        
        // Detectar challenge_id de la URL
        const urlParams = new URLSearchParams(window.location.search);
        const challengeId = urlParams.get('challenge_id');
        if (challengeId) {
            this.articulo.challenge_selected = challengeId;
            this.articulo.id_challenge = parseInt(challengeId);
            sessionStorage.setItem('pending_challenge_id', challengeId);
            console.log('✅ Challenge detectado de URL:', challengeId);
        }
        
        document.body.classList.add('no-scroll');
        document.getElementById('app-crear-articulo').classList.add('hidden-contenido');
        // Ocultar el borde del editor inicialmente
        const editor = document.getElementById("editor");
        if (editor) {
            editor.classList.remove("editor-ready");
        }

        this.initEditor();
        const _pollMentions = setInterval(() => {
  if (window.editor && window.editor.model) {
    clearInterval(_pollMentions);
    this.wireBloguiMentions(window.editor, 'editor'); // 'editor' es solo una etiqueta
  }
}, 60);

        // Verificar si las variables de sesión ya están disponibles
        if (window.isBloguiSessionReady()) {
            // Consigue el usuario y guarda el id de usuario como propiedad de la instancia
            if (window.isUserAuthenticated()) {
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                let usuario = responseUser.data.data;
                this.articulo.author = usuario.ID;
            }
        } else {
            // Esperar a que las variables de sesión estén disponibles
            window.waitForBloguiSession(async () => {
                // Consigue el usuario y guarda el id de usuario como propiedad de la instancia
                if (window.isUserAuthenticated()) {
                    let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                    let usuario = responseUser.data.data;
                    this.articulo.author = usuario.ID;
                }
            });
        }

        // Cargar el borrador existente si hay uno
        await this.cargarBorrador();
        // Establecer el evento beforeunload para guardar automáticamente el borrador sin alerta
        window.addEventListener('beforeunload', this.guardarBorradorAutomatico);

        let ultimaNotificacion = Date.now();

        setInterval(() => {
            const tituloActual = document.getElementById('titulo-blogui-textArea')?.value || this.articulo.titulo || '';
            const descripcionActual = document.getElementById('descripcion-blogui-textArea')?.value || this.articulo.descripcion || '';
            const contenidoActual = window?.editor?.getData() || '';
            
            const tituloLimpio = tituloActual.trim();
            const descripcionLimpia = descripcionActual.trim();
            const contenidoLimpio = contenidoActual.replace(/<[^>]*>/g, '').trim();
            
            if (tituloLimpio !== '' || descripcionLimpia !== '' || contenidoLimpio !== '') {
                this.guardarBlogSync(0);
            }

            const ahora = Date.now();
            if (ahora - ultimaNotificacion >= 5 * 60 * 1000) {
                // Solo mostrar la notificación si han pasado 5 minutos desde la última notificación
                ultimaNotificacion = ahora;

                Swal.fire({
                    title: 'Autoguardado',
                    text: 'Tu artículo se ha guardado automáticamente',
                    icon: 'success',
                    toast: true,
                    position: 'top-right',
                    timer: 5000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'swal2-toast-popup-mobile',
                        title: 'swal2-toast-title-mobile',
                        htmlContainer: 'swal2-toast-text-mobile',
                    },
                    background: '#28a745',
                    color: '#fff'
                });
            }

        }, 30000); // Autoguardado cada 30 segundos 

        // Verificar si debe mostrar el tutorial después de que todo esté cargado
        // setTimeout(() => {
        //     this.verificarSiDebeMostrarTutorial();
        // }, 2000);

        // Reposicionar toolbar en eventos de scroll y resize (solo cuando el editor esté listo)
        window.addEventListener('scroll', () => {
            if (window.editor) {
                this.repositionCKEditorToolbar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.editor) {
                setTimeout(() => {
                    this.repositionCKEditorToolbar();
                }, 100);
            }
        });

        // Mostrar el borde del editor después de que todo esté listo
        this.$nextTick(() => {
            setTimeout(() => {
                if (editor) {
                    editor.classList.add("editor-ready");
                }
            }, 100);
        });
        setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                document.body.classList.add('no-scroll');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('app-crear-articulo').classList.remove('hidden-contenido');
                document.getElementById('contenido').classList.remove('hidden-contenido');
                document.body.classList.remove('no-scroll');
            }, 800);
    },
    beforeDestroy() {
        document.getElementById('app-crear-articulo').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
    },
    methods: {
        initEditor() {
            const editor = document.getElementById("editor");
            if (editor) {
                let scrollTimeout = null;
                
                editor.addEventListener("input", function(e) {
                    editor.style.height = "auto";
                    const maxHeight = 500;
                    editor.style.height = `${Math.min(editor.scrollHeight, maxHeight)}px`;
                    
                    const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                    if (!isIOS) {
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(() => {
                            appCrearArticulo.ensureCursorVisible();
                        }, 100);
                    }
                });

                editor.addEventListener("keyup", (event) => {
                    const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                    if (!isIOS) {
                        if (event.key === "Enter" || event.key === " " || event.key.length === 1) {
                            clearTimeout(scrollTimeout);
                            scrollTimeout = setTimeout(() => {
                                appCrearArticulo.ensureCursorVisible();
                            }, 50);
                        }
                    }
                });
                
                editor.addEventListener("keydown", (event) => {
                    if (event.key === "Enter") {
                        const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                        if (!isIOS) {
                            setTimeout(() => {
                                appCrearArticulo.ensureCursorVisible();
                            }, 150);
                        }
                    }
                });
                
                editor.addEventListener("click", function() {
                    const isIOS = navigator.userAgent.match(/iPhone|iPad|iPod/i);
                    if (!isIOS) {
                        setTimeout(() => {
                            appCrearArticulo.ensureCursorVisible();
                        }, 100);
                    }
                });
                
                const repositionToolbar = () => {
                    if (
                        window.editor && 
                        window.editor.ui && 
                        window.editor.ui.view && 
                        window.editor.ui.view.element
                    ) {
                        try {
                            const balloonPanel = window.editor.ui.view.element.querySelector('.ck-balloon-panel');
                            if (balloonPanel) {
                                // Forzar un reflow del DOM para reposicionar
                                balloonPanel.style.display = 'none';
                                setTimeout(() => {
                                    balloonPanel.style.display = '';
                                }, 10);
                            }
                        } catch (error) {
                            // Silenciar errores de reposicionamiento
                            console.warn('Error al reposicionar toolbar interno:', error);
                        }
                    }
                };
                
                // Observar cambios en el contenedor para reposicionar el toolbar
                const observer = new MutationObserver(repositionToolbar);
                observer.observe(document.body, {
                    attributes: true,
                    attributeFilter: ['class'],
                    subtree: true
                });
            }
        },

        repositionCKEditorToolbar() {
            if (window.editor && window.editor.ui && window.editor.ui.view) {
                try {
                    // Intentar diferentes métodos de reposicionamiento
                    if (typeof window.editor.ui.view.updatePosition === 'function') {
                        window.editor.ui.view.updatePosition();
                    } else if (window.editor.ui.view.balloonPanel) {
                        window.editor.ui.view.balloonPanel.updatePosition();
                    } else if (window.editor.ui.view.element) {
                        // Forzar un reflow del DOM para reposicionar
                        const balloonPanel = window.editor.ui.view.element.querySelector('.ck-balloon-panel');
                        if (balloonPanel) {
                            balloonPanel.style.display = 'none';
                            setTimeout(() => {
                                balloonPanel.style.display = '';
                            }, 10);
                        }
                    }
                } catch (error) {
                    // Silenciar errores de reposicionamiento
                    console.warn('Error al reposicionar toolbar:', error);
                }
            }
        },
        handlePaste(event) {
            event.preventDefault(); // Evita el comportamiento predeterminado del navegador
    
            const clipboardData = (event.clipboardData || window.clipboardData);
            const plainText = clipboardData.getData('text/plain'); // Obtén solo texto plano
    
            // Insertar el texto limpio en la posición actual del cursor
            document.execCommand('insertText', false, plainText);
    
            // Aplicar estilo predeterminado
            const editor = event.target;
            setTimeout(() => {
                const paragraphs = editor.querySelectorAll('p');
                paragraphs.forEach(paragraph => {
                    paragraph.style.fontFamily = "'Roboto Serif', serif";
                });
            }, 0); // Espera a que el contenido se inserte
        },
        ensureCursorVisible() {
            if (navigator.userAgent.match(/iPhone|iPad|iPod/i)) return;
            
            const editor = document.getElementById("editor");
            if (!editor) return;
    
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0) return;
            
            try {
                const range = sel.getRangeAt(0);
                const rect = range.getBoundingClientRect();
                
                if (!rect || rect.height === 0) return;
                
                const isMobile = window.innerWidth <= 768;
                const viewportHeight = window.innerHeight;
                
                const topBuffer = isMobile ? 100 : 180;
                const bottomBuffer = isMobile ? 320 : 180;
                
                const cursorY = rect.top;
                const cursorHeight = rect.height;
                
                const minVisibleY = topBuffer;
                const maxVisibleY = viewportHeight - bottomBuffer;
                
                const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                
                if (isMobile) {
                    if (cursorY + cursorHeight > maxVisibleY) {
                        const scrollNeeded = (cursorY + cursorHeight) - maxVisibleY + 50;
                        const targetScroll = currentScroll + scrollNeeded;
                        
                        const docHeight = document.documentElement.scrollHeight;
                        const maxScroll = docHeight - viewportHeight;
                        const finalScroll = Math.max(0, Math.min(targetScroll, maxScroll));
                        
                        window.scrollTo({
                            top: finalScroll,
                            behavior: "smooth"
                        });
                    } else if (cursorY < minVisibleY) {
                        const scrollNeeded = minVisibleY - cursorY + 20;
                        const targetScroll = currentScroll - scrollNeeded;
                        
                        window.scrollTo({
                            top: Math.max(0, targetScroll),
                            behavior: "smooth"
                        });
                    }
                } else {
                    const editor = document.getElementById("editor");
                    const editorMarginBottom = window.getComputedStyle(editor).marginBottom;
                    const marginBottomValue = parseInt(editorMarginBottom) || 300;
                    
                    const cursorAbsoluteY = currentScroll + cursorY;
                    const centerPosition = viewportHeight * 0.50;
                    const targetScroll = cursorAbsoluteY - centerPosition;
                    
                    const docHeight = document.documentElement.scrollHeight;
                    const maxScroll = docHeight - viewportHeight;
                    const finalScroll = Math.max(0, Math.min(targetScroll, maxScroll));
                    
                    window.scrollTo({
                        top: finalScroll,
                        behavior: "smooth"
                    });
                }
            } catch (error) {
                console.warn('Error en ensureCursorVisible:', error);
            }
        },
        
        adjustScroll() {
            this.ensureCursorVisible();
        },
        generarListaHoras() {
            const horas = [];
            for (let h = 0; h < 24; h++) {
                const hora = String(h).padStart(2, '0') + ':00';
                horas.push(hora);
            }
            this.listaHoras = horas;
        },
        autoResize(event) {
            const textarea = event.target;
            textarea.style.height = 'auto'; 
            textarea.style.height = `${textarea.scrollHeight}px`; 

            const newRows = Math.floor(textarea.scrollHeight / 24); // Ajusta este número según el alto de tus filas
            this.textareaRows = newRows;
        },
        toggle(){
            this.menu_toggle=this.menu_toggle===0?1:0;
        },
        async cargarBorrador() {
            try {
                // Lógica para cargar un borrador existente
            } catch (error) {
                console.log("Error al cargar el borrador:", error);
            }
        },

        validarYProcesar(status) {
            let original = this.articulo.titulo;
            let encoded = new TextEncoder().encode(original);
            let decoded = new TextDecoder().decode(encoded);

            if (original !== decoded) {
                console.warn("El título contiene caracteres que podrían no guardarse correctamente.");
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>El título contiene caracteres que podrían no guardarse correctamente.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            if (this.articulo.titulo.trim().length < 2 && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>El título debe tener al menos 2 caracteres.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            if (this.articulo.descripcion.trim().length < 3 && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: '<p>La descripción debe tener al menos 3 caracteres.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            // Validar cuerpo del artículo
            const contenido = window.editor.getData();
            const longitud = window.editor.sourceElement.textContent.length;

            if ((!contenido || contenido.trim() === "" || longitud < 140) && status !== 0) {
                Swal.fire({
                    title: '<strong>Error:</strong>',
                    html: `<p>${!contenido ? "El cuerpo del blogui no puede estar vacío." : "El cuerpo debe contener al menos 140 caracteres"}</p>`,
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    timerProgressBar: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                    },
                    background: '#F1928D',
                    color: '#ffffff',
                    allowOutsideClick: false,
                });
                return false;
            }

            // Si las validaciones son exitosas, proceder según el estado
            if (status === 0) {
                this.guardarBlogSync(0); 
                window.location.href = 'mis-articulos?borradores=true'; 
            } else if (status === 1) {
                this.openExtraDataModal(1); 
            } else if (status === -1) {
                this.openModal();
                console.log("Abriendo modal de fecha/hora para programar el blogui"); 
            }

            return true;
        },

        // Método para validar y guardar artículo programado
        guardarBlog(status) {
            if (status === -1) {
                if (!this.strHora) {
                    Swal.fire({
                        title: '<strong>Error:</strong>',
                        html: '<p>Debes seleccionar una hora para poder programar el blogui.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                        background: '#F1928D',
                        color: '#ffffff',
                        allowOutsideClick: false,
                    });
                    return;
                }

                // Si no hay fecha, asignamos la fecha actual
                if (!this.strFecha) {
                    this.strFecha = new Date().toISOString().split('T')[0]; // Asignar la fecha actual en formato YYYY-MM-DD
                }

                // Si no hay fecha, asignamos la fecha actual
                if (!this.strFecha) {
                    const fechaActual = new Date();
                    const anio = fechaActual.getFullYear();
                    const mes = String(fechaActual.getMonth() + 1).padStart(2, '0');
                    const dia = String(fechaActual.getDate()).padStart(2, '0');
                    this.strFecha = `${anio}-${mes}-${dia}`;
                }

                // Almacenar la fecha de publicación
                this.fecha_publicacion = `${this.strFecha}T${this.strHora}`;
                console.log("Fecha de publicación establecida:", this.fecha_publicacion);

                // Cerrar el modal de fecha/hora
                this.disposeModal();

                if (this.extraDataProcessed) {
                    console.log("Datos adicionales ya procesados, guardando directamente");
                    this.guardarBlogSync(-1);
                } else {
                    console.log("Abriendo modal de datos adicionales");
                    this.openExtraDataModal(-1);
                }
            } else {
                this.guardarBlogSync(status);
            }
        },

        async guardarBlogSync(status) {
            // Solo verificar campos vacíos cuando no es autoguardado (status != 0)
            if (status !== 0 && (this.articulo.titulo === "" || this.articulo.descripcion === "" || window?.editor?.getData() === "")) {
                // Mostrar mensaje de error o manejar la validación
                console.log("Para publicar o programar se requieren todos los campos");
                return;
            }

            if(this.articulo.status === 1 || this.articulo.status === -1) return;
            
            if (this.articulo.color === null) {
                this.articulo.color = 2; 
            }
        
            if (status !== 0) {
                this.articulo.titulo = this.articulo.titulo === "" ? "Sin titulo" : this.articulo.titulo;
                this.articulo.descripcion = this.articulo.descripcion === "" ? "Sin descripción" : this.articulo.descripcion;
            }
            
            // Para autoguardado, actualizar contenido, tiempo, título y descripción
            const contenidoActual = window.editor.getData();
            const contenidoProcesado = this.asignar_ids_html(contenidoActual);
            const tiempoCalculado = this.calcularTiempo();
            
            // Obtener título y descripción de los campos del editor
            const tituloActual = document.getElementById('titulo-blogui-textArea')?.value || this.articulo.titulo || '';
            const descripcionActual = document.getElementById('descripcion-blogui-textArea')?.value || this.articulo.descripcion || '';
            
            // Actualizar el objeto artículo con los datos actuales
            this.articulo.contenido = contenidoProcesado;
            this.articulo.time = tiempoCalculado;
            this.articulo.status = status;
            
            // Para autoguardado, asegurar que todos los campos necesarios estén presentes
            if (status === 0) {
                this.articulo.titulo = tituloActual;
                this.articulo.descripcion = descripcionActual;
                // Asegurar que los campos del extra data estén presentes
                this.articulo.categoria = this.articulo.categoria || 1;
                this.articulo.tags = this.articulo.tags || '';
                this.articulo.is_suitable = this.articulo.is_suitable || false;
                this.articulo.is_IA = this.articulo.is_IA || false;
            }
        
            if (this.articulo.status != -1) {
                this.articulo.fecha_publicacion = null;
                this.articulo.anclado = null;
            } else {
                this.fecha_publicacion = `${this.strFecha}T${this.strHora}`;
                this.articulo.fecha_publicacion = new Date(this.fecha_publicacion);
                this.articulo.anclado = null;
            }
        
            try {
                // Inyectar contexto de grupo de lectura si aplica
                if (typeof window !== 'undefined' && window.ID_GRUPO_ACTUAL && Number(window.ID_GRUPO_ACTUAL) > 0) {
                    this.articulo.id_grupo = Number(window.ID_GRUPO_ACTUAL);
                }

                console.log('Datos a enviar al endpoint (crear-articulo):', JSON.stringify(this.articulo, null, 2));
                if (!this.editArticle) {
                    let response = await axios.post(`${global_apiserver}/public/blogui/articulo/`, this.articulo);
                    console.log(this.articulo);
                    if (response.data.response === "success") {
                        console.log("Artículo guardado.");
                        console.log("Respuesta del endpoint:", response.data);
                        this.articulo.id = response.data.data.id;
                        sessionStorage.setItem('ID_ARTICULO_RECIENTE', this.articulo.id);
                        this.editArticle = true;

                        if (this.invitacionesPendientes.length > 0) {
                            await this.enviarInvitacionesPendientes(this.articulo.id);
                        }
                        
                        // Registrar participación en challenge solo si se publica o programa (NO en borradores)
                        if ((this.articulo.status === 1 || this.articulo.status === -1) && this.articulo.challenge_selected && this.articulo.challenge_selected !== "") {
                            await this.registrarParticipacionChallenge(this.articulo.id, this.articulo.challenge_selected);
                        }

                        
                        
                        if (this.articulo.status === 1 || this.articulo.status === -1) {
                            this.isCreated = true;
                            sessionStorage.removeItem('ID_ARTICULO_RECIENTE');
                            if (typeof window !== 'undefined' && window.ID_GRUPO_ACTUAL && Number(window.ID_GRUPO_ACTUAL) > 0) {
                                const idGrupo = Number(window.ID_GRUPO_ACTUAL);
                                window.location.href = `./grupos-de-lectura?id=${idGrupo}`;
                            } else {
                                window.location.href = `mis-articulos?publicado=true&id=${this.articulo.id}`;
                            }
                            console.log('articulo creado exitosamente');
                        }
                    } else {
                        console.log("Error al guardar el artículo:", response);
                    }
                } else {
                    let response = await axios.put(`${global_apiserver}/public/blogui/articulo/?id=${this.articulo.id}`, this.articulo);
                    console.log(this.articulo);
                    if (response.data.response === "success") {
                        console.log("Respuesta del endpoint (PUT):", response.data);
                        
                        // Registrar participación en challenge solo si se publica o programa (NO en borradores)
                        if ((this.articulo.status === 1 || this.articulo.status === -1) && this.articulo.challenge_selected && this.articulo.challenge_selected !== "") {
                            await this.registrarParticipacionChallenge(this.articulo.id, this.articulo.challenge_selected);
                        }
                        
                        if (this.articulo.status === 1 || this.articulo.status === -1) {
                            this.isCreated = true;
                            sessionStorage.removeItem('ID_ARTICULO_RECIENTE');
                            if (typeof window !== 'undefined' && window.ID_GRUPO_ACTUAL && Number(window.ID_GRUPO_ACTUAL) > 0) {
                                const idGrupo = Number(window.ID_GRUPO_ACTUAL);
                                window.location.href = `./grupos-de-lectura?id=${idGrupo}`;
                            } else {
                                window.location.href = 'mis-articulos?publicado=true&id='+this.articulo.id;
                            }
                            
                            console.log('articulo creado exitosamente');
                        }
                    } else {
                        console.log(response.data.response);
                    }
                }
            } catch (error) {
                console.log("Error al guardar el artículo:", error);
            }
        },

        guardarBorradorAutomatico(event) {
            if (!this.isCreated) {
                this.validarYProcesar(0); 
            }
        },      
        
        openExtraDataModal(status) {
            this.showExtraDataModal = true;
            this.extraDataStatus = status;
            
            // Asegurar que el challenge esté en el artículo antes de enviarlo
            // Verificar primero sessionStorage, luego URL, luego el artículo
            let challengeId = sessionStorage.getItem('pending_challenge_id');
            if (!challengeId) {
                const urlParams = new URLSearchParams(window.location.search);
                challengeId = urlParams.get('challenge_id');
                if (challengeId) {
                    sessionStorage.setItem('pending_challenge_id', challengeId);
                }
            }
            
            if (challengeId && (!this.articulo.challenge_selected || !this.articulo.id_challenge)) {
                this.articulo.challenge_selected = challengeId;
                this.articulo.id_challenge = parseInt(challengeId);
                console.log('✅ Challenge restaurado desde sessionStorage/URL:', challengeId);
            }
            
            const articleCopy = Object.assign({}, this.articulo);
            console.log('📝 Artículo enviado al modal:', {
                challenge_selected: articleCopy.challenge_selected,
                id_challenge: articleCopy.id_challenge,
                pending_challenge: sessionStorage.getItem('pending_challenge_id'),
                articulo_original: {
                    challenge_selected: this.articulo.challenge_selected,
                    id_challenge: this.articulo.id_challenge
                }
            });
            this.$root.$emit('showExtraDataModal', {status, article: articleCopy});
        },

        callBackExtraData(data) {
            console.log("callBackExtraData ejecutado con:", data);
            console.log("Estado actual del artículo antes de actualizar:", JSON.stringify(this.articulo, null, 2));
            
            // Determinar si estamos recibiendo el formato antiguo o nuevo
            if (typeof data === 'object' && data !== null && 'is_IA' in data) {
                // Formato nuevo con datos extra
                const { is_IA, is_suitable, category_selected, color_selected, tags, challenge_selected, privacidad, extraData } = data;
                
                // Actualizar los datos del artículo
                if (category_selected !== undefined && category_selected !== null) {
                    this.articulo.categoria = parseInt(category_selected);
                }
                if (color_selected !== undefined && color_selected !== null) {
                    this.articulo.color = parseInt(color_selected);
                }
                this.articulo.is_IA = is_IA ? 1 : 0;
                this.articulo.is_suitable = is_suitable ? 1 : 0;
                this.articulo.tags = tags || "";
                this.articulo.challenge_selected = challenge_selected || "";
                this.articulo.privacidad = privacidad !== undefined ? parseInt(privacidad) : 0;
                
                console.log("Estado del artículo después de actualizar:", JSON.stringify(this.articulo, null, 2));
                
                // Cerrar el modal de datos extra
                this.$root.$emit('cancelExtraDataModal');
                this.showExtraDataModal = false;
                
                // IMPORTANTE: Aquí es donde rompemos el ciclo
                // Si extraData.status es -1 y YA tenemos fecha_publicacion, ejecutamos directamente guardarBlogSync
                if (extraData && extraData.status === -1 && this.fecha_publicacion) {
                    console.log("Programando con fecha existente:", this.fecha_publicacion);
                    this.guardarBlogSync(-1);
                } 
                // Si no tenemos fecha_publicacion o el status es diferente, seguimos el flujo normal
                else if (extraData && extraData.status) {
                    if (extraData.status === -1) {
                        // Mostrar modal de fecha/hora
                        console.log("Abriendo modal de fecha/hora");
                        this.showModal = true;
                    } else {
                        // Para otros estados, guardar directamente
                        console.log("Guardando con estado:", extraData.status);
                        this.guardarBlogSync(extraData.status);
                    }
                }
            } 
            else {
                // Formato antiguo (valor booleano o numérico directo)
                const status = data;
                
                // Cerrar el modal de datos extra
                this.showExtraDataModal = false;
                
                if (status) {
                    const finalStatus = this.extraDataStatus;
                    console.log("Guardando con estado final:", finalStatus);
                    this.guardarBlogSync(finalStatus);
                }
            }
        },




        openModal() {
            if (this.articulo.titulo.trim().length < 2) {
                alert("El título debe tener al menos 2 caracteres.");
                return;
            }
            if (this.articulo.descripcion.trim().length < 3) {
                alert("La descripción debe tener al menos 3 caracteres.");
                return;
            }
            this.showModal = true;
            
        },
        disposeModal(){
            this.showModal=false;
        },
        calcularTiempo(){
            let d =window.editor.getData(); // contenido html en texto plano -> <p>este es contenido.</p>
            time =(d.split(/<[^>]*>|\s/g)); // se realiza un split a la cadena -> ['','este','es','contenido','']
            
            return (time.length-2)/180; // se obtiene el valor (5-2)/180= (3) /180 = 0.16 -> 0.16 min en leer el contenido
        },
        asignar_ids_html(htmlString) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlString, "text/html");
        
            const etiquetas = doc.querySelectorAll("p, h1, h2, h3, h4, h5, h6, ol, ul, figure");
            let contador = 1;
        
            etiquetas.forEach((etiqueta) => {
                if (!etiqueta.id) {
                    etiqueta.id = `marca_${contador}`;
                    contador++;
                }
            });
            return doc.body.innerHTML;
        },

        /* ================== MENCIONES /BLOGUI ================== */
        wireBloguiMentions(editor, editorName){
            const editable = editor.ui.view.editable.element;
            editable.addEventListener('keydown', (e)=>{
                if(!this.mentionBox.visible) return;

                if(e.key === 'ArrowDown'){
                    e.preventDefault();
                    if(this.mentionBox.items.length){
                        this.mentionBox.index = (this.mentionBox.index + 1) % this.mentionBox.items.length;
                        this.renderMentionBox();
                    }
                }else if(e.key === 'ArrowUp'){
                    e.preventDefault();
                    if(this.mentionBox.items.length){
                        this.mentionBox.index = (this.mentionBox.index - 1 + this.mentionBox.items.length) % this.mentionBox.items.length;
                        this.renderMentionBox();
                    }
                }else if(e.key === 'Enter'){
                    if(this.mentionBox.items.length){
                        e.preventDefault();
                        if(this.mentionBox.type === 'user'){
                            this.applyUserMention(this.mentionBox.items[this.mentionBox.index], editor, editorName);
                        } else {
                            this.applyBloguiMention(this.mentionBox.items[this.mentionBox.index], editor, editorName);
                        }
                    }
                }else if(e.key === 'Escape'){
                    this.closeMentionBox();
                }
            });
            editor.model.document.on('change:data', ()=>{
                this.onEditorTypingForMention(editor, editorName);
            });
            editor.editing.view.document.on('change:isFocused', (evt, name, isFocused)=>{
                if(!isFocused) this.closeMentionBox();
            });
        },
        applyUserMention(item, editor, editorName) {
            const toDeleteLength = ('@' + (this.mentionBox.query || '')).length;
            
            editor.model.change(writer => {
                const selection = editor.model.document.selection;
                const pos = selection.getFirstPosition();
                const start = pos.getShiftedBy(-toDeleteLength);
                const range = editor.model.createRange(start, pos);
                writer.remove(range);
            });

            let newPathname = window.location.pathname.replace("crear-articulo", "perfil");
            const URL = `${newPathname}?id=${item.ID}&mention=user`;

            const html = `
                <a class="blogui-mention"
                href="${URL}"
                contenteditable="false"
                data-mention="user"
                data-id-user="${item.ID}"
                style="color:#F1928D; text-decoration:none; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
                <span class="blogui-mention-text-inline">@${this.escapeHtml(item.USUARIO)}</span>
                </a>&nbsp;
            `;

            const viewFragment  = editor.data.processor.toView(html);
            const modelFragment = editor.data.toModel(viewFragment);
            editor.model.insertContent(modelFragment);

            this.closeMentionBox();
            this.mentionBox.visible = false;
            this.mentionBox.query = '';
            this.mentionBox.items = [];
            this.mentionBox.type = null;
            this.mentionBox.anchorRect = null;
            this._mentionJustInserted = true;

            // Refrescar foco en el editor
            this.$nextTick(() => {
                editor.editing.view.focus();
            });
            // Reiniciar bloqueo de detección tras breve pausa
            setTimeout(() => {
                this._mentionJustInserted = false;
            }, 250);
            // Actualizar el contenido del artículo
            try {
                const dataHtml = editor.getData();
                this.articulo.contenido = dataHtml;
            } catch (e) {
                console.error('Error al actualizar contenido tras mención:', e);
            }
        },
        onEditorTypingForMention(editor, editorName, event) {
            // Si el evento existe y es Enter o Shift+Enter, cancelar detección
            if (event && event.data && event.data.domEvent) {
                const keyEvent = event.data.domEvent;
                if (keyEvent.key === 'Enter' || (keyEvent.key === 'Enter' && keyEvent.shiftKey)) {
                    this.closeMentionBox();
                    return;
                }
            }
            // Ignorar si se acaba de insertar una mención
            if (this._mentionJustInserted) {
                const html = editor.getData() || "";
                const text = this.stripHtml(html);
                const lastChar = text.slice(-1);

                // Si el usuario escribe algo que no sea letra o símbolo de mención, desbloquea
                if (/\s|,|\.|\!|\?|;|:/.test(lastChar)) {
                    this._mentionJustInserted = false;
                } else {
                    // Solo bloquear si justo acaba de insertar y no ha pasado nada de tiempo
                    return;
                }
            }
            const html = editor.getData() || "";
            const text = this.stripHtml(html);

            // Detectar menciones de artículos (/)
            const matchArticle = text.match(/(?:^|\s)\/([^\s\n<>{}\[\]\(\)]*)$/u);

            // Detectar menciones de usuarios (@)
            const matchUser = text.match(/(?:^|\s)@([^\s\n<>{}\[\]\(\)]*)$/u);

            // Si se detecta "/"
            if (matchArticle) {
                const query = matchArticle[1] || "";
                this.mentionBox.query = query;
                this.mentionBox.type = 'article';
                this.mentionBox.editorName = editorName;

                const editableEl = editor.ui?.view?.editable?.element;
                if (editableEl) this.mentionBox.anchorRect = editableEl.getBoundingClientRect();

                try {
                    const view = editor.editing.view;
                    let domRange;
                    view.change(() => {
                        const viewRange = view.document.selection.getFirstRange();
                        if (viewRange) {
                            domRange = editor.editing.view.domConverter.viewRangeToDom(viewRange);
                        }
                    });

                    if (domRange) {
                        const r = domRange.getClientRects()[0] || domRange.getBoundingClientRect();
                        this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                    } else {
                        const r = this.mentionBox.anchorRect;
                        if (r) this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                    }
                } catch(e) {
                    const r = this.mentionBox.anchorRect;
                    if (r) this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                }
                this.fetchBloguiSuggestionsDebounced(query);
                return;
            }

            // Si se detecta "@"
            if (matchUser) {
                const query = matchUser[1] || "";
                this.mentionBox.query = query;
                this.mentionBox.type = 'user';
                this.mentionBox.editorName = editorName;

                const editableEl = editor.ui?.view?.editable?.element;
                if (editableEl) this.mentionBox.anchorRect = editableEl.getBoundingClientRect();

                try {
                    const view = editor.editing.view;
                    let domRange;
                    view.change(() => {
                        const viewRange = view.document.selection.getFirstRange();
                        if (viewRange) {
                            domRange = editor.editing.view.domConverter.viewRangeToDom(viewRange);
                        }
                    });

                    if (domRange) {
                        const r = domRange.getClientRects()[0] || domRange.getBoundingClientRect();
                        this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                    } else {
                        const r = this.mentionBox.anchorRect;
                        if (r) this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                    }
                } catch(e) {
                    const r = this.mentionBox.anchorRect;
                    if (r) this.mentionBox.anchorXY = { x: r.left, y: r.bottom };
                }
                this.fetchUserSuggestionsDebounced(query);
                return;
            }

            // Si no hay match, cerrar la caja
            clearTimeout(this._debounceMentionTimer);
            this.closeMentionBox();
        },
        fetchUserSuggestionsDebounced(query){
            clearTimeout(this._debounceMentionTimer);
            this._debounceMentionTimer = setTimeout(async ()=>{
                try{
                    let endpoint, params;

                    console.log('🔍 Buscando usuarios, query:', query); // ← LOG TEMPORAL
                    console.log('🔍 Usuario actual:', this.articulo.author); // ← LOG TEMPORAL

                    if ((this.articulo.author && query === "") || (this.articulo.author && !query)) {
                        // Solo "@" → mostrar usuarios seguidos
                        endpoint = `${global_apiserver}/public/blogui/buscar-usuarios-seguidos-mencion`;
                        params   = { 
                            q: "", 
                            id_usuario: this.articulo.author 
                        };
                        console.log('📡 Endpoint usuarios seguidos:', endpoint, params); // ← LOG TEMPORAL
                    } else {
                        // Hay texto → buscar en todos los usuarios
                        endpoint = `${global_apiserver}/public/blogui/buscar-usuarios-mencion`;
                        params   = { 
                            q: query,
                            usuario_actual: this.articulo.author
                        };
                    }

                    const { data } = await axios.get(endpoint, { params });
                    
                    if(data.response === 'success'){
                        const arr = Array.isArray(data.data) ? data.data : [];
        
                        this.mentionBox.items = arr
                            .filter(r => r && r.USUARIO && String(r.USUARIO).trim() !== "")
                            .map(r => {
                                console.log('tiene foto?', + r.FOTO); // ← LOG TEMPORAL
                                const photo = r.FOTO
                                ? `${global_reposerver}/public/${r.FOTO}`
                                : './assets/images/perfil.png';
        
                                return {
                                    ...r,
                                    FOTO: photo
                                };
                            })
                            .filter(x => x.ID);
                        this.mentionBox.index = 0;
                        if(this.mentionBox.items.length){
                            this.openMentionBox();
                        }else{
                            this.closeMentionBox();
                        }
                    }else{
                        console.log('❌ Error en respuesta:', data); // ← LOG TEMPORAL
                        this.closeMentionBox();
                    }
                }catch(err){
                    console.error('Error en fetchUserSuggestionsDebounced:', err);
                    this.closeMentionBox();
                }
            }, 180);
        },
        stripHtml(html){
            const div = document.createElement('div');
            div.innerHTML = html;
            return (div.textContent || div.innerText || "").replace(/\u00A0/g, ' ');
        },
        fetchBloguiSuggestionsDebounced(query){
            clearTimeout(this._debounceMentionTimer);
            this._debounceMentionTimer = setTimeout(async ()=>{
                try{
                    let endpoint, params;
                    
                    // NUEVO: Si no hay query (solo "/"), buscar mis bloguis
                    if (!query || query.trim() === '') {
                        endpoint = `${global_apiserver}/public/blogui/buscar-mis-blogui-mencion`;
                        params = { 
                            id_usuario: this.articulo.author 
                        };
                    } else {
                        // Si hay query, buscar en todos los bloguis
                        endpoint = `${global_apiserver}/public/blogui/buscar-blogui-mencion`;
                        params = { 
                            q: query,
                            usuario_actual: this.articulo.author
                        };
                    }
        
                    const { data } = await axios.get(endpoint, { params });
                    
                    if(data.response === 'success'){
                        const arr = Array.isArray(data.data) ? data.data : [];
        
                        this.mentionBox.items = arr
                            .filter(r => r && r.TITULO && String(r.TITULO).trim() !== "")
                            .map(r => {
                                const photo = r.AUTHOR_PHOTO
                                ? `${global_reposerver}/public/${r.AUTHOR_PHOTO}`
                                : './assets/images/perfil_cuadrado.svg';
        
                                return {
                                    ...r,
                                    AUTHOR_PHOTO: photo
                                };
                            })
                            .filter(x => x.ID);
                            
                        this.mentionBox.index = 0;
                        if(this.mentionBox.items.length){
                            this.openMentionBox();
                        }else{
                            this.closeMentionBox();
                        }
                    }else{
                        this.closeMentionBox();
                    }
                }catch(err){
                    console.error('buscar-blogui-mencion error:', err);
                    this.closeMentionBox();
                }
            }, 180);
        },
        openMentionBox(){
            this.mentionBox.visible = true;
            this.renderMentionBox();
            if(!this._outsideMentionClickListener){
                this._outsideMentionClickListener = (e)=>{
                    const el = document.querySelector('.blogui-mention-box');
                    if(!el) return;
                    if(!el.contains(e.target)) this.closeMentionBox();
                };
                document.addEventListener('mousedown', this._outsideMentionClickListener);
            }
        },
        closeMentionBox(){
            this.mentionBox.visible = false;
            this.mentionBox.items = [];
            this.mentionBox.index = 0;
            this.mentionBox.type = 'article';
            const box = document.querySelector('.blogui-mention-box');
            if(box && box.parentNode) box.parentNode.removeChild(box);
            if(this._outsideMentionClickListener){
                document.removeEventListener('mousedown', this._outsideMentionClickListener);
                this._outsideMentionClickListener = null;
            }
        },
        renderMentionBox() {
            if (!this.mentionBox.visible || !this.mentionBox.anchorRect) return;

            let box = document.querySelector('.blogui-mention-box');
            if (!box) {
                box = document.createElement('div');
                box.className = 'blogui-mention-box';
                document.body.appendChild(box);
            }

            const r = this.mentionBox.anchorRect;
            box.style.left   = `${Math.round(r.left)}px`;
            box.style.top    = `${Math.round(r.bottom + 8)}px`;
            box.style.width  = `${Math.min(520, Math.max(280, r.width))}px`;
            box.style.zIndex = '999999';
            box.innerHTML = '';

            const items = this.mentionBox.items || [];
            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'blogui-mention-item';
                empty.textContent = 'Sin resultados…';
                box.appendChild(empty);
                return;
            }

            items.forEach((item, idx) => {
                const row = document.createElement('div');
                row.className = `blogui-mention-item ${idx === this.mentionBox.index ? 'active' : ''}`;
                row.dataset.idx = String(idx);

                if (this.mentionBox.type === 'user') {
                    // =============== Mención de usuario ==================
                    const avatar = document.createElement('div');
                    avatar.className = 'blogui-mention-avatar';
                    const img = document.createElement('img');
                    img.src = item.FOTO || './assets/images/perfil_cuadrado.svg';
                    img.alt = item.USUARIO || item.NOMBRE || 'usuario';
                    avatar.appendChild(img);

                    const meta = document.createElement('div');
                    meta.className = 'blogui-mention-meta';

                    if (item.NOMBRE) {
                        const nameEl = document.createElement('span');
                        nameEl.className = 'blogui-mention-name';
                        nameEl.textContent = item.NOMBRE;
                        meta.appendChild(nameEl);
                    }

                    const line2 = document.createElement('div');
                    line2.className = 'blogui-mention-byline'; 

                    if (item.USUARIO) {
                        const user = document.createElement('span');
                        user.className = 'blogui-mention-user';
                        user.textContent = `@${item.USUARIO}`;
                        line2.appendChild(user);
                    }

                    if (line2.childNodes.length > 0) meta.appendChild(line2);

                    // Solo renderiza followers si existe la variable y tiene contenido
                    if (typeof followers !== 'undefined' && followers) {
                        meta.appendChild(followers);
                    }

                    if (avatar && avatar.childNodes.length > 0) row.appendChild(avatar);
                    if (meta && meta.childNodes.length > 0) row.appendChild(meta);

                    if (item.ID) {
                        const idHidden = document.createElement('div');
                        idHidden.className = 'blogui-mention-id';
                        idHidden.textContent = `/${item.ID}`;
                        row.appendChild(idHidden);
                    }

                    row.addEventListener('mousedown', (e) => {
                        try {
                            e.stopPropagation();
                            const idxPicked = Number(e.currentTarget.dataset.idx);
                            const picked = this.mentionBox.items[idxPicked];
                            if (!picked) return;
                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;
                            if (typeof this.applyUserMention === 'function') {
                                this.applyUserMention(picked, ed, name);
                            }
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        } catch (err) {
                            console.error('mention pick error:', err);
                        }
                    });

                } else {
                    // =============== Mención de artículo ==================
                    const avatar = document.createElement('div');
                    avatar.className = 'blogui-mention-avatar';
                    const img = document.createElement('img');
                    img.src = item.AUTHOR_PHOTO || './assets/images/perfil_cuadrado.svg';
                    img.alt = item.AUTHOR_USER || item.AUTHOR_NAME || 'autor';
                    avatar.appendChild(img);

                    const title = document.createElement('div');
                    title.className = 'blogui-mention-title';
                    if (item.TITULO) title.textContent = item.TITULO;

                    if (item.DESCRIPCION) {
                        const descripcion = document.createElement('div');
                        descripcion.className = 'blogui-mention-descripcion';
                        descripcion.textContent = item.DESCRIPCION;
                        title.appendChild(descripcion);
                    }

                    const meta = document.createElement('div');
                    meta.className = 'blogui-mention-meta';

                    if (item.AUTHOR_NAME) {
                        const nameEl = document.createElement('span');
                        nameEl.className = 'blogui-mention-name';
                        nameEl.textContent = item.AUTHOR_NAME;

                        const hasBadge = Number(item.AUTHOR_BADGE ?? item.INSIGNIA ?? 0) === 2;
                        if (hasBadge) {
                            const badge = document.createElement('img');
                            badge.src = './assets/images/insignia.svg';
                            badge.alt = 'Insignia';
                            badge.style.cssText = 'height:14px; vertical-align:middle; margin-left:4px;';
                            nameEl.appendChild(badge);
                        }

                        meta.appendChild(nameEl);
                    }

                    const line2 = document.createElement('div');
                    line2.className = 'blogui-mention-byline'; 

                    if (item.AUTHOR_USER) {
                        const user = document.createElement('span');
                        user.className = 'blogui-mention-user';
                        user.textContent = `@${item.AUTHOR_USER}`;
                        line2.appendChild(user);
                    }

                    if (item.FOLLOWERS && Number(item.FOLLOWERS) > 0) {
                        const followers = document.createElement('span');
                        followers.className = 'blogui-mention-followers';
                        followers.innerHTML = `
                            <svg width="12" height="12" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 2px;">
                                <path fill="currentColor" d="M12 12a4 4 0 1 0-0.001-8.001A4 4 0 0 0 12 12zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="followers-number">${item.FOLLOWERS}</span>
                        `;
                        line2.appendChild(followers);
                    }

                    if (line2.childNodes.length > 0) meta.appendChild(line2);

                    if (avatar && avatar.childNodes.length > 0) row.appendChild(avatar);
                    if (title && title.childNodes.length > 0) row.appendChild(title);
                    if (meta && meta.childNodes.length > 0) row.appendChild(meta);

                    if (item.ID) {
                        const idHidden = document.createElement('div');
                        idHidden.className = 'blogui-mention-id';
                        idHidden.textContent = `/${item.ID}`;
                        row.appendChild(idHidden);
                    }

                    row.addEventListener('mousedown', (e) => {
                        try {
                            e.stopPropagation();
                            const idxPicked = Number(e.currentTarget.dataset.idx);
                            const picked = this.mentionBox.items[idxPicked];
                            if (!picked) return;
                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;
                            if (typeof this.applyBloguiMention === 'function') {
                                this.applyBloguiMention(picked, ed, name);
                            }
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        } catch (err) {
                            console.error('mention pick error:', err);
                        }
                    });
                }

                // Solo agregar la fila si tiene contenido
                if (row.childNodes.length > 0) box.appendChild(row);
            });
        },
        applyBloguiMention(item, editor, editorName){
            const toDeleteLength = ('/' + (this.mentionBox.query || '')).length;
            editor.model.change( writer => {
                const selection = editor.model.document.selection;
                const pos = selection.getFirstPosition();
                const start = pos.getShiftedBy(-toDeleteLength); 
                const range = editor.model.createRange(start, pos);
                writer.remove(range);
            });

            const safeTitle = this.escapeHtml(item.TITULO);
            let newPathname = window.location.pathname.replace("crear-articulo","articulo");
            const URL = `${newPathname}?id=${item.ID}&edit=false&mention=article`;

            
            const hasBadge = Number(item.AUTHOR_BADGE ?? item.INSIGNIA ?? 0) === 2;
            const badgeHtml = hasBadge
                ? `<img src="./assets/images/insignia.svg" alt="Insignia"
                        style="height:14px; vertical-align:middle; margin-left:4px;">`
                : '';

            const html = `
                <a class="blogui-mention"
                    href="${URL}"
                    contenteditable="false"
                    data-mention="article"
                    data-id-article="${item.ID}"
                    style="color:#F1928D; text-decoration:none; font-weight:700;
                            display:inline-flex; align-items:center; gap:6px;">
                    <span class="blogui-mention-text-inline">${safeTitle}</span>${badgeHtml}
                </a>&nbsp;
            `;

            const viewFragment  = editor.data.processor.toView(html);
            const modelFragment = editor.data.toModel(viewFragment);
            editor.model.insertContent(modelFragment);

            this.closeMentionBox();
            this._mentionJustInserted = true;

            this.$nextTick(() => {
                editor.editing.view.focus();
            });
            // Reiniciar bloqueo de detección tras breve pausa
            setTimeout(() => {
                this._mentionJustInserted = false;
            }, 250);

            try {
                const dataHtml = editor.getData();
                this.articulo.contenido = dataHtml;
                console.log(dataHtml)
            } catch(e) {}
        },
        escapeHtml(str){
            return (str || '').replace(/[&<>"']/g, s => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[s]));
        },

        revisarOrtografia() {
            // Ejecutar revisión ortográfica usando el corrector integrado
            if (window.spellChecker && window.spellChecker.reviewAll) {
                window.spellChecker.reviewAll();
            } else {
                Swal.fire({
                    title: 'Corrector no disponible',
                    text: 'El corrector ortográfico aún se está cargando. Intenta en unos segundos.',
                    icon: 'info',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        },

        // Cargar challenges del usuario
        loadUserChallenges: async function() {
            try {
                const userId = this.getUsuario();
                if (!userId) return;

                const response = await axios.get(`${global_apiserver}/public/blogui/challenges_inscripciones_usuario/?id_usuario=${userId}`);
                
                if (response.data.response === "success") {
                    const challengeIds = response.data.data.ids || [];
                    
                    // Si no hay challenges, salir
                    if (!challengeIds.length) {
                        this.userChallenges = [];
                        return;
                    }
                    
                    // Obtener detalles de cada challenge
                    const challengesPromises = challengeIds.map(async (challengeId) => {
                        const detailResponse = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${challengeId}`);
                        return detailResponse.data.response === "success" ? detailResponse.data.data : null;
                    });
                    
                    const challenges = await Promise.all(challengesPromises);
                    this.userChallenges = challenges.filter(challenge => challenge !== null && challenge.ESTADO === 'activo');
                }
            } catch (error) {
                console.error("Error al cargar challenges del usuario:", error);
            }
        },

        // Obtener ID del usuario
        getUsuario: function() {
            return window.BLOGUI_USER_ID || localStorage.getItem('BLOGUI_USER_ID');
        },

        // Ocultar sección de challenges
        hideChallengesSection: function() {
            this.challengesSectionHidden = true;
        },
        
        // Registrar participación en challenge
        async registrarParticipacionChallenge(id_articulo, id_challenge) {
            try {
                const response = await axios.post(`${global_apiserver}/public/blogui/challenge_publicacion_insert/`, {
                    ID_BLOGUI: id_articulo,
                    ID_CHALLENGE: id_challenge
                });
                
                if (response.data.response === "success") {
                    console.log("Artículo insertado en challenge exitosamente:", response.data.data.challenge_titulo);
                } else {
                    console.error("Error al insertar artículo en challenge:", response.data.message);
                }
            } catch (error) {
                console.error("Error al insertar artículo en challenge:", error);
            }
        },

        async enviarInvitacionesPendientes(id_articulo) {
            if (this.invitacionesPendientes.length === 0) {
                return;
            }
            
            console.log(`📧 Enviando ${this.invitacionesPendientes.length} invitaciones pendientes...`);

            for (const usuario of this.invitacionesPendientes) {
                try {
                    const payload = {
                        id_articulo: id_articulo,
                        id_usuario: usuario.ID,
                        usuario_actual: this.articulo.author
                    };

                    const response = await axios.post(`${global_apiserver}/public/blogui/articulo/invitar`, payload);

                    if (response.data.response === 'success') {
                        console.log(`✓ Invitación enviada a ${usuario.NOMBRE}`);
                    }
                } catch (error) {
                    console.error(`Error al enviar invitación a ${usuario.NOMBRE}:`, error);
                }
            }

            this.invitacionesPendientes = [];
            this.$root.$emit('invitacionesEnviadas');
        },
        /*openExtraDataModal(status){
            this.$root.$emit('showExtraDataModal',{status})
        },*/
        /*callBackExtraData({ is_IA, is_suitable, category_selected, color_selected, extraData }) {
            if (extraData.status === 1 || extraData.status === -1) {
                const titulo = this.articulo.titulo.trim();
                const descripcion = this.articulo.descripcion.trim();
                const contenidoEditor = (window.editor && typeof window.editor.getData === 'function')
                                         ? window.editor.getData().replace(/<p>(\s| )*<\/p>/gi, '').trim()
                                         : (this.articulo.contenido || '').replace(/<p>(\s| )*<\/p>/gi, '').trim();
        
                const showErrorToast = (message) => {
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${message}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 4000,
                        customClass: {
                            popup: 'swal2-toast1',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                        },
                    });
                    this.$root.$emit('cancelExtraDataModal');
                };
        
                if (!titulo || titulo.length < 2) {
                    showErrorToast('El título debe tener al menos 2 caracteres.');
                    return;
                }
                if (!descripcion || descripcion.length < 3) {
                    showErrorToast('La descripción debe tener al menos 3 caracteres.');
                    return;
                }
                if (!contenidoEditor) {
                    showErrorToast('El contenido del artículo no puede estar vacío.');
                    return;
                }
            }
        
            this.articulo.categoria = parseInt(category_selected);
            this.articulo.color = parseInt(color_selected);
            this.articulo.is_IA = is_IA ? 1 : 0;
            this.articulo.is_suitable = is_suitable ? 1 : 0;
        
            this.$root.$emit('cancelExtraDataModal');
        
            if (extraData.status === -1) {
                this.openModal();
            } else {
                this.guardarBlogSync(extraData.status);
            }
        },*/
    iniciarTutorial() {
            return;
            if (!window.driver || !window.driver.js) {
                setTimeout(() => {
                    this.iniciarTutorial();
                }, 500);
                return;
            }
        window.scrollTo({ top: 0, behavior: 'instant' });
        const isMobile = window.innerWidth <= 884;
        const targetSelector = isMobile ? '.dropMenu' : '.header-icons-mobile';
        const popoverTitle = 'Personaliza tu texto';
        const popoverDesc = isMobile 
            ? 'Desde aquí puedes cambiar el tamaño de fuente, la familia tipográfica y la alineación del texto (izquierda, centro, justificado) para darle estilo a tus publicaciones.'
            : 'Desde aquí puedes cambiar el tamaño de fuente, la familia tipográfica y la alineación del texto (izquierda, centro, justificado) para darle estilo a tus publicaciones.';
        const driver = window.driver.js.driver;
        const stepsList = [
            { 
                popover: { 
                    title: '¡Bienvenido al editor!', 
                    description: 'Aprende a usar todas las herramientas para crear publicaciones increíbles.', 
                    side: 'center', 
                    align: 'center' 
                } 
            },
            { 
                element: '.contText', 
                popover: { 
                    title: 'Tu espacio de escritura', 
                    description: 'Aquí encontrarás tres secciones: el título, una breve descripción y el contenido principal de tu artículo. Empieza a escribir donde quieras.', 
                    side: 'top', 
                    align: 'center' 
                } 
            },
            { 
                element: '#publicar', 
                popover: { 
                    title: 'Publica tu contenido', 
                    description: 'Cuando estés listo, este botón publicará tu artículo inmediatamente para que todos puedan verlo.', 
                    side: 'top', 
                    align: 'end',
                    offset: 10
                } 
            },
            { 
                element: '.editor-buttons button:nth-of-type(3)', 
                popover: { 
                    title: 'Programa tus publicaciones', 
                    description: '¿No es el momento adecuado? Programa tu artículo para que se publique automáticamente en la fecha y hora que elijas.', 
                    side: 'top', 
                    align: 'start',
                    offset: 10
                } 
            },
            { 
                element: '.editor-buttons button:first-of-type', 
                popover: { 
                    title: 'Guarda como borrador', 
                    description: 'Guarda tu trabajo sin publicarlo. Podrás continuar editando más tarde desde tus borradores guardados.', 
                    side: 'top', 
                    align: 'end',
                    offset: 10
                } 
            },
            { 
                element: '.editor-buttons button:last-of-type', 
                popover: { 
                    title: 'Revisión de ortografía', 
                    description: 'Antes de publicar, usa esta herramienta para revisar y corregir errores ortográficos y gramaticales en tu texto.', 
                    side: 'top', 
                    align: 'center' 
                } 
            },
            { 
                element: targetSelector, 
                stagePadding: -15,
                stageMargin: 0 ,
                popover: { 
                    title: popoverTitle, 
                    description: popoverDesc, 
                    side: 'bottom', 
                    align: 'end',
                    offset: 20
                } 
            },
            { 
                popover: { 
                    title: 'Autoguardado automático', 
                    description: '¡No te preocupes por perder tu trabajo! El editor guarda automáticamente tu progreso cada 30 segundos. Puedes cerrar y volver más tarde sin perder nada.', 
                    side: 'center', 
                    align: 'center' 
                } 
            }
        ];

        const driverObj = driver({
            showProgress: true,
            animate: true,
            allowClose: true,
                overlayClickable: false,
            overlayColor: 'rgba(0, 0, 0, 0.95)',
            stagePadding: 0,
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
                            
                            const isMobile = window.innerWidth <= 480;
                            const currentStepIndex = driverObj.getActiveIndex();
                            
                            if (isMobile) {
                                setTimeout(() => {
                                    const rect = popoverEl.getBoundingClientRect();
                                    const windowWidth = window.innerWidth;
                                    const windowHeight = window.innerHeight;
                                    const padding = 15;
                                    
                                    let left = parseFloat(popoverEl.style.left) || rect.left;
                                    let top = parseFloat(popoverEl.style.top) || rect.top;
                                    let needsAdjustment = false;
                                    
                                    if (currentStepIndex === 2) {
                                        left = Math.max(padding, Math.min(windowWidth - rect.width - padding, windowWidth / 2 - rect.width / 2));
                                        needsAdjustment = true;
                                    } else if (currentStepIndex === 3) {
                                        left = padding;
                                        needsAdjustment = true;
                                    } else if (currentStepIndex === 4) {
                                        left = windowWidth - rect.width - padding;
                                        needsAdjustment = true;
                                    } else if (currentStepIndex === 6) {
                                        const configIconsElement = document.querySelector('#nav-right .configIcons');
                                        if (configIconsElement) {
                                            const elementRect = configIconsElement.getBoundingClientRect();
                                            top = elementRect.bottom + 20;
                                            left = Math.max(padding, Math.min(windowWidth - rect.width - padding, elementRect.right - rect.width));
                                            needsAdjustment = true;
                                        }
                                    } else if (currentStepIndex === 7) {
                                        left = windowWidth / 2 - rect.width / 2;
                                        top = windowHeight / 2 - rect.height / 2;
                                        needsAdjustment = true;
                                    }
                                    
                                    if (currentStepIndex !== 7) {
                                        if (rect.left < padding) {
                                            left = padding;
                                            needsAdjustment = true;
                                        } else if (rect.right > windowWidth - padding) {
                                            left = windowWidth - rect.width - padding;
                                            needsAdjustment = true;
                                        }
                                        
                                        if (rect.top < padding) {
                                            top = padding;
                                            needsAdjustment = true;
                                        } else if (rect.bottom > windowHeight - padding) {
                                            top = windowHeight - rect.height - padding;
                                            needsAdjustment = true;
                                        }
                                    }
                                    
                                    if (needsAdjustment) {
                                        popoverEl.style.left = left + 'px';
                                        popoverEl.style.top = top + 'px';
                                        popoverEl.style.transform = 'none';
                                        popoverEl.style.margin = '0';
                                    }
                                }, 50);
                            }
                        }
                    }
                    
                const footer = popover.wrapper.querySelector('.driver-popover-footer');
                if (footer) {
                    const existingDots = footer.querySelector('.custom-driver-dots');
                    if (existingDots) existingDots.remove();
                    const dotsContainer = document.createElement('div');
                    dotsContainer.className = 'custom-driver-dots';
                    const currentStepIndex = driverObj.getActiveIndex(); 
                    stepsList.forEach((_, index) => {
                        const dot = document.createElement('div');
                        dot.className = 'custom-driver-dot';
                        if (index === currentStepIndex) dot.classList.add('active');
                        dotsContainer.appendChild(dot);
                    });
                    footer.insertBefore(dotsContainer, footer.firstChild);
                    
                        const isFirstStep = currentStepIndex === 0;
                        
                        const navBtns = popover.wrapper.querySelector('.driver-popover-navigation-btns');
                        const doneBtn = popover.wrapper.querySelector('.driver-popover-done-btn');
                    const prevBtn = popover.wrapper.querySelector('.driver-popover-prev-btn');
                        const nextBtn = popover.wrapper.querySelector('.driver-popover-next-btn');
                        
                        if (navBtns) {
                            navBtns.style.display = 'flex';
                            navBtns.style.flexDirection = 'row';
                            navBtns.style.alignItems = 'center';
                            navBtns.style.justifyContent = 'space-between';
                            navBtns.style.gap = '10px';
                            navBtns.style.order = '0';
                            navBtns.style.width = '100%';
                        }
                        
                        if (prevBtn) {
                            prevBtn.style.visibility = isFirstStep ? 'hidden' : 'visible';
                            prevBtn.style.order = '1';
                            prevBtn.style.marginRight = 'auto';
                        }
                        
                        if (nextBtn) {
                            nextBtn.style.pointerEvents = 'auto';
                            nextBtn.style.zIndex = '1000001';
                            nextBtn.style.order = '2';
                            nextBtn.style.marginLeft = 'auto';
                        }
                        
                        if (doneBtn) {
                            doneBtn.style.pointerEvents = 'auto';
                            doneBtn.style.zIndex = '1000001';
                            doneBtn.style.marginLeft = 'auto';
                        }
                        
                        const closeBtn = popover.wrapper.querySelector('.driver-popover-close-btn');
                        if (closeBtn) {
                            closeBtn.style.pointerEvents = 'auto';
                            closeBtn.style.zIndex = '1000001';
                        }
                    }
                },
                onHighlightStarted: (element) => {
                    const previousHighlighted = document.querySelectorAll('.driver-js-highlighted-element');
                    previousHighlighted.forEach(el => {
                        if (el !== element) {
                            el.style.zIndex = '';
                            el.style.position = '';
                            el.style.boxShadow = '';
                        }
                    });
                    if (element) {
                        element.style.zIndex = '1000001';
                        element.style.position = 'relative';
                    }
                },
                onHighlighted: (element) => {
                    if (element) {
                        element.style.zIndex = '1000001';
                        element.style.position = 'relative';
                        element.style.boxShadow = '0 0 25px rgba(241, 146, 141, 0.5)';
                    }
                },
                onDeselected: (element) => {
                    if (element) {
                        element.style.zIndex = '';
                        element.style.position = '';
                        element.style.boxShadow = '';
                    }
                },
                onDestroyed: (element) => {
                    const highlightedElements = document.querySelectorAll('.driver-js-highlighted-element');
                    highlightedElements.forEach(el => {
                        el.style.zIndex = '';
                        el.style.position = '';
                        el.style.boxShadow = '';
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
        return;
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
        }
    }
});
