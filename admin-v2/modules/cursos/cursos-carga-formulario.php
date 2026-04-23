<style>
.curso-descripcion
{
	color: #6c757d;
	font-size: 0.95rem;
	line-height: 1.7;
}
.curso-descripcion p
{
	margin-bottom: 0.75rem;
	color: #6c757d;
	font-size: 0.95rem;
	line-height: 1.7;
}
.curso-descripcion p:last-child
{
	margin-bottom: 0;
}
.curso-descripcion strong,
.curso-descripcion b
{
	color: #495057;
	font-weight: 600;
}
.curso-descripcion em,
.curso-descripcion i
{
	font-style: italic;
}
.curso-descripcion ul,
.curso-descripcion ol
{
	margin-bottom: 0.75rem;
	padding-left: 1.5rem;
}
.curso-descripcion li
{
	margin-bottom: 0.5rem;
	color: #6c757d;
	line-height: 1.7;
}
</style>

<div id="vue-content" v-cloak>
<div class="subheader py-2 py-lg-4 subheader-solid">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Carga masiva de usuarios</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{usuarios.length}} usuario(s)</span>
		</div>
		<div class="d-flex align-items-center">
			<button type="button" @click="inscribirUsuarios()" :disabled="cargando || !curso || usuarios.length === 0" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
				<span v-if="cargando" class="spinner spinner-sm spinner-white mr-2"></span>
				Guardar
			</button>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom shadow-sm">
				<div class="card-body p-8">
					<div class="row mb-8">
						<div class="col-md-6">
							<div class="form-group">
								<label class="font-weight-bold mb-2">Curso <span class="text-danger">*</span></label>
								<div class="dropdown position-relative" id="dropdown-cursos">
									<div class="input-group input-group-solid">
										<div class="input-group-prepend">
											<span class="input-group-text bg-light-primary">
												<i class="fas fa-search text-primary"></i>
											</span>
										</div>
										<input type="text" class="form-control" v-model="busqueda_curso" @input="filtrarCursos()" @focus="mostrar_dropdown = true" placeholder="Buscar curso..." autocomplete="off">
										<div class="input-group-append">
											<button class="btn btn-light-primary" type="button" @click="mostrar_dropdown = !mostrar_dropdown">
												<i class="fas fa-chevron-down" :class="{'fa-chevron-up': mostrar_dropdown}"></i>
											</button>
										</div>
									</div>
									<div v-if="mostrar_dropdown && cursos_filtrados.length > 0" class="dropdown-menu show w-100 mt-2 shadow-lg border border-primary" style="max-height: 300px; overflow-y: auto; position: absolute; z-index: 1000; border-width: 1px !important;">
										<div class="dropdown-header bg-light-primary font-weight-bold text-primary">
											<i class="fas fa-graduation-cap mr-2" style="color: #0066ac;"></i>Cursos disponibles ({{cursos_filtrados.length}})
										</div>
										<a v-for="cur in cursos_filtrados" :key="cur.ID" class="dropdown-item d-flex align-items-center py-3" @click="seleccionarCurso(cur)" :class="{'bg-light-primary': curso == cur.ID}">
											<div class="flex-grow-1">
												<div class="font-weight-bold" :class="{'text-primary': curso == cur.ID, 'text-dark': curso != cur.ID}">{{cur.NOMBRE}}</div>
												<div class="text-muted small mt-1" v-if="cur.DESCRIPCION" v-html="limpiarDescripcion(cur.DESCRIPCION)"></div>
											</div>
											<i v-if="curso == cur.ID" class="fas fa-check-circle text-primary ml-3" style="font-size: 1.2rem;"></i>
										</a>
									</div>
									<div v-if="mostrar_dropdown && cursos_filtrados.length === 0 && busqueda_curso" class="dropdown-menu show w-100 mt-2 shadow-lg border border-primary" style="position: absolute; z-index: 1000; border-width: 1px !important;">
										<div class="dropdown-item text-muted text-center py-4">
											<i class="fas fa-search mr-2"></i>No se encontraron cursos
										</div>
									</div>
									<input type="hidden" v-model="curso" name="curso">
								</div>
								<div v-if="curso_seleccionado" class="mt-3 p-5 bg-light-primary rounded border border-primary" style="border-width: 1px !important;">
									<div class="d-flex align-items-start">
										<div class="symbol symbol-50 symbol-circle bg-primary mr-4 flex-shrink-0">
											<i class="fas fa-graduation-cap text-white" style="font-size: 1.5rem;"></i>
										</div>
										<div class="flex-grow-1">
											<strong class="text-primary d-block font-size-lg mb-3">{{curso_seleccionado.NOMBRE}}</strong>
											<div v-if="curso_seleccionado.DESCRIPCION" class="curso-descripcion" v-html="curso_seleccionado.DESCRIPCION"></div>
										</div>
										<i class="fas fa-check-circle text-primary ml-3 flex-shrink-0" style="font-size: 1.5rem;"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<label class="font-weight-bold mb-2">Número de usuarios</label>
								<input type="number" v-model.number="no_usuarios" @blur="resizeUsuarios()" min="1" max="150" class="form-control form-control-solid">
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<label class="font-weight-bold mb-2">Costo del curso</label>
								<input type="text" :value="precio.COSTO | divisa" class="form-control form-control-solid" disabled>
							</div>
						</div>
					</div>
					<div v-for="(usuario, idx) in usuarios" :key="idx" class="card mb-5 border border-primary" style="border-width: 1px !important;">
						<div class="card-header border-0 bg-light-primary py-4">
							<div class="card-title d-flex align-items-center justify-content-between w-100 mb-0">
								<div class="d-flex align-items-center">
									<span class="badge badge-primary badge-circle badge-circle-lg mr-3">{{idx + 1}}</span>
									<h5 class="mb-0 font-weight-bold text-primary">Usuario {{idx + 1}}</h5>
								</div>
								<button :disabled="usuarios.length <= 1" @click="eliminarUsuario(idx)" class="btn btn-sm btn-light-primary font-weight-bold" data-toggle="tooltip" data-placement="top" title="Eliminar usuario">
									<i class="fas fa-trash text-primary"></i>
								</button>
							</div>
						</div>
						<div class="card-body p-6">
							<div class="row mb-4">
								<div class="col-md-4">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Correo electrónico <span class="text-danger">*</span></label>
										<div class="input-group input-group-solid">
											<input type="email" class="form-control" v-model="usuario.datos.EMAIL" @change="evento => buscarUsuario(usuario, evento)" placeholder="Correo electrónico" :class="{'is-invalid': usuario.errores.some(e => e.includes('correo') || e.includes('email'))}">
											<div class="input-group-append" v-if="usuario.validando">
												<span class="input-group-text bg-light-primary">
													<span class="spinner spinner-sm spinner-primary"></span>
												</span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Nombre completo <span class="text-danger">*</span></label>
										<input type="text" class="form-control form-control-solid" v-model="usuario.datos.NOMBRE" placeholder="Nombre completo" :class="{'is-invalid': usuario.errores.some(e => e.includes('nombre'))}">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Teléfono <span class="text-danger">*</span></label>
										<input type="tel" class="form-control form-control-solid" v-model="usuario.datos.TELEFONO" placeholder="Teléfono" maxlength="10" :class="{'is-invalid': usuario.errores.some(e => e.includes('teléfono'))}">
									</div>
								</div>
							</div>
							<div class="separator separator-dashed separator-border-2 my-6"></div>
							<div class="row mb-4">
								<div class="col-md-6">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Tipo de pago <span class="text-danger">*</span></label>
										<select name="tipo_pago" class="form-control form-control-solid" v-model="usuario.datos_pago.pago" @change="obtenerTipo(usuario)" :disabled="curso == '' || !curso" :class="{'is-invalid': usuario.errores.some(e => e.includes('pago'))}">
											<option value="">Tipo de pago...</option>
											<option value="1">Efectivo</option>
											<option value="2">Tarjeta de débito</option>
											<option value="3">Tarjeta de crédito</option>
											<option value="4">Transferencia</option>
											<option v-if="usuario.datos_pago.pago == '5' || (usuario.datos_pago.cupon && usuario.datos_pago.cupon.VALIDAR)" value="5">Cupón</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Cupón</label>
										<input type="text" class="form-control form-control-solid" v-model="usuario.datos_pago.cupon.NOMBRE" placeholder="Cupón" @change="buscarCupon(usuario)" :disabled="curso == '' || !curso">
									</div>
								</div>
							</div>
							<div v-if="usuario.datos_pago.pago === '1'" class="row">
								<div class="col-md-6">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Paga con <span class="text-danger">*</span></label>
										<input type="number" step="0.01" min="0" class="form-control form-control-solid" name="pago" v-model.number="usuario.datos_pago.paga_con" @change="evento => obtenerCambio(usuario, evento)" placeholder="Monto" :class="{'is-invalid': usuario.errores.some(e => e.includes('monto'))}">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Cambio</label>
										<input type="text" class="form-control form-control-solid" name="cambio" :value="usuario.datos_pago.precio.CAMBIO | divisa" placeholder="Cambio" disabled>
									</div>
								</div>
							</div>
							<div v-else-if="usuario.datos_pago.pago === '2' || usuario.datos_pago.pago === '3'" class="row">
								<div class="col-md-12">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Folio <span class="text-danger">*</span></label>
										<input type="text" class="form-control form-control-solid" name="folio" v-model="usuario.datos_pago.folio" placeholder="Folio del baucher" :class="{'is-invalid': usuario.errores.some(e => e.includes('folio'))}">
									</div>
								</div>
							</div>
							<div v-else-if="usuario.datos_pago.pago === '4'" class="row">
								<div class="col-md-3">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Banco <span class="text-danger">*</span></label>
										<input type="text" class="form-control form-control-solid" name="banco" v-model="usuario.datos_pago.banco" placeholder="Banco" :class="{'is-invalid': usuario.errores.some(e => e.includes('banco'))}">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Cuenta <span class="text-danger">*</span></label>
										<input type="text" class="form-control form-control-solid" name="cuenta" v-model="usuario.datos_pago.cuenta" placeholder="Cuenta" :class="{'is-invalid': usuario.errores.some(e => e.includes('cuenta'))}">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Referencia <span class="text-danger">*</span></label>
										<input type="text" class="form-control form-control-solid" name="referencia" v-model="usuario.datos_pago.referencia" placeholder="Referencia" :class="{'is-invalid': usuario.errores.some(e => e.includes('referencia'))}">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Fecha <span class="text-danger">*</span></label>
										<input class="form-control form-control-solid" type="date" v-model="usuario.datos_pago.date" :class="{'is-invalid': usuario.errores.some(e => e.includes('fecha'))}">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group mb-4">
										<label class="font-weight-bold mb-2">Hora <span class="text-danger">*</span></label>
										<input class="form-control form-control-solid" type="time" v-model="usuario.datos_pago.hora" :class="{'is-invalid': usuario.errores.some(e => e.includes('hora'))}">
									</div>
								</div>
							</div>
							<div v-if="usuario.datos_pago.cupon && usuario.datos_pago.cupon.VALIDAR" class="row mt-4">
								<div class="col-12">
									<div class="alert alert-primary d-flex align-items-center p-4">
										<i class="fas fa-check-circle text-primary mr-3" style="font-size: 1.5rem;"></i>
										<div>
											<strong class="d-block mb-1">Cupón aplicado correctamente</strong>
											<span>Descuento de {{usuario.datos_pago.precio.porcentaje | divisa}}. Total: {{usuario.datos_pago.precio.TOTAL | divisa}}</span>
										</div>
									</div>
								</div>
							</div>
							<div v-if="usuario.errores && usuario.errores.length > 0" class="row mt-4">
								<div class="col-12">
									<div class="alert alert-light-primary d-flex align-items-center p-4">
										<i class="fas fa-exclamation-circle text-primary mr-3" style="font-size: 1.5rem;"></i>
										<div>
											<strong class="d-block mb-2 text-primary">Errores de validación</strong>
											<div v-for="(error, errorIdx) in usuario.errores" :key="errorIdx" class="text-primary mb-1">
												• {{error}}
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row justify-content-center mt-6">
						<button type="button" class="btn btn-light-primary font-weight-bold btn-lg px-8" @click="nuevoUsuario()">
							<i class="fas fa-plus mr-2"></i>Agregar usuario
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
