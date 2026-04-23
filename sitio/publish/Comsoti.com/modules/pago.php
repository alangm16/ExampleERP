<style>
body {
    background-size: 100%;
    margin: 0;
    padding: 0;
}
::placeholder {
    color: <?php echo $SECCIONES["Pago"]["color-txt"][0]; ?>;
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
    top: 10rem;
}
.cart-summary {
    padding: 1.5rem; /* Padding reducido */
    border: 1px solid #000;
    border-radius: 4px;
    line-height: 1;
    background: rgba(255, 255, 255, 0.6);
    width: 100%; /* Asegurar que ocupe el 100% del contenedor */
    max-width: 350px; /* Ancho máximo para pantallas grandes */
    margin: 0 auto; /* Centrar en el contenedor */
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

.cart-summary {
    text-align: center;
}
.cart-summary {
    display: flex;
    justify-content: center; /* Centrar horizontalmente */
    align-items: center;    /* Centrar verticalmente */
    flex-direction: column; /* Asegura que los elementos estén en columna */
}
.pedido-resumen-sticky {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column; /* Opcional, para asegurar que los hijos estén apilados verticalmente */
    margin: 0 auto;         /* Centrar el div dentro del contenedor horizontalmente */
}
.cart-summary {
    text-align: center;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .mb-9 {
        margin-left: 40px;
        margin-right: 40px;
    }
    #adress-data {
        padding: 40px;
    }
    #adress-data form {
        padding-left: 40px;
        padding-right: 40px;
    }
}

@media (max-width: 992px) {
    .mb-9 {
        margin-left: 20px;
        margin-right: 20px;
    }
    #adress-data {
        padding: 20px;
    }
    #adress-data form {
        padding-left: 20px;
        padding-right: 20px;
    }
    .col-lg-8, .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    .pedido-resumen-sticky {
        position: static;
        margin-top: 20px;
    }
    .cart-summary {
        padding: 1rem; /* Más compacto en tablets */
        max-width: 100%; /* Ocupar todo el ancho en tablets */
    }
}

@media (max-width: 768px) {
    .mb-9 {
        margin-left: 10px;
        margin-right: 10px;
    }
    #adress-data {
        padding: 10px;
    }
    #adress-data form {
        padding-left: 10px;
        padding-right: 10px;
    }
    .cart-summary {
        padding: 0.8rem; /* Más compacto en móviles */
        max-width: 100%; /* Ocupar todo el ancho en móviles */
    }
    .breadcrumb-area {
        padding-top: 30px;
        padding-bottom: 30px;
    }
    .breadcrumb-wrapper {
        height: auto;
        width: 100%;
    }
    .breadcrumb-text h2 {
        font-size: 2rem;
    }
    .cart-summary h3 {
        font-size: 1.2rem; /* Reducir el tamaño del título */
    }
    .cart-summary table {
        font-size: 0.9rem; /* Reducir el tamaño de la fuente de la tabla */
        width: 100%; /* Asegurar que la tabla ocupe el 100% del contenedor */
    }
    .cart-summary button {
        font-size: 0.9rem; /* Reducir el tamaño del botón */
        padding: 0.5rem 1rem; /* Ajustar el padding del botón */
        width: 100%; /* Botón de ancho completo en móviles */
    }
    .product-name {
        max-width: 150px; /* Reducir el ancho del nombre del producto */
    }
}
</style>

<body>
    <!-- breadcrumb-area-start -->
    <div class="breadcrumb-area pt-60 pb-70" style="background-image:url(assets/img/bg/carrito.png)">
        <div class="container">
            <div class="js-slick-carousel u-slick">
                <div class="js-slide">
                    <div class="col-xl-12">
                        <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                            <div class="breadcrumb-text">
                                <h2 style="font-size: 3rem;">Checkout</h2>
                            </div>
                            <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
                                <li><a href="index.html">Inicio</a></li>
                                <li><span>Checkout</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- Cart Area Strat-->
    <div id="vue-content" class="mt-5">
        <form class="form checkout-form" action="#" method="post"  id="vue-content" >
            <div class="row mb-9" id="sectionPago">
                <div class="col-lg-8 pr-lg-4 mb-4">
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
                    <div v-if="datos_contacto.TIPO == 'ENVÍO'">
                        <!-- <div v-if="!recogerTienda"> -->
                        <div class="row gutter-sm">
                            <div class="col-md-6">
                                <label>Estado <span class="text-danger">*</span></label>
                                <select class="form-control" v-model="direccion.ESTADO_COSTO_ENVIO" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un estado" placeholder="Estado" required>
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
                                    <option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="cart-action mb-6" style="padding-top: 20px;">
                        <a href="<?php echo $ref_rel; ?>carrito" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto" style="color: white;"><i class="fa fa-shopping-cart"></i>Regresar al carrito</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 sticky-sidebar-wrapper">
                    <div class="cart-summary pedido-resumen-sticky">
                        <h3 class="title text-uppercase ls-10">Tu pedido</h3>
                        <div class="order-summary text-right">
                            <table class="order-table">
                                <thead class="mt-5">
                                    <tr class="shipping-methods">
                                        <td colspan="2" class="text-left">
                                            <h3 class="title title-simple bb-no mb-1 pb-0 pt-3">Productos</h3>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr  v-for="producto in carrito">
                                        <td class="product-name">
                                            <div class="d-flex">
                                                <a :href="'./producto/'+ producto.ID_PRODUCTO" target="_blank" class="d-inline-block text-truncate" style="max-width: 150px;">{{producto.NOMBRE_PRODUCTO}}</a>
                                                <i class="fas fa-times" style="margin-top: 8.5px"></i>
                                                <span class="product-quantity align-middle">{{ producto.CANTIDAD }}</span>
                                            </div>
                                        </td>
                                        <td class="product-total">{{producto.TOTAL | divisa}}</td>
                                    </tr>
                                    <tr class="">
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
                                    <tr class="cart-subtotal bb-no">
                                        <td>
                                            <b>Total</b>
                                        </td>
                                        <td>
                                            <b>{{total | divisa}}</b>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            <button type="button" class="btn btn-primary font-weight-bold mt-3" v-on:click="guardar_pedido" :disabled="guardado">Comprar</button>
                            <div class="alert alert-warning mt-4" role="alert" style="text-align: center; font-size: 1.2rem;">
                                ⚠ Importante: Esta compra no permite cancelaciones ni cambios. El envío es gratuito en compras mayores a $5,000.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- Cart Area End-->
</body>