axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-password',
    data: {
      email: '',
      link: '',
      pago: ''
    },
    mounted() {

        const params = new URLSearchParams(window.location.search);
        this.pago = params.get('pago');
        
        console.log("Vue header se cargó correctamente");

        
    },
    methods: {
       async sendEmail() {

        // Construcción del objeto url que nos permitira redirigir a las nuevas paginas según las respuestas
        let urlObj = new URL(window.location.toString());

        let pathname = urlObj.pathname;

        let newPathname = pathname.replace("/recuperar-password", `/nuevo-cliente`);

        urlObj.searchParams.delete('email');

        urlObj.searchParams.set('pago', this.pago);

        urlObj.pathname = newPathname;

        this.link = urlObj.toString();
            

        // Validación de usuario existente
        const urlValidaEmail = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.email}`;

        const responseValidar = await axios.get(urlValidaEmail);

        console.log(responseValidar);

        if(responseValidar.data.response==="error"){

            Swal.fire({
                allowOutsideClick:false,
                title: "Correo no registrado",
                text: 'Si desea continuar necesita registrarse',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Registrarme",
                confirmButtonColor: "#22655E",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C55751",
            }).then(() => {
                window.location.href = this.link;
            }); 

            return;
        }


        // Elaboración del link de recuperación
        const urlUserData = `${global_apiserver}/public/golfhub/usuario/?email=${this.email}`;

        const responseUserData = await axios.get(urlUserData);

        pathname = urlObj.pathname;

        newPathname = pathname.replace("/nuevo-cliente", `/registrar-password`); // recuperar-password?email=...&id=...&pago=

        urlObj.pathname = newPathname;

        this.link = urlObj.toString()

        console.log(this.link);

        const urlRecupera = `${global_apiserver}/public/golfhub/recuperarpass/?email=${this.email}
        &template=${6613166}&link=${this.link}&titulo=${'Vista al Bosque'}&tipo=recupera&id=${responseUserData.data.data.ID}&einstancia=contacto@vistaalbosque.com`;

        const responseRecupera = await axios.get(urlRecupera);

        console.log("Respuesta a recuperar golfhub");
        console.log(responseRecupera);

        

        if(responseRecupera.data.response==="success"){

            // await Swal.fire({
            //     // title: 'Email enviado', 
            //     // text: 'Se ha enviado un email a tu correo electrónico'
            //     title:'<strong style="color: #CCDED8">Email enviado</strong>',
            //     html: '<p style=" color: #FAF5E4; margin: 1em;">Se ha enviado un email a tu correo electrónico</p>',
            //     icon: 'success', 
            //     showConfirmButton: false,
            //     // toast: true,
            //     position: 'center',
            //     timer: 3000,
            //     customClass: { 
            //         popup: 'swal2-custom-popup',
            //         title: 'swal2-custom-title',
            //         htmlContainer: 'swal2-custom-text',
            //         confirmButton: 'swal2-custom-button',
            //     },
            // })
            // .then(() => {
            //     // window.location.href = './login';
            // });

            await Swal.fire({
                allowOutsideClick:false,
                title: "Email enviado",
                text: 'Se ha enviado un email a tu correo electrónico',
                icon: "success",
                confirmButtonText: "Ok",
                confirmButtonColor: "#22655E",
            });
            
                pathname = urlObj.pathname;

                newPathname = pathname.replace("/registrar-password", `/login`); // recuperar-password?email=...&id=...&pago=

                urlObj.searchParams.delete('pago');

                urlObj.searchParams.set('id', this.pago);

                urlObj.pathname = newPathname;

                this.link = urlObj.toString();

                console.log(this.link);

                window.location.href = this.link;


        } else {

            // Swal.fire({
            //     title: '<strong style="color: #CCDED8" >Error</strong>',
            //     html: '<p style=" color: #FAF5E4; margin: 1em;" >No se pudo enviar el email. Por favor, verifica tu correo electrónico y vuelve a intentarlo.</p>',
            //     icon: 'error',
            //     showConfirmButton: false,
            //     toast: true,
            //     position: 'center',
            //     timer: 5000,
            //     customClass: {
            //         popup: 'swal2-custom-popup golfhub_poppu',
            //         title: 'swal2-custom-title',
            //         htmlContainer: 'swal2-custom-text',
            //         confirmButton: 'swal2-custom-button',
            //     },
            //     background: '#014B46',
            // });

            
            Swal.fire({
                allowOutsideClick:false,
                title: "Correo no registrado",
                text: 'Si desea continuar necesita registrarse',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Registrarme",
                confirmButtonColor: "#22655E",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C55751",
            })

        }


       }
    }
});

document.getElementById('form').addEventListener('submit', ev => ev.preventDefault());