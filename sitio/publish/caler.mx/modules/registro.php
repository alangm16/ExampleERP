<style>
  .form-container {
    min-height: 100vh;
    display: flex;
    align-items: flex-start; 
    justify-content: center;
    padding-top: 0.2rem;
    padding-bottom: 2rem;
    background: #f7f7f7;
  }

  .field-label {
    color: #0066AC;
  }

  .form-card {
    width: 100%;
    max-width: 36rem;
    display: flex;
    flex-direction: column;
    background-color: #f7f7f7;
    padding: 1.75rem;
    margin-top: -1rem;
  }
  #usuario {
    margin-bottom: 15px;
  }
  .form-grid {
    display: flex;
    gap: 1rem; 
    justify-content: space-between;
  }

  .form-grid .form-fields {
    width: 48%; 
  }

  .form-text {
    display: flex;
    text-align: center; 
    margin-top: 0.1rem;
    font-size: 0.875rem;
    width: 100%;
    display: block;
  }

  .form-footer {
    color: #0066AC;
  }

  .field-input {
    display: flex;
    height: 2.7rem;
    width: 100%; 
    width: 450px;
    border-radius: 0.70rem;
    border: 1px solid #d1d5db;
    background-color: #f9fafb;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
    transition: all 0.2s ease-in-out;
  }

  .password-container {
    display: flex;
    height: 2.7rem;
    width: 100%; 
    width: 450px;
    border-radius: 0.70rem;
    border: 1px solid #d1d5db;
    background-color: #f9fafb;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
    transition: all 0.2s ease-in-out;
  }

  .password-container .input-txt {
    width: 100%;
    border: none;
    background: transparent;
    outline: none;
    height: 100%;
    font-size: 0.85rem;
  }

  .field-input-nom {
    display: flex;
    height: 2.7rem;
    width: 100%; 
    width: 210px;
    border-radius: 0.70rem;
    border: 1px solid #d1d5db;
    background-color: #f9fafb;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
    transition: all 0.2s ease-in-out;
    margin-right: 100px;
  }

  /* Campos de entrada para apellido */
  .field-input-ap {
    display: flex;
    height: 2.7rem;
    width: 100%;
    width: 210px;
    border-radius: 0.70rem;
    border: 1px solid #d1d5db;
    background-color: #f9fafb;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
    transition: all 0.2s ease-in-out;
    margin-left: 120px;
  }

  .field-label-ap {
    margin-left: 125px;
    color: #0066AC;
  }

  .field-label-nom {
    color: #0066AC;
  }

  .form-title {
    font-weight: bold;
    font-size: 1.525rem;
    color: #0066AC;
    text-align: center; 
    margin-bottom: 10px;
    margin-top: -10px;
    width: 100%; 
    display: block; 
  }

  .submit-button {
    width: 100%;
    width: 450px;
    height: 3rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.375rem;
    font-size: 1.125rem;
    font-weight: 600;
    background-color: #0066AC;
    color: #ffffff;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s ease-in-out;
  }

  .submit-button:hover {
    background-color: #005D8C;
  }

  .submit-button:disabled {
    pointer-events: none;
    opacity: 0.5;
  }

  /* Ajustes responsivos */
  @media (min-width: 640px) and (max-width: 767px) {
    .form-container {
      padding: 1rem;
    }

    .form-card {
      gap: 1.5rem;
      max-width: 100%;
    }

    .form-title {
      font-size: 1.5rem;
    }

    .form-fields {
      gap: 1rem;
    }

    .form-grid {
      flex-direction: column;
      gap: 0.5rem;
    }

    .form-grid .form-fields {
      width: 100%; 
    }

    .field-input,.field-input-nom, .password-container {
      width: 100%;
    }

    .field-input-ap {
      width: 100%;
      margin-left: 0px;
      margin-bottom: 20px;
    }
    .field-label-ap {
      width: 100%; 
      margin-left: 0px;
      margin-bottom: 20px;
    }
    .form{
        margin-top: -30px;
    }
    .submit-button{
        width: 100%;
    }
  }

  @media (max-width: 640px) {
    .form-container {
      padding: 1rem;
    }

    .form-card {
      gap: 1.5rem;
      max-width: 100%;
    }

    .form-title {
      font-size: 1.5rem;
    }

    .form-fields {
      gap: 1rem;
    }

    .form-grid {
      flex-direction: column;
      gap: 0.5rem;
    }

    .form-grid .form-fields {
      width: 100%;
    }

    .field-input,.field-input-nom, .password-container {
      width: 100%; 
    }

    .field-input-ap {
      width: 100%;
      margin-left: -2px;
      margin-bottom: 20px;
    }
    .field-label-ap {
      width: 100%; 
      margin-left: -2px;
      margin-bottom: 20px;
    }
    .form{
        margin-top: -30px;
    }
    .submit-button{
        width: 100%;
    }
  }

  @media (max-width: 480px) {
    .form-title {
      font-size: 1.25rem; 
    }

    .submit-button {
      font-size: 1rem; 
    }

    .field-input, .password-container {
      font-size: 0.9rem; 
      padding: 0.5rem;
    }

    .field-label-nom, .field-label-ap {
      font-size: 0.7rem;
    }
    .submit-button{
        width: 100%;
    }
  }
</style>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse | Caler</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="registro-vue-app" class="form-container">
    <div class="form-card">
        <div class="logo-container">
            <div class="text-center">
                <a href="?view=inicio"> 
                    <img src="assets/img/logo.png" alt="Logo Caler" class="mx-auto mb-6 w-13 h-11">
                </a>
                <h2 class="form-title">Crear cuenta</h2>
                <p class="form-subtitle mb-3 text-gray-400">Regístrate y accede a nuestros cursos y asesorías</p>
            </div>
        </div>

        <form @submit.prevent="registrar" autocomplete="off" class="form w-full md:w-1/2 p-4 flex flex-col justify-center space-y-0.6">

          <label class="field-label text-xs font-semibold mb-1" for="email">Correo electrónico <span class="text-red-500"></span></label>
          <input type="email" id="email" v-model="form.email" placeholder="Correo electrónico" class="field-input" @blur="verificarLead" />
          <p class="error-msg text-xs min-h-[1em]">{{ errores.email ? errores.email : '\u00A0' }}</p>

          <div class="form-grid">
            <div class="form-fields">
              <label class="field-label-nom text-xs font-semibold mb-1" for="nombre">Nombre <span class="text-red-500"></span></label>
              <input type="text" id="nombre" v-model="form.nombre" placeholder="Nombre" class="field-input-nom" />
              <p class="error-msg">{{ errores.nombre ? errores.nombre : '\u00A0' }}</p>
            </div>
            <div class="form-fields">
              <label class="field-label-ap text-xs font-semibold mb-1" for="apellidos">Apellidos <span class="text-red-500"></span></label>
              <input type="text" id="apellidos" v-model="form.apellidos" placeholder="Apellidos" class="field-input-ap" />
            </div>
          </div>

          <label class="field-label text-xs font-semibold mb-1" for="usuario">Usuario <span class="text-red-500"></span></label>
          <input type="text" id="usuario" v-model="form.usuario" placeholder="Usuario" class="field-input" />

          <label class="field-label text-xs font-semibold mb-1" for="telefono">Teléfono <span class="text-red-500"></span></label>
          <input type="text" id="telefono" v-model="form.telefono" placeholder="Teléfono" class="field-input" />
          <p class="error-msg text-xs min-h-[1em]">{{ errores.telefono ? errores.telefono : '\u00A0' }}</p>

          <label class="field-label text-xs font-semibold mb-1" for="empresa">Empresa <span class="text-red-500"></span></label>
          <input type="text" id="empresa" v-model="form.empresa" placeholder="Empresa" class="field-input" />
          <p class="error-msg text-xs min-h-[1em]">{{ errores.empresa ? errores.empresa : '\u00A0' }}</p>

          <label class="field-label text-xs font-semibold mb-1" for="password">Contraseña <span class="text-red-500"></span></label>
          <div class="password-container relative mb-1 flex items-center">
            <input
              :type="ver_password ? 'text' : 'password'"
              id="password"
              v-model="form.password"
              placeholder="Contraseña"
              class="input-txt pr-10 rounded-lg py-1 px-2 text-xs w-full"
              autocomplete="new-password"
            />
            <button
              type="button"
              class="absolute top-1/2 right-2 -translate-y-1/2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 transition-all p-1.5 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-300"
              @click="ver_password = !ver_password"
              :aria-label="ver_password ? 'Ocultar contraseña' : 'Mostrar contraseña'"
              tabindex="-1"
            >
              <svg v-if="!ver_password" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
              </svg>
            </button>
          </div>
          <p class="error-msg text-xs min-h-[1em]">{{ errores.password ? errores.password : '\u00A0' }}</p>

          <button class="submit-button w-full mt-2 bg-blue-600 hover:bg-blue-700 transition text-white font-bold py-2 rounded-lg shadow text-xs flex items-center justify-center" type="submit" :disabled="cargando">
            <span v-if="cargando" class="animate-spin mr-2 inline-block w-4 h-4 border-2 border-white border-t-blue-600 rounded-full"></span>
            {{ cargando ? 'Registrando...' : 'Registrarse' }}
          </button>
          <p v-if="server_error" class="error-msg mt-2 text-center text-xs">{{ server_error }}</p>
          <p v-if="exito" class="text-green-700 mt-2 text-center font-semibold text-xs">{{ exito }}</p>
        </form>

        <div class="form-text">
            ¿Ya tienes cuenta?
            <a href="?view=login" class="form-footer">Inicia sesión</a>
        </div>
    </div>
</div>
<script src="modules/registro.js"></script>
</body>