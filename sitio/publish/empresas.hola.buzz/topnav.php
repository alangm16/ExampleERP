<?php
// Manejar la solicitud de cierre de sesión
if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
  session_unset();
  session_destroy();
  echo '<script type="text/javascript"> localStorage.removeItem("permalinkUsuario");window.location.replace("./login");</script>';
  
}
?>
<!--  Header Start -->
<script>
  var global_token = `<?= $token ?>`;
  var global_public_repo = `<?= $global_public_repo ?>`;
</script>
<header class="topbar" id="vue-topnav" style="box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);">
  <div class="with-vertical"><!-- ---------------------------------- -->
    <!-- Start Vertical Layout Header -->
    <!-- ---------------------------------- -->
    <nav class="navbar navbar-expand-lg p-0">


      <div class="collapse navbar-collapse d-flex w-100 align-items-center justify-content-between" id="navbarNav">
        <div class="d-flex w-100 align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <a id="toggle-sidebar" @click="openSidebar" class="nav-link nav-icon-hover-bg rounded-circle mx-0 ms-n1 d-flex d-lg-none align-items-center justify-content-center" type="button" aria-controls="offcanvasWithBothOptions" style="color: #3674f5;">
              <i class="ti ti-align-justified fs-7"></i>
            </a>
            <!-- <h4 class="ms-2 my-0">Gestiona tu Tarjeta de Presentación</h4> -->
          </div>
          <div class="fs-4">
            Bienvenido <strong>{{nombreUsuario}}</strong>
          </div>
          <ul class="navbar-nav flex-row ms-auto align-items-center" style="justify-content: space-between;">
            <!-- ------------------------------- -->
            <!-- start profile Dropdown -->
            <!-- ------------------------------- -->
            <li class="nav-item dropdown">
              <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" aria-expanded="false">
                <div class="d-flex align-items-center">
                  <div class="user-profile-img">
                    <img class="rounded-circle img-profile" width="50" height="50" alt="modernize-img" style="object-fit: cover;">
                  </div>
                </div>
              </a>
              <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1" style="z-index: 1000;">
                <div class="profile-dropdown position-relative" data-simplebar="">
                  <div class="py-3 px-7 pb-0">
                    <h5 class="mb-0 fs-5 fw-semibold">Perfil de usuario</h5>
                  </div>
                  <div class="d-flex align-items-center py-9 mx-7 border-bottom">
                    <img class="rounded-circle img-profile" width="80" height="80" alt="foto perfil" style="object-fit: cover;">
                    <div class="ms-3">
                      <h5 class="mb-1 fs-3">{{nombreUsuario}}</h5>
                    </div>
                  </div>
                  <div class="message-body">
                    <a href="#" class="py-8 px-7 mt-8 d-flex align-items-center">
                      <h4>Bienvenido</h4>
                    </a>
                    <a href="../../buzzmexico.com/c/<?= $_REQUEST["permalink"] ?>" class="py-8 px-7 mt-8 d-flex align-items-center" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
                      <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6 svg-icon svg-icon-primary svg-icon-2x">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" :style="{ fill: colorEmpresa }">
                          <title>Stockholm-icons / Shopping / Credit-card</title>
                          <desc>Created with Sketch.</desc>
                          <defs />
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24" />
                            <rect style=" fill: #3674f5; opacity: 0.3; " x="2" y="5" width="20" height="14" rx="2" />
                            <rect style=" fill: #3674f5; " x="2" y="8" width="20" height="3" />
                            <rect style=" fill: #3674f5; opacity: 0.3; " x="16" y="14" width="4" height="2" rx="1" />
                          </g>
                        </svg>
                      </span>
                      <div class="w-100 ps-3" >
                        <h6 class="mb-1 fs-3 fw-semibold lh-base">Mi tarjeta de presentación</h6>
                      </div>
                    </a>
                    <a v-bind:href="'../../buzzmexico.com/'+permalinkProfile" class="py-8 px-7 d-flex align-items-center" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
                      <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6 svg-icon svg-icon-primary svg-icon-2x">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" :style="{ fill: colorEmpresa }">
                          <title>Stockholm-icons / Layout / Layout-top-panel-2</title>
                          <desc>Created with Sketch.</desc>
                          <defs />
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24" />
                            <path d="M3,4 L20,4 C20.5522847,4 21,4.44771525 21,5 L21,7 C21,7.55228475 20.5522847,8 20,8 L3,8 C2.44771525,8 2,7.55228475 2,7 L2,5 C2,4.44771525 2.44771525,4 3,4 Z M10,10 L20,10 C20.5522847,10 21,10.4477153 21,11 L21,19 C21,19.5522847 20.5522847,20 20,20 L10,20 C9.44771525,20 9,19.5522847 9,19 L9,11 C9,10.4477153 9.44771525,10 10,10 Z" style=" fill: #3674f5;" />
                            <rect style=" fill: #3674f5; opacity: 0.3 ;" x="2" y="10" width="5" height="10" rx="1" />
                          </g>
                        </svg>
                      </span>
                      <div class="w-100 ps-3">
                        <h6 class="mb-1 fs-3 fw-semibold lh-base">Mi sitio web</h6>
                      </div>
                    </a>
                    <!-- COMENTADO PARA TICKET -->
                    <!-- <a href="" class="py-8 px-7 d-flex align-items-center" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
                      <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6 svg-icon svg-icon-primary svg-icon-2x">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" :style="{ fill: colorEmpresa }">
                          <title>Stockholm-icons / Communication / Clipboard-check</title>
                          <desc>Created with Sketch.</desc>
                          <defs />
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24" />
                            <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" style=" fill: #3674f5; opacity: 0.3 ;" />
                            <path d="M10.875,15.75 C10.6354167,15.75 10.3958333,15.6541667 10.2041667,15.4625 L8.2875,13.5458333 C7.90416667,13.1625 7.90416667,12.5875 8.2875,12.2041667 C8.67083333,11.8208333 9.29375,11.8208333 9.62916667,12.2041667 L10.875,13.45 L14.0375,10.2875 C14.4208333,9.90416667 14.9958333,9.90416667 15.3791667,10.2875 C15.7625,10.6708333 15.7625,11.2458333 15.3791667,11.6291667 L11.5458333,15.4625 C11.3541667,15.6541667 11.1145833,15.75 10.875,15.75 Z" style=" fill: #3674f5;" />
                            <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" style=" fill: #3674f5 ;" />
                          </g>
                        </svg>
                      </span>
                      <div class="w-100 ps-3">
                        <h6 class="mb-1 fs-3 fw-semibold lh-base">Login Empresarial</h6>
                      </div>
                    </a> -->
                  </div>
                  <div class="d-grid py-4 px-7 pt-8">
                  <a @click="logout" class="btn btn-outline-primary" style=" backgroundColor: #3674f5; borderColor: #3674f5; color: #FFFFFF ;">Cerrar sesión</a>
                    <!-- <a href="" class="btn btn-outline-primary" :style="{ backgroundColor: rgbaColorEmpresa, borderColor: rgbaColorEmpresa, color: colorSecundario }">Cerrar sesión</a> -->
                  </div>
                </div>
              </div>
            </li>
            <!-- ------------------------------- -->
            <!-- end profile Dropdown -->
            <!-- ------------------------------- -->
          </ul>
        </div>
      </div>
    </nav>
    <!-- ---------------------------------- -->
    <!-- End Vertical Layout Header -->
    <!-- ---------------------------------- -->
    <script src="../topnav.js" type="application/javascript"></script>
</header>
<!--  Header End -->

