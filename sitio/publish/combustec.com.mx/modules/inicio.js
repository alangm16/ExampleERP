const { createApp } = Vue;

const app = createApp({
    data() {
        return {
            productos: [],
            proyectos: [],
            formData: {
                nombre: '',
                email: '',
                empresa: '',
                telefono: '',
                asunto: '',
                mensaje: ''
            },
            loading: false,
            successMessage: false
        };
    },

    mounted() {
        this.setupSmoothScrolling();
    },

    methods: {
        setupSmoothScrolling() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        },

        async enviarFormularioContacto() {
            this.loading = true;

            try {
                console.log('Enviando formulario...');
                const formData = new FormData();
                formData.append('Nombre', this.formData.nombre);
                formData.append('Email', this.formData.email);
                formData.append('Empresa', this.formData.empresa);
                formData.append('Teléfono', this.formData.telefono);
                formData.append('Asunto', this.formData.asunto);
                formData.append('Mensaje', this.formData.mensaje);
                formData.append('_captcha', 'false');
                formData.append('_subject', 'Nuevo mensaje de contacto - Combustec');

                // Intentar con FormSubmit
                let response = await fetch('https://formsubmit.co/denissea@combustec.mx', {
                    method: 'POST',
                    body: formData
                });

                // Si FormSubmit falla, intentar con una alternativa
                if (!response.ok) {
                    console.log('FormSubmit falló, intentando alternativa...');
                    response = await fetch('https://formsubmit.co/el/denissea@combustec.mx', {
                        method: 'POST',
                        body: formData
                    });
                }

                console.log('Respuesta recibida:', response.status, response.statusText);

                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`Error al enviar el formulario: ${response.status} - ${errorText}`);
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Mensaje enviado',
                    text: 'Tu mensaje ha sido enviado con éxito a denissea@combustec.mx',
                    confirmButtonColor: '#3085d6'
                });

                this.formData = {
                    nombre: '',
                    email: '',
                    empresa: '',
                    telefono: '',
                    asunto: '',
                    mensaje: ''
                };

                this.successMessage = true;

                setTimeout(() => {
                    this.successMessage = false;
                }, 5000);

            } catch (error) {
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al enviar el mensaje. Por favor, intenta nuevamente.',
                    confirmButtonColor: '#d33'
                });
            } finally {
                this.loading = false;
            }
        },

        scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    }
});

app.mount('#contact-form-app');



// Configuración adicional para el navbar
document.addEventListener('DOMContentLoaded', function () {
    // Navbar scroll effect
    window.addEventListener('scroll', function () {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });

    // Mobile menu close on link click
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navbarCollapse.classList.contains('show')) {
                navbarCollapse.classList.remove('show');
            }
        });
    });
});