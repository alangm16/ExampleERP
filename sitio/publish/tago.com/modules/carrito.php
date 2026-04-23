 <!-- bredcrumb Area Start-->
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
        <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>tu pedido
                        </h3>
                        <h1>CARRITO
                        </h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                              <li class="breadcrumb-item"><a href="<?=$rel_rel?>inicio">Inicio</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Carrito</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End --> 

    <!-- cart area start -->
    <div class="cart-area pd-top-120 pd-bottom-120 contenedor-carrito" id="vue-content-carrito">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead>
                                <tr>
                                    <!-- <th class="blank"></th> -->
                                    <th class="blank"></th>
                                    <th class="blank"></th>
                                    <th class="title-name">Producto</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Cantidad</th>
                                    <th>Precio total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="producto in productos">
                                    <!-- <td class="table-close-btn"><a href="#"><i class="ri-close-line"></i></a></td> -->
                                    <th scope="row">
                                        <a class="btn-quitar-producto" @click="quitarProductoCarrito(producto)"> <i class="fa fa-trash" aria-hidden="true"></i> </a>
                                        <img v-bind:src="`<?php echo $global_public_repo;?>/${producto.IMAGEN}`" alt="img" width="70px" height="70px">
                                    </th>
                                    <td colspan="2" class="item-name">
                                        <div class="details">
                                            <h5>{{producto.NOMBRE}}</h5>
                                            <ul>
                                                <li><span>Contenido: </span>{{producto.CONTENIDO}} gr</li>
                                                <li><span>Tiempo de preparación: </span>{{producto.TIEMPO}} min.</li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>$ {{producto.PRECIO_FLOAT}}</td>
                                    <td class="table-quantity">
                                        <form>
                                            <div class="quantity buttons_added">
                                                <input type="button" value="-" @click="subItemCarrito(producto)">
                                                <input type="number" class="input-text qty text" step="1" min="1" v-bind:max="producto.EXISTENCIAS" name="quantity" v-model="producto.CANTIDAD" @input="validarCantidadProducto(producto)"  @blur="validarCantidadProducto(producto)" @keyup="quitarSigno(producto)">
                                                <input type="button" value="+" @click="addItemCarrito(producto)">
                                            </div>
                                        </form>
                                    </td>
                                    <td>${{producto.CANTIDAD * producto.PRECIO_FLOAT}} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>                    
                </div>
                <div class="col-lg-8">
                    <div class="promotional-area">
                        <form class="default-form-wrap">
                            <div class="row" style="height: 60px;">
                                <div class="col-md-4 col-sm-6">
                                    <div class="single-input-wrap">
                                        <input type="text" class="form-control" placeholder="Introduce tu cupón aquí..." v-model="cuponNombre" :disabled="cuponActivo">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <button type="button" class="btn btn-secondary" v-show="!cuponActivo" @click="buscarCupon()">APLICAR</button>
                                    <button type="button" class="btn btn-base" @click="cancelarCupon()" v-show="cuponActivo">CANCELAR</button>
                                </div>
                                <!-- <div class="col-md-4 col-sm-6 text-md-end">
                                    <button type="submit" class="btn btn-base">UPDATE CART</button>
                                </div> -->
                            </div>
                            <div class="row">
                              <div class="col-12">
                                <span style="font-weight: bold;" v-if="cuponMsg.length > 0">{{cuponMsg}}</span>
                              </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="order-cart-area">
                        <div class="order-cart">
                            <h5>Subtotal</h5>
                            <ul>
                                <li v-for="costo in costosEnvioFiltrados">
                                    <div class="custom-radio">
                                        <input type="radio" class="custom-control-input" :key="costo.ID" :name="costo.TIPO_ENVIO" :value="costo.ID" v-model="envioSelect">
                                        <label v-if="costo.TIPO_ENVIO != 'Recoger'" class="custom-control-label color-dark">Envío {{costo.TIPO_ENVIO}} - ${{costo.COSTO_ENVIO}}</label>
                                        <label v-else class="custom-control-label color-dark">Recoger en tienda - ${{costo.COSTO_ENVIO}}</label>
                                    </div>
                                </li>
                                <li>Subtotal<span>${{parseFloat(total).toFixed(2)}}</span></li>
                                <li v-show="cuponActivo">Con Descuento<span>${{parseFloat(total_descuento).toFixed(2)}}</span></li>
                                <!-- <li class="total">Total<span>$50.00</span></li> -->
                            </ul>
                        </div>
                        <button class="btn btn-secondary w-100" @click="enviarCheckout()"> REALIZA TU PEDIDO</button>
                    </div>                
                </div>
            </div>
        </div>
    </div>
    <!-- cart area end -->

<style>
    .btn-quitar-producto{
        background-color: #82100E;
        padding: 5px 5px 5px 5px;
        border-radius: 3px;
        color: white;
        margin-right: 5px;
    }
    .btn-quitar-producto:hover{
        filter: brightness(1.5);
    }
</style>