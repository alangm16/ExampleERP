
<div class="wrapper" id="cotizador">
    <!-- ========================
       page title 
    =========================== -->
    <section id="page-title" class="page-title bg-overlay bg-parallax">
      <div class="bg-img"><img src="<?=$ref_rel?>assets/images/page-titles/8.jpg" alt="background"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12">
            <nav aria-label="breadcrumb">
              <!-- <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Industries</a></li>
                <li class="breadcrumb-item active" aria-current="page">Retail & Consumer</li>
              </ol> -->
            </nav>
            <h1 class="pagetitle__heading"><?php echo $SECCIONES["CHASIS_001"]["Nombre_Producto"][0]; ?></h1>
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ======================
      case studies Single
    ========================= -->
    <section id="caseStudiesSingle" class="case-studies-single">
      <div class="container">
        <div class="row justify-content-center">

          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="case-single-item">
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12">
                  <div class="text__block">
                    <!-- <h5 class="text__block-title">Overview</h5> -->
                    <!-- <p class="text__block-desc">Our airfreight staff attaches great importance to customizing the
                      booking process for our customers.
                      That’s why we strive to find the air freight solution that best suits your needs. We’ll ask you
                      when the freight is available, what the required delivery date is, and if there’s potential to
                      save on
                      time or cost. Your answers to these and other questions help us decide if you should book the air
                      freight as direct. We'll also see if our sea-air service is a better solution for</p> -->
                    <div class="video-1 bg-overlay mb-25">
                    <div class="bg-img"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CHASIS_001"]["Imagen_Producto"][0]; ?>" alt="background"></div>
                      <div class="video__btn align-v-h">
                      </div>
                    </div>
                  </div><!-- /.text-block -->
                  <div class="text__block">
                    <h5 class="text__block-title">Descripción</h5>
                    <p class="text__block-desc"><?php echo $SECCIONES["CHASIS_001"]["Descripcion_Producto"][0]; ?></p>
                  </div><!-- /.text-block -->
                </div><!-- /.col-lg-12 -->
              </div><!-- /.row -->
        
              </div>

              <table class="table">
                 <thead class="bg-theme">
               <tr>
                 <th class="text-white" scope="col">CARACTERISTICAS</th>
                 <th scope="col"></th>
                 <th scope="col"></th>
                 <th scope="col"></th>
               </tr>
             </thead>
          <tbody>
             <tr>
              <th scope="row">Vehiculo:</th>
              <td><?php echo $SECCIONES["CHASIS_001"]["Vehiculo"][0]; ?></td>
              <td></td>
             <td></td>
            </tr>
           <tr>
             <th scope="row">Dimesiones Generales:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Dimensiones_generales"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Suspension Neumatica:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Suspension_Neumatica"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Suspension Mecanica:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Suspension_Mecanica"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Ejes:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Ejes"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Frenos De Aire:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Frenos_de_Aire"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
           <tr>
             <th scope="row">Sistema Electrico:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Sistema_Electrico"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Patines:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Patines"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Loderas:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Loderas"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Rines:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Rines"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Llantas:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Llantas"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Pintura:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Pintura"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
           <tr>
             <th scope="row">Perno Rey:</th>
             <td><?php echo $SECCIONES["CHASIS_001"]["Perno_Rey"][0]; ?></td>
             <td></td>
             <td></td>
           </tr>
         </tbody>
        </table>

      </section><!-- /.case studies Single -->
    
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
</div><!-- /.wrapper -->
<script src="<?php echo $ref_rel;?>assets/js/jquery-3.3.1.min.js"></script>
<script src="<?php echo $ref_rel;?>assets/js/plugins.js"></script>
<script src="<?php echo $ref_rel;?>assets/js/main.js"></script>

<script src="https://www.google.com/recaptcha/api.js?render=6LdlAEohAAAAAGf5mbsYvejtpkINspCuYaE_EVfQ"></script>

   
