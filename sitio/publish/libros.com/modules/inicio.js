axios.defaults.headers.common['token'] = global_token;
new Vue(
{
    el: '#inicio-app',
    data()
    {
        return {
            currentSlide: 0,
            totalSlides: 4,
            formData: {
                nombre: '',
                email: '',
                asunto: '',
                mensaje: ''
            },
            loading: false,
            errors: {}
        };
    },

    mounted()
    {
        this.initFAQ();
        this.initSmoothScroll();
        this.initCarousel();
        this.initContactForm();
        this.initCancelForm();
        this.initCancelFormSubmit();
        this.initEditForm();        
        this.initEditFormSubmit();  
    },

    methods:
    {
        initCancelFormSubmit() {
            const cancelForm = document.getElementById('cancel-form');
            if (cancelForm) {
                cancelForm.addEventListener('submit', this.enviarCancelacion);
            }
        },

        closeModal() {
            const modal = document.getElementById('cancel-modal');
            if (modal) {
                modal.classList.remove('is-visible');
            }
        },

        initCancelForm() {
            const showBtn = document.getElementById('show-form-cancel-btn');
            const modal = document.getElementById('cancel-modal');
            const closeBtn = document.getElementById('modal-cancel-close');

            if (!showBtn || !modal || !closeBtn) return;

            showBtn.addEventListener('click', () => {
                modal.classList.add('is-visible');
            });

            closeBtn.addEventListener('click', this.closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal();
                }
            });
        },

        initFAQ()
        {
            const faqQuestions = document.querySelectorAll('.faq-question');

            faqQuestions.forEach(question => {
                question.addEventListener('click', function () {
                    const faqItem = this.parentElement;
                    const answer = faqItem.querySelector('.faq-answer');
                    const arrow = this.querySelector('.faq-arrow');

                    document.querySelectorAll('.faq-item').forEach(item => {
                        if (item !== faqItem) {
                            const otherAnswer = item.querySelector('.faq-answer');
                            const otherArrow = item.querySelector('.faq-arrow');
                            otherAnswer.style.maxHeight = '0';
                            otherArrow.style.transform = 'rotate(0deg)';
                        }
                    });

                    if (answer.style.maxHeight === '0px' || answer.style.maxHeight === '') {
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                        arrow.style.transform = 'rotate(180deg)';
                    } else {
                        answer.style.maxHeight = '0';
                        arrow.style.transform = 'rotate(0deg)';
                    }
                });
            });
        },

       initSmoothScroll()
        {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation(); 
                    
                    const targetId = this.getAttribute('href');
                    const target = document.querySelector(targetId);
                    
                    if (!target) return;
                    
                    const customOffset = parseInt(this.getAttribute('data-offset')) || 0;
                    
                    document.documentElement.style.scrollBehavior = 'auto';
                    document.body.style.scrollBehavior = 'auto';
                    
                    const targetPosition = target.offsetTop + customOffset;
                    
                    window.scrollTo(0, targetPosition);
                    
                    setTimeout(() => {
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }, 10);
                    
                    setTimeout(() => {
                        document.documentElement.style.scrollBehavior = '';
                        document.body.style.scrollBehavior = '';
                    }, 1000);
                });
            });
        },

        initCarousel()
        {
            setInterval(() => {
                this.nextSlide();
            }, 5000);
        },

        nextSlide()
        {
            const bookItems = document.querySelectorAll('.books-carousel .book-item');
            
            if (bookItems.length === 0) return;
            
            bookItems[this.currentSlide].classList.remove('active');
            
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            
            bookItems[this.currentSlide].classList.add('active');
        },
        initContactForm()
        {
            const contactForm = document.querySelector('.contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', this.enviarMensaje);
            }
        },

        validateForm()
        {
            this.errors = {};
            
            if (!this.formData.nombre.trim()) {
                this.errors.nombre = 'El nombre es requerido';
            }
            if (!this.formData.email.trim()) {
                this.errors.email = 'El email es requerido';
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.formData.email)) {
                this.errors.email = 'Email inválido';
            }
            if (!this.formData.asunto.trim()) {
                this.errors.asunto = 'El asunto es requerido';
            }
            if (!this.formData.mensaje.trim()) {
                this.errors.mensaje = 'El mensaje es requerido';
            }
            
            return Object.keys(this.errors).length === 0;
        },
        
        async enviarMensaje(event) {
            event.preventDefault();
            
            const btn = document.getElementById('contact-submit-btn');
            const btnText = document.getElementById('btn-text');
            
            // Deshabilitar botón y cambiar texto
            btn.disabled = true;
            btnText.textContent = 'Enviando...';
            
            // Obtener datos del formulario
            const form = event.target;
            this.formData = {
                nombre: form.querySelector('#name').value,
                email: form.querySelector('#email').value,
                asunto: form.querySelector('#asunto').value,
                mensaje: form.querySelector('#message').value
            };
            
            if (!this.validateForm()) {
                // Rehabilitar botón si hay error
                btn.disabled = false;
                btnText.textContent = 'Enviar mensaje';
                return;
            }
            
            try {
                const response = await axios.post(`${global_apiserver}/public/libros/contacto/`, this.formData);
                
                if (response.data.response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Mensaje enviado!',
                        text: 'Te responderemos lo antes posible.'
                    });
                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo enviar el mensaje'
                });
            }
            
            // Rehabilitar botón al final
            btn.disabled = false;
            btnText.textContent = 'Enviar mensaje';
        },

         async enviarCancelacion(event) {
            event.preventDefault();

            const form = document.getElementById('cancel-form');
            const btn = document.getElementById('gmail-submit-btn');
            const btnSpan = btn.querySelector('span');
            
            btn.disabled = true;

            const email = form.querySelector('#gmail').value;

            if (!email.trim()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Campo vacío',
                    text: 'Por favor, ingresa tu correo electrónico.'
                });
                btn.disabled = false;
                btnSpan.textContent = 'Enviar correo de cancelación';
                return; 
            }

             try {
                 const response = await axios.put(`${global_apiserver}/public/libros/suscripciones/precancelar/`,{ email: email });

                 if (response.data.response === 'success') {
                     Swal.fire({
                         icon: 'success',
                         title: '¡Correo enviado!',
                         text: 'Revisa tu bandeja de entrada para confirmar la cancelación.',
                         timer: 3000,
                         timerProgressBar: true
                     });
                     this.closeModal();
                     form.reset();
                 } else {
                     Swal.fire({
                         icon: 'error',
                         title: 'Error',
                         text: response.data.message
                     });
                 }

             } catch (error) {
                 Swal.fire({
                     icon: 'error',
                     title: 'Error',
                     text: 'No se pudo procesar la solicitud. Inténtalo de nuevo.'
                 });
             }
             finally {
                btn.disabled = false;
                btnSpan.textContent = 'Enviar correo de cancelación';
            }
        },
        initEditForm() {
            const showBtn = document.querySelector('.btn-editar-datos'); 
            const modal = document.getElementById('edit-modal');
            const closeBtn = document.getElementById('modal-edit-close');

            if (!showBtn || !modal || !closeBtn) return;

            showBtn.addEventListener('click', () => modal.classList.add('is-visible'));
            closeBtn.addEventListener('click', () => modal.classList.remove('is-visible'));
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('is-visible'); });
        },

        initEditFormSubmit() {
            const editForm = document.getElementById('edit-form');
            if (editForm) editForm.addEventListener('submit', this.enviarEdicion);
        },

        async enviarEdicion(event) {
            event.preventDefault();

            const form = document.getElementById('edit-form');
            const btn = document.getElementById('edit-submit-btn');
            const btnSpan = btn.querySelector('span');

            btn.disabled = true;

            const email = form.querySelector('#edit-email').value;

            if (!email.trim()) {
                Swal.fire({ icon: 'error', title: 'Campo requeridos', text: 'Porfavor ingrese su correo electrónico' });
                btn.disabled = false;
                btnSpan.textContent = 'Modificar datos';
                return;
            }

            try {
                const response = await axios.put(`${global_apiserver}/public/libros/usuarios/enviar-correo-modificacion/`,{ email: email });
                if (response.data.response === 'success') {
                    Swal.fire({ icon: 'success', title: 'Correo enviado', text: 'Revisa la bandeja de tu correo para modificar tus datos' });
                    form.reset();
                    document.getElementById('edit-modal').classList.remove('is-visible');
                } else {
                    Swal.fire({ icon: 'error',
                                title: 'Error', 
                                text: response.data.message });
                }
            } catch (error) {
                Swal.fire({ icon: 'error', 
                            title: 'Error', 
                            text: 'No se pudo procesar la solicitud. Inténtalo de nuevo.' });
            } finally {
                btn.disabled = false;
                btnSpan.textContent = 'Correo enviado';
            }
        },
    }
});
