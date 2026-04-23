
<?php if($_SESSION["usuario"]->NOMBRE_INSTANCIA == "el-desastre-cloud"): ?>
<script type="text/javascript">
	window.location.replace("./?view=pos-nueva-venta&menu=pos-nueva-venta");
</script>
<?php endif; ?>

<style>
	/* Dashboard Moderno - Clever Cloud */
	.dashboard-header {
		border-radius: 20px;
		padding: 1.5rem;
		margin-bottom: 1.5rem;
		color: white;
		position: relative;
		overflow: hidden;
	}

	.dashboard-header {
		background: #0047BB;
	}

	.dashboard-header::before {
		content: '';
		position: absolute;
		top: -50%;
		right: -50%;
		width: 200%;
		height: 200%;
		background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
		animation: float 6s ease-in-out infinite;
	}

	@keyframes float {
		0%, 100% { transform: translateY(0px) rotate(0deg); }
		50% { transform: translateY(-20px) rotate(180deg); }
	}

	.welcome-text {
		font-size: 1.75rem;
		font-weight: 700;
		color: white;
		margin-bottom: 0.25rem;
	}

	.welcome-subtitle {
		font-size: 0.9rem;
		opacity: 0.9;
		margin-bottom: 1rem;
	}

	.stats-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
		gap: 0.75rem;
		margin-bottom: 0.5rem;
	}

	.stat-card {
		background: rgba(255, 255, 255, 0.15);
		backdrop-filter: blur(10px);
		border-radius: 15px;
		padding: 0.75rem;
		text-align: center;
		border: 1px solid rgba(255, 255, 255, 0.2);
		transition: all 0.3s ease;
	}

	.stat-card:hover {
		transform: translateY(-5px);
		background: rgba(255, 255, 255, 0.25);
	}

	.stat-number {
		font-size: 1.75rem;
		font-weight: 700;
		margin-bottom: 0.25rem;
	}

	.stat-label {
		font-size: 0.9rem;
		opacity: 0.8;
	}



	/* Módulos organizados */
	.modules-section {
		margin-bottom: 2rem;
	}

	.section-header {
		display: flex;
		align-items: center;
		margin-bottom: 1.5rem;
	}

	.section-title {
		font-size: 1.5rem;
		font-weight: 700;
		color: #1f2937;
		display: flex;
		align-items: center;
		gap: 0.5rem;
	}

	.toggle-modules-btn {
		background: #ffffff;
		border: 1px solid #e5e7eb;
		border-radius: 6px;
		padding: 0.25rem 0.5rem;
		color: #6b7280;
		font-weight: 400;
		font-size: 0.75rem;
		cursor: pointer;
		transition: all 0.2s ease;
		display: flex;
		align-items: center;
		gap: 0.25rem;
		margin-left: 0.5rem;
	}

	.toggle-modules-btn:hover {
		background: #f9fafb;
		color: #374151;
		border-color: #d1d5db;
	}

	.toggle-modules-btn i {
		transition: transform 0.3s ease;
	}

	.toggle-modules-btn.collapsed i {
		transform: rotate(180deg);
	}

	.section-title i {
		color: #0047BB;
	}

	.modules-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
		gap: 1.5rem;
	}

	.module-card {
		background: white;
		border-radius: 20px;
		padding: 1.5rem;
		box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
		border: 1px solid #e5e7eb;
		transition: all 0.3s ease;
		text-decoration: none;
		color: inherit;
		position: relative;
		overflow: hidden;
	}

	.module-card::before {
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background: rgba(0, 71, 187, 0.1);
		opacity: 0;
		transition: opacity 0.3s ease;
	}

	.module-card:hover {
		transform: translateY(-5px);
		box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
		text-decoration: none;
		color: inherit;
	}

	.module-card:hover::before {
		opacity: 1;
	}

	.module-header {
		display: flex;
		align-items: center;
		gap: 1rem;
	}

	.module-icon {
		width: 50px;
		height: 50px;
		border-radius: 12px;
		background: #ffffff;
		display: flex;
		align-items: center;
		justify-content: center;
		color: white;
		font-size: 1.2rem;
		margin-left: 15px;
	}

	.module-title {
		font-size: 1.1rem;
		font-weight: 600;
		color: #1f2937;
		margin-bottom: 0.5rem;
	}

	.module-description {
		font-size: 0.9rem;
		color: #6b7280;
		line-height: 1.5;
	}

	/* Actividad reciente */
	.activity-section {
		background: white;
		border-radius: 20px;
		padding: 1.5rem;
		box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
		border: 1px solid #e5e7eb;
	}

	.activity-item {
		display: flex;
		align-items: center;
		gap: 1rem;
		padding: 1rem 0;
		border-bottom: 1px solid #f3f4f6;
	}

	.activity-item:last-child {
		border-bottom: none;
	}

	.activity-icon {
		width: 40px;
		height: 40px;
		border-radius: 10px;
		background: #f3f4f6;
		display: flex;
		align-items: center;
		justify-content: center;
		color: #0047BB;
	}

	.activity-content {
		flex: 1;
	}

	.activity-title {
		font-size: 0.9rem;
		font-weight: 600;
		color: #1f2937;
		margin-bottom: 0.25rem;
	}

	.activity-time {
		font-size: 0.8rem;
		color: #6b7280;
	}

	/* Gráfica de Uso */
	.usage-chart-section {
		background: white;
		border-radius: 20px;
		padding: 1.5rem;
		box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
		border: 1px solid #e5e7eb;
		margin-bottom: 2rem;
	}

	.chart-container {
		height: 400px;
		position: relative;
	}

	#usage-chart {
		width: 100%;
		height: 100%;
	}

	/* Responsive */
	@media (max-width: 768px) {
		.welcome-text {
			font-size: 2rem;
		}
		
		.stats-grid {
			grid-template-columns: repeat(2, 1fr);
		}
		
		.modules-grid {
			grid-template-columns: 1fr;
		}
		
		.stat-number {
			font-size: 2rem;
		}

		.chart-container {
			height: 300px;
		}
	}

	@media (max-width: 480px) {
		.stats-grid {
			grid-template-columns: 1fr;
		}
		
		.dashboard-header {
			padding: 1.5rem;
		}
	}

	/* Animaciones */
	@keyframes fadeInUp {
		from {
			opacity: 0;
			transform: translateY(30px);
		}
		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	.metric-card, .module-card, .activity-section {
		animation: fadeInUp 0.6s ease-out;
	}

	.metric-card:nth-child(1) { animation-delay: 0.1s; }
	.metric-card:nth-child(2) { animation-delay: 0.2s; }
	.metric-card:nth-child(3) { animation-delay: 0.3s; }
	.metric-card:nth-child(4) { animation-delay: 0.4s; }



</style>

<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			
			<!-- Header del Dashboard -->
			<div class="dashboard-header">
				<div class="welcome-text">
					¡Bienvenido, <?php echo $_SESSION["usuario"]->NOMBRE_USUARIO; ?>!
				</div>
				<div class="welcome-subtitle">
					Aquí tienes un resumen de la actividad en <strong><?php echo $_SESSION["usuario"]->NOMBRE_INSTANCIA; ?></strong>
				</div>
				
				<!-- Estadísticas rápidas -->
				<div class="stats-grid">
					<div class="stat-card">
						<div class="stat-number"><?php echo count($MODULOS_VISTAS); ?></div>
						<div class="stat-label">Total de módulos</div>
					</div>
					<div class="stat-card">
						<div class="stat-number" id="total-usuarios">--</div>
						<div class="stat-label">Total de usuarios</div>
					</div>
					<div class="stat-card">
						<div class="stat-number" id="usuarios-conectados">--</div>
						<div class="stat-label">Usuarios conectados</div>
					</div>
					<div class="stat-card">
						<div class="stat-number" id="actividad-7dias">--</div>
						<div class="stat-label">Sesiones últimos 7 Días</div>
					</div>
				</div>
			</div>

			<!-- Gráfica de Uso - Últimos 30 días -->
			<div class="usage-chart-section">
				<div class="section-header">
					<div class="section-title">
						<i class="fas fa-chart-line"></i>
						Uso del sistema - Últimos 30 días
					</div>
				</div>
				<div class="chart-container">
					<div id="usage-chart"></div>
				</div>
			</div>

			<!-- Módulos disponibles -->
			<div class="modules-section">
				<div class="section-header">
					<div class="section-title">
						<i class="fas fa-th-large"></i>
						Tus módulos
						<button class="toggle-modules-btn" onclick="toggleModules()">
							<i class="fas fa-chevron-up fa-sm" id="toggle-icon"></i>
							<span id="toggle-text">Ocultar</span>
						</button>
					</div>
				</div>
				<div class="modules-grid" id="modules-container">
					<?php for ($i=0; $i < count($MODULOS_VISTAS); $i++): ?>
						<?php $VISTAS = $MODULOS_VISTAS[$i]->MODULO_VISTAS; ?>
						<a href="./?view=<?php echo $VISTAS[0]->VISTA_SCRIPT;?>&menu=<?php echo $VISTAS[0]->VISTA_SCRIPT;?>" class="module-card">
							<div class="module-header">
								<div class="module-icon">
									<?php echo $MODULOS_VISTAS[$i]->MODULO_ICONO_V2; ?>
								</div>
								<div>
									<div class="module-title">
										<?php echo $MODULOS_VISTAS[$i]->MODULO_NOMBRE; ?>
									</div>
									<div class="module-description">
										<?php echo $MODULOS_VISTAS[$i]->MODULO_DESCRIPCION; ?>
									</div>
								</div>
							</div>
						</a>
					<?php endfor; ?>
				</div>
			</div>

			<!-- Últimas sesiones y acciones -->
			<div class="row">
				<div class="col-lg-6">
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">
									<i class="fas fa-sign-in-alt text-primary mr-2"></i>
									Últimas 10 sesiones
								</h3>
							</div>
							<div class="card-toolbar">
								<button type="button" class="btn btn-sm btn-light-primary" onclick="cargarSesionesRecientes()" title="Actualizar sesiones">
									<i class="fas fa-sync-alt"></i>
								</button>
							</div>
						</div>
						<div class="card-body">
							<div id="sesiones-recientes-container">
								<!-- Los datos se cargarán dinámicamente -->
								<div class="text-center py-4">
									<div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
										<i class="fas fa-info-circle text-primary" style="font-size: 1.5rem;"></i>
									</div>
									<div class="font-weight-bold text-dark-75 mb-1">No hay sesiones recientes</div>
									<div class="text-muted font-size-sm">Sin sesiones registradas</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">
									<i class="fas fa-cog text-primary mr-2"></i>
									Últimas 10 acciones
								</h3>
							</div>
							<div class="card-toolbar">
								<button type="button" class="btn btn-sm btn-light-primary" onclick="cargarAccionesRecientes()" title="Actualizar acciones">
									<i class="fas fa-sync-alt"></i>
								</button>
							</div>
						</div>
						<div class="card-body">
							<div id="acciones-recientes-container">
								<!-- Los datos se cargarán dinámicamente -->
								<div class="text-center py-4">
									<div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
										<i class="fas fa-info-circle text-primary" style="font-size: 1.5rem;"></i>
									</div>
									<div class="font-weight-bold text-dark-75 mb-1">No hay acciones recientes</div>
									<div class="text-muted font-size-sm">Sin acciones registradas</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>
<!--end::Content-->

<script>


// Aplicar estilo inline a iconos SVG con mr-5
function aplicarEstiloIconosSVG() {
    const iconosSVG = document.querySelectorAll('.svg-icon.mr-5');
    iconosSVG.forEach(icono => {
        icono.style.marginRight = '0px !important';
    });
}

// Observar cambios en el DOM para aplicar estilos a nuevos iconos
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'childList') {
            aplicarEstiloIconosSVG();
        }
    });
});

// Iniciar observación
observer.observe(document.body, {
    childList: true,
    subtree: true
});

// Aplicar estilos a iconos existentes
document.addEventListener('DOMContentLoaded', async function() {
    aplicarEstiloIconosSVG();
    await cargarEstadisticas();
    await cargarSesionesRecientes();
    await cargarAccionesRecientes();
    await inicializarGraficaUso();
});

async function cargarEstadisticas() {
    try {
        // Configurar headers para las peticiones
        const headers = {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        };

                            // Cargar número de usuarios
                    try {
                        const responseUsuarios = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_total_usuarios/', {
                            method: 'GET',
                            headers: headers
                        });
                        const dataUsuarios = await responseUsuarios.json();
                        if (dataUsuarios.response === 'success') {
                            document.getElementById('total-usuarios').textContent = dataUsuarios.total || 0;
                        }
                    } catch (error) {
                        console.log('Error cargando usuarios:', error);
                        document.getElementById('total-usuarios').textContent = '0';
                    }

        // Cargar usuarios conectados (sesiones activas)
        try {
            const responseConectados = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_sesiones_activas/', {
                method: 'GET',
                headers: headers
            });
            const dataConectados = await responseConectados.json();
            if (dataConectados.response === 'success') {
                document.getElementById('usuarios-conectados').textContent = dataConectados.total || 0;
            }
        } catch (error) {
            console.log('Error cargando usuarios conectados:', error);
            document.getElementById('usuarios-conectados').textContent = '0';
        }

        // Cargar actividad de últimos 7 días
        try {
            const responseActividad = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_actividad_7dias/', {
                method: 'GET',
                headers: headers
            });
            const dataActividad = await responseActividad.json();
            if (dataActividad.response === 'success') {
                document.getElementById('actividad-7dias').textContent = dataActividad.total || 0;
            }
        } catch (error) {
            console.log('Error cargando actividad:', error);
            document.getElementById('actividad-7dias').textContent = '0';
        }

    } catch (error) {
        console.log('Error general cargando estadísticas:', error);
    }
}

// Función para mostrar indicador de carga
function mostrarCarga(containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary mb-3" role="status" style="width: 2rem; height: 2rem;">
                <span class="sr-only">Cargando...</span>
            </div>
            <div class="text-muted font-size-sm">Cargando datos...</div>
        </div>
    `;
}

// Función para mostrar/ocultar módulos
function toggleModules() {
    const modulesContainer = document.getElementById('modules-container');
    const toggleBtn = document.querySelector('.toggle-modules-btn');
    const toggleIcon = document.getElementById('toggle-icon');
    const toggleText = document.getElementById('toggle-text');
    
    if (modulesContainer.style.display === 'none') {
        // Mostrar módulos
        modulesContainer.style.display = 'grid';
        toggleBtn.classList.remove('collapsed');
        toggleText.textContent = 'Ocultar';
    } else {
        // Ocultar módulos
        modulesContainer.style.display = 'none';
        toggleBtn.classList.add('collapsed');
        toggleText.textContent = 'Mostrar';
    }
}

// Función para inicializar la gráfica de uso
async function inicializarGraficaUso() {
    try {
        const headers = {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        };

        const response = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_estadisticas_uso_30dias/', {
            method: 'GET',
            headers: headers
        });
        
        const data = await response.json();
        
        if (data.response === 'success' && data.data && data.data.length > 0) {
            const fechas = [];
            const acciones = [];
            const sesiones = [];
            
            data.data.forEach(item => {
                const fecha = new Date(item.fecha);
                fechas.push(fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit' }));
                acciones.push(item.vistas);
                sesiones.push(item.sesiones);
            });
            
            renderizarGrafica(fechas, acciones, sesiones);
        } else {
            // Si no hay datos, mostrar gráfica vacía
            const fechas = [];
            const acciones = [];
            const sesiones = [];
            
            for (let i = 29; i >= 0; i--) {
                const fecha = new Date();
                fecha.setDate(fecha.getDate() - i);
                fechas.push(fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit' }));
                acciones.push(0);
                sesiones.push(0);
            }
            
            renderizarGrafica(fechas, acciones, sesiones);
        }
    } catch (error) {
        console.log('Error cargando estadísticas de uso:', error);
        // En caso de error, mostrar gráfica con datos vacíos
        const fechas = [];
        const acciones = [];
        const sesiones = [];
        
        for (let i = 29; i >= 0; i--) {
            const fecha = new Date();
            fecha.setDate(fecha.getDate() - i);
            fechas.push(fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit' }));
            acciones.push(0);
            sesiones.push(0);
        }
        
        renderizarGrafica(fechas, acciones, sesiones);
    }
}

// Función para renderizar la gráfica
function renderizarGrafica(fechas, acciones, sesiones) {

    const options = {
        series: [
            {
                name: 'Acciones',
                data: acciones,
                color: '#0047BB'
            },
            {
                name: 'Sesiones',
                data: sesiones,
                color: '#FF9E1B'
            }
        ],
        chart: {
            type: 'area',
            height: 350,
            toolbar: {
                show: false
            },
            zoom: {
                enabled: false
            },
            fontFamily: 'Inter, sans-serif'
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.3,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: fechas,
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        },
        yaxis: {
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            fontSize: '14px',
            markers: {
                radius: 12
            }
        },
        tooltip: {
            theme: 'light',
            x: {
                format: 'dd/MM'
            }
        }
    };

    const chart = new ApexCharts(document.querySelector("#usage-chart"), options);
    chart.render();
}

// Función para cargar sesiones recientes
async function cargarSesionesRecientes() {
    try {
        mostrarCarga('sesiones-recientes-container');
        
        const headers = {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        };

        const response = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_sesiones_recientes/', {
            method: 'GET',
            headers: headers
        });
        
        const data = await response.json();
        const container = document.getElementById('sesiones-recientes-container');
        
        if (data.response === 'success' && data.data && data.data.length > 0) {
            let html = '';
            data.data.forEach(sesion => {
                html += `
                    <div class="d-flex align-items-center py-3 border-bottom">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mr-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-sign-in-alt text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-dark-75 mb-1">${sesion.usuario_nombre || 'Usuario'} inició sesión</div>
                            <div class="text-muted font-size-sm">${sesion.tiempo_relativo || 'Reciente'}</div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        } else {
            // Mostrar mensaje si no hay sesiones
            container.innerHTML = `
                <div class="text-center py-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-info-circle text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                    <div class="font-weight-bold text-dark-75 mb-1">No hay sesiones recientes</div>
                    <div class="text-muted font-size-sm">Sin sesiones registradas</div>
                </div>
            `;
        }
    } catch (error) {
        console.log('Error cargando sesiones recientes:', error);
        const container = document.getElementById('sesiones-recientes-container');
        container.innerHTML = `
            <div class="text-center py-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-light-warning rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-exclamation-triangle text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <div class="font-weight-bold text-dark-75 mb-1">Error al cargar sesiones</div>
                <div class="text-muted font-size-sm">Intenta recargar la página</div>
            </div>
        `;
    }
}

// Función para cargar acciones recientes
async function cargarAccionesRecientes() {
    try {
        mostrarCarga('acciones-recientes-container');
        
        const headers = {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        };

        const response = await fetch(GLOBAL_APISERVER + '/private/usuarios/obtener_acciones_recientes/', {
            method: 'GET',
            headers: headers
        });
        
        const data = await response.json();
        const container = document.getElementById('acciones-recientes-container');
        
        if (data.response === 'success' && data.data && data.data.length > 0) {
            let html = '';
            data.data.forEach(accion => {
                html += `
                    <div class="d-flex align-items-center py-3 border-bottom">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mr-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-cog text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-dark-75 mb-1">${accion.descripcion || 'Acción realizada'}</div>
                            <div class="text-muted font-size-sm">${accion.tiempo_relativo || 'Reciente'}</div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        } else {
            // Mostrar mensaje si no hay acciones
            container.innerHTML = `
                <div class="text-center py-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-info-circle text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                    <div class="font-weight-bold text-dark-75 mb-1">No hay acciones recientes</div>
                    <div class="text-muted font-size-sm">Sin acciones registradas</div>
                </div>
            `;
        }
    } catch (error) {
        console.log('Error cargando acciones recientes:', error);
        const container = document.getElementById('acciones-recientes-container');
        container.innerHTML = `
            <div class="text-center py-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-light-warning rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-exclamation-triangle text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <div class="font-weight-bold text-dark-75 mb-1">Error al cargar acciones</div>
                <div class="text-muted font-size-sm">Intenta recargar la página</div>
            </div>
        `;
    }
}
</script>