<style>
  .legend-dot {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 6px;
  }

  #grafica_status_mensual {
    height: 450px;  /* Aumentada la altura */
    margin-bottom: 0 !important;
    width: 100%;
  }

  .apexcharts-canvas {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
  }

  /* Estructura para 75% gráfica - 25% resumen */
  .dashboard-grid {
    display: grid;
    grid-template-columns: 25% 75%;  /* Relación exacta 25-75 */
    gap: 20px;
    width: 100%;
  }
  
  .card-resumen {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    padding: 25px;
    height: 100%;
  }
  
  .card-grafica {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    padding: 25px;
    height: 100%;
    width: 100%;
  }

  @media (max-width: 768px) {
    .dashboard-grid {
      grid-template-columns: 100%;  /* Stack en móviles */
    }
  }
</style>

<div>
  <!-- INICIA: Subheader visual (solo diseño) -->
  <div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filtrado</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>

        <!-- 📅 Fechas: Selector de MES/AÑO estilo Metronic -->
        <div class="d-flex align-items-center ml-5" style="gap: 10px;">
          <div class="input-group input-group-sm date" id="kt_fecha_inicio_picker">
            <input type="text" id="fecha_inicio" class="form-control" placeholder="Inicio (MM/YYYY)" readonly>
            <div class="input-group-append">
              <span class="input-group-text"><i class="la la-calendar"></i></span>
            </div>
          </div>

          <div class="input-group input-group-sm date" id="kt_fecha_fin_picker">
            <input type="text" id="fecha_fin" class="form-control" placeholder="Fin (MM/YYYY)" readonly>
            <div class="input-group-append">
              <span class="input-group-text"><i class="la la-calendar"></i></span>
            </div>
          </div>

          <button class="btn btn-light-primary btn-sm font-weight-bold" @click="filtrar_por_fechas">
            Filtrar
          </button>
        </div>
      </div>
    </div>
  </div>
  <!-- TERMINA: Subheader de la vista con Filtro -->

  <!-- INICIA: Cuerpo de la vista -->
  <div id="vue-app">
    <div class="container-fluid py-10">
      <div class="dashboard-grid"> <!-- Nuevo contenedor grid -->
        
        <!-- TARJETA DE RESUMEN -->
        <div class="card-resumen">
          <template v-if="mostrar_resumen_total_anual">
            <h1 class="fw-bolder mb-2" style="font-size: 3rem;"><b>{{ total_anual }}</b></h1>
            <h1 class="fw-bolder mb-2" style="font-size: 1.5rem;">pedidos totales</h1>
            <hr>
            <div class="mt-4">
              <!-- Secciones de cotizaciones, pedidos y facturación -->
              <h6 class="fw-bolder mb-2 text-center"><b>COTIZACIONES:</b></h6>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #fcbf49;"></div>
                  <div><b>{{ total_pendiente }}</b> COTIZACION</div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #a64bf4;"></div>
                  <div><b>{{ total_cerrada }}</b> PEDIDO</div>
                </div>
              </div>
              <div class="text-center mt-2">
                <p class="mb-0">Tasa de Conversión: <b>{{ tasa_conversion_cotizacion_pedido.toFixed(2) }}%</b></p>
              </div>
              <br><br>

              <!-- 🔵 PEDIDOS -->
              <h6 class="fw-bolder mb-2 text-center"><b>PEDIDOS:</b></h6>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #1d4ed8;"></div>
                  <div><b>{{ total_surtido }}</b> SURTIDO</div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #e63946;"></div>
                  <div><b>{{ total_cancelado_pedido }}</b> CANCELADO</div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #28a745;"></div>
                  <div><b>{{ total_enviado }}</b> ENVIADO</div>
                </div>
              </div>
              <div class="text-center mt-2">
                <p class="mb-0">Tasa de Conversión a Facturado: <b>{{ tasa_conversion_pedido_facturado.toFixed(2) }}%</b></p>
                <p class="mb-0">Tasa de Cancelación: <b>{{ tasa_cancelacion_pedido.toFixed(2) }}%</b></p>
              </div>
              <br><br>

              <!-- 🔵 FACTURACIÓN -->
              <h6 class="fw-bolder mb-2 text-center"><b>FACTURACIÓN:</b></h6>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #6c757d;"></div>
                  <div><b>{{ total_factura }}</b> FACTURADO</div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #ec4899;"></div>
                  <div><b>{{ total_devolucion }}</b> DEVOLUCIÓN</div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="legend-dot" style="background-color: #ff6f91;"></div>
                  <div><b>{{ total_cancelado_factura }}</b> CANCELADO</div>
                </div>
              </div>
              <div class="text-center mt-2">
                <p class="mb-0">Tasa de Cancelación: <b>{{ tasa_cancelacion_facturacion.toFixed(2) }}%</b></p>
                <p class="mb-0">Tasa de Devolución: <b>{{ tasa_devolucion_facturacion.toFixed(2) }}%</b></p>
              </div>
            </div>
          </template>

          <!-- Mostrar resumen por fechas -->
          <template v-else>
            <h1 class="fw-bolder mb-2" style="font-size: 3rem;"><b>{{ resumen_mensual_filtrado.total_1 }}</b></h1>
            <h1 class="fw-bolder mb-2" style="font-size: 1.5rem;">pedidos en {{ resumen_mensual_filtrado.mes_1 }}</h1>
            <br><br>
            <hr><br>
            <h1 class="fw-bolder mb-2" style="font-size: 3rem;"><b>{{ resumen_mensual_filtrado.total_2 }}</b></h1>
            <h1 class="fw-bolder mb-2" style="font-size: 1.5rem;">pedidos en {{ resumen_mensual_filtrado.mes_2 }}</h1>
            <br>
          </template>
        </div>

        <!-- TARJETA DE GRÁFICA -->
        <div class="card-grafica">
          <h5 class="fs-4 fw-semibold mb-3">Distribución mensual por status</h5>

          <!-- Botones para seleccionar vista de gráfica -->
          <div class="d-flex justify-content-center mb-4">
            <button class="btn btn-light-primary btn-sm font-weight-bold mr-2" @click="set_grafica_view('cotizaciones')"
              :class="{ 'btn-primary': grafica_view === 'cotizaciones' }">
              Cotizaciones
            </button>
            <button class="btn btn-light-primary btn-sm font-weight-bold mr-2" @click="set_grafica_view('pedidos')"
              :class="{ 'btn-primary': grafica_view === 'pedidos' }">
              Pedidos
            </button>
            <button class="btn btn-light-primary btn-sm font-weight-bold" @click="set_grafica_view('facturacion')"
              :class="{ 'btn-primary': grafica_view === 'facturacion' }">
              Facturación
            </button>
          </div>

          <div id="grafica_status_mensual" class="w-100"></div>

          <!-- 🔹 Leyenda intermedia: solo con filtros (gráfica de barras) -->
          <div v-if="!mostrar_resumen_total_anual" class="row text-center mb-3 mt-4">
            <div class="col-6 col-md-3">
              <h6 class="text-primary fw-bold">COTIZACIONES</h6>
            </div>
            <div class="col-6 col-md-3">
              <h6 class="text-primary fw-bold">PEDIDOS</h6>
            </div>
            <div class="col-6 col-md-3">
              <h6 class="text-primary fw-bold">FACTURACIÓN</h6>
            </div>
            <div class="col-6 col-md-3">
              <h6 class="text-primary fw-bold">ENVÍOS</h6>
            </div>
          </div>

          <div v-if="!mostrar_resumen_total_anual" class="d-flex justify-content-center align-items-center mb-2">
            <div class="d-flex align-items-center mr-4">
              <span class="legend-dot" style="background-color: #3699FF;"></span>
              <span class="fw-bold text-dark">{{ resumen_mensual_filtrado.mes_1 }}</span>
            </div>
            <div class="d-flex align-items-center ml-4">
              <span class="legend-dot" style="background-color: #FFA800;"></span>
              <span class="fw-bold text-dark">{{ resumen_mensual_filtrado.mes_2 }}</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
  <!-- TERMINA: Cuerpo de la vista -->
</div>
