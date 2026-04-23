axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-registro-maurten',
    data:
    {
        nombre: '',
        apellidos: '',
        correo: '',
        celular: '',
        estado: '',
        razon: '',
        estadosMexico: [
            "Aguascalientes", "Baja California", "Baja California Sur", "Campeche",
            "Chiapas", "Chihuahua", "Ciudad de México", "Coahuila", "Colima",
            "Durango", "Estado de México", "Guanajuato", "Guerrero", "Hidalgo",
            "Jalisco", "Michoacán", "Morelos", "Nayarit", "Nuevo León", "Oaxaca",
            "Puebla", "Querétaro", "Quintana Roo", "San Luis Potosí", "Sinaloa",
            "Sonora", "Tabasco", "Tamaulipas", "Tlaxcala", "Veracruz", "Yucatán",
            "Zacatecas"
        ],
        razones: ["Publicidad en redes sociales", "Recomendación Compañeros/amigos",
            "Publicidad en competencias deportivas", "Artículos de opinión", "ASDEPORTE", "Influencers", "Otro"
        ]
    },

    mounted: async function() {},

    methods:
    {
        nuevo_prospecto: async function()
        {
            const prospecto = {
                ID_EXTERNO: "N/A",
                NOMBRE: this.nombre + " " + this.apellidos,
                RAZON_SOCIAL: "N/A",
                DIRECCION: "N/A",
                EMAIL: this.correo,
                TELEFONO_1: this.celular,
                RFC: "N/A",
                COMENTARIO: "ESTADO: " + this.estado + ", " + " ¿Cómo te enteraste?: " + this.razon,
            };
            const usuario = {
                CLIENTE_NUEVO: prospecto,
                DOCUMENTO: "N/A"
            };
            let response = await axios.post(`${global_apiserver}/public/nodum/solicitar_acceso_user/`, usuario);
            if(response.data.response === 'success')
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Solicitud enviada!',
                    text: "¡Gracias por tu interés! Tu solicitud ha sido enviada correctamente.",
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar',
                }).then(() =>
                {
                    window.location.reload();
                });
                this.nombre = '';
                this.apellidos = '';
                this.correo = '';
                this.celular = '';
                this.estado = '';
                this.razon = '';
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title || 'Error',
                    html: response.data.message || 'Ocurrió un error'
                });
            }
        }
    }
});
