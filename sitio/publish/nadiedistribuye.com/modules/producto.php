<div class="content-area" id="app-producto">
  <main id="main" class="site-main ">
    <div class="product">
      <div class="container">
        <div class="row">
          <div class="col-md-5 woocommerce-product-gallery woocommerce-product-gallery--with-images images">
            <figure class="woocommerce-product-gallery__wrapper pt-8 mb-0">
              <div class="js-slick-carousel u-slick" data-pagi-classes="text-center u-slick__pagination my-4">
                <div class="js-slide">
                  <img v-if="detalles_producto.IMAGEN" :src="ruta_a_imagen(detalles_producto.IMAGEN)" alt="Image Description" class="mx-auto img-fluid w-50 h-50">
                  <img v-else src="<?php echo $ref_rel;?>/assets/images/no-image.png" alt="Image Description" class="mx-auto img-fluid w-50 h-50">

                </div>
              </div>
            </figure>
          </div>
          <div class="col-md-7 pl-0 summary entry-summary border-left">
            <div class="row">
              <div class="col-7">
                <div class="space-top-2 px-4 px-xl-7 border-bottom pb-1">
                  <h1 class="product_title entry-title font-size-7 mb-3">
                    {{detalles_producto.NOMBRE_PRODUCTO}}
                  </h1>
                  <div class="px-4 px-xl-7 pb-3 d-flex align-items-center">
                    <ul class="list-unstyled nav">
                      <div v-for="(categorias, index) in categorias_producto" :key="index">
                        <li class="mr-6">
                          <span class="badge badge-dark">
                            {{categorias.NOMBRE_CORTO_CATEGORIA}}
                          </span>
                        </li>
                      </div>
                    </ul>
                  </div>
                  <div class="font-size-2 mb-4">
                    <span class="ml-3 font-weight-medium">SKU
                    <span class="ml-2 text-gray-600">{{detalles_producto.SKU}}</span>
                  </div>
                  <div class="font-size-2 mb-4">
                    <span class="ml-3 font-weight-medium">Descripción:</span>
                    <span class="ml-2 text-gray-600">{{detalles_producto.DESCRIPCION}} </span>
                  </div>
                  <p class="price font-size-22 font-weight-medium mb-3 pl-12">
                    <span class="woocommerce-Price-amount amount">
                      <span class="woocommerce-Price-currencySymbol">$</span>{{detalles_producto.PRECIO_REFERENCIA}} </span>
                  </p>
                  
                  
                </div>
              </div>
              <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
              <div class="col-5 d-flex align-items-center text center">
                <form class="cart d-md-flex align-items-center" method="post" enctype="multipart/form-data">
                  <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                      <div class="quantity mb-4 mb-md-0 d-flex align-items-center">
                        <div class="border px-3 width-120">
                          <div class="js-quantity">
                            <div class="d-flex align-items-center">
                              <label class="screen-reader-text sr-only">Quantity</label>
                              <a class="js-minus text-dark" href="javascript:;" v-on:click="cambiar_cantidad(-1)">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                  width="10px" height="1px">
                                  <path fill-rule="evenodd" fill="rgb(22, 22, 25)"
                                    d="M-0.000,-0.000 L10.000,-0.000 L10.000,1.000 L-0.000,1.000 L-0.000,-0.000 Z"></path>
                                </svg>
                              </a>
                              <input type="number" class="input-text qty text js-result form-control text-center border-0"
                                step="1" min="1" max="100" name="cantidad" title="Qty" v-model="cantidad">
                              <a class="js-plus text-dark" href="javascript:;" v-on:click="cambiar_cantidad(1)">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                  width="10px" height="10px">
                                  <path fill-rule="evenodd" fill="rgb(22, 22, 25)"
                                    d="M10.000,5.000 L6.000,5.000 L6.000,10.000 L5.000,10.000 L5.000,5.000 L-0.000,5.000 L-0.000,4.000 L5.000,4.000 L5.000,-0.000 L6.000,-0.000 L6.000,4.000 L10.000,4.000 L10.000,5.000 Z">
                                  </path>
                                </svg>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 d-flex justify-content-center">
                    <button type="button" name="add-to-cart" value="7145" class="btn btn-dark border-0 rounded-0 p-3 min-width-250 ml-md-4 single_add_to_cart_button button alt mt-2" v-on:click="agregar_carrito({ID_PRODUCTO: id_producto, CANTIDAD: cantidad})">Agregar al carrito</button>
                    </div>
                  </div>
                  
                </form>
              </div>
              <?php endif; ?>
              
            </div>
            
            <!-- opcciones de usuario -->
            <div id="ProductDetails" class="">
              <div class="border-top border-bottom">
                <ul class="container tabs wc-tabs nav justify-content-md-center flex-nowrap flex-md-wrap overflow-auto overflow-md-visble">
                  <!-- <li class="flex-shrink-0 flex-md-shrink-1 nav-item">
                    <a class="nav-link py-4 font-weight-medium" href="#Description"> Descripcion </a>
                  </li> -->
                  <li class="flex-shrink-0 flex-md-shrink-1 nav-item active">
                    <a class="nav-link py-4 font-weight-medium" href="#ProductDetails" style="color: #000; font-size: 1.3em;"> Detalles del libro</a>
                  </li>
                  <!-- descomentar para porder clickear y llegar a la seccionde review -->
                  <!-- <li class="flex-shrink-0 flex-md-shrink-1 nav-item">
                    <a class="nav-link py-4 font-weight-medium" href="#ProductReviews"> Reviews (0) </a>
                  </li> -->
                </ul>
              </div>
              <div class="tab-content font-size-2 container">
                <div class="row">
                  <div class="col-xl-8 offset-xl-2">
                    <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content wc-tab pt-3">
                      <div class="table-responsive mb-4">
                        <table class="table table-hover table-borderless">
                          <tbody>
                            <tr v-for="(caracteristica, index) in caracteristicas_producto" :key="index">
                              <th class="px-4 px-xl-5">{{ caracteristica.CARACTERISTICA }}: </th>
                              <td>{{ caracteristica.DETALLE }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="js-scroll-nav mb-10">
        <div class="woocommerce-tabs wc-tabs-wrapper  2 mx-lg-auto">
          <!-- <div id="Description" class="">
            <div class="border-top border-bottom">
              <ul
                class="container tabs wc-tabs nav justify-content-md-center flex-nowrap flex-md-wrap overflow-auto overflow-md-visble">
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item active">
                  <a class="nav-link py-4 font-weight-medium active" href="#Description"> Descripcion </a>
                </li>
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item ">
                  <a class="nav-link py-4 font-weight-medium " href="#ProductDetails"> Detalles De Producto</a>
                </li>
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item">
                  <a class="nav-link py-4 font-weight-medium" href="#ProductReviews"> Reviews (0) </a>
                </li>
              </ul>
            </div>
            <div class="tab-content font-size-2 container">
              <div class="row">
                <div class="col-xl-8 offset-xl-2">
                  <div
                    class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content wc-tab pt-9">
                    <p>{{detalles_producto.DESCRIPCION}}</p>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
          
          <!-- seccion para ver y dejar review -->
          <!-- <div id="ProductReviews" class="">
            <div class="border-top border-bottom">
              <ul
                class="container tabs wc-tabs nav justify-content-md-center flex-nowrap flex-md-wrap overflow-auto overflow-md-visble">
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item">
                  <a class="nav-link py-4 font-weight-medium" href="#Description"> Description </a>
                </li>
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item">
                  <a class="nav-link py-4 font-weight-medium" href="#ProductDetails"> Product Details </a>
                </li>
                <li class="flex-shrink-0 flex-md-shrink-1 nav-item active">
                  <a class="nav-link py-4 font-weight-medium active" href="#ProductReviews"> Reviews (0) </a>
                </li>
              </ul>
            </div>
            <div class="tab-content font-size-2 container">
              <div class="row">
                <div class="col-xl-8 offset-xl-2">
                  <div
                    class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content wc-tab pt-9">
                    <h4 class="font-size-3">Customer Reviews </h4>
                    <div class="row mb-8">
                      <div class="col-md-6 mb-6 mb-md-0">
                        <div class="d-flex  align-items-center mb-4">
                          <span class="font-size-15 font-weight-bold">4.6</span>
                          <div class="ml-3 h6 mb-0">
                            <span class="font-weight-normal">3,714 reviews</span>
                            <div class="text-yellow-darker">
                              <small class="fas fa-star"></small>
                              <small class="fas fa-star"></small>
                              <small class="fas fa-star"></small>
                              <small class="fas fa-star"></small>
                              <small class="far fa-star"></small>
                            </div>
                          </div>
                        </div>
                        <div class="d-md-flex">
                          <button type="button" class="btn btn-outline-dark rounded-0 px-5 mb-3 mb-md-0">See all
                            reviews</button>
                          <button type="button" class="btn btn-dark ml-md-3 rounded-0 px-5">Write a review</button>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <ul class="list-unstyled pl-xl-4">
                          <li class="py-2">
                            <a class="row align-items-center mx-gutters-2 font-size-2" href="javascript:;">
                              <div class="col-auto">
                                <span class="text-dark">5 stars</span>
                              </div>
                              <div class="col px-0">
                                <div class="progress bg-white-100" style="height: 7px;">
                                  <div class="progress-bar bg-yellow-darker" role="progressbar" style="width: 100%;"
                                    aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                              <div class="col-2">
                                <span class="text-secondary">205</span>
                              </div>
                            </a>
                          </li>
                          <li class="py-2">
                            <a class="row align-items-center mx-gutters-2 font-size-2" href="javascript:;">
                              <div class="col-auto">
                                <span class="text-dark">4 stars</span>
                              </div>
                              <div class="col px-0">
                                <div class="progress bg-white-100" style="height: 7px;">
                                  <div class="progress-bar bg-yellow-darker" role="progressbar" style="width: 53%;"
                                    aria-valuenow="53" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                              <div class="col-2">
                                <span class="text-secondary">55</span>
                              </div>
                            </a>
                          </li>
                          <li class="py-2">
                            <a class="row align-items-center mx-gutters-2 font-size-2" href="javascript:;">
                              <div class="col-auto">
                                <span class="text-dark">3 stars</span>
                              </div>
                              <div class="col px-0">
                                <div class="progress bg-white-100" style="height: 7px;">
                                  <div class="progress-bar bg-yellow-darker" role="progressbar" style="width: 20%;"
                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                              <div class="col-2">
                                <span class="text-secondary">23</span>
                              </div>
                            </a>
                          </li>
                          <li class="py-2">
                            <a class="row align-items-center mx-gutters-2 font-size-2" href="javascript:;">
                              <div class="col-auto">
                                <span class="text-dark">2 stars</span>
                              </div>
                              <div class="col px-0">
                                <div class="progress bg-white-100" style="height: 7px;">
                                  <div class="progress-bar bg-yellow-darker" role="progressbar" style="width: 0%;"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                              <div class="col-2">
                                <span class="text-secondary">0</span>
                              </div>
                            </a>
                          </li>
                          <li class="py-2">
                            <a class="row align-items-center mx-gutters-2 font-size-2" href="javascript:;">
                              <div class="col-auto">
                                <span class="text-dark">1 stars</span>
                              </div>
                              <div class="col px-0">
                                <div class="progress bg-white-100" style="height: 7px;">
                                  <div class="progress-bar bg-yellow-darker" role="progressbar" style="width: 1%;"
                                    aria-valuenow="1" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                              <div class="col-2">
                                <span class="text-secondary">4</span>
                              </div>
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                    <h4 class="font-size-3 mb-8">1-5 of 44 reviews</h4>
                    <ul class="list-unstyled mb-8">
                      <li class="mb-4 pb-5 border-bottom">
                        <div class="d-flex align-items-center mb-3">
                          <h6 class="mb-0">Amazing Story! You will LOVE it</h6>
                          <div class="text-yellow-darker ml-3">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="far fa-star"></small>
                          </div>
                        </div>
                        <p class="mb-4 text-lh-md">Such an incredibly complex story! I had to buy it because there was a
                          waiting list of 30+ at the local library for this book. Thrilled that I made the purchase</p>
                        <div class="text-gray-600 mb-4">Staci, February 22, 2020 </div>
                        <ul class="nav">
                          <li class="mr-7">
                            <a href="#" class="text-gray-600 d-flex align-items-center">
                              <i class="text-dark font-size-5 flaticon-like-1"></i>
                              <span class="ml-2">90</span>
                            </a>
                          </li>
                          <li class="mr-7">
                            <a href="#" class="text-gray-600 d-flex align-items-center">
                              <i class="text-dark font-size-5 flaticon-dislike"></i>
                              <span class="ml-2">10</span>
                            </a>
                          </li>
                          <li class="mr-7">
                            <a href="#" class="text-gray-600 d-flex align-items-center">
                              <i class="text-dark font-size-5 flaticon-flag"></i>
                            </a>
                          </li>
                        </ul>
                      </li>
                    </ul>
                    <div>
                      <h4 class="font-size-3 mb-4">Write a Review</h4>
                      <div class="d-flex align-items-center mb-6">
                        <h6 class="mb-0">Select a rating(required)</h6>
                        <div class="text-yellow-darker ml-3 font-size-4">
                          <small class="far fa-star"></small>
                          <small class="far fa-star"></small>
                          <small class="far fa-star"></small>
                          <small class="far fa-star"></small>
                          <small class="far fa-star"></small>
                        </div>
                      </div>
                      <div class="js-form-message form-group mb-4">
                        <label for="descriptionTextarea" class="form-label text-dark h6 mb-3">Details please! Your
                          review helps other shoppers.</label>
                        <textarea class="form-control rounded-0 p-4" rows="7" id="descriptionTextarea"
                          placeholder="What did you like or dislike? What should other shoppers know before buying?"
                          required="" data-msg="Please enter your message." data-error-class="u-has-error"
                          data-success-class="u-has-success"></textarea>
                      </div>
                      <div class="form-group mb-5">
                        <label for="inputCompanyName" class="form-label text-dark h6 mb-3">Add a title</label>
                        <input type="text" class="form-control rounded-0 px-4" name="companyName" id="inputCompanyName"
                          placeholder="3000 characters remaining" aria-label="3000 characters remaining">
                      </div>
                      <div class="d-flex">
                        <button type="submit" class="btn btn-dark btn-wide rounded-0 transition-3d-hover">Submit
                          Review</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
        </div>
      </div>
      <!-- buena seccion para productos relacionados -->
      <!-- <section class="space-bottom-3">
        <div class="container">
          <header class="mb-5 d-md-flex justify-content-between align-items-center">
            <h2 class="font-size-7 mb-3 mb-md-0">Customers Also Considered</h2>
          </header>
          <div class="js-slick-carousel products no-gutters border-top border-left border-right" data-arrows-classes="u-slick__arrow u-slick__arrow-centered--y" data-arrow-left-classes="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left ml-lg-n10" data-arrow-right-classes="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right mr-lg-n10" data-slides-show="5" data-responsive="[{
                               &quot;breakpoint&quot;: 1500,
                               &quot;settings&quot;: {
                                 &quot;slidesToShow&quot;: 4
                               }
                            },{
                               &quot;breakpoint&quot;: 1199,
                               &quot;settings&quot;: {
                                 &quot;slidesToShow&quot;: 3
                               }
                            }, {
                               &quot;breakpoint&quot;: 992,
                               &quot;settings&quot;: {
                                 &quot;slidesToShow&quot;: 2
                               }
                            }, {
                               &quot;breakpoint&quot;: 554,
                               &quot;settings&quot;: {
                                 &quot;slidesToShow&quot;: 2
                               }
                            }]">
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img1-4.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Paperback</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">Think Like a Monk: Train Your Mind for Peace and Purpose Everyday</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Jay Shetty</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img2-4.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Kindle Edition</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">The Overdue Life of Amy Byler</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Kelly Harms</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img3-4.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Paperback</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">All You Can Ever Know: A Memoir</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Jay Shetty</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img4-4.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Kindle Edition</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">The Last Sister (Columbia River Book 1)</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Kelly Harms</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img5-1.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Paperback</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">Think Like a Monk: Train Your Mind for Peace and Purpose Everyday</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Jay Shetty</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img6-4.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Kindle Edition</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">The Overdue Life of Amy Byler</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Kelly Harms</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img7-1.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Paperback</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">All You Can Ever Know: A Memoir</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Jay Shetty</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product__inner overflow-hidden p-3 p-md-4d875">
                <div class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                  <div class="woocommerce-loop-product__thumbnail">
                    <a href="single-product-v3-1.html" class="d-block">
                      <img src="<?php echo $ref_rel ?>assets/images/120x180/img8-1.jpg" class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" alt="image-description">
                    </a>
                  </div>
                  <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate">
                      <a href="single-product-v3-1.html">Kindle Edition</a>
                    </div>
                    <h2 class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                      <a href="single-product-v3-1.html">The Last Sister (Columbia River Book 1)</a>
                    </h2>
                    <div class="font-size-2  mb-1 text-truncate">
                      <a href="../others/authors-single.html" class="text-gray-700">Kelly Harms</a>
                    </div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                      <span class="woocommerce-Price-amount amount">
                        <span class="woocommerce-Price-currencySymbol">$</span>29 </span>
                    </div>
                  </div>
                  <div class="product__hover d-flex align-items-center">
                    <a href="single-product-v3-1.html" class="text-uppercase text-dark h-dark font-weight-medium mr-auto">
                      <span class="product__add-to-cart">ADD TO CART</span>
                      <span class="product__add-to-cart-icon font-size-4">
                        <i class="flaticon-icon-126515"></i>
                      </span>
                    </a>
                    <a href="single-product-v3-1.html" class="mr-1 h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-switch"></i>
                    </a>
                    <a href="single-product-v3-1.html" class="h-p-bg btn btn-outline-primary border-0">
                      <i class="flaticon-heart"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section> -->
    </div>
  </main>
</div>