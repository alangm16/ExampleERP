axios.defaults.headers.common['token'] = global_token;

new Vue({
    el: '#modificar_datos',

    data() {
        return {
            userData: {
                nombre_usuario: '',
                calle: '',
                numero_exterior: '',
                numero_interior: '',
                colonia: '',
                municipio: '',
                ciudad: '',
                estado: '',
                pais: '',
                codigo_postal: '',
                telefono: '',
                email: '',
                referencias: ''
            },
            errors: {},
            isLoading: true,
            error: null
        }
    },

    mounted() {
        this.loadUserData();
    },

    methods: {
        validateField(field) {
            const value = (this.userData[field] || '').trim();

            const requiredFields = [
                'nombre_usuario', 'calle', 'numero_exterior', 'colonia',
                'municipio', 'ciudad', 'estado', 'pais', 'codigo_postal',
                'telefono', 'referencias'
            ];

            if (requiredFields.includes(field) && value === '') {
                this.errors[field] = 'Este campo es obligatorio.';
                return false;
            }

            if (field === 'nombre_usuario' && !/^[a-zA-ZÀ-ÿ\s]+$/u.test(value)) {
                this.errors[field] = 'El nombre solo puede contener letras y espacios.';
                return false;
            }

            if (field === 'telefono' && !/^[0-9\s]{10,12}$/.test(value)) {
                this.errors[field] = 'El teléfono debe tener entre 10 y 12 dígitos.';
                return false;
            }

            if (field === 'codigo_postal' && !/^\d{5}$/.test(value)) {
                this.errors[field] = 'El código postal debe tener 5 dígitos.';
                return false;
            }

            if (field === 'numero_exterior') {
                if (!/^[0-9a-zA-Z]{1,10}$/.test(value)) {
                    this.errors[field] = 'Número exterior inválido. Solo números y letras, máximo 10 caracteres.';
                    return false;
                }
            }

            if (field === 'numero_interior' && value !== '') {
                if (!/^[0-9a-zA-Z\-]{1,5}$/.test(value)) {
                    this.errors[field] = 'Número interior inválido. Solo números, letras y guiones, máximo 5 caracteres.';
                    return false;
                }
            }

            const textoRegex = /^[A-Za-zÀ-ÿ\s.\-#]+$/u;
            const camposTexto = ['calle', 'colonia', 'municipio', 'ciudad', 'estado', 'pais', 'referencias'];

            if (camposTexto.includes(field) && !textoRegex.test(value)) {
                this.errors[field] = 'Este campo contiene caracteres no válidos.';
                return false;
            }

            if (camposTexto.includes(field) && value.length > 100) {
                this.errors[field] = 'Máximo 100 caracteres.';
                return false;
            }

            this.errors[field] = '';
            return true;
        },
        async loadUserData() {
            const urlParams = new URLSearchParams(window.location.search);
            const email = urlParams.get('email');

            if (!email) {
                this.error = 'Correo no proporcionado';
                this.isLoading = false;
                return;
            }

            try {
                const response = await axios.get(`${global_apiserver}/public/libros/usuarios/obtener-datos/modificar/?email=${encodeURIComponent(email)}`);

                if (response.data.response === 'success') {
                    const usuario = response.data.data;

                    this.userData.nombre_usuario = usuario.NOMBRE_USUARIO || '';
                    this.userData.calle = usuario.CALLE || '';
                    this.userData.numero_exterior = usuario.NUMERO_EXTERIOR || '';
                    this.userData.numero_interior = usuario.NUMERO_INTERIOR || '';
                    this.userData.colonia = usuario.COLONIA || '';
                    this.userData.municipio = usuario.MUNICIPIO || '';
                    this.userData.ciudad = usuario.CIUDAD || '';
                    this.userData.estado = usuario.ESTADO || '';
                    this.userData.pais = usuario.PAIS || '';
                    this.userData.codigo_postal = usuario.CODIGO_POSTAL || '';
                    this.userData.telefono = usuario.TELEFONO || '';
                    this.userData.referencias = usuario.REFERENCIAS || '';
                    this.userData.email = email;
                } else {
                    this.error = response.data.message || 'Error al cargar los datos del usuario';
                }
            } catch (err) {
                console.error(err);
                this.error = 'Error al procesar la solicitud';
            } finally {
                this.isLoading = false;
            }
        },

        async guardarCambios() {

            let isValid = true;
            for (const field in this.userData) {
                if (!this.validateField(field)) {
                    isValid = false;
                }
            }

            if (!isValid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Corrige los errores antes de guardar.'
                });
                return;
            }

            const btn = document.querySelector('#guardar-cambios-btn');
            btn.disabled = true;

            try {
                const response = await axios.put(
                    `${global_apiserver}/public/libros/usuarios/modificar-datos/?email=${encodeURIComponent(this.userData.email)}`,
                    this.userData
                );

                if (response.data.response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Datos actualizados!',
                        text: 'Tus cambios se han guardado correctamente.'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message || 'No se pudieron guardar los cambios.'
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al actualizar los datos. Inténtalo nuevamente.'
                });
            } finally {
                btn.disabled = false;
            }
        },
        goToHome() {
            window.location.href = './inicio';
        }
    }
});
