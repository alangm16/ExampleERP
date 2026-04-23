axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-container',
    data: {
        global_public_repo,
        products,
        products_filtered: [],
        min_price: '',
        max_price: '',
    },
    mounted() {
        this.products_filtered = this.products;

        bus.$on('added-to-carrito', async id => {
            this.popupCarrito(id);
        });
    },
    methods: {
        filter() {
            this.products_filtered = this.products.filter(product => {
                return (
                    (
                        (
                            this.min_price == '' && this.max_price == ''
                        ) ||
                        (
                            this.min_price != '' && this.max_price == '' && product.PRECIO_FLOAT >= parseFloat(this.min_price)
                        ) ||
                        (
                            this.min_price == '' && this.max_price != '' && product.PRECIO_FLOAT <= parseFloat(this.max_price)
                        ) ||
                        (
                            this.min_price != '' && this.max_price != '' && product.PRECIO_FLOAT >= parseFloat(this.min_price) && product.PRECIO_FLOAT <= parseFloat(this.max_price)
                        )
                    )

                )
            })
        },
        clear() {
            this.products_filtered = this.products
            this.min_price = ''
            this.max_price = ''

        },

        addToCarrito: function(id) {
            let producto = {ID: id, CANTIDAD: 1};
            bus.$emit('add-to-carrito',JSON.stringify(producto));
        },

        popupCarrito: function(id) {
            let i = $(this.$refs[`btn_cart_${id}`]);
            console.log(i);
            a = i.closest(".product, .product-popup");
            i.hasClass("disabled") ? alert("Please select some product options before adding this product to your cart.") : (i.toggleClass("added").addClass("load-more-overlay loading"), setTimeout((function() {
            i.removeClass("load-more-overlay loading"), Wolmart.Minipopup.open({
                    productClass: " product-cart",
                    name: a.find(".product-name, .product-title").text(),
                    nameLink: a.find(".product-name > a, .product-title > a").attr("href"),
                    imageSrc: a.find(".product-media img, .product-image:first-child img").attr("src"),
                    imageLink: a.find(".product-name > a").attr("href"),
                    message: "<p>añadido al carrito.</p>",
                    //actionTemplate: '<a href="./carrito" class="btn btn-rounded btn-sm">Ver carrito</a><a href="./pagar" class="btn btn-dark btn-rounded btn-sm">Pagar</a>'
                    actionTemplate: '<a href="./carrito" class="btn btn-rounded btn-sm">Ver carrito</a>'
                })
            }), 500));

        }
    },
});

