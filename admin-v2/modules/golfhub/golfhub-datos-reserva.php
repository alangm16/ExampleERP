<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Agregar jugadores</h5>
            </div>
            <div class="d-flex">
                <button @click="actualizarReserva()" class="btn btn-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                    <i class="fas fa-save"></i>
                </button>
            </div>
            <!--end::Info-->
        </div>
    </div>

    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <div class="row">
                <div class="col">
                    <!--begin::Card-->
                    <div class="card card-custom example example-compact">
                        <div class="card-header">
                            <h3 class="card-title">Datos sobre la reserva</h3>
                        </div>
                        <!--begin::Form-->
                        <form class="form">
                            <div class="card-body">

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">ID</label>
                                    <div class="col-lg-2 col-md-4 col-sm-12">
                                        <input v-model="reservacion.ID" disabled type="text" class="form-control" placeholder="ID" />
                                    </div>
                                </div>

                                <div class="form-group row" v-if="!id_bahia">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Correo</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="reservacion.EMAIL" type="text" class="form-control" placeholder="Correo electrónico" />
                                    </div>
                                </div>

                                <div class="form-group row" v-if="id_bahia">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Correo</label>
                                    <div class="input-group mb-3 col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="cliente_principal.EMAIL" type="text" class="form-control" :placeholder="`Cliente`">
                                        <div class="input-group-append">
                                            <button @click="buscarCliente(cliente_principal)" class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Cliente</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="reservacion.NOMBRE" type="text" class="form-control" placeholder="Nombre del cliente" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Fecha</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="reservacion.FECHA" type="date" class="form-control" placeholder="Fecha" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Entrada</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="reservacion.HORA_ENTRADA" type="time" class="form-control" placeholder="Hora de entrada" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Salida</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <input disabled v-model="reservacion.HORA_SALIDA" type="time" class="form-control" placeholder="Hora de salida" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Zona</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <select :disabled="!id_bahia" v-model="reservacion.ZONA" class="form-control">
                                            <option disabled :value="''">Seleccionar zona</option>
                                            <option v-for="zona in zonas_disponibles" :value="zona.value">{{zona.text}}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row" v-if="id_checkin || id_bahia">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Tipo de pago</label>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <select :disabled="!id_bahia" v-model="reservacion.TIPO_PAGO" class="form-control">
                                            <option disabled :value="''">Seleccionar pago</option>
                                            <option v-for="pago in pagos_disponibles" :value="pago.value">{{pago.text}}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label text-right col-lg-3 col-sm-12">Total</label>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <input :disabled="!id_bahia" v-model="reservacion.TOTAL" type="text" class="form-control" placeholder="Total a pagar" />
                                    </div>
                                </div>
                                <hr>
                                <div class="container text-center" v-for="(bahia,idxBahia) in reservacion.BAHIAS" v-if="!id_bahia">
                                    <h6>Jugadores de {{bahia.NOMBRE}}</h6>
                                    <div class="form-group row justify-content-center" v-for="(cliente, idx) in filterClientesByBahiaId(bahia.ID)">
                                        <div class="input-group mb-3 col-lg-6 col-md-6 col-sm-12">
                                            <input disabled v-model="cliente.EMAIL" type="text" class="form-control" :placeholder="`Cliente ${idx + 1}`">
                                            <div class="input-group-append">
                                                <button @click="buscarCliente(cliente)" class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="container text-center" v-if="id_bahia">
                                    <h6 style="margin-bottom: 30px;">Datos de la Bahía</h6>

                                    <div class="form-group row">
                                        <label class="col-form-label text-right col-lg-3 col-sm-12">Nombre</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input disabled v-model="bahia.NOMBRE" type="text" class="form-control" placeholder="Nombre de la Bahía" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label text-right col-lg-3 col-sm-12">Piso</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input disabled v-model="bahia.PISO" type="text" class="form-control" placeholder="Nombre de la Bahía" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label text-right col-lg-3 col-sm-12">Precio</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input disabled v-model="bahia.PRECIO" type="text" class="form-control" placeholder="Nombre de la Bahía" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label text-right col-lg-3 col-sm-12">Costo extra</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input v-model="bahia.COSTO_EXTRA" type="text" class="form-control" placeholder="Nombre de la Bahía" />
                                        </div>
                                    </div>

                                    <div class="form-group row" v-if="id_checkin || id_bahia">
                                        <label class="col-form-label text-right col-lg-3 col-sm-12">Número de jugadores</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <select @change="changeJugadoresBahia()" v-model="bahia.JUGADORES" class="form-control">
                                                <option disabled :value="0">Número de jugadores</option>
                                                <option v-for="num in [1,2,3,4]" :value="num">{{num}}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="container text-center" v-if="bahia.JUGADORES > 0">
                                        <h6 style="margin-bottom:30px;">Jugadores de {{bahia.NOMBRE}}</h6>
                                        <div class="form-group row justify-content-center" v-for="(cliente, idx) in clientes">
                                            <div class="input-group mb-3 col-lg-6 col-md-6 col-sm-12">
                                                <input disabled v-model="cliente.EMAIL" type="text" class="form-control" :placeholder="`Cliente ${idx + 1}`">
                                                <div class="input-group-append">
                                                    <button @click="buscarCliente(cliente)" class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Card-->
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-buscar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservar-bahia-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-reservar-bahia-label">Agregar Cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-2 col-form-label">Correo</label>
                        <div class="col-9">
                            <div class="input-group col-lg-12 col-md-12 col-sm-12">
                                <input v-model="cliente_buscado.EMAIL" type="text" class="form-control" placeholder="Correo del cliente">
                                <div class="input-group-append">
                                    <button @click="buscarClienteDB()" class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center text-center" v-if="cliente_no_encontrado">
                        <div class="col bg-light-danger px-6 py-8 rounded-xl">
                            <span>
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                <i class="fas fa-exclamation-triangle fas-2x text-danger"></i>
                                <!--end::Svg Icon-->
                            </span>
                            <span class="text-danger font-weight-bold font-size-h6 mt-2">No se ha encontrado un jugador</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const id_reserva = `<?= @$_REQUEST['id_reserva'] ?>`;
    const id_bahia = `<?= @$_REQUEST['id_bahia'] ?>`;
    const id_checkin = `<?= @$_REQUEST['id_checkin']; ?>`;
</script>