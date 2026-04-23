axios.defaults.headers.common['token'] = global_token;
    
    var appContacto = new Vue({
    
        el: "#vue-services",

        data: {

        },
    
        mounted: function() {

            this.init();

            console.log("ok Vue");

        },
    
        methods:{
            
            init:function(){

                console.log("Hola Vue :)");

            },

            sendMail: function() {

                var name = document.getElementById('input-name').value;
                var surname = document.getElementById('input-surname').value;
                var email = document.getElementById('input-email').value;
                var phone = document.getElementById('input-phone').value;
                var message = document.getElementById('input-message').value;
    
                if(name === '' || surname === '' || email === '' || phone === '' || message === '') {
    
                    return Swal.fire ({
                        icon: 'error',
                        title: '¡Error!',
                        text: 'Debes llenar todos los campos.',
                    });
    
                }

                var params = "?";

                params = params + "&nombre=" + name;
                params = params + "&apellidos=" + surname;
                params = params + "&correo=" + email;
                params = params + "&celular=" + phone;
                params = params + "&mensaje=" + message;

                console.log(params);

                axios
                    .get(

                        global_apiserver + "/public/website/sendmail/" + params
                    
                    )

                    .then(response => {

                        console.table(response.data.data);
                        console.log(response);

                        document.getElementById('input-name').value = ''
                        document.getElementById('input-surname').value = ''
                        document.getElementById('input-email').value = ''
                        document.getElementById('input-phone').value = ''
                        document.getElementById('input-message').value = ''

                        if (response.data.response == 'ok'){

                            return Swal.fire ({
                                icon: 'success',
                                title: '¡Muy bien!',
                                text: 'Se ha enviado tu mensaje.',
                            });

                        } else (response.response == 'error')

                            return Swal.fire ({
                                icon: 'error',
                                title: 'No pudimos enviar tu mensaje',
                                text: 'Al parecer sucedió un error, intenta de nuevo.',
                            });

                    }).catch(function (error) {

                        console.log(error);

                    })
    
            },
        }
    });