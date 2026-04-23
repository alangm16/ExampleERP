// Función para cargar Chart.js dinámicamente
function loadChartJS() {
    return new Promise((resolve, reject) => {
        if (typeof Chart !== 'undefined') {
            resolve();
            return;
        }
        
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js';
        script.onload = () => {
            resolve();
        };
        script.onerror = () => {
            console.error('Error al cargar Chart.js');
            reject(new Error('Error al cargar Chart.js'));
        };
        document.head.appendChild(script);
    });
}

// Función para inicializar Vue
function initVueApp() {    
    // Verificar que Vue existe
    if (typeof Vue === 'undefined') {
        console.error('Vue no está cargado');
        return;
    }
    
    // Verificar que el elemento existe
    const element = document.getElementById('vue-estadisticas');
    if (!element) {
        console.error('No se encontró el elemento #vue-estadisticas');
        return;
    }

    new Vue({
        el: '#vue-estadisticas',
        data: {
            global_apiserver: window.global_apiserver || '/api',

            kpis: {
                totalPosts: 0,
                totalLikes: 0,
                readingRate: 0,
                totalReaders: 0
            },

            contenidoData: [],
            loadingContenido: false,
            profundidadScroll: null,
            loadingProfundidadScroll: false,
            audienciaPorSexo: [],
            lectoresPorSexoChart: null,
            audienciaPorEdad: [],
            lectoresPorEdadChart: null,

            interaccionesData: {
                topComentadores: [],
                seguidoresRecientes: [],
                topLikes: [],
                seguidoresPorMes: []
            },
            loadingInteracciones: false,
            seguidoresChart: null,

            descubrimientoData: {
                mejores_articulos: [],
                audiencia: {
                    por_sexo: [],
                    por_edad: []
                },
                mejores_categorias: []
            },
            loadingDescubrimiento: false,

            actividadData: null,
            loadingActividad: false,
            audienciaChartData: [],
            audienciaChart: null,

            periodoActivo: 'semana',
            tabActivo: 'interacciones',
            loadingKpis: false
        },

        mounted() {            
            if (!window.isUserAuthenticated()) {
                console.error('Usuario no autenticado');
                return;
            }

            this.getKpis(window.BLOGUI_USER_ID, this.periodoActivo);
            this.cargarDatosTab();
        },

        watch: {
            tabActivo(newTab) {
                this.cargarDatosTab();
                if (newTab === 'contenido' && this.descubrimientoData.mejores_articulos && this.descubrimientoData.mejores_articulos.length > 0) {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.crearGraficaAudiencia();
                        }, 100);
                    });
                }
                if (newTab === 'contenido' && this.audienciaPorSexo && this.audienciaPorSexo.length > 0) {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.crearGraficaLectoresPorSexo();
                        }, 100);
                    });
                }
                if (newTab === 'contenido' && this.audienciaPorEdad && this.audienciaPorEdad.length > 0) {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.crearGraficaLectoresPorEdad();
                        }, 100);
                    });
                }
                if (newTab === 'interacciones' && this.interaccionesData.seguidoresPorMes && this.interaccionesData.seguidoresPorMes.length > 0) {
                    this.$nextTick(() => {
                        setTimeout(() => {
                            this.crearGraficaSeguidores();
                        }, 100);
                    });
                }
            }
        },

        methods: {
            async getKpis(userId, period) {
                try {
                    this.loadingKpis = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/kpis/${userId}`;

                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);

                    if (response.data.response === 'success') {
                        this.kpis = response.data.data;
                    }
                } catch (e) {
                    console.error('Error al cargar KPIs:', e);
                } finally {
                    this.loadingKpis = false;
                }
            },

            async getContenido(userId, period) {
                try {
                    this.loadingContenido = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/contenido/${userId}`;
                    
                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);
                    if (response.data.response === 'success') {
                        this.contenidoData = response.data.data;
                        if (response.data.audiencia_por_sexo) {
                            this.audienciaPorSexo = response.data.audiencia_por_sexo;
                            this.$nextTick(() => {
                                setTimeout(() => {
                                    this.crearGraficaLectoresPorSexo();
                                }, 100);
                            });
                        }
                        if (response.data.audiencia_por_edad) {
                            this.audienciaPorEdad = response.data.audiencia_por_edad;
                            this.$nextTick(() => {
                                setTimeout(() => {
                                    this.crearGraficaLectoresPorEdad();
                                }, 100);
                            });
                        }
                    }
                } catch (e) {
                    console.error('Error al cargar contenido:', e);
                } finally {
                    this.loadingContenido = false;
                }
            },

            async getProfundidadScroll(userId, period) {
                try {
                    this.loadingProfundidadScroll = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/profundidad_scroll/${userId}`;
                    
                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);
                    if (response.data.response === 'success') {
                        this.profundidadScroll = response.data.data;
                    }
                } catch (e) {
                    console.error('Error al cargar profundidad de scroll:', e);
                } finally {
                    this.loadingProfundidadScroll = false;
                }
            },

            async getInteracciones(userId, period) {
                try {
                    this.loadingInteracciones = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/interacciones/${userId}`;
                    
                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);
                    if (response.data.response === 'success') {
                        this.interaccionesData = response.data.data;
                        
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.crearGraficaSeguidores();
                            }, 100);
                        });
                    }
                } catch (e) {
                    console.error('Error al cargar interacciones:', e);
                } finally {
                    this.loadingInteracciones = false;
                }
            },

            async getDescubrimiento(userId, period) {
                try {
                    this.loadingDescubrimiento = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/descubrimiento/${userId}`;
                    
                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);
                    if (response.data.response === 'success') {
                        this.descubrimientoData = response.data.data;
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.crearGraficaAudiencia();
                            }, 100);
                        });
                    }
                } catch (e) {
                    console.error('Error al cargar descubrimiento:', e);
                } finally {
                    this.loadingDescubrimiento = false;
                }
            },

            async getActividad(userId, period) {
                try {
                    this.loadingActividad = true;

                    let url = `${this.global_apiserver}/public/blogui/stats/actividad/${userId}`;
                    
                    if (period) {
                        url += `?periodo=${period}`;
                    }

                    const response = await axios.get(url);
                    if (response.data.response === 'success') {
                        this.actividadData = response.data.data;
                    }
                } catch (e) {
                    console.error('Error al cargar actividad:', e);
                } finally {
                    this.loadingActividad = false;
                }
            },

            cargarDatosTab() {
                const userId = window.BLOGUI_USER_ID;
                const periodo = this.periodoActivo;

                switch (this.tabActivo) {
                    case 'contenido':
                        if (this.contenidoData.length === 0) {
                            this.getContenido(userId, periodo);
                        } else {
                            if (this.audienciaPorSexo && this.audienciaPorSexo.length > 0) {
                                this.$nextTick(() => {
                                    setTimeout(() => {
                                        this.crearGraficaLectoresPorSexo();
                                    }, 100);
                                });
                            }
                            if (this.audienciaPorEdad && this.audienciaPorEdad.length > 0) {
                                this.$nextTick(() => {
                                    setTimeout(() => {
                                        this.crearGraficaLectoresPorEdad();
                                    }, 100);
                                });
                            }
                        }
                        if (!this.profundidadScroll) {
                            this.getProfundidadScroll(userId, periodo);
                        }
                        if (this.descubrimientoData.mejores_articulos.length === 0) {
                            this.getDescubrimiento(userId, periodo);
                        }
                        break;
                    case 'interacciones':
                        if (!this.interaccionesData.seguidoresPorMes || 
                            this.interaccionesData.seguidoresPorMes.length === 0 ||
                            (this.interaccionesData.topComentadores.length === 0 && 
                             this.interaccionesData.seguidoresRecientes.length === 0 && 
                             this.interaccionesData.topLikes.length === 0)) {
                            this.getInteracciones(userId, periodo);
                        } else {
                            this.$nextTick(() => {
                                setTimeout(() => {
                                    this.crearGraficaSeguidores();
                                }, 100);
                            });
                        }
                        break;
                    case 'descubrimiento':
                        break;
                    case 'actividad':
                        if (!this.actividadData) {
                            this.getActividad(userId, periodo);
                        }
                        break;
                }
            },

            cambiarPeriodo(periodo) {
                if (this.periodoActivo === periodo) return;
                this.periodoActivo = periodo;

                this.contenidoData = [];
                this.profundidadScroll = null;
                this.audienciaPorSexo = [];
                this.audienciaPorEdad = [];
                if (this.lectoresPorSexoChart) {
                    this.lectoresPorSexoChart.destroy();
                    this.lectoresPorSexoChart = null;
                }
                if (this.lectoresPorEdadChart) {
                    this.lectoresPorEdadChart.destroy();
                    this.lectoresPorEdadChart = null;
                }
                this.interaccionesData = {
                    topComentadores: [],
                    seguidoresRecientes: [],
                    topLikes: [],
                    seguidoresPorMes: []
                };
                this.descubrimientoData = {
                    mejores_articulos: [],
                    audiencia: {
                        por_sexo: [],
                        por_edad: []
                    },
                    mejores_categorias: []
                };
                this.actividadData = null;
                this.audienciaChartData = [];

                if (this.audienciaChart) {
                    this.audienciaChart.destroy();
                    this.audienciaChart = null;
                }

                if (this.seguidoresChart) {
                    this.seguidoresChart.destroy();
                    this.seguidoresChart = null;
                }

                this.getKpis(window.BLOGUI_USER_ID, periodo);
                this.cargarDatosTab();
            },

            truncarTitulo(titulo, maxLength = 18) {
                if (!titulo) return '';
                return titulo.length > maxLength
                    ? titulo.substring(0, maxLength) + '...'
                    : titulo;
            },

            calcularAnchoBarraLectura(tiempo) {
                if (this.contenidoData.length === 0) return 0;

                const maxTiempo = Math.max(...this.contenidoData.map(item => parseFloat(item.tiempo_lectura_promedio)));
                return maxTiempo > 0 ? (parseFloat(tiempo) / maxTiempo) * 100 : 0;
            },

            calcularAnchoBarra(valor, datos) {
                if (!datos || datos.length === 0) return 0;

                const maxValor = Math.max(...datos.map(item => parseInt(item.total_vistas)));
                return maxValor > 0 ? (parseInt(valor) / maxValor) * 100 : 0;
            },

            formatearFecha(fecha) {
                if (!fecha) return 'Fecha desconocida';

                const date = new Date(fecha);
                const ahora = new Date();
                const diff = Math.floor((ahora - date) / 1000);

                if (diff < 60) return 'Hace un momento';
                if (diff < 3600) return `Hace ${Math.floor(diff / 60)} min`;
                if (diff < 86400) return `Hace ${Math.floor(diff / 3600)} h`;
                if (diff < 604800) return `Hace ${Math.floor(diff / 86400)} días`;

                return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
            },

            getFotoPerfilUrl(fotoPerfil) {
                if (!fotoPerfil) return '';
                if (fotoPerfil.startsWith('http://') || fotoPerfil.startsWith('https://')) {
                    return fotoPerfil;
                }
                const reposerver = window.global_reposerver || window.GLOBAL_REPOSERVER || '';
                return reposerver ? `${reposerver}/public/${fotoPerfil}` : fotoPerfil;
            },

            handleImageError(event) {
                const img = event.target;
                const alt = img.getAttribute('alt') || 'Avatar de Usuario';
                img.src = './assets/images/perfil_cuadrado.svg';
                img.alt = alt;
            },

            irAPerfil(userId) {
                if (userId) {
                    window.location.href = `./perfil?id=${userId}`;
                }
            },

            irAArticulo(articuloId) {
                if (articuloId) {
                    window.location.href = `./articulo?id=${articuloId}&edit=false`;
                }
            },

            obtenerColorSexo(sexo) {
                const colores = ['#f1887e', '#d86e64', '#b65c54', '#815956'];
                const sexoIndex = {
                    'H': 0,
                    'M': 1,
                    'NB': 2,
                    'PREFIERO_NO_DECIR': 3,
                    'Masculino': 0,
                    'Femenino': 1,
                    'No binario': 2,
                    'Otro': 3
                };
                const index = sexoIndex[sexo] !== undefined ? sexoIndex[sexo] : 0;
                return colores[index % colores.length];
            },

            obtenerNombreSexo(sexo) {
                const nombres = {
                    'H': 'Hombres',
                    'M': 'Mujeres',
                    'NB': 'No binarios',
                    'PREFIERO_NO_DECIR': 'Prefieren no decir'
                };
                return nombres[sexo] || sexo;
            },

            obtenerColorEdad(index) {
                const colores = ['#f1887e', '#d86e64', '#b65c54', '#815956'];
                return colores[index % colores.length];
            },

            crearGraficaAudiencia() {                
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js no está cargado');
                    return;
                }

                const datos = [];
                const colores = [];
                const labels = [];

                // Agregar datos de sexo
                if (this.descubrimientoData.audiencia.por_sexo) {
                    this.descubrimientoData.audiencia.por_sexo.forEach(item => {
                        const label = item.SEXO === 'H' ? 'Hombres' : item.SEXO === 'M' ? 'Mujeres' : 'Otro';
                        labels.push(label);
                        datos.push(parseInt(item.total_usuarios));
                        colores.push(this.obtenerColorSexo(item.SEXO));
                    });
                }

                // Agregar datos de edad
                if (this.descubrimientoData.audiencia.por_edad) {
                    this.descubrimientoData.audiencia.por_edad.forEach((item, index) => {
                        labels.push(item.rango_edad);
                        datos.push(parseInt(item.total_usuarios));
                        colores.push(this.obtenerColorEdad(index + 2));
                    });
                }

                if (datos.length === 0) {
                    console.warn('No hay datos para mostrar en la gráfica');
                    return;
                }

                // Calcular porcentajes para la leyenda
                const total = datos.reduce((sum, val) => sum + val, 0);
                this.audienciaChartData = labels.map((label, index) => ({
                    label: label,
                    value: datos[index],
                    percentage: total > 0 ? Math.round((datos[index] / total) * 100) : 0,
                    color: colores[index]
                }));

                if (this.audienciaChart) {
                    this.audienciaChart.destroy();
                    this.audienciaChart = null;
                }

                const canvas = document.getElementById('audienciaChart');
                if (!canvas) {
                    console.error('No se encontró el elemento canvas #audienciaChart');
                    return;
                }

                try {
                    const ctx = canvas.getContext('2d');
                    this.audienciaChart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: datos,
                                backgroundColor: colores,
                                borderWidth: 0,
                                borderRadius: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            cutout: '70%',
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#2a2a2a',
                                    titleColor: '#fff',
                                    bodyColor: '#a0a0a0',
                                    borderColor: '#444',
                                    borderWidth: 1,
                                    padding: 12,
                                    displayColors: true,
                                    callbacks: {
                                        label: function (context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } catch (error) {
                    console.error('Error al crear la gráfica:', error);
                }
            },

            crearGraficaSeguidores() {
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js no está cargado');
                    return;
                }

                if (!this.interaccionesData.seguidoresPorMes || 
                    this.interaccionesData.seguidoresPorMes.length === 0) {
                    return;
                }

                if (this.seguidoresChart) {
                    this.seguidoresChart.destroy();
                    this.seguidoresChart = null;
                }

                const canvas = document.getElementById('seguidoresChart');
                if (!canvas) {
                    return;
                }

                const ctx = canvas.getContext('2d');
                
                const labels = this.interaccionesData.seguidoresPorMes.map(item => item.mes_formateado);
                const data = this.interaccionesData.seguidoresPorMes.map(item => parseInt(item.total_seguidores));

                try {
                    this.seguidoresChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Nuevos seguidores',
                                data: data,
                                backgroundColor: 'rgba(255, 139, 135, 0.8)',
                                borderColor: '#ff8b87',
                                borderWidth: 2,
                                borderRadius: 6,
                                borderSkipped: false
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            aspectRatio: 1,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#2a2a2a',
                                    titleColor: '#fff',
                                    bodyColor: '#a0a0a0',
                                    borderColor: '#444',
                                    borderWidth: 1,
                                    padding: 12,
                                    displayColors: true,
                                    callbacks: {
                                        label: function(context) {
                                            return `${context.parsed.y} ${context.parsed.y === 1 ? 'seguidor' : 'seguidores'}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        color: '#6c757d',
                                        font: {
                                            family: 'Inter, ui-sans-serif, system-ui, sans-serif',
                                            size: 12
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: '#6c757d',
                                        font: {
                                            family: 'Inter, ui-sans-serif, system-ui, sans-serif',
                                            size: 12
                                        },
                                        maxRotation: 45,
                                        minRotation: 45
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                } catch (error) {
                    console.error('Error al crear la gráfica de seguidores:', error);
                }
            },

            crearGraficaLectoresPorSexo() {
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js no está cargado');
                    return;
                }

                if (!this.audienciaPorSexo || this.audienciaPorSexo.length === 0) {
                    return;
                }

                if (this.lectoresPorSexoChart) {
                    this.lectoresPorSexoChart.destroy();
                    this.lectoresPorSexoChart = null;
                }

                const canvas = document.getElementById('lectoresPorSexoChart');
                if (!canvas) {
                    return;
                }

                const ctx = canvas.getContext('2d');
                
                const labels = this.audienciaPorSexo.map(item => this.obtenerNombreSexo(item.sexo));
                const data = this.audienciaPorSexo.map(item => parseInt(item.total_usuarios));
                const colores = this.audienciaPorSexo.map(item => this.obtenerColorSexo(item.sexo));

                try {
                    this.lectoresPorSexoChart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Lectores por género',
                                data: data,
                                backgroundColor: colores,
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            aspectRatio: 1,
                            cutout: '60%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',
                                    labels: {
                                        color: '#6c757d',
                                        font: {
                                            family: 'Inter, ui-sans-serif, system-ui, sans-serif',
                                            size: 12
                                        },
                                        padding: 15,
                                        usePointStyle: true,
                                        pointStyle: 'circle'
                                    }
                                },
                                tooltip: {
                                    backgroundColor: '#2a2a2a',
                                    titleColor: '#fff',
                                    bodyColor: '#a0a0a0',
                                    borderColor: '#444',
                                    borderWidth: 1,
                                    padding: 12,
                                    displayColors: true,
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } catch (error) {
                    console.error('Error al crear la gráfica de lectores por sexo:', error);
                }
            },

            crearGraficaLectoresPorEdad() {
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js no está cargado');
                    return;
                }

                if (!this.audienciaPorEdad || this.audienciaPorEdad.length === 0) {
                    return;
                }

                if (this.lectoresPorEdadChart) {
                    this.lectoresPorEdadChart.destroy();
                    this.lectoresPorEdadChart = null;
                }

                const canvas = document.getElementById('lectoresPorEdadChart');
                if (!canvas) {
                    return;
                }

                const ctx = canvas.getContext('2d');
                
                const labels = this.audienciaPorEdad.map(item => item.rango_edad);
                const data = this.audienciaPorEdad.map(item => parseInt(item.total_usuarios));
                const colores = this.audienciaPorEdad.map((item, index) => this.obtenerColorEdad(index));

                try {
                    this.lectoresPorEdadChart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Lectores por edad',
                                data: data,
                                backgroundColor: colores,
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            aspectRatio: 1,
                            cutout: '60%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',
                                    labels: {
                                        color: '#6c757d',
                                        font: {
                                            family: 'Inter, ui-sans-serif, system-ui, sans-serif',
                                            size: 12
                                        },
                                        padding: 15,
                                        usePointStyle: true,
                                        pointStyle: 'circle'
                                    }
                                },
                                tooltip: {
                                    backgroundColor: '#2a2a2a',
                                    titleColor: '#fff',
                                    bodyColor: '#a0a0a0',
                                    borderColor: '#444',
                                    borderWidth: 1,
                                    padding: 12,
                                    displayColors: true,
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } catch (error) {
                    console.error('Error al crear la gráfica de lectores por edad:', error);
                }
            }
        }
    });
}

// Cargar Chart.js y luego inicializar Vue cuando el DOM esté listo
loadChartJS().then(() => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVueApp);
    } else {
        // DOM ya está listo
        initVueApp();
    }
}).catch(error => {
    console.error('Error al cargar Chart.js:', error);
    // Intentar inicializar Vue de todas formas
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVueApp);
    } else {
        initVueApp();
    }
});