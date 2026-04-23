<aside id="app-popup-usuario" class="popup-container fadeRightIn" v-bind:id-user="selectedAuthor" >

    <div class="popup-container-2columns">

        <div class="popup-container__left" style="height: 148px !important;width: 148px !important;">
            <div class="popup-container__img">
                <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`" style="cursor: pointer;">
                    <img :src="articulosPopup[0].author.imagen" alt="Foto de perfil de usuario">
                 </a>
            </div>
        </div>
        <div class="popup-container__right">
            <div class="popup-container__header">
                <button  class="popup-button__close" @click="closePopup" >
                    <svg width="12" height="12" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.54926 0.922318L5.85983 4.63004L2.15211 0.940598C1.81082 0.600997 1.25885 0.602361 0.919249 0.943645C0.579648 1.28493 0.581012 1.8369 0.922296 2.1765L4.63001 5.86594L0.940576 9.57366C0.600975 9.91494 0.602339 10.4669 0.943623 10.8065C1.28491 11.1461 1.83688 11.1448 2.17648 10.8035L5.86592 7.09575L9.57364 10.7852C9.91492 11.1248 10.4669 11.1234 10.8065 10.7821C11.1461 10.4409 11.1447 9.88889 10.8034 9.54928L7.09573 5.85985L10.7852 2.15213C11.1248 1.81085 11.1234 1.25887 10.7821 0.919271C10.4408 0.57967 9.88886 0.581034 9.54926 0.922318Z"
                            fill="black" />
                    </svg>

                </button>

                    <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`" style="text-decoration: none; color: inherit; cursor: pointer;">
                        <p class="font-montserrat name">{{usuario.NOMBRE}}</p>
                    </a>
                    <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`" style="text-decoration: none; color: inherit; cursor: pointer;">
                        <p class="font-montserrat user">@{{usuario.USUARIO}}</p>
                    </a>

            <div class="popup-container__buttons">
                    
                        <button class="semi-round" v-if="usuario.seguido" style="background-color: #E2988F;"   v-on:click="unfollowUser(selectedAuthor)" id="semi1" >
                            <p>Dejar de seguir</p>
                        </button>

                        <button class="semi-round" v-else-if="!usuario.seguido"  style="background-color: #E2988F;" v-on:click="followUser(selectedAuthor)"  >
                            <p>Seguir</p>
                        </button>
                    
                        <button id="semi2">
                             <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`"  style="display: inline-block; background-color: white; padding: 10px 20px; border: none; border-radius: 20px; cursor: pointer; text-decoration: none; font-weight: bold;">
                                <p style="color: #000 !important; margin: 0;">Perfil</p></a>
                        </button>
                        
            </div>
                <div class="popup-container__buttons">
                    <div class="body__left">
                        <p class="font-montserrat text">Bloguis</p>
                        <p class="font-montserrat text">{{usuario.bloguis}}</p>
                    </div>
                    <div class="body__right">
                        <p class="font-montserrat text">Seguidores</p>
                        <p class="font-montserrat text">{{usuario.totalSeguidores}}</p>
                    </div>

                </div>

            </div>
            
        </div>
            
            
            
            <!-- <button  class="popup-button__floating" style="background:pink">
                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.5907 8.123H10.877V1.4093C10.877 0.79132 10.376 0.290344 9.75801 0.290344C9.14003 0.290344 8.63906 0.79132 8.63906 1.4093V8.123H1.92535C1.30737 8.123 0.806396 8.62398 0.806396 9.24196C0.806396 9.85993 1.30737 10.3609 1.92535 10.3609H8.63906V17.0746C8.63906 17.6926 9.14003 18.1936 9.75801 18.1936C10.376 18.1936 10.877 17.6926 10.877 17.0746V10.3609H17.5907C18.2086 10.3609 18.7096 9.85993 18.7096 9.24196C18.7096 8.62398 18.2086 8.123 17.5907 8.123Z"
                        fill="white" />
                </svg>

            </button> -->
    </div>

    <div class="article-popup-user">
    <article class="popup-user-article" 
             v-for="articulo in articulosPopup.filter(a => a.status === 1)" 
             :key="articulo.ID"
             :style="{ backgroundColor: articulo.color_hex || '#ffffff' }">
        
        <!-- Botón en la esquina superior izquierda -->
        <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${articulo.id}&edit=false`">→</a>

        <div class="popup-user-content">
            <p class="hidden-date-popup">{{ articulo.fecha_publicacion }}</p>
            <h6>{{ articulo.titulo }}</h6>

            <!-- Bloque con la info del autor -->
            <div class="author-article-popup">
                <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`" class="popup-user-link">
                    <img :src="articulo.author.imagen" alt="Imagen del perfil del autor" class="author-image" />
                </a>
                <span class="author-prefix">Un Blogui de&nbsp;</span>
                <a :href="`<?php echo $ref_rel ?>perfil?id=${usuario.ID}`" class="author-name-popup">
                    {{ articulo.author.nombre }}
                </a>
            </div>
                     
            <p>{{ articulo.contenido }}</p>
        </div>
            
        <div class="popup-user-footer">
            <div class="popup-user-actions">

<!-- likedComputed?quitarLike(indice,id):darLike(indice,id)  -->   
        <a @click="articulo.isLike ? quitarLike(articulo) : darLike(articulo)" alt="Like Icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" fill="none" viewBox="0 0 10 9">
               <path :fill="articulo.isLike ? '#f1928d' : '#B9B9B9'" d="M7.29 0a2.738 2.738 0 0 0-1.33.366a2.616 2.616 0 0 0-.96.96a2.616 2.616 0 0 0-.96-.96A2.738 2.738 0 0 0 2.71 0 2.876 2.876 0 0 0 .75.878a2.678 2.678 0 0 0-.748 1.956c0 2.723 4.563 5.868 4.757 6.002L5 9l.24-.164c.195-.133 4.758-3.28 4.758-6.002A2.678 2.678 0 0 0 9.25.878 2.876 2.876 0 0 0 7.29 0Z" />
            </svg>
            <span>{{ articulo.likes }}</span>
          </a>

        <a :href="`<?php echo $ref_rel?>articulo?id=${articulo.id}&edit=false`" alt="Comment Icon" @click="openComents()" class="comment-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" fill="none" viewBox="0 0 10 9">
                <path fill="#B9B9B9" d="M5 0C2.243 0 0 2.019 0 4.5S2.243 9 5 9h5V4.5C10 2.019 7.757 0 5 0Zm4.167 8.25H5C2.703 8.25.833 6.568.833 4.5S2.703.75 5 .75c2.298 0 4.167 1.682 4.167 3.75v3.75ZM5.625 4.5c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Zm2.083 0c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Zm-4.166 0c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Z" />
            </svg>
            <span>{{ articulo.comentarios }}</span>
        </a>

       <!-- <a href="#" alt="Save Icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" fill="#B9B9B9">
                <use href="#save"></use>
            </svg>
        </a>-->
    </div>
    
    <div class="popup-user-info">
        <a href="#" alt="Reading Time">
            <span>12 min</span>
        </a>

        <div class="popup-user-line"></div>

        <a href="#" alt="Views">
            <span>{{ articulo.vistas }} Lecturas</span>
        </a>
    </div>
</div>
                                
                <!-- <div class="image-article " :class="visibility===0?'none':''">
                    <img  :src="'<?php echo $ref_rel ?>assets/images/'+articulo.img" alt="" srcset="" loading="lazy">
                </div> -->

            </article>
        </div>

</aside>
<!--
<script>
let BloguiArticle = Vue.component('blogui-articulo', {
    props: [
        'fecha',
        'url',
        'titulo',
        'perfil',
        'autor',
        'contenido',
        'comentarios',
        'likes',
        'reads',
        'liked',
        'indice',
        'id',
        'status',
        'save',
        'editar',
        'tiempo',
        'anclado',
        'fotoPerfil',
        'totalArticulos'
    ],

    data: function() {
        return {
            likedComputed: this.liked === true || this.liked === "true" || this.liked === 1,
            likesComputed: parseInt(this.likes) || 0,
            saveComputed: this.save,
            idUsuario: -1,
            ancladoComputed: this.anclado,
            showComent: false,
            user: "",
            components: BloguiComment
        }
    },
    template: '#blogui-articulo',

    mounted() {
        this.getUsuario();
        this.$root.$on('close-comentarios', this.closeComents);
    },

    methods: {
        async getUsuario() {
            // Make sure this method exists and returns a user ID
            // If missing, here's a placeholder implementation:
            if (this.idUsuario === -1) {
                // Implement your actual user fetching logic here
                this.idUsuario = 1; // Placeholder value
            }
            return this.idUsuario;
        },
        openComents() {
            this.showComent = true;
            console.log('comentario abierto', this.showComent);
        },
        closeComents() {
            this.showComent = false;
            console.log('comentario cerrado');
            this.$emit('close-comentarios');
        },
        popupAlert() {
            this.$emit('alerta', [this.perfil, true]);
        },
        async darLike(index, id_articulo) {
            try {
                let id_usuario = await this.getUsuario();
                let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`, {
                    id_usuario,
                    id_articulo
                });

                this.likedComputed = true;
                this.likesComputed++;
                console.log("Like added successfully");
            } catch (error) {
                console.error("Error giving like:", error);
            }
        },
        async quitarLike(index, id_articulo) {
            try {
                let id_usuario = await this.getUsuario();
                let response = await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`, {
                    id_usuario,
                    id_articulo
                });
                
                this.likedComputed = false;
                this.likesComputed--;
                console.log("Like removed successfully");
            } catch (error) {
                console.error("Error removing like:", error);
            }
        },
        async verificarLike(id_articulo) {
            let id_usuario = await this.getUsuario();
            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
            return response.data.like;
        },
        async verificarGuardado(id_articulo) {
            let id_usuario = await this.getUsuario();
            let response = await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);
            return response.data;
        },
        async guardarBlogui() {
                this.saveComputed = true;

                if (this.idUsuario == -1) {
                    this.idUsuario = await this.getUsuario();
                }


                let bloguiSave = {
                    autor: this.idUsuario,
                    idarticulo: this.id,

                };
                console.log(bloguiSave);
                let response = await axios.post(`${global_apiserver}/public/blogui/guardar/`, bloguiSave);
                console.log(response);

            },
            async quitarGuardado() {
                if (this.idUsuario == -1) {
                    this.idUsuario = await this.getUsuario();
                }
                let response = await axios.put(`${global_apiserver}/public/blogui/guardado?id=${this.id}&autor=${this.idUsuario}`);
                console.log(response);
                this.saveComputed = false;
            },
            async getUsuario() {
                let id_usuario = JSON.parse(localStorage.getItem('id-usuario'));
                //let response=await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
                //let ID = response.data.data.ID;  
                this.user = id_usuario;             
                return id_usuario;
            }
    }
});
    </script>
-->