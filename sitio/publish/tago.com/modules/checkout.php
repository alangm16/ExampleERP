 <!-- bredcrumb Area Start-->
 <section class="breadcrumb-area">
     <div class="banner-bg-img"></div>
     <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
     <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
     <div class="container">
         <div class="row justify-content-center">
             <div class="col-lg-8 align-self-center">
                 <div class="banner-inner text-center">
                     <!-- <h3>Checkout
                        </h3> -->
                     <h1>CHECKOUT
                     </h1>
                     <nav aria-label="breadcrumb">
                         <ul class="breadcrumb">
                             <li class="breadcrumb-item"><a href="<?= $rel_rel ?>inicio">Inicio</a></li>
                             <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                         </ul>
                     </nav>
                 </div>
             </div>
         </div>
     </div>
 </section>
 <!-- bredcrumb Area End -->

 <!-- checkout area start -->
 <div class="checkout-area pd-top-120 pd-bottom-120" id="vue-content-checkout">
     <div class="container">
         <div class="row justify-content-center">
             <div class="col-lg-7">
                 <div class="bill-payment-wrap">
                     <h5>Datos de Envío
                     </h5>
                     <form class="default-form-wrap style-2">
                         <div class="row">
                             <div class="col-md-6">
                                 <span class="label">Nombre</span>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.NOMBRE" placeholder="Nombre">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Apellidos</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.APELLIDOS" placeholder="Apellidos">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Email</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.EMAIL" placeholder="Email">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Teléfono</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.TELEFONO" placeholder="Teléfono">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Pais/Region</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.PAIS" placeholder="Pais/Region">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <span class="label">Ciudad</span>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.MUNICIPIO" placeholder="Ciudad">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <span class="label">Calle</span>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.CALLE" placeholder="Calle">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Num.</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.NUM_EXTERIOR" placeholder="Numero">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <span class="label">Código Postal</span>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.CODIGO_POSTAL" placeholder="Código Postal">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <label>Estado</label>
                                 <div class="single-input-wrap">
                                     <input type="text" class="form-control" v-model="datosOrden.ESTADO" placeholder="Estado">
                                 </div>
                             </div>
                         </div>
                     </form>
                 </div>
             </div>
             <div class="col-lg-5">
                 <div class="order-area">
                     <h5 class="title">Tu Orden</h5>
                     <div class="order-product" v-for="producto in productos">
                         <div class="thumb">
                             <img v-bind:src="`<?php echo $global_public_repo; ?>/${producto.IMAGEN}`" alt="img" style="transform: scale(1.5)">
                         </div>
                         <div class="details w-100">
                             <h6 style="display: flex; justify-content: space-between">
                                 <span>
                                     {{producto.NOMBRE}} x{{producto.CANTIDAD}}
                                 </span>
                                 <span>
                                     $ {{producto.CANTIDAD * producto.PRECIO}}
                                 </span>
                             </h6>
                             <ul>
                                 <li><span>Tiempo de preparación: </span>{{producto.TIEMPO}} min.</li>
                                 <li><span>Contenido: </span>{{producto.CONTENIDO}} gr</li>
                             </ul>
                         </div>
                     </div>
                     <ul class="amount">
                         <li>Subtotal<span>${{subtotal}}</span></li>
                         <li v-show="cuponActivo">Descuento ({{descuentoes}})<span>${{total_descuento}}</span></li>
                         <li>Envío<span>${{envio}}</span></li>
                         <li class="total">Total<span>${{parseFloat(total).toFixed(2)}}</span></li>
                     </ul>
                     <!-- <div class="peyment-method">
                            <h6>Check payments</h6>
                            <ul class="card-area">
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                        <label class="form-check-label" for="flexRadioDefault1">
                                        </label>
                                    </div>
                                    <div class="details">
                                        <h6>Credit Cart <img src="assets/img/icon/peyment-card.png" alt="img"></h6>
                                        <p>Pay with visa, Anex, MasterCard, Maestro,Discover and many other credit and debit credit vai paypal</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                                        <label class="form-check-label" for="flexRadioDefault2">
                                        </label>
                                    </div>
                                    <div class="details">
                                        <h6>PayPal <img src="assets/img/icon/paypal-card.png" alt="img"></h6>
                                        <p>Pay easily, fast and secure with PayPal.</p>
                                    </div>
                                </li>
                            </ul>
                        </div> -->
                     <a class="btn btn-secondary w-100" v-on:click="realizarOrden"> CONTINUAR CON EL PAGO</a>

                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- checkout area end -->