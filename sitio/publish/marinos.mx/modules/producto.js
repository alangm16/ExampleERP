axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-container',
    data: {
        min_price: '',
        max_price: '',
        cantidad: 1,
    },
    watch: {
        cantidad: {
            handler(newValue) {
                if(newValue < 1) this.cantidad = 1;
                if(newValue > 1000000) this.cantidad = 1000000;
            }
        }
    },
    mounted() {

        bus.$on('added-to-carrito', async id => {
            this.popupCarrito(id);
        });
    },
    methods: {
        addToCarrito: function(id) {
            let producto = {ID: id, CANTIDAD: this.cantidad};
            bus.$emit('add-to-carrito',JSON.stringify(producto));
        },

        popupCarrito: function(id) {
            let i = $(this.$refs[`btn_cart_${id}`]);
            //console.log(i);
            a = i.closest(".product, .product-popup");
            i.hasClass("disabled") ? alert("Please select some product options before adding this product to your cart.") : (i.toggleClass("added").addClass("load-more-overlay loading"), setTimeout((function() {
            i.removeClass("load-more-overlay loading"), Wolmart.Minipopup.open({
                    productClass: " product-cart",
                    name: a.find(".product-name, .product-title").text(),
                    nameLink: a.find(".product-name > a, .product-title > a").attr("href"),
                    imageSrc: a.find(".product-media img, .product-image:first-child img").attr("src"),
                    imageLink: a.find(".product-name > a").attr("href"),
                    message: "<p>añadido al carrito.</p>",
                    //actionTemplate: `<a href="${ref_rel}carrito" class="btn btn-rounded btn-sm">Ver carrito</a><a href="${ref_rel}pagar" class="btn btn-dark btn-rounded btn-sm">Pagar</a>`
                    actionTemplate: `<a href="${ref_rel}carrito" class="btn btn-rounded btn-sm">Ver carrito</a>`
                })
            }), 500));

        },

        incrementarCantidad: function() {
            this.cantidad++;
            if(this.cantidad > 1000000) this.cantidad = 1000000;
        },

        decrementarCantidad: function() {
            this.cantidad--;
            if(this.cantidad < 1) this.cantidad = 1;
        },
    },
});

