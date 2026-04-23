<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark mt-2 mb-2 mr-5">Categorías</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar categoría"> Agregar categoría </a>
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
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
							<thead>
								<tr>
									<!-- <th>ID</th> -->
									<th>Clave interna</th>
									<th>Nombre corto</th>
									<th>Nombre largo</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="p in productos">
									<tr role="row" class="odd">
										<!-- <td class="dtr-control" tabindex="0" style="">
											{{p.ID}}
										</td> -->
										<td>{{p.CLAVE_INTERNA_CATEGORIA}}</td>
										<td>{{p.NOMBRE_CORTO_CATEGORIA}}</td>
										<td>{{p.NOMBRE_LARGO_CATEGORIA}}</td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
											        <a class="dropdown-item" @click="show_modal_editar(p.ID);">Editar</a>
											        <div class="dropdown-divider"></div>
											        <a class="dropdown-item" @click="eliminar_registro(p.ID)">Eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i>Anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold text-primary" id="modal-titulo">Agregar categoría</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="padding: 0;">
                <div class="card card-custom gutter-b mb-0" style="box-shadow: none;">
                    <div class="card-header card-header-tabs-line" style="min-height: 50px;">
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x nav-tabs-line-primary" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#categoria_general">
                                        <span class="nav-icon"><i class="flaticon2-list-2"></i></span>
                                        <span class="nav-text font-weight-bold">Información general</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#categoria_fiscal">
                                        <span class="nav-icon"><i class="flaticon2-percentage"></i></span>
                                        <span class="nav-text font-weight-bold">Datos fiscales</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="categoria_general" role="tabpanel" v-cloak>
                                <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                    <div class="alert-icon"><i class="flaticon-warning"></i></div>
                                    <div class="alert-text">Configure los datos básicos de la categoría. Los campos marcados con <span class="text-danger">*</span> son obligatorios.</div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-6">
                                        <label class="font-weight-bold">Clave interna <span class="text-danger">*</span></label>
                                        <input type="text" v-model="CLAVE_INTERNA_CATEGORIA" class="form-control form-control-lg" placeholder="Ej: CAT001">
                                        <span class="form-text text-muted">Máximo 10 caracteres</span>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="font-weight-bold">Nombre corto <span class="text-danger">*</span></label>
                                        <input type="text" v-model="NOMBRE_CORTO_CATEGORIA" class="form-control form-control-lg" placeholder="Ej: Electrónicos">
                                        <span class="form-text text-muted">Nombre para mostrar en listados</span>
                                    </div>
                                </div>
                                <div class="separator separator-dashed my-6"></div>
                                <div class="form-group row">
                                    <div class="col-lg-12">
                                        <label class="font-weight-bold">Nombre largo</label>
                                        <textarea v-model="NOMBRE_LARGO_CATEGORIA" class="form-control" rows="2" placeholder="Ej: Productos electrónicos y accesorios relacionados"></textarea>
                                        <span class="form-text text-muted">Descripción detallada (opcional)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="categoria_fiscal" role="tabpanel" v-cloak>
                                <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                    <div class="alert-icon"><i class="flaticon-info"></i></div>
                                    <div class="alert-text">Configure los datos fiscales que se aplicarán por defecto a los productos de esta categoría.</div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-6">
                                        <label class="font-weight-bold">Producto o servicio (SAT)</label>
                                        <v-menu v-model="menu_abierto_producto_servicio" :close-on-content-click="false" offset-y>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-text-field class="v-autocomplete_modal" v-model="busqueda_producto_servicio" outlined dense clearable color="#53a0e4" hide-details @input="get_all_producto_servicio" @blur="producto_servicio_fue_seleccionado" placeholder="Buscar en catálogo SAT (min. 4 caracteres)" v-bind="attrs" v-on="on"></v-text-field>
                                            </template>
                                            <v-list style="max-height: 300px; overflow-y: auto;">
                                                <v-list-item v-for="producto in todos_producto_servicio" :key="producto.CLAVE" @click="seleccionar_producto_servicio(producto)">
                                                    <v-list-item-content>
                                                        <v-list-item-title>{{ producto.DESCRIPCION }}</v-list-item-title>
                                                        <v-list-item-subtitle class="text-muted">Clave: {{ producto.CLAVE }}</v-list-item-subtitle>
                                                    </v-list-item-content>
                                                </v-list-item>
                                            </v-list>
                                        </v-menu>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="font-weight-bold">Unidad de medida</label>
                                        <v-autocomplete class="v-autocomplete_modal" v-model="unidad_medida" :items="todos_unidad_producto" item-text="NOMBRE" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" hide-details placeholder="Seleccione unidad">
                                        </v-autocomplete>
                                    </div>
                                </div>
                                <div class="separator separator-dashed my-6"></div>
                                <div class="form-group row">
                                    <div class="col-lg-6">
                                        <label class="font-weight-bold">Objeto de impuesto</label>
                                        <v-autocomplete class="v-autocomplete_modal" v-model="objeto_impuesto" :items="todos_objeto_impuesto" item-text="DESCRIPCION" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" hide-details placeholder="Seleccione objeto de impuesto">
                                        </v-autocomplete>
                                    </div>
                                </div>
                                <transition name="transicion_fade" mode="out-in">
                                    <div v-if="objeto_impuesto == '02'" v-cloak>
                                        <div class="separator separator-solid my-7"></div>
                                        <h5 class="font-weight-bold text-dark mb-5">Configuración de impuestos</h5>
                                        <div class="row">
                                            <div class="col-lg-6" v-for="(impuesto, index) in impuestos_categoria" :key="'IMPUESTO_' + index">
                                                <div class="card card-custom card-border mb-5">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                                            <h6 class="font-weight-bold text-dark mb-0">{{impuesto.IMPUESTO}}</h6>
                                                            <span class="switch switch-outline switch-icon switch-primary">
                                                                <label class="mb-0">
                                                                    <input type="checkbox" :checked="impuesto.SELECTED" @change="actualizar_impuesto_categoria(index)" name="impuesto_categoria">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                        </div>
                                                        <div v-if="impuesto.SELECTED && impuesto.IMPUESTO == 'IVA'">
                                                            <div class="separator separator-dashed my-4"></div>
                                                            <div class="form-group mb-3">
                                                                <label class="font-weight-bold text-dark-50">Tipo factor</label>
                                                                <div class="radio-inline">
                                                                    <label class="radio radio-primary" v-for="(tipo, index3) in todos_tipo_factor" :key="'TIPO_FACTOR_CAT_' + index3">
                                                                        <input type="radio" v-model="impuesto.TIPO_FACTOR" :value="tipo.CLAVE" :name="'TIPO_FACTOR_CAT_' + index" @change="actualizar_tipo_factor_categoria(index)">
                                                                        <span></span>
                                                                        {{tipo.CLAVE}}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div v-if="impuesto.TIPO_FACTOR == 'Tasa'">
                                                                <div class="form-group mb-0">
                                                                    <label class="font-weight-bold text-dark-50">Tasa o cuota</label>
                                                                    <v-autocomplete class="v-autocomplete_modal_impuestos" v-model="impuesto.TASA_CUOTA_SELECTED" :items="impuesto.TASAS_CUOTAS" item-text="VALOR_MAXIMO" item-value="VALOR_MAXIMO" outlined dense clearable no-data-text="No se encontraron resultados" hide-details placeholder="Selecciona un valor" :disabled="!impuesto.SELECTED" @change="actualizar_id_por_tasa_categoria(index)">
                                                                    </v-autocomplete>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </transition>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"><i class="flaticon2-cross"></i> Cancelar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold"><i class="flaticon2-check-mark"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>