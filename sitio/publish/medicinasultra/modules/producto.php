<div id="vue-content" v-if="detalles_producto.GENERAL">
    <!-- shop-banner-area start -->
    <section class="shop-banner-area pt-50 pb-70">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-6">
                    <div class=" mb-30">
                        <div class="col-12 px-auto">
                            <center>
                                <img v-if="imagen_existe" :src="ruta_a_imagen()" alt=""style="width: 70%; height: 70%; position: relative; padding: 0.5rem;">
                                <img v-else src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" alt=""style="width: 70%; height: 70%; position: relative; padding: 0.5rem;">
                                
                            </center>
                        </div>
                        <div class="col-12">
                            <div class="product-action-details mt-3">
                                <div class="product-details-action">
                                    <div>
                                        <center>
                                            <div style="display: inline-block;">
                                                <div class="count-custom mt-6" style="margin-right: 15px;" v-if="GLOBAL_ID && GLOBAL_ID != ''">
                                                    <input type="number" @change="reescribir_a_uno" v-model="cantidad" value="1">
                                                    <div class="btn-custom-count" @click="cambiar_cantidad(-1)">-</div>
                                                    <div class="btn-custom-count" style="left: auto; right: 9px;" @click="cambiar_cantidad(1)">+</div>
                                                </div>
                                            </div>
                                            <div class="details-cart-btn mt-2">
                                                <button @click="agregar_productos_carrito" v-if="GLOBAL_ID && GLOBAL_ID != ''" class="c-btn red-btn">Agregar a carrito <i class="far fa-plus"></i></button>
                                            </div>
                                        </center>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="col-xl-6 col-lg-3">
                            <div class="product-details-wrapper mb-30">
                                <!--div class="product-text" style="padding: 0px;">
                                    <h5>{{ detalles_producto.GENERAL.ID_PROVEEDOR }}</h5>
                                    <h3 style="font-size: 3rem;" class="text-primary-blue-ultra">{{ detalles_producto.GENERAL.NOMBRE_PRODUCTO }}</h3>
                                    <span v-if="GLOBAL_ID && GLOBAL_ID != ''" class="text-primary-red-ultra" style="font-size: 2.2rem;">${{ detalles_producto.GENERAL.PRECIO_REFERENCIA }}</span>
                                </div-->
                                <!--div class="product-variant">
                                    <div class="product-02-list">
                                        <ul>
                                            <li v-if="detalles_producto.CATEGORIAS.length != 0">
                                                <div class="pro-02-list-info f-left">
                                                    <span>Categorias :</span>
                                                </div>
                                                <div class="pro-02-list-text">
                                                    <span>{{ detalles_producto.CATEGORIAS.map(elem => elem.NOMBRE_CORTO_CATEGORIA).join(", ") }}</span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="pro-02-list-info f-left">
                                                    <span>SKU :</span>
                                                </div>
                                                <div class="pro-02-list-text">
                                                    <span>{{ detalles_producto.GENERAL.SKU }}</span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div-->
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <!-- product-desc-area start -->
                            <section class="product-desc-area pb-60">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-xl-12 col-lg-12 mb-15">
                                            <!--div class="bakix-details-tab">
                                                <ul class="nav text-center pb-30 mb-50" id="myTab" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="desc-tab" data-toggle="tab" href="#id-desc" role="tab" aria-controls="home" aria-selected="true">Descripción </a>
                                                    </li>
                                                    <li class="nav-item" v-if="detalles_producto.CARACTERISTICAS.length != 0">
                                                        <a class="nav-link" id="id-add-in" data-toggle="tab" href="#id-add" role="tab" aria-controls="profile" aria-selected="false">Información Adicional</a>
                                                    </li>
                                                </ul>
                                            </div-->
                                            <div class="tab-content pt-3" id="myTabContent">
                                                <div class="tab-pane fade show active" id="id-desc" role="tabpanel" aria-labelledby="desc-tab">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <!--h5>{{ detalles_producto.GENERAL.ID_PROVEEDOR }}</h5-->
                                                            <h3 style="font-size: 2.2rem;" class="text-primary-blue-ultra">{{detalles_producto.GENERAL.NOMBRE_PRODUCTO }}</h3>
                                                            <span v-if="GLOBAL_ID && GLOBAL_ID != ''" class="text-primary-red-ultra" style="font-size: 2.2rem; font-weight: 700!important;">${{ detalles_producto.GENERAL.PRECIO_REFERENCIA }}</span>
                                                        </div>
                                                        <!--div class="col-md-12 mt-2" v-if="detalles_producto.CATEGORIAS.length != 0">
                                                            <div class="pro-02-list-info f-left">
                                                                <span class="text-full-black">Categorias :</span>
                                                            </div>
                                                            <div class="pro-02-list-text">
                                                                <span class="text-full-gray-info-table">{{ detalles_producto.CATEGORIAS.map(elem => elem.NOMBRE_CORTO_CATEGORIA).join(", ") }}</span>
                                                            </div>
                                                        </div-->
                                                        
                                                        <!--div class="col-md-12  mt-2">
                                                            <div class="pro-02-list-info f-left">
                                                                        <span>Código de barras: </span>
                                                                    </div>
                                                                    <div class="pro-02-list-text">
                                                                        <span>{{ detalles_producto.GENERAL.SKU }}</span>
                                                                    </div>
                                                        </div>
                                                        <div class="col-md-12  mt-2">
                                                            <h5>Descripción</h5>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="event-text">
                                                                <p>{{ detalles_producto.GENERAL.DESCRIPCION }}</p>
                                                            </div>
                                                        </div-->

                                                        <!--div class="col-md-12 mt-2">
                                                            <div class="event-text">
                                                                <h5>Información adicional</h5>
                                                            </div>
                                                        </div-->
                                                        <div class="col-md-12 mt-2">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <tbody>
                                                                    <tr>
                                                                        <th class="text-full-black">Categorías </th>
                                                                        <td class="text-full-gray-info-table">{{ detalles_producto.CATEGORIAS.map(elem => elem.NOMBRE_CORTO_CATEGORIA).join(", ") }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th class="text-full-black">Laboratorio </th>
                                                                        <td class="text-full-gray-info-table">{{ detalles_producto.GENERAL.ID_PROVEEDOR }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th class="text-full-black">Existencias </th>
                                                                        <td class="text-full-gray-info-table">{{ detalles_producto.GENERAL.EXISTENCIAS }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th class="text-full-black">Descripción </th>
                                                                        <td class="text-full-gray-info-table">{{ detalles_producto.GENERAL.DESCRIPCION }} </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th class="text-full-black">Código de barras </th>
                                                                        <td class="text-full-gray-info-table">{{ detalles_producto.GENERAL.SKU }}</td>
                                                                    </tr>
                                                                    <tr v-for="c in detalles_producto.CARACTERISTICAS" v-if="detalles_producto.CARACTERISTICAS.length != 0">
                                                                        <th class="text-full-black">{{ c.CARACTERISTICA }}</th>
                                                                        <td class="text-full-gray-info-table">{{ c.DETALLE }}</td>
                                                                    </tr>
                                                                    <tr v-if="detalles_producto.LOTES && detalles_producto.LOTES.length">
                                                                        <th class="text-full-black">Lote y caducidad</th>

                                                                        <td class="text-full-gray-info-table">
                                                                            <ul style="margin:0; padding-left: 18px;">
                                                                            <li v-for="(l, i) in detalles_producto.LOTES" :key="i">
                                                                                {{ l.LOTE }} - {{ formatear_fecha(l.FECHA_CADUCIDAD) }}
                                                                            </li>
                                                                            </ul>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--div class="tab-pane fade" id="id-add" role="tabpanel" aria-labelledby="id-add-in" v-if="detalles_producto.CARACTERISTICAS.length != 0">
                                                    <div class="additional-info">
                                                        
                                                    </div>
                                                </div->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- product-desc-area end -->
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!-- shop-banner-area end -->

    
</div>
<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
        appearance: input;
    }

    .btn-custom-count {
        position: absolute;
        top: 8px;
        left: 9px;
        font-size: 20px;
        color: #c4bedd;
        cursor: pointer;
        line-height: 1;
        width: 40px;
        height: 40px;
        background: #ffffff;
        font-size: 16px;
        text-align: center;
        line-height: 40px;
        font-weight: 500;
        border-radius: 50%;
        transition: 0.3s;
        border: none;
    }

    .count-custom .btn-custom-count:hover {
        background: #f42516;
        color: #ffffff;
    }

    .count-custom {
        position: relative;
        display: inline-block;
    }

    .count-custom input {
        height: 55px;
        width: 165px;
        border: 0;
        text-align: center;
        -moz-appearance: none;
        appearance: none;
        background: #cddcf7;
        border-radius: 30px;
        font-weight: 500;
        color: #747691;
        font-size: 16px;
    }
</style>

<script>
    var global_id_producto = '<?= $_REQUEST["id"] ?? '' ?>';
    if (global_id_producto === undefined || global_id_producto === "") {
        window.location.replace("./inicio");
    }
</script>