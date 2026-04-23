<?php
// Vista para búsqueda de reservaciones en recepción
?>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<style>
[v-cloak] { display: none !important; }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <!-- INICIA: Subheader de la vista -->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!-- Título -->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    <i class="fas fa-search mr-2"></i>
                    Reservaciones
                </h5>
                
                <!-- Separador -->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                
                <!-- Campo de búsqueda principal -->
                <div class="d-flex align-items-center">
                    <div class="input-group input-group-sm" style="width: 300px;">
                        <input 
                            v-model="termino_busqueda" 
                            @keyup.enter="buscarReservaciones()"
                            type="text" 
                            class="form-control" 
                            placeholder="Folio o nombre del cliente..."
                            autofocus
                        >
                        <div class="input-group-append">
                            <button @click="buscarReservaciones()" class="btn btn-primary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Filtros de tipo de reservación -->
                <div class="d-flex align-items-center ml-3" style="min-width: 180px;">
                    <div class="form-group mb-0 w-100">
                        <select 
                            v-model="filtro_actual" 
                            @change="cambiarFiltro(filtro_actual)"
                            class="form-control form-control-sm form-control-solid"
                            style="min-width: 160px;"
                        >
                            <option value="todas">Todas las reservaciones</option>
                            <option value="futuras">Solo futuras</option>
                            <option value="pasadas">Solo pasadas</option>
                        </select>
                    </div>
                </div>
                
                <!-- Información de resultados -->
                <span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">
                    {{total_resultados}} resultados
                    <button @click="limpiarBusqueda()" 
                            class="btn btn-link btn-xs p-0 ml-2" 
                            style="color: #0048bc; vertical-align: middle; font-size: 1.1rem; line-height: 1; margin-bottom: 2px;"
                            title="Limpiar búsqueda">
                        <i class="fas fa-times text-primary"></i>
                    </button>
                </span>
            </div>
            
            <!-- Botón de descarga CSV a la derecha -->
            <div class="d-flex align-items-center ml-auto">
                <button @click="descargarCSV()" class="btn btn-light btn-sm ml-2" title="Descargar CSV">
                    <i class="fas fa-download"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- FIN: Subheader de la vista -->

    <!-- INICIA: Cuerpo de la vista -->
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            


            <!-- INICIA: Resultados de búsqueda -->
            <div class="card card-custom" v-if="mostrar_resultados">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-2"></i>
                        Resultados de Búsqueda
                    </h3>
                    <div class="card-toolbar">
                        <span class="badge badge-primary badge-pill">
                            {{reservaciones.length}} reservación(es) encontrada(s)
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Tabla de resultados -->
                    <div class="table-responsive">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-busqueda-recepcion">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Cliente</th>
                                    <th>Fecha y Hora</th>
                                    <th>Zona</th>
                                    <th>Estado</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="reserva in reservaciones" :key="reserva.ID" class="reserva-row">
                                    <td>
                                        <span class="font-weight-boldest text-primary">{{reserva.ID}}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="font-weight-bold">{{reserva.NOMBRE}}</span>
                                            <br>
                                            <small class="text-muted">{{reserva.EMAIL}}</small>
                                            <br>
                                            <small class="text-muted">{{reserva.WHATSAPP}}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="font-weight-bold">{{formatearFecha(reserva.FECHA)}}</span>
                                            <br>
                                            <span class="text-muted">{{reserva.HORA_ENTRADA}} - {{reserva.HORA_SALIDA}}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary badge-pill">{{reserva.ZONA}}</span>
                                    </td>
                                    <td>
                                        <span :class="getEstadoClass(reserva.STATUS)" class="badge badge-pill">
                                            {{getEstadoTexto(reserva.STATUS)}}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="font-weight-boldest text-primary">${{formatearMoneda(reserva.TOTAL)}}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button 
                                                @click="verDetalles(reserva.ID)" 
                                                class="btn btn-sm btn-light-primary" 
                                                data-toggle="tooltip" 
                                                data-placement="top" 
                                                title="Ver detalles"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mensaje cuando no hay resultados -->
                    <div v-if="reservaciones.length === 0" class="text-center py-8">
                        <i class="fas fa-search fa-3x text-muted mb-4"></i>
                        <h4 class="text-muted">No se encontraron reservaciones</h4>
                        <p class="text-muted">Intenta con otros términos de búsqueda o ajusta los filtros</p>
                    </div>
                </div>
            </div>
            <!-- FIN: Resultados de búsqueda -->

            <!-- INICIA: Mensaje de bienvenida -->
            <div class="card card-custom" v-if="!mostrar_resultados">
                <div class="card-body text-center py-12">
                    <i class="fas fa-search fa-4x text-primary mb-6"></i>
                    <h2 class="text-dark font-weight-bold mb-4">Búsqueda de Reservaciones</h2>
                    <p class="text-muted font-size-lg mb-6">
                        Utiliza el campo de búsqueda en la parte superior para encontrar reservaciones por folio o nombre del cliente
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-primary">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Consejo:</strong> Puedes buscar por número de folio (ID) o nombre completo del cliente. 
                                Usa los filtros para ver solo reservaciones futuras o pasadas.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN: Mensaje de bienvenida -->

        </div>
    </div>
    <!-- FIN: Cuerpo de la vista -->

    <!-- Modal de Detalles de Reservación -->
    <div class="modal fade" id="modal-detalles-reserva" tabindex="-1" role="dialog" aria-labelledby="modalDetallesReservaLabel" aria-hidden="true" v-cloak>
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title font-weight-bold" id="modalDetallesReservaLabel">Detalles de la Reservación</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" v-if="reserva_detalle">
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Folio:</span> {{reserva_detalle.ID}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Cliente:</span> {{reserva_detalle.NOMBRE}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Email:</span> {{reserva_detalle.EMAIL}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">WhatsApp:</span> {{reserva_detalle.WHATSAPP}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Fecha:</span> {{formatearFecha(reserva_detalle.FECHA)}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Hora:</span> {{reserva_detalle.HORA_ENTRADA}} - {{reserva_detalle.HORA_SALIDA}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Zona:</span> {{reserva_detalle.ZONA}}
            </div>
            <div class="mb-3" v-if="reserva_detalle.ZONA == 'driving zone' && reserva_detalle.BAHIAS">
              <span class="font-weight-bold text-dark">Bahías Asignadas:</span>
              <div class="mt-2">
                <div v-for="bahia in parsearBahias(reserva_detalle.BAHIAS)" :key="bahia.ID" class="d-inline-block mr-2 mb-2">
                  <span class="badge badge-info badge-pill">
                    <i class="fas fa-golf-ball mr-1"></i>
                    {{bahia.NOMBRE}}
                  </span>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Estado:</span> {{getEstadoTexto(reserva_detalle.STATUS)}}
            </div>
            <div class="mb-3">
              <span class="font-weight-bold text-dark">Total:</span> ${{formatearMoneda(reserva_detalle.TOTAL)}}
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
</div>

<!-- Scripts necesarios -->
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script> 