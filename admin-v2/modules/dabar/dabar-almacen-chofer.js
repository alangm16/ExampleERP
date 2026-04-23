axios.defaults.headers.common['token']  = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data:
    {
        busqueda: "", // (opcional, el BE actual no filtra por búsqueda)
        total_de_resultados: 0
    },
    methods:
    {
        ejecutar_busqueda: function () {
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
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0,
        intervalo_actualizacion: null,
        inflight: false
    },

    mounted: function ()
    {
        this.obtener_pedidos(false);
        this.iniciar_actualizacion_automatica();
        document.addEventListener('visibilitychange', this.on_visibility_change);
        window.addEventListener('online', this.reiniciar_actualizacion_automatica);
    },

    beforeDestroy: function ()
    {
        this.detener_actualizacion_automatica();
        document.removeEventListener('visibilitychange', this.on_visibility_change);
        window.removeEventListener('online', this.reiniciar_actualizacion_automatica);
    },

    methods:
    {
        iniciar_actualizacion_automatica: function ()
        {
            this.detener_actualizacion_automatica();
            const self = this;
            this.intervalo_actualizacion = setInterval(function ()
            {
                self.obtener_pedidos(true);
            }, 120000);
        },

        detener_actualizacion_automatica: function ()
        {
            if (this.intervalo_actualizacion)
            {
                clearInterval(this.intervalo_actualizacion);
                this.intervalo_actualizacion = null;
            }
        },

        reiniciar_actualizacion_automatica: function ()
        {
            this.iniciar_actualizacion_automatica();
        },

        on_visibility_change: function ()
        {
            if (document.hidden)
            {
                this.detener_actualizacion_automatica();
            }
            else
            {
                this.obtener_pedidos(true);
                this.iniciar_actualizacion_automatica();
            }
        },

        obtener_pedidos: async function (silencioso = false)
        {
            if (this.inflight) return;
            this.inflight = true;

            if (!silencioso && typeof bloquear_elemento === 'function')
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
            }

            let query = `pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`;
            if (appSearch.busqueda && appSearch.busqueda.trim() !== "")
            {
                query += `&busqueda=${encodeURIComponent(appSearch.busqueda.trim())}`;
            }
            query += `&_=${Date.now()}`;

            let response = await axios.get(`${GLOBAL_APISERVER}/private/dabar/chofer/listar_para_enviar/?${query}`,{ validateStatus: () => true }).catch(() => null);

            const r = response && response.data ? response.data : null;

            if (r && r.response === "success" && r.data)
            {
                const d = r.data;
                this.pedidos = Array.isArray(d.items) ? d.items : [];
                this.pagina_actual = d.pagina || 1;
                this.cantidad_registros_elegida = d.registros_pagina || this.cantidad_registros_elegida;
                this.cantidad_total_registros = d.total_registros || 0;
                this.total_de_paginas = Math.max(1, Math.ceil((this.cantidad_total_registros || 0) / (this.cantidad_registros_elegida || 25)));
                appSearch.total_de_resultados = this.cantidad_total_registros;
            }
            else if (!silencioso)
            {
                toastr.error(
                    (r && r.message) || "No se pudo obtener la información",
                    (r && r.title) || "Error"
                );
            }

            if (!silencioso && typeof desbloquear_elemento === 'function')
            {
                desbloquear_elemento('body');
            }
            this.inflight = false;
        },

        cambiar_cantidad_registros: function ()
        {
            this.pagina_actual = 1;
            this.obtener_pedidos(false);
            this.reiniciar_actualizacion_automatica();
        },

        mover_pagina: function (pagina)
        {
            if (pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.obtener_pedidos(false);
            this.reiniciar_actualizacion_automatica();
        },

        ver_detalle_pedido: function (id_pedido)
        {
            if (!id_pedido)
            {
                toastr.warning("No se pudo abrir el detalle, pedido inválido.");
                return;
            }
            modal_enviar_app.abrir_por_id(id_pedido);
        }
    }
});

var modal_enviar_app = new Vue(
{
    el: '#vue-modal-enviar',

    data:
    {
        cargando: false,

        pedido:
        {
            id_pedido: null,
            id_web: null, folio: '',
            cliente: '',
            fecha: '',
            status_web: 'PACKED',
            direccion: '',
            ciudad: '',
            precio: 0,
            descripcion: '',
            nota: '',
            rfc: '',
            telefono: '',
            telefono_2: ''
        },
        pedido_fotos: [],
        fotos_local: [],
        totales:
        {
            num_cajas: 0,
            peso_kg: 0,
            items: 0
        },

        foto_placeholder:
        'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="320" height="240"><rect width="100%" height="100%" fill="%23f3f6ff"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="%2390a4ae" font-size="14">Foto no disponible</text></svg>',

        envio:
        {
            carrier: '',
            guia: '',
            fecha_estimada: null,
            notas: ''
        },
        errores: { carrier: false, guia: false, fecha: false },

        carriers: [
                    { value: 'fedex',    text: 'FedEx' },
                    { value: 'dhl',      text: 'DHL' },
                    { value: 'estafeta', text: 'Estafeta' },
                    { value: 'redpack',  text: 'Redpack' },
                    { value: 'paquetexpress', text: 'Paquetexpress' },
                    { value: 'paquete', text: 'Paquete' },
                    { value: 'correos', text: 'Correos de México' },
                    { value: 'ups', text: 'UPS' },
                    { value: 'otro', text: 'Otro' }
                ],

        totales:
        {
            num_cajas: 0,
            atados: 0,
            paquetes: 0,
            peso_kg: 0,
            items: 0
        },

        envio_detalle:
        {
            c_seguro: 0,
            flete: '',
            tipo_entrega: '',
            transporte: ''
        },


        envio:
        {
            id_paqueteria: null,
            carrier_texto: '',
            carrier_texto_seleccionado: '',

            carrier_texto_inicial: '',
            id_paqueteria_inicial: null,

            guia: '',
            fecha_estimada: null,
            notas: ''
        },

        errores: { carrier: false, fecha: false },

        paqueterias_sugeridas: [],
        mostrar_sugerencias_paqueterias: false,
        buscando_paqueterias: false,
        cursor_paqueterias: -1,
        timer_busqueda_paqueterias: null,
    },

    methods:
    {
        abrir_por_id(id_pedido)
        {
            if (!id_pedido)
            {
                toastr.warning('Pedido inválido.'); return;
            }

            this.cargando = true;

            this.pedido = {
                id_pedido,
                id_web: null,
                folio: '',
                cliente: '',
                fecha: '',
                status_web: 'PACKED',
                direccion: '',
                ciudad: '',
                precio: 0,
                descripcion: '',
                nota: '',
                rfc: '',
                telefono: '',
                telefono_2: ''
            };
            this.pedido_fotos = [];
            this.fotos_local = [];
            this.totales = { num_cajas: 0, atados: 0, paquetes: 0, peso_kg: 0, items: 0 };
            this.envio_detalle =
            {
                c_seguro: 0,
                flete: '',
                tipo_entrega: '',
                transporte: ''
            };
            this.envio = { carrier: '', guia: '', fecha_estimada: moment().format('YYYY-MM-DD'), notas: '' };
            this.errores = { carrier: false, guia: false, fecha: false };

            $('#vue-modal-enviar').modal('show');

            this.$nextTick(() => {
                this.inicializar_calendario();
            });

            axios.get(`${GLOBAL_APISERVER}/private/dabar/chofer/obtener_pedido_para_enviar/?id_pedido=${id_pedido}`, { validateStatus: () => true })
            .then(resp =>
            {
                 if(!resp || !resp.data || resp.data.response !== 'success' || !resp.data.data)
                {
                    toastr.error(
                        resp && resp.data ? (resp.data.message || 'No se pudo obtener el pedido') : 'No se pudo obtener el pedido',
                        resp && resp.data ? (resp.data.title || 'Error') : 'Error'
                    );
                    this.cargando = false;
                    return;
                }

                const d = resp.data.data;
                const normalizar_dato = (valor) =>
                {
                    if(valor === null || valor === undefined) return 'el dato no existe';
                    const texto = String(valor).trim();
                    return texto === '' ? 'el dato no existe' : texto;
                };
                this.pedido.id_web = d.id_web || null;
                this.pedido.folio = d.folio || '';
                this.pedido.cliente = d.cliente || '';
                this.pedido.fecha = d.fecha || '';
                this.pedido.status_web = d.status_web || 'PACKED';
                this.pedido.direccion = d.direccion || '';
                this.pedido.ciudad = d.ciudad || '';
                this.pedido.precio = d.precio || 0;
                this.pedido.descripcion = d.descripcion || '';
                this.pedido.nota = d.nota || '';
                this.pedido.rfc = normalizar_dato(d.rfc);
                this.pedido.telefono = normalizar_dato(d.telefono);
                this.pedido.telefono_2 = normalizar_dato(d.telefono_2);

                this.totales.num_cajas = Number(d.num_cajas || 0);
                this.totales.peso_kg = Number(d.peso_kg || 0);
                this.totales.items = 0;

                this.totales.atados = Number(d.num_atados || 0);
                this.totales.paquetes = Number(d.num_paquetes || 0);

                this.envio_detalle.c_seguro = Number(d.c_seguro || 0);
                this.envio_detalle.flete = d.flete || '';
                this.envio_detalle.tipo_entrega = d.tipo_entrega || '';
                this.envio_detalle.transporte = d.transporte || '';

                this.envio.carrier_texto = (d.transporte || '').trim();
                this.envio.carrier_texto_seleccionado = this.envio.carrier_texto;

                this.envio.id_paqueteria = d.id_paqueteria ? Number(d.id_paqueteria) : null;

                this.envio.carrier_texto_inicial = this.envio.carrier_texto;
                this.envio.id_paqueteria_inicial = this.envio.id_paqueteria;

                this.pedido_fotos = Array.isArray(d.fotos) ? d.fotos : [];
                this.cargando = false;
            })
            .catch(() =>
            {
                toastr.error('No se pudo conectar con el servidor', 'Error de conexión');
                this.cargando = false;
            });
        },

        inicializar_calendario()
        {
            const self = this;

            setTimeout(() =>
            {
                if($('#kt_fecha_completa_picker').length === 0) return;

                if($('#kt_fecha_completa_picker').data('DateTimePicker'))
                {
                    $('#kt_fecha_completa_picker').datetimepicker('destroy');
                }

                const picker = $('#kt_fecha_completa_picker').datetimepicker(
                {
                    locale: 'es',
                    format: 'DD/MM/YYYY',
                    icons:
                    {
                        time: 'fa fa-clock',
                        date: 'fa fa-calendar',
                        up: 'fa fa-arrow-up',
                        down: 'fa fa-arrow-down',
                        previous: 'fa fa-chevron-left',
                        next: 'fa fa-chevron-right'
                    }
                });

                picker.on('change.datetimepicker', (e) =>
                {
                    if(e.date)
                    {
                        self.envio.fecha_estimada = e.date.format('YYYY-MM-DD');
                        $('#fecha_completa').val(e.date.format('DD/MM/YYYY'));
                    }
                });

                $('#fecha_completa').off('click.fecha').on('click.fecha', function(e)
                {
                    e.preventDefault();
                    e.stopPropagation();
                    $('#kt_fecha_completa_picker').datetimepicker('show');
                });

                $('#vue-modal-enviar .input-group-append[data-target="#kt_fecha_completa_picker"]').off('click.fecha').on('click.fecha', function(e)
                {
                    e.preventDefault();
                    e.stopPropagation();
                    $('#kt_fecha_completa_picker').datetimepicker('show');
                });

                if(!self.envio.fecha_estimada || self.envio.fecha_estimada === '')
                {
                    self.envio.fecha_estimada = moment().format('YYYY-MM-DD');
                }

                const fecha_moment = moment(self.envio.fecha_estimada, 'YYYY-MM-DD');
                picker.datetimepicker('date', fecha_moment);
                $('#fecha_completa').val(fecha_moment.format('DD/MM/YYYY'));

            }, 300);
        },

        foto_src(f)
        {
            if(!f) return this.foto_placeholder;

            if(f.abs_url && /^https?:\/\//i.test(f.abs_url))
            {
                return f.taken_at ? `${f.abs_url}?v=${encodeURIComponent(f.taken_at)}` : f.abs_url;
            }

            if(f.url)
            {
                if(/^https?:\/\//i.test(f.url))
                {
                    return f.taken_at ? `${f.url}?v=${encodeURIComponent(f.taken_at)}` : f.url;
                }
                const base = (typeof GLOBAL_REPOSERVER !== 'undefined' && GLOBAL_REPOSERVER && GLOBAL_REPOSERVER.trim() !== '') ? GLOBAL_REPOSERVER : window.location.origin;
                const abs = base.replace(/\/$/, '') + '/' + String(f.url).replace(/^\//, '');
                return f.taken_at ? `${abs}?v=${encodeURIComponent(f.taken_at)}` : abs;
            }

            if(f.filename)
            {
                const base = (typeof GLOBAL_REPOSERVER !== 'undefined' && GLOBAL_REPOSERVER && GLOBAL_REPOSERVER.trim() !== '') ? GLOBAL_REPOSERVER : window.location.origin;
                const rel = '/public/dabar/EMPACADOR/' + f.filename;
                const abs = base.replace(/\/$/, '') + rel;
                return f.taken_at ? `${abs}?v=${encodeURIComponent(f.taken_at)}` : abs;
            }

            return this.foto_placeholder;
        },

        ver_foto(f)
        {
            const src = this.foto_src(f);
            Swal.fire(
            {
                imageUrl: src,
                imageAlt: f && f.filename ? f.filename : 'Foto del embarque',
                background: '#000',
                showConfirmButton: false,
                showCloseButton: true,
                width: '75%',
                padding: 0,
                customClass: { popup: 'p-0 rounded-lg overflow-hidden' }
            });
        },

        on_img_error(e) { e.target.src = this.foto_placeholder; },

        abrir_camara()
        {
            overlayCamEnviar.abrir(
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

        ver_foto_local(idx)
        {
            Swal.fire(
            {
                imageUrl: this.fotos_local[idx],
                imageAlt: `Foto nueva ${idx + 1}`,
                showCloseButton: true,
                showConfirmButton: false,
                width: '90%',
                padding: '1rem',
                customClass: { popup: 'swal-foto-popup' }
            });
        },

        ver_galeria_completa_local()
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
                            <img src="${src}" alt="Foto ${idx + 1}" class="img-fluid rounded"
                                 style="max-height: 200px; cursor: pointer;"
                                 onclick="modal_enviar_app.ver_foto_local(${idx})">
                            <p class="mt-2 text-muted">Foto ${idx + 1}</p>
                        </div>
                    </div>
                `;
            });
            contenido += '</div>';

            Swal.fire(
            {
                title: `Galería de fotos nuevas (${this.fotos_local.length})`,
                html: contenido,
                width: '90%',
                showCloseButton: true,
                showConfirmButton: false,
                customClass: { popup: 'swal-galeria-popup' }
            });
        },

        optimizar_dataurl(dataUrl, max_lado = 1600, calidad = 0.85)
        {
            return new Promise((resolve) =>
            {
                const img = new Image();
                img.onload = () =>
                {
                    let width = img.width;
                    let height = img.height;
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

validar_envio()
{
    this.errores = { carrier: false, fecha: false };
    let ok = true;

    let actual = (this.envio.carrier_texto || '').trim();
    let inicial = (this.envio.carrier_texto_inicial || '').trim();

    // Si NO cambió el texto respecto al inicial:
    // - permitimos continuar aunque no exista id_paqueteria (porque viene de histórico)
    // - si sí hay id, mejor
    const no_cambio = (actual !== '' && actual === inicial);

    if(no_cambio)
    {
        // ok, no obligamos a re-seleccionar
    }
    else
    {
        // Si cambió, entonces sí exigimos selección válida
        if(!actual || !this.envio.id_paqueteria)
        {
            this.errores.carrier = true;
            ok = false;
        }
        else if(actual !== (this.envio.carrier_texto_seleccionado || '').trim())
        {
            this.errores.carrier = true;
            ok = false;
        }
    }

    if(!this.envio.fecha_estimada || String(this.envio.fecha_estimada).trim() === '')
    {
        this.envio.fecha_estimada = moment().format('YYYY-MM-DD');
    }

    const fecha_ok = moment(this.envio.fecha_estimada, 'YYYY-MM-DD', true).isValid();
    if(!fecha_ok) { this.errores.fecha = true; ok = false; }

    return ok;
},

        async confirmar_envio()
        {
            if(!this.validar_envio())
            {
                toastr.warning('Completa los campos requeridos.', 'Validación');
                return;
            }

            let carrier_txt = (this.envio.carrier_texto || '').trim();
            let carrier_inicial = (this.envio.carrier_texto_inicial || '').trim();

            let carrier_no_cambio = (carrier_txt !== '' && carrier_txt === carrier_inicial);

            let id_paqueteria = 0;

            if(carrier_no_cambio)
            {
                id_paqueteria = Number(this.envio.id_paqueteria_inicial || this.envio.id_paqueteria || 0);
            }
            else
            {
                id_paqueteria = Number(this.envio.id_paqueteria || 0);
            }

            const fecha_formateada = this.envio.fecha_estimada ? moment(this.envio.fecha_estimada, 'YYYY-MM-DD').format('DD/MM/YYYY') : this.envio.fecha_estimada;

            let html_confirm = `<div style="text-align:left">
                <div><b>Paquetería:</b> ${carrier_txt}</div>`;

            if(this.envio.guia && String(this.envio.guia).trim() !== '')
            {
                html_confirm += `<div><b>Guía:</b> ${this.envio.guia}</div>`;
            }

            html_confirm += `<div><b>Fecha de envío:</b> ${fecha_formateada}</div>`;

            if(this.fotos_local.length > 0)
            {
                html_confirm += `<div class="mt-2"><b>Fotos nuevas:</b> ${this.fotos_local.length}</div>`;
            }

            html_confirm += `</div>`;

            const ok = await Swal.fire(
            {
                title: 'Confirmar envío',
                html: html_confirm,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(r => r.isConfirmed);

            if(!ok)
            {
                this.cargando = false;
                this.$forceUpdate();
                return;
            }

            this.cargando = true;
            this.$forceUpdate();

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

            let resp = await axios.put(`${GLOBAL_APISERVER}/private/dabar/chofer/registrar_envio/`,
            {
                id_pedido: this.pedido.id_pedido,

                id_paqueteria: id_paqueteria,
                nombre_paqueteria: carrier_txt,
                clave_rastreo: (this.envio.guia || '').trim(),

                fecha_envio: this.envio.fecha_estimada,

                fotos_dataurl: optimizadas,
                meta: meta,
                folio: this.pedido.folio
            },
            {
                validateStatus: () => true
            });

            this.cargando = false;
            this.$forceUpdate();

            if(!resp)
            {
                toastr.error('No se pudo conectar con el servidor', 'Error de conexión');
                return;
            }

            if(resp.data && resp.data.response === 'success')
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Envío registrado!',
                    text: 'El pedido ha sido marcado como enviado correctamente',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar',
                    timer: 3000
                });

                this.cerrar();

                if(typeof app !== 'undefined' && typeof app.obtener_pedidos === 'function')
                {
                    app.obtener_pedidos(false);
                }
            }
            else
            {
                toastr.error(
                    resp.data && resp.data.message ? resp.data.message : 'No se pudo registrar el envío',
                    resp.data && resp.data.title ? resp.data.title : 'Error'
                );
            }
        },

        cerrar()
        {
            $('#vue-modal-enviar').modal('hide');

            this.cargando = false;
            this.envio = { carrier: '', guia: '', fecha_estimada: moment().format('YYYY-MM-DD'), notas: '' };
            this.errores = { carrier: false, guia: false, fecha: false };
            this.fotos_local = [];

            if($('#kt_fecha_completa_picker').length > 0)
            {
                $('#kt_fecha_completa_picker').datetimepicker('destroy');
            }

            try
            {
                overlayCamEnviar.cerrar_overlay();
            }
            catch(e) {}
        },
        on_focus_carrier()
{
    if(this.paqueterias_sugeridas.length > 0)
    {
        this.mostrar_sugerencias_paqueterias = true;
    }
},

on_blur_carrier()
{
    setTimeout(() =>
    {
        this.mostrar_sugerencias_paqueterias = false;
        this.cursor_paqueterias = -1;

        let actual = (this.envio.carrier_texto || '').trim();

        if(this.envio.id_paqueteria && actual !== this.envio.carrier_texto_seleccionado)
        {
            this.envio.id_paqueteria = null;
            this.envio.carrier_texto_seleccionado = '';
        }

        if(!actual)
        {
            this.envio.id_paqueteria = null;
            this.envio.carrier_texto_seleccionado = '';
        }
    }, 120);
},

on_input_carrier()
{
    let actual = (this.envio.carrier_texto || '').trim();
    let inicial = (this.envio.carrier_texto_inicial || '').trim();

    if(this.envio.id_paqueteria && actual !== (this.envio.carrier_texto_seleccionado || '').trim() && actual !== inicial)
    {
        this.envio.id_paqueteria = null;
        this.envio.carrier_texto_seleccionado = '';
    }

    if(this.timer_busqueda_paqueterias) clearTimeout(this.timer_busqueda_paqueterias);

    this.timer_busqueda_paqueterias = setTimeout(() =>
    {
        this.buscar_paqueterias();
    }, 180);
},

async buscar_paqueterias()
{
    let q = (this.envio.carrier_texto || '').trim();

    if(q.length < 2)
    {
        this.paqueterias_sugeridas = [];
        this.mostrar_sugerencias_paqueterias = false;
        this.buscando_paqueterias = false;
        this.cursor_paqueterias = -1;
        return;
    }

    this.buscando_paqueterias = true;

    let r = await axios.get(
        `${GLOBAL_APISERVER}/private/dabar/paqueterias/buscar/?q=${encodeURIComponent(q)}&archivado=0&oculto=N&limit=15`,
        { validateStatus: () => true }
    );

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
    this.envio.id_paqueteria = Number(p.id_paqueteria || 0) || null;
    this.envio.carrier_texto = (p.paqueteria || '').trim();
    this.envio.carrier_texto_seleccionado = this.envio.carrier_texto;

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

    mounted() {
    }
});

var overlayCamEnviar = new Vue(
{
    el: '#overlay-camara-enviar',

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
        async abrir({ on_capture } = {})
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
                    video: { facingMode: { ideal: facing } },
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

                await v.play().catch(() => {});
            }
            catch(e)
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
            const v = this.$refs.video;
            const c = this.$refs.canvas;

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
                catch(_) {}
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
                catch(_) {}
            }

            if(this._mediaStream)
            {
                try
                {
                    this._mediaStream.getTracks().forEach(t => t.stop());
                }
                catch(_) {}
                this._mediaStream = null;
            }

            this.stream = false;
            this.overlay_activo = false;
            document.body.style.overflow = '';
            this.on_capture = null;
        }
    }
});
