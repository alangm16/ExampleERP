axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        carrito: [],
        //vistaCarritoLength: 0,
        subtotal: 0,
        total: 0,
        datosOrden: {
            NOMBRE: "",
            APELLIDOS: "",
            EMAIL: "",
            TELEFONO: "",
            PAIS: "",
            ESTADO: "",
            MUNICIPIO: "",
            CALLE: "",
            NUM_INTERIOR: "",
            NUM_EXTERIOR: "",
            CODIGO_POSTAL: "",
            NOTAS_CLIENTE: "",
            PAGO_CON: "MercadoPago",
            COSTOS_EXTRA: "",
            PRODUCTOS: [],
        },
        cantidad: 0,
        costosEnvio: [],
        costosEnvioFiltrados: [],
        tipo: "",
        tipoEnvio: {},
        cupon: {TIPO:"cantidad", VALOR: 0},
        cuponValidar: false,
    },
    mounted: async function(){
        //console.log("Hallo VUE");
        await this.obtenerCostosEnvio();

        bus.$emit('pedir-carrito');

        

        bus.$on('total-actualizado', elemento => {
            this.subtotal = elemento.subtotal;
            //this.vistaCarritoLength = elemento.longitudCarrito;
            this.cantidad = elemento.cantidad;
        });

        bus.$on('enviar-carrito', async datos => {
            this.carrito = datos.carrito;
            this.cuponValidar = datos.cuponValidar;
            if(this.cuponValidar) this.cupon = datos.cupon;
            this.subtotal = this.carritoTotal();

            this.cantidad = datos.cantidad;
            this.establecerCostos();
        });

    },
    watch: {
        subtotal: {
            handler(newValue, _oldValue) {
                let costoEnvio = this.costosEnvioFiltrados.find(elem => {
                    if(elem.TIPO_ENVIO == this.tipo){
                        return elem.COSTO_ENVIO;
                    }
                });
                if(costoEnvio) {
                    this.total = newValue + parseFloat(costoEnvio.COSTO_ENVIO);
                    localStorage.setItem("tipo-envio-menguz", JSON.stringify(costoEnvio));
                }
                else {
                    this.total = newValue;
                }
                
            },
        },
        tipo: {
            handler(_newValue, _oldValue) {

                let costoEnvio = this.costosEnvioFiltrados.find(elem => {
                    if(elem.TIPO_ENVIO == this.tipo){
                        return elem.COSTO_ENVIO;
                    }
                });

                if (costoEnvio) { 
                    this.total = this.subtotal + parseFloat(costoEnvio.COSTO_ENVIO);
                    localStorage.setItem("tipo-envio-menguz",JSON.stringify(costoEnvio));
                }
            }
        },
        cantidad: {
            handler(newValue, _oldValue) {
                this.costosEnvioFiltrados = this.costosEnvio.filter(elem => {
                    return elem.MIN <= newValue && (elem.MAX >= newValue || elem.MAX == null);
                });

                let costoEnvio = this.costosEnvioFiltrados.find(elem => {
                    if(elem.TIPO_ENVIO == this.tipo){
                        return elem.COSTO_ENVIO;
                    }
                });

                if (costoEnvio) { 
                    this.total = this.subtotal + parseFloat(costoEnvio.COSTO_ENVIO);
                    localStorage.setItem("tipo-envio-menguz",JSON.stringify(costoEnvio));
                }
            }
        }
    },
    methods:{
        establecerCostos: function() {
            /* if (step == "carrito") {
                this.tipo = "Estandar";
            } */
            //else if(step == "pagar") {       
                let tipo = JSON.parse(localStorage.getItem("tipo-envio-menguz"));
                if(!tipo) {  
                    this.tipo = "Estandar";
                    this.costosEnvioFiltrados = this.costosEnvio.filter(elem => {
                        return elem.MIN <= this.cantidad && (elem.MAX >= this.cantidad || elem.MAX == null);
                    });
                    tipo = this.costosEnvioFiltrados.find(elem => {
                        if(elem.TIPO_ENVIO == this.tipo){
                            return elem.COSTO_ENVIO;
                        }
                    });
                }
                this.tipoEnvio = tipo;
                this.tipo = tipo.TIPO_ENVIO;
            //}
        },
        realizarOrden: async function() {

            let carritoString = {};
            this.carrito.forEach(element => {
                carritoString[''+element.ID] = element.CANTIDAD;
            });

            this.datosOrden.PRODUCTOS = JSON.stringify(carritoString);
            this.datosOrden.COSTOS_ENVIO = JSON.stringify(this.tipoEnvio);
            if(this.cuponValidar) this.datosOrden.CUPON = this.cupon;
            if(this.cuponValidar && this.total == 0) this.datosOrden.PAGO_CON = "Cupon";

            console.log("orden:",this.datosOrden);

            await axios.post(`${global_apiserver}/public/ecommerce/ordenar/`, this.datosOrden)
            .then( response => {
                console.log("respuesta:",response);
                if(response.data.response == "success") {
                    localStorage.removeItem("carrito-menguz-com-mx");
                    localStorage.removeItem("cupon-menguz");
                    localStorage.removeItem("tipo-envio-menguz");
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Pedido registrado'
                    })
                    .then(_result => {

                        window.location.replace(`${ref_rel}resumen?orden=${response.data.id}`);
                    });
                }
                else {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            } )
            .catch( error => {
                console.log(error);
            });
        },
        checarCodigoPostal: async function(){
            var err = 0;
            var cod = document.getElementById("codigo_postal").value;
            var param = global_apiserver+'/public/ecommerce/getCodigosPostales/?codigo='+cod;
            if(cod){
                var datos = await axios.get(param);
            //    console.log(datos['data']);
            }
            if(datos['data'] == 2){
                document.getElementById("boton_confirma").style.visibility = 'hidden';
                Swal.fire({
                    icon: 'info',
                    title: 'Comunícate con nosotros.',
                    html: "Aún no contamos con entrega gratuita para el código postal que nos indicas. Por favor,contáctanos por whatsapp o por teléfono, para hacer tu pedido y acordar las condiciones de entrega."
                });
            }else{
                document.getElementById('boton_confirma').style.visibility = 'visible';
            }
          
        },
        obtenerCostosEnvio: async function() {
            await axios.get(`${global_apiserver}/public/ecommerce/costos-envio/`)
            .then( response => {
                if(response.data.response == "success") {
                   this.costosEnvio = response.data.data;

               }
               else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        } )
            .catch( error => {
                console.log(error);
            });
        },
        selectCustomRadio: function(tipo) {
            this.tipo = tipo;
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
        guardarYRedireccionar: function(destino) {
            bus.$emit('guardar-y-redireccionar', destino);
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