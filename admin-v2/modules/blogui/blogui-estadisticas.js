axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        filtroTendencias: 6,
        loading: {
            kpis: true,
            porcentajes: true,
            tendencias: true,
            tops: true
        },
        estadisticas: {
            kpis: {
                totalUsuarios: 0,
                bloguisEscritos: 0,
                bloguisLeidos: 0
            },
            porcentajes: {
                pctEscritos: 0,
                pctLeidos: 0,
                pctInteractuados: 0,
                pctSoloRegistrados: 0,
                usuariosEscritos: 0,
                usuariosLeidos: 0,
                usuariosInteractuados: 0,
                usuariosSoloRegistrados: 0
            },
            tendencias: {
                meses: [],
                nuevosUsuarios: [],
                bloguisEscritos: [],
                bloguisLeidos: []
            },
            usuariosEscrituras: [],
            bloguiLecturas: [],
            usuariosVistas: []
        },
        charts: {
            nuevosUsuarios: null,
            bloguisEscritosMes: null,
            bloguisLeidosMes: null,
            usuariosBloguis: null,
            bloguisLecturas: null,
            usuariosVistas: null
        }
    },
    mounted: async function() {
        // Cargar todos los datos
        await this.getKPIs();
        await this.getPorcentajes();
        await this.getTendencias();
        await this.getTopCharts();
    },
    methods: {
        // =============================================
        // OBTENER KPIs (3 tarjetas superiores)
        // =============================================
        async getKPIs() {
            this.loading.kpis = true;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/usuarios/estadisticas/kpis/');
                
                // Mapear nombres de tu API al formato del frontend
                this.estadisticas.kpis = {
                    totalUsuarios: response.data.TOTAL_USUARIOS || 0,
                    bloguisEscritos: response.data.TOTAL_BLOGUIS || 0,
                    bloguisLeidos: response.data.TOTAL_LECTURAS || 0
                };
            } catch (err) {
                console.error('Error obteniendo KPIs:', err);
            } finally {
                this.loading.kpis = false;
            }
        },

        // =============================================
        // OBTENER PORCENTAJES (engagement section)
        // =============================================
        async getPorcentajes() {
            this.loading.porcentajes = true;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/usuarios/estadisticas/porcentajes/');
                const data = response.data;
                
                // Mapear estructura anidada de tu API al formato plano del frontend
                this.estadisticas.porcentajes = {
                    pctEscritos: data.USUARIOS_ESCRITORES?.PORCENTAJE || 0,
                    pctLeidos: data.USUARIOS_LECTORES?.PORCENTAJE || 0,
                    pctInteractuados: data.USUARIOS_INTERACTUADOS?.PORCENTAJE || 0,
                    pctSoloRegistrados: data.USUARIOS_SOLO_REGISTRADOS?.PORCENTAJE || 0,
                    usuariosEscritos: data.USUARIOS_ESCRITORES?.TOTAL || 0,
                    usuariosLeidos: data.USUARIOS_LECTORES?.TOTAL || 0,
                    usuariosInteractuados: data.USUARIOS_INTERACTUADOS?.TOTAL || 0,
                    usuariosSoloRegistrados: data.USUARIOS_SOLO_REGISTRADOS?.TOTAL || 0
                };
            } catch (err) {
                console.error('Error obteniendo porcentajes:', err);
            } finally {
                this.loading.porcentajes = false;
            }
        },

        // =============================================
        // OBTENER TENDENCIAS MENSUALES
        // =============================================
        async getTendencias() {
            this.loading.tendencias = true;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/usuarios/estadisticas/tendencias/', {
                    params: { periodo: this.filtroTendencias }
                });
                const data = response.data;
                
                this.estadisticas.tendencias = {
                    meses: data.MESES || [],
                    nuevosUsuarios: data.NUEVOS_USUARIOS || [],
                    bloguisEscritos: data.BLOGUIS_ESCRITOS || [],
                    bloguisLeidos: data.LECTURAS || []
                };
                
                // Renderizar las 3 gráficas de tendencias
                this.renderTendenciasCharts();
            } catch (err) {
                console.error('Error obteniendo tendencias:', err);
            } finally {
                this.loading.tendencias = false;
            }
        },

        // =============================================
        // OBTENER TOP USUARIOS Y BLOGUIS
        // =============================================
        async getTopCharts() {
            this.loading.tops = true;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/usuarios/estadisticas/', {
                    params: {
                        topUsuarios: 5,
                        topBloguis: 5
                    }
                });
                
                if (Array.isArray(response.data.USUARIO_MAS_BLOGUIS)) {
                    this.estadisticas.usuariosEscrituras = response.data.USUARIO_MAS_BLOGUIS;
                }
                
                if (Array.isArray(response.data.BLOGUIS_MAS_LECTURAS)) {
                    this.estadisticas.bloguiLecturas = response.data.BLOGUIS_MAS_LECTURAS;
                }
                
                if (Array.isArray(response.data.USUARIO_MAS_LECTURAS)) {
                    this.estadisticas.usuariosVistas = response.data.USUARIO_MAS_LECTURAS;
                }
                
                // Renderizar gráficas de barras
                this.renderTopCharts();
            } catch (err) {
                console.error('Error obteniendo top charts:', err);
            } finally {
                this.loading.tops = false;
            }
        },

        // =============================================
        // RENDERIZAR GRÁFICAS DE TENDENCIAS (LÍNEAS)
        // =============================================
        renderTendenciasCharts() {
            const commonOptions = {
                chart: {
                    type: 'line',
                    height: 250,
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5,
                    hover: { size: 7 }
                },
                grid: {
                    borderColor: '#e7e7e7',
                    strokeDashArray: 5
                },
                xaxis: {
                    categories: this.estadisticas.tendencias.meses,
                    labels: {
                        style: {
                            fontSize: '11px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '11px'
                        }
                    }
                },
                tooltip: {
                    theme: 'light'
                },
                colors: ['#3699FF']
            };

            // Nuevos usuarios por mes
            if (this.charts.nuevosUsuarios) {
                this.charts.nuevosUsuarios.destroy();
            }
            this.charts.nuevosUsuarios = new ApexCharts(
                document.querySelector('#chart_nuevos_usuarios'),
                {
                    ...commonOptions,
                    series: [{
                        name: 'Nuevos usuarios',
                        data: this.estadisticas.tendencias.nuevosUsuarios
                    }]
                }
            );
            this.charts.nuevosUsuarios.render();

            // Bloguis escritos por mes
            if (this.charts.bloguisEscritosMes) {
                this.charts.bloguisEscritosMes.destroy();
            }
            this.charts.bloguisEscritosMes = new ApexCharts(
                document.querySelector('#chart_bloguis_escritos_mes'),
                {
                    ...commonOptions,
                    series: [{
                        name: 'Bloguis escritos',
                        data: this.estadisticas.tendencias.bloguisEscritos
                    }]
                }
            );
            this.charts.bloguisEscritosMes.render();

            // Bloguis leídos por mes
            if (this.charts.bloguisLeidosMes) {
                this.charts.bloguisLeidosMes.destroy();
            }
            this.charts.bloguisLeidosMes = new ApexCharts(
                document.querySelector('#chart_bloguis_leidos_mes'),
                {
                    ...commonOptions,
                    series: [{
                        name: 'Bloguis leídos',
                        data: this.estadisticas.tendencias.bloguisLeidos
                    }]
                }
            );
            this.charts.bloguisLeidosMes.render();
        },

        // =============================================
        // RENDERIZAR GRÁFICAS DE BARRAS (TOPS)
        // =============================================
        renderTopCharts() {
            const commonBarOptions = {
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: { show: false }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '60%',
                        borderRadius: 6,
                        borderRadiusApplication: 'end'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                colors: ['#3699FF'],
                grid: {
                    borderColor: '#e7e7e7',
                    strokeDashArray: 5
                },
                xaxis: {
                    labels: {
                        style: {
                            fontSize: '11px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '11px'
                        }
                    }
                },
                tooltip: {
                    theme: 'light'
                }
            };

            // Usuarios con más bloguis
            if (this.charts.usuariosBloguis) {
                this.charts.usuariosBloguis.destroy();
            }
            this.charts.usuariosBloguis = new ApexCharts(
                document.querySelector('#chart_usuarios_bloguis'),
                {
                    ...commonBarOptions,
                    series: [{
                        name: 'Artículos',
                        data: this.estadisticas.usuariosEscrituras.map(u => parseInt(u.BLOGUIS))
                    }],
                    xaxis: {
                        ...commonBarOptions.xaxis,
                        categories: this.estadisticas.usuariosEscrituras.map(u => u.NOMBRE)
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' bloguis';
                            }
                        }
                    }
                }
            );
            this.charts.usuariosBloguis.render();

            // Bloguis con más vistas
            if (this.charts.bloguisLecturas) {
                this.charts.bloguisLecturas.destroy();
            }
            this.charts.bloguisLecturas = new ApexCharts(
                document.querySelector('#chart_bloguis_lecturas'),
                {
                    ...commonBarOptions,
                    series: [{
                        name: 'Vistas',
                        data: this.estadisticas.bloguiLecturas.map(b => parseInt(b.VISTAS))
                    }],
                    xaxis: {
                        categories: this.estadisticas.bloguiLecturas.map(b => b.TITULO),
                        labels: {
                            rotate: -45,
                            rotateAlways: true,
                            maxHeight: 100,
                            style: {
                                fontSize: '10px',
                                fontWeight: 500
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' vistas';
                            }
                        }
                    }
                }
            );
            this.charts.bloguisLecturas.render();

            // Usuarios con más lecturas
            if (this.charts.usuariosVistas) {
                this.charts.usuariosVistas.destroy();
            }
            this.charts.usuariosVistas = new ApexCharts(
                document.querySelector('#chart_usuarios_vistas'),
                {
                    ...commonBarOptions,
                    series: [{
                        name: 'Lecturas totales',
                        data: this.estadisticas.usuariosVistas.map(u => parseInt(u.VISTAS_TOTALES))
                    }],
                    xaxis: {
                        ...commonBarOptions.xaxis,
                        categories: this.estadisticas.usuariosVistas.map(u => u.NOMBRE)
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' lecturas';
                            }
                        }
                    }
                }
            );
            this.charts.usuariosVistas.render();
        }
    }
});
