let app = new Vue({
    el: '#vue-container',
    data: {
        global_public_repo,
        products,
        products_filtered: [],
        categories: [],
        notifications: [],
        notifKey: 0,
        category_selected: '',
        index_page: 0,
    },
    watch: {
        notifications: {
            handler(newValue) {
                if (newValue.length > 0) {
                    setTimeout(() => {
                        this.notifications.splice(0,1);
                      }, 2000);
                }
            }
        }
    },
    mounted() {
        this.products_filtered = this.products
        this.getCategories()
        this.products_filtered = this.products

        bus.$on('added-to-carrito', async producto => {
            this.pushNotifCarrito(producto);
        });

        bus.$on('producto-repetido', () => {
            Swal.fire({
                icon: 'warning',
                title: '¡Atención!',
                text: 'Este producto ya fue agregado previamente a tu carrito'
            });
        });
    },
    methods: {
        
        getCategories() {
            this.products.forEach(product => {
                if (this.categories.indexOf(product.CATEGORIA) === -1) {
                    this.categories.push(product.CATEGORIA)
                }
            })
        },
        pushNotifCarrito: function(producto) {
            this.notifications.push({
                key: this.notifKey, 
                msg: `${producto.NOMBRE} fue añadido a tu carrito`, 
                boton: "Ver carrito", 
                botonLink:`${ref_rel}carrito`});
            this.notifKey++;
        },
        addToCarrito: function(id) {
            let producto = {ID: id, CANTIDAD: 1};
            bus.$emit('add-to-carrito',producto);
        },

        filterByCategory(category) {
            this.category_selected = category
            this.filter()
        },
        filter() {
            this.products_filtered = this.products.filter(product => {
                return (
                    
                        product.CATEGORIA === this.category_selected ||
                        this.category_selected === ''
                    )                 
            })
            this.index_page = 0
        },
        clear() {
            this.products_filtered = this.products
            this.category_selected = ''
        }
    }

        
});