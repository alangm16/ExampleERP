<!-- Subheader -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Permisos punto de venta</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input id="busqueda" v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
                            placeholder="Busca por nombre o usuario" class="form-control" data-toggle="tooltip"
                            data-placement="top" data-original-title="Ingrese el nombre del usuario a buscar">
                    </div>
                </div>
                <div class="mx-2" style="width: 180px;">
                    <select v-model="filtro_usuario" data-var-name="filtro_usuario" id="filtro_usuario" class="ml-2 form-control form-control-sm form-control-solid h-25" v-select2-appsearch data-toggle="tooltip" data-placement="top" data-original-title="Seleccione un nombre para filtrar los resultados">
                        <option value="" selected>Filtro por nombre</option>
                        <option v-for="usuario in usuario">{{ usuario.NOMBRE }}</option>
                    </select>
                </div>
                <a class="btn btn-light-primary btn-sm btn-hover-bg-default mx-3 font-weight-bold" @click="buscar()"
                    data-toggle="tooltip" data-placement="top">Buscar</a>

                <span  id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    {{total_de_resultados}} resultados
                </span>
                
            </div>
        </div>
        <!-- End of Info -->
        <!-- Start of Toolbar -->
        <div class="d-flex align-items-center">
            <button @click="show_modal_insertar()"
                class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Agrega un nuevo usuario al sistema"> Agregar usuario </button>
        </div>
    </div>
</div>
<!-- Contenido -->
<div id="vue-content" class="content flex-column-fluid py-2">
    <div class="container-fluid">
        <div class="card card-custom card-body">
            <div class="table-responsive">
                <table class="table table-head-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Contacto</th>
                            <th>No. de sucursales</th>
                            <th>Sucursales</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if = "usuarios.length > 0">
                            <tr v-for="usuario in usuarios" :key="usuario.USUARIO">
                                <td>
                                    <p class="my-0">{{ usuario.ID_VENDEDOR }}</p>
                                </td>
                                <td>
                                    <p class="my-0">{{ usuario.NOMBRE }}</p>
                                </td>
                                <td>
                                    <p class="my-0">{{ usuario.USUARIO }}</p>
                                </td>
                                <td>
                                    <p class="my-0">{{ usuario.EMAIL }} <br></p>
                                </td>
                                <td>
                                    <p class="my-0">{{ usuario.TOTAL_SUCURSALES }}</p>
                                </td>
                                <td>
                                    <p class="my-0">{{ usuario.ALMACENES }}</p>
                                </td>
                                <td>
                                    <span class="label label-inline label-light-primary font-weight-bold" v-if="usuario.ESTADO_USUARIO === 'ACTIVO'">
                                        {{ usuario.ESTADO_USUARIO }}
                                    </span>
                                    <span class="label label-inline label-light-danger font-weight-bold" v-else="usuario.ESTADO_USUARIO === 'INACTIVO'" >
                                        {{ usuario.ESTADO_USUARIO }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group dropdown">
                                        <button type="button"
                                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle"
                                            data-toggle="dropdown">
                                            Opciones
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" @click="show_modal_editar(usuario.ID_VENDEDOR, usuario.NOMBRE, usuario.USUARIO, usuario.EMAIL, usuario.IDS_ALMACENES, usuario.DESCUENTOS)">Editar</a>
                                            <!-- <a @click="delete_usuario(usuario.ID_VENDEDOR, usuario.NOMBRE)" class="dropdown-item" v-if="usuario.ESTADO_USUARIO == 'ACTIVO' ">Desactivar</a> -->
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                            <!--Mensaje de advertencia-->
                            <template v-else>
                                <tr>
                                <td colspan="14" class="text-center">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros</h5>
                                    </td>
                                </tr>
                            </template>	
                    </tbody>
                </table>
                <div class="col-12">
                    <!--begin::Pagination-->
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                        <div class="d-flex flex-wrap py-2 mr-3">
                            <div class="ml-2 my-auto">
                                Ver
                            </div>
                            <!-- Select de registros visibles por página en tabla-->
                            <div class="mr-6 my-auto ml-3" style="width: 110px;">
                                	<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top">
                                    <option v-for="(item, index) in  cantidades_registros" :value="item">{{ item }} registros</option>
                               		</select>
                           	</div>

                            <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''"
                                class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                            </a>
                            <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"
                                class="btn btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                            </a>
                            <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
                                {{total_de_paginas}}</span>
                            <a @click="mover_pagina(pagina_actual+1)"
                                v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                class="btn btn-sm btn-light mr-2 my-1">
                                Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                            </a>
                            <a @click="mover_pagina(total_de_paginas)"
                                v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                            </a>
                        </div>
                    </div>
                    <!--end:: Pagination-->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal usuarios -->
<div class="modal fade" id="vue-modal-insertar-editar" data-app data-backdrop="static" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" data-scroll="true" data-height="500">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <label>
                                Nombre del usuario:
                                <span style="font-size: 1em; cursor: pointer"
                                    data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                    data-content="Selecciona un usuario de la lista para darle los permisos al punto de venta.">
                                    <i class="fa fa-question-circle text-primary icon-nm" aria-hidden="true"></i>
                                </span>
                            </label>
                            <input type="text" class="form-control" :placeholder="NOMBRE" disabled v-if="operacion == 'editar'">
                            <v-autocomplete v-else class="v-autocomplete_modal" v-model="usuario_elegido" :items="usuarios_sin_sucursal" item-text="NOMBRE" item-value="ID" outlined dense clearable no-data-text="No se encontraron resultados" hide-details>
                            </v-autocomplete>
                            <div>
                                <span>
                                    <small class="form-text text-muted">Ejemplo: Juan Perez</small>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <transition name="transicion_fade" mode="out-in">
                            <div class="col-lg-12" v-cloak>
                                <label for="seleccionar_almacen">Sucursal para aplicar permisos:
                                    <span style="font-size: 1em; cursor: pointer"
                                        data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                        data-content="
                                        <p>Selecciona las <span class='font-weight-bolder'>Sucursales</span> para aplicar los permisos correspondientes.</p>
                                        <p>Si deseas aplicar los permisos a todas las sucursales, selecciona la opción <span class='font-weight-bolder'>Todas las sucursales</span>.</p>">
                                        <i class="fa fa-question-circle text-primary icon-nm" aria-hidden="true"></i>
                                    </span>
                                    
                                </label>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <!-- <div class="col-3 p-1">
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-2">
                                                        <span class="switch switch-outline switch-icon switch-primary switch-sm">
                                                            <label>
                                                                <input type="checkbox" v-model="select_todos_sucursales" name="select_todos_almacenes" id="select_todos_almacenes" @change="select_all_sucursales()">
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <label class="col-form-label">Todas las sucursales</label>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="col-3 p-1"  v-for="(sucursal, index) in sucursales" :key="sucursal.NOMBRE_ALMACEN+index">
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-2">
                                                        <span class="switch switch-outline switch-icon switch-primary switch-sm">
                                                            <label>
                                                                <input type="checkbox" class="switch-vista" v-model="sucursal.SELECTED" :id="'sucursal'+index" @change="select_sucursal(sucursal, index)" :disabled="select_todos_sucursales">
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <label class="col-form-label">{{ sucursal.NOMBRE_ALMACEN }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </transition>
                    </div>
                    <div class="row">
                        <h6 class="text-dark-50 my-2">
                            Permisos para el punto de venta:
                            <span style="font-size: 1em; cursor: pointer"
                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                title="Permisos"
                                data-content="
                                <p><span class='font-weight-bolder'>Corte de caja: </span>Permite realizar los cortes de caja de otros usuarios.</p>
                                <p><span class='font-weight-bolder'>Descuentos: </span>Permite definir el limite de descuento en la sucursal seleccionada.</p>">
                                <i class="fa fa-question-circle text-primary icon-nm" aria-hidden="true"></i>
                            </span>
                        </h6>
                    </div>
                    <div class="row mt-10 mx-1">
                        <div class="col-lg-12 pb-0">
                            <transition-group name="transicion_desvanecer" tag="div">
                                <div class="row" key="0002" v-for="(sucursal, index) in sucursales_elegidas" v-if="sucursal.ARCHIVADO == '0'" :key="'ALMACEN_' + index">
                                    <div class="row d-flex align-items-center col-12 py-0">
                                        <!--begin::Bullet-->
                                        <span class="bullet bullet-bar bg-primary align-self-stretch"></span>
                                        <!--end::Bullet-->
                                        <!--begin::Text-->
                                        <div class="d-flex flex-column flex-grow-1 ml-2">
                                            <a href="#" class="text-dark-75 font-weight-bold font-size-lg my-2" v-if="select_todos_sucursales">Permisos para todas las sucursales:</a>
                                            <a href="#" class="text-dark-75 font-weight-bold font-size-lg my-2" v-else>Permisos para la sucursal {{sucursal.NOMBRE}}:</a>
                                        </div>
                                        <!--end::Text-->
                                    </div>
                                    <div class="row col-12 py-0">
                                        <div class="col-6 d-flex justify-content-center align-items-start">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <span class="switch switch-outline switch-icon switch-primary switch-sm">
                                                        <label>
                                                            <input type="checkbox" class="switch-vista" v-model="sucursal.PERMISO_CORTE_CAJA" @change="actualizar_permiso_corte(index)" :id="'corte_'+index">
                                                            <span></span>
                                                        </label>
                                                    </span>
                                                </div>
                                                <div>
                                                    <label class="col-form-label">
                                                        <span class="my-2">Corte de caja</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <span class="switch switch-outline switch-icon switch-primary switch-sm">
                                                        <label>
                                                            <input type="checkbox" class="switch-vista" v-model="sucursal.PERMISO_DESCUENTO" :id="'descuento_'+index" @change="actualizar_permiso_descuento(index)">
                                                            <span></span>
                                                        </label>
                                                    </span>
                                                </div>
                                                <div>
                                                    <label class="col-form-label">
                                                        <span class="my-2">Descuentos</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6 py-0">
                                            <div class="form-group">
                                                <input type="number" class="form-control" placeholder="Agrega un descuento" v-model.number="sucursal.DESCUENTO" :id="'descuento_valor_'+index" :disabled="!sucursal.PERMISO_DESCUENTO" @change="actualizar_descuento(index)">
                                                <span class="form-text text-muted"> Ejemplo: 10</span>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </transition-group>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cerrar</button>
                <button type="button" @click="guardar()" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>