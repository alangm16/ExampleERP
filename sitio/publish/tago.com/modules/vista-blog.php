<?php
    $filtro = (isset($_GET['filtro']) ? $_GET['filtro'] : "all"); 
    echo "<script>
		let filtro = '".$filtro."';
	</script>";
?> 

<!-- bredcrumb Area Start-->
<section class="breadcrumb-area">
    <div class="banner-bg-img"></div>
    <div class="banner-shape-1"><img src="<?= $ref_rel?>assets/img/banner/shape-1.png" alt="img"></div>
    <div class="banner-shape-2"><img src="<?= $ref_rel?>assets/img/banner/shape-2.png" alt="img"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 align-self-center">
                <div class="banner-inner text-center">
                    <h1 class="mb-4" style="font-size: 110px !important;"><?php echo ($filtro == "all") ? "Recetas" : $filtro ; ?></h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home-1.html">Inicio</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Recetas</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- bredcrumb Area End -->

<!-- blog Area Start-->
<section class="blog-area pd-top-120 pd-bottom-120" id="vue-content1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-12">
                <div class="row ">
                    <div class="col-sm-6 col-xl-4" v-for="articulo in articulos">
                        <div class="single-blog-wrap">
                            <div class="thumb">
                                <img :src="`<?= $global_public_repo ?>/${articulo.IMAGEN}`" alt="img">
                            </div>
                            <div class="wrap-details">
                                <span class="cat">
                                    <span class="date">
                                        <i class="ri-calendar-todo-fill"></i>{{articulo.FECHA_PUBLICACION}}
                                    </span>
                                    <a href="#" class="tag me-0">
                                        <i class="ri-price-tag-3-fill"></i>{{articulo.ETIQUETAS}}
                                    </a>
                                </span>                                
                                <h5><a :href="'<?= $ref_rel ?>receta-individual/'+articulo.PERMALINK">{{articulo.TITULO_ARTICULO}}</a></h5>
                                <div class="wrap-hover-area">
                                    <p> {{articulo.RESUMEN}}
                                    </p>
                                    <a class="link-btn" :href="'<?= $ref_rel ?>' + 'receta-individual/'+articulo.PERMALINK">Leer más</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- blog Area End -->

