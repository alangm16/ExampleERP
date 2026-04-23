axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data:
    {
        id_curso: null,
        nombre_curso: '',

        resumen:
        {
            ID: null,
            IMAGEN: null,
            NOMBRE: '',
            DESCRIPCION_CORTA: '',
            DESCRIPCION_LARGA: '',
            LINK_WHATSAPP: ''
        },

        total_general: 0,
        fechas: [],
        server_time: '',

        polling_segundos: 5,
        polling_timer: null,

        cargando_resumen: false,
        cargando_totales: false,
        id_webinar_fecha_seleccionada: null,
        invitados_por_fecha: {},
        cargando_invitados_por_fecha: {},
        paginacion_por_fecha: {},
        limites_por_pagina: [5, 10, 25],
        default_limit: 5,
        primera_carga: true,

        cargando_csv_global: false,
        cargando_csv_fecha: {},

        ultimo_total_por_fecha: {},
    },

    mounted: function()
    {
        this.id_curso = (typeof id_curso !== 'undefined') ? id_curso : null;

        if (this.id_curso)
        {
            this.refrescar_todo();
            this.iniciar_polling();
        }

    },

    beforeDestroy() {
        this.detener_polling();
    },

    methods:
    {
        refrescar_todo: function()
        {
            this.obtener_resumen();
            this.obtener_totales_por_fecha();
        },

        iniciar_polling: function()
        {
            this.detener_polling();

            this.polling_timer = setInterval(() =>
            {
                this.obtener_totales_por_fecha();
            }, this.polling_segundos * 1000);
        },

        detener_polling: function()
        {
            if (this.polling_timer)
            {
                clearInterval(this.polling_timer);
                this.polling_timer = null;
            }
        },

        imagen_webinar_url: function()
        {
            if(!this.resumen || !this.resumen.IMAGEN) return 'assets/media/clever/no-image.png';

            let img = this.resumen.IMAGEN.toString().trim();
            if(!img) return 'assets/media/clever/no-image.png';

            if(img.indexOf('http') === 0) return img;

            return `${window.location.origin}/demo/clevercloud/repo/public/${img}`;
        },

        aplicar_imagen_webinar: function()
        {
            let cont = document.getElementById('imagen');
            let wrap = document.getElementById('image-wrapper');

            if(cont)
            {
                cont.style.backgroundImage = "url('assets/media/clever/no-image.png')";
                cont.style.backgroundSize = 'cover';
                cont.style.backgroundPosition = 'center';
                cont.style.backgroundRepeat = 'no-repeat';
            }

            if(!wrap) return;

            let img = this.resumen.IMAGEN ? this.resumen.IMAGEN.toString().trim() : '';

            if(!img)
            {
                wrap.style.backgroundImage = '';
                return;
            }

            let url = img.indexOf('http') === 0
                ? img
                : `${GLOBAL_APISERVER}/public/webinars/imagenes/${img}`;

            wrap.style.backgroundImage = `url('${url}')`;
            wrap.style.backgroundSize = 'cover';
            wrap.style.backgroundPosition = 'center';
            wrap.style.backgroundRepeat = 'no-repeat';
        },

        obtener_resumen: function()
        {
            let th = this;
            th.cargando_resumen = true;

            axios.get(GLOBAL_APISERVER + '/private/webinars/seguimiento/resumen/?id=' + th.id_curso)
                .then(response =>
                {
                    th.cargando_resumen = false;

                    if (!response || !response.data) return;
                    if (response.data.response !== 'success') return;

                    let data = response.data.data || {};

                    th.resumen.ID = data.ID || null;
                    th.resumen.IMAGEN = data.IMAGEN || null;
                    th.resumen.NOMBRE = data.NOMBRE || '';
                    th.resumen.DESCRIPCION_CORTA = data.DESCRIPCION_CORTA || '';
                    th.resumen.DESCRIPCION_LARGA = data.DESCRIPCION_LARGA || '';
                    th.resumen.LINK_WHATSAPP = data.LINK_WHATSAPP || '';

                    th.nombre_curso = th.resumen.NOMBRE || '';

                })
                .catch(function ()
                {
                    th.cargando_resumen = false;
                });
        },

        obtener_totales_por_fecha: function()
        {
            let th = this;
            th.cargando_totales = true;

            axios.get(`${GLOBAL_APISERVER}/private/webinars/seguimiento/usuarios_por_fechas/?id_webinar=${th.id_curso}&page=1&limit=${th.default_limit}`)
                .then(response =>
                {
                    th.cargando_totales = false;

                    if (!response || !response.data) return;
                    if (response.data.response !== 'success') return;

                    let data = response.data.data || {};

                    th.total_general = Number(data.total_general || 0);
                    th.server_time = data.server_time || '';

                    let fechas = Array.isArray(data.fechas) ? data.fechas : [];

                    th.fechas = fechas.slice().sort((a, b) =>
                    {
                        let ta = a && a.fecha_inicio ? Date.parse(a.fecha_inicio) : 0;
                        let tb = b && b.fecha_inicio ? Date.parse(b.fecha_inicio) : 0;

                        return tb - ta;
                    });
                    th.fechas.forEach(f =>
                    {
                        let id_fecha = f.id_webinar_fecha;
                        if (!id_fecha) return;

                        if (!th.paginacion_por_fecha[id_fecha])
                        {
                            th.$set(th.paginacion_por_fecha, id_fecha, {
                                page: 1,
                                limit: th.default_limit,
                                total_pages: 1,
                                total_inscritos: 0
                            });
                        }

                        let limit_actual = Number((th.paginacion_por_fecha[id_fecha] || {}).limit || th.default_limit);
                        if(limit_actual <= 0) limit_actual = th.default_limit;

                        let total_inscritos = Number(f.total_inscritos || 0);
                        let total_pages = limit_actual > 0 ? Math.ceil(total_inscritos / limit_actual) : 1;
                        if(total_pages <= 0) total_pages = 1;

                        let page_actual = Number((th.paginacion_por_fecha[id_fecha] || {}).page || 1);
                        if(page_actual > total_pages) page_actual = total_pages;
                        if(page_actual <= 0) page_actual = 1;

                        th.$set(th.paginacion_por_fecha, id_fecha, {
                            page: page_actual,
                            limit: limit_actual,
                            total_pages: total_pages,
                            total_inscritos: total_inscritos
                        });

                        let total_prev = Number(th.ultimo_total_por_fecha[id_fecha] || 0);
                        let total_now = Number(f.total_inscritos || 0);

                        th.$set(th.ultimo_total_por_fecha, id_fecha, total_now);

                        if(th.primera_carga === false && total_now > total_prev)
                        {
                            let pag = th.paginacion_por_fecha[id_fecha] || {};
                            let page_actual = Number(pag.page || 1);

                            th.refrescar_invitados_fecha(f, page_actual);
                        }

                        if (th.primera_carga === true)
                        {
                            if (Array.isArray(f.usuarios))
                            {
                                th.$set(th.invitados_por_fecha, id_fecha, f.usuarios);
                            }
                            else if (!Array.isArray(th.invitados_por_fecha[id_fecha]))
                            {
                                th.$set(th.invitados_por_fecha, id_fecha, []);
                            }
                        }
                        else
                        {
                            if (!Array.isArray(th.invitados_por_fecha[id_fecha]))
                            {
                                th.$set(th.invitados_por_fecha, id_fecha, []);
                            }
                        }

                        if (typeof th.cargando_invitados_por_fecha[id_fecha] === 'undefined')
                        {
                            th.$set(th.cargando_invitados_por_fecha, id_fecha, false);
                        }
                    });

                    th.primera_carga = false;
                })
                .catch(function ()
                {
                    th.cargando_totales = false;
                });
        },

        formatear_fecha_visual: function(fecha_datetime)
        {
            if(!fecha_datetime) return '—';

            let s = fecha_datetime.toString().trim();
            if(!s) return '—';

            let solo_fecha = s.split(' ')[0];
            let parts = solo_fecha.split('-');

            if(parts.length !== 3) return '—';

            let anio = Number(parts[0]);
            let mes = Number(parts[1]);
            let dia = Number(parts[2]);

            if(!anio || !mes || !dia) return '—';

            let meses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
            ];

            let nombre_mes = meses[mes - 1] || '';
            if(!nombre_mes) return '—';

            return `${dia} de ${nombre_mes} del ${anio}`;
        },

        cambiar_limit_fecha: function(f)
        {
            if(!f || !f.id_webinar_fecha) return;

            let id_fecha = f.id_webinar_fecha;

            let pag = this.paginacion_por_fecha[id_fecha] || {};
            let limit = Number(pag.limit || this.default_limit);

            if(limit <= 0) limit = this.default_limit;
            if([5, 10, 25].indexOf(limit) === -1) limit = this.default_limit;

            this.$set(this.paginacion_por_fecha, id_fecha, {
                page: 1,
                limit: limit,
                total_pages: Number(pag.total_pages || 1),
                total_inscritos: Number(pag.total_inscritos || (f.total_inscritos || 0))
            });

            this.refrescar_invitados_fecha(f, 1);
        },
        ir_primera_pagina_fecha: function(f)
        {
            if(!f || !f.id_webinar_fecha) return;
            this.refrescar_invitados_fecha(f, 1);
        },

        ir_ultima_pagina_fecha: function(f)
        {
            if(!f || !f.id_webinar_fecha) return;

            let id_fecha = f.id_webinar_fecha;
            let total_pages = Number((this.paginacion_por_fecha[id_fecha] || {}).total_pages || 1);

            this.refrescar_invitados_fecha(f, total_pages);
        },

        refrescar_invitados_fecha: function(f, page = 1)
        {
            if(!f || !f.id_webinar_fecha) return;

            let id_fecha = f.id_webinar_fecha;

            if(this.cargando_invitados_por_fecha[id_fecha] === true) return;

            this.$set(this.cargando_invitados_por_fecha, id_fecha, true);

            let pag = this.paginacion_por_fecha[id_fecha] || {};
            let limit = Number(pag.limit || this.default_limit);

            if(limit <= 0) limit = this.default_limit;

            axios.get(`${GLOBAL_APISERVER}/private/webinars/seguimiento/usuarios_por_fechas/?id_webinar=${this.id_curso}&id_webinar_fecha=${id_fecha}&page=${page}&limit=${limit}`)
                .then(response =>
                {
                    this.$set(this.cargando_invitados_por_fecha, id_fecha, false);

                    if (!response || !response.data) return;
                    if (response.data.response !== 'success') return;

                    let data = response.data.data || {};
                    let fechas = Array.isArray(data.fechas) ? data.fechas : [];
                    if (!fechas.length) return;

                    let fecha_data = fechas[0];

                    this.$set(this.invitados_por_fecha, id_fecha, Array.isArray(fecha_data.usuarios) ? fecha_data.usuarios : []);

                    this.$set(this.paginacion_por_fecha, id_fecha, {
                        page: Number(fecha_data.page || page),
                        limit: Number(fecha_data.limit || limit),
                        total_pages: Number(fecha_data.total_pages || 1),
                        total_inscritos: Number(fecha_data.total_inscritos || 0)
                    });
                })
                .catch(() =>
                {
                    this.$set(this.cargando_invitados_por_fecha, id_fecha, false);
                });
        },


        formatear_rango_fecha: function(fecha_inicio, fecha_fin)
        {
            let fi = (fecha_inicio || '').toString();
            let ff = (fecha_fin || '').toString();

            if (!fi && !ff) return '—';
            if (fi && ff && fi !== ff) return fi + ' → ' + ff;
            return fi || ff;
        },

        porcentaje_fecha: function(f)
        {
            let total = Number(this.total_general || 0);
            if (!total) return 0;

            let valor = Number((f && f.total_inscritos) ? f.total_inscritos : 0);
            let pct = Math.round((valor / total) * 100);

            if (pct < 0) pct = 0;
            if (pct > 100) pct = 100;

            return pct;
        },

        ir_pagina_evento: function()
        {
            window.location = './?view=webinars-curso&menu=webinars-cursos&id_curso=' + this.id_curso;
        },
        formatear_fecha_larga: function(fecha_inicio)
        {
            return (fecha_inicio || '').toString() || '—';
        },

        formatear_hora_fecha: function(fecha_inicio)
        {
            let s = (fecha_inicio || '').toString();
            if(!s) return '';

            let m = s.match(/(\d{2}:\d{2})(:\d{2})?/);
            return m ? m[1] : '';
        },

        descargar_csv_desde_endpoint: function(url, filename_fallback, id_fecha = null)
        {
            let th = this;

            if(id_fecha)
            {
                th.$set(th.cargando_csv_fecha, id_fecha, true);
            }
            else
            {
                th.cargando_csv_global = true;
            }

            axios.get(`${url}`, { responseType: 'blob' })
                .then(res =>
                {
                    if(id_fecha)
                    {
                        th.$set(th.cargando_csv_fecha, id_fecha, false);
                    }
                    else
                    {
                        th.cargando_csv_global = false;
                    }

                    if (!res || !res.data) return;

                    // 1) Intentar tomar filename del Content-Disposition (servidor)
                    let filename = filename_fallback || 'invitados.csv';

                    let cd = null;
                    if(res.headers)
                    {
                        cd = res.headers['content-disposition'] || res.headers['Content-Disposition'] || null;
                    }

                    if(cd && cd.indexOf('filename=') !== -1)
                    {
                        let match = cd.match(/filename\*?=(?:UTF-8''|")?([^\";]+)\"?/i);
                        if(match && match[1])
                        {
                            filename = decodeURIComponent(match[1].trim());
                        }
                    }

                    // 2) Descargar blob
                    let blob = new Blob([res.data], { type: 'text/csv;charset=utf-8;' });
                    let url_blob = window.URL.createObjectURL(blob);

                    let a = document.createElement('a');
                    a.href = url_blob;
                    a.download = filename;

                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);

                    window.URL.revokeObjectURL(url_blob);
                })
                .catch(function ()
                {
                    if(id_fecha)
                    {
                        th.$set(th.cargando_csv_fecha, id_fecha, false);
                    }
                    else
                    {
                        th.cargando_csv_global = false;
                    }
                });
        },

        descargar_csv_global: function()
        {
            if(!this.id_curso) return;

            let url = `${GLOBAL_APISERVER}/private/webinars/seguimiento/descargar_invitados_csv/?id_webinar=${this.id_curso}`;
            this.descargar_csv_desde_endpoint(url, `webinar_${this.id_curso}_invitados.csv`);
        },

        descargar_csv_fecha: function(f)
        {
            if(!this.id_curso) return;
            if(!f || !f.id_webinar_fecha) return;

            let id_fecha = f.id_webinar_fecha;
            let url = `${GLOBAL_APISERVER}/private/webinars/seguimiento/descargar_invitados_csv/?id_webinar=${this.id_curso}&id_webinar_fecha=${id_fecha}`;

            this.descargar_csv_desde_endpoint(url, `webinar_${this.id_curso}_fecha_${id_fecha}_invitados.csv`, id_fecha);
        },
    }
});