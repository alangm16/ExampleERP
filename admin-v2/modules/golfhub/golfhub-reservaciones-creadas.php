<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Crear Reservación
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold">GolfHub</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid"> 
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link" href="./?view=golfhub-crear-reservacion&menu=golfhub-crear-reservacion">
                                        <span class="nav-icon">
                                            <i class="far fa-clipboard"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Crear Reservación</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-check"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Reservaciones Creadas</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body">
                        <form class="form" id="kt_form">
                            <div class="tab-content">
                                <!--begin::Tab-->
                                <div class="tab-pane show active px-7" role="tabpanel">
                                    <!--begin::Row-->
                                    <div class="card-body">
                                        <!--begin: Datatable-->
                                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-reservaciones">
                                            <thead>
                                                <tr>
                                                    <th>Cliente</th>
                                                    <th>Fecha y hora</th>
                                                    <th>Zona</th>
                                                    <th>Total</th>
                                                    <th></th>
                                                    <th>Bahias reservadas</th>
                                                    <th>Teléfono</th>
                                                </tr>
                                            </thead>
                                        </table>
                                        <!--end: Datatable-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Tab-->
                            </div>
                        </form>
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
            <!--begin::Modal pagar-->
            <div class="modal fade" id="modal-reservacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservacion-label" aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-reservacion-label">Resumen de la reservación</h5>
							<button @click="cerrarModalReservacion()" type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
                            <div class="col-12 rounded border"  v-cloak>
                                <div class="row justify-content-center mb-10">
                                    <div class="col-12">
                                        <table class="table table-bordered mt-7 dataTable no-footer dtr-inline collapsed" style="width: 100%;">
                                            <thead class="bg-dark text-light text-center">
                                                <tr role="row">
                                                    <th>Bahías</th>
                                                    <th>Jugadores</th>
                                                    <th>Precio</th>
                                                    <th>Extra(Piso)</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="text-align:end;" role="row" v-for="bahiaT in dataBahias">
                                                    <td tabindex="0">{{bahiaT.NOMBRE}}</td>
                                                    <td>{{bahiaT.JUGADORES}}</td>
                                                    <td>{{bahiaT.PRECIO}}</td>
                                                    <td>{{bahiaT.EXTRA}}</td>
                                                    <td>$ {{new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL)}}</td>
                                                </tr>
                                                <tr style="text-align:end;">
                                                    <td colspan="4">Total</td>
                                                    <td class="text-danger">$ {{new Intl.NumberFormat("es-MX").format(reservacion.TOTAL)}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <table class="table table-bordered table-hover table-checkable mt-7 dataTable no-footer dtr-inline collapsed" style="width: 100%;">
                                            <thead class="bg-dark text-light text-center">
                                                <tr role="row">
                                                    <th colspan="2">Información General</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr role="row">
                                                    <td tabindex="0">Zona</td>
                                                    <td>{{reservacion.ZONA}}</td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Horario</td>
                                                    <td>{{format_date}}</td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Tipo de pago</td>
                                                    <td>{{reservacion.TIPO_PAGO}}</td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Método de pago</td>
                                                    <td>
                                                        <select name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="reservacion.TIPO_PAGO" @change='resetear()'>
                                                            <option value="" disabled>Tipo de pago</option>
                                                            <option value="efectivo">Efectivo</option>
                                                            <option value="tarjeta">Tarjeta</option>
                                                            <option value="otro">Otro</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr role="row" v-if="reservacion.TIPO_PAGO == 'tarjeta'">
                                                    <td tabindex="0">Tipo de Tarjeta</td>
                                                    <td>
                                                        <select name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="reservacion.TIPO_TARJETA">
                                                            <option value="" disabled>Tipo de Tarjeta</option>
                                                            <option value="Visa">Visa</option>
                                                            <option value="American">American express</option>
                                                            <option value="Master">Master card</option>
                                                        </select>						
                                                    </td>
                                                </tr>
                                                <tr role="row" v-if="reservacion.TIPO_PAGO == 'tarjeta'">
                                                    <td tabindex="0">Baucher de pago:</td>
                                                    <td>
                                                        <input v-model="reservacion.BAUCHER" type="txt" placeholder="Codigo de Baucher" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr role="row" v-if="reservacion.TIPO_PAGO == 'otro'">
                                                    <td tabindex="0">Referencia:</td>
                                                    <td>
                                                        <input v-model="reservacion.OTRO" type="txt" placeholder="Referencia" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr role="row" v-if="reservacion.TIPO_PAGO == 'efectivo'" >
                                                    <td tabindex="0">Monto de pago:</td>
                                                    <td> 
                                                        <input type="number" placeholder="Monto" class="form-control" v-model="reservacion.MONTO" @keyup="calcular_cambio()">
                                                    </td>
                                                </tr>
                                                <tr role="row" v-if="reservacion.TIPO_PAGO == 'efectivo'">
                                                    <td tabindex="0">Cambio:</td>
                                                    <td >
                                                        <input type="number" placeholder="Monto" class="form-control" v-model="reservacion.CAMBIO" disabled>
                                                    </td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Correo del cliente:</td>
                                                    <td>{{cliente.EMAIL}}</td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Nombre del cliente:</td>
                                                    <td>{{cliente.NOMBRE}}</td>
                                                </tr>
                                                <tr role="row">
                                                    <td tabindex="0">Telefono del cliente:</td>
                                                    <td>{{cliente.WHATSAPP}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
						</div>
                        <div class="modal-footer">
                            <button @click="confirmarPago()" type="button" class="btn btn-danger">Pagar</button>
                        </div>
					</div>
				</div>
			</div>
            <!--end::Modal pagar-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Content-->
</div>