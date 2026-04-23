export default {
    props: {
        refrel: {
            type: String,
            default: ""
        },
        carrito: {
            type: Array,

            default(rawProps) {
                return [];
            }
        },
        subtotal: {
            type: Number,
            default: 0
        }
    },
    template: /*html*/ `
    <div class="qodef-woo-dropdown-cart qodef-m">
        <div class="qodef-woo-dropdown-cart-inner qodef-m-inner">
            <a itemprop="url" class="qodef-m-opener" :href="refrel+'carrito'">
                <span class="qodef-m-opener-icon">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="101px" height="128px" viewBox="0 0 101.029 128.034" enable-background="new 0 0 101.029 128.034" xml:space="preserve">
                        <path d="M92.168,31.617c-0.143-1.475-1.382-2.604-2.864-2.604H70.343v-9.748C70.343,8.641,61.697,0,51.076,0
                            C40.451,0,31.806,8.641,31.806,19.266v9.748h-20.08c-1.482,0-2.723,1.129-2.865,2.604l-8.849,93.27
                            c-0.073,0.808,0.19,1.608,0.739,2.208c0.544,0.599,1.318,0.939,2.125,0.939h95.276c0.808,0,1.581-0.341,2.126-0.939
                            c0.549-0.6,0.813-1.4,0.738-2.208L92.168,31.617z M37.561,19.266c0-7.451,6.062-13.516,13.516-13.516
                            c7.449,0,13.512,6.065,13.512,13.516v9.748H37.561V19.266z M6.04,122.283l8.3-87.518h20.343h32.783h19.223l8.301,87.518H6.04z"></path>
                    </svg>
                </span>
                <span class="qodef-m-opener-count">{{carrito.length}}</span>
            </a>
            <div class="qodef-m-dropdown">
                <div class="qodef-m-dropdown-inner">
                    <div v-if="carrito.length > 0">
                        <div class="qodef-woo-dropdown-items">
                            <div v-for="producto in carrito" :key="producto.ID" class="qodef-woo-dropdown-item qodef-e">
                                <div class="qodef-e-image">
                                    <a href="#"><img width="300" height="441" :src="getRutaImagen(producto)"class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="a" ></a>
                                </div>
                                <div class="qodef-e-content">
                                    <h6 itemprop="name" class="qodef-e-title entry-title">
                                        <a href="#">{{producto.NOMBRE}}</a>
                                    </h6>
                                    <span class="qodef-e-quantity">{{producto.CANTIDAD}} X </span>
                                    <span class="qodef-e-price">
                                        <span class="woocommerce-Price-amount amount">
                                            {{producto.PRECIO | divisa}}
                                        </span>
                                    </span>
                                    <a href="#" @click.prevent="$emit('remove-from-carrito', producto)" class="qodef-e-remove remove" title="Eliminar del carrito">
                                        <span class="qodef-icon-elegant-icons icon_close"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="qodef-m-order-details">
                            <h6 class="qodef-m-order-label">Total:</h6>
                            <div class="qodef-m-order-amount">
                                <span class="woocommerce-Price-amount amount">
                                    {{subtotal | divisa}}
                                </span>
                            </div>
                        </div>
                        <div class="qodef-m-action">
                            <a class="qodef-shortcode qodef-m  qodef-button qodef-layout--outlined  qodef-html--link" :href="refrel+'carrito'" target="_self">    
                                <div class="qodef-button-outlined-wrapper">
                                    <span class="qodef-m-text">Ver carrito</span>
                                </div>
                                <span class="qodef-outlined-button-background"></span>
                            </a>
                        </div>
                        
                    </div>
                    <div v-else>
                        <p class="qodef-m-posts-not-found qodef-grid-item">No hay productos en el carrito.</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    `,
    methods: {
        getRutaImagen: function(producto) {
            return `${global_public_repo}/${producto.IMAGEN}`;
        },
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        }
    }
}