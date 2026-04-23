// Funciones principales del sitio
document.addEventListener('DOMContentLoaded', function() {
    
    // Inicializar todas las funcionalidades
    initNavbar();
    initScrollEffects();
    initAnimations();
    //initFormHandling();
    initLazyLoading();
    
});

// Función para inicializar el navbar
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    // Efecto de scroll en navbar
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
    
    // Cerrar menú móvil al hacer clic en enlaces
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navbarCollapse.classList.contains('show')) {
                navbarToggler.click();
            }
        });
    });
}

// Función para efectos de scroll
function initScrollEffects() {
    // Smooth scrolling para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = target.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Animación de elementos al hacer scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, observerOptions);
    
    // Observar elementos para animación
    document.querySelectorAll('.value-card, .product-card, .service-card, .project-card').forEach(el => {
        observer.observe(el);
    });
}

// Función para inicializar animaciones
function initAnimations() {
    // Contador animado para estadísticas
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000; // 2 segundos
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        // Iniciar animación cuando el elemento sea visible
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCounter();
                    observer.unobserve(entry.target);
                }
            });
        });
        
        observer.observe(counter);
    });
}

// Función para manejo de formularios
function initFormHandling() {
    const contactForm = document.getElementById('contact-form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmission(this);
        });
    }
}

// Función para manejar envío de formulario
async function handleFormSubmission(form) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;

    if (!validateForm(form)) {
        await Swal.fire({
            icon: 'warning',
            title: 'Formulario incompleto',
            text: 'Por favor corrige los errores antes de enviar el formulario.',
            confirmButtonColor: '#ffc107'
        });
        return;
    }


    // Mostrar estado de carga
    submitBtn.disabled = true;
    submitBtn.textContent = 'Enviando...';
    submitBtn.classList.add('loading');

    try {
        // Crear FormData desde el formulario
        const formData = new FormData(form);
        formData.append('_captcha', 'false');

        const response = await fetch('https://formsubmit.co/denissea@combustec.mx', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Error al enviar el formulario.');
        }

        // Mostrar mensaje de éxito
        await Swal.fire({
            icon: 'success',
            title: 'Mensaje enviado',
            text: 'Tu mensaje ha sido enviado con éxito.',
            confirmButtonColor: '#3085d6'
        });
        

        // Limpiar formulario
        form.reset();

    } catch (error) {
        console.error('Error al enviar formulario:', error);
        await Swal.fire({
            icon: 'warning',
            title: 'Formulario incompleto',
            text: 'Por favor corrige los errores antes de enviar el formulario.',
            confirmButtonColor: '#ffc107'
        });
        
    } finally {
        // Restaurar botón
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        submitBtn.classList.remove('loading');
    }
}


// Función para mostrar mensajes
function showMessage(message, type = 'info') {
    // Remover mensajes existentes
    const existingMessages = document.querySelectorAll('.alert');
    existingMessages.forEach(msg => msg.remove());
    
    // Crear nuevo mensaje
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insertar mensaje antes del formulario
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.parentNode.insertBefore(alertDiv, contactForm);
    }
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Función para lazy loading de imágenes
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Función para validar formularios
function validateForm(form) {
    const nombre = form.querySelector('input[name="Nombre"]');
    const email = form.querySelector('input[name="Email"]');
    const empresa = form.querySelector('input[name="Empresa"]');
    const telefono = form.querySelector('input[name="Teléfono"]');
    const asunto = form.querySelector('input[name="Asunto"]');
    const mensaje = form.querySelector('textarea[name="Mensaje"]');

    let isValid = true;

    // Validar nombre: no puede estar vacío y solo letras
    if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/.test(nombre.value.trim())) {
        nombre.classList.add('is-invalid');
        isValid = false;
    } else {
        nombre.classList.remove('is-invalid');
    }

    // Validar email: formato válido
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value.trim())) {
        email.classList.add('is-invalid');
        isValid = false;
    } else {
        email.classList.remove('is-invalid');
    }

    // Validar empresa: requerido
    if (!empresa.value.trim()) {
        empresa.classList.add('is-invalid');
        isValid = false;
    } else {
        empresa.classList.remove('is-invalid');
    }

    // Validar teléfono: solo dígitos, sin negativos, no vacío
    if (!/^\d{7,15}$/.test(telefono.value.trim())) {
        telefono.classList.add('is-invalid');
        isValid = false;
    } else {
        telefono.classList.remove('is-invalid');
    }

    // Validar asunto: requerido
    if (!asunto.value.trim()) {
        asunto.classList.add('is-invalid');
        isValid = false;
    } else {
        asunto.classList.remove('is-invalid');
    }

    // Validar mensaje: requerido
    if (!mensaje.value.trim()) {
        mensaje.classList.add('is-invalid');
        isValid = false;
    } else {
        mensaje.classList.remove('is-invalid');
    }

    return isValid;
}


// Función para manejar WhatsApp
function openWhatsApp(message = '') {
    const phone = '5613389532';
    const text = encodeURIComponent(message || 'Hola, me gustaría obtener más información sobre sus servicios.');
    const url = `https://wa.me/${phone}?text=${text}`;
    window.open(url, '_blank');
}

// Función para scroll suave a sección
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        const headerHeight = document.querySelector('.navbar').offsetHeight;
        const targetPosition = element.offsetTop - headerHeight - 20;
        
        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
        });
    }
}

// Función para mostrar/ocultar botón de "volver arriba"
function initBackToTop() {
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    backToTopBtn.className = 'btn btn-primary back-to-top';
    backToTopBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        display: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    `;
    
    document.body.appendChild(backToTopBtn);
    
    // Mostrar/ocultar botón según scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopBtn.style.display = 'block';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    // Scroll al hacer clic
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Función para mostrar botón de WhatsApp
function initWhatsAppButton() {
    const whatsappBtn = document.createElement('a');
    whatsappBtn.href = 'https://wa.me/5613389532'; 
    whatsappBtn.target = '_blank';
    whatsappBtn.innerHTML = '<i class="fab fa-whatsapp"></i>';
    whatsappBtn.className = 'whatsapp-button';

    const style = document.createElement('style');
    style.textContent = `
        .whatsapp-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #25D366;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            text-align: center;
            color: white;
            font-size: 28px;
            line-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.2s ease-in-out, opacity 0.2s ease-in-out;
            opacity: 0.6;
        }

        .whatsapp-button:hover {
            transform: scale(1.1);
            opacity: 1;
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(whatsappBtn);
}

// Función para inicializar tooltips de Bootstrap
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Función para manejar navegación por teclado
function initKeyboardNavigation() {
    document.addEventListener('keydown', function(e) {
        // ESC para cerrar modales
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            });
        }
        
        // Enter para enviar formularios
        if (e.key === 'Enter' && e.ctrlKey) {
            const activeForm = document.querySelector('form:focus-within');
            if (activeForm) {
                activeForm.dispatchEvent(new Event('submit'));
            }
        }
    });
}

// Función para optimizar rendimiento
function initPerformanceOptimizations() {
    // Preload de imágenes críticas
    const criticalImages = [
        'assets/images/hero-bg.jpg',
        'assets/images/about-us.jpg',
        'assets/images/commitment.jpg'
    ];
    
    criticalImages.forEach(src => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'image';
        link.href = src;
        document.head.appendChild(link);
    });
    
    // Lazy loading de CSS no crítico
    const nonCriticalCSS = document.createElement('link');
    nonCriticalCSS.rel = 'preload';
    nonCriticalCSS.href = 'assets/css/non-critical.css';
    nonCriticalCSS.as = 'style';
    nonCriticalCSS.onload = function() {
        this.rel = 'stylesheet';
    };
    document.head.appendChild(nonCriticalCSS);
}

// Inicializar funcionalidades adicionales cuando la página esté completamente cargada
window.addEventListener('load', function() {
    initWhatsAppButton();
    initTooltips();
    initKeyboardNavigation();
    initPerformanceOptimizations();
});

// Exportar funciones para uso global
window.CombustecUtils = {
    openWhatsApp,
    scrollToSection,
    validateForm,
    showMessage
};