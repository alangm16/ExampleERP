<style>
  /* Oculta scrollbars pero permite scroll */
  ::-webkit-scrollbar {
    display: none;
  }

  /* Input de búsqueda */
  .input-busqueda-container {
    width: 245px;
  }

  /* Título centrado si hay filtro */
  .filtro-titulo {
    text-align: center;
    margin-top: 20px;
  }

  .filtro-titulo h3 {
    color: #0047bc;
  }

  .filtro-titulo h3.facturado {
    color: #28a745;
  }

  .filtro-titulo h3.cancelado {
    color: #d9534f;
  }

  /* Tarjetas por filtro */
  .tarjetas-filtro {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 20px;
  }

  /* Tarjeta individual */
  .tarjeta-pedido {
    background: #ffffff;
    border-radius: 8px;
    padding: 8px;
    text-align: center;
    box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
    width: 100%;
    /* Ajusta al ancho de la columna */
    max-width: 260px;
    /* Pero no crece más allá de esto */
    min-width: 200px;
    /* Ni se hace muy chiquita */
    height: 175px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .tarjeta-scroll {
    overflow-y: auto;
    flex-grow: 1;
    padding-bottom: 10px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }

  .boton-pedido {
    border: none;
    padding: 6px;
    border-radius: 6px;
    cursor: pointer;
    width: 100%;
    margin-top: 8px;
    background: #d4e8ff;
    color: #0047bc;
  }

  .boton-enviado {
    background: #d4edda;
    color: #28a745;
  }

  .boton-en-revision {
    background: #fff0d1;
    color: #f57c00;
  }

  .boton-incompleto {
    background: #ffe3e3;
    color: #d9534f;
  }

  .kanban-contenedor {
    display: flex;  /* Acomoda las columnas en fila */
    flex-wrap: nowrap;  /* Obliga a no bajar a la siguiente línea */
    overflow-x: auto;  /* Permite scroll horizontal si es necesario */
    gap: 20px;  /* Espacio entre columnas */
    padding: 5px 20px 20px 20px; /* padding abajo para el scroll */
    gap: 20px;
    width: 100%;
    align-items: flex-start; Alinea las columnas al inicio

    -webkit-overflow-scrolling: touch; /* Suaviza el scroll en dispositivos táctiles */

    scrollbar-widht: thin; /* Ancho del scrollbar */
    scrollbar-color: #c1c1c1 #f1f1f1; /* Color del thumb y del track */
  }

  /* Columna individual */
  .kanban-columna {
    flex-grow: 1;        /* 1. Si sobra espacio, ESTÍRATE para llenarlo */
    flex-shrink: 0;      /* 2. No te encojas más allá del mínimo */
    /* Límite de seguridad */
    min-width: 255px;    /* Ancho mínimo para que el texto sea legible.255px * 5 columnas = 1275px.*/
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .kanban-columna h4 {
    text-align: center;
    color: #0047bc;
  }

  .kanban-columna h4.enviado {
    color: #28a745;
  }

  .kanban-columna h4.facturado {
    color: #28a745;
  }

  .kanban-columna h4.cancelado {
    color: #d9534f;
  }

  .kanban-grid {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    min-height: 200px;
  }

  /* Paginación */
  .paginacion {
    display: flex;
    justify-content: center;
    margin-top: 20px;
  }

  /* Modal */
  .modal-dialog-custom {
    max-width: 600px;
  }

  .modal-content-custom {
    max-height: 80vh;
    display: flex;
    flex-direction: column;
  }

  .modal-body-scroll {
    flex: 1;
    overflow-y: auto;
    max-height: 60vh;
    padding-bottom: 10px;
  }

  .modal-footer-sticky {
    position: sticky;
    bottom: 0;
    background: white;
    z-index: 10;
    border-top: 1px solid #ddd;
  }

  .kanban-contenedor::-webkit-scrollbar {
  height: 10px;              /* Altura de la barra horizontal */
  }
  .kanban-contenedor::-webkit-scrollbar-track {
  background: #f1f1f1; 
  border-radius: 5px;
  }
  .kanban-contenedor::-webkit-scrollbar-thumb {
  background: #c1c1c1;       /* Color gris suave */
  border-radius: 5px;
  }
  .kanban-contenedor::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;       /* Color al pasar el mouse */
  }

  .tarjetas-filtro {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    padding: 20px;
    justify-items: center;
    max-width: 1400px;
    margin: 0 auto;
  }

  @media (max-width: 1400px) {
    .tarjetas-filtro {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  @media (max-width: 1100px) {
    .tarjetas-filtro {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  .semaforo {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 8px;
    vertical-align: middle;
  }

  .semaforo.verde {
    background-color: #0F8A2F;
    box-shadow: 0 0 8px rgba(40, 167, 69, 0.5);
  }

  .semaforo.amarillo {
    background-color: #C68A00;
    box-shadow: 0 0 8px rgba(255, 193, 7, 0.5);
  }

  .semaforo.morado {
    background-color: #8a06ab;
    box-shadow: 0 0 8px rgba(128, 0, 128, 0.5);
  }

  .semaforo.rojo {
    background-color: #C53030;
    box-shadow: 0 0 8px rgba(220, 53, 69, 0.5);
  }
  .badge-primary {
  background-color: #3498db;
  color: white;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 0.85em;
  }

  .badge-success {
    background-color: #2ecc71;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.85em;
  }

  .btn-regresar-surtir {
  background-color: #ffc107;
  color: #212529;
  border: none;
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: bold;
  }

  .btn-regresar-surtir:hover {
    background-color: #e0a800;
  }
</style>

<div>
  <!-- INICIA: Subheader de la vista con Filtro -->
  <div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Todos los pedidos</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
        <div class="d-flex align-items-center">
          <div class="ml-5" style="width: 245px;">
            <div class="input-group input-group-sm input-group-solid">
              <input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar pedidos" data-toggle="tooltip" data-placement="top" data-original-title="Buscar pedidos por nombre del cliente, dirección y status." class="form-control">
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
            <div class="dropdown-menu dropdown-menu-md" @click.stop="">
              <form class="px-8 py-8" @click.stop="">
                <div class="form-group">
                  <label>Estatus del pedido</label>
                  <select class="form-control form-control-sm" v-model="filtro_estatus" @click.stop @mousedown.stop>
                    <option :value="null">Todos los estatus</option>
                    <option value="REVISION DE INVENTARIO">Creado</option>
                    <option value="EN REVISION">En revisión</option>
                    <option value="REVISADO">Revisado</option>
                    <option value="FACTURADO">Facturado</option>
                    <option value="CANCELADO">Cancelado</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Prioridad</label>
                  <select class="form-control form-control-sm" v-model="filtro_prioridad" @click.stop @mousedown.stop>
                    <option :value="null">Todas las prioridades</option>
                    <option value="EXTREMA">Extrema</option>
                    <option value="CRITICA">Crítica</option>
                    <option value="ALTA">Alta</option>
                    <option value="BAJA">Baja</option>
                  </select>
                </div>
                <div class="d-flex justify-content-end pt-4">
                  <button type="button" @click.stop="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
                  <button type="button" @click.stop="buscar()" class="btn btn-primary btn-sm">Aplicar</button>
                </div>
              </form>
            </div>
          </div>
          <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
            Buscar
          </a>
        </div>
        <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
          {{ total_de_resultados }} resultados
        </span>
        <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">Sin resultados</span>
      </div>
    </div>
  </div>
  <!-- TERMINA: Subheader de la vista con Filtro -->

  <!-- INICIA: Cuerpo de la vista -->
  <!-- DIV KANBAN POR STATUS -->
  <div id="vue-app" v-cloak>
    <!-- Título centrado si hay filtro -->

    <div v-if="filtroStatus" class="filtro-titulo">
      <h3 :class="{ 
        facturado: filtroStatus === 'FACTURADO',
        cancelado: filtroStatus === 'CANCELADO'
      }">
        <template v-if="filtroStatus === 'REVISION DE INVENTARIO'">
          <i class="fas fa-clipboard-list mr-2" style="color: #0047bc;"></i>Creado
          <i class="flaticon2-information ml-1" 
             style="color: #0047bc; cursor: help; font-size: 0.9rem;" 
             data-toggle="tooltip" 
             data-placement="bottom" 
             title="Son todos los pedidos que se han creado y se extraen de Microsip. Estos pedidos están listos para ser revisados por el personal de almacén."></i>
        </template>
        <template v-else-if="filtroStatus === 'EN REVISION'">
          <i class="fas fa-search mr-2" style="color: #f57c00;"></i><span style="color: #f57c00;">En revisión</span>
          <i class="flaticon2-information ml-1" 
             style="color: #f57c00; cursor: help; font-size: 0.9rem;" 
             data-toggle="tooltip" 
             data-placement="bottom" 
             title="Son los pedidos que están siendo revisados en este momento por el personal de almacén. Se está verificando la disponibilidad de productos y preparando el pedido."></i>
        </template>
        <template v-else-if="filtroStatus === 'REVISADO'">
          <i class="fas fa-check-circle mr-2" style="color: #0047bc;"></i>Revisado
          <i class="flaticon2-information ml-1" 
             style="color: #0047bc; cursor: help; font-size: 0.9rem;" 
             data-toggle="tooltip" 
             data-placement="bottom" 
             title="Son los pedidos que el personal de almacén ha terminado de revisar. Se ha verificado el inventario y se han identificado los productos disponibles y faltantes."></i>
        </template>
        <template v-else-if="filtroStatus === 'FACTURADO'">
          <i class="fas fa-file-invoice mr-2" style="color: #28a745;"></i>Facturado
          <i class="flaticon2-information ml-1" 
             style="color: #28a745; cursor: help; font-size: 0.9rem;" 
             data-toggle="tooltip" 
             data-placement="bottom" 
             title="Son todos los pedidos que ya han sido facturados en Microsip. Estos pedidos tienen un folio DA y están listos para ser enviados o procesados según corresponda."></i>
        </template>
        <template v-else-if="filtroStatus === 'CANCELADO'">
          <i class="fas fa-times-circle mr-2" style="color: #d9534f;"></i>Cancelado
          <i class="flaticon2-information ml-1" 
             style="color: #d9534f; cursor: help; font-size: 0.9rem;" 
             data-toggle="tooltip" 
             data-placement="bottom" 
             title="Son los pedidos que han sido cancelados por distintos motivos. Pueden incluir cancelaciones por falta de productos, solicitud del cliente, o cualquier otra razón documentada."></i>
        </template>
        <template v-else>
          {{ filtroStatus }}
        </template>
      </h3>
    </div>

    <template v-if="filtroStatus">
      <div v-if="pedidos_por_status(filtroStatus).length > 0" class="tarjetas-filtro">
        <div v-for="p in pedidos_por_status(filtroStatus)" :key="p.ID" class="tarjeta-pedido">
          <div class="tarjeta-scroll">
            <p>
              <b>Folio:</b> 
              <span class="badge badge-primary">
                {{ p.FOLIO_MICROSIP }}
              </span>
              <span class="semaforo" :class="calcularPrioridad(p)"></span>
            </p>
            <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
            <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
            <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
            <p><b>Dirección:</b> {{ p.CALLE }}</p>
          </div>
          <button class="boton-pedido" @click="abrir_modal(p)">
            <b>Ver detalles</b>
          </button>
        </div>
      </div>
      <div v-else class="tarjetas-filtro" style="grid-column: 1 / -1; display: flex; align-items: center; justify-content: center; padding: 60px 20px;">
        <div style="text-align: center;">
          <i class="flaticon2-box text-primary" style="font-size: 4rem; margin-bottom: 1rem;"></i>
          <h4 class="text-primary font-weight-bold mb-2">Por el momento no hay pedidos</h4>
          <p class="text-primary mb-0" style="font-size: 0.95rem;">No se encontraron pedidos con los filtros aplicados. Intenta ajustar los filtros de búsqueda.</p>
        </div>
      </div>
      <div v-if="paginas_totales > 1" class="paginacion" style="margin-top: 20px;">
        <button @click="cambiar_pagina(pagina_actual - 1)" :disabled="pagina_actual === 1" class="btn btn-light mx-2">◀ Anterior</button>
        <span class="mx-2">Página {{ pagina_actual }} de {{ paginas_totales }}</span>
        <button @click="cambiar_pagina(pagina_actual + 1)" :disabled="pagina_actual === paginas_totales" class="btn btn-light mx-2">Siguiente ▶</button>
      </div>
    </template>

    <template v-else>
      <div v-if="pedidos.length === 0" class="d-flex flex-column align-items-center justify-content-center" style="min-height: 50vh; text-align: center; padding: 60px 20px;">
        <div>
          <i class="flaticon2-box text-primary" style="font-size: 4rem; margin-bottom: 1rem;"></i>
          <h4 class="text-primary font-weight-bold mb-2">Por el momento no hay pedidos disponibles</h4>
          <p class="text-primary mb-0" style="font-size: 0.95rem;">No se han registrado pedidos en el sistema</p>
        </div>
      </div>
      <div v-else class="kanban-contenedor">
        <div class="kanban-columna">
          <h4>
            <i class="fas fa-clipboard-list mr-2" style="color: #0047bc;"></i>Creado
            <i class="flaticon2-information ml-1" 
               style="color: #0047bc; cursor: help; font-size: 0.9rem;" 
               data-toggle="tooltip" 
               data-placement="bottom" 
               title="Son todos los pedidos que se han creado y se extraen de Microsip. Estos pedidos están listos para ser revisados por el personal de almacén."></i>
          </h4>
          <div class="kanban-grid">
            <template v-if="pedidos_por_status('REVISION DE INVENTARIO').length > 0">
              <div v-for="p in pedidos_por_status('REVISION DE INVENTARIO')" :key="p.ID" class="tarjeta-pedido">
                <div class="tarjeta-scroll">
                  <p>
                    <b>Folio:</b> 
                    <span class="badge badge-primary">
                      {{ p.FOLIO_MICROSIP }}
                    </span>
                    <span class="semaforo" :class="calcularPrioridad(p)"></span>
                  </p>
                  <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
                  <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
                  <p><b>Dirección:</b> {{ p.CALLE }}</p>
                  <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
                </div>
                <button class="boton-pedido" @click="abrir_modal(p)">
                  <b>Ver detalles</b>
                </button>
              </div>
            </template>
            <template v-else>
              <div class="text-center" style="padding: 20px;">
                <p class="text-dark-50 font-weight-bold mb-0">No hay pedidos</p>
              </div>
            </template>
          </div>
        </div>

        <div class="kanban-columna">
          <h4 style="color: #f57c00;">
            <i class="fas fa-search mr-2" style="color: #f57c00;"></i>En revisión
            <i class="flaticon2-information ml-1" 
               style="color: #f57c00; cursor: help; font-size: 0.9rem;" 
               data-toggle="tooltip" 
               data-placement="bottom" 
               title="Son los pedidos que están siendo revisados en este momento por el personal de almacén. Se está verificando la disponibilidad de productos y preparando el pedido."></i>
          </h4>
          <div class="kanban-grid">
            <template v-if="pedidos_por_status('EN REVISION').length > 0">
              <div v-for="p in pedidos_por_status('EN REVISION')" :key="p.ID" class="tarjeta-pedido">
                <div class="tarjeta-scroll">
                  <p>
                    <b>Folio:</b> 
                    <span class="badge badge-primary">
                      {{ p.FOLIO_MICROSIP }}
                    </span>
                    <span class="semaforo" :class="calcularPrioridad(p)"></span>
                  </p>
                  <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
                  <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
                  <p><b>Dirección:</b> {{ p.CALLE }}</p>
                  <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
                </div>
                <button class="boton-pedido boton-en-revision" @click="abrir_modal(p)">
                  <b>Ver detalles</b>
                </button>
              </div>
            </template>
            <template v-else>
              <div class="text-center" style="padding: 20px;">
                <p class="text-dark-50 font-weight-bold mb-0">No hay pedidos</p>
              </div>
            </template>
          </div>
        </div>

        <div class="kanban-columna">
          <h4>
            <i class="fas fa-check-circle mr-2" style="color: #0047bc;"></i>Revisado
            <i class="flaticon2-information ml-1" 
               style="color: #0047bc; cursor: help; font-size: 0.9rem;" 
               data-toggle="tooltip" 
               data-placement="bottom" 
               title="Son los pedidos que el personal de almacén ha terminado de revisar. Se ha verificado el inventario y se han identificado los productos disponibles y faltantes."></i>
          </h4>
          <div class="kanban-grid">
            <template v-if="pedidos_por_status('REVISADO').length > 0">
              <div v-for="p in pedidos_por_status('REVISADO')" :key="p.ID" class="tarjeta-pedido">
                <div class="tarjeta-scroll">
                  <p>
                    <i v-if="p.TIENE_FALTANTES" 
                       class="fas fa-exclamation-triangle text-warning mr-2" 
                       style="font-size: 0.9rem;"
                       data-toggle="tooltip" 
                       data-placement="top" 
                       title="Este pedido tiene productos faltantes y requiere revisión"></i>
                    <b>Folio:</b> 
                    <span class="badge badge-primary">
                      {{ p.FOLIO_MICROSIP }}
                    </span>
                    <span class="semaforo" :class="calcularPrioridad(p)"></span>
                  </p>
                  <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
                  <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
                  <p><b>Dirección:</b> {{ p.CALLE }}</p>
                  <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
                </div>
                <button class="boton-pedido" @click="abrir_modal(p)">
                  <b>Ver detalles</b>
                </button>
              </div>
            </template>
            <template v-else>
              <div class="text-center" style="padding: 20px;">
                <p class="text-dark-50 font-weight-bold mb-0">No hay pedidos</p>
              </div>
            </template>
          </div>
        </div>

        <div class="kanban-columna">
          <h4 class="facturado">
            <i class="fas fa-file-invoice mr-2" style="color: #28a745;"></i>Facturado
            <i class="flaticon2-information ml-1" 
               style="color: #28a745; cursor: help; font-size: 0.9rem;" 
               data-toggle="tooltip" 
               data-placement="bottom" 
               title="Son todos los pedidos que ya han sido facturados en Microsip. Estos pedidos tienen un folio DA y están listos para ser enviados o procesados según corresponda."></i>
          </h4>
          <div class="kanban-grid">
            <template v-if="pedidos_por_status('FACTURADO').length > 0">
              <div v-for="p in pedidos_por_status('FACTURADO')" :key="p.ID" class="tarjeta-pedido">
                <div class="tarjeta-scroll">
                  <p>
                    <b>Folio:</b> 
                    <span class="badge badge-success">
                      {{ p.FOLIO_MICROSIP }}
                    </span>
                    <span class="semaforo" :class="calcularPrioridad(p)"></span>
                  </p>
                  <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
                  <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
                  <p><b>Dirección:</b> {{ p.CALLE }}</p>
                  <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
                </div>
                <button class="boton-pedido boton-enviado" @click="abrir_modal(p)">
                  <b>Ver detalles</b>
                </button>
              </div>
            </template>
            <template v-else>
              <div class="text-center" style="padding: 20px;">
                <p class="text-dark-50 font-weight-bold mb-0">No hay pedidos</p>
              </div>
            </template>
          </div>
        </div>

        <div class="kanban-columna">
          <h4 class="cancelado">
            <i class="fas fa-times-circle mr-2" style="color: #d9534f;"></i>Cancelado
            <i class="flaticon2-information ml-1" 
               style="color: #d9534f; cursor: help; font-size: 0.9rem;" 
               data-toggle="tooltip" 
               data-placement="bottom" 
               title="Son los pedidos que han sido cancelados por distintos motivos. Pueden incluir cancelaciones por falta de productos, solicitud del cliente, o cualquier otra razón documentada."></i>
          </h4>
          <div class="kanban-grid">
            <template v-if="pedidos_por_status('CANCELADO').length > 0">
              <div v-for="p in pedidos_por_status('CANCELADO')" :key="p.ID" class="tarjeta-pedido">
                <div class="tarjeta-scroll">
                  <p>
                    <b>Folio:</b> 
                    <span class="badge badge-primary">
                      {{ p.FOLIO_MICROSIP }}
                    </span>
                    <span class="semaforo" :class="calcularPrioridad(p)"></span>
                  </p>
                  <p><b>Total de productos:</b> {{ p.TOTAL_PRODUCTOS || 0 }}</p>
                  <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
                  <p><b>Dirección:</b> {{ p.CALLE }}</p>
                  <p><b>Fecha del pedido:</b> {{ formatear_fecha(p.FECHA) }}</p>
                </div>
                <button class="boton-pedido boton-incompleto" @click="abrir_modal(p)">
                  <b>Ver detalles</b>
                </button>
              </div>
            </template>
            <template v-else>
              <div class="text-center" style="padding: 20px;">
                <p class="text-dark-50 font-weight-bold mb-0">No hay pedidos</p>
              </div>
            </template>
          </div>
        </div>
      </div>
    </template>

    <!-- Paginación (solo cuando no hay filtro) -->
    <div v-if="!filtroStatus" class="paginacion">
      <button @click="cambiar_pagina(pagina_actual - 1)" :disabled="pagina_actual === 1" class="btn btn-light mx-2">◀
        Anterior</button>
      <span class="mx-2">Página {{ pagina_actual }} de {{ paginas_totales }}</span>
      <button @click="cambiar_pagina(pagina_actual + 1)" :disabled="pagina_actual === paginas_totales"
        class="btn btn-light mx-2">Siguiente ▶</button>
    </div>
  </div>
  <!-- CONTENEDOR DEL MODAL DE PEDIDOS (nueva app Vue) -->
  <!-- MODAL VUE: vue-modal-pedido -->
  <div class="modal fade" id="vue-modal-pedido" data-backdrop="static" tabindex="0" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" :style="esModalSurtir ? 'max-width: 900px;' : 'max-width: 600px;'">
      <div class="modal-content" style="max-height: 80vh; display: flex; flex-direction: column; border-radius: 10px; overflow: hidden;">
        <!-- MODAL PARA CREADO Y EN REVISION -->
        <template v-if="esModalSurtir">
          <!-- Header completo azul claro -->
          <div class="modal-header" style="background-color: #e6f0ff; border-bottom: 1px solid #dee2e6; flex-direction: column; align-items: flex-start; padding: 1rem 1.5rem;">
            <div class="w-100 d-flex justify-content-between align-items-center mb-2">
              <h5 class="modal-title mb-0" style="color: #3F4254; font-weight: 600;">{{ pedido_seleccionado.NOMBRE_CLIENTE }}</h5>
              <button type="button" class="close" @click="cerrar_modal" aria-label="Cerrar" style="font-size: 1.5rem;">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <p class="mb-2 text-dark-75" style="font-size: 0.95em;">
              {{ direccion_completa }}
            </p>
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
                Actualizado: <strong class="ml-1">{{ fecha_formateada }}</strong>
              </span>
              <!-- Prioridad (solo para estados que no sean Facturado o Cancelado) -->
              <span
                v-if="pedido_seleccionado.STATUS_FINAL !== 'Facturado' && pedido_seleccionado.STATUS_FINAL !== 'Cancelado'"
                class="badge d-flex align-items-center px-3 py-2"
                :style="{
                  'background-color':
                    (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#E7F8ED' :
                    (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#FFF7D9' :
                    (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#FFE5E5' :
                    (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#F4D6FA' :
                    '#E2E8F0',

                  'color':
                    (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#0F8A2F' :
                    (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#C68A00' :
                    (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#C53030' :
                    (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#8a06ab' :
                    '#4A5568',

                  'border-radius': '20px',
                  'font-weight': '500'
                }"
              >
                <i
                  class="flaticon-warning-sign mr-1"
                  :style="{
                    'color':
                      (pedido_seleccionado.PRIORIDAD === 'BAJA' || pedido_seleccionado.PRIORIDAD === 'BAJO') ? '#0F8A2F' :
                      (pedido_seleccionado.PRIORIDAD === 'ALTA' || pedido_seleccionado.PRIORIDAD === 'ALTO') ? '#C68A00' :
                      (pedido_seleccionado.PRIORIDAD === 'CRITICA') ? '#C53030' :
                      (pedido_seleccionado.PRIORIDAD === 'EXTREMA') ? '#8a06ab' :
                      '#4A5568'
                  }"
                ></i>

                Prioridad: <strong class="ml-1">{{ pedido_seleccionado.PRIORIDAD || 'NORMAL' }}</strong>
              </span>
                     <!-- Horario -->
                     <span class="badge d-flex align-items-center px-3 py-2"
                           :style="{
                             'background-color': pedido_seleccionado.HORARIO_RECEPCION === 'AM' ? '#3699FF' : '#0048bc',
                             'color': '#ffffff',
                             'border-radius': '20px',
                             'font-weight': '500'
                           }">
                       <i class="flaticon2-time mr-1" style="color: #ffffff;"></i>
                       Horario: <strong class="ml-1">{{ pedido_seleccionado.HORARIO_RECEPCION || 'PM' }}</strong>
                     </span>
                     <!-- Status -->
              <span class="badge d-flex align-items-center px-3 py-2" style="background-color:#3b82f6; color:#ffffff; border-radius:20px; font-weight:500;">
                <i class="flaticon2-check-mark mr-1" style="color:#ffffff;"></i>
                Status: <strong class="ml-1">{{ pedido_seleccionado.STATUS_FINAL }}</strong>
              </span>
            </div>
          </div>

          <!-- Body con productos -->
          <div class="modal-body bg-white p-4" style="flex: 1; overflow-y: auto; max-height: 60vh;">
            <!-- Alerta de productos faltantes (solo REVISADO con faltantes) -->
            <div v-if="pedido_seleccionado.STATUS_FINAL === 'REVISADO' && tiene_productos_faltantes" 
                 class="alert alert-primary d-flex align-items-center mb-4" 
                 style="background-color: #0048bc; color: #ffffff; border: none; border-radius: 8px;">
              <i class="flaticon2-warning mr-2" style="font-size: 1.2rem; color: #ffffff;"></i>
              <span class="font-weight-bold">¡Atención! Faltan productos para completar este pedido.</span>
            </div>

            <!-- Productos completos (REVISION DE INVENTARIO, EN REVISION, Facturado, Cancelado) -->
            <template v-if="pedido_seleccionado.STATUS_FINAL !== 'REVISADO'">
              <h6 class="text-dark font-weight-bold mb-3">
                <i class="flaticon2-box-1 mr-2" style="color: #0048bc;"></i>Productos del pedido
              </h6>
              <div class="flex-grow-1 overflow-auto pr-1" id="productos-scroll" style="scroll-behavior: smooth; max-height: 50vh;">
                <div v-for="prod in pedido_seleccionado.PRODUCTOS"
                     :key="prod.ID"
                     class="d-flex justify-content-between align-items-center mb-2 px-3 py-1 bg-white hover-card"
                     style="border-radius: 23px; border: 1px solid #e8edf8;">
                  <div class="d-flex align-items-center">
                    <div class="symbol mr-3 d-flex align-items-center justify-content-center"
                         style="width: 35px; height: 35px;">
                      <i class="flaticon2-open-text-book text-dark" style="font-size: 1.1rem;"></i>
                    </div>
                    <div>
                      <span class="text-dark font-weight-600" style="font-size: 0.95rem;">{{ prod.NOMBRE_PRODUCTO }}</span>
                    </div>
                  </div>
                  <div>
                    <span class="badge badge-light-primary font-weight-bold px-3 py-2 rounded-pill"
                          style="background-color: #eaf1ff; color: #000000ff !important;">
                      Cant: {{ prod.CANTIDAD_REQUERIDA || 0 }}
                    </span>
                  </div>
                </div>
              </div>
            </template>

            <!-- Productos divididos (solo REVISADO - siempre mostrar disponibles y faltantes) -->
            <template v-else>
              <!-- Productos disponibles -->
              <h6 class="text-dark font-weight-bold mb-3">
                <i class="flaticon2-box-1 mr-2" style="color: #0048bc;"></i>Productos disponibles
              </h6>
              <div class="flex-grow-1 overflow-auto pr-1 mb-4" style="scroll-behavior: smooth; max-height: 25vh;">
                <template v-if="pedido_seleccionado.PRODUCTOS_DISPONIBLES && pedido_seleccionado.PRODUCTOS_DISPONIBLES.length > 0">
                  <div v-for="prod in pedido_seleccionado.PRODUCTOS_DISPONIBLES"
                       :key="prod.NOMBRE_PRODUCTO"
                       class="d-flex justify-content-between align-items-center mb-2 px-3 py-1 bg-white hover-card"
                       style="border-radius: 23px; border: 1px solid #e8edf8;">
                    <div class="d-flex align-items-center">
                      <div class="symbol mr-3 d-flex align-items-center justify-content-center"
                           style="width: 35px; height: 35px;">
                        <i class="flaticon2-open-text-book text-dark" style="font-size: 1.1rem;"></i>
                      </div>
                      <div>
                        <span class="text-dark font-weight-600" style="font-size: 0.95rem;">{{ prod.NOMBRE_PRODUCTO }}</span>
                      </div>
                    </div>
                    <div>
                      <span class="badge font-weight-bold px-3 py-2 rounded-pill"
                            style="background-color: #28a745; color: #ffffff !important;">
                        {{ prod.CANTIDAD_DISPONIBLE || 0 }} uds
                      </span>
                    </div>
                  </div>
                </template>
                <template v-else>
                  <p class="text-muted mb-0 text-center py-3">No hay productos disponibles.</p>
                </template>
              </div>

              <!-- Productos faltantes -->
              <h6 class="text-dark font-weight-bold mb-3">
                <i class="flaticon2-box-1 mr-2" style="color: #0048bc;"></i>Productos faltantes
              </h6>
              <div class="flex-grow-1 overflow-auto pr-1" style="scroll-behavior: smooth; max-height: 25vh;">
                <template v-if="pedido_seleccionado.PRODUCTOS_FALTANTES && pedido_seleccionado.PRODUCTOS_FALTANTES.length > 0">
                  <div v-for="prod in pedido_seleccionado.PRODUCTOS_FALTANTES"
                       :key="prod.NOMBRE_PRODUCTO"
                       class="d-flex justify-content-between align-items-center mb-2 px-3 py-1 bg-white hover-card"
                       style="border-radius: 23px; border: 1px solid #e8edf8;">
                    <div class="d-flex align-items-center">
                      <div class="symbol mr-3 d-flex align-items-center justify-content-center"
                           style="width: 35px; height: 35px;">
                        <i class="flaticon2-open-text-book text-dark" style="font-size: 1.1rem;"></i>
                      </div>
                      <div>
                        <span class="text-dark font-weight-600" style="font-size: 0.95rem;">{{ prod.NOMBRE_PRODUCTO }}</span>
                      </div>
                    </div>
                    <div>
                      <span class="badge font-weight-bold px-3 py-2 rounded-pill"
                            style="background-color: #dc3545; color: #ffffff !important;">
                        {{ prod.CANTIDAD_FALTANTE || 0 }} uds
                      </span>
                    </div>
                  </div>
                </template>
                <template v-else>
                  <p class="text-muted mb-0 text-center py-3">No hay productos faltantes.</p>
                </template>
              </div>
            </template>

            <!-- Total de productos -->
            <div class="mt-3 pt-3 border-top">
              <p class="mb-0 font-weight-bold text-dark">Total de productos: {{ total_productos_modal }} unidades</p>
            </div>

            <!-- Notas -->
            <div class="mt-4 pt-3 border-top">
              <h6 class="font-weight-bold text-dark mb-3">
                <i class="flaticon2-notepad mr-2" style="color: #0048bc;"></i>Notas
              </h6>
              
              <!-- Historial de notas -->
              <div v-if="pedido_seleccionado.HISTORIAL_NOTAS && pedido_seleccionado.HISTORIAL_NOTAS.length > 0" class="mb-3">
                <div v-for="(nota_item, index) in pedido_seleccionado.HISTORIAL_NOTAS" 
                     :key="nota_item.ID" 
                     class="mb-3 p-3 bg-light rounded border"
                     style="border-left: 3px solid #0048bc !important;">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="font-weight-bold text-dark" style="font-size: 0.9rem;">{{ nota_item.FOLIO_MICROSIP }}</span>
                  </div>
                  <p class="mb-0 text-dark" style="white-space: pre-wrap;">{{ nota_item.NOTA }}</p>
                </div>
              </div>
              <p v-else class="text-muted mb-3">No hay notas registradas en el historial.</p>

              <!-- Añadir nueva nota (solo para Facturado y Cancelado) -->
              <template v-if="pedido_seleccionado.STATUS_FINAL === 'Facturado' || pedido_seleccionado.STATUS_FINAL === 'Cancelado'">
                <div class="mt-3">
                  <label class="font-weight-bold text-dark mb-2">Añadir nueva nota</label>
                  <textarea v-model="nueva_nota" 
                            class="form-control" 
                            rows="3" 
                            placeholder="Escribe una nota para este pedido..."></textarea>
                  <button @click="guardar_nota()" 
                          class="btn btn-primary font-weight-bold mt-2 px-4 py-2">
                    Guardar nota
                  </button>
                </div>
              </template>
            </div>
          </div>

          <!-- Footer -->
          <div class="modal-footer bg-light border-0 justify-content-end p-3">
            <button type="button" class="btn btn-primary font-weight-bold px-4 py-2" @click="cerrar_modal">Cerrar</button>
          </div>
        </template>
      </div>
    </div>
  </div>

  <!-- FIN: CONTENEDOR DEL MODAL DE PEDIDOS (nueva app Vue) -->
</div>

<style>
.hover-card {
  transition: all 0.2s ease-in-out;
}
.hover-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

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
</style>