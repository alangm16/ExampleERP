
  <div class="preloader">
    <div class="loading"><span></span><span></span><span></span><span></span></div>
  </div><!-- /.preloader -->
  <div class="wrapper" id="cotizador">

    <!-- ========================
       page title 
    =========================== -->
    <section id="page-title" class="page-title bg-overlay bg-parallax">
      <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["COTIZAR"]["Imagen-principal-1"][0]; ?>" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <nav aria-label="breadcrumb">
              <!-- <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Features</a></li>
                <li class="breadcrumb-item active" aria-current="page">Request A Quote</li>
              </ol> -->
            </nav>
            <h1 class="pagetitle__heading"><?php echo $SECCIONES["COTIZAR"]["Titulo-principal-1"][0]; ?></h1>
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ======================
       Request Quote
    ========================= -->
    <section id="requestQuote" class="request-quote">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <form class="request-quote-form">
              <div class="row mb-30">
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <h5 class="form__title">RE:43'2-AXLE TANK CHASSIS, HI-LO READY</h5>
                  <div class="divider__line divider__theme divider__sm mb-30"></div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="name" v-model ="nombre" id="txt-nombre" placeholder="<?php echo $SECCIONES["COTIZACION"]["Nombre"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <div class="col-sm-12 col-md-4 col-lg-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="name" v-model ="apellidos" id="txt-apellidos" placeholder="<?php echo $SECCIONES["COTIZACION"]["Apellidos"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <div class="col-sm-12 col-md-4 col-lg-4">
                  <div class="form-group">
                    <input type="email" class="form-control" v-model ="correo" name="email" id="txt-email" placeholder="<?php echo $SECCIONES["COTIZACION"]["Correo_Electronico"][0]; ?>">
                  </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4">
                  <div class="form-group">
                    <input type="text" class="form-control" name="city" v-model ="ciudad" id="txt-ciudad" placeholder="<?php echo $SECCIONES["COTIZACION"]["Ciudad"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <div class="col-sm-12 col-md-4 col-lg-4">
                  <div class="form-group">
                    <input type="text" class="form-control" name="state" v-model ="estado" id="txt-estado" placeholder="<?php echo $SECCIONES["COTIZACION"]["Estado"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <div class="col-sm-12 col-md-4 col-lg-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="name" v-model ="celular" id="txt-celular" placeholder="<?php echo $SECCIONES["COTIZACION"]["Telefono"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <div class="col-sm-12 col-md-4 col-lg-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="name" v-model ="compania" id="txt-compania" placeholder="<?php echo $SECCIONES["COTIZACION"]["Compania"][0]; ?>">
                  </div>
                </div><!-- /.col-lg-4 -->
                <!-- <div class="col-sm-12 col-md-4 col-lg-4">
                  <div class="form-group form-group-select">
                    <select class="form-control">
                      <option>State</option>
                      <option>State 1</option>
                      <option>State 2</option>
                    </select>
                  </div>
                </div>/.col-lg-4 -->
                <!-- <div class="col-sm-12 col-md-12 col-lg-12">
                  <div class="form-group">
                    <input type="text" class="form-control" name="chasis" v-model ="tamano_chasis" id="txt-tamano_chasis" placeholder="Choose the size of the chassis">
                  </div>
                </div> -->
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <div class="form-group form-group-select">
                    <select class="form-control" v-model ="tamano_chasis">
                      <option disabled value=""><?php echo $SECCIONES["COTIZACION"]["Tamanio_de_chasis"][0]; ?></option>
                      <option v-for="(stat,index) in type_chasis" :data-value="index + 1">{{stat.type}}</option>
                    </select>
                  </div>
                </div> <!-- /.col-lg-12 -->
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <div class="form-group">
                    <textarea  type="text" class="form-control" name="descripcion" v-model ="descripcion" id="txt-descripcion" placeholder="<?php echo $SECCIONES["COTIZACION"]["Descripcion"][0]; ?>"></textarea>
                  </div>
                </div><!-- /.col-lg-12 -->
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <button type="button" class="btn btn__secondary btn__block" v-on:click="enviar_cotizacion"><?php echo $SECCIONES["COTIZACION"]["Boton"][0]; ?></button>
                </div><!-- /.col-lg-12 -->            
            </form>
          </div><!-- /.col-lg-8 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.Request Quote -->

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
  <script src="https://www.google.com/recaptcha/api.js?render=6LdlAEohAAAAAGf5mbsYvejtpkINspCuYaE_EVfQ"></script>