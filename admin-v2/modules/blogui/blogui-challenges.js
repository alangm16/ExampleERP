axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Función para decodificar emojis Base64
function decodeEmojis(text) {
    if (!text) return text;
    
    // Patrón para encontrar [EMOJI:base64]
    const emojiPattern = /\[EMOJI:([A-Za-z0-9+/=]+)\]/g;
    
    return text.replace(emojiPattern, function(match, base64) {
        try {
            // Decodificar Base64 a bytes
            const binaryString = atob(base64);
            const bytes = new Uint8Array(binaryString.length);
            for (let i = 0; i < binaryString.length; i++) {
                bytes[i] = binaryString.charCodeAt(i);
            }
            // Convertir bytes a emoji UTF-8
            const decoder = new TextDecoder('utf-8');
            return decoder.decode(bytes);
        } catch (e) {
            console.error('Error decodificando emoji:', e);
            return match;
        }
    });
}


var appChallenges = new Vue({
    el: '#vue-content-challenges',
    data: {
        selectedChallengeId: null,
        selectedChallenge: null,
        challengesList: [],
        
        // Filtro de mes
        selectedMonth: null,
        availableMonths: [],
        showMonthFilter: false,
        
        metricas: {
            nuevosUsuarios: {
                antes: 0,
                despues: 0,
                porcentaje_crecimiento: 0
            },
            participantes: 0,
            tasa_participacion: 0,
            total_bloguis: 0,
            nivel_interaccion: 0
        },
        
        // Datos completos (sin filtrar)
        interaccionesDiariasCompleto: [],
        crecimientoUsuariosCompleto: [],
        
        // Datos filtrados (lo que se muestra)
        interaccionesDiarias: [],
        crecimientoUsuarios: [],
        
        bloguisRanking: [],
        topChallenges: [],
        loading: {
            challenges: true,
            metricas: false,
            interacciones: false,
            ranking: false,
            topChallenges: true
        },
        charts: {
            interacciones: null,
            crecimiento: null,
            rankingBloguis: null
        }
    },
    
    mounted: async function() {
        console.log('Vue montado correctamente');
        await this.loadChallengesList();
    },
    
    methods: {
        async loadChallengesList() {
            this.loading.challenges = true;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/challenges/lista/');
                
                if (response.data.response === 'success') {
                    this.challengesList = response.data.data.map(ch => ({
                        id: ch.ID,
                        nombre: decodeEmojis(ch.TITULO)
                    }));
                    console.log('Challenges cargados:', this.challengesList);
                }
            } catch (err) {
                console.error('Error cargando challenges:', err);
                this.showError('Error al cargar la lista de challenges');
            } finally {
                this.loading.challenges = false;
            }
        },
        
        async onChallengeChange() {
            console.log('Challenge seleccionado ID:', this.selectedChallengeId);
            
            if (!this.selectedChallengeId) return;
            
            this.selectedChallenge = this.challengesList.find(
                c => c.id === this.selectedChallengeId
            );
            
            // Reset filtros
            this.selectedMonth = null;
            this.availableMonths = [];
            this.showMonthFilter = false;
            
            console.log('Challenge seleccionado:', this.selectedChallenge);
            
            await this.loadChallengeDetails();
            await this.loadChallengeMetrics();
            await this.loadDailyInteractions();
            await this.loadUserGrowth();
            await this.loadBloguisRanking();
        },
        
        async loadChallengeDetails() {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/challenges/');
                
                if (response.data.response === 'success') {
                    const challengeData = response.data.data.find(ch => ch.ID === this.selectedChallengeId);
                    
                    if (challengeData) {
                        this.selectedChallenge = {
                            ...this.selectedChallenge,
                            estado: challengeData.ESTADO,
                            fecha_inicio: this.formatDate(challengeData.FECHA_INICIO),
                            fecha_fin: this.formatDate(challengeData.FECHA_FIN),
                            fecha_inicio_raw: challengeData.FECHA_INICIO,
                            fecha_fin_raw: challengeData.FECHA_FIN,
                            categoria: challengeData.CATEGORIA_NOMBRE,
                            nombre: decodeEmojis(challengeData.TITULO)
                        };
                        
                        this.detectMonthFilter();
                    }
                }
            } catch (err) {
                console.error('Error cargando detalles del challenge:', err);
            }
        },
        
        detectMonthFilter() {
            const inicio = this.parseLocalDate(this.selectedChallenge.fecha_inicio_raw);
            const fin = this.parseLocalDate(this.selectedChallenge.fecha_fin_raw);
            
            const mesesDiff = (fin.getFullYear() - inicio.getFullYear()) * 12 + 
                              (fin.getMonth() - inicio.getMonth());
            
            if (mesesDiff > 0) {
                this.showMonthFilter = true;
                this.generateAvailableMonths(inicio, fin);
                this.selectedMonth = this.availableMonths[0].value;
            } else {
                this.showMonthFilter = false;
            }
        },

        generateAvailableMonths(inicio, fin) {
            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

            this.availableMonths = [];

            let current = new Date(inicio.getFullYear(), inicio.getMonth(), 1);
            const endDate = new Date(fin.getFullYear(), fin.getMonth(), 1);

            while (current <= endDate) {
                this.availableMonths.push({
                    value: `${current.getFullYear()}-${String(current.getMonth() + 1).padStart(2, '0')}`,
                    label: `${meses[current.getMonth()]} ${current.getFullYear()}`
                });
                current.setMonth(current.getMonth() + 1);
            }
        },
        
        onMonthChange() {
            console.log('Mes seleccionado:', this.selectedMonth);
            this.filterDataByMonth();
            this.$nextTick(() => {
                this.renderInteractionChart();
                this.renderUserGrowthChart();
            });
        },
        
        filterDataByMonth() {
            if (!this.selectedMonth) {
                this.interaccionesDiarias = this.interaccionesDiariasCompleto;
                this.crecimientoUsuarios = this.crecimientoUsuariosCompleto;
                return;
            }
            
            const [year, month] = this.selectedMonth.split('-').map(Number);
            
            this.interaccionesDiarias = this.interaccionesDiariasCompleto.filter(item => {
                const fecha =  this.parseLocalDate(item.fecha_raw);
                return fecha.getFullYear() === year && fecha.getMonth() + 1 === month;
            });
            
            this.crecimientoUsuarios = this.crecimientoUsuariosCompleto.filter(item => {
                const fecha =  this.parseLocalDate(item.fecha_raw);
                return fecha.getFullYear() === year && fecha.getMonth() + 1 === month;
            });
        },
        parseLocalDate(fechaString) {
            const [y, m, d] = fechaString.split('-').map(Number);
            return new Date(y, m - 1, d);
        },
        
        // =============================================
        // CARGAR MÉTRICAS
        // =============================================
        async loadChallengeMetrics() {
            this.loading.metricas = true;
            try {
                const response = await axios.get(
                    GLOBAL_APISERVER + '/private/custom-blogui/challenges/' + this.selectedChallengeId + '/metricas/'
                );
                
                if (response.data.response === 'success') {
                    //  devuelve usuarios_antes, usuarios_durante, usuarios_despues
                    const usuariosAntes = response.data.usuarios_antes || 0;
                    const usuariosDurante = response.data.usuarios_durante || 0;
                    
                    // Calcular porcentaje de crecimiento
                    let porcentajeCrecimiento = 0;
                    if (usuariosAntes > 0) {
                        porcentajeCrecimiento = Math.round(((usuariosDurante - usuariosAntes) / usuariosAntes) * 100);
                    } else if (usuariosDurante > 0) {
                        porcentajeCrecimiento = 100;
                    }
                    
                    this.metricas = {
                        nuevosUsuarios: {
                            antes: usuariosAntes,
                            despues: usuariosDurante,
                            porcentaje_crecimiento: porcentajeCrecimiento
                        },
                        participantes: response.data.total_participantes,
                        tasa_participacion: response.data.tasa_participacion,
                        total_bloguis: response.data.total_bloguis,
                        nivel_interaccion: response.data.nivel_interaccion
                    };
                    
                    console.log('Métricas cargadas:', this.metricas);
                }
            } catch (err) {
                console.error('Error cargando métricas:', err);
            } finally {
                this.loading.metricas = false;
            }
        },
        
        // =============================================
        // CARGAR INTERACCIONES DIARIAS
        // =============================================
        async loadDailyInteractions() {
            this.loading.interacciones = true;
            try {
                const response = await axios.get(
                    GLOBAL_APISERVER + '/private/custom-blogui/challenges/' + this.selectedChallengeId + '/interacciones-diarias/'
                );
                
                if (response.data.response === 'success') {
                    const data = response.data.data;
                    this.interaccionesDiariasCompleto = Object.keys(data).map(fecha => ({
                        fecha_raw: fecha,
                        fecha:  this.parseLocalDate(fecha).getDate(),
                        likes: data[fecha].likes,
                        comentarios: data[fecha].comentarios,
                        visualizaciones: data[fecha].vistas
                    }));
                    
                    this.filterDataByMonth();
                    
                    console.log('Interacciones cargadas:', this.interaccionesDiarias);
                }
            } catch (err) {
                console.error('Error cargando interacciones:', err);
                this.interaccionesDiariasCompleto = [];
                this.interaccionesDiarias = [];
            } finally {
                this.loading.interacciones = false;
                this.$nextTick(() => {
                    this.renderInteractionChart();
                });
            }
        },
        
        async loadUserGrowth() {
            try {
                const response = await axios.get(
                    GLOBAL_APISERVER + '/private/custom-blogui/challenges/' + this.selectedChallengeId + '/crecimiento-usuarios/'
                );
                
                if (response.data.response === 'success') {
                    let acumulado = 0;
                    this.crecimientoUsuariosCompleto = response.data.data.map(item => {
                        acumulado += item.nuevos_usuarios;
                        return {
                            fecha_raw: item.fecha,
                            dia:  this.parseLocalDate(item.fecha).getDate(),
                            total: acumulado
                        };
                    });
                    
                    this.filterDataByMonth();
                    
                    console.log('Crecimiento cargado:', this.crecimientoUsuarios);
                }
            } catch (err) {
                console.error('Error cargando crecimiento:', err);
                this.crecimientoUsuariosCompleto = [];
                this.crecimientoUsuarios = [];
            } finally {
                this.$nextTick(() => {
                    this.renderUserGrowthChart();
                });
            }
        },
        
        async loadBloguisRanking() {
            this.loading.ranking = true;
            try {
                const response = await axios.get(
                    GLOBAL_APISERVER + '/private/custom-blogui/challenges/' + this.selectedChallengeId + '/ranking-bloguis/'
                );
                
                if (response.data.response === 'success') {
                    // Verificar si hay datos
                    if (response.data.data && response.data.data.length > 0) {
                        this.bloguisRanking = response.data.data.map((item, index) => ({
                            ranking: index + 1,
                            blogui_id: item.id_blogui,
                            titulo: decodeEmojis(item.titulo),
                            autor: item.autor.nombre || item.autor.usuario,
                            likes: item.likes,
                            lecturas: item.vistas,
                            comentarios: item.comentarios,
                            puntaje_total: item.score
                        }));
                        
                        this.topChallenges = this.bloguisRanking.slice(0, 5).map((item, index) => ({
                            ranking: index + 1,
                            challenge_id: item.blogui_id,
                            nombre: item.titulo,
                            categoria: item.autor,
                            participantes: item.likes + item.comentarios,
                            porcentaje_completado: Math.min(100, Math.round((item.puntaje_total / 1000) * 100))
                        }));
                        
                        console.log('Ranking cargado:', this.bloguisRanking);
                    } else {
                        // Si no hay data se limpian arrays
                        console.log('No hay bloguis en este challenge');
                        this.bloguisRanking = [];
                        this.topChallenges = [];
                    }
                } else {
                    // Si la respuesta no es success, limpiar
                    this.bloguisRanking = [];
                    this.topChallenges = [];
                }
            } catch (err) {
                console.error('Error cargando ranking:', err);
                this.bloguisRanking = [];
                this.topChallenges = [];
            } finally {
                this.loading.ranking = false;
                this.$nextTick(() => {
                    this.renderRankingChart();
                });
            }
        },
        renderRankingChart() {
            // Se destruye la grfica anterior
            if (this.charts.rankingBloguis) {
                this.charts.rankingBloguis.destroy();
                this.charts.rankingBloguis = null;
            }
            
            const top10 = this.bloguisRanking.slice(0, 10);
            
            // Verificar si hay datos ANTES de renderizar
            const hasData = top10.length > 0;
            
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: { show: false }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '70%',
                        borderRadius: 8,
                        borderRadiusApplication: 'end',
                        distributed: true
                    }
                },
                dataLabels: { enabled: false },
                series: [{
                    name: 'Puntaje',
                    data: hasData ? top10.map(b => b.puntaje_total) : []  // Se hace un array vacio si no hay data
                }],
                xaxis: {
                    categories: hasData ? top10.map(b => b.autor) : ['Sin datos'],
                    labels: {
                        rotate: -45,
                        rotateAlways: hasData,
                        style: { fontSize: '11px', fontWeight: 500 }
                    }
                },
                yaxis: {
                    title: { text: 'Puntos de Interacción' },
                    labels: { style: { fontSize: '11px' } }
                },
                colors: ['#3699FF'],
                legend: { show: false },
                grid: { borderColor: '#e7e7e7', strokeDashArray: 5 },
                tooltip: {
                    theme: 'light',
                    y: { formatter: function(val) { return val + ' puntos'; } }
                },
                noData: {
                    text: 'No hay bloguis en este challenge',
                    align: 'center',
                    verticalAlign: 'middle',
                    style: { 
                        fontSize: '16px',
                        fontWeight: 600,
                        color: '#A1A5B7'
                    }
                }
            };
            
            this.charts.rankingBloguis = new ApexCharts(document.querySelector('#chart_ranking_bloguis'), options);
            this.charts.rankingBloguis.render();
        },
        renderInteractionChart() {
            if (this.charts.interacciones) {
                this.charts.interacciones.destroy();
            }
            
            const monthLabel = this.selectedMonth && this.showMonthFilter ? 
                ` - ${this.availableMonths.find(m => m.value === this.selectedMonth)?.label}` : '';
            
            const options = {
                chart: {
                    type: 'line',
                    height: 300,
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                series: [
                    {
                        name: 'Likes',
                        data: this.interaccionesDiarias.length > 0 ? this.interaccionesDiarias.map(d => d.likes) : [],
                        color: '#3699FF'
                    },
                    {
                        name: 'Comentarios',
                        data: this.interaccionesDiarias.length > 0 ? this.interaccionesDiarias.map(d => d.comentarios) : [],
                        color: '#0048bd'
                    },
                    {
                        name: 'Visualizaciones',
                        data: this.interaccionesDiarias.length > 0 ? this.interaccionesDiarias.map(d => d.visualizaciones) : [],
                        color: '#1BC5BD'
                    }
                ],
                stroke: { curve: 'smooth', width: 3 },
                markers: { size: 5, hover: { size: 7 } },
                xaxis: {
                    categories: this.interaccionesDiarias.length > 0 ? this.interaccionesDiarias.map(d => d.fecha) : ['Sin datos'],
                    title: { text: `Día del mes${monthLabel}` },
                    labels: { style: { fontSize: '11px', fontWeight: 500 } }
                },
                yaxis: { labels: { style: { fontSize: '11px' } } },
                legend: { position: 'bottom', horizontalAlign: 'center' },
                grid: { borderColor: '#e7e7e7', strokeDashArray: 5 },
                tooltip: { theme: 'light' },
                noData: {
                    text: 'No hay datos disponibles',
                    align: 'center',
                    verticalAlign: 'middle',
                    style: { fontSize: '14px' }
                }
            };
            
            this.charts.interacciones = new ApexCharts(document.querySelector('#chart_interacciones_dia'), options);
            this.charts.interacciones.render();
        },
        
        renderUserGrowthChart() {
            if (this.charts.crecimiento) {
                this.charts.crecimiento.destroy();
            }
            
            const monthLabel = this.selectedMonth && this.showMonthFilter ? 
                ` - ${this.availableMonths.find(m => m.value === this.selectedMonth)?.label}` : '';
            
            const options = {
                chart: {
                    type: 'line',
                    height: 300,
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                series: [{
                    name: 'Total Usuarios',
                    data: this.crecimientoUsuarios.length > 0 ? this.crecimientoUsuarios.map(d => d.total) : [],
                    color: '#3699FF'
                }],
                stroke: { curve: 'smooth', width: 3 },
                markers: { size: 5, hover: { size: 7 } },
                xaxis: {
                    categories: this.crecimientoUsuarios.length > 0 ? this.crecimientoUsuarios.map(d => d.dia) : ['Sin datos'],
                    title: { text: `Día del mes${monthLabel}` },
                    labels: { style: { fontSize: '11px', fontWeight: 500 } }
                },
                yaxis: { labels: { style: { fontSize: '11px' } } },
                grid: { borderColor: '#e7e7e7', strokeDashArray: 5 },
                tooltip: { theme: 'light' },
                noData: {
                    text: 'No hay datos disponibles',
                    align: 'center',
                    verticalAlign: 'middle',
                    style: { fontSize: '14px' }
                }
            };
            
            this.charts.crecimiento = new ApexCharts(document.querySelector('#chart_crecimiento_usuarios'), options);
            this.charts.crecimiento.render();
        },
        
        formatDate(dateString) {
            const months = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            const date = this.parseLocalDate(dateString);
            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        },
        
        getStatusClass(estado) {
            const classes = {
                'activo': 'label-success',
                'Activo': 'label-success',
                'finalizado': 'label-secondary',
                'Finalizado': 'label-secondary',
                'pendiente': 'label-warning',
                'Pendiente': 'label-warning'
            };
            return classes[estado] || 'label-light';
        },
        
        getRankingClass(ranking) {
            return 'symbol-light-primary';
        },
        
        getRankingLabelClass(ranking) {
            if (ranking === 1) return 'label-warning';
            if (ranking === 2) return 'label-secondary';
            if (ranking === 3) return 'label-danger';
            return 'label-primary';
        },
        
        getRankingBadge(ranking) {
            return '' + ranking;
        },
        
        getTopRankingClass(ranking) {
            if (ranking === 1) return 'btn btn-primary';
            if (ranking === 2) return 'label-primary';
            if (ranking === 3) return 'label-primary';
            return 'label-light';
        },
        
        getTopRankingBadge(ranking) {
            if (ranking === 1) return '';
            if (ranking === 2) return '';
            if (ranking === 3) return '';
            return '' + ranking;
        },
        
        showError(message) {
            console.error(message);
        }
    }
});
