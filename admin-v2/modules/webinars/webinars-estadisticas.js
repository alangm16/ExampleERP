axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app_subheader = new Vue(
{
    el: '#kt_subheader',
    data:
    {
        vista_activa: 'estadisticas'
    },
    computed:
    {
        lista_webinars()
        {
            return app.lista_webinars || [];
        },

        filtros()
        {
            return app.filtros ||
            {
                webinars_incluidos: [],
                webinars_excluidos: [],
                incluidos_todos: true
            };
        },

        webinars_filtrados_incluidos()
        {
            if(!app.busqueda_incluidos)
            {
                return app.lista_webinars || [];
            }
            const busqueda = app.busqueda_incluidos.toLowerCase();
            return (app.lista_webinars || []).filter(webinar =>
            {
                const nombre = (webinar.NOMBRE || '').toLowerCase();
                const id = String(webinar.ID || '').toLowerCase();
                return nombre.includes(busqueda) || id.includes(busqueda);
            });
        },

        webinars_filtrados_excluidos()
        {
            if(!app.busqueda_excluidos)
            {
                return app.lista_webinars || [];
            }
            const busqueda = app.busqueda_excluidos.toLowerCase();
            return (app.lista_webinars || []).filter(webinar =>
            {
                const nombre = (webinar.NOMBRE || '').toLowerCase();
                const id = String(webinar.ID || '').toLowerCase();
                return nombre.includes(busqueda) || id.includes(busqueda);
            });
        },

        busqueda_incluidos:
        {
            get()
            {
                return app.busqueda_incluidos || '';
            },
            set(val)
            {
                app.busqueda_incluidos = val;
            }
        },

        busqueda_excluidos:
        {
            get()
            {
                return app.busqueda_excluidos || '';
            },
            set(val)
            {
                app.busqueda_excluidos = val;
            }
        }
    },

    watch:
    {
        vista_activa: function(val)
        {
            app.vista_activa = val;
        }
    },

    methods:
    {
        exportar_csv_excel: function()
        {
            app.exportar_csv_excel();
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        vista_activa: 'estadisticas',
        lista_webinars: [],
        lista_alumnos: [],
        tabla_alumnos: null,
        pagina_actual: 1,
        total_paginas: 1,
        total_alumnos_filtrados: 0,
        filtros:
        {
            webinars_incluidos: [],
            webinars_excluidos: [],
            incluidos_todos: true
        },
        busqueda_incluidos: '',
        busqueda_excluidos: '',

        estadisticas:
        {
            total_cursos: 0,
            total_usuarios: 0,
            cursos:
            {
                series: [],
                labels: [],
                chart_id: "chart_tipo_cursos",
                chart_el: null
            },
            usuarios_por_webinar:
            {
                data: [],
                categories: [],
                chart_id: "chart_usuarios_webinars",
                chart_el: null
            },
            usuarios_por_curso:
            {
                data: [],
                categories: [],
                chart_id: "chart_usuarios_cursos",
                chart_el: null
            }
        }
    },
    watch:
    {
        vista_activa: async function(val)
        {
            app_subheader.vista_activa = val;
            if(val === 'alumnos')
            {
                await this.get_lista_alumnos();
            }
        },
        'filtros.webinars_incluidos':
        {
            handler: function()
            {
                if(this.vista_activa === 'alumnos')
                {
                    this.get_lista_alumnos();
                }
            },

            deep: true
        },
        'filtros.webinars_excluidos':
        {
            handler: function()
            {
                if(this.vista_activa === 'alumnos')
                {
                    this.get_lista_alumnos();
                }
            },

            deep: true
        },
        'filtros.incluidos_todos':
        {
            handler: function()
            {
                if(this.vista_activa === 'alumnos')
                {
                    this.get_lista_alumnos();
                }
            }
        }
    },

    mounted: async function()
    {
        await this.get_estadisticas();
        await this.get_webinars();
        let cursos_options = {
            series: this.estadisticas.cursos.series,
            labels: this.estadisticas.cursos.labels,
            chart:
            {
                type: 'pie'
            },

            legend:
            {
                position: 'bottom'
            }
        };
        this.estadisticas.cursos.chart_el = new ApexCharts(document.querySelector(`#${this.estadisticas.cursos.chart_id}`), cursos_options);
        this.estadisticas.cursos.chart_el.render();
        let usuarios_webinars_options = {
            series: [
            {
                data: this.estadisticas.usuarios_por_webinar.data
            }],
            chart:
            {
                type: 'bar',
                height: 700
            },
            plotOptions:
            {
                bar:
                {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels:
            {
                enabled: false
            },
            xaxis:
            {
                categories: this.estadisticas.usuarios_por_webinar.categories,
            }
        };
        this.estadisticas.usuarios_por_webinar.chart_el = new ApexCharts(document.querySelector(`#${this.estadisticas.usuarios_por_webinar.chart_id}`), usuarios_webinars_options);
        this.estadisticas.usuarios_por_webinar.chart_el.render();
        let usuarios_cursos_options = {
            series: [
            {
                data: this.estadisticas.usuarios_por_curso.data
            }],
            chart:
            {
                type: 'bar',
                height: 500
            },
            plotOptions:
            {
                bar:
                {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels:
            {
                enabled: false
            },
            xaxis:
            {
                categories: this.estadisticas.usuarios_por_curso.categories,
            }
        };
        this.estadisticas.usuarios_por_curso.chart_el = new ApexCharts(document.querySelector(`#${this.estadisticas.usuarios_por_curso.chart_id}`), usuarios_cursos_options);
        this.estadisticas.usuarios_por_curso.chart_el.render();
    },
    methods:
    {
        get_estadisticas: async function()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/estadisticas/')
                .then(response =>
                {
                    let stats = response.data.data;
                    for([key, curso] of Object.entries(stats.cursos))
                    {
                        this.estadisticas.total_cursos += curso;
                        this.estadisticas.cursos.labels.push(key.replaceAll("_", " "));
                        this.estadisticas.cursos.series.push(curso);
                    }
                    this.estadisticas.total_usuarios = stats.usuarios.TOTAL;
                    for([_key, usuarios] of Object.entries(stats.usuarios.POR_WEBINARS))
                    {
                        this.estadisticas.usuarios_por_webinar.data.push(usuarios.TOTAL);
                        this.estadisticas.usuarios_por_webinar.categories.push(usuarios.NOMBRE);
                    }
                    for([_key, usuarios] of Object.entries(stats.usuarios.POR_CURSO_EN_LINEA))
                    {
                        this.estadisticas.usuarios_por_curso.data.push(usuarios.TOTAL);
                        this.estadisticas.usuarios_por_curso.categories.push(usuarios.NOMBRE);
                    }
                })
                .catch(err =>
                {
                    toastr.error("Error al cargar las estadísticas");
                })
        },

        async get_webinars()
        {
            await axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/')
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.lista_webinars = response.data.data;
                    }
                })
                .catch(err =>
                {
                    toastr.error("Error al cargar los webinars");
                })
        },

        get_lista_alumnos: async function()
        {
            let params = {
                webinars_incluidos: this.filtros.webinars_incluidos,
                webinars_excluidos: this.filtros.webinars_excluidos,
                incluidos_todos: this.filtros.incluidos_todos
            };
            const response = await axios.get(GLOBAL_APISERVER + '/private/webinars/get_webinar_usuarios/', { params });
            if(response.data.response === "success")
            {
                this.lista_alumnos = response.data.data.sort((a, b) =>
                {
                    return (a.ID_ALUMNO || 0) - (b.ID_ALUMNO || 0);
                });
            }
            else
            {
                this.lista_alumnos = [];
            }
            if(this.tabla_alumnos)
            {
                this.tabla_alumnos.destroy();
                this.tabla_alumnos = null;
            }
            this.$nextTick(() =>
            {
                this.tabla_alumnos = $('#datatable-alumnos').DataTable(
                {
                    responsive: true,
                    pageLength: 50,
                    lengthChange: false,
                    info: true,
                    paging: true,
                    searching: true,
                    ordering: false,
                    language:
                    {
                        search: "",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ alumnos",
                        infoEmpty: "Mostrando 0 a 0 de 0 alumnos",
                        infoFiltered: "(filtrado de _MAX_ alumnos en total)",
                        zeroRecords: "No se encontraron alumnos",
                        emptyTable: "No hay datos disponibles"
                    }
                });
                this.total_alumnos_filtrados = this.lista_alumnos.length;
                this.actualizar_paginacion();
            });
        },

        exportar_csv_excel: function()
        {
            if(!this.lista_alumnos || this.lista_alumnos.length === 0)
            {
                toastr.warning("No hay datos para exportar. Por favor, aplica filtros primero.");
                return;
            }
            let nombre_archivo = "Alumnos";
            if(this.filtros.webinars_incluidos.length > 0)
            {
                const nombres_incluidos = this.filtros.webinars_incluidos.map(id =>
                {
                    const webinar = this.lista_webinars.find(w => w.ID == id);
                    return webinar ? webinar.NOMBRE : `ID-${id}`;
                });
                nombre_archivo += ` que cursaron ${nombres_incluidos.join(', ')}`;
            }
            if(this.filtros.webinars_excluidos.length > 0)
            {
                const nombres_excluidos = this.filtros.webinars_excluidos.map(id =>
                {
                    const webinar = this.lista_webinars.find(w => w.ID == id);
                    return webinar ? webinar.NOMBRE : `ID-${id}`;
                });
                nombre_archivo += ` y no cursaron ${nombres_excluidos.join(', ')}`;
            }
            const fecha_actual = new Date();
            const dia = String(fecha_actual.getDate()).padStart(2, '0');
            const mes = String(fecha_actual.getMonth() + 1).padStart(2, '0');
            const anio = fecha_actual.getFullYear();
            nombre_archivo += `_${dia}-${mes}-${anio}.csv`;
            nombre_archivo = nombre_archivo.replace(/[<>:"/\\|?*]/g, '_');
            const headers = ['ID', 'Nombre', 'Apellido', 'Email', 'Teléfono', 'Fecha de registro'];
            let csv_content = '\uFEFF';
            csv_content += headers.join(',') + '\n';
            const alumnos_ordenados = [...this.lista_alumnos].sort((a, b) => (a.ID_ALUMNO || 0) - (b.ID_ALUMNO || 0));
            alumnos_ordenados.forEach(alumno =>
            {
                const fila = [
                    alumno.ID_ALUMNO || '',
                    `"${(alumno.NOMBRE || '').replace(/"/g, '""')}"`,
                    `"${(alumno.APELLIDO || '').replace(/"/g, '""')}"`,
                    `"${(alumno.EMAIL || '').replace(/"/g, '""')}"`,
                    `"${(alumno.TELEFONO || '').replace(/"/g, '""')}"`,
                    alumno.FECHA_CREACION || ''
                ];
                csv_content += fila.join(',') + '\n';
            });
            const blob = new Blob([csv_content],
            {
                type: 'text/csv;charset=utf-8;'
            });
            if(navigator.msSaveBlob)
            {
                navigator.msSaveBlob(blob, nombre_archivo);
            }
            else
            {
                const link = document.createElement('a');
                if(link.download !== undefined)
                {
                    const url = URL.createObjectURL(blob);
                    link.setAttribute('href', url);
                    link.setAttribute('download', nombre_archivo);
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    URL.revokeObjectURL(url);
                }
            }
            toastr.success(`Se ha descargado el archivo con ${this.lista_alumnos.length} registros`);
        },

        primera_pagina: function()
        {
            if(this.tabla_alumnos && this.pagina_actual > 1)
            {
                this.tabla_alumnos.page('first').draw('page');
                this.actualizar_paginacion();
            }
        },

        pagina_anterior: function()
        {
            if(this.tabla_alumnos && this.pagina_actual > 1)
            {
                this.tabla_alumnos.page('previous').draw('page');
                this.actualizar_paginacion();
            }
        },

        pagina_siguiente: function()
        {
            if(this.tabla_alumnos && this.pagina_actual < this.total_paginas)
            {
                this.tabla_alumnos.page('next').draw('page');
                this.actualizar_paginacion();
            }
        },

        ultima_pagina: function()
        {
            if(this.tabla_alumnos && this.pagina_actual < this.total_paginas)
            {
                this.tabla_alumnos.page('last').draw('page');
                this.actualizar_paginacion();
            }
        },

        actualizar_paginacion: function()
        {
            if(this.tabla_alumnos)
            {
                let info = this.tabla_alumnos.page.info();
                this.pagina_actual = info.page + 1;
                this.total_paginas = info.pages || 1;
                this.total_alumnos_filtrados = info.recordsDisplay;
            }
        }
    },
});
