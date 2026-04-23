<?php

?>

<style scoped>
  .sidebar-link {
    text-decoration: none;
    transition: color 0.3s;
  }
</style>

<!-- Sidebar Start -->
<div id="vue-leftnav"><!-- ---------------------------------- -->
  <!-- Start Vertical Layout Sidebar -->
  <div class="sidebar-header" style="margin-left: 80%;">
    <button id="remove-sidebar" @click="removeSidebar" style="border: none; background: none; padding: 8px 8px 8px 8px ;">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
        <path fill="#3674f5" d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
      </svg>
    </button>
  </div>
  <!-- ---------------------------------- -->
  <div class="brand-logo d-flex align-items-center justify-content-between">
  <a :href="'../inicio/' + permalinkUsuario" class="text-nowrap logo-img">
      <img v-if="logoEmpresa === logoNullCompara" :key="'default-logo'" src="../assets/images/profile/no-profile.png" alt="Logo-Dark" style="width: 90%; padding-top: 10px;">
      <img v-else :key="logoEmpresa" class="dark-logo" :src="logoEmpresa" alt="Logo-Dark" style="width: 90%; padding-top: 10px;">
    </a>
  </div>


  <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
    <ul id="sidebarnav">
      <!-- ---------------------------------- -->
      <!-- Home -->
      <!-- ---------------------------------- -->
      <li class="nav-small-cap">
        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
        <span class="hide-menu">General</span>
      </li>
      <!-- ---------------------------------- -->
      <!-- Dashboard -->
      <!-- ---------------------------------- -->
      <li class="sidebar-item">
      <a class="sidebar-link" :href="'../inicio/' + permalinkUsuario" aria-expanded="false" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
          <!-- <span>
            <i class="ti ti-aperture"></i>
          </span> -->
          <span class="svg-icon svg-icon-primary svg-icon-2x">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" :style="{ fill: colorEmpresa }">
              <title>Stockholm-icons / Home / Home</title>
              <desc>Created with Sketch.</desc>
              <defs />
              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <rect x="0" y="0" width="24" height="24" />
                <path d="M3.95709826,8.41510662 L11.47855,3.81866389 C11.7986624,3.62303967 12.2013376,3.62303967 12.52145,3.81866389 L20.0429,8.41510557 C20.6374094,8.77841684 21,9.42493654 21,10.1216692 L21,19.0000642 C21,20.1046337 20.1045695,21.0000642 19,21.0000642 L4.99998155,21.0000673 C3.89541205,21.0000673 2.99998155,20.1046368 2.99998155,19.0000673 L2.99999828,10.1216672 C2.99999935,9.42493561 3.36258984,8.77841732 3.95709826,8.41510662 Z M10,13 C9.44771525,13 9,13.4477153 9,14 L9,17 C9,17.5522847 9.44771525,18 10,18 L14,18 C14.5522847,18 15,17.5522847 15,17 L15,14 C15,13.4477153 14.5522847,13 14,13 L10,13 Z" style="fill: #3674f5" />
              </g>
            </svg>
          </span>
          <span class="hide-menu">Inicio</span>
        </a>
      </li>

      <li class="sidebar-item">
      <a class="sidebar-link" :href="'../empresa/' + permalinkUsuario" aria-expanded="false" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
          <!-- <span>
            <i class="ti ti-aperture"></i>
          </span> -->
          <span class="svg-icon svg-icon-primary svg-icon-2x">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" :style="{ fill: colorEmpresa }">
              <title>Stockholm-icons / Home / Building</title>
              <desc>Created with Sketch.</desc>
              <defs />
              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <rect x="0" y="0" width="24" height="24" />
                <path d="M13.5,21 L13.5,18 C13.5,17.4477153 13.0522847,17 12.5,17 L11.5,17 C10.9477153,17 10.5,17.4477153 10.5,18 L10.5,21 L5,21 L5,4 C5,2.8954305 5.8954305,2 7,2 L17,2 C18.1045695,2 19,2.8954305 19,4 L19,21 L13.5,21 Z M9,4 C8.44771525,4 8,4.44771525 8,5 L8,6 C8,6.55228475 8.44771525,7 9,7 L10,7 C10.5522847,7 11,6.55228475 11,6 L11,5 C11,4.44771525 10.5522847,4 10,4 L9,4 Z M14,4 C13.4477153,4 13,4.44771525 13,5 L13,6 C13,6.55228475 13.4477153,7 14,7 L15,7 C15.5522847,7 16,6.55228475 16,6 L16,5 C16,4.44771525 15.5522847,4 15,4 L14,4 Z M9,8 C8.44771525,8 8,8.44771525 8,9 L8,10 C8,10.5522847 8.44771525,11 9,11 L10,11 C10.5522847,11 11,10.5522847 11,10 L11,9 C11,8.44771525 10.5522847,8 10,8 L9,8 Z M9,12 C8.44771525,12 8,12.4477153 8,13 L8,14 C8,14.5522847 8.44771525,15 9,15 L10,15 C10.5522847,15 11,14.5522847 11,14 L11,13 C11,12.4477153 10.5522847,12 10,12 L9,12 Z M14,12 C13.4477153,12 13,12.4477153 13,13 L13,14 C13,14.5522847 13.4477153,15 14,15 L15,15 C15.5522847,15 16,14.5522847 16,14 L16,13 C16,12.4477153 15.5522847,12 15,12 L14,12 Z" style=" fill: #3674f5" />
                <rect :style="{ fill: colorEmpresa }" x="13" y="8" width="3" height="3" rx="1" />
                <path d="M4,21 L20,21 C20.5522847,21 21,21.4477153 21,22 L21,22.4 C21,22.7313708 20.7313708,23 20.4,23 L3.6,23 C3.26862915,23 3,22.7313708 3,22.4 L3,22 C3,21.4477153 3.44771525,21 4,21 Z" style="fill: #3674f5; opacity: 0.3 " />
              </g>
            </svg>
          </span>
          <span class="hide-menu">Empresa</span>
        </a>
      </li>

      <li class="sidebar-item">
      <a class="sidebar-link" :href="'../usuarios-empresariales/' + permalinkUsuario" aria-expanded="false" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
          <!-- <span>
            <i class="ti ti-aperture"></i>
          </span> -->
          <span class="svg-icon svg-icon-primary svg-icon-2x">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 512">
              <title>Stockholm-icons / Home / Building</title>
              <desc>Created with Sketch.</desc>
              <defs />
              <path fill="#3674f5" d="M96 224c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64m448 0c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64m32 32h-64c-17.6 0-33.5 7.1-45.1 18.6c40.3 22.1 68.9 62 75.1 109.4h66c17.7 0 32-14.3 32-32v-32c0-35.3-28.7-64-64-64m-256 0c61.9 0 112-50.1 112-112S381.9 32 320 32S208 82.1 208 144s50.1 112 112 112m76.8 32h-8.3c-20.8 10-43.9 16-68.5 16s-47.6-6-68.5-16h-8.3C179.6 288 128 339.6 128 403.2V432c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48v-28.8c0-63.6-51.6-115.2-115.2-115.2m-223.7-13.4C161.5 263.1 145.6 256 128 256H64c-35.3 0-64 28.7-64 64v32c0 17.7 14.3 32 32 32h65.9c6.3-47.4 34.9-87.3 75.2-109.4" />
            </svg>
          </span>
          <span class="hide-menu">Usuarios</span>
        </a>
      </li>
    </ul>
  </nav>
  <script src="../leftnav.js" type="application/javascript"></script>
</div>