<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div id="vue-content-challenges">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <!-- Lado Izquierdo: Título y Subtítulo -->
                <div class="d-flex flex-column mr-3 mb-3 mb-lg-0">
                    <h5 class="text-dark font-weight-bold mb-1">Impacto de Blogui Challenge</h5>
                </div>
                
                <!-- Lado Derecho: Dropdown y Info del Challenge -->
                <div class="d-flex align-items-center w-50 gap-3">
                    <!-- Dropdown Selector -->
                    <select class="form-control form-control-solid font-weight-bold" 
                            style="min-width: 300px; max-width: 400px;"
                            v-model="selectedChallengeId" 
                            @change="onChallengeChange">
                        <option :value="null" disabled>Selecciona un challenge</option>
                        <option v-for="challenge in challengesList" :key="challenge.id" :value="challenge.id">
                            {{ challenge.nombre }}
                        </option>
                    </select>
                    
                    <!-- Info del Challenge Seleccionado (Estado y Fechas) -->
                    <div v-if="selectedChallenge" class="d-flex flex-column ml-4">
                        <span class="label font-weight-bold label-inline mb-2" 
                              :class="getStatusClass(selectedChallenge.estado)"
                              style="align-self: flex-start;">
                            {{ selectedChallenge.estado }}
                        </span>
                        <span class="text-muted font-weight-bold font-size-sm">
                            {{ selectedChallenge.fecha_inicio }} - {{ selectedChallenge.fecha_fin }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Subheader-->

    <!--begin::Entry-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; min-height: 71vh;">
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container" v-cloak>
                
                <!-- Mensaje si no hay challenge seleccionado -->
                <div v-if="!selectedChallengeId" class="row h-100">
                    <div class="col-12 h-100">
                        <div class="card card-custom gutter-b h-100">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                                <i class="flaticon2-chart icon-4x text-muted mb-5"></i>
                                <h3 class="text-muted font-weight-bold">Selecciona un challenge para ver sus estadísticas</h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contenido principal (solo visible cuando hay challenge seleccionado) -->
                <div v-if="selectedChallengeId">
                    
                    <!-- Card Grande: Crecimiento de Usuarios -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="card card-custom gutter-b">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <i class="fas fa-chart-line icon-2x text-primary mr-5"></i>
                                        <h3 class="font-weight-bolder mb-0">Crecimiento de Nuevos usuarios</h3>
                                    </div>
                                    
                                    <div class="row">
                                        <!-- Antes del Challenge -->
                                        <div class="col-lg-6 col-md-6 mb-4 mb-lg-0">
                                            <div class="border-right pr-5">
                                                <span class="text-muted font-weight-bold font-size-sm d-block mb-3">Antes del Challenge</span>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-circle symbol-60 symbol-light mr-4">
                                                        <span class="symbol-label">
                                                            <i class="fas fa-user icon-2x text-primary"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h1 class="font-weight-boldest mb-1">{{ metricas.nuevosUsuarios.antes }}</h1>
                                                        <span class="text-muted font-weight-bold font-size-sm">usuarios</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Después del Challenge -->
                                        <div class="col-lg-6 col-md-6">
                                            <div class="pl-0 pl-lg-5">
                                                <span class="text-muted font-weight-bold font-size-sm d-block mb-3">Después del Challenge</span>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-circle symbol-60 symbol-light mr-4">
                                                        <span class="symbol-label">
                                                            <i class="fas fa-user icon-2x text-primary"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h1 class="font-weight-boldest mb-1">{{ metricas.nuevosUsuarios.despues }}</h1>
                                                        <span class="text-muted font-weight-bold font-size-sm">usuarios</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- KPI Cards Section (4 cards) -->
                    <div class="row">
                        <!-- Participantes del Challenge -->
                        <div class="col-lg-3 col-md-6">
                            <div class="card card-custom gutter-b h-75">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-muted font-weight-bold font-size-sm">Participantes del Challenge</span>
                                        <h2 class="font-weight-bolder mt-2 mb-0">{{ metricas.participantes }}</h2>
                                    </div>
                                    <i class="fas fa-users icon-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tasa de Participación -->
                        <div class="col-lg-3 col-md-6">
                            <div class="card card-custom gutter-b h-75">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-muted font-weight-bold font-size-sm">Tasa de Participación</span>
                                        <h2 class="font-weight-bolder mt-2 mb-0">{{ metricas.tasa_participacion }}%</h2>
                                    </div>
                                    <i class="fas fa-chart-line icon-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total de Bloguis -->
                        <div class="col-lg-3 col-md-6">
                            <div class="card card-custom gutter-b h-75">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-muted font-weight-bold font-size-sm">Total de Bloguis</span>
                                        <h2 class="font-weight-bolder mt-2 mb-0">{{ metricas.total_bloguis }}</h2>
                                    </div>
                                    <i class="fas fa-file-alt icon-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Nivel de Interacción -->
                        <div class="col-lg-3 col-md-6">
                            <div class="card card-custom gutter-b h-75">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-muted font-weight-bold font-size-sm">Nivel de Interacción</span>
                                        <h2 class="font-weight-bolder mt-2 mb-0">{{ metricas.nivel_interaccion }}%</h2>
                                    </div>
                                    <i class="fas fa-heartbeat icon-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filtro de mes alineado a la derecha -->
                    <div class="row">
                        <!-- Columna vacía para alineación -->
                        <div class="col-lg-6 col-md-12"></div>
                        
                        <!-- Filtro de mes -->
                        <div class="col-lg-6 col-md-12">
                            <div v-if="showMonthFilter" class="d-flex justify-content-end" style="height: fit-content;">
                                <div class="card card-custom bg-white border rounded shadow-sm">
                                    <div class="card-body py-3 px-5 d-flex align-items-center">
                                        <!-- Icono -->
                                        <div class="symbol symbol-40 symbol-light-primary mr-4">
                                            <span class="symbol-label">
                                                <i class="fas fa-calendar-alt text-primary icon-lg"></i>
                                            </span>
                                        </div>
                                        
                                        <!-- Label y Select -->
                                        <div class="d-flex align-items-center">
                                            <label class="text-dark font-weight-bold mr-3 mb-0 font-size-sm">Filtrar por mes:</label>
                                            <select class="form-control form-control-solid font-weight-bold" 
                                                    v-model="selectedMonth" 
                                                    @change="onMonthChange">
                                                <option v-for="month in availableMonths" :key="month.value" :value="month.value">
                                                    {{ month.label }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <!-- Gráficas: Interacciones por Día y Crecimiento de Usuarios -->
                    <div class="row mb-5">
                        <!-- Interacciones por Día -->
                        <div class="col-lg-6 col-md-12 mb-4">
                            <div class="card card-custom gutter-b">
                                <div class="card-header border-0">
                                    <h3 class="card-title font-weight-bolder">Interacciones por Día</h3>
                                </div>
                                <div class="card-body pt-0">
                                    <div id="chart_interacciones_dia"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Crecimiento de Usuarios -->
                        <div class="col-lg-6 col-md-12 mb-4">
                            <div class="card card-custom gutter-b">
                                <div class="card-header border-0">
                                    <h3 class="card-title font-weight-bolder">Crecimiento de Usuarios</h3>
                                </div>
                                <div class="card-body pt-0">
                                    <div id="chart_crecimiento_usuarios"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ranking de Bloguis por Interacción -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="card card-custom gutter-b">
                                <div class="card-header border-0">
                                    <div class="card-title">
                                        <h3 class="card-title font-weight-bolder">
                                            <i class="fas fa-trophy icon-2x text-primary mr-5"></i>
                                            Ranking de Bloguis por Interacción
                                        </h3>
                                    </div>
                                    <div class="card-toolbar">
                                        <span class="text-muted font-weight-bold font-size-sm">Solo bloguis del challenge seleccionado</span>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <!-- Sistema de Puntos Info -->
                                    <div class="alert alert-custom alert-light mb-5">
                                        <div class="">
                                            <strong>Sistema de puntos:</strong>
                                            <span class="ml-3">
                                                <i class="fas fa-heart text-primary"></i> Likes = <strong>1 punto</strong>
                                            </span>
                                            <span class="ml-5">
                                                <i class="fas fa-book-open text-primary"></i> Lecturas = <strong>2 puntos</strong>
                                            </span>
                                            <span class="ml-5">
                                                <i class="fas fa-comment text-primary"></i> Comentarios = <strong>3 puntos</strong>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Gráfica de Barras del Ranking -->
                                    <div id="chart_ranking_bloguis" class="mb-8"></div>
                                    
                                    <!-- Separador -->
                                    <div class="separator separator-solid my-7"></div>
                                    
                                    <!-- Título para sección detallada -->
                                    <h4 class="text-dark font-weight-bold mb-5">TOP 5 DETALLADO</h4>
                                    
                                    <!-- Lista Detallada de Bloguis -->
                                    <div v-for="(blogui, index) in bloguisRanking.slice(0, 5)" :key="blogui.blogui_id" 
                                         class="d-flex align-items-center justify-content-between mb-6 pb-6"
                                         :class="{ 'border-bottom': index < 4 }">
                                        
                                        <!-- Lado Izquierdo: Ranking, Título y Autor -->
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <!-- Badge de Ranking -->
                                            <div class="symbol symbol-circle symbol-50 mr-4" :class="getRankingClass(index + 1)">
                                                <span class="symbol-label font-weight-boldest font-size-h3">
                                                    {{ index + 1 }}
                                                </span>
                                            </div>
                                            
                                            <!-- Info del Blogui -->
                                            <div class="flex-grow-1">
                                                <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg mb-1">
                                                    {{ blogui.titulo }}
                                                </a>
                                                <span class="text-muted font-weight-bold d-block">
                                                    Por: {{ blogui.autor }}
                                                </span>
                                                
                                                <!-- Métricas de Interacción -->
                                                <div class="mt-2">
                                                    <span class="label label-light label-inline font-weight-bold mr-2 p-2">
                                                        <i class="fas fa-heart mr-1 icon-md text-primary p-2"></i> {{ blogui.likes }}
                                                    </span>
                                                    <span class="label label-light label-inline font-weight-bold mr-2">
                                                        <i class="fas fa-book-open mr-1 icon-md text-primary p-2"></i> {{ blogui.lecturas }}
                                                    </span>
                                                    <span class="label label-light label-inline font-weight-bold">
                                                        <i class="fas fa-comment mr-1 icon-md text-primary p-2"></i> {{ blogui.comentarios }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Lado Derecho: Puntaje Total -->
                                        <div class="text-right">
                                            <span class="label label-primary label-inline label-lg font-weight-boldest">
                                                {{ blogui.puntaje_total }} pts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabla: Bloguis con Mejor Desempeño -->
                    <!--
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-custom gutter-b">
                                <div class="card-header border-0">
                                    <div class="card-title">
                                        <h3 class="card-title font-weight-bolder">
                                            <i class="fas fa-medal icon-2x text-primary mr-5"></i>
                                            Bloguis con Mejor Desempeño
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="table-responsive">
                                        <table class="table table-vertical-center">
                                            <thead>
                                                <tr class="text-left text-uppercase">
                                                    <th class="pl-0" style="width: 100px">Ranking</th>
                                                    <th style="min-width: 250px">Título</th>
                                                    <th style="min-width: 150px">Autor</th>
                                                    <th style="min-width: 120px" class="text-center">Interacciones</th>
                                                    <th style="min-width: 150px">Puntaje</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(challenge, index) in topChallenges" :key="challenge.challenge_id">

                                                    <td class="pl-0">
                                                        <span class="label label-lg font-weight-boldest" :class="getTopRankingClass(index + 1)">
                                                            {{ getRankingBadge(index + 1) }}
                                                        </span>
                                                    </td>
                                                    

                                                    <td>
                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">
                                                            {{ challenge.nombre }}
                                                        </span>
                                                    </td>
                                                    

                                                    <td>
                                                        <span class="label label-light label-inline font-weight-bold">
                                                            {{ challenge.categoria }}
                                                        </span>
                                                    </td>
                                                    

                                                    <td class="text-center">
                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">
                                                            {{ challenge.participantes }}
                                                        </span>
                                                    </td>
                                                    

                                                    <td>
                                                        <div class="d-flex flex-column w-100 mr-3">
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <span class="text-dark-75 font-weight-bolder mr-2">{{ challenge.porcentaje_completado }}%</span>
                                                            </div>
                                                            <div class="progress progress-xs w-100">
                                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                                     :style="{ width: challenge.porcentaje_completado + '%' }"></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->
                </div>
                <!-- Fin contenido principal (v-if selectedChallengeId) -->
                
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Entry-->
    
</div>
<!-- end::vue-content-challenges -->
