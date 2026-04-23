<?php
if(!session_id()) {
    session_start();
}
if (isset($_GET['buscar'])) {
    $search = htmlspecialchars($_GET['buscar']);
}
?>

<?php
$current_page = basename($_SERVER['REQUEST_URI'], ".php");
?>
<script>
    var bus = new Vue();
    var ref_rel = '<?= $ref_rel ?>';
</script>

<header class="header header-5" id="vue-header-carrito">
    <div class="header-middle sticky-header">
        <div class="container-fluid header-mv mb-0">
            <div class="header-left" style="margin: 0;">
                <a href="<?= $ref_rel ?>inicio" class="logo" style="margin: 0; min-width: fit-content;">
                    <img src="<?= $ref_rel ?>assets/images/maurten/logos/logo_maurten.png" alt="Molla Logo" style="height: 46px; width: 58px;">
                </a>
            </div><!-- End .header-left -->

            <div class="header-right">
                <nav class="main-nav" style="margin: 0;">
                    <ul class="txtmenumau menu text-lowercase">
                        <li class="megamenu-container">
                            <a href="<?= $ref_rel ?>inicio" class="sf-with-ul">Inicio</a>
                        </li>
                        <li class="megamenu-container">
                            <a href="<?= $ref_rel ?>innovacion" class="sf-with-ul">Innovación</a>
                        <li>
                            <a href="<?= $ref_rel ?>tienda" class="sf-with-ul">Tienda</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>guia-de-abastecimiento" class="sf-with-ul">Guía de abastecimiento</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>preguntas-frecuentes" class="sf-with-ul">Preguntas frecuentes</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>distribuidores" class="sf-with-ul">Distribuidores</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>maurten-lab" class="sf-with-ul">Maurten Lab</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>facturacion" class="sf-with-ul">Facturación</a>
                        </li>
                        <li>
                            <a href="<?= $ref_rel ?>contacto" class="sf-with-ul">Contacto</a>
                        </li>
                    </ul><!-- End .menu -->
                </nav><!-- End .main-nav -->
                <div class="dropdown user-dropdown">
                    <?php if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                    <a href="<?= $ref_rel ?>perfil" role="button" class="user-toggle" title="<?php echo explode('@', $_SESSION["usuario"])[0]; ?>">
                        <i class="fa fa-user" style="font-size: 30px; padding-top: 15px;"></i>
                    </a>
                    <?php else: ?>
                    <a href="<?= $ref_rel ?>login" role="button" class="user-toggle">
                        <i class="fa fa-user"></i>
                    </a>
                    <?php endif; ?>
                </div><!-- End .user-dropdown -->
                <div class="dropdown cart-dropdown">
                    <button class="dropdown-toggle" role="button" style="position: relative;">
                        <i class="fa fa-shopping-bag"></i>
                        <span v-if="totalCantidadProductos > 0" class="cart-count-badge">{{ totalCantidadProductos }}</span>
                    </button>
                </div><!-- End .cart-dropdown -->
                <button class="mobile-menu-toggler">
                    <span class="sr-only">Toggle mobile menu</span>
                    <i class="icon-bars"></i>
                </button>
            </div><!-- End .header-right -->
        </div><!-- End .container-fluid -->
    </div><!-- End .header-middle -->
</header><!-- End .header -->

<div class="overlay-cart-menu"></div>

<div class="dropdown-menu dropdown-menu-right dropdown-cart-right p-0" id="vue-carrito-header">
    <div class="cart-header-section border-bottom border-dark-cart">
        <button class="btn-close-cart"><i class="fa-solid fa-xmark" style="font-size: 18px;"></i></button>
        <div class="txt-table-carrito">Carrito de compra</div>
    </div>
    <div class="cart-header-section" v-if="productos.length > 0" style="overflow-y: scroll">
        <ul>
            <li class="border-bottom border-dark-cart pb-1 mb-1" v-for="(producto, index) in productos" :key="producto.ID_PRODUCTO">
                <div class="row">
                    <div class="col-3">
                        <figure class="product-img-cart">
                            <a href="">
                                <img class="img-cart-header" :src="ruta_a_imagen(producto.IMAGEN)" alt="image-product">
                            </a>
                        </figure>

                    </div>
                    <div class="col-8 d-flex flex-column justify-content-center">
                        <div>
                            <span class="txt-table-carrito text-uppercase">
                                <a href="">{{ producto.NOMBRE_PRODUCTO }}</a>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="container-cantidad-cart">
                                <div class="btn-custom-count" @click="actualizar_cantidad(index, 'dec')">-</div>
                                <input type="number" value="1" @change="actualizar_cantidad_manualmente($event, index)" v-model="producto.CANTIDAD">
                                <div class="btn-custom-count" @click="actualizar_cantidad(index, 'inc')">+</div>
                            </div>
                            <div>
                                <span class="txt-table-carrito">{{ formatoMoneda(producto.TOTAL) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-1">
                        <span class="cart-eliminar" style="font-size: 18px;" @click="eliminar_producto(producto.ID_CARRITO, producto.ID_PRODUCTO)">
                            <i class="fa-regular fa-circle-xmark" style="color: #565656;"></i>
                        </span>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <div class="cart-header-section d-flex justify-content-center align-items-center flex-column" v-else>
        <div class="txt-table-carrito flex-fill text-center" style="align-content: center;">No hay productos en el carrito.</div>
        <a href="" class="btn-table-cart w-100 mt-2">Continuar comprando</a>
    </div>
    <div class="dropdown-cart-total cart-header-section border-bottom border-top border-dark-cart m-0" v-if="productos.length > 0">
        <span>Subtotal:</span>

        <span class="cart-total-price">{{ formatoMoneda(subtotal) }}</span>
    </div><!-- End .dropdown-cart-total -->
    <div class="dropdown-cart-action cart-header-section" v-if="productos.length > 0">
        <a href="<?= $ref_rel ?>carrito" class="btn-table-cart w-100 btn-nd-cart mb-1">Ver carrito</a>
        <a class="btn-table-cart w-100 px-0" @click="check_carrito" style="cursor: pointer;">Finalizar compra</a>
    </div><!-- End .dropdown-cart-total -->
</div><!-- End .dropdown-menu -->

<div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

<div class="mobile-menu-container  ">
    <div class="mobile-menu-wrapper">
        <span class="mobile-menu-close"><i class="icon-close"></i></span>
        <a href=""><img src="assets/images/maurten/logos/logo_maurten.png" alt=""></a>



        <nav class="mobile-nav mt-3">

            <ul class="mobile-menu">
                <li class="active">
                    <a href="<?= $ref_rel ?>inicio">Inicio</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>innovacion">Innovación</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>tienda">Tienda</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>guia-de-abastecimiento">Guía de abastecimiento</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>preguntas-frecuentes">Preguntas frecuentes</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>distribuidores">Distribuidores</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>maurten-lab">Maurten Lab</a>
                </li>
                <li>
                    <a href="<?= $ref_rel ?>contacto">Contacto</a>
                </li>
                <?php if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                <li>
                    <a href="<?= $ref_rel ?>perfil">
                        <i class="fa fa-user mr-1"></i> <?php echo explode('@', $_SESSION["usuario"])[0]; ?>
                    </a>
                </li>
                <?php else: ?>
                <li>
                    <a href="<?= $ref_rel ?>login">
                        <i class="fa fa-user mr-1"></i> Iniciar sesión
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav><!-- End .mobile-nav -->
        <div class="social-icons social-icons-color">
            <a href="https://www.facebook.com/MaurtenMexicoOfficial"
                class="social-icon social-facebook" title="Facebook" target="_blank"><i
                    class="icon-facebook-f"></i></a>
            <a href="https://www.instagram.com/maurten_official/"
                class="social-icon social-instagram" title="Instagram"
                target="_blank"><i class="icon-instagram"></i></a>
            <a href="https://x.com/maurtenofficial" class="social-icon social-twitter"
                title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
            <a href="https://www.youtube.com/c/MaurtenOfficial"
                class="social-icon social-youtube" title="Youtube" target="_blank"><i
                    class="icon-youtube"></i></a>
        </div><!-- End .soial-icons -->
    </div><!-- End .mobile-menu-wrapper -->
</div><!-- End .mobile-menu-container -->

<script>
    axios.defaults.headers.common['token'] = global_token; // for all requests
    if(!window.EventBus)
    {
        window.EventBus = new Vue();
    }

    let appCarritoHeader = new Vue(
    {
        el: '#vue-carrito-header',
        data:
        {
            id_carrito: null,
            limite_pagina: 10,
            pagina: 1,
            total_registros: 0,
            total_de_paginas: 0,
            productos: [],
            subtotal: 0.0,
            cargando: false,
            GLOBAL_ID: GLOBAL_ID || 0,
            uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        },

        computed:
        {
            totalCantidadProductos()
            {
                if(!this.productos || this.productos.length === 0) return 0;
                return this.productos.reduce((acc, prod) => acc + (parseInt(prod.CANTIDAD) || 0), 0);
            }
        },

        mounted: async function()
        {
            this.get_carrito();
            window.EventBus.$on('carrito_actualizado', () =>
            {
                // Actualizar el carrito cuando se emite el evento
                this.get_carrito();
            });
            this.GLOBAL_ID = GLOBAL_ID;
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        beforeDestroy()
        {
            window.EventBus.$off('carrito_actualizado');
        },

        methods:
        {
            formatoMoneda(valor)
            {
                if(isNaN(valor)) return '$0.00';
                return '$' + Number(valor).toLocaleString('es-MX',
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },

            onStorageChange: function(event)
            {
                if(event.key === 'carrito_updated')
                {
                    this.get_carrito();
                }
            },

            get_carrito: async function()
            {
                this.refreshUUID();
                const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`)
                if(response.data.response == "success")
                {
                    this.productos = response.data.data.INFO_CARRITO;
                    this.subtotal = parseFloat(parseFloat(response.data.data.SUBTOTAL).toFixed(2)); // Convierte y redondea a 2 decimales
                    if(this.productos && this.productos.length > 0)
                        this.id_carrito = this.productos[0].ID_CARRITO;
                }
                else
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            },

            refreshUUID()
            {
                this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
            },

            check_carrito: async function()
            {
                try
                {
                    let response = await axios.put(`${global_apiserver}/public/nodum/carrito/validar_y_actualizar/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
                    if(response.data.response !== "success")
                    {
                        await Swal.fire(
                        {
                            icon: 'error',
                            title: '¡Algo salió mal!',
                            html: response.data.message
                        });
                        return;
                    }
                    window.location.href = ref_rel + 'checkout';
                }
                catch (error)
                {
                    console.error("Error en la actualización del carrito:", error);
                    await Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Error de conexión!',
                        text: 'No se pudo actualizar el carrito. Inténtelo de nuevo más tarde.'
                    });
                }
            },

            eliminar_producto: async function(_id_carrito, _id_producto)
            {
                const response = await axios.delete(`${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&id_usuario=${GLOBAL_ID}&id_carrito=${_id_carrito}&uuid=${this.uuid}`);
                if(response.data.response == "success")
                {
                    Swal.fire(
                    {
                        title: "Producto eliminado",
                        text: "El producto Se ha eliminado del carrito.",
                        icon: "success",
                        timer: 1500
                    });
                    await this.get_carrito();
                    if(window.location.pathname.includes('checkout'))
                    {
                        window.location.reload();
                    }
                }
                else
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            },

            actualizar_cantidad: async function(index, operation)
            {
                let producto = this.productos[index];
                let cantidad = parseInt(producto.CANTIDAD);
                if(operation === 'dec' && cantidad > 1)
                {
                    cantidad--;
                }
                else if(operation === 'inc')
                {
                    cantidad++;
                }
                producto.CANTIDAD = cantidad;
                producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
                this.recalcular_subtotal();
            },

            actualizar_cantidad_manualmente: async function(event, index)
            {
                let producto = this.productos[index];
                let cantidad = parseInt(event.target.value)
                if(cantidad < 1 || isNaN(cantidad))
                {
                    cantidad = 1;
                }
                producto.CANTIDAD = cantidad;
                producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
                this.recalcular_subtotal();
            },

            actualizar_carrito: async function()
            {
                const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${this.GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
                if(response.data.response == "success")
                {
                    Swal.fire(
                    {
                        title: "Carrito actualizado",
                        text: "El carrito se ha actualizado correctamente.",
                        icon: "success",
                        timer: 1500
                    }).then((result) =>
                    {
                        //window.location = "./perfil_cliente";
                    });
                }
                else
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            },

            ruta_a_imagen(nombre_imagen)
            {
                if(!nombre_imagen)
                {
                    return global_reposerver + "/nodum/inventario-productos/no-image.png";
                }
                if(nombre_imagen.startsWith("http://") || nombre_imagen.startsWith("https://"))
                {
                    return nombre_imagen;
                }
                return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            },

            recalcular_subtotal: function()
            {
                let subtotal_nuevo = 0
                for(producto of this.productos)
                {
                    subtotal_nuevo += parseFloat(producto.TOTAL)
                }
                this.subtotal = Number(subtotal_nuevo.toFixed(2));
            },
        }
    })

    new Vue(
    {
        el: '#vue-header-carrito',
        computed:
        {
            totalCantidadProductos()
            {
                return appCarritoHeader.totalCantidadProductos;
            }
        }
    });

</script>

<style>
.cart-count-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #fff;
    color: #000;
    border-radius: 50%;
    padding: 0 6px;
    font-size: 12px;
    font-weight: bold;
    z-index: 10;
    min-width: 18px;
    text-align: center;
    line-height: 1.3;
    box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>