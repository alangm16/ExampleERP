axios.defaults.headers.common['token'] = global_token;

new Vue({
    el: '#pago_fallido',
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
        handleGoHome() {
            window.location.href = './inicio.php';
        }
    }
});