<!-- Start Slider area -->
<div class="ht__bradcaump__area bg-image--6">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="bradcaump__inner text-center">
          <h2 class="bradcaump-title">Facturar</h2>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Slider area -->
<div class="txt-color">
<section class="wn_contact_area pt--80 pb--80 text-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-12" id="vue-container">
        <div class="contact-form-wrap" id="titulo-facturar">
          <h2  class="contact__title">FACTURAR TICKET</h2>
          <p>Complete los pasos para generar su factura electrónica</p>

          <!-- ========== INDICADOR DE PASOS ========== -->
          <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 30px; border-radius: 20px; margin-bottom: 40px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); border: 1px solid #dee2e6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <!-- Paso 1 -->
              <div style="text-align: center; flex: 1;">
                <div :style="{'background': estadosPasos.paso1.confirmado ? 'linear-gradient(135deg, #28a745 0%, #20c997 100%)' : (pasoActual >= 1 ? 'linear-gradient(135deg, #007bff 0%, #0056b3 100%)' : '#6c757d'), 'color': 'white', 'border-radius': '50%', 'width': '60px', 'height': '60px', 'margin': '0 auto 15px', 'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'font-weight': 'bold', 'font-size': '18px', 'box-shadow': pasoActual >= 1 ? '0 4px 15px rgba(40, 167, 69, 0.4)' : '0 4px 15px rgba(108, 117, 125, 0.3)', 'transition': 'all 0.3s ease'}">
                  <span v-if="estadosPasos.paso1.confirmado"><i class="fas fa-check"></i></span>
                  <span v-else>1</span>
                </div>
                <div style="font-size: 16px; font-weight: 700; color: #333; margin-bottom: 5px;">Validar Ticket</div>
                <div style="font-size: 13px; color: #6c757d;">
                  <span v-if="estadosPasos.paso1.confirmado">Confirmado</span>
                  <span v-else>Buscar y verificar</span>
                </div>
              </div>
              
              <!-- Línea conectora -->
              <div :style="{'background': pasoActual >= 2 ? 'linear-gradient(90deg, #28a745, #20c997)' : '#dee2e6', 'height': '4px', 'flex': '1', 'margin': '0 30px', 'border-radius': '2px', 'transition': 'all 0.3s ease', 'position': 'relative', 'overflow': 'hidden'}">
                <div v-if="pasoActual >= 2" style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: rgba(255,255,255,0.3); animation: shimmer 2s infinite;"></div>
              </div>
              
              <!-- Paso 2 -->
              <div style="text-align: center; flex: 1;">
                <div :style="{'background': estadosPasos.paso2.confirmado ? 'linear-gradient(135deg, #28a745 0%, #20c997 100%)' : (pasoActual >= 2 ? 'linear-gradient(135deg, #ffc107 0%, #e0a800 100%)' : '#6c757d'), 'color': 'white', 'border-radius': '50%', 'width': '60px', 'height': '60px', 'margin': '0 auto 15px', 'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'font-weight': 'bold', 'font-size': '18px', 'box-shadow': pasoActual >= 2 ? '0 4px 15px rgba(40, 167, 69, 0.4)' : '0 4px 15px rgba(108, 117, 125, 0.3)', 'transition': 'all 0.3s ease'}">
                  <span v-if="estadosPasos.paso2.confirmado"><i class="fas fa-check"></i></span>
                  <span v-else>2</span>
                </div>
                <div style="font-size: 16px; font-weight: 700; color: #333; margin-bottom: 5px;">Datos del Cliente</div>
                <div style="font-size: 13px; color: #6c757d;">
                  <span v-if="estadosPasos.paso2.confirmado">Confirmado</span>
                  <span v-else>Validar o registrar</span>
                </div>
              </div>
              
              <!-- Línea conectora -->
              <div :style="{'background': pasoActual >= 3 ? 'linear-gradient(90deg, #28a745, #20c997)' : '#dee2e6', 'height': '4px', 'flex': '1', 'margin': '0 30px', 'border-radius': '2px', 'transition': 'all 0.3s ease', 'position': 'relative', 'overflow': 'hidden'}">
                <div v-if="pasoActual >= 3" style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: rgba(255,255,255,0.3); animation: shimmer 2s infinite;"></div>
              </div>
              
              <!-- Paso 3 -->
              <div style="text-align: center; flex: 1;">
                <div :style="{'background': estadosPasos.paso3.confirmado ? 'linear-gradient(135deg, #28a745 0%, #20c997 100%)' : (pasoActual >= 3 ? 'linear-gradient(135deg, #28a745 0%, #20c997 100%)' : '#6c757d'), 'color': 'white', 'border-radius': '50%', 'width': '60px', 'height': '60px', 'margin': '0 auto 15px', 'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'font-weight': 'bold', 'font-size': '18px', 'box-shadow': pasoActual >= 3 ? '0 4px 15px rgba(40, 167, 69, 0.4)' : '0 4px 15px rgba(108, 117, 125, 0.3)', 'transition': 'all 0.3s ease'}">
                  <span v-if="estadosPasos.paso3.confirmado"><i class="fas fa-check"></i></span>
                  <span v-else>3</span>
                </div>
                <div style="font-size: 16px; font-weight: 700; color: #333; margin-bottom: 5px;">Generar Factura</div>
                <div style="font-size: 13px; color: #6c757d;">
                  <span v-if="estadosPasos.paso3.confirmado">Facturado</span>
                  <span v-else>Vista previa y timbrar</span>
                </div>
              </div>
            </div>
          </div>

          <div id="factura-form">
            
            <!-- ========== PASO 1: VALIDACIÓN DE TICKET ========== -->
            <div id="paso-1" v-if="pasoActual === 1" style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #007bff;">
              <h4 class="mb--20" style="color: #007bff; font-weight: bold;">
                <i class="fas fa-ticket-alt" style="margin-right: 10px;"></i>
                Validar Ticket
                <span v-if="estadosPasos.paso1.estado === 'confirmado'" style="background: #28a745; color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; margin-left: 15px;">
                  <i class="fas fa-check"></i> Confirmado
                </span>
              </h4>
              <p style="color: #666; margin-bottom: 20px;">Ingrese el número y fecha del ticket para verificar su existencia</p>
              
              <!-- ESTADO: NO INICIADO O EN PROGRESO -->
              <div v-if="estadosPasos.paso1.estado !== 'confirmado'">
                <div class="single-contact-form space-between">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Número de Ticket *</label>
                    <input type="text" v-model="formData.ticket" placeholder="Ingrese el número de ticket" required>
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Fecha del Ticket *</label>
                    <input type="date" v-model="formData.fecha" required :max="new Date().toISOString().split('T')[0]">
                  </div>
                </div>
                
                <!-- Botón para buscar ticket -->
                <div v-if="formData.ticket && formData.fecha && !ticketCargado" class="contact-btn mt--25">
                  <button type="button" @click="cargarDatosTicket" :disabled="loadingTicket">
                    <span v-if="!loadingTicket">
                       <i class="fas fa-search"></i> Buscar Ticket
                    </span>
                    <span v-else>
                      <i class="fa fa-spinner fa-spin"></i> Buscando...
                    </span>
                  </button>
                </div>

                <!-- Indicador de éxito (automático) -->
                <div v-if="ticketCargado && estadosPasos.paso1.estado === 'confirmado'" style="text-align:center; padding:15px; color:#28a745; font-weight:bold; background:#d4edda; border-radius:5px; margin-top:20px;">
                  <i class="fa fa-check-circle"></i> Ticket validado y confirmado automáticamente
                  <br><small style="color: #155724;">Puede continuar al siguiente paso</small>
                </div>
              </div>

              <!-- ESTADO: CONFIRMADO - Mostrar resumen -->
              <!-- TICKET YA FACTURADO -->
              <div v-if="estadosPasos.paso1.estado === 'confirmado' && estadosPasos.paso1.datos.facturado" style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
                <h5 style="color: #856404; margin-bottom: 15px; font-size: 16px;">
                  <i class="fas fa-file-invoice"></i> Ticket Ya Facturado
                </h5>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                  <div>
                    <strong style="color: #856404;">Número de Ticket:</strong>
                    <span style="color: #ffc107; font-weight: 600;">{{estadosPasos.paso1.datos.ticket}}</span>
                  </div>
                  <div>
                    <strong style="color: #856404;">Fecha:</strong>
                    <span style="color: #ffc107; font-weight: 600;">{{estadosPasos.paso1.datos.fecha}}</span>
                  </div>
                </div>
                
                <!-- Información de la factura -->
                <div v-if="estadosPasos.paso1.datos.datosFactura" style="background: #fff; padding: 15px; border-radius: 5px; margin-top: 15px; border: 1px solid #ffeaa7;">
                  <h6 style="color: #856404; margin-bottom: 10px; font-size: 14px;">
                    <i class="fas fa-file-invoice-dollar"></i> Información de la Factura
                  </h6>
                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 13px;">
                    <div>
                      <strong style="color: #856404;">RAZON SOCIAL EMISOR	:</strong>
                      <span style="color: #333;">{{estadosPasos.paso1.datos.datosFactura.RAZON_SOCIAL_EMISOR || 'N/A'}}</span>
                    </div>
                    <div>
                      <strong style="color: #856404;">RAZON SOCIAL CLIENTE:</strong>
                      <span style="color: #333;">{{estadosPasos.paso1.datos.datosFactura.RAZON_SOCIAL_CLIENTE || 'N/A'}}</span>
                    </div>
                    <div>
                      <strong style="color: #856404;">UUID:</strong>
                      <span style="color: #333; font-size: 11px;">{{estadosPasos.paso1.datos.datosFactura.UUID}}</span>
                    </div>
                    <div>
                      <strong style="color: #856404;">Total:</strong>
                      <span style="color: #28a745; font-weight: 600;">${{estadosPasos.paso1.datos.datosFactura.TOTAL}}</span>
                    </div>
                  </div>
                  
                  <!-- Botones de descarga -->
                  <div style="margin-top: 15px;">
                    <h6 style="color: #856404; margin-bottom: 10px; font-size: 14px;">Descargar archivos de la factura:</h6>
                    <div style="display: flex; gap: 10px; justify-content: center;">
                      <button type="button" @click="descargarPDF" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                        <i class="fas fa-file-pdf"></i> PDF
                      </button>
                      <button type="button" @click="descargarXML" style="background: #17a2b8; color: white; border: none; padding: 8px 15px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                        <i class="fas fa-file-code"></i> XML
                      </button>
                      <button type="button" @click="descargarZIP" style="background: #6f42c1; color: white; border: none; padding: 8px 15px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                        <i class="fas fa-file-archive"></i> ZIP
                      </button>
                    </div>
                  </div>
                </div>
                
                <div style="margin-top: 15px; text-align: center;">
                  <button type="button" @click="modificarPaso1" style="background: #ffc107; color: #212529; border: none; padding: 8px 20px; border-radius: 4px; font-size: 14px; font-weight: 500;">
                    <i class="fas fa-edit"></i> Modificar
                  </button>
                </div>
              </div>

              <!-- TICKET NORMAL CONFIRMADO -->
              <div v-else-if="estadosPasos.paso1.estado === 'confirmado'" style="background: #d4edda; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                <h5 style="color: #155724; margin-bottom: 15px; font-size: 16px;">
                  <i class="fas fa-check-circle"></i> Ticket Confirmado
                </h5>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                  <div>
                    <strong style="color: #155724;">Número de Ticket:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso1.datos.ticket}}</span>
                  </div>
                  <div>
                    <strong style="color: #155724;">Fecha:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso1.datos.fecha}}</span>
                  </div>
                </div>
                <div style="margin-top: 15px; text-align: center;">
                  <button type="button" @click="modificarPaso1" style="background: #ffc107; color: #212529; border: none; padding: 8px 20px; border-radius: 4px; font-size: 14px; font-weight: 500;">
                    <i class="fas fa-edit"></i> Modificar
                  </button>
                </div>
              </div>

              <!-- Botón continuar al paso 2 (solo si está confirmado y NO está facturado) -->
              <div v-if="estadosPasos.paso1.confirmado && !estadosPasos.paso1.datos.facturado" class="contact-btn mt--25">
                <button type="button" @click="avanzarPaso2" style="background: #28a745; color: white; border: none; padding: 12px 30px; border-radius: 4px; font-weight: 600;">
                  <i class="fas fa-arrow-right"></i> Continuar 
                </button>
              </div>
            </div>

            <!-- ========== PASO 2: DATOS DEL CLIENTE ========== -->
            <div id="paso-2" v-if="pasoActual === 2" style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #ffc107;">
              <h4 class="mb--20" style="color: #ffc107; font-weight: bold;">
                <i class="fas fa-user" style="margin-right: 10px;"></i>
                 Ingreso de datos del cliente
                <span v-if="estadosPasos.paso2.estado === 'confirmado'" style="background: #28a745; color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; margin-left: 15px;">
                  <i class="fas fa-check"></i> Confirmado
                </span>
              </h4>
              <p style="color: #666; margin-bottom: 20px;">Valide o complete la información del cliente para la facturación</p>

              <!-- ESTADO: NO INICIADO O EN PROGRESO -->
              <div v-if="estadosPasos.paso2.estado !== 'confirmado'">
                <!-- Información del cliente del ticket -->
              <div v-if="ticketTieneClienteAsociado" style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 3px solid #2196f3;">
                <h5 style="color: #1976d2; margin-bottom: 10px; font-size: 16px;">
                  <i class="fas fa-info-circle"></i> Cliente Asociado al Ticket
                </h5>
                <div style="font-size: 14px; color: #333;">
                  <p style="margin: 5px 0;"><strong>Nombre:</strong> {{datosTicket.CLIENTE.NOMBRE_RECEPTOR || datosTicket.CLIENTE.NOMBRE || 'Sin nombre'}}</p>
                  <p style="margin: 5px 0;"><strong>RFC:</strong> {{datosTicket.CLIENTE.RFC_RECEPTOR || 'Sin RFC'}}</p>
                  <p style="margin: 5px 0;"><strong>Correo:</strong> {{datosTicket.CLIENTE.CORREO || 'Sin correo'}}</p>
                </div>
              </div>

              <!-- Cliente público en general -->
              <div v-else style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 3px solid #2196f3;">
                <h5 style="color: #1976d2; margin-bottom: 10px; font-size: 16px;">
                  <i class="fas fa-info-circle"></i> Ticket sin Cliente Asociado
                </h5>
                <p style="margin: 0; font-size: 14px; color: #1976d2;">
                  Este ticket no está asociado a un cliente registrado. Complete los datos fiscales para generar la factura.
                </p>
              </div>

              <!-- Sección de verificación de RFC (solo si no hay cliente asociado al ticket) -->
              <div v-if="!rfcVerificado && !ticketTieneClienteAsociado" style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;">Verificar RFC</h5>
                <div class="single-contact-form mb--20" style="display: flex; align-items: flex-end; gap: 15px;">
                  <div style="flex: 1;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">RFC *</label>
                    <input type="text" 
                           v-model="datosCliente.rfc" 
                           placeholder="Ingrese RFC" 
                           :disabled="rfcClienteBloqueado"
                           :style="'text-transform: uppercase;' + (rfcClienteBloqueado ? ' background-color: #e9ecef; cursor: not-allowed; color: #6c757d; border-color: #ced4da;' : '')"
                           maxlength="13"
                           @keyup.enter="verificarRfcCliente">
                    <small v-if="rfcClienteBloqueado" style="color: #ffc107; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo bloqueado: cliente asociado al ticket
                    </small>
                    <small v-if="buscandoCliente" style="color: #007bff; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fa fa-spinner fa-spin"></i> Verificando RFC...
                    </small>
                  </div>
                  <div>
                    <button type="button" 
                            @click="verificarRfcCliente" 
                            :disabled="buscandoCliente || !datosCliente.rfc || datosCliente.rfc.trim() === '' || rfcClienteBloqueado"
                            style="background: #28a745; color: white; border: none; padding: 10px 25px; border-radius: 4px; font-size: 14px; font-weight: 600; cursor: pointer; white-space: nowrap;"
                            :style="(buscandoCliente || !datosCliente.rfc || datosCliente.rfc.trim() === '' || rfcClienteBloqueado) ? 'opacity: 0.6; cursor: not-allowed;' : ''">
                      <span v-if="!buscandoCliente">
                        <i class="fas fa-search"></i> Verificar RFC
                      </span>
                      <span v-else>
                        <i class="fa fa-spinner fa-spin"></i> Verificando...
                      </span>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Selector de clientes múltiples -->
              <div v-if="mostrarSelectorClientes && clientesMultiples.length > 0 && !mostrarFormularioCompleto" key="selector-clientes-multiples" style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #ffc107;">
                <h5 style="color: #856404; margin-bottom: 15px; font-size: 16px;">
                  <i class="fas fa-users"></i> Seleccione el cliente correcto
                </h5>
                <p style="color: #856404; margin-bottom: 15px; font-size: 14px;">
                  Se encontraron {{clientesMultiples.length}} clientes con el mismo RFC. Seleccione el cliente correcto:
                </p>
                <div class="single-contact-form mb--20">
                  <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Cliente *</label>
                  <select v-model="clienteSeleccionado" class="form-control" style="font-size: 14px;">
                    <option value="">Seleccione un cliente</option>
                    <option v-for="(cliente, index) in clientesMultiples" :key="index" :value="index">
                      {{cliente.NOMBRE_RECEPTOR || cliente.NOMBRE}} - {{cliente.CORREO || 'Sin correo'}} - {{cliente.CODIGO_POSTAL_RECEPTOR || 'Sin CP'}}
                    </option>
                  </select>
                </div>
                <div style="text-align: center; margin-top: 15px; display: flex; gap: 10px; justify-content: center;">
                  <button type="button" 
                          @click="reiniciarPaso2" 
                          style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 4px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-redo"></i> Nuevo cliente
                  </button>
                  <button type="button" 
                          @click="seleccionarClienteMultiple(clientesMultiples[clienteSeleccionado])" 
                          :disabled="clienteSeleccionado === '' || clienteSeleccionado === null || clienteSeleccionado === undefined"
                          style="background: #28a745; color: white; border: none; padding: 10px 25px; border-radius: 4px; font-size: 14px; font-weight: 600; cursor: pointer;"
                          :style="(clienteSeleccionado === '' || clienteSeleccionado === null || clienteSeleccionado === undefined) ? 'opacity: 0.6; cursor: not-allowed;' : ''">
                    <i class="fas fa-check"></i> Seleccionar Cliente
                  </button>
                </div>
              </div>

              <!-- Formulario completo de datos del cliente (solo se muestra después de verificar RFC o si hay cliente asociado) -->
              <div v-if="mostrarFormularioCompleto || ticketTieneClienteAsociado" style="margin-bottom: 25px;">
                <!-- Mensaje informativo si el cliente existe -->
                <div v-if="clienteExisteEnBD" style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 3px solid #28a745;">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                      <h5 style="color: #155724; margin-bottom: 5px; font-size: 16px;">
                        <i class="fas fa-check-circle"></i> Cliente encontrado
                      </h5>
                      <p style="margin: 0; font-size: 14px; color: #155724;">
                        Los datos se han precargado automáticamente. Puede editarlos si es necesario (excepto el RFC).
                      </p>
                    </div>
                    <div v-if="clientesMultiples.length > 1" style="margin-left: 15px;">
                      <button type="button" 
                              @click="regresarAlSelectorClientes" 
                              style="background: #ffc107; color: #212529; border: none; padding: 8px 15px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap;">
                        <i class="fas fa-arrow-left"></i> Cambiar Cliente
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Mensaje informativo si el cliente no existe -->
                <div v-else-if="!ticketTieneClienteAsociado" style="background: #fff3cd; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 3px solid #ffc107;">
                  <h5 style="color: #856404; margin-bottom: 5px; font-size: 16px;">
                    <i class="fas fa-info-circle"></i> Cliente no encontrado
                  </h5>
                  <p style="margin: 0; font-size: 14px; color: #856404;">
                    El cliente será registrado para posteriores facturas. Complete los datos fiscales a continuación.
                  </p>
                </div>

                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;"> Información Personal</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">
                      Razón Social *
                    </label>
                    <input type="text" 
                           v-model="datosCliente.nombre" 
                           placeholder="Ingrese nombre completo"
                           :disabled="nombreClienteBloqueado"
                           required
                           :style="nombreClienteBloqueado ? 'background-color: #e9ecef; cursor: not-allowed; color: #6c757d; border-color: #ced4da;' : ''">
                    <small v-if="nombreClienteBloqueado" style="color: #ffc107; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo bloqueado: cliente asociado al ticket
                    </small>
                  </div>
                  
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">
                      RFC *
                    </label>
                    <input type="text" 
                           v-model="datosCliente.rfc" 
                           placeholder="Ingrese RFC" 
                           :disabled="rfcClienteBloqueado || rfcBloqueadoPorVerificacion"
                           :style="'text-transform: uppercase;' + ((rfcClienteBloqueado || rfcBloqueadoPorVerificacion) ? ' background-color: #e9ecef; cursor: not-allowed; color: #6c757d; border-color: #ced4da;' : '')"
                           maxlength="13">
                    <small v-if="rfcClienteBloqueado" style="color: #ffc107; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo bloqueado: cliente asociado al ticket
                    </small>
                    <small v-if="rfcBloqueadoPorVerificacion && !rfcClienteBloqueado" style="color: #28a745; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-lock"></i> RFC verificado - no se puede modificar
                    </small>
                  </div>
                </div>
              </div>

              <!-- Información Fiscal (solo se muestra después de verificar RFC o si hay cliente asociado) -->
              <div v-if="mostrarFormularioCompleto || ticketTieneClienteAsociado" style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;"> Información Fiscal</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Régimen Fiscal *</label>
                    <select v-model="formData.regimen_fiscal" class="form-control" required>
                      <option value="">Seleccione régimen fiscal</option>
                      <option v-for="regimen in lista_regimen_fiscal" :key="regimen.CLAVE" :value="regimen.CLAVE">
                        {{regimen.CLAVE}} - {{regimen.DESCRIPCION}}
                      </option>
                    </select>
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Uso del CFDI *</label>
                    <select v-model="formData.uso_cfdi" class="form-control" required>
                      <option value="">Seleccione uso del CFDI</option>
                      <option v-for="cfdi in lista_uso_cfdi" :key="cfdi.CLAVE" :value="cfdi.CLAVE">
                        {{cfdi.CLAVE}} - {{cfdi.DESCRIPCION}}
                      </option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Información de Contacto (solo se muestra después de verificar RFC o si hay cliente asociado) -->
              <div v-if="mostrarFormularioCompleto || ticketTieneClienteAsociado" style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;">Información de Contacto</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Código Postal *</label>
                    <input type="text" v-model="datosCliente.codigo_postal" placeholder="Código postal" maxlength="5" pattern="\d{5}">
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Correo Electrónico *</label>
                    <input type="email" v-model="datosCliente.correo" placeholder="correo@ejemplo.com">
                  </div>
                </div>
                
                <div class="single-contact-form mb--20">
                  <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Teléfono (Opcional)</label>
                  <input type="text" v-model="datosCliente.telefono" placeholder="Número de teléfono">
                </div>
              </div>

                <!-- Botones de navegación -->
                <div v-if="mostrarFormularioCompleto || ticketTieneClienteAsociado" class="contact-btn mt--30" style="text-align: center; display: flex; gap: 10px; justify-content: center;">
                  <button v-if="!ticketTieneClienteAsociado" 
                          type="button" 
                          @click="reiniciarPaso2" 
                          style="font-size: 16px; padding: 12px 25px; background: #6c757d; color: white; border: none; border-radius: 4px; font-weight: 600;">
                    <i class="fas fa-redo"></i> Nuevo cliente
                  </button>
                  <button type="button" 
                          @click="validarYRegistrarCliente" 
                          :disabled="validandoCliente" 
                          style="font-size: 16px; padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 4px; font-weight: 600;">
                    <span v-if="!validandoCliente">
                      <i class="fas fa-user-check"></i> Validar Cliente
                    </span>
                    <span v-else>
                      <i class="fa fa-spinner fa-spin"></i> Procesando...
                    </span>
                  </button>
                </div>

                <!-- Indicador de éxito (automático) -->
                <div v-if="clienteValidado && estadosPasos.paso2.estado === 'confirmado'" style="text-align:center; padding:15px; color:#28a745; font-weight:bold; background:#d4edda; border-radius:5px; margin-top:20px;">
                  <i class="fa fa-check-circle"></i> Cliente validado y confirmado automáticamente
                  <br><small style="color: #155724;">Puede continuar al siguiente paso</small>
                </div>
              </div>

              <!-- ESTADO: CONFIRMADO - Mostrar resumen -->
              <div v-if="estadosPasos.paso2.estado === 'confirmado'" style="background: #d4edda; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                <h5 style="color: #155724; margin-bottom: 15px; font-size: 16px;">
                  <i class="fas fa-check-circle"></i> Cliente Confirmado
                </h5>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                  <div>
                    <strong style="color: #155724;">Nombre:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso2.datos.datosCliente.nombre}}</span>
                  </div>
                  <div>
                    <strong style="color: #155724;">RFC:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso2.datos.datosCliente.rfc}}</span>
                  </div>
                  <div>
                    <strong style="color: #155724;">Correo:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso2.datos.datosCliente.correo}}</span>
                  </div>
                  <div>
                    <strong style="color: #155724;">Código Postal:</strong>
                    <span style="color: #28a745; font-weight: 600;">{{estadosPasos.paso2.datos.datosCliente.codigo_postal}}</span>
                  </div>
                </div>
                <div style="margin-top: 15px; text-align: center;">
                  <button type="button" @click="modificarPaso2" style="background: #ffc107; color: #212529; border: none; padding: 8px 20px; border-radius: 4px; font-size: 14px; font-weight: 500;">
                    <i class="fas fa-edit"></i> Modificar
                  </button>
                </div>
              </div>

              <!-- Botones de navegación finales -->
              <div class="contact-btn mt--30" style="text-align: center;">
                <button type="button" @click="retrocederPaso1" style="font-size: 16px; padding: 12px 25px; margin-right: 15px; background: #6c757d; color: white; border: none; border-radius: 4px;">
                  <i class="fas fa-arrow-left"></i> Volver al paso de validación de ticket
                </button>

                <!-- Botón continuar al paso 3 (solo si está confirmado) -->
                <button v-if="estadosPasos.paso2.confirmado" type="button" @click="avanzarPaso3" style="background: #28a745; color: white; border: none; padding: 12px 30px; border-radius: 4px; font-weight: 600;">
                  <i class="fas fa-arrow-right"></i> Continuar 
                </button>
              </div>
            </div>

            <!-- ========== PASO 3: GENERAR FACTURA ========== -->
            <div id="paso-3" v-if="pasoActual === 3" style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.05) 0%, rgba(32, 201, 151, 0.02) 100%); padding: 35px; border-radius: 20px; margin-bottom: 40px; border: 1px solid rgba(40, 167, 69, 0.2); box-shadow: 0 8px 30px rgba(40, 167, 69, 0.1); position: relative; overflow: hidden;">
              <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #28a745, #20c997);"></div>
              <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(40, 167, 69, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
              
              <h4 class="mb--30" style="color: #28a745; font-weight: 600; font-size: 1.8rem; margin-bottom: 15px; display: flex; align-items: center; position: relative; z-index: 1;">
                <div style="background: linear-gradient(135deg, #28a745, #20c997); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);">
                  <i class="fas fa-file-invoice" style="font-size: 20px;"></i>
                </div>
                 Generar Factura
              </h4>
              <p style="color: #666; margin-bottom: 25px; font-size: 1.1rem; position: relative; z-index: 1;">Revise la información y genere su factura electrónica</p>

              <!-- Configuración automática -->
              <div style="background: linear-gradient(135deg, rgba(33, 150, 243, 0.1) 0%, rgba(25, 118, 210, 0.05) 100%); padding: 25px; border-radius: 15px; margin-bottom: 30px; border: 1px solid rgba(33, 150, 243, 0.2); position: relative; overflow: hidden; box-shadow: 0 4px 20px rgba(33, 150, 243, 0.1);">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, #2196f3, #1976d2);"></div>
                <div style="position: absolute; top: -25px; right: -25px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(33, 150, 243, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                
                <h5 style="color: #1976d2; margin-bottom: 20px; font-size: 18px; font-weight: 600; display: flex; align-items: center; position: relative; z-index: 1;">
                  <div style="background: linear-gradient(135deg, #2196f3, #1976d2); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; box-shadow: 0 3px 10px rgba(33, 150, 243, 0.3);">
                    <i class="fas fa-cogs" style="font-size: 16px;"></i>
                  </div>
                  Configuración Automática
                </h5>
                <p style="color: #666; margin-bottom: 20px; font-size: 15px; position: relative; z-index: 1;">
                  Los siguientes campos se han configurado automáticamente para facturación nacional:
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px; position: relative; z-index: 1;">
                  <div style="background: rgba(255, 255, 255, 0.8); padding: 15px; border-radius: 10px; border-left: 3px solid #2196f3;">
                    <div style="margin: 8px 0; display: flex; justify-content: space-between; align-items: center;">
                      <strong style="color: #1976d2;">Forma de pago:</strong>
                      <span style="background: #e3f2fd; padding: 3px 8px; border-radius: 12px; color: #1976d2; font-size: 12px;">{{obtenerDescripcionFormaPago(formData.forma_pago)}}</span>
                    </div>
                    <div style="margin: 8px 0; display: flex; justify-content: space-between; align-items: center;">
                      <strong style="color: #1976d2;">Exportación:</strong>
                      <span style="background: #e8f5e8; padding: 3px 8px; border-radius: 12px; color: #2e7d32; font-size: 12px;">No aplica (01)</span>
                    </div>
                    <div style="margin: 8px 0; display: flex; justify-content: space-between; align-items: center;">
                      <strong style="color: #1976d2;">Efecto de comprobante:</strong>
                      <span style="background: #f3e5f5; padding: 3px 8px; border-radius: 12px; color: #7b1fa2; font-size: 12px;">Ingreso (I)</span>
                    </div>
                  </div>
                  <div style="background: rgba(255, 255, 255, 0.8); padding: 15px; border-radius: 10px; border-left: 3px solid #2196f3;">
                    <div style="margin: 8px 0; display: flex; justify-content: space-between; align-items: center;">
                      <strong style="color: #1976d2;">Moneda:</strong>
                      <span style="background: #fff3e0; padding: 3px 8px; border-radius: 12px; color: #f57c00; font-size: 12px;">Pesos Mexicanos (MXN)</span>
                    </div>
                    <div style="margin: 8px 0; display: flex; justify-content: space-between; align-items: center;">
                      <strong style="color: #1976d2;">Método de pago:</strong>
                      <span style="background: #e3f2fd; padding: 3px 8px; border-radius: 12px; color: #1976d2; font-size: 12px;">Pago en una sola exhibición (PUE)</span>
                    </div>
                  </div>
                </div>
                <div style="text-align: center; margin-top: 20px; padding: 12px; background: rgba(255, 255, 255, 0.6); border-radius: 10px; position: relative; z-index: 1;">
                  <small style="color: #1976d2; font-weight: 500;">
                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                    Campos agregados automáticamente
                  </small>
                </div>
              </div>

              <!-- Resumen de datos -->
              <div style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(32, 201, 151, 0.05) 100%); padding: 25px; border-radius: 15px; margin-bottom: 30px; border: 1px solid rgba(40, 167, 69, 0.2); position: relative; overflow: hidden; box-shadow: 0 4px 20px rgba(40, 167, 69, 0.1);">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, #28a745, #20c997);"></div>
                <div style="position: absolute; top: -25px; right: -25px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(40, 167, 69, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                
                <h5 style="color: #155724; margin-bottom: 20px; font-size: 18px; font-weight: 600; display: flex; align-items: center; position: relative; z-index: 1;">
                  <div style="background: linear-gradient(135deg, #28a745, #20c997); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);">
                    <i class="fas fa-clipboard-check" style="font-size: 16px;"></i>
                  </div>
                  Resumen de la Factura
                </h5>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 15px; position: relative; z-index: 1;">
                  <div style="background: rgba(255, 255, 255, 0.8); padding: 20px; border-radius: 12px; border-left: 3px solid #28a745;">
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Ticket:</strong>
                      <span style="background: #d4edda; padding: 4px 10px; border-radius: 15px; color: #155724; font-weight: 600; font-size: 13px;">#{{formData.ticket}}</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Fecha:</strong>
                      <span style="color: #28a745; font-weight: 500;">{{formData.fecha}}</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Cliente:</strong>
                      <span style="color: #28a745; font-weight: 500;">{{datosCliente.nombre}}</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                      <strong style="color: #155724;">RFC:</strong>
                      <span style="background: #e8f5e8; padding: 4px 10px; border-radius: 15px; color: #155724; font-weight: 600; font-size: 13px;">{{datosCliente.rfc}}</span>
                    </div>
                  </div>
                  <div style="background: rgba(255, 255, 255, 0.8); padding: 20px; border-radius: 12px; border-left: 3px solid #28a745;">
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Régimen Fiscal:</strong>
                      <span style="background: #fff3cd; padding: 4px 10px; border-radius: 15px; color: #856404; font-weight: 500; font-size: 13px;">{{obtenerDescripcionRegimen(formData.regimen_fiscal)}}</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Uso CFDI:</strong>
                      <span style="background: #cce5ff; padding: 4px 10px; border-radius: 15px; color: #0066cc; font-weight: 500; font-size: 13px;">{{obtenerDescripcionUsoCfdi(formData.uso_cfdi)}}</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e9ecef;">
                      <strong style="color: #155724;">Total:</strong>
                      <span style="background: #28a745; color: white; padding: 6px 12px; border-radius: 15px; font-weight: 700; font-size: 14px;">${{totalCalculado.toFixed(2)}} MXN</span>
                    </div>
                    <div style="margin: 10px 0; display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                      <strong style="color: #155724;">Productos:</strong>
                      <span style="background: #e8f5e8; padding: 4px 10px; border-radius: 15px; color: #155724; font-weight: 600; font-size: 13px;">{{cantidadProductos}} artículo(s)</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Botones de navegación -->
              <div class="contact-btn mt--30" style="text-align: center;">
                <button type="button" @click="retrocederPaso2" style="font-size: 16px; padding: 12px 25px; margin-right: 15px; background: #6c757d; color: white; border: none; border-radius: 4px;">
                  <i class="fas fa-arrow-left"></i> Volver 
                </button>

                <button type="button" @click="verTicket" style="font-size: 16px; padding: 12px 30px; margin-right: 15px; background: #17a2b8; color: white; border: none; border-radius: 4px;">
                  <i class="fas fa-eye"></i> Ver Ticket
                </button>

                <button type="button" @click="previsualizarFactura" :disabled="loading" style="font-size: 16px; padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 4px;">
                  <span v-if="!loading">
                    <i class="fas fa-file-pdf"></i> Generar Factura
                  </span>
                  <span v-else>
                    <i class="fa fa-spinner fa-spin"></i> Procesando...
                  </span>
                </button>
              </div>
            </div>

            <!-- ========== SECCIÓN: DATOS FISCALES (OCULTA) ========== -->
            <div v-if="false" style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #000000ff;">
              <h4 class="mb--30" style="color: #000000ff; font-weight: bold;"> Datos Fiscales</h4>
              

              

              <!-- Información Personal -->
              <div style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;"> Información Personal</h5>
                <div class="single-contact-form space-between mb--20">

                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">
                      Razón Social *
                    </label>
                    <input type="text" 
                           v-model="datosCliente.nombre" 
                           placeholder="Ingrese nombre completo"
                           :disabled="nombreClienteBloqueado"
                           required
                           :style="nombreClienteBloqueado ? 'background-color: #e9ecef; cursor: not-allowed; color: #6c757d; border-color: #ced4da;' : ''">
                    <small v-if="nombreClienteBloqueado" style="color: #ffc107; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo bloqueado: cliente asociado al ticket
                    </small>
                  </div>
                  
                  <!--  CAMPO RFC CON BLOQUEO -->
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">
                      RFC *
                    </label>
                    <input type="text" 
                           v-model="datosCliente.rfc" 
                           placeholder="Ingrese RFC" 
                           :disabled="rfcClienteBloqueado"
                           :style="'text-transform: uppercase;' + (rfcClienteBloqueado ? ' background-color: #e9ecef; cursor: not-allowed; color: #6c757d; border-color: #ced4da;' : '')"
                           maxlength="13">
                    <small v-if="rfcClienteBloqueado" style="color: #ffc107; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo bloqueado: cliente asociado al ticket
                    </small>
                  </div>
                </div>
              </div>

              <!-- Información Fiscal -->
              <div style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;"> Información Fiscal</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Régimen Fiscal *</label>
                    <select v-model="formData.regimen_fiscal" class="form-control" required>
                      <option value="">Seleccione régimen fiscal</option>
                      <option v-for="regimen in lista_regimen_fiscal" :key="regimen.CLAVE" :value="regimen.CLAVE">
                        {{regimen.CLAVE}} - {{regimen.DESCRIPCION}}
                      </option>
                    </select>
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Uso del CFDI *</label>
                    <select v-model="formData.uso_cfdi" class="form-control" required>
                      <option value="">Seleccione uso del CFDI</option>
                      <option v-for="cfdi in lista_uso_cfdi" :key="cfdi.CLAVE" :value="cfdi.CLAVE">
                        {{cfdi.CLAVE}} - {{cfdi.DESCRIPCION}}
                      </option>
                    </select>
                  </div>
                </div>

                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Exportación *</label>
                    <select v-model="formData.exportacion" 
                            class="form-control" 
                            :disabled="exportacionBloqueada"
                            :style="exportacionBloqueada ? 'background-color: #e9ecef; cursor: not-allowed;' : ''"
                            required>
                      <option value="">Seleccione exportación</option>
                      <option v-for="exportacion in lista_exportacion" :key="exportacion.CLAVE" :value="exportacion.CLAVE">
                        {{exportacion.CLAVE}} - {{exportacion.DESCRIPCION}}
                      </option>
                    </select>
                    <small v-if="exportacionBloqueada" style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo configurado automáticamente para facturación nacional
                    </small>
                  </div>
                  <div>
                    <!-- ✅ EFECTO COMPROBANTE BLOQUEADO -->
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Efecto de Comprobante *</label>
                    <select v-model="formData.efecto_comprobante" 
                            class="form-control" 
                            :disabled="efectoComprobanteBloqueado"
                            :style="efectoComprobanteBloqueado ? 'background-color: #e9ecef; cursor: not-allowed;' : ''"
                            required>
                      <option value="">Seleccione efecto</option>
                      <option v-for="comprobante in lista_comprobante" :key="comprobante.CLAVE" :value="comprobante.CLAVE">
                        {{comprobante.CLAVE}} - {{comprobante.DESCRIPCION}}
                      </option>
                    </select>
                    <small v-if="efectoComprobanteBloqueado" style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo configurado automáticamente para facturación nacional
                    </small>
                  </div>
                </div>
              </div>

              <!-- Información de Pago -->
              <div style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;"> Información de Pago</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <!-- ✅ MONEDA BLOQUEADA -->
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Moneda *</label>
                    <select v-model="formData.moneda" 
                            class="form-control" 
                            :disabled="monedaBloqueada"
                            :style="monedaBloqueada ? 'background-color: #e9ecef; cursor: not-allowed;' : ''"
                            required>
                      <option value="">Seleccione moneda</option>
                      <option v-for="moneda in lista_monedas" :key="moneda.CLAVE" :value="moneda.CLAVE">
                        {{moneda.CLAVE}} - {{moneda.DESCRIPCION}}
                      </option>
                    </select>
                    <small v-if="monedaBloqueada" style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i> Campo configurado automáticamente como "Pesos Mexicanos"
                    </small>
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Forma de Pago *</label>
                    <select v-model="formData.forma_pago" 
                            class="form-control" 
                            :disabled="formaPagoBloqueada"
                            :style="formaPagoBloqueada ? 'background-color: #e9ecef; cursor: not-allowed;' : ''"
                            required>
                      <option value="">Seleccione forma de pago</option>
                      <option v-for="forma in lista_forma_pago" :key="forma.CLAVE" :value="forma.CLAVE">
                         {{forma.CLAVE}} - {{forma.DESCRIPCION}}  
                      </option>
                    </select>
                    <small v-if="formaPagoBloqueada" style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                      <i class="fas fa-info-circle"></i>
                      La forma de pago se toma automáticamente del ticket.
                    </small>
                  </div>
                </div>

                <div class="single-contact-form mb--20">
                  <!-- ✅ MÉTODO DE PAGO BLOQUEADO -->
                  <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Método de Pago *</label>
                  <select v-model="formData.metodo_pago" 
                          class="form-control" 
                          :disabled="metodoPagoBloqueado"
                          :style="metodoPagoBloqueado ? 'background-color: #e9ecef; cursor: not-allowed;' : ''"
                          required>
                    <option value="">Seleccione método de pago</option>
                    <option v-for="metodo in lista_metodo_pago" :key="metodo.CLAVE" :value="metodo.CLAVE">
                      {{metodo.CLAVE}} - {{metodo.DESCRIPCION}}
                    </option>
                  </select>
                  <small v-if="metodoPagoBloqueado" style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                    <i class="fas fa-info-circle"></i> Campo configurado automáticamente como "Pago en una sola exhibición"
                  </small>
                </div>
              </div>

              <!-- Información de Contacto -->
              <div style="margin-bottom: 25px;">
                <h5 style="color: #666; margin-bottom: 15px; font-size: 16px;">Información de Contacto</h5>
                <div class="single-contact-form space-between mb--20">
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Código Postal *</label>
                    <input type="text" v-model="datosCliente.codigo_postal" placeholder="Código postal" maxlength="5" pattern="\d{5}">
                  </div>
                  <div>
                    <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Correo Electrónico *</label>
                    <input type="email" v-model="datosCliente.correo" placeholder="correo@ejemplo.com">
                  </div>
                </div>
                
                <div class="single-contact-form mb--20">
                  <label style="display:block; margin-bottom:8px; font-weight:bold; text-align:left; color:#333;">Teléfono (Opcional)</label>
                  <input type="text" v-model="datosCliente.telefono" placeholder="Número de teléfono">
                </div>
              </div>

               <!-- Botones de acción -->
              <div class="contact-btn mt--30" style="text-align: center;">
                <button type="button" @click="verTicket" style="font-size: 16px; padding: 12px 30px; margin-right: 15px; background: #17a2b8; color: white; border: none; border-radius: 4px;">
                  Ver Ticket
                </button>

                <button type="button" @click="previsualizarFactura" :disabled="loading" style="font-size: 16px; padding: 12px 30px;">
                  <span v-if="!loading">
                     Generar Factura
                  </span>
                  <span v-else>
                    <i class="fa fa-spinner fa-spin"></i> Procesando...
                  </span>
                </button>
              </div>
            </div>

          </div>

          <!-- Resultado -->
          <div class="form-output">
            <p class="form-messege"></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<!-- ========== MODAL WIZARD (PDF Y FACTURACIÓN) ========== -->
<div id="modalWizard" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999;">
  <div style="background:#fff; max-width:95%; width:95%; height:90%; margin:2% auto; border-radius:10px; box-shadow: 0 4px 25px rgba(0,0,0,0.4); display:flex; flex-direction:column;">
    
    <!-- Header del modal -->
    <div style="padding:20px 30px; border-bottom:1px solid #e0e0e0; background:#f8f9fa; border-radius:10px 10px 0 0; display:flex; justify-content:space-between; align-items:center;">
      <h3 style="margin:0; color:#333; font-size:20px; font-weight:600;">Vista previa - Factura electrónica</h3>
      <button @click="cerrarModal" style="background:none; border:none; font-size:28px; cursor:pointer; color:#666; line-height:1;">&times;</button>
    </div>
    
    <!-- Loading -->
    <div v-if="loading" style="flex-grow:1; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
      <div style="text-align:center;">
        <i class="fa fa-spinner fa-spin" style="font-size:48px; color:#007bff; margin-bottom:20px;"></i>
        <p style="color:#666; font-size:18px; margin:0;">Generando vista previa...</p>
      </div>
    </div>
    
    <!-- Contenido del PDF -->
    <div v-else style="flex-grow:1; padding:10px; background:#fff; overflow:hidden;">
      <iframe id="iframePreviewPDF" 
              width="100%" 
              height="100%" 
              frameborder="0"
              style="border:1px solid #ddd; background:white; border-radius:4px;">
      </iframe>
    </div>
    
    <!-- Footer con botones -->
    <div style="padding:20px 30px; border-top:1px solid #e0e0e0; background:#f8f9fa; border-radius:0 0 10px 10px; display:flex; justify-content:space-between; align-items:center;">
      <!-- Mensaje de confirmación -->
      <div style="color:#28a745; font-weight:600; font-size:16px;">
        <i class="fas fa-check-circle"></i> ¡Casi listos! Revisa la factura y confirma
      </div>
      
      <!-- Botones -->
      <div>
        <button type="button" 
                @click="cerrarModal"
                style="padding:12px 25px; font-size:14px; background:#6c757d; border:1px solid #6c757d; color:white; cursor:pointer; margin-right:15px; border-radius:4px;">
          Cancelar
        </button>
        <button type="button" 
                @click="generar_factura" 
                :disabled="loading"
                style="padding:12px 30px; font-size:14px; background:#28a745; border:1px solid #28a745; color:white; cursor:pointer; font-weight:600; border-radius:4px;">
          <span v-if="!loading">
            <i class="fas fa-check"></i> Continuar y Facturar
          </span>
          <span v-else>
            <i class="fa fa-spinner fa-spin"></i> Facturando...
          </span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ========== MODAL VER TICKET ========== -->
<div id="modalTicket" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9998;">
  <div style="background:#fff; padding:30px; max-width:900px; margin:50px auto; border-radius:6px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-height:80vh; overflow-y:auto;">
    <button @click="cerrarModal" style="float:right; background:none; border:none; font-size:20px; cursor:pointer; color:#666;">&times;</button>
    
    <!-- Header -->
    <div style="text-align:center; margin-bottom:25px; border-bottom:1px solid #e0e0e0; padding-bottom:15px;">
      <h3 style="color:#333; margin-bottom:5px; font-size:20px;">Productos del Ticket</h3>
      <p v-if="datosTicket" style="font-size:14px; color:#666; margin:0;">
        Ticket #{{datosTicket.TICKET?.id || 'N/A'}} - {{datosTicket.TICKET?.fecha || 'N/A'}}
      </p>
    </div>
    
    <!-- Información del Ticket -->
    <div v-if="datosTicket && datosTicket.TICKET" style="background:#f0f8ff; padding:15px; border-radius:4px; margin-bottom:20px; border-left:3px solid #0056b3;">
      <h5 style="color:#0056b3; margin-bottom:10px; font-size:16px;">Información del Ticket</h5>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; font-size:14px;">
        <p style="margin:3px 0;"><strong>ID Ticket:</strong> {{datosTicket.TICKET.id}}</p>
        <p style="margin:3px 0;"><strong>Fecha:</strong> {{datosTicket.TICKET.fecha}}</p>
        <p style="margin:3px 0;"><strong>Hora:</strong> {{datosTicket.TICKET.hora}}</p>
        <p style="margin:3px 0;"><strong>Forma de Pago:</strong> <span style="color:#28a745; font-weight:600;">{{datosTicket.TICKET.tipo_pago}}</span></p>
      </div>
    </div>
    
    <!-- Información del Cliente -->
    <!-- Prioridad 1: Mostrar datos validados del paso 2 si están confirmados -->
    <div v-if="datosClienteValidado && datosClienteValidado.confirmado && datosClienteValidado.datos && datosClienteValidado.datos.datosCliente" style="background:#d4edda; padding:15px; border-radius:4px; margin-bottom:20px; border-left:3px solid #28a745;">
      <h5 style="color:#155724; margin-bottom:10px; font-size:16px;">
        <i class="fas fa-check-circle"></i> Cliente Validado
      </h5>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; font-size:14px;">
        <p style="margin:3px 0;"><strong>Nombre:</strong> {{datosClienteValidado.datos.datosCliente.nombre || 'Sin nombre'}}</p>
        <p style="margin:3px 0;"><strong>RFC:</strong> {{datosClienteValidado.datos.datosCliente.rfc || 'Sin RFC'}}</p>
        <p style="margin:3px 0;"><strong>Correo:</strong> {{datosClienteValidado.datos.datosCliente.correo || 'Sin correo'}}</p>
        <p style="margin:3px 0;"><strong>Código Postal:</strong> {{datosClienteValidado.datos.datosCliente.codigo_postal || 'Sin código postal'}}</p>
        <p v-if="datosClienteValidado.datos.datosCliente.telefono" style="margin:3px 0;"><strong>Teléfono:</strong> {{datosClienteValidado.datos.datosCliente.telefono}}</p>
        <p v-if="datosClienteValidado.datos.formData && datosClienteValidado.datos.formData.regimen_fiscal" style="margin:3px 0;"><strong>Régimen Fiscal:</strong> {{datosClienteValidado.datos.formData.regimen_fiscal}}</p>
        <p v-if="datosClienteValidado.datos.formData && datosClienteValidado.datos.formData.uso_cfdi" style="margin:3px 0;"><strong>Uso del CFDI:</strong> {{datosClienteValidado.datos.formData.uso_cfdi}}</p>
      </div>
    </div>

    <!-- Prioridad 2: Mostrar datos del cliente del ticket si existe -->
    <div v-else-if="datosTicket && datosTicket.CLIENTE && datosTicket.CLIENTE.ID_CLIENTE" style="background:#f9f9f9; padding:15px; border-radius:4px; margin-bottom:20px; border-left:3px solid #007bff;">
      <h5 style="color:#333; margin-bottom:10px; font-size:16px;">Información del Cliente</h5>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; font-size:14px;">
        <p style="margin:3px 0;"><strong>Nombre:</strong> {{datosTicket.CLIENTE.NOMBRE_RECEPTOR || datosTicket.CLIENTE.NOMBRE || 'Sin nombre'}}</p>
        <p style="margin:3px 0;"><strong>RFC:</strong> {{datosTicket.CLIENTE.RFC_RECEPTOR || 'Sin RFC'}}</p>
        <p style="margin:3px 0;"><strong>Correo:</strong> {{datosTicket.CLIENTE.CORREO || 'Sin correo'}}</p>
        <p style="margin:3px 0;"><strong>Teléfono:</strong> {{datosTicket.CLIENTE.TELEFONO || 'Sin teléfono'}}</p>
      </div>
    </div>

    <!-- Prioridad 3: Público General si no hay cliente -->
    <div v-else-if="datosTicket" style="background:#fff3cd; padding:15px; border-radius:4px; margin-bottom:20px; border-left:3px solid #856404;">
      <h5 style="color:#856404; margin-bottom:5px; font-size:16px;">Cliente</h5>
      <p style="margin:0; font-size:14px; color:#856404;">
        <strong>Público en General</strong> - Sin cliente registrado
      </p>
    </div>

    <!-- Tabla de Productos -->
    <div style="margin-bottom:20px;">
      <h5 style="color:#333; margin-bottom:15px; font-size:16px;">Desglose de Productos</h5>
      
      <!-- Validación si no hay productos -->
      <div v-if="!datosTicket || !datosTicket.PRODUCTOS || datosTicket.PRODUCTOS.length === 0" 
           style="text-align:center; padding:30px; background:#f9f9f9; border-radius:4px; color:#666;">
        <p style="font-size:14px; margin:0;">No hay productos para mostrar</p>
      </div>

      <!-- Tabla cuando hay productos -->
      <div v-else style="overflow-x:auto; border:1px solid #e0e0e0; border-radius:4px;">
        <table style="width:100%; border-collapse:collapse; background:#fff; font-size:14px;">
          <thead>
            <tr style="background:#f8f9fa; border-bottom:2px solid #e0e0e0;">
              <th style="padding:12px 8px; text-align:center; font-weight:600; color:#495057;">ID</th>
              <th style="padding:12px 8px; text-align:left; font-weight:600; color:#495057;">PRODUCTO</th>
              <th style="padding:12px 8px; text-align:center; font-weight:600; color:#495057;">PRECIO UNITARIO</th>
              <th style="padding:12px 8px; text-align:center; font-weight:600; color:#495057;">CANTIDAD</th>
              <th style="padding:12px 8px; text-align:center; font-weight:600; color:#495057;">IMPUESTOS</th>
              <th style="padding:12px 8px; text-align:center; font-weight:600; color:#495057;">TOTAL</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(producto, index) in datosTicket.PRODUCTOS" :key="index" 
                style="border-bottom:1px solid #e0e0e0;"
                onmouseover="this.style.backgroundColor='#f8f9fa'"
                onmouseout="this.style.backgroundColor='white'">
              
              <!-- ID -->
              <td style="padding:12px 8px; text-align:center; color:#666;">
                {{producto.ID_VENTA_DETALLE || (index + 1)}}
              </td>
              
              <!-- Producto -->
              <td style="padding:12px 8px; text-align:left;">
                <div style="font-weight:500; color:#333;">
                  {{producto.DESCRIPCION || 'Sin descripción'}}
                </div>
                <div style="font-size:12px; color:#666; margin-top:2px;">
                  SKU: {{producto.NO_IDENTIFICACION || 'N/A'}}
                </div>
              </td>
              
              <!-- Precio Unitario -->
              <td style="padding:12px 8px; text-align:center; color:#007bff; font-weight:500;">
                ${{formatearPrecio(producto.VALOR_UNITARIO)}}
              </td>
              
              <!-- Cantidad -->
              <td style="padding:12px 8px; text-align:center;">
                <span style="background:#e9ecef; padding:4px 8px; border-radius:3px; font-weight:500;">
                  {{producto.CANTIDAD || 0}}
                </span>
              </td>
              
              <!-- Impuestos -->
              <td style="padding:12px 8px; text-align:center;">
                <span v-if="producto.IMPUESTOS && producto.IMPUESTOS.length > 0" 
                      style="color:#28a745; font-weight:500;">
                  ${{formatearPrecio(producto.IMPUESTOS[0].IMPORTE)}}
                </span>
                <span v-else style="color:#6c757d;">$0.00</span>
              </td>
              
              <!-- Total -->
              <td style="padding:12px 8px; text-align:center; font-weight:600; color:#28a745;">
                ${{formatearPrecio(producto.IMPORTE)}}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Resumen de Totales -->
    <div v-if="datosTicket" 
         style="background:#f8f9fa; padding:20px; border-radius:4px; border:1px solid #e0e0e0;">
      <h5 style="color:#333; margin-bottom:15px; font-size:16px; text-align:center;">Resumen de Totales</h5>
      
      <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px; text-align:center;">
        <!-- Subtotal -->
        <div style="background:#fff; padding:15px; border-radius:4px; border:1px solid #e0e0e0;">
          <div style="font-size:12px; color:#666; margin-bottom:5px;">SUBTOTAL</div>
          <div style="font-size:18px; font-weight:600; color:#333;">
            ${{subtotalTicket.toFixed(2)}}
          </div>
        </div>
        
        <!-- IVA -->
        <div style="background:#fff; padding:15px; border-radius:4px; border:1px solid #e0e0e0;">
          <div style="font-size:12px; color:#666; margin-bottom:5px;">IMPUESTOS</div>
          <div style="font-size:18px; font-weight:600; color:#333;">
            ${{(totalTicket - subtotalTicket).toFixed(2)}}
          </div>
        </div>
        
        <!-- Total -->
        <div style="background:#28a745; padding:15px; border-radius:4px; color:white;">
          <div style="font-size:12px; opacity:0.9; margin-bottom:5px;">TOTAL</div>
          <div style="font-size:20px; font-weight:600;">
            ${{totalTicket.toFixed(2)}}
          </div>
        </div>
      </div>
      
      <!-- Información adicional -->
      <div v-if="datosTicket.PRODUCTOS" style="text-align:center; margin-top:15px; padding-top:15px; border-top:1px solid #e0e0e0; font-size:13px; color:#666;">
        {{datosTicket.PRODUCTOS.length}} producto(s) • {{datosTicket.TICKET?.fecha || 'N/A'}} • Ticket #{{datosTicket.TICKET?.id || 'N/A'}}
      </div>
    </div>

    <!-- Botones -->
    <div style="text-align:center; margin-top:25px; padding-top:20px; border-top:1px solid #e0e0e0;">
      <button @click="cerrarModal" 
              style="padding:10px 25px; background:#6c757d; color:white; border:none; border-radius:4px; cursor:pointer; font-size:14px;">
        Cerrar
      </button>
    </div>
  </div>
</div>

<!-- ========== MODAL DE DESCARGA SIMPLIFICADO ========== -->
<div id="modalDescarga" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999;">
  <div style="background:#fff; padding:40px; max-width:550px; margin:100px auto; border-radius:6px; box-shadow: 0 2px 20px rgba(0,0,0,0.15); border: 1px solid #e0e0e0;">
    
    <!-- Botón cerrar -->
    <button @click="cerrarModal" style="float:right; background:none; border:none; font-size:24px; cursor:pointer; color:#666; line-height:1; margin-top:-10px;">&times;</button>
    
    <div v-if="mensajeEstado" :style="{'background': tipoAlerta === 'success' ? '#d4edda' : '#fff3cd', 'color': tipoAlerta === 'success' ? '#155724' : '#856404', 'padding': '15px', 'border-radius': '4px', 'margin-bottom': '25px', 'margin-top': '20px', 'text-align': 'center', 'border': '1px solid ' + (tipoAlerta === 'success' ? '#c3e6cb' : '#ffeaa7'), 'clear': 'both'}">
      <i :class="esFacturaExistente ? 'fas fa-exclamation-triangle' : 'fas fa-check-circle'" style="margin-right: 8px;"></i>
      {{ mensajeEstado }}
    </div>
  
    <!-- Header del modal -->
    <div style="text-align:center; margin-bottom:35px; padding-right:25px;">
      <div :style="{'background': esFacturaExistente ? '#f39c12' : '#2c3e50', 'color': 'white', 'border-radius': '50%', 'width': '30px', 'height': '30px', 'margin': '0 auto 20px', 'display': 'flex', 'align-items': 'center', 'justify-content': 'center'}">
        <i :class="esFacturaExistente ? 'fas fa-exclamation-triangle' : 'fas fa-check'" style="font-size:20px;"></i>
      </div>
      <h3 style="color:#2c3e50; margin-bottom:10px; font-size:20px; font-weight:500;">
        {{ esFacturaExistente ? 'Factura Existente' : 'Factura Generada' }}
      </h3>
      <p style="color:#7f8c8d; margin:0; font-size:15px; line-height:1.4;">
        La factura ha sido procesada correctamente.<br>Seleccione el formato para descargar:
      </p>
    </div>
    
    <!-- Información de la factura -->
    <div v-if="timbres.uuid" style="background:#f8f9fa; padding:18px; border-radius:4px; margin-bottom:30px; border-left:3px solid #34495e;">
      <h5 style="color:#2c3e50; margin-bottom:12px; font-size:14px; font-weight:600;">Información de la Factura</h5>
      <div style="font-size:13px; color:#5a6c7d; line-height:1.5;">
        <div style="margin-bottom:5px;"><strong>Importe Total:</strong> ${{parseFloat(timbres.total || 0).toFixed(2)}} MXN</div>
        <div><strong>Fecha de Timbrado:</strong> {{timbres.fecha_timbrado}}</div>
      </div>
    </div>
    
    <!-- Botones de descarga -->
    <div style="display:flex; justify-content:center; gap:12px; margin-bottom:25px;">
      <button @click="descargar_pdf" 
              style="padding:12px 24px; background:#34495e; color:white; border:1px solid #34495e; border-radius:4px; cursor:pointer; font-weight:500; font-size:14px; display:flex; align-items:center; gap:8px; transition:all 0.2s; min-width:100px; justify-content:center;"
              onmouseover="this.style.background='#2c3e50'"
              onmouseout="this.style.background='#34495e'">
        <i class="fas fa-file-pdf"></i> 
        <span>PDF</span>
      </button>
      
      <button @click="descargar_xml" 
              style="padding:12px 24px; background:#7f8c8d; color:white; border:1px solid #7f8c8d; border-radius:4px; cursor:pointer; font-weight:500; font-size:14px; display:flex; align-items:center; gap:8px; transition:all 0.2s; min-width:100px; justify-content:center;"
              onmouseover="this.style.background='#6c7b7d'"
              onmouseout="this.style.background='#7f8c8d'">
        <i class="fas fa-code"></i> 
        <span>XML</span>
      </button>
      
      <button @click="descargar_zip" 
              style="padding:12px 24px; background:#95a5a6; color:white; border:1px solid #95a5a6; border-radius:4px; cursor:pointer; font-weight:500; font-size:14px; display:flex; align-items:center; gap:8px; transition:all 0.2s; min-width:100px; justify-content:center;"
              onmouseover="this.style.background='#839495'"
              onmouseout="this.style.background='#95a5a6'">
        <i class="fas fa-file-archive"></i> 
        <span>ZIP</span>
      </button>
    </div>
    
    <!-- Footer informativo -->
    <div style="text-align:center; padding-top:18px; border-top:1px solid #ecf0f1; color:#7f8c8d; font-size:12px;">
      <p style="margin:0; line-height:1.4;">
        <i class="fas fa-shield-alt" style="margin-right:5px;"></i> 
        Documentos certificados por el SAT con validez fiscal oficial
      </p>
    </div>
  </div>
</div>

<style>
  @keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
  }
</style>