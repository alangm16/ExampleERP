
  <div class="preloader">
    <div class="loading"><span></span><span></span><span></span><span></span></div>
  </div><!-- /.preloader -->
  <div class="wrapper">

    <!-- ========================
       page title 
    =========================== -->
    <section id="page-title" class="page-title bg-overlay bg-parallax">
      <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["Imagen-principal-1"][0]; ?>" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li> -->
              </ol>
            </nav>
            <h1 class="pagetitle__heading"><?php echo $SECCIONES["CONTACTO"]["Titulo-principal-1"][0]; ?></h1>
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.page-title -->


    <section id="cta1" class="cta cta-1 border-top pt-40 pb-10">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel contact-panel-2">
              <div class="contact__panel-header d-flex align-items-center">
                <i class="icon-placeholder"></i>
                <h4 class="contact__panel-title">Ubicación</h4>
              </div>
              <div id="accordion">
                <div class="accordion-item">
                  <div class="accordion__item-header opened" data-toggle="collapse" data-target="#collapse1">
                    <a class="accordion__item-title" href="#">México</a>
                  </div><!-- /.accordion-item-header -->
                  <div id="collapse1" class="collapse  show" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li><?php echo $SECCIONES["CONTACTO"]["Telefono-1"][0]; ?></li>
                        <li><?php echo $SECCIONES["CONTACTO"]["Telefono-2"][0]; ?></li>
                        <li><?php echo $SECCIONES["CONTACTO"]["Email-1"][0]; ?></li>
                        <li><?php echo $SECCIONES["CONTACTO"]["Direccion-1"][0]; ?></li>
                      </ul>
                    </div><!-- /.accordion-item-body -->
                  </div>
                </div><!-- /.accordion-item 
                <div class="accordion-item">
                  <div class="accordion__item-header" data-toggle="collapse" data-target="#collapse2">
                    <a class="accordion__item-title" href="#">Berlin Office</a>
                  </div> /.accordion-item-header 
                  <div id="collapse2" class="collapse" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li>002 010123456789</li>
                        <li>Email: Logisti@7oroof.com</li>
                        <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                        <li>Hours: Mon-Fri: 8am – 7pm</li>
                      </ul>
                    </div> /.accordion-item-body 
                  </div>
                </div> /.accordion-item -->
                <!--<div class="accordion-item">
                  <div class="accordion__item-header" data-toggle="collapse" data-target="#collapse3">
                    <a class="accordion__item-title" href="#">Manchester Office</a>
                  </div>accordion-item-header 
                  <div id="collapse3" class="collapse" data-parent="#accordion">
                    <div class="accordion__item-body">
                      <ul class="contact__list list-unstyled">
                        <li>002 010123456789</li>
                        <li>Email: Logisti@7oroof.com</li>
                        <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                        <li>Hours: Mon-Fri: 8am – 7pm</li>
                      </ul>
                    </div>accordion-item-body
                  </div>
                </div>accordion-item -->
              </div>
            </div><!-- /.contact-panel -->
          </div><!-- /.col-lg-4 -->
          <div class="col-sm-12 col-md-12 col-lg-8 text-right">
            <div style="width: 100%">
              <?php echo $SECCIONES["CONTACTO"]["Ubicacion-mapa"][0]; ?>
            </div>
          </div><!-- /.col-lg-5 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.cta1 -->
    <!-- ========================
        contact 1
    =========================== -->
    <section id="contact1" class="contact text-center">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
            <div class="heading text-center mb-50">
              <!--<span class="heading__subtitle">Get In Touch</span>-->
              <h2 class="heading__title"><?php echo $SECCIONES["CONTACTO"]["Titulo-contacta-1"][0]; ?></h2>
              <div class="divider__line divider__theme divider__center mb-0"></div>
              <p class="heading__desc"><?php echo $SECCIONES["CONTACTO"]["Texto-contacta-1"][0]; ?></p>
            </div><!-- /.heading -->
          </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2">
            <form>
              <div class="row">
                <div class="col-sm-6 col-md-6 col-lg-6">
                  <div class="form-group"><input type="text" class="form-control" placeholder="Name"></div>
                </div><!-- /.col-lg-6 -->
                <div class="col-sm-6 col-md-6 col-lg-6">
                  <div class="form-group"><input type="email" class="form-control" placeholder="Email"></div>
                </div><!-- /.col-lg-6 -->
              </div><!-- /.row -->
              <div class="row">
                <div class="col-sm-6 col-md-6 col-lg-6">
                  <div class="form-group"><input type="text" class="form-control" placeholder="Phone"></div>
                </div><!-- /.col-lg-6 -->
                <div class="col-sm-6 col-md-6 col-lg-6">
                  <div class="form-group"><input type="text" class="form-control" placeholder="Company"></div>
                </div><!-- /.col-lg-6 -->
              </div><!-- /.row -->
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <div class="form-group">
                    <textarea class="form-control" placeholder="Request Details"></textarea>
                  </div>
                </div><!-- /.col-lg-12 -->
              </div><!-- /.row -->
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <button type="submit" class="btn btn__secondary btn__hover3">Submit Request</button>
                </div><!-- /.col-lg-12 -->
              </div><!-- /.row -->
            </form>
          </div><!-- /.col-lg-8 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.contact 1 -->

    <!-- ==========================
       Contact panels
    ============================ -->
    <!--<section id="contactPanels" class="contact-panels text-center pb-70">
      <div class="container">
        <div class="row">-->
          <!-- Contact panel #1 -->
           <!--<div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel">
              <div class="contact__panel-header">
                <h4 class="contact__panel-title">London Office</h4>
              </div>
              <ul class="contact__list list-unstyled">
                <li>002 010123456789</li>
                <li>Email: Logisti@7oroof.com</li>
                <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                <li>Hours: Mon-Fri: 8am – 7pm</li>
              </ul>
              <a href="#" class="btn btn__primary btn__hover3">Read More</a>
            </div>--><!-- /.contact-panel -->
           <!--</div>--><!-- /.col-lg-4 -->
          <!-- Contact panel #2 -->
           <!--<div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel">
              <div class="contact__panel-header">
                <h4 class="contact__panel-title">Berlin Office</h4>
              </div>
              <ul class="contact__list list-unstyled">
                <li>002 010123456789</li>
                <li>Email: Logisti@7oroof.com</li>
                <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                <li>Hours: Mon-Fri: 8am – 7pm</li>
              </ul>
              <a href="#" class="btn btn__primary btn__hover3">Read More</a>
            </div>--><!-- /.contact-panel -->
           <!--</div>--><!-- /.col-lg-4 -->
          <!-- Contact panel #3 -->
          <!-- <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel">
              <div class="contact__panel-header">
                <h4 class="contact__panel-title">Manchester Office</h4>
              </div>
              <ul class="contact__list list-unstyled">
                <li>002 010123456789</li>
                <li>Email: Logisti@7oroof.com</li>
                <li>Address: 2307 Beverley Rd Brooklyn, NY</li>
                <li>Hours: Mon-Fri: 8am – 7pm</li>
              </ul>
              <a href="#" class="btn btn__primary btn__hover3">Read More</a>
            </div>--><!-- /.contact-panel -->
           <!--</div>--><!-- /.col-lg-4 -->
         <!--</div>--><!-- /.row -->
       <!--</div>--><!-- /.container -->
     <!--</section>--><!-- /. Contact panels -->

    <button id="scrollTopBtn"><i class="fa fa-long-arrow-up"></i></button>

    <div class="module__search-container">
      <i class="fa fa-times close-search"></i>
      <form class="module__search-form">
        <input type="text" class="search__input" placeholder="Search Here">
        <button class="module__search-btn"><i class="fa fa-search"></i></button>
      </form>
    </div><!-- /.module-search-container -->

  </div><!-- /.wrapper -->

  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script src="assets/js/plugins.js"></script>
  <script src="assets/js/main.js"></script>