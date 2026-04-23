axios.defaults.headers.common['token'] = global_token;

var appChallenges = new Vue({
    el: '#vue-challenges',
    data: {
        challenges: [],
        challenges_activos: 0,
        challenges_finalizados: 0,
        challenges_total: 0,
        loading: true,
        showModal: false,
        selectedChallenge: {},
        ganadores: [],
        inscripciones_usuario: [], // IDs de challenges donde el usuario está inscrito
        categoriasFiltro: [],
        categoria_seleccionada: null,
        filtrosTabs: ['todos', 'activos', 'finalizados'],
        tabsBackend: {
            todos: { total: 0, categorias: {} },
            activos: { total: 0, categorias: {} },
            finalizados: { total: 0, categorias: {} }
        },
        mostrarFlechaIzquierda: true,
        mostrarFlechaDerecha: true,
        tabActual: 'todos',
        ganadoresPorChallenge: {}, // Almacena ganadores por challenge ID
        showCreateModal: false,
        totalPorcentaje: 0,
        categoriasModal: [],
        nuevoChallenge: {
            TITULO: '',
            DESCRIPCION: '',
            IMAGEN: '',
            ORGANIZADOR: '',
            TAG: '',
            FECHA_INICIO: '',
            FECHA_FIN: '',
            ID_CATEGORIA: '',
            REGLAS: [],
            CRITERIOS_EVALUACION: [],
            PREMIOS: []
        },
        archivo: null,
        archivoNombre: '',
        archivoNombreFinal: '',
        message: '',
        error: false,
        hoy: new Date().toISOString().split('T')[0],
        tomorrow: new Date(new Date().setDate(new Date().getDate() + 1)).toISOString().split('T')[0],
        showCropperModal: false,
        cropperInstance: null,      // referencia al Cropper
        pendingFileForCrop: null,   // File original seleccionado
        croppedPreviewSrc: '',      // dataURL para mini-preview
        mostrarModalGlobal: false,
        enlaceCompartir: '',
        showModalAyuda: false,
        tabAyuda: 'video',
        mostrarDropdownCategorias: false,
        menuAbierto: false,
        menuFijado: false,
        participantes: [],
        loadingParticipantes: false,
        showFullLikesModal: false,
    },
    watch: {
        tabActual: function() {
            // Resetear filtro de categoría al cambiar de tab
            this.categoria_seleccionada = null;
        },
        showModalAyuda: function(newVal) {
            if(newVal) {
                this.$nextTick(() => {
                    if(this.$refs.videoTutorial) {
                        this.$refs.videoTutorial.play();
                    }
                });
            } else {
                if(this.$refs.videoTutorial) {
                    this.$refs.videoTutorial.pause();
                    this.$refs.videoTutorial.currentTime = 0;
                }
            }
        },
        tabAyuda: function(newVal) {
            if(this.$refs.videoTutorial) {
                if(newVal === 'indicaciones') {
                    this.$refs.videoTutorial.pause();
                } else if(newVal === 'video') {
                    this.$refs.videoTutorial.play();
                }
            }
        }
    },
    computed: {
        challengesFiltrados() {
            const estadoMap = {
                activos: 'activo',
                finalizados: 'finalizado'
            };

            let base = this.categoria_seleccionada
                ? this.challenges.filter(
                    c => c.CATEGORIA_NOMBRE === this.categoria_seleccionada
                )
                : this.challenges;

            if (this.tabActual === 'todos') {
                return base;
            }

            return base.filter(
                c => c.ESTADO === estadoMap[this.tabActual]
            );
        },
        challengesActivos() {
            return this.challengesFiltrados.filter(c => c.ESTADO === 'activo');
        },
        challengesFinalizados() {
            return this.challengesFiltrados.filter(c => c.ESTADO === 'finalizado');
        },
        challengesTodos() {
            return [
                ...this.challengesActivos,
                ...this.challengesFinalizados
            ];
        },
        challengesBase() {
            if (this.tabActual === 'activos') return this.challengesActivos;
            if (this.tabActual === 'finalizados') return this.challengesFinalizados;
            return this.challengesTodos;
        },
        totalChallengesActuales() {
            if (this.tabActual === 'activos') {
                return this.challenges_activos;
            }

            if (this.tabActual === 'finalizados') {
                return this.challenges_finalizados;
            }

            return this.challenges_total;
        },

        mostrarFiltroCategorias() {
            return this.categoriasDelTabActual.length > 1;
        },

        categoriasDelTabActual() {
            const base =
                this.tabActual === 'activos'
                    ? this.challenges.filter(c => c.ESTADO === 'activo')
                    : this.tabActual === 'finalizados'
                        ? this.challenges.filter(c => c.ESTADO === 'finalizado')
                        : this.challenges;

            return [...new Set(base.map(c => c.CATEGORIA_NOMBRE))]
                .filter(cat => cat && cat !== 'Sin categoría');
        }
    },
    mounted: async function() {
        await this.get_challenges();
        await this.get_inscripciones_usuario();
        
        // Listener para resize de ventana
        window.addEventListener('resize', this.updateArrowVisibility);
        document.addEventListener('click', this.handleClickOutside);
        
        // Verificar si hay un parámetro de compartir en la URL
        const urlParams = new URLSearchParams(window.location.search);
        const shareId = urlParams.get('share');
        if (shareId) {
            this.$nextTick(() => {
                this.abrirChallengeCompartido(shareId);
            });
        }
    },
    beforeDestroy() {
        if (this.cropperInstance) {
            try { this.cropperInstance.destroy(); } catch(e) {}
            this.cropperInstance = null;
        }
        document.removeEventListener('click', this.handleClickOutside);
    },
    methods: {
        async getCategorias() {
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/categoria`);
                if (response.data && response.data.response === "success" && Array.isArray(response.data.data)) {
                this.categoriasModal = response.data.data;
                } else {
                console.warn("Formato inesperado en la respuesta de categorías:", response.data);
                }
            } catch (error) {
                console.error("Error al obtener categorías:", error);
            }
        },

        toggleCategorias() {
            this.mostrarDropdownCategorias = !this.mostrarDropdownCategorias;
            this.$nextTick(() => {
                if (!this.mostrarDropdownCategorias) return

                const menu = this.$el.querySelector('.categories-menu')

                const rect = menu.getBoundingClientRect()
                const viewportWidth = window.innerWidth

                if (rect.right > viewportWidth) {
                    menu.classList.add('align-right')
                } else {
                    menu.classList.remove('align-right')
                }
            });
        },

        filtrarPorCategoria(categoria) {
            this.categoria_seleccionada = categoria;
            this.mostrarDropdownCategorias = false;
        },

        contarPorCategoria(categoria) {
            return this.challenges.filter(c => {

                // Coincide categoría
                if (c.CATEGORIA_NOMBRE !== categoria) return false

                // TAB: TODOS → cuenta todo
                if (this.tabActual === 'todos') return true

                // TAB: ACTIVOS
                if (this.tabActual === 'activos') {
                    return c.ESTADO === 'activo'
                }

                // TAB: FINALIZADOS
                if (this.tabActual === 'finalizados') {
                    return c.ESTADO === 'finalizado'
                }

                return false
            }).length
        },

        handleClickOutside(e) {
            const menu = this.$el.querySelector('.menu-lateral-wrapper')
            const btn = this.$el.querySelector('.btn-menu-lateral')

            if (
                this.mostrarMenuLateral &&
                menu &&
                !menu.contains(e.target) &&
                !btn.contains(e.target)
            ) {
                this.mostrarMenuLateral = false
            }
            if (!this.mostrarDropdownCategorias) return

            const dropdown = this.$refs.categoriesDropdown
            if (dropdown && !dropdown.contains(e.target)) {
                this.mostrarDropdownCategorias = false
            }
        },

        setTab(tab) {
            this.tabActual = tab;

            // reset categoría al cambiar tab
            this.categoria_seleccionada = null;

            // cerrar dropdown si estaba abierto
            this.mostrarDropdownCategorias = false;
        },

        notifySuccess: function(msg) {
            Swal.fire({
                title: '<strong>Correcto</strong>',
                html: `<p>${msg}</p>`,
                icon: 'success',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 2500,
                background: '#F1928D',
                color: '#ffffff'
            });
        },

        notifyError: function(msg) {
            Swal.fire({
                title: '<strong>Error</strong>',
                html: `<p>${msg}</p>`,
                icon: 'error',
                showConfirmButton: false,
                toast: true,
                position: 'top-right',
                timer: 2500,
                background: '#F1928D',
                color: '#ffffff'
            });
        },

        get_challenges: async function (categoria = null) {
            this.loading = true;

            const params = categoria ? { params: { categoria } } : {};
            const { data } = await axios.get(
                `${global_apiserver}/public/blogui/challenges/`,
                params
            );
            
            if (data.response === "success") {
                try {
                    this.challenges = data.data;
                    this.categoriasFiltro = data.categorias;
                    this.challenges_activos = data.stats.activos;
                    this.challenges_finalizados = data.stats.finalizados;
                    this.challenges_total = data.stats.total;
                    
                    const urlParams = new URLSearchParams(window.location.search);
                    const shareId = urlParams.get('share');
                    
                    if (!shareId) {
                        if (this.challenges_activos > 0) {
                            this.tabActual = 'activos';
                        } else {
                            this.tabActual = 'todos';
                        }
                    }
                } catch (error) {
                    console.error('Error al procesar datos de challenges:', error);
                    this.challenges = [];
                }
            } else {
                this.challenges = [];
                console.error('Error al cargar challenges:', data.message);
            }
            this.loading = false;
        },

        get_inscripciones_usuario: async function() {
                const id_usuario = await this.getUsuario();
                
                if(!id_usuario) {
                    return;
                }
                
                let response = await axios.get(`${global_apiserver}/public/blogui/challenges_inscripciones_usuario/?id_usuario=${id_usuario}`);
                
                if(response.data.response === "success") {
                    const ids = response.data.data.ids || [];
                    this.inscripciones_usuario = ids.map(id => parseInt(id));
                } else {
                this.inscripciones_usuario = [];
            }
        },

        getParticipantes: async function (challenge_id) {
            try{
                const id_usuario = await this.getUsuario();
                if(!id_usuario) {
                    this.participantes = [];
                    return;
                }
                let response = await axios.get(`${global_apiserver}/public/blogui/challenges_participantes/?id_usuario=${id_usuario}&challenge_id=${challenge_id}`);
                if (response.data.response === "success") {
                    this.participantes = response.data.data;
                } else {
                    this.participantes = [];
                }
            } catch (error) {
                this.participantes = [];
            }
        },

        onAvatarError(e) {
            e.target.src = './assets/images/perfil.png';
        },

        openParticipantesModal(challenge_id) {
            this.showFullLikesModal = true;
            this.getParticipantes(challenge_id);
        },

        closeFullLikesModal() {
            this.showFullLikesModal = false;
        },

        goToUserProfile(id_usuario) {
            window.location.href = `./perfil?id=${id_usuario}`;
        },

        goToArticulo(id_blogui) {
            window.location.href = `./articulo?id=${id_blogui}`;
        },

        format_fecha: function(fecha) {
            if(!fecha) return '';
            
            let fechaStr = String(fecha).trim();
            
            if(fechaStr.includes('T')) {
                fechaStr = fechaStr.split('T')[0];
            }
            
            if(fechaStr.includes(' ')) {
                fechaStr = fechaStr.split(' ')[0];
            }
            
            const partes = fechaStr.split('-');
            if(partes.length !== 3) return fecha;
            
            const anio = partes[0];
            const mes = partes[1];
            const dia = partes[2];
            
            return `${parseInt(dia, 10)}/${parseInt(mes, 10)}/${anio}`;
        },

        get_random_color: function() {
            const colors = ['#3B82F6', '#F97316', '#10B981', '#8B5CF6', '#059669', '#DC2626'];
            return colors[Math.floor(Math.random() * colors.length)];
        },

        is_user_inscribed: function(challenge_id) {
            const challenge_id_num = parseInt(challenge_id);
            return this.inscripciones_usuario.includes(challenge_id_num);
        },

        verDetalles: async function(challengeId) {
                let response = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${challengeId}`);
                
                if(response.data.response === "success") {
                    const challengeData = response.data.data;
                    
                    const fechaInicio = this.format_fecha(challengeData.FECHA_INICIO);
                    const fechaFin = this.format_fecha(challengeData.FECHA_FIN);
                    
                    this.selectedChallenge = {
                        ID: challengeData.ID,
                        TITULO: challengeData.TITULO,
                        TAG: challengeData.TAG,
                        ESTADO: challengeData.ESTADO,
                        FECHA_INICIO: fechaInicio,
                        FECHA_FIN: fechaFin,
                        ORGANIZADOR: challengeData.ORGANIZADOR,
                        DESCRIPCION_COMPLETA: challengeData.DESCRIPCION,
                        REGLAS: challengeData.REGLAS,
                        CRITERIOS_EVALUACION: challengeData.CRITERIOS_EVALUACION,
                        PREMIOS: challengeData.PREMIOS,
                        TIPO: parseInt(challengeData.TIPO) || 0,
                        PARTICIPANTES: challengeData.PARTICIPANTES || 0,
                        PUBLICACIONES: challengeData.PUBLICACIONES || 0,
                        LIKES_TOTALES: challengeData.LIKES_TOTALES || 0,
                        COMENTARIOS_TOTALES: challengeData.COMENTARIOS_TOTALES || 0,
                        VISUALIZACIONES: challengeData.VISUALIZACIONES || 0
                    };
                    
                    // Cambiar al tab correcto según el estado del challenge
                    if(challengeData.ESTADO === 'finalizado') {
                        this.tabActual = 'finalizados';
                        // Si ya tenemos ganadores en cache, usarlos
                        if(this.ganadoresPorChallenge[challengeId]) {
                            this.ganadores = this.ganadoresPorChallenge[challengeId];
                        } else {
                            // Si no, mostrar modal vacío y cargar en segundo plano
                            this.ganadores = [];
                            this.get_ganadores(challengeId);
                        }
                    } else {
                        this.tabActual = 'activos';
                        this.ganadores = [];
                    }
                    
                    this.showModal = true;
                document.body.style.overflow = 'hidden';
            }
        },

        get_ganadores: async function(challengeId) {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/challenge_ganadores/?id_challenge=${challengeId}`);
                
                if(response.data.response === "success") {
                    this.ganadores = response.data.data || [];
                    this.ganadoresPorChallenge[challengeId] = response.data.data || [];
                } else {
                    this.ganadores = [];
                    this.ganadoresPorChallenge[challengeId] = [];
                }
            } catch(error) {
                this.ganadores = [];
                this.ganadoresPorChallenge[challengeId] = [];
            }
        },

        cargarGanadoresFinalizados: async function() {
            const challengesFinalizados = this.challenges.filter(c => c.ESTADO === 'finalizado');
            
            for(const challenge of challengesFinalizados) {
                await this.cargarGanadoresChallenge(challenge.ID);
            }
        },

        cargarGanadoresChallenge: async function(challengeId) {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/challenge_ganadores/?id_challenge=${challengeId}`);
                
                if(response.data.response === "success") {
                    this.$set(this.ganadoresPorChallenge, challengeId, response.data.data || []);
                } else {
                    this.$set(this.ganadoresPorChallenge, challengeId, []);
                }
            } catch(error) {
                this.$set(this.ganadoresPorChallenge, challengeId, []);
            }
        },

        tieneGanadores: function(challengeId) {
            const ganadores = this.ganadoresPorChallenge[challengeId];
            return ganadores && ganadores.length > 0;
        },

        closeModal: function() {
            this.showModal = false;
            this.selectedChallenge = {};
            document.body.style.overflow = '';
        },

        validarPerfilUsuario: async function(id_usuario) {
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${id_usuario}`);
                
                if(response.data.response === "success" && response.data.data) {
                    const usuario = response.data.data;
                    const tiene_telefono = usuario.TELEFONO && usuario.TELEFONO.trim() !== "";
                    const esta_verificado = usuario.VERIFICADO == 1 || usuario.VERIFICADO == "1";
                    
                    return {
                        valido: tiene_telefono && esta_verificado,
                        tiene_telefono: tiene_telefono,
                        esta_verificado: esta_verificado
                    };
                }
                
                return {
                    valido: false,
                    tiene_telefono: false,
                    esta_verificado: false
                };
            } catch(error) {
                return {
                    valido: false,
                    tiene_telefono: false,
                    esta_verificado: false
                };
            }
        },

        participarChallenge: async function() {
            if(!this.selectedChallenge || !this.selectedChallenge.ID) {
                this.notifyError('No hay challenge seleccionado');
                return;
            }

                const id_usuario = await this.getUsuario();
                if(!id_usuario) {
                this.notifyError('Debes iniciar sesión para participar en challenges');
                setTimeout(() => {
                    window.location.href = './login';
                }, 1000);
                return;
            }

            const validacion = await this.validarPerfilUsuario(id_usuario);
            
            if(!validacion.valido) {
                const problemas = [];
                const problemasHTML = [];
                
                if(!validacion.tiene_telefono) {
                    problemas.push('número de teléfono');
                    problemasHTML.push('<li style="font-size: 16px; font-weight: bold; color: #f1928d; margin: 10px 0;"><span style="font-size: 20px;"></span>* Número de teléfono</li>');
                }
                if(!validacion.esta_verificado) {
                    problemas.push('verificar tu cuenta');
                    problemasHTML.push('<li style="font-size: 16px; font-weight: bold; color: #f1928d; margin: 10px 0;"><span style="font-size: 20px;"></span>* Verificar tu cuenta</li>');
                }
                
                const mensajeHTML = `
                    <div style="text-align: left; padding: 10px 0;">
                        <p style="font-size: 15px; margin-bottom: 15px;">Para participar en challenges necesitas completar tu perfil:</p>
                        <ul style="list-style: none; padding: 0; margin: 15px 0;">
                            ${problemasHTML.join('')}
                        </ul>
                        <p style="font-size: 14px; color: #6c757d; margin-top: 15px;">Serás redirigido a la configuración de tu perfil.</p>
                    </div>
                `;
                
                Swal.fire({
                    title: '<strong style="font-size: 20px;">Perfil incompleto</strong>',
                    html: mensajeHTML,
                    icon: 'warning',
                    confirmButtonColor: '#F1928D',
                    confirmButtonText: 'Ir a configuración',
                    width: '500px'
                }).then(() => {
                    window.location.href = './confi-perfil';
                });
                return;
            }

            const esLectura = parseInt(this.selectedChallenge.TIPO) === 1;
            const textoModal = esLectura 
                ? `<p>¿Estás seguro de que quieres participar en <strong>${this.selectedChallenge.TITULO}</strong>?</p><p>Lee, da like, comenta, guarda y comparte en tus redes tus bloguis favoritos con el hashtag <strong>${this.selectedChallenge.TAG}</strong>.</p>`
                : `<p>¿Estás seguro de que quieres participar en <strong>${this.selectedChallenge.TITULO}</strong>?</p><p>Al participar, serás redirigido al editor para escribir tu historia. Recuerda incluir el hashtag <strong>${this.selectedChallenge.TAG}</strong>.</p>`;
            const textoBoton = esLectura ? 'Sí, comenzar a leer' : 'Sí, participar';

            const result = await Swal.fire({
                title: '<strong>¿Participar en el challenge?</strong>',
                html: textoModal,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: textoBoton,
                cancelButtonText: 'Cancelar'
            });

            if(!result.isConfirmed) {
                    return;
                }

                const payload = {
                    ID_CHALLENGE: this.selectedChallenge.ID,
                    ID_USUARIO: id_usuario
                };
                
                let response = await axios.post(`${global_apiserver}/public/blogui/challenge_inscripcion/`, payload);
                
                if(response.data.response === "success") {
                const challengeId = this.selectedChallenge.ID;
                this.notifySuccess('¡Te has inscrito exitosamente al challenge!');
                await this.get_inscripciones_usuario();
                await this.actualizarContadorParticipantes(challengeId);
                this.closeModal();
                
                if(esLectura) {
                    try {
                        const tagLimpio = await this.obtenerTagChallengeEscritura();
                        if(tagLimpio) {
                            const params = {
                                contexto: 'tag',
                                tag: tagLimpio,
                                usuario_id: id_usuario || null
                            };
                            
                            const articuloResponse = await axios.get(`${global_apiserver}/public/blogui/articulo/siguiente`, { params });
                            
                            if(articuloResponse.data.response === "success" && articuloResponse.data.data && articuloResponse.data.data.ID) {
                                const url = `./articulo?id=${articuloResponse.data.data.ID}&edit=false&contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                                window.location.href = url;
                            } else {
                                window.location.href = `./inicio?contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                            }
                        } else {
                            window.location.href = './inicio';
                        }
                    } catch(error) {
                        window.location.href = './inicio';
                    }
                } else {
                    if(challengeId) {
                        window.location.href = `./crear-articulo?challenge_id=${challengeId}`;
                    } else {
                        window.location.href = './crear-articulo';
                    }
                }
                } else {
                this.notifyError(response.data.message || 'Error al inscribirse');
            }
        },

        async obtenerTagChallengeEscritura() {
            try {
                const challengesResponse = await axios.get(`${global_apiserver}/public/blogui/challenges/`);
                
                if(challengesResponse.data.response === "success" && challengesResponse.data.data && Array.isArray(challengesResponse.data.data)) {
                    const challenges = challengesResponse.data.data;
                    const challengesActivos = challenges.filter(c => c.ESTADO === 'activo');
                    const challengeEscritura = challengesActivos.find(c => parseInt(c.TIPO) === 0 || c.TIPO === "0" || c.TIPO === 0);
                    
                    if(challengeEscritura && challengeEscritura.TAG) {
                        const tagLimpio = challengeEscritura.TAG.replace('#', '');
                        return tagLimpio;
                    }
                }
                return null;
            } catch(error) {
                return null;
            }
        },

        irAArticuloAleatorio: async function() {
            if(!this.selectedChallenge || !this.selectedChallenge.ID) {
                this.notifyError('No hay challenge seleccionado');
                return;
            }

            const id_usuario = await this.getUsuario();
            if(!id_usuario) {
                this.notifyError('Debes iniciar sesión');
                return;
            }

            try {
                let tagLimpio = null;
                const esLectura = parseInt(this.selectedChallenge.TIPO) === 1;
                
                if(esLectura) {
                    tagLimpio = await this.obtenerTagChallengeEscritura();
                } else {
                    tagLimpio = this.selectedChallenge.TAG ? this.selectedChallenge.TAG.replace('#', '') : null;
                }
                
                if(tagLimpio) {
                    const params = {
                        contexto: 'tag',
                        tag: tagLimpio,
                        usuario_id: id_usuario || null
                    };
                    
                    const articuloResponse = await axios.get(`${global_apiserver}/public/blogui/articulo/siguiente`, { params });
                    
                    if(articuloResponse.data.response === "success" && articuloResponse.data.data && articuloResponse.data.data.ID) {
                        const url = `./articulo?id=${articuloResponse.data.data.ID}&edit=false&contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                        window.location.href = url;
                    } else {
                        window.location.href = `./inicio?contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                    }
                } else {
                    window.location.href = './inicio';
                }
            } catch(error) {
                window.location.href = './inicio';
            }
        },

        desuscribirseChallenge: async function() {
            if(!this.selectedChallenge || !this.selectedChallenge.ID) {
                this.notifyError('No hay challenge seleccionado');
                return;
            }

            const id_usuario = await this.getUsuario();
            if(!id_usuario) {
                this.notifyError('Debes iniciar sesión');
                return;
            }

            const result = await Swal.fire({
                title: '<strong>¿Desuscribirse del challenge?</strong>',
                html: `<p>¿Estás seguro de que quieres desuscribirte de <strong>${this.selectedChallenge.TITULO}</strong>?</p><p>Ya no aparecerás como participante de este desafío.</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F1928D',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, desuscribirse',
                cancelButtonText: 'Cancelar'
            });

            if(!result.isConfirmed) {
                return;
            }

            const payload = {
                ID_CHALLENGE: this.selectedChallenge.ID,
                ID_USUARIO: id_usuario
            };
            
            let response = await axios.put(`${global_apiserver}/public/blogui/challenge_desinscripcion/`, payload);
            
            if(response.data.response === "success") {
                this.notifySuccess('Te has desuscrito del challenge exitosamente');
                await this.get_inscripciones_usuario();
                await this.actualizarContadorParticipantes(this.selectedChallenge.ID);
                this.closeModal();
            } else {
                this.notifyError(response.data.message || 'Error al desuscribirse');
            }
        },

        async getUsuario(){
            let userId = window.BLOGUI_USER_ID;
            
            if (!userId) {
                const userData = localStorage.getItem('usuario');
                if(userData) {
                    const parsedData = JSON.parse(userData);
                    if (parsedData && parsedData.ID) {
                        userId = parsedData.ID;
                    }
                }
            }
            
            return userId;
        },

        buscarPorTag: function(tag) {
            const tagLimpio = tag.startsWith('#') ? tag.substring(1) : tag;
            window.location.href = `./inicio?tag=${encodeURIComponent(tagLimpio)}&source=challenge`;
        },

        actualizarContadorParticipantes: async function(challengeId) {
            let response = await axios.get(`${global_apiserver}/public/blogui/challenge_detalle/?id=${challengeId}`);
            
            if(response.data.response === "success") {
                const challengeData = response.data.data;
                
                const challengeIndex = this.challenges.findIndex(c => String(c.ID) === String(challengeId));
                if(challengeIndex !== -1) {
                    this.challenges[challengeIndex].PARTICIPANTES = challengeData.PARTICIPANTES || 0;
                }
                
                if(this.selectedChallenge && String(this.selectedChallenge.ID) === String(challengeId)) {
                    this.selectedChallenge.PARTICIPANTES = challengeData.PARTICIPANTES || 0;
                }
            }
        },
        abrirModalCrearChallenge() {
            this.getCategorias();
            this.showCreateModal = true;
        },

        closeCreateModal() {
            this.showCreateModal = false;
            this.totalPorcentaje = 0;
            this.nuevoChallenge = {
                TITULO: '',
                DESCRIPCION: '',
                ID_CATEGORIA: '',
                ORGANIZADOR: '',
                TAG: '',
                FECHA_INICIO: '',
                FECHA_FIN: '',
                REGLAS: [],
                CRITERIOS_EVALUACION: [],
                PREMIOS: []
            };
            this.archivo = null;
            this.archivoNombre = '';
            this.message = '';
            this.error = false;
            this.croppedPreviewSrc = '';
        },
        validarTitulo() {
            // Limitar a 60 caracteres
            if (this.nuevoChallenge.TITULO.length > 60) {
                this.nuevoChallenge.TITULO = this.nuevoChallenge.TITULO.slice(0, 60);
            }

            // Eliminar espacios al inicio y fin automáticamente
            this.nuevoChallenge.TITULO = this.nuevoChallenge.TITULO.trimStart();
        },
        autoExpandDescripcion() {
            const textarea = this.$refs.descripcionTextarea;
            if (textarea) {
            textarea.style.height = 'auto'; // resetear altura
            textarea.style.height = `${textarea.scrollHeight}px`; // ajustar a contenido
            }

            // Limitar manualmente a 1000 caracteres (por si se pega texto largo)
            if (this.nuevoChallenge.DESCRIPCION.length > 1000) {
            this.nuevoChallenge.DESCRIPCION = this.nuevoChallenge.DESCRIPCION.slice(0, 1000);
            }
        },
        // Capturar archivo
        onFileChange(e) {
            const f = e.target.files[0];
            if (!f) return;
            e.target.value = null;
            // Validaciones (imagen y tamaño)
            if (!f.type.startsWith('image/')) {
                this.notifyError('Solo se permiten imágenes.');
                return;
            }
            if (f.size > 10 * 1024 * 1024) {
                this.notifyError('Archivo demasiado grande (máx 10MB).');
                return;
            }

            // Guardamos el archivo temporalmente y abrimos el modal
            this.pendingFileForCrop = f;
            const reader = new FileReader();
            reader.onload = (ev) => {

            this.showCropperModal = true;
            this.croppedPreviewSrc = ''; // limpiar preview previa

            // Esperar a que Vue monte el modal antes de acceder al ref
            this.$nextTick(() => {
                if (!this.$refs.cropperImage) {
                    return;
                }

                // Asignar la imagen solo después de estar montado el modal
                this.$refs.cropperImage.src = ev.target.result;

                // Esperar un frame más para asegurar render completo
                setTimeout(() => {
                if (this.cropperInstance) {
                    try { this.cropperInstance.destroy(); } catch (err) {}
                }
                
                this.cropperInstance = new Cropper(this.$refs.cropperImage, {
                    aspectRatio: 3 / 2,
                    viewMode: 1,
                    background: false,
                    autoCropArea: 1,
                    responsive: false,
                    movable: false,
                    zoomable: false,
                    crop(event) {
                        const guide = document.getElementById('aspectGuide');
                        if (!guide) return;

                        const cropData = cropper.getCropBoxData();

                        let guideHeight = cropData.height;
                        let guideWidth = guideHeight * 3 / 2;

                        // Ajustar si el ancho no cabe
                        if (guideWidth > cropData.width) {
                            guideWidth = cropData.width;
                            guideHeight = (guideWidth * 2 / 3) + 1; //+1 para compensar borde
                        }

                        // Centrar dentro del crop box
                        const guideLeft = cropData.left + (cropData.width - guideWidth) / 2;
                        const guideTop = (cropData.top + (cropData.height - guideHeight) / 2) + 20; // +20 para compensar barra superior

                        guide.style.display = 'block';
                        guide.style.width = guideWidth + 'px';
                        guide.style.height = guideHeight + 'px';
                        guide.style.left = guideLeft + 'px';
                        guide.style.top = guideTop + 'px';
                    },
                    rotatable: false,
                    scalable: false,
                    guides: true,
                    dragMode: 'move',
                    ready: () => {
                    if (this.$refs.aspectGuide)
                        this.$refs.aspectGuide.style.display = 'block';
                    }
                });
                    cropper = this.cropperInstance;
                }, 200);
            });
            };

            reader.readAsDataURL(f);
        },
        confirmCrop() {
            if (!this.cropperInstance || !this.pendingFileForCrop) {
                this.notifyError('No hay recorte disponible');
                return;
            }

            // Obtener canvas con dimensiones proporcionales (ej: ancho 1500 => 3:2 => 1000px alto)
            const desiredWidth = 1500;
            const desiredHeight = Math.round(desiredWidth / 1.5);

            const canvas = this.cropperInstance.getCroppedCanvas({
                width: desiredWidth,
                height: desiredHeight,
                fillColor: '#fff'
            });

            // Generar blob JPEG 90%
            canvas.toBlob((blob) => {
                if (!blob) {
                    this.notifyError('Error al procesar la imagen');
                    return;
                }

                // Generar nuevo File (JPEG) y asignar a this.archivo
                const newFileName = this.pendingFileForCrop.name.replace(/\.[^/.]+$/, '') + '.jpg';
                const jpegFile = new File([blob], newFileName, { type: 'image/jpeg' });

                this.archivo = jpegFile;
                this.archivoNombre = jpegFile.name;
                this.notifySuccess('Imagen subida y recortada correctamente');
                this.message = '';
                this.error = false;

                // Generar preview dataURL para miniatura (opcional)
                const previewReader = new FileReader();
                previewReader.onload = (ev) => {
                this.croppedPreviewSrc = ev.target.result;
                };
                previewReader.readAsDataURL(jpegFile);

                // Cerrar modal y limpiar cropper
                this.closeCropper();
            }, 'image/jpeg', 0.9);
        },

        closeCropper() {
            this.showCropperModal = false;
            this.pendingFileForCrop = null;
            this.message = '';
            this.error = false;
            // destruir cropper si existe
            if (this.cropperInstance) {
                try { this.cropperInstance.destroy(); } catch (err) {}
                this.cropperInstance = null;
            }
            // ocultar guía y modal
            if (this.$refs && this.$refs.aspectGuide) {
                this.$refs.aspectGuide.style.display = 'none';
            }
            // limpiar src del img para liberar memoria
            if (this.$refs && this.$refs.cropperImage) {
                this.$refs.cropperImage.src = '';
            }
        },

        resetCropperView() {
        if (this.cropperInstance) {
            try {
            this.cropperInstance.reset();
            // opcional: fitToCanvas o zoomTo
            } catch (err) {}
        }
        },
        validarOrganizador() {
            let valor = this.nuevoChallenge.ORGANIZADOR;

            if (valor.length > 80) {
            valor = valor.slice(0, 80);
            }
            valor = valor.trimStart();
            valor = valor.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9 .&\-_]/g, '');

            this.nuevoChallenge.ORGANIZADOR = valor;
        },
        normalizarTag() {
            let valor = this.nuevoChallenge.TAG || '';

            if (!valor) {
                return;
            }

            if (!valor.startsWith('#')) {
                valor = '#' + valor;
            }

            const tagSinHash = valor.slice(1);
            const pattern = /^[a-zA-Z0-9\u00C0-\u00FF.]+$/;

            if (tagSinHash && !pattern.test(tagSinHash)) {
                const tagLimpio = tagSinHash.replace(/[^a-zA-Z0-9\u00C0-\u00FF.]/g, '').replace(/\s/g, '');
                valor = '#' + tagLimpio;

                if (tagLimpio !== tagSinHash) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Etiqueta inválida',
                        text: 'Solo se permiten letras, números y puntos (.). No se permiten espacios.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            }

            if (valor.length > 31) {
                valor = valor.slice(0, 31);
            }

            valor = valor.trim();

            this.nuevoChallenge.TAG = valor;
        },

        validarFechas() {
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0); // Normalizar para comparar solo fecha

            let inicio = this.nuevoChallenge.FECHA_INICIO ? new Date(this.nuevoChallenge.FECHA_INICIO) : null;
            let fin = this.nuevoChallenge.FECHA_FIN ? new Date(this.nuevoChallenge.FECHA_FIN) : null;

            //Si no hay fecha de inicio, asignar hoy
            if (!inicio) inicio = new Date(hoy);

            //Si fecha de inicio es antes de hoy → corregir
            if (inicio < hoy) inicio = new Date(hoy);

            //Si no hay fecha fin → por defecto una semana después
            if (!fin) {
                fin = new Date(inicio);
                fin.setDate(inicio.getDate() + 7);
            }

            //Si fecha fin es antes que inicio pero ambas >= hoy → invertir
            if (fin < inicio && fin >= hoy) {
                const temp = inicio;
                inicio = fin;
                fin = temp;
            }

            //Si fecha fin también es anterior a hoy → moverla una semana después de inicio
            if (fin < hoy) {
            fin = new Date(inicio);
            fin.setDate(inicio.getDate() + 7);
            }

            // Formatear a yyyy-mm-dd
            const formato = (d) => d.toISOString().split('T')[0];

            this.nuevoChallenge.FECHA_INICIO = formato(inicio);
            this.nuevoChallenge.FECHA_FIN = formato(fin);
        },

        // ====== REGLAS ======
        agregarRegla() {
            this.nuevoChallenge.REGLAS.push('');
        },
        eliminarRegla(index) {
            this.nuevoChallenge.REGLAS.splice(index, 1);
        },

        // ====== CRITERIOS ======
        agregarCriterio() {
            const criterios = this.nuevoChallenge.CRITERIOS_EVALUACION;

            // Si no hay criterios, agrega el primero con 100%
            if (criterios.length === 0) {
                criterios.push({ texto: '', porcentaje: 100 });
                this.recalcularTotal();
                return;
            } else if (criterios.length > 0 && criterios.length <=1) {
                console.log("holaaaaaaaaa")
                criterios.push({ texto: '', porcentaje: 100 });
                criterios.forEach(c => (c.porcentaje = c.porcentaje / 2));
                this.recalcularTotal();
                return;
            } else {

                // Agrega el nuevo criterio con porcentaje inicial 0
                criterios.push({ texto: '', porcentaje: 0 });

                const total = 100;

                // Buscar el criterio con mayor porcentaje
                const maxCriterio = criterios.reduce((max, c) =>
                    c.porcentaje > max.porcentaje ? c : max
                );

                const otros = criterios.filter(c => c !== maxCriterio);

                // Caso especial: si solo había uno antes, dividir en 2
                if (criterios.length === 1) {
                    criterios.forEach(c => (c.porcentaje = total / 2));
                }
                // Si hay un dominante >= 50%, lo mantenemos y repartimos el resto
                else if (maxCriterio.porcentaje >= 50 && otros.length > 0) {
                    const restante = total - maxCriterio.porcentaje;
                    const parte = restante / otros.length;
                    otros.forEach(c => (c.porcentaje = parte));
                }
                // Si no hay dominante, repartir equitativamente
                else {
                    const parte = total / criterios.length;
                    criterios.forEach(c => (c.porcentaje = parte));
                }

                // Redondear a 2 decimales para evitar acumulación
                criterios.forEach(c => c.porcentaje = Math.round(c.porcentaje * 100) / 100);

                this.recalcularTotal();
            }
        },
        eliminarCriterio(i) {
            const criterios = this.nuevoChallenge.CRITERIOS_EVALUACION;

            // Eliminar el criterio seleccionado
            criterios.splice(i, 1);

            // Si ya no queda ninguno, salir
            if (criterios.length === 0) {
                this.recalcularTotal();
                return;
            }

            // Si solo queda uno, asignarle 100%
            if (criterios.length === 1) {
                criterios[0].porcentaje = 100;
                this.recalcularTotal();
                return;
            }

            const total = 100;

            // Buscar el criterio dominante actual (>= 50%)
            const maxCriterio = criterios.reduce((max, c) =>
                c.porcentaje > max.porcentaje ? c : max
            );

            const otros = criterios.filter(c => c !== maxCriterio);

            // Si hay un dominante >= 50%, lo conservamos y repartimos el resto
            if (maxCriterio.porcentaje >= 50 && otros.length > 0) {
                const restante = total - maxCriterio.porcentaje;
                const parte = restante / otros.length;
                otros.forEach(c => (c.porcentaje = parte));
            } else {
                // Si no hay dominante, repartir equitativamente entre todos
                const parte = total / criterios.length;
                criterios.forEach(c => (c.porcentaje = parte));
            }

            // Redondear a 2 decimales y recalcular total
            criterios.forEach(c => (c.porcentaje = Math.round(c.porcentaje * 100) / 100));

            this.recalcularTotal();
        },
        ajustarPorcentajes(index) {
            const criterios = this.nuevoChallenge.CRITERIOS_EVALUACION;
            let total = criterios.reduce((sum, c) => (sum*1) + (c.porcentaje*1), 0);

            // Si el total supera 100
            if (total > 100) {
                const exceso = total - 100;
                const actual = criterios[index];

                // Reducimos el valor del criterio editado
                actual.porcentaje = Math.max(0, actual.porcentaje - exceso);

                // Redondeo limpio
                actual.porcentaje = Math.round(actual.porcentaje * 100) / 100;

                // Recalcular nuevamente el total para mantenerlo en 100
                this.recalcularTotal();
            }
        },
        recalcularTotal() {
            const total = this.nuevoChallenge.CRITERIOS_EVALUACION
            .reduce((sum, c) => (sum*1) + (c.porcentaje*1), 0);
            this.totalPorcentaje = Math.round(total * 100) / 100;
        },

        // ====== PREMIOS ======
        agregarPremio() {
            this.nuevoChallenge.PREMIOS.push({ nombre: '', custom_nombre: '', descripcion: '', badge: '' });
        },
        eliminarPremio(i) {
            this.nuevoChallenge.PREMIOS.splice(i, 1);
        },
        
        // ====== VALIDAR CHALLENGE ======
        async validarChallenge() {
            //Título
            if (!this.nuevoChallenge.TITULO || this.nuevoChallenge.TITULO.trim().length < 3) {
                this.notifyError('El título debe tener al menos 3 caracteres');
                return false;
            }

            //Descripción
            if (!this.nuevoChallenge.DESCRIPCION || this.nuevoChallenge.DESCRIPCION.trim().length < 15) {
                this.notifyError('La descripción debe tener al menos 15 caracteres');
                return false;
            }

            //Categoría válida
            if (!this.nuevoChallenge.ID_CATEGORIA) {
                this.notifyError('Debes seleccionar una categoría válida');
                return false;
            }

            //Organizador o nombre personal
            if (!this.nuevoChallenge.ORGANIZADOR || this.nuevoChallenge.ORGANIZADOR.trim().length < 3) {
                this.notifyError('Debes ingresar un nombre de organizador válido (mínimo 3 caracteres)');
                return false;
            }

            //Tag válido
            if (!this.nuevoChallenge.TAG || this.nuevoChallenge.TAG.trim().length < 2) {
                this.notifyError('El tag no puede estar vacío');
                return false;
            }

            //Fechas válidas
            if (!this.nuevoChallenge.FECHA_INICIO || !this.nuevoChallenge.FECHA_FIN) {
                this.notifyError('Debes seleccionar fechas de inicio y fin');
                return false;
            }

            //Al menos una regla
            if (!this.nuevoChallenge.REGLAS.length || this.nuevoChallenge.REGLAS.every(r => !r.trim())) {
                this.notifyError('Debes agregar al menos una regla válida');
                return false;
            }

            //Criterios: deben sumar 100% y tener al menos uno
            if (!this.nuevoChallenge.CRITERIOS_EVALUACION.length) {
                this.notifyError('Debes agregar al menos un criterio de evaluación');
                return false;
            }

            const totalCriterios = this.nuevoChallenge.CRITERIOS_EVALUACION
                .reduce((a, c) => a + (parseFloat(c.porcentaje) || 0), 0);

            if (Math.abs(totalCriterios - 100) > 0.5) {
                this.notifyError('La suma de los porcentajes de los criterios debe ser 100%');
                return false;
            }

            //Premios: al menos 1, todos válidos
            if (!this.nuevoChallenge.PREMIOS.length) {
                this.notifyError('Debes agregar al menos un premio');
                return false;
            }

            const premiosInvalidos = this.nuevoChallenge.PREMIOS.some(p => {
                const nombreValido = p.nombre === 'custom'
                ? (p.custom_nombre && p.custom_nombre.trim().length >= 3)
                : !!p.nombre;
                const tieneContenido = (p.descripcion && p.descripcion.trim().length >= 3) || (p.badge && p.badge.trim().length >= 2);
                return !nombreValido || !tieneContenido;
            });

            if (premiosInvalidos) {
                this.notifyError('Algunos premios no son válidos: revisa que tengan nombre y descripción o badge');
                return false;
            }
            // ========== Subir archivo adjunto al repositorio ==========
            if (this.archivo) {
                try {
                    const formData = new FormData();
                    let archivoFinal = this.archivo;

                    if (archivoFinal.size > 500000 && typeof this.comprimirImg === "function") {
                        archivoFinal = await this.comprimirImg(archivoFinal);
                    }

                    formData.append("myFile", archivoFinal);

                    const uploadResponse = await axios.post(`${global_apiserver}/public/repository/upload/`,
                        formData,
                        { headers: { "Content-Type": "multipart/form-data" } }
                    );

                    if (uploadResponse.data.response === "ok") {
                        this.archivoNombreFinal = uploadResponse.data.filename;
                        this.nuevoChallenge.IMAGEN = this.archivoNombreFinal; // Asignar nombre en el repo al challenge
                    } else {
                        throw new Error("Error al subir imagen");
                    }
                } catch (error) {
                    this.message = "Error al subir el archivo adjunto." + error;
                    this.error = true;
                    this.notifyError(this.message);
                    this.submitting = false;
                    return false;
                }
            } else {
                this.notifyError('Sube un archivo adjunto antes de continuar');
                return false;
            }

            return true;
        },
        // ====== GUARDAR ======
        async guardarChallenge() {
            const id_usuario = await this.getUsuario();
            if (!id_usuario) {
                this.notifyError('Debes iniciar sesión');
                return;
            }
            // Validación antes de enviar
            if (!await this.validarChallenge()) return;
            // Normaliza nombre de premios
            const premiosFinal = this.nuevoChallenge.PREMIOS.map(p => ({
                nombre: p.nombre === 'custom' ? (p.custom_nombre || 'Sin nombre') : p.nombre,
                descripcion: p.descripcion,
                badge: p.badge
            }));

            const payload = {
                ...this.nuevoChallenge,
                PREMIOS: premiosFinal,
                USUARIO_CREACION: id_usuario
            };

            try {
            const response = await axios.post(`${global_apiserver}/public/blogui/crear_challenge/`, payload);
            if (response.data.response === "success") {
                this.notifySuccess("Tu challenge fue creado y está pendiente de aprobación.");
                this.closeCreateModal();
                await this.get_challenges();
            } else {
                this.notifyError(response.data.message || 'Error al crear el challenge');
                console.error(response.data);
            }
            } catch (error) {
                console.error(error);
                this.notifyError('Error de conexión con el servidor');
            }
        },

        compartirChallenge: function(challenge) {
            const currentPath = window.location.pathname;
            const isChallengesPath = currentPath.includes('challenges') || currentPath.includes('?view=challenges');
            
            let url;
            if (isChallengesPath && !currentPath.includes('?')) {
                url = `${window.location.origin}${currentPath}?share=${challenge.ID}`;
            } else {
                const basePath = currentPath.split('?')[0];
                url = `${window.location.origin}${basePath}?view=challenges&share=${challenge.ID}`;
            }
            
            this.enlaceCompartir = url;
            this.mostrarModalGlobal = true;
            
            const modal = document.getElementById('modal-compartir');
            if (modal) {
                modal.style.display = 'flex';
                const input = document.getElementById('input-link-challenge');
                if (input) input.value = this.enlaceCompartir;
            }
        },

        cerrarModal: function() {
            this.mostrarModalGlobal = false;
            const modal = document.getElementById('modal-compartir');
            if (modal) {
                modal.style.display = 'none';
            }
        },

        copiarDesdeModal: function() {
            const input = document.getElementById("input-link-challenge");
            if (input) {
                try {
                    input.value = this.enlaceCompartir;
                    input.select();
                    input.setSelectionRange(0, 99999);
                    navigator.clipboard.writeText(this.enlaceCompartir).then(() => {
                        this.notifySuccess('¡Enlace copiado al portapapeles!');
                    });
                } catch (error) {
                    console.error("Error al copiar:", error);
                }
            }
        },

        abrirInstagram: function() {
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

        compartirRed: function(red) {
            const url = encodeURIComponent(this.enlaceCompartir);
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
                        this.cerrarModal();
                        Swal.fire({
                            title: "¡Enlace copiado! 🔗",
                            html: `<img src="./assets/images/icono-instagram.png" alt="Instagram" style="width: 64px; margin-bottom: 10px;"> <p style="color: #333333;">Abre Instagram y pégalo en tu historia usando el sticker de enlace.</p>`,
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

        abrirChallengeCompartido: async function(challengeId) {
            const challenge = this.challenges.find(c => String(c.ID) === String(challengeId));
            
            if (challenge) {
                // Cambiar al tab correcto antes de abrir el modal
                this.tabActual = challenge.ESTADO === 'finalizado' ? 'finalizados' : 'activos';
                
                // Si es finalizado y no tenemos ganadores, cargarlos en paralelo
                if(challenge.ESTADO === 'finalizado' && !this.ganadoresPorChallenge[challengeId]) {
                    // Iniciar carga en paralelo (no bloquea)
                    this.cargarGanadoresChallenge(challengeId);
                }
                
                // Abrir modal inmediatamente
                this.verDetalles(challengeId);
                
                // Limpiar la URL para que no se mantenga el parámetro
                const url = new URL(window.location);
                url.searchParams.delete('share');
                window.history.replaceState({}, document.title, url);
            } else {
                this.notifyError('El challenge que intentas compartir ya no existe o no está disponible');
                // Limpiar la URL aunque haya error
                const url = new URL(window.location);
                url.searchParams.delete('share');
                window.history.replaceState({}, document.title, url);
            }
        },

        getTabIndex() {
            return this.filtrosTabs.indexOf(this.tabActual);
        },

        scrollLeft() {
            const index = this.getTabIndex();

            if (index > 0) {
                this.setTab(this.filtrosTabs[index - 1]);
            } else if (index <= 0){
                this.setTab(this.filtrosTabs[this.filtrosTabs.length -1]);
            }
        },

        scrollRight() {
            const index = this.getTabIndex();

            if (index < this.filtrosTabs.length - 1) {
                this.setTab(this.filtrosTabs[index + 1]);
            } else if (index === this.filtrosTabs.length -1) {
                this.setTab(this.filtrosTabs[0]);
            }
        },

        updateArrowVisibility() {
            const index = this.getTabIndex();

            this.mostrarFlechaIzquierda = index > 0;
            this.mostrarFlechaDerecha = index < this.filtrosTabs.length - 1;
        },

        abrirModalAyuda: function() {
            this.showModalAyuda = true;
            this.tabAyuda = 'video';
            document.body.style.overflow = 'hidden';
        },

        cerrarModalAyuda: function() {
            this.showModalAyuda = false;
            this.tabAyuda = 'video';
            document.body.style.overflow = '';
        },

        toggleMenuLateral() {
            this.menuAbierto = !this.menuAbierto
            this.menuFijado = this.menuAbierto
        },

        abrirPorHover() {
            if (!this.menuFijado) {
                this.menuAbierto = true
            }
        },

        cerrarPorHover() {
            if (!this.menuFijado) {
                this.menuAbierto = false
            }
        },

    },
    beforeDestroy: function() {
        window.removeEventListener('resize', this.updateArrowVisibility);
    }
});
