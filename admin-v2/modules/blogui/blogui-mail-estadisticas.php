<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" 
            data-toggle="tooltip" data-placement="top" data-original-title="Regresar"> <i class="far fa-caret-square-left"></i>
           </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Estadísticas y Recomendaciones</h5>
        </div>
    </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-estadisticas">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">Intereses del Usuario</h3>
                        </div>
                        <div class="card-body" id="contenedor-estadisticas">
                            <p class="text-center">Cargando estadísticas...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <h3 class="card-title">Artículos Sugeridos (Última Semana)</h3>
                        </div>
                        <div class="card-body" id="contenedor-recomendaciones">
                            <p class="text-center">Buscando recomendaciones...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/custom/blogui-mail-estadisticas.js?v=2"></script>
