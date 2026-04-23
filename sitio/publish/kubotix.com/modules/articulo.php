<style>
    .page-title-area {
    background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["Blog"]["imagen-header-articulos"][0]; ?>);
    background-position-y: 0%;
    padding-bottom: 70px !important;
    }
    .d-inline a{
        color: white !important;
        font-size: 1.8em;
    }
    .blog-details-area{
        padding-top: 4vh;
    }
    h1  {
        font-family: montserrat;
    }
    h2  {
        font-family: montserrat;
    }
</style>

<div id="vue-content">
    <div class="page-title-area">
        <div class="container">
            <div class="content text-center">
                <h1 class="montserrat-font text-white">{{datos_generales.TITULO_ARTICULO}}</h1>
                <ul class="list-unstyled">
                    <li class="d-inline">
                        <a href="<?=$ref_rel;?>blog"><i class="fa-solid fa-circle-arrow-left"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="blog-details-area pb-90" >
        <div class="container">
            <div class="row justify-content-center gx-xl-5">
                <div class="col-lg-12">
                    <div class="blog-description mb-50">
                        <article class="item-single">
                            <div class="content">
                                
                                 <ul class="info-list">
                                    <li><i class="far fa-calendar-alt"></i>{{datos_generales.FECHA_PUBLICACION}}</li>
                                    <li><i class="fas fa-user"></i>{{datos_generales.AUTOR_ARTICULO}}</li>
                                    <li><i class="fas fa-tag"></i>{{datos_generales.CATEGORIA}}</li>
                                </ul>
                                <!-- <h3 class="title montserrat-font">
                                    <a>
                                        Most Suited For You to Get a personalized Quotation.
                                    </a>
                                </h3> -->
                                <div v-for="s in secciones">
                                    <div v-html="s.VALUE">

                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
