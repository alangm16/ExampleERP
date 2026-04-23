<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Clientes</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar clientes" data-toggle="tooltip" data-placement="top" data-original-title="Buscar clientes por su nombre, razon social o titular de banco" class="form-control">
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
            <a @click="exportar_clientes()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para exportar clientes" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">Exportar clientes</a>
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
                                    <th>CLAVE</th>
                                    <th>NOMBRE</th>
                                    <th style="width: 20%">RAZÓN SOCIAL</th>
                                    <th>CONTACTO</th>
                                    <th>INFORMACIÓN BANCARIA</th>
                                    <th>CRÉDITO</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="clientes.length > 0">
                                    <tr v-for="c in clientes" role="row" class="odd" :key="c.id">
                                        <td>{{c.CLAVE}}</td>
                                        <td>{{c.NOMBRE}}</td>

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
                                        
                                        <td v-if="!c.BANCO && !c.CLAVE_INTERBANCARIA && !c.NO_CUENTA">
                                            <span> Por definir </span>
                                        </td>
                                        <td v-else>
                                            <span v-if="c.BANCO">Banco: {{c.BANCO}} <br> </span>
                                            <span v-if="c.NO_CUENTA" class="text-muted font-weight-bold mr-2">No. Cuenta: {{c.NO_CUENTA}} <br> </span>
                                            <span v-if="c.CLAVE_INTERBANCARIA" class="text-muted font-weight-bold mr-2">CLAVE: {{c.CLAVE_INTERBANCARIA}}</span> 
                                        </td>

                                        <td v-if="!c.LIMITE_CREDITO && !c.CREDITO_DISPONIBLE && !c.CREDITO_UTILIZADO">
                                            <span> Por definir </span>
                                        </td>
                                        <td v-else>
                                            <div class ="mb-2">
                                                <span v-if="c.LIMITE_CREDITO" class ="bg-secondary px-2 py-1 rounded"> Límite: {{c.LIMITE_CREDITO}} <br> </span>
                                            </div>
                                            <span v-if="c.CREDITO_UTILIZADO" class="text-muted font-weight-bold mr-2"> Usado: {{c.CREDITO_UTILIZADO}} <br> </span>
                                            <span v-if="c.CREDITO_DISPONIBLE" class="text-muted font-weight-bold mr-2"> Disponible: {{c.CREDITO_DISPONIBLE}} <br> </span>
                                        </td>
                                        
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" @click="show_modal_editar(c.ID);">Editar</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_usuarios')" class="dropdown-item">Usuarios</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_permiso_productos')" class="dropdown-item">Precios y permisos</a>
                                                    <a @click="ver_detalles_cliente(c.ID, 'view_tab_cotizaciones')" class="dropdown-item">Cotizaciones</a>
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
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar Cliente</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                <div class="card-toolbar" style="height: fit-content; width: fit-content;">
                    <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                        <li class="nav-item mr-3">
                            <button class="nav-link pt-5 pb-4 bg-transparent" id="datos_empresa" data-toggle="tab" href="" @click="display_modal_tab(0)">
                                <span class="nav-text font-size-lg">Datos de la empresa</span>
                            </button>
                        </li>
                        <li class="nav-item mr-3">
                            <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="display_modal_tab(1)">
                                <span class="nav-text font-size-lg">Datos de contacto</span>
                            </button>
                        </li>
                        <li class="nav-item mr-3">
                            <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="display_modal_tab(2)">
                                <span class="nav-text font-size-lg">Datos bancarios</span>
                            </button>
                        </li>            
                        <li class="nav-item mr-4">
                            <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="display_modal_tab(3)">
                                <span class="nav-text font-size-lg">Configuraciones</span>
                            </button>
                        </li>                 
                    </ul>
                </div>
            </div>
            <div class="modal-body">
                <div v-show="mostrar_modal_tab == 0">
                    <h3 class="font-size-lg text-dark font-weight-bold mb-10">Datos de la empresa</h3>
                        <div class="row">    
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    Nombre del cliente<span class="text-danger">*</span>
                                </label>
                                <input type="text" v-model="NOMBRE_CLIENTE" class="form-control" placeholder="ej. Librería Veracruzana" maxlength="100">
                                <span class="text-muted">Nombre para identificar un cliente.</span>
                            </div>                   
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    Razón social
                                </label>
                                <input type="text" v-model="RAZON_SOCIAL_CLIENTE" class="form-control" placeholder="ej. Librería Veracruzana S.A. de C.V.">
                            </div>
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    RFC
                                </label>
                                <input type="text" v-model="RFC_CLIENTE" class="form-control" placeholder="ej. LIBV2353542" maxlength="15" data-toggle="tooltip" data-placement="top" data-original-title="RFC debe de tener una longitud maxima de 15 caracteres">
                                <span class="text-muted">Ingrese únicamente números y letras</span>
                            </div>
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    Clave del cliente<span class="text-danger">*</span>
                                </label>
                                <input type="text" v-model="CLAVE" @input="formato_clave" class="form-control" placeholder="ej. LIV" maxlength="100">
                                <span class="text-muted">Clave del cliente. Máximo 3 caracteres.</span>
                            </div>
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    Dirección
                                </label>
                                <input type="text" v-model="DIRECCION_CLIENTE" class="form-control" placeholder="e.j. Av Nacional No. 3 Col. Vistalinda">
                            </div>
                            <div class="form-group col-sm-12 col-md-4">
                                <label>
                                    ID Externo
                                </label>
                                <input type="text" v-model="ID_EXTERNO" class="form-control" placeholder="1790">
                            </div>
                        </div>
                </div>
                <div v-show="mostrar_modal_tab == 1">
                    <h3 class="font-size-lg text-dark font-weight-bold mb-10">Datos de contacto</h3>
                    <div class="row"> 
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Nombre del titular<span class="text-danger">*</span>
                            </label>
                            <input type="text" v-model="TITULAR_CLIENTE" class="form-control" placeholder="ej. Juan Perez" maxlength="100">
                        </div>

                        <div class="form-group col-sm-12 col-md-2">
                            <label>
                                Teléfono 1<span class="text-danger">*</span>
                            </label>
                            <input type="tel" v-model="TELEFONO_1_CLIENTE" class="form-control" placeholder="ej. 5566245879" @keydown="formato_telefono" maxlength="20" data-toggle="tooltip" data-placement="top" data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">
                            <span class="text-muted"></span>
                        </div>

                        <div class="form-group col-sm-12 col-md-2">
                            <label>
                                Teléfono 2 <span class="text-muted">Opcional</span> 
                            </label>
                            <input type="tel" v-model="TELEFONO_2_CLIENTE" class="form-control" placeholder="ej. 5566245872" @keydown="formato_telefono" maxlength="20" data-toggle="tooltip" data-placement="top" data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">
                            
                        </div>
                        
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Correo electrónico
                            </label>
                            <input type="email" v-model="EMAIL_CLIENTE" class="form-control" placeholder="ej. juan.perez@gmail.com" maxlength="320">
                        </div>
                    </div>
                </div>
                <div v-show="mostrar_modal_tab == 2">
                    <h3 class="font-size-lg text-dark font-weight-bold mb-10">Datos bancarios</h3>
                    <div class="row"> 
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Banco
                            </label>
                            <input type="text" v-model="BANCO_CLIENTE" class="form-control" placeholder="ej. BBVA" maxlength="50">
                        </div>
                        
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Número de cuenta
                            </label>
                            <input type="number" v-model="NO_CUENTA_CLIENTE" class="form-control" maxlength="30" data-toggle="tooltip" @keydown="formato_cuenta" data-placement="top" data-original-title="El No. de cuenta no debe exceder los 30 digitos">
                            <span class="text-muted">Ingrese únicamente números</span>
                        </div>
                        
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                CLAVE interbancaria
                            </label>
                            <input type="number" v-model="CLAVE_INTERBANCARIA_CLIENTE" class="form-control" maxlength="18" @keydown="formato_cuenta" data-toggle="tooltip" data-placement="top" data-original-title="El No. de cuenta no debe exceder los 18 digitos">
                            <span class="text-muted">Ingrese únicamente números</span>
                        </div>
                        
                    </div>
                </div>
                <div v-show="mostrar_modal_tab == 3">
                    <h3 class="font-size-lg text-dark font-weight-bold mb-10">Configuraciones</h3>
                    <div class="row"> 
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Almacen
                            </label>
                            <select class="form-control" v-model="SELECTED_ALMACEN">
                                <option value="" disabled>Seleccione un almacén</option>
                                <option v-for="almacen in ALMACENES" :key="almacen.ID" :value="almacen.ID">
                                    {{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})
                                </option>
                            </select>

                        </div>
                        
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Forma de pago
                            </label>
                            <select class="form-control" v-model="TIPO_COBRO_ELEGIDO">
                                <option value="" disabled>Seleccione una forma de pago</option>
                                <option v-for="tipo in LISTA_TIPO_COBRO" :key="tipo.ID" :value="tipo.ID">
                                    {{ tipo.NOMBRE }}
                                </option>
                            </select>                         
                            <!-- <span class="text-muted">Ingrese únicamente números</span> -->
                        </div>

                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Agente de venta
                            </label>
                            <select class="form-control" v-model="AGENTE_VENTA_ELEGIDO">
                                <option value="" disabled>Seleccione un agente de venta.</option>
                                <option v-for="agente in LISTA_AGENTES_VENTA" :key="agente.ID_USUARIO" :value="agente.ID_USUARIO">
                                    {{ agente.NOMBRE }}
                                </option>
                            </select>                         
                        </div>
                        <div class="form-group col-sm-12 col-md-4">
                            <label>
                                Lista de precios
                            </label>
                            <select class="form-control" v-model="LISTA_PRECIOS_ELEGIDA">
                                <option value="null" disabled>Seleccione una lista de precios.</option>
                                <option v-for="lista in listas_precios" :key="lista.ID" :value="lista.ID">
                                    {{ lista.NOMBRE }}
                                </option>
                            </select>                         
                        </div>

                        <div class="form-group col-sm-12 col-md-4">
                            <label for="descuento-contado">Descuento de contado</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="descuento_contado" v-model="DESCUENTO_CONTADO" placeholder="50" min="0" max="100" step="1">
                                <div class=" input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <span class="text-muted">Escriba el descuento porcentual.</span>
                        </div>

                        <div class="form-group col-sm-12 col-md-4">
                            <label for="descuento-credito">Descuento a crédito</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="descuento_credito" v-model="DESCUENTO_CREDITO" placeholder="40" min="0" max ="100" step="1">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <span class="text-muted">Escriba el descuento porcentual.</span>
                        </div>


                        <div class="form-group col-sm-12 col-md-4">
                            <label for="descuento-credito">Límite de crédito</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="limite_credito" v-model="LIMITE_CREDITO" placeholder="00.00" min="0" max="100" step="0.01">
                                <div class="input-group-append">
                                    <span class="input-group-text">$</span>
                                </div>
                            </div>
                            <span class="text-muted">Tu crédito usado es de {{CREDITO_UTILIZADO}}</span>
                        </div>
                       
                        <!-- <div class="form-group col-sm-12 col-md-4">
                            <label>
                                CLAVE interbancaria
                            </label>
                            <input type="number" v-model="CLAVE_INTERBANCARIA_CLIENTE" class="form-control" maxlength="18" @keydown="formato_cuenta" data-toggle="tooltip" data-placement="top" data-original-title="El No. de cuenta no debe exceder los 18 digitos">
                            <span class="text-muted">Ingrese únicamente números</span>
                        </div> -->
                        
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>