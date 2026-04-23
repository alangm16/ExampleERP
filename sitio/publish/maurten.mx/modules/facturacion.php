<nav class="nav-principal">
	<a href="./inicio">Inicio</a> /
	<a href="#">Facturación</a>
</nav>

<div id="vue-factura" class="container-principal-facturacion" v-cloak>
	<h2 class="title-view-factura">Facturación</h2>
	
	<!-- PASO 1: Identificar pedido -->
	<div v-if="paso_actual === 1">
		<div class="title-form-factura">
			<span>Identificar pedido</span>
			<span class="paso-numero">Paso 1/3</span>
		</div>
		<div class="container-form-factura">
			<p v-if = "pedido_valido === false">Complete los datos para generar su factura electrónica</p>
			<p v-if = "pedido_valido === true && pedido_facturado === true">Este pedido ya fue facturado, haga clic en algunos de los botones de descarga para obtener los archivos de la factura o de clic en modificar para facturar un nuevo pedido.</p>
			<!-- Formulario para validar pedido-->
			<form @submit.prevent="validar_pedido">
				<div class="paso1-form" v-if="pedido_valido === false" v-cloak>
					<div class="paso1-row">
						<div class="paso1-col">
							<label>Núm de pedido <span>*</span></label>
							<input type="text" v-model="pedido" placeholder="Ingrese el número de pedido" pattern="[0-9]+" title="El número de pedido debe contener solo números enteros" @input="pedido = pedido.toString().replace(/[^0-9]/g,'')">
						</div>
						<div class="paso1-col">
							<label>Fecha del pedido <span>*</span></label>
							<input type="date" v-model="fecha" max="<?php echo date('Y-m-d'); ?>" placeholder="Ingrese la fecha del pedido" required>
						</div>
					</div>
					<div class="paso1-full">
						<label>Correo electrónico <span>*</span></label>
						<input type="email" v-model="email" placeholder="Ingrese su correo electrónico" title="El correo electrónico debe ser válido. Ejemplo: nombre@ejemplo.com" required>
					</div>
					<div class="container-button-factura">
						<button type="submit">VALIDAR PEDIDO</button>
					</div>
				</div>
			</form>

			<!--Vista para pedido confirmado (no facturado)-->
			<div class="ticket-confirmado" v-if="pedido_valido === true && pedido_facturado === false" v-cloak>
				<div class="ticket-status">
					<i class="fas fa-check-circle"></i>
					<span>Pedido confirmado</span> 
				</div>
				<div class="ticket-info-row">
					<div class="ticket-info">
						<strong>Número de pedido:</strong> {{ pedido }}
					</div>
					<div class="ticket-info">
						<strong>Fecha:</strong> {{fecha}}
					</div>
				</div>
				<button type="button" class="btn-modificar" @click="modificar_pedido">MODIFICAR</button>
			</div>

			<div class="container-button-factura" v-if="pedido_valido === true && pedido_facturado === false" v-cloak>
				<button type="button" @click="continuar_paso_2">→ CONTINUAR AL PASO 2</button>
			</div>

			<!--Vista para pedido ya facturado-->
			<div v-if="pedido_valido === true && pedido_facturado === true" v-cloak>
				<div class="ticket-facturado-card">
					<!-- Encabezado -->
					<div class="ticket-header">
						<i class="fas fa-file-invoice"></i>
						<h2>Pedido facturado</h2>
					</div>
					
					<!-- Información del pedido -->
					<div class="pedido-info-section">
						<div class="pedido-info-header">
							<i class="fas fa-box"></i>
							<h3>Información del pedido</h3>
						</div>
						<div class="ticket-info-row">
							<div class="ticket-info-item">
								<span class="label">Número de pedido:</span>
								<span class="value">{{ pedido }}</span>
							</div>
							<div class="ticket-info-item">
								<span class="label">Fecha:</span>
								<span class="value">{{ fecha }}</span>
							</div>
						</div>
					</div>
					
					<!-- Información de la factura -->
					<div class="factura-info-section">
						<div class="factura-info-header">
							<i class="fas fa-receipt"></i>
							<h3>Información de la factura</h3>
						</div>
						
						<div class="factura-details">
							<div class="factura-row">
								<div class="factura-col">
									<span class="factura-label">Razón social emisor:</span>
									<span class="factura-value">{{ datos_factura.razon_social_emisor }}</span>
								</div>
								<div class="factura-col">
									<span class="factura-label">Razón social cliente:</span>
									<span class="factura-value">{{ datos_factura.razon_social_cliente }}</span>
								</div>
							</div>
							
							<div class="factura-row">
								<div class="factura-col">
									<span class="factura-label">UUID:</span>
									<span class="factura-value uuid">{{ datos_factura.uuid }}</span>
								</div>
								<div class="factura-col">
									<span class="factura-label">Total:</span>
									<span class="factura-value total">${{ datos_factura.total }}</span>
								</div>
							</div>
						</div>
					</div>
					
					<!-- Botones de descarga -->
					<div class="descarga-section">
						<div class="descarga-buttons-row">
							<button @click="descargar_pdf_facturado" class="btn-descargar btn-pdf">
								<i class="fas fa-file-pdf"></i> <span>Descargar PDF</span>
							</button>
							<button @click="descargar_xml_facturado" class="btn-descargar btn-xml">
								<i class="fas fa-file-code"></i> <span>Descargar XML</span>
							</button>
							<button @click="descargar_zip_facturado" class="btn-descargar btn-zip">
								<i class="fas fa-file-archive"></i> <span>Descargar ZIP</span>
							</button>
						</div>

						<!-- Botón modificar -->
						<div class="btn-modificar-section">
							<button @click="modificar_pedido" class="btn-modificar">
								<i class="fas fa-edit"></i> <span>Modificar</span>
							</button>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- PASO 2: Datos del cliente -->
	<div v-if="paso_actual === 2">
		<div class="title-form-factura">
			<span>Datos del cliente</span>
			<span class="paso-numero">Paso 2/3</span>
		</div>
		<div class="container-form-factura">
			<p class="texto-instruccion">Valide o complete la información del cliente para generar su factura electrónica</p>
			<div class="ticket-confirmado">
				<!-- Mensaje de cliente no asociado para pedido de almacen general -->
				<div class="alert-simple" v-if="cliente_valido === false && nombre_almacen === 'GENERAL'">
					<i class="fas fa-info-circle"></i>
					<strong>Pedido sin Cliente Asociado</strong><br>
					Complete los datos fiscales para generar la factura. Los datos mostrados son del pedido original y se actualizarán si los modifica.				
				</div>
				<!-- Mensaje de cliente no asociado para pedido de almacen pickup -->
				<div class="alert-simple" v-if="cliente_valido === false && nombre_almacen === 'PICKUP'">
					<i class="fas fa-info-circle"></i>
					<strong>Pedido sin Cliente Asociado</strong><br>
					Complete los datos fiscales para generar la factura.			
				</div>
				<!-- Mensaje de cliente asociado -->
				<div class="alert-simple" v-if="cliente_valido === true">
					<i class="fas fa-check-circle"></i>
					<strong>Cliente Asociado</strong><br>
					Este pedido está asociado a un cliente registrado. Favor de actualizar sus datos si es necesario.
				</div>
			</div>
			<form @submit.prevent="validar_formulario" ref="formulario_factura">
				<div class="container-form-facturacion">
					
					<!-- Información Personal -->
					<div class="form-section">
						<h4>Información personal</h4>
						<div class="form-row">
							<div class="form-col">
								<label>Razón social <span>*</span></label>
								<input type="text" name="razon_social" v-model="razon_social" placeholder="5 a 250 caracteres" pattern="[A-Za-z0-9\s\.\-&áéíóúÁÉÍÓÚñÑüÜ]{5,250}" maxlength="250" title="La razón social debe tener entre 5 y 250 caracteres, puede incluir letras, números, espacios, puntos, guiones y &." required @input="razon_social = razon_social.toString().replace(/[^A-Za-z0-9\s\.\-&áéíóúÁÉÍÓÚñÑüÜ]/g,'').slice(0,250).toUpperCase()">
							</div>
							<div class="form-col">
								<label>RFC <span>*</span></label>
								<input type="text" name="rfc" v-model="rfc" placeholder="12 o 13 caracteres" pattern="[A-Za-z0-9]{12,13}" maxlength="13" title="El RFC debe tener 12 o 13 caracteres, solo letras y números." required @input="rfc = rfc.toString().replace(/[^A-Za-z0-9]/g,'').toUpperCase()">
							</div>
						</div>
					</div>

					<!-- Información Fiscal -->
					<div class="form-section">
						<h4>Información fiscal</h4>
						<div class="form-row-fiscal">
							<div class="form-col-fiscal">
								<label>Régimen fiscal <span>*</span></label>
								<select name="regimen_fiscal" v-model="regimen_fiscal_elegido" title="El regimen fiscal es requerido" class="select-regimen" required>
									<option disabled value="">Selecciona una opción</option>
									<option v-for="regimen in (regimen_fiscal || [])" :key="regimen.CLAVE" :value="regimen.CLAVE">
										{{ regimen.CLAVE }} - {{ regimen.DESCRIPCION }}
									</option>
								</select>
							</div>
							<div class="form-col-fiscal">
								<label>Uso de CFDI <span>*</span></label>
								<select name="uso_cfdi" v-model="uso_cfdi_elegido" :disabled="!uso_cfdi || uso_cfdi.length === 0" title="El uso de CFDI es requerido" class="select-cfdi" required>
									<option disabled value="">Selecciona una opción</option>
									<option v-for="cfdi in (uso_cfdi || [])" :key="cfdi.CLAVE" :value="cfdi.CLAVE">
										{{ cfdi.CLAVE }} - {{ cfdi.DESCRIPCION }}
									</option>
								</select>
							</div>
						</div>
					</div>

					<!-- Formas de Pago -->
					<div class="form-section">
						<h4>Formas de pago</h4>
						<div class="form-row-fiscal">
							<div class="form-col-fiscal">
								<label>Forma de pago <span>*</span></label>
								<select name="forma_pago" v-model="forma_pago" title="La forma de pago es requerida" class="select-regimen" required v-cloak>
									<option disabled value="">Selecciona una opción</option>
									<option v-for="forma in (lista_formas_pago || [])" :key="forma.CLAVE" :value="forma.CLAVE">
										{{ forma.DESCRIPCION }}
									</option>
								</select>
							</div>
							<div class="form-col-fiscal"></div>
						</div>
					</div>

					<!-- Mostrar campos de direccion para pedidos pickup-->
					<div class="direccion-pickup-section">
						<h4>Dirección fiscal del cliente</h4>
						<div class="direccion-pickup-row">
							<div class="direccion-pickup-col">
								<label>Estado <span>*</span></label>
								<select name="estado" v-model="clave_estado" @change="get_municipios()" title="El estado es requerido" class="select-regimen" required v-cloak>
									<option value="" disabled>Selecciona un estado</option>
									<option v-for="estado in (estados || [])" :key="estado.clave" :value="estado.clave">
										{{ estado.nombre }}
									</option>
								</select>
							</div>
							<div class="direccion-pickup-col">
								<label>Municipio <span>*</span></label>
								<select name="municipio" v-model="clave_municipio" :disabled="!clave_estado || !municipios || municipios.length === 0" title="El municipio es requerido" class="select-cfdi" required v-cloak>
									<option value="" disabled>Selecciona un municipio</option>
									<option v-for="municipio in (municipios || [])" :key="municipio.clave" :value="municipio.clave">
										{{ municipio.nombre }}
									</option>
								</select>
							</div>
							<div class="direccion-pickup-col">
								<label>Código postal <span>*</span></label>
								<input type="text" name="codigo_postal" v-model="codigo_postal" placeholder="Código postal" pattern="[0-9]+" maxlength="5" title="El código postal debe contener solo números con una longitud de 5 dígitos" required list="lista-cp-facturacion" @input="codigo_postal = codigo_postal.toString().replace(/[^0-9]/g,'')" :class="{'input-error': mensaje_cp_estado}">
								<datalist id="lista-cp-facturacion">
									<option v-for="cp in (codigos_cp || [])" :key="cp.CLAVE" :value="cp.CLAVE">
										{{ cp.CLAVE }} - {{ cp.ESTADO }}
									</option>
								</datalist>
								<small v-if="mensaje_cp_estado" class="text-danger">{{ mensaje_cp_estado }}</small>
							</div>
							<div class="direccion-pickup-col">
								<label>Colonia <span>*</span></label>
								<select name="colonia" v-model="clave_colonia" :disabled="!codigo_postal || codigo_postal.length !== 5 || (mensaje_cp_estado && mensaje_cp_estado.length > 0) || (!cp_loading && (!colonias || colonias.length === 0))" title="La colonia es requerida" class="select-regimen" required>
									<option value="" disabled>Selecciona una colonia</option>
									<option v-for="colonia in (colonias || [])" :key="colonia.CLAVE" :value="colonia.CLAVE">
										{{ colonia.NOMBRE_ASENTAMIENTO }}
									</option>
								</select>
								<small v-if="!codigo_postal || codigo_postal.length !== 5 || (mensaje_cp_estado && mensaje_cp_estado.length > 0)">Primero ingresa el código postal</small>
							</div>
							<div class="direccion-pickup-col">
								<label>Calle <span>*</span></label>
								<input type="text" name="calle" v-model="direccion_calle" placeholder="Nombre de la calle" pattern="[A-Za-z\s]{1,50}" maxlength="50" title="La calle debe tener entre 1 y 50 caracteres." required>								
							</div>
							<div class="direccion-pickup-col">
								<label>Número exterior <span>*</span></label>
								<input type="text" name="numero_exterior" v-model="direccion_numero_exterior" placeholder="123" required>
							</div>
							<div class="direccion-pickup-col">
								<label>Número interior</label>
								<input type="text" name="numero_interior" v-model="direccion_numero_interior" placeholder="123">
							</div>
							<div class="direccion-pickup-col">
							</div>
						</div>
					</div>


					<!-- Información de Contacto -->
					<div class="form-section">
						<h4>Información de Contacto</h4>
						<div class="form-row-contacto">
							<div class="form-col-email">
								<label>Correo electrónico <span>*</span></label>
								<input type="email" name="email" v-model="email" placeholder="El correo a donde se enviará la factura" maxlength="120" title="El correo electrónico debe ser válido. Ejemplo: nombre@ejemplo.com" required>
							</div>
							<div class="form-col-pedido">
								<label>Teléfono</label>
								<input type="tel" name="telefono" v-model="telefono" placeholder="Teléfono" pattern="[0-9]{1,15}" maxlength="15" title="El teléfono debe tener entre 1 y 15 dígitos numéricos" @input="telefono = telefono.toString().replace(/[^0-9]/g,'').slice(0,15)">							
							</div>
						</div>
					</div>
				</div>
				
				<div class="container-buttons-paso2">
					<button type="button" @click="regresar_paso_1">← VOLVER AL PASO 1</button>
					<button type="button" @click="validar_cliente" v-if="cliente_valido === false">VALIDAR CLIENTE</button>
					<button type="button" @click="actualizar_cliente" v-if="cliente_valido === true">ACTUALIZAR CLIENTE</button>
					<button type="button" @click="continuar_paso_3" :disabled="!datos_completos_para_paso_3">CONTINUAR AL PASO 3 →</button>
				</div>
				<datalist id="lista-cp-facturacion">
					<option v-for="cp in (codigos_cp || [])" :key="cp.CLAVE" :value="cp.CLAVE">
						{{ cp.CLAVE }} - {{ cp.ESTADO }}
					</option>
				</datalist>
			</form>
		</div>
	</div>

	<!-- PASO 3: Confirmar datos fiscales para factura -->
	<div v-if="paso_actual === 3">
		<div class="title-form-factura">
			<span>Generar factura</span>
			<span class="paso-numero">Paso 3/3</span>
		</div>
		<div class="container-form-factura">
			<p class="texto-instruccion">Revise la información y complete su factura electrónica</p>
			<div class="ticket-confirmado">
				<div class="alert-simple">
					<i class="fas fa-exclamation-triangle"></i>
					<strong>Importante</strong><br>
					Una vez generada la factura, no se puede refacturar. Por favor, verifique todos los datos antes de continuar.
				</div>
			</div>
			<!--Datos de la factura-->
			<div class="paso3-content">
				<div class="paso3-section">
					<div class="paso3-section-header">
						<i class="fas fa-cog paso3-section-icon"></i>
						<h3 class="paso3-section-title">Configuración Automática</h3>
					</div>
					<p class="paso3-section-intro">Los siguientes campos se han configurado automáticamente para facturación nacional:</p>
					<div class="paso3-details-container">
						<div class="paso3-details-grid">
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Forma de pago:</span>
								<span class="paso3-detail-value">{{ forma_pago }} - {{ descripcion_forma_pago }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Exportación:</span>
								<span class="paso3-detail-value">{{ exportacion }} - {{ descripcion_exportacion }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Efecto de comprobante:</span>
								<span class="paso3-detail-value">{{ efecto_comprobante }} - {{ descripcion_efecto_comprobante }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Moneda:</span>
								<span class="paso3-detail-value">{{ moneda }} - {{ descripcion_moneda }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Método de pago:</span>
								<span class="paso3-detail-value">{{ metodo_pago }} - {{ descripcion_metodo_pago }}</span>
							</div>
						</div>
						
						<div class="paso3-status">
							<i class="fas fa-check paso3-status-icon"></i>
							<span>Campos agregados automáticamente</span>
						</div>
					</div>
				</div>

				<!-- Resumen de la Factura -->
				<div class="paso3-section">
					<div class="paso3-section-header">
						<i class="fas fa-file-invoice paso3-section-icon"></i>
						<h3 class="paso3-section-title">Resumen de la Factura</h3>
					</div>
					
					<div class="paso3-details-container">
						<div class="paso3-details-grid">
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Número de pedido:</span>
								<span class="paso3-detail-value">{{ pedido }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Fecha:</span>
								<span class="paso3-detail-value">{{ fecha }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Cliente:</span>
								<span class="paso3-detail-value">{{ razon_social }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">RFC:</span>
								<span class="paso3-detail-value">{{ rfc }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Régimen Fiscal:</span>
								<span class="paso3-detail-value">{{ regimen_fiscal_mostrar }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Uso CFDI:</span>
								<span class="paso3-detail-value">{{ uso_cfdi_mostrar }}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Total:</span>
								<span class="paso3-detail-value total">${{total_compra}}</span>
							</div>
							<div class="paso3-detail-item">
								<span class="paso3-detail-label">Productos:</span>
								<span class="paso3-detail-value">{{ total_productos }} artículo(s)</span>
							</div>
						</div>
					</div>
				</div>

				<!-- Información de Cancelación -->
				<div class="paso3-section">
					<div class="paso3-section-header">
						<i class="fas fa-exclamation-circle paso3-section-icon"></i>
						<h3 class="paso3-section-title">Cancelación o cambios de factura</h3>
					</div>
					<p class="paso3-section-intro">Si desea solicitar la cancelación de esta factura o realizar cambios en los datos facturados, contáctenos a:</p>
					<div class="paso3-details-container">
						<div class="cancelacion-email-item">
							<i class="fas fa-envelope"></i>
							<a :href="'mailto:' + email_contacto">{{ email_contacto }}</a>
						</div>
						<p class="cancelacion-nota">
							<strong>Incluya en su solicitud:</strong> número de factura, motivo de cancelación o cambio requerido, y documentación de soporte necesaria.
						</p>
					</div>
				</div>
			</div>


			<!-- Footer con botones -->
			<div class="paso3-footer">
				<button class="paso3-btn" @click="regresar_paso_2">
					<i class="fas fa-arrow-left paso3-btn-icon"></i>
					VOLVER AL PASO 2
				</button>
				<button class="paso3-btn" @click="previsualizar_factura">
					<i class="fas fa-file-invoice paso3-btn-icon"></i>
					VISTA PREVIA DE FACTURA
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal de vista previa de generacion de factura -->
<div id="vue-modal-wizard" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999;" v-cloak>
    <div style="background:#fff; max-width:95%; width:95%; height:90%; margin:2% auto; border-radius:10px; box-shadow: 0 4px 25px rgba(0,0,0,0.4); display:flex; flex-direction:column;">
        
        <!-- Header del modal -->
        <div style="padding:20px 30px; border-bottom:1px solid #e0e0e0; background:#f8f9fa; border-radius:10px 10px 0 0; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; color:#333; font-size:20px; font-weight:600;">Vista previa - Factura electrónica</h3>
            <button @click="cerrar_modal" style="background:none; border:none; font-size:28px; cursor:pointer; color:#666; line-height:1;">&times;</button>
        </div>
        
        <!-- Loading -->
		<div v-show="loading" style="flex-grow:1; display:flex; align-items:center; justify-content:center; background:#f8f9fa; position:absolute; top:0; left:0; right:0; bottom:0; z-index:10;">
			<div style="text-align:center;">
				<i class="fas fa-spinner fa-spin" style="font-size:3rem; color:#007bff;"></i>
				<p style="margin-top:15px; color:#666; font-size:16px;">Generando vista previa...</p>
			</div>
		</div>

		<!-- Contenido del PDF - SIEMPRE presente -->
		<div style="flex-grow:1; padding:10px; background:#fff; overflow:hidden;">
			<iframe id="iframePreviewPDF" 
					width="100%" 
					height="100%" 
					frameborder="0"
					style="border:1px solid #ddd; background:white; border-radius:4px;">
			</iframe>
		</div>
        
        <!-- Footer con botones -->
        <div style="padding:20px 30px; border-top:1px solid #e0e0e0; background:#f8f9fa; border-radius:0 0 10px 10px; display:flex; justify-content:space-between; align-items:center;">
            <div style="color:#28a745; font-weight:600; font-size:16px;">
                <i class="fas fa-check-circle"></i> ¡Casi listos! Revisa la factura y confirma
            </div>
            <div>
                <button type="button" @click="cerrar_modal" style="padding:12px 25px; font-size:14px; background:#6c757d; border:1px solid #6c757d; color:white; cursor:pointer; margin-right:15px; border-radius:4px;">Cancelar</button>
                <button type="button" @click="generar_factura" :disabled="loading" style="padding:12px 30px; font-size:14px; background:#28a745; border:1px solid #28a745; color:white; cursor:pointer; font-weight:600; border-radius:4px;">
                    <span v-if="!loading">
                        <i class="fas fa-check"></i> Continuar y Facturar
                    </span>
                    <span v-else>
                        <i class="fas fa-spinner fa-spin"></i> Facturando...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de descarga -->
<div id="vue-modal-descarga" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); z-index:10000; backdrop-filter:blur(4px);" v-cloak>
    <div style="background:#fff; padding:0; max-width:500px; width:90%; margin:30px auto; border-radius:4px; box-shadow: 0 4px 25px rgba(0,0,0,0.4); overflow:hidden; position:relative; animation:fadeIn 0.3s ease; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">
        
        <!-- Header del modal -->
        <div style="background:#000; padding:20px; color:#fff; position:relative;">
            <button @click="cerrar_modal" style="position:absolute; top:15px; right:15px; background:transparent; border:none; font-size:22px; cursor:pointer; color:#fff; line-height:1; width:24px; height:24px; display:flex; align-items:center; justify-content:center; transition:all 0.2s; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">&times;</button>
            
            <div style="text-align:left; padding-right:30px;">
                <h2 style="margin:0; font-size:20px; font-weight:900; color:#fff; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">
                    {{ es_factura_existente ? 'Factura existente' : 'Factura generada' }}
                </h2>
                <p style="margin:5px 0 0 0; font-size:13px; color:#fff; font-weight:400; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">
                    {{ es_factura_existente ? 'Esta factura ya fue procesada' : 'Tu factura está lista para descargar' }}
                </p>
            </div>
        </div>
        
        <!-- Mensaje de estado -->
        <div v-if="mensaje_estado" style="padding:15px 20px; margin:0; background:#eee; border-bottom:1px solid #ddd;">
            <div :style="{'background': tipo_alerta === 'success' ? '#d1f2eb' : '#fff3cd', 'color': tipo_alerta === 'success' ? '#0e6655' : '#856404', 'padding': '12px 15px', 'border-radius': '4px', 'text-align': 'center', 'border-left': '4px solid ' + (tipo_alerta === 'success' ? '#1abc9c' : '#f39c12'), 'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'gap': '8px', 'font-family': '\'MaurtenSans\', Helvetica, Arial, sans-serif'}">
                <i :class="es_factura_existente ? 'fas fa-exclamation-triangle' : 'fas fa-check-circle'" style="font-size:14px;"></i>
                <span style="font-weight:600; font-size:13px;">{{ mensaje_estado }}</span>
            </div>
        </div>
        
        <!-- Contenido principal -->
        <div style="padding:25px; background:#fff;">
            <!-- Información de la factura -->
            <div v-if="timbres.uuid" style="background:#eee; padding:15px; border-radius:4px; margin-bottom:20px; border:1px solid #ddd;">
                <div style="margin-bottom:15px;">
                    <div style="color:#808080; font-size:11px; font-weight:600; text-transform:uppercase; margin-bottom:5px; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">Importe total</div>
                    <div style="color:#000; font-size:18px; font-weight:900; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">${{parseFloat(timbres.total || 0).toFixed(2)}} <span style="font-size:12px; color:#808080; font-weight:400;">MXN</span></div>
                </div>
                <div style="margin-bottom:15px;">
                    <div style="color:#808080; font-size:11px; font-weight:600; text-transform:uppercase; margin-bottom:5px; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">Fecha de timbrado</div>
                    <div style="color:#000; font-size:14px; font-weight:700; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">{{timbres.fecha_timbrado || timbres.fecha_expedicion}}</div>
                </div>
                <div v-if="timbres.uuid" style="padding-top:15px; border-top:1px solid #ddd;">
                    <div style="color:#808080; font-size:11px; font-weight:600; text-transform:uppercase; margin-bottom:5px; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">UUID</div>
                    <div style="background:#fff; padding:10px; border-radius:4px; font-family:'Courier New', monospace; font-size:11px; color:#000; word-break:break-all; border:1px solid #ddd;">{{timbres.uuid}}</div>
                </div>
            </div>
            
            <!-- Botones de descarga -->
            <div style="margin-bottom:20px;">
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:8px;">
                    <button @click="descargar_pdf" style="background:#000; color:#fff; border:none; border-radius:4px; cursor:pointer; font-weight:400; font-size:11px; padding:12px 8px; display:flex; flex-direction:column; align-items:center; gap:5px; transition:all 0.2s; font-family:'MaurtenSans', Helvetica, Arial, sans-serif; text-transform:uppercase; letter-spacing:0.5px;" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">
                        <i class="fas fa-file-pdf" style="font-size:20px;"></i>
                        <span>PDF</span>
                    </button>
                    
                    <button @click="descargar_xml" style="background:#000; color:#fff; border:none; border-radius:4px; cursor:pointer; font-weight:400; font-size:11px; padding:12px 8px; display:flex; flex-direction:column; align-items:center; gap:5px; transition:all 0.2s; font-family:'MaurtenSans', Helvetica, Arial, sans-serif; text-transform:uppercase; letter-spacing:0.5px;" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">
                        <i class="fas fa-code" style="font-size:20px;"></i>
                        <span>XML</span>
                    </button>
                    
                    <button @click="descargar_zip" style="background:#000; color:#fff; border:none; border-radius:4px; cursor:pointer; font-weight:400; font-size:11px; padding:12px 8px; display:flex; flex-direction:column; align-items:center; gap:5px; transition:all 0.2s; font-family:'MaurtenSans', Helvetica, Arial, sans-serif; text-transform:uppercase; letter-spacing:0.5px;" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">
                        <i class="fas fa-file-archive" style="font-size:20px;"></i>
                        <span>ZIP</span>
                    </button>
                </div>
            </div>
            
            <!-- Footer informativo -->
            <div style="text-align:center; padding-top:15px; border-top:1px solid #ddd;">
                <div style="color:#808080; font-size:11px; font-family:'MaurtenSans', Helvetica, Arial, sans-serif;">
                    <span>Documentos certificados por el SAT</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>