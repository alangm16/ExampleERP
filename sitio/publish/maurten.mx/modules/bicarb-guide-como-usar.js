let app = new Vue({
    el: '#bicarb-guide-como-usar',
    data: {
        contenido: false
    },
    methods: {
        mostrar_contenido: function() {
            this.contenido = !this.contenido;
        },
        redireccionar: function() {
            window.location.href = ref_rel + 'bicarb-guide-compra-grupal';
        }
        
    }
});