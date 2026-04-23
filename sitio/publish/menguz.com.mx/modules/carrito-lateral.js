axios.defaults.headers.common['token'] = global_token; // for all requests

var appCarrito = new Vue({
    el: '#vue-carrito',
    data: {
        carrito: [],
        carritoCargado: false,
        cupon: {TIPO:"cantidad", VALOR: 0},
        cuponNombre: "",
        cuponValidar: false,
        cuponMsg: "",
        btns_abrir_carrito: [],
    },
    mounted: async function(){
        console.log("Hallo VUE");
        this.btns_abrir_carrito.push(document.querySelector("#btn-abrir-carrito"));
        this.btns_abrir_carrito.push(document.querySelector("#btn-abrir-carrito-2"));
        let gato = Object.keys(this.btns_abrir_carrito);
        /* gato = abrir carrito keys */
        /* let btnAbrirCarrito = document.querySelector("#btn-abrir-carrito"); */

        let btnCerrarCarrito = document.querySelector("#btn-cerrar-carrito");
        let overlayCarrito = document.querySelector("#cart-overlay");

        for(gato in this.btns_abrir_carrito){
            let btnAbrirCarrito = this.btns_abrir_carrito[gato]
            if(btnAbrirCarrito)
            btnAbrirCarrito.addEventListener("click", () => {
                let divCarrito = document.querySelector("#vue-carrito>div");
                if( !divCarrito.classList.contains("opened") ){
                    divCarrito.classList.add("opened");
                }
            });
        }

        if(btnCerrarCarrito)
            btnCerrarCarrito.addEventListener("click", () => {
                let divCarrito = document.querySelector("#vue-carrito>div");
                if( divCarrito.classList.contains("opened") ){
                    divCarrito.classList.remove("opened");
                }
            });

        if(overlayCarrito)
            overlayCarrito.addEventListener("click", () => {
                let divCarrito = document.querySelector("#vue-carrito>div");
                if( divCarrito.classList.contains("opened") ){
                    divCarrito.classList.remove("opened");
                }
            });

        await this.cargarCarrito();

        bus.$on('add-to-carrito', async elemento => {
            
            let producto = JSON.parse(elemento);
            //console.log("producto recibido: ",producto);
            let insertado = await this.getProducto(producto.ID, undefined, producto.CANTIDAD);

            if(insertado) {
                bus.$emit('added-to-carrito',producto.ID);
                this.popupAdd(insertado);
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

        addToCarrito: function(id, nombre, precio, imagen, cantidad, guardar) {
            let producto = {
                ID: id,
                NOMBRE: nombre,
                PRECIO: precio,
                IMAGEN: imagen,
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
            if(producto.CANTIDAD > 50){ 
                producto.CANTIDAD = 50;
                Swal.fire({
                    allowOutsideClick:false,
                    title: "Has alcanzado el limite de productos",
                    text: 'Si deseas realizar una orden más grande comunícate a 553 483 6109.',
                    icon: "warning",
                    //showCancelButton: true,
                    confirmButtonText: "Entendido",
                    confirmButtonColor: "#5E2129",
                    // cancelButtonText: "Cancelar",
                    // cancelButtonColor: "#CCC",
                });
            }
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
            if(cantidad > 1000000) {
                cantidad = 1000000;
            }
            producto.CANTIDAD = cantidad;
        },

        limpiarCarrito: function() {
            this.carrito = [];
        },

        emitirTotal: function() {
            let  total_carrito = 0;
            this.carrito.forEach(element => {
                total_carrito +=  parseInt(element.CANTIDAD);
            });
            //console.log("total carrito: ",total_carrito);

            let info = {
                subtotal: this.carritoTotal(),
                longitudCarrito: this.carrito.length,
                cantidad: total_carrito
            }
            bus.$emit('total-actualizado', info);
        },

        getProducto: async function(id, guardar = true, cantidad = 1) {
            let insertado = false;
            let producto = null;
            await axios.get(`${global_apiserver}/public/ecommerce/producto/?permalink=${id}`)
            .then( response => {
                //console.log("producto", response);
                if(response.data.response == "success") {
                    producto = response.data.data;
                    insertado = this.addToCarrito(id, producto.NOMBRE, producto.PRECIO, producto.IMAGEN, cantidad, guardar);

                }
                else {
                    //informar a la vista de tienda sobre posible error
                }
            } )
            .catch( error => {
                console.log(error);
            });
            
            return producto;
        },

        
        popupAdd:function(producto){
            Swal.fire({
              html:'<b>Producto agregado al carrito</b>',
              imageUrl: `${global_public_repo}/${producto.IMAGEN}`,
              imageWidth: 110,
              imageHeight: 130,
              toast: true,
              position: 'top-end',
              showConfirmButton: true,
              timer: 3000,
              timerProgressBar: true,
              showCancelButton: true,
              cancelButtonText: 'Pagar',
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Carrito',
              position: 'bottom-right',
          }).then((result) => {
              if (result.isConfirmed) {
                window.location='#'
            }
            else
            {
                window.location='#'
            }
          })
        },
        
        getRutaImagen: function(producto) {
            return `${global_public_repo}/${producto.IMAGEN}`;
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
                            localStorage.setItem("cupon-menguz", cupon.CUPON);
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
            localStorage.removeItem("cupon-menguz");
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
                    CANTIDAD: producto.CANTIDAD
                };
            });
            localStorage.setItem("carrito-menguz-com-mx", JSON.stringify(carrito_min));
            if(alerta) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Excelente!',
                    text: 'Tu carrito ha sido actualizado',
                });
            }
        },
        cargarCarrito: function() {
            if (!localStorage.getItem("carrito-menguz-com-mx")) {
                localStorage.setItem("carrito-menguz-com-mx", JSON.stringify([]));
            }
            else {
                let carrito_min = JSON.parse(localStorage.getItem('carrito-menguz-com-mx'));
                carrito_min.forEach(async producto => {
                    await this.getProducto(producto.ID, false, producto.CANTIDAD);
                });
                carritoCargado = true;
            }
            if(localStorage.getItem("cupon-menguz")) {
                this.cuponNombre = localStorage.getItem("cupon-menguz");
                this.buscarCupon();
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
})