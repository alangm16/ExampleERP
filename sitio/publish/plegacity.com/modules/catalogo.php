<?php
    $data = array(
        'b'=>$_REQUEST["b"],
        'c'=>$_REQUEST["c"],
        'p1'=>$_REQUEST["p1"],
        'p2'=>$_REQUEST["p2"]
    );
    $opts = [
        "http" => [
          "method" => "GET",
          "header" => 
          "token: 9617cd395653f9263eee0587877bd53d \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $reponse = file_get_contents($global_apiserver.'/public/ecommerce/buscar/?'.http_build_query($data), false, $context);
    $RESULTADOS = json_decode($reponse, true)["data"];


    $precio_min = $PRECIO_MAX_MIN["MIN"];
    $precio_max = $PRECIO_MAX_MIN["MAX"];


    if ($_REQUEST["p1"] != "" && $_REQUEST["p2"] != "") {
        
        if ($_REQUEST["p1"] != "") {
            $precio_min = $_REQUEST["p1"];
            
        }

        if ($_REQUEST["p2"] != "") {
            $precio_max = $_REQUEST["p2"];
        }
        echo "<script type = 'text/javascript'>
        $(document).ready(function(){
         $('#price-range').slider( 'option', 'min',0);
         $('#price-range').slider( 'option', 'max',3500);
         $('#price-range').slider( 'option', 'values', [ ".$precio_min.",".$precio_max." ] )
         $('#price-amount').val( 'Precio: ' + '$' + $('#price-range').slider( 'values', 0 ) +' - $' + $('#price-range').slider('values', 1 ) );
     });</script>";

    
    }
    
?>


<!--====================  breadcrumb area ====================-->

<div class="breadcrumb-area section-space--breadcrumb"  style="padding-top: 110px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <!--=======  breadcrumb wrapper  =======-->

                <div class="breadcrumb-wrapper">
                    <h3 class="page-title" style="margin-top:40px">Catálogo</h3>
                    <ul class="breadcrumb-list">
                        <li><a href="#">Inicio</a></li>
                        <li class="active">Tienda</li>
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
    <!--=======  shop page area  =======-->

    <div class="shop-page-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 order-2 order-lg-1">
                    <!--=======  shop sidebar wrapper  =======-->

                    <div ng-controller="catalogo_controller" class="shop-sidebar-wrapper">


                        <!--=======  single sidebar widget  =======-->

                        <div class="single-sidebar-widget"  ng-init="init();">
                            <h2 class="single-sidebar-widget__title">Filtrar por precio</h2>
                            <div class="sidebar-price">
                                <div id="price-range"></div>
                                <div class="output-wrapper">
                                    <input type="text" id="price-amount" class="price-amount"readonly>
                                    <button type="submit"  ng-click="reelanzar_busqueda();">Filtrar</button>
                                </div>
                            </div>
                        </div>

                        <!--=======  End of single sidebar widget  =======-->

                        <!--=======  single sidebar widget  =======-->

                        <div class="single-sidebar-widget">
                            <h2 class="single-sidebar-widget__title">Categorías</h2>

                            <!--<ul class="single-sidebar-widget__dropdown" id="single-sidebar-widget__dropdown">
                                <li class="has-children"><a href="shop-left-sidebar.html">Bathroom</a>
                                    <ul class="sub-menu">
                                        <li><a href="shop-left-sidebar.html">Bathroom Accessories</a></li>
                                        <li><a href="shop-left-sidebar.html">Bathroom Storage</a></li>
                                        <li><a href="shop-left-sidebar.html">Bathroom Textiles</a></li>
                                    </ul>
                                </li>
                                <li class="has-children"><a href="shop-left-sidebar.html">Bedroom</a>
                                    <ul class="sub-menu">
                                        <li><a href="shop-left-sidebar.html">Bedroom Lighting</a></li>
                                        <li><a href="shop-left-sidebar.html">Bedroom Textiles & Rugs</a></li>
                                        <li><a href="shop-left-sidebar.html">Beds</a></li>
                                        <li><a href="shop-left-sidebar.html">Wardrobes</a></li>
                                    </ul>
                                </li>
                                <li class="has-children"><a href="shop-left-sidebar.html">Dining Room</a>
                                    <ul class="sub-menu">
                                        <li><a href="shop-left-sidebar.html">Dining Chairs</a></li>
                                        <li><a href="shop-left-sidebar.html">Dining sets</a></li>
                                        <li><a href="shop-left-sidebar.html">Dining Tables</a></li>
                                        <li><a href="shop-left-sidebar.html">Stools & Benches</a></li>
                                    </ul>
                                </li>
                                <li class="has-children"><a href="shop-left-sidebar.html">Living Room</a>
                                    <ul class="sub-menu">
                                        <li><a href="shop-left-sidebar.html">Armchairs</a></li>
                                        <li><a href="shop-left-sidebar.html">Cabinets</a></li>
                                        <li><a href="shop-left-sidebar.html">Chairs</a></li>
                                        <li><a href="shop-left-sidebar.html">Decorative Lighting</a></li>
                                        <li><a href="shop-left-sidebar.html">Footstools</a></li>
                                        <li><a href="shop-left-sidebar.html">Living Room Lighting</a></li>
                                        <li><a href="shop-left-sidebar.html">Sofas</a></li>
                                    </ul>
                                </li>-->
                            <ul class="single-sidebar-widget__dropdown" id="single-sidebar-widget__dropdown">
                                <?php
                                    
                                    for ($i=0; $i < count($CATEGORIAS) ; $i++) {
                                        
                                        $selected = "";
                                        if ($_REQUEST["c"] == $CATEGORIAS[$i]["CATEGORIA"]) {
                                            
                                            $selected = "checked";
                                            
                                    }
                                    echo '<li><label style="line-height: 1; padding: 10px 5px" ><input  ng-click="cambiar_categoria(\''.$CATEGORIAS[$i]["CATEGORIA"].'\');" type="checkbox" id="chk-categorias" value="'.$CATEGORIAS[$i]["CATEGORIA"].'" name="cate" '.$selected .'> '.$CATEGORIAS[$i]["CATEGORIA"].'</label></li>';
                                }
                                
                                ?>
                            </ul>
                        </div>

                        <!--=======  End of single sidebar widget  =======-->

                        <!--=======  single sidebar widget  =======-->


                        <!-- Filtro por marca ha sido comentado
                        <div class="single-sidebar-widget">
                            <h2 class="single-sidebar-widget__title">Filter By Brand</h2>
                            <ul class="single-sidebar-widget__dropdown">
                                <li><a href="shop-left-sidebar.html">Alexa</a></li>
                                <li><a href="shop-left-sidebar.html">Benington</a></li>
                                <li><a href="shop-left-sidebar.html">Candice</a></li>
                                <li><a href="shop-left-sidebar.html">Juliet Rowley</a></li>
                                <li><a href="shop-left-sidebar.html">Olivia Shayn</a></li>
                                <li><a href="shop-left-sidebar.html">Sarah Stencil</a></li>
                            </ul>
                        </div>-->

                        <!--=======  End of single sidebar widget  =======-->
                    </div>

                    <!--=======  End of shop sidebar wrapper  =======-->
                </div>

                <div class="col-lg-9 order-1 order-lg-2">
                    <!--=======  shop content wrapper  =======-->

                    <div class="shop-content-wrapper">

                        <!--=======  shop header wrapper  =======-->

                        <div class="shop-header">
                            <div class="row align-items-center">
                                <div class="col-sm-6 col-12">
                                    <!--=======  header left content  =======-->

                                    <div class="shop-header__left">
                                        <p class="result-text d-inline-block mb-0">Mostrando <?php echo count($RESULTADOS) ?> resultados</p>
                                        <div class="view-mode-icons d-inline-block">
                                            <a href="javascript:void(0)" class="active" data-tippy="Grid" data-target="grid" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder"><i class="fa fa-th"></i></a>
                                            <a href="javascript:void(0)" data-target="list" data-tippy="List" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder"><i class="fa fa-list"></i></a>
                                        </div>
                                    </div>

                                    <!--=======  End of header left content  =======-->
                                </div>

                                <div class="col-sm-6 col-12">

                                    <!--=======  header right content  =======-->

                                    <div class="shop-header__right d-flex justify-content-start justify-content-sm-end align-items-center">
                                        <div class="grid-view-changer" id="grid-view-changer">
                                            <a href="javascript:void(0)" id="grid-view-change-trigger" data-tippy="Opciones de vista" data-target="grid" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <div class="grid-view-changer__menu" id="grid-view-changer__menu">
                                                <a href="javascript:void(0)" data-target="two-column">2</a>
                                                <a href="javascript:void(0)" data-target="three-column">3</a>
                                                <a href="javascript:void(0)" data-target="four-column">4</a>
                                                <a href="javascript:void(0)" id="grid-view-close-trigger"><i class="fa fa-angle-right"></i></a>
                                            </div>
                                        </div>
                                        <!--<div class="sort-by-dropdown">
                                            <select name="sort-by" id="sort-by" class="nice-select">
                                                <option value="0">Sort By Popularity</option>
                                                <option value="0">Sort By Average Rating</option>
                                                <option value="0">Sort By Newness</option>
                                                <option value="0">Sort By Price: Low to High</option>
                                                <option value="0">Sort By Price: High to Low</option>
                                            </select>
                                        </div>-->
                                    </div>

                                    <!--=======  End of header right content  =======-->

                                </div>
                            </div>
                        </div>

                        <!--=======  End of shop header wrapper  =======-->

                        <!--=======  shop product wrapper  =======-->

                        <div class="shop-product-wrap shop-product-wrap--with-sidebar row grid">
                            <!--=======  grid view product  =======-->
                            <?php foreach($RESULTADOS as $res){
                                echo '
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-custom-sm-6 col-12">
                                        <div class="single-grid-product">
                                            <div class="single-grid-product__image">
                                                
                                                <a href="'.$ref_rel . 'producto/' . $res["PERMALINK"] .'" class="image-wrap" >
                                                    <img src="'.$global_public_repo .'/'.$res["IMAGEN"].'" class="img-fluid" alt="'.$res["ALT_IMAGEN"].'" >
                                                </a>
                                                
                                            </div>
                                            <div class="single-grid-product__content">
                                                <h3 class="title"><a href="'.$ref_rel . 'producto/' . $res["PERMALINK"] .'">'.$res["NOMBRE"].'</a></h3>
                                                <!--<div class="price"><span class="main-price discounted">'.$res["PRECIO_ORIGINAL"].'</span> <span class="discounted-price">'.$res["PRECIO"].'</span>
                                                </div>
                                                <div class="rating">
                                                    <i class="fa fa-star active"></i>
                                                    <i class="fa fa-star active"></i>
                                                    <i class="fa fa-star active"></i>
                                                    <i class="fa fa-star active"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                                <div class="color">
                                                    <ul>
                                                        <li><a class="active" href="#" data-tippy="Black" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker black"></span></a></li>
                                                        <li><a href="#" data-tippy="Blue" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker blue"></span></a></li>
                                                        <li><a href="#" data-tippy="Brown" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker brown"></span></a></li>
                                                    </ul>
                                                </div>-
                                                <a href="#" class="favorite-icon" data-tippy="Add to Wishlist" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder" data-tippy-placement="left">
                                                    <i class="fa fa-heart-o"></i>
                                                    <i class="fa fa-heart"></i>
                                                </a>-->
                                            </div>
                                        </div>
                                        <!--=======  End of grid view product  =======-->

                                        <div class="single-list-product">
                                            <!--=======  list view product  =======-->
                                            <div class="single-list-product__image">
                                                <!--<a href="#" class="favorite-icon" data-tippy="Add to Wishlist" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder" data-tippy-placement="left">
                                                    <i class="fa fa-heart-o"></i>
                                                    <i class="fa fa-heart"></i>
                                                </a>-->

                                                
                                                <a href="'.$ref_rel . 'producto/' . $res["PERMALINK"] .'" class="image-wrap">
                                                    <img src="'.$global_public_repo .'/'.$res["IMAGEN"].'" class="img-fluid" alt="'.$res["ALT_IMAGEN"].'">
                                                    <img src="'.$global_public_repo .'/'.$res["IMAGEN"].'" class="img-fluid" alt="'.$res["ALT_IMAGEN"].'">
                                                </a>
                                            </div>

                                            <div class="single-list-product__content">
                                                <h3 class="title"><a href="'.$ref_rel . 'producto/' . $res["PERMALINK"] .'">'.$res["NOMBRE"].'</a></h3>
                                                <!--<div class="price"><span class="main-price discounted">'.$res["PRECIO_ORIGINAL"].'</span> <span class="discounted-price">'.$res["PRECIO"].'</span></div>
                                                <p class="product-short-desc">'.$res["DESCRIPCION"].'</p>

                                                <div class="color">
                                                    <ul>
                                                        <li><a class="active" href="#" data-tippy="Black" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker black"></span></a></li>
                                                        <li><a href="#" data-tippy="Blue" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker blue"></span></a></li>
                                                        <li><a href="#" data-tippy="Brown" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="roundborder"><span class="color-picker brown"></span></a></li>
                                                    </ul>
                                                </div>

                                                <div class="product-hover-icon-wrapper">
                                                    <span class="single-icon single-icon--quick-view"><a class="cd-trigger" href="#qv-1" data-tippy="Quick View" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme = "sharpborder" ><i class="fa fa-search"></i></a></span>
                                                    <span class="single-icon single-icon--add-to-cart"><a href="#" data-tippy="Add to cart" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme = "sharpborder" ><i class="fa fa-shopping-basket"></i> <span>ADD TO CART</span></a></span>
                                                    <span class="single-icon single-icon--compare"><a href="#" data-tippy="Compare" data-tippy-inertia="true" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme = "sharpborder" ><i class="fa fa-exchange"></i></a></span>
                                                </div>-->
                                            </div>
                                        </div>
                                    </div> 
                                ';}
                            ?>
                             
                            <!--=======  End of list view product  =======-->
                        </div>

                        <!--=======  End of shop product wrapper  =======-->

                        <!--=======  pagination wrapper  =======

                        <div class="pagination-wrapper">
                            <ul>
                                <li class="active"><a href="#">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#">4</a></li>
                                <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>

                        <=======  End of pagination wrapper  =======-->

                    </div>

                    <!--=======  End of shop content wrapper  =======-->
                </div>
            </div>
        </div>
    </div>
</div>
    <!--=======  End of shop page area  =======-->

<!--====================  End of page content wrapper  ====================-->