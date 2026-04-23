<style>
  .seleccionado .blog-content{
        background-color: #2CC3B1 !important;
        color: white !important;
  }
  .seleccionado .blog-content .meta p{
        color: white !important;
  }
  .seleccionado .blog-content .meta p a{
        color: white !important;
  }
  .seleccionado .blog-content h6 span{
        color: white !important;
  }
  .seleccionado .blog-content h6 a:hover{
        color: white !important;
  }
  .blog-content h6 :hover{
        color: #212529 !important;
  }
</style>

<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg1" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CURSOS"]["curs-bannPrin-imagen"][0]; ?>);">
  <div class="container">
    <div class="page-banner-content-two">
      <h2>Consultas</h2>
      <ul>
        <li><a href="<?=$ref_rel;?>inicio">Inicio</a></li>
        <li>Consultas</li>
      </ul>
    </div>
  </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Consultas Area -->
<section class="courses-details-area mb-5">
  <div class="container" id="vue-content" user-loging="<?php echo $_SESSION['logged_in']; ?>" data-email="<?php echo $_SESSION['usuario']->EMAIL; ?>">
    <div class="row">
      <div class="col-lg-8 col-md-12" >
        <div class="courses-details-desc">
          <ul class="nav nav-tabs tabs-consultas" id="myTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="agendar-consulta-tab" data-bs-toggle="tab" href="#agendar-consulta" role="tab" aria-controls="agendar-consulta">1. Agenda tu Consulta</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="mis-datos-tab" data-bs-toggle="tab" href="#mis-datos" role="tab" aria-controls="mis-datos">2. Mis Datos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="pago-tab" data-bs-toggle="tab" href="#pago" role="tab" aria-controls="pago">3. Pago</a>
            </li>
          </ul>
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active consultas-online-form" id="agendar-consulta" role="tabpanel">
              <form action="">
                <div class="row d-flex align-items-center mb-3">
                  <div class="col-xl-5 col-sm-6 col-12"><h5>Selecciona una opción</h5></div>
                  <div class="col-xl-2 col-sm-3 col-8 d-flex align-items-center">
                    <select v-model="selecciona_paquete" class="custom-select">
                      <option value="0">Sin Paquete</option>
                      <option value="1">Paquete</option>
                    </select>
                  </div>
                </div>
                <div class="row numero-consultas d-flex align-items-center" v-if="!isPaquete">
                  <div class="col-xl-5 col-sm-6 col-12"><h5>Número de consultas</h5></div>
                  <div class="col-xl-2 col-sm-3 col-8 d-flex align-items-center">
                    <select v-model="numero_consultas" class="custom-select">
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                      <option value="5">5</option>
                    </select>
                  </div>
                </div>
                <div class="row definir-consulta d-flex align-items-center mt-3 mb-5" v-if="!isPaquete">
                  <div class="col-xl-5 col-sm-6 col-12"><h5>Define tu consulta</h5></div>
                  <div class="col-xl-3 col-sm-4 col-8">
                    <select class="custom-select" v-model="consulta_actual">
                      <option v-for="(consulta, index) in definir_consultas" :value="consulta">Consulta {{consulta}}</option>
                    </select>
                  </div>
                </div>
                <div class="row seleccionar-doctor" v-if="!isPaquete">
                  <div class="col-12">
                    <!-- Start Coachs Select -->
                    <section>
                      <div class="container">
                        <div class="coachs-slides owl-carousel owl-theme">
                          <div class="single-blog-item" 
                          v-for="(entrenador, index) in entrenadores" :key="entrenador.ID" 
                          @click="seleccionar_entrenador(entrenador.ID)" 
                          :class="{ 'seleccionado': entrenadorSeleccionado === entrenador.ID }"
                          style="cursor:pointer;">
                            <div class="blog-image">
                              <img :src="'<?php echo $global_public_repo;  ?>' + '/' + entrenador.FOTO" alt="image">
                            </div>
                            <div class="blog-content">
                              <div class="meta">
                                <p>
                                  <i class="flaticon-user"></i>
                                  <!-- <a href="#">{{entrenador.NOMBRE}}</a> -->
                                  <span>{{entrenador.NOMBRE}}</span>
                                </p>
                              </div>
                              <h6>
                                <!-- <a href="#">{{entrenador.INFORMACION}}</a> -->
                                <span>{{entrenador.INFORMACION}}</span>
                              </h6>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                    <!-- End Coachs select -->
                  </div>
                </div>
                <div class="row seleccionar-fecha-horario" v-if="!isPaquete">
                  <div class="form-group col-sm-6 col-12">
                    <input type="date" name="fecha" id="fecha" class="custom-select" v-model="fechaElegida">
                  </div>
                  <div class="form-group col-sm-6 col-12">
                    <select name="" id="" v-model="horarioElegido" class="custom-select">
                      <option disabled value="0" class="list">Selecciona un horario</option>
                      <option class="list" v-for="(horario, index) in horariosSeleccionables" :key="index" :value="horario">{{ horario }}</option>
                    </select>
                  </div>
                </div>
                <div class="row" v-if="isPaquete">
                  <div class="form-group col-sm-12 col-12">
                    <p>Con este paquete se crearán tres consultas, las cuáles podrá personalizar con algún instructor, fecha y horario en cualquier momento después de finalizar el proceso.</p>
                  </div>
                </div>
                <div class="d-flex justify-content-end align-items-end acciones-consulta mt-3">
                  <!-- <a href="#" class="default-btn btn-previous">Regresar</a> -->
                  <a href="#" class="default-btn btn-next" @click.prevent="changeTab(1)">Siguiente</a>
                </div>
              </form>
            </div>
            <div class="tab-pane fade consultas-online-form" id="mis-datos" role="tabpanel">
              <h5>Información del Usuario</h5>
              <form action="">
                <div class="row informacion-nombre d-flex align-items-center mt-3">
                  <div class="col-12 mb-2"><label for=""><h6>Email</h6></label></div>
                  <div class="col-12 form-group">
                    <input type="email" class="form-control" placeholder="name@gmail.com" v-model="usuario_correo">
                  </div>
                </div>
                <div class="row informacion-nombre d-flex align-items-center mt-3">
                  <div class="col-12 mb-2">
                    <label for=""><h6>Nombre</h6></label>
                  </div>
                  <div class="col-12 form-group">
                    <input type="text" class="form-control" placeholder="Name" v-model="usuario_nombre">
                  </div>
                </div>
                <div class="row informacion-nombre d-flex align-items-center mt-3">
                  <div class="col-12 mb-2">
                    <label for=""><h6>Teléfono</h6></label>
                  </div>
                  <div class="col-12 form-group">
                    <input type="text" class="form-control" placeholder="55 2311 1077" v-model="usuario.TELEFONO">
                  </div>
                </div>
                <div class="d-flex justify-content-end align-items-end acciones-consulta mt-3">
                  <a href="#" class="default-btn btn-previous" @click.prevent="changeTab(-1)">Regresar</a>
                  <a href="#" class="default-btn btn-next" @click.prevent="changeTab(2)">Siguiente</a>
                </div>
              </form>
            </div>
            <div class="tab-pane fade consultas-online-form" id="pago" role="tabpanel">
              <h3>Pago</h3>
              <!-- <h6>Datos del usuario:</h6>
              <p>Nombre: {{usuario_nombre}}</p>
              <p>Correo: {{usuario.CORREO}}</p>
              <p>Telefono: {{usuario.TELEFONO}}</p> -->
              <div class="d-flex justify-content-end acciones-consulta mt-3" style="margin-top: 380px !important;">
                <a href="#" class="default-btn btn-previous" @click.prevent="changeTab(-2)">Regresar</a>
                <a href="#" class="default-btn btn-next" @click.prevent="changeTab(3)">Confirmar</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-12">
        <div class="courses-details-info" style="min-height: 85%; max-height: auto;">
          <div class="p-4"><h3>Resumen</h3></div>
          <ul class="info info-consultas">
            <li class="price">
              <div class="d-flex justify-content-between align-items-center">
                <span>Número de consultas</span>{{numero_consultas}}
              </div>
            </li>
            <li v-for="(info, index) in resumen">
              <h6>Consulta {{index+1}}</h6>
              <ul class="info-consulta">
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Entrenador</span>
                    {{info.NOMBRE}}
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Fecha: <span style="font-weight: normal !important;"> {{info.FECHA_FORMATEADA}}</span></span>
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Horario</span>
                    {{info.HORARIO}}
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Costo</span>
                    $ {{info.COSTO}}
                  </div>
                </li>
              </ul>
            </li>
            <!-- <li>
              <h6>Consulta 2</h6>
              <ul class="info-consulta">
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Entrenador</span>
                    Alan Carballo
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Fecha de la Consulta</span>
                    Miércoles 10 de mayo de 2023 a las 10:00
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Costo</span>
                    $ 300.00
                  </div>
                </li>
              </ul>
            </li> -->
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Consultas Area -->
