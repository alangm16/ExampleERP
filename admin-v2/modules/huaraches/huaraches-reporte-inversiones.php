<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
	$monthStart = date('01/m/Y');;
	$monthEnd = date('t/m/Y');
?>
<style>
div.dataTables_wrapper div.dataTables_filter {
    padding-left: 0 !important;
}

div.dataTables_wrapper div.dataTables_filter input {
    width: 100% !important;
    margin-left: 0 !important;
}

#datatable-inversiones_filter {
    display: flex;
    flex-direction: row;
    width: 100%;
    justify-content: space-between;
}

#datatable-inversiones_filter input {
    margin-left: 10px !important;
}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
    style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();"
                    class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                    data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Reporte de utilidades</h5>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button class="btn btn-primary btn-primary--icon mr-2" @click="all_info_sucursales"
                    v-if="all_sucursales==false">
                    <span>
                        <i class="far fa-building"></i>
                        <span>Todas las sucursales</span>
                    </span>
                </button>
                <button class="btn btn-primary btn-primary--icon mr-2" @click="una_sucursal"
                    v-else-if="all_sucursales==true">
                    <span>
                        <i class="far fa-building"></i>
                        <span>Una sucursal</span>
                    </span>
                </button>
                <div class="dropdown">
                    <button class="btn btn-light-primary dropdown-toggle" type="button"
                        <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?>
                        id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <?php
						foreach ($ubicaciones as $key => $value) {
							$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
							echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
						} 
					?>
                    </div>
                </div>
                &nbsp;
                <!--begin::Dropdown-->
                <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top"
                    data-original-title="Descargar">
                    <button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-download"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" id="export_pdf" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="far fa-file-pdf"></i>
                                    </span>
                                    <span class="navi-text">PDF</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" id="export_excel" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="far fa-file-excel"></i>
                                    </span>
                                    <span class="navi-text">Excel</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Dropdown-->
                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercoud-loanding">
            <img src="assets/images/clevercloud-loader.gif">
        </div>
        <!--begin::Container-->
        <div class="container" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-body pt-md-15 px-md-18">
                    <!--begin: Search Form-->
                    <form class="">
                        <div class="row align-items-center">
                            <div class="col-lg-4 form-group">
                                <label>Rango de fechas:</label>
                                <div class="input-daterange input-group" id="rango_fechas">
                                    <input type="text" class="form-control datatable-input" name="fecha_inicial"
                                        placeholder="Desde" autocomplete="off" value="<?=$monthStart?>" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-ellipsis-h"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control datatable-input" name="fecha_final"
                                        placeholder="Hasta" autocomplete="off" value="<?=$monthEnd?>" />
                                </div>
                            </div>
                            <!-- <div class="col-lg-4 form-group">
								<label>Tipo de pago:</label>
								<select class="form-control datatable-input" v-model="op_tipo_pago">
									<option :value = "{selected: ''}">Todos</option>
									<option :value = "{selected: 'efectivo'}">Efectivo</option>
									<option :value = "{selected: 'tarjeta'}">Tarjeta</option>
									<option :value = "{selected: 'transferencia'}">Transferencia</option>
								</select>
							</div>
							<div class="col-lg-4 form-group">
								<label>Usuario:</label>
								<select class="form-control custom-select" id="select_usuarios" v-model="vendedor" style="width:90%">
								<option value="" >Todos</option>
								<option v-for="usu in usuario" :value=usu.ID >{{usu.NOMBRE}}</option>
							</select>
							</div> -->
                            <div class="col-lg-4 align-self-center">
                                <button class="btn btn-primary btn-primary--icon" @click="actualizar_tabla">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>Buscar</span>
                                    </span>
                                </button>&#160;&#160;
                                <button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
                                    <span>
                                        <i class="la la-close"></i>
                                        <span>Resetear</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable  display nowrap"
                        id="datatable-inversiones">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Adquisición</th>
                                <th>Tipo costo</th>
                                <th>Costo</th>
                                <th>Inversión</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->

</div>