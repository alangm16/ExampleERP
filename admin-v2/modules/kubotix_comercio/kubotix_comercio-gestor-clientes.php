<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Clientes</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar clientes" data-toggle="tooltip" data-placement="top" data-original-title="Buscar clientes por su nombre, télefono, email, razón social o titular de banco" class="form-control">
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
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
                    Buscar
                </a>
            </div>
            <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                {{total_de_resultados}} resultados
            </span>
            <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                Sin resultados
            </span>
        </div>
        <!--end::Info-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar cliente"> Agregar cliente </a>
            <!--end::Actions-->
        </div>
        <!--end::Toolbar-->
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom" style="height: 100%;">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-clientes">
                            <thead>
                                <tr>
                                    <!-- <th>ID</th> -->
                                    <th>ID</th>
                                    <th>Clave</th>
                                    <th>Nombre</th>
                                    <th style="width: 20%">Razón social</th>
                                    <th>Contacto</th>
                                    <th>Información bancaria</th>
                                    <th v-if="FEATURE_NUBEESTANCIA">Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="clientes.length > 0">
                                    <tr v-for="c in clientes" role="row" class="odd" :key="c.id">
                                        <!-- <td class="dtr-control" tabindex="0" style="">
											{{a.ID}}
										</td> -->
                                        <td>{{c.ID}}</td>
                                        <td>{{c.CLAVE}}</td>
                                        <td>
                                            {{c.NOMBRE}}
                                            <div v-if="c.ETIQUETAS && c.ETIQUETAS.length" class="mt-2">
                                                <span v-for="(etiqueta, idx) in c.ETIQUETAS"
                                                    :key="idx"
                                                    style="display:inline-block; background:#e6eaff; border-radius:12px; padding:2px 10px; margin:2px; font-size:12px; color:#aaaebd;">
                                                    {{ etiqueta.NOMBRE_ETIQUETA }}
                                                </span>
                                            </div>
                                        </td>

                                        <td v-if="!c.RAZON_SOCIAL && !c.RFC && !c.DIRECCION">
                                            <span> Por definir </span>
                                        </td>
                                        <td v-else>
                                            <span v-if="c.RAZON_SOCIAL">{{c.RAZON_SOCIAL}} <br></span>
                                            <span v-if="c.RFC" class="text-muted font-weight-bold mr-2">RFC: {{c.RFC}} <br></span>
                                        </td>
                                        
                                        <td v-if="!c.TITULAR && !c.TELEFONO_1 && !c.EMAIL && !c.TELEFONO_2">
                                            <span> Por definir </span>
                                        </td>
                                        <td v-else>
                                            <span v-if="c.TITULAR"> Titular: {{c.TITULAR}} <br> </span>
                                            <span v-if="c.TELEFONO_1" class="text-muted font-weight-bold mr-2"> Teléfono 1: {{c.TELEFONO_1}} <br> </span>
                                            <span v-if="c.TELEFONO_2" class="text-muted font-weight-bold mr-2"> Teléfono 2: {{c.TELEFONO_2}} <br> </span>
                                            <span v-if="c.EMAIL" class="text-muted font-weight-bold mr-2"> Email: {{c.EMAIL}} <br> </span> 
                                        </td>
                                        
                                        <td v-if="!c.BANCO && !c.CLABE_INTERBANCARIA && !c.NO_CUENTA">
                                            <span> Por definir </span>
                                        </td>
                                        <td v-else>
                                            <span v-if="c.BANCO">Banco: {{c.BANCO}} <br> </span>
                                            <span v-if="c.NO_CUENTA" class="text-muted font-weight-bold mr-2">No. Cuenta: {{c.NO_CUENTA}} <br> </span>
                                            <span v-if="c.CLABE_INTERBANCARIA" class="text-muted font-weight-bold mr-2">CLABE: {{c.CLABE_INTERBANCARIA}}</span> 
                                        </td>
                                        <td v-if="FEATURE_NUBEESTANCIA">
                                            <span v-if="c.STATUS_NOMBRE == 'Activo'"
                                                class="label label-lg label-light-success label-inline">
                                                Activo
                                            </span>

                                            <span v-else-if="c.STATUS_NOMBRE == 'Pendiente'"
                                                class="label label-lg label-light-warning label-inline">
                                                Pendiente
                                            </span>

                                            <span v-else-if="c.STATUS_NOMBRE == 'Inactivo'"
                                                class="label label-lg label-light-danger label-inline">
                                                Inactivo
                                            </span>

                                            <span v-else-if="c.STATUS_NOMBRE == 'Suspendido'"
                                                class="label label-lg label-light-dark label-inline">
                                                Suspendido
                                            </span>

                                            <span v-else-if="c.STATUS_NOMBRE == 'Prospecto'"
                                                class="label label-lg label-light-warning label-inline">
                                                Prospecto
                                            </span>




                                            <span v-else
                                                class="label label-lg label-light-primary label-inline">
                                                {{c.STATUS_NOMBRE}}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" @click="show_modal_editar(c.ID);">Editar</a>

                                                    <div class="dropdown-divider"></div>

                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_analisis')" class="dropdown-item">Perfil</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_productos')" class="dropdown-item">Productos</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_cxc')" class="dropdown-item">Cuentas</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_colocacion')" class="dropdown-item">Colocación</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_contactos')" class="dropdown-item">Contactos</a>
                                                    <a v-if="FEATURE_NUBEESTANCIA" @click="ver_detalles_cliente(c.ID, 'view_tab_notas')" class="dropdown-item">Notas y comentarios</a>

                                                    <div class="dropdown-divider"></div>

                                                    <a class="dropdown-item" @click="eliminar_registro(c.ID)">Eliminar</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div v-if="clientes.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-3">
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
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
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
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_cliente" name="id_cliente" value="">
	</form>
	<!-- Fin form -->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-app data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar cliente</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="card card-custom">
                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3"> <a class="nav-link active" data-toggle="tab"
                                        href="#view_tab_modal_empresa"> <span class="nav-text">Datos de la
                                            empresa</span> </a> </li>
                                <li class="nav-item mr-3"> <a class="nav-link" data-toggle="tab"
                                        href="#view_tab_modal_contacto"> <span class="nav-text">Datos de contacto</span>
                                    </a> </li>
                                <li class="nav-item mr-3"> <a class="nav-link" data-toggle="tab"
                                        href="#view_tab_modal_bancario"> <span class="nav-text">Datos bancarios</span>
                                    </a> </li>
                                <li class="nav-item mr-3"> <a class="nav-link" data-toggle="tab"
                                        href="#view_tab_modal_fiscales"> <span class="nav-text">Datos fiscales</span>
                                    </a> </li>
                                <li v-if="FEATURE_NUBEESTANCIA" class="nav-item mr-3"> <a class="nav-link" data-toggle="tab" href="#view_tab_crm">
                                        <span class="nav-text">CRM</span> </a> </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body px-0">
                        <div class="tab-content" style="max-height: 70vh!important;">
                            <!-- Empresa -->
                            <div class="tab-pane active" id="view_tab_modal_empresa" role="tabpanel">
                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-sm-12 col-md-6"> <label>Nombre del cliente<span
                                                    class="text-danger">*</span></label> <input type="text"
                                                v-model="NOMBRE_CLIENTE" class="form-control" maxlength="100"
                                                placeholder="ej. Librería Veracruzana"> <small class="text-muted">Nombre
                                                para identificar un cliente.</small> </div>
                                        <div class="form-group col-sm-12 col-md-6"> <label>Razón social</label> <input
                                                type="text" v-model="RAZON_SOCIAL_CLIENTE" class="form-control"
                                                placeholder="ej. Librería Veracruzana S.A. de C.V."> </div>
                                        <div class="form-group col-sm-12 col-md-6"> <label>Clave del cliente<span
                                                    class="text-danger">*</span></label> <input type="text"
                                                v-model="CLAVE" @input="formato_clave" class="form-control"
                                                maxlength="100" placeholder="ej. LIV"> <small class="text-muted">Máximo
                                                3 caracteres.</small> </div>
                                        <div class="form-group col-sm-12 col-md-6"> <label>Dirección</label> <input
                                                type="text" v-model="DIRECCION_CLIENTE" class="form-control"
                                                placeholder="e.j. Av Nacional No. 3 Col. Vistalinda"> </div>
                                        <div v-if="FEATURE_NUBEESTANCIA" class="form-group col-sm-12 col-md-6"> <label for="estado_cliente">Estado
                                                del cliente<span class="text-danger">*</span></label> <select
                                                class="form-control" v-model="ID_STATUS_CLIENTE">
                                                <option disabled value="">Seleccione un estado</option>
                                                <option v-for="estado in ESTADOS" :value="estado.ID"> {{
                                                    estado.NOMBRE_STATUS }} </option>
                                            </select> </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- Contacto -->
                            <div class="tab-pane" id="view_tab_modal_contacto" role="tabpanel">
                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-sm-12 col-md-4"> <label>Nombre del titular<span
                                                    class="text-danger">*</span></label> <input type="text"
                                                v-model="TITULAR_CLIENTE" class="form-control" maxlength="100"
                                                placeholder="ej. Juan Perez"> </div>
                                        <div class="form-group col-sm-12 col-md-2"> <label>Teléfono 1</label> <input
                                                type="tel" v-model="TELEFONO_1_CLIENTE" class="form-control"
                                                maxlength="20" @keydown="formato_telefono" placeholder="ej. 5566245879">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-2"> <label>Teléfono 2</label> <input
                                                type="tel" v-model="TELEFONO_2_CLIENTE" class="form-control"
                                                maxlength="20" @keydown="formato_telefono" placeholder="ej. 5566245872">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-4"> <label>Correo electrónico</label>
                                            <input type="email" v-model="EMAIL_CLIENTE" class="form-control"
                                                maxlength="320" placeholder="ej. juan.perez@gmail.com">
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- Bancario -->
                            <div class="tab-pane" id="view_tab_modal_bancario" role="tabpanel">
                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-sm-12 col-md-4"> <label>Banco</label> <input
                                                type="text" v-model="BANCO_CLIENTE" class="form-control" maxlength="50"
                                                placeholder="ej. BBVA"> </div>
                                        <div class="form-group col-sm-12 col-md-4"> <label>Número de cuenta</label>
                                            <input type="text" v-model="NO_CUENTA_CLIENTE" class="form-control"
                                                maxlength="30" @keydown="formato_cuenta"> <small class="text-muted">Sólo
                                                números.</small>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-4"> <label>CLABE interbancaria</label>
                                            <input type="text" v-model="CLABE_INTERBANCARIA_CLIENTE"
                                                class="form-control" maxlength="18" @keydown="formato_cuenta"> <small
                                                class="text-muted">Sólo números.</small>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- Fiscales -->
                            <div class="tab-pane" id="view_tab_modal_fiscales" role="tabpanel">
                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-sm-12 col-md-4"> <label>Régimen fiscal</label>
                                            <v-autocomplete v-if="lista_regimen_fiscal.length > 0"
                                                @change="get_all_CFDI_by_regimen" class="v-autocomplete_modal"
                                                v-model="regimen_fiscal_elegido" :items="lista_regimen_fiscal"
                                                item-text="DESCRIPCION" item-value="CLAVE" outlined dense clearable
                                                color="#53a0e4" no-data-text="No se encontraron resultados" hide-details
                                                label="Selecciona un regimen fiscal"> </v-autocomplete>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-4"> <label>Uso de CFDI</label>
                                            <v-autocomplete class="v-autocomplete_modal" v-model="cfdi_elegido"
                                                :items="lista_uso_cfdi" item-text="DESCRIPCION" item-value="CLAVE"
                                                outlined dense clearable color="#53a0e4"
                                                no-data-text="No se encontraron resultados" hide-details
                                                label="Selecciona un regimen fiscal"> </v-autocomplete>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-4"> <label>RFC</label> <input
                                                type="text" v-model="RFC_CLIENTE" class="form-control" maxlength="13"
                                                placeholder="ej. LIBV2353542"> </div>
                                        <div class="form-group col-sm-12">
                                            <h5 class="font-weight-bold mt-3">Domicilio fiscal</h5>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-5"> <label>Vialidad</label> <input
                                                type="text" v-model="VIALIDAD" class="form-control" maxlength="50"
                                                placeholder="ej. Miguel Hidalgo"> </div>
                                        <div class="form-group col-sm-6 col-md-2"> <label>Número ext.</label> <input
                                                type="text" v-model="NO_EXTERIOR" class="form-control" maxlength="10"
                                                placeholder="ej. 32"> </div>
                                        <div class="form-group col-sm-6 col-md-2"> <label>Número int.</label> <input
                                                type="text" v-model="NO_INTERIOR" class="form-control" maxlength="10">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-3"> <label>Código postal</label> <input
                                                type="text" v-model="codigo_postal" class="form-control" maxlength="5"
                                                placeholder="ej. 54231"> </div>
                                        <div class="form-group col-sm-12 col-md-3"> <label>Colonia</label>
                                            <v-autocomplete v-if="lista_colonia.length > 1" class="v-autocomplete_modal"
                                                v-model="CLAVE_COLONIA" :items="lista_colonia"
                                                item-text="NOMBRE_ASENTAMIENTO" item-value="CLAVE" outlined dense
                                                clearable color="#53a0e4" no-data-text="No se encontraron resultados"
                                                hide-details label="Selecciona un colonia"> </v-autocomplete> <input
                                                v-else type="text" v-model="nombre_colonia" class="form-control"
                                                disabled>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-3"> <label>Municipio/Alcaldía</label>
                                            <input type="text"
                                                :value="lista_direccion.length ? lista_direccion[0].DESCRIPCION : ''"
                                                class="form-control" disabled>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-3"> <label>Estado</label> <input
                                                type="text"
                                                :value="lista_direccion.length ? lista_direccion[0].NOMBRE_ESTADO : ''"
                                                class="form-control" disabled> </div>
                                        <div class="form-group col-sm-12 col-md-3"> <label>País</label> <input
                                                type="text"
                                                :value="lista_direccion.length ? lista_direccion[0].CLAVE_PAIS : ''"
                                                class="form-control" disabled> </div>
                                        <div class="form-group col-sm-12 col-md-6"> <label>Tipo de vialidad</label>
                                            <input type="text" v-model="TIPO_VIALIDAD" class="form-control"
                                                maxlength="50" placeholder="ej. Calle">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-6"> <label>Entre calles</label> <input
                                                type="text" v-model="ENTRE_CALLES" class="form-control" maxlength="50"
                                                placeholder="ej. Mariano Escobedo y Circuito"> </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- CRM -->
                            <div v-if="FEATURE_NUBEESTANCIA" class="tab-pane" id="view_tab_crm" role="tabpanel">
                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-sm-12 col-md-4"> <label>Etiquetas para
                                                clientes</label> <v-autocomplete v-model="etiquetas_seleccionadas"
                                                :items="etiquetas_filtradas_con_seleccionadas"
                                                item-text="NOMBRE_ETIQUETA" item-value="ID" outlined dense clearable
                                                multiple chips color="#53a0e4"
                                                no-data-text="No se encontraron resultados" hide-details
                                                label="Selecciona una etiqueta"> <template v-slot:prepend-item>
                                                    <v-text-field v-model="etiquetas_busqueda"
                                                        placeholder="Buscar etiquetas..."
                                                        prepend-inner-icon="mdi-magnify" dense hide-details solo
                                                        style="margin-bottom: 4px;"></v-text-field> </template>
                                            </v-autocomplete> </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div v-if="caracteristicas.length === 0" class="text-muted"> No hay
                                                    características configuradas </div>
                                                <div class="row">
                                                    <div class="form-group col-sm-12 col-md-6"
                                                        v-for="(caracteristica, index) in caracteristicas"
                                                        :key="caracteristica.ID"> <label class="font-weight-bold"> {{
                                                            caracteristica.nombre }} </label> <input type="text"
                                                            class="form-control" v-model="caracteristica.valor"
                                                            :placeholder="'Ingrese ' + caracteristica.nombre"> </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- tab-content -->
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>

<?=
// Búsqueda
$_REQUEST['b'] ? '
	<script>var global_busqueda = "' . $_REQUEST['b'] . '"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?=
// Paginación
$_REQUEST['p'] ? '
	<script>var global_pagina = ' . $_REQUEST['p'] . '</script>' : '
	<script>var global_pagina = 1; </script>'
?>