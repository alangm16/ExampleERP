
<div class="page-title-area item-bg-3">
	<div class="container">
		<div class="page-title-content">
			<h2>Carrito</h2>
			<ul>
				<li>
					<a href="<?=$ref_rel?>inicio">
						Inicio
						<i class="fa fa-chevron-right"></i>
					</a>
				</li>
				<li>Carrito</li>
			</ul>
		</div>
	</div>
</div>


<section class="cart-area ptb-100">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-md-12">
				<div id="vue-carrito">
					<div class="cart-table table-responsive">
						<div v-if="carrito.length > 0">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th scope="col">Producto</th>
										<th scope="col">Nombre</th>
										<th scope="col">Precio de Unidad</th>
										<th scope="col">Cantidad</th>
										<th scope="col">Total</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="producto in carrito" :key="producto.ID">
										<td class="product-thumbnail">
											<a href="#">
												<img :src="getRutaImagen(producto)" alt="item">
											</a>
										</td>
										<td class="product-name">
											<a href="#">{{producto.NOMBRE}}</a>
										</td>
										<td class="product-price">
											<span class="unit-amount">${{producto.PRECIO}}</span>
										</td>
										<td class="product-quantity">
											<div class="">
												<span class="minus-btn" @click="decrementarCantidad(producto, false)">
													<i class="fa fa-minus"></i>
												</span>
												<input type="number" v-model="producto.CANTIDAD">
												<span class="plus-btn" @click="incrementarCantidad(producto, false)">
													<i class="fa fa-plus"></i>
												</span>
											</div>
										</td>
										<td class="product-subtotal">
											<span class="subtotal-amount">{{carritoProductoTotal(producto) | divisa}}</span>
											<a href="#" class="remove" @click="removeFromCarrito(producto, false)">
											<button class="btn btn-link btn-close" aria-label="button">
												<!-- <i class="fas fa-times"></i> -->
											</button>
											</a>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div v-else>
						<table class="table table-bordered">
								<thead>
									<tr>
										<th scope="col">Tu carrito se encuentra actualmente vacío</th>
									</tr>
								</thead>
							</table>
						</div>
						
					</div>
					<div class="cart-buttons">
						<div class="row align-items-center">
							<div class="col-lg-7 col-sm-7 col-md-7">
								<div class="continue-shopping-box">
									<a @click="guardarYRedireccionar('catalogo')"  class="default-btn">Continuar Comprando</a>
								</div>
							</div>
							<div class="col-lg-5 col-sm-5 col-md-5 text-right">
								<a @click="guardarCarrito(true)" class= "default-btn">Actualizar Carrito</a>
							</div>
						</div>
					</div>
					<!-- <h3>Cupón</h3>
					<ul>
						<li>
								<input v-model="cuponNombre" :disabled="cuponValidar" type="text" style="width:100%" placeholder="Introduce tu cupón aquí..." />
								<p v-if="cuponMsg.length > 0">{{cuponMsg}}</p>
						</li>
						<li>Total <span><b>{{total | divisa}}</b></span></li>
					</ul>
					<div class="d-flex pb-1">
						<button class="default-btn" style="margin:auto;" :disabled="cuponValidar" @click="buscarCupon()">Aplicar</button>
						<button v-show="cuponValidar" class="btn btn-dark btn-outline btn-rounded" @click="reiniciarCupon()">Reiniciar</button>
					</div> -->
					<div class="">
						<div  class="cart-totals " style="margin-top: 20px !important; margin: auto;">
						<h3>Cupón</h3>
							<ul>
								<li>
										<input v-model="cuponNombre" :disabled="cuponValidar" type="text" style="width:100%" placeholder="Introduce tu cupón aquí..." />
										<p v-if="cuponMsg.length > 0">{{cuponMsg}}</p>
								</li>
							</ul>
							<div class="d-flex pb-1">
								<button class="default-btn" style="margin:auto;" :disabled="cuponValidar" @click="buscarCupon()">Aplicar</button>
								<button v-show="cuponValidar" class="btn btn-dark btn-outline btn-rounded" @click="reiniciarCupon()">Reiniciar</button>
							</div>
						</div>
					</div>
					
				</div>
				<div class="row">
				
				<div id="vue-content" class="cart-totals col-sm" style="margin-top: 10px !important; margin-left: auto; margin-right: auto;">
					<h3>Totales en Carrito</h3>
					<ul>
						<li>Subtotal <span>{{subtotal | divisa}}</span></li>
						<!-- <li>Envío</li> -->
						<li v-for="costo in costosEnvioFiltrados">
							<div class="custom-radio">
								<input type="radio" class="custom-control-input" :key="costo.ID" :name="costo.TIPO_ENVIO"
									:value="costo.TIPO_ENVIO" v-model="tipo">
								<label v-if="costo.TIPO_ENVIO != 'Recoger'" @click="selectCustomRadio(costo.TIPO_ENVIO)"
									class="custom-control-label color-dark">Envío {{costo.TIPO_ENVIO}} - {{costo.COSTO_ENVIO | divisa}}</label>
								<label v-else @click="selectCustomRadio(costo.TIPO_ENVIO)"
									class="custom-control-label color-dark">Recoger en tienda - {{costo.COSTO_ENVIO | divisa}}</label>
							</div>
						</li>
						<li>Total <span><b>{{total | divisa}}</b></span></li>
					</ul>
					<div class="d-flex">
						<button class="default-btn" style="margin:auto;" :disabled="carrito.length == 0" @click="guardarYRedireccionar('checkout')">Continuar a Pagar</button>
					</div>
					
				</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if($_GET['W'] >= 991): ?>
	<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>
<?php endif; ?>
<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
-webkit-appearance: none;
margin: 0;
}

input[type=number] { -moz-appearance:textfield; }
</style>