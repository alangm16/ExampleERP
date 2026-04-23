axios.defaults.headers.common['token'] = global_token;

new Vue({
    el: '#pago_pendiente',
    data() {
        return {
            // Estado de carga
            isLoading: false
        }
    },

    mounted() {
   
    },

    methods: {
        // Método para redirigir al inicio
        goToHome() {
            window.location.href = './inicio.php';
        },
   
    }
});