axios.defaults.headers.common['token'] = global_token;

new Vue({
  el: '#suscripcion_exitosa',
  data() {
    return {
      subscriptionData: {
        plan: '',
        duration: '',
        description: '',
        price: '',
        startDate: '',
        endDate: '',
        email: '',
        metodoPago: 'Mercado Pago'
      },
      isLoading: true,
      error: null,
      emailSent: false
    }
  },
  mounted() {
    this.loadSubscriptionData();
  },
  methods: {
    async loadSubscriptionData() {
        try {
            const urlParams = new URLSearchParams(window.location.search);
            const subscriptionId = urlParams.get('subscription_id');
            
            if (!subscriptionId) {
                this.error = 'No se encontró ID de suscripción';
                this.isLoading = false;
                return;
            }

            const response = await axios.get(`${global_apiserver}/public/libros/suscripcion_detalle/?subscription_id=${subscriptionId}`);
            
            if (response.data.response === 'success' && response.data.data) {
                const data = response.data.data;
                // Construir dirección completa
                const direccion = `${data.CALLE || ''} ${data.NUMERO_EXTERIOR || ''}${data.NUMERO_INTERIOR ? ' Int. ' + data.NUMERO_INTERIOR : ''}, ${data.COLONIA || ''}, ${data.MUNICIPIO || ''}, ${data.CIUDAD || ''}, ${data.ESTADO || ''}, C.P. ${data.CODIGO_POSTAL || ''}, ${data.PAIS || ''}`.trim();

                this.subscriptionData = {
                    plan: data.NOMBRE_PLAN || '',
                    duration: `${data.DURACION_MESES || 0} mes${data.DURACION_MESES > 1 ? 'es' : ''}`,
                    description: data.DESCRIPCION_PLAN || '',
                    price: `$${parseFloat(data.PRECIO_PLAN || 0).toFixed(2)} MXN`,
                    startDate: this.formatDate(data.INICIO_SUSCRIPCION),
                    endDate: this.formatDate(data.FINAL_SUSCRIPCION),
                    email: data.EMAIL || '',
                    metodoPago: 'Mercado Pago',
                    direccion: direccion
                };
              await this.sendConfirmationEmail();
            } else {
                this.error = 'No se pudieron cargar los datos de la suscripción';
            }
        } catch (error) {
            console.error('Error al cargar datos de suscripción:', error);
            this.error = 'Error al cargar los datos de la suscripción';
        } finally {
            this.isLoading = false;
        }
    },

      async sendConfirmationEmail() {
          if (this.emailSent) return; // Evitar envíos duplicados
          
          try {
              const urlParams = new URLSearchParams(window.location.search);
              const subscriptionId = urlParams.get('subscription_id');
              
              if (!subscriptionId) return;
          } catch (error) {
              console.error('Error al enviar correo de confirmación:', error);
          }
      },
  
    formatDate(dateString) {
      if (!dateString) return '';
      
      // Crear la fecha directamente sin conversión de zona horaria
      const [year, month, day] = dateString.split('-');
      const date = new Date(year, month - 1, day);
      
      const dayFormatted = String(date.getDate()).padStart(2, '0');
      const monthFormatted = date.toLocaleString('es-ES', { month: 'short' });
      const yearFormatted = date.getFullYear();
      
      return `${dayFormatted} ${monthFormatted} ${yearFormatted}`;
    },

    goToHome() {
      window.location.href = './inicio';
    }
  }
});