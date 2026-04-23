<link rel="stylesheet" href="../assets/css/plugins.bundle.css">
<div class="container-fluid" id="vue-content">
  <div class="card w-100 position-relative overflow-hidden">
    <div class="d-flex align-items-center flex-wrap mr-2 px-4 py-3 border-bottom" style="gap: 30px;">
      <h4 class="card-title mb-0">Usuarios</h4>
			<div class="subheader-separator subheader-separator-ver mr-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
			<div class="ml-5" style="width: 245px;">
				<div class="input-group input-group-sm" style=" height: 40px;">
					<input type="search" class="form-control" v-model="buscador" placeholder="Bucar aquí">
					<div class="input-group-append">
						<span class="input-group-text" style="height: 100%;">
							<i class="la la-search"></i>
						</span>
					</div>
				</div>
			</div>
      <div class="ml-5" style="width: 245px;">
        <h4 class="card-title mb-0">Total de usuarios: {{allUsuarios.length}}</h4>
			</div>
		</div>
    <div class="card-body p-4">
      <div class="table-responsive mb-4 border rounded-1">
        <table class="table text-nowrap mb-0 align-middle">
          <thead class="text-dark fs-4">
            <tr>
              <th class="fs-4 fw-semibold mb-0">Nombre</th>
              <th class="fs-4 fw-semibold mb-0">Email</th>
              <th class="fs-4 fw-semibold mb-0">Permalink</th>
              <!-- <th class="fs-4 fw-semibold mb-0">Rol</th> -->
              <th class="fs-4 fw-semibold mb-0" style=" display:flex; gap: 15px;">
                Miembro desde
                <button @click="ordenarPorFecha" class="btn btn-sm btn-outline-secondary">
                  <i :class="ordenAscendente ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                </button>
              </th>
              <th class="fs-4 fw-semibold mb-0">Editar</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="usuario in usuariosOrdenados" :key="usuario.ID">
              <td class="mb-0 fw-normal fs-4">
                <div style="width: 7em; word-wrap: break-word; white-space: normal;">
                  {{ usuario.NOMBRE }}
                  <br>
                  <div style="word-wrap: break-word; white-space: normal; font-size:0.7rem; color:#7b7b7b;">
                    {{ usuario.PUESTO }}
                  </div>
                </div>
              </td>
              <td class="mb-0 fw-normal fs-4">
                <div style="width: 11em; word-wrap: break-word; white-space: normal;">
                  {{ usuario.EMAIL }}
                </div>
              </td>
              <td class="mb-0 fw-normal fs-4">
                <div style="width: 7em; word-wrap: break-word; white-space: normal;">
                  {{ usuario.PERMALINK }}
                </div>
              </td>
              <!-- <td class="mb-0 fw-normal fs-4">
                <div style="width: 7em; word-wrap: break-word; white-space: normal;">
                  {{ usuario.PUESTO }}
                </div>
              </td> -->
              <td class="mb-0 fw-normal fs-4">
                <div style="width: 10em; word-wrap: break-word; white-space: normal;">
                  {{ usuario.FECHA_CREACION }}
                </div>
              </td>
              <td>
                <div class="dropdown" style="width: 5em;">
                  <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style=" backgroundColor: #3674f5; border: #3674f5;" @mouseover="applyHoverColor" @mouseout="removeHoverColor">
                    Opciones
                  </button>
                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" :href="'../editar-usuario/' + usuario.PERMALINK">Editar usuario</a>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- <script src="../assets/js/plugins.bundle.js"></script> -->
<script src="../panel/usuarios-empresariales.js"></script>