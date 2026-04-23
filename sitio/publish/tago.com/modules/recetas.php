<?php
// $CATEGORIAS = file_get_contents($global_apiserver . '/public/blog/articulos/categorias', false, $context_post);
// $CATEGORIAS = json_decode($CATEGORIAS, true)["data"];
// echo "<script>
// 		let categorias = JSON.parse('" . json_encode($CATEGORIAS) . "');
// 	</script>";
// ?>
<style>
  .imagen_receta{
    min-width:100% !important; 
    object-fit: cover;
  }
</style>
<!-- bredcrumb Area Start-->
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
        <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>Deliciosas
                        </h3>
                        <h1>RECETAS
                        </h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                              <li class="breadcrumb-item"><a href="<?=$rel_rel?>inicio">Inicio</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Recetas</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End --> 
  <!-- offer Area Start-->
<section class="offer-area pd-bottom-90" id="vue-container">
    <div class="container p-4 pb-1" style="margin-top: 30px;background: #fff;">
        <div class="row justify-content-center">
            <div class="col-md-12 align-self-center d-contents">
                <div class="single-offer-wrap single-offer-wrap-2" style="background-color: var(--secondary-color);">
                    <a :href="'vista-blog/' + categoria1.NOMBRE" v-bind:title="categoria1.NOMBRE">
                      <img class="bg-img imagen_receta" src="<?php echo $global_public_repo . '/' . $SECCIONES["RECETAS"]["receta1-imagen"][0]; ?>" alt="<?php echo $SECCIONES["RECETAS"]["receta1-titulo"][0]; ?>">
                      <div class="wrap-details">
                          <!-- <h4>Double Cheese</h4> -->
                          <h1><?php echo $SECCIONES["RECETAS"]["receta1-titulo"][0]; ?> </h1>
                          <p class="text-white"><?php echo $SECCIONES["RECETAS"]["receta1-descripcion"][0]; ?></p>
                      </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 align-self-center">
                <div class="single-offer-wrap single-offer-wrap-3" style="background-color: #000;">
                  <a :href="'vista-blog/' + categoria2.NOMBRE" v-bind:title="categoria2.NOMBRE">
                    <img class="bg-img imagen_receta" src="<?php echo $global_public_repo . '/' . $SECCIONES["RECETAS"]["receta2-imagen"][0]; ?>" alt="<?php echo $SECCIONES["RECETAS"]["receta2-titulo"][0]; ?>">
                    <div class="wrap-details text-center">
                        <h3><?php echo $SECCIONES["RECETAS"]["receta2-titulo"][0]; ?></h3>
                        <span><?php echo $SECCIONES["RECETAS"]["receta2-descripcion"][0]; ?></span>
                    </div>
                  </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 align-self-center">
                <div class="single-offer-wrap single-offer-wrap-4" style="background-color: #000;">
                  <a :href="'vista-blog/' + categoria3.NOMBRE" v-bind:title="categoria3.NOMBRE">
                    <img class="bg-img imagen_receta" src="<?php echo $global_public_repo . '/' . $SECCIONES["RECETAS"]["receta3-imagen"][0]; ?>" alt="<?php echo $SECCIONES["RECETAS"]["receta3-titulo"][0]; ?>">
                    <div class="wrap-details text-center">
                        <h3>
                          <span><?php echo $SECCIONES["RECETAS"]["receta3-titulo"][0]; ?></span>
                          <!-- FREE ON KFC -->
                        </h3>
                        <span class="text-white" style="font-size: 24px;"><?php echo $SECCIONES["RECETAS"]["receta3-descripcion"][0]; ?></span>
                    </div>
                  </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 align-self-center">
                <div class="single-offer-wrap single-offer-wrap-3" style="background: #000">
                  <a :href="'vista-blog/' + categoria4.NOMBRE" v-bind:title="categoria4.NOMBRE">
                    <img class="bg-img imagen_receta" src="<?php echo $global_public_repo . '/' . $SECCIONES["RECETAS"]["receta4-imagen"][0]; ?>" alt="<?php echo $SECCIONES["RECETAS"]["receta4-titulo"][0]; ?>">
                    <div class="wrap-details text-center">
                        <!-- <h5>Test with</h5> -->
                        <h3><?php echo $SECCIONES["RECETAS"]["receta4-titulo"][0]; ?></h3>
                        <span><?php echo $SECCIONES["RECETAS"]["receta4-descripcion"][0]; ?></span>
                    </div>
                  </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- offer Area End --> 
    <!-- testimonial Area Start-->
    <section class="testimonial-area text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-10">
                    <div class="testimonial-slider owl-carousel">
                        <div class="item">
                            <div class="testimonial-wrap">
                                <p>“Cocinar en casa nunca había sido tan fácil y tan rico. Con Tago tengo mi comida lista en minutos. Fácil, rico y rápido.”</p>
                                <h3>Julia Rios
                                </h3>
                                <h6>CMO de Ingenia</h6>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimonial-wrap">
                                <p>“We have no regrets! I don't know what else to say. It really saves me time and effort. Food is exactly what our business has been lacking”</p>
                                <h3>Davis J. Rulia
                                </h3>
                                <h6>Food Bloger</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial Area End -->