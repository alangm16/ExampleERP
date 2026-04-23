<style>
    .carrito-imagen-div {
        height: 100px;
        width: 100px;
    }

    .carrito-imagen-div img {
        object-fit: contain!important;
        width: 100%;
        height: 100%;
    }

    .pedido-resumen-sticky {
        position: sticky;
        top: 6rem;
    }
    .carrito-no-hover{
        text-decoration: none;
    }
    .carrito-no-hover:hover{
        color: inherit;
    }
</style>
<?php if(!isset($_REQUEST["step"])): ?>
<script>
    window.location.replace("./carrito");
</script>
<?php endif; ?>
<script>
    var step = '<?=$_REQUEST["step"]?>';
</script>
<script>
    function mostrarAlerta() {
        var productosConAdvertencia = document.querySelectorAll('.product-warning-container');

        if (productosConAdvertencia.length > 0) {
            alert("Tienes productos en tu carrito que solamente se pueden entregar en tienda física.");
        }
    }
    
    document.addEventListener("DOMContentLoaded", function() {
        var intervalo = setInterval(function() {
            if (document.readyState === "complete") {
                mostrarAlerta();
                clearInterval(intervalo);
            }
        }, 100);
    });
</script>
<!-- Start of Main -->
<main class="main cart">
    <!-- Start of Breadcrumb -->
    <nav class="breadcrumb-nav">
        <div class="container">
            <ul class="breadcrumb shop-breadcrumb bb-no">
                <li <?php if($_REQUEST["step"] == "carrito") echo 'class="active"'?> ><a class="carrito-no-hover">Carrito</a></li>
                <li <?php if($_REQUEST["step"] == "pagar") echo 'class="active"'?> ><a class="carrito-no-hover">Datos de Envío</a></li>
                <li><a class="carrito-no-hover">Resumen</a></li>
            </ul>
        </div>
    </nav>
    <!-- End of Breadcrumb -->

    <!-- Start of PageContent -->
    <div class="page-content">
        <div class="container">
            <div class="row gutter-lg mb-10">
                <?php if($_REQUEST["step"] == "carrito"): ?>
                <div class="col-lg-8 pr-lg-4 mb-6" id="vue-carrito">
                    <table v-if="carrito.length > 0" class="shop-table cart-table">
                        <thead>
                            <tr>
                                <th class="product-name"><span>Producto</span></th>
                                <th></th>
                                <th class="product-price"><span>Precio</span></th>
                                <th class="product-quantity"><span>Cantidad</span></th>
                                <th class="product-subtotal"><span>Subtotal</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="producto in carrito" :key="producto.ID">
                                <td class="product-thumbnail">
                                    <div class="p-relative">
                                        <a :href="'<?php echo $ref_rel;?>producto/'+producto.PERMALINK">
                                            <figure class="carrito-imagen-div">
                                                <img :src="getRutaImagen(producto)" alt="product"
                                                    width="300" height="338">
                                            </figure>
                                        </a>
                                        <button @click="removeFromCarrito(producto)" class="btn btn-close"><i
                                                class="fas fa-times"></i></button>
                                    </div>
                                </td>
                                <td class="product-name">
                                    <a :href="'<?php echo $ref_rel;?>producto/'+producto.PERMALINK">
                                        {{producto.NOMBRE}}
                                    </a>
                                    <div class="product-warning-container" style="margin: 5px 5px 0px 0px" v-if="producto.ETIQUETAS.toLowerCase().includes('liquido') || producto.ETIQUETAS.toLowerCase().includes('liquidos') || producto.ETIQUETAS.toLowerCase().includes('líquido') || producto.ETIQUETAS.toLowerCase().includes('líquidos')">
                                        <p class="product-warning-message">Este producto solo puede retirarse en tienda física.</p>
                                    </div>
                                </td>
                                <td class="product-price"><span class="amount">${{producto.PRECIO}}</span></td>
                                <td class="product-quantity">
                                    <div class="input-group">
                                        <input v-model="producto.CANTIDAD" class="form-control" type="number" @blur="validarCantidad(producto)" >
                                        <button class="quantity-plus w-icon-plus" @click="incrementarCantidad(producto, false)"></button>
                                        <button class="quantity-minus w-icon-minus" @click="decrementarCantidad(producto, false)"></button>
                                    </div>
                                </td>
                                <td class="product-subtotal">
                                    <span class="amount">{{carritoProductoTotal(producto) | divisa}}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table v-else class="shop-table cart-table">
                        <thead>
                            <tr>
                                <th class="product-name"><span>Tu carrito se encuentra actualmente vacío</span></th>
                            </tr>
                        </thead>
                    </table>

                    <div class="cart-action mb-6">
                        <a @click="guardarYRedireccionar('tienda')" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto"><i class="w-icon-long-arrow-left"></i>Continuar comprando</a>
                        <button v-if="carrito.length != 0" @click="limpiarCarrito();guardarCarrito(true)" class="btn btn-rounded btn-default btn-clear" name="clear_cart" value="Clear Cart">Limpiar carrito</button> 
                        <button @click="guardarCarrito(true)" class="btn btn-rounded btn-update" name="update_cart" value="Update Cart">Actualizar carrito</button>
                    </div>
                    <div class="container" id="content" style="display: none;">
                        <div class="row">
                            <form class="form checkout-form" action="pagar" method="post">
                                <div class="col-lg-12 pr-lg-4 mb-4">
                                    <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                        Datos de facturación
                                    </h3>
                                    <div class="row">
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>RAZON SOCIAL O NOMBRE *</label>
                                                <input type="text" class="form-control form-control-md" v-model="factura.NOMBRE" name="NOMBRE" >
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>RFC *</label>
                                                <input type="text" class="form-control form-control-md" v-model="factura.RFC" name="RFC">
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>TIPO DE PERSONA *</label>
                                                <select name="" type="text" v-model="factura.PERSONA" class="form-control form-control-md">
                                                        <option value="Fisica">Fisica</option>
                                                        <option value="Moral">Moral</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row gutter-sm">
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>DIRECCION *</label>
                                                <input type="text" class="form-control form-control-md" v-model="factura.DIRECCION" name="DIRECCION">
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>CP *</label>
                                                <input type="number" class="form-control form-control-md" v-model="factura.CP" name="CP">
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label>CORREO ELECTRONICO *</label>
                                                <input type="email" class="form-control form-control-md" v-model="factura.CORREO" name="CORREO">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row gutter-sm">
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <label>REGIMEN FISCAL *</label>
                                                <select name="REGIMEN" v-model="factura.REGIMEN" type="text" class="form-control form-control-md">
                                                        <option value="Incorporación fiscal">Incorporación fiscal</option>
                                                        <option value="Actividades empresariales y profesionales">Actividades empresariales y profesionales</option>
                                                        <option value="Arrendamiento de Inmuebles">Arrendamiento de Inmuebles</option>
                                                        <option value="Servicios profesionales">Servicios profesionales</option>
                                                        <option value="Régimen simplificado de confianza">Régimen simplificado de confianza</option>
                                                        <option value="Régimen de Actividades Empresariales con ingresos a través de Plataformas Tecnológicas">Régimen de Actividades Empresariales con ingresos a través de Plataformas Tecnológicas</option>
                                                        <option value="Régimen de sueldos y salarios">Régimen de sueldos y salarios</option>
                                                        <option value="Enagenación de bienes">Enagenación de bienes</option>
                                                        <option value="Ingresos por intereses">Ingresos por intereses</option>
                                                        <option value="Ingresos por dividendos">Ingresos por dividendos</option>
                                                        <option value="Demás ingresos">Demás ingresos</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <label>USO DEL CFDI *</label>
                                                <select name="CFDI" v-model="factura.CFDI" type="text" class="form-control form-control-md">
                                                        <option value="Adquisición de mercancías">Adquisición de mercancías</option>
                                                        <option value="Devoluciones, descuentos o bonificaciones">Devoluciones, descuentos o bonificaciones</option>
                                                        <option value="Gastos en general">Gastos en general</option>
                                                        <option value="Construcciones">Construcciones</option>
                                                        <option value="Mobiliario y equipo de oficina por inversiones">Mobiliario y equipo de oficina por inversiones</option>
                                                        <option value="Equipo de transporte">Equipo de transporte</option>
                                                        <option value="Equipo de computo y accesorios">Equipo de computo y accesorios</option>
                                                        <option value="Dados, troqueles, moldes, matrices y herramental">Dados, troqueles, moldes, matrices y herramental</option>
                                                        <option value="Comunicaciones telefónicas">Comunicaciones telefónicas</option>
                                                        <option value="Comunicaciones satelitales">Comunicaciones satelitales</option>
                                                        <option value="Otra maquinaria y equipo">Otra maquinaria y equipo</option>
                                                        <option value="Sin efectos fiscales">Sin efectos fiscales</option>
                                                        <option value="Pagos">Pagos</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                                <!-- <div class="col-xs-6">
                                    <button type="submit" class="btn btn-block btn-dark btn-icon-right btn-rounded btn-checkout">
                                        GUARDAR DATOS DE FACTURACION<i class="w-icon-long-arrow-right"></i>
                                    </button>
                                </div> -->
                            </form>
                        </div>  
                    </div>
                    <p></p>

                    <div  v-if="carrito.length > 0" class="coupon">
                        <h5 class="title coupon-title font-weight-bold text-uppercase">Cupón de descuento</h5>
                        <input v-model="cuponNombre" :disabled="cuponValidar" type="text" class="form-control mb-4" placeholder="Introduce tu cupón aquí..." />
                        <p v-if="cuponMsg.length > 0">{{cuponMsg}}</p>
                        <button class="btn btn-dark btn-outline btn-rounded" @click="buscarCupon()" :disabled="cuponValidar">Aplicar cupón</button>
                        <button v-show="cuponValidar" class="btn btn-dark btn-outline btn-rounded" @click="reiniciarCupon()">Reiniciar</button>
                    </div>
                </div>
                
                <div class="col-lg-4 sticky-sidebar-wrapper" id="vue-content">
                    <div class="pedido-resumen-sticky">
                        <div class="cart-summary mb-4">
                            <h3 class="cart-title text-uppercase">Total del carrito</h3>
                            <div class="cart-subtotal d-flex align-items-center justify-content-between">
                                <label class="ls-25">Subtotal</label>
                                <span>{{subtotal | divisa}}</span>
                            </div>

                            <hr class="divider">

                            <ul class="shipping-methods mb-2">
                                <li>
                                    <label
                                        class="shipping-title text-dark font-weight-bold">Envío</label>
                                </li>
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
                            </ul>

                    

                            <hr class="divider mb-6">
                            <div class="order-total d-flex justify-content-between align-items-center">
                                <label>Total</label>
                                <span class="ls-50">{{total | divisa}}</span>
                            </div>
                            <div class="custom-radio m-auto">   
                                <h6 style="text-align: center; font-family: Poppins, sans-serif !important;">¿REQUIERES FACTURA? &nbsp<input class="form-check-input" type="checkbox" name="check" id="check" value="1" onchange="javascript:showContent()"/></h6>
                            </div>
                            <button class="btn btn-block btn-dark btn-icon-right btn-rounded  btn-checkout" :disabled="carrito.length == 0" @click="guardarYRedireccionar('pagar')">
                                Guardar datos y continuar<i class="w-icon-long-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <?php elseif($_REQUEST["step"] == "pagar"): ?>
                    <div id="vue-carrito"></div>
                    <form class="form checkout-form" action="#" method="post" id="vue-content">
                        <div class="row mb-9">
                            <div class="col-lg-7 pr-lg-4 mb-4">
                                <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                    Datos de envío
                                </h3>
                                <div class="row gutter-sm">
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <label>Nombre *</label>
                                            <input v-model="datosOrden.NOMBRE" type="text" class="form-control form-control-md" name="firstname" required="">
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <label>Apellidos *</label>
                                            <input v-model="datosOrden.APELLIDOS" type="text" class="form-control form-control-md" name="lastname" required="">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>País / Region *</label>
                                    <input v-model="datosOrden.PAIS" type="text" class="form-control form-control-md" name="country" required="">
                                    <!-- <div class="select-box">
                                        <select name="country" class="form-control form-control-md">
                                            <option value="default" selected="selected">México
                                            </option>
                                            <option value="us">Estados Unidos</option>
                                        </select>
                                    </div> -->
                                </div>
                                <div class="form-group">
                                    <label>Dirección *</label>
                                    <input v-model="datosOrden.CALLE" type="text" placeholder="Calle" class="form-control form-control-md mb-2" name="street-address-1" required="">

                                    <div class="row gutter-sm">
                                        <div class="col-md-6">
                                                <input v-model="datosOrden.NUM_EXTERIOR" type="text" placeholder="Número exterior" class="form-control form-control-md mb-2" name="street-address-3" required="">
                                        </div>
                                        <div class="col-md-6">
                                            <input v-model="datosOrden.NUM_INTERIOR" type="text" placeholder="Número interior (opcional)" class="form-control form-control-md mb-2" name="street-address-2" required="">
                                        </div>
                                        
                                    </div>
                                    
                                    
                                </div>
                                <div class="row gutter-sm">
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Ciudad / Municipio *</label>
                                            <input v-model="datosOrden.MUNICIPIO" type="text" class="form-control form-control-md" name="town" required="">
                                        </div>
                                        <div class="form-group">
                                            <label>Código Postal *</label>
                                            <input v-model="datosOrden.CODIGO_POSTAL" type="text" class="form-control form-control-md" name="zip" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Estado *</label>
                                            <input v-model="datosOrden.ESTADO" type="text" class="form-control form-control-md" name="state" required="">
                                            <!-- <div class="select-box">
                                                <select name="country" class="form-control form-control-md">
                                                    <option value="default" selected="selected">Ciudad de México</option>
                                                    <option value="uk">Hidalgo</option>
                                                </select>
                                            </div> -->
                                        </div>
                                        <div class="form-group">
                                            <label>Teléfono *</label>
                                            <input v-model="datosOrden.TELEFONO" type="text" class="form-control form-control-md" name="phone" required="">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-5">
                                    <label>Correo electrónico *</label>
                                    <input v-model="datosOrden.EMAIL" type="email" class="form-control form-control-md" name="email" required="">
                                </div>
                                <div class="form-group mt-3">
                                    <label for="order-notes">Notas adicionales (opcional)</label>
                                    <textarea v-model="datosOrden.NOTAS_CLIENTE" class="form-control mb-0" id="order-notes" name="order-notes" cols="30" rows="4" placeholder="Notas sobre tu pedido, e.g notas especiales para la entrega"></textarea>
                                </div>
                                <div class="container" id="content" style="display: none;">
                                    <div class="row">
                                        <form class="form checkout-form" action="pagar" method="post">
                                            <div class="col-lg-12 pr-lg-4 mb-4">
                                                <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                                    Datos de facturación
                                                </h3>
                                                <div class="row">
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>RAZON SOCIAL O NOMBRE *</label>
                                                            <input type="text" class="form-control form-control-md" v-model="factura.NOMBRE" name="NOMBRE" >
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>RFC *</label>
                                                            <input type="text" class="form-control form-control-md" v-model="factura.RFC" name="RFC">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>TIPO DE PERSONA *</label>
                                                            <select name="" type="text" v-model="factura.PERSONA" class="form-control form-control-md">
                                                                    <option value="Fisica">Fisica</option>
                                                                    <option value="Moral">Moral</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row gutter-sm">
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>DIRECCION *</label>
                                                            <input type="text" class="form-control form-control-md" v-model="factura.DIRECCION" name="DIRECCION">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>CP *</label>
                                                            <input type="number" class="form-control form-control-md" v-model="factura.CP" name="CP">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <div class="form-group">
                                                            <label>CORREO ELECTRONICO *</label>
                                                            <input type="email" class="form-control form-control-md" v-model="factura.CORREO" name="CORREO">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row gutter-sm">
                                                <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>REGIMEN FISCAL *</label>
                                                            <select name="REGIMEN" v-model="factura.REGIMEN" type="text" class="form-control form-control-md">
                                                                    <option value="Incorporación fiscal">Incorporación fiscal</option>
                                                                    <option value="Actividades empresariales y profesionales">Actividades empresariales y profesionales</option>
                                                                    <option value="Arrendamiento de Inmuebles">Arrendamiento de Inmuebles</option>
                                                                    <option value="Servicios profesionales">Servicios profesionales</option>
                                                                    <option value="Régimen simplificado de confianza">Régimen simplificado de confianza</option>
                                                                    <option value="Régimen de Actividades Empresariales con ingresos a través de Plataformas Tecnológicas">Régimen de Actividades Empresariales con ingresos a través de Plataformas Tecnológicas</option>
                                                                    <option value="Régimen de sueldos y salarios">Régimen de sueldos y salarios</option>
                                                                    <option value="Enagenación de bienes">Enagenación de bienes</option>
                                                                    <option value="Ingresos por intereses">Ingresos por intereses</option>
                                                                    <option value="Ingresos por dividendos">Ingresos por dividendos</option>
                                                                    <option value="Demás ingresos">Demás ingresos</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>USO DEL CFDI *</label>
                                                            <select name="CFDI" v-model="factura.CFDI" type="text" class="form-control form-control-md">
                                                                    <option value="Adquisición de mercancías">Adquisición de mercancías</option>
                                                                    <option value="Devoluciones, descuentos o bonificaciones">Devoluciones, descuentos o bonificaciones</option>
                                                                    <option value="Gastos en general">Gastos en general</option>
                                                                    <option value="Construcciones">Construcciones</option>
                                                                    <option value="Mobiliario y equipo de oficina por inversiones">Mobiliario y equipo de oficina por inversiones</option>
                                                                    <option value="Equipo de transporte">Equipo de transporte</option>
                                                                    <option value="Equipo de computo y accesorios">Equipo de computo y accesorios</option>
                                                                    <option value="Dados, troqueles, moldes, matrices y herramental">Dados, troqueles, moldes, matrices y herramental</option>
                                                                    <option value="Comunicaciones telefónicas">Comunicaciones telefónicas</option>
                                                                    <option value="Comunicaciones satelitales">Comunicaciones satelitales</option>
                                                                    <option value="Otra maquinaria y equipo">Otra maquinaria y equipo</option>
                                                                    <option value="Sin efectos fiscales">Sin efectos fiscales</option>
                                                                    <option value="Pagos">Pagos</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>  
                                            </div>
                                            <!-- <div class="col-xs-6">
                                                <button type="submit" class="btn btn-block btn-dark btn-icon-right btn-rounded btn-checkout">
                                                    GUARDAR DATOS DE FACTURACION<i class="w-icon-long-arrow-right"></i>
                                                </button>
                                            </div> -->
                                        </form>
                                    </div>  
                                </div>
                                <div class="form-group mb-7">
                                    <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                        Datos de Facturación
                                    </h3>
                                    <span class="form-control form-control-md">
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Nombre:</span> {{factura.NOMBRE}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">RFC:</span> {{factura.RFC}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Correo:</span> {{factura.CORREO}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Código Postal:</span> {{factura.CP}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Dirección:</span> {{factura.DIRECCION}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Tipo de Persona:</span> {{factura.PERSONA}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Tipo de Regimen:</span> {{factura.REGIMEN}}</p>
                                        <p type="text" style="margin-bottom: 10px;"><span class="font-weight-bold">Uso de CFDI:</span> {{factura.CFDI}}</p>
                                    </span>
                                    
                                </div>

                                <div class="cart-action mb-6">
                                    <a href="./carrito" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto"><i class="w-icon-long-arrow-left"></i>Regresar al carrito</a>
                                </div>
                            </div>
                            <div class="col-lg-5 mb-4 sticky-sidebar-wrapper">
                                <div class="cart-summary pedido-resumen-sticky">
                                    <h3 class="title text-uppercase ls-10">Tu pedido</h3>
                                    <div class="order-summary">
                                        <table class="order-table">
                                            <thead>
                                                <tr>
                                                    <th colspan="2">
                                                        <b>Producto</b>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="producto in carrito" class="bb-no">
                                                    <td class="product-name" style="max-width: 100px">{{producto.NOMBRE}} <i class="fas fa-times"></i> <span class="product-quantity">{{producto.CANTIDAD}}</span></td>
                                                    <td class="product-total">{{carritoProductoTotal(producto) | divisa}}</td>
                                                </tr>
                                                <tr v-if="cupon.CUPON" class="bb-no">
                                                    <td class="product-name"><span>Cupón de descuento</span></td>
                                                    <td class="product-total">{{(carritoTotal() - carritoTotal(false) ) | divisa}}</td>
                                                </tr>
                                                <tr class="cart-subtotal bb-no">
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
                                                        <h4 class="title title-simple bb-no mb-1 pb-0 pt-3">Envío
                                                        </h4>
                                                        <ul id="shipping-method" class="mb-4">
                                                            <li>
                                                                <div class="custom-radio">
                                                                    <input type="radio" id="free-shipping" class="custom-control-input" name="shipping" checked>
                                                                    <label v-if="tipoEnvio.TIPO_ENVIO != 'Recoger'" for="free-shipping" class="custom-control-label color-dark">Envío {{tipoEnvio.TIPO_ENVIO}} - {{tipoEnvio.COSTO_ENVIO | divisa}}</label>
                                                                    <label v-else for="free-shipping" class="custom-control-label color-dark">Recoger en tienda - {{tipoEnvio.COSTO_ENVIO | divisa}}</label>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                        <div class="custom-radio m-auto">   
                                                            <h6 style="text-align: center; font-family: Poppins, sans-serif !important;" v-if="datosOrden.DATOS_FACTURA === facturaVacia">¿REQUIERES FACTURA? &nbsp<input class="form-check-input" type="checkbox" name="check" id="check" value="1" onchange="javascript:showContent()"/></h6>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="order-total">
                                                    <th>
                                                        <b>Total</b>
                                                    </th>
                                                    <td>
                                                        <b>{{total | divisa}}</b>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <div class="form-group place-order pt-6">
                                            <button @click.prevent="realizarOrden()" class="btn btn-dark btn-block btn-rounded">Realizar pedido</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->
<script type="text/javascript">
    function showContent() {
        console.log("hola alberto");
        element = document.getElementById("content");
        check = document.getElementById("check");
        if (check.checked) {
            element.style.display='block';
        }
        else {
            element.style.display='none';
        }
    }
</script>
<script>
    var datos=<?php echo json_encode($datos)?>;
</script>
<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>