var app = new Vue({
    el: "#vue-content",
    data: {
        id: producto_id,

        notifications: [],
        notifKey: 0
    },
    mounted: async function(){
       
        bus.$on('added-to-carrito', async producto => {
            this.pushNotifCarrito(producto);
        });
        console.log(this.id+" Este es el id del lirbo");
        bus.$on('producto-repetido', () => {
            Swal.fire({
                icon: 'warning',
                title: '¡Atención!',
                text: 'Este producto ya fue agregado previamente a tu carrito'
            });
        });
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
    methods: {
        pushNotifCarrito: function(producto) {
            this.notifications.push({
                key: this.notifKey, 
                msg: `${producto.NOMBRE} fue añadido a tu carrito`, 
                boton: "Ver carrito", 
                botonLink:`${ref_rel}carrito`});
            this.notifKey++;
        },
        addToCarrito: function() {
            let cantidad = this.$refs.productQty.value;
            let producto = {ID: this.id, CANTIDAD: parseInt(cantidad)};
            console.log(producto);
            bus.$emit('add-to-carrito', producto);
        },
    }

});