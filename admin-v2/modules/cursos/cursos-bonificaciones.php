<div id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5" data-toggle="tooltip" data-placement="bottom" data-original-title="Las bonificaciones son regalos extra de puntos que se activan por tiempo limitado. Funcionan como una temporada especial: del 5 al 20 de enero, la clase de SER te da +500 puntos. Se aplican por clase o módulo y si el alumno realiza la actividad dentro de esas fechas, automáticamente recibe esos puntos extra.">Bonificaciones</h6>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<div class="d-flex align-items-center">
					<div class="ml-5" style="width: 245px;">
						<div class="input-group input-group-sm">
							<input type="text" placeholder="Buscar bonificaciones" class="form-control" v-model="string_de_busqueda" @keyup.enter="buscar()">
							<div class="input-group-append">
								<span class="input-group-text">
									<i class="la la-search"></i>
								</span>
							</div>
						</div>
					</div>
					<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;" @click="buscar()"> Buscar </a>
					<a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;" v-if="string_de_busqueda != ''" @click="string_de_busqueda = ''; buscar()"> Borrar filtros </a>
				</div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{cantidad_total_registros}} resultados</span>
			</div>
			<div class="d-flex align-items-center">
				<a @click="abrir_modal_potenciadores()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" style="cursor: pointer;" data-toggle="tooltip" data-placement="top" data-original-title="Los potenciadores son retos especiales que premian cuando la persona entrega cierto número de evidencias del mismo tipo en un solo día. Por ejemplo: si entregan 3 evidencias de SER en un día, reciben un bonus especial. No dependen de fechas, sino de cumplir el reto."> Potenciadores </a>
				<a @click="abrir_modal('guardar')" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" style="cursor: pointer;" data-toggle="tooltip" data-placement="top" data-original-title="Crea una bonificación: puntos extra que se activan por tiempo limitado. Define las fechas de inicio y fin, la clase y los puntos que otorgará."> Nueva bonificación </a>
			</div>
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
		<div class="d-flex flex-column-fluid">
			<div class="container-fluid">
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
						<div class="card-body table-responsive">
							<table v-if="bonificaciones.length > 0" ref="tableContainer" id="datatable-bonificaciones" class="table table-separate table-head-custom table-checkable">
								<thead>
									<tr>
										<th style="width: 200px;">NOMBRE</th>
										<th style="width: 300px;">DESCRIPCIÓN</th>
										<th style="width: 200px; text-align: center;">CLASE</th>
										<th style="width: 100px; text-align: center;">PUNTOS</th>
										<th style="width: 150px; text-align: center;">FECHA INICIO</th>
										<th style="width: 150px; text-align: center;">FECHA FIN</th>
										<th style="width: 100px; text-align: center;">ACTIVO</th>
										<th style="width: 120px; text-align: center;">ACCIONES</th>
									</tr>
								</thead>
								<tbody>
									<tr role="row" class="odd" v-for="b in bonificaciones">
										<td style="width: 200px;">
											<div class="text-dark-75 font-size-lg mb-0">{{b.NOMBRE}}</div>
										</td>
										<td style="width: 300px;">
											<div class="font-weight-bold text-muted" style="word-wrap: break-word; max-width: 300px;"> {{b.DESCRIPCION}} </div>
										</td>
										<td style="width: 200px; text-align: center;">
											<div v-if="b.CLASE_NOMBRE">
												<div class="font-weight-bold text-dark">{{b.CLASE_NOMBRE}}</div>
												<div style="font-size:12px;color:#888;">{{b.MODULO_NOMBRE || ''}}</div>
											</div>
											<span v-else class="text-muted">Sin clase</span>
										</td>
										<td style="width: 100px; text-align: center;">
											<div class="font-weight-bolder font-size-lg mb-0"> {{b.PUNTOS}} </div>
										</td>
										<td style="width: 150px; text-align: center;">
											<div v-if="b.FECHA_INICIO">
												<div class="font-weight-bold text-dark">{{formatear_fecha_hora(b.FECHA_INICIO, b.HORA_INICIO).fecha}}</div>
												<div v-if="formatear_fecha_hora(b.FECHA_INICIO, b.HORA_INICIO).hora" style="font-size:12px;color:#888;">{{formatear_fecha_hora(b.FECHA_INICIO, b.HORA_INICIO).hora}}</div>
											</div>
											<span v-else class="text-muted">-</span>
										</td>
										<td style="width: 150px; text-align: center;">
											<div v-if="b.FECHA_FIN">
												<div class="font-weight-bold text-dark">{{formatear_fecha_hora(b.FECHA_FIN, b.HORA_FIN).fecha}}</div>
												<div v-if="formatear_fecha_hora(b.FECHA_FIN, b.HORA_FIN).hora" style="font-size:12px;color:#888;">{{formatear_fecha_hora(b.FECHA_FIN, b.HORA_FIN).hora}}</div>
											</div>
											<span v-else class="text-muted">-</span>
										</td>
										<td style="width: 100px; text-align: center;">
											<span :class="['label label-inline font-weight-bold', obtener_estado_bonificacion(b) ? 'label-light-success' : 'label-light-warning']"> {{obtener_estado_bonificacion(b) ? 'ACTIVO' : 'INACTIVO'}} </span>
										</td>
										<td style="width: 120px; text-align: center;">
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="abrir_modal('actualizar', b)">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_bonificacion(b)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<div v-if="bonificaciones.length === 0 && bonificaciones_originales.length === 0" class="text-center py-10">
								<div class="mb-5">
									<i class="fas fa-gift fa-4x text-muted mb-4"></i>
								</div>
								<h4 class="text-dark font-weight-bold mb-3">No hay bonificaciones registradas</h4>
								<p class="text-muted font-size-lg mb-5">Aún no se han creado bonificaciones en el sistema.</p>
								<a @click="abrir_modal('guardar')" class="btn btn-primary font-weight-bold px-6"> Nueva bonificación </a>
							</div>
							<div v-if="bonificaciones.length === 0 && bonificaciones_originales.length > 0 && tiene_busqueda_activa()" class="text-center py-10">
								<div class="mb-5">
									<i class="fas fa-search fa-4x text-muted mb-4"></i>
								</div>
								<h4 class="text-dark font-weight-bold mb-3">No se encontraron resultados</h4>
								<p class="text-muted font-size-lg mb-5">No hay bonificaciones que coincidan con los filtros de búsqueda aplicados.</p>
								<a class="btn btn-light-primary font-weight-bold px-6" @click="string_de_busqueda = ''; filtro_clase = ''; filtro_estado = ''; filtro_fecha_inicio = ''; filtro_fecha_fin = ''; buscar()"> Limpiar filtros </a>
							</div>
							<div v-if="bonificaciones.length > 0" class="col-12">
								<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
									<div class="d-flex flex-wrap py-2 mr-3">
										<div class="ml-2 my-auto">
											Ver 
										</div>
										<div class="mr-6 my-auto ml-3" style="width: 110px;">
											<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
												<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
											</select>
										</div>
										<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
											<i class="ki ki-bold-double-arrow-back icon-xs"></i>
										</a>
										<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
											<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
										</a>

										<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

										<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
											Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
										</a>
										<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
											<i class="ki ki-bold-double-arrow-next icon-xs"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="modalAgregarBonificacion" data-backdrop="static" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modalAgregarBonificacionLabel" data-toggle="tooltip" data-placement="right" data-original-title="Las bonificaciones son promociones de puntos que se activan por fecha. Funcionan como temporadas especiales donde los alumnos reciben puntos extra al realizar actividades dentro del rango de fechas configurado.">Agregar / Editar bonificación</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Activo</label>
							<div class="col-9">
								<span class="switch switch-primary">
									<label>
										<input v-model="objeto_bonificacion.ACTIVO" type="checkbox" id="switchActivoBonificacion" :key="objeto_bonificacion.ID || 'new'" />
										<span></span>
									</label>
								</span>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre <span class="text-danger">*</span></label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="objeto_bonificacion.NOMBRE" class="form-control" type="text" maxlength="100" placeholder="ej. Bonificación por asistencia">
								</div>
								<span class="form-text text-muted">Nombre para identificar la bonificación.</span>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Descripción <span class="text-danger">*</span></label>
							<div class="col-9">
								<div class="input-group">
									<textarea v-model="objeto_bonificacion.DESCRIPCION" class="form-control" rows="3" placeholder="Ingrese una descripción detallada"></textarea>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Clase <span class="text-danger">*</span></label>
							<div class="col-9">
								<div class="dropdown-select-clase" style="position: relative;">
									<div class="input-group" @click.stop="toggle_dropdown_clase()" style="cursor: pointer;" data-toggle="tooltip" data-placement="right" data-original-title="Selecciona la clase a la que se aplicará esta bonificación. Los puntos extra solo se otorgarán cuando los alumnos completen actividades de esta clase durante el período de vigencia.">
										<input 
											type="text" 
											class="form-control" 
											:value="get_clase_seleccionada_nombre()" 
											placeholder="Buscar o seleccionar una clase..."
											readonly
											style="cursor: pointer; background-color: white; pointer-events: none;">
										<div class="input-group-append">
											<span class="input-group-text" style="cursor: pointer;">
												<i :class="dropdown_clase_abierto ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="color: #000;"></i>
											</span>
										</div>
									</div>
									<div v-if="dropdown_clase_abierto" class="dropdown-menu-clase" @click.stop style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; background: white; border: 1px solid #e1e3ea; border-radius: 0.25rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); max-height: 300px; overflow-y: auto; margin-top: 2px;">
										<div class="p-3 border-bottom" style="position: sticky; top: 0; background: white; z-index: 10;">
											<div class="input-group input-group-sm">
												<input 
													type="text" 
													class="form-control" 
													v-model="busqueda_clase" 
													@input="filtrar_clases()"
													@click.stop
													placeholder="Buscar clase o módulo..."
													style="border: 1px solid #e1e3ea;">
												<div class="input-group-append">
													<span class="input-group-text">
														<i class="fas fa-search" style="color: #000;"></i>
													</span>
												</div>
											</div>
										</div>
										<div v-if="get_clases_filtradas_agrupadas().length === 0" class="p-4 text-center text-muted">
											<i class="fas fa-search fa-2x mb-2"></i>
											<p class="mb-0">No se encontraron clases</p>
										</div>
										<div v-else>
											<div v-for="(grupo, index) in get_clases_filtradas_agrupadas()" :key="grupo.modulo" class="clase-grupo">
												<div class="clase-grupo-header px-3 py-2 font-weight-bold text-primary" style="background-color: #f8f9fa; border-bottom: 1px solid #e1e3ea;">
													<i class="fas fa-folder-open mr-2" style="color: #000;"></i>
													{{grupo.modulo}}
													<span class="badge badge-primary ml-2">{{grupo.clases.length}}</span>
												</div>
												<div v-for="clase in grupo.clases" 
													:key="clase.ID" 
													class="clase-item px-3 py-2"
													:class="{'clase-seleccionada': objeto_bonificacion.ID_CLASE == clase.ID}"
													@click="seleccionar_clase(clase)"
													style="cursor: pointer; border-bottom: 1px solid #f1f1f1; transition: background-color 0.2s;">
													<div class="d-flex align-items-center">
														<i class="fas fa-book text-primary mr-2"></i>
														<span class="font-weight-bold">{{clase.CLASE_NOMBRE}}</span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<span v-if="objeto_bonificacion.ID_CLASE" class="form-text text-muted mt-2">
									<i class="fas fa-check-circle text-success mr-1"></i>
									Clase seleccionada: <strong>{{get_clase_seleccionada_nombre()}}</strong>
								</span>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Puntos extras <span class="text-danger">*</span></label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.number="objeto_bonificacion.PUNTOS" class="form-control" type="number" min="0" placeholder="ej. 10" data-toggle="tooltip" data-placement="right" data-original-title="Cantidad de puntos adicionales que recibirá el alumno al completar la actividad durante el período de vigencia de la bonificación.">
								</div>
								<span class="form-text text-muted">Cantidad de puntos que otorga esta bonificación.</span>
							</div>
						</div>
						<div class="separator separator-dashed my-5"></div>
						<h5 class="font-size-lg text-dark font-weight-bold mb-4" data-toggle="tooltip" data-placement="right" data-original-title="Selecciona los cupones que estarán relacionados con esta bonificación. Los cupones seleccionados estarán disponibles cuando esta bonificación esté activa.">Cupones relacionados</h5>
						<div class="form-group row">
							<label class="col-3 col-form-label">Cupones</label>
							<div class="col-9">
								<div v-if="cupones_disponibles.length === 0" class="alert alert-primary">
									<i class="fas fa-info-circle mr-2"></i>
									No hay cupones activos disponibles en este momento.
								</div>
								<div v-else class="dropdown-select-cupones" style="position: relative;">
									<div class="input-group" @click.stop="toggle_dropdown_cupones()" style="cursor: pointer;" data-toggle="tooltip" data-placement="right" data-original-title="Selecciona uno o más cupones para relacionarlos con esta bonificación. Los cupones seleccionados estarán disponibles cuando esta bonificación esté activa.">
										<input 
											type="text" 
											class="form-control" 
											:value="get_cupones_seleccionados_nombres()" 
											placeholder="Buscar o seleccionar cupones..."
											readonly
											style="cursor: pointer; background-color: white; pointer-events: none;">
										<div class="input-group-append">
											<span class="input-group-text" style="cursor: pointer;">
												<i :class="dropdown_cupones_abierto ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="color: #000;"></i>
											</span>
										</div>
									</div>
									<div v-if="dropdown_cupones_abierto" class="dropdown-menu-cupones" @click.stop style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; background: white; border: 1px solid #e1e3ea; border-radius: 0.25rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); max-height: 300px; overflow-y: auto; margin-top: 2px;">
										<div class="p-3 border-bottom" style="position: sticky; top: 0; background: white; z-index: 10;">
											<div class="input-group input-group-sm">
												<input 
													type="text" 
													class="form-control" 
													v-model="busqueda_cupon" 
													@input="filtrar_cupones()"
													@click.stop
													placeholder="Buscar cupón..."
													style="border: 1px solid #e1e3ea;">
												<div class="input-group-append">
													<span class="input-group-text">
														<i class="fas fa-search" style="color: #000;"></i>
													</span>
												</div>
											</div>
										</div>
										<div v-if="get_cupones_filtrados().length === 0" class="p-4 text-center text-muted">
											<i class="fas fa-search fa-2x mb-2"></i>
											<p class="mb-0">No se encontraron cupones</p>
										</div>
										<div v-else class="p-2">
											<div v-for="cupon in get_cupones_filtrados()" 
												:key="cupon.ID" 
												class="cupon-item px-3 py-2"
												:class="{'cupon-seleccionado': cupon_seleccionado(cupon.ID)}"
												@click.stop="toggle_cupon(cupon.ID)"
												style="cursor: pointer; border-bottom: 1px solid #f1f1f1; transition: background-color 0.2s;">
												<div class="d-flex align-items-center" style="padding-left: 8px;">
													<input 
														class="form-check-input mr-3" 
														type="checkbox" 
														:checked="cupon_seleccionado(cupon.ID)"
														readonly
														style="cursor: pointer; pointer-events: none;">
													<span class="font-weight-bold text-dark">{{cupon.CUPON}}</span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<span v-if="cupones_seleccionados.length > 0" class="form-text text-muted mt-2">
									<i class="fas fa-check-circle text-success mr-1"></i>
									{{cupones_seleccionados.length}} cupón(es) seleccionado(s)
								</span>
								<span v-else class="form-text text-primary mt-2" style="font-weight: bold;">
									<i class="fas fa-info-circle mr-1"></i>
									<strong>No se han seleccionado cupones.</strong> Esta bonificación se aplicará a todos los alumnos en general.
								</span>
							</div>
						</div>
						<div class="separator separator-dashed my-5"></div>
						<h5 class="font-size-lg text-dark font-weight-bold mb-4" data-toggle="tooltip" data-placement="right" data-original-title="Define el período de tiempo en el que la bonificación estará activa. Solo durante estas fechas los alumnos recibirán los puntos extra al completar la actividad.">Vigencia</h5>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha inicio</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="objeto_bonificacion.FECHA_INICIO" class="form-control" type="date" name="FECHA_INICIO">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora inicio</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="objeto_bonificacion.HORA_INICIO" class="form-control" type="time" name="HORA_INICIO" step="1">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha fin</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="objeto_bonificacion.FECHA_FIN" class="form-control" type="date" name="FECHA_FIN">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora fin</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="objeto_bonificacion.HORA_FIN" class="form-control" type="time" name="HORA_FIN" step="1">
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
						<button type="button" class="btn btn-primary font-weight-bold" @click="guardar_objeto()">
							Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="modalPotenciadores" data-backdrop="static" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" data-toggle="tooltip" data-placement="right" data-original-title="Los potenciadores son retos especiales que premian cuando la persona entrega cierto número de evidencias del mismo tipo en un solo día. No dependen de fechas, sino de cumplir el reto. Por ejemplo: si entregan 3 evidencias de SER en un día, reciben un bonus especial.">Configuración de potenciadores</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Activar potenciadores</label>
							<div class="col-9">
								<span class="switch switch-primary">
									<label>
										<input v-model="potenciadores_activos" type="checkbox" />
										<span></span>
									</label>
								</span>
								<span class="form-text text-muted">Activa o desactiva el sistema de potenciadores globalmente. Los potenciadores premian cuando los alumnos entregan múltiples evidencias del mismo tipo en un solo día.</span>
							</div>
						</div>
						<div class="separator separator-dashed my-5"></div>
						<h5 class="font-size-lg text-dark font-weight-bold mb-4">Clases potenciadoras</h5>
						<div v-if="potenciadores_clases.length === 0" class="text-center py-10">
							<div class="mb-5">
								<i class="fas fa-bolt fa-4x text-muted mb-4"></i>
							</div>
							<h4 class="text-dark font-weight-bold mb-3">No hay potenciadores configurados</h4>
							<p class="text-muted font-size-lg">No hay clases potenciadoras disponibles en el sistema.</p>
						</div>
						<div v-else>
							<div v-for="(potenciador, index) in potenciadores_clases" :key="index" class="card card-custom mb-4">
								<div class="card-header">
									<div class="card-title">
										<h6 class="font-weight-bold mb-0">Potenciador {{index + 1}}</h6>
									</div>
								</div>
								<div class="card-body">
									<div class="form-group row">
										<label class="col-3 col-form-label">Clase</label>
										<div class="col-9">
											<input :value="potenciador.clase || '-'" type="text" class="form-control" readonly style="background-color: #f3f6f9;">
											<span class="form-text text-muted">Clase asociada a este potenciador (no editable).</span>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-3 col-form-label">Puntos <span class="text-danger">*</span></label>
										<div class="col-9">
											<input v-model.number="potenciador.puntos" type="number" class="form-control" placeholder="ej. 8000" min="0" data-toggle="tooltip" data-placement="right" data-original-title="Puntos que recibirá el alumno al cumplir el reto de entregar el número de evidencias requeridas en un solo día.">
											<span class="form-text text-muted">Puntos base que otorga este potenciador.</span>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-3 col-form-label">Evidencias requeridas <span class="text-danger">*</span></label>
										<div class="col-9">
											<input v-model.number="potenciador.evidencias_requeridas" type="number" class="form-control" placeholder="ej. 2" min="1" data-toggle="tooltip" data-placement="right" data-original-title="Número de evidencias del mismo tipo que el alumno debe entregar en un solo día para activar este potenciador. Por ejemplo: 3 evidencias de SER en el mismo día.">
											<span class="form-text text-muted">Cantidad de evidencias necesarias para activar este potenciador.</span>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-3 col-form-label">Descripción</label>
										<div class="col-9">
											<textarea v-model="potenciador.descripcion" class="form-control" rows="3" placeholder="Descripción del potenciador"></textarea>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-3 col-form-label">Activo</label>
										<div class="col-9">
											<span class="switch switch-primary">
												<label>
													<input v-model="potenciador.activo" type="checkbox" />
													<span></span>
												</label>
											</span>
											<span class="form-text text-muted">Activa o desactiva este potenciador específico.</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
						<button type="button" class="btn btn-primary font-weight-bold" @click="guardar_potenciadores()">Guardar</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
.clase-item:hover {
	background-color: #f8f9fa !important;
}

.clase-seleccionada {
	background-color: #e3f2fd !important;
	border-left: 3px solid #3699FF !important;
}

.clase-grupo {
	border-bottom: 1px solid #e1e3ea;
}

.clase-grupo:last-child {
	border-bottom: none;
}

.dropdown-menu-clase::-webkit-scrollbar {
	width: 8px;
}

.dropdown-menu-clase::-webkit-scrollbar-track {
	background: #f1f1f1;
	border-radius: 4px;
}

.dropdown-menu-clase::-webkit-scrollbar-thumb {
	background: #c1c1c1;
	border-radius: 4px;
}

.dropdown-menu-clase::-webkit-scrollbar-thumb:hover {
	background: #a8a8a8;
}

.cupon-item:hover {
	background-color: #f8f9fa !important;
}

.cupon-seleccionado {
	background-color: #e3f2fd !important;
	border-left: 3px solid #3699FF !important;
}

.dropdown-menu-cupones::-webkit-scrollbar {
	width: 8px;
}

.dropdown-menu-cupones::-webkit-scrollbar-track {
	background: #f1f1f1;
	border-radius: 4px;
}

.dropdown-menu-cupones::-webkit-scrollbar-thumb {
	background: #c1c1c1;
	border-radius: 4px;
}

.dropdown-menu-cupones::-webkit-scrollbar-thumb:hover {
	background: #a8a8a8;
}
</style>