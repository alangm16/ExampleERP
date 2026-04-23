axios.defaults.headers.common['token'] = global_token;

new Vue({
    el: '#suscripcion_cancelada',

    data() {
        return {
            subscriptionData: {
                usuario: '',
                email: '',
                plan: '',
                precio: '',
                fechaCancelacion: '',
                finPeriodo: '',
                updatedSubscriptions: [],
                erroresMP: []
            },
            isLoading: true,
            error: null
        }
    },

    mounted() {
        this.loadSubscriptionData();
    },

    methods: {
        async loadSubscriptionData() {
            const urlParams = new URLSearchParams(window.location.search);
            const email = urlParams.get('email');
            const subscriptionId = urlParams.get('subscription_id');

            if (!email || !subscriptionId) {
                this.error = 'Parámetros inválidos';
                this.isLoading = false;
                return;
            }

            try {
                const response = await axios.put(`${global_apiserver}/public/libros/suscripciones/cancelar/`, { email });

                if (response.data.response === 'success') {
                    this.subscriptionData.updatedSubscriptions = response.data.updated_subscriptions || [];
                    this.subscriptionData.erroresMP = response.data.errores_mp || [];

                    const detalleResp = await axios.get(`${global_apiserver}/public/libros/suscripciones/detalle/?email=${email}`);
                    if (detalleResp.data.response === 'success') {
                        const usuario = detalleResp.data.usuario;
                        const suscripcion = detalleResp.data.suscripcion;

                        this.subscriptionData = {
                            usuario: usuario,
                            email: email,
                            plan: suscripcion.nombre_plan,
                            precio: `$${parseFloat(suscripcion.precio_plan).toFixed(2)} MXN`,
                            fechaCancelacion: suscripcion.fecha_cancelacion,
                            finPeriodo: suscripcion.acceso_valido_hasta,
                            updatedSubscriptions: this.subscriptionData.updatedSubscriptions,
                            erroresMP: this.subscriptionData.erroresMP
                        };
                    }
                    else {
                        this.error = detalleResp.data.message;
                    }
                } else {
                    this.error = response.data.message || 'Error al cancelar la suscripción';
                }
            } catch (err) {
                console.error(err);
                this.error = 'Error al procesar la cancelación';
            } finally {
                this.isLoading = false;
            }
        },

        goToHome() {
            window.location.href = './inicio';
        }
    }
});
