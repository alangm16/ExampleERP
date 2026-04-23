axios.defaults.headers.common['token'] = global_token;

var appModalRegistro = new Vue(
{
    el: '#vue-modal-registro',
    data:
    {
        contrasenaCoincide: true,
        registro: {}
    },

    mounted: async function()
    {
        let th = this;
        await this.formularioRegistro();
    },

    methods:
    {
        formularioRegistro: async function()
        {
            const btnSesion = document.querySelector("#btnSesion");
            const btnSesionMobile = document.querySelector("#btnSesionMobile");
            const btncerrar = document.querySelector("#btncerrar");
            const btncerrar2 = document.querySelector("#btncerrar2");
            const btncerrar3 = document.querySelector("#btncerrar3");
            const btncerrar4 = document.querySelector("#btncerrar4");
            const modal = document.querySelector("#modal");
            const modal2 = document.querySelector("#modal2");
            const modal3 = document.querySelector("#modal3");
            const modal4 = document.querySelector("#modal4");

            if(btnSesion && modal)
            {
                btnSesion.addEventListener("click", (e) =>
                {
                    e.preventDefault();
                    modal.showModal();
                    setTimeout(() => {
                        this.configurarTogglePassword();
                    }, 100);
                });
            }

            if(btnSesionMobile && modal3)
            {
                btnSesionMobile.addEventListener("click", (e) =>
                {
                    e.preventDefault();
                    modal3.showModal();
                    document.body.style.overflow = 'hidden';
                    document.body.style.overflowX = 'hidden';
                    document.body.classList.add('modal-open-mobile');
                    setTimeout(() => {
                        this.configurarTogglePassword();
                    }, 100);
                });
            }

            if(btncerrar && modal)
            {
                btncerrar.addEventListener("click", () =>
                {
                    modal.close();
                });
            }

            if(btncerrar2 && modal2)
            {
                btncerrar2.addEventListener("click", () =>
                {
                    modal2.close();
                });
            }

            if(btncerrar3 && modal3)
            {
                btncerrar3.addEventListener("click", () =>
                {
                    modal3.close();
                    document.body.style.overflow = '';
                    document.body.style.overflowX = '';
                    document.body.classList.remove('modal-open-mobile');
                });
            }

            if(btncerrar4 && modal4)
            {
                btncerrar4.addEventListener("click", () =>
                {
                    modal4.close();
                    document.body.style.overflow = '';
                    document.body.style.overflowX = '';
                    document.body.classList.remove('modal-open-mobile');
                });
            }

            if(modal3)
            {
                modal3.addEventListener("close", () =>
                {
                    document.body.style.overflow = '';
                    document.body.style.overflowX = '';
                    document.body.classList.remove('modal-open-mobile');
                });
            }

            if(modal4)
            {
                modal4.addEventListener("close", () =>
                {
                    document.body.style.overflow = '';
                    document.body.style.overflowX = '';
                    document.body.classList.remove('modal-open-mobile');
                });
            }

            this.configurarTogglePassword();
        },

        configurarTogglePassword: function()
        {
            const togglePassword = document.getElementById("togglePassword");
            const togglePasswordMobile = document.getElementById("togglePassword_mobile");
            const passwordInput = document.getElementById("pass");
            const passwordInputMobile = document.getElementById("pass_mobile");

            if(togglePassword && passwordInput && !togglePassword.hasAttribute('data-listener'))
            {
                togglePassword.setAttribute('data-listener', 'true');
                togglePassword.addEventListener("click", (e) =>
                {
                    e.preventDefault();
                    e.stopPropagation();
                    if(passwordInput.type === "password")
                    {
                        passwordInput.type = "text";
                        togglePassword.classList.remove("fa-eye");
                        togglePassword.classList.add("fa-eye-slash");
                    }
                    else
                    {
                        passwordInput.type = "password";
                        togglePassword.classList.remove("fa-eye-slash");
                        togglePassword.classList.add("fa-eye");
                    }
                });
            }

            if(togglePasswordMobile && passwordInputMobile && !togglePasswordMobile.hasAttribute('data-listener'))
            {
                togglePasswordMobile.setAttribute('data-listener', 'true');
                
                const toggleFunction = (e) =>
                {
                    e.preventDefault();
                    e.stopPropagation();
                    if(passwordInputMobile.type === "password")
                    {
                        passwordInputMobile.type = "text";
                        togglePasswordMobile.classList.remove("fa-eye");
                        togglePasswordMobile.classList.add("fa-eye-slash");
                    }
                    else
                    {
                        passwordInputMobile.type = "password";
                        togglePasswordMobile.classList.remove("fa-eye-slash");
                        togglePasswordMobile.classList.add("fa-eye");
                    }
                };

                togglePasswordMobile.addEventListener("click", toggleFunction);
                togglePasswordMobile.addEventListener("touchstart", toggleFunction, { passive: false });
            }
        },
        validarContraseña: async function()
        {
            this.contrasenaCoincide = this.registro.CONTRASENA === this.registro.CONTRASENA_CONFIRMA;
        },

        agregarUsuario: async function()
        {
            const response = await axios.post(`${global_apiserver}/public/elearning/nuevo_usuario/`, this.registro);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: response.data.title,
                    html: response.data.message
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message
                });
            }
            const modal2 = document.querySelector("#modal2");
            const modal4 = document.querySelector("#modal4");
            if(modal2) modal2.close();
            if(modal4) modal4.close();
        },
    }
});
