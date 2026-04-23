axios.defaults.headers.common['token'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
        text: {},
        permalink: '',
        user: {},
        customer: {},
        cliente: {},
        stripe: "",
        cardElement: "",
        planes: [],
        linkReferido: "",
        mesesGratis: "",
        permalinkRefiere: "",
        primerPago: "",
    },
    watch: {
        user: {
            handler() { },
            deep: true
        }
    },
    async mounted() {
        this.Trans();
        this.permalink = permalink;
        await this.getPlanes();
        await this.getUser();
        //await this.crearCliente();
        if(this.user.TIPO === "freemium") {
            await this.iniciarStripe();
        }
        this.generarLinkReferido();
    },
    methods: {
        setCookieLang(lang) {
            var date = new Date();
            date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
            console.log("Setting lang cookie to: " + lang); // Debug statement
            document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
          },
          getCookiesLang(){
            var lang = "";
            document.cookie.split('; ').forEach(
                function(cookie) {
                    if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                      lang = cookie;
                    }
                }
            );
      
            if (lang == "" ) {
              lang = "Lang=es";
              this.setCookieLang("es");
            }
      
            return lang;
          },
          getNewTransLink() {
            var lang = this.getCookiesLang();
            if (lang == "Lang=es") {
                this.language = "es";
                console.log(global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json");
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
                //return "./text_spanish.json";
            } else if (lang == "Lang=en") {
                this.language = "en";
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
            } else if (lang == "Lang=de") {
                this.language = "de";
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";
            }
          },
          ChangeTrans() {
            console.log(this.language);
            this.setCookieLang(this.language);
            this.Trans();
          },
          Trans() {
            var file = this.getNewTransLink();
            axios.get(file)
            .then(response => {
                console.log(response.data);
                if (response.status == 200) {
                    this.text = response.data;
                    this.text = this.text[7]
                }
            })
            .catch(error => {
                console.log(error);
            })
          },
        async getPlanes() {
            const resPlanes = await axios.get(`${global_apiserver}/public/website/`);
            //let { response: res } = response.data;
            //if(res === "error") return "Algo salio mal";

            let secciones = resPlanes.data.data.SUSCRIPCION;
            let noPlanes = 1;

            //console.log(secciones);
            while(plan = secciones.find(element => { return element.KEY === `tipo-${noPlanes}`; } ))
            {
                this.planes.push({
                    tipo: secciones.find(element => ( element.KEY === `tipo-${noPlanes}` )).VALOR,
                    nombre: secciones.find(element => ( element.KEY === `nombre-${noPlanes}` )).VALOR,
                    precio: Number(secciones.find(element => ( element.KEY === `precio-${noPlanes}` )).VALOR),
                    resumen: secciones.find(element => ( element.KEY === `resumen-${noPlanes}` )).VALOR,
                    caracteristicas: secciones.find(element => ( element.KEY === `caracteristicas-${noPlanes}` )).VALOR,
                });
                noPlanes++;
            }
        },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            const { ID, FOTO, NOMBRE, TIPO, PERMALINK, PERMALINK_PROFILE, PERMALINK_REFIERE, MESES_GRATIS, PRIMER_PAGO } =  resUser.data.data 
            this.user = { ID, FOTO, NOMBRE, TIPO, PERMALINK, PERMALINK_PROFILE, PERMALINK_REFIERE, MESES_GRATIS, PRIMER_PAGO };
            this.mesesGratis = this.user.MESES_GRATIS;
            this.permalinkRefiere = this.user.PERMALINK_REFIERE;
            this.primerPago = this.user.PRIMER_PAGO;
        },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },

        async iniciarStripe() {
            const StripePK = await axios.get(global_apiserver + '/public/buzzmexico/stripe/pk/')

            //console.log(StripePK);
            // begin:: Init Stripe
            this.stripe = Stripe(StripePK.data.data.VALUE,{
                locale: 'es-419'});
            let elements = this.stripe.elements();
            var elementStyles = {
                base: {
                color: '#32325D',
                fontWeight: 100,
                fontFamily: 'Source Code Pro, Consolas, Menlo, monospace',
                fontSize: '16px',
                fontSmoothing: 'antialiased',

                    '::placeholder': {
                        color: 'dark',
                    },
                    ':-webkit-autofill': {
                        color: '#e39f48',
                    },
                },
                invalid: {
                color: '#E25950',
            
                    '::placeholder': {
                        color: '#FFCCA5',
                    },
                },
            };
            
            var card = elements.create('card', {
                iconStyle: 'solid',
                style: elementStyles,
            });
            this.cardElement = elements.getElement('card');
            card.mount('#card-element');
            
            card.on('change', function (event) { 
            displayError(event);
            });

            function displayError(event) {
                //changeLoadingStatePrices(false);
                let displayError = document.getElementById('card-element-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            }
            // end:: Init Stripe

        },

        async crearCliente() {
        	if(!this.user.PERMALINK) return;
			await axios
				.get(global_apiserver + "/public/buzzmexico/stripe/cliente/?usuario=" + this.user.PERMALINK)
				.then(response => {
					this.customer = response.data.data;
					//this.obtenerSuscricion();
				})
				.catch(error => {
					console.log(error);
				});
        },
		async obtenerSuscricion() {
        	if(!this.user.PERMALINK) return;
			await axios
				.get(global_apiserver + "/public/buzzmexico/stripe/suscripciones/?usuario=" + this.user.PERMALINK + "&customer=" + this.customer)
				.then(response => {
					this.cliente.secretvalor = response.data.data.clientSecret;
                    this.generarSuscripcion();
				})
				.catch(error => {
					console.log(error);
				});
        },
        async generarSuscripcion() {
            $("#modal-block-ui").modal("show");
            let th = this;
            
            // Create payment method and confirm payment intent.
            this.cliente.NOMBRE_C = th.cliente.NOMBRE + " " + th.cliente.APELLIDO;
            this.stripe.confirmCardPayment(th.cliente.secretvalor, {
                payment_method: {
                    card: th.cardElement ,
                    billing_details: {
                        name: th.cliente.NOMBRE_C,
                        address:{
                        line1: th.cliente.DIRECCION,
                        city: th.cliente.CIUDAD,
                        state: th.cliente.ESTADO
                        }
                    },
                }
            }).then((result) => {
                if(result.error) {
                    toastr.error(result.error.message);
                    $("#modal-block-ui").modal("hide");
                } else {
                    $("#modal-block-ui").modal("hide");

                    let mensajeExito = "El pago a sido existoso.";
                      
                    Swal.fire('¡Excelente!', mensajeExito,'success').then((result) => {
                        location.reload(); 
                    }); 

                }
            });
        },
        /* async generarSuscripcion(e) {
            $("#modal-block-ui").modal("show");
            let th = this;
            e.preventDefault();
            const nameInput = document.getElementById('name');
            // Create payment method and confirm payment intent.
            this.cliente.NOMBRE_C = th.cliente.NOMBRE + " " + th.cliente.APELLIDO;
            this.stripe.confirmCardPayment(th.cliente.secretvalor, {
                payment_method: {
                    card: th.cardElement ,
                    billing_details: {
                        name: th.cliente.NOMBRE_C,
                        address:{
                        line1: th.cliente.DIRECCION,
                        city: th.cliente.CIUDAD,
                        state: th.cliente.ESTADO
                        }
                    },
                }
            }).then((result) => {
                if(result.error) {
                    toastr.error(result.error.message);
                    $("#modal-block-ui").modal("hide");
                } else {
                    // Successful suscription payment
					//window.location.replace("#");
                    $("#modal-block-ui").modal("hide");

                    let mensajeExito = "El pago a sido existoso.";
                      
                    //Descomentar en producción
                    // if(this.primerPago !== "1"){
                    //     const respMes = await axios.put(GLOBAL_APISERVER + '/public/buzzmexico/usuario/mes_gratis/?permalinkRefiere='+this.permalinkRefiere).
                    //     then(function(response){
                    //         console.log(response);
                    //     }).
                    //     catch(function(error){
                    //         console.log(error);
                    //     });
                    //     this.primerPago = "1";
                    // }


                    Swal.fire('¡Excelente!', mensajeExito,'success').then((result) => {
                        location.reload(); 
                    }); 

                }
            });
        }, */
        async cancelarSuscripcion() {
            let th = this;
            $("#modal-block-ui").modal("show");
            Swal.fire({
                title: "¿Estás seguro de cancelar tu suscripción?",
                text: "Perderás todos los beneficios de ser cliente Premium",
                icon: "warning",
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: "Sí, cancelar",
                confirmButtonColor: "#8E949C",
                cancelButtonText: "No, continuar con el plan Premium",
                cancelButtonColor: "#75aaff",
                }).then(async function(result) {
                    if (result.value) {
                        const resCancelSuscripcion = await axios.delete(`${global_apiserver}/public/buzzmexico/stripe/suscripcion/?usuario=${th.user.ID}`);
                        if (resCancelSuscripcion.data.response === "success") {
                            $("#modal-block-ui").modal("hide");
                            th.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Suscripción cancelada'});
                            location.reload();
                        }
                        else {
                            $("#modal-block-ui").modal("hide");
                            toastr.error(resCancelSuscripcion.data.message);
                        }   
                    }
            });
        },
        botonSuscripcion(plan) {
            switch(plan.tipo) {
                case 'freemium':
                    this.cancelarSuscripcion();
                    break;
                case 'premium':
                    $('#modal-suscripcion').modal('show');
                    break;
            }
        },
        generarLinkReferido: function(){
            linkBase = "https://hola.buzz/login/register?permalink="+this.user.PERMALINK_PROFILE;
            this.linkReferido = linkBase;
        },
        copiarLink: function(){
            let linkC = document.querySelector("#linkReferidoInput");
            console.log(linkC);
            linkC.select();
            document.execCommand('copy');
        },
        canejarMesesGratis: async function(){
            const respMesesCanjear = await axios.post(`${global_apiserver}/public/buzzmexico/cupon/canjear_meses_gratis/?id=${this.user.ID}&meses=${this.mesesGratis}`);
            if( respMesesCanjear.data.response === "success" ) {
                this.showAlert({icon: 'success', title: '¡Felicidades!', text: 'Tus meses gratis fueron canjeados correctamente'});
                location.reload();
            }
        }
    },
    filters: {
        divisa: function (value) {
            if (typeof value !== "number") {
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