<main class="main">
    <div class="page-wrapper">
        <div class="mb-2 p-5 pb-1 nav-container nav-carrito">
            <nav>
                <a href="<?= $ref_rel ?>inicio" class="link-nav">Inicio</a>
                / 
                Carrito
            </nav>
        </div>
        <section class="bg-white my-5" id="vue-carrito">
            <div class="title-view-cart my-5">
                <h3 class="px-4">Carrito</h3>
            </div>
            <div class="container">
                <div class="pb-3 pt-4" v-if="id_carrito && productos && productos.length > 0">
                    <div>
                        <div class="table-carrito">
                            <div class="table-container">
                                <table class="table table-separate">
                                    <thead class="head-table-cart">
                                        <tr class="table-light">
                                            <th></th>
                                            <th></th>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(producto, index) in productos" :key="producto.ID_PRODUCTO">
                                            <td>
                                                <div class="text-center cart-eliminar">
                                                    <span style="font-size: 18px;" @click="eliminar_producto(producto.ID_CARRITO, producto.ID_PRODUCTO)">
                                                        <i class="fa-regular fa-circle-xmark" style="color: #565656;"></i>
                                                    </span>
                                                    
                                                </div>
                                            </td>
                                            <td>
                                                <div class="table-cart-img">
                                                    <figure class="product-img-cart">
                                                        <a href="#">
                                                            <img :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                        </a>
                                                    </figure>
                                                    
                                                </div>
                                            </td>
                                            <td class="name-col-mv" data-title="Producto">
                                                <span class="txt-table-carrito">
                                                    <a href="">{{ producto.NOMBRE_PRODUCTO }}</a>
                                                </span>
                                            </td>
                                            <td class="name-col-mv" data-title="Precio">
                                                <span class="txt-table-carrito">{{ formatoMoneda(producto.PRECIO_REFERENCIA) }}</span>
                                            </td>
                                            <td class="name-col-mv" data-title="Cantidad">
                                                <div class="cart-cantidad">
                                                    <div class="container-cantidad-cart">
                                                        <div class="btn-custom-count" @click="actualizar_cantidad(index, 'dec')">-</div>
                                                        <input type="number" value="1" @change="actualizar_cantidad_manualmente($event, index)" v-model="producto.CANTIDAD">
                                                        <div class="btn-custom-count" @click="actualizar_cantidad(index, 'inc')">+</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="name-col-mv" data-title="Subtotal">
                                                <span class="txt-table-carrito">{{ formatoMoneda(producto.TOTAL) }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <div class="d-flex justify-content-between cart-actions">
                                                    <div class="d-flex flex-column cart-coupon-form">
                                                        <div class="d-flex">
                                                        <input v-model.trim="codigoCupon" type="text" class="form-control fc-cart mr-2" placeholder="Código de cupón">
                                                        <button  @click="aplicar_cupon" class="btn-table-cart">Aplicar cupón</button>
                                                        </div>
                                                        <small class="text-muted mt-1">
                                                            <i class="fas fa-info-circle"></i> 
                                                            Los cupones se aplican automáticamente si son válidos para tu carrito.
                                                        </small>
                                                    </div>
                                                    <div class="cart-update-btn">
                                                        <button class="btn-table-cart" @click="get_carrito">Actualizar carrito</button>
                                                    </div>
                                                    <div class="cart-update-btn">
                                                        <button v-if="cuponAplicado" @click="quitar_cupon" class="btn btn-outline-danger btn-sm ml-2">
                                                            Quitar cupón
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <div class="resume-total-cart">
                            <h2 class="resume-cart-title">Total del carrito</h2>
                            <div class="table-resume-cart">
                                <div class="table-container">
                                    <table class="table table-separate">
                                        <tbody>
                                            <tr>
                                                <th style="width:40%;">
                                                    <span class="txt-table-carrito">Subtotal</span>
                                                </th>
                                                <td class="name-col-mv" data-title="Subtotal">
                                                    <span class="txt-table-carrito">{{ formatoMoneda(subtotal) }}</span>
                                                </td>
                                            </tr>
                                            <tr v-if="cuponAplicado">
                                                <th style="width:40%;">
                                                    <span class="txt-table-carrito font-weight-bold">Cupón: {{cuponAplicado.CODIGO}}</span>
                                                </th>
                                                <td class="name-col-mv" data-title="Descuento">
                                                    <span class="txt-table-carrito font-weight-bold" style="color:#dc3545;">- {{ formatoMoneda(descuento) }}</span>
                                                </td>
                                            </tr>
                                            <tr v-if="cuponAplicado" class="cupon-info-row">
                                                <td colspan="2" class="text-center">
                                                    <small class="text-muted">
                                                        <i class="fas fa-info-circle"></i> 
                                                        <span v-if="cuponAplicado.VENTAS_PRODUCTOS === 'Productos'">
                                                            El cupón se aplicó solo a los productos elegibles en tu carrito
                                                        </span>
                                                        <span v-else>
                                                            El cupón se aplicó a todo tu carrito
                                                        </span>
                                                        <span v-if="cuponAplicado.MAXIMO_DESCUENTO && parseFloat(cuponAplicado.MAXIMO_DESCUENTO) > 0" class="d-block mt-1">
                                                            <i class="fas fa-shield-alt text-warning"></i> 
                                                            Límite máximo de descuento: {{ formatoMoneda(cuponAplicado.MAXIMO_DESCUENTO) }}
                                                        </span>
                                                    </small>
                                                </td>
                                            </tr>
                                            <tr v-if="cuponAplicado && cuponAplicado.VENTAS_PRODUCTOS === 'Productos' && cuponAplicado.PRODUCTOS_APLICABLES" class="productos-descuento-row">
                                                <td colspan="2">
                                                    <div class="text-center">
                                                        <small class="text-success">
                                                            <i class="fas fa-tags"></i> 
                                                            <strong>Productos con descuento:</strong>
                                                        </small>
                                                        <br>
                                                        <small class="text-muted">
                                                            <span v-for="producto in productos.filter(p => cuponAplicado.PRODUCTOS_APLICABLES.includes(p.ID_PRODUCTO.toString()))" :key="producto.ID_PRODUCTO">
                                                                {{ producto.NOMBRE_PRODUCTO }}<span v-if="$index < productos.filter(p => cuponAplicado.PRODUCTOS_APLICABLES.includes(p.ID_PRODUCTO.toString())).length - 1">, </span>
                                                            </span>
                                                        </small>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="width:40%;">
                                                    <span class="txt-table-carrito">Shipping</span>
                                                </th>
                                                <td class="name-col-mv" data-title="Envío">
                                                    <div class="shipping-options">
                                                        <div v-if="datos_envio.estado && datos_envio.costo" class="shipping-methods">
                                                            <div class="shipping-option">
                                                                <span class="shipping-address txt-table-carrito">Costo de envío: <b>{{ formatoMoneda(datos_envio.costo) }}</b> <br> Enviar a: <b>{{ datos_envio.estado }}</b></span>
                                                            </div>
                                                            <div class="change-address">
                                                                <span class="txt-table-carrito pb-1" data-toggle="collapse" data-target="#envioCollapse" aria-expanded="false" aria-controls="envioCollapse" style="cursor:pointer;">Cambiar dirección</span>
                                                            </div>
                                                        </div>

                                                        <div v-else class="shipping-initial">
                                                            <div class="shipping-option">
                                                                <span class="txt-table-carrito"
                                                                    v-if="datos_envio.estado && datos_envio.costo === 0">
                                                                    Envío gratuito
                                                                </span>
                                                                <span class="txt-table-carrito"
                                                                    v-else-if="datos_envio.estado">
                                                                    Envío desde {{ formatoMoneda(datos_envio.costo) }}
                                                                </span>
                                                                <span class="txt-table-carrito"
                                                                    v-else>
                                                                    Calcula tu envío seleccionando tu estado
                                                                </span>
                                                            </div>
                                                            <div class="shipping-message">
                                                                <span class="txt-table-carrito" v-if="datos_envio.estado == null">Las opciones de envío se actualizarán durante el pago.</span>
                                                            </div>
                                                            <div class="change-address">
                                                                <span class="txt-table-carrito pb-1" data-toggle="collapse" data-target="#envioCollapse" aria-expanded="false" aria-controls="envioCollapse" style="cursor:pointer;">Calcular envío</span>
                                                            </div>
                                                        </div>

                                                        <div class="collapse" id="envioCollapse">
                                                            <v-select class="w-100 select-resume-cart" :options="estados_envio" v-model="estado_seleccionado" label="ESTADO" placeholder="Región / Estado"></v-select>
                                                            <button class="btn-table-cart" @click="actualiza_envio">Actualizar</button>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="monto_minimo_envio_gratis && subtotal < monto_minimo_envio_gratis && !CARRITO_ENVIO_GRATIS">
                                                <td colspan="2" class="text-center">
                                                    <small class="text-info">
                                                        <i class="fas fa-info-circle"></i> Agrega {{ formatoMoneda(monto_minimo_envio_gratis - subtotal) }} más para obtener envío gratis
                                                    </small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="width:40%;">
                                                    <span class="txt-table-carrito">Total</span>
                                                </th>
                                                <td class="name-col-mv" data-title="Total">
                                                    <span class="txt-table-carrito">{{ formatoMoneda(total_carrito) }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="resume-cart-finaliza">
                                <button class="btn-finalizar mb-2" @click="check_carrito()">Finalizar compra</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-5 pb-5" v-else>
                    <div>
                        <div class="alert-maurten">
                            <span class="txt-table-carrito">Tu carrito está vacío.</i></span>
                        </div>
                        <div>
                            <a href="<?= $ref_rel ?>tienda" class="btn-table-cart">Volver a la tienda</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>