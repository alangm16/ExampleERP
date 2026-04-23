<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Proceso</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center w-20">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
                
            </div>
            <div class="d-flex align-items-center w-20">
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>               
            </div>

            <div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  @keyup ="buscar" id="kt_subheader_search_form" placeholder="Buscar candidatos" data-toggle="tooltip" data-placement="top" data-original-title="Buscar candidatos por su nombre, telefono o correo" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon" @click="buscar">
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
            
        </div>
        <!-- End of Info -->
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_vacante" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ vacante.NOMBRE }}</h3>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ vacante.NOMBRE_STATUS }}</div>
                        </div>

                        <hr />
                        <p><b>Departamento: </b>{{ vacante.DEPARTAMENTO }}</p>
                        <p><b>No. Vacantes: </b>{{ vacante.ESPACIOS_DISPONIBLES }}</p>
                        <p><b>No. Solicitudes: </b>{{ vacante.NO_SOLICITUDES }}</p>

                        <hr />                                            

                        <div class="row justify-content-between">
                            <div class="col-auto d-flex align-items-center">
                                <h5 class="d-flex align-self-center justify-content-center align-items-center text-left">Detalles</h5>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="show_modal_editar()">Editar</button>
                            </div>
                        </div>

                        <hr />

                        <p v-if="vacante.EXPERIENCIA"><b>Experiencia: </b>{{ vacante.EXPERIENCIA }}</p>
                        <p v-else class=" d-flex"><b>Experiencia </b> : Por definir </p>

                        <p v-if="vacante.ESCOLARIDAD"><b>Escolaridad: </b>{{ vacante.ESCOLARIDAD }}</p>
                        <p v-else class=" d-flex"><b>Escolaridad </b> : Por definir </p>

                        <p v-if="vacante.SUELDO"><b>Sueldo: </b>$ {{ vacante.SUELDO}}</p>
                        <p v-else class=" d-flex"><b>Sueldo </b>: Por definir </p>

                        <p v-if="vacante.MODALIDAD"><b>Modalidad: </b>{{ vacante.MODALIDAD }}</p>
                        <p v-else class=" d-flex"><b>Modalidad </b>: Por definir </p>                                                               
                    </div>                    

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>

            <div class="col-sm-9 pl-3 h-100">
                <div v-if="id_vacante" class="card card-custom" style="height: 74vh;" v-cloak>
                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar"> 
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" role="tablist" style="flex-wrap: wrap;">
                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 2 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class="{ 'active': filtro_actual === 2 }"
                                        data-toggle="tab" 
                                        :aria-selected="filtro_actual === 2" 
                                        role="tab"
                                        @click="establecer_filtro(2)">
                                        <span class="nav-text font-size-lg">Postulantes</span>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[2] || 0 }}</span>
                                    </button>
                                </li>

                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 5 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class="{ 'active': filtro_actual === 5 }"
                                        data-toggle="tab"  
                                        :aria-selected="filtro_actual === 5" 
                                        role="tab" 
                                        @click="establecer_filtro(5)">
                                        <span class="nav-text font-size-lg">Desafío</span>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[5] || 0 }}</span>
                                    </button>
                                </li>

                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 6 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class = "{'active' : filtro_actual ===6}"
                                        data-toggle="tab"  
                                        :aria-selected="filtro_actual === 6" 
                                        role="tab" 
                                        @click="establecer_filtro(6)">
                                        <span class="nav-text font-size-lg">Video</span>
                                        <i class="icon icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Video recibido"></i>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[6] || 0 }}</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 7 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class = "{'active' : filtro_actual ===7}"
                                        data-toggle="tab"  
                                        :aria-selected="filtro_actual === 7" 
                                        role="tab" 
                                        @click="establecer_filtro(7)">
                                        <span class="nav-text font-size-lg">Entrevista</span>
                                        <i class="icon icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Entrevista agendada"></i>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[7] || 0 }}</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 8 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class = "{'active' : filtro_actual ===8}"
                                        data-toggle="tab"  
                                        :aria-selected="filtro_actual === 8" 
                                        role="tab" 
                                        @click="establecer_filtro(8)">
                                        <span class="nav-text font-size-lg">Pendiente</span>
                                        <i class="icon icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Pendiente de aceptar"></i>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[8] || 0 }}</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 11 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class = "{'active' : filtro_actual ===11}"
                                        data-toggle="tab"  
                                        :aria-selected="filtro_actual === 11" 
                                        role="tab" 
                                        @click="establecer_filtro(11)">
                                        <span class="nav-text font-size-lg">Aceptados</span>
                                        <i class="icon icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Aceptaron  On-boarding"></i>
                                        <span class="label label-lg font-weight-bold  label-light-primary label-inline ml-3">{{ totales_por_tab[11] || 0 }}</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3" :class="{ 'active': filtro_actual === 3 }">
                                    <button 
                                        class="nav-link pt-5 pb-4 bg-transparent"
                                        :class = "{'active' : filtro_actual ===3}" 
                                        data-toggle="tab" 
                                        :aria-selected="filtro_actual === 3" 
                                        role="tab" 
                                        @click="establecer_filtro(3)">
                                        <span class="nav-text font-size-lg">Rechazados</span>
                                    </button>
                                </li>
                                
                            </ul>
                        </div>
                    </div>

                    <!-- Barra de acciones masivas para Postulados-->
                    <div v-if="filtro_actual === 2 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold"
                                    @click="accion_masiva('desafio')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-tasks mr-1"></i>
                                    Mover a Desafío
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rechazar
                                </button>
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de acciones masivas - Solo visible en pestaña Desafío -->
                    <div v-if="filtro_actual === 5 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold"
                                    @click="accion_masiva('postulantes')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-users mr-1"></i>
                                    Postulantes
                                </button>
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold ml-2"
                                    @click="accion_masiva('video')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-video mr-1"></i>
                                    Video Recibido
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rechazar
                                </button>
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de acciones masivas - Solo visible en pestaña Video -->
                    <div v-if="filtro_actual === 6 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold"
                                    @click="accion_masiva('desafio')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-tasks mr-1"></i>
                                    Mover a Desafío
                                </button>
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold ml-2"
                                    @click="accion_masiva('entrevista')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-user-tie mr-1"></i>
                                    Entrevista
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rechazar
                                </button>
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de acciones masivas - Solo visible en pestaña Entrevista -->
                    <div v-if="filtro_actual === 7 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold"
                                    @click="accion_masiva('video')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-video mr-1"></i>
                                    Video Recibido
                                </button>
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold ml-2"
                                    @click="accion_masiva('pendiente')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-hourglass-half mr-1"></i>
                                    Pendiente
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rechazar
                                </button>
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de acciones masivas - Solo visible en pestaña Pendiente -->
                    <div v-if="filtro_actual === 8 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold"
                                    @click="accion_masiva('entrevista')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-user-tie mr-1"></i>
                                    Entrevista
                                </button>
                                <button 
                                    class="btn btn-sm btn-primary font-weight-bold ml-2"
                                    @click="accion_masiva('aceptado')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-check mr-1"></i>
                                    Aceptado
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rechazar
                                </button>
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="filtro_actual === 11 && seleccionados_actuales.length > 0" class="px-5 py-3 bg-light-primary border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark font-weight-bold">
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                    {{ seleccionados_actuales.length }} candidato(s) seleccionado(s)
                            </span>
                            <div class="btn-group">
                                <button 
                                    class="btn btn-sm btn-success font-weight-bold"
                                    @click="accion_masiva('onboarding')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-user-check mr-1"></i>
                                     On-Boarding
                                </button>
                                 <button 
                                    class="btn btn-sm btn-primary font-weight-bold ml-2"
                                    @click="accion_masiva('pendiente')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-hourglass-half mr-1"></i>
                                        Mover a Pendiente
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger font-weight-bold ml-2"
                                    @click="accion_masiva('rechazar')"
                                    :disabled="accion_masiva_en_progreso">
                                    <i class="fas fa-times-circle mr-1"></i>
                                        Rechazar
                                </button>
                                            
                                <button 
                                    class="btn btn-sm btn-light-secondary font-weight-bold ml-2"
                                    style="color: #3F4254;"
                                    @click="seleccionados_actuales = []; seleccionar_todos_actual = false">
                                    <i class="fas fa-times mr-1" style="color: #3F4254;"></i>
                                        Cancelar
                             </button>
                         </div>
                    </div>
                </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle text-center">
                                    <!-- Checkbox general -->
                                    <th v-if="[2,5,6,7,8,11].includes(filtro_actual)" style="width: 40px;">
                                        <label class="checkbox checkbox-single checkbox-primary mb-0">
                                            <input 
                                            type="checkbox"
                                            v-model="seleccionar_todos_actual"
                                            @change="toggle_seleccionar_todos"
                                            />
                                            <span></span>
                                        </label>
                                    </th>
                                    <th class="align-middle" style="width: 190px;">Nombre</th>
                                    <th class="align-middle">Universidad</th>
                                    <th style= "width: 190px;">Fecha</th>
                                    <th>Canal</th>
                                    <th class="align-middle">Rol</th>
                                    <th class="align-middle">Status</th>
                                    <th class="align-middle">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalles.length > 0 || Object.keys(detalles).length > 0">
                                    <tr v-for="(index, clave) in detalles">
                                        <!-- Checkbox individual -->
                                        <td v-if="[2,5,6,7,8,11].includes(filtro_actual)" class="text-center">
                                            <label class="checkbox checkbox-single checkbox-primary mb-0">
                                                <input 
                                                type="checkbox"
                                                :value="index.ID"
                                                v-model="seleccionados_actuales"
                                                />
                                                <span></span>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="card-label pl-4 d-flex justify-content-between align-items-center">
                                                {{ index.NOMBRE }}
                                            </div>
                                            <div class="card-label pl-4 d-flex justify-content-between align-items-center" style ="color: #a5a5a5;">
                                                {{ index.EMAIL }} <br>
                                                {{ index.CELULAR }}
                                            </div>
                                        </td>
                                        <td class="text-center">{{ index.UNIVERSIDAD}}</td>
                                        <td class="text-center">{{ index.FECHA }}</td>
                                        <td class="text-center">{{ index.FUENTE_DE_REFERENCIA }}</td>
                                        <td class="text-center">{{ index.ROL }}</td>
                                        <td v-if="vacante.NOMBRE">
                                            <span class="label label-inline label-light-danger font-weight-bold" v-if="index.STATUS_CANDIDATO === 'RECHAZADO'">
                                                {{ index.STATUS_CANDIDATO }}
                                            </span>
                                            <span class="label label-inline label-light-danger font-weight-bold" v-else-if="index.STATUS_CANDIDATO === 'DESERTOR'" style="display: inline-block;  text-align: center; width: auto; height: auto;">
                                                {{ index.STATUS_CANDIDATO }}
                                            </span>
                                            <span class="label label-inline label-light-primary font-weight-bold" 
                                            v-else="index.STATUS_CANDIDATO === 'EN SELECCIÓN'"
                                            style=
                                                "display: inline-block;  
                                                text-align: center; 
                                                width: auto; 
                                                height: auto;" >
                                                {{ index.STATUS_CANDIDATO }}
                                            </span>
                                        </td>                                       
                                        <td>
                                            <div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>

												<div 
                                                    class="dropdown-menu" 
                                                    aria-labelledby="dropdownMenuButton"
                                                    style="
                                                    margin-top: 5px; 
                                                    padding: 0; 
                                                    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); 
                                                    border-radius: 5px;"
                                                >
                                                    <a 
                                                        class="dropdown-item" 
                                                        @click="revisar_solicitud(index.ID)" 
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Ver solicitud
                                                    </a>

                                                    <!-- Enviar correo -->
                                                    <a 
                                                        class="dropdown-item"
                                                        @click="enviar_correo(index.ID)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Enviar correo
                                                    </a>
                                                    <hr v-if="!['DE BAJA'].includes(index.STATUS_CANDIDATO)"style="margin: 5px 0;">

                                                    <!-- Postulante -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'DESAFIO'"
                                                        @click="postulante_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Postulante
                                                    </a>

                                                    <!-- Desafío -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'POSTULADO'|| index.STATUS_CANDIDATO === 'VIDEO RECIBIDO'"
                                                        @click="desafio_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Desafío
                                                    </a>

                                                    <!-- Video recibido -->
                                                    <a 
                                                        class="dropdown-item" 
                                                        v-if="index.STATUS_CANDIDATO === 'DESAFIO' || index.STATUS_CANDIDATO === 'ENTREVISTA AGENDADA'"
                                                        @click="video_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Video recibido
                                                    </a>

                                                    <!-- Entrevista agendada -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'VIDEO RECIBIDO' || index.STATUS_CANDIDATO === 'PENDIENTE DE ACEPTAR'"
                                                        @click="entrevista_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Entrevista agendada
                                                    </a>

                                                    <!-- Pendiente de aceptar -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'ENTREVISTA AGENDADA' || index.STATUS_CANDIDATO === 'ACEPTADO'"
                                                        @click="pendiente_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Pendiente de aceptar
                                                    </a>

                                                    <!-- On-boarding Pestaña Pendiente -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'PENDIENTE DE ACEPTAR'"
                                                        @click="aceptar_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Aceptado
                                                    </a>

                                                    <!-- Onboarding -->
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'ON-BOARDING'"
                                                        @click="onboarding_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        On-Boarding
                                                    </a>
                                                    <hr v-if="!['RECHAZADO','DE BAJA'].includes(index.STATUS_CANDIDATO)" style="margin: 5px 0;">

                                                    <!-- Rechazar -->
                                                    <a 
                                                        class="dropdown-item" 
                                                        v-if="!['ACEPTADO', 'RECHAZADO','ON-BOARDING', 'DE BAJA'].includes(index.STATUS_CANDIDATO)"
                                                        @click="rechazar_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Rechazar
                                                    </a>

                                                    <!-- Reactivar -->
                                                    <a 
                                                        class="dropdown-item" 
                                                        v-if="index.STATUS_CANDIDATO === 'RECHAZADO'" 
                                                        @click="modal_reactivar_candidato(index.ID, index.NOMBRE)"
                                                        style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        Reactivar
                                                    </a>
                                                    <a 
                                                        class="dropdown-item"
                                                        v-if="index.STATUS_CANDIDATO === 'ACEPTADO'"
                                                        @click="modal_fecha(index.ID, index.NOMBRE)"
                                                         style="padding: 5px 15px; font-size: 14px;"
                                                    >
                                                        On-boarding
                                                    </a>
                                                     
                                                </div>
											</div>
                                        </td>                               
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td :colspan="filtro_actual === 2 ? 15 : 14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->
                    </div>

                    <!--begin::Pagination-->
                    <div class="container mb-5" v-if="total_de_paginas">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                            <div class="d-flex flex-wrap py-2">
                                <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                </a>
                                <span class="text-muted ml-10 mr-10 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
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

                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles de la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario para enviar por método más seguro que permalink el id del candidato a cargar -->
	<form id="form-cargar-detalle-candidato" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_vacante_candidato" name="id_vacante_candidato" value="">
	</form>
	<!-- Fin form -->
</div>


<!-- Modal -->
<div class="modal fade" id="modal-editar-vacante" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarModalLabel">Editar detalles vacante</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <div class="modal-body">
            <div class="form-group">
            <label>Experiencia:</label>
            <input type="text" class="form-control" v-model="experiencia">
            </div>
            <div class="form-group">
            <label>Escolaridad:</label>
            <input type="text" class="form-control" v-model="escolaridad">
            </div>
            <div class="form-row">
            <div class="form-group col-md-6">
                <label>Sueldo:</label>
                <input type="text" class="form-control" v-model="sueldo">
            </div>
            <div class="form-group col-md-6">
                <label>Modalidad:</label>
                <input type="text" class="form-control" v-model="modalidad">
            </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-primary" @click="editar()">Guardar cambios</button>
        </div>
    </div>
    </div>
</div>
<!-- Modal Reactivar -->
<div class="modal fade" id="modal-reactivar-candidato" tabindex="-1" role="dialog" aria-labelledby="reactivarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reactivar Candidato</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Selecciona a qué estado quieres mover al candidato <strong>{{ candidato_a_reactivar.nombre }}</strong>:</p>
                <select v-model="nuevo_estado" class="form-control">
                    <option v-for="(nombre, id) in estados_disponibles" :value="Number(id)" :key="id">{{ nombre }}</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="reactivar_candidato()">Reactivar</button>
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_vacante = '<?= $_POST['id_vacante_detalle'] ?? '' ?>';
</script>