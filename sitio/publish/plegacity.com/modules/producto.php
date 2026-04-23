<!--====================  breadcrumb area ====================-->

<div class="breadcrumb-area section-space--breadcrumb"  style="padding-top: 110px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <!--=======  breadcrumb wrapper  =======-->

                <div class="breadcrumb-wrapper mt-5">
                    
                    <ul class="breadcrumb-list">
                        <li><a href="<?php echo $ref_rel; ?>">Inicio</a></li>
                        <li class="active">producto</li>
                    </ul>
                </div>

                <!--=======  End of breadcrumb wrapper  =======-->
            </div>
        </div>
    </div>
</div>

<!--====================  End of breadcrumb area  ====================-->

<!--====================  page content wrapper ====================-->

<div class="page-content-wrapper">
    <!--=======  single product slider details area  =======-->

    <div class="single-product-slider-details-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!--=======  product details slider area  =======-->


<?php //var_dump($ECOMMERCE_PRODUCTO ); ?>

                    <div class="product-details-slider-area product-details-slider-area--side-move">

                        

                        <div class="row row-5">
                            <div class="col-md-9 order-1 order-md-2">
                                <div class="big-image-wrapper">
                                    <div class="enlarge-icon">
                                        <a class="btn-zoom-popup" href="javascript:void(0)" data-tippy="Click to enlarge" data-tippy-placement="left" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder"><i class="pe-7s-expand1"></i></a>
                                    </div>
                                    <div class="product-details-big-image-slider-wrapper product-details-big-image-slider-wrapper--side-space theme-slick-slider" data-slick-setting='{
                                        "slidesToShow": 1
                                        "slidesToScroll": 1,
                                        "arrows": false,
                                        "autoplay": false,
                                        "autoplaySpeed": 1000,
                                        "fade": true,
                                        "speed": 100,
                                        "prevArrow": {"buttonClass": "slick-prev", "iconClass": "fa fa-angle-left" },
                                        "nextArrow": {"buttonClass": "slick-next", "iconClass": "fa fa-angle-right" }
                                    }' data-slick-responsive='[
                                        {"breakpoint":1501, "settings": {"slidesToShow": 1, "arrows": false} },
                                        {"breakpoint":1199, "settings": {"slidesToShow": 1, "arrows": false} },
                                        {"breakpoint":991, "settings": {"slidesToShow": 1, "arrows": false, "slidesToScroll": 1} },
                                        {"breakpoint":767, "settings": {"slidesToShow": 1, "arrows": false, "slidesToScroll": 1} },
                                        {"breakpoint":575, "settings": {"slidesToShow": 1, "arrows": false, "slidesToScroll": 1} },
                                        {"breakpoint":479, "settings": {"slidesToShow": 1, "arrows": false, "slidesToScroll": 1} }
                                    ]'>

                                        
                                        
                                        <div class="single-image">
                                            <img src="<?php echo $global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" class="img-fluid" alt="">
                                        </div>

                                        <?php 
                                             for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) {
                                                echo '<div class="single-image">
                                                        <img src="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] .'" class="img-fluid" alt="">
                                                    </div>';
                                             }
                                        ?>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 order-2 order-md-1">
                                <div class="product-details-small-image-slider-wrapper product-details-small-image-slider-wrapper--vertical-space theme-slick-slider" data-slick-setting='{
                                    "slidesToShow": 3,
                                    "slidesToScroll": 1,
                                    "centerMode": false,
                                    "arrows": true,
                                    "vertical": true,
                                    "autoplay": false,
                                    "autoplaySpeed": 1000,
                                    "speed": 100,
                                    "asNavFor": ".product-details-big-image-slider-wrapper",
                                    "focusOnSelect": true,
                                    "prevArrow": {"buttonClass": "slick-prev", "iconClass": "fa fa-angle-up" },
                                    "nextArrow": {"buttonClass": "slick-next", "iconClass": "fa fa-angle-down" }
                                }' data-slick-responsive='[
                                    {"breakpoint":1501, "settings": {"slidesToShow": 3, "arrows": true} },
                                    {"breakpoint":1199, "settings": {"slidesToShow": 3, "arrows": true} },
                                    {"breakpoint":991, "settings": {"slidesToShow": 3, "arrows": true, "slidesToScroll": 1} },
                                    {"breakpoint":767, "settings": {"slidesToShow": 3, "arrows": false, "slidesToScroll": 1, "vertical": false, "centerMode": true} },
                                    {"breakpoint":575, "settings": {"slidesToShow": 2, "arrows": false, "slidesToScroll": 1, "vertical": false, "centerMode": true} },
                                    {"breakpoint":479, "settings": {"slidesToShow": 2, "arrows": false, "slidesToScroll": 1, "vertical": false, "centerMode": true} }
                                ]'>

                                    <div class="single-image">
                                        <img src="<?php echo $global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" class="img-fluid" alt="">
                                    </div>

                                    <?php 

                                        for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) {
                                            echo '<div class="single-image">
                                                    <img src="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] .'" class="img-fluid" alt="aber">
                                                </div>';
                                        }
                                    ?>

                                </div>
                            </div>
                        </div>



                    </div>

                    <!--=======  End of product details slider area  =======-->
                </div>
                <div class="col-lg-6">
                    <!--=======  product details description area  =======-->

                    <div class="product-details-description-wrapper">
                        <h2 class="item-title"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"] ?></h2>
                       

                        <p class="description"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?></p>

                        <!--<div class="product-color">
                            <span class="product-details-title">COLOR: </span>
                            <ul>
                                <li><a class="active" href="#" data-tippy="Black" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker black"></span></a></li>
                                <li><a href="#" data-tippy="Blue" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker blue"></span></a></li>
                                <li><a href="#" data-tippy="Brown" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker brown"></span></a></li>
                            </ul>
                        </div>-->


                       
                        

                        <div class="quick-view-other-info">
                            <!--<div class="other-info-links">
                                <a href="javascript:void(0)"><i class="fa fa-heart-o"></i> ADD TO WISHLIST</a>
                                <a href="javascript:void(0)"><i class="fa fa-exchange"></i> COMPARE</a>
                            </div>-->

                            <!--<div class="product-brand">
                                <a href="shop-left-sidebar.html">
                                    <img src="<?php echo $ref_rel; ?>assets/img/brands/brand-2.png" class="img-fluid" alt="">
                                </a>
                            </div>-->

                            <table>
                                <!-- Se quitaron cosas como la brand ya que el service no las arroja -->
                               <!--  <tr class="single-info">
                                    <td class="quickview-title">Brand: </td>
                                    <td class="quickview-value">BELLE NETWORK</td>
                                </tr> -->
                                <tr class="single-info">
                                    <td class="quickview-title">SKU: </td>
                                    <td class="quickview-value"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["SKU"]; ?></td>
                                </tr>
                                <tr class="single-info">
                                    <td class="quickview-title">Categoria: </td>
                                    <td class="quickview-value">
                                        <a href="#"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></a>
                                        
                                    </td>
                                </tr>
                                <!-- <tr class="single-info">
                                    <td class="quickview-title">Tags: </td>
                                    <td class="quickview-value">
                                        <a href="#">Decor</a>,
                                        <a href="#">Light</a>
                                    </td>
                                </tr> -->
                                <!-- <tr class="single-info">
                                    <td class="quickview-title">Share on: </td>
                                    <td class="quickview-value">
                                        <ul class="quickview-social-icons">
                                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                            <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                                        </ul>
                                    </td>
                                </tr> -->
                            </table>
                        </div>
                    </div>

                    <!--=======  End of product details description area  =======-->
                </div>
            </div>
        </div>
    </div>

    <!--=======  End of single product slider details area  =======-->

    <!--=======  single product description tab area  =======-->

    

    <!--=======  End of single product description tab area  =======-->

    <!--====================  related product slider area ====================-->

    

</div>

<!--====================  End of page content wrapper  ====================