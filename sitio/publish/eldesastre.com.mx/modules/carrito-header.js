axios.defaults.headers.common['token'] = global_token; // for all requests

import Carrito from "../components/carrito-component.js";

var carritoData = {
    carrito: [],
    carritoCargado: false,
    ref_rel: ref_rel
};

function removeFromCarrito(producto, guardar = true) {
    let config = {
        producto: producto,
        guardar: guardar
    }
    bus.$emit('remove-from-carrito', config);
}

function carritoTotal() {
    let total = 0;
    carritoData.carrito.forEach( producto => {
        let precio = parseFloat(producto.PRECIO.replaceAll(',','')) * 100;
        total += precio * producto.CANTIDAD;
    });
    return total/100;
}

var carritoHeader = new Vue({
    el: "#carrito-header",
    data: carritoData,
    mounted: async function(){
        
        this.cargarCarrito();

        //únicamente definida en checkout.php
        if(typeof step !== 'undefined') {
            if(step == "pagar") {
                //bus.$emit('pedir-carrito');
                bus.$emit('enviar-carrito', this.carrito);
            }
    
        }
        
        bus.$on('add-to-carrito', async elemento => {
            console.log("producto recibido: ",elemento);
            let producto = elemento;
            let insertado = await this.getProducto(producto.ID, undefined, producto.CANTIDAD);

            if(insertado) {
                let resp_producto = this.carrito.find(elem => {
                    console.log(insertado);
                    return elem.ID == producto.ID
                });
                //bus.$emit('added-to-carrito',producto.ID);
                bus.$emit('added-to-carrito', resp_producto);
            }
            else {
                bus.$emit('producto-repetido');
            }

        });

        bus.$on('remove-from-carrito', config => {
            let index = this.carrito.findIndex(element => {
                return element.ID == config.producto.ID
            });

            this.carrito.splice(index, 1);
            if(config.guardar) {
                this.guardarCarrito();
            }
        });

        bus.$on('guardar-y-redireccionar', destino => {
            this.guardarYRedireccionar(destino);
        });
        /* bus.$on('pedir-carrito', () => {
            console.log("carrito pedido, enviando");
            this.cargarCarrito();
            bus.$emit('enviar-carrito', this.carrito);
        }); */
    },
    components: {
        'carrito': Carrito
    },
    watch: {

        carrito: {
            handler(newValue, _oldValue) {
                let  total_carrito=0;
                 this.carrito.forEach(element => {
                    total_carrito +=  element.CANTIDAD;
                });
                //console.log("total carrito: ",total_carrito);

                let info = {
                    subtotal: this.carritoTotal(),
                    longitudCarrito: this.carrito.length,
                    cantidad: total_carrito
                }
                bus.$emit('total-actualizado', info);
            },
            deep: true
        }
    },
    methods:{
        getRutaImagen: function(producto) {
            if (producto.IMAGEN === null || producto.IMAGEN === undefined || producto.IMAGEN === "" || producto.IMAGEN === " " ) {
               return `${ref_rel}/assets/images/no-cover.jpg`;
            } else {
                return `${global_public_repo}/${producto.IMAGEN}`;
            }
        },

        addToCarrito: function(id, nombre, precio, imagen, permalink, cantidad, guardar) {
            let producto = {
                ID: id,
                NOMBRE: nombre,
                PRECIO: precio,
                IMAGEN: imagen,
                PERMALINK: permalink,
                CANTIDAD: cantidad,
            };

            let existe = this.carrito.find(element => {
                return element.ID == producto.ID
            });

            if(!existe) {
                this.carrito.push(producto);
                if(guardar) {
                    this.guardarCarrito();
                }
                
            }

            return !existe;    
        },

        removeFromCarrito: removeFromCarrito,

        validarCantidad: function(producto) {
            let cantidad = parseInt(producto.CANTIDAD);
            if(isNaN(cantidad) || cantidad < 0){
                cantidad = 1;
            }
            if(cantidad > 1000000) {
                cantidad = 1000000;
            }
            producto.CANTIDAD = cantidad;
        },

        /* limpiarCarrito: function() {
            this.carrito = [];
        }, */

        incrementarCantidad: function(producto, guardar = true) {
            producto.CANTIDAD++;
            if(producto.CANTIDAD > 1000000) producto.CANTIDAD = 1000000;
            if(guardar) {
                this.guardarCarrito();
            }
        },

        decrementarCantidad: function(producto, guardar = true) {
            producto.CANTIDAD--;
            if(producto.CANTIDAD < 1) producto.CANTIDAD = 1;
            if(guardar) {
                this.guardarCarrito();
            }
        },

        getProducto: async function(id, guardar = true, cantidad = 1) {
            //console.log("cantidad:",cantidad);
            let insertado = false;
            await axios.get(`${global_apiserver}/public/ecommerce/producto/?permalink=${id}`)
            .then( response => {
                if(response.data.response == "success") {
                    let producto = response.data.data;
                    insertado = this.addToCarrito(id, producto.NOMBRE, producto.PRECIO, producto.IMAGEN, producto.PERMALINK, cantidad, guardar);
                }
                else {
                    //informar a la vista de tienda sobre posible error
                }
            } )
            .catch( error => {
                console.log(error);
            });
            return insertado;
        },

        carritoProductoTotal: function(producto) {

            let precio = parseFloat(producto.PRECIO.replaceAll(',','')) * 100;
            let total = precio * producto.CANTIDAD;

            return total/100;
        },

        carritoTotal: carritoTotal,

        guardarCarrito: function(alerta = false) {
            //guarda únicamente IDs y cantidades
            let carrito_min = this.carrito.map(producto => {
                return {
                    ID: producto.ID,
                    CANTIDAD: producto.CANTIDAD
                };
            });
            localStorage.setItem("eldesastre", JSON.stringify(carrito_min));
            if(alerta) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Excelente!',
                    text: 'Tu carrito ha sido actualizado',
                });
            }
        },
        cargarCarrito: function() {
            console.log("Hallo VUE");
            if (!localStorage.getItem("eldesastre")) {
                localStorage.setItem("eldesastre", JSON.stringify([]));
            }
            else {
                let carrito_min = JSON.parse(localStorage.getItem('eldesastre'));
                carrito_min.forEach(async producto => {
                    await this.getProducto(producto.ID, false, producto.CANTIDAD);
                });
                this.carritoCargado = true;
            }
        },

        guardarYRedireccionar: function(destino) {
            this.guardarCarrito(false);
            window.location.href = ref_rel+destino;
        }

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
});
