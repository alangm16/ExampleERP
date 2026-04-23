<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Entrada de requisiciones</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="buscar()"
                            placeholder="Buscar requisiciones">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="ml-2 btn-group">
                    <button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i>
                        Filtros
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
                        <form class="px-8 py-8">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha desde</label>
                                        <input type="date" v-model="fecha_desde"
                                            class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha hasta</label>
                                        <input type="date" v-model="fecha_hasta"
                                            class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Proveedor</label>
                                        <select v-model="filtro_proveedor"
                                            class="form-control form-control-sm form-control-solid">
                                            <option value="">Todos</option>
                                            <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                                                {{proveedor.NOMBRE}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3"
                    @click="buscar()">Buscar</a>
            </div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}}
                resultados</span>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->
 <!-- empieza lo de entrada parcial tabs-->
<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid"
    style="padding: 0px; position: relative; top: 5px;">

    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">

                <!-- NAV TABS -->
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab_requisiciones" role="tab">
                            Requisiciones Completas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab_parciales" role="tab">
                            Entregas Parciales/Desglozadas
                        </a>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- TAB 1: REQUISICIONES PRINCIPALES -->
                    <div class="tab-pane fade show active" id="tab_requisiciones" role="tabpanel">
                        <div class="card-body table-responsive">

                            <table id="datatable-requisiciones"
                                class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Folio</th>
                                        <th>Fecha</th>
                                        <th>Solicitante</th>
                                        <th>Proveedor</th>
                                        <th>Departamento</th>
                                        <th>Estado</th>
                                        <th class="text-center" style="width: 170px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="r in requisiciones_principales">
                                        <tr>
                                            <td>{{r.ID_REQUISICION}}</td>
                                            <td>{{r.FOLIO}}</td>
                                            <td>{{r.Fecha}}</td>
                                            <td>{{r.SOLICITANTE}}</td>
                                            <td>{{r.PROVEEDOR}}</td>
                                            <td>{{r.DEPARTAMENTO}}</td>

                                            <!-- ESTADO PRINCIPAL -->
                                            <td>
                                                <span v-if="r.ESTADO=='revisada'" class="label label-lg label-light-warning label-inline">
                                                    Revisada
                                                </span>

                                                <span v-else-if="r.ESTADO=='aprobada'" class="label label-lg label-light-success label-inline">
                                                    Aprobada
                                                </span>

                                                <span v-else-if="r.ESTADO=='entrega_parcial'" class="label label-lg label-light-info label-inline">
                                                    Entrega parcial
                                                </span>

                                                <span v-else class="label label-lg label-light-info label-inline">
                                                    Recibida
                                                </span>
                                            </td>

                                            <!-- ACCIONES -->
                                            <td class="text-center">
                                                <div class="dropdown dropdown-inline">
                                                    <button class="btn btn-sm btn-light-primary font-weight-bold dropdown-toggle"
                                                        type="button" data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        Opciones
                                                    </button>

                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right dropdown-animado"
                                                        style="min-width: 14rem;">
                                                        <a class="dropdown-item" @click="abrir_modal_ver_requisicion(r)">
                                                            Ver Entrada
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                    </template>
                                </tbody>
                            </table>

                        </div>
                    </div>

                    <!-- TAB 2: PARCIALIDADES N -->
                    <div class="tab-pane fade" id="tab_parciales" role="tabpanel">
                        <div class="card-body table-responsive">

                            <table id="datatable-parciales"
                                class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Folio</th>
                                        <th>Fecha</th>
                                        <th>Solicitante</th>
                                        <th>Proveedor</th>
                                        <th>Departamento</th>
                                        <th>Estado</th>
                                        <th class="text-center" style="width: 170px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="p in parciales_n">
                                        <tr>
                                            <td>{{p.ID_REQUISICION}}</td>
                                            <td>{{p.FOLIO}}</td>
                                            <td>{{p.Fecha}}</td>
                                            <td>{{p.SOLICITANTE}}</td>
                                            <td>{{p.PROVEEDOR}}</td>
                                            <td>{{p.DEPARTAMENTO}}</td>

                                            <!-- ESTADO PARCIAL N -->
                                            <td>
                                                <span v-if="p.ESTADO && p.ESTADO.startsWith('entrega_parcial-')"
                                                    class="label label-lg label-light-primary label-inline">
                                                    {{ p.ESTADO }}
                                                </span>
                                            </td>

                                            <!-- ACCIONES -->
                                            <td class="text-center">
                                                <div class="dropdown dropdown-inline">
                                                    <button class="btn btn-sm btn-light-primary font-weight-bold dropdown-toggle"
                                                        type="button" data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        Opciones
                                                    </button>

                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right dropdown-animado"
                                                        style="min-width: 14rem;">
                                                        <a class="dropdown-item" @click="abrir_modal_ver_requisicion(p)">
                                                            Ver Entrada Parcial
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                    </template>
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>
                <!-- FIN TAB CONTENT -->

            </div>
        </div>
    </div>

</div>
<!-- FIN: Cuerpo de la vista -->


<!-- MODAL: Ver Entrada -->
<div class="modal fade" id="abrir_modal_ver_requisicion" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
    <div class="modal-content h-100 d-flex flex-column" id="appVerRequisicion" style="border-radius:8px;">

      <div class="modal-header py-4 d-flex flex-column flex-md-row align-items-md-start justify-content-between">
        <div class="w-100">
          <h2 class="font-weight-bold mb-3">Requisición</h2>
          <div class="row text-muted">
            <div class="col-md-4 mb-3">
              <span class="d-block">Folio:</span>
              <strong class="h5 text-dark">{{ requisicion.FOLIO || '—' }}</strong>
            </div>
            <div class="col-md-4 mb-3">
              <span class="d-block">Proveedor:</span>
              <strong class="h5 text-dark">{{ requisicion.PROVEEDOR || '—' }}</strong>
            </div>
            <div class="col-md-4 mb-3">
              <span class="d-block">Solicitante:</span>
              <strong class="h5 text-dark">{{ requisicion.SOLICITANTE || '—' }}</strong>
            </div>
            <div class="col-md-4 mb-3">
              <span class="d-block">Departamento:</span>
              <strong class="h5 text-dark">{{ requisicion.DEPARTAMENTO || '—' }}</strong>
            </div>
            <div class="col-md-4 mb-3">
              <span class="d-block">Prioridad:</span>
              <strong class="h5 text-dark">{{ requisicion.PRIORIDAD || '—' }}</strong>
            </div>
            <div class="col-md-4 mb-3">
              <span class="d-block">Estado:</span>
              <strong class="h5 text-dark">{{ requisicion.ESTADO || '—' }}</strong>
            </div>
          </div>
        </div>

        <div class="d-flex flex-column align-items-end">
          <button type="button" class="close mb-3" data-dismiss="modal" aria-label="Cerrar" style="font-size:1.8rem;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      </div>

      <div class="modal-body flex-grow-1 d-flex flex-column overflow-auto pt-2">

        <div class="mb-3">
          <label class="font-weight-bold mb-1">Buscar en productos</label>
          <div class="input-group input-group-sm" style="max-width:500px;">
            <input v-model.trim="busqueda" type="text" class="form-control" placeholder="Ej: reactivo, código, SKU...">
            <div class="input-group-append">
              <button class="btn btn-light" v-if="busqueda" @click="resetear_busqueda">✖</button>
            </div>
          </div>
          <small class="text-muted">Escribe para filtrar automáticamente</small>
        </div>

        <div class="flex-grow-1 d-flex flex-column">
          <div v-if="cargando" class="text-center py-4">Cargando productos...</div>
          <div v-else-if="items.length === 0" class="text-center py-4 text-muted">
            No hay productos en esta requisición.
          </div>

          <div v-else class="table-responsive flex-grow-1">
            <table class="table table-bordered table-hover mb-0">
              <thead class="thead-light">
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Cantidad solicitada</th>
                  <th>Cantidad recibida</th>
                  <th>Lote</th>
                  <th>Almacén</th>
                </tr>
              </thead>

              <tbody>

                <template v-for="it in items_paginados">

                  <tr :key="it.ID_ITEM + '_main'">
                    <td class="align-middle">{{ it.SKU || '—' }}</td>

                    <td class="align-middle">
                      {{ it.NOMBRE }}

                    <div class="mt-1 d-flex align-items-center">
                      <div class="mt-2 d-flex align-items-center agregar-entrada-link"
                          @click="agregar_entrada(it)"
                          style="cursor:pointer; font-size:0.85rem; color:#0048BC;">
                        <i class="la la-plus-circle mr-1"
                          style="font-size:1.1rem; color:#0048BC;"></i>
                        <span>Añadir entrada</span>
                      </div>
                    </div>

                    </td>

                    <td class="align-middle">
                      {{ it.CANTIDAD_SOLICITADA }}
                    </td>

                    <td class="align-middle">
                      {{ it.CANTIDAD_RECIBIDA_ORIGINAL }}
                    </td>

                    <td class="align-middle"></td>
                    <td class="align-middle"></td>
                  </tr>

                  <tr v-for="(entrada, idx) in it.ENTRADAS"
                      :key="'ent_' + it.ID_PRODUCTO + '_' + idx"
                      class="bg-light">

                    <td></td>

                    <td class="align-middle text-primary">
                      <small>Entrada {{ idx + 1 }}</small>
                    </td>

                    <td></td>

                    <td class="align-middle">
                      <input
                        type="number"
                        min="0"
                        step="0.0001"
                        class="form-control form-control-sm"
                        v-model.number="entrada.CANTIDAD_RECIBIDA">
                    </td>

                    <td class="align-middle">

                      <input
                        type="text"
                        class="form-control form-control-sm"
                        v-model.trim="entrada.CODIGO_LOTE_USUARIO"
                        @input="input_cambio_lote(it, entrada)"
                        placeholder="Escribe el código de lote">
                        <br>
                      <a href="">Fecha de Caducidad</a>
                      <input
                        type="date"
                        class="form-control form-control-sm mt-2"
                        v-model="entrada.FECHA_CADUCIDAD">

                    </td>

                    <td class="align-middle d-flex justify-content-between align-items-center">

                      <select v-model="entrada.ID_ALMACEN" class="form-control form-control-sm" style="width:80%;">
                        <option value="">Seleccione almacén</option>
                        <option v-for="a in almacenes" :key="a.ID" :value="a.ID">
                          {{ a.NOMBRE }}
                        </option>
                      </select>

                      <button v-if="idx > 0"
                              type="button"
                              class="btn btn-icon btn-xs btn-light ml-2"
                              @click="eliminar_entrada(it, idx)">
                        <i class="la la-trash"
                          style="cursor:pointer; font-size:1.3rem; color:#d9534f;">
                        </i>
                      </button>

                    </td>

                  </tr>


                  
                </template>

              </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">
                Página {{ pagina_actual }} de {{ total_paginas }} ({{ items_filtrados.length }} registros)
              </small>
              <div>
                <button class="btn btn-light btn-sm mr-1" :disabled="pagina_actual === 1"
                        @click="cambiar_pagina(pagina_actual - 1)">« Anterior</button>
                <button class="btn btn-light btn-sm" :disabled="pagina_actual === total_paginas"
                        @click="cambiar_pagina(pagina_actual + 1)">Siguiente »</button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" @click="guardar_todo">Guardar todo</button>
      </div>

    </div>
  </div>
</div>


 <!-- empieza lo de entrada parcial entradas-->

<!-- MODAL: Ver Entrada Parcial -->
<div class="modal fade" id="abrir_modal_ver_requisicion_parcial" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
    <div class="modal-content h-100 d-flex flex-column" id="appVerRequisicionParcial" style="border-radius:8px;">

      <div class="modal-header py-4 d-flex flex-column flex-md-row align-items-md-start justify-content-between">
        <div class="w-100">
          <h2 class="font-weight-bold mb-3">Entrega Parcial</h2>
          <div class="row text-muted">

            <div class="col-md-4 mb-3">
              <span class="d-block">Requisición:</span>
              <strong class="h5 text-dark">{{ requisicion.FOLIO || '—' }}</strong>
            </div>

            <div class="col-md-4 mb-3">
              <span class="d-block">Parcialidad:</span>
              <strong class="h5 text-dark">{{ requisicion.ESTADO || '—' }}</strong>
            </div>

            <div class="col-md-4 mb-3">
              <span class="d-block">Proveedor:</span>
              <strong class="h5 text-dark">{{ requisicion.PROVEEDOR || '—' }}</strong>
            </div>

            <div class="col-md-4 mb-3">
              <span class="d-block">Solicitante:</span>
              <strong class="h5 text-dark">{{ requisicion.SOLICITANTE || '—' }}</strong>
            </div>

            <div class="col-md-4 mb-3">
              <span class="d-block">Departamento:</span>
              <strong class="h5 text-dark">{{ requisicion.DEPARTAMENTO || '—' }}</strong>
            </div>

          </div>
        </div>

        <div class="d-flex flex-column align-items-end">
          <button type="button" class="close mb-3" data-dismiss="modal" aria-label="Cerrar" style="font-size:1.8rem;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      </div>

      <div class="modal-body flex-grow-1 d-flex flex-column overflow-auto pt-2">

        <div class="mb-3">
          <label class="font-weight-bold mb-1">Buscar en productos</label>
          <div class="input-group input-group-sm" style="max-width:500px;">
            <input v-model.trim="busqueda" type="text" class="form-control" placeholder="Ej: reactivo, código, SKU...">
            <div class="input-group-append">
              <button class="btn btn-light" v-if="busqueda" @click="resetear_busqueda">✖</button>
            </div>
          </div>
        </div>

        <div class="flex-grow-1 d-flex flex-column">
          <div v-if="cargando" class="text-center py-4">Cargando productos...</div>

          <div v-else-if="items.length === 0" class="text-center py-4 text-muted">
            No hay productos en esta parcialidad.
          </div>

          <div v-else class="table-responsive flex-grow-1">

            <table class="table table-bordered table-hover mb-0">
              <thead class="thead-light">
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Cantidad faltante</th>
                  <th>Cantidad recibida</th>
                  <th>Lote</th>
                  <th>Almacén</th>
                </tr>
              </thead>

              <tbody>

                <template v-for="it in items_paginados">

                  <tr :key="it.ID_ENTRADA_PARCIAL + '_main'">
                    <td class="align-middle">{{ it.SKU }}</td>

                    <td class="align-middle">
                      {{ it.NOMBRE }}

                      <div class="mt-1 d-flex align-items-center">
                        <div class="mt-2 d-flex align-items-center agregar-entrada-link"
                             @click="agregar_entrada(it)"
                             style="cursor:pointer; font-size:0.85rem; color:#0048BC;">
                          <i class="la la-plus-circle mr-1"
                             style="font-size:1.1rem; color:#0048BC;"></i>
                          <span>Añadir entrada</span>
                        </div>
                      </div>
                    </td>

                    <td class="align-middle">
                      {{ it.CANTIDAD_FALTANTE }}
                    </td>

                    <td class="align-middle">
                      {{ it.CANTIDAD_RECIBIDA_ORIGINAL }}
                    </td>

                    <td class="align-middle"></td>
                    <td class="align-middle"></td>
                  </tr>

                  <tr v-for="(entrada, idx) in it.ENTRADAS"
                      :key="'ent_parcial_' + it.ID_ENTRADA_PARCIAL + '_' + idx"
                      class="bg-light">

                    <td></td>

                    <td class="align-middle text-primary">
                      <small>Entrada {{ idx + 1 }}</small>
                    </td>

                    <td></td>

                    <td class="align-middle">
                      <input type="number"
                             min="0"
                             step="0.0001"
                             class="form-control form-control-sm"
                             v-model.number="entrada.CANTIDAD_RECIBIDA">
                    </td>

                    <td class="align-middle">

                      <input type="text"
                            class="form-control form-control-sm"
                            v-model.trim="entrada.CODIGO_LOTE_USUARIO"
                            @input="input_cambio_lote(it, entrada)"
                            placeholder="Escribe el código de lote">

                             <br>
                      <a href="">Fecha de Caducidad</a>
                      <input type="date"
                             class="form-control form-control-sm mt-2"
                             v-model="entrada.FECHA_CADUCIDAD">

                    </td>

                    <td class="align-middle d-flex align-items-center justify-content-between">

                      <select v-model="entrada.ID_ALMACEN" class="form-control form-control-sm" style="width:80%;">
                        <option value="">Seleccione almacén</option>
                        <option v-for="a in almacenes" :key="a.ID" :value="a.ID">
                          {{ a.NOMBRE }}
                        </option>
                      </select>

                      <i v-if="idx > 0"
                         class="la la-trash"
                         style="cursor:pointer; font-size:1.4rem; color:#e74c3c; margin-left:6px;"
                         @click="eliminar_entrada(it, idx)">
                      </i>

                    </td>
                  </tr>

                </template>

              </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">
                Página {{ pagina_actual }} de {{ total_paginas }} ({{ items_filtrados.length }} registros)
              </small>
              <div>
                <button class="btn btn-light btn-sm mr-1" :disabled="pagina_actual === 1"
                        @click="cambiar_pagina(pagina_actual - 1)">« Anterior</button>
                <button class="btn btn-light btn-sm" :disabled="pagina_actual === total_paginas"
                        @click="cambiar_pagina(pagina_actual + 1)">Siguiente »</button>
              </div>
            </div>

          </div>
        </div>

      </div>

      <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" @click="guardar_parcial">Guardar parcial</button>
      </div>

    </div>
  </div>
</div>










<div id="overlay-cargando" style="
  display:none;
  position:fixed;
  top:0; left:0;
  width:100%; height:100%;
  background:rgba(255,255,255,0.7);
  z-index:3000;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  font-size:1.3rem;
  color:#333;">
  <div class="spinner-border text-primary mb-3" style="width:3rem; height:3rem;" role="status">
    <span class="sr-only">Cargando...</span>
  </div>
  <p>Cargando, por favor espere...</p>
</div>



<script src="labsin-entradas-mercancia.js"></script>