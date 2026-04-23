axios.defaults.headers.common['token'] = global_token; // for all requests
let app = new Vue({
    el: '#vue-app',
    props:['id-user'],
    data: {
        articulos: [],
        visibility: 1,
        showPopup:false,
        selectedAuthor:0,
        usuario:{
            seguido:false
        }
    },
    mounted: function () {
        window.waitForBloguiSession(() => {
            this.cargarArticulos();
        });
    },
    methods: {
        cargarArticulos: async function () {
            let usuario =JSON.parse(localStorage.getItem('usuario'));
            let response=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
            usuario=response.data.data;
            let reponse =await axios.get(`${global_apiserver}/public/blogui/articulos/seguidos/?id=${usuario.ID}`);
            reponse.data.data.forEach(async articulo => {
                let date = new Date(articulo.FECHA_PUBLICACION);
                let month = date.toLocaleDateString("es-Mx",{month:'long'});
                month = month.charAt(0).toUpperCase() + month.slice(1);
                let isLike=await this.verificarLike(articulo.ID);
                this.articulos.push({
                        id:articulo.ID,
                        titulo: articulo.TITULO,
                        contenido: articulo.DESCRIPCION,
                        author: {"id":articulo.AUTHOR, "nombre":articulo.USUARIO, "imagen": 'perfil.png' },
                        fecha_publicacion: `Publicado el ${date.getDate()} de ${month}  ${date.getFullYear()}`,
                        likes: this.calcMiles(articulo.LIKES),
                        comentarios:this.calcMiles(articulo.COMENTARIOS),
                        vistas: this.calcMiles(articulo.VISTAS),
                        img:'article-img2.png', // imagen provisional...
                        isLike: isLike,
                        time: articulo.TIEMPO_LECTURA
                });
            });


        },
        calcMiles(num) {
            if(num>=1000 && num<1000000){
                return (num/1000)+' mil';
            }else if(num>=1000000){
                return (num/1000000)+' millones';
            }
            return num;
        },
        setVisibility: function () {
            this.visibility===0?this.visibility=1:this.visibility=0;
        },
        openPopup:async function(idUser){
            this.showPopup=false;
            // se simula delay 
            this.selectedAuthor=idUser;
            await this.getUser();            
        },
        closePopup:async function(){
            this.showPopup=false;
            this.usuario={
            };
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
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            let usuario = { ID: userId };
            let response=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
            usuario=response.data.data;
            let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${this.selectedAuthor}`);
            let responseSeguido = await axios.get(`${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${this.selectedAuthor}&id_usuario=${usuario.ID}`);                
            responseUser.data.data.seguido = responseSeguido.data.seguido;
            this.usuario = responseUser.data.data;
            if(this.selectedAuthor==usuario.ID){
                window.location.href="./mis-articulos"
            }else{
                this.usuario.seguido = responseSeguido.data.seguido;
                this.showPopup = true;
            }
            this.$nextTick();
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
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            let follow ={
                id_usuario: userId,
                id_follow: idUser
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
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return;
            }
            let follow ={
                id_usuario: userId,
                id_follow: idUser
            };
            if(follow.id_usuario===follow.id_follow){
                return;
            }
            await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`,follow);
            await this.getUser();
            this.$forceUpdate();
        }, 
        async getUsuario(){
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
                    didOpen: () => {
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                window.location.href = './login';
                            };
                        }
                    }
                });
                return null;
            }
            return userId;
        },
        // funcionalidad para dar quitar likes
        async darLike(index,id_articulo){
            let id_usuario=await this.getUsuario()
            let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`,{id_usuario,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });
        },
        async verificarLike(id_articulo){
            let id_usuario=await this.getUsuario()
            let response =await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async quitarLike(index,id_articulo){
            let id_usuario=await this.getUsuario()
            let response=await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`,{id_usuario,id_articulo});
            this.$nextTick(()=>{
                this.articulos[index].isLike=response.data.data.like;
                this.articulos[index].likes= response.data.data.count;
            });

        },
        
    },
    filters:{
        formatTime(minute) {
            if (!minute) return "0 min";
            if (minute < 1) {
                return (minute * 60).toFixed(1) + " seg";
            }

            if (minute > 59) {
                return (minute * 60).toFixed(1) + " hr";
            }
            return (minute - 0).toFixed(1) + " min";

        }
    }
});