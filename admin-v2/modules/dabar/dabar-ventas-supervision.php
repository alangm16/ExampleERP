
<div>
    <!-- INICIA: Subheader de la vista -->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Todos los pedidos</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center">
                    <div class="ml-5" style="width: 245px;">
                        <div class="input-group input-group-sm input-group-solid">
                            <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar pedidos" data-toggle="tooltip" data-placement="top" data-original-title="Buscar pedidos el nombre del cliente, dirección y status." class="form-control">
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

                    <div class="ml-2 btn-group">

                      <button type="button" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i> Filtros
                      </button>

                      <div class="dropdown-menu dropdown-menu-lg p-6" style="min-width:35vw;" @click.stop>
                        <form>
                          <div class="row">
                            <!-- Filtro Status -->
                            <div class="col-12 mb-4">
                              <div class="form-group mb-0">
                                <label for="filtro_status">Status</label>
                                <select id="filtro_status" class="form-control form-control-sm form-control-solid" v-model="filtro_status" @change="on_filtro_change('status', $event)">
                                <option value="">Todos</option>
                                <option v-for="s in status_opciones" :key="s" :value="s">
                                  {{ s }}
                                </option>
                              </select>
                              </div>
                            </div>

                            <!-- Filtro Categoría -->
                            <div class="col-6 mb-4">
                              <div class="form-group mb-0">
                                <label for="filtro_categoria">Tipo de folio</label>
                                <select id="filtro_categoria" class="form-control form-control-sm form-control-solid" v-model="filtro_categoria" @change="on_filtro_change('categoria', $event)">
                                  <option value="">Todos</option>
                                  <option value="CD">CD</option>
                                  <option value="PD">PD</option>
                                  <option value="DA">DA</option>
                                  <option value="NC">NC</option>
                                </select>
                              </div>
                            </div>


                            <!-- Filtro Prioridad -->
                            <div class="col-6 mb-4">
                              <div class="form-group mb-0">
                                <label for="filtro_almacen">Prioridad</label>
                                <select id="filtro_prioridad" class="form-control form-control-sm form-control-solid" v-model="filtro_prioridad" @change="on_filtro_change('prioridad', $event)">
                                  <option value="">Todos</option>
                                  <option value="BAJA">Baja</option>
                                  <option value="ALTA">Alta</option>
                                  <option value="CRITICA">Critica</option>
                                  <option value="EXTREMA">Extrema</option>
                                  <option value="ENVIADO">Enviado</option>
                                </select>
                              </div>
                            </div>

                          </div>
                        </form>
                      </div>
                    </div>
                    <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">Buscar</a>
                </div>
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    <span v-if="es_aproximado">~</span>{{ total_de_resultados }} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">Sin resultados</span>

            </div>
        </div>
    </div>
    <!-- FIN: Subheader de la vista -->
    <!-- INICIA: Cuerpo de la vista -->
    <div class="content d-flex flex-column flex-column-fluid" id="vue-app_ventas_supervisor" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <!-- Tabla -->
                    <div class="card-body table-responsive">
                        <table id="datatable-pedidos" class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th>Anterior folio</th>
                                    <th>Ultimo folio</th>
                                    <th>Cliente</th>
                                    <th>Productos</th>
                                    <th>Ultima modificacion</th>
                                    <th>Fecha de inicio</th>
                                    <th>
                                        <span class="th-with-tooltip">
                                            Horario
                                            <i class="icon icon-help text-primary far fa-question-circle ml-2"
                                              data-container="body"
                                              data-toggle="tooltip"
                                              data-placement="top"
                                              data-html="true"
                                              title="
                                              <strong>Recalculo de prioridad</strong><br>
                                              <strong>08:00</strong> <br> EXTREMA: AM - 3d <br> EXTREMA: PM - 4d<br>
                                              <strong>09:30</strong> <br> ALTA: AM - 1d <br>
                                              <strong>17:30</strong> <br> CRÍTICA: AM - 2d <br> ALTA = PM: - 2d <br>CRÍTICA: PM - 3d  <br>
                                              <strong>No cuentan días no laborales ni festivos</strong>
                                              ">
                                            </i>
                                        </span>
                                    </th>
                                    <th>Prioridad
                                    </th>
                                    <th>Status</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="p in pedidos">
                                    <tr role="row" class="odd">
                                        <td style="max-width: 10%;">{{ p.FOLIO_ANTERIOR || '-' }}</td>
                                        <td style="max-width: 10%; font-weight: 600;">{{ p.ULTIMO_FOLIO || p.FOLIO_MICROSIP }}</td>
                                        <td>{{ p.NOMBRE_CLIENTE }}</td>
                                        <td style="text-align: center;" class="font-weight-bolder">{{ p.PRODUCTOS_TOTAL || 0 }}</td>
                                        <td>{{ formatearFecha(p.FECHA_ACTUALIZACION) }}</td>
                                        <td>{{ p.FECHA }}</td>
                                        <td class="text-center">
                                            <span class="label label-inline font-weight-bold">
                                                {{ p.HORARIO_RECEPCION || '-' }}
                                            </span>
                                        </td>
                                        <td>
                                          <span class="label label-inline"
                                                :class="{
                                                  'label-success': p.PRIORIDAD === 'BAJA' || p.PRIORIDAD === 'BAJO',
                                                  'label-warning': p.PRIORIDAD === 'ALTA' || p.PRIORIDAD === 'ALTO',
                                                  'label-danger': p.PRIORIDAD === 'CRITICA',
                                                  'label-morado': p.PRIORIDAD === 'EXTREMA'
                                                }">
                                            {{ p.PRIORIDAD }}
                                          </span>
                                        </td>
                                        <td>
                                          <span
                                              class="label label-inline font-weight-bold label-status-wrap"
                                              :class="{'label-light-danger': p.STATUS === 'Cancelada' }"
                                          >
                                              {{ p.STATUS }}
                                          </span>
                                        </td>

                                        <!-- Menú de acciones -->
                                    <td>
                                        <div style="position: relative;">

                                            <div class="btn-group dropdown">
                                              <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                              <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                <a class="dropdown-item" @click="ver_detalles(p)">Ver detalles</a>
                                                <a class="dropdown-item" @click="editar(p)">Editar</a>
                                                <!--<div class="dropdown-divider"></div>-->
                                              </div>
                                            </div>
                                        </div>
                                    </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <!-- Paginación / Navegación -->
                        <div v-if="pedidos.length > 0" class="col-12">
                          <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                            <div class="d-flex flex-wrap py-2 mr-3">

                              <!-- Ver N registros -->
                              <div class="ml-2 my-auto">Ver</div>
                              <div class="mr-6 my-auto ml-3">
                                <select
                                  class="form-control form-control-sm form-control-solid mr-3"
                                  v-model.number="cantidad_registros_elegida"
                                  @change="cambiar_cantidad_registros"
                                  data-toggle="tooltip"
                                  data-placement="top"
                                  data-original-title="Selecciona cuántos registros ver por página"
                                >
                                  <option v-for="n in (cantidades_registros && cantidades_registros.length ? cantidades_registros : [10,25,50,100])"
                                          :key="'per-'+n"
                                          :value="n">{{ n }} registros</option>
                                </select>
                              </div>

                              <!-- Ir al primero (solo si conocemos total_de_paginas) -->
                              <a
                                v-if="total_de_paginas"
                                @click="mover_pagina(1)"
                                :class="['btn btn-icon btn-sm btn-light mr-2 my-1', (pagina_actual === 1 ? 'disabled' : '')]"
                                :tabindex="pagina_actual === 1 ? -1 : 0"
                                aria-label="Primera página"
                                :aria-disabled="pagina_actual === 1"
                              >
                                <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                              </a>

                              <!-- Anterior -->
                              <a
                                @click="total_de_paginas ? mover_pagina(pagina_actual - 1) : mover_pagina('prev')"
                                :class="['btn btn-sm btn-light mr-2 my-1', (pagina_actual <= 1 ? 'disabled' : '')]"
                                :tabindex="pagina_actual <= 1 ? -1 : 0"
                                aria-label="Página anterior"
                                :aria-disabled="pagina_actual <= 1"
                              >
                                <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                              </a>

                              <!-- Indicador Página -->
                              <span class="text-muted ml-20 mr-20 mt-3">
                                Página {{ pagina_actual }}
                                <template v-if="total_de_paginas">
                                  de <span v-if="es_aproximado">~</span>{{ total_de_paginas }}
                                </template>
                              </span>

                              <!-- Siguiente -->
                              <a
                                @click="total_de_paginas ? mover_pagina(pagina_actual + 1) : mover_pagina('next')"
                                :class="['btn btn-sm btn-light mr-2 my-1', ((total_de_paginas ? (pagina_actual >= total_de_paginas) : !has_more) ? 'disabled' : '')]"
                                :tabindex="(total_de_paginas ? (pagina_actual >= total_de_paginas) : !has_more) ? -1 : 0"
                                aria-label="Página siguiente"
                                :aria-disabled="total_de_paginas ? (pagina_actual >= total_de_paginas) : !has_more"
                              >
                                Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                              </a>

                              <!-- Ir al último (solo si conocemos total_de_paginas) -->
                              <a
                                v-if="total_de_paginas"
                                @click="mover_pagina(total_de_paginas)"
                                :class="['btn btn-icon btn-sm btn-light mr-2 my-1', (pagina_actual === total_de_paginas ? 'disabled' : '')]"
                                :tabindex="pagina_actual === total_de_paginas ? -1 : 0"
                                aria-label="Última página"
                                :aria-disabled="pagina_actual === total_de_paginas"
                              >
                                <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                              </a>
                            </div>
                          </div>
                        </div>
                        <!-- /Paginación / Navegación -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- CONTENEDOR DEL MODAL DE PEDIDOS (nueva app Vue-modal-detalles) -->
<div class="modal fade" id="vue-modal-detalles" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 1400px;">
        <div class="modal-content" style="border-radius: 10px; overflow: hidden;">
            <div class="modal-header" style="background-color: #e6f0ff; border-bottom: 1px solid #dee2e6; flex-direction: column; align-items: flex-start;">
                <div class="w-100 d-flex justify-content-between align-items-center mb-2">
                    <h5 class="modal-title" style="color: #3F4254; font-weight: 600;">{{ pedido_seleccionado.NOMBRE_CLIENTE }}</h5>
                    <button type="button" class="close" @click="cerrar_modal" aria-label="Cerrar" style="font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <p class="mb-2 text-dark-75" style="font-size: 0.95em;">{{ pedido_seleccionado.CALLE }} {{ pedido_seleccionado.NUM_EXTERIOR }}, {{ pedido_seleccionado.COLONIA }}, {{ pedido_seleccionado.CIUDAD }}, {{ pedido_seleccionado.ESTADO }}, {{ pedido_seleccionado.CODIGO_POSTAL }}</p>
                <!-- badges de encabezado -->
                <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                    <!-- Folio -->
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                        <i class="flaticon2-paper mr-1" style="color:#0046c0;"></i>
                        Folio: <strong class="ml-1">{{ pedido_seleccionado.FOLIO_MICROSIP }}</strong>
                    </span>
                    <!-- Actualizado -->
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                        <i class="flaticon2-calendar-3 mr-1" style="color:#0046c0;"></i>
                        Actualizado: <strong class="ml-1">{{ formatearFecha(pedido_seleccionado.FECHA_ACTUALIZACION) }}</strong>
                    </span>
                    <!-- Prioridad -->
                    <span class="badge d-flex align-items-center px-3 py-2" :style="{'background-color': (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#E7F8ED' : (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#FFF7D9' : (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#FFE5E5' : (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#F4D6FA' : '#E2E8F0', 'color': (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#0F8A2F' : (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#C68A00' : (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#C53030' : (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#8a06ab' : '#4A5568', 'border-radius': '20px', 'font-weight': '500'}">
                        <i class="flaticon-warning-sign mr-1" :style="{'color': (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#0F8A2F' : (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#C68A00' : (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#C53030' : (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#8a06ab' : '#4A5568'}"></i>
                        Prioridad: <strong class="ml-1">{{ pedido_seleccionado.PRIORIDAD }}</strong>
                    </span>
                    <!-- Status -->
                    <span class="badge d-flex align-items-center px-3 py-2"
                          :style="{
                              'background-color': (pedido_seleccionado.CANCELADO === 1) ? '#e23653' : '#3b82f6',
                              'color': '#ffffff',
                              'border-radius': '20px',
                              'font-weight': '500'
                          }">
                        <i class="flaticon2-check-mark mr-1" style="color:#ffffff;"></i>
                        Status: <strong class="ml-1">{{ pedido_seleccionado.STATUS }}</strong>
                    </span>
                    <!-- Datos de envío (solo si hay pedido_web) -->
                    <template v-if="pedido_seleccionado.PEDIDO_WEB">
                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-box-1 mr-1" style="color:#0046c0;"></i>
                            Cajas: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.num_cajas }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-layers mr-1" style="color:#0046c0;"></i>
                            Atados: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.num_atados }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-box mr-1" style="color:#0046c0;"></i>
                            Paquetes: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.num_paquetes }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-chart mr-1" style="color:#0046c0;"></i>
                            Peso: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.peso_kg }}</strong> kg
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-delivery-package mr-1" style="color:#0046c0;"></i>
                            Transporte: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.transporte || '—' }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-shield mr-1" style="color:#0046c0;"></i>
                            Seguro: <strong class="ml-1">{{ (Number(pedido_seleccionado.PEDIDO_WEB.c_seguro) === 1) ? 'Sí' : 'No' }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-checkmark mr-1" style="color:#0046c0;"></i>
                            Flete: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.flete || '—' }}</strong>
                        </span>

                        <span class="badge d-flex align-items-center px-3 py-2"
                              style="background-color:#ffffff; color:#0046c0; border-radius:20px; font-weight:500;">
                            <i class="flaticon2-map mr-1" style="color:#0046c0;"></i>
                            Entrega: <strong class="ml-1">{{ pedido_seleccionado.PEDIDO_WEB.tipo_entrega || '—' }}</strong>
                        </span>
                    </template>
                </div>
            </div>
            <!-- Body contenido principal -->
            <div class="modal-body bg-white p-4" style="max-height: 80vh; overflow-y: auto;">
                <div class="row">
                    <!-- HISTORIAL DEL PEDIDO (timeline con tarjetas estilo referencia) -->
                    <div class="col-12 col-lg-4 pr-lg-3">
                        <h6 class="text-dark fw-bold mb-4">
                            <i class="flaticon2-time text-primary me-2"></i> Historial del Pedido
                        </h6>
                        <div class="timeline-container position-relative ps-4">
                            <div v-for="etapa in historial_timeline" :key="etapa.id" class="timeline-item mb-4">
                                <!-- Punto del timeline usando pointClass -->
                                <div class="timeline-point" :class="etapa.pointClass"></div>
                                <!-- Tarjeta usando cardClass -->
                                <div class="timeline-card p-3 shadow-sm" :class="etapa.cardClass">
                                    <div class="d-flex align-items-center mb-2">
                                        <i :class="etapa.iconClass + ' fs-5'" :style="{ marginRight: '6px', color:etapa.cardClass === 'card-cancel' || etapa.cardClass === 'card-faltante'? '#d32f2f': etapa.cardClass === 'card-nc' ? '#7c3aed': etapa.isCompleted || etapa.isActive? '#0048bc': '#94a3b8'}"></i>
                                        <h6 class="fw-bold mb-0" :style="{ color: etapa.cardClass === 'card-cancel' || etapa.cardClass === 'card-faltante' ? '#d32f2f' : etapa.cardClass === 'card-nc' ? '#7c3aed' : etapa.isCompleted || etapa.isActive ? '#0048bc' : '#64748b'}">{{ etapa.title }}</h6>
                                    </div>
                                    <div class="timeline-info">
                                        <p class="mb-1"><strong>Folio:</strong> {{ etapa.folio }}</p>
                                        <p class="mb-1" v-if="etapa.fecha !== '—'"><strong>Fecha:</strong> {{ etapa.fecha }}</p>
                                        <p class="mb-4 text">{{ etapa.description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Productos -->
                    <div class="col-12 col-lg-3 px-lg-2 d-flex flex-column">
                        <h6 class="text-dark font-weight-bold mb-3">
                            <i class="flaticon2-box-1 mr-2" style="color: #0048bc;"></i>Productos del pedido
                        </h6>
                        <!-- Contenedor-->
                        <div class="pr-1" id="productos-scroll" style="scroll-behavior: smooth;">
                            <div v-for="prod in pedido_seleccionado.PRODUCTOS" :key="prod.ID" class="d-flex justify-content-between align-items-center mb-2 px-3 py-1 bg-white hover-card" style="border-radius: 23px; border: 1px solid #e8edf8;">
                                <div class="d-flex align-items-center">
                                    <div class="symbol mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="flaticon2-open-text-book text-dark" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div>
                                        <span class="text-dark font-weight-600" style="font-size: 0.95rem;">{{ prod.NOMBRE_PRODUCTO }}</span>
                                        <!-- <small class="text-muted d-block" v-if="prod.CODIGO">Código: {{ prod.CODIGO }}</small> -->
                                    </div>
                                </div>
                                <div>
                                    <span class="badge badge-light-primary font-weight-bold px-3 py-2 rounded-pill" style="background-color: #eaf1ff; color: #000000ff !important;">Cant: {{ prod.CANTIDAD_REQUERIDA }}</span>
                                </div>
                            </div>
                            <!-- NOTAS -->
                            <div class="mt-4" id="notas-contenedor">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6 class="font-weight-bold text-dark mb-0">
                                        <i class="flaticon2-notepad mr-2;" style="color: #0048bc;"></i>Notas
                                    </h6>
                                    <button v-if="!editando_notas" @click="activar_edicion_notas()" class="btn btn-sm btn-light-primary font-weight-bold">Editar</button>
                                </div>
                                <div v-if="!editando_notas">
                                    <p class="bg-light p-3 rounded border text-muted mb-0" v-if="pedido_seleccionado.DESCRIPCION && pedido_seleccionado.DESCRIPCION.trim() !== ''">{{ pedido_seleccionado.DESCRIPCION }}</p>
                                    <p class="text-muted mb-0" v-else>No hay notas registradas.</p>
                                </div>
                                <div v-else>
                                    <textarea v-model="descripcion_temporal" class="form-control" rows="4" placeholder="Escribe las notas del pedido..."></textarea>
                                    <div class="d-flex justify-content-end mt-2">
                                        <button @click="cancelar_edicion_notas()" class="btn btn-sm btn-light-primary font-weight-bold mr-2">Cancelar</button>
                                        <button @click="guardar_notas()" class="btn btn-sm btn-primary font-weight-bold">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FOTOS -->
                    <div class="col-12 col-lg-5 pl-lg-3 d-flex flex-column">

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="text-dark font-weight-bold mb-0">
                                <i class="flaticon2-photo-camera mr-2" style="color:#0048bc;"></i>Fotos
                            </h6>
                            <small class="text">
                                {{ (fotos_empacador.length + fotos_chofer.length) }} foto(s)
                            </small>
                        </div>

                        <!-- EMPACADOR -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="font-weight-bold text-dark">Empacador</div>
                                <small class="text" v-if="fotos_empacador.length">{{ fotos_empacador.length }} foto(s)</small>
                            </div>

                            <div v-if="fotos_empacador.length" class="fotos-grid p-2 border rounded bg-light">
                                <button type="button" class="foto-tile" v-for="(f, idx) in fotos_empacador" :key="'e-' + idx" @click="abrir_foto_zoom(f, idx, 'EMPACADOR')" :title="'Empacador #' + (idx + 1)">
                                    <img class="foto-tile__img" :src="foto_src_detalles(f)" @error="on_img_error" alt="">
                                </button>
                            </div>
                            <div v-else class="text bg-light rounded p-3 border">No hay fotos de empacador.</div>
                        </div>

                        <!-- CHOFER -->
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="font-weight-bold text-dark">Chofer</div>
                                <small class="text" v-if="fotos_chofer.length">{{ fotos_chofer.length }} foto(s)</small>
                            </div>

                            <div v-if="fotos_chofer.length" class="fotos-grid p-2 border rounded bg-light flex-grow-1">
                              <button type="button" class="foto-tile" v-for="(f, idx) in fotos_chofer" :key="'c-' + idx" @click="abrir_foto_zoom(f, idx, 'CHOFER')" :title="'Chofer #' + (idx + 1)">
                                  <img class="foto-tile__img" :src="foto_src_detalles(f)" @error="on_img_error" alt="">
                              </button>
                          </div>
                            <div v-else class="text bg-light rounded p-3 border">No hay fotos de chofer.</div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Footer -->
            <div class="modal-footer bg-light border-0 justify-content-end p-3">
                <!-- Texto de actualización -->
                <div v-if="pedido_seleccionado.FECHA_ACTUALIZACION" class="text-muted medium mr-auto d-flex align-items-center">
                    <i class="flaticon2-time text-primary mr-2" style="font-size: 1rem;"></i>
                    <span>Actualizado {{ tiempoDesdeActualizacion }}</span>
                </div>
                <button type="button" class="btn btn-primary font-weight-bold px-4 py-2" @click="cerrar_modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal editar -->



<!-- Modal editar -->
<div class="modal fade" id="vue-modal-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 800px;">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden;">

      <!-- Header -->
      <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; align-items: center;">
        <div>
          <h5 class="modal-title font-weight-bold text-dark mb-1">Productos del pedido - Edición</h5>
          <p class="text-dark-75 font-size-lg mb-0">Cliente: {{ pedido_seleccionado.NOMBRE_CLIENTE }} - Folio: {{ pedido_seleccionado.FOLIO_MICROSIP }}</p>
        </div>
        <button type="button" class="close" @click="cerrar_modal" aria-label="Cerrar" style="font-size: 1.5rem;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
          <div class="d-flex align-items-center gap-8">
            <span class="badge badge-light text-primary font-weight-bold px-3 py-2 rounded-pill d-flex align-items-center">
                <i class="flaticon2-box-1 mr-1 text-primary"></i>
              {{ total_articulos }} artículos
            </span>
            <span class="badge badge-light text-primary font-weight-bold px-3 py-2 rounded-pill d-flex align-items-center">
                <i class="flaticon-app mr-1 text-primary"></i>
                {{ total_piezas }} piezas
            </span>
          </div>
        </div>

        <!-- Listado de productos -->
        <div style="max-height: 55vh; overflow-y: auto; padding-right: 10px;">
          <div v-for="(prod, index) in pedido_seleccionado.PRODUCTOS" :key="prod.ID" class="d-flex justify-content-between align-items-center p-3 mb-2 border rounded-lg shadow-sm" :class="{ 'editing-highlight': prod.editando }" style="border-radius: 10px; background-color: #fff;">
            <!-- Izquierda: info -->
            <div class="flex-grow-1 mr-3">
              <h6 class="text-dark-75 font-weight-bold mb-1">{{ prod.NOMBRE_PRODUCTO }}</h6>
              <small class="text-muted d-block">Disponible: {{ prod.DISPONIBILIDAD || '-' }}</small>
            </div>

            <!-- Derecha: cantidad y acciones -->
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
              <div class="input-group input-group-sm" style="width: 120px;">
                <div class="input-group-prepend">
                  <span class="input-group-text" style="background-color: #f3f6f9; border-color: #e4e6ef;">Cant</span>
                </div>
                <input type="number" min="0" class="form-control form-control-sm text-center" v-model.number="prod.NUEVA_CANTIDAD" :disabled="es_solo_lectura || !prod.editando" @keyup.enter="confirmar_edicion(index)" @change="marcar_cambio_pendiente(index)">
              </div>

              <!-- Botones -->
              <template v-if="!es_solo_lectura">
                <!-- Botón editar -->
                <button v-if="!prod.editando" class="btn btn-icon btn-sm btn-light-primary" @click="toggle_edicion_fila(index)" data-toggle="tooltip" title="Editar cantidad">
                  <i class="flaticon2-pen"></i>
                </button>

                <!-- Botón confirmar -->
                <button v-else class="btn btn-icon btn-sm btn-light-success" @click="confirmar_edicion(index)" data-toggle="tooltip" title="Confirmar cantidad">
                  <i class="flaticon2-check-mark"></i>
                </button>

                <!-- Botón eliminar -->
                <button class="btn btn-icon btn-sm btn-light-danger" @click="eliminar_producto(index)" data-toggle="tooltip" title="Eliminar producto">
                  <i class="flaticon2-trash"></i>
                </button>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light border-0 justify-content-end p-3">
        <span v-if="!es_solo_lectura && cambios.length === 0" class="text font-size-sm">No hay cambios pendientes</span>
        <button type="button" class="btn btn-light-primary mr-2" @click="cerrar_modal">
          Cerrar
        </button>

        <button type="button" class="btn btn-primary mr-2" @click="guardar_cambios"
                v-if="!es_solo_lectura" :disabled="cambios.length === 0">
          Guardar cambios
        </button>

      </div>

    </div>
  </div>
</div>

<style>

/** Imagenes en el moal */
.fotos-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    overflow-y: auto;
    max-height: 60vh;
}

@media (max-width: 992px) {
    .fotos-grid {
        grid-template-columns: repeat(4, 1fr);
        max-height: 42vh;
    }
}

@media (max-width: 576px) {
    .fotos-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.foto-tile {
    border: 1px solid #dbe4f3;
    background: #ffffff;
    padding: 0;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    position: relative;
    aspect-ratio: 1 / 1;
    transition: transform 140ms ease, box-shadow 140ms ease;
}

.foto-tile:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 18px rgba(0,0,0,0.08);
}

.foto-tile:active {
    transform: scale(0.98);
}

.foto-tile__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* ZOOM */
.swal2-popup.swal-foto {
    width: min(88vw, 900px) !important;
    height: min(78vh, 650px) !important;
    padding: 12px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
}

.swal2-popup.swal-foto .swal2-title {
    margin: 0 !important;
    padding: 6px 36px 10px 36px !important;
}

.swal2-popup.swal-foto .swal2-content,
.swal2-popup.swal-foto .swal2-html-container {
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    max-height: none !important;
    height: auto !important;
    flex: 1 1 auto !important;
    min-height: 0 !important;
    display: flex !important;
}

.swal-foto__stage {
    flex: 1 1 auto;
    width: 100%;
    min-height: 0;
    background: #0b1220;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.swal-foto__img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transform-origin: center center;
    cursor: grab;
    user-select: none;
    -webkit-user-drag: none;
    touch-action: none;
    transition: transform 120ms ease;
}


.th-with-tooltip {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}
.label-status-wrap {
    white-space: normal;
    line-height: 1.2;
    padding: 0.4rem 0.6rem;
    text-align: center;
    max-width: 100%;
    height: auto;
}
.label-morado {
    background-color: #AF08D8 !important;
    color: #ffffff !important;
    border-color: #8a06ab !important; /* un poco más oscuro */
}

/* Hover igual que las otras etiquetas */
.label-morado:hover {
    background-color: #8a06ab !important;
    color: #ffffff !important;
}
.editing-highlight {
  border: 1px solid #3699FF !important;
  box-shadow: 0 0 0 2px rgba(54, 153, 255, 0.2);
}
.hover-card {
  transition: all 0.2s ease-in-out;
}
.hover-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* Scroll suave y estilizado */
#productos-scroll::-webkit-scrollbar {
  width: 8px;
}
#productos-scroll::-webkit-scrollbar-thumb {
  background-color: #cfd8e3;
  border-radius: 10px;
}
#productos-scroll::-webkit-scrollbar-thumb:hover {
  background-color: #b5c3d4;
}

/* ===== TIMELINE GENERAL ===== */
.timeline-container::before {
  content: "";
  position: absolute;
  left: 18px;
  top: 0;
  width: 3px;
  height: 100%;
  background-color: #e6f0ff; /* línea de conexión */
  border-radius: 3px;
}

.timeline-item {
  position: relative;
  padding-left: 1.5rem;
}

/* ===== PUNTOS ===== */
.timeline-point {
  position: absolute;
  left: 11px;
  top: 18px;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  border: 3px solid #fff;
  z-index: 2;
  transition: all 0.3s ease;
  box-shadow: 0 0 0 2px rgba(0, 72, 188, 0.25);
}

/* COLORES DE LOS PUNTOS */
.point-completed {
  background-color: #0048bc;
  box-shadow: 0 0 0 3px rgba(0, 72, 188, 0.35);
}
.point-active {
  background-color: #0048bc;
  animation: pulse-blue 1.5s infinite;
}
.point-pending {
  background-color: #cbd5e1;
}
.point-nc {
  background-color: #7c3aed;
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.3);
}
.point-cancel {
  background-color: #d32f2f;
  box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.3);
}
.point-faltante {
  background-color: #d32f2f;
  box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.3);
}

/* Animación sutil para punto activo */
@keyframes pulse-blue {
  0% { box-shadow: 0 0 0 0 rgba(0, 72, 188, 0.4); }
  70% { box-shadow: 0 0 0 6px rgba(0, 72, 188, 0); }
  100% { box-shadow: 0 0 0 0 rgba(0, 72, 188, 0); }
}

/* ===== TARJETAS ===== */
.timeline-card {
  border-radius: 10px;
  background: #fff;
  border: 1px solid #e5e9f2;
  transition: all 0.25s ease;
}

.timeline-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* ESTADOS DE LAS TARJETAS */
.card-completed {
  border-color: #0048bc !important;
  background-color: #e6f0ff !important;
}

.card-active {
  border-color: #0048bc !important;
  background-color: #e6f0ff !important;
  animation: glowActive 1.6s infinite ease-in-out;
  transform: scale(1.02);
}

.card-pending {
  border-color: #e5e9f2 !important;
  background-color: #ffffff !important;
}

.card-nc {
  border-color: #7c3aed !important;
  background-color: #f3e8ff !important;
}

.card-cancel {
  border-color: #d32f2f !important;
  background-color: #fef2f2 !important;
}

.card-faltante {
  border-color: #d32f2f !important;
  background-color: #fef2f2 !important;
}

/* ===== TEXTO DE INFO ===== */
.timeline-info p {
  font-size: 0.9rem;
  margin-bottom: 0.3rem;
}

</style>