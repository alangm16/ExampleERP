axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        message: "",
        conversacion: [
            {
                "tipo": "entrada",
                "usuario": "Kubotix",
                "tiempo": "hace 2 días",
                "mensaje": "Hola, bienvenido. Soy el Chatbot de Kubotix, ¿en qué te puedo ayudar el día de hoy?"
            },
            {
                "tipo": "salida",
                "usuario": "Hipólito (Tú)",
                "tiempo": "hace 2 días",
                "mensaje": "Estoy buscando sabes cuales fueron mis ventas totales del mes pasado."
            },
            {
                "tipo": "entrada",
                "usuario": "Kubotix",
                "tiempo": "hace 2 días",
                "mensaje": "Tus ventas totales fueron de $250,000 pesos mexicanos antes de impuestos."
            },
            {
                "tipo": "salida",
                "usuario": "Hipólito (Tú)",
                "tiempo": "hace 2 días",
                "mensaje": "Y mis ventas después de impuestos?"
            },
            {
                "tipo": "entrada",
                "usuario": "Kubotix",
                "tiempo": "hace 2 días",
                "mensaje": "Tus ventas totales fueron de $238,333.33 pesos mexicanos después de impuestos."
            },
        ],
        typingSpeed: 50, // Intervalo de tiempo entre letras (en milisegundos)
        typingDelay: 500 // Tiempo de espera antes de iniciar la escritura (en milisegundos)
    },
    mounted: function(){
        // $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link bg-secondary bg-gradient"><span class="menu-text">Proveedores</span><i class="menu-arrow"></i></a></li>');
        // $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Órdenes de compra</span><i class="menu-arrow"></i></a></li>');
        // $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Historial de compras</span><i class="menu-arrow"></i></a></li>');

        this.scrollToEnd();
        this.addMessage('Hola, bienvenido. Soy el Chatbot de Kubotix, ¿en qué te puedo ayudar el día de hoy?');
        
    },
    methods: {
        scrollToEnd() {
            // Espera un pequeño tiempo antes de hacer scroll para permitir que la página se cargue completamente
            setTimeout(() => {
              window.scrollTo({
                top: document.body.scrollHeight,
                behavior: 'smooth' // Desplazamiento suave
              });
            }, 10); // Espera 100 milisegundos antes de hacer scroll
        },
        addMessage(message) {
            let mensaje_entrada =  {
                "tipo": "entrada",
                "usuario": "Kubotix",
                "tiempo": "Ahora",
                "mensaje": ""
            };
            this.conversacion.push(mensaje_entrada);
            setTimeout(() => this.simulateTyping(message), this.typingDelay);
        },
        simulateTyping(message) {
            let tempMessage = '';
            for (let i = 0; i < message.length; i++) {
                setTimeout(() => {
                    tempMessage += message.charAt(i);
                    this.conversacion[this.conversacion.length-1].mensaje = tempMessage;
                }, i * this.typingSpeed);
            }
        }
    },
});