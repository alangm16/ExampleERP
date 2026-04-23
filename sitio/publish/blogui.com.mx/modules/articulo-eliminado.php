
<style>
  
@media (max-width: 884px) {
  

  .articulo-borrado {
    width: 99% !important;
    margin: 20px auto 30px auto !important;
    max-width: 100% !important;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 80px;
    line-height: 1.6;  
  }

  .contenido {
    font-size: 15px;
    line-height: 1.7;
    padding: 0 5px;
  }
}

.contenido {
  text-align: justify;
  hyphens: auto;
  word-break: break-word;
  line-height: 1.6;
}
</style>

<main>
  <div class="todo">
    <div class="perfil-titulo" style="z-index: 2;">
      <h1>Eliminado<span>.</span></h1>
      <div class="perfil-separador"></div>
    </div>
    <?php include_once $ref_rel . "menu-lateral.php"; ?>

    <section class="main-articulos" id="appVerEliminado" stlye="">
      <div class="articulo-borrado">
      <div v-if="articulo && Object.keys(articulo).length > 0">
      <div class="article__header">
        <h5 id="tituloArticulo" style="margin-bottom:0; font-family:'Tinos'; ">
          {{ articulo.TITULO }}
        </h5>
        <p id="descripcionArticulo" style="margin-top:5px; font-family:'Tinos'; ">
          {{ descripcionRecortada }}
        </p>
      </div>

      <div class="user-info">
        <div class="user-info__left">
          <p @click="perfilURL(articulo)" style="cursor:pointer">
            <img :src="author.FOTO_PERFIL ? (global_reposerver + '/public/' + author.FOTO_PERFIL) : './assets/images/perfil_cuadrado.svg'"
              alt="Imagen del perfil del usuario"
              style="width: 100%; border-radius: 30px; object-fit: cover;">
          </p>

        </div>
        <div class="user-info__right">
          <h6 class="user_name" style="font-family:'Tinos'; margin-top:0;">
            <a @click="perfilURL(articulo)" 
               style="font-size:17px; text-decoration:none; color:inherit; cursor:pointer; ">
              {{ author.USUARIO }}
              <img v-if="author.INSIGNIA == 1" src="./assets/images/insignia.svg" 
                   alt="Insignia" style="height:22px; margin-left:4px; vertical-align:middle;">
            </a>
            <span style="font-size:11.76px;  margin:0 4px;">•</span>
            <span style="font-size:11.76px; ">{{ articulo.TIEMPO_LECTURA_FORMAT }}</span>
            <span style="font-size:11.76px;  margin:0 4px;">•</span>
            <span style="font-size:11.76px; ">{{ articulo.FECHA_PUBLICACION_FORMAT }}</span>
            <span style="font-size:11.76px;  margin:0 4px;">•</span>
            <span style="font-size:11.76px; color:gray;">{{ articulo.FECHA_MODIFICACION_FORMAT }}</span>
          </h6>
          <p class="user_biografia" style="font-family:'Tinos';">
            {{ author.BIOGRAFIA }}
          </p>
        </div>
      </div>

      <div class="article__separator article_color">
        <div class="article__separator-icons">
          <div class="separator-icon separator-icon-color"></div>
          <div class="separator-icon"></div>
        </div>
      </div>

      <div class="contenido" style="font-family:'inherit';" 
           hyphenate lang="es" id="contenidoArticulo" 
           v-html="articulo.CONTENIDO" data-selectable>
      </div>

      <div class="article__separator article_color">
        <div class="article__separator-icons">
          <div class="separator-icon separator-icon-color"></div>
          <div class="separator-icon"></div>
        </div>
      </div>

      <div style="margin-bottom: 16px; display: flex; justify-content: center;">
        <button id="btn-restaurar" 
                @click="restaurarArticulo" 
                style="display: flex; justify-content: center; align-items: center; gap: 8px; padding: 0 16px; height: 40px; width: 180px; background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122)); border-radius: 20px; border: none; font-weight: 600; color: white; box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px; cursor: pointer; transition: all 0.3s ease; animation: writeButtonPulse 2s ease-in-out infinite;">
          <span style="color: white; font-size: 15px;">Restaurar blogui</span>
        </button>
      </div>
    </div>

    <div v-else style="text-align: center; padding: 40px; font-size: 18px; color: gray;">
      Blogui no encontrado.
    </div>
</div>
    </section>
  </div>
</main>










  
</div>