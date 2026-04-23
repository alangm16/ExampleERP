axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        // Datos de búsqueda
        termino_busqueda: '',
        filtro_actual: 'todas', // 'todas', 'futuras', 'pasadas'
        
        // Resultados
        reservaciones: [],
        mostrar_resultados: false,
        total_resultados: 0,
        
        // Estado de carga
        cargando: false,
        reserva_detalle: null,
    },
    mounted: function(){
        // Inicialización cuando se carga la vista
        console.log('Vista de búsqueda de reservaciones cargada');
        
        // Enfocar el campo de búsqueda
        this.$nextTick(function() {
            const inputBusqueda = document.querySelector('input[placeholder*="Folio"]');
            if (inputBusqueda) {
                inputBusqueda.focus();
            }
        });
    },
    methods: {
        /**
         * Buscar reservaciones según el término ingresado
         */
        buscarReservaciones: async function() {
            // Validación frontend
            if (!this.termino_busqueda || this.termino_busqueda.trim().length < 2) {
                this.mostrar_resultados = false;
                this.reservaciones = [];
                this.total_resultados = 0;
                alert('Por favor ingresa al menos 2 caracteres para buscar por folio o nombre del cliente.');
                return;
            }
            this.cargando = true;
            this.mostrar_resultados = false;
            this.reservaciones = [];
            this.total_resultados = 0;
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/golfhub/buscar_recepcion/', {
                    params: {
                        termino: this.termino_busqueda,
                        tipo_filtro: this.filtro_actual
                    }
                });
                if (response.data.response === 'success') {
                    this.reservaciones = response.data.data;
                    this.total_resultados = response.data.total;
                    this.mostrar_resultados = true;
                } else {
                    this.mostrar_resultados = false;
                    this.reservaciones = [];
                    this.total_resultados = 0;
                    alert(response.data.message || 'Ocurrió un error en la búsqueda.');
                }
            } catch (error) {
                this.mostrar_resultados = false;
                this.reservaciones = [];
                this.total_resultados = 0;
                alert('Error de conexión o del servidor.');
            }
            this.cargando = false;
        },
        
        /**
         * Cambiar el filtro de tipo de reservación
         */
        cambiarFiltro: function(nuevoFiltro) {
            this.filtro_actual = nuevoFiltro;
            console.log('Filtro cambiado a:', nuevoFiltro);
            
            // Si ya hay resultados, aplicar el filtro
            if (this.mostrar_resultados && this.termino_busqueda) {
                this.buscarReservaciones();
            }
        },
        
        /**
         * Limpiar la búsqueda y resultados
         */
        limpiarBusqueda: function() {
            this.termino_busqueda = '';
            this.reservaciones = [];
            this.mostrar_resultados = false;
            this.total_resultados = 0;
            
            // Enfocar el campo de búsqueda
            this.$nextTick(function() {
                const inputBusqueda = document.querySelector('input[placeholder*="Folio"]');
                if (inputBusqueda) {
                    inputBusqueda.focus();
                }
            });
        },
        
        /**
         * Ver detalles de una reservación específica
         */
        verDetalles: function(idReserva) {
            // Buscar la reservación seleccionada en el array
            const reserva = this.reservaciones.find(r => r.ID == idReserva);
            if (reserva) {
                this.reserva_detalle = reserva;
                // Mostrar el modal
                $('#modal-detalles-reserva').modal('show');
            }
        },
        parsearBahias: function(bahiasJson) {
            if (!bahiasJson) return [];
            
            try {
                // Si ya es un array, retornarlo directamente
                if (Array.isArray(bahiasJson)) {
                    return bahiasJson;
                }
                
                // Si es string JSON, parsearlo
                if (typeof bahiasJson === 'string') {
                    const parsed = JSON.parse(bahiasJson);
                    return Array.isArray(parsed) ? parsed : [];
                }
                
                return [];
            } catch (error) {
                console.error('Error al parsear bahías:', error);
                return [];
            }
        },
        /**
         * Realizar check-in de una reservación
         */
        realizarCheckin: function(idReserva) {
            // TODO: Implementar lógica de check-in
            console.log('Realizar check-in de reservación:', idReserva);
            
            // Navegación temporal
            window.location.href = `./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva=${idReserva}`;
        },
        
        /**
         * Formatear fecha para mostrar
         */
        formatearFecha: function(fecha) {
            // TODO: Implementar formateo de fecha
            if (!fecha) return '';
            
            try {
                // Crear la fecha especificando que es UTC para evitar problemas de zona horaria
                const fechaObj = new Date(fecha + 'T00:00:00.000Z');
                
                // Verificar que la fecha sea válida
                if (isNaN(fechaObj.getTime())) {
                    console.error('Fecha inválida:', fecha);
                    return fecha;
                }
                
                // Arrays para los nombres en español (con capitalización correcta)
                const diasSemana = [
                    'Domingo', 'Lunes', 'Martes', 'Miércoles', 
                    'Jueves', 'Viernes', 'Sábado'
                ];
                
                const meses = [
                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ];
                
                // Obtener los componentes de la fecha usando UTC
                const diaSemana = diasSemana[fechaObj.getUTCDay()];
                const dia = fechaObj.getUTCDate();
                const mes = meses[fechaObj.getUTCMonth()];
                const anio = fechaObj.getUTCFullYear();
                
                // Formatear: "Viernes 15 de Agosto, 2025"
                return `${diaSemana} ${dia} de ${mes}, ${anio}`;
                
            } catch (error) {
                console.error('Error al formatear fecha:', error, 'Fecha original:', fecha);
                return fecha;
            }
        },
        
        /**
         * Obtener clase CSS para el estado de la reservación
         */
        getEstadoClass: function(status) {
            const clases = {
                'reservada': 'badge-success',
                'pagada': 'badge-success',
                'checkin': 'badge-info',
                'finalizada': 'badge-secondary',
                'cancelada': 'badge-danger',
                'no-show': 'badge-dark',
                'no-procesada': 'badge-danger',
                'no procesada': 'badge-danger',
                'pago rechazado': 'badge-danger',
            };
            
            return clases[status] || 'badge-light';
        },
        
        /**
         * Obtener texto descriptivo del estado
         */
        getEstadoTexto: function(status) {
            const textos = {
                'reservada': 'Reservada',
                'pagada': 'Pagada',
                'checkin': 'Check-in',
                'finalizada': 'Finalizada',
                'cancelada': 'Cancelada',
                'no-show': 'No Show'
            };
            
            return textos[status] || status;
        },
        
        formatearMoneda: function(valor) {
            if (isNaN(valor)) return valor;
            return Number(valor).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        
        descargarCSV: function() {
            if (!this.reservaciones || this.reservaciones.length === 0) {
                alert('No hay datos para exportar.');
                return;
            }
            // Encabezados legibles
            const headers = [
                'Folio', 'Cliente', 'Email', 'WhatsApp', 'Fecha', 'Hora Entrada', 'Hora Salida', 'Zona', 'Estado', 'Total'
            ];
            const rows = this.reservaciones.map(r => [
                r.ID,
                r.NOMBRE,
                r.EMAIL,
                r.WHATSAPP,
                r.FECHA,
                r.HORA_ENTRADA,
                r.HORA_SALIDA,
                r.ZONA,
                this.getEstadoTexto(r.STATUS),
                this.formatearMoneda(r.TOTAL)
            ]);
            let csvContent = '';
            csvContent += headers.join(',') + '\n';
            rows.forEach(row => {
                csvContent += row.map(val => '"' + String(val).replace(/"/g, '""') + '"').join(',') + '\n';
            });
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.setAttribute('download', 'reservaciones.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
}); 