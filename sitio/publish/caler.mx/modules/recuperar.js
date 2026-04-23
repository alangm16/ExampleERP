new Vue({
    el: '#recuperar-vue-app',
    data: {
        email: "",
        cargando: false,
        error: "",
        step: 1,
        codigo: "",
        newPassword: "",
        repeatPassword: "",
        showNewPassword: false,
        showRepeatPassword: false,
    },
    methods: {
        toggleVisiblePassword() {
            this.visible_password = !this.visible_password;
        },
        async enviarCodigo() {
            this.error = "";
            if (!this.email.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                this.error = "Por favor ingresa un correo válido.";
                return;
            }
            this.cargando = true;
            try {
                const resp = await axios.post(`${global_apiserver}/public/caler/recuperar_password/`, {
                    email: this.email
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'token': global_token
                    }
                });
                
                console.log("Respuesta del servidor:", resp.data);
                
                if (resp.data.response === "success") {
                    const result = await Swal.fire({
                        icon: "success",
                        title: "¡Código enviado!",
                        text: "Revisa tu correo para ingresar el código de verificación.",
                        confirmButtonText: "Continuar"
                    });
                    
                    if (result.isConfirmed || result.isDismissed) {
                        this.step = 2;
                    }
                } else {
                    this.error = resp.data.message || "No se pudo enviar el correo. Intenta más tarde.";
                }
            } catch (e) {
                console.error("Error completo:", e);
                if (e.response && e.response.data && e.response.data.message) {
                    this.error = e.response.data.message;
                } else {
                    this.error = "Ocurrió un error de conexión. Intenta más tarde.";
                }
            } finally {
                this.cargando = false;
            }
        },
        
        async cambiarPassword() {
            this.error = "";
            if (!this.codigo.match(/^[0-9]{6}$/)) {
                this.error = "El código debe tener 6 dígitos.";
                return;
            }
            if (!this.newPassword || this.newPassword.length < 6) {
                this.error = "La nueva contraseña debe tener al menos 6 caracteres.";
                return;
            }
            if (this.newPassword !== this.repeatPassword) {
                this.error = "Las contraseñas no coinciden.";
                return;
            }
            this.cargando = true;
            try {
                const resp = await axios.post(`${global_apiserver}/public/caler/validar_codigo_recuperar/`, {
                    email: this.email,
                    token: this.codigo,
                    password: this.newPassword
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'token': global_token
                    }
                });
                
                console.log("Respuesta cambio password:", resp.data);
                
                if (resp.data.response === "success") {
                    const result = await Swal.fire({
                        icon: "success",
                        title: "¡Contraseña actualizada!",
                        text: "Tu contraseña ha sido cambiada exitosamente.",
                        confirmButtonText: "Continuar"
                    });
                    
                    if (result.isConfirmed || result.isDismissed) {
                        this.step = 3;
                    }
                } else {
                    this.error = resp.data.message || "El código es incorrecto o ha expirado.";
                }
            } catch (e) {
                console.error("Error completo:", e);
                if (e.response && e.response.data && e.response.data.message) {
                    this.error = e.response.data.message;
                } else {
                    this.error = "Ocurrió un error al cambiar la contraseña. Intenta más tarde.";
                }
            } finally {
                this.cargando = false;
            }
        }
    }
});