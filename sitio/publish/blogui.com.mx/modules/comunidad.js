axios.defaults.headers.common['token'] = global_token; // for all requests

let appComunidad = new Vue({
    el:'#SeguidosComunidad',
    data:{
        repo: '',
        articulosSeguidos:[],
        articulosSeguidores:[],
        articulosComunidad:[],
        seguidores_id:[],
        seguidos_id:[],
        seguidores_info: [],
        seguidos_info: [],
        articulos:[],
        recomendados:[],
        articulosMasVistos:[],
        categoriaSeleccionada: -1,
        selectedAuthor:0,
        articulosPopup: [],
        showPopup:false,
        usuario:{
            seguido:false,
            totalSeguidores:0,
            bloguis:0,
        },
        seguidosModal:false,
        seguidosTodos:[],
        seguidoresModal: false,
        seguidoresTodos:[],
        busquedaAutores: null,
        busqueda: "",
    },
    mounted: async function() {
        // Verificar si hay sesión antes de hacer la consulta
        if (window.BLOGUI_USER_EMAIL) {
            try{
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                const esUsuarioActivo=responseUser.data.data.ACTIVO==1 ?? true;
                if (!esUsuarioActivo){
                    window.location.href = "./404";
                }
            } catch {window.location.href = "./404";}
        }
        
        window.waitForBloguiSession(async () => {
            this.repo = global_reposerver;
            await Promise.all([
                this.getSeguidos(),
                this.getSeguidores(),
                this.getRecomendados(),
                this.obtenerColoresArticulos()
            ]);
            this.checkURLParameters();
            setTimeout(() => {
                const loader = document.getElementById('contenido-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.visibility = 'hidden';
                }
                document.getElementById('vue-comunidad').classList.remove('hidden-contenido');
            });
        });
    },
    beforeDestroy() {
        document.getElementById('app-crear-articulo').classList.add('hidden-contenido');
        document.body.classList.add('no-scroll');
        const loader = document.getElementById('contenido-loader');     
        if (loader) {
            loader.style.opacity = '1';
            loader.style.visibility = 'visible';
        }
    },
    computed: {
        filteredSeguidos() {
            if (this.busqueda.trim() === '') {
                return this.seguidosTodos;
            } else {
                return this.seguidosTodos.filter((seguido) => {
                    return seguido.NOMBRE.toLowerCase().includes(this.busqueda.toLowerCase());
                });
            }
        },
        filteredSeguidores() {
            if (this.busqueda.trim() === '') {
                return this.seguidoresTodos;
            } else {
                return this.seguidoresTodos.filter((seguidor) => {
                    return seguidor.NOMBRE.toLowerCase().includes(this.busqueda.toLowerCase());
                });
            }
        }
    },
    methods:{
        async obtenerColoresArticulos() {
            try {
                // Solicitar directamente los colores disponibles
                let response = await axios.get(`${global_apiserver}/public/blogui/colores`);
                
                
                // Acceder correctamente al array dentro de la respuesta
                if (response.data.response === 'success' && Array.isArray(response.data.data)) {
                    this.coloresArticulos = response.data.data.map(color => ({
                        id_color: color.ID, 
                        color_hex: color.VALOR_HEX
                    }));
                } else {
                    console.log("No se pudieron obtener los colores disponibles");
                    this.coloresArticulos = [];
                }
            } catch (error) {
                console.error("Error al obtener los colores disponibles:", error.message);
                this.coloresArticulos = [];
            }
        },
        checkURLParameters() {
            // Detectar parámetro de URL para seleccionar sección de seguidores
            const urlParams = new URLSearchParams(window.location.search);
            const seccion = urlParams.get('seccion');
            
            // Si viene de móvil y se solicitó la sección de seguidores
            if (seccion === 'seguidores' && window.innerWidth < 768) {
                this.categoriaSeleccionada = -2;  // -2 es el ID para mostrar seguidores
            }
        },
        alertaPopup(idAutor){
            this.selectedAuthor = idAutor;
            console.log('autor seleccionado= ', idAutor );
            this.openPopup(idAutor);
        },
        closePopup:async function(){
            this.showPopup=false;
            this.usuario={
            };
        },
        openPopup:async function(idUser){
            console.log('lo que viene de comunidad ', idUser );
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUser}`);
            this.articulosPopup = [];
            console.log('los datos del usuario', response.data.data );
            if (response.data.data && response.data.data.length > 0) {
                for(let i = 0; i < Math.min(response.data.data.length,3); i++){
                    let articulo = response.data.data[i];

                    let date = new Date(articulo.FECHA_PUBLICACION);
                    let month = date.toLocaleDateString("es-Mx", { month: 'long' });
                    let imagenPerfil = articulo.FOTO_PERFIL ? (global_reposerver + '/public/' + articulo.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg';
                    
                    this.articulosPopup.push({
                        id: articulo.ID,
                        ia: articulo.ASISTIDO_IA,
                        titulo: articulo.TITULO,
                        contenido: articulo.DESCRIPCION,
                        status: parseInt(articulo.STATUS),
                        author: { "nombre": articulo.USUARIO, "imagen": imagenPerfil },
                        fecha_publicacion: `Publicado el ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                        likes: this.calcMiles(articulo.LIKES),
                        categoria: articulo.NOMBRE,
                        comentarios: this.calcMiles(articulo.COMENTARIOS),
                        vistas: this.calcMiles(articulo.VISTAS),
                        id_color: articulo.ID_COLOR || null,
                        color_hex: articulo.VALOR_HEX || "#000000" 
                    });
                }
            }else{
                let userResponse = await axios.get(`${global_apiserver}/public/blogui/usuario/?id=${idUser}`);
            
                if (userResponse.data && userResponse.data.data) {
                    let usuario = userResponse.data.data;
                    this.articulosPopup.push({
                        id: null, 
                        titulo: 'Usuario sin publicaciones',
                        contenido: 'Este usuario aún no ha publicado artículos.',
                        status: null,
                        author: { 
                            "nombre": usuario.NOMBRE || 'Sin nombre', 
                            "imagen": usuario.FOTO_PERFIL 
                                ? (global_reposerver + '/public/' + usuario.FOTO_PERFIL) 
                                : './assets/images/perfil_cuadrado.svg' 
                        },
                        fecha_publicacion: '',
                        likes: 0,
                        categoria: '',
                        comentarios: 0,
                        vistas: 0,
                    });
                } else {
                    console.error('No se encontraron datos del usuario.');
                }
            }

            console.log(this.articulosPopup);

            this.showPopup=false;
            // se simula delay 
            this.selectedAuthor=idUser;
            await this.getUser();            
        },
        async followUser(idUser){
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let follow ={
                id_usuario: userId,
                id_follow:idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`,follow);
            await this.getUser();

        },   
        async unfollowUser(idUser){
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let follow ={
                id_usuario: userId,
                id_follow:idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`,follow);
            await this.getUser();
            await this.getSeguidos();
        }, 
        async unfollowUserSeguido(idUser){
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let follow ={
                id_usuario: userId,
                id_follow:idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            try {
                await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);
                
                let seguido = this.seguidos_info.find(seguido => seguido.ID_FOLLOW === idUser);
                if (seguido) {
                    seguido.esSeguido = false;  
                }
                let seguidor = this.seguidores_info.find(seguido => seguido.ID_FOLLOWER === idUser);
                if (seguidor) {
                    seguidor.esSeguido = false;  
                }
                let recomendado = this.recomendados.find(recomendado => recomendado.ID === idUser);
                if (recomendado) {
                    recomendado.esSeguido = false;  
                }
            } catch (error) {
                console.error("Error al dejar de seguir al usuario:", error);
            }
        },
        async followUserSeguido(idUser) {
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let follow = {
                id_usuario: userId,
                id_follow: idUser
            };
            if (follow.id_usuario === follow.id_follow) {
                return;
            }
        
            try {
                await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);
                
                let seguido = this.seguidos_info.find(seguido => seguido.ID_FOLLOW === idUser);
                if (seguido) {
                    seguido.esSeguido = true;
                } else {
                    this.seguidos_info.push({
                        ID_FOLLOW: idUser,
                        esSeguido: true
                    });
                }
                // Enviar notificación al usuario seguido
                await this.enviarNotificacionSeguidor(idUser);

                let seguidor= this.seguidores_info.find(seguidor => seguidor.ID_FOLLOWER === idUser);
                if(seguidor){
                    seguidor.esSeguido = true;
                }
                
                let recomendado = this.recomendados.find(recomendado => recomendado.ID === idUser);
                if (recomendado) {
                    recomendado.esSeguido = true;
                }
                
                await this.getSeguidos();
        
            } catch (error) {
                console.log('Error', error);
            }
        },     
        // Nueva función para enviar notificación de seguimiento
        async enviarNotificacionSeguidor(idUsuario) {
            try {
                // Obtener datos del usuario que está siguiendo (usuario actual)
                let usuarioActual = null;
                if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                    usuarioActual = window.BLOGUI_USER;
                } else {
                    let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                    if (usuarioSesion && usuarioSesion.EMAIL) {
                        let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                        usuarioActual = response.data.data;
                    }
                }

                if (!usuarioActual) {
                    console.warn('No se pudo obtener datos del usuario actual');
                    return;
                }

                // Obtener datos del usuario que está siendo seguido usando la API directamente
                let datosUsuarioSeguido = null;
                try {
                    let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                    if (response.data && response.data.data) {
                        datosUsuarioSeguido = response.data.data;
                    }
                } catch (error) {
                    console.error('Error obteniendo datos del usuario seguido:', error);
                    return;
                }
                
                if (!datosUsuarioSeguido || !datosUsuarioSeguido.EMAIL) {
                    console.warn('No se pudieron obtener datos del usuario seguido o no tiene email');
                    console.log('Datos obtenidos:', datosUsuarioSeguido);
                    return;
                }

                // Verificar que no se esté siguiendo a sí mismo
                if (usuarioActual.ID == idUsuario) {
                    console.log('Usuario siguiéndose a sí mismo');
                    return;
                }

                const sitioUrl = await this.obtenerUrlBaseSitio();
                const linkCompletoSeguidor = `${sitioUrl}/perfil?id=${usuarioActual.ID}`;
                const linkFotoPerfil = usuarioActual.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioActual.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;


                // Preparar datos para el correo
                const datosCorreo = {
                    email_receptor: datosUsuarioSeguido.EMAIL,
                    id_usuario_receptor: datosUsuarioSeguido.ID,
                    imagen_circular: linkFotoPerfil,
                    usuario_receptor: datosUsuarioSeguido.USUARIO || 'Usuario',
                    usuario_interactor: usuarioActual.USUARIO || 'Usuario',
                    tipo_interaccion: "te comenzo a seguir",
                    contenido_interactuado: "",
                    link: linkCompletoSeguidor
                };

                console.log("Datos del correo:", datosCorreo);

                // Enviar notificación
                let response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_seguidor/`, datosCorreo);
                
                if (response.data.response === 'success') {
                    console.log('Notificación de seguimiento enviada correctamente');
                } else {
                    console.log('Error al enviar notificación de seguimiento:', response.data.message);
                }
            } catch (error) {
                console.error('Error al enviar notificación de seguimiento:', error);
            }
        },  
        async obtenerUrlBaseSitio() {
            try {
                const response = await axios.get(`${global_apiserver}/public/blogui/config/sitio_blogui/`);
                if (response.data.response === 'success') {
                    return response.data.data.sitio_url;
                } else {
                    console.warn('No se pudo obtener la URL base del sitio, usando fallback');
                }
            } catch (error) {
                console.error('Error al obtener URL base del sitio:', error);
            }
        },         
        async getUser(){    
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let usuario = {
                ID: userId,
                EMAIL: window.BLOGUI_USER_EMAIL || ''
            };

            let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.selectedAuthor}`);
            let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.selectedAuthor}&id_usuario=${usuario.ID}`);                
            // se asigna el valor a usuario.seguido si el usuario es seguido antes de renderizar el componente
            responseUser.data.data.seguido = responseSeguido.data.seguido;
            this.usuario = responseUser.data.data;
            // si el autor tiene la sesión actual, lo redirige a la vista "mis-articulos"
            if(this.selectedAuthor==usuario.ID){
                window.location.href="./mis-articulos"
            }else{
                    this.usuario.seguido = responseSeguido.data.seguido;
                    await this.getTotalSeguidoresPopup();
                    await this.getArticulosPopup();
                    this.showPopup = true;
            }
            this.$nextTick();
        },
        async getTotalSeguidoresPopup() {
            const iduser = this.usuario.ID;
            try {
                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers/?ID_USUARIO=${iduser}`);
        
                if (response.data && response.data.count !== undefined) {
                    this.usuario = { ...this.usuario, totalSeguidores: response.data.count };
                } else {
                    console.error("La respuesta no contiene la propiedad count", response.data);
                    this.usuario = { ...this.usuario, totalSeguidores: 0 };
                }
            } catch (error) {
                console.error("Error al obtener seguidores", error);
            }
        },  
        async getArticulosPopup(){
            try {
                const iduser = this.usuario.ID;
                let responseUser = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${iduser}`);
                
                if (responseUser.data.response == "success") {
                    let articulos = responseUser.data.data; 
                    let articulosActivos = articulos.filter(articulo => articulo.STATUS === "1" || articulo.STATUS === "-1");
                    this.usuario = {...this.usuario, bloguis: articulosActivos.length || 0};
                }else {
                    this.usuario = { ...this.usuario, bloguis: 0 };
                    console.warn('No se pudo obtener la lista de artículos.');
                }
            } catch (error) {
                console.log('Error al obtener articulos del usuario: ', error );
            }
        },       
        async getSeguidores(){
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let seguidores=[];
            segucompl=[];
            let usuario = {
                ID: userId,
                EMAIL: window.BLOGUI_USER_EMAIL || ''
            };
            let response = await axios.get(`${global_apiserver}/public/blogui/usuario/followers_completos/?ID_USUARIO=${usuario.ID}`);

            if (response.data.response == "success") {   
                this.seguidoresTodos = response.data.data
                .sort((a, b) => {
                    const nombreA = a.NOMBRE.toLowerCase();
                    const nombreB = b.NOMBRE.toLowerCase();
                    if (nombreA < nombreB) {
                        return -1; 
                    }
                    if (nombreA > nombreB) {
                        return 1; 
                    }
                    return 0; 
                });

                this.seguidores_info = response.data.data.slice(0, 10);
                seguidores = this.seguidores_info;
                this.seguidores_id = seguidores.map(seguidor => seguidor.ID_FOLLOWER);
                for (let idSeguidor of this.seguidores_id) {
                    this.CompararSeguido(idSeguidor);
                }

            } else {
                console.error("No se pudieron obtener los seguidores", response.data);
                this.seguidores_id=[];
            }
        },
        async CompararSeguido(idSeguidor){
            let seguidorEncontrado = this.seguidos_info.find(seguidor => seguidor.ID_FOLLOW === idSeguidor);
            
            if (seguidorEncontrado) {
                seguidorEncontrado.esSeguido = true;
            } else {
                let seguidorNoEncontrado = this.seguidores_info.find(seguidor => seguidor.ID_FOLLOWER === idSeguidor);
                if (seguidorNoEncontrado) {
                    seguidorNoEncontrado.esSeguido = false;
                }
            }
            this.seguidores_info.forEach(seguidor => {
                let seguidorEnSeguidos = this.seguidos_info.find(seg => seg.ID_FOLLOW === seguidor.ID_FOLLOWER);
                
                if (seguidorEnSeguidos) {
                    seguidor.esSeguido = true;
                } else {
                    seguidor.esSeguido = false;
                }
            });
        },
        async getSeguidos(){  
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let usuario = {
                ID: userId,
                EMAIL: window.BLOGUI_USER_EMAIL || ''
            };          
            let response = await axios.get(`${global_apiserver}/public/blogui/usuario/follows_completos/?ID_USUARIO=${usuario.ID}`);

            if (response.data.response == "success") {  
                this.seguidosTodos = response.data.data
                .map((seguido) => {
                    Vue.set(seguido, 'esSeguido', String(seguido.ID_USUARIO) === String(window.BLOGUI_USER_ID));
                    return seguido;
                })
                .sort((a, b) => {
                    const nombreA = (a.NOMBRE ?? "").toLowerCase();
                    const nombreB = (b.NOMBRE ?? "").toLowerCase();

                    if (nombreA < nombreB) {
                        return -1;
                    }
                    if (nombreA > nombreB) {
                        return 1;
                    }
                    return 0;
                });
                this.seguidos_info = response.data.data.slice(0, 10).map((seguido) => {
                    Vue.set(seguido, 'esSeguido', String(seguido.ID_USUARIO) === String(window.BLOGUI_USER_ID));
                    return seguido;
                });
            } else {
                console.error("No se pudieron obtener los seguidos", response.data);                
            }
        },
        async getRecomendados() {
            let userId = window.BLOGUI_USER_ID;
            if (!userId) {
                Swal.fire({
                    title: '<strong>¡Debes iniciar sesión!</strong>',
                    showConfirmButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    customClass: {
                        popup: 'swal-alertasesion-bg',
                        confirmButton: 'swal-alerta-sesion-confirm'
                    },
                    didOpen: () => { document.activeElement.blur(); }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './login';
                    }
                });
                return;
            }
            let usuario = {
                ID: userId,
                EMAIL: window.BLOGUI_USER_EMAIL || ''
            };
            let urlUsuarios = `${global_apiserver}/public/blogui/usuarios/all`;
            if (usuario.ID) {
                urlUsuarios += `?usuario_id=${usuario.ID}`;
            }
            const responseUsuarios = await axios.get(urlUsuarios);
            this.recomendados = responseUsuarios.data.data;
                
                //Para sacar los seguidos de los recomendados
                this.recomendados = this.recomendados.filter(recomendado => {
                    return !this.seguidos_info.some(seguidor => seguidor.ID_FOLLOW === recomendado.ID);
                });
                this.recomendados = this.recomendados.filter(recomendado => recomendado.ID !== window.BLOGUI_USER_ID);
                this.recomendados.forEach(recomendado => {
                    let seguidorEncontrado = this.seguidos_info.find(seguidor => seguidor.ID_FOLLOW === recomendado.ID);
                    if (!seguidorEncontrado) {
                        recomendado.esSeguido = false;
                    } else {
                        recomendado.esSeguido = true;
                    }
                });
                //Algoritmo Fisher-Yates para ordenar aleatoriamente 
                for (let i = this.recomendados.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));  
                    [this.recomendados[i], this.recomendados[j]] = [this.recomendados[j], this.recomendados[i]];
                }
                this.recomendados = this.recomendados.slice(0, 10);
        
        },               
        async verificarLike(id_articulo){
            let id_usuario=await this.getUsuario()
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async verificarGuardado(id_articulo){
            let id_usuario=await this.getUsuario()
            let response =await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);
            return response.data;
        },
        async getUsuario(){
            if(!window.isUserAuthenticated()) return null;
            return window.BLOGUI_USER_ID;
        },
        calcMiles(num) {
            if(num>=1000 && num<1000000){
                return (num/1000)+' mil';
            }else if(num>=1000000){
                return (num/1000000)+' millones';
            }
            return num;
        },
        seleccionarCategoria(categoria) {
            console.log('categoria seleccionada= ',categoria );
            if (this.categoriaSeleccionada == "") {
                this.categoriaSeleccionada = categoria;
                document.getElementById(categoria).style.backgroundColor = 'rgba(241,146,141,0.5)';
            }
            if(this.categoriaSeleccionada != categoria){
                document.getElementById(categoria).style = 'text-decoration: underline; ';
                if(document.getElementById(this.categoriaSeleccionada)){
                    document.getElementById(this.categoriaSeleccionada).style.textDecoration = '';
                }                
                this.categoriaSeleccionada = categoria;
            }
        },
        articulosCategoria(id) {
            console.log('entro, el id es = ', id );
            this.seleccionarCategoria(id);
        },
        verMasSeguidos(){
            this.seguidosModal = true;
            console.log('Entro al modal', );
        },
        verMasSeguidores(){
            this.seguidoresModal = true;
        },
        openComents()
        {
            sessionStorage.setItem('verComentarios', 'true');
            //window.location = './articulo?id=' + id + '&edit=false'; 
        },

    }
});
