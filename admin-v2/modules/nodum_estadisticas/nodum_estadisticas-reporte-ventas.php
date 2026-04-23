<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- INICIA: Subheader de la vista -->
<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Dashboard de ventas</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5 d-flex align-items-center" style="width: 180px;">
					<label class="form-label font-size-sm text-muted mb-0 mr-2">Desde:</label>
					<input v-model="fecha_inicial" @change="actualizar_datos()" type="date" class="form-control form-control-sm">
				</div>
				<div class="ml-3 d-flex align-items-center" style="width: 200px;">
					<label class="form-label font-size-sm text-muted mb-0 mr-2">Hasta:</label>
					<input v-model="fecha_final" @change="actualizar_datos()" type="date" class="form-control form-control-sm">
				</div>
				<div class="ml-3" style="width: 200px;">
					<select v-model="producto_seleccionado" @change="actualizar_datos()" class="form-control form-control-sm">
						<option value="">Todos los productos</option>
						<template v-for="producto in catalogo_productos">
							<option :value="producto.id">{{producto.nombre}}</option>
						</template>
					</select>
				</div>
				<div class="ml-3" style="width: 150px;">
					<select v-model="cupon_seleccionado" @change="actualizar_datos()" class="form-control form-control-sm">
						<option value="">Todos los cupones</option>
						<template v-for="cupon in catalogo_cupones">
							<option :value="cupon">{{cupon}}</option>
						</template>
					</select>
				</div>
				<div class="ml-3" style="width: 150px;">
					<select v-model="tipo_envio_seleccionado" @change="actualizar_datos()" class="form-control form-control-sm">
						<option value="">Todos los envíos</option>
						<option value="envio">Envío</option>
						<option value="pickup">Pick Up</option>
					</select>
				</div>
			</div>
		</div>
		<div class="d-flex align-items-center">
			<a @click="exportar_datos()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para exportar datos" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">Exportar</a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;" v-cloak>
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<!-- INICIA: Métricas principales -->
			<div class="row">
				<div class="col-lg-4">
					<div class="card card-custom gutter-b">
						<div class="card-body">
							<div class="d-flex align-items-center justify-content-between p-4">
								<div class="d-flex align-items-center">
									<div class="symbol symbol-50 symbol-light-primary mr-3">
										<span class="symbol-label">
											<i class="fas fa-dollar-sign text-primary"></i>
										</span>
									</div>
									<div>
										<div class="text-dark-75 font-weight-bolder font-size-h2">${{formatear_numero(estadisticas_generales.ingresos_totales)}}</div>
										<div class="text-muted font-weight-bold mt-2">Ingresos totales</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="card card-custom gutter-b">
						<div class="card-body">
							<div class="d-flex align-items-center justify-content-between p-4">
								<div class="d-flex align-items-center">
									<div class="symbol symbol-50 symbol-light-primary mr-3">
										<span class="symbol-label">
											<i class="fas fa-shopping-cart text-primary"></i>
										</span>
									</div>
									<div>
										<div class="text-dark-75 font-weight-bolder font-size-h2">{{formatear_numero(estadisticas_generales.numero_pedidos)}}</div>
										<div class="text-muted font-weight-bold mt-2">Número total de pedidos</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="card card-custom gutter-b">
						<div class="card-body">
							<div class="d-flex align-items-center justify-content-between p-4">
								<div class="d-flex align-items-center">
									<div class="symbol symbol-50 symbol-light-primary mr-3">
										<span class="symbol-label">
											<i class="fas fa-ticket-alt text-primary"></i>
										</span>
									</div>
									<div>
										<div class="text-dark-75 font-weight-bolder font-size-h2">${{formatear_numero(estadisticas_generales.ventas_cupones)}}</div>
										<div class="text-muted font-weight-bold mt-2">Descuento por uso de cupones</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Métricas principales -->

			<!-- INICIA: Gráfico de tendencia -->
			<div class="row">
				<div class="col-lg-12">
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">Tendencia de ventas</h3>
							</div>
						</div>
						<div class="card-body">
							<canvas id="grafico-tendencia" height="400"></canvas>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Gráfico de tendencia -->

			<!-- INICIA: Gráfico de distribución por producto -->
			<div class="row">
				<div class="col-lg-12">
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">Distribución por producto</h3>
							</div>
						</div>
						<div class="card-body">
							<canvas id="grafico-distribucion" height="400"></canvas>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Gráfico de distribución por producto -->

			<!-- INICIA: Gráfico de cupones -->
			<div class="row">
				<div class="col-lg-12">
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">Impacto de cupones</h3>
							</div>
						</div>
						<div class="card-body">
							<canvas id="grafico-cupones" height="300"></canvas>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Gráfico de cupones -->
                <!-- Tabla oculta para exportar a Excel -->
                <table id="tabla-ventas-export" style="display:none;">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Pedido #</th>
                            <th>Estado</th>
                            <th>Tipo</th>
                            <th>Cliente</th>
                            <th>Tipo de cliente</th>
                            <th>Producto(s)</th>
                            <th>Artículos vendidos</th>
                            <th>Cupón(es)</th>
							<th>Precio de envío</th>
							<th>Total de carrito</th>
							<th>Ventas netas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="venta in datos_exportar">
                            <td>{{ venta.fecha }}</td>
                            <td>{{ venta.pedido }}</td>
                            <td>{{ venta.estado }}</td>
                            <td>{{ venta.tipo }}</td>
                            <td>{{ venta.cliente }}</td>
                            <td>{{ venta.tipo_cliente }}</td>
                            <td>{{ venta.producto }}</td>
                            <td>{{ venta.cantidad }}</td>
                            <td>{{ venta.cupon }}</td>
							<td>{{ venta.Precio_envio }}</td>
							<td>{{ venta.Total_carrito}}</td>
							<td>{{ venta.ventas_netas }}</td>
                        </tr>
                    </tbody>
					<tfoot>
						<tr>
							<td colspan="9" style="font-weight:bold; text-align:right;">TOTALES</td>
							<td style="font-weight:bold;">{{ (totales.precio_envio  ?? 0).toLocaleString('es-MX', {minimumFractionDigits:2, maximumFractionDigits:2}) }}</td>
							<td style="font-weight:bold;">{{ (totales.total_carrito ?? 0).toLocaleString('es-MX', {minimumFractionDigits:2, maximumFractionDigits:2}) }}</td>
							<td style="font-weight:bold;">{{ (totales.ventas_netas  ?? 0).toLocaleString('es-MX', {minimumFractionDigits:2, maximumFractionDigits:2}) }}</td>
						</tr>
					</tfoot>

                </table>
		</div>
	</div>
</div>