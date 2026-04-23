axios.defaults.headers.common['token'] = global_token; // for all requests

var appContent = new Vue(
{
    el: '#vue-content',
    data:
    {
        nombre: '',
        apellidos: '',
        usuario: '',
        email: '',
        telefono: '',
        password: '',
    },
    mounted: function() {
        console.log('Vue mounted');
    },
    methods:{

        validar_campos: async function()
        {
            if(this.nombre === '' || this.apellidos === '' || this.email === '' || this.telefono === '' || this.password === '')
            {
                global_crear_swalfire_sin_accion("Error", "Todos los campos son obligatorios", "warning", "Ok");
                return false;
            }

            if (this.password.length < 8 || !/[A-Za-z]/.test(this.password) || !/[0-9]/.test(this.password)) 
            {
                global_crear_swalfire_sin_accion("Error", "La contraseña debe tener al menos 8 caracteres, una letra y un número", "error", "Ok");
                return false;
            }
            return true;
        },
        guardar_usuario: async function()
        {

            if(!await this.validar_campos())
                return;
            
            let data = {
                "nombre": this.nombre,
                "apellidos": this.apellidos,
                "email": this.email,
                "telefono": this.telefono,
                "password": this.password,
            };

            let response = await axios.post(global_apiserver + '/public/nodum/register/usuarios/publicos/', data);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
            if(response.data.response === 'success')
            {
                setTimeout(() => {
                    //cerrar swalfire
                    swal.close();
                    window.location.href = './login';
                }, 2000);

            }
        }

    }
});