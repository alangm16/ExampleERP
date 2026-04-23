<!-- Tab Header Starts -->
<header class="container">
    <div class="row">
        <div class="col-lg-12 mt-70 mb-40">
            <div class="tab-accordion cart-tab">
                <div class="tab">
                    <ul class="d-flex justify-content-between">
                        <li class="tab-one <?php if($_REQUEST[e] != 1){echo 'active';} ?>" style="pointer-events: none;"><h4 class="principal">Carrito</h4></li>
                        <li class="tab-second <?php if($_REQUEST[e] == 1){echo 'active';} ?>" style="pointer-events: none;"><h4 class="principal">Datos de envío</h4></li>
                        <li class="tab-three" style="pointer-events: none;"><h4 class="principal">Pagar</h4></li>
                        <li class="tab-four" style="pointer-events: none;"><h4 class="principal">Resumen</h4></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Tab Header End -->
<!-- Tab Content Starts -->
<div class="tab-content-section" ng-controller="checkout_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tab-content">
                    <div class="tab-one-content lost <?php if($_REQUEST[e] != 1){echo 'active current';} ?>">

                        <!-- Cart Section Starts -->
                        <div class="cart-section">
                           <div class="cart-title">
                               <h2 class="principal">Carrito</h2>
                           </div>
                           <div class="qty-price text-center mb-4">
                               <ul>
                                   <li class="right-margin"><h4 class="principal">Cantidad</h4> </li>
                                   <li><h4 class="principal">Precio</h4></li>
                               </ul>
                           </div>

                           <div class="cart-box">
                               <div id="tbody-carrito-checkout">
                                   
                               </div>
                           </div>  
                        </div>
                        <!-- Cart Section End -->                 
                    </div>

                    <div class="tab-second-content lost <?php if($_REQUEST[e] == 1){echo 'active current';} ?>">
                        <!-- Shipping Section Starts -->
                        <div class="shipping-section">
                            <div class="shipping-title">
                                <h2 class="principal">Datos de envío</h2>
                            </div>

                            <div class="shipping-box cart-box">
                                <div class="address-section delivery-section d-md-flex">
                                    <div class="address-left">
                                        <h4 class="principal-bold"><b>Dirección</b></h4>
                                    </div>
                                    <div class="address-right">
                                        
                                        <div class="d-flex form-title">
                                            <h5 class="secundario" style="color: #d39000;">* Campos obligatorios</h5>
                                        </div>
                                        <form action="./pagar" class="mt-40">
                                            <div class="diffrent-input d-md-flex mb-5">
                                                <div class="common-input2">
                                                    <h5 class="secundario">Nombre*</h5>
                                                    <input type="text" class="input-small" name="orden" id="orden" style="display: none;">
                                                    <input type="text" class="input-small" ng-model="obj_orden.NOMBRE"required>
                                                </div>
                                                <div class="common-input2">
                                                    <h5 class="secundario">Apellidos*</h5>
                                                    <input type="text" class="input-large" ng-model="obj_orden.APELLIDOS" required>
                                                </div>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">Teléfono*</h5>
                                                <input type="text" ng-model="obj_orden.TELEFONO" required>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">E-mail*</h5>
                                                <input type="text" ng-model="obj_orden.EMAIL" required>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">País</h5>
                                                <input type="text" value="México" ng-model="obj_orden.PAIS" disabled>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">Estado*</h5>
                                                <select style="height: 50px; width: 521px; background: transparent;" id="billing_country" class="country_to_state country_select ng-valid ng-empty ng-dirty ng-valid-parse ng-touched" autocomplete="country" tabindex="-1" aria-hidden="true" ng-model="obj_orden.ESTADO" required><option value="? object:null ?" selected="selected"></option>
                                                        <option disabled="" value=" -- selecciona una opción -- "> -- selecciona una opción -- </option>
                                                        <option value="Aguascalientes"> Aguascalientes </option>
                                                        <option value="Baja California"> Baja California </option>
                                                        <option value="Baja California Sur"> Baja California Sur </option>
                                                        <option value="Campeche"> Campeche </option>
                                                        <option value="Chihuahua"> Chihuahua </option>
                                                        <option value="Chiapas"> Chiapas </option>
                                                        <option value="Ciudad de México"> Ciudad de México </option>
                                                        <option value="Coahuila"> Coahuila </option>
                                                        <option value="Colima"> Colima </option>
                                                        <option value="Durango"> Durango </option>
                                                        <option value="Estado de México"> Estado de México </option>
                                                        <option value="Guanajuato"> Guanajuato </option>
                                                        <option value="Guerrero"> Guerrero </option>
                                                        <option value="Hidalgo"> Hidalgo </option>
                                                        <option value="Jalisco"> Jalisco </option>
                                                        <option value="Michoacán"> Michoacán </option>
                                                        <option value="Morelos"> Morelos </option>
                                                        <option value="Nayarit"> Nayarit </option>
                                                        <option value="Nuevo León"> Nuevo León </option>
                                                        <option value="Oaxaca"> Oaxaca </option>
                                                        <option value="Puebla"> Puebla </option>
                                                        <option value="Querétaro"> Querétaro </option>
                                                        <option value="Quintana Roo"> Quintana Roo </option>
                                                        <option value="San Luis Potosí"> San Luis Potosí </option>
                                                        <option value="Sinaloa"> Sinaloa </option>
                                                        <option value="Sonora"> Sonora </option>
                                                        <option value="Tabasco"> Tabasco </option>
                                                        <option value="Tamaulipas"> Tamaulipas </option>
                                                        <option value="Tlaxcala"> Tlaxcala </option>
                                                        <option value="Veracruz"> Veracruz </option>
                                                        <option value="Yucatán"> Yucatán </option>
                                                        <option value="Zacatecas"> Zacatecas </option>
                                                </select>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">Municipio/Alcaldía*</h5>
                                                <input type="text" ng-model="obj_orden.MUNICIPIO" required>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">Calle*</h5>
                                                <input type="text" ng-model="obj_orden.CALLE" required>
                                            </div>

                                            <div class="diffrent-input d-md-flex mb-5">
                                                <div class="common-input2">
                                                    <h5 class="secundario">Número Exterior*</h5>
                                                    <input type="text" class="input-small" ng-model="obj_orden.NUM_EXTERIOR" required>
                                                </div>
                                                <div class="common-input2">
                                                    <h5 class="secundario">Número Interior</h5>
                                                    <input type="text" class="input-small" ng-model="obj_orden.NUM_INTERIOR">
                                                </div>
                                            </div>

                                            <div class="common-input2 mb-5">
                                                <h5 class="secundario">Código Postal*</h5>
                                                <input type="text" ng-model="obj_orden.CODIGO_POSTAL" required>
                                            </div>

                                            <div class="left-text">
                                                <h5 class="secundario">Notas adicionales</h5>
                                                <textarea class="principal" ng-model="obj_orden.NOTAS_CLIENTE" placeholder="  Instrucciones de entrega" style="background-color: transparent;border-color: gray;height: 80px;width: 521px;"></textarea>
                                            </div>

                                            <div class="left-text">
                                                <span>¿Es un regalo?</span>
                                                <input id="op-envio-regalo" type="checkbox" style="width: 20%;">
                                            </div>
                                            <div class="common-input2 cart-button">
                                                <input id="validate_delivery" type="submit" class="input-small" style="display: none;">
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                 <div class="cart-footer d-md-flex justify-content-between mt-100">
                                    <div class="footer-left d-flex">
                                        <div class="left-image mr-3 align-self-center">
                                            <img src="assets/img/cart-tab-page/icon-2.png" alt="">
                                        </div>
                                        <div class="left-text">
                                            <h5 class="secundario">Código de descuento</h5>
                                            <p class="secundario">Revisa nuestro programa de descuentos</p>
                                        </div>
                                    </div>
                                    <div class="footer-right">
                                        <div class="common-input2 cart-button">
                                            <input id="txtCupon" type="text" class="input-small principal" placeholder="código">
                                            <a ng-click="btn_aplicar_cupon();" class="template-btn2 on2 principal">Aplicar<span>⇀</span></a>
                                            <br>
                                            <br>
                                            <p id="cupon_valido" class="principal" style="display: none;">Código Aceptado</p>
                                            <p id="minimo_compra"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Shipping Section End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tab Content End -->

<!-- Estimation Section Starts -->
<section class="estimation-section-main section-padding-top4" ng-controller="carrito_controller" ng-init="draw_carrito_checkout();">
        <div class="container">
            <div class="row estimation-section">
                <div class="col-lg-6">
                    <div class="estimation-left">
                        <div class="left-title">
                            <h4 class="principal">Desgloce</h4>
                        </div>
                        
                        <div class="left-text d-md-flex">
                            <div class="name">
                                <ul>
                                    <li class="secundario">Pedido</li>
                                    <li class="secundario">Descuento</li>
                                    <li class="secundario">Envío</li>
                                </ul>
                            </div>
                            <div class="price">
                                <ul>
                                    <li class="principal">{{subtotal | currency}}</li>
                                    <li id="descuento" class="principal">$0</li>
                                    <li class="principal">$170</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="estimation-right text-right">
                        <div class="right-title">
                            <h4 class="principal">Total</h4>
                            <h3 id="estimacion-subtotal" class="principal">{{subtotal + 170 | currency}}</h3>
                            <a id="continue" subtotal="{{subtotal}}" href="#" class="template-btn2 off1 principal">Continuar <span>&rharu;</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<!-- Estimation Section End -->