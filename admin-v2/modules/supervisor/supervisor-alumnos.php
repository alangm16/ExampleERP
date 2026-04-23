<script type="text/javascript">
    <?php
    echo "const email = '" . $_SESSION["usuario"]->EMAIL . "'; ";
    ?>
</script>
<div id="vue-content">
<span>
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center mr-2" style="flex-wrap: nowrap; gap: 1rem;">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-3">Alumnos</h5>
                <input v-model="filtro" type="text" class="form-control form-control-sm" placeholder="Buscar alumno..." style="max-width: 250px;" />
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center"></div>
            </div>

			<!--end::Info-->
			<div class="d-flex align-items-center">
				<button id="btn-reporte-grupal" @click="obtener_progreso_grupal()" class="btn btn-primary font-weight-bold btn-sm mr-3">
					Reporte Grupal
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
</span>

<div class="content d-flex flex-column flex-column-fluid" 
    style="padding: 0px; position: relative; top: 5px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-equipos">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Telefono</th>
                                    <th class="text-center">Instituto</th>
                                    <th class="text-center">Entregas</th>
                                    <th class="text-center">Módulos</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(e, key) in alumnos_filtrados">
                                    <tr role="row" class="odd">
                                        <td class="dtr-control" tabindex="0">{{e.ID}}</td>
                                        <td style="min-width: 20%; text-align:center; max-width: 20%;">{{e.NOMBRE}}</td>
                                        <td style="min-width: 20%; text-align:center; max-width: 20%;">{{e.EMAIL}}</td>
                                        <td style="min-width: 10%; text-align:center; max-width: 10%;">{{e.TELEFONO}}</td>
                                        <td style="min-width: 20%; text-align:center; max-width: 20%;">{{e.INSTITUTO}}</td>
                                        <td style="min-width: 10%; text-align:center; max-width: 10%;">{{ e.PROGRESO_CLASES.TOTAL_CLASES_VISTAS }}/{{ e.PROGRESO_CLASES.TOTAL_CLASES }}</td>
                                        <td style="min-width: 10%; text-align:center; max-width: 10%;">{{ e.PROGRESO_CLASES.TOTAL_MODULOS_VISTOS }}/{{ e.PROGRESO_CLASES.TOTAL_MODULOS }}</td>

                                        <td style="min-width: 10%; text-align:center; max-width: 10%;">
                                            <div class="btn-group dropdown">
                                                <button type="button"
                                                    class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item"
                                                        @click="entregas_alumno(e.ID_USUARIO_PUBLICO)">Ver entregas</a>
                                                    <a class="dropdown-item"
                                                        @click="ver_progreso_alumno(e.ID_WEBINAR_PUBLICO)">Ver progreso</a>
                                                        <a class="dropdown-item" @click="reporte_progreso(e.ID_USUARIO_PUBLICO)">Generar Reporte</a>
                                                        </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap"
                                style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''"
                                        class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)"
                                        v-bind:class="(pagina_actual==1)?'disabled':''"
                                        class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> anterior
                                    </a>

                                    <span class="text-muted ml-20 mr-20 mt-3">Pagina {{pagina_actual}} de
                                        {{total_de_paginas}}</span>

                                    <a @click="mover_pagina(pagina_actual+1)"
                                        v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                        class="btn btn-sm btn-light mr-2 my-1">
                                        siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)"
                                        v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                        class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                            <!--end:: Pagination-->
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
</div>

</div>


<?=
    // BÃºsqueda
    $_REQUEST['b'] ? '
	<script>var global_busqueda = "' . $_REQUEST['b'] . '"</script>' : '
	<script>var global_busqueda = null; </script>'
    ?>

<?=
    // PaginaciÃ³n
    $_REQUEST['p'] ? '
	<script>var global_pagina = ' . $_REQUEST['p'] . '</script>' : '
	<script>var global_pagina = 1; </script>'
    ?>