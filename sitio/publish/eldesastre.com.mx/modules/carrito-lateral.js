axios.defaults.headers.common['token'] = global_token; // for all requests
/*var appCarrito = new Vue({
    el: '#vue-carrito',
    data: {
        carrito: [],
        carritoCargado: false,
        cupon: {TIPO:"cantidad", VALOR: 0},
        cuponNombre: "",
        cuponValidar: false,
        cuponMsg: "",
    },
    mounted: async function(){
        //console.log("Hallo VUE");

        await this.cargarCarrito();
        

        bus.$on('add-to-carrito', async elemento => {
            
            let producto = JSON.parse(elemento);
            //console.log("producto recibido: ",producto);
            let insertado = await this.getProducto(producto.ID, undefined, producto.CANTIDAD, producto.EXISTENCIAS);

            if(insertado) {
                bus.$emit('added-to-carrito',producto.ID);
            }

        });

        bus.$on('pedir-carrito', async () => {
            await this.cargarCarrito();
            
            let  total_carrito = 0;
                this.carrito.forEach(element => {
                total_carrito +=  element.CANTIDAD;
            });
            let datos = {
                carrito : this.carrito,
                cupon: this.cupon,
                cuponValidar: this.cuponValidar,
                cantidad: total_carrito
            }
            bus.$emit('enviar-carrito',datos);
        });

        bus.$on('guardar-y-redireccionar', destino => {
            this.guardarYRedireccionar(destino);
        });
    },
    watch: {
        cupon: {
            handler(_newValue, _oldValue) {
                this.emitirTotal();
            },
            deep: true
        },
        carrito: {
            handler(_newValue, _oldValue) {
                this.emitirTotal();
            },
            deep: true
        }
    },
    methods:{
        addToCarrito: function(id, nombre, precio, imagen, cantidad,permalink, guardar, existencias) {
            let producto = {
                ID: id,
                NOMBRE: nombre,
                PRECIO: precio,
                IMAGEN: imagen,
                CANTIDAD: cantidad,
                PERMALINK: permalink,
                EXISTENCIAS: existencias,
            };

            let existe = this.carrito.find(element => {
                if(producto.CANTIDAD > producto.EXISTENCIAS) producto.CANTIDAD = producto.EXISTENCIAS;
                return element.ID == producto.ID
            });

            if(!existe) {
                this.carrito.push(producto);
                if(guardar) {
                    this.guardarCarrito();
                }   
            }else{
                this.actualizarCarrito(producto.ID, producto.CANTIDAD);
                this.guardarCarrito();
            }

            return !existe;    
        },

        removeFromCarrito: function(producto, guardar = true) {
            let index = this.carrito.findIndex(element => {
                return element.ID == producto.ID
            });

            this.carrito.splice(index, 1);
            if(guardar) {
                this.guardarCarrito();
            }
        },

        incrementarCantidad: function(producto, guardar = true) {
            producto.CANTIDAD++;
            if(producto.CANTIDAD > producto.EXISTENCIAS) producto.CANTIDAD = producto.EXISTENCIAS;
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

        validarCantidad: function(producto) {
            let cantidad = parseInt(producto.CANTIDAD);
            if(isNaN(cantidad) || cantidad < 0){
                cantidad = 1;
            }
            if(cantidad > producto.EXISTENCIAS) {
                cantidad = producto.EXISTENCIAS;
                Swal.fire({
                    icon: 'warning',
                    title: 'Lo sentimos',
                    text: 'No quedan más existencias disponibles',
                })
            }
            producto.CANTIDAD = cantidad;
        },

        limpiarCarrito: function() {
            this.carrito = [];
        },

        emitirTotal: function() {
            let  total_carrito = 0;
            this.carrito.forEach(element => {
                total_carrito +=  element.CANTIDAD;
            });
            console.log("total carrito: ",total_carrito);

            let info = {
                subtotal: this.carritoTotal(),
                longitudCarrito: this.carrito.length,
                cantidad: total_carrito
            }
            bus.$emit('total-actualizado', info);
        },

        getProducto: async function(id, guardar = true, cantidad = 1, existencias = 1) {
            let insertado = false;
            await axios.get(`${global_apiserver}/public/ecommerce/producto/?permalink=${id}`)
            .then( response => {
                if(response.data.response == "success") {
                    let producto = response.data.data;
                    insertado = this.addToCarrito(id, producto.NOMBRE, producto.PRECIO, producto.IMAGEN, cantidad,producto.PERMALINK, guardar, existencias);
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
        
        getRutaImagen: function (producto) {
            if (producto.IMAGEN === null || producto.IMAGEN === undefined || producto.IMAGEN === "" || producto.IMAGEN === " ") {
               return `${ref_rel}/assets/images/no-cover.jpg`;
            } else {
                return `${global_public_repo}/${producto.IMAGEN}`;
            }
            
        },

        buscarCupon: function() {
            axios
                .get(global_apiserver + '/public/ecommerce/cupon/?cupon=' + this.cuponNombre)
                .then(response => {
                    //console.log(response);
                    if (response.data.response === "success") {
                        let cupon = response.data.data;
                        this.cupon.CUPON = cupon.CUPON;
                        this.cupon.TIPO = cupon.TIPO;
                        this.cupon.VALOR = cupon.VALOR; 
                        
                        if (this.carritoTotal(false) > parseFloat(cupon.MINIMO_COMPRA)) {
                            this.cuponValidar = true;
                            this.cuponMsg = "¡Cupón aplicado!";
                            localStorage.setItem("cupon-marinos-mx", cupon.CUPON);
                        } else {
                            this.cuponMsg = "No se cumple el mínimo de compra";
                        }
                    } else {
                        if (response.data.response === "warning") {
                            this.cuponMsg = response.data.message;
                        } else {
                            this.cuponMsg = "Verifica el nombre del cupón";
                        }
                    }
                })
                .catch(function (error) {
                    console.log(error);

                })
        },

        reiniciarCupon(){
            localStorage.removeItem("cupon-marinos-mx");
            this.cuponValidar = false;
            this.cuponNombre = "";
            this.cuponMsg = "";
            this.cupon = {TIPO:"cantidad", VALOR: 0};
        },

        carritoProductoTotal: function(producto) {

            let precio = parseFloat(producto.PRECIO.replaceAll(',','')) * 100;
            let total = precio * producto.CANTIDAD;

            return total/100;
        },

        carritoTotal: function(descuento = true) {
            let total = 0;
            this.carrito.forEach( producto => {
                let precio = parseFloat(producto.PRECIO.replaceAll(',','')) * 100;
                total += precio * producto.CANTIDAD;
            });

            if(descuento){
                if (this.cupon.TIPO == 'cantidad') {
                    total -= parseFloat(this.cupon.VALOR) * 100;
                } else {
                    let porcentaje = parseFloat(this.cupon.VALOR) / 100 * total;
                    total -= porcentaje;
                }
                if(total < 0) total = 0;
            }

            return total/100;
        },

        guardarCarrito: function(alerta = false) {
            //guarda únicamente IDs y cantidades
            let carrito_min = this.carrito.map(producto => {
                return {
                    ID: producto.ID,
                    CANTIDAD: producto.CANTIDAD,
                    EXISTENCIAS: producto.EXISTENCIAS
                };
            });
            localStorage.setItem("carrito-marinos-mx", JSON.stringify(carrito_min));
            if(alerta) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Excelente!',
                    text: 'Tu carrito ha sido actualizado',
                });
            }
        },
        cargarCarrito: function() {
            if (!localStorage.getItem("carrito-marinos-mx")) {
                localStorage.setItem("carrito-marinos-mx", JSON.stringify([]));
            }
            else {
                let carrito_min = JSON.parse(localStorage.getItem('carrito-marinos-mx'));
                carrito_min.forEach(async producto => {
                    await this.getProducto(producto.ID, false, producto.CANTIDAD, producto.EXISTENCIAS);
                });
                carritoCargado = true;
            }
            if(localStorage.getItem("cupon-marinos-mx")) {
                this.cuponNombre = localStorage.getItem("cupon-marinos-mx");
                this.buscarCupon();
            }
        },
        
        guardarYRedireccionar: function(destino) {
            this.guardarCarrito(false);
            window.location.href = ref_rel+destino;
        },

        actualizarCarrito: function(id, cantidad){
            let queryString = window.location.pathname;
            for(let i = 0; i<this.carrito.length; i++){
                    if(this.carrito[i].ID == id && queryString != '/checkout'){
                        this.carrito[i].CANTIDAD += cantidad;
                    if(this.carrito[i].CANTIDAD > this.carrito[i].EXISTENCIAS) this.carrito[i].CANTIDAD = this.carrito[i].EXISTENCIAS;
                }
              }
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
})*/