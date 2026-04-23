<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">

    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mapa de bahías</h5>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Actions-->
                <p class="mr-2" style="margin-bottom:0px;">
                    {{formatDate}} - {{HORA}}
                </p>
                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>



    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">

            <div class="accordion accordion-solid accordion-panel accordion-svg-toggle" id="accordionExample8" style="margin-bottom: 10px;">
                <div class="card">
                    <div class="card-header" id="headingOne8">
                        <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne8" aria-expanded="false">
                            <div class="card-label">Filtros</div>
                            <span class="svg-icon">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                        <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                        <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span>
                        </div>
                    </div>
                    <div id="collapseOne8" class="collapse" data-parent="#accordionExample8">
                        <div class="card-body">
                            <!--begin: Search Form-->
                            <form>

                                <div class="row mb-8 align-middle">

                                    <div class="col-lg-3 mb-lg-0 mb-6">
                                        <label>Fecha:</label>
                                        <div class="input-group timepicker">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="la la-clock-o"></i>
                                                </span>
                                            </div>
                                            <input class="form-control" id="fecha_seleccionada" type="text" readonly="true">

                                        </div>
                                    </div>

                                    <div class="col-lg-3 mb-lg-0 mb-6">
                                        <label>Hora 1:</label>
                                        <div class="input-group timepicker ml-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="la la-clock-o"></i>
                                                </span>
                                            </div>
                                            <input placeholder="Selected time" type="text" id="hora_seleccionada" class="form-control timepicker" readonly="true">
                                        </div>
                                    </div>

                                    <div class="col-lg-3 mb-lg-0 mb-6">
                                        <label>Hora 2:</label>
                                        <div class="input-group timepicker ml-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="la la-clock-o"></i>
                                                </span>
                                            </div>
                                            <input placeholder="Selected time" type="text" id="hora_seleccionada2" class="form-control timepicker" readonly="true">
                                        </div>
                                        <span class="text-danger">{{error_rango_horas ? 'La hora 1 no puede ser mayor a la hora 2': ''}}</span>
                                    </div>
                                    <div class="col-lg-3 mb-lg-0 mb-6">
                                        <button class="btn btn-secondary btn-secondary--icon ml-2" @click="resetear_filtros()" style="margin-top:25px;">
                                            <span>
                                                <i class="la la-close"></i>
                                                <span>Borrar los filtros</span>
                                            </span>
                                        </button>


                                    </div>



                                </div>
                            </form>
                            <!--end: Search Form-->
                        </div>
                    </div>
                </div>
            </div>

            <div style="height: 110%;" class="row d-flex justify-content-center align-items-center" v-if="loading">
                <div class="spinner-grow" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            </br>
            <div v-if="!loading" class="row" v-for="piso in pisos" :key="piso.ID">

                <div class="col-lg-1" style="padding: 2px;" v-for="bahia in filtrarBahiaPorPiso[piso.ID]" :key="bahia.ID">

                    <div v-show="!loading" class="card card-custom card-stretch" :class="bahia.styles.bg_color">
                        <div class="card-header justify-content-center" style="padding: 5px; text-align: center; min-height:0px;">
                            <h5 :style="(piso.NOMBRE.length > 8) ? 'font-size:1rem' : ''" class="">{{bahia.NOMBRE}}</h5>
                            <!-- <div class="card-title">
                            </div> -->
                        </div>
                        <div class="card-body text-center d-flex flex-column justify-content-around align-items-center" style="padding:10px;">
                            <p>{{piso.NOMBRE}}</p>
                            <div v-if="bahia.TIPO == 'mini golf'">
                                <p v-if="bahia.precio_BAHIA == '160.000'">18 Hoyos</p>
                                <p v-if="bahia.precio_BAHIA == '100.000'">9 Hoyos</p>
                            </div>
                            <!-- {{bahia.precio_BAHIA}} -->
                            <span v-if="bahia.status != 'disponible' ">
                                <small>
                                    {{stringHoras(bahia) }}

                                </small>
                                <small class="text-danger"> {{bahia.estado}} </small>
                            </span>

                            <!-- <a v-if="bahia.status === 'disponible'" v-bind:href="'./?view=golfhub-checkin&menu=golfhub-checkin&id_bahia='+bahia.ID" class="btn font-weight-bold btn-pill btn-sm mt-4" :class="bahia.styles.button">
                                Checkin
                            </a> -->
                            <a
                                v-if="bahia.status === 'disponible'"
                                href="#"
                                @click.prevent="irACheckin(bahia.ID)"
                                class="btn font-weight-bold btn-pill btn-sm mt-4"
                                :class="bahia.styles.button">
                                Checkin
                            </a>
                            <!-- <a @click="verReserva(bahia)" v-if="bahia.status === 'ocupada'" class="btn font-weight-bold btn-pill btn-sm mt-4" :class="bahia.styles.button">
                                    Info
                                </a>
                                <a @click="verReserva(bahia)" v-if="bahia.status === 'reservada'" class="btn font-weight-bold btn-pill btn-sm mt-4" :class="bahia.styles.button">
                                    Info
                                </a> -->
                            <a v-if="bahia.status === 'reservada' || bahia.status === 'ocupada'"
                                @click="verReserva(bahia)"
                                class="btn font-weight-bold btn-pill btn-sm mt-4"
                                :class="bahia.styles.button">
                                Info
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!--end::Container-->
        </div>
        <!--end::Entry-->
        <!-- Modal: Beggin -->
        <div class="modal fade" id="modal-ver-reserva" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{reservacion_modal.title_modal}}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body" id="modalBodyReserva">
                        <div class="row justify-content-center">
                            <div class="col-11">
                                <div class="form-group row">
                                    <label class="sr-only">Correo</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fas fa-at"></i></div>
                                        </div>
                                        <input v-model="cliente_modal.EMAIL" type="text" class="form-control" placeholder="Correo" disabled>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="button-addon2" @click="buscarCliente(cliente_modal)"><i class="fas fa-search"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11">
                                <div class="form-group row">
                                    <label class="sr-only">Nombre</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fas fa-user"></i></div>
                                        </div>
                                        <input v-model="cliente_modal.NOMBRE" type="text" class="form-control" placeholder="Nombre" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11">
                                <div class="form-group row">
                                    <label class="sr-only">Zona</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">Zona</div>
                                        </div>
                                        <select v-model="reservacion_modal.ZONA" class="form-control">
                                            <option value="driving zone">Driving zone</option>
                                            <option value="simulador">Simulador</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11">
                                <div class="form-group row">
                                    <label class="sr-only">Tipo de pago</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">Pago</div>
                                        </div>
                                        <select :disabled="reservacion_modal.TIPO_PAGO =='mercadopago'" v-model="reservacion_modal.TIPO_PAGO" class="form-control">
                                            <option value="tarjeta">Tarjeta</option>
                                            <option value="efectivo">Efectivo</option>
                                            <option value="otro">Otro</option>
                                            <option v-if="reservacion_modal.TIPO_PAGO =='mercadopago'" value="mercadopago">Mercado Pago</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11">
                                <div class="form-group row">
                                    <label class="sr-only">Fecha</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">Fecha</div>
                                        </div>
                                        <input v-model="reservacion_modal.FECHA" type="text" class="form-control" placeholder="Nombre" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11" style="padding-left: 0px;">
                                <div class="form-row aling-items-center">
                                    <div class="col">
                                        <label class="sr-only">Hora de entrada</label>
                                        <div class="input-group mb-1 mr-sm-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-hourglass-start"></i></div>
                                                <div v-if="reservacion_modal.ID" class="input-group-text">Hora de entrada</div>
                                            </div>
                                            <input :disabled="reservacion_modal.ID" type="time" v-model="reservacion_modal.HORA_ENTRADA" class="form-control" placeholder="Hora de entrada" id="hora_entrada_modal">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="sr-only">Hora de salida</label>
                                        <div class="input-group mb-1 mr-sm-2">
                                            <div v-if="!reservacion_modal.ID">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="fas fa-hourglass-end"></i></div>
                                                </div>
                                                <!-- <input type="time" v-model="reservacion_modal.HORA_SALIDA" class="form-control" placeholder="Hora de salida" id="hora_salida_modal"> -->
                                                <select @change="addExtraBahia" v-model="reservacion_modal.HORA_SALIDA" class="form-control">
                                                    <option v-for="hora_salida_rm in getHorasSalidaModal()" :value="hora_salida_rm" :disabled="reservacion_modal.HORA_SALIDA!=reservacion_modal.HORA_SALIDA_BD">{{hora_salida_rm}}</option>
                                                </select>
                                                <small v-if="!validaciones.horas" id="emailHelp" class="form-text text-danger">La hora de salida debe ser mayor a la hora de entrada</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h3 class="text-center mb-5">Bahías reservadas</h3>
                        <div
                            v-for="(bahia, index) in reservacion_modal.BAHIAS"
                            class="row mt-5 justify-content-center rounded mb-5 p-3"
                            style="border: 1px solid #EBEDF3;"
                            :id="`bahiaReservada${bahia.ID}`">

                            <div class="card-header w-100 d-flex justify-content-between align-items-center mb-10">
                                <div class="card-title m-0">
                                    <h3 class="card-label">{{index + 1}} - Datos de la bahía</h3>
                                </div>
                                <div class="card-toolbar">
                                    <button @click="gestionarCheckout('checkout', index)" type="button" class="btn btn-info font-weight-bold">Checkout</button>
                                    <a class="btn btn-danger btn-icon" @click="eliminar_bahia(index)">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4">
                                <label>Jugadores</label><br>
                                <select @change="adminClientes(bahia)" v-model="bahia.JUGADORES" class="form-control" aria-label="Default select example">
                                    <option :value="1">1</option>
                                    <option :value="2">2</option>
                                    <option :value="3">3</option>
                                    <option :value="4">4</option>
                                </select>
                                <span class="form-text text-muted">Número de jugadores</span>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4">
                                <label>Piso</label><br>
                                <select v-model="bahia.PISO" @change="bahia.ID = ''" class="form-control" aria-label="Elije un piso">
                                    <option :value="''" disabled>
                                        Elije un piso
                                    </option>
                                    <option v-for="(piso, idx) in filterPisos(index)" :value="piso.NOMBRE">
                                        {{piso.NOMBRE}}
                                    </option>
                                </select>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4">
                                <label>Bahía</label><br>
                                <select v-model="bahia.ID" class="form-control" aria-label="Elije una bahía">
                                    <option :value="''" disabled>
                                        Elije una bahía
                                    </option>
                                    <option v-for="(bahiaByPiso, idx) in filtrarBahiasPorPisoModal(bahia.PISO)" :value="bahiaByPiso.ID" v-if="!estaAgregada(bahiaByPiso.ID, index)">
                                        {{bahiaByPiso.NOMBRE}}
                                    </option>
                                </select>
                            </div>
                            <div v-if="reservacion_modal.ID" class="col-6">
                                <label class="sr-only">Hora de salida</label>
                                <div class="input-group mb-1 mr-sm-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fas fa-hourglass-end"></i></div>
                                        <div class="input-group-text">Hora de salida</div>
                                    </div>
                                    <input :disabled="reservacion_modal.ID" type="time" v-model="bahia.HORA_SALIDA" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-row" style="padding-left: 5px;">
                                    <label class="sr-only">Tiempo extra</label>
                                    <div class="input-group mb-1 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fas fa-hourglass-end"></i></div>
                                            <div class="input-group-text">Tiempo extra</div>
                                        </div>
                                        <select @change="addExtraBahia(index)" v-model="bahia.HORA_SALIDA" class="form-control col-4" id="horas_extra_bahia">
                                            <option v-for="hora_salida_rm in getHorasSalidaModal()" :value="hora_salida_rm" :disabled="reservacion_modal.HORA_SALIDA_BD!=bahia.HORA_SALIDA">{{hora_salida_rm}}</option>
                                        </select>
                                        <small v-if="!validaciones.horas" id="emailHelp" class="form-text text-danger">La hora de salida debe ser mayor a la hora de entrada</small>
                                        <div class="input-group-apend">
                                            <div class="input-group-text">${{bahia.EXTRA}} MXN</div>
                                        </div>
                                        <!-- <input disabled type="text" v-model="bahia.EXTRA" class="form-control" placeholder="Extra por tiempo"> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-12" v-if="bahia.JUGADORES <= 1 && reservacion_modal.ZONA !== 'simulador'">
                                <div class="radio-inline mt-5" style="width:60%;">
                                    <label class="mt-2 mr-5">Tipo:</label>
                                    <label class="radio radio-primary">
                                        <input v-model="bahia.TIPO" value="Infantil" type="radio" checked="checked">
                                        <span></span>Infantil
                                    </label>
                                    <label class="radio radio-primary">
                                        <input v-model="bahia.TIPO" value="Senior" type="radio">
                                        <span></span>Senior
                                    </label>
                                    <label class="radio radio-primary">
                                        <input v-model="bahia.TIPO" value="General" type="radio">
                                        <span></span>General
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-5" v-if="bahia.JUGADORES>=1 && bahia.INVITADO!='1'">
                                <h4 class="text-center">Jugadores</h4>
                                <div class="rounded card mt-5 p-5" v-for="(clienteBahia, idxCliente) in bahia.CLIENTES">
                                    <h5>Jugador {{idxCliente + 1}}</h5>
                                    <div class="input-group">
                                        <input v-model="clienteBahia.EMAIL" type="txt" class="form-control" placeholder="Email" disabled />
                                        <div class="input-group-append">
                                            <button @click="buscarCliente(clienteBahia)" class="btn btn-outline-primary" data-toggle="tooltip" data-placement="top" title="Buscar cliente"><i class="fas fa-search"></i></button>
                                            <!-- <button class="btn btn-outline-warning" @click="limpiarCliente(clienteBahia)" data-toggle="tooltip" data-placement="top" title="Limpiar cliente">
																		<i class="fas fa-eraser"></i>
																	</button> -->
                                        </div>
                                    </div>
                                    <input v-model="clienteBahia.NOMBRE" type="txt" class="form-control mt-4" placeholder="Nombre completo" disabled />
                                </div>
                            </div>

                        </div>
                        <!-- <div class="row mt-3" v-if="reservacion_modal.BAHIAS.length < 2">
                            <button class="btn btn-light" @click="agregar_bahia()"><i class="fas fa-plus"></i> Agregar bahía </button>
                        </div>-->
                    </div>
                    <div class="modal-footer justify-content-between align-items-center">
                        <div class="row">
                            <p class="text-danger font-weight-bold m-0 h5">Total: ${{precio_total}} MXN</p>
                        </div>
                        <div class="row">
                            <button :disabled="!reservacionValida" @click="guardarDataCheckin()" type="button" class="btn btn-primary font-weight-bold mr-2" data-dismiss="modal">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal: End -->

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

                        <form class="quick-search-form">
                            <div class="form-group">
                                <label>Nombre, correo o teléfono</label>
                                <div class="input-icon input-icon-right">
                                    <input v-model="cliente_buscado.TERM" type="text" class="form-control" placeholder="Nombre, ID, correo o teléfono del cliente">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>
                        </form>

                        <!-- dropdown:beggin -->
                        <div v-if="search_cliente_error" class="text-muted text-center">
                            {{search_cliente_message}}
                        </div>
                        <div class="text-center" v-if="loading_cliente">
                            <div class="spinner-border" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <div v-show="clientes_encontrados.length > 0" class="font-size-sm text-primary font-weight-bolder text-uppercase mb-2">
                            CLIENTES
                        </div>
                        <div v-show="clientes_encontrados.length > 0" id="clientes_items" class="quick-search-wrapper scroll ps ps--active-y" data-scroll="true" data-height="200" style="height: 200px; overflow: hidden;">
                            <div class="quick-search-result">
                                <div class="mb-10">
                                    <!-- Cliente item -->
                                    <div v-for="cliente_encontrado in clientes_encontrados" class="d-flex align-items-center flex-grow-1 mb-2">
                                        <div class="symbol symbol-30 bg-transparent flex-shrink-0">
                                            <!-- <img src="https://preview.keenthemes.com/metronic/theme/html/demo1/dist/assets/media/svg/files/doc.svg" alt=""> -->
                                            <div class="symbol symbol-40 symbol-light-dark flex-shrink-0">
                                                <span class="symbol-label font-size-h4 font-weight-bold">
                                                    {{cliente_encontrado.NOMBRE[0]}}
                                                </span>
                                            </div>

                                        </div>
                                        <div @click="elegirCliente(cliente_encontrado)" class="d-flex flex-column ml-3 mt-2 mb-2 c-pointer">
                                            <a class="font-weight-bold text-dark text-hover-primary">
                                                {{cliente_encontrado.NOMBRE}}
                                            </a>
                                            <span class="font-size-sm font-weight-bold text-muted">
                                                {{cliente_encontrado.EMAIL}}
                                            </span>
                                        </div>
                                    </div>
                                    <!-- End: Cliente item -->
                                </div>
                            </div>
                        </div>
                        <!-- dropdown:end -->

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>