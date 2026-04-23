axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
var app = new Vue({
    el: '#vue-content',
    data: {
        showStickyHeader: false, // Controla la visibilidad del header fijo
    },
    mounted: function(){
        // Depurar si el elemento tableContainer existe
        if (this.$refs.tableContainer) {
            console.log("Ref tableContainer encontrado:", this.$refs.tableContainer);
        } else {
            console.error("Ref tableContainer no encontrado");
        }
    },
    methods: {
        handleScroll() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
      console.log("Scroll Top:", scrollTop); // Debug: Verifica si detecta el scroll

      this.showStickyHeader = scrollTop > 100; // Muestra el thead cuando el scroll supere 100px
          }
    },
});