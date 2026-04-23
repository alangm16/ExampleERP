<main>

<section class="articles" id="vue-app" style="position: relative;">
    <!-- <button type="button" class="round" style="padding: 3px; background-color: rgb(241, 146, 141); display: flex; align-items:center; cursor:pointer; position:sticky; bottom:20px; right:10px"   value="Hola" @click="setVisibility()" >
    <svg width='24' viewBox="0 0 200 200">
        <use  href="#vi-images"></use>
    </svg>
    </button> -->
    <span v-if="showPopup">
            <?php include_once $ref_rel."popup-usuario.php"; ?>
    </span>
        <article class="resume-article" v-for='(articulo,index) in articulos'>
            <div class="content-article">
                <div class="head-article">
                    <div class="fecha-article">
                        <p>{{articulo.fecha_publicacion}}</p>
                    </div>
                    <div class="titulo-article">
                        <a class="link" :href="`<?php echo $ref_rel?>articulo?id=${articulo.id}&edit=false`"><h5 class="font-tinos">{{articulo.titulo}}</h5></a>
                    </div>
                    <div class="credits-article">
                        <div class="author-article">
                            <img src="<?php echo $ref_rel ?>assets/images/perfil.png" alt="Imagen del perfil del autor">
                            <p>Un Blogui de&nbsp; <u><i style="cursor:pointer" @click="openPopup(articulo.author.id)">{{articulo.author.nombre}}</i></u></p>
                        </div>
                        <!-- <div class="sponsor-article">
                            <a href="#" alt="Verified Icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                                    viewBox="0 0 18 18">
                                    <path fill="#B9B9B9"
                                        d="M14.361 7.644a1.168 1.168 0 0 0-1.598.072L11.556 8.98a1.19 1.19 0 0 0-1.01-.545H7.229c-.83 0-1.5.641-1.5 1.433v1.79c0 .792.67 1.433 1.5 1.433h1.86a3.837 3.837 0 0 0 2.801-1.2l2.555-2.736a1.05 1.05 0 0 0-.083-1.515v.004Zm-.476 1.038-2.554 2.736a3.07 3.07 0 0 1-2.24.96H7.229c-.413 0-.75-.322-.75-.716v-1.79c0-.395.337-.717.75-.717h3.322c.237 0 .428.183.428.408a.42.42 0 0 1-.367.405l-1.936.265a.36.36 0 0 0-.319.405c.03.197.222.333.424.304l1.936-.265c.442-.06.798-.354.94-.738l1.662-1.74a.379.379 0 0 1 .263-.118c.101 0 .199.028.274.093a.35.35 0 0 1 .026.508h.004Z" />
                                    <path fill="#B9B9B9"
                                        d="M8.59 7.81h.155c.592 0 1.07-.438 1.07-.973 0-.48-.376-.885-.894-.963L7.58 5.67c-.122-.019-.212-.115-.212-.23 0-.127.115-.23.253-.23H8.7a.42.42 0 0 1 .356.185c.11.178.359.238.559.134.196-.104.261-.33.147-.51-.217-.341-.625-.557-1.062-.557h-.11c0-.204-.184-.371-.408-.371-.225 0-.409.167-.409.371h-.155c-.592 0-1.07.439-1.07.974 0 .48.376.884.895.962l1.339.205a.239.239 0 0 1 .212.23c0 .126-.114.23-.253.23H7.663a.419.419 0 0 1-.355-.185.43.43 0 0 0-.56-.134c-.195.104-.26.33-.146.509.216.342.624.557 1.061.557h.11c0 .205.184.372.409.372.224 0 .408-.167.408-.372Z" />
                                    <circle cx="9" cy="9" r="8.5" stroke="#B9B9B9" />
                                </svg>
                            </a>
                        </div> -->
                    </div>
                </div>
                <div class="body-article">
                    <p>{{articulo.contenido}}</p>
                </div>
                <div class="footer-article">
                    <div class="social-icons">
                        <a @click="articulo.isLike?quitarLike(index,articulo.id):darLike(index,articulo.id)" alt="Like Icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" fill="none"
                                viewBox="0 0 10 9">
                                <path :fill="articulo.isLike?'#f1928d ':'#B9B9B9'"
                                    d="M7.29 0a2.738 2.738 0 0 0-1.33.366 2.616 2.616 0 0 0-.96.96 2.616 2.616 0 0 0-.96-.96A2.738 2.738 0 0 0 2.71 0 2.876 2.876 0 0 0 .75.878a2.678 2.678 0 0 0-.748 1.956c0 2.723 4.563 5.868 4.757 6.002L5 9l.24-.164c.195-.133 4.758-3.28 4.758-6.002A2.678 2.678 0 0 0 9.25.878 2.876 2.876 0 0 0 7.29 0Z" />
                            </svg>
                            <span>{{articulo.likes}} </span>
                        </a>
                        <a href="#" alt="Comment Icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" fill="none"
                                viewBox="0 0 10 9">
                                <path fill="#B9B9B9"
                                    d="M5 0C2.243 0 0 2.019 0 4.5S2.243 9 5 9h5V4.5C10 2.019 7.757 0 5 0Zm4.167 8.25H5C2.703 8.25.833 6.568.833 4.5S2.703.75 5 .75c2.298 0 4.167 1.682 4.167 3.75v3.75ZM5.625 4.5c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Zm2.083 0c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Zm-4.166 0c0 .31-.28.563-.625.563s-.625-.252-.625-.563c0-.31.28-.563.625-.563s.625.252.625.563Z" />
                            </svg>
                            <span>{{articulo.comentarios}}</span>
                        </a>
                        <a href="#" alt="Comment Icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" fill="#B9B9B9">
                                <use href="#save"></use>
                            </svg>
                        </a>
                    </div>
                    <div class="info-article">
                        <a href="#" alt="Like Icon">

                            <span>{{articulo.time|formatTime}} read </span>
                        </a>
                        <div class="line"></div>
                        <a href="#" alt="Comment Icon">

                            <span>{{articulo.vistas}} Lecturas</span>
                        </a>
                    </div>

                </div>


            </div>
            <!-- <div class="image-article " :class="visibility===0?'none':''">
                <img  :src="'<?php echo $ref_rel ?>assets/images/'+articulo.img" alt="" srcset="" loading="lazy">
            </div> -->

        </article>
    </section>
   
</main>