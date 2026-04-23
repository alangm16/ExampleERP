<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Cupones</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar cupones" data-toggle="tooltip" data-placement="top" data-original-title="Buscar cupones por descripción" class="form-control">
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
        <!--begin::Toolbar-->
		<div class="d-flex align-items-center">	
			<a @click="incertar_cupon();" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2 dropdown-itaem" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo cupón </a>
            <!--end::Actions-->
		</div>
		<!--end::Toolbar-->
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom" style="height: 100%;">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-clientes">
                            <thead>
                                <tr>
                                    <th>CUPÓN</th>
                                    <th>TIPO</th>
                                    <th>VALOR</th>
                                    <th>MÍNIMO COMPRA</th>
                                    <th>USADO</th>
                                    <th>LÍMITE</th>
                                    <th>ESTADO</th>
                                    <th>APLICA A</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="cupones.length > 0">
                                    <tr v-for="c in cupones" :key="c.ID">
                                        <td><span class="font-weight-bold text-dark">{{ c.CUPON || 'Por definir' }}</span></td>
                                        <td>
                                            
                                            <span v-if="c.TIPO === 'Porcentaje'" class="label label-lg  label-inline">Porcentaje</span>
                                            <span v-else class="label label-lg label-inline">Cantidad</span>
                                        </td>
                                        <td class="font-weight-bold">
                                            <span v-if="c.TIPO === 'Porcentaje'">{{ Number(c.VALOR || 0).toFixed(2) }}%</span>
                                            <span v-else> ${{ Number(c.VALOR || 0).toFixed(2) }}</span>
                                        </td>
                                        <td>${{ c.MINIMO_COMPRA || '0.00' }}</td>
                                        <td class="text-center">
                                            <span class="label label-lg label-light-dark label-inline">{{ c.CONTADOR_USO || '0' }}</span>
                                        </td>
                                        <td class="text-center">{{c.LIMITE == null ? '∞' : c.LIMITE  }}</td>
                                        <td>
                                            <span v-if="c.ACTIVO == 1" class="label label-lg  label-inline">Activo</span>
                                            <span v-else class="label label-lg label-light-danger label-inline">Inactivo</span>
                                        </td>
                                        <td>
                                            <span v-if="c.VENTAS_PRODUCTOS === 'Ventas'" class="label label-lg  label-inline">Ventas</span>
                                            <span v-else class="label label-lg  label-inline">Productos</span>
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" @click="editar_cupon(c.ID);" style="cursor: pointer;">
                                                        <i class="flaticon2-edit mr-2"></i>Editar cupón
                                                    </a>
                                                    <a class="dropdown-item text-danger" @click="confirmar_eliminacion(c);" style="cursor: pointer;">
                                                        <i class="flaticon2-trash mr-2"></i>Eliminar cupón
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <div v-if="cupones.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-6">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid custom-select custom-select-sm"  v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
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
            </div>
        </div>
    </div>
    <!-- MODAL PARA AGREGAR / EDITAR CUPÓN -->
<div class="modal fade" id="modal-cupon" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-cupon-label" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ modo_modal === 'insertar' ? 'Nuevo cupón' : 'Editar cupón' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Switch Activo -->
                <div class="form-group row">
                    <div class="col-12">
                        <span class="switch switch-primary">
                            <label>
                                <input v-model="cupon.ACTIVO" type="checkbox" name="activo">
                                <span></span>
                                Activo
                            </label>
                        </span>
                    </div>
                </div>

                <!-- Fila 1: Nombre del cupón y Tipo de descuento -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nombre del cupón <span class="text-danger">*</span></label>
                            <input v-model="cupon.CUPON" class="form-control text-uppercase" 
                                    type="text" placeholder="Ej: DESCUENTO10"
                                    maxlength="20" minlength="3">
                            <small class="form-text text-muted">Solo letras, números, guiones y guiones bajos (3-20 caracteres)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tipo de descuento <span class="text-danger">*</span></label>
                            <select class="form-control" v-model="cupon.TIPO" @change="cambiar_tipo_descuento()">
                                <option value="Porcentaje">Porcentaje (%)</option>
                                <option value="Cantidad">Cantidad  ($)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Descripción del cupón -->
                <div class="form-group">
                    <label class="form-label">Descripción del cupón (opcional)</label>
                    <textarea v-model="cupon.DESCRIPCION" class="form-control" rows="3" 
                        placeholder="Describe brevemente este cupón de descuento..."
                        maxlength="255"></textarea>
                    <small class="form-text text-muted">Esta descripción ayudará a identificar el propósito del cupón.</small>
                </div>

                <!-- Fila 2: Valor del descuento y Mínimo de compra -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Valor del descuento <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input v-model.number="cupon.VALOR" class="form-control" type="number"
                                    min="0" step="0.01" 
                                    :max="cupon.TIPO === 'Porcentaje' ? 100 : 999999">
                                <div class="input-group-append">
                                    <span class="input-group-text">{{ cupon.TIPO === 'Porcentaje' ? '%' : '$' }}</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                <span v-if="cupon.TIPO === 'Porcentaje'">Porcentaje de descuento (1-100%)</span>
                                <span v-else>Cantidad fija de descuento en pesos</span>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Mínimo de compra</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input v-model.number="cupon.MINIMO_COMPRA" class="form-control" 
                                    type="number" min="0" step="0.01">
                            </div>
                            <small class="form-text text-muted">Dejar en 0 si no desea requerir un monto mínimo.</small>
                        </div>
                    </div>
                </div>

                <!-- Fila 3: Máximo descuento y Límite de uso -->
                <div class="row">
                    <div class="col-md-6" v-show="cupon.TIPO === 'Porcentaje'">
                        <div class="form-group">
                            <label class="form-label">Máximo descuento</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input v-model.number="cupon.MAXIMO_DESCUENTO" class="form-control" 
                                       type="number" min="0" step="0.01">
                            </div>
                            <small class="form-text text-muted">
                                <span>Útil para limitar descuentos por porcentaje muy altos</span>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Límite de uso</label>
                            <input v-model.number="cupon.LIMITE" class="form-control" 
                                   type="number" step="1">
                            <small class="form-text text-muted">Dejar vacío o en 0 para uso ilimitado.</small>
                        </div>
                    </div>
                </div>
    
                    <!-- Fila 4: Fecha de inicio y Fecha de finalización -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Fecha de inicio</label>
                                <input lang="es-MX" v-model="cupon.VIGENCIA_INICIO" type="date" class="form-control">
                                <small class="form-text text-muted">
                                    <i class="fa fa-calendar"></i> Sin fecha límite
                                    <br>Si no se selecciona una fecha, se considerará como sin límite de vigencia.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Fecha de finalización</label>
                                <input v-model="cupon.VIGENCIA_FINAL" type="date" class="form-control">
                                <small class="form-text text-muted">
                                    <i class="fa fa-calendar"></i> Sin fecha límite
                                    <br>Si no se selecciona una fecha, se considerará como sin límite de vigencia.
                                </small>
                            </div>
                        </div>
                    </div>
    
                    <!-- Aplica a -->
                    <div class="form-group">
                        <label class="form-label">Aplica a <span class="text-danger">*</span></label>
                        <select v-model="cupon.VENTAS_PRODUCTOS" class="form-control">
                            <option value="Ventas">Todas las ventas</option>
                            <option value="Productos">Productos específicos</option>
                        </select>
                    </div>
    
                    <!-- Sección de Seleccionar productos (solo visible cuando aplica a productos) -->
                    <div v-if="cupon.VENTAS_PRODUCTOS === 'Productos'" class="form-group">
                        <label class="form-label">Seleccionar productos <span class="text-danger">*</span></label>
                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto; background-color: #f8f9fa;">
                            
                            <!-- Buscador de productos -->
                            <div class="input-group input-group-sm mb-3">
                                <input type="text" v-model="busquedaProductos" @input="filtrar_productos"
                                       class="form-control" placeholder="Buscar productos...">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-search"></i>
                                    </span>
                                </div>
                            </div>
    
                            <!-- Lista de productos con checkboxes -->
                           
    

                        <!--  Lista de productos filtrados -->
                        <div v-if="productosFiltrados && productosFiltrados.length > 0">
                        <div
                            v-for="(producto, idx) in productosFiltrados"
                            :key="`${producto.ID}-${idx}`"
                            class="form-check mb-2 d-flex justify-content-between align-items-center"
                        >
                            <div>
                            <input
                                class="form-check-input"
                                type="checkbox"
                                :value="producto.ID"
                                v-model="cupon.PRODUCTOS_SELECCIONADOS"
                                :id="'prod_' + producto.ID"
                            >
                            <label class="form-check-label" :for="'prod_' + producto.ID">
                                {{ producto.NOMBRE_PRODUCTO }}
                            </label>
                            </div>
                            <div>
                            <small class="text-muted">${{ producto.PRECIO_REFERENCIA }}</small>
                            </div>
                        </div>
                        </div>
                
                            <!-- Mensaje cuando no hay productos -->
                            <div v-else-if="productos.length === 0" class="text-center text-muted py-3">
                                <i class="fa fa-box-open fa-2x mb-2"></i>
                                <p>No hay productos disponibles</p>
                            </div>
    
                            <!-- Mensaje cuando no hay resultados de búsqueda -->
                            <div v-else-if="busquedaProductos && productosFiltrados.length === 0" class="text-center text-muted py-3">
                                <i class="fa fa-search fa-2x mb-2"></i>
                                <p>No se encontraron productos con "{{ busquedaProductos }}"</p>
                            </div>
    
                            <!-- Contador de productos seleccionados -->
                            <div v-if="cupon.PRODUCTOS_SELECCIONADOS && cupon.PRODUCTOS_SELECCIONADOS.length > 0" 
                                 class="alert alert-info mt-3 py-2">
                                <small>
                                    <i class="fa fa-info-circle"></i>
                                    {{ cupon.PRODUCTOS_SELECCIONADOS.length }} producto(s) seleccionado(s)
                                </small>
                            </div>
                        </div>
                    </div>
    
                    <!-- Información del usuario creador (solo en modo editar) -->
                    <div v-if="modo_modal === 'editar' && cupon.CREADO_POR" class="mt-4 pt-3 border-top">
                        <small class="text-muted">
                            <strong>Creado por:</strong> {{ cupon.CREADO_POR }}<br>
                            <strong>Fecha de creación:</strong> {{ formatear_fecha(cupon.FECHA_CREACION) }}
                        </small>
                    </div>
    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" @click="guardar_cupon()">
                        {{ modo_modal === 'insertar' ? 'Guardar cupón' : 'Actualizar cupón' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

