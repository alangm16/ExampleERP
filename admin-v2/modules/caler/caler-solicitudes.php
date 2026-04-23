<style>
.swal2-btn-secondary-custom {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: #fff !important;
    padding: 0.375rem 0.75rem !important;
    font-size: 0.875rem !important;
    line-height: 1.5 !important;
    border-radius: 0.25rem !important;
    border: 1px solid transparent !important;
    font-weight: 400 !important;
    text-align: center !important;
    vertical-align: middle !important;
    cursor: pointer !important;
    user-select: none !important;
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
}

.swal2-btn-secondary-custom:hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
    color: #fff !important;
}

.swal2-btn-secondary-custom:focus,
.swal2-btn-secondary-custom:active {
    background-color: #545b62 !important;
    border-color: #4e555b !important;
    box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.5) !important;
}

.mi-boton-cerrar-custom,
button.mi-boton-cerrar-custom,
.swal2-popup .mi-boton-cerrar-custom,
.swal2-popup button.mi-boton-cerrar-custom,
.swal2-container .swal2-popup .mi-boton-cerrar-custom {
    background-color: #d4dff1 !important;
    background: #d4dff1 !important;
    border-color: #d4dff1 !important;
    color: #333 !important;
    padding: 0.5rem 1rem !important;
    font-size: 1rem !important;
    line-height: 1.5 !important;
    border-radius: 0.375rem !important;
    border: 1px solid #d4dff1 !important;
    font-weight: 400 !important;
    text-align: center !important;
    vertical-align: middle !important;
    cursor: pointer !important;
    user-select: none !important;
    transition: all 0.15s ease-in-out !important;
    box-shadow: none !important;
    background-image: none !important;
    min-width: 120px !important;
}

.mi-boton-cerrar-custom:hover,
button.mi-boton-cerrar-custom:hover,
.swal2-popup .mi-boton-cerrar-custom:hover,
.swal2-popup button.mi-boton-cerrar-custom:hover,
.swal2-container .swal2-popup .mi-boton-cerrar-custom:hover {
    background-color: #316bc8 !important;
    background: #316bc8 !important;
    border-color: #316bc8 !important;
    color: #fff !important;
    box-shadow: none !important;
}

.mi-boton-cerrar-custom:focus,
.mi-boton-cerrar-custom:active,
button.mi-boton-cerrar-custom:focus,
button.mi-boton-cerrar-custom:active,
.swal2-popup .mi-boton-cerrar-custom:focus,
.swal2-popup .mi-boton-cerrar-custom:active,
.swal2-popup button.mi-boton-cerrar-custom:focus,
.swal2-popup button.mi-boton-cerrar-custom:active,
.swal2-container .swal2-popup .mi-boton-cerrar-custom:focus,
.swal2-container .swal2-popup .mi-boton-cerrar-custom:active {
    background-color: #316bc8 !important;
    background: #316bc8 !important;
    border-color: #316bc8 !important;
    color: #fff !important;
    box-shadow: 0 0 0 0.2rem rgba(49, 107, 200, 0.5) !important;
    outline: none !important;
}

/* Estilos para el botón Enviar Cotización del modal individual */
.btn-enviar-cotizacion-custom,
button.btn-enviar-cotizacion-custom {
    background-color: #d4e4ff !important;
    background: #d4e4ff !important;
    border-color: #d4e4ff !important;
    color: #0456cc !important;
    padding: 0.5rem 1rem !important;
    font-size: 1rem !important;
    line-height: 1.5 !important;
    border-radius: 0.375rem !important;
    border: 1px solid #d4e4ff !important;
    font-weight: 400 !important;
    text-align: center !important;
    vertical-align: middle !important;
    cursor: pointer !important;
    user-select: none !important;
    transition: all 0.15s ease-in-out !important;
    box-shadow: none !important;
    background-image: none !important;
    min-width: 180px !important;
    outline: none !important;
}

.btn-enviar-cotizacion-custom:hover,
button.btn-enviar-cotizacion-custom:hover {
    background-color: #0456cc !important;
    background: #0456cc !important;
    border-color: #0456cc !important;
    border: 1px solid #0456cc !important;
    color: #fff !important;
    box-shadow: none !important;
    outline: none !important;
}

.btn-enviar-cotizacion-custom:focus,
.btn-enviar-cotizacion-custom:active,
button.btn-enviar-cotizacion-custom:focus,
button.btn-enviar-cotizacion-custom:active {
    background-color: #0456cc !important;
    background: #0456cc !important;
    border-color: #0456cc !important;
    border: 1px solid #0456cc !important;
    color: #fff !important;
    box-shadow: none !important;
    outline: none !important;
}

.swal2-cotizacion-modal-large .swal2-actions .swal2-confirm:not(.mi-boton-cerrar-custom) {
    opacity: 0 !important;
    transition: opacity 0.1s !important;
}

.swal2-cotizacion-modal-large .swal2-actions .swal2-confirm.mi-boton-cerrar-custom {
    opacity: 1 !important;
}

@media (max-width: 768px) {
    .swal2-cotizacion-modal-large {
        width: 98% !important;
        max-width: 98% !important;
    }
    
    .swal2-cotizacion-modal-large table {
        font-size: 0.8rem;
    }
    
    .swal2-cotizacion-modal-large table th,
    .swal2-cotizacion-modal-large table td {
        padding: 6px 8px;
    }
}

.swal2-popup .swal2-header .swal2-title.swal2-title-white,
.swal2-popup .swal2-title.swal2-title-white,
.swal2-title-white {
    background-color: #ffffff !important;
    color: #000000 !important;
    padding: 15px 20px 10px 20px !important;
    margin: -20px -20px 0px -20px !important;
    border-bottom: none !important;
    border: none !important;
    font-weight: normal !important;
    font-size: 1.25rem !important;
    text-align: left !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.swal2-title-white::after,
.swal2-title-white::before,
.swal2-popup .swal2-title::after,
.swal2-popup .swal2-title::before,
.swal2-popup .swal2-header .swal2-title::after,
.swal2-popup .swal2-header .swal2-title::before {
    display: none !important;
    content: none !important;
    border: none !important;
    background: none !important;
    height: 0 !important;
    width: 0 !important;
}

.swal2-popup .swal2-header {
    background-color: #ffffff !important;
    padding: 0 !important;
    border-bottom: 1px solid #dee2e6 !important;
    border-top: none !important;
    border-left: none !important;
    border-right: none !important;
    width: 100% !important;
    position: relative !important;
}

.swal2-popup .swal2-header::after,
.swal2-popup .swal2-header::before,
.swal2-popup .swal2-title::after,
.swal2-popup .swal2-title::before {
    display: none !important;
    content: none !important;
}

.swal2-popup .swal2-content,
.swal2-popup .swal2-html-container {
    border-top: none !important;
    border-bottom: none !important;
}

.swal2-popup .swal2-title::after {
    display: none !important;
}
.btn-paginacion {
        border: none;
        background-color: transparent;
        color: #7a869a;
        padding: 5px 10px;
        margin: 0 2px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 14px;
        transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-paginacion:hover:not(.active):not(.disabled) {
        background-color: #e9eef5;
        color: #004ecc;
    }

    .btn-paginacion.active {
        background-color: #004ecc;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 78, 204, 0.35);
    }

    .btn-paginacion.btn-texto {
        background-color: #f1f3f5;
        color: #8a94a6;
        padding: 5px 15px;
    }

    .btn-paginacion.btn-texto:hover:not(.disabled) {
        background-color: #dde3ea;
        color: #004ecc;
    }

    .btn-paginacion.disabled,
    .btn-paginacion:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-paginacion.disabled:hover,
    .btn-paginacion:disabled:hover {
        background-color: inherit;
        color: inherit;
    }

    .btn-paginacion.active {
        animation: pop 0.15s ease-in-out;
    }

    @keyframes pop {
        0% { transform: scale(0.95); }
        100% { transform: scale(1); }
    }

    .text-muted.small {
        font-size: 0.9rem;
        font-weight: 400;
    }
</style>

<!-- INICIA: Subheader de la vista -->
<section class="subheader subheader-solid" id="caler-cotizaciones-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap mr-10">
            <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Cotizaciones</h3>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
        </div>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between" style="gap: 1rem;">
            <!-- Filtros -->
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <div class="input-group input-group-md" style="width: 380px;">
                    <input v-model="filtroBusqueda" type="text" class="form-control form-control-md"
                        placeholder="Buscar por ID, clave o curso...">
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="la la-search"></i></span>
                    </div>
                </div>
                <select v-model="filtroEstatus" class="form-control form-control-md" style="max-width: 200px;">
                    <option value="">Todos los status</option>
                    <option value="Solicitada">Solicitada</option>
                    <option value="Trabajando">Trabajando</option>
                    <option value="Enviada">Enviada</option>
                    <option value="Aprobada">Aprobada</option>
                    <option value="Rechazada">Rechazada</option>
                </select>
                <select v-model="filtroModalidad" class="form-control form-control-md" style="max-width: 180px;">
                    <option value="">Todas las modalidades</option>
                    <option value="Presencial">Presencial</option>
                    <option value="Virtual">Virtual</option>
                </select>
                <span class="text-muted" style="white-space: nowrap;">{{ totalResultados }} resultados</span>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<section class="content d-flex flex-column flex-column-fluid" id="caler-cotizaciones-app"
    style="padding: 0px; position: relative;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>CLAVE</th>
                                <th>CURSO</th>
                                <th>RESPONSABLE</th>
                                <th>PARTICIPANTES</th>
                                <th>TOTAL</th>
                                <th>MODALIDAD</th>
                                <th>TIPO PERSONA</th>
                                <th>STATUS</th>
                                <th>FECHA CREACIÓN</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="cotizacion in cotizaciones">
                                <tr>
                                    <td>{{ cotizacion.ID }}</td>
                                    <td>
                                        <span v-if="cotizacion.CLAVE" class="badge badge-light-primary">
                                            {{ cotizacion.CLAVE }}
                                        </span>
                                        <span v-else class="text-muted">Sin clave</span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ cotizacion.NOMBRE_CURSO || 'Curso no disponible' }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ cotizacion.NOMBRE_LEAD || 'Sin asignar' }}</div>
                                    </td>
                                    <td>{{ resumenParticipantes(cotizacion) }}</td>
                                    <td class="font-weight-bold">${{ cotizacion.TOTAL }}</td>
                                    <td>
                                        <span class="badge" :class="cotizacion.MODALIDAD === 'Presencial' ? 'badge-info' : 'badge-success'">
                                            {{ cotizacion.MODALIDAD }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ cotizacion.TIPO_CLIENTE || 'No especificado' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge font-weight-bold" :class="obtenerClaseEstatus(cotizacion.ESTATUS)">
                                            {{ cotizacion.ESTATUS }}
                                        </span>
                                    </td>
                                    <td>{{ formatearFecha(cotizacion.FECHA_CREACION) }}</td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button"
                                                class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="#" @click.prevent="verDetalle(cotizacion)" class="dropdown-item">Ver detalles</a>
                                                <a href="#" @click.prevent="abrirCambiarEstado(cotizacion)" class="dropdown-item">Cambiar estado</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-3">
                        <div class="text-muted small">
                            Mostrando {{ rangoMostrado.inicio }} a {{ rangoMostrado.fin }} de {{ total_registros }} registros
                        </div>

                        <div class="d-flex align-items-center">
                            <button @click="paginaAnterior()" :disabled="pagina_actual === 1" class="btn-paginacion btn-texto" :class="{'disabled': pagina_actual === 1}">
                                Anterior
                            </button>

                            <template v-for="(pagina, index) in paginasVisibles">
                                <button v-if="pagina !== '...'" :key="'p-' + index" @click="cambiarPagina(pagina)" class="btn-paginacion" :class="{'active': pagina === pagina_actual}">
                                    {{ pagina }}
                                </button>
                                
                                <span v-else :key="'s-' + index" class="px-2" style="color: #7a869a; cursor: default; user-select: none;">
                                    ...
                                </span>
                            </template>

                            <button @click="paginaSiguiente()" :disabled="pagina_actual === total_paginas" class="btn-paginacion btn-texto" :class="{'disabled': pagina_actual === total_paginas}">
                                Siguiente
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- FIN: Cuerpo de la vista -->
 
<!-- MODAL PARA CAMBIAR ESTADO -->
    <div class="modal fade" id="modalCambiarEstado" tabindex="-1" role="dialog" aria-labelledby="modalCambioEstadoLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cambiar estado</h5>
        <button type="button" class="close" @click="cerrarCambiarEstado"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" v-if="cotizacionParaEstado">
        <div class="mb-3">Estado actual: <strong>{{ cotizacionParaEstado.ESTATUS }}</strong></div>
        <div class="form-group">
          <label>Selecciona el nuevo estado:</label>
          <select v-model="nuevoEstado" class="form-control">
            <option v-for="status in opcionesCambioEstado" :key="status" :value="status" v-if="status !== cotizacionParaEstado.ESTATUS">{{ status }}</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="confirmarCambioEstado" :disabled="!nuevoEstado">Actualizar estado</button>
        <button class="btn btn-outline-secondary" @click="cerrarCambiarEstado">Cancelar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: Comparativa para cotización individual -->
<div class="modal fade" id="modalCotizacionDetalle" tabindex="-1" role="dialog" aria-labelledby="modalDetalleCotLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <!-- Header -->
      <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #dee2e6;">
        <h5 class="modal-title text-dark">Detalle de cotización</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar" @click="cerrarDetalle" style="color: #333333;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- BODY -->
      <div class="modal-body">
        <div v-if="cotizacionDetalle" class="container-fluid">
          
          <!-- Información del Solicitante -->
          <div class="text-primary mb-3" style="solid #e3e6e8;">
          <div style="font-size:1.08em; margin-bottom:8px;">
            <i></i>Información del solicitante:
          </div>
          <table class="table table-sm mb-0" style="width:100%;">
            <thead>
              <tr>
                <th style="width:43%; padding-left:32px;">Concepto</th>
                <th style="width:57%; padding-right:32px;" class="text-right">Detalle</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="align-middle">Nombre:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.NOMBRE_LEAD }}</td>
              </tr>
              <tr>
                <td class="align-middle">Email:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.EMAIL_LEAD }}</td>
              </tr>
              <tr>
                <td class="align-middle">Teléfono:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.TELEFONO_LEAD }}</td>
              </tr>
            </tbody>
          </table>
        </div>
              
          <div style="solid #e3e6e8; font-size:1.08em; margin-bottom:8px;">
            <i></i>Información de cotización:
          </div>
            <!-- Descripción del Curso -->
          <div class="mb-3 p-2 rounded" style="solid #e3e6e8; font-size:1.05em;">
            <span style="font-weight:normal;">Nombre del curso:</span>
            <span style="font-weight:normal;">{{ cotizacionDetalle.NOMBRE_CURSO || 'Curso no disponible' }}</span>
          </div>
          <!-- Tabla alineada -->
           <div class="mb-3 p-2 rounded" style="solid #e3e6e8;">
          
          <table class="table table-sm mb-0" style="width:100%;">
            <thead>
              <tr>
                <th style="width:43%; padding-left:32px;">Concepto</th>
                <th style="width:57%; padding-right:32px;" class="text-right">Detalle</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="align-middle">ID:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.ID }}</td>
              </tr>
              <tr>
                <td class="align-middle">Clave:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.CLAVE || 'Sin clave' }}</td>
              </tr>
              <tr>
                <td class="align-middle">Tipo de cliente:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.TIPO_CLIENTE }}</td>
              </tr>
              <tr>
                <td class="align-middle">Tipo de cotización:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.TIPO_COTIZACION }}</td>
              </tr>
              <tr>
                <td class="align-middle">Fecha creación:</td>
                <td class="align-middle text-right">{{ formatearFecha(cotizacionDetalle.FECHA_CREACION) }}</td>
              </tr>
              <tr>
                <td class="align-middle">Participantes:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.CANTIDAD_PARTICIPANTES }}</td>
              </tr>
              <tr>
                <td class="align-middle">Modalidad:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.MODALIDAD }}</td>
              </tr>
              <tr>
                <td class="align-middle">Estatus:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.ESTATUS }}</td>
              </tr>
              <tr>
                <td class="align-middle">Pago anticipado:</td>
                <td class="align-middle text-right">{{ cotizacionDetalle.PAGO_ANTICIPADO }}</td>
              </tr>
              <tr>
                <td class="align-middle">Subtotal:</td>
                <td class="align-middle text-right">${{ cotizacionDetalle.SUBTOTAL }}</td>
              </tr>
              <tr>
                <td class="align-middle">Descuento:</td>
                <td class="align-middle text-right text-danger">
                  <span v-if="cotizacionDetalle.DESCUENTO > 0">-${{ cotizacionDetalle.DESCUENTO }}</span>
                  <span v-else>${{ cotizacionDetalle.DESCUENTO }}</span>
                </td>
              </tr>
              <tr style="border-top:2px solid #e3e6e8;">
                <td>Total:</td>
                <td class="align-middle text-right" style="font-size:1.15em; color:#0456cc">
                  ${{ cotizacionDetalle.TOTAL }}
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>
        <div v-else class="text-center">
          <span class="text-muted">Cargando detalle...</span>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-enviar-cotizacion-custom" @click="enviarCorreoCotizacion(cotizacionDetalle)">
          <i class="fas fa-paper-plane mr-2"></i>
          Enviar Cotización
        </button>
        <button type="button" class="btn btn-light-primary" @click="cerrarDetalle" data-dismiss="modal">
          <i class="fas fa-times mr-2"></i>
          Cerrar
        </button>
      </div>
    </div>
  </div>
</div>

</section>