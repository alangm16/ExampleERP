<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">

    <div class="d-flex align-items-center flex-wrap mr-2">
      <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Preguntas frecuentes</h5>
      <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
      <div class="ml-5" style="width: 245px;">
        <div class="input-group input-group-sm">
          <input type="search" class="form-control" id="customSearch" placeholder="Buscar pregunta...">
          <div class="input-group-append">
            <span class="input-group-text"><i class="la la-search"></i></span>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex align-items-center">
      <button id="btn-crear-pregunta" class="btn btn-primary font-weight-bolder btn-sm">
        <i class="fas fa-plus"></i>
        Crear nueva pregunta
      </button>
    </div>
  </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-faq" style="padding: 0px; position: relative; top: 15px;">
  <div class="d-flex flex-column-fluid">
    <div class="container-fluid" v-cloak>
      <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
          <div class="card-body">

            <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-preguntas">
              <thead>
                <tr>
                  <th>Orden</th>
                  <th>Pregunta</th>
                  <th>Respuesta</th>
                  <th>Opciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="pregunta in preguntasFiltradas" :key="pregunta.ID">
                  <td>{{ pregunta.ORDEN }}</td>
                  <td>{{ pregunta.PREGUNTA }}</td>
                  <td style="max-width: 400px; white-space: normal; overflow-wrap: break-word;">
                    {{ pregunta.RESPUESTA }}
                    <div v-if="pregunta.LINK_EXTERNO">
                      <a :href="pregunta.LINK_EXTERNO" target="_blank">Revisar link</a>
                    </div>
                  </td>
                  <td>
                    <div class="dropdown">
                     <button 
                        class="btn btn-sm btn-primary dropdown-toggle" 
                        type="button" 
                        data-toggle="dropdown"
                        style="background-color:#F3F6F9; color:#0048BC; border:none;"
                        onmouseover="this.style.backgroundColor='#0048BC'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#F3F6F9'; this.style.color='#0048BC';"
                      >
                        Opciones
                      </button>

                      <div class="dropdown-menu">
                        <a class="dropdown-item editar-pregunta" href="#" :data-id="pregunta.ID">
                          Editar
                        </a>
                        <a class="dropdown-item eliminar-pregunta" href="#" :data-id="pregunta.ID">
                          Eliminar
                        </a>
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
  </div>

  <!-- Modal Preguntas -->
  <div class="modal fade" id="modalPreguntas" tabindex="-1" role="dialog" aria-labelledby="modalPreguntasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modalPreguntasLabel">{{ tituloModal }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <form id="form-preguntas" @submit.prevent="guardarPregunta">
            <input type="hidden" v-model="formPregunta.ID">

            <div class="row">
              <!-- Orden -->
              <div class="col-md-2">
                <div class="form-group">
                  <label for="orden">Orden</label>
                  <input type="number" min="1" class="form-control" id="orden" v-model="formPregunta.ORDEN" placeholder="#" required>
                </div>
              </div>

              <!-- Pregunta -->
              <div class="col-md-10">
                <div class="form-group">
                  <label for="pregunta">Título de la pregunta</label>
                  <input type="text" class="form-control" id="pregunta" v-model="formPregunta.PREGUNTA" placeholder="Escribe la pregunta" required>
                </div>
              </div>
            </div>

            <!-- Respuesta -->
            <div class="form-group">
              <label for="respuesta">Respuesta</label>
              <textarea class="form-control" id="respuesta" rows="5" v-model="formPregunta.RESPUESTA" placeholder="Escribe la respuesta a la pregunta." required></textarea>
            </div>

            <!-- Link externo -->
            <div class="form-group">
              <label for="linkExterno">Link externo (opcional)</label>
              <input type="url" class="form-control" id="linkExterno" v-model="formPregunta.LINK_EXTERNO" placeholder="Coloca un link si es necesario.">
            </div>
          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" @click="guardarPregunta">Guardar Cambios</button>
        </div>

      </div>
    </div>
  </div>

</div>
