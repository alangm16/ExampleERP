<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak >
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Usuarios</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Busca por nombre, email o rol" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>					
				</div>				
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">  {{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar_usuarios()" class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar un nuevo usuario al cliente"> Agregar usuario</a>
		</div>
		<!--end::Toolbar-->
	</div>
</div>


<div class="content d-flex flex-column flex-column-fluid" id ="vue-content" v-cloak style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
							<thead>
								<tr>
									<th>NOMBRE</th>
									<th>EMAIL</th>
									<th>ROL</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="usuarios.length > 0">
									<tr role="row" class="odd" v-for="usuario in usuarios">										
										<td>
											<div>
												{{usuario.NOMBRE}}
											</div>
										</td>

										<td>
											<div>
												{{usuario.EMAIL}}
											</div>
										</td>

										<td class="col-md-3">
											<span class="label label-inline label-light-success font-weight-bold mr-2 mt-1"  v-for="rol in usuario.ROLES" >
												{{rol}}
											</span> 
										</td>

										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
											        <a class="dropdown-item" @click="show_modal_editar(usuario.ID_USUARIO)" >Editar</a>
											        <div class="dropdown-divider"></div>
											        <a class="dropdown-item" @click="eliminar_usuario(usuario.ID_USUARIO)">Eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="8" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div class="col-12" v-if="usuarios.length > 0">										
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>												
										<div class="mr-6 my-auto ml-3">
												<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
												<option :value="null">Todos</option>
												<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
											Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
										</a>
										<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
											<i class="ki ki-bold-double-arrow-next icon-xs"></i>
										</a>
									</div>
								</div>										
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<div id ="vue-modal">
	<div class="modal fade" id="vue-modal-insertar-editar-usuarios">
		<div class="modal-dialog modal-sm" style="max-width: 530px;" >
			<div class="modal-content">
				<div class="modal-header">
					<h5 id="modal-titulo" class="modal-title">Agregar usuario</h5>
					<button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
				</div>
		
				<div  class="container-fluid">

					<div id="opciones-usuario" class="form-group row align-items-center mt-5">
							<div class="col-9">
								<div class="radio-inline">
									<label class="radio">
										<input type="radio" value="registrados" v-model="op_nuevo_usuario" @change="usuario_registrado_in_instancia_opcion" />
										<span></span>
										Registrados
									</label>
									<!-- <label  class="radio d-none">
										<input type="radio" value="nuevo" v-model="op_nuevo_usuario" @change="nuevo_usuario_in_instancia"/>
										<span></span>
										Nuevo
									</label> -->
									<label  class="radio d-none">
										<input type="radio" value="editar" v-model="op_nuevo_usuario" />
										<span></span>
										Editar
									</label>									
								</div>
							</div>
					</div>		
					
					<div v-if="op_nuevo_usuario === 'registrados'" class="form-group row">

							<label class="col-3 col-form-label">Registrados</label>
							<div class="col-9">
								<select class="form-control custom-select d-none" id="select_usuarios" v-model="op_usuario" style="width:80%">
									<option v-for="user in users" :value="user.ID">{{ user.ID + ". " + user.EMAIL}}</option>
								</select>
							</div>

							<div  class="row col-xxl-12 mt-5">
									<div class="col-lg-6" v-for="(rol, index) in usuario_roles" :key="index"  v-if="rol.OPERACION != 'ELIMINAR'">
										<div class="row" style="justify-content: center;"> 
											<div class="col-2 d-flex"> <!-- Columna para el botón -->
												<a class="btn btn-danger mt-auto text-center" @click="quitar_rol(index)"> <!-- Ajusta la clase de margen para que se vea bien -->
													<i class="far fa-trash-alt icon-nm"></i>
												</a>
											</div>
							
											<div class="col-8"> <!-- Columna para el select -->
												<label>Rol<span class="text-danger">*</span></label>
													<select v-model="rol.ID_ROL" class="form-control">
															<option value="" selected disabled>Elige un Rol</option>
															<option v-for="role in roles" :value="role.ID" :disabled="usuario_roles.some(ro=> ro.ID_ROL === role.ID_ROL && ro.OPERACION != 'ELIMINAR')" >
																	{{ role.ID + ". " + role.NOMBRE_ROL}}
															</option>
													</select>
											</div>	
										</div>
									</div>
									<div class="col-lg-12 mt-5 text-center">
										<button type="button" class="btn btn-light-primary text-center" @click="agregar_rol">+ Añadir rol</button>
									</div>
							</div>  						
					</div>

					<!-- <div  v-if="op_nuevo_usuario === 'nuevo'" class="row pb-5">

							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Nombre<span class="text-danger">*</span></label>
									<input type="text" v-model="usuario_nombre_nuevo" maxlength="100" class="form-control" placeholder="ej. Daniel Pérez H." >
								</div>
							</div>
							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Usuario<span class="text-danger">*</span></label>
									<input type="text" v-model="usuario_nuevo" maxlength="100" class="form-control" placeholder="ej. Gerente de ventas">
								</div>
							</div>
							
							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Email<span class="text-danger">*</span></label>
									<input type="email" v-model="usuario_email_nuevo" maxlength="100" class="form-control" placeholder="ej. daniel@gmail.com.com">
								</div>
							</div>

							<div   class="row col-xxl-12 mt-5">
									<div class="col-lg-4" v-for="(rol, index) in usuario_roles" :key="index"  v-if="rol.OPERACION != 'ELIMINAR'">
										<div class="row" > 
											<div class="col-2 d-flex"> 
												<a class="btn btn-danger mt-auto text-center" @click="quitar_rol(index)"> 
													<i class="far fa-trash-alt icon-nm"></i>
												</a>
											</div>
							
											<div class="col-8"> 
												<label>Rol<span class="text-danger">*</span></label>
													<select v-model="rol.ID_ROL" class="form-control">
															<option value="" selected disabled>Elige un Rol</option>
															<option v-for="role in roles" :value="parseInt(role.ID)" :disabled="usuario_roles.some(usuarioRol => usuarioRol.ID_ROL == role.ID && usuarioRol.OPERACION != 'ELIMINAR')" >
																	{{ role.ID + ". " + role.NOMBRE_ROL}}
															</option>
													</select>
											</div>	
										</div>
									</div>
									<div class="col-lg-12 mt-5 text-center">
										<button type="button" class="btn btn-light-primary text-center" @click="agregar_rol">+ Añadir rol</button>
									</div>
							</div> 

					</div>	 -->

					<div  v-if="op_nuevo_usuario === 'editar'" v-for = "user in usuario" class="row pb-5">
							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Nombre<span class="text-danger">*</span></label>
									<input type="text" v-model="nombre_usuario = user.NOMBRE"  maxlength="100" disabled class="form-control" >
								</div>
							</div>

							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Usuario<span class="text-danger">*</span></label>
									<input type="text" v-model= "usuario_en_instancia = user.USUARIO" disabled maxlength="100" class="form-control" >
								</div>
							</div>
							
							<div class="modal-body pb-0 col-6">
								<div class="form-group mb-0">
									<label>Email<span class="text-danger">*</span></label>
									<input type="text" v-model= "usuario_email = user.EMAIL" disabled maxlength="100" class="form-control" >
								</div>
							</div>

							<div  class="row col-xxl-12 mt-5">
									<div class="col-lg-6"  v-for="(rol, index) in usuario_roles" :key="index" v-if="rol.OPERACION != 'ELIMINAR'">
										<div class="row" style="justify-content: center;"> 
											<div class="col-2 d-flex"> <!-- Columna para el botón -->
												<a class="btn btn-danger mt-auto text-center" @click="quitar_rol(index)"> <!-- Ajusta la clase de margen para que se vea bien -->
													<i class="far fa-trash-alt icon-nm"></i>
												</a>
											</div>
							
											<div class="col-8"> <!-- Columna para el select -->
												<label>Rol<span class="text-danger">*</span></label>
													<select v-model="rol.ID_ROL" class="form-control">
															<option value="" selected disabled>Elige un Rol</option>
															<option v-for="role in roles" :value="parseInt(role.ID)" :disabled="usuario_roles.some(usuarioRol => usuarioRol.ID_ROL == role.ID && usuarioRol.OPERACION != 'ELIMINAR')" >
																	{{ role.ID + ". " + role.NOMBRE_ROL}}
															</option>
													</select>
											</div>	
										</div>
									</div>
									<div class="col-lg-12 mt-5 text-center">
										<button type="button" class="btn btn-light-primary text-center" @click="agregar_rol">+ Añadir rol</button>
									</div>
							</div> 

					</div>	

					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
						<button @click="guardar_usuario()" class="btn btn-primary font-weight-bold">Guardar</button>
					</div>
				</div>

			</div>
		</div>
	</div>











</div>
