axios.defaults.headers.common['token'] = global_token;

var appDistribuidores = new Vue(
{
    el: '#distribuidoresFiltro',
    data:
    {
        selectedEstado: 'Todos',
        estados: ['Aguascalientes', 'Baja California', 'Baja California Sur', 'CDMX', 'Chiapas', 'Chihuahua', 'Coahuila', 'Ciudad de México', 'Durango', 'Guanajuato', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora', 'Tabasco', 'Veracruz', 'Yucatán', 'Zacatecas'],
        cards: window.cardData,
    },
    computed:
    {
        tarjetasFiltradas()
        {
            let filteredCards = this.cards;
            
            if(this.selectedEstado !== 'Todos')
            {
                filteredCards = this.cards.filter(card => card.city === this.selectedEstado);
            }
            
            return filteredCards.sort((a, b) => a.name.localeCompare(b.name, 'es'));
        },
    },

    methods:
    {
        seleccionarEstado(estado)
        {
            this.selectedEstado = (this.selectedEstado === estado) ? '' : estado;
            this.tarjetaId = null;
        },
    },
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        message: 'Hola Vue!',
        busqueda: '',
        estados: [
            'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas',
            'Chihuahua', 'CDMX', 'Coahuila', 'Colima', 'Durango', 'Estado de México', 'Guanajuato',
            'Guerrero', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León',
            'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora',
            'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán', 'Zacatecas'
        ],
        aceptaComunicaciones: false,
        aceptaAlmacenamiento: false,
    },

    mounted: function()
    {
        this.init();
    },

    methods:
    {
        init: function()
        {
            console.log("ok VUE");
        },

        validar_email: function(email)
        {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },

        enviar_mensaje: async function(e)
        {
            e.preventDefault();
            var params = "?";
            const nombre = this.$refs.nombrecontacto.value;
            const apellidos = this.$refs.apellidocontacto.value;
            const email = this.$refs.emailcontacto.value;
            const telefono = this.$refs.telefonocontacto.value;
            const nombre_comania = this.$refs.nombrecompania.value;
            const direccion_compania = this.$refs.direccioncompania.value;
            const estado_compania = this.$refs.estadocompania.value;
            const sitioweb_compania = this.$refs.sitiowebcompania.value;
            const redes_compania = this.$refs.redescompania.value;
            if(!nombre || !apellidos || !email)
            {
                error_message = "Por favor, completa todos los campos obligatorios.";
            }
            if(!this.aceptaAlmacenamiento)
            {
                error_message = "Por favor, acepta recibir comunicaciones.";
            }
            const mensaje = `Nombre de la compañía: ${nombre_comania}<br>` + `Dirección de la compañía: ${direccion_compania}<br>` + `Estado de la compañía: ${estado_compania}<br>` + `Sitio web de la compañía: ${sitioweb_compania}<br>` + `Redes sociales de la compañía: ${redes_compania}<br>` + 'Acepeto recibir comunicaciones: ' + (this.aceptaComunicaciones ? 'Sí' : 'No') + '<br>' + 'Acepeto almacenamiento de datos: ' + (this.aceptaAlmacenamiento ? 'Sí' : 'No') + '<br>';
            params += "&nombre=" + encodeURIComponent(nombre);
            params += "&apellidos=" + encodeURIComponent(apellidos);
            params += "&celular=" + encodeURIComponent(telefono);
            params += "&correo=" + encodeURIComponent(email);
            params += "&mensaje=" + encodeURIComponent(mensaje);
            params += "&origen=" + encodeURIComponent("DISTRIBUIDORES");
            respuesta = await axios.get(global_apiserver + "/public/website/sendmail/" + params);
            if(respuesta.data.response == "ok")
            {
                Swal.fire(
                {
                    title: '¡Gracias por contactarnos!',
                    text: 'Nos pondremos en contacto lo más pronto posible',
                    icon: 'success',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        document.location.reload(true);
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: '¡Error!',
                    text: 'Ocurrió un error al enviar el mensaje',
                    icon: 'error',
                    confirmButtonText: 'Continuar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        document.location.reload(true);
                    }
                });
            }
        }
    }
});
