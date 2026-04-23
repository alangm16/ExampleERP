<script type="text/javascript">
  fbq('track', 'Iniciar pago LillasFarvel');
</script>

<div class="banner-wrapper has_background" style="margin-top: 100px; background-color: #fff;" >
    <div class="kreen-heading style-01" style="padding-top: 20px; padding-bottom: 10px;">
        <div class="heading-inner">
             <h3 class="title text-center"> 
               Datos de envío
            </h3>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
            <ul class="trail-items breadcrumb">
                <li class="trail-item trail-begin"><a href="."><span>Inicio</span></a></li>
                <li class="trail-item trail-end active"><span>Checkout</span>
                </li>
            </ul>
        </div>
        </div>
    </div>
</div>
<main class="site-main  main-container no-sidebar" ng-controller="checkout_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="main-content col-md-12">
                <div class="page-main-content">
                    <div class="kreen">
                        <form name="checkout" class="checkout kreen-checkout" novalidate="novalidate">
                            <div class="col2-set" id="customer_details">
                                <div class="col-1">
                                    <div class="kreen-billing-fields">
                                        <h3>Datos personales</h3>
                                        <div class="kreen-billing-fields__field-wrapper">
                                            <p class="form-row form-row-first validate-required" id="billing_first_name_field" data-priority="10" style="width: calc(50% - 15px);">
                                                <label for="billing_first_name" class="">Nombre&nbsp;<abbr class="required" title="required">*</abbr></label>
                                                <span class="kreen-input-wrapper">
                                                    <input type="text" class="input-text" name="billing_first_name" id="billing_first_name" placeholder="" value="" autocomplete="given-name" ng-model="obj_orden.NOMBRE">
                                                </span>
                                            </p>
                                            <p class="form-row form-row-last validate-required"
                                               id="billing_last_name_field" data-priority="20" style="width: calc(50% - 15px);"><label
                                                    for="billing_last_name" class="">Apellidos&nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="text"
                                                                                             class="input-text "
                                                                                             name="billing_last_name"
                                                                                             id="billing_last_name"
                                                                                             placeholder="" value=""
                                                                                             autocomplete="family-name" ng-model="obj_orden.APELLIDOS"></span>
                                            </p>
                                            <p class="form-row form-row-wide validate-required validate-phone"
                                               id="billing_phone_field" data-priority="100"><label for="billing_phone"
                                                                                                   class="">Teléfono&nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="tel"
                                                                                             class="input-text "
                                                                                             name="billing_phone"
                                                                                             id="billing_phone"
                                                                                             placeholder="" value=""
                                                                                             autocomplete="tel" ng-model="obj_orden.TELEFONO"></span>
                                            </p>
                                            <p class="form-row form-row-wide validate-required validate-email"
                                               id="billing_email_field" data-priority="110"><label for="billing_email"
                                                                                                   class="">Email&nbsp;<abbr class="required"
                                                                   title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="email"
                                                                                             class="input-text "
                                                                                             name="billing_email"
                                                                                             id="billing_email"
                                                                                             placeholder="" value=""
                                                                                             autocomplete="email username" ng-model="obj_orden.EMAIL"></span>
                                            </p>
                                            <p class="form-row form-row-wide" id="billing_company_field"
                                               data-priority="30"><label for="billing_company" class="">País&nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="text"
                                                                                             class="input-text "
                                                                                             name="billing_company"
                                                                                             id="billing_company"
                                                                                             placeholder="" value="México" ng-model="obj_orden.PAIS"
                                                                                             disabled></span>
                                            </p>
                                            <p class="form-row form-row-wide adchair-field update_totals_on_change validate-required"
                                               id="billing_country_field" data-priority="40"><label
                                                    for="billing_country" class="">Estado&nbsp;<abbr class="required" title="required">*</abbr></label>
                                                <span class="kreen-input-wrapper">
                                                <select name="billing_country"
                                                        id="billing_country"
                                                        class="country_to_state country_select"
                                                        autocomplete="country"
                                                        tabindex="-1"
                                                        aria-hidden="true" ng-model="obj_orden.ESTADO">
                                                        <option selected disabled> -- selecciona una opción -- </option>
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
                                                        <option value="Guanajuato"> Guanajuato </option>
                                                        <option value="Guerrero"> Guerrero </option>
                                                        <option value="Hidalgo"> Hidalgo </option>
                                                        <option value="Jalisco"> Jalisco </option>
                                                        <option value="México"> México </option>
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
                                                </span>
                                            </p>
                                            <p class="form-row form-row-wide adchair-field validate-required"
                                               id="billing_adchair_1_field" data-priority="50"><label
                                                    for="billing_adchair_1" class="">Municipio / Alcaldía &nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper">
                                                    <input type="text" class="input-text " ng-model="obj_orden.MUNICIPIO"></span>
                                            </p>
                                            <p class="form-row form-row-wide adchair-field validate-required"
                                               id="billing_adchair_1_field" data-priority="50"><label
                                                    for="billing_adchair_1" class="">Calle y colonia&nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="text" class="input-text" ng-model="obj_orden.CALLE"></span>
                                            </p>
                                            <p class="form-row form-row-first validate-required" id="billing_first_name_field" data-priority="10">
                                                <label for="billing_first_name" class="">No. exterior&nbsp;<abbr class="required" title="required">*</abbr></label>
                                                <span class="kreen-input-wrapper">
                                                    <input type="text" class="input-text"  ng-model="obj_orden.NUM_EXTERIOR">
                                                </span>
                                            </p>
                                            <p class="form-row form-row-last validate-required"
                                               id="billing_last_name_field" data-priority="20"><label
                                                    for="billing_last_name" class="">No. interiror&nbsp;</label><span
                                                    class="kreen-input-wrapper"><input type="text"
                                                                                             class="input-text " ng-model="obj_orden.NUM_INTERIOR"></span>
                                            </p>
                                            <p class="form-row form-row-wide adchair-field validate-postcode"
                                               id="billing_postcode_field" data-priority="65"
                                               data-o_class="form-row form-row-wide adchair-field validate-postcode">
                                                <label for="billing_postcode" class="">Código Postal&nbsp;<abbr
                                                    class="required" title="required">*</abbr></label><span
                                                    class="kreen-input-wrapper"><input type="text"
                                                                                             class="input-text "
                                                                                             name="billing_postcode"
                                                                                             id="billing_postcode"
                                                                                             placeholder="" value=""
                                                                                             autocomplete="postal-code"  ng-model="obj_orden.CODIGO_POSTAL"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="kreen-shipping-fields">
                                    </div>
                                    <div class="kreen-additional-fields">
                                        <h3>Notas adicionales</h3>
                                        <div class="kreen-additional-fields__field-wrapper">
                                            <p class="form-row notes" id="order_comments_field" data-priority=""><span
                                                    class="kreen-input-wrapper"><textarea name="order_comments"
                                                                                                class="input-text "
                                                                                                id="order_comments"
                                                                                                placeholder="Instrucciones para la entrega"
                                                                                                rows="2"
                                                                                                cols="5" ng-model="obj_orden.NOTAS_CLIENTE"></textarea></span>
                                            </p></div>
                                    </div>
                                </div>
                            </div>
                            <h3 id="order_review_heading">Tu orden de compra</h3>
                            <div id="order_review" class="kreen-checkout-review-order" ng-controller="carrito_controller" ng-init="draw_carrito_checkout();">
                                <table class="shop_table kreen-checkout-review-order-table">
                                    <thead>
                                    <tr>
                                        <th class="product-name">Producto</th>
                                        <th class="product-total">Total</th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbody-carrito-checkout">
                                        
                                    </tbody>
                                    <tfoot>
                                    <tr class="cart-subtotal">
                                        <th>Subtotal</th>
                                        <td><span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span>{{subtotal}}</span></td>
                                    </tr>
                                    <tr class="cart-subtotal" style="display: none;"  id="tr-descuento">
                                        <th>Descuento (cupón)</th>
                                        <td>
                                            <span class="kreen-Price-amount amount" id="span-descuento">
                                                
                                            </span>
                                        </td>
                                    </tr>
                                    <tr class="order-total">
                                        <th>Total (iva incluido)</th>
                                        <td>
                                            <strong>
                                                <span class="kreen-Price-amount amount" id="span-total">
                                                    <span class="kreen-Price-currencySymbol">$</span>{{subtotal}}
                                                </span>
                                            </strong>
                                        </td>
                                    </tr>
                                     <tr class="order-total">
                                        <div class="kreen-checkout-coupon" style="padding: 20px;">
                                            <p>Si tienes un cupón por favor aplícalo ahora.</p>
                                            <p class="form-row form-row-first">
                                                <input type="text" name="coupon_code" id="txtCupon" class="input-text"
                                                       id="coupon_code" style="text-transform:uppercase"  value="">
                                            </p>
                                            <p class="form-row form-row-last">
                                                <button type="button" class="button" ng-click="btn_aplicar_cupon();" name="apply_coupon" value="Aplicar cupón">
                                                    Aplicar cupón
                                                </button>
                                            </p>
                                            <p class="form-row form-row-first" id="msj-cupon"></p>
                                            <div class="clear"></div>
                                        </div>
                                    </tr>
                                    </tfoot>
                                </table>
                                
                                <input type="hidden" name="lang" value="en">
                                <div id="payment" class="kreen-checkout-payment widget kreen widget_layered_nav kreen-widget-layered-nav">
                                    <ul class="wc_payment_methods payment_methods methods">
                                        <li class="wc_payment_method op-envio-normal">
                                            <input id="op-envio-normal" type="radio" class="input-radio"
                                                   name="payment_method" value="bacs" checked="checked"
                                                   data-order_button_text="">
                                            <label for="op-envio-normal">
                                                Envío normal ($110)</label>
                                            <div class="payment_box op-envio-normal" style="display: none;">
                                                <p>Make your payment directly into our bank account. Please use your
                                                    Order ID as the payment reference. Your order will not be shipped
                                                    until the funds have cleared in our account.</p>
                                            </div>
                                        </li>
                                        <li class="wc_payment_method op-envio-express">
                                            <input id="op-envio-express" type="radio" class="input-radio"
                                                   name="payment_method" value="cheque" data-order_button_text="">
                                            <label for="op-envio-express">
                                                Envío express ($160)</label>
                                            <div class="payment_box op-envio-express" style="display:none;">
                                                <p>Please send a check to Store Name, Store Street, Store Town, Store
                                                    State / County, Store Postcode.</p>
                                            </div>
                                        </li>
                                        
                                    </ul>
                                    
                                    <ul class="kreen-widget-layered-nav-list">
                                        <li class="kreen-widget-layered-nav-list__item kreen-layered-nav-term ">
                                            <label><input id="op-envio-regalo" type="checkbox" name="size">
                                                <span>¿Este envío es un regalo?</span>
                                                <span class="count">($0)</span></label>
                                        </li>
                                    </ul>
                                    <div class="form-row place-order">
                                        <div class="kreen-terms-and-conditions-wrapper">
                                            <div class="kreen-privacy-policy-text">
                                                <p>
                                                    Tus datos personales solo serán utilizados con el propósito de completar el envío de tu compra. Para cualquier duda revisa nuestras <a href="#" class="kreen-privacy-policy-link" target="_blank">
                                                    políticas de privacidad </a>.
                                                </p>
                                            </div>
                                        </div>
                                        <button type="button" class="button alt" name="kreen_checkout_place_order" id="btn_ordenar" subtotal="{{subtotal}}" ng-click="btn_crear_orden();" style="margin-bottom: 25px;">
                                            Verificar orden y pagar
                                        </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>