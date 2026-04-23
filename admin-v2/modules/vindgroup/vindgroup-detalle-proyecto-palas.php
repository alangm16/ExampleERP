<!-- Subheader -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2 text-muted font-weight-bold mr-5"><?php echo $_REQUEST["nombre_proyecto"]?></h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input id="busqueda" v-on:keyup.enter="buscar" v-model="busqueda" type="text" placeholder="Busca por nombre de aerogenerador" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre del aerogenerador a buscar">
                    </div>
                </div>

                <!-- <div class="mx-2" style="width: 180px;">
                    <select  id="filtroBanco" class="ml-2 form-control form-control-sm form-control-solid h-25" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione para filtrar los resultados">
                        <option value="" >Seleccione una opción</option>
                    </select>
                </div> -->
                <a class="btn btn-light-primary btn-sm btn-hover-bg-default mx-3 font-weight-bold" @click="buscar()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
            </div>
        </div>
        <!-- End of Info -->
        <!-- Start of Toolbar -->
        
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid py-2">
    <div class="container-fluid">
        <div class="card card-custom card-body">
            <div class="card-body w-100">
                <div class="table-responsive">
                    <!-- Start of Table Content -->
                    <table class="table table-head-custom">
                        <thead>
                            <tr>
                                <th>Aerogenerador</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Progreso</th>
                                <th colspan="3" class="text-center">Palas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="proyecto_palas.length > 0">
                                <tr v-for="(p, index) in proyecto_palas" role="row" class="odd">
                                    <td>{{ p.NOMBRE }}</td>
                                    <!-- definir un tamaño para esta columna -->
                                    <td class="d-flex justify-content-center">
                                        <span v-if="p.PROGRESO == 100" class="label label-inline label-light-success font-weight-bold">COMPLETADO</span>
                                        <span v-else-if="p.PROGRESO > 0 && p.PROGRESO < 100 || p.NO_REPARACIONES > 0" class="label label-inline label-light-warning font-weight-bold">EN PROCESO</span>
                                        <span v-else class="label label-inline label-secondary font-weight-bold">POR INICIAR</span>
                                    </td>

                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" :style="`width: ${p.PROGRESO}%`" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" :class="p.PROGRESO == 100 ? 'bg-success' : 'bg-warning'"
                                            >{{ p.PROGRESO > 10 ? p.PROGRESO+'%' : ""  }}</div>
                                        </div>
                                    </td>
                                    
                                    <td class="text-center" v-if="p.NO_PALAS > 0" v-for="(pala, index) in p.PALAS">
                                        <button @click="ver_pala(pala.ID, pala.NOMBRE, p.ID_AEROGENERADOR)"class="btn btn-sm btn-default font-weight-bold mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver detalles de la pala" :class="pala.STATUS == '1' ? 'btn-text-warning btn-hover-warning' : pala.NUMERO_REPARACIONES > 0 ? 'btn-text-primary btn-hover-primary' : 'btn-text-emphasis btn-hover-emphasis'">
                                            Ver pala: {{ pala.NOMBRE }}
                                        </button>
                                    </td>
                                    <td class="text-center" v-else colspan="14">
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Sin palas: contacte a su administrador</h5>
                                    </td>
                                    
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="14" class="text-center">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                    </td>
                                </tr>
                            </template>

                        </tbody>
                    </table>
                    <!-- End of Table Content -->

                    <!-- Start of Pagination -->
                    <div v-if="proyecto_palas.length > 0" class="col-12">
                        <!--begin::Pagination-->
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                            <div class="d-flex flex-wrap py-2 mr-3">
                                <div class="ml-2 my-auto">
                                    Ver
                                </div>
                                <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-3">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option :value="null">Todos</option>
                                            <option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                            </div>
                        </div>
                        <!--end:: Pagination-->
                    </div>

                </div>
            </div>
            
        </div>
    </div>
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_aerogenerador" name="id_aerogenerador" value="">
        <input type="hidden" id="pala" name="pala" value="">
	</form>
	<!-- Fin form -->
</div>

<!-- Modal para ver detalles de la pala -->
<div class="modal fade" id="modal-ver-palas" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Pala: {{ nombre_pala}} ({{ id_pala }})</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body px-0">
                <div class="container">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="my-5 font-weight-bold text-dark">Lista de daños</h4>
                        <button @click="agregar_danio()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2 justify-content-right" data-toggle="tooltip" data-placement="top" data-original-title="Agrega un nuevo daño a un aerogenerador"> Agregar daño </button>
                    </div>
                    <div class="separator separator-dashed mb-8"> </div>
                    <div class="row justify-content-center" style="height: 52vh!important; max-height: 52vh!important; overflow: auto;" v-if="danios.length > 0">
                        <div v-for="(danio, index) in danios" class="pb-5 col-xxl-4 col-lg-6 col-md-12 col-sm-12">
                            <div class="card card-custom bg-grey-100">
                                
                                <div class="card-header ribbon ribbon-top" style="min-height: 10px;">
                                <div class="ribbon-target bg-primary" style="top: -2px; right: 20px;" :class="danio.STATUS == 'EN PROCESO' ? 'bg-warning' : 'bg-success'">
                                    {{danio.STATUS}}
                                </div>
                                    <h3 class="card-title h5">
                                        Daño general
                                    </h3>
                                    </div>
                                <div class="card-body px-0">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold text-muted">
                                                Núm. reparación:
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold d-flex align-items-center">
                                                 {{danio.ID}}
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold text-muted">
                                                Tipo de reparación:
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold d-flex align-items-center">
                                                 {{danio.TIPO_REPARACION}}
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold text-muted">
                                                Categoría:
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 font-weight-bold d-flex align-items-center">
                                                 {{danio.CATEGORIZACION_DANIOS}}
                                            </div>
                                        </div>
                                        <div class="row d-flex justify-content-center">
                                            <h5 class="font-weight-bold mt-5 ">
                                                Acciones
                                            </h5>
                                        </div>
                                        <div class="row d-flex justify-content-center">
                                            <!-- Agregar 3 botones para editar, imprimir y eliminar -->
                                            <button class="btn btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Firmar" @click="firmar_completo(danio.ID, danio.ID_COMPONENTE_AEROGENERADOR, danio.ID_PROYECTO)" :class="danio.STATUS == 'EN PROCESO'? 'btn-light-warning' : 'btn-light-success'" v-if="danio.COMPLETADO && danio.STATUS != 'FINALIZADO'  && (danio.FIRMA_TECNICO == null  || danio.FIRMA_TECNICO == 'null')" >
                                                <i class="fas fa-signature"></i>
                                            </button>
                                            <button class="btn btn-sm btn-icon mr-2" :class="danio.STATUS == 'EN PROCESO' ? 'btn-light-warning' : ''" v-else disabled>
                                                <i class="fas fa-signature"></i>
                                            </button>
                                            <button class="btn btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Editar" @click="editar_danio(danio.ID)" :class="danio.STATUS == 'EN PROCESO' ? 'btn-light-warning' : ''" v-if="danio.STATUS != 'FINALIZADO'">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button class="btn btn-sm btn-icon mr-2" :class="danio.STATUS == 'EN PROCESO' ? 'btn-light-warning' : ''" v-else disabled>
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button class="btn btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Ver reporte" @click="ver_reporte_pdf(danio.ID, danio.ID_COMPONENTE_AEROGENERADOR, danio.ID_PROYECTO)" :class="danio.STATUS == 'EN PROCESO' ? 'btn-light-warning' : 'btn-light-success'">
                                                <i class="fas fa-file-pdf"></i>
                                            </button>
                                            <!-- <button class="btn btn-sm btn-icon btn-light-danger mr-2" data-toggle="tooltip" data-placement="top" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <template v-else >
                        <tr style="height: 52vh!important; max-height: 52vh!important;" class="d-flex justify-content-center align-items-center">
                            <td colspan="14" class="text-center">
                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado un daño a la pala</h5>
                            </td>
                        </tr>
                    </template>
                    
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-ver-pdf" tabindex="-1" data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Ver pdf</h1>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <i aria-hidden="true" class="ki ki-close"></i>
            </button>
        </div>
        <div class="modal-body">
            <!-- IFRAME PDF PREVIEW -->
            <iframe id="iframePreviewPdf" width="100%" height="650"></iframe>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-primary font-weight-bold" @click="downloadPdf()">Descargar</button>
            <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
        </div>
        </div>
    </div>
</div>

<?= $_REQUEST['id'] ? '<script>var global_id_proyecto = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>