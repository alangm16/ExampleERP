<style>
body {
	background-size: 100%;
	margin: 0;
	padding: 0;
}
::placeholder {
	color: <?php echo $SECCIONES["Pago"]["color-txt"][0];
	?>;
}
#adress-data {
	padding: 90px;
}
#adress-data form {
	padding-left: 90px;
	padding-right: 90px;
}
.mb-4 {
	margin-bottom: 2rem !important;
}
.mb-9 {
	margin-left: 80px;
	margin-right: 80px;
}
.pedido-resumen-sticky {
	position: sticky;
	top: 6rem;
}
.cart-summary {
	padding: 2.3rem 3rem 3rem 3rem;
	border: 1px solid #000;
	border-radius: 4px;
	line-height: 1;
	background: rgba(255, 255, 255, 0.6);
}
td {
	border-top: 1px solid #000;
	padding: 6px 10px 6px 0;
}
.custom-radio .custom-control-input {
	position: absolute;
	opacity: 0;
	z-index: -1;
}
.custom-checkbox-input {
	width: 1.5rem;
	height: 1.5rem;
}
</style>

<script>
    var step = '<?=$_REQUEST["checkout"]?>';
</script>

<body>
	<!-- Start Bradcaump area -->
	<div class="ht__bradcaump__area bg-image--3">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="bradcaump__inner text-center">
						<h2 class="bradcaump-title">Checkout</h2>
						<nav class="bradcaump-content">
							<a class="breadcrumb_item" href="./inicio">Inicio</a>
							<span class="brd-separetor">/</span>
							<span class="breadcrumb_item active">Checkout</span>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Bradcaump area -->
	<div id="adress-data">
		<div id = "vue-content" >
			<form class="form checkout-form" action="#" method="post"  id="vue-content" >
				<div class="row mb-9">
					<div class="col-lg-7 pr-lg-4 mb-4">
						<h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
							Datos de envío
						</h3>
						<div class="row gutter-sm">
							<div class="col-md-6">
								<label>Nombre completo <span class="text-danger">*</span></label>
								<input v-model="datos_contacto.NOMBRE_CLIENTE" placeholder="Nombre" type="text" class="form-control form-control-md" name="firstname" required="required">
							</div>
							<div class="col-md-6">
								<label>Teléfono <span class="text-danger">*</span></label>
								<input v-model="datos_contacto.TELEFONO" placeholder="Número de Telefono" type="text" class="form-control form-control-md" name="phone" required>
							</div>
						</div>
						<div class="row gutter-sm">
							<div class="col-md-6">
								<label>Correo electrónico <span class="text-danger">*</span></label>
								<input v-model="datos_contacto.EMAIL" placeholder="Email" type="email" class="form-control form-control-md" name="email" required>
							</div>
						</div>
						<div class="form-group">
                                <label class="d-block">
                                    Método de obtención<span class="text-danger">*</span>
                                </label>
                                <select class="form-control" v-model="datos_contacto.TIPO" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago">
                                    <option v-for="tipo in tipos_recepcion" :value="tipo.ID">{{ tipo.TEXTO }}</option>
                                </select>
                                <span class="form-text text-muted">
                                    ¿Cómo quieres recibir tus productos?
                                </span>
                            </div>
						<div v-if="datos_contacto.TIPO == 'ENVÍO'">
							<!-- <div v-if="!recogerTienda"> -->
							<div class="row gutter-sm">
								<div class="col-md-6">
									<label>Estado <span class="text-danger">*</span></label>
									<!-- <input v-model="direccion.ESTADO" placeholder="Estado" type="text" class="form-control form-control-md" name="estate" required="required"> -->
									<select class="form-control" v-model="direccion.ESTADO_COSTO_ENVIO" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un estado">
										<option v-for="estado in estados_costos_envio" :value="estado" >{{estado.ESTADO}} - ({{estado.COSTO_ENVIO | divisa}})</option>
									</select>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Ciudad / Municipio <span class="text-danger">*</span></label>
										<input v-model="direccion.MUNICIPIO" placeholder="Ciudad / Municipio" type="text" class="form-control form-control-md" name="country" required="required">
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row gutter-sm">
									<div class="col-md-6">
										<label>Colonia <span class="text-danger">*</span></label>
										<input v-model="direccion.COLONIA" type="text" placeholder="Colonia" class="form-control form-control-md mb-2" name="street-address-1" required="required">
									</div>
									<div class="col-md-6">
										<label>Calle <span class="text-danger">*</span></label>
										<input v-model="direccion.CALLE" type="text" placeholder="Calle" class="form-control form-control-md mb-2" name="street-address-1" required="required">
									</div>
								</div>
								<div class="row gutter-sm">
									<div class="col-md-6">
										<label>Número exterior <span class="text-danger">*</span></label>
										<input v-model="direccion.NUMERO_EXTERNO" type="text" placeholder="Número exterior" class="form-control form-control-md mb-2" name="street-address-3" required="required">
									</div>
									<div class="col-md-6">
										<label>Número interior (opcional)</label>
										<input v-model="direccion.NUMERO_INTERNO" type="text" placeholder="Número interior" class="form-control form-control-md mb-2" name="street-address-2" required="required">
									</div>
								</div>
							</div>
							<div class="row gutter-sm">
								<div class="col-md-6">
									<label>Entre calle (1): <span class="text-danger">*</span></label>
									<input v-model="direccion.CALLE_1" type="text" placeholder="Entre calle (1)" class="form-control form-control-md mb-2" name="street-address-1" required="required">
								</div>
								<div class="col-md-6">
									<label>Entre calle (2): <span class="text-danger">*</span></label>
									<input v-model="direccion.CALLE_2" type="text" placeholder="Entre calle (2)" class="form-control form-control-md mb-2" name="street-address-1" required="required">
								</div>
							</div>
							<div class="row gutter-sm">
								<div class="col-md-6">
									<label>Código Postal <span class="text-danger">*</span></label>
									<input v-model="direccion.CODIGO_POSTAL" placeholder="Código postal" type="text" class="form-control form-control-md" name="zip" required="">
								</div>
							</div>
							<div class="row gutter-sm">
								<div class="col-md-6 mt-3">
									<label for="order-notes">Referencias <span class="text-danger">*</span></label>
									<textarea v-model="direccion.REFERENCIAS" class="form-control mb-0" id="order-notes" name="order-notes" cols="30" rows="4" placeholder="Referencias para llegar a tu hogar" required="required"></textarea>
								</div>
								<div class="col-md-6 mt-3">
									<label for="order-notes">Indicaciones <span class="text-danger">*</span></label>
									<textarea v-model="direccion.INDICACIONES" class="form-control mb-0" id="order-notes" name="order-notes" cols="30" rows="4" placeholder="Indicaciones para encontrar o identificar mas facil el lugar" required="required"></textarea>
								</div>
							</div>
						</div>
						<div class="row gutter-sm" v-if="datos_contacto.TIPO == 'PICKUP'">
							<div class="col-6">
								<div class="form-group">
									<label class="d-block">
										Elige la sucursal donde deseas recoger tu pedido<span class="text-danger">*</span>
									</label>
									<select class="form-control" v-model="sucursal_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago">
										<option :value="'DEL VALLE'">Del Valle</option>
										<option :value="'TLALPAN'">Tlalpan</option>
									</select>
								</div>
							</div>
						</div>
						<div class="cart-action mb-6" style="padding-top: 20px;">
							<a href="<?php echo $ref_rel; ?>carrito" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto" style="color: white;"><i class="fa fa-shopping-cart"></i>Regresar al carrito</a>
						</div>
					</div>
					<div class="col-lg-5 mb-4 sticky-sidebar-wrapper">
						<div class="cart-summary pedido-resumen-sticky">
							<h3 class="title text-uppercase ls-10">Tu pedido</h3>
							<div class="order-summary text-right">
								<table class="order-table">
									<thead>
										<tr>
											<th colspan="2">
												<b>Producto</b>
											</th>
										</tr>
									</thead>
									<tbody>
										<tr  v-for="producto in carrito">
											<td class="product-name">
												<div class="d-flex">
													<a :href="'./producto/'+ producto.ID_PRODUCTO" target="_blank" class="d-inline-block text-truncate" style="max-width: 250px;">{{producto.NOMBRE_PRODUCTO}}</a>
													<i class="fas fa-times" style="margin-top: 8.5px"></i>
													<span class="product-quantity align-middle">{{ producto.CANTIDAD }}</span>
												</div>
											</td>
											<td class="product-total">{{producto.TOTAL | divisa}}</td>
										</tr>
										<tr class="cart-subtotal bb-no">
											<td>
												<b>Subtotal</b>
											</td>
											<td>
												<b>{{subtotal | divisa}}</b>
											</td>
										</tr>
									</tbody>
									<tfoot>
										<tr class="shipping-methods">
											<td colspan="2" class="text-left">
												<h3 class="title title-simple bb-no mb-1 pb-0 pt-3">Envío
												</h3>
												<h4>Costo del envío - {{ costoenvio | divisa }}</h4>
											</td>
										</tr>
										<tr class="order-total">
											<th>
												<b>Total</b>
											</th>
											<td>
												<b>{{total | divisa}}</b>
											</td>
										</tr>
									</tfoot>
								</table>
								<button type="button" class="btn btn-primary font-weight-bold mt-3" v-on:click="guardar_pedido" :disabled="guardado">Comprar</button>
								<!-- <div class="form-group place-order pt-6">
									<button @click.prevent="realizarOrden()" class="btn btn-dark btn-block btn-rounded">Realizar pedido</button>
								</div> -->
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</body>

<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>
