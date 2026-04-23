document.addEventListener('DOMContentLoaded', function() {
    // Función para obtener los enlaces del menú principal, sticky header y mobile menu
    function getNavLinks() {
        return document.querySelectorAll('.main-menu .navigation li a, .sticky-header .navigation li a, .mobile-menu .navigation li a');
    }

    // Selecciona los enlaces disponibles
    let navLinks = getNavLinks();

    if (navLinks.length === 0) {
        console.error('No se encontraron enlaces de navegación.');
        return;
    }

    // Función para establecer la sección actual como "activa"
    function setCurrentSection() {
        const currentPath = window.location.pathname.split('/').pop() || 'inicio'; // Si está vacío, asumir que es 'inicio'

        navLinks.forEach((link) => {
            const href = link.getAttribute('href');

            // Verificar si el atributo href existe antes de usar .split()
            if (href) {
                const linkPath = href.split('/').pop();

                // Elimina la clase 'current' de todos los elementos
                link.parentElement.classList.remove('current');

                // Si la URL coincide, agrega la clase 'current'
                if (linkPath === currentPath) {
                    link.parentElement.classList.add('current');
                }

                // Condiciones adicionales para marcar "Reglas" como activo
                if (
                    ['condiciones', 'avisos-privacidad', 'invitados', 'reglas-casa'].includes(currentPath) &&
                    linkPath === 'reglas-casa'
                ) {
                    link.parentElement.classList.add('current');
                }

                // Verificar si la página actual es una subpágina de "Servicios" (por ejemplo, Membership)
                if (currentPath === 'membership' && linkPath === 'services') {
                    link.parentElement.classList.add('current'); // Marcar "Servicios" como activo cuando estemos en "Membership"
                }
            } else {
                console.warn('El enlace no tiene un atributo href:', link);
            }
        });
    }

    // Llamada inicial
    setCurrentSection();

    // Escucha cuando el usuario navega hacia atrás o adelante en el historial
    window.addEventListener('popstate', setCurrentSection);

    // Escucha el evento de scroll para el sticky header
    window.addEventListener('scroll', function() {
        navLinks = getNavLinks(); // Vuelve a obtener los enlaces, incluyendo los del sticky header y mobile menu
        setCurrentSection();
    });
});
