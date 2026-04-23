axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        secciones: {},
        idioma: idiomasec,
        idiomas: [],
        blogs: [],
        productos: [],
        proyectos: [],
        global_repo: "",
        text_html_ballon: {},
        tipos_opciones: [
        {
            label: 'Texto',
            value: 'texto'
        },
        {
            label: 'HTML',
            value: 'html'
        },
        {
            label: 'Imagen',
            value: 'imagen'
        },
        {
            label: 'Link',
            value: 'link'
        },
        {
            label: 'Blog',
            value: 'blog'
        },
        {
            label: 'Producto',
            value: 'producto'
        },
        {
            label: 'Proyecto',
            value: 'crowfounding'
        },
        {
            label: 'Color',
            value: 'color'
        }],
        gruposDisponibles: [],
        SITIO_ID: null,
        nuevo:
        {
            ID_TIPO: 1,
            PAGINA: '',
            NOMBRE: '',
            KEY: '',
            VALOR: '',
            MODO_GRUPO: 'existente',
            GRUPO_EXISTENTE: null,
            TITULO_AGRUPACION: ''
        },
        erroresNuevo: [],
        editar:
        {
            ID: null,
            NOMBRE: '',
            KEY: '',
            ID_TIPO: 1,
            TITULO_AGRUPACION: ''
        },
        erroresEditar: [],
        estilos_texto: {},
        estilos_fuentes_opciones: [
            'inherit',
            '"Monument", sans-serif',
            'Aeonik',
            'FePlrm',
            'Arial, sans-serif',
            'Helvetica, sans-serif',
            '"Segoe UI", sans-serif',
            'Tahoma, sans-serif',
            '"Times New Roman", serif',
            'Georgia, serif',
            '"Courier New", monospace',
            'Monaco, monospace',
            '"Roboto", sans-serif',
            '"Open Sans", sans-serif',
            '"Montserrat", sans-serif'
        ],
        textos_local: {},
        __drag:
        {
            key: null,
            from: null
        },
        imagen_modal_cargada: false
    },

    mounted: function()
    {
        KTApp.blockPage(
        {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });
        this.global_repo = GLOBAL_PUBLIC_REPO;
        this.obtener_paginas();
        this.$nextTick(() =>
        {
            this.obtener_productos_selects();
            this.obtener_blogs_selects();
            this.obtener_proyectos_selects();
            $('[data-toggle="tooltip"]').tooltip();
            this.resizeAllTextareas();
            $('a.nav-link.pagina[data-toggle="tab"]').on('shown.bs.tab', () =>
            {
                this.$nextTick(() => this.resizeAllTextareas());
            });
            $(document).on('shown.bs.collapse', '.collapse', () =>
            {
                this.$nextTick(() => this.resizeAllTextareas());
            });
            KTApp.unblockPage();
        });
    },

    computed:
    {
        siguienteIndiceGrupo()
        {
            if(!this.secciones || !this.nuevo.PAGINA) return 1;
            let max_agr = 0;
            const grupos = this.secciones[this.nuevo.PAGINA];
            if(Array.isArray(grupos))
            {
                grupos.forEach(g =>
                {
                    if(g && Array.isArray(g) && g.length > 0 && g[0] && g[0].AGRUPACION)
                    {
                        max_agr = Math.max(max_agr, Number(g[0].AGRUPACION) || 0);
                    }
                });
            }
            return max_agr + 1;
        },

        seccionesValidas()
        {
            const validas = {};
            Object.keys(this.secciones).forEach(key =>
            {
                const sec = this.secciones[key];
                if(Array.isArray(sec) && sec.length > 0)
                {
                    const grupos_validos = sec.filter(grp =>
                    {
                        if(!Array.isArray(grp) || grp.length === 0) return false;
                        const primer_elem = grp[0];
                        if(!primer_elem || !primer_elem.ID || !primer_elem.TITULO_AGRUPACION) return false;
                        const registros_validos = grp.filter(reg => reg && reg.ID && reg.TIPO);
                        return registros_validos.length > 0;
                    });
                    if(grupos_validos.length > 0)
                    {
                        validas[key] = grupos_validos;
                    }
                }
            });
            return validas;
        }
    },

    methods:
    {
        isLight(hex)
        {
            const h = this.toHex(hex || '#000000').replace('#', '');
            const r = parseInt(h.slice(0, 2), 16);
            const g = parseInt(h.slice(2, 4), 16);
            const b = parseInt(h.slice(4, 6), 16);
            const lum = 0.2126 * r + 0.7152 * g + 0.0722 * b;
            return lum > 200;
        },

        getTextareaTheme(textColor)
        {
            const light = this.isLight(textColor);
            return {
                bg: light ? '#1f2937' : '#f8fafc',
                border: light ? '#374151' : '#d1d5db'
            };
        },

        resizeAllTextareas()
        {
            try
            {
                const list = this.$el.querySelectorAll('textarea[id^="txt"]');
                list.forEach((el) => this.autoResize(el));
            }
            catch (e)
            {}
        },

        autoResize(el)
        {
            try
            {
                if(!el) return;
                el.style.height = 'auto';
                el.style.height = el.scrollHeight + 'px';
            }
            catch (e)
            {}
        },

        normalizeLF(s)
        {
            return String(s == null ? '' : s).replace(/\r\n/g, '\n');
        },

        normalizeUrl(u)
        {
            const s = String(u || '').trim();
            if(!s) return '';
            try
            {
                const url = new URL(s, window.location.origin);
                let out = url.toString().trim();
                if(out.length > 1 && out.endsWith('/')) out = out.slice(0, -1);
                return out;
            }
            catch (e)
            {
                let out = s;
                if(out.length > 1 && out.endsWith('/')) out = out.slice(0, -1);
                return out;
            }
        },

        readInputVal(id)
        {
            const el = document.getElementById(id);
            if(el && typeof el.value === 'string') return el.value;
            if(window.$)
            {
                const $el = $('#' + id);
                if($el.length) return $el.val();
            }
            return '';
        },

        parseLinkValue(val)
        {
            if(val == null) return {
                texto: '',
                link: ''
            };
            if(typeof val === 'object')
            {
                return {
                    texto: val.texto || '',
                    link: val.link || ''
                };
            }
            const s = String(val).trim();
            if(/^https?:\/\//i.test(s)) return {
                texto: '',
                link: s
            };
            const pipe = s.split('|');
            if(pipe.length === 2 && /^https?:\/\//i.test(pipe[1].trim()))
            {
                return {
                    texto: pipe[0].trim(),
                    link: pipe[1].trim()
                };
            }
            try
            {
                const o = JSON.parse(s);
                return {
                    texto: (o && o.texto) ? String(o.texto) : '',
                    link: (o && o.link) ? String(o.link) : ''
                };
            }
            catch (e)
            {
                return {
                    texto: '',
                    link: s
                };
            }
        },

        async archivarSeccion(id)
        {
            if(!id) return toastr && toastr.error('ID inválido');
            const
            {
                isConfirmed
            } = await Swal.fire(
            {
                title: '¿Archivar esta sección?',
                text: 'Esta acción la ocultará del sitio.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, archivar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            const url = `${GLOBAL_APISERVER}/private/website/archivar/${id}`;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Archivando sección…'
            });
            try
            {
                const resp = await axios.put(url);
                if(resp.data && resp.data.ok)
                {
                    toastr && toastr.success('Sección archivada.');
                    this.obtener_paginas();
                }
                else
                {
                    const msg = (resp.data && (resp.data.error || resp.data.message)) || 'No se pudo archivar';
                    toastr && toastr.error(msg);
                }
            }
            catch (err)
            {
                toastr && toastr.error('Error al archivar la sección.');
            }
            finally
            {
                KTApp.unblockPage();
            }
        },

        async desarchivarSeccion(id)
        {
            if(!id) return toastr && toastr.error('ID inválido');
            const
            {
                isConfirmed
            } = await Swal.fire(
            {
                title: '¿Desarchivar esta sección?',
                text: 'Esta acción la volverá a mostrar en el sitio.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, desarchivar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            const url = `${GLOBAL_APISERVER}/private/website/desarchivar/${id}`;
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Desarchivando sección…'
            });
            try
            {
                const resp = await axios.put(url);
                if(resp.data && resp.data.ok)
                {
                    toastr && toastr.success('Sección desarchivada.');
                    this.obtener_paginas();
                }
                else
                {
                    const msg = (resp.data && (resp.data.error || resp.data.message)) || 'No se pudo desarchivar';
                    toastr && toastr.error(msg);
                }
            }
            catch (err)
            {
                toastr && toastr.error('Error al desarchivar la sección.');
            }
            finally
            {
                KTApp.unblockPage();
            }
        },

        async archivarGrupo(paginaKey, tituloAgrupacion)
        {
            const titulo = (tituloAgrupacion || '').trim();
            const pagina = (paginaKey || '').trim();
            const idioma = (this.idioma || '').trim();
            if(!titulo) return toastr && toastr.error('No se pudo determinar el título de la agrupación.');
            const
            {
                isConfirmed
            } = await Swal.fire(
            {
                title: '¿Archivar grupo completo?',
                text: `Se archivará "${titulo}" y todos sus registros.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, archivar grupo',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            const url = `${GLOBAL_APISERVER}/private/website/archivar-grupo`;
            const payload = {
                titulo_agrupacion: titulo,
                pagina,
                idioma
            };
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Archivando grupo…'
            });
            try
            {
                const resp = await axios.put(url, payload);
                if(resp.data && resp.data.ok)
                {
                    const n = resp.data.actualizados || 0;
                    toastr && toastr.success(`Agrupación archivada. Registros afectados: ${n}.`);
                    this.obtener_paginas();
                }
                else
                {
                    const msg = (resp.data && (resp.data.error || resp.data.message)) || 'No se pudo archivar';
                    toastr && toastr.error(msg);
                }
            }
            catch (err)
            {
                toastr && toastr.error('Error al archivar la agrupación.');
            }
            finally
            {
                KTApp.unblockPage();
            }
        },

        async desarchivarGrupo(paginaKey, tituloAgrupacion)
        {
            const titulo = (tituloAgrupacion || '').trim();
            const pagina = (paginaKey || '').trim();
            const idioma = (this.idioma || '').trim();
            if(!titulo) return toastr && toastr.error('No se pudo determinar el título de la agrupación.');
            const
            {
                isConfirmed
            } = await Swal.fire(
            {
                title: '¿Desarchivar grupo completo?',
                text: `Se desarchivará "${titulo}" y todos sus registros.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, desarchivar grupo',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!isConfirmed) return;
            const url = `${GLOBAL_APISERVER}/private/website/desarchivar-grupo`;
            const payload = {
                titulo_agrupacion: titulo,
                pagina,
                idioma
            };
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Desarchivando grupo…'
            });
            try
            {
                const resp = await axios.put(url, payload);
                if(resp.data && resp.data.ok)
                {
                    const n = resp.data.actualizados || 0;
                    toastr && toastr.success(`Agrupación desarchivada. Registros afectados: ${n}.`);
                    this.obtener_paginas();
                }
                else
                {
                    const msg = (resp.data && (resp.data.error || resp.data.message)) || 'No se pudo desarchivar';
                    toastr && toastr.error(msg);
                }
            }
            catch (err)
            {
                toastr && toastr.error('Error al desarchivar la agrupación.');
            }
            finally
            {
                KTApp.unblockPage();
            }
        },

        toHex(c)
        {
            if(c == null) return '#000000';
            let s = String(c).trim();
            if(s[0] === '#')
            {
                s = s.replace(/[^#0-9a-fA-F]/g, '');
                if(s.length === 4)
                {
                    s = '#' + s[1] + s[1] + s[2] + s[2] + s[3] + s[3];
                }
                if(s.length === 7) return s.toUpperCase();
                return '#000000';
            }
            if(/^[0-9a-f]{3}$/i.test(s))
            {
                return ('#' + s.split('').map(ch => ch + ch).join('')).toUpperCase();
            }
            if(/^[0-9a-f]{6}$/i.test(s))
            {
                return ('#' + s).toUpperCase();
            }
            const m = s.match(/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i);
            if(m)
            {
                const clamp = n => Math.max(0, Math.min(255, parseInt(n, 10) || 0));
                const r = clamp(m[1]).toString(16).padStart(2, '0');
                const g = clamp(m[2]).toString(16).padStart(2, '0');
                const b = clamp(m[3]).toString(16).padStart(2, '0');
                return ('#' + r + g + b).toUpperCase();
            }
            return '#000000';
        },

        getAgrupacionNumber(agrupacion)
        {
            if(!Array.isArray(agrupacion)) return null;
            for(const r of agrupacion)
            {
                const n = Number(r && r.AGRUPACION);
                if(!Number.isNaN(n) && n > 0) return n;
            }
            return null;
        },

        toDbLang(inLang)
        {
            const v = String(inLang || '').trim().toUpperCase();
            if(v === 'ES' || v === 'ESP') return 'ESP';
            if(v === 'EN' || v === 'ENG' || v === 'ING') return 'ENG';
            return 'ESP';
        },

        buildReorderScope(paginaKey)
        {
            return {
                id_sitio: this.SITIO_ID,
                pagina: (paginaKey || '').trim(),
                idioma: (this.idioma || '').trim()
            };
        },

        moverGrupoUp(paginaKey, index)
        {
            const grupos = this.secciones[paginaKey] || [];
            if(!Array.isArray(grupos) || index <= 0) return;
            const payload = {
                ...this.buildReorderScope(paginaKey),
                action: 'up',
                group_index: index + 1
            };
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Reordenando…'
            });
            axios.post(`${GLOBAL_APISERVER}/private/website/reorder_agrupaciones/`, payload)
                .then(resp =>
                {
                    KTApp.unblockPage();
                    if(resp.data && resp.data.response === 'success')
                    {
                        this.swapLocalOrden(paginaKey, index, index - 1);
                        toastr && toastr.success('Agrupación subida.');
                        this.obtener_paginas();
                    }
                    else
                    {
                        const msg = (resp.data && resp.data.message) || 'No se pudo reordenar';
                        toastr && toastr.error(msg);
                    }
                })
                .catch(err =>
                {
                    KTApp.unblockPage();
                    toastr && toastr.error('Error al reordenar (up).');
                });
        },

        moverGrupoDown(paginaKey, index)
        {
            const grupos = this.secciones[paginaKey] || [];
            if(!Array.isArray(grupos) || index >= grupos.length - 1) return;
            const payload = {
                ...this.buildReorderScope(paginaKey),
                action: 'down',
                group_index: index + 1
            };
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Reordenando…'
            });
            axios.post(`${GLOBAL_APISERVER}/private/website/reorder_agrupaciones/`, payload)
                .then(resp =>
                {
                    KTApp.unblockPage();
                    if(resp.data && resp.data.response === 'success')
                    {
                        this.swapLocalOrden(paginaKey, index, index + 1);
                        toastr && toastr.success('Agrupación bajada.');
                        this.obtener_paginas();
                    }
                    else
                    {
                        const msg = (resp.data && resp.data.message) || 'No se pudo reordenar';
                        toastr && toastr.error(msg);
                    }
                })
                .catch(err =>
                {
                    KTApp.unblockPage();
                    toastr && toastr.error('Error al reordenar (down).');
                });
        },

        onDragStartGroup(key, index, evt)
        {
            if(!this.__drag) this.__drag = {
                key: null,
                from: null
            };
            this.__drag.key = key;
            this.__drag.from = index;
            if(evt && evt.dataTransfer)
            {
                evt.dataTransfer.effectAllowed = 'move';
                evt.dataTransfer.setData('text/plain', String(index));
            }
        },

        onDragOverGroup(key, index, evt)
        {
            if(evt && evt.preventDefault) evt.preventDefault();
        },

        onDropGroup(key, toIndex, evt)
        {
            const sec_key = this.__drag && this.__drag.key;
            const from_index = this.__drag && this.__drag.from;
            try
            {
                if(evt && evt.preventDefault) evt.preventDefault();
                if(sec_key !== key || from_index === null || from_index === toIndex) return;
                const lista = this.secciones[sec_key];
                if(!Array.isArray(lista)) return;
                const moved = lista.splice(from_index, 1)[0];
                lista.splice(toIndex, 0, moved);
                this.__drag.key = null;
                this.__drag.from = null;
                const payload = {
                    ...this.buildReorderScope(sec_key),
                    action: 'move_to',
                    group_index: from_index + 1,
                    target_index: toIndex + 1
                };
                KTApp.blockPage(
                {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Reordenando…'
                });
                axios.post(`${GLOBAL_APISERVER}/private/website/reorder_agrupaciones/`, payload)
                    .then(resp =>
                    {
                        KTApp.unblockPage();
                        if(resp.data && resp.data.response === 'success')
                        {
                            toastr && toastr.success('Orden actualizado.');
                            this.obtener_paginas();
                        }
                        else
                        {
                            const msg = (resp.data && resp.data.message) || 'No se pudo reordenar';
                            toastr && toastr.error(msg);
                        }
                    })
                    .catch(err =>
                    {
                        KTApp.unblockPage();
                        toastr && toastr.error('Error al reordenar (drag & drop).');
                    });
            }
            catch (e)
            {
                toastr && toastr.error('Error al reordenar');
            }
        },

        swapLocalOrden(paginaKey, from_index, toIndex)
        {
            try
            {
                const arr = this.secciones[paginaKey];
                if(!Array.isArray(arr)) return;
                const moved = arr.splice(from_index, 1)[0];
                arr.splice(toIndex, 0, moved);
            }
            catch (e)
            {}
        },

        siguienteIndiceGrupoCalc(pagina)
        {
            let max_agr = 0;
            if(pagina && Array.isArray(this.secciones[pagina]))
            {
                this.secciones[pagina].forEach(grp =>
                {
                    if(grp && Array.isArray(grp) && grp.length > 0 && grp[0])
                    {
                        max_agr = Math.max(max_agr, Number(grp[0].AGRUPACION || 0));
                    }
                });
            }
            return max_agr + 1;
        },

        ensureTextStyle(id)
        {
            if(!this.estilos_texto[id])
            {
                this.$set(this.estilos_texto, id,
                {
                    size: 14,
                    color: '#000000'
                });
            }
            return this.estilos_texto[id];
        },

        abrirModalNuevo()
        {
            const tab_activa = this.$el.querySelector(".nav-link.pagina.active > span");
            let key_activa = tab_activa ? tab_activa.textContent : '';
            if(!key_activa)
            {
                const primera_key = Object.keys(this.seccionesValidas)[0];
                key_activa = primera_key || '';
            }
            this.nuevo.PAGINA = key_activa || '';
            this.gruposDisponibles = [];
            if(key_activa && Array.isArray(this.secciones[key_activa]))
            {
                const grupos = this.secciones[key_activa];
                grupos.forEach(grp =>
                {
                    if(grp && Array.isArray(grp) && grp.length > 0 && grp[0])
                    {
                        const agr = Number(grp[0].AGRUPACION || 0);
                        const tit = grp[0].TITULO_AGRUPACION || ('Grupo ' + agr);
                        this.gruposDisponibles.push(
                        {
                            agrupacion: agr,
                            titulo: tit
                        });
                    }
                });
            }
            this.nuevo.ID_TIPO = 1;
            this.nuevo.NOMBRE = '';
            this.nuevo.KEY = '';
            this.nuevo.VALOR = '';
            this.$nextTick(() =>
            {
                const img_prev = document.getElementById('img-nuevo');
                if(img_prev)
                {
                    img_prev.src = 'assets/images/sin-imagen.jpg';
                }
            });
            if(this.gruposDisponibles.length)
            {
                this.nuevo.MODO_GRUPO = 'existente';
                this.nuevo.GRUPO_EXISTENTE = this.gruposDisponibles[0].agrupacion;
                this.nuevo.TITULO_AGRUPACION = '';
            }
            else
            {
                this.nuevo.MODO_GRUPO = 'nuevo';
                this.nuevo.GRUPO_EXISTENTE = null;
                this.nuevo.TITULO_AGRUPACION = '';
            }
            this.erroresNuevo = [];
            $('#modal-nueva-seccion').modal('show');
        },

        validarNuevo()
        {
            const errs = [];
            if(!this.nuevo.ID_TIPO) errs.push('El Tipo es requerido.');
            if(!this.nuevo.PAGINA) errs.push('La Página es requerida.');
            if(!this.nuevo.NOMBRE) errs.push('El Título es requerido.');
            if(!this.nuevo.KEY) errs.push('La Clave es requerida.');
            if(!this.nuevo.VALOR && this.nuevo.VALOR !== 0) errs.push('El Contenido es requerido.');
            if(this.nuevo.MODO_GRUPO === 'existente')
            {
                if(this.nuevo.GRUPO_EXISTENTE === null || this.nuevo.GRUPO_EXISTENTE === undefined)
                {
                    errs.push('Debes seleccionar un grupo existente.');
                }
            }
            else
            if(this.nuevo.MODO_GRUPO === 'nuevo')
            {
                if(!this.nuevo.TITULO_AGRUPACION) errs.push('Debes especificar el nombre del nuevo grupo.');
            }
            return errs;
        },

        submitNuevo()
        {
            if(!this.SITIO_ID)
            {
                toastr && toastr.error('No se pudo determinar el sitio. Intente recargar la página.');
                return;
            }
            this.erroresNuevo = this.validarNuevo();
            if(this.erroresNuevo.length)
            {
                if(typeof toastr !== 'undefined') toastr.error('Revisa los campos requeridos.');
                return;
            }
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Guardando...'
            });
            let AGRUPACION, TITULO_AGRUPACION;
            if(this.nuevo.MODO_GRUPO === 'existente')
            {
                AGRUPACION = Number(this.nuevo.GRUPO_EXISTENTE);
                const gsel = this.gruposDisponibles.find(g => g.agrupacion === AGRUPACION);
                TITULO_AGRUPACION = gsel ? gsel.titulo : ('Grupo ' + AGRUPACION);
            }
            else
            {
                AGRUPACION = this.siguienteIndiceGrupoCalc(this.nuevo.PAGINA);
                TITULO_AGRUPACION = this.nuevo.TITULO_AGRUPACION;
            }
            const payload = {
                ID_SITIO: this.SITIO_ID,
                ID_TIPO: Number(this.nuevo.ID_TIPO),
                PAGINA: this.nuevo.PAGINA,
                NOMBRE: this.nuevo.NOMBRE,
                KEY: this.nuevo.KEY,
                VALOR: this.nuevo.VALOR,
                AGRUPACION: AGRUPACION,
                TITULO_AGRUPACION: TITULO_AGRUPACION,
                IDIOMA: this.toDbLang(this.idioma)
            };
            axios.post(`${GLOBAL_APISERVER}/private/website/seccion/`, payload)
                .then(resp =>
                {
                    KTApp.unblockPage();
                    if(resp.data && resp.data.response === 'success')
                    {
                        toastr && toastr.success('Sección creada correctamente.');
                        $('#modal-nueva-seccion').modal('hide');
                        this.obtener_paginas();
                    }
                    else
                    {
                        const msg = (resp.data && resp.data.message) ? JSON.stringify(resp.data.message) : 'Error desconocido';
                        toastr && toastr.error('No se pudo crear la sección: ' + msg);
                    }
                })
                .catch(err =>
                {
                    KTApp.unblockPage();
                    toastr && toastr.error('Error al crear la sección.');
                });
        },

        obtener_paginas: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/website/v2/?idioma=${this.idioma}`)
                .then(response =>
                {
                    if(response.data && response.data.response === "error") return;
                    if(response.data.meta && response.data.meta.id_sitio)
                    {
                        this.SITIO_ID = response.data.meta.id_sitio;
                    }
                    else
                    {
                        toastr && toastr.error('No se pudo determinar el sitio. Contacte al administrador.');
                        return;
                    }
                    const raw_secciones = response.data.data ||
                    {};
                    this.idiomas = response.data.idiomas || [];
                    if(Object.keys(raw_secciones).length === 0)
                    {
                        this.secciones = {};
                        return;
                    }
                    const secciones_limpias = {};
                    Object.keys(raw_secciones).forEach(pag =>
                    {
                        let grupos = raw_secciones[pag];
                        if(!Array.isArray(grupos))
                        {
                            grupos = Object.keys(grupos).map(k => grupos[k]);
                        }
                        const grupos_validos = grupos.filter(grp =>
                        {
                            if(!Array.isArray(grp) || grp.length === 0) return false;
                            const primer_elem = grp[0];
                            if(!primer_elem || !primer_elem.ID || !primer_elem.TITULO_AGRUPACION) return false;
                            const registros_validos = grp.filter(reg => reg && reg.ID && reg.TIPO);
                            return registros_validos.length > 0;
                        }).map(grp =>
                        {
                            return grp.filter(reg => reg && reg.ID && reg.TIPO);
                        });
                        if(grupos_validos.length > 0)
                        {
                            secciones_limpias[pag] = grupos_validos;
                            grupos_validos.forEach(grp =>
                            {
                                grp.forEach(reg =>
                                {
                                    if(reg.TIPO === 'texto')
                                    {
                                        const id = reg.ID;
                                        const size = Number(reg.TAMANO) || 14;
                                        const color = this.toHex(reg.COLOR || '#000000');
                                        this.$set(this.estilos_texto, id,
                                        {
                                            size,
                                            color
                                        });
                                        this.$set(this.textos_local, id, reg.VALOR == null ? '' : String(reg.VALOR));
                                    }
                                    if(reg.TIPO === 'color')
                                    {
                                        reg.VALOR = this.toHex(reg.VALOR || '#000000');
                                    }
                                    if(reg.ARCHIVADO === null || reg.ARCHIVADO === undefined)
                                    {
                                        reg.ARCHIVADO = 0;
                                    }
                                });
                            });
                        }
                    });
                    this.secciones = secciones_limpias;
                    this.$nextTick(() => this.resizeAllTextareas());
                })
                .catch(error =>
                {
                    toastr && toastr.error('Error al cargar las secciones.');
                });
        },

        obtener_productos_selects: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/ecommerce/productos_activos/`)
                .then(response =>
                {
                    if(response.data.data)
                    {
                        this.productos = response.data.data;
                    }
                    else
                    {
                        this.productos = response.data;
                    }
                    $(".select-search-producto").select2();
                })
                .catch(error =>
                {});
        },

        obtener_blogs_selects: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/blog/articulos/`)
                .then(response =>
                {
                    this.blogs = response.data.data;
                    $(".select-search-blog").select2();
                })
                .catch(error =>
                {});
        },

        obtener_proyectos_selects: function()
        {
            axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyectos/`)
                .then(response =>
                {
                    this.proyectos = response.data.data;
                    $(".select-search-proyecto").select2();
                })
                .catch(error =>
                {});
        },

        onDragOver: function(evt)
        {
            evt.preventDefault();
            const dropzone = document.getElementById('dropzone-upload-imagen');
            if(dropzone)
            {
                dropzone.classList.add('dragover');
            }
        },

        onDragLeave: function(evt)
        {
            evt.preventDefault();
            const dropzone = document.getElementById('dropzone-upload-imagen');
            if(dropzone)
            {
                dropzone.classList.remove('dragover');
            }
        },

        onDropFile: function(evt)
        {
            evt.preventDefault();
            evt.stopPropagation();
            const dropzone = document.getElementById('dropzone-upload-imagen');
            if(dropzone)
            {
                dropzone.classList.remove('dragover');
            }
            const files = evt.dataTransfer.files;
            if(files && files.length > 0)
            {
                const file = files[0];
                if(!file.type.startsWith('image/'))
                {
                    toastr && toastr.error('Solo se permiten archivos de imagen.');
                    return;
                }
                const fakeEvent = {
                    target:
                    {
                        files: [file]
                    }
                };
                this.handleFileUploadModal(fakeEvent);
            }
        },

        listener_btn_upload_modal: function(id, size)
        {
            let imgid = "";
            if(id === 'NUEVO')
            {
                imgid = "#img-nuevo";
            }
            else
            {
                if(size)
                {
                    imgid = "#img-" + id + "-" + size;
                }
                else
                {
                    imgid = "#img-" + id;
                }
            }
            const img_src = $(imgid).attr("src") || "assets/images/sin-imagen.jpg";
            $("#uploaderImagenImg").attr("src", img_src);
            $("#uploaderImagenImg").removeAttr("data-filename");
            $("#fileInputModal").val("");
            $("#btn-modal-upload-aceptar").attr("img_target", imgid);
            this.imagen_modal_cargada = false;
            this.$nextTick(() =>
            {
                const dropzone = document.getElementById('dropzone-upload-imagen');
                if(dropzone)
                {
                    dropzone.classList.remove('dragover');
                }
            });
            $("#modal-upload").modal("show");
        },

        handleFileUploadModal: async function(evt)
        {
            try
            {
                const file = (evt && evt.target && evt.target.files && evt.target.files[0]) || null;
                if(!file)
                {
                    return;
                }
                if(!file.type.startsWith('image/'))
                {
                    await Swal.fire(
                    {
                        title: 'Archivo no válido',
                        text: 'Solo se permiten archivos de imagen (JPG, PNG, GIF, WEBP).',
                        icon: 'error',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                const fd = new FormData();
                fd.append('myFile', file);
                const url = `${GLOBAL_APISERVER}/public/repository/upload/`;
                KTApp.blockPage(
                {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Subiendo imagen...'
                });
                const resp = await axios.post(url, fd,
                {
                    headers:
                    {
                        token: GLOBAL_TOKEN,
                        'Content-Type': 'multipart/form-data'
                    }
                });
                KTApp.unblockPage();
                const data = resp && resp.data ? resp.data :
                {};
                if(data.response === 'ok' || data.response === 'success')
                {
                    const filename = data.filename || data.file || '';
                    if(!filename)
                    {
                        toastr && toastr.error('No se recibió el nombre de archivo desde el servidor.');
                        return;
                    }
                    const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
                    const nueva_url = repo + "/" + filename + "?t=" + Date.now();
                    $("#uploaderImagenImg").attr("src", nueva_url);
                    $("#uploaderImagenImg").attr("data-filename", filename);
                    this.imagen_modal_cargada = true;
                    toastr && toastr.success('Imagen cargada. Haz clic en "Aceptar" para confirmar.');
                }
                else
                {
                    await Swal.fire(
                    {
                        title: 'Error al subir',
                        text: data.message || 'Error al subir la imagen.',
                        icon: 'error',
                        confirmButtonText: 'Entendido'
                    });
                }
            }
            catch(err)
            {
                KTApp.unblockPage();
                await Swal.fire(
                {
                    title: 'Error',
                    text: 'Ocurrió un error al subir la imagen. Por favor, inténtalo de nuevo.',
                    icon: 'error',
                    confirmButtonText: 'Entendido'
                });
            }
        },

        listener_btn_upload_aceptar: async function()
        {
            const filename = $("#uploaderImagenImg").attr("data-filename");
            const img_target = $("#btn-modal-upload-aceptar").attr("img_target");
            if(!filename || !img_target)
            {
                await Swal.fire(
                {
                    title: 'Sin imagen',
                    text: 'No se ha seleccionado ninguna imagen.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
            const nueva_url = repo + "/" + filename + "?t=" + Date.now();
            $(img_target).attr("src", nueva_url);
            $(img_target).attr("data-updated", "true");
            $(img_target).attr("data-filename", filename);
            $("#modal-upload").modal("hide");
            toastr && toastr.success('Imagen actualizada. Haz clic en "Guardar" para confirmar los cambios.');
        },


        subir_imagen_nuevo: function(evt)
        {
            try
            {
                const file = (evt && evt.target && evt.target.files && evt.target.files[0]) || null;
                if(!file) return;
                const fd = new FormData();
                fd.append('myFile', file);
                const url = `${GLOBAL_APISERVER}/public/repository/upload/`;
                KTApp.blockPage(
                {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Subiendo imagen...'
                });
                axios.post(url, fd, { headers: { token: GLOBAL_TOKEN, 'Content-Type': 'multipart/form-data' } })
                    .then(resp =>
                    {
                        KTApp.unblockPage();
                        const data = resp && resp.data ? resp.data :
                        {};
                        const filename = data.filename || data.file || data.path || '';
                        if(!filename)
                        {
                            toastr && toastr.error('No se recibió el nombre de archivo desde el servidor.');
                            return;
                        }
                        this.nuevo.VALOR = String(filename);
                        const repo = (this.global_repo || GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
                        const img_prev = document.getElementById('img-nuevo');
                        if(img_prev) img_prev.src = repo + '/' + filename;
                        if(this.$refs.fileNuevo) this.$refs.fileNuevo.value = '';
                        toastr && toastr.success('Imagen cargada correctamente.');
                    })
                    .catch(err =>
                    {
                        KTApp.unblockPage();
                        toastr && toastr.error('Error al subir la imagen.');
                    });
            }
            catch (e)
            {
                KTApp.unblockPage();
                toastr && toastr.error('Error al subir la imagen.');
            }
        },

        generar_ballon_editor: function(id, data)
        {
            this.$nextTick(() =>
            {
                try
                {
                    if(this.text_html_ballon[id]) return;
                    const el = document.querySelector(id);
                    if(!el) return;
                    if(el.getAttribute('data-editor-initialized') === '1') return;
                    el.setAttribute('data-editor-initialized', '1');
                    BalloonEditor
                        .create(el,
                        {
                            initialData: data
                        })
                        .then(editor =>
                        {
                            this.$set(this.text_html_ballon, id, editor);
                        })
                        .catch(error =>
                        {
                            el.removeAttribute('data-editor-initialized');
                        });
                }
                catch (e)
                {}
            });
        },

        guardar_cambios: function(id, value, tipo)
        {
            const ENDPOINT = `${GLOBAL_APISERVER}/private/website/seccion/`;
            let payload;
            switch(tipo)
            {
                case "texto":
                {
                    const style = this.ensureTextStyle(id);
                    style.color = this.toHex(style.color);
                    style.size = Number(style.size) || 14;
                    const raw = this.textos_local[id] == null ? '' : String(this.textos_local[id]);
                    payload = {
                        ID: id,
                        VALOR: raw,
                        TAMANO: style.size,
                        COLOR: style.color
                    };
                    break;
                }
                case "color":
                {
                    const hex = this.toHex(($(value).val() || ''));
                    payload = {
                        ID: id,
                        VALOR: hex
                    };
                    break;
                }
                case "html":
                    payload = {
                        ID: id,
                        VALOR: this.text_html_ballon[value].getData()
                    };
                    break;
                case "imagen":
                {
                    const imgid = "#img-" + id;
                    let val = $(imgid).attr("data-filename") || "";
                    if(!val)
                    {
                        const img_src = $(imgid).attr("src") || "";
                        val = img_src;
                        const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
                        if(val.startsWith(repo + '/'))
                        {
                            val = val.substring(repo.length + 1);
                        }
                        else if(val.startsWith(repo))
                        {
                            val = val.substring(repo.length);
                        }
                        else if(val.indexOf('/') >= 0)
                        {
                            const parts = val.split('/');
                            val = parts[parts.length - 1];
                        }
                    }
                    payload = {
                        ID: id,
                        VALOR: val
                    };
                    break;
                }
                case "link":
                {
                    const tSel = value + 'texto-' + id;
                    const lSel = value + 'link-' + id;
                    const texto_el = document.getElementById(tSel.replace('#', '')) || null;
                    const link_el = document.getElementById(lSel.replace('#', '')) || null;
                    const str_texto = texto_el ? (texto_el.value || '') :
                        (typeof $ !== 'undefined' && $(tSel).length ? ($(tSel).val() || '') : '');
                    const str_link = link_el ? (link_el.value || '') :
                        (typeof $ !== 'undefined' && $(lSel).length ? ($(lSel).val() || '') : '');
                    payload = {
                        ID: id,
                        VALOR: str_link
                    };
                    break;
                }
                case "blog":
                case "productos":
                case "proyectos":
                    payload = {
                        ID: id,
                        VALOR: $(value).val()
                    };
                    break;
                default:
                    return toastr.error("Algo salió mal");
            }
            axios.put(ENDPOINT, payload)
                .then(response =>
                {
                    const ok = (response.data && response.data.response === "success");
                    const warn = (response.data && response.data.response === "warning");
                    if(ok || warn)
                    {
                        outer: for(const pag of Object.keys(this.secciones))
                        {
                            const grupos = this.secciones[pag];
                            if(!Array.isArray(grupos)) continue;
                            for(const grp of grupos)
                            {
                                if(!Array.isArray(grp)) continue;
                                for(const reg of grp)
                                {
                                    if(reg && reg.ID === id)
                                    {
                                        if(tipo === 'texto')
                                        {
                                            reg.VALOR = payload.VALOR;
                                            reg.TAMANO = payload.TAMANO;
                                            reg.COLOR = payload.COLOR;
                                            this.textos_local[id] = payload.VALOR;
                                            if(this.estilos_texto[id])
                                            {
                                                this.estilos_texto[id].size = payload.TAMANO;
                                                this.estilos_texto[id].color = this.toHex(payload.COLOR);
                                            }
                                        }
                                        else if(tipo === 'imagen')
                                        {
                                            reg.VALOR = payload.VALOR;
                                            const imgid = "#img-" + id;
                                            $(imgid).attr("data-filename", payload.VALOR);
                                        }
                                        else if(tipo === 'color')
                                        {
                                            reg.VALOR = payload.VALOR;
                                        }
                                        else if(tipo === 'html')
                                        {
                                            reg.VALOR = payload.VALOR;
                                        }
                                        else if(tipo === 'link')
                                        {
                                            reg.VALOR = payload.VALOR;
                                        }
                                        else if(tipo === 'blog' || tipo === 'productos' || tipo === 'proyectos')
                                        {
                                            reg.VALOR = payload.VALOR;
                                        }
                                        break outer;
                                    }
                                }
                            }
                        }
                        if(ok)
                        {
                            toastr && toastr.success("Guardado correctamente", "CORRECTO");
                        }
                        else
                        {
                            toastr && toastr.warning(response.data.message || "Sin cambios", "ADVERTENCIA");
                        }
                    }
                    else
                    {
                        toastr && toastr.error((response.data && response.data.message) || "Error al guardar", "ERROR");
                    }
                })
                .catch(error =>
                {
                    toastr && toastr.error("Error al guardar", "ERROR");
                });
        },

        guardar_todo: async function()
        {
            const tab_activa = this.$el.querySelector(".nav-link.pagina.active > span");
            if(!tab_activa)
            {
                await Swal.fire(
                {
                    title: 'Sin sección activa',
                    text: 'No se ha seleccionado ninguna sección para guardar.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const seccion = tab_activa.textContent;
            if(!this.secciones[seccion] || !Array.isArray(this.secciones[seccion]))
            {
                await Swal.fire(
                {
                    title: 'Sección inválida',
                    text: 'La sección seleccionada no contiene datos válidos.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            let flag_reload = 0;
            let cambios_detectados = 0;
            for(let i = 0; i < this.secciones[seccion].length; i++)
            {
                const grupo = this.secciones[seccion][i];
                if(!Array.isArray(grupo) || grupo.length === 0) continue;
                for(let j = 0; j < grupo.length; j++)
                {
                    const reg = grupo[j];
                    if(!reg || !reg.ID || !reg.TIPO) continue;
                    if(reg.TIPO === 'texto')
                    {
                        const txt_ui = this.textos_local[reg.ID] == null ? '' : String(this.textos_local[reg.ID]);
                        const txt_bd = (reg.VALOR == null ? '' : reg.VALOR);
                        const est = this.ensureTextStyle(reg.ID);
                        const ui_size = Number(est.size) || 14;
                        const ui_color = this.toHex(est.color);
                        const bd_size = Number(reg.TAMANO) || 14;
                        const bd_color = this.toHex(reg.COLOR || '#000000');
                        const text_changed = this.normalizeLF(txt_ui) !== this.normalizeLF(txt_bd);
                        const size_changed = bd_size !== ui_size;
                        const color_changed = bd_color !== ui_color;
                        if(text_changed || size_changed || color_changed)
                        {
                            this.guardar_cambios(reg.ID, '#txt' + reg.ID, 'texto');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'html')
                    {
                        const editor = this.text_html_ballon['#textarea_baloon' + reg.ID];
                        const ui_val = editor ? editor.getData() : '';
                        if((reg.VALOR || '') !== ui_val)
                        {
                            this.guardar_cambios(reg.ID, '#textarea_baloon' + reg.ID, 'html');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'imagen')
                    {
                        const imgid = "#img-" + reg.ID;
                        let value = $(imgid).attr("data-filename") || "";
                        if(!value)
                        {
                            const img_src = $(imgid).attr("src") || "";
                            value = img_src;
                            const repo = (GLOBAL_PUBLIC_REPO || '').replace(/\/+$/, '');
                            if(value.startsWith(repo + '/'))
                            {
                                value = value.substring(repo.length + 1);
                            }
                            else if(value.startsWith(repo))
                            {
                                value = value.substring(repo.length);
                            }
                            else if(value.indexOf('/') >= 0)
                            {
                                const parts = value.split('/');
                                value = parts[parts.length - 1];
                            }
                        }
                        const bd_val = (reg.VALOR || '').trim();
                        const ui_val = value.trim();
                        if(bd_val !== ui_val || $(imgid).attr("data-updated") === "true")
                        {
                            this.guardar_cambios(reg.ID, '', 'imagen');
                            $(imgid).removeAttr("data-updated");
                            $(imgid).removeAttr("data-filename");
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'link')
                    {
                        const ori = this.parseLinkValue(reg.VALOR);
                        const linkmod_raw = this.readInputVal('txt-link-' + reg.ID);
                        const ori_norm = this.normalizeUrl(ori.link);
                        const mod_norm = this.normalizeUrl(linkmod_raw);
                        if(ori_norm !== mod_norm)
                        {
                            this.guardar_cambios(reg.ID, '#txt-', 'link');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'blog')
                    {
                        const ui_val = $('#select-blog-' + reg.ID).val();
                        if((reg.VALOR || '') !== ui_val)
                        {
                            this.guardar_cambios(reg.ID, '#select-blog-' + reg.ID, 'blog');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'producto')
                    {
                        const ui_val = $('#select-producto-' + reg.ID).val();
                        if((reg.VALOR || '') !== ui_val)
                        {
                            this.guardar_cambios(reg.ID, '#select-producto-' + reg.ID, 'productos');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'crowfounding')
                    {
                        const ui_val = $('#select-proyecto-' + reg.ID).val();
                        if((reg.VALOR || '') !== ui_val)
                        {
                            this.guardar_cambios(reg.ID, '#select-proyecto-' + reg.ID, 'proyectos');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                    else if(reg.TIPO === 'color')
                    {
                        const ui_val = this.toHex(($('#color' + reg.ID).val() || ''));
                        const bd_val = this.toHex(reg.VALOR || '#000000');
                        if(bd_val !== ui_val)
                        {
                            $('#color' + reg.ID).val(ui_val);
                            this.guardar_cambios(reg.ID, '#color' + reg.ID, 'color');
                            cambios_detectados++;
                            flag_reload = 1;
                        }
                    }
                }
            }
            if(!flag_reload)
            {
                await Swal.fire(
                {
                    title: 'Sin cambios',
                    text: 'No se han detectado cambios para guardar.',
                    icon: 'info',
                    confirmButtonText: 'Entendido'
                });
            }
            else
            {
                await Swal.fire(
                {
                    title: '¡Cambios guardados!',
                    text: `Se han guardado ${cambios_detectados} cambio${cambios_detectados !== 1 ? 's' : ''} correctamente.`,
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                });
            }
        },

        cambiar_idioma: function()
        {
            location.href = `./?view=website-editar&menu=website-editar&idiomasec=${this.idioma}`;
        },

        abrirModalEditar: function(registro)
        {
            this.editar.ID = registro.ID;
            this.editar.NOMBRE = registro.NOMBRE;
            this.editar.KEY = registro.KEY;
            this.editar.ID_TIPO = this.tipos_opciones.findIndex(t => t.value === registro.TIPO) + 1;
            this.editar.TITULO_AGRUPACION = registro.TITULO_AGRUPACION;
            this.erroresEditar = [];
            $('#modal-editar-seccion').modal('show');
        },

        validarEditar: function()
        {
            const errs = [];
            if(!this.editar.ID) errs.push('ID no válido.');
            if(!this.editar.NOMBRE) errs.push('El Título es requerido.');
            if(!this.editar.KEY) errs.push('La Clave es requerida.');
            if(!this.editar.ID_TIPO) errs.push('El Tipo es requerido.');
            if(!this.editar.TITULO_AGRUPACION) errs.push('El Título de agrupación es requerido.');
            return errs;
        },

        submitEditar: function()
        {
            this.erroresEditar = this.validarEditar();
            if(this.erroresEditar.length)
            {
                if(typeof toastr !== 'undefined') toastr.error('Revisa los campos requeridos.');
                return;
            }
            KTApp.blockPage(
            {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Actualizando...'
            });
            const payload = {
                ID: this.editar.ID,
                NOMBRE: this.editar.NOMBRE,
                KEY: this.editar.KEY,
                ID_TIPO: Number(this.editar.ID_TIPO),
                TITULO_AGRUPACION: this.editar.TITULO_AGRUPACION
            };
            axios.put(`${GLOBAL_APISERVER}/private/website/seccion/actualizar_metadatos/`, payload)
                .then(resp =>
                {
                    KTApp.unblockPage();
                    if(resp.data && resp.data.response === 'success')
                    {
                        toastr && toastr.success('Sección actualizada correctamente.');
                        $('#modal-editar-seccion').modal('hide');
                        this.obtener_paginas();
                    }
                    else
                    {
                        const msg = (resp.data && resp.data.message) ? JSON.stringify(resp.data.message) : 'Error desconocido';
                        toastr && toastr.error('No se pudo actualizar la sección: ' + msg);
                    }
                })
                .catch(err =>
                {
                    KTApp.unblockPage();
                    toastr && toastr.error('Error al actualizar la sección.');
                });
        }
    }
});