<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>

                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    SEGUIMIENTO:
                </h5>

                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>

                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{ nombre_curso }}</span>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <!-- Aquí puedes dejar vacío o poner acciones después (exportar CSV, etc.) -->
            </div>
        </div>
    </div>

    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-body pt-md-15 px-md-18">

                    <!-- Tabs estáticas: se mantienen -->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-icono&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Íconos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-profesor&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chalkboard-teacher"></i>
									</span>
									<span class="nav-text font-size-lg">Profesores</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-temario&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="far fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Temario</span>
								</a>
							</li>
                            <li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-cursos-fechas&menu=webinars-cursos&id=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="flaticon-calendar-with-a-clock-time-tools"></i>
									</span>
									<span class="nav-text font-size-lg">Fechas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-beneficios&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-thumbs-up"></i>
									</span>
									<span class="nav-text font-size-lg">Beneficios</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-testimoniales&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-comment-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Testimoniales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-preguntas&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-question-circle"></i>
									</span>
									<span class="nav-text font-size-lg">Preguntas frecuentes</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fa fa-chart-line"></i>
									</span>
									<span class="nav-text font-size-lg">Seguimiento</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>

                    <br><br>

                    <!-- ====== RESUMEN DEL WEBINAR (arriba) ====== -->
                    <div class="d-flex flex-column flex-lg-row align-items-stretch mb-8">

                        <!-- Imagen (estilo KTImageInput) -->
                        <div class="flex-shrink-0 mr-lg-8 mb-6 mb-lg-0" style="width: 360px;">
                            <div class="card card-custom h-100">
                                <div class="card-body p-3">

                                    <div
                                    class="image-input image-input-outline w-100"
                                    id="imagen"
                                    style="height: 260px; border-radius: 12px;"
                                    >
                                    <div class="image-input-wrapper w-100 h-100" id="image-wrapper"
                                    :style="{
                                        borderRadius: '12px',
                                        backgroundImage: `url('${imagen_webinar_url()}')`,
                                        backgroundSize: 'cover',
                                        backgroundPosition: 'center',
                                        backgroundRepeat: 'no-repeat'
                                    }"
                                    ></div>
                                    </div>

                                    <div class="mt-4">
                                        <a :href="resumen.LINK_WHATSAPP" target="_blank" class="btn btn-light-success btn-sm btn-block"
                                        v-if="resumen.LINK_WHATSAPP">
                                            <i class="fab fa-whatsapp mr-2"></i>Grupo WhatsApp
                                        </a>

                                        <button type="button" class="btn btn-light-primary btn-sm btn-block mt-2" @click="ir_pagina_evento">
                                            <i class="far fa-external-link mr-2"></i>Página del evento
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="flex-grow-1">
                            <div class="card card-custom h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div>
                                            <div class="text-muted font-weight-bold mb-2">Personal</div>
                                            <h2 class="font-weight-bolder mb-2">{{ resumen.NOMBRE || '—' }}</h2>
                                            <div class="text-muted mb-4" style="max-width: 900px;">
                                                {{ resumen.DESCRIPCION_CORTA || '—' }}
                                            </div>
                                        </div>

                                        <div class="text-right">
                                            <span class="label label-lg label-inline label-light-primary">
                                                ID: {{ resumen.ID || '—' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Descripción larga (si la quieres mostrar) -->
                                    <div class="separator separator-dashed my-5"></div>

                                    <div class="webinar-descripcion-larga" v-if="resumen.DESCRIPCION_LARGA" v-html="resumen.DESCRIPCION_LARGA"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ====== DE UN VISTAZO (total + barra animada) ====== -->
                    <div class="card card-custom mb-8">
                        <div class="card-body">

                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <span class="bullet bullet-bar bg-success align-self-stretch mr-4" style="height: 42px;"></span>
                                    <div>
                                        <div class="font-weight-bolder font-size-h5 mb-1">De un vistazo</div>
                                        <div class="text">Inscritos totales (todas las fechas)</div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="d-flex align-items-baseline justify-content-end">
                                        <div class="font-size-h2 font-weight-bolder text-success mr-2">{{ total_general }}</div>
                                        <div class="text-muted font-weight-bold">inscritos</div>
                                    </div>
                                    <!-- 
                                    <div class="text-muted font-size-sm">
                                        Server time: {{ server_time || '—' }}
                                    </div>
                                    -->
                                </div>
                            </div>

                            <!-- Barra tipo “indeterminate” (barrido) para dar sensación de tiempo real -->
                            <div class="seguimiento-progress">
                                <div class="seguimiento-progress__bar"></div>
                            </div>

                            <div class="text-muted font-size-sm mt-3">
                                Actualización automática: cada {{ polling_segundos }}s
                            </div>

                        </div>
                    </div>

                    <!-- ====== LISTA DE FECHAS (STACK VERTICAL) ====== -->
                    <div class="card card-custom mb-8">
                        <div class="card-header border-0">
                            <div class="card-title">
                                <h3 class="card-label mb-0">Fechas</h3>
                                <span class="text-muted font-size-sm d-block">Totales por fecha e invitados</span>
                            </div>

                            <div class="card-toolbar">
                                <button class="btn btn-primary mr-2" type="button" @click="descargar_csv_global" :disabled="!fechas.length || cargando_csv_global === true">
                                    Descargar CSV (todo)
                                </button>

                                <!--
                                <button class="btn btn-light-primary btn-sm" type="button" @click="refrescar_todo" :disabled="cargando_totales || cargando_resumen">
                                    <i class="far fa-sync mr-2"></i>Actualizar
                                </button>
                                -->
                            </div>
                        </div>

                        <div class="card-body pt-2">

                            <!-- Sin fechas -->
                            <div v-if="fechas.length === 0" class="text-center text-muted py-10">
                                No hay fechas registradas para este webinar.
                            </div>

                            <!-- Fechas -->
                            <div v-for="(f, idx) in fechas" :key="f.id_webinar_fecha" class="mb-10">

                                <!-- Resumen de la fecha (tipo imagen) -->
                                <div class="d-flex align-items-start justify-content-between flex-wrap">

                                    <div class="d-flex align-items-start">
                                        <div class="symbol symbol-40 symbol-light-primary mr-4 flex-shrink-0">
                                            <span class="symbol-label">
                                                <i class="far fa-calendar-alt text-primary"></i>
                                            </span>
                                        </div>

                                        <div>
                                            <div class="font-weight-bolder font-size-lg mb-1">
                                                {{ formatear_fecha_visual(f.fecha_inicio) }}
                                            </div>

                                            <div class="text font-size-sm">
                                                <!--
                                                <span class="mr-4">
                                                    <i class="far fa-clock mr-2"></i>{{ formatear_hora_fecha(f.fecha_inicio) || '—' }} GMT-6
                                                </span>

                                                <span class="mr-4">
                                                    <i class="far fa-video mr-2"></i>{{ f.plataforma || 'Zoom' }}
                                                </span>
                                                -->
                                                <span>
                                                    <i class="far fa-users mr-2"></i>{{ f.total_inscritos || 0 }} participantes
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center mt-4 mt-md-0">
                                        <span class="label label-lg label-inline label-light-success font-weight-bold mr-3">
                                            {{ f.total_inscritos || 0 }}
                                        </span>

                                        <button class="btn btn-light-primary btn-sm mr-2" type="button" @click="descargar_csv_fecha(f)" :disabled="cargando_csv_fecha[f.id_webinar_fecha] === true">
                                            CSV (esta fecha)
                                        </button>
                                        <!--
                                        <button class="btn btn-light btn-sm" type="button" @click="refrescar_invitados_fecha(f)">
                                            <i class="far fa-sync mr-2"></i>Refrescar
                                        </button>
                                        -->
                                    </div>
                                </div>

                                <div class="separator separator-dashed my-5"></div>

                                <!-- Tabla sencilla de invitados -->
                                <table class="table table-separate table-head-custom table-checkable">
                                    <thead class="bg-white">
                                        <tr>
                                            <th style="width: 40%;">Nombre</th>
                                            <th style="width: 35%;">Email</th>
                                            <th style="width: 25%;">Fecha de inscripción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Loading -->
                                        <tr v-if="cargando_invitados_por_fecha[f.id_webinar_fecha] === true">
                                            <td colspan="3" class="text-center text-muted py-6">
                                                Cargando invitados...
                                            </td>
                                        </tr>

                                        <!-- Empty -->
                                        <tr v-else-if="(invitados_por_fecha[f.id_webinar_fecha] || []).length === 0">
                                            <td colspan="3" class="text-center text-muted py-6">
                                                Sin invitados para esta fecha (por ahora).
                                            </td>
                                        </tr>

                                        <!-- Rows -->
                                        <tr v-else v-for="inv in (invitados_por_fecha[f.id_webinar_fecha] || [])"
                                            :key="inv.id || (inv.email + inv.fecha_inscripcion)">
                                            <td>
                                                <p class="font-weight-bold font-size-lg mb-0">{{ inv.nombre || '—' }}</p>
                                            </td>
                                            <td>{{ inv.email || '—' }}</td>
                                            <td>{{ inv.fecha_inscripcion || '—' }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="d-flex justify-content-center align-items-center mt-3 flex-wrap w-100">
                                    <div class="d-flex flex-wrap py-2 mr-3">

                                        <div class="ml-2 my-auto">Ver</div>

                                        <div class="mr-6 my-auto ml-3" style="min-width: 120px;">
                                            <select
                                                class="form-control form-control-sm form-control-solid px-6"
                                                v-model.number="(paginacion_por_fecha[f.id_webinar_fecha] || {}).limit"
                                                @change="cambiar_limit_fecha(f)"
                                                :disabled="cargando_invitados_por_fecha[f.id_webinar_fecha] === true"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                data-original-title="Selecciona una cantidad de registros para ver por página">
                                                <option v-for="n in limites_por_pagina" :key="n" :value="n">
                                                    {{ n }} registros
                                                </option>
                                            </select>
                                        </div>

                                        <button type="button"
                                            class="btn btn-icon btn-sm btn-light mr-2 my-1"
                                            :disabled="((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) <= 1 || cargando_invitados_por_fecha[f.id_webinar_fecha] === true"
                                            @click="ir_primera_pagina_fecha(f)">
                                            <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-light mr-2 my-1"
                                            :disabled="((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) <= 1 || cargando_invitados_por_fecha[f.id_webinar_fecha] === true"
                                            @click="refrescar_invitados_fecha(f, ((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) - 1)">
                                            <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                        </button>

                                        <span class="text-muted ml-20 mr-20 mt-3">
                                            Página
                                            <b>{{ (paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1 }}</b>
                                            de
                                            <b>{{ (paginacion_por_fecha[f.id_webinar_fecha] || {}).total_pages || 1 }}</b>
                                        </span>

                                        <button type="button"
                                            class="btn btn-sm btn-light mr-2 my-1"
                                            :disabled="((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) >= ((paginacion_por_fecha[f.id_webinar_fecha] || {}).total_pages || 1) || cargando_invitados_por_fecha[f.id_webinar_fecha] === true"
                                            @click="refrescar_invitados_fecha(f, ((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) + 1)">
                                            Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-icon btn-sm btn-light mr-2 my-1"
                                            :disabled="((paginacion_por_fecha[f.id_webinar_fecha] || {}).page || 1) >= ((paginacion_por_fecha[f.id_webinar_fecha] || {}).total_pages || 1) || cargando_invitados_por_fecha[f.id_webinar_fecha] === true"
                                            @click="ir_ultima_pagina_fecha(f)">
                                            <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                        </button>

                                    </div>
                                </div>
                                <!-- Separador entre fechas -->
                                <div v-if="idx < fechas.length - 1" class="separator separator-solid my-8"></div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?= $_REQUEST['id_curso'] ? '<script>var id_curso = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_curso = null </script>'?>; 

<style>
.webinar-descripcion-larga p {
    margin-bottom: .75rem;
}

.seguimiento-progress {
    position: relative;
    width: 100%;
    height: 8px;
    background: #e9f7ef;
    border-radius: 999px;
    overflow: hidden;
}
.seguimiento-progress__bar {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 0%;
    background: rgba(26, 201, 100, 0.9);
    border-radius: 999px;
    animation: seguimiento_loader 5s linear infinite;
}

@keyframes seguimiento_loader {
    0% {
        width: 0%;
    }
    90% {
        width: 100%;
        opacity: 1;
    }
    100% {
        width: 100%;
        opacity: 0;
    }
}

.seguimiento-fecha-card {
    transition: transform .12s ease, box-shadow .12s ease;
}

.seguimiento-fecha-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(0, 0, 0, .06);
}
</style>