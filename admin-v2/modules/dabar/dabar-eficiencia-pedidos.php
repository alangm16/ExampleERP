<style>
 .legend-dot {
  display: inline-block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  margin-right: 6px;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: 25% 75%;
  gap: 20px;
  width: 100%;
}

.card-resumen, .card-grafica {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  padding: 25px;
  height: 100%;
  width: 100%;
}

@media (max-width: 768px) {
  .dashboard-grid {
    grid-template-columns: 100%;
  }
}
</style>
<div id="vue-app-eficiencia" v-cloak>
  <!-- Subheader con Filtro -->
  <div class="subheader py-2 py-lg-4 subheader-solid">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filtrado</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>

        <!-- 📅 Selector de fechas -->
        <div class="d-flex align-items-center ml-5" style="gap: 10px;">
          <div class="input-group input-group-sm date" id="kt_fecha_inicio_picker_eficiencia" data-provide="datepicker">
            <input type="text" id="fecha_inicio_eficiencia" class="form-control form-control-solid" placeholder="Mes/Año (MM/YYYY)">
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

  <!-- Cuerpo del dashboard -->
  <div class="container-fluid py-10">
    <div class="dashboard-grid">
      <!-- RESUMEN -->
      <div class="card-resumen">
        <template v-if="mostrar_resumen_total_anual">
          <h1 class="fw-bolder mb-2" style="font-size: 3rem;"><b>{{ total_eficiente + total_deficiente }}</b></h1>
          <h1 class="fw-bolder mb-2" style="font-size: 1.5rem;">pedidos totales</h1>
          <hr>
          <div class="mt-4">
            <h6 class="fw-bolder mb-2 text-center"><b>EFICIENCIA:</b></h6>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="d-flex align-items-center">
                <div class="legend-dot" style="background-color: #28a745;"></div>
                <div><b>{{ total_eficiente }}</b> EFICIENTE</div>
              </div>
              <div class="d-flex align-items-center">
                <div class="legend-dot" style="background-color: #dc3545;"></div>
                <div><b>{{ total_deficiente }}</b> DEFICIENTE</div>
              </div>
            </div>
          </div>
        </template>
        <template v-else>
          <h1 class="fw-bolder mb-2" style="font-size: 3rem;"><b>{{ resumen_mensual_filtrado.total_1 }}</b></h1>
          <h1 class="fw-bolder mb-2" style="font-size: 1.5rem;">pedidos en {{ resumen_mensual_filtrado.mes_1 }}</h1>
          <hr>
          <div class="mt-4">
            <h6 class="fw-bolder mb-2 text-center"><b>EFICIENCIA:</b></h6>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="d-flex align-items-center">
                <div class="legend-dot" style="background-color: #28a745;"></div>
                <div><b>{{ eficiencia_mes_1.Eficiente || 0 }}</b> EFICIENTE</div>
              </div>
              <div class="d-flex align-items-center">
                <div class="legend-dot" style="background-color: #dc3545;"></div>
                <div><b>{{ eficiencia_mes_1.Deficiente || 0 }}</b> DEFICIENTE</div>
              </div>
            </div>
          </div>
        </template>
      </div>

      <!-- GRÁFICA -->
      <div class="card-grafica">
        <h5 class="fs-4 fw-semibold mb-3">Distribución mensual por eficiencia en {{ anio }}</h5>
        <div id="grafica_eficiencia_envios" class="w-100" style="height: 450px;"></div>
        <div class="d-flex justify-content-center align-items-center mb-2 mt-4">
          <div class="d-flex align-items-center mr-4">
            <span class="legend-dot" style="background-color: #28a745;"></span>
            <span class="fw-bold text-dark">Eficiente</span>
          </div>
          <div class="d-flex align-items-center ml-4">
            <span class="legend-dot" style="background-color: #dc3545;"></span>
            <span class="fw-bold text-dark">Deficiente</span>
          </div>
        </div>
        <div v-if="!mostrar_resumen_total_anual" class="d-flex justify-content-center align-items-center mb-2">
          <div class="d-flex align-items-center mr-4">
            <span class="legend-dot" style="background-color: #3699FF;"></span>
            <span class="fw-bold text-dark">{{ resumen_mensual_filtrado.mes_1 }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
