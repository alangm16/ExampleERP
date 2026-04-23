axios.defaults.headers.common['token'] = global_token; // for all requests  

let login = new Vue({
    el: '#vue-app-login',
    data: {
        auth: {
            email: '',
            password: '',
            passwordToken: ''
        },
        input_errors: {
            email: '',
            password: '',
            passwordToken: ''
        },
        state:{
            login: 0,
            reset: 1,
            forgot: 2,
            passwordToken: 3
        }
        ,
        currentState: 0,
        sessionCheck: false,
        visible_password: false,
        visible_modal: false,
        current_intent_token : 0,
    },
    watch:{
        "auth.password": function(newValue){
            if(!newValue.match(/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/)){
                this.input_errors.password = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número";

            }else{
                this.input_errors.password = "";
            }
            
        },
        "auth.email": function(newValue){
            if(!newValue.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/)){
                this.input_errors.email = "El correo electrónico no es válido";
            }else{
                this.input_errors.email = "";
            }

        },
        auth:{
            deep: true,
            handler: function(){return;}
        },
        currentState: function(newValue){
            let texto = 'Iniciar sesión';
            
            if(newValue === this.state.reset){
                texto = 'Reestablecer contraseña';
            }
            if(newValue === this.state.forgot){
                texto = 'Enviar email';
            }
            if(newValue === this.state.login){
                texto = 'Iniciar Sesión';
            }
            if(newValue === this.state.passwordToken){
                texto = 'Enviar código';
            }
            document.querySelector('button').textContent = texto;
        }
    }
    
    ,
    mounted: async function() {
        document.querySelector('title').textContent = 'Blogui | login';
        this.cargarLoader();
        this.client = google.accounts.oauth2.initCodeClient({
            client_id: "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com",
            scope: "openid email profile",
            ux_mode: "popup",
            redirect_uri: "postmessage",  // Usar postmessage en lugar de una URL
            callback: this.handlerGoogle
        });
        this.cargarLoader();
    },
    beforeDestroy: function() {
        this.cargarUnloader
    },
    methods:{
        login: function(e){
            try{
                e.preventDefault();
                if(this.currentState == this.state.forgot){
                    this.validarInputs( () => {
                        this.recuperaPassword();
                    });
                }
                if(this.currentState==this.state.login) {
                    this.validarInputs( () => {
                        this.email();
                        
                        
                    });
                }   
                if(this.currentState==this.state.passwordToken) {
                    if(this.visible_modal){
                        this.current_intent_token++;
                        this.verifyIntents(
                            ()=>{
                                this.validarInputs( () => {
                                    this.checkToken();
                                });
                            }
                        )
                    }else{
                        this.validarInputs( () => {
                            this.passwordToken();
                            this.current_intent_token = 0;
                        });
                    }
                }   
                
            }
            catch(err){
                console.log(err);
            }
            
            
        },

        recuperaPassword:  async function(){
                let link = window.location.toString().replace("#","")+"/reset?";
            
                const urlValidaEmail = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.auth.email}`;
                const urlRecupera = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.auth.email}
                &template=${6518999}&link=${link}&titulo=${'Blogui'}&tipo=recupera`;
                
                const responseValidar = await axios.get(urlValidaEmail);
                if(responseValidar.data.response==="error"){
                    this.input_errors.email = "El correo electrónico no está registrado";
                    return;
                }

                const responseRecupera = await axios.get(urlRecupera);
                if(responseRecupera.data.response==="success"){
                    await Swal.fire({
                        // title: 'Email enviado', 
                        // text: 'Se ha enviado un email a tu correo electrónico'
                        title:'<strong>Email enviado</strong>',
                        html: '<p>Se ha enviado un email a tu correo electrónico</p>',
                        icon: 'success', 
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: { 
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D', // Fondo para éxito
                        color: '#ffffff' // Texto blanco
                    })
                    .then(() => {
                        window.location.href = './login';
                    });

                }else{
                    this.input_errors.email = "Error al enviar el email";
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p>No se pudo enviar el email. Por favor, verifica tu correo electrónico y vuelve a intentarlo.</p>',
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            },

        changeStatus: function(state){
            // cambiar el estado de la vista
            if(this.currentState == state){
                return;
            }

            this.currentState = state;
            this.clearInputs();
            
        },

        validarInputs: function(callback){
                // Solo se valida el email en el caso de que se haya seleccionado el estado de recuperar contraseña
                if(this.currentState===this.state.forgot){
                    if(this.auth.email){
                        callback();
                        return;
                    }
                }
                if(this.currentState===this.state.passwordToken){
                    let auth = false;
                    if(this.visible_modal){
                        auth = this.auth.email != "" && this.auth.passwordToken != "";
                    }else{
                        auth = this.auth.email != "";
                    }
                    if(auth){
                        callback();
                        return;
                    }
                }
                // En el caso de que se haya seleccionado el estado de login, se validan ambos campos
                if(this.auth.email && this.auth.password){
                    callback();
                    return;
                }
                if(this.auth.email==''){
                    this.input_errors.email = "El campo correo electrónico es obligatorio";
                } 
                if(this.auth.password==''){
                    this.input_errors.password = "El campo password es obligatorio";
                }
                if(this.auth.passwordToken==''){
                    this.input_errors.password = "El campo codigo es obligatorio";

                }
        },

        email:  async function() {

            let responseValidar = await axios.get(`${global_apiserver}/public/blogui/usuario_bloqueado/?email=${this.auth.email}`);
            
            if (responseValidar.data && responseValidar.data.data && responseValidar.data.data[0]==1)
            {
                var errorMessage = document.createElement("p");
                var errorMessageText = 'Usuario bloqueado favor de contactar con el administrador';
                var errorContainer = document.getElementById("error-container");
                if (errorContainer) {
                    var existingErrorMessage = Array.from(errorContainer.getElementsByTagName("p")).find(p => p.textContent === errorMessageText);
        
                    if (!existingErrorMessage) {
                        //var errorMessage = document.createElement("p");
                        errorMessage.textContent = errorMessageText;
                        errorContainer.appendChild(errorMessage);
                    }
                    
                } else {
                    console.error("No se encontró el contenedor de errores.");
                    document.body.appendChild(errorMessage);
                    
                }
                return responseValidar.data.data[0];
            }else{
                console.log('soy falso');
                console.log(responseValidar.data.data);
                return document.querySelector('#form').submit();
            }
            
            // Lógica adicional aquí
        },

        clearInputs: function(){
            this.auth.email = '';
            this.auth.password = '';
            this.auth.passwordToken = '';
            this.input_errors.email = '';
            this.input_errors.password = '';
            this.input_errors.passwordToken = '';
            this.sessionCheck = false;
        },

        toggleVisiblePassword: function(){
            this.visible_password = !this.visible_password
        },
        
        passwordToken:  async function(){
       
            const urlValidaEmail = `${global_apiserver}/public/usuarios/get/usuario/?email=${this.auth.email}`;
            const urlValidaEmailBlogui = `${global_apiserver}/public/blogui/usuario/?EMAIL=${this.auth.email}`
            const urlPasswordToken = `${global_apiserver}/public/blogui/password_token/?email=${this.auth.email}`;
            
            const responseValidar = await axios.get(urlValidaEmail);
            const responseValidarBlogui= await axios.get(urlValidaEmailBlogui);
            const existe= (responseValidar!="error " && responseValidarBlogui!="error");
            if(!existe){
                this.input_errors.email = "El correo electrónico no está registrado";
                return;
            }

            const responseToken = await axios.get(urlPasswordToken);
            if(responseToken.data.response==="success"){
                // Mensaje de envio de email
                await Swal.fire({
                    title:'<strong>Email enviado</strong>',
                    html: '<p>Se ha enviado un email a tu correo electrónico</p>',
                    icon: 'success', 
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: { 
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D', // Fondo para éxito
                    color: '#ffffff' // Texto blanco
                })
                .then(() => {
                    this.visible_modal = true;
                    // Aqui si si resulta
                });

            }else{
                this.input_errors.email = "Error al enviar el email";
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>No se pudo enviar el email. Por favor, verifica tu correo electrónico y vuelve a intentarlo.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },

        checkToken: async function(){
            // verificar que no sea un usuario bloqueado
            let responseValidar = await axios.get(`${global_apiserver}/public/blogui/usuario_bloqueado/?email=${this.auth.email}`);
            if(responseValidar.data.data[0]==1){

                var errorMessage = document.createElement("p");
                var errorMessageText = 'Usuario bloqueado favor de contactar con el administrador';
                var errorContainer = document.getElementById("error-container");
                if (errorContainer) {
                    var existingErrorMessage = Array.from(errorContainer.getElementsByTagName("p")).find(p => p.textContent === errorMessageText);
        
                    if (!existingErrorMessage) {
                        //var errorMessage = document.createElement("p");
                        errorMessage.textContent = errorMessageText;
                        errorContainer.appendChild(errorMessage);
                    }
                    
                } else {
                    console.error("No se encontró el contenedor de errores.");
                    document.body.appendChild(errorMessage);
                    
                }
                return responseValidar.data.data[0];
            }else{
                // verificar que el token es valido
                const url = `${global_apiserver}/public/blogui/login_password_token`;
                const form = new FormData();
                form.append("email",this.auth.email);
                form.append("token",this.auth.passwordToken);

                var response = await axios.post(url,form);
                if(response.data.response === "success"){
                    // si es valido se envia a login para iniciar sesion
                    return document.querySelector('#form').submit();
                }else{
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${response.data.message}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                }
            }
        },

        showModal: function(val){
            // para mostrar el modal del codigo(token) se verifica cuantos intentos ya realizo
            this.verifyIntents(()=>
            {
                
                if(val){
                    // si se muestra el modal debe de tener el email
                    if(this.auth.email == ""){
                        Swal.fire({
                            title: '<strong>Error</strong>',
                            html: '<p>El campo de correo es obligatorio</p>',
                            icon: 'error',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                                popup: 'swal2-custom-popup',
                                title: 'swal2-custom-title',
                                htmlContainer: 'swal2-custom-text',
                                confirmButton: 'swal2-custom-button',
                            },
                            background: '#F1928D',
                            color: '#ffffff'
                        });
                        return
                    }
                    
                }else{
                    this.clearInputs();
                }
                this.visible_modal = val;
            });
        },

        verifyIntents: function(callback){
            // se verifica cuantos intentos lleva el usuario si aun tiene intentos se realiza la funcion callback
            if(this.current_intent_token >= 3){
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Excediste 3 intentos maximos intentalo mas tarde</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
                this.visible_modal = false;
                this.clearInputs();
            }else{
                callback()
            }
        },

        handlerGoogle: async function(data){
            if (!data || !data.code) {
                console.warn("Google no devolvió un código de autorización");
                return;
            }
            
            try {
                // Usar la misma API que tu login normal
                const url = `${global_apiserver}/public/blogui/usuarios/google`;
                const res = await axios.post(url, {code:data.code});
                
                if(res.data.response === 'success'){
                    const usuario = res.data.data;
                    
                    // Crear sesión usando tu sistema PHP existente
                    await this.crearSesionGoogle(usuario);
                }else{
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: `<p>${res.data.message || 'Error en la autenticación con Google'}</p>`,
                        icon: 'error',
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right',
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            confirmButton: 'swal2-custom-button',
                        },
                        background: '#F1928D',
                        color: '#ffffff'
                    });
                    console.error('Error en la autenticación con Google:', res.data);
                }
            } catch (error) {
                console.error('Error en handlerGoogle:', error);
                Swal.fire({
                    title: '<strong>Error de conexión</strong>',
                    html: '<p>No se pudo completar la autenticación con Google. Intenta nuevamente.</p>',
                    icon: 'error',
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right',
                    timer: 3000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-text',
                        confirmButton: 'swal2-custom-button',
                    },
                    background: '#F1928D',
                    color: '#ffffff'
                });
            }
        },

        // Nuevo método para crear sesión usando tu sistema PHP
        crearSesionGoogle: async function(usuario) {
            try {
                // Crear un formulario temporal para enviar al login.php
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = './login';
                form.style.display = 'none';
                
                // Agregar campos necesarios para el login
                const emailField = document.createElement('input');
                emailField.type = 'hidden';
                emailField.name = 'email';
                emailField.value = usuario.EMAIL;
                
                const sessionField = document.createElement('input');
                sessionField.type = 'hidden';
                sessionField.name = 'sessionPersist';
                sessionField.value = this.sessionCheck ? '1' : '0';
                
                // Campo especial para identificar que es login de Google
                const googleField = document.createElement('input');
                googleField.type = 'hidden';
                googleField.name = 'googleLogin';
                googleField.value = '1';
                
                // Campo para los datos del usuario de Google
                const userDataField = document.createElement('input');
                userDataField.type = 'hidden';
                userDataField.name = 'googleUserData';
                userDataField.value = JSON.stringify(usuario);
                
                form.appendChild(emailField);
                form.appendChild(sessionField);
                form.appendChild(googleField);
                form.appendChild(userDataField);
                
                document.body.appendChild(form);
                form.submit();
                
            } catch (error) {
                console.error('Error creando sesión:', error);
                // En caso de error, usar replaceToCategories como fallback
                await replaceToCategories({user: usuario, to: globalThis.page_to});
            }
        },

        handleGoogleButton: function(e){
            e.preventDefault()
            this.client.requestCode(); 
        },

        cargarLoader: async function () {
            // Bloquear scroll
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            document.getElementById('todo').classList.add('hidden-contenido');
            // Ocultar loader
            setTimeout(() => {
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('todo').classList.remove('hidden-contenido');
                // Habilitar scroll
                document.body.classList.remove('no-scroll');
            }, 300);
        },
        cargarUnloader: async function () {
            // Bloquear scroll
            document.body.classList.add('no-scroll');
            const loader = document.getElementById('contenido-loader');
            if (loader) {
                loader.style.opacity = '1';
                loader.style.visibility = 'visible';
            }
            document.getElementById('todo').classList.add('hidden-contenido');
        },
        
    },
});





