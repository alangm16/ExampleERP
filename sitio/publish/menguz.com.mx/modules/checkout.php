
<div class="page-title-area item-bg-3">
    <div class="container">
        <div class="page-title-content">
            <h2>Checkout </h2>
            <ul>
                <li>
                    <a href="<?=$ref_rel?>inicio">
                        Inicio
                        <i class="fa fa-chevron-right"></i>
                    </a>
                </li>
                <li>Checkout</li>
            </ul>
        </div>
    </div>
</div>

<section class="checkout-area ptb-100" id="vue-content">
    <div class="container">
        <form>
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="billing-details">
                        <h3 class="title">DATOS DE ENVÍO</h3>

                        <p>El tiempo máximo de envío es de 24 horas hábiles.</p>
                        <div class="row">
                            
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Nombre<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.NOMBRE" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Apellidos<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.APELLIDOS" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6">
                                <div class="form-group">
                                    <label>Calle<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.CALLE" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6">
                                <div class="form-group">
                                    <label>Numero exterior<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.NUM_EXTERIOR" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>País / Region</label>
                                    <input type="text" v-model="datosOrden.PAIS" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6">
                                <div class="form-group">
                                    <label>Ciudad / Municipio<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.MUNICIPIO" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Estado<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.ESTADO" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Código Postal<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.CODIGO_POSTAL" class="form-control" @change="checarCodigoPostal()" id="codigo_postal">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Correo electrónico<span class="required">*</span></label>
                                    <input type="email" v-model="datosOrden.EMAIL" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>Teléfono<span class="required">*</span></label>
                                    <input type="text" v-model="datosOrden.TELEFONO" class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group"> 
                                    <label>Notas adicionales (opcional)</label>
                                    <textarea name="notes" v-model="datosOrden.NOTAS_CLIENTE" id="notes" cols="30" rows="5" placeholder="Notas" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-6 col-md-12">
                    <div class="order-details">
                        <h3 class="title">TU PEDIDO</h3>
                        <div class="order-table table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Producto</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="producto in carrito">
                                        <td class="product-name">
                                            <a href="#">{{producto.CANTIDAD}} x {{producto.NOMBRE}}</a>
                                        </td>
                                        <td class="product-total">
                                            <span class="subtotal-amount">{{carritoProductoTotal(producto) | divisa}}</span>
                                        </td>
                                    </tr>
                                    <tr v-if="cupon.CUPON" class="bb-no">
                                        <td class="product-name"><span>Cupón de descuento</span></td>
                                        <td class="product-total">{{(carritoTotal() - carritoTotal(false) ) | divisa}}</td>
                                    </tr>
                                    <tr>
                                        <td class="order-subtotal">
                                            <span>Subtotal</span>
                                        </td>
                                        <td class="order-subtotal-price">
                                            <span class="order-subtotal-amount">{{subtotal | divisa}}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="order-shipping">
                                            <span v-if="tipoEnvio.TIPO_ENVIO != 'Recoger'">Envío: {{tipoEnvio.TIPO_ENVIO}}</span>
                                            <span v-else>Envío: Recoger en tienda</span>
                                        </td>
                                        <td class="shipping-price">
                                            <span>{{tipoEnvio.COSTO_ENVIO | divisa}}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="total-price">
                                            <span>Total</span>
                                        </td>
                                        <td class="product-subtotal">
                                            <span class="subtotal-amount">{{total | divisa}}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="payment-box" id="boton_confirma">
                            <a href="#" class="default-btn" @click="realizarOrden()"  >REALIZAR PEDIDO</a>
                        </div>


                        <!-- <div class="payment-box">
                            <div class="payment-method">
                                <p>
                                    <input type="radio" id="direct-bank-transfer" name="radio-group" checked>
                                    <label for="direct-bank-transfer">Direct Bank Transfer</label>
                                    Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order will not be shipped until the funds have cleared in our account.
                                </p>
                                <p>
                                    <input type="radio" id="paypal" name="radio-group">
                                    <label for="paypal">PayPal</label>
                                </p>
                                <p>
                                    <input type="radio" id="cash-on-delivery" name="radio-group">
                                    <label for="cash-on-delivery">Cash on Delivery</label>
                                </p>
                            </div>
                            <a href="#" class="default-btn">Place Order</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>