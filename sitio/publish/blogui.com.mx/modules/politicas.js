axios.defaults.headers.common['token'] = global_token; // for all requests

let appConfig = new Vue({
    el: '#appConfiguracion',
    data: {
        seccionActiva: 'TyC',
    },
    mounted: async function() {
    console.log('se inició el vue');
    const urlParams = new URLSearchParams(window.location.search);
    const seccion = urlParams.get('seccion');

    if (seccion && ['TyC', 'EdC'].includes(seccion)) {
        this.seccionActiva = seccion;
        this.botonSeleccionado = seccion;
        await this.cambiarColor('#f77b7b', seccion);
    } else {
        // Valor por defecto
        this.seccionActiva = 'TyC';
        this.botonSeleccionado = 'TyC';
        await this.cambiarColor('#f77b7b', 'TyC');
    }
    },
    methods: {
        async cambiarColor(color, id) {
            // Resetear colores de todos los botones
            const botones = document.querySelectorAll('.tc-tab');
            botones.forEach(boton => {
                boton.style.backgroundColor = ''; // Quita el color sin hacer transparente
                boton.style.color = '';           // Restablece el color del texto
            });
        
            // Colorear el botón seleccionado
            const enlace = document.getElementById(id);
            if (enlace) {
                enlace.style.backgroundColor = color;
                enlace.style.color = "#ffffff";
            }
        
            // Actualizar el botón activo
            this.botonSeleccionado = id;
        },
        Configuracion() {
            window.location.href = 'configuracion';
        },

        adjustContainerSize() {
            const containers = document.querySelectorAll('.tc-container');
            const screenWidth = window.innerWidth;
            
            containers.forEach(container => {
                // Calculate width based on screen size
                // Ensure there's always a 20px margin on each side
                const newWidth = screenWidth - 40; // 20px on each side
                
                // Apply maximum width if needed to prevent extremely wide containers
                const maxWidth = 1200; // You can adjust this value
                const finalWidth = Math.min(newWidth, maxWidth);
                
                container.style.width = `${finalWidth}px`;
                container.style.maxWidth = '100%';
                container.style.marginLeft = 'auto';
                container.style.marginRight = 'auto';
            });
        },

        beforeDestroy() {
            window.removeEventListener('resize', this.adjustContainerSize);
        }
        
    }
});