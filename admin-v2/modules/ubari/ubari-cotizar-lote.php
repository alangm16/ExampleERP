<!--begin::Content-->
<style>
@media print {
  .boton-imprime-cotizacion, .tooltip, .toast, #kt_subheader {
    display: none;
  }
  .footer, #kt_header_mobile_topbar_toggle {
  	visibility: hidden;
  }
}
</style>
<div id="vue_content">
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Cotización</h5>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center" >
			<!--begin::Actions-->
			<a onclick="window.print();" class="btn btn-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Imprimir cotización">
				<i class="flaticon2-printer"></i>
			</a>
			
			<a @click="generar_cotizacion" :disabled="!configuracion" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar cotización">
				<i class="fas fa-calculator"></i>
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="cotizacion">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Page Layout-->
			<div class="d-flex flex-row">
				<!--begin::Aside-->
				<div class="flex-column offcanvas-mobile w-300px w-xl-325px" id="kt_profile_aside">
					<!--begin::List Widget 17-->
					<div class="card card-custom gutter-b">
						<!--begin::Header-->
						<div class="card-header border-0 pt-5">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label font-weight-bolder text-dark">Datos para cotización</span>
								<span class="text-muted mt-3 font-weight-bold font-size-sm">Ubari Cloud</span>
							</h3>
							<div class="card-toolbar">
								<!-- <div class="dropdown dropdown-inline">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-right" style="">
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="#" @click="generar_cotizacion" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-drop"></i>
													</span>
													<span class="navi-text">Generar cotización</span>
												</a>
											</li>
										</ul>
									</div>
								</div> -->
							</div>
						</div>
						<!--end::Header-->
						<!--begin::Body-->
						<div class="card-body pt-4">
							<!--begin::Container-->
							<div>
								<!--begin::Item-->
								<div class="d-flex align-items-center mb-4">
									<!--begin::Info-->
									<div class="d-flex flex-column w-100">
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Lotes registrados</label>
											<select class="form-control" @change="mostar_datos_lote" v-model="lote_selected">
												<option disabled :value="{selected: ''}">Elige un lote</option>
												<option v-for="lote in lotes" :value="{selected: lote.ID}">
													{{lote.NOMBRE}}
												</option>
											</select>
											<span v-if="area" class="text-muted font-weight-bold font-size-sm pb-4">
												Area del Lote: {{formatear_numero(area)}} m<sup>2</sup>
											</span>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Precio por m<sup>2</sup></label>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">$</span>
												</div>
												<input type="text" v-model="precio" disabled @keyup="precio = this.event.target.value;" class="form-control txt-moneda"/>
											</div>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Apartado</label>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">$</span>
												</div>
												<input type="text" v-model="apartado" disabled @keyup="apartado = this.event.target.value;" class="form-control txt-moneda"/>
											</div>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Enganche</label>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">%</span>
												</div>
												<input type="text" v-model="enganche" disabled @keyup="enganche = this.event.target.value;" class="form-control txt-porcentaje"/>
											</div>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Anualidad 1</label>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">%</span>
												</div>
												<input type="text" v-model="anualidad1" disabled @keyup="anualidad1 = this.event.target.value;" class="form-control txt-porcentaje"/>
											</div>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Anualidad 2</label>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">%</span>
												</div>
												<input type="text" v-model="anualidad2" disabled @keyup="anualidad2 = this.event.target.value;" class="form-control txt-porcentaje"/>
											</div>
										</div>
										<div class="form-group">
											<label class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">Promociones</label>
											<select class="form-control" v-model="op_promocion">
												<option :value="{tipo: '', valor: '0'}"> Ninguna</option>
												<option v-for="promocion in promociones" :value="{tipo: promocion.TIPO_PROMOCION, valor: promocion.VALOR_PROMOCION}">
													{{promocion.TIPO_PROMOCION === "valor" ? "$ " + formatear_numero(promocion.VALOR_PROMOCION) : formatear_numero(promocion.VALOR_PROMOCION) + " % descuento"}}
												</option>
											</select>
										</div>
										<div class="form-group">
											<button  @click="generar_cotizacion" :disabled="!configuracion" class="btn btn-success btn-lg btn-block"><span class="fas fa-calculator mr-4"></span>Generar cotización</button>
										</div>
									</div>
									<!--end::Info-->
								</div>
								<!--end::Item-->
							</div>
							<!--end::Container-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::List Widget 17-->
				</div>
				<!--end::Aside-->
				<!--begin::Layout-->
				<div class="flex-row-fluid ml-lg-8">
					<!--begin::Card-->
					<div class="card card-custom gutter-b">
						<div class="card-body p-0">
							<!-- begin: Invoice-->
							<!-- begin: Invoice header-->
							<div class="row justify-content-center py-8 px-8 pb-4 pt-md-24 pb-md-10 px-md-0">
								<div class="col-md-10">
									<div class="d-flex justify-content-between align-items-md-center pb-10 pb-md-20 flex-column flex-md-row">
										<h1 class="display-4 font-weight-boldest mb-10">Cotización</h1>
										<div class="d-flex flex-column align-items-md-end px-0">
											<!--begin::Logo-->
											<!-- <h4 class="display-6 font-weight-boldest mb-5">Ubari</h4> -->				
											<span class="d-flex flex-column align-items-md-end">
												<img class="mb-5" src="assets/images/Logo Negro.png" style="width:25%">
											</span>
										</div>
									</div>
									<div class="border-bottom w-100"></div>
									<div class="d-flex justify-content-between pt-6">
										<div class="d-flex flex-column flex-root">
											<span class="font-weight-bolder mb-2">Fecha de cotización</span>
											<span class="opacity-70">{{fecha_cotizacion}}</span>
										</div>
										<div class="d-flex flex-column flex-root">
											<span class="font-weight-bolder mb-2">Datos de lote</span>
											<span v-if="area && nombre" class="opacity-70">Nombre: {{nombre}}<br>Area: {{formatear_numero(area)}} m<sup>2</sup></span>
										</div>
										<div class="d-flex flex-column flex-root">
											<span class="font-weight-bolder mb-2">Datos de contacto</span>
											<span class="opacity-70">Ubari dirección</span>
											<span class="opacity-70">Ubari Teléfono</span>
											</span>
										</div>
									</div>
								</div>
							</div>
							<!-- end: Invoice header-->
							<!-- begin: Invoice body-->
							<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
								<div class="col-md-10">
									<div class="table-responsive">
										<table class="table">
											<thead>
												<tr>
													<th class="pl-0 font-weight-bold text-muted text-uppercase">Fechas</th>
													<th class="text-right font-weight-bold text-muted text-uppercase">Pago</th>
													<th class="text-right font-weight-bold text-muted text-uppercase">Capital</th>
													<th class="text-right font-weight-bold text-muted text-uppercase">Intereses</th>
													<th class="text-right font-weight-bold text-muted text-uppercase">Total</th>
													<th class="text-right pr-0 font-weight-bold text-muted text-uppercase">
														Saldo Proyectado
													</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="(fila,i) in filas_principales" class="font-weight-bold border-bottom-0">
													<td colspan="2" class="border-top-0 border-0 pl-0 pt-7 text-center font-weight-boldest" v-bind:class="[ fila.nombre === 'Promoción' ? 'text-success':'' ]">
														{{fila.nombre}}
													</td>
													<td class="border-top-0 text-right pt-7 align-middle">
														{{fila.nombre === "Promoción" && fila.capital > 0 ? '-':''}}${{formatear_numero(fila.capital)}}
													</td>
													<td class="border-top-0 text-right pt-7 align-middle">
														${{formatear_numero(fila.intereses)}}
													</td>
													<td class="border-top-0 text-right pt-7 align-middle" v-bind:class="[ fila.nombre === 'Promoción' ? 'font-weight-bolder text-underline':'']">
														${{formatear_numero(fila.total_de_un_pago)}}
													</td>
													<td class="text-primary border-top-0 text-right pt-7 align-middle">
														${{formatear_numero(fila.saldo_proyectado)}}
													</td>
												</tr>
												<tr v-for="fila in filas_pago_por_mes" class="font-weight-bold border-bottom-0">
													<td class="border-top-0 pl-0 py-4">
														{{fila.fecha}}
													</td>
													<td class="border-top-0 text-right py-4 align-middle text-center">
														{{fila.pago}}
													</td>
													<td class="border-top-0 text-right py-4 align-middle">
														${{formatear_numero(fila.capital)}}
													</td>
													<td class="border-top-0 text-right py-4 align-middle">
														${{formatear_numero(fila.intereses)}}
													</td>
													<td class="border-top-0 text-right py-4 align-middle">
														${{formatear_numero(fila.total_de_un_pago)}}
													</td>
													<td class="text-primary border-top-0 py-4 text-right align-middle">
														${{formatear_numero(fila.saldo_proyectado)}}
													</td>
												</tr>
												<tr v-if="total_tabla" class="font-weight-bold">
													<td colspan="2" class="border-0 pl-0 pt-7 text-left">
														Total
													</td>
													<td class="border-0 pl-0 pt-7 text-right">
														${{formatear_numero(total_tabla)}}
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- end: Invoice body-->
							<!-- begin: Invoice action-->
							<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
								<div class="col-md-10">
									<div class="d-flex justify-content-between">
										<button type="button" class="btn btn-light-primary font-weight-bold boton-imprime-cotizacion" onclick="window.print();"><span class="fas fa-download mr-3"></span>Descargar cotización</button>
										<button type="button" class="btn btn-primary font-weight-bold boton-imprime-cotizacion" onclick="window.print();"><span class="flaticon2-printer mr-3"></span>Imprimir cotización</button>
									</div>
								</div>
							</div>
							<!-- end: Invoice action-->
							<!-- end: Invoice-->
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Layout-->
			</div>
			<!--end::Page Layout-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>
</div>
<!--end::Content-->
<?= $_REQUEST['id_lote'] ? '<script>var id_lote = '.$_REQUEST['id_lote'].'</script>' : '<script>var id_lote = null </script>'?> 