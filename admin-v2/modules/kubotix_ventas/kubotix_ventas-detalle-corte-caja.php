<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Revisión de corte</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="numero_ventas" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{numero_ventas}} ventas
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin ventas registradas
                </span>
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
                <div v-if="id_corte" class="card card-custom card-body" style="height: 80vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h2 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">CORTE</h2>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;"><b>{{ corte.ID }}</b></div>
                        </div>

                        <hr />
                        <p><b>Sucursal: </b>{{ corte.NOMBRE_ALMACEN }}</p>
                        <p><b>Vendedor: </b>{{ corte.NOMBRE_VENDEDOR }}</p>
                        <p><b>Monto inicial: </b>{{ formatear_a_moneda(corte.MONTO_INICIAL) }}</p>
                        <p><b>Ventas: </b>{{ formatear_a_moneda(corte.MONTO_TOTAL_VENTAS) }}</p>
                        <p><b>Fondo final (sistema): </b>{{ formatear_a_moneda(corte.FONDO_FINAL_SISTEMA) }}</p>
                        <p><b>Fondo final (usuario): </b>{{ formatear_a_moneda(corte.FONDO_FINAL_USUARIO) }}</p>
                        
                        <hr />
                        <h5 class="d-flex align-self-center justify-content-center align-items-center">Control</h5>
                        <br>
                        <p><b>Fecha de corte: </b>{{ corte.FECHA_CORTE }}</p>
                        <p><b>Corte por: </b>{{ corte.NOMBRE_USUARIO_CREACION }}</p>
                        <p v-if="corte.COMENTARIOS != null" class="card p-2 mt-3" style="white-space: pre-line;">{{ corte.COMENTARIOS }}</p>
                        <p v-else class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>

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
                <div v-if="id_corte" class="card card-custom" style="height: 80vh;" v-cloak>
                    <!-- Start of Right Column -->

                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" :class="{ 'active': active_tab === 'detalles' }" @click="mostrar('detalles')">
                                        <span class="nav-text font-size-lg">Detalles</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent"  :class="{ 'active': active_tab === 'ventas' }" @click="mostrar('ventas')">
                                        <span class="nav-text font-size-lg">Ventas</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <!-- Tabla Detalles -->
                        <template v-if="active_tab === 'detalles'">
                            <table class="table table-separate  table-head-custom table-checkable">
								<thead  class="bg-white" style="top: 95px;">
									<tr>
										<th style="width: 28%!important;">DESCRIPCION</th>
										<th style="width: 42%!important;">CANTIDAD</th>
									</tr>
								</thead>
							</table>
                            <div class="scrollable-card-perfil-view" data-scroll="true" style="height: 60vh!important; max-height: 60vh!important;">
                                    <table class="table table-separate  table-head-custom table-checkable">
                                    <tbody>	
                                        <template v-if="corte">
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    MONTO INICIAL
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.MONTO_INICIAL) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL VENTAS EN EFECTIVO
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.MONTO_VENTAS_EFECTIVO) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL VENTAS EN TARJETA
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.MONTO_VENTAS_TARJETA) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL VENTAS EN TRANSFERENCIA
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.MONTO_VENTAS_TRANSFERENCIA) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL DE VENTAS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.MONTO_TOTAL_VENTAS) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL DE RETIROS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.TOTAL_RETIROS_CAPTURADOS) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    TOTAL DE GASTOS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                {{ formatear_a_moneda(corte.TOTAL_GASTOS_CAPTURADOS) }}
                                                </td style="width: 15%!important;">
                                            </tr>

                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    FONDO FINAL (SISTEMA)
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.FONDO_FINAL_SISTEMA) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    RECAUDADO EN CAJA - EFECTIVO
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                {{ formatear_a_moneda(corte.TOTAL_EFECTIVO_CAPTURADO) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    RECAUDADO EN CAJA - TRANSFERENCIAS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                {{ formatear_a_moneda(corte.TOTAL_TRANSFERENCIAS_CAPTURADO) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    RECAUDADO EN CAJA - TARJETAS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                {{ formatear_a_moneda(corte.TOTAL_TARJETA_CAPTURADO) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    FONDO FINAL (REAL)
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ formatear_a_moneda(corte.FONDO_FINAL_USUARIO) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    DISCREPANCIA
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                    {{ corte.TIPO_DISCREPANCIA }} por {{ formatear_a_moneda(corte.DISCREPANCIA) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            <tr role="row" class="odd">
                                                <td style="width: 28%!important;">
                                                    PROPINAS
                                                </td>
                                                <td style="width: 42%!important;"> 
                                                {{ formatear_a_moneda(corte.PROPINA) }}
                                                </td style="width: 15%!important;">
                                            </tr>
                                            
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="14" class="text-center pt-20">
                                                    <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                        <!-- Tabla Detalles -->

                        <!-- Tabla Ventas -->
                        <template v-if="active_tab === 'ventas'">
                            <table class="table table-head-custom">
                                <thead>
                                    <tr class="align-middle text-center">
                                        <th class="align-middle">No. TICKET</th>
                                        <th>FECHA</th>
                                        <th>FOLIO</th>
                                        <th>TIPO DE PAGO</th>
                                        <th>DESCUENTO (%)</th>
                                        <th>DESCUENTO ($)</th>
                                        <th class="align-middle align-self-center justify-content-center text-center">TOTAL</th>
                                        <th class = "text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="tickets.length > 0 || Object.keys(tickets).length > 0">
                                        <tr v-for="(ticket, index) in tickets">
                                            <td class="text-center"> {{ ticket.ID }}</td>
                                            <td class="text-center"> {{ ticket.FECHA_CREACION }}</td>
                                            <td class="text-center" v-if="ticket.FOLIO_VOUCHER != null && ticket.FOLIO_VOUCHER !='' ">{{ ticket.FOLIO_VOUCHER }}</td>
                                            <td class="text-center" v-else> No Aplica </td>
                                            <td class="text-center">{{ ticket.TIPO_PAGO }} </td>
                                            <td class="text-center">{{ ticket.PORCENTAJE_DESCUENTO }} </td>
                                            <td class="text-center">{{ ticket.MONTO_DESCUENTO }} </td>
                                            <td class="text-center">{{ ticket.SUBTOTAL }}</td>
                                            <td class="text-center p-1">
                                                <div class="btn-group dropdown">
                                                    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item" @click="ver_detalle_ticket(ticket.PRODUCTOS)">Ver detalles</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="14" class="text-center pt-20">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bd-example-modal-lg" id="vue-modal_detalle_ticket" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-detalles-label">
                    Productos del Ticket						
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body justify-content-center">
                <table class="table table-separate table-head-custom table-checkable" id="datatable-articulos">
                    <thead>
                        <tr>								
                            <th>IMAGEN</th>
                            <th>SKU</th>
                            <th style="min-width: 100px; max-width: 300px;">PRODUCTO</th>
                            <th>PRECIO UNITARIO</th>
                            <th>
                                CANTIDAD
                                <span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: CANTIDAD" data-content="
                                                Representa cuantos artículos de el producto fueron vendidos.<br><br>												
                                            ">
                                            <sup>?</sup>
                                </span>
                            </th>
                            <th>DESCUENTO</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(producto, index) in productos">
                            <tr role="row" class="odd">
                                <td>
                                    <img v-if="producto.IMAGEN" class="symbol-label"  style="max-width: 60px; max-height:60px; background-position-y: -1px; border: 1px solid #EEF1F3;" v-bind:src="ruta_a_imagen(producto.IMAGEN)" alt="photo">
						            <img v-else class="symbol-label" style="max-width: 60px; max-height:60px; background-position-y: -1px; border: 1px solid #EEF1F3;" src="assets/media/clever/no-image.png" alt="photo">
                                </td>
                                <td style="min-width: 100px; max-width: 300px;">{{producto.SKU}}</td>
                                <td>{{producto.NOMBRE_PRODUCTO}}</td>
                                <td>{{formatear_a_moneda(producto.PRECIO_UNITARIO)}}</td>
                                <td>{{producto.CANTIDAD}}</td>
                                <td>
                                    <span class="text-muted">PORCENTUAL: </span>{{producto.PORCENTAJE_DESCUENTO}} <br>
                                    <span class="text-muted">FIJO: </span> {{formatear_a_moneda(producto.MONTO_DESCUENTO)}}
                                </td>
                                <td>{{formatear_a_moneda(producto.PRECIO_TOTAL)}}</td>								
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
                    Cerrar
                </button>
            </div>
        </div>			
    </div>
</div>

<script>
    var global_id_corte = '<?= $_POST['id_corte_caja'] ?? '' ?>';
</script>