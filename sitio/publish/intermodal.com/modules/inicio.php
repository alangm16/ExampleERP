<?php
$PRODUCTOs_ALL = file_get_contents($global_apiserver . '/public/ecommerce/buscar/', false, $context_post);
$PRODUCTOs_ALL = json_decode($PRODUCTOs_ALL, true)["data"];
$PRODUCTO_COUNT=count($PRODUCTOs_ALL);

?>
  <div class="wrapper">

    <!-- ============================
        Slider
    ============================== -->
    <section id="slider1" class="slider slider-1">
      <div class="owl-carousel thumbs-carousel carousel-arrows" data-slider-id="slider1" data-dots="false" data-autoplay="true" data-nav="true" data-transition="fade" data-animate-out="fadeOut" data-animate-in="fadeIn">
        <div class="slide-item align-v-h bg-overlay">
          <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-1"][0]; ?>" alt="slide img"></div>
          <div class="container">
            <div class="row">
              <div class="col-sm-12 col-md-12 col-lg-8">
                <div class="slide__content">
                  <h2 class="slide__title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-1"][0]; ?></h2>
                  <!-- <p class="slide__desc">Providing flexibile, improved service levels, and accelerated
                    delivery.</p> -->
                  <!-- <a href="#" class="btn btn__white mr-40">Our Services</a>
                  <a class="btn btn__video popup-video" href="https://www.youtube.com/watch?v=nrJtHemSPW4">
                    <div class="video__player">
                      <span class="video__player-animation"></span>
                      <i class="fa fa-play"></i>
                    </div>Our Video!
                  </a>-->
                </div><!-- /.slide-content -->
              </div><!-- /.col-lg-8 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        <div class="slide-item align-v-h bg-overlay">
          <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-2"][0]; ?>" alt="slide img"></div>
          <div class="container">
            <div class="row">
              <div class="col-sm-12 col-md-12 col-lg-8">
                <div class="slide__content">
                  <h2 class="slide__title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-2"][0]; ?></h2>
                  <!-- <p class="slide__desc">Providing flexibile, improved service levels, and accelerated delivery.</p> -->
                  <!--<a href="#" class="btn btn__white mr-40">Get Started</a>
                  <a class="btn btn__video popup-video" href="https://www.youtube.com/watch?v=nrJtHemSPW4">
                    <div class="video__player">
                      <span class="video__player-animation"></span>
                      <i class="fa fa-play"></i>
                    </div>Our Video!
                  </a>-->
                </div><!-- /.slide-content -->
              </div><!-- /.col-lg-8 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        <div class="slide-item align-v-h bg-overlay">
          <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-3"][0]; ?>" alt="slide img"></div>
          <div class="container">
            <div class="row">
              <div class="col-sm-12 col-md-12 col-lg-8">
                <div class="slide__content">
                  <h2 class="slide__title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-3"][0]; ?></h2>
                  <!-- <p class="slide__desc">Providing flexibile, improved service levels, and accelerated
                    delivery.</p> -->
                  <!-- <a href="#" class="btn btn__white mr-40">Our Services</a>
                  <a class="btn btn__video popup-video" href="https://www.youtube.com/watch?v=nrJtHemSPW4">
                    <div class="video__player">
                      <span class="video__player-animation"></span>
                      <i class="fa fa-play"></i>
                    </div>Our Video!
                  </a>-->
                </div><!-- /.slide-content -->
              </div><!-- /.col-lg-8 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        <div class="slide-item align-v-h bg-overlay">
          <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-4"][0]; ?>" alt="slide img"></div>
          <div class="container">
            <div class="row">
              <div class="col-sm-12 col-md-12 col-lg-8">
                <div class="slide__content">
                  <h2 class="slide__title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-4"][0]; ?></h2>
                  <!-- <p class="slide__desc">Providing flexibile, improved service levels, and accelerated delivery.</p> -->
                  <!--<a href="#" class="btn btn__white mr-40">Get Started</a>
                  <a class="btn btn__video popup-video" href="https://www.youtube.com/watch?v=nrJtHemSPW4">
                    <div class="video__player">
                      <span class="video__player-animation"></span>
                      <i class="fa fa-play"></i>
                    </div>Our Video!
                  </a>-->
                </div><!-- /.slide-content -->
              </div><!-- /.col-lg-8 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
      </div><!-- /.carousel -->
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12  d-none d-lg-block">
            <div class="owl-thumbs thumbs-dots" data-slider-id="slider1">
              <!-- <button class="owl-thumb-item">
                <i class="icon-elevator"></i>
                <span>Warehousing <br> Services</span>
              </button> -->
              <!-- <button class="owl-thumb-item">
                <i class="icon-airplane"></i>
                <span>Air Freight<br> Services</span>
              </button> -->
              <!-- <button class="owl-thumb-item">
                <i class="icon-ship"></i>
                <span>Ocean Freight<br> Services</span>
              </button>
              <button class="owl-thumb-item">
                <i class="icon-truck"></i>
                <span>Road Freight<br> Services</span>
              </button> -->
            </div><!-- /.owl-thumbs -->
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.slider -->

    <!-- ========================
      About 4
    =========================== -->
    <section id="about4" class="about about-2 about-4 pb-40">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-7">
            <div class="row heading heading-2">
              <div class="col-sm-12 col-md-12 col-sm-12">
                <h2 class="heading__title"><?php echo $SECCIONES["INICIO"]["Titulo-acerca-de-1"][0]; ?></h2>
                <!-- <h2 class="heading__title">Why JPC Intermodal</h2> -->
              </div><!-- /.col-lg-12 -->
              <!-- <div class="col-sm-12 col-md-5 col-lg-5">
                <div class="carousel owl-carousel carousel-dots" data-slide="1" data-slide-md="1" data-slide-sm="1" data-autoplay="true" data-nav="false" data-dots="true" data-space="0" data-loop="true" data-speed="700">
                  <div class="fancybox-item">
                    <div class="fancybox__icon">
                      <i class="icon-worldwide"></i>
                    </div>--><!-- /.fancybox-icon -->
                    <!-- <div class="fancybox__content">
                      <h4 class="fancybox__title">Our Mission</h4>
                      <p class="fancybox__desc">Utilising latest communications, tracking processing software, and
                        decades of experience.</p>
                    </div>--><!-- /.fancybox-content -->
                  <!-- </div>--><!-- /.fancybox-item -->
                  <!-- <div class="fancybox-item">
                    <div class="fancybox__icon">
                      <i class="icon-transfer"></i>
                    </div>--><!-- /.fancybox-icon -->
                    <!-- <div class="fancybox__content">
                      <h4 class="fancybox__title">Our Vision</h4>
                      <p class="fancybox__desc">The best possible service in the sphere of optimized route of cargo &
                        transportation worldwide.</p>
                    </div>--><!-- /.fancybox-content -->
                  <!-- </div>--><!-- /.fancybox-item -->
                <!-- </div>--><!-- /.carousel -->
              <!-- </div>--><!-- /.col-lg-5 -->
              <div class="col-sm-12 col-md-7 col-lg-12">
                <p class="heading__desc mb-30"><?php echo $SECCIONES["INICIO"]["Texto-acerca-de-1"][0]; ?></p>
                <p><?php echo $SECCIONES["INICIO"]["Texto-acerca-de-2"][0]; ?></p>
                <!--<img src="assets/images/about/singnture.png" alt="singnture" class="signature mb-30">-->
              </div><!-- /.col-lg-7 -->
            </div><!-- /.row -->
          </div><!-- /.col-lg-7 -->
          <div class="col-sm-12 col-md-9 col-lg-5">
            <div class="about__img mb-60">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-acerca-de-1"][0]; ?>" alt="about img" class="img-fluid">
              <!-- <span>More About Us!</span> -->
            </div><!-- /.about-img -->
          </div><!-- /.col-lg-5 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.About 4 -->

    <!-- =========================
       video 1
      =========================== -->
    <!--<section id="video1" class="video video-1 bg-overlay bg-parallax counters-white">
      <div class="bg-img"><img src="assets/images/backgrounds/3.jpg" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <div class="video__btn mb-45">
              <a class="popup-video" href="https://www.youtube.com/watch?4=&v=TKnufs85hXk">
                <span class="video__player-animation"></span>
                <div class="video__player">
                  <i class="fa fa-play"></i>
                </div>
              </a>
            </div>--><!-- /.video -->
         <!-- </div>--><!-- /.col-lg-12 -->
          <!--<div class="col-sm-12 col-md-12 col-lg-5 col-xl-5">
            <div class="heading">
              <span class="heading__subtitle color-white">Your Package, Your Rules</span>
              <h3 class="heading__title color-white">Digital Freight That
                Saves Your Time!</h3>
            </div>--><!-- /.heading -->
          <!--</div>--><!-- /.col-xl-5 -->
          <!--<div class="col-sm-12 col-md-12 col-lg-7 col-xl-6 offset-xl-1">
            <div class="row">
              <div class="col-sm-4 col-md-4 col-lg-4">
                <div class="counter-item">
                  <div class="counter__icon"><i class="icon-worldwide"></i></div>
                  <h4><span class="counter">1,538</span><span>m</span></h4>
                  <p class="counter__desc">Clients Worldwide</p>
                </div>--><!-- /.counter-item -->
              <!--</div>--><!-- /.col-lg-4 -->
              <!--<div class="col-sm-4 col-md-4 col-lg-4">
                <div class="counter-item">
                  <div class="counter__icon"><i class="icon-trolley"></i></div>
                  <h4><span class="counter">5,154</span><span>m</span></h4>
                  <p class="counter__desc">Delivered Goods</p>
                </div>--><!-- /.counter-item -->
              <!--</div>--><!-- /.col-lg-4 -->
              <!--<div class="col-sm-4 col-md-4 col-lg-4">
                <div class="counter-item">
                  <div class="counter__icon"><i class="icon-truck"></i></div>
                  <h4><span class="counter">8,845</span><span>m</span></h4>
                  <p class="counter__desc">Miles Driven</p>
                </div>--><!-- /.counter-item -->
              <!--</div>--><!-- /.col-lg-4 -->
            <!--</div>--><!-- /.row -->
          <!--</div>--><!-- /.col-xl-6 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.video 1 -->

    <!-- ========================
        Request Quote Tabs
    =========================== -->
    <!--<section id="requestQuoteTabs" class="request-quote request-quote-tabs pt-0 bg-gray">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <div class="request__form">
              <nav class="nav nav-tabs">
                <a class="nav__link active" data-toggle="tab" href="#quote">
                  <div class="request__form-header d-flex align-items-center">
                    <i class="icon-box"></i>
                    <h4 class="request__form-title">Request A Quote</h4>
                  </div>--><!-- /.request-form-header -->
                <!--</a>
                <a class="nav__link" data-toggle="tab" href="#track">
                  <div class="request__form-header d-flex align-items-center">
                    <i class="icon-worldwide"></i>
                    <h4 class="request__form-title">Track & Trace</h4>
                  </div>--><!-- /.request-form-header -->
                <!--</a>
              </nav>
              <div class="tab-content">
                <div class="tab-pane fade show active" id="quote">
                  <div class="request__form-body">
                    <div class="row">
                      <div class="col-sm-12 col-md-12 col-lg-8">
                        <div class="row">
                          <div class="col-sm-12 col-md-12 col-lg-12">
                            <h6>Personal Data</h6>
                          </div>--><!-- /.col-lg-12 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                              <input type="text" class="form-control" placeholder="Name">
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                              <input type="email" class="form-control" placeholder="Email">
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                              <input type="text" class="form-control" placeholder="Phone">
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-12 col-md-12 col-lg-12">
                            <h6 class="mt-5">Shipment Data</h6>
                          </div>--><!-- /.col-lg-12 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group form-group-select">
                              <select class="form-control">
                                <option>Freight Type</option>
                                <option>Freight Type 1</option>
                                <option>Freight Type 2</option>
                              </select>
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                              <input type="email" class="form-control" placeholder="City of Departure">
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                              <input type="text" class="form-control" placeholder="Delivery City">
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group form-group-select">
                              <select class="form-control">
                                <option>Incoterms</option>
                                <option>Incoterms 1</option>
                                <option>Incoterms 2</option>
                              </select>
                            </div>
                          </div>--><!-- /.col-lg-6 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4 d-flex">
                            <div class="form-group mr-20">
                              <input type="email" class="form-control" placeholder="Weight">
                            </div>
                            <div class="form-group">
                              <input type="email" class="form-control" placeholder="Height">
                            </div>
                          </div>--><!-- /.col-lg-3 -->
                          <!--<div class="col-sm-6 col-md-4 col-lg-4  d-flex">
                            <div class="form-group mr-20">
                              <input type="email" class="form-control" placeholder="Width">
                            </div>
                            <div class="form-group">
                              <input type="email" class="form-control" placeholder="Length">
                            </div>
                          </div>--><!-- /.col-lg-4 -->
                          <!--<div class="col-sm-12 col-md-12 col-lg-12 d-flex flex-wrap">
                            <div class="form-group input-radio">
                              <label class="label-radio">Fragile
                                <input type="radio" name="radioGroup2" checked="">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Express Delivery
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Insurance
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Packaging
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                          </div>--><!-- /.col-lg-12 -->
                          <!--<div class="col-sm-12 col-md-12 col-lg-12">
                            <button class="btn btn__secondary btn__block">Request A Quote</button>
                          </div>--><!-- /.col-lg-12 -->
                        <!--</div>
                      </div>--><!-- /.col-lg-8 -->
                      <!--<div class="col-sm-12 col-md-12 col-lg-4">
                        <div class="widget widget-help bg-theme">
                          <div class="widget__content">
                            <h5>How Can <br> We Help You!</h5>
                            <p>We understand the importance approaching each work integrally and believe in the power of
                              simple
                              and easy communication.</p>
                            <a href="#" class="btn btn__secondary btn__hover2"><i class="fa fa-envelope"></i>Contact
                              Us</a>
                          </div>--><!-- /.widget-download -->
                        <!--</div>--><!-- /.widget-help -->
                      <!--</div>--><!-- /.col-lg-4 -->
                    <!--</div>--><!-- /.row -->
                  <!--</div>--><!-- /.request-form-body -->
                <!--</div>--><!-- /.tab -->
                <!--<div class="tab-pane fade" id="track">
                  <div class="request__form-body">
                    <div class="row">
                      <div class="col-sm-12 col-md-12 col-lg-8">
                        <div class="row">

                          <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="form-group">
                              <label>Shipment Type</label>
                              <div class="form-group form-group-select">
                                <select class="form-control">
                                  <option>Packaging</option>
                                  <option>Packaging 1</option>
                                  <option>Packaging 2</option>
                                </select>
                              </div>
                            </div>
                          </div>--><!-- /.col-lg-12 -->

                          <!--<div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="form-group">
                              <label>Tracking Number</label>
                              <div class="form-group">
                                <textarea class="form-control" placeholder="You can enter up to a maximum of 10 airway bill numbers for tracking."></textarea>
                              </div>
                            </div>
                          </div>--><!-- /.col-lg-12 -->
                          <!--<div class="col-sm-12 col-md-12 col-lg-12 d-flex flex-wrap">
                            <div class="form-group input-radio">
                              <label class="label-radio">Fragile
                                <input type="radio" name="radioGroup2" checked="">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Express Delivery
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Insurance
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                            <div class="form-group input-radio">
                              <label class="label-radio">Packaging
                                <input type="radio" name="radioGroup2">
                                <span class="radio-indicator"></span>
                              </label>
                            </div>
                          </div>--><!-- /.col-lg-12 -->
                          <!--<div class="col-sm-12 col-md-12 col-lg-12">
                            <button class="btn btn__secondary btn__block">Track & Trace</button>
                          </div>--><!-- /.col-lg-12 -->
                        <!--</div>
                      </div>--><!-- /.col-lg-8 -->
                      <!--<div class="col-sm-12 col-md-12 col-lg-4">
                        <div class="widget widget-help bg-theme">
                          <div class="widget__content">
                            <h5>How Can <br> We Help You!</h5>
                            <p>We understand the importance approaching each work integrally and believe in the power of
                              simple
                              and easy communication.</p>
                            <a href="#" class="btn btn__secondary btn__hover2"><i class="fa fa-envelope"></i>Contact
                              Us</a>
                          </div>--><!-- /.widget-download -->
                        <!--</div>--><!-- /.widget-help -->
                      <!--</div>--><!-- /.col-lg-4 -->
                    <!--</div>--><!-- /.row -->
                  <!--</div>--><!-- /.request-form-body -->
                <!--</div>--><!-- /.tab -->
              <!--</div>--><!-- /.tab-content -->
            <!--</div>--><!-- /.request-form -->
          <!--</div>--><!-- /.col-lg-12 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.Request Quote Tabs -->

    <!-- ========================
        Services
    =========================== -->
    <!--<section id="services" class="services pt-0 bg-gray">
      <div class="container">
        <div class="row heading mb-40">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <span class="heading__subtitle">Services We Offer</span>
          </div>--><!-- /.col-lg-12 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-5">
            <h2 class="heading__title">We Manage Lead Logistics For World’s Multinational Companies.</h2>
          </div>--><!-- /.col-lg-5 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-6 offset-lg-1">
            <p class="heading__desc">Our global logistics expertise, advanced supply chain technology & customized
              logistics solutions will help you analyze, develop and implement successful supply chain management
              strategies.</p>
          </div>--><!-- /.col-lg-6 -->
        <!--</div>--><!-- /.row -->
        <!--<div class="row">
          <div class="col-sm-12 col-md-4 col-lg-4">
            <div class="service-item">
              <div class="service__img">
                <img src="assets/images/services/1.jpg" alt="service" class="img-fluid">
              </div>--><!-- /.service-img -->
              <!--<div class="service__overlay">
                <div class="service__icon"><i class="icon-airplane"></i></div>
                <h4 class="service__title">Air Freight</h4>
                <p class="service__desc">We have more than twenty years of experience. We’ve become expert in freight
                  transportation by air and all its related.</p>
                <a href="#" class="btn btn__white btn__link btn__underlined">Read More</a>
              </div>
            </div>--><!-- /.service-item -->
         <!-- </div>--><!-- /.col-lg-4 -->
          <!--<div class="col-sm-12 col-md-4 col-lg-4">
            <div class="service-item">
              <div class="service__img">
                <img src="assets/images/services/2.jpg" alt="service" class="img-fluid">
              </div>--><!-- /.service-img -->
              <!--<div class="service__overlay">
                <div class="service__icon"><i class="icon-ship"></i></div>
                <h4 class="service__title">Ocean Freight</h4>
                <p class="service__desc">We have more than twenty years of experience. We’ve become expert in freight
                  transportation by air and all its related.</p>
                <a href="#" class="btn btn__white btn__link btn__underlined">Read More</a>
              </div>
            </div>--><!-- /.service-item -->
          <!--</div>--><!-- /.col-lg-4 -->
          <!--<div class="col-sm-12 col-md-4 col-lg-4">
            <div class="service-item">
              <div class="service__img">
                <img src="assets/images/services/3.jpg" alt="service" class="img-fluid">
              </div>--><!-- /.service-img -->
              <!--<div class="service__overlay">
                <div class="service__icon"><i class="icon-truck"></i></div>
                <h4 class="service__title">Road Freight</h4>
                <p class="service__desc">We have more than twenty years of experience. We’ve become expert in freight
                  transportation by air and all its related.</p>
                <a href="#" class="btn btn__white btn__link btn__underlined">Read More</a>
              </div>-->
            <!--</div>--><!-- /.service-item -->
          <!--</div>--><!-- /.col-lg-4 -->
        <!--</div>--><!-- /.row -->
        <!--<div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 text-center">
            <a href="request-quote.html" class="btn btn__primary btn__hover3 btn__lg mt-20">Schedule An Appointment</a>
          </div>--><!-- /.col-lg-12 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.Services -->

    <!-- =========================== 
      fancybox Layout2
    ============================= -->
    <section id="fancyboxLayout2" class="fancybox-layout2 pb-60" style="margin-top: -10%;">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-10 col-xl-4">
            <div class="heading  mb-50">
                <span class="heading__subtitle"></span>
              <h2 class="heading__title"><?php echo $SECCIONES["INICIO"]["Titulo-beneficios-1"][0]; ?></h2>
              <!-- <h2 class="heading__title">Benefits</h2> -->
            </div>
          </div><!-- /.col-xl-4 -->
        </div><!-- /.row -->
        <div class="row">
          <!-- fancybox item #1 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-3">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-credit-cards"></i>
              </div>--><!-- /.fancybox-icon -->
              <!--<div class="fancybox__content">
                <h4 class="fancybox__title">Transparent Pricing</h4>
                <p class="fancybox__desc">The world of international supply chains involves a myriad of unknown risks
                  and challenging regulations.</p>
              </div>--><!-- /.fancybox-content -->
            <!--</div>--><!-- /.fancybox-item -->
          <!--</div>--><!-- /.col-lg-3 -->
          <!-- fancybox item #2 -->
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-search-worldwide"></i>
              </div><!-- /.fancybox-icon -->
              <div class="fancybox__content">
                <h4 class="fancybox__title"><?php echo $SECCIONES["INICIO"]["Subtitulo-beneficios-1"][0]; ?></h4>
                <p class="fancybox__desc"><?php echo $SECCIONES["INICIO"]["Texto-beneficios-1"][0]; ?></p>
              </div><!-- /.fancybox-content -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-3 -->
          <!-- fancybox item #3 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-3">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-boxes"></i>
              </div>--><!-- /.fancybox-icon -->
              <!--<div class="fancybox__content">
                <h4 class="fancybox__title">Warehouse Storage</h4>
                <p class="fancybox__desc">Depending on your product, needs and requirements, we provide professional
                  warehouse activities.</p>
              </div>--><!-- /.fancybox-content -->
            <!--</div>--><!-- /.fancybox-item -->
         <!-- </div>--><!-- /.col-lg-3 -->
          <!-- fancybox item #4 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-3">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-balance"></i>
              </div>--><!-- /.fancybox-icon -->
              <!--<div class="fancybox__content">
                <h4 class="fancybox__title">Security For Cargo</h4>
                <p class="fancybox__desc">Our facilities meet high security requirements and are certified to the
                  highest local standards.</p>
              </div>--><!-- /.fancybox-content -->
            <!--</div>--><!-- /.fancybox-item -->
          <!--</div>--><!-- /.col-lg-3 -->
          <!-- fancybox item #5 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-3">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-target"></i>
              </div>--><!-- /.fancybox-icon -->
              <!--<div class="fancybox__content">
                <h4 class="fancybox__title">Easy Payment Methods</h4>
                <p class="fancybox__desc">You can make use the easy convenient payment options, listed below, that are
                  available in your country.</p>
              </div>--><!-- /.fancybox-content -->
            <!--</div>--><!-- /.fancybox-item -->
          <!--</div>--><!-- /.col-lg-3 -->
          <!-- fancybox item #6 -->
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-telephone-1"></i>
              </div><!-- /.fancybox-icon -->
              <div class="fancybox__content">
                <h4 class="fancybox__title"><?php echo $SECCIONES["INICIO"]["Subtitulo-beneficios-2"][0]; ?></h4>
                <p class="fancybox__desc"><?php echo $SECCIONES["INICIO"]["Texto-beneficios-2"][0]; ?></p>
              </div><!-- /.fancybox-content -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-3 -->
          <!-- fancybox item #7 -->
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="fancybox-item">
              <div class="fancybox__icon">
                <i class="icon-delivery-delay"></i>
              </div><!-- /.fancybox-icon -->
              <div class="fancybox__content">
                <h4 class="fancybox__title"><?php echo $SECCIONES["INICIO"]["Subtitulo-beneficios-3"][0]; ?></h4>
                <p class="fancybox__desc"><?php echo $SECCIONES["INICIO"]["Texto-beneficios-3"][0]; ?></p>
              </div><!-- /.fancybox-content -->
            </div><!-- /.fancybox-item -->
          </div><!-- /.col-lg-3 -->
          <!-- fancybox item #8 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-3">
            <div class="fancybox-item fancybox-item-custom">
              <div class="fancybox__icon">
                <i class="icon-stamp"></i>
              </div>--><!-- /.fancybox-icon -->
              <!--<div class="fancybox__content">
                <h4 class="fancybox__title">Awards & Milestones</h4>
              </div>--><!-- /.fancybox-content -->
            <!--</div>--><!-- /.fancybox-item -->
          <!--</div>--><!-- /.col-lg-3 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.fancybox Layout2 -->

    <!-- =====================
       Clients 1
    ======================== -->
    <!--<section id="clients1" class="clients clients-1 border-top">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <div class="carousel owl-carousel" data-slide="6" data-slide-md="4" data-slide-sm="2" data-autoplay="true" data-nav="false" data-dots="false" data-space="20" data-loop="true" data-speed="700">
              <div class="client">
                <a href="#"><img src="assets/images/clients/9.png" alt="client"></a>
              </div>--><!-- /.client -->
              <!--<div class="client">
                <a href="#"><img src="assets/images/clients/10.png" alt="client"></a>
              </div>--><!-- /.client -->
              <!--<div class="client">
                <a href="#"><img src="assets/images/clients/11.png" alt="client"></a>
              </div>--><!-- /.client -->
              <!--<div class="client">
                <a href="#"><img src="assets/images/clients/12.png" alt="client"></a>
              </div>--><!-- /.client -->
              <!--<div class="client">
                <a href="#"><img src="assets/images/clients/13.png" alt="client"></a>
              </div>--><!-- /.client -->
              <!--<div class="client">
                <a href="#"><img src="assets/images/clients/11.png" alt="client"></a>
              </div>--><!-- /.client -->
            <!--</div>--><!-- /.carousel -->
          <!--</div>--><!-- /.col-lg-12 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.clients 1 -->
    <!-- =========================
      Carousel Tabs 
      =========================== -->
    <section id="carouselTabs" class="carousel-tabs pb-70" style="background-color:#e9bd15;">
      <div class="pricing-bg">
        <div class="bg-img bg-overlay"></div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center mb-50">
              <span class="heading__subtitle color-white"></span>
              <h2 class="heading__title color-white">Chassises</h2>
              <div class="divider__line divider__white divider__center"></div>
            </div><!-- /.heading -->
          </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <!--<nav class="nav nav-tabs nav-tabs-white">
              <a class="nav__link active" data-toggle="tab" href="#tab1">ALL Chassises</a>
              <a class="nav__link" data-toggle="tab" href="#tab2">Distribution</a>
              <a class="nav__link" data-toggle="tab" href="#tab3">Warehousing</a>
              <a class="nav__link" data-toggle="tab" href="#tab4">Optimization</a>
              <a class="nav__link" data-toggle="tab" href="#tab5">Logistics</a>
              <a class="nav__link" data-toggle="tab" href="#tab6">Analystics</a>
            </nav>-->
            <div class="tab-content">
              <div class="tab-pane fade show active" id="tab1">
                <div class="projects-carousel-3  carousel owl-carousel carousel-dots" data-slide="2" data-slide-md="2" data-slide-sm="1" data-autoplay="true" data-nav="false" data-dots="true" data-space="30" data-loop="true" data-speed="800"><!-- 'data-slide="2"' nos sirve para colocar la cantidad de elenebtos visibles en el carrusel--> 
                  <!-- project item #3 -->
                  <div class="project-item">
                    <div class="project__img">
                      <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CHASIS_001"]["Imagen_Producto"][0]; ?>" alt="project img">
                      <a href="<?=$ref_rel?>chasis-001&idiomasec=<?=$idioma?>" class="zoom__icon"></a>
                    </div><!-- /.project-img -->
                    <div class="project__content">
                      <div class="project__cat">
                        <!-- <a href="#">Logistics</a><a href="#">Analytics</a> -->
                      </div><!-- /.project-cat -->
                      <h4 class="project__title"><a href="<?=$ref_rel?>chasis-001&idiomasec=<?=$idioma?>"><?php echo $SECCIONES["CHASIS_001"]["Nombre_Producto"][0]; ?></a></h4>
                      <p class="project__desc"><?php echo $SECCIONES["CHASIS_001"]["Descripcion_Producto"][0]; ?></p>
                    </div><!-- /.project-content -->
                  </div><!-- /.project-item -->
                  <!-- project item #4 -->
                  <div class="project-item">
                    <div class="project__img">
                      <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CHASIS_002"]["Imagen_Producto"][0]; ?>" alt="project img">
                      <a href="<?=$ref_rel?>chasis-002&idiomasec=<?=$idioma?>" class="zoom__icon"></a>
                    </div><!-- /.project-img -->
                    <div class="project__content">
                      <div class="project__cat">
                        <!-- <a href="#">Warehousing</a><a href="#">Distribution</a> -->
                      </div><!-- /.project-cat -->
                      <h4 class="project__title"><a href="<?=$ref_rel?>chasis-002&idiomasec=<?=$idioma?>"><?php echo $SECCIONES["CHASIS_002"]["Nombre_Producto"][0]; ?></a></h4>
                      <p class="project__desc"><?php echo $SECCIONES["CHASIS_002"]["Descripcion_Producto"][0]; ?></p>
                    </div><!-- /.project-content -->
                  </div><!-- /.project-item -->
                </div><!-- /.carousel -->
              </div><!-- /.tab-pane -->
            
            </div><!-- /.tab-content -->
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.Carousel Tabs  -->

    <!-- =========================
      Carousel Tabs 
      =========================== -->
    <!-- <section id="carouselTabs" class="carousel-tabs pb-70" style="background-color:#e9bd15;">
      <div class="pricing-bg">
        <div class="bg-img bg-overlay"></div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center mb-50">
              <span class="heading__subtitle color-white"></span>
              <h2 class="heading__title color-white">Chassises</h2>
              <div class="divider__line divider__white divider__center"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
          <div class="container-fluid recently-slider">
            
            <div class="portfolio right-slider"> -->
               
            <!--<nav class="nav nav-tabs nav-tabs-white">
              <a class="nav__link active" data-toggle="tab" href="#tab1">ALL Chassises</a>
              <a class="nav__link" data-toggle="tab" href="#tab2">Distribution</a>
              <a class="nav__link" data-toggle="tab" href="#tab3">Warehousing</a>
              <a class="nav__link" data-toggle="tab" href="#tab4">Optimization</a>
              <a class="nav__link" data-toggle="tab" href="#tab5">Logistics</a>
              <a class="nav__link" data-toggle="tab" href="#tab6">Analystics</a>
            </nav>-->
            <!-- <div class="tab-content">
              <div class="tab-pane fade show active" id="tab1">
                <div class="projects-carousel-3  carousel owl-carousel carousel-dots" data-slide="3" data-slide-md="2" data-slide-sm="1" data-autoplay="false" data-nav="false" data-dots="true" data-space="30" data-loop="true" data-speed="800">
                  <?php
                     for ($i = 0; $i < $PRODUCTO_COUNT; $i++) {
                      echo '                  
                      <div class="project-item" >
                        <div class="project__img">
                          <img  src="' . $global_public_repo . '/' . $PRODUCTOs_ALL[$i]["IMAGEN"] . '" width="350px" height="350px" alt="project img">
                          <a href="single-product/' . $PRODUCTOs_ALL[$i]["PERMALINK"] . '" class="zoom__icon"></a>
                        </div>
                        <div class="project__content">
                          <div class="project__cat">
                          </div>
                          <h4 class="project__title"><a href="' . $PRODUCTOs_ALL[$i]["PERMALINK"] . '&idiomasec='.$idioma.'">' . $PRODUCTOs_ALL[$i]["NOMBRE"] . '</a></h4>
                          <p class="project__desc">' . $PRODUCTOs_ALL[$i]["DESCRIPCION"] . '</p>
                        </div>
                      </div>';
                    }
                  ?>
                    <div class="project-item">
                       
                      </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->
    <!-- </section> -->

    <!-- ========================= 
            Testimonial #2
    =========================  -->
    <!--<section id="testimonial2" class="testimonial testimonial-2 text-center pt-0 pb-170">
      <div class="bg-img"><img src="assets/images/backgrounds/2.jpg" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center">
              <span class="heading__subtitle mb-0">Client’s Testimonials</span>
            </div>--><!-- /.heading -->
          <!--</div>--><!-- /.col-lg-6 -->
        <!--</div>--><!-- /.row -->
        <!--<div class="row">
          <div class="col-sm-12 col-md-12 col-lg-10 offset-lg-1">
            <div class="owl-carousel thumbs-carousel" data-slider-id="1" data-nav="false" data-dots="false">-->
              <!-- Testimonial #1 -->
              <!--<div class=" testimonial-item">
                <div class="testimonial__content">
                  <p class="testimonial__desc">Logisti team is the best of the best, and expertly trained team members
                    who take the extra step and go the extra mile, all to fulfill our dedicated promise to deliver
                    innovative and dynamic solutions to our customers to fit the needs of a rapidly changing global
                    environment.</p>
                </div>--><!-- /.testimonial-content -->
              <!--</div>--><!-- /. testimonial-item -->
              <!-- Testimonial #2 -->
              <!--<div class=" testimonial-item">
                <div class="testimonial__content">
                  <p class="testimonial__desc">Logisti team is the best of the best, and expertly trained team members
                    who take the extra step and go the extra mile, all to fulfill our dedicated promise to deliver
                    innovative and dynamic solutions to our customers to fit the needs of a rapidly changing global
                    environment.</p>
                </div>--><!-- /.testimonial-content -->
              <!--</div>!-- /. testimonial-item -->
              <!-- Testimonial #3 -->
              <!--<div class=" testimonial-item">
                <div class="testimonial__content">
                  <p class="testimonial__desc">Logisti team is the best of the best, and expertly trained team members
                    who take the extra step and go the extra mile, all to fulfill our dedicated promise to deliver
                    innovative and dynamic solutions to our customers to fit the needs of a rapidly changing global
                    environment.</p>
                </div>--><!-- /.testimonial-content -->
              <!--</div>--><!-- /. testimonial-item -->
            <!--</div>
            <div class="owl-thumbs" data-slider-id="1">
              <button class="owl-thumb-item">
                <span class="testimonial__meta">
                  <span class="testimonial__thumb">
                    <img src="assets/images/testimonials/thumbs/1.jpg" alt="author thumb">
                  </span>--><!-- /.testimonial-thumb -->
                  <!--<span class="testimonial__meta-title">Sami Wade</span>
                  <span class="testimonial__meta-desc">WhiteMov</span>
                </span>--><!-- /.testimonial-meta -->
              <!--</button>
              <button class="owl-thumb-item">
                <span class="testimonial__meta">
                  <span class="testimonial__thumb">
                    <img src="assets/images/testimonials/thumbs/2.jpg" alt="author thumb">
                  </span>--><!-- /.testimonial-thumb -->
                  <!--<span class="testimonial__meta-title">John Peter</span>
                  <span class="testimonial__meta-desc">Mov Inc</span>
                </span>--><!-- /.testimonial-meta -->
              <!--</button>
              <button class="owl-thumb-item">
                <span class="testimonial__meta">
                  <span class="testimonial__thumb">
                    <img src="assets/images/testimonials/thumbs/1.jpg" alt="author thumb">
                  </span>--><!-- /.testimonial-thumb -->
                  <!--<span class="testimonial__meta-title">Martin Hope</span>
                  <span class="testimonial__meta-desc">ProMov</span>
                </span>--><!-- /.testimonial-meta -->
              <!--</button>-->
            <!--</div>--><!-- /.owl-thumbs -->
          <!--</div>--><!-- /.col-lg-12 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.testimonial2 -->

    <!-- ======================
      Blog Grid
    ========================= -->
    <!--<section id="blogGrid" class="blog blog-grid pb-60">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center mb-50">
              <span class="heading__subtitle">Insight and Trends</span>
              <h2 class="heading__title">Recent Articles</h2>
              <div class="divider__line divider__theme divider__center mb-0"></div>
              <p class="heading__desc">Follow our latest news and thoughts which focuses exclusively on insight,
                industry trends, top news headlines.</p>
            </div>--><!-- /.heading -->
          <!--</div>--><!-- /.col-lg-6 -->
        <!--</div>--><!-- /.row -->
        <!--<div class="row">-->
          <!-- Blog Item #1 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-4">
            <div class="blog-item">
              <div class="blog__img">
                <a href="#">
                  <img src="assets/images/blog/grid/1.jpg" alt="blog image">
                </a>
              </div>--><!-- /.entry-img -->
              <!--<div class="blog__content">
                <div class="blog__meta">
                  <div class="blog__meta-cat">
                    <a href="#">Insights</a><a href="#">Management</a>
                  </div>--><!-- /.blog-meta-cat -->
                  <!--<span class="blog__meta-date">Jan 20, 2019</span>
                </div>--><!-- /.blog-meta -->
                <!--<h4 class="blog__title"><a href="#">Importers achieve cost savings through the First Sale rule!</a></h4>
                <p class="blog__desc">The trade war currently ensuing between the US and several nations around the
                  globe, most fiercely with China, shows no signs of the first set of tariffs levied against solar...
                </p>
                <a href="#" class="btn btn__secondary btn__link">Read More</a>
              </div>--><!-- /.entry-content -->
            <!--</div>--><!-- /.blog-item -->
          <!--</div>--><!-- /.col-lg-4 -->
          <!-- Blog Item #2 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-4">
            <div class="blog-item">
              <div class="blog__img">
                <a href="#">
                  <img src="assets/images/blog/grid/2.jpg" alt="blog image">
                </a>
              </div>--><!-- /.entry-img -->
              <!--<div class="blog__content">
                <div class="blog__meta">
                  <div class="blog__meta-cat">
                    <a href="#">Warehousing</a><a href="#">Industry</a>
                  </div>--><!-- /.blog-meta-cat -->
                  <!--<span class="blog__meta-date">Oct 18, 2019</span>
                </div>--><!-- /.blog-meta -->
                <!--<h4 class="blog__title"><a href="#">Cargo flow through better supply chain visibility, control.</a></h4>
                <p class="blog__desc">Global provider connected products for consumers, and enterprises worldwide,
                  supply chain control is everything, provide visibility and traceability needed for...</p>
                <a href="#" class="btn btn__secondary btn__link">Read More</a>
              </div>--><!-- /.entry-content -->
            <!--</div>--><!-- /.blog-item -->
          <!--</div>--><!-- /.col-lg-4 -->
          <!-- Blog Item #3 -->
          <!--<div class="col-sm-12 col-md-6 col-lg-4">
            <div class="blog-item">
              <div class="blog__img">
                <a href="#">
                  <img src="assets/images/blog/grid/3.jpg" alt="blog image">
                </a>
              </div>--><!-- /.entry-img -->
              <!--<div class="blog__content">
                <div class="blog__meta">
                  <div class="blog__meta-cat">
                    <a href="#">Logistics</a><a href="#">Distribution</a>
                  </div>--><!-- /.blog-meta-cat -->
                  <!--<span class="blog__meta-date">Jan 20, 2019</span>
                </div>--><!-- /.blog-meta -->
                <!--<h4 class="blog__title"><a href="#">Importance of specialized focus in Projects, Oil & Gas
                    Logistics?</a></h4>
                <p class="blog__desc">Our team provides highly skilled & experienced project managers who know the
                  intricacies of this vertical and focus on providing innovative solutions in Oil & Gas sector...</p>
                <a href="#" class="btn btn__secondary btn__link">Read More</a>
              </div>--><!-- /.entry-content -->
            <!--</div>--><!-- /.blog-item -->
          <!--</div>--><!-- /.col-lg-4 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.blog Grid -->

    <!-- ========================= 
            cta 1
    =========================  -->
    <!--<section id="cta1" class="cta cta-1 border-top pt-40 pb-10">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel contact-panel-2">
              <div class="contact__panel-header d-flex align-items-center">
                <i class="icon-placeholder"></i>
                <h4 class="contact__panel-title">Global Locations</h4>
              </div>
              <div id="accordion">
                <div class="accordion-item">
                  <div class="accordion__item-header opened" data-toggle="collapse" data-target="#collapse1">
                    <a class="accordion__item-title" href="#">London Office</a>
                  </div>--><!-- /.accordion-item-header -->
                  <!--<div id="collapse1" class="collapse  show" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li>002 010123456789</li>
                        <li>Email: Logisti@7oroof.com</li>
                        <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                        <li>Hours: Mon-Fri: 8am – 7pm</li>
                      </ul>
                    </div>--><!-- /.accordion-item-body -->
                  <!--</div>
                </div>--><!-- /.accordion-item -->
                <!--<div class="accordion-item">
                  <div class="accordion__item-header" data-toggle="collapse" data-target="#collapse2">
                    <a class="accordion__item-title" href="#">Berlin Office</a>
                  </div>--><!-- /.accordion-item-header -->
                  <!--<div id="collapse2" class="collapse" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li>002 010123456789</li>
                        <li>Email: Logisti@7oroof.com</li>
                        <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                        <li>Hours: Mon-Fri: 8am – 7pm</li>
                      </ul>
                    </div>--><!-- /.accordion-item-body -->
                  <!--</div>
                </div>--><!-- /.accordion-item -->
                <!--<div class="accordion-item">
                  <div class="accordion__item-header" data-toggle="collapse" data-target="#collapse3">
                    <a class="accordion__item-title" href="#">Manchester Office</a>
                  </div>--><!-- /.accordion-item-header -->
                  <!--<div id="collapse3" class="collapse" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li>002 010123456789</li>
                        <li>Email: Logisti@7oroof.com</li>
                        <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                        <li>Hours: Mon-Fri: 8am – 7pm</li>
                      </ul>
                    </div>--><!-- /.accordion-item-body -->
                  <!--</div>
                </div>--><!-- /.accordion-item -->
              <!--</div>
            </div>--><!-- /.contact-panel -->
          <!--</div>--><!-- /.col-lg-4 -->
          <!--<div class="col-sm-12 col-md-12 col-lg-3 text-right">
            <h2 class="cta__title">Sign up for industry news and insights from Logisti.</h2>
          </div>--><!-- /.col-lg-3 -->
          <!--<div class="col-sm-12 col-md-12 col-lg-5">
            <form>
              <div class="form-group d-flex">
                <input type="text" class="form-control mr-30" placeholder="Your Email Address">
                <button class="btn btn__primary btn__hover3">Sign Up!</button>
              </div>
            </form>
          </div>--><!-- /.col-lg-5 -->
        <!--</div>--><!-- /.row -->
      <!--</div>--><!-- /.container -->
    <!--</section>--><!-- /.cta1 -->

    <!-- ========================= 
            Google Map
    =========================  -->
    <!--<section id="googleMap" class="google-map p-0">
      <div id="map"></div>
      <script src="assets/js/google-map.js"></script>
      <script src="../../maps/api/js?key=AIzaSyCqrqPZOVegy1VIdyIcndxZY9YGoK-x0Yo&callback=initMap" async="" defer=""></script>
    </section>--><!-- /.GoogleMap -->

    <!--<button id="scrollTopBtn"><i class="fa fa-long-arrow-up"></i></button>

    <div class="module__search-container">
      <i class="fa fa-times close-search"></i>
      <form class="module__search-form">
        <input type="text" class="search__input" placeholder="Search Here">
        <button class="module__search-btn"><i class="fa fa-search"></i></button>
      </form>
    </div>--><!-- /.module-search-container -->

  <!--</div>--><!-- /.wrapper -->

  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script src="assets/js/plugins.js"></script>
  <script src="assets/js/main.js"></script>
