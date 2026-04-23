<style>

	th:first-child, td:first-child{
	  	position:sticky;
	  	left:0px;
	}

	table tr:nth-child(even) th:first-child {
		background:#FFFFFF;
	}

	table tr:nth-child(odd) th:first-child {
	    background:#FFFFFF;
	}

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
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
                <!--begin::Header-->
				<div class="d-flex align-items-center">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <select v-model="Tienda" class="form-control datatable-input p-1" >
                                <option value="0" selected disabled>TIENDA</option>
                                <option v-for="tienda in Tiendas" :value="tienda.TCLAVE">{{tienda.TNOMBRE}}</option>
                            </select>
                        </div>
                    </div>
				</div>
			    <!--end::Header-->
			</div>
			<!--end::Details-->
            <div class="d-flex align-items-center">
                <a v-on:click="ajustarInventario" data-toggle="tooltip" data-placement="top" data-original-title="Guardar todos los ajustes" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2"> 
                    <i class="fas fa-save icon-lg"></i>
                    Guardar
                </a>
			</div>
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12">
						<!--start::Card Historial de ventas-->
						<div id="historial_ventas" role="tabpanel" aria-labelledby="historial_ventas">
							<div class="card card-custom" id="card_proveedor">
								<!--begin::Entry-->
								<div class="d-flex flex-column-fluid" v-cloak>
									<!--begin::Container-->
									<div class="container-fluid">
										<!--begin::Card-->
										<div class="card card-custom" id="card_body">
											<div class="flex-wrap border-0 pt-0 pb-0">
												<div class="card-body p-7" id="card-body">
													<div class="row" id="both_tables">
														<div class="col-md-12 pl-0">
															<div class="table-responsive" style="height: 65vh" id="second_table">
																<table class="table" style="height: 25vh">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="now-wrap-th text-center" scope="col">ICLAVE</th>
                                                                            <th class="now-wrap-th text-center" scope="col">DESCRIPCION</th>
                                                                            <th class="now-wrap-th text-center" scope="col">DEPARTAMENTO</th>
                                                                            <th class="now-wrap-th text-center" scope="col">UNIDAD</th>
                                                                            <th class="now-wrap-th text-center" scope="col">PIEZAS</th>
                                                                            <th class="now-wrap-th text-center" scope="col">CANTIDAD</th>
                                                                            <th class="now-wrap-th text-center" scope="col">
                                                                                <a v-on:click="nuevoArticulo" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo articulo">
                                                                                    <i class="far fa-plus-square"></i>
																				</a>
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
																	<tbody>
                                                                        <tr v-for="(Articulo, index) in Articulos" >
                                                                            <td class="now-wrap-th text-center" scope="col"> 
                                                                                <input @keyup.enter="consultarArticulo(Articulo.ICLAVE, index)" v-model="Articulo.ICLAVE" class="form-control datatable-input" placeholder="ICLAVE" /> 
                                                                            </td>
																			<td class="font-size-lg text-center">  
																				{{Articulo.IDESC}}
																			</td>
																			<td class="font-size-lg text-center">  
																				{{Articulo.DEPTO}}
																			</td>
																			<td class="font-size-lg text-center">  
																				{{Articulo.IUNIDAD}}
																			</td>
																			<td class="font-size-lg text-center">  
																				{{Articulo.PIEZAS}}
																			</td>
																			<td class="now-wrap-th text-center" scope="col"> 
                                                                                <input @keyup.enter="verificarValor(index)" v-model="Articulo.CANTIDAD" class="form-control datatable-input" placeholder="CANTIDAD" /> 
                                                                            </td>
																			<td class="now-wrap-th text-center" scope="col"> 
																				<a v-on:click="eliminarArticulo(index)" class="btn btn-danger btn-hover-danger btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="bottom" data-original-title="Eliminar articulo">
                                                                                    <i class="fa fa-trash"></i>
																				</a>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
																</table>
															</div>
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
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
</div>

<?= $_REQUEST['id_proveedor'] ? '<script>var id_proveedor = '.$_REQUEST['id_proveedor'].'</script>' : '<script>var id_proveedor = null </script>'?> 