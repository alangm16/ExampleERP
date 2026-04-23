var appFaq = new Vue({
    el: '#appFaq',
    data: {
        faqs: []
    },
    mounted: function () {
        this.obtenerFaqs();
    },
    methods: {
  async obtenerFaqs() {
    try {
      let response = await axios.get(`${global_apiserver}/public/blogui/obtener_faqs`);
      if (response.data && response.data.response === 'success') {
        // Mapeo para incluir el estado de apertura
        this.faqs = response.data.data.map(faq => ({
          ...faq,
          abierto: false
        }));
      } else {
        this.faqs = [];
        console.error("Error al obtener FAQs:", response.data.message);
      }
    } catch (err) {
      console.error("Error de conexión:", err);
      this.faqs = [];
    }
  },
  toggle(index) {
    this.faqs[index].abierto = !this.faqs[index].abierto;
  },
  volver() {
    window.location.href = 'configuracion';
  }
}
    
});
