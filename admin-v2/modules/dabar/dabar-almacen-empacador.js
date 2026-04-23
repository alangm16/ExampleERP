axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0
    },
    methods:
    {
        ejecutar_busqueda: function()
        {
            app.pagina_actual = 1;
            app.obtener_pedidos();
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        pedidos: [],
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: 1,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,
        intervalo_actualizacion: null,
        inflight: false
    },

    mounted: function()
    {
        this.obtener_pedidos(false);
        this.iniciar_actualizacion_automatica();
        document.addEventListener('visibilitychange', this.on_visibility_change);
    },

    beforeDestroy: function()
    {
        this.detener_actualizacion_automatica();
        document.removeEventListener('visibilitychange', this.on_visibility_change);
    },

    methods:
    {
        iniciar_actualizacion_automatica: function()
        {
            this.detener_actualizacion_automatica();
            const self = this;
            this.intervalo_actualizacion = setInterval(function()
            {
                self.obtener_pedidos(true);
            }, 120000);
        },

        detener_actualizacion_automatica: function()
        {
            if(this.intervalo_actualizacion)
            {
                clearInterval(this.intervalo_actualizacion);
                this.intervalo_actualizacion = null;
            }
        },

        on_visibility_change: function()
        {
            if(document.hidden)
            {
                this.detener_actualizacion_automatica();
            }
            else
            {
                this.obtener_pedidos(true);
                this.iniciar_actualizacion_automatica();
            }
        },

        obtener_pedidos: async function(silencioso = false)
        {
            if(this.inflight) return;
            this.inflight = true;
            if(!silencioso && typeof bloquear_elemento === 'function')
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
            }
            let url = `${GLOBAL_APISERVER}/private/dabar/empacador/listar_para_empacar/` + `?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}` + (appSearch.busqueda ? `&busqueda=${encodeURIComponent(appSearch.busqueda.trim())}` : "");
            let resp = await axios.get(url, { validateStatus: () => true
            }).catch(() => null);
            if(!resp)
            {
                if(!silencioso) toastr.error("No se pudo conectar con el servidor", "Error de conexión");
                this.inflight = false;
                if(!silencioso && typeof desbloquear_elemento === 'function') desbloquear_elemento('body');
                return;
            }
            if(resp.data && resp.data.response === "success" && resp.data.data)
            {
                let d = resp.data.data;
                this.pedidos = Array.isArray(d.items) ? d.items : [];
                this.cantidad_total_registros = parseInt(d.total_registros || 0);
                this.total_de_paginas = Math.max(1, Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida));
                appSearch.total_de_resultados = this.cantidad_total_registros;
            }
            else if(!silencioso)
            {
                toastr.error(
                    (resp.data && resp.data.message) || "No se pudo obtener la información",
                    (resp.data && resp.data.title) || "Error"
                );
            }
            this.inflight = false;
            if(!silencioso && typeof desbloquear_elemento === 'function') desbloquear_elemento('body');
        },

        cambiar_cantidad_registros: function()
        {
            this.pagina_actual = 1;
            this.obtener_pedidos(false);
            this.iniciar_actualizacion_automatica();
        },

        mover_pagina: function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.obtener_pedidos(false);
            this.iniciar_actualizacion_automatica();
        },

        iniciar_empacado: function(p)
        {
            modal_empacado_app.abrir(p.id_pedido || p.ID_PEDIDO);
        }
    }
});

var modal_empacado_app = new Vue(
{
    el: '#vue-modal-empacado',
    data:
    {
        id_pedido: null,
        pedido:
        {
            folio: '',
            cliente: '',
            fecha: '',
            horario: '',
            direccion: '',
            rfc: '',
            telefono: '',
            telefono_2: ''
        },

        productos: [],
        resumen:
        {
            total_piezas: 0,
            total_articulos: 0
        },
        num_cajas: null,
        peso_total: null,
        fotos_local: [],
        guardando: false,
        foto_actual_vista: null,

        con_seguro: null,
        importe: null,
        flete_tipo: null,
        tipo_entrega: null,
        ciudad: '',
        transporte: '',

        num_atados: 0,

        direccion_editable: '',
        descripcion: '',
        nota_editable: '',

        transporte: '',
        id_paqueteria: null,

        transporte_seleccionado_texto: '',
        id_paqueteria_seleccionado: null,

        paqueterias_sugeridas: [],
        mostrar_sugerencias_paqueterias: false,
        buscando_paqueterias: false,
        cursor_paqueterias: -1,
        timer_busqueda_paqueterias: null
    },

    computed:
    {
        num_paquetes()
        {
            const cajas = Number(this.num_cajas || 0);
            const atados = Number(this.num_atados || 0);
            return cajas + atados;
        }
    },

    methods:
    {
        async abrir(id_pedido)
        {
            this.reset();
            this.id_pedido = id_pedido;
            const r = await axios.get(`${GLOBAL_APISERVER}/private/dabar/empacador/detalles_pedido_empacar/?id_pedido=${id_pedido}`, { validateStatus: () => true
            });
            if(!r || !r.data || r.data.response !== 'success')
            {
                toastr.error((r && r.data && r.data.message) || 'No se pudo obtener el pedido', 'Error');
                return;
            }
            const d = r.data.data;
            const normalizar_dato = (valor) =>
            {
                if(valor === null || valor === undefined) return 'el dato no existe';
                const texto = String(valor).trim();
                return texto === '' ? 'el dato no existe' : texto;
            };
            this.pedido = {
                folio: d.pedido.folio,
                cliente: d.pedido.cliente,
                fecha: d.pedido.fecha,
                horario: d.pedido.horario,
                direccion: d.pedido.direccion,
                rfc: normalizar_dato(d.pedido.rfc),
                telefono: normalizar_dato(d.pedido.telefono),
                telefono_2: normalizar_dato(d.pedido.telefono_2)
            };
            this.ciudad = d.pedido.ciudad || '';
            this.importe = d.pedido.precio || null;
            this.direccion_editable = d.pedido.direccion || '';
            this.descripcion = d.pedido.descripcion || '';
            this.nota_editable = d.pedido.nota || '';
            this.productos = d.productos || [];
            this.resumen = d.resumen ||
            {
                total_piezas: 0,
                total_articulos: 0
            };
            $('#vue-modal-empacado').modal('show');
        },

        cerrar()
        {
            $('#vue-modal-empacado').modal('hide');
        },

        reset()
        {
            this.pedido =
            {
                folio: '',
                cliente: '',
                fecha: '',
                horario: '',
                direccion: '',
                rfc: '',
                telefono: '',
                telefono_2: ''
            };

            this.productos = [];
            this.resumen =
            {
                total_piezas: 0,
                total_articulos: 0
            };

            this.num_cajas = null;
            this.num_atados = 0;
            this.peso_total = null;

            this.con_seguro = null;
            this.importe = null;
            this.flete_tipo = null;
            this.tipo_entrega = null;
            this.ciudad = '';
            this.direccion_editable = '';
            this.descripcion = '';
            this.nota_editable = '';
            this.transporte = '';

            this.fotos_local = [];
            this.guardando = false;
            this.foto_actual_vista = null;

            this.id_paqueteria = null;
            this.paqueterias_sugeridas = [];
            this.buscando_paqueterias = false;
            this.mostrar_sugerencias_paqueterias = false;
            if(this.timer_busqueda_paqueterias) clearTimeout(this.timer_busqueda_paqueterias);
            this.timer_busqueda_paqueterias = null;

        },

        abrir_camara()
        {
            overlayCam.abrir(
            {
                on_capture: (dataUrl) =>
                {
                    this.fotos_local.push(dataUrl);
                    toastr.success(`Foto ${this.fotos_local.length} capturada correctamente`, 'Foto agregada', { positionClass: 'toast-bottom-right' });
                }
            });
        },

        eliminar_foto_local(i)
        {
            Swal.fire(
            {
                title: '¿Eliminar foto?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.fotos_local.splice(i, 1);
                    toastr.success('Foto eliminada', 'OK');
                }
            });
        },

        ver_foto(idx)
        {
            this.foto_actual_vista = idx;
            Swal.fire(
            {
                imageUrl: this.fotos_local[idx],
                imageAlt: `Foto del embarque ${idx + 1}`,
                showCloseButton: true,
                showConfirmButton: false,
                width: '90%',
                padding: '1rem',
                customClass:
                {
                    popup: 'swal-foto-popup'
                }
            });
        },

        ver_galeria_completa()
        {
            if(!this.fotos_local || this.fotos_local.length === 0)
            {
                toastr.warning('No hay fotos para mostrar', 'Galería vacía');
                return;
            }
            let contenido = '<div class="row">';
            this.fotos_local.forEach((src, idx) =>
            {
                contenido += `
          <div class="col-6 col-md-4 mb-3">
            <div class="text-center">
              <img src="${src}" alt="Foto ${idx + 1}" class="img-fluid rounded" style="max-height: 200px; cursor: pointer;" onclick="modal_empacado_app.ver_foto(${idx})">
              <p class="mt-2 text-muted">Foto ${idx + 1}</p>
            </div>
          </div>
        `;
            });
            contenido += '</div>';
            Swal.fire(
            {
                title: `Galería de fotos (${this.fotos_local.length})`,
                html: contenido,
                width: '90%',
                showCloseButton: true,
                showConfirmButton: false,
                customClass:
                {
                    popup: 'swal-galeria-popup'
                }
            });
        },

        dataURLtoBlob(dataurl)
        {
            const arr = dataurl.split(','),
                mime = arr[0].match(/:(.*?);/)[1];
            const bstr = atob(arr[1]);
            let n = bstr.length;
            const u8 = new Uint8Array(n);
            while(n--) u8[n] = bstr.charCodeAt(n);
            return new Blob([u8],
            {
                type: mime
            });
        },

        optimizar_dataurl(dataUrl, max_lado = 1600, calidad = 0.85)
        {
            return new Promise((resolve) =>
            {
                const img = new Image();
                img.onload = () =>
                {
                    let
                    {
                        width,
                        height
                    } = img;
                    const ratio = width / height;
                    if(width > height && width > max_lado)
                    {
                        width = max_lado;
                        height = Math.round(width / ratio);
                    }
                    else if(height >= width && height > max_lado)
                    {
                        height = max_lado;
                        width = Math.round(height * ratio);
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    const out = canvas.toDataURL('image/jpeg', calidad);
                    resolve(out);
                };
                img.src = dataUrl;
            });
        },

        async guardar_finalizar()
        {
            if(this.num_cajas === null || this.num_cajas === undefined || this.num_cajas < 0)
            {
                toastr.warning('Debes ingresar el número de cajas (mínimo 0)', 'Faltan datos');
                const el = document.getElementById('num_cajas');
                if(el) el.focus();
                return;
            }

            if(this.num_atados === null || this.num_atados === undefined || this.num_atados < 0)
            {
                toastr.warning('Debes ingresar el número de atados (mínimo 0)', 'Faltan datos');
                const el = document.getElementById('num_atados');
                if(el) el.focus();
                return;
            }

            if(this.num_paquetes < 1)
            {
                toastr.warning('El total de paquetes (cajas + atados) debe ser mínimo 1', 'Faltan datos');
                const el = document.getElementById('num_cajas');
                if(el) el.focus();
                return;
            }

            if(!this.peso_total || this.peso_total === null || this.peso_total === undefined || this.peso_total <= 0)
            {
                toastr.warning('Debes ingresar el peso total en kilogramos', 'Faltan datos');
                const el = document.getElementById('peso_total');
                if(el) el.focus();
                return;
            }

            if(this.con_seguro === null || this.con_seguro === undefined)
            {
                toastr.warning('Debes seleccionar si el envío va con seguro', 'Faltan datos');
                return;
            }

            if(this.importe === null || this.importe === undefined || this.importe === '' || Number(this.importe) <= 0)
            {
                toastr.warning('Debes ingresar el importe (debe ser mayor a 0)', 'Faltan datos');
                const el = document.getElementById('importe');
                if(el) el.focus();
                return;
            }

            if(this.flete_tipo === null || this.flete_tipo === undefined)
            {
                toastr.warning('Debes seleccionar el tipo de flete (pagado o por cobrar)', 'Faltan datos');
                return;
            }

            if(!this.tipo_entrega || this.tipo_entrega === null || this.tipo_entrega === undefined || this.tipo_entrega.trim() === '')
            {
                toastr.warning('Debes seleccionar el tipo de entrega (domicilio u ocurre)', 'Faltan datos');
                return;
            }

            if(!this.ciudad || this.ciudad === null || this.ciudad === undefined || this.ciudad.trim() === '')
            {
                toastr.warning('Debes ingresar la ciudad', 'Faltan datos');
                const el = document.getElementById('ciudad');
                if(el) el.focus();
                return;
            }

            if(!this.transporte || !this.id_paqueteria || this.transporte.trim() === '')
            {
                toastr.warning('Debes seleccionar una paquetería válida del listado', 'Faltan datos');
                const el = document.getElementById('transporte');
                if(el) el.focus();
                return;
            }

            if(!this.fotos_local || !this.fotos_local.length || this.fotos_local.length === 0)
            {
                toastr.warning('Debes capturar al menos una foto del embarque', 'Faltan fotos');
                return;
            }
            this.guardando = true;

            const optimizadas = [];
            for(let i = 0; i < this.fotos_local.length; i++)
            {
                const out = await this.optimizar_dataurl(this.fotos_local[i], 1600, 0.85);
                optimizadas.push(out);
            }

            const meta = optimizadas.map((_, i) => (
            {
                box: i + 1,
                taken_at: new Date().toISOString()
            }));

            let num_cajas = Number(this.num_cajas || 0);
            let num_atados = Number(this.num_atados || 0);
            let num_paquetes = Number(this.num_paquetes || 0);
            let peso_total_kg = Number(this.peso_total || 0);

            let c_seguro = (this.con_seguro === true || this.con_seguro === 1 || this.con_seguro === '1' || this.con_seguro === 'true') ? 1 : 0;

            let flete = (this.flete_tipo === 1 || this.flete_tipo === '1') ? 1 : 0;

            let tipo_entrega = (this.tipo_entrega || '').trim();
            let id_paqueteria = Number(this.id_paqueteria || 0);
            let transporte = (this.transporte || '').trim();

            if(!transporte || !this.id_paqueteria)
            {
                toastr.warning('Debes seleccionar una paquetería válida del listado', 'Faltan datos');
                const el = document.getElementById('transporte');
                if(el) el.focus();
                return;
            }

            if(transporte !== this.transporte_seleccionado_texto)
            {
                toastr.warning('El texto de paquetería fue modificado. Vuelve a seleccionar una opción del listado', 'Faltan datos');
                const el = document.getElementById('transporte');
                if(el) el.focus();
                return;
            }

            let ciudad = (this.ciudad || '').trim();
            let importe = this.importe !== null && this.importe !== undefined ? Number(this.importe) : null;
            let direccion = (this.direccion_editable || '').trim();
            let nota = (this.nota_editable || '').trim();

            let response = await axios.put(`${GLOBAL_APISERVER}/private/dabar/empacador/guardar_y_finalizar/`,
            {
                id_pedido: Number(this.id_pedido),

                num_cajas: num_cajas,
                num_atados: num_atados,
                num_paquetes: num_paquetes,

                peso_total_kg: peso_total_kg,

                c_seguro: c_seguro,
                importe: importe,
                flete: flete,
                tipo_entrega: tipo_entrega,
                ciudad: ciudad,
                direccion: direccion,
                nota: nota,

                id_paqueteria: id_paqueteria,
                transporte: transporte,

                fotos_dataurl: optimizadas,
                meta: meta,
                folio: this.pedido.folio
            },
            { validateStatus: () => true });

            this.guardando = false;

            if(!response || !response.data || response.data.response !== 'success')
            {
                toastr.error((response && response.data && response.data.message) || 'No se pudo guardar la información', 'Error');
                return;
            }

            Swal.fire(
            {
                icon: 'success',
                title: '¡Empacado registrado!',
                text: 'El pedido ha sido marcado como empacado correctamente',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar',
                timer: 3000
            });

            this.reset();
            $('#vue-modal-empacado').modal('hide');
            if(typeof app !== 'undefined' && app.obtener_pedidos) app.obtener_pedidos();
        },
        on_focus_transporte()
        {
            if(this.paqueterias_sugeridas.length > 0)
            {
                this.mostrar_sugerencias_paqueterias = true;
            }
        },

        on_blur_transporte()
        {
            setTimeout(() =>
            {
                this.mostrar_sugerencias_paqueterias = false;
                this.cursor_paqueterias = -1;

                let actual = (this.transporte || '').trim();

                if(this.id_paqueteria && actual !== this.transporte_seleccionado_texto)
                {
                    this.id_paqueteria = null;
                    this.id_paqueteria_seleccionado = null;
                    this.transporte_seleccionado_texto = '';
                }

                if(!actual)
                {
                    this.id_paqueteria = null;
                    this.id_paqueteria_seleccionado = null;
                    this.transporte_seleccionado_texto = '';
                }
            }, 120);
        },

        on_input_transporte()
        {
            let actual = (this.transporte || '').trim();

            if(this.id_paqueteria && actual !== this.transporte_seleccionado_texto)
            {
                this.id_paqueteria = null;
                this.id_paqueteria_seleccionado = null;
                this.transporte_seleccionado_texto = '';
            }

            if(this.timer_busqueda_paqueterias) clearTimeout(this.timer_busqueda_paqueterias);

            this.timer_busqueda_paqueterias = setTimeout(() =>
            {
                this.buscar_paqueterias();
            }, 180);
        },

        async buscar_paqueterias()
        {
            let q = (this.transporte || '').trim();

            if(q.length < 2)
            {
                this.paqueterias_sugeridas = [];
                this.mostrar_sugerencias_paqueterias = false;
                this.buscando_paqueterias = false;
                this.cursor_paqueterias = -1;
                return;
            }

            this.buscando_paqueterias = true;

            let r = await axios.get( `${GLOBAL_APISERVER}/private/dabar/paqueterias/buscar/?q=${encodeURIComponent(q)}&archivado=0&oculto=N&limit=15`, { validateStatus: () => true } );

            this.buscando_paqueterias = false;

            if(!r || !r.data || r.data.response !== 'success')
            {
                this.paqueterias_sugeridas = [];
                this.mostrar_sugerencias_paqueterias = false;
                this.cursor_paqueterias = -1;
                return;
            }

            let resultados = (r.data.data && r.data.data.resultados) ? r.data.data.resultados : [];

            this.paqueterias_sugeridas = Array.isArray(resultados) ? resultados : [];
            this.mostrar_sugerencias_paqueterias = true;
            this.cursor_paqueterias = this.paqueterias_sugeridas.length ? 0 : -1;
        },
        seleccionar_paqueteria(p)
        {
            this.id_paqueteria = Number(p.id_paqueteria || 0) || null;
            this.transporte = (p.paqueteria || '').trim();

            this.id_paqueteria_seleccionado = this.id_paqueteria;
            this.transporte_seleccionado_texto = this.transporte;

            this.paqueterias_sugeridas = [];
            this.mostrar_sugerencias_paqueterias = false;
            this.cursor_paqueterias = -1;
        },
        mover_cursor_paqueterias(delta)
        {
            if(!this.mostrar_sugerencias_paqueterias) return;
            if(!this.paqueterias_sugeridas.length) return;

            let next = this.cursor_paqueterias + delta;

            if(next < 0) next = this.paqueterias_sugeridas.length - 1;
            if(next >= this.paqueterias_sugeridas.length) next = 0;

            this.cursor_paqueterias = next;
        },

        seleccionar_cursor_paqueterias()
        {
            if(!this.mostrar_sugerencias_paqueterias) return;
            if(this.cursor_paqueterias < 0) return;

            let p = this.paqueterias_sugeridas[this.cursor_paqueterias];
            if(!p) return;

            this.seleccionar_paqueteria(p);
        },
    },

    mounted()
    {
        $('#vue-modal-empacado').on('hidden.bs.modal', () =>
        {
            try
            {
                overlayCam.cerrar_overlay();
            }
            catch (e)
            {}
        });
    }
});

var overlayCam = new Vue(
{
    el: '#overlay-camara',
    data:
    {
        overlay_activo: false,
        _mediaStream: null,
        stream: false,
        usar_camara_frontal: false,
        on_capture: null
    },

    methods:
    {
        async abrir(
        {
            on_capture
        } = {})
        {
            this.on_capture = (typeof on_capture === 'function') ? on_capture : null;
            this.overlay_activo = true;
            document.body.style.overflow = 'hidden';
            await this.$nextTick();
            this.iniciar_stream();
        },

        async iniciar_stream()
        {
            try
            {
                const facing = this.usar_camara_frontal ? 'user' : 'environment';
                const st = await navigator.mediaDevices.getUserMedia(
                {
                    video:
                    {
                        facingMode:
                        {
                            ideal: facing
                        }
                    },
                    audio: false
                });
                this._mediaStream = st;
                this.stream = true;
                const v = this.$refs.video;
                v.srcObject = st;
                v.muted = true;
                v.setAttribute('playsinline', 'true');
                await new Promise((res) =>
                {
                    v.onloadedmetadata = () => res();
                    if(v.readyState >= 1) res();
                });
                await v.play().catch(() =>
                {});
            }
            catch (e)
            {
                this.stream = false;
                this._mediaStream = null;
                this.overlay_activo = false;
                document.body.style.overflow = '';
                let mensaje = 'No se pudo acceder a la cámara. ';
                if(e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError')
                {
                    mensaje += 'Por favor, permite el acceso a la cámara en la configuración de tu navegador.';
                }
                else if(e.name === 'NotFoundError' || e.name === 'DevicesNotFoundError')
                {
                    mensaje += 'No se encontró ninguna cámara disponible.';
                }
                else if(e.name === 'NotReadableError' || e.name === 'TrackStartError')
                {
                    mensaje += 'La cámara está siendo usada por otra aplicación.';
                }
                else
                {
                    mensaje += 'Asegúrate de estar usando HTTPS o localhost.';
                }
                toastr.error(mensaje, 'Error de cámara');
            }
        },

        tomar_foto()
        {
            const v = this.$refs.video,
                c = this.$refs.canvas;
            if(!v || !v.srcObject)
            {
                toastr.warning('La cámara no está lista. Espera a que se active.', 'Cámara no disponible');
                return;
            }
            c.width = v.videoWidth || 1280;
            c.height = v.videoHeight || 720;
            const ctx = c.getContext('2d');
            ctx.drawImage(v, 0, 0, c.width, c.height);
            const dataUrl = c.toDataURL('image/jpeg', 0.9);
            if(this.on_capture)
            {
                this.on_capture(dataUrl);
                const flash = document.createElement('div');
                flash.style.cssText = 'position: fixed; inset: 0; background: white; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.1s;';
                document.body.appendChild(flash);
                flash.style.opacity = '0.8';
                setTimeout(() =>
                {
                    flash.style.opacity = '0';
                    setTimeout(() => document.body.removeChild(flash), 100);
                }, 100);
            }
        },

        cambiar_camara()
        {
            this.usar_camara_frontal = !this.usar_camara_frontal;
            const v = this.$refs.video;
            if(v && v.srcObject)
            {
                try
                {
                    v.pause();
                    v.srcObject.getTracks().forEach(t => t.stop());
                }
                catch (_)
                {}
            }
            this._mediaStream = null;
            this.stream = false;
            this.$nextTick(() => this.iniciar_stream());
        },

        cerrar_overlay()
        {
            const v = this.$refs.video;
            if(v)
            {
                try
                {
                    v.pause();
                    v.srcObject = null;
                }
                catch (_)
                {}
            }
            if(this._mediaStream)
            {
                try
                {
                    this._mediaStream.getTracks().forEach(t => t.stop());
                }
                catch (_)
                {}
                this._mediaStream = null;
            }
            this.stream = false;
            this.overlay_activo = false;
            document.body.style.overflow = '';
            this.on_capture = null;
        }
    }
});
