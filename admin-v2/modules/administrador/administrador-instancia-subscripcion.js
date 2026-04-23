axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        vista_nuevo_usuario: true,
        cliente: { NOMBRE: "" , EMAIL: ""},
        subscripcion: { NOMBRE: "" },
        alert_paymenth_method: false
    },
    mounted:function() {
        let th = this;
        if(email_usuario) {
            this.cliente.EMAIL = email_usuario;
            this.obtener_cliente();
        }
        let stripe = Stripe('pk_test_51JIhKdGDa07K0SWc8KgIWptrcuY4oL8xZMbvuPGGJTwSxcWeOzKfcXrAnM1Ws8knw6AqEWoSyiAv5l0kEN3F9KDX00yBFkKP2C');
        let elements = stripe.elements();
        var style = {
            base: {
                color: '#000',
                fontSize: '16px',
                fontFamily: '"Open Sans", sans-serif',
                fontSmoothing: 'antialiased',
                '::placeholder': {
                  color: '#CFD7DF',
                },
            },
            invalid: {
                color: '#e5424d',
                ':focus': {
                    color: '#303238',
                },
            },
        };
        let card = elements.create('card', { style: style });
        let cardElement = elements.getElement('card');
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
        const btn = document.querySelector('#submit-payment-btn');
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const nameInput = document.getElementById('name');
            // Create payment method and confirm payment intent.
            stripe.confirmCardPayment(th.cliente.secretvalor, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: th.cliente.NOMBRE,
                    },
                }
            }).then((result) => {
                if(result.error) {
                    toastr.error(result.error.message);
                } else {
                    // Successful subscription payment
                    toastr.success("Método de pago aceptado");
                }
            });
        });
    },
    methods: {
    obtener_cliente: function() {
        axios
            .get(GLOBAL_APISERVER + '/private/administrador/stripe/cliente/?email=' + this.cliente.EMAIL)
            .then(response => {
                if(response.data.response === "error") return;
                let { id, name } = response.data.data;
                this.cliente.ID = id;
                this.cliente.NOMBRE = name;
                this.vista_nuevo_usuario = false;
                this.obtener_subscripcion();
                this.obtener_metodo_de_pago();              
            })
            .catch(error => {
                console.log(error);
            });
    },
    obtener_subscripcion: function() {
        axios
            .get(GLOBAL_APISERVER + '/private/administrador/stripe/subscripcion_by_cliente/?cliente=' + this.cliente.ID)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return;
            })
            .catch(error => {
                console.log(error);
            });
    },
    obtener_metodo_de_pago: function() {
        axios
            .get(GLOBAL_APISERVER + '/private/administrador/stripe/subscripcion_by_cliente/?cliente=' + this.cliente.ID)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return;
                this.alert_paymenth_method = true;
            })
            .catch(error => {
                console.log(error);
            });
    },
    guardar_cliente: function() {
        if(!this.cliente.NOMBRE) return toastr.error("Escribe tu nombre");
        if(!this.cliente.EMAIL) return toastr.error("Escribe tu correo");
        let post_data = {
            NOMBRE: this.cliente.NOMBRE,
            EMAIL: this.cliente.EMAIL
        }
        axios
            .post(GLOBAL_APISERVER + '/private/administrador/stripe/cliente/subscripcion/', post_data)
            .then(response => {
                console.log(response);
                this.cliente.secretvalor = response.data.data.clientSecret;
                toastr.success("Usuario creado");
            })
            .catch(error => {
                console.log(error);
            })
       }
    },
});