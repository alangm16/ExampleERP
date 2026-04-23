<?php
$usuario = $_SESSION['usuario'] ?? '';
?>
<script>
    var usuario = '<?php echo $usuario; ?>';
</script>

<style>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity .18s ease;
    }

    .fade-enter,
    .fade-leave-to {
        opacity: 0;
    }

    .coupon-strip {
        width: 100%;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-top: 4px solid #6c757d;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #495057;
        cursor: pointer;
        border-radius: 4px;
        font-size: 1rem;
        font-family: inherit;
        font-weight: 400;
    }

    .coupon-strip:hover {
        background: #f1f3f4;
    }

    .coupon-icon {
        font-size: 1.2rem;
        color: #6c757d;
    }

    .coupon-text {
        font-size: 1.3rem;
        line-height: 1.4;
        font-family: inherit;
    }

    .coupon-text strong {
        color: #343a40;
        font-weight: 500;
    }

    .coupon-panel {
        border: 1px solid #e9ecef;
        border-top: none;
        border-radius: 0 0 4px 4px;
        background: #fff;
        padding: 20px;
    }

    .coupon-panel .btn {
        height: 38px;
        padding: 8px 16px;
        font-size: 1.1rem;
        background-color: #343a40;
        border-color: #343a40;
        color: #ffffff;
        border-radius: 4px;
        font-weight: 500;
        min-width: 120px;
    }

    .coupon-panel .btn:hover {
        background-color: #23272b;
        border-color: #1d2124;
        color: #ffffff;
    }

    .coupon-panel .btn:disabled {
        background-color: #343a40;
        border-color: #343a40;
        color: #ffffff;
        opacity: 1;
    }

    .coupon-panel .form-control {
        height: 38px;
        border-radius: 4px;
    }

    .gap-2 {
        gap: .5rem;
    }
    [v-cloak]{
        display:none;
    }
</style>

<body class="checkoutp">
    <main class="page-wrapper">
        <main>
            <section class="bg-white" style="margin-top: 10rem;" id="vue-content">
                <div class="container forms">
                    <h2>Checkout</h2>
                    <div class="coupon-wrapper mb-4" v-if="!hayTarjetaRegalo">

                        <!-- BARRA (abre/cierra el panel) -->
                        <div v-if="!cuponAplicado"
                            class="coupon-strip"
                            @click="mostrarCuadroCupon = !mostrarCuadroCupon">
                            <i class="fas fa-tag coupon-icon" aria-hidden="true"></i>
                            <span class="coupon-text">
                                ¿Tienes un cupón, tarjeta de regalo o código promocional? <strong>Haz clic aquí para introducir tu código</strong>
                            </span>
                        </div>

                        <!-- PANEL -->
                        <transition name="fade" v-cloak>
                            <div v-if="!cuponAplicado && mostrarCuadroCupon" class="coupon-panel">
                                <p class="mb-2">Si tienes un código de cupón o tarjeta de regalo, aplícalo abajo.</p>
                                <div class="d-flex gap-2">
                                    <input v-model.trim="cuponCodigo"
                                        type="text"
                                        class="form-control input-email"
                                        placeholder="Código del cupón"
                                        @keyup.enter="aplicar_cupon">
                                    <button class="btn btn-primary"
                                        @click="aplicar_cupon"
                                        type="button">
                                        <span v-if="!aplicandoCupon">Aplicar cupón</span>
                                        <span v-else>Aplicando…</span>
                                    </button>
                                </div>
                            </div>
                        </transition>
                    </div>

                    <div class="row">
                        <!-- Formulario principal -->
                        <div class="col-md-7 col-12">
                            <div class="title-form-checkout">
                                <h3>Facturación y envío</h3>
                                <hr class="mt-2 mb-4">
                            </div>
                            <form class="form">
                                <div class="form-body">
                                    <div class="row">
                                        <!-- Nombre -->
                                        <div class="col-6 espacio">
                                            <label class="lbl-checkout">
                                                Nombre completo<span class="text-danger">*</span>
                                            </label>
                                            <input v-model="datos_contacto.NOMBRE_CLIENTE" type="text" placeholder="Tu nombre completo"
                                                class="form-control form-control-md input-email"
                                                name="firstname" required
                                                @blur="capitalizarNombre"
                                                :class="{'input-error': datos_contacto.NOMBRE_CLIENTE && !validarNombreCompleto()}">
                                        </div>
                                        <!-- Teléfono -->
                                        <div class="col-6">
                                            <label class="lbl-checkout">
                                                Teléfono<span class="text-danger">*</span>
                                            </label>
                                            <input
                                                v-model="datos_contacto.TELEFONO"
                                                type="tel" placeholder="Tu número de teléfono"
                                                class="form-control form-control-md input-email"
                                                :class="{'input-error': datos_contacto.TELEFONO && !telefono_valido}"
                                                name="phone"
                                                required
                                                inputmode="numeric"
                                                pattern="[0-9]*"
                                                maxlength="10"
                                                @input="datos_contacto.TELEFONO = datos_contacto.TELEFONO.replace(/[^0-9]/g, ''); telefono_valido = validar_telefono(datos_contacto.TELEFONO)">
                                            <small v-if="datos_contacto.TELEFONO && !telefono_valido" class="text-danger" style="display: block; margin-top: 5px;">
                                                El teléfono debe tener exactamente 10 dígitos
                                            </small>
                                        </div>
                                        <!-- Correo electrónico -->
                                        <div class="col-12">
                                            <label class="lbl-checkout">
                                                Correo electrónico<span class="text-danger">*</span>
                                            </label>
                                            <input v-model="datos_contacto.EMAIL" type="email" placeholder="Tu correo electrónico"
                                                class="form-control form-control-md input-email" name="email" required
                                                @input="limpiar_email"
                                                @blur="validar_email_tiempo_real"
                                                :class="{'input-error': datos_contacto.EMAIL && !email_valido}">
                                            <small v-if="datos_contacto.EMAIL && !email_valido" class="text-danger">Correo electrónico no válido</small>
                                        </div>

                                        <!-- Campos de tarjetas de regalo -->
                                        <template v-if="hayTarjetaRegalo && tarjetas_regalo_destinatarios.length > 0" v-cloak>
                                            <template v-for="(destinatario, index) in tarjetas_regalo_destinatarios">
                                                <div :key="'tarjeta-' + index" class="col-12">
                                                    <div class="border-top my-4"></div>
                                                    <h4 class="mb-3" style="font-weight: 600;">Información de la tarjeta de regalo #{{ index + 1 }}</h4>
                                                    <p class="text-muted mb-3" style="font-size: 0.9rem;">{{ destinatario.NOMBRE_PRODUCTO }} - {{ formatoMoneda(destinatario.MONTO) }}</p>
                                                </div>
                                                <!-- Nombre del destinatario -->
                                                <div :key="'nombre-' + index" class="col-12">
                                                    <label class="lbl-checkout">
                                                        Nombre del destinatario<span class="text-danger">*</span>
                                                    </label>
                                                    <input v-model="destinatario.NOMBRE" type="text" :placeholder="'Nombre completo del destinatario ' + (index + 1)"
                                                        class="form-control form-control-md input-email" :name="'destinatario_nombre_' + index" required>
                                                </div>
                                                <!-- Correo del destinatario -->
                                                <div :key="'email-' + index" class="col-12">
                                                    <label class="lbl-checkout">
                                                        Correo del destinatario<span class="text-danger">*</span>
                                                    </label>
                                                    <input v-model="destinatario.EMAIL" type="email" :placeholder="'Correo electrónico del destinatario ' + (index + 1)"
                                                        class="form-control form-control-md input-email" :name="'destinatario_email_' + index" required
                                                        @input="limpiar_email_destinatario(index)"
                                                        @blur="validar_email_destinatario(index)"
                                                        :class="{'input-error': destinatario.EMAIL && !email_destinatarios_validos[index]}">
                                                    <small v-if="destinatario.EMAIL && !email_destinatarios_validos[index]" class="text-danger">Correo electrónico no válido</small>
                                                </div>
                                                <!-- Mensaje de la tarjeta -->
                                                <div :key="'mensaje-' + index" class="col-12">
                                                    <label class="lbl-checkout">
                                                        Mensaje de la tarjeta
                                                    </label>
                                                    <textarea v-model="destinatario.MENSAJE" :placeholder="'Escribe un mensaje personalizado para la tarjeta #' + (index + 1) + ' (opcional)'"
                                                        class="form-control input-email" :name="'destinatario_mensaje_' + index" rows="4"></textarea>
                                                </div>
                                                <div :key="'separador-' + index" class="col-12" v-if="index < tarjetas_regalo_destinatarios.length - 1">
                                                    <div class="border-top my-4"></div>
                                                </div>
                                            </template>
                                            <div class="col-12">
                                                <div class="border-top my-4"></div>
                                            </div>
                                        </template>

                                        <!-- País / Región (fijo) -->
                                        <div class="col-12 pb-1" v-if="!soloTarjetasRegalo">
                                            <label class="lbl-checkout">
                                                País / Región<span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control input-email" disabled>
                                                <option value="Mexico" selected>México</option>
                                            </select>
                                        </div>

                                        <!-- Método de entrega -->
                                        <div class="col-12 pb-3" v-if="!soloTarjetasRegalo">
                                            <label class="lbl-checkout">
                                                Método de entrega<span class="text-danger">*</span>
                                            </label>

                                            <!-- Select con pickup condicional -->
                                            <select class="form-control input-email" v-model="datos_contacto.TIPO" required>
                                                <!-- Siempre mostrar envío -->
                                                <option value="ENVÍO">Envío a domicilio</option>

                                                <!-- Solo mostrar pickup si está habilitado Y todos los productos lo permiten -->
                                                <option value="PICKUP" v-if="mostrarOpcionPickup">
                                                    Recoger en sucursal
                                                </option>
                                            </select>

                                           
                                            <div v-if="PICKUP_AVAILABLE && !todosPermitPickup" class="alert " role="alert">
                                                <h6 class="alert-heading">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    Pickup no disponible para este pedido
                                                </h6>
                                               

                                                <!-- Productos que SÍ permiten pickup -->
                                                <div v-if="productosConPickup.length > 0" class="mb-3">
                                                    <strong class="text-primary">
                                                        <i class="fas fa-store"></i> Pueden recogerse en sucursal y envío a domicilio:
                                                    </strong>
                                                    <ul class="mb-1 ml-3">
                                                        <li v-for="p in productosConPickup" :key="'pickup-' + p.ID_PRODUCTO" style="list-style-type: disc;">
                                                            {{ p.NOMBRE_PRODUCTO }}
                                                        </li>
                                                    </ul>
                                                </div>

                                                
                                                <div v-if="productosSinPickup.length > 0">
                                                    <strong class="text-success">
                                                        <i class="fas fa-truck"></i> Solo envío a domicilio:
                                                    </strong>
                                                    <ul class="mb-1 ml-3">
                                                        <li v-for="p in productosSinPickup" :key="'envio-' + p.ID_PRODUCTO" style="list-style-type: disc;">
                                                            {{ p.NOMBRE_PRODUCTO }}
                                                        </li>
                                                    </ul>
                                                </div>

                                                <p class="mb-0">
                                                    <strong>Por esta razón, solo está disponible el envío a domicilio para este pedido.</strong>
                                                </p>
                                                <hr>
                                            </div>

                                            
                                            <div v-if="datos_contacto.TIPO === 'PICKUP' && mostrarOpcionPickup"
                                                class="alert alert-dark mt-2 mb-2" role="alert">
                                                <small>
                                                    <i class="fas fa-check-circle"></i>
                                                    Todos los productos pueden recogerse en sucursal.
                                                </small>
                                            </div>



                                            <small v-if="datos_contacto.TIPO === 'PICKUP'" class="form-text text-muted" v-cloak>
                                                ¿Cómo deseas recibir tus productos?
                                            </small>
                                        </div>

                                        <div class="col-12" v-if="datos_contacto.TIPO == 'PICKUP' && !soloTarjetasRegalo">
                                            <div class="form-group">
                                                <label class="lbl-checkout d-block">
                                                    Elige la sucursal donde deseas recoger tu pedido
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control input-email" v-model="sucursal_elegida" required>
                                                    <option v-for="almacen in lista_almacenes" :value="almacen.ID">
                                                        {{ almacen.NOMBRE_ALMACEN }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- ===== Campos para ENVÍO ===== -->
                                        <div v-else-if="!soloTarjetasRegalo" class="col-12">
                                            <div class="row">
                                                <!-- Direcciones de envío guardadas (solo para usuarios logueados) -->
                                                <div v-if="direcciones_envio.length > 0" class="col-12 mb-3" v-cloak>
                                                    <label class="lbl-checkout">Direcciones de envío</label>
                                                    <select class="form-control input-email" v-model="direccion_envio_seleccionada_id" @change="cargar_direccion_envio_seleccionada()">
                                                        <option value="" disabled>Seleccione su dirección de envío</option>
                                                        <option v-for="dir in direcciones_envio" :key="dir.ID" :value="dir.ID">
                                                            {{ obtener_nombre_direccion_envio(dir) }}
                                                        </option>
                                                    </select>
                                                    <small class="form-text text-muted">Puedes editar tus direcciones desde tu perfil</small>
                                                </div>
                                                <div v-if="direcciones_envio.length > 0" class="col-12">
                                                    <hr class="my-2">
                                                </div>
                                                <!-- Dirección principal -->
                                                <div class="col-12 mb-3">
                                                    <label class="lbl-checkout">Calle<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.CALLE" name="streetaddress" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Número exterior<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.NUMERO_EXTERNO" name="externalnumber" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Número interior (opcional)</label>
                                                    <input v-model="direccion.NUMERO_INTERNO" name="internalnumber" type="text" class="form-control form-control-md input-email">
                                                </div>
                                                <div class="col-12">
                                                    <hr class="my-2">
                                                </div>
                                                <!-- Entre calles -->
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Entre calle 1<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.CALLE_1" name="street1" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Entre calle 2<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.CALLE_2" name="street2" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-12">
                                                    <hr class="my-2">
                                                </div>
                                                <!-- Colonia y ciudad -->
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Colonia<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.COLONIA" name="neighborhood" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Localidad / Ciudad<span class="text-danger">*</span></label>
                                                    <input v-model="direccion.MUNICIPIO" name="city" type="text" class="form-control form-control-md input-email" required>
                                                </div>
                                                <div class="col-12">
                                                    <hr class="my-2">
                                                </div>
                                                <!-- Estado y CP -->
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Región / Estado<span class="text-danger">*</span></label>
                                                    <select class="form-control input-email" v-model="direccion.ESTADO_COSTO_ENVIO" name="state" @change="calcular_envio" required>
                                                        <option v-for="estado in estados_costos_envio" :value="estado">{{ estado.ESTADO }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Código postal<span class="text-danger">*</span></label>

                                                    <input v-model="direccion.CODIGO_POSTAL" name="zip" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="5" class="form-control form-control-md input-email" list="lista-cp" required
                                                        @input="
                                                                direccion.CODIGO_POSTAL = direccion.CODIGO_POSTAL
                                                                                            .toString()
                                                                                            .replace(/[^0-9]/g,'')
                                                                                            .slice(0,5)
                                                            ">
                                                    <small v-if="mensajeCP" class="text-danger">{{ mensajeCP }}</small>
                                                </div>
                                                <!-- Datalist para códigos postales -->
                                                <datalist id="lista-cp">
                                                    <option v-for="cp in codigos_cp"
                                                        :key="cp.CLAVE"
                                                        :value="cp.CLAVE">
                                                        {{ cp.ESTADO }}
                                                    </option>
                                                </datalist>
                                                <div class="col-12">
                                                    <hr class="my-2">
                                                </div>
                                                <!-- Información adicional -->
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Referencias <span class="text-danger">*</span></label>
                                                    <textarea v-model="direccion.REFERENCIAS" name="references" class="form-control input-email" rows="4" required></textarea>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="lbl-checkout">Indicaciones del pedido (opcional)</label>
                                                    <textarea v-model="direccion.INDICACIONES" name="ordernotes" class="form-control input-email" rows="4"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-5 col-12">
                            <div class="card border">
                                <div class="card-body p-5">
                                    <div v-if="productosAgotados.length > 0" class="alert alert-danger" role="alert" v-cloak>
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Algunos productos de tu carrito están agotados: <strong>{{ nombresAgotados }}</strong>. Por favor elimínalos o crea un nuevo pedido.
                                    </div>
                                    <h1 class=" pt-3 card-title pb-3"><Strong>Tu pedido</Strong></h1>

                                    <div class="row">
                                        <div class="col-8">
                                            <p><strong>Producto</strong></p>
                                        </div>
                                        <div class="col-4">
                                            <p><strong>Subtotal</strong></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="border-top my-3"></div>
                                                    <!-- Línea divisora con margen -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Funcionalidad productos en carrito -->
                                    <div class="row d-flex align-items-center" v-for="producto in carrito"
                                        :key="producto.ID_PRODUCTO">
                                        <div class="col-8" :style="Number(producto.PRODUCTO_AGOTADO) === 1 ? 'background:#fff3f3;border-left:4px solid #dc3545;border-radius:6px;padding:6px;' : ''">
                                            <div class="productos text-black">
                                                <a :href="'./producto/' + producto.ID_PRODUCTO" target="_blank"
                                                    style="color: black !important;">
                                                    {{ producto.NOMBRE_PRODUCTO }}
                                                </a>
                                                <span v-if="Number(producto.PRODUCTO_AGOTADO) === 1" class="ml-2" style="color:#dc3545;font-weight:bold;">
                                                    agotado
                                                </span>
                                                <br>
                                                <small v-if="!(producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO === '1' || parseInt(producto.ES_TARJETA_REGALO) === 1)" :class="producto.PERMITE_PICKUP == 1 ? 'text-primary' : 'text-success'">
                                                    <i :class="producto.PERMITE_PICKUP == 1 ? 'fas fa-store' : 'fas fa-truck'"></i>
                                                    {{ producto.PERMITE_PICKUP == 1 ? 'Permite pickup y envío a domicilio' : 'Solo domicilio' }}
                                                </small>
                                                <br>
                                                <i class="fas fa-times ml-0 mt-1"></i>
                                                <span>{{ producto.CANTIDAD }}</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="total">
                                                <p>{{ producto.TOTAL | divisa }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="border-top my-3"></div>
                                                    <!-- Línea divisora con margen -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <template v-if="cuponAplicado" v-cloak>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="border-top my-3"></div>
                                                        <!-- Línea divisora con margen -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div v-if="cuponAplicado" class="row d-flex align-items-center" v-cloak>
                                            <div class="col-8">
                                                <p><strong>Descuento
                                                        ({{ cuponAplicado.TIPO==='Porcentaje'
                                                    ? cuponAplicado.VALOR+'%' : (cuponAplicado.VALOR | divisa) }})</strong></p>
                                                <small class="text-secondary">Cupón <b>{{ cuponAplicado.CODIGO }}</b></small>
                                            </div>
                                            <div class="col-4">
                                                <p class="text-center">-{{ descuento | divisa }}</p>
                                                <div class="d-flex justify-content-center">
                                                    <button v-if="cuponAplicado" @click="quitar_cupon" class="btn btn-outline-danger p-0 px-2">
                                                        Quitar cupón
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="border-top my-3" v-if="cuponAplicado" v-cloak></div>
                                    </template>


                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="border-top my-3"></div>
                                                    <!-- Línea divisora con margen -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="row d-flex align-items-center">
                                        <div class="col-8">
                                            <p><strong>Subtotal</strong></p>
                                        </div>
                                        <div class="col-4">
                                            <p><strong>{{ subtotal | divisa }}</strong></p>
                                        </div>
                                    </div>

                    <template v-if="datos_contacto.TIPO === 'ENVÍO' && !soloTarjetasRegalo">
                        <div class="border-top my-3"></div> <!-- Línea divisora con margen -->
                        <div class="row d-flex align-items-center">
                            <div class="col-8">
                                <p>Shipping</p>
                            </div>
                            <div class="col-4 text-end">
                                <!-- Envío gratis por múltiples razones -->
                                <p style="color: green !important;" v-if="CARRITO_ENVIO_GRATIS || 
                                   (cuponAplicado && cuponAplicado.TIPO === 'Porcentaje' && parseFloat(cuponAplicado.VALOR) === 100) ||
                                   (costoenvio !== null && costoenvio <= 0) ||
                                   (costoenvio === null && monto_minimo_envio_gratis && subtotal >= monto_minimo_envio_gratis)">¡Envío gratuito!</p>
                                <!-- Mostrar costo cuando hay precio -->
                                <p v-else-if="costoenvio !== null && costoenvio > 0">${{ parseFloat(costoenvio).toFixed(2) }}</p>
                                <!-- Cuando no se ha calculado el envío y no alcanza el mínimo -->
                                <p v-else class="text-muted">Calcula tu envío</p>
                            </div>
                        </div>
                        <div v-if="monto_minimo_envio_gratis && subtotal < monto_minimo_envio_gratis && !CARRITO_ENVIO_GRATIS && (!cuponAplicado || cuponAplicado.TIPO !== 'Porcentaje' || parseFloat(cuponAplicado.VALOR) !== 100)" class="row mt-2">
                            <div class="col-12 text-center">
                                <small class="text-info" style="color: #000 !important;">
                                    <i class="fas fa-info-circle" style="color: #000 !important;"></i> Agrega {{ formatoMoneda(monto_minimo_envio_gratis - subtotal) }} más para obtener envío gratis
                                </small>
                            </div>
                        </div>
                    </template>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="border-top my-3"></div>
                                                    <!-- Línea divisora con margen -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row d-flex align-items-center">
                                        <div class="col-8">
                                            <p>Total</p>
                                        </div>
                                        <div class="col-4">
                                            <p>{{total | divisa}}</p>
                                        </div>
                                    </div>
                                    <div class="row pb-2 ">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="border-top my-3"></div>
                                                    <!-- Línea divisora con margen -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Opciones de métodos de pago -->
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <h5 style="font-weight: 600; margin-bottom: 1rem;">Método de pago</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12" v-for="metodo in metodos_pago" :key="metodo.ID">
                                            <div class="form-check mb-3" :style="{'background': metodo_pago === metodo.ID ? '#f7fafd' : '#ffffff', 'border': metodo_pago === metodo.ID ? '2px solid #000000' : '2px solid #e0e0e0', 'border-radius': '8px', 'padding': '1em', 'display': 'flex', 'align-items': 'center', 'cursor': 'pointer', 'transition': 'all 0.3s ease'}" @click="metodo_pago = metodo.ID">
                                                <input class="form-check-input" type="radio" :id="'metodo_' + metodo.ID" :value="metodo.ID" v-model="metodo_pago" style="transform: scale(1.3); margin-right: 1em; margin-left: 10px; cursor: pointer;">
                                                <label class="form-check-label pl-3 d-flex flex-column" :for="'metodo_' + metodo.ID" style="cursor: pointer; flex: 1;">
                                                    <div class="d-flex align-items-center" style="font-weight: bold; color: #000000; font-size: 1.1em;">
                                                        <i :class="metodo.ICONO" style="font-size: 1.5em; margin-right: 15px; color: #000000;"></i>
                                                        <span>{{metodo.NOMBRE}}</span>
                                                    </div>
                                                    <small style="margin-left: 50px; color: #666; margin-top: 5px;">{{metodo.DESCRIPCION}}</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Fin opciones de métodos de pago -->

                                    <div class="row pb-2">
                                        <div class="col-12">
                                            <p>Tus datos personales se utilizarán para procesar tu pedido, mejorar tu
                                                experiencia en esta web y otros propósitos descritos en nuestra política
                                                de privacidad.</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="checkDefault"
                                                    v-model="terminos_y_condiciones">
                                                <label class="form-check-label pl-3" for="checkDefault">
                                                    <strong>
                                                        <a href="./terminos-condiciones" target="_blank"
                                                            style="color: gray !important;">
                                                            He leído y estoy de acuerdo con los términos y condiciones
                                                            de la
                                                            web
                                                        </a>
                                                        <sup style="font-size: 1.3rem; color: red;">*</sup>
                                                    </strong>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row compra pt-2">
                                        <div class="col-12">
                                            <a class="btn" v-on:click="guardar_pedido"
                                                :disabled="guardado || hayMezclaEnvioPickup || (metodo_pago === 'card' && !telefono_valido)"><span>Realizar el pedido</span></a>

                                            <!-- Alerta cuando hay productos mixtos -->
                                            <div v-if="hayMezclaEnvioPickup" class=" " role="alert">
                                                <small><i class="fas fa-exclamation-triangle"></i> No puedes continuar con productos de diferentes tipos de entrega en el mismo carrito</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        </main>
    </main>
</body>
<style>
    .input-error {
        border: 2px solid #e3342f !important;
        background: #fff6f6 !important;
    }

    .input-email {
        font-size: 1.6rem !important;
        font-weight: 500 !important;
        color: #212529 !important;
        padding: 12px 16px !important;
    }

    .input-email::placeholder {
        color: #6c757d !important;
        font-size: 1.6rem !important;
        opacity: 0.8;
    }

    select.input-email {
        font-size: 1.6rem !important;
        font-weight: 500 !important;
        color: #212529 !important;
        padding: 12px 16px !important;
    }

    textarea.input-email {
        font-size: 1.6rem !important;
        font-weight: 500 !important;
        color: #212529 !important;
        padding: 12px 16px !important;
    }
</style>