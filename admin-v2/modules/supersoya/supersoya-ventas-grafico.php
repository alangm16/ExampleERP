<style>
    .now-wrap-th {
        white-space: nowrap;
    }

    thead tr:nth-child(1) th {
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .td-hover:hover {
        cursor: pointer;
    }

    #first_table::-webkit-scrollbar {
        display: none;
    }

    table th,
    table td {
        font-size: 12px !important;
        vertical-align: middle;
    }
    #table-ordenes.table-striped tbody tr:nth-of-type(odd){
        background-color: #f9fafc;
    }
	/*Ajuste de filtros*/
	@media (max-width: 1980px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">({{id}}) {{IDESC}}</span>
				</div>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<div class="max-w-300px mt-0 mb-2 mr-1">
					<select class="form-control selectpicker" v-model="select_rango">
						<option :value = "{selected: 'd'}">Día</option>
						<option :value = "{selected: 's'}">Semana</option>
						<option :value = "{selected: 'm'}">Mes</option>
						<option :value = "{selected: 'a'}">Año</option>
					</select>
				</div>
				<div class="max-w-300px mt-0 mb-2">
					<select class="form-control selectpicker" v-model="select_mostrar">
						<option :value = "{selected: 'u'}">Unidad</option>
						<option :value = "{selected: 'v'}">Valor</option>
					</select>
				</div>
				<!--begin::Data range-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2 mr-1" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
				<div class="max-w-300px mt-0 mb-2">
					<select v-model="tienda" v-cloak class="form-control datatable-input">
						<option value="#">Selecciona una tienda</option>
						<option value="t">Todas</option>
						<option v-for="i_tienda in tiendas" :value="i_tienda.TCLAVE">{{i_tienda.TNOMBRE}}</option>
					</select>
				</div>
				<!--end::Data range-->
				<a href="#" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtener_ventas_del_producto" id="botonBuscar">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
			</div>
            <!--end::Info-->
			<!--begin::Toolbar-->
			<!-- <div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!-- <a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-outline-primary btn-hover-primary mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					Descargar
				</a> -->
				<!--end::Actions-->
			<!-- </div> --> 
			<!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-truck"></i>
									</span>
									<span class="nav-text font-size-lg">Ventas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-kardex&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Kardex</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-controles&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-keyboard"></i>
									</span>
									<span class="nav-text font-size-lg">Controles</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-precio&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-money-check-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Precio</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-existencias-productos&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-boxes"></i>
									</span>
									<span class="nav-text font-size-lg">Existencias</span>
								</a>
							</li>
                            <li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas la-chart-pie"></i>
									</span>
									<span class="nav-text font-size-lg">Graficos</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--Begin::Flex-->
				<div class="card-body p-7" id="card-body">
							<div class="row">
								<div class="col-xl-2"></div>
								<div class="col-xl-8">
									<div id="chart">
									</div>
								</div>
							</div>
							<!-- <div v-if="existenElementos"></div> -->
							<!-- <div v-else class="alert alert-light" role="alert">No hay ventas disponibles para la fecha elegida</div> -->
						</div>
				<!--end::Flex-->
            </div>
			<!--end::Card-->
        </div>
		<!--end::Container-->
    </div>
	<!--end::Entry-->
</div>
<?= $_REQUEST['iclave'] ? '<script>var id = '.$_REQUEST['iclave'].';</script>' : '<script>var id = null; </script>'?>