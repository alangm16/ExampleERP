<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    }
    .dataTables_wrapper .dataTable th, 
    .dataTables_wrapper .dataTable td {
        vertical-align: top;
        white-space: nowrap; /* Evita que el contenido se divida en varias líneas */
        text-align: left; /* Alinea el texto a la izquierda */
    }
    .table th, .table td {
        overflow: hidden;
        text-overflow: ellipsis; /* Añade puntos suspensivos para texto largo */
        max-width: 200px; /* Ajusta según tus necesidades */
        word-wrap: break-word; /* Permite dividir las palabras largas */
    }
    .modal-dialog {
        max-width: 600px; /* Ajusta el ancho del modal para que se vea bien */
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" >
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"> Registro de Horarios Generales </h5>
                <!--end::Title-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Dropdown-->
                
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid" id="app-general">
        <div class="container">
            <div class="card card-custom">
                <div class="card-body pt-md-10 px-md-15">
                    <div class="table-responsive">
                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap">
                            <thead>
                                <tr>
                                    <th>Día de la Semana</th>
                                    <th>Hora Inicio</th>
                                    <th>Hora Cierre</th>
                                    <th>Dia Laboral</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(horario, index) in horarios" :key="index" v-cloak>
                                    <td>{{ horario.DIA_SEMANA }}</td>
                                    <td>{{ horario.HORA_INICIAL === '00:00:00' ? 'No laboral' : displayTime(horario.HORA_INICIAL) }}</td>
                                    <td>{{ horario.HORA_FINAL === '00:00:00' ? 'No laboral' : displayTime(horario.HORA_FINAL) }}</td>
                                    <td>{{ Number(horario.DIA_HABIL) === 1 ? 'Sí' : 'No' }}</td>
                                    <td>
                                        <a href="#" @click.prevent="openModal(index)">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true" ref="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Modificar Horario de {{ dia }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Hora de Inicio</label>
                        <div class="col-9">
                            <div class="input-group">
                                <select 
                                    v-model="inicio" 
                                    class="form-control" 
                                    :disabled="currentDay.DIA_HABIL == 0"
                                    required
                                >
                                    <option v-for="hora in horasApertura" 
                                            :key="hora" 
                                            :value="hora">
                                        {{ displayTime(hora) }}
                                    </option>
                                </select>
                            </div>      
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Hora de Cierre</label>
                        <div class="col-9">
                            <div class="input-group">
                                <select 
                                    v-model="cierre" 
                                    class="form-control" 
                                    :disabled="currentDay.DIA_HABIL == 0"
                                    required
                                >
                                    <option v-for="hora in horasCierre" 
                                            :key="hora" 
                                            :value="hora">
                                        {{ displayTime(hora) }}
                                    </option>
                                </select>
                            </div>      
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Día laboral </label>
                        <div class="col-9">
                            <span class="switch switch-primary">
                                <label>
                                    <input type="checkbox" checked="checked" v-model="currentDay.DIA_HABIL" :true-value="1" :false-value="0" />
                                    <span></span>
                                </label>
                            </span>   
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" v-on:click="saveChanges()">Guardar cambios</button>
            </div>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</div>
