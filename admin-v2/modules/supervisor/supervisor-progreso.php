<div id="vue-content">
    <span>
        <div class="subheader py-2 py-lg-4 subheader-solid">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Info-->
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Progreso: {{alumno_info.nombre_alumno}}</h5>
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                    <div class="d-flex align-items-center">
                    </div>
                </div>
                <!--end::Info-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                </div>
                <!--end::Toolbar-->
            </div>
        </div>
    </span>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                        <div class="d-flex flex-row w-100">
                            <div
                                class="col-md-6 col-12 col-lg-6 col-sm-12 m-4 d-flex flex-column justify-content-center p-4">
                                <div id="entregas-chart" class="d-flex justify-content-center">

                                </div>
                                <div class="d-flex justify-content-center align-items-end h-100">
                                    <h5 class="text-dark font-weight-bold mt-2 mb-2">Entregas realizadas</h5>

                                </div>
                            </div>
                            <div class="col-md-6 col-12 col-lg-6 col-sm-12 m-4 d-flex flex-column justify-content-center p-4">
                                <div id="modulos-chart" class="d-flex justify-content-start">

                                </div>
                                <div class="d-flex justify-content-center align-items-end h-100">
                                    <h5 class="text-dark font-weight-bold mt-2 mb-2">Módulos completados</h5>

                                </div>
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
    $_REQUEST['id_alumno'] ? '
	<script>var id_alumno = "' . $_REQUEST['id_alumno'] . '"</script>' : '
	<script>var id_alumno = null; </script>'
    ?>