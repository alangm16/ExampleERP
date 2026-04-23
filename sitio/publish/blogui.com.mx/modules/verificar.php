<style>
    .swal2-confirm-button-coral {
        background-color: #F1928D !important;
        color: #ffffff !important;
        font-size: 14px;
        padding: 10px 24px;
        border-radius: 5px;
        border: none;
        box-shadow: none !important;
        cursor: pointer;
    }

    .swal2-icon.swal2-success .swal2-success-line-tip, .swal2-icon.swal2-success .swal2-success-line-long {
        background-color: #F1928D !important;
    }
</style>


<div id="vue-app-verificar">
    <div v-if="mensaje !== ''">
        <h1>{{ mensaje }}</h1>
    </div>
</div>

<script>
axios.defaults.headers.common['token'] = global_token; // for all requests

let verificar = new Vue({
    el: '#vue-app-verificar',
    data: {
        mensaje: ''
    },
    methods: {
        verificarCuenta: async function() {
            const urlParams = new URLSearchParams(window.location.search);
            const token = urlParams.get('token');

            if (!token) {
                this.mensaje = "Token no proporcionado.";
                return;
            }

            try {
                // Realizar la solicitud al servidor para verificar el token
                let response = await axios.post(`${global_apiserver}/public/blogui/verificar_cuenta`, { token: token });

                if (response.data.response === 'success') {

                    Swal.fire({
                        icon: 'success',
                        title: '¡Cuenta verificada!',
                        text: 'Tu cuenta ha sido activada exitosamente.',
                        allowOutsideClick: false,
                        customClass: {
                            confirmButton: 'swal2-confirm-button-coral' // Clase personalizada para el botón
                        }
                    }).then((result) => {   
                        // Si ya estás logueado, ir a inicio, si no, ir a login
                        if (typeof window.BLOGUI_USER_EMAIL !== 'undefined' && window.BLOGUI_USER_EMAIL) {
                            window.location.href = './inicio';
                        } else {
                            window.location.href = './login';
                        }
                   });
                } else {
                    Swal.fire({
                        /* icon: 'error',*/ 
                        title: 'Error de verificación',
                        text: response.data.message || 'Hubo un problema con la verificación. Por favor, intenta nuevamente.',
                        customClass: {
                        confirmButton: 'swal2-confirm-button-coral' // Clase personalizada para el botón
                    }
                    }).then(() => {
                        window.location.href = './registro';
                    });
                }
            } catch (err) {
                console.error('Error en la verificación:', err);
                this.mensaje = 'No se pudo completar la verificación. Inténtalo más tarde.';
                Swal.fire({
                    icon: 'error',
                    title: 'Error en la verificación',
                    text: 'Ocurrió un problema al procesar tu solicitud. Por favor, inténtalo más tarde.',
                }).then(() => {
                    window.location.href = './registro';
                });
            }
        }
    },
    mounted() {
        this.verificarCuenta(); 
    }
});
</script>
