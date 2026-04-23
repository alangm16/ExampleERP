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

  .filtro-titulo h3.enviado {
    color: #28a745;
  }

  .filtro-titulo h3.incompleto {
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

  .boton-incompleto {
    background: #ffe3e3;
    color: #d9534f;
  }

  /* NUEVO: Distribución de columnas responsiva */
  .kanban-contenedor {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    /* 4 columnas */
    gap: 30px;
    padding: 20px;
    max-width: 100%;
  }

  /* Columna individual */
  .kanban-columna {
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

  .kanban-columna h4.incompleto {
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

  /* RESPONSIVE: 3 columnas */
  @media (max-width: 1100px) {
    .kanban-contenedor {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  /* RESPONSIVE: 2 columnas */
  @media (max-width: 800px) {
    .kanban-contenedor {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  /* RESPONSIVE: 1 columna */
  @media (max-width: 500px) {
    .kanban-contenedor {
      grid-template-columns: 1fr;
    }
  }

  /* Contenedor tarjetas por filtro (vista filtrada por status) */
  .tarjetas-filtro {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    /* Fuerza 4 columnas */
    gap: 20px;
    padding: 20px;
    justify-items: center;
    max-width: 1120px;
    margin: 0 auto;
  }

  @media (max-width: 1100px) {
    .tarjetas-filtro {
      grid-template-columns: repeat(2, 1fr);
      /* En pantallas pequeñas, 2 columnas */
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
    background-color: #28a745;
    box-shadow: 0 0 8px rgba(40, 167, 69, 0.5);
  }

  .semaforo.amarillo {
    background-color: #ffc107;
    box-shadow: 0 0 8px rgba(255, 193, 7, 0.5);
  }

  .semaforo.rojo {
    background-color: #dc3545;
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
              <input type="text" v-model="busqueda" name="BUSQUEDA" @keyup.enter="ejecutar_busqueda"
                @input="detectar_borrado" id="kt_subheader_search_form" placeholder="Filtrar pedidos"
                class="form-control" />
              <div class="input-group-append">
                <span class="input-group-text" @click="ejecutar_busqueda()">
                  <i class="fa fa-search"></i>
                </span>
              </div>
            </div>
          </div>
          <a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default mx-3"
            @click="ejecutar_busqueda()">Buscar</a>
        </div>
        <span v-if="typeof total_de_resultados !== 'undefined' && total_de_resultados > 0"
          class="text-dark-50 font-weight-bold"> {{ total_de_resultados }} resultados</span>
        <span v-else class="text-dark-50 font-weight-bold">Sin resultados</span>
        <!-- BOTÓN DE FILTRO AL SUBHEADER -->
        <div class="dropdown ml-4">
          <button class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default mx-3 dropdown-toggle"
            type="button" id="dropdownStatus" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Ver por
            status </button>
          <div class="dropdown-menu" aria-labelledby="dropdownStatus">
            <a class="dropdown-item" href="#" @click="setFiltro('REVISION DE INVENTARIO')">Surtir</a>
            <a class="dropdown-item" href="#" @click="setFiltro('PREPARACIÓN DE PEDIDO')">Empacar</a>
            <a class="dropdown-item" href="#" @click="setFiltro('ENVIADO')">Enviar</a>
            <a class="dropdown-item" href="#" @click="setFiltro('INCOMPLETO')">Incompleto</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#" @click="setFiltro('')">Todos</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- TERMINA: Subheader de la vista con Filtro -->

  <!-- INICIA: Cuerpo de la vista -->
  <!-- DIV KANBAN POR STATUS -->
  <div id="vue-app">
    <!-- Título centrado si hay filtro -->

    <!-- Título con filtro -->
    <div v-if="filtroStatus" class="filtro-titulo">
      <h3 :class="{ 
        enviado: filtroStatus === 'ENVIADO', 
        incompleto: filtroStatus === 'INCOMPLETO',
        surtir: filtroStatus === 'REVISION DE INVENTARIO',
        empacar: filtroStatus === 'PREPARACIÓN DE PEDIDO'
      }">
        {{ 
          filtroStatus === 'REVISION DE INVENTARIO' ? 'SURTIR' : 
          filtroStatus === 'PREPARACIÓN DE PEDIDO' ? 'EMPACAR' : 
          filtroStatus 
        }}
      </h3>
    </div>

    <!-- Tarjetas si hay filtro -->
    <div v-if="filtroStatus" class="tarjetas-filtro">
      <div v-for="p in pedidos_por_status(filtroStatus)" :key="p.ID_PEDIDO" class="tarjeta-pedido">
        <div class="tarjeta-scroll">
          <p>
                <b>Folio:</b> 
                <span class="badge" 
                      :class="{'badge-primary': p.FOLIO_MICROSIP.startsWith('PD'), 
                              'badge-success': p.FOLIO_MICROSIP.startsWith('DA')}">
                  {{ p.FOLIO_MICROSIP }}
                </span>
                <span class="semaforo" :class="calcularPrioridad(p)"></span>
              </p>
          <p><b>Total de productos:</b> {{ get_total_productos(p.PRODUCTOS) }}</p>
          <p><b>Fecha del pedido:</b> {{ p.FECHA }}</p>
          <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
          <p><b>Dirección:</b> {{ p.CALLE }}</p>
        </div>
        <button @click="abrir_modal(p)"
          :class="[ 'boton-pedido', { 'boton-enviado': p.STATUS_WEB === 'ENVIADO' }, { 'boton-incompleto': p.STATUS_WEB === 'INCOMPLETO' } ]">
          <b v-if="p.STATUS_WEB === 'ENVIADO'">Ver datos de envío</b>
          <b v-if="p.STATUS_WEB === 'INCOMPLETO'">Ver detalles</b>
          <b v-else>Cambiar status</b>
        </button>
      </div>
    </div>

    <!-- Kanban de 4 columnas si no hay filtro -->
    <div v-else class="kanban-contenedor">
      <!-- Columna: Revisión -->
      <div class="kanban-columna">
        <h4>Surtir</h4>
        <div class="kanban-grid">
          <div v-for="p in pedidos_por_status('REVISION DE INVENTARIO')" :key="p.ID_PEDIDO" class="tarjeta-pedido">
            <div class="tarjeta-scroll">
              <p>
                <b>Folio:</b> 
                <span class="badge" 
                      :class="{'badge-primary': p.FOLIO_MICROSIP.startsWith('PD'), 
                              'badge-success': p.FOLIO_MICROSIP.startsWith('DA')}">
                  {{ p.FOLIO_MICROSIP }}
                </span>
                <span class="semaforo" :class="calcularPrioridad(p)"></span>
              </p>
              <p><b>Total de productos:</b> {{ get_total_productos(p.PRODUCTOS) }}</p>
              <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
              <p><b>Dirección:</b> {{ p.CALLE }}</p>
              <p><b>Fecha del pedido:</b> {{ p.FECHA }}</p>
            </div>
            <button class="boton-pedido" @click="abrir_modal(p)">
              <b>Cambiar status</b>
            </button>
          </div>
        </div>
      </div>

      <!-- Columna: Preparación -->
      <div class="kanban-columna">
        <h4>Empacar</h4>
        <div class="kanban-grid">
          <div v-for="p in pedidos_por_status('PREPARACIÓN DE PEDIDO')" :key="p.ID_PEDIDO" class="tarjeta-pedido">
            <div class="tarjeta-scroll">
              <p>
                <b>Folio:</b> 
                <span class="badge" 
                      :class="{'badge-primary': p.FOLIO_MICROSIP.startsWith('PD'), 
                              'badge-success': p.FOLIO_MICROSIP.startsWith('DA')}">
                  {{ p.FOLIO_MICROSIP }}
                </span>
                <span class="semaforo" :class="calcularPrioridad(p)"></span>
              </p>
              <p><b>Total de productos:</b> {{ get_total_productos(p.PRODUCTOS) }}</p>
              <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
              <p><b>Dirección:</b> {{ p.CALLE }}</p>
              <p><b>Fecha del pedido:</b> {{ p.FECHA }}</p>
            </div>
            <button class="boton-pedido" @click="abrir_modal(p)">
              <b>Productos</b>
            </button>
          </div>
        </div>
      </div>

      <!-- Columna: Enviados -->
      <div class="kanban-columna">
        <h4 class="enviado">Enviar</h4>
        <div class="kanban-grid">
          <div v-for="p in pedidos_por_status('ENVIADO')" :key="p.ID_PEDIDO" class="tarjeta-pedido">
            <div class="tarjeta-scroll">
              <p>
                <b>Folio:</b> 
                <span class="badge" 
                      :class="{'badge-primary': p.FOLIO_MICROSIP.startsWith('PD'), 
                              'badge-success': p.FOLIO_MICROSIP.startsWith('DA')}">
                  {{ p.FOLIO_MICROSIP }}
                </span>
                <span class="semaforo" :class="calcularPrioridad(p)"></span>
              </p>
              <p><b>Total de productos:</b> {{ get_total_productos(p.PRODUCTOS) }}</p>
              <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
              <p><b>Dirección:</b> {{ p.CALLE }}</p>
              <p><b>Fecha del pedido:</b> {{ p.FECHA }}</p>
            </div>
            <button class="boton-pedido boton-enviado" @click="abrir_modal(p)">
              <b>Ver datos de envío</b>
            </button>
          </div>
        </div>
      </div>

      <!-- Columna: Incompletos -->
      <div class="kanban-columna">
        <h4 class="incompleto">Incompletos</h4>
        <div class="kanban-grid">
          <div v-for="p in pedidos_por_status('INCOMPLETO')" :key="p.ID_PEDIDO" class="tarjeta-pedido">
            <div class="tarjeta-scroll">
               <p>
                <b>Folio:</b> 
                <span class="badge" 
                      :class="{'badge-primary': p.FOLIO_MICROSIP.startsWith('PD'), 
                              'badge-success': p.FOLIO_MICROSIP.startsWith('DA')}">
                  {{ p.FOLIO_MICROSIP }}
                </span>
                <span class="semaforo" :class="calcularPrioridad(p)"></span>
              </p>
              <p><b>Total de productos:</b> {{ get_total_productos(p.PRODUCTOS) }}</p>
              <p><b>Cliente:</b> {{ p.NOMBRE_CLIENTE }}</p>
              <p><b>Dirección:</b> {{ p.CALLE }}</p>
              <p><b>Fecha del pedido:</b> {{ p.FECHA }}</p>
            </div>
            <button class="boton-pedido boton-incompleto" @click="abrir_modal(p)">
              <b>Ver Detalles</b>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Paginación -->
    <div class="paginacion">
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
    <div class="modal-dialog" role="document" style="max-width: 600px;">
      <div class="modal-content" style="max-height: 80vh; display: flex; flex-direction: column;">
        <div class="modal-header">
          <h5 class="modal-title">Folio Microsip #{{ pedido_seleccionado.FOLIO_MICROSIP }}</h5>
        </div>

        <div class="modal-body" style="flex: 1; overflow-y: auto; max-height: 60vh; padding-bottom: 10px;">
            <p class="fw-bold mb-3">
              <b>Orden de prioridad:</b>
              <span 
                class="badge rounded-pill ms-2 align-middle"
                :class="{
                  'bg-danger': pedido_seleccionado.PRIORIDAD === 'ALTO',
                  'bg-warning': pedido_seleccionado.PRIORIDAD === 'MEDIO',
                  'bg-success': pedido_seleccionado.PRIORIDAD === 'BAJO',
                  'bg-dark': !['ALTO', 'MEDIO', 'BAJO'].includes(pedido_seleccionado.PRIORIDAD)
                }"
              >
                <i 
                  class="fas me-2 text-white"
                  :class="{
                    'fa-exclamation-triangle': pedido_seleccionado.PRIORIDAD === 'ALTO',
                    'fa-clock': pedido_seleccionado.PRIORIDAD === 'MEDIO',
                    'fa-check': pedido_seleccionado.PRIORIDAD === 'BAJO',
                    'fa-question': !['ALTO', 'MEDIO', 'BAJO'].includes(pedido_seleccionado.PRIORIDAD)
                  }"
                ></i>
                <span class="text-white">
                  {{ pedido_seleccionado.PRIORIDAD || 'SIN PRIORIDAD' }}
                </span>
              </span>
            </p>
            <p v-if="pedido_seleccionado.STATUS_WEB === 'ENVIADO'" class="mb-2">
              <b>Nivel de eficiencia:</b>
              <span 
                :class="{
                  'badge': true,
                  'badge-success': pedido_seleccionado.EFICIENCIA === 'Eficiente',
                  'badge-danger': pedido_seleccionado.EFICIENCIA === 'Deficiente'
                }"
              >
                {{pedido_seleccionado.EFICIENCIA || 'Aun no se calcula'}}
              </span>
            </p>

           <p class="fw-bold mb-3">
            <b>Horario de recepción:</b>
            <span 
              class="badge rounded-pill ms-2 align-middle"
              :class="{
                'bg-primary': pedido_seleccionado.HORARIO_RECEPCION === 'AM',
                'bg-dark': pedido_seleccionado.HORARIO_RECEPCION === 'PM',
                'bg-warning': !['AM', 'PM'].includes(pedido_seleccionado.HORARIO_RECEPCION)
              }"
            >
              <i 
                class="fas me-2 text-white"
                :class="{
                  'fa-sun': pedido_seleccionado.HORARIO_RECEPCION === 'AM',
                  'fa-moon': pedido_seleccionado.HORARIO_RECEPCION === 'PM',
                  'fa-clock': !['AM', 'PM'].includes(pedido_seleccionado.HORARIO_RECEPCION)
                }"
              ></i>
              <span class="text-white">
                {{ pedido_seleccionado.HORARIO_RECEPCION || 'SIN HORARIO' }}
              </span>
            </span>
          </p>
          <p><b>Cliente:</b> {{ pedido_seleccionado.NOMBRE_CLIENTE }}</p>
          <p><b>Dirección:</b> {{ pedido_seleccionado.CALLE }}</p>
          <p><b>Fecha del pedido:</b> {{ pedido_seleccionado.FECHA }}</p>

          <!-- ✅ Lista de productos -->
          <template v-if="esSoloLectura">
            <p><b>Productos:</b></p>
            <ul>
              <li v-for="prod in pedido_seleccionado.PRODUCTOS" :key="prod.ID">
                {{ prod.NOMBRE_PRODUCTO }} - {{ prod.CANTIDAD_REQUERIDA }}
                {{ parseInt(prod.CANTIDAD_REQUERIDA) > 1 ? 'UNIDADES' : 'UNIDAD' }}
              </li>
            </ul>
          </template>

          <template v-else>
            <p><b>Productos:</b></p>
            <ul>
              <li v-for="prod in pedido_seleccionado.PRODUCTOS" :key="prod.ID">
                {{ prod.NOMBRE_PRODUCTO }} - {{ prod.CANTIDAD_REQUERIDA }}
                {{ parseInt(prod.CANTIDAD_REQUERIDA) > 1 ? 'UNIDADES' : 'UNIDAD' }}
              </li>
            </ul>
          </template>

          <!-- ✅ Mostrar datos de envío si el pedido ya está ENVIADO -->
<div v-if="pedido_seleccionado.STATUS_WEB === 'ENVIADO'" class="mt-4">
  <!-- <p><b>Paquetería:</b> {{ pedido_seleccionado.NOMBRE_PAQUETERIA || 'No disponible' }}</p>
  <p><b>Código de rastreo:</b> {{ pedido_seleccionado.CLAVE_RASTREO || 'No disponible' }}</p>
  <p><b>Fecha de envío:</b> {{ pedido_seleccionado.FECHA_ENVIO || 'No disponible' }}</p> -->
  <!-- <p><b>Peso:</b> {{ pedido_seleccionado.PESO || 'No disponible' }}</p>
  <p><b>Numero de cajas:</b> {{ pedido_seleccionado.NUMERO_CAJAS || 'No disponible' }}</p>
  <p><b>Destino:</b> {{ pedido_seleccionado.DESTINO || 'No disponible' }}</p>
  <p><b>Empresa de logistica:</b> {{ pedido_seleccionado.EMPRESA_LOGISTICA || 'No disponible' }}</p> -->
</div>


          <!-- ✅ CAMPOS EXTRA PARA ENVIOS -->
<div v-if="pedido_seleccionado.STATUS_WEB === 'ENVIADO'" class="mt-4">
  <!-- Paquetería -->
  <div class="form-group">
    <label>Paquetería:</label>
    <select class="form-control" v-model="pedido_seleccionado.NOMBRE_PAQUETERIA">
      <option disabled value="">Seleccionar paquetería</option>
      <option>FedEx</option>
      <option>Estafeta</option>
      <option>DHL</option>
    </select>
  </div>

  <!-- Código de rastreo -->
  <div class="form-group">
    <label>Código de rastreo:</label>
    <input type="text" class="form-control" v-model="pedido_seleccionado.CLAVE_RASTREO"
      placeholder="Ingresa código de rastreo" />
  </div>

  <!-- Fecha de envío -->
  <div class="form-group">
    <label>Fecha de envío:</label>
    <div class="input-group date" id="kt_fecha_completa_picker" data-target-input="nearest">
      <input type="text" class="form-control form-control-sm" id="fecha_completa" placeholder="dd/mm/yyyy" readonly />
      <div class="input-group-append">
        <span class="input-group-text">
          <i class="la la-calendar"></i>
        </span>
      </div>
    </div>
  </div>
</div>

        </div>

        <!-- Footer -->
        <div class="modal-footer"
          style="position: sticky; bottom: 0; background: white; z-index: 10; border-top: 1px solid #ddd;">
          <button type="button" class="btn btn-secondary" @click="cerrar_modal">Cerrar</button>

          <button v-if="pedido_seleccionado.STATUS_WEB === 'INCOMPLETO'" 
          class="btn btn-primary" 
          @click="regresar_a_surtir">
            Regresar a Surtir
          </button>

          <!-- CAMBIAR STATUS -->
          <template v-if="pedido_seleccionado.STATUS_WEB === 'REVISION DE INVENTARIO'">
            <button class="btn btn-primary" @click="cambiar_status_web('INCOMPLETO')">Incompleto</button>
            <button class="btn btn-primary" @click="mover_a_empacar('PREPARACIÓN DE PEDIDO')">Empacar</button>
          </template>

          <template v-else-if="pedido_seleccionado.STATUS_WEB === 'PREPARACIÓN DE PEDIDO'">
            <button class="btn btn-primary" @click="marcar_como_empacado('ENVIADO')">Empacado</button>
          </template>

          <template v-else-if="pedido_seleccionado.STATUS_WEB === 'ENVIADO'">
            <button class="btn btn-primary" @click="marcar_como_enviado('ENVIADO')">Enviar</button>
          </template>

        </div>
      </div>
    </div>
  </div>

  <!-- FIN: CONTENEDOR DEL MODAL DE PEDIDOS (nueva app Vue) -->
</div>
<!-- FIN: CONTENEDOR DEL MODAL DE PEDIDOS (nueva app Vue) -->




