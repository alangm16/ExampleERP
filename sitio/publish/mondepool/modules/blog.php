<script type="text/javascript">
  <?php
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var global_public_repo = '" . $global_public_repo . "'; ";
  ?>
</script>
<div id="vue-app-blog">
  <section class="page-title-section" id="blog-titulo">
    <div class="container">
      <div class="row">
        <div class="col-xl-12 text-center">
          <h2 class="text-uppercase text-white mrb-10">Blog</h2>
          <ul class="mb-0 justify-content-center">
            <li class="breadcrumb-item"><a href="<?=$ref_rel?>inicio" class="text-white">Inicio</a></li>
            <li class="breadcrumb-item text-primary-color">Blog</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Page Title End -->

  <!-- News Section Start -->
  <section class="pdt-110 pdb-50" v-if="loaded">
    <div class="section-content">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-lg-4 col-xl-4" v-for="a in articulos" :key="a.ID_ARTICULO">
            <div class="news-wrapper mrb-30">
              <div class="news-thumb">
			  	<img :src="'<?php echo $global_public_repo;?>/' + a.IMAGEN" class="img-full" style="height: 222px;" alt="blog">
                <div class="news-date">
                  <div class="entry-date">{{ a.FECHA_PUBLICACION }}</div>
                </div>
              </div>
              <div class="news-description">
                <h5 class="the-title mrb-20" style="height: 80px; font-size:23px"><a :href="`articulos/${a.PERMALINK}`">{{ a.TITULO_ARTICULO }}</a></h5>
                <p class="the-content mrb-0" style="height: 212px;">{{ a.RESUMEN }}</p>
              </div>
              <div class="news-bottom-part">
                <div class="post-author">
               <!--   <div class="author-img">
                    <a>
                      <img src="<?php echo $ref_rel ?>assets/images/testimonials/testimonial-img1.jpg" class="rounded-circle" alt="#">
                    </a>
                  </div> -->
                  <span>By <a class="text-primary-color">{{ a.AUTOR_ARTICULO }}</a></span>
                </div>
                <div class="post-link">
                  <a :href="`articulos/${a.PERMALINK}`" class="link-btn text-primary-color">Leer más</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- News Section End -->

  <!-- Loading Spinner -->
  <section v-else class="text-center">
    <p>Cargando artículos...</p>
  </section>

  <!-- <script src="<?php echo $ref_rel;?>modules/blog.js"></script> -->
</div>
