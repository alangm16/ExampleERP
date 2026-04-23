<?php
// Obtener el ID de la orden desde la URL
$id_cuenta = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_cuenta) {
    echo '<div class="alert alert-danger">Error: No se proporcionó ID de la cuenta</div>';
    return;
}
?>

<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Cuentas por cobrar</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="num_pagos" id="kt_subheader_total" class="text-dark-50 font-weight-bold" style="white-space: nowrap;" v-cloak>
                    {{ num_pagos + ' pagos' }}
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin pagos
                </span>
                <v-autocomplete
                    v-if="opciones_filtro.length > 0"
                    v-model="persona"
                    :items="opciones_filtro"
                    item-text="NOMBRE_COMPLETO"
                    item-value="ID"
                    placeholder="Filtra por persona"
                    outlined
                    dense
                    clearable
                    hide-details="auto"
                    :attach="true"
                    class="w-100 ml-2"
                    style="min-width:100px; max-width:600px; width:100%;"
                ></v-autocomplete>
            </div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        
        <!-- End of Toolbar -->
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="cuenta" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">
                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-2 mb-2">{{ cuenta.FOLIO_ORDEN }}</h1>
                        <div class="d-flex align-self-center justify-content-center align-items-center mb-3">
                            <div :class="'label label-lg font-weight-bold label-inline ' + obtener_clase_estado(cuenta.ESTADO_PAGO)" style="width: 120px;">{{ cuenta.ESTADO_PAGO || 'PENDIENTE' }}</div>
                        </div>
                        <hr class="my-2" />
                        <p class="mb-2"><b>Cliente: </b>{{ cuenta.NOMBRE_CLIENTE }}</p>
                        <p class="mb-2"><b>Folio cliente: </b>{{ cuenta.FOLIO_CLIENTA }}</p>
                        <p class="mb-2"><b>Contacto: </b>{{ cuenta.NOMBRE_CONTACTO }}</p>
                        <p class="mb-2"><b>Teléfono: </b>{{ cuenta.TELEFONO_PRINCIPAL }}</p>
                        <p class="mb-2"><b>Email: </b>{{ cuenta.EMAIL }}</p>
                        <hr class="my-2" />
                        <p class="mb-2"><b>Total orden: </b>$ {{ cuenta.TOTAL_ORDEN }}</p>
                        <p class="mb-2"><b>Total pagado: </b>$ {{ cuenta.TOTAL_PAGADO }}</p>
                        <p class="mb-2"><b>Saldo pendiente: </b>$ {{ cuenta.SALDO_PENDIENTE }}</p>
                        <hr class="my-2" />
                        <p class="mb-2" v-if="cuenta.FECHA_ORDEN"><b>Fecha orden: </b>{{ formatear_fecha(cuenta.FECHA_ORDEN) }}</p>
                        <p class="mb-2" v-else><b>Fecha orden: </b><span class="text-muted">Sin programar</span></p>
                        <p class="mb-2" v-if="cuenta.FECHA_EVENTO"><b>Fecha evento: </b>{{ formatear_fecha(cuenta.FECHA_EVENTO) }}</p>
                        <p class="mb-2" v-else><b>Fecha evento: </b><span class="text-muted">Sin programar</span></p>
                        <p class="mb-2" v-if="cuenta.FECHA_PRIMER_PAGO"><b>Fecha primer pago: </b>{{ formatear_fecha(cuenta.FECHA_PRIMER_PAGO) }}</p>
                        <p class="mb-2" v-else><b>Fecha primer pago: </b><span class="text-muted">Sin fecha</span></p>
                        <p class="mb-0" v-if="cuenta.FECHA_ULTIMO_PAGO"><b>Fecha último pago: </b>{{ formatear_fecha(cuenta.FECHA_ULTIMO_PAGO) }}</p>
                        <p class="mb-0" v-else><b>Fecha último pago: </b><span class="text-muted">Sin fecha</span></p>
                    </div>

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener la cuenta</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div v-if="cuenta" class="card card-custom" style="height: 74vh;" v-cloak>
                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th>Folio ingreso</th>
                                    <th>Fecha ingreso</th>
                                    <th>Descripción</th>
                                    <th>Observaciones</th>
                                    <th>Monto</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="ingresos_filtrados.length > 0">
                                    <tr v-for="ingreso in ingresos_filtrados" role="row" class="odd">
                                        <td class="text-center">
                                            <div><span class="badge badge-light-info font-weight-bold">{{ingreso.FOLIO_INGRESO}}</span></div>
                                            <div v-if="ingreso.REFERENCIA"><span class="font-weight-bold text-primary small">{{ingreso.REFERENCIA}}</span></div>
                                            <div v-else><span class="text-muted small">Sin referencia</span></div>
                                        </td>
                                        <td class="text-center">
                                            <div><span class="font-weight-bold">{{formatear_fecha(ingreso.FECHA_INGRESO)}}</span></div>
                                            <div><span class="text-muted small">{{formatear_fecha_hora(ingreso.FECHA_CREACION)}}</span></div>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="ingreso.DESCRIPCION" class="font-weight-bold">
                                                {{ingreso.DESCRIPCION}}
                                            </span>
                                            <span v-else class="text-muted">-</span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="ingreso.OBSERVACIONES" class="text-muted small" style="max-width: 200px; display: block; word-wrap: break-word;">
                                                {{ingreso.OBSERVACIONES}}
                                            </span>
                                            <span v-else class="text-muted">-</span>
                                        </td>
                                        <td class="text-center">
                                            <div><span class="font-weight-bold text-success h5 mb-0">{{formatear_moneda(ingreso.MONTO_INGRESO)}}</span></div>
                                            <div><span class="badge badge-light-primary">{{formatear_metodo_pago(ingreso.METODO_PAGO)}}</span></div>
                                        </td>
                                        <td class="text-center">
                                            <button @click="ver_ticket(ingreso)" class="btn btn-icon btn-sm btn-light-primary" data-toggle="tooltip" title="Ver e imprimir ticket">
                                                <i class="fas fa-receipt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <!-- <tr v-if="ingresos_filtrados.length > 0" class="bg-light font-weight-bold">
                                    <td colspan="7" class="text-right h5 mb-0">
                                        <i class="fas fa-calculator mr-2"></i> TOTAL PAGADO:
                                    </td>
                                    <td class="text-right text-success h5 mb-0">
                                        {{ formatear_moneda(total_pagos) }}
                                    </td>
                                </tr> -->
                                <template v-else>
                                    <tr>
                                        <td colspan="6" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han registrado pagos.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->
                    </div>
                    <div v-if="ingresos_filtrados.length > 0" class="font-weight-bold p-3 text-right" style="border-top: 2px solid #e4e6ef;">
                        <span class="h5 mb-0 mr-2"><i class="fas fa-calculator mr-2"></i>TOTAL PAGADO:</span>
                        <span class="text-success h5 mb-0">
                            {{ formatear_moneda(total_pagos) }}
                        </span>
                    </div>

                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los ingresos de la cuenta</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INICIA: Modal para vista previa del ticket -->
    <div id="modal-ticket-pago" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-receipt mr-2"></i>Vista previa del comprobante</h5>
                    <button type="button" @click="cerrar_modal_ticket" aria-label="Close" class="close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body" style="background: #f5f5f5;">
                    <div id="ticket_imprimir" v-html="ticket_html" style="padding: 20px; background: white; margin: 0 auto; max-width: 550px;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" @click="cerrar_modal_ticket" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="imprimir_ticket" type="button" class="btn btn-success font-weight-bold"><i class="fas fa-print mr-2"></i>Imprimir</button>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN: Modal para vista previa del ticket -->
</div>

<script>
    var global_id_cuenta = '<?= $id_cuenta ?>';
</script> 