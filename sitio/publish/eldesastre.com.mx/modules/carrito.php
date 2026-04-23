<!-- Cuando sea necesaria la implementación de login
// *COLOCAR INCIO PHP*
//   if (!isset($_SESSION["logged_in"])) {
//        echo '<script> window.location = "./login";</script>';
//    }
// ?>
-->

<main>
    <!-- breadcrumb-area-start -->
    <div class="ht__bradcaump__area" style="padding-top: 70px; padding-bottom:50px; display: flex; align-items: center; justify-content: center; background-image: url(assets/images/bg/6.jpg)">
        <div class="container" style="padding-top: 10px">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title" style="height: 20px; padding-bottom: 0px; text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);"> <?php echo "MI CARRITO" ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- Cart Area Strat-->
    <div id="vue-content" style="padding-top:70px;">
        <section class="cart-area pt-100 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div action="#">
                            <div class="table-content table-responsive" v-if="id_carrito && productos && productos.length > 0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="product-thumbnail">Imagen</th>
                                            <th class="cart-product-name">Producto</th>
                                            <th class="product-price">Precio por unidad</th>
                                            <th class="product-quantity">Cantidad</th>
                                            <th class="product-subtotal">Total</th>
                                            <th class="product-remove">Remover</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(producto, index) in productos">
                                            <td class="product-thumbnail">
                                                <a href="#">
                                                    <img v-if="producto.IMAGEN" :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                    <img v-else src="assets/images/no-image-available.png" alt="">
                                                </a>
                                            </td>
                                            <td class="product-name"><a href="#">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                            <td class="product-price"><span class="amount">${{producto.PRECIO_REFERENCIA}}</span></td>
                                            <td class="">
                                                <div class="count-custom">
                                                    <div class="btn-custom-count fa" style="cursor: pointer; font-size: 2.5rem;" @click="actualizar_cantidad(index, 'dec')">-</div>
                                                    <input type="number" @change="actualizar_cantidad_manualmente($event, index)" v-model="producto.CANTIDAD">
                                                    <div class="btn-custom-count fa" style="cursor: pointer; font-size: 2.5rem;" @click="actualizar_cantidad(index, 'inc')">+</div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal"><span class="amount">${{producto.TOTAL}}</span></td>
                                            <td class="product-remove text-primary-red-ultra"><a><i class="fa fa-times" style="cursor: pointer; font-size: 2rem;" @click="eliminar_producto(producto.ID_CARRITO, producto.ID_PRODUCTO)"></i></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center pt-15" style="padding-top: 50px;" v-else>
                                <h1 class="h2 font-weight-bolder text-dark mb-6">¡Agrega algunos productos al carrito primero!</h1>
                                <div class="h4 text-dark-50 font-weight-normal">Aún nada por aquí, visita la <a href="./tienda" style="text-decoration: underline;">tienda</a></div>
                            </div>
                            <!--div class="row">
                                <div class="col-12">
                                    <div class="coupon-all">
                                        <div class="coupon">
                                            <input id="coupon_code" class="input-text" name="coupon_code" value="" placeholder="Código de cupón" type="text">
                                            <button class="c-btn theme-btn-2" name="apply_coupon" type="submit">Aplicar cupón</button>
                                        </div>
                                        <div class="coupon2">
                                            <input class="c-btn theme-btn" v-if="id_carrito" value="GUARDAR PARA DESPUÉS" @click="actualizar_carrito()">
                                        </div>
                                        <div class="coupon2">
                                            <input class="c-btn theme-btn" v-if="id_carrito" value="ELIMINAR CARRITO" @click="eliminar_carrito()">
                                        </div>
                                    </div>
                                </div>
                            </div-->
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3">
                                    <div class="mt-5 text-center" v-if="id_carrito && productos && productos.length > 0">
                                        <h4 class="text-primary-blue-ultra text-center">Total <span class="amount text-primary-red-ultra">${{subtotal}}</span></h4>
                                        <a class="c-btn theme-btn mt-3 w-100 mx-2" @click="hacer_pedido">Comprar ahora</a>
                                        <!--a class="c-btn theme-btn" @click="comprar" style="color:white!important;">Comprar ahora</a-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Cart Area End-->
    <style>
        .count-custom {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .count-custom input[type="number"] {
            text-align: center;
            width: 60px;
            font-size: 1.5rem;
            margin: 0 10px;
        }
        .c-btn {
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .theme-btn {
            background-color: #292d32;
            color: white !important;
        }

        .c-btn:hover,
        .theme-btn:hover {
            background-color: #47494b;
            transform: translateY(3px);
        }

        .c-btn:active,
        .theme-btn:active {
            transform: translateY(0);
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .w-100 {
            width: 100%;
        }

        .mx-2 {
            margin-left: 0.5rem;
            margin-right: 0.5rem;
        }

        .btn-custom-count:hover {
            border-radius: 10px;
            background-color: #47494b;
            color: white !important;
            transform: translateY(-2px);
        }

        /*.product-remove:hover {
            border-radius: 10px;
            background-color: #47494b;
            color: white !important;
            transform: translateY(-2px);
        }*/
    </style>

    <!-- MODAL DE PEDIDO -->
   <!-- <div class="modal" id="modal-preparar-pedido" tabindex="-1" aria-labelledby="extraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="">Termina tu compra</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar" @click="cerrar_modal">x</button>
                </div>
                <div class="modal-body" v-cloak style="overflow-y: auto; max-height: 500px;">
                    <div class="row">
                        <div class="col-12">
                            <h4 class="modal-title" id="">Datos de contacto</h4>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label class="d-block">
                                    Nombre completo<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="datos_contacto.NOMBRE_CLIENTE">
                                <span class="form-text text-muted">
                                    Ingresa el nombre completo de la persona que recibira el paquete
                                </span>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label class="d-block">
                                    Teléfono<span class="text-danger">*</span>
                                </label>
                                <input class="form-control"type="text" v-model="datos_contacto.TELEFONO">
                                <span class="form-text text-muted">
                                    Ingresa el número de teléfono de contacto
                                </span>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                                <label class="d-block">
                                    Correo electrónico<span class="text-danger">*</span>
                                </label>
                                <input class="form-control"type="text" v-model="datos_contacto.EMAIL">
                                <span class="form-text text-muted">
                                    Ingresa el correo por el que te mantendremos informado del envío
                                </span>
                            </div>
                        </div>
                        <div class="col-3">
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
                        </div>
                    </div>
                    <div class="row mt-3 mb-1" v-if="datos_contacto.TIPO == 'ENVÍO'">
                        <div class="col-12">
                            <h4 class="modal-title mb-1" id="">Datos de localización</h4>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Estado<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.ESTADO">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Municipio<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.MUNICIPIO">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                Colonia<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.COLONIA">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Calle<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.CALLE">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    No. exterior<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.NUMERO_EXTERNO">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    No. interior
                                </label>
                                <input class="form-control" type="text" v-model="direccion.NUMERO_INTERNO">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                Código postal<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.CODIGO_POSTAL">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Entre calle (1): <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.CALLE_1">
                                <span class="form-text text-muted">
                                    Ayúdanos a ubicar mejor tu dirección
                                </span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Entre calle (2): <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.CALLE_2">
                                <span class="form-text text-muted">
                                    Ayúdanos a ubicar mejor tu dirección
                                </span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Referencias<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.REFERENCIAS">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="d-block">
                                    Indicaciones<span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" v-model="direccion.INDICACIONES">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 mb-1" v-if="datos_contacto.TIPO == 'PICKUP'">
                        <div class="col-12">
                            <h4 class="modal-title mb-1" id="">Nuestras sucursales</h4>
                        </div>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" v-on:click="cerrar_modal">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="guardar_pedido">Comprar</button>
                </div>
            </div>
        </div>
    </div> -->
</main>