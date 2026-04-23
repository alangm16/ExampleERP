<style>
	.btn-group {
		display: flex;
		flex-flow: row nowrap;

	}

	.dropdown-toggle {
		flex: 1;
	}

	.modal-dropdown {
        max-width: 100% !important;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
    }
	#modal-nuevo-documento .modal-body{
		max-height: 70vh;
  		overflow-y: auto;
	}
	#modal-nuevo-documento .dropdown-menu{
		max-height: 50vh;
  		overflow-y: auto;
	}
	/* Limitar el ancho de la celda que contiene el enlace */
	.enlace-cell {
		max-width: 150px; 
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap; 
	}

	.enlace-pequeno {
		font-size: 12px; 
		color: #007bff; 
		text-decoration: none; 
	}

	.enlace-pequeno:hover {
		text-decoration: underline; /* Subrayar al pasar el mouse */
	}
	#custom-pdf-modal {
	    position: fixed;
	    top: 0;
	    left: 0;
	    width: 100vw;
	    height: 100vh;
	    background: rgba(0,0,0,0.8);
	    display: flex;
	    justify-content: center;
	    align-items: center;
	    z-index: 99999;
	}

	.pdf-modal-content {
	    width: 90%;
	    height: 90%;
	    background: white;
	    display: flex;
	    flex-direction: column;
	    border-radius: 8px;
	    overflow: hidden;
	}
	.pdf-modal-header {
	    background: #333;
	    color: white;
	    padding: 15px;
	    display: flex;
	    justify-content: space-between;
	    align-items: center;
	}
	.pdf-modal-header button {
	    background: #ff4d4d;
	    border: none;
	    color: white;
	    padding: 5px 12px;
	    cursor: pointer;
	    border-radius: 4px;
	}
	.pdf-modal-content iframe {
	    flex: 1;
	    width: 100%;
	    height: 100%;
	}
</style>

<script>
    window.global_reposerver = "<?= GLOBAL_PUBLIC_REPO ?>";
</script>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content-clase" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();"
					class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Clases
				</h5>
				<div v-if="nombre != null && fecha_min != null && fecha_max != null" class="d-flex">
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<div class="d-flex align-items-center">
						<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{nombre}}</h5>
					</div>
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<div class="d-flex align-items-center">
						<h5 class="text-dark-75 font-weight-bold-50 mt-2 mb-2 mr-5">Del {{fecha_min}} al {{fecha_max}}
						</h5>
					</div>
				</div>

			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">				
				<button type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Cambiar disponibilidad"
					v-on:click="confirmar_disponibilidad_certificado();">
					<i class="fas fa-user-graduate icon-sm"></i>
					Disponibilidad
				</button>
				<button v-if="contenidos[0]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar clase"
					v-on:click="show_modal_nueva_clase('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar clase
				</button>
				<button v-if="contenidos[0]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Guardar orden de las clases"
					v-on:click="gestion_de_guardado();">
					<i class="far fa-save icon-sm"></i>
					Guardar orden
				</button>
				<button v-if="contenidos[1]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar tarea"
					v-on:click="show_modal_nueva_tarea('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar tarea
				</button>
				<button v-if="contenidos[2]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar documento adjunto"
					v-on:click="show_modal_nuevo_documento('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar documento
				</button>
				<button v-if="contenidos[4]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Cargar tarea a alumno"
					v-on:click="show_modal_carga_tarea('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Cargar tarea
				</button>
				<button v-if="contenidos[3]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar fecha importante"
					v-on:click="show_modal_nueva_fecha('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar fecha
				</button>
				<button v-if="contenidos[5]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Guardar cambios"
					v-on:click="guardar_lista_asistencia();">
					<i class="far fa-save icon-sm"></i>
					Guardar asistencia
				</button>
				<button v-if="contenidos[6]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar documento adjunto"
					v-on:click="show_modal_nuevo_documento_curso('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar documento
				</button>
				<button v-if="contenidos[7]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Guardar datos generales"
					v-on:click="guardar_datos_generales()">
					<i class="far fa-save icon-sm"></i>
					Guardar datos
				</button>
				<button v-if="contenidos[8]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Agregar grabación"
					v-on:click="show_modal_nueva_grabacion('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Agregar grabación
				</button>
				<button v-if="contenidos[9]" type="button" class="btn btn-primary mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Asignar quiz a clase"
					v-on:click="show_modal_nuevo_quiz('insertar');">
					<i class="far fa-plus-square icon-sm"></i>
					Asignar quiz
				</button>
				<div class="dropdown dropdown-inline ml-2">
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_curso(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown"
						aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_curso(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-body">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active tabsmenu" v-on:click="mostrar_vista(8)" id="opcion8">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(1)" id="opcion1">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Clases</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(4)" id="opcion4">
									<span class="nav-icon">
										<i class="fas fa-calendar"></i>
									</span>
									<span class="nav-text font-size-lg">Fechas Importantes</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(7)" id="opcion7">
									<span class="nav-icon">
										<i class="fas fa-folder"></i>
									</span>
									<span class="nav-text font-size-lg">Documentos Adjuntos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(3)" id="opcion3">
									<span class="nav-icon">
										<i class="fas fa-folder-open"></i>
									</span>
									<span class="nav-text font-size-lg">Documentos Clases</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(9)" id="opcion9">
									<span class="nav-icon">
									<i class="fas fa-video"></i> <!-- Icono de grabaciones -->
									</span>
									<span class="nav-text font-size-lg">Grabaciones</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(6)" id="opcion6">
									<span class="nav-icon">
										<i class="fas fa-tasks"></i>
									</span>
									<span class="nav-text font-size-lg">Lista de Asistencia</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(2)" id="opcion2">
									<span class="nav-icon">
										<i class="fas fa-pencil-ruler"></i>
									</span>
									<span class="nav-text font-size-lg">Tareas</span>
								</a>
							</li>
							<li class="nav-item mr-3" v-if="visualizar_tareas">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(5)" id="opcion5">
									<span class="nav-icon">
										<i class="fas fa-clipboard-check"></i>
									</span>
									<span class="nav-text font-size-lg">Entregas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(10)" id="opcion10">
									<span class="nav-icon">
										<i class="fas fa-question-circle"></i>
									</span>
									<span class="nav-text font-size-lg">Quizzes</span>
								</a>
							</li>
							<li class="nav-item mr-3" v-if="visualizar_entregas_quiz">
								<a class="nav-link tabsmenu" v-on:click="mostrar_vista(11)" id="opcion11">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Entregas de quizzes</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content" style="min-height: 61vh; max-height: 61vh; overflow-y: auto;">
							<!--begin::Container-->
							<div class="container-fluid" v-if="contenidos[0]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<div class="timeline-item" v-for="(clase, index) in clases"
											style="border-bottom: 1px dashed #e2e2e2;">
											<div class="timeline-content">
												<div class="d-flex align-items-center justify-content-between mb-5">
													<div class="mr-2">
														<a href="#"
															class="text-dark-75 text-hover-primary font-weight-bold">{{clase.TITULO}}</a>
														<span class="text-muted ml-2">Clase #{{index+1}}</span>
														<!-- <span class="label label-light-success font-weight-bolder label-inline ml-2">new</span> -->
													</div>
												</div>
												<p v-html="clase.DESCRIPCION" class="p-0"></p>
												<p v-html="clase.FECHA_CLASE" class="p-0"></p>
												<p v-if="clase.ENLACE" class="p-0 mt-2">
													<a :href="clase.ENLACE" target="_blank" class="btn btn-sm btn-primary">
														<i class="fas fa-video mr-1"></i>Unirse a la clase
													</a>
												</p>
											</div>
											<div class="separator separator-dashed my-20"></div>
											<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
												<div class="dropdown " data-toggle="tooltip" title=""
													data-placement="left" data-original-title="Editar clase"
													style="text-align: end; display: block; margin: 0 0 0 auto;">
													<button v-on:click="show_modal_nueva_clase('editar', clase.ID);"
														class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
														<i class="fas fa-edit"></i>
													</button>
													<!--button
															v-on:click="show_modal_nueva_clase('duplicar', clase.ID)"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
															<i class="fas fa-clone"></i>
														</button-->
												</div>
												<div class="dropdown ml-2" data-toggle="tooltip" title=""
													data-placement="left" data-original-title="Eliminar clase">
													<button v-on:click="confirmar_archivado(clase.ID);"
														class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2">
														<i class="fas fa-trash-alt"></i>
													</button>
													<a class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-1"
														@click="up(index)">
														<i class="fas fa-arrow-up"></i>
													</a>
													<a class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-1"
														@click="down(index)">
														<i class="fas fa-arrow-down"></i>
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div v-if="clases === null || clases.length == 0"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay clases registradas con este webinar!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[1]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
									<!-- filtro principal -->

										<!-- <div class="mb-3"> 
											<button type="button" class="btn btn-secondary dropdown-toggle"
												data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
												style="min-width: 200px;">
												{{clase_filtro}}
											</button>
											<div class="dropdown-menu dropdown-menu-left" style="min-width: 200px;"
												id="dropdownMenuButtonTareas" ref="dropdownMenu">
												<button class="dropdown-item" type="button"
													v-on:click="asignar_clase_filtro(0, 'Todas las clases')">Todas las
													clases</button>
												<button class="dropdown-item" v-for="(clase, index) in clases"
													type="button"
													v-on:click="asignar_clase_filtro(clase.ID, clase.TITULO)">{{clase.TITULO}}</button>
											</div>
										</div> -->
										
										<div class="mb-3">
											<select class="btn btn-secondary dropdown-toggle"
											style="min-width: 150px; padding: 0.5rem; background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 0.375rem; max-height: 150px; overflow-y: auto;"
											@change="(event) => asignar_clase_filtro(event.target.value, event.target.options[event.target.selectedIndex].text)">
												<option value="0">Todas las clases</option>
												<option v-for="(clase, index) in clases" 
														:key="index" 
														:value="clase.ID">
												{{ clase.TITULO }}
												</option>
											</select>
										</div>


										<!-- ------------------------------------------------------- -->

										<table class="table">
											<thead>
												<tr>
													<th>Título</th>
													<th>Descripcion</th>
													<th>Clase</th>
													<th>Documento</th>
													<th>Fecha</th>
													<th>Hora</th>
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="tarea in tareas">
													<td style="width: 20%;">{{tarea.TITULO}}</td>
													<td style="width: 20%;">{{tarea.DESCRIPCION}}</td>
													<td style="width: 20%;">{{tarea.TITULO_CLASE}}</td>
													<td style="vertical-align: middle;">
														<a v-if="tarea.DOCUMENTO_ADJUNTO !== null"
															:href="'<?= GLOBAL_PUBLIC_REPO ?>/' + tarea.DOCUMENTO_ADJUNTO"
															target="_blank"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon"
															style="margin-left: 40%;">
															<i class="fas fa-file-pdf"></i>
														</a>
														<p v-else></p>
													</td>
													<td>{{tarea.FECHA_ENTREGA}}</td>
													<td>{{tarea.HORA_ENTREGA}}</td>
													<td>
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_nueva_tarea('editar', tarea.ID);">Editar tarea</a>
																<a class="dropdown-item" @click="mostar_entregas(tarea.ID), mostrar_vista(5);">Ver entregas</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="confirmar_archivado_tarea(tarea.ID);">Archivar tarea</a>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="tareas.length === 0 || tareas === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay tareas registradas!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[2]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<div class="mb-3">
											<button type="button" class="btn btn-secondary dropdown-toggle"
												style="min-width: 200px;" data-toggle="dropdown" aria-haspopup="true"
												aria-expanded="true">
												{{clase_filtro_doc}}
											</button>
											<div class="dropdown-menu dropdown-menu-left" style="min-width: 200px;">
												<button class="dropdown-item" type="button"
													v-on:click="asignar_clase_filtro_doc(0, 'Todas las clases')">Todas
													las
													clases</button>
												<button class="dropdown-item" v-for="(clase, index) in clases"
													type="button"
													v-on:click="asignar_clase_filtro_doc(clase.ID, clase.TITULO)">{{clase.TITULO}}</button>
											</div>
										</div>
										<table class="table">
											<thead>
												<tr>
													<th style="width: 25%;">Título</th>
													<th style="width: 25%;">Descripcion</th>
													<th style="width: 25%;">Clase</th>
													<th>Documento adjunto</th>
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="doc in documentos">
													<td>{{doc.TITULO}}</td>
													<td>{{doc.DESCRIPCION}}</td>
													<td>{{doc.TITULO_CLASE}}</td>
													<td>
														<a v-if="doc.DOCUMENTO_ADJUNTO !== null"
															:href="'<?= GLOBAL_PUBLIC_REPO ?>/' + doc.DOCUMENTO_ADJUNTO"
															target="_blank"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon"
															style="margin-left: 15%;">
															<i class="fas fa-file-pdf"></i>
														</a>
														<p v-else>Sin documento adjunto</p>
													</td>
													<td>
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_nuevo_documento('editar', doc.ID);">Editar documento</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="confirmar_archivado_documento(doc.ID);">Archivar documento</a>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="documentos.length === 0 || documentos === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay documentos adjuntos registrados!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[8]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<div class="mb-3">
											<button type="button" class="btn btn-secondary dropdown-toggle"
												style="min-width: 200px;" data-toggle="dropdown" aria-haspopup="true"
												aria-expanded="true">
												{{clase_filtro_rec}}
											</button>
											<div class="dropdown-menu dropdown-menu-left" style="min-width: 200px;">
												<button class="dropdown-item" type="button"
													v-on:click="asignar_clase_filtro_rec(0, 'Todas las clases')">Todas
													las
													clases</button>
												<button class="dropdown-item" v-for="(clase, index) in clases"
													type="button"
													v-on:click="asignar_clase_filtro_rec(clase.ID, clase.TITULO)">{{clase.TITULO}}</button>
											</div>
										</div>
										<table class="table">
										<thead>
											<tr>
												<th>Título</th>
												<th>Descripcion</th>
												<th>Enlace de Zoom</th>
												<th>Fecha</th>
												<th>Acciones</th>
											</tr>
										</thead>
										<tbody>
										<tbody>
											<tr v-for="grabacion in grabaciones" :key="grabacion.ID">
												<td>{{ grabacion.TITULO }}</td>
												<td>{{ grabacion.DESCRIPCION }}</td>
												<td class="enlace-cell">
													<a :href="grabacion.ENLACE" target="_blank" class="enlace-pequeno">{{ grabacion.ENLACE }}</a>
												</td>
												<td>{{ grabacion.FECHA_CREACION }}</td>
												<td>
													<div class="btn-group dropdown">
														<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">
															Opciones
														</button>
														<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
															<a class="dropdown-item" href="#" v-on:click="show_modal_nueva_grabacion('editar', grabacion.ID);">
																Editar
															</a>
															<div class="dropdown-divider"></div>
															<a class="dropdown-item" href="#" v-on:click="confirmar_archivado_grabacion(grabacion.ID);">
																Eliminar
															</a>
														</div>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
									</div>
								</div>
								<div v-if="grabaciones.length === 0 || grabacion === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay grabaciones registradas!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[3]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<table class="table">
											<thead>
												<tr>
													<th>Fecha</th>
													<th>Descripcion</th>
													<th>Relevancia</th>													
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="fecha in fechas">
													<td style="width: 25%;">{{fecha.FECHA}}</td>
													<td style="width: 40%;">{{fecha.DESCRIPCION}}</td>
													<td style="width: 25%;">{{fecha.RELEVANCIA}}</td>
													<td><a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
															type="button"
															v-on:click="show_modal_nueva_fecha('editar', fecha.ID);">
															<i class="fas fa-edit"></i>
														</a>
														<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2" type="button" v-on:click="confirmar_archivado_fecha(fecha.ID);">
															<i class="fas fa-trash"></i>
														</a>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="fechas.length === 0 || fechas === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay fechas importantes registradas!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[4]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<table class="table">
											<thead>
												<tr>
													<th>Alumno</th>
													<th>Entrega</th>
													<th>Fecha</th>													
													<th>Comentario</th>
													<th>Calificación</th>
													<th v-if="calificacion">Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="entrega in entregas">
													<td style="width: 25%;">{{entrega.NOMBRE}} {{entrega.APELLIDO}}</td>
													<td style="width:5%;">
													    <div class="d-flex gap-4 justify-content-start">
													        <a href="javascript:void(0)"
													           @click="ver_archivo_tarea(entrega)"
													           class="btn btn-link-primary btn-hover-link-primary btn-sm">
													            Ver archivo
													        </a>
													    </div>
													</td>
													</td>
													<td style="width: 25%;">{{entrega.FECHA_CREACION}}</td>			
													<td style="width: 30%;">{{entrega.COMENTARIO}}</td>													
													<td style="width: 20%;" v-if="calificacion"><p style="margin-left: 30%;">{{entrega.CALIFICACION}}/{{total_preguntas}}</p></td>
													<td style="width: 20%;" v-else><p> -- No Aplica --</p></td>
													<td v-if="calificacion">
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_calificar_tarea(entrega.ID);">Calificar entrega</a>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="entregas.length === 0 || entregas === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No se han registrado entregas de esta tarea!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[5]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items" style="overflow-y: auto; overflow-x: auto; max-width: 100%;">
										<table class="table">
											<thead>
												<tr>
													<th style="min-width: 115px; max-width: 170px;">Alumno</th>
													<th v-for="clase in clases" style="min-width: 115px; max-width: 235px; text-align: center;">{{clase.TITULO}}</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="alumno in alumnos">
													<td style="min-width: 115px; max-width: 170px;">{{alumno.NOMBRE}} {{alumno.APELLIDO}}</td>
													<td v-for="clase in clases" :key="clase.ID" style="min-width: 115px; max-width: 235px; text-align: center;">
														<input type="checkbox" :id="'checkbox-' + alumno.ID_USUARIO + '-' + clase.ID" name="select"
														:checked="isAsistenciaChecked(alumno.ID_USUARIO, clase.ID)">
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="clases === null || alumnos === null" 
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">¡No hay clases ni alumnos para este curso!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
							</div>
							<div class="container-fluid" v-if="contenidos[6]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<table class="table">
											<thead>
												<tr>
													<th style="width: 25%;">Título</th>
													<th style="width: 25%;">Descripcion</th>													
													<th>Documento adjunto</th>
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="doc in documentos_curso">
													<td>{{doc.TITULO}}</td>
													<td>{{doc.DESCRIPCION}}</td>													
													<td>
														<a v-if="doc.DOCUMENTO_ADJUNTO !== null"
															:href="'<?= GLOBAL_PUBLIC_REPO ?>/' + doc.DOCUMENTO_ADJUNTO"
															target="_blank"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon"
															style="margin-left: 15%;">
															<i class="fas fa-file-pdf"></i>
														</a>
														<p v-else>Sin documento adjunto</p>
													</td>
													<td><a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
															type="button"
															v-on:click="show_modal_nuevo_documento_curso('editar', doc.ID);">
															<i class="fas fa-edit"></i>
														</a>
														<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2"
															type="button"
															v-on:click="confirmar_archivado_documento_curso(doc.ID);">
															<i class="fas fa-trash"></i>
														</a>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="documentos_curso.length === 0 || documentos_curso === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay documentos adjuntos registrados!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[9]">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<div class="mb-3">
											<button type="button" class="btn btn-secondary dropdown-toggle"
												style="min-width: 200px;" data-toggle="dropdown" aria-haspopup="true"
												aria-expanded="true">
												{{clase_filtro_quiz}}
											</button>
											<div class="dropdown-menu dropdown-menu-left" style="min-width: 200px;">
												<button class="dropdown-item" type="button"
													v-on:click="asignar_clase_filtro_quiz(0, 'Todas las clases')">Todas las clases</button>
												<button class="dropdown-item" v-for="(clase, index) in clases"
													type="button"
													v-on:click="asignar_clase_filtro_quiz(clase.ID, clase.TITULO)">{{clase.TITULO}}</button>
											</div>
										</div>
										<table class="table">
											<thead>
												<tr>
													<th>Quiz</th>
													<th>Clase asignada</th>
													<th>Orden</th>
													<th>Obligatorio</th>
													<th>Fecha inicio</th>
													<th>Fecha fin</th>
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="quiz in quizzes_clases" :key="quiz.ID">
													<td>{{ quiz.NOMBRE_QUIZ }}</td>
													<td>{{ quiz.TITULO_CLASE }}</td>
													<td>{{ quiz.ORDEN }}</td>
													<td>
														<span v-if="quiz.OBLIGATORIO == 1" class="badge badge-success">Obligatorio</span>
														<span v-else class="badge badge-secondary">Opcional</span>
													</td>
													<td>
														<span v-if="quiz.FECHA_INICIO">{{ quiz.FECHA_INICIO }}</span>
														<span v-else class="text-muted font-italic">Sin fecha de inicio</span>
													</td>
													<td>
														<span v-if="quiz.FECHA_FIN">{{ quiz.FECHA_FIN }}</span>
														<span v-else class="text-muted font-italic">Sin fecha de fin</span>
													</td>
													<td>
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">
																Opciones
															</button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" href="#" v-on:click="show_modal_nuevo_quiz('editar', quiz.ID);">
																	Editar
																</a>
																<a class="dropdown-item" href="#" v-on:click="mostrar_entregas_quiz(quiz.ID_QUIZZ), mostrar_vista(11);">
																	Ver entregas
																</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" href="#" v-on:click="confirmar_archivado_quiz(quiz.ID);">
																	Eliminar
																</a>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="quizzes_clases.length === 0 || quizzes_clases === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No hay quizzes asignados a las clases!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<div class="container-fluid" v-if="contenidos[7]">
								<!-- begin::Timeline -->
								 <div class="timeline timeline-1">
									<div class="timeline-items">
										<div class="row">
											<div class="col-xl-8 my-2">
												<!-- <div class="row">
													<label class="col-3"></label>
													<div class="col-9">
														<h6 class="text-dark font-weight-bold mb-10">{{ desc }}</h6>
													</div>
												</div> -->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Link WhatsApp</label>
													<div class="col-9">
														<input v-model="link_whatsapp" v-on:input="generar_qr(link_whatsapp)" class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Código Qr</label>
													<div class="col-9">
														<div id="qr" name="qr"></div>
														<span class="form-text">Link de qr: <strong>{{qrcode.link}}</strong></span>
														<span class="form-text text-muted">El código qr se genera a partir del link de WhatsApp</span>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Link Zoom</label>
													<div class="col-9">
														<input v-model="link_zoom" class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Manual</label>
													<div v-bind:class="[ manual_pdf ? 'd-none':'' ]" class="col-9">
														<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="manual">
															<div class="dropzone-msg dz-message needsclick">
																<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
																<span class="dropzone-msg-desc">Solo archivos pdf</span>
															</div>
														</div>
													</div>
													<div v-bind:class="[ !manual_pdf ? 'd-none':'' ]" class="col-9">
														<div class="d-flex flex-column align-items-center">
															<!--begin: botton change file-->
															<div class="dropdown dropdown-inline align-self-end">
																<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																	<i class="ki ki-bold-more-hor"></i>
																</a>
																<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																	<!--begin::Navigation-->
																	<ul class="navi navi-hover py-5">
																		<li class="navi-item">
																			<a href="" class="navi-link">
																				<span class="navi-icon">
																					<i class="flaticon2-delete"></i>
																				</span>
																				<span class="navi-text" @click="manual_pdf = null">Reemplazar</span>
																			</a>
																		</li>
																	</ul>
																	<!--end::Navigation-->
																</div>
															</div>
															<!--end: Tite-->
															<!--begin: Icon-->
															<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
															<!--end: Icon-->
															<!--begin: Tite-->
															<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + manual_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver manual.pdf</a>
															<!--end: Tite-->
														</div>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Presentación</label>
													<div v-bind:class="[ presentacion_pdf ? 'd-none':'' ]" class="col-9">
														<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="presentacion">
															<div class="dropzone-msg dz-message needsclick">
																<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
																<span class="dropzone-msg-desc">Solo archivos pdf</span>
															</div>
														</div>
													</div>
													<div v-bind:class="[ !presentacion_pdf ? 'd-none':'' ]" class="col-9">
														<div class="d-flex flex-column align-items-center">
															<!--begin: botton change file-->
															<div class="dropdown dropdown-inline align-self-end">
																<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																	<i class="ki ki-bold-more-hor"></i>
																</a>	
																<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																	<!--begin::Navigation-->
																	<ul class="navi navi-hover py-5">
																		<li class="navi-item">
																			<a href="" class="navi-link">
																				<span class="navi-icon">
																					<i class="flaticon2-delete"></i>
																				</span>
																				<span class="navi-text" @click="presentacion_pdf = null">Reemplazar</span>
																			</a>
																		</li>
																	</ul>
																	<!--end::Navigation-->
																</div>
															</div>
															<!--end: Tite-->
															<!--begin: Icon-->
															<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
															<!--end: Icon-->
															<!--begin: Tite-->
															<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + presentacion_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver presentacion.pdf</a>
															<!--end: Tite-->
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								 </div>
							</div>
							<div class="container-fluid" v-if="visualizar_entregas_quiz">
								<!--begin::Timeline-->
								<div class="timeline timeline-1">
									<div class="timeline-items">
										<table class="table">
											<thead>
												<tr>
													<th>Alumno</th>
													<th>Calificación</th>
													<th>Comentarios</th>
													<th>Fecha de entrega</th>
													<th>Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="entrega in entregas_quiz">
													<td style="width: 20%;">{{entrega.NOMBRE}} {{entrega.APELLIDO}}</td>
													<td style="width: 15%;">
														<span v-if="entrega.CALIFICACION" class="badge badge-success">
															{{entrega.CALIFICACION}}/{{total_preguntas}}
														</span>
														<span v-else class="badge badge-secondary">Sin calificar</span>
													</td>
													<td style="width: 25%;">{{entrega.COMENTARIOS || 'Sin comentarios'}}</td>
													<td style="width: 20%;">{{entrega.FECHA_CREACION}}</td>
													<td style="width: 20%;">
														<button class="btn btn-sm btn-primary" @click="mostrar_respuestas_usuario(id_quiz, entrega.ID_USUARIO)">
															Ver respuestas
														</button>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-if="entregas_quiz.length === 0 || entregas_quiz === null"
									class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
									<div class="alert-icon"><i class="flaticon-warning"></i></div>
									<div class="alert-text">No se han registrado entregas de este quiz!</div>
									<div class="alert-close">
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true"><i class="ki ki-close"></i></span>
										</button>
									</div>
								</div>
								<!--end::Timeline-->
							</div>
							<!--end::container-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade" id="modal-nueva-clase" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nueva-clase-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-clase-label">Agregar / Editar clase</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Título <span class="text-danger">*</span></label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="clase_a_editar.TITULO" class="form-control" type="text" placeholder="Escribe el título de la clase">
							</div>
							<span class="form-text text-muted">Nombre descriptivo para identificar la clase</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción <span class="text-danger">*</span></label>
						<div class="col-9">
							<div class="input-group">
								<textarea v-model="clase_a_editar.DESCRIPCION" class="form-control" rows="4" placeholder="Describe el contenido y objetivos de esta clase"></textarea>
							</div>
							<span class="form-text text-muted">Información detallada sobre lo que se verá en esta clase</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Enlace de la clase</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="clase_a_editar.ENLACE" class="form-control" type="text" placeholder="https://zoom.us/j/... o https://meet.google.com/...">
							</div>
							<span class="form-text text-muted">Ingresa el enlace de Zoom o Meet para esta clase (opcional)</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Etiqueta</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="clase_a_editar.ETIQUETA" class="form-control" type="text" placeholder="Ej: Módulo 1, Sesión 2, etc.">
							</div>
							<span class="form-text text-muted">Etiqueta opcional para organizar las clases (opcional)</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha de la clase <span class="text-danger">*</span></label>
						<div class="col-9">
							<div class="input-group">
								<input class="form-control" type="date" id="example-date-input"
									v-model="clase_a_editar.FECHA_CLASE" :min="fecha_min" :max="fecha_max" />
							</div>
							<span class="form-text text-muted">La fecha debe estar dentro del periodo del {{fecha_min}} al {{fecha_max}}</span>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_clase()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-nueva-tarea" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nueva-tarea-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-tarea-label">Agregar / Editar tarea</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label>Clase <span class="text-danger">*</span></label>
						<select v-model="tarea_a_editar.ID_WEBINAR_CLASE" class="form-control">
							<option value="">Selecciona una clase</option>
							<option v-for="clase in clases" :key="clase.ID" :value="clase.ID">
								{{ clase.TITULO }}
							</option>
						</select>
					</div>
					<div class="form-group">
						<label>Título <span class="text-danger">*</span></label>
						<input v-model="tarea_a_editar.TITULO" class="form-control" type="text" placeholder="Escribe el título de la tarea">
					</div>
					<div class="form-group">
						<label>Descripción <span class="text-danger">*</span></label>
						<textarea v-model="tarea_a_editar.DESCRIPCION" class="form-control" placeholder="Describe la tarea"></textarea>
					</div>
					<div class="form-group">
						<label>Fecha de entrega <span class="text-danger">*</span></label>
						<input class="form-control" type="date" v-model="tarea_a_editar.FECHA_ENTREGA" :min="fecha_min" :max="fecha_max" />
						<span class="form-text text-muted">La fecha debe estar dentro del periodo del {{fecha_min}} al {{fecha_max}}</span>
					</div>
					<div class="form-group">
						<label>Hora de entrega <span class="text-danger">*</span></label>
						<input v-model="tarea_a_editar.HORA_ENTREGA" class="form-control" type="time">
					</div>
					<div class="form-group">
						<label>Calificación</label>
						<span class="switch switch-outline switch-icon switch-primary switch-sm">
							<label>
								<input type="checkbox" class="switch-modulo" v-model="tarea_a_editar.CALIFICACION"  name="select" :true-value="1" :false-value="0"/>
								<span></span>
							</label>
						</span>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Documento adjunto: </label>
						<div v-bind:class="[ documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="doc_dropzone">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.
									</h3>
									<span class="dropzone-msg-desc">Solo archivos pdf</span>
								</div>
							</div>
						</div>
						<div v-bind:class="[ !documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="d-flex flex-column align-items-center">
								<div class="dropdown dropdown-inline align-self-end">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
										data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-left">
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-delete"></i>
													</span>
													<span class="navi-text"
														@click="vaciarDropzone()">Reemplazar</span>
												</a>
											</li>
										</ul>

									</div>
								</div>

								<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
								<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + documento_pdf" target="_blank"
									class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver documento adjunto</a>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_tarea()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-nuevo-documento" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nuevo-documento-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-documento-label">Agregar / Editar tarea</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label>Clase <span class="text-danger">*</span></label>
						<select v-model="documento_a_editar.ID_WEBINAR_CLASE" class="form-control">
							<option value="">Selecciona una clase</option>
							<option v-for="clase in clases" :key="clase.ID" :value="clase.ID">
								{{ clase.TITULO }}
							</option>
						</select>
					</div>
					<div class="form-group">
						<label>Título <span class="text-danger">*</span></label>
						<input v-model="documento_a_editar.TITULO" class="form-control" type="text" placeholder="Escribe el título del documento">
					</div>
					<div class="form-group">
						<label>Descripción <span class="text-danger">*</span></label>
						<textarea v-model="documento_a_editar.DESCRIPCION" class="form-control" placeholder="Describe el documento"></textarea>
					</div>
					<div class="form-group">
						<label>Enlace</label>
						<input v-model="documento_a_editar.ENLACE" class="form-control" type="text" placeholder="URL del documento (opcional)">
					</div>
					<div class="form-group row" v-if="documento_a_editar.ENLACE == null || documento_a_editar.ENLACE == ''">
						<label class="col-form-label col-lg-3 col-sm-12 text-lg-left">Documento adjunto</label>
						<div v-bind:class="[ documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="doc_dropzone_adj">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.
									</h3>
									<span class="dropzone-msg-desc">Solo archivos pdf</span>
								</div>
							</div>
						</div>
						<div v-bind:class="[ !documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="d-flex flex-column align-items-center">
								<div class="dropdown dropdown-inline align-self-end">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
										data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-left">
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-delete"></i>
													</span>
													<span class="navi-text"
														@click="vaciarDropzone()">Reemplazar</span>
												</a>
											</li>
										</ul>

									</div>
								</div>

								<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
								<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + documento_pdf" target="_blank"
									class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver documento adjunto</a>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_documento()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-tarea-alumno" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-tarea-alumno-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-tarea-alumno-label">Agregar / Editar tarea</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Alumno: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control form-control-sm form-control-solid ml-3 px-3" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un alumno" data-var-name="alumno_elegido" style="width: 85vh !important;" v-select2-app-alumno-entrega >
									<option :value="null">Todos los alumnos</option>
									<option v-for="alumno in alumnos" :value="alumno.ID_USUARIO"> {{ alumno.NOMBRE }} {{ alumno.APELLIDOS }}</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha Entrega: </label>
						<div class="col-9">
							<div class="input-group">
								<input class="form-control" type="date" id="example-date-input"
									v-model="fecha_tarea"/>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Calificación: </label>
						<div class="col-9">
							<div class="input-group">
								<input class="form-control" type="number" id="calificacion-tarea" 
									v-model="calificacion_tarea" :min=0 :max=10 />
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Comentarios: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea class="form-control" id="comentarios-tarea" v-model="comentarios_tarea" placeholder="Agregue comentarios sobre la actividad calificada (opcional)."></textarea>
							</div>
						</div>
					</div>			
					<div class="form-group row" v-if="documento_a_editar.ENLACE == null || documento_a_editar.ENLACE == ''">
						<label class="col-form-label col-lg-3 col-sm-12 text-lg-left">Documento adjunto</label>
						<div v-bind:class="[ documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_doc_tarea">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.
									</h3>
									<span class="dropzone-msg-desc">Solo archivos pdf</span>
								</div>
							</div>
						</div>
						<div v-bind:class="[ !documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="d-flex flex-column align-items-center">
								<div class="dropdown dropdown-inline align-self-end">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
										data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-left">
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-delete"></i>
													</span>
													<span class="navi-text"
														@click="vaciarDropzone()">Reemplazar</span>
												</a>
											</li>
										</ul>

									</div>
								</div>

								<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
								<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + documento_pdf" target="_blank"
									class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver documento adjunto</a>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_entrega_alumno()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-nueva-fecha" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nueva-fecha-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-fecha-label">Agregar / Editar fecha</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Relevancia: </label>
						<div class="btn-group col-9">
							<button type="button" class="btn btn-secondary dropdown-toggle modal-dropdown" data-toggle="dropdown"
								aria-haspopup="true" aria-expanded="false">
								{{clase_relevancia}}
							</button>
							<div class="dropdown-menu dropdown-menu-left" style="width: 96%;">
								<button class="dropdown-item modal-dropdown" type="button"
									v-on:click="asignar_clase_fecha_importante('Estándar')">Estándar</button>
									<button class="dropdown-item modal-dropdown" type="button"
									v-on:click="asignar_clase_fecha_importante('Urgente')">Urgente</button>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha Importante: </label>
						<div class="col-9">
							<div class="input-group">
								<input class="form-control" type="date" id="example-date-input"
									v-model="fecha_a_editar.FECHA" :min="fecha_min" :max="fecha_max" />
							</div>
						</div>
					</div>
					<div class="row">
						<p class="col-3">
						<p class="col-9 text-dark-75 font-weight-bold-50">La fecha debe estar dentro del periodo del
							{{fecha_min}} al {{fecha_max}}</p>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea v-model="fecha_a_editar.DESCRIPCION" class="form-control"></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_fecha()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-asignar-calificacion" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-asignar-calificacion-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-asignar-calificacion-label">Asignar calificación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Calificación: </label>
						<div class="col-9">
							<div class="input-group">
								<input class="form-control" type="number" id="calificacion-tarea" 
									v-model="calificacion_tarea" :min=0 :max=10 />
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Comentarios: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea class="form-control" id="comentarios-tarea" v-model="comentarios_tarea" placeholder="Agregue comentarios sobre la actividad calificada (opcional)."></textarea>
							</div>
						</div>
					</div>			
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_calificacion()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-nuevo-documento-curso" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nuevo-documento-curso-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-documento-curso-label">Agregar / Editar tarea</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Título: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="documento_curso_a_editar.TITULO" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea v-model="documento_curso_a_editar.DESCRIPCION" class="form-control"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-lg-3 col-sm-12 text-lg-left">Documento adjunto</label>
						<div v-bind:class="[ documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="doc_dropzone_adj_curso">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.
									</h3>
									<span class="dropzone-msg-desc">Solo archivos pdf</span>
								</div>
							</div>
						</div>
						<div v-bind:class="[ !documento_pdf ? 'd-none':'' ]" class="col-9">
							<div class="d-flex flex-column align-items-center">
								<div class="dropdown dropdown-inline align-self-end">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
										data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-left">
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-delete"></i>
													</span>
													<span class="navi-text"
														@click="vaciarDropzone()">Reemplazar</span>
												</a>
											</li>
										</ul>
									</div>
								</div>
								<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
								<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + documento_pdf" target="_blank"
									class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver documento adjunto</a>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_documento_curso()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-nueva-grabacion" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nueva-grabacion-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-grabacion-label">Agregar / Editar grabación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label>Clase <span class="text-danger">*</span></label>
						<select v-model="grabacion_a_editar.ID_WEBINAR_CLASE" class="form-control">
							<option value="">Selecciona una clase</option>
							<option v-for="clase in clases" :key="clase.ID" :value="clase.ID">
								{{ clase.TITULO }}
							</option>
						</select>
					</div>
					<div class="form-group">
						<label>Título <span class="text-danger">*</span></label>
						<input v-model="grabacion_a_editar.TITULO" class="form-control" type="text" placeholder="Escribe el título de la grabación">
					</div>
					<div class="form-group">
						<label>Descripción <span class="text-danger">*</span></label>
						<textarea v-model="grabacion_a_editar.DESCRIPCION" class="form-control" placeholder="Describe la grabación"></textarea>
					</div>
					<div class="form-group">
						<label>Enlace de Zoom <span class="text-danger">*</span></label>
						<input v-model="grabacion_a_editar.ENLACE" class="form-control" type="text" placeholder="URL de la grabación de Zoom">
					</div>
					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_grabacion()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- <div class="modal fade" id="modal-disponibilidad-certificado" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-disp-certificado" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="titulo-disp-certificado">Editar disponibilidad del certificado</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body text-center">
					<div class="form-group row">
						<label class="col-3 col-form-label">Disponible:  </label>				
						<div class="form-check form-switch" style="padding-top: calc(0.65rem + 1px);">
  							<input class="form-check-input" type="checkbox" role="switch" v-model="disponible" id="switchDefault">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_certificado()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div> -->
	<div class="modal fade" id="modal-nuevo-quiz" data-backdrop="static" tabindex="-1" role="dialog"
		aria-labelledby="modal-nuevo-quiz-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-quiz-label">Asignar quiz a clase</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Quiz <span class="text-danger">*</span></label>
						<div class="col-9">
							<select v-model="quiz_a_editar.ID_QUIZZ" class="form-control">
								<option value="" disabled>Selecciona un quiz</option>
								<option v-for="quiz in quizzes_disponibles" :key="quiz.ID" :value="quiz.ID">
									{{ quiz.NOMBRE }} - {{ quiz.DESCRIPCION }}
								</option>
							</select>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Clase <span class="text-danger">*</span></label>
						<div class="col-9">
							<select v-model="quiz_a_editar.ID_CLASE" class="form-control">
								<option value="" disabled>Selecciona una clase</option>
								<option v-for="clase in clases" :key="clase.ID" :value="clase.ID">
									{{ clase.TITULO }}
								</option>
							</select>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Orden</label>
						<div class="col-9">
							<input v-model="quiz_a_editar.ORDEN" type="number" class="form-control" placeholder="Orden de aparición" min="1">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Obligatorio</label>
						<div class="col-9">
							<span class="switch switch-outline switch-icon switch-primary switch-sm">
								<label>
									<input type="checkbox" v-model="quiz_a_editar.OBLIGATORIO" :true-value="1" :false-value="0"/>
									<span></span>
								</label>
							</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha inicio</label>
						<div class="col-9">
							<input v-model="quiz_a_editar.FECHA_INICIO" type="datetime-local" class="form-control">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha fin</label>
						<div class="col-9">
							<input v-model="quiz_a_editar.FECHA_FIN" type="datetime-local" class="form-control">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="guardar_quiz()">Guardar</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-respuestas-quiz" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-respuestas-quiz-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-respuestas-quiz-label">Respuestas del quiz</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="card card-custom mb-5">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">
									<i class="fas fa-question-circle text-primary mr-2"></i>
									Información del quiz
								</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-6">
									<div class="d-flex align-items-center mb-3">
										<i class="fas fa-clipboard-question text-primary mr-3" style="font-size: 1.2rem;"></i>
										<div>
											<h6 class="mb-0 font-weight-bold">{{quiz_info_modal.NOMBRE}}</h6>
											<span class="text-muted">{{quiz_info_modal.DESCRIPCION}}</span>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="d-flex align-items-center mb-3">
										<i class="fas fa-user-graduate text-info mr-3" style="font-size: 1.2rem;"></i>
										<div>
											<h6 class="mb-0 font-weight-bold">{{usuario_quiz_info.NOMBRE}} {{usuario_quiz_info.APELLIDO}}</h6>
											<span class="text-muted">
												<!-- <i class="fas fa-envelope mr-1"></i> -->
												{{usuario_quiz_info.EMAIL}}
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="card card-custom mb-5">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">
									<i class="fas fa-star text-warning mr-2"></i>
									Calificación y comentarios
								</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label class="font-weight-bold">Calificación <span class="text-danger">*</span></label>
										<div class="input-group">
											<input v-model="calificacion_quiz" type="number" class="form-control form-control-lg" min="0" :max="total_preguntas" step="1" placeholder="0">
											<div class="input-group-append">
												<span class="input-group-text">/</span>
											</div>
										</div>
										<span class="form-text text-muted">Calificación de 0 a {{respuestas_usuario_quiz.length}}</span>
									</div>
								</div>
								<div class="col-md-8">
									<div class="form-group">
										<label class="font-weight-bold">Comentarios del instructor</label>
										<textarea v-model="comentarios_quiz" class="form-control" rows="4" placeholder="Agregar comentarios sobre el desempeño del alumno en este quiz..."></textarea>
										<span class="form-text text-muted">Comentarios que verá el alumno sobre su desempeño</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card card-custom">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">
									<i class="fas fa-clipboard-list text-success mr-2"></i>
									Respuestas del alumno
									<span class="badge badge-light-primary ml-3">{{respuestas_usuario_quiz.length}} preguntas</span>
								</h3>
							</div>
						</div>
						<div class="card-body" style="max-height: 500px; overflow-y: auto;">
							<div v-for="(item, index) in respuestas_usuario_quiz" :key="index" class="mb-6">
								<div class="card card-custom card-stretch">
									<div class="card-header border-0">
										<div class="card-title">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary mr-4">
													<span class="symbol-label font-weight-bold font-size-h4">{{index + 1}}</span>
												</div>
												<div class="flex-grow-1">
													<h5 class="text-dark font-weight-bold mb-1">Pregunta {{index + 1}}</h5>
													<span :class="'badge badge-light-' + (item.pregunta.ES_ABIERTA == 1 ? 'info' : 'primary')">
														<i :class="'fas fa-' + (item.pregunta.ES_ABIERTA == 1 ? 'edit' : 'list') + ' mr-1'"></i>
														{{item.pregunta.ES_ABIERTA == 1 ? 'Pregunta abierta' : 'Opción múltiple'}}
													</span>
												</div>
												<div>
													<span v-if="item.respuesta_usuario && item.respuesta_usuario.ES_CORRECTA == 1" class="badge badge-success badge-lg">
														<i class="fas fa-check mr-1"></i>Correcta
													</span>
													<span v-else-if="item.respuesta_usuario && item.respuesta_usuario.ES_CORRECTA == 0" class="badge badge-danger badge-lg">
														<i class="fas fa-times mr-1"></i>Incorrecta
													</span>
													<span v-else class="badge badge-light-secondary badge-lg">
														<i class="fas fa-question mr-1"></i>Sin respuesta
													</span>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body pt-2">
										<div class="mb-4">
											<h6 class="text-dark-75 font-weight-bold mb-3">{{item.pregunta.PREGUNTA}}</h6>
										</div>
										<div v-if="item.pregunta.ES_ABIERTA == 1" class="mb-4">
											<div class="row">
												<div class="col-md-6">
													<div class="alert alert-custom alert-light-info fade show mb-0" role="alert">
														<div class="alert-icon">
															<i class="fas fa-user-edit"></i>
														</div>
														<div class="alert-text">
															<strong>Respuesta del alumno:</strong><br>
															<div class="mt-2 p-3 bg-light-info rounded">
																<span v-if="item.respuesta_usuario" class="text-dark">{{item.respuesta_usuario.RESPUESTA}}</span>
																<span v-else class="text-muted font-italic">Pregunta sin responder</span>
															</div>
														</div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="alert alert-custom alert-light-success fade show mb-0" role="alert">
														<div class="alert-icon">
															<i class="fas fa-check-circle"></i>
														</div>
														<div class="alert-text">
															<strong>Respuesta correcta:</strong><br>
															<div class="mt-2 p-3 bg-light-success rounded">
																<span v-if="item.respuesta_correcta" class="text-dark">{{item.respuesta_correcta.RESPUESTA}}</span>
																<span v-else class="text-muted font-italic">No hay respuesta correcta definida</span>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div v-if="item.pregunta.ES_ABIERTA == 1 && item.respuesta_usuario && item.respuesta_usuario.ES_CORRECTA == 0" class="row mt-3">
												<div class="col-12">
													<div class="card card-custom card-stretch">
														<div class="card-body py-3">
															<div class="form-check form-check-custom form-check-solid">
																<input class="form-check-input" type="checkbox" 
																	:id="'revisar_manual_' + index" 
																	v-model="item.revisar_manual"
																	style="width: 1.2rem; height: 1.2rem">
																<label class="form-check-label font-weight-bold text-primary ml-2" :for="'revisar_manual_' + index">
																	Marcar como correcta
																</label>
															</div>
															<div class="form-text text-muted mt-2">
																<i class="fas fa-info-circle mr-1"></i>
																Use esta opción si considera que la respuesta del alumno es correcta aunque el sistema la haya marcado como incorrecta
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										
										<div v-else-if="item.pregunta.ES_ABIERTA == 0" class="mb-4">
											<div class="row mb-3">
												<div class="col-md-6">
													<div class="card card-custom">
														<div class="card-header border-0 py-3">
															<h6 class="card-title font-weight-bold text-primary">
																<i class="fas fa-user-check mr-2"></i>Respuesta del alumno
															</h6>
														</div>
														<div class="card-body py-3">
															<div v-if="item.respuesta_usuario" class="d-flex align-items-center p-2 rounded" :class="item.respuesta_usuario.ES_CORRECTA == 1 ? 'bg-light-success' : 'bg-light-danger'">
																<div class="symbol symbol-30 mr-3">
																	<span class="symbol-label" :class="item.respuesta_usuario.ES_CORRECTA == 1 ? 'bg-success text-white' : 'bg-danger text-white'">
																		<i :class="item.respuesta_usuario.ES_CORRECTA == 1 ? 'fas fa-check' : 'fas fa-times'"></i>
																	</span>
																</div>
																<div>
																	<span class="font-weight-bold" :class="item.respuesta_usuario.ES_CORRECTA == 1 ? 'text-success' : 'text-danger'">
																		{{item.respuesta_usuario.RESPUESTA}}
																	</span>
																	<div class="text-muted font-size-sm">
																		{{item.respuesta_usuario.ES_CORRECTA == 1 ? 'Respuesta correcta' : 'Respuesta incorrecta'}}
																	</div>
																</div>
															</div>
															<div v-else class="alert alert-light-warning mb-0">
																<i class="fas fa-exclamation-triangle mr-2"></i>
																<strong>No seleccionó ninguna opción</strong>
															</div>
														</div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="card card-custom">
														<div class="card-header border-0 py-3">
															<h6 class="card-title font-weight-bold text-success">
																<i class="fas fa-star mr-2"></i>Respuesta correcta
															</h6>
														</div>
														<div class="card-body py-3">
															<div v-if="item.respuesta_correcta" class="d-flex align-items-center p-2 bg-light-success rounded">
																<div class="symbol symbol-30 mr-3">
																	<span class="symbol-label bg-success text-white">
																		<i class="fas fa-star"></i>
																	</span>
																</div>
																<div>
																	<span class="font-weight-bold text-success">{{item.respuesta_correcta.RESPUESTA}}</span>
																	<div class="text-muted font-size-sm">Esta era la respuesta correcta</div>
																</div>
															</div>
															<div v-else class="alert alert-light-secondary mb-0">
																<i class="fas fa-question-circle mr-2"></i>
																<strong>No hay respuesta correcta definida</strong>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="separator separator-dashed my-3"></div>
											<h6 class="text-dark-75 font-weight-bold mb-3">Todas las opciones:</h6>
											<div v-for="opcion in item.opciones" :key="opcion.ID" class="d-flex align-items-center p-2 mb-1 rounded border">
												<div class="symbol symbol-25 mr-3">
													<span v-if="opcion.CORRECTA == 1" class="symbol-label bg-success text-white">
														<i class="fas fa-star"></i>
													</span>
													<span v-else class="symbol-label bg-light-secondary text-muted">
														<i class="fas fa-circle"></i>
													</span>
												</div>
												<div class="flex-grow-1">
													<span class="font-weight-bold" :class="opcion.CORRECTA == 1 ? 'text-success' : 'text-dark'">{{opcion.RESPUESTA}}</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div v-if="respuestas_usuario_quiz.length === 0" class="alert alert-custom alert-outline-primary fade show" role="alert">
						<div class="alert-icon"><i class="flaticon-warning"></i></div>
						<div class="alert-text">Este usuario no ha respondido el quiz aún.</div>
					</div>
				</div>
				<div class="modal-footer bg-light">
					<div class="d-flex justify-content-between w-100">
						<div class="d-flex align-items-center">
							<i class="fas fa-info-circle text-muted mr-2"></i>
							<span class="text-muted font-size-sm">Los comentarios serán visibles para el alumno</span>
						</div>
						<div>
							<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold mr-2">
								<i class="fas fa-times mr-1"></i>Cerrar
							</button>
							<button @click="guardar_comentario_quiz()" type="button" class="btn btn-primary font-weight-bold">
								<i class="fas fa-save mr-1"></i>Guardar calificación
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<?= $_REQUEST['id_curso'] ? '<script>var id_curso = ' . $_REQUEST['id_curso'] . '</script>' : '<script>var id_curso = null </script>' ?>;