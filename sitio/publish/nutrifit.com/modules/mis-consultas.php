<?php
    // echo "VERSION: " . PHP_VERSION;
    if ($_SESSION["logged_in"] != "true") {
        echo '<script> window.location = "./login";</script>';
    }
    if(isset($_GET['code'])){ 
      $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/nutrifit/fetch_access_token_with_auth_code/?code='.$_GET['code'], false, $context);
    $data = json_decode($response);
    $token = $data->token;

    $refresh_token = $token->refresh_token;
    $access_token = $token->access_token;
    $ID_USER = $_SESSION['usuario']->ID_USUARIO;

    $context2 = stream_context_create($opts);
    $response2 = file_get_contents($global_apiserver.'/public/nutrifit/save_token/?id_user='.$ID_USER.'&access_token='.$access_token.'&refresh_token='.$refresh_token, false, $context);
    $data = json_decode($response2);
    if($data->response == "success"){
    ?>
    <script>
      Swal.fire({
        title: "Permisos autorizados",
        text: "Ahora podrá ver las reservas realizadas por los usuarios en su calendario.",
        icon: "success",
        showCancelButton: false,
        confirmButtonText: "Aceptar",
        confirmButtonColor: "2B78C0",
      }).then(function(result) {
        if (result.value) {
          window.location.href = './mis-consultas';
        }
      });
    </script>
    <?php
    }
  }
?>
<style>
  .status-style{
    position: absolute;
    top: 0;
    right: 0;
    background: #2CC3B1; 
    color: white;
    width: auto;
    text-align: center;
    border-top-right-radius: .5rem;
    border-bottom-left-radius: .5rem;
    padding: 0 1rem;
  }
  .status-style2{
    color: #fff; 
    padding: 0 .5rem; 
    border-radius: .3rem;
  }
  .status-style.creada, .status-style2.creada{
    background: #009f71 !important;
  }
  .status-style.pagada, .status-style2.pagada{
    background: #5f51fe !important;
  }
  .status-style.pago-pendiente, .status-style2.pago-pendiente{
    background: #21a5ff !important;
  }
  .status-style.pago-rechazado, .status-style2.pago-rechazado{
    background: #f4c430 !important;
  }
  .status-style.cancelada, .status-style2.cancelada{
    background: #fd3412 !important;
  }
  @media screen and (max-width: 1200px) {
    .informacion-consulta{
      margin-top: 1.5rem;
    }
  }
.btn_custom{
  outline:none; 
  border: none; 
  color: #fff;
}
.btn_cupon{
  background: #221D48;
  padding: 0 .5rem; 
  border-radius: 50%;
}
.btn_sin-pagar{
  background: #fe5642;
  padding: .5rem; 
  border-radius: 5px;
}
.btn_canjear{
  background: #221D48; 
  padding: .5rem; 
  border-radius: 5px;
}
.btn_cupon.showToken{
  background: #fe5642;
}
.consulta_cupon{
  font-size: 14px; 
  font-weight: normal;
}
.mb-0{
  margin-bottom: 0;
}
.modal-backdrop.fade.show{
  display: none;
}
.cupon_canjeado{
  background: #2CC3B1;
}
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
  .modal{
    z-index: 9999999999999999999999999999 !important;
  }
  .table-header{
    background: #2CC3B1;
    padding: .5rem 0;
  }
  .table-header th{
    color: #fff !important;
  }
  /* --------- Custom paginador ----------------- */
  .dataTables_wrapper .dataTables_paginate {
  background-color: #F9F9F9;
  color: #221D48;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
  margin-top: 5px; /* Aumenta el margen superior */
  padding: 8px 12px; /* Ajusta el padding para hacer los botones más pequeños */
  font-size: 14px; /* Tamaño de fuente más pequeño */
  /* border-radius: 10px; */
  background-color: #fff;
  color: #221D48 !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background-color: #221D48; /* Estilo del botón activo */
  color: #fff !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover, .dataTables_wrapper .dataTables_paginate .paginate_button:focus {
  background: #221D48 !important; /* Color de fondo en el hover */
  color: #fff;
}
.dataTables_filter {
  display: none;
}


</style>

<!-- Start mis-consultas Area -->
<div class="services-area py-5" id="vue-content" data-id="<?php echo $_SESSION['usuario']->ID_USUARIO; ?>">
  <div class="container" v-if="isUser">
    <div class="tab services-list-tab mis-consultas">
      <ul class="tabs mis-consultas-ul">
        <li class="mb-2 mis-consultas-li" style="max-height: 100px !important; min-height: 100px !important;">
          <a href="#" class="mis-consultas-a">
            <i class="flaticon-imagination"></i>
            <span>Perfil</span>
          </a>
        </li>
        <li class="mb-2 mis-consultas-li" style="max-height: 100px !important; min-height: 100px !important;">
          <a href="#" class="mis-consultas-a">
            <i class="flaticon-extrovert"></i>
            <span>Consultas</span>
          </a>
        </li>
        <li class="mb-2 mis-consultas-li" style="max-height: 100px !important; min-height: 100px !important;">
          <a href="#" class="mis-consultas-a">
            <i class="flaticon-extrovert"></i>
            <span>Paquetes</span>
          </a>
        </li>
      </ul>
      <div class="tab_content">
        <div class="tabs_item">
          <div class="row align-items-center">
            <div class="col-lg-1"></div>
            <div class="col-lg-11" style="width: 70vw !important; margin-left: 2rem;">
              <div class="services-tab-content">
                <h4 class="sub-title">Mi información</h4>
                <div class="services-quote" style="background: white;">
                  <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12 consulta-img">
                      <img src="./assets/images/gallery/gallery-1.jpg" alt="">
                    </div>
                    <div class="col-xl-9 col-md-6 col-sm-12">
                      <div class="row">
                        <div class="col-xxl-12 col-xl-12 col-md-12 col-sm-12">
                          <p class="text-dark">Nombre: {{usuario.NOMBRE}}</p>
                          <p class="text-dark">Correo: {{usuario.EMAIL}}</p>
                          <p class="text-dark">Fecha de nacimiento: {{usuario.FECHA_DE_NACIMIENTO}}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tabs_item">
          <div class="row align-items-center">
            <div class="col-lg-1"></div>
            <div class="col-lg-11" style="width: 70vw !important; margin-left: 2rem;">
              <div class="services-tab-content">
                <h4 class="sub-title">Mis consultas</h4>
                <div class="d-flex justify-content-end">
                  <p>{{total_consultas}} Consulta(s)</p>
                </div>
                <div class="services-quote" style="background: white; position:relative;" v-for="(consulta, index) in consultas" :key="consulta.ID">
                  <div class="row" style="position: relative;">
                    <div class="col-xl-3 col-md-6 col-sm-12 consulta-img">
                      <!-- <img src="./assets/images/gallery/gallery-1.jpg" alt=""> -->
                      <img :src="'<?php echo $global_public_repo;  ?>' + '/' + consulta.FOTO_INSTRUCTOR" alt="image">
                    </div>
                    <div class="col-xl-9 col-md-6 col-sm-12">
                      <div class="row">
                        <div class="col-xxl-6 col-xl-6 col-md-12 col-sm-12">
                          <p class="text-dark">Datos de entrenador</p>
                          <p class="text-dark mb-0">- {{consulta.NOMBRE_INSTRUCTOR}}</p>
                          <p class="text-dark mb-0">- {{consulta.EMAIL_INSTRUCTOR}}</p>
                          <p class="text-dark mb-0">- {{consulta.INFORMACION_INSTRUCTOR}}</p>
                        </div>
                        <div class="col-xxl-6 col-xl-6 col-12 informacion-consulta">
                          <p class="text-dark">Información de consulta</p>
                          <p class="text-dark mb-0">Fecha: {{formatearFecha(consulta.FECHA)}}</p>
                          <p class="text-dark mb-0">Horario: {{consulta.HORARIO}}</p>
                          <p class="text-dark mb-0">Costo: ${{consulta.COSTO}}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="status-style d-flex align-items-center justify-content-center" :class="consulta.STATUS">
                    <span>{{consulta.STATUS.replace(/-/g, ' ').charAt(0).toUpperCase() + consulta.STATUS.slice(1).replace(/-/g, ' ')}}</span>
                  </div>
                </div>
                <div class="services-quote" style="background: white;" v-if="total_consultas == 0">
                  <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12 consulta-img">
                      <img src="./assets/images/gallery/gallery-1.jpg" alt="">
                    </div>
                    <div class="col-xl-9 col-md-6 col-sm-12 d-flex align-items-center">
                      <p class="text-dark">Actualmente no tiene ninguna consulta</p>                      
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tabs_item">
          <div class="row align-items-center">
            <div class="col-lg-1"></div>
              <div class="col-lg-11" style="width: 70vw !important; margin-left: 2rem;">
                <div class="services-tab-content">
                  <h4 class="sub-title">Consultas en paquete</h4>
                  <div class="d-flex justify-content-end align-items-center">
                    <!-- <p>{{total_consultas}} Consulta(s)</p> -->
                    <label for="filtrar_reservaciones">Filtrar por: &nbsp;</label>
                    <div clss="select-filtro">
                      <select id="filtrar_reservaciones" class="custom-select">
                        <option value="">Todo</option>
                        <option value="canjear" selected>Sin Canjear</option>
                        <option value="canjeado">Canjeado</option>
                        <option value="no disponible">No disponible</option>
                      </select>
                    </div>
                  <div>
                </div>
              </div>
              <!-- Start Table -->
              <div class="membership-levels-area mt-3">
                <div class="container">
                  <div class="membership-levels-table table-responsive">
                    <table class="table table-striped myTable" id="datatable-reservas" style="width: 100%;">
                      <thead>
                        <tr class="table-header">
                          <th>NOMBRE</th>
                          <th>CUPÓN</th>
                          <th>STATUS</th>
                          <th></th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
              <!-- End Table -->
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>
    <!-- ---------- Modal ------------------ -->
    <div class="modal fade" id="modalReservacion" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">Personaliza tu reservación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-1"></div>
              <div class="col-10">
                <section style="z-index: 1 !important;">
                  <div class="container">
                    <div class="coachs-slides owl-carousel  owl-theme">
                      <div class="single-blog-item" 
                      v-for="(entrenador, index) in entrenadores" :key="entrenador.ID"
                      @click="seleccionar_entrenador(entrenador.ID)" 
                      :class="{ 'seleccionado': entrenadorSeleccionado === entrenador.ID }"
                      style="cursor:pointer;">
                        <div class="blog-image">
                          <img :src="'<?php echo $global_public_repo;  ?>' + '/' + entrenador.FOTO" alt="image" style="height: 200px; object-fit: cover; object-position: top">
                        </div>
                        <div class="blog-content">
                          <div class="meta">
                            <p>
                              <i class="flaticon-user"></i>
                              <span>{{entrenador.NOMBRE}}</span>
                            </p>
                          </div>
                          <h6><span>{{entrenador.INFORMACION}}</span></h6>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                <!-- End Coachs select -->
              </div>
              <div class="col-1"></div>
            </div>
            <div class="row">
              <div class="col-6 d-flex align-items-center justify-content-center">
                <input type="date" name="fecha" id="fecha" class="custom-select" v-model="fechaElegida">
              </div>
              <div class="col-6 d-flex align-items-center justify-content-center">
                <select name="" id="" v-model="horarioElegido" class="custom-select">
                  <option disabled value="0" class="list">Selecciona un horario</option>
                  <option class="list" v-for="(horario, index) in horariosSeleccionables" :key="index" :value="horario">{{ horario }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn_custom btn_canjear" @click="canjearReserva(cupon)">Canjear</button>
          </div>
        </div>
      </div>
    </div>
    <!-- ---------- Modal ------------------ -->
  <div class="container" v-if="!isUser">
  <div class="tab services-list-tab mis-consultas">
        <ul class="tabs mis-consultas-ul">
          <li class="mb-2 mis-consultas-li" style="max-height: 100px !important; min-height: 100px !important;">
            <a href="#" class="mis-consultas-a">
              <i class="flaticon-imagination"></i>
              <span>Perfil</span>
            </a>
          </li>
        </ul>
        <div class="tab_content">
          <div class="tabs_item">
            <div class="row align-items-center">
              <div class="col-lg-1"></div>
              <div class="col-lg-11"style="width: 70vw !important; margin-left: 1rem;">
                <div class="services-tab-content">
                  <h4 class="sub-title">Entrenador</h4>
                    <div class="services-quote" style="background: white; height: 25vh !important;">
                      <div class="row">
                        <div class="col-xl-6 col-md-6 col-sm-12 consulta-img">
                          <div class="row">
                            <div class="col-xxl-12 col-xl-12 col-md-12 col-sm-12">
                              <p class="text-dark">Nombre: {{entrenador.NOMBRE}}</p>
                              <p class="text-dark">Correo: {{entrenador.EMAIL}}</p>
                            </div>
                          </div>
                        </div>
                      <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="row">
                          <div class="col-xxl-12 col-xl-12 col-md-12 col-sm-12 mt-3">              
                            <button type="button" class="btn btn-outline-primary" v-on:click="getAuthUrl" v-if="!ACTIVE_ACCESS_TOKEN" >Autorizar</button>
                            <button type="button" class="btn btn-outline-warning" v-on:click="revokeAccess" v-if="ACTIVE_ACCESS_TOKEN" >Revocar</button>
                                                
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
  </div>
</div>
<!-- End mis-consultas Area -->
